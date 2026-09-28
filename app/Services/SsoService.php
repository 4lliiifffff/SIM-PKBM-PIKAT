<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Pengguna;
use App\Models\PesertaDidik;
use Illuminate\Support\Facades\Log;

/**
 * Service Single Sign-On (SSO) Terpadu SIMPIKAT.
 * Menangani pembuatan token SSO keluar (outbound) dan verifikasi token SSO masuk (inbound)
 * berbasis One-Time HMAC-SHA256 Signed Token.
 */
class SsoService
{
    /**
     * Buat URL-safe signed SSO token untuk target aplikasi tertentu.
     *
     * @param  Pengguna  $pengguna  Akun pengguna sumber
     * @param  string    $targetApp Nama aplikasi tujuan ('presensi' atau 'lapor')
     * @param  int|null  $ttl       Masa berlaku token dalam detik (default dari config)
     * @return string
     */
    public function generateToken(Pengguna $pengguna, string $targetApp, ?int $ttl = null): string
    {
        $secret = (string) config('auth.sso.secret', config('app.key'));
        $ttlSeconds = $ttl ?? (int) config('auth.sso.ttl', 120);

        $payload = [
            'identifier' => $pengguna->nama_pengguna,
            'app'        => $targetApp,
            'nonce'      => bin2hex(random_bytes(8)),
            'exp'        => time() + $ttlSeconds,
        ];

        $encodedPayload = $this->base64UrlEncode((string) json_encode($payload));
        $signature = hash_hmac('sha256', $encodedPayload, $secret);

        return $encodedPayload . '.' . $signature;
    }

    /**
     * Verifikasi integritas tanda tangan kriptografis dan masa berlaku SSO token masuk.
     *
     * @param  string  $token        Signed token format payload.signature
     * @param  string  $expectedApp  Identitas aplikasi target penerima ('sim')
     * @return string|null           Identifier pengguna jika valid, null jika gagal/tampered/expired
     */
    public function verifyToken(string $token, string $expectedApp = 'sim'): ?string
    {
        $parts = explode('.', trim($token));
        if (count($parts) !== 2) {
            Log::warning('[SSO SIMPIKAT] Format token tidak valid.');
            return null;
        }

        [$encodedPayload, $signature] = $parts;
        $secret = (string) config('auth.sso.secret', config('app.key'));

        $expectedSignature = hash_hmac('sha256', $encodedPayload, $secret);
        if (!hash_equals($expectedSignature, $signature)) {
            Log::warning('[SSO SIMPIKAT] Tanda tangan HMAC tidak valid (kemungkinan manipulasi token).');
            return null;
        }

        $decodedJson = $this->base64UrlDecode($encodedPayload);
        if ($decodedJson === false) {
            Log::warning('[SSO SIMPIKAT] Payload gagal di-decode base64url.');
            return null;
        }

        $payload = json_decode($decodedJson, true);
        if (!is_array($payload)) {
            Log::warning('[SSO SIMPIKAT] Payload bukan JSON yang valid.');
            return null;
        }

        // Validasi waktu kedaluwarsa
        if (!isset($payload['exp']) || (int) $payload['exp'] < time()) {
            Log::warning('[SSO SIMPIKAT] Token SSO telah kedaluwarsa.', ['exp' => $payload['exp'] ?? null]);
            return null;
        }

        // Validasi target aplikasi (mencegah token reuse lintas aplikasi)
        if (!isset($payload['app']) || $payload['app'] !== $expectedApp) {
            Log::warning('[SSO SIMPIKAT] Target aplikasi tidak sesuai.', [
                'expected' => $expectedApp,
                'actual'   => $payload['app'] ?? null,
            ]);
            return null;
        }

        // Ambil identifier
        if (empty($payload['identifier']) || !is_string($payload['identifier'])) {
            Log::warning('[SSO SIMPIKAT] Identifier kosong dalam payload token.');
            return null;
        }

        return $payload['identifier'];
    }

    /**
     * Cari akun pengguna aktif berdasarkan identifier (nama_pengguna, email, NUPTK, NISN, dsb).
     *
     * @param  string  $identifier
     * @return Pengguna|null
     */
    public function findPenggunaByIdentifier(string $identifier): ?Pengguna
    {
        $identifier = trim($identifier);
        if ($identifier === '') {
            return null;
        }

        // 1. Cari langsung di tabel pengguna
        $pengguna = Pengguna::where('nama_pengguna', $identifier)
            ->orWhere('email', $identifier)
            ->orWhere('nomor_nuptk', $identifier)
            ->first();

        // 2. Jika tidak ditemukan, cari di tabel peserta didik
        if (!$pengguna) {
            $pesertaDidik = PesertaDidik::where('nisn', $identifier)
                ->orWhere('nik', $identifier)
                ->orWhere('nomor_induk', $identifier)
                ->orWhere('nomor_register', $identifier)
                ->first();

            if ($pesertaDidik && $pesertaDidik->pengguna_id) {
                $pengguna = Pengguna::find($pesertaDidik->pengguna_id);
            }
        }

        // Pastikan pengguna ditemukan dan statusnya aktif
        if ($pengguna && $pengguna->isAktif()) {
            return $pengguna;
        }

        if ($pengguna && !$pengguna->isAktif()) {
            Log::warning('[SSO SIMPIKAT] Akun ditemukan tetapi tidak aktif.', [
                'pengguna_id' => $pengguna->id,
                'status'      => $pengguna->status,
            ]);
        }

        return null;
    }

    /**
     * Bangun URL redirect SSO keluar lengkap beserta signed token.
     *
     * @param  Pengguna  $pengguna   Pengguna yang sedang login
     * @param  string    $targetApp  'presensi' atau 'lapor'
     * @return string
     */
    public function getOutboundUrl(Pengguna $pengguna, string $targetApp): string
    {
        $baseUrl = match ($targetApp) {
            'presensi' => config('auth.sso.presensi_base_url', 'https://kehadiran.pkbmpikat.com'),
            'lapor'    => config('auth.sso.lapor_base_url', 'https://lapor.pkbmpikat.com'),
            default    => throw new \InvalidArgumentException("Target aplikasi {$targetApp} tidak dikenali."),
        };

        $token = $this->generateToken($pengguna, $targetApp);
        $endpoint = rtrim((string) $baseUrl, '/') . '/sso/simpikat';

        return $endpoint . '?token=' . urlencode($token);
    }

    /**
     * Dapatkan URL Dashboard yang sesuai dengan peran pengguna.
     *
     * @param  Pengguna  $pengguna
     * @return string
     */
    public function getDashboardUrl(Pengguna $pengguna): string
    {
        if ($pengguna->isAdmin()) {
            return route('admin.dashboard');
        }

        if ($pengguna->isKepalaSekolah()) {
            return route('kepala_sekolah.dashboard');
        }

        if ($pengguna->isAsesor()) {
            return route('asesor.dashboard');
        }

        if ($pengguna->isTutor()) {
            return route('tutor.dashboard');
        }

        if ($pengguna->isMurid()) {
            return route('murid.dashboard');
        }

        if ($pengguna->isOrangTua()) {
            return route('orangtua.dashboard');
        }

        return route('beranda');
    }

    /**
     * Helper Base64 URL-safe Encode.
     */
    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    /**
     * Helper Base64 URL-safe Decode.
     */
    private function base64UrlDecode(string $data): string|false
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }

        return base64_decode(strtr($data, '-_', '+/'), true);
    }
}
