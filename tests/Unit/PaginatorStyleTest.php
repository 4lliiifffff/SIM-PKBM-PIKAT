<?php

namespace Tests\Unit;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Tests\TestCase;

class PaginatorStyleTest extends TestCase
{
    public function test_custom_paginator_renders_successfully(): void
    {
        $items = collect(range(1, 50));
        $page = 2;
        $perPage = 10;
        $paginator = new LengthAwarePaginator(
            $items->forPage($page, $perPage),
            $items->count(),
            $perPage,
            $page,
            ['path' => '/admin/pengguna']
        );

        $html = $paginator->links()->toHtml();

        $this->assertStringContainsString('Menampilkan', $html);
        $this->assertStringContainsString('Sebelumnya', $html);
        $this->assertStringContainsString('Berikutnya', $html);
        $this->assertStringContainsString('2 / 5', $html);
        $this->assertStringNotContainsString('—', $html);
        $this->assertStringNotContainsString('–', $html);
    }

    public function test_simple_paginator_renders_successfully(): void
    {
        $items = collect(range(1, 50));
        $page = 2;
        $perPage = 10;
        $paginator = new Paginator(
            $items->forPage($page, $perPage),
            $perPage,
            $page,
            ['path' => '/admin/pengguna']
        );

        $html = $paginator->links()->toHtml();

        $this->assertStringContainsString('Sebelumnya', $html);
        $this->assertStringContainsString('Berikutnya', $html);
        $this->assertStringContainsString('Halaman', $html);
        $this->assertStringNotContainsString('—', $html);
        $this->assertStringNotContainsString('–', $html);
    }

    public function test_paginasi_blade_component_renders_successfully(): void
    {
        $items = collect(range(1, 50));
        $page = 2;
        $perPage = 10;
        $paginator = new LengthAwarePaginator(
            $items->forPage($page, $perPage),
            $items->count(),
            $perPage,
            $page,
            ['path' => '/admin/pengguna']
        );

        $view = $this->blade('<x-komponen.ui.paginasi :paginator="$paginator" />', ['paginator' => $paginator]);

        $this->assertStringContainsString('border-t', $view);
        $this->assertStringContainsString('Menampilkan', $view);
        $this->assertStringContainsString('Sebelumnya', $view);
    }
}
