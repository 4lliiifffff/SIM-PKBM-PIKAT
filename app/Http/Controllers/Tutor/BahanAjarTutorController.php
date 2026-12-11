<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tutor;

use App\Http\Controllers\Controller;
use App\Models\BahanAjar;
use App\Models\LogAudit;
use App\Models\MataPelajaran;
use App\Models\Murid;
use App\Models\Pengguna;
use App\Notifications\NotifikasiSistem;
use App\Services\Akademik\LayananBahanAjarMurid;
use App\Services\Kearsipan\LayananEkstraksiDokumenTerpadu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class BahanAjarTutorController extends Controller
{
    public const DAFTAR_JENIS = [
        'modul' => 'Modul Kurikulum Merdeka',
        'buku' => 'Buku Teks Murid',
        'lks' => 'Lembar Kerja Murid (LKS)',
        'digital' => 'Bahan Ajar Digital',
        'lainnya' => 'Perangkat Ajar Lainnya',
    ];

    /**
     * Menampilkan Bank Bahan & Modul Ajar Kurikulum Merdeka.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        $mapelDiampuIds = DB::table('rombel_mata_pelajaran')
            ->where('tutor_id', $user->id)
            ->pluck('mata_pelajaran_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $daftarMapel = MataPelajaran::orderBy('nama_mapel')->get();

        $kueri = BahanAjar::with('mataPelajaran');

        if ($request->filled('mapel_id')) {
            $kueri->where('mata_pelajaran_id', $request->input('mapel_id'));
        }

        if ($request->filled('jenis')) {
            $kueri->where('jenis', $request->input('jenis'));
        }

        if ($request->filled('q')) {
            $cari = trim((string) $request->input('q'));
            $kueri->where(function ($q) use ($cari) {
                $q->where('judul', 'like', "%{$cari}%")
                    ->orWhere('pengarang', 'like', "%{$cari}%")
                    ->orWhere('isi_teks_dokumen', 'like', "%{$cari}%");
            });
        }

        $daftarBahanAjar = $kueri->latest('id')->paginate(12)->withQueryString();
        $daftarJenis = self::DAFTAR_JENIS;

        return view('tutor.bahan_ajar.index', compact(
            'daftarBahanAjar',
            'daftarMapel',
            'mapelDiampuIds',
            'daftarJenis'
        ));
    }

    /**
     * Menyimpan Modul / Bahan Ajar Baru oleh Tutor.
     */
    public function simpan(Request $request, LayananEkstraksiDokumenTerpadu $ekstraktor): RedirectResponse
    {
        $validated = $request->validate([
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'judul' => 'required|string|max:255',
            'jenis' => 'required|in:'.implode(',', array_keys(self::DAFTAR_JENIS)),
            'pengarang' => 'nullable|string|max:255',
            'penerbit' => 'nullable|string|max:255',
            'tahun_terbit' => 'nullable|integer|min:2000|max:'.((int) date('Y') + 1),
            'berkas' => 'required|file|mimes:pdf,doc,docx|max:20480',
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

            if (strtolower($file->getClientOriginalExtension()) === 'pdf') {
                $isiTeks = $ekstraktor->ekstrakTeksDariBerkas($path);
            }
        }

        $bahanAjar = BahanAjar::create([
            'mata_pelajaran_id' => $validated['mata_pelajaran_id'],
            'judul' => trim($validated['judul']),
            'jenis' => $validated['jenis'],
            'pengarang' => ! empty($validated['pengarang']) ? trim($validated['pengarang']) : Auth::user()->nama,
            'penerbit' => ! empty($validated['penerbit']) ? trim($validated['penerbit']) : 'PKBM Pintar Berbakat',
            'tahun_terbit' => $validated['tahun_terbit'] ?? (int) date('Y'),
            'dokumen_url' => $dokumenUrl,
            'isi_teks_dokumen' => $isiTeks,
        ]);

        LogAudit::catat(
            tindakan: 'unggah_bahan_ajar_tutor',
            modul: 'bahan_ajar',
            targetId: $bahanAjar->id,
            baru: [
                'judul' => $bahanAjar->judul,
                'mata_pelajaran_id' => $bahanAjar->mata_pelajaran_id,
                'jenis' => $bahanAjar->jenis,
                'dokumen_url' => $bahanAjar->dokumen_url,
            ]
        );

        // Kirim notifikasi ke seluruh akun murid aktif pada rombel yang mengambil mata pelajaran ini
        try {
            $mapel = MataPelajaran::find($validated['mata_pelajaran_id']);
            $rombelIds = DB::table('rombel_mata_pelajaran')
                ->where('mata_pelajaran_id', $validated['mata_pelajaran_id'])
                ->pluck('rombel_id')
                ->unique();

            if ($rombelIds->isNotEmpty()) {
                $penggunaIds = Murid::query()
                    ->where('status_murid', 'aktif')
                    ->whereNotNull('pengguna_id')
                    ->whereHas('rapor', fn ($q) => $q->whereIn('rombel_id', $rombelIds))
                    ->pluck('pengguna_id')
                    ->unique();

                if ($penggunaIds->isNotEmpty()) {
                    $daftarMuridUser = Pengguna::whereIn('id', $penggunaIds)
                        ->where('status', 'aktif')
                        ->get();
                    $namaMapel = $mapel?->nama_mapel ?? 'Mata Pelajaran';
                    $namaTutor = Auth::user()->nama ?? 'Tutor';
                    foreach ($daftarMuridUser as $akunMurid) {
                        $akunMurid->notify(new NotifikasiSistem(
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
            ->with('sukses', 'Bahan ajar "'.$bahanAjar->judul.'" berhasil diunggah.');
    }

    /**
     * Memperbarui metadata atau berkas modul ajar yang diampu/disusun oleh Tutor.
     */
    public function perbarui(Request $request, BahanAjar $bahanAjar, LayananEkstraksiDokumenTerpadu $ekstraktor): RedirectResponse
    {
        $user = Auth::user();
        if (! $this->bolehKelolaBahanAjar($user, $bahanAjar)) {
            abort(403, 'Anda hanya dapat memperbarui bahan ajar pada mata pelajaran yang Anda ampu atau modul yang Anda susun.');
        }

        $validated = $request->validate([
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
            'judul' => 'required|string|max:255',
            'jenis' => 'required|in:'.implode(',', array_keys(self::DAFTAR_JENIS)),
            'pengarang' => 'nullable|string|max:255',
            'penerbit' => 'nullable|string|max:255',
            'tahun_terbit' => 'nullable|integer|min:2000|max:'.((int) date('Y') + 1),
            'berkas' => 'nullable|file|mimes:pdf,doc,docx|max:20480',
        ], [
            'berkas.mimes' => 'Format berkas modul harus berupa dokumen PDF, DOC, atau DOCX.',
            'berkas.max' => 'Ukuran berkas modul maksimal 20 MB.',
        ]);

        $lama = [
            'mata_pelajaran_id' => $bahanAjar->mata_pelajaran_id,
            'judul' => $bahanAjar->judul,
            'jenis' => $bahanAjar->jenis,
            'pengarang' => $bahanAjar->pengarang,
            'penerbit' => $bahanAjar->penerbit,
            'tahun_terbit' => $bahanAjar->tahun_terbit,
            'dokumen_url' => $bahanAjar->dokumen_url,
        ];

        $dataUpdate = [
            'mata_pelajaran_id' => $validated['mata_pelajaran_id'],
            'judul' => trim($validated['judul']),
            'jenis' => $validated['jenis'],
            'pengarang' => ! empty($validated['pengarang']) ? trim($validated['pengarang']) : $bahanAjar->pengarang,
            'penerbit' => ! empty($validated['penerbit']) ? trim($validated['penerbit']) : ($bahanAjar->penerbit ?? 'PKBM Pintar Berbakat'),
            'tahun_terbit' => $validated['tahun_terbit'] ?? $bahanAjar->tahun_terbit,
        ];

        if ($request->hasFile('berkas')) {
            $this->hapusBerkasLokalJikaAda($bahanAjar->dokumen_url);

            $file = $request->file('berkas');
            $namaFile = time().'_'.preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $path = $file->storeAs('modul_ajar', $namaFile, 'public');
            $dataUpdate['dokumen_url'] = Storage::url($path);

            if (strtolower($file->getClientOriginalExtension()) === 'pdf') {
                $dataUpdate['isi_teks_dokumen'] = $ekstraktor->ekstrakTeksDariBerkas($path);
            }
        }

        $bahanAjar->update($dataUpdate);

        LogAudit::catat(
            tindakan: 'ubah_bahan_ajar_tutor',
            modul: 'bahan_ajar',
            targetId: $bahanAjar->id,
            lama: $lama,
            baru: $dataUpdate
        );

        return redirect()->route('tutor.bahan_ajar.index')
            ->with('sukses', 'Bahan ajar "'.$bahanAjar->judul.'" berhasil diperbarui.');
    }

    /**
     * Menghapus bahan ajar beserta berkas lokalnya bagi Tutor berwenang.
     */
    public function hapus(BahanAjar $bahanAjar): RedirectResponse
    {
        $user = Auth::user();
        if (! $this->bolehKelolaBahanAjar($user, $bahanAjar)) {
            abort(403, 'Anda hanya dapat menghapus bahan ajar pada mata pelajaran yang Anda ampu atau modul yang Anda susun.');
        }

        $lama = [
            'id' => $bahanAjar->id,
            'judul' => $bahanAjar->judul,
            'mata_pelajaran_id' => $bahanAjar->mata_pelajaran_id,
            'jenis' => $bahanAjar->jenis,
            'dokumen_url' => $bahanAjar->dokumen_url,
        ];
        $judul = $bahanAjar->judul;

        $this->hapusBerkasLokalJikaAda($bahanAjar->dokumen_url);
        $bahanAjar->delete();

        LogAudit::catat(
            tindakan: 'hapus_bahan_ajar_tutor',
            modul: 'bahan_ajar',
            targetId: $lama['id'],
            lama: $lama
        );

        return redirect()->route('tutor.bahan_ajar.index')
            ->with('sukses', 'Bahan ajar "'.$judul.'" berhasil dihapus.');
    }

    /**
     * Mengunduh atau membuka bahan ajar secara aman melalui resolusi SSOT.
     */
    public function unduh(BahanAjar $bahanAjar, LayananBahanAjarMurid $layananBahanAjar): Response|RedirectResponse
    {
        $sumber = $layananBahanAjar->resolusiSumberUnduh($bahanAjar);

        if ($sumber['tipe'] === 'disk') {
            $ekstensi = pathinfo($sumber['path'], PATHINFO_EXTENSION) ?: 'pdf';
            $namaAman = preg_replace('/[^a-zA-Z0-9._-]/', '_', (string) $bahanAjar->judul).'.'.$ekstensi;

            return Storage::disk($sumber['disk'])->download($sumber['path'], $namaAman);
        }

        if ($sumber['tipe'] === 'url') {
            return redirect()->away($sumber['url']);
        }

        return back()->with('error', 'Berkas fisik modul ajar tidak ditemukan di penyimpanan server.');
    }

    /**
     * Cek apakah tutor berwenang mengubah atau menghapus bahan ajar.
     */
    protected function bolehKelolaBahanAjar(Pengguna $tutor, BahanAjar $bahanAjar): bool
    {
        if (! empty($bahanAjar->pengarang) && mb_strtolower(trim($bahanAjar->pengarang)) === mb_strtolower(trim((string) $tutor->nama))) {
            return true;
        }

        if ($bahanAjar->mata_pelajaran_id === null) {
            return false;
        }

        return DB::table('rombel_mata_pelajaran')
            ->where('tutor_id', $tutor->id)
            ->where('mata_pelajaran_id', $bahanAjar->mata_pelajaran_id)
            ->exists();
    }

    /**
     * Hapus berkas lokal dari storage public jika tersimpan secara lokal.
     */
    protected function hapusBerkasLokalJikaAda(?string $dokumenUrl): void
    {
        $raw = trim((string) $dokumenUrl);
        if ($raw === '') {
            return;
        }

        if (preg_match('/^https?:\/\//i', $raw)) {
            $hostUrl = parse_url($raw, PHP_URL_HOST);
            $hostApp = parse_url((string) config('app.url'), PHP_URL_HOST);
            $pathUrl = (string) parse_url($raw, PHP_URL_PATH);

            if (! $hostUrl || ! $hostApp || strtolower($hostUrl) !== strtolower($hostApp) || ! str_contains($pathUrl, '/storage/')) {
                return;
            }

            $relativePath = ltrim((string) preg_replace('#^.*/storage/#', '', $pathUrl), '/');
        } else {
            $relativePath = ltrim(str_replace(['/storage/', 'storage/'], '', $raw), '/');
        }

        if ($relativePath !== '' && ! str_contains($relativePath, '..') && Storage::disk('public')->exists($relativePath)) {
            Storage::disk('public')->delete($relativePath);
        }
    }
}
