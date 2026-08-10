<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Pengguna;
use App\Models\PesanMasuk;
use App\Models\Postingan;
use App\Models\ProgramPendidikan;
use Illuminate\View\View;

/**
 * Controller Beranda / Dashboard Utama Admin.
 */
class BerandaAdminController extends Controller
{
    /**
     * Tampilkan halaman dashboard utama admin dengan statistik realtime.
     */
    public function __invoke(): View
    {
        try {
            $statistik = [
                'total_pengguna'    => Pengguna::count(),
                'pesan_belum_dibaca'=> PesanMasuk::belumDibalas()->count(),
                'total_pesan'       => PesanMasuk::count(),
                'program_aktif'     => ProgramPendidikan::where('is_aktif', true)->count(),
                'postingan_terbit'  => Postingan::where('status', 'terbit')->count(),
                'faq_aktif'         => Faq::where('is_aktif', true)->count(),
            ];

            $pesanTerbaru = PesanMasuk::latest()
                ->take(5)
                ->get();
        } catch (\Throwable $e) {
            $statistik = [
                'total_pengguna'    => 0,
                'pesan_belum_dibaca'=> 0,
                'total_pesan'       => 0,
                'program_aktif'     => 0,
                'postingan_terbit'  => 0,
                'faq_aktif'         => 0,
            ];
            $pesanTerbaru = collect();
        }

        return view('admin.beranda', compact('statistik', 'pesanTerbaru'));
    }
}
