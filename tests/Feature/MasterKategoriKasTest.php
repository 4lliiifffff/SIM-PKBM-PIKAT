<?php

namespace Tests\Feature;

use App\Models\AkunKeuangan;
use App\Models\KeuanganKategoriLabel;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterKategoriKasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_admin_dapat_melihat_daftar_kategori_kas_dan_elemen_responsif(): void
    {
        $admin = Pengguna::role('admin')->first() ?? Pengguna::factory()->create();
        if (! $admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }

        $response = $this->actingAs($admin)->get(route('admin.keuangan.index'));

        $response->assertStatus(200);
        $response->assertSee('Kelola Master Kategori Kas');
        // Memastikan tabel desktop dan kartu mobile ter-render
        $response->assertSee('hidden md:block');
        $response->assertSee('block md:hidden');
        $response->assertSee('Edit Kategori');
        $response->assertSee('Hapus');
    }

    public function test_admin_dapat_menambah_kategori_kas_baru(): void
    {
        $admin = Pengguna::role('admin')->first() ?? Pengguna::factory()->create();
        if (! $admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }

        $akun = AkunKeuangan::firstOrCreate(
            ['kode_akun' => '5299'],
            ['nama_akun' => 'Beban Operasional Lain-Lain', 'kategori' => 'beban', 'saldo_normal' => 'debit']
        );

        $response = $this->actingAs($admin)->post(route('admin.keuangan.kategori.simpan'), [
            'nama_label' => 'Dana Sumbangan Sukarela Alumni',
            'jenis' => 'masuk',
            'kode_akun_pemetaan' => '5299',
            'deskripsi' => 'Kategori penerimaan bantuan suka rela alumni PKBM.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('keuangan_kategori_label', [
            'nama_label' => 'Dana Sumbangan Sukarela Alumni',
            'jenis' => 'masuk',
        ]);
    }

    public function test_admin_dapat_memperbarui_kategori_kas(): void
    {
        $admin = Pengguna::role('admin')->first() ?? Pengguna::factory()->create();
        if (! $admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }

        $kategori = KeuanganKategoriLabel::create([
            'nama_label' => 'Biaya Konsumsi Rapat',
            'jenis' => 'keluar',
            'is_aktif' => true,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.keuangan.kategori.update', $kategori->id), [
            'nama_label' => 'Biaya Konsumsi Rapat Tutor & Staf',
            'jenis' => 'keluar',
            'is_aktif' => '1',
            'deskripsi' => 'Konsumsi makan dan minum rapat berkala.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('keuangan_kategori_label', [
            'id' => $kategori->id,
            'nama_label' => 'Biaya Konsumsi Rapat Tutor & Staf',
            'deskripsi' => 'Konsumsi makan dan minum rapat berkala.',
        ]);
    }

    public function test_admin_dapat_menonaktifkan_atau_menghapus_kategori_kas(): void
    {
        $admin = Pengguna::role('admin')->first() ?? Pengguna::factory()->create();
        if (! $admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }

        $kategori = KeuanganKategoriLabel::create([
            'nama_label' => 'Kategori Pengujian Hapus',
            'jenis' => 'keluar',
            'is_aktif' => true,
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.keuangan.kategori.hapus', $kategori->id));

        $response->assertRedirect();
        $this->assertDatabaseMissing('keuangan_kategori_label', [
            'id' => $kategori->id,
        ]);
    }
}
