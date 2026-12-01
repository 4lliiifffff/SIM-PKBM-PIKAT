<?php

declare(strict_types=1);

namespace Tests\Feature;

use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Tests\TestCase;

class StandarisasiDropzoneUploadTest extends TestCase
{
    public function test_komponen_drag_drop_upload_menyembunyikan_input_native_dan_memuat_validasi(): void
    {
        $html = view('komponen.ui.drag-drop-upload', [
            'id' => 'pasfoto_test',
            'name' => 'pasfoto',
            'label' => 'Pasfoto Resmi Murid',
            'accept' => 'image/jpeg,image/png,image/webp',
            'maxSize' => 2,
            'aspectRatio' => '3:4',
            'hint' => 'Rasio 3:4 (Pasfoto). Format: JPG, PNG, WebP (Maks. 2MB)',
        ])->render();

        $this->assertStringContainsString('id="pasfoto_test"', $html);
        $this->assertStringContainsString('name="pasfoto"', $html);
        $this->assertStringContainsString('accept="image/jpeg,image/png,image/webp"', $html);
        $this->assertStringContainsString('class="sr-only"', $html);
        $this->assertStringContainsString('maxSizeMb: 2', $html);
        $this->assertStringContainsString('Tarik &amp; Lepas Berkas', $html);
        $this->assertStringContainsString('dropzone-change', $html);
        $this->assertStringNotContainsString('opacity-0 cursor-pointer z-10', $html);
    }

    public function test_panel_vision_ai_menggunakan_dropzone_terstandarisasi(): void
    {
        $html = view('admin.buku_induk._panel_vision_ai', [
            'mode' => 'buat',
        ])->render();

        $this->assertStringContainsString('vision_ai_dokumen_buat', $html);
        $this->assertStringContainsString('accept="image/jpeg,image/png,image/webp,application/pdf"', $html);
        $this->assertStringContainsString('maxSizeMb: 5', $html);
        $this->assertStringContainsString('dropzone-change="fileDokumen = $event.detail.file"', $html);
        $this->assertStringContainsString('Pindai & Isi Otomatis', $html);
        $this->assertStringNotContainsString('file:mr-3', $html);
    }

    public function test_tidak_ada_input_file_manual_di_seluruh_view_selain_komponen_standar(): void
    {
        $root = resource_path('views');
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
        $pelanggaran = [];

        foreach ($iterator as $file) {
            if (! $file->isFile() || ! str_ends_with($file->getFilename(), '.blade.php')) {
                continue;
            }

            $relativePath = str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1));
            if (in_array($relativePath, [
                'komponen/ui/drag-drop-upload.blade.php',
                'admin/bosp/partials/modal_scanner.blade.php',
            ], true)) {
                continue;
            }

            $isi = (string) file_get_contents($file->getPathname());
            if (preg_match('/type=["\']file["\']/i', $isi)) {
                $pelanggaran[] = $relativePath;
            }
        }

        $this->assertSame([], $pelanggaran, 'Ditemukan input file manual yang belum distandarisasi: '.implode(', ', $pelanggaran));
    }

    public function test_dropzone_dokumen_modul_ajar_menerima_pdf_doc_docx_bukan_gambar(): void
    {
        $html = view('komponen.ui.drag-drop-upload', [
            'id' => 'berkas_modul_ajar_tutor',
            'name' => 'berkas',
            'accept' => '.pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'hint' => 'Format: PDF, DOC, DOCX (Maks. 20MB)',
            'maxSize' => 20,
            'required' => true,
            'crop' => false,
            'compress' => false,
        ])->render();

        $this->assertStringContainsString('name="berkas"', $html);
        $this->assertStringContainsString('accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"', $html);
        $this->assertStringContainsString('Format: PDF, DOC, DOCX (Maks. 20MB)', $html);
        $this->assertStringContainsString('maxSizeMb: 20', $html);
        $this->assertStringContainsString('required', $html);
        $this->assertStringNotContainsString('Format: JPG, PNG, WebP', $html);
        $this->assertStringNotContainsString('accept="image/*"', $html);
    }
}
