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

        foreach ($dataPengaturan as $kunci => $nilai) {
            if ($nilai !== null) {
                PengaturanSitus::where('kunci', $kunci)->update(['nilai' => $nilai]);
            }
        }

        return back()->with('sukses', 'Pengaturan situs berhasil diperbarui.');
    }
}
