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

    public static function catat(string $tindakan, string|array|null $modul = null, ?int $targetId = null, ?array $lama = null, ?array $baru = null): self
    {
        // Kompatibilitas tanda tangan lama: catat('aksi', 'Pesan deskripsi...')
        $namaModul = is_string($modul) ? $modul : 'sistem';
        $dataLama = $lama;
        $dataBaru = $baru;

        if (is_array($modul)) {
            $namaModul = 'sistem';
            $dataBaru = $modul;
        }

        // Sanitasi kunci sensitif agar tidak tercatat pada log (kata sandi, token, cookie)
        $filterSensitif = static function (?array $data): ?array {
            if ($data === null) {
                return null;
            }
            $sensitif = ['password', 'kata_sandi', 'remember_token', 'token', 'secret', 'api_key'];
            $hasil = [];
            foreach ($data as $k => $v) {
                if (in_array(strtolower((string) $k), $sensitif, true)) {
                    $hasil[$k] = '********';
                } else {
                    $hasil[$k] = $v;
                }
            }
            return $hasil;
        };

        return self::create([
            'pengguna_id' => auth()->id(),
            'tindakan' => $tindakan,
            'modul' => $namaModul,
            'target_id' => $targetId,
            'data_lama' => $filterSensitif($dataLama),
            'data_baru' => $filterSensitif($dataBaru),
            'alamat_ip' => request()->ip(),
        ]);
    }
}
