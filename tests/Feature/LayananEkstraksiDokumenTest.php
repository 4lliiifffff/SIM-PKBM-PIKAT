<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\PengaturanSitus;
use App\Models\Pengguna;
use App\Services\LayananEkstraksiDokumen;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class LayananEkstraksiDokumenTest extends TestCase
{
    use RefreshDatabase;

    private Pengguna $admin;

    protected function setUp(): void
    {
        parent::setUp();

        PengaturanSitus::bersihkanCache();
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);

        $this->admin = Pengguna::create([
            'nama' => 'Admin AI Test',
            'nama_pengguna' => 'admin_ai_test',
            'email' => 'admin_ai@test.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $this->admin->assignRole('admin');
    }

    public function test_normalisasi_dan_ambil_model_selalu_menggunakan_gemini_3_8_flash_untuk_model_usang(): void
    {
        PengaturanSitus::bersihkanCache();
        config(['services.gemini.model' => 'gemini-2.5-flash']);
        $this->assertSame('gemini-3.8-flash', LayananEkstraksiDokumen::ambilModel());

        PengaturanSitus::tetapkan('gemini_model', 'gemini-2.5-flash');
        $this->assertSame('gemini-3.8-flash', LayananEkstraksiDokumen::ambilModel());

        PengaturanSitus::tetapkan('gemini_model', 'models/gemini-2.5-flash');
        $this->assertSame('gemini-3.8-flash', LayananEkstraksiDokumen::ambilModel());

        PengaturanSitus::tetapkan('gemini_model', 'gemini-3.8-flash');
        $this->assertSame('gemini-3.8-flash', LayananEkstraksiDokumen::ambilModel());
    }

    public function test_ekstraksi_dokumen_memanggil_endpoint_gemini_3_8_flash(): void
    {
        PengaturanSitus::tetapkan('gemini_api_key', 'AIzaTestDummyKey123');
        PengaturanSitus::tetapkan('gemini_model', 'gemini-2.5-flash');

        Http::fake([
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.8-flash:generateContent' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                [
                                    'text' => json_encode([
                                        'jenis_dokumen' => 'KARTU_KELUARGA',
                                        'nama_lengkap' => 'Budi Santoso',
                                        'nik' => '3273010101100001',
                                    ]),
                                ],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $file = UploadedFile::fake()->image('kk.jpg', 300, 300);

        $response = $this->actingAs($this->admin)
            ->postJson(route('admin.buku_induk.ekstrak_dokumen'), [
                'dokumen' => $file,
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('sukses', true)
            ->assertJsonPath('data.nama_lengkap', 'Budi Santoso');

        Http::assertSent(fn (Request $request) => str_contains($request->url(), 'models/gemini-3.8-flash:generateContent'));
    }

    public function test_ekstraksi_dan_uji_koneksi_otomatis_fallback_ke_gemini_3_8_flash_bila_model_ditolak(): void
    {
        PengaturanSitus::tetapkan('gemini_api_key', 'AIzaTestDummyKey123');
        PengaturanSitus::tetapkan('gemini_model', 'gemini-3.5-flash');

        Http::fake([
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.5-flash:generateContent' => Http::response([
                'error' => [
                    'code' => 404,
                    'message' => 'This model models/gemini-3.5-flash is no longer available to new users. Please update your code to use models/gemini-3.8-flash.',
                    'status' => 'NOT_FOUND',
                ],
            ], 404),
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.8-flash:generateContent' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => json_encode(['jenis_dokumen' => 'KTP', 'nama_lengkap' => 'Siti Aminah'])],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $uji = $this->actingAs($this->admin)
            ->postJson(route('admin.pengaturan.uji_ai'), [
                'api_key' => 'AIzaTestDummyKey123',
                'model' => 'gemini-3.5-flash',
            ]);

        $uji->assertStatus(200)
            ->assertJsonPath('sukses', true)
            ->assertJsonPath('model', 'gemini-3.8-flash');

        $file = UploadedFile::fake()->image('ktp.png', 300, 300);

        $ekstrak = $this->actingAs($this->admin)
            ->postJson(route('admin.buku_induk.ekstrak_dokumen'), [
                'dokumen' => $file,
            ]);

        $ekstrak->assertStatus(200)
            ->assertJsonPath('sukses', true)
            ->assertJsonPath('data.nama_lengkap', 'Siti Aminah');
    }

    public function test_permintaan_json_ke_rute_web_selalu_mengembalikan_json_bukan_html_saat_auth_atau_role_gagal(): void
    {
        // Guest mengakses endpoint ekstrak-dokumen dengan Accept: application/json harus mendapat JSON 401, bukan HTML redirect
        $guestRes = $this->postJson(route('admin.buku_induk.ekstrak_dokumen'));
        $guestRes->assertStatus(401)
            ->assertHeader('Content-Type', 'application/json');

        // Role bukan admin mengakses endpoint ekstrak-dokumen harus mendapat JSON 403, bukan HTML error page
        Role::firstOrCreate(['name' => 'murid', 'guard_name' => 'web']);
        $murid = Pengguna::create([
            'nama' => 'Murid Biasa',
            'nama_pengguna' => 'murid_biasa_ai',
            'email' => 'murid_biasa_ai@test.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'murid',
            'status' => 'aktif',
        ]);
        $murid->assignRole('murid');

        $forbiddenRes = $this->actingAs($murid)
            ->postJson(route('admin.buku_induk.ekstrak_dokumen'));
        $forbiddenRes->assertStatus(403)
            ->assertHeader('Content-Type', 'application/json');

        // Admin yang wajib ganti password melakukan request JSON harus mendapat JSON 403, bukan HTML redirect
        $this->admin->update(['wajib_ganti_password' => true]);
        $wajibGantiRes = $this->actingAs($this->admin)
            ->postJson(route('admin.buku_induk.ekstrak_dokumen'));
        $wajibGantiRes->assertStatus(403)
            ->assertJsonPath('sukses', false);
    }
}
