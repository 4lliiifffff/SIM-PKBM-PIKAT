<?php

declare(strict_types=1);

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use setasign\Fpdi\Fpdi;

class LayananPemindaiDokumenBosp
{
    /**
     * Konversi daftar citra hasil pemindaian (base64 atau path berkas) menjadi satu dokumen PDF multi-halaman.
     *
     * @param  array<int, string>  $daftarGambarBase64  Array string Base64 Data URL (data:image/...)
     * @param  int  $tahunAnggaran  Tahun anggaran BOSP
     * @param  string  $kategori  Kategori lampiran BOSP
     * @param  string  $judulDokumen  Judul dokumen untuk penamaan berkas
     * @return array{file_path: string, total_halaman: int, ukuran_byte: int}
     *
     * @throws Exception
     */
    public function konversiGambarKePdf(
        array $daftarGambarBase64,
        int $tahunAnggaran,
        string $kategori,
        string $judulDokumen
    ): array {
        if (empty($daftarGambarBase64)) {
            throw new Exception('Daftar gambar hasil pemindaian tidak boleh kosong.');
        }

        // Direktori penyimpanan sementara untuk citra sebelum dimasukkan ke PDF
        $tempDir = storage_path('app/temp_scan_'.uniqid());
        if (! File::exists($tempDir)) {
            File::makeDirectory($tempDir, 0755, true);
        }

        $daftarGambarTemp = [];

        try {
            foreach ($daftarGambarBase64 as $index => $dataGambar) {
                // Ekstrak data base64
                if (preg_match('/^data:image\/(\w+);base64,/', $dataGambar, $type)) {
                    $dataGambar = substr($dataGambar, strpos($dataGambar, ',') + 1);
                    $tipeEkstensi = strtolower($type[1]);
                    if ($tipeEkstensi === 'jpeg') {
                        $tipeEkstensi = 'jpg';
                    }
                } else {
                    $tipeEkstensi = 'jpg';
                }

                $dataBiner = base64_decode($dataGambar, true);
                if ($dataBiner === false) {
                    continue;
                }

                $tempFilePath = $tempDir.DIRECTORY_SEPARATOR.sprintf('scan_page_%03d.%s', $index + 1, $tipeEkstensi);
                File::put($tempFilePath, $dataBiner);

                // Optimasi resolusi citra menggunakan GD jika ukuran terlalu besar
                $this->optimasiCitraDokumen($tempFilePath);

                $daftarGambarTemp[] = $tempFilePath;
            }

            if (empty($daftarGambarTemp)) {
                throw new Exception('Gagal memproses gambar pemindaian yang valid.');
            }

            // Inisialisasi FPDF / FPDI
            $pdf = new Fpdi;
            $totalHalaman = 0;

            // Ukuran standar lembar dokumen A4 dalam milimeter: 210 x 297 mm
            $lebarA4 = 210.0;
            $tinggiA4 = 297.0;
            $margin = 8.0; // Margin 8mm

            foreach ($daftarGambarTemp as $imagePath) {
                if (! File::exists($imagePath)) {
                    continue;
                }

                $infoGambar = @getimagesize($imagePath);
                if (! $infoGambar) {
                    continue;
                }

                $imgWidthPx = $infoGambar[0];
                $imgHeightPx = $infoGambar[1];

                // Tentukan orientasi halaman (Portrait vs Landscape) berdasarkan rasio gambar
                $orientasi = ($imgWidthPx > $imgHeightPx) ? 'L' : 'P';
                $pdf->AddPage($orientasi, 'A4');
                $pdf->SetAutoPageBreak(false);

                $pageWidth = ($orientasi === 'L') ? $tinggiA4 : $lebarA4;
                $pageHeight = ($orientasi === 'L') ? $lebarA4 : $tinggiA4;

                $areaTersediaLebar = $pageWidth - ($margin * 2);
                $areaTersediaTinggi = $pageHeight - ($margin * 2);

                // Hitung skala rasio agar gambar proporsional memenuhi area cetak tanpa distorsi
                $rasioGambar = $imgWidthPx / $imgHeightPx;
                $rasioArea = $areaTersediaLebar / $areaTersediaTinggi;

                if ($rasioGambar > $rasioArea) {
                    $renderWidth = $areaTersediaLebar;
                    $renderHeight = $areaTersediaLebar / $rasioGambar;
                } else {
                    $renderHeight = $areaTersediaTinggi;
                    $renderWidth = $areaTersediaTinggi * $rasioGambar;
                }

                // Posisi tengah (center) di dalam halaman
                $posX = $margin + (($areaTersediaLebar - $renderWidth) / 2);
                $posY = $margin + (($areaTersediaTinggi - $renderHeight) / 2);

                $pdf->Image($imagePath, $posX, $posY, $renderWidth, $renderHeight);
                $totalHalaman++;
            }

            if ($totalHalaman === 0) {
                throw new Exception('Tidak ada halaman yang berhasil dikonversi ke PDF.');
            }

            // Simpan berkas PDF ke disk storage privat Laravel (storage/app/private)
            $slugJudul = Str::slug($judulDokumen, '_');
            if (empty($slugJudul)) {
                $slugJudul = 'scan_dokumen_bosp';
            }
            $namaFilePdf = 'scan_'.$slugJudul.'_'.date('Ymd_His').'_'.Str::random(6).'.pdf';
            $relatifPath = "bosp/lampiran/{$tahunAnggaran}/{$kategori}/{$namaFilePdf}";
            $fullTargetDir = Storage::disk('local')->path("bosp/lampiran/{$tahunAnggaran}/{$kategori}");

            if (! File::exists($fullTargetDir)) {
                File::makeDirectory($fullTargetDir, 0755, true);
            }

            $fullTargetPath = Storage::disk('local')->path($relatifPath);
            $pdf->Output('F', $fullTargetPath);

            $ukuranByte = File::size($fullTargetPath);

            return [
                'file_path' => $relatifPath,
                'total_halaman' => $totalHalaman,
                'ukuran_byte' => $ukuranByte,
            ];
        } finally {
            // Bersihkan direktori temporary
            if (File::exists($tempDir)) {
                File::deleteDirectory($tempDir);
            }
        }
    }

    /**
     * Optimasi citra dokumen: resize proporsional jika resolusi berlebih dan tingkatkan kualitas kompresi JPEG.
     */
    protected function optimasiCitraDokumen(string $filePath): void
    {
        if (! function_exists('imagecreatefromjpeg') || ! File::exists($filePath)) {
            return;
        }

        $info = @getimagesize($filePath);
        if (! $info) {
            return;
        }

        $width = $info[0];
        $height = $info[1];
        $mime = $info['mime'] ?? '';

        // Batas maksimal dimensi piksel (sekitar standar 2000px agar PDF sangat jernih namun ringan)
        $maxDimension = 2200;

        $perluResize = ($width > $maxDimension || $height > $maxDimension);

        $source = null;
        if ($mime === 'image/jpeg' || $mime === 'image/jpg') {
            $source = @imagecreatefromjpeg($filePath);
        } elseif ($mime === 'image/png') {
            $source = @imagecreatefrompng($filePath);
        } elseif ($mime === 'image/webp' && function_exists('imagecreatefromwebp')) {
            $source = @imagecreatefromwebp($filePath);
        }

        if (! $source) {
            return;
        }

        if ($perluResize) {
            if ($width > $height) {
                $newWidth = $maxDimension;
                $newHeight = (int) round(($height / $width) * $maxDimension);
            } else {
                $newHeight = $maxDimension;
                $newWidth = (int) round(($width / $height) * $maxDimension);
            }

            $dest = imagecreatetruecolor($newWidth, $newHeight);
            // Isi background putih untuk mencegah artefak transparan PNG
            $white = imagecolorallocate($dest, 255, 255, 255);
            imagefill($dest, 0, 0, $white);

            imagecopyresampled($dest, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
            imagejpeg($dest, $filePath, 85);

            imagedestroy($dest);
        } else {
            // Tulis ulang sebagai JPEG terkompresi 88%
            $dest = imagecreatetruecolor($width, $height);
            $white = imagecolorallocate($dest, 255, 255, 255);
            imagefill($dest, 0, 0, $white);

            imagecopy($dest, $source, 0, 0, 0, 0, $width, $height);
            imagejpeg($dest, $filePath, 88);

            imagedestroy($dest);
        }

        imagedestroy($source);
    }
}
