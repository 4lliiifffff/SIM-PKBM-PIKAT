<!DOCTYPE html>
<html lang="id" class="admin-app-shell">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul_halaman', 'Dashboard') - {{ ucfirst(str_replace('_', ' ', auth()->user()->peran)) }} | {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</title>

    {{-- Favicon Standar Terpadu SIMPIKAT --}}
    @include('komponen.meta-favicon')

    {{-- Fonts (Non-blocking Asynchronous Loading with Swap) --}}
    <link rel="preconnect" href="https://api.fontshare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://api.fontshare.com/v2/css?f[]=satoshi@900,700,500,400,300&display=swap">
    <link rel="stylesheet" href="https://api.fontshare.com/v2/css?f[]=satoshi@900,700,500,400,300&display=swap" media="print" onload="this.media='all'">
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600;700&display=swap" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://api.fontshare.com/v2/css?f[]=satoshi@900,700,500,400,300&display=swap">
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Geist:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600;700&display=swap">
    </noscript>

    {{-- Tailwind CSS + App CSS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])



    @stack('styles')
    @stack('head')
</head>
<body class="admin-app-shell h-dvh overflow-hidden font-sans antialiased bg-[var(--surface-bg)] text-[var(--text-primary)]"
      x-data="{
          sidebarOpen: false,
          sidebarMinimized: localStorage.getItem('adminSidebarMinimized') === 'true',
          commandPaletteOpen: false,
          searchQuery: '',
          loaded: false,
          menuItems: [
              @if(auth()->user()->isAdmin())
                  { nama: 'Dashboard Admin', url: '{{ route('admin.dashboard') }}', kategori: 'Utama' },
                  { nama: 'Manajemen Pengguna (SDM & Akun)', url: '{{ route('admin.pengguna.index') }}', kategori: 'Administrator' },
                  { nama: 'Tambah Pengguna Baru', url: '{{ route('admin.pengguna.buat') }}', kategori: 'Administrator' },
                  { nama: 'Log Audit Aktivitas Sistem', url: '{{ route('admin.log_audit.index') }}', kategori: 'Administrator' },
                  { nama: 'Status & Pemeliharaan Cache Sistem', url: '{{ route('admin.sistem.status') }}', kategori: 'Administrator' },
                  { nama: 'Buku Induk Register', url: '{{ route('admin.buku_induk.index') }}', kategori: 'Murid' },
                  { nama: 'Penerimaan Murid Baru (PMB)', url: '{{ route('admin.pmb.index') }}', kategori: 'Pendaftaran' },
                  { nama: 'Master Data Akademik & Rombel', url: '{{ route('admin.akademik.index') }}', kategori: 'Akademik' },
                  { nama: 'Kartu Pelajar Digital', url: '{{ route('admin.kartu_pelajar.index') }}', kategori: 'Akademik' },
                  { nama: 'Kas & Keuangan Sederhana', url: '{{ route('admin.keuangan.index') }}', kategori: 'Keuangan' },
                  { nama: 'Penggajian & Honorarium Tutor', url: '{{ route('admin.penggajian.index') }}', kategori: 'Keuangan' },
                  { nama: 'Master SK Tarif Penggajian', url: '{{ route('admin.penggajian.sk.index') }}', kategori: 'Keuangan' },
                  { nama: 'Kearsipan Bundel LPJ', url: '{{ route('admin.bosp.index') }}', kategori: 'Kearsipan' },
                  { nama: 'Kesiapan 8 Standar Akreditasi', url: '{{ route('admin.akreditasi.dashboard') }}', kategori: 'Akreditasi' },
                  { nama: 'Inbox Pesan Masuk', url: '{{ route('admin.inbox.index') }}', kategori: 'Komunikasi' },
                  { nama: 'Berita & Pengumuman (CMS)', url: '{{ route('admin.cms.postingan.index') }}', kategori: 'CMS Website' },
                  { nama: 'Program Pendidikan (CMS)', url: '{{ route('admin.cms.program.index') }}', kategori: 'CMS Website' },
                  { nama: 'Pertanyaan FAQ (CMS)', url: '{{ route('admin.cms.faq.index') }}', kategori: 'CMS Website' },
                  { nama: 'Pengaturan Website', url: '{{ route('admin.cms.pengaturan.index') }}', kategori: 'Sistem' },
                  { nama: 'Edit Profil Saya', url: '{{ route('admin.profil.index') }}', kategori: 'Pengguna' },
              @elseif(auth()->user()->peran === 'kepala_sekolah')
                  { nama: 'Dashboard Pimpinan', url: '{{ route('kepala_sekolah.dashboard') }}', kategori: 'Utama' },
                  { nama: 'Pemantauan Akademik & Rombel', url: '{{ route('kepala_sekolah.akademik') }}', kategori: 'Akademik' },
                  { nama: 'Laporan Keuangan & LPJ', url: '{{ route('kepala_sekolah.keuangan') }}', kategori: 'Keuangan' },
                  { nama: 'Kesiapan 8 Standar Akreditasi', url: '{{ route('kepala_sekolah.akreditasi') }}', kategori: 'Akreditasi' },
                  { nama: 'Edit Profil Saya', url: '{{ route('kepala_sekolah.profil.index') }}', kategori: 'Pengguna' },
              @elseif(auth()->user()->peran === 'tutor')
                  { nama: 'Dashboard Tutor', url: '{{ route('tutor.dashboard') }}', kategori: 'Utama' },
                  { nama: 'Penilaian Murid', url: '{{ route('tutor.nilai') }}', kategori: 'Pembelajaran' },
                  { nama: 'Edit Profil Saya', url: '{{ route('tutor.profil.index') }}', kategori: 'Sistem' },
              @elseif(auth()->user()->isMurid())
                  { nama: 'Dashboard Murid', url: '{{ route('murid.dashboard') }}', kategori: 'Utama' },
                  { nama: 'e-Rapor Digital', url: '{{ route('murid.raport') }}', kategori: 'Akademik' },
                  { nama: 'Kartu Pelajar', url: '{{ route('murid.kartu') }}', kategori: 'Akademik' },
                  { nama: 'Edit Profil Saya', url: '{{ route('murid.profil.index') }}', kategori: 'Sistem' },
              @elseif(auth()->user()->peran === 'orang_tua')
                  { nama: 'Dashboard Orang Tua', url: '{{ route('orangtua.dashboard') }}', kategori: 'Utama' },
                  { nama: 'Hasil Belajar Anak', url: '{{ route('orangtua.perkembangan') }}', kategori: 'Perkembangan' },
                  { nama: 'Kehadiran Anak', url: '{{ route('orangtua.kehadiran') }}', kategori: 'Perkembangan' },
                  { nama: 'Edit Profil Saya', url: '{{ route('orangtua.profil.index') }}', kategori: 'Sistem' },
              @endif
              @if(auth()->user()->peran !== 'orang_tua')
                  { nama: 'Buka Presensi Pikat (SSO Otomatis)', url: '{{ route('sso.ke-presensi') }}', kategori: 'Ekosistem' },
              @endif
              { nama: 'Buka Lapor Pikat (SSO Pengaduan)', url: '{{ route('sso.ke-lapor') }}', kategori: 'Ekosistem' }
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

    {{-- Preloader Premium PKBM Pikat --}}
    @include('komponen.preloader', ['subtitle' => 'Sistem Informasi Manajemen'])

    <div class="flex h-full min-h-0 overflow-hidden">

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
        @include('layouts.partials.sidebar')

        {{-- Main Content Wrapper --}}
        <div class="flex-1 flex flex-col min-w-0 min-h-0 overflow-hidden"
             :class="[
                sidebarMinimized ? 'lg:pl-20' : 'lg:pl-64',
                loaded ? 'transition-all duration-300' : ''
             ]">

            {{-- Navbar --}}
            @include('layouts.partials.navbar')

            {{-- Main Content (Satu-satunya scroll container vertikal pada App Shell) --}}
            <main class="flex-1 min-h-0 overflow-x-clip overflow-y-auto overscroll-y-contain bg-[var(--surface-bg)] p-4 sm:p-8">

                {{-- Flash Notifications Terpadu --}}
                @include('komponen.ui.notifikasi-alert')

                {{-- Konten Halaman --}}
                <div class="max-w-[1600px] mx-auto">
                    @yield('konten')
                </div>

            </main>
        </div>
    </div>

    {{-- Modal Spotlight Search Terpadu Global (Ctrl + K) --}}
    @include('komponen.ui.modal-spotlight-search')

    {{-- Modal Konfirmasi Global Terpadu SIMPIKAT --}}
    <x-komponen.ui.modal-konfirmasi id="global-konfirmasi" />

    {{-- Global Auto-Validation & Safe JSON Fetch Helper --}}
    <script>
        window.parseJsonResponAman = async (res) => {
            const rawText = await res.text();
            let parsed = null;
            try {
                parsed = rawText ? JSON.parse(rawText) : {};
            } catch (e) {
                if (res.redirected && res.url && res.url.includes('/masuk')) {
                    return {
                        status: 401,
                        body: { sukses: false, pesan: 'Sesi login Anda telah berakhir. Silakan muat ulang halaman dan masuk kembali.' }
                    };
                }
                if (res.status === 413) {
                    return {
                        status: 413,
                        body: { sukses: false, pesan: 'Ukuran berkas terlalu besar untuk diproses server (HTTP 413). Gunakan berkas di bawah 5 MB.' }
                    };
                }
                if (res.status === 419) {
                    return {
                        status: 419,
                        body: { sukses: false, pesan: 'Sesi halaman (token CSRF) telah kedaluwarsa. Silakan muat ulang halaman lalu coba lagi.' }
                    };
                }
                if (res.status === 502 || res.status === 504) {
                    return {
                        status: res.status,
                        body: { sukses: false, pesan: `Waktu pemrosesan server habis atau gateway bermasalah (HTTP ${res.status}). Silakan coba lagi.` }
                    };
                }
                return {
                    status: res.status || 500,
                    body: { sukses: false, pesan: `Server mengembalikan respons non-JSON (HTTP ${res.status}). Silakan muat ulang halaman atau periksa konfigurasi server.` }
                };
            }

            if (parsed && !parsed.pesan && parsed.message) {
                parsed.pesan = parsed.message;
            }
            if (parsed && parsed.errors && typeof parsed.errors === 'object') {
                const firstErr = Object.values(parsed.errors).flat()[0];
                if (firstErr) {
                    parsed.pesan = firstErr;
                }
            }

            return { status: res.status, body: parsed || {} };
        };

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
