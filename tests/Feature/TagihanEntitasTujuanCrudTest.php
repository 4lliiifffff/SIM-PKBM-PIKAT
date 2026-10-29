<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Pengguna;
use App\Models\PesertaDidik;
use App\Models\TagihanEntitasTujuan;
use App\Models\TagihanPembayaran;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TagihanEntitasTujuanCrudTest extends TestCase
{
    use RefreshDatabase;

    protected Pengguna $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);

        $this->admin = Pengguna::create([
            'nama' => 'Admin TU Uji',
            'nama_pengguna' => 'admin_uji_'.rand(100, 999),
            'email' => 'admin_uji_'.rand(100, 999).'@test.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $this->admin->assignRole('admin');
    }

    public function test_admin_dapat_melihat_daftar_rekening_entitas(): void
    {
        TagihanEntitasTujuan::create([
            'nama_entitas' => 'PKBM Pintar Berbakat',
            'kode' => 'sekolah',
            'nama_bank' => 'Bank BNI',
            'nomor_rekening' => '8402584026',
            'atas_nama' => 'PKBM Pintar Berbakat',
            'instruksi_pembayaran' => 'Transfer resmi sekolah',
            'masuk_kas_sekolah' => true,
            'is_aktif' => true,
            'urutan' => 1,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.keuangan.tagihan.index'));

        $response->assertStatus(200);
        $response->assertSee('Kelola Rekening');
        $response->assertSee('8402584026');
        $response->assertSee('Bank BNI');
    }

    public function test_admin_dapat_menambah_rekening_entitas_baru(): void
    {
        $payload = [
            'nama_entitas' => 'Koperasi Simpan Pinjam Sekolah',
            'nama_bank' => 'Bank Mandiri',
            'nomor_rekening' => '1300099887766',
            'atas_nama' => 'Koperasi Mitra Sejahtera',
            'instruksi_pembayaran' => 'Khusus simpanan wajib',
            'masuk_kas_sekolah' => '1',
            'is_aktif' => '1',
            'urutan' => 3,
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.keuangan.tagihan.entitas.store'), $payload);

        $response->assertRedirect(route('admin.keuangan.tagihan.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('tagihan_entitas_tujuan', [
            'nama_bank' => 'Bank Mandiri',
            'nomor_rekening' => '1300099887766',
            'atas_nama' => 'Koperasi Mitra Sejahtera',
        ]);
    }

    public function test_admin_dapat_mengubah_data_rekening_entitas(): void
    {
        $entitas = TagihanEntitasTujuan::create([
            'nama_entitas' => 'PKBM Pintar Berbakat',
            'kode' => 'sekolah',
            'nama_bank' => 'Bank BNI',
            'nomor_rekening' => '8402584026',
            'atas_nama' => 'PKBM Pintar Berbakat',
            'instruksi_pembayaran' => 'Lama',
            'masuk_kas_sekolah' => true,
            'is_aktif' => true,
            'urutan' => 1,
        ]);

        $payload = [
            'nama_entitas' => 'PKBM Pintar Berbakat (Utama)',
            'nama_bank' => 'Bank BNI Cabang Bandung',
            'nomor_rekening' => '840258402699',
            'atas_nama' => 'PKBM Pintar Berbakat Baru',
            'instruksi_pembayaran' => 'Diperbarui',
            'masuk_kas_sekolah' => '1',
            'is_aktif' => '1',
            'urutan' => 1,
        ];

        $response = $this->actingAs($this->admin)
            ->put(route('admin.keuangan.tagihan.entitas.update', $entitas), $payload);

        $response->assertRedirect(route('admin.keuangan.tagihan.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('tagihan_entitas_tujuan', [
            'id' => $entitas->id,
            'nama_bank' => 'Bank BNI Cabang Bandung',
            'nomor_rekening' => '840258402699',
            'atas_nama' => 'PKBM Pintar Berbakat Baru',
        ]);
    }

    public function test_rekening_yang_memiliki_riwayat_tagihan_hanya_dinonaktifkan_bukan_dihapus(): void
    {
        $siswa = PesertaDidik::create([
            'nomor_register' => 'REG-2026-9999',
            'nomor_induk' => 'IND-9999',
            'nisn' => '1234567890',
            'nama_lengkap' => 'Siswa Uji Coba',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2008-01-01',
            'program_pendidikan' => 'Paket C',
            'tingkat_kelas' => '10',
            'nomor_wa' => '081234567890',
            'alamat_lengkap' => 'Jl. Uji No. 1',
            'status_siswa' => 'aktif',
        ]);

        $entitas = TagihanEntitasTujuan::create([
            'nama_entitas' => 'Yayasan Mitra',
            'kode' => 'yayasan-test',
            'nama_bank' => 'BCA',
            'nomor_rekening' => '77889900',
            'atas_nama' => 'Yayasan',
            'masuk_kas_sekolah' => false,
            'is_aktif' => true,
            'urutan' => 1,
        ]);

        TagihanPembayaran::create([
            'nomor_tagihan' => 'TAG-TEST-001',
            'judul_tagihan' => 'Biaya Gedung',
            'peserta_didik_id' => $siswa->id,
            'entitas_tujuan_id' => $entitas->id,
            'nominal_tagihan' => 500000,
            'total_terbayar' => 0,
            'sisa_tagihan' => 500000,
            'status' => 'belum_dibayar',
            'tanggal_tagihan' => now(),
            'tanggal_jatuh_tempo' => now()->addDays(7),
        ]);

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.keuangan.tagihan.entitas.destroy', $entitas));

        $response->assertRedirect(route('admin.keuangan.tagihan.index'));
        $response->assertSessionHas('info');

        $this->assertDatabaseHas('tagihan_entitas_tujuan', [
            'id' => $entitas->id,
            'is_aktif' => false,
        ]);
    }

    public function test_rekening_tanpa_riwayat_tagihan_dihapus_permanen(): void
    {
        $entitas = TagihanEntitasTujuan::create([
            'nama_entitas' => 'Bank Sementara',
            'kode' => 'bank-sementara',
            'nama_bank' => 'BRI',
            'nomor_rekening' => '11223344',
            'atas_nama' => 'Admin',
            'masuk_kas_sekolah' => false,
            'is_aktif' => true,
            'urutan' => 9,
        ]);

        $response = $this->actingAs($this->admin)
            ->delete(route('admin.keuangan.tagihan.entitas.destroy', $entitas));

        $response->assertRedirect(route('admin.keuangan.tagihan.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('tagihan_entitas_tujuan', [
            'id' => $entitas->id,
        ]);
    }
}
