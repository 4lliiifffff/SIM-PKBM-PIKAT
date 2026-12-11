<?php

declare(strict_types=1);

namespace App\Services\Akademik;

use App\Models\BahanAjar;
use App\Models\MataPelajaran;
use App\Models\Murid;
use App\Models\Rombel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Single Source of Truth (SSOT) ruang lingkup bahan & modul ajar bagi Portal Murid.
 * Menjamin angka modul di Dashboard Murid, daftar katalog Bahan Ajar, dan otorisasi unduhan 100% identik.
 */
class LayananBahanAjarMurid
{
    /**
     * Ambil daftar ID mata pelajaran yang relevan dengan rombel aktif atau program dasar murid.
     *
     * @return Collection<int, int>
     */
    public function ambilMapelIdsRelevan(?Murid $murid, ?Rombel $rombelAktif = null): Collection
    {
        if (! $murid) {
            return collect();
        }

        $rombel = $rombelAktif ?? $murid->rombelAktif();
        $mapelIds = collect();

        if ($rombel) {
            $mapelIds = DB::table('rombel_mata_pelajaran')
                ->where('rombel_id', $rombel->id)
                ->pluck('mata_pelajaran_id')
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values();
        }

        if ($mapelIds->isEmpty() && ! empty($murid->program_pendidikan)) {
            $programDasar = Murid::normalisasiProgramDasar($murid->program_pendidikan);
            $mapelIds = MataPelajaran::query()
                ->where(function (Builder $q) use ($programDasar, $murid) {
                    $q->where('program', $programDasar)
                        ->orWhere('program', $murid->program_pendidikan)
                        ->orWhere('program', 'like', $programDasar.'%');
                })
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values();
        }

        return $mapelIds;
    }

    /**
     * Query dasar bahan ajar yang relevan untuk murid (termasuk bahan ajar umum ber-mata_pelajaran_id NULL).
     */
    public function queryUntukMurid(?Murid $murid, ?Rombel $rombelAktif = null): Builder
    {
        $mapelIds = $this->ambilMapelIdsRelevan($murid, $rombelAktif);

        return BahanAjar::query()
            ->with('mataPelajaran')
            ->where(function (Builder $q) use ($mapelIds) {
                if ($mapelIds->isNotEmpty()) {
                    $q->whereIn('mata_pelajaran_id', $mapelIds)
                        ->orWhereNull('mata_pelajaran_id');
                } else {
                    $q->whereNull('mata_pelajaran_id');
                }
            });
    }

    /**
     * Validasi otorisasi apakah murid berhak mengunduh bahan ajar tertentu.
     */
    public function bolehDiaksesMurid(BahanAjar $bahanAjar, ?Murid $murid): bool
    {
        if ($bahanAjar->mata_pelajaran_id === null) {
            return true;
        }

        if (! $murid) {
            return false;
        }

        $mapelIds = $this->ambilMapelIdsRelevan($murid);

        return $mapelIds->contains((int) $bahanAjar->mata_pelajaran_id);
    }

    /**
     * Resolusi sumber berkas bahan ajar secara aman (mencegah open redirect dan jalur rusak).
     *
     * @return array{tipe: 'disk'|'url'|'hilang', disk?: string, path?: string, url?: string}
     */
    public function resolusiSumberUnduh(BahanAjar $bahanAjar): array
    {
        $raw = trim((string) ($bahanAjar->dokumen_url ?? ''));
        if ($raw === '') {
            return ['tipe' => 'hilang'];
        }

        // Cek URL eksternal yang sah (hanya http atau https)
        if (preg_match('/^https?:\/\//i', $raw) && filter_var($raw, FILTER_VALIDATE_URL)) {
            $hostUrl = parse_url($raw, PHP_URL_HOST);
            $hostApp = parse_url((string) config('app.url'), PHP_URL_HOST);
            $pathUrl = (string) parse_url($raw, PHP_URL_PATH);

            // Bila URL mengarah ke /storage/ pada host aplikasi sendiri, coba baca dari disk terlebih dahulu
            if ($hostUrl && $hostApp && strtolower($hostUrl) === strtolower($hostApp) && str_contains($pathUrl, '/storage/')) {
                $rel = ltrim((string) preg_replace('#^.*/storage/#', '', $pathUrl), '/');
                if ($rel !== '' && Storage::disk('public')->exists($rel)) {
                    return ['tipe' => 'disk', 'disk' => 'public', 'path' => $rel];
                }
            }

            return ['tipe' => 'url', 'url' => $raw];
        }

        $relativePath = ltrim(str_replace(['/storage/', 'storage/'], '', $raw), '/');
        if ($relativePath === '' || str_contains($relativePath, '..')) {
            return ['tipe' => 'hilang'];
        }

        if (Storage::disk('public')->exists($relativePath)) {
            return ['tipe' => 'disk', 'disk' => 'public', 'path' => $relativePath];
        }

        if (Storage::disk('local')->exists($relativePath)) {
            return ['tipe' => 'disk', 'disk' => 'local', 'path' => $relativePath];
        }

        return ['tipe' => 'hilang'];
    }
}
