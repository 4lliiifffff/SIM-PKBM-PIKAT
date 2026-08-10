<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Postingan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Controller Manajemen Postingan (Berita & Pengumuman) CMS Admin.
 */
class PostinganAdminController extends Controller
{
    /**
     * Tampilkan daftar postingan berita/pengumuman.
     */
    public function index(Request $request): View
    {
        $query = Postingan::with('penulis');

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $query->where('judul', 'like', "%{$request->q}%");
        }

        $postingan = $query->latest()->paginate(10)->withQueryString();

        return view('admin.cms.postingan.index', compact('postingan'));
    }

    /**
     * Tampilkan formulir tambah postingan baru.
     */
    public function buat(): View
    {
        return view('admin.cms.postingan.buat');
    }

    /**
     * Simpan postingan baru.
     */
    public function simpan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul'     => ['required', 'string', 'max:255'],
            'kategori'  => ['required', 'string', 'in:berita,pengumuman,artikel'],
            'ringkasan' => ['nullable', 'string'],
            'konten'    => ['required', 'string'],
            'status'    => ['required', 'string', 'in:draf,terbit,diarsipkan'],
        ]);

        $validated['penulis_id']          = Auth::id();
        $validated['slug']                = Str::slug($validated['judul']);
        $validated['dipublikasikan_pada'] = $validated['status'] === 'terbit' ? now() : null;

        Postingan::create($validated);

        return redirect()
            ->route('admin.postingan.index')
            ->with('sukses', 'Postingan baru berhasil ditambahkan.');
    }

    /**
     * Tampilkan formulir edit postingan.
     */
    public function edit(Postingan $postingan): View
    {
        return view('admin.cms.postingan.edit', compact('postingan'));
    }

    /**
     * Perbarui postingan yang ada.
     */
    public function update(Request $request, Postingan $postingan): RedirectResponse
    {
        $validated = $request->validate([
            'judul'     => ['required', 'string', 'max:255'],
            'kategori'  => ['required', 'string', 'in:berita,pengumuman,artikel'],
            'ringkasan' => ['nullable', 'string'],
            'konten'    => ['required', 'string'],
            'status'    => ['required', 'string', 'in:draf,terbit,diarsipkan'],
        ]);

        $validated['slug'] = Str::slug($validated['judul']);
        if ($validated['status'] === 'terbit' && !$postingan->dipublikasikan_pada) {
            $validated['dipublikasikan_pada'] = now();
        }

        $postingan->update($validated);

        return redirect()
            ->route('admin.postingan.index')
            ->with('sukses', 'Postingan berhasil diperbarui.');
    }

    /**
     * Hapus postingan.
     */
    public function hapus(Postingan $postingan): RedirectResponse
    {
        $postingan->delete();

        return redirect()
            ->route('admin.postingan.index')
            ->with('sukses', 'Postingan berhasil dihapus.');
    }
}
