<?php

declare(strict_types=1);

namespace App\Services\Keuangan;

use App\Models\KeuanganKategoriLabel;
use App\Models\KeuanganTransaksiKas;
use App\Models\Pengguna;
use App\Models\TagihanPembayaran;
use App\Models\TagihanRiwayatPembayaran;
use Exception;
use Illuminate\Support\Facades\DB;

class PelunasanTagihanService
{
    /**
     * Ajukan pembayaran / cicilan baru oleh orang tua.
     *
     * @throws Exception
     */
    public function ajukanCicilan(TagihanPembayaran $tagihan, array $payload, Pengguna $wali): TagihanRiwayatPembayaran
    {
        $nominalBayar = (float) $payload['nominal_dibayar'];

        return DB::transaction(function () use ($tagihan, $payload, $wali, $nominalBayar) {
            // Kunci baris tagihan agar pengecekan sisa tidak dapat dilompati oleh pengajuan paralel
            $tagihan = TagihanPembayaran::where('id', $tagihan->id)->lockForUpdate()->firstOrFail();

            if ($tagihan->status === 'lunas') {
                throw new Exception('Tagihan ini sudah berstatus lunas.');
            }

            $sisaSaatIni = LayananRingkasanTagihanKeluarga::hitungSisaEfektif($tagihan);

            if ($nominalBayar <= 0) {
                throw new Exception('Nominal pembayaran harus lebih besar dari Rp 0.');
            }

            if ($nominalBayar > $sisaSaatIni) {
                throw new Exception('Nominal pembayaran (Rp '.number_format($nominalBayar, 0, ',', '.').') melebihi sisa kewajiban tagihan (Rp '.number_format($sisaSaatIni, 0, ',', '.').').');
            }

            // Pengajuan yang masih menunggu konfirmasi tetap memegang porsi sisa kewajiban
            $totalMenunggu = (float) $tagihan->riwayatPembayaran()
                ->where('status', 'menunggu_konfirmasi')
                ->sum('nominal_bayar');

            if ($nominalBayar + $totalMenunggu > $sisaSaatIni + 0.001) {
                $sisaTersedia = max(0.0, $sisaSaatIni - $totalMenunggu);

                throw new Exception('Masih ada pengajuan pembayaran menunggu konfirmasi sebesar Rp '.number_format($totalMenunggu, 0, ',', '.').'. Sisa nominal yang dapat diajukan adalah Rp '.number_format($sisaTersedia, 0, ',', '.').'.');
            }

            $urutanCicilan = $tagihan->riwayatPembayaran()->count() + 1;
            $nomorTransaksi = TagihanRiwayatPembayaran::generateNomorTransaksi();

            $riwayat = TagihanRiwayatPembayaran::create([
                'nomor_transaksi_bayar' => $nomorTransaksi,
                'tagihan_pembayaran_id' => $tagihan->id,
                'cicilan_ke' => $urutanCicilan,
                'nominal_bayar' => $nominalBayar,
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
                $admins = Pengguna::where('peran', 'admin')->where('status', 'aktif')->get();
                foreach ($admins as $adminUser) {
                    $adminUser->notify(new \App\Notifications\NotifikasiSistem(
                        judul: 'Bukti Pembayaran Tagihan Baru: '.$namaMurid,
                        pesan: "{$wali->nama} mengirim bukti angsuran ke-{$riwayat->cicilan_ke} untuk {$tagihan->judul_tagihan} sebesar Rp ".number_format($nominalBayar, 0, ',', '.').'.',
                        tautan: route('admin.keuangan.tagihan.index', ['status' => 'menunggu_konfirmasi']),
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
     *
     * @throws Exception
     */
    public function verifikasiCicilan(TagihanRiwayatPembayaran $riwayat, Pengguna $admin, ?string $catatanAdmin = null): TagihanRiwayatPembayaran
    {
        return DB::transaction(function () use ($riwayat, $admin, $catatanAdmin) {
            // Kunci baris dengan lockForUpdate untuk mencegah race condition / double posting ke kas
            $riwayat = TagihanRiwayatPembayaran::where('id', $riwayat->id)->lockForUpdate()->firstOrFail();

            if ($riwayat->status === 'diterima') {
                throw new Exception('Pembayaran ini sudah disetujui sebelumnya.');
            }

            $tagihan = TagihanPembayaran::where('id', $riwayat->tagihan_pembayaran_id)->lockForUpdate()->firstOrFail();
            $murid = $tagihan->murid;
            $namaMurid = $murid ? $murid->nama_lengkap : 'Murid';
            $namaWali = $riwayat->nama_pengirim ?? ($murid && $murid->wali ? $murid->wali->nama : 'Orang Tua / Wali');

            $transaksiKasId = null;

            // Periksa apakah entitas tujuan bertanda masuk kas sekolah
            $entitas = $tagihan?->entitasTujuan;
            $masukKas = $entitas ? $entitas->masuk_kas_sekolah : true;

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

                $transaksiKas = KeuanganTransaksiKas::create([
                    'nomor_transaksi' => $nomorTransaksiKas,
                    'tanggal' => $tanggalKas,
                    'jenis' => 'masuk',
                    'kategori_label_id' => $kategoriId,
                    'label_kategori' => $labelKategori,
                    'nominal' => (float) $riwayat->nominal_bayar,
                    'keterangan' => "Pembayaran Angsuran ke-{$riwayat->cicilan_ke} (#{$riwayat->nomor_transaksi_bayar}) Tagihan #{$tagihan->nomor_tagihan} - {$tagihan->judul_tagihan} (Murid: {$namaMurid})",
                    'nama_pihak' => "{$namaWali} (Wali dari {$namaMurid})",
                    'file_bukti' => $riwayat->file_bukti_bayar,
                    'created_by' => $admin->id,
                ]);

                // Sinkronisasi otomatis ke Jurnal Umum Double-Entry akuntansi
                $transaksiKas->sinkronkanJurnal('tagihan_spp');

                $transaksiKasId = $transaksiKas->id;
            }

            // Perbarui data riwayat pembayaran cicilan
            $riwayat->update([
                'status' => 'diterima',
                'transaksi_kas_id' => $transaksiKasId,
                'dikonfirmasi_oleh' => $admin->id,
                'dikonfirmasi_pada' => now(),
                'catatan_admin' => $catatanAdmin,
            ]);

            // Selalu catat verifikator & waktu konfirmasi pada tagihan induk (baik kas sekolah maupun kas yayasan)
            $updateTagihan = [
                'dikonfirmasi_oleh' => $admin->id,
                'dikonfirmasi_pada' => now(),
            ];
            if ($transaksiKasId) {
                $updateTagihan['transaksi_kas_id'] = $transaksiKasId;
            }
            $tagihan->update($updateTagihan);

            // Rekalkulasi akumulasi pembayaran dan status tagihan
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
                        judul: 'Pembayaran Tagihan Diterima',
                        pesan: "Angsuran ke-{$riwayat->cicilan_ke} untuk tagihan {$tagihan->judul_tagihan} sebesar Rp ".number_format((float) $riwayat->nominal_bayar, 0, ',', '.').' telah diverifikasi sah oleh Tata Usaha.',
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
     * Batalkan persetujuan cicilan (Rollback kas jika ada).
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

            if ($riwayat->transaksi_kas_id) {
                $kas = KeuanganTransaksiKas::find($riwayat->transaksi_kas_id);
                if ($kas) {
                    $kas->hapusJurnalTerkait();
                    $kas->delete();
                }
            }

            $catatan = $alasan ? "Persetujuan dibatalkan: {$alasan}" : 'Persetujuan pembayaran dibatalkan oleh admin.';

            $riwayat->update([
                'status' => 'menunggu_konfirmasi',
                'transaksi_kas_id' => null,
                'dikonfirmasi_oleh' => $admin->id,
                'dikonfirmasi_pada' => now(),
                'catatan_admin' => $catatan,
            ]);

            $tagihan = TagihanPembayaran::where('id', $riwayat->tagihan_pembayaran_id)->lockForUpdate()->firstOrFail();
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
                        judul: 'Verifikasi Pembayaran Dibatalkan',
                        pesan: "Persetujuan angsuran ke-{$riwayat->cicilan_ke} untuk {$tagihan->judul_tagihan} dibatalkan oleh Tata Usaha ({$catatan}).",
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

            $sisa = $tagihan->sisa_tagihan > 0 ? (float) $tagihan->sisa_tagihan : (float) $tagihan->nominal_tagihan;

            // Buat entri cicilan pelunasan jika belum ada
            $riwayat = $tagihan->riwayatPembayaran()
                ->where('status', 'menunggu_konfirmasi')
                ->latest()
                ->first();

            if (! $riwayat) {
                $urutanCicilan = $tagihan->riwayatPembayaran()->count() + 1;
                $nomorTransaksi = TagihanRiwayatPembayaran::generateNomorTransaksi();

                $riwayat = TagihanRiwayatPembayaran::create([
                    'nomor_transaksi_bayar' => $nomorTransaksi,
                    'tagihan_pembayaran_id' => $tagihan->id,
                    'cicilan_ke' => $urutanCicilan,
                    'nominal_bayar' => $tagihan->nominal_dibayar && $tagihan->nominal_dibayar > 0 ? (float) $tagihan->nominal_dibayar : $sisa,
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
            $riwayatTerakhir = $tagihan->riwayatPembayaran()
                ->where('status', 'diterima')
                ->latest()
                ->first();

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
