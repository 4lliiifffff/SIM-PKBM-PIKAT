<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Pengguna;
use App\Models\Murid;
use App\Models\Rombel;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Service Single Sign-On (SSO) Terpadu SIMPIKAT.
 * Menangani pembuatan token SSO keluar (outbound) dan verifikasi token SSO masuk (inbound)
 * berbasis One-Time HMAC-SHA256 Signed Token dengan pengamanan peran ketat dan proteksi Anti-Replay.
 */
class SsoService
{
    /**
     * Pemetaan peran yang diizinkan untuk setiap aplikasi satelit ekosistem.
     */
    protected array $daftarPeranDiizinkan = [
        'presensi' => ['admin', 'kepala_sekolah', 'tutor', 'murid', 'peserta_didik'],
        'lapor' => ['admin', 'kepala_sekolah', 'tutor', 'murid', 'peserta_didik', 'orang_tua'],
    ];

    /**
     * Periksa apakah pengguna memiliki hak akses ke aplikasi target tertentu.
     *
     * @param  Pengguna  $pengguna  Pengguna yang akan diperiksa
     * @param  string  $targetApp  'presensi' atau 'lapor'
     */
    public function canAccessApp(Pengguna $pengguna, string $targetApp): bool
    {
        $targetApp = strtolower(trim($targetApp));
        if (! isset($this->daftarPeranDiizinkan[$targetApp])) {
            return false;
        }

        // Murid yang sedang ditangguhkan akibat tunggakan 1 semester dilarang keluar via SSO
        if ($pengguna->isMurid() && $pengguna->murid?->sedangDitangguhkanTagihan()) {
            return false;
        }

        $peranPengguna = strtolower((string) ($pengguna->peran ?? ''));

        return in_array($peranPengguna, $this->daftarPeranDiizinkan[$targetApp], true);
    }

    /**
     * Buat URL-safe signed SSO token untuk target aplikasi tertentu dengan payload lengkap.
     *
     * @param  Pengguna  $pengguna  Akun pengguna sumber
     * @param  string  $targetApp  Nama aplikasi tujuan ('presensi' atau 'lapor')
     * @param  int|null  $ttl  Masa berlaku token dalam detik (default dari config)
     *
     * @throws AuthorizationException
     */
    public function generateToken(Pengguna $pengguna, string $targetApp, ?int $ttl = null): string
    {
        if ($pengguna->isMurid() && $pengguna->murid?->sedangDitangguhkanTagihan()) {
            throw new AuthorizationException('Akses akun belajar Anda sedang ditangguhkan sementara akibat tunggakan tagihan 1 semester.');
        }

        if (! $this->canAccessApp($pengguna, $targetApp)) {
            throw new AuthorizationException("Peran {$pengguna->label_peran} tidak memiliki izin akses ke aplikasi {$targetApp}.");
        }

        $secret = (string) config('auth.sso.secret', config('app.key'));
        $ttlSeconds = $ttl ?? (int) config('auth.sso.ttl', 120);

        // Ambil nomor identitas unik (NUPTK / NIP untuk pendidik/tendik, NISN / Nomor Induk untuk murid)
        $identitasNomor = $pengguna->nomor_nuptk
            ?? $pengguna->murid?->nisn
            ?? $pengguna->murid?->nomor_induk
            ?? null;

        $akademik = $this->getAcademicPayload($pengguna);

        $payload = [
            'identifier' => $pengguna->nama_pengguna,
            'nama' => $pengguna->nama,
            'email' => $pengguna->email,
            'peran' => $pengguna->peran,
            'peran_label' => $pengguna->label_peran,
            'identitas_nomor' => $identitasNomor,
            'akademik' => $akademik,
            'target_app' => $targetApp,
            'app' => $targetApp,
            'nonce' => bin2hex(random_bytes(8)),
            'iat' => time(),
            'exp' => time() + $ttlSeconds,
        ];

        $encodedPayload = $this->base64UrlEncode((string) json_encode($payload));
        $signature = hash_hmac('sha256', $encodedPayload, $secret);

        return $encodedPayload.'.'.$signature;
    }

    /**
     * Susun metadata akademik pengguna (paket pendidikan, tingkat kelas, rombel, tahun ajaran) untuk SSO.
     */
    public function getAcademicPayload(Pengguna $pengguna): ?array
    {
        if ($pengguna->isMurid()) {
            $murid = $pengguna->murid;
            if (! $murid && ! empty($pengguna->email)) {
                $murid = Murid::where('pengguna_id', $pengguna->id)
                    ->orWhere('email', $pengguna->email)
                    ->first();
            }

            // Gunakan SSOT rombelAktif() agar format program panjang (mis. "Paket C (Setara SMA)") tetap terpetakan
            $rombel = $murid?->rombelAktif();
            $raporTerakhir = $murid?->raporAkademik()
                ->latest('id')
                ->with('tahunAjaran')
                ->first();
            $tahunAjaran = $raporTerakhir?->tahunAjaran ?? $rombel?->tahunAjaran;

            $program = $murid?->program_pendidikan
                ? Murid::normalisasiProgramDasar($murid->program_pendidikan)
                : 'Kesetaraan';
            $tingkat = (string) ($murid?->tingkat_kelas ?? '');
            $namaRombel = $rombel?->nama_rombel ?? trim("{$program} Kelas {$tingkat}");

            return [
                'peran_akademik' => 'murid',
                'program_pendidikan' => $program,
                'tingkat_kelas' => $tingkat,
                'rombel_id' => $rombel?->id,
                'rombel_nama' => $namaRombel,
                'tahun_ajaran' => $tahunAjaran?->nama,
                'semester' => $tahunAjaran?->semester,
            ];
        }

        if ($pengguna->isTutor()) {
            $ruangLingkupTutor = app(\App\Services\Akademik\LayananRuangLingkupTutor::class);
            $semuaRombelIds = $ruangLingkupTutor->rombelDiampuIds($pengguna);

            $mapelPerRombel = \Illuminate\Support\Facades\DB::table('rombel_mata_pelajaran')
                ->join('mata_pelajaran', 'mata_pelajaran.id', '=', 'rombel_mata_pelajaran.mata_pelajaran_id')
                ->where('rombel_mata_pelajaran.tutor_id', $pengguna->id)
                ->select('rombel_mata_pelajaran.rombel_id', 'mata_pelajaran.nama_mapel')
                ->get()
                ->groupBy('rombel_id')
                ->map(fn ($items) => $items->pluck('nama_mapel')->unique()->values()->all());

            $daftarRombel = $semuaRombelIds->isNotEmpty()
                ? Rombel::whereIn('id', $semuaRombelIds)
                    ->with('tahunAjaran')
                    ->orderBy('program')
                    ->orderBy('tingkat')
                    ->get()
                    ->map(fn (Rombel $r) => [
                        'id' => $r->id,
                        'nama_rombel' => $r->nama_rombel,
                        'program' => $r->program,
                        'tingkat' => $r->tingkat,
                        'tahun_ajaran' => $r->tahunAjaran?->nama,
                        'sebagai_wali' => (int) $r->tutor_id === (int) $pengguna->id,
                        'daftar_mapel' => $mapelPerRombel->get($r->id, []),
                    ])
                    ->values()
                    ->toArray()
                : [];

            return [
                'peran_akademik' => 'tutor',
                'daftar_rombel' => $daftarRombel,
            ];
        }

        if ($pengguna->isOrangTua()) {
            $daftarAnak = Murid::where('wali_id', $pengguna->id)
                ->with('rombel')
                ->get()
                ->map(fn (Murid $m) => [
                    'id' => $m->id,
                    'nama_lengkap' => $m->nama_lengkap,
                    'nisn' => $m->nisn,
                    'nomor_register' => $m->nomor_register,
                    'program_pendidikan' => $m->program_pendidikan,
                    'tingkat_kelas' => $m->tingkat_kelas,
                    'rombel_nama' => $m->rombelAktif()?->nama_rombel,
                ])
                ->values()
                ->toArray();

            return [
                'peran_akademik' => 'orang_tua',
                'daftar_anak' => $daftarAnak,
            ];
        }

        return null;
    }

    /**
     * Verifikasi integritas tanda tangan kriptografis, masa berlaku, dan pencegahan replay token.
     *
     * @param  string  $token  Signed token format payload.signature
     * @param  string  $expectedApp  Identitas aplikasi target penerima ('sim')
     * @return string|null Identifier pengguna jika valid, null jika gagal/tampered/expired/replayed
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
        if (! hash_equals($expectedSignature, $signature)) {
            Log::warning('[SSO SIMPIKAT] Tanda tangan HMAC tidak valid (kemungkinan manipulasi token).');

            return null;
        }

        $decodedJson = $this->base64UrlDecode($encodedPayload);
        if ($decodedJson === false) {
            Log::warning('[SSO SIMPIKAT] Payload gagal di-decode base64url.');

            return null;
        }

        $payload = json_decode($decodedJson, true);
        if (! is_array($payload)) {
            Log::warning('[SSO SIMPIKAT] Payload bukan JSON yang valid.');

            return null;
        }

        // Validasi waktu kedaluwarsa
        if (! isset($payload['exp']) || (int) $payload['exp'] < time()) {
            Log::warning('[SSO SIMPIKAT] Token SSO telah kedaluwarsa.', ['exp' => $payload['exp'] ?? null]);

            return null;
        }

        // Validasi target aplikasi (mencegah token reuse lintas aplikasi)
        $targetApp = $payload['target_app'] ?? $payload['app'] ?? null;
        if ($targetApp !== $expectedApp) {
            Log::warning('[SSO SIMPIKAT] Target aplikasi tidak sesuai.', [
                'expected' => $expectedApp,
                'actual' => $targetApp,
            ]);

            return null;
        }

        // Proteksi Anti-Replay: Nonce tracking berbasis cache
        if (! empty($payload['nonce']) && is_string($payload['nonce'])) {
            $nonceKey = "sso_used_nonce_{$payload['nonce']}";
            if (Cache::has($nonceKey)) {
                Log::warning('[SSO SIMPIKAT] Token nonce sudah pernah digunakan (Replay attack dicegah).', [
                    'nonce' => $payload['nonce'],
                ]);

                return null;
            }

            // Catat nonce ke cache sampai masa exp token berakhir
            $remainingTtl = max(1, (int) $payload['exp'] - time());
            Cache::put($nonceKey, true, $remainingTtl);
        }

        // Ambil identifier
        if (empty($payload['identifier']) || ! is_string($payload['identifier'])) {
            Log::warning('[SSO SIMPIKAT] Identifier kosong dalam payload token.');

            return null;
        }

        return $payload['identifier'];
    }

    /**
     * Cari akun pengguna aktif berdasarkan identifier (nama_pengguna, email, NUPTK, NISN, dsb).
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

        // 2. Jika tidak ditemukan, cari di data murid
        if (! $pengguna) {
            $murid = Murid::where('nisn', $identifier)
                ->orWhere('nik', $identifier)
                ->orWhere('nomor_induk', $identifier)
                ->orWhere('nomor_register', $identifier)
                ->first();

            if ($murid && $murid->pengguna_id) {
                $pengguna = Pengguna::find($murid->pengguna_id);
            }
        }

        // Pastikan pengguna ditemukan dan statusnya aktif
        if ($pengguna && $pengguna->isAktif()) {
            return $pengguna;
        }

        if ($pengguna && ! $pengguna->isAktif()) {
            Log::warning('[SSO SIMPIKAT] Akun ditemukan tetapi tidak aktif.', [
                'pengguna_id' => $pengguna->id,
                'status' => $pengguna->status,
            ]);
        }

        return null;
    }

    /**
     * Bangun URL redirect SSO keluar lengkap beserta signed token.
     *
     * @param  Pengguna  $pengguna  Pengguna yang sedang login
     * @param  string  $targetApp  'presensi' atau 'lapor'
     *
     * @throws AuthorizationException
     */
    public function getOutboundUrl(Pengguna $pengguna, string $targetApp): string
    {
        if ($pengguna->isMurid() && $pengguna->murid?->sedangDitangguhkanTagihan()) {
            throw new AuthorizationException('Akses akun belajar Anda sedang ditangguhkan sementara akibat tunggakan tagihan 1 semester.');
        }

        if (! $this->canAccessApp($pengguna, $targetApp)) {
            throw new AuthorizationException("Peran {$pengguna->label_peran} tidak diizinkan mengakses aplikasi {$targetApp}.");
        }

        $baseUrl = match ($targetApp) {
            'presensi' => config('auth.sso.presensi_base_url', 'https://kehadiran.pkbmpikat.com'),
            'lapor' => config('auth.sso.lapor_base_url', 'https://lapor.pkbmpikat.com'),
            default => throw new \InvalidArgumentException("Target aplikasi {$targetApp} tidak dikenali."),
        };

        $token = $this->generateToken($pengguna, $targetApp);
        $endpoint = rtrim((string) $baseUrl, '/').'/sso/simpikat';

        return $endpoint.'?token='.urlencode($token);
    }

    /**
     * Dapatkan URL Dashboard yang sesuai dengan peran pengguna.
     */
    public function getDashboardUrl(Pengguna $pengguna): string
    {
        if ($pengguna->isAdmin()) {
            return route('admin.dashboard');
        }

        if ($pengguna->isKepalaSekolah()) {
            return route('kepala_sekolah.dashboard');
        }

        if ($pengguna->isTutor()) {
            return route('tutor.dashboard');
        }

        if ($pengguna->isMurid()) {
            if ($pengguna->murid?->sedangDitangguhkanTagihan()) {
                return route('murid.ditangguhkan');
            }

            return route('murid.dashboard');
        }

        if ($pengguna->isOrangTua()) {
            return route('orangtua.dashboard');
        }

        if ($pengguna->isAsesor()) {
            return route('asesor.dashboard');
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
