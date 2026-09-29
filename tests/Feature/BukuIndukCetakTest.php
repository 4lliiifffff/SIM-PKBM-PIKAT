<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Pengguna;
use App\Models\PesertaDidik;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class BukuIndukCetakTest extends TestCase
{
    use RefreshDatabase;

    private Pengguna $admin;
    private PesertaDidik $siswa;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);

        $this->admin = Pengguna::create([
            'nama'          => 'Admin Test',
            'nama_pengguna' => 'admin_test',
            'email'         => 'admin_test@test.com',
            'kata_sandi'    => Hash::make('password123'),
            'peran'         => 'admin',
            'status'        => 'aktif',
        ]);
        $this->admin->assignRole('admin');

        $this->siswa = PesertaDidik::create([
            'nomor_register'     => 'REG-2026-0001',
            'nama_lengkap'       => 'Ahmad Fulan',
            'nama_panggilan'     => 'Ahmad',
            'jenis_kelamin'      => 'L',
            'tempat_lahir'       => 'Jakarta',
            'tanggal_lahir'      => '2008-05-12',
            'agama'              => 'Islam',
            'kewarganegaraan'    => 'WNI',
            'program_pendidikan' => 'Paket C',
            'tingkat_kelas'      => '10',
            'status'             => 'aktif',
            'nomor_wa'           => '08123456789',
            'alamat_lengkap'     => 'Jl. Merdeka No. 10',
        ]);
    }

    public function test_admin_dapat_mencetak_lembar_buku_induk_siswa(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.buku_induk.cetak', $this->siswa->id));

        $response->assertStatus(200);
        $response->assertSee('LEMBAR BUKU INDUK REGISTER ABADI WARGA BELAJAR');
        $response->assertSee('REG-2026-0001');
        $response->assertSee('Ahmad Fulan');
        $response->assertSee('A. Keterangan Tentang Diri Peserta Didik');
        $response->assertSee('Pratinjau Cetak Buku Induk');
    }

    public function test_tamu_tidak_dapat_mengakses_lembar_cetak_buku_induk(): void
    {
        $response = $this->get(route('admin.buku_induk.cetak', $this->siswa->id));
        $response->assertRedirect('/portal/masuk');
    }
}
