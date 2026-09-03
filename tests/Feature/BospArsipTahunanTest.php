<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\BospArsipTahunan;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class BospArsipTahunanTest extends TestCase
{
    use RefreshDatabase;

    protected Pengguna $admin;
    protected Pengguna $tutor;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'tutor', 'guard_name' => 'web']);

        $this->admin = Pengguna::create([
            'nama'          => 'Admin BOSP',
            'nama_pengguna' => 'admin_bosp',
            'email'         => 'admin_bosp@test.com',
            'kata_sandi'    => Hash::make('password123'),
            'peran'         => 'admin',
            'status'        => 'aktif',
        ]);
        $this->admin->assignRole('admin');

        $this->tutor = Pengguna::create([
            'nama'          => 'Tutor Pengajar',
            'nama_pengguna' => 'tutor_pengajar',
            'email'         => 'tutor_pengajar@test.com',
            'kata_sandi'    => Hash::make('password123'),
            'peran'         => 'tutor',
            'status'        => 'aktif',
        ]);
        $this->tutor->assignRole('tutor');
    }

    public function test_admin_dapat_melihat_halaman_arsip_scan_bosp_tahunan(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.bosp.index', ['tahun' => 2026, 'tab' => 'arsip_tahunan']));
        $response->assertStatus(200);
        $response->assertSee('Arsip Dokumen Scan BOSP Tahunan', false);
        $response->assertSee('Status Kepatuhan Arsip', false);
        $response->assertSee('Scan Bundel Lengkap Dokumen LPJ', false);
        $response->assertSee('Scan SPTJM Bermaterai', false);
    }

    public function test_admin_dapat_mengunggah_berkas_scan_arsip_tahunan(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->admin)->post(route('admin.bosp.arsip.simpan'), [
            'tahun_anggaran'   => 2026,
            'tahap'            => 'tahunan',
            'kategori_dokumen' => 'lpj_lengkap_ttd',
            'judul_dokumen'    => 'Scan LPJ BOSP 2026 Lengkap TTD dan Cap Basah',
            'nomor_dokumen'    => '421.9/088/PKBM/2026',
            'tanggal_dokumen'  => '2026-06-30',
            'berkas'           => UploadedFile::fake()->create('lpj_scan_2026.pdf', 3500, 'application/pdf'),
            'keterangan'       => 'Bundel LPJ fisik telah diverifikasi.',
        ]);

        $response->assertRedirect(route('admin.bosp.index', ['tahun' => 2026, 'tab' => 'arsip_tahunan']));
        $response->assertSessionHas('sukses');

        $this->assertDatabaseHas('bosp_arsip_tahunan', [
            'tahun_anggaran'   => 2026,
            'kategori_dokumen' => 'lpj_lengkap_ttd',
            'judul_dokumen'    => 'Scan LPJ BOSP 2026 Lengkap TTD dan Cap Basah',
            'nomor_dokumen'    => '421.9/088/PKBM/2026',
            'diunggah_oleh'    => $this->admin->id,
        ]);

        $arsip = BospArsipTahunan::where('kategori_dokumen', 'lpj_lengkap_ttd')->first();
        $this->assertNotNull($arsip);
        Storage::disk('public')->assertExists($arsip->file_url);
    }

    public function test_validasi_upload_berkas_scan_wajib_dan_tipe_file_didukung(): void
    {
        Storage::fake('public');

        // File non-dokumen (misal .exe)
        $response = $this->actingAs($this->admin)->post(route('admin.bosp.arsip.simpan'), [
            'tahun_anggaran'   => 2026,
            'tahap'            => 'tahunan',
            'kategori_dokumen' => 'sptjm_materai',
            'judul_dokumen'    => 'Test File Ilegal',
            'berkas'           => UploadedFile::fake()->create('virus.exe', 100),
        ]);

        $response->assertSessionHasErrors('berkas');
    }

    public function test_admin_dapat_menghapus_berkas_scan_arsip_tahunan(): void
    {
        Storage::fake('public');

        $fakeFile = UploadedFile::fake()->create('sptjm.pdf', 500, 'application/pdf');
        $fileUrl = $fakeFile->store('bosp/arsip/2026', 'public');

        $arsip = BospArsipTahunan::create([
            'tahun_anggaran'   => 2026,
            'tahap'            => 'tahap_1',
            'kategori_dokumen' => 'sptjm_materai',
            'judul_dokumen'    => 'SPTJM Bermaterai 2026',
            'file_url'         => $fileUrl,
            'ukuran_file'      => 512000,
            'tipe_mime'        => 'application/pdf',
            'diunggah_oleh'    => $this->admin->id,
        ]);

        Storage::disk('public')->assertExists($fileUrl);

        $response = $this->actingAs($this->admin)->delete(route('admin.bosp.arsip.hapus', $arsip));
        $response->assertRedirect(route('admin.bosp.index', ['tahun' => 2026, 'tab' => 'arsip_tahunan']));
        $response->assertSessionHas('sukses');

        $this->assertDatabaseMissing('bosp_arsip_tahunan', ['id' => $arsip->id]);
        Storage::disk('public')->assertMissing($fileUrl);
    }

    public function test_admin_dapat_mengunduh_bundel_zip_arsip_tahunan(): void
    {
        Storage::fake('public');

        $fakeFile = UploadedFile::fake()->create('lpj.pdf', 500, 'application/pdf');
        $fileUrl = $fakeFile->store('bosp/arsip/2026', 'public');

        BospArsipTahunan::create([
            'tahun_anggaran'   => 2026,
            'tahap'            => 'tahunan',
            'kategori_dokumen' => 'lpj_lengkap_ttd',
            'judul_dokumen'    => 'LPJ Bundel 2026',
            'file_url'         => $fileUrl,
            'ukuran_file'      => 512000,
            'tipe_mime'        => 'application/pdf',
            'diunggah_oleh'    => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.bosp.arsip.download_zip', 2026));
        $response->assertStatus(200);
        $this->assertStringContainsString('application/zip', (string) $response->headers->get('content-type'));
    }

    public function test_non_admin_dilarang_mengakses_arsip_bosp(): void
    {
        $response = $this->actingAs($this->tutor)->get(route('admin.bosp.index', ['tab' => 'arsip_tahunan']));
        $response->assertStatus(403);
    }
}
