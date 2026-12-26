<?php

declare(strict_types=1);

namespace App\Services\Keamanan;

use App\Models\BahanAjar;
use App\Models\DokumenMurid;
use App\Models\KurikulumProgram;
use App\Models\Murid;
use App\Models\Pengguna;
use App\Models\TagihanPembayaran;
use App\Models\TagihanRiwayatPembayaran;
use App\Services\Akademik\LayananBahanAjarMurid;
use App\Services\Akademik\LayananRuangLingkupTutor;
use Illuminate\Support\Facades\Storage;

/**
 * Layanan Terpusat (Single Source of Truth) untuk pemisahan zona penyimpanan
 * (publik vs privat) serta verifikasi otorisasi akses berkas berbasis RBAC lintas 6 peran.
 */
class LayananOtorisasiBerkas
{
    /**
     * Direktori tingkat atas yang berisi berkas sensitif/terbatas dan wajib disimpan
     * di disk privat (`local` -> storage/app/private) serta diverifikasi RBAC saat diakses.
     *
     * @var list<string>
     */
    public const DIREKTORI_SENSITIF = [
        'bukti_tagihan',
        'bukti_kas',
        'keuangan',
        'bosp',
        'dokumen_pmb',
        'dokumen_siswa',
        'dokumen_murid',
        'akreditasi',
        'pasfoto',
        'bahan_ajar',
        'modul_ajar',
        'impor_buku_induk',
    ];

    /**
     * Normalisasi jalur berkas mentah (URL penuh /storage/..., /storage/..., storage/..., atau relatif)
     * menjadi jalur relatif bersih yang aman dari path traversal dan berkas tersembunyi.
     */
    public static function normalisasiPath(?string $raw): ?string
    {
        $teks = trim((string) ($raw ?? ''));
        if ($teks === '') {
            return null;
        }

        // Jika berbentuk URL penuh ke host aplikasi sendiri dengan segmen /storage/
        if (preg_match('/^https?:\/\//i', $teks)) {
            $pathUrl = (string) parse_url($teks, PHP_URL_PATH);
            if (! str_contains($pathUrl, '/storage/')) {
                return null;
            }
            $teks = (string) preg_replace('#^.*/storage/#', '', $pathUrl);
        }

        $bersih = str_replace('\\', '/', $teks);
        $bersih = ltrim($bersih, '/');

        while (str_starts_with($bersih, 'storage/')) {
            $bersih = ltrim(substr($bersih, 8), '/');
        }

        if ($bersih === '' || str_contains($bersih, "\0") || str_contains($bersih, '..')) {
            return null;
        }

        foreach (explode('/', $bersih) as $segmen) {
            if ($segmen === '' || str_starts_with($segmen, '.')) {
                return null;
            }
        }

        return $bersih;
    }

    /**
     * Ambil nama direktori tingkat atas dari suatu jalur berkas.
     */
    public static function direktoriUtama(string $pathBersih): ?string
    {
        $bersih = trim(str_replace('\\', '/', $pathBersih), '/');
        if ($bersih === '' || ! str_contains($bersih, '/')) {
            return in_array($bersih, self::DIREKTORI_SENSITIF, true) ? $bersih : null;
        }

        return explode('/', $bersih, 2)[0];
    }

    /**
     * Tentukan apakah jalur berkas termasuk kategori sensitif yang butuh proteksi RBAC.
     */
    public static function adalahJalurSensitif(string $pathBersih): bool
    {
        $dir = self::direktoriUtama($pathBersih);

        return $dir !== null && in_array($dir, self::DIREKTORI_SENSITIF, true);
    }

    /**
     * Tentukan disk penyimpanan resmi (`local` untuk direktori sensitif, `public` untuk aset portal publik).
     */
    public static function diskUntukDirektori(string $direktori): string
    {
        $bersih = trim(str_replace('\\', '/', $direktori), '/');
        $segmenPertama = explode('/', $bersih, 2)[0] ?? '';

        return in_array($segmenPertama, self::DIREKTORI_SENSITIF, true) ? 'local' : 'public';
    }

    /**
     * Cari disk aktual tempat berkas berada.
     * Untuk berkas sensitif: prioritaskan `local` (storage/app/private), cadangan `public` untuk kompatibilitas data lama.
     * Untuk berkas publik: hanya periksa `public` (mencegah kebocoran berkas privat melalui jalur non-sensitif).
     */
    public static function temukanDisk(?string $rawPath): ?string
    {
        $pathBersih = self::normalisasiPath($rawPath);
        if ($pathBersih === null) {
            return null;
        }

        if (self::adalahJalurSensitif($pathBersih)) {
            if (Storage::disk('local')->exists($pathBersih)) {
                return 'local';
            }

            if (Storage::disk('public')->exists($pathBersih)) {
                return 'public';
            }

            return null;
        }

        return Storage::disk('public')->exists($pathBersih) ? 'public' : null;
    }

    /**
     * Ambil jalur fisik berkas dengan validasi jail direktori (realpath) anti path-traversal.
     */
    public static function pathFisik(?string $rawPath): ?string
    {
        $pathBersih = self::normalisasiPath($rawPath);
        if ($pathBersih === null) {
            return null;
        }

        $disk = self::temukanDisk($pathBersih);
        if ($disk === null) {
            return null;
        }

        return self::pathFisikPadaDisk($disk, $pathBersih);
    }

    /**
     * Validasi jalur fisik nyata pada disk tertentu agar tidak keluar dari root disk.
     */
    public static function pathFisikPadaDisk(string $disk, string $pathBersih): ?string
    {
        $root = realpath(Storage::disk($disk)->path(''));
        if ($root === false) {
            return null;
        }

        $target = realpath(Storage::disk($disk)->path($pathBersih));
        if (
            $target === false
            || ! is_file($target)
            || ! str_starts_with($target, $root.DIRECTORY_SEPARATOR)
        ) {
            return null;
        }

        return $target;
    }

    /**
     * Hapus berkas fisik secara aman dari disk `local` maupun `public` jika ada.
     */
    public static function hapusBerkas(?string $rawPath): void
    {
        $pathBersih = self::normalisasiPath($rawPath);
        if ($pathBersih === null) {
            return;
        }

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($pathBersih)) {
                Storage::disk($disk)->delete($pathBersih);
            }
        }
    }

    /**
     * Evaluasi apakah pengguna (atau tamu jika null) berwenang mengakses berkas pada jalur tertentu.
     */
    public function bolehMengakses(?Pengguna $user, string $pathBersih): bool
    {
        $direktori = self::direktoriUtama($pathBersih);

        // 1. Aset portal publik (logo, pengaturan CMS, galeri, avatar, foto pengguna, berita)
        if ($direktori === null || ! in_array($direktori, self::DIREKTORI_SENSITIF, true)) {
            return true;
        }

        // 2. Berkas impor Excel & kredensial awal tidak pernah boleh diakses lewat /storage/*
        if ($direktori === 'impor_buku_induk') {
            return false;
        }

        // 3. Pengecualian publik terbatas: Dokumen Kurikulum Program yang ditayangkan pada halaman /program/{slug}
        if (str_starts_with($pathBersih, 'akreditasi/kurikulum/') && $this->adalahDokumenKurikulumPublik($pathBersih)) {
            return true;
        }

        // Mulai titik ini seluruh berkas sensitif mewajibkan sesi autentikasi aktif
        if (! $user) {
            return false;
        }

        // 4. Otoritas penuh kelembagaan: Admin & Kepala Sekolah
        if ($this->adalahStafOtoritas($user)) {
            return true;
        }

        // 5. Otorisasi spesifik per kategori direktori sensitif
        return match ($direktori) {
            'bukti_tagihan' => $this->bolehAksesBuktiTagihan($user, $pathBersih),
            'bukti_kas', 'keuangan' => false, // Khusus admin & kepala_sekolah
            'bosp' => $this->memilikiPeran($user, ['asesor']),
            'akreditasi' => $this->bolehAksesAkreditasi($user, $pathBersih),
            'bahan_ajar', 'modul_ajar' => $this->bolehAksesBahanAjar($user, $pathBersih),
            'pasfoto' => $this->bolehAksesPasfoto($user, $pathBersih),
            'dokumen_pmb', 'dokumen_siswa', 'dokumen_murid' => $this->bolehAksesDokumenKesiswaan($user, $pathBersih),
            default => false,
        };
    }

    /**
     * Periksa apakah berkas kurikulum memang ditautkan pada entitas KurikulumProgram.
     */
    protected function adalahDokumenKurikulumPublik(string $pathBersih): bool
    {
        $kandidat = $this->kandidatJalurTersimpan($pathBersih);

        return KurikulumProgram::query()
            ->whereIn('dokumen_url', $kandidat)
            ->exists();
    }

    /**
     * Otorisasi bukti pembayaran tagihan: hanya Orang Tua pemilik murid / pengunggah bukti (anti-IDOR).
     */
    protected function bolehAksesBuktiTagihan(Pengguna $user, string $pathBersih): bool
    {
        if (! $this->memilikiPeran($user, ['orang_tua'])) {
            return false;
        }

        $kandidat = $this->kandidatJalurTersimpan($pathBersih);

        $cocokRiwayat = TagihanRiwayatPembayaran::query()
            ->whereIn('file_bukti_bayar', $kandidat)
            ->where(function ($q) use ($user) {
                $q->where('created_by', $user->id)
                    ->orWhereHas('tagihan.murid', fn ($m) => $m->where('wali_id', $user->id));
            })
            ->exists();

        if ($cocokRiwayat) {
            return true;
        }

        return TagihanPembayaran::query()
            ->whereIn('file_bukti_bayar', $kandidat)
            ->whereHas('murid', fn ($m) => $m->where('wali_id', $user->id))
            ->exists();
    }

    /**
     * Otorisasi dokumen akreditasi: Asesor penuh (read-only); khusus akreditasi/bahan-ajar mengikuti aturan Bahan Ajar.
     */
    protected function bolehAksesAkreditasi(Pengguna $user, string $pathBersih): bool
    {
        if ($this->memilikiPeran($user, ['asesor'])) {
            return true;
        }

        if (str_starts_with($pathBersih, 'akreditasi/bahan-ajar/')) {
            return $this->bolehAksesBahanAjar($user, $pathBersih);
        }

        return false;
    }

    /**
     * Otorisasi bahan & modul ajar: Asesor dan Tutor bebas membaca; Murid hanya yang aktif dan berhak atas mapel/rombelnya.
     */
    protected function bolehAksesBahanAjar(Pengguna $user, string $pathBersih): bool
    {
        if ($this->memilikiPeran($user, ['asesor', 'tutor'])) {
            return true;
        }

        if (! $this->memilikiPeran($user, ['murid', 'peserta_didik'])) {
            return false;
        }

        $murid = Murid::where('pengguna_id', $user->id)->first();
        if (! $murid || $murid->sedangDitangguhkanTagihan()) {
            return false;
        }

        $kandidat = $this->kandidatJalurTersimpan($pathBersih);
        $likeEscaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $pathBersih);

        $daftarBahan = BahanAjar::query()
            ->where(function ($q) use ($kandidat, $likeEscaped) {
                $q->whereIn('dokumen_url', $kandidat)
                    ->orWhere('dokumen_url', 'like', '%/storage/'.$likeEscaped);
            })
            ->get();

        if ($daftarBahan->isEmpty()) {
            return false;
        }

        $layananBahanAjar = app(LayananBahanAjarMurid::class);
        foreach ($daftarBahan as $bahan) {
            if ($layananBahanAjar->bolehDiaksesMurid($bahan, $murid)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Otorisasi pasfoto murid: pemilik sendiri, orang tua/wali, tutor pembimbing/rombel,
     * atau teman sekelas pada rombel aktif yang sama (saat murid pengakses tidak ditangguhkan).
     */
    protected function bolehAksesPasfoto(Pengguna $user, string $pathBersih): bool
    {
        $kandidat = $this->kandidatJalurTersimpan($pathBersih);

        $muridPemilik = Murid::query()
            ->whereIn('pasfoto_url', $kandidat)
            ->first();

        if (! $muridPemilik) {
            $dokPasfoto = DokumenMurid::with(['murid', 'pendaftaranPmb'])
                ->whereIn('path_berkas', $kandidat)
                ->where('jenis_dokumen', 'pasfoto')
                ->first();

            if ($dokPasfoto) {
                if ($dokPasfoto->murid) {
                    $muridPemilik = $dokPasfoto->murid;
                } elseif (
                    $dokPasfoto->pendaftaranPmb
                    && $dokPasfoto->pendaftaranPmb->pengguna_id
                    && (int) $dokPasfoto->pendaftaranPmb->pengguna_id === (int) $user->id
                ) {
                    return true;
                }
            }
        }

        if (! $muridPemilik) {
            return false;
        }

        if ($this->adalahPemilikAtauPembinaMurid($user, $muridPemilik)) {
            return true;
        }

        // Teman sekelas dalam 1 rombel aktif pada halaman Rombel Portal Murid
        if ($this->memilikiPeran($user, ['murid', 'peserta_didik'])) {
            $muridPengakses = Murid::where('pengguna_id', $user->id)->first();
            if ($muridPengakses && ! $muridPengakses->sedangDitangguhkanTagihan()) {
                $rombelPengakses = $muridPengakses->rombelAktif();
                $rombelPemilik = $muridPemilik->rombelAktif();
                if ($rombelPengakses && $rombelPemilik && (int) $rombelPengakses->id === (int) $rombelPemilik->id) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Otorisasi dokumen kesiswaan (dokumen_pmb, dokumen_siswa, dokumen_murid):
     * selaras penuh dengan BerkasKesiswaanController (pemilik murid, wali, tutor binaan, pendaftar PMB).
     */
    protected function bolehAksesDokumenKesiswaan(Pengguna $user, string $pathBersih): bool
    {
        $kandidat = $this->kandidatJalurTersimpan($pathBersih);

        // Jika berkas dokumen_pmb/dokumen_murid dipakai sebagai pasfoto_url murid (konversi PMB)
        if (Murid::query()->whereIn('pasfoto_url', $kandidat)->exists()) {
            if ($this->bolehAksesPasfoto($user, $pathBersih)) {
                return true;
            }
        }

        $daftarDokumen = DokumenMurid::with(['murid', 'pendaftaranPmb'])
            ->whereIn('path_berkas', $kandidat)
            ->get();

        foreach ($daftarDokumen as $dokumen) {
            if ($dokumen->murid && $this->adalahPemilikAtauPembinaMurid($user, $dokumen->murid)) {
                return true;
            }

            if (
                $dokumen->pendaftaranPmb
                && $dokumen->pendaftaranPmb->pengguna_id
                && (int) $dokumen->pendaftaranPmb->pengguna_id === (int) $user->id
            ) {
                return true;
            }
        }

        // Surat pernyataan mutasi / konfirmasi Dapodik yang ditautkan langsung pada kolom murid
        $muridSurat = Murid::query()
            ->whereIn('berkas_surat_pernyataan_url', $kandidat)
            ->first();

        if ($muridSurat && $this->adalahPemilikAtauPembinaMurid($user, $muridSurat)) {
            return true;
        }

        return false;
    }

    /**
     * Periksa apakah pengguna adalah murid bersangkutan, orang tua/wali, atau tutor binaan/rombel murid.
     */
    protected function adalahPemilikAtauPembinaMurid(Pengguna $user, Murid $murid): bool
    {
        if ($murid->pengguna_id && (int) $murid->pengguna_id === (int) $user->id) {
            return true;
        }

        if ($murid->wali_id && (int) $murid->wali_id === (int) $user->id) {
            return true;
        }

        if ($this->memilikiPeran($user, ['tutor'])) {
            if ($murid->tutor_id && (int) $murid->tutor_id === (int) $user->id) {
                return true;
            }

            $rombelAktif = $murid->rombelAktif();
            if ($rombelAktif) {
                if ((int) $rombelAktif->tutor_id === (int) $user->id) {
                    return true;
                }

                if ($rombelAktif->mataPelajaran()->wherePivot('tutor_id', $user->id)->exists()) {
                    return true;
                }
            }

            return app(LayananRuangLingkupTutor::class)
                ->queryMuridBinaan($user, false)
                ->where('murid.id', $murid->id)
                ->exists();
        }

        return false;
    }

    /**
     * Cek peran staf otoritas kelembagaan (Admin & Kepala Sekolah).
     */
    protected function adalahStafOtoritas(Pengguna $user): bool
    {
        return $this->memilikiPeran($user, ['admin', 'kepala_sekolah']);
    }

    /**
     * Cek peran pengguna secara konsisten terhadap kolom `peran` maupun Spatie RBAC.
     *
     * @param  list<string>  $daftarPeran
     */
    protected function memilikiPeran(Pengguna $user, array $daftarPeran): bool
    {
        if (in_array($user->peran, $daftarPeran, true)) {
            return true;
        }

        return method_exists($user, 'hasAnyRole') && $user->hasAnyRole($daftarPeran);
    }

    /**
     * Variasi format path yang mungkin tersimpan di kolom basis data.
     *
     * @return list<string>
     */
    protected function kandidatJalurTersimpan(string $pathBersih): array
    {
        return [
            $pathBersih,
            'storage/'.$pathBersih,
            '/storage/'.$pathBersih,
        ];
    }
}
