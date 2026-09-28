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
     * Gabungkan beberapa berkas PDF menjadi satu berkas PDF utuh.
     *
     * @param array<int, array{path: string, judul: string, kategori: string}> $daftarBerkas
     * @param array{tahun: int, tahap: string, nama_lembaga: string, nomor_sptjm?: string, kepala?: string} $metadata
     * @return array{file_path: string, total_halaman: int, ukuran_byte: int}
     * @throws Exception
     */
    public function gabungkanPdf(array $daftarBerkas, array $metadata): array
    {
        if (empty($daftarBerkas)) {
            throw new Exception('Tidak ada berkas PDF yang dapat digabungkan.');
        }

        // Inisialisasi FPDI (FPDF + PDF Parser)
        $pdf = new Fpdi();
        $totalHalamanSemua = 0;

        // 1. Buat Halaman Cover Resmi A4
        $pdf->AddPage('P', 'A4');
        $pdf->SetAutoPageBreak(false);

        // Header / Bingkai Cover
        $pdf->SetDrawColor(30, 41, 59); // Slate-800
        $pdf->SetLineWidth(0.8);
        $pdf->Rect(10, 10, 190, 277);
        $pdf->SetLineWidth(0.2);
        $pdf->Rect(12, 12, 186, 273);

        // Judul Utama
        $pdf->SetFont('Helvetica', 'B', 18);
        $pdf->SetTextColor(15, 23, 42);
        $pdf->SetY(35);
        $pdf->Cell(0, 10, 'BUNDEL LAPORAN PERTANGGUNGJAWABAN (LPJ)', 0, 1, 'C');
        $pdf->SetFont('Helvetica', 'B', 16);
        $pdf->SetTextColor(5, 150, 105); // Emerald-600
        $pdf->Cell(0, 9, 'BOP / BOSP PENDIDIKAN KESETARAAN', 0, 1, 'C');

        $pdf->SetFont('Helvetica', 'B', 14);
        $pdf->SetTextColor(30, 41, 59);
        $tahapLabel = strtoupper(str_replace('_', ' ', $metadata['tahap']));
        $pdf->Cell(0, 8, "TAHUN ANGGARAN {$metadata['tahun']} ({$tahapLabel})", 0, 1, 'C');

        // Garis Pembatas
        $pdf->SetY(68);
        $pdf->SetDrawColor(5, 150, 105);
        $pdf->SetLineWidth(1.2);
        $pdf->Line(40, 68, 170, 68);

        // Logo PKBM (jika ada)
        $logoPath = public_path('assets/img/Logo.jpeg');
        if (File::exists($logoPath)) {
            $pdf->Image($logoPath, 85, 78, 40);
        }

        // Nama Lembaga & Legalitas
        $pdf->SetY(130);
        $pdf->SetFont('Helvetica', 'B', 16);
        $pdf->SetTextColor(15, 23, 42);
        $pdf->Cell(0, 8, strtoupper($metadata['nama_lembaga']), 0, 1, 'C');

        $pdf->SetFont('Helvetica', '', 10);
        $pdf->SetTextColor(71, 85, 105);
        $pdf->Cell(0, 6, 'Pendidikan Non-Formal Kesetaraan Paket A, Paket B, dan Paket C', 0, 1, 'C');
        if (!empty($metadata['nomor_sptjm'])) {
            $pdf->Cell(0, 6, "No. SPTJM: {$metadata['nomor_sptjm']}", 0, 1, 'C');
        }

        // Daftar Daftar Lampiran Tergabung (Table of Contents Ringkas)
        $pdf->SetY(165);
        $pdf->SetFont('Helvetica', 'B', 11);
        $pdf->SetTextColor(15, 23, 42);
        $pdf->Cell(0, 7, 'DAFTAR DOKUMEN & LAMPIRAN BUKTI FISIK TERGABUNG:', 0, 1, 'C');

        $pdf->SetY(175);
        $pdf->SetFont('Helvetica', '', 9);
        $pdf->SetTextColor(51, 65, 85);

        $no = 1;
        foreach ($daftarBerkas as $item) {
            $judulRingkas = substr($item['judul'], 0, 65);
            $pdf->SetX(25);
            $pdf->Cell(8, 5.5, "{$no}.", 0, 0, 'R');
            $pdf->Cell(150, 5.5, " " . $judulRingkas, 0, 1, 'L');
            $no++;
            if ($no > 10) {
                $pdf->SetX(25);
                $pdf->Cell(158, 5.5, "... dan " . (count($daftarBerkas) - 10) . " lampiran berkas bukti fisik lainnya", 0, 1, 'C');
                break;
            }
        }

        // Footer Cover
        $pdf->SetY(255);
        $pdf->SetFont('Helvetica', 'I', 9);
        $pdf->SetTextColor(100, 116, 139);
        $pdf->Cell(0, 5, 'Disusun dan Disahkan untuk Keperluan Audit Dinas Pendidikan & Visitasi Asesor BAN-PDM', 0, 1, 'C');
        $pdf->Cell(0, 5, 'Dicetak melalui Sistem Informasi Manajemen PKBM Pintar Berbakat (SIMPIKAT)', 0, 1, 'C');

        $totalHalamanSemua++;

        // 2. Gabungkan Halaman Berkas PDF yang Diunggah
        foreach ($daftarBerkas as $berkas) {
            $fullPath = storage_path('app/public/' . $berkas['path']);
            if (!File::exists($fullPath)) {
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
                // Lewati berkas jika format PDF rusak / terenkripsi
                continue;
            }
        }

        // 3. Simpan Hasil Kompilasi Bundel PDF ke Storage
        $namaFile = "bosp/bundel/LPJ_BOSP_{$metadata['tahun']}_{$metadata['tahap']}_LENGKAP.pdf";
        $outputDir = storage_path('app/public/bosp/bundel');
        if (!File::isDirectory($outputDir)) {
            File::makeDirectory($outputDir, 0755, true);
        }

        $fullOutputPath = storage_path('app/public/' . $namaFile);
        $pdf->Output('F', $fullOutputPath);

        $ukuranByte = (int) File::size($fullOutputPath);

        return [
            'file_path'     => $namaFile,
            'total_halaman' => $totalHalamanSemua,
            'ukuran_byte'   => $ukuranByte,
        ];
    }
}
