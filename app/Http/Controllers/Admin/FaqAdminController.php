<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Services\LayananUrutan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class FaqAdminController extends Controller
{
    public function index(Request $request): View
    {
        try {
            LayananUrutan::pastikanUnikDanRapat(Faq::class);
            $cari = $request->input('cari');

            $query = Faq::orderBy('urutan')->orderBy('id');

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
            'jawaban' => ['required', 'string'],
            'urutan' => ['nullable', 'integer', 'min:1'],
        ]);

        $urutanDiminta = $request->filled('urutan') ? (int) $request->input('urutan') : null;

        DB::transaction(function () use ($request, $urutanDiminta): void {
            $urutanFinal = LayananUrutan::siapkanUrutanSimpan(Faq::class, $urutanDiminta);

            Faq::create([
                'pertanyaan' => $request->pertanyaan,
                'jawaban' => $request->jawaban,
                'kategori' => 'umum',
                'is_aktif' => true,
                'urutan' => $urutanFinal,
            ]);
        });

        return back()->with('sukses', 'Pertanyaan FAQ berhasil ditambahkan.');
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $request->validate([
            'pertanyaan' => ['required', 'string'],
            'jawaban' => ['required', 'string'],
            'urutan' => ['nullable', 'integer', 'min:1'],
        ]);

        $urutanDiminta = $request->filled('urutan') ? (int) $request->input('urutan') : (int) $faq->urutan;

        DB::transaction(function () use ($request, $faq, $urutanDiminta): void {
            $urutanFinal = LayananUrutan::siapkanUrutanSimpan(Faq::class, $urutanDiminta, [], $faq->id);

            $faq->update([
                'pertanyaan' => $request->pertanyaan,
                'jawaban' => $request->jawaban,
                'urutan' => $urutanFinal,
            ]);
        });

        return back()->with('sukses', 'FAQ berhasil diperbarui.');
    }

    public function hapus(Faq $faq): RedirectResponse
    {
        DB::transaction(function () use ($faq): void {
            $faq->delete();
            LayananUrutan::rapikanUrutan(Faq::class);
        });

        return back()->with('sukses', 'FAQ berhasil dihapus.');
    }
}
