<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GaleriMedia;
use App\Services\LayananKonversiWebp;
use App\Services\LayananUrutan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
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
            LayananUrutan::pastikanUnikDanRapat(GaleriMedia::class, ['tipe' => 'foto_galeri']);

            $cari = $request->input('cari');
            $kategori = $request->input('kategori');

            $queryFoto = GaleriMedia::where('tipe', 'foto_galeri')
                ->orderBy('urutan')
                ->orderBy('id');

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
            $urutanGaleriBerikutnya = LayananUrutan::urutanBerikutnya(GaleriMedia::class, ['tipe' => 'foto_galeri']);
        } catch (\Throwable $e) {
            $fotoGaleri = new LengthAwarePaginator([], 0, 12);
            $kategoriList = collect();
            $urutanGaleriBerikutnya = 1;
            $cari = null;
            $kategori = null;
        }

        return view('admin.cms.galeri.index', compact(
            'fotoGaleri',
            'kategoriList',
            'urutanGaleriBerikutnya',
            'cari',
            'kategori'
        ));
    }

    /**
     * Simpan banner hero atau foto galeri kegiatan baru dengan auto-shift urutan unik.
     */
    public function simpan(Request $request, LayananKonversiWebp $service): RedirectResponse
    {
        $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'tipe' => ['nullable', 'in:hero_slide,foto_galeri'],
            'gambar' => ['required', 'image', 'max:5120'],
            'deskripsi' => ['nullable', 'string'],
            'link_url' => ['nullable', 'string', 'max:255'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'urutan' => ['nullable', 'integer', 'min:1'],
        ], [
            'urutan.integer' => 'Urutan tampil harus berupa angka bulat.',
            'urutan.min' => 'Urutan tampil minimal bernilai 1.',
        ]);

        $tipe = $request->input('tipe', 'foto_galeri');
        $path = $service->konversiDanSimpan($request->file('gambar'), 'galeri');
        $gambarUrl = '/storage/'.$path;

        $urutanDiminta = $request->filled('urutan') ? (int) $request->input('urutan') : null;

        $urutanFinal = DB::transaction(function () use ($request, $tipe, $gambarUrl, $urutanDiminta): int {
            $posisiTarget = LayananUrutan::siapkanUrutanSimpan(
                GaleriMedia::class,
                $urutanDiminta,
                ['tipe' => $tipe]
            );

            GaleriMedia::create([
                'judul' => $request->judul,
                'tipe' => $tipe,
                'gambar_url' => $gambarUrl,
                'deskripsi' => $request->deskripsi,
                'link_url' => $request->link_url,
                'kategori' => $request->kategori ?? 'Kegiatan PKBM',
                'urutan' => $posisiTarget,
                'is_aktif' => true,
            ]);

            return $posisiTarget;
        });

        $labelTipe = $tipe === 'hero_slide' ? 'Banner hero' : 'Foto galeri';

        return back()->with('sukses', "{$labelTipe} berhasil ditambahkan pada urutan #{$urutanFinal}.");
    }

    /**
     * Perbarui banner hero atau foto galeri kegiatan dengan auto-shift urutan unik.
     */
    public function update(Request $request, GaleriMedia $galeri, LayananKonversiWebp $service): RedirectResponse
    {
        $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'tipe' => ['nullable', 'in:hero_slide,foto_galeri'],
            'gambar' => ['nullable', 'image', 'max:5120'],
            'deskripsi' => ['nullable', 'string'],
            'link_url' => ['nullable', 'string', 'max:255'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'urutan' => ['nullable', 'integer', 'min:1'],
        ], [
            'urutan.integer' => 'Urutan tampil harus berupa angka bulat.',
            'urutan.min' => 'Urutan tampil minimal bernilai 1.',
        ]);

        $tipeLama = $galeri->tipe;
        $tipeBaru = $request->input('tipe', $galeri->tipe);

        $data = [
            'judul' => $request->judul,
            'tipe' => $tipeBaru,
            'deskripsi' => $request->deskripsi,
            'link_url' => $request->link_url,
            'kategori' => $request->kategori ?? $galeri->kategori,
        ];

        if ($request->hasFile('gambar')) {
            $path = $service->konversiDanSimpan($request->file('gambar'), 'galeri');
            $data['gambar_url'] = '/storage/'.$path;
        }

        $urutanDiminta = $request->filled('urutan') ? (int) $request->input('urutan') : (int) $galeri->urutan;

        $urutanFinal = DB::transaction(function () use ($galeri, $data, $tipeLama, $tipeBaru, $urutanDiminta): int {
            $posisiTarget = LayananUrutan::siapkanUrutanSimpan(
                GaleriMedia::class,
                $urutanDiminta,
                ['tipe' => $tipeBaru],
                $galeri->id
            );

            $data['urutan'] = $posisiTarget;
            $galeri->update($data);

            if ($tipeLama !== $tipeBaru) {
                LayananUrutan::rapikanUrutan(GaleriMedia::class, ['tipe' => $tipeLama]);
            }

            return $posisiTarget;
        });

        $labelTipe = $tipeBaru === 'hero_slide' ? 'Banner hero' : 'Foto galeri';

        return back()->with('sukses', "{$labelTipe} berhasil diperbarui pada urutan #{$urutanFinal}.");
    }

    /**
     * Toggle status aktif/non-aktif item.
     */
    public function toggleStatus(GaleriMedia $galeri): RedirectResponse
    {
        $galeri->update(['is_aktif' => ! $galeri->is_aktif]);
        $statusTeks = $galeri->is_aktif ? 'diaktifkan' : 'dinonaktifkan';
        $labelTipe = $galeri->tipe === 'hero_slide' ? 'Banner hero' : 'Foto galeri';

        return back()->with('sukses', "{$labelTipe} berhasil {$statusTeks}.");
    }

    /**
     * Hapus item galeri / slider dan susun ulang (re-index) urutan item tersisa.
     */
    public function hapus(GaleriMedia $galeri): RedirectResponse
    {
        $tipe = $galeri->tipe;

        DB::transaction(function () use ($galeri, $tipe): void {
            $galeri->delete();
            LayananUrutan::rapikanUrutan(GaleriMedia::class, ['tipe' => $tipe]);
        });

        $labelTipe = $tipe === 'hero_slide' ? 'Banner hero' : 'Foto galeri';

        return back()->with('sukses', "{$labelTipe} berhasil dihapus dan urutan item tersisa telah disusun ulang.");
    }
}
