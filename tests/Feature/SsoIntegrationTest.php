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
    protected Pengguna $tutor;
    protected Pengguna $siswa;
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

        $this->tutor = Pengguna::create([
            'nama'          => 'Tutor SSO Test',
            'nama_pengguna' => 'tutor_sso',
            'email'         => 'tutor_sso@example.com',
            'kata_sandi'    => Hash::make('secret123'),
            'peran'         => 'tutor',
            'status'        => 'aktif',
        ]);
        $this->tutor->assignRole('tutor');

        $this->siswa = Pengguna::create([
            'nama'          => 'Siswa SSO Test',
            'nama_pengguna' => 'siswa_sso',
            'email'         => 'siswa_sso@example.com',
            'kata_sandi'    => Hash::make('secret123'),
            'peran'         => 'murid',
            'status'        => 'aktif',
        ]);
        $this->siswa->assignRole('murid');

        $this->ssoService = new SsoService();
    }

    /**
     * Helper untuk membuat token masuk ke SIMPIKAT (app = 'sim').
     */
    private function createInboundToken(string $identifier, int $ttl = 120, string $targetApp = 'sim'): string
    {
        $secret = (string) config('auth.sso.secret');
        $payload = [
            'identifier' => $identifier,
            'app'        => $targetApp,
            'nonce'      => bin2hex(random_bytes(8)),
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

    public function test_inbound_sso_valid_token_authenticates_siswa_and_redirects_to_siswa_dashboard(): void
    {
        $token = $this->createInboundToken($this->siswa->nama_pengguna);

        $response = $this->get(route('sso.presensi', ['token' => $token]));

        $response->assertRedirect(route('murid.dashboard'));
        $response->assertSessionHas('sukses');
        $this->assertAuthenticatedAs($this->siswa);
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

    public function test_outbound_sso_authenticated_user_redirects_to_presensi_with_valid_token(): void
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

    public function test_outbound_sso_authenticated_user_redirects_to_lapor_with_valid_token(): void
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

    public function test_outbound_sso_guest_user_is_redirected_to_login(): void
    {
        $response = $this->get(route('sso.ke-presensi'));

        $response->assertRedirect(route('auth.masuk'));
    }
}
