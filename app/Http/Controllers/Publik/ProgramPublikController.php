<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\ProgramPendidikan;
use Illuminate\View\View;

/**
 * Controller halaman program pendidikan publik.
 */
class ProgramPublikController extends Controller
{
    /**
     * Daftar semua program pendidikan aktif.
     */
    public function index(): View
    {
        $program = ProgramPendidikan::aktif()->get();
        return view('publik.program.index', compact('program'));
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
