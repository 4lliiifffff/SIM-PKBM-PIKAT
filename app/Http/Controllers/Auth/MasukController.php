<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Controller autentikasi - login dan logout pengguna.
 * Menggunakan guard 'web' dengan model Pengguna dan field nama_pengguna.
 */
class MasukController extends Controller
{
    /**
     * Tampilkan halaman login.
     * Jika sudah login, redirect ke dashboard sesuai peran.
     */
    public function index(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectSesuaiPeran(Auth::user());
        }

        return view('auth.masuk');
    }

    /**
     * Proses login pengguna.
     */
    public function proses(Request $request): RedirectResponse
    {
        $request->validate([
            'nama_pengguna' => ['required', 'string'],
            'kata_sandi'    => ['required', 'string'],
        ], [
            'nama_pengguna.required' => 'Username atau email wajib diisi.',
            'kata_sandi.required'    => 'Kata sandi wajib diisi.',
        ]);

        // Tentukan apakah input adalah email atau nama_pengguna
        $fieldLogin = filter_var($request->nama_pengguna, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'nama_pengguna';

        $kredensial = [
            $fieldLogin => $request->nama_pengguna,
            'password'   => $request->kata_sandi,
        ];

        if (!Auth::attempt($kredensial, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'nama_pengguna' => 'Username/email atau kata sandi tidak cocok.',
            ]);
        }

        // Cek status akun aktif
        if (!Auth::user()->isAktif()) {
            Auth::logout();
            throw ValidationException::withMessages([
                'nama_pengguna' => 'Akun Anda ' . Auth::user()->status . '. Hubungi Admin untuk informasi lebih lanjut.',
            ]);
        }

        $request->session()->regenerate();

        $targetUrl = $this->getIntendedUrlValidUntukPeran(Auth::user());

        return redirect()->to($targetUrl);
    }

    /**
     * Logout pengguna.
     */
    public function keluar(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('beranda')
            ->with('sukses', 'Anda telah berhasil keluar dari portal.');
    }

    /**
     * Redirect ke dashboard sesuai peran pengguna.
     */
    private function redirectSesuaiPeran($pengguna): RedirectResponse
    {
        return redirect()->to($this->getDashboardUrl($pengguna));
    }

    /**
     * Dapatkan URL tujuan yang valid sesuai peran pengguna.
     * Mencegah pengalihan intended URL dari peran lain (misal: guest ke /admin lalu login sebagai Orang Tua).
     */
    private function getIntendedUrlValidUntukPeran($pengguna): string
    {
        $dashboardUrl = $this->getDashboardUrl($pengguna);
        $intendedUrl = session()->get('url.intended');

        if (!$intendedUrl) {
            return $dashboardUrl;
        }

        // Hapus session intended agar tidak tertinggal untuk sesi berikutnya
        session()->forget('url.intended');

        $path = parse_url($intendedUrl, PHP_URL_PATH) ?? '';

        // Jika intended URL adalah area admin, hanya izinkan Admin
        if (str_starts_with($path, '/admin') && !$pengguna->isAdmin()) {
            return $dashboardUrl;
        }

        // Jika intended URL adalah area kepala sekolah
        if (str_starts_with($path, '/kepala-sekolah') && !$pengguna->isKepalaSekolah()) {
            return $dashboardUrl;
        }

        // Jika intended URL adalah area tutor, hanya izinkan Tutor
        if (str_starts_with($path, '/tutor') && !$pengguna->isTutor()) {
            return $dashboardUrl;
        }

        // Jika intended URL adalah area murid / siswa, hanya izinkan Murid
        if ((str_starts_with($path, '/murid') || str_starts_with($path, '/siswa')) && !$pengguna->isMurid()) {
            return $dashboardUrl;
        }

        // Jika intended URL adalah area orang tua, hanya izinkan Orang Tua
        if (str_starts_with($path, '/orang-tua') && !$pengguna->isOrangTua()) {
            return $dashboardUrl;
        }

        // Jika intended URL adalah area asesor, hanya izinkan Asesor
        if (str_starts_with($path, '/asesor') && !$pengguna->isAsesor()) {
            return $dashboardUrl;
        }

        return $intendedUrl;
    }

    /**
     * Dapatkan URL dashboard berdasarkan peran pengguna.
     */
    private function getDashboardUrl($pengguna): string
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
}
