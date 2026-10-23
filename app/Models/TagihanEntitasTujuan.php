<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TagihanEntitasTujuan extends Model
{
    use HasFactory;

    protected $table = 'tagihan_entitas_tujuan';

    protected $fillable = [
        'nama_entitas',
        'kode',
        'nama_bank',
        'nomor_rekening',
        'atas_nama',
        'instruksi_pembayaran',
        'masuk_kas_sekolah',
        'is_aktif',
        'urutan',
    ];

    protected $casts = [
        'masuk_kas_sekolah' => 'boolean',
        'is_aktif'          => 'boolean',
        'urutan'            => 'integer',
    ];

    /**
     * Relasi ke seluruh pos tagihan pembayaran yang ditujukan ke entitas ini.
     */
    public function tagihan(): HasMany
    {
        return $this->hasMany(TagihanPembayaran::class, 'entitas_tujuan_id');
    }

    /**
     * Scope hanya entitas yang berstatus aktif.
     */
    public function scopeAktif($query)
    {
        return $query->where('is_aktif', true)->orderBy('urutan');
    }

    /**
     * Keterangan rekening terformat rapi untuk teks antarmuka & WhatsApp.
     */
    public function getRekeningLengkapAttribute(): string
    {
        return "{$this->nama_bank} No. Rek: {$this->nomor_rekening} a.n. {$this->atas_nama}";
    }
}
