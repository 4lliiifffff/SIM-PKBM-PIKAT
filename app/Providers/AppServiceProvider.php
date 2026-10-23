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
        if (request()->header('x-forwarded-proto') === 'https' || request()->isSecure() || app()->environment('production')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        config(['app.locale' => 'id']);
        Carbon::setLocale('id');
        setlocale(LC_TIME, 'id_ID.utf8', 'id_ID', 'id', 'Indonesian', 'Indonesian_indonesia.1252');

        // Berikan semua izin secara otomatis ke peran admin (Administrator Utama)
        Gate::before(function ($pengguna, $ability) {
            return (method_exists($pengguna, 'isAdmin') && $pengguna->isAdmin()) ? true : null;
        });

        // Daftarkan folder resources/views/komponen sebagai komponen Blade bawaan
        \Illuminate\Support\Facades\Blade::anonymousComponentPath(resource_path('views/komponen'), 'komponen');
        \Illuminate\Support\Facades\Blade::component('komponen.ikon', 'komponen.ikon');
        \Illuminate\Support\Facades\Blade::component('komponen.ikon', 'ikon');
        \Illuminate\Support\Facades\Blade::component('komponen.ui.tombol', 'komponen.ui.tombol');
        \Illuminate\Support\Facades\Blade::component('komponen.ui.badge-status', 'komponen.ui.badge-status');
        \Illuminate\Support\Facades\Blade::component('komponen.ui.modal-konfirmasi', 'komponen.ui.modal-konfirmasi');
        \Illuminate\Support\Facades\Blade::component('komponen.ui.modal-operasional', 'komponen.ui.modal-operasional');
        \Illuminate\Support\Facades\Blade::component('komponen.ui.modal-operasional', 'modal-operasional');
        \Illuminate\Support\Facades\Blade::component('komponen.ui.search-filter', 'komponen.ui.search-filter');
        \Illuminate\Support\Facades\Blade::component('komponen.ui.drag-drop-upload', 'komponen.ui.drag-drop-upload');
        \Illuminate\Support\Facades\Blade::component('komponen.ui.dropdown-searchable', 'komponen.ui.dropdown-searchable');
        \Illuminate\Support\Facades\Blade::component('komponen.ui.dropdown-searchable', 'komponen.ui.select-searchable');
        \Illuminate\Support\Facades\Blade::component('komponen.ui.kartu-statistik', 'komponen.ui.kartu-statistik');
    }
}
