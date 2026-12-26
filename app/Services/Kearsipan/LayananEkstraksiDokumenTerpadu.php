<?php

declare(strict_types=1);

namespace App\Services\Kearsipan;

use App\Services\Keamanan\LayananOtorisasiBerkas;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Smalot\PdfParser\Parser as SmalotPdfParser;
use Throwable;

/**
 * Service terpadu untuk ekstraksi teks dokumen fisik, PDF, dan kearsipan SIMPIKAT.
 */
class LayananEkstraksiDokumenTerpadu
{
    /**
     * Ekstrak teks dari file dokumen (PDF, teks, dsb).
     *
     * @param  string  $path  File path absolut atau relative terhadap storage disk 'public'.
     * @return string Teks hasil ekstraksi yang telah dibersihkan.
     */
    public function ekstrakTeksDariBerkas(string $path): string
    {
        $realPath = $this->resolvePath($path);

        if (! $realPath || ! file_exists($realPath)) {
            return '';
        }

        $ekstensi = strtolower(pathinfo($realPath, PATHINFO_EXTENSION));

        if ($ekstensi === 'pdf') {
            return $this->ekstrakDariPdf($realPath);
        }

        if (in_array($ekstensi, ['txt', 'csv', 'json', 'log'], true)) {
            $konten = @file_get_contents($realPath);

            return $this->bersihkanTeks($konten ?: '');
        }

        return '';
    }

    /**
     * Ekstrak teks dari file PDF menggunakan smalot/pdfparser dengan fallback regex stream.
     */
    public function ekstrakTeksPdf(string $pdfPath): string
    {
        return $this->ekstrakDariPdf($pdfPath);
    }

    /**
     * Ekstrak teks dari file PDF menggunakan smalot/pdfparser dengan fallback regex stream.
     */
    public function ekstrakDariPdf(string $pdfPath): string
    {
        try {
            if (class_exists(SmalotPdfParser::class)) {
                $parser = new SmalotPdfParser;
                $pdf = $parser->parseFile($pdfPath);
                $text = $pdf->getText();

                if (! empty(trim($text))) {
                    return $this->bersihkanTeks($text);
                }
            }
        } catch (Throwable $e) {
            Log::info("Ekstraksi PDF parser gagal pada [{$pdfPath}], beralih ke fallback: ".$e->getMessage());
        }

        // Fallback: pembacaan stream mentah jika PDF terenkripsi ringan atau parser gagal
        return $this->ekstrakFallbackPdfStream($pdfPath);
    }

    /**
     * Ekstrak dan otomatis simpan ke kolom isi_teks_dokumen pada model Eloquent.
     */
    public function ekstrakDanSimpanKeModel(Model $model, string $pathBerkas, array $metadataTambahan = []): bool
    {
        $teksDokumen = $this->ekstrakTeksDariBerkas($pathBerkas);

        // Gabungkan dengan metadata tambahan jika ada (misal: nama rekanan, rincian item, nomor surat)
        $teksGabungan = $this->gabungkanDenganMetadata($teksDokumen, $metadataTambahan);

        if (empty(trim($teksGabungan))) {
            return false;
        }

        try {
            $model->isi_teks_dokumen = $teksGabungan;

            // Jika ada kolom rincian_item atau nama_rekanan
            if (! empty($metadataTambahan['nama_rekanan']) && isset($model->nama_rekanan)) {
                $model->nama_rekanan = $metadataTambahan['nama_rekanan'];
            }

            if (! empty($metadataTambahan['rincian_item']) && isset($model->rincian_item)) {
                $model->rincian_item = $metadataTambahan['rincian_item'];
            }

            $model->save();

            return true;
        } catch (Throwable $e) {
            Log::warning('Gagal menyimpan teks ekstraksi dokumen ke model: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Menggabungkan teks dokumen dengan rincian metadata teks manusia (nama toko, rincian barang).
     */
    public function gabungkanDenganMetadata(string $teksUtama, array $metadata): string
    {
        $potongan = [];

        if (! empty($metadata['nomor_kuitansi'])) {
            $potongan[] = 'Nomor Dokumen: '.$metadata['nomor_kuitansi'];
        }

        if (! empty($metadata['nama_rekanan'])) {
            $potongan[] = 'Pihak Rekanan / Toko: '.$metadata['nama_rekanan'];
        }

        if (! empty($metadata['rincian_item'])) {
            $potongan[] = 'Rincian Item / Uraian: '.$metadata['rincian_item'];
        }

        if (! empty($metadata['catatan'])) {
            $potongan[] = 'Catatan: '.$metadata['catatan'];
        }

        if (! empty(trim($teksUtama))) {
            $potongan[] = 'Isi Teks Berkas: '.$teksUtama;
        }

        return $this->bersihkanTeks(implode("\n", $potongan));
    }

    /**
     * Membersihkan teks dari karakter kontrol atau biner tak terbaca.
     */
    public function bersihkanTeks(string $teks): string
    {
        // Hilangkan karakter non-printable kecuali enter, tab, dan spasi
        $teksBersih = preg_replace('/[^\P{C}\n\r\t]+/u', ' ', $teks);
        // Rapikan spasi berlebih
        $teksBersih = preg_replace('/[ \t]+/', ' ', (string) $teksBersih);
        // Rapikan baris kosong beruntun
        $teksBersih = preg_replace('/\n{3,}/', "\n\n", (string) $teksBersih);

        return trim((string) $teksBersih);
    }

    /**
     * Fallback membaca stream PDF dengan dekompresi gzuncompress.
     */
    protected function ekstrakFallbackPdfStream(string $pdfPath): string
    {
        $content = @file_get_contents($pdfPath);
        if (! $content) {
            return '';
        }

        $hasil = [];

        // Cari blok stream
        if (preg_match_all('/stream[\r\n]+(.*?)[\r\n]+endstream/is', $content, $matches)) {
            foreach ($matches[1] as $stream) {
                $uncompressed = @gzuncompress($stream);
                $teks = $uncompressed !== false ? $uncompressed : $stream;

                // Cari teks dalam tanda kurung kurawal PDF (text)
                if (preg_match_all('/\((.*?)\)[\r\n\s]*T[jJ]/s', $teks, $textMatches)) {
                    $hasil[] = implode(' ', $textMatches[1]);
                }
            }
        }

        return $this->bersihkanTeks(implode(' ', $hasil));
    }

    /**
     * Resolve path lokal disk.
     */
    protected function resolvePath(string $path): ?string
    {
        if (file_exists($path)) {
            return $path;
        }

        $fisik = LayananOtorisasiBerkas::pathFisik($path);
        if ($fisik !== null) {
            return $fisik;
        }

        if (Storage::disk('local')->exists($path)) {
            return Storage::disk('local')->path($path);
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->path($path);
        }

        $publicStorage = public_path('storage/'.ltrim($path, '/'));
        if (file_exists($publicStorage)) {
            return $publicStorage;
        }

        return null;
    }
}
