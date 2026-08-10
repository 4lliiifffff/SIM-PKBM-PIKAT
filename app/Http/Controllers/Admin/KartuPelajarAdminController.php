<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KartuPelajarDigital;
use App\Models\PesertaDidik;
use App\Services\LayananTokenQr;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KartuPelajarAdminController extends Controller
{
    public function index(): View
    {
        try {
            $kartu = KartuPelajarDigital::with('pesertaDidik')->latest()->paginate(15);
            $siswaTanpaKartu = PesertaDidik::doesntHave('kartuPelajar')->get();
        } catch (\Throwable $e) {
            $kartu = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 15);
            $siswaTanpaKartu = collect();
        }

        return view('admin.kartu_pelajar.index', [
            'kartu' => $kartu,
            'siswaTanpaKartu' => $siswaTanpaKartu,
        ]);
    }

    public function terbitkan(PesertaDidik $siswa, LayananTokenQr $service): RedirectResponse
    {
        $kartu = $service->terbitkanKartu($siswa);

        return back()->with('sukses', "Kartu Pelajar Digital berhasil diterbitkan untuk {$siswa->nama_lengkap} (Nomor: {$kartu->nomor_kartu}).");
    }
}
