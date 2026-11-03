<?php

declare(strict_types=1);

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use setasign\Fpdi\Fpdi;

class LayananPenggabungPdf
{
    /**
     * Gabungkan beberapa berkas PDF menjadi satu berkas PDF utuh dengan Halaman Cover Dinamis A4.
     *
     * @param  array<int, array{path: string, judul: string, kategori: string}>  $daftarBerkas
     * @param  array<string, mixed>  $metadata
     * @return array{file_path: string, total_halaman: int, ukuran_byte: int}
     *
     * @throws Exception
     */
    public function gabungkanPdf(array $daftarBerkas, array $metadata): array
    {
        if (empty($daftarBerkas)) {
            throw new Exception('Tidak ada berkas PDF yang dapat digabungkan.');
        }

        // Inisialisasi FPDI (FPDF + PDF Parser)
        $pdf = new Fpdi;
        $totalHalamanSemua = 0;

        // 1. Buat Halaman Cover Resmi A4
        $pdf->AddPage('P', 'A4');
        $pdf->SetAutoPageBreak(false);

        // Header / Bingkai Cover Berstandar Kearsipan
        $pdf->SetDrawColor(30, 41, 59); // Slate-800
        $pdf->SetLineWidth(0.8);
        $pdf->Rect(10, 10, 190, 277);
        $pdf->SetLineWidth(0.2);
        $pdf->Rect(12, 12, 186, 273);

        // Metadata Cover Dinamis
        $judulCover = ! empty($metadata['judul_cover'])
            ? (string) $metadata['judul_cover']
            : 'BUNDEL LAPORAN PERTANGGUNGJAWABAN (LPJ)';
        $subjudulCover = ! empty($metadata['subjudul_cover'])
            ? (string) $metadata['subjudul_cover']
            : 'PENDIDIKAN NON-FORMAL KESETARAAN';
        $tahun = (int) ($metadata['tahun'] ?? date('Y'));

        // Judul Utama
        $pdf->SetFont('Helvetica', 'B', 16);
        $pdf->SetTextColor(15, 23, 42);
        $pdf->SetY(30);
        $pdf->Cell(0, 9, strtoupper($judulCover), 0, 1, 'C');

        // Subjudul
        $pdf->SetFont('Helvetica', 'B', 14);
        $pdf->SetTextColor(5, 150, 105); // Emerald-600
        $pdf->Cell(0, 8, strtoupper($subjudulCover), 0, 1, 'C');

        // Tahun Anggaran Bersih (Tanpa Tahap 1 / 2)
        $pdf->SetFont('Helvetica', 'B', 13);
        $pdf->SetTextColor(30, 41, 59);
        $pdf->Cell(0, 8, "TAHUN ANGGARAN {$tahun}", 0, 1, 'C');

        // Garis Pembatas Aksen Emerald
        $pdf->SetY(60);
        $pdf->SetDrawColor(5, 150, 105);
        $pdf->SetLineWidth(1.2);
        $pdf->Line(40, 60, 170, 60);

        // Logo PKBM (jika ada)
        $logoPath = public_path('assets/img/Logo.jpeg');
        if (File::exists($logoPath)) {
            $pdf->Image($logoPath, 85, 68, 40);
        }

        // Nama Lembaga & Legalitas Dinamis
        $namaLembaga = ! empty($metadata['nama_lembaga'])
            ? (string) $metadata['nama_lembaga']
            : (string) setting('nama_lembaga', 'PKBM Pintar Berbakat');
        $subteksLembaga = ! empty($metadata['subteks_lembaga'])
            ? (string) $metadata['subteks_lembaga']
            : 'Pendidikan Non-Formal Kesetaraan Paket A, Paket B, dan Paket C';

        $pdf->SetY(116);
        $pdf->SetFont('Helvetica', 'B', 15);
        $pdf->SetTextColor(15, 23, 42);
        $pdf->Cell(0, 8, strtoupper($namaLembaga), 0, 1, 'C');

        $pdf->SetFont('Helvetica', '', 10);
        $pdf->SetTextColor(71, 85, 105);
        $pdf->Cell(0, 6, $subteksLembaga, 0, 1, 'C');

        $nomorSptjm = ! empty($metadata['nomor_sptjm']) ? (string) $metadata['nomor_sptjm'] : null;
        if ($nomorSptjm) {
            $pdf->SetFont('Helvetica', 'B', 9.5);
            $pdf->SetTextColor(5, 150, 105);
            $pdf->Cell(0, 5.5, "No. SPTJM: {$nomorSptjm}", 0, 1, 'C');
        }

        // Daftar Dokumen & Lampiran Tergabung (Table of Contents Ringkas) jika diaktifkan
        $tampilkanDaftarIsi = isset($metadata['tampilkan_daftar_isi']) ? (bool) $metadata['tampilkan_daftar_isi'] : true;
        if ($tampilkanDaftarIsi) {
            $pdf->SetY(145);
            $pdf->SetFont('Helvetica', 'B', 10);
            $pdf->SetTextColor(15, 23, 42);
            $pdf->Cell(0, 6, 'DAFTAR DOKUMEN & LAMPIRAN BUKTI FISIK TERGABUNG:', 0, 1, 'C');

            $pdf->SetY(153);
            $pdf->SetFont('Helvetica', '', 8.5);
            $pdf->SetTextColor(51, 65, 85);

            $no = 1;
            foreach ($daftarBerkas as $item) {
                $judulRingkas = substr($item['judul'], 0, 65);
                $pdf->SetX(25);
                $pdf->Cell(8, 5, "{$no}.", 0, 0, 'R');
                $pdf->Cell(150, 5, ' '.$judulRingkas, 0, 1, 'L');
                $no++;
                if ($no > 8) {
                    $sisa = count($daftarBerkas) - 8;
                    if ($sisa > 0) {
                        $pdf->SetX(25);
                        $pdf->Cell(158, 5, '... dan '.$sisa.' lampiran berkas bukti fisik lainnya', 0, 1, 'C');
                    }
                    break;
                }
            }
        }

        // Blok Tanda Tangan / Pengesahan Pimpinan jika diisi
        $namaKepala = ! empty($metadata['nama_kepala']) ? (string) $metadata['nama_kepala'] : (string) setting('nama_pimpinan', '');
        $tempatTgl = ! empty($metadata['tempat_tanggal_pengesahan']) ? (string) $metadata['tempat_tanggal_pengesahan'] : null;
        $nipNik = ! empty($metadata['nip_nik_kepala']) ? 'NIP/NIK: '.$metadata['nip_nik_kepala'] : '';

        if ($namaKepala || $tempatTgl) {
            $pdf->SetY(206);
            $pdf->SetFont('Helvetica', '', 9);
            $pdf->SetTextColor(30, 41, 59);

            $pdf->SetX(115);
            $pdf->Cell(75, 4.5, $tempatTgl ?: 'Disahkan di Tempat,', 0, 1, 'C');
            $pdf->SetX(115);
            $pdf->Cell(75, 4.5, 'Kepala PKBM,', 0, 1, 'C');

            $pdf->SetY(228);
            $pdf->SetX(115);
            $pdf->SetFont('Helvetica', 'B', 9.5);
            $pdf->Cell(75, 5, $namaKepala, 0, 1, 'C');
            if ($nipNik) {
                $pdf->SetX(115);
                $pdf->SetFont('Helvetica', '', 8);
                $pdf->SetTextColor(71, 85, 105);
                $pdf->Cell(75, 4, $nipNik, 0, 1, 'C');
            }
        }

        // Footer Cover
        $catatanKaki = ! empty($metadata['catatan_kaki_cover'])
            ? (string) $metadata['catatan_kaki_cover']
            : 'Disusun dan Disahkan untuk Keperluan Audit Dinas Pendidikan & Visitasi Tim Akreditasi BAN-PDM';

        $pdf->SetY(256);
        $pdf->SetFont('Helvetica', 'I', 8.5);
        $pdf->SetTextColor(100, 116, 139);
        $pdf->Cell(0, 4.5, $catatanKaki, 0, 1, 'C');
        $pdf->Cell(0, 4.5, 'Dicetak melalui Sistem Informasi Manajemen PKBM Pintar Berbakat (SIMPIKAT)', 0, 1, 'C');

        $totalHalamanSemua++;

        // 2. Gabungkan Halaman Berkas PDF yang Diunggah
        foreach ($daftarBerkas as $berkas) {
            $fullPath = storage_path('app/public/'.$berkas['path']);
            if (! File::exists($fullPath)) {
                continue;
            }

            try {
                $pageCount = $pdf->setSourceFile($fullPath);
                for ($pageNo = 1; $pageNo <= $pageCount; $pageNo++) {
                    $templateId = $pdf->importPage($pageNo);
                    $size = $pdf->getTemplateSize($templateId);

                    // Tambahkan halaman dengan orientasi sesuai sumber
                    $orientation = $size['width'] > $size['height'] ? 'L' : 'P';
                    $pdf->AddPage($orientation, [$size['width'], $size['height']]);
                    $pdf->useTemplate($templateId);

                    $totalHalamanSemua++;
                }
            } catch (\Throwable $e) {
                // Lewati berkas jika format PDF rusak atau terenkripsi
                continue;
            }
        }

        // 3. Simpan Hasil Kompilasi Bundel PDF ke Storage
        $namaFile = "bosp/bundel/LPJ_{$metadata['tahun']}_LENGKAP.pdf";
        $outputDir = storage_path('app/public/bosp/bundel');
        if (! File::isDirectory($outputDir)) {
            File::makeDirectory($outputDir, 0755, true);
        }

        $fullOutputPath = storage_path('app/public/'.$namaFile);
        $pdf->Output('F', $fullOutputPath);

        $ukuranByte = (int) File::size($fullOutputPath);

        return [
            'file_path' => $namaFile,
            'total_halaman' => $totalHalamanSemua,
            'ukuran_byte' => $ukuranByte,
        ];
    }
}
