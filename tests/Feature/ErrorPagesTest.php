<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;
use Tests\TestCase;

class ErrorPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Config::set('app.debug', false);
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'murid', 'guard_name' => 'web']);
        Route::middleware('web')->group(function (): void {
            Route::get('/_uji-error/400', fn () => abort(400));
            Route::get('/_uji-error/401', fn () => abort(401));
            Route::get('/_uji-error/403', fn () => abort(403));
            Route::get('/_uji-error/404', fn () => abort(404));
            Route::get('/_uji-error/419', fn () => abort(419));
            Route::get('/_uji-error/429', function (): void {
                throw new TooManyRequestsHttpException(45, 'Terlalu banyak permintaan');
            });
            Route::get('/_uji-error/500', function (): void {
                throw new \RuntimeException('Kueri SQL gagal');
            });
            Route::get('/_uji-error/fatal', function (): void {
                throw new \Symfony\Component\ErrorHandler\Error\FatalError(
                    'Maximum execution time of 30 seconds exceeded',
                    0,
                    ['type' => E_ERROR, 'message' => 'Maximum execution time of 30 seconds exceeded', 'file' => __FILE__, 'line' => __LINE__]
                );
            });
            Route::get('/_uji-error/503', fn () => abort(503));
        });
    }

    public function test_delapan_halaman_error_mengembalikan_status_dan_konten_yang_sesuai(): void
    {
        $skenario = [
            400 => ['url' => '/_uji-error/400', 'judul' => 'Permintaan Tidak Valid',        'tombol' => 'Kembali ke Beranda'],
            401 => ['url' => '/_uji-error/401', 'judul' => 'Silakan Masuk Terlebih Dahulu', 'tombol' => 'Masuk ke Portal'],
            403 => ['url' => '/_uji-error/403', 'judul' => 'Akses Ditolak',                'tombol' => 'Hubungi Administrator'],
            404 => ['url' => '/halaman-tak-ada-000', 'judul' => 'Halaman Tidak Ditemukan', 'tombol' => 'Kembali ke Beranda'],
            419 => ['url' => '/_uji-error/419', 'judul' => 'Sesi Telah Berakhir',          'tombol' => 'Masuk Kembali'],
            429 => ['url' => '/_uji-error/429', 'judul' => 'Terlalu Banyak Permintaan',    'tombol' => 'Kembali ke Beranda'],
            500 => ['url' => '/_uji-error/500', 'judul' => 'Terjadi Kesalahan Sistem',     'tombol' => 'Coba Lagi'],
            503 => ['url' => '/_uji-error/503', 'judul' => 'Layanan Sedang Dalam Pemeliharaan', 'tombol' => 'Coba Lagi'],
        ];
        foreach ($skenario as $kode => $eks) {
            $respons = $this->get($eks['url']);
            $respons->assertStatus($kode);
            $respons->assertSee("Kode {$kode}");
            $respons->assertSee($eks['judul']);
            $respons->assertSee($eks['tombol']);
            $respons->assertSee('kartu-auth-inner', false);
        }
    }

    public function test_error_500_tidak_membocorkan_detail_sensitif(): void
    {
        $respons = $this->get('/_uji-error/500');
        $respons->assertStatus(500);
        $respons->assertDontSee('RuntimeException');
        $respons->assertDontSee('Kueri SQL');
        $respons->assertDontSee('vendor/');
    }

    public function test_error_429_menampilkan_waktu_tunggu_dari_header(): void
    {
        $respons = $this->get('/_uji-error/429');
        $respons->assertStatus(429);
        $respons->assertSee('45 detik');
    }

    public function test_user_belum_login_diarahkan_ke_login(): void
    {
        $respons = $this->get(route('admin.dashboard'));
        $respons->assertRedirect('/portal/masuk');
    }

    public function test_user_tanpa_hak_akses_menerima_403_dengan_tombol_dasbor(): void
    {
        $murid = Pengguna::create([
            'nama' => 'Murid Uji',
            'nama_pengguna' => 'murid_uji',
            'email' => 'murid_uji@example.com',
            'kata_sandi' => Hash::make('pw123'),
            'peran' => 'murid',
            'status' => 'aktif',
        ]);
        $murid->assignRole('murid');
        $respons = $this->actingAs($murid)->get(route('admin.dashboard'));
        $respons->assertStatus(403);
        $respons->assertSee('Akses Ditolak');
        $respons->assertSee('Buka Dasbor Saya');
        $respons->assertSee(route('murid.dashboard'));
        $respons->assertDontSee(route('admin.dashboard'));
    }

    public function test_api_route_mengembalikan_json(): void
    {
        $respons = $this->getJson('/api/tidak-ada');
        $respons->assertStatus(404);
        $respons->assertHeader('Content-Type', 'application/json');
    }

    public function test_fatal_error_merender_halaman_500_tanpa_gagal_resolusi_vite(): void
    {
        Config::set('app.debug', true);
        $respons = $this->get('/_uji-error/fatal');
        $respons->assertStatus(500);
        $respons->assertSee('Terjadi Kesalahan Sistem');
        $respons->assertDontSee('Target class [Illuminate\Foundation\Vite] does not exist');
        $respons->assertDontSee('Maximum execution time');
    }
}
