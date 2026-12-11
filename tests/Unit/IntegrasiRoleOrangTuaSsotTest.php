<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\DokumenMurid;
use App\Models\Murid;
use App\Models\RaporAkademik;
use App\Models\TagihanPembayaran;
use App\Services\Keuangan\LayananRingkasanTagihanKeluarga;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class IntegrasiRoleOrangTuaSsotTest extends TestCase
{
    public function test_normalisasi_kode_jenis_dokumen_murid_mengenali_format_lama_dan_baru(): void
    {
        $this->assertSame('kk', DokumenMurid::normalisasiKodeJenis('kk'));
        $this->assertSame('kk', DokumenMurid::normalisasiKodeJenis('Kartu Keluarga (KK)'));
        $this->assertSame('kk', DokumenMurid::normalisasiKodeJenis('  kartu keluarga  '));

        $this->assertSame('akta', DokumenMurid::normalisasiKodeJenis('akta'));
        $this->assertSame('akta', DokumenMurid::normalisasiKodeJenis('akte_kelahiran'));
        $this->assertSame('akta', DokumenMurid::normalisasiKodeJenis('Akta Kelahiran'));

        $this->assertSame('pasfoto', DokumenMurid::normalisasiKodeJenis('pasfoto'));
        $this->assertSame('pasfoto', DokumenMurid::normalisasiKodeJenis('Pas Foto 3x4'));

        $this->assertSame('ijazah_terakhir', DokumenMurid::normalisasiKodeJenis('ijazah_terakhir'));
        $this->assertSame('ijazah_terakhir', DokumenMurid::normalisasiKodeJenis('Ijazah / SKL Terakhir'));

        $this->assertSame('ktp_murid', DokumenMurid::normalisasiKodeJenis('ktp_siswa'));
        $this->assertSame('rapor_sebelumnya', DokumenMurid::normalisasiKodeJenis('rapor_terakhir'));
        $this->assertSame('lainnya', DokumenMurid::normalisasiKodeJenis(''));
        $this->assertSame('lainnya', DokumenMurid::normalisasiKodeJenis(null));
    }

    public function test_status_kelengkapan_dokumen_wajib_ssot_seragam_untuk_label_panjang_dan_fallback_pasfoto(): void
    {
        $murid = new Murid(['pasfoto_url' => 'pasfoto/contoh.webp']);
        $murid->setRelation('dokumen', collect([
            new DokumenMurid(['jenis_dokumen' => 'Kartu Keluarga (KK)']),
            new DokumenMurid(['jenis_dokumen' => 'Akta Kelahiran']),
        ]));

        $status = $murid->statusKelengkapanDokumenWajib();

        $this->assertTrue($status['kk']['lengkap']);
        $this->assertTrue($status['akta']['lengkap']);
        $this->assertTrue($status['pasfoto']['lengkap']);
        $this->assertFalse($status['ijazah_terakhir']['lengkap']);
    }

    public function test_hitung_sisa_efektif_tagihan_menjamin_nol_untuk_status_lunas_dan_nonaktif(): void
    {
        $lunas = new TagihanPembayaran([
            'status' => 'lunas',
            'nominal_tagihan' => 500000,
            'total_terbayar' => 500000,
            'sisa_tagihan' => 0,
        ]);
        $this->assertSame(0.0, LayananRingkasanTagihanKeluarga::hitungSisaEfektif($lunas));
        $this->assertSame(0.0, $lunas->sisa_efektif);

        $lunasTerbayarNull = new TagihanPembayaran([
            'status' => 'lunas',
            'nominal_tagihan' => 500000,
            'total_terbayar' => 0,
        ]);
        $this->assertSame(0.0, LayananRingkasanTagihanKeluarga::hitungSisaEfektif($lunasTerbayarNull));

        $dibatalkan = new TagihanPembayaran([
            'status' => 'dibatalkan',
            'nominal_tagihan' => 300000,
            'total_terbayar' => 0,
        ]);
        $this->assertSame(0.0, LayananRingkasanTagihanKeluarga::hitungSisaEfektif($dibatalkan));

        $tidakAktif = new TagihanPembayaran([
            'status' => 'tidak_aktif',
            'nominal_tagihan' => 300000,
            'total_terbayar' => 0,
        ]);
        $this->assertSame(0.0, LayananRingkasanTagihanKeluarga::hitungSisaEfektif($tidakAktif));

        $dicicil = new TagihanPembayaran([
            'status' => 'dicicil',
            'nominal_tagihan' => 500000,
            'total_terbayar' => 200000,
        ]);
        $this->assertSame(300000.0, LayananRingkasanTagihanKeluarga::hitungSisaEfektif($dicicil));
        $this->assertSame(300000.0, $dicicil->sisa_efektif);
    }

    public function test_persentase_kehadiran_ssot_saat_nol_hari_efektif_adalah_nol_persen(): void
    {
        $raporKosong = new RaporAkademik([
            'hadir' => 0,
            'sakit' => 0,
            'izin' => 0,
            'alpa' => 0,
        ]);

        $this->assertSame(0.0, (float) $raporKosong->persentase_kehadiran);

        $raporTerisi = new RaporAkademik([
            'hadir' => 18,
            'sakit' => 1,
            'izin' => 1,
            'alpa' => 0,
        ]);

        $this->assertSame(90.0, (float) $raporTerisi->persentase_kehadiran);
    }

    public function test_helper_terbilang_tingkat_kelas_mendukung_kelas_1_sampai_12_arab_dan_romawi(): void
    {
        $harapan = [
            '1' => 'Satu',
            '6' => 'Enam',
            '7' => 'Tujuh',
            '9' => 'Sembilan',
            '10' => 'Sepuluh',
            '11' => 'Sebelas',
            '12' => 'Dua Belas',
            'VII' => 'Tujuh',
            'X' => 'Sepuluh',
            'XI' => 'Sebelas',
            'XII' => 'Dua Belas',
        ];

        foreach ($harapan as $masukan => $keluaran) {
            $this->assertSame($keluaran, terbilang_tingkat_kelas($masukan));
        }
    }

    public function test_seluruh_rute_portal_orang_tua_terdaftar_lengkap(): void
    {
        $ruteWajib = [
            'orangtua.dashboard',
            'orangtua.pendaftaran',
            'orangtua.pendaftaran.simpan',
            'orangtua.perkembangan',
            'orangtua.perkembangan.cetak',
            'orangtua.kehadiran',
            'orangtua.kartu',
            'orangtua.dokumen.unggah',
            'orangtua.dokumen.hapus',
            'orangtua.tagihan.index',
            'orangtua.tagihan.rekap_keluarga',
            'orangtua.tagihan.bayar',
            'orangtua.tagihan.kuitansi',
            'orangtua.tagihan.cicilan.kuitansi',
            'orangtua.tagihan.kartu_spp',
            'orangtua.profil.index',
            'orangtua.profil.perbarui',
            'orangtua.profil.ganti-password',
        ];

        foreach ($ruteWajib as $namaRute) {
            $this->assertTrue(Route::has($namaRute), "Rute {$namaRute} wajib terdaftar.");
        }
    }

    public function test_seluruh_view_orang_tua_mematuhi_standar_ui_dan_bebas_bug_regresi(): void
    {
        $dir = resource_path('views/orangtua');
        $files = glob($dir.DIRECTORY_SEPARATOR.'*.blade.php') ?: [];
        $this->assertCount(9, $files, 'Harus terdapat tepat 9 berkas Blade pada portal Orang Tua.');

        foreach ($files as $file) {
            $konten = (string) file_get_contents($file);
            $nama = basename($file);

            $this->assertStringNotContainsString("route('admin.", $konten, "View {$nama} masih merujuk route('admin.*')");
            $this->assertStringNotContainsString('route("admin.', $konten, "View {$nama} masih merujuk route(\"admin.*\")");
            $this->assertStringNotContainsString(':options=', $konten, "View {$nama} masih memakai atribut salah :options pada dropdown-searchable");
            $this->assertStringNotContainsString('<svg', $konten, "View {$nama} masih memakai raw <svg> manual");
            $this->assertStringNotContainsString('backdrop-blur', $konten, "View {$nama} dilarang memakai backdrop-blur");
            $this->assertStringNotContainsString("\u{2014}", $konten, "View {$nama} mengandung karakter em-dash");
            $this->assertStringNotContainsString("\u{2013}", $konten, "View {$nama} mengandung karakter en-dash");
            $this->assertStringNotContainsString('Nama Murid (Murid)', $konten, "View {$nama} masih mengandung typo label duplikat");
        }
    }
}
