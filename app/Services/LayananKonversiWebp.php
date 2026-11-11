<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LayananKonversiWebp
{
    /**
     * Konversi dan simpan berkas gambar unggahan ke format WebP (kompresi 80-85%).
     */
    public function konversiDanSimpan(UploadedFile $file, string $direktori = 'uploads'): string
    {
        $namaUnik = Str::uuid()->toString().'.webp';
        $pathTujuan = trim($direktori, '/').'/'.$namaUnik;

        // Jika GD extension tersedia, lakukan konversi asli WebP
        if (function_exists('imagecreatefromstring') && function_exists('imagewebp')) {
            $imageContent = file_get_contents($file->getRealPath());
            $resource = @imagecreatefromstring($imageContent);

            if ($resource !== false) {
                ob_start();
                imagewebp($resource, null, 82);
                $webpData = ob_get_clean();
                imagedestroy($resource);

                Storage::disk('public')->put($pathTujuan, $webpData);

                return $pathTujuan;
            }
        }

        $ekstensiAsli = strtolower($file->getClientOriginalExtension() ?: '');
        if ($ekstensiAsli === 'svg') {
            $svgRaw = (string) file_get_contents($file->getRealPath());
            // Sanitasi konten SVG dari script aktif dan event handler XSS
            $svgBersih = preg_replace('#<script\b[^>]*>.*?</script>#is', '', $svgRaw) ?? '';
            $svgBersih = preg_replace('#<foreignObject\b[^>]*>.*?</foreignObject>#is', '', $svgBersih) ?? '';
            $svgBersih = preg_replace('/\bon[a-z]+\s*=\s*(["\']).*?\1/is', '', $svgBersih) ?? '';
            $svgBersih = preg_replace('/javascript\s*:/i', '', $svgBersih) ?? '';

            Storage::disk('public')->put($pathTujuan, $svgBersih);

            return $pathTujuan;
        }

        // Fallback langsung simpan jika GD tidak aktif
        $pathSimpan = $file->storeAs($direktori, $namaUnik, 'public');

        return $pathSimpan;
    }
}
