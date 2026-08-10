<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model PesanMasuk — pesan dari widget kontak publik.
 *
 * @property int    $id
 * @property string $kategori       calon_siswa|orang_tua|lembaga|umum
 * @property string $nama_pengirim
 * @property string $nomor_wa
 * @property string|null $daerah_asal
 * @property string|null $domisili_saat_ini
 * @property \Carbon\Carbon|null $tanggal_lahir
 * @property bool   $apakah_luar_negeri
 * @property string|null $tujuan_program
 * @property string|null $isi_pesan
 * @property string|null $nama_instansi
 * @property string $status         belum_dibalas|sudah_dibalas|dikonversi_pmb|diarsipkan
 * @property \Carbon\Carbon|null $dikonversi_pada
 */
class PesanMasuk extends Model
{
    use HasFactory;

    protected $table    = 'pesan_masuk';
    protected $fillable = [
        'kategori',
        'nama_pengirim',
        'nomor_wa',
        'daerah_asal',
        'domisili_saat_ini',
        'tanggal_lahir',
        'apakah_luar_negeri',
        'tujuan_program',
        'isi_pesan',
        'nama_instansi',
        'status',
        'dikonversi_pada',
        'catatan_admin',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir'      => 'date',
            'apakah_luar_negeri' => 'boolean',
            'dikonversi_pada'    => 'datetime',
        ];
    }

    // =========================================================
    // SCOPES
    // =========================================================

    public function scopeBelumDibalas($query)
    {
        return $query->where('status', 'belum_dibalas');
    }

    public function scopeAktif($query)
    {
        return $query->whereNotIn('status', ['diarsipkan']);
    }

    // =========================================================
    // ACCESSORS
    // =========================================================

    /**
     * Label status dalam Bahasa Indonesia.
     */
    public function getLabelStatusAttribute(): string
    {
        return match ($this->status) {
            'belum_dibalas'  => 'Belum Dibalas',
            'sudah_dibalas'  => 'Sudah Dibalas',
            'dikonversi_pmb' => 'Dikonversi ke PMB',
            'diarsipkan'     => 'Diarsipkan',
            default          => ucfirst($this->status),
        };
    }

    /**
     * Kelas CSS lencana status.
     */
    public function getKelasLencanaAttribute(): string
    {
        return match ($this->status) {
            'belum_dibalas'  => 'lencana lencana-kuning lencana-dot',
            'sudah_dibalas'  => 'lencana lencana-emerald lencana-dot',
            'dikonversi_pmb' => 'lencana lencana-biru lencana-dot',
            'diarsipkan'     => 'lencana lencana-abu lencana-dot',
            default          => 'lencana lencana-abu',
        };
    }

    /**
     * Label kategori dalam Bahasa Indonesia.
     */
    public function getLabelKategoriAttribute(): string
    {
        return match ($this->kategori) {
            'calon_siswa' => 'Calon Warga Belajar',
            'orang_tua'   => 'Orang Tua / Wali',
            'lembaga'     => 'Lembaga / Mitra',
            'umum'        => 'Informasi Umum',
            default       => ucfirst($this->kategori),
        };
    }
}
