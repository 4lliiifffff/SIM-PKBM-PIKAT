<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\GaleriMedia;
use App\Models\Postingan;
use App\Models\ProgramPendidikan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

/**
 * Controller halaman beranda / landing page publik.
 */
class BerandaController extends Controller
{
    /**
     * Tampilkan halaman beranda.
     * Menggunakan caching cerdas untuk memaksimalkan TTFB dan meminimalkan query database berulang.
     */
    public function index(): View
    {
        $programPendidikan = Cache::remember('beranda_program_pendidikan', 3600, function () {
            return ProgramPendidikan::aktif()->get();
        });

        $beritaTerbaru = Cache::remember('beranda_berita_terbaru', 1800, function () {
            return Postingan::terbit()
                ->with('penulis')
                ->orderByDesc('dipublikasikan_pada')
                ->limit(3)
                ->get();
        });

        $faqs = Cache::remember('beranda_faqs', 3600, function () {
            return Faq::aktif()->limit(6)->get();
        });

        try {
            $heroSlides = Cache::remember('beranda_hero_slides', 3600, function () {
                return GaleriMedia::aktif()->heroSlide()->get();
            });
            $fotoGaleri = Cache::remember('beranda_foto_galeri', 3600, function () {
                return GaleriMedia::aktif()->fotoGaleri()->limit(8)->get();
            });
        } catch (\Throwable $e) {
            $heroSlides = collect();
            $fotoGaleri = collect();
        }

        return view('publik.beranda', compact(
            'programPendidikan',
            'beritaTerbaru',
            'faqs',
            'heroSlides',
            'fotoGaleri'
        ));
    }

    /**
     * Autocomplete pencarian global (Program & Berita/Postingan).
     */
    public function autocomplete(Request $request): JsonResponse
    {
        $cari = $request->input('cari');
        if (! $cari) {
            return response()->json([]);
        }

        $hasil = [];

        // 1. Cari di Program Pendidikan
        $programs = ProgramPendidikan::cariMeili($cari, ['judul', 'deskripsi_singkat', 'kode_program'], 3);

        foreach ($programs as $p) {
            if (! $p->is_aktif) {
                continue;
            }
            $hasil[] = [
                'nama' => $p->judul,
                'slug' => $p->slug,
                'url' => route('program.tampil', $p->slug),
                'kategori' => 'Program Pendidikan',
                'subtext' => $p->deskripsi_singkat ?: 'Program pembelajaran terakreditasi.',
                'gambar' => '/storage/PKBM Pintar Berbakat.jpg.jpeg', // default image
            ];
        }

        // 2. Cari di Postingan / Berita
        $posts = Postingan::cariMeili($cari, ['judul', 'ringkasan', 'konten'], 4);

        foreach ($posts as $post) {
            if ($post->status !== 'terbit') {
                continue;
            }
            $hasil[] = [
                'nama' => $post->judul,
                'slug' => $post->slug,
                'url' => route('berita.tampil', $post->slug),
                'kategori' => 'Berita & Pengumuman',
                'subtext' => $post->ringkasan_otomatis ?: 'Informasi terbaru.',
                'gambar' => $post->gambar_url ?: '/storage/PKBM Pintar Berbakat.jpg.jpeg',
            ];
        }

        return response()->json($hasil);
    }
}
