<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqAdminController extends Controller
{
    public function index(Request $request): View
    {
        try {
            $cari = $request->input('cari');

            $query = Faq::orderBy('urutan');

            if ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('pertanyaan', 'like', "%{$cari}%")
                      ->orWhere('jawaban', 'like', "%{$cari}%");
                });
            }

            $faq = $query->get();
        } catch (\Throwable $e) {
            $faq = collect();
            $cari = null;
        }

        return view('admin.cms.faq.index', compact('faq', 'cari'));
    }

    public function simpan(Request $request): RedirectResponse
    {
        $request->validate([
            'pertanyaan' => ['required', 'string'],
            'jawaban'    => ['required', 'string'],
        ]);

        Faq::create([
            'pertanyaan' => $request->pertanyaan,
            'jawaban'    => $request->jawaban,
            'kategori'   => 'umum',
            'is_aktif'   => true,
            'urutan'     => (Faq::max('urutan') ?? 0) + 1,
        ]);

        return back()->with('sukses', 'Pertanyaan FAQ berhasil ditambahkan.');
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $request->validate([
            'pertanyaan' => ['required', 'string'],
            'jawaban'    => ['required', 'string'],
        ]);

        $faq->update([
            'pertanyaan' => $request->pertanyaan,
            'jawaban'    => $request->jawaban,
        ]);

        return back()->with('sukses', 'FAQ berhasil diperbarui.');
    }

    public function hapus(Faq $faq): RedirectResponse
    {
        $faq->delete();
        return back()->with('sukses', 'FAQ berhasil dihapus.');
    }
}
