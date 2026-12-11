<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\Akreditasi\KonfigurasiButirAkreditasi;
use Illuminate\Support\Collection;
use Tests\TestCase;

class KonfigurasiButirAkreditasiTest extends TestCase
{
    public function test_pemetaan_72_butir_lengkap_40_upload_dan_32_otomatis_saling_lepas(): void
    {
        $semua = KonfigurasiButirAkreditasi::semua();
        $upload = KonfigurasiButirAkreditasi::daftarButirUpload();
        $otomatis = KonfigurasiButirAkreditasi::daftarButirOtomatis();

        $this->assertCount(72, $semua);
        $this->assertCount(40, $upload);
        $this->assertCount(32, $otomatis);
        $this->assertSame([], array_values(array_intersect($upload, $otomatis)));

        $gabungan = array_merge($upload, $otomatis);
        sort($gabungan);
        $this->assertSame(range(1, 72), $gabungan);
    }

    public function test_ringkasan_per_standar_sesuai_rencana_8_snp(): void
    {
        $ringkasan = KonfigurasiButirAkreditasi::ringkasanPerStandar();

        $ekspektasi = [
            1 => ['total' => 2, 'upload' => 2, 'otomatis' => 0],
            2 => ['total' => 8, 'upload' => 4, 'otomatis' => 4],
            3 => ['total' => 7, 'upload' => 3, 'otomatis' => 4],
            4 => ['total' => 6, 'upload' => 4, 'otomatis' => 2],
            5 => ['total' => 6, 'upload' => 5, 'otomatis' => 1],
            6 => ['total' => 28, 'upload' => 13, 'otomatis' => 15],
            7 => ['total' => 5, 'upload' => 2, 'otomatis' => 3],
            8 => ['total' => 10, 'upload' => 7, 'otomatis' => 3],
        ];

        $this->assertSame($ekspektasi, $ringkasan);
    }

    public function test_setiap_butir_memiliki_metadata_lengkap_dan_bebas_em_dash(): void
    {
        foreach (KonfigurasiButirAkreditasi::semua() as $nomor => $cfg) {
            $this->assertSame($nomor, $cfg['butir']);
            $this->assertGreaterThanOrEqual(1, $cfg['standar']);
            $this->assertLessThanOrEqual(8, $cfg['standar']);

            if ($cfg['perlu_upload']) {
                $this->assertTrue(KonfigurasiButirAkreditasi::bolehUpload($nomor));
                $this->assertNotEmpty($cfg['contoh_bukti'], "Contoh bukti kosong pada Butir {$nomor}");
                $this->assertNotEmpty($cfg['accept'], "Accept kosong pada Butir {$nomor}");
                $this->assertNotEmpty($cfg['hint'], "Hint kosong pada Butir {$nomor}");
                $this->assertNotEmpty($cfg['mimes_laravel'], "Mimes Laravel kosong pada Butir {$nomor}");
                $this->assertGreaterThan(0, $cfg['max_size_mb']);
                $this->assertStringNotContainsString('—', $cfg['contoh_bukti']);
                $this->assertStringNotContainsString('–', $cfg['contoh_bukti']);
            } else {
                $this->assertFalse(KonfigurasiButirAkreditasi::bolehUpload($nomor));
                $this->assertNotEmpty($cfg['sumber_otomatis'], "Sumber otomatis kosong pada Butir {$nomor}");
                $this->assertNull($cfg['mimes_laravel']);
                $this->assertStringNotContainsString('—', $cfg['sumber_otomatis']);
                $this->assertStringNotContainsString('–', $cfg['sumber_otomatis']);
            }
        }
    }

    public function test_komponen_drag_drop_upload_mendukung_konfigurasi_dinamis_dan_reset(): void
    {
        $html = view('komponen.ui.drag-drop-upload', [
            'id' => 'akreditasi_bukti_fisik_upload',
            'name' => 'file_dokumen',
            'label' => 'Pilih File Berkas Bukti Fisik',
            'accept' => '.pdf,.jpg,.jpeg,.png,.webp,.doc,.docx,.xls,.xlsx',
            'hint' => 'Format: PDF, DOC, DOCX, XLS, XLSX, JPG, PNG, WebP (Maks. 10MB)',
            'maxSize' => 10,
            'crop' => false,
        ])->render();

        $this->assertStringContainsString('id="akreditasi_bukti_fisik_upload"', $html);
        $this->assertStringContainsString('@reset-dropzone.window', $html);
        $this->assertStringContainsString('@update-dropzone-config.window', $html);
        $this->assertStringContainsString(':accept="acceptRule"', $html);
        $this->assertStringContainsString('x-text="dynamicHint"', $html);
        $this->assertStringContainsString('maxSizeMb: 10', $html);
        $this->assertStringNotContainsString('—', $html);
        $this->assertStringNotContainsString('–', $html);
    }

    public function test_render_view_cetak_audit_menampilkan_klasifikasi_upload_dan_otomatis(): void
    {
        $konfigurasi = KonfigurasiButirAkreditasi::semua();
        $progressStandar = [
            1 => ['label' => 'Standar Kompetensi Lulusan', 'terpenuhi' => 1, 'total' => 2, 'persen' => 50, 'butir_list' => [1, 2]],
            2 => ['label' => 'Standar Isi', 'terpenuhi' => 4, 'total' => 8, 'persen' => 50, 'butir_list' => range(3, 10)],
        ];

        $butirBelumLengkap = [
            [
                'butir' => 1,
                'standar' => 1,
                'nama_standar' => 'Standar Kompetensi Lulusan',
                'judul' => 'Rumusan SKL Program Utama',
                'syarat' => 'Belum ada rumusan SKL.',
                'sub_modul' => ['modul' => 'Kurikulum (SKL)', 'url' => '#'],
                'perlu_upload' => true,
                'contoh_bukti' => $konfigurasi[1]['contoh_bukti'],
            ],
            [
                'butir' => 3,
                'standar' => 2,
                'nama_standar' => 'Standar Isi',
                'judul' => 'Jenis Program Layanan',
                'syarat' => 'Jumlah program kurang dari 3.',
                'sub_modul' => ['modul' => 'Kurikulum', 'url' => '#'],
                'perlu_upload' => false,
                'contoh_bukti' => null,
            ],
        ];

        $html = view('admin.akreditasi.cetak_audit', [
            'progressStandar' => $progressStandar,
            'totalButir' => 72,
            'totalTerpenuhi' => 30,
            'totalBelumLengkap' => 42,
            'totalButirUpload' => 40,
            'totalButirOtomatis' => 32,
            'totalButirUploadTerunggah' => 12,
            'totalButirOtomatisTerpenuhi' => 18,
            'butirBelumLengkap' => $butirBelumLengkap,
            'dokumenPerButir' => new Collection(),
        ])->render();

        $this->assertStringContainsString('Jenis Bukti', $html);
        $this->assertStringContainsString('Upload File', $html);
        $this->assertStringContainsString('Data Sistem', $html);
        $this->assertStringContainsString('40 Upload Bukti (12 Terunggah)', $html);
        $this->assertStringContainsString('32 Otomatis (18 Terpenuhi)', $html);
        $this->assertStringNotContainsString('—', $html);
        $this->assertStringNotContainsString('–', $html);
    }
}
