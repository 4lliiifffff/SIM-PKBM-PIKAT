<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KartuPelajarDigital;
use App\Models\PesertaDidik;
use App\Services\LayananTokenQr;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class KartuPelajarAdminController extends Controller
{
    public function index(Request $request): View
    {
        try {
            $cari = $request->input('cari');

            $query = KartuPelajarDigital::with('pesertaDidik')->latest();

            if ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('nomor_kartu', 'like', "%{$cari}%")
                        ->orWhereHas('pesertaDidik', function ($sq) use ($cari) {
                            $sq->where('nama_lengkap', 'like', "%{$cari}%")
                                ->orWhere('nomor_register', 'like', "%{$cari}%");
                        });
                });
            }

            $kartu = $query->paginate(15)->withQueryString();
            $siswaTanpaKartu = PesertaDidik::doesntHave('kartuPelajar')->get();
        } catch (\Throwable $e) {
            $kartu = new LengthAwarePaginator([], 0, 15);
            $siswaTanpaKartu = collect();
            $cari = null;
        }

        return view('admin.kartu_pelajar.index', [
            'kartu' => $kartu,
            'siswaTanpaKartu' => $siswaTanpaKartu,
            'cari' => $cari,
        ]);
    }

    public function terbitkan(PesertaDidik $siswa, LayananTokenQr $service): RedirectResponse
    {
        $kartu = $service->terbitkanKartu($siswa);

        return back()->with('sukses', "Kartu Pelajar Digital berhasil diterbitkan untuk {$siswa->nama_lengkap} (Nomor: {$kartu->nomor_kartu}).");
    }

    /**
     * Tampilkan semua kartu pelajar dalam layout grid A4 untuk cetak massal.
     */
    public function cetakMassal(): View
    {
        $kartu = KartuPelajarDigital::with('pesertaDidik')
            ->whereHas('pesertaDidik')
            ->orderBy('nomor_kartu')
            ->get();

        return view('admin.kartu_pelajar.cetak_massal', compact('kartu'));
    }

    /**
     * Terbitkan kartu untuk semua siswa yang belum memiliki kartu sekaligus.
     */
    public function terbitkanMassal(LayananTokenQr $service): RedirectResponse
    {
        $siswaTanpaKartu = PesertaDidik::doesntHave('kartuPelajar')->get();
        $jumlah = 0;

        foreach ($siswaTanpaKartu as $siswa) {
            $service->terbitkanKartu($siswa);
            $jumlah++;
        }

        return back()->with('sukses', "Berhasil menerbitkan {$jumlah} Kartu Pelajar Digital sekaligus.");
    }
}
