<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Murid;
use App\Models\Pengguna;
use App\Models\TagihanPaketTahunan;
use App\Models\TagihanPembayaran;
use App\Services\Keuangan\LayananPenangguhanMurid;
use App\Services\Keuangan\LayananTagihanSemester;
use App\Services\SsoService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class TagihanSemesterDanPenangguhanMuridTest extends TestCase
{
    public function test_susun_periode_bulan_semester_ganjil_dan_genap(): void
    {
        $layanan = new LayananTagihanSemester;

        $ganjil = $layanan->susunPeriodeBulanSemester('ganjil', 2026, 10);
        $this->assertSame('ganjil', $ganjil['semester']);
        $this->assertSame('2026-07-01', $ganjil['tanggal_mulai_semester']);
        $this->assertSame('2026-12-31', $ganjil['tanggal_akhir_semester']);
        $this->assertCount(6, $ganjil['bulan_list']);
        $this->assertSame([7, 8, 9, 10, 11, 12], array_column($ganjil['bulan_list'], 'bulan'));
        $this->assertSame('2026-07-10', $ganjil['bulan_list'][0]['tanggal_jatuh_tempo']);

        $genap = $layanan->susunPeriodeBulanSemester('genap', 2026, 15);
        $this->assertSame('genap', $genap['semester']);
        $this->assertSame('2027-01-01', $genap['tanggal_mulai_semester']);
        $this->assertSame('2027-06-30', $genap['tanggal_akhir_semester']);
        $this->assertCount(6, $genap['bulan_list']);
        $this->assertSame([1, 2, 3, 4, 5, 6], array_column($genap['bulan_list'], 'bulan'));
        $this->assertSame('2027-06-15', $genap['bulan_list'][5]['tanggal_jatuh_tempo']);
    }

    public function test_bagi_rata_nominal_semester_presisi_tanpa_kehilangan_rupiah(): void
    {
        $bulat = LayananTagihanSemester::bagiRataNominalSemester(3000000, 6);
        $this->assertSame([500000.0, 500000.0, 500000.0, 500000.0, 500000.0, 500000.0], $bulat);
        $this->assertSame(3000000.0, array_sum($bulat));

        $ganjil = LayananTagihanSemester::bagiRataNominalSemester(1000000, 6);
        $this->assertSame(1000000.0, array_sum($ganjil));
        $this->assertSame(166666.0, $ganjil[0]);
        $this->assertSame(166670.0, $ganjil[5]);
    }

    public function test_hitung_rincian_bergulir_carry_over_bulan_1_ke_bulan_2_tanpa_double_counting(): void
    {
        $layanan = new LayananTagihanSemester;

        $paket = new TagihanPaketTahunan([
            'tipe_paket' => 'semester',
            'semester' => 'ganjil',
            'jumlah_bulan' => 6,
            'tanggal_mulai_semester' => '2026-07-01',
            'tanggal_akhir_semester' => '2026-12-31',
        ]);

        $posList = collect();
        foreach ([7, 8, 9, 10, 11, 12] as $idx => $bulan) {
            $pos = new TagihanPembayaran([
                'nomor_urut' => $idx + 1,
                'judul_tagihan' => 'Tagihan Bulanan',
                'periode_bulan' => $bulan,
                'periode_tahun' => 2026,
                'nominal_tagihan' => 500000,
                'total_terbayar' => 0,
                'sisa_tagihan' => 500000,
                'tanggal_jatuh_tempo' => sprintf('2026-%02d-10', $bulan),
                'status' => 'belum_dibayar',
            ]);
            $pos->id = $idx + 1;
            $posList->push($pos);
        }
        $paket->setRelation('posTagihan', $posList);

        // Tanggal acuan 15 Agustus 2026: Bulan 1 (Juli) belum dibayar -> masuk ke Bulan 2 (Agustus) sebagai tunggakan
        $rincian = $layanan->hitungRincianBergulir($paket, Carbon::parse('2026-08-15'));

        // Total kewajiban 1 semester tetap Rp 3.000.000 (ZERO double-counting!)
        $this->assertSame(3000000.0, $rincian['total_semester']);
        $this->assertSame(0.0, $rincian['total_terbayar']);
        $this->assertSame(3000000.0, $rincian['sisa_semester']);

        // Bulan 1 (Juli): menunggak, tunggakan sebelumnya 0
        $this->assertSame('menunggak', $rincian['daftar_bulan'][0]['status_visual']);
        $this->assertSame(0.0, $rincian['daftar_bulan'][0]['tunggakan_sebelumnya']);
        $this->assertSame(500000.0, $rincian['daftar_bulan'][0]['total_harus_dibayar']);

        // Bulan 2 (Agustus): membawa tunggakan Bulan 1 sebesar Rp 500.000 -> total harus dibayar Rp 1.000.000
        $this->assertSame(500000.0, $rincian['daftar_bulan'][1]['tunggakan_sebelumnya']);
        $this->assertSame(1000000.0, $rincian['daftar_bulan'][1]['total_harus_dibayar']);
    }

    public function test_simulasi_alokasi_fifo_kelebihan_bayar_memotong_bulan_berikutnya_secara_berurutan(): void
    {
        $layanan = new LayananTagihanSemester;

        $kandidat = collect();
        foreach ([7, 8, 9, 10] as $idx => $bulan) {
            $pos = new TagihanPembayaran([
                'paket_tahunan_id' => 10,
                'nomor_urut' => $idx + 1,
                'judul_tagihan' => 'Tagihan Bulanan',
                'periode_bulan' => $bulan,
                'periode_tahun' => 2026,
                'nominal_tagihan' => 500000,
                'total_terbayar' => 0,
                'sisa_tagihan' => 500000,
                'tanggal_jatuh_tempo' => sprintf('2026-%02d-10', $bulan),
                'status' => 'belum_dibayar',
            ]);
            $pos->id = 100 + $idx;
            $kandidat->push($pos);
        }

        // Orang tua membayar Rp 1.300.000 pada Agustus 2026 -> Juli 500k (lunas), Agu 500k (lunas), Sep 300k (sisa 200k)
        $sim = $layanan->simulasiAlokasiFifo($kandidat[0], 1300000.0, Carbon::parse('2026-08-05'), $kandidat);

        $this->assertSame(1300000.0, $sim['total_teralokasi']);
        $this->assertSame(0.0, $sim['sisa_tidak_teralokasi']);
        $this->assertSame(3, $sim['jumlah_bulan_terdampak']);

        $this->assertSame(500000.0, $sim['alokasi'][0]['nominal_alokasi']);
        $this->assertTrue($sim['alokasi'][0]['akan_lunas']);
        $this->assertSame('tunggakan_lalu', $sim['alokasi'][0]['jenis_alokasi']);

        $this->assertSame(500000.0, $sim['alokasi'][1]['nominal_alokasi']);
        $this->assertTrue($sim['alokasi'][1]['akan_lunas']);
        $this->assertSame('bulan_berjalan', $sim['alokasi'][1]['jenis_alokasi']);

        $this->assertSame(300000.0, $sim['alokasi'][2]['nominal_alokasi']);
        $this->assertFalse($sim['alokasi'][2]['akan_lunas']);
        $this->assertSame(200000.0, $sim['alokasi'][2]['sisa_sesudah']);
        $this->assertSame('potong_bulan_depan', $sim['alokasi'][2]['jenis_alokasi']);
    }

    public function test_aturan_opsi_a_penangguhan_murid_1_semester_dan_dispensasi(): void
    {
        $layanan = new LayananPenangguhanMurid;

        $paketBelumBayar = new TagihanPaketTahunan([
            'tipe_paket' => 'semester',
            'semester' => 'ganjil',
            'status_paket' => 'aktif',
            'total_kewajiban' => 3000000,
            'total_terbayar' => 0,
            'tanggal_mulai_semester' => '2026-07-01',
            'tanggal_akhir_semester' => '2026-12-31',
        ]);

        // Selama masih di dalam semester (31 Des 2026) -> BELUM ditangguhkan
        $this->assertFalse($layanan->apakahPaketMemicuPenangguhan($paketBelumBayar, Carbon::parse('2026-12-31')));

        // Setelah melewati akhir semester (1 Jan 2027) dengan total_terbayar == 0 -> DITANGGUHKAN
        $this->assertTrue($layanan->apakahPaketMemicuPenangguhan($paketBelumBayar, Carbon::parse('2027-01-01')));

        // Setelah ada pembayaran sah (total_terbayar > 0) -> TIDAK lagi memicu penangguhan (Opsi A)
        $paketSudahBayar = new TagihanPaketTahunan([
            'tipe_paket' => 'semester',
            'semester' => 'ganjil',
            'status_paket' => 'aktif',
            'total_kewajiban' => 3000000,
            'total_terbayar' => 500000,
            'tanggal_mulai_semester' => '2026-07-01',
            'tanggal_akhir_semester' => '2026-12-31',
        ]);
        $this->assertFalse($layanan->apakahPaketMemicuPenangguhan($paketSudahBayar, Carbon::parse('2027-01-15')));

        // Uji perilaku dispensasi pada model Murid
        $murid = new Murid([
            'is_ditangguhkan_tagihan' => true,
            'dispensasi_hingga' => null,
        ]);
        $this->assertTrue($murid->sedangDitangguhkanTagihan(Carbon::parse('2027-01-10')));

        $muridDispensasi = new Murid([
            'is_ditangguhkan_tagihan' => true,
            'dispensasi_hingga' => '2027-01-20',
        ]);
        $this->assertTrue($muridDispensasi->sedangDispensasiTagihan(Carbon::parse('2027-01-15')));
        $this->assertFalse($muridDispensasi->sedangDitangguhkanTagihan(Carbon::parse('2027-01-15')));
        $this->assertTrue($muridDispensasi->sedangDitangguhkanTagihan(Carbon::parse('2027-01-21')));
    }

    public function test_guard_sso_memblokir_murid_tertangguhkan_dan_mengizinkan_murid_aktif(): void
    {
        $sso = new SsoService;

        $userTangguh = new Pengguna(['peran' => 'murid', 'nama' => 'Murid Tangguh']);
        $userTangguh->setRelation('murid', new Murid(['is_ditangguhkan_tagihan' => true]));

        $this->assertFalse($sso->canAccessApp($userTangguh, 'presensi'));
        $this->assertFalse($sso->canAccessApp($userTangguh, 'lapor'));

        $userAktif = new Pengguna(['peran' => 'murid', 'nama' => 'Murid Aktif']);
        $userAktif->setRelation('murid', new Murid(['is_ditangguhkan_tagihan' => false]));

        $this->assertTrue($sso->canAccessApp($userAktif, 'presensi'));
        $this->assertTrue($sso->canAccessApp($userAktif, 'lapor'));
    }

    public function test_seluruh_rute_tagihan_semester_dan_penangguhan_terdaftar_resmi(): void
    {
        $this->assertTrue(Route::has('admin.keuangan.tagihan.paket_semester.store'));
        $this->assertTrue(Route::has('admin.keuangan.tagihan.paket_semester.cetak'));
        $this->assertTrue(Route::has('admin.keuangan.tagihan.evaluasi_penangguhan'));
        $this->assertTrue(Route::has('admin.keuangan.tagihan.detail_murid'));
        $this->assertTrue(Route::has('admin.keuangan.tagihan.dispensasi.store'));
        $this->assertTrue(Route::has('admin.keuangan.tagihan.dispensasi.destroy'));
        $this->assertTrue(Route::has('admin.keuangan.tagihan.bayar_manual'));
        $this->assertTrue(Route::has('murid.ditangguhkan'));
        $this->assertTrue(Route::has('admin.keuangan.kas_sederhana.update'));
        $this->assertTrue(Route::has('admin.keuangan.transfer_kantong.simpan'));
        $this->assertTrue(Route::has('admin.keuangan.ekspor_excel'));
        $this->assertTrue(Route::has('admin.keuangan.kantong.simpan'));
        $this->assertTrue(Route::has('kepala_sekolah.keuangan.ekspor_excel'));
        $this->assertTrue(Route::has('tutor.murid.tagihan'));

        // Pastikan rute portal murid dilindungi middleware cek_penangguhan_murid
        $muridRoute = Route::getRoutes()->getByName('murid.dashboard');
        $this->assertNotNull($muridRoute);
        $this->assertContains('cek_penangguhan_murid', $muridRoute->gatherMiddleware());
    }

    public function test_tagihan_semester_tiga_bulan_50_25_25_dan_aturan_penangguhan_opsi_1a(): void
    {
        $bagiGenap = LayananTagihanSemester::bagiNominalSemesterTigaBulan(3000000);
        $this->assertSame([1500000.0, 750000.0, 750000.0], $bagiGenap);
        $this->assertSame(3000000.0, array_sum($bagiGenap));

        $bagiGanjil = LayananTagihanSemester::bagiNominalSemesterTigaBulan(1000001);
        $this->assertSame(1000001.0, array_sum($bagiGanjil));

        $layananSem = new LayananTagihanSemester;
        $periode3Bln = $layananSem->susunPeriodeBulanSemester('ganjil', 2026, 10, 3);
        $this->assertCount(3, $periode3Bln['bulan_list']);
        $this->assertSame([7, 8, 9], array_column($periode3Bln['bulan_list'], 'bulan'));

        $periodeKustom = $layananSem->susunPeriodeBulanSemester('ganjil', 2026, 10, 3, 8);
        $this->assertSame([8, 9, 10], array_column($periodeKustom['bulan_list'], 'bulan'));

        // Aturan Opsi 1A: Tagihan Semester 3 Bulan (50/25/25) memicu penangguhan bila lewat jatuh tempo bulan ke-3 & sisa > 0
        $layananTangguh = new LayananPenangguhanMurid;
        $paket3BlnBelumLunas = new TagihanPaketTahunan([
            'tipe_paket' => 'semester',
            'skema_angsuran' => '50_25_25',
            'jumlah_bulan' => 3,
            'status_paket' => 'aktif',
            'total_kewajiban' => 3000000,
            'total_terbayar' => 1500000,
            'sisa_kewajiban' => 1500000,
            'tanggal_mulai_semester' => '2026-07-01',
            'tanggal_akhir_semester' => '2026-09-30',
        ]);
        $pos3 = new TagihanPembayaran(['tanggal_jatuh_tempo' => '2026-09-10', 'status' => 'belum_dibayar', 'nominal_tagihan' => 750000, 'sisa_tagihan' => 750000]);
        $paket3BlnBelumLunas->setRelation('posTagihan', collect([$pos3]));

        // Pada tanggal jatuh tempo ke-3 (10 Sep 2026) -> belum ditangguhkan
        $this->assertFalse($layananTangguh->apakahPaketMemicuPenangguhan($paket3BlnBelumLunas, Carbon::parse('2026-09-10')));
        // Lewat tanggal jatuh tempo ke-3 (11 Sep 2026) dan sisa > 0 meski baru bayar 50% -> DITANGGUHKAN!
        $this->assertTrue($layananTangguh->apakahPaketMemicuPenangguhan($paket3BlnBelumLunas, Carbon::parse('2026-09-11')));

        // Jika sudah lunas 100% -> TIDAK memicu penangguhan
        $paket3BlnLunas = new TagihanPaketTahunan([
            'tipe_paket' => 'semester',
            'skema_angsuran' => '50_25_25',
            'jumlah_bulan' => 3,
            'status_paket' => 'lunas',
            'total_kewajiban' => 3000000,
            'total_terbayar' => 3000000,
            'sisa_kewajiban' => 0,
            'tanggal_mulai_semester' => '2026-07-01',
            'tanggal_akhir_semester' => '2026-09-30',
        ]);
        $paket3BlnLunas->setRelation('posTagihan', collect([$pos3]));
        $this->assertFalse($layananTangguh->apakahPaketMemicuPenangguhan($paket3BlnLunas, Carbon::parse('2026-09-15')));
    }

    public function test_view_tagihan_tidak_memakai_direktif_js_di_dalam_atribut_komponen_blade(): void
    {
        $views = [
            resource_path('views/orangtua/tagihan.blade.php'),
            resource_path('views/admin/keuangan/tagihan/index.blade.php'),
            resource_path('views/admin/keuangan/tagihan/detail_murid.blade.php'),
        ];

        foreach ($views as $file) {
            $konten = (string) file_get_contents($file);
            $nama = basename($file);
            // @click pada <x-komponen.ui.tombol> dilarang memakai @js() karena Blade tidak mengompilasinya di atribut komponen
            $this->assertDoesNotMatchRegularExpression(
                '/@click="[^"]*@js\(/s',
                $konten,
                "View {$nama} masih memakai @js() di dalam atribut @click komponen Blade."
            );
        }
    }

    public function test_helper_format_dan_bersihkan_rupiah_indonesia_presisi(): void
    {
        $this->assertSame('Rp 1.500.000', format_rupiah(1500000));
        $this->assertSame('1.500.000', format_rupiah(1500000, false));
        $this->assertSame('-Rp 250.000', format_rupiah(-250000));
        $this->assertSame('Rp 0', format_rupiah(0));

        $this->assertSame(1500000.0, bersihkan_rupiah('Rp 1.500.000'));
        $this->assertSame(3700000.0, bersihkan_rupiah('3.700.000'));
        $this->assertSame(500000.0, bersihkan_rupiah('500000.00'));
        $this->assertSame(0.0, bersihkan_rupiah(''));
    }

    public function test_seluruh_input_nominal_keuangan_dan_tagihan_memakai_format_rupiah_indonesia(): void
    {
        $views = [
            resource_path('views/orangtua/tagihan.blade.php'),
            resource_path('views/admin/keuangan/tagihan/index.blade.php'),
            resource_path('views/admin/keuangan/tagihan/detail_murid.blade.php'),
            resource_path('views/admin/keuangan/index.blade.php'),
        ];

        foreach ($views as $file) {
            $konten = (string) file_get_contents($file);
            $nama = basename($file);
            // Pastikan tidak ada input uang yang masih memakai type="number"
            $this->assertDoesNotMatchRegularExpression(
                '/<input[^>]*type="number"[^>]*name="[^"]*(nominal|debit|kredit|saldo_awal|tarif)[^"]*"/i',
                $konten,
                "View {$nama} masih memiliki input uang bertipe number tanpa format Rupiah Indonesia."
            );
        }
    }

    public function test_mitigasi_kelebihan_bayar_batas_semester_dan_deteksi_kelas_akhir(): void
    {
        $this->assertSame(1, LayananTagihanSemester::MAKS_SEMESTER_OTOMATIS);
        $this->assertSame(6, LayananTagihanSemester::MAKS_BULAN_MANDIRI_OTOMATIS);
        $this->assertTrue(Route::has('admin.keuangan.tagihan.cicilan.selesaikan_refund'));

        $mKelas12 = new \App\Models\Murid(['tingkat_kelas' => '12', 'status_murid' => 'aktif']);
        $mKelas9 = new \App\Models\Murid(['tingkat_kelas' => 'IX', 'status_murid' => 'aktif']);
        $mKelas6 = new \App\Models\Murid(['tingkat_kelas' => 'Kelas 6', 'status_murid' => 'aktif']);
        $mLulus = new \App\Models\Murid(['tingkat_kelas' => '11', 'status_murid' => 'lulus']);
        $mKelas10 = new \App\Models\Murid(['tingkat_kelas' => '10', 'status_murid' => 'aktif']);

        $this->assertTrue(LayananTagihanSemester::deteksiTingkatAkhir($mKelas12));
        $this->assertTrue(LayananTagihanSemester::deteksiTingkatAkhir($mKelas9));
        $this->assertTrue(LayananTagihanSemester::deteksiTingkatAkhir($mKelas6));
        $this->assertTrue(LayananTagihanSemester::deteksiTingkatAkhir($mLulus));
        $this->assertFalse(LayananTagihanSemester::deteksiTingkatAkhir($mKelas10));
    }

    public function test_modal_verifikasi_dan_detail_murid_memuat_kontrol_mitigasi_refund_dan_konfirmasi_ganda(): void
    {
        $adminIndex = (string) file_get_contents(resource_path('views/admin/keuangan/tagihan/index.blade.php'))
            .(string) file_get_contents(resource_path('views/admin/keuangan/tagihan/partials/_modals.blade.php'));
        $adminDetail = (string) file_get_contents(resource_path('views/admin/keuangan/tagihan/detail_murid.blade.php'));
        $kuitansi = (string) file_get_contents(resource_path('views/orangtua/kuitansi_cicilan.blade.php'));

        foreach (['name="mode_kelebihan"', 'value="refund"', 'name="konfirmasi_kelebihan"', 'modal-selesaikan-refund'] as $elemen) {
            $this->assertStringContainsString($elemen, $adminIndex, "Admin index/modals kehilangan kontrol mitigasi {$elemen}.");
            $this->assertStringContainsString($elemen, $adminDetail, "Detail murid kehilangan kontrol mitigasi {$elemen}.");
        }

        $this->assertStringContainsString('nominal_kelebihan_refund', $kuitansi);
    }
}
