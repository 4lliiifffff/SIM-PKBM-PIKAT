<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\ProgramPendidikan;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller halaman program pendidikan publik.
 */
class ProgramPublikController extends Controller
{
    /**
     * Daftar semua program pendidikan aktif.
     */
    public function index(Request $request): View
    {
        $cari = $request->get('cari');

        $program = ProgramPendidikan::aktif()
            ->when($cari, function($q) use ($cari) {
                $q->where(function($sub) use ($cari) {
                    $sub->where('judul', 'like', "%{$cari}%")
                        ->orWhere('deskripsi_singkat', 'like', "%{$cari}%")
                        ->orWhere('deskripsi_lengkap', 'like', "%{$cari}%")
                        ->orWhere('kode_program', 'like', "%{$cari}%");
                });
            })
            ->get();

        return view('publik.program.index', compact('program', 'cari'));
    }

    /**
     * Detail satu program berdasarkan slug.
     */
    public function tampil(string $slug): View
    {
        $program = ProgramPendidikan::where('slug', $slug)
            ->where('is_aktif', true)
            ->firstOrFail();

        $programLain = ProgramPendidikan::aktif()
            ->where('id', '!=', $program->id)
            ->get();

        return view('publik.program.tampil', compact('program', 'programLain'));
    }
}
