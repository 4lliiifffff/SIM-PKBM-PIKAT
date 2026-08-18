<?php

declare(strict_types=1);

namespace App\Actions\PMB;

use App\Models\LogAudit;
use App\Models\PendaftaranPmb;
use App\Models\PesanMasuk;

class KonversiPesanKePmbAction
{
    public function eksekusi(PesanMasuk $pesan): PendaftaranPmb
    {
        $nomorPmb = PendaftaranPmb::buatNomorPendaftaranUnik();

        $pmb = PendaftaranPmb::create([
            'pesan_masuk_id'     => $pesan->id,
            'nomor_pendaftaran'  => $nomorPmb,
            'nama_lengkap'       => $pesan->nama_pengirim,
            'nomor_wa'           => $pesan->nomor_wa,
            'kategori_pendaftar' => $pesan->kategori === 'orang_tua' ? 'orang_tua' : 'calon_siswa',
            'tujuan_program'     => $pesan->tujuan_program ?? 'Paket C',
            'daerah_asal'        => $pesan->daerah_asal,
            'domisili_saat_ini'  => $pesan->domisili_saat_ini,
            'tanggal_lahir'      => $pesan->tanggal_lahir,
            'apakah_luar_negeri' => $pesan->apakah_luar_negeri,
            'catatan_pmb'        => $pesan->isi_pesan,
            'status'             => 'diproses',
        ]);

        $pesan->update(['status' => 'dikonversi_pmb']);

        LogAudit::catat(
            tindakan: 'konversi_pesan_ke_pmb',
            modul: 'pmb',
            targetId: $pmb->id,
            baru: $pmb->toArray()
        );

        return $pmb;
    }
}
