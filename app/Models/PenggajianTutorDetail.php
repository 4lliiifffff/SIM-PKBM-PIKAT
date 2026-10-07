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
        'volume',
        'tarif_satuan',
        'subtotal',
        'tipe_nilai',
        'sumber_data',
    ];

    protected $casts = [
        'tanggal_kegiatan' => 'date',
        'volume'           => 'integer',
        'tarif_satuan'     => 'float',
        'subtotal'         => 'float',
    ];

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
}
