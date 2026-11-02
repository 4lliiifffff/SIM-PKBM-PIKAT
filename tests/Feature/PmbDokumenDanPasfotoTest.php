<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Actions\PMB\TerimaPmbKeBukuIndukAction;
use App\Models\DokumenPesertaDidik;
use App\Models\PendaftaranPmb;
use App\Models\Pengguna;
use App\Models\PesertaDidik;
use App\Models\ProgramPendidikan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PmbDokumenDanPasfotoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['super_admin', 'admin', 'kepala_sekolah', 'asesor', 'tutor', 'murid', 'orang_tua', 'peserta_didik'] as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        ProgramPendidikan::firstOrCreate(
            ['kode_program' => 'PAKET_C'],
            [
                'judul' => 'Paket C',
                'slug' => 'paket-c',
                'deskripsi_singkat' => 'Pendidikan Kesetaraan Setara SMA',
                'deskripsi_lengkap' => 'Program pendidikan kesetaraan Paket C setara SMA/SMK.',
                'urutan' => 3,
                'is_aktif' => true,
            ]
        );
    }

    public function test_halaman_pmb_publik_menampilkan_input_rapor_terakhir(): void
    {
        $response = $this->get(route('pmb.daftar'));

        $response->assertStatus(200);
        $response->assertSee('berkas_rapor');
        $response->assertSee('Rapor Terakhir / Transkrip Nilai');
        $response->assertSee('Ijazah Terakhir / SKL');
    }

    public function test_pendaftaran_pmb_menyimpan_dokumen_rapor_terakhir_dan_pasfoto(): void
    {
        Storage::fake('public');

        $filePasfoto = UploadedFile::fake()->image('pasfoto_calon.jpg', 300, 400);
        $fileRapor = UploadedFile::fake()->create('rapor_semester_akhir.pdf', 1024, 'application/pdf');

        $response = $this->post(route('pmb.daftar.simpan'), [
            'nama_lengkap' => 'Budi Santoso',
            'nomor_wa' => '081234567890',
            'kategori_pendaftar' => 'calon_siswa',
            'tujuan_program' => 'Paket C',
            'daerah_asal' => 'Kota Bandung',
            'domisili_saat_ini' => 'Jl. Buah Batu No. 20, Bandung',
            'tanggal_lahir' => '2007-06-15',
            'apakah_luar_negeri' => 0,
            'berkas_pasfoto' => $filePasfoto,
            'berkas_rapor' => $fileRapor,
        ]);

        $response->assertStatus(200);
        $response->assertSee('Pendaftaran Berhasil!');

        $pmb = PendaftaranPmb::where('nama_lengkap', 'Budi Santoso')->first();
        $this->assertNotNull($pmb);

        // Pastikan dokumen rapor tersimpan dengan jenis dokumen yang tepat
        $dokumenRapor = DokumenPesertaDidik::where('pendaftaran_pmb_id', $pmb->id)
            ->where('jenis_dokumen', 'rapor_sebelumnya')
            ->first();
        $this->assertNotNull($dokumenRapor);
        $this->assertFalse(str_starts_with($dokumenRapor->path_berkas, 'storage/'));
        Storage::disk('public')->assertExists($dokumenRapor->path_berkas);

        // Pastikan dokumen pasfoto tersimpan
        $dokumenPasfoto = DokumenPesertaDidik::where('pendaftaran_pmb_id', $pmb->id)
            ->where('jenis_dokumen', 'pasfoto')
            ->first();
        $this->assertNotNull($dokumenPasfoto);
        $this->assertFalse(str_starts_with($dokumenPasfoto->path_berkas, 'storage/'));
        Storage::disk('public')->assertExists($dokumenPasfoto->path_berkas);
    }

    public function test_penerimaan_pmb_ke_buku_induk_tidak_menghasilkan_awalan_storage_ganda(): void
    {
        Storage::fake('public');

        $pmb = PendaftaranPmb::create([
            'nomor_pendaftaran' => 'PMB-2026-9999',
            'nama_lengkap' => 'Ahmad Fauzi',
            'nomor_wa' => '081234567891',
            'kategori_pendaftar' => 'calon_siswa',
            'tujuan_program' => 'Paket C',
            'daerah_asal' => 'Kota Bandung',
            'domisili_saat_ini' => 'Jl. Asia Afrika No. 10',
            'tanggal_lahir' => '2006-03-10',
            'status' => 'baru',
        ]);

        $pasfotoPath = 'dokumen_pmb/dummy_pasfoto.jpg';
        Storage::disk('public')->put($pasfotoPath, 'fake-image-content');

        DokumenPesertaDidik::create([
            'pendaftaran_pmb_id' => $pmb->id,
            'jenis_dokumen' => 'pasfoto',
            'nama_berkas' => 'pasfoto.jpg',
            'path_berkas' => $pasfotoPath,
            'format_berkas' => 'jpg',
        ]);

        $action = new TerimaPmbKeBukuIndukAction;
        $siswa = $action->eksekusi($pmb);

        $this->assertNotNull($siswa);
        $this->assertEquals($pasfotoPath, $siswa->pasfoto_url);
        $this->assertFalse(str_starts_with($siswa->pasfoto_url, 'storage/'));

        // Cek URL asset yang dihasilkan tidak mengandung duplikasi /storage/storage/
        $urlTampilan = asset('storage/'.$siswa->pasfoto_url);
        $this->assertStringNotContainsString('/storage/storage/', $urlTampilan);
        $this->assertStringContainsString('/storage/dokumen_pmb/dummy_pasfoto.jpg', $urlTampilan);
    }

    public function test_accessor_dan_mutator_membersihkan_awalan_storage(): void
    {
        $siswa = new PesertaDidik;
        $siswa->pasfoto_url = 'storage/dokumen_pmb/foto_murid.jpg';
        $this->assertEquals('dokumen_pmb/foto_murid.jpg', $siswa->pasfoto_url);

        $dokumen = new DokumenPesertaDidik;
        $dokumen->path_berkas = 'storage/dokumen_pmb/rapor.pdf';
        $this->assertEquals('dokumen_pmb/rapor.pdf', $dokumen->path_berkas);
    }

    public function test_admin_dapat_melihat_halaman_detail_pendaftar_pmb(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin PMB',
            'nama_pengguna' => 'admin_pmb_1',
            'email' => 'admin_pmb_1@test.com',
            'kata_sandi' => bcrypt('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $admin->syncRoles(['admin']);

        $pmb = PendaftaranPmb::create([
            'nomor_pendaftaran' => 'PMB-2026-0001',
            'nama_lengkap' => 'Dewi Sartika',
            'nomor_wa' => '081299998888',
            'kategori_pendaftar' => 'calon_siswa',
            'tujuan_program' => 'Paket C',
            'daerah_asal' => 'Kota Bandung',
            'domisili_saat_ini' => 'Jl. Braga No. 15',
            'tanggal_lahir' => '2007-02-14',
            'apakah_luar_negeri' => false,
            'catatan_pmb' => 'Pindahan dari SMA luar kota',
            'status' => 'baru',
        ]);

        DokumenPesertaDidik::create([
            'pendaftaran_pmb_id' => $pmb->id,
            'jenis_dokumen' => 'rapor_sebelumnya',
            'nama_berkas' => 'rapor_kelas10.pdf',
            'path_berkas' => 'dokumen_pmb/rapor_dewi.pdf',
            'format_berkas' => 'pdf',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.pmb.tampil', $pmb->id));

        $response->assertStatus(200);
        $response->assertSee('Dewi Sartika');
        $response->assertSee('PMB-2026-0001');
        $response->assertSee('rapor_kelas10.pdf');
        $response->assertSee('Pindahan dari SMA luar kota');
        $response->assertSee('Terima ke Buku Induk');
    }

    public function test_admin_dapat_memperbarui_status_pendaftar_pmb(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin PMB 2',
            'nama_pengguna' => 'admin_pmb_2',
            'email' => 'admin_pmb_2@test.com',
            'kata_sandi' => bcrypt('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $admin->syncRoles(['admin']);

        $pmb = PendaftaranPmb::create([
            'nomor_pendaftaran' => 'PMB-2026-0002',
            'nama_lengkap' => 'Cecep Supriatna',
            'nomor_wa' => '081277776666',
            'kategori_pendaftar' => 'calon_siswa',
            'tujuan_program' => 'Paket B',
            'daerah_asal' => 'Kota Bandung',
            'domisili_saat_ini' => 'Jl. Dago No. 12',
            'tanggal_lahir' => '2009-08-20',
            'apakah_luar_negeri' => false,
            'status' => 'baru',
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.pmb.status', $pmb->id), [
            'status' => 'diproses',
            'catatan_admin' => 'Berkas sedang diverifikasi petugas TU',
        ]);

        $response->assertRedirect();
        $pmb->refresh();
        $this->assertEquals('diproses', $pmb->status);
        $this->assertStringContainsString('Berkas sedang diverifikasi petugas TU', (string) $pmb->catatan_pmb);
    }
}
