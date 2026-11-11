<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\AkunKeuangan;
use App\Models\KeuanganKategoriLabel;
use App\Models\KeuanganTransaksiKas;
use App\Models\JurnalTransaksi;
use App\Models\Murid;
use App\Models\PenggajianTutor;
use App\Models\PenggajianTutorDetail;
use App\Models\Pengguna;
use App\Models\SkPenggajianItem;
use App\Models\SkPenggajianTutor;
use App\Models\TagihanPaketTahunan;
use App\Models\TagihanPembayaran;
use App\Models\TagihanRiwayatPembayaran;
use App\Models\TahunAjaran;
use App\Services\Keuangan\PelunasanTagihanService;
use App\Services\PenggajianTutorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AuditLogikaKeuanganDanPayrollTest extends TestCase
{
    use RefreshDatabase;

    protected Pengguna $admin;
    protected Pengguna $tutor;
    protected Pengguna $wali;
    protected Murid $murid;
    protected TahunAjaran $tahunAjaran;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Pengguna::create([
            'nama' => 'Admin Keuangan',
            'nama_pengguna' => 'admin_keuangan_test',
            'email' => 'admin.keuangan@pikat.test',
            'kata_sandi' => bcrypt('password'),
            'peran' => 'admin',
            'status' => 'aktif',
            'is_aktif' => true,
        ]);

        $this->tutor = Pengguna::create([
            'nama' => 'Tutor Matematika',
            'nama_pengguna' => 'tutor_math_test',
            'email' => 'tutor.math@pikat.test',
            'kata_sandi' => bcrypt('password'),
            'peran' => 'tutor',
            'status' => 'aktif',
            'is_aktif' => true,
        ]);

        $this->wali = Pengguna::create([
            'nama' => 'Orang Tua Murid',
            'nama_pengguna' => 'wali_murid_test',
            'email' => 'wali.murid@pikat.test',
            'kata_sandi' => bcrypt('password'),
            'peran' => 'orang_tua',
            'status' => 'aktif',
            'is_aktif' => true,
        ]);

        $this->murid = Murid::create([
            'wali_id' => $this->wali->id,
            'nomor_register' => 'REG-2026-7771',
            'nomor_induk' => 'IND-2026-7771',
            'nisn' => '0098767771',
            'nik' => '3204010101017771',
            'nama_lengkap' => 'Ananda Berbakat',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2008-01-01',
            'nomor_wa' => '081234567890',
            'alamat_lengkap' => 'Jl. Belajar Mandiri No. 10',
            'program_pendidikan' => 'Paket C',
            'tingkat_kelas' => '10',
            'status_murid' => 'aktif',
            'status_siswa' => 'aktif',
            'is_dikunci' => true,
        ]);

        $this->tahunAjaran = TahunAjaran::create([
            'kode' => '2026-1',
            'nama' => '2026/2027',
            'semester' => 'ganjil',
            'is_aktif' => true,
            'tanggal_mulai' => '2026-07-01',
            'tanggal_selesai' => '2026-12-31',
        ]);

        Role::findOrCreate('admin');
        Role::findOrCreate('tutor');
        Role::findOrCreate('orang_tua');

        $this->admin->assignRole('admin');
        $this->tutor->assignRole('tutor');
        $this->wali->assignRole('orang_tua');
        AkunKeuangan::create([
            'kode_akun' => '1101',
            'nama_akun' => 'Kas Utama Operasional',
            'kategori' => 'aset',
            'saldo_normal' => 'debit',
            'saldo_awal' => 10000000,
            'is_aktif' => true,
        ]);

        AkunKeuangan::create([
            'kode_akun' => '4101',
            'nama_akun' => 'Pendapatan SPP / Iuran Pendidikan',
            'kategori' => 'pendapatan',
            'saldo_normal' => 'kredit',
            'saldo_awal' => 0,
            'is_aktif' => true,
        ]);

        AkunKeuangan::create([
            'kode_akun' => '5101',
            'nama_akun' => 'Beban Honorarium Tutor Pengajar',
            'kategori' => 'beban',
            'saldo_normal' => 'debit',
            'saldo_awal' => 0,
            'is_aktif' => true,
        ]);

        // Buat Kategori Kas
        KeuanganKategoriLabel::create([
            'nama_label' => 'SPP Murid',
            'jenis' => 'masuk',
            'kode_akun_pemetaan' => '4101',
            'is_aktif' => true,
        ]);

        KeuanganKategoriLabel::create([
            'nama_label' => 'Honorarium Tutor',
            'jenis' => 'keluar',
            'kode_akun_pemetaan' => '5101',
            'is_aktif' => true,
        ]);
    }

    public function test_generate_nomor_tagihan_dan_surat_tahunan_tidak_bentrok_saat_ada_data_dihapus(): void
    {
        $bulanTahun = date('Ym');

        // Buat 3 tagihan sekuensial
        $t1 = TagihanPembayaran::create([
            'nomor_tagihan' => "TAG-{$bulanTahun}-0001",
            'murid_id' => $this->murid->id,
            'judul_tagihan' => 'Tagihan 1',
            'nominal_tagihan' => 500000,
            'tanggal_tagihan' => now()->toDateString(),
            'tanggal_jatuh_tempo' => now()->addMonth()->toDateString(),
            'status' => 'belum_dibayar',
        ]);

        $t2 = TagihanPembayaran::create([
            'nomor_tagihan' => "TAG-{$bulanTahun}-0002",
            'murid_id' => $this->murid->id,
            'judul_tagihan' => 'Tagihan 2',
            'nominal_tagihan' => 500000,
            'tanggal_tagihan' => now()->toDateString(),
            'tanggal_jatuh_tempo' => now()->addMonth()->toDateString(),
            'status' => 'belum_dibayar',
        ]);

        // Hapus item nomor 1
        $t1->delete();

        // Generate nomor tagihan berikutnya, harus menghasilkan 0003 (bukan 0002 yang masih ada)
        $nomorBaru = TagihanPembayaran::generateNomorTagihan();
        $this->assertEquals("TAG-{$bulanTahun}-0003", $nomorBaru);

        // Uji untuk nomor surat paket tahunan
        $tahun = (int) date('Y');
        $s1 = TagihanPaketTahunan::create([
            'nomor_surat' => sprintf('04.001/PKBMPIKAT/VII/%d', $tahun),
            'murid_id' => $this->murid->id,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'tanggal_surat' => "{$tahun}-07-15",
            'total_kewajiban' => 10000000,
            'status_paket' => 'aktif',
        ]);

        $s2 = TagihanPaketTahunan::create([
            'nomor_surat' => sprintf('04.002/PKBMPIKAT/VII/%d', $tahun),
            'murid_id' => $this->murid->id,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'tanggal_surat' => "{$tahun}-07-15",
            'total_kewajiban' => 10000000,
            'status_paket' => 'aktif',
        ]);

        $s1->delete();

        $nomorSuratBaru = TagihanPaketTahunan::generateNomorSurat($tahun);
        $this->assertEquals(sprintf('04.003/PKBMPIKAT/VII/%d', $tahun), $nomorSuratBaru);
    }

    public function test_pelunasan_tagihan_cicilan_membuat_kas_dan_jurnal_akuntansi_sinkron(): void
    {
        $service = app(PelunasanTagihanService::class);

        $tagihan = TagihanPembayaran::create([
            'nomor_tagihan' => 'TAG-'.date('Ym').'-9001',
            'murid_id' => $this->murid->id,
            'judul_tagihan' => 'SPP Bulan Oktober',
            'nominal_tagihan' => 1200000,
            'sisa_tagihan' => 1200000,
            'tanggal_tagihan' => now()->toDateString(),
            'tanggal_jatuh_tempo' => now()->addMonth()->toDateString(),
            'status' => 'belum_dibayar',
        ]);

        // 1. Wali mengajukan cicilan
        $riwayat = $service->ajukanCicilan($tagihan, [
            'nominal_dibayar' => 600000,
            'tanggal_bayar' => now()->toDateString(),
            'bank_pengirim' => 'Bank Mandiri',
            'file_bukti_bayar' => 'bukti_test.jpg',
        ], $this->wali);

        $this->assertEquals('menunggu_konfirmasi', $riwayat->status);

        // 2. Admin memverifikasi cicilan
        $service->verifikasiCicilan($riwayat, $this->admin, 'Bukti valid sesuai mutasi');

        $riwayat->refresh();
        $this->assertEquals('diterima', $riwayat->status);
        $this->assertNotNull($riwayat->transaksi_kas_id);

        // Cek entri kas
        $kas = KeuanganTransaksiKas::find($riwayat->transaksi_kas_id);
        $this->assertNotNull($kas);
        $this->assertEquals('masuk', $kas->jenis);
        $this->assertEquals(600000, (float) $kas->nominal);

        // Cek sinkronisasi Jurnal Umum Double-Entry
        $jurnal = JurnalTransaksi::where('nomor_referensi', $kas->nomor_transaksi)->first();
        $this->assertNotNull($jurnal);
        $this->assertEquals(600000, (float) $jurnal->total_nominal);
        $this->assertEquals(2, $jurnal->detail()->count());

        // 3. Batalkan cicilan dan pastikan kas serta jurnal terhapus
        $service->batalkanCicilan($riwayat, $this->admin, 'Salah verifikasi rekening');

        $riwayat->refresh();
        $this->assertEquals('menunggu_konfirmasi', $riwayat->status);
        $this->assertNull(KeuanganTransaksiKas::find($kas->id));
        $this->assertNull(JurnalTransaksi::where('nomor_referensi', $kas->nomor_transaksi)->first());
    }

    public function test_penggajian_tutor_finalisasi_membuat_kas_keluar_dan_jurnal_akuntansi_sinkron(): void
    {
        $sk = SkPenggajianTutor::create([
            'nomor_sk' => 'SK/01/TEST/2026',
            'judul_sk' => 'SK Tarif Uji Coba',
            'berlaku_mulai' => now(),
            'is_aktif' => true,
        ]);

        $itemSk = SkPenggajianItem::create([
            'sk_penggajian_tutor_id' => $sk->id,
            'kode_item' => 'KOM_2JAM',
            'kategori' => 'Komunitas',
            'nama_layanan' => 'Tutorial Komunitas 2 Jam',
            'nominal_tarif' => 75000,
            'satuan' => 'Sesi',
            'durasi_menit' => 120,
        ]);

        $payroll = PenggajianTutor::create([
            'tutor_id' => $this->tutor->id,
            'sk_penggajian_tutor_id' => $sk->id,
            'periode_bulan' => 10,
            'periode_tahun' => 2026,
            'status' => 'draf',
        ]);

        PenggajianTutorDetail::create([
            'penggajian_tutor_id' => $payroll->id,
            'sk_penggajian_item_id' => $itemSk->id,
            'tanggal_kegiatan' => now()->toDateString(),
            'jenis_kegiatan' => 'tutorial',
            'deskripsi' => 'Tutorial Matematika Sesi 1',
            'volume' => 4,
            'tarif_satuan' => 75000,
            'subtotal' => 300000,
            'tipe_nilai' => 'penambah',
            'sumber_data' => 'input_manual',
        ]);

        $payrollService = app(PenggajianTutorService::class);
        $payrollService->finalisasiDanBukuKas($payroll, $this->admin, 'Payroll disetujui');

        $payroll->refresh();
        $this->assertEquals('disetujui', $payroll->status);
        $this->assertNotNull($payroll->nomor_transaksi_kas);

        // Verifikasi Kas Keluar di Keuangan SIMPIKAT
        $kas = KeuanganTransaksiKas::where('nomor_transaksi', $payroll->nomor_transaksi_kas)->first();
        $this->assertNotNull($kas);
        $this->assertEquals('keluar', $kas->jenis);
        $this->assertEquals(300000, (float) $kas->nominal);

        // Verifikasi Jurnal Umum Double-Entry
        $jurnal = JurnalTransaksi::where('nomor_referensi', $kas->nomor_transaksi)->first();
        $this->assertNotNull($jurnal);
        $this->assertEquals(300000, (float) $jurnal->total_nominal);

        // Uji Pembukaan Kunci (Rollback) melalui Controller
        $controller = app(\App\Http\Controllers\Admin\PenggajianAdminController::class);
        $response = $controller->bukaKunci($payroll);

        $payroll->refresh();
        $this->assertEquals('draf', $payroll->status);
        $this->assertNull(KeuanganTransaksiKas::where('nomor_transaksi', $kas->nomor_transaksi)->first());
        $this->assertNull(JurnalTransaksi::where('nomor_referensi', $kas->nomor_transaksi)->first());
    }

    public function test_tutor_cetak_slip_gaji_dengan_rincian_komponen_lengkap(): void
    {
        $sk = SkPenggajianTutor::create([
            'nomor_sk' => 'SK/02/SLIP/2026',
            'judul_sk' => 'SK Tarif Slip Gaji',
            'berlaku_mulai' => now(),
            'is_aktif' => true,
        ]);

        $itemSk = SkPenggajianItem::create([
            'sk_penggajian_tutor_id' => $sk->id,
            'kode_item' => 'KOM_2JAM',
            'kategori' => 'Komunitas',
            'nama_layanan' => 'Tutorial Komunitas 2 Jam',
            'nominal_tarif' => 75000,
            'satuan' => 'Sesi',
            'durasi_menit' => 120,
        ]);

        $slip = PenggajianTutor::create([
            'tutor_id' => $this->tutor->id,
            'sk_penggajian_tutor_id' => $sk->id,
            'periode_bulan' => 11,
            'periode_tahun' => 2026,
            'total_honor_tutorial' => 300000,
            'total_honor_tambahan' => 100000,
            'total_potongan' => 0,
            'grand_total_diterima' => 400000,
            'status' => 'disetujui',
        ]);

        PenggajianTutorDetail::create([
            'penggajian_tutor_id' => $slip->id,
            'sk_penggajian_item_id' => $itemSk->id,
            'tanggal_kegiatan' => now()->toDateString(),
            'jenis_kegiatan' => 'tutorial',
            'deskripsi' => 'Tutorial Sosiologi Kelas XII',
            'durasi_menit' => 120,
            'is_abk' => false,
            'volume' => 4,
            'tarif_satuan' => 75000,
            'subtotal' => 300000,
            'tipe_nilai' => 'penambah',
            'sumber_data' => 'import_presensi',
        ]);

        // Mengakses lembar cetak sebagai tutor pemilik
        $response = $this->actingAs($this->tutor)->get(route('tutor.slip_gaji.cetak', $slip->id));
        $response->assertStatus(200);
        $response->assertSee('BUKTI PEMBAYARAN HONORARIUM');
        $response->assertSee('Tutorial Sosiologi Kelas XII');
        $response->assertSee('300.000');
    }
}
