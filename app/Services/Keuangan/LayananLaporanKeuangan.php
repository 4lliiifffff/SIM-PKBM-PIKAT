<?php

declare(strict_types=1);

namespace App\Services\Keuangan;

use App\Models\AkunKeuangan;
use App\Models\JurnalDetail;
use App\Models\KeuanganKantongKas;
use App\Models\KeuanganKategoriLabel;
use App\Models\KeuanganTransaksiKas;
use App\Services\Spreadsheet\LayananExcelRingan;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Single Source of Truth (SSOT) penyusunan data Laporan Keuangan dan Ekspor Dokumen (Cetak PDF A4 & Excel .xlsx).
 * Menjamin angka saldo per kantong (Kas Kecil, Kas Besar, Bank BNI, Bank BJB, dst.), rekap kategori,
 * Buku Kas Umum (BKU), Laba Rugi, Neraca Saldo, dan Arus Kas identik lintas Admin & Kepala Sekolah.
 */
class LayananLaporanKeuangan
{
    public function __construct(
        protected ?LayananExcelRingan $excel = null
    ) {
        $this->excel ??= app(LayananExcelRingan::class);
    }

    /**
     * Resolusi rentang tanggal periode laporan dari parameter query (tahun / bulan / setengah_bulan / rentang_hari).
     *
     * @return array{
     *     mode: string,
     *     tahun: int,
     *     bulan: int,
     *     paruh: int,
     *     tanggal_mulai: Carbon,
     *     tanggal_selesai: Carbon,
     *     label_periode: string
     * }
     */
    public function resolusiRentangPeriode(Request $request): array
    {
        $mode = (string) $request->query('mode', 'tahun');
        $tahun = (int) $request->query('tahun', date('Y'));
        $bulan = (int) ($request->query('bulan') ?: date('n'));
        $paruh = (int) $request->query('paruh', 1);

        switch ($mode) {
            case 'setengah_bulan':
                if ($paruh === 1) {
                    $tanggalMulai = Carbon::create($tahun, $bulan, 1)->startOfDay();
                    $tanggalSelesai = Carbon::create($tahun, $bulan, 15)->endOfDay();
                    $labelPeriode = 'Periode: 01 s.d. 15 '.$tanggalMulai->translatedFormat('F Y').' (Setengah Bulan Pertama)';
                } else {
                    $tanggalMulai = Carbon::create($tahun, $bulan, 16)->startOfDay();
                    $tanggalSelesai = Carbon::create($tahun, $bulan, 1)->endOfMonth()->endOfDay();
                    $labelPeriode = 'Periode: 16 s.d. '.$tanggalSelesai->translatedFormat('d F Y').' (Setengah Bulan Kedua)';
                }
                break;

            case 'rentang_hari':
                $tglAwal = $request->query('tanggal_awal');
                $tglAkhir = $request->query('tanggal_akhir');
                $tanggalMulai = $tglAwal ? Carbon::parse((string) $tglAwal)->startOfDay() : Carbon::now()->startOfMonth();
                $tanggalSelesai = $tglAkhir ? Carbon::parse((string) $tglAkhir)->endOfDay() : Carbon::now()->endOfMonth();

                if ($tanggalMulai->gt($tanggalSelesai)) {
                    $temp = clone $tanggalMulai;
                    $tanggalMulai = $tanggalSelesai->copy()->startOfDay();
                    $tanggalSelesai = $temp->copy()->endOfDay();
                }

                $selisihHari = $tanggalMulai->diffInDays($tanggalSelesai) + 1;
                $labelPeriode = 'Periode: '.$tanggalMulai->translatedFormat('d F Y').' s.d. '.$tanggalSelesai->translatedFormat('d F Y')." ({$selisihHari} Hari)";
                break;

            case 'bulan':
                $tanggalMulai = Carbon::create($tahun, $bulan, 1)->startOfMonth();
                $tanggalSelesai = Carbon::create($tahun, $bulan, 1)->endOfMonth()->endOfDay();
                $labelPeriode = 'Periode Bulan: '.$tanggalMulai->translatedFormat('F Y').' (01 s.d. '.$tanggalSelesai->translatedFormat('d F Y').')';
                break;

            case 'tahun':
            default:
                $mode = 'tahun';
                $tanggalMulai = Carbon::create($tahun, 1, 1)->startOfDay();
                $tanggalSelesai = Carbon::create($tahun, 12, 31)->endOfDay();
                $labelPeriode = "Periode Tahun Anggaran: 01 Januari {$tahun} s.d. 31 Desember {$tahun}";
                break;
        }

        return [
            'mode' => $mode,
            'tahun' => $tahun,
            'bulan' => $bulan,
            'paruh' => $paruh,
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_selesai' => $tanggalSelesai,
            'label_periode' => $labelPeriode,
        ];
    }

    /**
     * Hitung rangkuman posisi saldo per kantong sumber dana (Kas Kecil, Kas Besar, Bank A/BNI, Bank B/BJB, dst.).
     *
     * @return array{
     *     daftar: array<int, array<string, mixed>>,
     *     subtotal_kas_kecil: array<string, float>,
     *     subtotal_kas_besar: array<string, float>,
     *     subtotal_kas_tunai: array<string, float>,
     *     subtotal_bank: array<string, float>,
     *     grand_total: array<string, float>
     * }
     */
    public function ringkasanSaldoPerKantong(
        CarbonInterface $tanggalMulai,
        CarbonInterface $tanggalSelesai,
        ?int $filterKantongId = null
    ): array {
        $tglMulaiStr = $tanggalMulai->toDateString();
        $tglSelesaiStr = $tanggalSelesai->toDateString();

        $urutanKelompok = [
            KeuanganKantongKas::KELOMPOK_KAS_KECIL => 1,
            KeuanganKantongKas::KELOMPOK_KAS_BESAR => 2,
            KeuanganKantongKas::KELOMPOK_BANK => 3,
        ];

        $kantongList = KeuanganKantongKas::with('akunKeuangan')
            ->when($filterKantongId !== null, fn ($q) => $q->where('id', $filterKantongId))
            ->when($filterKantongId === null, function ($q) {
                $q->where(function ($sub) {
                    $sub->where('is_aktif', true)
                        ->orWhereHas('transaksiKas');
                });
            })
            ->get()
            ->sortBy(fn (KeuanganKantongKas $k): array => [
                $urutanKelompok[$k->kelompok] ?? 9,
                (int) $k->urutan,
                (int) $k->id,
            ])
            ->values();

        // Agregasi mutasi sebelum periode per kantong (1 query)
        $mutasiSebelum = KeuanganTransaksiKas::query()
            ->where('tanggal', '<', $tglMulaiStr)
            ->when($filterKantongId !== null, fn ($q) => $q->where('kantong_kas_id', $filterKantongId))
            ->selectRaw("
                COALESCE(kantong_kas_id, 0) as kid,
                SUM(CASE WHEN jenis = 'masuk' THEN nominal ELSE 0 END) as masuk_lalu,
                SUM(CASE WHEN jenis = 'keluar' THEN nominal ELSE 0 END) as keluar_lalu
            ")
            ->groupBy('kid')
            ->get()
            ->keyBy(fn ($r) => (int) $r->kid);

        // Agregasi mutasi pada periode berjalan per kantong (1 query)
        $mutasiPeriode = KeuanganTransaksiKas::query()
            ->whereBetween('tanggal', [$tglMulaiStr, $tglSelesaiStr])
            ->when($filterKantongId !== null, fn ($q) => $q->where('kantong_kas_id', $filterKantongId))
            ->selectRaw("
                COALESCE(kantong_kas_id, 0) as kid,
                SUM(CASE WHEN jenis = 'masuk' AND COALESCE(jenis_mutasi, 'operasional') != 'transfer_internal' THEN nominal ELSE 0 END) as masuk_op,
                SUM(CASE WHEN jenis = 'keluar' AND COALESCE(jenis_mutasi, 'operasional') != 'transfer_internal' THEN nominal ELSE 0 END) as keluar_op,
                SUM(CASE WHEN jenis = 'masuk' AND jenis_mutasi = 'transfer_internal' THEN nominal ELSE 0 END) as trf_masuk,
                SUM(CASE WHEN jenis = 'keluar' AND jenis_mutasi = 'transfer_internal' THEN nominal ELSE 0 END) as trf_keluar,
                COUNT(*) as jumlah_trx
            ")
            ->groupBy('kid')
            ->get()
            ->keyBy(fn ($r) => (int) $r->kid);

        $daftar = [];
        $bankCounter = 0;

        foreach ($kantongList as $kantong) {
            $kid = (int) $kantong->id;
            $lalu = $mutasiSebelum->get($kid);
            $kini = $mutasiPeriode->get($kid);

            $saldoAwalMaster = (float) ($kantong->saldo_awal ?: ($kantong->akunKeuangan?->saldo_awal ?? 0));
            $saldoAwal = round($saldoAwalMaster + (float) ($lalu->masuk_lalu ?? 0) - (float) ($lalu->keluar_lalu ?? 0), 2);
            $masukOp = round((float) ($kini->masuk_op ?? 0), 2);
            $keluarOp = round((float) ($kini->keluar_op ?? 0), 2);
            $trfMasuk = round((float) ($kini->trf_masuk ?? 0), 2);
            $trfKeluar = round((float) ($kini->trf_keluar ?? 0), 2);
            $totalMasuk = round($masukOp + $trfMasuk, 2);
            $totalKeluar = round($keluarOp + $trfKeluar, 2);
            $saldoAkhir = round($saldoAwal + $totalMasuk - $totalKeluar, 2);

            $labelGrupRingkas = match ($kantong->kelompok) {
                KeuanganKantongKas::KELOMPOK_KAS_KECIL => 'Kas Kecil',
                KeuanganKantongKas::KELOMPOK_KAS_BESAR => 'Kas Besar',
                KeuanganKantongKas::KELOMPOK_BANK => 'Bank '.chr(65 + ($bankCounter++ % 26)),
                default => ucfirst($kantong->kelompok),
            };

            $daftar[] = [
                'id' => $kid,
                'kode' => $kantong->kode,
                'nama' => $kantong->nama,
                'kelompok' => $kantong->kelompok,
                'label_kelompok' => $kantong->label_kelompok,
                'label_ringkas' => $labelGrupRingkas,
                'nama_bank' => $kantong->nama_bank,
                'nomor_rekening' => $kantong->nomor_rekening,
                'atas_nama' => $kantong->atas_nama,
                'kode_akun' => $kantong->akunKeuangan?->kode_akun ?? '-',
                'is_aktif' => (bool) $kantong->is_aktif,
                'saldo_awal' => $saldoAwal,
                'masuk_operasional' => $masukOp,
                'keluar_operasional' => $keluarOp,
                'transfer_masuk' => $trfMasuk,
                'transfer_keluar' => $trfKeluar,
                'total_masuk' => $totalMasuk,
                'total_keluar' => $totalKeluar,
                'saldo_akhir' => $saldoAkhir,
                'jumlah_trx' => (int) ($kini->jumlah_trx ?? 0),
            ];
        }

        // Tangani transaksi lama tanpa kantong_kas_id (kid == 0) agar tidak ada selisih dengan BKU
        if ($filterKantongId === null && ($mutasiSebelum->has(0) || $mutasiPeriode->has(0))) {
            $lalu0 = $mutasiSebelum->get(0);
            $kini0 = $mutasiPeriode->get(0);
            $saldoAwal0 = round((float) ($lalu0->masuk_lalu ?? 0) - (float) ($lalu0->keluar_lalu ?? 0), 2);
            $masukOp0 = round((float) ($kini0->masuk_op ?? 0), 2);
            $keluarOp0 = round((float) ($kini0->keluar_op ?? 0), 2);
            $trfMasuk0 = round((float) ($kini0->trf_masuk ?? 0), 2);
            $trfKeluar0 = round((float) ($kini0->trf_keluar ?? 0), 2);
            $totalMasuk0 = round($masukOp0 + $trfMasuk0, 2);
            $totalKeluar0 = round($keluarOp0 + $trfKeluar0, 2);
            $saldoAkhir0 = round($saldoAwal0 + $totalMasuk0 - $totalKeluar0, 2);

            if ($saldoAwal0 != 0.0 || $totalMasuk0 != 0.0 || $totalKeluar0 != 0.0) {
                $daftar[] = [
                    'id' => 0,
                    'kode' => 'belum_terpetakan',
                    'nama' => 'Kas Umum (Belum Terpetakan)',
                    'kelompok' => KeuanganKantongKas::KELOMPOK_KAS_KECIL,
                    'label_kelompok' => 'Kas Kecil (Cash)',
                    'label_ringkas' => 'Kas Umum',
                    'nama_bank' => null,
                    'nomor_rekening' => null,
                    'atas_nama' => null,
                    'kode_akun' => '1101',
                    'is_aktif' => true,
                    'saldo_awal' => $saldoAwal0,
                    'masuk_operasional' => $masukOp0,
                    'keluar_operasional' => $keluarOp0,
                    'transfer_masuk' => $trfMasuk0,
                    'transfer_keluar' => $trfKeluar0,
                    'total_masuk' => $totalMasuk0,
                    'total_keluar' => $totalKeluar0,
                    'saldo_akhir' => $saldoAkhir0,
                    'jumlah_trx' => (int) ($kini0->jumlah_trx ?? 0),
                ];
            }
        }

        $hitungSubtotal = static function (array $items): array {
            $keys = ['saldo_awal', 'masuk_operasional', 'keluar_operasional', 'transfer_masuk', 'transfer_keluar', 'total_masuk', 'total_keluar', 'saldo_akhir'];
            $res = [];
            foreach ($keys as $k) {
                $res[$k] = round(array_sum(array_column($items, $k)), 2);
            }

            return $res;
        };

        $kasKecilItems = array_values(array_filter($daftar, fn (array $x) => $x['kelompok'] === KeuanganKantongKas::KELOMPOK_KAS_KECIL));
        $kasBesarItems = array_values(array_filter($daftar, fn (array $x) => $x['kelompok'] === KeuanganKantongKas::KELOMPOK_KAS_BESAR));
        $kasTunaiItems = array_merge($kasKecilItems, $kasBesarItems);
        $bankItems = array_values(array_filter($daftar, fn (array $x) => $x['kelompok'] === KeuanganKantongKas::KELOMPOK_BANK));

        return [
            'daftar' => $daftar,
            'subtotal_kas_kecil' => $hitungSubtotal($kasKecilItems),
            'subtotal_kas_besar' => $hitungSubtotal($kasBesarItems),
            'subtotal_kas_tunai' => $hitungSubtotal($kasTunaiItems),
            'subtotal_bank' => $hitungSubtotal($bankItems),
            'grand_total' => $hitungSubtotal($daftar),
        ];
    }

    /**
     * Hitung rekapitulasi pemasukan & pengeluaran operasional per kategori label pada rentang tanggal.
     * Mutasi transfer antar-kantong dikecualikan agar tidak menggelembungkan pendapatan/pengeluaran.
     *
     * @return array{
     *     pemasukan: Collection<int, object>,
     *     pengeluaran: Collection<int, object>,
     *     total_pemasukan: float,
     *     total_pengeluaran: float,
     *     surplus_defisit: float
     * }
     */
    public function rekapPerKategori(
        CarbonInterface $tanggalMulai,
        CarbonInterface $tanggalSelesai,
        ?int $filterKantongId = null
    ): array {
        $rows = KeuanganTransaksiKas::query()
            ->whereBetween('tanggal', [$tanggalMulai->toDateString(), $tanggalSelesai->toDateString()])
            ->whereRaw("COALESCE(jenis_mutasi, 'operasional') != 'transfer_internal'")
            ->when($filterKantongId !== null, fn ($q) => $q->where('kantong_kas_id', $filterKantongId))
            ->selectRaw('jenis, label_kategori, COUNT(*) as jumlah_trx, SUM(nominal) as total_nominal')
            ->groupBy('jenis', 'label_kategori')
            ->orderByDesc('total_nominal')
            ->get();

        $pemasukan = $rows->where('jenis', 'masuk')->values();
        $pengeluaran = $rows->where('jenis', 'keluar')->values();
        $totalMasuk = round((float) $pemasukan->sum('total_nominal'), 2);
        $totalKeluar = round((float) $pengeluaran->sum('total_nominal'), 2);

        return [
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran,
            'total_pemasukan' => $totalMasuk,
            'total_pengeluaran' => $totalKeluar,
            'surplus_defisit' => round($totalMasuk - $totalKeluar, 2),
        ];
    }

    /**
     * Susun data laporan keuangan lengkap terintegrasi (dipakai Cetak A4 PDF maupun Ekspor Excel .xlsx).
     *
     * @return array<string, mixed>
     */
    public function susunDataLaporanLengkap(Request $request): array
    {
        $rentang = $this->resolusiRentangPeriode($request);
        $jenis = (string) $request->query('jenis', 'bku');
        $kategoriId = $request->query('kategori_id') ? (int) $request->query('kategori_id') : null;
        $kantongKasId = $request->query('kantong_kas_id') ? (int) $request->query('kantong_kas_id') : null;

        /** @var Carbon $tanggalMulai */
        $tanggalMulai = $rentang['tanggal_mulai'];
        /** @var Carbon $tanggalSelesai */
        $tanggalSelesai = $rentang['tanggal_selesai'];

        $ringkasanKantong = $this->ringkasanSaldoPerKantong($tanggalMulai, $tanggalSelesai, $kantongKasId);
        $rekapKategori = $this->rekapPerKategori($tanggalMulai, $tanggalSelesai, $kantongKasId);

        // Saldo awal & mutasi BKU sesuai filter kantong
        $saldoAwal = (float) $ringkasanKantong['grand_total']['saldo_awal'];

        $kasQuery = KeuanganTransaksiKas::with(['kategoriLabel', 'kantongKas', 'pembuat'])
            ->whereBetween('tanggal', [$tanggalMulai->toDateString(), $tanggalSelesai->toDateString()]);

        if ($kantongKasId !== null) {
            $kasQuery->where('kantong_kas_id', $kantongKasId);
        }

        if (in_array($jenis, ['masuk', 'keluar'], true)) {
            $kasQuery->where('jenis', $jenis);
        }

        if ($kategoriId !== null) {
            $kasQuery->where('kategori_label_id', $kategoriId);
        }

        $daftarKas = $kasQuery->orderBy('tanggal')
            ->orderBy('id')
            ->get();

        $totalMasukPeriode = round((float) $daftarKas->where('jenis', 'masuk')->sum('nominal'), 2);
        $totalKeluarPeriode = round((float) $daftarKas->where('jenis', 'keluar')->sum('nominal'), 2);
        $saldoAkhir = round($saldoAwal + $totalMasukPeriode - $totalKeluarPeriode, 2);

        $kategoriTerpilih = $kategoriId ? KeuanganKategoriLabel::find($kategoriId) : null;
        $kantongTerpilih = $kantongKasId ? KeuanganKantongKas::find($kantongKasId) : null;

        // Hitung saldo akun COA secara presisi:
        // - Akun Laba Rugi (Pendapatan & Beban): mutasi pada rentang [$tanggalMulai .. $tanggalSelesai]
        // - Akun Neraca (Aset, Kewajiban, Ekuitas): saldo awal + mutasi kumulatif hingga $tanggalSelesai
        $mutasiLabaRugi = JurnalDetail::query()
            ->join('jurnal_transaksi', 'jurnal_detail.jurnal_transaksi_id', '=', 'jurnal_transaksi.id')
            ->whereBetween('jurnal_transaksi.tanggal', [$tanggalMulai->toDateString(), $tanggalSelesai->toDateString()])
            ->selectRaw('jurnal_detail.akun_keuangan_id, SUM(jurnal_detail.debit) as sum_debit, SUM(jurnal_detail.kredit) as sum_kredit')
            ->groupBy('jurnal_detail.akun_keuangan_id')
            ->get()
            ->keyBy('akun_keuangan_id');

        $mutasiNeraca = JurnalDetail::query()
            ->join('jurnal_transaksi', 'jurnal_detail.jurnal_transaksi_id', '=', 'jurnal_transaksi.id')
            ->where('jurnal_transaksi.tanggal', '<=', $tanggalSelesai->toDateString())
            ->selectRaw('jurnal_detail.akun_keuangan_id, SUM(jurnal_detail.debit) as sum_debit, SUM(jurnal_detail.kredit) as sum_kredit')
            ->groupBy('jurnal_detail.akun_keuangan_id')
            ->get()
            ->keyBy('akun_keuangan_id');

        $semuaAkun = AkunKeuangan::orderBy('kode_akun')->get()->map(function (AkunKeuangan $ak) use ($mutasiLabaRugi, $mutasiNeraca): AkunKeuangan {
            $isLabaRugi = in_array($ak->kategori, ['pendapatan', 'beban'], true);
            $row = $isLabaRugi ? $mutasiLabaRugi->get($ak->id) : $mutasiNeraca->get($ak->id);

            $ak->setAttribute('total_debit', (float) ($row->sum_debit ?? 0));
            $ak->setAttribute('total_kredit', (float) ($row->sum_kredit ?? 0));
            if ($isLabaRugi) {
                // Untuk Laba Rugi per periode, saldo periode dihitung murni dari mutasi periode terpilih
                $ak->setAttribute('saldo_awal', 0.0);
            }

            return $ak;
        });

        return [
            'mode' => $rentang['mode'],
            'tahun' => $rentang['tahun'],
            'bulan' => $rentang['bulan'],
            'paruh' => $rentang['paruh'],
            'jenis' => $jenis,
            'labelPeriode' => $rentang['label_periode'],
            'tanggalMulai' => $tanggalMulai,
            'tanggalSelesai' => $tanggalSelesai,
            'saldoAwal' => $saldoAwal,
            'daftarKas' => $daftarKas,
            'totalMasukPeriode' => $totalMasukPeriode,
            'totalKeluarPeriode' => $totalKeluarPeriode,
            'saldoAkhir' => $saldoAkhir,
            'kategoriTerpilih' => $kategoriTerpilih,
            'kantongTerpilih' => $kantongTerpilih,
            'ringkasanKantong' => $ringkasanKantong,
            'rekapKategori' => $rekapKategori,
            'semuaAkun' => $semuaAkun,
            'akunPendapatan' => $semuaAkun->where('kategori', 'pendapatan')->values(),
            'akunBeban' => $semuaAkun->where('kategori', 'beban')->values(),
            'akunAset' => $semuaAkun->where('kategori', 'aset')->values(),
            'akunKewajiban' => $semuaAkun->where('kategori', 'kewajiban')->values(),
            'akunEkuitas' => $semuaAkun->where('kategori', 'ekuitas')->values(),
        ];
    }

    /**
     * Ekspor Laporan Keuangan Lengkap ke Excel (.xlsx) Multi-Sheet:
     * Sheet 1: Rangkuman Kas & Bank (Kas Kecil, Kas Besar, Bank A/BNI, Bank B/BJB, Grand Total)
     * Sheet 2: Rekap per Kategori Pemasukan & Pengeluaran
     * Sheet 3: Buku Kas Umum (BKU) Kronologis lengkap dengan Sumber Dana
     * Sheet 4: Laba Rugi & Neraca Saldo COA
     *
     * @param  array<string, mixed>  $data
     * @return array{path: string, filename: string}
     */
    public function eksporExcel(array $data): array
    {
        $fmt = static fn (float $n): string => number_format($n, 0, ',', '.');
        $ringkasan = $data['ringkasanKantong'];
        $rekapKat = $data['rekapKategori'];
        $daftarKas = $data['daftarKas'];

        // --- SHEET 1: RANGKUMAN KAS & BANK ---
        $barisKantong = [
            ['LEMBAGA', (string) setting('nama_lembaga', 'PKBM Pintar Berbakat'), '', '', '', '', '', '', ''],
            ['PERIODE', (string) $data['labelPeriode'], '', '', '', '', '', '', ''],
            ['DICETAK', now()->translatedFormat('d F Y H:i').' WIB', '', '', '', '', '', '', ''],
            ['', '', '', '', '', '', '', '', ''],
        ];
        foreach ($ringkasan['daftar'] as $idx => $item) {
            $barisKantong[] = [
                (string) ($idx + 1),
                (string) $item['label_ringkas'],
                (string) $item['nama'],
                (string) ($item['nomor_rekening'] ?: '-'),
                (string) $item['kode_akun'],
                $fmt((float) $item['saldo_awal']),
                $fmt((float) $item['total_masuk']),
                $fmt((float) $item['total_keluar']),
                $fmt((float) $item['saldo_akhir']),
            ];
        }
        $barisKantong[] = ['', '', '', '', '', '', '', '', ''];
        $barisKantong[] = [
            '', 'SUBTOTAL', 'Total Kas Kecil', '-', '-',
            $fmt($ringkasan['subtotal_kas_kecil']['saldo_awal']),
            $fmt($ringkasan['subtotal_kas_kecil']['total_masuk']),
            $fmt($ringkasan['subtotal_kas_kecil']['total_keluar']),
            $fmt($ringkasan['subtotal_kas_kecil']['saldo_akhir']),
        ];
        $barisKantong[] = [
            '', 'SUBTOTAL', 'Total Kas Besar', '-', '-',
            $fmt($ringkasan['subtotal_kas_besar']['saldo_awal']),
            $fmt($ringkasan['subtotal_kas_besar']['total_masuk']),
            $fmt($ringkasan['subtotal_kas_besar']['total_keluar']),
            $fmt($ringkasan['subtotal_kas_besar']['saldo_akhir']),
        ];
        $barisKantong[] = [
            '', 'SUBTOTAL', 'Total Seluruh Bank', '-', '-',
            $fmt($ringkasan['subtotal_bank']['saldo_awal']),
            $fmt($ringkasan['subtotal_bank']['total_masuk']),
            $fmt($ringkasan['subtotal_bank']['total_keluar']),
            $fmt($ringkasan['subtotal_bank']['saldo_akhir']),
        ];
        $barisKantong[] = [
            '', 'GRAND TOTAL', 'TOTAL LIKUIDITAS KAS & BANK LEMBAGA', '-', '-',
            $fmt($ringkasan['grand_total']['saldo_awal']),
            $fmt($ringkasan['grand_total']['total_masuk']),
            $fmt($ringkasan['grand_total']['total_keluar']),
            $fmt($ringkasan['grand_total']['saldo_akhir']),
        ];

        // --- SHEET 2: REKAP PER KATEGORI ---
        $barisKategori = [];
        $noK = 1;
        foreach ($rekapKat['pemasukan'] as $pm) {
            $barisKategori[] = [
                (string) ($noK++),
                'Pemasukan',
                (string) $pm->label_kategori,
                (string) $pm->jumlah_trx,
                $fmt((float) $pm->total_nominal),
            ];
        }
        $barisKategori[] = ['', 'SUBTOTAL', 'TOTAL PEMASUKAN OPERASIONAL', '', $fmt((float) $rekapKat['total_pemasukan'])];
        foreach ($rekapKat['pengeluaran'] as $pk) {
            $barisKategori[] = [
                (string) ($noK++),
                'Pengeluaran',
                (string) $pk->label_kategori,
                (string) $pk->jumlah_trx,
                $fmt((float) $pk->total_nominal),
            ];
        }
        $barisKategori[] = ['', 'SUBTOTAL', 'TOTAL PENGELUARAN OPERASIONAL', '', $fmt((float) $rekapKat['total_pengeluaran'])];
        $barisKategori[] = [
            '',
            'RINGKASAN',
            $rekapKat['surplus_defisit'] >= 0 ? 'SURPLUS OPERASIONAL PERIODE' : 'DEFISIT OPERASIONAL PERIODE',
            '',
            $fmt((float) $rekapKat['surplus_defisit']),
        ];

        // --- SHEET 3: BUKU KAS UMUM (BKU) ---
        $saldoBerjalan = (float) $data['saldoAwal'];
        $barisBku = [
            [
                '-',
                $data['tanggalMulai']->format('d/m/Y'),
                '-',
                $data['kantongTerpilih'] ? $data['kantongTerpilih']->nama : 'Semua Kantong',
                'Saldo Awal',
                'Saldo Awal Periode',
                'Saldo Awal Kumulatif sebelum '.$data['tanggalMulai']->format('d/m/Y'),
                '-',
                '0',
                '0',
                $fmt($saldoBerjalan),
            ],
        ];

        foreach ($daftarKas as $idx => $k) {
            if ($k->jenis === 'masuk') {
                $saldoBerjalan += (float) $k->nominal;
            } else {
                $saldoBerjalan -= (float) $k->nominal;
            }
            $barisBku[] = [
                (string) ($idx + 1),
                $k->tanggal ? $k->tanggal->format('d/m/Y') : '-',
                (string) $k->nomor_transaksi,
                (string) $k->label_kantong,
                $k->jenis_mutasi === 'transfer_internal' ? 'Transfer Internal' : 'Operasional',
                (string) $k->label_kategori,
                (string) ($k->keterangan ?: '-'),
                (string) ($k->nama_pihak ?: '-'),
                $k->jenis === 'masuk' ? $fmt((float) $k->nominal) : '0',
                $k->jenis === 'keluar' ? $fmt((float) $k->nominal) : '0',
                $fmt($saldoBerjalan),
            ];
        }
        $barisBku[] = [
            '', '', '', '', '', '',
            'TOTAL MUTASI PERIODE & SALDO AKHIR',
            '',
            $fmt((float) $data['totalMasukPeriode']),
            $fmt((float) $data['totalKeluarPeriode']),
            $fmt((float) $data['saldoAkhir']),
        ];

        // --- SHEET 4: LABA RUGI & NERACA SALDO ---
        $barisAkuntansi = [
            ['---', 'BAGIAN I: LABA RUGI / SURPLUS-DEFISIT PERIODE', '', '', ''],
        ];
        $totPend = 0.0;
        foreach ($data['akunPendapatan'] as $ak) {
            $val = (float) $ak->saldo_akhir;
            $totPend += $val;
            $barisAkuntansi[] = [(string) $ak->kode_akun, (string) $ak->nama_akun, 'Pendapatan', '0', $fmt($val)];
        }
        $barisAkuntansi[] = ['', 'TOTAL PENDAPATAN', '', '', $fmt($totPend)];
        $totBeb = 0.0;
        foreach ($data['akunBeban'] as $ak) {
            $val = (float) $ak->saldo_akhir;
            $totBeb += $val;
            $barisAkuntansi[] = [(string) $ak->kode_akun, (string) $ak->nama_akun, 'Beban', $fmt($val), '0'];
        }
        $barisAkuntansi[] = ['', 'TOTAL BEBAN', '', $fmt($totBeb), ''];
        $barisAkuntansi[] = ['', 'SURPLUS / DEFISIT BERSIH', '', '', $fmt($totPend - $totBeb)];
        $barisAkuntansi[] = ['', '', '', '', ''];
        $barisAkuntansi[] = ['---', 'BAGIAN II: NERACA SALDO PER '.$data['tanggalSelesai']->format('d/m/Y'), '', '', ''];
        foreach ($data['semuaAkun'] as $ak) {
            $deb = $ak->saldo_normal === 'debit' ? (float) $ak->saldo_akhir : 0.0;
            $kred = $ak->saldo_normal === 'kredit' ? (float) $ak->saldo_akhir : 0.0;
            $barisAkuntansi[] = [(string) $ak->kode_akun, (string) $ak->nama_akun, ucfirst((string) $ak->kategori), $fmt($deb), $fmt($kred)];
        }

        $sheets = [
            [
                'nama' => 'Rangkuman Kas & Bank',
                'header' => ['No', 'Kelompok', 'Nama Kantong / Bank', 'No. Rekening', 'Kode COA', 'Saldo Awal (Rp)', 'Total Masuk (Rp)', 'Total Keluar (Rp)', 'Saldo Akhir (Rp)'],
                'baris' => $barisKantong,
                'lebar_kolom' => [6, 14, 30, 20, 12, 18, 18, 18, 20],
                'kolom_teks' => [3, 4],
            ],
            [
                'nama' => 'Rekap per Kategori',
                'header' => ['No', 'Jenis', 'Kategori Transaksi', 'Jumlah Trx', 'Total Nominal (Rp)'],
                'baris' => $barisKategori,
                'lebar_kolom' => [6, 16, 40, 14, 22],
            ],
            [
                'nama' => 'Buku Kas Umum',
                'header' => ['No', 'Tanggal', 'No. Transaksi', 'Sumber / Kantong Dana', 'Sifat Mutasi', 'Kategori', 'Uraian', 'Pihak Terkait', 'Pemasukan (Rp)', 'Pengeluaran (Rp)', 'Saldo Berjalan (Rp)'],
                'baris' => $barisBku,
                'lebar_kolom' => [6, 13, 18, 24, 16, 26, 38, 24, 18, 18, 20],
                'kolom_teks' => [2],
            ],
            [
                'nama' => 'Laba Rugi & Neraca',
                'header' => ['Kode Akun', 'Nama Akun', 'Kategori', 'Debit (Rp)', 'Kredit (Rp)'],
                'baris' => $barisAkuntansi,
                'lebar_kolom' => [14, 42, 16, 20, 20],
                'kolom_teks' => [0],
            ],
        ];

        $slugPeriode = Str::slug($data['tanggalMulai']->format('Ymd').'_'.$data['tanggalSelesai']->format('Ymd'), '_');
        $filename = "Laporan_Keuangan_SIMPIKAT_{$slugPeriode}.xlsx";
        $tempPath = storage_path('app/temp/ekspor_keuangan_'.Str::random(10).'.xlsx');

        $this->excel->tulisXlsx($sheets, $tempPath);

        return [
            'path' => $tempPath,
            'filename' => $filename,
        ];
    }
}
