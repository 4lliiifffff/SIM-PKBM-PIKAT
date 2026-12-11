<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Penegakan keamanan hanya-baca (strictly read-only) bagi peran Asesor Akreditasi.
 * Seluruh metode HTTP mutasi (POST, PUT, PATCH, DELETE) ditolak dengan HTTP 403,
 * dengan pengecualian tunggal untuk proses keluar sesi (auth.keluar).
 */
class HanyaBacaAsesorMiddleware
{
    /**
     * Metode HTTP yang diizinkan bagi Asesor (hanya pembacaan).
     *
     * @var list<string>
     */
    private const METODE_DIIZINKAN = ['GET', 'HEAD', 'OPTIONS'];

    /**
     * Nama rute yang dikecualikan agar Asesor dapat mengakhiri sesi dengan aman.
     *
     * @var list<string>
     */
    private const RUTE_POST_DIKECUALIKAN = [
        'auth.keluar',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $pengguna = Auth::user();

            if ($pengguna && method_exists($pengguna, 'isAsesor') && $pengguna->isAsesor()) {
                $metode = strtoupper($request->method());

                if (! in_array($metode, self::METODE_DIIZINKAN, true)) {
                    $namaRute = $request->route()?->getName();
                    $jalur = '/'.ltrim($request->path(), '/');

                    $adalahLogout = ($namaRute !== null && in_array($namaRute, self::RUTE_POST_DIKECUALIKAN, true))
                        || ($metode === 'POST' && $jalur === '/portal/keluar');

                    if (! $adalahLogout) {
                        $pesan = 'Akun Asesor Akreditasi bersifat hanya-baca (read-only) dan tidak diizinkan melakukan perubahan data apa pun.';

                        if ($request->expectsJson() || $request->is('api/*')) {
                            return response()->json([
                                'sukses' => false,
                                'pesan' => $pesan,
                            ], 403);
                        }

                        abort(403, $pesan);
                    }
                }
            }
        }

        return $next($request);
    }
}
