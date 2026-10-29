<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\AkunKeuangan;
use App\Models\JurnalTransaksi;
use App\Models\KeuanganKategoriLabel;
use App\Models\KeuanganTransaksiKas;
use App\Models\Pengguna;
use Database\Seeders\KeuanganAkuntansiSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class KeuanganDualModeTest extends TestCase
{
    use RefreshDatabase;

    protected Pengguna $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);

        $this->admin = Pengguna::create([
            'nama' => 'Admin Keuangan Test',
            'nama_pengguna' => 'admin_test_dualmode',
            'email' => 'admin.dualmode@test.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $this->admin->assignRole('admin');

        (new KeuanganAkuntansiSeeder)->run();
    }

    public function test_admin_can_create_new_kategori_kas_and_use_it_for_transactions(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.keuangan.kategori.simpan'), [
            'nama_label' => 'Sumbangan Orang Tua Asuh Wisuda',
            'jenis' => 'masuk',
            'kode_akun_pemetaan' => '4104',
            'deskripsi' => 'Kategori penerimaan donasi wisuda',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('keuangan_kategori_label', [
            'nama_label' => 'Sumbangan Orang Tua Asuh Wisuda',
            'jenis' => 'masuk',
            'kode_akun_pemetaan' => '4104',
        ]);

        $kategoriBaru = KeuanganKategoriLabel::where('nama_label', 'Sumbangan Orang Tua Asuh Wisuda')->first();

        // Gunakan kategori baru untuk mencatat uang masuk
        $responseKas = $this->actingAs($this->admin)->post(route('admin.keuangan.kas_sederhana.simpan'), [
            'tanggal' => now()->toDateString(),
            'jenis' => 'masuk',
            'kategori_label_id' => $kategoriBaru->id,
            'nominal' => 750000,
            'keterangan' => 'Donasi dari Bpk. Haryanto',
            'nama_pihak' => 'Bpk. Haryanto',
        ]);

        $responseKas->assertRedirect();
        $this->assertDatabaseHas('keuangan_transaksi_kas', [
            'kategori_label_id' => $kategoriBaru->id,
            'nominal' => 750000,
            'jenis' => 'masuk',
        ]);

        // Verifikasi otomatisasi jurnal akuntansi di balik layar
        $transaksiKas = KeuanganTransaksiKas::where('kategori_label_id', $kategoriBaru->id)->first();
        $jurnal = JurnalTransaksi::where('nomor_referensi', $transaksiKas->nomor_transaksi)->first();

        $this->assertNotNull($jurnal);
        $this->assertEquals('kas_harian', $jurnal->sumber_transaksi);
        $this->assertEquals(750000, $jurnal->total_nominal);

        // Verifikasi mutasi debit dan kredit berimbang
        $debitTotal = (float) $jurnal->detail()->sum('debit');
        $kreditTotal = (float) $jurnal->detail()->sum('kredit');
        $this->assertEquals(750000, $debitTotal);
        $this->assertEquals(750000, $kreditTotal);
    }

    public function test_system_core_accounts_are_protected_from_deletion(): void
    {
        $akunKas = AkunKeuangan::where('kode_akun', '1101')->first();
        $this->assertNotNull($akunKas);
        $this->assertTrue($akunKas->is_system_core);

        $response = $this->actingAs($this->admin)->delete(route('admin.keuangan.akun.hapus', $akunKas->id));
        $response->assertRedirect();
        $response->assertSessionHas('error');

        // Pastikan akun inti tidak terhapus
        $this->assertDatabaseHas('akun_keuangan', [
            'kode_akun' => '1101',
        ]);
    }

    public function test_admin_can_create_custom_account_and_delete_it_if_unused(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.keuangan.akun.simpan'), [
            'kode_akun' => '1109',
            'nama_akun' => 'Bank Jabar Banten Giro PKBM',
            'kategori' => 'aset',
            'saldo_normal' => 'debit',
            'saldo_awal' => 5000000,
            'deskripsi' => 'Rekening cadangan operasional',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('akun_keuangan', [
            'kode_akun' => '1109',
            'nama_akun' => 'Bank Jabar Banten Giro PKBM',
        ]);

        $akunKustom = AkunKeuangan::where('kode_akun', '1109')->first();
        $this->assertFalse($akunKustom->is_system_core);

        // Hapus akun kustom yang belum ada jurnal
        $responseHapus = $this->actingAs($this->admin)->delete(route('admin.keuangan.akun.hapus', $akunKustom->id));
        $responseHapus->assertRedirect();
        $responseHapus->assertSessionHas('sukses');

        $this->assertDatabaseMissing('akun_keuangan', [
            'kode_akun' => '1109',
        ]);
    }

    public function test_admin_can_post_balanced_general_journal_entry(): void
    {
        $akunBeban = AkunKeuangan::where('kode_akun', '5106')->first();
        $akunKas = AkunKeuangan::where('kode_akun', '1101')->first();

        $this->assertNotNull($akunBeban);
        $this->assertNotNull($akunKas);

        $response = $this->actingAs($this->admin)->post(route('admin.keuangan.jurnal.simpan'), [
            'tanggal' => now()->toDateString(),
            'nomor_referensi' => 'ADJ-2026/10-01',
            'uraian' => 'Penyesuaian Biaya Pemeliharaan Sarana Pembelajaran',
            'akun_id' => [$akunBeban->id, $akunKas->id],
            'debit' => [500000, 0],
            'kredit' => [0, 500000],
            'keterangan_baris' => ['Beban Pemeliharaan Sarana', 'Kas Keluar Penyesuaian'],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('jurnal_transaksi', [
            'nomor_referensi' => 'ADJ-2026/10-01',
            'total_nominal' => 500000,
        ]);
    }
}
