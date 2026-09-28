<?php

namespace App\Providers;

use Carbon\Carbon;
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
        config(['app.locale' => 'id']);
        Carbon::setLocale('id');
        setlocale(LC_TIME, 'id_ID.utf8', 'id_ID', 'id', 'Indonesian', 'Indonesian_indonesia.1252');

        // Berikan semua izin secara otomatis ke peran super_admin
        Gate::before(function ($pengguna, $ability) {
            return method_exists($pengguna, 'isSuperAdmin') && $pengguna->isSuperAdmin() ? true : null;
        });

        // Daftarkan folder resources/views/komponen sebagai komponen Blade bawaan
        \Illuminate\Support\Facades\Blade::anonymousComponentPath(resource_path('views/komponen'), 'komponen');
        \Illuminate\Support\Facades\Blade::component('komponen.ikon', 'komponen.ikon');
        \Illuminate\Support\Facades\Blade::component('komponen.ikon', 'ikon');
    }
}
