<?php

declare(strict_types=1);

namespace App\Services\Keuangan;

use App\Models\Murid;
use App\Models\Pengguna;
use App\Models\RaporAkademik;
use App\Models\TagihanEntitasTujuan;
use App\Models\TagihanPaketTahunan;
use App\Models\TagihanPembayaran;
use App\Models\TagihanRiwayatPembayaran;
use App\Models\TahunAjaran;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Layanan inti pengelolaan Tagihan Semester dibagi per bulan:
 * 1. Penerbitan paket semester (perorangan, keluarga, rombel, massal) dengan nominal ditentukan admin.
 * 2. Perhitungan tunggakan bergulir (carry-over) tanpa double-counting akuntansi.
 * 3. Simulasi & kandidat alokasi FIFO (waterfall) untuk kelebihan bayar memotong bulan berikutnya.
 */
class LayananTagihanSemester
{
    public const NAMA_BULAN = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    public const NAMA_BULAN_SINGKAT = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];

    /**
     * Batas pengaman penerbitan otomatis saat terjadi kelebihan bayar:
     * maksimal +1 semester (+6 bulan) untuk mencegah typo nol / penerbitan bertahun-tahun.
     */
    public const MAKS_SEMESTER_OTOMATIS = 1;

    public const MAKS_BULAN_MANDIRI_OTOMATIS = 6;

    /**
     * Proporsi angsuran baku untuk Tagihan Semester (maksimal 3 bulan):
     * Bulan ke-1 = 50%, Bulan ke-2 = 25%, Bulan ke-3 = 25%.
     *
     * @var array<int, int>
     */
    public const PROPORSI_SEMESTER_3_BULAN = [50, 25, 25];

    /**
     * Daftar nilai tingkat kelas akhir pada jenjang Paket A (6), Paket B (9), dan Paket C (12).
     */
    public const TINGKAT_KELAS_AKHIR = ['6', 'VI', 'KELAS 6', '9', 'IX', 'KELAS 9', '12', 'XII', 'KELAS 12'];

    /**
     * Deteksi apakah murid berada pada tingkat akhir (Kelas 6/9/12) atau sudah tidak aktif (lulus/mutasi).
     */
    public static function deteksiTingkatAkhir(?Murid $murid): bool
    {
        if (! $murid) {
            return false;
        }

        $statusMurid = strtolower(trim((string) ($murid->status_murid ?: $murid->status_siswa ?: 'aktif')));
        if (in_array($statusMurid, ['lulus', 'alumni', 'mutasi', 'keluar', 'nonaktif'], true)) {
            return true;
        }

        $tingkat = strtoupper(trim((string) ($murid->tingkat_kelas ?? '')));
        if ($tingkat === '') {
            return false;
        }

        if (in_array($tingkat, self::TINGKAT_KELAS_AKHIR, true)) {
            return true;
        }

        // Tangkap format seperti "Kelas 12 IPS", "XII", "Tingkat 9", dll.
        return (bool) preg_match('/\b(6|9|12|VI|IX|XII)\b/', $tingkat);
    }

    /**
     * Hasilkan konfigurasi bulan untuk:
     * - Tagihan SPP (6 bulan: Ganjil Jul-Des / Genap Jan-Jun)
     * - Tagihan Semester (maksimal 3 bulan: default Ganjil Jul-Sep / Genap Jan-Mar, atau mulai dari bulan kustom)
     *
     * @return array{
     *     semester: string,
     *     tanggal_mulai_semester: string,
     *     tanggal_akhir_semester: string,
     *     bulan_list: array<int, array{urutan: int, bulan: int, tahun: int, nama_bulan: string, singkat: string, tanggal_jatuh_tempo: string}>
     * }
     */
    public function susunPeriodeBulanSemester(
        string $semester,
        int $tahunAjaranAwal,
        int $hariJatuhTempo = 10,
        int $jumlahBulan = 6,
        ?int $bulanMulaiKustom = null
    ): array {
        $semesterNorm = strtolower(trim($semester)) === 'genap' ? 'genap' : 'ganjil';
        $hari = max(1, min(28, $hariJatuhTempo));
        $jumlahBulan = max(1, min(6, $jumlahBulan));

        if ($bulanMulaiKustom !== null && $bulanMulaiKustom >= 1 && $bulanMulaiKustom <= 12) {
            $tahunSaatIni = $semesterNorm === 'genap' && $bulanMulaiKustom <= 6
                ? $tahunAjaranAwal + 1
                : $tahunAjaranAwal;
            $bulanSaatIni = $bulanMulaiKustom;

            $bulanList = [];
            for ($idx = 0; $idx < $jumlahBulan; $idx++) {
                $bulanList[] = [
                    'urutan' => $idx + 1,
                    'bulan' => $bulanSaatIni,
                    'tahun' => $tahunSaatIni,
                    'nama_bulan' => self::NAMA_BULAN[$bulanSaatIni],
                    'singkat' => self::NAMA_BULAN_SINGKAT[$bulanSaatIni],
                    'tanggal_jatuh_tempo' => Carbon::create($tahunSaatIni, $bulanSaatIni, $hari)->toDateString(),
                ];
                $bulanSaatIni++;
                if ($bulanSaatIni > 12) {
                    $bulanSaatIni = 1;
                    $tahunSaatIni++;
                }
            }

            $pertama = $bulanList[0];
            $terakhir = $bulanList[count($bulanList) - 1];
            $mulai = Carbon::create($pertama['tahun'], $pertama['bulan'], 1)->toDateString();
            $akhir = Carbon::create($terakhir['tahun'], $terakhir['bulan'], 1)->endOfMonth()->toDateString();

            return [
                'semester' => $semesterNorm,
                'tanggal_mulai_semester' => $mulai,
                'tanggal_akhir_semester' => $akhir,
                'bulan_list' => $bulanList,
            ];
        }

        if ($semesterNorm === 'ganjil') {
            $bulanSemua = [7, 8, 9, 10, 11, 12];
            $tahunPeriode = $tahunAjaranAwal;
        } else {
            $bulanSemua = [1, 2, 3, 4, 5, 6];
            $tahunPeriode = $tahunAjaranAwal + 1;
        }

        $bulanAngka = array_slice($bulanSemua, 0, $jumlahBulan);
        $bulanList = [];
        foreach ($bulanAngka as $idx => $b) {
            $bulanList[] = [
                'urutan' => $idx + 1,
                'bulan' => $b,
                'tahun' => $tahunPeriode,
                'nama_bulan' => self::NAMA_BULAN[$b],
                'singkat' => self::NAMA_BULAN_SINGKAT[$b],
                'tanggal_jatuh_tempo' => Carbon::create($tahunPeriode, $b, $hari)->toDateString(),
            ];
        }

        $pertama = $bulanList[0];
        $terakhir = $bulanList[count($bulanList) - 1];
        $mulai = Carbon::create($pertama['tahun'], $pertama['bulan'], 1)->toDateString();
        $akhir = Carbon::create($terakhir['tahun'], $terakhir['bulan'], 1)->endOfMonth()->toDateString();

        return [
            'semester' => $semesterNorm,
            'tanggal_mulai_semester' => $mulai,
            'tanggal_akhir_semester' => $akhir,
            'bulan_list' => $bulanList,
        ];
    }

    /**
     * Bagi nominal total Tagihan Semester menjadi tepat 3 angsuran bulanan berproporsi 50% - 25% - 25%.
     * Selisih pembulatan dimasukkan ke bulan ke-3 agar jumlah 3 angsuran selalu 100% presisi.
     *
     * @return array<int, float>
     */
    public static function bagiNominalSemesterTigaBulan(float $totalSemester): array
    {
        $totalBulat = (int) round(max(0.0, $totalSemester));
        $bulan1 = (int) round($totalBulat * 0.50);
        $bulan2 = (int) round($totalBulat * 0.25);
        $bulan3 = max(0, $totalBulat - $bulan1 - $bulan2);

        return [(float) $bulan1, (float) $bulan2, (float) $bulan3];
    }

    /**
     * Bagi nominal total semester secara merata ke N bulan aktif (sisa pembulatan masuk bulan terakhir agar SUM presisi 100%).
     *
     * @return array<int, float>
     */
    public static function bagiRataNominalSemester(float $totalSemester, int $jumlahBulan = 6): array
    {
        $jumlahBulan = max(1, $jumlahBulan);
        $totalBulat = (int) round($totalSemester);
        $dasar = intdiv($totalBulat, $jumlahBulan);
        $sisa = $totalBulat - ($dasar * $jumlahBulan);

        $hasil = [];
        for ($i = 0; $i < $jumlahBulan; $i++) {
            $hasil[] = (float) ($i === $jumlahBulan - 1 ? $dasar + $sisa : $dasar);
        }

        return $hasil;
    }

    /**
     * Ekstrak tahun ajaran awal dari objek TahunAjaran (misal "2026/2027" -> 2026).
     */
    public static function ekstrakTahunAwal(?TahunAjaran $tahunAjaran, ?string $tanggalFallback = null): int
    {
        if ($tahunAjaran) {
            if ($tahunAjaran->tanggal_mulai) {
                return (int) $tahunAjaran->tanggal_mulai->format('Y');
            }
            if (preg_match('/(20\d{2})/', (string) $tahunAjaran->nama, $m)) {
                return (int) $m[1];
            }
        }

        if ($tanggalFallback) {
            return (int) date('Y', strtotime($tanggalFallback));
        }

        return (int) date('Y');
    }

    /**
     * Terbitkan paket Tagihan Semester (3 bulan: 50% / 25% / 25%) ATAU Tagihan SPP (6 bulan)
     * dengan nominal ditentukan oleh Admin.
     * Mendukung target: murid tunggal, keluarga (wali), rombel, atau seluruh murid aktif.
     *
     * @return array{dibuat: array<int, TagihanPaketTahunan>, dilewati: array<int, string>}
     *
     * @throws Exception
     */
    public function terbitkanPaketSemester(array $payload, Pengguna $admin): array
    {
        $tipePaket = strtolower(trim((string) ($payload['tipe_paket'] ?? 'spp')));
        if (! in_array($tipePaket, ['semester', 'spp'], true)) {
            $tipePaket = 'spp';
        }
        $isTagihanSemester3Bln = $tipePaket === 'semester';

        $modeTarget = (string) ($payload['mode_target'] ?? 'murid');
        $semester = strtolower((string) ($payload['semester'] ?? 'ganjil')) === 'genap' ? 'genap' : 'ganjil';
        $tahunAjaranId = ! empty($payload['tahun_ajaran_id']) ? (int) $payload['tahun_ajaran_id'] : null;
        $tahunAjaran = $tahunAjaranId ? TahunAjaran::find($tahunAjaranId) : (TahunAjaran::where('is_aktif', true)->first() ?? TahunAjaran::latest('id')->first());
        $tahunAjaranId = $tahunAjaran?->id;

        $tanggalTerbit = (string) ($payload['tanggal_surat'] ?? now()->toDateString());
        $tahunAwal = ! empty($payload['tahun_mulai'])
            ? (int) $payload['tahun_mulai']
            : self::ekstrakTahunAwal($tahunAjaran, $tanggalTerbit);
        $hariJatuhTempo = (int) ($payload['hari_jatuh_tempo'] ?? 10);
        $bulanMulaiKustom = ! empty($payload['bulan_mulai']) ? (int) $payload['bulan_mulai'] : null;

        $entitasId = ! empty($payload['entitas_tujuan_id']) ? (int) $payload['entitas_tujuan_id'] : null;
        if (! $entitasId) {
            $entitasId = TagihanEntitasTujuan::aktif()->value('id');
        }

        $jumlahBulanTarget = $isTagihanSemester3Bln ? 3 : 6;
        $periode = $this->susunPeriodeBulanSemester($semester, $tahunAwal, $hariJatuhTempo, $jumlahBulanTarget, $bulanMulaiKustom);
        $bulanList = $periode['bulan_list'];
        $jumlahBulan = count($bulanList);

        $nominalPerBulanArr = [];
        $persentasePerBulanArr = [];
        $bulanAktifArr = [];
        $skemaAngsuran = $isTagihanSemester3Bln ? '50_25_25' : 'rata_6_bulan';

        if ($isTagihanSemester3Bln) {
            // TAGIHAN SEMESTER: Angsuran maksimal 3 bulan dengan ketentuan mutlak 50% - 25% - 25%
            $totalInput = (float) ($payload['nominal_total_semester'] ?? 0);
            if ($totalInput <= 0) {
                throw new Exception('Nominal total Tagihan Semester harus lebih besar dari Rp 0.');
            }
            $nominalPerBulanArr = self::bagiNominalSemesterTigaBulan($totalInput);
            $persentasePerBulanArr = [50.0, 25.0, 25.0];
            $bulanAktifArr = [true, true, true];
        } else {
            // TAGIHAN SPP: Jangka waktu 6 bulan (per_bulan | total_semester | kustom)
            $modeNominal = (string) ($payload['mode_nominal'] ?? 'per_bulan');
            $persentasePerBulanArr = array_fill(0, $jumlahBulan, null);

            if ($modeNominal === 'kustom' && ! empty($payload['nominal_bulan']) && is_array($payload['nominal_bulan'])) {
                $skemaAngsuran = 'kustom_6_bulan';
                for ($i = 0; $i < $jumlahBulan; $i++) {
                    $val = (float) ($payload['nominal_bulan'][$i] ?? 0);
                    $aktif = isset($payload['bulan_aktif'])
                        ? in_array((string) ($i + 1), array_map('strval', (array) $payload['bulan_aktif']), true)
                        : ($val > 0);
                    $nominalPerBulanArr[$i] = $aktif ? max(0.0, $val) : 0.0;
                    $bulanAktifArr[$i] = $aktif && $nominalPerBulanArr[$i] > 0;
                }
            } elseif ($modeNominal === 'total_semester') {
                $totalInput = (float) ($payload['nominal_total_semester'] ?? 0);
                if ($totalInput <= 0) {
                    throw new Exception('Nominal total SPP 6 bulan harus lebih besar dari Rp 0.');
                }
                $nominalPerBulanArr = self::bagiRataNominalSemester($totalInput, $jumlahBulan);
                $bulanAktifArr = array_fill(0, $jumlahBulan, true);
            } else {
                $nominalSatuan = (float) ($payload['nominal_per_bulan'] ?? 0);
                if ($nominalSatuan <= 0) {
                    throw new Exception('Nominal SPP per bulan harus lebih besar dari Rp 0.');
                }
                $nominalPerBulanArr = array_fill(0, $jumlahBulan, $nominalSatuan);
                $bulanAktifArr = array_fill(0, $jumlahBulan, true);
            }
        }

        $jumlahAktif = count(array_filter($bulanAktifArr));
        if ($jumlahAktif === 0) {
            throw new Exception('Minimal harus ada 1 bulan aktif dengan nominal lebih besar dari Rp 0.');
        }

        $totalKewajibanTemplate = array_sum($nominalPerBulanArr);
        $rataRataPerBulan = round($totalKewajibanTemplate / $jumlahAktif, 2);
        $defaultPrefix = $isTagihanSemester3Bln ? 'Tagihan Semester' : 'Tagihan SPP';
        $judulPrefix = trim((string) ($payload['judul_prefix'] ?? ''));
        if ($judulPrefix === '') {
            $judulPrefix = $defaultPrefix;
        }

        // Resolusi daftar murid sasaran
        $muridList = $this->resolusiDaftarMuridSasaran($modeTarget, $payload);
        if ($muridList->isEmpty()) {
            throw new Exception('Tidak ditemukan murid aktif pada sasaran penerbitan yang dipilih.');
        }

        $dibuat = [];
        $dilewati = [];

        DB::transaction(function () use (
            $muridList,
            $tipePaket,
            $isTagihanSemester3Bln,
            $skemaAngsuran,
            $semester,
            $tahunAjaranId,
            $tahunAwal,
            $entitasId,
            $tanggalTerbit,
            $periode,
            $bulanList,
            $nominalPerBulanArr,
            $persentasePerBulanArr,
            $bulanAktifArr,
            $jumlahAktif,
            $rataRataPerBulan,
            $judulPrefix,
            $payload,
            $admin,
            &$dibuat,
            &$dilewati
        ): void {
            foreach ($muridList as $murid) {
                // Cegah duplikasi per kombinasi (murid + tipe_paket + semester + tahun ajaran)
                // Murid BOLEH memiliki 1 Tagihan Semester (3 Bulan) DAN 1 Tagihan SPP (6 Bulan) sekaligus!
                $sudahAda = TagihanPaketTahunan::where('murid_id', $murid->id)
                    ->where('tipe_paket', $tipePaket)
                    ->where('semester', $semester)
                    ->where('status_paket', '!=', 'batal')
                    ->when($tahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $tahunAjaranId))
                    ->when(! $tahunAjaranId, fn ($q) => $q->whereDate('tanggal_mulai_semester', $periode['tanggal_mulai_semester']))
                    ->exists();

                if ($sudahAda) {
                    $dilewati[] = $murid->nama_lengkap;

                    continue;
                }

                $nomorSurat = TagihanPaketTahunan::generateNomorSurat($tahunAwal, $tipePaket, $semester);
                $program = ! empty($payload['program_layanan'])
                    ? (string) $payload['program_layanan']
                    : ($murid->program_pendidikan ?: 'Pendidikan Kesetaraan');

                $paket = TagihanPaketTahunan::create([
                    'nomor_surat' => $nomorSurat,
                    'tipe_paket' => $tipePaket,
                    'skema_angsuran' => $skemaAngsuran,
                    'semester' => $semester,
                    'jumlah_bulan' => $jumlahAktif,
                    'nominal_per_bulan' => $rataRataPerBulan,
                    'tahun_ajaran_id' => $tahunAjaranId,
                    'murid_id' => $murid->id,
                    'peserta_didik_id' => $murid->id,
                    'wali_id' => $murid->wali_id ?: (! empty($payload['wali_id']) ? (int) $payload['wali_id'] : null),
                    'entitas_tujuan_id' => $entitasId,
                    'tanggal_surat' => $tanggalTerbit,
                    'tanggal_mulai_semester' => $periode['tanggal_mulai_semester'],
                    'tanggal_akhir_semester' => $periode['tanggal_akhir_semester'],
                    'program_layanan' => $program,
                    'total_kewajiban' => 0,
                    'total_terbayar' => 0,
                    'sisa_kewajiban' => 0,
                    'status_paket' => 'aktif',
                    'catatan' => $payload['catatan'] ?? null,
                    'created_by' => $admin->id,
                ]);

                $totalKewajiban = 0.0;
                $labelSem = $semester === 'genap' ? 'Semester Genap' : 'Semester Ganjil';

                foreach ($bulanList as $idx => $infoBulan) {
                    $aktif = $bulanAktifArr[$idx];
                    $nominal = $nominalPerBulanArr[$idx];
                    $persen = $persentasePerBulanArr[$idx] ?? null;
                    $nomorTagihan = TagihanPembayaran::generateNomorTagihan();

                    $uraianPos = $isTagihanSemester3Bln
                        ? "{$labelSem} - Angsuran Bulan ke-{$infoBulan['urutan']} dari 3 (".(int) $persen.'%)'
                        : "{$labelSem} - Bulan ke-{$infoBulan['urutan']} dari ".count($bulanList);

                    $judulPos = $isTagihanSemester3Bln
                        ? "{$judulPrefix} Angsuran {$infoBulan['urutan']} (".(int) $persen."%) - {$infoBulan['nama_bulan']} {$infoBulan['tahun']}"
                        : "{$judulPrefix} {$infoBulan['nama_bulan']} {$infoBulan['tahun']}";

                    TagihanPembayaran::create([
                        'nomor_tagihan' => $nomorTagihan,
                        'paket_tahunan_id' => $paket->id,
                        'murid_id' => $murid->id,
                        'peserta_didik_id' => $murid->id,
                        'entitas_tujuan_id' => $entitasId,
                        'nomor_urut' => $infoBulan['urutan'],
                        'persentase_angsuran' => $persen,
                        'judul_tagihan' => $judulPos,
                        'uraian' => $uraianPos,
                        'periode_bulan' => $infoBulan['bulan'],
                        'periode_tahun' => $infoBulan['tahun'],
                        'nominal_tagihan' => $nominal,
                        'total_terbayar' => 0,
                        'sisa_tagihan' => $aktif ? $nominal : 0,
                        'tanggal_tagihan' => $tanggalTerbit,
                        'tanggal_jatuh_tempo' => $infoBulan['tanggal_jatuh_tempo'],
                        'status' => $aktif ? 'belum_dibayar' : 'tidak_aktif',
                        'catatan_admin' => $payload['catatan'] ?? null,
                        'created_by' => $admin->id,
                    ]);

                    if ($aktif) {
                        $totalKewajiban += $nominal;
                    }
                }

                $paket->update([
                    'total_kewajiban' => $totalKewajiban,
                    'sisa_kewajiban' => $totalKewajiban,
                ]);

                $dibuat[] = $paket;
            }
        });

        // Kirim notifikasi sistem ke orang tua
        try {
            foreach ($dibuat as $pkt) {
                $waliId = $pkt->wali_id ?: $pkt->murid?->wali_id;
                if ($waliId) {
                    hapus_cache_badge_orang_tua((int) $waliId);
                    $waliUser = Pengguna::find($waliId);
                    $ketSkema = $pkt->isTagihanSemester()
                        ? 'angsuran maksimal 3 bulan (50% - 25% - 25%)'
                        : "dibagi {$pkt->jumlah_bulan} bulan";
                    $waliUser?->notify(new \App\Notifications\NotifikasiSistem(
                        judul: $pkt->label_semester.' Terbit',
                        pesan: $pkt->label_semester.' untuk Ananda '.($pkt->murid?->nama_lengkap ?? 'Murid').' telah diterbitkan sebesar Rp '.number_format((float) $pkt->total_kewajiban, 0, ',', '.')." ({$ketSkema}).",
                        tautan: route('orangtua.tagihan.index', ['anak_id' => $pkt->murid_id]),
                        kategori: 'keuangan'
                    ));
                }
            }
        } catch (\Throwable) {
        }

        return [
            'dibuat' => $dibuat,
            'dilewati' => $dilewati,
        ];
    }

    /**
     * Resolusi daftar murid aktif berdasarkan mode sasaran penerbitan.
     *
     * @return Collection<int, Murid>
     */
    protected function resolusiDaftarMuridSasaran(string $modeTarget, array $payload): Collection
    {
        if ($modeTarget === 'murid' || $modeTarget === 'siswa') {
            $id = (int) ($payload['murid_id'] ?? $payload['peserta_didik_id'] ?? 0);

            return $id > 0 ? Murid::where('id', $id)->get() : collect();
        }

        if ($modeTarget === 'keluarga') {
            $waliId = (int) ($payload['wali_id'] ?? 0);

            return Murid::where('wali_id', $waliId)
                ->where(fn ($q) => $q->where('status_murid', 'aktif')->orWhere('status_siswa', 'aktif'))
                ->orderBy('nama_lengkap')
                ->get();
        }

        if ($modeTarget === 'rombel') {
            $rombelId = (int) ($payload['rombel_id'] ?? 0);
            $muridIds = RaporAkademik::where('rombel_id', $rombelId)
                ->pluck('murid_id')
                ->unique()
                ->all();

            if (empty($muridIds)) {
                return collect();
            }

            return Murid::whereIn('id', $muridIds)
                ->where(fn ($q) => $q->where('status_murid', 'aktif')->orWhere('status_siswa', 'aktif'))
                ->orderBy('nama_lengkap')
                ->get();
        }

        // Mode semua_aktif
        return Murid::where(fn ($q) => $q->where('status_murid', 'aktif')->orWhere('status_siswa', 'aktif'))
            ->orderBy('nama_lengkap')
            ->get();
    }

    /**
     * Hitung rincian tunggakan bergulir (carry-over) & status potongan bulan depan pada 1 paket semester
     * tanpa menduplikasi nominal tagihan asli di database (Ledger-Safe).
     *
     * @return array<string, mixed>
     */
    public function hitungRincianBergulir(TagihanPaketTahunan $paket, ?CarbonInterface $tanggalAcuan = null): array
    {
        $hariIni = ($tanggalAcuan ? Carbon::parse($tanggalAcuan) : now())->startOfDay();
        $bulanIniYm = ((int) $hariIni->format('Y') * 100) + (int) $hariIni->format('m');

        $posList = $paket->relationLoaded('posTagihan')
            ? $paket->posTagihan->sortBy(fn (TagihanPembayaran $p) => [
                (int) ($p->periode_tahun ?? 9999),
                (int) ($p->periode_bulan ?? 99),
                (int) ($p->nomor_urut ?? 99),
                (int) $p->id,
            ])->values()
            : $paket->posTagihan()
                ->with(['entitasTujuan', 'alokasiPembayaran.riwayatPembayaran', 'riwayatPembayaran.verifikator'])
                ->orderBy('periode_tahun')
                ->orderBy('periode_bulan')
                ->orderBy('nomor_urut')
                ->orderBy('id')
                ->get();

        $akumulasiTunggakan = 0.0;
        $totalSemester = 0.0;
        $totalTerbayar = 0.0;
        $sisaSemester = 0.0;
        $tunggakanBerjalan = 0.0;
        $totalHarusBayarSaatIni = 0.0;
        $bulanLunas = 0;
        $totalBulanAktif = 0;
        $jumlahMenunggak = 0;
        $jumlahMenungguKonfirmasi = 0;
        $daftarBulan = [];

        foreach ($posList as $pos) {
            $aktif = ! in_array($pos->status, ['tidak_aktif', 'dibatalkan'], true);
            $nominalPokok = $aktif ? (float) $pos->nominal_tagihan : 0.0;
            $terbayar = $aktif ? (float) $pos->total_terbayar : 0.0;
            $sisaPos = $aktif ? LayananRingkasanTagihanKeluarga::hitungSisaEfektif($pos) : 0.0;

            $posYm = ($pos->periode_tahun && $pos->periode_bulan)
                ? (((int) $pos->periode_tahun * 100) + (int) $pos->periode_bulan)
                : ($pos->tanggal_jatuh_tempo ? (((int) $pos->tanggal_jatuh_tempo->format('Y') * 100) + (int) $pos->tanggal_jatuh_tempo->format('m')) : $bulanIniYm);

            $jatuhTempo = $pos->tanggal_jatuh_tempo ? $pos->tanggal_jatuh_tempo->copy()->startOfDay() : null;
            $isLewatTempo = $aktif && $sisaPos > 0 && $jatuhTempo && $jatuhTempo->lt($hariIni);
            $isBulanSebelumnya = $posYm < $bulanIniYm;
            $isBulanBerjalan = $posYm === $bulanIniYm;
            $isBulanDepan = $posYm > $bulanIniYm;

            $tunggakanMasukDariSebelumnya = $aktif ? round($akumulasiTunggakan, 2) : 0.0;
            $totalTagihanBulanIni = $aktif ? round($tunggakanMasukDariSebelumnya + $sisaPos, 2) : 0.0;

            $punyaPotonganMuka = $aktif && $terbayar > 0 && $isBulanDepan;

            if (! $aktif) {
                $statusVisual = 'tidak_aktif';
                $labelVisual = 'Tidak Ditagihkan';
            } elseif ($pos->status === 'lunas' || ($sisaPos <= 0 && $nominalPokok > 0)) {
                $statusVisual = 'lunas';
                $labelVisual = 'Lunas';
                $bulanLunas++;
            } elseif ($pos->status === 'menunggu_konfirmasi') {
                $statusVisual = 'menunggu_konfirmasi';
                $labelVisual = 'Menunggu Konfirmasi';
                $jumlahMenungguKonfirmasi++;
            } elseif ($isLewatTempo || ($isBulanSebelumnya && $sisaPos > 0)) {
                $statusVisual = 'menunggak';
                $labelVisual = $terbayar > 0 ? 'Menunggak (Kurang Bayar)' : 'Menunggak';
                $jumlahMenunggak++;
            } elseif ($punyaPotonganMuka) {
                $statusVisual = 'terpotong_muka';
                $labelVisual = 'Terpotong Kelebihan Bayar';
            } elseif ($terbayar > 0) {
                $statusVisual = 'dicicil';
                $labelVisual = 'Dibayar Sebagian';
            } elseif ($isBulanBerjalan) {
                $statusVisual = 'aktif_bulan_ini';
                $labelVisual = $tunggakanMasukDariSebelumnya > 0 ? 'Bulan Ini + Tunggakan' : 'Tagihan Bulan Ini';
            } else {
                $statusVisual = 'belum_jatuh_tempo';
                $labelVisual = 'Belum Jatuh Tempo';
            }

            if ($aktif) {
                $totalBulanAktif++;
                $totalSemester += $nominalPokok;
                $totalTerbayar += $terbayar;
                $sisaSemester += $sisaPos;

                if ($isLewatTempo || ($isBulanSebelumnya && $sisaPos > 0)) {
                    $tunggakanBerjalan += $sisaPos;
                }

                if ($posYm <= $bulanIniYm && $sisaPos > 0) {
                    $totalHarusBayarSaatIni += $sisaPos;
                }
            }

            $bulanAngka = (int) ($pos->periode_bulan ?: ($jatuhTempo ? (int) $jatuhTempo->format('m') : 0));
            $namaBulanSingkat = self::NAMA_BULAN_SINGKAT[$bulanAngka] ?? ("B{$pos->nomor_urut}");
            $namaBulanLengkap = self::NAMA_BULAN[$bulanAngka] ?? $pos->judul_tagihan;

            $daftarBulan[] = [
                'tagihan' => $pos,
                'id' => $pos->id,
                'nomor_urut' => (int) $pos->nomor_urut,
                'persentase_angsuran' => $pos->persentase_angsuran !== null ? (float) $pos->persentase_angsuran : null,
                'periode_bulan' => $bulanAngka,
                'periode_tahun' => (int) ($pos->periode_tahun ?: ($jatuhTempo ? (int) $jatuhTempo->format('Y') : date('Y'))),
                'nama_bulan' => $namaBulanLengkap,
                'singkat' => $namaBulanSingkat,
                'aktif' => $aktif,
                'nominal_pokok' => $nominalPokok,
                'terbayar' => $terbayar,
                'sisa_bulan_ini' => $sisaPos,
                'tunggakan_sebelumnya' => $tunggakanMasukDariSebelumnya,
                'total_harus_dibayar' => $totalTagihanBulanIni,
                'is_bulan_berjalan' => $isBulanBerjalan,
                'is_bulan_sebelumnya' => $isBulanSebelumnya,
                'is_bulan_depan' => $isBulanDepan,
                'is_lewat_tempo' => $isLewatTempo,
                'terpotong_kelebihan_bayar' => $punyaPotonganMuka,
                'status_visual' => $statusVisual,
                'label_visual' => $labelVisual,
            ];

            // Bawa sisa bulan ini ke bulan berikutnya sebagai tunggakan bergulir (carry-over) jika sudah lewat bulan/jatuh tempo
            if ($aktif && $sisaPos > 0 && ($isLewatTempo || $isBulanSebelumnya || $isBulanBerjalan)) {
                $akumulasiTunggakan += $sisaPos;
            }
        }

        $persenLunas = $totalSemester > 0 ? round(($totalTerbayar / $totalSemester) * 100, 1) : 0.0;

        return [
            'paket' => $paket,
            'tipe_paket' => $paket->tipe_paket,
            'is_tagihan_semester' => $paket->isTagihanSemester(),
            'is_tagihan_spp' => $paket->isTagihanSpp(),
            'skema_angsuran' => $paket->skema_angsuran,
            'total_semester' => round($totalSemester, 2),
            'total_terbayar' => round($totalTerbayar, 2),
            'sisa_semester' => round($sisaSemester, 2),
            'tunggakan_berjalan' => round($tunggakanBerjalan, 2),
            'total_harus_bayar_saat_ini' => round($totalHarusBayarSaatIni, 2),
            'bulan_lunas' => $bulanLunas,
            'total_bulan_aktif' => $totalBulanAktif,
            'jumlah_menunggak' => $jumlahMenunggak,
            'jumlah_menunggu_konfirmasi' => $jumlahMenungguKonfirmasi,
            'persen_lunas' => min(100.0, $persenLunas),
            'daftar_bulan' => $daftarBulan,
        ];
    }

    /**
     * Ambil urutan kandidat pos tagihan untuk alokasi FIFO (Waterfall) pada murid & entitas rekening yang sama.
     * Prioritas: bulan tertua yang belum lunas pada paket yang sama, lalu lanjut ke paket semester berikutnya
     * pada rekening entitas yang sama jika masih ada kelebihan dana (Opsi A).
     *
     * @return Collection<int, TagihanPembayaran>
     */
    public function ambilKandidatPosFifo(TagihanPembayaran $tagihanAwal, bool $kunciBaris = false): Collection
    {
        // Tagihan personal di luar paket tetap hanya memotong dirinya sendiri
        if (! $tagihanAwal->paket_tahunan_id) {
            $query = TagihanPembayaran::where('id', $tagihanAwal->id);
            if ($kunciBaris) {
                $query->lockForUpdate();
            }

            return $query->get();
        }

        $muridId = (int) ($tagihanAwal->murid_id ?: $tagihanAwal->peserta_didik_id);
        $entitasId = $tagihanAwal->entitas_tujuan_id;
        $paketAsal = $tagihanAwal->relationLoaded('paketTahunan')
            ? $tagihanAwal->paketTahunan
            : TagihanPaketTahunan::find($tagihanAwal->paket_tahunan_id);

        // ISOLASI ANTI-TABRAKAN:
        // 1. Tagihan Semester (maks. 3 bulan 50/25/25) hanya memotong 3 angsuran pada paket semester ini sendiri.
        // 2. Tagihan SPP (6 bulan) hanya memotong paket bertipe 'spp' pada murid & entitas yang sama.
        $query = TagihanPembayaran::query()
            ->where(function ($q) use ($muridId) {
                $q->where('murid_id', $muridId)->orWhere('peserta_didik_id', $muridId);
            })
            ->whereNotNull('paket_tahunan_id')
            ->whereNotIn('status', ['lunas', 'tidak_aktif', 'dibatalkan'])
            ->when($entitasId !== null, fn ($q) => $q->where('entitas_tujuan_id', $entitasId))
            ->when($entitasId === null, fn ($q) => $q->whereNull('entitas_tujuan_id'));

        if ($paketAsal && $paketAsal->isTagihanSemester()) {
            $query->where('paket_tahunan_id', $paketAsal->id);
        } elseif ($paketAsal && $paketAsal->isTagihanSpp()) {
            $query->whereHas('paketTahunan', fn ($p) => $p->where('tipe_paket', 'spp')->where('status_paket', '!=', 'batal'));
        }

        $isSqlite = DB::connection()->getDriverName() === 'sqlite';
        $exprTahun = $isSqlite
            ? "COALESCE(periode_tahun, CAST(strftime('%Y', tanggal_jatuh_tempo) AS INTEGER), 9999) ASC"
            : 'COALESCE(periode_tahun, YEAR(tanggal_jatuh_tempo), 9999) ASC';
        $exprBulan = $isSqlite
            ? "COALESCE(periode_bulan, CAST(strftime('%m', tanggal_jatuh_tempo) AS INTEGER), 99) ASC"
            : 'COALESCE(periode_bulan, MONTH(tanggal_jatuh_tempo), 99) ASC';

        $query->orderByRaw('CASE WHEN paket_tahunan_id = ? THEN 0 ELSE 1 END', [$tagihanAwal->paket_tahunan_id])
            ->orderByRaw($exprTahun)
            ->orderByRaw($exprBulan)
            ->orderBy('nomor_urut')
            ->orderBy('id');

        if ($kunciBaris) {
            $query->lockForUpdate();
        }

        return $query->get()->filter(
            fn (TagihanPembayaran $t): bool => LayananRingkasanTagihanKeluarga::hitungSisaEfektif($t) > 0.0
        )->values();
    }

    /**
     * Hitung batas maksimal nominal pembayaran yang dapat diajukan oleh orang tua (lintas bulan / lintas semester
     * pada rekening entitas yang sama, dikurangi pengajuan menunggu konfirmasi yang sedang terbuka).
     *
     * @return array{total_sisa_fifo: float, total_menunggu_konfirmasi: float, batas_maksimal: float}
     */
    public function hitungBatasMaksimalBayar(TagihanPembayaran $tagihanAwal, ?int $kecualikanRiwayatId = null): array
    {
        $kandidat = $this->ambilKandidatPosFifo($tagihanAwal);
        $totalSisa = (float) $kandidat->sum(
            fn (TagihanPembayaran $t): float => LayananRingkasanTagihanKeluarga::hitungSisaEfektif($t)
        );

        $posIds = $kandidat->pluck('id')->all();
        $totalMenunggu = 0.0;

        if (! empty($posIds)) {
            $totalMenunggu = (float) TagihanRiwayatPembayaran::whereIn('tagihan_pembayaran_id', $posIds)
                ->where('status', 'menunggu_konfirmasi')
                ->when($kecualikanRiwayatId !== null, fn ($q) => $q->where('id', '!=', $kecualikanRiwayatId))
                ->sum('nominal_bayar');
        }

        $batasMaksimal = max(0.0, round($totalSisa - $totalMenunggu, 2));

        return [
            'total_sisa_fifo' => round($totalSisa, 2),
            'total_menunggu_konfirmasi' => round($totalMenunggu, 2),
            'batas_maksimal' => $batasMaksimal,
        ];
    }

    /**
     * Simulasikan distribusi alokasi FIFO (waterfall) untuk nominal transfer tertentu.
     * Fungsi murni (tidak menulis ke database), digunakan untuk preview UI maupun eksekusi verifikasi.
     *
     * @param  Collection<int, TagihanPembayaran>|null  $kandidatPreloaded
     * @return array{
     *     alokasi: array<int, array{
     *         tagihan: TagihanPembayaran,
     *         tagihan_id: int,
     *         paket_tahunan_id: int|null,
     *         judul_tagihan: string,
     *         periode_label: string,
     *         sisa_sebelum: float,
     *         nominal_alokasi: float,
     *         sisa_sesudah: float,
     *         akan_lunas: bool,
     *         jenis_alokasi: string,
     *         urutan_alokasi: int
     *     }>,
     *     total_teralokasi: float,
     *     sisa_tidak_teralokasi: float,
     *     jumlah_bulan_terdampak: int
     * }
     */
    public function simulasiAlokasiFifo(
        TagihanPembayaran $tagihanAwal,
        float $nominalBayar,
        ?CarbonInterface $tanggalAcuan = null,
        ?Collection $kandidatPreloaded = null
    ): array {
        $hariIni = ($tanggalAcuan ? Carbon::parse($tanggalAcuan) : now())->startOfDay();
        $bulanIniYm = ((int) $hariIni->format('Y') * 100) + (int) $hariIni->format('m');

        $kandidat = $kandidatPreloaded ?? $this->ambilKandidatPosFifo($tagihanAwal);
        $sisaDana = round(max(0.0, $nominalBayar), 2);
        $alokasi = [];
        $urutan = 1;
        $totalTeralokasi = 0.0;

        foreach ($kandidat as $pos) {
            if ($sisaDana <= 0.001) {
                break;
            }

            $sisaPos = LayananRingkasanTagihanKeluarga::hitungSisaEfektif($pos);
            if ($sisaPos <= 0.0) {
                continue;
            }

            $potong = min($sisaDana, $sisaPos);
            $potong = round($potong, 2);
            $sisaSesudah = max(0.0, round($sisaPos - $potong, 2));

            $posYm = ($pos->periode_tahun && $pos->periode_bulan)
                ? (((int) $pos->periode_tahun * 100) + (int) $pos->periode_bulan)
                : ($pos->tanggal_jatuh_tempo ? (((int) $pos->tanggal_jatuh_tempo->format('Y') * 100) + (int) $pos->tanggal_jatuh_tempo->format('m')) : $bulanIniYm);

            $jatuhTempo = $pos->tanggal_jatuh_tempo ? $pos->tanggal_jatuh_tempo->copy()->startOfDay() : null;
            if (($jatuhTempo && $jatuhTempo->lt($hariIni)) || $posYm < $bulanIniYm) {
                $jenis = 'tunggakan_lalu';
            } elseif ($posYm > $bulanIniYm) {
                $jenis = 'potong_bulan_depan';
            } else {
                $jenis = 'bulan_berjalan';
            }

            $bulanAngka = (int) ($pos->periode_bulan ?: ($jatuhTempo ? (int) $jatuhTempo->format('m') : 0));
            $tahunAngka = (int) ($pos->periode_tahun ?: ($jatuhTempo ? (int) $jatuhTempo->format('Y') : date('Y')));
            $periodeLabel = isset(self::NAMA_BULAN[$bulanAngka])
                ? self::NAMA_BULAN[$bulanAngka].' '.$tahunAngka
                : $pos->judul_tagihan;

            $alokasi[] = [
                'tagihan' => $pos,
                'tagihan_id' => (int) $pos->id,
                'paket_tahunan_id' => $pos->paket_tahunan_id ? (int) $pos->paket_tahunan_id : null,
                'judul_tagihan' => (string) $pos->judul_tagihan,
                'periode_label' => $periodeLabel,
                'sisa_sebelum' => $sisaPos,
                'nominal_alokasi' => $potong,
                'sisa_sesudah' => $sisaSesudah,
                'akan_lunas' => $sisaSesudah <= 0.0,
                'jenis_alokasi' => $jenis,
                'urutan_alokasi' => $urutan,
            ];

            $totalTeralokasi = round($totalTeralokasi + $potong, 2);
            $sisaDana = max(0.0, round($sisaDana - $potong, 2));
            $urutan++;
        }

        return [
            'alokasi' => $alokasi,
            'total_teralokasi' => $totalTeralokasi,
            'sisa_tidak_teralokasi' => $sisaDana,
            'jumlah_bulan_terdampak' => count($alokasi),
        ];
    }

    /**
     * Hitung metadata proyeksi bulan/semester berikutnya apabila Admin mengonfirmasi nominal
     * yang melebihi seluruh sisa tagihan terbuka murid saat ini.
     *
     * @return array{
     *     mode: string,
     *     tarif_per_bulan: float,
     *     bulan_berikutnya: int,
     *     tahun_berikutnya: int,
     *     semester_berikutnya: string|null,
     *     hari_jatuh_tempo: int,
     *     maks_bulan_otomatis: int,
     *     maks_nominal_perpanjangan: float,
     *     is_kelas_akhir: bool,
     *     tingkat_kelas: string
     * }
     */
    public function hitungInfoProyeksiBerikutnya(TagihanPembayaran $tagihanAwal): array
    {
        $muridId = (int) ($tagihanAwal->murid_id ?: $tagihanAwal->peserta_didik_id);
        $murid = $tagihanAwal->murid ?? ($muridId > 0 ? Murid::find($muridId) : null);
        $isKelasAkhir = self::deteksiTingkatAkhir($murid);
        $tingkatKelas = (string) ($murid?->tingkat_kelas ?? '');
        $entitasId = $tagihanAwal->entitas_tujuan_id;

        if ($tagihanAwal->paket_tahunan_id) {
            $paketAsal = $tagihanAwal->relationLoaded('paketTahunan')
                ? $tagihanAwal->paketTahunan
                : TagihanPaketTahunan::find($tagihanAwal->paket_tahunan_id);

            // Tagihan Semester (maksimal 3 bulan: 50/25/25) tidak diperpanjang otomatis ke bulan ke-4;
            // kelebihan di atas 100% langsung diarahkan ke mode pengembalian dana (Refund).
            if ($paketAsal && $paketAsal->isTagihanSemester()) {
                return [
                    'mode' => 'refund_only',
                    'tarif_per_bulan' => 0.0,
                    'bulan_berikutnya' => 0,
                    'tahun_berikutnya' => (int) date('Y'),
                    'semester_berikutnya' => null,
                    'hari_jatuh_tempo' => 10,
                    'maks_bulan_otomatis' => 0,
                    'maks_nominal_perpanjangan' => 0.0,
                    'is_kelas_akhir' => $isKelasAkhir,
                    'tingkat_kelas' => $tingkatKelas,
                ];
            }

            $paketTerakhir = TagihanPaketTahunan::with(['posTagihan' => fn ($q) => $q->orderByDesc('periode_tahun')->orderByDesc('periode_bulan')->orderByDesc('nomor_urut')])
                ->where(function ($q) use ($muridId) {
                    $q->where('murid_id', $muridId)->orWhere('peserta_didik_id', $muridId);
                })
                ->where('tipe_paket', 'spp')
                ->where('status_paket', '!=', 'batal')
                ->when($entitasId !== null, fn ($q) => $q->where('entitas_tujuan_id', $entitasId))
                ->orderByDesc('tanggal_akhir_semester')
                ->orderByDesc('id')
                ->first();

            if ($paketTerakhir) {
                $posAkhir = $paketTerakhir->posTagihan->first();
                $tarif = (float) ($paketTerakhir->nominal_per_bulan ?: ($posAkhir?->nominal_tagihan ?: $tagihanAwal->nominal_tagihan));
                if ($tarif <= 0.0) {
                    $tarif = max(1.0, (float) $tagihanAwal->nominal_tagihan);
                }
                $tarifBulat = round($tarif, 2);
                $maksBulan = self::MAKS_SEMESTER_OTOMATIS * 6;

                $hariJt = $posAkhir?->tanggal_jatuh_tempo
                    ? (int) $posAkhir->tanggal_jatuh_tempo->format('d')
                    : ($tagihanAwal->tanggal_jatuh_tempo ? (int) $tagihanAwal->tanggal_jatuh_tempo->format('d') : 10);

                $semTerakhir = strtolower((string) ($paketTerakhir->semester ?: 'ganjil'));
                $tahunAkhir = $paketTerakhir->tanggal_akhir_semester
                    ? (int) $paketTerakhir->tanggal_akhir_semester->format('Y')
                    : (int) ($posAkhir?->periode_tahun ?: date('Y'));

                if ($semTerakhir === 'ganjil') {
                    // Setelah Ganjil Jul-Des Y -> Genap Jan-Jun Y+1
                    return [
                        'mode' => 'semester',
                        'tarif_per_bulan' => $tarifBulat,
                        'bulan_berikutnya' => 1,
                        'tahun_berikutnya' => $tahunAkhir + 1,
                        'semester_berikutnya' => 'genap',
                        'hari_jatuh_tempo' => max(1, min(28, $hariJt)),
                        'maks_bulan_otomatis' => $maksBulan,
                        'maks_nominal_perpanjangan' => round($tarifBulat * $maksBulan, 2),
                        'is_kelas_akhir' => $isKelasAkhir,
                        'tingkat_kelas' => $tingkatKelas,
                    ];
                }

                // Setelah Genap Jan-Jun Y -> Ganjil Jul-Des Y
                return [
                    'mode' => 'semester',
                    'tarif_per_bulan' => $tarifBulat,
                    'bulan_berikutnya' => 7,
                    'tahun_berikutnya' => $tahunAkhir,
                    'semester_berikutnya' => 'ganjil',
                    'hari_jatuh_tempo' => max(1, min(28, $hariJt)),
                    'maks_bulan_otomatis' => $maksBulan,
                    'maks_nominal_perpanjangan' => round($tarifBulat * $maksBulan, 2),
                    'is_kelas_akhir' => $isKelasAkhir,
                    'tingkat_kelas' => $tingkatKelas,
                ];
            }
        }

        // Mode bulanan / personal di luar paket semester
        $basisTgl = $tagihanAwal->tanggal_jatuh_tempo
            ? $tagihanAwal->tanggal_jatuh_tempo->copy()->addMonthNoOverflow()
            : now()->addMonthNoOverflow();
        $bulanNext = $tagihanAwal->periode_bulan
            ? (((int) $tagihanAwal->periode_bulan % 12) + 1)
            : (int) $basisTgl->format('m');
        $tahunNext = $tagihanAwal->periode_tahun
            ? ((int) $tagihanAwal->periode_tahun + ((int) $tagihanAwal->periode_bulan >= 12 ? 1 : 0))
            : (int) $basisTgl->format('Y');
        $tarifBulat = round(max(1.0, (float) $tagihanAwal->nominal_tagihan), 2);
        $maksBulan = self::MAKS_BULAN_MANDIRI_OTOMATIS;

        return [
            'mode' => 'bulanan',
            'tarif_per_bulan' => $tarifBulat,
            'bulan_berikutnya' => $bulanNext,
            'tahun_berikutnya' => $tahunNext,
            'semester_berikutnya' => null,
            'hari_jatuh_tempo' => $tagihanAwal->tanggal_jatuh_tempo ? max(1, min(28, (int) $tagihanAwal->tanggal_jatuh_tempo->format('d'))) : 10,
            'maks_bulan_otomatis' => $maksBulan,
            'maks_nominal_perpanjangan' => round($tarifBulat * $maksBulan, 2),
            'is_kelas_akhir' => $isKelasAkhir,
            'tingkat_kelas' => $tingkatKelas,
        ];
    }

    /**
     * Terbitkan otomatis bulan/semester berikutnya apabila nominal yang dikonfirmasi Admin
     * melebihi seluruh sisa tagihan terbuka murid saat ini, agar kelebihan langsung memotong
     * tagihan periode berikutnya secara FIFO tanpa dana menggantung.
     *
     * Mitigasi Lapis 1: Dibatasi maksimal +1 semester (+6 bulan) ke depan. Jika kelebihan dana
     * tetap melampaui kapasitas maksimal tersebut, transaksi ditolak agar tidak terjadi penerbitan
     * periode bertahun-tahun akibat salah ketik maupun selisih saldo BKU.
     *
     * @return Collection<int, TagihanPembayaran>
     *
     * @throws Exception
     */
    public function terbitkanBulanBerikutnyaUntukKelebihan(
        TagihanPembayaran $tagihanAwal,
        float $sisaKelebihan,
        Pengguna $admin,
        ?int $riwayatPemicuId = null
    ): Collection {
        $sisaDana = round(max(0.0, $sisaKelebihan), 2);
        if ($sisaDana <= 0.001) {
            return collect();
        }

        $murid = $tagihanAwal->murid ?? Murid::find($tagihanAwal->murid_id ?: $tagihanAwal->peserta_didik_id);
        if (! $murid) {
            return collect();
        }

        $proyeksi = $this->hitungInfoProyeksiBerikutnya($tagihanAwal);
        if ($proyeksi['mode'] === 'refund_only') {
            throw new Exception(
                'Tagihan Semester dibatasi maksimal 3 angsuran (50% - 25% - 25%). Kelebihan nominal di atas total tagihan semester harus diproses menggunakan mode Kembalikan Kelebihan Dana (Refund).'
            );
        }

        $tarif = max(1000.0, (float) $proyeksi['tarif_per_bulan']);
        $entitasId = $tagihanAwal->entitas_tujuan_id;
        $hariJt = (int) $proyeksi['hari_jatuh_tempo'];
        $posTambahan = collect();

        if ($proyeksi['mode'] === 'semester') {
            $semesterSaatIni = (string) ($proyeksi['semester_berikutnya'] ?? 'genap');
            $tahunPeriode = (int) $proyeksi['tahun_berikutnya'];
            $paketAsal = $tagihanAwal->paketTahunan;
            $program = $paketAsal?->program_layanan ?: ($murid->program_pendidikan ?: 'Pendidikan Kesetaraan');
            $batasLoop = 0;

            while ($sisaDana > 0.001 && $batasLoop < self::MAKS_SEMESTER_OTOMATIS) {
                $batasLoop++;
                $tahunAjaranAwal = $semesterSaatIni === 'genap' ? ($tahunPeriode - 1) : $tahunPeriode;
                $periode = $this->susunPeriodeBulanSemester($semesterSaatIni, $tahunAjaranAwal, $hariJt, 6);

                $tahunAjaranCocok = TahunAjaran::where('nama', 'like', "{$tahunAjaranAwal}/%")->first();

                $paketEksisting = TagihanPaketTahunan::where('murid_id', $murid->id)
                    ->where('tipe_paket', 'spp')
                    ->where('semester', $semesterSaatIni)
                    ->where('status_paket', '!=', 'batal')
                    ->whereDate('tanggal_mulai_semester', $periode['tanggal_mulai_semester'])
                    ->first();

                if ($paketEksisting) {
                    $posEksisting = $paketEksisting->posTagihan()
                        ->whereNotIn('status', ['lunas', 'tidak_aktif', 'dibatalkan'])
                        ->orderBy('periode_tahun')
                        ->orderBy('periode_bulan')
                        ->orderBy('nomor_urut')
                        ->get();
                    foreach ($posEksisting as $p) {
                        $posTambahan->push($p);
                        $sisaDana = max(0.0, round($sisaDana - LayananRingkasanTagihanKeluarga::hitungSisaEfektif($p), 2));
                    }
                } else {
                    $nomorSurat = TagihanPaketTahunan::generateNomorSurat($tahunAjaranAwal, 'spp', $semesterSaatIni);
                    $totalPaket = round($tarif * count($periode['bulan_list']), 2);

                    $paketBaru = TagihanPaketTahunan::create([
                        'nomor_surat' => $nomorSurat,
                        'tipe_paket' => 'spp',
                        'skema_angsuran' => 'rata_6_bulan',
                        'semester' => $semesterSaatIni,
                        'jumlah_bulan' => count($periode['bulan_list']),
                        'nominal_per_bulan' => $tarif,
                        'tahun_ajaran_id' => $tahunAjaranCocok?->id,
                        'murid_id' => $murid->id,
                        'peserta_didik_id' => $murid->id,
                        'wali_id' => $murid->wali_id ?: $paketAsal?->wali_id,
                        'entitas_tujuan_id' => $entitasId,
                        'tanggal_surat' => now()->toDateString(),
                        'tanggal_mulai_semester' => $periode['tanggal_mulai_semester'],
                        'tanggal_akhir_semester' => $periode['tanggal_akhir_semester'],
                        'program_layanan' => $program,
                        'total_kewajiban' => $totalPaket,
                        'total_terbayar' => 0,
                        'sisa_kewajiban' => $totalPaket,
                        'status_paket' => 'aktif',
                        'catatan' => 'Diterbitkan otomatis dari kelebihan pembayaran SPP terverifikasi Admin.',
                        'created_by' => $admin->id,
                        'riwayat_pemicu_id' => $riwayatPemicuId,
                    ]);

                    $labelSem = $semesterSaatIni === 'genap' ? 'Semester Genap' : 'Semester Ganjil';

                    foreach ($periode['bulan_list'] as $infoBulan) {
                        $posBaru = TagihanPembayaran::create([
                            'nomor_tagihan' => TagihanPembayaran::generateNomorTagihan(),
                            'paket_tahunan_id' => $paketBaru->id,
                            'murid_id' => $murid->id,
                            'peserta_didik_id' => $murid->id,
                            'entitas_tujuan_id' => $entitasId,
                            'nomor_urut' => $infoBulan['urutan'],
                            'judul_tagihan' => "Tagihan SPP {$infoBulan['nama_bulan']} {$infoBulan['tahun']}",
                            'uraian' => "{$labelSem} - Bulan ke-{$infoBulan['urutan']} dari 6 (Otomatis Kelebihan Bayar)",
                            'periode_bulan' => $infoBulan['bulan'],
                            'periode_tahun' => $infoBulan['tahun'],
                            'nominal_tagihan' => $tarif,
                            'total_terbayar' => 0,
                            'sisa_tagihan' => $tarif,
                            'tanggal_tagihan' => now()->toDateString(),
                            'tanggal_jatuh_tempo' => $infoBulan['tanggal_jatuh_tempo'],
                            'status' => 'belum_dibayar',
                            'catatan_admin' => 'Diterbitkan otomatis dari kelebihan pembayaran.',
                            'created_by' => $admin->id,
                            'riwayat_pemicu_id' => $riwayatPemicuId,
                        ]);

                        $posTambahan->push($posBaru);
                    }

                    $sisaDana = max(0.0, round($sisaDana - $totalPaket, 2));
                }

                // Majukan ke semester berikutnya
                if ($semesterSaatIni === 'ganjil') {
                    $semesterSaatIni = 'genap';
                    $tahunPeriode++;
                } else {
                    $semesterSaatIni = 'ganjil';
                }
            }

            if ($sisaDana > 0.001) {
                $maksPerpanjangan = number_format((float) $proyeksi['maks_nominal_perpanjangan'], 0, ',', '.');
                $kelebihanFmt = number_format($sisaKelebihan, 0, ',', '.');

                throw new Exception(
                    "Kelebihan nominal (Rp {$kelebihanFmt}) melampaui batas aman perpanjangan otomatis maksimal ".self::MAKS_SEMESTER_OTOMATIS." semester (+6 bulan = Rp {$maksPerpanjangan}). Periksa kembali apakah terjadi kesalahan ketik nominal, atau pilih mode 'Kembalikan Kelebihan Dana (Refund)' agar tidak terjadi selisih saldo BKU."
                );
            }

            return $posTambahan;
        }

        // Mode bulanan di luar paket semester (maksimal +6 bulan)
        $bulanCurr = (int) $proyeksi['bulan_berikutnya'];
        $tahunCurr = (int) $proyeksi['tahun_berikutnya'];
        $batasLoop = 0;

        while ($sisaDana > 0.001 && $batasLoop < self::MAKS_BULAN_MANDIRI_OTOMATIS) {
            $batasLoop++;
            $namaBulan = self::NAMA_BULAN[$bulanCurr] ?? "Bulan {$bulanCurr}";
            $posBaru = TagihanPembayaran::create([
                'nomor_tagihan' => TagihanPembayaran::generateNomorTagihan(),
                'paket_tahunan_id' => null,
                'murid_id' => $murid->id,
                'peserta_didik_id' => $murid->id,
                'entitas_tujuan_id' => $entitasId,
                'kategori_label_id' => $tagihanAwal->kategori_label_id,
                'judul_tagihan' => "Tagihan Bulanan {$namaBulan} {$tahunCurr}",
                'uraian' => 'Diterbitkan otomatis dari kelebihan pembayaran terverifikasi Admin.',
                'periode_bulan' => $bulanCurr,
                'periode_tahun' => $tahunCurr,
                'nominal_tagihan' => $tarif,
                'total_terbayar' => 0,
                'sisa_tagihan' => $tarif,
                'tanggal_tagihan' => now()->toDateString(),
                'tanggal_jatuh_tempo' => Carbon::create($tahunCurr, $bulanCurr, $hariJt)->toDateString(),
                'status' => 'belum_dibayar',
                'catatan_admin' => 'Diterbitkan otomatis dari kelebihan pembayaran.',
                'created_by' => $admin->id,
                'riwayat_pemicu_id' => $riwayatPemicuId,
            ]);

            $posTambahan->push($posBaru);
            $sisaDana = max(0.0, round($sisaDana - $tarif, 2));

            $bulanCurr++;
            if ($bulanCurr > 12) {
                $bulanCurr = 1;
                $tahunCurr++;
            }
        }

        if ($sisaDana > 0.001) {
            $maksPerpanjangan = number_format((float) $proyeksi['maks_nominal_perpanjangan'], 0, ',', '.');
            $kelebihanFmt = number_format($sisaKelebihan, 0, ',', '.');

            throw new Exception(
                "Kelebihan nominal (Rp {$kelebihanFmt}) melampaui batas aman perpanjangan otomatis maksimal ".self::MAKS_BULAN_MANDIRI_OTOMATIS." bulan (Rp {$maksPerpanjangan}). Periksa kembali apakah terjadi kesalahan ketik nominal, atau pilih mode 'Kembalikan Kelebihan Dana (Refund)'."
            );
        }

        return $posTambahan;
    }
}
