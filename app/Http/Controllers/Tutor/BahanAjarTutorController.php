<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\BahanAjar;
use App\Models\MataPelajaran;
use App\Services\Kearsipan\LayananEkstraksiDokumenTerpadu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BahanAjarTutorController extends Controller
{
    /**
     * Menampilkan Bank Bahan & Modul Ajar Kurikulum Merdeka.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        // Ambil daftar mapel yang diampu tutor
        $mapelDiampuIds = DB::table('rombel_mata_pelajaran')
            ->where('tutor_id', $user->id)
            ->pluck('mata_pelajaran_id')
            ->unique();

        $daftarMapel = MataPelajaran::orderBy('nama_mapel')->get();

        $kueri = BahanAjar::with('mataPelajaran');

        // Filter berdasarkan mapel
        if ($request->filled('mapel_id')) {
            $kueri->where('mata_pelajaran_id', $request->mapel_id);
        }

        // Filter jenis modul
        if ($request->filled('jenis')) {
            $kueri->where('jenis', $request->jenis);
        }

        // Pencarian kueri teks
        if ($request->filled('q')) {
            $cari = trim((string) $request->q);
            $kueri->where(function ($q) use ($cari) {
                $q->where('judul', 'like', "%{$cari}%")
                    ->orWhere('pengarang', 'like', "%{$cari}%")
                    ->orWhere('isi_teks_dokumen', 'like', "%{$cari}%");
            });
        }

        $daftarBahanAjar = $kueri->latest('id')->paginate(12)->withQueryString();

        return view('tutor.bahan_ajar.index', compact('daftarBahanAjar', 'daftarMapel', 'mapelDiampuIds'));
    }

    /**
     * Menyimpan Modul / Bahan Ajar Baru oleh Tutor.
     */
    public function simpan(Request $request, LayananEkstraksiDokumenTerpadu $ekstraktor): RedirectResponse
    {
        $validated = $request->validate([
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'judul' => 'required|string|max:255',
            'jenis' => 'required|string|max:50',
            'pengarang' => 'nullable|string|max:255',
            'penerbit' => 'nullable|string|max:255',
            'tahun_terbit' => 'nullable|integer|min:2000|max:'.(date('Y') + 1),
            'berkas' => 'required|file|mimes:pdf,doc,docx|max:20480', // Maks 20 MB
        ], [
            'berkas.required' => 'Berkas modul ajar wajib diunggah.',
            'berkas.mimes' => 'Format berkas modul harus berupa dokumen PDF, DOC, atau DOCX.',
            'berkas.max' => 'Ukuran berkas modul maksimal 20 MB.',
        ]);

        $dokumenUrl = null;
        $isiTeks = null;

        if ($request->hasFile('berkas')) {
            $file = $request->file('berkas');
            $namaFile = time().'_'.preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $path = $file->storeAs('modul_ajar', $namaFile, 'public');
            $dokumenUrl = Storage::url($path);

            // Ekstraksi teks otomatis jika PDF
            if (strtolower($file->getClientOriginalExtension()) === 'pdf') {
                $isiTeks = $ekstraktor->ekstrakTeksDariBerkas($path);
            }
        }

        $bahanAjar = BahanAjar::create([
            'mata_pelajaran_id' => $validated['mata_pelajaran_id'],
            'judul' => $validated['judul'],
            'jenis' => $validated['jenis'],
            'pengarang' => $validated['pengarang'] ?? Auth::user()->nama,
            'penerbit' => $validated['penerbit'] ?? 'PKBM Pintar Berbakat',
            'tahun_terbit' => $validated['tahun_terbit'] ?? (int) date('Y'),
            'dokumen_url' => $dokumenUrl,
            'isi_teks_dokumen' => $isiTeks,
        ]);

        // Kirim notifikasi ke seluruh akun murid aktif pada rombel yang mengambil mata pelajaran ini
        try {
            $mapel = MataPelajaran::find($validated['mata_pelajaran_id']);
            $rombelIds = DB::table('rombel_mata_pelajaran')
                ->where('mata_pelajaran_id', $validated['mata_pelajaran_id'])
                ->pluck('rombel_id')
                ->unique();

            if ($rombelIds->isNotEmpty()) {
                $penggunaIds = \App\Models\Murid::query()
                    ->where('status_murid', 'aktif')
                    ->whereNotNull('pengguna_id')
                    ->whereHas('rapor', fn ($q) => $q->whereIn('rombel_id', $rombelIds))
                    ->pluck('pengguna_id')
                    ->unique();

                if ($penggunaIds->isNotEmpty()) {
                    $daftarMuridUser = \App\Models\Pengguna::whereIn('id', $penggunaIds)
                        ->where('status', 'aktif')
                        ->get();
                    $namaMapel = $mapel?->nama_mapel ?? 'Mata Pelajaran';
                    $namaTutor = Auth::user()->nama ?? 'Tutor';
                    foreach ($daftarMuridUser as $akunMurid) {
                        $akunMurid->notify(new \App\Notifications\NotifikasiSistem(
                            judul: 'Modul Belajar Baru: '.$namaMapel,
                            pesan: "{$namaTutor} mengunggah bahan ajar \"{$bahanAjar->judul}\". Silakan unduh melalui menu Bahan & Modul Ajar.",
                            tautan: route('murid.bahan_ajar.index', ['mapel_id' => $bahanAjar->mata_pelajaran_id]),
                            kategori: 'akademik'
                        ));
                    }
                }
            }
        } catch (\Throwable) {
        }

        return redirect()->route('tutor.bahan_ajar.index')
            ->with('sukses', 'Bahan ajar "'.$validated['judul'].'" berhasil diunggah.');
    }
}
