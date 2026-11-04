<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\DapatDicariMeili;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model BospLampiranPdf - Berkas Lampiran PDF Terstruktur BOSP.
 */
class BospLampiranPdf extends Model
{
    use DapatDicariMeili, HasFactory;

    protected $table = 'bosp_lampiran_pdf';

    public array $kolomPencarianFallback = [
        'judul_dokumen',
        'nomor_surat_berkas',
        'kategori_lampiran',
        'nama_rekanan',
        'rincian_item',
        'isi_teks_dokumen',
        'tahun_anggaran',
    ];

    public function keArrayPencarian(): array
    {
        return [
            'id' => $this->id,
            'tahun_anggaran' => $this->tahun_anggaran,
            'tahap' => $this->tahap,
            'kategori_lampiran' => $this->kategori_lampiran,
            'judul_dokumen' => $this->judul_dokumen,
            'nomor_surat_berkas' => $this->nomor_surat_berkas,
            'nama_rekanan' => $this->nama_rekanan,
            'rincian_item' => $this->rincian_item,
            'isi_teks_dokumen' => $this->isi_teks_dokumen,
            'tanggal_berkas' => $this->tanggal_berkas ? (string) $this->tanggal_berkas : null,
            'file_pdf_path' => $this->file_pdf_path,
        ];
    }

    public const KATEGORI_DAFTAR = [
        'sk_tim' => [
            'label' => '1. SK Tim Manajemen BOSP',
            'deskripsi' => 'Surat Keputusan Kepala PKBM tentang Pembentukan Tim Pengelola Dana BOSP',
            'wajib' => true,
            'urutan' => 1,
            'icon' => 'users',
        ],
        'sptjm' => [
            'label' => '2. Lembar Pengesahan & SPTJM Bermaterai',
            'deskripsi' => 'Surat Pernyataan Tanggung Jawab Mutlak (SPTJM) bermaterai Rp 10.000',
            'wajib' => true,
            'urutan' => 2,
            'icon' => 'shield',
        ],
        'rkas' => [
            'label' => '3. Rencana Kegiatan & Anggaran (RKAS / RAPB)',
            'deskripsi' => 'Dokumen RKAS/RAPB yang telah disahkan Dinas Pendidikan',
            'wajib' => true,
            'urutan' => 3,
            'icon' => 'document',
        ],
        'rekening_bank' => [
            'label' => '4. Rekening Koran & Bukti Salur Bank',
            'deskripsi' => 'Rekening koran bank penyalur yang memuat tanggal & nominal dana BOP masuk',
            'wajib' => true,
            'urutan' => 4,
            'icon' => 'credit-card',
        ],
        'kuitansi_nota' => [
            'label' => '5. Kuitansi & Faktur Nota Belanja SPJ',
            'deskripsi' => 'Kumpulan kuitansi resmi, nota belanja barang/jasa, dan tanda terima honor',
            'wajib' => true,
            'urutan' => 5,
            'icon' => 'receipt',
        ],
        'setor_pajak' => [
            'label' => '6. Bukti Setor Pajak (NTPN / e-Billing)',
            'deskripsi' => 'Bukti Penerimaan Negara (BPN/NTPN) untuk PPh 21, PPh 22, PPh 23, dan PPN',
            'wajib' => true,
            'urutan' => 6,
            'icon' => 'currency',
        ],
        'bast_dokumentasi' => [
            'label' => '7. BAST & Dokumentasi Foto Hasil Belanja',
            'deskripsi' => 'Berita Acara Serah Terima hasil belanja & foto dokumentasi fisik kegiatan',
            'wajib' => true,
            'urutan' => 7,
            'icon' => 'camera',
        ],
        'lainnya' => [
            'label' => '8. Berkas Tambahan / Surat Pengantar',
            'deskripsi' => 'Surat pengantar ke dinas atau dokumen pelengkap kearsipan lainnya',
            'wajib' => false,
            'urutan' => 8,
            'icon' => 'folder',
        ],
    ];

    protected $fillable = [
        'tahun_anggaran',
        'tahap',
        'kategori_lampiran',
        'judul_dokumen',
        'nomor_surat_berkas',
        'tanggal_berkas',
        'nama_rekanan',
        'rincian_item',
        'isi_teks_dokumen',
        'file_pdf_path',
        'ukuran_file_byte',
        'jumlah_halaman',
        'urutan',
        'is_wajib',
        'diunggah_oleh',
    ];

    protected function casts(): array
    {
        return [
            'tahun_anggaran' => 'integer',
            'tanggal_berkas' => 'date',
            'ukuran_file_byte' => 'integer',
            'jumlah_halaman' => 'integer',
            'urutan' => 'integer',
            'is_wajib' => 'boolean',
        ];
    }

    public function pengunggah(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'diunggah_oleh');
    }

    public function masterKategori(): BelongsTo
    {
        return $this->belongsTo(BospKategori::class, 'kategori_lampiran', 'kode');
    }

    public function getUkuranFormattedAttribute(): string
    {
        $bytes = $this->ukuran_file_byte;
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 2).' MB';
        }

        return round($bytes / 1024, 1).' KB';
    }

    public function getUrlDownloadAttribute(): string
    {
        if (\Illuminate\Support\Facades\Route::has('admin.bosp.lampiran.pratinjau')) {
            return route('admin.bosp.lampiran.pratinjau', $this->id);
        }

        return asset('storage/'.$this->file_pdf_path);
    }

    public function getLabelKategoriAttribute(): string
    {
        $daftar = BospKategori::ambilDaftar();

        return $daftar[$this->kategori_lampiran]['label'] ?? ucfirst(str_replace('_', ' ', $this->kategori_lampiran));
    }
}
