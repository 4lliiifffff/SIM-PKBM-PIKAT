<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgramPendidikan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProgramAdminController extends Controller
{
    public function index(Request $request): View
    {
        try {
            $cari = $request->input('cari');

            $query = ProgramPendidikan::orderBy('urutan');

            if ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('judul', 'like', "%{$cari}%")
                      ->orWhere('deskripsi_singkat', 'like', "%{$cari}%");
                });
            }

            $program = $query->get();
        } catch (\Throwable $e) {
            $program = collect();
            $cari = null;
        }

        return view('admin.cms.program.index', compact('program', 'cari'));
    }

    public function simpan(Request $request): RedirectResponse
    {
        $request->validate([
            'judul'             => ['required', 'string', 'max:255'],
            'deskripsi_singkat' => ['required', 'string'],
        ]);

        ProgramPendidikan::create([
            'kode_program'      => Str::slug($request->judul, '_'),
            'judul'             => $request->judul,
            'slug'              => Str::slug($request->judul),
            'deskripsi_singkat' => $request->deskripsi_singkat,
            'deskripsi_lengkap' => $request->deskripsi_singkat,
            'is_aktif'          => true,
        ]);

        return back()->with('sukses', 'Program pendidikan berhasil ditambahkan.');
    }

    public function update(Request $request, ProgramPendidikan $program): RedirectResponse
    {
        $request->validate([
            'judul'             => ['required', 'string', 'max:255'],
            'deskripsi_singkat' => ['required', 'string'],
        ]);

        $program->update([
            'judul'             => $request->judul,
            'deskripsi_singkat' => $request->deskripsi_singkat,
        ]);

        return back()->with('sukses', 'Program pendidikan berhasil diperbarui.');
    }

    public function hapus(ProgramPendidikan $program): RedirectResponse
    {
        $program->delete();
        return back()->with('sukses', 'Program pendidikan berhasil dihapus.');
    }
}
