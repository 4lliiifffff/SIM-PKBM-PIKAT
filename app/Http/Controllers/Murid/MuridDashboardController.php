<?php

declare(strict_types=1);

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Models\BahanAjar;
use App\Models\MataPelajaran;
use App\Models\PesertaDidik;
use App\Models\RaporAkademik;
use App\Models\Rombel;
use App\Services\LayananTokenQr;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Controller Portal Murid / Warga Belajar Kesetaraan.
 * Mengelola tampilan dashboard belajar, lembar e-Rapor multi-semester, rombongan belajar, dan Kartu Pelajar Digital.
 */
class MuridDashboardController extends Controller
{
    /**
     * Tampilkan Dashboard Belajar Murid.
     */
    public function index(): View
    {
        $murid = PesertaDidik::where('pengguna_id', Auth::id())->first();

        $raporTerbaru = null;
        $rombelAktif = null;
        $totalBahanAjar = 0;
        $totalDokumen = 0;

        if ($murid) {
            $raporTerbaru = RaporAkademik::with(['rombel.tahunAjaran', 'rombel.waliTutor', 'tahunAjaran'])
                ->where('peserta_didik_id', $murid->id)
                ->latest('id')
                ->first();

            $rombelAktif = $murid->rombelAktif();

            // Hitung bahan ajar yang relevan
            $mapelIds = collect();
            if ($rombelAktif) {
                $mapelIds = DB::table('rombel_mata_pelajaran')
                    ->where('rombel_id', $rombelAktif->id)
                    ->pluck('mata_pelajaran_id');
            }

            if ($mapelIds->isEmpty() && $murid->program_pendidikan) {
                $mapelIds = MataPelajaran::where('program', 'like', '%' . $murid->program_pendidikan . '%')
                    ->pluck('id');
            }

            $totalBahanAjar = BahanAjar::when($mapelIds->isNotEmpty(), function ($q) use ($mapelIds) {
                $q->whereIn('mata_pelajaran_id', $mapelIds);
            })->count();

            $totalDokumen = $murid->dokumen()->count();
        }

        return view('murid.dashboard', [
            'murid'          => $murid,
            'siswa'          => $murid, // Kompatibilitas variabel
            'raporTerbaru'   => $raporTerbaru,
            'rombelAktif'    => $rombelAktif,
            'totalBahanAjar' => $totalBahanAjar,
            'totalDokumen'   => $totalDokumen,
        ]);
    }

    /**
     * Tampilkan Lembar e-Rapor Digital Murid dengan dukungan Multi-Semester.
     */
    public function raport(Request $request): View
    {
        $murid = PesertaDidik::where('pengguna_id', Auth::id())->first();

        $daftarRapor = collect();
        $rapor = null;

        if ($murid) {
            $daftarRapor = RaporAkademik::with(['rombel', 'tahunAjaran'])
                ->where('peserta_didik_id', $murid->id)
                ->orderByDesc('id')
                ->get();

            // Pemilih rapor berdasarkan ID atau default yang terbaru
            if ($request->filled('rapor_id')) {
                $raporId = (int) $request->rapor_id;
                $rapor = RaporAkademik::with(['rombel.waliTutor', 'tahunAjaran', 'nilaiAkademik.mataPelajaran', 'nilaiAkademik.tutor'])
                    ->where('peserta_didik_id', $murid->id)
                    ->where('id', $raporId)
                    ->first();
            }

            if (!$rapor && $daftarRapor->isNotEmpty()) {
                $rapor = RaporAkademik::with(['rombel.waliTutor', 'tahunAjaran', 'nilaiAkademik.mataPelajaran', 'nilaiAkademik.tutor'])
                    ->where('peserta_didik_id', $murid->id)
                    ->latest('id')
                    ->first();
            }
        }

        return view('murid.raport', [
            'murid'       => $murid,
            'siswa'       => $murid,
            'rapor'       => $rapor,
            'daftarRapor' => $daftarRapor,
        ]);
    }

    /**
     * Tampilkan Informasi Rombongan Belajar, Tutor Pengampu, dan Rekan Sekelas.
     */
    public function rombel(): View
    {
        $murid = PesertaDidik::where('pengguna_id', Auth::id())->first();
        $rombel = $murid ? $murid->rombelAktif() : null;

        $daftarMataPelajaran = collect();
        $temanSekelas = collect();

        if ($rombel) {
            // Ambil daftar mata pelajaran beserta tutor pengampunya di rombel ini
            $daftarMataPelajaran = DB::table('rombel_mata_pelajaran')
                ->join('mata_pelajaran', 'rombel_mata_pelajaran.mata_pelajaran_id', '=', 'mata_pelajaran.id')
                ->leftJoin('pengguna', 'rombel_mata_pelajaran.tutor_id', '=', 'pengguna.id')
                ->where('rombel_mata_pelajaran.rombel_id', $rombel->id)
                ->select(
                    'mata_pelajaran.id as mapel_id',
                    'mata_pelajaran.kode_mapel',
                    'mata_pelajaran.nama_mapel',
                    'mata_pelajaran.kkm',
                    'pengguna.nama as nama_tutor',
                    'pengguna.email as email_tutor'
                )
                ->orderBy('mata_pelajaran.nama_mapel')
                ->get();

            // Ambil teman sekelas di rombel yang sama via tabel rapor_akademik
            $pesertaIds = RaporAkademik::where('rombel_id', $rombel->id)
                ->pluck('peserta_didik_id')
                ->unique();

            if ($pesertaIds->isNotEmpty()) {
                $temanSekelas = PesertaDidik::whereIn('id', $pesertaIds)
                    ->orderBy('nama_lengkap')
                    ->get();
            }
        }

        return view('murid.rombel', [
            'murid'               => $murid,
            'siswa'               => $murid,
            'rombel'              => $rombel,
            'daftarMataPelajaran' => $daftarMataPelajaran,
            'temanSekelas'        => $temanSekelas,
        ]);
    }

    /**
     * Tampilkan Kartu Pelajar Digital Murid (Standar ID-1).
     */
    public function kartu(LayananTokenQr $layananTokenQr): View
    {
        $murid = PesertaDidik::where('pengguna_id', Auth::id())->first();
        $kartu = null;

        if ($murid) {
            $kartu = $murid->kartuPelajar ?? $layananTokenQr->terbitkanKartu($murid);
        }

        return view('murid.kartu', [
            'murid' => $murid,
            'siswa' => $murid,
            'kartu' => $kartu,
        ]);
    }
}
