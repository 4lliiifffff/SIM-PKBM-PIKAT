<?php

declare(strict_types=1);

namespace App\Services\Meilisearch;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Layanan orkestrator koneksi, indexing, dan pencarian cepat Meilisearch.
 */
class LayananMeilisearch
{
    protected bool $aktif;

    protected string $host;

    protected string $indexPrefix;

    protected int $timeout;

    protected bool $fallbackDatabase;

    protected ?string $apiKey;

    public function __construct()
    {
        $this->aktif = (bool) config('meilisearch.aktif', false);
        $this->host = rtrim((string) config('meilisearch.host', 'http://127.0.0.1:7700'), '/');
        $this->indexPrefix = (string) config('meilisearch.index_prefix', 'simpikat_');
        $this->timeout = (int) config('meilisearch.timeout', 2);
        $this->fallbackDatabase = (bool) config('meilisearch.fallback_database', true);
        $this->apiKey = config('meilisearch.api_key') ?: null;
    }

    /**
     * Dapatkan nama indeks lengkap dengan prefix.
     */
    public function getNamaIndeksLengkap(string $namaSingkat): string
    {
        return $this->indexPrefix.$namaSingkat;
    }

    /**
     * Klien HTTP dengan konfigurasi timeout & otorisasi Bearer Token Meilisearch.
     */
    protected function client()
    {
        $req = (app()->isProduction() || config('meilisearch.verify_ssl', false))
            ? Http::timeout($this->timeout)->asJson()->acceptJson()
            : Http::timeout($this->timeout)->withoutVerifying()->asJson()->acceptJson();

        if (! empty($this->apiKey)) {
            $req->withToken($this->apiKey);
        }

        return $req;
    }

    /**
     * Cek apakah Meilisearch diaktifkan dan terhubung.
     */
    public function cekKoneksi(): bool
    {
        if (! $this->aktif) {
            return false;
        }

        try {
            $resp = $this->client()->get($this->host.'/health');

            return $resp->successful() && ($resp->json('status') === 'available');
        } catch (Throwable $e) {
            Log::debug('Meilisearch ping failed: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Dapatkan informasi versi dan status server Meilisearch.
     */
    public function infoServer(): ?array
    {
        try {
            $resp = $this->client()->get($this->host.'/version');

            return $resp->successful() ? $resp->json() : null;
        } catch (Throwable $e) {
            return null;
        }
    }

    /**
     * Buat indeks baru di Meilisearch.
     */
    public function buatIndeks(string $namaSingkat, string $primaryKey = 'id'): bool
    {
        $namaIndeks = $this->getNamaIndeksLengkap($namaSingkat);

        try {
            $resp = $this->client()->post($this->host.'/indexes', [
                'uid' => $namaIndeks,
                'primaryKey' => $primaryKey,
            ]);

            return $resp->successful() || $resp->status() === 400; // 400 jika indeks sudah ada
        } catch (Throwable $e) {
            Log::warning("Gagal membuat indeks Meilisearch [{$namaIndeks}]: ".$e->getMessage());

            return false;
        }
    }

    /**
     * Perbarui konfigurasi indeks (searchable, filterable, sortable attributes).
     */
    public function perbaruiSettingIndeks(string $namaSingkat, array $settings): bool
    {
        $namaIndeks = $this->getNamaIndeksLengkap($namaSingkat);

        try {
            $resp = $this->client()->patch($this->host."/indexes/{$namaIndeks}/settings", $settings);

            return $resp->successful();
        } catch (Throwable $e) {
            Log::warning("Gagal memperbarui setting indeks Meilisearch [{$namaIndeks}]: ".$e->getMessage());

            return false;
        }
    }

    /**
     * Tambah atau perbarui dokumen pada indeks Meilisearch.
     */
    public function indeksDokumen(string $namaSingkat, array $dokumen): bool
    {
        if (! $this->aktif) {
            return false;
        }

        $namaIndeks = $this->getNamaIndeksLengkap($namaSingkat);

        // Jika dokumen adalah single asosiatif array, bungkus dalam array dokumen
        $payload = isset($dokumen[0]) && is_array($dokumen[0]) ? $dokumen : [$dokumen];

        try {
            $resp = $this->client()->post($this->host."/indexes/{$namaIndeks}/documents", $payload);

            return $resp->successful();
        } catch (Throwable $e) {
            Log::warning("Gagal mengindeks dokumen Meilisearch pada [{$namaIndeks}]: ".$e->getMessage());

            return false;
        }
    }

    /**
     * Hapus satu dokumen berdasarkan ID.
     */
    public function hapusDokumen(string $namaSingkat, int|string $id): bool
    {
        if (! $this->aktif) {
            return false;
        }

        $namaIndeks = $this->getNamaIndeksLengkap($namaSingkat);

        try {
            $resp = $this->client()->delete($this->host."/indexes/{$namaIndeks}/documents/{$id}");

            return $resp->successful() || $resp->status() === 404;
        } catch (Throwable $e) {
            Log::warning("Gagal menghapus dokumen Meilisearch ID [{$id}] dari [{$namaIndeks}]: ".$e->getMessage());

            return false;
        }
    }

    /**
     * Hapus semua dokumen pada indeks.
     */
    public function hapusSemuaDokumen(string $namaSingkat): bool
    {
        if (! $this->aktif) {
            return false;
        }

        $namaIndeks = $this->getNamaIndeksLengkap($namaSingkat);

        try {
            $resp = $this->client()->delete($this->host."/indexes/{$namaIndeks}/documents");

            return $resp->successful();
        } catch (Throwable $e) {
            Log::warning("Gagal mengosongkan indeks Meilisearch [{$namaIndeks}]: ".$e->getMessage());

            return false;
        }
    }

    /**
     * Cari data menggunakan Meilisearch dengan typo-tolerance dan ranking instan.
     *
     * @return array|null Mengembalikan null jika Meilisearch offline/gagal (memicu fallback database).
     */
    public function cari(
        string $namaSingkat,
        ?string $kataKunci,
        array $attributesToSearchOn = ['*'],
        int $limit = 20,
        int $offset = 0,
        array $filter = []
    ): ?array {
        if (! $this->aktif || empty($kataKunci)) {
            return null;
        }

        $namaIndeks = $this->getNamaIndeksLengkap($namaSingkat);

        $payload = [
            'q' => $kataKunci,
            'limit' => $limit,
            'offset' => $offset,
        ];

        if (! empty($attributesToSearchOn) && $attributesToSearchOn !== ['*']) {
            $payload['attributesToSearchOn'] = $attributesToSearchOn;
        }

        if (! empty($filter)) {
            $payload['filter'] = $filter;
        }

        try {
            $resp = $this->client()->post($this->host."/indexes/{$namaIndeks}/search", $payload);

            if ($resp->successful()) {
                $data = $resp->json();
                $hits = $data['hits'] ?? [];
                $ids = array_column($hits, 'id');

                return [
                    'total' => $data['estimatedTotalHits'] ?? count($hits),
                    'ids' => $ids,
                    'hits' => $hits,
                ];
            }

            Log::warning("Pencarian Meilisearch [{$namaIndeks}] gagal dengan status {$resp->status()}: ".$resp->body());

            return null;
        } catch (Throwable $e) {
            Log::warning("Koneksi Meilisearch gagal pada pencarian [{$namaIndeks}]: ".$e->getMessage());

            return null;
        }
    }

    /**
     * Dapatkan total dokumen yang terindeks pada suatu index Meilisearch.
     */
    public function totalDokumen(string $namaSingkat): ?int
    {
        $namaIndeks = $this->getNamaIndeksLengkap($namaSingkat);

        try {
            $resp = $this->client()->get($this->host."/indexes/{$namaIndeks}/stats");

            return $resp->successful() ? (int) $resp->json('numberOfDocuments', 0) : null;
        } catch (Throwable $e) {
            return null;
        }
    }
}
