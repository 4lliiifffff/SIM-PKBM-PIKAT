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

        if ($cari) {
            $program = ProgramPendidikan::cariMeili($cari, ['judul', 'deskripsi_singkat', 'deskripsi_lengkap', 'kode_program'])
                ->filter(fn ($p) => $p->is_aktif);
        } else {
            $program = ProgramPendidikan::aktif()->get();
        }

        return view('publik.program.index', compact('program', 'cari'));
    }

    /**
     * Detail satu program berdasarkan slug.
     */
    public function tampil(string $slug): View
    {
        $program = ProgramPendidikan::with([
            'kurikulumProgram' => fn ($q) => $q->where('is_aktif', true),
        ])
            ->where('slug', $slug)
            ->where('is_aktif', true)
            ->firstOrFail();

        $programLain = ProgramPendidikan::aktif()
            ->where('id', '!=', $program->id)
            ->get();

        $kurikulumUtama = $program->kurikulumProgram->first();

        return view('publik.program.tampil', compact('program', 'programLain', 'kurikulumUtama'));
    }
}
