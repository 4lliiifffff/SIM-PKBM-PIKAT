<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Pengguna;
use App\Models\ProfilPimpinan;
use App\Models\ProgramPendidikan;
use App\Models\TahunAjaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AkreditasiTest extends TestCase
{
    use RefreshDatabase;

    protected Pengguna $admin;

    protected function setUp(): void
    {
        parent::setUp();

        
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'tutor', 'guard_name' => 'web']);

        $this->admin = Pengguna::create([
            'nama'          => 'Admin Akreditasi',
            'nama_pengguna' => 'admin_akreditasi',
            'email'         => 'admin_akreditasi@test.com',
            'kata_sandi'    => Hash::make('password123'),
            'peran'         => 'admin',
            'status'        => 'aktif',
        ]);
        $this->admin->assignRole('admin');

        // Buat data referensi
        TahunAjaran::create([
            'kode'            => '2026-GANJIL',
            'nama'            => '2026/2027 Ganjil',
            'semester'        => 'ganjil',
            'is_aktif'        => true,
            'tanggal_mulai'   => '2026-07-01',
            'tanggal_selesai' => '2026-12-31',
        ]);

        ProgramPendidikan::create([
            'kode_program'      => 'paket_c',
            'judul'             => 'Pendidikan Kesetaraan Paket C',
            'slug'              => 'paket-c',
            'deskripsi_singkat' => 'Setara SMA',
            'deskripsi_lengkap' => 'Program pendidikan kesetaraan tingkat menengah atas.',
            'skl'               => 'Mampu menguasai kompetensi lulusan tingkat SMA.',
            'is_aktif'          => true,
        ]);
    }

    public function test_dashboard_utama_admin_dapat_diakses(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Kepatuhan 8 Standar SNP');
        $response->assertSee('chartStandarAkreditasi');
    }

    public function test_dashboard_akreditasi_dapat_diakses(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.akreditasi.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Kesiapan 8 Standar Akreditasi');
    }

    public function test_halaman_profil_pimpinan_dapat_diakses(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.akreditasi.profil_pimpinan'));
        $response->assertStatus(200);
        $response->assertSee('Profil Pimpinan');
    }

    public function test_halaman_struktur_organisasi_dapat_diakses(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.akreditasi.struktur_organisasi'));
        $response->assertStatus(200);
        $response->assertSee('Struktur Organisasi');
    }

    public function test_halaman_forum_masyarakat_dapat_diakses(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.akreditasi.forum_masyarakat'));
        $response->assertStatus(200);
        $response->assertSee('Forum Masyarakat');
    }

    public function test_halaman_mitra_kerjasama_dapat_diakses(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.akreditasi.mitra_kerjasama'));
        $response->assertStatus(200);
        $response->assertSee('Mitra Kerjasama');
    }

    public function test_halaman_kurikulum_dapat_diakses(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.akreditasi.kurikulum.index'));
        $response->assertStatus(200);
        $response->assertSee('Kurikulum & Pembelajaran');
    }

    public function test_halaman_sarpras_dapat_diakses(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.akreditasi.sarpras.index'));
        $response->assertStatus(200);
        $response->assertSee('Sarana & Prasarana');
    }

    public function test_halaman_pengelolaan_dapat_diakses(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.akreditasi.pengelolaan.index'));
        $response->assertStatus(200);
        $response->assertSee('Pengelolaan Lembaga');
    }

    public function test_halaman_keuangan_dapat_diakses(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.keuangan.index'));
        $response->assertStatus(200);
        $response->assertSee('Buku Kas');
    }

    public function test_dapat_menambah_profil_pimpinan(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');

        $response = $this->actingAs($this->admin)->post(route('admin.akreditasi.profil_pimpinan.simpan'), [
            'nama'                 => 'Drs. H. Ahmad Sudrajat, M.Pd.',
            'jabatan'              => 'Kepala PKBM',
            'pendidikan_terakhir'  => 'S2',
            'gelar_akademik'       => 'M.Pd.',
            'institusi_pendidikan' => 'Universitas Pendidikan Indonesia',
            'tahun_lulus'          => 2015,
            'foto'                 => \Illuminate\Http\UploadedFile::fake()->image('pimpinan.jpg'),
            'urutan'               => 1,
        ]);

        $response->assertRedirect(route('admin.akreditasi.profil_pimpinan'));
        $this->assertDatabaseHas('profil_pimpinan', [
            'nama'    => 'Drs. H. Ahmad Sudrajat, M.Pd.',
            'jabatan' => 'Kepala PKBM',
        ]);
    }

    public function test_dapat_update_dan_hapus_profil_pimpinan(): void
    {
        $profil = \App\Models\ProfilPimpinan::create([
            'nama'                 => 'Pimpinan Awal',
            'jabatan'              => 'Ketua',
            'pendidikan_terakhir'  => 'S1',
        ]);

        $responseUpdate = $this->actingAs($this->admin)->put(route('admin.akreditasi.profil_pimpinan.update', $profil), [
            'nama'                 => 'Pimpinan Terupdate',
            'jabatan'              => 'Ketua Yayasan',
            'pendidikan_terakhir'  => 'S2',
            'urutan'               => 1,
        ]);

        $responseUpdate->assertRedirect(route('admin.akreditasi.profil_pimpinan'));
        $this->assertDatabaseHas('profil_pimpinan', [
            'id'   => $profil->id,
            'nama' => 'Pimpinan Terupdate',
        ]);

        $responseHapus = $this->actingAs($this->admin)->delete(route('admin.akreditasi.profil_pimpinan.hapus', $profil));
        $responseHapus->assertRedirect(route('admin.akreditasi.profil_pimpinan'));
        $this->assertDatabaseMissing('profil_pimpinan', [
            'id' => $profil->id,
        ]);
    }

    public function test_dapat_crud_mitra_kerjasama(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.akreditasi.mitra_kerjasama.simpan'), [
            'nama_mitra'      => 'PT Industri Maju Bersama',
            'jenis_kerjasama' => 'Penyaluran Lulusan',
            'status'          => 'aktif',
        ]);

        $response->assertRedirect(route('admin.akreditasi.mitra_kerjasama'));
        $mitra = \App\Models\MitraKerjasama::where('nama_mitra', 'PT Industri Maju Bersama')->first();
        $this->assertNotNull($mitra);

        // Update
        $this->actingAs($this->admin)->put(route('admin.akreditasi.mitra_kerjasama.update', $mitra), [
            'nama_mitra'      => 'PT Industri Maju Bersama Updated',
            'jenis_kerjasama' => 'Magang & Penyaluran',
            'status'          => 'aktif',
        ])->assertRedirect(route('admin.akreditasi.mitra_kerjasama'));

        $this->assertDatabaseHas('mitra_kerjasama', [
            'id'         => $mitra->id,
            'nama_mitra' => 'PT Industri Maju Bersama Updated',
        ]);

        // Delete
        $this->actingAs($this->admin)->delete(route('admin.akreditasi.mitra_kerjasama.hapus', $mitra))
            ->assertRedirect(route('admin.akreditasi.mitra_kerjasama'));
        $this->assertDatabaseMissing('mitra_kerjasama', ['id' => $mitra->id]);
    }

    public function test_dapat_crud_inventaris_sarpras(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.akreditasi.sarpras.inventaris.simpan'), [
            'nama_alat' => 'Laptop Lab Komputer',
            'jenis'     => 'praktik',
            'jumlah'    => 15,
            'kondisi'   => 'baik',
        ]);

        $response->assertRedirect(route('admin.akreditasi.sarpras.index'));
        $inv = \App\Models\InventarisPeralatan::where('nama_alat', 'Laptop Lab Komputer')->first();
        $this->assertNotNull($inv);

        // Update
        $this->actingAs($this->admin)->put(route('admin.akreditasi.sarpras.inventaris.update', $inv), [
            'nama_alat' => 'Laptop Lab Komputer Lenovo',
            'jenis'     => 'praktik',
            'jumlah'    => 20,
            'kondisi'   => 'baik',
        ])->assertRedirect(route('admin.akreditasi.sarpras.index'));

        $this->assertDatabaseHas('inventaris_peralatan', [
            'id'     => $inv->id,
            'jumlah' => 20,
        ]);

        // Delete
        $this->actingAs($this->admin)->delete(route('admin.akreditasi.sarpras.inventaris.hapus', $inv))
            ->assertRedirect(route('admin.akreditasi.sarpras.index'));
        $this->assertDatabaseMissing('inventaris_peralatan', ['id' => $inv->id]);
    }

    public function test_dashboard_akreditasi_menampilkan_gap_analysis_dan_daftar_butir_belum_lengkap(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.akreditasi.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Daftar Tugas Belum Lengkap');
        $response->assertSee('Cetak Rekap Kesiapan (A4)');
        $response->assertSee('Filter Kesiapan:');
        $response->assertSee('Belum Lengkap Saja');
        $response->assertSee('Kekurangan Data:');
        $response->assertViewHas('totalBelumLengkap');
        $response->assertViewHas('butirBelumLengkap');
        $response->assertViewHas('syaratButir');
    }

    public function test_halaman_cetak_audit_kesiapan_akreditasi_dapat_diakses(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.akreditasi.cetak_audit'));

        $response->assertStatus(200);
        $response->assertSee('Lembar Rekapitulasi Audit Kesiapan 8 Standar Akreditasi BAN-PDM');
        $response->assertSee('REKAPITULASI CAPAIAN PER STANDAR AKREDITASI');
        $response->assertSee('DAFTAR BUTIR YANG BELUM LENGKAP');
        $response->assertViewHas('progressStandar');
        $response->assertViewHas('butirBelumLengkap');
    }
}
