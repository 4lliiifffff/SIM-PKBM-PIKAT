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

                return route('beranda');
            }
        );
        $middleware->web(append: [
            \App\Http\Middleware\WajibGantiPasswordMiddleware::class,
        ]);

        $middleware->alias([
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
            'wajib_ganti_password' => \App\Http\Middleware\WajibGantiPasswordMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
