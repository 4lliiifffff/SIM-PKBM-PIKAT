<?php

declare(strict_types=1);

namespace App\Services\BukuInduk;

use App\Models\LogAudit;
use App\Models\MataPelajaran;
use App\Models\Murid;
use App\Models\NilaiAkademik;
use App\Models\Pengguna;
use App\Models\ProgramPendidikan;
use App\Models\RaporAkademik;
use App\Models\Rombel;
use App\Models\TahunAjaran;
use App\Services\Akreditasi\LayananAuditAkreditasi;
use App\Services\Meilisearch\LayananMeilisearch;
use App\Services\Spreadsheet\LayananExcelRingan;
use App\Traits\DapatDicariMeili;
use DateTimeImmutable;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

/**
 * Orkestrator SSOT fitur Impor 3-Tahap (Template -> Pratinjau Dry-Run -> Eksekusi Atomik)
 * dan Ekspor Excel (.xlsx) Buku Induk Register Abadi yang kompatibel round-trip dan ekspor Dapodik.
 */
class LayananImporBukuIndukExcel
{
    private const DIREKTORI_STAGING = 'impor_buku_induk';

    private const UMUR_STAGING_DETIK = 7200; // 2 jam

    public function __construct(
        protected LayananExcelRingan $excel,
    ) {}

    /**
     * Buat berkas template .xlsx 3-sheet dinamis ('ringkas' atau 'lengkap').
     *
     * @return array{path: string, filename: string}
     */
    public function buatTemplateXlsx(string $jenis = 'ringkas'): array
    {
        $jenisValid = $jenis === 'lengkap' ? 'lengkap' : 'ringkas';
        $kolomList = PetaKolomBukuIndukExcel::kolomUntukJenis($jenisValid);

        $header = [];
        $lebar = [];
        $kolomTeks = [];
        $contoh1 = [];
        $contoh2 = [];

        foreach ($kolomList as $idx => $kol) {
            $header[] = $kol['header'];
            $lebar[] = $kol['lebar'];
            if (in_array($kol['tipe'], ['angka_teks', 'tanggal'], true)) {
                $kolomTeks[] = $idx;
            }
            $contoh1[] = $kol['contoh_1'];
            $contoh2[] = $kol['contoh_2'];
        }

        // Sheet 2: Panduan Pengisian
        $barisPanduan = [
            ['ATURAN UMUM', 'Wajib', 'Baris contoh yang diawali [CONTOH] pada Nama Lengkap otomatis diabaikan sistem saat impor. Anda dapat menghapusnya atau langsung mengisi data mulai baris ke-4.'],
            ['KURIKULUM MERDEKA', 'Wajib', 'PKBM Pintar Berbakat hanya menyelenggarakan Pendidikan Kesetaraan: Paket A (Kelas 1-6), Paket B (Kelas 7-9), dan Paket C (Kelas 10-12 tanpa penjurusan IPA/IPS).'],
            ['ANTI-RUSAK NIK/NISN', 'Sangat Penting', 'Seluruh kolom NIK (16 digit), NISN (10 digit), NIS, dan Nomor WA sudah berformat Teks (@). Jangan ubah format kolom menjadi Number agar angka 0 depan tidak hilang dan tidak berubah menjadi notasi ilmiah E+.'],
            ['KOMPATIBEL DAPODIK', 'Tips', 'Selain template ini, Anda juga dapat langsung mengunggah file Ekspor Peserta Didik Dapodik (.xlsx/.csv). Sistem akan memetakan header secara otomatis pada tahap pratinjau.'],
            ['BATAS UNGGAHAN', 'Teknis', 'Maksimal '.PetaKolomBukuIndukExcel::BATAS_BARIS_IMPOR.' baris murid per 1 berkas (maks. 5 MB). Untuk jumlah lebih besar, bagi menjadi beberapa berkas.'],
        ];
        foreach ($kolomList as $kol) {
            $barisPanduan[] = [
                $kol['header'],
                $kol['wajib'] ? 'WAJIB' : 'Opsional ('.$kol['bagian'].')',
                $kol['keterangan'],
            ];
        }

        // Sheet 3: Referensi Sistem Dinamis (Program, Rombel, Tutor aktual DB)
        $barisReferensi = [];
        foreach (ProgramPendidikan::orderBy('urutan')->get(['kode_program', 'judul', 'is_aktif']) as $prog) {
            $barisReferensi[] = ['Program Kesetaraan', (string) ($prog->kode_program ?: '-'), (string) $prog->judul, $prog->is_aktif ? 'Aktif' : 'Nonaktif'];
        }
        foreach (Rombel::with('tahunAjaran')->orderBy('program')->orderByRaw('CAST(tingkat AS UNSIGNED)')->get() as $rb) {
            $barisReferensi[] = ['Rombongan Belajar', (string) $rb->program.' / Kelas '.$rb->tingkat, (string) $rb->nama_rombel, (string) ($rb->tahunAjaran?->nama ?? '-')];
        }
        foreach (Pengguna::where('peran', 'tutor')->where('status', 'aktif')->orderBy('nama')->get(['nama', 'nama_pengguna', 'nomor_nuptk']) as $tutor) {
            $barisReferensi[] = ['Tutor Pembimbing', (string) $tutor->nama_pengguna, (string) $tutor->nama, 'NUPTK: '.($tutor->nomor_nuptk ?: '-')];
        }

        $sheets = [
            [
                'nama' => 'Data_Buku_Induk',
                'header' => $header,
                'baris' => [$contoh1, $contoh2],
                'lebar_kolom' => $lebar,
                'kolom_teks' => $kolomTeks,
                'baris_contoh' => [0, 1],
            ],
            [
                'nama' => 'Panduan_Pengisian',
                'header' => ['Nama Kolom / Topik', 'Sifat / Bagian', 'Petunjuk Pengisian'],
                'baris' => $barisPanduan,
                'lebar_kolom' => [32, 26, 72],
            ],
            [
                'nama' => 'Referensi_Sistem',
                'header' => ['Kategori', 'Kode / Username', 'Nama / Judul', 'Keterangan'],
                'baris' => $barisReferensi,
                'lebar_kolom' => [22, 26, 36, 26],
                'kolom_teks' => [1],
            ],
        ];

        $namaBerkas = 'Template_Buku_Induk_SIMPIKAT_'.ucfirst($jenisValid).'_'.date('Ymd').'.xlsx';
        $tmpPath = storage_path('app/private/'.self::DIREKTORI_STAGING.'/tmp_tpl_'.Str::uuid().'.xlsx');
        $this->excel->tulisXlsx($sheets, $tmpPath);

        return [
            'path' => $tmpPath,
            'filename' => $namaBerkas,
        ];
    }

    /**
     * Ekspor data Buku Induk ke .xlsx mengikuti filter aktif pada /admin/buku-induk
     * (100% kompatibel round-trip untuk dilengkapi di Excel lalu diimpor balik).
     *
     * @param  array<string, mixed>  $filter
     * @return array{path: string, filename: string, total: int}
     */
    public function eksporDataXlsx(array $filter = [], string $jenis = 'lengkap'): array
    {
        $jenisValid = $jenis === 'ringkas' ? 'ringkas' : 'lengkap';
        $kolomList = PetaKolomBukuIndukExcel::kolomUntukJenis($jenisValid);

        $query = Murid::with(['tutorPembimbing:id,nama,nama_pengguna,nomor_nuptk', 'pengguna:id,nama_pengguna,email'])
            ->orderBy('program_pendidikan')
            ->orderByRaw('CAST(tingkat_kelas AS UNSIGNED), tingkat_kelas')
            ->orderBy('nama_lengkap');

        if (! empty($filter['program'])) {
            $progFilter = (string) $filter['program'];
            $progDasar = Murid::normalisasiProgramDasar($progFilter);
            $query->where(function ($sub) use ($progFilter, $progDasar) {
                $sub->where('program_pendidikan', $progFilter);
                if ($progDasar !== '') {
                    $sub->orWhere('program_pendidikan', 'like', $progDasar.'%');
                }
            });
        }

        if (! empty($filter['status'])) {
            $query->where('status_murid', (string) $filter['status']);
        }

        if (! empty($filter['status_kunci'])) {
            if ($filter['status_kunci'] === 'dikunci') {
                $query->where('is_dikunci', true);
            } elseif ($filter['status_kunci'] === 'draf') {
                $query->where(fn ($sub) => $sub->where('is_dikunci', false)->orWhereNull('is_dikunci'));
            }
        }

        if (! empty($filter['kelengkapan'])) {
            match ((string) $filter['kelengkapan']) {
                'lengkap' => $query->whereNotNull('nik')->where('nik', '!=', '')
                    ->whereNotNull('nisn')->where('nisn', '!=', '')
                    ->whereNotNull('nomor_induk')->where('nomor_induk', '!=', '')
                    ->whereNotNull('pasfoto_url')->where('pasfoto_url', '!=', ''),
                'belum_lengkap' => $query->where(function ($sub) {
                    $sub->whereNull('nik')->orWhere('nik', '')
                        ->orWhereNull('nisn')->orWhere('nisn', '')
                        ->orWhereNull('nomor_induk')->orWhere('nomor_induk', '')
                        ->orWhereNull('pasfoto_url')->orWhere('pasfoto_url', '');
                }),
                'tanpa_nik' => $query->where(fn ($sub) => $sub->whereNull('nik')->orWhere('nik', '')),
                'tanpa_nisn' => $query->where(fn ($sub) => $sub->whereNull('nisn')->orWhere('nisn', '')),
                'tanpa_nis' => $query->where(fn ($sub) => $sub->whereNull('nomor_induk')->orWhere('nomor_induk', '')),
                'tanpa_pasfoto' => $query->where(fn ($sub) => $sub->whereNull('pasfoto_url')->orWhere('pasfoto_url', '')),
                'tanpa_ortu' => $query->where(fn ($sub) => $sub->whereNull('nama_ayah')->orWhere('nama_ayah', '')->orWhereNull('nama_ibu')->orWhere('nama_ibu', '')),
                default => null,
            };
        }

        if (! empty($filter['q'])) {
            $q = trim((string) $filter['q']);
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_lengkap', 'like', "%{$q}%")
                    ->orWhere('nomor_register', 'like', "%{$q}%")
                    ->orWhere('nomor_induk', 'like', "%{$q}%")
                    ->orWhere('nisn', 'like', "%{$q}%")
                    ->orWhere('nik', 'like', "%{$q}%");
            });
        }

        $daftarMurid = $query->get();

        $header = [];
        $lebar = [];
        $kolomTeks = [];

        foreach ($kolomList as $idx => $kol) {
            $header[] = $kol['header'];
            $lebar[] = $kol['lebar'];
            if (in_array($kol['tipe'], ['angka_teks', 'tanggal'], true)) {
                $kolomTeks[] = $idx;
            }
        }
        // Tambahkan 2 kolom informatif status kunci & konfirmasi Dapodik di akhir (otomatis diabaikan saat round-trip impor)
        $header[] = 'Status Kunci Berkas (Info)';
        $lebar[] = 22;
        $header[] = 'Status Konfirmasi Dapodik (Info)';
        $lebar[] = 26;

        $barisData = [];
        $hitungPaket = ['Paket A' => 0, 'Paket B' => 0, 'Paket C' => 0, 'Lainnya' => 0];
        $hitungKunci = ['dikunci' => 0, 'draf' => 0];

        foreach ($daftarMurid as $m) {
            $progNorm = Murid::normalisasiProgramDasar($m->program_pendidikan);
            if (isset($hitungPaket[$progNorm])) {
                $hitungPaket[$progNorm]++;
            } else {
                $hitungPaket['Lainnya']++;
            }
            $m->is_dikunci ? $hitungKunci['dikunci']++ : $hitungKunci['draf']++;

            $row = [];
            foreach ($kolomList as $kol) {
                $key = $kol['key'];
                if ($key === 'kode_tutor') {
                    $row[] = (string) ($m->tutorPembimbing?->nama_pengguna ?? '');
                    continue;
                }
                $val = $m->{$key};
                if ($val instanceof \DateTimeInterface) {
                    $row[] = $val->format('Y-m-d');
                } elseif (is_bool($val)) {
                    $row[] = $val ? 'Ya' : 'Tidak';
                } elseif (is_array($val)) {
                    $row[] = implode('; ', array_map(fn ($v) => is_scalar($v) ? (string) $v : json_encode($v, JSON_UNESCAPED_UNICODE), $val));
                } else {
                    $row[] = (string) ($val ?? '');
                }
            }
            $row[] = $m->is_dikunci ? 'Dikunci & Sah' : 'Draft';
            $row[] = (string) ($m->status_konfirmasi_dapodik ?: 'bukan_pindahan');
            $barisData[] = $row;
        }

        $barisRingkasan = [
            ['Tanggal & Waktu Ekspor', now()->format('Y-m-d H:i:s')],
            ['Format Ekspor', ucfirst($jenisValid).' (Kompatibel Round-Trip Impor SIMPIKAT)'],
            ['Total Data Murid Diekspor', (string) $daftarMurid->count()],
            ['Paket A (Setara SD)', (string) $hitungPaket['Paket A']],
            ['Paket B (Setara SMP)', (string) $hitungPaket['Paket B']],
            ['Paket C (Setara SMA)', (string) $hitungPaket['Paket C']],
            ['Status Dikunci & Sah', (string) $hitungKunci['dikunci']],
            ['Status Draft', (string) $hitungKunci['draf']],
            ['Filter Program', (string) (($filter['program'] ?? '') ?: 'Semua Program')],
            ['Filter Status Murid', (string) (($filter['status'] ?? '') ?: 'Semua Status')],
            ['Filter Status Kunci', (string) (($filter['status_kunci'] ?? '') ?: 'Semua')],
            ['Filter Kelengkapan', (string) (($filter['kelengkapan'] ?? '') ?: 'Semua')],
            ['Kata Kunci Pencarian', (string) (($filter['q'] ?? '') ?: '-')],
            ['Catatan Round-Trip', 'Anda dapat melengkapi kolom kosong pada sheet Data_Buku_Induk lalu mengimpor ulang lewat menu Impor Excel (mode Perbarui Draft / Update Saja). Baris Dikunci & Sah terlindungi otomatis.'],
        ];

        $sheets = [
            [
                'nama' => 'Data_Buku_Induk',
                'header' => $header,
                'baris' => $barisData,
                'lebar_kolom' => $lebar,
                'kolom_teks' => $kolomTeks,
            ],
            [
                'nama' => 'Ringkasan_Ekspor',
                'header' => ['Parameter', 'Nilai'],
                'baris' => $barisRingkasan,
                'lebar_kolom' => [30, 68],
            ],
        ];

        LogAudit::catat(
            tindakan: 'ekspor_excel_buku_induk',
            modul: 'buku_induk',
            baru: [
                'jenis' => $jenisValid,
                'total_baris' => $daftarMurid->count(),
                'filter' => array_filter($filter, static fn ($v) => $v !== null && $v !== ''),
            ]
        );

        $namaBerkas = 'Ekspor_Buku_Induk_SIMPIKAT_'.ucfirst($jenisValid).'_'.date('Ymd_His').'.xlsx';
        $tmpPath = storage_path('app/private/'.self::DIREKTORI_STAGING.'/tmp_exp_'.Str::uuid().'.xlsx');
        $this->excel->tulisXlsx($sheets, $tmpPath);

        return [
            'path' => $tmpPath,
            'filename' => $namaBerkas,
            'total' => $daftarMurid->count(),
        ];
    }

    /**
     * Tahap 2: Analisa, validasi 100% baris (dry-run), dan simpan staging JSON terisolasi per Admin.
     *
     * @return array<string, mixed>
     */
    public function analisaDanPratinjau(UploadedFile $file, string $mode, int $adminId): array
    {
        $this->bersihkanStagingKedaluwarsa();

        $modeValid = in_array($mode, ['lewati_duplikat', 'upsert_draft', 'update_saja'], true)
            ? $mode
            : 'lewati_duplikat';

        $ext = strtolower((string) $file->getClientOriginalExtension());
        $hasilBaca = $this->excel->bacaFile(
            $file->getRealPath() ?: $file->getPathname(),
            $ext,
            PetaKolomBukuIndukExcel::BATAS_BARIS_IMPOR + 25
        );

        $semuaBaris = $hasilBaca['baris'];
        if (count($semuaBaris) < 2) {
            throw new InvalidArgumentException('Berkas spreadsheet tidak memuat baris data (hanya header atau kosong).');
        }

        // Temukan baris header sebenarnya (mendukung file Dapodik yang memiliki 1-5 baris judul di atas header)
        [$indeksHeader, $petaHeader] = $this->temukanBarisHeader($semuaBaris);
        $kolomTerpetakan = $petaHeader['terpetakan'];

        if (empty($kolomTerpetakan) || ! in_array('nama_lengkap', $kolomTerpetakan, true)) {
            throw new InvalidArgumentException(
                'Header kolom "Nama Lengkap" (atau "Nama" dari ekspor Dapodik) tidak ditemukan. '
                .'Pastikan Anda menggunakan Template Resmi SIMPIKAT atau berkas Ekspor Peserta Didik Dapodik.'
            );
        }

        $barisHeaderAsli = $semuaBaris[$indeksHeader];
        $barisDataMentah = array_slice($semuaBaris, $indeksHeader + 1);

        if (count($barisDataMentah) > PetaKolomBukuIndukExcel::BATAS_BARIS_IMPOR) {
            throw new InvalidArgumentException(
                'Jumlah baris data melebihi batas maksimal '.PetaKolomBukuIndukExcel::BATAS_BARIS_IMPOR
                .' baris per unggahan (terdeteksi '.count($barisDataMentah).' baris). Bagi berkas menjadi beberapa bagian agar proses tetap cepat dan aman.'
            );
        }

        // Preload indeks unik eksisting dari DB sekali jalan (0 N+1 query)
        $dbMurid = Murid::get(['id', 'nomor_register', 'nomor_induk', 'nisn', 'nik', 'nama_lengkap', 'is_dikunci', 'pengguna_id']);
        $byReg = [];
        $byNik = [];
        $byNisn = [];
        $byNis = [];
        foreach ($dbMurid as $m) {
            if (! empty($m->nomor_register)) {
                $byReg[strtoupper(trim((string) $m->nomor_register))] = $m;
            }
            if (! empty($m->nik)) {
                $byNik[preg_replace('/\D/', '', (string) $m->nik)] = $m;
            }
            if (! empty($m->nisn)) {
                $byNisn[preg_replace('/\D/', '', (string) $m->nisn)] = $m;
            }
            if (! empty($m->nomor_induk)) {
                $byNis[trim((string) $m->nomor_induk)] = $m;
            }
        }

        $emailPenggunaDb = Pengguna::whereNotNull('email')
            ->where('email', '!=', '')
            ->pluck('id', 'email')
            ->mapWithKeys(static fn ($id, $email) => [strtolower(trim((string) $email)) => (int) $id])
            ->all();

        $tutorDb = Pengguna::where('peran', 'tutor')
            ->get(['id', 'nama', 'nama_pengguna', 'nomor_nuptk']);
        $petaTutor = [];
        foreach ($tutorDb as $t) {
            if (! empty($t->nama_pengguna)) {
                $petaTutor[strtolower(trim((string) $t->nama_pengguna))] = $t;
            }
            if (! empty($t->nomor_nuptk)) {
                $petaTutor[preg_replace('/\D/', '', (string) $t->nomor_nuptk)] = $t;
            }
        }

        // Pelacakan duplikat intra-file
        $seenNik = [];
        $seenNisn = [];
        $seenNis = [];
        $seenReg = [];
        $seenEmail = [];

        $hasilBaris = [];
        $ringkasan = [
            'total_dibaca' => 0,
            'contoh_dilewati' => 0,
            'siap_tambah' => 0,
            'siap_perbarui' => 0,
            'dilewati' => 0,
            'error' => 0,
            'dengan_peringatan' => 0,
        ];

        $hariIni = new DateTimeImmutable('today');

        foreach ($barisDataMentah as $offset => $rowMentah) {
            $nomorBarisExcel = $indeksHeader + 2 + $offset;
            $rawMap = [];
            foreach ($kolomTerpetakan as $cIdx => $key) {
                $rawMap[$key] = trim((string) ($rowMentah[$cIdx] ?? ''));
            }

            $namaRaw = $rawMap['nama_lengkap'] ?? '';
            // Lewati baris contoh template [CONTOH]
            if (str_starts_with(strtoupper($namaRaw), '[CONTOH]')) {
                $ringkasan['contoh_dilewati']++;
                continue;
            }

            // Lewati jika seluruh kolom terpetakan kosong
            if (implode('', $rawMap) === '') {
                continue;
            }

            $ringkasan['total_dibaca']++;

            $errors = [];
            $warnings = [];
            $dataBersih = [];

            // 1. Cek nomor register / NIK / NISN / NIS (anti notasi ilmiah Excel!)
            $regRaw = PetaKolomBukuIndukExcel::bersihkanNomorTeks($rawMap['nomor_register'] ?? '');
            $nikRaw = PetaKolomBukuIndukExcel::bersihkanNomorTeks($rawMap['nik'] ?? '');
            $nisnRaw = PetaKolomBukuIndukExcel::bersihkanNomorTeks($rawMap['nisn'] ?? '');
            $nisRaw = PetaKolomBukuIndukExcel::bersihkanNomorTeks($rawMap['nomor_induk'] ?? '');

            $nik = null;
            if ($nikRaw !== '') {
                if (PetaKolomBukuIndukExcel::deteksiNotasiIlmiah($nikRaw)) {
                    $errors[] = "NIK '{$nikRaw}' rusak menjadi notasi ilmiah Excel (E+). Ubah format kolom NIK ke Teks (@) lalu ketik ulang 16 digit.";
                } else {
                    $nikDigit = preg_replace('/\D/', '', $nikRaw) ?? '';
                    if (strlen($nikDigit) !== 16) {
                        $errors[] = "NIK harus tepat 16 digit angka (terbaca ".strlen($nikDigit)." digit: '{$nikRaw}').";
                    } else {
                        $nik = $nikDigit;
                        if (isset($seenNik[$nik])) {
                            $errors[] = "NIK {$nik} duplikat di dalam berkas dengan baris #{$seenNik[$nik]}.";
                        } else {
                            $seenNik[$nik] = $nomorBarisExcel;
                        }
                    }
                }
            }

            $nisn = null;
            if ($nisnRaw !== '') {
                if (PetaKolomBukuIndukExcel::deteksiNotasiIlmiah($nisnRaw)) {
                    $errors[] = "NISN '{$nisnRaw}' rusak menjadi notasi ilmiah Excel (E+). Ubah format kolom NISN ke Teks (@).";
                } else {
                    $nisnDigit = preg_replace('/\D/', '', $nisnRaw) ?? '';
                    if (strlen($nisnDigit) === 10) {
                        $nisn = $nisnDigit;
                    } elseif (strlen($nisnDigit) >= 8 && strlen($nisnDigit) <= 9) {
                        // Excel sering memotong angka 0 di depan NISN -> laporkan peringatan & normalkan 10 digit
                        $nisn = str_pad($nisnDigit, 10, '0', STR_PAD_LEFT);
                        $warnings[] = "NISN '{$nisnRaw}' hanya ".strlen($nisnDigit)." digit (diduga angka 0 depan terpotong Excel); dipadankan menjadi '{$nisn}'.";
                    } else {
                        $errors[] = "NISN harus 10 digit angka (terbaca ".strlen($nisnDigit)." digit: '{$nisnRaw}').";
                    }
                    if ($nisn !== null) {
                        if (isset($seenNisn[$nisn])) {
                            $errors[] = "NISN {$nisn} duplikat di dalam berkas dengan baris #{$seenNisn[$nisn]}.";
                        } else {
                            $seenNisn[$nisn] = $nomorBarisExcel;
                        }
                    }
                }
            }

            $nis = null;
            if ($nisRaw !== '') {
                if (PetaKolomBukuIndukExcel::deteksiNotasiIlmiah($nisRaw)) {
                    $errors[] = "NIS '{$nisRaw}' rusak menjadi notasi ilmiah Excel.";
                } else {
                    $nis = $nisRaw;
                    if (isset($seenNis[$nis])) {
                        $errors[] = "NIS {$nis} duplikat di dalam berkas dengan baris #{$seenNis[$nis]}.";
                    } else {
                        $seenNis[$nis] = $nomorBarisExcel;
                    }
                }
            }

            $reg = null;
            if ($regRaw !== '') {
                $reg = strtoupper($regRaw);
                if (isset($seenReg[$reg])) {
                    $errors[] = "Nomor Register {$reg} duplikat di dalam berkas dengan baris #{$seenReg[$reg]}.";
                } else {
                    $seenReg[$reg] = $nomorBarisExcel;
                }
            }

            // 2. Pencocokan murid eksisting di DB
            $cocokMurid = null;
            $alasanCocok = null;
            if ($reg !== null && isset($byReg[$reg])) {
                $cocokMurid = $byReg[$reg];
                $alasanCocok = "Nomor Register ({$reg})";
            } elseif ($nik !== null && isset($byNik[$nik])) {
                $cocokMurid = $byNik[$nik];
                $alasanCocok = "NIK ({$nik})";
            } elseif ($nisn !== null && isset($byNisn[$nisn])) {
                $cocokMurid = $byNisn[$nisn];
                $alasanCocok = "NISN ({$nisn})";
            } elseif ($nis !== null && isset($byNis[$nis])) {
                $cocokMurid = $byNis[$nis];
                $alasanCocok = "NIS ({$nis})";
            }

            $sedangUpdate = $cocokMurid !== null && in_array($modeValid, ['upsert_draft', 'update_saja'], true);

            // 3. Validasi bidang wajib (khusus tambah baru wajib penuh; pada update parsial boleh kosong)
            if ($namaRaw === '' && ! $sedangUpdate) {
                $errors[] = 'Nama Lengkap wajib diisi.';
            }

            $jkRaw = $rawMap['jenis_kelamin'] ?? '';
            $jk = PetaKolomBukuIndukExcel::normalisasiJenisKelamin($jkRaw);
            if ($jkRaw !== '' && $jk === null) {
                $errors[] = "Jenis Kelamin '{$jkRaw}' tidak valid (gunakan L atau P).";
            } elseif ($jk === null && ! $sedangUpdate) {
                $errors[] = 'Jenis Kelamin wajib diisi (L / P).';
            }

            $tempatLahir = trim($rawMap['tempat_lahir'] ?? '');
            if ($tempatLahir === '' && ! $sedangUpdate) {
                $errors[] = 'Tempat Lahir wajib diisi.';
            }

            $tglLahirRaw = $rawMap['tanggal_lahir'] ?? '';
            $tglLahir = PetaKolomBukuIndukExcel::parseTanggal($tglLahirRaw);
            if ($tglLahirRaw !== '' && $tglLahir === null) {
                $errors[] = "Format Tanggal Lahir '{$tglLahirRaw}' tidak dikenali (gunakan YYYY-MM-DD atau DD/MM/YYYY).";
            } elseif ($tglLahir !== null && (new DateTimeImmutable($tglLahir)) > $hariIni) {
                $errors[] = "Tanggal Lahir ({$tglLahir}) tidak boleh melebihi hari ini.";
            } elseif ($tglLahir === null && ! $sedangUpdate) {
                $errors[] = 'Tanggal Lahir wajib diisi.';
            }

            // 4. Program & Tingkat (mendukung ekstraksi otomatis dari kolom Rombel Saat Ini Dapodik)
            $rombelDapodik = PetaKolomBukuIndukExcel::ekstrakDariRombelDapodik($rawMap['_rombel_dapodik'] ?? '');
            $programRaw = trim($rawMap['program_pendidikan'] ?? '');
            $program = $programRaw !== ''
                ? PetaKolomBukuIndukExcel::normalisasiProgramKesetaraan($programRaw)
                : $rombelDapodik['program'];

            if ($programRaw !== '' && $program === null) {
                $errors[] = "Program '{$programRaw}' tidak valid. Hanya Pendidikan Kesetaraan (Paket A, Paket B, Paket C) yang diizinkan.";
            } elseif ($program === null && ! $sedangUpdate) {
                $errors[] = 'Program Kesetaraan wajib diisi (Paket A, Paket B, atau Paket C).';
            }

            $tingkatRaw = trim($rawMap['tingkat_kelas'] ?? '');
            $tingkat = $tingkatRaw !== ''
                ? Murid::normalisasiTingkatAngka($tingkatRaw)
                : $rombelDapodik['tingkat'];

            if ($program !== null) {
                if ($tingkat === null || $tingkat === '') {
                    if (! $sedangUpdate) {
                        $tingkat = Murid::getKelasAwalProgram($program);
                        $warnings[] = "Tingkat kelas kosong; otomatis diisi kelas awal {$program} (Kelas {$tingkat}).";
                    }
                } elseif (! PetaKolomBukuIndukExcel::cekRentangTingkatProgram($program, $tingkat)) {
                    $rentang = match ($program) {
                        'Paket A' => '1 sampai 6',
                        'Paket B' => '7 sampai 9',
                        'Paket C' => '10 sampai 12',
                        default => '1 sampai 12',
                    };
                    $errors[] = "Tingkat Kelas '{$tingkatRaw}' tidak cocok dengan {$program} (wajib kelas {$rentang}).";
                }
            }

            // 5. Email (validasi format & unik lintas pengguna)
            $emailRaw = strtolower(trim($rawMap['email'] ?? ''));
            $email = null;
            if ($emailRaw !== '') {
                if (! filter_var($emailRaw, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = "Format email '{$emailRaw}' tidak valid.";
                } else {
                    if (isset($seenEmail[$emailRaw])) {
                        $errors[] = "Email {$emailRaw} duplikat di dalam berkas dengan baris #{$seenEmail[$emailRaw]}.";
                    } else {
                        $seenEmail[$emailRaw] = $nomorBarisExcel;
                    }
                    $pemilikEmailId = $emailPenggunaDb[$emailRaw] ?? null;
                    if ($pemilikEmailId !== null && ($cocokMurid === null || (int) $cocokMurid->pengguna_id !== $pemilikEmailId)) {
                        $errors[] = "Email '{$emailRaw}' sudah dipakai oleh akun pengguna lain di sistem.";
                    } else {
                        $email = $emailRaw;
                    }
                }
            }

            // 6. Kontak & Alamat (fallback aman dengan peringatan kuning untuk arsip lama)
            $waMurid = PetaKolomBukuIndukExcel::bersihkanNomorTeks($rawMap['nomor_wa'] ?? '');
            $waOrtu = PetaKolomBukuIndukExcel::bersihkanNomorTeks($rawMap['nomor_wa_orangtua'] ?? '');
            $telpAyah = PetaKolomBukuIndukExcel::bersihkanNomorTeks($rawMap['telepon_ayah'] ?? '');
            $telpIbu = PetaKolomBukuIndukExcel::bersihkanNomorTeks($rawMap['telepon_ibu'] ?? '');
            $telpWali = PetaKolomBukuIndukExcel::bersihkanNomorTeks($rawMap['telepon_wali'] ?? '');

            $waEfektif = $waMurid !== '' ? $waMurid : ($waOrtu ?: ($telpAyah ?: ($telpIbu ?: $telpWali)));
            if ($waEfektif === '' && ! $sedangUpdate) {
                $waEfektif = '-';
                $warnings[] = 'Nomor WA murid & orang tua kosong; diisi "-" (mohon dilengkapi di Buku Induk).';
            }

            $alamat = trim($rawMap['alamat_lengkap'] ?? '');
            if ($alamat === '' && ! $sedangUpdate) {
                $alamat = 'Alamat Belum Diisi';
                $warnings[] = 'Alamat lengkap kosong; sementara diisi "Alamat Belum Diisi".';
            }

            // 7. Resolusi Tutor Pembimbing (opsional)
            $tutorId = null;
            $kodeTutorRaw = trim($rawMap['kode_tutor'] ?? '');
            if ($kodeTutorRaw !== '') {
                $kunciTutor = strtolower($kodeTutorRaw);
                $kunciTutorDigit = preg_replace('/\D/', '', $kodeTutorRaw) ?? '';
                $tutorObj = $petaTutor[$kunciTutor] ?? ($kunciTutorDigit !== '' ? ($petaTutor[$kunciTutorDigit] ?? null) : null);
                if ($tutorObj) {
                    $tutorId = (int) $tutorObj->id;
                } else {
                    $warnings[] = "Tutor '{$kodeTutorRaw}' tidak ditemukan di daftar Tutor aktif; kolom pembimbing dikosongkan.";
                }
            }

            // 8. Parse kolom tanggal opsional lainnya & kolom tambahan Bagian A-L
            $kolomTanggalOpsional = [
                'diterima_di_tanggal',
                'pendidikan_sebelumnya_tanggal_sttb',
                'tanggal_lahir_ayah',
                'tanggal_lahir_ibu',
                'tanggal_lahir_wali',
                'meninggalkan_sekolah_tanggal',
                'selesai_bekerja_tanggal',
            ];
            $tanggalBersih = [];
            foreach ($kolomTanggalOpsional as $kTgl) {
                $vRaw = $rawMap[$kTgl] ?? '';
                if ($vRaw !== '') {
                    $parsed = PetaKolomBukuIndukExcel::parseTanggal($vRaw);
                    if ($parsed === null) {
                        $warnings[] = "Format tanggal pada kolom {$kTgl} ('{$vRaw}') tidak valid; dilewati.";
                    } else {
                        $tanggalBersih[$kTgl] = $parsed;
                    }
                }
            }

            if ($nik === null && $nisn === null && ! $sedangUpdate) {
                $warnings[] = 'NIK dan NISN belum diisi (berkas tetap dapat diimpor sebagai Draft untuk dilengkapi nanti).';
            }

            // Susun data bersih siap eksekusi
            $dataBersih = [
                'nomor_register' => $reg,
                'nomor_induk' => $nis,
                'nisn' => $nisn,
                'nik' => $nik,
                'nama_lengkap' => $namaRaw !== '' ? $namaRaw : null,
                'nama_panggilan' => ($rawMap['nama_panggilan'] ?? '') !== '' ? $rawMap['nama_panggilan'] : null,
                'jenis_kelamin' => $jk,
                'tempat_lahir' => $tempatLahir !== '' ? $tempatLahir : null,
                'tanggal_lahir' => $tglLahir,
                'program_pendidikan' => $program,
                'tingkat_kelas' => $tingkat,
                'status_murid' => ($rawMap['status_murid'] ?? '') !== ''
                    ? PetaKolomBukuIndukExcel::normalisasiStatusMurid($rawMap['status_murid'])
                    : null,
                'agama' => ($rawMap['agama'] ?? '') !== '' ? $rawMap['agama'] : null,
                'kewarganegaraan' => ($rawMap['kewarganegaraan'] ?? '') !== '' ? $rawMap['kewarganegaraan'] : null,
                'nomor_wa' => $waEfektif !== '' ? $waEfektif : null,
                'email' => $email,
                'alamat_lengkap' => $alamat !== '' ? $alamat : null,
                'daerah_asal' => ($rawMap['daerah_asal'] ?? '') !== '' ? $rawMap['daerah_asal'] : null,
                'is_abk' => ($rawMap['is_abk'] ?? '') !== ''
                    ? PetaKolomBukuIndukExcel::normalisasiBoolean($rawMap['is_abk'])
                    : null,
                'apakah_luar_negeri' => ($rawMap['apakah_luar_negeri'] ?? '') !== ''
                    ? PetaKolomBukuIndukExcel::normalisasiBoolean($rawMap['apakah_luar_negeri'])
                    : null,
                'pindahan_dari_sekolah' => ($rawMap['pindahan_dari_sekolah'] ?? '') !== '' ? $rawMap['pindahan_dari_sekolah'] : null,
                'nomor_wa_orangtua' => $waOrtu !== '' ? $waOrtu : null,
                'telepon_ayah' => $telpAyah !== '' ? $telpAyah : null,
                'telepon_ibu' => $telpIbu !== '' ? $telpIbu : null,
                'telepon_wali' => $telpWali !== '' ? $telpWali : null,
                'tutor_id' => $tutorId,
            ];

            // Salin kolom teks & integer opsional Bagian A-L lainnya bila terisi
            $kolomTeksOpsional = [
                'status_yatim', 'bahasa_harian', 'tinggal_dengan', 'jarak_sekolah', 'negara_domisili',
                'golongan_darah', 'penyakit_diderita', 'kelainan_jasmani',
                'pendidikan_sebelumnya_lulusan', 'pendidikan_sebelumnya_nomor_sttb', 'pendidikan_sebelumnya_lama_belajar',
                'pindahan_alasan', 'diterima_di_tingkat', 'diterima_di_kelompok',
                'nama_ayah', 'tempat_lahir_ayah', 'agama_ayah', 'kewarganegaraan_ayah', 'pendidikan_ayah',
                'pekerjaan_ayah', 'penghasilan_ayah', 'alamat_ayah', 'status_hidup_ayah',
                'nama_ibu', 'tempat_lahir_ibu', 'agama_ibu', 'kewarganegaraan_ibu', 'pendidikan_ibu',
                'pekerjaan_ibu', 'penghasilan_ibu', 'alamat_ibu', 'status_hidup_ibu',
                'nama_wali', 'tempat_lahir_wali', 'agama_wali', 'kewarganegaraan_wali', 'pendidikan_wali',
                'pekerjaan_wali', 'penghasilan_wali', 'alamat_wali',
                'hobi_kesenian', 'hobi_olahraga', 'hobi_organisasi', 'hobi_lainnya',
                'perkembangan_beasiswa', 'meninggalkan_sekolah_alasan', 'akhir_pendidikan_tamat',
                'akhir_pendidikan_nomor_sttb', 'selesai_melanjutkan_di', 'selesai_bekerja_perusahaan',
                'selesai_bekerja_penghasilan', 'lain_lain',
            ];
            foreach ($kolomTeksOpsional as $kOpt) {
                $val = trim($rawMap[$kOpt] ?? '');
                if ($val !== '') {
                    $dataBersih[$kOpt] = $val;
                }
            }

            $kolomIntOpsional = ['anak_keberapa', 'jumlah_saudara_kandung', 'jumlah_saudara_tiri', 'jumlah_saudara_angkat', 'tinggi_badan', 'berat_badan'];
            foreach ($kolomIntOpsional as $kInt) {
                $val = preg_replace('/\D/', '', (string) ($rawMap[$kInt] ?? '')) ?? '';
                if ($val !== '') {
                    $dataBersih[$kInt] = (int) $val;
                }
            }

            foreach ($tanggalBersih as $kTgl => $vTgl) {
                $dataBersih[$kTgl] = $vTgl;
            }

            // 9. Tentukan status aksi akhir baris berdasarkan mode impor
            $statusAksi = 'tambah';
            $keteranganStatus = 'Siap ditambahkan sebagai murid baru';

            if (! empty($errors)) {
                $statusAksi = 'error';
                $keteranganStatus = implode(' | ', $errors);
                $ringkasan['error']++;
            } elseif ($cocokMurid !== null) {
                if ($modeValid === 'lewati_duplikat') {
                    $statusAksi = 'lewati_duplikat';
                    $keteranganStatus = "Dilewati: sudah terdaftar atas nama {$cocokMurid->nama_lengkap} berdasarkan {$alasanCocok}.";
                    $ringkasan['dilewati']++;
                } elseif ((bool) $cocokMurid->is_dikunci) {
                    $statusAksi = 'lewati_terkunci';
                    $keteranganStatus = "Dilindungi: berkas {$cocokMurid->nama_lengkap} ({$cocokMurid->nomor_register}) sudah Dikunci & Sah.";
                    $ringkasan['dilewati']++;
                } else {
                    $statusAksi = 'perbarui';
                    $keteranganStatus = "Perbarui berkas Draft {$cocokMurid->nama_lengkap} ({$cocokMurid->nomor_register}) via {$alasanCocok}.";
                    $ringkasan['siap_perbarui']++;
                }
            } else {
                if ($modeValid === 'update_saja') {
                    $statusAksi = 'lewati_tidak_ditemukan';
                    $keteranganStatus = 'Dilewati (Mode Update Saja): tidak cocok dengan data Buku Induk eksisting.';
                    $ringkasan['dilewati']++;
                } else {
                    $statusAksi = 'tambah';
                    $keteranganStatus = 'Siap ditambahkan sebagai murid baru.';
                    $ringkasan['siap_tambah']++;
                }
            }

            if (! empty($warnings) && in_array($statusAksi, ['tambah', 'perbarui'], true)) {
                $ringkasan['dengan_peringatan']++;
            }

            $hasilBaris[] = [
                'baris_excel' => $nomorBarisExcel,
                'status' => $statusAksi,
                'keterangan' => $keteranganStatus,
                'errors' => $errors,
                'warnings' => $warnings,
                'target_murid_id' => $cocokMurid?->id,
                'data' => $dataBersih,
                'mentah' => $rowMentah,
            ];
        }

        $token = Str::uuid()->toString();
        $payloadStaging = [
            'token' => $token,
            'admin_id' => $adminId,
            'dibuat_pada' => now()->toIso8601String(),
            'nama_file' => $file->getClientOriginalName(),
            'format' => $hasilBaca['format'],
            'nama_sheet' => $hasilBaca['nama_sheet'],
            'mode' => $modeValid,
            'header_asli' => $barisHeaderAsli,
            'kolom_terpetakan' => $kolomTerpetakan,
            'kolom_tidak_dikenali' => $petaHeader['tidak_dikenali'],
            'ringkasan' => $ringkasan,
            'baris' => $hasilBaris,
        ];

        Storage::disk('local')->put(
            self::DIREKTORI_STAGING."/staging_{$token}.json",
            json_encode($payloadStaging, JSON_UNESCAPED_UNICODE)
        );

        return $payloadStaging;
    }

    /**
     * Ambil payload staging pratinjau terverifikasi milik admin saat ini.
     *
     * @return array<string, mixed>|null
     */
    public function ambilStaging(string $token, int $adminId): ?array
    {
        if (! preg_match('/^[a-f0-9-]{36}$/i', $token)) {
            return null;
        }

        $path = self::DIREKTORI_STAGING."/staging_{$token}.json";
        if (! Storage::disk('local')->exists($path)) {
            return null;
        }

        $data = json_decode((string) Storage::disk('local')->get($path), true);
        if (! is_array($data) || (int) ($data['admin_id'] ?? 0) !== $adminId) {
            return null;
        }

        return $data;
    }

    /**
     * Tahap 3: Eksekusi impor tervalidasi dari staging JSON secara aman, cepat, dan terintegrasi lintas 6 peran.
     *
     * @param  array{
     *     buat_akun_murid?: bool,
     *     buat_akun_wali?: bool,
     *     kelompokkan_wali_keluarga?: bool,
     *     tempatkan_rombel?: bool,
     *     kebijakan_sandi?: string,
     *     sandi_default?: string|null
     * }  $opsi
     * @return array<string, mixed>
     */
    public function eksekusiDariStaging(string $token, array $opsi, int $adminId): array
    {
        $staging = $this->ambilStaging($token, $adminId);
        if ($staging === null) {
            throw new InvalidArgumentException('Sesi pratinjau impor tidak ditemukan atau telah kedaluwarsa. Silakan unggah ulang berkas.');
        }

        @set_time_limit(180);

        $buatAkunMurid = (bool) ($opsi['buat_akun_murid'] ?? true);
        $buatAkunWali = (bool) ($opsi['buat_akun_wali'] ?? false);
        $kelompokkanWali = (bool) ($opsi['kelompokkan_wali_keluarga'] ?? true);
        $tempatkanRombel = (bool) ($opsi['tempatkan_rombel'] ?? false);
        $kebijakanSandi = in_array((string) ($opsi['kebijakan_sandi'] ?? 'tanggal_lahir'), ['tanggal_lahir', 'acak', 'default_seragam'], true)
            ? (string) $opsi['kebijakan_sandi']
            : 'tanggal_lahir';
        $sandiDefault = trim((string) ($opsi['sandi_default'] ?? ''));
        if ($kebijakanSandi === 'default_seragam' && strlen($sandiDefault) < 6) {
            throw new InvalidArgumentException('Kata sandi default seragam minimal 6 karakter.');
        }

        // Pre-hash 1 kali jika kebijakan sandi default seragam (mempercepat 500 baris hingga 10x!)
        $hashSeragam = $kebijakanSandi === 'default_seragam' ? Hash::make($sandiDefault) : null;

        // Preload Tahun Ajaran aktif & peta Rombel aktif (program|tingkat => Rombel)
        $tahunAjaranAktif = TahunAjaran::where('is_aktif', true)->first();
        $petaRombelAktif = [];
        if ($tempatkanRombel && $tahunAjaranAktif) {
            $daftarRombel = Rombel::with('mataPelajaran')
                ->where('tahun_ajaran_id', $tahunAjaranAktif->id)
                ->get();
            foreach ($daftarRombel as $rb) {
                $kunci = Murid::normalisasiProgramDasar($rb->program).'|'.Murid::normalisasiTingkatAngka($rb->tingkat);
                $petaRombelAktif[$kunci][] = $rb;
            }
        }

        // Cache pengelompokan akun wali satu keluarga dalam batch impor (waOrtu / namaAyah+namaIbu => array info)
        $cacheWaliKeluarga = [];
        $kredensialBaru = [];
        $barisGagalAtauLewati = [];
        $batchMeiliMurid = [];
        $batchMeiliPengguna = [];
        $idMuridTerdampak = [];

        $statistikHasil = [
            'berhasil_tambah' => 0,
            'berhasil_perbarui' => 0,
            'dilewati' => 0,
            'gagal' => 0,
            'akun_murid_dibuat' => 0,
            'akun_wali_dibuat' => 0,
            'ditempatkan_rombel' => 0,
        ];

        $flagMeiliSebelumnya = DapatDicariMeili::$tundaSinkronisasiMeili;
        DapatDicariMeili::$tundaSinkronisasiMeili = true;

        try {
            foreach ($staging['baris'] as $item) {
                $status = (string) ($item['status'] ?? 'error');
                $data = (array) ($item['data'] ?? []);

                if (! in_array($status, ['tambah', 'perbarui'], true)) {
                    if ($status === 'error') {
                        $statistikHasil['gagal']++;
                    } else {
                        $statistikHasil['dilewati']++;
                    }
                    $barisGagalAtauLewati[] = [
                        'mentah' => (array) ($item['mentah'] ?? []),
                        'catatan' => '['.strtoupper($status).'] '.(string) ($item['keterangan'] ?? ''),
                    ];
                    continue;
                }

                try {
                    DB::transaction(function () use (
                        $status,
                        $data,
                        $item,
                        $buatAkunMurid,
                        $buatAkunWali,
                        $kelompokkanWali,
                        $tempatkanRombel,
                        $kebijakanSandi,
                        $sandiDefault,
                        $hashSeragam,
                        $tahunAjaranAktif,
                        $petaRombelAktif,
                        &$cacheWaliKeluarga,
                        &$kredensialBaru,
                        &$batchMeiliMurid,
                        &$batchMeiliPengguna,
                        &$idMuridTerdampak,
                        &$statistikHasil,
                        &$barisGagalAtauLewati
                    ) {
                        if ($status === 'perbarui') {
                            $murid = Murid::lockForUpdate()->find((int) ($item['target_murid_id'] ?? 0));
                            if (! $murid) {
                                $statistikHasil['dilewati']++;
                                $barisGagalAtauLewati[] = [
                                    'mentah' => (array) ($item['mentah'] ?? []),
                                    'catatan' => '[LEWATI] Data murid target sudah tidak ditemukan.',
                                ];

                                return;
                            }

                            if ($murid->is_dikunci) {
                                $statistikHasil['dilewati']++;
                                $barisGagalAtauLewati[] = [
                                    'mentah' => (array) ($item['mentah'] ?? []),
                                    'catatan' => '[DILINDUNGI] Berkas sudah berstatus Dikunci & Sah.',
                                ];

                                return;
                            }

                            // Perbarui hanya kolom non-null (tidak menimpa data eksisting dengan sel kosong)
                            $payloadUpdate = [];
                            foreach ($data as $k => $v) {
                                if ($k === 'nomor_register' || $v === null || $v === '') {
                                    continue;
                                }
                                $payloadUpdate[$k] = $v;
                            }

                            if (! empty($payloadUpdate['pindahan_dari_sekolah']) && ($murid->status_konfirmasi_dapodik === 'bukan_pindahan' || empty($murid->status_konfirmasi_dapodik))) {
                                $payloadUpdate['status_konfirmasi_dapodik'] = 'belum_dikonfirmasi';
                                $payloadUpdate['tingkat_kelas_pengajuan'] = $payloadUpdate['tingkat_kelas'] ?? $murid->tingkat_kelas;
                            }

                            if (! empty($payloadUpdate)) {
                                $murid->update($payloadUpdate);
                                if ($murid->pengguna && (isset($payloadUpdate['nama_lengkap']) || isset($payloadUpdate['email']))) {
                                    $murid->pengguna->update(array_filter([
                                        'nama' => $payloadUpdate['nama_lengkap'] ?? null,
                                        'email' => $payloadUpdate['email'] ?? null,
                                    ], static fn ($val) => $val !== null));
                                    $batchMeiliPengguna[] = $murid->pengguna->fresh()->keArrayPencarian();
                                }
                            }

                            $muridSegar = $murid->fresh();
                            $batchMeiliMurid[] = $muridSegar->keArrayPencarian();
                            $idMuridTerdampak[] = $muridSegar->id;
                            $statistikHasil['berhasil_perbarui']++;

                            if ($tempatkanRombel && $tahunAjaranAktif) {
                                if ($this->tempatkanKeRombelJikaCocok($muridSegar, $tahunAjaranAktif, $petaRombelAktif)) {
                                    $statistikHasil['ditempatkan_rombel']++;
                                }
                            }

                            return;
                        }

                        // === MODE TAMBAH BARU ===
                        $nomorRegister = Murid::buatNomorRegisterAbadi();
                        $tanggalDiterima = ! empty($data['diterima_di_tanggal'])
                            ? new DateTimeImmutable((string) $data['diterima_di_tanggal'])
                            : now();
                        $nomorInduk = ! empty($data['nomor_induk'])
                            ? (string) $data['nomor_induk']
                            : Murid::buatNomorInduk($tanggalDiterima);

                        $penggunaMurid = null;
                        $usernameMurid = '-';
                        $sandiMuridPlain = '-';

                        if ($buatAkunMurid) {
                            $usernameMurid = $this->buatUsernameUnik((string) $data['nama_lengkap'], $nomorInduk);
                            $emailAkun = ! empty($data['email'])
                                ? (string) $data['email']
                                : $this->buatEmailInternalUnik($usernameMurid);

                            $sandiMuridPlain = $this->tentukanSandiAwal($kebijakanSandi, $sandiDefault, (string) ($data['tanggal_lahir'] ?? ''));
                            $hashMurid = $hashSeragam ?? Hash::make($sandiMuridPlain);

                            $penggunaMurid = Pengguna::create([
                                'nama' => (string) $data['nama_lengkap'],
                                'nama_pengguna' => $usernameMurid,
                                'email' => $emailAkun,
                                'kata_sandi' => $hashMurid,
                                'peran' => 'murid',
                                'status' => 'aktif',
                                'wajib_ganti_password' => true,
                            ]);
                            $penggunaMurid->syncRoles(['murid']);
                            $batchMeiliPengguna[] = $penggunaMurid->keArrayPencarian();
                            $statistikHasil['akun_murid_dibuat']++;
                        }

                        $isPindahan = ! empty($data['pindahan_dari_sekolah']);
                        $atributCreate = array_merge($data, [
                            'pengguna_id' => $penggunaMurid?->id,
                            'nomor_register' => $nomorRegister,
                            'nomor_induk' => $nomorInduk,
                            'agama' => $data['agama'] ?? 'Islam',
                            'kewarganegaraan' => $data['kewarganegaraan'] ?? 'WNI',
                            'jumlah_saudara_kandung' => (int) ($data['jumlah_saudara_kandung'] ?? 0),
                            'jumlah_saudara_tiri' => (int) ($data['jumlah_saudara_tiri'] ?? 0),
                            'jumlah_saudara_angkat' => (int) ($data['jumlah_saudara_angkat'] ?? 0),
                            'nomor_wa' => $data['nomor_wa'] ?? '-',
                            'alamat_lengkap' => $data['alamat_lengkap'] ?? 'Alamat Belum Diisi',
                            'apakah_luar_negeri' => (bool) ($data['apakah_luar_negeri'] ?? false),
                            'is_abk' => (bool) ($data['is_abk'] ?? false),
                            'status_murid' => $data['status_murid'] ?? 'aktif',
                            'status_siswa' => $data['status_murid'] ?? 'aktif',
                            'is_dikunci' => false,
                            'dikunci_pada' => null,
                            'status_konfirmasi_dapodik' => $isPindahan ? 'belum_dikonfirmasi' : 'bukan_pindahan',
                            'tingkat_kelas_pengajuan' => $isPindahan ? ($data['tingkat_kelas'] ?? null) : null,
                        ]);

                        $murid = Murid::create($atributCreate);

                        // Opsional: Terbitkan atau tautkan akun Orang Tua / Wali (mendukung saudara kandung 1 keluarga)
                        $usernameWali = '-';
                        $sandiWaliPlain = '-';
                        $ketWali = 'Tidak dibuat';

                        if ($buatAkunWali) {
                            [$waliObj, $sandiWali, $statusWali] = $this->resolusiAtauBuatAkunWali(
                                $murid,
                                $kelompokkanWali,
                                $kebijakanSandi,
                                $sandiDefault,
                                $hashSeragam,
                                $cacheWaliKeluarga
                            );
                            $murid->update(['wali_id' => $waliObj->id]);
                            $usernameWali = $waliObj->nama_pengguna;
                            $sandiWaliPlain = $sandiWali;
                            $ketWali = $statusWali;
                            if ($statusWali === 'Akun Wali Baru') {
                                $batchMeiliPengguna[] = $waliObj->keArrayPencarian();
                                $statistikHasil['akun_wali_dibuat']++;
                            }
                        }

                        if ($tempatkanRombel && $tahunAjaranAktif) {
                            if ($this->tempatkanKeRombelJikaCocok($murid, $tahunAjaranAktif, $petaRombelAktif)) {
                                $statistikHasil['ditempatkan_rombel']++;
                            }
                        }

                        $muridSegar = $murid->fresh();
                        $batchMeiliMurid[] = $muridSegar->keArrayPencarian();
                        $idMuridTerdampak[] = $muridSegar->id;
                        $statistikHasil['berhasil_tambah']++;

                        if ($buatAkunMurid || $buatAkunWali) {
                            $kredensialBaru[] = [
                                $muridSegar->nomor_register,
                                (string) ($muridSegar->nomor_induk ?? '-'),
                                $muridSegar->nama_lengkap,
                                $muridSegar->program_pendidikan.' - Kelas '.$muridSegar->tingkat_kelas,
                                $usernameMurid,
                                $sandiMuridPlain,
                                $usernameWali,
                                $sandiWaliPlain,
                                $ketWali,
                            ];
                        }
                    });
                } catch (\Throwable $e) {
                    $statistikHasil['gagal']++;
                    $barisGagalAtauLewati[] = [
                        'mentah' => (array) ($item['mentah'] ?? []),
                        'catatan' => '[GAGAL DB] '.$e->getMessage(),
                    ];
                }
            }
        } finally {
            DapatDicariMeili::$tundaSinkronisasiMeili = $flagMeiliSebelumnya;
        }

        // Batch sync ke Meilisearch (1 kali payload per indeks, aman dari timeout!)
        try {
            $meili = app(LayananMeilisearch::class);
            if (! empty($batchMeiliMurid)) {
                $meili->indeksDokumen('murid', $batchMeiliMurid);
            }
            if (! empty($batchMeiliPengguna)) {
                $meili->indeksDokumen('pengguna', $batchMeiliPengguna);
            }
        } catch (\Throwable) {
        }

        // Invalidasi cache lintas 6 peran (Admin, Kepala Sekolah, Asesor)
        hapus_cache_badge_admin();
        hapus_cache_badge_kepala_sekolah();
        LayananAuditAkreditasi::bersihkanCache();

        // Buat berkas unduhan pasca-impor (Kredensial & Laporan Error/Lewati) secara aman di private storage
        $tokenHasil = Str::uuid()->toString();
        $adaKredensial = false;
        $adaLaporanError = false;

        if (! empty($kredensialBaru)) {
            $this->excel->tulisXlsx([
                [
                    'nama' => 'Kredensial_Akun_Baru',
                    'header' => [
                        'Nomor Register',
                        'NIS Lokal',
                        'Nama Lengkap Murid',
                        'Program & Kelas',
                        'Username Murid',
                        'Kata Sandi Awal Murid',
                        'Username Orang Tua',
                        'Kata Sandi Awal Ortu',
                        'Keterangan Akun Wali',
                    ],
                    'baris' => $kredensialBaru,
                    'lebar_kolom' => [20, 14, 28, 22, 22, 20, 24, 20, 26],
                    'kolom_teks' => [0, 1, 4, 5, 6, 7],
                ],
            ], storage_path('app/private/'.self::DIREKTORI_STAGING."/kredensial_{$tokenHasil}.xlsx"));
            $adaKredensial = true;
        }

        if (! empty($barisGagalAtauLewati)) {
            $headerError = array_values((array) ($staging['header_asli'] ?? []));
            $kolomCatatanIdx = count($headerError);
            $headerError[] = 'Status & Catatan SIMPIKAT';

            $rowsError = [];
            foreach ($barisGagalAtauLewati as $bErr) {
                $rowPad = array_pad(array_values($bErr['mentah']), $kolomCatatanIdx, '');
                $rowPad = array_slice($rowPad, 0, $kolomCatatanIdx);
                $rowPad[] = $bErr['catatan'];
                $rowsError[] = $rowPad;
            }

            $this->excel->tulisXlsx([
                [
                    'nama' => 'Baris_Gagal_Dan_Dilewati',
                    'header' => $headerError,
                    'baris' => $rowsError,
                    'kolom_error' => [$kolomCatatanIdx],
                ],
            ], storage_path('app/private/'.self::DIREKTORI_STAGING."/error_{$tokenHasil}.xlsx"));
            $adaLaporanError = true;
        }

        // Simpan metadata kepemilikan token hasil (untuk validasi unduhan private per Admin)
        $ringkasanAkhir = [
            'token_hasil' => $tokenHasil,
            'admin_id' => $adminId,
            'selesai_pada' => now()->toIso8601String(),
            'nama_file' => $staging['nama_file'],
            'mode' => $staging['mode'],
            'statistik' => $statistikHasil,
            'ada_kredensial' => $adaKredensial,
            'ada_laporan_error' => $adaLaporanError,
        ];

        Storage::disk('local')->put(
            self::DIREKTORI_STAGING."/hasil_{$tokenHasil}.json",
            json_encode($ringkasanAkhir, JSON_UNESCAPED_UNICODE)
        );

        // Hapus staging pratinjau agar tidak dieksekusi ganda
        Storage::disk('local')->delete(self::DIREKTORI_STAGING."/staging_{$token}.json");

        // Catat 1 Log Audit ringkasan batch
        LogAudit::catat(
            tindakan: 'impor_excel_buku_induk',
            modul: 'buku_induk',
            baru: [
                'nama_file' => $staging['nama_file'],
                'mode' => $staging['mode'],
                'statistik' => $statistikHasil,
                'jumlah_id_terdampak' => count($idMuridTerdampak),
                'sampel_id_murid' => array_slice($idMuridTerdampak, 0, 25),
            ]
        );

        return $ringkasanAkhir;
    }

    /**
     * Ambil jalur berkas hasil (kredensial / error) tervalidasi kepemilikan Admin.
     *
     * @return array{path: string, filename: string}|null
     */
    public function ambilBerkasHasil(string $tokenHasil, string $tipe, int $adminId): ?array
    {
        if (! preg_match('/^[a-f0-9-]{36}$/i', $tokenHasil)) {
            return null;
        }

        $metaPath = self::DIREKTORI_STAGING."/hasil_{$tokenHasil}.json";
        if (! Storage::disk('local')->exists($metaPath)) {
            return null;
        }

        $meta = json_decode((string) Storage::disk('local')->get($metaPath), true);
        if (! is_array($meta) || (int) ($meta['admin_id'] ?? 0) !== $adminId) {
            return null;
        }

        $prefix = $tipe === 'kredensial' ? 'kredensial' : 'error';
        $fullPath = storage_path('app/private/'.self::DIREKTORI_STAGING."/{$prefix}_{$tokenHasil}.xlsx");
        if (! is_file($fullPath)) {
            return null;
        }

        $filename = $tipe === 'kredensial'
            ? 'Kredensial_Akun_Impor_Buku_Induk_'.date('Ymd_His').'.xlsx'
            : 'Laporan_Error_Impor_Buku_Induk_'.date('Ymd_His').'.xlsx';

        return ['path' => $fullPath, 'filename' => $filename];
    }

    /**
     * Deteksi baris header terbaik di antara 10 baris pertama spreadsheet (mendukung header Dapodik).
     *
     * @param  array<int, array<int, string>>  $baris
     * @return array{0: int, 1: array{terpetakan: array<int, string>, tidak_dikenali: array<int, string>}}
     */
    private function temukanBarisHeader(array $baris): array
    {
        $maksCek = min(10, count($baris));
        $terbaikIdx = 0;
        $terbaikSkor = -1;
        $terbaikPeta = ['terpetakan' => [], 'tidak_dikenali' => []];

        for ($i = 0; $i < $maksCek; $i++) {
            $peta = PetaKolomBukuIndukExcel::petakanHeader($baris[$i]);
            $skor = count($peta['terpetakan']);
            if (in_array('nama_lengkap', $peta['terpetakan'], true)) {
                $skor += 5;
            }
            if ($skor > $terbaikSkor) {
                $terbaikSkor = $skor;
                $terbaikIdx = $i;
                $terbaikPeta = $peta;
            }
        }

        return [$terbaikIdx, $terbaikPeta];
    }

    /**
     * Tentukan kata sandi awal akun baru sesuai kebijakan Admin.
     */
    private function tentukanSandiAwal(string $kebijakan, string $sandiDefault, string $tanggalLahir): string
    {
        if ($kebijakan === 'default_seragam' && strlen($sandiDefault) >= 6) {
            return $sandiDefault;
        }

        if ($kebijakan === 'tanggal_lahir' && preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $tanggalLahir, $m)) {
            return $m[3].$m[2].$m[1]; // DDMMYYYY
        }

        return 'Pikat#'.strtoupper(Str::random(6));
    }

    /**
     * Buat username unik deterministik untuk murid baru.
     */
    private function buatUsernameUnik(string $namaLengkap, string $nomorInduk): string
    {
        $slug = strtolower((string) preg_replace('/[^a-zA-Z0-9]/', '', Str::slug($namaLengkap, '')));
        if ($slug === '') {
            $slug = 'murid';
        }
        $dasar = substr($slug, 0, 14).substr(preg_replace('/\D/', '', $nomorInduk) ?: (string) rand(100, 999), -4);
        $kandidat = $dasar;
        $counter = 1;
        while (Pengguna::where('nama_pengguna', $kandidat)->exists()) {
            $kandidat = $dasar.$counter;
            $counter++;
        }

        return $kandidat;
    }

    /**
     * Buat email internal unik untuk akun login murid/wali yang belum memiliki email pribadi.
     */
    private function buatEmailInternalUnik(string $username): string
    {
        $kandidat = $username.'@murid.pkbmpikat.com';
        $counter = 1;
        while (Pengguna::where('email', $kandidat)->exists()) {
            $kandidat = $username.$counter.'@murid.pkbmpikat.com';
            $counter++;
        }

        return $kandidat;
    }

    /**
     * Resolusi akun wali eksisting (pengelompokan saudara kandung satu keluarga) atau buat baru.
     *
     * @param  array<string, array{pengguna: Pengguna, sandi: string}>  $cacheWaliKeluarga
     * @return array{0: Pengguna, 1: string, 2: string}
     */
    private function resolusiAtauBuatAkunWali(
        Murid $murid,
        bool $kelompokkanWali,
        string $kebijakanSandi,
        string $sandiDefault,
        ?string $hashSeragam,
        array &$cacheWaliKeluarga
    ): array {
        $kunciKeluarga = null;
        if ($kelompokkanWali) {
            $waDigit = preg_replace('/\D/', '', (string) ($murid->nomor_wa_orangtua ?: ($murid->telepon_ayah ?: ($murid->telepon_ibu ?: '')))) ?? '';
            if (strlen($waDigit) >= 9) {
                $kunciKeluarga = 'wa:'.$waDigit;
            } elseif (! empty($murid->nama_ayah) && ! empty($murid->nama_ibu)) {
                $kunciKeluarga = 'ortu:'.strtolower(trim($murid->nama_ayah)).'|'.strtolower(trim($murid->nama_ibu));
            }
        }

        if ($kunciKeluarga !== null && isset($cacheWaliKeluarga[$kunciKeluarga])) {
            return [
                $cacheWaliKeluarga[$kunciKeluarga]['pengguna'],
                '(Sama dengan saudara kandung)',
                'Tertaut Keluarga (Batch)',
            ];
        }

        // Cek apakah saudara kandung di DB sudah punya akun wali (berdasarkan nomor_wa_orangtua sama)
        if ($kunciKeluarga !== null && str_starts_with($kunciKeluarga, 'wa:') && ! empty($murid->nomor_wa_orangtua)) {
            $saudara = Murid::where('id', '!=', $murid->id)
                ->whereNotNull('wali_id')
                ->where('nomor_wa_orangtua', $murid->nomor_wa_orangtua)
                ->with('wali')
                ->first();
            if ($saudara?->wali) {
                $cacheWaliKeluarga[$kunciKeluarga] = ['pengguna' => $saudara->wali, 'sandi' => '(Akun Eksisting)'];

                return [$saudara->wali, '(Akun Wali Eksisting)', 'Tertaut Akun Wali Eksisting'];
            }
        }

        $namaWali = $murid->nama_wali ?: ($murid->nama_ayah ?: ($murid->nama_ibu ?: 'Orang Tua dari '.$murid->nama_lengkap));
        $slugWali = strtolower((string) preg_replace('/[^a-zA-Z0-9]/', '', Str::slug($murid->nama_lengkap, '')));
        $baseUser = 'ortu.'.substr($slugWali ?: 'wali', 0, 12).substr((string) ($murid->nomor_induk ?: rand(100, 999)), -4);
        $usernameWali = $baseUser;
        $counter = 1;
        while (Pengguna::where('nama_pengguna', $usernameWali)->exists()) {
            $usernameWali = $baseUser.$counter;
            $counter++;
        }

        $emailWali = $usernameWali.'@ortu.pkbmpikat.com';
        $cEmail = 1;
        while (Pengguna::where('email', $emailWali)->exists()) {
            $emailWali = $usernameWali.$cEmail.'@ortu.pkbmpikat.com';
            $cEmail++;
        }

        $sandiPlain = $this->tentukanSandiAwal($kebijakanSandi, $sandiDefault, (string) ($murid->tanggal_lahir?->format('Y-m-d') ?? ''));
        $hashWali = $hashSeragam ?? Hash::make($sandiPlain);

        $wali = Pengguna::create([
            'nama' => $namaWali,
            'nama_pengguna' => $usernameWali,
            'email' => $emailWali,
            'kata_sandi' => $hashWali,
            'peran' => 'orang_tua',
            'status' => 'aktif',
            'wajib_ganti_password' => true,
        ]);
        $wali->syncRoles(['orang_tua']);

        if ($kunciKeluarga !== null) {
            $cacheWaliKeluarga[$kunciKeluarga] = ['pengguna' => $wali, 'sandi' => $sandiPlain];
        }

        return [$wali, $sandiPlain, 'Akun Wali Baru'];
    }

    /**
     * Tempatkan murid ke Rombel Tahun Ajaran aktif bila ada kecocokan tunggal (Program + Tingkat).
     *
     * @param  array<string, array<int, Rombel>>  $petaRombelAktif
     */
    private function tempatkanKeRombelJikaCocok(Murid $murid, TahunAjaran $tahunAjaran, array $petaRombelAktif): bool
    {
        $kunci = Murid::normalisasiProgramDasar($murid->program_pendidikan).'|'.Murid::normalisasiTingkatAngka($murid->tingkat_kelas);
        $kandidat = $petaRombelAktif[$kunci] ?? [];
        if (count($kandidat) !== 1) {
            return false;
        }

        /** @var Rombel $rombel */
        $rombel = $kandidat[0];
        $rapor = RaporAkademik::firstOrCreate(
            [
                'murid_id' => $murid->id,
                'tahun_ajaran_id' => $tahunAjaran->id,
                'rombel_id' => $rombel->id,
            ],
            [
                'is_terbit' => false,
            ]
        );

        if ($rapor->wasRecentlyCreated) {
            $mapelList = $rombel->mataPelajaran;
            if ($mapelList->isEmpty()) {
                $mapelList = MataPelajaran::where('program', $rombel->program)->get();
            }
            foreach ($mapelList as $mp) {
                NilaiAkademik::firstOrCreate(
                    [
                        'rapor_akademik_id' => $rapor->id,
                        'mata_pelajaran_id' => $mp->id,
                    ],
                    [
                        'tutor_id' => $mp->pivot->tutor_id ?? $rombel->tutor_id,
                        'nilai_pengetahuan' => 0,
                        'predikat_pengetahuan' => 'D',
                        'nilai_keterampilan' => 0,
                        'predikat_keterampilan' => 'D',
                        'nilai_sikap' => 'B',
                        'sikap_dalam_mapel' => 'B',
                        'sikap_antar_mapel' => 'B',
                        'deskripsi_capaian' => 'Semester berjalan.',
                    ]
                );
            }

            return true;
        }

        return false;
    }

    /**
     * Bersihkan berkas staging & rekap sementara yang sudah lebih dari 2 jam.
     */
    private function bersihkanStagingKedaluwarsa(): void
    {
        try {
            $disk = Storage::disk('local');
            if (! $disk->exists(self::DIREKTORI_STAGING)) {
                return;
            }
            $batas = time() - self::UMUR_STAGING_DETIK;
            foreach ($disk->files(self::DIREKTORI_STAGING) as $file) {
                if ($disk->lastModified($file) < $batas) {
                    $disk->delete($file);
                }
            }
        } catch (\Throwable) {
        }
    }
}
