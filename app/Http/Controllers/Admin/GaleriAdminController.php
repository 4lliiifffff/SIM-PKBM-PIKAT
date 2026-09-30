<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GaleriMedia;
use App\Services\LayananKonversiWebp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller Manajemen Galeri Media & Slider Hero Landing Page (CMS Administrator).
 */
class GaleriAdminController extends Controller
{
    /**
     * Tampilkan daftar item galeri kegiatan.
     */
    public function index(Request $request): View
    {
        try {
            $cari     = $request->input('cari');
            $kategori = $request->input('kategori');

            $queryFoto = GaleriMedia::where('tipe', 'foto_galeri')->orderBy('urutan');

            if ($cari) {
                $queryFoto->where(function ($q) use ($cari) {
                    $q->where('judul', 'like', "%{$cari}%")
                      ->orWhere('deskripsi', 'like', "%{$cari}%")
                      ->orWhere('kategori', 'like', "%{$cari}%");
                });
            }

            if ($kategori) {
                $queryFoto->where('kategori', $kategori);
            }

            $fotoGaleri = $queryFoto->paginate(12)->withQueryString();
            $kategoriList = GaleriMedia::where('tipe', 'foto_galeri')
                                       ->whereNotNull('kategori')
                                       ->pluck('kategori')
                                       ->unique();
        } catch (\Throwable $e) {
            $fotoGaleri   = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 12);
            $kategoriList = collect();
            $cari         = null;
            $kategori     = null;
        }

        return view('admin.cms.galeri.index', compact('fotoGaleri', 'kategoriList', 'cari', 'kategori'));
    }

    /**
     * Simpan foto galeri kegiatan baru.
     */
    public function simpan(Request $request, LayananKonversiWebp $service): RedirectResponse
    {
        $request->validate([
            'judul'     => ['required', 'string', 'max:255'],
            'tipe'      => ['nullable', 'in:hero_slide,foto_galeri'],
            'gambar'    => ['required', 'image', 'max:5120'],
            'deskripsi' => ['nullable', 'string'],
            'link_url'  => ['nullable', 'string', 'max:255'],
            'kategori'  => ['nullable', 'string', 'max:100'],
            'urutan'    => ['nullable', 'integer', 'min:1'],
        ]);

        $tipe = $request->input('tipe', 'foto_galeri');
        $path = $service->konversiDanSimpan($request->file('gambar'), 'galeri');
        $gambarUrl = '/storage/' . $path;

        GaleriMedia::create([
            'judul'      => $request->judul,
            'tipe'       => $tipe,
            'gambar_url' => $gambarUrl,
            'deskripsi'  => $request->deskripsi,
            'link_url'   => $request->link_url,
            'kategori'   => $request->kategori ?? 'Kegiatan PKBM',
            'urutan'     => $request->urutan ?? ((GaleriMedia::where('tipe', $tipe)->max('urutan') ?? 0) + 1),
            'is_aktif'   => true,
        ]);

        return back()->with('sukses', 'Foto galeri berhasil ditambahkan.');
    }

    /**
     * Perbarui foto galeri kegiatan.
     */
    public function update(Request $request, GaleriMedia $galeri, LayananKonversiWebp $service): RedirectResponse
    {
        $request->validate([
            'judul'     => ['required', 'string', 'max:255'],
            'tipe'      => ['nullable', 'in:hero_slide,foto_galeri'],
            'gambar'    => ['nullable', 'image', 'max:5120'],
            'deskripsi' => ['nullable', 'string'],
            'link_url'  => ['nullable', 'string', 'max:255'],
            'kategori'  => ['nullable', 'string', 'max:100'],
            'urutan'    => ['nullable', 'integer', 'min:1'],
        ]);

        $data = [
            'judul'     => $request->judul,
            'tipe'      => $request->input('tipe', $galeri->tipe),
            'deskripsi' => $request->deskripsi,
            'link_url'  => $request->link_url,
            'kategori'  => $request->kategori ?? $galeri->kategori,
            'urutan'    => $request->urutan ?? $galeri->urutan,
        ];

        if ($request->hasFile('gambar')) {
            $path = $service->konversiDanSimpan($request->file('gambar'), 'galeri');
            $data['gambar_url'] = '/storage/' . $path;
        }

        $galeri->update($data);

        return back()->with('sukses', 'Foto galeri berhasil diperbarui.');
    }

    /**
     * Toggle status aktif/non-aktif item.
     */
    public function toggleStatus(GaleriMedia $galeri): RedirectResponse
    {
        $galeri->update(['is_aktif' => !$galeri->is_aktif]);
        $statusTeks = $galeri->is_aktif ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('sukses', "Item galeri/slider berhasil {$statusTeks}.");
    }

    /**
     * Hapus item galeri / slider.
     */
    public function hapus(GaleriMedia $galeri): RedirectResponse
    {
        $galeri->delete();

        return back()->with('sukses', 'Item galeri/slider berhasil dihapus.');
    }
}
