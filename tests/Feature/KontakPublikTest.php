<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KontakPublikTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_kontak_publik_dapat_diakses(): void
    {
        $response = $this->get('/kontak');

        $response->assertStatus(200);
        $response->assertSee('Ada Pertanyaan?');
    }

    public function test_pencarian_program_publik_berhasil(): void
    {
        \App\Models\ProgramPendidikan::create([
            'kode_program'      => 'paket_c',
            'judul'             => 'Pendidikan Kesetaraan Paket C',
            'slug'              => 'paket-c',
            'deskripsi_singkat' => 'Setara SMA',
            'deskripsi_lengkap' => '<p>Program setara SMA.</p>',
            'is_aktif'          => true,
            'urutan'            => 1,
        ]);

        $response = $this->get('/program?cari=paket%20c');

        $response->assertStatus(200);
        $response->assertSee('Pendidikan Kesetaraan Paket C');
    }

    public function test_autocomplete_pencarian_publik_berhasil(): void
    {
        \App\Models\ProgramPendidikan::create([
            'kode_program'      => 'paket_b',
            'judul'             => 'Pendidikan Kesetaraan Paket B',
            'slug'              => 'paket-b',
            'deskripsi_singkat' => 'Setara SMP',
            'deskripsi_lengkap' => '<p>Program setara SMP.</p>',
            'is_aktif'          => true,
            'urutan'            => 1,
        ]);

        $response = $this->get('/autocomplete?cari=paket');

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'nama' => 'Pendidikan Kesetaraan Paket B',
            'slug' => 'paket-b',
        ]);
    }
}
