<?php

declare(strict_types=1);

namespace App\Services\Keuangan;

use App\Models\AkunKeuangan;
use App\Models\BospBundelTahunan;
use App\Models\JurnalDetail;
use App\Models\KeuanganTransaksiKas;
use App\Models\Murid;
use App\Models\PenggajianTutor;
use App\Models\TagihanPembayaran;
use App\Models\TagihanRiwayatPembayaran;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Single Source of Truth (SSOT) ringkasan dan agregasi data keuangan SIMPIKAT.
 * Digunakan seragam oleh Dashboard Admin, Modul Keuangan Admin, dan Portal Eksekutif Kepala Sekolah
 * agar tidak terjadi perbedaan angka saldo kas, piutang, penerimaan, pengeluaran, maupun tren bulanan.
 */
class LayananRingkasanKeuangan
{
    /**
     * Cek apakah suatu akun COA termasuk akun Kas & Bank likuid (1101-1104 / kas dan bank non-piutang).
     */
    public static function adalahAkunKasAtauBank(AkunKeuangan $akun): bool
    {
        if ($akun->kategori !== 'aset') {
            return false;
        }

        $kode = trim((string) $akun->kode_akun);
        $nama = strtolower((string) $akun->nama_akun);

        if (str_contains($nama, 'piutang') || $kode === '1105') {
            return false;
        }

        return str_starts_with($kode, '11')
            || str_contains($nama, 'kas')
            || str_contains($nama, 'bank');
    }

    /**
     * Ambil daftar seluruh akun COA dengan eager subquery aggregation (bebas N+1 query).
     *
     * @return Collection<int, AkunKeuangan>
     */
    public function ambilDaftarAkunDenganSaldo(): Collection
    {
        return AkunKeuangan::withSum('jurnalDetail as total_debit', 'debit')
            ->withSum('jurnalDetail as total_kredit', 'kredit')
            ->orderBy('kode_akun')
            ->get();
    }

    /**
     * Hitung ringkasan keuangan eksekutif terpadu (Kas & Bank, COA, Kas Harian, Tagihan, Penggajian, BOSP).
     *
     * @return array<string, mixed>
     */
    public function ringkasanEksekutif(?int $tahun = null, ?int $bulan = null): array
    {
        $tahun = $tahun ?? (int) date('Y');
        $daftarAkun = $this->ambilDaftarAkunDenganSaldo();

        // 1. Pisahkan Kas & Bank likuid vs Piutang vs Aset Tetap
        $akunKasBank = $daftarAkun->filter(fn (AkunKeuangan $a): bool => self::adalahAkunKasAtauBank($a));
        $akunPiutang = $daftarAkun->filter(function (AkunKeuangan $a): bool {
            return $a->kategori === 'aset' && (
                trim((string) $a->kode_akun) === '1105'
                || str_contains(strtolower((string) $a->nama_akun), 'piutang')
            );
        });
        $akunAsetTetap = $daftarAkun->filter(function (AkunKeuangan $a) use ($akunKasBank, $akunPiutang): bool {
            return $a->kategori === 'aset'
                && ! $akunKasBank->contains('id', $a->id)
                && ! $akunPiutang->contains('id', $a->id);
        });

        $saldoKasBank = (float) $akunKasBank->sum(fn (AkunKeuangan $a): float => (float) $a->saldo_akhir);
        $akunKasTunai = $akunKasBank->firstWhere('kode_akun', '1101');
        $saldoKasTunai = $akunKasTunai ? (float) $akunKasTunai->saldo_akhir : 0.0;
        $saldoBank = $saldoKasBank - $saldoKasTunai;
        $totalPiutangCoa = (float) $akunPiutang->sum(fn (AkunKeuangan $a): float => (float) $a->saldo_akhir);
        $totalAsetTetap = (float) $akunAsetTetap->sum(fn (AkunKeuangan $a): float => (float) $a->saldo_akhir);
        $totalAsetKeseluruhan = (float) $daftarAkun->where('kategori', 'aset')->sum(fn (AkunKeuangan $a): float => (float) $a->saldo_akhir);
        $totalKewajiban = (float) $daftarAkun->where('kategori', 'kewajiban')->sum(fn (AkunKeuangan $a): float => (float) $a->saldo_akhir);
        $totalPendapatan = (float) $daftarAkun->where('kategori', 'pendapatan')->sum(fn (AkunKeuangan $a): float => (float) $a->saldo_akhir);
        $totalBeban = (float) $daftarAkun->where('kategori', 'beban')->sum(fn (AkunKeuangan $a): float => (float) $a->saldo_akhir);
        $surplusDefisit = $totalPendapatan - $totalBeban;

        // 2. Statistik Kas Harian Operasional (KeuanganTransaksiKas)
        $kasQuery = KeuanganTransaksiKas::whereYear('tanggal', $tahun);
        if ($bulan !== null && $bulan >= 1 && $bulan <= 12) {
            $kasQuery->whereMonth('tanggal', $bulan);
        }

        $statKas = (clone $kasQuery)->selectRaw("
            SUM(CASE WHEN jenis = 'masuk' THEN nominal ELSE 0 END) as total_masuk,
            SUM(CASE WHEN jenis = 'keluar' THEN nominal ELSE 0 END) as total_keluar,
            SUM(CASE WHEN jenis = 'masuk' THEN 1 ELSE 0 END) as count_masuk,
            SUM(CASE WHEN jenis = 'keluar' THEN 1 ELSE 0 END) as count_keluar
        ")->first();

        $kasHarianMasuk = (float) ($statKas->total_masuk ?? 0);
        $kasHarianKeluar = (float) ($statKas->total_keluar ?? 0);
        $kasHarianSaldo = $kasHarianMasuk - $kasHarianKeluar;

        // 3. Arus Kas Tahun Berjalan (Seluruh Akun Kas & Bank 1101-1104) + Tren 12 Bulan
        $kasMasukBulanan = array_fill(1, 12, 0);
        $kasKeluarBulanan = array_fill(1, 12, 0);
        $kasBankIds = $akunKasBank->pluck('id')->all();

        $kasMasukTahunIni = 0.0;
        $kasKeluarTahunIni = 0.0;

        if (! empty($kasBankIds)) {
            $mutasiBulanan = JurnalDetail::select(
                DB::raw('MONTH(jurnal_transaksi.tanggal) as bulan'),
                DB::raw('SUM(jurnal_detail.debit) as total_debit'),
                DB::raw('SUM(jurnal_detail.kredit) as total_kredit')
            )
                ->join('jurnal_transaksi', 'jurnal_detail.jurnal_transaksi_id', '=', 'jurnal_transaksi.id')
                ->whereIn('jurnal_detail.akun_keuangan_id', $kasBankIds)
                ->whereYear('jurnal_transaksi.tanggal', $tahun)
                ->groupBy('bulan')
                ->get();

            foreach ($mutasiBulanan as $row) {
                $b = (int) $row->bulan;
                if ($b >= 1 && $b <= 12) {
                    $kasMasukBulanan[$b] = (int) round((float) $row->total_debit);
                    $kasKeluarBulanan[$b] = (int) round((float) $row->total_kredit);
                }
            }

            $kasMasukTahunIni = (float) array_sum($kasMasukBulanan);
            $kasKeluarTahunIni = (float) array_sum($kasKeluarBulanan);
        }

        // Fallback konsisten dari Kas Harian jika jurnal kas belum terbentuk namun kas harian ada
        if ($kasMasukTahunIni == 0.0 && $kasKeluarTahunIni == 0.0 && ($kasHarianMasuk > 0 || $kasHarianKeluar > 0)) {
            $trenHarian = KeuanganTransaksiKas::select(
                DB::raw('MONTH(tanggal) as bulan'),
                DB::raw("SUM(CASE WHEN jenis = 'masuk' THEN nominal ELSE 0 END) as total_masuk"),
                DB::raw("SUM(CASE WHEN jenis = 'keluar' THEN nominal ELSE 0 END) as total_keluar")
            )
                ->whereYear('tanggal', $tahun)
                ->groupBy('bulan')
                ->get();

            foreach ($trenHarian as $row) {
                $b = (int) $row->bulan;
                if ($b >= 1 && $b <= 12) {
                    $kasMasukBulanan[$b] = (int) round((float) $row->total_masuk);
                    $kasKeluarBulanan[$b] = (int) round((float) $row->total_keluar);
                }
            }

            $kasMasukTahunIni = (float) array_sum($kasMasukBulanan);
            $kasKeluarTahunIni = (float) array_sum($kasKeluarBulanan);
        }

        // 4. Ringkasan Tagihan Murid / SPP
        $hariIni = now()->toDateString();
        $statTagihan = TagihanPembayaran::whereNotIn('status', ['tidak_aktif', 'dibatalkan'])
            ->selectRaw("
                COUNT(*) as total_tagihan,
                COALESCE(SUM(nominal_tagihan), 0) as total_kewajiban,
                COALESCE(SUM(total_terbayar), 0) as total_terbayar,
                COALESCE(SUM(CASE WHEN status NOT IN ('lunas', 'tidak_aktif', 'dibatalkan') AND tanggal_jatuh_tempo < ? AND nominal_tagihan > total_terbayar THEN nominal_tagihan - total_terbayar ELSE 0 END), 0) as total_tunggakan_berjalan,
                SUM(CASE WHEN status = 'menunggu_konfirmasi' THEN 1 ELSE 0 END) as count_menunggu,
                SUM(CASE WHEN status IN ('belum_dibayar', 'dicicil', 'menunggu_konfirmasi') THEN 1 ELSE 0 END) as count_belum_lunas,
                SUM(CASE WHEN status = 'lunas' THEN 1 ELSE 0 END) as count_lunas
            ", [$hariIni])->first();

        $tagihanTotalKewajiban = (float) ($statTagihan->total_kewajiban ?? 0);
        $tagihanTotalTerbayar = (float) ($statTagihan->total_terbayar ?? 0);
        $tagihanTotalPiutang = max(0.0, $tagihanTotalKewajiban - $tagihanTotalTerbayar);
        $tagihanTunggakanBerjalan = (float) ($statTagihan->total_tunggakan_berjalan ?? 0);
        $tagihanMenungguVerifikasi = TagihanRiwayatPembayaran::where('status', 'menunggu_konfirmasi')->count();
        $muridDitangguhkanTagihan = Murid::where('is_ditangguhkan_tagihan', true)
            ->where(function ($q) use ($hariIni) {
                $q->whereNull('dispensasi_hingga')->orWhereDate('dispensasi_hingga', '<', $hariIni);
            })
            ->count();

        // 5. Ringkasan Penggajian Tutor
        $payrollMenungguKepsek = PenggajianTutor::menungguPersetujuanKepsek()->count();
        $payrollPerluRevisi = PenggajianTutor::perluRevisiKepsek()->count();
        $payrollDisetujuiTahun = PenggajianTutor::where('periode_tahun', $tahun)
            ->whereIn('status', ['disetujui', 'dibayarkan'])
            ->count();
        $payrollNominalTahun = (float) PenggajianTutor::where('periode_tahun', $tahun)
            ->whereIn('status', ['disetujui', 'dibayarkan'])
            ->sum('grand_total_diterima');

        // 6. Ringkasan Bundel LPJ BOSP
        $bospTotalBundel = BospBundelTahunan::count();
        $bospDisahkan = BospBundelTahunan::where('status_pengesahan_kepsek', 'disahkan')->count();
        $bospMenunggu = BospBundelTahunan::where(function ($q) {
            $q->whereNull('status_pengesahan_kepsek')
                ->orWhere('status_pengesahan_kepsek', 'menunggu');
        })->count();

        return [
            'tahun' => $tahun,
            'bulan' => $bulan,
            'daftar_akun' => $daftarAkun,
            'akun_kas_bank' => $akunKasBank->values(),
            'saldo_kas_bank' => $saldoKasBank,
            'saldo_kas_tunai' => $saldoKasTunai,
            'saldo_bank' => $saldoBank,
            'total_piutang_coa' => $totalPiutangCoa,
            'total_aset_tetap' => $totalAsetTetap,
            'total_aset_keseluruhan' => $totalAsetKeseluruhan,
            'total_kewajiban' => $totalKewajiban,
            'total_pendapatan' => $totalPendapatan,
            'total_beban' => $totalBeban,
            'surplus_defisit' => $surplusDefisit,
            'kas_harian_masuk' => $kasHarianMasuk,
            'kas_harian_keluar' => $kasHarianKeluar,
            'kas_harian_saldo' => $kasHarianSaldo,
            'jumlah_trx_masuk' => (int) ($statKas->count_masuk ?? 0),
            'jumlah_trx_keluar' => (int) ($statKas->count_keluar ?? 0),
            'kas_masuk_tahun_ini' => $kasMasukTahunIni,
            'kas_keluar_tahun_ini' => $kasKeluarTahunIni,
            'kas_masuk_bulanan' => $kasMasukBulanan,
            'kas_keluar_bulanan' => $kasKeluarBulanan,
            'tagihan' => [
                'total_count' => (int) ($statTagihan->total_tagihan ?? 0),
                'total_kewajiban' => $tagihanTotalKewajiban,
                'total_terbayar' => $tagihanTotalTerbayar,
                'total_piutang' => $tagihanTotalPiutang,
                'total_tunggakan_berjalan' => $tagihanTunggakanBerjalan,
                'menunggu_konfirmasi' => (int) ($statTagihan->count_menunggu ?? 0),
                'antrean_verifikasi_bukti' => $tagihanMenungguVerifikasi,
                'belum_lunas' => (int) ($statTagihan->count_belum_lunas ?? 0),
                'lunas' => (int) ($statTagihan->count_lunas ?? 0),
                'murid_ditangguhkan' => $muridDitangguhkanTagihan,
            ],
            'murid_ditangguhkan_tagihan' => $muridDitangguhkanTagihan,
            'tagihan_menunggu_verifikasi' => $tagihanMenungguVerifikasi,
            'penggajian' => [
                'menunggu_kepsek' => $payrollMenungguKepsek,
                'perlu_revisi' => $payrollPerluRevisi,
                'disetujui_tahun_ini' => $payrollDisetujuiTahun,
                'nominal_tahun_ini' => $payrollNominalTahun,
            ],
            'bosp' => [
                'total_bundel' => $bospTotalBundel,
                'disahkan' => $bospDisahkan,
                'menunggu' => $bospMenunggu,
            ],
        ];
    }
}
