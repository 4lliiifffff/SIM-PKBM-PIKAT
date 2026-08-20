<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul_halaman', 'Dashboard') — {{ ucfirst(str_replace('_', ' ', auth()->user()->peran)) }} | {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</title>

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://api.fontshare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://api.fontshare.com/v2/css?f[]=satoshi@900,700,500,400,300&display=swap">
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Tailwind CSS + App CSS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])



    @stack('styles')
    @stack('head')
</head>
<body class="font-sans antialiased bg-[var(--surface-bg)] text-[var(--text-primary)]"
      x-data="{
          sidebarOpen: false,
          sidebarMinimized: localStorage.getItem('adminSidebarMinimized') === 'true',
          commandPaletteOpen: false,
          searchQuery: '',
          loaded: false,
          menuItems: [
              @if(auth()->user()->isAdmin())
                  { nama: 'Dashboard Admin', url: '{{ route('admin.dashboard') }}', kategori: 'Utama' },
                  @if(auth()->user()->isSuperAdmin())
                      { nama: 'Manajemen Pengguna (User Management)', url: '{{ route('admin.pengguna.index') }}', kategori: 'Super Admin' },
                      { nama: 'Tambah Pengguna Baru', url: '{{ route('admin.pengguna.buat') }}', kategori: 'Super Admin' },
                      { nama: 'Log Audit Aktivitas Sistem', url: '{{ route('admin.log_audit.index') }}', kategori: 'Super Admin' },
                      { nama: 'Status & Pemeliharaan Cache Sistem', url: '{{ route('admin.sistem.status') }}', kategori: 'Super Admin' },
                  @endif
                  { nama: 'Buku Induk Register', url: '{{ route('admin.buku_induk.index') }}', kategori: 'Siswa' },
                  { nama: 'Penerimaan Murid Baru (PMB)', url: '{{ route('admin.pmb.index') }}', kategori: 'Pendaftaran' },
                  { nama: 'Master Data Akademik & Rombel', url: '{{ route('admin.akademik.index') }}', kategori: 'Akademik' },
                  { nama: 'Kartu Pelajar Digital', url: '{{ route('admin.kartu_pelajar.index') }}', kategori: 'Akademik' },
                  { nama: 'Inbox Pesan Masuk', url: '{{ route('admin.inbox.index') }}', kategori: 'Komunikasi' },
                  { nama: 'Berita & Pengumuman (CMS)', url: '{{ route('admin.cms.postingan.index') }}', kategori: 'CMS Website' },
                  { nama: 'Program Pendidikan (CMS)', url: '{{ route('admin.cms.program.index') }}', kategori: 'CMS Website' },
                  { nama: 'Pertanyaan FAQ (CMS)', url: '{{ route('admin.cms.faq.index') }}', kategori: 'CMS Website' },
                  { nama: 'Pengaturan Website', url: '{{ route('admin.cms.pengaturan.index') }}', kategori: 'Sistem' },
                  { nama: 'Edit Profil Saya', url: '{{ route('admin.profil.index') }}', kategori: 'Pengguna' }
              @elseif(auth()->user()->peran === 'tutor')
                  { nama: 'Dashboard Tutor', url: '{{ route('tutor.dashboard') }}', kategori: 'Utama' },
                  { nama: 'Penilaian Siswa', url: '{{ route('tutor.nilai') }}', kategori: 'Pembelajaran' },
                  { nama: 'Edit Profil Saya', url: '{{ route('tutor.profil.index') }}', kategori: 'Sistem' }
              @elseif(auth()->user()->peran === 'peserta_didik')
                  { nama: 'Dashboard Siswa', url: '{{ route('siswa.dashboard') }}', kategori: 'Utama' },
                  { nama: 'e-Raport', url: '{{ route('siswa.raport') }}', kategori: 'Akademik' },
                  { nama: 'Kartu Pelajar', url: '{{ route('siswa.kartu') }}', kategori: 'Akademik' },
                  { nama: 'Edit Profil Saya', url: '{{ route('siswa.profil.index') }}', kategori: 'Sistem' }
              @elseif(auth()->user()->peran === 'orang_tua')
                  { nama: 'Dashboard Orang Tua', url: '{{ route('orangtua.dashboard') }}', kategori: 'Utama' },
                  { nama: 'Hasil Belajar Anak', url: '{{ route('orangtua.perkembangan') }}', kategori: 'Perkembangan' },
                  { nama: 'Kehadiran Anak', url: '{{ route('orangtua.kehadiran') }}', kategori: 'Perkembangan' },
                  { nama: 'Edit Profil Saya', url: '{{ route('orangtua.profil.index') }}', kategori: 'Sistem' }
              @elseif(auth()->user()->peran === 'asesor')
                  { nama: 'Dashboard Asesmen', url: '{{ route('asesor.dashboard') }}', kategori: 'Utama' },
                  { nama: 'Standar 1 - SKL', url: '{{ route('asesor.standar.tampil', 1) }}', kategori: 'Akreditasi' },
                  { nama: 'Standar 2 - Isi', url: '{{ route('asesor.standar.tampil', 2) }}', kategori: 'Akreditasi' },
                  { nama: 'Standar 3 - Proses', url: '{{ route('asesor.standar.tampil', 3) }}', kategori: 'Akreditasi' },
                  { nama: 'Standar 4 - PTK', url: '{{ route('asesor.standar.tampil', 4) }}', kategori: 'Akreditasi' },
                  { nama: 'Standar 5 - Sarpras', url: '{{ route('asesor.standar.tampil', 5) }}', kategori: 'Akreditasi' },
                  { nama: 'Standar 6 - Pengelolaan', url: '{{ route('asesor.standar.tampil', 6) }}', kategori: 'Akreditasi' },
                  { nama: 'Standar 7 - Pembiayaan', url: '{{ route('asesor.standar.tampil', 7) }}', kategori: 'Akreditasi' },
                  { nama: 'Standar 8 - Penilaian', url: '{{ route('asesor.standar.tampil', 8) }}', kategori: 'Akreditasi' },
                  { nama: 'Buku Induk Warga Belajar', url: '{{ route('asesor.buku_induk.index') }}', kategori: 'Audit' },
                  { nama: 'Berita Acara & Lembar Hasil Asesmen', url: '{{ route('asesor.laporan.index') }}', kategori: 'Laporan' }
              @endif
          ],
          get filteredMenuItems() {
              if (!this.searchQuery.trim()) return this.menuItems;
              const q = this.searchQuery.toLowerCase();
              return this.menuItems.filter(item => item.nama.toLowerCase().includes(q) || item.kategori.toLowerCase().includes(q));
          },
          toggleMinimize() {
              this.sidebarMinimized = !this.sidebarMinimized;
              localStorage.setItem('adminSidebarMinimized', this.sidebarMinimized);
          },
          init() {
              this.$nextTick(() => {
                  this.loaded = true;
              });
              window.addEventListener('keydown', (e) => {
                  if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
                      e.preventDefault();
                      this.commandPaletteOpen = !this.commandPaletteOpen;
                      if (this.commandPaletteOpen) {
                          this.$nextTick(() => this.$refs.commandSearchInput?.focus());
                      }
                  }
                  if (e.key === 'Escape' && this.commandPaletteOpen) {
                      this.commandPaletteOpen = false;
                  }
              });
          }
      }">

    <div class="flex h-screen overflow-hidden">

        {{-- Mobile Sidebar Backdrop --}}
        <div x-show="sidebarOpen"
             x-cloak
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="sidebarOpen = false"
             class="fixed inset-0 bg-slate-900/70 z-[45] lg:hidden">
        </div>

        {{-- Sidebar --}}
        @include('admin.partials.sidebar')

        {{-- Main Content Wrapper --}}
        <div class="flex-1 flex flex-col overflow-hidden"
             :class="[
                sidebarMinimized ? 'lg:pl-20' : 'lg:pl-64',
                loaded ? 'transition-all duration-300' : ''
             ]">

            {{-- Navbar --}}
            @include('admin.partials.navbar')

            {{-- Main Content --}}
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-[var(--surface-bg)] p-4 sm:p-8"
                  x-show="loaded"
                  x-cloak
                  x-transition:enter="transition opacity ease-out duration-500"
                  x-transition:enter-start="opacity-0 translate-y-4"
                  x-transition:enter-end="opacity-100 translate-y-0">

                {{-- Flash Notifications --}}
                @if(session('sukses') || session('error') || session('peringatan') || session('info') || session('pesan_sukses') || session('pesan_error'))
                    <div class="mb-6 space-y-3">
                        @if(session('sukses') || session('pesan_sukses'))
                            <div x-data="{ show: true }"
                                 x-init="setTimeout(() => show = false, 5000)"
                                 x-show="show"
                                 x-transition:leave="transition ease-in duration-300"
                                 x-transition:leave-start="opacity-100"
                                 x-transition:leave-end="opacity-0"
                                 class="alert alert-sukses">
                                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <p class="flex-1 font-semibold text-xs sm:text-sm">{{ session('sukses') ?? session('pesan_sukses') }}</p>
                                <button @click="show = false" class="flex-shrink-0 opacity-60 hover:opacity-100 transition-opacity">✕</button>
                            </div>
                        @endif

                        @if(session('error') || session('pesan_error'))
                            <div x-data="{ show: true }"
                                 x-init="setTimeout(() => show = false, 7000)"
                                 x-show="show"
                                 x-transition:leave="transition ease-in duration-300"
                                 x-transition:leave-start="opacity-100"
                                 x-transition:leave-end="opacity-0"
                                 class="alert alert-bahaya">
                                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                </svg>
                                <p class="flex-1 font-semibold text-xs sm:text-sm">{{ session('error') ?? session('pesan_error') }}</p>
                                <button @click="show = false" class="flex-shrink-0 opacity-60 hover:opacity-100 transition-opacity">✕</button>
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Konten Halaman --}}
                <div class="max-w-[1600px] mx-auto">
                    @yield('konten')
                </div>

            </main>
        </div>
    </div>

    {{-- Command Palette Modal (Ctrl + K) --}}
    <div x-show="commandPaletteOpen" x-cloak
         @click.self="commandPaletteOpen = false"
         class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/70"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">

        <div class="bg-white border border-slate-200 w-full max-w-2xl rounded-3xl shadow-2xl overflow-hidden transform transition-all"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95 -translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 -translate-y-4">

            {{-- Input Header --}}
            <div class="relative flex items-center px-6 py-4 border-b border-slate-100 bg-slate-50/50">
                <svg class="w-5 h-5 text-slate-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input x-ref="commandSearchInput"
                       x-model="searchQuery"
                       type="text"
                       placeholder="Pindah ke menu... (ketik kata kunci misal: pmb, buku induk, berita, faq)"
                       class="w-full bg-transparent text-sm font-semibold text-slate-800 placeholder-slate-400 focus:outline-none" />
                <button @click="commandPaletteOpen = false; searchQuery = ''" class="text-xs font-bold text-slate-400 hover:text-slate-600 px-2 py-1 bg-slate-200/60 rounded-lg">
                    ESC
                </button>
            </div>

            {{-- Result List --}}
            <div class="max-h-96 overflow-y-auto p-3 space-y-1">
                <template x-for="item in filteredMenuItems" :key="item.url">
                    <a :href="item.url"
                       class="flex items-center justify-between px-4 py-3 rounded-2xl hover:bg-slate-100 group transition-all">
                        <div>
                            <p class="text-xs font-bold text-slate-800 group-hover:text-navy-900 transition-colors" x-text="item.nama"></p>
                            <p class="text-[10px] font-medium text-slate-400" x-text="item.kategori"></p>
                        </div>
                        <span class="text-[10px] font-black text-slate-400 group-hover:text-navy-900 tracking-widest uppercase opacity-0 group-hover:opacity-100 transition-opacity">
                            Buka →
                        </span>
                    </a>
                </template>
                <div x-show="filteredMenuItems.length === 0" class="py-8 text-center text-slate-400 text-xs">
                    Tidak ada menu yang cocok dengan "<span x-text="searchQuery"></span>"
                </div>
            </div>

            <div class="px-6 py-2.5 bg-slate-50 border-t border-slate-100 text-[10px] text-slate-400 flex items-center justify-between font-medium">
                <span>Pencarian Cepat Sistem SIMPIKAT</span>
                <span>Shortcut <kbd class="px-1.5 py-0.5 bg-white border rounded text-[9px] font-mono">Ctrl + K</kbd></span>
            </div>
        </div>
    </div>

    {{-- Global Auto-Validation for Date Ranges --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const syncDatePairs = [
                { start: 'tanggal_mulai', end: 'tanggal_selesai' },
                { start: 'tanggal_mou', end: 'tanggal_berakhir' },
                { start: 'periode_mulai', end: 'periode_selesai' },
                { start: 'tanggal_penetapan', end: 'tanggal_revisi' }
            ];

            const attachDateRangeSync = (container) => {
                syncDatePairs.forEach(pair => {
                    const startInputs = container.querySelectorAll(`input[name="${pair.start}"], input[id*="${pair.start}"]`);
                    startInputs.forEach(startInput => {
                        const form = startInput.closest('form') || container;
                        const endInput = form.querySelector(`input[name="${pair.end}"], input[id*="${pair.end}"]`);
                        if (startInput && endInput) {
                            const sync = () => {
                                if (startInput.value) {
                                    endInput.min = startInput.value;
                                    if (endInput.value && endInput.value < startInput.value) {
                                        endInput.value = startInput.value;
                                    }
                                } else {
                                    endInput.removeAttribute('min');
                                }
                            };
                            startInput.addEventListener('change', sync);
                            startInput.addEventListener('input', sync);
                            sync();
                        }
                    });
                });
            };

            attachDateRangeSync(document);

            document.querySelectorAll('dialog, div[x-data]').forEach(el => {
                const observer = new MutationObserver(() => attachDateRangeSync(el));
                observer.observe(el, { attributes: true, attributeFilter: ['open', 'class', 'style'] });
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
