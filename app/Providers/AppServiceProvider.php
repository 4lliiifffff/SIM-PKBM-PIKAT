<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Berikan semua izin secara otomatis ke peran super_admin
        Gate::before(function ($pengguna, $ability) {
            return method_exists($pengguna, 'isSuperAdmin') && $pengguna->isSuperAdmin() ? true : null;
        });
    }
}
