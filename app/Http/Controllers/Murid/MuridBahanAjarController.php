<?php

declare(strict_types=1);

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Models\BahanAjar;
use App\Models\MataPelajaran;
use App\Models\Murid;
use App\Services\Akademik\LayananBahanAjarMurid;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller Bank Bahan & Modul Ajar Kurikulum Merdeka untuk Murid.
 * Memfasilitasi akses materi belajar, modul ajar digital, dan unduhan berkas pembelajaran yang aman.
 */
class MuridBahanAjarController extends Controller
{
    public function __construct(
        private readonly LayananBahanAjarMurid $layananBahanAjar
    ) {}

    /**
     * Tampilkan Direktori Bahan & Modul Ajar Murid (SSOT identik dengan Dashboard Murid).
     */
    public function index(Request $request): View
    {
        $murid = Murid::where('pengguna_id', Auth::id())->first();
        $rombelAktif = $murid ? $murid->rombelAktif() : null;

        $mapelIds = $this->layananBahanAjar->ambilMapelIdsRelevan($murid, $rombelAktif);

        // Daftar Mata Pelajaran untuk opsi filter
        $daftarMapel = $mapelIds->isNotEmpty()
            ? MataPelajaran::whereIn('id', $mapelIds)->orderBy('nama_mapel')->get()
            : collect();

        $kueri = $this->layananBahanAjar->queryUntukMurid($murid, $rombelAktif);

        // Filter Mapel Spesifik (hanya izinkan mapel di lingkup murid)
        if ($request->filled('mapel_id')) {
            $mapelDipilih = (int) $request->mapel_id;
            if ($mapelIds->isEmpty() || $mapelIds->contains($mapelDipilih)) {
                $kueri->where('mata_pelajaran_id', $mapelDipilih);
            }
        }

        // Filter Jenis Bahan Ajar
        if ($request->filled('jenis')) {
            $kueri->where('jenis', (string) $request->jenis);
        }

        // Pencarian Teks
        if ($request->filled('q')) {
            $cari = trim((string) $request->q);
            $kueri->where(function ($q) use ($cari) {
                $q->where('judul', 'like', "%{$cari}%")
                    ->orWhere('pengarang', 'like', "%{$cari}%")
                    ->orWhere('penerbit', 'like', "%{$cari}%")
                    ->orWhere('isi_teks_dokumen', 'like', "%{$cari}%");
            });
        }

        $daftarBahanAjar = $kueri->latest('id')->paginate(12)->withQueryString();

        return view('murid.bahan_ajar.index', [
            'murid' => $murid,
            'rombelAktif' => $rombelAktif,
            'daftarMapel' => $daftarMapel,
            'daftarBahanAjar' => $daftarBahanAjar,
        ]);
    }

    /**
     * Unduh Berkas Bahan Ajar secara terotorisasi dan aman (anti IDOR & anti open redirect).
     */
    public function unduh(BahanAjar $bahanAjar): Response|BinaryFileResponse|RedirectResponse
    {
        $murid = Murid::where('pengguna_id', Auth::id())->first();

        if (! $this->layananBahanAjar->bolehDiaksesMurid($bahanAjar, $murid)) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengunduh bahan ajar di luar program atau rombel Anda.');
        }

        $sumber = $this->layananBahanAjar->resolusiSumberUnduh($bahanAjar);

        if ($sumber['tipe'] === 'disk') {
            $ekstensi = pathinfo($sumber['path'], PATHINFO_EXTENSION);
            $namaUnduh = preg_replace('/[^a-zA-Z0-9_-]/', '_', (string) $bahanAjar->judul).'.'.($ekstensi ?: 'pdf');

            return Storage::disk($sumber['disk'])->download($sumber['path'], $namaUnduh);
        }

        if ($sumber['tipe'] === 'url') {
            return redirect()->away($sumber['url']);
        }

        return back()->with('error', 'Berkas bahan ajar ini belum tersedia atau tidak ditemukan di server.');
    }
}
