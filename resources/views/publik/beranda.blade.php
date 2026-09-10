@extends('layouts.publik')

@section('judul', setting('nama_lembaga', 'PKBM Pintar Berbakat') . ' — Pendidikan Kesetaraan Paket A, B, C & Vokasi')
@section('deskripsi', setting('deskripsi_singkat', 'Pusat Kegiatan Belajar Masyarakat yang berkomitmen menghadirkan pendidikan berkualitas, inklusif, dan terjangkau.'))

@section('konten')

@php
    $slides = [];

    // Prioritaskan $heroSlides dinamis dari GaleriMedia
    if (isset($heroSlides) && $heroSlides->isNotEmpty()) {
        foreach($heroSlides as $hSlide) {
            $slides[] = [
                'gambar'    => $hSlide->gambar_url,
                'judul'     => $hSlide->judul,
                'deskripsi' => $hSlide->deskripsi ?: 'Pusat Kegiatan Belajar Masyarakat terakreditasi resmi nasional.',
                'link'      => $hSlide->link_url,
            ];
        }
    } else {
        // Fallback jika belum ada slide di GaleriMedia
        $defaultImages = [
            1 => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=1200&auto=format&fit=crop',
            2 => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=1200&auto=format&fit=crop',
            3 => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=1200&auto=format&fit=crop',
        ];

        for($i = 1; $i <= 3; $i++) {
            $img = setting("hero_banner_$i");
            $judul = setting("hero_banner_judul_$i");
            $deskripsi = setting("hero_banner_deskripsi_$i");

            if ($img || $judul || $deskripsi) {
                $slides[] = [
                    'gambar' => $img ?: $defaultImages[$i],
                    'judul' => $judul ?: ($i === 1 ? setting('hero_judul', 'Raih Ijazah Kesetaraan, Buka Pintu Masa Depan') : 'Belajar Tanpa Batas, Raih Impian Anda'),
                    'deskripsi' => $deskripsi ?: ($i === 1 ? setting('hero_subjudul', 'Program Paket A, B, C, dan Kursus Vokasi tersedia untuk semua usia.') : 'Pusat Kegiatan Belajar Masyarakat terakreditasi resmi nasional.'),
                    'link' => null,
                ];
            }
        }

        if (empty($slides)) {
            for($i = 1; $i <= 3; $i++) {
                $slides[] = [
                    'gambar' => $defaultImages[$i],
                    'judul' => $i === 1 ? setting('hero_judul', 'Raih Ijazah Kesetaraan, Buka Pintu Masa Depan') : ($i === 2 ? 'Waktu Belajar Fleksibel, Bisa Sambil Kerja' : 'Pendidikan Berkualitas, Terjangkau & Resmi'),
                    'deskripsi' => $i === 1 ? setting('hero_subjudul', 'Program Paket A, B, C, dan Kursus Vokasi tersedia untuk semua usia.') : ($i === 2 ? 'Sistem belajar mandiri dan tutorial terpadu untuk warga belajar produktif.' : 'Membantu Anda mendapatkan ijazah negara resmi yang diakui secara nasional.'),
                    'link' => null,
                ];
            }
        }
    }
@endphp

{{-- ================================================================
     HERO SLIDESHOW SECTION
     ================================================================ --}}
<section class="relative overflow-hidden w-full bg-slate-950 h-screen h-[100svh] min-h-[500px] border-b border-navy-100" 
         x-data="{
             slideAktif: 0,
             total: {{ count($slides) }},
             lanjut() { this.slideAktif = (this.slideAktif + 1) % this.total },
             kembali() { this.slideAktif = (this.slideAktif - 1 + this.total) % this.total },
             mulaiTimer() { 
                 if (this.total > 1) {
                     setInterval(() => this.lanjut(), 6500); 
                 }
             }
         }" 
         x-init="mulaiTimer()" 
         id="beranda" 
         aria-label="Bagian Utama">
    
    {{-- Container slider --}}
    <div class="h-full flex transition-transform duration-700 ease-in-out"
         :style="'width: ' + (total * 100) + '%; transform: translateX(-' + (slideAktif * (100 / total)) + '%)'">
         
         @foreach($slides as $slide)
             <div class="h-full relative flex-shrink-0" :style="'width: ' + (100 / total) + '%'">
                 {{-- Gambar Background (Opacity Rendah) --}}
                 <img src="{{ $slide['gambar'] }}" alt="{{ $slide['judul'] }}"
                      class="absolute inset-0 h-full w-full object-cover object-center opacity-30" loading="eager" decoding="async">
                 
                 {{-- Gradient Overlay Gelap (Premium Navy-Black) --}}
                 <div class="absolute inset-0 bg-gradient-to-b from-slate-950/85 via-navy-950/65 to-slate-950/95 z-1"></div>

                 {{-- Konten Utama Banner --}}
                 <div class="absolute inset-0 flex items-center justify-center z-10 px-6 sm:px-8">
                     <div class="max-w-4xl text-center flex flex-col items-center">
                         
                         {{-- Judul Banner --}}
                         <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold text-white leading-tight tracking-tight mb-6 drop-shadow-md">
                             <span>{{ Str::before($slide['judul'], ',') }}</span>
                             @if(Str::contains($slide['judul'], ','))
                                 <br>
                                 <span class="font-serif text-gold-500 italic font-normal tracking-normal">{{ Str::after($slide['judul'], ',') }}</span>
                             @endif
                         </h1>

                         {{-- Deskripsi Banner --}}
                         <p class="text-xs sm:text-base lg:text-lg text-slate-200 mb-8 max-w-2xl leading-relaxed drop-shadow-sm">
                             {{ $slide['deskripsi'] }}
                         </p>

                         {{-- CTA Buttons --}}
                         <div class="flex flex-wrap gap-3.5 justify-center">
                             @php
                                 $waPhone   = setting('wa_admin_phone', '6281234567890');
                                 $waMessage = urlencode(setting('wa_message_template', 'Halo Admin PKBM Pintar Berbakat, saya ingin berkonsultasi mengenai program pendidikan.'));
                             @endphp
                             <a href="https://api.whatsapp.com/send?phone={{ $waPhone }}&text={{ $waMessage }}"
                                target="_blank" rel="noopener noreferrer"
                                class="btn btn-merah btn-xl shadow-lg active:scale-95 transition-transform"
                                id="hero-cta-wa">
                                 {{ setting('hero_teks_cta', 'Konsultasi Gratis via WA') }}
                                 <span class="btn-icon-trail" aria-hidden="true">↗</span>
                             </a>
                             <a href="{{ route('program.index') }}" class="btn btn-kaca btn-xl border border-white/20 text-white hover:bg-white/10 active:scale-95 transition-transform">
                                 {{ setting('hero_teks_cta2', 'Pelajari Program Kami') }}
                             </a>
                         </div>
                     </div>
                 </div>
             </div>
         @endforeach
    </div>

    {{-- Kontrol Navigasi Panah --}}
    <template x-if="total > 1">
        <div>
            <button @click="kembali()"
                    class="absolute left-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-white/10 hover:bg-white/25 border border-white/15 text-white flex items-center justify-center transition-all duration-200 active:scale-90 cursor-pointer"
                    aria-label="Slide sebelumnya">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
            <button @click="lanjut()"
                    class="absolute right-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-white/10 hover:bg-white/25 border border-white/15 text-white flex items-center justify-center transition-all duration-200 active:scale-90 cursor-pointer"
                    aria-label="Slide berikutnya">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        </div>
    </template>

    {{-- Bullet Dots Indicator --}}
    <template x-if="total > 1">
        <div class="absolute bottom-6 left-0 right-0 flex justify-center gap-2 z-20">
            <template x-for="i in total" :key="i">
                <button @click="slideAktif = i - 1" 
                        class="h-2 rounded-full transition-all duration-300 cursor-pointer"
                        :class="slideAktif === i - 1 ? 'w-8 bg-gold-500' : 'w-2.5 bg-white/40'"
                        :aria-label="'Pindah ke slide ' + i">
                </button>
            </template>
        </div>
    </template>
</section>

{{-- ================================================================
     STATISTIK SECTION
     ================================================================ --}}
<section class="py-16 border-b border-surface-border" aria-label="Statistik Lembaga">
    <div class="wadah">
        {{-- Accent line --}}
        <div class="anim-line-grow mx-auto max-w-[3rem] mb-10"></div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 stagger-children">
            @php
                $statistik = [
                    ['angka' => 1500, 'suffix' => '+', 'label' => 'Lulusan', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>'],
                    ['angka' => $programPendidikan->count() ?: 4, 'suffix' => '', 'label' => 'Program Pendidikan', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>'],
                    ['angka' => 15,   'suffix' => '+', 'label' => 'Tahun Pengalaman', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>'],
                    ['angka' => 98,   'suffix' => '%', 'label' => 'Tingkat Kelulusan', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>'],
                ];
            @endphp

            @foreach($statistik as $i => $stat)
                <div class="kartu-statistik text-center items-center">
                    <div class="ikon-wrapper mx-auto bg-surface-subtle border border-surface-border text-ink-900">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">{!! $stat['svg'] !!}</svg>
                    </div>
                    <div class="angka-besar text-ink-900 font-sans"
                         data-counter="{{ $stat['angka'] }}"
                         data-counter-suffix="{{ $stat['suffix'] }}">
                        0
                    </div>
                    <div class="label-muted">{{ $stat['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ================================================================
     PROGRAM PENDIDIKAN — DYNAMIC ADAPTIVE GRID
     ================================================================ --}}
@if($programPendidikan->count() > 0)
<section class="py-24 border-b border-surface-border" id="program" aria-label="Program Pendidikan">
    <div class="wadah">
        {{-- Header --}}
        <div class="text-center mb-16">
            <h2 class="h-section anim-fade-up delay-100 text-ink-900">
                Pilih Program <span class="font-serif text-muted-600 italic font-normal">Sesuai Kebutuhan</span> Anda
            </h2>
            <p class="anim-fade-up delay-200 text-muted-600 max-w-[32rem] mx-auto mt-4 text-sm leading-relaxed">
                Jalur pendidikan fleksibel dan resmi yang dirancang untuk memenuhi beragam kebutuhan masyarakat dari kesetaraan hingga pelatihan vokasi.
            </p>
        </div>

        @php
            $countProg = $programPendidikan->count();
            if ($countProg === 1) {
                $gridClass = 'max-w-xl mx-auto';
            } elseif ($countProg === 2) {
                $gridClass = 'grid grid-cols-1 md:grid-cols-2 max-w-4xl mx-auto gap-8';
            } elseif ($countProg === 3) {
                $gridClass = 'grid grid-cols-1 md:grid-cols-3 gap-8';
            } elseif ($countProg === 4) {
                $gridClass = 'grid-bento';
            } else {
                $gridClass = 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8';
            }

            $programIcons = [
                '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>',
                '<path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z M12 14v6.5"/>',
                '<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>',
                '<path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l5.654-4.654m0 0l3.03-2.496c.385-.317.627-.74.767-1.208M9.833 9.833l5.877-5.877a2.652 2.652 0 013.75 3.75l-5.877 5.877"/>'
            ];
            $ikonKelas = ['ikon-navy', 'ikon-merah', 'ikon-jingga', 'ikon-hijau'];
        @endphp

        {{-- Adaptive Grid Container --}}
        <div class="{{ $gridClass }}">
            @foreach($programPendidikan as $index => $program)
                @php
                    $isBentoBesar = ($countProg === 4 && ($index === 0 || $index === 3));
                    $span = $countProg === 4 ? ($isBentoBesar ? 'bento-besar' : 'bento-kecil') : '';
                    $animKartu = ['anim-flip', 'anim-scale-in', 'anim-fade-right', 'anim-flip'];
                    $anim = $animKartu[$index % 4];
                    $delay = ($index + 1) * 120;
                @endphp
                <article class="{{ $span }} {{ $anim }} delay-{{ $delay }} kartu p-9 flex flex-col gap-5 justify-between h-full">
                    {{-- Icon & Status --}}
                    <div class="flex items-start justify-between gap-4">
                        <div class="w-10 h-10 rounded-lg {{ $ikonKelas[$index % 4] }} flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">{!! $programIcons[$index % 4] !!}</svg>
                        </div>
                        <span class="lencana lencana-emerald text-[11px]">
                            {{ $program->is_aktif ? 'Buka Pendaftaran' : 'Segera Hadir' }}
                        </span>
                    </div>

                    {{-- Content --}}
                    <div class="flex-1">
                        <h3 class="h-card mb-2 text-ink-900">
                            {{ $program->judul }}
                        </h3>
                        <p class="text-muted-600 text-[15px] leading-relaxed">
                            {{ $program->deskripsi_singkat }}
                        </p>
                    </div>

                    {{-- Persyaratan (Tampil jika layout mendukung) --}}
                    @if(($isBentoBesar || $countProg <= 3) && $program->syarat_json)
                        <ul class="flex flex-col gap-2 mb-2 list-none">
                            @foreach(array_slice($program->syarat_json, 0, 3) as $syarat)
                                <li class="flex items-start gap-2 text-[13px] text-muted-600">
                                    <span class="inline-block w-1.5 h-1.5 bg-ink-900 rounded-full mt-1.5 shrink-0"></span>
                                    {{ $syarat }}
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    {{-- CTA --}}
                    <a href="{{ route('program.tampil', $program->slug) }}"
                       class="btn btn-kaca btn-sm self-start">
                        Pelajari Selengkapnya →
                    </a>
                </article>
            @endforeach
        </div>

        {{-- View All --}}
        <div class="text-center mt-14 anim-bounce delay-300">
            <a href="{{ route('program.index') }}" class="btn btn-hantu btn-lg">
                Lihat Semua Program →
            </a>
        </div>
    </div>
</section>
@endif

{{-- ================================================================
     KEUNGGULAN / FITUR
     ================================================================ --}}
<section class="py-24 border-b border-surface-border" id="keunggulan" aria-label="Keunggulan PKBM">
    <div class="wadah">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
            {{-- Left: Text --}}
            <div class="animasi-masuk-kiri">
                <h2 class="h-section mb-6 text-ink-900">
                    Pendidikan yang <span class="font-serif text-muted-600 italic font-normal">Nyata & Terukur</span>
                </h2>
                <p class="text-muted-600 leading-relaxed mb-10 text-[15px]">
                    Kami bukan sekadar lembaga pendidikan. Kami adalah mitra perjalanan belajar Anda — dengan metodologi yang terbukti, pengajar berpengalaman, dan sistem manajemen digital yang transparan.
                </p>

                    {{-- Feature List --}}
                    <div class="flex flex-col gap-5 stagger-children">
                        @php
                            $fitur = [
                                ['svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>', 'judul' => 'Kurikulum Terstandar', 'uraian' => 'Mengikuti standar Kemendikbudristek dengan adaptasi kebutuhan lokal.'],
                                ['svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>', 'judul' => 'Portal Digital Siswa',  'uraian' => 'Akses e-Raport, Kartu Pelajar Digital, dan riwayat akademik dari mana saja.'],
                                ['svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/>', 'judul' => 'Layanan WNI Luar Negeri', 'uraian' => 'Kelas online khusus untuk TKI/TKW dan diaspora di seluruh dunia.'],
                                ['svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>', 'judul' => 'Ijazah Diakui Nasional', 'uraian' => 'Ijazah Paket C dapat digunakan masuk PTN melalui SNBP dan SNBT.'],
                            ];
                        @endphp

                        @foreach($fitur as $i => $f)
                            <div class="flex gap-4 items-start">
                                @php
                                    $fiturKelas = ['ikon-navy', 'ikon-jingga', 'ikon-navy', 'ikon-jingga'];
                                @endphp
                                <div class="w-9 h-9 rounded-lg {{ $fiturKelas[$i % 4] }} flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">{!! $f['svg'] !!}</svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-ink-900 mb-1 text-[15px]">{{ $f['judul'] }}</p>
                                    <p class="text-muted-600 text-sm leading-relaxed">{{ $f['uraian'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
            </div>

            {{-- Right: Visual Card --}}
            <div class="animasi-masuk-kanan">
                <div class="kartu p-12">
                    <div class="text-center mb-8">
                        <div class="w-14 h-14 mx-auto mb-4 rounded-lg bg-surface-base border border-surface-border flex items-center justify-center text-ink-900">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.504-1.125-1.125-1.125h-6.75a1.125 1.125 0 00-1.125 1.125v3.375m9 0h3m-15 0h-3m12-11.25a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <h3 class="h-card text-ink-900">Dipercaya ribuan keluarga Indonesia</h3>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        @php
                            $pencapaian = [
                                ['angka' => '1.500+', 'label' => 'Lulusan Akt' . 'if'],
                                ['angka' => '98%',    'label' => 'Tingkat Kelulusan'],
                                ['angka' => '15+',    'label' => 'Tahun Beroperasi'],
                                ['angka' => '12+',    'label' => 'Mitra Lembaga'],
                            ];
                        @endphp
                        @foreach($pencapaian as $p)
                            <div class="text-center p-5 bg-surface-base border border-surface-border rounded-lg">
                                <div class="text-2xl font-extrabold text-ink-900 tracking-tighter">{{ $p['angka'] }}</div>
                                <div class="text-[11px] text-muted-600 mt-1 font-medium">{{ $p['label'] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================================================================
     VISI, MISI & TUJUAN LEMBAGA SECTION
     ================================================================ --}}
<section class="py-24 border-b border-surface-border bg-surface-subtle" id="visi-misi" aria-label="Visi dan Misi Lembaga">
    <div class="wadah">
        <div class="text-center mb-16">
            <h2 class="h-section anim-fade-up text-ink-900">
                Visi & Misi <span class="font-serif text-muted-600 italic font-normal">Lembaga</span>
            </h2>
            <p class="anim-fade-up delay-100 text-muted-600 max-w-[34rem] mx-auto mt-4 text-sm leading-relaxed">
                Komitmen dan arah strategis PKBM Pintar Berbakat dalam menghadirkan pendidikan nonformal yang inklusif dan berdaya saing.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Kartu Visi --}}
            <div class="kartu p-8 flex flex-col justify-between h-full border-t-4 border-t-navy-800">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-navy-50 text-navy-800 flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </div>
                    <span class="text-[10px] font-bold text-muted-400 uppercase tracking-widest block mb-1">Arah Masa Depan</span>
                    <h3 class="h-card text-ink-900 mb-4">Visi Lembaga</h3>
                    <p class="text-muted-600 text-sm leading-relaxed font-medium">
                        {{ setting('visi', 'Menjadi pusat kegiatan belajar masyarakat yang unggul, adaptif, berkarakter, dan berdaya saing global melalui pendidikan kesetaraan dan vokasi berbasis teknologi.') }}
                    </p>
                </div>
            </div>

            {{-- Kartu Misi --}}
            <div class="kartu p-8 flex flex-col justify-between h-full border-t-4 border-t-gold-500">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-gold-600 flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                        </svg>
                    </div>
                    <span class="text-[10px] font-bold text-muted-400 uppercase tracking-widest block mb-1">Langkah Strategis</span>
                    <h3 class="h-card text-ink-900 mb-4">Misi Lembaga</h3>
                    <div class="text-muted-600 text-sm leading-relaxed space-y-2 font-medium">
                        {!! nl2br(e(setting('misi', "1. Menyelenggarakan pendidikan kesetaraan Paket A, B, dan C yang bermutu dan fleksibel.\n2. Mengembangkan keterampilan vokasional dan kewirausahaan yang relevan dengan dunia kerja.\n3. Menerapkan digitalisasi manajemen dan pembelajaran inklusif bagi seluruh lapisan masyarakat."))) !!}
                    </div>
                </div>
            </div>

            {{-- Kartu Tujuan --}}
            <div class="kartu p-8 flex flex-col justify-between h-full border-t-4 border-t-emerald-600">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <span class="text-[10px] font-bold text-muted-400 uppercase tracking-widest block mb-1">Capaian Lembaga</span>
                    <h3 class="h-card text-ink-900 mb-4">Tujuan Pendidikan</h3>
                    <p class="text-muted-600 text-sm leading-relaxed font-medium">
                        {{ setting('tujuan_lembaga', 'Mewujudkan layanan pendidikan nonformal yang berkualitas, inklusif, dan berorientasi pada kemandirian wirausaha serta keberlanjutan masa depan warga belajar.') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================================================================
     BERITA TERBARU
     ================================================================ --}}
@if($beritaTerbaru->count() > 0)
<section class="py-24 border-b border-surface-border" id="berita" aria-label="Berita Terbaru">
    <div class="wadah">
        <div class="flex items-center justify-between mb-12 flex-wrap gap-4">
            <div>
                <h2 class="h-section anim-fade-up delay-100 text-ink-900">Kabar &amp; <span class="font-serif text-muted-600 italic font-normal">Pengumuman</span></h2>
            </div>
            <a href="{{ route('berita.index') }}" class="btn btn-kaca btn-sm anim-fade-left delay-200">
                Lihat Semua →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @php
                $beritaAnim = ['anim-fade-right', 'anim-fade-up', 'anim-fade-left'];
                $beritaDelay = [100, 200, 300];
            @endphp
            @foreach($beritaTerbaru as $index => $berita)
                <article class="kartu {{ $beritaAnim[$index % 3] }} delay-{{ $beritaDelay[$index % 3] }} overflow-hidden flex flex-col justify-between">
                    <div>
                        {{-- Gambar --}}
                        <div class="w-full h-[200px] overflow-hidden bg-surface-base border-b border-surface-border">
                            <img src="{{ $berita->gambar_url }}"
                                 alt="{{ $berita->judul }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover transition-transform duration-300 hover:scale-[1.03]">
                        </div>
                        <div class="p-6">
                            <div class="flex items-center gap-3 mb-3.5">
                                <span class="lencana lencana-biru text-[10px]">{{ $berita->label_kategori }}</span>
                                <time datetime="{{ $berita->dipublikasikan_pada?->toDateString() }}"
                                      class="text-xs text-muted-600">
                                    {{ format_tanggal_pendek($berita->dipublikasikan_pada) }}
                                </time>
                            </div>
                            <h3 class="text-[17px] font-semibold text-ink-900 leading-snug mb-3">
                                <a href="{{ route('berita.tampil', $berita->slug) }}"
                                   class="hover:text-muted-600 transition-colors">
                                    {{ $berita->judul }}
                                </a>
                            </h3>
                            <p class="text-sm text-muted-600 leading-relaxed mb-5">
                                {{ $berita->ringkasan_otomatis }}
                            </p>
                        </div>
                    </div>
                    <div class="px-6 pb-6 pt-0">
                        <a href="{{ route('berita.tampil', $berita->slug) }}" class="text-sm font-semibold text-ink-900 inline-flex items-center gap-1 hover:gap-2 transition-all">
                            Baca Selengkapnya →
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ================================================================
     GALERI FOTO KEGIATAN
     ================================================================ --}}
@if(isset($fotoGaleri) && $fotoGaleri->count() > 0)
<section class="py-24 border-b border-surface-border bg-surface-subtle" id="galeri" aria-label="Galeri Foto Kegiatan">
    <div class="wadah">
        <div class="flex items-center justify-between mb-12 flex-wrap gap-4">
            <div>
                <h2 class="h-section anim-fade-up text-ink-900">Galeri Foto <span class="font-serif text-muted-600 italic font-normal">Kegiatan</span></h2>
                <p class="text-xs sm:text-sm text-muted-600 mt-1">Dokumentasi momen pembelajaran dan event seru di PKBM kami.</p>
            </div>
            <a href="{{ route('galeri.index') }}" class="btn btn-kaca btn-sm anim-fade-left">
                Lihat Semua Galeri Foto →
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($fotoGaleri->take(4) as $foto)
                <a href="{{ route('galeri.index') }}" class="group kartu overflow-hidden flex flex-col justify-between hover:-translate-y-1 transition-all">
                    <div class="relative w-full aspect-[4/3] overflow-hidden bg-slate-900">
                        <img src="{{ $foto->gambar_url }}" alt="{{ $foto->judul }}" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent"></div>
                        <span class="absolute top-3 left-3 lencana bg-navy-950/80 text-white text-[10px]">
                            {{ $foto->kategori ?? 'Kegiatan' }}
                        </span>
                    </div>
                    <div class="p-4 bg-white">
                        <h3 class="text-xs sm:text-sm font-bold text-ink-900 line-clamp-1 group-hover:text-gold-600 transition-colors">
                            {{ $foto->judul }}
                        </h3>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ================================================================
     FAQ SECTION
     ================================================================ --}}
@if($faqs->count() > 0)
<section class="py-24 border-b border-surface-border" id="faq" aria-label="Pertanyaan Umum">
    <div class="wadah">
        <div class="max-w-[42rem] mx-auto">
            {{-- Header --}}
            <div class="text-center mb-16">
                <h2 class="h-section anim-fade-up delay-100 text-ink-900">Pertanyaan <span class="font-serif text-muted-600 italic font-normal">Sering Diajukan</span></h2>
            </div>

            {{-- FAQ Items --}}
            <div class="flex flex-col stagger-children" data-tab-group="faq-main">
                @foreach($faqs as $index => $faq)
                    <div class="border-b border-surface-border overflow-hidden" data-faq-item>
                        <button data-faq-tombol
                                class="w-full py-6 bg-transparent cursor-pointer flex items-center justify-between gap-4 text-left border-none focus:outline-none"
                                aria-expanded="false">
                            <span class="text-[15px] font-semibold text-ink-900 leading-snug">
                                {{ $faq->pertanyaan }}
                            </span>
                            <svg data-faq-chevron xmlns="http://www.w3.org/2000/svg" class="w-4.5 h-4.5 shrink-0 text-muted-400 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>
                        <div data-faq-jawaban class="max-h-0 overflow-hidden">
                            <div class="pb-6 pt-1">
                                <p class="text-[15px] text-muted-600 leading-relaxed">
                                    {{ $faq->jawaban }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- CTA After FAQ --}}
            <div class="text-center mt-14 anim-scale-in delay-200">
                <p class="text-muted-600 mb-5 text-[15px]">
                    Masih ada pertanyaan? Tim kami siap membantu Anda.
                </p>
                <a href="{{ route('kontak') }}" class="btn btn-primer btn-lg">
                    Tanyakan Sekarang
                    <span class="btn-icon-trail" aria-hidden="true">↗</span>
                </a>
            </div>
        </div>
    </div>
</section>
@endif

{{-- ================================================================
     CTA SECTION — Tricolor Brand Close
     ================================================================ --}}
<section class="py-24 relative overflow-hidden" aria-label="Ajakan Daftar">
    {{-- Elegant deep navy brand gradient backdrop --}}
    <div class="absolute inset-0" style="background: linear-gradient(135deg, #1B3A78 0%, #0d2045 100%); opacity: 0.98;"></div>
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_70%_50%,rgba(255,255,255,0.06)_0%,transparent_60%)] pointer-events-none"></div>
    {{-- Elegant soft glowing backdrop blobs --}}
    <div data-parallax="0.05" class="absolute top-10 left-[15%] w-72 h-72 rounded-full bg-white/[0.03] blur-2xl pointer-events-none"></div>
    <div data-parallax="-0.08" class="absolute bottom-10 right-[12%] w-96 h-96 rounded-full bg-white/[0.03] blur-3xl pointer-events-none"></div>
    <div class="wadah relative z-10">
        <div class="py-16 px-8 text-center">
            <div class="relative z-2">
                <h2 class="h-section anim-fade-up delay-100 text-white mb-5 font-extrabold leading-tight" style="letter-spacing:-0.025em;">
                    Mulai Perjalanan Belajar Anda<br>
                    <span class="font-serif font-normal tracking-tight" style="color:rgba(255,255,255,0.7);">Hari Ini Juga</span>
                </h2>
                <p class="anim-fade-up delay-200 mx-auto mb-10 text-[15px] leading-relaxed" style="color:rgba(255,255,255,0.75); max-width:32rem;">
                    Konsultasi gratis dengan tim kami. Kami akan membantu Anda memilih program yang tepat dan menjelaskan alur pendaftaran lengkap.
                </p>
                <div class="flex gap-4 justify-center flex-wrap stagger-children delay-300">
                    <a href="https://api.whatsapp.com/send?phone={{ setting('wa_admin_phone', '6281234567890') }}&text={{ urlencode(setting('wa_message_template', 'Halo Admin PKBM, saya ingin mendaftar program pendidikan.')) }}"
                       target="_blank" rel="noopener noreferrer"
                       class="btn btn-xl" style="background:#F5A017; color:#fff; border-color:#F5A017; box-shadow: 0 8px 24px rgba(245,160,23,0.35);">
                        Hubungi via WhatsApp
                        <span class="btn-icon-trail" aria-hidden="true">↗</span>
                    </a>
                    <a href="{{ route('kontak') }}"
                       class="btn btn-xl" style="background:rgba(255,255,255,0.12); color:#fff; border-color:rgba(255,255,255,0.25);">
                        Isi Formulir Online
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
