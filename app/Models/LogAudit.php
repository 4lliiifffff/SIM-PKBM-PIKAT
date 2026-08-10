<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogAudit extends Model
{
    use HasFactory;

    protected $table = 'log_audit';

    protected $fillable = [
        'pengguna_id',
        'tindakan',
        'modul',
        'target_id',
        'data_lama',
        'data_baru',
        'alamat_ip',
    ];

    protected $casts = [
        'data_lama' => 'array',
        'data_baru' => 'array',
    ];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public static function catat(string $tindakan, string $modul, ?int $targetId = null, ?array $lama = null, ?array $baru = null): self
    {
        return self::create([
            'pengguna_id' => auth()->id(),
            'tindakan'    => $tindakan,
            'modul'       => $modul,
            'target_id'   => $targetId,
            'data_lama'   => $lama,
            'data_baru'   => $baru,
            'alamat_ip'   => request()->ip(),
        ]);
    }
}
