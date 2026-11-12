@php
    // Modal Pencarian Global (Berita & Program)
@endphp
<div x-data="{
        buka: false,
        cariQuery: '',
        suggestions: [],
        loading: false,
        selectedIndex: -1,
        
        init() {
            this.$watch('buka', (val) => {
                if (val) {
                    document.body.style.overflow = 'hidden';
                    this.$nextTick(() => {
                        this.$refs.searchInput.focus();
                    });
                } else {
                    document.body.style.overflow = 'auto';
                }
            });
        },
        tutupModal() {
            this.buka = false;
        },
        fetchSuggestions() {
            if (this.cariQuery.trim().length < 1) {
                this.suggestions = [];
                this.selectedIndex = -1;
                return;
            }
            this.loading = true;
            fetch('{{ route('autocomplete') }}?cari=' + encodeURIComponent(this.cariQuery))
                .then(res => res.json())
                .then(data => {
                    this.suggestions = data;
                    this.selectedIndex = -1;
                    this.loading = false;
                })
                .catch(err => {
                    console.error(err);
                    this.loading = false;
                });
        },
        selectPrevious() {
            if (this.suggestions.length === 0) return;
            if (this.selectedIndex > 0) {
                this.selectedIndex--;
            } else {
                this.selectedIndex = this.suggestions.length - 1;
            }
            this.scrollToSelected();
        },
        selectNext() {
            if (this.suggestions.length === 0) return;
            if (this.selectedIndex < this.suggestions.length - 1) {
                this.selectedIndex++;
            } else {
                this.selectedIndex = 0;
            }
            this.scrollToSelected();
        },
        scrollToSelected() {
            this.$nextTick(() => {
                const list = this.$refs.suggestionList;
                const active = list.children[this.selectedIndex];
                if (active) {
                    const activeTop = active.offsetTop;
                    const activeBottom = activeTop + active.offsetHeight;
                    const listScrollTop = list.scrollTop;
                    const listHeight = list.offsetHeight;
                    
                    if (activeBottom > listScrollTop + listHeight) {
                        list.scrollTop = activeBottom - listHeight;
                    } else if (activeTop < listScrollTop) {
                        list.scrollTop = activeTop;
                    }
                }
            });
        },
        getSearchUrl(nama) {
            const params = new URLSearchParams();
            params.set('cari', nama);
            return '{{ route('berita.index') }}?' + params.toString();
        },
        chooseSelected() {
            if (this.selectedIndex >= 0 && this.selectedIndex < this.suggestions.length) {
                window.location.href = this.suggestions[this.selectedIndex].url;
            } else {
                this.$refs.searchForm.submit();
            }
        }
     }" 
     @buka-modal-pencarian.window="buka = true; cariQuery = ''; suggestions = [];"
     @keydown.escape.window="tutupModal()"
     x-show="buka" 
     class="fixed inset-0 z-[99999] flex items-center justify-center p-3 sm:p-6"
     style="display: none;" 
     x-cloak>
    
    {{-- Overlay --}}
    <div x-show="buka" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0" 
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200" 
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0" 
         class="absolute inset-0 bg-slate-950/75" 
         @click="tutupModal()">
    </div>

    {{-- Modal Content --}}
    <div x-show="buka" 
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="opacity-0 -translate-y-10 scale-95" 
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200 transform" 
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 -translate-y-10 scale-95"
         class="relative w-full max-w-2xl bg-white rounded-xl sm:rounded-2xl shadow-[0_20px_60px_-15px_rgba(0,0,0,0.2)] overflow-hidden flex flex-col max-h-[92vh] sm:max-h-[85vh] border border-surface-border">
    
        {{-- Search Input Area --}}
        <div class="relative flex-none border-b border-gray-100 p-2">
            <form x-ref="searchForm" action="{{ route('berita.index') }}" method="GET" @submit.prevent="chooseSelected" class="relative flex items-center gap-2">
                <span class="pointer-events-none text-gray-400">
                    <x-komponen.ikon nama="search" kelas="w-5 h-5" strokeWidth="2.5" />
                </span>
            
                <input x-ref="searchInput" 
                       type="text" 
                       name="cari" 
                       x-model="cariQuery"
                       @input.debounce.300ms="fetchSuggestions()"
                       @keydown.arrow-up.prevent="selectPrevious()"
                       @keydown.arrow-down.prevent="selectNext()"
                       class="flex-1 bg-transparent border-0 text-sm sm:text-base text-ink-900 pl-3 mr-12 py-3 min-h-[44px] focus:ring-0 placeholder-gray-400 outline-none border-none"
                       placeholder="Cari berita, pengumuman, atau program..." 
                       autocomplete="off">
            
                {{-- Loading Spinner --}}
                <div x-show="loading" class="text-navy-800" style="display: none;">
                    <x-komponen.ikon nama="refresh" kelas="animate-spin w-5 h-5" />
                </div>

                <button type="button" @click="tutupModal()" class="absolute right-3 top-1/2 -translate-y-1/2 min-h-[44px] min-w-[44px] flex items-center justify-center rounded-lg bg-gray-100 hover:bg-gray-200 transition-colors cursor-pointer focus:outline-none">
                    <x-komponen.ikon nama="x" kelas="w-5 h-5" strokeWidth="2.5" />
                </button>
            </form>
        </div>

        {{-- Suggestions List --}}
        <div x-show="cariQuery.length > 0" class="flex-1 overflow-y-auto" x-ref="suggestionList">
            
            <template x-if="suggestions.length > 0">
                <div class="py-2">
                    <div class="px-4 py-2 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Hasil Pencarian</div>
                    <template x-for="(item, index) in suggestions" :key="item.slug">
                        <a :href="item.url"
                           class="flex items-center gap-4 px-4 py-3 border-b border-gray-50 last:border-0 transition-colors duration-150 cursor-pointer"
                           :class="selectedIndex === index ? 'bg-slate-50 border-l-4 border-l-navy-800' : 'hover:bg-gray-50 border-l-4 border-l-transparent'"
                           @mouseenter="selectedIndex = index"
                           @click.prevent="window.location.href = item.url">
                            
                            <img :src="item.gambar" :alt="item.nama" class="w-10 h-10 sm:w-12 sm:h-12 object-cover rounded-lg flex-shrink-0 border border-gray-100 bg-gray-50">
                            
                            <div class="flex-1 min-w-0">
                                <h4 class="text-xs sm:text-sm font-semibold truncate transition-colors text-ink-900" :class="selectedIndex === index ? 'text-navy-800' : 'text-ink-900'" x-text="item.nama"></h4>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-[9px] bg-slate-100 text-slate-500 px-2 py-0.5 rounded font-bold" x-text="item.kategori"></span>
                                    <span class="text-[10px] text-slate-400 truncate" x-text="item.subtext"></span>
                                </div>
                            </div>

                            <span class="text-gray-300 transition-all" :class="selectedIndex === index ? 'text-navy-800 translate-x-1' : ''">
                                <x-komponen.ikon nama="chevron-right" kelas="w-4 h-4" strokeWidth="2.5" />
                            </span>
                        </a>
                    </template>
                </div>
            </template>

            <template x-if="!loading && suggestions.length === 0 && cariQuery.trim().length > 0">
                <div class="py-12 text-center px-4">
                    <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-gray-100 text-gray-300">
                        <x-komponen.ikon nama="search" kelas="w-6 h-6" strokeWidth="1.5" />
                    </div>
                    <h3 class="text-xs font-bold text-ink-900 mb-1">Tidak ditemukan</h3>
                    <p class="text-[11px] text-gray-400">Coba gunakan kata kunci lain untuk mencari berita atau program.</p>
                </div>
            </template>

        </div>
        
        {{-- Footer Modal --}}
        <div class="flex-none bg-gray-50 border-t border-gray-100 px-4 py-2.5 flex items-center justify-between text-[10px] text-gray-400">
            <div class="flex items-center gap-3 hidden sm:flex">
                <span class="flex items-center gap-1"><kbd class="bg-white border border-gray-200 rounded px-1.5 py-0.5 shadow-xs text-gray-500 font-mono text-[9px]">↑</kbd> <kbd class="bg-white border border-gray-200 rounded px-1.5 py-0.5 shadow-xs text-gray-500 font-mono text-[9px]">↓</kbd> Navigasi</span>
                <span class="flex items-center gap-1"><kbd class="bg-white border border-gray-200 rounded px-1.5 py-0.5 shadow-xs text-gray-500 font-mono text-[9px]">Enter</kbd> Pilih</span>
                <span class="flex items-center gap-1"><kbd class="bg-white border border-gray-200 rounded px-1.5 py-0.5 shadow-xs text-gray-500 font-mono text-[9px]">Esc</kbd> Tutup</span>
            </div>
            <div class="sm:hidden">
                Pencarian SIMPIKAT
            </div>
            <a href="{{ route('berita.index') }}" class="text-navy-800 font-bold hover:underline">Lihat Berita Terbaru &rarr;</a>
        </div>
    </div>
</div>
