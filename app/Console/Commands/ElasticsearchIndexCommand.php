<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\Elasticsearch\LayananElasticsearch;
use Illuminate\Console\Command;

class ElasticsearchIndexCommand extends Command
{
    protected $signature = 'elastic:buat-indeks {--hapus : Hapus indeks terlebih dahulu jika sudah ada}';
    protected $description = 'Membuat indeks dan pemetaan mapping Elasticsearch untuk seluruh model SIMPIKAT';

    public function handle(LayananElasticsearch $service): int
    {
        $this->info('=== PEMBUATAN INDEKS ELASTICSEARCH SIMPIKAT ===');

        $models = config('elasticsearch.model_terindeks', []);

        foreach ($models as $modelClass => $namaSingkat) {
            $this->line("Memproses indeks: <comment>{$namaSingkat}</comment> ({$modelClass})...");

            if ($this->option('hapus')) {
                $service->hapusIndeks($namaSingkat);
                $this->line("  - Indeks lama dihapus.");
            }

            // Definisikan mapping properties standar
            $properties = [
                'id' => ['type' => 'keyword'],
            ];

            // Sesuaikan per model
            if ($namaSingkat === 'peserta_didik') {
                $properties['nomor_register'] = ['type' => 'keyword'];
                $properties['nama_lengkap']   = [
                    'type'     => 'text',
                    'analyzer' => 'autocomplete_analyzer',
                    'search_analyzer' => 'indonesian_search_analyzer',
                ];
                $properties['nik']            = ['type' => 'keyword'];
                $properties['nisn']           = ['type' => 'keyword'];
                $properties['alamat_lengkap'] = ['type' => 'text', 'analyzer' => 'indonesian_search_analyzer'];
            } elseif ($namaSingkat === 'program_pendidikan') {
                $properties['judul']             = ['type' => 'text', 'analyzer' => 'autocomplete_analyzer'];
                $properties['deskripsi_singkat'] = ['type' => 'text', 'analyzer' => 'indonesian_search_analyzer'];
                $properties['kode_program']      = ['type' => 'keyword'];
            } elseif ($namaSingkat === 'postingan') {
                $properties['judul']     = ['type' => 'text', 'analyzer' => 'autocomplete_analyzer'];
                $properties['konten']    = ['type' => 'text', 'analyzer' => 'indonesian_search_analyzer'];
                $properties['ringkasan'] = ['type' => 'text', 'analyzer' => 'indonesian_search_analyzer'];
                $properties['kategori']  = ['type' => 'keyword'];
            }

            $sukses = $service->buatIndeks($namaSingkat, $properties);

            if ($sukses) {
                $this->info("  [OK] Indeks '{$service->getNamaIndeksLengkap($namaSingkat)}' berhasil dibuat.");
            } else {
                $this->warn("  [PERINGATAN] Gagal membuat indeks '{$namaSingkat}'. Periksa koneksi Elasticsearch.");
            }
        }

        $this->info('Selesai.');
        return Command::SUCCESS;
    }
}
