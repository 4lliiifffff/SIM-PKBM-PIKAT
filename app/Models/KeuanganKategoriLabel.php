<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KeuanganKategoriLabel extends Model
{
    use HasFactory;

    protected $table = 'keuangan_kategori_label';

    protected $fillable = [
        'nama_label',
        'jenis',
        'kode_akun_pemetaan',
        'kategori_bosp',
        'deskripsi',
        'is_aktif',
        'urutan',
    ];

    protected $casts = [
        'is_aktif' => 'boolean',
        'urutan' => 'integer',
    ];

    /**
     * Relasi ke transaksi kas yang menggunakan label ini.
     */
    public function transaksi(): HasMany
    {
        return $this->hasMany(KeuanganTransaksiKas::class, 'kategori_label_id');
    }

    /**
     * Relasi ke master Akun Keuangan (Bagan Akun / COA) pemetaan.
     */
    public function akunPemetaan()
    {
        return $this->belongsTo(AkunKeuangan::class, 'kode_akun_pemetaan', 'kode_akun');
    }

    /**
     * Scope kategori pemasukan.
     */
    public function scopePemasukan($query)
    {
        return $query->where('jenis', 'masuk')->where('is_aktif', true)->orderBy('urutan');
    }

    /**
     * Scope kategori pengeluaran.
     */
    public function scopePengeluaran($query)
    {
        return $query->where('jenis', 'keluar')->where('is_aktif', true)->orderBy('urutan');
    }
}
