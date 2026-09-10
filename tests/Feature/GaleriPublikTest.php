<?php

namespace Tests\Feature;

use App\Models\GaleriMedia;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GaleriPublikTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_galeri_foto_publik_dapat_diakses(): void
    {
        GaleriMedia::create([
            'judul'      => 'Foto Kegiatan Belajar Outbound',
            'tipe'       => 'foto_galeri',
            'gambar_url' => '/storage/galeri/test-outbound.webp',
            'deskripsi'  => 'Kegiatan kebersamaan warga belajar PKBM.',
            'kategori'   => 'Kegiatan PKBM',
            'urutan'     => 1,
            'is_aktif'   => true,
        ]);

        $response = $this->get('/galeri');

        $response->assertStatus(200);
        $response->assertSee('Galeri Foto');
        $response->assertSee('Foto Kegiatan Belajar Outbound');
    }

    public function test_filter_kategori_galeri_foto_berhasil(): void
    {
        GaleriMedia::create([
            'judul'      => 'Foto Acara Kelulusan 2026',
            'tipe'       => 'foto_galeri',
            'gambar_url' => '/storage/galeri/test-lulus.webp',
            'deskripsi'  => 'Momen wisuda kesetaraan.',
            'kategori'   => 'Kelulusan',
            'urutan'     => 1,
            'is_aktif'   => true,
        ]);

        $response = $this->get('/galeri?kategori=Kelulusan');

        $response->assertStatus(200);
        $response->assertSee('Foto Acara Kelulusan 2026');
    }
}
