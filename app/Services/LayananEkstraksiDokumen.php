<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\PengaturanSitus;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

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
     * @return array{sukses: bool, data?: array<string, mixed>, pesan: string}
     */
    public function ekstrakDokumen(UploadedFile $berkas): array
    {
        $apiKey = self::ambilApiKey();
        $model = self::ambilModel();

        if (empty($apiKey)) {
            return [
                'sukses' => false,
                'pesan' => 'Kunci API Gemini belum dikonfigurasi. Hubungi Administrator untuk mengatur API Key di menu Pengaturan Situs.',
            ];
        }

        $prompt = <<<PROMPT
Anda adalah asisten cerdas spesialis arsip pendidikan dan kependudukan Indonesia di PKBM Pintar Berbakat.
Tugas Anda adalah membaca gambar dokumen resmi kependudukan Indonesia berikut (seperti Kartu Keluarga / KK, Akta Kelahiran, Ijazah, Rapor, atau KTP).

Tolong ekstrak seluruh informasi yang tertulis pada dokumen ini secara akurat dan objektif ke dalam format JSON tunggal.
Jika dokumen adalah Kartu Keluarga (KK):
- Identifikasi anak / peserta didik (biasanya anggota keluarga yang berstatus 'ANAK' atau yang berusia sekolah).
- Ekstrak data lengkap anak, data ayah kandung, data ibu kandung, serta alamat lengkap keluarga.

Format output JSON WAJIB mengikuti struktur berikut (gunakan nilai null jika suatu kolom tidak ditemukan pada dokumen):
{
  "jenis_dokumen": "KARTU_KELUARGA | AKTA_KELAHIRAN | IJAZAH | KTP | LAINNYA",
  "nomor_kartu_keluarga": "16 digit nomor KK jika ada",
  "nama_lengkap": "Nama lengkap calon murid sesuai dokumen",
  "nama_panggilan": "Nama panggilan jika tercantum atau null",
  "nik": "16 digit NIK calon murid jika ada",
  "nisn": "10 digit NISN jika tercantum pada dokumen",
  "jenis_kelamin": "L atau P",
  "tempat_lahir": "Kota atau kabupaten kelahiran calon murid",
  "tanggal_lahir": "Format standar YYYY-MM-DD",
  "agama": "Islam / Kristen / Katolik / Hindu / Buddha / Konghucu",
  "kewarganegaraan": "WNI atau WNA",
  "anak_keberapa": 1,
  "jumlah_saudara_kandung": null,
  "alamat_lengkap": "Alamat lengkap jalan, gang, nomor rumah",
  "rt": "Nomor RT",
  "rw": "Nomor RW",
  "kelurahan_desa": "Nama Kelurahan atau Desa",
  "kecamatan": "Nama Kecamatan",
  "kota_kabupaten": "Nama Kota atau Kabupaten",
  "provinsi": "Nama Provinsi",
  "nama_ayah": "Nama lengkap ayah kandung / kepala keluarga",
  "nik_ayah": "16 digit NIK ayah kandung jika ada",
  "tempat_lahir_ayah": "Kota lahir ayah jika ada",
  "tanggal_lahir_ayah": "Format YYYY-MM-DD jika ada",
  "agama_ayah": "Agama ayah",
  "pendidikan_ayah": "Pendidikan terakhir ayah jika tercantum di KK",
  "pekerjaan_ayah": "Pekerjaan ayah sesuai dokumen",
  "nama_ibu": "Nama lengkap ibu kandung",
  "nik_ibu": "16 digit NIK ibu kandung jika ada",
  "tempat_lahir_ibu": "Kota lahir ibu jika ada",
  "tanggal_lahir_ibu": "Format YYYY-MM-DD jika ada",
  "agama_ibu": "Agama ibu",
  "pendidikan_ibu": "Pendidikan terakhir ibu jika tercantum di KK",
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
            $kontenBase64 = base64_encode($isiBerkas);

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

            return [
                'sukses' => true,
                'data' => $dataEkstrak,
                'pesan' => 'Dokumen berhasil dipindai dan diekstrak secara otomatis oleh Vision AI.',
            ];
        } catch (\Throwable $e) {
            Log::error('Eksepsi ekstraksi dokumen AI: ' . $e->getMessage());

            return [
                'sukses' => false,
                'pesan' => 'Terjadi kesalahan sistem saat memproses berkas: ' . $e->getMessage(),
            ];
        }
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

