@extends('layouts.publik')

@section('judul', setting('nama_lembaga', 'PKBM Pintar Berbakat') . ' — Pendidikan Kesetaraan Paket A, B, C & Vokasi')
@section('deskripsi', setting('deskripsi_singkat', 'Pusat Kegiatan Belajar Masyarakat yang berkomitmen menghadirkan pendidikan berkualitas, inklusif, dan terjangkau.'))

@section('konten')

{{-- ================================================================
     HERO SECTION
     ================================================================ --}}
<section class="hero" id="beranda" aria-label="Bagian Utama">
    {{-- Orb Decorations --}}
    <div class="orb orb-biru"    aria-hidden="true"></div>
    <div class="orb orb-emerald" aria-hidden="true"></div>
    <div class="orb orb-ungu"    aria-hidden="true"></div>

    <div class="wadah-sempit" style="position:relative; z-index:2;">
        {{-- Eyebrow --}}
        <div class="aniamsi-masuk" style="margin-bottom:1.5rem;">
            <span class="eyebrow">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                Resmi & Terakreditasi Kemendikbudristek
            </span>
        </div>

        {{-- Headline --}}
        <h1 class="h-display aniamsi-masuk delay-100" style="margin-bottom:1.5rem; text-align:center;">
            <span style="color:var(--text-primary);">{{ Str::before(setting('hero_judul', 'Raih Ijazah Kesetaraan,'), ',') }},</span><br>
            <span class="gradient-text-biru font-serif" style="font-style:italic; font-weight:400;">{{ Str::after(setting('hero_judul', 'Raih Ijazah Kesetaraan, Buka Pintu Masa Depan'), ', ') }}</span>
        </h1>

        {{-- Sub-headline --}}
        <p class="aniamsi-masuk delay-200" style="font-size:1.125rem; color:var(--text-secondary); line-height:1.7; text-align:center; max-width:40rem; margin:0 auto 2.5rem;">
            {{ setting('hero_subjudul', 'Program Paket A, B, C, dan Kursus Vokasi tersedia untuk semua usia. Daftar sekarang dan mulai perjalanan belajar Anda bersama kami.') }}
        </p>

        {{-- CTA Buttons --}}
        <div class="aniamsi-masuk delay-300" style="display:flex; gap:1rem; justify-content:center; flex-wrap:wrap;">
            @php
                $waPhone   = setting('wa_admin_phone', '6281234567890');
                $waMessage = urlencode(setting('wa_message_template', 'Halo, saya ingin berkonsultasi tentang program pendidikan PKBM Pintar Berbakat.'));
            @endphp
            <a href="https://api.whatsapp.com/send?phone={{ $waPhone }}&text={{ $waMessage }}"
               target="_blank" rel="noopener noreferrer"
               class="btn btn-primer btn-xl"
               id="hero-cta-wa">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.116.553 4.104 1.523 5.825L0 24l6.335-1.652A11.954 11.954 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-1.893 0-3.668-.516-5.194-1.416l-.372-.22-3.854 1.006 1.03-3.745-.243-.386A9.937 9.937 0 0 1 2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/></svg>
                {{ setting('hero_teks_cta', 'Konsultasi Gratis via WA') }}
                <span class="btn-icon-trail" aria-hidden="true">↗</span>
            </a>
            <a href="{{ route('program.index') }}" class="btn btn-kaca btn-xl">
                {{ setting('hero_teks_cta2', 'Pelajari Program Kami') }}
            </a>
        </div>

        {{-- Trust Badges --}}
        <div class="aniamsi-masuk delay-400" style="display:flex; gap:1.5rem; justify-content:center; flex-wrap:wrap; margin-top:3rem;">
            <div style="display:flex; align-items:center; gap:0.5rem; font-size:0.8125rem; color:var(--text-muted);">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="color:var(--text-emerald);"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> Ijazah Diakui Nasional
            </div>
            <div style="display:flex; align-items:center; gap:0.5rem; font-size:0.8125rem; color:var(--text-muted);">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="color:var(--text-emerald);"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> Jadwal Fleksibel
            </div>
            <div style="display:flex; align-items:center; gap:0.5rem; font-size:0.8125rem; color:var(--text-muted);">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="color:var(--text-emerald);"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> Bisa Sambil Bekerja
            </div>
            <div style="display:flex; align-items:center; gap:0.5rem; font-size:0.8125rem; color:var(--text-muted);">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="color:var(--text-emerald);"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> Layanan WNI Luar Negeri
            </div>
        </div>
    </div>

    {{-- Scroll Indicator --}}
    <div aria-hidden="true" style="position:absolute; bottom:2rem; left:50%; transform:translateX(-50%); display:flex; flex-direction:column; align-items:center; gap:0.5rem; opacity:0.4;">
        <span style="font-size:0.6875rem; letter-spacing:0.15em; text-transform:uppercase; color:var(--text-muted);">Gulir</span>
        <div style="width:1px; height:2.5rem; background:linear-gradient(to bottom, var(--text-muted), transparent);"></div>
    </div>
</section>

{{-- ================================================================
     STATISTIK SECTION
     ================================================================ --}}
<section class="seksi" aria-label="Statistik Lembaga">
    <div class="wadah">
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(160px, 1fr)); gap:1rem;">
            @php
                $statistik = [
                    ['angka' => 1500, 'suffix' => '+', 'label' => 'Lulusan', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0112 20.055a11.952 11.952 0 01-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>'],
                    ['angka' => 4,    'suffix' => '',  'label' => 'Program Pendidikan', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>'],
                    ['angka' => 15,   'suffix' => '+', 'label' => 'Tahun Pengalaman', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>'],
                    ['angka' => 98,   'suffix' => '%', 'label' => 'Tingkat Kelulusan', 'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>'],
                ];
            @endphp

            @foreach($statistik as $i => $stat)
                <div class="kartu-statistik aniamsi-masuk delay-{{ ($i+1)*100 }}" style="text-align:center; align-items:center;">
                    <div class="ikon-wrapper" style="margin:0 auto; background:rgba(59,130,246,0.08); color:var(--text-accent);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">{!! $stat['svg'] !!}</svg>
                    </div>
                    <div class="angka-besar gradient-text-biru"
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

<div class="pemisah wadah"></div>

{{-- ================================================================
     PROGRAM PENDIDIKAN — BENTO GRID
     ================================================================ --}}
<section class="seksi-lg" id="program" aria-label="Program Pendidikan">
    <div class="wadah">
        {{-- Header --}}
        <div style="text-align:center; margin-bottom:4rem;">
            <div class="aniamsi-masuk" style="margin-bottom:1rem;">
                <span class="eyebrow eyebrow-emerald">Program Kami</span>
            </div>
            <h2 class="h-section aniamsi-masuk delay-100">
                Pilih Program <span class="gradient-text-emerald font-serif" style="font-style:italic; font-weight:400;">Sesuai Kebutuhan</span> Anda
            </h2>
            <p class="aniamsi-masuk delay-200" style="color:var(--text-secondary); max-width:36rem; margin:1rem auto 0; font-size:1rem; line-height:1.7;">
                Empat jalur pendidikan yang dirancang untuk memenuhi beragam kebutuhan masyarakat, dari kesetaraan SD hingga pelatihan vokasi profesional.
            </p>
        </div>

        {{-- Bento Grid --}}
        <div class="grid-bento">
            @php
                $programIcons = [
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>',
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84 50.58 50.58 0 00-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342"/>',
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>',
                    '<path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l5.654-4.654m0 0l3.03-2.496c.385-.317.627-.74.767-1.208M9.833 9.833l5.877-5.877a2.652 2.652 0 013.75 3.75l-5.877 5.877"/>'
                ];
            @endphp

            @foreach($programPendidikan as $index => $program)
                @php
                    $spans = ['bento-besar', 'bento-kecil', 'bento-kecil', 'bento-besar'];
                    $warna = ['var(--color-biru-500)', 'var(--color-emerald-500)', 'var(--color-amber-500)', 'var(--color-rose-500)'];
                    $span  = $spans[$index % 4];
                    $warn  = $warna[$index % 4];
                @endphp
                <article class="{{ $span }} aniamsi-masuk delay-{{ ($index+1)*150 }}">
                    <div class="kartu-shell" style="height:100%;">
                        <div class="kartu-inti" style="height:100%; padding:2rem; display:flex; flex-direction:column; gap:1.25rem;">
                            {{-- Icon / Badge --}}
                            <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:1rem;">
                                <div style="width:3rem; height:3rem; border-radius:1rem; background:{{ $warn }}18; border:1px solid {{ $warn }}30; display:flex; align-items:center; justify-content:center; color:{{ $warn }}; flex-shrink:0;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">{!! $programIcons[$index % 4] !!}</svg>
                                </div>
                                <span class="lencana lencana-emerald" style="font-size:0.6875rem;">
                                    {{ $program->is_aktif ? 'Buka Pendaftaran' : 'Segera Hadir' }}
                                </span>
                            </div>

                            {{-- Content --}}
                            <div style="flex:1;">
                                <h3 class="h-card" style="margin-bottom:0.5rem; color:var(--text-primary);">
                                    {{ $program->judul }}
                                </h3>
                                <p style="color:var(--text-secondary); font-size:0.9375rem; line-height:1.6;">
                                    {{ $program->deskripsi_singkat }}
                                </p>
                            </div>

                            {{-- Persyaratan --}}
                            @if($span === 'bento-besar' && $program->syarat_json)
                                <ul style="display:flex; flex-direction:column; gap:0.375rem; margin-bottom:0.5rem;">
                                    @foreach(array_slice($program->syarat_json, 0, 3) as $syarat)
                                        <li style="display:flex; align-items:flex-start; gap:0.5rem; font-size:0.8125rem; color:var(--text-secondary);">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="color:{{ $warn }}; margin-top:0.1rem; flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                            {{ $syarat }}
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                            {{-- CTA --}}
                            <a href="{{ route('program.tampil', $program->slug) }}"
                               class="btn btn-kaca btn-sm"
                               style="align-self:flex-start;">
                                Pelajari Selengkapnya
                                <span class="btn-icon-trail" aria-hidden="true">→</span>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- View All --}}
        <div style="text-align:center; margin-top:3rem;" class="aniamsi-masuk">
            <a href="{{ route('program.index') }}" class="btn btn-hantu btn-lg">
                Lihat Semua Program
                <span class="btn-icon-trail" aria-hidden="true">→</span>
            </a>
        </div>
    </div>
</section>

<div class="pemisah wadah"></div>

{{-- ================================================================
     KEUNGGULAN / FITUR
     ================================================================ --}}
<section class="seksi-lg" id="keunggulan" aria-label="Keunggulan PKBM">
    <div class="wadah">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:5rem; align-items:center;">
            {{-- Left: Text --}}
            <div class="animasi-masuk-kiri">
                <div style="margin-bottom:1rem;">
                    <span class="eyebrow">Mengapa Kami</span>
                </div>
                <h2 class="h-section" style="margin-bottom:1.5rem;">
                    Pendidikan yang <span class="gradient-text-biru font-serif" style="font-style:italic; font-weight:400;">Nyata & Terukur</span>
                </h2>
                <p style="color:var(--text-secondary); line-height:1.8; margin-bottom:2rem;">
                    Kami bukan sekadar lembaga pendidikan. Kami adalah mitra perjalanan belajar Anda — dengan metodologi yang terbukti, pengajar berpengalaman, dan sistem manajemen digital yang transparan.
                </p>

                {{-- Feature List --}}
                <div style="display:flex; flex-direction:column; gap:1rem;">
                    @php
                        $fitur = [
                            ['svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>', 'judul' => 'Kurikulum Terstandar', 'uraian' => 'Mengikuti standar Kemendikbudristek dengan adaptasi kebutuhan lokal.'],
                            ['svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>', 'judul' => 'Portal Digital Siswa',  'uraian' => 'Akses e-Raport, Kartu Pelajar Digital, dan riwayat akademik dari mana saja.'],
                            ['svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/>', 'judul' => 'Layanan WNI Luar Negeri', 'uraian' => 'Kelas online khusus untuk TKI/TKW dan diaspora di seluruh dunia.'],
                            ['svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>', 'judul' => 'Ijazah Diakui Nasional', 'uraian' => 'Ijazah Paket C dapat digunakan masuk PTN melalui SNBP dan SNBT.'],
                        ];
                    @endphp

                    @foreach($fitur as $i => $f)
                        <div class="aniamsi-masuk delay-{{ $i*100 }}" style="display:flex; gap:1rem; align-items:flex-start;">
                            <div style="width:2.5rem; height:2.5rem; border-radius:0.75rem; background:rgba(59,130,246,0.1); border:1px solid rgba(59,130,246,0.2); color:var(--text-accent); display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">{!! $f['svg'] !!}</svg>
                            </div>
                            <div>
                                <p style="font-weight:600; color:var(--text-primary); margin-bottom:0.25rem; font-size:0.9375rem;">{{ $f['judul'] }}</p>
                                <p style="color:var(--text-secondary); font-size:0.875rem; line-height:1.6;">{{ $f['uraian'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Right: Visual Card --}}
            <div class="animasi-masuk-kanan">
                <div class="kartu-shell">
                    <div class="kartu-inti" style="padding:2.5rem;">
                        <div style="text-align:center; margin-bottom:2rem;">
                            <div style="width:4rem; height:4rem; margin:0 auto 1rem; border-radius:1rem; background:rgba(59,130,246,0.1); border:1px solid rgba(59,130,246,0.2); display:flex; align-items:center; justify-content:center; color:var(--text-accent);">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.504-1.125-1.125-1.125h-6.75a1.125 1.125 0 00-1.125 1.125v3.375m9 0h3m-15 0h-3m12-11.25a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <p class="eyebrow" style="margin:0 auto 0.75rem; display:inline-flex;">Pencapaian Kami</p>
                            <h3 class="h-card" style="color:var(--text-primary);">Dipercaya ribuan keluarga Indonesia</h3>
                        </div>

                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                            @php
                                $pencapaian = [
                                    ['angka' => '1.500+', 'label' => 'Lulusan Aktif'],
                                    ['angka' => '98%',    'label' => 'Tingkat Kelulusan'],
                                    ['angka' => '15+',    'label' => 'Tahun Beroperasi'],
                                    ['angka' => '12+',    'label' => 'Mitra Lembaga'],
                                ];
                            @endphp
                            @foreach($pencapaian as $p)
                                <div style="text-align:center; padding:1.25rem; background:rgba(59,130,246,0.05); border:1px solid rgba(59,130,246,0.1); border-radius:1rem;">
                                    <div style="font-size:1.625rem; font-weight:800; color:var(--text-accent); letter-spacing:-0.03em;">{{ $p['angka'] }}</div>
                                    <div style="font-size:0.75rem; color:var(--text-muted); margin-top:0.25rem; font-weight:500;">{{ $p['label'] }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="pemisah wadah"></div>

{{-- ================================================================
     BERITA TERBARU
     ================================================================ --}}
@if($beritaTerbaru->count() > 0)
<section class="seksi" id="berita" aria-label="Berita Terbaru">
    <div class="wadah">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:3rem; flex-wrap:wrap; gap:1rem;">
            <div>
                <span class="eyebrow aniamsi-masuk" style="margin-bottom:0.75rem;">Berita & Pengumuman</span>
                <h2 class="h-section aniamsi-masuk delay-100">Kabar & <span class="gradient-text-biru font-serif" style="font-style:italic; font-weight:400;">Pengumuman</span></h2>
            </div>
            <a href="{{ route('berita.index') }}" class="btn btn-kaca btn-sm aniamsi-masuk delay-200">
                Lihat Semua →
            </a>
        </div>

        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(300px, 1fr)); gap:1.5rem;">
            @foreach($beritaTerbaru as $index => $berita)
                <article class="kartu aniamsi-masuk delay-{{ ($index+1)*150 }}" style="overflow:hidden;">
                    {{-- Gambar --}}
                    <div style="width:100%; height:200px; overflow:hidden; background:rgba(59,130,246,0.05);">
                        <img src="{{ $berita->gambar_url }}"
                             alt="{{ $berita->judul }}"
                             loading="lazy"
                             style="width:100%; height:100%; object-fit:cover; transition:transform 600ms cubic-bezier(0.32,0.72,0,1);"
                             onmouseover="this.style.transform='scale(1.05)'"
                             onmouseout="this.style.transform='scale(1)'">
                    </div>
                    <div style="padding:1.5rem;">
                        <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:0.875rem;">
                            <span class="lencana lencana-biru" style="font-size:0.6875rem;">{{ $berita->label_kategori }}</span>
                            <time datetime="{{ $berita->dipublikasikan_pada?->toDateString() }}"
                                  style="font-size:0.75rem; color:var(--text-muted);">
                                {{ format_tanggal_pendek($berita->dipublikasikan_pada) }}
                            </time>
                        </div>
                        <h3 style="font-size:1.0625rem; font-weight:600; color:var(--text-primary); line-height:1.35; margin-bottom:0.75rem;">
                            <a href="{{ route('berita.tampil', $berita->slug) }}"
                               style="text-decoration:none; color:inherit; transition:color 200ms ease;"
                               onmouseover="this.style.color='var(--text-accent)'"
                               onmouseout="this.style.color='inherit'">
                                {{ $berita->judul }}
                            </a>
                        </h3>
                        <p style="font-size:0.875rem; color:var(--text-secondary); line-height:1.6; margin-bottom:1.25rem;">
                            {{ $berita->ringkasan_otomatis }}
                        </p>
                        <a href="{{ route('berita.tampil', $berita->slug) }}" style="font-size:0.875rem; font-weight:600; color:var(--text-accent); text-decoration:none; display:inline-flex; align-items:center; gap:0.25rem; transition:gap 200ms ease;"
                           onmouseover="this.style.gap='0.5rem'"
                           onmouseout="this.style.gap='0.25rem'">
                            Baca Selengkapnya →
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
<div class="pemisah wadah"></div>
@endif

{{-- ================================================================
     FAQ SECTION
     ================================================================ --}}
@if($faqs->count() > 0)
<section class="seksi" id="faq" aria-label="Pertanyaan Umum">
    <div class="wadah">
        <div style="max-width:48rem; margin:0 auto;">
            {{-- Header --}}
            <div style="text-align:center; margin-bottom:3rem;">
                <div class="aniamsi-masuk" style="margin-bottom:1rem;">
                    <span class="eyebrow">FAQ</span>
                </div>
                <h2 class="h-section aniamsi-masuk delay-100">Pertanyaan <span class="gradient-text-biru font-serif" style="font-style:italic; font-weight:400;">Sering Diajukan</span></h2>
            </div>

            {{-- FAQ Items --}}
            <div style="display:flex; flex-direction:column; gap:0.75rem;" data-tab-group="faq-main">
                @foreach($faqs as $index => $faq)
                    <div class="kartu aniamsi-masuk delay-{{ ($index+1)*100 }}" data-faq-item
                         style="overflow:hidden;">
                        <button data-faq-tombol
                                style="width:100%; padding:1.25rem 1.5rem; background:none; border:none; cursor:pointer; display:flex; align-items:center; justify-content:space-between; gap:1rem; text-align:left;"
                                aria-expanded="false">
                            <span style="font-size:0.9375rem; font-weight:600; color:var(--text-primary); line-height:1.4;">
                                {{ $faq->pertanyaan }}
                            </span>
                            <svg data-faq-chevron xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0; color:var(--text-muted); transition:transform 400ms cubic-bezier(0.32,0.72,0,1);" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
                        </button>
                        <div data-faq-jawaban style="padding:0 1.5rem;">
                            <div style="padding-bottom:1.25rem; border-top:1px solid var(--border-hairline); padding-top:1rem;">
                                <p style="font-size:0.9375rem; color:var(--text-secondary); line-height:1.7;">
                                    {{ $faq->jawaban }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- CTA After FAQ --}}
            <div style="text-align:center; margin-top:2.5rem;" class="aniamsi-masuk">
                <p style="color:var(--text-secondary); margin-bottom:1.25rem; font-size:0.9375rem;">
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
<div class="pemisah wadah"></div>
@endif

{{-- ================================================================
     CTA SECTION
     ================================================================ --}}
<section class="seksi-xl" aria-label="Ajakan Daftar">
    <div class="wadah">
        <div class="kartu-shell aniamsi-masuk">
            <div class="kartu-inti" style="padding:4rem 3rem; text-align:center; position:relative; overflow:hidden;">
                {{-- Background glow --}}
                <div aria-hidden="true" style="position:absolute; inset:0; background:radial-gradient(ellipse 70% 60% at 50% 50%, rgba(59,130,246,0.08) 0%, transparent 70%); pointer-events:none;"></div>

                <div style="position:relative; z-index:1;">
                    <span class="eyebrow eyebrow-emerald" style="margin-bottom:1.5rem;">Daftar Sekarang</span>
                    <h2 class="h-section" style="margin-bottom:1.25rem;">
                        Mulai Perjalanan Belajar Anda<br>
                        <span class="gradient-text-biru">Hari Ini Juga</span>
                    </h2>
                    <p style="color:var(--text-secondary); max-width:32rem; margin:0 auto 2.5rem; font-size:1rem; line-height:1.7;">
                        Konsultasi gratis dengan tim kami. Kami akan membantu Anda memilih program yang tepat dan menjelaskan alur pendaftaran lengkap.
                    </p>
                    <div style="display:flex; gap:1rem; justify-content:center; flex-wrap:wrap;">
                        <a href="https://api.whatsapp.com/send?phone={{ setting('wa_admin_phone', '6281234567890') }}&text={{ urlencode(setting('wa_message_template', 'Halo, saya ingin mendaftar program pendidikan.')) }}"
                           target="_blank" rel="noopener noreferrer"
                           class="btn btn-emerald btn-xl">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.116.553 4.104 1.523 5.825L0 24l6.335-1.652A11.954 11.954 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-1.893 0-3.668-.516-5.194-1.416l-.372-.22-3.854 1.006 1.03-3.745-.243-.386A9.937 9.937 0 0 1 2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/></svg>
                            Hubungi via WhatsApp
                            <span class="btn-icon-trail" aria-hidden="true">↗</span>
                        </a>
                        <a href="{{ route('kontak') }}" class="btn btn-kaca btn-xl">
                            Isi Formulir Online
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
