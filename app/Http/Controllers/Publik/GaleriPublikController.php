<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\GaleriMedia;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller Halaman Galeri Foto Publik.
 */
class GaleriPublikController extends Controller
{
    /**
     * Tampilkan daftar galeri foto kegiatan PKBM.
     */
    public function index(Request $request): View
    {
        $cari = $request->input('cari');
        $kategori = $request->input('kategori');

        $query = GaleriMedia::aktif()->fotoGaleri();

        if ($cari) {
            $query->where(function ($q) use ($cari) {
                $q->where('judul', 'like', "%{$cari}%")
                    ->orWhere('deskripsi', 'like', "%{$cari}%")
                    ->orWhere('kategori', 'like', "%{$cari}%");
            });
        }

        if ($kategori && $kategori !== 'semua') {
            $query->where('kategori', $kategori);
        }

        $galeriFoto = $query->paginate(12)->withQueryString();

        // Ambil daftar kategori unik untuk tombol filter
        $kategoriList = GaleriMedia::aktif()
            ->fotoGaleri()
            ->whereNotNull('kategori')
            ->pluck('kategori')
            ->unique()
            ->values();

        return view('publik.galeri.index', compact('galeriFoto', 'kategoriList', 'cari', 'kategori'));
    }
}
