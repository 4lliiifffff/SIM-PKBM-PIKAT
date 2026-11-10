<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Pengguna;
use App\Models\Murid;
use App\Models\AkunKeuangan;
use App\Models\KategoriTransaksi;
use App\Models\TahunAjaran;
use App\Models\Rombel;
use App\Models\Paket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AuditValidasiFormulirAplikasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'tutor', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'murid', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'orang_tua', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'kepala_sekolah', 'guard_name' => 'web']);
    }

    /**
     * Uji 1: Validasi form PMB publik menolak jika field wajib kosong.
     */
    public function test_form_pmb_menolak_input_kosong(): void
    {
        $response = $this->post(route('pmb.daftar.simpan'), []);

        $response->assertSessionHasErrors([
            'nama_lengkap',
            'nomor_wa',
            'kategori_pendaftar',
            'tujuan_program',
            'daerah_asal',
            'domisili_saat_ini',
            'tanggal_lahir',
        ]);
    }

    /**
     * Uji 2: Validasi form PMB menolak tanggal lahir di masa depan dan nomor WA tidak valid.
     */
    public function test_form_pmb_menolak_tanggal_lahir_masa_depan_dan_format_wa_salah(): void
    {
        $response = $this->post(route('pmb.daftar.simpan'), [
            'nama_lengkap' => 'Budi Santoso',
            'kategori_pendaftar' => 'calon_murid',
            'daerah_asal' => 'Bandung',
            'domisili_saat_ini' => 'Bandung',
            'tanggal_lahir' => now()->addDays(5)->toDateString(), // masa depan
            'nomor_wa' => 'nomor_tidak_valid_abc', // bukan digit
            'tujuan_program' => 'Paket C',
        ]);

        $response->assertSessionHasErrors([
            'tanggal_lahir',
            'nomor_wa',
        ]);
    }

    /**
     * Uji 3: Validasi form kontak publik menolak jika kategori dan field khusus kosong.
     */
    public function test_form_kontak_publik_menolak_kategori_dan_data_kosong(): void
    {
        $response = $this->post(route('kontak.kirim'), []);

        $response->assertSessionHasErrors([
            'kategori',
            'nama_pengirim',
            'nomor_wa',
        ]);
    }

    /**
     * Uji 4: Validasi form kontak publik menolak program di luar Paket A, B, C, Lainnya.
     */
    public function test_form_kontak_menolak_program_di_luar_kesetaraan(): void
    {
        $response = $this->post(route('kontak.kirim'), [
            'kategori' => 'calon_murid',
            'nama_pengirim' => 'Dewi Lestari',
            'nomor_wa' => '081234567890',
            'tujuan_program' => 'Kursus Komputer Vokasi Khusus', // tidak valid
        ]);

        $response->assertSessionHasErrors(['tujuan_program']);
    }

    /**
     * Uji 5: Validasi login menolak kredensial kosong.
     */
    public function test_form_login_menolak_kredensial_kosong(): void
    {
        $response = $this->post(route('auth.masuk.proses'), []);

        $response->assertSessionHasErrors([
            'nama_pengguna',
            'kata_sandi',
        ]);
    }

    /**
     * Uji 6: Validasi pembuatan Buku Induk menolak username atau email duplikat.
     */
    public function test_buku_induk_menolak_username_dan_email_duplikat(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin Super',
            'nama_pengguna' => 'admin_super_audit',
            'email' => 'admin_super_audit@simpikat.test',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $admin->assignRole('admin');

        $userAda = Pengguna::create([
            'nama' => 'Murid Lama',
            'nama_pengguna' => 'murid_duplikat',
            'email' => 'murid_duplikat@simpikat.test',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'murid',
            'status' => 'aktif',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.buku_induk.simpan'), [
            'nama_pengguna' => 'murid_duplikat', // duplikat
            'email' => 'murid_duplikat@simpikat.test', // duplikat
            'nama_lengkap' => 'Murid Uji Coba',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2008-05-10',
            'nomor_wa' => '081234567890',
            'program_pendidikan' => 'Paket C',
            'tingkat_kelas' => 10,
        ]);

        $response->assertSessionHasErrors([
            'nama_pengguna',
            'email',
        ]);
    }

    /**
     * Uji 7: Validasi input transaksi kas sederhana menolak nominal nol atau negatif.
     */
    public function test_keuangan_menolak_nominal_nol_atau_negatif(): void
    {
        $admin = Pengguna::create([
            'nama' => 'Admin Keuangan',
            'nama_pengguna' => 'admin_keuangan_test',
            'email' => 'admin_keuangan_test@simpikat.test',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->post(route('admin.keuangan.kas_sederhana.simpan'), [
            'jenis' => 'masuk',
            'nominal' => 0, // nominal nol harus ditolak
            'tanggal' => now()->toDateString(),
            'keterangan' => 'Uji coba transaksi nominal nol',
        ]);

        $response->assertSessionHasErrors(['nominal']);

        $responseNegatif = $this->actingAs($admin)->post(route('admin.keuangan.kas_sederhana.simpan'), [
            'jenis' => 'keluar',
            'nominal' => -50000, // nominal negatif harus ditolak
            'tanggal' => now()->toDateString(),
            'keterangan' => 'Uji coba transaksi nominal negatif',
        ]);

        $responseNegatif->assertSessionHasErrors(['nominal']);
    }

    /**
     * Uji 8: Rute admin memblokir akses pengguna yang belum login atau peran yang tidak berwenang.
     */
    public function test_rute_admin_memblokir_pengguna_tidak_berwenang(): void
    {
        // Tanpa autentikasi -> diarahkan ke login
        $guestResponse = $this->get(route('admin.dashboard'));
        $guestResponse->assertRedirect(route('auth.masuk'));

        // Sebagai Murid yang tidak punya peran Admin -> 403 Forbidden
        $murid = Pengguna::create([
            'nama' => 'Murid Biasa',
            'nama_pengguna' => 'murid_biasa',
            'email' => 'murid_biasa@simpikat.test',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'murid',
            'status' => 'aktif',
        ]);
        $murid->assignRole('murid');

        $unauthResponse = $this->actingAs($murid)->get(route('admin.dashboard'));
        $unauthResponse->assertStatus(403);
    }
}
