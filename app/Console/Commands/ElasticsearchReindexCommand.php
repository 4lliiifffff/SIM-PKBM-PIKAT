<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\Elasticsearch\LayananElasticsearch;
use Illuminate\Console\Command;

class ElasticsearchReindexCommand extends Command
{
    protected $signature = 'elastic:reindex {model? : Nama model spesifik (peserta_didik, program_pendidikan, postingan, dokumen_akreditasi, pesan_masuk)}';
    protected $description = 'Mengindeks ulang seluruh data dari basis data ke Elasticsearch';

    public function handle(LayananElasticsearch $service): int
    {
        $this->info('=== SINKRONISASI MASSAL (REINDEX) ELASTICSEARCH ===');

        $models = config('elasticsearch.model_terindeks', []);
        $filterModel = $this->argument('model');

        foreach ($models as $modelClass => $namaSingkat) {
            if ($filterModel && $filterModel !== $namaSingkat) {
                continue;
            }

            $this->line("Mengindeks data model: <comment>{$namaSingkat}</comment> ({$modelClass})...");

            $query = $modelClass::query();
            $total = $query->count();

            if ($total === 0) {
                $this->line("  - Tidak ada data untuk diindeks.");
                continue;
            }

            $bar = $this->output->createProgressBar($total);
            $bar->start();

            $query->chunk(100, function ($records) use ($service, $namaSingkat, $bar) {
                $batch = [];
                foreach ($records as $record) {
                    $batch[$record->getKey()] = method_exists($record, 'keArrayPencarian')
                        ? $record->keArrayPencarian()
                        : $record->toArray();
                }
                $service->bulkIndeks($namaSingkat, $batch);
                $bar->advance(count($records));
            });

            $bar->finish();
            $this->newLine();
            $this->info("  [OK] {$total} data {$namaSingkat} berhasil disinkronkan.");
        }

        $this->info('Proses reindex selesai.');
        return Command::SUCCESS;
    }
}
