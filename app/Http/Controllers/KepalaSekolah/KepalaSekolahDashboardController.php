<?php

declare(strict_types=1);

namespace App\Http\Controllers\KepalaSekolah;

use App\Http\Controllers\Admin\AkreditasiAdminController;
use App\Http\Controllers\Controller;
use App\Models\AkunKeuangan;
use App\Models\BospBundelTahunan;
use App\Models\DokumenAkreditasi;
use App\Models\JurnalTransaksi;
use App\Models\Pengguna;
use App\Models\PesertaDidik;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use Illuminate\Contracts\View\View;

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

        // Statistik Warga Belajar
        $totalMurid = PesertaDidik::count();
        $muridAktif = PesertaDidik::where('status_siswa', 'aktif')->count();
        $muridLulus = PesertaDidik::where('status_siswa', 'lulus')->count();

        // Statistik PTK & Rombel
        $totalTutor = Pengguna::where('peran', 'tutor')->count();
        $totalRombel = Rombel::count();

        // Statistik Kesiapan Akreditasi 72 Butir (Terintegrasi Penuh)
        $akreditasiCtrl = app(AkreditasiAdminController::class);
        $reflection = new \ReflectionMethod($akreditasiCtrl, 'hitungStatusAkreditasi');
        $reflection->setAccessible(true);
        $statusAkreditasi = $reflection->invoke($akreditasiCtrl);

        $totalButir = $statusAkreditasi['totalButir'];
        $butirTerpenuhi = $statusAkreditasi['totalTerpenuhi'];
        $persentaseAkreditasi = $totalButir > 0 ? round(($butirTerpenuhi / $totalButir) * 100, 1) : 0;
        $butirBelumLengkap = $statusAkreditasi['butirBelumLengkap'];
        $progressStandar = $statusAkreditasi['progressStandar'];

        // Statistik Keuangan Berjalan
        $saldoKas = AkunKeuangan::where('kategori', 'aset')->get()->sum(fn ($a) => (float) $a->saldo_akhir);
        $totalPenerimaan = AkunKeuangan::where('kategori', 'pendapatan')->get()->sum(fn ($a) => (float) $a->saldo_akhir);
        $totalPengeluaran = AkunKeuangan::where('kategori', 'beban')->get()->sum(fn ($a) => (float) $a->saldo_akhir);

        // Berkas Bundel BOSP Terbaru
        $bundelBosp = BospBundelTahunan::latest()->take(5)->get();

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
            'progressStandar'
        ));
    }

    /**
     * Tampilkan Pemantauan Akademik & Kesiswaan.
     */
    public function akademik(): View
    {
        $tahunAjaranAktif = TahunAjaran::where('is_aktif', true)->first();
        $rombelList = Rombel::with(['programPendidikan', 'waliKelas', 'pesertaDidik'])->get();
        $totalMurid = PesertaDidik::count();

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
}
