<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\Meilisearch\LayananMeilisearch;
use Illuminate\Console\Command;

class MeilisearchStatusCommand extends Command
{
    protected $signature = 'meili:status';
    protected $description = 'Memeriksa status kesehatan koneksi dan statistik indeks di Meilisearch';

    public function handle(LayananMeilisearch $service): int
    {
        $this->info('=== STATUS SERVER MEILISEARCH SIMPIKAT ===');

        $aktif = config('meilisearch.aktif');
        $host  = config('meilisearch.host');

        $this->table(
            ['Parameter', 'Nilai'],
            [
                ['Status Konfigurasi', $aktif ? 'Aktif (Enabled)' : 'Nonaktif (Disabled)'],
                ['Host Endpoint', $host],
                ['Prefix Indeks', config('meilisearch.index_prefix')],
                ['Fallback Database', config('meilisearch.fallback_database') ? 'Aktif' : 'Nonaktif'],
            ]
        );

        if (!$service->cekKoneksi()) {
            $this->warn("\n[PERINGATAN] Tidak dapat terhubung ke server Meilisearch di {$host}");
            $this->line(" Sistem saat ini beroperasi menggunakan mode: Database Fallback Search.\n");
            return 0;
        }

        $info = $service->infoServer();
        $this->info("\n[SUKSES] Terhubung ke Meilisearch Server!");
        if ($info) {
            $this->line(" Versi Meilisearch: " . ($info['pkgVersion'] ?? 'N/A'));
        }

        $modelTerindeks = config('meilisearch.model_terindeks', []);
        $rows = [];

        foreach ($modelTerindeks as $class => $namaIndeks) {
            $count = $service->totalDokumen($namaIndeks);
            $rows[] = [
                $class,
                $service->getNamaIndeksLengkap($namaIndeks),
                $count !== null ? number_format($count) : 'Belum Ada',
            ];
        }

        $this->table(['Model Class', 'Indeks Meilisearch', 'Total Dokumen'], $rows);

        return 0;
    }
}
