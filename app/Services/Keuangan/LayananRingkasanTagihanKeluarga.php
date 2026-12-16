<?php

declare(strict_types=1);

namespace App\Services\Keuangan;

use App\Models\Murid;
use App\Models\TagihanPembayaran;
use App\Models\TagihanRiwayatPembayaran;
use Illuminate\Database\Eloquent\Builder;

/**
 * Single Source of Truth (SSOT) perhitungan tagihan, sisa kewajiban, dan status angsuran keluarga
 * untuk Portal Orang Tua, Rekap Tagihan Keluarga, dan konsistensi dengan Portal Admin.
 */
class LayananRingkasanTagihanKeluarga
{
    /**
     * Status tagihan yang dikecualikan dari seluruh perhitungan kewajiban aktif keluarga.
     */
    public const STATUS_DIKECUALIKAN = ['tidak_aktif', 'dibatalkan'];

    /**
     * Query dasar tagihan aktif untuk daftar ID murid (mendukung kolom murid_id maupun peserta_didik_id).
     *
     * @param  array<int, int>  $anakIds
     */
    public function queryTagihanAktifAnak(array $anakIds): Builder
    {
        return TagihanPembayaran::query()
            ->where(function (Builder $q) use ($anakIds) {
                $q->whereIn('murid_id', $anakIds)
                    ->orWhereIn('peserta_didik_id', $anakIds);
            })
            ->whereNotIn('status', self::STATUS_DIKECUALIKAN);
    }

    /**
     * Hitung sisa tagihan efektif yang akurat untuk satu pos tagihan.
     * Menjamin tagihan berstatus lunas atau sudah terbayar penuh selalu bernilai 0.0 (bukan nominal penuh).
     */
    public static function hitungSisaEfektif(TagihanPembayaran $tagihan): float
    {
        if (in_array($tagihan->status, ['lunas', 'tidak_aktif', 'dibatalkan'], true)) {
            return 0.0;
        }

        $nominal = (float) ($tagihan->nominal_tagihan ?? 0);
        $terbayar = (float) ($tagihan->total_terbayar ?? 0);

        return max(0.0, $nominal - $terbayar);
    }

    /**
     * Hitung ringkasan statistik finansial tagihan keluarga secara seragam lintas Dashboard & Halaman Tagihan.
     *
     * @param  array<int, int>  $anakIds
     * @return array{
     *     total_kewajiban: float,
     *     total_terbayar: float,
     *     total_belum_dibayar: float,
     *     total_tunggakan_berjalan: float,
     *     menunggu_konfirmasi: int,
     *     total_ditolak: int,
     *     total_lunas: int,
     *     jumlah_belum_lunas: int,
     *     jumlah_anak_ditangguhkan: int,
     *     daftar_anak_ditangguhkan: \Illuminate\Support\Collection<int, Murid>
     * }
     */
    public function ringkasanKeluarga(array $anakIds): array
    {
        if (empty($anakIds)) {
            return [
                'total_kewajiban' => 0.0,
                'total_terbayar' => 0.0,
                'total_belum_dibayar' => 0.0,
                'total_tunggakan_berjalan' => 0.0,
                'menunggu_konfirmasi' => 0,
                'total_ditolak' => 0,
                'total_lunas' => 0,
                'jumlah_belum_lunas' => 0,
                'jumlah_anak_ditangguhkan' => 0,
                'daftar_anak_ditangguhkan' => collect(),
            ];
        }

        $hariIni = now()->toDateString();

        $agregat = $this->queryTagihanAktifAnak($anakIds)
            ->selectRaw("
                COALESCE(SUM(nominal_tagihan), 0) as total_kewajiban,
                COALESCE(SUM(total_terbayar), 0) as total_terbayar,
                COALESCE(SUM(CASE WHEN status NOT IN ('lunas', 'tidak_aktif', 'dibatalkan') AND tanggal_jatuh_tempo < ? AND nominal_tagihan > total_terbayar THEN nominal_tagihan - total_terbayar ELSE 0 END), 0) as total_tunggakan_berjalan,
                SUM(CASE WHEN status = 'lunas' THEN 1 ELSE 0 END) as total_lunas,
                SUM(CASE WHEN status = 'ditolak' THEN 1 ELSE 0 END) as total_ditolak,
                SUM(CASE WHEN status IN ('belum_dibayar', 'dicicil', 'menunggu_konfirmasi', 'ditolak') THEN 1 ELSE 0 END) as jumlah_belum_lunas
            ", [$hariIni])
            ->first();

        $totalKewajiban = (float) ($agregat->total_kewajiban ?? 0);
        $totalTerbayar = (float) ($agregat->total_terbayar ?? 0);
        $totalBelumDibayar = max(0.0, $totalKewajiban - $totalTerbayar);
        $totalTunggakanBerjalan = (float) ($agregat->total_tunggakan_berjalan ?? 0);

        $menungguKonfirmasi = TagihanRiwayatPembayaran::whereHas('tagihan', function (Builder $q) use ($anakIds) {
            $q->where(function (Builder $sub) use ($anakIds) {
                $sub->whereIn('murid_id', $anakIds)->orWhereIn('peserta_didik_id', $anakIds);
            })->whereNotIn('status', self::STATUS_DIKECUALIKAN);
        })
            ->where('status', 'menunggu_konfirmasi')
            ->count();

        $riwayatDitolak = TagihanRiwayatPembayaran::whereHas('tagihan', function (Builder $q) use ($anakIds) {
            $q->where(function (Builder $sub) use ($anakIds) {
                $sub->whereIn('murid_id', $anakIds)->orWhereIn('peserta_didik_id', $anakIds);
            })->whereNotIn('status', array_merge(self::STATUS_DIKECUALIKAN, ['lunas']));
        })
            ->where('status', 'ditolak')
            ->count();

        $daftarAnakDitangguhkan = Murid::with('paketPenangguhan')
            ->whereIn('id', $anakIds)
            ->where('is_ditangguhkan_tagihan', true)
            ->get()
            ->filter(fn (Murid $m): bool => $m->sedangDitangguhkanTagihan())
            ->values();

        return [
            'total_kewajiban' => $totalKewajiban,
            'total_terbayar' => $totalTerbayar,
            'total_belum_dibayar' => $totalBelumDibayar,
            'total_tunggakan_berjalan' => $totalTunggakanBerjalan,
            'menunggu_konfirmasi' => $menungguKonfirmasi,
            'total_ditolak' => max((int) ($agregat->total_ditolak ?? 0), $riwayatDitolak),
            'total_lunas' => (int) ($agregat->total_lunas ?? 0),
            'jumlah_belum_lunas' => (int) ($agregat->jumlah_belum_lunas ?? 0),
            'jumlah_anak_ditangguhkan' => $daftarAnakDitangguhkan->count(),
            'daftar_anak_ditangguhkan' => $daftarAnakDitangguhkan,
        ];
    }
}
