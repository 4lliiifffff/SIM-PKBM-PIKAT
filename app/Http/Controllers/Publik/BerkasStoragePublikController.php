<?php

declare(strict_types=1);

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Services\Keamanan\LayananOtorisasiBerkas;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Gerbang penyaji berkas `/storage/{path}` dengan pemisahan zona publik dan privat.
 *
 * - Aset portal publik (logo, pengaturan CMS, galeri, avatar, berita) disajikan dengan cache publik.
 * - Berkas sensitif (bukti tagihan, bukti kas, BOSP, akreditasi, kesiswaan, pasfoto, bahan ajar)
 *   wajib lolos verifikasi RBAC melalui LayananOtorisasiBerkas sebelum disajikan dari disk `local`
 *   (dengan fallback aman ke disk `public` untuk data lama).
 */
class BerkasStoragePublikController extends Controller
{
    public function __invoke(string $path, LayananOtorisasiBerkas $otorisasi): BinaryFileResponse
    {
        $pathBersih = LayananOtorisasiBerkas::normalisasiPath($path);
        if ($pathBersih === null) {
            abort(404);
        }

        $sensitif = LayananOtorisasiBerkas::adalahJalurSensitif($pathBersih);

        // Verifikasi izin RBAC sebelum memeriksa keberadaan berkas fisik agar nama berkas tidak dapat ditebak
        if (! $otorisasi->bolehMengakses(Auth::user(), $pathBersih)) {
            abort(403, 'Akses ditolak: Anda tidak memiliki izin untuk membuka berkas ini.');
        }

        $berkasNyata = LayananOtorisasiBerkas::pathFisik($pathBersih);
        if ($berkasNyata === null) {
            abort(404);
        }

        $header = [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => $sensitif
                ? 'private, no-cache, no-store, must-revalidate'
                : 'public, max-age=86400',
        ];

        if ($sensitif) {
            $header['Pragma'] = 'no-cache';
            $header['Expires'] = '0';
        }

        $response = response()->file($berkasNyata, $header);
        if ($sensitif) {
            $response->setPrivate();
        }

        return $response;
    }
}
