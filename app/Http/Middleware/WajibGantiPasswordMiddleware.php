<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class WajibGantiPasswordMiddleware
{
    /**
     * Pastikan pengguna yang memiliki penanda wajib_ganti_password
     * harus memperbarui kata sandi sebelum mengakses fitur sistem lainnya.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $pengguna = Auth::user();

            // Putuskan sesi secara instan apabila akun pengguna dinonaktifkan atau diblokir oleh Admin
            if (method_exists($pengguna, 'isAktif') && ! $pengguna->isAktif()) {
                Auth::logout();
                if ($request->hasSession()) {
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                }

                if ($request->expectsJson()) {
                    return response()->json([
                        'sukses' => false,
                        'pesan' => 'Akun Anda telah dinonaktifkan oleh Administrator.',
                    ], 401);
                }

                return redirect()
                    ->route('auth.masuk')
                    ->withErrors(['nama_pengguna' => 'Akun Anda telah dinonaktifkan oleh Administrator.']);
            }

            if ($pengguna->wajib_ganti_password) {
                $ruteDiizinkan = [
                    'auth.ganti-kata-sandi-wajib',
                    'auth.ganti-kata-sandi-wajib.proses',
                    'auth.keluar',
                ];

                $namaRute = $request->route()?->getName();

                if (! in_array($namaRute, $ruteDiizinkan, true)) {
                    if ($request->expectsJson()) {
                        return response()->json([
                            'sukses' => false,
                            'pesan' => 'Anda wajib memperbarui kata sandi sementara sebelum menggunakan fitur ini.',
                        ], 403);
                    }

                    return redirect()
                        ->route('auth.ganti-kata-sandi-wajib')
                        ->with('peringatan', 'Demi keamanan akun Anda, Anda wajib memperbarui kata sandi sementara sebelum melanjutkan.');
                }
            }
        }

        return $next($request);
    }
}

