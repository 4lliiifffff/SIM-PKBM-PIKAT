<?php

declare(strict_types=1);

namespace App\Traits;

use App\Services\Meilisearch\LayananMeilisearch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * Trait untuk memberikan kemampuan pencarian cepat Meilisearch pada Eloquent Model
 * dengan sinkronisasi otomatis dan mekanisme Graceful Database Fallback.
 */
trait DapatDicariMeili
{
    /**
     * Flag opsional untuk menunda sinkronisasi per-baris ke Meilisearch saat operasi batch/impor massal.
     */
    public static bool $tundaSinkronisasiMeili = false;

    /**
     * Boot trait dan daftarkan event model.
     */
    public static function bootDapatDicariMeili(): void
    {
        static::saved(function ($model) {
            if (self::$tundaSinkronisasiMeili) {
                return;
            }
            $model->sinkronkanKeMeili();
        });

        static::deleted(function ($model) {
            $model->hapusDariMeili();
        });

        if (method_exists(static::class, 'restored')) {
            static::restored(function ($model) {
                $model->sinkronkanKeMeili();
            });
        }
    }

    /**
     * Nama indeks singkat untuk model ini di Meilisearch.
     */
    public function getNamaIndeksMeili(): string
    {
        return property_exists($this, 'namaIndeksMeili') && $this->namaIndeksMeili
            ? $this->namaIndeksMeili
            : $this->getTable();
    }

    /**
     * Konversi atribut model ke payload array yang diindeks oleh Meilisearch.
     */
    public function keArrayPencarian(): array
    {
        return array_merge(['id' => $this->getKey()], $this->toArray());
    }

    /**
     * Sinkronkan dokumen ke Meilisearch.
     */
    public function sinkronkanKeMeili(): bool
    {
        $service = app(LayananMeilisearch::class);

        return $service->indeksDokumen(
            $this->getNamaIndeksMeili(),
            $this->keArrayPencarian()
        );
    }

    /**
     * Hapus dokumen dari Meilisearch.
     */
    public function hapusDariMeili(): bool
    {
        $service = app(LayananMeilisearch::class);

        return $service->hapusDokumen(
            $this->getNamaIndeksMeili(),
            $this->getKey()
        );
    }

    /**
     * Kueri pencarian fallback berbasis database jika Meilisearch offline.
     */
    public function scopeKueriPencarianFallback(Builder $query, string $kataKunci): Builder
    {
        $kolomPencarian = property_exists($this, 'kolomPencarianFallback')
            ? $this->kolomPencarianFallback
            : ['judul', 'nama_lengkap', 'nama', 'deskripsi_singkat', 'kode_program'];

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
     * Jalankan pencarian cerdas Meilisearch dengan fallback database otomatis.
     */
    public static function cariMeili(
        string $kataKunci,
        array $fields = ['*'],
        int $limit = 20,
        int $offset = 0
    ): Collection {
        if (trim($kataKunci) === '') {
            return static::query()->limit($limit)->offset($offset)->get();
        }

        $instance = new static;
        $service = app(LayananMeilisearch::class);

        $defaultFields = property_exists($instance, 'kolomPencarianFallback')
            ? $instance->kolomPencarianFallback
            : ['*'];

        $targetFields = ! empty($fields) ? $fields : $defaultFields;

        // 1. Coba kueri Meilisearch
        $hasilMeili = $service->cari(
            $instance->getNamaIndeksMeili(),
            $kataKunci,
            $targetFields,
            $limit,
            $offset
        );

        // 2. Jika Meilisearch berhasil & menemukan hasil
        if ($hasilMeili !== null) {
            $ids = $hasilMeili['ids'];
            if (empty($ids)) {
                return new Collection;
            }

            // Ambil model Eloquent asli berdasarkan ID dengan mempertahankan urutan relevansi Meilisearch
            $models = static::whereIn($instance->getKeyName(), $ids)->get()->keyBy($instance->getKeyName());
            $hitsById = collect($hasilMeili['hits'] ?? [])->keyBy('id');

            $ordered = new Collection;
            foreach ($ids as $id) {
                if (isset($models[$id])) {
                    $model = $models[$id];
                    if (isset($hitsById[$id]['_formatted'])) {
                        $model->setAttribute('_formatted', $hitsById[$id]['_formatted']);
                    }
                    $ordered->push($model);
                }
            }

            return $ordered;
        }

        // 3. Fallback: Eksekusi kueri LIKE database MySQL
        return static::query()
            ->kueriPencarianFallback($kataKunci)
            ->limit($limit)
            ->offset($offset)
            ->get();
    }

    /**
     * Alias kompatibel untuk pencarian cepat.
     */
    public static function cariCepat(
        string $kataKunci,
        array $fields = ['*'],
        int $limit = 20,
        int $offset = 0
    ): Collection {
        return static::cariMeili($kataKunci, $fields, $limit, $offset);
    }
}
