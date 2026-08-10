<?php

declare(strict_types=1);

namespace App\Actions\Kontak;

use App\Models\PengaturanSitus;
use App\Models\PesanMasuk;

/**
 * Action: Proses pengiriman formulir kontak publik.
 *
 * Tanggung jawab tunggal:
 * 1. Simpan data pesan ke tabel pesan_masuk
 * 2. Bangun URL WhatsApp dengan nomor & template dinamis dari CMS
 * 3. Kembalikan data pesan + URL WA
 */
final class ProsesFormKontakAction
{
    /**
     * Eksekusi action.
     *
     * @param array $data Data tervalidasi dari FormKontakRequest
     * @return array{pesan_masuk: PesanMasuk, url_wa: string}
     */
    public function execute(array $data): array
    {
        // 1. Simpan ke database
        $pesanMasuk = PesanMasuk::create([
            'kategori'           => $data['kategori'],
            'nama_pengirim'      => $data['nama_pengirim'],
            'nomor_wa'           => $data['nomor_wa'],
            'daerah_asal'        => $data['daerah_asal'] ?? null,
            'domisili_saat_ini'  => $data['domisili_saat_ini'] ?? null,
            'tanggal_lahir'      => $data['tanggal_lahir'] ?? null,
            'apakah_luar_negeri' => (bool) ($data['apakah_luar_negeri'] ?? false),
            'tujuan_program'     => $data['tujuan_program'] ?? null,
            'isi_pesan'          => $data['isi_pesan'] ?? null,
            'nama_instansi'      => $data['nama_instansi'] ?? null,
            'status'             => 'belum_dibalas',
        ]);

        // 2. Bangun URL WhatsApp
        $urlWa = $this->buatUrlWa($data, $pesanMasuk);

        return [
            'pesan_masuk' => $pesanMasuk,
            'url_wa'      => $urlWa,
        ];
    }

    /**
     * Buat URL WhatsApp dengan format pesan terstandar.
     * Nomor tujuan diambil 100% dinamis dari tabel pengaturan_situs.
     */
    private function buatUrlWa(array $data, PesanMasuk $pesanMasuk): string
    {
        // Nomor WhatsApp Admin diambil dari CMS database
        $nomorAdmin = setting('wa_admin_phone', '6281234567890');

        // Susun template pesan berformat rapi
        $baris = [];
        $baris[] = '*[SIMPIKAT] Pesan Baru dari Website*';
        $baris[] = '━━━━━━━━━━━━━━━━━━━━━━━';
        $baris[] = "📌 *Kategori:* {$pesanMasuk->label_kategori}";
        $baris[] = "👤 *Nama:* {$pesanMasuk->nama_pengirim}";
        $baris[] = "📱 *WhatsApp:* {$pesanMasuk->nomor_wa}";

        if ($pesanMasuk->daerah_asal) {
            $baris[] = "📍 *Asal Daerah:* {$pesanMasuk->daerah_asal}";
        }
        if ($pesanMasuk->domisili_saat_ini) {
            $baris[] = "🏠 *Domisili:* {$pesanMasuk->domisili_saat_ini}";
        }
        if ($pesanMasuk->tujuan_program) {
            $baris[] = "🎯 *Program Tujuan:* {$pesanMasuk->tujuan_program}";
        }
        if ($pesanMasuk->apakah_luar_negeri) {
            $baris[] = "✈️ *Status:* WNI di Luar Negeri";
        }
        if ($pesanMasuk->nama_instansi) {
            $baris[] = "🏢 *Instansi:* {$pesanMasuk->nama_instansi}";
        }
        if ($pesanMasuk->isi_pesan) {
            $baris[] = '━━━━━━━━━━━━━━━━━━━━━━━';
            $baris[] = "💬 *Pesan:*\n{$pesanMasuk->isi_pesan}";
        }
        $baris[] = '━━━━━━━━━━━━━━━━━━━━━━━';
        $baris[] = "_ID Pesan: #{$pesanMasuk->id}_";

        $teksWa  = implode("\n", $baris);
        $encoded = urlencode($teksWa);

        return "https://api.whatsapp.com/send?phone={$nomorAdmin}&text={$encoded}";
    }
}
