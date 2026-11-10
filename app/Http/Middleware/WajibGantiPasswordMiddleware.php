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
        if (Auth::check() && Auth::user()->wajib_ganti_password) {
            $ruteDiizinkan = [
                'auth.ganti-kata-sandi-wajib',
                'auth.ganti-kata-sandi-wajib.proses',
                'auth.keluar',
            ];

            $namaRute = $request->route()?->getName();

            if (! in_array($namaRute, $ruteDiizinkan, true)) {
                return redirect()
                    ->route('auth.ganti-kata-sandi-wajib')
                    ->with('peringatan', 'Demi keamanan akun Anda, Anda wajib memperbarui kata sandi sementara sebelum melanjutkan.');
            }
        }

        return $next($request);
    }
}

