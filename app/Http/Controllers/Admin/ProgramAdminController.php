<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgramPendidikan;
use App\Services\LayananUrutan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProgramAdminController extends Controller
{
    public function index(Request $request): View
    {
        try {
            LayananUrutan::pastikanUnikDanRapat(ProgramPendidikan::class);
            $cari = $request->input('cari');

            $query = ProgramPendidikan::with([
                'kurikulumProgram' => fn ($q) => $q->orderByDesc('is_aktif'),
                'rombel',
            ])->orderBy('urutan')->orderBy('id');

            if ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('judul', 'like', "%{$cari}%")
                        ->orWhere('deskripsi_singkat', 'like', "%{$cari}%");
                });
            }

            $program = $query->get();
            $semuaRombel = \App\Models\Rombel::all();

            foreach ($program as $p) {
                $rombelTerkait = $semuaRombel->filter(function ($r) use ($p) {
                    return $r->program === $p->judul
                        || $r->program === $p->nama_singkat
                        || str_starts_with($p->judul, (string) $r->program);
                });
                $p->setRelation('rombel', $rombelTerkait);
            }
        } catch (\Throwable $e) {
            $program = collect();
            $cari = null;
        }

        $totalProgram = $program->count();
        $totalKurikulum = $program->filter(fn ($p) => $p->kurikulumProgram->isNotEmpty())->count();
        $totalSkl = $program->filter(fn ($p) => ! empty($p->skl) && ! empty($p->capaian_pembelajaran))->count();

        return view('admin.cms.program.index', compact('program', 'cari', 'totalProgram', 'totalKurikulum', 'totalSkl'));
    }

    public function simpan(Request $request): RedirectResponse
    {
        $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi_singkat' => ['required', 'string'],
            'urutan' => ['nullable', 'integer', 'min:1'],
        ]);

        $urutanDiminta = $request->filled('urutan') ? (int) $request->input('urutan') : null;

        DB::transaction(function () use ($request, $urutanDiminta): void {
            $urutanFinal = LayananUrutan::siapkanUrutanSimpan(ProgramPendidikan::class, $urutanDiminta);

            ProgramPendidikan::create([
                'kode_program' => Str::slug($request->judul, '_'),
                'judul' => $request->judul,
                'slug' => Str::slug($request->judul),
                'deskripsi_singkat' => $request->deskripsi_singkat,
                'deskripsi_lengkap' => $request->deskripsi_singkat,
                'urutan' => $urutanFinal,
                'is_aktif' => true,
            ]);
        });

        return back()->with('sukses', 'Program pendidikan berhasil ditambahkan.');
    }

    public function update(Request $request, ProgramPendidikan $program): RedirectResponse
    {
        $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi_singkat' => ['required', 'string'],
            'urutan' => ['nullable', 'integer', 'min:1'],
        ]);

        $urutanDiminta = $request->filled('urutan') ? (int) $request->input('urutan') : (int) $program->urutan;

        DB::transaction(function () use ($request, $program, $urutanDiminta): void {
            $urutanFinal = LayananUrutan::siapkanUrutanSimpan(ProgramPendidikan::class, $urutanDiminta, [], $program->id);

            $program->update([
                'judul' => $request->judul,
                'deskripsi_singkat' => $request->deskripsi_singkat,
                'urutan' => $urutanFinal,
            ]);
        });

        return back()->with('sukses', 'Program pendidikan berhasil diperbarui.');
    }

    public function hapus(ProgramPendidikan $program): RedirectResponse
    {
        DB::transaction(function () use ($program): void {
            $program->delete();
            LayananUrutan::rapikanUrutan(ProgramPendidikan::class);
        });

        return back()->with('sukses', 'Program pendidikan berhasil dihapus.');
    }
}
