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
PRESENSI_BASE_URL=https://kehadiran.pkbmpikat.com
LAPOR_BASE_URL=https://lapor.pkbmpikat.com
```

---

## 2. Struktur Payload Token SSO Keluar dari SIMPIKAT

Token dikirim via parameter query URL: `https://[aplikasi-target]/sso/simpikat?token=[PAYLOAD_BASE64URL].[SIGNATURE_HMAC]`

### A. Contoh Payload Siswa / Warga Belajar (Lengkap dengan Paket & Kelas):
```json
{
  "identifier": "santoso_c10",
  "nama": "Santoso Pratama",
  "email": "santoso@siswa.pkbmpikat.sch.id",
  "peran": "murid",
  "peran_label": "Murid",
  "identitas_nomor": "0081234567",
  "akademik": {
    "peran_akademik": "murid",
    "program_pendidikan": "Paket C",
    "tingkat_kelas": "10",
    "rombel_id": 4,
    "rombel_nama": "Paket C Kelas 10",
    "tahun_ajaran": "2025/2026",
    "semester": "ganjil"
  },
  "target_app": "presensi",
  "app": "presensi",
  "nonce": "e3b0c44298fc1c14",
  "iat": 1759230000,
  "exp": 1759230120
}
```

### B. Contoh Payload Tutor / Tenaga Pendidik (Lengkap dengan Daftar Rombel):
```json
{
  "identifier": "budi_santoso",
  "nama": "Budi Santoso, S.Pd.",
  "email": "budi@pkbmpikat.sch.id",
  "peran": "tutor",
  "peran_label": "Tutor",
  "identitas_nomor": "198801012020121001",
  "akademik": {
    "peran_akademik": "tutor",
    "daftar_rombel": [
      {
        "id": 4,
        "nama_rombel": "Paket C Kelas 10",
        "program": "Paket C",
        "tingkat": "10",
        "tahun_ajaran": "2025/2026"
      }
    ]
  },
  "target_app": "presensi",
  "app": "presensi",
  "nonce": "a7b8c9d0e1f23456",
  "iat": 1759230000,
  "exp": 1759230120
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

## 4. Contoh Kode Endpoint Penerima di Presensi Pikat (`kehadiran.pkbmpikat.com`)

Buat route di `routes/web.php` aplikasi Presensi:
```php
Route::get('/sso/simpikat', [App\Http\Controllers\SsoConsumerController::class, 'handleSsoLogin'])->name('sso.consumer');
```

Implementasi Controller `app/Http/Controllers/SsoConsumerController.php`:
```php
<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kelas;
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
        $expectedTargetApp = config('app.sso_target_name', 'presensi');
        if (($payload['target_app'] ?? $payload['app'] ?? '') !== $expectedTargetApp) {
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

        // 6. Just-In-Time User Provisioning / Sinkronisasi Akun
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
            $user->update([
                'name' => $payload['nama'],
                'role' => $payload['peran'],
            ]);
        }

        // 7. Sinkronisasi Otomatis Paket & Kelas untuk Murid
        if (!empty($payload['akademik']) && in_array($payload['peran'], ['murid', 'peserta_didik'])) {
            $akademik = $payload['akademik'];

            if (class_exists(Kelas::class) && !empty($akademik['rombel_nama'])) {
                // Temukan atau buat Rombel / Kelas di database Presensi
                $kelas = Kelas::firstOrCreate(
                    [
                        'nama_kelas' => $akademik['rombel_nama'],
                    ],
                    [
                        'paket'   => $akademik['program_pendidikan'] ?? 'Kesetaraan',
                        'tingkat' => $akademik['tingkat_kelas'] ?? '10',
                        'periode' => $akademik['tahun_ajaran'] ?? null,
                    ]
                );

                // Tautkan user ke kelas yang bersangkutan
                $user->update([
                    'kelas_id'           => $kelas->id,
                    'program_pendidikan' => $akademik['program_pendidikan'] ?? null,
                    'tingkat_kelas'      => $akademik['tingkat_kelas'] ?? null,
                ]);
            }
        }

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return redirect('/dashboard')->with('success', "Selamat datang, {$user->name}!");
    }
}
```
