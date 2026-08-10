<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAudit;
use App\Models\PemeriksaanBukuInduk;
use App\Models\PesertaDidik;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BukuIndukAdminController extends Controller
{
    public function index(Request $request): View
    {
        try {
            $query = PesertaDidik::with('pengguna')->latest();

            if ($request->has('program') && $request->program !== '') {
                $query->where('program_pendidikan', $request->program);
            }

            if ($request->has('q') && $request->q !== '') {
                $q = $request->q;
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama_lengkap', 'like', "%{$q}%")
                        ->orWhere('nomor_register', 'like', "%{$q}%")
                        ->orWhere('nisn', 'like', "%{$q}%");
                });
            }

            $pesertaDidik = $query->paginate(15);
            $jumlahStat = [
                'total'  => PesertaDidik::count(),
                'aktif'  => PesertaDidik::where('status_siswa', 'aktif')->count(),
                'lulus'  => PesertaDidik::where('status_siswa', 'lulus')->count(),
            ];
        } catch (\Throwable $e) {
            $pesertaDidik = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 15);
            $jumlahStat = ['total' => 0, 'aktif' => 0, 'lulus' => 0];
        }

        return view('admin.buku_induk.index', [
            'pesertaDidik' => $pesertaDidik,
            'jumlahStat'   => $jumlahStat,
        ]);
    }

    public function tampil(PesertaDidik $siswa): View
    {
        $siswa->load(['pemeriksaanBukuInduk.pemeriksa', 'dokumen', 'kartuPelajar', 'rapor.tahunAjaran']);

        return view('admin.buku_induk.tampil', [
            'siswa' => $siswa,
        ]);
    }

    public function inspek(Request $request, PesertaDidik $siswa): RedirectResponse
    {
        $request->validate([
            'jabatan_pemeriksa'   => ['required', 'string'],
            'catatan_pemeriksaan' => ['required', 'string'],
        ]);

        PemeriksaanBukuInduk::create([
            'peserta_didik_id'    => $siswa->id,
            'pemeriksa_id'        => auth()->id(),
            'jabatan_pemeriksa'   => $request->jabatan_pemeriksa,
            'tanggal_pemeriksaan' => now()->toDateString(),
            'catatan_pemeriksaan' => $request->catatan_pemeriksaan,
        ]);

        LogAudit::catat('pemeriksaan_buku_induk', 'buku_induk', $siswa->id);

        return back()->with('sukses', 'Log pemeriksaan Buku Induk berhasil dicatat.');
    }
}
