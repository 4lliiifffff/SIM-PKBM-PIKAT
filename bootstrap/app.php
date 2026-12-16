<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withCommands([
        __DIR__.'/../app/Console/Commands',
    ])
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->redirectTo(
            guests: '/portal/masuk',
            users: function (Request $request) {
                $user = $request->user();
                if (! $user) {
                    return route('auth.masuk');
                }

                if ($user->isAdmin()) {
                    return route('admin.dashboard');
                }

                if ($user->isKepalaSekolah()) {
                    return route('kepala_sekolah.dashboard');
                }

                if ($user->isTutor()) {
                    return route('tutor.dashboard');
                }

                if ($user->isMurid()) {
                    return route('murid.dashboard');
                }

                if ($user->isOrangTua()) {
                    return route('orangtua.dashboard');
                }

                if ($user->isAsesor()) {
                    return route('asesor.dashboard');
                }

                return route('beranda');
            }
        );
        $middleware->web(append: [
            \App\Http\Middleware\WajibGantiPasswordMiddleware::class,
            \App\Http\Middleware\HanyaBacaAsesorMiddleware::class,
        ]);

        $middleware->alias([
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
            'wajib_ganti_password' => \App\Http\Middleware\WajibGantiPasswordMiddleware::class,
            'hanya_baca_asesor' => \App\Http\Middleware\HanyaBacaAsesorMiddleware::class,
            'cek_penangguhan_murid' => \App\Http\Middleware\CekPenangguhanMuridMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Tangani FatalError (misal: Maximum execution time exceeded saat shutdown PHP)
        // dan kegagalan render exception agar selalu mengembalikan halaman error 500
        // yang bersih tanpa memicu kegagalan container (seperti Vite pada shutdown).
        $exceptions->render(function (\Symfony\Component\ErrorHandler\Error\FatalError $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'message' => 'Terjadi kesalahan sistem internal.',
                ], 500);
            }

            try {
                if (view()->exists('errors.500')) {
                    return response()->view('errors.500', ['exception' => $e], 500);
                }
            } catch (\Throwable) {
                // Fallback statis jika view engine ikut gagal pada fase shutdown.
            }

            return response(
                '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>500 Terjadi Kesalahan Sistem - PKBM Pintar Berbakat</title></head><body style="font-family:system-ui,sans-serif;background:#F8FAFC;color:#0F172A;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;padding:1.5rem;"><div style="max-width:26rem;width:100%;background:#fff;border:1px solid #E2E8F0;border-radius:1rem;padding:2rem;text-align:center;box-shadow:0 4px 12px rgba(15,23,42,0.05);"><p style="font-family:monospace;font-size:2.5rem;font-weight:700;margin:0 0 0.5rem;color:#1B3A78;">500</p><h1 style="font-size:1.25rem;margin:0 0 0.75rem;">Terjadi Kesalahan Sistem</h1><p style="font-size:0.875rem;color:#475569;line-height:1.6;margin:0 0 1.5rem;">Permintaan Anda tidak dapat diproses saat ini. Silakan muat ulang halaman atau kembali ke beranda.</p><a href="/" style="display:inline-block;background:#1B3A78;color:#fff;text-decoration:none;padding:0.75rem 1.25rem;border-radius:0.5rem;font-size:0.875rem;font-weight:600;">Kembali ke Beranda</a></div></body></html>',
                500,
                ['Content-Type' => 'text/html; charset=UTF-8']
            );
        });
    })->create();
