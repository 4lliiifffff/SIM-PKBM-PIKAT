<?php

declare(strict_types=1);

namespace App\Traits;

use App\Services\Elasticsearch\LayananElasticsearch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * Trait untuk memberikan kemampuan pencarian Elasticsearch pada Eloquent Model
 * dengan sinkronisasi otomatis dan mekanisme Graceful Database Fallback.
 */
trait DapatDicariElastic
{
    /**
     * Boot trait dan daftarkan event model.
     */
    public static function bootDapatDicariElastic(): void
    {
        static::saved(function ($model) {
            $model->sinkronkanKeElastic();
        });

        static::deleted(function ($model) {
            $model->hapusDariElastic();
        });

        if (method_exists(static::class, 'restored')) {
            static::restored(function ($model) {
                $model->sinkronkanKeElastic();
            });
        }
    }

    /**
     * Nama indeks singkat untuk model ini di Elasticsearch.
     */
    public function getNamaIndeksElastic(): string
    {
        return property_exists($this, 'namaIndeksElastic') && $this->namaIndeksElastic
            ? $this->namaIndeksElastic
            : $this->getTable();
    }

    /**
     * Konversi atribut model ke payload array yang diindeks.
     */
    public function keArrayPencarian(): array
    {
        return $this->toArray();
    }

    /**
     * Sinkronkan dokumen ke Elasticsearch.
     */
    public function sinkronkanKeElastic(): bool
    {
        $service = app(LayananElasticsearch::class);
        return $service->indeksDokumen(
            $this->getNamaIndeksElastic(),
            $this->getKey(),
            $this->keArrayPencarian()
        );
    }

    /**
     * Hapus dokumen dari Elasticsearch.
     */
    public function hapusDariElastic(): bool
    {
        $service = app(LayananElasticsearch::class);
        return $service->hapusDokumen(
            $this->getNamaIndeksElastic(),
            $this->getKey()
        );
    }

    /**
     * Kueri pencarian fallback berbasis database jika Elasticsearch offline.
     */
    public function scopeKueriPencarianFallback(Builder $query, string $kataKunci): Builder
    {
        $kolomPencarian = property_exists($this, 'kolomPencarianFallback')
            ? $this->kolomPencarianFallback
            : ['judul', 'nama_lengkap', 'nama', 'deskripsi_singkat'];

        return $query->where(function (Builder $sub) use ($kataKunci, $kolomPencarian) {
            foreach ($kolomPencarian as $index => $kolom) {
                if ($this->getConnection()->getSchemaBuilder()->hasColumn($this->getTable(), $kolom)) {
                    if ($index === 0) {
                        $sub->where($kolom, 'like', "%{$kataKunci}%");
                    } else {
                        $sub->orWhere($kolom, 'like', "%{$kataKunci}%");
                    }
                }
            }
        });
    }

    /**
     * Jalankan pencarian cerdas Elasticsearch dengan fallback database otomatis.
     */
    public static function cariElastic(
        string $kataKunci,
        array $fields = [],
        int $limit = 20,
        int $offset = 0,
        bool $fuzzy = true
    ): Collection {
        if (trim($kataKunci) === '') {
            return static::query()->limit($limit)->offset($offset)->get();
        }

        $instance = new static;
        $service  = app(LayananElasticsearch::class);

        $defaultFields = property_exists($instance, 'kolomPencarianFallback')
            ? $instance->kolomPencarianFallback
            : ['*'];

        $targetFields = !empty($fields) ? $fields : $defaultFields;

        // 1. Coba kueri Elasticsearch
        $hasilElastic = $service->cariMultiMatch(
            $instance->getNamaIndeksElastic(),
            $kataKunci,
            $targetFields,
            $limit,
            $offset,
            $fuzzy
        );

        // 2. Jika Elasticsearch berhasil & menemukan hasil
        if ($hasilElastic !== null) {
            $ids = $hasilElastic['ids'];
            if (empty($ids)) {
                return new Collection();
            }

            // Muat model terurut berdasarkan skor kecocokan ID Elasticsearch
            $models = static::whereIn($instance->getKeyName(), $ids)->get()->keyBy($instance->getKeyName());
            $terurut = new Collection();

            foreach ($ids as $id) {
                if (isset($models[$id])) {
                    $item = $models[$id];
                    // Lampirkan snippet highlight jika ada
                    if (isset($hasilElastic['highlight'][$id])) {
                        $item->setAttribute('_highlight', $hasilElastic['highlight'][$id]);
                    }
                    $terurut->push($item);
                }
            }

            return $terurut;
        }

        // 3. Fallback: Eksekusi kueri database SQL
        return static::query()
            ->kueriPencarianFallback($kataKunci)
            ->limit($limit)
            ->offset($offset)
            ->get();
    }
}
