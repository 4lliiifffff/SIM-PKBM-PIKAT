<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\AkunKeuangan;
use App\Models\BospBundelTahunan;
use App\Models\PenggajianTutor;
use App\Models\RaporAkademik;
use App\Services\Akreditasi\KonfigurasiButirAkreditasi;
use App\Services\Keuangan\LayananRingkasanKeuangan;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class IntegrasiRoleKepalaSekolahSsotTest extends TestCase
{
    public function test_klasifikasi_akun_kas_bank_likuid_memisahkan_piutang_dan_aset_tetap(): void
    {
        $kasTunai = new AkunKeuangan(['kode_akun' => '1101', 'nama_akun' => 'Kas Tunai Operasional', 'kategori' => 'aset']);
        $bankBni = new AkunKeuangan(['kode_akun' => '1102', 'nama_akun' => 'Bank BNI Sekolah', 'kategori' => 'aset']);
        $bankBosp = new AkunKeuangan(['kode_akun' => '1103', 'nama_akun' => 'Bank BOSP', 'kategori' => 'aset']);
        $bankYayasan = new AkunKeuangan(['kode_akun' => '1104', 'nama_akun' => 'Bank Mandiri Yayasan', 'kategori' => 'aset']);
        $piutang = new AkunKeuangan(['kode_akun' => '1105', 'nama_akun' => 'Piutang SPP Murid', 'kategori' => 'aset']);
        $inventaris = new AkunKeuangan(['kode_akun' => '1201', 'nama_akun' => 'Inventaris Peralatan', 'kategori' => 'aset']);
        $beban = new AkunKeuangan(['kode_akun' => '5101', 'nama_akun' => 'Beban Honorarium', 'kategori' => 'beban']);

        $this->assertTrue(LayananRingkasanKeuangan::adalahAkunKasAtauBank($kasTunai));
        $this->assertTrue(LayananRingkasanKeuangan::adalahAkunKasAtauBank($bankBni));
        $this->assertTrue(LayananRingkasanKeuangan::adalahAkunKasAtauBank($bankBosp));
        $this->assertTrue(LayananRingkasanKeuangan::adalahAkunKasAtauBank($bankYayasan));
        $this->assertFalse(LayananRingkasanKeuangan::adalahAkunKasAtauBank($piutang));
        $this->assertFalse(LayananRingkasanKeuangan::adalahAkunKasAtauBank($inventaris));
        $this->assertFalse(LayananRingkasanKeuangan::adalahAkunKasAtauBank($beban));
    }

    public function test_konfigurasi_72_butir_akreditasi_dan_rentang_8_standar_konsisten(): void
    {
        $semua = KonfigurasiButirAkreditasi::semua();
        $upload = KonfigurasiButirAkreditasi::daftarButirUpload();
        $otomatis = KonfigurasiButirAkreditasi::daftarButirOtomatis();

        $this->assertCount(72, $semua);
        $this->assertCount(40, $upload);
        $this->assertCount(32, $otomatis);
        $this->assertSame([], array_intersect($upload, $otomatis));

        $standar6 = array_keys(array_filter($semua, fn (array $cfg): bool => $cfg['standar'] === 6));
        $standar7 = array_keys(array_filter($semua, fn (array $cfg): bool => $cfg['standar'] === 7));
        $standar8 = array_keys(array_filter($semua, fn (array $cfg): bool => $cfg['standar'] === 8));

        $this->assertSame(range(30, 57), $standar6);
        $this->assertSame(range(58, 62), $standar7);
        $this->assertSame(range(63, 72), $standar8);
    }

    public function test_seluruh_rute_eksekutif_kepala_sekolah_dan_ajukan_ulang_penggajian_terdaftar(): void
    {
        $ruteWajib = [
            'kepala_sekolah.dashboard',
            'kepala_sekolah.pencarian.global',
            'kepala_sekolah.persetujuan.index',
            'kepala_sekolah.persetujuan.rapor.pratinjau',
            'kepala_sekolah.persetujuan.rapor.sahkan',
            'kepala_sekolah.persetujuan.rapor.revisi',
            'kepala_sekolah.persetujuan.penggajian.pratinjau',
            'kepala_sekolah.persetujuan.penggajian.setujui',
            'kepala_sekolah.persetujuan.penggajian.revisi',
            'kepala_sekolah.persetujuan.bosp.sahkan',
            'kepala_sekolah.persetujuan.bosp.revisi',
            'kepala_sekolah.kesiswaan.index',
            'kepala_sekolah.kesiswaan.detail',
            'kepala_sekolah.kesiswaan.cetak',
            'kepala_sekolah.akademik',
            'kepala_sekolah.keuangan',
            'kepala_sekolah.keuangan.cetak_laporan',
            'kepala_sekolah.akreditasi',
            'kepala_sekolah.akreditasi.cetak_audit',
            'kepala_sekolah.log_audit',
            'kepala_sekolah.profil.index',
            'kepala_sekolah.profil.perbarui',
            'kepala_sekolah.profil.ganti-password',
            'admin.penggajian.ajukan_ulang',
        ];

        foreach ($ruteWajib as $namaRute) {
            $this->assertTrue(Route::has($namaRute), "Rute {$namaRute} wajib terdaftar.");
        }
    }

    public function test_accessor_status_pengesahan_seragam_lintas_model(): void
    {
        // RaporAkademik
        $raporMenunggu = new RaporAkademik(['is_terbit' => true, 'status_pengesahan_kepsek' => null]);
        $this->assertSame('menunggu', $raporMenunggu->status_pengesahan_normal);
        $this->assertSame('Menunggu Pengesahan Kepsek', $raporMenunggu->label_pengesahan_kepsek);
        $this->assertFalse($raporMenunggu->boleh_cetak_resmi);

        $raporDisahkan = new RaporAkademik(['is_terbit' => true, 'status_pengesahan_kepsek' => 'disahkan']);
        $this->assertSame('disahkan', $raporDisahkan->status_pengesahan_normal);
        $this->assertTrue($raporDisahkan->boleh_cetak_resmi);

        $raporRevisi = new RaporAkademik(['is_terbit' => true, 'status_pengesahan_kepsek' => 'revisi']);
        $this->assertSame('revisi', $raporRevisi->status_pengesahan_normal);
        $this->assertFalse($raporRevisi->boleh_cetak_resmi);

        // PenggajianTutor
        $gajiRevisi = new PenggajianTutor([
            'status' => 'draf',
            'catatan_admin' => PenggajianTutor::PREFIX_REVISI_KEPSEK.' Periksa jumlah jam mengajar',
        ]);
        $this->assertTrue($gajiRevisi->is_perlu_revisi_kepsek);
        $this->assertSame('Periksa jumlah jam mengajar', $gajiRevisi->catatan_revisi_kepsek);
        $this->assertSame('Perlu Revisi Kepsek', $gajiRevisi->label_status_lengkap);

        $gajiMenunggu = new PenggajianTutor(['status' => 'draf', 'catatan_admin' => null]);
        $this->assertFalse($gajiMenunggu->is_perlu_revisi_kepsek);
        $this->assertSame('Menunggu Persetujuan Kepsek', $gajiMenunggu->label_status_lengkap);

        // BospBundelTahunan
        $bospRevisi = new BospBundelTahunan(['status_pengesahan_kepsek' => 'revisi']);
        $this->assertSame('revisi', $bospRevisi->status_pengesahan_normal);
        $this->assertSame('Perlu Revisi Kepsek', $bospRevisi->label_pengesahan_kepsek);
    }

    public function test_seluruh_view_kepala_sekolah_bebas_route_admin_emdash_dan_backdrop_blur(): void
    {
        $dir = resource_path('views/kepala-sekolah');
        $files = glob($dir.DIRECTORY_SEPARATOR.'*.blade.php') ?: [];
        $this->assertCount(9, $files, 'Harus terdapat tepat 9 berkas Blade pada portal Kepala Sekolah.');

        foreach ($files as $file) {
            $konten = (string) file_get_contents($file);
            $nama = basename($file);

            $this->assertStringNotContainsString("route('admin.", $konten, "View {$nama} masih merujuk route('admin.*')");
            $this->assertStringNotContainsString('route("admin.', $konten, "View {$nama} masih merujuk route(\"admin.*\")");
            $this->assertStringNotContainsString('backdrop-blur', $konten, "View {$nama} dilarang memakai backdrop-blur");
            $this->assertStringNotContainsString("\u{2014}", $konten, "View {$nama} mengandung karakter em-dash");
            $this->assertStringNotContainsString("\u{2013}", $konten, "View {$nama} mengandung karakter en-dash");
        }
    }
}
