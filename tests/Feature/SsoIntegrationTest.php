<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Pengguna;
use App\Services\SsoService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SsoIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected Pengguna $admin;
    protected Pengguna $kepalaSekolah;
    protected Pengguna $tutor;
    protected Pengguna $murid;
    protected Pengguna $orangTua;
    protected Pengguna $asesor;
    protected SsoService $ssoService;

    protected function setUp(): void
    {
        parent::setUp();

        config(['auth.sso.secret' => 'test-sso-secret-key-12345']);
        config(['auth.sso.ttl' => 120]);
        config(['auth.sso.presensi_base_url' => 'https://kehadiran.pkbmpikat.com']);
        config(['auth.sso.lapor_base_url' => 'https://lapor.pkbmpikat.com']);

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'kepala_sekolah', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'asesor', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'tutor', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'murid', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'orang_tua', 'guard_name' => 'web']);

        $this->admin = Pengguna::create([
            'nama'          => 'Admin SSO Test',
            'nama_pengguna' => 'admin_sso',
            'email'         => 'admin_sso@example.com',
            'kata_sandi'    => Hash::make('secret123'),
            'peran'         => 'admin',
            'status'        => 'aktif',
        ]);
        $this->admin->assignRole('admin');

        $this->kepalaSekolah = Pengguna::create([
            'nama'          => 'Kepsek SSO Test',
            'nama_pengguna' => 'kepsek_sso',
            'email'         => 'kepsek_sso@example.com',
            'kata_sandi'    => Hash::make('secret123'),
            'peran'         => 'kepala_sekolah',
            'status'        => 'aktif',
        ]);
        $this->kepalaSekolah->assignRole('kepala_sekolah');

        $this->tutor = Pengguna::create([
            'nama'          => 'Tutor SSO Test',
            'nama_pengguna' => 'tutor_sso',
            'email'         => 'tutor_sso@example.com',
            'kata_sandi'    => Hash::make('secret123'),
            'peran'         => 'tutor',
            'status'        => 'aktif',
        ]);
        $this->tutor->assignRole('tutor');

        $this->murid = Pengguna::create([
            'nama'          => 'Murid SSO Test',
            'nama_pengguna' => 'murid_sso',
            'email'         => 'murid_sso@example.com',
            'kata_sandi'    => Hash::make('secret123'),
            'peran'         => 'murid',
            'status'        => 'aktif',
        ]);
        $this->murid->assignRole('murid');

        $this->orangTua = Pengguna::create([
            'nama'          => 'Orang Tua SSO Test',
            'nama_pengguna' => 'orangtua_sso',
            'email'         => 'orangtua_sso@example.com',
            'kata_sandi'    => Hash::make('secret123'),
            'peran'         => 'orang_tua',
            'status'        => 'aktif',
        ]);
        $this->orangTua->assignRole('orang_tua');

        $this->asesor = Pengguna::create([
            'nama'          => 'Asesor SSO Test',
            'nama_pengguna' => 'asesor_sso',
            'email'         => 'asesor_sso@example.com',
            'kata_sandi'    => Hash::make('secret123'),
            'peran'         => 'asesor',
            'status'        => 'aktif',
        ]);
        $this->asesor->assignRole('asesor');

        $this->ssoService = new SsoService();
    }

    /**
     * Helper untuk membuat token masuk ke SIMPIKAT (app = 'sim').
     */
    private function createInboundToken(string $identifier, int $ttl = 120, string $targetApp = 'sim', ?string $nonce = null): string
    {
        $secret = (string) config('auth.sso.secret');
        $payload = [
            'identifier' => $identifier,
            'target_app' => $targetApp,
            'nonce'      => $nonce ?? bin2hex(random_bytes(8)),
            'exp'        => time() + $ttl,
        ];

        $encodedPayload = rtrim(strtr(base64_encode((string) json_encode($payload)), '+/', '-_'), '=');
        $signature = hash_hmac('sha256', $encodedPayload, $secret);

        return $encodedPayload . '.' . $signature;
    }

    public function test_inbound_sso_valid_token_authenticates_admin_and_redirects_to_admin_dashboard(): void
    {
        $token = $this->createInboundToken($this->admin->nama_pengguna);

        $response = $this->get(route('sso.presensi', ['token' => $token]));

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHas('sukses');
        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_inbound_sso_valid_token_authenticates_tutor_and_redirects_to_tutor_dashboard(): void
    {
        $token = $this->createInboundToken($this->tutor->nama_pengguna);

        $response = $this->get(route('sso.lapor', ['token' => $token]));

        $response->assertRedirect(route('tutor.dashboard'));
        $response->assertSessionHas('sukses');
        $this->assertAuthenticatedAs($this->tutor);
    }

    public function test_inbound_sso_valid_token_authenticates_murid_and_redirects_to_murid_dashboard(): void
    {
        $token = $this->createInboundToken($this->murid->nama_pengguna);

        $response = $this->get(route('sso.presensi', ['token' => $token]));

        $response->assertRedirect(route('murid.dashboard'));
        $response->assertSessionHas('sukses');
        $this->assertAuthenticatedAs($this->murid);
    }

    public function test_inbound_sso_expired_token_is_rejected(): void
    {
        // TTL -10 detik = kedaluwarsa
        $token = $this->createInboundToken($this->admin->nama_pengguna, -10);

        $response = $this->get(route('sso.presensi', ['token' => $token]));

        $response->assertRedirect(route('auth.masuk'));
        $response->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_inbound_sso_tampered_signature_is_rejected(): void
    {
        $token = $this->createInboundToken($this->admin->nama_pengguna);
        $tamperedToken = $token . 'tampered';

        $response = $this->get(route('sso.lapor', ['token' => $tamperedToken]));

        $response->assertRedirect(route('auth.masuk'));
        $response->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_inbound_sso_wrong_target_app_is_rejected(): void
    {
        // Token dibuat dengan target 'presensi' bukan 'sim'
        $token = $this->createInboundToken($this->admin->nama_pengguna, 120, 'presensi');

        $response = $this->get(route('sso.presensi', ['token' => $token]));

        $response->assertRedirect(route('auth.masuk'));
        $response->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_inbound_sso_missing_token_is_redirected_with_error(): void
    {
        $response = $this->get(route('sso.presensi'));

        $response->assertRedirect(route('auth.masuk'));
        $response->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_inbound_sso_inactive_user_is_rejected(): void
    {
        $inactiveUser = Pengguna::create([
            'nama'          => 'Inactive User',
            'nama_pengguna' => 'user_nonaktif',
            'email'         => 'inactive@example.com',
            'kata_sandi'    => Hash::make('secret123'),
            'peran'         => 'murid',
            'status'        => 'nonaktif',
        ]);

        $token = $this->createInboundToken($inactiveUser->nama_pengguna);

        $response = $this->get(route('sso.presensi', ['token' => $token]));

        $response->assertRedirect(route('auth.masuk'));
        $response->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_inbound_sso_replay_nonce_is_rejected_on_second_attempt(): void
    {
        $nonce = 'unique-nonce-123456';
        $token = $this->createInboundToken($this->admin->nama_pengguna, 120, 'sim', $nonce);

        // Percobaan 1: Sukses
        $res1 = $this->get(route('sso.presensi', ['token' => $token]));
        $res1->assertRedirect(route('admin.dashboard'));

        Auth::logout();

        // Percobaan 2 dengan token/nonce yang sama persis: Ditolak
        $res2 = $this->get(route('sso.presensi', ['token' => $token]));
        $res2->assertRedirect(route('auth.masuk'));
        $res2->assertSessionHas('error');
    }

    public function test_outbound_sso_authenticated_tutor_redirects_to_presensi_with_valid_token(): void
    {
        $this->actingAs($this->tutor);

        $response = $this->get(route('sso.ke-presensi'));

        $response->assertStatus(302);
        $targetUrl = $response->headers->get('Location');
        $this->assertNotNull($targetUrl);
        $this->assertStringStartsWith('https://kehadiran.pkbmpikat.com/sso/simpikat?token=', $targetUrl);

        // Ekstrak token dan verifikasi
        parse_str((string) parse_url($targetUrl, PHP_URL_QUERY), $queryParams);
        $this->assertArrayHasKey('token', $queryParams);

        $verifiedIdentifier = $this->ssoService->verifyToken($queryParams['token'], 'presensi');
        $this->assertEquals($this->tutor->nama_pengguna, $verifiedIdentifier);
    }

    public function test_outbound_sso_authenticated_admin_redirects_to_lapor_with_valid_token(): void
    {
        $this->actingAs($this->admin);

        $response = $this->get(route('sso.ke-lapor'));

        $response->assertStatus(302);
        $targetUrl = $response->headers->get('Location');
        $this->assertNotNull($targetUrl);
        $this->assertStringStartsWith('https://lapor.pkbmpikat.com/sso/simpikat?token=', $targetUrl);

        // Ekstrak token dan verifikasi
        parse_str((string) parse_url($targetUrl, PHP_URL_QUERY), $queryParams);
        $this->assertArrayHasKey('token', $queryParams);

        $verifiedIdentifier = $this->ssoService->verifyToken($queryParams['token'], 'lapor');
        $this->assertEquals($this->admin->nama_pengguna, $verifiedIdentifier);
    }

    public function test_outbound_sso_orang_tua_is_rejected_from_presensi_and_redirected_to_dashboard(): void
    {
        $this->actingAs($this->orangTua);

        $response = $this->get(route('sso.ke-presensi'));

        $response->assertRedirect(route('orangtua.dashboard'));
        $response->assertSessionHas('error');
    }

    public function test_outbound_sso_orang_tua_is_allowed_to_access_lapor(): void
    {
        $this->actingAs($this->orangTua);

        $response = $this->get(route('sso.ke-lapor'));

        $response->assertStatus(302);
        $targetUrl = $response->headers->get('Location');
        $this->assertNotNull($targetUrl);
        $this->assertStringStartsWith('https://lapor.pkbmpikat.com/sso/simpikat?token=', $targetUrl);
    }

    public function test_outbound_sso_asesor_is_rejected_from_presensi_and_lapor(): void
    {
        $this->actingAs($this->asesor);

        // Akses ke Presensi ditolak
        $resPresensi = $this->get(route('sso.ke-presensi'));
        $resPresensi->assertRedirect(route('asesor.dashboard'));
        $resPresensi->assertSessionHas('error');

        // Akses ke Lapor ditolak
        $resLapor = $this->get(route('sso.ke-lapor'));
        $resLapor->assertRedirect(route('asesor.dashboard'));
        $resLapor->assertSessionHas('error');
    }

    public function test_outbound_sso_guest_user_is_redirected_to_login(): void
    {
        $response = $this->get(route('sso.ke-presensi'));

        $response->assertRedirect(route('auth.masuk'));
    }

    public function test_outbound_sso_murid_token_includes_academic_package_and_class_payload(): void
    {
        // Hubungkan akun murid dengan Peserta Didik
        $pesertaDidik = \App\Models\PesertaDidik::create([
            'pengguna_id'        => $this->murid->id,
            'nomor_register'     => 'REG-2026-00001',
            'nomor_induk'        => 'IND-2026-001',
            'nisn'               => '0087654321',
            'nik'                => '3201234567890001',
            'nama_lengkap'       => 'Murid SSO Test',
            'jenis_kelamin'      => 'L',
            'tempat_lahir'       => 'Jakarta',
            'tanggal_lahir'      => '2008-01-01',
            'nomor_wa'           => '081234567890',
            'alamat_lengkap'     => 'Jl. Pendidikan No. 123',
            'program_pendidikan' => 'Paket C',
            'tingkat_kelas'      => '10',
            'status'             => 'aktif',
        ]);

        $token = $this->ssoService->generateToken($this->murid, 'presensi');
        [$encodedPayload] = explode('.', $token);
        
        $remainder = strlen($encodedPayload) % 4;
        if ($remainder) {
            $encodedPayload .= str_repeat('=', 4 - $remainder);
        }
        $payload = json_decode(base64_decode(strtr($encodedPayload, '-_', '+/')), true);

        $this->assertIsArray($payload);
        $this->assertArrayHasKey('akademik', $payload);
        $this->assertEquals('murid', $payload['akademik']['peran_akademik']);
        $this->assertEquals('Paket C', $payload['akademik']['program_pendidikan']);
        $this->assertEquals('10', $payload['akademik']['tingkat_kelas']);
        $this->assertEquals('Paket C Kelas 10', $payload['akademik']['rombel_nama']);
    }

    public function test_outbound_sso_tutor_token_includes_assigned_rombel_payload(): void
    {
        $tahunAjaran = \App\Models\TahunAjaran::create([
            'kode'       => '2025/2026-GANJIL',
            'nama'       => '2025/2026',
            'semester'   => 'ganjil',
            'is_aktif'   => true,
        ]);

        \App\Models\Rombel::create([
            'tahun_ajaran_id' => $tahunAjaran->id,
            'tutor_id'        => $this->tutor->id,
            'nama_rombel'     => 'Paket B Kelas 8',
            'program'         => 'Paket B',
            'tingkat'         => '8',
        ]);

        $token = $this->ssoService->generateToken($this->tutor, 'presensi');
        [$encodedPayload] = explode('.', $token);
        
        $remainder = strlen($encodedPayload) % 4;
        if ($remainder) {
            $encodedPayload .= str_repeat('=', 4 - $remainder);
        }
        $payload = json_decode(base64_decode(strtr($encodedPayload, '-_', '+/')), true);

        $this->assertIsArray($payload);
        $this->assertArrayHasKey('akademik', $payload);
        $this->assertEquals('tutor', $payload['akademik']['peran_akademik']);
        $this->assertCount(1, $payload['akademik']['daftar_rombel']);
        $this->assertEquals('Paket B Kelas 8', $payload['akademik']['daftar_rombel'][0]['nama_rombel']);
        $this->assertEquals('Paket B', $payload['akademik']['daftar_rombel'][0]['program']);
    }
}
