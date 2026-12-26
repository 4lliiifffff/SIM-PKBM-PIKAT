<?php

declare(strict_types=1);

namespace App\Services;

use App\Services\Keamanan\LayananOtorisasiBerkas;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LayananKonversiWebp
{
    /**
     * Konversi dan simpan berkas gambar unggahan ke format WebP (kompresi 82%)
     * dengan menjaga transparansi alpha dan mendukung PNG berpalet (8-bit indexed PNG).
     * Disk tujuan dipilih otomatis sesuai klasifikasi direktori (privat `local` vs `public`).
     */
    public function konversiDanSimpan(UploadedFile $file, string $direktori = 'uploads', ?string $disk = null): string
    {
        $direktori = trim($direktori, '/');
        $diskTujuan = $disk ?? LayananOtorisasiBerkas::diskUntukDirektori($direktori);
        $ekstensiAsli = strtolower($file->getClientOriginalExtension() ?: '');
        $mimeAsli = strtolower((string) ($file->getMimeType() ?: ''));

        // Tangani SVG secara aman (simpan tetap sebagai .svg setelah sanitasi XSS)
        if ($ekstensiAsli === 'svg' || str_contains($mimeAsli, 'svg')) {
            $svgRaw = (string) file_get_contents($file->getRealPath());
            $svgBersih = preg_replace('#<script\b[^>]*>.*?</script>#is', '', $svgRaw) ?? '';
            $svgBersih = preg_replace('#<foreignObject\b[^>]*>.*?</foreignObject>#is', '', $svgBersih) ?? '';
            $svgBersih = preg_replace('/\bon[a-z]+\s*=\s*(["\']).*?\1/is', '', $svgBersih) ?? '';
            $svgBersih = preg_replace('/javascript\s*:/i', '', $svgBersih) ?? '';

            $pathSvg = $direktori.'/'.Str::uuid()->toString().'.svg';
            Storage::disk($diskTujuan)->put($pathSvg, $svgBersih);

            return $pathSvg;
        }

        // Tangani file ICO langsung (GD tidak selalu bisa decode .ico)
        if ($ekstensiAsli === 'ico' || str_contains($mimeAsli, 'icon')) {
            $namaIco = Str::uuid()->toString().'.ico';

            return $file->storeAs($direktori, $namaIco, $diskTujuan);
        }

        $namaUnik = Str::uuid()->toString().'.webp';
        $pathTujuan = $direktori.'/'.$namaUnik;

        // Jika GD extension tersedia, lakukan konversi asli ke WebP (termasuk PNG indexed/transparan)
        if (function_exists('imagecreatefromstring') && function_exists('imagewebp')) {
            $imageContent = @file_get_contents($file->getRealPath());
            $resource = ($imageContent !== false && $imageContent !== '') ? @imagecreatefromstring($imageContent) : false;

            if ($resource !== false) {
                // Konversi PNG berpalet (8-bit indexed) ke truecolor agar imagewebp() tidak gagal
                if (function_exists('imagepalettetotruecolor') && ! imageistruecolor($resource)) {
                    imagepalettetotruecolor($resource);
                }

                // Pertahankan saluran transparansi (alpha channel) untuk PNG/WebP
                imagealphablending($resource, true);
                imagesavealpha($resource, true);

                ob_start();
                $berhasil = @imagewebp($resource, null, 82);
                $webpData = ob_get_clean();
                imagedestroy($resource);

                if ($berhasil && is_string($webpData) && strlen($webpData) > 0) {
                    Storage::disk($diskTujuan)->put($pathTujuan, $webpData);

                    return $pathTujuan;
                }
            }
        }

        // Fallback aman: simpan dengan ekstensi asli jika GD tidak tersedia/gagal
        $extFallback = in_array($ekstensiAsli, ['webp', 'png', 'jpg', 'jpeg', 'gif'], true) ? $ekstensiAsli : 'webp';
        $namaFallback = Str::uuid()->toString().'.'.$extFallback;

        return $file->storeAs($direktori, $namaFallback, $diskTujuan);
    }
}
