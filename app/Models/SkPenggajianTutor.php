<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\DapatDicariMeili;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SkPenggajianTutor extends Model
{
    use HasFactory, DapatDicariMeili;

    protected $table = 'sk_penggajian_tutor';

    public array $kolomPencarianFallback = [
        'nomor_sk',
        'judul_sk',
        'catatan',
    ];

    public function keArrayPencarian(): array
    {
        return [
            'id'             => $this->id,
            'nomor_sk'       => $this->nomor_sk,
            'judul_sk'       => $this->judul_sk,
            'catatan'        => $this->catatan,
            'is_aktif'       => (bool) $this->is_aktif,
            'berlaku_mulai'  => $this->berlaku_mulai ? $this->berlaku_mulai->format('Y-m-d') : null,
            'berlaku_sampai' => $this->berlaku_sampai ? $this->berlaku_sampai->format('Y-m-d') : null,
        ];
    }

    protected $fillable = [
        'nomor_sk',
        'judul_sk',
        'berlaku_mulai',
        'berlaku_sampai',
        'is_aktif',
        'catatan',
    ];

    protected $casts = [
        'berlaku_mulai'   => 'date',
        'berlaku_sampai'  => 'date',
        'is_aktif'        => 'boolean',
    ];

    /**
     * Relasi ke butir-butir tarif item SK.
     */
    public function items(): HasMany
    {
        return $this->hasMany(SkPenggajianItem::class, 'sk_penggajian_tutor_id')->orderBy('urutan');
    }

    /**
     * Relasi ke data penggajian yang merujuk SK ini.
     */
    public function penggajian(): HasMany
    {
        return $this->hasMany(PenggajianTutor::class, 'sk_penggajian_tutor_id');
    }

    /**
     * Dapatkan SK yang sedang aktif saat ini.
     */
    public static function getSkAktif(): ?self
    {
        return self::where('is_aktif', true)
            ->whereDate('berlaku_mulai', '<=', now())
            ->where(function ($q) {
                $q->whereNull('berlaku_sampai')->orWhereDate('berlaku_sampai', '>=', now());
            })
            ->latest('berlaku_mulai')
            ->first();
    }
}
