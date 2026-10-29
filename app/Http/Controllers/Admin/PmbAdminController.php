<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Actions\PMB\TerimaPmbKeBukuIndukAction;
use App\Http\Controllers\Controller;
use App\Models\PendaftaranPmb;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class PmbAdminController extends Controller
{
    public function index(Request $request): View
    {
        try {
            $query = PendaftaranPmb::with(['pesanMasuk', 'dokumen'])->latest();

            if ($request->has('status') && $request->status !== '') {
                $query->where('status', $request->status);
            }

            if ($request->has('q') && $request->q !== '') {
                $q = $request->q;
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama_lengkap', 'like', "%{$q}%")
                        ->orWhere('nomor_pendaftaran', 'like', "%{$q}%")
                        ->orWhere('nomor_wa', 'like', "%{$q}%");
                });
            }

            $pendaftarPmb = $query->paginate(15);
            $jumlahStat = [
                'semua' => PendaftaranPmb::count(),
                'baru' => PendaftaranPmb::where('status', 'baru')->count(),
                'diproses' => PendaftaranPmb::where('status', 'diproses')->count(),
                'diterima' => PendaftaranPmb::where('status', 'diterima')->count(),
            ];
        } catch (\Throwable $e) {
            $pendaftarPmb = new LengthAwarePaginator([], 0, 15);
            $jumlahStat = ['semua' => 0, 'baru' => 0, 'diproses' => 0, 'diterima' => 0];
        }

        return view('admin.pmb.index', [
            'pendaftarPmb' => $pendaftarPmb,
            'jumlahStat' => $jumlahStat,
        ]);
    }

    public function terima(PendaftaranPmb $pmb, TerimaPmbKeBukuIndukAction $action): RedirectResponse
    {
        $siswa = $action->eksekusi($pmb);

        return redirect()->route('admin.buku_induk.tampil', $siswa->id)
            ->with('sukses', "Calon siswa {$siswa->nama_lengkap} berhasil diterima dan didaftarkan ke Buku Induk Register dengan No. Register: {$siswa->nomor_register}.");
    }
}
