@extends('layouts.admin')

@section('judul_halaman', 'Pusat Kendali & Pengaturan CMS Website')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Pusat Kendali & Pengaturan CMS</span>
    </nav>
@endsection

@section('konten')
    <div x-data="{ tabAktif: 'pengaturan', modalTambahHero: false, modalEditHero: false, editHeroItem: {} }">

        {{-- Header Halaman Terpadu CMS --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-purple-bg text-status-purple border border-status-purple-border">
                        Super Admin CMS Hub
                    </span>
                    <span class="text-xs text-muted-400 font-medium">• Kendali Terpadu & Satu Pintu</span>
                </div>
                <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                    Pusat Kendali CMS & Pengaturan Website
                </h1>
                <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                    Kelola identitas lembaga, banner hero WebP dinamis, materi halaman, modul berita, program, dan pesan masuk.
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('beranda') }}" target="_blank"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-white hover:bg-surface-muted border border-surface-border rounded-lg text-xs font-semibold text-ink-900 transition-all duration-200 shadow-xs">
                    <span>Lihat Website</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                </a>
            </div>
        </div>

        {{-- Flash Notification --}}
        @if(session('sukses'))
            <div class="mb-6 p-4 rounded-xl bg-status-emerald-bg border border-status-emerald-border text-status-emerald flex items-center justify-between text-xs font-semibold">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ session('sukses') }}</span>
                </div>
            </div>
        @endif

        {{-- KPI Overview Cards --}}
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
            <div class="bg-white p-4 rounded-xl border border-surface-border shadow-xs">
                <span class="text-[10px] font-bold uppercase tracking-wider text-muted-600 block">Berita & Artikel</span>
                <div class="flex items-baseline justify-between mt-2">
                    <span class="text-2xl font-bold text-ink-900">{{ $totalPostingan ?? 0 }}</span>
                    <span class="text-[11px] font-semibold text-status-emerald bg-status-emerald-bg px-2 py-0.5 rounded-md">
                        {{ $postinganTerbit ?? 0 }} Terbit
                    </span>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl border border-surface-border shadow-xs">
                <span class="text-[10px] font-bold uppercase tracking-wider text-muted-600 block">Slider Hero</span>
                <div class="flex items-baseline justify-between mt-2">
                    <span class="text-2xl font-bold text-ink-900">{{ $totalHeroSlide ?? 0 }}</span>
                    <span class="text-[11px] text-muted-500 font-medium">Banner WebP</span>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl border border-surface-border shadow-xs">
                <span class="text-[10px] font-bold uppercase tracking-wider text-muted-600 block">Galeri Foto</span>
                <div class="flex items-baseline justify-between mt-2">
                    <span class="text-2xl font-bold text-ink-900">{{ $totalFotoGaleri ?? 0 }}</span>
                    <span class="text-[11px] text-muted-500 font-medium">Kegiatan</span>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl border border-surface-border shadow-xs">
                <span class="text-[10px] font-bold uppercase tracking-wider text-muted-600 block">Program Layanan</span>
                <div class="flex items-baseline justify-between mt-2">
                    <span class="text-2xl font-bold text-ink-900">{{ $totalProgram ?? 0 }}</span>
                    <span class="text-[11px] text-muted-500 font-medium">Paket Kesetaraan</span>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl border border-surface-border shadow-xs">
                <span class="text-[10px] font-bold uppercase tracking-wider text-muted-600 block">Pertanyaan FAQ</span>
                <div class="flex items-baseline justify-between mt-2">
                    <span class="text-2xl font-bold text-ink-900">{{ $totalFaq ?? 0 }}</span>
                    <span class="text-[11px] text-muted-500 font-medium">FAQ Aktif</span>
                </div>
            </div>

            <div class="bg-white p-4 rounded-xl border border-surface-border shadow-xs">
                <span class="text-[10px] font-bold uppercase tracking-wider text-muted-600 block">Pesan Masuk</span>
                <div class="flex items-baseline justify-between mt-2">
                    <span class="text-2xl font-bold text-ink-900">{{ $pesanBelumDibalas ?? 0 }}</span>
                    @if(($pesanBelumDibalas ?? 0) > 0)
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

        {{-- Navigasi Tab Terpadu --}}
        <div class="flex items-center gap-2 mb-8 border-b border-surface-border pb-4 overflow-x-auto">
            <button @click="tabAktif = 'pengaturan'"
                    :class="tabAktif === 'pengaturan' ? 'bg-navy-950 text-white font-bold shadow-xs' : 'bg-surface-subtle border border-surface-border text-muted-600 hover:text-ink-900 font-semibold'"
                    class="px-4 py-2.5 rounded-xl text-xs transition-all shrink-0 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
                <span>Pengaturan Identitas & Branding</span>
            </button>

            <button @click="tabAktif = 'banner'"
                    :class="tabAktif === 'banner' ? 'bg-navy-950 text-white font-bold shadow-xs' : 'bg-surface-subtle border border-surface-border text-muted-600 hover:text-ink-900 font-semibold'"
                    class="px-4 py-2.5 rounded-xl text-xs transition-all shrink-0 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>Banner Hero Dinamis (WebP)</span>
            </button>

            <button @click="tabAktif = 'hub'"
                    :class="tabAktif === 'hub' ? 'bg-navy-950 text-white font-bold shadow-xs' : 'bg-surface-subtle border border-surface-border text-muted-600 hover:text-ink-900 font-semibold'"
                    class="px-4 py-2.5 rounded-xl text-xs transition-all shrink-0 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <span>Modul CMS & Aktivitas Terbaru</span>
            </button>
        </div>

        {{-- TAB 1: PENGATURAN IDENTITAS & BRANDING --}}
        <div x-show="tabAktif === 'pengaturan'">
            <form method="POST" action="{{ route('admin.cms.pengaturan.update') }}" enctype="multipart/form-data">
                @csrf

                {{-- Informasi Lembaga & Branding --}}
                <div class="bg-white rounded-xl border border-surface-border p-6 mb-8 shadow-xs">
                    <h2 class="font-bold text-ink-900 text-base mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-muted-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h4m-4 0V11m0 0h4"/>
                        </svg>
                        Informasi Lembaga, Identitas & Branding
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Nama Lembaga</label>
                            <input type="text" name="nama_lembaga" value="{{ setting('nama_lembaga') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900" required>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">NPSN Lembaga</label>
                            <input type="text" name="npsn_lembaga" value="{{ setting('npsn_lembaga', 'P9963282') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900">
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Tagline / Slogan</label>
                            <input type="text" name="tagline_lembaga" value="{{ setting('tagline_lembaga') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900">
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Nomor WhatsApp Admin (62xxx)</label>
                            <input type="text" name="wa_admin_phone" value="{{ setting('wa_admin_phone') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900" required>
                            <p class="text-[11px] text-muted-400 mt-1">Digunakan untuk menerima pesan dari widget kontak publik.</p>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Email Resmi</label>
                            <input type="email" name="email_lembaga" value="{{ setting('email_lembaga') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900">
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Nomor Telepon</label>
                            <input type="text" name="telepon_lembaga" value="{{ setting('telepon_lembaga') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900">
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Jam Operasional</label>
                            <input type="text" name="jam_operasional" value="{{ setting('jam_operasional') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900">
                        </div>

                        <div>
                            @include('komponen.drag-drop-upload', [
                                'name' => 'logo_situs',
                                'label' => 'Logo Lembaga (Ganti — WebP)',
                                'default' => logo_situs(),
                                'height' => 'h-24',
                                'hint' => 'Tarik & lepas logo baru di sini'
                            ])
                        </div>

                        <div>
                            @include('komponen.drag-drop-upload', [
                                'name' => 'favicon_situs',
                                'label' => 'Favicon Situs (Ganti — WebP)',
                                'default' => favicon_situs(),
                                'height' => 'h-24',
                                'hint' => 'Tarik & lepas favicon baru di sini'
                            ])
                        </div>
                    </div>

                    <div class="mt-5">
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Alamat Lengkap</label>
                        <textarea name="alamat_lembaga" rows="2" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 resize-none">{{ setting('alamat_lembaga') }}</textarea>
                    </div>

                    <div class="mt-5">
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Sematkan Peta Google Maps (Kode Embed iFrame / Embed URL)</label>
                        <textarea name="peta_iframe" rows="3" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 font-mono text-[11px]" placeholder="Tempelkan kode iframe Google Maps (Contoh: <iframe src='https://www.google.com/maps/embed?...'></iframe>) atau URL embed Google Maps di sini">{{ setting('peta_iframe') }}</textarea>
                        <p class="text-[11px] text-muted-400 mt-1">Petunjuk: Buka Google Maps > Cari Lokasi PKBM > Bagikan > Sematkan peta > Salin HTML / Kode iFrame, lalu tempelkan di atas.</p>
                    </div>
                </div>

                {{-- Sambutan Kepala PKBM --}}
                <div class="bg-white rounded-xl border border-surface-border p-6 mb-8 shadow-xs">
                    <h2 class="font-bold text-ink-900 text-base mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-muted-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Sambutan Kepala / Pimpinan PKBM
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-4">
                        <div>
                            <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Nama Kepala PKBM</label>
                            <input type="text" name="nama_kepala_pkbm" value="{{ setting('nama_kepala_pkbm', 'Pimpinan PKBM Pintar Berbakat') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Jabatan / Gelar</label>
                            <input type="text" name="jabatan_kepala_pkbm" value="{{ setting('jabatan_kepala_pkbm', 'Kepala PKBM Pintar Berbakat') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Sambutan Pimpinan</label>
                        <textarea name="sambutan_kepala_pkbm" rows="4" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 resize-none" placeholder="Selamat datang di portal resmi PKBM Pintar Berbakat...">{{ setting('sambutan_kepala_pkbm') }}</textarea>
                    </div>
                </div>

                {{-- Visi, Misi & Tujuan Lembaga --}}
                <div class="bg-white rounded-xl border border-surface-border p-6 mb-8 shadow-xs">
                    <h2 class="font-bold text-ink-900 text-base mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-muted-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                        Visi, Misi & Tujuan Lembaga
                    </h2>

                    <div class="space-y-5">
                        <div>
                            <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Visi Lembaga</label>
                            <textarea name="visi" rows="2" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900" placeholder="Menjadi pusat kegiatan belajar masyarakat yang unggul...">{{ setting('visi') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Misi Lembaga (Tuliskan per baris / poin)</label>
                            <textarea name="misi" rows="4" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 font-sans" placeholder="1. Menyelenggarakan pendidikan kesetaraan...&#10;2. Mengembangkan keterampilan vokasi...">{{ setting('misi') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Tujuan Lembaga</label>
                            <textarea name="tujuan_lembaga" rows="2" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900" placeholder="Mewujudkan layanan pendidikan nonformal yang berkualitas...">{{ setting('tujuan_lembaga') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Tautan Media Sosial --}}
                <div class="bg-white rounded-xl border border-surface-border p-6 mb-8 shadow-xs">
                    <h2 class="font-bold text-ink-900 text-base mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-muted-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                        Tautan Media Sosial & Tombol CTA Hero
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5 pb-5 border-b border-surface-border">
                        <div>
                            <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Teks Tombol CTA Utama Hero (WhatsApp)</label>
                            <input type="text" name="hero_teks_cta" value="{{ setting('hero_teks_cta', 'Konsultasi Gratis via WA') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Teks Tombol CTA Sekunder Hero (Program)</label>
                            <input type="text" name="hero_teks_cta2" value="{{ setting('hero_teks_cta2', 'Pelajari Program Kami') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">URL Instagram</label>
                            <input type="url" name="sosmed_instagram" value="{{ setting('sosmed_instagram') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900" placeholder="https://instagram.com/...">
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">URL Facebook</label>
                            <input type="url" name="sosmed_facebook" value="{{ setting('sosmed_facebook') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900" placeholder="https://facebook.com/...">
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">URL YouTube</label>
                            <input type="url" name="sosmed_youtube" value="{{ setting('sosmed_youtube') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900" placeholder="https://youtube.com/...">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end mb-8">
                    <button type="submit" class="px-6 py-2.5 bg-ink-900 hover:bg-ink-700 text-white rounded-lg text-xs font-semibold uppercase tracking-wider transition-all duration-200 shadow-md">
                        Simpan Perubahan Pengaturan
                    </button>
                </div>
            </form>
        </div>

        {{-- TAB 2: BANNER HERO DINAMIS (WEBP) --}}
        <div x-show="tabAktif === 'banner'">
            <div class="bg-white rounded-xl border border-surface-border p-6 mb-8 shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-surface-border">
                    <div>
                        <h2 class="font-bold text-ink-900 text-lg flex items-center gap-2">
                            <svg class="w-5 h-5 text-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Manajemen Banner Hero Dinamis Beranda
                        </h2>
                        <p class="text-xs text-muted-600 mt-1">
                            Kelola jumlah slide hero tanpa batas. Semua gambar yang diunggah otomatis dikonversi ke format WebP berkualitas tinggi.
                        </p>
                    </div>
                    <button @click="modalTambahHero = true" type="button" class="px-4 py-2 bg-navy-950 hover:bg-navy-900 text-white rounded-xl text-xs font-bold transition-all shadow-xs flex items-center gap-1.5 shrink-0">
                        <span>+ Tambah Banner Hero</span>
                    </button>
                </div>

                @if(!isset($heroSlides) || $heroSlides->isEmpty())
                    <div class="text-center py-10 px-4 bg-surface-base rounded-xl border border-dashed border-surface-border">
                        <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-surface-subtle flex items-center justify-center text-muted-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <p class="text-xs font-bold text-ink-900">Belum Ada Banner Hero Dinamis</p>
                        <p class="text-[11px] text-muted-600 mt-1 mb-4">Situs saat ini menampilkan banner hero bawaan. Klik tombol di bawah untuk menambah banner dinamis baru.</p>
                        <button @click="modalTambahHero = true" type="button" class="px-4 py-2 bg-navy-950 text-white rounded-lg text-xs font-bold">
                            + Tambah Banner Pertama
                        </button>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($heroSlides as $index => $slide)
                            <div class="border border-surface-border rounded-2xl overflow-hidden bg-white shadow-xs flex flex-col justify-between">
                                <div>
                                    <div class="relative h-36 bg-slate-950 overflow-hidden">
                                        <img src="{{ $slide->gambar_url }}" alt="{{ $slide->judul }}" class="w-full h-full object-cover opacity-75">
                                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>
                                        
                                        <div class="absolute top-3 left-3 right-3 flex items-center justify-between z-10">
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-black uppercase tracking-wider {{ $slide->is_aktif ? 'bg-emerald-500 text-white' : 'bg-rose-500 text-white' }}">
                                                {{ $slide->is_aktif ? 'Aktif' : 'Non-Aktif' }}
                                            </span>
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-black/80 text-white border border-white/20">
                                                Urutan: #{{ $slide->urutan }}
                                            </span>
                                        </div>

                                        <div class="absolute bottom-2 left-3 z-10">
                                            <span class="text-[9px] font-extrabold text-gold-400 bg-black/50 px-1.5 py-0.5 rounded border border-gold-500/30">⚡ Terkonversi WebP</span>
                                        </div>
                                    </div>

                                    <div class="p-4">
                                        <h3 class="font-bold text-ink-900 text-xs line-clamp-2 leading-snug mb-1.5">{{ $slide->judul }}</h3>
                                        @if($slide->deskripsi)
                                            <p class="text-[11px] text-muted-600 line-clamp-2 leading-relaxed mb-2">{{ $slide->deskripsi }}</p>
                                        @endif
                                        @if($slide->link_url)
                                            <p class="text-[10px] text-gold-600 font-bold truncate">Link: {{ $slide->link_url }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="p-3 bg-surface-base border-t border-surface-border flex items-center justify-between gap-2">
                                    <form method="POST" action="{{ route('admin.cms.galeri.status', $slide) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-[10px] font-bold px-2.5 py-1 rounded-md border transition-colors {{ $slide->is_aktif ? 'bg-rose-50 text-rose-700 border-rose-200 hover:bg-rose-100' : 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' }}">
                                            {{ $slide->is_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>

                                    <div class="flex items-center gap-1.5">
                                        <button type="button"
                                                @click="editHeroItem = {
                                                    id: {{ $slide->id }},
                                                    judul: '{{ addslashes($slide->judul) }}',
                                                    deskripsi: '{{ addslashes($slide->deskripsi ?? '') }}',
                                                    link_url: '{{ addslashes($slide->link_url ?? '') }}',
                                                    urutan: {{ $slide->urutan }}
                                                }; modalEditHero = true"
                                                class="px-2.5 py-1 bg-surface-subtle hover:bg-surface-border text-ink-900 border border-surface-border rounded-md text-[10px] font-bold transition-colors">
                                            Edit
                                        </button>
                                        <form method="POST" action="{{ route('admin.cms.galeri.hapus', $slide) }}" onsubmit="return confirm('Hapus banner hero ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2 py-1 text-rose-600 hover:bg-rose-50 rounded-md text-[10px] font-bold transition-colors">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- TAB 3: MODUL CMS & AKTIVITAS TERBARU --}}
        <div x-show="tabAktif === 'hub'">
            {{-- Grid 5 Modul CMS --}}
            <h2 class="text-base font-bold text-ink-900 mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-navy-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                Akses Cepat Modul Konten CMS
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                {{-- Modul: Galeri Foto --}}
                <div class="bg-white rounded-2xl border border-surface-border p-6 hover:shadow-md transition-all duration-200 flex flex-col justify-between group">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-gold-100 text-gold-700 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-ink-900 mb-1">Galeri Foto Kegiatan</h3>
                        <p class="text-xs text-muted-600 leading-relaxed mb-4">
                            Kelola dokumentasi foto kegiatan pembelajaran & event PKBM yang tampil pada halaman publik galeri foto.
                        </p>
                    </div>
                    <a href="{{ route('admin.cms.galeri.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-gold-700 hover:underline">
                        Kelola Galeri Foto →
                    </a>
                </div>

                {{-- Modul: Berita & Artikel --}}
                <div class="bg-white rounded-2xl border border-surface-border p-6 hover:shadow-md transition-all duration-200 flex flex-col justify-between group">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-ink-900 mb-1">Berita & Pengumuman</h3>
                        <p class="text-xs text-muted-600 leading-relaxed mb-4">
                            Tulis artikel, berita kegiatan, atau pengumuman resmi PKBM dengan editor kaya konten dan kompresi gambar WebP otomatis.
                        </p>
                    </div>
                    <a href="{{ route('admin.cms.postingan.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-blue-600 hover:underline">
                        Kelola Berita & Artikel →
                    </a>
                </div>

                {{-- Modul: Program Pendidikan --}}
                <div class="bg-white rounded-2xl border border-surface-border p-6 hover:shadow-md transition-all duration-200 flex flex-col justify-between group">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-ink-900 mb-1">Program Layanan Pendidikan</h3>
                        <p class="text-xs text-muted-600 leading-relaxed mb-4">
                            Kelola deskripsi ringkas & lengkap untuk Paket A (SD), Paket B (SMP), Paket C (SMA), dan kursus/keahlian vokasi PKBM.
                        </p>
                    </div>
                    <a href="{{ route('admin.cms.program.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-purple-600 hover:underline">
                        Kelola Program Layanan →
                    </a>
                </div>

                {{-- Modul: Pertanyaan FAQ --}}
                <div class="bg-white rounded-2xl border border-surface-border p-6 hover:shadow-md transition-all duration-200 flex flex-col justify-between group">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-ink-900 mb-1">Pertanyaan FAQ Publik</h3>
                        <p class="text-xs text-muted-600 leading-relaxed mb-4">
                            Kelola daftar pertanyaan umum calon siswa/masyarakat beserta jawabannya untuk ditampilkan pada accordion FAQ landing page.
                        </p>
                    </div>
                    <a href="{{ route('admin.cms.faq.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-600 hover:underline">
                        Kelola FAQ Publik →
                    </a>
                </div>

                {{-- Modul: Inbox Pesan Masuk --}}
                <div class="bg-white rounded-2xl border border-surface-border p-6 hover:shadow-md transition-all duration-200 flex flex-col justify-between group">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-ink-900 mb-1">Inbox Pesan & Feedback</h3>
                        <p class="text-xs text-muted-600 leading-relaxed mb-4">
                            Pantau dan tanggapi formulir pesan masuk masyarakat, balasan pintar via WhatsApp, serta integrasi konversi otomatis ke PMB.
                        </p>
                    </div>
                    <a href="{{ route('admin.inbox.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-rose-600 hover:underline">
                        Buka Inbox Pesan →
                    </a>
                </div>
            </div>

            {{-- Ringkasan Aktivitas Terbaru --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                {{-- Postingan Terbaru --}}
                <div class="bg-white rounded-2xl border border-surface-border p-6 shadow-xs">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-ink-900 text-sm flex items-center gap-2">
                            <svg class="w-4 h-4 text-muted-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                            Postingan Artikel/Berita Terbaru
                        </h3>
                        <a href="{{ route('admin.cms.postingan.buat') }}" class="text-xs font-bold text-navy-950 hover:underline">+ Tulis Berita</a>
                    </div>

                    @if(!isset($postinganTerbaru) || $postinganTerbaru->isEmpty())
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
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 012.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Pesan Masuk Terbaru --}}
                <div class="bg-white rounded-2xl border border-surface-border p-6 shadow-xs">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-ink-900 text-sm flex items-center gap-2">
                            <svg class="w-4 h-4 text-muted-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            Pesan Masuk Publik Terbaru
                        </h3>
                        <a href="{{ route('admin.inbox.index') }}" class="text-xs font-bold text-navy-950 hover:underline">Lihat Semua Inbox →</a>
                    </div>

                    @if(!isset($pesanTerbaru) || $pesanTerbaru->isEmpty())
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
        </div>

        {{-- MODAL TAMBAH BANNER HERO DINAMIS --}}
        <div x-show="modalTambahHero" x-cloak class="fixed inset-0 z-[500] overflow-y-auto bg-black/75 flex items-center justify-center p-4">
            <div @click.outside="modalTambahHero = false" class="bg-white rounded-2xl border border-surface-border w-full max-w-lg p-6 shadow-2xl">
                <div class="flex items-center justify-between border-b border-surface-border pb-3 mb-4">
                    <h3 class="font-bold text-ink-900 text-base">Tambah Banner Hero Dinamis Baru</h3>
                    <button type="button" @click="modalTambahHero = false" class="text-muted-400 hover:text-ink-900">✕</button>
                </div>

                <form method="POST" action="{{ route('admin.cms.galeri.simpan') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="tipe" value="hero_slide">

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Judul Banner Slide</label>
                        <input type="text" name="judul" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none focus:border-ink-900" placeholder="Misal: Raih Ijazah Kesetaraan Resmi Kemendikbudristek" required>
                    </div>

                    <div>
                        @include('komponen.drag-drop-upload', [
                            'name' => 'gambar',
                            'label' => 'Foto Banner (Otomatis Dikonversi ke WebP)',
                            'required' => true,
                            'height' => 'h-36',
                            'hint' => 'Tarik & lepas gambar banner hero di sini'
                        ])
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Deskripsi / Subjudul Slide</label>
                        <textarea name="deskripsi" rows="2" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none focus:border-ink-900" placeholder="Keterangan singkat penjelasan banner..."></textarea>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Tautan URL Tombol CTA (Opsional)</label>
                        <input type="text" name="link_url" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none focus:border-ink-900" placeholder="Misal: /pmb/daftar atau https://wa.me/628123456789">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Urutan Tampil (Angka)</label>
                        <input type="number" name="urutan" value="{{ isset($heroSlides) ? $heroSlides->count() + 1 : 1 }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none focus:border-ink-900">
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-surface-border">
                        <button type="button" @click="modalTambahHero = false" class="px-4 py-2 bg-surface-muted text-muted-600 rounded-lg text-xs font-semibold">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-navy-950 text-white rounded-lg text-xs font-bold">Simpan Banner WebP</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- MODAL EDIT BANNER HERO DINAMIS --}}
        <div x-show="modalEditHero" x-cloak class="fixed inset-0 z-[500] overflow-y-auto bg-black/75 flex items-center justify-center p-4">
            <div @click.outside="modalEditHero = false" class="bg-white rounded-2xl border border-surface-border w-full max-w-lg p-6 shadow-2xl">
                <div class="flex items-center justify-between border-b border-surface-border pb-3 mb-4">
                    <h3 class="font-bold text-ink-900 text-base">Edit Banner Hero</h3>
                    <button type="button" @click="modalEditHero = false" class="text-muted-400 hover:text-ink-900">✕</button>
                </div>

                <form method="POST" :action="'/admin/cms/galeri/' + editHeroItem.id" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="tipe" value="hero_slide">

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Judul Banner Slide</label>
                        <input type="text" name="judul" x-model="editHeroItem.judul" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none focus:border-ink-900" required>
                    </div>

                    <div>
                        @include('komponen.drag-drop-upload', [
                            'name' => 'gambar',
                            'label' => 'Ganti Foto Banner (Opsional — WebP)',
                            'required' => false,
                            'height' => 'h-36',
                            'hint' => 'Tarik & lepas foto banner baru di sini'
                        ])
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Deskripsi / Subjudul Slide</label>
                        <textarea name="deskripsi" x-model="editHeroItem.deskripsi" rows="2" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none focus:border-ink-900"></textarea>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Tautan URL Tombol CTA</label>
                        <input type="text" name="link_url" x-model="editHeroItem.link_url" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none focus:border-ink-900">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Urutan Tampil (Angka)</label>
                        <input type="number" name="urutan" x-model="editHeroItem.urutan" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none focus:border-ink-900">
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-surface-border">
                        <button type="button" @click="modalEditHero = false" class="px-4 py-2 bg-surface-muted text-muted-600 rounded-lg text-xs font-semibold">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-navy-950 text-white rounded-lg text-xs font-bold">Perbarui Banner</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
