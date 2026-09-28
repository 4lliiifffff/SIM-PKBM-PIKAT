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

    protected Pengguna $admin;
    protected Pengguna $kepalaSekolah;
    protected Pengguna $tutor;

    protected function setUp(): void
    {
        parent::setUp();

        // Siapkan roles
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'kepala_sekolah', 'guard_name' => 'web']);
        
        Role::firstOrCreate(['name' => 'tutor', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'peserta_didik', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'orang_tua', 'guard_name' => 'web']);

        $this->admin = Pengguna::create([
            'nama'          => 'Administrator Utama Test',
            'nama_pengguna' => 'admin_test',
            'email'         => 'admin@test.com',
            'kata_sandi'    => Hash::make('password123'),
            'peran'         => 'admin',
            'status'        => 'aktif',
        ]);
        $this->admin->assignRole('admin');

        $this->kepalaSekolah = Pengguna::create([
            'nama'          => 'Kepala Sekolah Test',
            'nama_pengguna' => 'kepala_test',
            'email'         => 'kepala@test.com',
            'kata_sandi'    => Hash::make('password123'),
            'peran'         => 'kepala_sekolah',
            'status'        => 'aktif',
        ]);
        $this->kepalaSekolah->assignRole('kepala_sekolah');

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

    public function test_admin_dapat_mengakses_manajemen_pengguna(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/pengguna');

        $response->assertStatus(200);
        $response->assertSee('Manajemen Pengguna');
        $response->assertSee('Administrator Utama Test');
    }

    public function test_kepala_sekolah_dapat_mengakses_dashboard_kepala_sekolah(): void
    {
        $response = $this->actingAs($this->kepalaSekolah)->get('/kepala-sekolah');

        $response->assertStatus(200);
        $response->assertSee('Dashboard Eksekutif Kepala Sekolah');
    }

    public function test_tutor_tidak_bisa_mengakses_manajemen_pengguna(): void
    {
        $response = $this->actingAs($this->tutor)->get('/admin/pengguna');

        $response->assertStatus(403);
    }

    public function test_kepala_sekolah_tidak_bisa_mengakses_log_audit(): void
    {
        $response = $this->actingAs($this->kepalaSekolah)->get('/admin/log-audit');

        $response->assertStatus(403);
    }

    public function test_kepala_sekolah_tidak_bisa_mengakses_status_sistem(): void
    {
        $response = $this->actingAs($this->kepalaSekolah)->get('/admin/sistem/status');

        $response->assertStatus(403);
    }

    public function test_admin_dapat_mengakses_log_audit(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/log-audit');

        $response->assertStatus(200);
        $response->assertSee('Log Audit Aktivitas');
    }

    public function test_admin_dapat_mengakses_status_sistem(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/sistem/status');

        $response->assertStatus(200);
        $response->assertSee('Status & Pemeliharaan Sistem');
    }

    public function test_admin_dapat_membuat_pengguna_baru(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/pengguna', [
            'nama'          => 'Pengguna Baru',
            'nama_pengguna' => 'penggunabaru',
            'email'         => 'baru@test.com',
            'kata_sandi'    => 'secret123',
            'peran'         => 'kepala_sekolah',
            'status'        => 'aktif',
        ]);

        $response->assertRedirect('/admin/pengguna');
        $this->assertDatabaseHas('pengguna', [
            'nama_pengguna' => 'penggunabaru',
            'email'         => 'baru@test.com',
            'peran'         => 'kepala_sekolah',
        ]);
    }

    public function test_admin_dapat_mereset_password_pengguna(): void
    {
        $response = $this->actingAs($this->admin)->put("/admin/pengguna/{$this->kepalaSekolah->id}/ganti-password", [
            'kata_sandi_baru' => 'PasswordBaru@123',
        ]);

        $response->assertSessionHas('sukses');
        $this->kepalaSekolah->refresh();
        $this->assertTrue(Hash::check('PasswordBaru@123', $this->kepalaSekolah->kata_sandi));
    }

    public function test_admin_dapat_mengubah_status_pengguna(): void
    {
        $response = $this->actingAs($this->admin)->patch("/admin/pengguna/{$this->kepalaSekolah->id}/toggle-status");

        $response->assertSessionHas('sukses');
        $this->kepalaSekolah->refresh();
        $this->assertEquals('diblokir', $this->kepalaSekolah->status);
    }
}
