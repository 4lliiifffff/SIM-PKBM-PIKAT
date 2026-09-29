# Panduan Integrasi Single Sign-On (SSO) Ekosistem PKBM Pintar Berbakat
> **SIMPIKAT (Identity Provider) -> Presensi Pikat & Lapor Pikat (Service Providers)**

---

## 1. Ringkasan Protokol & Konfigurasi Lingkungan

Autentikasi SSO menggunakan signed token **HMAC-SHA256** URL-Safe dengan masa berlaku (*TTL*) 120 detik.

### Konfigurasi `.env` Bersama (*Shared Secret*):
```env
# Kunci rahasia bersama (wajib sama persis di SIMPIKAT, Presensi Pikat, dan Lapor Pikat)
SIMPIKAT_SSO_SECRET=kunci-rahasia-sso-pkbm-pikat-2026-sangat-aman
SIMPIKAT_SSO_TTL=120

# URL Basis Aplikasi
SIMPIKAT_BASE_URL=https://sim.pkbmpikat.com
PRESENSI_BASE_URL=https://kehadiran.pkbmpikat.com
LAPOR_BASE_URL=https://lapor.pkbmpikat.com
```

---

## 2. Struktur Payload Token SSO Keluar dari SIMPIKAT

Token dikirim via parameter query URL: `https://[aplikasi-target]/sso/simpikat?token=[PAYLOAD_BASE64URL].[SIGNATURE_HMAC]`

Saat di-decode, payload berisi data profil lengkap:
```json
{
  "identifier": "budi_santoso",
  "nama": "Budi Santoso, S.Pd.",
  "email": "budi@pkbmpikat.sch.id",
  "peran": "tutor",
  "peran_label": "Tutor / Tenaga Pendidik",
  "identitas_nomor": "198801012020121001",
  "target_app": "presensi",
  "nonce": "a7b8c9d0e1f23456",
  "iat": 1759100000,
  "exp": 1759100120
}
```

---

## 3. Matriks Otorisasi Peran Resmi

| Peran SIMPIKAT | Boleh Masuk PRESENSI PIKAT? | Boleh Masuk LAPOR PIKAT? | Tindakan pada Aplikasi Satelit |
| :--- | :---: | :---: | :--- |
| `admin` | **Ya** | **Ya** | Login sebagai Administrator / Helpdesk |
| `kepala_sekolah` | **Ya** | **Ya** | Login sebagai Pimpinan / Approval Cuti / Monitoring Laporan |
| `tutor` | **Ya** | **Ya** | Login sebagai Pendidik / Presensi Kelas / Pelapor KBM |
| `murid` | **Ya** | **Ya** | Login sebagai Siswa / Presensi Belajar / Pelapor Aspirasi |
| `orang_tua` | **DIBLOKIR** | **Ya** | Login sebagai Wali Murid / Pelapor Pengaduan |
| `asesor` | **DIBLOKIR** | **DIBLOKIR** | Ditolak otomatis oleh Security Guard SIMPIKAT |

---

## 4. Contoh Kode Endpoint Penerima di Presensi Pikat & Lapor Pikat (Laravel)

Buat route di `routes/web.php` aplikasi satelit:
```php
Route::get('/sso/simpikat', [App\Http\Controllers\SsoConsumerController::class, 'handleSsoLogin'])->name('sso.consumer');
```

Implementasi Controller `app/Http/Controllers/SsoConsumerController.php`:
```php
<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SsoConsumerController extends Controller
{
    public function handleSsoLogin(Request $request)
    {
        $token = (string) $request->query('token', '');
        if ($token === '') {
            return redirect('/login')->with('error', 'Token SSO tidak ditemukan.');
        }

        $parts = explode('.', trim($token));
        if (count($parts) !== 2) {
            return redirect('/login')->with('error', 'Format token SSO tidak valid.');
        }

        [$encodedPayload, $signature] = $parts;
        $secret = config('services.simpikat.sso_secret', env('SIMPIKAT_SSO_SECRET'));

        // 1. Verifikasi Signature HMAC-SHA256
        $expectedSignature = hash_hmac('sha256', $encodedPayload, (string) $secret);
        if (!hash_equals($expectedSignature, $signature)) {
            return redirect('/login')->with('error', 'Tanda tangan token SSO tidak valid.');
        }

        // 2. Decode Base64URL Payload
        $remainder = strlen($encodedPayload) % 4;
        if ($remainder) {
            $encodedPayload .= str_repeat('=', 4 - $remainder);
        }
        $json = base64_decode(strtr($encodedPayload, '-_', '+/'), true);
        $payload = json_decode((string) $json, true);

        if (!is_array($payload)) {
            return redirect('/login')->with('error', 'Payload token rusak.');
        }

        // 3. Validasi Kedaluwarsa
        if (!isset($payload['exp']) || $payload['exp'] < time()) {
            return redirect('/login')->with('error', 'Token SSO telah kedaluwarsa.');
        }

        // 4. Validasi Target Aplikasi (presensi atau lapor)
        $expectedTargetApp = config('app.sso_target_name', 'presensi'); // atau 'lapor'
        if (($payload['target_app'] ?? '') !== $expectedTargetApp) {
            return redirect('/login')->with('error', 'Target aplikasi token tidak sesuai.');
        }

        // 5. Proteksi Anti-Replay Nonce
        $nonce = $payload['nonce'] ?? null;
        if ($nonce) {
            $nonceKey = "sso_used_nonce_{$nonce}";
            if (Cache::has($nonceKey)) {
                return redirect('/login')->with('error', 'Token SSO sudah pernah digunakan.');
            }
            Cache::put($nonceKey, true, max(1, $payload['exp'] - time()));
        }

        // 6. Just-In-Time User Provisioning / Login
        $user = User::where('username', $payload['identifier'])
            ->orWhere('email', $payload['email'])
            ->first();

        if (!$user) {
            $user = User::create([
                'name'     => $payload['nama'],
                'username' => $payload['identifier'],
                'email'    => $payload['email'],
                'role'     => $payload['peran'],
                'password' => Hash::make(Str::random(32)),
            ]);
        } else {
            // Sinkronkan data terbaru dari SIMPIKAT
            $user->update([
                'name' => $payload['nama'],
                'role' => $payload['peran'],
            ]);
        }

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return redirect('/dashboard')->with('success', "Selamat datang, {$user->name}!");
    }
}
```
