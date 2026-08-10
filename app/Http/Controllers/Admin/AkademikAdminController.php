<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use Illuminate\View\View;

class AkademikAdminController extends Controller
{
    public function index(): View
    {
        try {
            $tahunAjaran   = TahunAjaran::latest()->get();
            $rombel        = Rombel::with('tahunAjaran', 'waliTutor')->latest()->get();
            $mataPelajaran = MataPelajaran::orderBy('urutan')->get();
        } catch (\Throwable $e) {
            $tahunAjaran   = collect();
            $rombel        = collect();
            $mataPelajaran = collect();
        }

        return view('admin.akademik.index', [
            'tahunAjaran'   => $tahunAjaran,
            'rombel'        => $rombel,
            'mataPelajaran' => $mataPelajaran,
        ]);
    }
}
