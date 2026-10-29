<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Postingan;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller halaman berita dan pengumuman publik.
 */
class BeritaPublikController extends Controller
{
    /**
     * Daftar semua postingan terbit.
     */
    public function index(Request $request): View
    {
        $kategori = $request->get('kategori');
        $cari = $request->get('cari');

        $postingan = Postingan::terbit()
            ->with('penulis')
            ->when($kategori, fn ($q) => $q->kategori($kategori))
            ->when($cari, function ($q) use ($cari) {
                $q->where(function ($sub) use ($cari) {
                    $sub->where('judul', 'like', "%{$cari}%")
                        ->orWhere('konten', 'like', "%{$cari}%")
                        ->orWhere('ringkasan', 'like', "%{$cari}%");
                });
            })
            ->orderByDesc('dipublikasikan_pada')
            ->paginate(9)
            ->withQueryString();

        return view('publik.berita.index', compact('postingan', 'kategori', 'cari'));
    }

    /**
     * Detail satu postingan berdasarkan slug.
     */
    public function tampil(string $slug): View
    {
        $postingan = Postingan::terbit()
            ->with('penulis')
            ->where('slug', $slug)
            ->firstOrFail();

        // Increment view counter
        $postingan->increment('jumlah_tayang');

        $postinganTerkait = Postingan::terbit()
            ->with('penulis')
            ->where('id', '!=', $postingan->id)
            ->where('kategori', $postingan->kategori)
            ->orderByDesc('dipublikasikan_pada')
            ->limit(3)
            ->get();

        return view('publik.berita.tampil', compact('postingan', 'postinganTerkait'));
    }
}
