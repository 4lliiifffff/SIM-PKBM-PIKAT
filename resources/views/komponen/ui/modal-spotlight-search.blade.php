{{--
    Komponen Modal Spotlight Search Terpadu Global SIMPIKAT (Ctrl + K)
    Standar Desain SIMPIKAT:
    - Mobile-first: Bottom Sheet Drawer di layar ponsel (rounded-t-[28px], grabber handle bar, thumb-friendly target min 44x44px).
    - Desktop: Dialog Top-Centered elegan (max-w-3xl, rounded-2xl, navigasi keyboard).
    - 100% Bebas backdrop-blur (overlay bg-black/65 murni).
    - Filter kategori no-scrollbar horizontal yang mulus.
    - Zero symbol clutter dan bebas karakter em-dash.
--}}
<div
    x-data="{
        buka: false,
        kueri: '',
        memuat: false,
        kategoriAktif: 'semua',
        hasil: {
            buku_induk: [],
            pmb: [],
            tutor: [],
            rombel: [],
            bosp: [],
            akreditasi: [],
            kemitraan: [],
            keuangan: [],
            akademik: [],
            sarpras: []
        },
        totalHasil: 0,
        timerDebounce: null,

        inisialisasi() {
            window.addEventListener('keydown', (e) => {
                if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                    e.preventDefault();
                    this.bukaModal();
                }
                if (e.key === 'Escape' && this.buka) {
                    this.tutupModal();
                }
            });
        },

        bukaModal() {
            this.buka = true;
            this.$nextTick(() => {
                this.$refs.inputPencarian.focus();
            });
        },

        tutupModal() {
            this.buka = false;
            this.kueri = '';
            this.totalHasil = 0;
            this.resetHasil();
        },

        resetHasil() {
            this.hasil = {
                buku_induk: [],
                pmb: [],
                tutor: [],
                rombel: [],
                bosp: [],
                akreditasi: [],
                kemitraan: [],
                keuangan: [],
                akademik: [],
                sarpras: []
            };
        },

        ketikKueri() {
            clearTimeout(this.timerDebounce);
            if (this.kueri.trim().length < 2) {
                this.resetHasil();
                this.totalHasil = 0;
                this.memuat = false;
                return;
            }

            this.memuat = true;
            this.timerDebounce = setTimeout(() => {
                this.jalankanPencarian();
            }, 200);
        },

        isiKueriSaran(teks) {
            this.kueri = teks;
            this.ketikKueri();
            this.$nextTick(() => {
                this.$refs.inputPencarian.focus();
            });
        },

        async jalankanPencarian() {
            try {
                const endpoint = @js(
                    auth()->user()?->isAsesor()
                        ? route('asesor.pencarian', [], false)
                        : (auth()->user()?->isKepalaSekolah() && ! auth()->user()?->isAdmin()
                            ? route('kepala_sekolah.pencarian.global', [], false)
                            : route('admin.pencarian.global', [], false))
                );
                const res = await fetch(`${endpoint}?q=${encodeURIComponent(this.kueri)}`);
                if (!res.ok) {
                    throw new Error(`HTTP ${res.status}`);
                }
                const data = await res.json();
                this.hasil = data.kategori || this.hasil;
                this.totalHasil = data.total_hasil || 0;
            } catch (err) {
                console.error('Gagal mengambil data pencarian:', err);
            } finally {
                this.memuat = false;
            }
        }
    }"
    x-init="inisialisasi()"
    @buka-spotlight.window="bukaModal()"
    class="relative z-50"
>
    {{-- Backdrop Hitam Polos Tanpa Efek Blur (bg-black/65) --}}
    <div
        x-show="buka"
        x-transition:enter="transition ease-out duration-250"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="tutupModal()"
        class="fixed inset-0 bg-black/65 z-50"
        style="display: none;"
    ></div>

    {{-- Kontainer Dialog Spotlight: Bottom Sheet di Mobile, Centered-Top di Desktop --}}
    <div
        x-show="buka"
        class="fixed inset-0 z-50 flex items-end sm:items-start justify-center p-0 sm:p-4 md:p-6 sm:pt-14 md:pt-16 pointer-events-none"
        style="display: none;"
    >
        <div
            @click.stop
            x-show="buka"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-full sm:translate-y-4 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-full sm:translate-y-4 sm:scale-95"
            class="pointer-events-auto w-full max-w-full sm:max-w-3xl bg-white rounded-t-[28px] sm:rounded-2xl shadow-2xl border-t sm:border border-slate-200/90 overflow-hidden flex flex-col max-h-[92vh] sm:max-h-[85vh] transition-all"
        >
            {{-- Mobile Pill Handle Bar (Hanya tampil di ponsel) --}}
            <div class="block sm:hidden pt-3 pb-2 shrink-0 bg-slate-50/90 border-b border-slate-100 rounded-t-[28px]">
                <div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div>
            </div>

            {{-- Header Kotak Pencarian --}}
            <div class="relative flex items-center px-4 sm:px-5 py-3 sm:py-3.5 border-b border-slate-200/80 bg-white">
                {{-- Ikon Pencarian SIMPIKAT --}}
                <div class="w-8 h-8 rounded-lg bg-slate-100 text-[#1B3A78] flex items-center justify-center shrink-0 mr-3">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </div>

                {{-- Input Teks Pencarian --}}
                <input
                    x-ref="inputPencarian"
                    x-model="kueri"
                    @input="ketikKueri()"
                    type="text"
                    placeholder="Cari murid, NIK, kuitansi BOSP, berkas SPJ, MoU, kas..."
                    class="w-full bg-transparent border-0 focus:outline-none focus:ring-0 text-slate-800 placeholder-slate-400 text-base sm:text-sm font-medium leading-normal pr-8 mr-3 min-h-[44px]"
                />

                {{-- Indikator Animasi Memuat (Spinner) --}}
                <div x-show="memuat" class="mr-2 text-[#1B3A78] animate-spin shrink-0" style="display: none;">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M21 12a9 9 0 1 1-6.219-8.56"></path>
                    </svg>
                </div>

                {{-- Tombol Bersihkan Teks (Clear Button) --}}
                <button
                    x-show="kueri.length > 0"
                    @click="kueri = ''; resetHasil(); totalHasil = 0; $refs.inputPencarian.focus();"
                    type="button"
                    class="p-2 sm:p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors mr-1.5 shrink-0"
                    title="Bersihkan kata kunci"
                    style="display: none;"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>

                {{-- Tombol Tutup Mobile & Desktop (Thumb-friendly & Shortcut ESC) --}}
                <button
                    @click="tutupModal()"
                    type="button"
                    class="min-h-[44px] min-w-[44px] flex items-center justify-center rounded-lg bg-gray-100 hover:bg-gray-200 transition-colors"
                >
                    <span class="sm:hidden">Tutup</span>
                    <span class="hidden sm:inline">ESC</span>
                </button>
            </div>

            {{-- Navigasi Filter Kategori Tab (No Scrollbar Horizontal) --}}
            <div
                x-show="totalHasil > 0"
                class="flex items-center gap-1.5 px-3 sm:px-4 py-2 border-b border-slate-100 bg-slate-50/80 overflow-x-auto text-xs [scrollbar-width:none] [&::-webkit-scrollbar]:hidden shrink-0"
            >
                <button
                    @click="kategoriAktif = 'semua'"
                    :class="kategoriAktif === 'semua' ? 'bg-[#1B3A78] text-white shadow-xs font-semibold border-[#1B3A78]' : 'bg-white text-slate-600 hover:bg-slate-100 border-slate-200'"
                    class="px-3 py-1.5 rounded-full whitespace-nowrap transition-all border inline-flex items-center gap-1.5"
                >
                    <span>Semua Hasil</span>
                    <span
                        :class="kategoriAktif === 'semua' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'"
                        class="px-1.5 py-0.2 rounded-full text-[10px] font-mono font-bold"
                        x-text="totalHasil"
                    ></span>
                </button>

                <template x-if="hasil.buku_induk.length > 0">
                    <button
                        @click="kategoriAktif = 'buku_induk'"
                        :class="kategoriAktif === 'buku_induk' ? 'bg-[#1B3A78] text-white shadow-xs font-semibold border-[#1B3A78]' : 'bg-white text-slate-600 hover:bg-slate-100 border-slate-200'"
                        class="px-3 py-1.5 rounded-full whitespace-nowrap transition-all border inline-flex items-center gap-1.5"
                    >
                        <span>Buku Induk</span>
                        <span
                            :class="kategoriAktif === 'buku_induk' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'"
                            class="px-1.5 py-0.2 rounded-full text-[10px] font-mono font-bold"
                            x-text="hasil.buku_induk.length"
                        ></span>
                    </button>
                </template>

                <template x-if="hasil.pmb.length > 0">
                    <button
                        @click="kategoriAktif = 'pmb'"
                        :class="kategoriAktif === 'pmb' ? 'bg-[#1B3A78] text-white shadow-xs font-semibold border-[#1B3A78]' : 'bg-white text-slate-600 hover:bg-slate-100 border-slate-200'"
                        class="px-3 py-1.5 rounded-full whitespace-nowrap transition-all border inline-flex items-center gap-1.5"
                    >
                        <span>PMB</span>
                        <span
                            :class="kategoriAktif === 'pmb' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'"
                            class="px-1.5 py-0.2 rounded-full text-[10px] font-mono font-bold"
                            x-text="hasil.pmb.length"
                        ></span>
                    </button>
                </template>

                <template x-if="hasil.tutor.length > 0">
                    <button
                        @click="kategoriAktif = 'tutor'"
                        :class="kategoriAktif === 'tutor' ? 'bg-[#1B3A78] text-white shadow-xs font-semibold border-[#1B3A78]' : 'bg-white text-slate-600 hover:bg-slate-100 border-slate-200'"
                        class="px-3 py-1.5 rounded-full whitespace-nowrap transition-all border inline-flex items-center gap-1.5"
                    >
                        <span>Pendidik / PTK</span>
                        <span
                            :class="kategoriAktif === 'tutor' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'"
                            class="px-1.5 py-0.2 rounded-full text-[10px] font-mono font-bold"
                            x-text="hasil.tutor.length"
                        ></span>
                    </button>
                </template>

                <template x-if="hasil.rombel.length > 0">
                    <button
                        @click="kategoriAktif = 'rombel'"
                        :class="kategoriAktif === 'rombel' ? 'bg-[#1B3A78] text-white shadow-xs font-semibold border-[#1B3A78]' : 'bg-white text-slate-600 hover:bg-slate-100 border-slate-200'"
                        class="px-3 py-1.5 rounded-full whitespace-nowrap transition-all border inline-flex items-center gap-1.5"
                    >
                        <span>Rombel</span>
                        <span
                            :class="kategoriAktif === 'rombel' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'"
                            class="px-1.5 py-0.2 rounded-full text-[10px] font-mono font-bold"
                            x-text="hasil.rombel.length"
                        ></span>
                    </button>
                </template>

                <template x-if="hasil.bosp.length > 0">
                    <button
                        @click="kategoriAktif = 'bosp'"
                        :class="kategoriAktif === 'bosp' ? 'bg-[#1B3A78] text-white shadow-xs font-semibold border-[#1B3A78]' : 'bg-white text-slate-600 hover:bg-slate-100 border-slate-200'"
                        class="px-3 py-1.5 rounded-full whitespace-nowrap transition-all border inline-flex items-center gap-1.5"
                    >
                        <span>BOSP & SPJ</span>
                        <span
                            :class="kategoriAktif === 'bosp' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'"
                            class="px-1.5 py-0.2 rounded-full text-[10px] font-mono font-bold"
                            x-text="hasil.bosp.length"
                        ></span>
                    </button>
                </template>

                <template x-if="hasil.akreditasi.length > 0">
                    <button
                        @click="kategoriAktif = 'akreditasi'"
                        :class="kategoriAktif === 'akreditasi' ? 'bg-[#1B3A78] text-white shadow-xs font-semibold border-[#1B3A78]' : 'bg-white text-slate-600 hover:bg-slate-100 border-slate-200'"
                        class="px-3 py-1.5 rounded-full whitespace-nowrap transition-all border inline-flex items-center gap-1.5"
                    >
                        <span>Akreditasi</span>
                        <span
                            :class="kategoriAktif === 'akreditasi' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'"
                            class="px-1.5 py-0.2 rounded-full text-[10px] font-mono font-bold"
                            x-text="hasil.akreditasi.length"
                        ></span>
                    </button>
                </template>

                <template x-if="hasil.kemitraan.length > 0">
                    <button
                        @click="kategoriAktif = 'kemitraan'"
                        :class="kategoriAktif === 'kemitraan' ? 'bg-[#1B3A78] text-white shadow-xs font-semibold border-[#1B3A78]' : 'bg-white text-slate-600 hover:bg-slate-100 border-slate-200'"
                        class="px-3 py-1.5 rounded-full whitespace-nowrap transition-all border inline-flex items-center gap-1.5"
                    >
                        <span>MoU Mitra</span>
                        <span
                            :class="kategoriAktif === 'kemitraan' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'"
                            class="px-1.5 py-0.2 rounded-full text-[10px] font-mono font-bold"
                            x-text="hasil.kemitraan.length"
                        ></span>
                    </button>
                </template>

                <template x-if="hasil.keuangan.length > 0">
                    <button
                        @click="kategoriAktif = 'keuangan'"
                        :class="kategoriAktif === 'keuangan' ? 'bg-[#1B3A78] text-white shadow-xs font-semibold border-[#1B3A78]' : 'bg-white text-slate-600 hover:bg-slate-100 border-slate-200'"
                        class="px-3 py-1.5 rounded-full whitespace-nowrap transition-all border inline-flex items-center gap-1.5"
                    >
                        <span>Kas Keuangan</span>
                        <span
                            :class="kategoriAktif === 'keuangan' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'"
                            class="px-1.5 py-0.2 rounded-full text-[10px] font-mono font-bold"
                            x-text="hasil.keuangan.length"
                        ></span>
                    </button>
                </template>

                <template x-if="hasil.akademik.length > 0">
                    <button
                        @click="kategoriAktif = 'akademik'"
                        :class="kategoriAktif === 'akademik' ? 'bg-[#1B3A78] text-white shadow-xs font-semibold border-[#1B3A78]' : 'bg-white text-slate-600 hover:bg-slate-100 border-slate-200'"
                        class="px-3 py-1.5 rounded-full whitespace-nowrap transition-all border inline-flex items-center gap-1.5"
                    >
                        <span>Modul Ajar</span>
                        <span
                            :class="kategoriAktif === 'akademik' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'"
                            class="px-1.5 py-0.2 rounded-full text-[10px] font-mono font-bold"
                            x-text="hasil.akademik.length"
                        ></span>
                    </button>
                </template>

                <template x-if="hasil.sarpras.length > 0">
                    <button
                        @click="kategoriAktif = 'sarpras'"
                        :class="kategoriAktif === 'sarpras' ? 'bg-[#1B3A78] text-white shadow-xs font-semibold border-[#1B3A78]' : 'bg-white text-slate-600 hover:bg-slate-100 border-slate-200'"
                        class="px-3 py-1.5 rounded-full whitespace-nowrap transition-all border inline-flex items-center gap-1.5"
                    >
                        <span>Sarpras</span>
                        <span
                            :class="kategoriAktif === 'sarpras' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'"
                            class="px-1.5 py-0.2 rounded-full text-[10px] font-mono font-bold"
                            x-text="hasil.sarpras.length"
                        ></span>
                    </button>
                </template>
            </div>

            {{-- Area Konten Hasil Pencarian (Scrollable) --}}
            <div class="flex-1 overflow-y-auto p-3 sm:p-5 space-y-5 overscroll-contain">
                {{-- Keadaan Awal: Belum Mengetik --}}
                <div x-show="kueri.trim().length < 2" class="py-8 sm:py-10 text-center">
                    <div class="w-14 h-14 mx-auto mb-3.5 rounded-2xl bg-slate-100 border border-slate-200 text-[#1B3A78] flex items-center justify-center shadow-2xs">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </div>
                    <h3 class="text-base font-semibold text-slate-800">Pencarian Terpadu SIMPIKAT</h3>
                    <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto leading-relaxed">
                        Cari cepat data murid di Buku Induk, berkas PDF BOSP, naskah SPJ, kuitansi kas, nomor MoU mitra, rombel, atau modul kurikulum.
                    </p>

                    {{-- Chip Saran Pencarian Cepat --}}
                    <div class="mt-5 flex flex-wrap justify-center items-center gap-2 max-w-lg mx-auto">
                        <span class="text-[11px] font-medium text-slate-400">Saran pencarian:</span>
                        <button
                            @click="isiKueriSaran('BOSP')"
                            type="button"
                            class="text-xs px-2.5 py-1 rounded-full bg-slate-100 hover:bg-[#1B3A78] hover:text-white text-slate-600 transition-colors border border-slate-200"
                        >
                            BOSP
                        </button>
                        <button
                            @click="isiKueriSaran('Kuitansi')"
                            type="button"
                            class="text-xs px-2.5 py-1 rounded-full bg-slate-100 hover:bg-[#1B3A78] hover:text-white text-slate-600 transition-colors border border-slate-200"
                        >
                            Kuitansi
                        </button>
                        <button
                            @click="isiKueriSaran('Paket C')"
                            type="button"
                            class="text-xs px-2.5 py-1 rounded-full bg-slate-100 hover:bg-[#1B3A78] hover:text-white text-slate-600 transition-colors border border-slate-200"
                        >
                            Paket C
                        </button>
                        <button
                            @click="isiKueriSaran('MoU')"
                            type="button"
                            class="text-xs px-2.5 py-1 rounded-full bg-slate-100 hover:bg-[#1B3A78] hover:text-white text-slate-600 transition-colors border border-slate-200"
                        >
                            MoU
                        </button>
                        <button
                            @click="isiKueriSaran('Akreditasi')"
                            type="button"
                            class="text-xs px-2.5 py-1 rounded-full bg-slate-100 hover:bg-[#1B3A78] hover:text-white text-slate-600 transition-colors border border-slate-200"
                        >
                            Akreditasi
                        </button>
                    </div>
                </div>

                {{-- Keadaan Tidak Ditemukan --}}
                <div x-show="kueri.trim().length >= 2 && !memuat && totalHasil === 0" class="py-10 text-center" style="display: none;">
                    <div class="w-14 h-14 mx-auto mb-3.5 rounded-2xl bg-amber-50 border border-amber-200 text-amber-600 flex items-center justify-center shadow-2xs">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                    </div>
                    <h3 class="text-base font-semibold text-slate-800">Tidak ada dokumen atau data yang cocok</h3>
                    <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto leading-relaxed">
                        Periksa kembali ejaan kata kunci "<span class="font-medium text-slate-700" x-text="kueri"></span>" atau coba gunakan kata kunci yang lebih umum.
                    </p>
                </div>

                {{-- 1. Kategori: Buku Induk Murid --}}
                <div x-show="(kategoriAktif === 'semua' || kategoriAktif === 'buku_induk') && hasil.buku_induk.length > 0">
                    <div class="flex items-center justify-between text-xs font-bold text-slate-500 uppercase tracking-wider mb-2.5 px-1">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                            <span>Buku Induk Murid</span>
                        </div>
                        <span class="text-[11px] font-mono text-slate-400" x-text="hasil.buku_induk.length + ' data'"></span>
                    </div>
                    <div class="space-y-2">
                        <template x-for="item in hasil.buku_induk" :key="'bi-' + item.id">
                            <a :href="item.url" class="group flex items-start gap-3.5 p-3 rounded-xl bg-white hover:bg-blue-50/40 border border-slate-200 hover:border-blue-300 transition-all shadow-2xs">
                                <div class="w-9 h-9 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center shrink-0 mt-0.5 border border-blue-100">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12" cy="7" r="4"></circle>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-semibold text-slate-900 group-hover:text-[#1B3A78] truncate" x-text="item.judul"></span>
                                        <span class="text-[11px] px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-mono font-medium" x-text="item.kode"></span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed break-words" x-text="item.subtext"></p>
                                </div>
                                <div class="shrink-0 self-center hidden sm:flex items-center text-xs font-semibold text-slate-400 group-hover:text-[#1B3A78] transition-colors">
                                    <span>Buka</span>
                                    <svg class="w-4 h-4 ml-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="9 18 15 12 9 6"></polyline>
                                    </svg>
                                </div>
                            </a>
                        </template>
                    </div>
                </div>

                {{-- 2. Kategori: Pendaftaran Murid Baru (PMB) --}}
                <div x-show="(kategoriAktif === 'semua' || kategoriAktif === 'pmb') && hasil.pmb.length > 0">
                    <div class="flex items-center justify-between text-xs font-bold text-slate-500 uppercase tracking-wider mb-2.5 px-1">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-sky-600"></span>
                            <span>Pendaftaran Murid Baru (PMB)</span>
                        </div>
                        <span class="text-[11px] font-mono text-slate-400" x-text="hasil.pmb.length + ' data'"></span>
                    </div>
                    <div class="space-y-2">
                        <template x-for="item in hasil.pmb" :key="'pmb-' + item.id">
                            <a :href="item.url" class="group flex items-start gap-3.5 p-3 rounded-xl bg-white hover:bg-sky-50/40 border border-slate-200 hover:border-sky-300 transition-all shadow-2xs">
                                <div class="w-9 h-9 rounded-lg bg-sky-50 text-sky-700 flex items-center justify-center shrink-0 mt-0.5 border border-sky-100">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <line x1="19" y1="8" x2="19" y2="14"></line>
                                        <line x1="22" y1="11" x2="16" y2="11"></line>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-semibold text-slate-900 group-hover:text-sky-800 truncate" x-text="item.judul"></span>
                                        <span class="text-[11px] px-2 py-0.5 rounded-md bg-sky-50 text-sky-700 font-mono font-medium" x-text="item.kode"></span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed break-words" x-text="item.subtext"></p>
                                </div>
                                <div class="shrink-0 self-center hidden sm:flex items-center text-xs font-semibold text-slate-400 group-hover:text-sky-700 transition-colors">
                                    <span>Verifikasi</span>
                                    <svg class="w-4 h-4 ml-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="9 18 15 12 9 6"></polyline>
                                    </svg>
                                </div>
                            </a>
                        </template>
                    </div>
                </div>

                {{-- 3. Kategori: Pendidik & Tenaga Kependidikan (Tutor) --}}
                <div x-show="(kategoriAktif === 'semua' || kategoriAktif === 'tutor') && hasil.tutor.length > 0">
                    <div class="flex items-center justify-between text-xs font-bold text-slate-500 uppercase tracking-wider mb-2.5 px-1">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                            <span>Pendidik & Tenaga Kependidikan</span>
                        </div>
                        <span class="text-[11px] font-mono text-slate-400" x-text="hasil.tutor.length + ' data'"></span>
                    </div>
                    <div class="space-y-2">
                        <template x-for="item in hasil.tutor" :key="'tutor-' + item.id">
                            <a :href="item.url" class="group flex items-start gap-3.5 p-3 rounded-xl bg-white hover:bg-emerald-50/40 border border-slate-200 hover:border-emerald-300 transition-all shadow-2xs">
                                <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5 border border-emerald-100">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                                        <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-semibold text-slate-900 group-hover:text-emerald-800 truncate" x-text="item.judul"></span>
                                        <span class="text-[11px] px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-medium" x-text="item.kode"></span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed break-words" x-text="item.subtext"></p>
                                </div>
                                <div class="shrink-0 self-center hidden sm:flex items-center text-xs font-semibold text-slate-400 group-hover:text-emerald-700 transition-colors">
                                    <span>Profil</span>
                                    <svg class="w-4 h-4 ml-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="9 18 15 12 9 6"></polyline>
                                    </svg>
                                </div>
                            </a>
                        </template>
                    </div>
                </div>

                {{-- 4. Kategori: Rombongan Belajar (Rombel) --}}
                <div x-show="(kategoriAktif === 'semua' || kategoriAktif === 'rombel') && hasil.rombel.length > 0">
                    <div class="flex items-center justify-between text-xs font-bold text-slate-500 uppercase tracking-wider mb-2.5 px-1">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-orange-600"></span>
                            <span>Rombongan Belajar & Kelas</span>
                        </div>
                        <span class="text-[11px] font-mono text-slate-400" x-text="hasil.rombel.length + ' data'"></span>
                    </div>
                    <div class="space-y-2">
                        <template x-for="item in hasil.rombel" :key="'rombel-' + item.id">
                            <a :href="item.url" class="group flex items-start gap-3.5 p-3 rounded-xl bg-white hover:bg-orange-50/40 border border-slate-200 hover:border-orange-300 transition-all shadow-2xs">
                                <div class="w-9 h-9 rounded-lg bg-orange-50 text-orange-700 flex items-center justify-center shrink-0 mt-0.5 border border-orange-100">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="9" cy="7" r="4"></circle>
                                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-semibold text-slate-900 group-hover:text-orange-800 truncate" x-text="item.judul"></span>
                                        <span class="text-[11px] px-2 py-0.5 rounded-md bg-orange-50 text-orange-700 font-medium" x-text="item.kode"></span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed break-words" x-text="item.subtext"></p>
                                </div>
                                <div class="shrink-0 self-center hidden sm:flex items-center text-xs font-semibold text-slate-400 group-hover:text-orange-700 transition-colors">
                                    <span>Kelas</span>
                                    <svg class="w-4 h-4 ml-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="9 18 15 12 9 6"></polyline>
                                    </svg>
                                </div>
                            </a>
                        </template>
                    </div>
                </div>

                {{-- 5. Kategori: Dokumen BOSP & Kuitansi (Dengan Tombol Unduh PDF) --}}
                <div x-show="(kategoriAktif === 'semua' || kategoriAktif === 'bosp') && hasil.bosp.length > 0">
                    <div class="flex items-center justify-between text-xs font-bold text-slate-500 uppercase tracking-wider mb-2.5 px-1">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                            <span>Dokumen & Kuitansi BOSP</span>
                        </div>
                        <span class="text-[11px] font-mono text-slate-400" x-text="hasil.bosp.length + ' data'"></span>
                    </div>
                    <div class="space-y-2">
                        <template x-for="item in hasil.bosp" :key="'bosp-' + item.id">
                            <div class="group flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3 rounded-xl bg-white hover:bg-emerald-50/40 border border-slate-200 hover:border-emerald-300 transition-all shadow-2xs">
                                <div class="flex items-start gap-3.5 min-w-0 flex-1">
                                    <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5 border border-emerald-100">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                            <polyline points="14 2 14 8 20 8"></polyline>
                                            <line x1="16" y1="13" x2="8" y2="13"></line>
                                            <line x1="16" y1="17" x2="8" y2="17"></line>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <a :href="item.url" class="text-sm font-semibold text-slate-900 group-hover:text-emerald-800 break-words hover:underline" x-text="item.judul"></a>
                                            <span class="text-[11px] px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-mono font-medium" x-text="item.kode"></span>
                                        </div>
                                        <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed break-words" x-text="item.subtext"></p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0 pt-2 sm:pt-0 border-t sm:border-t-0 border-slate-100">
                                    <template x-if="item.unduh_url">
                                        <a :href="item.unduh_url" target="_blank" class="w-full sm:w-auto text-center px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white shadow-2xs transition-colors inline-flex items-center justify-center gap-1.5 min-h-[38px] sm:min-h-0">
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                                <polyline points="7 10 12 15 17 10"></polyline>
                                                <line x1="12" y1="15" x2="12" y2="3"></line>
                                            </svg>
                                            <span>Unduh PDF</span>
                                        </a>
                                    </template>
                                    <a :href="item.url" class="w-full sm:w-auto text-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors inline-flex items-center justify-center gap-1 min-h-[38px] sm:min-h-0">
                                        <span>Rincian</span>
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="9 18 15 12 9 6"></polyline>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- 6. Kategori: Bukti Fisik Akreditasi (Dengan Tombol Buka Berkas) --}}
                <div x-show="(kategoriAktif === 'semua' || kategoriAktif === 'akreditasi') && hasil.akreditasi.length > 0">
                    <div class="flex items-center justify-between text-xs font-bold text-slate-500 uppercase tracking-wider mb-2.5 px-1">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-amber-600"></span>
                            <span>Bukti Fisik 8 Standar Akreditasi</span>
                        </div>
                        <span class="text-[11px] font-mono text-slate-400" x-text="hasil.akreditasi.length + ' data'"></span>
                    </div>
                    <div class="space-y-2">
                        <template x-for="item in hasil.akreditasi" :key="'akreditasi-' + item.id">
                            <div class="group flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3 rounded-xl bg-white hover:bg-amber-50/40 border border-slate-200 hover:border-amber-300 transition-all shadow-2xs">
                                <div class="flex items-start gap-3.5 min-w-0 flex-1">
                                    <div class="w-9 h-9 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center shrink-0 mt-0.5 border border-amber-100">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <a :href="item.url" class="text-sm font-semibold text-slate-900 group-hover:text-amber-800 break-words hover:underline" x-text="item.judul"></a>
                                            <span class="text-[11px] px-2 py-0.5 rounded-md bg-amber-50 text-amber-700 font-medium" x-text="item.kode"></span>
                                        </div>
                                        <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed break-words" x-text="item.subtext"></p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0 pt-2 sm:pt-0 border-t sm:border-t-0 border-slate-100">
                                    <template x-if="item.unduh_url">
                                        <a :href="item.unduh_url" target="_blank" class="w-full sm:w-auto text-center px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-amber-600 hover:bg-amber-700 text-white shadow-2xs transition-colors inline-flex items-center justify-center gap-1.5 min-h-[38px] sm:min-h-0">
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                                                <polyline points="15 3 21 3 21 9"></polyline>
                                                <line x1="10" y1="14" x2="21" y2="3"></line>
                                            </svg>
                                            <span>Buka Berkas</span>
                                        </a>
                                    </template>
                                    <a :href="item.url" class="w-full sm:w-auto text-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors inline-flex items-center justify-center gap-1 min-h-[38px] sm:min-h-0">
                                        <span>Instrumen</span>
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="9 18 15 12 9 6"></polyline>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- 7. Kategori: Naskah Kerjasama & MoU --}}
                <div x-show="(kategoriAktif === 'semua' || kategoriAktif === 'kemitraan') && hasil.kemitraan.length > 0">
                    <div class="flex items-center justify-between text-xs font-bold text-slate-500 uppercase tracking-wider mb-2.5 px-1">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                            <span>Naskah Kerjasama & MoU</span>
                        </div>
                        <span class="text-[11px] font-mono text-slate-400" x-text="hasil.kemitraan.length + ' data'"></span>
                    </div>
                    <div class="space-y-2">
                        <template x-for="item in hasil.kemitraan" :key="'mitra-' + item.id">
                            <div class="group flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3 rounded-xl bg-white hover:bg-indigo-50/40 border border-slate-200 hover:border-indigo-300 transition-all shadow-2xs">
                                <div class="flex items-start gap-3.5 min-w-0 flex-1">
                                    <div class="w-9 h-9 rounded-lg bg-indigo-50 text-indigo-700 flex items-center justify-center shrink-0 mt-0.5 border border-indigo-100">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="9" cy="7" r="4"></circle>
                                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <a :href="item.url" class="text-sm font-semibold text-slate-900 group-hover:text-indigo-800 break-words hover:underline" x-text="item.judul"></a>
                                            <span class="text-[11px] px-2 py-0.5 rounded-md bg-indigo-50 text-indigo-700 font-mono font-medium" x-text="item.kode"></span>
                                        </div>
                                        <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed break-words" x-text="item.subtext"></p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0 pt-2 sm:pt-0 border-t sm:border-t-0 border-slate-100">
                                    <template x-if="item.unduh_url">
                                        <a :href="item.unduh_url" target="_blank" class="w-full sm:w-auto text-center px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-indigo-600 hover:bg-indigo-700 text-white shadow-2xs transition-colors inline-flex items-center justify-center gap-1.5 min-h-[38px] sm:min-h-0">
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                                <polyline points="14 2 14 8 20 8"></polyline>
                                            </svg>
                                            <span>Naskah MoU</span>
                                        </a>
                                    </template>
                                    <a :href="item.url" class="w-full sm:w-auto text-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors inline-flex items-center justify-center gap-1 min-h-[38px] sm:min-h-0">
                                        <span>Rincian</span>
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="9 18 15 12 9 6"></polyline>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- 8. Kategori: Buku Kas & Transaksi Keuangan --}}
                <div x-show="(kategoriAktif === 'semua' || kategoriAktif === 'keuangan') && hasil.keuangan.length > 0">
                    <div class="flex items-center justify-between text-xs font-bold text-slate-500 uppercase tracking-wider mb-2.5 px-1">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-teal-600"></span>
                            <span>Buku Kas & Transaksi Keuangan</span>
                        </div>
                        <span class="text-[11px] font-mono text-slate-400" x-text="hasil.keuangan.length + ' data'"></span>
                    </div>
                    <div class="space-y-2">
                        <template x-for="item in hasil.keuangan" :key="'kas-' + item.id">
                            <a :href="item.url" class="group flex items-start gap-3.5 p-3 rounded-xl bg-white hover:bg-teal-50/40 border border-slate-200 hover:border-teal-300 transition-all shadow-2xs">
                                <div class="w-9 h-9 rounded-lg bg-teal-50 text-teal-700 flex items-center justify-center shrink-0 mt-0.5 border border-teal-100">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                        <line x1="2" y1="10" x2="22" y2="10"></line>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-semibold text-slate-900 group-hover:text-teal-800 truncate" x-text="item.judul"></span>
                                        <span class="text-[11px] px-2 py-0.5 rounded-md bg-teal-50 text-teal-700 font-mono font-medium" x-text="item.kode"></span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed break-words" x-text="item.subtext"></p>
                                </div>
                                <div class="shrink-0 self-center hidden sm:flex items-center text-xs font-semibold text-slate-400 group-hover:text-teal-700 transition-colors">
                                    <span>Buka</span>
                                    <svg class="w-4 h-4 ml-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="9 18 15 12 9 6"></polyline>
                                    </svg>
                                </div>
                            </a>
                        </template>
                    </div>
                </div>

                {{-- 9. Kategori: Modul Ajar & Bahan Kurikulum --}}
                <div x-show="(kategoriAktif === 'semua' || kategoriAktif === 'akademik') && hasil.akademik.length > 0">
                    <div class="flex items-center justify-between text-xs font-bold text-slate-500 uppercase tracking-wider mb-2.5 px-1">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-purple-600"></span>
                            <span>Modul Ajar & Bahan Kurikulum</span>
                        </div>
                        <span class="text-[11px] font-mono text-slate-400" x-text="hasil.akademik.length + ' data'"></span>
                    </div>
                    <div class="space-y-2">
                        <template x-for="item in hasil.akademik" :key="'akademik-' + item.id">
                            <div class="group flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3 rounded-xl bg-white hover:bg-purple-50/40 border border-slate-200 hover:border-purple-300 transition-all shadow-2xs">
                                <div class="flex items-start gap-3.5 min-w-0 flex-1">
                                    <div class="w-9 h-9 rounded-lg bg-purple-50 text-purple-700 flex items-center justify-center shrink-0 mt-0.5 border border-purple-100">
                                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                                        </svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <a :href="item.url" class="text-sm font-semibold text-slate-900 group-hover:text-purple-800 break-words hover:underline" x-text="item.judul"></a>
                                            <span class="text-[11px] px-2 py-0.5 rounded-md bg-purple-50 text-purple-700 font-medium" x-text="item.kode"></span>
                                        </div>
                                        <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed break-words" x-text="item.subtext"></p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0 pt-2 sm:pt-0 border-t sm:border-t-0 border-slate-100">
                                    <template x-if="item.unduh_url">
                                        <a :href="item.unduh_url" target="_blank" class="w-full sm:w-auto text-center px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-purple-600 hover:bg-purple-700 text-white shadow-2xs transition-colors inline-flex items-center justify-center gap-1.5 min-h-[38px] sm:min-h-0">
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                                                <polyline points="15 3 21 3 21 9"></polyline>
                                                <line x1="10" y1="14" x2="21" y2="3"></line>
                                            </svg>
                                            <span>Buka Modul</span>
                                        </a>
                                    </template>
                                    <a :href="item.url" class="w-full sm:w-auto text-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors inline-flex items-center justify-center gap-1 min-h-[38px] sm:min-h-0">
                                        <span>Rincian</span>
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polyline points="9 18 15 12 9 6"></polyline>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- 10. Kategori: Sarana Prasarana & Inventaris --}}
                <div x-show="(kategoriAktif === 'semua' || kategoriAktif === 'sarpras') && hasil.sarpras.length > 0">
                    <div class="flex items-center justify-between text-xs font-bold text-slate-500 uppercase tracking-wider mb-2.5 px-1">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-slate-600"></span>
                            <span>Sarana Prasarana & Inventaris</span>
                        </div>
                        <span class="text-[11px] font-mono text-slate-400" x-text="hasil.sarpras.length + ' data'"></span>
                    </div>
                    <div class="space-y-2">
                        <template x-for="item in hasil.sarpras" :key="'sarpras-' + item.id">
                            <a :href="item.url" class="group flex items-start gap-3.5 p-3 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 hover:border-slate-300 transition-all shadow-2xs">
                                <div class="w-9 h-9 rounded-lg bg-slate-100 text-slate-700 flex items-center justify-center shrink-0 mt-0.5 border border-slate-200">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                        <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                        <line x1="12" y1="22.08" x2="12" y2="12"></line>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-semibold text-slate-900 group-hover:text-[#1B3A78] truncate" x-text="item.judul"></span>
                                        <span class="text-[11px] px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-mono font-medium" x-text="item.kode"></span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed break-words" x-text="item.subtext"></p>
                                </div>
                                <div class="shrink-0 self-center hidden sm:flex items-center text-xs font-semibold text-slate-400 group-hover:text-[#1B3A78] transition-colors">
                                    <span>Aset</span>
                                    <svg class="w-4 h-4 ml-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="9 18 15 12 9 6"></polyline>
                                    </svg>
                                </div>
                            </a>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Footer Petunjuk Keyboard & Navigasi Mobile --}}
            <div class="px-4 py-2.5 bg-slate-50 border-t border-slate-200/80 flex items-center justify-between text-xs text-slate-500 shrink-0">
                {{-- Bantuan Desktop --}}
                <div class="hidden sm:flex items-center gap-4">
                    <span class="inline-flex items-center gap-1.5 text-slate-600 font-medium">
                        <kbd class="px-1.5 py-0.5 bg-white border border-slate-200 rounded text-[10px] font-mono shadow-2xs">ESC</kbd>
                        <span>Tutup</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-slate-600 font-medium">
                        <kbd class="px-1.5 py-0.5 bg-white border border-slate-200 rounded text-[10px] font-mono shadow-2xs">Ctrl</kbd>+<kbd class="px-1.5 py-0.5 bg-white border border-slate-200 rounded text-[10px] font-mono shadow-2xs">K</kbd>
                        <span>Pintasan</span>
                    </span>
                </div>

                {{-- Bantuan Mobile --}}
                <div class="sm:hidden flex items-center gap-1.5 text-slate-500 text-[11px]">
                    <svg class="w-3.5 h-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                    <span>Ketuk item untuk membuka rincian</span>
                </div>

                {{-- Indikator Total / Branding --}}
                <div class="text-[11px] text-slate-400 font-medium">
                    <span x-show="totalHasil > 0" x-text="totalHasil + ' hasil ditemukan'"></span>
                    <span x-show="totalHasil === 0">Pencarian Terpadu SIMPIKAT</span>
                </div>
            </div>
        </div>
    </div>
</div>
