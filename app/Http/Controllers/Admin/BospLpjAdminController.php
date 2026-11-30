<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\Bosp\KompilasiBundelBospJob;
use App\Models\BospBundelTahunan;
use App\Models\BospKategori;
use App\Models\BospLampiranPdf;
use App\Models\LogAudit;
use App\Services\Kearsipan\LayananEkstraksiDokumenTerpadu;
use App\Services\LayananPemindaiDokumenBosp;
use App\Services\LayananPenggabungPdf;
use App\Services\LayananUrutan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use setasign\Fpdi\Fpdi;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

class BospLpjAdminController extends Controller
{
    /**
     * Normalisasi nomor urutan lampiran agar selalu unik dan sekuensial rapat (1, 2, 3, ... N).
     */
    protected function normalisasiUrutan(int $tahun, string $tahap = 'tahunan'): void
    {
        $items = BospLampiranPdf::where('tahun_anggaran', $tahun)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        $counter = 1;
        foreach ($items as $item) {
            if ($item->urutan !== $counter) {
                $item->update(['urutan' => $counter]);
            }
            $counter++;
        }
    }

    /**
     * Halaman Utama: Kearsipan Lampiran PDF & Penggabung Bundel LPJ Tahunan.
     */
    public function index(Request $request): View
    {
        $tahun = (int) ($request->query('tahun', date('Y')));
        $tahap = 'tahunan';

        // Normalisasi urutan terlebih dahulu agar data selalu terurut 1..N tanpa duplikasi nomor
        $this->normalisasiUrutan($tahun, $tahap);

        // Ambil daftar seluruh lampiran PDF untuk tahun terpilih
        $daftarLampiran = BospLampiranPdf::with('pengunggah')
            ->where('tahun_anggaran', $tahun)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        // Ambil kategori dinamis terdefinisi dari basis data
        $kategoriList = BospKategori::ambilDaftar();

        // Kumpulkan kategori dinamis (bawaan + kustom yang ada pada data lampiran)
        $semuaKategori = $kategoriList;
        foreach ($daftarLampiran as $lampiran) {
            $katKey = $lampiran->kategori_lampiran;
            if (! isset($semuaKategori[$katKey])) {
                $semuaKategori[$katKey] = [
                    'id' => null,
                    'label' => ucfirst(str_replace('_', ' ', $katKey)),
                    'deskripsi' => 'Kategori kustom tambahan oleh administrator lembaga.',
                    'wajib' => false,
                    'urutan' => $lampiran->urutan,
                    'icon' => 'folder',
                    'is_bawaan' => false,
                ];
            }
        }

        // Kelompokkan lampiran per kategori
        $lampiranPerKategori = $daftarLampiran->groupBy('kategori_lampiran');

        // Hitung Kepatuhan & Kelengkapan Kategori Wajib
        $totalWajib = collect($kategoriList)->where('wajib', true)->count();
        $terisiWajib = 0;
        foreach ($kategoriList as $katKey => $katVal) {
            if (! empty($katVal['wajib']) && isset($lampiranPerKategori[$katKey]) && $lampiranPerKategori[$katKey]->count() > 0) {
                $terisiWajib++;
            }
        }
        $persenKelengkapan = $totalWajib > 0 ? round(($terisiWajib / $totalWajib) * 100) : 0;

        // Ambil data bundel PDF yang sudah pernah digabungkan
        $bundelAktif = BospBundelTahunan::with('kompilator')
            ->where('tahun_anggaran', $tahun)
            ->latest('id')
            ->first();

        // Ringkasan Statistik Berkas
        $totalBerkas = $daftarLampiran->count();
        $totalHalaman = $daftarLampiran->sum('jumlah_halaman');
        $totalUkuranByte = $daftarLampiran->sum('ukuran_file_byte');

        return view('admin.bosp.index', compact(
            'tahun',
            'tahap',
            'daftarLampiran',
            'kategoriList',
            'semuaKategori',
            'lampiranPerKategori',
            'totalWajib',
            'terisiWajib',
            'persenKelengkapan',
            'bundelAktif',
            'totalBerkas',
            'totalHalaman',
            'totalUkuranByte'
        ));
    }

    /**
     * Simpan / Unggah Lampiran Berkas PDF Baru (Mendukung Kategori Baku & Kustom serta Urutan Dinamis).
     */
    public function simpanLampiran(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tahun_anggaran' => ['required', 'integer', 'min:2020', 'max:2100'],
            'tahap' => ['nullable', 'string'],
            'kategori_lampiran' => ['required', 'string', 'max:100'],
            'kategori_kustom' => ['nullable', 'string', 'max:100'],
            'judul_dokumen' => ['required', 'string', 'max:255'],
            'nomor_surat_berkas' => ['nullable', 'string', 'max:100'],
            'tanggal_berkas' => ['nullable', 'date'],
            'urutan' => ['nullable', 'integer', 'min:1', 'max:999'],
            'berkas_pdf' => ['required', 'file', 'mimes:pdf', 'max:25600'], // Maksimal 25MB per PDF
        ], [
            'berkas_pdf.required' => 'Berkas PDF wajib dipilih.',
            'berkas_pdf.mimes' => 'Format berkas harus berupa dokumen PDF (.pdf).',
            'berkas_pdf.max' => 'Ukuran berkas PDF tidak boleh melebihi 25MB.',
        ]);

        try {
            $file = $request->file('berkas_pdf');
            $tahun = (int) $validated['tahun_anggaran'];
            $tahap = 'tahunan';

            // Tangani kategori kustom jika dipilih
            $kategori = $validated['kategori_lampiran'];
            if ($kategori === 'kustom_baru' && ! empty($validated['kategori_kustom'])) {
                $kategori = strtolower(trim(preg_replace('/[^A-Za-z0-9_]/', '_', $validated['kategori_kustom'])));
            }

            // Simpan berkas ke storage/app/public/bosp/lampiran/{tahun}/
            $path = $file->store("bosp/lampiran/{$tahun}/{$kategori}", 'public');
            $ukuranByte = $file->getSize();

            // Hitung jumlah halaman PDF menggunakan FPDI
            $jumlahHalaman = 1;
            try {
                $fullPath = Storage::disk('public')->path($path);
                $pdf = new Fpdi;
                $jumlahHalaman = $pdf->setSourceFile($fullPath);
            } catch (\Throwable $e) {
                $jumlahHalaman = 1;
            }

            // Tentukan urutan berkas & geser berkas yang berurutan >= urutan baru
            if (! empty($validated['urutan'])) {
                $urutan = (int) $validated['urutan'];
                BospLampiranPdf::where('tahun_anggaran', $tahun)
                    ->where('urutan', '>=', $urutan)
                    ->increment('urutan');
            } else {
                $maxUrutan = BospLampiranPdf::where('tahun_anggaran', $tahun)
                    ->max('urutan');
                $urutan = ($maxUrutan ?? 0) + 1;
            }

            $kategoriDb = BospKategori::where('kode', $kategori)->first();
            $isWajib = $kategoriDb ? (bool) $kategoriDb->wajib : (BospLampiranPdf::KATEGORI_DAFTAR[$kategori]['wajib'] ?? false);

            $lampiran = BospLampiranPdf::create([
                'tahun_anggaran' => $tahun,
                'tahap' => 'tahunan',
                'kategori_lampiran' => $kategori,
                'judul_dokumen' => $validated['judul_dokumen'],
                'nomor_surat_berkas' => $validated['nomor_surat_berkas'] ?? null,
                'tanggal_berkas' => $validated['tanggal_berkas'] ?? null,
                'nama_rekanan' => $request->input('nama_rekanan'),
                'rincian_item' => $request->input('rincian_item'),
                'file_pdf_path' => $path,
                'ukuran_file_byte' => $ukuranByte,
                'jumlah_halaman' => $jumlahHalaman,
                'urutan' => $urutan,
                'is_wajib' => $isWajib,
                'diunggah_oleh' => auth()->id(),
            ]);

            // Ekstrak isi teks dokumen PDF untuk pencarian terpadu
            app(LayananEkstraksiDokumenTerpadu::class)->ekstrakDanSimpanKeModel($lampiran, $path, [
                'nomor_kuitansi' => $validated['nomor_surat_berkas'] ?? null,
                'nama_rekanan' => $request->input('nama_rekanan'),
                'rincian_item' => $request->input('rincian_item'),
                'catatan' => $validated['judul_dokumen'],
            ]);

            // Normalisasi agar urutan sekuensial rapat 1..N
            $this->normalisasiUrutan($tahun, $tahap);

            LogAudit::catat(
                'unggah_lampiran_bosp',
                "Mengunggah lampiran PDF LPJ '{$lampiran->judul_dokumen}' ({$lampiran->kategori_lampiran}) Tahun {$tahun} [Urutan #{$urutan}]"
            );

            return redirect()->route('admin.bosp.index', ['tahun' => $tahun])
                ->with('sukses', "Berkas PDF '{$lampiran->judul_dokumen}' berhasil diunggah pada urutan ke-{$lampiran->urutan}.");
        } catch (\Throwable $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal mengunggah berkas PDF: '.$e->getMessage());
        }
    }

    /**
     * Simpan Hasil Pemindaian Dokumen Kamera/Gambar & Konversi Otomatis Menjadi PDF Resmi BOSP.
     */
    public function simpanScan(Request $request, LayananPemindaiDokumenBosp $layananPemindai): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'tahun_anggaran' => ['required', 'integer', 'min:2020', 'max:2099'],
            'tahap' => ['nullable', 'string'],
            'kategori_lampiran' => ['required', 'string', 'max:100'],
            'kategori_kustom' => ['nullable', 'string', 'max:100'],
            'judul_dokumen' => ['required', 'string', 'max:255'],
            'nomor_surat_berkas' => ['nullable', 'string', 'max:100'],
            'tanggal_berkas' => ['nullable', 'date'],
            'urutan' => ['nullable', 'integer', 'min:1', 'max:999'],
            'daftar_gambar' => ['required', 'array', 'min:1'],
            'daftar_gambar.*' => ['required', 'string'],
        ], [
            'daftar_gambar.required' => 'Minimal 1 lembar foto dokumen hasil scan harus tersedia.',
            'judul_dokumen.required' => 'Judul atau keterangan dokumen scan wajib diisi.',
        ]);

        try {
            $tahun = (int) $validated['tahun_anggaran'];
            $tahap = 'tahunan';

            // Tangani kategori kustom jika dipilih
            $kategori = $validated['kategori_lampiran'];
            if ($kategori === 'kustom_baru' && ! empty($validated['kategori_kustom'])) {
                $kategori = strtolower(trim(preg_replace('/[^A-Za-z0-9_]/', '_', $validated['kategori_kustom'])));
            }

            // Konversi seluruh lembar gambar hasil scan ke 1 berkas PDF utuh
            $hasilPdf = $layananPemindai->konversiGambarKePdf(
                $validated['daftar_gambar'],
                $tahun,
                $kategori,
                $validated['judul_dokumen']
            );

            // Tentukan urutan berkas & geser berkas lainnya jika diperlukan
            if (! empty($validated['urutan'])) {
                $urutan = (int) $validated['urutan'];
                BospLampiranPdf::where('tahun_anggaran', $tahun)
                    ->where('urutan', '>=', $urutan)
                    ->increment('urutan');
            } else {
                $maxUrutan = BospLampiranPdf::where('tahun_anggaran', $tahun)
                    ->max('urutan');
                $urutan = ($maxUrutan ?? 0) + 1;
            }

            $kategoriDb = BospKategori::where('kode', $kategori)->first();
            $isWajib = $kategoriDb ? (bool) $kategoriDb->wajib : (BospLampiranPdf::KATEGORI_DAFTAR[$kategori]['wajib'] ?? false);

            $lampiran = BospLampiranPdf::create([
                'tahun_anggaran' => $tahun,
                'tahap' => 'tahunan',
                'kategori_lampiran' => $kategori,
                'judul_dokumen' => $validated['judul_dokumen'],
                'nomor_surat_berkas' => $validated['nomor_surat_berkas'] ?? null,
                'tanggal_berkas' => $validated['tanggal_berkas'] ?? null,
                'nama_rekanan' => $request->input('nama_rekanan'),
                'rincian_item' => $request->input('rincian_item'),
                'file_pdf_path' => $hasilPdf['file_path'],
                'ukuran_file_byte' => $hasilPdf['ukuran_byte'],
                'jumlah_halaman' => $hasilPdf['total_halaman'],
                'urutan' => $urutan,
                'is_wajib' => $isWajib,
                'diunggah_oleh' => auth()->id(),
            ]);

            // Ekstrak isi teks dokumen PDF hasil scan untuk pencarian terpadu
            app(LayananEkstraksiDokumenTerpadu::class)->ekstrakDanSimpanKeModel($lampiran, $hasilPdf['file_path'], [
                'nomor_kuitansi' => $validated['nomor_surat_berkas'] ?? null,
                'nama_rekanan' => $request->input('nama_rekanan'),
                'rincian_item' => $request->input('rincian_item'),
                'catatan' => $validated['judul_dokumen'],
            ]);

            // Normalisasi agar urutan sekuensial rapat 1..N
            $this->normalisasiUrutan($tahun, $tahap);

            LogAudit::catat(
                'scan_lampiran_bosp',
                "Memindai & mengonversi otomatis dokumen LPJ '{$lampiran->judul_dokumen}' ({$lampiran->jumlah_halaman} Hlm) Tahun {$tahun} [Urutan #{$urutan}]"
            );

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'sukses' => true,
                    'pesan' => "Dokumen '{$lampiran->judul_dokumen}' berhasil dipindai dan dikonversi menjadi PDF ({$lampiran->jumlah_halaman} Halaman).",
                    'data' => $lampiran,
                ]);
            }

            return redirect()->route('admin.bosp.index', ['tahun' => $tahun])
                ->with('sukses', "Dokumen '{$lampiran->judul_dokumen}' berhasil dipindai dan dikonversi menjadi PDF resmi ({$lampiran->jumlah_halaman} Halaman).");
        } catch (\Throwable $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'sukses' => false,
                    'pesan' => 'Gagal memproses pemindaian dokumen: '.$e->getMessage(),
                ], 500);
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memproses pemindaian dokumen: '.$e->getMessage());
        }
    }

    /**
     * Perbarui Metadata Lampiran PDF (Judul, Kategori, Tanggal, Nomor Surat, atau Ganti File).
     */
    public function updateLampiran(Request $request, BospLampiranPdf $lampiran): RedirectResponse
    {
        $validated = $request->validate([
            'judul_dokumen' => ['required', 'string', 'max:255'],
            'kategori_lampiran' => ['required', 'string', 'max:100'],
            'kategori_kustom' => ['nullable', 'string', 'max:100'],
            'nomor_surat_berkas' => ['nullable', 'string', 'max:100'],
            'tanggal_berkas' => ['nullable', 'date'],
            'urutan' => ['required', 'integer', 'min:1', 'max:999'],
            'berkas_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:25600'],
        ]);

        try {
            $kategori = $validated['kategori_lampiran'];
            if ($kategori === 'kustom_baru' && ! empty($validated['kategori_kustom'])) {
                $kategori = strtolower(trim(preg_replace('/[^A-Za-z0-9_]/', '_', $validated['kategori_kustom'])));
            }

            $targetUrutan = (int) $validated['urutan'];
            $urutanLama = $lampiran->urutan;
            $tahun = $lampiran->tahun_anggaran;
            $tahap = 'tahunan';

            // Jika urutan berubah, sesuaikan urutan berkas lainnya
            if ($targetUrutan !== $urutanLama) {
                if ($targetUrutan < $urutanLama) {
                    BospLampiranPdf::where('tahun_anggaran', $tahun)
                        ->where('id', '!=', $lampiran->id)
                        ->where('urutan', '>=', $targetUrutan)
                        ->where('urutan', '<', $urutanLama)
                        ->increment('urutan');
                } else {
                    BospLampiranPdf::where('tahun_anggaran', $tahun)
                        ->where('id', '!=', $lampiran->id)
                        ->where('urutan', '>', $urutanLama)
                        ->where('urutan', '<=', $targetUrutan)
                        ->decrement('urutan');
                }
            }

            $updateData = [
                'judul_dokumen' => $validated['judul_dokumen'],
                'kategori_lampiran' => $kategori,
                'nomor_surat_berkas' => $validated['nomor_surat_berkas'] ?? null,
                'tanggal_berkas' => $validated['tanggal_berkas'] ?? null,
                'urutan' => $targetUrutan,
            ];

            if ($request->hasFile('berkas_pdf')) {
                $file = $request->file('berkas_pdf');

                // Hapus file lama jika ada
                if ($lampiran->file_pdf_path && Storage::disk('public')->exists($lampiran->file_pdf_path)) {
                    Storage::disk('public')->delete($lampiran->file_pdf_path);
                }

                $path = $file->store("bosp/lampiran/{$tahun}/{$kategori}", 'public');
                $updateData['file_pdf_path'] = $path;
                $updateData['ukuran_file_byte'] = $file->getSize();

                try {
                    $fullPath = Storage::disk('public')->path($path);
                    $pdf = new Fpdi;
                    $updateData['jumlah_halaman'] = $pdf->setSourceFile($fullPath);
                } catch (\Throwable $e) {
                    $updateData['jumlah_halaman'] = 1;
                }
            }

            $lampiran->update($updateData);

            // Normalisasi agar nomor urut tetap rapat 1..N
            $this->normalisasiUrutan($tahun, $tahap);

            LogAudit::catat('update_lampiran_bosp', "Memperbarui metadata lampiran LPJ '{$lampiran->judul_dokumen}'");

            return redirect()->route('admin.bosp.index', ['tahun' => $tahun])
                ->with('sukses', "Data lampiran PDF '{$lampiran->judul_dokumen}' berhasil diperbarui.");
        } catch (\Throwable $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui lampiran: '.$e->getMessage());
        }
    }

    /**
     * Ubah Posisi / Urutan Lampiran PDF secara Dinamis (Naik / Turun).
     */
    public function ubahUrutan(Request $request, BospLampiranPdf $lampiran): RedirectResponse
    {
        $validated = $request->validate([
            'arah' => ['required', 'in:naik,turun'],
        ]);

        $arah = $validated['arah'];
        $tahun = $lampiran->tahun_anggaran;
        $tahap = 'tahunan';

        $items = BospLampiranPdf::where('tahun_anggaran', $tahun)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        $currentIndex = $items->search(fn ($item) => $item->id === $lampiran->id);

        if ($currentIndex !== false) {
            if ($arah === 'naik' && $currentIndex > 0) {
                $targetIndex = $currentIndex - 1;
                $temp = $items[$currentIndex];
                $items[$currentIndex] = $items[$targetIndex];
                $items[$targetIndex] = $temp;
            } elseif ($arah === 'turun' && $currentIndex < $items->count() - 1) {
                $targetIndex = $currentIndex + 1;
                $temp = $items[$currentIndex];
                $items[$currentIndex] = $items[$targetIndex];
                $items[$targetIndex] = $temp;
            }

            $urutanBaru = 1;
            foreach ($items as $item) {
                if ($item->urutan !== $urutanBaru) {
                    $item->update(['urutan' => $urutanBaru]);
                }
                $urutanBaru++;
            }
        }

        return redirect()->route('admin.bosp.index', ['tahun' => $tahun])
            ->with('sukses', "Urutan lampiran '{$lampiran->judul_dokumen}' berhasil dipindahkan.");
    }

    /**
     * Hapus Berkas Lampiran PDF.
     */
    public function hapusLampiran(BospLampiranPdf $lampiran): RedirectResponse
    {
        $tahun = $lampiran->tahun_anggaran;
        $tahap = 'tahunan';
        $judul = $lampiran->judul_dokumen;

        if ($lampiran->file_pdf_path && Storage::disk('public')->exists($lampiran->file_pdf_path)) {
            Storage::disk('public')->delete($lampiran->file_pdf_path);
        }

        $lampiran->delete();

        // Normalisasi nomor urutan agar tidak berlubang (1..N)
        $this->normalisasiUrutan($tahun, $tahap);

        LogAudit::catat('hapus_lampiran_bosp', "Menghapus lampiran PDF LPJ '{$judul}' Tahun {$tahun}");

        return redirect()->route('admin.bosp.index', ['tahun' => $tahun])
            ->with('sukses', "Lampiran PDF '{$judul}' berhasil dihapus.");
    }

    /**
     * Mesin Penggabung PDF Otomatis: Menggabungkan seluruh lampiran PDF dengan Halaman Cover Dinamis.
     */
    public function gabungkanPdf(Request $request, int $tahun, LayananPenggabungPdf $mergerService, ?string $tahap = 'tahunan'): RedirectResponse
    {
        $validated = $request->validate([
            'judul_cover' => ['nullable', 'string', 'max:255'],
            'subjudul_cover' => ['nullable', 'string', 'max:255'],
            'nama_lembaga' => ['nullable', 'string', 'max:255'],
            'subteks_lembaga' => ['nullable', 'string', 'max:255'],
            'nomor_sptjm' => ['nullable', 'string', 'max:150'],
            'nama_kepala' => ['nullable', 'string', 'max:150'],
            'nip_nik_kepala' => ['nullable', 'string', 'max:100'],
            'tempat_tanggal_pengesahan' => ['nullable', 'string', 'max:150'],
            'catatan_kaki_cover' => ['nullable', 'string', 'max:255'],
            'tampilkan_daftar_isi' => ['nullable'],
        ]);

        $tahap = 'tahunan';

        // 1. Pastikan urutan ternormalisasi sebelum kompilasi
        $this->normalisasiUrutan($tahun, $tahap);

        // 2. Ambil seluruh berkas lampiran PDF
        $daftarLampiran = BospLampiranPdf::where('tahun_anggaran', $tahun)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        if ($daftarLampiran->isEmpty()) {
            return redirect()->back()
                ->with('error', "Tidak ada berkas lampiran PDF yang diunggah untuk Tahun {$tahun}. Silakan unggah lampiran terlebih dahulu.");
        }

        try {
            $berkasPayload = $daftarLampiran->map(function ($item) {
                return [
                    'path' => $item->file_pdf_path,
                    'judul' => "{$item->label_kategori} - {$item->judul_dokumen}",
                    'kategori' => $item->kategori_lampiran,
                ];
            })->toArray();

            $metadata = [
                'tahun' => $tahun,
                'tahap' => 'tahunan',
                'judul_cover' => ! empty($validated['judul_cover']) ? $validated['judul_cover'] : 'BUNDEL LAPORAN PERTANGGUNGJAWABAN (LPJ)',
                'subjudul_cover' => ! empty($validated['subjudul_cover']) ? $validated['subjudul_cover'] : 'PENDIDIKAN NON-FORMAL KESETARAAN',
                'nama_lembaga' => ! empty($validated['nama_lembaga']) ? $validated['nama_lembaga'] : (string) setting('nama_lembaga', 'PKBM Pintar Berbakat'),
                'subteks_lembaga' => ! empty($validated['subteks_lembaga']) ? $validated['subteks_lembaga'] : 'Pendidikan Non-Formal Kesetaraan Paket A, Paket B, dan Paket C',
                'nomor_sptjm' => ! empty($validated['nomor_sptjm']) ? $validated['nomor_sptjm'] : ("SPTJM-LPJ/{$tahun}/TAHUNAN"),
                'nama_kepala' => ! empty($validated['nama_kepala']) ? $validated['nama_kepala'] : nama_kepala_sekolah(),
                'nip_nik_kepala' => $validated['nip_nik_kepala'] ?? null,
                'tempat_tanggal_pengesahan' => ! empty($validated['tempat_tanggal_pengesahan']) ? $validated['tempat_tanggal_pengesahan'] : (setting('site_city', 'Kota Bandung').', '.now()->translatedFormat('d F Y')),
                'catatan_kaki_cover' => ! empty($validated['catatan_kaki_cover']) ? $validated['catatan_kaki_cover'] : 'Disusun dan Disahkan untuk Keperluan Audit Dinas Pendidikan & Visitasi Tim Akreditasi BAN-PDM',
                'tampilkan_daftar_isi' => $request->has('tampilkan_daftar_isi') ? (bool) $request->input('tampilkan_daftar_isi') : true,
            ];

            // Eksekusi kompilasi via Background Queue Job (atau sinkron jika antrean sync)
            if (config('queue.default') === 'sync') {
                KompilasiBundelBospJob::dispatchSync($tahun, $berkasPayload, $metadata, auth()->id());
                $bundel = BospBundelTahunan::where('tahun_anggaran', $tahun)->first();
                $totalHal = $bundel ? $bundel->total_halaman : 0;
                $totalLamp = count($berkasPayload);

                return redirect()->route('admin.bosp.index', ['tahun' => $tahun])
                    ->with('sukses', "Berhasil menggabungkan {$totalLamp} lampiran PDF menjadi 1 File Bundel LPJ Resmi ({$totalHal} Halaman) dengan cover yang disesuaikan.");
            }

            KompilasiBundelBospJob::dispatch($tahun, $berkasPayload, $metadata, auth()->id());

            return redirect()->route('admin.bosp.index', ['tahun' => $tahun])
                ->with('sukses', "Kompilasi ".count($berkasPayload)." lampiran PDF LPJ Tahun {$tahun} telah dimasukkan ke dalam antrean latar belakang.");
        } catch (\Throwable $e) {
            return redirect()->back()
                ->with('error', 'Gagal menggabungkan berkas PDF: '.$e->getMessage());
        }
    }

    /**
     * Pratinjau Berkas Lampiran PDF Terproteksi Autentikasi.
     */
    public function pratinjauLampiran(BospLampiranPdf $lampiran): BinaryFileResponse|RedirectResponse
    {
        if (! $lampiran->file_pdf_path || ! Storage::disk('public')->exists($lampiran->file_pdf_path)) {
            return redirect()->back()->with('error', 'Berkas lampiran PDF tidak ditemukan di penyimpanan server.');
        }

        $fullPath = Storage::disk('public')->path($lampiran->file_pdf_path);
        $cleanJudul = preg_replace('/[^A-Za-z0-9_\-]/', '_', $lampiran->judul_dokumen);
        $namaBerkas = "{$lampiran->urutan}_{$cleanJudul}.pdf";

        return response()->file($fullPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$namaBerkas.'"',
        ]);
    }

    /**
     * Unduh File Bundel Lengkap LPJ Hasil Penggabungan.
     */
    public function unduhBundelPdf(BospBundelTahunan $bundel): BinaryFileResponse|RedirectResponse
    {
        if (! $bundel->file_bundel_pdf_path || ! Storage::disk('public')->exists($bundel->file_bundel_pdf_path)) {
            return redirect()->back()->with('error', 'Berkas bundel PDF belum dibuat atau tidak ditemukan.');
        }

        $fullPath = Storage::disk('public')->path($bundel->file_bundel_pdf_path);
        $namaDownload = "LPJ_{$bundel->tahun_anggaran}_PKBM_PINTAR_BERBAKAT.pdf";

        return response()->download($fullPath, $namaDownload, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    /**
     * Unduh Seluruh Berkas Lampiran PDF dalam Satu Arsip ZIP.
     */
    public function downloadZip(int $tahun, ?string $tahap = 'tahunan'): BinaryFileResponse|RedirectResponse
    {
        $daftarLampiran = BospLampiranPdf::where('tahun_anggaran', $tahun)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        if ($daftarLampiran->isEmpty()) {
            return redirect()->back()->with('error', "Tidak ada berkas lampiran PDF untuk Tahun {$tahun}.");
        }

        $zipName = "Arsip_Lampiran_LPJ_{$tahun}.zip";
        Storage::disk('public')->makeDirectory('bosp/temp');
        $zipPath = Storage::disk('public')->path('bosp/temp/'.$zipName);

        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return redirect()->back()->with('error', 'Gagal membuat berkas ZIP.');
        }

        foreach ($daftarLampiran as $idx => $lampiran) {
            if (Storage::disk('public')->exists($lampiran->file_pdf_path)) {
                $filePath = Storage::disk('public')->path($lampiran->file_pdf_path);
                $ext = pathinfo($filePath, PATHINFO_EXTENSION);
                $cleanJudul = preg_replace('/[^A-Za-z0-9_\-]/', '_', $lampiran->judul_dokumen);
                $entryName = sprintf('%02d_%s_%s.%s', $lampiran->urutan, $lampiran->kategori_lampiran, $cleanJudul, $ext);
                $zip->addFile($filePath, $entryName);
            }
        }

        $zip->close();

        return response()->download($zipPath, $zipName)->deleteFileAfterSend(true);
    }

    /**
     * Simpan Kategori Lampiran BOSP Baru.
     */
    public function simpanKategori(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:150'],
            'kode' => ['nullable', 'string', 'max:100', 'regex:/^[a-zA-Z0-9_]+$/'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'wajib' => ['nullable'],
            'urutan' => ['nullable', 'integer', 'min:1', 'max:999'],
            'icon' => ['nullable', 'string', 'max:50'],
        ], [
            'label.required' => 'Nama/Label kategori wajib diisi.',
            'kode.regex' => 'Format kode kategori hanya boleh berupa huruf, angka, dan garis bawah (_).',
        ]);

        $kode = ! empty($validated['kode'])
            ? strtolower(trim($validated['kode']))
            : BospKategori::buatSlugKode($validated['label']);

        if (BospKategori::where('kode', $kode)->exists()) {
            return redirect()->back()
                ->withInput()
                ->with('error', "Kode kategori '{$kode}' sudah digunakan. Silakan gunakan nama/kode lain.");
        }

        $urutanDiminta = ! empty($validated['urutan']) ? (int) $validated['urutan'] : null;

        $kategori = DB::transaction(function () use ($request, $validated, $kode, $urutanDiminta): BospKategori {
            $urutanFinal = LayananUrutan::siapkanUrutanSimpan(BospKategori::class, $urutanDiminta);

            return BospKategori::create([
                'kode' => $kode,
                'label' => $validated['label'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'wajib' => $request->has('wajib') ? (bool) $request->input('wajib') : false,
                'urutan' => $urutanFinal,
                'icon' => ! empty($validated['icon']) ? $validated['icon'] : 'folder',
                'is_bawaan' => false,
                'is_aktif' => true,
            ]);
        });

        LogAudit::catat('tambah_kategori_bosp', "Menambahkan kategori lampiran BOSP baru: '{$kategori->label}' [{$kategori->kode}]");

        return redirect()->back()
            ->with('sukses', "Kategori lampiran BOSP '{$kategori->label}' berhasil ditambahkan.");
    }

    /**
     * Perbarui Kategori Lampiran BOSP (Label, Deskripsi, Status Wajib, Urutan, Ikon).
     */
    public function updateKategori(Request $request, BospKategori $kategori): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
            'wajib' => ['nullable'],
            'urutan' => ['required', 'integer', 'min:1', 'max:999'],
            'icon' => ['nullable', 'string', 'max:50'],
        ], [
            'label.required' => 'Nama/Label kategori wajib diisi.',
            'urutan.required' => 'Nomor urutan wajib diisi.',
        ]);

        DB::transaction(function () use ($request, $kategori, $validated): void {
            $urutanFinal = LayananUrutan::siapkanUrutanSimpan(
                BospKategori::class,
                (int) $validated['urutan'],
                [],
                $kategori->id
            );

            $kategori->update([
                'label' => $validated['label'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'wajib' => $request->has('wajib') ? (bool) $request->input('wajib') : false,
                'urutan' => $urutanFinal,
                'icon' => ! empty($validated['icon']) ? $validated['icon'] : $kategori->icon,
            ]);
        });

        LogAudit::catat('update_kategori_bosp', "Memperbarui kategori BOSP '{$kategori->label}' [{$kategori->kode}]");

        return redirect()->back()
            ->with('sukses', "Kategori BOSP '{$kategori->label}' berhasil diperbarui.");
    }

    /**
     * Hapus Kategori Lampiran BOSP Kustom.
     */
    public function hapusKategori(BospKategori $kategori): RedirectResponse
    {
        $totalPenggunaan = BospLampiranPdf::where('kategori_lampiran', $kategori->kode)->count();
        if ($totalPenggunaan > 0) {
            return redirect()->back()
                ->with('error', "Kategori '{$kategori->label}' tidak dapat dihapus karena masih digunakan oleh {$totalPenggunaan} berkas lampiran.");
        }

        $label = $kategori->label;
        DB::transaction(function () use ($kategori): void {
            $kategori->delete();
            LayananUrutan::rapikanUrutan(BospKategori::class);
        });

        LogAudit::catat('hapus_kategori_bosp', "Menghapus kategori lampiran BOSP '{$label}'");

        return redirect()->back()
            ->with('sukses', "Kategori lampiran BOSP '{$label}' berhasil dihapus.");
    }
}
