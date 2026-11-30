<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Layanan Terpusat Manajemen Urutan (Sort Order) Anti-Duplikasi & Auto-Shift.
 *
 * Menjamin seluruh modul yang memiliki kolom `urutan` selalu:
 * 1. Bebas duplikasi nomor urutan (unik per scope/grup).
 * 2. Otomatis menggeser (auto-shift) item lama saat nomor urutan bentrok.
 * 3. Otomatis menyusun ulang (re-index 1, 2, 3, ... N) saat item dihapus atau pindah scope.
 * 4. Memberikan nilai default MAX(urutan) + 1 (atau 1 jika kosong) saat tambah baru.
 */
class LayananUrutan
{
    /**
     * Menghitung nomor urutan berikutnya yang tersedia: MAX(urutan) + 1 (minimal 1).
     *
     * @param  class-string<Model>  $modelClass
     * @param  array<string, mixed>  $scope
     */
    public static function urutanBerikutnya(string $modelClass, array $scope = [], string $kolom = 'urutan'): int
    {
        $max = self::bangunQuery($modelClass, $scope)->max($kolom);

        return max(1, ((int) ($max ?? 0)) + 1);
    }

    /**
     * Menyiapkan posisi urutan target sebelum menyimpan/memperbarui data.
     * Menerapkan mekanisme Auto-Shift & Re-Index agar tidak pernah terjadi duplikasi
     * maupun celah urutan yang kosong pada scope terkait.
     *
     * @param  class-string<Model>  $modelClass
     * @param  array<string, mixed>  $scope
     */
    public static function siapkanUrutanSimpan(
        string $modelClass,
        ?int $urutanDiminta,
        array $scope = [],
        ?int $kecualiId = null,
        string $kolom = 'urutan'
    ): int {
        return DB::transaction(function () use ($modelClass, $urutanDiminta, $scope, $kecualiId, $kolom): int {
            $query = self::bangunQuery($modelClass, $scope);

            if ($kecualiId !== null) {
                $query->where('id', '!=', $kecualiId);
            }

            $itemLain = $query
                ->orderBy($kolom)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $totalLain = $itemLain->count();

            if ($urutanDiminta === null || $urutanDiminta < 1) {
                $posisiTarget = $totalLain + 1;
            } else {
                $posisiTarget = min($urutanDiminta, $totalLain + 1);
            }

            foreach ($itemLain->values() as $indeks => $item) {
                $posisiBaru = ($indeks + 1) >= $posisiTarget ? ($indeks + 2) : ($indeks + 1);

                if ((int) $item->getAttribute($kolom) !== $posisiBaru) {
                    $item->update([$kolom => $posisiBaru]);
                }
            }

            return $posisiTarget;
        });
    }

    /**
     * Menyusun ulang (re-index) seluruh item pada scope agar berurutan rapat 1, 2, 3, ..., N.
     * Wajib dipanggil setelah operasi hapus (delete) atau saat item berpindah scope.
     *
     * @param  class-string<Model>  $modelClass
     * @param  array<string, mixed>  $scope
     */
    public static function rapikanUrutan(string $modelClass, array $scope = [], string $kolom = 'urutan'): void
    {
        DB::transaction(function () use ($modelClass, $scope, $kolom): void {
            $items = self::bangunQuery($modelClass, $scope)
                ->orderBy($kolom)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            foreach ($items->values() as $indeks => $item) {
                $posisiBaru = $indeks + 1;

                if ((int) $item->getAttribute($kolom) !== $posisiBaru) {
                    $item->update([$kolom => $posisiBaru]);
                }
            }
        });
    }

    /**
     * Memastikan urutan pada scope sudah unik dan rapat (1..N).
     * Mengembalikan true jika ditemukan duplikasi/celah dan telah diperbaiki.
     *
     * @param  class-string<Model>  $modelClass
     * @param  array<string, mixed>  $scope
     */
    public static function pastikanUnikDanRapat(string $modelClass, array $scope = [], string $kolom = 'urutan'): bool
    {
        $daftarUrutan = self::bangunQuery($modelClass, $scope)
            ->orderBy($kolom)
            ->orderBy('id')
            ->pluck($kolom)
            ->map(fn ($nilai) => (int) $nilai)
            ->values()
            ->all();

        $total = count($daftarUrutan);
        if ($total === 0) {
            return false;
        }

        $diharapkan = range(1, $total);
        if ($daftarUrutan === $diharapkan) {
            return false;
        }

        self::rapikanUrutan($modelClass, $scope, $kolom);

        return true;
    }

    /**
     * Membangun Eloquent Builder dengan filter scope.
     *
     * @param  class-string<Model>  $modelClass
     * @param  array<string, mixed>  $scope
     * @return Builder<Model>
     */
    protected static function bangunQuery(string $modelClass, array $scope): Builder
    {
        $query = $modelClass::query();

        foreach ($scope as $kolomScope => $nilaiScope) {
            if ($nilaiScope === null) {
                $query->whereNull($kolomScope);
            } else {
                $query->where($kolomScope, $nilaiScope);
            }
        }

        return $query;
    }
}
