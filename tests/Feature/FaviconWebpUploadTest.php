<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\PengaturanSitus;
use App\Services\LayananKonversiWebp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FaviconWebpUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_konversi_png_berpalet_dan_transparan_ke_webp_berhasil(): void
    {
        Storage::fake('public');

        // Buat gambar PNG 8-bit indexed (palette) yang sering menyebabkan kegagalan pada GD imagewebp()
        $img = imagecreate(64, 64);
        $bg = imagecolorallocate($img, 27, 58, 120);
        imagefilledrectangle($img, 0, 0, 63, 63, $bg);
        ob_start();
        imagepng($img);
        $pngBinary = (string) ob_get_clean();
        imagedestroy($img);

        $tmpPath = tempnam(sys_get_temp_dir(), 'fav_png_');
        file_put_contents($tmpPath, $pngBinary);

        $uploaded = new UploadedFile($tmpPath, 'ikon-pkbm.png', 'image/png', null, true);
        $service = new LayananKonversiWebp;
        $storedPath = $service->konversiDanSimpan($uploaded, 'pengaturan');

        @unlink($tmpPath);

        $this->assertStringEndsWith('.webp', $storedPath);
        Storage::disk('public')->assertExists($storedPath);

        $hasilWebp = Storage::disk('public')->get($storedPath);
        $this->assertSame('RIFF', substr($hasilWebp, 0, 4));
        $this->assertSame('WEBP', substr($hasilWebp, 8, 4));
    }

    public function test_meta_favicon_merender_webp_dengan_cache_busting_tanpa_timpa_png_statis(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('pengaturan/favicon-baru.webp', 'RIFF0000WEBPdata');

        PengaturanSitus::updateOrCreate(
            ['kunci' => 'favicon_situs'],
            ['nilai' => '/storage/pengaturan/favicon-baru.webp', 'grup' => 'media', 'tipe' => 'gambar']
        );
        PengaturanSitus::bersihkanCache();

        $favUrl = favicon_situs();
        $this->assertStringContainsString('/storage/pengaturan/favicon-baru.webp?v=', $favUrl);
        $this->assertSame('image/webp', favicon_mime_type($favUrl));

        $html = view('komponen.meta-favicon')->render();
        $this->assertStringContainsString('<link rel="icon" type="image/webp" href="'.$favUrl.'">', $html);
        $this->assertStringContainsString('<link rel="shortcut icon" type="image/webp" href="'.$favUrl.'">', $html);
        $this->assertStringContainsString('<link rel="apple-touch-icon" href="'.$favUrl.'">', $html);
        $this->assertStringNotContainsString('favicon-32x32.png', $html);
        $this->assertStringNotContainsString('favicon-16x16.png', $html);
    }
}
