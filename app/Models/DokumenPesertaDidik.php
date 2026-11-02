<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\DapatDicariMeili;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DokumenPesertaDidik extends Model
{
    use DapatDicariMeili, HasFactory;

    protected $table = 'dokumen_peserta_didik';

    public array $kolomPencarianFallback = [
        'nama_berkas',
        'jenis_dokumen',
    ];

    public function keArrayPencarian(): array
    {
        return [
            'id' => $this->id,
            'peserta_didik_id' => $this->peserta_didik_id,
            'nama_siswa' => $this->pesertaDidik ? $this->pesertaDidik->nama_lengkap : null,
            'nomor_register' => $this->pesertaDidik ? $this->pesertaDidik->nomor_register : null,
            'jenis_dokumen' => $this->jenis_dokumen,
            'label_jenis' => $this->label_jenis_dokumen,
            'nama_berkas' => $this->nama_berkas,
            'format_berkas' => $this->format_berkas,
        ];
    }

    protected $fillable = [
        'peserta_didik_id',
        'pendaftaran_pmb_id',
        'jenis_dokumen',
        'nama_berkas',
        'path_berkas',
        'format_berkas',
    ];

    public const DAFTAR_JENIS_DOKUMEN = [
        'pasfoto' => 'Pasfoto Resmi (3x4 / 4x6)',
        'kk' => 'Kartu Keluarga (KK)',
        'akta' => 'Akta Kelahiran',
        'akte_kelahiran' => 'Akta Kelahiran',
        'ktp_siswa' => 'KTP / KIA Murid (Opsional jika belum memiliki)',
        'ktp_ayah' => 'KTP Ayah Kandung',
        'ktp_ibu' => 'KTP Ibu Kandung',
        'ktp_wali' => 'KTP Wali Murid',
        'ijazah_terakhir' => 'Ijazah Terakhir / SKL',
        'rapor_sebelumnya' => 'Rapor / Transkrip Nilai Terakhir',
        'rapor_terakhir' => 'Rapor / Transkrip Nilai Terakhir',
        'surat_mutasi' => 'Surat Keterangan Pindah / Mutasi',
        'surat_psikolog' => 'Surat Keterangan / Asesmen Psikolog (ABK)',
        'keterangan_medis' => 'Surat Keterangan Riwayat Medis',
        'kartu_bantuan' => 'Kartu Bantuan Pendidikan (KIP / PKH / KKS)',
        'paspor_visa' => 'Paspor / Dokumen Domisili Luar Negeri',
        'lainnya' => 'Dokumen Pendukung Lainnya',
    ];

    public function getLabelJenisDokumenAttribute(): string
    {
        return self::DAFTAR_JENIS_DOKUMEN[$this->jenis_dokumen]
            ?? ucwords(str_replace('_', ' ', (string) $this->jenis_dokumen));
    }

    /**
     * Sanitasi path_berkas agar tidak memiliki awalan 'storage/' (mencegah duplikasi URL /storage/storage/).
     */
    public function getPathBerkasAttribute(?string $value): ?string
    {
        if (empty($value)) {
            return null;
        }

        if (str_starts_with($value, 'storage/')) {
            return substr($value, 8);
        }

        return $value;
    }

    public function setPathBerkasAttribute(?string $value): void
    {
        if (! empty($value) && str_starts_with($value, 'storage/')) {
            $value = substr($value, 8);
        }

        $this->attributes['path_berkas'] = $value;
    }

    public function pesertaDidik(): BelongsTo
    {
        return $this->belongsTo(PesertaDidik::class, 'peserta_didik_id');
    }

    public function pendaftaranPmb(): BelongsTo
    {
        return $this->belongsTo(PendaftaranPmb::class, 'pendaftaran_pmb_id');
    }
}
