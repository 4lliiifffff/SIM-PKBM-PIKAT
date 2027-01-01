<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\KeuanganKantongKas;
use App\Models\KeuanganKategoriLabel;
use App\Models\KeuanganTransaksiKas;
use App\Models\PenggajianTutor;
use App\Models\PenggajianTutorDetail;
use App\Models\Pengguna;
use App\Models\RaporAkademik;
use App\Models\Rombel;
use App\Models\SkPenggajianItem;
use App\Models\SkPenggajianTutor;
use Database\Seeders\SkPenggajianTutorSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PenggajianTutorService
{
    /**
     * Buat atau ambil draf penggajian tutor untuk periode tertentu berdasarkan SK aktif.
     */
    public function getOrCreateDrafPayroll(Pengguna $tutor, int $bulan, int $tahun): PenggajianTutor
    {
        $skAktif = SkPenggajianTutor::getSkAktif() ?? SkPenggajianTutor::latest('id')->first();
        if (! $skAktif) {
            // Otomatis inisialisasi SK Default dari Seeder jika database belum memiliki SK
            try {
                (new SkPenggajianTutorSeeder)->run();
                $skAktif = SkPenggajianTutor::getSkAktif() ?? SkPenggajianTutor::latest('id')->first();
            } catch (\Throwable $e) {
                Log::warning('Gagal auto-seed SK Penggajian: '.$e->getMessage());
            }
        }

        if (! $skAktif) {
            throw new \RuntimeException('Belum ada data SK Tarif Penggajian Kepala Sekolah yang terdaftar. Silakan tambahkan SK terlebih dahulu pada menu Master Tarif SK.');
        }

        $payroll = PenggajianTutor::firstOrCreate(
            [
                'tutor_id' => $tutor->id,
                'periode_bulan' => $bulan,
                'periode_tahun' => $tahun,
            ],
            [
                'sk_penggajian_tutor_id' => $skAktif->id,
                'total_honor_tutorial' => 0,
                'total_honor_tambahan' => 0,
                'total_potongan' => 0,
                'grand_total_diterima' => 0,
                'status' => 'draf',
            ]
        );

        if ($payroll->wasRecentlyCreated) {
            $this->autoGeneratePoinRapor($payroll);
        }

        return $payroll;
    }

    /**
     * Hitung otomatis Poin 6: Penyusunan e-Rapor berdasarkan jumlah murid rombel binaan.
     */
    public function autoGeneratePoinRapor(PenggajianTutor $payroll): void
    {
        $tutor = $payroll->tutor;
        $skItem = SkPenggajianItem::where('sk_penggajian_tutor_id', $payroll->sk_penggajian_tutor_id)
            ->where('kode_item', 'PENYUSUNAN_RAPOR')
            ->first();

        $tarifPerMurid = $skItem ? (float) $skItem->nominal_tarif : 50000.0;

        // Cari rombel yang diwalikan atau diajar oleh tutor
        $rombelIds = Rombel::where('tutor_id', $tutor->id)->pluck('id');
        $jumlahMurid = RaporAkademik::whereIn('rombel_id', $rombelIds)
            ->where('is_terbit', true)
            ->distinct('murid_id')
            ->count('murid_id');

        // Hapus rincian poin rapor lama jika ada dari sumber sistem_rapor
        $payroll->details()->where('jenis_kegiatan', 'rapor')->where('sumber_data', 'sistem_rapor')->delete();

        if ($jumlahMurid > 0) {
            $subtotal = $jumlahMurid * $tarifPerMurid;

            PenggajianTutorDetail::create([
                'penggajian_tutor_id' => $payroll->id,
                'sk_penggajian_item_id' => $skItem?->id,
                'tanggal_kegiatan' => now()->toDateString(),
                'jenis_kegiatan' => 'rapor',
                'deskripsi' => "Penyusunan e-Rapor ({$jumlahMurid} Murid)",
                'volume' => $jumlahMurid,
                'tarif_satuan' => $tarifPerMurid,
                'subtotal' => $subtotal,
                'tipe_nilai' => 'penambah',
                'sumber_data' => 'sistem_rapor',
            ]);
        }

        $payroll->hitungUlangTotal();
        $payroll->refresh();
    }

    /**
     * Proses impor data kehadiran mengajar tutor dari array hasil parse presensi-pikat-v2.
     * Hanya memproses Poin 1 (Komunitas) dan Poin 2 (Distance Learning).
     *
     * @param  array  $daftarSesiMengajar  Array of ['tanggal', 'jenis', 'durasi_menit', 'is_abk', 'keterangan', 'jumlah_rombel']
     */
    public function importDurasiMengajarPresensi(PenggajianTutor $payroll, array $daftarSesiMengajar): void
    {
        // Hapus data lama hasil import presensi (baik sesi mengajar maupun rapat/lembur)
        $payroll->details()->where('sumber_data', 'import_presensi')->delete();

        $skItems = SkPenggajianItem::where('sk_penggajian_tutor_id', $payroll->sk_penggajian_tutor_id)->get();

        foreach ($daftarSesiMengajar as $sesi) {
            $jenis = strtolower(trim((string) ($sesi['jenis'] ?? 'komunitas')));
            $durasi = (int) ($sesi['durasi_menit'] ?? 120);
            $isAbk = (bool) ($sesi['is_abk'] ?? false);
            $tanggal = $sesi['tanggal'] ?? now()->toDateString();
            $jumlahRombel = max(1, (int) ($sesi['jumlah_rombel'] ?? 1));
            $kategoriNama = ! empty($sesi['kategori_nama']) ? trim((string) $sesi['kategori_nama']) : null;
            $nominalHonorPresensi = (isset($sesi['nominal_honor']) && is_numeric($sesi['nominal_honor']) && (float) $sesi['nominal_honor'] > 0)
                ? (float) $sesi['nominal_honor']
                : null;

            $matchedItem = null;
            $volume = 1;
            $tarif = 0.0;
            $deskripsi = 'Tutorial Mengajar';
            $jenisKegiatan = 'tutorial';

            // 1. Identifikasi Sesi Rapat / Lembur / Tugas Tambahan dari Presensi Pikat
            if (in_array($jenis, ['rapat', 'lembur', 'tugas_tambahan'], true)) {
                $matchedItem = $skItems->firstWhere('kode_item', 'RAPAT_KOORDINASI')
                    ?? $skItems->firstWhere('kode_item', 'TUGAS_TAMBAHAN');
                $jenisKegiatan = in_array($jenis, ['rapat', 'lembur'], true) ? 'rapat' : 'tugas_tambahan';
                $deskripsi = $kategoriNama ?: ($matchedItem?->nama_layanan ?? 'Kehadiran Rapat Koordinasi / Lembur');
                $durasi = $durasi ?: 120;
            } elseif ($jenis === 'komunitas') {
                if ($isAbk) {
                    $matchedItem = $skItems->firstWhere('kode_item', 'KOM_2JAM_ABK');
                    $deskripsi = 'Tutorial Komunitas ABK (2 Jam)';
                } elseif (! empty($sesi['is_flat_pertemuan']) && $skItems->firstWhere('kode_item', 'KOM_FLAT')) {
                    $matchedItem = $skItems->firstWhere('kode_item', 'KOM_FLAT');
                    $deskripsi = 'Tutorial Komunitas Flat (Bebas Waktu & Jumlah Murid)';
                } elseif ($durasi >= 180) {
                    $matchedItem = $skItems->firstWhere('kode_item', 'KOM_3JAM');
                    $deskripsi = 'Tutorial Komunitas (3 Jam)';
                } else {
                    $matchedItem = $skItems->firstWhere('kode_item', 'KOM_2JAM');
                    $deskripsi = 'Tutorial Komunitas (2 Jam)';
                }
            } elseif ($jenis === 'gabungan_komunitas') {
                $matchedItem = $skItems->firstWhere('kode_item', 'KOM_GABUNGAN');
                $volume = $jumlahRombel;
                $deskripsi = "Tutorial Gabungan Komunitas ({$jumlahRombel} Rombel)";
            } elseif (in_array($jenis, ['distance_learning', 'dl'])) {
                if ($isAbk) {
                    $matchedItem = $skItems->firstWhere('kode_item', 'DL_1_5JAM_ABK');
                    $deskripsi = 'Tutorial Distance Learning ABK (1,5 Jam)';
                } else {
                    $matchedItem = $skItems->firstWhere('kode_item', 'DL_1_5JAM');
                    $deskripsi = 'Tutorial Distance Learning (1,5 Jam)';
                }
            }

            // Prioritaskan nominal honor terhitung langsung dari sistem presensi (mendukung Flat Pertemuan, Rapat Sesi, dsb.)
            if ($nominalHonorPresensi !== null) {
                $tarif = $nominalHonorPresensi;
                $volume = 1;
                if (! empty($kategoriNama)) {
                    $deskripsi = $kategoriNama;
                }
            } else {
                if ($matchedItem) {
                    $tarif = (float) $matchedItem->nominal_tarif;
                } else {
                    $tarif = ($durasi >= 120) ? 75000.0 : 50000.0;
                }
            }

            $subtotal = $volume * $tarif;

            PenggajianTutorDetail::create([
                'penggajian_tutor_id' => $payroll->id,
                'sk_penggajian_item_id' => $matchedItem?->id,
                'tanggal_kegiatan' => $tanggal,
                'jenis_kegiatan' => $jenisKegiatan,
                'deskripsi' => $deskripsi.(! empty($sesi['keterangan']) ? " - {$sesi['keterangan']}" : ''),
                'durasi_menit' => $durasi,
                'is_abk' => $isAbk,
                'jumlah_rombel' => $jumlahRombel,
                'volume' => $volume,
                'tarif_satuan' => $tarif,
                'subtotal' => $subtotal,
                'tipe_nilai' => 'penambah',
                'sumber_data' => 'import_presensi',
            ]);
        }

        $payroll->hitungUlangTotal();
        $payroll->refresh();
    }

    /**
     * Tambahkan komponen upah fleksibel / dinamis manual (Asesmen, Rapat, Outing, Kasus Khusus, Tunjangan, Potongan).
     */
    public function tambahItemManual(
        PenggajianTutor $payroll,
        string $jenisKegiatan,
        string $deskripsi,
        int $volume,
        float $tarifSatuan,
        string $tipeNilai = 'penambah',
        ?int $skItemId = null,
        ?string $tanggal = null
    ): PenggajianTutorDetail {
        $subtotal = $volume * $tarifSatuan;

        $detail = PenggajianTutorDetail::create([
            'penggajian_tutor_id' => $payroll->id,
            'sk_penggajian_item_id' => $skItemId,
            'tanggal_kegiatan' => $tanggal ?? now()->toDateString(),
            'jenis_kegiatan' => $jenisKegiatan,
            'deskripsi' => $deskripsi,
            'volume' => $volume,
            'tarif_satuan' => $tarifSatuan,
            'subtotal' => $subtotal,
            'tipe_nilai' => $tipeNilai,
            'sumber_data' => 'input_manual',
        ]);

        $payroll->hitungUlangTotal();

        return $detail;
    }

    /**
     * Finalisasi & Setujui Payroll: Kunci status dan otomatis membukukan ke Pengeluaran Kas Keuangan SIMPIKAT.
     */
    public function finalisasiDanBukuKas(PenggajianTutor $payroll, Pengguna $approver, ?string $catatan = null, ?int $kantongKasId = null): void
    {
        DB::transaction(function () use ($payroll, $approver, $catatan, $kantongKasId) {
            // Kunci baris dengan lockForUpdate untuk mencegah race condition / double-disbursement
            $payroll = PenggajianTutor::where('id', $payroll->id)->lockForUpdate()->firstOrFail();

            if ($payroll->status !== 'draf') {
                throw new \RuntimeException('Penggajian untuk tutor ini sudah disetujui atau diproses sebelumnya.');
            }

            $payroll->hitungUlangTotal();

            // 1. Cari kategori label "Honorarium Tutor" / "Honorarium Tutor Pengajar"
            $kategoriLabel = KeuanganKategoriLabel::where('nama_label', 'like', '%Honorarium Tutor%')->first()
                ?? KeuanganKategoriLabel::where('nama_label', 'like', '%Honorarium%')->first()
                ?? KeuanganKategoriLabel::where('jenis', 'keluar')->first();

            $nomorTrx = KeuanganTransaksiKas::generateNomorTransaksi('keluar');
            $tglBayar = now()->toDateString();

            $kantongKas = $kantongKasId
                ? KeuanganKantongKas::find($kantongKasId)
                : (KeuanganKantongKas::where('kode', 'bank_bni')->where('is_aktif', true)->first() ?? KeuanganKantongKas::ambilDefault());

            // 2. Buat Transaksi Pengeluaran Kas di SIMPIKAT
            $transaksiKas = KeuanganTransaksiKas::create([
                'nomor_transaksi' => $nomorTrx,
                'tanggal' => $tglBayar,
                'jenis' => 'keluar',
                'kantong_kas_id' => $kantongKas?->id,
                'nama_kantong_kas' => $kantongKas?->nama,
                'jenis_mutasi' => 'operasional',
                'kategori_label_id' => $kategoriLabel?->id,
                'label_kategori' => $kategoriLabel?->nama_label ?? 'Honorarium Tutor',
                'nominal' => $payroll->grand_total_diterima,
                'nama_pihak' => $payroll->tutor->nama,
                'keterangan' => "Pembayaran Honorarium Tutor {$payroll->tutor->nama} Periode {$payroll->nama_periode}",
                'created_by' => $approver->id,
            ]);

            // Sinkronisasi otomatis ke Jurnal Umum Double-Entry akuntansi
            $transaksiKas->sinkronkanJurnal('payroll_tutor');

            // 3. Update Status Payroll menjadi Disetujui/Dibayarkan
            $payroll->update([
                'status' => 'disetujui',
                'tanggal_bayar' => $tglBayar,
                'nomor_transaksi_kas' => $nomorTrx,
                'catatan_admin' => $catatan,
                'disetujui_oleh' => $approver->id,
            ]);

            Log::info("[Payroll SIMPIKAT] Gaji tutor ID {$payroll->tutor_id} disetujui. TRX: {$nomorTrx}, Nominal: Rp {$payroll->grand_total_diterima}");
        });
    }

    /**
     * Alias kompatibilitas untuk persetujuan langsung dari Dashboard Kepala Sekolah.
     */
    public function setujuiDanCatatKas(PenggajianTutor $payroll, int $approverId, ?string $catatan = null): void
    {
        $approver = Pengguna::findOrFail($approverId);
        $this->finalisasiDanBukuKas($payroll, $approver, $catatan);
    }
}
