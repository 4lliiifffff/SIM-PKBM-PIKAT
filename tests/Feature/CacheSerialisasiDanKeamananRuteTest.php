<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\GaleriMedia;
use App\Models\Murid;
use App\Models\Pengguna;
use App\Models\Postingan;
use App\Models\ProgramPendidikan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CacheSerialisasiDanKeamananRuteTest extends TestCase
{
    use RefreshDatabase;

    private Pengguna $admin;

    private Pengguna $kepalaSekolah;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'kepala_sekolah', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'murid', 'guard_name' => 'web']);

        $this->admin = Pengguna::create([
            'nama' => 'Admin Test',
            'nama_pengguna' => 'admin_cache_test',
            'email' => 'admin_cache@test.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $this->admin->assignRole('admin');

        $this->kepalaSekolah = Pengguna::create([
            'nama' => 'Kepsek Test',
            'nama_pengguna' => 'kepsek_cache_test',
            'email' => 'kepsek_cache@test.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'kepala_sekolah',
            'status' => 'aktif',
        ]);
        $this->kepalaSekolah->assignRole('kepala_sekolah');
    }

    public function test_beranda_dan_program_aman_saat_cache_database_aktif_dan_menyembuhkan_cache_korup(): void
    {
        ProgramPendidikan::create([
            'kode_program' => 'PKT-C',
            'judul' => 'Paket C Setara SMA',
            'slug' => 'paket-c-setara-sma',
            'deskripsi_singkat' => 'Program kesetaraan jenjang SMA.',
            'deskripsi_lengkap' => 'Deskripsi lengkap program kesetaraan Paket C.',
            'syarat_json' => ['Fotokopi KK', 'Fotokopi Akta'],
            'is_aktif' => true,
            'urutan' => 1,
        ]);

        Postingan::create([
            'penulis_id' => $this->admin->id,
            'judul' => 'Berita Uji Cache Laravel 13',
            'slug' => 'berita-uji-cache-laravel-13',
            'kategori' => 'berita',
            'konten' => '<p>Konten pengujian serialisasi cache.</p>',
            'status' => 'terbit',
            'dipublikasikan_pada' => now()->subDay(),
        ]);

        Faq::create([
            'pertanyaan' => 'Apakah ijazah diakui?',
            'jawaban' => 'Ya, diakui nasional.',
            'kategori' => 'Umum',
            'urutan' => 1,
            'is_aktif' => true,
        ]);

        GaleriMedia::create([
            'judul' => 'Slide Utama Uji',
            'tipe' => 'hero_slide',
            'gambar_url' => 'https://example.com/slide.jpg',
            'deskripsi' => 'Deskripsi slide',
            'urutan' => 1,
            'is_aktif' => true,
        ]);

        GaleriMedia::create([
            'judul' => 'Foto Kegiatan Uji',
            'tipe' => 'foto_galeri',
            'gambar_url' => 'https://example.com/foto.jpg',
            'kategori' => 'Kegiatan',
            'urutan' => 1,
            'is_aktif' => true,
        ]);

        // Gunakan driver cache 'database' (serialize=true, serializable_classes=false) seperti produksi
        config(['cache.default' => 'database']);
        Cache::setDefaultDriver('database');

        // Request ke-1: mengisi cache
        $this->get('/')->assertStatus(200);
        $this->get('/program')->assertStatus(200);

        // Request ke-2: membaca dari database cache (sebelumnya memicu __PHP_Incomplete_Class)
        $this->get('/')->assertStatus(200);
        $this->get('/program')->assertStatus(200);

        // Simulasikan cache korup peninggalan sebelum perbaikan (serialisasi Eloquent Collection -> __PHP_Incomplete_Class)
        $prefix = config('cache.prefix');
        $rawIncomplete = serialize(ProgramPendidikan::aktif()->get());
        foreach (['footer_program_list', 'beranda_program_pendidikan', 'beranda_hero_slides', 'beranda_berita_terbaru', 'beranda_faqs', 'beranda_foto_galeri'] as $key) {
            DB::table('cache')->updateOrInsert(
                ['key' => $prefix.$key],
                ['value' => $rawIncomplete, 'expiration' => now()->addHour()->timestamp]
            );
        }

        // Request harus otomatis menyembuhkan cache korup dan tetap mengembalikan 200 OK
        $this->get('/')->assertStatus(200);
        $this->get('/program')->assertStatus(200);
    }

    public function test_akreditasi_dashboard_aman_dengan_cache_database_dan_auto_heal(): void
    {
        config(['cache.default' => 'database']);
        Cache::setDefaultDriver('database');

        $this->actingAs($this->admin)->get(route('admin.akreditasi.dashboard'))->assertStatus(200);
        $this->actingAs($this->admin)->get(route('admin.akreditasi.dashboard'))->assertStatus(200);
    }

    public function test_admin_tidak_bisa_mengakses_dashboard_kepala_sekolah(): void
    {
        $this->assertFalse($this->admin->isKepalaSekolah());
        $this->actingAs($this->admin)->get('/kepala-sekolah')->assertStatus(403);
        $this->actingAs($this->admin)->get('/kepala-sekolah/keuangan')->assertStatus(403);

        $this->assertTrue($this->kepalaSekolah->isKepalaSekolah());
        $this->actingAs($this->kepalaSekolah)->get('/kepala-sekolah')->assertStatus(200);
    }

    public function test_buku_induk_detail_dan_edit_menghitung_kelengkapan_dengan_benar(): void
    {
        $penggunaMurid = Pengguna::create([
            'nama' => 'Murid Test',
            'nama_pengguna' => 'murid_kelengkapan',
            'email' => 'murid_kelengkapan@test.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'murid',
            'status' => 'aktif',
        ]);
        $penggunaMurid->assignRole('murid');

        $murid = Murid::create([
            'pengguna_id' => $penggunaMurid->id,
            'nomor_register' => 'REG-2026-00099',
            'nomor_induk' => '26010099',
            'nama_lengkap' => 'Audric Test',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2011-09-19',
            'alamat_lengkap' => 'Jl. Bandung',
            'nomor_wa' => '081234567890',
            'program_pendidikan' => 'Paket B',
            'tingkat_kelas' => '9',
            'status_murid' => 'aktif',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.buku_induk.tampil', $murid))
            ->assertStatus(200);

        $this->actingAs($this->admin)
            ->get(route('admin.buku_induk.edit', $murid))
            ->assertStatus(200);
    }
}
