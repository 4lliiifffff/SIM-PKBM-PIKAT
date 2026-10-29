<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotifikasiStandarisasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * Memastikan layout auth dan publik memuat komponen notifikasi-alert dan modal konfirmasi.
     */
    public function test_layout_memuat_komponen_notifikasi_terpadu(): void
    {
        // 1. Uji Halaman Masuk (Layout Auth)
        $responseAuth = $this->get(route('auth.masuk'));
        $responseAuth->assertStatus(200);
        $responseAuth->assertSee('aria-label="Pemberitahuan Sistem"', false);
        $responseAuth->assertSee('window.notifikasi =', false);

        // 2. Uji Halaman Publik (Layout Publik)
        $responsePublik = $this->get(route('beranda'));
        $responsePublik->assertStatus(200);
        $responsePublik->assertSee('aria-label="Pemberitahuan Sistem"', false);
        $responsePublik->assertSee('id="modal-konfirmasi-global-konfirmasi"', false);
    }

    /**
     * Memastikan flash message dengan berbagai variasi key Laravel ter-render di notifikasi-alert.
     */
    public function test_flash_message_didukung_penuh_dalam_notifikasi(): void
    {
        // Uji flash session dengan key 'success' (bahasa inggris)
        $responseSuccess = $this->withSession(['success' => 'Operasi data berhasil!'])
            ->get(route('auth.masuk'));
        $responseSuccess->assertSee('Operasi data berhasil!');

        // Uji flash session dengan key 'status' (auth standard)
        $responseStatus = $this->withSession(['status' => 'Tautan kata sandi telah dikirim.'])
            ->get(route('auth.masuk'));
        $responseStatus->assertSee('Tautan kata sandi telah dikirim.');

        // Uji flash session dengan key 'error'
        $responseError = $this->withSession(['error' => 'Terjadi kesalahan sistem.'])
            ->get(route('auth.masuk'));
        $responseError->assertSee('Terjadi kesalahan sistem.');
    }
}
