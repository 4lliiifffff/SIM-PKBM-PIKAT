<?php

declare(strict_types=1);

use App\Models\PengaturanSitus;
use Carbon\Carbon;

if (! function_exists('setting')) {
    /**
     * Ambil nilai pengaturan situs dari database.
     * Menggunakan cache in-memory agar efisien dalam satu request.
     *
     * Contoh penggunaan di Blade:
     *   {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}
     *   {{ setting('wa_admin_phone', '081234567890') }}
     *
     * @param  string  $kunci  Kunci pengaturan
     * @param  mixed  $bawaan  Nilai default jika kunci tidak ada di database
     */
    function setting(string $kunci, mixed $bawaan = null): mixed
    {
        try {
            return PengaturanSitus::ambil($kunci, $bawaan);
        } catch (Throwable) {
            // Fallback graceful jika tabel belum ada (misal saat migrate:fresh)
            return $bawaan;
        }
    }
}

if (! function_exists('logo_situs')) {
    /**
     * Ambil URL logo situs dari CMS pengaturan dengan fallback otomatis.
     */
    function logo_situs(): string
    {
        $logo = setting('logo_situs');
        if (! $logo) {
            return asset('storage/PKBM Pintar Berbakat.jpg.jpeg');
        }

        return str_starts_with($logo, '/') ? $logo : asset('storage/'.$logo);
    }
}

if (! function_exists('favicon_situs')) {
    /**
     * Ambil URL favicon situs dari CMS pengaturan dengan fallback otomatis dan cache-busting akurat.
     */
    function favicon_situs(): string
    {
        $fav = setting('favicon_situs');
        $icoPath = public_path('favicon.ico');
        $vDefault = file_exists($icoPath) ? (string) filemtime($icoPath) : '1';

        if (! $fav) {
            return asset('favicon.ico').'?v='.$vDefault;
        }

        // Jika path berupa URL penuh
        if (str_starts_with($fav, 'http://') || str_starts_with($fav, 'https://')) {
            return $fav;
        }

        // Verifikasi keberadaan file fisik di storage publik atau direktori public
        $cleanPath = ltrim(str_replace('/storage/', '', $fav), '/');
        $storageDisk = \Illuminate\Support\Facades\Storage::disk('public');
        $adaDiStorage = $storageDisk->exists($cleanPath);
        $publicFilePath = public_path(ltrim($fav, '/'));
        $adaDiPublic = file_exists($publicFilePath);

        if (! $adaDiStorage && ! $adaDiPublic) {
            return asset('favicon.ico').'?v='.$vDefault;
        }

        $mtime = $adaDiStorage
            ? (string) $storageDisk->lastModified($cleanPath)
            : (string) filemtime($publicFilePath);

        $url = str_starts_with($fav, '/') ? $fav : asset('storage/'.$cleanPath);
        $fileHash = substr(md5($fav), 0, 8);
        $cacheBuster = $mtime.'-'.$fileHash;

        return $url.(str_contains($url, '?') ? '&' : '?').'v='.$cacheBuster;
    }
}

if (! function_exists('favicon_mime_type')) {
    /**
     * Tentukan atribut MIME type yang akurat untuk elemen <link rel="icon">.
     */
    function favicon_mime_type(?string $url = null): string
    {
        $target = $url ?? favicon_situs();
        $path = (string) parse_url($target, PHP_URL_PATH);
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return match ($ext) {
            'webp' => 'image/webp',
            'png' => 'image/png',
            'svg' => 'image/svg+xml',
            'jpg', 'jpeg' => 'image/jpeg',
            default => 'image/x-icon',
        };
    }
}

if (! function_exists('format_tanggal_id')) {
    /**
     * Format tanggal ke format panjang Bahasa Indonesia.
     * Contoh: "10 Agustus 2026"
     *
     * @param  Carbon|string|null  $tanggal
     */
    function format_tanggal_id(mixed $tanggal): string
    {
        if (! $tanggal) {
            return '-';
        }

        $karbon = $tanggal instanceof Carbon
            ? $tanggal
            : Carbon::parse($tanggal);

        return $karbon->locale('id')->isoFormat('D MMMM YYYY');
    }
}

if (! function_exists('format_tanggal_pendek')) {
    /**
     * Format tanggal pendek: "10 Agu 2026"
     */
    function format_tanggal_pendek(mixed $tanggal): string
    {
        if (! $tanggal) {
            return '-';
        }
        $karbon = $tanggal instanceof Carbon
            ? $tanggal
            : Carbon::parse($tanggal);

        return $karbon->locale('id')->isoFormat('D MMM YYYY');
    }
}

if (! function_exists('waktu_relatif')) {
    /**
     * Waktu relatif dalam Bahasa Indonesia.
     * Contoh: "3 hari yang lalu", "5 menit yang lalu"
     */
    function waktu_relatif(mixed $tanggal): string
    {
        if (! $tanggal) {
            return '-';
        }
        $karbon = $tanggal instanceof Carbon
            ? $tanggal
            : Carbon::parse($tanggal);

        return $karbon->locale('id')->diffForHumans();
    }
}

if (! function_exists('terbilang')) {
    /**
     * Konversi bilangan angka ke kalimat terbilang Bahasa Indonesia.
     * Contoh: 1500000 -> "satu juta lima ratus ribu"
     */
    function terbilang(int|float $angka): string
    {
        $angka = abs((int) $angka);
        $baca = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas'];

        if ($angka < 12) {
            return ' '.$baca[$angka];
        } elseif ($angka < 20) {
            return terbilang($angka - 10).' belas';
        } elseif ($angka < 100) {
            return terbilang((int) ($angka / 10)).' puluh'.terbilang($angka % 10);
        } elseif ($angka < 200) {
            return ' seratus'.terbilang($angka - 100);
        } elseif ($angka < 1000) {
            return terbilang((int) ($angka / 100)).' ratus'.terbilang($angka % 100);
        } elseif ($angka < 2000) {
            return ' seribu'.terbilang($angka - 1000);
        } elseif ($angka < 1000000) {
            return terbilang((int) ($angka / 1000)).' ribu'.terbilang($angka % 1000);
        } elseif ($angka < 1000000000) {
            return terbilang((int) ($angka / 1000000)).' juta'.terbilang($angka % 1000000);
        } elseif ($angka < 1000000000000) {
            return terbilang((int) ($angka / 1000000000)).' milyar'.terbilang(fmod($angka, 1000000000));
        } else {
            return terbilang((int) ($angka / 1000000000000)).' triliun'.terbilang(fmod($angka, 1000000000000));
        }
    }
}

if (! function_exists('nama_kepala_sekolah')) {
    /**
     * Mengambil nama resmi Kepala Satuan Pendidikan / Pimpinan PKBM.
     * Alur resolusi bertingkat:
     * 1. Pengaturan situs (nama_kepala_sekolah / nama_pimpinan)
     * 2. Akun pengguna dengan peran 'kepala_sekolah'
     * 3. Fallback resmi jika belum diatur (bukan nama acak/fiktif).
     */
    function nama_kepala_sekolah(string $fallback = ''): string
    {
        try {
            $nama = setting('nama_kepala_sekolah') ?: setting('nama_pimpinan');
            if (! empty($nama)) {
                return (string) $nama;
            }

            $kepala = \App\Models\Pengguna::where('peran', 'kepala_sekolah')->where('status', 'aktif')->first()
                ?? \App\Models\Pengguna::where('peran', 'kepala_sekolah')->first();

            if ($kepala && ! empty($kepala->nama)) {
                return (string) $kepala->nama;
            }
        } catch (\Throwable) {
            // Abaikan kesalahan koneksi atau tabel
        }

        return $fallback !== '' ? $fallback : '( .................................................... )';
    }
}

if (! function_exists('nip_kepala_sekolah')) {
    /**
     * Mengambil NIP / NIY / NUPTK resmi Kepala Sekolah.
     * Mengembalikan tanda strip '-' jika belum diatur (bukan angka fiktif).
     */
    function nip_kepala_sekolah(string $fallback = '-'): string
    {
        try {
            $nip = setting('nip_kepala_sekolah') ?: setting('nuptk_kepala_sekolah');
            if (! empty($nip)) {
                return (string) $nip;
            }
        } catch (\Throwable) {
            // Abaikan kesalahan
        }

        return $fallback;
    }
}

if (! function_exists('hitung_badge_admin')) {
    /**
     * Mengambil rekapitulasi jumlah lencana notifikasi admin (PMB, Tagihan, Pesan Masuk)
     * dengan caching 60 detik untuk mencegah eksekusi kueri agregasi berulang di setiap navigasi halaman.
     *
     * @return array{pmb: int, tagihan: int, pesan: int}
     */
    function hitung_badge_admin(): array
    {
        try {
            return \Illuminate\Support\Facades\Cache::remember('admin_badge_counters', 60, function () {
                $pmb = 0;
                $tagihan = 0;
                $pesan = 0;
                $tiket_reset = 0;

                try {
                    $pmb = \App\Models\PendaftaranPmb::whereIn('status', ['baru', 'menunggu'])->count();
                } catch (\Throwable) {}

                try {
                    $tagihan = \App\Models\TagihanPembayaran::where('status', 'menunggu_konfirmasi')->count();
                } catch (\Throwable) {}

                try {
                    $pesan = \App\Models\PesanMasuk::where('status', 'belum_dibalas')->count();
                } catch (\Throwable) {}

                try {
                    $tiket_reset = \App\Models\PermintaanResetKataSandi::where('status', 'menunggu')->count();
                } catch (\Throwable) {}

                return [
                    'pmb' => $pmb,
                    'tagihan' => $tagihan,
                    'pesan' => $pesan,
                    'tiket_reset' => $tiket_reset,
                ];
            });
        } catch (\Throwable) {
            return ['pmb' => 0, 'tagihan' => 0, 'pesan' => 0, 'tiket_reset' => 0];
        }
    }
}

if (! function_exists('hapus_cache_badge_admin')) {
    /**
     * Bersihkan cache lencana admin saat terjadi perubahan data transaksi.
     */
    function hapus_cache_badge_admin(): void
    {
        try {
            \Illuminate\Support\Facades\Cache::forget('admin_badge_counters');
        } catch (\Throwable) {}
    }
}

if (! function_exists('hitung_badge_kepala_sekolah')) {
    /**
     * Menghitung antrean pengesahan digital Kepala Sekolah (e-Rapor, Penggajian Tutor, Bundel LPJ BOSP)
     * dengan caching 60 detik untuk efisiensi navigasi sidebar.
     *
     * @return array{rapor: int, penggajian: int, bosp: int, total: int}
     */
    function hitung_badge_kepala_sekolah(): array
    {
        try {
            return \Illuminate\Support\Facades\Cache::remember('kepsek_badge_counters', 60, function () {
                $rapor = 0;
                $penggajian = 0;
                $bosp = 0;

                try {
                    $rapor = \App\Models\RaporAkademik::where('is_terbit', true)
                        ->where(function ($q) {
                            $q->whereNull('status_pengesahan_kepsek')
                                ->orWhere('status_pengesahan_kepsek', 'menunggu');
                        })->count();
                } catch (\Throwable) {}

                try {
                    $penggajian = \App\Models\PenggajianTutor::menungguPersetujuanKepsek()->count();
                } catch (\Throwable) {}

                try {
                    $bosp = \App\Models\BospBundelTahunan::where(function ($q) {
                        $q->whereNull('status_pengesahan_kepsek')
                            ->orWhere('status_pengesahan_kepsek', 'menunggu');
                    })->count();
                } catch (\Throwable) {}

                return [
                    'rapor' => $rapor,
                    'penggajian' => $penggajian,
                    'bosp' => $bosp,
                    'total' => $rapor + $penggajian + $bosp,
                ];
            });
        } catch (\Throwable) {
            return ['rapor' => 0, 'penggajian' => 0, 'bosp' => 0, 'total' => 0];
        }
    }
}

if (! function_exists('hapus_cache_badge_kepala_sekolah')) {
    /**
     * Bersihkan cache lencana antrean pengesahan Kepala Sekolah setiap kali status berubah.
     */
    function hapus_cache_badge_kepala_sekolah(): void
    {
        try {
            \Illuminate\Support\Facades\Cache::forget('kepsek_badge_counters');
        } catch (\Throwable) {}
    }
}

if (! function_exists('hitung_badge_orang_tua')) {
    /**
     * Menghitung ringkasan lencana notifikasi Portal Orang Tua (tagihan belum lunas & bukti ditolak)
     * dengan caching 60 detik per wali agar sidebar selalu responsif.
     *
     * @return array{tagihan_aktif: int, tagihan_ditolak: int, total: int}
     */
    function hitung_badge_orang_tua(?int $waliId = null): array
    {
        $id = $waliId ?? (int) auth()->id();
        if ($id <= 0) {
            return ['tagihan_aktif' => 0, 'tagihan_ditolak' => 0, 'total' => 0];
        }

        try {
            return \Illuminate\Support\Facades\Cache::remember("ortu_badge_counters_{$id}", 60, function () use ($id) {
                $anakIds = \App\Models\Murid::where('wali_id', $id)->pluck('id')->all();
                if (empty($anakIds)) {
                    return ['tagihan_aktif' => 0, 'tagihan_ditolak' => 0, 'total' => 0];
                }

                $ringkasan = app(\App\Services\Keuangan\LayananRingkasanTagihanKeluarga::class)->ringkasanKeluarga($anakIds);

                return [
                    'tagihan_aktif' => (int) $ringkasan['jumlah_belum_lunas'],
                    'tagihan_ditolak' => (int) $ringkasan['total_ditolak'],
                    'total' => (int) $ringkasan['jumlah_belum_lunas'],
                ];
            });
        } catch (\Throwable) {
            return ['tagihan_aktif' => 0, 'tagihan_ditolak' => 0, 'total' => 0];
        }
    }
}

if (! function_exists('hapus_cache_badge_orang_tua')) {
    /**
     * Bersihkan cache lencana Portal Orang Tua ketika status tagihan atau angsuran berubah.
     */
    function hapus_cache_badge_orang_tua(?int $waliId = null): void
    {
        $id = $waliId ?? (int) auth()->id();
        if ($id <= 0) {
            return;
        }

        try {
            \Illuminate\Support\Facades\Cache::forget("ortu_badge_counters_{$id}");
        } catch (\Throwable) {}
    }
}

if (! function_exists('terbilang_tingkat_kelas')) {
    /**
     * Konversi tingkat kelas (angka 1-12 atau Romawi I-XII) menjadi teks terbilang Bahasa Indonesia baku.
     */
    function terbilang_tingkat_kelas(mixed $tingkat): string
    {
        $raw = strtoupper(trim((string) $tingkat));
        $peta = [
            '1' => 'Satu', 'I' => 'Satu',
            '2' => 'Dua', 'II' => 'Dua',
            '3' => 'Tiga', 'III' => 'Tiga',
            '4' => 'Empat', 'IV' => 'Empat',
            '5' => 'Lima', 'V' => 'Lima',
            '6' => 'Enam', 'VI' => 'Enam',
            '7' => 'Tujuh', 'VII' => 'Tujuh',
            '8' => 'Delapan', 'VIII' => 'Delapan',
            '9' => 'Sembilan', 'IX' => 'Sembilan',
            '10' => 'Sepuluh', 'X' => 'Sepuluh',
            '11' => 'Sebelas', 'XI' => 'Sebelas',
            '12' => 'Dua Belas', 'XII' => 'Dua Belas',
        ];

        return $peta[$raw] ?? $raw;
    }
}

if (! function_exists('fase_kurikulum_merdeka')) {
    /**
     * Menentukan Fase Kurikulum Merdeka (Permendikbudristek No. 12 Tahun 2024)
     * secara akurat untuk tingkat kelas angka Arab (1-12) maupun Romawi (I-XII).
     */
    function fase_kurikulum_merdeka(mixed $tingkat): string
    {
        $angka = (int) \App\Models\Murid::normalisasiTingkatAngka($tingkat);

        return match (true) {
            $angka >= 1 && $angka <= 2 => 'Fase A',
            $angka >= 3 && $angka <= 4 => 'Fase B',
            $angka >= 5 && $angka <= 6 => 'Fase C',
            $angka >= 7 && $angka <= 9 => 'Fase D',
            $angka === 10 => 'Fase E',
            $angka >= 11 && $angka <= 12 => 'Fase F',
            default => '-',
        };
    }
}

if (! function_exists('hitung_badge_murid')) {
    /**
     * Menghitung lencana ringkas Portal Murid (jumlah berkas wajib belum lengkap & e-Rapor disahkan)
     * dengan caching 60 detik per pengguna murid.
     *
     * @return array{dokumen_kurang: int, rapor_disahkan: int, total: int}
     */
    function hitung_badge_murid(?int $penggunaId = null): array
    {
        $id = $penggunaId ?? (int) auth()->id();
        if ($id <= 0) {
            return ['dokumen_kurang' => 0, 'rapor_disahkan' => 0, 'total' => 0];
        }

        try {
            return \Illuminate\Support\Facades\Cache::remember("murid_badge_counters_{$id}", 60, function () use ($id): array {
                $murid = \App\Models\Murid::with('dokumen')->where('pengguna_id', $id)->first();
                if (! $murid) {
                    return ['dokumen_kurang' => 0, 'rapor_disahkan' => 0, 'total' => 0];
                }

                $statusWajib = $murid->statusKelengkapanDokumenWajib();
                $dokumenKurang = count(array_filter($statusWajib, fn (array $item): bool => ! $item['lengkap']));
                $raporDisahkan = \App\Models\RaporAkademik::where('murid_id', $murid->id)
                    ->where('is_terbit', true)
                    ->where('status_pengesahan_kepsek', 'disahkan')
                    ->count();

                return [
                    'dokumen_kurang' => $dokumenKurang,
                    'rapor_disahkan' => $raporDisahkan,
                    'total' => $dokumenKurang,
                ];
            });
        } catch (\Throwable) {
            return ['dokumen_kurang' => 0, 'rapor_disahkan' => 0, 'total' => 0];
        }
    }
}

if (! function_exists('hapus_cache_badge_murid')) {
    /**
     * Bersihkan cache lencana Portal Murid saat berkas atau e-Rapor murid diperbarui.
     */
    function hapus_cache_badge_murid(?int $penggunaId = null): void
    {
        $id = $penggunaId ?? (int) auth()->id();
        if ($id <= 0) {
            return;
        }

        try {
            \Illuminate\Support\Facades\Cache::forget("murid_badge_counters_{$id}");
        } catch (\Throwable) {}
    }
}

if (! function_exists('hitung_badge_tutor')) {
    /**
     * Menghitung lencana real-time Portal Tutor (antrean e-Rapor yang diminta revisi Kepala Sekolah)
     * dengan caching 60 detik per pengguna tutor.
     *
     * @return array{rapor_revisi: int, total: int}
     */
    function hitung_badge_tutor(?int $tutorId = null): array
    {
        $id = $tutorId ?? (int) auth()->id();
        if ($id <= 0) {
            return ['rapor_revisi' => 0, 'total' => 0];
        }

        try {
            return \Illuminate\Support\Facades\Cache::remember("tutor_badge_counters_{$id}", 60, function () use ($id): array {
                $tutor = \App\Models\Pengguna::find($id);
                if (! $tutor) {
                    return ['rapor_revisi' => 0, 'total' => 0];
                }

                $layanan = app(\App\Services\Akademik\LayananRuangLingkupTutor::class);
                $raporRevisi = $layanan->raporPerluRevisi($tutor)->count();

                return [
                    'rapor_revisi' => $raporRevisi,
                    'total' => $raporRevisi,
                ];
            });
        } catch (\Throwable) {
            return ['rapor_revisi' => 0, 'total' => 0];
        }
    }
}

if (! function_exists('hapus_cache_badge_tutor')) {
    /**
     * Bersihkan cache lencana Portal Tutor saat status pengesahan/revisi e-Rapor berubah.
     */
    function hapus_cache_badge_tutor(?int $tutorId = null): void
    {
        $id = $tutorId ?? (int) auth()->id();
        if ($id <= 0) {
            return;
        }

        try {
            \Illuminate\Support\Facades\Cache::forget("tutor_badge_counters_{$id}");
        } catch (\Throwable) {}
    }
}

if (! function_exists('cache_koleksi_aman')) {
    /**
     * Simpan dan muat koleksi Eloquent melalui cache tanpa serialisasi objek PHP
     * agar 100% kompatibel dengan Laravel 13 (serializable_classes = false)
     * sekaligus otomatis menyembuhkan entri cache lama yang korup (__PHP_Incomplete_Class).
     *
     * @template TModel of \Illuminate\Database\Eloquent\Model
     *
     * @param  class-string<TModel>  $modelClass
     * @param  callable(): \Illuminate\Database\Eloquent\Collection<int, TModel>  $callback
     * @return \Illuminate\Database\Eloquent\Collection<int, TModel>
     */
    function cache_koleksi_aman(string $key, int $ttl, string $modelClass, callable $callback): \Illuminate\Database\Eloquent\Collection
    {
        try {
            $cached = \Illuminate\Support\Facades\Cache::get($key);

            if (is_array($cached)) {
                $semuaArray = true;
                foreach ($cached as $item) {
                    if (! is_array($item)) {
                        $semuaArray = false;
                        break;
                    }
                }

                if ($semuaArray) {
                    return $modelClass::hydrate($cached);
                }
            }

            if ($cached !== null) {
                \Illuminate\Support\Facades\Cache::forget($key);
            }

            $koleksi = $callback();
            $baris = $koleksi->map(static function ($model): array {
                $attrs = $model->getAttributes();
                foreach ($attrs as $k => $v) {
                    if ($v instanceof \DateTimeInterface) {
                        $attrs[$k] = $v->format('Y-m-d H:i:s');
                    }
                }

                return $attrs;
            })->values()->all();

            \Illuminate\Support\Facades\Cache::put($key, $baris, $ttl);

            return $koleksi;
        } catch (\Throwable) {
            return $callback();
        }
    }
}

if (! function_exists('format_rupiah')) {
    /**
     * Format angka ke standar mata uang Indonesia baku (EYD V): "Rp 1.500.000".
     */
    function format_rupiah(mixed $nominal, bool $denganPrefix = true): string
    {
        $nilai = is_numeric($nominal) ? (float) $nominal : bersihkan_rupiah($nominal);
        $negatif = $nilai < 0;
        $terformat = number_format(abs($nilai), 0, ',', '.');

        if (! $denganPrefix) {
            return ($negatif ? '-' : '').$terformat;
        }

        return ($negatif ? '-Rp ' : 'Rp ').$terformat;
    }
}

if (! function_exists('bersihkan_rupiah')) {
    /**
     * Konversi string format Rupiah Indonesia ("Rp 1.500.000", "500.000") menjadi float murni.
     */
    function bersihkan_rupiah(mixed $nilai): float
    {
        if ($nilai === null || $nilai === '') {
            return 0.0;
        }
        if (is_int($nilai) || is_float($nilai)) {
            return (float) $nilai;
        }
        $str = trim((string) $nilai);
        if (preg_match('/^-?\d+\.\d{1,2}$/', $str)) {
            return (float) $str;
        }
        $negatif = str_starts_with($str, '-');
        $digit = preg_replace('/[^0-9]/', '', $str) ?? '';
        if ($digit === '') {
            return 0.0;
        }

        return $negatif ? -((float) $digit) : (float) $digit;
    }
}
