<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SimpanAkunKeuanganRequest;
use App\Http\Requests\Admin\SimpanJurnalRequest;
use App\Models\AkunKeuangan;
use App\Models\JurnalDetail;
use App\Models\JurnalTransaksi;
use App\Models\KeuanganKategoriLabel;
use App\Models\KeuanganTransaksiKas;
use App\Models\LogAudit;
use App\Services\LayananUrutan;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class KeuanganAdminController extends Controller
{
    /**
     * Halaman Utama: Buku Kas Sederhana & Manajemen Keuangan Lembaga.
     */
    public function index(Request $request): View
    {
        // Default tab diarahkan ke kas_harian agar ramah staf non-akuntan
        $tab = (string) $request->query('tab', 'kas_harian');
        $tahun = (int) $request->query('tahun', date('Y'));
        $bulan = $request->query('bulan') ? (int) $request->query('bulan') : null;
        $jenis = (string) $request->query('jenis', 'semua');
        $kategoriId = $request->query('kategori_id') ? (int) $request->query('kategori_id') : null;
        $cari = (string) $request->query('q', '');
        $akunId = $request->query('akun_id') ? (int) $request->query('akun_id') : null;

        // 1. Data Pencatatan Kas Harian Sederhana (Label & Nilai)
        $kasQuery = KeuanganTransaksiKas::with(['kategoriLabel', 'pembuat'])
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

        if (! empty($cari)) {
            $kasQuery->where(function ($q) use ($cari) {
                $q->where('nomor_transaksi', 'like', "%{$cari}%")
                    ->orWhere('keterangan', 'like', "%{$cari}%")
                    ->orWhere('nama_pihak', 'like', "%{$cari}%")
                    ->orWhere('label_kategori', 'like', "%{$cari}%");
            });
        }

        $daftarKasHarian = $kasQuery->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(20, ['*'], 'halaman_kas')
            ->withQueryString();

        $kategoriMasuk = KeuanganKategoriLabel::pemasukan()->orderBy('urutan')->get();
        $kategoriKeluar = KeuanganKategoriLabel::pengeluaran()->orderBy('urutan')->get();
        $daftarSemuaKategori = KeuanganKategoriLabel::with('akunPemetaan')->orderBy('jenis')->orderBy('urutan')->get();

        // Statistik Kas Operasional Terkonsolidasi (1 Single Efficient Aggregation Query)
        $baseStatistik = KeuanganTransaksiKas::whereYear('tanggal', $tahun);
        if ($bulan) {
            $baseStatistik->whereMonth('tanggal', $bulan);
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
            'cari',
            'daftarKasHarian',
            'kategoriMasuk',
            'kategoriKeluar',
            'daftarSemuaKategori',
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
     * Simpan Transaksi Kas Sederhana (Label & Nilai).
     * Otomatis melakukan sinkronisasi pemetaan jurnal akuntansi di balik layar.
     */
    public function simpanKasSederhana(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jenis' => 'required|in:masuk,keluar',
            'kategori_label_id' => 'required|exists:keuangan_kategori_label,id',
            'nominal' => 'required|numeric|min:1',
            'keterangan' => 'nullable|string|max:500',
            'nama_pihak' => 'nullable|string|max:150',
            'file_bukti' => 'nullable|file|mimes:jpeg,jpg,png,webp,pdf|max:5120',
        ]);

        $kategori = KeuanganKategoriLabel::findOrFail($validated['kategori_label_id']);
        $filePath = null;

        if ($request->hasFile('file_bukti')) {
            $filePath = $request->file('file_bukti')->store('bukti_kas', 'public');
        }

        $nomorTrx = KeuanganTransaksiKas::generateNomorTransaksi($validated['jenis']);
        $nominal = (float) $validated['nominal'];

        DB::beginTransaction();
        try {
            // 1. Simpan Transaksi Kas Sederhana
            $transaksiKas = KeuanganTransaksiKas::create([
                'nomor_transaksi' => $nomorTrx,
                'tanggal' => $validated['tanggal'],
                'jenis' => $validated['jenis'],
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

            LogAudit::catat(
                'catat_kas',
                "Mencatat kas {$validated['jenis']} {$nomorTrx} sebesar Rp ".number_format($nominal, 0, ',', '.')." ({$kategori->nama_label})"
            );

            DB::commit();

            return redirect()->route('admin.keuangan.index', ['tab' => 'kas_harian'])
                ->with('sukses', "Transaksi kas {$nomorTrx} sebesar Rp ".number_format($nominal, 0, ',', '.').' berhasil dicatat.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal mencatat transaksi kas: '.$e->getMessage());
        }
    }

    /**
     * Hapus Transaksi Kas Sederhana beserta sinkronisasi jurnal di balik layar.
     * Dilengkapi proteksi Two-Way Guard agar kas dari sub-ledger (Tagihan / Gaji Tutor) tidak terhapus yatim.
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

            // Hapus file bukti fisik jika ada
            if ($transaksi->file_bukti && Storage::disk('public')->exists($transaksi->file_bukti)) {
                Storage::disk('public')->delete($transaksi->file_bukti);
            }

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
                $dokumenUrl = $request->file('dokumen_bukti')->store('keuangan/bukti_transaksi', 'public');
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

            if ($jurnal->dokumen_bukti_url && Storage::disk('public')->exists($jurnal->dokumen_bukti_url)) {
                Storage::disk('public')->delete($jurnal->dokumen_bukti_url);
            }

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
     * Cetak Laporan Keuangan Format Standar A4
     * Mendukung: Setengah Bulanan (Paruh 1/2), Rentang Hari Kustom, Bulanan, dan Tahunan.
     */
    public function cetakLaporan(Request $request): View
    {
        $mode = (string) $request->query('mode', 'tahun');
        $tahun = (int) $request->query('tahun', date('Y'));
        $bulan = (int) ($request->query('bulan') ?: date('n'));
        $paruh = (int) $request->query('paruh', 1);
        $jenis = (string) $request->query('jenis', 'bku');
        $kategoriId = $request->query('kategori_id') ? (int) $request->query('kategori_id') : null;

        // Tentukan Rentang Tanggal Mulai dan Selesai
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
                $tanggalMulai = $tglAwal ? Carbon::parse($tglAwal)->startOfDay() : Carbon::now()->startOfMonth();
                $tanggalSelesai = $tglAkhir ? Carbon::parse($tglAkhir)->endOfDay() : Carbon::now()->endOfMonth();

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

        // Hitung Saldo Awal Kumulatif (Mutasi Kas sebelum tanggalMulai)
        $kasMasukLalu = (float) KeuanganTransaksiKas::where('tanggal', '<', $tanggalMulai->toDateString())
            ->where('jenis', 'masuk')
            ->sum('nominal');

        $kasKeluarLalu = (float) KeuanganTransaksiKas::where('tanggal', '<', $tanggalMulai->toDateString())
            ->where('jenis', 'keluar')
            ->sum('nominal');

        $saldoAwal = $kasMasukLalu - $kasKeluarLalu;

        // Query Transaksi Kas pada Rentang Terpilih
        $kasQuery = KeuanganTransaksiKas::with(['kategoriLabel', 'pembuat'])
            ->whereBetween('tanggal', [$tanggalMulai->toDateString(), $tanggalSelesai->toDateString()]);

        if (in_array($jenis, ['masuk', 'keluar'], true)) {
            $kasQuery->where('jenis', $jenis);
        }

        if ($kategoriId) {
            $kasQuery->where('kategori_label_id', $kategoriId);
        }

        $daftarKas = $kasQuery->orderBy('tanggal')
            ->orderBy('id')
            ->get();

        // Hitung Total Mutasi Periode
        $totalMasukPeriode = (float) $daftarKas->where('jenis', 'masuk')->sum('nominal');
        $totalKeluarPeriode = (float) $daftarKas->where('jenis', 'keluar')->sum('nominal');
        $saldoAkhir = $saldoAwal + $totalMasukPeriode - $totalKeluarPeriode;

        $kategoriTerpilih = $kategoriId ? KeuanganKategoriLabel::find($kategoriId) : null;

        // Untuk Laporan Akuntansi (Laba Rugi, Neraca Saldo, dll)
        $akunPendapatan = AkunKeuangan::withSum('jurnalDetail as total_debit', 'debit')->withSum('jurnalDetail as total_kredit', 'kredit')->where('kategori', 'pendapatan')->orderBy('kode_akun')->get();
        $akunBeban = AkunKeuangan::withSum('jurnalDetail as total_debit', 'debit')->withSum('jurnalDetail as total_kredit', 'kredit')->where('kategori', 'beban')->orderBy('kode_akun')->get();
        $akunAset = AkunKeuangan::withSum('jurnalDetail as total_debit', 'debit')->withSum('jurnalDetail as total_kredit', 'kredit')->where('kategori', 'aset')->orderBy('kode_akun')->get();
        $akunKewajiban = AkunKeuangan::withSum('jurnalDetail as total_debit', 'debit')->withSum('jurnalDetail as total_kredit', 'kredit')->where('kategori', 'kewajiban')->orderBy('kode_akun')->get();
        $akunEkuitas = AkunKeuangan::withSum('jurnalDetail as total_debit', 'debit')->withSum('jurnalDetail as total_kredit', 'kredit')->where('kategori', 'ekuitas')->orderBy('kode_akun')->get();

        return view('admin.keuangan.cetak', compact(
            'mode',
            'tahun',
            'bulan',
            'paruh',
            'jenis',
            'labelPeriode',
            'tanggalMulai',
            'tanggalSelesai',
            'saldoAwal',
            'daftarKas',
            'totalMasukPeriode',
            'totalKeluarPeriode',
            'saldoAkhir',
            'kategoriTerpilih',
            'akunPendapatan',
            'akunBeban',
            'akunAset',
            'akunKewajiban',
            'akunEkuitas'
        ));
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
        ]);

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
                ->with('success', "Pengeluaran kas honor pegawai periode {$periodeLabel} sebesar Rp. ".number_format($totalDibukukan, 0, ',', '.')." berhasil dibukukan ke Buku Kas Umum ({$daftarNomor}).");
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal memproses file rekap honor pegawai: '.$e->getMessage());
        }
    }
}
