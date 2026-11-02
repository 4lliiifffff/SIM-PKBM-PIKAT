<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenggajianTutorDetail extends Model
{
    use HasFactory;

    protected $table = 'penggajian_tutor_detail';

    protected $fillable = [
        'penggajian_tutor_id',
        'sk_penggajian_item_id',
        'tanggal_kegiatan',
        'jenis_kegiatan',
        'deskripsi',
        'durasi_menit',
        'is_abk',
        'jumlah_rombel',
        'volume',
        'tarif_satuan',
        'subtotal',
        'tipe_nilai',
        'sumber_data',
    ];

    protected $casts = [
        'tanggal_kegiatan' => 'date',
        'durasi_menit' => 'integer',
        'is_abk' => 'boolean',
        'jumlah_rombel' => 'integer',
        'volume' => 'integer',
        'tarif_satuan' => 'float',
        'subtotal' => 'float',
    ];

    /**
     * Accessor durasi sesi mengajar (dalam menit), fallback ke acuan durasi SK jika belum tersimpan.
     */
    public function getDurasiMenitAttribute(): ?int
    {
        return $this->attributes['durasi_menit'] ?? $this->skItem?->durasi_menit ?? null;
    }

    /**
     * Accessor indikator kelas ABK, fallback ke acuan SK jika belum tersimpan.
     */
    public function getIsAbkAttribute(): bool
    {
        return (bool) ($this->attributes['is_abk'] ?? $this->skItem?->is_abk ?? false);
    }

    /**
     * Accessor jumlah rombel pada sesi gabungan.
     */
    public function getJumlahRombelAttribute(): int
    {
        return (int) ($this->attributes['jumlah_rombel'] ?? ($this->jenis_kegiatan === 'gabungan_komunitas' ? $this->volume : 1));
    }

    /**
     * Accessor label moda pembelajaran (Komunitas vs Distance Learning).
     */
    public function getModaLabelAttribute(): string
    {
        if ($this->skItem && str_starts_with($this->skItem->kode_item, 'DL')) {
            return 'Distance Learning (Online)';
        }
        if (str_contains(strtolower($this->deskripsi), 'distance learning') || str_contains(strtolower($this->deskripsi), 'online')) {
            return 'Distance Learning (Online)';
        }
        if (($this->skItem && $this->skItem->kode_item === 'KOM_GABUNGAN') || str_contains(strtolower($this->deskripsi), 'gabungan')) {
            return 'Gabungan Komunitas';
        }

        return 'Komunitas (Tatap Muka)';
    }

    /**
     * Cek apakah sesi bertipe Distance Learning / Online.
     */
    public function getIsDlAttribute(): bool
    {
        return str_contains($this->moda_label, 'Distance Learning');
    }

    /**
     * Relasi ke induk penggajian.
     */
    public function penggajian(): BelongsTo
    {
        return $this->belongsTo(PenggajianTutor::class, 'penggajian_tutor_id');
    }

    /**
     * Relasi ke item SK.
     */
    public function skItem(): BelongsTo
    {
        return $this->belongsTo(SkPenggajianItem::class, 'sk_penggajian_item_id');
    }

    /**
     * Relasi ke item SK (alias kompatibilitas).
     */
    public function item(): BelongsTo
    {
        return $this->skItem();
    }

    /**
     * Accessor nama komponen uraian tugas.
     */
    public function getNamaKomponenAttribute(): string
    {
        return $this->deskripsi ?? $this->skItem?->nama_layanan ?? ucfirst((string) $this->jenis_kegiatan);
    }

    /**
     * Accessor tarif satuan numerik.
     */
    public function getNominalSatuanAttribute(): float
    {
        return (float) ($this->tarif_satuan ?? 0);
    }

    /**
     * Accessor label satuan (Sesi / Murid / Jam / dsb).
     */
    public function getSatuanAttribute(): string
    {
        return $this->skItem?->satuan ?? ($this->jenis_kegiatan === 'tutorial' ? 'Sesi' : 'Kegiatan');
    }

    /**
     * Accessor jenis kategori (tambahan vs potongan).
     */
    public function getJenisAttribute(): string
    {
        return $this->tipe_nilai === 'pengurang' ? 'potongan' : 'tambahan';
    }
}
