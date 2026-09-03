<?php

declare(strict_types=1);

namespace App\Services\Elasticsearch;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Layanan orkestrator koneksi, indexing, dan pencarian Elasticsearch.
 */
class LayananElasticsearch
{
    protected bool $aktif;
    protected string $host;
    protected string $indexPrefix;
    protected int $timeout;
    protected bool $fallbackDatabase;
    protected array $auth;

    public function __construct()
    {
        $this->aktif            = (bool) config('elasticsearch.aktif', false);
        $this->host             = rtrim((string) config('elasticsearch.host', 'http://127.0.0.1:9200'), '/');
        $this->indexPrefix      = (string) config('elasticsearch.index_prefix', 'simpikat_');
        $this->timeout          = (int) config('elasticsearch.timeout', 2);
        $this->fallbackDatabase = (bool) config('elasticsearch.fallback_database', true);
        $this->auth             = (array) config('elasticsearch.auth', []);
    }

    /**
     * Dapatkan nama indeks lengkap dengan prefix.
     */
    public function getNamaIndeksLengkap(string $namaSingkat): string
    {
        return $this->indexPrefix . $namaSingkat;
    }

    /**
     * Klien HTTP dengan konfigurasi timeout & otorisasi.
     */
    protected function client()
    {
        $req = Http::timeout($this->timeout)->withoutVerifying()->asJson()->acceptJson();

        if (($this->auth['tipe'] ?? '') === 'basic' && !empty($this->auth['username'])) {
            $req->withBasicAuth($this->auth['username'], $this->auth['password'] ?? '');
        } elseif (($this->auth['tipe'] ?? '') === 'api_key' && !empty($this->auth['api_key'])) {
            $req->withToken($this->auth['api_key'], 'ApiKey');
        }

        return $req;
    }

    /**
     * Cek apakah Elasticsearch diaktifkan dan terhubung.
     */
    public function cekKoneksi(): bool
    {
        if (!$this->aktif) {
            return false;
        }

        try {
            $resp = $this->client()->get($this->host . '/');
            return $resp->successful();
        } catch (Throwable $e) {
            Log::debug('Elasticsearch ping failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Dapatkan informasi cluster & status node.
     */
    public function infoCluster(): ?array
    {
        try {
            $resp = $this->client()->get($this->host . '/');
            return $resp->successful() ? $resp->json() : null;
        } catch (Throwable $e) {
            return null;
        }
    }

    /**
     * Buat indeks baru lengkap dengan mapping dan analyzer bahasa Indonesia.
     */
    public function buatIndeks(string $namaSingkat, array $properties = []): bool
    {
        $namaIndeks = $this->getNamaIndeksLengkap($namaSingkat);

        $body = [
            'settings' => [
                'number_of_shards'   => 1,
                'number_of_replicas' => 0,
                'analysis'           => [
                    'filter' => [
                        'edge_ngram_filter' => [
                            'type'     => 'edge_ngram',
                            'min_gram' => 2,
                            'max_gram' => 15,
                        ],
                        'indonesian_stemmer' => [
                            'type'     => 'stemmer',
                            'language' => 'indonesian',
                        ],
                    ],
                    'analyzer' => [
                        'autocomplete_analyzer' => [
                            'type'      => 'custom',
                            'tokenizer' => 'standard',
                            'filter'    => ['lowercase', 'edge_ngram_filter'],
                        ],
                        'indonesian_search_analyzer' => [
                            'type'      => 'custom',
                            'tokenizer' => 'standard',
                            'filter'    => ['lowercase', 'indonesian_stemmer'],
                        ],
                    ],
                ],
            ],
            'mappings' => [
                'properties' => $properties,
            ],
        ];

        try {
            $resp = $this->client()->put("{$this->host}/{$namaIndeks}", $body);
            if ($resp->successful()) {
                return true;
            }
            if ($resp->status() === 400 && str_contains($resp->body(), 'resource_already_exists_exception')) {
                return true;
            }
            Log::error("Gagal membuat indeks Elasticsearch {$namaIndeks} (HTTP {$resp->status()}): " . $resp->body());
            return false;
        } catch (Throwable $e) {
            Log::error("Gagal membuat indeks Elasticsearch {$namaIndeks}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Hapus indeks jika sudah ada.
     */
    public function hapusIndeks(string $namaSingkat): bool
    {
        $namaIndeks = $this->getNamaIndeksLengkap($namaSingkat);
        try {
            $resp = $this->client()->delete("{$this->host}/{$namaIndeks}");
            return $resp->successful() || $resp->status() === 404;
        } catch (Throwable $e) {
            return false;
        }
    }

    /**
     * Indeks atau perbarui satu dokumen ke Elasticsearch.
     */
    public function indeksDokumen(string $namaSingkat, int|string $id, array $data): bool
    {
        if (!$this->aktif) {
            return false;
        }

        $namaIndeks = $this->getNamaIndeksLengkap($namaSingkat);
        try {
            $resp = $this->client()->put("{$this->host}/{$namaIndeks}/_doc/{$id}", $data);
            return $resp->successful();
        } catch (Throwable $e) {
            Log::warning("Gagal mengindeks dokumen [{$id}] pada {$namaIndeks}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Hapus dokumen dari indeks.
     */
    public function hapusDokumen(string $namaSingkat, int|string $id): bool
    {
        if (!$this->aktif) {
            return false;
        }

        $namaIndeks = $this->getNamaIndeksLengkap($namaSingkat);
        try {
            $resp = $this->client()->delete("{$this->host}/{$namaIndeks}/_doc/{$id}");
            return $resp->successful() || $resp->status() === 404;
        } catch (Throwable $e) {
            return false;
        }
    }

    /**
     * Bulk index kumpulan dokumen sekaligus untuk performa tinggi.
     */
    public function bulkIndeks(string $namaSingkat, array $dokumen): bool
    {
        if (!$this->aktif || empty($dokumen)) {
            return false;
        }

        $namaIndeks = $this->getNamaIndeksLengkap($namaSingkat);
        $payload = '';

        foreach ($dokumen as $id => $doc) {
            $meta = json_encode(['index' => ['_index' => $namaIndeks, '_id' => (string) $id]]);
            $data = json_encode($doc);
            $payload .= $meta . "\n" . $data . "\n";
        }

        try {
            $resp = $this->client()
                ->timeout($this->timeout * 3)
                ->withBody($payload, 'application/x-ndjson')
                ->post("{$this->host}/_bulk");

            return $resp->successful();
        } catch (Throwable $e) {
            Log::error("Gagal bulk indexing {$namaIndeks}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Jalankan pencarian multi_match dengan skor relevansi dan toleransi salah ketik (fuzziness).
     *
     * @return array|null Mengembalikan null jika Elasticsearch gagal/offline (memicu fallback)
     */
    public function cariMultiMatch(
        string $namaSingkat,
        string $kataKunci,
        array $fields,
        int $limit = 20,
        int $offset = 0,
        bool $fuzzy = true
    ): ?array {
        if (!$this->aktif) {
            return null;
        }

        $namaIndeks = $this->getNamaIndeksLengkap($namaSingkat);

        $kueri = [
            'from' => $offset,
            'size' => $limit,
            'query' => [
                'multi_match' => [
                    'query'     => $kataKunci,
                    'fields'    => $fields,
                    'fuzziness' => $fuzzy ? 'AUTO' : '0',
                    'operator'  => 'or',
                ],
            ],
            'highlight' => [
                'fields' => array_fill_keys($fields, (object)[]),
            ],
        ];

        try {
            $resp = $this->client()->post("{$this->host}/{$namaIndeks}/_search", $kueri);

            if (!$resp->successful()) {
                return null;
            }

            $json = $resp->json();
            $hits = $json['hits']['hits'] ?? [];
            $total = $json['hits']['total']['value'] ?? count($hits);

            $ids = [];
            $highlightMap = [];

            foreach ($hits as $hit) {
                $id = $hit['_id'];
                $ids[] = is_numeric($id) ? (int) $id : $id;
                $highlightMap[$id] = $hit['highlight'] ?? [];
            }

            return [
                'total'          => $total,
                'ids'            => $ids,
                'highlight'      => $highlightMap,
                'sumber'         => 'elasticsearch',
            ];
        } catch (Throwable $e) {
            Log::debug("Elasticsearch search error: " . $e->getMessage());
            return null; // Trigger fallback
        }
    }

    /**
     * Periksa jumlah dokumen terindeks.
     */
    public function hitungDokumen(string $namaSingkat): int
    {
        $namaIndeks = $this->getNamaIndeksLengkap($namaSingkat);
        try {
            $resp = $this->client()->get("{$this->host}/{$namaIndeks}/_count");
            return $resp->successful() ? ($resp->json()['count'] ?? 0) : 0;
        } catch (Throwable $e) {
            return 0;
        }
    }
}
