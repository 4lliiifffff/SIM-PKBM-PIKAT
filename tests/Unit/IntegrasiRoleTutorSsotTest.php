<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Http\Controllers\Tutor\BahanAjarTutorController;
use App\Models\Murid;
use App\Services\Akademik\LayananRuangLingkupTutor;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class IntegrasiRoleTutorSsotTest extends TestCase
{
    public function test_accessor_kontak_wali_murid_membaca_kolom_aktual_dengan_prioritas_konsisten(): void
    {
        $muridUtama = new Murid([
            'nama_ayah' => 'Budi Santoso',
            'nama_ibu' => 'Siti Aminah',
            'nomor_wa_orangtua' => '0812-3456-7890',
            'telepon_ayah' => '081111111111',
            'nomor_wa' => '089999999999',
        ]);

        $this->assertSame('Budi Santoso', $muridUtama->nama_kontak_wali);
        $this->assertSame('0812-3456-7890', $muridUtama->nomor_wa_wali_efektif);
        $this->assertSame('6281234567890', $muridUtama->nomor_wa_wali_internasional);

        $muridFallbackIbu = new Murid([
            'nama_wali' => 'Dewi Lestari',
            'telepon_ibu' => '+62 857-2222-3333',
        ]);

        $this->assertSame('Dewi Lestari', $muridFallbackIbu->nama_kontak_wali);
        $this->assertSame('+62 857-2222-3333', $muridFallbackIbu->nomor_wa_wali_efektif);
        $this->assertSame('6285722223333', $muridFallbackIbu->nomor_wa_wali_internasional);

        $muridFallbackNomorWa = new Murid([
            'nomor_wa' => '81398765432',
        ]);

        $this->assertSame('Orang Tua / Wali', $muridFallbackNomorWa->nama_kontak_wali);
        $this->assertSame('81398765432', $muridFallbackNomorWa->nomor_wa_wali_efektif);
        $this->assertSame('6281398765432', $muridFallbackNomorWa->nomor_wa_wali_internasional);

        $muridTanpaKontak = new Murid([]);
        $this->assertSame('Orang Tua / Wali', $muridTanpaKontak->nama_kontak_wali);
        $this->assertNull($muridTanpaKontak->nomor_wa_wali_efektif);
        $this->assertNull($muridTanpaKontak->nomor_wa_wali_internasional);
    }

    public function test_layanan_ruang_lingkup_tutor_dan_helper_badge_tersedia(): void
    {
        $this->assertTrue(class_exists(LayananRuangLingkupTutor::class));
        $this->assertTrue(function_exists('hitung_badge_tutor'));
        $this->assertTrue(function_exists('hapus_cache_badge_tutor'));

        $this->assertSame(['rapor_revisi' => 0, 'total' => 0], hitung_badge_tutor(0));
        $this->assertSame(
            ['modul', 'buku', 'lks', 'digital', 'lainnya'],
            array_keys(BahanAjarTutorController::DAFTAR_JENIS),
            'Whitelist jenis bahan ajar wajib 100% sesuai ENUM kolom bahan_ajar.jenis di MySQL.'
        );
    }

    public function test_seluruh_rute_portal_tutor_terdaftar_lengkap(): void
    {
        $ruteWajib = [
            'tutor.dashboard',
            'tutor.murid.index',
            'tutor.murid.tagihan',
            'tutor.murid.detail',
            'tutor.murid.nilai.simpan',
            'tutor.murid.rapor.perbarui',
            'tutor.bahan_ajar.index',
            'tutor.bahan_ajar.simpan',
            'tutor.bahan_ajar.perbarui',
            'tutor.bahan_ajar.hapus',
            'tutor.bahan_ajar.unduh',
            'tutor.nilai',
            'tutor.nilai.input',
            'tutor.nilai.simpan',
            'tutor.slip_gaji.index',
            'tutor.slip_gaji.cetak',
            'tutor.profil.index',
            'tutor.profil.perbarui',
            'tutor.profil.ganti-password',
        ];

        foreach ($ruteWajib as $namaRute) {
            $this->assertTrue(Route::has($namaRute), "Rute {$namaRute} wajib terdaftar.");
        }
    }

    public function test_seluruh_view_portal_tutor_bebas_pelanggaran_standar_ui_dan_bug_legacy(): void
    {
        $files = array_merge(
            glob(resource_path('views/tutor/*.blade.php')) ?: [],
            glob(resource_path('views/tutor/*/*.blade.php')) ?: []
        );

        $this->assertCount(10, $files, 'Harus terdapat tepat 10 berkas view Portal Tutor.');

        foreach ($files as $file) {
            $nama = str_replace(base_path().DIRECTORY_SEPARATOR, '', $file);
            $konten = (string) file_get_contents($file);

            $this->assertDoesNotMatchRegularExpression('/<select\b/i', $konten, "{$nama}: Dilarang menggunakan <select> polos.");
            $this->assertDoesNotMatchRegularExpression('/<input[^>]+type=["\']file["\']/i', $konten, "{$nama}: Dilarang menggunakan <input type=file> polos.");
            $this->assertDoesNotMatchRegularExpression('/<svg\b/i', $konten, "{$nama}: Dilarang menggunakan <svg> mentah.");
            $this->assertStringNotContainsString('backdrop-blur', $konten, "{$nama}: Dilarang menggunakan backdrop-blur.");
            $this->assertStringNotContainsString('confirm(', $konten, "{$nama}: Dilarang menggunakan native confirm().");
            $this->assertStringNotContainsString('alert(', $konten, "{$nama}: Dilarang menggunakan native alert().");
            $this->assertStringNotContainsString("\u{2014}", $konten, "{$nama}: Dilarang menggunakan em-dash.");
            $this->assertStringNotContainsString("\u{2013}", $konten, "{$nama}: Dilarang menggunakan en-dash.");
            $this->assertStringNotContainsString('QR Code', $konten, "{$nama}: Sistem tidak menggunakan QR Code.");
            $this->assertStringNotContainsString('nilaiDipilih', $konten, "{$nama}: Gunakan prop resmi :value pada dropdown-searchable.");
            $this->assertStringNotContainsString(':diperlukan', $konten, "{$nama}: Gunakan prop resmi :required pada dropdown-searchable.");
            $this->assertStringNotContainsString("date('F Y'", $konten, "{$nama}: Gunakan accessor nama_periode Bahasa Indonesia.");
            $this->assertStringNotContainsString('Sah Tanpa Basah', $konten, "{$nama}: Perbaiki typo Sah Tanpa Basah.");
            $this->assertStringNotContainsString('->tutor->nik', $konten, "{$nama}: Kolom pengguna.nik tidak ada; gunakan nomor_nuptk.");
            $this->assertStringNotContainsString('tutup-modal-unggah-modul', $konten, "{$nama}: Event tutup modal non-eksisten tidak boleh dipakai.");
        }
    }

    public function test_sidebar_dan_sso_menggunakan_ssot_peran_tutor(): void
    {
        $sidebar = (string) file_get_contents(resource_path('views/layouts/partials/sidebar.blade.php'));
        $this->assertStringContainsString('@elseif(auth()->user()->isTutor())', $sidebar);
        $this->assertStringContainsString('hitung_badge_tutor()', $sidebar);
        $this->assertStringNotContainsString("@elseif(auth()->user()->peran === 'tutor')", $sidebar);

        $sso = (string) file_get_contents(app_path('Services/SsoService.php'));
        $this->assertStringContainsString('LayananRuangLingkupTutor', $sso);
        $this->assertStringContainsString('rombelDiampuIds', $sso);
    }
}
