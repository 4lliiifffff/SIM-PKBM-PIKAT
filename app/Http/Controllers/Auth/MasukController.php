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
 * Controller autentikasi — login dan logout pengguna.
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

        return redirect()->intended($this->getDashboardUrl(Auth::user()));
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
     * Dapatkan URL dashboard berdasarkan peran pengguna.
     */
    private function getDashboardUrl($pengguna): string
    {
        if ($pengguna->isSuperAdmin() || $pengguna->isAdmin()) {
            return route('admin.dashboard');
        }

        if ($pengguna->isTutor()) {
            return route('tutor.dashboard');
        }

        if ($pengguna->isPesertaDidik()) {
            return route('siswa.dashboard');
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
