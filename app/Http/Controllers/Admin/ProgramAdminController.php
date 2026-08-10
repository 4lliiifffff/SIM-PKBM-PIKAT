<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgramPendidikan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Controller Manajemen Program Pendidikan CMS Admin.
 */
class ProgramAdminController extends Controller
{
    /**
     * Tampilkan daftar program pendidikan.
     */
    public function index(): View
    {
        $programList = ProgramPendidikan::orderBy('urutan')->get();

        return view('admin.cms.program.index', compact('programList'));
    }

    /**
     * Simpan program pendidikan baru.
     */
    public function simpan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_program'      => ['required', 'string', 'max:50', 'unique:program_pendidikan,kode_program'],
            'judul'             => ['required', 'string', 'max:255'],
            'deskripsi_singkat' => ['required', 'string'],
            'deskripsi_lengkap' => ['nullable', 'string'],
            'urutan'            => ['nullable', 'integer'],
            'is_aktif'          => ['boolean'],
        ]);

        $validated['slug']     = Str::slug($validated['judul']);
        $validated['is_aktif'] = $request->boolean('is_aktif', true);

        ProgramPendidikan::create($validated);

        return back()->with('sukses', 'Program pendidikan berhasil ditambahkan.');
    }

    /**
     * Perbarui program pendidikan.
     */
    public function update(Request $request, ProgramPendidikan $program): RedirectResponse
    {
        $validated = $request->validate([
            'judul'             => ['required', 'string', 'max:255'],
            'deskripsi_singkat' => ['required', 'string'],
            'deskripsi_lengkap' => ['nullable', 'string'],
            'urutan'            => ['nullable', 'integer'],
            'is_aktif'          => ['boolean'],
        ]);

        $validated['slug']     = Str::slug($validated['judul']);
        $validated['is_aktif'] = $request->boolean('is_aktif');

        $program->update($validated);

        return back()->with('sukses', 'Program pendidikan berhasil diperbarui.');
    }

    /**
     * Hapus program pendidikan.
     */
    public function hapus(ProgramPendidikan $program): RedirectResponse
    {
        $program->delete();

        return back()->with('sukses', 'Program pendidikan berhasil dihapus.');
    }
}
