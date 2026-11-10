<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\DokumenMurid;
use App\Models\MataPelajaran;
use App\Models\Murid;
use App\Models\NilaiAkademik;
use App\Models\PenggajianTutor;
use App\Models\Pengguna;
use App\Models\RaporAkademik;
use App\Models\Rombel;
use App\Models\SkPenggajianTutor;
use App\Models\TahunAjaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AuditKeamananDanIntegritasSistemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'murid', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'orang_tua', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'tutor', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'kepala_sekolah', 'guard_name' => 'web']);
    }

    private function createMurid(array $overrides = []): Murid
    {
        static $counter = 1;
        $idx = str_pad((string) $counter++, 4, '0', STR_PAD_LEFT);

        return Murid::create(array_merge([
            'nomor_register' => "REG-2026-AUDIT-{$idx}",
            'nama_lengkap' => "Murid Audit {$idx}",
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2008-01-01',
            'nomor_wa' => "08123456{$idx}",
            'alamat_lengkap' => 'Jl. Merdeka No. 45, Bandung',
            'program_pendidikan' => 'Paket C',
            'tingkat_kelas' => '10',
            'status_murid' => 'aktif',
            'status_siswa' => 'aktif',
            'is_dikunci' => false,
        ], $overrides));
    }

    public function test_orang_tua_cannot_delete_document_belonging_to_another_parent(): void
    {
        $waliA = Pengguna::create([
            'nama' => 'Orang Tua A',
            'nama_pengguna' => 'wali_a',
            'email' => 'wali_a@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'orang_tua',
            'status' => 'aktif',
        ]);
        $waliA->assignRole('orang_tua');

        $waliB = Pengguna::create([
            'nama' => 'Orang Tua B',
            'nama_pengguna' => 'wali_b',
            'email' => 'wali_b@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'orang_tua',
            'status' => 'aktif',
        ]);
        $waliB->assignRole('orang_tua');

        $muridB = $this->createMurid([
            'wali_id' => $waliB->id,
        ]);

        $dokumenB = DokumenMurid::create([
            'murid_id' => $muridB->id,
            'jenis_dokumen' => 'kartu_keluarga',
            'nama_berkas' => 'kk_b.pdf',
            'path_berkas' => 'dokumen/kk_b.pdf',
            'format_berkas' => 'pdf',
        ]);

        // Orang tua A mencoba menghapus dokumen milik murid dari Orang Tua B
        $response = $this->actingAs($waliA)->delete(route('orangtua.dokumen.hapus', $dokumenB->id));
        $response->assertStatus(403);

        $this->assertDatabaseHas('dokumen_murid', ['id' => $dokumenB->id]);
    }

    public function test_admin_cannot_delete_rombel_if_rapor_exists(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin Utama',
            'nama_pengguna' => 'admin_rombel',
            'email' => 'admin_rombel@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $admin->assignRole('admin');

        $ta = TahunAjaran::create([
            'kode' => '2026-GANJIL',
            'nama' => '2026/2027 Ganjil',
            'semester' => 'ganjil',
            'tanggal_mulai' => '2026-07-01',
            'tanggal_selesai' => '2026-12-31',
            'is_aktif' => true,
        ]);

        $rombel = Rombel::create([
            'nama_rombel' => 'Paket C Tingkat 5',
            'program' => 'Paket C',
            'tingkat' => 'Tingkat 5',
            'tahun_ajaran_id' => $ta->id,
        ]);

        $murid = $this->createMurid();

        RaporAkademik::create([
            'murid_id' => $murid->id,
            'rombel_id' => $rombel->id,
            'tahun_ajaran_id' => $ta->id,
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.akademik.rombel.hapus', $rombel->id));
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('rombel', ['id' => $rombel->id]);
    }

    public function test_admin_cannot_delete_mata_pelajaran_if_student_scores_exist(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin Utama Mapel',
            'nama_pengguna' => 'admin_mapel',
            'email' => 'admin_mapel@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $admin->assignRole('admin');

        $mapel = MataPelajaran::create([
            'kode_mapel' => 'MAT-C',
            'nama_mapel' => 'Matematika Paket C',
            'program' => 'Paket C',
            'kkm' => 75,
        ]);

        $ta = TahunAjaran::create([
            'kode' => '2026-MAPEL',
            'nama' => '2026/2027 Mapel',
            'semester' => 'ganjil',
            'tanggal_mulai' => '2026-07-01',
            'tanggal_selesai' => '2026-12-31',
            'is_aktif' => true,
        ]);

        $rombel = Rombel::create([
            'nama_rombel' => 'Kelas Mapel',
            'program' => 'Paket C',
            'tingkat' => 'Tingkat 5',
            'tahun_ajaran_id' => $ta->id,
        ]);

        $murid = $this->createMurid();

        $rapor = RaporAkademik::create([
            'murid_id' => $murid->id,
            'rombel_id' => $rombel->id,
            'tahun_ajaran_id' => $ta->id,
        ]);

        NilaiAkademik::create([
            'rapor_akademik_id' => $rapor->id,
            'mata_pelajaran_id' => $mapel->id,
            'nilai_pengetahuan' => 80,
            'nilai_keterampilan' => 85,
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.akademik.mapel.hapus', $mapel->id));
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('mata_pelajaran', ['id' => $mapel->id]);
    }

    public function test_admin_cannot_delete_active_tahun_ajaran(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin Utama TA',
            'nama_pengguna' => 'admin_ta',
            'email' => 'admin_ta@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $admin->assignRole('admin');

        $taAktif = TahunAjaran::create([
            'kode' => '2026-ACTIVE',
            'nama' => '2026/2027 Berjalan',
            'semester' => 'ganjil',
            'tanggal_mulai' => '2026-07-01',
            'tanggal_selesai' => '2026-12-31',
            'is_aktif' => true,
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.akademik.tahun_ajaran.hapus', $taAktif->id));
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('tahun_ajaran', ['id' => $taAktif->id]);
    }

    public function test_admin_cannot_delete_tutor_with_payroll_history(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin User Manager',
            'nama_pengguna' => 'admin_usr_mgr',
            'email' => 'admin_usr_mgr@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $admin->assignRole('admin');

        $tutor = Pengguna::create([
            'nama' => 'Tutor Bersejarah',
            'nama_pengguna' => 'tutor_sejarah',
            'email' => 'tutor_sejarah@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'tutor',
            'status' => 'aktif',
        ]);
        $tutor->assignRole('tutor');

        $sk = SkPenggajianTutor::create([
            'nomor_sk' => 'SK/2026/001',
            'judul_sk' => 'SK Honorarium 2026',
            'berlaku_mulai' => '2026-07-01',
            'is_aktif' => true,
        ]);

        PenggajianTutor::create([
            'sk_penggajian_tutor_id' => $sk->id,
            'tutor_id' => $tutor->id,
            'periode_bulan' => 7,
            'periode_tahun' => 2026,
            'grand_total_diterima' => 1500000,
            'status' => 'dibayarkan',
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.pengguna.hapus', $tutor->id));
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('pengguna', ['id' => $tutor->id]);
    }

    public function test_multi_role_boundary_enforcement(): void
    {
        $muridUser = Pengguna::create([
            'nama' => 'Murid Uji Batas',
            'nama_pengguna' => 'murid_batas',
            'email' => 'murid_batas@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'murid',
            'status' => 'aktif',
        ]);
        $muridUser->assignRole('murid');

        $tutorUser = Pengguna::create([
            'nama' => 'Tutor Uji Batas',
            'nama_pengguna' => 'tutor_batas',
            'email' => 'tutor_batas@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'tutor',
            'status' => 'aktif',
        ]);
        $tutorUser->assignRole('tutor');

        // Murid tidak boleh mengakses area penilaian tutor (HTTP 403 Forbidden)
        $responseMuridKeTutor = $this->actingAs($muridUser)->get(route('tutor.nilai'));
        $responseMuridKeTutor->assertStatus(403);

        // Murid tidak boleh mengakses manajemen pengguna admin (HTTP 403 Forbidden)
        $responseMuridKeAdmin = $this->actingAs($muridUser)->get(route('admin.pengguna.index'));
        $responseMuridKeAdmin->assertStatus(403);

        // Tutor tidak boleh mengakses halaman pengguna admin (HTTP 403 Forbidden)
        $responseTutorKeAdmin = $this->actingAs($tutorUser)->get(route('admin.pengguna.index'));
        $responseTutorKeAdmin->assertStatus(403);
    }
}
