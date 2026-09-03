<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BospTransaksi extends Model
{
    use HasFactory;

    protected $table = 'bosp_transaksi';

    protected $fillable = [
        'bosp_lpj_id',
        'rkas_id',
        'tanggal',
        'nomor_bukti',
        'jenis_arus',
        'metode_pembayaran',
        'uraian',
        'penerima_pembayar',
        'nominal',
        'saldo_berjalan',
        'kena_pajak',
        'jenis_pajak',
        'nominal_pajak',
        'ntpn_billing',
        'tanggal_setor_pajak',
        'komponen_bosp',
        'kategori_belanja',
        'file_kuitansi_url',
        'file_faktur_nota_url',
        'file_foto_barang_url',
    ];

    protected $casts = [
        'tanggal'             => 'date',
        'nominal'             => 'integer',
        'saldo_berjalan'      => 'integer',
        'kena_pajak'          => 'boolean',
        'nominal_pajak'       => 'integer',
        'tanggal_setor_pajak' => 'date',
    ];

    public function lpj(): BelongsTo
    {
        return $this->belongsTo(BospLpj::class, 'bosp_lpj_id');
    }

    public function rkas(): BelongsTo
    {
        return $this->belongsTo(BospRkas::class, 'rkas_id');
    }
}
