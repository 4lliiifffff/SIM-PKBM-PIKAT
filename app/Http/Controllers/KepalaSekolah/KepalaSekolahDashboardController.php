<?php

declare(strict_types=1);

namespace App\Http\Controllers\KepalaSekolah;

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
use Illuminate\Http\Request;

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

        // Statistik Kesiapan Akreditasi 72 Butir
        $totalButir = 72;
        $butirTerpenuhi = DokumenAkreditasi::distinct('butir_akreditasi_id')->count('butir_akreditasi_id');
        $persentaseAkreditasi = $totalButir > 0 ? round(($butirTerpenuhi / $totalButir) * 100, 1) : 0;

        // Statistik Keuangan Berjalan
        $saldoKas = AkunKeuangan::whereIn('kode_akun', ['1110', '1120'])->sum('saldo_berjalan');
        $totalPenerimaan = JurnalTransaksi::where('tipe_transaksi', 'penerimaan')->sum('total_nominal');
        $totalPengeluaran = JurnalTransaksi::where('tipe_transaksi', 'pengeluaran')->sum('total_nominal');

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
            'bundelBosp'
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
        $jurnalTerbaru = JurnalTransaksi::with(['details.akunKeuangan', 'petugas'])->latest('tanggal_transaksi')->take(10)->get();
        $bundelBosp = BospBundelTahunan::latest()->get();

        return view('kepala-sekolah.keuangan', compact('daftarAkun', 'jurnalTerbaru', 'bundelBosp'));
    }

    /**
     * Tampilkan Kesiapan 8 Standar Akreditasi BAN-PDM.
     */
    public function akreditasi(): View
    {
        $dokumenList = DokumenAkreditasi::with('petugas')->latest()->paginate(15);
        $butirTerpenuhi = DokumenAkreditasi::distinct('butir_akreditasi_id')->count('butir_akreditasi_id');

        return view('kepala-sekolah.akreditasi', compact('dokumenList', 'butirTerpenuhi'));
    }
}
