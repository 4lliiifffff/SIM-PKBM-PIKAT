<?php

declare(strict_types=1);

namespace App\Http\Controllers\Asesor;

use App\Http\Controllers\Controller;
use App\Models\PesertaDidik;
use App\Models\RaporAkademik;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AsesorBukuIndukController extends Controller
{
    /**
     * Tampilkan daftar seluruh siswa pada Buku Induk (Read-Only).
     */
    public function index(Request $request): View
    {
        $program = $request->get('program');
        $status = $request->get('status');
        $cari = $request->get('cari');

        $query = PesertaDidik::with(['pengguna', 'rombel']);

        if ($program) {
            $query->where('program_pendidikan', $program);
        }

        if ($status) {
            $query->where('status_siswa', $status);
        }

        if ($cari) {
            $query->where(function ($q) use ($cari) {
                $q->where('nama_lengkap', 'like', "%{$cari}%")
                    ->orWhere('nomor_register', 'like', "%{$cari}%")
                    ->orWhere('nisn', 'like', "%{$cari}%")
                    ->orWhere('nik', 'like', "%{$cari}%");
            });
        }

        $siswa = $query->orderBy('nomor_register', 'asc')->paginate(15)->withQueryString();

        $totalSiswa = PesertaDidik::count();
        $totalAktif = PesertaDidik::where('status_siswa', 'aktif')->count();
        $totalLulus = PesertaDidik::where('status_siswa', 'lulus')->count();
        $totalTerkunci = PesertaDidik::where('is_dikunci', true)->count();

        return view('asesor.buku_induk.index', compact(
            'siswa',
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
     * Tampilkan detail lembar buku induk lengkap (Lembar A - L) seorang siswa (Read-Only).
     */
    public function tampil(PesertaDidik $siswa): View
    {
        $siswa->load(['pengguna', 'wali', 'raporAkademik.tahunAjaran', 'raporAkademik.nilaiAkademik.mataPelajaran']);

        return view('asesor.buku_induk.tampil', compact('siswa'));
    }

    /**
     * Tampilkan lembar e-Rapor resmi siswa (Read-Only).
     */
    public function tampilRapor(PesertaDidik $siswa, RaporAkademik $rapor): View
    {
        $rapor->load(['tahunAjaran', 'rombel.tutor', 'nilaiAkademik.mataPelajaran', 'pesertaDidik']);

        return view('asesor.buku_induk.rapor', compact('siswa', 'rapor'));
    }
}
