<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengaturanSitus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller Manajemen Pengaturan Situs (CMS) Admin.
 */
class PengaturanSitusAdminController extends Controller
{
    /**
     * Tampilkan halaman formulir pengaturan situs.
     */
    public function index(): View
    {
        $pengaturanSemua = PengaturanSitus::all()->groupBy('grup');

        return view('admin.cms.pengaturan', compact('pengaturanSemua'));
    }

    /**
     * Simpan pembaruan pengaturan situs.
     */
    public function update(Request $request): RedirectResponse
    {
        $dataPengaturan = $request->except(['_token', '_method']);

        // 1. Simpan input teks/textarea biasa
        foreach ($dataPengaturan as $kunci => $nilai) {
            if ($request->hasFile($kunci)) {
                continue;
            }
            if ($nilai !== null) {
                $grup = 'umum';
                if (str_starts_with($kunci, 'hero_')) {
                    $grup = 'hero';
                } elseif (str_starts_with($kunci, 'sosmed_')) {
                    $grup = 'sosmed';
                } elseif (str_starts_with($kunci, 'wa_') || str_starts_with($kunci, 'email_') || str_starts_with($kunci, 'telepon_') || str_starts_with($kunci, 'alamat_') || str_starts_with($kunci, 'jam_')) {
                    $grup = 'kontak';
                }

                PengaturanSitus::updateOrCreate(
                    ['kunci' => $kunci],
                    [
                        'nilai' => $nilai,
                        'grup'  => $grup
                    ]
                );
            }
        }

        // 2. Simpan input file gambar
        foreach ($request->files->all() as $kunci => $file) {
            if ($request->hasFile($kunci) && $request->file($kunci)->isValid()) {
                $uploadedFile = $request->file($kunci);
                $path = $uploadedFile->store('pengaturan', 'public');
                $nilaiUrl = '/storage/' . $path;

                $grup = 'hero';
                if ($kunci === 'logo_situs' || $kunci === 'favicon_situs') {
                    $grup = 'media';
                }

                PengaturanSitus::updateOrCreate(
                    ['kunci' => $kunci],
                    [
                        'nilai' => $nilaiUrl,
                        'grup'  => $grup,
                        'tipe'  => 'gambar'
                    ]
                );
            }
        }

        PengaturanSitus::bersihkanCache();

        return back()->with('sukses', 'Pengaturan situs berhasil diperbarui.');
    }
}
