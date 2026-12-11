<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use App\Models\Murid;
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
     * Proses autentikasi login pengguna.
     * Mendukung multi-identifier: Nama Pengguna, Email, NISN, NIS (Nomor Induk), dan Nomor Register Abadi.
     */
    public function proses(Request $request): RedirectResponse
    {
        $request->validate([
            'nama_pengguna' => ['required', 'string'],
            'kata_sandi' => ['required', 'string'],
        ], [
            'nama_pengguna.required' => 'Username, email, NISN, atau NIS wajib diisi.',
            'kata_sandi.required' => 'Kata sandi wajib diisi.',
        ]);

        $loginInput = trim((string) $request->nama_pengguna);
        $berhasil = false;

        // 1. Cek apakah input adalah alamat email
        if (filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
            $berhasil = Auth::attempt([
                'email' => $loginInput,
                'password' => $request->kata_sandi,
            ], $request->boolean('remember'));
        } else {
            // 2. Coba autentikasi standar via nama_pengguna
            $berhasil = Auth::attempt([
                'nama_pengguna' => $loginInput,
                'password' => $request->kata_sandi,
            ], $request->boolean('remember'));

            // 3. Jika belum berhasil, periksa apakah input adalah NISN, NIS (Nomor Induk), atau Nomor Register Murid
            if (! $berhasil) {
                $muridTerdaftar = Murid::where('nisn', $loginInput)
                    ->orWhere('nomor_induk', $loginInput)
                    ->orWhere('nomor_register', $loginInput)
                    ->first();

                if ($muridTerdaftar && $muridTerdaftar->pengguna_id) {
                    $akunMurid = Pengguna::find($muridTerdaftar->pengguna_id);
                    if ($akunMurid) {
                        $berhasil = Auth::attempt([
                            'nama_pengguna' => $akunMurid->nama_pengguna,
                            'password' => $request->kata_sandi,
                        ], $request->boolean('remember'));
                    }
                }
            }
        }

        if (! $berhasil) {
            throw ValidationException::withMessages([
                'nama_pengguna' => 'Username, NISN, NIS, email, atau kata sandi tidak cocok.',
            ]);
        }

        // Cek status akun aktif
        if (! Auth::user()->isAktif()) {
            $statusTeks = Auth::user()->status ?? 'nonaktif';
            Auth::logout();
            throw ValidationException::withMessages([
                'nama_pengguna' => 'Akun Anda '.$statusTeks.'. Hubungi Admin untuk informasi lebih lanjut.',
            ]);
        }

        $request->session()->regenerate();

        // Cek apakah akun diwajibkan ganti kata sandi sementara
        if (Auth::user()->wajib_ganti_password) {
            return redirect()
                ->route('auth.ganti-kata-sandi-wajib')
                ->with('peringatan', 'Demi keamanan akun, Anda wajib mengganti kata sandi sementara saat login pertama.');
        }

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

        if (! $intendedUrl) {
            return $dashboardUrl;
        }

        // Hapus session intended agar tidak tertinggal untuk sesi berikutnya
        session()->forget('url.intended');

        $path = parse_url($intendedUrl, PHP_URL_PATH) ?? '';

        // Jika intended URL adalah area admin, hanya izinkan Admin
        if (str_starts_with($path, '/admin') && ! $pengguna->isAdmin()) {
            return $dashboardUrl;
        }

        // Jika intended URL adalah area kepala sekolah
        if (str_starts_with($path, '/kepala-sekolah') && ! $pengguna->isKepalaSekolah()) {
            return $dashboardUrl;
        }

        // Jika intended URL adalah area tutor, hanya izinkan Tutor
        if (str_starts_with($path, '/tutor') && ! $pengguna->isTutor()) {
            return $dashboardUrl;
        }

        // Jika intended URL adalah area murid / siswa, hanya izinkan Murid
        if ((str_starts_with($path, '/murid') || str_starts_with($path, '/siswa')) && ! $pengguna->isMurid()) {
            return $dashboardUrl;
        }

        // Jika intended URL adalah area orang tua, hanya izinkan Orang Tua
        if (str_starts_with($path, '/orang-tua') && ! $pengguna->isOrangTua()) {
            return $dashboardUrl;
        }

        // Jika intended URL adalah area asesor, hanya izinkan Asesor Akreditasi
        if (str_starts_with($path, '/asesor') && ! $pengguna->isAsesor()) {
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
