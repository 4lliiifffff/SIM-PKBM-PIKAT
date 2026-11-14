@extends('layouts.publik')

@section('judul', setting('nama_lembaga', 'PKBM Pintar Berbakat') . ' - Pendidikan Kesetaraan Paket A, Paket B, dan Paket C')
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
            1 => 'https://ix-marketing.imgix.net/case-study_tile_rew.png?auto=format,compress&w=1946',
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
                    'deskripsi' => $deskripsi ?: ($i === 1 ? setting('hero_subjudul', 'Program Pendidikan Kesetaraan Paket A, Paket B, dan Paket C tersedia untuk semua usia.') : 'Pusat Kegiatan Belajar Masyarakat terakreditasi resmi nasional.'),
                    'link' => null,
                ];
            }
        }

        if (empty($slides)) {
            for($i = 1; $i <= 3; $i++) {
                $slides[] = [
                    'gambar' => $defaultImages[$i],
                    'judul' => $i === 1 ? setting('hero_judul', 'Raih Ijazah Kesetaraan, Buka Pintu Masa Depan') : ($i === 2 ? 'Waktu Belajar Fleksibel, Bisa Sambil Kerja' : 'Pendidikan Berkualitas, Terjangkau & Resmi'),
                    'deskripsi' => $i === 1 ? setting('hero_subjudul', 'Program Paket A, Paket B, dan Paket C tersedia untuk semua usia.') : ($i === 2 ? 'Sistem belajar mandiri dan tutorial terpadu untuk murid produktif.' : 'Membantu Anda mendapatkan ijazah negara resmi yang diakui secara nasional.'),
                    'link' => null,
                ];
            }
        }
    }
@endphp

{{-- ================================================================
     HERO SLIDESHOW SECTION
     ================================================================ --}}
<section class="hero-banner-publik border-b border-navy-100 touch-pan-y relative overflow-hidden select-none" 
         style="height: calc(100vh - var(--navbar-h)); height: calc(100svh - var(--navbar-h)); height: calc(100dvh - var(--navbar-h));"
         x-data="{
             slideAktif: 0,
             total: {{ count($slides) }},
             timer: null,
             touchStartX: 0,
             touchStartY: 0,
             touchEndX: 0,
             touchEndY: 0,
             lanjut() { 
                 this.slideAktif = (this.slideAktif + 1) % this.total;
                 this.resetTimer();
             },
             kembali() { 
                 this.slideAktif = (this.slideAktif - 1 + this.total) % this.total;
                 this.resetTimer();
             },
             pindahSlide(i) {
                 this.slideAktif = i;
                 this.resetTimer();
             },
             mulaiTimer() { 
                 if (this.total > 1) {
                     this.timer = setInterval(() => {
                         this.slideAktif = (this.slideAktif + 1) % this.total;
                     }, 6500); 
                 }
             },
             resetTimer() {
                 if (this.timer) {
                     clearInterval(this.timer);
                     this.mulaiTimer();
                 }
             },
             handleTouchStart(e) {
                 if (!e.changedTouches || e.changedTouches.length === 0) return;
                 this.touchStartX = e.changedTouches[0].clientX;
                 this.touchStartY = e.changedTouches[0].clientY;
             },
             handleTouchEnd(e) {
                 if (!e.changedTouches || e.changedTouches.length === 0) return;
                 this.touchEndX = e.changedTouches[0].clientX;
                 this.touchEndY = e.changedTouches[0].clientY;
                 this.handleSwipe();
             },
             handleSwipe() {
                 const selisihX = this.touchStartX - this.touchEndX;
                 const selisihY = this.touchStartY - this.touchEndY;
                 if (Math.abs(selisihX) > 40 && Math.abs(selisihX) > Math.abs(selisihY)) {
                     if (selisihX > 0) {
                         this.lanjut();
                     } else {
                         this.kembali();
                     }
                 }
             }
         }" 
         x-init="mulaiTimer()" 
         @touchstart.passive="handleTouchStart($event)"
         @touchend.passive="handleTouchEnd($event)"
         id="beranda" 
         aria-label="Bagian Utama">
    
    {{-- Container slider --}}
    <div class="h-full flex transition-transform duration-700 ease-in-out"
         :style="'width: ' + (total * 100) + '%; transform: translateX(-' + (slideAktif * (100 / total)) + '%)'">
         
         @foreach($slides as $slide)
             <div class="h-full relative flex-shrink-0" :style="'width: ' + (100 / total) + '%'">
                 {{-- Gambar Background (Opacity Rendah) --}}
                 <img src="{{ $slide['gambar'] }}" alt="{{ $slide['judul'] }}"
                      class="absolute inset-0 h-full w-full object-cover object-center opacity-30 select-none pointer-events-none" 
                      loading="eager" fetchpriority="high" decoding="async">
                 
                 {{-- Gradient Overlay Gelap (Premium Navy-Black) --}}
                 <div class="absolute inset-0 bg-gradient-to-b from-slate-950/85 via-navy-950/65 to-slate-950/95 z-1 pointer-events-none"></div>

                 {{-- Konten Utama Banner --}}
                 <div class="absolute inset-0 flex items-center justify-center z-10 px-12 sm:px-16 md:px-20 lg:px-24 py-6 sm:py-8 pointer-events-none">
                     <div class="max-w-4xl text-center flex flex-col items-center w-full pointer-events-auto">
                         
                         {{-- Judul Banner --}}
                         <h1 class="text-2xl sm:text-4xl md:text-5xl lg:text-5xl font-extrabold text-white leading-tight tracking-tight mb-3 sm:mb-4 md:mb-5 drop-shadow-md">
                             <span>{{ Str::before($slide['judul'], ',') }}</span>
                             @if(Str::contains($slide['judul'], ','))
                                 <br>
                                 <span class="font-serif text-gold-500 italic font-normal tracking-normal">{{ Str::after($slide['judul'], ',') }}</span>
                             @endif
                         </h1>

                         {{-- Deskripsi Banner --}}
                         <p class="text-xs sm:text-base lg:text-lg text-slate-200 mb-6 sm:mb-8 max-w-2xl leading-relaxed drop-shadow-sm line-clamp-3 sm:line-clamp-none">
                             {{ $slide['deskripsi'] }}
                         </p>

                         {{-- CTA Buttons --}}
                         <div class="flex flex-col sm:flex-row flex-wrap gap-2.5 sm:gap-3.5 justify-center w-full sm:w-auto px-2 sm:px-0">
                             @php
                                 $waPhone   = setting('wa_admin_phone', '6281234567890');
                                 $waMessage = urlencode(setting('wa_message_template', 'Halo Admin PKBM Pintar Berbakat, saya ingin berkonsultasi mengenai program pendidikan.'));
                             @endphp
                             <a href="https://api.whatsapp.com/send?phone={{ $waPhone }}&text={{ $waMessage }}"
                                target="_blank" rel="noopener noreferrer"
                                class="btn btn-merah btn-xl shadow-lg active:scale-95 transition-transform w-full sm:w-auto justify-center min-h-[44px]"
                                id="hero-cta-wa">
                                 {{ setting('hero_teks_cta', 'Konsultasi Gratis via WA') }}
                                 <span class="btn-icon-trail" aria-hidden="true">↗</span>
                             </a>
                             <a href="{{ route('program.index') }}" class="btn btn-kaca btn-xl border border-white/20 text-white hover:bg-white/10 active:scale-95 transition-transform w-full sm:w-auto justify-center min-h-[44px]">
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
            <button @click.stop="kembali()"
                    class="absolute left-1.5 sm:left-4 top-1/2 -translate-y-1/2 z-20 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-slate-950/40 hover:bg-slate-950/70 border border-white/20 text-white flex items-center justify-center transition-all duration-200 active:scale-90 cursor-pointer shadow-md select-none"
                    aria-label="Slide sebelumnya">
                <x-komponen.ikon nama="chevron-left" kelas="w-4 h-4 sm:w-5 sm:h-5" />
            </button>
            <button @click.stop="lanjut()"
                    class="absolute right-1.5 sm:right-4 top-1/2 -translate-y-1/2 z-20 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-slate-950/40 hover:bg-slate-950/70 border border-white/20 text-white flex items-center justify-center transition-all duration-200 active:scale-90 cursor-pointer shadow-md select-none"
                    aria-label="Slide berikutnya">
                <x-komponen.ikon nama="chevron-right" kelas="w-4 h-4 sm:w-5 sm:h-5" />
            </button>
        </div>
    </template>

    {{-- Bullet Dots Indicator --}}
    <template x-if="total > 1">
        <div class="absolute bottom-4 sm:bottom-6 left-0 right-0 flex justify-center gap-2 z-20">
            <template x-for="i in total" :key="i">
                <button @click.stop="pindahSlide(i - 1)" 
                        class="h-2 rounded-full transition-all duration-300 cursor-pointer"
                        :class="slideAktif === i - 1 ? 'w-8 bg-gold-500' : 'w-2.5 bg-white/40'"
                        :aria-label="'Pindah ke slide ' + i">
                </button>
            </template>
        </div>
    </template>
</section>

{{-- ================================================================
     PROGRAM PENDIDIKAN - DYNAMIC ADAPTIVE GRID
     ================================================================ --}}
@if($programPendidikan->count() > 0)
<section class="py-14 sm:py-20 md:py-24 border-b border-surface-border" id="program" aria-label="Program Pendidikan">
    <div class="wadah">
        {{-- Header --}}
        <div class="text-center mb-16">
            <h2 class="h-section anim-fade-up delay-100 text-ink-900">
                Pilih Program <span class="font-serif text-muted-600 italic font-normal">Sesuai Kebutuhan</span> Anda
            </h2>
            <p class="anim-fade-up delay-200 text-muted-600 max-w-[32rem] mx-auto mt-4 text-sm leading-relaxed">
                Jalur pendidikan fleksibel dan resmi yang dirancang untuk memenuhi beragam kebutuhan masyarakat melalui program pendidikan kesetaraan resmi berstandar nasional.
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

            $programIconNames = ['book', 'academic', 'newspaper', 'shield'];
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
                <article class="{{ $span }} {{ $anim }} delay-{{ $delay }} kartu p-5 sm:p-7 md:p-9 flex flex-col gap-5 justify-between h-full">
                    {{-- Icon & Status --}}
                    <div class="flex items-start justify-between gap-4">
                        <div class="w-10 h-10 rounded-lg {{ $ikonKelas[$index % 4] }} flex items-center justify-center shrink-0">
                            <x-komponen.ikon :nama="$programIconNames[$index % 4]" kelas="w-5 h-5" />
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
                       class="btn btn-kaca btn-sm w-full sm:w-auto justify-center sm:self-start">
                        Pelajari Selengkapnya →
                    </a>
                </article>
            @endforeach
        </div>

        {{-- View All --}}
        <div class="text-center mt-14 anim-bounce delay-300">
            <a href="{{ route('program.index') }}" class="btn btn-hantu btn-lg w-full sm:w-auto justify-center">
                Lihat Semua Program →
            </a>
        </div>
    </div>
</section>
@endif

{{-- ================================================================
     KEUNGGULAN / FITUR
     ================================================================ --}}
<section class="py-14 sm:py-20 md:py-24 border-b border-surface-border" id="keunggulan" aria-label="Keunggulan PKBM">
    <div class="wadah">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-16 items-center">
            {{-- Left: Text --}}
            <div class="animasi-masuk-kiri">
                <h2 class="h-section mb-6 text-ink-900">
                    Pendidikan yang <span class="font-serif text-muted-600 italic font-normal">Nyata & Terukur</span>
                </h2>
                <p class="text-muted-600 leading-relaxed mb-10 text-[15px]">
                    Kami bukan sekadar lembaga pendidikan. Kami adalah mitra perjalanan belajar Anda, didukung metodologi terarah, tutor berpengalaman, dan sistem manajemen digital yang transparan.
                </p>

                    {{-- Feature List --}}
                    <div class="flex flex-col gap-5 stagger-children">
                        @php
                            $fitur = [
                                ['ikon' => 'check', 'judul' => 'Kurikulum Terstandar', 'uraian' => 'Mengikuti standar Kemendikbudristek dengan adaptasi kebutuhan lokal.'],
                                ['ikon' => 'card', 'judul' => 'Portal Digital Murid',  'uraian' => 'Akses e-Raport, Kartu Pelajar Digital, dan riwayat akademik dari mana saja.'],
                                ['ikon' => 'location', 'judul' => 'Layanan WNI Luar Negeri', 'uraian' => 'Kelas online khusus untuk TKI/TKW dan diaspora di seluruh dunia.'],
                                ['ikon' => 'academic', 'judul' => 'Ijazah Diakui Nasional', 'uraian' => 'Ijazah Paket C dapat digunakan masuk PTN melalui SNBP dan SNBT.'],
                            ];
                        @endphp

                        @foreach($fitur as $i => $f)
                            <div class="flex gap-4 items-start">
                                @php
                                    $fiturKelas = ['ikon-navy', 'ikon-jingga', 'ikon-navy', 'ikon-jingga'];
                                @endphp
                                <div class="w-9 h-9 rounded-lg {{ $fiturKelas[$i % 4] }} flex items-center justify-center shrink-0">
                                    <x-komponen.ikon :nama="$f['ikon']" kelas="w-4.5 h-4.5" />
                                </div>
                                <div>
                                    <p class="font-semibold text-ink-900 mb-1 text-[15px]">{{ $f['judul'] }}</p>
                                    <p class="text-muted-600 text-sm leading-relaxed">{{ $f['uraian'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
            </div>

            {{-- Right: Visual Card (Pilar Kelembagaan Faktual & Aktual) --}}
            <div class="animasi-masuk-kanan">
                <div class="kartu p-6 sm:p-8 md:p-10 bg-white border border-surface-border rounded-2xl shadow-sm">
                    <div class="text-center mb-6">
                        <div class="w-14 h-14 mx-auto mb-3.5 rounded-2xl bg-navy-50 border border-navy-100 flex items-center justify-center text-navy-800 shadow-2xs">
                            <x-komponen.ikon nama="shield" kelas="w-7 h-7 text-navy-800" />
                        </div>
                        <h3 class="text-lg font-bold text-ink-900">Pendidikan Kesetaraan Berstandar Nasional</h3>
                        <p class="text-xs text-muted-600 mt-1 max-w-xs mx-auto leading-relaxed">
                            Penyelenggaraan resmi program Paket A, Paket B, dan Paket C di bawah binaan Dinas Pendidikan Kota Bandung.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div class="p-4 bg-surface-base border border-surface-border rounded-xl">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-navy-800 block mb-1">Regulasi Resmi</span>
                            <div class="text-xs font-bold text-ink-900">Kurikulum Merdeka</div>
                            <p class="text-[11px] text-muted-600 mt-0.5 leading-relaxed">Permendikbudristek No. 12 Tahun 2024 (Fase A s.d. Fase F).</p>
                        </div>
                        <div class="p-4 bg-surface-base border border-surface-border rounded-xl">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-navy-800 block mb-1">Ijazah Resmi</span>
                            <div class="text-xs font-bold text-ink-900">Hak Kesetaraan Penuh</div>
                            <p class="text-[11px] text-muted-600 mt-0.5 leading-relaxed">Diterbitkan resmi oleh negara untuk studi kuliah atau karir kerja.</p>
                        </div>
                        <div class="p-4 bg-surface-base border border-surface-border rounded-xl">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-navy-800 block mb-1">Integritas Data</span>
                            <div class="text-xs font-bold text-ink-900">Buku Induk Register</div>
                            <p class="text-[11px] text-muted-600 mt-0.5 leading-relaxed">Standar Kemendikbudristek Bagian A s.d. L dengan NISN terverifikasi.</p>
                        </div>
                        <div class="p-4 bg-surface-base border border-surface-border rounded-xl">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-navy-800 block mb-1">Moda Belajar</span>
                            <div class="text-xs font-bold text-ink-900">Fleksibel & Adaptif</div>
                            <p class="text-[11px] text-muted-600 mt-0.5 leading-relaxed">Tutorial tatap muka dan daring bagi murid lokal maupun luar negeri.</p>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-surface-border flex items-center justify-between text-xs text-muted-600">
                        <span class="inline-flex items-center gap-1.5 font-medium text-emerald-700">
                            <x-komponen.ikon nama="check" kelas="w-4 h-4 text-emerald-600 flex-shrink-0" />
                            Terdaftar Resmi Dapodik
                        </span>
                        <a href="{{ route('pmb.daftar') }}" class="font-bold text-navy-800 hover:underline inline-flex items-center gap-1">
                            Daftar PMB Online →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================================================================
     VISI, MISI & TUJUAN LEMBAGA SECTION
     ================================================================ --}}
<section class="py-14 sm:py-20 md:py-24 border-b border-surface-border bg-surface-subtle" id="visi-misi" aria-label="Visi dan Misi Lembaga">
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
            <div class="kartu p-5 sm:p-8 flex flex-col justify-between h-full border-t-4 border-t-navy-800">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-navy-50 text-navy-800 flex items-center justify-center mb-6">
                        <x-komponen.ikon nama="eye" kelas="w-6 h-6" />
                    </div>
                    <span class="text-[10px] font-bold text-muted-400 uppercase tracking-widest block mb-1">Arah Masa Depan</span>
                    <h3 class="h-card text-ink-900 mb-4">Visi Lembaga</h3>
                    <p class="text-muted-600 text-sm leading-relaxed font-medium">
                        {{ setting('visi', 'Menjadi pusat kegiatan belajar masyarakat yang unggul, adaptif, berkarakter, dan berdaya saing melalui pendidikan kesetaraan berbasis teknologi.') }}
                    </p>
                </div>
            </div>

            {{-- Kartu Misi --}}
            <div class="kartu p-5 sm:p-8 flex flex-col justify-between h-full border-t-4 border-t-gold-500">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-gold-600 flex items-center justify-center mb-6">
                        <x-komponen.ikon nama="book" kelas="w-6 h-6" />
                    </div>
                    <span class="text-[10px] font-bold text-muted-400 uppercase tracking-widest block mb-1">Langkah Strategis</span>
                    <h3 class="h-card text-ink-900 mb-4">Misi Lembaga</h3>
                    <div class="text-muted-600 text-sm leading-relaxed space-y-2 font-medium">
                        {!! nl2br(e(setting('misi', "1. Menyelenggarakan pendidikan kesetaraan Paket A, Paket B, dan Paket C yang bermutu dan fleksibel.\n2. Mengembangkan keterampilan kemandirian dan kewirausahaan yang relevan dengan kebutuhan murid.\n3. Menerapkan digitalisasi manajemen dan pembelajaran inklusif bagi seluruh lapisan masyarakat."))) !!}
                    </div>
                </div>
            </div>

            {{-- Kartu Tujuan --}}
            <div class="kartu p-5 sm:p-8 flex flex-col justify-between h-full border-t-4 border-t-emerald-600">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-6">
                        <x-komponen.ikon nama="shield" kelas="w-6 h-6" />
                    </div>
                    <span class="text-[10px] font-bold text-muted-400 uppercase tracking-widest block mb-1">Capaian Lembaga</span>
                    <h3 class="h-card text-ink-900 mb-4">Tujuan Pendidikan</h3>
                    <p class="text-muted-600 text-sm leading-relaxed font-medium">
                        {{ setting('tujuan_lembaga', 'Mewujudkan layanan pendidikan nonformal yang berkualitas, inklusif, dan berorientasi pada kemandirian wirausaha serta keberlanjutan masa depan murid.') }}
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
<section class="py-14 sm:py-20 md:py-24 border-b border-surface-border" id="berita" aria-label="Berita Terbaru">
    <div class="wadah">
        <div class="flex items-center justify-between mb-12 flex-wrap gap-4">
            <div>
                <h2 class="h-section anim-fade-up delay-100 text-ink-900">Kabar &amp; <span class="font-serif text-muted-600 italic font-normal">Pengumuman</span></h2>
            </div>
            <a href="{{ route('berita.index') }}" class="btn btn-kaca btn-sm anim-fade-left delay-200 w-full sm:w-auto justify-center">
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
                        <div class="p-4 sm:p-6">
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
<section class="py-14 sm:py-20 md:py-24 border-b border-surface-border bg-surface-subtle" id="galeri" aria-label="Galeri Foto Kegiatan">
    <div class="wadah">
        <div class="flex items-center justify-between mb-12 flex-wrap gap-4">
            <div>
                <h2 class="h-section anim-fade-up text-ink-900">Galeri Foto <span class="font-serif text-muted-600 italic font-normal">Kegiatan</span></h2>
                <p class="text-xs sm:text-sm text-muted-600 mt-1">Dokumentasi momen pembelajaran dan event seru di PKBM kami.</p>
            </div>
            <a href="{{ route('galeri.index') }}" class="btn btn-kaca btn-sm anim-fade-left w-full sm:w-auto justify-center">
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
<section class="py-14 sm:py-20 md:py-24 border-b border-surface-border" id="faq" aria-label="Pertanyaan Umum">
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
                                class="w-full py-4 sm:py-6 bg-transparent cursor-pointer flex items-center justify-between gap-3 sm:gap-4 text-left border-none focus:outline-none"
                                aria-expanded="false">
                            <span class="text-[15px] font-semibold text-ink-900 leading-snug">
                                {{ $faq->pertanyaan }}
                            </span>
                            <span data-faq-chevron class="w-4.5 h-4.5 shrink-0 text-muted-400 transition-transform duration-300 inline-flex items-center justify-center" aria-hidden="true">
                                <x-komponen.ikon nama="chevron-down" kelas="w-4.5 h-4.5" />
                            </span>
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
                <a href="{{ route('kontak') }}" class="btn btn-primer btn-lg w-full sm:w-auto justify-center">
                    Tanyakan Sekarang
                    <span class="btn-icon-trail" aria-hidden="true">↗</span>
                </a>
            </div>
        </div>
    </div>
</section>
@endif

{{-- ================================================================
     CTA SECTION - Tricolor Brand Close
     ================================================================ --}}
<section class="py-14 sm:py-20 md:py-24 relative overflow-hidden bg-[#0d2045]" aria-label="Ajakan Daftar">
    {{-- Elegant deep navy brand gradient backdrop --}}
    <div class="absolute inset-0" style="background: linear-gradient(135deg, #1B3A78 0%, #0d2045 100%);"></div>
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_70%_50%,rgba(255,255,255,0.06)_0%,transparent_60%)] pointer-events-none"></div>
    {{-- Elegant soft glowing backdrop blobs --}}
    <div data-parallax="0.05" class="absolute top-10 left-[15%] w-72 h-72 rounded-full bg-white/[0.03] blur-2xl pointer-events-none"></div>
    <div data-parallax="-0.08" class="absolute bottom-10 right-[12%] w-96 h-96 rounded-full bg-white/[0.03] blur-3xl pointer-events-none"></div>
    <div class="wadah relative z-10">
        <div class="py-10 px-4 sm:py-16 sm:px-8 text-center">
            <div class="relative z-2">
                <h2 class="h-section anim-fade-up delay-100 text-white mb-5 font-extrabold leading-tight" style="letter-spacing:-0.025em;">
                    Mulai Perjalanan Belajar Anda<br>
                    <span class="font-serif font-normal tracking-tight" style="color:rgba(255,255,255,0.7);">Hari Ini Juga</span>
                </h2>
                <p class="anim-fade-up delay-200 mx-auto mb-10 text-[15px] leading-relaxed" style="color:rgba(255,255,255,0.75); max-width:32rem;">
                    Konsultasi gratis dengan tim kami. Kami akan membantu Anda memilih program yang tepat dan menjelaskan alur pendaftaran lengkap.
                </p>
                <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center w-full sm:w-auto stagger-children delay-300">
                    <a href="https://api.whatsapp.com/send?phone={{ setting('wa_admin_phone', '6281234567890') }}&text={{ urlencode(setting('wa_message_template', 'Halo Admin PKBM, saya ingin mendaftar program pendidikan.')) }}"
                       target="_blank" rel="noopener noreferrer"
                       class="btn btn-xl w-full sm:w-auto justify-center" style="background:#F5A017; color:#fff; border-color:#F5A017; box-shadow: 0 8px 24px rgba(245,160,23,0.35);">
                        Hubungi via WhatsApp
                        <span class="btn-icon-trail" aria-hidden="true">↗</span>
                    </a>
                    <a href="{{ route('kontak') }}"
                       class="btn btn-xl w-full sm:w-auto justify-center" style="background:rgba(255,255,255,0.12); color:#fff; border-color:rgba(255,255,255,0.25);">
                        Isi Formulir Online
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
