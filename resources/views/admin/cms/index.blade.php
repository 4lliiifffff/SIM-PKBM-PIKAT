@extends('layouts.admin')

@section('judul_halaman', 'Pusat Kendali CMS')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Pusat Kendali CMS</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman CMS Hub --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-purple-bg text-status-purple border border-status-purple-border">
                    Super Admin CMS Hub
                </span>
                <span class="text-xs text-muted-400 font-medium">• Kendali Manajemen Konten Publik</span>
            </div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                Pusat Kendali CMS & Tampilan Website
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Kelola seluruh materi landing page, berita, program pendidikan, galeri foto, FAQ, dan tanggapan pesan publik secara terpadu.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.cms.pengaturan.index') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-navy-950 hover:bg-black text-white rounded-lg text-xs font-semibold tracking-wider transition-all duration-200 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                </svg>
                Pengaturan Situs
            </a>
            <a href="{{ route('beranda') }}" target="_blank"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-white hover:bg-surface-muted border border-surface-border rounded-lg text-xs font-semibold text-ink-900 transition-all duration-200">
                <span>Buka Website</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
            </a>
        </div>
    </div>

    {{-- Alert Notifikasi Notifikasi Flash --}}
    @if(session('sukses'))
        <div class="mb-6 p-4 rounded-xl bg-status-emerald-bg border border-status-emerald-border text-status-emerald flex items-center justify-between text-xs font-semibold">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('sukses') }}</span>
            </div>
        </div>
    @endif

    {{-- Grid KPI Statistik CMS --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
        {{-- Card 1: Artikel/Berita --}}
        <div class="bg-white p-4 rounded-xl border border-surface-border shadow-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-muted-600 block">Berita & Artikel</span>
            <div class="flex items-baseline justify-between mt-2">
                <span class="text-2xl font-bold text-ink-900">{{ $totalPostingan }}</span>
                <span class="text-[11px] font-semibold text-status-emerald bg-status-emerald-bg px-2 py-0.5 rounded-md">
                    {{ $postinganTerbit }} Terbit
                </span>
            </div>
        </div>

        {{-- Card 2: Slider Hero --}}
        <div class="bg-white p-4 rounded-xl border border-surface-border shadow-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-muted-600 block">Slider Hero</span>
            <div class="flex items-baseline justify-between mt-2">
                <span class="text-2xl font-bold text-ink-900">{{ $totalHeroSlide }}</span>
                <span class="text-[11px] text-muted-500 font-medium">Hero Aktif</span>
            </div>
        </div>

        {{-- Card 3: Galeri Foto --}}
        <div class="bg-white p-4 rounded-xl border border-surface-border shadow-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-muted-600 block">Galeri Foto</span>
            <div class="flex items-baseline justify-between mt-2">
                <span class="text-2xl font-bold text-ink-900">{{ $totalFotoGaleri }}</span>
                <span class="text-[11px] text-muted-500 font-medium">Kegiatan</span>
            </div>
        </div>

        {{-- Card 4: Program Layanan --}}
        <div class="bg-white p-4 rounded-xl border border-surface-border shadow-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-muted-600 block">Program Layanan</span>
            <div class="flex items-baseline justify-between mt-2">
                <span class="text-2xl font-bold text-ink-900">{{ $totalProgram }}</span>
                <span class="text-[11px] text-muted-500 font-medium">Paket Kesetaraan</span>
            </div>
        </div>

        {{-- Card 5: FAQ --}}
        <div class="bg-white p-4 rounded-xl border border-surface-border shadow-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-muted-600 block">Pertanyaan FAQ</span>
            <div class="flex items-baseline justify-between mt-2">
                <span class="text-2xl font-bold text-ink-900">{{ $totalFaq }}</span>
                <span class="text-[11px] text-muted-500 font-medium">FAQ Aktif</span>
            </div>
        </div>

        {{-- Card 6: Pesan Belum Dibalas --}}
        <div class="bg-white p-4 rounded-xl border border-surface-border shadow-xs">
            <span class="text-[10px] font-bold uppercase tracking-wider text-muted-600 block">Pesan Masuk</span>
            <div class="flex items-baseline justify-between mt-2">
                <span class="text-2xl font-bold text-ink-900">{{ $pesanBelumDibalas }}</span>
                @if($pesanBelumDibalas > 0)
                    <span class="text-[11px] font-bold text-status-crimson bg-status-crimson-bg px-2 py-0.5 rounded-md">
                        Belum Dibalas
                    </span>
                @else
                    <span class="text-[11px] text-status-emerald font-semibold bg-status-emerald-bg px-2 py-0.5 rounded-md">
                        Clear
                    </span>
                @endif
            </div>
        </div>
    </div>

    {{-- Grid 6 Kartu Modul CMS Utama --}}
    <h2 class="text-lg font-bold text-ink-900 mb-4 flex items-center gap-2">
        <svg class="w-5 h-5 text-navy-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
        Modul Kelola CMS Lengkap
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">

        {{-- Modul 1: Pengaturan Website --}}
        <div class="bg-white rounded-2xl border border-surface-border p-6 hover:shadow-md transition-all duration-200 flex flex-col justify-between group">
            <div>
                <div class="w-12 h-12 rounded-xl bg-navy-950/5 text-navy-950 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-ink-900 mb-1">Pengaturan Website & Tampilan</h3>
                <p class="text-xs text-muted-600 leading-relaxed mb-4">
                    Kelola nama lembaga, slogan, logo, favicon, kontak WA admin, alamat, hero banner, sambutan kepala PKBM, visi-misi, dan link sosial media.
                </p>
            </div>
            <a href="{{ route('admin.cms.pengaturan.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-navy-950 hover:underline">
                Kelola Pengaturan & Tampilan →
            </a>
        </div>

        {{-- Modul 2: Galeri & Slider Hero --}}
        <div class="bg-white rounded-2xl border border-surface-border p-6 hover:shadow-md transition-all duration-200 flex flex-col justify-between group">
            <div>
                <div class="w-12 h-12 rounded-xl bg-gold-100 text-gold-700 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-ink-900 mb-1">Galeri & Slider Hero Beranda</h3>
                <p class="text-xs text-muted-600 leading-relaxed mb-4">
                    Upload dan atur urutan slide hero interaktif di halaman utama serta galeri dokumentasi foto kegiatan pembelajaran & event PKBM.
                </p>
            </div>
            <a href="{{ route('admin.cms.galeri.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-gold-700 hover:underline">
                Kelola Slider & Foto Galeri →
            </a>
        </div>

        {{-- Modul 3: Berita & Artikel --}}
        <div class="bg-white rounded-2xl border border-surface-border p-6 hover:shadow-md transition-all duration-200 flex flex-col justify-between group">
            <div>
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-ink-900 mb-1">Berita & Pengumuman</h3>
                <p class="text-xs text-muted-600 leading-relaxed mb-4">
                    Tulis artikel, berita kegiatan, atau pengumuman resmi PKBM dengan editor kaya konten dan kompresi gambar WebP otomatis.
                </p>
            </div>
            <a href="{{ route('admin.cms.postingan.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-600 hover:underline">
                Kelola Berita & Artikel →
            </a>
        </div>

        {{-- Modul 4: Program Pendidikan --}}
        <div class="bg-white rounded-2xl border border-surface-border p-6 hover:shadow-md transition-all duration-200 flex flex-col justify-between group">
            <div>
                <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-ink-900 mb-1">Program Layanan Pendidikan</h3>
                <p class="text-xs text-muted-600 leading-relaxed mb-4">
                    Kelola deskripsi ringkas & lengkap untuk Paket A (SD), Paket B (SMP), Paket C (SMA), dan kursus/keahlian vokasi PKBM.
                </p>
            </div>
            <a href="{{ route('admin.cms.program.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-purple-600 hover:underline">
                Kelola Program Layanan →
            </a>
        </div>

        {{-- Modul 5: Pertanyaan FAQ --}}
        <div class="bg-white rounded-2xl border border-surface-border p-6 hover:shadow-md transition-all duration-200 flex flex-col justify-between group">
            <div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-ink-900 mb-1">Pertanyaan FAQ Publik</h3>
                <p class="text-xs text-muted-600 leading-relaxed mb-4">
                    Kelola daftat pertanyaan umum calon siswa/masyarakat beserta jawabannya untuk ditampilkan pada accordion FAQ landing page.
                </p>
            </div>
            <a href="{{ route('admin.cms.faq.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-600 hover:underline">
                Kelola FAQ Publik →
            </a>
        </div>

        {{-- Modul 6: Inbox Pesan Masuk --}}
        <div class="bg-white rounded-2xl border border-surface-border p-6 hover:shadow-md transition-all duration-200 flex flex-col justify-between group">
            <div>
                <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-ink-900 mb-1">Inbox Pesan & Feedback Publik</h3>
                <p class="text-xs text-muted-600 leading-relaxed mb-4">
                    Pantau dan tanggapi formulir pesan masuk masyarakat, balasan pintar via WhatsApp, serta integrasi konversi otomatis ke PMB.
                </p>
            </div>
            <a href="{{ route('admin.inbox.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-rose-600 hover:underline">
                Buka Inbox Pesan →
            </a>
        </div>

    </div>

    {{-- Ringkasan Aktivitas Terbaru (2 Kolom Layout) --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        {{-- Kolom Kiri: Postingan Terbaru --}}
        <div class="bg-white rounded-2xl border border-surface-border p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-ink-900 text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 text-muted-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    Postingan Artikel/Berita Terbaru
                </h3>
                <a href="{{ route('admin.cms.postingan.buat') }}" class="text-xs font-bold text-navy-950 hover:underline">+ Tulis Berita</a>
            </div>

            @if($postinganTerbaru->isEmpty())
                <p class="text-xs text-muted-400 py-6 text-center italic">Belum ada postingan artikel diterbitkan.</p>
            @else
                <div class="divide-y divide-surface-border">
                    @foreach($postinganTerbaru as $post)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0 flex-1">
                                <h4 class="text-xs font-bold text-ink-900 truncate">{{ $post->judul }}</h4>
                                <div class="flex items-center gap-2 text-[10px] text-muted-500 mt-0.5">
                                    <span class="capitalize px-1.5 py-0.5 rounded bg-surface-muted font-semibold">{{ $post->kategori }}</span>
                                    <span>• {{ format_tanggal_pendek($post->created_at) }}</span>
                                    <span>• Oleh {{ $post->penulis?->nama ?? 'Admin' }}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <span @class([
                                    'text-[10px] font-bold px-2 py-0.5 rounded-full',
                                    'bg-status-emerald-bg text-status-emerald' => $post->status === 'terbit',
                                    'bg-surface-muted text-muted-600' => $post->status !== 'terbit',
                                ])>
                                    {{ ucfirst($post->status) }}
                                </span>
                                <a href="{{ route('admin.cms.postingan.edit', $post) }}" class="text-muted-400 hover:text-ink-900 p-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Kolom Kanan: Pesan Masuk Terbaru --}}
        <div class="bg-white rounded-2xl border border-surface-border p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-ink-900 text-sm flex items-center gap-2">
                    <svg class="w-4 h-4 text-muted-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    Pesan Masuk Publik Terbaru
                </h3>
                <a href="{{ route('admin.inbox.index') }}" class="text-xs font-bold text-navy-950 hover:underline">Lihat Semua Inbox →</a>
            </div>

            @if($pesanTerbaru->isEmpty())
                <p class="text-xs text-muted-400 py-6 text-center italic">Belum ada pesan masuk dari pengunjung website.</p>
            @else
                <div class="divide-y divide-surface-border">
                    @foreach($pesanTerbaru as $pesan)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div class="min-w-0 flex-1">
                                <h4 class="text-xs font-bold text-ink-900 truncate">{{ $pesan->nama_pengirim }}</h4>
                                <p class="text-[11px] text-muted-600 truncate">{{ $pesan->subjek ?? $pesan->pesan }}</p>
                                <span class="text-[10px] text-muted-400">{{ waktu_relatif($pesan->created_at) }}</span>
                            </div>
                            <div class="shrink-0">
                                <a href="{{ route('admin.inbox.tampil', $pesan) }}" class="inline-flex items-center px-2.5 py-1 text-[10px] font-bold rounded-lg border border-surface-border hover:bg-surface-muted transition-colors">
                                    Baca
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
@endsection
