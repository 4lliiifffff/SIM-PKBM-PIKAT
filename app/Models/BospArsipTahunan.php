<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BospArsipTahunan extends Model
{
    use HasFactory;

    protected $table = 'bosp_arsip_tahunan';

    protected $fillable = [
        'tahun_anggaran',
        'tahap',
        'kategori_dokumen',
        'judul_dokumen',
        'nomor_dokumen',
        'tanggal_dokumen',
        'file_url',
        'ukuran_file',
        'tipe_mime',
        'keterangan',
        'diunggah_oleh',
        'status_verifikasi',
    ];

    protected $casts = [
        'tahun_anggaran'  => 'integer',
        'tanggal_dokumen' => 'date',
        'ukuran_file'     => 'integer',
    ];

    /**
     * Daftar Kategori Resmi Berkas Scan Arsip Tahunan BOSP
     */
    public const KATEGORI_ARSIP = [
        'lpj_lengkap_ttd' => [
            'label'     => '1. Scan Bundel Lengkap Dokumen LPJ (Cover s.d. Lampiran)',
            'deskripsi' => 'Berkas LPJ fisik utuh yang telah dijilid, ditandatangani Kepala Sekolah & Bendahara, serta dicap basah.',
            'wajib'     => true,
            'ikon'      => 'book',
        ],
        'sptjm_materai' => [
            'label'     => '2. Scan SPTJM Bermaterai 10.000',
            'deskripsi' => 'Surat Pernyataan Tanggung Jawab Mutlak asli bermaterai Rp10.000 bertanda tangan basah.',
            'wajib'     => true,
            'ikon'      => 'shield-check',
        ],
        'surat_tanda_terima_dinas' => [
            'label'     => '3. Scan Surat Pengantar & Tanda Terima Dinas',
            'deskripsi' => 'Lembar pengantar resmi dan bukti tanda terima/ekspedisi penyerahan LPJ ke Dinas Pendidikan / Sudin.',
            'wajib'     => true,
            'ikon'      => 'document-text',
        ],
        'rekening_koran_bank' => [
            'label'     => '4. Scan Rekening Koran Bank BOP',
            'deskripsi' => 'Rekening koran cetak resmi dari bank operasional penampung dana BOP (Bank DKI/lainnya) per semester.',
            'wajib'     => true,
            'ikon'      => 'credit-card',
        ],
        'bku_buku_pembantu_ttd' => [
            'label'     => '5. Scan BKU & Buku Pembantu Fisik Bertanda Tangan',
            'deskripsi' => 'Buku Kas Umum (BKU), Buku Kas Tunai, Buku Bank, dan Buku Rincian Objek Belanja fisik bertanda tangan.',
            'wajib'     => true,
            'ikon'      => 'table-cells',
        ],
        'bukti_setor_pajak_ntpn' => [
            'label'     => '6. Scan Bukti Penerimaan Negara (BPN / NTPN Pajak)',
            'deskripsi' => 'Bukti cetak setoran pajak PPh 21, PPh 22, PPh 23, dan PPN resmi dari bank/kantor pos dengan kode NTPN sah.',
            'wajib'     => true,
            'ikon'      => 'receipt-percent',
        ],
        'bundel_kuitansi_spj' => [
            'label'     => '7. Scan Bundel Kwitansi & Faktur SPJ Belanja Fisik',
            'deskripsi' => 'Kumpulan scan kwitansi bermaterai rekanan toko, nota/faktur pembelian, dan foto dokumentasi barang fisik.',
            'wajib'     => true,
            'ikon'      => 'paper-clip',
        ],
        'rkas_berita_acara' => [
            'label'     => '8. Scan RKAS & Berita Acara Rapat Penetapan',
            'deskripsi' => 'Dokumen Rencana Kegiatan dan Anggaran Satuan tahunan serta Berita Acara musyawarah bersama komite.',
            'wajib'     => true,
            'ikon'      => 'clipboard-document-list',
        ],
        'dokumen_pendukung_lain' => [
            'label'     => '9. Dokumen Pendukung / LHP Monev / Audit Dinas',
            'deskripsi' => 'Laporan Hasil Pemeriksaan (LHP) Inspektorat/BPK, Berita Acara Monitoring & Evaluasi Dinas, atau SK pendukung.',
            'wajib'     => false,
            'ikon'      => 'folder-open',
        ],
    ];

    public function pengunggah(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'diunggah_oleh');
    }

    public function getLabelKategoriAttribute(): string
    {
        return self::KATEGORI_ARSIP[$this->kategori_dokumen]['label'] ?? ucwords(str_replace('_', ' ', $this->kategori_dokumen));
    }

    public function getUkuranFormattedAttribute(): string
    {
        if (!$this->ukuran_file) {
            return '-';
        }

        $bytes = $this->ukuran_file;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' B';
    }

    public function isPdf(): bool
    {
        return str_contains((string) $this->tipe_mime, 'pdf') || str_ends_with(strtolower($this->file_url), '.pdf');
    }

    public function isImage(): bool
    {
        return str_contains((string) $this->tipe_mime, 'image') ||
            preg_match('/\.(jpg|jpeg|png|webp)$/i', $this->file_url) === 1;
    }
}
