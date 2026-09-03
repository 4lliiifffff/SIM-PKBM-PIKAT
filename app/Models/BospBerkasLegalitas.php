<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BospBerkasLegalitas extends Model
{
    use HasFactory;

    protected $table = 'bosp_berkas_legalitas';

    protected $fillable = [
        'jenis_dokumen',
        'nomor_dokumen',
        'nama_file',
        'file_url',
        'keterangan',
    ];

    public static function labelJenis(string $jenis): string
    {
        return match ($jenis) {
            'ktp_kepala'       => 'Salinan / Fotocopy KTP Kepala Sekolah',
            'npwp_lembaga'     => 'Salinan / Fotocopy NPWP Lembaga & Pimpinan',
            'rekening_bank'    => 'Salinan / Fotocopy Rekening Buku Tabungan Bank',
            'akta_pendirian'   => 'Salinan Akta Pendirian Lembaga (Notaris & Kemenkumham)',
            'izin_operasional' => 'Salinan Ijin Operasional Lembaga',
            'surat_domisili'   => 'Salinan Surat Keterangan Domisili Lembaga',
            'sk_kemenkumham'   => 'Salinan SK Pengesahan Kemenkumham',
            default            => ucwords(str_replace('_', ' ', $jenis)),
        };
    }
}
