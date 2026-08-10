<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Postingan;
use App\Models\ProgramPendidikan;
use Illuminate\View\View;

/**
 * Controller halaman beranda / landing page publik.
 */
class BerandaController extends Controller
{
    /**
     * Tampilkan halaman beranda.
     */
    public function index(): View
    {
        $programPendidikan = ProgramPendidikan::aktif()->get();

        $beritaTerbaru = Postingan::terbit()
            ->with('penulis')
            ->orderByDesc('dipublikasikan_pada')
            ->limit(3)
            ->get();

        $faqs = Faq::aktif()->limit(6)->get();

        return view('publik.beranda', compact(
            'programPendidikan',
            'beritaTerbaru',
            'faqs'
        ));
    }
}
