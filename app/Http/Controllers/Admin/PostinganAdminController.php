<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Postingan;
use App\Services\LayananKonversiWebp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostinganAdminController extends Controller
{
    public function index(Request $request): View
    {
        try {
            $cari = $request->input('cari');
            $kategori = $request->input('kategori');

            $query = Postingan::latest();

            if ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('judul', 'like', "%{$cari}%")
                      ->orWhere('konten', 'like', "%{$cari}%");
                });
            }

            if ($kategori) {
                $query->where('kategori', $kategori);
            }

            $postingan = $query->paginate(15)->withQueryString();
        } catch (\Throwable $e) {
            $postingan = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 15);
            $cari = null;
            $kategori = null;
        }

        return view('admin.cms.postingan.index', compact('postingan', 'cari', 'kategori'));
    }

    public function buat(): View
    {
        return view('admin.cms.postingan.buat');
    }

    public function simpan(Request $request, LayananKonversiWebp $service): RedirectResponse
    {
        $request->validate([
            'judul'     => ['required', 'string', 'max:255'],
            'kategori'  => ['required', 'string'],
            'konten'    => ['required', 'string'],
            'gambar'    => ['nullable', 'image', 'max:4096'],
        ]);

        $gambarUrl = null;
        if ($request->hasFile('gambar')) {
            $path = $service->konversiDanSimpan($request->file('gambar'), 'postingan');
            $gambarUrl = '/storage/' . $path;
        }

        Postingan::create([
            'penulis_id'           => auth()->id(),
            'judul'                => $request->judul,
            'slug'                 => Str::slug($request->judul) . '-' . Str::random(5),
            'kategori'             => $request->kategori,
            'ringkasan'            => Str::limit(strip_tags($request->konten), 160),
            'konten'               => $request->konten,
            'gambar_url'           => $gambarUrl,
            'status'               => 'terbit',
            'dipublikasikan_pada'  => now(),
        ]);

        return redirect()->route('admin.cms.postingan.index')->with('sukses', 'Postingan berita/pengumuman berhasil diterbitkan.');
    }

    public function edit(Postingan $postingan): View
    {
        return view('admin.cms.postingan.edit', compact('postingan'));
    }

    public function update(Request $request, Postingan $postingan, LayananKonversiWebp $service): RedirectResponse
    {
        $request->validate([
            'judul'    => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string'],
            'konten'   => ['required', 'string'],
            'gambar'   => ['nullable', 'image', 'max:4096'],
        ]);

        $data = [
            'judul'     => $request->judul,
            'kategori'  => $request->kategori,
            'ringkasan' => Str::limit(strip_tags($request->konten), 160),
            'konten'    => $request->konten,
        ];

        if ($request->hasFile('gambar')) {
            $path = $service->konversiDanSimpan($request->file('gambar'), 'postingan');
            $data['gambar_url'] = '/storage/' . $path;
        }

        $postingan->update($data);

        return redirect()->route('admin.cms.postingan.index')->with('sukses', 'Postingan berhasil diperbarui.');
    }

    public function hapus(Postingan $postingan): RedirectResponse
    {
        $postingan->delete();
        return back()->with('sukses', 'Postingan berhasil dihapus.');
    }
}
