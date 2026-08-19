<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BukuKas extends Model
{
    protected $table = 'buku_kas';

    protected $fillable = [
        'tanggal', 'jenis', 'kode_akun', 'keterangan', 'jumlah', 'saldo', 'bukti_url',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah'  => 'integer',
        'saldo'   => 'integer',
    ];
}
