<?php

declare(strict_types=1);

namespace App\Http\Controllers\Asesor;

use App\Http\Controllers\Controller;
use App\Models\Murid;
use App\Models\RaporAkademik;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AsesorBukuIndukController extends Controller
{
    /**
     * Tampilkan daftar seluruh murid pada Buku Induk (Read-Only).
     */
    public function index(Request $request): View
    {
        $program = $request->get('program');
        $status = $request->get('status');
        $cari = $request->get('cari');

        $query = Murid::with(['pengguna', 'rombel']);

        if ($program) {
            $query->where('program_pendidikan', $program);
        }

        if ($status) {
            $query->where(fn ($q) => $q->where('status_murid', $status)->orWhere('status_siswa', $status));
        }

        if ($cari) {
            $query->where(function ($q) use ($cari) {
                $q->where('nama_lengkap', 'like', "%{$cari}%")
                    ->orWhere('nomor_register', 'like', "%{$cari}%")
                    ->orWhere('nisn', 'like', "%{$cari}%")
                    ->orWhere('nik', 'like', "%{$cari}%");
            });
        }

        $murid = $query->orderBy('nomor_register', 'asc')->paginate(15)->withQueryString();

        $totalMurid = Murid::count();
        $totalSiswa = $totalMurid;
        $totalAktif = Murid::where('status_murid', 'aktif')->count();
        $totalLulus = Murid::where('status_murid', 'lulus')->count();
        $totalTerkunci = Murid::where('is_dikunci', true)->count();

        return view('asesor.buku_induk.index', compact(
            'totalMurid',
            'murid',
            'totalSiswa',
            'totalAktif',
            'totalLulus',
            'totalTerkunci',
            'program',
            'status',
            'cari'
        ));
    }

    /**
     * Tampilkan detail lembar buku induk lengkap (Lembar A - L) seorang murid (Read-Only).
     */
    public function tampil(Murid $murid): View
    {
        $murid = $murid;
        $murid->load(['pengguna', 'wali', 'raporAkademik.tahunAjaran', 'raporAkademik.nilaiAkademik.mataPelajaran']);

        return view('asesor.buku_induk.tampil', ['murid' => $murid, 'murid' => $murid]);
    }

    /**
     * Tampilkan lembar e-Rapor resmi murid (Read-Only).
     */
    public function tampilRapor(Murid $murid, RaporAkademik $rapor): View
    {
        $murid = $murid;
        $rapor->load(['tahunAjaran', 'rombel.tutor', 'nilaiAkademik.mataPelajaran', 'murid']);

        return view('asesor.buku_induk.rapor', compact('murid', 'rapor'));
    }
}
