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
     class="fixed inset-0 z-[99999] flex items-start justify-center pt-20 px-4 sm:px-6"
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
         class="absolute inset-0 bg-slate-950/75 backdrop-blur-sm" 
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
         class="relative w-full max-w-2xl bg-white rounded-2xl shadow-[0_20px_60px_-15px_rgba(0,0,0,0.2)] overflow-hidden flex flex-col max-h-[80vh] border border-[#EAEAEA]">
        
        {{-- Search Input Area --}}
        <div class="relative flex-none border-b border-gray-100 p-2">
            <form x-ref="searchForm" action="{{ route('berita.index') }}" method="GET" @submit.prevent="chooseSelected" class="relative flex items-center">
                <svg class="absolute left-4 w-5 h-5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                
                <input x-ref="searchInput" 
                       type="text" 
                       name="cari" 
                       x-model="cariQuery"
                       @input.debounce.300ms="fetchSuggestions()"
                       @keydown.arrow-up.prevent="selectPrevious()"
                       @keydown.arrow-down.prevent="selectNext()"
                       class="w-full bg-transparent border-0 text-sm sm:text-base text-[#111111] pl-12 pr-12 py-4 focus:ring-0 placeholder-gray-400 outline-none border-none"
                       placeholder="Cari berita, pengumuman, atau program..." 
                       autocomplete="off">
                
                {{-- Loading Spinner --}}
                <div x-show="loading" class="absolute right-14" style="display: none;">
                    <svg class="animate-spin w-5 h-5 text-[#1B3A78]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </div>

                <button type="button" @click="tutupModal()" class="absolute right-3 p-2 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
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
                           :class="selectedIndex === index ? 'bg-slate-50 border-l-4 border-l-[#1B3A78]' : 'hover:bg-gray-50 border-l-4 border-l-transparent'"
                           @mouseenter="selectedIndex = index"
                           @click.prevent="window.location.href = item.url">
                            
                            <img :src="item.gambar" :alt="item.nama" class="w-12 h-12 object-cover rounded-lg flex-shrink-0 border border-gray-100 bg-gray-50">
                            
                            <div class="flex-1 min-w-0">
                                <h4 class="text-xs sm:text-sm font-semibold truncate transition-colors text-[#111111]" :class="selectedIndex === index ? 'text-[#1B3A78]' : 'text-[#111111]'" x-text="item.nama"></h4>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-[9px] bg-slate-100 text-slate-500 px-2 py-0.5 rounded font-bold" x-text="item.kategori"></span>
                                    <span class="text-[10px] text-slate-400 truncate" x-text="item.subtext"></span>
                                </div>
                            </div>

                            <svg class="w-4 h-4 text-gray-300" :class="selectedIndex === index ? 'text-[#1B3A78] translate-x-1' : ''" class="transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </template>
                </div>
            </template>

            <template x-if="!loading && suggestions.length === 0 && cariQuery.trim().length > 0">
                <div class="py-12 text-center px-4">
                    <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-gray-100">
                        <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xs font-bold text-[#111111] mb-1">Tidak ditemukan</h3>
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
            <a href="{{ route('berita.index') }}" class="text-[#1B3A78] font-bold hover:underline">Lihat Berita Terbaru &rarr;</a>
        </div>
    </div>
</div>
