<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KartuPelajarDigital;
use App\Models\Murid;
use App\Services\LayananKartuPelajar;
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

            $query = KartuPelajarDigital::with('murid')->latest();

            if ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('nomor_kartu', 'like', "%{$cari}%")
                        ->orWhereHas('murid', function ($sq) use ($cari) {
                            $sq->where('nama_lengkap', 'like', "%{$cari}%")
                                ->orWhere('nomor_register', 'like', "%{$cari}%");
                        });
                });
            }

            $kartu = $query->paginate(15)->withQueryString();
            $muridTanpaKartu = Murid::doesntHave('kartuPelajar')->get();
        } catch (\Throwable $e) {
            $kartu = new LengthAwarePaginator([], 0, 15);
            $muridTanpaKartu = collect();
            $cari = null;
        }

        return view('admin.kartu_pelajar.index', [
            'kartu' => $kartu,
            'muridTanpaKartu' => $muridTanpaKartu,
            'siswaTanpaKartu' => $muridTanpaKartu,
            'cari' => $cari,
        ]);
    }

    public function terbitkan(Murid $murid, LayananKartuPelajar $service): RedirectResponse
    {
        $kartu = $service->terbitkanKartu($murid);

        try {
            $murid->pengguna?->notify(new \App\Notifications\NotifikasiSistem(
                judul: 'Kartu Pelajar Digital Tersedia',
                pesan: "Kartu Pelajar Digital resmi Anda (Nomor: {$kartu->nomor_kartu}) telah diterbitkan dan siap diunduh.",
                tautan: route('murid.kartu'),
                kategori: 'kesiswaan'
            ));

            $murid->wali?->notify(new \App\Notifications\NotifikasiSistem(
                judul: "Kartu Pelajar {$murid->nama_lengkap} Tersedia",
                pesan: "Kartu Pelajar Digital atas nama {$murid->nama_lengkap} (Nomor: {$kartu->nomor_kartu}) telah diterbitkan.",
                tautan: route('orangtua.kartu', ['anak_id' => $murid->id]),
                kategori: 'kesiswaan'
            ));
        } catch (\Throwable) {
        }

        return back()->with('sukses', "Kartu Pelajar Digital berhasil diterbitkan untuk {$murid->nama_lengkap} (Nomor: {$kartu->nomor_kartu}).");
    }

    /**
     * Tampilkan semua kartu pelajar dalam layout grid A4 untuk cetak massal.
     */
    public function cetakMassal(): View
    {
        $kartu = KartuPelajarDigital::with('murid')
            ->whereHas('murid')
            ->orderBy('nomor_kartu')
            ->get();

        return view('admin.kartu_pelajar.cetak_massal', compact('kartu'));
    }

    /**
     * Terbitkan kartu untuk semua murid yang belum memiliki kartu sekaligus.
     */
    public function terbitkanMassal(LayananKartuPelajar $service): RedirectResponse
    {
        $muridTanpaKartu = Murid::doesntHave('kartuPelajar')->get();
        $jumlah = 0;

        foreach ($muridTanpaKartu as $murid) {
            $service->terbitkanKartu($murid);
            $jumlah++;
        }

        return back()->with('sukses', "Berhasil menerbitkan {$jumlah} Kartu Pelajar Digital sekaligus.");
    }
}
