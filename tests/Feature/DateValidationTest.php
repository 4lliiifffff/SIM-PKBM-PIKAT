<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Pengguna;
use App\Models\ProgramPendidikan;
use App\Models\TahunAjaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DateValidationTest extends TestCase
{
    use RefreshDatabase;

    private Pengguna $admin;
    private TahunAjaran $ta;

    protected function setUp(): void
    {
        parent::setUp();

        \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'web']);
        \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);

        $this->admin = Pengguna::create([
            'nama'          => 'Super Admin Test',
            'nama_pengguna' => 'super_admin_test',
            'email'         => 'superadmin_test@test.com',
            'kata_sandi'    => \Illuminate\Support\Facades\Hash::make('password123'),
            'peran'         => 'super_admin',
            'status'        => 'aktif',
        ]);
        $this->admin->assignRole('super_admin');

        $this->ta = TahunAjaran::create([
            'kode'            => '2026/2027-1',
            'nama'            => '2026/2027 Ganjil',
            'semester'        => 'ganjil',
            'tanggal_mulai'   => '2026-07-15',
            'tanggal_selesai' => '2026-12-20',
            'is_aktif'        => true,
        ]);
    }

    public function test_tahun_ajaran_gagal_jika_tanggal_mulai_lebih_dari_tanggal_selesai(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.akademik.tahun_ajaran.tambah'), [
            'kode'            => '2027/2028-1',
            'nama'            => '2027/2028 Ganjil',
            'semester'        => 'ganjil',
            'tanggal_mulai'   => '2027-03-14',
            'tanggal_selesai' => '2026-03-19', // invalid
        ]);

        $response->assertSessionHasErrors(['tanggal_selesai']);
    }

    public function test_kalender_pendidikan_gagal_jika_tanggal_mulai_lebih_dari_tanggal_selesai(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.akreditasi.kalender.simpan'), [
            'tahun_ajaran_id' => $this->ta->id,
            'nama_kegiatan'   => 'Ujian Semester Invalid',
            'tanggal_mulai'   => '2027-03-14',
            'tanggal_selesai' => '2026-03-19', // invalid
            'jenis'           => 'ujian',
        ]);

        $response->assertSessionHasErrors(['tanggal_selesai']);
    }

    public function test_jadwal_kegiatan_gagal_jika_tanggal_mulai_lebih_dari_tanggal_selesai(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.akreditasi.pengelolaan.jadwal.simpan'), [
            'nama_kegiatan'   => 'Workshop Invalid',
            'tanggal_mulai'   => '2027-03-14',
            'tanggal_selesai' => '2026-03-19', // invalid
        ]);

        $response->assertSessionHasErrors(['tanggal_selesai']);
    }

    public function test_laporan_keuangan_gagal_jika_periode_mulai_lebih_dari_periode_selesai(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.akreditasi.keuangan.laporan.simpan'), [
            'judul_laporan'   => 'Laporan LPJ 2026/2027',
            'periode_mulai'   => '2027-03-14',
            'periode_selesai' => '2026-03-19', // invalid
        ]);

        $response->assertSessionHasErrors(['periode_selesai']);
    }

    public function test_mitra_kerjasama_gagal_jika_tanggal_mou_lebih_dari_tanggal_berakhir(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.akreditasi.mitra_kerjasama.simpan'), [
            'nama_mitra'       => 'PT Mitra Invalid',
            'tanggal_mou'      => '2027-03-14',
            'tanggal_berakhir' => '2026-03-19', // invalid
            'status'           => 'aktif',
        ]);

        $response->assertSessionHasErrors(['tanggal_berakhir']);
    }
}
