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
use Illuminate\View\View;

/**
 * Controller Pusat Kendali / Hub CMS Admin & Super Admin.
 */
class CmsDashboardAdminController extends Controller
{
    /**
     * Tampilkan halaman utama Pusat Kendali CMS.
     */
    public function __invoke(): View
    {
        try {
            $totalPostingan    = Postingan::count();
            $postinganTerbit   = Postingan::where('status', 'terbit')->count();
            $totalProgram      = ProgramPendidikan::count();
            $totalFaq          = Faq::count();
            $totalHeroSlide    = GaleriMedia::heroSlide()->count();
            $totalFotoGaleri   = GaleriMedia::fotoGaleri()->count();
            $pesanBelumDibalas = PesanMasuk::where('status', 'belum_dibalas')->count();

            $postinganTerbaru  = Postingan::with('penulis')->latest()->limit(5)->get();
            $pesanTerbaru      = PesanMasuk::latest()->limit(5)->get();
            $totalPengaturan   = PengaturanSitus::count();
        } catch (\Throwable $e) {
            $totalPostingan    = 0;
            $postinganTerbit   = 0;
            $totalProgram      = 0;
            $totalFaq          = 0;
            $totalHeroSlide    = 0;
            $totalFotoGaleri   = 0;
            $pesanBelumDibalas = 0;
            $totalPengaturan   = 0;
            $postinganTerbaru  = collect();
            $pesanTerbaru      = collect();
        }

        return view('admin.cms.index', compact(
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
        ));
    }
}
