<?php

declare(strict_types=1);

namespace App\Services\Spreadsheet;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;
use RuntimeException;
use XMLReader;
use XMLWriter;
use ZipArchive;

/**
 * Engine pembaca dan penulis Spreadsheet (.xlsx OOXML dan .csv) native PHP tanpa dependensi eksternal.
 * Mendukung multi-sheet, style teks '@' (anti-notasi ilmiah NIK/NISN/WA), deteksi tanggal serial Excel,
 * freeze header row, proteksi anti-XXE, batas dekompresi anti-Zip Bomb, dan anti-Formula Injection.
 */
class LayananExcelRingan
{
    private const MAX_XML_ENTRY_BYTES = 31457280; // 30 MB per entri XML

    private const MAX_TOTAL_XML_BYTES = 41943040; // 40 MB total dekompresi

    /**
     * Built-in Excel numFmtId yang merepresentasikan tanggal / waktu.
     *
     * @var array<int, int>
     */
    private const BUILTIN_DATE_FMT_IDS = [
        14, 15, 16, 17, 18, 19, 20, 21, 22,
        27, 28, 29, 30, 31, 32, 33, 34, 35, 36,
        45, 46, 47, 50, 51, 52, 53, 54, 55, 56, 57, 58,
    ];

    /**
     * Baca berkas spreadsheet (.xlsx atau .csv) menjadi array baris 2 dimensi (indeks 0-based per kolom).
     *
     * @return array{
     *     format: string,
     *     nama_sheet: string,
     *     baris: array<int, array<int, string>>,
     *     terpotong_batas: bool
     * }
     */
    public function bacaFile(string $path, ?string $ekstensi = null, int $maksBaris = 550): array
    {
        if (! is_file($path) || ! is_readable($path)) {
            throw new InvalidArgumentException('Berkas spreadsheet tidak ditemukan atau tidak dapat dibaca.');
        }

        $ext = strtolower(trim((string) ($ekstensi ?: pathinfo($path, PATHINFO_EXTENSION))));

        if ($ext === 'xls') {
            throw new InvalidArgumentException(
                'Format Excel lama (.xls / Excel 97-2003) tidak didukung secara langsung. '
                .'Silakan buka berkas di Microsoft Excel lalu simpan ulang (Save As) sebagai Excel Workbook (.xlsx) atau CSV (UTF-8).'
            );
        }

        if ($ext === 'csv' || $ext === 'txt') {
            return $this->bacaCsv($path, $maksBaris);
        }

        if ($ext === 'xlsx') {
            return $this->bacaXlsx($path, $maksBaris);
        }

        throw new InvalidArgumentException('Format berkas tidak didukung. Gunakan berkas Excel (.xlsx) atau CSV (.csv).');
    }

    /**
     * Baca berkas CSV dengan auto-deteksi UTF-8 BOM dan delimiter (, / ; / tab).
     *
     * @return array{format: string, nama_sheet: string, baris: array<int, array<int, string>>, terpotong_batas: bool}
     */
    private function bacaCsv(string $path, int $maksBaris): array
    {
        $handle = fopen($path, 'rb');
        if ($handle === false) {
            throw new RuntimeException('Gagal membuka berkas CSV.');
        }

        try {
            $barisPertama = fgets($handle);
            if ($barisPertama === false) {
                return [
                    'format' => 'csv',
                    'nama_sheet' => 'CSV',
                    'baris' => [],
                    'terpotong_batas' => false,
                ];
            }

            // Hapus UTF-8 BOM jika ada
            $barisPertamaBersih = preg_replace('/^\xEF\xBB\xBF/', '', $barisPertama) ?? $barisPertama;
            $delimiter = $this->deteksiDelimiterCsv($barisPertamaBersih);

            rewind($handle);
            // Lewati 3 byte BOM jika ada
            $bom = fread($handle, 3);
            if ($bom !== "\xEF\xBB\xBF") {
                rewind($handle);
            }

            $baris = [];
            $terpotong = false;
            $jumlahBaris = 0;

            while (($row = fgetcsv($handle, 0, $delimiter, '"', '')) !== false) {
                if ($row === [null]) {
                    continue;
                }

                $bersih = array_map(function ($sel): string {
                    $str = (string) ($sel ?? '');
                    if (! mb_check_encoding($str, 'UTF-8')) {
                        $str = (string) mb_convert_encoding($str, 'UTF-8', 'Windows-1252,ISO-8859-1');
                    }

                    return trim($str);
                }, $row);

                // Lewati baris yang 100% kosong
                if (implode('', $bersih) === '') {
                    continue;
                }

                $jumlahBaris++;
                if ($jumlahBaris > $maksBaris) {
                    $terpotong = true;
                    break;
                }

                $baris[] = $bersih;
            }

            return [
                'format' => 'csv',
                'nama_sheet' => 'CSV',
                'baris' => $baris,
                'terpotong_batas' => $terpotong,
            ];
        } finally {
            fclose($handle);
        }
    }

    /**
     * Deteksi delimiter CSV terbaik dari baris header pertama.
     */
    private function deteksiDelimiterCsv(string $barisHeader): string
    {
        $kandidat = [
            ',' => substr_count($barisHeader, ','),
            ';' => substr_count($barisHeader, ';'),
            "\t" => substr_count($barisHeader, "\t"),
        ];

        arsort($kandidat);
        $terbaik = array_key_first($kandidat);

        return ($terbaik !== null && $kandidat[$terbaik] > 0) ? $terbaik : ',';
    }

    /**
     * Baca berkas OOXML .xlsx secara aman dengan validasi magic bytes, batas ukuran XML, dan anti-XXE.
     *
     * @return array{format: string, nama_sheet: string, baris: array<int, array<int, string>>, terpotong_batas: bool}
     */
    private function bacaXlsx(string $path, int $maksBaris): array
    {
        // Validasi magic bytes ZIP (PK\x03\x04)
        $fh = fopen($path, 'rb');
        $magic = $fh ? fread($fh, 4) : '';
        if ($fh) {
            fclose($fh);
        }
        if ($magic !== "PK\x03\x04") {
            throw new InvalidArgumentException('Berkas .xlsx tidak valid atau rusak (signature ZIP OOXML tidak sesuai).');
        }

        $zip = new ZipArchive;
        if ($zip->open($path) !== true) {
            throw new InvalidArgumentException('Gagal membuka arsip berkas .xlsx. Pastikan berkas tidak terenkripsi kata sandi.');
        }

        try {
            // Cek total ukuran dekompresi untuk proteksi anti-Zip Bomb
            $totalUncompressed = 0;
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $stat = $zip->statIndex($i);
                if (! is_array($stat)) {
                    continue;
                }
                $size = (int) ($stat['size'] ?? 0);
                if ($size > self::MAX_XML_ENTRY_BYTES) {
                    throw new InvalidArgumentException('Ukuran internal berkas .xlsx melebihi batas keamanan (30 MB per lembar).');
                }
                $totalUncompressed += $size;
                if ($totalUncompressed > self::MAX_TOTAL_XML_BYTES) {
                    throw new InvalidArgumentException('Total ukuran dekompresi berkas .xlsx melebihi batas keamanan (40 MB).');
                }
            }

            // 1. Tentukan lembar kerja target dan sistem tanggal (1900 vs 1904)
            [$sheetPath, $namaSheet, $date1904] = $this->resolusiSheetUtama($zip);

            // 2. Baca sharedStrings.xml (bila ada)
            $sharedStrings = $this->bacaSharedStrings($zip);

            // 3. Baca styles.xml untuk mendeteksi index style tanggal Excel
            $dateStyleIndices = $this->bacaIndeksStyleTanggal($zip);

            // 4. Parse worksheet XML secara streaming
            $sheetXml = $zip->getFromName($sheetPath);
            if ($sheetXml === false) {
                throw new InvalidArgumentException('Lembar kerja utama di dalam berkas .xlsx tidak ditemukan.');
            }

            [$baris, $terpotong] = $this->parseWorksheetXml($sheetXml, $sharedStrings, $dateStyleIndices, $date1904, $maksBaris);

            return [
                'format' => 'xlsx',
                'nama_sheet' => $namaSheet,
                'baris' => $baris,
                'terpotong_batas' => $terpotong,
            ];
        } finally {
            $zip->close();
        }
    }

    /**
     * Resolusi path worksheet utama: prioritaskan sheet bernama 'Data_Buku_Induk', atau sheet pertama.
     *
     * @return array{0: string, 1: string, 2: bool}
     */
    private function resolusiSheetUtama(ZipArchive $zip): array
    {
        $workbookXml = $zip->getFromName('xl/workbook.xml');
        $relsXml = $zip->getFromName('xl/_rels/workbook.xml.rels');

        if ($workbookXml === false) {
            if ($zip->locateName('xl/worksheets/sheet1.xml') !== false) {
                return ['xl/worksheets/sheet1.xml', 'Sheet1', false];
            }
            throw new InvalidArgumentException('Struktur xl/workbook.xml tidak ditemukan di dalam berkas .xlsx.');
        }

        $date1904 = false;
        $sheets = [];

        $reader = new XMLReader;
        $prevErrors = libxml_use_internal_errors(true);
        try {
            $reader->XML($workbookXml, 'UTF-8', LIBXML_NONET | LIBXML_NOCDATA);
            while ($reader->read()) {
                if ($reader->nodeType !== XMLReader::ELEMENT) {
                    continue;
                }
                if ($reader->localName === 'workbookPr') {
                    $val = $reader->getAttribute('date1904');
                    if ($val === '1' || strtolower((string) $val) === 'true') {
                        $date1904 = true;
                    }
                } elseif ($reader->localName === 'sheet') {
                    $name = (string) ($reader->getAttribute('name') ?? 'Sheet1');
                    $rid = (string) ($reader->getAttributeNs('id', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships')
                        ?? $reader->getAttribute('r:id')
                        ?? '');
                    $sheets[] = ['name' => $name, 'rid' => $rid];
                }
            }
        } finally {
            $reader->close();
            libxml_clear_errors();
            libxml_use_internal_errors($prevErrors);
        }

        $relMap = [];
        if ($relsXml !== false) {
            $relReader = new XMLReader;
            $prevErrors2 = libxml_use_internal_errors(true);
            try {
                $relReader->XML($relsXml, 'UTF-8', LIBXML_NONET | LIBXML_NOCDATA);
                while ($relReader->read()) {
                    if ($relReader->nodeType === XMLReader::ELEMENT && $relReader->localName === 'Relationship') {
                        $id = (string) ($relReader->getAttribute('Id') ?? '');
                        $target = (string) ($relReader->getAttribute('Target') ?? '');
                        if ($id !== '' && $target !== '') {
                            $relMap[$id] = ltrim(str_replace('\\', '/', $target), '/');
                        }
                    }
                }
            } finally {
                $relReader->close();
                libxml_clear_errors();
                libxml_use_internal_errors($prevErrors2);
            }
        }

        // Pilih sheet 'Data_Buku_Induk' jika tersedia, selain itu sheet pertama
        $terpilih = $sheets[0] ?? ['name' => 'Sheet1', 'rid' => ''];
        foreach ($sheets as $s) {
            if (strtolower(trim($s['name'])) === 'data_buku_induk') {
                $terpilih = $s;
                break;
            }
        }

        $targetPath = $relMap[$terpilih['rid']] ?? 'worksheets/sheet1.xml';
        if (! str_starts_with($targetPath, 'xl/')) {
            $targetPath = 'xl/'.ltrim($targetPath, '/');
        }
        $targetPath = preg_replace('#/+#', '/', $targetPath) ?? 'xl/worksheets/sheet1.xml';

        if ($zip->locateName($targetPath) === false) {
            $targetPath = 'xl/worksheets/sheet1.xml';
        }

        return [$targetPath, $terpilih['name'], $date1904];
    }

    /**
     * Baca tabel xl/sharedStrings.xml.
     *
     * @return array<int, string>
     */
    private function bacaSharedStrings(ZipArchive $zip): array
    {
        $xml = $zip->getFromName('xl/sharedStrings.xml');
        if ($xml === false) {
            return [];
        }

        $strings = [];
        $reader = new XMLReader;
        $prevErrors = libxml_use_internal_errors(true);
        try {
            $reader->XML($xml, 'UTF-8', LIBXML_NONET | LIBXML_NOCDATA);
            $sedangDiSi = false;
            $buffer = '';

            while ($reader->read()) {
                if ($reader->nodeType === XMLReader::ELEMENT && $reader->localName === 'si') {
                    $sedangDiSi = true;
                    $buffer = '';
                    if ($reader->isEmptyElement) {
                        $strings[] = '';
                        $sedangDiSi = false;
                    }
                } elseif ($sedangDiSi && $reader->nodeType === XMLReader::ELEMENT && $reader->localName === 't') {
                    $buffer .= $reader->readString();
                } elseif ($reader->nodeType === XMLReader::END_ELEMENT && $reader->localName === 'si') {
                    $strings[] = $buffer;
                    $sedangDiSi = false;
                    $buffer = '';
                }
            }
        } finally {
            $reader->close();
            libxml_clear_errors();
            libxml_use_internal_errors($prevErrors);
        }

        return $strings;
    }

    /**
     * Baca xl/styles.xml untuk mengetahui index style (`s="..."`) mana saja yang bertipe tanggal.
     *
     * @return array<int, bool>
     */
    private function bacaIndeksStyleTanggal(ZipArchive $zip): array
    {
        $xml = $zip->getFromName('xl/styles.xml');
        if ($xml === false) {
            return [];
        }

        $customNumFmts = [];
        $dateStyles = [];
        $diCellXfs = false;
        $xfIndex = 0;

        $reader = new XMLReader;
        $prevErrors = libxml_use_internal_errors(true);
        try {
            $reader->XML($xml, 'UTF-8', LIBXML_NONET | LIBXML_NOCDATA);
            while ($reader->read()) {
                if ($reader->nodeType === XMLReader::ELEMENT) {
                    if ($reader->localName === 'numFmt') {
                        $id = (int) ($reader->getAttribute('numFmtId') ?? 0);
                        $code = (string) ($reader->getAttribute('formatCode') ?? '');
                        if ($id > 0) {
                            $customNumFmts[$id] = $code;
                        }
                    } elseif ($reader->localName === 'cellXfs') {
                        $diCellXfs = true;
                        $xfIndex = 0;
                    } elseif ($diCellXfs && $reader->localName === 'xf') {
                        $numFmtId = (int) ($reader->getAttribute('numFmtId') ?? 0);
                        $isDate = in_array($numFmtId, self::BUILTIN_DATE_FMT_IDS, true);
                        if (! $isDate && isset($customNumFmts[$numFmtId])) {
                            $isDate = $this->adalahFormatTanggalCustom($customNumFmts[$numFmtId]);
                        }
                        if ($isDate) {
                            $dateStyles[$xfIndex] = true;
                        }
                        $xfIndex++;
                    }
                } elseif ($reader->nodeType === XMLReader::END_ELEMENT && $reader->localName === 'cellXfs') {
                    $diCellXfs = false;
                }
            }
        } finally {
            $reader->close();
            libxml_clear_errors();
            libxml_use_internal_errors($prevErrors);
        }

        return $dateStyles;
    }

    /**
     * Deteksi apakah formatCode Excel custom merepresentasikan tanggal.
     */
    private function adalahFormatTanggalCustom(string $formatCode): bool
    {
        // Hapus teks literal dalam tanda kutip dan kode warna/locale dalam kurung siku
        $bersih = preg_replace('/"[^"]*"|\[[^\]]*\]/', '', $formatCode) ?? $formatCode;
        $bersih = strtolower($bersih);

        // Format teks '@' atau angka biasa '0', '#' bukan tanggal
        if (str_contains($bersih, '@') || (! str_contains($bersih, 'y') && ! str_contains($bersih, 'd'))) {
            return false;
        }

        return (bool) preg_match('/[ymd]/', $bersih);
    }

    /**
     * Parse worksheet XML menjadi array baris terurut dengan pengisian sel kosong akurat.
     *
     * @param  array<int, string>  $sharedStrings
     * @param  array<int, bool>  $dateStyleIndices
     * @return array{0: array<int, array<int, string>>, 1: bool}
     */
    private function parseWorksheetXml(
        string $sheetXml,
        array $sharedStrings,
        array $dateStyleIndices,
        bool $date1904,
        int $maksBaris
    ): array {
        $barisHasil = [];
        $terpotong = false;

        $reader = new XMLReader;
        $prevErrors = libxml_use_internal_errors(true);
        try {
            $reader->XML($sheetXml, 'UTF-8', LIBXML_NONET | LIBXML_NOCDATA);
            $rowAktif = [];
            $maxColIdx = -1;
            $sedangDiRow = false;
            $cellType = '';
            $cellStyleIdx = -1;
            $cellColIdx = -1;
            $cellValue = '';
            $sedangDiCell = false;

            while ($reader->read()) {
                if ($reader->nodeType === XMLReader::ELEMENT) {
                    if ($reader->localName === 'row') {
                        $sedangDiRow = true;
                        $rowAktif = [];
                        $maxColIdx = -1;
                    } elseif ($sedangDiRow && $reader->localName === 'c') {
                        $sedangDiCell = true;
                        $ref = (string) ($reader->getAttribute('r') ?? '');
                        $cellType = (string) ($reader->getAttribute('t') ?? '');
                        $styleAttr = $reader->getAttribute('s');
                        $cellStyleIdx = $styleAttr !== null ? (int) $styleAttr : -1;
                        $cellColIdx = $ref !== '' ? $this->referensiKolomKeIndeks($ref) : ($maxColIdx + 1);
                        $cellValue = '';

                        if ($reader->isEmptyElement) {
                            $sedangDiCell = false;
                        }
                    } elseif ($sedangDiCell && $reader->localName === 'v') {
                        $cellValue = $reader->readString();
                    } elseif ($sedangDiCell && $reader->localName === 't') {
                        $cellValue .= $reader->readString();
                    }
                } elseif ($reader->nodeType === XMLReader::END_ELEMENT) {
                    if ($reader->localName === 'c' && $sedangDiCell) {
                        $nilaiFinal = $this->resolusiNilaiSel(
                            $cellValue,
                            $cellType,
                            $cellStyleIdx,
                            $sharedStrings,
                            $dateStyleIndices,
                            $date1904
                        );
                        if ($cellColIdx >= 0) {
                            $rowAktif[$cellColIdx] = $nilaiFinal;
                            if ($cellColIdx > $maxColIdx) {
                                $maxColIdx = $cellColIdx;
                            }
                        }
                        $sedangDiCell = false;
                    } elseif ($reader->localName === 'row' && $sedangDiRow) {
                        $sedangDiRow = false;
                        if ($maxColIdx >= 0) {
                            $barisRata = [];
                            $adaIsi = false;
                            for ($c = 0; $c <= $maxColIdx; $c++) {
                                $val = trim((string) ($rowAktif[$c] ?? ''));
                                if ($val !== '') {
                                    $adaIsi = true;
                                }
                                $barisRata[] = $val;
                            }

                            if ($adaIsi) {
                                if (count($barisHasil) >= $maksBaris) {
                                    $terpotong = true;
                                    break;
                                }
                                $barisHasil[] = $barisRata;
                            }
                        }
                    }
                }
            }
        } finally {
            $reader->close();
            libxml_clear_errors();
            libxml_use_internal_errors($prevErrors);
        }

        return [$barisHasil, $terpotong];
    }

    /**
     * Konversi nilai sel mentah XML sesuai tipe (`s`, `inlineStr`, `b`, angka, atau tanggal serial Excel).
     *
     * @param  array<int, string>  $sharedStrings
     * @param  array<int, bool>  $dateStyleIndices
     */
    private function resolusiNilaiSel(
        string $raw,
        string $type,
        int $styleIdx,
        array $sharedStrings,
        array $dateStyleIndices,
        bool $date1904
    ): string {
        if ($type === 's') {
            $idx = (int) $raw;

            return trim((string) ($sharedStrings[$idx] ?? ''));
        }

        if ($type === 'inlineStr' || $type === 'str') {
            return trim($raw);
        }

        if ($type === 'b') {
            return $raw === '1' ? 'Ya' : 'Tidak';
        }

        if ($type === 'e') {
            return '';
        }

        $trimmed = trim($raw);
        if ($trimmed === '') {
            return '';
        }

        // Jika style sel adalah format tanggal Excel dan nilainya numerik masuk akal (tahun 1900 - 2150)
        if ($styleIdx >= 0 && isset($dateStyleIndices[$styleIdx]) && is_numeric($trimmed)) {
            $serial = (float) $trimmed;
            if ($serial >= 1 && $serial <= 100000) {
                $tgl = $this->konversiSerialTanggalExcel($serial, $date1904);
                if ($tgl !== null) {
                    return $tgl;
                }
            }
        }

        return $trimmed;
    }

    /**
     * Konversi bilangan serial tanggal Excel ke string 'Y-m-d'.
     */
    public function konversiSerialTanggalExcel(float $serial, bool $date1904 = false): ?string
    {
        try {
            $hari = (int) floor($serial);
            $base = $date1904
                ? new DateTimeImmutable('1904-01-01', new DateTimeZone('UTC'))
                : new DateTimeImmutable('1899-12-30', new DateTimeZone('UTC'));

            // Koreksi bug tahun kabisat 1900 pada Excel (serial < 60)
            if (! $date1904 && $hari > 0 && $hari < 60) {
                $hari += 1;
            }

            return $base->modify("+{$hari} days")->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Ubah referensi sel Excel (misal 'A1', 'AB12') menjadi indeks kolom 0-based.
     */
    private function referensiKolomKeIndeks(string $ref): int
    {
        if (! preg_match('/^([A-Z]+)/i', $ref, $m)) {
            return -1;
        }

        $huruf = strtoupper($m[1]);
        $indeks = 0;
        $panjang = strlen($huruf);
        for ($i = 0; $i < $panjang; $i++) {
            $indeks = ($indeks * 26) + (ord($huruf[$i]) - ord('A') + 1);
        }

        return $indeks - 1;
    }

    /**
     * Ubah indeks kolom 0-based menjadi huruf kolom Excel (0 -> A, 25 -> Z, 26 -> AA).
     */
    public static function indeksKeHurufKolom(int $indeks): string
    {
        $n = $indeks + 1;
        $huruf = '';
        while ($n > 0) {
            $sisa = ($n - 1) % 26;
            $huruf = chr(65 + $sisa).$huruf;
            $n = intdiv($n - 1, 26);
        }

        return $huruf;
    }

    /**
     * Sanitasi anti-Formula Injection (CSV/Excel DDE) untuk sel teks keluaran.
     */
    public static function sanitasiFormulaExcel(string $nilai): string
    {
        $teks = str_replace("\0", '', $nilai);
        if ($teks === '') {
            return '';
        }

        $awal = $teks[0];
        if (in_array($awal, ['=', '+', '@', "\t", "\r"], true)) {
            return "'".$teks;
        }

        // Tanda '-' hanya disanitasi bila bukan angka negatif valid
        if ($awal === '-' && ! is_numeric($teks)) {
            return "'".$teks;
        }

        return $teks;
    }

    /**
     * Tulis berkas .xlsx multi-sheet OOXML valid dengan styling header, freeze pane, dan format Teks '@'.
     *
     * Struktur setiap elemen `$sheets`:
     * [
     *   'nama' => 'Data_Buku_Induk',
     *   'header' => ['Col 1', 'Col 2'],
     *   'baris' => [['val1', 'val2'], ...],
     *   'lebar_kolom' => [20, 30], // opsional
     *   'kolom_teks' => [2, 3], // indeks kolom 0-based dengan format sel Teks '@'
     *   'baris_contoh' => [0, 1], // indeks baris data 0-based yang diberi highlight kuning lembut
     *   'kolom_error' => [24], // indeks kolom header yang diberi style merah (laporan error)
     * ]
     *
     * @param  array<int, array<string, mixed>>  $sheets
     */
    public function tulisXlsx(array $sheets, string $outputPath): string
    {
        if (empty($sheets)) {
            throw new InvalidArgumentException('Minimal harus ada 1 lembar kerja (sheet) untuk membuat berkas .xlsx.');
        }

        $dir = dirname($outputPath);
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $zip = new ZipArchive;
        if ($zip->open($outputPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Gagal membuat berkas .xlsx sementara pada server.');
        }

        try {
            $zip->addFromString('[Content_Types].xml', $this->xmlContentTypes(count($sheets)));
            $zip->addFromString('_rels/.rels', $this->xmlRootRels());
            $zip->addFromString('xl/workbook.xml', $this->xmlWorkbook($sheets));
            $zip->addFromString('xl/_rels/workbook.xml.rels', $this->xmlWorkbookRels(count($sheets)));
            $zip->addFromString('xl/styles.xml', $this->xmlStyles());

            foreach ($sheets as $idx => $sheet) {
                $sheetNo = $idx + 1;
                $zip->addFromString(
                    "xl/worksheets/sheet{$sheetNo}.xml",
                    $this->xmlWorksheet($sheet)
                );
            }
        } finally {
            $zip->close();
        }

        return $outputPath;
    }

    private function xmlContentTypes(int $jumlahSheet): string
    {
        $w = new XMLWriter;
        $w->openMemory();
        $w->startDocument('1.0', 'UTF-8', 'yes');
        $w->startElement('Types');
        $w->writeAttribute('xmlns', 'http://schemas.openxmlformats.org/package/2006/content-types');

        $defaults = [
            'rels' => 'application/vnd.openxmlformats-package.relationships+xml',
            'xml' => 'application/xml',
        ];
        foreach ($defaults as $ext => $ct) {
            $w->startElement('Default');
            $w->writeAttribute('Extension', $ext);
            $w->writeAttribute('ContentType', $ct);
            $w->endElement();
        }

        $overrides = [
            '/xl/workbook.xml' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml',
            '/xl/styles.xml' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml',
        ];
        for ($i = 1; $i <= $jumlahSheet; $i++) {
            $overrides["/xl/worksheets/sheet{$i}.xml"] = 'application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml';
        }
        foreach ($overrides as $part => $ct) {
            $w->startElement('Override');
            $w->writeAttribute('PartName', $part);
            $w->writeAttribute('ContentType', $ct);
            $w->endElement();
        }

        $w->endElement();

        return $w->outputMemory();
    }

    private function xmlRootRels(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            .'</Relationships>';
    }

    /**
     * @param  array<int, array<string, mixed>>  $sheets
     */
    private function xmlWorkbook(array $sheets): string
    {
        $w = new XMLWriter;
        $w->openMemory();
        $w->startDocument('1.0', 'UTF-8', 'yes');
        $w->startElement('workbook');
        $w->writeAttribute('xmlns', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
        $w->writeAttribute('xmlns:r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');
        $w->startElement('sheets');

        foreach ($sheets as $idx => $sheet) {
            $sheetNo = $idx + 1;
            $namaAman = preg_replace('/[:\\\\\/?\*\[\]]/', '_', (string) ($sheet['nama'] ?? "Sheet{$sheetNo}")) ?? "Sheet{$sheetNo}";
            $namaAman = mb_substr(trim($namaAman), 0, 31, 'UTF-8') ?: "Sheet{$sheetNo}";

            $w->startElement('sheet');
            $w->writeAttribute('name', $namaAman);
            $w->writeAttribute('sheetId', (string) $sheetNo);
            $w->writeAttribute('r:id', "rId{$sheetNo}");
            $w->endElement();
        }

        $w->endElement();
        $w->endElement();

        return $w->outputMemory();
    }

    private function xmlWorkbookRels(int $jumlahSheet): string
    {
        $w = new XMLWriter;
        $w->openMemory();
        $w->startDocument('1.0', 'UTF-8', 'yes');
        $w->startElement('Relationships');
        $w->writeAttribute('xmlns', 'http://schemas.openxmlformats.org/package/2006/relationships');

        for ($i = 1; $i <= $jumlahSheet; $i++) {
            $w->startElement('Relationship');
            $w->writeAttribute('Id', "rId{$i}");
            $w->writeAttribute('Type', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet');
            $w->writeAttribute('Target', "worksheets/sheet{$i}.xml");
            $w->endElement();
        }

        $styleId = $jumlahSheet + 1;
        $w->startElement('Relationship');
        $w->writeAttribute('Id', "rId{$styleId}");
        $w->writeAttribute('Type', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles');
        $w->writeAttribute('Target', 'styles.xml');
        $w->endElement();

        $w->endElement();

        return $w->outputMemory();
    }

    /**
     * Definisi style sheet OOXML:
     * 0: Normal (Calibri 11, border tipis)
     * 1: Header Navy PKBM (#1B3A78, putih bold, wrap text)
     * 2: Sel Teks '@' (numFmtId="49" - anti notasi ilmiah untuk NIK, NISN, NIS, WA)
     * 3: Baris Contoh (fill kuning lembut #FEF9C3, teks italic, format Teks '@')
     * 4: Header Error (fill merah tua #B91C1C, putih bold)
     * 5: Sel Catatan Error (fill merah lembut #FEE2E2, teks merah tua, wrap text)
     */
    private function xmlStyles(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<fonts count="4">'
            .'<font><sz val="11"/><name val="Calibri"/><color rgb="FF0F172A"/></font>'
            .'<font><b/><sz val="11"/><name val="Calibri"/><color rgb="FFFFFFFF"/></font>'
            .'<font><i/><sz val="10"/><name val="Calibri"/><color rgb="FF475569"/></font>'
            .'<font><b/><sz val="10"/><name val="Calibri"/><color rgb="FF991B1B"/></font>'
            .'</fonts>'
            .'<fills count="6">'
            .'<fill><patternFill patternType="none"/></fill>'
            .'<fill><patternFill patternType="gray125"/></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FF1B3A78"/><bgColor indexed="64"/></patternFill></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FFFEF9C3"/><bgColor indexed="64"/></patternFill></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FFB91C1C"/><bgColor indexed="64"/></patternFill></fill>'
            .'<fill><patternFill patternType="solid"><fgColor rgb="FFFEE2E2"/><bgColor indexed="64"/></patternFill></fill>'
            .'</fills>'
            .'<borders count="2">'
            .'<border><left/><right/><top/><bottom/><diagonal/></border>'
            .'<border>'
            .'<left style="thin"><color rgb="FFCBD5E1"/></left>'
            .'<right style="thin"><color rgb="FFCBD5E1"/></right>'
            .'<top style="thin"><color rgb="FFCBD5E1"/></top>'
            .'<bottom style="thin"><color rgb="FFCBD5E1"/></bottom>'
            .'<diagonal/>'
            .'</border>'
            .'</borders>'
            .'<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            .'<cellXfs count="6">'
            .'<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment vertical="top" wrapText="1"/></xf>'
            .'<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
            .'<xf numFmtId="49" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment vertical="top"/></xf>'
            .'<xf numFmtId="49" fontId="2" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="top" wrapText="1"/></xf>'
            .'<xf numFmtId="0" fontId="1" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center" wrapText="1"/></xf>'
            .'<xf numFmtId="49" fontId="3" fillId="5" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="top" wrapText="1"/></xf>'
            .'</cellXfs>'
            .'</styleSheet>';
    }

    /**
     * Bangun XML untuk 1 lembar kerja (worksheet).
     *
     * @param  array<string, mixed>  $sheet
     */
    private function xmlWorksheet(array $sheet): string
    {
        $header = array_values((array) ($sheet['header'] ?? []));
        $barisList = array_values((array) ($sheet['baris'] ?? []));
        $lebarKolom = (array) ($sheet['lebar_kolom'] ?? []);
        $kolomTeks = array_flip(array_map('intval', (array) ($sheet['kolom_teks'] ?? [])));
        $barisContoh = array_flip(array_map('intval', (array) ($sheet['baris_contoh'] ?? [])));
        $kolomError = array_flip(array_map('intval', (array) ($sheet['kolom_error'] ?? [])));

        $w = new XMLWriter;
        $w->openMemory();
        $w->startDocument('1.0', 'UTF-8', 'yes');
        $w->startElement('worksheet');
        $w->writeAttribute('xmlns', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');

        // Freeze baris header pertama agar mudah digulir di Excel
        $w->startElement('sheetViews');
        $w->startElement('sheetView');
        $w->writeAttribute('workbookViewId', '0');
        $w->startElement('pane');
        $w->writeAttribute('ySplit', '1');
        $w->writeAttribute('topLeftCell', 'A2');
        $w->writeAttribute('activePane', 'bottomLeft');
        $w->writeAttribute('state', 'frozen');
        $w->endElement();
        $w->endElement();
        $w->endElement();

        // Definisi lebar kolom + default style Teks '@' untuk kolom nomor identitas
        $jumlahKolom = count($header);
        if ($jumlahKolom > 0) {
            $w->startElement('cols');
            for ($c = 0; $c < $jumlahKolom; $c++) {
                $width = (float) ($lebarKolom[$c] ?? max(16, min(38, mb_strlen((string) $header[$c]) + 6)));
                $w->startElement('col');
                $w->writeAttribute('min', (string) ($c + 1));
                $w->writeAttribute('max', (string) ($c + 1));
                $w->writeAttribute('width', (string) $width);
                $w->writeAttribute('customWidth', '1');
                if (isset($kolomTeks[$c])) {
                    $w->writeAttribute('style', '2');
                }
                $w->endElement();
            }
            $w->endElement();
        }

        $w->startElement('sheetData');

        // Baris 1: Header
        if ($jumlahKolom > 0) {
            $w->startElement('row');
            $w->writeAttribute('r', '1');
            $w->writeAttribute('ht', '28');
            $w->writeAttribute('customHeight', '1');
            foreach ($header as $cIdx => $judul) {
                $ref = self::indeksKeHurufKolom($cIdx).'1';
                $style = isset($kolomError[$cIdx]) ? '4' : '1';
                $this->tulisSelTeks($w, $ref, (string) $judul, $style);
            }
            $w->endElement();
        }

        // Baris 2+: Data
        foreach ($barisList as $rIdx => $row) {
            $rowNum = $rIdx + 2;
            $isContoh = isset($barisContoh[$rIdx]);

            $w->startElement('row');
            $w->writeAttribute('r', (string) $rowNum);
            foreach (array_values((array) $row) as $cIdx => $val) {
                $ref = self::indeksKeHurufKolom($cIdx).$rowNum;
                $style = '0';
                if (isset($kolomError[$cIdx])) {
                    $style = '5';
                } elseif ($isContoh) {
                    $style = '3';
                } elseif (isset($kolomTeks[$cIdx])) {
                    $style = '2';
                }

                $nilaiBersih = self::sanitasiFormulaExcel((string) ($val ?? ''));
                $this->tulisSelTeks($w, $ref, $nilaiBersih, $style);
            }
            $w->endElement();
        }

        $w->endElement(); // sheetData
        $w->endElement(); // worksheet

        return $w->outputMemory();
    }

    private function tulisSelTeks(XMLWriter $w, string $ref, string $teks, string $style): void
    {
        // Hapus karakter kontrol XML ilegal agar file .xlsx 100% valid dibuka Microsoft Excel
        $aman = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $teks) ?? '';

        $w->startElement('c');
        $w->writeAttribute('r', $ref);
        $w->writeAttribute('t', 'inlineStr');
        $w->writeAttribute('s', $style);
        $w->startElement('is');
        $w->startElement('t');
        if ($aman !== '' && (str_starts_with($aman, ' ') || str_ends_with($aman, ' ') || str_contains($aman, "\n"))) {
            $w->writeAttribute('xml:space', 'preserve');
        }
        $w->text($aman);
        $w->endElement();
        $w->endElement();
        $w->endElement();
    }
}
