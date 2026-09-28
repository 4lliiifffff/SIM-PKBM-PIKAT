<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAudit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Controller Status & Pemeliharaan Sistem - Khusus Administrator.
 */
class StatusSistemAdminController extends Controller
{
    /**
     * Tampilkan halaman diagnostik dan status sistem.
     */
    public function index(): View
    {
        $dbStatus = 'Terhubung';
        $dbVersion = 'Unknown';
        try {
            $pdo = DB::connection()->getPdo();
            $dbVersion = $pdo->getAttribute(\PDO::ATTR_SERVER_VERSION);
        } catch (\Throwable $e) {
            $dbStatus = 'Terputus: ' . $e->getMessage();
        }

        $diskTotal = disk_total_space(base_path());
        $diskFree = disk_free_space(base_path());
        $diskUsed = $diskTotal - $diskFree;
        $diskPercentage = $diskTotal > 0 ? round(($diskUsed / $diskTotal) * 100, 1) : 0;

        $infoSistem = [
            'php_version'       => PHP_VERSION,
            'laravel_version'   => app()->version(),
            'server_software'   => $_SERVER['SERVER_SOFTWARE'] ?? php_uname('s'),
            'os'                => php_uname('s') . ' ' . php_uname('r') . ' (' . php_uname('m') . ')',
            'memory_limit'      => ini_get('memory_limit'),
            'max_execution'     => ini_get('max_execution_time') . ' detik',
            'upload_max_filesize' => ini_get('upload_max_filesize'),
            'post_max_size'     => ini_get('post_max_size'),
            'db_connection'     => config('database.default'),
            'db_status'         => $dbStatus,
            'db_version'        => $dbVersion,
            'app_env'           => config('app.env'),
            'app_debug'         => config('app.debug') ? 'Aktif (Debug)' : 'Nonaktif (Production)',
            'app_url'           => config('app.url'),
            'timezone'          => config('app.timezone'),
            'disk_total'        => $this->formatBytes($diskTotal),
            'disk_used'         => $this->formatBytes($diskUsed),
            'disk_free'         => $this->formatBytes($diskFree),
            'disk_percentage'   => $diskPercentage,
        ];

        return view('admin.sistem.status', compact('infoSistem'));
    }

    /**
     * Jalankan aksi pembersihan cache sistem.
     */
    public function bersihkanCache(Request $request): RedirectResponse
    {
        $tipe = $request->input('tipe', 'all');

        try {
            switch ($tipe) {
                case 'optimize':
                    Artisan::call('optimize:clear');
                    $pesan = 'Seluruh cache sistem (config, route, views, events) berhasil dibersihkan.';
                    break;
                case 'config':
                    Artisan::call('config:clear');
                    $pesan = 'Cache konfigurasi aplikasi berhasil dibersihkan.';
                    break;
                case 'route':
                    Artisan::call('route:clear');
                    $pesan = 'Cache rute aplikasi berhasil dibersihkan.';
                    break;
                case 'view':
                    Artisan::call('view:clear');
                    $pesan = 'Cache template Blade (view) berhasil dikompilasi ulang.';
                    break;
                default:
                    Artisan::call('cache:clear');
                    $pesan = 'Cache aplikasi berhasil dibersihkan.';
                    break;
            }

            LogAudit::catat(
                'pemeliharaan_cache',
                'sistem',
                null,
                null,
                ['tipe' => $tipe, 'pesan' => $pesan]
            );

            return back()->with('sukses', $pesan);
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal membersihkan cache: ' . $e->getMessage());
        }
    }

    /**
     * Helper format ukuran byte ke format human-readable.
     */
    private function formatBytes(float|int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);

        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
