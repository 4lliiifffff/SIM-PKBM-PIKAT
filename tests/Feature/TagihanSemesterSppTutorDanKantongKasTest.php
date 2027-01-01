<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\AkunKeuangan;
use App\Models\JurnalTransaksi;
use App\Models\KeuanganKantongKas;
use App\Models\KeuanganKategoriLabel;
use App\Models\KeuanganTransaksiKas;
use App\Models\Murid;
use App\Models\Pengguna;
use App\Models\RaporAkademik;
use App\Models\Rombel;
use App\Models\TagihanEntitasTujuan;
use App\Models\TagihanPaketTahunan;
use App\Models\TagihanPembayaran;
use App\Models\TahunAjaran;
use App\Services\Keuangan\LayananPenangguhanMurid;
use App\Services\Keuangan\LayananTagihanSemester;
use App\Services\Keuangan\PelunasanTagihanService;
use App\Services\Spreadsheet\LayananExcelRingan;
use Carbon\Carbon;
use Database\Seeders\KeuanganAkuntansiSeeder;
use Database\Seeders\KeuanganKantongKasSeeder;
use Database\Seeders\TagihanEntitasTujuanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TagihanSemesterSppTutorDanKantongKasTest extends TestCase
{
    use RefreshDatabase;

    protected Pengguna $admin;

    protected Pengguna $kepsek;

    protected Pengguna $tutorPengampu;

    protected Pengguna $tutorLain;

    protected Pengguna $wali;

    protected Murid $murid;

    protected TahunAjaran $tahunAjaran;

    protected TagihanEntitasTujuan $entitasSekolah;

    protected KeuanganKategoriLabel $katMasukA;

    protected KeuanganKategoriLabel $katMasukB;

    protected KeuanganKategoriLabel $katKeluarA;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['admin', 'kepala_sekolah', 'tutor', 'orang_tua', 'murid'] as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }

        $this->seed(KeuanganAkuntansiSeeder::class);
        $this->seed(KeuanganKantongKasSeeder::class);
        $this->seed(TagihanEntitasTujuanSeeder::class);

        $this->admin = Pengguna::create([
            'nama' => 'Admin Keuangan Uji',
            'nama_pengguna' => 'admin_keu_uji',
            'email' => 'admin_keu_uji@test.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'admin',
            'status' => 'aktif',
        ]);
        $this->admin->assignRole('admin');

        $this->kepsek = Pengguna::create([
            'nama' => 'Kepala Sekolah Uji',
            'nama_pengguna' => 'kepsek_keu_uji',
            'email' => 'kepsek_keu_uji@test.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'kepala_sekolah',
            'status' => 'aktif',
        ]);
        $this->kepsek->assignRole('kepala_sekolah');

        $this->tutorPengampu = Pengguna::create([
            'nama' => 'Tutor Pengampu Uji',
            'nama_pengguna' => 'tutor_pengampu_uji',
            'email' => 'tutor_pengampu@test.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'tutor',
            'status' => 'aktif',
        ]);
        $this->tutorPengampu->assignRole('tutor');

        $this->tutorLain = Pengguna::create([
            'nama' => 'Tutor Lain Uji',
            'nama_pengguna' => 'tutor_lain_uji',
            'email' => 'tutor_lain@test.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'tutor',
            'status' => 'aktif',
        ]);
        $this->tutorLain->assignRole('tutor');

        $this->wali = Pengguna::create([
            'nama' => 'Orang Tua Murid Uji',
            'nama_pengguna' => 'wali_sem_uji',
            'email' => 'wali_sem@test.com',
            'kata_sandi' => Hash::make('password123'),
            'peran' => 'orang_tua',
            'status' => 'aktif',
        ]);
        $this->wali->assignRole('orang_tua');

        $this->tahunAjaran = TahunAjaran::firstOrCreate(
            ['kode' => '20261'],
            [
                'nama' => '2026/2027 Ganjil',
                'semester' => 'ganjil',
                'is_aktif' => true,
                'tanggal_mulai' => '2026-07-01',
                'tanggal_selesai' => '2026-12-31',
            ]
        );

        $rombel = Rombel::create([
            'nama_rombel' => 'Paket C Fase E',
            'tingkat' => '10',
            'program' => 'Paket C',
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'tutor_id' => $this->tutorPengampu->id,
        ]);

        $this->murid = Murid::create([
            'wali_id' => $this->wali->id,
            'tutor_id' => $this->tutorPengampu->id,
            'nomor_register' => 'REG-2026-5001',
            'nomor_induk' => '26005001',
            'nisn' => '0099887766',
            'nama_lengkap' => 'Nadia Kesetaraan',
            'jenis_kelamin' => 'P',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2009-04-12',
            'nomor_wa' => '081234567800',
            'alamat_lengkap' => 'Jl. Pendidikan No. 1 Bandung',
            'program_pendidikan' => 'Paket C',
            'tingkat_kelas' => '10',
            'status_murid' => 'aktif',
            'status_siswa' => 'aktif',
            'is_dikunci' => true,
            'dikunci_pada' => now(),
        ]);

        RaporAkademik::create([
            'murid_id' => $this->murid->id,
            'peserta_didik_id' => $this->murid->id,
            'rombel_id' => $rombel->id,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'semester' => 'ganjil',
        ]);

        $this->entitasSekolah = TagihanEntitasTujuan::where('kode', 'sekolah')->firstOrFail();

        $this->katMasukA = KeuanganKategoriLabel::firstOrCreate(
            ['nama_label' => 'SPP / Iuran Warga Belajar', 'jenis' => 'masuk'],
            ['kode_akun_pemetaan' => '4101', 'urutan' => 1, 'is_aktif' => true]
        );
        $this->katMasukB = KeuanganKategoriLabel::firstOrCreate(
            ['nama_label' => 'Dana BOSP Kesetaraan', 'jenis' => 'masuk'],
            ['kode_akun_pemetaan' => '4102', 'urutan' => 2, 'is_aktif' => true]
        );
        $this->katKeluarA = KeuanganKategoriLabel::firstOrCreate(
            ['nama_label' => 'Belanja ATK & Bahan Pembelajaran', 'jenis' => 'keluar'],
            ['kode_akun_pemetaan' => '5101', 'urutan' => 1, 'is_aktif' => true]
        );
    }

    public function test_tagihan_semester_3_bulan_50_25_25_carry_over_dan_penangguhan_opsi_1a(): void
    {
        $layananSem = app(LayananTagihanSemester::class);
        $layananTangguh = app(LayananPenangguhanMurid::class);
        $pelunasan = app(PelunasanTagihanService::class);

        // 1. Terbitkan Tagihan Semester 3 Bulan (50% / 25% / 25%) senilai Rp 4.000.000
        $res = $layananSem->terbitkanPaketSemester([
            'tipe_paket' => 'semester',
            'mode_target' => 'murid',
            'murid_id' => $this->murid->id,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'semester' => 'ganjil',
            'entitas_tujuan_id' => $this->entitasSekolah->id,
            'nominal_total_semester' => 4000000,
            'hari_jatuh_tempo' => 10,
            'tanggal_surat' => '2026-07-01',
        ], $this->admin);

        $this->assertCount(1, $res['dibuat']);
        /** @var TagihanPaketTahunan $paket */
        $paket = $res['dibuat'][0]->fresh(['posTagihan']);
        $this->assertTrue($paket->isTagihanSemester());
        $this->assertSame('50_25_25', $paket->skema_angsuran);
        $this->assertSame(3, (int) $paket->jumlah_bulan);
        $this->assertCount(3, $paket->posTagihan);

        $pos = $paket->posTagihan->sortBy('nomor_urut')->values();
        $this->assertSame(2000000.0, (float) $pos[0]->nominal_tagihan);
        $this->assertSame(50.0, (float) $pos[0]->persentase_angsuran);
        $this->assertSame(1000000.0, (float) $pos[1]->nominal_tagihan);
        $this->assertSame(25.0, (float) $pos[1]->persentase_angsuran);
        $this->assertSame(1000000.0, (float) $pos[2]->nominal_tagihan);
        $this->assertSame(25.0, (float) $pos[2]->persentase_angsuran);

        // 2. Simulasi Bulan 1 belum dibayar pada 15 Agustus 2026 -> menumpuk (carry-over) ke Bulan 2
        $rincian = $layananSem->hitungRincianBergulir($paket, Carbon::parse('2026-08-15'));
        $this->assertSame(2000000.0, $rincian['daftar_bulan'][1]['tunggakan_sebelumnya']);
        $this->assertSame(3000000.0, $rincian['daftar_bulan'][1]['total_harus_dibayar']);

        // 3. Bayar baru Rp 2.000.000 (baru 50%), lalu cek penangguhan lewat jatuh tempo Bulan ke-3 (11 Sep 2026) -> WAJIB DITANGGUHKAN (Opsi 1A)
        $pelunasan->catatPembayaranLangsungAdmin($pos[0], [
            'nominal_dibayar' => 2000000,
            'tanggal_bayar' => '2026-08-20',
        ], $this->admin);

        $evalTangguh = $layananTangguh->evaluasiMurid($this->murid->fresh(), Carbon::parse('2026-09-11'), true, $this->admin);
        $this->assertTrue($evalTangguh['ditangguhkan']);
        $this->assertTrue($this->murid->fresh()->sedangDitangguhkanTagihan(Carbon::parse('2026-09-11')));

        // 4. Lunasi sisa Rp 2.000.000 (100% lunas) -> otomatis aktif kembali!
        $pelunasan->catatPembayaranLangsungAdmin($pos[1]->fresh(), [
            'nominal_dibayar' => 2000000,
            'tanggal_bayar' => '2026-09-12',
        ], $this->admin);

        $this->assertFalse($this->murid->fresh()->sedangDitangguhkanTagihan(Carbon::parse('2026-09-12')));
        $this->assertSame('lunas', $paket->fresh()->status_paket);
    }

    public function test_tagihan_semester_3_bln_dan_spp_6_bln_bersamaan_serta_isolasi_fifo(): void
    {
        $layananSem = app(LayananTagihanSemester::class);
        $pelunasan = app(PelunasanTagihanService::class);

        // Terbitkan KEDUANYA untuk murid yang sama pada semester yang sama
        $resSem = $layananSem->terbitkanPaketSemester([
            'tipe_paket' => 'semester',
            'mode_target' => 'murid',
            'murid_id' => $this->murid->id,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'semester' => 'ganjil',
            'entitas_tujuan_id' => $this->entitasSekolah->id,
            'nominal_total_semester' => 2000000,
            'hari_jatuh_tempo' => 10,
        ], $this->admin);

        $resSpp = $layananSem->terbitkanPaketSemester([
            'tipe_paket' => 'spp',
            'mode_target' => 'murid',
            'murid_id' => $this->murid->id,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'semester' => 'ganjil',
            'entitas_tujuan_id' => $this->entitasSekolah->id,
            'mode_nominal' => 'per_bulan',
            'nominal_per_bulan' => 500000,
            'hari_jatuh_tempo' => 10,
        ], $this->admin);

        $this->assertCount(1, $resSem['dibuat']);
        $this->assertCount(1, $resSpp['dibuat']);

        $paketSem = $resSem['dibuat'][0]->fresh(['posTagihan']);
        $paketSpp = $resSpp['dibuat'][0]->fresh(['posTagihan']);
        $this->assertCount(3, $paketSem->posTagihan);
        $this->assertCount(6, $paketSpp->posTagihan);

        // Bayar kelebihan pada Tagihan Semester 3 Bulan (bayar Rp 2.300.000 atas kewajiban Rp 2.000.000):
        // HARUS terisolasi dari SPP 6 Bulan (SPP tetap terbayar Rp 0!) dan kelebihan Rp 300.000 otomatis menjadi Refund!
        $posSem1 = $paketSem->posTagihan->sortBy('nomor_urut')->first();
        $riwayat = $pelunasan->catatPembayaranLangsungAdmin($posSem1, [
            'nominal_dibayar' => 2300000,
            'tanggal_bayar' => '2026-07-08',
        ], $this->admin, [
            'mode_kelebihan' => 'perpanjang_periode', // sengaja dikirim perpanjang_periode -> harus dipaksa refund oleh engine!
            'wajib_konfirmasi_ganda' => true,
            'konfirmasi_kelebihan' => true,
        ]);

        $this->assertSame('refund', $riwayat->mode_kelebihan);
        $this->assertSame(300000.0, (float) $riwayat->nominal_kelebihan_refund);
        $this->assertSame('perlu_dikembalikan', $riwayat->status_refund);
        $this->assertSame(0.0, (float) $paketSpp->fresh()->total_terbayar);
    }

    public function test_tutor_pengampu_dapat_melihat_detail_tagihan_read_only_tanpa_bukti_rekening_dan_tutor_lain_403(): void
    {
        $layananSem = app(LayananTagihanSemester::class);
        $pelunasan = app(PelunasanTagihanService::class);

        $resSem = $layananSem->terbitkanPaketSemester([
            'tipe_paket' => 'semester',
            'mode_target' => 'murid',
            'murid_id' => $this->murid->id,
            'tahun_ajaran_id' => $this->tahunAjaran->id,
            'semester' => 'ganjil',
            'entitas_tujuan_id' => $this->entitasSekolah->id,
            'nominal_total_semester' => 3000000,
            'hari_jatuh_tempo' => 10,
        ], $this->admin);

        $pos1 = $resSem['dibuat'][0]->posTagihan()->orderBy('nomor_urut')->firstOrFail();
        $pelunasan->catatPembayaranLangsungAdmin($pos1, [
            'nominal_dibayar' => 1500000,
            'tanggal_bayar' => '2026-07-05',
            'nomor_rekening_pengirim' => '99887766554433',
            'file_bukti_bayar' => 'bukti_tagihan/rahasia_orang_tua_xyz.jpg',
        ], $this->admin);

        // Tutor Pengampu: 200 OK di rekap tagihan & detail tab tagihan, tanpa kebocoran file bukti / nomor rekening pengirim
        $respIndex = $this->actingAs($this->tutorPengampu)->get(route('tutor.murid.tagihan'));
        $respIndex->assertStatus(200);
        $respIndex->assertSee('Nadia Kesetaraan');
        $respIndex->assertSee('1/3 Angsuran Lunas');

        $respDetail = $this->actingAs($this->tutorPengampu)->get(route('tutor.murid.detail', ['murid' => $this->murid->id, 'tab' => 'tagihan']));
        $respDetail->assertStatus(200);
        $respDetail->assertSee('Ringkasan Tagihan Nadia Kesetaraan');
        $respDetail->assertSee('1.500.000');
        $respDetail->assertDontSee('rahasia_orang_tua_xyz.jpg');
        $respDetail->assertDontSee('99887766554433');

        // Tutor Lain yang bukan pengampu: 403 Forbidden & tidak melihat murid di daftar tagihan
        $this->actingAs($this->tutorLain)->get(route('tutor.murid.detail', ['murid' => $this->murid->id, 'tab' => 'tagihan']))
            ->assertStatus(403);
        $this->actingAs($this->tutorLain)->get(route('tutor.murid.tagihan'))
            ->assertStatus(200)
            ->assertDontSee('Nadia Kesetaraan');
    }

    public function test_keuangan_kantong_kas_edit_kategori_resinkron_jurnal_transfer_cetak_dan_excel(): void
    {
        $kasKecil = KeuanganKantongKas::where('kode', 'kas_kecil')->firstOrFail();
        $bankBni = KeuanganKantongKas::where('kode', 'bank_bni')->firstOrFail();
        $bankBjb = KeuanganKantongKas::where('kode', 'bank_bjb')->firstOrFail();

        // 1. Catat Pemasukan Kas ke Bank BNI (COA 1102)
        $this->actingAs($this->admin)->post(route('admin.keuangan.kas_sederhana.simpan'), [
            'tanggal' => date('Y-m-d'),
            'jenis' => 'masuk',
            'kantong_kas_id' => $bankBni->id,
            'kategori_label_id' => $this->katMasukA->id,
            'nominal' => 2500000,
            'keterangan' => 'Penerimaan Iuran Awal Uji',
            'nama_pihak' => 'Wali Murid Uji',
        ])->assertRedirect();

        $trx = KeuanganTransaksiKas::latest('id')->firstOrFail();
        $this->assertSame($bankBni->id, $trx->kantong_kas_id);

        $jurnalAwal = JurnalTransaksi::where('nomor_referensi', $trx->nomor_transaksi)->with('detail.akun')->firstOrFail();
        $debitAwal = $jurnalAwal->detail->firstWhere('debit', '>', 0);
        $this->assertSame('1102', $debitAwal?->akun?->kode_akun);

        // 2. Edit ulang kategori & pindahkan sumber dana ke Bank BJB (COA 1103) -> Jurnal Umum WAJIB ikut tersinkron!
        $this->actingAs($this->admin)->put(route('admin.keuangan.kas_sederhana.update', $trx->id), [
            'tanggal' => date('Y-m-d'),
            'kantong_kas_id' => $bankBjb->id,
            'kategori_label_id' => $this->katMasukB->id,
            'nominal' => 2500000,
            'keterangan' => 'Revisi ke Dana BOSP Bank BJB',
            'nama_pihak' => 'Disdik',
        ])->assertRedirect();

        $trx->refresh();
        $this->assertSame($bankBjb->id, $trx->kantong_kas_id);
        $this->assertSame($this->katMasukB->id, $trx->kategori_label_id);

        $jurnalBaru = JurnalTransaksi::where('nomor_referensi', $trx->nomor_transaksi)->with('detail.akun')->firstOrFail();
        $debitBaru = $jurnalBaru->detail->firstWhere('debit', '>', 0);
        $kreditBaru = $jurnalBaru->detail->firstWhere('kredit', '>', 0);
        $this->assertSame('1103', $debitBaru?->akun?->kode_akun);
        $this->assertSame('4102', $kreditBaru?->akun?->kode_akun);

        // 3. Transfer Antar-Kantong: Bank BJB -> Cash Kas Kecil (Rp 500.000)
        $this->actingAs($this->admin)->post(route('admin.keuangan.transfer_kantong.simpan'), [
            'tanggal' => date('Y-m-d'),
            'kantong_asal_id' => $bankBjb->id,
            'kantong_tujuan_id' => $kasKecil->id,
            'nominal' => 500000,
            'keterangan' => 'Tarik tunai kas kecil harian',
        ])->assertRedirect();

        $trfKeluar = KeuanganTransaksiKas::where('jenis_mutasi', 'transfer_internal')->where('jenis', 'keluar')->firstOrFail();
        $trfMasuk = KeuanganTransaksiKas::where('jenis_mutasi', 'transfer_internal')->where('jenis', 'masuk')->firstOrFail();
        $this->assertSame($trfMasuk->id, $trfKeluar->pasangan_transaksi_id);
        $this->assertSame($trfKeluar->id, $trfMasuk->pasangan_transaksi_id);

        // 4. Cetak A4 PDF View memuat Kas Kecil, Kas Besar, Bank BNI, Bank BJB & Rekap Kategori
        $respCetak = $this->actingAs($this->admin)->get(route('admin.keuangan.cetak_laporan', ['mode' => 'tahun', 'tahun' => date('Y'), 'jenis' => 'bku']));
        $respCetak->assertStatus(200);
        $respCetak->assertSee('Rangkuman Posisi Saldo Kas Kecil, Kas Besar, dan Rekening Bank');
        $respCetak->assertSee('Cash - Kas Kecil');
        $respCetak->assertSee('Cash - Kas Besar');
        $respCetak->assertSee('Bank BNI');
        $respCetak->assertSee('Bank BJB');

        // 5. Ekspor Excel (.xlsx) untuk Admin & Kepala Sekolah menghasilkan file XLSX valid terbaca!
        $respExcel = $this->actingAs($this->admin)->get(route('admin.keuangan.ekspor_excel', ['mode' => 'tahun', 'tahun' => date('Y'), 'jenis' => 'bku']));
        $respExcel->assertStatus(200);
        $fileExcel = $respExcel->getFile()->getPathname();
        $hasilExcel = app(LayananExcelRingan::class)->bacaFile($fileExcel);
        $barisSheet1 = $hasilExcel['baris'] ?? [];
        $gabunganTeks = implode(' | ', array_map(fn ($r) => implode(' ', $r), $barisSheet1));
        $this->assertStringContainsString('Cash - Kas Kecil', $gabunganTeks);
        $this->assertStringContainsString('Cash - Kas Besar', $gabunganTeks);
        $this->assertStringContainsString('Bank BNI', $gabunganTeks);
        $this->assertStringContainsString('Bank BJB', $gabunganTeks);

        $this->actingAs($this->kepsek)->get(route('kepala_sekolah.keuangan.ekspor_excel', ['mode' => 'tahun', 'tahun' => date('Y')]))
            ->assertStatus(200);

        // 6. Hapus 1 baris transfer -> otomatis menghapus kedua baris pasangan & jurnal transfer!
        $this->actingAs($this->admin)->delete(route('admin.keuangan.kas_sederhana.hapus', $trfKeluar->id))->assertRedirect();
        $this->assertDatabaseMissing('keuangan_transaksi_kas', ['id' => $trfKeluar->id]);
        $this->assertDatabaseMissing('keuangan_transaksi_kas', ['id' => $trfMasuk->id]);
        $this->assertDatabaseMissing('jurnal_transaksi', ['nomor_referensi' => $trfKeluar->nomor_transaksi]);
    }
}
