<?php

declare(strict_types=1);

namespace App\Services\Keuangan;

use App\Models\Pengguna;
use App\Models\Murid;
use App\Models\TagihanPembayaran;

class WhatsAppTagihanService
{
    /**
     * Bersihkan dan standarisasi nomor telepon/WA ke format internasional (628xxx).
     */
    public static function formatNomorWa(?string $nomor): ?string
    {
        if (empty($nomor)) {
            return null;
        }

        $bersih = preg_replace('/[^0-9]/', '', $nomor);

        if (str_starts_with($bersih, '0')) {
            $bersih = '62'.substr($bersih, 1);
        } elseif (str_starts_with($bersih, '8')) {
            $bersih = '62'.$bersih;
        }

        return strlen($bersih) >= 10 ? $bersih : null;
    }

    /**
     * Buat URL WhatsApp pengingat untuk pos tagihan spesifik murid.
     */
    public function generateLinkPengingatPos(TagihanPembayaran $tagihan): ?string
    {
        $murid = $tagihan->murid;
        $wali = $murid?->wali;
        $nomorWa = self::formatNomorWa($murid?->nomor_wa_orangtua ?? $murid?->nomor_wa ?? $wali?->nomor_wa);

        if (! $nomorWa) {
            return null;
        }

        $namaWali = $wali ? $wali->nama : 'Bapak/Ibu Orang Tua/Wali';
        $namaMurid = $murid ? $murid->nama_lengkap : 'Murid';
        $kelas = $murid ? ($murid->tingkat_kelas ?? 'XII') : '';
        $program = $murid ? ($murid->program_pendidikan ?? '') : '';

        $nominalWajib = $tagihan->sisa_tagihan > 0 ? (float) $tagihan->sisa_tagihan : (float) $tagihan->nominal_tagihan;
        $nominalRp = 'Rp '.number_format($nominalWajib, 0, ',', '.');
        $jatuhTempo = $tagihan->tanggal_jatuh_tempo ? $tagihan->tanggal_jatuh_tempo->translatedFormat('d F Y') : '-';

        $entitas = $tagihan->entitasTujuan;
        $infoRekening = $entitas
            ? "{$entitas->nama_bank} No. Rekening: {$entitas->nomor_rekening} a.n. {$entitas->atas_nama}"
            : 'Bank BNI No. Rekening: 8402584026 a.n. PKBM Pintar Berbakat';

        $uraianTeks = ! empty($tagihan->uraian) ? " ({$tagihan->uraian})" : '';
        $urlPortal = route('orangtua.tagihan.index');

        $pesan = "Yth. {$namaWali} (Wali dari Ananda {$namaMurid}),\n\n"
            ."Semoga Bapak/Ibu senantiasa dalam keadaan sehat walafiat.\n\n"
            ."Kami dari Bagian Administrasi & Keuangan PKBM Pintar Berbakat menyampaikan pengingat kewajiban administrasi pendidikan ananda:\n\n"
            ."📌 *Pos Tagihan:* {$tagihan->judul_tagihan}{$uraianTeks}\n"
            ."👤 *Nama Murid:* {$namaMurid} ({$program} {$kelas})\n"
            ."💰 *Nominal:* {$nominalRp}\n"
            ."📅 *Tenggat Pembayaran:* {$jatuhTempo}\n"
            ."🏦 *Rekening Tujuan:*\n{$infoRekening}\n\n"
            ."Pembayaran dapat dilakukan melalui transfer ke rekening resmi di atas. Mohon konfirmasi dan kirimkan bukti transfer melalui portal resmi orang tua pada tautan berikut:\n"
            ."👉 {$urlPortal}\n\n"
            .'Demikian informasi ini kami sampaikan. Terima kasih banyak atas perhatian dan kerja sama Bapak/Ibu.';

        return 'https://api.whatsapp.com/send?phone='.$nomorWa.'&text='.rawurlencode($pesan);
    }

    /**
     * Buat URL WhatsApp rekapitulasi tagihan terpadu keluarga (seluruh anak).
     */
    public function generateLinkPengingatKeluarga(Pengguna $wali): ?string
    {
        $daftarAnak = Murid::where('wali_id', $wali->id)->get();
        if ($daftarAnak->isEmpty()) {
            return null;
        }

        $nomorWa = self::formatNomorWa($wali->nomor_wa ?? $daftarAnak->first()?->nomor_wa_orangtua ?? $daftarAnak->first()?->nomor_wa);
        if (! $nomorWa) {
            return null;
        }

        $anakIds = $daftarAnak->pluck('id')->toArray();
        $tagihanTertunggak = TagihanPembayaran::with(['entitasTujuan', 'murid'])
            ->where(function ($q) use ($anakIds) { $q->whereIn('murid_id', $anakIds)->orWhereIn('peserta_didik_id', $anakIds); })
            ->whereIn('status', ['belum_dibayar', 'dicicil', 'menunggu_konfirmasi', 'ditolak'])
            ->orderBy('tanggal_jatuh_tempo')
            ->get();

        if ($tagihanTertunggak->isEmpty()) {
            return null;
        }

        $namaWali = $wali->nama;
        $barisAnak = [];
        $totalSekolah = 0;
        $totalYayasan = 0;

        foreach ($daftarAnak as $anak) {
            $tagihanAnak = $tagihanTertunggak->filter(fn ($t) => $t->murid_id === $anak->id || $t->peserta_didik_id === $anak->id);
            if ($tagihanAnak->isEmpty()) {
                continue;
            }

            $rincian = [];
            foreach ($tagihanAnak as $t) {
                $sisa = $t->sisa_tagihan > 0 ? (float) $t->sisa_tagihan : (float) $t->nominal_tagihan;
                $tgl = $t->tanggal_jatuh_tempo ? $t->tanggal_jatuh_tempo->format('d/m') : '';
                $rincian[] = "  • {$t->judul_tagihan}: Rp ".number_format($sisa, 0, ',', '.')." (Tenggat: {$tgl})";

                if ($t->entitasTujuan && ! $t->entitasTujuan->masuk_kas_sekolah) {
                    $totalYayasan += $sisa;
                } else {
                    $totalSekolah += $sisa;
                }
            }

            $barisAnak[] = "👤 *Ananda {$anak->nama_lengkap}* ({$anak->program_pendidikan} {$anak->tingkat_kelas}):\n".implode("\n", $rincian);
        }

        $grandTotal = $totalSekolah + $totalYayasan;
        $urlPortal = route('orangtua.tagihan.index');

        $rekeningInfo = [];
        if ($totalSekolah > 0) {
            $rekeningInfo[] = "🏦 *Rekening Sekolah (SPP Operasional):*\nBank BNI: 8402584026 a.n. PKBM Pintar Berbakat\nTotal: Rp ".number_format($totalSekolah, 0, ',', '.');
        }
        if ($totalYayasan > 0) {
            $rekeningInfo[] = "🏦 *Rekening Yayasan (Biaya Semester):*\nBank Mandiri: 1300025509103 a.n. Mitra Sauyunan\nTotal: Rp ".number_format($totalYayasan, 0, ',', '.');
        }

        $pesan = "Yth. {$namaWali},\n\n"
            ."Berikut kami sampaikan rekapitulasi kewajiban administrasi pendidikan ananda di PKBM Pintar Berbakat:\n\n"
            .implode("\n\n", $barisAnak)."\n\n"
            ."📋 *Rincian Rekening Pembayaran:*\n"
            .implode("\n\n", $rekeningInfo)."\n\n"
            .'💵 *Grand Total Kewajiban Keluarga:* Rp '.number_format($grandTotal, 0, ',', '.')."\n\n"
            ."Konfirmasi dan unggah bukti transfer dapat dilakukan melalui portal orang tua:\n"
            ."👉 {$urlPortal}\n\n"
            .'Terima kasih atas kerja sama dan perhatian Bapak/Ibu.';

        return 'https://api.whatsapp.com/send?phone='.$nomorWa.'&text='.rawurlencode($pesan);
    }
}
