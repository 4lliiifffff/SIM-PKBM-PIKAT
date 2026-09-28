<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model JurnalDetail - Baris Mutasi Debit & Kredit Akuntansi.
 *
 * @property int   $id
 * @property int   $jurnal_transaksi_id
 * @property int   $akun_keuangan_id
 * @property float $debit
 * @property float $kredit
 * @property string|null $keterangan
 */
class JurnalDetail extends Model
{
    use HasFactory;

    protected $table = 'jurnal_detail';

    protected $fillable = [
        'jurnal_transaksi_id',
        'akun_keuangan_id',
        'debit',
        'kredit',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'debit'  => 'decimal:2',
            'kredit' => 'decimal:2',
        ];
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(JurnalTransaksi::class, 'jurnal_transaksi_id');
    }

    public function akun(): BelongsTo
    {
        return $this->belongsTo(AkunKeuangan::class, 'akun_keuangan_id');
    }
}
