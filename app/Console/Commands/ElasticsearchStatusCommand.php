<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\Elasticsearch\LayananElasticsearch;
use Illuminate\Console\Command;

class ElasticsearchStatusCommand extends Command
{
    protected $signature = 'elastic:status';
    protected $description = 'Memeriksa status kesehatan koneksi dan jumlah dokumen di Elasticsearch';

    public function handle(LayananElasticsearch $service): int
    {
        $this->info('=== STATUS CLUSTER ELASTICSEARCH SIMPIKAT ===');

        $isAktif = config('elasticsearch.aktif', false);
        $host    = config('elasticsearch.host');

        $this->table(['Parameter', 'Nilai'], [
            ['Status Konfigurasi', $isAktif ? '<info>Aktif (Enabled)</info>' : '<comment>Nonaktif (Disabled)</comment>'],
            ['Host Endpoint', $host],
            ['Prefix Indeks', config('elasticsearch.index_prefix')],
            ['Fallback Database', config('elasticsearch.fallback_database') ? 'Aktif' : 'Nonaktif'],
        ]);

        $terhubung = $service->cekKoneksi();
        if ($terhubung) {
            $this->info('[OK] Terhubung ke Elasticsearch Node.');
            $info = $service->infoCluster();
            if ($info) {
                $this->line("  Cluster Name : " . ($info['cluster_name'] ?? '-'));
                $this->line("  Version      : " . ($info['version']['number'] ?? '-'));
                $this->line("  Lucene Ver   : " . ($info['version']['lucene_version'] ?? '-'));
            }

            $this->newLine();
            $this->info('Jumlah Dokumen Terindeks:');
            $rows = [];
            foreach (config('elasticsearch.model_terindeks', []) as $modelClass => $namaSingkat) {
                $count = $service->hitungDokumen($namaSingkat);
                $rows[] = [$namaSingkat, $modelClass, $count];
            }
            $this->table(['Indeks', 'Model Target', 'Jumlah Dokumen'], $rows);
        } else {
            $this->warn('[PERINGATAN] Tidak dapat terhubung ke node Elasticsearch di ' . $host);
            $this->line('  Sistem saat ini beroperasi menggunakan mode: <comment>Database Fallback Search</comment>.');
        }

        return Command::SUCCESS;
    }
}
