<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Preload class Vite agar tetap tersedia di memori saat PHP menangani
        // fatal error (seperti Maximum execution time exceeded) pada fase shutdown.
        class_exists(\Illuminate\Foundation\Vite::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (request()->header('x-forwarded-proto') === 'https' || request()->isSecure() || app()->environment('production')) {
            URL::forceScheme('https');
        }

        config(['app.locale' => 'id']);
        Carbon::setLocale('id');
        setlocale(LC_TIME, 'id_ID.utf8', 'id_ID', 'id', 'Indonesian', 'Indonesian_indonesia.1252');

        // Berikan semua izin secara otomatis ke peran admin (Administrator Utama)
        Gate::before(function ($pengguna, $ability) {
            return (method_exists($pengguna, 'isAdmin') && $pengguna->isAdmin()) ? true : null;
        });

        // Daftarkan folder resources/views/komponen sebagai komponen Blade bawaan
        Blade::anonymousComponentPath(resource_path('views/komponen'), 'komponen');
        Blade::component('komponen.ikon', 'komponen.ikon');
        Blade::component('komponen.ikon', 'ikon');
        Blade::component('komponen.ui.tombol', 'komponen.ui.tombol');
        Blade::component('komponen.ui.badge-status', 'komponen.ui.badge-status');
        Blade::component('komponen.ui.modal-konfirmasi', 'komponen.ui.modal-konfirmasi');
        Blade::component('komponen.ui.modal-operasional', 'komponen.ui.modal-operasional');
        Blade::component('komponen.ui.modal-operasional', 'modal-operasional');
        Blade::component('komponen.ui.search-filter', 'komponen.ui.search-filter');
        Blade::component('komponen.ui.drag-drop-upload', 'komponen.ui.drag-drop-upload');
        Blade::component('komponen.ui.drag-drop-upload', 'drag-drop-upload');
        Blade::component('komponen.ui.dropdown-searchable', 'komponen.ui.dropdown-searchable');
        Blade::component('komponen.ui.dropdown-searchable', 'komponen.ui.select-searchable');
        Blade::component('komponen.ui.kartu-statistik', 'komponen.ui.kartu-statistik');
        Blade::component('komponen.ui.paginasi', 'komponen.ui.paginasi');
        Blade::component('komponen.ui.paginasi', 'paginasi');
        Blade::component('komponen.ui.kartu-pelajar-id1', 'komponen.kartu-pelajar-id1');
        Blade::component('komponen.ui.kartu-pelajar-id1', 'kartu-pelajar-id1');
        Blade::component('komponen.ui.kartu-pelajar-id1', 'komponen.ui.kartu-pelajar-id1');

        // Standardisasi Tampilan Paginasi Seluruh Sistem (Mobile-First & Konsisten)
        Paginator::defaultView('vendor.pagination.tailwind');
        Paginator::defaultSimpleView('vendor.pagination.simple-tailwind');
    }
}
