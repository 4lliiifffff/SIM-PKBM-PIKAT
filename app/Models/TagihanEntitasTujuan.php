<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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
        'kantong_kas_id',
        'is_aktif',
        'urutan',
    ];

    protected $casts = [
        'masuk_kas_sekolah' => 'boolean',
        'kantong_kas_id' => 'integer',
        'is_aktif' => 'boolean',
        'urutan' => 'integer',
    ];

    /**
     * Relasi ke Kantong Sumber Dana Kas (Cash / Bank BNI / Bank BJB) untuk pencatatan kas & jurnal otomatis.
     */
    public function kantongKas(): BelongsTo
    {
        return $this->belongsTo(KeuanganKantongKas::class, 'kantong_kas_id');
    }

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
