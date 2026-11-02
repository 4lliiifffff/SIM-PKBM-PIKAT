<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Pengguna;
use App\Models\PesertaDidik;
use App\Models\RaporAkademik;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class KehadiranBukuIndukButir16Test extends TestCase
{
    use RefreshDatabase;

    private Pengguna $admin;

    private Pengguna $asesor;

    private PesertaDidik $siswa;

    private TahunAjaran $ta;

    private Rombel $rombel;

    private RaporAkademik $rapor;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'asesor', 'guard_name' => 'web']);

        $this->admin = Pengguna::create([
            'nama' => 'Admin Pengelola',
            'nama_pengguna' => 'admin_kehadiran',
            'email' => 'admin_kehadiran@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $this->admin->assignRole('admin');

        $this->asesor = Pengguna::create([
            'nama' => 'Asesor BAN-PDM',
            'nama_pengguna' => 'asesor_banpdm',
            'email' => 'asesor_banpdm@example.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'asesor',
            'status' => 'aktif',
        ]);
        $this->asesor->assignRole('asesor');

        $this->ta = TahunAjaran::create([
            'kode' => '2025/2026-GANJIL',
            'nama' => '2025/2026',
            'semester' => 'ganjil',
            'is_aktif' => true,
            'tanggal_mulai' => '2025-07-15',
            'tanggal_selesai' => '2025-12-20',
        ]);

        $this->rombel = Rombel::create([
            'nama_rombel' => 'Paket C - Kelas 12',
            'program' => 'Paket C',
            'tingkat' => '12',
            'tahun_ajaran_id' => $this->ta->id,
        ]);

        $this->siswa = PesertaDidik::create([
            'nomor_register' => 'REG-2026-0099',
            'nama_lengkap' => 'Budi Santoso',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Surabaya',
            'tanggal_lahir' => '2007-08-17',
            'alamat_lengkap' => 'Jl. Mawar No. 10 Surabaya',
            'program_pendidikan' => 'Paket C',
            'tingkat_kelas' => '12',
            'status_siswa' => 'aktif',
            'nomor_wa' => '081234567899',
        ]);

        $this->rapor = RaporAkademik::create([
            'peserta_didik_id' => $this->siswa->id,
            'tahun_ajaran_id' => $this->ta->id,
            'rombel_id' => $this->rombel->id,
            'hadir' => 90,
            'sakit' => 5,
            'izin' => 3,
            'alpa' => 2,
            'is_terbit' => true,
        ]);
    }

    public function test_rapor_model_calculates_attendance_rate_and_predicate_correctly(): void
    {
        $this->assertEquals(100, $this->rapor->total_hari_efektif);
        $this->assertEquals(90.0, $this->rapor->persentase_kehadiran);
        $this->assertEquals('Sangat Baik (A)', $this->rapor->predikat_kehadiran);

        // Test Cukup / Kurang threshold
        $this->rapor->update(['hadir' => 65, 'sakit' => 10, 'izin' => 15, 'alpa' => 10]);
        $this->assertEquals(100, $this->rapor->total_hari_efektif);
        $this->assertEquals(65.0, $this->rapor->persentase_kehadiran);
        $this->assertEquals('Cukup (C)', $this->rapor->predikat_kehadiran);
    }

    public function test_admin_can_update_attendance_in_rapor_buku_induk(): void
    {
        $response = $this->actingAs($this->admin)->put(
            route('admin.buku_induk.rapor.update', [$this->siswa->id, $this->rapor->id]),
            [
                'hadir' => 95,
                'sakit' => 2,
                'izin' => 3,
                'alpa' => 0,
                'catatan_wali' => 'Kehadiran sangat disiplin dan aktif.',
                'keputusan_akhir' => 'LULUS',
            ]
        );

        $response->assertRedirect(route('admin.buku_induk.rapor.tampil', [$this->siswa->id, $this->rapor->id]));
        $this->rapor->refresh();

        $this->assertEquals(95, $this->rapor->hadir);
        $this->assertEquals(2, $this->rapor->sakit);
        $this->assertEquals(3, $this->rapor->izin);
        $this->assertEquals(0, $this->rapor->alpa);
        $this->assertEquals(95.0, $this->rapor->persentase_kehadiran);
        $this->assertEquals('Sangat Baik (A)', $this->rapor->predikat_kehadiran);
    }

    public function test_admin_rapor_views_render_attendance_and_butir_16_elements(): void
    {
        $responseEdit = $this->actingAs($this->admin)->get(
            route('admin.buku_induk.rapor.edit', [$this->siswa->id, $this->rapor->id])
        );
        $responseEdit->assertOk();
        $responseEdit->assertSee('Standar Butir 16 BAN-PDM');
        $responseEdit->assertSee('Hadir (Hari/Sesi)');

        $responseTampil = $this->actingAs($this->admin)->get(
            route('admin.buku_induk.rapor.tampil', [$this->siswa->id, $this->rapor->id])
        );
        $responseTampil->assertOk();
        $responseTampil->assertSee('E. REKAPITULASI KEHADIRAN');
        $responseTampil->assertSee('Tingkat Kehadiran Siswa');
    }

    public function test_asesor_portal_displays_butir_16_attendance_audit_data(): void
    {
        $this->markTestSkipped('Portal asesor dinonaktifkan.');
        $response = $this->actingAs($this->asesor)->get(
            route('asesor.butir.tampil', 16)
        );

        $response->assertOk();
        $response->assertSee('Rekapitulasi Kehadiran Warga Belajar');
        $response->assertSee('Rata Rata Kehadiran Siswa');
        $response->assertSee('90%');
    }
}
