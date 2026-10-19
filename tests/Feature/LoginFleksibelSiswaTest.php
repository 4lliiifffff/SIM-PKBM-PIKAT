<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Pengguna;
use App\Models\PesertaDidik;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class LoginFleksibelSiswaTest extends TestCase
{
    use RefreshDatabase;

    protected Pengguna $akunSiswa;
    protected PesertaDidik $pesertaDidik;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'murid', 'guard_name' => 'web']);

        $this->akunSiswa = Pengguna::create([
            'nama'          => 'Alika Futhri Azkiatunnisa',
            'nama_pengguna' => 'alika.futhri.azkiatunnisa',
            'email'         => 'alika.futhri.azkiatunnisa@siswa.simpikat.sch.id',
            'kata_sandi'    => Hash::make('password123'),
            'peran'         => 'murid',
            'status'        => 'aktif',
        ]);
        $this->akunSiswa->assignRole('murid');

        $this->pesertaDidik = PesertaDidik::create([
            'pengguna_id'        => $this->akunSiswa->id,
            'nomor_register'     => 'REG-2025-00020',
            'nomor_induk'        => '25070091',
            'nisn'               => '0097796769',
            'nama_lengkap'       => 'Alika Futhri Azkiatunnisa',
            'jenis_kelamin'      => 'P',
            'tempat_lahir'       => 'Bandung',
            'tanggal_lahir'      => '2007-07-15',
            'alamat_lengkap'     => 'Jl. Terusan Buah Batu No. 20 Bandung',
            'nomor_wa'           => '081234567020',
            'status_siswa'       => 'aktif',
            'program_pendidikan' => 'Paket C',
            'tingkat_kelas'      => '12',
        ]);
    }

    /**
     * 1. Murid dapat login menggunakan nama pengguna (username).
     */
    public function test_murid_dapat_login_menggunakan_nama_pengguna(): void
    {
        $response = $this->post(route('auth.masuk.proses'), [
            'nama_pengguna' => 'alika.futhri.azkiatunnisa',
            'kata_sandi'    => 'password123',
        ]);

        $response->assertRedirect(route('murid.dashboard'));
        $this->assertAuthenticatedAs($this->akunSiswa);
    }

    /**
     * 2. Murid dapat login menggunakan email resmi.
     */
    public function test_murid_dapat_login_menggunakan_email(): void
    {
        $response = $this->post(route('auth.masuk.proses'), [
            'nama_pengguna' => 'alika.futhri.azkiatunnisa@siswa.simpikat.sch.id',
            'kata_sandi'    => 'password123',
        ]);

        $response->assertRedirect(route('murid.dashboard'));
        $this->assertAuthenticatedAs($this->akunSiswa);
    }

    /**
     * 3. Murid dapat login menggunakan NISN.
     */
    public function test_murid_dapat_login_menggunakan_nisn(): void
    {
        $response = $this->post(route('auth.masuk.proses'), [
            'nama_pengguna' => '0097796769',
            'kata_sandi'    => 'password123',
        ]);

        $response->assertRedirect(route('murid.dashboard'));
        $this->assertAuthenticatedAs($this->akunSiswa);
    }

    /**
     * 4. Murid dapat login menggunakan NIS / Nomor Induk Siswa.
     */
    public function test_murid_dapat_login_menggunakan_nomor_induk_siswa(): void
    {
        $response = $this->post(route('auth.masuk.proses'), [
            'nama_pengguna' => '25070091',
            'kata_sandi'    => 'password123',
        ]);

        $response->assertRedirect(route('murid.dashboard'));
        $this->assertAuthenticatedAs($this->akunSiswa);
    }

    /**
     * 5. Murid dapat login menggunakan Nomor Register Abadi.
     */
    public function test_murid_dapat_login_menggunakan_nomor_register_abadi(): void
    {
        $response = $this->post(route('auth.masuk.proses'), [
            'nama_pengguna' => 'REG-2025-00020',
            'kata_sandi'    => 'password123',
        ]);

        $response->assertRedirect(route('murid.dashboard'));
        $this->assertAuthenticatedAs($this->akunSiswa);
    }

    /**
     * 6. Kata sandi yang salah tetap ditolak dengan pesan kesalahan.
     */
    public function test_login_gagal_jika_kata_sandi_salah(): void
    {
        $response = $this->post(route('auth.masuk.proses'), [
            'nama_pengguna' => '0097796769',
            'kata_sandi'    => 'salah12345',
        ]);

        $response->assertSessionHasErrors('nama_pengguna');
        $this->assertGuest();
    }
}
