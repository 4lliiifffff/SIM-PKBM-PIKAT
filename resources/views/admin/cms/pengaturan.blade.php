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
    <div x-data="{ 
        tabAktif: (new URLSearchParams(window.location.search)).get('tab') || '{{ request('tab', 'pengaturan') }}',
        modalTambahHero: false, 
        modalEditHero: false, 
        editHeroItem: {},
        pilihTab(namaTab) {
            this.tabAktif = namaTab;
            const url = new URL(window.location);
            url.searchParams.set('tab', namaTab);
            window.history.replaceState({}, '', url);
        }
    }">

        {{-- Header Halaman Terpadu CMS --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-status-purple-bg text-status-purple border border-status-purple-border">
                        Pusat Kendali CMS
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
                    <x-komponen.ikon nama="external-link" kelas="w-3.5 h-3.5" />
                </a>
            </div>
        </div>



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
            <button @click="pilihTab('pengaturan')"
                    :class="tabAktif === 'pengaturan' ? 'bg-navy-950 text-white font-bold shadow-xs' : 'bg-surface-subtle border border-surface-border text-muted-600 hover:text-ink-900 font-semibold'"
                    class="px-4 py-2.5 rounded-xl text-xs transition-all shrink-0 flex items-center gap-2">
                <x-komponen.ikon nama="cog" kelas="w-4 h-4" />
                <span>Pengaturan Identitas & Branding</span>
            </button>

            <button @click="pilihTab('banner')"
                    :class="tabAktif === 'banner' ? 'bg-navy-950 text-white font-bold shadow-xs' : 'bg-surface-subtle border border-surface-border text-muted-600 hover:text-ink-900 font-semibold'"
                    class="px-4 py-2.5 rounded-xl text-xs transition-all shrink-0 flex items-center gap-2">
                <x-komponen.ikon nama="photo" kelas="w-4 h-4" />
                <span>Banner Hero Dinamis (WebP)</span>
            </button>

            <button @click="pilihTab('hub')"
                    :class="tabAktif === 'hub' ? 'bg-navy-950 text-white font-bold shadow-xs' : 'bg-surface-subtle border border-surface-border text-muted-600 hover:text-ink-900 font-semibold'"
                    class="px-4 py-2.5 rounded-xl text-xs transition-all shrink-0 flex items-center gap-2">
                <x-komponen.ikon nama="menu" kelas="w-4 h-4" />
                <span>Modul CMS & Aktivitas Terbaru</span>
            </button>

            <button @click="pilihTab('ai')"
                    :class="tabAktif === 'ai' ? 'bg-navy-950 text-white font-bold shadow-xs' : 'bg-surface-subtle border border-surface-border text-muted-600 hover:text-ink-900 font-semibold'"
                    class="px-4 py-2.5 rounded-xl text-xs transition-all shrink-0 flex items-center gap-2">
                <x-komponen.ikon nama="sparkles" kelas="w-4 h-4 text-amber-500" />
                <span>Integrasi Vision AI & Ekstraksi Dokumen</span>
            </button>
        </div>

        {{-- TAB 1: PENGATURAN IDENTITAS & BRANDING --}}
        <div x-show="tabAktif === 'pengaturan'">
            <form method="POST" action="{{ route('admin.cms.pengaturan.update') }}" enctype="multipart/form-data">
                @csrf

                {{-- Informasi Lembaga & Branding --}}
                <div class="bg-white rounded-xl border border-surface-border p-6 mb-8 shadow-xs">
                    <h2 class="font-bold text-ink-900 text-base mb-4 flex items-center gap-2">
                        <x-komponen.ikon nama="building" kelas="w-5 h-5 text-muted-600" />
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
                            @include('komponen.ui.drag-drop-upload', [
                                'name' => 'logo_situs',
                                'label' => 'Logo Lembaga (Ganti - WebP)',
                                'default' => logo_situs(),
                                'aspectRatio' => '1:1',
                                'height' => 'h-24',
                                'hint' => 'Rasio 1:1 (Kotak) atau bebas. Format: JPG, PNG, WebP (Maks. 2MB)'
                            ])
                        </div>

                        <div>
                            @include('komponen.ui.drag-drop-upload', [
                                'name' => 'favicon_situs',
                                'label' => 'Favicon Situs (Ganti - WebP)',
                                'default' => favicon_situs(),
                                'aspectRatio' => '1:1',
                                'height' => 'h-24',
                                'hint' => 'Rasio 1:1 (Kotak). Format: ICO, PNG, WebP (Maks. 1MB)'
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
                        <x-komponen.ikon nama="user" kelas="w-5 h-5 text-muted-600" />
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
                        <x-komponen.ikon nama="academic" kelas="w-5 h-5 text-muted-600" />
                        Visi, Misi & Tujuan Lembaga
                    </h2>

                    <div class="space-y-5">
                        <div>
                            <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Visi Lembaga</label>
                            <textarea name="visi" rows="2" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900" placeholder="Menjadi pusat kegiatan belajar masyarakat yang unggul...">{{ setting('visi') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">Misi Lembaga (Tuliskan per baris / poin)</label>
                            <textarea name="misi" rows="4" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white text-ink-900 focus:outline-none focus:border-ink-900 font-sans" placeholder="1. Menyelenggarakan pendidikan kesetaraan...&#10;2. Mengembangkan keterampilan kemandirian...">{{ setting('misi') }}</textarea>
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
                        <x-komponen.ikon nama="external-link" kelas="w-5 h-5 text-muted-600" />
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
                            <x-komponen.ikon nama="photo" kelas="w-5 h-5 text-gold-600" />
                            Manajemen Banner Hero Dinamis Beranda
                        </h2>
                        <p class="text-xs text-muted-600 mt-1">
                            Kelola jumlah slide hero tanpa batas. Semua gambar yang diunggah otomatis dikonversi ke format WebP berkualitas tinggi.
                        </p>
                    </div>
                    <button @click="modalTambahHero = true" type="button" class="px-4 py-2 bg-navy-950 hover:bg-navy-900 text-white rounded-xl text-xs font-bold transition-all shadow-xs flex items-center gap-1.5 shrink-0">
                        <x-komponen.ikon nama="plus" kelas="w-3.5 h-3.5" /> <span>Tambah Banner Hero</span>
                    </button>
                </div>

                @if(!isset($heroSlides) || $heroSlides->isEmpty())
                    <div class="text-center py-10 px-4 bg-surface-base rounded-xl border border-dashed border-surface-border">
                        <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-surface-subtle flex items-center justify-center text-muted-400">
                            <x-komponen.ikon nama="photo" kelas="w-6 h-6" />
                        </div>
                        <p class="text-xs font-bold text-ink-900">Belum Ada Banner Hero Dinamis</p>
                        <p class="text-[11px] text-muted-600 mt-1 mb-4">Situs saat ini menampilkan banner hero bawaan. Klik tombol di bawah untuk menambah banner dinamis baru.</p>
                        <button @click="modalTambahHero = true" type="button" class="px-4 py-2 bg-navy-950 text-white rounded-lg text-xs font-bold">
                            <span class="inline-flex items-center gap-1.5"><x-komponen.ikon nama="plus" kelas="w-3.5 h-3.5" /> Tambah Banner Pertama</span>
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
                                            <span class="text-[9px] font-extrabold text-gold-400 bg-black/50 px-1.5 py-0.5 rounded border border-gold-500/30 inline-flex items-center gap-1"><x-komponen.ikon nama="kilat" kelas="w-3 h-3 text-gold-400" /> Terkonversi WebP</span>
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
                <x-komponen.ikon nama="menu" kelas="w-5 h-5 text-navy-950" />
                Akses Cepat Modul Konten CMS
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                {{-- Modul: Galeri Foto --}}
                <div class="bg-white rounded-2xl border border-surface-border p-6 hover:shadow-md transition-all duration-200 flex flex-col justify-between group">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-gold-100 text-gold-700 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <x-komponen.ikon nama="photo" kelas="w-6 h-6" />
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
                            <x-komponen.ikon nama="newspaper" kelas="w-6 h-6" />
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
                            <x-komponen.ikon nama="academic" kelas="w-6 h-6" />
                        </div>
                        <h3 class="text-base font-bold text-ink-900 mb-1">Program Layanan Pendidikan</h3>
                        <p class="text-xs text-muted-600 leading-relaxed mb-4">
                            Kelola deskripsi ringkas & lengkap untuk Paket A (SD), Paket B (SMP), dan Paket C (SMA) pendidikan kesetaraan PKBM.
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
                            <x-komponen.ikon nama="help" kelas="w-6 h-6" />
                        </div>
                        <h3 class="text-base font-bold text-ink-900 mb-1">Pertanyaan FAQ Publik</h3>
                        <p class="text-xs text-muted-600 leading-relaxed mb-4">
                            Kelola daftar pertanyaan umum calon murid/masyarakat beserta jawabannya untuk ditampilkan pada accordion FAQ landing page.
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
                            <x-komponen.ikon nama="mail" kelas="w-6 h-6" />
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
                            <x-komponen.ikon nama="newspaper" kelas="w-4 h-4 text-muted-500" />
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
                                            <x-komponen.ikon nama="edit" kelas="w-4 h-4" />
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
                            <x-komponen.ikon nama="mail" kelas="w-4 h-4 text-muted-500" />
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

        {{-- TAB 4: INTEGRASI VISION AI & EKSTRAKSI DOKUMEN --}}
        <div x-show="tabAktif === 'ai'" x-cloak x-data="{
            sedangMenguji: false,
            pesanUji: null,
            statusUji: null,
            lihatKey: false,
            apiKeyInput: '{{ setting('gemini_api_key', config('services.gemini.api_key', '')) }}',
            modelInput: '{{ \App\Services\LayananEkstraksiDokumen::ambilModel() }}',
            ujiKoneksi() {
                this.sedangMenguji = true;
                this.pesanUji = null;
                this.statusUji = null;

                fetch('{{ route('admin.pengaturan.uji_ai') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        api_key: this.apiKeyInput,
                        model: this.modelInput
                    })
                })
                .then(res => window.parseJsonResponAman(res))
                .then(res => {
                    this.sedangMenguji = false;
                    this.statusUji = res.body.sukses ? 'sukses' : 'gagal';
                    this.pesanUji = res.body.pesan;
                })
                .catch(err => {
                    this.sedangMenguji = false;
                    this.statusUji = 'gagal';
                    this.pesanUji = 'Gagal menghubungi server: ' + err.message;
                });
            }
        }">
            <form method="POST" action="{{ route('admin.cms.pengaturan.update') }}">
                @csrf

                {{-- Kartu Konfigurasi Utama AI --}}
                <div class="bg-white rounded-xl border border-surface-border p-6 mb-8 shadow-xs space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-surface-border pb-4">
                        <div class="flex items-center gap-2.5">
                            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                                <x-komponen.ikon nama="sparkles" kelas="w-5 h-5" />
                            </div>
                            <div>
                                <h2 class="font-bold text-ink-900 text-base">Konfigurasi Vision AI (Google Gemini Multimodal)</h2>
                                <p class="text-xs text-muted-600">Digunakan untuk ekstraksi data otomatis dari foto Kartu Keluarga, Akta Kelahiran, dan Ijazah ke Buku Induk.</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold {{ setting('gemini_api_key', config('services.gemini.api_key')) ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                            <span class="w-2 h-2 rounded-full {{ setting('gemini_api_key', config('services.gemini.api_key')) ? 'bg-emerald-600' : 'bg-amber-600' }}"></span>
                            {{ setting('gemini_api_key', config('services.gemini.api_key')) ? 'Kunci API Terpasang' : 'Kunci API Belum Diisi' }}
                        </span>
                    </div>

                    {{-- Form Input API Key --}}
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-ink-900 uppercase tracking-wider mb-1.5">
                                Kunci API Google Gemini (Gemini API Key)
                            </label>
                            <div class="relative">
                                <input :type="lihatKey ? 'text' : 'password'"
                                       name="gemini_api_key"
                                       x-model="apiKeyInput"
                                       placeholder="Tempelkan Kunci API AI Studio di sini"
                                       class="w-full pl-3.5 pr-24 py-2.5 text-xs font-mono border border-surface-border rounded-lg bg-surface-base text-ink-900 focus:outline-none focus:border-ink-900">
                                <button type="button"
                                        @click="lihatKey = !lihatKey"
                                        class="absolute right-3 top-2.5 text-xs font-semibold text-muted-500 hover:text-ink-900 transition-colors">
                                    <span x-text="lihatKey ? 'Sembunyikan' : 'Lihat'"></span>
                                </button>
                            </div>
                            <p class="text-[11px] text-muted-500 mt-1.5">
                                Kunci API disimpan secara aman di basis data SIMPIKAT dan dapat diubah sewaktu-waktu tanpa mengubah file kodingan.
                            </p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-ink-900 uppercase tracking-wider mb-1.5">
                                Model Vision AI yang Digunakan
                            </label>
                            <select name="gemini_model"
                                    x-model="modelInput"
                                    class="w-full sm:w-80 px-3.5 py-2.5 text-xs border border-surface-border rounded-lg bg-surface-base text-ink-900 focus:outline-none focus:border-ink-900">
                                <option value="gemini-3.8-flash">Gemini 3.8 Flash (Generasi Terbaru, Rekomendasi Utama)</option>
                                <option value="gemini-3.5-flash">Gemini 3.5 Flash (Cepat &amp; Cerdas)</option>
                                <option value="gemini-3.5-flash-lite">Gemini 3.5 Flash Lite (Paling Ringan dan Cepat)</option>
                            </select>
                            <p class="text-[11px] text-muted-500 mt-1.5">
                                Model seri Flash memiliki kuota gratis resmi Google sebesar 1.500 pemindaian dokumen per hari (Rp 0).
                            </p>
                        </div>

                        {{-- Tombol Uji Koneksi --}}
                        <div class="pt-2">
                            <button type="button"
                                    @click="ujiKoneksi()"
                                    :disabled="sedangMenguji"
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-surface-subtle hover:bg-surface-muted text-ink-900 border border-surface-border text-xs font-bold transition-all shadow-2xs disabled:opacity-60 cursor-pointer">
                                <x-komponen.ikon nama="refresh" kelas="w-3.5 h-3.5" ::class="sedangMenguji ? 'animate-spin' : ''" />
                                <span x-text="sedangMenguji ? 'Sedang Menguji Koneksi API' : 'Uji Koneksi Kunci API Sekarang'"></span>
                            </button>

                            {{-- Hasil Pengujian --}}
                            <div x-show="pesanUji" x-cloak class="mt-3 p-3 rounded-lg text-xs font-medium border"
                                 :class="statusUji === 'sukses' ? 'bg-emerald-50 text-emerald-900 border-emerald-200' : 'bg-rose-50 text-rose-900 border-rose-200'">
                                <div class="flex items-start gap-2">
                                    <span class="inline-flex items-center gap-1 font-bold shrink-0">
                                        <template x-if="statusUji === 'sukses'">
                                            <x-komponen.ikon nama="centang" kelas="w-3.5 h-3.5 text-emerald-600 inline" />
                                        </template>
                                        <template x-if="statusUji !== 'sukses'">
                                            <x-komponen.ikon nama="silang" kelas="w-3.5 h-3.5 text-rose-600 inline" />
                                        </template>
                                        <span x-text="statusUji === 'sukses' ? 'Berhasil:' : 'Gagal:'"></span>
                                    </span>
                                    <span x-text="pesanUji"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Tombol Simpan --}}
                    <div class="pt-4 border-t border-surface-border flex items-center justify-end">
                        <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check">
                            Simpan Pengaturan Vision AI
                        </x-komponen.ui.tombol>
                    </div>
                </div>
            </form>

            {{-- Kartu Panduan Memperoleh Kunci API Gratis --}}
            <div class="bg-amber-50/70 rounded-xl border border-amber-200 p-6 shadow-xs">
                <div class="flex items-center gap-2 mb-3">
                    <x-komponen.ikon nama="information-circle" kelas="w-5 h-5 text-amber-700 shrink-0" />
                    <h3 class="font-bold text-ink-900 text-sm">Cara Memperoleh Kunci API Google Gemini Gratis (Rp 0)</h3>
                </div>
                <div class="space-y-2 text-xs text-amber-950 leading-relaxed">
                    <p>Ikuti 4 langkah mudah berikut untuk mendapatkan Kunci API resmi langsung dari Google AI Studio:</p>
                    <ol class="list-decimal list-inside space-y-1.5 pl-1 font-medium">
                        <li>Buka peramban dan kunjungi situs resmi Google AI Studio: <a href="https://aistudio.google.com/app/apikey" target="_blank" class="text-blue-700 underline font-bold">aistudio.google.com/app/apikey</a>.</li>
                        <li>Masuk (Sign in) menggunakan akun Google atau Gmail yang Anda miliki.</li>
                        <li>Klik tombol biru bertuliskan <strong>"Create API key"</strong>, lalu pilih proyek baru atau proyek default.</li>
                        <li>Salin kunci yang muncul (diawali dengan <code class="font-mono bg-white px-1.5 py-0.5 rounded border border-amber-300">AIzaSy</code>), lalu tempelkan ke kolom input di atas dan klik <strong>Simpan</strong>.</li>
                    </ol>
                </div>
            </div>
        </div>

        {{-- MODAL TAMBAH BANNER HERO DINAMIS --}}
        <div x-show="modalTambahHero" x-cloak class="fixed inset-0 z-[500] overflow-y-auto bg-black/75 flex items-center justify-center p-4">
            <div @click.outside="modalTambahHero = false" class="bg-white rounded-2xl border border-surface-border w-full max-w-lg p-6 shadow-2xl">
                <div class="flex items-center justify-between border-b border-surface-border pb-3 mb-4">
                    <h3 class="font-bold text-ink-900 text-base">Tambah Banner Hero Dinamis Baru</h3>
                    <button type="button" @click="modalTambahHero = false" class="text-muted-400 hover:text-ink-900 p-1 rounded-lg hover:bg-surface-subtle transition-colors"><x-komponen.ikon nama="silang" kelas="w-5 h-5" /></button>
                </div>

                <form method="POST" action="{{ route('admin.cms.galeri.simpan') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="tipe" value="hero_slide">

                    <div>
                        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1">Judul Banner Slide</label>
                        <input type="text" name="judul" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none focus:border-ink-900" placeholder="Misal: Raih Ijazah Kesetaraan Resmi Kemendikbudristek" required>
                    </div>

                    <div>
                        @include('komponen.ui.drag-drop-upload', [
                            'name' => 'gambar',
                            'label' => 'Foto Banner (Otomatis Dikonversi ke WebP)',
                            'required' => true,
                            'aspectRatio' => '16:9',
                            'height' => 'h-36',
                            'hint' => 'Rasio 16:9 disarankan untuk Banner Hero. Format: JPG, PNG, WebP'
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
                        <input type="number" name="urutan" min="1" value="{{ old('urutan', $urutanHeroBerikutnya ?? 1) }}" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none focus:border-ink-900" required>
                        @error('urutan')
                            <p class="text-[11px] text-rose-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-[11px] text-muted-500 mt-1">
                            Urutan berikutnya yang tersedia: <span class="font-bold text-ink-900">#{{ $urutanHeroBerikutnya ?? 1 }}</span>. Jika Anda memilih nomor yang sudah dipakai banner lain, urutan banner lama otomatis digeser ke bawah agar tidak ada duplikasi.
                        </p>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-surface-border">
                        <x-komponen.ui.tombol tipe="button" @click="modalTambahHero = false" varian="ghost" ukuran="sm" label="Batal" />
                        <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Simpan Banner WebP" />
                    </div>
                </form>
            </div>
        </div>

        {{-- MODAL EDIT BANNER HERO DINAMIS --}}
        <div x-show="modalEditHero" x-cloak class="fixed inset-0 z-[500] overflow-y-auto bg-black/75 flex items-center justify-center p-4">
            <div @click.outside="modalEditHero = false" class="bg-white rounded-2xl border border-surface-border w-full max-w-lg p-6 shadow-2xl">
                <div class="flex items-center justify-between border-b border-surface-border pb-3 mb-4">
                    <h3 class="font-bold text-ink-900 text-base">Edit Banner Hero</h3>
                    <button type="button" @click="modalEditHero = false" class="text-muted-400 hover:text-ink-900 p-1 rounded-lg hover:bg-surface-subtle transition-colors"><x-komponen.ikon nama="silang" kelas="w-5 h-5" /></button>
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
                        @include('komponen.ui.drag-drop-upload', [
                            'name' => 'gambar',
                            'label' => 'Ganti Foto Banner (Opsional - WebP)',
                            'required' => false,
                            'aspectRatio' => '16:9',
                            'height' => 'h-36',
                            'hint' => 'Rasio 16:9 disarankan untuk Banner Hero. Format: JPG, PNG, WebP'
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
                        <input type="number" name="urutan" min="1" max="{{ isset($heroSlides) && $heroSlides->count() > 0 ? $heroSlides->count() : 1 }}" x-model="editHeroItem.urutan" class="w-full px-3 py-2 text-xs border border-surface-border rounded-lg bg-white focus:outline-none focus:border-ink-900" required>
                        @error('urutan')
                            <p class="text-[11px] text-rose-600 font-semibold mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-[11px] text-muted-500 mt-1">
                            Rentang urutan aktif: <span class="font-bold text-ink-900">#1 s.d. #{{ isset($heroSlides) && $heroSlides->count() > 0 ? $heroSlides->count() : 1 }}</span>. Mengubah ke nomor yang sudah dipakai akan menggeser urutan banner lainnya secara otomatis.
                        </p>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-surface-border">
                        <x-komponen.ui.tombol tipe="button" @click="modalEditHero = false" varian="ghost" ukuran="sm" label="Batal" />
                        <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Perbarui Banner" />
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
