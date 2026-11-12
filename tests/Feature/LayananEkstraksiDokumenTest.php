<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Murid;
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

    /**
     * @return array<string, mixed>
     */
    private function sampelPayloadKkKeluarga(): array
    {
        return [
            'jenis_dokumen' => 'KARTU_KELUARGA',
            'nomor_kartu_keluarga' => '3273010101010001',
            'alamat_lengkap' => 'Jl. Merdeka No. 10',
            'rt' => '001',
            'rw' => '002',
            'kelurahan_desa' => 'Sukajadi',
            'kecamatan' => 'Sukajadi',
            'kota_kabupaten' => 'Bandung',
            'provinsi' => 'Jawa Barat',
            'daftar_anggota_keluarga' => [
                [
                    'no_urut' => 1,
                    'nama_lengkap' => 'Hendra Wijaya',
                    'nik' => '3273010101800001',
                    'jenis_kelamin' => 'L',
                    'tempat_lahir' => 'Bandung',
                    'tanggal_lahir' => '1980-05-10',
                    'agama' => 'Islam',
                    'pendidikan' => 'SLTA/Sederajat',
                    'pekerjaan' => 'Wiraswasta',
                    'status_hubungan' => 'KEPALA KELUARGA',
                    'kewarganegaraan' => 'WNI',
                    'nama_ayah' => 'Slamet Wijaya',
                    'nama_ibu' => 'Siti Aminah',
                ],
                [
                    'no_urut' => 2,
                    'nama_lengkap' => 'Rina Kartika',
                    'nik' => '3273010101830002',
                    'jenis_kelamin' => 'P',
                    'tempat_lahir' => 'Garut',
                    'tanggal_lahir' => '1983-08-17',
                    'agama' => 'Islam',
                    'pendidikan' => 'SLTP/Sederajat',
                    'pekerjaan' => 'Mengurus Rumah Tangga',
                    'status_hubungan' => 'ISTRI',
                    'kewarganegaraan' => 'WNI',
                    'nama_ayah' => 'Dedi Kusuma',
                    'nama_ibu' => 'Nani Suryani',
                ],
                [
                    'no_urut' => 3,
                    'nama_lengkap' => 'Andi Wijaya',
                    'nik' => '3273010101080003',
                    'jenis_kelamin' => 'L',
                    'tempat_lahir' => 'Bandung',
                    'tanggal_lahir' => '2008-03-12',
                    'agama' => 'Islam',
                    'pendidikan' => 'SLTP/Sederajat',
                    'pekerjaan' => 'Pelajar/Mahasiswa',
                    'status_hubungan' => 'ANAK',
                    'kewarganegaraan' => 'WNI',
                    'nama_ayah' => 'Hendra Wijaya',
                    'nama_ibu' => 'Rina Kartika',
                ],
                [
                    'no_urut' => 4,
                    'nama_lengkap' => 'Budi Wijaya',
                    'nik' => '3273010101120004',
                    'jenis_kelamin' => 'L',
                    'tempat_lahir' => 'Bandung',
                    'tanggal_lahir' => '2012-11-25',
                    'agama' => 'Islam',
                    'pendidikan' => 'Tamat SD/Sederajat',
                    'pekerjaan' => 'Pelajar/Mahasiswa',
                    'status_hubungan' => 'ANAK',
                    'kewarganegaraan' => 'WNI',
                    'nama_ayah' => 'Hendra Wijaya',
                    'nama_ibu' => 'Rina Kartika',
                ],
            ],
            'ringkasan_ekstraksi' => 'Kartu Keluarga atas nama Hendra Wijaya dengan 4 anggota keluarga.',
        ];
    }

    public function test_ekstraksi_kk_banyak_anggota_tanpa_target_meminta_pilihan_manual_dan_tidak_otomatis_pilih_anak_pertama(): void
    {
        PengaturanSitus::tetapkan('gemini_api_key', 'AIzaTestDummyKey123');
        PengaturanSitus::tetapkan('gemini_model', 'gemini-3.8-flash');

        Http::fake([
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.8-flash:generateContent' => Http::response([
                'candidates' => [[
                    'content' => ['parts' => [['text' => json_encode($this->sampelPayloadKkKeluarga())]]],
                ]],
            ], 200),
        ]);

        $file = UploadedFile::fake()->image('kk.jpg', 800, 600);
        $res = $this->actingAs($this->admin)
            ->postJson(route('admin.buku_induk.ekstrak_dokumen'), ['dokumen' => $file]);

        $res->assertStatus(200)
            ->assertJsonPath('sukses', true)
            ->assertJsonPath('data.status_pemilihan', 'perlu_pilihan_manual')
            ->assertJsonPath('data.perlu_pilih_anggota', true)
            ->assertJsonPath('data.anggota_terpilih_index', null)
            ->assertJsonPath('data.nama_lengkap', null)
            ->assertJsonPath('data.nik', null)
            ->assertJsonCount(4, 'data.daftar_anggota_keluarga')
            ->assertJsonPath('data.daftar_anggota_keluarga.2.urutan_anak', 1)
            ->assertJsonPath('data.daftar_anggota_keluarga.3.urutan_anak', 2)
            ->assertJsonPath('data.daftar_anggota_keluarga.3.profil_form.anak_keberapa', 2)
            ->assertJsonPath('data.daftar_anggota_keluarga.3.profil_form.nama_ayah', 'Hendra Wijaya')
            ->assertJsonPath('data.daftar_anggota_keluarga.3.profil_form.pekerjaan_ayah', 'Wiraswasta')
            ->assertJsonPath('data.daftar_anggota_keluarga.3.profil_form.nama_ibu', 'Rina Kartika');
    }

    public function test_ekstraksi_kk_dengan_target_anak_kedua_otomatis_memilih_anak_kedua_bukan_anak_pertama(): void
    {
        PengaturanSitus::tetapkan('gemini_api_key', 'AIzaTestDummyKey123');
        PengaturanSitus::tetapkan('gemini_model', 'gemini-3.8-flash');

        Http::fake([
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.8-flash:generateContent' => Http::response([
                'candidates' => [[
                    'content' => ['parts' => [['text' => json_encode($this->sampelPayloadKkKeluarga())]]],
                ]],
            ], 200),
        ]);

        $file = UploadedFile::fake()->image('kk.jpg', 800, 600);
        $res = $this->actingAs($this->admin)
            ->postJson(route('admin.buku_induk.ekstrak_dokumen'), [
                'dokumen' => $file,
                'target_nama' => 'Budi Wijaya',
                'target_nik' => '3273010101120004',
            ]);

        $res->assertStatus(200)
            ->assertJsonPath('sukses', true)
            ->assertJsonPath('data.status_pemilihan', 'cocok_otomatis')
            ->assertJsonPath('data.perlu_pilih_anggota', false)
            ->assertJsonPath('data.anggota_terpilih_index', 3)
            ->assertJsonPath('data.nama_lengkap', 'Budi Wijaya')
            ->assertJsonPath('data.nik', '3273010101120004')
            ->assertJsonPath('data.anak_keberapa', 2)
            ->assertJsonPath('data.nama_ayah', 'Hendra Wijaya')
            ->assertJsonPath('data.nama_ibu', 'Rina Kartika');
    }

    public function test_ekstraksi_kk_untuk_peserta_didik_orang_tua_tidak_menukar_orang_tua_dengan_kepala_keluarga_atau_pasangan(): void
    {
        PengaturanSitus::tetapkan('gemini_api_key', 'AIzaTestDummyKey123');
        PengaturanSitus::tetapkan('gemini_model', 'gemini-3.8-flash');

        Http::fake([
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.8-flash:generateContent' => Http::response([
                'candidates' => [[
                    'content' => ['parts' => [['text' => json_encode($this->sampelPayloadKkKeluarga())]]],
                ]],
            ], 200),
        ]);

        $file = UploadedFile::fake()->image('kk.jpg', 800, 600);
        $res = $this->actingAs($this->admin)
            ->postJson(route('admin.buku_induk.ekstrak_dokumen'), [
                'dokumen' => $file,
                'target_nama' => 'Rina Kartika',
                'target_nik' => '3273010101830002',
            ]);

        $res->assertStatus(200)
            ->assertJsonPath('sukses', true)
            ->assertJsonPath('data.status_pemilihan', 'cocok_otomatis')
            ->assertJsonPath('data.perlu_pilih_anggota', false)
            ->assertJsonPath('data.anggota_terpilih_index', 1)
            ->assertJsonPath('data.nama_lengkap', 'Rina Kartika')
            ->assertJsonPath('data.jenis_kelamin', 'P')
            ->assertJsonPath('data.anak_keberapa', null)
            ->assertJsonPath('data.adalah_orang_tua_atau_dewasa', true)
            ->assertJsonPath('data.nama_ayah', 'Dedi Kusuma')
            ->assertJsonPath('data.nama_ibu', 'Nani Suryani')
            ->assertJsonPath('data.pekerjaan_ayah', null);
    }

    public function test_ekstraksi_kk_target_tidak_ditemukan_memicu_peringatan_dan_pilihan_manual(): void
    {
        PengaturanSitus::tetapkan('gemini_api_key', 'AIzaTestDummyKey123');
        PengaturanSitus::tetapkan('gemini_model', 'gemini-3.8-flash');

        Http::fake([
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.8-flash:generateContent' => Http::response([
                'candidates' => [[
                    'content' => ['parts' => [['text' => json_encode($this->sampelPayloadKkKeluarga())]]],
                ]],
            ], 200),
        ]);

        $file = UploadedFile::fake()->image('kk.jpg', 800, 600);
        $res = $this->actingAs($this->admin)
            ->postJson(route('admin.buku_induk.ekstrak_dokumen'), [
                'dokumen' => $file,
                'target_nama' => 'Nama Orang Lain',
                'target_nik' => '9999999999999999',
            ]);

        $res->assertStatus(200)
            ->assertJsonPath('sukses', true)
            ->assertJsonPath('data.status_pemilihan', 'perlu_pilihan_manual')
            ->assertJsonPath('data.perlu_pilih_anggota', true)
            ->assertJsonPath('data.nama_lengkap', null);

        $this->assertStringContainsString('tidak cocok', (string) $res->json('data.peringatan_validasi'));
    }

    public function test_halaman_tambah_dan_edit_buku_induk_merender_panel_vision_ai_pemilih_anggota(): void
    {
        $resBuat = $this->actingAs($this->admin)->get(route('admin.buku_induk.buat'));
        $resBuat->assertStatus(200)
            ->assertSee('Pilih Peserta Didik dari Daftar Anggota Kartu Keluarga')
            ->assertSee('target_nama')
            ->assertSee('target_nik');

        Role::firstOrCreate(['name' => 'murid', 'guard_name' => 'web']);
        $penggunaMurid = Pengguna::create([
            'nama' => 'Budi Wijaya',
            'nama_pengguna' => 'budi_edit_ai',
            'email' => 'budi_edit_ai@test.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'murid',
            'status' => 'aktif',
        ]);
        $penggunaMurid->assignRole('murid');

        $murid = Murid::create([
            'pengguna_id' => $penggunaMurid->id,
            'nomor_register' => 'REG-2026-00123',
            'nomor_induk' => '26010123',
            'nik' => '3273010101120004',
            'nama_lengkap' => 'Budi Wijaya',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2012-11-25',
            'alamat_lengkap' => 'Jl. Merdeka',
            'nomor_wa' => '081234567890',
            'program_pendidikan' => 'Paket B',
            'tingkat_kelas' => '7',
            'status_murid' => 'aktif',
        ]);

        $resEdit = $this->actingAs($this->admin)->get(route('admin.buku_induk.edit', $murid));
        $resEdit->assertStatus(200)
            ->assertSee('Pilih Peserta Didik dari Daftar Anggota Kartu Keluarga')
            ->assertSee('Budi Wijaya')
            ->assertSee('3273010101120004');
    }

    public function test_ekstraksi_dokumen_non_kk_memberi_peringatan_jika_nik_target_berbeda(): void
    {
        PengaturanSitus::tetapkan('gemini_api_key', 'AIzaTestDummyKey123');
        PengaturanSitus::tetapkan('gemini_model', 'gemini-3.8-flash');

        Http::fake([
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-3.8-flash:generateContent' => Http::response([
                'candidates' => [[
                    'content' => ['parts' => [['text' => json_encode([
                        'jenis_dokumen' => 'AKTA_KELAHIRAN',
                        'nama_lengkap' => 'Andi Wijaya',
                        'nik' => '3273010101080003',
                    ])]]],
                ]],
            ], 200),
        ]);

        $file = UploadedFile::fake()->image('akta.jpg', 500, 500);
        $res = $this->actingAs($this->admin)
            ->postJson(route('admin.buku_induk.ekstrak_dokumen'), [
                'dokumen' => $file,
                'target_nama' => 'Budi Wijaya',
                'target_nik' => '3273010101120004',
            ]);

        $res->assertStatus(200)
            ->assertJsonPath('sukses', true)
            ->assertJsonPath('data.perlu_pilih_anggota', false);

        $this->assertStringContainsString('berbeda dengan NIK target', (string) $res->json('data.peringatan_validasi'));
    }
}
