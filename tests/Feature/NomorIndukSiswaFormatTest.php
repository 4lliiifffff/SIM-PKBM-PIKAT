<?php

namespace Tests\Feature;

use App\Actions\PMB\TerimaPmbKeBukuIndukAction;
use App\Models\PendaftaranPmb;
use App\Models\Pengguna;
use App\Models\PesertaDidik;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class NomorIndukSiswaFormatTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'murid', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
    }

    public function test_buat_nomor_induk_menghasilkan_format_8_digit_tahun_bulan_dan_nomor_urut(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 10, 30, 10, 0, 0));

        // Buat dummy akun dan peserta didik dengan urutan 108
        $pengguna = Pengguna::create([
            'nama' => 'Murid Uji 108',
            'nama_pengguna' => 'murid108_test',
            'email' => 'murid108_test@example.com',
            'kata_sandi' => bcrypt('password123'),
            'peran' => 'murid',
            'status' => 'aktif',
        ]);

        PesertaDidik::create([
            'pengguna_id' => $pengguna->id,
            'nomor_register' => 'REG-2026-99901',
            'nomor_induk' => '26040108',
            'nama_lengkap' => 'Murid Uji 108',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2008-01-01',
            'alamat_lengkap' => 'Bandung',
            'nomor_wa' => '08123456781',
            'program_pendidikan' => 'Paket C',
            'tingkat_kelas' => '10',
            'status_siswa' => 'aktif',
        ]);

        $nisBaru = PesertaDidik::buatNomorInduk();

        // 2 digit awal = 26, digit 3-4 = 10, 4 digit akhir = 0109 -> 26100109
        $this->assertEquals('26100109', $nisBaru);
        $this->assertSame(8, strlen($nisBaru));
        $this->assertMatchesRegularExpression('/^\d{8}$/', $nisBaru);

        Carbon::setTestNow();
    }

    public function test_penerimaan_pmb_otomatis_menerbitkan_nis_resmi(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 10, 30, 10, 0, 0));

        $pmb = PendaftaranPmb::create([
            'nomor_pendaftaran' => 'PMB-202610-9999',
            'kategori_pendaftar' => 'mandiri',
            'nama_lengkap' => 'Calon Murid PMB NIS',
            'nomor_wa' => '081234567899',
            'email' => 'calon.pmb.nis@example.com',
            'tujuan_program' => 'Paket C (Setara SMA)',
            'status_pendaftaran' => 'terverifikasi',
            'domisili_saat_ini' => 'Jl. Uji No. 99, Bandung',
        ]);

        $action = app(TerimaPmbKeBukuIndukAction::class);
        $siswa = $action->eksekusi($pmb);

        $this->assertNotNull($siswa->nomor_induk);
        $this->assertSame(8, strlen($siswa->nomor_induk));
        $this->assertStringStartsWith('2610', $siswa->nomor_induk);
        $this->assertMatchesRegularExpression('/^\d{8}$/', $siswa->nomor_induk);

        Carbon::setTestNow();
    }
}
