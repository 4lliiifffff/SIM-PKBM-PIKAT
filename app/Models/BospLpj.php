<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BospLpj extends Model
{
    use HasFactory;

    protected $table = 'bosp_lpj';

    protected $fillable = [
        'tahun_anggaran',
        'tahap',
        'judul_laporan',
        'nomor_surat_pengantar',
        'nomor_sptjm',
        'tanggal_pengesahan',
        'pagu_anggaran',
        'total_realisasi',
        'sisa_anggaran',
        'latar_belakang',
        'maksud_tujuan',
        'ruang_lingkup',
        'kesimpulan_penutup',
        'nama_kepala',
        'nip_nik_kepala',
        'nama_bendahara',
        'nip_nik_bendahara',
        'tim_pelaksana',
        'status',
    ];

    protected $casts = [
        'tahun_anggaran'     => 'integer',
        'tanggal_pengesahan' => 'date',
        'pagu_anggaran'      => 'integer',
        'total_realisasi'    => 'integer',
        'sisa_anggaran'      => 'integer',
        'tim_pelaksana'      => 'array',
    ];

    public function transaksi(): HasMany
    {
        return $this->hasMany(BospTransaksi::class, 'bosp_lpj_id')->orderBy('tanggal')->orderBy('id');
    }

    public function hitungUlangRealisasi(): void
    {
        $totalKeluar = $this->transaksi()->where('jenis_arus', 'keluar')->sum('nominal');
        $this->total_realisasi = (int) $totalKeluar;
        $this->sisa_anggaran = max(0, (int) $this->pagu_anggaran - (int) $totalKeluar);
        $this->save();
    }
}
