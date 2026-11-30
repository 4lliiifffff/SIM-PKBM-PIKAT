<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\GaleriMedia;
use App\Models\PengaturanSitus;
use App\Models\PesanMasuk;
use App\Models\Postingan;
use App\Models\ProgramPendidikan;
use App\Services\LayananKonversiWebp;
use App\Services\LayananUrutan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller Terpadu Manajemen Pengaturan & Pusat Kendali CMS Website.
 */
class PengaturanSitusAdminController extends Controller
{
    /**
     * Mengambil seluruh himpunan data terpadu CMS (Statistik, Pengaturan, Hero Slides, Postingan & Pesan Terbaru).
     */
    public static function ambilDataCmsTerpadu(): array
    {
        try {
            LayananUrutan::pastikanUnikDanRapat(GaleriMedia::class, ['tipe' => 'hero_slide']);

            $pengaturanSemua = PengaturanSitus::all()->groupBy('grup');
            $heroSlides = GaleriMedia::heroSlide()->orderBy('id')->get();
            $urutanHeroBerikutnya = LayananUrutan::urutanBerikutnya(GaleriMedia::class, ['tipe' => 'hero_slide']);
            $totalPostingan = Postingan::count();
            $postinganTerbit = Postingan::where('status', 'terbit')->count();
            $totalProgram = ProgramPendidikan::count();
            $totalFaq = Faq::count();
            $totalHeroSlide = $heroSlides->count();
            $totalFotoGaleri = GaleriMedia::fotoGaleri()->count();
            $pesanBelumDibalas = PesanMasuk::where('status', 'belum_dibalas')->count();
            $totalPengaturan = PengaturanSitus::count();

            $postinganTerbaru = Postingan::with('penulis')->latest()->limit(5)->get();
            $pesanTerbaru = PesanMasuk::latest()->limit(5)->get();
        } catch (\Throwable $e) {
            $pengaturanSemua = collect();
            $heroSlides = collect();
            $urutanHeroBerikutnya = 1;
            $totalPostingan = 0;
            $postinganTerbit = 0;
            $totalProgram = 0;
            $totalFaq = 0;
            $totalHeroSlide = 0;
            $totalFotoGaleri = 0;
            $pesanBelumDibalas = 0;
            $totalPengaturan = 0;
            $postinganTerbaru = collect();
            $pesanTerbaru = collect();
        }

        return compact(
            'pengaturanSemua',
            'heroSlides',
            'urutanHeroBerikutnya',
            'totalPostingan',
            'postinganTerbit',
            'totalProgram',
            'totalFaq',
            'totalHeroSlide',
            'totalFotoGaleri',
            'pesanBelumDibalas',
            'totalPengaturan',
            'postinganTerbaru',
            'pesanTerbaru'
        );
    }

    /**
     * Tampilkan halaman terpadu Pengaturan Website & CMS.
     */
    public function index(): View
    {
        $data = self::ambilDataCmsTerpadu();

        return view('admin.cms.pengaturan', $data);
    }

    /**
     * Simpan pembaruan pengaturan situs dengan otomatisasi konversi WebP.
     */
    public function update(Request $request, LayananKonversiWebp $service): RedirectResponse
    {
        $request->validate([
            'logo_situs' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:3072'],
            'favicon_situs' => ['nullable', 'file', 'mimes:ico,png,jpg,jpeg,svg,webp', 'max:2048'],
            'hero_banner' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'logo_situs.mimes' => 'Logo situs harus berupa gambar (JPG, PNG, WebP, atau SVG).',
            'logo_situs.max' => 'Ukuran logo situs maksimal 3 MB.',
            'favicon_situs.mimes' => 'Favicon harus berformat PNG, WebP, JPG, ICO, atau SVG.',
            'favicon_situs.max' => 'Ukuran favicon maksimal 2 MB.',
            'hero_banner.mimes' => 'Gambar hero banner harus berformat JPG, PNG, atau WebP.',
            'hero_banner.max' => 'Ukuran hero banner maksimal 5 MB.',
        ]);

        $dataPengaturan = $request->except(['_token', '_method']);

        // 1. Simpan input teks/textarea biasa (hanya nilai skalar string/numerik)
        $kunciFileDiizinkan = ['logo_situs', 'favicon_situs', 'hero_banner'];

        foreach ($dataPengaturan as $kunci => $nilai) {
            if (! is_string($kunci) || $request->hasFile($kunci) || in_array($kunci, $kunciFileDiizinkan, true)) {
                continue;
            }
            if (is_scalar($nilai)) {
                $grup = 'umum';
                if (str_starts_with($kunci, 'hero_')) {
                    $grup = 'hero';
                } elseif (str_starts_with($kunci, 'sosmed_')) {
                    $grup = 'sosmed';
                } elseif (str_starts_with($kunci, 'wa_') || str_starts_with($kunci, 'email_') || str_starts_with($kunci, 'telepon_') || str_starts_with($kunci, 'alamat_') || str_starts_with($kunci, 'jam_') || str_starts_with($kunci, 'peta_')) {
                    $grup = 'kontak';
                }

                PengaturanSitus::updateOrCreate(
                    ['kunci' => $kunci],
                    [
                        'nilai' => (string) $nilai,
                        'grup' => $grup,
                    ]
                );
            }
        }

        // 2. Simpan input file gambar tervalidasi (Logo, Favicon, Hero Banner) dengan konversi WebP
        foreach ($kunciFileDiizinkan as $kunci) {
            if ($request->hasFile($kunci) && $request->file($kunci)->isValid()) {
                $uploadedFile = $request->file($kunci);

                // Konversi gambar ke format WebP via LayananKonversiWebp
                $path = $service->konversiDanSimpan($uploadedFile, 'pengaturan');
                $nilaiUrl = '/storage/'.$path;

                $grup = 'hero';
                if ($kunci === 'logo_situs' || $kunci === 'favicon_situs') {
                    $grup = 'media';
                }

                PengaturanSitus::updateOrCreate(
                    ['kunci' => $kunci],
                    [
                        'nilai' => $nilaiUrl,
                        'grup' => $grup,
                        'tipe' => 'gambar',
                    ]
                );
            }
        }

        PengaturanSitus::bersihkanCache();

        return back()->with('sukses', 'Pengaturan situs berhasil diperbarui.');
    }
}
