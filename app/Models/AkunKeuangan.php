<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model AkunKeuangan - Bagan Akun (Chart of Accounts / COA).
 *
 * @property int $id
 * @property string $kode_akun
 * @property string $nama_akun
 * @property string $kategori aset|kewajiban|ekuitas|pendapatan|beban
 * @property string $saldo_normal debit|kredit
 * @property float $saldo_awal
 * @property string|null $deskripsi
 * @property bool $is_aktif
 * @property int $urutan
 */
class AkunKeuangan extends Model
{
    use HasFactory;

    protected $table = 'akun_keuangan';

    protected $fillable = [
        'kode_akun',
        'nama_akun',
        'kategori',
        'saldo_normal',
        'saldo_awal',
        'is_system_core',
        'deskripsi',
        'is_aktif',
        'urutan',
    ];

    protected function casts(): array
    {
        return [
            'saldo_awal' => 'decimal:2',
            'is_system_core' => 'boolean',
            'is_aktif' => 'boolean',
            'urutan' => 'integer',
        ];
    }

    public function jurnalDetail(): HasMany
    {
        return $this->hasMany(JurnalDetail::class, 'akun_keuangan_id');
    }

    /**
     * Hitung total debit dari seluruh mutasi jurnal.
     */
    public function getTotalDebitAttribute(): float
    {
        if (array_key_exists('total_debit', $this->attributes)) {
            return (float) $this->attributes['total_debit'];
        }

        return (float) $this->jurnalDetail()->sum('debit');
    }

    /**
     * Hitung total kredit dari seluruh mutasi jurnal.
     */
    public function getTotalKreditAttribute(): float
    {
        if (array_key_exists('total_kredit', $this->attributes)) {
            return (float) $this->attributes['total_kredit'];
        }

        return (float) $this->jurnalDetail()->sum('kredit');
    }

    /**
     * Hitung saldo akhir berjalan berdasarkan saldo normal akun.
     */
    public function getSaldoAkhirAttribute(): float
    {
        $saldoAwal = (float) $this->saldo_awal;
        $totalDebit = $this->total_debit;
        $totalKredit = $this->total_kredit;

        if ($this->saldo_normal === 'debit') {
            return $saldoAwal + $totalDebit - $totalKredit;
        }

        return $saldoAwal + $totalKredit - $totalDebit;
    }

    /**
     * Label kategori dalam format Bahasa Indonesia yang rapi.
     */
    public function getLabelKategoriAttribute(): string
    {
        return match ($this->kategori) {
            'aset' => '1 - Aset & Kas',
            'kewajiban' => '2 - Kewajiban / Utang',
            'ekuitas' => '3 - Ekuitas & Modal',
            'pendapatan' => '4 - Pendapatan',
            'beban' => '5 - Beban Operasional',
            default => ucfirst($this->kategori),
        };
    }
}
