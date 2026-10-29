<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\Meilisearch\LayananMeilisearch;
use Illuminate\Console\Command;

class MeilisearchReindexCommand extends Command
{
    protected $signature = 'meili:reindex {model? : Nama model spesifik (opsional)}';

    protected $description = 'Mengindeks ulang seluruh data dari basis data ke Meilisearch';

    public function handle(LayananMeilisearch $service): int
    {
        $this->info('=== SINKRONISASI MASSAL (REINDEX) MEILISEARCH ===');

        if (! $service->cekKoneksi()) {
            $this->warn('Server Meilisearch sedang offline atau tidak dapat dijangkau.');
            $this->line('Operasi dibatalkan. Sistem tetap menggunakan Database Fallback Search.');

            return 0;
        }

        $modelTerindeks = config('meilisearch.model_terindeks', []);
        $modelFilter = $this->argument('model');

        foreach ($modelTerindeks as $class => $namaIndeks) {
            if ($modelFilter && ! str_contains(strtolower($class), strtolower($modelFilter))) {
                continue;
            }

            if (! class_exists($class)) {
                $this->warn("Model {$class} tidak ditemukan, lewati.");

                continue;
            }

            $this->line("\nMemproses model: <comment>{$class}</comment> ke indeks [{$namaIndeks}]...");

            $service->buatIndeks($namaIndeks);
            $service->hapusSemuaDokumen($namaIndeks);

            $total = $class::count();
            if ($total === 0) {
                $this->line(' -> Tidak ada data untuk diindeks.');

                continue;
            }

            $bar = $this->output->createProgressBar($total);
            $bar->start();

            $class::chunk(200, function ($records) use ($service, $namaIndeks, $bar) {
                $payload = [];
                foreach ($records as $record) {
                    if (method_exists($record, 'keArrayPencarian')) {
                        $payload[] = $record->keArrayPencarian();
                    } else {
                        $payload[] = array_merge(['id' => $record->getKey()], $record->toArray());
                    }
                }

                $service->indeksDokumen($namaIndeks, $payload);
                $bar->advance(count($records));
            });

            $bar->finish();
            $this->info("\n -> Selesai mengindeks {$total} data ke [{$namaIndeks}].");
        }

        $this->info("\nProses sinkronisasi massal Meilisearch telah selesai dengan sukses!");

        return 0;
    }
}
