<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ForumMasyarakat extends Model
{
    protected $table = 'forum_masyarakat';

    protected $fillable = [
        'nama_forum', 'tanggal_pembentukan', 'anggota', 'dokumen_sk_url', 'keterangan',
    ];

    protected $casts = [
        'anggota'             => 'array',
        'tanggal_pembentukan' => 'date',
    ];
}
