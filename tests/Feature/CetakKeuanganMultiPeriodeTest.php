<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\KeuanganKategoriLabel;
use App\Models\KeuanganTransaksiKas;
use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CetakKeuanganMultiPeriodeTest extends TestCase
{
    use RefreshDatabase;

    protected Pengguna $admin;
    protected Pengguna $tutor;
    protected KeuanganKategoriLabel $kategoriMasuk;
    protected KeuanganKategoriLabel $kategoriKeluar;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'tutor', 'guard_name' => 'web']);

        $this->admin = Pengguna::create([
            'nama'          => 'Admin Keuangan',
            'nama_pengguna' => 'admin_keuangan',
            'email'         => 'admin.keuangan@test.com',
            'kata_sandi'    => Hash::make('password123'),
            'peran'         => 'admin',
            'status'        => 'aktif',
        ]);
        $this->admin->assignRole('admin');

        $this->tutor = Pengguna::create([
            'nama'          => 'Tutor Pengajar',
            'nama_pengguna' => 'tutor_pengajar',
            'email'         => 'tutor.pengajar@test.com',
            'kata_sandi'    => Hash::make('password123'),
            'peran'         => 'tutor',
            'status'        => 'aktif',
        ]);
        $this->tutor->assignRole('tutor');

        $this->kategoriMasuk = KeuanganKategoriLabel::create([
            'nama_label'         => 'SPP Paket C',
            'jenis'              => 'masuk',
            'kategori_bosp'      => 'BOSP-01',
            'is_aktif'           => true,
            'deskripsi'          => 'Iuran SPP Warga Belajar',
            'kode_akun_pemetaan' => '4101',
        ]);

        $this->kategoriKeluar = KeuanganKategoriLabel::create([
            'nama_label'         => 'Honorarium Tutor',
            'jenis'              => 'keluar',
            'kategori_bosp'      => 'BOSP-02',
            'is_aktif'           => true,
            'deskripsi'          => 'Honor Mengajar Tutor',
            'kode_akun_pemetaan' => '5101',
        ]);
    }

    public function test_cetak_laporan_keuangan_mode_setengah_bulan_paruh_pertama(): void
    {
        // 1. Buat transaksi bulan lalu (menjadi saldo awal)
        KeuanganTransaksiKas::create([
            'nomor_transaksi'   => 'KAS-MASUK-001',
            'tanggal'           => '2026-02-28',
            'jenis'             => 'masuk',
            'kategori_label_id' => $this->kategoriMasuk->id,
            'label_kategori'    => $this->kategoriMasuk->nama_label,
            'nominal'           => 1500000,
            'keterangan'        => 'Kas Masuk Bulan Lalu',
            'created_by'        => $this->admin->id,
        ]);

        // 2. Buat transaksi paruh pertama Maret (1 s.d. 15 Maret 2026)
        KeuanganTransaksiKas::create([
            'nomor_transaksi'   => 'KAS-MASUK-002',
            'tanggal'           => '2026-03-05',
            'jenis'             => 'masuk',
            'kategori_label_id' => $this->kategoriMasuk->id,
            'label_kategori'    => $this->kategoriMasuk->nama_label,
            'nominal'           => 500000,
            'keterangan'        => 'SPP Siswa A',
            'created_by'        => $this->admin->id,
        ]);

        KeuanganTransaksiKas::create([
            'nomor_transaksi'   => 'KAS-KELUAR-001',
            'tanggal'           => '2026-03-10',
            'jenis'             => 'keluar',
            'kategori_label_id' => $this->kategoriKeluar->id,
            'label_kategori'    => $this->kategoriKeluar->nama_label,
            'nominal'           => 300000,
            'keterangan'        => 'Honor Tutor 1',
            'created_by'        => $this->admin->id,
        ]);

        // 3. Buat transaksi paruh kedua Maret (18 Maret 2026)
        KeuanganTransaksiKas::create([
            'nomor_transaksi'   => 'KAS-MASUK-003',
            'tanggal'           => '2026-03-18',
            'jenis'             => 'masuk',
            'kategori_label_id' => $this->kategoriMasuk->id,
            'label_kategori'    => $this->kategoriMasuk->nama_label,
            'nominal'           => 700000,
            'keterangan'        => 'SPP Siswa B',
            'created_by'        => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.keuangan.cetak_laporan', [
            'mode'  => 'setengah_bulan',
            'tahun' => 2026,
            'bulan' => 3,
            'paruh' => 1,
            'jenis' => 'bku',
        ]));

        $response->assertStatus(200);
        $response->assertSee('BUKU KAS UMUM (BKU) OPERASIONAL', false);
        $response->assertSee('Setengah Bulan Pertama', false);
        $response->assertSee('SALDO AWAL KAS', false);
        $response->assertSee('1.500.000', false); // Saldo awal dari 28 Feb
        $response->assertSee('KAS-MASUK-002', false);
        $response->assertSee('KAS-KELUAR-001', false);
        $response->assertDontSee('KAS-MASUK-003', false); // Tidak boleh muncul transaksi tgl 18
    }

    public function test_cetak_laporan_keuangan_mode_setengah_bulan_paruh_kedua(): void
    {
        // Mutasi tgl 5 Maret
        KeuanganTransaksiKas::create([
            'nomor_transaksi'   => 'KAS-MASUK-101',
            'tanggal'           => '2026-03-05',
            'jenis'             => 'masuk',
            'kategori_label_id' => $this->kategoriMasuk->id,
            'label_kategori'    => $this->kategoriMasuk->nama_label,
            'nominal'           => 1000000,
            'keterangan'        => 'Pemasukan Paruh 1',
            'created_by'        => $this->admin->id,
        ]);

        // Mutasi tgl 20 Maret (Paruh 2)
        KeuanganTransaksiKas::create([
            'nomor_transaksi'   => 'KAS-KELUAR-102',
            'tanggal'           => '2026-03-20',
            'jenis'             => 'keluar',
            'kategori_label_id' => $this->kategoriKeluar->id,
            'label_kategori'    => $this->kategoriKeluar->nama_label,
            'nominal'           => 400000,
            'keterangan'        => 'Pengeluaran Paruh 2',
            'created_by'        => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.keuangan.cetak_laporan', [
            'mode'  => 'setengah_bulan',
            'tahun' => 2026,
            'bulan' => 3,
            'paruh' => 2,
            'jenis' => 'bku',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Setengah Bulan Kedua', false);
        // Saldo awal per 16 Maret harus mencakup 1.000.000 dari transaksi tgl 5 Maret
        $response->assertSee('1.000.000', false);
        $response->assertSee('KAS-KELUAR-102', false);
        $response->assertDontSee('KAS-MASUK-101</td>', false); // Tidak boleh di baris mutasi tabel (hanya di saldo awal)
    }

    public function test_cetak_laporan_keuangan_mode_rentang_hari(): void
    {
        KeuanganTransaksiKas::create([
            'nomor_transaksi'   => 'KAS-MASUK-201',
            'tanggal'           => '2026-04-10',
            'jenis'             => 'masuk',
            'kategori_label_id' => $this->kategoriMasuk->id,
            'label_kategori'    => $this->kategoriMasuk->nama_label,
            'nominal'           => 2000000,
            'keterangan'        => 'SPP April Awal',
            'created_by'        => $this->admin->id,
        ]);

        KeuanganTransaksiKas::create([
            'nomor_transaksi'   => 'KAS-MASUK-202',
            'tanggal'           => '2026-04-12',
            'jenis'             => 'masuk',
            'kategori_label_id' => $this->kategoriMasuk->id,
            'label_kategori'    => $this->kategoriMasuk->nama_label,
            'nominal'           => 800000,
            'keterangan'        => 'SPP April Tengah',
            'created_by'        => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.keuangan.cetak_laporan', [
            'mode'          => 'rentang_hari',
            'tanggal_awal'  => '2026-04-11',
            'tanggal_akhir' => '2026-04-15',
            'jenis'         => 'bku',
        ]));

        $response->assertStatus(200);
        $response->assertSee('11 April 2026 s.d. 15 April 2026', false);
        // Saldo awal dari tanggal 10 April
        $response->assertSee('2.000.000', false);
        // Mutasi tanggal 12 April
        $response->assertSee('KAS-MASUK-202', false);
        $response->assertDontSee('KAS-MASUK-201</td>', false);
    }

    public function test_cetak_laporan_keuangan_filter_jenis_masuk_dan_keluar(): void
    {
        KeuanganTransaksiKas::create([
            'nomor_transaksi'   => 'KAS-IN-301',
            'tanggal'           => '2026-05-02',
            'jenis'             => 'masuk',
            'kategori_label_id' => $this->kategoriMasuk->id,
            'label_kategori'    => $this->kategoriMasuk->nama_label,
            'nominal'           => 600000,
            'keterangan'        => 'Donasi Masuk',
            'created_by'        => $this->admin->id,
        ]);

        KeuanganTransaksiKas::create([
            'nomor_transaksi'   => 'KAS-OUT-302',
            'tanggal'           => '2026-05-03',
            'jenis'             => 'keluar',
            'kategori_label_id' => $this->kategoriKeluar->id,
            'label_kategori'    => $this->kategoriKeluar->nama_label,
            'nominal'           => 250000,
            'keterangan'        => 'Beli Kertas ATK',
            'created_by'        => $this->admin->id,
        ]);

        // Uji cetak penerimaan kas masuk saja
        $responseMasuk = $this->actingAs($this->admin)->get(route('admin.keuangan.cetak_laporan', [
            'mode'  => 'bulan',
            'tahun' => 2026,
            'bulan' => 5,
            'jenis' => 'masuk',
        ]));

        $responseMasuk->assertStatus(200);
        $responseMasuk->assertSee('REKAPITULASI PENERIMAAN KAS MASUK', false);
        $responseMasuk->assertSee('KAS-IN-301', false);
        $responseMasuk->assertDontSee('KAS-OUT-302', false);

        // Uji cetak pengeluaran kas keluar saja
        $responseKeluar = $this->actingAs($this->admin)->get(route('admin.keuangan.cetak_laporan', [
            'mode'  => 'bulan',
            'tahun' => 2026,
            'bulan' => 5,
            'jenis' => 'keluar',
        ]));

        $responseKeluar->assertStatus(200);
        $responseKeluar->assertSee('REKAPITULASI PENGELUARAN KAS KELUAR', false);
        $responseKeluar->assertSee('KAS-OUT-302', false);
        $responseKeluar->assertDontSee('KAS-IN-301', false);
    }

    public function test_non_admin_tidak_dapat_mencetak_laporan_keuangan(): void
    {
        $response = $this->actingAs($this->tutor)->get(route('admin.keuangan.cetak_laporan', [
            'mode'  => 'tahun',
            'tahun' => 2026,
            'jenis' => 'bku',
        ]));

        $response->assertStatus(403);
    }
}
