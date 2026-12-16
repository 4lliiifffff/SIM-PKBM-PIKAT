<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 * Trait pencarian cepat berbasis kueri MySQL (Eloquent) untuk model SIMPIKAT.
 * Menggantikan mesin indeks eksternal agar sistem ringan, stabil, dan siap shared hosting.
 */
trait DapatDicari
{
    /**
     * Cache daftar kolom per tabel dalam satu siklus permintaan agar Schema::getColumnListing tidak berulang.
     *
     * @var array<string, array<int, string>>
     */
    protected static array $cacheKolomTabel = [];

    /**
     * Ambil daftar kolom eksisting pada tabel model secara aman dengan cache per request.
     *
     * @return array<int, string>
     */
    protected function ambilKolomTabelTersedia(): array
    {
        $tabel = $this->getTable();
        $kunci = $this->getConnectionName().':'.$tabel;

        if (! isset(self::$cacheKolomTabel[$kunci])) {
            self::$cacheKolomTabel[$kunci] = $this->getConnection()
                ->getSchemaBuilder()
                ->getColumnListing($tabel);
        }

        return self::$cacheKolomTabel[$kunci];
    }

    /**
     * Scope kueri pencarian berbasis MySQL LIKE pada kolom yang dikonfigurasi.
     *
     * @param  array<int, string>  $kolom
     */
    public function scopeKueriPencarian(Builder $query, string $kataKunci, array $kolom = []): Builder
    {
        $kataKunci = trim($kataKunci);
        if ($kataKunci === '') {
            return $query;
        }

        $daftarDefault = property_exists($this, 'kolomPencarianFallback')
            ? $this->kolomPencarianFallback
            : ['judul', 'nama_lengkap', 'nama', 'deskripsi_singkat', 'kode_program'];

        $kandidatKolom = (! empty($kolom) && $kolom !== ['*']) ? $kolom : $daftarDefault;
        $kolomTersedia = $this->ambilKolomTabelTersedia();
        $kolomValid = array_values(array_intersect($kandidatKolom, $kolomTersedia));

        if (empty($kolomValid)) {
            $kolomValid = array_values(array_intersect($daftarDefault, $kolomTersedia));
        }

        if (empty($kolomValid)) {
            return $query->whereRaw('1 = 0');
        }

        $tabel = $this->getTable();

        return $query->where(function (Builder $sub) use ($kataKunci, $kolomValid, $tabel) {
            foreach ($kolomValid as $index => $namaKolom) {
                $kolomQualified = "{$tabel}.{$namaKolom}";
                if ($index === 0) {
                    $sub->where($kolomQualified, 'like', "%{$kataKunci}%");
                } else {
                    $sub->orWhere($kolomQualified, 'like', "%{$kataKunci}%");
                }
            }
        });
    }

    /**
     * Alias kompatibel untuk scope pencarian database.
     */
    public function scopeKueriPencarianFallback(Builder $query, string $kataKunci): Builder
    {
        return $this->scopeKueriPencarian($query, $kataKunci);
    }

    /**
     * Jalankan pencarian cepat berbasis kueri MySQL pada model ini.
     *
     * @param  array<int, string>  $fields
     */
    public static function cariCepat(
        string $kataKunci,
        array $fields = ['*'],
        int $limit = 20,
        int $offset = 0
    ): Collection {
        if (trim($kataKunci) === '') {
            return static::query()->limit($limit)->offset($offset)->get();
        }

        return static::query()
            ->kueriPencarian($kataKunci, $fields)
            ->limit($limit)
            ->offset($offset)
            ->get();
    }
}
