<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller Manajemen FAQ (Pertanyaan Umum) CMS Admin.
 */
class FaqAdminController extends Controller
{
    /**
     * Tampilkan daftar FAQ.
     */
    public function index(): View
    {
        $faqs = Faq::orderBy('urutan')->get();

        return view('admin.cms.faq.index', compact('faqs'));
    }

    /**
     * Simpan FAQ baru.
     */
    public function simpan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pertanyaan' => ['required', 'string', 'max:550'],
            'jawaban'    => ['required', 'string'],
            'kategori'   => ['required', 'string', 'in:umum,pmb,akademik'],
            'urutan'     => ['nullable', 'integer'],
            'is_aktif'   => ['boolean'],
        ]);

        $validated['is_aktif'] = $request->boolean('is_aktif', true);

        Faq::create($validated);

        return back()->with('sukses', 'Pertanyaan FAQ berhasil ditambahkan.');
    }

    /**
     * Perbarui FAQ.
     */
    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $validated = $request->validate([
            'pertanyaan' => ['required', 'string', 'max:550'],
            'jawaban'    => ['required', 'string'],
            'kategori'   => ['required', 'string', 'in:umum,pmb,akademik'],
            'urutan'     => ['nullable', 'integer'],
            'is_aktif'   => ['boolean'],
        ]);

        $validated['is_aktif'] = $request->boolean('is_aktif');

        $faq->update($validated);

        return back()->with('sukses', 'Pertanyaan FAQ berhasil diperbarui.');
    }

    /**
     * Hapus FAQ.
     */
    public function hapus(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return back()->with('sukses', 'Pertanyaan FAQ berhasil dihapus.');
    }
}
