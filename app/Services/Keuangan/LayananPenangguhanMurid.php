<?php

declare(strict_types=1);

namespace App\Services\Keuangan;

use App\Models\LogAudit;
use App\Models\Murid;
use App\Models\Pengguna;
use App\Models\TagihanPaketTahunan;
use App\Notifications\NotifikasiSistem;
use Carbon\Carbon;
use Carbon\CarbonInterface;

/**
 * Layanan Evaluasi Penangguhan Otomatis Murid akibat tunggakan tagihan (Opsi 1A & SPP 1 Semester).
 *
 * Aturan Bisnis Deterministik:
 * 1. Tagihan Semester (skema angsuran maksimal 3 bulan: 50% - 25% - 25%):
 *    - Selama bulan 1 dan bulan 2, kekurangan otomatis ditumpuk ke bulan berikutnya.
 *    - Apabila melewati tanggal jatuh tempo Angsuran Bulan ke-3 dan Tagihan Semester belum lunas 100%
 *      (sisa_kewajiban > 0), akun murid otomatis ditangguhkan sampai sisa tagihan semester dilunasi.
 * 2. Tagihan SPP Bulanan (skema 6 bulan per semester):
 *    - Apabila periode 1 semester (6 bulan) telah berakhir (hari ini > tanggal_akhir_semester) dan
 *      murid belum membayar sama sekali (total_terbayar <= 0), akun murid otomatis ditangguhkan
 *      dan pulih segera setelah ada pembayaran terverifikasi.
 * 3. Murid dalam masa dispensasi aktif (dispensasi_hingga >= hari ini) tidak ditangguhkan.
 */
class LayananPenangguhanMurid
{
    /**
     * Cek apakah sebuah paket Tagihan Semester (3 bulan) atau Tagihan SPP (6 bulan) memicu penangguhan.
     */
    public function apakahPaketMemicuPenangguhan(TagihanPaketTahunan $paket, ?CarbonInterface $tanggalAcuan = null): bool
    {
        if (! $paket->isPaketSemester() || $paket->status_paket === 'batal') {
            return false;
        }

        $totalKewajiban = (float) $paket->total_kewajiban;
        $totalTerbayar = (float) $paket->total_terbayar;
        $sisaKewajiban = max(0.0, round($totalKewajiban - $totalTerbayar, 2));

        if ($totalKewajiban <= 0.0 || $sisaKewajiban <= 0.0) {
            return false;
        }

        $hariIni = ($tanggalAcuan ? Carbon::parse($tanggalAcuan) : now())->startOfDay();

        // KASUS 1: Tagihan Semester (angsuran maks. 3 bulan: 50% / 25% / 25%) - Opsi 1A
        // Ditangguhkan jika melewati jatuh tempo angsuran ke-3 dan masih ada sisa kewajiban > 0.
        if ($paket->isTagihanSemester()) {
            $posAktif = $paket->relationLoaded('posTagihan')
                ? $paket->posTagihan->filter(fn ($p) => ! in_array($p->status, ['tidak_aktif', 'dibatalkan'], true))
                : $paket->posTagihan()->whereNotIn('status', ['tidak_aktif', 'dibatalkan'])->get(['id', 'tanggal_jatuh_tempo', 'status']);

            $jatuhTempoTerakhir = $posAktif->isNotEmpty() ? $posAktif->max('tanggal_jatuh_tempo') : null;
            if ($jatuhTempoTerakhir) {
                return $hariIni->gt(Carbon::parse($jatuhTempoTerakhir)->startOfDay());
            }

            if ($paket->tanggal_akhir_semester) {
                return $hariIni->gt($paket->tanggal_akhir_semester->copy()->startOfDay());
            }

            return false;
        }

        // KASUS 2: Tagihan SPP (6 bulan per semester) - Opsi A Eksisting
        // Ditangguhkan jika 1 semester penuh berakhir dan total_terbayar <= 0.
        if ($totalTerbayar > 0.0) {
            return false;
        }

        if ($paket->tanggal_akhir_semester) {
            return $hariIni->gt($paket->tanggal_akhir_semester->copy()->startOfDay());
        }

        $posAktif = $paket->relationLoaded('posTagihan')
            ? $paket->posTagihan->filter(fn ($p) => ! in_array($p->status, ['tidak_aktif', 'dibatalkan'], true))
            : $paket->posTagihan()->whereNotIn('status', ['tidak_aktif', 'dibatalkan'])->get(['id', 'tanggal_jatuh_tempo', 'status']);

        if ($posAktif->isEmpty()) {
            return false;
        }

        $jatuhTempoTerakhir = $posAktif->max('tanggal_jatuh_tempo');
        if (! $jatuhTempoTerakhir) {
            return false;
        }

        return $hariIni->gt(Carbon::parse($jatuhTempoTerakhir)->startOfDay());
    }

    /**
     * Evaluasi status penangguhan seorang murid dan (opsional) perbarui ke database.
     *
     * @return array{
     *     ditangguhkan: bool,
     *     berubah: bool,
     *     transisi: string,
     *     alasan: string|null,
     *     paket_pemicu: TagihanPaketTahunan|null
     * }
     */
    public function evaluasiMurid(
        Murid $murid,
        ?CarbonInterface $tanggalAcuan = null,
        bool $simpan = true,
        ?Pengguna $aktor = null
    ): array {
        $hariIni = ($tanggalAcuan ? Carbon::parse($tanggalAcuan) : now())->startOfDay();
        $sebelumnyaDitangguhkan = (bool) $murid->is_ditangguhkan_tagihan;

        // Jika murid sedang dalam masa dispensasi aktif, akses tidak ditangguhkan
        if ($murid->sedangDispensasiTagihan($hariIni)) {
            $berubah = $sebelumnyaDitangguhkan;
            if ($simpan && $berubah) {
                $murid->update([
                    'is_ditangguhkan_tagihan' => false,
                    'ditangguhkan_pada' => null,
                    'alasan_penangguhan' => null,
                    'paket_penangguhan_id' => null,
                ]);
            }

            return [
                'ditangguhkan' => false,
                'berubah' => $berubah,
                'transisi' => $berubah ? 'dipulihkan_dispensasi' : 'tetap_aktif',
                'alasan' => null,
                'paket_pemicu' => null,
            ];
        }

        $daftarPaketSemester = TagihanPaketTahunan::with(['tahunAjaran', 'posTagihan'])
            ->where(function ($q) use ($murid) {
                $q->where('murid_id', $murid->id)->orWhere('peserta_didik_id', $murid->id);
            })
            ->whereIn('tipe_paket', ['semester', 'spp'])
            ->where('status_paket', '!=', 'batal')
            ->orderBy('tanggal_akhir_semester')
            ->orderBy('id')
            ->get();

        $paketPemicu = $daftarPaketSemester->first(
            fn (TagihanPaketTahunan $p): bool => $this->apakahPaketMemicuPenangguhan($p, $hariIni)
        );

        $harusTangguh = $paketPemicu !== null;
        $alasanBaru = null;
        if ($paketPemicu) {
            if ($paketPemicu->isTagihanSemester()) {
                $sisaFmt = number_format(max(0.0, (float) $paketPemicu->total_kewajiban - (float) $paketPemicu->total_terbayar), 0, ',', '.');
                $jtAkhir = $paketPemicu->posTagihan->whereNotIn('status', ['tidak_aktif', 'dibatalkan'])->max('tanggal_jatuh_tempo');
                $tglBatasStr = $jtAkhir ? Carbon::parse($jtAkhir)->translatedFormat('d F Y') : ($paketPemicu->tanggal_akhir_semester?->translatedFormat('d F Y') ?? '-');
                $alasanBaru = "Angsuran {$paketPemicu->label_semester} (No. {$paketPemicu->nomor_surat}, skema 3 bulan 50/25/25) masih memiliki sisa Rp {$sisaFmt} hingga melewati jatuh tempo angsuran ke-3 ({$tglBatasStr}).";
            } else {
                $alasanBaru = 'Belum terdapat pembayaran pada '.$paketPemicu->label_semester.' (No. '.$paketPemicu->nomor_surat.') hingga melewati batas akhir semester ('.($paketPemicu->tanggal_akhir_semester?->translatedFormat('d F Y') ?? '-').').';
            }
        }

        $berubah = $harusTangguh !== $sebelumnyaDitangguhkan;
        $transisi = 'tidak_berubah';

        if ($simpan) {
            if ($harusTangguh && (! $sebelumnyaDitangguhkan || (int) $murid->paket_penangguhan_id !== (int) $paketPemicu->id)) {
                $murid->update([
                    'is_ditangguhkan_tagihan' => true,
                    'ditangguhkan_pada' => $murid->ditangguhkan_pada ?? now(),
                    'alasan_penangguhan' => $alasanBaru,
                    'paket_penangguhan_id' => $paketPemicu->id,
                ]);

                if ($berubah) {
                    $transisi = 'baru_ditangguhkan';
                    $this->catatAuditDanNotifikasi($murid, true, (string) $alasanBaru, $aktor);
                }
            } elseif (! $harusTangguh && $sebelumnyaDitangguhkan) {
                $murid->update([
                    'is_ditangguhkan_tagihan' => false,
                    'ditangguhkan_pada' => null,
                    'alasan_penangguhan' => null,
                    'paket_penangguhan_id' => null,
                ]);

                $transisi = 'dipulihkan';
                $this->catatAuditDanNotifikasi(
                    $murid,
                    false,
                    'Pembayaran tagihan semester telah diverifikasi. Akses akun belajar murid diaktifkan kembali secara otomatis.',
                    $aktor
                );
            }
        }

        return [
            'ditangguhkan' => $harusTangguh,
            'berubah' => $berubah,
            'transisi' => $transisi,
            'alasan' => $alasanBaru,
            'paket_pemicu' => $paketPemicu,
        ];
    }

    /**
     * Evaluasi massal seluruh murid aktif yang memiliki paket semester atau sedang ditangguhkan.
     *
     * @return array{dievaluasi: int, baru_ditangguhkan: int, dipulihkan: int, total_ditangguhkan: int}
     */
    public function evaluasiSemuaMuridAktif(?CarbonInterface $tanggalAcuan = null, ?Pengguna $aktor = null): array
    {
        $muridIdsPaket = TagihanPaketTahunan::whereIn('tipe_paket', ['semester', 'spp'])
            ->where('status_paket', '!=', 'batal')
            ->pluck('murid_id')
            ->filter()
            ->unique()
            ->all();

        $daftarMurid = Murid::where(function ($q) use ($muridIdsPaket) {
            $q->whereIn('id', $muridIdsPaket)
                ->orWhere('is_ditangguhkan_tagihan', true);
        })->get();

        $baruDitangguhkan = 0;
        $dipulihkan = 0;

        foreach ($daftarMurid as $murid) {
            $res = $this->evaluasiMurid($murid, $tanggalAcuan, true, $aktor);
            if ($res['transisi'] === 'baru_ditangguhkan') {
                $baruDitangguhkan++;
            } elseif ($res['transisi'] === 'dipulihkan' || $res['transisi'] === 'dipulihkan_dispensasi') {
                $dipulihkan++;
            }
        }

        $totalDitangguhkan = Murid::where('is_ditangguhkan_tagihan', true)->count();

        return [
            'dievaluasi' => $daftarMurid->count(),
            'baru_ditangguhkan' => $baruDitangguhkan,
            'dipulihkan' => $dipulihkan,
            'total_ditangguhkan' => $totalDitangguhkan,
        ];
    }

    /**
     * Berikan dispensasi kelonggaran sementara agar murid dapat kembali mengakses portal selama tenggang waktu.
     */
    public function berikanDispensasi(Murid $murid, CarbonInterface $hingga, string $catatan, Pengguna $admin): Murid
    {
        $murid->update([
            'is_ditangguhkan_tagihan' => false,
            'ditangguhkan_pada' => null,
            'alasan_penangguhan' => null,
            'paket_penangguhan_id' => null,
            'dispensasi_hingga' => $hingga->toDateString(),
            'dispensasi_catatan' => $catatan,
            'dispensasi_oleh' => $admin->id,
        ]);

        try {
            LogAudit::catat(
                'dispensasi_tagihan_murid',
                "Admin {$admin->nama} memberikan dispensasi akses tagihan untuk murid {$murid->nama_lengkap} hingga {$hingga->translatedFormat('d F Y')}. Catatan: {$catatan}",
                $murid
            );
        } catch (\Throwable) {
        }

        $this->kirimNotifikasi($murid, 'Dispensasi Akses Belajar Aktif', "Tata Usaha memberikan kelonggaran akses belajar bagi Ananda {$murid->nama_lengkap} hingga {$hingga->translatedFormat('d F Y')}. Catatan: {$catatan}");

        return $murid->fresh();
    }

    /**
     * Cabut dispensasi dan langsung evaluasi ulang status penangguhan murid.
     */
    public function cabutDispensasi(Murid $murid, Pengguna $admin): array
    {
        $murid->update([
            'dispensasi_hingga' => null,
            'dispensasi_catatan' => null,
            'dispensasi_oleh' => null,
        ]);

        try {
            LogAudit::catat(
                'cabut_dispensasi_tagihan_murid',
                "Admin {$admin->nama} mencabut dispensasi tagihan untuk murid {$murid->nama_lengkap}.",
                $murid
            );
        } catch (\Throwable) {
        }

        return $this->evaluasiMurid($murid->fresh(), null, true, $admin);
    }

    /**
     * Catat log audit dan kirim notifikasi saat terjadi perubahan status penangguhan.
     */
    protected function catatAuditDanNotifikasi(Murid $murid, bool $ditangguhkan, string $pesan, ?Pengguna $aktor = null): void
    {
        try {
            LogAudit::catat(
                $ditangguhkan ? 'penangguhan_murid_tagihan' : 'pemulihan_murid_tagihan',
                ($ditangguhkan ? 'Penangguhan otomatis akun murid ' : 'Pemulihan otomatis akun murid ')."{$murid->nama_lengkap}: {$pesan}",
                $murid
            );
        } catch (\Throwable) {
        }

        $judul = $ditangguhkan
            ? "Akses Akun {$murid->nama_lengkap} Ditangguhkan (Tunggakan 1 Semester)"
            : "Akses Akun {$murid->nama_lengkap} Kembali Aktif";

        $this->kirimNotifikasi($murid, $judul, $pesan);
    }

    protected function kirimNotifikasi(Murid $murid, string $judul, string $pesan): void
    {
        try {
            if ($murid->wali_id) {
                hapus_cache_badge_orang_tua((int) $murid->wali_id);
                $wali = Pengguna::find($murid->wali_id);
                $wali?->notify(new NotifikasiSistem(
                    judul: $judul,
                    pesan: $pesan,
                    tautan: route('orangtua.tagihan.index', ['anak_id' => $murid->id]),
                    kategori: 'keuangan'
                ));
            }
            if ($murid->pengguna_id) {
                $akunMurid = Pengguna::find($murid->pengguna_id);
                $akunMurid?->notify(new NotifikasiSistem(
                    judul: $judul,
                    pesan: $pesan,
                    tautan: route('murid.dashboard'),
                    kategori: 'keuangan'
                ));
            }
        } catch (\Throwable) {
        }
    }
}
