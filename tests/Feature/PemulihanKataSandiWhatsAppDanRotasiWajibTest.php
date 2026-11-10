<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Murid;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PemulihanKataSandiWhatsAppDanRotasiWajibTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'murid', 'guard_name' => 'web']);
    }

    /**
     * Pastikan halaman lupa kata sandi menampilkan instruksi WhatsApp dan tidak menyediakan input form email.
     */
    public function test_halaman_lupa_kata_sandi_menampilkan_alur_whatsapp_tanpa_form_email(): void
    {
        $response = $this->get(route('auth.lupa-kata-sandi'));

        $response->assertStatus(200);
        $response->assertSee('Pemulihan Kata Sandi');
        $response->assertSee('Hubungi Admin via WhatsApp');
        // Tidak boleh ada formulir pengiriman tautan email
        $response->assertDontSee('Kirim Tautan Reset Password');
        $response->assertDontSee('name="email"', false);
    }

    /**
     * Pastikan request POST ke lupa kata sandi atau legacy forgot-password dialihkan ke halaman WhatsApp.
     */
    public function test_request_post_lupa_kata_sandi_dialihkan_ke_instruksi_whatsapp(): void
    {
        $response = $this->post(route('auth.lupa-kata-sandi.proses'), [
            'email' => 'user@example.com',
        ]);

        $response->assertRedirect(route('auth.lupa-kata-sandi'));
    }

    /**
     * Pastikan Admin dapat mereset password pengguna, menandai wajib_ganti_password, dan mencatat log audit.
     */
    public function test_admin_dapat_mereset_kata_sandi_dengan_flag_wajib_ganti(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Administrator Utama',
            'nama_pengguna' => 'admin.test',
            'email' => 'admin.test@simpikat.sch.id',
            'kata_sandi' => Hash::make('Admin#12345'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $admin->assignRole('admin');

        $targetUser = Pengguna::create([
            'nama' => 'Budi Santoso',
            'nama_pengguna' => 'budi.santoso',
            'email' => 'budi@siswa.simpikat.sch.id',
            'kata_sandi' => Hash::make('Lama#12345'),
            'peran' => 'murid',
            'status' => 'aktif',
            'wajib_ganti_password' => false,
        ]);
        $targetUser->assignRole('murid');

        $response = $this->actingAs($admin)
            ->put(route('admin.pengguna.ganti_password', $targetUser), [
                'mode_reset' => 'otomatis',
            ]);

        $response->assertSessionHas('sukses');
        $response->assertSessionHas('kredensial_sementara_dibuat');

        $targetUser->refresh();
        $this->assertTrue((bool) $targetUser->wajib_ganti_password);

        // Periksa pencatatan Log Audit
        $this->assertDatabaseHas('log_audit', [
            'tindakan' => 'reset_password_pengguna',
            'modul' => 'manajemen_pengguna',
            'target_id' => $targetUser->id,
        ]);
    }

    /**
     * Pastikan pengguna dengan wajib_ganti_password dipaksa ke halaman ubah kata sandi wajib dan diblokir dari rute lain.
     */
    public function test_pengguna_dengan_wajib_ganti_password_terkunci_di_halaman_ganti_kata_sandi_wajib(): void
    {
        $user = Pengguna::create([
            'nama' => 'Siswa Belum Ganti',
            'nama_pengguna' => 'siswa.wajib',
            'email' => 'siswa.wajib@siswa.simpikat.sch.id',
            'kata_sandi' => Hash::make('Sementara#123'),
            'peran' => 'murid',
            'status' => 'aktif',
            'wajib_ganti_password' => true,
        ]);
        $user->assignRole('murid');

        // Coba akses dashboard murid
        $response = $this->actingAs($user)->get(route('murid.dashboard'));

        // Harus dicegat dan dialihkan ke formulir wajib ganti kata sandi
        $response->assertRedirect(route('auth.ganti-kata-sandi-wajib'));

        // Akses form ganti kata sandi wajib harus berhasil 200 OK
        $responseForm = $this->actingAs($user)->get(route('auth.ganti-kata-sandi-wajib'));
        $responseForm->assertStatus(200);
        $responseForm->assertSee('Pembaruan Kata Sandi Wajib');
    }

    /**
     * Pastikan proses pembaruan kata sandi wajib berhasil menghapus flag wajib_ganti_password.
     */
    public function test_proses_pembaruan_kata_sandi_wajib_berhasil_dan_membuka_akses_sistem(): void
    {
        $user = Pengguna::create([
            'nama' => 'Siswa Mau Ganti',
            'nama_pengguna' => 'siswa.mau.ganti',
            'email' => 'siswa.mauganti@siswa.simpikat.sch.id',
            'kata_sandi' => Hash::make('Sementara#123'),
            'peran' => 'murid',
            'status' => 'aktif',
            'wajib_ganti_password' => true,
        ]);
        $user->assignRole('murid');

        Murid::create([
            'pengguna_id' => $user->id,
            'nomor_register' => 'REG-2025-00099',
            'nomor_induk' => '25070099',
            'nisn' => '0097796799',
            'nama_lengkap' => 'Siswa Mau Ganti',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2007-07-15',
            'alamat_lengkap' => 'Jl. Buah Batu No. 99 Bandung',
            'nomor_wa' => '081234567099',
            'status_siswa' => 'aktif',
            'program_pendidikan' => 'Paket C',
        ]);

        $response = $this->actingAs($user)->post(route('auth.ganti-kata-sandi-wajib.proses'), [
            'kata_sandi_sekarang' => 'Sementara#123',
            'kata_sandi_baru' => 'SandiBaru#999',
            'kata_sandi_baru_confirmation' => 'SandiBaru#999',
        ]);

        $response->assertRedirect(route('murid.dashboard'));
        $response->assertSessionHas('sukses');

        $user->refresh();
        $this->assertFalse((bool) $user->wajib_ganti_password);
        $this->assertTrue(Hash::check('SandiBaru#999', $user->kata_sandi));

        // Sekarang pengguna dapat mengakses dashboard tanpa dicegat
        $responseDashboard = $this->actingAs($user)->get(route('murid.dashboard'));
        $responseDashboard->assertStatus(200);
    }
}
