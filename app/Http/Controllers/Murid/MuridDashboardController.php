<?php

declare(strict_types=1);

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Models\PesertaDidik;
use App\Models\RaporAkademik;
use App\Services\LayananTokenQr;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * Controller Portal Murid / Warga Belajar Kesetaraan.
 * Mengelola tampilan dashboard belajar, lembar e-Rapor, dan Kartu Pelajar Digital.
 */
class MuridDashboardController extends Controller
{
    /**
     * Tampilkan Dashboard Belajar Murid.
     */
    public function index(): View
    {
        $murid = PesertaDidik::where('pengguna_id', auth()->id())->first();
        $raporTerbaru = $murid ? RaporAkademik::with(['rombel', 'tahunAjaran'])
            ->where('peserta_didik_id', $murid->id)
            ->latest()
            ->first() : null;

        return view('murid.dashboard', [
            'murid'        => $murid,
            'siswa'        => $murid, // Kompatibilitas variabel
            'raporTerbaru' => $raporTerbaru,
        ]);
    }

    /**
     * Tampilkan Lembar e-Rapor Digital Murid.
     */
    public function raport(): View
    {
        $murid = PesertaDidik::where('pengguna_id', auth()->id())->first();
        $rapor = $murid ? RaporAkademik::with(['rombel', 'tahunAjaran', 'nilaiAkademik.mataPelajaran', 'nilaiAkademik.tutor'])
            ->where('peserta_didik_id', $murid->id)
            ->latest()
            ->first() : null;

        return view('murid.raport', [
            'murid' => $murid,
            'siswa' => $murid,
            'rapor' => $rapor,
        ]);
    }

    /**
     * Tampilkan Kartu Pelajar Digital Murid (Standar ID-1).
     */
    public function kartu(LayananTokenQr $layananTokenQr): View
    {
        $murid = PesertaDidik::where('pengguna_id', auth()->id())->first();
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
