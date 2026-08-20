<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Pengguna;
use App\Models\PenilaianAkreditasiAsesor;
use App\Models\PesertaDidik;
use App\Models\RaporAkademik;
use App\Models\TahunAjaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AsesorPortalTest extends TestCase
{
    use RefreshDatabase;

    private Pengguna $asesor;
    private Pengguna $admin;
    private Pengguna $siswaUser;

    protected function setUp(): void
    {
        parent::setUp();

        // Roles
        Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'tutor', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'peserta_didik', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'orang_tua', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'asesor', 'guard_name' => 'web']);

        $this->asesor = Pengguna::create([
            'nama'          => 'Dr. Bambang Asesor',
            'nama_pengguna' => 'asesor_test',
            'email'         => 'asesor.test@banpnf.test',
            'kata_sandi'    => Hash::make('12345678'),
            'peran'         => 'asesor',
            'status'        => 'aktif',
        ]);
        $this->asesor->assignRole('asesor');

        $this->admin = Pengguna::create([
            'nama'          => 'Admin PKBM',
            'nama_pengguna' => 'admin_test',
            'email'         => 'admin.test@pkbm.test',
            'kata_sandi'    => Hash::make('12345678'),
            'peran'         => 'admin',
            'status'        => 'aktif',
        ]);
        $this->admin->assignRole('admin');

        $this->siswaUser = Pengguna::create([
            'nama'          => 'Siswa Pintar',
            'nama_pengguna' => 'siswa_test',
            'email'         => 'siswa.test@pkbm.test',
            'kata_sandi'    => Hash::make('12345678'),
            'peran'         => 'peserta_didik',
            'status'        => 'aktif',
        ]);
        $this->siswaUser->assignRole('peserta_didik');
    }

    public function test_asesor_login_berhasil_dialihkan_ke_dashboard_asesor(): void
    {
        $res = $this->post(route('auth.masuk.proses'), [
            'nama_pengguna' => 'asesor_test',
            'kata_sandi'    => '12345678',
        ]);

        $res->assertRedirect(route('asesor.dashboard'));
    }

    public function test_asesor_bisa_mengakses_dashboard(): void
    {
        $this->actingAs($this->asesor);

        $resDashboard = $this->get(route('asesor.dashboard'));
        $resDashboard->assertStatus(200);
        $resDashboard->assertSee('Dashboard Asesmen');
        $resDashboard->assertSee('Standar Kompetensi Lulusan');
    }

    public function test_asesor_bisa_mengakses_standar(): void
    {
        $this->actingAs($this->asesor);

        $resStd = $this->get(route('asesor.standar.tampil', 1));
        $resStd->assertStatus(200);
        $resStd->assertSee('Daftar Butir Instrumen Akreditasi');
    }

    public function test_asesor_bisa_menginput_penilaian_dan_rekomendasi_butir(): void
    {
        $this->actingAs($this->asesor);

        // Buka butir 5
        $resButir = $this->get(route('asesor.butir.tampil', 5));
        $resButir->assertStatus(200);
        $resButir->assertSee('Struktur Kurikulum Program');

        // Simpan nilai
        $resPost = $this->post(route('asesor.butir.nilai', 5), [
            'status_kelayakan'    => 'memenuhi',
            'skor'                => 95,
            'catatan_rekomendasi' => 'Dokumen struktur kurikulum sangat lengkap dan sesuai standar PNF.',
        ]);

        $resPost->assertRedirect();
        $this->assertDatabaseHas('penilaian_akreditasi_asesor', [
            'asesor_id'           => $this->asesor->id,
            'butir_nomor'         => 5,
            'status_kelayakan'    => 'memenuhi',
            'skor'                => 95,
            'catatan_rekomendasi' => 'Dokumen struktur kurikulum sangat lengkap dan sesuai standar PNF.',
        ]);
    }

    public function test_asesor_bisa_melihat_buku_induk_dan_laporan(): void
    {
        // Buat data siswa
        $peserta = PesertaDidik::create([
            'pengguna_id'        => $this->siswaUser->id,
            'nomor_register'     => 'REG-AUDIT-001',
            'nama_lengkap'       => 'Siswa Pintar',
            'nik'                => '3171000000000001',
            'nisn'               => '0099999999',
            'jenis_kelamin'      => 'L',
            'tempat_lahir'       => 'Jakarta',
            'tanggal_lahir'      => '2008-01-01',
            'nama_ibu_kandung'   => 'Ibu Kandung',
            'nomor_wa'           => '081234567890',
            'alamat_lengkap'     => 'Jl. Pendidikan No. 10',
            'program_pendidikan' => 'Paket C',
            'tingkat_kelas'      => 10,
            'status_siswa'       => 'aktif',
            'is_dikunci'         => true,
        ]);

        $this->actingAs($this->asesor);

        $resBuku = $this->get(route('asesor.buku_induk.index'));
        $resBuku->assertStatus(200);
        $resBuku->assertSee('REG-AUDIT-001');

        $resDetail = $this->get(route('asesor.buku_induk.tampil', $peserta->id));
        $resDetail->assertStatus(200);
        $resDetail->assertSee('Siswa Pintar');

        $resLaporan = $this->get(route('asesor.laporan.index'));
        $resLaporan->assertStatus(200);
        $resLaporan->assertSee('Berita Acara', false);

        $resCetak = $this->get(route('asesor.laporan.cetak'));
        $resCetak->assertStatus(200);
        $resCetak->assertSee('BERITA ACARA ASESMEN VISITASI SATUAN PKBM', false);
    }

    public function test_asesor_dilarang_mengakses_rute_admin_dan_mutasi_data(): void
    {
        $this->actingAs($this->asesor);

        // Asesor mencoba masuk dashboard admin
        $resAdmin = $this->get(route('admin.dashboard'));
        $resAdmin->assertStatus(403);

        // Asesor mencoba mengakses manajemen pengguna admin
        $resPengguna = $this->get(route('admin.pengguna.index'));
        $resPengguna->assertStatus(403);
    }

    public function test_non_asesor_dilarang_mengakses_portal_asesor(): void
    {
        $this->actingAs($this->siswaUser);

        $res = $this->get(route('asesor.dashboard'));
        $res->assertStatus(403);
    }
}
