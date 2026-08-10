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
}
