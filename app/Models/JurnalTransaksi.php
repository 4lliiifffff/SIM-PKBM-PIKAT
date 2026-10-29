<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model JurnalTransaksi - Header Jurnal Umum Akuntansi.
 *
 * @property int $id
 * @property string $nomor_transaksi
 * @property string $tanggal
 * @property string|null $nomor_referensi
 * @property string $uraian
 * @property float $total_nominal
 * @property string|null $dokumen_bukti_url
 * @property int|null $created_by
 */
class JurnalTransaksi extends Model
{
    use HasFactory;

    protected $table = 'jurnal_transaksi';

    protected $fillable = [
        'nomor_transaksi',
        'tanggal',
        'nomor_referensi',
        'sumber_transaksi',
        'uraian',
        'total_nominal',
        'dokumen_bukti_url',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date:Y-m-d',
            'total_nominal' => 'decimal:2',
        ];
    }

    public function detail(): HasMany
    {
        return $this->hasMany(JurnalDetail::class, 'jurnal_transaksi_id');
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'created_by');
    }

    /**
     * Generator otomatis Nomor Transaksi Jurnal: JRN-YYYYMM-XXXX
     */
    public static function buatNomorTransaksi(): string
    {
        $prefix = 'JRN-'.date('Ym').'-';
        $terakhir = self::where('nomor_transaksi', 'like', $prefix.'%')
            ->orderByDesc('nomor_transaksi')
            ->value('nomor_transaksi');

        if ($terakhir) {
            $nomorUrut = (int) substr($terakhir, -4) + 1;
        } else {
            $nomorUrut = 1;
        }

        return $prefix.str_pad((string) $nomorUrut, 4, '0', STR_PAD_LEFT);
    }
}
