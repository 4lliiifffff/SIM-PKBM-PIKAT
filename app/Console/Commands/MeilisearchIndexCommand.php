<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\Meilisearch\LayananMeilisearch;
use Illuminate\Console\Command;

class MeilisearchIndexCommand extends Command
{
    protected $signature = 'meili:buat-indeks';

    protected $description = 'Membuat indeks dan konfigurasi Meilisearch untuk seluruh model SIMPIKAT';

    public function handle(LayananMeilisearch $service): int
    {
        $this->info('=== PEMBUATAN INDEKS MEILISEARCH SIMPIKAT ===');

        if (! $service->cekKoneksi()) {
            $this->warn('Server Meilisearch sedang offline atau tidak dapat dijangkau.');
            $this->line('Pencarian tetap beroperasi secara otomatis menggunakan Database Fallback.');

            return 0;
        }

        $modelTerindeks = config('meilisearch.model_terindeks', []);

        foreach ($modelTerindeks as $class => $namaIndeks) {
            $this->line("Membuat indeks: <comment>{$namaIndeks}</comment> untuk model [{$class}]...");
            $sukses = $service->buatIndeks($namaIndeks);

            if ($sukses) {
                $this->info(" -> Indeks [{$namaIndeks}] berhasil disiapkan.");
            } else {
                $this->error(" -> Gagal menyiapkan indeks [{$namaIndeks}].");
            }
        }

        $this->info("\nSeluruh indeks Meilisearch berhasil diproses.");

        return 0;
    }
}
