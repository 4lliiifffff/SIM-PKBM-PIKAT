<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            // Rute Administrator
            Route::middleware(['web', 'auth', 'role:admin'])
                ->prefix('admin')
                ->name('admin.')
                ->group(base_path('routes/admin.php'));

            // Rute Tutor / Pengajar
            Route::middleware(['web', 'auth', 'role:tutor'])
                ->prefix('tutor')
                ->name('tutor.')
                ->group(base_path('routes/tutor.php'));

            // Rute Peserta Didik / Siswa
            Route::middleware(['web', 'auth', 'role:peserta_didik'])
                ->prefix('siswa')
                ->name('siswa.')
                ->group(base_path('routes/siswa.php'));

            // Rute Orang Tua / Wali
            Route::middleware(['web', 'auth', 'role:orang_tua'])
                ->prefix('orang-tua')
                ->name('orangtua.')
                ->group(base_path('routes/orangtua.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectTo(
            guests: '/portal/masuk',
            users: '/admin'
        );
        $middleware->alias([
            'role'               => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission'         => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
