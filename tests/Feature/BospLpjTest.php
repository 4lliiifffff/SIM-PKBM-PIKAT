<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\BospBundelTahunan;
use App\Models\BospLampiranPdf;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class BospLpjTest extends TestCase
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
            'nama'          => 'Bendahara BOSP',
            'nama_pengguna' => 'bendahara_bosp',
            'email'         => 'bendahara@test.com',
            'kata_sandi'    => Hash::make('password123'),
            'peran'         => 'admin',
            'status'        => 'aktif',
        ]);
        $this->admin->assignRole('admin');

        $this->tutor = Pengguna::create([
            'nama'          => 'Tutor Budi',
            'nama_pengguna' => 'tutor_budi',
            'email'         => 'tutor@test.com',
            'kata_sandi'    => Hash::make('password123'),
            'peran'         => 'tutor',
            'status'        => 'aktif',
        ]);
        $this->tutor->assignRole('tutor');
    }

    public function test_halaman_manajemen_bosp_dapat_diakses_oleh_admin(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.bosp.index'));
        $response->assertStatus(200);
        $response->assertSee('Kearsipan & Penggabung Lampiran BOSP', false);
    }

    public function test_non_admin_tidak_dapat_mengakses_modul_bosp(): void
    {
        $response = $this->actingAs($this->tutor)->get(route('admin.bosp.index'));
        $response->assertStatus(403);
    }

    public function test_admin_dapat_mengunggah_lampiran_pdf(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->admin)->post(route('admin.bosp.lampiran.simpan'), [
            'tahun_anggaran'    => 2026,
            'tahap'             => 'tahunan',
            'kategori_lampiran' => 'sk_tim',
            'judul_dokumen'     => 'SK Tim Pelaksana BOSP 2026',
            'nomor_surat_berkas'=> '421.9/012/PKBM/2026',
            'tanggal_berkas'    => '2026-01-15',
            'berkas_pdf'        => UploadedFile::fake()->create('sk_tim.pdf', 500, 'application/pdf'),
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('sukses');

        $this->assertDatabaseHas('bosp_lampiran_pdf', [
            'tahun_anggaran'    => 2026,
            'tahap'             => 'tahunan',
            'kategori_lampiran' => 'sk_tim',
            'judul_dokumen'     => 'SK Tim Pelaksana BOSP 2026',
        ]);
    }

    public function test_admin_dapat_menghapus_lampiran_pdf(): void
    {
        Storage::fake('public');

        $lampiran = BospLampiranPdf::create([
            'tahun_anggaran'    => 2026,
            'tahap'             => 'tahunan',
            'kategori_lampiran' => 'sptjm',
            'judul_dokumen'     => 'SPTJM BOSP 2026',
            'file_pdf_path'     => 'bosp/lampiran/dummy.pdf',
            'diunggah_oleh'     => $this->admin->id,
            'jumlah_halaman'    => 1,
            'ukuran_file_byte'  => 1024,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.bosp.lampiran.hapus', $lampiran));
        $response->assertRedirect();
        $response->assertSessionHas('sukses');

        $this->assertDatabaseMissing('bosp_lampiran_pdf', ['id' => $lampiran->id]);
    }

    public function test_admin_dapat_mengunduh_zip_lampiran_bosp(): void
    {
        Storage::fake('public');

        $filePath = 'bosp/lampiran/sample.pdf';
        Storage::disk('public')->put($filePath, '%PDF-1.4 sample content');

        BospLampiranPdf::create([
            'tahun_anggaran'    => 2026,
            'tahap'             => 'tahunan',
            'kategori_lampiran' => 'rkas',
            'judul_dokumen'     => 'RKAS BOSP 2026',
            'file_pdf_path'     => $filePath,
            'diunggah_oleh'     => $this->admin->id,
            'jumlah_halaman'    => 1,
            'ukuran_file_byte'  => 1024,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.bosp.download_zip', [
            'tahun' => 2026,
            'tahap' => 'tahunan',
        ]));

        $response->assertStatus(200);
        $this->assertTrue(str_contains((string) $response->headers->get('content-type'), 'zip'));
    }
}
