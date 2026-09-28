<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BospBundelTahunan;
use App\Models\BospLampiranPdf;
use App\Models\LogAudit;
use App\Services\LayananPenggabungPdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;
use setasign\Fpdi\Fpdi;

class BospLpjAdminController extends Controller
{
    /**
     * Halaman Utama: Kearsipan Lampiran PDF & Penggabung Bundel LPJ BOSP Tahunan.
     */
    public function index(Request $request): View
    {
        $tahun = (int) ($request->query('tahun', date('Y')));
        $tahap = (string) ($request->query('tahap', 'tahunan'));

        // Ambil daftar seluruh lampiran PDF untuk tahun & tahap terpilih
        $daftarLampiran = BospLampiranPdf::with('pengunggah')
            ->where('tahun_anggaran', $tahun)
            ->where('tahap', $tahap)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        // Kategori terdefinisi
        $kategoriList = BospLampiranPdf::KATEGORI_DAFTAR;

        // Kelompokkan lampiran per kategori
        $lampiranPerKategori = $daftarLampiran->groupBy('kategori_lampiran');

        // Hitung Kepatuhan & Kelengkapan Kategori Wajib
        $totalWajib = collect($kategoriList)->where('wajib', true)->count();
        $terisiWajib = 0;
        foreach ($kategoriList as $katKey => $katVal) {
            if ($katVal['wajib'] && isset($lampiranPerKategori[$katKey]) && $lampiranPerKategori[$katKey]->count() > 0) {
                $terisiWajib++;
            }
        }
        $persenKelengkapan = $totalWajib > 0 ? round(($terisiWajib / $totalWajib) * 100) : 0;

        // Ambil data bundel PDF yang sudah pernah digabungkan
        $bundelAktif = BospBundelTahunan::with('kompilator')
            ->where('tahun_anggaran', $tahun)
            ->where('tahap', $tahap)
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
     * Simpan / Unggah Lampiran Berkas PDF Baru.
     */
    public function simpanLampiran(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tahun_anggaran'    => ['required', 'integer', 'min:2020', 'max:2100'],
            'tahap'             => ['required', 'in:tahap_1,tahap_2,tahunan'],
            'kategori_lampiran' => ['required', 'in:sk_tim,sptjm,rkas,rekening_bank,kuitansi_nota,setor_pajak,bast_dokumentasi,lainnya'],
            'judul_dokumen'     => ['required', 'string', 'max:255'],
            'nomor_surat_berkas'=> ['nullable', 'string', 'max:100'],
            'tanggal_berkas'    => ['nullable', 'date'],
            'berkas_pdf'        => ['required', 'file', 'mimes:pdf', 'max:25600'], // Maksimal 25MB per PDF
        ], [
            'berkas_pdf.required' => 'Berkas PDF wajib dipilih.',
            'berkas_pdf.mimes'    => 'Format berkas harus berupa dokumen PDF (.pdf).',
            'berkas_pdf.max'      => 'Ukuran berkas PDF tidak boleh melebihi 25MB.',
        ]);

        try {
            $file = $request->file('berkas_pdf');
            $tahun = (int) $validated['tahun_anggaran'];
            $kategori = $validated['kategori_lampiran'];

            // Simpan berkas ke storage/app/public/bosp/lampiran/{tahun}/
            $path = $file->store("bosp/lampiran/{$tahun}/{$kategori}", 'public');
            $ukuranByte = $file->getSize();

            // Hitung jumlah halaman PDF menggunakan FPDI
            $jumlahHalaman = 1;
            try {
                $fullPath = storage_path('app/public/' . $path);
                $pdf = new Fpdi();
                $jumlahHalaman = $pdf->setSourceFile($fullPath);
            } catch (\Throwable $e) {
                $jumlahHalaman = 1;
            }

            // Urutan default berdasarkan kategori
            $kategoriConfig = BospLampiranPdf::KATEGORI_DAFTAR[$kategori] ?? null;
            $urutan = $kategoriConfig['urutan'] ?? 99;
            $isWajib = $kategoriConfig['wajib'] ?? false;

            $lampiran = BospLampiranPdf::create([
                'tahun_anggaran'     => $tahun,
                'tahap'              => $validated['tahap'],
                'kategori_lampiran'  => $kategori,
                'judul_dokumen'      => $validated['judul_dokumen'],
                'nomor_surat_berkas' => $validated['nomor_surat_berkas'] ?? null,
                'tanggal_berkas'     => $validated['tanggal_berkas'] ?? null,
                'file_pdf_path'      => $path,
                'ukuran_file_byte'   => $ukuranByte,
                'jumlah_halaman'     => $jumlahHalaman,
                'urutan'             => $urutan,
                'is_wajib'           => $isWajib,
                'diunggah_oleh'      => auth()->id(),
            ]);

            LogAudit::catat(
                'unggah_lampiran_bosp',
                "Mengunggah lampiran PDF BOSP '{$lampiran->judul_dokumen}' ({$lampiran->label_kategori}) Tahun {$tahun}"
            );

            return redirect()->route('admin.bosp.index', ['tahun' => $tahun, 'tahap' => $validated['tahap']])
                ->with('sukses', "Lampiran PDF '{$lampiran->judul_dokumen}' ({$jumlahHalaman} Halaman) berhasil diunggah.");
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal mengunggah berkas PDF: ' . $e->getMessage());
        }
    }

    /**
     * Hapus Berkas Lampiran PDF.
     */
    public function hapusLampiran(BospLampiranPdf $lampiran): RedirectResponse
    {
        $tahun = $lampiran->tahun_anggaran;
        $tahap = $lampiran->tahap;
        $judul = $lampiran->judul_dokumen;

        if ($lampiran->file_pdf_path && Storage::disk('public')->exists($lampiran->file_pdf_path)) {
            Storage::disk('public')->delete($lampiran->file_pdf_path);
        }

        $lampiran->delete();

        LogAudit::catat('hapus_lampiran_bosp', "Menghapus lampiran PDF BOSP '{$judul}' Tahun {$tahun}");

        return redirect()->route('admin.bosp.index', ['tahun' => $tahun, 'tahap' => $tahap])
            ->with('sukses', "Lampiran PDF '{$judul}' berhasil dihapus.");
    }

    /**
     * Mesin Penggabung PDF Otomatis: Menggabungkan seluruh lampiran PDF tahun terpilih menjadi 1 File Bundel LPJ BOSP Resmi.
     */
    public function gabungkanPdf(Request $request, int $tahun, string $tahap, LayananPenggabungPdf $mergerService): RedirectResponse
    {
        // 1. Ambil seluruh berkas lampiran PDF
        $daftarLampiran = BospLampiranPdf::where('tahun_anggaran', $tahun)
            ->where('tahap', $tahap)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        if ($daftarLampiran->isEmpty()) {
            return redirect()->back()
                ->with('error', "Tidak ada berkas lampiran PDF yang diunggah untuk Tahun {$tahun} ({$tahap}). Silakan unggah lampiran terlebih dahulu.");
        }

        try {
            $berkasPayload = $daftarLampiran->map(function ($item) {
                return [
                    'path'     => $item->file_pdf_path,
                    'judul'    => "{$item->label_kategori} — {$item->judul_dokumen}",
                    'kategori' => $item->kategori_lampiran,
                ];
            })->toArray();

            $metadata = [
                'tahun'        => $tahun,
                'tahap'        => $tahap,
                'nama_lembaga' => (string) setting('nama_lembaga', 'PKBM Pintar Berbakat'),
                'nomor_sptjm'  => "SPTJM-BOP/{$tahun}/" . strtoupper(str_replace('_', '-', $tahap)),
                'kepala'       => (string) setting('nama_pimpinan', 'Drs. H. Ahmad Sudrajat, M.Pd.'),
            ];

            // Eksekusi penggabungan berkas
            $hasilKompilasi = $mergerService->gabungkanPdf($berkasPayload, $metadata);

            // Simpan ke catatan Bundel
            $bundel = BospBundelTahunan::updateOrCreate(
                ['tahun_anggaran' => $tahun, 'tahap' => $tahap],
                [
                    'nama_bundel'             => "Bundel Lengkap LPJ BOP Kesetaraan {$tahun} ({$tahap})",
                    'file_bundel_pdf_path'    => $hasilKompilasi['file_path'],
                    'total_halaman'           => $hasilKompilasi['total_halaman'],
                    'total_lampiran_digabung' => count($berkasPayload),
                    'ukuran_file_byte'        => $hasilKompilasi['ukuran_byte'],
                    'status_kelengkapan'      => 'lengkap',
                    'tanggal_kompilasi'       => now(),
                    'dikompilasi_oleh'        => auth()->id(),
                ]
            );

            LogAudit::catat(
                'gabungkan_bundel_bosp',
                "Menggabungkan {$bundel->total_lampiran_digabung} lampiran PDF menjadi 1 file bundel LPJ BOSP {$tahun} ({$bundel->total_halaman} Halaman)"
            );

            return redirect()->route('admin.bosp.index', ['tahun' => $tahun, 'tahap' => $tahap])
                ->with('sukses', "🎉 Berhasil menggabungkan {$bundel->total_lampiran_digabung} lampiran PDF menjadi 1 File Bundel LPJ BOSP Resmi ({$bundel->total_halaman} Halaman).");
        } catch (\Throwable $e) {
            return redirect()->back()
                ->with('error', 'Gagal menggabungkan berkas PDF: ' . $e->getMessage());
        }
    }

    /**
     * Unduh File Bundel Lengkap LPJ BOSP Hasil Penggabungan.
     */
    public function unduhBundelPdf(BospBundelTahunan $bundel): BinaryFileResponse|RedirectResponse
    {
        if (!$bundel->file_bundel_pdf_path || !Storage::disk('public')->exists($bundel->file_bundel_pdf_path)) {
            return redirect()->back()->with('error', 'Berkas bundel PDF belum dibuat atau tidak ditemukan.');
        }

        $fullPath = storage_path('app/public/' . $bundel->file_bundel_pdf_path);
        $namaDownload = "LPJ_BOSP_{$bundel->tahun_anggaran}_{$bundel->tahap}_PKBM_PINTAR_BERBAKAT.pdf";

        return response()->download($fullPath, $namaDownload, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    /**
     * Unduh Seluruh Berkas Lampiran PDF dalam Satu Arsip ZIP.
     */
    public function downloadZip(int $tahun, string $tahap): BinaryFileResponse|RedirectResponse
    {
        $daftarLampiran = BospLampiranPdf::where('tahun_anggaran', $tahun)
            ->where('tahap', $tahap)
            ->get();

        if ($daftarLampiran->isEmpty()) {
            return redirect()->back()->with('error', "Tidak ada berkas lampiran PDF untuk Tahun {$tahun}.");
        }

        $zipName = "Arsip_Lampiran_BOSP_{$tahun}_{$tahap}.zip";
        $zipPath = storage_path('app/public/bosp/temp/' . $zipName);

        if (!File::isDirectory(dirname($zipPath))) {
            File::makeDirectory(dirname($zipPath), 0755, true);
        }

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return redirect()->back()->with('error', 'Gagal membuat berkas ZIP.');
        }

        foreach ($daftarLampiran as $idx => $lampiran) {
            $filePath = storage_path('app/public/' . $lampiran->file_pdf_path);
            if (File::exists($filePath)) {
                $ext = pathinfo($filePath, PATHINFO_EXTENSION);
                $cleanJudul = preg_replace('/[^A-Za-z0-9_\-]/', '_', $lampiran->judul_dokumen);
                $entryName = sprintf('%02d_%s_%s.%s', $lampiran->urutan, $lampiran->kategori_lampiran, $cleanJudul, $ext);
                $zip->addFile($filePath, $entryName);
            }
        }

        $zip->close();

        return response()->download($zipPath, $zipName)->deleteFileAfterSend(true);
    }
}
