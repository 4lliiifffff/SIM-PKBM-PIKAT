<?php

declare(strict_types=1);

namespace App\Http\Controllers\KepalaSekolah;

use App\Http\Controllers\Admin\AkreditasiAdminController;
use App\Http\Controllers\Controller;
use App\Models\AkunKeuangan;
use App\Models\BospBundelTahunan;
use App\Models\DokumenAkreditasi;
use App\Models\JurnalTransaksi;
use App\Models\LogAudit;
use App\Models\Murid;
use App\Models\PenggajianTutor;
use App\Models\Pengguna;
use App\Models\RaporAkademik;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use App\Services\PenggajianTutorService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controller Dashboard Eksekutif Kepala Sekolah / Pimpinan PKBM.
 * Menyajikan ringkasan manajerial, pemantauan akademik, keuangan, dan akreditasi.
 */
class KepalaSekolahDashboardController extends Controller
{
    /**
     * Tampilkan Ringkasan Dashboard Eksekutif Kepala Sekolah.
     */
    public function index(): View
    {
        $tahunAjaranAktif = TahunAjaran::where('is_aktif', true)->first();

        // Statistik Murid
        $totalMurid = Murid::count();
        $muridAktif = Murid::where('status_murid', 'aktif')->count();
        $muridLulus = Murid::where('status_murid', 'lulus')->count();

        // Statistik PTK & Rombel
        $totalTutor = Pengguna::where('peran', 'tutor')->count();
        $totalRombel = Rombel::count();

        // Statistik Kesiapan Akreditasi 72 Butir (Terintegrasi Penuh)
        $akreditasiCtrl = app(AkreditasiAdminController::class);
        $statusAkreditasi = $akreditasiCtrl->hitungStatusAkreditasi();

        $totalButir = $statusAkreditasi['totalButir'];
        $butirTerpenuhi = $statusAkreditasi['totalTerpenuhi'];
        $persentaseAkreditasi = $totalButir > 0 ? round(($butirTerpenuhi / $totalButir) * 100, 1) : 0;
        $butirBelumLengkap = $statusAkreditasi['butirBelumLengkap'];
        $progressStandar = $statusAkreditasi['progressStandar'];

        // Statistik Keuangan Berjalan
        $semuaAkun = AkunKeuangan::withSum('jurnalDetail as total_debit', 'debit')
            ->withSum('jurnalDetail as total_kredit', 'kredit')
            ->get();
        $saldoKas = $semuaAkun->where('kategori', 'aset')->sum(fn ($a) => (float) $a->saldo_akhir);
        $totalPenerimaan = $semuaAkun->where('kategori', 'pendapatan')->sum(fn ($a) => (float) $a->saldo_akhir);
        $totalPengeluaran = $semuaAkun->where('kategori', 'beban')->sum(fn ($a) => (float) $a->saldo_akhir);

        // Berkas Bundel BOSP Terbaru
        $bundelBosp = BospBundelTahunan::latest()->take(5)->get();

        // Antrean Pengesahan Eksekutif Kepala Sekolah (REC-07)
        $raporMenungguPengesahan = RaporAkademik::with(['murid', 'rombel', 'tahunAjaran'])
            ->where('is_terbit', true)
            ->where(function ($q) {
                $q->whereNull('status_pengesahan_kepsek')
                    ->orWhere('status_pengesahan_kepsek', 'menunggu');
            })
            ->latest()
            ->take(10)
            ->get();

        $gajiMenungguPersetujuan = PenggajianTutor::with(['tutor', 'sk'])
            ->whereIn('status', ['draf', 'draft'])
            ->latest()
            ->take(10)
            ->get();

        $bospMenungguPengesahan = BospBundelTahunan::where(function ($q) {
            $q->whereNull('status_pengesahan_kepsek')
                ->orWhere('status_pengesahan_kepsek', 'menunggu');
        })->latest()->take(10)->get();

        return view('kepala-sekolah.dashboard', compact(
            'tahunAjaranAktif',
            'totalMurid',
            'muridAktif',
            'muridLulus',
            'totalTutor',
            'totalRombel',
            'persentaseAkreditasi',
            'butirTerpenuhi',
            'totalButir',
            'saldoKas',
            'totalPenerimaan',
            'totalPengeluaran',
            'bundelBosp',
            'butirBelumLengkap',
            'progressStandar',
            'raporMenungguPengesahan',
            'gajiMenungguPersetujuan',
            'bospMenungguPengesahan'
        ));
    }

    /**
     * Tampilkan Pemantauan Akademik & Kesiswaan.
     */
    public function akademik(): View
    {
        $tahunAjaranAktif = TahunAjaran::where('is_aktif', true)->first();
        $rombelList = Rombel::with(['programPendidikan', 'waliKelas', 'murid'])->get();
        $totalMurid = Murid::count();

        return view('kepala-sekolah.akademik', compact('tahunAjaranAktif', 'rombelList', 'totalMurid'));
    }

    /**
     * Tampilkan Laporan Keuangan & Kearsipan BOSP untuk Pimpinan.
     */
    public function keuangan(): View
    {
        $daftarAkun = AkunKeuangan::orderBy('kode_akun')->get();
        $jurnalTerbaru = JurnalTransaksi::with(['detail.akun', 'pembuat'])->latest('tanggal')->take(10)->get();
        $bundelBosp = BospBundelTahunan::latest()->get();

        return view('kepala-sekolah.keuangan', compact('daftarAkun', 'jurnalTerbaru', 'bundelBosp'));
    }

    /**
     * Tampilkan Kesiapan 8 Standar Akreditasi BAN-PDM.
     */
    public function akreditasi(): View
    {
        $dokumenList = DokumenAkreditasi::with('pengunggah')->latest()->paginate(15);
        $butirTerpenuhi = DokumenAkreditasi::distinct('butir_ke')->count('butir_ke');

        return view('kepala-sekolah.akreditasi', compact('dokumenList', 'butirTerpenuhi'));
    }

    /**
     * Sahkan e-Rapor Murid secara digital oleh Kepala Sekolah (REC-07).
     */
    public function sahkanRapor(Request $request, RaporAkademik $rapor): RedirectResponse
    {
        $lama = $rapor->toArray();
        $rapor->update([
            'status_pengesahan_kepsek' => 'disahkan',
            'disahkan_kepsek_oleh' => Auth::id(),
            'disahkan_kepsek_pada' => now(),
            'catatan_kepsek' => $request->input('catatan_kepsek'),
        ]);

        LogAudit::catat(
            tindakan: 'sahkan_rapor_kepsek',
            modul: 'akademik',
            targetId: $rapor->id,
            lama: $lama,
            baru: $rapor->fresh()->toArray()
        );

        return back()->with('sukses', 'e-Rapor murid berhasil disahkan oleh Kepala Sekolah.');
    }

    /**
     * Kembalikan e-Rapor untuk revisi oleh Wali Rombel / Admin (REC-07).
     */
    public function revisiRapor(Request $request, RaporAkademik $rapor): RedirectResponse
    {
        $request->validate([
            'catatan_kepsek' => ['required', 'string', 'max:1000'],
        ]);

        $lama = $rapor->toArray();
        $rapor->update([
            'status_pengesahan_kepsek' => 'revisi',
            'disahkan_kepsek_oleh' => Auth::id(),
            'disahkan_kepsek_pada' => now(),
            'catatan_kepsek' => $request->input('catatan_kepsek'),
        ]);

        LogAudit::catat(
            tindakan: 'revisi_rapor_kepsek',
            modul: 'akademik',
            targetId: $rapor->id,
            lama: $lama,
            baru: $rapor->fresh()->toArray()
        );

        return back()->with('sukses', 'Catatan revisi e-Rapor telah dikirimkan kembali ke tim akademik.');
    }

    /**
     * Setujui Slip Gaji Tutor dari Dashboard Eksekutif Kepala Sekolah (REC-07).
     */
    public function setujuiPenggajian(PenggajianTutor $penggajian, PenggajianTutorService $service): RedirectResponse
    {
        if (in_array($penggajian->status, ['disetujui', 'dibayarkan'], true)) {
            return back()->with('info', 'Slip penggajian tutor ini sudah disetujui sebelumnya.');
        }

        if ($penggajian->status !== 'draf') {
            $penggajian->update(['status' => 'draf']);
        }

        $lama = $penggajian->toArray();
        $service->setujuiDanCatatKas($penggajian, (int) Auth::id());

        LogAudit::catat(
            tindakan: 'setujui_penggajian_kepsek',
            modul: 'penggajian',
            targetId: $penggajian->id,
            lama: $lama,
            baru: $penggajian->fresh()->toArray()
        );

        return back()->with('sukses', "Slip gaji {$penggajian->nomor_slip} berhasil disetujui dan dicatat ke Buku Kas Umum.");
    }

    /**
     * Kembalikan / tolak draf Slip Gaji Tutor untuk revisi oleh Admin Keuangan (R7).
     */
    public function revisiPenggajian(Request $request, PenggajianTutor $penggajian): RedirectResponse
    {
        $catatanInput = $request->input('catatan_kepsek') ?? $request->input('catatan_revisi');
        $request->merge(['catatan_kepsek' => $catatanInput]);

        $validated = $request->validate([
            'catatan_kepsek' => ['required', 'string', 'max:1000'],
        ]);

        if (in_array($penggajian->status, ['disetujui', 'dibayarkan'], true)) {
            return back()->with('error', 'Slip gaji yang sudah dicairkan tidak dapat dikembalikan langsung.');
        }

        $lama = $penggajian->toArray();
        $catatanRevisi = '[Revisi Kepala Sekolah] ' . trim($validated['catatan_kepsek']);

        $penggajian->update([
            'status' => 'draf',
            'catatan_admin' => $catatanRevisi,
        ]);

        try {
            $penggajian->tutor?->notify(new \App\Notifications\NotifikasiSistem(
                judul: 'Revisi Slip Gaji Periode ' . $penggajian->nama_periode,
                pesan: $catatanRevisi,
                tautan: route('tutor.slip_gaji.index'),
                kategori: 'keuangan'
            ));
        } catch (\Throwable) {}

        LogAudit::catat(
            tindakan: 'revisi_penggajian_kepsek',
            modul: 'penggajian',
            targetId: $penggajian->id,
            lama: $lama,
            baru: $penggajian->fresh()->toArray()
        );

        return back()->with('sukses', "Catatan revisi untuk slip gaji {$penggajian->nomor_slip} berhasil dikirim ke Admin Keuangan.");
    }

    /**
     * Sahkan Bundel LPJ BOSP Tahunan oleh Kepala Sekolah (REC-07).
     */
    public function sahkanBundelBosp(Request $request, BospBundelTahunan $bundel): RedirectResponse
    {
        $lama = $bundel->toArray();
        $bundel->update([
            'status_pengesahan_kepsek' => 'disahkan',
            'disahkan_kepsek_oleh' => Auth::id(),
            'disahkan_kepsek_pada' => now(),
            'catatan_kepsek' => $request->input('catatan_kepsek'),
        ]);

        LogAudit::catat(
            tindakan: 'sahkan_bundel_bosp_kepsek',
            modul: 'keuangan_bosp',
            targetId: $bundel->id,
            lama: $lama,
            baru: $bundel->fresh()->toArray()
        );

        return back()->with('sukses', "Bundel LPJ BOSP Tahun {$bundel->tahun_anggaran} berhasil disahkan oleh Kepala Sekolah.");
    }

    /**
     * Kembalikan Bundel LPJ BOSP Tahunan untuk revisi (REC-07).
     */
    public function revisiBundelBosp(Request $request, BospBundelTahunan $bundel): RedirectResponse
    {
        $request->validate([
            'catatan_kepsek' => ['required', 'string', 'max:1000'],
        ]);

        $lama = $bundel->toArray();
        $bundel->update([
            'status_pengesahan_kepsek' => 'revisi',
            'disahkan_kepsek_oleh' => Auth::id(),
            'disahkan_kepsek_pada' => now(),
            'catatan_kepsek' => $request->input('catatan_kepsek'),
        ]);

        LogAudit::catat(
            tindakan: 'revisi_bundel_bosp_kepsek',
            modul: 'keuangan_bosp',
            targetId: $bundel->id,
            lama: $lama,
            baru: $bundel->fresh()->toArray()
        );

        return back()->with('sukses', "Catatan revisi Bundel LPJ BOSP Tahun {$bundel->tahun_anggaran} berhasil disimpan.");
    }
}
