<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use App\Services\SsoService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controller Single Sign-On (SSO) Terpadu SIMPIKAT.
 * Menangani alur masuk (inbound) dari Presensi Pikat / Lapor Pikat
 * serta alur keluar (outbound) dari SIMPIKAT ke Presensi / Lapor.
 */
class SsoController extends Controller
{
    /**
     * Endpoint masuk SSO dari Presensi Pikat.
     * GET /sso/presensi?token=...
     */
    public function masukPresensi(Request $request, SsoService $ssoService): RedirectResponse
    {
        return $this->prosesMasukSso($request, $ssoService, 'Presensi Pikat');
    }

    /**
     * Endpoint masuk SSO dari Lapor Pikat.
     * GET /sso/lapor?token=...
     */
    public function masukLapor(Request $request, SsoService $ssoService): RedirectResponse
    {
        return $this->prosesMasukSso($request, $ssoService, 'Lapor Pikat');
    }

    /**
     * Endpoint alur keluar SSO menuju Presensi Pikat.
     * GET /sso/ke-presensi
     */
    public function kePresensi(Request $request, SsoService $ssoService): RedirectResponse
    {
        /** @var Pengguna $pengguna */
        $pengguna = Auth::user();

        try {
            $targetUrl = $ssoService->getOutboundUrl($pengguna, 'presensi');

            return redirect()->away($targetUrl);
        } catch (AuthorizationException $e) {
            $dashboardUrl = $ssoService->getDashboardUrl($pengguna);

            if ($pengguna->isMurid() && $pengguna->murid?->sedangDitangguhkanTagihan()) {
                return redirect()->route('murid.ditangguhkan')->with('error', $e->getMessage());
            }

            $pesan = $pengguna->isAsesor()
                ? 'Akun Asesor Akreditasi bersifat hanya lihat (read-only) dan tidak memiliki akses ke portal eksternal Presensi Pikat.'
                : 'Akses ke Presensi Pikat hanya diperuntukkan bagi Admin, Kepala Sekolah, Tutor, dan Murid. Pantau kehadiran anak langsung di menu SIMPIKAT.';

            return redirect()
                ->to($dashboardUrl)
                ->with('error', $pesan);
        }
    }

    /**
     * Endpoint alur keluar SSO menuju Lapor Pikat.
     * GET /sso/ke-lapor
     */
    public function keLapor(Request $request, SsoService $ssoService): RedirectResponse
    {
        /** @var Pengguna $pengguna */
        $pengguna = Auth::user();

        try {
            $targetUrl = $ssoService->getOutboundUrl($pengguna, 'lapor');

            return redirect()->away($targetUrl);
        } catch (AuthorizationException $e) {
            $dashboardUrl = $ssoService->getDashboardUrl($pengguna);

            if ($pengguna->isMurid() && $pengguna->murid?->sedangDitangguhkanTagihan()) {
                return redirect()->route('murid.ditangguhkan')->with('error', $e->getMessage());
            }

            return redirect()
                ->to($dashboardUrl)
                ->with('error', 'Peran Anda tidak memiliki izin akses ke portal Lapor Pikat.');
        }
    }

    /**
     * Proses autentikasi SSO masuk.
     */
    private function prosesMasukSso(Request $request, SsoService $ssoService, string $namaSumber): RedirectResponse
    {
        $token = (string) $request->query('token', '');
        if ($token === '') {
            return redirect()
                ->route('auth.masuk')
                ->with('error', "Token SSO {$namaSumber} tidak ditemukan.");
        }

        $identifier = $ssoService->verifyToken($token, 'sim');
        if (! $identifier) {
            return redirect()
                ->route('auth.masuk')
                ->with('error', "Sesi SSO {$namaSumber} tidak valid atau telah kedaluwarsa. Silakan login kembali.");
        }

        $pengguna = $ssoService->findPenggunaByIdentifier($identifier);
        if (! $pengguna) {
            return redirect()
                ->route('auth.masuk')
                ->with('error', "Akun pengguna dari {$namaSumber} ({$identifier}) tidak ditemukan atau tidak aktif di SIMPIKAT.");
        }

        if ($pengguna->isAsesor()) {
            return redirect()
                ->route('auth.masuk')
                ->with('error', 'Akun Asesor Akreditasi hanya dapat masuk langsung melalui portal resmi SIMPIKAT.');
        }

        // Login ke sesi Laravel
        Auth::login($pengguna, remember: true);

        // Regenerasi session ID untuk mencegah session fixation
        $request->session()->regenerate();

        $dashboardUrl = $ssoService->getDashboardUrl($pengguna);

        return redirect()
            ->to($dashboardUrl)
            ->with('sukses', "Berhasil masuk secara otomatis melalui SSO {$namaSumber}. Selamat datang, {$pengguna->nama}!");
    }
}
