<?php

declare(strict_types=1);

namespace App\Http\Controllers\Murid;

use App\Http\Controllers\Controller;
use App\Models\BahanAjar;
use App\Models\MataPelajaran;
use App\Models\PesertaDidik;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller Bank Bahan & Modul Ajar Kurikulum Merdeka untuk Murid.
 * Memfasilitasi akses materi belajar, modul ajar digital, dan unduhan berkas pembelajaran.
 */
class MuridBahanAjarController extends Controller
{
    /**
     * Tampilkan Direktori Bahan & Modul Ajar Siswa.
     */
    public function index(Request $request): View
    {
        $murid = PesertaDidik::where('pengguna_id', Auth::id())->first();
        $rombelAktif = $murid ? $murid->rombelAktif() : null;

        // Ambil daftar mata pelajaran yang relevan dengan rombel atau program siswa
        $mapelIds = collect();
        if ($rombelAktif) {
            $mapelIds = DB::table('rombel_mata_pelajaran')
                ->where('rombel_id', $rombelAktif->id)
                ->pluck('mata_pelajaran_id');
        }

        if ($mapelIds->isEmpty() && $murid && $murid->program_pendidikan) {
            $mapelIds = MataPelajaran::where('program', 'like', '%' . $murid->program_pendidikan . '%')
                ->pluck('id');
        }

        // Daftar Mata Pelajaran untuk opsi filter
        $daftarMapel = MataPelajaran::when($mapelIds->isNotEmpty(), function ($q) use ($mapelIds) {
            $q->whereIn('id', $mapelIds);
        })->orderBy('nama_mapel')->get();

        // Kueri Bahan Ajar
        $kueri = BahanAjar::with('mataPelajaran');

        // Batasi hanya bahan ajar yang relevan jika ada batasan mapel
        if ($mapelIds->isNotEmpty()) {
            $kueri->where(function ($q) use ($mapelIds) {
                $q->whereIn('mata_pelajaran_id', $mapelIds)
                  ->orWhereNull('mata_pelajaran_id');
            });
        }

        // Filter Mapel Spesifik
        if ($request->filled('mapel_id')) {
            $kueri->where('mata_pelajaran_id', (int) $request->mapel_id);
        }

        // Filter Jenis Bahan Ajar
        if ($request->filled('jenis')) {
            $kueri->where('jenis', $request->jenis);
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
            'murid'           => $murid,
            'siswa'           => $murid,
            'rombelAktif'     => $rombelAktif,
            'daftarMapel'     => $daftarMapel,
            'daftarBahanAjar' => $daftarBahanAjar,
        ]);
    }

    /**
     * Unduh Berkas Bahan Ajar.
     */
    public function unduh(BahanAjar $bahanAjar): Response|BinaryFileResponse
    {
        if (empty($bahanAjar->dokumen_url)) {
            return back()->with('error', 'Berkas bahan ajar ini belum diunggah atau tidak tersedia.');
        }

        // Jalur relatif di storage public
        $relativeUrl = ltrim(str_replace('/storage/', '', $bahanAjar->dokumen_url), '/');

        if (Storage::disk('public')->exists($relativeUrl)) {
            $ekstensi = pathinfo($relativeUrl, PATHINFO_EXTENSION);
            $namaUnduh = preg_replace('/[^a-zA-Z0-9_-]/', '_', $bahanAjar->judul) . '.' . ($ekstensi ?: 'pdf');

            return Storage::disk('public')->download($relativeUrl, $namaUnduh);
        }

        // Jika URL eksternal atau file langsung
        return redirect()->away($bahanAjar->dokumen_url);
    }
}
