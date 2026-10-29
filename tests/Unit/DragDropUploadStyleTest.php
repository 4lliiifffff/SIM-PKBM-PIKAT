<?php

namespace Tests\Unit;

use Tests\TestCase;

class DragDropUploadStyleTest extends TestCase
{
    public function test_drag_drop_upload_renders_properly(): void
    {
        $view = $this->blade('<x-komponen.ui.drag-drop-upload name="berkas_dokumen" label="Unggah Dokumen Legalitas" accept="application/pdf" :required="true" />');

        $this->assertStringContainsString('Unggah Dokumen Legalitas', $view);
        $this->assertStringContainsString('name="berkas_dokumen"', $view);
        $this->assertStringContainsString('Tarik & Lepas Berkas', $view);
        $this->assertStringContainsString('opacity-0', $view);
        $this->assertStringNotContainsString('—', $view);
        $this->assertStringNotContainsString('–', $view);
    }

    public function test_drag_drop_upload_alias_renders_properly(): void
    {
        $view = $this->blade('<x-drag-drop-upload name="foto_profil" label="Foto Diri" accept="image/*" />');

        $this->assertStringContainsString('Foto Diri', $view);
        $this->assertStringContainsString('name="foto_profil"', $view);
        $this->assertStringContainsString('Tarik & Lepas Berkas', $view);
    }

    public function test_include_drag_drop_upload_renders_properly(): void
    {
        $view = $this->blade('@include("komponen.ui.drag-drop-upload", ["name" => "berkas_ijazah", "label" => "Salinan Ijazah"])');

        $this->assertStringContainsString('Salinan Ijazah', $view);
        $this->assertStringContainsString('name="berkas_ijazah"', $view);
    }
}

