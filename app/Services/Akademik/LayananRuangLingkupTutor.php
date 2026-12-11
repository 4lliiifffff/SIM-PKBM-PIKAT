<?php

declare(strict_types=1);

namespace App\Services\Akademik;

use App\Models\Murid;
use App\Models\Pengguna;
use App\Models\RaporAkademik;
use App\Models\Rombel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Single Source of Truth (SSOT) ruang lingkup tugas mengajar, murid binaan,
 * progres penilaian, dan antrean revisi e-Rapor untuk Portal Tutor.
 */
class LayananRuangLingkupTutor
{
    /**
     * Daftar ID rombel di mana tutor bertindak sebagai Wali Kelas.
     *
     * @return Collection<int, int>
     */
    public function rombelWaliIds(Pengguna $tutor): Collection
    {
        return Rombel::where('tutor_id', $tutor->id)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();
    }

    /**
     * Daftar ID rombel di mana tutor mengampu mata pelajaran (termasuk rombel non-wali).
     *
     * @return Collection<int, int>
     */
    public function rombelMapelIds(Pengguna $tutor): Collection
    {
        return DB::table('rombel_mata_pelajaran')
            ->where('tutor_id', $tutor->id)
            ->pluck('rombel_id')
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();
    }

    /**
     * Gabungan unik seluruh ID rombel yang diampu tutor (Wali Rombel + Pengampu Mata Pelajaran).
     *
     * @return Collection<int, int>
     */
    public function rombelDiampuIds(Pengguna $tutor): Collection
    {
        return $this->rombelWaliIds($tutor)
            ->merge($this->rombelMapelIds($tutor))
            ->unique()
            ->values();
    }

    /**
     * Daftar tugas mengajar (pasangan rombel x mata pelajaran) yang sah bagi tutor.
     *
     * @return Collection<int, object>
     */
    public function tugasMengajar(Pengguna $tutor): Collection
    {
        return DB::table('rombel_mata_pelajaran')
            ->join('rombel', 'rombel.id', '=', 'rombel_mata_pelajaran.rombel_id')
            ->join('mata_pelajaran', 'mata_pelajaran.id', '=', 'rombel_mata_pelajaran.mata_pelajaran_id')
            ->leftJoin('tahun_ajaran', 'tahun_ajaran.id', '=', 'rombel.tahun_ajaran_id')
            ->where(function ($q) use ($tutor) {
                $q->where('rombel_mata_pelajaran.tutor_id', $tutor->id)
                    ->orWhere('rombel.tutor_id', $tutor->id);
            })
            ->select(
                'rombel.id as rombel_id',
                'rombel.nama_rombel',
                'rombel.program',
                'rombel.tingkat',
                'rombel.tahun_ajaran_id',
                'rombel.tutor_id as wali_tutor_id',
                'tahun_ajaran.nama as tahun_ajaran_nama',
                'tahun_ajaran.semester as tahun_ajaran_semester',
                'mata_pelajaran.id as mapel_id',
                'mata_pelajaran.nama_mapel',
                'mata_pelajaran.kode_mapel',
                'mata_pelajaran.kkm'
            )
            ->distinct()
            ->orderByDesc('rombel.tahun_ajaran_id')
            ->orderBy('rombel.nama_rombel')
            ->orderBy('mata_pelajaran.nama_mapel')
            ->get();
    }

    /**
     * Query dasar murid yang berada di bawah perwalian, pembimbingan langsung, atau pengampuan mapel tutor.
     */
    public function queryMuridBinaan(Pengguna $tutor, bool $hanyaAktif = true): Builder
    {
        $rombelIds = $this->rombelDiampuIds($tutor);

        return Murid::query()
            ->where(function (Builder $q) use ($tutor, $rombelIds) {
                $q->where('tutor_id', $tutor->id);
                if ($rombelIds->isNotEmpty()) {
                    $q->orWhereHas('rapor', fn (Builder $r) => $r->whereIn('rombel_id', $rombelIds));
                }
            })
            ->when($hanyaAktif, function (Builder $q) {
                $q->where(function (Builder $sub) {
                    $sub->where('status_murid', 'aktif')
                        ->orWhereNull('status_murid');
                });
            });
    }

    /**
     * Hitung progres pengisian nilai secara akurat berbasis pasangan (Rombel x Mapel x Murid).
     * Mencegah anomali persentase > 100% akibat perbedaan dimensi rapor vs entri nilai mapel.
     *
     * @param  Collection<int, object>|null  $tugasMengajar
     * @return array{
     *     target_entri: int,
     *     terisi_entri: int,
     *     persentase: float,
     *     per_tugas: array<string, array{total: int, terisi: int}>
     * }
     */
    public function hitungProgressPenilaian(Pengguna $tutor, ?Collection $tugasMengajar = null): array
    {
        $tugas = $tugasMengajar ?? $this->tugasMengajar($tutor);
        if ($tugas->isEmpty()) {
            return [
                'target_entri' => 0,
                'terisi_entri' => 0,
                'persentase' => 0.0,
                'per_tugas' => [],
            ];
        }

        $rombelIds = $tugas->pluck('rombel_id')->unique()->values();
        $raporPerRombel = RaporAkademik::whereIn('rombel_id', $rombelIds)
            ->get(['id', 'rombel_id', 'tahun_ajaran_id'])
            ->groupBy(fn (RaporAkademik $r): string => $r->rombel_id.'_'.$r->tahun_ajaran_id);

        $semuaRaporIds = RaporAkademik::whereIn('rombel_id', $rombelIds)->pluck('id');
        $mapelIds = $tugas->pluck('mapel_id')->unique()->values();

        $nilaiTerisi = $semuaRaporIds->isNotEmpty() && $mapelIds->isNotEmpty()
            ? DB::table('nilai_akademik')
                ->whereIn('rapor_akademik_id', $semuaRaporIds)
                ->whereIn('mata_pelajaran_id', $mapelIds)
                ->where(function ($q) {
                    $q->where('nilai_pengetahuan', '>', 0)
                        ->orWhere('nilai_keterampilan', '>', 0);
                })
                ->get(['rapor_akademik_id', 'mata_pelajaran_id'])
                ->groupBy('mata_pelajaran_id')
                ->map(fn ($items) => $items->pluck('rapor_akademik_id')->unique()->flip())
            : collect();

        $targetEntri = 0;
        $terisiEntri = 0;
        $perTugas = [];

        foreach ($tugas as $t) {
            $kunciRombel = $t->rombel_id.'_'.$t->tahun_ajaran_id;
            $raporList = $raporPerRombel->get($kunciRombel, collect());
            $totalMuridTugas = $raporList->count();
            $mapelSet = $nilaiTerisi->get($t->mapel_id);
            $jumlahTerisi = 0;

            if ($mapelSet) {
                foreach ($raporList as $raporItem) {
                    if ($mapelSet->has($raporItem->id)) {
                        $jumlahTerisi++;
                    }
                }
            }

            $targetEntri += $totalMuridTugas;
            $terisiEntri += $jumlahTerisi;
            $perTugas[$t->rombel_id.'_'.$t->mapel_id] = [
                'total' => $totalMuridTugas,
                'terisi' => $jumlahTerisi,
            ];
        }

        return [
            'target_entri' => $targetEntri,
            'terisi_entri' => $terisiEntri,
            'persentase' => $targetEntri > 0 ? round(($terisiEntri / $targetEntri) * 100, 1) : 0.0,
            'per_tugas' => $perTugas,
        ];
    }

    /**
     * Daftar e-Rapor pada rombel perwalian/bimbingan tutor yang berstatus perlu revisi Kepala Sekolah.
     *
     * @return Collection<int, RaporAkademik>
     */
    public function raporPerluRevisi(Pengguna $tutor): Collection
    {
        $rombelWaliIds = $this->rombelWaliIds($tutor);

        return RaporAkademik::with(['murid', 'rombel', 'tahunAjaran'])
            ->where('status_pengesahan_kepsek', 'revisi')
            ->where(function (Builder $q) use ($tutor, $rombelWaliIds) {
                if ($rombelWaliIds->isNotEmpty()) {
                    $q->whereIn('rombel_id', $rombelWaliIds)
                        ->orWhereHas('murid', fn (Builder $m) => $m->where('tutor_id', $tutor->id));
                } else {
                    $q->whereHas('murid', fn (Builder $m) => $m->where('tutor_id', $tutor->id));
                }
            })
            ->latest('disahkan_kepsek_pada')
            ->get();
    }

    /**
     * Cek apakah tutor berwenang mengelola atribut rapor wali kelas (presensi, akhlak, catatan wali, pengajuan terbit).
     */
    public function bolehKelolaRaporWali(Pengguna $tutor, Murid $murid, RaporAkademik $rapor): bool
    {
        if ((int) $murid->tutor_id === (int) $tutor->id) {
            return true;
        }

        $rapor->loadMissing('rombel');
        if ($rapor->rombel && (int) $rapor->rombel->tutor_id === (int) $tutor->id) {
            return true;
        }

        return false;
    }
}
