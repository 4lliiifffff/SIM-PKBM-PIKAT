<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\GaleriMedia;
use App\Models\PengaturanSitus;
use App\Models\Pengguna;
use App\Models\Postingan;
use App\Models\ProgramPendidikan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CmsLengkapSuperAdminTest extends TestCase
{
    use RefreshDatabase;

    protected Pengguna $superAdmin;
    protected Pengguna $adminBiasa;
    protected Pengguna $tutor;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'tutor', 'guard_name' => 'web']);

        $this->superAdmin = Pengguna::create([
            'nama'          => 'Super Admin CMS',
            'nama_pengguna' => 'superadmin_cms',
            'email'         => 'superadmin_cms@test.com',
            'kata_sandi'    => Hash::make('password123'),
            'peran'         => 'super_admin',
            'status'        => 'aktif',
        ]);
        $this->superAdmin->assignRole('super_admin');

        $this->adminBiasa = Pengguna::create([
            'nama'          => 'Admin CMS',
            'nama_pengguna' => 'admin_cms',
            'email'         => 'admin_cms@test.com',
            'kata_sandi'    => Hash::make('password123'),
            'peran'         => 'admin',
            'status'        => 'aktif',
        ]);
        $this->adminBiasa->assignRole('admin');

        $this->tutor = Pengguna::create([
            'nama'          => 'Tutor Test',
            'nama_pengguna' => 'tutor_cms',
            'email'         => 'tutor_cms@test.com',
            'kata_sandi'    => Hash::make('password123'),
            'peran'         => 'tutor',
            'status'        => 'aktif',
        ]);
        $this->tutor->assignRole('tutor');
    }

    public function test_super_admin_dapat_mengakses_pusat_kendali_cms_hub(): void
    {
        $response = $this->actingAs($this->superAdmin)->get('/admin/cms');

        $response->assertStatus(200);
        $response->assertSee('Pusat Kendali CMS');
        $response->assertSee('Super Admin CMS Hub');
    }

    public function test_super_admin_dapat_mengubah_pengaturan_situs_dan_identitas(): void
    {
        $response = $this->actingAs($this->superAdmin)->post('/admin/cms/pengaturan', [
            'nama_lembaga'       => 'PKBM Pintar Berbakat Unggul',
            'tagline_lembaga'    => 'Pendidikan Untuk Semua',
            'wa_admin_phone'     => '6281299887766',
            'email_lembaga'      => 'info@pintarberbakat.sch.id',
            'nama_kepala_pkbm'   => 'Dr. H. Ahmad Fauzi, M.Pd.',
            'sambutan_kepala_pkbm' => 'Selamat datang di portal resmi PKBM Pintar Berbakat.',
        ]);

        $response->assertSessionHas('sukses');
        $this->assertEquals('PKBM Pintar Berbakat Unggul', PengaturanSitus::ambil('nama_lembaga'));
        $this->assertEquals('6281299887766', PengaturanSitus::ambil('wa_admin_phone'));
        $this->assertEquals('Dr. H. Ahmad Fauzi, M.Pd.', PengaturanSitus::ambil('nama_kepala_pkbm'));
    }

    public function test_super_admin_dapat_mengelola_foto_galeri(): void
    {
        Storage::fake('public');
        $gambarMock = UploadedFile::fake()->image('kegiatan_outbound.jpg', 1200, 600);

        // 1. Simpan Foto Galeri baru
        $response = $this->actingAs($this->superAdmin)->post('/admin/cms/galeri', [
            'judul'     => 'Foto Kegiatan Outbound 2026',
            'tipe'      => 'foto_galeri',
            'gambar'    => $gambarMock,
            'deskripsi' => 'Dokumentasi outbound murid PKBM Pintar Berbakat',
            'kategori'  => 'Ekstrakulikuler',
            'urutan'    => 1,
        ]);

        $response->assertSessionHas('sukses');
        $this->assertDatabaseHas('galeri_media', [
            'judul'    => 'Foto Kegiatan Outbound 2026',
            'tipe'     => 'foto_galeri',
            'kategori' => 'Ekstrakulikuler',
        ]);

        $foto = GaleriMedia::where('judul', 'Foto Kegiatan Outbound 2026')->firstOrFail();

        // 2. Toggle Status Aktif
        $this->actingAs($this->superAdmin)->patch("/admin/cms/galeri/{$foto->id}/status");
        $foto->refresh();
        $this->assertFalse($foto->is_aktif);

        // 3. Update Foto
        $this->actingAs($this->superAdmin)->put("/admin/cms/galeri/{$foto->id}", [
            'judul'     => 'Foto Kegiatan Outbound 2026 Update',
            'tipe'      => 'foto_galeri',
            'deskripsi' => 'Deskripsi baru foto',
        ]);

        $this->assertDatabaseHas('galeri_media', [
            'id'    => $foto->id,
            'judul' => 'Foto Kegiatan Outbound 2026 Update',
        ]);

        // 4. Hapus Foto
        $this->actingAs($this->superAdmin)->delete("/admin/cms/galeri/{$foto->id}");
        $this->assertDatabaseMissing('galeri_media', ['id' => $foto->id]);
    }

    public function test_super_admin_dapat_menerbitkan_berita_postingan(): void
    {
        $response = $this->actingAs($this->superAdmin)->post('/admin/cms/postingan', [
            'judul'    => 'Pengumuman Kelulusan Paket C 2026',
            'kategori' => 'pengumuman',
            'konten'   => 'Selamat kepada seluruh siswa Paket C yang telah dinyatakan Lulus.',
        ]);

        $response->assertRedirect('/admin/cms/postingan');
        $this->assertDatabaseHas('postingan', [
            'judul'    => 'Pengumuman Kelulusan Paket C 2026',
            'kategori' => 'pengumuman',
            'status'   => 'terbit',
        ]);
    }

    public function test_super_admin_dapat_mengelola_program_pendidikan(): void
    {
        $response = $this->actingAs($this->superAdmin)->post('/admin/cms/program', [
            'judul'             => 'Paket C Kesetaraan SMA',
            'deskripsi_singkat' => 'Program pendidikan kesetaraan jenjang SMA sederajat.',
        ]);

        $response->assertSessionHas('sukses');
        $this->assertDatabaseHas('program_pendidikan', [
            'judul' => 'Paket C Kesetaraan SMA',
        ]);
    }

    public function test_super_admin_dapat_mengelola_faq_publik(): void
    {
        $response = $this->actingAs($this->superAdmin)->post('/admin/cms/faq', [
            'pertanyaan' => 'Apakah ijazah Kesetaraan PKBM diakui negara?',
            'jawaban'    => 'Ya, ijazah Kesetaraan Paket A, B, C resmi dan diakui oleh Kementerian Pendidikan.',
        ]);

        $response->assertSessionHas('sukses');
        $this->assertDatabaseHas('faq', [
            'pertanyaan' => 'Apakah ijazah Kesetaraan PKBM diakui negara?',
        ]);
    }

    public function test_tutor_tidak_dapat_mengakses_cms(): void
    {
        $response = $this->actingAs($this->tutor)->get('/admin/cms');

        $response->assertStatus(403);
    }

    public function test_beranda_publik_menampilkan_data_cms(): void
    {
        GaleriMedia::create([
            'judul'      => 'Hero Slide Publik Test',
            'tipe'       => 'hero_slide',
            'gambar_url' => '/storage/test.webp',
            'is_aktif'   => true,
            'urutan'     => 1,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('SIMPIKAT');
    }
}
