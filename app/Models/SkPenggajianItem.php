<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SkPenggajianItem extends Model
{
    use HasFactory;

    protected $table = 'sk_penggajian_item';

    protected $fillable = [
        'sk_penggajian_tutor_id',
        'kode_item',
        'kategori',
        'nama_layanan',
        'durasi_menit',
        'is_abk',
        'satuan',
        'nominal_tarif',
        'is_custom_nominal',
        'urutan',
    ];

    protected $casts = [
        'is_abk'            => 'boolean',
        'is_custom_nominal' => 'boolean',
        'nominal_tarif'     => 'float',
        'durasi_menit'      => 'integer',
        'urutan'            => 'integer',
    ];

    /**
     * Relasi ke induk dokumen SK.
     */
    public function sk(): BelongsTo
    {
        return $this->belongsTo(SkPenggajianTutor::class, 'sk_penggajian_tutor_id');
    }
}
