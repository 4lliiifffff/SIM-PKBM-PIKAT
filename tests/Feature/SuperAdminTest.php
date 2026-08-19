<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SuperAdminTest extends TestCase
{
    use RefreshDatabase;

    protected Pengguna $superAdmin;
    protected Pengguna $adminBiasa;
    protected Pengguna $tutor;

    protected function setUp(): void
    {
        parent::setUp();

        // Siapkan roles
        Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'tutor', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'peserta_didik', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'orang_tua', 'guard_name' => 'web']);

        $this->superAdmin = Pengguna::create([
            'nama'          => 'Super Admin Test',
            'nama_pengguna' => 'superadmin_test',
            'email'         => 'superadmin@test.com',
            'kata_sandi'    => Hash::make('password123'),
            'peran'         => 'super_admin',
            'status'        => 'aktif',
        ]);
        $this->superAdmin->assignRole('super_admin');

        $this->adminBiasa = Pengguna::create([
            'nama'          => 'Admin Biasa Test',
            'nama_pengguna' => 'admin_test',
            'email'         => 'admin@test.com',
            'kata_sandi'    => Hash::make('password123'),
            'peran'         => 'admin',
            'status'        => 'aktif',
        ]);
        $this->adminBiasa->assignRole('admin');

        $this->tutor = Pengguna::create([
            'nama'          => 'Tutor Test',
            'nama_pengguna' => 'tutor_test',
            'email'         => 'tutor@test.com',
            'kata_sandi'    => Hash::make('password123'),
            'peran'         => 'tutor',
            'status'        => 'aktif',
        ]);
        $this->tutor->assignRole('tutor');
    }

    public function test_super_admin_dapat_mengakses_manajemen_pengguna(): void
    {
        $response = $this->actingAs($this->superAdmin)->get('/admin/pengguna');

        $response->assertStatus(200);
        $response->assertSee('Manajemen Pengguna');
        $response->assertSee('Super Admin Test');
    }

    public function test_admin_dapat_mengakses_manajemen_pengguna_sdm(): void
    {
        $response = $this->actingAs($this->adminBiasa)->get('/admin/pengguna');

        $response->assertStatus(200);
        $response->assertSee('Manajemen Pengguna');
    }

    public function test_tutor_tidak_bisa_mengakses_manajemen_pengguna(): void
    {
        $response = $this->actingAs($this->tutor)->get('/admin/pengguna');

        $response->assertStatus(403);
    }

    public function test_admin_biasa_tidak_bisa_mengakses_log_audit(): void
    {
        $response = $this->actingAs($this->adminBiasa)->get('/admin/log-audit');

        $response->assertStatus(403);
    }

    public function test_admin_biasa_tidak_bisa_mengakses_status_sistem(): void
    {
        $response = $this->actingAs($this->adminBiasa)->get('/admin/sistem/status');

        $response->assertStatus(403);
    }

    public function test_super_admin_dapat_mengakses_log_audit(): void
    {
        $response = $this->actingAs($this->superAdmin)->get('/admin/log-audit');

        $response->assertStatus(200);
        $response->assertSee('Log Audit Aktivitas');
    }

    public function test_super_admin_dapat_mengakses_status_sistem(): void
    {
        $response = $this->actingAs($this->superAdmin)->get('/admin/sistem/status');

        $response->assertStatus(200);
        $response->assertSee('Status & Pemeliharaan Sistem');
    }

    public function test_super_admin_dapat_membuat_pengguna_baru(): void
    {
        $response = $this->actingAs($this->superAdmin)->post('/admin/pengguna', [
            'nama'          => 'Pengguna Baru',
            'nama_pengguna' => 'penggunabaru',
            'email'         => 'baru@test.com',
            'kata_sandi'    => 'secret123',
            'peran'         => 'admin',
            'status'        => 'aktif',
        ]);

        $response->assertRedirect('/admin/pengguna');
        $this->assertDatabaseHas('pengguna', [
            'nama_pengguna' => 'penggunabaru',
            'email'         => 'baru@test.com',
            'peran'         => 'admin',
        ]);
    }

    public function test_super_admin_dapat_mereset_password_pengguna(): void
    {
        $response = $this->actingAs($this->superAdmin)->put("/admin/pengguna/{$this->adminBiasa->id}/ganti-password", [
            'kata_sandi_baru' => 'PasswordBaru@123',
        ]);

        $response->assertSessionHas('sukses');
        $this->adminBiasa->refresh();
        $this->assertTrue(Hash::check('PasswordBaru@123', $this->adminBiasa->kata_sandi));
    }

    public function test_super_admin_dapat_mengubah_status_pengguna(): void
    {
        $response = $this->actingAs($this->superAdmin)->patch("/admin/pengguna/{$this->adminBiasa->id}/toggle-status");

        $response->assertSessionHas('sukses');
        $this->adminBiasa->refresh();
        $this->assertEquals('diblokir', $this->adminBiasa->status);
    }
}
