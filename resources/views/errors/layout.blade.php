{{-- =========================================================================
     LAYOUT HALAMAN ERROR TERPUSAT SIMPIKAT
     Mengikuti pola visual halaman autentikasi (halaman-auth, kartu-auth,
     kartu-auth-inner, login-heading, link-kembali-beranda) agar konsisten.

     Dipanggil oleh resources/views/errors/{kode}.blade.php melalui @include
     dengan parameter:
       kode        (int)    Kode status HTTP.
       judul       (string) Judul singkat.
       deskripsi   (string) Penjelasan kondisi secara profesional.
       ikon        (string) Nama ikon dari komponen x-komponen.ikon.
       nada        (string) 'netral' | 'peringatan' | 'bahaya'.
       aksiUtama   (array)  ['label','href','ikon'] atau ['label','muatUlang' => true].
       aksiLain    (array)  Opsional, format sama dengan aksiUtama.
       catatan     (string) Opsional, informasi tambahan singkat.
       modeAman    (bool)   true untuk 500/503: tanpa akses basis data & sesi.

     Keamanan: layout ini tidak pernah menampilkan pesan exception, stack trace,
     path internal, maupun query SQL.
     ========================================================================= --}}
@php
    $kode = (int) ($kode ?? 500);
    $modeAman = (bool) ($modeAman ?? in_array($kode, [500, 503], true));
    $nada = $nada ?? 'netral';

    // Identitas lembaga: baca pengaturan hanya bila basis data dianggap sehat.
    $namaLembaga = 'PKBM Pintar Berbakat';
    $logoUrl = asset('storage/PKBM Pintar Berbakat.jpg.jpeg');
    if (! $modeAman) {
        try {
            $namaLembaga = setting('nama_lembaga', $namaLembaga) ?: $namaLembaga;
            $logoUrl = logo_situs();
        } catch (\Throwable) {
            // Tetap gunakan identitas statis.
        }
    }

    // URL dasar dengan fallback path statis bila rute tidak terdaftar.
    $rute = static function (string $nama, string $cadangan): string {
        try {
            return \Illuminate\Support\Facades\Route::has($nama) ? route($nama) : url($cadangan);
        } catch (\Throwable) {
            return $cadangan;
        }
    };
    $urlBeranda = $rute('beranda', '/');

    // Skema warna ikon mengikuti palet aplikasi (navy, gold, merah).
    $warnaIkon = match ($nada) {
        'bahaya' => 'bg-rose-50 text-rose-600 border-rose-200',
        'peringatan' => 'bg-amber-50 text-amber-700 border-amber-200',
        default => 'bg-slate-50 text-slate-700 border-slate-200',
    };
    $kelasEyebrow = match ($nada) {
        'bahaya' => 'eyebrow eyebrow-merah',
        'peringatan' => 'eyebrow eyebrow-gold',
        default => 'eyebrow',
    };

    // Tautan dasbor sesuai peran pengguna yang sedang masuk (tidak membuka akses baru).
    $urlDasbor = null;
    if (! $modeAman && ($tampilkanDasbor ?? false)) {
        try {
            $pengguna = auth()->user();
            if ($pengguna) {
                $namaRuteDasbor = match (true) {
                    $pengguna->isAdmin() => 'admin.dashboard',
                    $pengguna->isKepalaSekolah() => 'kepala_sekolah.dashboard',
                    $pengguna->isTutor() => 'tutor.dashboard',
                    $pengguna->isMurid() => 'murid.dashboard',
                    $pengguna->isOrangTua() => 'orangtua.dashboard',
                    $pengguna->isAsesor() => 'asesor.dashboard',
                    default => null,
                };
                if ($namaRuteDasbor && \Illuminate\Support\Facades\Route::has($namaRuteDasbor)) {
                    $urlDasbor = route($namaRuteDasbor);
                }
            }
        } catch (\Throwable) {
            $urlDasbor = null;
        }
    }

    $aksiUtama = $aksiUtama ?? ['label' => 'Kembali ke Beranda', 'href' => $urlBeranda, 'ikon' => 'home'];
    $aksiLain = $aksiLain ?? null;
    $tampilkanKembali = $tampilkanKembali ?? true;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $kode }} {{ $judul }} - {{ $namaLembaga }}</title>
    {{-- Favicon Standar Terpadu SIMPIKAT --}}
    @include('komponen.meta-favicon')

    {{-- Preconnect Font CDNs (Optimasi DNS & TLS Handshake) --}}
    <link rel="preconnect" href="https://api.fontshare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    {{-- Muat aset CSS secara defensif tanpa memicu class resolution baru saat shutdown --}}
    @php
        $asetCss = '';
        try {
            $jalurManifest = public_path('build/manifest.json');
            if (is_file($jalurManifest)) {
                $isiManifest = json_decode((string) file_get_contents($jalurManifest), true);
                $berkasCss = $isiManifest['resources/css/app.css']['file'] ?? null;
                if (is_string($berkasCss) && $berkasCss !== '') {
                    $asetCss = '<link rel="stylesheet" href="' . e(asset('build/' . ltrim($berkasCss, '/'))) . '">';
                }
            }
            if ($asetCss === '' && class_exists(\Illuminate\Foundation\Vite::class, false)) {
                $asetCss = (string) app(\Illuminate\Foundation\Vite::class)(['resources/css/app.css']);
            }
        } catch (\Throwable) {
            $asetCss = '';
        }
    @endphp
    {!! $asetCss !!}
</head>
<body class="bg-mesh antialiased">
    <main class="halaman-auth">
        <div class="kartu-auth" style="max-width: 28rem;">

            {{-- Identitas lembaga --}}
            <div class="text-center mb-6 sm:mb-8">
                <a href="{{ $urlBeranda }}" class="inline-flex flex-col items-center gap-2.5 no-underline">
                    <img src="{{ $logoUrl }}"
                         alt="Logo {{ $namaLembaga }}"
                         class="h-14 sm:h-16 w-auto object-contain"
                         onerror="this.style.display='none'">
                    <span class="text-base font-bold tracking-tight" style="color: var(--text-primary);">{{ $namaLembaga }}</span>
                </a>
            </div>

            {{-- Kartu utama --}}
            <section class="kartu-auth-inner shadow-xs" aria-labelledby="judul-error">
                <div class="flex items-center justify-between gap-3 mb-6">
                    <span class="{{ $kelasEyebrow }}">Kode {{ $kode }}</span>
                    <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl border {{ $warnaIkon }}" aria-hidden="true">
                        <x-komponen.ikon :nama="$ikon ?? 'alert'" kelas="w-5 h-5" />
                    </span>
                </div>

                <p class="font-mono text-5xl sm:text-6xl font-bold tracking-tight leading-none mb-3 select-none" style="color: var(--text-primary);" aria-hidden="true">{{ $kode }}</p>
                <h1 id="judul-error" class="login-heading">{{ $judul }}</h1>
                <p class="text-sm leading-relaxed mt-2" style="color: var(--text-secondary);">{{ $deskripsi }}</p>

                @if (! empty($catatan))
                    <div class="mt-5 p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex items-start gap-2.5 text-xs leading-relaxed text-slate-600">
                        <x-komponen.ikon nama="info" kelas="w-4 h-4 shrink-0 mt-0.5 text-slate-500" />
                        <p>{{ $catatan }}</p>
                    </div>
                @endif

                {{-- Aksi --}}
                <div class="mt-7 flex flex-col gap-2.5">
                    @foreach (array_filter([$aksiUtama, $aksiLain]) as $indeks => $aksi)
                        @php $varianAksi = $indeks === 0 ? 'primary' : 'secondary'; @endphp
                        @if (! empty($aksi['muatUlang']))
                            <x-komponen.ui.tombol varian="{{ $varianAksi }}" ukuran="md" :ikon="$aksi['ikon'] ?? 'refresh'" kelas="w-full" data-aksi-error="muat-ulang">
                                {{ $aksi['label'] }}
                            </x-komponen.ui.tombol>
                        @else
                            <x-komponen.ui.tombol :href="$aksi['href']" varian="{{ $varianAksi }}" ukuran="md" :ikon="$aksi['ikon'] ?? null" kelas="w-full">
                                {{ $aksi['label'] }}
                            </x-komponen.ui.tombol>
                        @endif
                    @endforeach
                </div>

                @if ($urlDasbor)
                    <div class="mt-5 pt-4 border-t border-slate-100 text-center">
                        <a href="{{ $urlDasbor }}" class="inline-flex items-center gap-1.5 min-h-[44px] text-xs font-semibold text-slate-600 hover:text-slate-900 transition-colors">
                            <x-komponen.ikon nama="dashboard" kelas="w-3.5 h-3.5" />
                            Buka Dasbor Saya
                        </a>
                    </div>
                @endif
            </section>

            {{-- Navigasi kembali ke halaman sebelumnya --}}
            @if ($tampilkanKembali)
                <div class="text-center mt-6">
                    <a href="{{ $urlBeranda }}" class="link-kembali-beranda min-h-[44px]" data-aksi-error="kembali">
                        <x-komponen.ikon nama="arrow-left" kelas="w-3.5 h-3.5 inline-block" />
                        Kembali ke Halaman Sebelumnya
                    </a>
                </div>
            @endif

            <p class="text-center mt-4 text-[11px] font-mono" style="color: var(--text-secondary);">&copy; {{ date('Y') }} {{ $namaLembaga }}</p>
        </div>
    </main>

    <script>
        // Navigasi kembali aman: gunakan riwayat hanya bila berasal dari situs yang sama.
        document.querySelectorAll('[data-aksi-error="kembali"]').forEach(function (el) {
            el.addEventListener('click', function (e) {
                var dariSitusSama = document.referrer && document.referrer.indexOf(window.location.origin) === 0;
                if (dariSitusSama && window.history.length > 1) {
                    e.preventDefault();
                    window.history.back();
                }
            });
        });
        document.querySelectorAll('[data-aksi-error="muat-ulang"]').forEach(function (el) {
            el.addEventListener('click', function () { window.location.reload(); });
        });
    </script>
</body>
</html>
