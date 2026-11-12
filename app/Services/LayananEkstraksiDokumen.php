<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\DokumenMurid;
use App\Models\PengaturanSitus;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * Layanan Ekstraksi Dokumen Cerdas Berbasis Vision AI (Google Gemini Multimodal API).
 * Membaca pindaian atau foto dokumen resmi (Kartu Keluarga, Akta Kelahiran, Ijazah, KTP)
 * dan mengekstrak data identitas ke format terstruktur untuk auto-fill Buku Induk.
 */
class LayananEkstraksiDokumen
{
    public const MODEL_DEFAULT = 'gemini-3.8-flash';

    /**
     * Daftar model lama yang dibatasi / dihentikan oleh Google AI dan harus dialihkan otomatis ke model aktif terbaru.
     *
     * @var array<int, string>
     */
    private const MODEL_USANG = [
        'gemini-2.5-flash',
        'gemini-2.5-flash-lite',
        'gemini-2.0-flash',
        'gemini-1.5-flash',
    ];

    /**
     * Normalisasi nama model Gemini agar terhindar dari model usang/terbatas.
     */
    public static function normalisasiModel(?string $model): string
    {
        $modelBersih = trim((string) $model);

        if (str_starts_with($modelBersih, 'models/')) {
            $modelBersih = substr($modelBersih, 7);
        }

        if ($modelBersih === '' || in_array($modelBersih, self::MODEL_USANG, true)) {
            return self::MODEL_DEFAULT;
        }

        return $modelBersih;
    }

    /**
     * Ambil Kunci API Gemini dari Database (PengaturanSitus) atau file .env.
     */
    public static function ambilApiKey(): ?string
    {
        $kunciDb = PengaturanSitus::ambil('gemini_api_key');
        if (! empty($kunciDb) && is_string($kunciDb)) {
            return trim($kunciDb);
        }

        $kunciEnv = config('services.gemini.api_key');
        if (! empty($kunciEnv) && is_string($kunciEnv)) {
            return trim($kunciEnv);
        }

        return null;
    }

    /**
     * Ambil nama model AI yang aktif (default: gemini-3.8-flash).
     */
    public static function ambilModel(): string
    {
        $modelDb = PengaturanSitus::ambil('gemini_model');
        if (! empty($modelDb) && is_string($modelDb)) {
            return self::normalisasiModel($modelDb);
        }

        $modelConfig = (string) config('services.gemini.model', self::MODEL_DEFAULT);

        return self::normalisasiModel($modelConfig);
    }

    /**
     * Uji koneksi ke Google Gemini API untuk memvalidasi Kunci API.
     *
     * @return array{sukses: bool, pesan: string, model: string}
     */
    public function ujiKoneksi(?string $apiKey = null, ?string $model = null): array
    {
        $kunci = $apiKey ? trim($apiKey) : self::ambilApiKey();
        $modelAktif = $model ? self::normalisasiModel($model) : self::ambilModel();

        if (empty($kunci)) {
            return [
                'sukses' => false,
                'pesan' => 'Kunci API Gemini belum diisi. Silakan masukkan Kunci API terlebih dahulu.',
                'model' => $modelAktif,
            ];
        }

        try {
            $response = $this->kirimUjiKoneksi($kunci, $modelAktif);

            if (! $response->successful() && $modelAktif !== self::MODEL_DEFAULT && $this->adalahErrorModelTidakTersedia($response)) {
                $modelAktif = self::MODEL_DEFAULT;
                $response = $this->kirimUjiKoneksi($kunci, $modelAktif);
            }

            if ($response->successful()) {
                return [
                    'sukses' => true,
                    'pesan' => "Koneksi ke Google Gemini API berhasil menggunakan model {$modelAktif}.",
                    'model' => $modelAktif,
                ];
            }

            $errorData = $response->json();
            $pesanError = $errorData['error']['message'] ?? ('HTTP Status ' . $response->status());

            return [
                'sukses' => false,
                'pesan' => 'Koneksi gagal: ' . $pesanError,
                'model' => $modelAktif,
            ];
        } catch (\Throwable $e) {
            Log::warning('Gagal menguji koneksi Gemini API: ' . $e->getMessage());

            return [
                'sukses' => false,
                'pesan' => 'Terjadi kesalahan jaringan atau timeout: ' . $e->getMessage(),
                'model' => $modelAktif,
            ];
        }
    }

    /**
     * Ekstrak data kependudukan dari berkas unggahan gambar/dokumen.
     *
     * @param  array{nama_lengkap?: string|null, nik?: string|null, tanggal_lahir?: string|null}  $konteksTarget
     * @return array{sukses: bool, data?: array<string, mixed>, pesan: string}
     */
    public function ekstrakDokumen(UploadedFile $berkas, array $konteksTarget = []): array
    {
        if (! $berkas->isValid()) {
            return [
                'sukses' => false,
                'pesan' => 'Berkas dokumen tidak valid atau gagal diunggah ke server.',
            ];
        }

        $realPath = $berkas->getRealPath();
        $isiBerkas = ($realPath !== false && is_file($realPath)) ? @file_get_contents($realPath) : false;

        if ($isiBerkas === false || $isiBerkas === '') {
            return [
                'sukses' => false,
                'pesan' => 'Berkas dokumen tidak dapat dibaca oleh server.',
            ];
        }

        $mimeType = $berkas->getMimeType() ?: 'image/jpeg';

        return $this->ekstrakDariKontenBase64($mimeType, base64_encode($isiBerkas), $konteksTarget);
    }

    /**
     * Ekstrak data kependudukan dari dokumen murid/PMB yang sudah tersimpan di storage.
     *
     * @param  array{nama_lengkap?: string|null, nik?: string|null, tanggal_lahir?: string|null}  $konteksTarget
     * @return array{sukses: bool, data?: array<string, mixed>, pesan: string}
     */
    public function ekstrakDariDokumenMurid(DokumenMurid $dokumen, array $konteksTarget = []): array
    {
        $path = (string) ($dokumen->path_berkas ?? '');
        if ($path === '') {
            return [
                'sukses' => false,
                'pesan' => 'Path berkas dokumen tidak ditemukan.',
            ];
        }

        $disk = null;
        if (Storage::disk('local')->exists($path)) {
            $disk = 'local';
        } elseif (Storage::disk('public')->exists($path)) {
            $disk = 'public';
        }

        if ($disk === null) {
            return [
                'sukses' => false,
                'pesan' => 'Berkas fisik dokumen tidak ditemukan di penyimpanan server.',
            ];
        }

        $isiBerkas = Storage::disk($disk)->get($path);
        if (! is_string($isiBerkas) || $isiBerkas === '') {
            return [
                'sukses' => false,
                'pesan' => 'Berkas dokumen kosong atau tidak dapat dibaca.',
            ];
        }

        $ekstensi = strtolower(pathinfo($path, PATHINFO_EXTENSION) ?: (string) $dokumen->format_berkas);
        $mimeType = Storage::disk($disk)->mimeType($path) ?: match ($ekstensi) {
            'png' => 'image/png',
            'webp' => 'image/webp',
            'pdf' => 'application/pdf',
            default => 'image/jpeg',
        };

        $mimeDidukung = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'application/pdf'];
        if (! in_array(strtolower($mimeType), $mimeDidukung, true)) {
            return [
                'sukses' => false,
                'pesan' => 'Format dokumen (' . $mimeType . ') tidak didukung untuk pemindaian Vision AI. Gunakan JPG, PNG, WebP, atau PDF.',
            ];
        }

        return $this->ekstrakDariKontenBase64($mimeType, base64_encode($isiBerkas), $konteksTarget);
    }

    /**
     * Ekstrak data kependudukan dari konten base64 gambar atau PDF melalui Gemini Vision AI.
     *
     * @param  array{nama_lengkap?: string|null, nik?: string|null, tanggal_lahir?: string|null}  $konteksTarget
     * @return array{sukses: bool, data?: array<string, mixed>, pesan: string}
     */
    public function ekstrakDariKontenBase64(string $mimeType, string $kontenBase64, array $konteksTarget = []): array
    {
        $apiKey = self::ambilApiKey();
        $model = self::ambilModel();

        if (empty($apiKey)) {
            return [
                'sukses' => false,
                'pesan' => 'Kunci API Gemini belum dikonfigurasi. Hubungi Administrator untuk mengatur API Key di menu Pengaturan Situs.',
            ];
        }

        $targetNama = trim((string) ($konteksTarget['nama_lengkap'] ?? ''));
        $targetNik = preg_replace('/\D/', '', (string) ($konteksTarget['nik'] ?? '')) ?: '';
        $targetTanggalLahir = trim((string) ($konteksTarget['tanggal_lahir'] ?? ''));

        $petunjukTarget = '';
        if ($targetNama !== '' || $targetNik !== '' || $targetTanggalLahir !== '') {
            $bagianTarget = array_filter([
                $targetNama !== '' ? "Nama: {$targetNama}" : null,
                $targetNik !== '' ? "NIK: {$targetNik}" : null,
                $targetTanggalLahir !== '' ? "Tanggal Lahir: {$targetTanggalLahir}" : null,
            ]);
            $petunjukTarget = "\nKonteks target peserta didik yang sedang diinput/diedit: " . implode(', ', $bagianTarget) . ".\n"
                . "Gunakan konteks ini hanya sebagai petunjuk untuk mencocokkan anggota yang tepat, namun untuk Kartu Keluarga (KK) Anda TETAP WAJIB mengekstrak SELURUH baris anggota keluarga ke dalam array daftar_anggota_keluarga.\n";
        }

        $prompt = <<<PROMPT
Anda adalah asisten cerdas spesialis arsip pendidikan dan kependudukan Indonesia di PKBM Pintar Berbakat.
Tugas Anda adalah membaca gambar dokumen resmi kependudukan Indonesia berikut (seperti Kartu Keluarga / KK, Akta Kelahiran, Ijazah, Rapor, atau KTP).

Tolong ekstrak seluruh informasi yang tertulis pada dokumen ini secara akurat dan objektif ke dalam format JSON tunggal.
{$petunjukTarget}
ATURAN KHUSUS UNTUK KARTU KELUARGA (KK):
- Di pendidikan kesetaraan PKBM (Paket A, B, C), peserta didik dapat berasal dari anggota keluarga mana saja: bisa anak pertama, anak kedua/ketiga, MAUPUN orang tua/dewasa (KEPALA KELUARGA, ISTRI, SUAMI, FAMILI LAIN).
- JANGAN mengasumsikan peserta didik selalu berstatus ANAK atau anak pertama.
- WAJIB mengekstrak SELURUH baris anggota keluarga pada tabel KK dari nomor urut 1 sampai terakhir ke dalam array "daftar_anggota_keluarga".
- Pada setiap anggota di "daftar_anggota_keluarga", baca pula kolom "Nama Orang Tua" (Ayah dan Ibu) pada baris masing-masing anggota tersebut secara akurat.

Format output JSON WAJIB mengikuti struktur berikut (gunakan nilai null jika suatu kolom tidak ditemukan pada dokumen):
{
  "jenis_dokumen": "KARTU_KELUARGA | AKTA_KELAHIRAN | IJAZAH | KTP | LAINNYA",
  "nomor_kartu_keluarga": "16 digit nomor KK jika ada",
  "daftar_anggota_keluarga": [
    {
      "no_urut": 1,
      "nama_lengkap": "Nama lengkap anggota keluarga sesuai baris tabel KK",
      "nik": "16 digit NIK anggota",
      "jenis_kelamin": "L atau P",
      "tempat_lahir": "Kota/Kabupaten lahir anggota",
      "tanggal_lahir": "Format standar YYYY-MM-DD",
      "agama": "Islam / Kristen / Katolik / Hindu / Buddha / Konghucu",
      "pendidikan": "Pendidikan terakhir sesuai kolom di KK",
      "pekerjaan": "Jenis pekerjaan sesuai kolom di KK",
      "status_hubungan": "KEPALA KELUARGA / SUAMI / ISTRI / ANAK / MENANTU / CUCU / ORANG TUA / MERTUA / FAMILI LAIN / LAINNYA",
      "kewarganegaraan": "WNI atau WNA",
      "nama_ayah": "Nama ayah kandung anggota tersebut dari kolom Nama Orang Tua di KK",
      "nama_ibu": "Nama ibu kandung anggota tersebut dari kolom Nama Orang Tua di KK"
    }
  ],
  "nama_lengkap": "Nama lengkap calon murid sesuai dokumen (jika hanya 1 orang atau non-KK)",
  "nama_panggilan": "Nama panggilan jika tercantum atau null",
  "nik": "16 digit NIK calon murid jika ada",
  "nisn": "10 digit NISN jika tercantum pada dokumen",
  "jenis_kelamin": "L atau P",
  "tempat_lahir": "Kota atau kabupaten kelahiran calon murid",
  "tanggal_lahir": "Format standar YYYY-MM-DD",
  "agama": "Islam / Kristen / Katolik / Hindu / Buddha / Konghucu",
  "kewarganegaraan": "WNI atau WNA",
  "anak_keberapa": null,
  "jumlah_saudara_kandung": null,
  "alamat_lengkap": "Alamat lengkap jalan, gang, nomor rumah",
  "rt": "Nomor RT",
  "rw": "Nomor RW",
  "kelurahan_desa": "Nama Kelurahan atau Desa",
  "kecamatan": "Nama Kecamatan",
  "kota_kabupaten": "Nama Kota atau Kabupaten",
  "provinsi": "Nama Provinsi",
  "nama_ayah": "Nama lengkap ayah kandung",
  "nik_ayah": "16 digit NIK ayah kandung jika ada",
  "tempat_lahir_ayah": "Kota lahir ayah jika ada",
  "tanggal_lahir_ayah": "Format YYYY-MM-DD jika ada",
  "agama_ayah": "Agama ayah",
  "pendidikan_ayah": "Pendidikan terakhir ayah jika tercantum",
  "pekerjaan_ayah": "Pekerjaan ayah sesuai dokumen",
  "nama_ibu": "Nama lengkap ibu kandung",
  "nik_ibu": "16 digit NIK ibu kandung jika ada",
  "tempat_lahir_ibu": "Kota lahir ibu jika ada",
  "tanggal_lahir_ibu": "Format YYYY-MM-DD jika ada",
  "agama_ibu": "Agama ibu",
  "pendidikan_ibu": "Pendidikan terakhir ibu jika tercantum",
  "pekerjaan_ibu": "Pekerjaan ibu sesuai dokumen",
  "nama_wali": "Nama wali jika dokumen adalah perwalian",
  "pendidikan_sebelumnya_lulusan": "Nama sekolah asal jika dokumen berupa ijazah/rapor",
  "pendidikan_sebelumnya_nomor_sttb": "Nomor seri ijazah/STTB jika ada",
  "pendidikan_sebelumnya_tanggal_sttb": "Tanggal terbit ijazah format YYYY-MM-DD jika ada",
  "ringkasan_ekstraksi": "Penjelasan singkat dalam satu kalimat mengenai dokumen yang berhasil dibaca"
}
Kembalikan HANYA format JSON valid tanpa teks pengantar dan tanpa blok markdown tambahan.
PROMPT;

        try {
            if (function_exists('set_time_limit')) {
                @set_time_limit(90);
            }

            $response = $this->kirimPermintaanEkstraksi($apiKey, $model, $prompt, $mimeType, $kontenBase64);

            if (! $response->successful() && $model !== self::MODEL_DEFAULT && $this->adalahErrorModelTidakTersedia($response)) {
                $model = self::MODEL_DEFAULT;
                $response = $this->kirimPermintaanEkstraksi($apiKey, $model, $prompt, $mimeType, $kontenBase64);
            }

            if (! $response->successful()) {
                $errorBody = $response->json();
                $pesanError = $errorBody['error']['message'] ?? ('HTTP Status ' . $response->status());
                Log::error('Gemini Vision AI gagal membaca dokumen: ' . $pesanError);

                return [
                    'sukses' => false,
                    'pesan' => 'Gagal memproses dokumen melalui AI: ' . $pesanError,
                ];
            }

            $hasilRaw = $response->json();
            $teksJson = (string) ($hasilRaw['candidates'][0]['content']['parts'][0]['text'] ?? '{}');
            $teksJson = preg_replace('/^```(?:json)?\s*|\s*```$/i', '', trim($teksJson)) ?: '{}';

            $dataEkstrak = json_decode($teksJson, true);
            if (! is_array($dataEkstrak) || empty($dataEkstrak)) {
                return [
                    'sukses' => false,
                    'pesan' => 'AI tidak dapat mengenali struktur teks pada dokumen yang diunggah. Pastikan foto cukup jelas dan tidak buram.',
                ];
            }

            // Normalisasi alamat jika RT/RW terpisah
            if (! empty($dataEkstrak['rt']) || ! empty($dataEkstrak['rw']) || ! empty($dataEkstrak['kelurahan_desa'])) {
                $bagianAlamat = array_filter([
                    $dataEkstrak['alamat_lengkap'] ?? null,
                    (! empty($dataEkstrak['rt']) || ! empty($dataEkstrak['rw'])) ? ('RT ' . ($dataEkstrak['rt'] ?? '-') . ' / RW ' . ($dataEkstrak['rw'] ?? '-')) : null,
                    $dataEkstrak['kelurahan_desa'] ? ('Kel. ' . $dataEkstrak['kelurahan_desa']) : null,
                    $dataEkstrak['kecamatan'] ? ('Kec. ' . $dataEkstrak['kecamatan']) : null,
                    $dataEkstrak['kota_kabupaten'] ?? null,
                    $dataEkstrak['provinsi'] ?? null,
                ]);

                if (! empty($bagianAlamat)) {
                    $dataEkstrak['alamat_gabungan'] = implode(', ', $bagianAlamat);
                }
            }

            $dataEkstrak = $this->prosesKandidatAnggotaKk($dataEkstrak, $targetNama, $targetNik, $targetTanggalLahir);

            return [
                'sukses' => true,
                'data' => $dataEkstrak,
                'pesan' => ($dataEkstrak['perlu_pilih_anggota'] ?? false)
                    ? 'Dokumen KK terbaca (' . count($dataEkstrak['daftar_anggota_keluarga']) . ' anggota keluarga). Silakan pilih peserta didik yang dimaksud.'
                    : 'Dokumen berhasil dipindai dan diekstrak secara otomatis oleh Vision AI.',
            ];
        } catch (\Throwable $e) {
            Log::error('Eksepsi ekstraksi dokumen AI: ' . $e->getMessage());

            return [
                'sukses' => false,
                'pesan' => 'Terjadi kesalahan sistem saat memproses berkas: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Memproses daftar anggota keluarga KK, melakukan pencocokan target,
     * serta membangun profil pengisian formulir yang aman untuk anak maupun orang tua/dewasa.
     *
     * @param  array<string, mixed>  $dataEkstrak
     * @return array<string, mixed>
     */
    private function prosesKandidatAnggotaKk(array $dataEkstrak, string $targetNama, string $targetNik, string $targetTanggalLahir): array
    {
        $daftarMentah = $dataEkstrak['daftar_anggota_keluarga'] ?? [];
        if (! is_array($daftarMentah)) {
            $daftarMentah = [];
        }

        $daftarBersih = [];
        $urutanAnak = 0;

        foreach ($daftarMentah as $indeks => $baris) {
            if (! is_array($baris)) {
                continue;
            }
            $nama = trim((string) ($baris['nama_lengkap'] ?? ''));
            $nikMentah = trim((string) ($baris['nik'] ?? ''));
            $nikBersih = preg_replace('/\D/', '', $nikMentah) ?: '';

            if ($nama === '' && $nikBersih === '') {
                continue;
            }

            $statusHubungan = $this->normalisasiStatusHubungan((string) ($baris['status_hubungan'] ?? ''));
            $adalahAnak = $this->adalahStatusAnak($statusHubungan);
            if ($adalahAnak) {
                $urutanAnak++;
            }

            $daftarBersih[] = [
                'no_urut' => (int) ($baris['no_urut'] ?? ($indeks + 1)),
                'nama_lengkap' => $nama !== '' ? $nama : null,
                'nik' => $nikBersih !== '' ? $nikBersih : ($nikMentah !== '' ? $nikMentah : null),
                'jenis_kelamin' => $this->normalisasiJenisKelamin($baris['jenis_kelamin'] ?? null),
                'tempat_lahir' => $this->nilaiStringBersih($baris['tempat_lahir'] ?? null),
                'tanggal_lahir' => $this->nilaiStringBersih($baris['tanggal_lahir'] ?? null),
                'agama' => $this->nilaiStringBersih($baris['agama'] ?? null),
                'pendidikan' => $this->nilaiStringBersih($baris['pendidikan'] ?? null),
                'pekerjaan' => $this->nilaiStringBersih($baris['pekerjaan'] ?? null),
                'status_hubungan' => $statusHubungan !== '' ? $statusHubungan : 'ANGGOTA KELUARGA',
                'kewarganegaraan' => $this->nilaiStringBersih($baris['kewarganegaraan'] ?? null) ?? 'WNI',
                'nama_ayah' => $this->nilaiStringBersih($baris['nama_ayah'] ?? null),
                'nama_ibu' => $this->nilaiStringBersih($baris['nama_ibu'] ?? null),
                'urutan_anak' => $adalahAnak ? $urutanAnak : null,
                'adalah_orang_tua_atau_dewasa' => ! $adalahAnak && ! str_contains($statusHubungan, 'CUCU'),
            ];
        }

        if (empty($daftarBersih)) {
            $dataEkstrak['daftar_anggota_keluarga'] = [];
            $dataEkstrak['status_pemilihan'] = 'tunggal';
            $dataEkstrak['perlu_pilih_anggota'] = false;
            $dataEkstrak['anggota_terpilih_index'] = null;
            $dataEkstrak['peringatan_validasi'] = $this->cekKetidakcocokanNonKk($dataEkstrak, $targetNama, $targetNik);

            return $dataEkstrak;
        }

        // Bangun profil pengisian formulir untuk setiap anggota KK
        foreach ($daftarBersih as $idx => $anggota) {
            $daftarBersih[$idx]['profil_form'] = $this->bangunProfilFormAnggota($anggota, $daftarBersih, $dataEkstrak);
        }

        $indeksCocok = $this->cocokkanTargetAnggota($daftarBersih, $targetNama, $targetNik, $targetTanggalLahir);

        if ($indeksCocok !== null) {
            $dataEkstrak['daftar_anggota_keluarga'] = $daftarBersih;
            $dataEkstrak['status_pemilihan'] = 'cocok_otomatis';
            $dataEkstrak['perlu_pilih_anggota'] = false;
            $dataEkstrak['anggota_terpilih_index'] = $indeksCocok;
            $dataEkstrak['peringatan_validasi'] = null;

            return array_merge($dataEkstrak, $daftarBersih[$indeksCocok]['profil_form']);
        }

        if (count($daftarBersih) === 1 && $targetNama === '' && $targetNik === '') {
            $dataEkstrak['daftar_anggota_keluarga'] = $daftarBersih;
            $dataEkstrak['status_pemilihan'] = 'tunggal';
            $dataEkstrak['perlu_pilih_anggota'] = false;
            $dataEkstrak['anggota_terpilih_index'] = 0;
            $dataEkstrak['peringatan_validasi'] = null;

            return array_merge($dataEkstrak, $daftarBersih[0]['profil_form']);
        }

        // Kosongkan field pribadi tingkat atas agar tidak menimpa data dengan anggota yang salah
        $kolomDikosongkan = [
            'nama_lengkap', 'nama_panggilan', 'nik', 'nisn', 'jenis_kelamin',
            'tempat_lahir', 'tanggal_lahir', 'agama', 'kewarganegaraan',
            'anak_keberapa', 'jumlah_saudara_kandung',
            'nama_ayah', 'nik_ayah', 'tempat_lahir_ayah', 'tanggal_lahir_ayah',
            'agama_ayah', 'pendidikan_ayah', 'pekerjaan_ayah',
            'nama_ibu', 'nik_ibu', 'tempat_lahir_ibu', 'tanggal_lahir_ibu',
            'agama_ibu', 'pendidikan_ibu', 'pekerjaan_ibu',
            'nama_wali',
        ];
        foreach ($kolomDikosongkan as $kolom) {
            $dataEkstrak[$kolom] = null;
        }

        $dataEkstrak['daftar_anggota_keluarga'] = $daftarBersih;
        $dataEkstrak['status_pemilihan'] = 'perlu_pilihan_manual';
        $dataEkstrak['perlu_pilih_anggota'] = true;
        $dataEkstrak['anggota_terpilih_index'] = null;
        $dataEkstrak['peringatan_validasi'] = ($targetNama !== '' || $targetNik !== '')
            ? 'Identitas target (' . ($targetNama !== '' ? $targetNama : $targetNik) . ') tidak cocok secara pasti dengan anggota di Kartu Keluarga ini. Pilih anggota yang tepat secara manual di bawah sebelum mengisi formulir.'
            : 'Terdeteksi ' . count($daftarBersih) . ' anggota keluarga di Kartu Keluarga. Pilih peserta didik yang dimaksud (bisa anak ke-1, anak ke-2, maupun orang tua/kepala keluarga) sebelum mengisi formulir.';

        return $dataEkstrak;
    }

    /**
     * Membangun payload field formulir Buku Induk berdasarkan anggota KK yang dipilih.
     *
     * @param  array<string, mixed>  $anggota
     * @param  array<int, array<string, mixed>>  $semuaAnggota
     * @param  array<string, mixed>  $dataEkstrak
     * @return array<string, mixed>
     */
    private function bangunProfilFormAnggota(array $anggota, array $semuaAnggota, array $dataEkstrak): array
    {
        $adalahAnak = ! ($anggota['adalah_orang_tua_atau_dewasa'] ?? false);

        $ayahDariBaris = $this->cariAnggotaByNama($semuaAnggota, $anggota['nama_ayah'] ?? null, $anggota);
        $ibuDariBaris = $this->cariAnggotaByNama($semuaAnggota, $anggota['nama_ibu'] ?? null, $anggota);

        // Hanya jika peserta didik berstatus ANAK, fallback orang tua ke Kepala Keluarga / Istri di KK
        if ($adalahAnak) {
            if ($ayahDariBaris === null && empty($anggota['nama_ayah'])) {
                $ayahDariBaris = $this->cariAnggotaByPeran($semuaAnggota, ['KEPALA KELUARGA', 'SUAMI'], 'L', $anggota);
            }
            if ($ibuDariBaris === null && empty($anggota['nama_ibu'])) {
                $ibuDariBaris = $this->cariAnggotaByPeran($semuaAnggota, ['ISTRI', 'KEPALA KELUARGA'], 'P', $anggota);
            }
        }

        $namaAyah = $anggota['nama_ayah'] ?? ($ayahDariBaris['nama_lengkap'] ?? null);
        $namaIbu = $anggota['nama_ibu'] ?? ($ibuDariBaris['nama_lengkap'] ?? null);

        return [
            'nama_lengkap' => $anggota['nama_lengkap'],
            'nik' => $anggota['nik'],
            'jenis_kelamin' => $anggota['jenis_kelamin'],
            'tempat_lahir' => $anggota['tempat_lahir'],
            'tanggal_lahir' => $anggota['tanggal_lahir'],
            'agama' => $anggota['agama'],
            'kewarganegaraan' => $anggota['kewarganegaraan'],
            'anak_keberapa' => $anggota['urutan_anak'],
            'alamat_lengkap' => $dataEkstrak['alamat_lengkap'] ?? null,
            'alamat_gabungan' => $dataEkstrak['alamat_gabungan'] ?? ($dataEkstrak['alamat_lengkap'] ?? null),
            'status_hubungan_terpilih' => $anggota['status_hubungan'],
            'adalah_orang_tua_atau_dewasa' => $anggota['adalah_orang_tua_atau_dewasa'],
            'nama_ayah' => $namaAyah,
            'nik_ayah' => $ayahDariBaris['nik'] ?? null,
            'tempat_lahir_ayah' => $ayahDariBaris['tempat_lahir'] ?? null,
            'tanggal_lahir_ayah' => $ayahDariBaris['tanggal_lahir'] ?? null,
            'agama_ayah' => $ayahDariBaris['agama'] ?? null,
            'pendidikan_ayah' => $ayahDariBaris['pendidikan'] ?? null,
            'pekerjaan_ayah' => $ayahDariBaris['pekerjaan'] ?? null,
            'nama_ibu' => $namaIbu,
            'nik_ibu' => $ibuDariBaris['nik'] ?? null,
            'tempat_lahir_ibu' => $ibuDariBaris['tempat_lahir'] ?? null,
            'tanggal_lahir_ibu' => $ibuDariBaris['tanggal_lahir'] ?? null,
            'agama_ibu' => $ibuDariBaris['agama'] ?? null,
            'pendidikan_ibu' => $ibuDariBaris['pendidikan'] ?? null,
            'pekerjaan_ibu' => $ibuDariBaris['pekerjaan'] ?? null,
        ];
    }

    /**
     * Mencocokkan target peserta didik terhadap daftar anggota KK secara deterministik.
     *
     * @param  array<int, array<string, mixed>>  $daftarAnggota
     */
    private function cocokkanTargetAnggota(array $daftarAnggota, string $targetNama, string $targetNik, string $targetTanggalLahir): ?int
    {
        if ($targetNik === '' && $targetNama === '') {
            return null;
        }

        // 1. Prioritas utama: kecocokan NIK eksak
        if ($targetNik !== '') {
            $kandidatNik = [];
            foreach ($daftarAnggota as $idx => $anggota) {
                $nikAnggota = preg_replace('/\D/', '', (string) ($anggota['nik'] ?? '')) ?: '';
                if ($nikAnggota !== '' && $nikAnggota === $targetNik) {
                    $kandidatNik[] = $idx;
                }
            }
            if (count($kandidatNik) === 1) {
                return $kandidatNik[0];
            }
        }

        // 2. Kecocokan nama
        if ($targetNama !== '') {
            $namaTargetNorm = $this->normalisasiNama($targetNama);
            $cocokEksak = [];

            foreach ($daftarAnggota as $idx => $anggota) {
                $namaAnggotaNorm = $this->normalisasiNama((string) ($anggota['nama_lengkap'] ?? ''));
                if ($namaAnggotaNorm !== '' && $namaAnggotaNorm === $namaTargetNorm) {
                    $cocokEksak[] = $idx;
                }
            }

            if (count($cocokEksak) === 1) {
                $idx = $cocokEksak[0];
                $tglAnggota = (string) ($daftarAnggota[$idx]['tanggal_lahir'] ?? '');
                if ($targetTanggalLahir !== '' && $tglAnggota !== '' && $tglAnggota !== $targetTanggalLahir) {
                    return null;
                }

                return $idx;
            }

            // Cek kemiripan nama (fuzzy >= 80%) jika hanya ada 1 kandidat kuat
            $kandidatMirip = [];
            foreach ($daftarAnggota as $idx => $anggota) {
                $skor = $this->hitungKemiripanNama($targetNama, (string) ($anggota['nama_lengkap'] ?? ''));
                if ($skor >= 80.0) {
                    $tglAnggota = (string) ($daftarAnggota[$idx]['tanggal_lahir'] ?? '');
                    if ($targetTanggalLahir !== '' && $tglAnggota !== '' && $tglAnggota !== $targetTanggalLahir) {
                        continue;
                    }
                    $kandidatMirip[] = ['idx' => $idx, 'skor' => $skor];
                }
            }

            if (count($kandidatMirip) === 1) {
                return $kandidatMirip[0]['idx'];
            }
        }

        return null;
    }

    /**
     * Memeriksa potensi ketidakcocokan target pada dokumen non-KK (Akta/Ijazah/KTP).
     *
     * @param  array<string, mixed>  $dataEkstrak
     */
    private function cekKetidakcocokanNonKk(array $dataEkstrak, string $targetNama, string $targetNik): ?string
    {
        $nikDokumen = preg_replace('/\D/', '', (string) ($dataEkstrak['nik'] ?? '')) ?: '';
        if ($targetNik !== '' && $nikDokumen !== '' && $nikDokumen !== $targetNik) {
            return 'NIK pada dokumen (' . $nikDokumen . ') berbeda dengan NIK target (' . $targetNik . '). Pastikan dokumen ini milik peserta didik yang benar.';
        }

        $namaDokumen = trim((string) ($dataEkstrak['nama_lengkap'] ?? ''));
        if ($targetNama !== '' && $namaDokumen !== '' && $this->hitungKemiripanNama($targetNama, $namaDokumen) < 65.0) {
            return 'Nama pada dokumen (' . $namaDokumen . ') berbeda dengan nama target (' . $targetNama . '). Periksa kembali sebelum menyimpan.';
        }

        return null;
    }

    /**
     * @param  array<int, array<string, mixed>>  $semuaAnggota
     * @param  array<string, mixed>  $kecualiAnggota
     * @return array<string, mixed>|null
     */
    private function cariAnggotaByNama(array $semuaAnggota, ?string $namaDicari, array $kecualiAnggota): ?array
    {
        $namaNorm = $this->normalisasiNama((string) $namaDicari);
        if ($namaNorm === '') {
            return null;
        }

        foreach ($semuaAnggota as $kandidat) {
            if (($kandidat['no_urut'] ?? null) === ($kecualiAnggota['no_urut'] ?? null)
                && ($kandidat['nama_lengkap'] ?? null) === ($kecualiAnggota['nama_lengkap'] ?? null)) {
                continue;
            }
            if ($this->normalisasiNama((string) ($kandidat['nama_lengkap'] ?? '')) === $namaNorm) {
                return $kandidat;
            }
        }

        return null;
    }

    /**
     * @param  array<int, array<string, mixed>>  $semuaAnggota
     * @param  array<int, string>  $daftarPeran
     * @param  array<string, mixed>  $kecualiAnggota
     * @return array<string, mixed>|null
     */
    private function cariAnggotaByPeran(array $semuaAnggota, array $daftarPeran, string $jenisKelamin, array $kecualiAnggota): ?array
    {
        foreach ($semuaAnggota as $kandidat) {
            if (($kandidat['no_urut'] ?? null) === ($kecualiAnggota['no_urut'] ?? null)
                && ($kandidat['nama_lengkap'] ?? null) === ($kecualiAnggota['nama_lengkap'] ?? null)) {
                continue;
            }
            $status = (string) ($kandidat['status_hubungan'] ?? '');
            if (in_array($status, $daftarPeran, true) && ($kandidat['jenis_kelamin'] ?? null) === $jenisKelamin) {
                return $kandidat;
            }
        }

        return null;
    }

    private function normalisasiStatusHubungan(string $status): string
    {
        return trim(preg_replace('/\s+/', ' ', strtoupper($status)) ?: '');
    }

    private function adalahStatusAnak(string $statusHubungan): bool
    {
        return str_contains($statusHubungan, 'ANAK');
    }

    private function normalisasiJenisKelamin(mixed $nilai): ?string
    {
        $teks = strtoupper(trim((string) $nilai));
        if ($teks === '') {
            return null;
        }
        if ($teks === 'L' || str_starts_with($teks, 'LAKI')) {
            return 'L';
        }
        if ($teks === 'P' || str_starts_with($teks, 'PEREMPUAN') || str_starts_with($teks, 'WANITA')) {
            return 'P';
        }

        return null;
    }

    private function nilaiStringBersih(mixed $nilai): ?string
    {
        if ($nilai === null) {
            return null;
        }
        $teks = trim((string) $nilai);

        return ($teks === '' || strtolower($teks) === 'null' || $teks === '-') ? null : $teks;
    }

    private function normalisasiNama(string $nama): string
    {
        $bersih = strtolower(trim($nama));
        $bersih = preg_replace('/[^a-z0-9\s]/', ' ', $bersih) ?: '';

        return trim(preg_replace('/\s+/', ' ', $bersih) ?: '');
    }

    private function hitungKemiripanNama(string $namaA, string $namaB): float
    {
        $a = $this->normalisasiNama($namaA);
        $b = $this->normalisasiNama($namaB);
        if ($a === '' || $b === '') {
            return 0.0;
        }
        similar_text($a, $b, $persen);

        return (float) $persen;
    }

    private function kirimUjiKoneksi(string $apiKey, string $model): \Illuminate\Http\Client\Response
    {
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

        $client = (app()->isProduction() || config('services.gemini.verify_ssl', false))
            ? Http::timeout(15)->withHeaders(['x-goog-api-key' => $apiKey])
            : Http::withoutVerifying()->timeout(15)->withHeaders(['x-goog-api-key' => $apiKey]);

        return $client->post($url, [
            'contents' => [
                [
                    'parts' => [
                        ['text' => 'Halo! Balas hanya dengan kata: AKTIF'],
                    ],
                ],
            ],
        ]);
    }

    private function kirimPermintaanEkstraksi(string $apiKey, string $model, string $prompt, string $mimeType, string $kontenBase64): \Illuminate\Http\Client\Response
    {
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";

        $client = (app()->isProduction() || config('services.gemini.verify_ssl', false))
            ? Http::connectTimeout(10)->timeout(25)->withHeaders(['x-goog-api-key' => $apiKey])
            : Http::withoutVerifying()->connectTimeout(10)->timeout(25)->withHeaders(['x-goog-api-key' => $apiKey]);

        return $client->post($url, [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt],
                        [
                            'inline_data' => [
                                'mime_type' => $mimeType,
                                'data' => $kontenBase64,
                            ],
                        ],
                    ],
                ],
            ],
            'generationConfig' => [
                'response_mime_type' => 'application/json',
                'temperature' => 0.1,
            ],
        ]);
    }

    private function adalahErrorModelTidakTersedia(\Illuminate\Http\Client\Response $response): bool
    {
        $errorBody = $response->json();
        $pesan = strtolower((string) ($errorBody['error']['message'] ?? ''));

        return $response->status() === 404
            || str_contains($pesan, 'no longer available')
            || str_contains($pesan, 'not found')
            || str_contains($pesan, 'deprecated');
    }
}

