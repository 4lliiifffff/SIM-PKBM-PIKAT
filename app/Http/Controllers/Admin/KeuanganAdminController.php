<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SimpanAkunKeuanganRequest;
use App\Http\Requests\Admin\SimpanJurnalRequest;
use App\Models\AkunKeuangan;
use App\Models\JurnalDetail;
use App\Models\JurnalTransaksi;
use App\Models\LogAudit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class KeuanganAdminController extends Controller
{
    /**
     * Halaman Utama: Buku Besar & Manajemen Akuntansi Keuangan Lembaga.
     */
    public function index(Request $request): View
    {
        $tab = (string) $request->query('tab', 'buku_besar');
        $tahun = (int) $request->query('tahun', date('Y'));
        $akunId = $request->query('akun_id') ? (int) $request->query('akun_id') : null;

        // Ambil daftar akun aktif
        $daftarAkun = AkunKeuangan::orderBy('kode_akun')->get();

        // Akun terpilih untuk Buku Besar (default ke Kas Utama 1101)
        if ($akunId) {
            $akunTerpilih = AkunKeuangan::find($akunId) ?? $daftarAkun->first();
        } else {
            $akunTerpilih = $daftarAkun->where('kode_akun', '1101')->first() ?? $daftarAkun->first();
        }

        // 1. Data Mutasi Buku Besar untuk Akun Terpilih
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

        // 2. Data Jurnal Umum
        $daftarJurnal = JurnalTransaksi::with(['detail.akun', 'pembuat'])
            ->whereYear('tanggal', $tahun)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(15, ['*'], 'halaman_jurnal');

        // 3. Ringkasan Eksekutif Akuntansi Lembaga
        $totalAsetKas = AkunKeuangan::where('kategori', 'aset')->get()->sum(fn ($a) => $a->saldo_akhir);
        $totalKewajiban = AkunKeuangan::where('kategori', 'kewajiban')->get()->sum(fn ($a) => $a->saldo_akhir);
        $totalPendapatan = AkunKeuangan::where('kategori', 'pendapatan')->get()->sum(fn ($a) => $a->saldo_akhir);
        $totalBeban = AkunKeuangan::where('kategori', 'beban')->get()->sum(fn ($a) => $a->saldo_akhir);
        $surplusDefisit = $totalPendapatan - $totalBeban;

        $ringkasan = [
            'total_aset'       => $totalAsetKas,
            'total_kewajiban'  => $totalKewajiban,
            'total_pendapatan' => $totalPendapatan,
            'total_beban'      => $totalBeban,
            'surplus_defisit'  => $surplusDefisit,
        ];

        // 4. Data Pencatatan Kas Harian Sederhana (Label & Nilai)
        $daftarKasHarian = \App\Models\KeuanganTransaksiKas::with(['kategoriLabel', 'pembuat'])
            ->whereYear('tanggal', $tahun)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(20, ['*'], 'halaman_kas');

        $kategoriMasuk = \App\Models\KeuanganKategoriLabel::pemasukan()->get();
        $kategoriKeluar = \App\Models\KeuanganKategoriLabel::pengeluaran()->get();

        $totalKasMasuk = (float) \App\Models\KeuanganTransaksiKas::whereYear('tanggal', $tahun)->where('jenis', 'masuk')->sum('nominal');
        $totalKasKeluar = (float) \App\Models\KeuanganTransaksiKas::whereYear('tanggal', $tahun)->where('jenis', 'keluar')->sum('nominal');
        $saldoKasHarian = $totalKasMasuk - $totalKasKeluar;

        return view('admin.keuangan.index', compact(
            'tab',
            'tahun',
            'daftarAkun',
            'akunTerpilih',
            'mutasiBukuBesar',
            'saldoAwal',
            'totalDebitBuku',
            'totalKreditBuku',
            'saldoAkhirBuku',
            'daftarJurnal',
            'ringkasan',
            'daftarKasHarian',
            'kategoriMasuk',
            'kategoriKeluar',
            'totalKasMasuk',
            'totalKasKeluar',
            'saldoKasHarian'
        ));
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
                'nomor_transaksi'   => JurnalTransaksi::buatNomorTransaksi(),
                'tanggal'           => $validated['tanggal'],
                'nomor_referensi'   => $validated['nomor_referensi'] ?? null,
                'uraian'            => $validated['uraian'],
                'total_nominal'     => $totalNominal,
                'dokumen_bukti_url' => $dokumenUrl,
                'created_by'        => auth()->id(),
            ]);

            // 2. Simpan Detail Mutasi Akun
            foreach ($validated['akun_id'] as $i => $akunId) {
                $debit = (float) ($validated['debit'][$i] ?? 0);
                $kredit = (float) ($validated['kredit'][$i] ?? 0);
                $ket = $validated['keterangan_baris'][$i] ?? $validated['uraian'];

                if ($debit > 0 || $kredit > 0) {
                    JurnalDetail::create([
                        'jurnal_transaksi_id' => $jurnal->id,
                        'akun_keuangan_id'    => (int) $akunId,
                        'debit'               => $debit,
                        'kredit'              => $kredit,
                        'keterangan'          => $ket,
                    ]);
                }
            }

            LogAudit::catat(
                'tambah_jurnal',
                "Mencatat Jurnal Transaksi {$jurnal->nomor_transaksi}: {$jurnal->uraian} senilai Rp " . number_format($totalNominal, 0, ',', '.')
            );

            DB::commit();

            return redirect()->route('admin.keuangan.index', ['tab' => 'jurnal_umum'])
                ->with('sukses', "Transaksi jurnal {$jurnal->nomor_transaksi} berhasil dibukukan dengan berimbang.");
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal membukukan jurnal: ' . $e->getMessage());
        }
    }

    /**
     * Hapus Transaksi Jurnal.
     */
    public function hapusJurnal(JurnalTransaksi $jurnal): RedirectResponse
    {
        try {
            DB::beginTransaction();

            if ($jurnal->dokumen_bukti_url && Storage::disk('public')->exists($jurnal->dokumen_bukti_url)) {
                Storage::disk('public')->delete($jurnal->dokumen_bukti_url);
            }

            $nomor = $jurnal->nomor_transaksi;
            $jurnal->delete();

            LogAudit::catat('hapus_jurnal', "Menghapus Jurnal Transaksi {$nomor}");

            DB::commit();

            return redirect()->route('admin.keuangan.index', ['tab' => 'jurnal_umum'])
                ->with('sukses', "Jurnal {$nomor} berhasil dihapus.");
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus jurnal: ' . $e->getMessage());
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

        return redirect()->route('admin.keuangan.index', ['tab' => 'coa'])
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

        return redirect()->route('admin.keuangan.index', ['tab' => 'coa'])
            ->with('sukses', "Bagan akun {$akun->kode_akun} berhasil diperbarui.");
    }

    /**
     * Hapus Bagan Akun (jika belum ada transaksi).
     */
    public function hapusAkun(AkunKeuangan $akun): RedirectResponse
    {
        if ($akun->jurnalDetail()->exists()) {
            return redirect()->back()
                ->with('error', "Akun {$akun->kode_akun} tidak dapat dihapus karena sudah memiliki riwayat transaksi jurnal.");
        }

        $akun->delete();
        return redirect()->route('admin.keuangan.index', ['tab' => 'coa'])
            ->with('sukses', "Akun {$akun->kode_akun} berhasil dihapus.");
    }

    /**
     * Cetak Laporan Keuangan Format Standar A4 (Laba Rugi, Neraca Saldo, Arus Kas).
     */
    public function cetakLaporan(Request $request): View
    {
        $tahun = (int) $request->query('tahun', date('Y'));
        $jenis = (string) $request->query('jenis', 'laba_rugi');

        $akunPendapatan = AkunKeuangan::where('kategori', 'pendapatan')->orderBy('kode_akun')->get();
        $akunBeban = AkunKeuangan::where('kategori', 'beban')->orderBy('kode_akun')->get();
        $akunAset = AkunKeuangan::where('kategori', 'aset')->orderBy('kode_akun')->get();
        $akunKewajiban = AkunKeuangan::where('kategori', 'kewajiban')->orderBy('kode_akun')->get();
        $akunEkuitas = AkunKeuangan::where('kategori', 'ekuitas')->orderBy('kode_akun')->get();

        return view('admin.keuangan.cetak', compact(
            'tahun',
            'jenis',
            'akunPendapatan',
            'akunBeban',
            'akunAset',
            'akunKewajiban',
            'akunEkuitas'
        ));
    }

    /**
     * Simpan Transaksi Kas Sederhana (Label & Nilai).
     */
    public function simpanKasSederhana(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal'           => 'required|date',
            'jenis'             => 'required|in:masuk,keluar',
            'kategori_label_id' => 'required|exists:keuangan_kategori_label,id',
            'nominal'           => 'required|numeric|min:1',
            'keterangan'        => 'nullable|string|max:500',
            'nama_pihak'        => 'nullable|string|max:150',
            'file_bukti'        => 'nullable|file|mimes:jpeg,jpg,png,pdf|max:3072',
        ]);

        $kategori = \App\Models\KeuanganKategoriLabel::findOrFail($validated['kategori_label_id']);
        $filePath = null;

        if ($request->hasFile('file_bukti')) {
            $filePath = $request->file('file_bukti')->store('bukti_kas', 'public');
        }

        $nomorTrx = \App\Models\KeuanganTransaksiKas::generateNomorTransaksi($validated['jenis']);

        \App\Models\KeuanganTransaksiKas::create([
            'nomor_transaksi'   => $nomorTrx,
            'tanggal'           => $validated['tanggal'],
            'jenis'             => $validated['jenis'],
            'kategori_label_id' => $kategori->id,
            'label_kategori'    => $kategori->nama_label,
            'nominal'           => (float) $validated['nominal'],
            'keterangan'        => $validated['keterangan'] ?? null,
            'nama_pihak'        => $validated['nama_pihak'] ?? null,
            'file_bukti'        => $filePath,
            'created_by'        => auth()->id(),
        ]);

        return redirect()->route('admin.keuangan.index', ['tab' => 'kas_harian'])
            ->with('sukses', "Transaksi kas {$nomorTrx} sebesar Rp " . number_format((float) $validated['nominal'], 0, ',', '.') . " berhasil dicatat.");
    }

    /**
     * Hapus Transaksi Kas Sederhana.
     */
    public function hapusKasSederhana(\App\Models\KeuanganTransaksiKas $transaksi): RedirectResponse
    {
        if ($transaksi->file_bukti && Storage::disk('public')->exists($transaksi->file_bukti)) {
            Storage::disk('public')->delete($transaksi->file_bukti);
        }

        $nomorTrx = $transaksi->nomor_transaksi;
        $transaksi->delete();

        return redirect()->route('admin.keuangan.index', ['tab' => 'kas_harian'])
            ->with('sukses', "Transaksi kas {$nomorTrx} berhasil dihapus.");
    }
}
