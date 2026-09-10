@extends('layouts.admin')

@section('judul_halaman', 'Pengaturan Website & CMS')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">Pengaturan</span>
    </nav>
@endsection

@section('konten')
    {{-- Header Halaman --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
                Pengaturan CMS Website
            </h1>
            <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
                Kelola informasi identitas lembaga, kontak WhatsApp admin, hero section, dan tautan sosial media.
            </p>
        </div>
        <div>
            <a href="{{ route('beranda') }}" target="_blank"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-transparent hover:bg-surface-muted border border-surface-border rounded-lg text-xs font-semibold uppercase tracking-wider text-muted-600 hover:text-ink-900 transition-all duration-200">
                Lihat Website →
            </a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.cms.pengaturan.update') }}" enctype="multipart/form-data">
        @csrf

        {{-- Informasi Lembaga & Branding --}}
        <div class="bg-white rounded-lg border border-surface-border p-6 mb-8">
            <h2 class="font-bold text-ink-900 text-base mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-muted-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5m0 0h4m-4 0V11m0 0h4"/>
                </svg>
                Informasi Lembaga, Identitas & Branding
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                <div>
                    <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Nama Lembaga</label>
                    <input type="text" name="nama_lembaga" value="{{ setting('nama_lembaga') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900" required>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">NPSN Lembaga</label>
                    <input type="text" name="npsn_lembaga" value="{{ setting('npsn_lembaga', 'P9963282') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Tagline / Slogan</label>
                    <input type="text" name="tagline_lembaga" value="{{ setting('tagline_lembaga') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Nomor WhatsApp Admin (62xxx)</label>
                    <input type="text" name="wa_admin_phone" value="{{ setting('wa_admin_phone') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900" required>
                    <p class="text-[11px] text-muted-400 mt-1">Digunakan untuk menerima pesan dari widget kontak publik.</p>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Email Resmi</label>
                    <input type="email" name="email_lembaga" value="{{ setting('email_lembaga') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Nomor Telepon</label>
                    <input type="text" name="telepon_lembaga" value="{{ setting('telepon_lembaga') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Jam Operasional</label>
                    <input type="text" name="jam_operasional" value="{{ setting('jam_operasional') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Logo Lembaga (Ganti)</label>
                    <input type="file" name="logo_situs" accept="image/*" class="w-full text-[11px] text-slate-500 file:mr-3 file:py-1 file:px-2.5 file:rounded-md file:border-0 file:text-[10px] file:font-semibold file:bg-slate-100 file:text-slate-700">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Favicon Situs (Ganti)</label>
                    <input type="file" name="favicon_situs" accept="image/*" class="w-full text-[11px] text-slate-500 file:mr-3 file:py-1 file:px-2.5 file:rounded-md file:border-0 file:text-[10px] file:font-semibold file:bg-slate-100 file:text-slate-700">
                </div>
            </div>

            <div class="mt-5">
                <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Alamat Lengkap</label>
                <textarea name="alamat_lembaga" rows="2" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900 resize-none">{{ setting('alamat_lembaga') }}</textarea>
            </div>
        </div>

        {{-- Sambutan Kepala PKBM --}}
        <div class="bg-white rounded-lg border border-surface-border p-6 mb-8">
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
        <div class="bg-white rounded-lg border border-surface-border p-6 mb-8">
            <h2 class="font-bold text-ink-900 text-base mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-muted-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                </svg>
                Visi, Misi & Tujuan Lembaga
            </h2>

            <div class="space-y-5">
                <div>
                    <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Visi Lembaga</label>
                    <textarea name="visi" rows="2" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900" placeholder="Menjadi pusat kegiatan belajar masyarakat yang unggul...">{{ setting('visi') }}</textarea>
                    <p class="text-[11px] text-muted-400 mt-1">Pernyataan visi utama PKBM yang ditampilkan pada profil lembaga dan instrumen akreditasi.</p>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Misi Lembaga (Tuliskan per baris / poin)</label>
                    <textarea name="misi" rows="4" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900 font-sans" placeholder="1. Menyelenggarakan pendidikan kesetaraan...&#10;2. Mengembangkan keterampilan vokasi...">{{ setting('misi') }}</textarea>
                    <p class="text-[11px] text-muted-400 mt-1">Langkah-langkah strategis pencapaian visi lembaga.</p>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Tujuan Lembaga</label>
                    <textarea name="tujuan_lembaga" rows="2" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900" placeholder="Mewujudkan layanan pendidikan nonformal yang berkualitas...">{{ setting('tujuan_lembaga') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Hero Section & Slideshow --}}
        <div class="bg-white rounded-lg border border-surface-border p-6 mb-8">
            <h2 class="font-bold text-ink-900 text-base mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-muted-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Hero Section & Slideshow Carousel
            </h2>

            <div class="space-y-6">
                {{-- CTA Button Settings --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 border-b border-surface-border pb-5">
                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Teks Tombol CTA Utama (WhatsApp)</label>
                        <input type="text" name="hero_teks_cta" value="{{ setting('hero_teks_cta') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Teks Tombol CTA Sekunder (Program)</label>
                        <input type="text" name="hero_teks_cta2" value="{{ setting('hero_teks_cta2') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900">
                    </div>
                </div>

                {{-- Banners Container --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    @for($i = 1; $i <= 3; $i++)
                        <div class="p-4 border border-surface-border rounded-xl bg-surface-base">
                            <h3 class="font-bold text-xs text-ink-900 uppercase tracking-wider mb-3 pb-1 border-b border-surface-border flex justify-between items-center">
                                <span>Slide {{ $i }}</span>
                                @if(setting("hero_banner_$i"))
                                    <span class="text-[9px] bg-emerald-100 text-emerald-700 px-1.5 py-0.5 rounded font-black">Aktif</span>
                                @else
                                    <span class="text-[9px] bg-surface-alt text-muted-600 px-1.5 py-0.5 rounded font-black">Bawaan</span>
                                @endif
                            </h3>

                            <div class="space-y-3.5">
                                {{-- Preview & Upload Gambar --}}
                                <div>
                                    <label class="block text-[9px] font-bold text-muted-600 uppercase tracking-wider mb-1">Foto Slide {{ $i }}</label>
                                    @if(setting("hero_banner_$i"))
                                        <div class="mb-2 relative rounded-lg overflow-hidden border border-surface-border h-24 bg-slate-900">
                                            <img src="{{ setting("hero_banner_$i") }}" class="w-full h-full object-cover opacity-60">
                                        </div>
                                    @endif
                                    <input type="file" name="hero_banner_{{ $i }}" accept="image/*" class="w-full text-[11px] text-slate-500 file:mr-3 file:py-1 file:px-2.5 file:rounded-md file:border-0 file:text-[10px] file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                                </div>

                                {{-- Judul --}}
                                <div>
                                    <label class="block text-[9px] font-bold text-muted-600 uppercase tracking-wider mb-1">Judul Slide {{ $i }}</label>
                                    <input type="text" name="hero_banner_judul_{{ $i }}" value="{{ setting("hero_banner_judul_$i") }}" placeholder="Gunakan tanda koma (,) untuk membagi baris" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900">
                                </div>

                                {{-- Deskripsi --}}
                                <div>
                                    <label class="block text-[9px] font-bold text-muted-600 uppercase tracking-wider mb-1">Deskripsi Slide {{ $i }}</label>
                                    <textarea name="hero_banner_deskripsi_{{ $i }}" rows="3" class="w-full px-2.5 py-1.5 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900 resize-none">{{ setting("hero_banner_deskripsi_$i") }}</textarea>
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>

        {{-- Media Sosial --}}
        <div class="bg-white rounded-lg border border-surface-border p-6 mb-8">
            <h2 class="font-bold text-ink-900 text-base mb-4 flex items-center gap-2">
                <svg class="w-5 h-5 text-muted-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                </svg>
                Tautan Media Sosial
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">URL Instagram</label>
                    <input type="url" name="sosmed_instagram" value="{{ setting('sosmed_instagram') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900" placeholder="https://instagram.com/...">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">URL Facebook</label>
                    <input type="url" name="sosmed_facebook" value="{{ setting('sosmed_facebook') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900" placeholder="https://facebook.com/...">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">URL YouTube</label>
                    <input type="url" name="sosmed_youtube" value="{{ setting('sosmed_youtube') }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 focus:ring-1 focus:ring-ink-900" placeholder="https://youtube.com/...">
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-6 py-2.5 bg-ink-900 hover:bg-ink-700 text-white rounded-lg text-xs font-semibold uppercase tracking-wider transition-all duration-200">
                Simpan Perubahan Pengaturan
            </button>
        </div>
    </form>
@endsection
