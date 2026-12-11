<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\DapatDicariMeili;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DokumenMurid extends Model
{
    protected static function booted(): void
    {
        static::saving(function ($model) {
            $val = $model->attributes['murid_id'] ?? ($model->attributes['peserta_didik_id'] ?? null);
            if ($val !== null) {
                $model->attributes['murid_id'] = $val;
                $model->attributes['peserta_didik_id'] = $val;
            }
        });
    }

    use DapatDicariMeili, HasFactory;

    protected $table = 'dokumen_murid';

    public array $kolomPencarianFallback = [
        'nama_berkas',
        'jenis_dokumen',
    ];

    public function keArrayPencarian(): array
    {
        return [
            'id' => $this->id,
            'murid_id' => $this->murid_id,
            'nama_murid' => $this->murid ? $this->murid->nama_lengkap : null,
            'nama_siswa' => $this->murid ? $this->murid->nama_lengkap : null,
            'nomor_register' => $this->murid ? $this->murid->nomor_register : null,
            'jenis_dokumen' => $this->jenis_dokumen,
            'label_jenis' => $this->label_jenis_dokumen,
            'nama_berkas' => $this->nama_berkas,
            'format_berkas' => $this->format_berkas,
        ];
    }

    protected $fillable = [
        'murid_id',
        'peserta_didik_id',
        'pendaftaran_pmb_id',
        'jenis_dokumen',
        'nama_berkas',
        'path_berkas',
        'format_berkas',
    ];

    public const DOKUMEN_WAJIB_POKOK = [
        'kk' => 'Kartu Keluarga (KK)',
        'akta' => 'Akta Kelahiran',
        'pasfoto' => 'Pasfoto Resmi',
        'ijazah_terakhir' => 'Ijazah / SKL',
    ];

    public const DAFTAR_JENIS_DOKUMEN = [
        'pasfoto' => 'Pasfoto Resmi (3x4 / 4x6)',
        'kk' => 'Kartu Keluarga (KK)',
        'akta' => 'Akta Kelahiran',
        'akte_kelahiran' => 'Akta Kelahiran',
        'ktp_murid' => 'KTP / KIA Murid (Opsional jika belum memiliki)',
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

    /**
     * Normalisasi kode jenis dokumen agar konsisten lintas Admin, Murid, dan Orang Tua
     * (mendukung data lama yang tersimpan sebagai label panjang seperti "Kartu Keluarga (KK)" atau "Akta Kelahiran").
     */
    public static function normalisasiKodeJenis(?string $jenis): string
    {
        $raw = strtolower(trim((string) $jenis));
        if ($raw === '') {
            return 'lainnya';
        }

        if ($raw === 'kk' || str_contains($raw, 'kartu keluarga')) {
            return 'kk';
        }
        if (in_array($raw, ['akta', 'akte_kelahiran'], true) || str_contains($raw, 'akta') || str_contains($raw, 'akte')) {
            return 'akta';
        }
        if ($raw === 'pasfoto' || str_contains($raw, 'pasfoto') || str_contains($raw, 'pas foto')) {
            return 'pasfoto';
        }
        if ($raw === 'ijazah_terakhir' || str_contains($raw, 'ijazah') || str_contains($raw, 'skl')) {
            return 'ijazah_terakhir';
        }
        if (in_array($raw, ['ktp_murid', 'ktp_siswa'], true)) {
            return 'ktp_murid';
        }
        if (in_array($raw, ['rapor_sebelumnya', 'rapor_terakhir'], true)) {
            return 'rapor_sebelumnya';
        }

        return $raw;
    }

    public function getKodeJenisNormalAttribute(): string
    {
        return self::normalisasiKodeJenis($this->jenis_dokumen);
    }

    public function getLabelJenisDokumenAttribute(): string
    {
        $kodeNormal = self::normalisasiKodeJenis($this->jenis_dokumen);

        return self::DAFTAR_JENIS_DOKUMEN[$this->jenis_dokumen]
            ?? self::DAFTAR_JENIS_DOKUMEN[$kodeNormal]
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

    public function urlBuka(): string
    {
        return route('dokumen_kesiswaan.buka', $this->id);
    }

    public function urlUnduh(): string
    {
        return route('dokumen_kesiswaan.unduh', $this->id);
    }

    public function pendaftaranPmb(): BelongsTo
    {
        return $this->belongsTo(PendaftaranPmb::class, 'pendaftaran_pmb_id');
    }

    public function murid(): BelongsTo
    {
        return $this->belongsTo(Murid::class, 'murid_id');
    }

    public function pesertaDidik(): BelongsTo
    {
        return $this->murid();
    }

    public function getPesertaDidikIdAttribute(): ?int
    {
        return $this->attributes['peserta_didik_id'] ?? $this->attributes['murid_id'] ?? null;
    }

    public function setPesertaDidikIdAttribute(?int $value): void
    {
        $this->attributes['murid_id'] = $value;
        $this->attributes['peserta_didik_id'] = $value;
    }

    public function setMuridIdAttribute(?int $value): void
    {
        $this->attributes['murid_id'] = $value;
        $this->attributes['peserta_didik_id'] = $value;
    }
}
