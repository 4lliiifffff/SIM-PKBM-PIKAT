<?php

declare(strict_types=1);

namespace App\Services\Keuangan;

use App\Models\KeuanganKantongKas;
use App\Models\KeuanganKategoriLabel;
use App\Models\KeuanganTransaksiKas;
use App\Models\LogAudit;
use App\Models\Pengguna;
use App\Models\TagihanAlokasiPembayaran;
use App\Models\TagihanEntitasTujuan;
use App\Models\TagihanPaketTahunan;
use App\Models\TagihanPembayaran;
use App\Models\TagihanRiwayatPembayaran;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PelunasanTagihanService
{
    public function __construct(
        protected ?LayananTagihanSemester $layananSemester = null,
        protected ?LayananPenangguhanMurid $layananPenangguhan = null,
    ) {
        $this->layananSemester ??= app(LayananTagihanSemester::class);
        $this->layananPenangguhan ??= app(LayananPenangguhanMurid::class);
    }

    /**
     * Resolusi kantong sumber dana kas/bank (pilihan eksplisit admin -> tautan entitas rekening -> default kas).
     */
    protected function resolusiKantongKas(?int $kantongInputId, ?TagihanEntitasTujuan $entitas): ?KeuanganKantongKas
    {
        if ($kantongInputId) {
            $pilihan = KeuanganKantongKas::find($kantongInputId);
            if ($pilihan) {
                return $pilihan;
            }
        }

        if ($entitas?->kantong_kas_id) {
            $dariEntitas = KeuanganKantongKas::find($entitas->kantong_kas_id);
            if ($dariEntitas) {
                return $dariEntitas;
            }
        }

        if ($entitas && $entitas->masuk_kas_sekolah) {
            $tersinkron = KeuanganKantongKas::sinkronkanDariEntitasTagihan($entitas);
            if ($tersinkron) {
                return $tersinkron;
            }
        }

        if ($entitas && ! empty($entitas->nama_bank)) {
            $cocokBank = KeuanganKantongKas::where('is_aktif', true)
                ->where('nama_bank', 'like', '%'.$entitas->nama_bank.'%')
                ->first();
            if ($cocokBank) {
                return $cocokBank;
            }
        }

        return KeuanganKantongKas::ambilDefault();
    }

    /**
     * Ajukan pembayaran / cicilan baru oleh orang tua.
     * Mendukung pembayaran lintas bulan / kelebihan bayar (FIFO Waterfall) hingga total sisa aktif
     * pada murid dan rekening entitas tujuan yang sama (Opsi A).
     *
     * @throws Exception
     */
    public function ajukanCicilan(TagihanPembayaran $tagihan, array $payload, Pengguna $wali): TagihanRiwayatPembayaran
    {
        $nominalBayar = round((float) $payload['nominal_dibayar'], 2);

        return DB::transaction(function () use ($tagihan, $payload, $wali, $nominalBayar) {
            // Kunci baris tagihan agar pengecekan sisa tidak dapat dilompati oleh pengajuan paralel
            $tagihan = TagihanPembayaran::where('id', $tagihan->id)->lockForUpdate()->firstOrFail();

            if ($tagihan->status === 'lunas') {
                throw new Exception('Tagihan ini sudah berstatus lunas.');
            }

            if ($nominalBayar <= 0) {
                throw new Exception('Nominal pembayaran harus lebih besar dari Rp 0.');
            }

            // Kunci seluruh kandidat FIFO pada murid & entitas rekening yang sama
            $kandidatFifo = $this->layananSemester->ambilKandidatPosFifo($tagihan, true);
            $sisaSatuPos = LayananRingkasanTagihanKeluarga::hitungSisaEfektif($tagihan);
            $totalSisaFifo = (float) $kandidatFifo->sum(
                fn (TagihanPembayaran $t): float => LayananRingkasanTagihanKeluarga::hitungSisaEfektif($t)
            );

            // Jika tagihan tunggal (bukan paket), batas maksimal adalah sisa satu pos tersebut
            $batasTotal = $tagihan->paket_tahunan_id ? $totalSisaFifo : $sisaSatuPos;

            if ($nominalBayar > $batasTotal + 0.001) {
                throw new Exception(
                    'Nominal pembayaran (Rp '.number_format($nominalBayar, 0, ',', '.').') melebihi total sisa kewajiban aktif pada rekening ini (Rp '.number_format($batasTotal, 0, ',', '.').').'
                );
            }

            // Pengajuan yang masih menunggu konfirmasi pada kandidat FIFO tetap memegang porsi sisa kewajiban
            $posIds = $tagihan->paket_tahunan_id
                ? $kandidatFifo->pluck('id')->all()
                : [$tagihan->id];

            $totalMenunggu = empty($posIds)
                ? 0.0
                : (float) TagihanRiwayatPembayaran::whereIn('tagihan_pembayaran_id', $posIds)
                    ->where('status', 'menunggu_konfirmasi')
                    ->sum('nominal_bayar');

            if ($nominalBayar + $totalMenunggu > $batasTotal + 0.001) {
                $sisaTersedia = max(0.0, round($batasTotal - $totalMenunggu, 2));

                throw new Exception(
                    'Masih ada pengajuan pembayaran menunggu konfirmasi sebesar Rp '.number_format($totalMenunggu, 0, ',', '.').'. Sisa maksimal nominal yang dapat diajukan adalah Rp '.number_format($sisaTersedia, 0, ',', '.').'.'
                );
            }

            $simulasi = $this->layananSemester->simulasiAlokasiFifo(
                $tagihan,
                $nominalBayar,
                isset($payload['tanggal_bayar']) ? \Carbon\Carbon::parse((string) $payload['tanggal_bayar']) : now(),
                $kandidatFifo
            );
            $isLintasBulan = $simulasi['jumlah_bulan_terdampak'] > 1;

            $urutanCicilan = $tagihan->riwayatPembayaran()->count() + 1;
            $nomorTransaksi = TagihanRiwayatPembayaran::generateNomorTransaksi();

            $riwayat = TagihanRiwayatPembayaran::create([
                'nomor_transaksi_bayar' => $nomorTransaksi,
                'tagihan_pembayaran_id' => $tagihan->id,
                'paket_tahunan_id' => $tagihan->paket_tahunan_id,
                'cicilan_ke' => $urutanCicilan,
                'nominal_bayar' => $nominalBayar,
                'nominal_diajukan' => $nominalBayar,
                'is_lintas_bulan' => $isLintasBulan,
                'tanggal_bayar' => $payload['tanggal_bayar'] ?? now()->toDateString(),
                'bank_pengirim' => $payload['bank_pengirim'] ?? null,
                'nomor_rekening_pengirim' => $payload['nomor_rekening_pengirim'] ?? null,
                'nama_pengirim' => $payload['nama_pengirim'] ?? $wali->nama,
                'file_bukti_bayar' => $payload['file_bukti_bayar'],
                'catatan_pembayar' => $payload['catatan_pembayar'] ?? null,
                'status' => 'menunggu_konfirmasi',
                'created_by' => $wali->id,
            ]);

            // Perbarui data ringkasan di tagihan induk
            $tagihan->update([
                'nominal_dibayar' => $nominalBayar,
                'tanggal_bayar' => $payload['tanggal_bayar'] ?? now()->toDateString(),
                'bank_pengirim' => $payload['bank_pengirim'] ?? null,
                'nomor_rekening_pengirim' => $payload['nomor_rekening_pengirim'] ?? null,
                'file_bukti_bayar' => $payload['file_bukti_bayar'],
                'catatan_pembayar' => $payload['catatan_pembayar'] ?? null,
                'status' => 'menunggu_konfirmasi',
            ]);

            hapus_cache_badge_admin();
            hapus_cache_badge_orang_tua($wali->id);

            try {
                $namaMurid = $tagihan->murid?->nama_lengkap ?? 'Murid';
                $infoLintas = $isLintasBulan ? " (otomatis memotong {$simulasi['jumlah_bulan_terdampak']} bulan secara FIFO)" : '';
                $admins = Pengguna::where('peran', 'admin')->where('status', 'aktif')->get();
                foreach ($admins as $adminUser) {
                    $adminUser->notify(new \App\Notifications\NotifikasiSistem(
                        judul: 'Bukti Pembayaran Tagihan Baru: '.$namaMurid,
                        pesan: "{$wali->nama} mengirim bukti pembayaran untuk {$tagihan->judul_tagihan} sebesar Rp ".number_format($nominalBayar, 0, ',', '.')."{$infoLintas}.",
                        tautan: route('admin.keuangan.tagihan.index', ['tab' => 'antrean', 'status' => 'menunggu_konfirmasi']),
                        kategori: 'keuangan'
                    ));
                }
            } catch (\Throwable) {
            }

            return $riwayat;
        });
    }

    /**
     * Verifikasi dan setujui pembayaran angsuran / cicilan oleh Admin.
     * Mendukung penyesuaian nominal riil sesuai bukti transfer, alokasi otomatis FIFO lintas bulan,
     * 4 lapis mitigasi kelebihan bayar (batas +1 semester & zero selisih BKU, konfirmasi ganda
     * anti-typo/kelas akhir, pilihan mode perpanjang vs refund, dan pelacakan pemicu untuk rollback bersih),
     * pencatatan 1 baris BKU + Jurnal Umum, serta pemulihan otomatis murid tertangguhkan.
     *
     * @param  array{
     *     mode_kelebihan?: string,
     *     wajib_konfirmasi_ganda?: bool,
     *     konfirmasi_kelebihan?: bool,
     *     catatan_refund?: string|null
     * }  $opsiMitigasi
     *
     * @throws Exception
     */
    public function verifikasiCicilan(
        TagihanRiwayatPembayaran $riwayat,
        Pengguna $admin,
        ?string $catatanAdmin = null,
        ?float $nominalDikonfirmasi = null,
        array $opsiMitigasi = []
    ): TagihanRiwayatPembayaran {
        return DB::transaction(function () use ($riwayat, $admin, $catatanAdmin, $nominalDikonfirmasi, $opsiMitigasi) {
            // Kunci baris dengan lockForUpdate untuk mencegah race condition / double posting ke kas
            $riwayat = TagihanRiwayatPembayaran::where('id', $riwayat->id)->lockForUpdate()->firstOrFail();

            if ($riwayat->status === 'diterima') {
                throw new Exception('Pembayaran ini sudah disetujui sebelumnya.');
            }

            $tagihan = TagihanPembayaran::where('id', $riwayat->tagihan_pembayaran_id)->lockForUpdate()->firstOrFail();
            $murid = $tagihan->murid;
            $namaMurid = $murid ? $murid->nama_lengkap : 'Murid';
            $namaWali = $riwayat->nama_pengirim ?? ($murid && $murid->wali ? $murid->wali->nama : 'Orang Tua / Wali');

            $nominalDiajukan = $riwayat->nominal_diajukan !== null
                ? (float) $riwayat->nominal_diajukan
                : (float) $riwayat->nominal_bayar;
            $nominalSah = $nominalDikonfirmasi !== null
                ? round((float) $nominalDikonfirmasi, 2)
                : round((float) $riwayat->nominal_bayar, 2);

            if ($nominalSah <= 0) {
                throw new Exception('Nominal konfirmasi pembayaran harus lebih besar dari Rp 0.');
            }

            // Kunci seluruh kandidat FIFO pada murid & entitas rekening yang sama
            $kandidatFifo = $this->layananSemester->ambilKandidatPosFifo($tagihan, true);
            $totalSisaFifoAwal = (float) $kandidatFifo->sum(
                fn (TagihanPembayaran $t): float => LayananRingkasanTagihanKeluarga::hitungSisaEfektif($t)
            );

            $adaKelebihanDiAtasSisa = $nominalSah > $totalSisaFifoAwal + 0.001;
            $lompatanEkstrem = $nominalDiajukan > 0 && $nominalSah >= ($nominalDiajukan * 2);
            $isKelasAkhir = LayananTagihanSemester::deteksiTingkatAkhir($murid);

            $modeKelebihanInput = (string) ($opsiMitigasi['mode_kelebihan'] ?? 'perpanjang_periode');
            if (! in_array($modeKelebihanInput, ['perpanjang_periode', 'refund'], true)) {
                $modeKelebihanInput = 'perpanjang_periode';
            }
            // Tagihan Semester 3 Bulan (50/25/25) tidak dapat diperpanjang ke bulan ke-4; kelebihan diarahkan ke Refund
            if ($tagihan->paketTahunan && $tagihan->paketTahunan->isTagihanSemester()) {
                $modeKelebihanInput = 'refund';
            }

            $wajibKonfirmasiGanda = (bool) ($opsiMitigasi['wajib_konfirmasi_ganda'] ?? false);
            $sudahKonfirmasiGanda = (bool) ($opsiMitigasi['konfirmasi_kelebihan'] ?? false);
            $catatanRefundInput = trim((string) ($opsiMitigasi['catatan_refund'] ?? ''));

            // MITIGASI LAPIS 2: Konfirmasi ganda wajib apabila nominal melebihi sisa terbuka atau melonjak >= 2x
            if ($wajibKonfirmasiGanda && ($adaKelebihanDiAtasSisa || $lompatanEkstrem) && ! $sudahKonfirmasiGanda) {
                $alasanRisiko = [];
                if ($adaKelebihanDiAtasSisa) {
                    $alasanRisiko[] = 'nominal melebihi total sisa tagihan terbuka (Rp '.number_format($totalSisaFifoAwal, 0, ',', '.').')';
                }
                if ($lompatanEkstrem) {
                    $alasanRisiko[] = 'nominal melonjak 2x lipat atau lebih dari pengajuan awal (Rp '.number_format($nominalDiajukan, 0, ',', '.').')';
                }
                if ($isKelasAkhir && $adaKelebihanDiAtasSisa && $modeKelebihanInput === 'perpanjang_periode') {
                    $alasanRisiko[] = 'murid tercatat pada tingkat kelas akhir ('.($murid?->tingkat_kelas ?: 'Akhir').')';
                }

                throw new Exception(
                    'Verifikasi memerlukan konfirmasi ganda karena '.implode(' dan ', $alasanRisiko).'. Centang kotak persetujuan risiko kelebihan nominal pada modal sebelum menyetujui.'
                );
            }

            // MITIGASI LAPIS 1 & 3: Pisahkan penanganan kelebihan antara Perpanjang Periode (maks +1 semester) vs Refund
            $jumlahPosBaruOtomatis = 0;
            $modeKelebihanSimpan = null;
            $nominalRefund = 0.0;
            $statusRefund = null;
            $nominalUntukAlokasi = $nominalSah;
            $totalSisaFifo = $totalSisaFifoAwal;

            if ($adaKelebihanDiAtasSisa) {
                $kelebihanDana = round($nominalSah - $totalSisaFifoAwal, 2);

                if ($modeKelebihanInput === 'refund') {
                    if ($totalSisaFifoAwal <= 0.0) {
                        throw new Exception('Seluruh pos tagihan pada rekening ini sudah lunas. Pengembalian dana penuh harap diproses langsung di luar verifikasi tagihan.');
                    }
                    $modeKelebihanSimpan = 'refund';
                    $nominalRefund = $kelebihanDana;
                    $statusRefund = 'perlu_dikembalikan';
                    $nominalUntukAlokasi = $totalSisaFifoAwal;
                } else {
                    $modeKelebihanSimpan = 'perpanjang_periode';
                    $posTambahan = $this->layananSemester->terbitkanBulanBerikutnyaUntukKelebihan(
                        $tagihan,
                        $kelebihanDana,
                        $admin,
                        (int) $riwayat->id
                    );
                    $jumlahPosBaruOtomatis = $posTambahan->count();
                    $kandidatFifo = $kandidatFifo->concat($posTambahan)->values();
                    $totalSisaFifo = (float) $kandidatFifo->sum(
                        fn (TagihanPembayaran $t): float => LayananRingkasanTagihanKeluarga::hitungSisaEfektif($t)
                    );
                }
            }

            if ($totalSisaFifo <= 0.0) {
                throw new Exception('Seluruh pos tagihan pada rekening ini sudah berstatus lunas.');
            }

            // Jalankan perhitungan alokasi FIFO (Waterfall)
            $simulasi = $this->layananSemester->simulasiAlokasiFifo(
                $tagihan,
                $nominalUntukAlokasi,
                $riwayat->tanggal_bayar ?? now(),
                $kandidatFifo
            );

            if (empty($simulasi['alokasi'])) {
                throw new Exception('Tidak ditemukan pos tagihan terbuka untuk dialokasikan.');
            }

            // JAMINAN ZERO SELISIH BKU: Pastikan seluruh dana non-refund teralokasi 100% ke pos tagihan
            if (($simulasi['sisa_tidak_teralokasi'] ?? 0.0) > 0.01) {
                $sisaTakTeralokasi = number_format((float) $simulasi['sisa_tidak_teralokasi'], 0, ',', '.');

                throw new Exception(
                    "Masih terdapat sisa dana sebesar Rp {$sisaTakTeralokasi} yang tidak teralokasi ke pos tagihan. Gunakan mode 'Kembalikan Kelebihan Dana (Refund)' atau periksa kembali nominal agar saldo kas BKU tetap akurat 100%."
                );
            }

            // Catat audit penyesuaian nominal & mitigasi kelebihan bayar
            $catatanFinal = trim((string) ($catatanAdmin ?? ''));
            if (abs($nominalSah - $nominalDiajukan) >= 1.0) {
                $catatanPenyesuaian = 'Penyesuaian nominal sesuai bukti transfer: diajukan Rp '.number_format($nominalDiajukan, 0, ',', '.').' -> dikonfirmasi Rp '.number_format($nominalSah, 0, ',', '.').'.';
                $catatanFinal = $catatanFinal !== '' ? $catatanFinal.' | '.$catatanPenyesuaian : $catatanPenyesuaian;
            }
            if ($modeKelebihanSimpan === 'perpanjang_periode' && $jumlahPosBaruOtomatis > 0) {
                $catatanOtomatis = "Kelebihan nominal otomatis menerbitkan {$jumlahPosBaruOtomatis} pos bulan berikutnya (maks +1 semester) dan langsung memotong secara FIFO.";
                $catatanFinal = $catatanFinal !== '' ? $catatanFinal.' | '.$catatanOtomatis : $catatanOtomatis;
            } elseif ($modeKelebihanSimpan === 'refund' && $nominalRefund > 0) {
                $catatanOtomatis = 'Kelebihan dana sebesar Rp '.number_format($nominalRefund, 0, ',', '.').' dicatat untuk dikembalikan ke orang tua (Refund).';
                $catatanFinal = $catatanFinal !== '' ? $catatanFinal.' | '.$catatanOtomatis : $catatanOtomatis;
            }

            $daftarLabelBulan = collect($simulasi['alokasi'])
                ->map(fn (array $item): string => $item['periode_label'].' (Rp '.number_format($item['nominal_alokasi'], 0, ',', '.').')')
                ->implode(', ');

            $transaksiKasId = null;

            // Periksa apakah entitas tujuan bertanda masuk kas sekolah
            $entitas = $tagihan->entitasTujuan;
            $masukKas = $entitas ? (bool) $entitas->masuk_kas_sekolah : true;

            if ($masukKas) {
                // Tentukan Kategori Kas Pemasukan
                $kategoriId = $tagihan->kategori_label_id;
                $labelKategori = 'SPP / Iuran Murid';

                if ($kategoriId) {
                    $kategori = KeuanganKategoriLabel::find($kategoriId);
                    if ($kategori) {
                        $labelKategori = $kategori->nama_label;
                    }
                } else {
                    $kategoriDefault = KeuanganKategoriLabel::where('jenis', 'masuk')
                        ->where(function ($q) {
                            $q->where('nama_label', 'like', '%SPP%')
                                ->orWhere('nama_label', 'like', '%Iuran%')
                                ->orWhere('nama_label', 'like', '%Pendidikan%');
                        })
                        ->first();

                    if ($kategoriDefault) {
                        $kategoriId = $kategoriDefault->id;
                        $labelKategori = $kategoriDefault->nama_label;
                    }
                }

                $nomorTransaksiKas = KeuanganTransaksiKas::generateNomorTransaksi('masuk');
                $tanggalKas = $riwayat->tanggal_bayar ? $riwayat->tanggal_bayar->toDateString() : now()->toDateString();

                $jmlAlokasi = count($simulasi['alokasi']);
                if ($jmlAlokasi > 3) {
                    $awalPeriode = $simulasi['alokasi'][0]['periode_label'];
                    $akhirPeriode = $simulasi['alokasi'][$jmlAlokasi - 1]['periode_label'];
                    $keteranganKas = "Pembayaran Tagihan Lintas {$jmlAlokasi} Bulan ({$awalPeriode} s.d. {$akhirPeriode}) (#{$riwayat->nomor_transaksi_bayar}) - Murid: {$namaMurid}";
                } elseif ($jmlAlokasi > 1) {
                    $keteranganKas = "Pembayaran Tagihan Lintas Bulan (#{$riwayat->nomor_transaksi_bayar}) Alokasi: {$daftarLabelBulan} - Murid: {$namaMurid}";
                } else {
                    $keteranganKas = "Pembayaran Angsuran ke-{$riwayat->cicilan_ke} (#{$riwayat->nomor_transaksi_bayar}) Tagihan #{$tagihan->nomor_tagihan} - {$tagihan->judul_tagihan} (Murid: {$namaMurid})";
                }
                if ($nominalRefund > 0) {
                    $keteranganKas .= ' [Termasuk kelebihan Refund Rp '.number_format($nominalRefund, 0, ',', '.').']';
                }
                $keteranganKas = Str::limit($keteranganKas, 245);

                $kantongKas = $this->resolusiKantongKas(
                    ! empty($opsiMitigasi['kantong_kas_id']) ? (int) $opsiMitigasi['kantong_kas_id'] : null,
                    $entitas
                );

                $transaksiKas = KeuanganTransaksiKas::create([
                    'nomor_transaksi' => $nomorTransaksiKas,
                    'tanggal' => $tanggalKas,
                    'jenis' => 'masuk',
                    'kantong_kas_id' => $kantongKas?->id,
                    'nama_kantong_kas' => $kantongKas?->nama,
                    'jenis_mutasi' => 'operasional',
                    'kategori_label_id' => $kategoriId,
                    'label_kategori' => $labelKategori,
                    'nominal' => $nominalSah,
                    'keterangan' => $keteranganKas,
                    'nama_pihak' => "{$namaWali} (Wali dari {$namaMurid})",
                    'file_bukti' => $riwayat->file_bukti_bayar,
                    'created_by' => $admin->id,
                ]);

                // Sinkronisasi otomatis ke Jurnal Umum Double-Entry akuntansi (1 jurnal untuk total nominal riil)
                $transaksiKas->sinkronkanJurnal('tagihan_spp');

                $transaksiKasId = $transaksiKas->id;
            }

            // Perbarui data riwayat pembayaran cicilan
            $riwayat->update([
                'paket_tahunan_id' => $tagihan->paket_tahunan_id,
                'nominal_bayar' => $nominalSah,
                'nominal_diajukan' => $nominalDiajukan,
                'is_lintas_bulan' => count($simulasi['alokasi']) > 1,
                'mode_kelebihan' => $modeKelebihanSimpan,
                'nominal_kelebihan_refund' => $nominalRefund,
                'status_refund' => $statusRefund,
                'refund_pada' => null,
                'refund_oleh' => null,
                'refund_transaksi_kas_id' => null,
                'refund_catatan' => $nominalRefund > 0 && $catatanRefundInput !== '' ? $catatanRefundInput : null,
                'status' => 'diterima',
                'transaksi_kas_id' => $transaksiKasId,
                'dikonfirmasi_oleh' => $admin->id,
                'dikonfirmasi_pada' => now(),
                'catatan_admin' => $catatanFinal !== '' ? $catatanFinal : null,
            ]);

            // Simpan alokasi FIFO per pos bulan (hapus sisa lama jika merupakan persetujuan ulang)
            TagihanAlokasiPembayaran::where('riwayat_pembayaran_id', $riwayat->id)->delete();

            $posTerdampakIds = [$tagihan->id => $tagihan];
            $paketTerdampakIds = [];

            foreach ($simulasi['alokasi'] as $item) {
                TagihanAlokasiPembayaran::create([
                    'riwayat_pembayaran_id' => $riwayat->id,
                    'tagihan_pembayaran_id' => $item['tagihan_id'],
                    'nominal_dialokasikan' => $item['nominal_alokasi'],
                    'jenis_alokasi' => $item['jenis_alokasi'],
                    'urutan_alokasi' => $item['urutan_alokasi'],
                ]);

                $posModel = $item['tagihan'];
                $posTerdampakIds[$posModel->id] = $posModel;
                if ($posModel->paket_tahunan_id) {
                    $paketTerdampakIds[(int) $posModel->paket_tahunan_id] = (int) $posModel->paket_tahunan_id;
                }
            }

            if ($tagihan->paket_tahunan_id) {
                $paketTerdampakIds[(int) $tagihan->paket_tahunan_id] = (int) $tagihan->paket_tahunan_id;
            }

            // Catat verifikator & waktu konfirmasi pada setiap pos terdampak lalu rekalkulasi cicilan
            foreach ($posTerdampakIds as $posModel) {
                $updatePos = [
                    'dikonfirmasi_oleh' => $admin->id,
                    'dikonfirmasi_pada' => now(),
                ];
                if ($transaksiKasId) {
                    $updatePos['transaksi_kas_id'] = $transaksiKasId;
                }
                $posModel->update($updatePos);
                $posModel->rekalkulasiCicilan(false);
            }

            // Rekalkulasi seluruh paket semester/tahunan terdampak
            foreach ($paketTerdampakIds as $paketId) {
                $paketModel = TagihanPaketTahunan::find($paketId);
                $paketModel?->rekalkulasiTotal();
            }

            // Catat LogAudit bila terjadi mitigasi kelebihan (perpanjang otomatis atau refund)
            if ($modeKelebihanSimpan !== null) {
                try {
                    LogAudit::catat(
                        tindakan: $modeKelebihanSimpan === 'refund' ? 'verifikasi_kelebihan_refund' : 'verifikasi_kelebihan_perpanjang_periode',
                        modul: 'tagihan_keuangan',
                        targetId: (int) $riwayat->id,
                        lama: ['nominal_diajukan' => $nominalDiajukan, 'sisa_terbuka_awal' => $totalSisaFifoAwal],
                        baru: [
                            'nominal_dikonfirmasi' => $nominalSah,
                            'mode_kelebihan' => $modeKelebihanSimpan,
                            'pos_baru_otomatis' => $jumlahPosBaruOtomatis,
                            'nominal_kelebihan_refund' => $nominalRefund,
                            'murid_kelas_akhir' => $isKelasAkhir,
                        ]
                    );
                } catch (\Throwable) {
                }
            }

            // Evaluasi otomatis penangguhan murid (Auto-Unsuspend segera setelah kewajiban tertunggak dibayar)
            if ($murid) {
                $this->layananPenangguhan->evaluasiMurid($murid->fresh(), null, true, $admin);
            }

            $waliIdNotif = $tagihan->murid?->wali_id;
            hapus_cache_badge_admin();
            if ($waliIdNotif) {
                hapus_cache_badge_orang_tua((int) $waliIdNotif);
            }

            try {
                if ($waliIdNotif) {
                    $waliUser = Pengguna::find($waliIdNotif);
                    $ringkasAlokasi = count($simulasi['alokasi']) > 1
                        ? " Dana telah dialokasikan otomatis ke: {$daftarLabelBulan}."
                        : '';
                    $infoRefundNotif = $nominalRefund > 0
                        ? ' Kelebihan transfer sebesar Rp '.number_format($nominalRefund, 0, ',', '.').' tercatat untuk dikembalikan (Refund) oleh Tata Usaha.'
                        : '';
                    $waliUser?->notify(new \App\Notifications\NotifikasiSistem(
                        judul: 'Pembayaran Tagihan Diterima',
                        pesan: "Pembayaran sebesar Rp ".number_format($nominalSah, 0, ',', '.')." untuk {$namaMurid} telah diverifikasi sah oleh Tata Usaha.{$ringkasAlokasi}{$infoRefundNotif}",
                        tautan: route('orangtua.tagihan.index', ['anak_id' => $tagihan->murid_id]),
                        kategori: 'keuangan'
                    ));
                }
            } catch (\Throwable) {
            }

            return $riwayat->fresh(['alokasiPembayaran.tagihan']);
        });
    }

    /**
     * Catat pembayaran langsung oleh Admin (misal transfer/tunai di kantor TU) dan langsung verifikasi FIFO.
     *
     * @throws Exception
     */
    public function catatPembayaranLangsungAdmin(
        TagihanPembayaran $tagihan,
        array $payload,
        Pengguna $admin,
        array $opsiMitigasi = []
    ): TagihanRiwayatPembayaran {
        $nominalBayar = round((float) ($payload['nominal_dibayar'] ?? 0), 2);
        if ($nominalBayar <= 0) {
            throw new Exception('Nominal pembayaran harus lebih besar dari Rp 0.');
        }

        return DB::transaction(function () use ($tagihan, $payload, $admin, $nominalBayar, $opsiMitigasi) {
            $tagihan = TagihanPembayaran::where('id', $tagihan->id)->lockForUpdate()->firstOrFail();

            $urutanCicilan = $tagihan->riwayatPembayaran()->count() + 1;
            $nomorTransaksi = TagihanRiwayatPembayaran::generateNomorTransaksi();

            $riwayat = TagihanRiwayatPembayaran::create([
                'nomor_transaksi_bayar' => $nomorTransaksi,
                'tagihan_pembayaran_id' => $tagihan->id,
                'paket_tahunan_id' => $tagihan->paket_tahunan_id,
                'cicilan_ke' => $urutanCicilan,
                'nominal_bayar' => $nominalBayar,
                'nominal_diajukan' => $nominalBayar,
                'is_lintas_bulan' => false,
                'tanggal_bayar' => $payload['tanggal_bayar'] ?? now()->toDateString(),
                'bank_pengirim' => $payload['bank_pengirim'] ?? 'Tunai / Langsung TU',
                'nomor_rekening_pengirim' => $payload['nomor_rekening_pengirim'] ?? null,
                'nama_pengirim' => $payload['nama_pengirim'] ?? ($tagihan->murid?->wali?->nama ?? 'Orang Tua / Wali'),
                'file_bukti_bayar' => $payload['file_bukti_bayar'] ?? 'bukti_tagihan/manual_tu.jpg',
                'catatan_pembayar' => $payload['catatan_pembayar'] ?? 'Dicatat langsung oleh Admin Tata Usaha.',
                'status' => 'menunggu_konfirmasi',
                'created_by' => $admin->id,
            ]);

            return $this->verifikasiCicilan(
                $riwayat,
                $admin,
                $payload['catatan_admin'] ?? 'Pembayaran diterima dan diverifikasi langsung oleh Tata Usaha.',
                $nominalBayar,
                $opsiMitigasi
            );
        });
    }

    /**
     * Selesaikan pengembalian kelebihan dana (Refund) ke Orang Tua & catat kas keluar BKU agar saldo bersih klop.
     *
     * @throws Exception
     */
    public function selesaikanRefund(
        TagihanRiwayatPembayaran $riwayat,
        Pengguna $admin,
        ?string $catatanRefund = null,
        ?string $tanggalRefund = null,
        ?int $kantongKasId = null
    ): TagihanRiwayatPembayaran {
        return DB::transaction(function () use ($riwayat, $admin, $catatanRefund, $tanggalRefund, $kantongKasId) {
            $riwayat = TagihanRiwayatPembayaran::where('id', $riwayat->id)->lockForUpdate()->firstOrFail();

            if ($riwayat->status !== 'diterima') {
                throw new Exception('Pengembalian dana hanya dapat diselesaikan pada pembayaran berstatus diterima.');
            }

            $nominalRefund = round((float) ($riwayat->nominal_kelebihan_refund ?? 0), 2);
            if ($nominalRefund <= 0 || $riwayat->status_refund !== 'perlu_dikembalikan') {
                throw new Exception('Pembayaran ini tidak memiliki sisa kelebihan yang berstatus perlu dikembalikan.');
            }

            $tagihan = $riwayat->tagihan;
            $murid = $tagihan?->murid;
            $namaMurid = $murid ? $murid->nama_lengkap : 'Murid';
            $namaWali = $riwayat->nama_pengirim ?? ($murid && $murid->wali ? $murid->wali->nama : 'Orang Tua / Wali');
            $entitas = $tagihan?->entitasTujuan;
            $masukKas = $entitas ? (bool) $entitas->masuk_kas_sekolah : true;

            $kasRefundId = null;
            $catatanBersih = trim((string) ($catatanRefund ?? ''));
            $tglRefund = $tanggalRefund ?: now()->toDateString();

            if ($masukKas) {
                $kategoriKeluar = KeuanganKategoriLabel::where('jenis', 'keluar')
                    ->where(function ($q) {
                        $q->where('nama_label', 'like', '%Pengembalian%')
                            ->orWhere('nama_label', 'like', '%Refund%')
                            ->orWhere('nama_label', 'like', '%Lain%');
                    })
                    ->first();

                $keteranganRefund = "Pengembalian Kelebihan Bayar (Refund) #{$riwayat->nomor_transaksi_bayar} - Murid: {$namaMurid}";
                if ($catatanBersih !== '') {
                    $keteranganRefund .= " ({$catatanBersih})";
                }
                $keteranganRefund = Str::limit($keteranganRefund, 245);

                $kantongRefund = $this->resolusiKantongKas($kantongKasId, $entitas);

                $kasRefund = KeuanganTransaksiKas::create([
                    'nomor_transaksi' => KeuanganTransaksiKas::generateNomorTransaksi('keluar'),
                    'tanggal' => $tglRefund,
                    'jenis' => 'keluar',
                    'kantong_kas_id' => $kantongRefund?->id,
                    'nama_kantong_kas' => $kantongRefund?->nama,
                    'jenis_mutasi' => 'operasional',
                    'kategori_label_id' => $kategoriKeluar?->id,
                    'label_kategori' => 'Pengembalian Kelebihan Bayar (Refund)',
                    'nominal' => $nominalRefund,
                    'keterangan' => $keteranganRefund,
                    'nama_pihak' => "{$namaWali} (Wali dari {$namaMurid})",
                    'file_bukti' => null,
                    'created_by' => $admin->id,
                ]);

                $kasRefund->sinkronkanJurnal('refund_tagihan');
                $kasRefundId = $kasRefund->id;
            }

            $catatanSimpan = $catatanBersih !== ''
                ? $catatanBersih
                : ($riwayat->refund_catatan ?: 'Kelebihan pembayaran telah dikembalikan kepada orang tua / wali.');

            $riwayat->update([
                'status_refund' => 'sudah_dikembalikan',
                'refund_pada' => now(),
                'refund_oleh' => $admin->id,
                'refund_transaksi_kas_id' => $kasRefundId,
                'refund_catatan' => $catatanSimpan,
            ]);

            try {
                LogAudit::catat(
                    tindakan: 'selesaikan_refund_kelebihan_tagihan',
                    modul: 'tagihan_keuangan',
                    targetId: (int) $riwayat->id,
                    lama: ['status_refund' => 'perlu_dikembalikan'],
                    baru: [
                        'status_refund' => 'sudah_dikembalikan',
                        'nominal_kelebihan_refund' => $nominalRefund,
                        'refund_transaksi_kas_id' => $kasRefundId,
                        'refund_catatan' => $catatanSimpan,
                    ]
                );
            } catch (\Throwable) {
            }

            $waliIdNotif = $murid?->wali_id;
            hapus_cache_badge_admin();
            if ($waliIdNotif) {
                hapus_cache_badge_orang_tua((int) $waliIdNotif);
            }

            try {
                if ($waliIdNotif && $tagihan) {
                    $waliUser = Pengguna::find($waliIdNotif);
                    $waliUser?->notify(new \App\Notifications\NotifikasiSistem(
                        judul: 'Pengembalian Kelebihan Dana (Refund) Selesai',
                        pesan: 'Kelebihan pembayaran sebesar Rp '.number_format($nominalRefund, 0, ',', '.')." pada transaksi #{$riwayat->nomor_transaksi_bayar} untuk {$namaMurid} telah dikembalikan oleh Tata Usaha ({$catatanSimpan}).",
                        tautan: route('orangtua.tagihan.index', ['anak_id' => $tagihan->murid_id]),
                        kategori: 'keuangan'
                    ));
                }
            } catch (\Throwable) {
            }

            return $riwayat->fresh(['pemrosesRefund', 'transaksiKasRefund', 'alokasiPembayaran.tagihan']);
        });
    }

    /**
     * Tolak bukti pembayaran cicilan oleh Admin.
     */
    public function tolakCicilan(TagihanRiwayatPembayaran $riwayat, Pengguna $admin, string $alasanPenolakan): TagihanRiwayatPembayaran
    {
        return DB::transaction(function () use ($riwayat, $admin, $alasanPenolakan) {
            // Kunci baris dan pastikan hanya pengajuan menunggu konfirmasi yang boleh ditolak
            $riwayat = TagihanRiwayatPembayaran::where('id', $riwayat->id)->lockForUpdate()->firstOrFail();

            if ($riwayat->status === 'diterima') {
                throw new Exception('Pembayaran ini sudah disetujui. Gunakan pembatalan persetujuan agar jurnal kas ikut direversi.');
            }

            if ($riwayat->status !== 'menunggu_konfirmasi') {
                throw new Exception('Hanya pengajuan pembayaran yang berstatus menunggu konfirmasi yang dapat ditolak.');
            }

            $riwayat->update([
                'status' => 'ditolak',
                'catatan_admin' => $alasanPenolakan,
                'dikonfirmasi_oleh' => $admin->id,
                'dikonfirmasi_pada' => now(),
            ]);

            $tagihan = $riwayat->tagihan;
            $tagihan->rekalkulasiCicilan();

            $waliIdNotif = $tagihan->murid?->wali_id;
            hapus_cache_badge_admin();
            if ($waliIdNotif) {
                hapus_cache_badge_orang_tua((int) $waliIdNotif);
            }

            try {
                if ($waliIdNotif) {
                    $waliUser = Pengguna::find($waliIdNotif);
                    $waliUser?->notify(new \App\Notifications\NotifikasiSistem(
                        judul: 'Bukti Pembayaran Tagihan Ditolak',
                        pesan: "Bukti angsuran ke-{$riwayat->cicilan_ke} untuk {$tagihan->judul_tagihan} ditolak: {$alasanPenolakan}. Silakan unggah ulang bukti transfer yang sesuai.",
                        tautan: route('orangtua.tagihan.index', ['anak_id' => $tagihan->murid_id]),
                        kategori: 'keuangan'
                    ));
                }
            } catch (\Throwable) {
            }

            return $riwayat->fresh();
        });
    }

    /**
     * Batalkan persetujuan cicilan (Rollback seluruh alokasi FIFO lintas bulan & jurnal kas).
     *
     * @throws Exception
     */
    public function batalkanCicilan(TagihanRiwayatPembayaran $riwayat, Pengguna $admin, ?string $alasan = null): TagihanRiwayatPembayaran
    {
        return DB::transaction(function () use ($riwayat, $admin, $alasan) {
            $riwayat = TagihanRiwayatPembayaran::where('id', $riwayat->id)->lockForUpdate()->firstOrFail();

            if ($riwayat->status !== 'diterima') {
                throw new Exception('Hanya pembayaran yang berstatus diterima yang dapat dibatalkan.');
            }

            // Kumpulkan seluruh pos tagihan yang terdampak alokasi FIFO sebelum baris alokasi dihapus
            $posTerdampakIds = $riwayat->alokasiPembayaran()
                ->pluck('tagihan_pembayaran_id')
                ->push($riwayat->tagihan_pembayaran_id)
                ->filter()
                ->unique()
                ->values()
                ->all();

            // Hapus baris alokasi FIFO milik riwayat ini
            TagihanAlokasiPembayaran::where('riwayat_pembayaran_id', $riwayat->id)->delete();

            // Reversi kas keluar refund (jika sebelumnya sudah sempat diproses refund)
            if ($riwayat->refund_transaksi_kas_id) {
                $kasRefund = KeuanganTransaksiKas::find($riwayat->refund_transaksi_kas_id);
                if ($kasRefund) {
                    $kasRefund->hapusJurnalTerkait();
                    $kasRefund->delete();
                }
            }

            if ($riwayat->transaksi_kas_id) {
                $kas = KeuanganTransaksiKas::find($riwayat->transaksi_kas_id);
                if ($kas) {
                    $kas->hapusJurnalTerkait();
                    $kas->delete();
                }
            }

            // MITIGASI LAPIS 4: Bersihkan paket semester & pos mandiri otomatis yang lahir dari riwayat ini
            // apabila belum pernah disentuh oleh transaksi/pengajuan pembayaran lain
            $posDihapusIds = [];
            $paketDihapusIds = [];

            $paketOtomatisList = TagihanPaketTahunan::where('riwayat_pemicu_id', $riwayat->id)->get();
            foreach ($paketOtomatisList as $paketOto) {
                $posPaketIds = $paketOto->posTagihan()->pluck('id')->all();
                $adaTransaksiLainDiPaket = ! empty($posPaketIds) && (
                    TagihanAlokasiPembayaran::whereIn('tagihan_pembayaran_id', $posPaketIds)
                        ->where('riwayat_pembayaran_id', '!=', $riwayat->id)
                        ->exists()
                    || TagihanRiwayatPembayaran::whereIn('tagihan_pembayaran_id', $posPaketIds)
                        ->where('id', '!=', $riwayat->id)
                        ->whereIn('status', ['diterima', 'menunggu_konfirmasi'])
                        ->exists()
                );

                if (! $adaTransaksiLainDiPaket) {
                    if (! empty($posPaketIds)) {
                        TagihanPembayaran::whereIn('id', $posPaketIds)->delete();
                        $posDihapusIds = array_merge($posDihapusIds, $posPaketIds);
                    }
                    $paketDihapusIds[] = (int) $paketOto->id;
                    $paketOto->delete();
                }
            }

            $posMandiriOtomatis = TagihanPembayaran::where('riwayat_pemicu_id', $riwayat->id)
                ->whereNull('paket_tahunan_id')
                ->get();
            foreach ($posMandiriOtomatis as $posMandiri) {
                $adaTransaksiLainDiPos = TagihanAlokasiPembayaran::where('tagihan_pembayaran_id', $posMandiri->id)
                    ->where('riwayat_pembayaran_id', '!=', $riwayat->id)
                    ->exists()
                    || TagihanRiwayatPembayaran::where('tagihan_pembayaran_id', $posMandiri->id)
                        ->where('id', '!=', $riwayat->id)
                        ->whereIn('status', ['diterima', 'menunggu_konfirmasi'])
                        ->exists();

                if (! $adaTransaksiLainDiPos) {
                    $posDihapusIds[] = (int) $posMandiri->id;
                    $posMandiri->delete();
                }
            }

            $catatan = $alasan ? "Persetujuan dibatalkan: {$alasan}" : 'Persetujuan pembayaran dibatalkan oleh admin.';
            if (! empty($paketDihapusIds) || ! empty($posDihapusIds)) {
                $catatan .= ' (Paket/pos bulan otomatis dari kelebihan pembayaran ikut dibersihkan).';
            }

            $riwayat->update([
                'status' => 'menunggu_konfirmasi',
                'transaksi_kas_id' => null,
                'mode_kelebihan' => null,
                'nominal_kelebihan_refund' => 0,
                'status_refund' => null,
                'refund_pada' => null,
                'refund_oleh' => null,
                'refund_transaksi_kas_id' => null,
                'refund_catatan' => null,
                'dikonfirmasi_oleh' => $admin->id,
                'dikonfirmasi_pada' => now(),
                'catatan_admin' => $catatan,
            ]);

            $sisaPosTerdampakIds = array_values(array_diff($posTerdampakIds, $posDihapusIds));
            $posModels = ! empty($sisaPosTerdampakIds)
                ? TagihanPembayaran::whereIn('id', $sisaPosTerdampakIds)->lockForUpdate()->get()
                : collect();
            $paketIds = [];
            $murid = null;

            foreach ($posModels as $pos) {
                $pos->rekalkulasiCicilan(false);
                if ($pos->paket_tahunan_id && ! in_array((int) $pos->paket_tahunan_id, $paketDihapusIds, true)) {
                    $paketIds[(int) $pos->paket_tahunan_id] = (int) $pos->paket_tahunan_id;
                }
                if (! $murid && $pos->murid) {
                    $murid = $pos->murid;
                }
            }

            foreach ($paketIds as $paketId) {
                TagihanPaketTahunan::find($paketId)?->rekalkulasiTotal();
            }

            // Evaluasi ulang status penangguhan murid pasca-pembatalan
            if ($murid) {
                $this->layananPenangguhan->evaluasiMurid($murid->fresh(), null, true, $admin);
            }

            $tagihanInduk = $posModels->firstWhere('id', $riwayat->tagihan_pembayaran_id) ?? $riwayat->tagihan;
            $waliIdNotif = $tagihanInduk?->murid?->wali_id;
            hapus_cache_badge_admin();
            if ($waliIdNotif) {
                hapus_cache_badge_orang_tua((int) $waliIdNotif);
            }

            try {
                if ($waliIdNotif && $tagihanInduk) {
                    $waliUser = Pengguna::find($waliIdNotif);
                    $waliUser?->notify(new \App\Notifications\NotifikasiSistem(
                        judul: 'Verifikasi Pembayaran Dibatalkan',
                        pesan: "Persetujuan pembayaran (#{$riwayat->nomor_transaksi_bayar}) untuk {$tagihanInduk->judul_tagihan} dibatalkan oleh Tata Usaha ({$catatan}).",
                        tautan: route('orangtua.tagihan.index', ['anak_id' => $tagihanInduk->murid_id]),
                        kategori: 'keuangan'
                    ));
                }
            } catch (\Throwable) {
            }

            return $riwayat->fresh();
        });
    }

    /**
     * Konfirmasi pelunasan langsung (Backwards-compatibility dengan rute admin lama).
     *
     * @throws Exception
     */
    public function konfirmasiPelunasan(TagihanPembayaran $tagihan, Pengguna $admin, ?string $catatanAdmin = null): TagihanPembayaran
    {
        return DB::transaction(function () use ($tagihan, $admin, $catatanAdmin) {
            $tagihan = TagihanPembayaran::where('id', $tagihan->id)->lockForUpdate()->firstOrFail();

            if ($tagihan->status === 'lunas') {
                throw new Exception('Tagihan ini sudah berstatus lunas sebelumnya.');
            }

            $sisa = LayananRingkasanTagihanKeluarga::hitungSisaEfektif($tagihan);
            if ($sisa <= 0) {
                $sisa = (float) $tagihan->nominal_tagihan;
            }

            // Cari entri cicilan menunggu konfirmasi atau buat baru
            $riwayat = $tagihan->riwayatPembayaran()
                ->where('status', 'menunggu_konfirmasi')
                ->latest()
                ->first();

            if (! $riwayat) {
                $urutanCicilan = $tagihan->riwayatPembayaran()->count() + 1;
                $nomorTransaksi = TagihanRiwayatPembayaran::generateNomorTransaksi();
                $nominal = $tagihan->nominal_dibayar && $tagihan->nominal_dibayar > 0
                    ? min((float) $tagihan->nominal_dibayar, $sisa)
                    : $sisa;

                $riwayat = TagihanRiwayatPembayaran::create([
                    'nomor_transaksi_bayar' => $nomorTransaksi,
                    'tagihan_pembayaran_id' => $tagihan->id,
                    'paket_tahunan_id' => $tagihan->paket_tahunan_id,
                    'cicilan_ke' => $urutanCicilan,
                    'nominal_bayar' => $nominal,
                    'nominal_diajukan' => $nominal,
                    'is_lintas_bulan' => false,
                    'tanggal_bayar' => $tagihan->tanggal_bayar ?? now()->toDateString(),
                    'bank_pengirim' => $tagihan->bank_pengirim,
                    'nomor_rekening_pengirim' => $tagihan->nomor_rekening_pengirim,
                    'nama_pengirim' => $tagihan->murid?->wali?->nama,
                    'file_bukti_bayar' => $tagihan->file_bukti_bayar ?? 'bukti_tagihan/manual.jpg',
                    'catatan_pembayar' => $tagihan->catatan_pembayar,
                    'status' => 'menunggu_konfirmasi',
                    'created_by' => $tagihan->murid?->wali_id ?? $admin->id,
                ]);
            }

            $this->verifikasiCicilan($riwayat, $admin, $catatanAdmin);

            return $tagihan->fresh();
        });
    }

    /**
     * Tolak bukti pembayaran langsung (Backwards-compatibility).
     */
    public function tolakPembayaran(TagihanPembayaran $tagihan, Pengguna $admin, string $alasanPenolakan): TagihanPembayaran
    {
        return DB::transaction(function () use ($tagihan, $admin, $alasanPenolakan) {
            $riwayat = $tagihan->riwayatPembayaran()
                ->where('status', 'menunggu_konfirmasi')
                ->latest()
                ->first();

            if ($riwayat) {
                $this->tolakCicilan($riwayat, $admin, $alasanPenolakan);
            } else {
                $tagihan->update([
                    'status' => 'ditolak',
                    'catatan_admin' => $alasanPenolakan,
                    'dikonfirmasi_oleh' => $admin->id,
                    'dikonfirmasi_pada' => now(),
                ]);
            }

            return $tagihan->fresh();
        });
    }

    /**
     * Batalkan status pelunasan langsung (Backwards-compatibility).
     *
     * @throws Exception
     */
    public function batalkanPelunasan(TagihanPembayaran $tagihan, Pengguna $admin, ?string $alasan = null): TagihanPembayaran
    {
        return DB::transaction(function () use ($tagihan, $admin, $alasan) {
            // Cari riwayat diterima langsung di tagihan ini atau yang mengalokasi ke tagihan ini
            $riwayatTerakhir = $tagihan->riwayatPembayaran()
                ->where('status', 'diterima')
                ->latest()
                ->first();

            if (! $riwayatTerakhir) {
                $alokasiTerakhir = $tagihan->alokasiPembayaran()
                    ->whereHas('riwayatPembayaran', fn ($q) => $q->where('status', 'diterima'))
                    ->latest('id')
                    ->first();
                $riwayatTerakhir = $alokasiTerakhir?->riwayatPembayaran;
            }

            if ($riwayatTerakhir) {
                $this->batalkanCicilan($riwayatTerakhir, $admin, $alasan);
            } else {
                if ($tagihan->transaksi_kas_id) {
                    $kas = KeuanganTransaksiKas::find($tagihan->transaksi_kas_id);
                    if ($kas) {
                        $kas->hapusJurnalTerkait();
                        $kas->delete();
                    }
                }

                $tagihan->update([
                    'status' => 'menunggu_konfirmasi',
                    'transaksi_kas_id' => null,
                    'dikonfirmasi_oleh' => $admin->id,
                    'dikonfirmasi_pada' => now(),
                    'catatan_admin' => $alasan ? "Pelunasan dibatalkan: {$alasan}" : 'Pelunasan dibatalkan oleh admin.',
                ]);
            }

            return $tagihan->fresh();
        });
    }
}
