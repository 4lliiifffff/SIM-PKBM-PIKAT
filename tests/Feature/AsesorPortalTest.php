<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AsesorPortalTest extends TestCase
{
    use RefreshDatabase;

    private Pengguna $asesor;

    private Pengguna $admin;

    private Pengguna $muridUser;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['admin', 'kepala_sekolah', 'asesor', 'tutor', 'murid', 'orang_tua'] as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        $this->asesor = Pengguna::create([
            'nama' => 'Dr. Bambang Asesor',
            'nama_pengguna' => 'asesor_test',
            'email' => 'asesor.test@banpdm.test',
            'kata_sandi' => Hash::make('12345678'),
            'peran' => 'asesor',
            'status' => 'aktif',
        ]);
        $this->asesor->assignRole('asesor');

        $this->admin = Pengguna::create([
            'nama' => 'Admin PKBM',
            'nama_pengguna' => 'admin_test',
            'email' => 'admin.test@pkbm.test',
            'kata_sandi' => Hash::make('12345678'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $this->admin->assignRole('admin');

        $this->muridUser = Pengguna::create([
            'nama' => 'Murid Pintar',
            'nama_pengguna' => 'murid_test',
            'email' => 'murid.test@pkbm.test',
            'kata_sandi' => Hash::make('12345678'),
            'peran' => 'murid',
            'status' => 'aktif',
        ]);
        $this->muridUser->assignRole('murid');
    }

    public function test_asesor_login_berhasil_dialihkan_ke_dashboard_asesor(): void
    {
        $res = $this->post(route('auth.masuk.proses'), [
            'nama_pengguna' => 'asesor_test',
            'kata_sandi' => '12345678',
        ]);

        $res->assertRedirect(route('asesor.dashboard'));
    }

    public function test_asesor_bisa_mengakses_seluruh_halaman_verifikasi_read_only(): void
    {
        $this->actingAs($this->asesor);

        $this->get(route('asesor.dashboard'))->assertStatus(200);
        $this->get(route('asesor.butir'))->assertStatus(200);
        $this->get(route('asesor.kurikulum'))->assertStatus(200);
        $this->get(route('asesor.ptk_sarpras'))->assertStatus(200);
        $this->get(route('asesor.pengelolaan'))->assertStatus(200);
        $this->get(route('asesor.pembiayaan_penilaian'))->assertStatus(200);
        $this->get(route('asesor.cetak_audit'))->assertStatus(200);
        $this->get(route('asesor.profil'))->assertStatus(200);
    }

    public function test_asesor_diblokir_melakukan_mutasi_data_dan_mengakses_panel_admin(): void
    {
        $this->actingAs($this->asesor);

        $resMutasi = $this->post('/asesor/butir', ['catatan' => 'uji mutasi']);
        $this->assertContains($resMutasi->getStatusCode(), [403, 405]);
        $this->get(route('admin.dashboard'))->assertStatus(403);
    }

    public function test_peran_non_asesor_tidak_dapat_mengakses_portal_asesor(): void
    {
        $this->actingAs($this->muridUser);
        $this->get(route('asesor.dashboard'))->assertStatus(403);

        $this->actingAs($this->admin);
        $this->get(route('asesor.dashboard'))->assertStatus(403);
    }
}
