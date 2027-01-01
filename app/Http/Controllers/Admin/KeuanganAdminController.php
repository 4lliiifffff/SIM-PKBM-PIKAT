<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SimpanAkunKeuanganRequest;
use App\Http\Requests\Admin\SimpanJurnalRequest;
use App\Models\AkunKeuangan;
use App\Models\JurnalDetail;
use App\Models\JurnalTransaksi;
use App\Models\KeuanganKantongKas;
use App\Models\KeuanganKategoriLabel;
use App\Models\KeuanganTransaksiKas;
use App\Models\LogAudit;
use App\Services\Keamanan\LayananOtorisasiBerkas;
use App\Services\Keuangan\LayananLaporanKeuangan;
use App\Services\LayananUrutan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class KeuanganAdminController extends Controller
{
    public function __construct(
        protected LayananLaporanKeuangan $layananLaporan
    ) {}

    /**
     * Halaman Utama: Buku Kas Sederhana, Kantong Sumber Dana, & Manajemen Keuangan Lembaga.
     */
    public function index(Request $request): View
    {
        // Default tab diarahkan ke kas_harian agar ramah staf non-akuntan
        $tab = (string) $request->query('tab', 'kas_harian');
        $tahun = (int) $request->query('tahun', date('Y'));
        $bulan = $request->query('bulan') ? (int) $request->query('bulan') : null;
        $jenis = (string) $request->query('jenis', 'semua');
        $kategoriId = $request->query('kategori_id') ? (int) $request->query('kategori_id') : null;
        $kantongId = $request->query('kantong_kas_id') ? (int) $request->query('kantong_kas_id') : null;
        $cari = (string) $request->query('q', '');
        $akunId = $request->query('akun_id') ? (int) $request->query('akun_id') : null;

        // 1. Data Pencatatan Kas Harian Sederhana (Label, Sumber Dana / Kantong, & Nilai)
        $kasQuery = KeuanganTransaksiKas::with(['kategoriLabel', 'kantongKas', 'pasanganTransaksi.kantongKas', 'pembuat'])
            ->whereYear('tanggal', $tahun);

        if ($bulan) {
            $kasQuery->whereMonth('tanggal', $bulan);
        }

        if (in_array($jenis, ['masuk', 'keluar'], true)) {
            $kasQuery->where('jenis', $jenis);
        }

        if ($kategoriId) {
            $kasQuery->where('kategori_label_id', $kategoriId);
        }

        if ($kantongId) {
            $kasQuery->where('kantong_kas_id', $kantongId);
        }

        if (! empty($cari)) {
            $kasQuery->where(function ($q) use ($cari) {
                $q->where('nomor_transaksi', 'like', "%{$cari}%")
                    ->orWhere('keterangan', 'like', "%{$cari}%")
                    ->orWhere('nama_pihak', 'like', "%{$cari}%")
                    ->orWhere('label_kategori', 'like', "%{$cari}%")
                    ->orWhere('nama_kantong_kas', 'like', "%{$cari}%");
            });
        }

        $daftarKasHarian = $kasQuery->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(20, ['*'], 'halaman_kas')
            ->withQueryString();

        $kategoriMasuk = KeuanganKategoriLabel::pemasukan()->orderBy('urutan')->get();
        $kategoriKeluar = KeuanganKategoriLabel::pengeluaran()->orderBy('urutan')->get();
        $daftarSemuaKategori = KeuanganKategoriLabel::with('akunPemetaan')->orderBy('jenis')->orderBy('urutan')->get();

        // Daftar Sumber Dana / Kantong Kas & Bank (Kas Kecil, Kas Besar, Bank BNI, Bank BJB, dst.)
        $daftarKantongKas = KeuanganKantongKas::with('akunKeuangan')->aktif()->get();
        $semuaKantongKas = KeuanganKantongKas::with('akunKeuangan')->orderBy('urutan')->orderBy('id')->get();
        $kantongDefault = KeuanganKantongKas::ambilDefault();

        // Ringkasan Saldo per Kantong Sumber Dana (Kas Kecil, Kas Besar, Bank BNI, Bank BJB)
        $tglMulaiPeriode = $bulan
            ? Carbon::create($tahun, $bulan, 1)->startOfMonth()
            : Carbon::create($tahun, 1, 1)->startOfDay();
        $tglSelesaiPeriode = $bulan
            ? Carbon::create($tahun, $bulan, 1)->endOfMonth()->endOfDay()
            : Carbon::create($tahun, 12, 31)->endOfDay();
        $ringkasanKantong = $this->layananLaporan->ringkasanSaldoPerKantong($tglMulaiPeriode, $tglSelesaiPeriode);

        // Statistik Kas Operasional Terkonsolidasi (Transfer antar-kantong dikecualikan agar tidak menggelembung)
        $baseStatistik = KeuanganTransaksiKas::whereYear('tanggal', $tahun)
            ->whereRaw("COALESCE(jenis_mutasi, 'operasional') != 'transfer_internal'");
        if ($bulan) {
            $baseStatistik->whereMonth('tanggal', $bulan);
        }
        if ($kantongId) {
            $baseStatistik->where('kantong_kas_id', $kantongId);
        }

        $statKas = (clone $baseStatistik)->selectRaw("
            SUM(CASE WHEN jenis = 'masuk' THEN nominal ELSE 0 END) as total_masuk,
            SUM(CASE WHEN jenis = 'keluar' THEN nominal ELSE 0 END) as total_keluar,
            SUM(CASE WHEN jenis = 'masuk' THEN 1 ELSE 0 END) as count_masuk,
            SUM(CASE WHEN jenis = 'keluar' THEN 1 ELSE 0 END) as count_keluar
        ")->first();

        $totalKasMasuk = (float) ($statKas->total_masuk ?? 0);
        $totalKasKeluar = (float) ($statKas->total_keluar ?? 0);
        $jumlahTransaksiMasuk = (int) ($statKas->count_masuk ?? 0);
        $jumlahTransaksiKeluar = (int) ($statKas->count_keluar ?? 0);
        $saldoKasHarian = $totalKasMasuk - $totalKasKeluar;

        // 2. Data Laporan Akuntansi di Belakang Layar (Buku Besar & COA)
        $daftarAkun = AkunKeuangan::withSum('jurnalDetail as total_debit', 'debit')
            ->withSum('jurnalDetail as total_kredit', 'kredit')
            ->orderBy('kode_akun')
            ->get();

        if ($akunId) {
            $akunTerpilih = AkunKeuangan::find($akunId) ?? $daftarAkun->first();
        } else {
            $akunTerpilih = $daftarAkun->where('kode_akun', '1101')->first() ?? $daftarAkun->first();
        }

        $mutasiBukuBesar = collect();
        $saldoAwal = 0.0;
        $totalDebitBuku = 0.0;
        $totalKreditBuku = 0.0;
        $saldoAkhirBuku = 0.0;

        if ($akunTerpilih) {
            $saldoAwal = (float) $akunTerpilih->saldo_awal;

            $mutasiQuery = JurnalDetail::with('transaksi')
                ->where('akun_keuangan_id', $akunTerpilih->id)
                ->whereHas('transaksi', function ($q) use ($tahun) {
                    $q->whereYear('tanggal', $tahun);
                })
                ->join('jurnal_transaksi', 'jurnal_detail.jurnal_transaksi_id', '=', 'jurnal_transaksi.id')
                ->orderBy('jurnal_transaksi.tanggal')
                ->orderBy('jurnal_transaksi.id')
                ->select('jurnal_detail.*');

            $mutasiBukuBesar = $mutasiQuery->get();

            $totalDebitBuku = (float) $mutasiBukuBesar->sum('debit');
            $totalKreditBuku = (float) $mutasiBukuBesar->sum('kredit');

            if ($akunTerpilih->saldo_normal === 'debit') {
                $saldoAkhirBuku = $saldoAwal + $totalDebitBuku - $totalKreditBuku;
            } else {
                $saldoAkhirBuku = $saldoAwal + $totalKreditBuku - $totalDebitBuku;
            }
        }

        $daftarJurnal = JurnalTransaksi::with(['detail.akun', 'pembuat'])
            ->whereYear('tanggal', $tahun)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(15, ['*'], 'halaman_jurnal');

        $totalAsetKas = $daftarAkun->where('kategori', 'aset')->sum(fn ($a) => $a->saldo_akhir);
        $totalKewajiban = $daftarAkun->where('kategori', 'kewajiban')->sum(fn ($a) => $a->saldo_akhir);
        $totalPendapatan = $daftarAkun->where('kategori', 'pendapatan')->sum(fn ($a) => $a->saldo_akhir);
        $totalBeban = $daftarAkun->where('kategori', 'beban')->sum(fn ($a) => $a->saldo_akhir);
        $surplusDefisit = $totalPendapatan - $totalBeban;

        $ringkasan = [
            'total_aset' => $totalAsetKas,
            'total_kewajiban' => $totalKewajiban,
            'total_pendapatan' => $totalPendapatan,
            'total_beban' => $totalBeban,
            'surplus_defisit' => $surplusDefisit,
        ];

        return view('admin.keuangan.index', compact(
            'tab',
            'tahun',
            'bulan',
            'jenis',
            'kategoriId',
            'kantongId',
            'cari',
            'daftarKasHarian',
            'kategoriMasuk',
            'kategoriKeluar',
            'daftarSemuaKategori',
            'daftarKantongKas',
            'semuaKantongKas',
            'kantongDefault',
            'ringkasanKantong',
            'totalKasMasuk',
            'totalKasKeluar',
            'jumlahTransaksiMasuk',
            'jumlahTransaksiKeluar',
            'saldoKasHarian',
            'daftarAkun',
            'akunTerpilih',
            'mutasiBukuBesar',
            'saldoAwal',
            'totalDebitBuku',
            'totalKreditBuku',
            'saldoAkhirBuku',
            'daftarJurnal',
            'ringkasan'
        ));
    }

    /**
     * Simpan Transaksi Kas Sederhana (Label, Sumber Dana / Kantong, & Nilai).
     * Otomatis melakukan sinkronisasi pemetaan jurnal akuntansi ke COA kantong terpilih di balik layar.
     */
    public function simpanKasSederhana(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jenis' => 'required|in:masuk,keluar',
            'kantong_kas_id' => 'nullable|exists:keuangan_kantong_kas,id',
            'kategori_label_id' => 'required|exists:keuangan_kategori_label,id',
            'nominal' => 'required|numeric|min:1',
            'keterangan' => 'nullable|string|max:500',
            'nama_pihak' => 'nullable|string|max:150',
            'file_bukti' => 'nullable|file|mimes:jpeg,jpg,png,webp,pdf|max:5120',
        ]);

        $kategori = KeuanganKategoriLabel::findOrFail($validated['kategori_label_id']);
        $kantong = ! empty($validated['kantong_kas_id'])
            ? KeuanganKantongKas::findOrFail((int) $validated['kantong_kas_id'])
            : KeuanganKantongKas::ambilDefault();

        $filePath = null;

        if ($request->hasFile('file_bukti')) {
            $filePath = $request->file('file_bukti')->store('bukti_kas', 'local');
        }

        $nomorTrx = KeuanganTransaksiKas::generateNomorTransaksi($validated['jenis']);
        $nominal = (float) $validated['nominal'];

        DB::beginTransaction();
        try {
            // 1. Simpan Transaksi Kas Sederhana beserta sumber dana / kantong kas
            $transaksiKas = KeuanganTransaksiKas::create([
                'nomor_transaksi' => $nomorTrx,
                'tanggal' => $validated['tanggal'],
                'jenis' => $validated['jenis'],
                'kantong_kas_id' => $kantong?->id,
                'nama_kantong_kas' => $kantong?->nama,
                'jenis_mutasi' => 'operasional',
                'kategori_label_id' => $kategori->id,
                'label_kategori' => $kategori->nama_label,
                'nominal' => $nominal,
                'keterangan' => $validated['keterangan'] ?? null,
                'nama_pihak' => $validated['nama_pihak'] ?? null,
                'file_bukti' => $filePath,
                'created_by' => auth()->id(),
            ]);

            // 2. Pemetaan Otomatis ke Jurnal Umum Double-Entry di Balik Layar
            $transaksiKas->sinkronkanJurnal('kas_harian');

            $infoKantong = $kantong ? " [{$kantong->nama}]" : '';
            LogAudit::catat(
                'catat_kas',
                "Mencatat kas {$validated['jenis']} {$nomorTrx}{$infoKantong} sebesar Rp ".number_format($nominal, 0, ',', '.')." ({$kategori->nama_label})"
            );

            DB::commit();

            return redirect()->route('admin.keuangan.index', ['tab' => 'kas_harian'])
                ->with('sukses', "Transaksi kas {$nomorTrx}{$infoKantong} sebesar Rp ".number_format($nominal, 0, ',', '.').' berhasil dicatat.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal mencatat transaksi kas: '.$e->getMessage());
        }
    }

    /**
     * Edit Transaksi Kas Sederhana (mendukung edit ulang kategori & sumber dana/kantong kas
     * untuk seluruh transaksi operasional, serta edit nominal/tanggal/uraian untuk transaksi kas manual).
     * Otomatis melakukan resinkronisasi Jurnal Umum & Buku Besar di balik layar.
     */
    public function updateKasSederhana(Request $request, KeuanganTransaksiKas $transaksi): RedirectResponse
    {
        if ($transaksi->jenis_mutasi === 'transfer_internal') {
            return redirect()->back()->with(
                'error',
                'Mutasi transfer antar-kantong tidak dapat diedit parsial. Hapus transfer lama lalu catat transfer baru agar saldo berpasangan tetap seimbang.'
            );
        }

        $isSubLedger = $transaksi->sumberSubLedgerTerkait() !== null;

        $rules = [
            'kategori_label_id' => 'required|exists:keuangan_kategori_label,id',
            'kantong_kas_id' => 'required|exists:keuangan_kantong_kas,id',
        ];

        if (! $isSubLedger) {
            $rules['tanggal'] = 'required|date';
            $rules['nominal'] = 'required|numeric|min:1';
            $rules['keterangan'] = 'nullable|string|max:500';
            $rules['nama_pihak'] = 'nullable|string|max:150';
            $rules['file_bukti'] = 'nullable|file|mimes:jpeg,jpg,png,webp,pdf|max:5120';
        }

        $validated = $request->validate($rules);

        $kategori = KeuanganKategoriLabel::findOrFail((int) $validated['kategori_label_id']);
        if ($kategori->jenis !== $transaksi->jenis) {
            return redirect()->back()->with(
                'error',
                "Kategori '{$kategori->nama_label}' bertipe {$kategori->jenis}, tidak sesuai dengan jenis transaksi ({$transaksi->jenis})."
            );
        }

        $kantong = KeuanganKantongKas::findOrFail((int) $validated['kantong_kas_id']);

        DB::beginTransaction();
        try {
            $dataLama = $transaksi->toArray();

            $payloadUpdate = [
                'kategori_label_id' => $kategori->id,
                'label_kategori' => $kategori->nama_label,
                'kantong_kas_id' => $kantong->id,
                'nama_kantong_kas' => $kantong->nama,
            ];

            if (! $isSubLedger) {
                $payloadUpdate['tanggal'] = $validated['tanggal'];
                $payloadUpdate['nominal'] = (float) $validated['nominal'];
                $payloadUpdate['keterangan'] = $validated['keterangan'] ?? null;
                $payloadUpdate['nama_pihak'] = $validated['nama_pihak'] ?? null;

                if ($request->hasFile('file_bukti')) {
                    LayananOtorisasiBerkas::hapusBerkas($transaksi->file_bukti);
                    $payloadUpdate['file_bukti'] = $request->file('file_bukti')->store('bukti_kas', 'local');
                }
            }

            $transaksi->update($payloadUpdate);
            $transaksi->resinkronkanJurnal();

            LogAudit::catat(
                tindakan: 'update_kas',
                modul: 'keuangan',
                targetId: $transaksi->id,
                lama: $dataLama,
                baru: $transaksi->fresh()->toArray()
            );

            DB::commit();

            return redirect()->route('admin.keuangan.index', ['tab' => 'kas_harian'])
                ->with('sukses', "Transaksi {$transaksi->nomor_transaksi} berhasil diperbarui ({$kategori->nama_label} pada {$kantong->nama}) dan Jurnal Umum ikut disinkronkan.");
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui transaksi kas: '.$e->getMessage());
        }
    }

    /**
     * Catat Transfer / Pindah Buku Antar-Kantong Sumber Dana (contoh: Tarik Tunai Bank BNI ke Kas Kecil,
     * atau Setor Kas Besar ke Bank BJB).
     * Tidak menggelembungkan pendapatan maupun beban operasional lembaga.
     */
    public function simpanTransferKantong(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'kantong_asal_id' => 'required|exists:keuangan_kantong_kas,id',
            'kantong_tujuan_id' => 'required|exists:keuangan_kantong_kas,id|different:kantong_asal_id',
            'nominal' => 'required|numeric|min:1000',
            'keterangan' => 'nullable|string|max:500',
        ], [
            'kantong_tujuan_id.different' => 'Kantong sumber dana tujuan harus berbeda dari kantong asal.',
        ]);

        $asal = KeuanganKantongKas::findOrFail((int) $validated['kantong_asal_id']);
        $tujuan = KeuanganKantongKas::findOrFail((int) $validated['kantong_tujuan_id']);
        $nominal = round((float) $validated['nominal'], 2);
        $catatan = trim((string) ($validated['keterangan'] ?? ''));

        DB::beginTransaction();
        try {
            $coaAsal = $asal->pastikanAkunCoa();
            $coaTujuan = $tujuan->pastikanAkunCoa();

            $noKeluar = KeuanganTransaksiKas::generateNomorTransaksi('keluar');
            $noMasuk = KeuanganTransaksiKas::generateNomorTransaksi('masuk');
            $uraianKeluar = "Pindah buku ke {$tujuan->nama}".($catatan !== '' ? " - {$catatan}" : '');
            $uraianMasuk = "Pindah buku dari {$asal->nama}".($catatan !== '' ? " - {$catatan}" : '');

            $kasKeluar = KeuanganTransaksiKas::create([
                'nomor_transaksi' => $noKeluar,
                'tanggal' => $validated['tanggal'],
                'jenis' => 'keluar',
                'kantong_kas_id' => $asal->id,
                'nama_kantong_kas' => $asal->nama,
                'jenis_mutasi' => 'transfer_internal',
                'kategori_label_id' => null,
                'label_kategori' => 'Transfer Antar-Kantong',
                'nominal' => $nominal,
                'keterangan' => Str::limit($uraianKeluar, 250),
                'nama_pihak' => $tujuan->nama,
                'created_by' => auth()->id(),
            ]);

            $kasMasuk = KeuanganTransaksiKas::create([
                'nomor_transaksi' => $noMasuk,
                'tanggal' => $validated['tanggal'],
                'jenis' => 'masuk',
                'kantong_kas_id' => $tujuan->id,
                'nama_kantong_kas' => $tujuan->nama,
                'jenis_mutasi' => 'transfer_internal',
                'pasangan_transaksi_id' => $kasKeluar->id,
                'kategori_label_id' => null,
                'label_kategori' => 'Transfer Antar-Kantong',
                'nominal' => $nominal,
                'keterangan' => Str::limit($uraianMasuk, 250),
                'nama_pihak' => $asal->nama,
                'created_by' => auth()->id(),
            ]);

            $kasKeluar->update(['pasangan_transaksi_id' => $kasMasuk->id]);

            if ($coaAsal && $coaTujuan) {
                $uraianJurnal = Str::limit("Transfer Antar-Kantong: {$asal->nama} ke {$tujuan->nama}".($catatan !== '' ? " ({$catatan})" : ''), 250);
                $jurnal = JurnalTransaksi::create([
                    'nomor_transaksi' => JurnalTransaksi::buatNomorTransaksi(),
                    'tanggal' => $validated['tanggal'],
                    'nomor_referensi' => $noKeluar,
                    'sumber_transaksi' => 'transfer_kantong',
                    'uraian' => $uraianJurnal,
                    'total_nominal' => $nominal,
                    'created_by' => auth()->id(),
                ]);

                // Debit COA Kantong Tujuan, Kredit COA Kantong Asal (Aset ke Aset)
                JurnalDetail::create([
                    'jurnal_transaksi_id' => $jurnal->id,
                    'akun_keuangan_id' => $coaTujuan->id,
                    'debit' => $nominal,
                    'kredit' => 0,
                    'keterangan' => Str::limit("Transfer Masuk [{$tujuan->nama}] dari {$asal->nama}", 250),
                ]);
                JurnalDetail::create([
                    'jurnal_transaksi_id' => $jurnal->id,
                    'akun_keuangan_id' => $coaAsal->id,
                    'debit' => 0,
                    'kredit' => $nominal,
                    'keterangan' => Str::limit("Transfer Keluar [{$asal->nama}] ke {$tujuan->nama}", 250),
                ]);
            }

            LogAudit::catat(
                'transfer_kantong_kas',
                "Transfer antar-kantong Rp ".number_format($nominal, 0, ',', '.')." dari {$asal->nama} ke {$tujuan->nama} ({$noKeluar} / {$noMasuk})"
            );

            DB::commit();

            return redirect()->route('admin.keuangan.index', ['tab' => 'kas_harian'])
                ->with('sukses', "Transfer sebesar Rp ".number_format($nominal, 0, ',', '.')." dari {$asal->nama} ke {$tujuan->nama} berhasil dicatat.");
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal mencatat transfer antar-kantong: '.$e->getMessage());
        }
    }

    /**
     * Hapus Transaksi Kas Sederhana beserta sinkronisasi jurnal di balik layar.
     * Mendukung penghapusan atomik pasangan mutasi Transfer Antar-Kantong, dan proteksi Two-Way Guard
     * agar kas dari sub-ledger (Tagihan / Gaji Tutor) tidak terhapus yatim.
     */
    public function hapusKasSederhana(KeuanganTransaksiKas $transaksi): RedirectResponse
    {
        $sumberTerkait = $transaksi->sumberSubLedgerTerkait();
        if ($sumberTerkait !== null) {
            return redirect()->back()->with(
                'error',
                "Transaksi kas {$transaksi->nomor_transaksi} terhubung otomatis dengan {$sumberTerkait}"
            );
        }

        try {
            DB::beginTransaction();

            $nomorTrx = $transaksi->nomor_transaksi;
            $dataLama = $transaksi->toArray();

            if ($transaksi->jenis_mutasi === 'transfer_internal') {
                $pasangan = $transaksi->pasanganTransaksi;
                $referensi = array_filter([$transaksi->nomor_transaksi, $pasangan?->nomor_transaksi]);

                JurnalTransaksi::whereIn('nomor_referensi', $referensi)->each(fn (JurnalTransaksi $j) => $j->delete());

                if ($pasangan) {
                    $pasangan->update(['pasangan_transaksi_id' => null]);
                }
                $transaksi->update(['pasangan_transaksi_id' => null]);

                $pasangan?->delete();
                $transaksi->delete();

                LogAudit::catat(
                    tindakan: 'hapus_transfer_kantong',
                    modul: 'keuangan',
                    targetId: $dataLama['id'] ?? null,
                    lama: $dataLama
                );

                DB::commit();

                return redirect()->route('admin.keuangan.index', ['tab' => 'kas_harian'])
                    ->with('sukses', "Mutasi transfer antar-kantong {$nomorTrx} beserta pasangannya berhasil dihapus.");
            }

            // Hapus file bukti fisik jika ada
            LayananOtorisasiBerkas::hapusBerkas($transaksi->file_bukti);

            // Hapus jurnal otomatis yang terkait jika ada
            $transaksi->hapusJurnalTerkait();

            $transaksi->delete();

            LogAudit::catat(
                tindakan: 'hapus_kas',
                modul: 'keuangan',
                targetId: $dataLama['id'] ?? null,
                lama: $dataLama
            );

            DB::commit();

            return redirect()->route('admin.keuangan.index', ['tab' => 'kas_harian'])
                ->with('sukses', "Transaksi kas {$nomorTrx} berhasil dihapus.");
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()->back()->with('error', 'Gagal menghapus transaksi kas: '.$e->getMessage());
        }
    }

    /**
     * Simpan Transaksi Jurnal Umum Baru (Double-Entry Debit & Kredit Berimbang).
     */
    public function simpanJurnal(SimpanJurnalRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        try {
            DB::beginTransaction();

            $dokumenUrl = null;
            if ($request->hasFile('dokumen_bukti')) {
                $dokumenUrl = $request->file('dokumen_bukti')->store('keuangan/bukti_transaksi', 'local');
            }

            $totalNominal = array_sum(array_map('floatval', $validated['debit']));

            // 1. Simpan Header Jurnal
            $jurnal = JurnalTransaksi::create([
                'nomor_transaksi' => JurnalTransaksi::buatNomorTransaksi(),
                'tanggal' => $validated['tanggal'],
                'nomor_referensi' => $validated['nomor_referensi'] ?? null,
                'uraian' => $validated['uraian'],
                'total_nominal' => $totalNominal,
                'dokumen_bukti_url' => $dokumenUrl,
                'created_by' => auth()->id(),
            ]);

            // 2. Simpan Detail Mutasi Akun
            foreach ($validated['akun_id'] as $i => $akunId) {
                $debit = (float) ($validated['debit'][$i] ?? 0);
                $kredit = (float) ($validated['kredit'][$i] ?? 0);
                $ket = $validated['keterangan_baris'][$i] ?? $validated['uraian'];

                if ($debit > 0 || $kredit > 0) {
                    JurnalDetail::create([
                        'jurnal_transaksi_id' => $jurnal->id,
                        'akun_keuangan_id' => (int) $akunId,
                        'debit' => $debit,
                        'kredit' => $kredit,
                        'keterangan' => $ket,
                    ]);
                }
            }

            LogAudit::catat('buat_jurnal', "Mencatat Jurnal Transaksi {$jurnal->nomor_transaksi} senilai Rp ".number_format($totalNominal, 0, ',', '.'));

            DB::commit();

            return redirect()->route('admin.keuangan.index', ['tab' => 'laporan'])
                ->with('sukses', "Jurnal {$jurnal->nomor_transaksi} berhasil dicatat.");
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal mencatat jurnal: '.$e->getMessage());
        }
    }

    /**
     * Hapus Transaksi Jurnal.
     * Dilengkapi proteksi terhadap jurnal otomatis dari Kas Harian / Tagihan / Penggajian.
     */
    public function hapusJurnal(JurnalTransaksi $jurnal): RedirectResponse
    {
        if (! empty($jurnal->nomor_referensi)) {
            $kasTerkait = KeuanganTransaksiKas::where('nomor_transaksi', $jurnal->nomor_referensi)->first();
            if ($kasTerkait) {
                $sumberSubLedger = $kasTerkait->sumberSubLedgerTerkait();
                if ($sumberSubLedger !== null) {
                    return redirect()->back()->with(
                        'error',
                        "Jurnal {$jurnal->nomor_transaksi} berasal dari {$sumberSubLedger}"
                    );
                }

                return redirect()->back()->with(
                    'error',
                    "Jurnal {$jurnal->nomor_transaksi} terhubung otomatis dengan Transaksi Kas Harian #{$kasTerkait->nomor_transaksi}. Hapus dari tab Buku Kas Harian agar saldo tetap sinkron."
                );
            }
        }

        try {
            DB::beginTransaction();

            $dataLama = $jurnal->toArray();

            LayananOtorisasiBerkas::hapusBerkas($jurnal->dokumen_bukti_url);

            $nomor = $jurnal->nomor_transaksi;
            $jurnal->delete();

            LogAudit::catat(
                tindakan: 'hapus_jurnal',
                modul: 'keuangan',
                targetId: $dataLama['id'] ?? null,
                lama: $dataLama
            );

            DB::commit();

            return redirect()->route('admin.keuangan.index', ['tab' => 'laporan'])
                ->with('sukses', "Jurnal {$nomor} berhasil dihapus.");
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()->back()->with('error', 'Gagal menghapus jurnal: '.$e->getMessage());
        }
    }

    /**
     * Simpan / Tambah Bagan Akun (Chart of Accounts).
     */
    public function simpanAkun(SimpanAkunKeuanganRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['saldo_awal'] = (float) ($validated['saldo_awal'] ?? 0);
        $validated['is_aktif'] = $request->has('is_aktif');

        AkunKeuangan::create($validated);

        return redirect()->route('admin.keuangan.index', ['tab' => 'laporan'])
            ->with('sukses', "Bagan akun {$validated['kode_akun']} - {$validated['nama_akun']} berhasil ditambahkan.");
    }

    /**
     * Update Bagan Akun.
     */
    public function updateAkun(SimpanAkunKeuanganRequest $request, AkunKeuangan $akun): RedirectResponse
    {
        $validated = $request->validated();
        $validated['saldo_awal'] = (float) ($validated['saldo_awal'] ?? 0);
        $validated['is_aktif'] = $request->has('is_aktif');

        $akun->update($validated);

        return redirect()->route('admin.keuangan.index', ['tab' => 'laporan'])
            ->with('sukses', "Bagan akun {$akun->kode_akun} berhasil diperbarui.");
    }

    /**
     * Hapus Bagan Akun (jika belum ada transaksi dan bukan akun inti sistem BAN-PDM).
     */
    public function hapusAkun(AkunKeuangan $akun): RedirectResponse
    {
        if ($akun->is_system_core) {
            return redirect()->back()
                ->with('error', "Akun [{$akun->kode_akun}] {$akun->nama_akun} adalah Akun Inti Institusi yang dilindungi untuk pemenuhan Akreditasi BAN-PDM Standar 7 dan tidak dapat dihapus.");
        }

        if ($akun->jurnalDetail()->exists()) {
            return redirect()->back()
                ->with('error', "Akun {$akun->kode_akun} tidak dapat dihapus karena sudah memiliki riwayat transaksi jurnal.");
        }

        $akun->delete();

        return redirect()->route('admin.keuangan.index', ['tab' => 'laporan'])
            ->with('sukses', "Akun {$akun->kode_akun} berhasil dihapus.");
    }

    /**
     * Simpan Kategori Kas Baru.
     */
    public function simpanKategori(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_label' => 'required|string|max:150',
            'jenis' => 'required|in:masuk,keluar',
            'kode_akun_pemetaan' => 'nullable|string|max:20|exists:akun_keuangan,kode_akun',
            'kategori_bosp' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string|max:500',
            'urutan' => 'nullable|integer|min:1',
        ]);

        $urutanDiminta = $request->filled('urutan') ? (int) $request->input('urutan') : null;
        $validated['is_aktif'] = true;

        $kategori = DB::transaction(function () use ($validated, $urutanDiminta): KeuanganKategoriLabel {
            $validated['urutan'] = LayananUrutan::siapkanUrutanSimpan(
                KeuanganKategoriLabel::class,
                $urutanDiminta,
                ['jenis' => $validated['jenis']]
            );

            return KeuanganKategoriLabel::create($validated);
        });

        LogAudit::catat('tambah_kategori_kas', "Menambahkan Kategori Kas [{$kategori->jenis}]: {$kategori->nama_label}");

        return redirect()->back()
            ->with('sukses', "Kategori kas '{$kategori->nama_label}' berhasil ditambahkan.");
    }

    /**
     * Perbarui Kategori Kas.
     */
    public function updateKategori(Request $request, KeuanganKategoriLabel $kategori): RedirectResponse
    {
        $validated = $request->validate([
            'nama_label' => 'required|string|max:150',
            'jenis' => 'required|in:masuk,keluar',
            'kode_akun_pemetaan' => 'nullable|string|max:20|exists:akun_keuangan,kode_akun',
            'kategori_bosp' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string|max:500',
            'is_aktif' => 'nullable',
            'urutan' => 'nullable|integer|min:1',
        ]);

        $validated['is_aktif'] = $request->has('is_aktif');
        $jenisLama = $kategori->jenis;
        $jenisBaru = $validated['jenis'];
        $urutanDiminta = $request->filled('urutan') ? (int) $request->input('urutan') : (int) $kategori->urutan;

        DB::transaction(function () use ($kategori, $validated, $jenisLama, $jenisBaru, $urutanDiminta): void {
            $validated['urutan'] = LayananUrutan::siapkanUrutanSimpan(
                KeuanganKategoriLabel::class,
                $urutanDiminta,
                ['jenis' => $jenisBaru],
                $kategori->id
            );

            $kategori->update($validated);

            if ($jenisLama !== $jenisBaru) {
                LayananUrutan::rapikanUrutan(KeuanganKategoriLabel::class, ['jenis' => $jenisLama]);
            }
        });

        LogAudit::catat('update_kategori_kas', "Memperbarui Kategori Kas ID {$kategori->id}: {$kategori->nama_label}");

        return redirect()->back()
            ->with('sukses', "Kategori kas '{$kategori->nama_label}' berhasil diperbarui.");
    }

    /**
     * Hapus / Nonaktifkan Kategori Kas.
     */
    public function hapusKategori(KeuanganKategoriLabel $kategori): RedirectResponse
    {
        $hasTransaksi = $kategori->transaksi()->exists();

        if ($hasTransaksi) {
            // Jika sudah ada transaksi, lindungi integritas finansial: ubah status ke non-aktif
            $kategori->update(['is_aktif' => false]);
            LogAudit::catat('nonaktif_kategori_kas', "Menonaktifkan Kategori Kas ID {$kategori->id}: {$kategori->nama_label} karena memiliki riwayat transaksi");

            return redirect()->back()
                ->with('sukses', "Kategori '{$kategori->nama_label}' dinonaktifkan (tidak dihapus fisik) karena memiliki riwayat transaksi.");
        }

        $nama = $kategori->nama_label;
        $jenis = $kategori->jenis;

        DB::transaction(function () use ($kategori, $jenis): void {
            $kategori->delete();
            LayananUrutan::rapikanUrutan(KeuanganKategoriLabel::class, ['jenis' => $jenis]);
        });

        LogAudit::catat('hapus_kategori_kas', "Menghapus Kategori Kas: {$nama}");

        return redirect()->back()
            ->with('sukses', "Kategori kas '{$nama}' berhasil dihapus.");
    }

    /**
     * Simpan Sumber Dana / Kantong Kas Baru (Cash / Bank) sekaligus menautkan COA 11xx.
     */
    public function simpanKantong(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:120',
            'kelompok' => 'required|in:kas_kecil,kas_besar,bank',
            'nama_bank' => 'nullable|string|max:100',
            'nomor_rekening' => 'nullable|string|max:80',
            'atas_nama' => 'nullable|string|max:150',
            'saldo_awal' => 'nullable|numeric|min:0',
            'deskripsi' => 'nullable|string|max:500',
            'urutan' => 'nullable|integer|min:1',
            'is_default' => 'nullable',
        ]);

        DB::transaction(function () use ($request, $validated): void {
            $isDefault = $request->boolean('is_default');
            if ($isDefault) {
                KeuanganKantongKas::where('is_default', true)->update(['is_default' => false]);
            }

            $kantong = KeuanganKantongKas::create([
                'kode' => KeuanganKantongKas::buatKodeUnik($validated['nama']),
                'nama' => trim($validated['nama']),
                'kelompok' => $validated['kelompok'],
                'nama_bank' => $validated['kelompok'] === 'bank' ? ($validated['nama_bank'] ?? null) : null,
                'nomor_rekening' => $validated['kelompok'] === 'bank' ? ($validated['nomor_rekening'] ?? null) : null,
                'atas_nama' => $validated['kelompok'] === 'bank' ? ($validated['atas_nama'] ?? null) : null,
                'saldo_awal' => (float) ($validated['saldo_awal'] ?? 0),
                'deskripsi' => $validated['deskripsi'] ?? null,
                'is_default' => $isDefault,
                'is_aktif' => true,
                'urutan' => $request->filled('urutan') ? (int) $request->input('urutan') : (KeuanganKantongKas::count() + 1),
            ]);

            $kantong->pastikanAkunCoa();
            LogAudit::catat('tambah_kantong_kas', "Menambahkan sumber dana / kantong kas: {$kantong->nama} ({$kantong->kelompok})");
        });

        return redirect()->back()->with('sukses', "Sumber dana '{$validated['nama']}' berhasil ditambahkan.");
    }

    /**
     * Perbarui Sumber Dana / Kantong Kas dan sinkronkan nama/saldo awal akun COA terkait.
     */
    public function updateKantong(Request $request, KeuanganKantongKas $kantong): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:120',
            'kelompok' => 'required|in:kas_kecil,kas_besar,bank',
            'nama_bank' => 'nullable|string|max:100',
            'nomor_rekening' => 'nullable|string|max:80',
            'atas_nama' => 'nullable|string|max:150',
            'saldo_awal' => 'nullable|numeric|min:0',
            'deskripsi' => 'nullable|string|max:500',
            'urutan' => 'nullable|integer|min:1',
            'is_default' => 'nullable',
            'is_aktif' => 'nullable',
        ]);

        DB::transaction(function () use ($request, $kantong, $validated): void {
            $isDefault = $request->boolean('is_default');
            $isAktif = $request->has('is_aktif') ? $request->boolean('is_aktif') : true;
            if (! $isAktif) {
                $isDefault = false;
            }
            if ($isDefault) {
                KeuanganKantongKas::where('id', '!=', $kantong->id)->update(['is_default' => false]);
            }

            $kantong->update([
                'nama' => trim($validated['nama']),
                'kelompok' => $validated['kelompok'],
                'nama_bank' => $validated['kelompok'] === 'bank' ? ($validated['nama_bank'] ?? null) : null,
                'nomor_rekening' => $validated['kelompok'] === 'bank' ? ($validated['nomor_rekening'] ?? null) : null,
                'atas_nama' => $validated['kelompok'] === 'bank' ? ($validated['atas_nama'] ?? null) : null,
                'saldo_awal' => (float) ($validated['saldo_awal'] ?? $kantong->saldo_awal),
                'deskripsi' => $validated['deskripsi'] ?? null,
                'is_default' => $isDefault,
                'is_aktif' => $isAktif,
                'urutan' => $request->filled('urutan') ? (int) $request->input('urutan') : $kantong->urutan,
            ]);

            $coa = $kantong->pastikanAkunCoa();
            if ($coa) {
                $coa->update([
                    'nama_akun' => $kantong->nama_lengkap,
                    'saldo_awal' => (float) $kantong->saldo_awal,
                    'is_aktif' => $isAktif,
                ]);
            }

            LogAudit::catat('update_kantong_kas', "Memperbarui sumber dana / kantong kas ID {$kantong->id}: {$kantong->nama}");
        });

        return redirect()->back()->with('sukses', "Sumber dana '{$kantong->nama}' berhasil diperbarui.");
    }

    /**
     * Hapus atau nonaktifkan Sumber Dana / Kantong Kas (proteksi jika sudah memiliki riwayat transaksi).
     */
    public function hapusKantong(KeuanganKantongKas $kantong): RedirectResponse
    {
        if ($kantong->transaksiKas()->exists() || $kantong->entitasTagihan()->exists()) {
            $kantong->update(['is_aktif' => false, 'is_default' => false]);
            LogAudit::catat('nonaktif_kantong_kas', "Menonaktifkan kantong kas ID {$kantong->id}: {$kantong->nama}");

            return redirect()->back()->with(
                'sukses',
                "Sumber dana '{$kantong->nama}' dinonaktifkan (tidak dihapus permanen) karena sudah memiliki riwayat transaksi atau tautan rekening tagihan."
            );
        }

        $nama = $kantong->nama;
        $kantong->delete();
        LogAudit::catat('hapus_kantong_kas', "Menghapus sumber dana / kantong kas: {$nama}");

        return redirect()->back()->with('sukses', "Sumber dana '{$nama}' berhasil dihapus.");
    }

    /**
     * Cetak Laporan Keuangan Format Standar A4 Terintegrasi:
     * Mencakup Rangkuman Kas Kecil, Kas Besar, Bank A (BNI), Bank B (BJB), Rekap Kategori, BKU, Laba Rugi, dan Neraca Saldo.
     */
    public function cetakLaporan(Request $request): View
    {
        $data = $this->layananLaporan->susunDataLaporanLengkap($request);

        return view('admin.keuangan.cetak', $data);
    }

    /**
     * Ekspor Laporan Keuangan Lengkap ke Excel (.xlsx) Multi-Sheet:
     * Sheet 1: Rangkuman Kas Kecil, Kas Besar, Bank BNI, Bank BJB | Sheet 2: Rekap Kategori | Sheet 3: BKU | Sheet 4: Laba Rugi & Neraca.
     */
    public function eksporExcel(Request $request): BinaryFileResponse
    {
        $data = $this->layananLaporan->susunDataLaporanLengkap($request);
        $hasil = $this->layananLaporan->eksporExcel($data);

        return response()
            ->download($hasil['path'], $hasil['filename'], [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])
            ->deleteFileAfterSend(true);
    }

    /**
     * Impor rekapitulasi honor kehadiran & lembur pegawai dari Presensi Pikat dan catat otomatis ke Buku Kas Umum.
     * Mendukung mode pembukuan: 'per_role' (default, memisahkan Admin & Kepala Sekolah), 'per_pegawai', dan 'gabungan'.
     */
    public function importKasPegawaiPresensi(Request $request): RedirectResponse
    {
        $request->validate([
            'file_rekap_pegawai' => 'required|file|mimes:json,csv,txt|max:5120',
            'tanggal_pembukuan' => 'nullable|date',
            'mode_pembukuan' => 'nullable|in:per_role,per_pegawai,gabungan',
            'kantong_kas_id' => 'nullable|exists:keuangan_kantong_kas,id',
        ]);

        $kantongImpor = $request->filled('kantong_kas_id')
            ? KeuanganKantongKas::find((int) $request->input('kantong_kas_id'))
            : KeuanganKantongKas::ambilDefault();

        $file = $request->file('file_rekap_pegawai');
        $ext = strtolower($file->getClientOriginalExtension());
        $tanggalTrx = $request->input('tanggal_pembukuan') ?: now()->toDateString();
        $modePembukuan = (string) ($request->input('mode_pembukuan') ?: 'per_role');
        $grandTotal = 0.0;
        $totalPegawai = 0;
        $totalHariHadir = 0;
        $totalSesiLembur = 0;
        $periodeLabel = Carbon::parse($tanggalTrx)->translatedFormat('F Y');
        $pegawaiRows = [];

        try {
            if ($ext === 'json') {
                $content = file_get_contents($file->getRealPath());
                $data = json_decode((string) $content, true);
                if (! is_array($data)) {
                    return back()->with('error', 'Format berkas JSON tidak valid.');
                }
                if (isset($data['tutor']) || (isset($data['jenis_pengeluaran']) && $data['jenis_pengeluaran'] !== 'honor_pegawai')) {
                    return back()->with('error', 'Berkas JSON ini bukan rekapitulasi kas pegawai. Pastikan Anda mengunduh dari Tab Honor Pegawai di Presensi Pikat.');
                }
                $periodeLabel = $data['periode']['label'] ?? $periodeLabel;

                if (! empty($data['data']) && is_array($data['data'])) {
                    foreach ($data['data'] as $peg) {
                        $rowTotal = (float) ($peg['total_honor'] ?? 0);
                        $rowHadir = (int) ($peg['hari_hadir'] ?? 0);
                        $rowLembur = (int) ($peg['sesi_lembur'] ?? 0);
                        $rowRole = strtolower((string) ($peg['role'] ?? 'admin'));
                        $pegawaiRows[] = [
                            'nama' => (string) ($peg['nama'] ?? 'Pegawai PKBM'),
                            'role' => $rowRole === 'kepala_sekolah' ? 'kepala_sekolah' : 'admin',
                            'role_label' => $rowRole === 'kepala_sekolah' ? 'Kepala Sekolah' : 'Administrator',
                            'hari_hadir' => $rowHadir,
                            'sesi_lembur' => $rowLembur,
                            'total_honor' => $rowTotal,
                        ];
                        $grandTotal += $rowTotal;
                        $totalHariHadir += $rowHadir;
                        $totalSesiLembur += $rowLembur;
                        $totalPegawai++;
                    }
                } elseif (! empty($data['ringkasan'])) {
                    $grandTotal = (float) ($data['ringkasan']['grand_total'] ?? 0);
                    $totalPegawai = (int) ($data['ringkasan']['total_pegawai'] ?? 0);
                    $totalHariHadir = (int) ($data['ringkasan']['total_hari_hadir'] ?? 0);
                    $totalSesiLembur = (int) ($data['ringkasan']['total_sesi_lembur'] ?? 0);
                }
            } else {
                // Parse CSV
                $handle = fopen($file->getRealPath(), 'r');
                $header = fgetcsv($handle, 1000, ',');
                $headerMap = [];
                if ($header) {
                    foreach ($header as $idx => $name) {
                        $headerMap[strtolower(trim((string) $name))] = $idx;
                    }
                }
                while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                    if (count($row) >= 5) {
                        $namaIdx = $headerMap['nama'] ?? 1;
                        $roleIdx = $headerMap['role'] ?? 3;
                        $totalIdx = $headerMap['total_honor'] ?? (count($row) - 1);
                        $hadirIdx = $headerMap['hari_hadir'] ?? 5;
                        $lemburIdx = $headerMap['sesi_lembur'] ?? 8;
                        $rowTotal = (float) ($row[$totalIdx] ?? 0);
                        $rowHadir = (int) ($row[$hadirIdx] ?? 0);
                        $rowLembur = (int) ($row[$lemburIdx] ?? 0);
                        $rowRole = strtolower(trim((string) ($row[$roleIdx] ?? 'admin')));
                        $pegawaiRows[] = [
                            'nama' => trim((string) ($row[$namaIdx] ?? 'Pegawai PKBM')),
                            'role' => $rowRole === 'kepala_sekolah' ? 'kepala_sekolah' : 'admin',
                            'role_label' => $rowRole === 'kepala_sekolah' ? 'Kepala Sekolah' : 'Administrator',
                            'hari_hadir' => $rowHadir,
                            'sesi_lembur' => $rowLembur,
                            'total_honor' => $rowTotal,
                        ];
                        $grandTotal += $rowTotal;
                        $totalHariHadir += $rowHadir;
                        $totalSesiLembur += $rowLembur;
                        $totalPegawai++;
                    }
                }
                fclose($handle);
            }

            if ($grandTotal <= 0) {
                return back()->with('error', 'Nominal rekapitulasi honor pegawai kosong atau Rp 0.');
            }

            $kategoriAdmin = KeuanganKategoriLabel::firstOrCreate(
                ['nama_label' => 'Gaji Staf Tata Usaha & Karyawan', 'jenis' => 'keluar'],
                [
                    'kode_akun_pemetaan' => '5103',
                    'kategori_bosp' => 'Honor Tenaga Kependidikan',
                    'deskripsi' => 'Pembayaran honor kehadiran harian dan lembur staf administrator / tata usaha.',
                    'urutan' => 12,
                    'is_aktif' => true,
                ]
            );

            $kategoriKepsek = KeuanganKategoriLabel::firstOrCreate(
                ['nama_label' => 'Honor Kepala Sekolah / Pimpinan', 'jenis' => 'keluar'],
                [
                    'kode_akun_pemetaan' => '5103',
                    'kategori_bosp' => 'Honor Tenaga Kependidikan',
                    'deskripsi' => 'Pembayaran honor kehadiran harian dan lembur Kepala Sekolah / pimpinan lembaga.',
                    'urutan' => 13,
                    'is_aktif' => true,
                ]
            );

            // Jika tidak ada rincian per pegawai di file (format ringkasan minimal), fallback ke gabungan
            if (empty($pegawaiRows)) {
                $modePembukuan = 'gabungan';
            }

            $createdNumbers = [];
            $totalDibukukan = 0.0;

            DB::beginTransaction();

            if ($modePembukuan === 'per_role') {
                $grouped = [
                    'admin' => ['label' => 'Administrator', 'kategori' => $kategoriAdmin, 'pihak' => 'Staf Administrator PKBM', 'pegawai' => 0, 'hadir' => 0, 'lembur' => 0, 'total' => 0.0],
                    'kepala_sekolah' => ['label' => 'Kepala Sekolah', 'kategori' => $kategoriKepsek, 'pihak' => 'Kepala Sekolah PKBM', 'pegawai' => 0, 'hadir' => 0, 'lembur' => 0, 'total' => 0.0],
                ];

                foreach ($pegawaiRows as $pr) {
                    $rKey = $pr['role'] === 'kepala_sekolah' ? 'kepala_sekolah' : 'admin';
                    if ($pr['total_honor'] <= 0) {
                        continue;
                    }
                    $grouped[$rKey]['pegawai']++;
                    $grouped[$rKey]['hadir'] += $pr['hari_hadir'];
                    $grouped[$rKey]['lembur'] += $pr['sesi_lembur'];
                    $grouped[$rKey]['total'] += $pr['total_honor'];
                }

                foreach ($grouped as $rKey => $g) {
                    if ($g['total'] <= 0) {
                        continue;
                    }
                    $prefixKeterangan = "Honor Kehadiran {$g['label']} Periode {$periodeLabel} (";
                    $existing = KeuanganTransaksiKas::where('jenis', 'keluar')
                        ->where('keterangan', 'like', $prefixKeterangan.'%')
                        ->first();

                    if ($existing) {
                        DB::rollBack();

                        return back()->with('error', "Pengeluaran kas honor {$g['label']} periode {$periodeLabel} sudah pernah dibukukan sebelumnya (#{$existing->nomor_transaksi}). Hapus transaksi lama terlebih dahulu jika ingin membukukan ulang.");
                    }

                    $nomorTransaksi = KeuanganTransaksiKas::generateNomorTransaksi('keluar');
                    $keterangan = "{$prefixKeterangan}Presensi Pikat: {$g['pegawai']} pegawai, {$g['hadir']} hari hadir sah, {$g['lembur']} sesi lembur)";

                    $kas = KeuanganTransaksiKas::create([
                        'nomor_transaksi' => $nomorTransaksi,
                        'tanggal' => $tanggalTrx,
                        'jenis' => 'keluar',
                        'kantong_kas_id' => $kantongImpor?->id,
                        'nama_kantong_kas' => $kantongImpor?->nama,
                        'jenis_mutasi' => 'operasional',
                        'kategori_label_id' => $g['kategori']->id,
                        'label_kategori' => $g['kategori']->nama_label,
                        'nominal' => round($g['total'], 2),
                        'keterangan' => $keterangan,
                        'nama_pihak' => $g['pihak'],
                        'created_by' => auth()->id() ?? 1,
                    ]);
                    $kas->sinkronkanJurnal('kas_harian');
                    $createdNumbers[] = '#'.$nomorTransaksi;
                    $totalDibukukan += round($g['total'], 2);
                }
            } elseif ($modePembukuan === 'per_pegawai') {
                foreach ($pegawaiRows as $pr) {
                    if ($pr['total_honor'] <= 0) {
                        continue;
                    }
                    $prefixKeterangan = "Honor Kehadiran {$pr['role_label']} - {$pr['nama']} Periode {$periodeLabel} (";
                    $existing = KeuanganTransaksiKas::where('jenis', 'keluar')
                        ->where('keterangan', 'like', $prefixKeterangan.'%')
                        ->first();

                    if ($existing) {
                        DB::rollBack();

                        return back()->with('error', "Pengeluaran kas honor {$pr['nama']} periode {$periodeLabel} sudah pernah dibukukan sebelumnya (#{$existing->nomor_transaksi}).");
                    }

                    $kat = $pr['role'] === 'kepala_sekolah' ? $kategoriKepsek : $kategoriAdmin;
                    $nomorTransaksi = KeuanganTransaksiKas::generateNomorTransaksi('keluar');
                    $keterangan = "{$prefixKeterangan}Presensi Pikat: {$pr['hari_hadir']} hari hadir sah, {$pr['sesi_lembur']} sesi lembur)";

                    $kas = KeuanganTransaksiKas::create([
                        'nomor_transaksi' => $nomorTransaksi,
                        'tanggal' => $tanggalTrx,
                        'jenis' => 'keluar',
                        'kantong_kas_id' => $kantongImpor?->id,
                        'nama_kantong_kas' => $kantongImpor?->nama,
                        'jenis_mutasi' => 'operasional',
                        'kategori_label_id' => $kat->id,
                        'label_kategori' => $kat->nama_label,
                        'nominal' => round($pr['total_honor'], 2),
                        'keterangan' => $keterangan,
                        'nama_pihak' => $pr['nama'],
                        'created_by' => auth()->id() ?? 1,
                    ]);
                    $kas->sinkronkanJurnal('kas_harian');
                    $createdNumbers[] = '#'.$nomorTransaksi;
                    $totalDibukukan += round($pr['total_honor'], 2);
                }
            } else {
                // Mode gabungan (kompatibilitas lama)
                $existingKas = KeuanganTransaksiKas::where('jenis', 'keluar')
                    ->where('keterangan', 'like', "Honor Kehadiran Staf & Pimpinan Periode {$periodeLabel} (%")
                    ->first();

                if ($existingKas) {
                    DB::rollBack();

                    return back()->with('error', "Pengeluaran kas honor pegawai periode {$periodeLabel} sudah pernah dibukukan sebelumnya (#{$existingKas->nomor_transaksi}). Hapus transaksi lama terlebih dahulu jika ingin membukukan ulang.");
                }

                $nomorTransaksi = KeuanganTransaksiKas::generateNomorTransaksi('keluar');
                $keterangan = "Honor Kehadiran Staf & Pimpinan Periode {$periodeLabel} (Presensi Pikat: {$totalPegawai} pegawai, {$totalHariHadir} hari hadir sah, {$totalSesiLembur} sesi lembur)";

                $kas = KeuanganTransaksiKas::create([
                    'nomor_transaksi' => $nomorTransaksi,
                    'tanggal' => $tanggalTrx,
                    'jenis' => 'keluar',
                    'kantong_kas_id' => $kantongImpor?->id,
                    'nama_kantong_kas' => $kantongImpor?->nama,
                    'jenis_mutasi' => 'operasional',
                    'kategori_label_id' => $kategoriAdmin->id,
                    'label_kategori' => $kategoriAdmin->nama_label,
                    'nominal' => round($grandTotal, 2),
                    'keterangan' => $keterangan,
                    'nama_pihak' => 'Pegawai & Pimpinan PKBM',
                    'created_by' => auth()->id() ?? 1,
                ]);

                $kas->sinkronkanJurnal('kas_harian');
                $createdNumbers[] = '#'.$nomorTransaksi;
                $totalDibukukan = round($grandTotal, 2);
            }

            DB::commit();

            $daftarNomor = implode(', ', $createdNumbers);

            return redirect()->route('admin.keuangan.index', ['tab' => 'kas_harian'])
                ->with('success', "Pengeluaran kas honor pegawai periode {$periodeLabel} sebesar Rp ".number_format($totalDibukukan, 0, ',', '.')." berhasil dibukukan ke Buku Kas Umum ({$daftarNomor}).");
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal memproses file rekap honor pegawai: '.$e->getMessage());
        }
    }
}
