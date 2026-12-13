<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\BukuInduk\PetaKolomBukuIndukExcel;
use App\Services\Spreadsheet\LayananExcelRingan;
use Illuminate\Support\Facades\Route;
use InvalidArgumentException;
use Tests\TestCase;

class ImporBukuIndukExcelTest extends TestCase
{
    public function test_tulis_dan_baca_ulang_xlsx_multi_sheet_dengan_anti_formula_injection(): void
    {
        $excel = new LayananExcelRingan;
        $tmpFile = sys_get_temp_dir().DIRECTORY_SEPARATOR.'uji_simpikat_'.uniqid().'.xlsx';

        try {
            $excel->tulisXlsx([
                [
                    'nama' => 'Data_Buku_Induk',
                    'header' => ['Nama Lengkap *', 'NIK (16 Digit)', 'NISN (10 Digit)', 'Catatan'],
                    'baris' => [
                        ['Budi Santoso', '3273121208080001', '0081234567', '=CMD|"/C calc"!A0'],
                        ['Siti Aminah', '3273122005130002', '0129876543', '+2+3'],
                    ],
                    'kolom_teks' => [1, 2],
                ],
                [
                    'nama' => 'Panduan_Pengisian',
                    'header' => ['Topik', 'Keterangan'],
                    'baris' => [['Aturan', 'Pendidikan Kesetaraan Paket A, B, C']],
                ],
            ], $tmpFile);

            $this->assertFileExists($tmpFile);

            $hasil = $excel->bacaFile($tmpFile, 'xlsx');
            $this->assertSame('xlsx', $hasil['format']);
            $this->assertSame('Data_Buku_Induk', $hasil['nama_sheet']);
            $this->assertCount(3, $hasil['baris']);
            $this->assertSame('3273121208080001', $hasil['baris'][1][1]);
            $this->assertSame('0081234567', $hasil['baris'][1][2]);
            $this->assertStringStartsWith("'", $hasil['baris'][1][3], 'Nilai berawalan = wajib disanitasi terhadap Formula Injection.');
            $this->assertStringStartsWith("'", $hasil['baris'][2][3], 'Nilai berawalan + wajib disanitasi terhadap Formula Injection.');
        } finally {
            if (is_file($tmpFile)) {
                @unlink($tmpFile);
            }
        }
    }

    public function test_baca_csv_dengan_bom_dan_delimiter_titik_koma_serta_tolak_xls_lama(): void
    {
        $excel = new LayananExcelRingan;
        $tmpCsv = sys_get_temp_dir().DIRECTORY_SEPARATOR.'uji_simpikat_'.uniqid().'.csv';

        try {
            $konten = "\xEF\xBB\xBFNama;JK;NISN;Tempat Lahir;Tanggal Lahir;Rombel Saat Ini\n"
                ."Rizky Pratama;L;0091122334;Bandung;15/08/2009;Paket C - Kelas 10\n";
            file_put_contents($tmpCsv, $konten);

            $hasil = $excel->bacaFile($tmpCsv, 'csv');
            $this->assertSame('csv', $hasil['format']);
            $this->assertCount(2, $hasil['baris']);
            $this->assertSame('Rizky Pratama', $hasil['baris'][1][0]);
            $this->assertSame('0091122334', $hasil['baris'][1][2]);

            $this->expectException(InvalidArgumentException::class);
            $excel->bacaFile($tmpCsv, 'xls');
        } finally {
            if (is_file($tmpCsv)) {
                @unlink($tmpCsv);
            }
        }
    }

    public function test_auto_mapping_header_dapodik_dan_normalisasi_domain_kesetaraan(): void
    {
        $peta = PetaKolomBukuIndukExcel::petakanHeader([
            'No', 'Nama', 'NIPD', 'JK', 'NISN', 'Tempat Lahir', 'Tanggal Lahir', 'NIK', 'HP', 'Rombel Saat Ini', 'Nama Ayah', 'Nama Ibu',
        ]);

        $this->assertSame('nama_lengkap', $peta['terpetakan'][1]);
        $this->assertSame('nomor_induk', $peta['terpetakan'][2]);
        $this->assertSame('jenis_kelamin', $peta['terpetakan'][3]);
        $this->assertSame('nisn', $peta['terpetakan'][4]);
        $this->assertSame('_rombel_dapodik', $peta['terpetakan'][9]);
        $this->assertSame('nama_ayah', $peta['terpetakan'][10]);
        $this->assertSame('nama_ibu', $peta['terpetakan'][11]);

        // Normalisasi program kesetaraan murni (tolak kursus/vokasi)
        $this->assertSame('Paket A', PetaKolomBukuIndukExcel::normalisasiProgramKesetaraan('Paket A (Setara SD)'));
        $this->assertSame('Paket B', PetaKolomBukuIndukExcel::normalisasiProgramKesetaraan('Paket B'));
        $this->assertSame('Paket C', PetaKolomBukuIndukExcel::normalisasiProgramKesetaraan('Paket C (Setara SMA)'));
        $this->assertNull(PetaKolomBukuIndukExcel::normalisasiProgramKesetaraan('Kursus Menjahit Vokasi'));

        // Ekstraksi Rombel Saat Ini Dapodik & rentang tingkat
        $ekstrak = PetaKolomBukuIndukExcel::ekstrakDariRombelDapodik('Paket C - Kelas XI');
        $this->assertSame('Paket C', $ekstrak['program']);
        $this->assertSame('11', $ekstrak['tingkat']);
        $this->assertTrue(PetaKolomBukuIndukExcel::cekRentangTingkatProgram('Paket A', '6'));
        $this->assertFalse(PetaKolomBukuIndukExcel::cekRentangTingkatProgram('Paket A', '10'));
        $this->assertTrue(PetaKolomBukuIndukExcel::cekRentangTingkatProgram('Paket C', '12'));

        // Deteksi notasi ilmiah & parser tanggal multi-format
        $this->assertTrue(PetaKolomBukuIndukExcel::deteksiNotasiIlmiah('3.27312E+15'));
        $this->assertFalse(PetaKolomBukuIndukExcel::deteksiNotasiIlmiah('3273121208080001'));
        $this->assertSame('2008-08-12', PetaKolomBukuIndukExcel::parseTanggal('2008-08-12'));
        $this->assertSame('2008-08-12', PetaKolomBukuIndukExcel::parseTanggal('12/08/2008'));
        $this->assertSame('2008-08-12', PetaKolomBukuIndukExcel::parseTanggal('12 Agustus 2008'));
        $this->assertSame('2008-08-12', (new LayananExcelRingan)->konversiSerialTanggalExcel(39672));
    }

    public function test_seluruh_rute_impor_dan_ekspor_terdaftar_dan_terlindungi_role_admin(): void
    {
        $ruteWajib = [
            'admin.buku_induk.ekspor',
            'admin.buku_induk.impor.index',
            'admin.buku_induk.impor.template',
            'admin.buku_induk.impor.pratinjau',
            'admin.buku_induk.impor.eksekusi',
            'admin.buku_induk.impor.unduh_kredensial',
            'admin.buku_induk.impor.unduh_error',
        ];

        foreach ($ruteWajib as $nama) {
            $this->assertTrue(Route::has($nama), "Rute {$nama} wajib terdaftar.");
            $route = Route::getRoutes()->getByName($nama);
            $this->assertContains('role:admin', $route->gatherMiddleware(), "Rute {$nama} wajib dilindungi role:admin.");
        }
    }

    public function test_view_impor_dan_index_buku_induk_patuh_standar_ui_simpikat(): void
    {
        $files = [
            resource_path('views/admin/buku_induk/impor.blade.php'),
            resource_path('views/admin/buku_induk/index.blade.php'),
        ];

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
        }

        $imporKonten = (string) file_get_contents(resource_path('views/admin/buku_induk/impor.blade.php'));
        $this->assertStringContainsString('<x-komponen.ui.drag-drop-upload', $imporKonten);
        $this->assertStringContainsString('<x-komponen.ui.dropdown-searchable', $imporKonten);
        $this->assertStringContainsString('hidden md:block', $imporKonten);
        $this->assertStringContainsString('block md:hidden', $imporKonten);
    }
}
