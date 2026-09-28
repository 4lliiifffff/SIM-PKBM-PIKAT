{{-- =========================================================================
     KOMPONEN REUSABLE: MODAL KONFIRMASI (STANDAR SIMPIKAT)
     Digunakan untuk konfirmasi hapus data, kunci data, pembatalan, dsb.
     Mendukung Alpine.js event dispatching atau form submission langsung.
     
     Parameter Props:
     - $id          : ID unik modal (default: 'modal-konfirmasi-umum')
     - $judul       : Judul modal (default: 'Konfirmasi Tindakan')
     - $pesan       : Pesan peringatan / penjelasan
     - $tipe        : 'bahaya' (merah), 'peringatan' (kuning), 'info' (biru)
     - $teksKonfirm : Teks tombol eksekusi (default: 'Ya, Lanjutkan')
     - $teksBatal   : Teks tombol batal (default: 'Batal')
     ========================================================================= --}}
@props([
    'id' => 'modal-konfirmasi-umum',
    'judul' => 'Konfirmasi Tindakan',
    'pesan' => 'Apakah Anda yakin ingin melanjutkan tindakan ini? Data yang telah diubah atau dihapus mungkin tidak dapat dipulihkan.',
    'tipe' => 'bahaya',
    'teksKonfirm' => 'Ya, Lanjutkan',
    'teksBatal' => 'Batal',
    'actionUrl' => '#',
    'method' => 'POST'
])

<div x-data="{ open: false, targetUrl: '{{ $actionUrl }}', targetMethod: '{{ $method }}', targetPesan: '{{ $pesan }}', targetJudul: '{{ $judul }}' }"
     @buka-modal-konfirmasi-{{ $id }}.window="
         open = true;
         if ($event.detail?.url) targetUrl = $event.detail.url;
         if ($event.detail?.method) targetMethod = $event.detail.method || 'POST';
         if ($event.detail?.pesan) targetPesan = $event.detail.pesan;
         if ($event.detail?.judul) targetJudul = $event.detail.judul;
     "
     x-show="open"
     x-cloak
     class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-slate-900/70 backdrop-blur-sm"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     role="dialog"
     aria-modal="true">

    <div @click.away="open = false"
         class="bg-white border border-slate-200 w-full max-w-md rounded-3xl p-6 shadow-2xl overflow-hidden transform transition-all"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95 -translate-y-4"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 -translate-y-4">

        {{-- Icon Header --}}
        <div class="flex items-center gap-4 mb-4">
            @if($tipe === 'bahaya')
                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0 border border-rose-100">
                    <x-komponen.ikon nama="alert" kelas="w-6 h-6" />
                </div>
            @elseif($tipe === 'peringatan')
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 border border-amber-100">
                    <x-komponen.ikon nama="alert" kelas="w-6 h-6" />
                </div>
            @else
                <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0 border border-sky-100">
                    <x-komponen.ikon nama="info" kelas="w-6 h-6" />
                </div>
            @endif

            <div>
                <h3 class="text-base font-bold text-slate-900" x-text="targetJudul"></h3>
                <p class="text-xs text-slate-500 font-medium">SIMPIKAT - Sistem Informasi Manajemen</p>
            </div>
        </div>

        {{-- Body Content --}}
        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-6" x-text="targetPesan"></p>

        {{-- Form / Actions --}}
        <form :action="targetUrl" method="POST" class="flex items-center justify-end gap-3">
            @csrf
            <template x-if="targetMethod !== 'POST'">
                <input type="hidden" name="_method" :value="targetMethod">
            </template>

            <button type="button"
                    @click="open = false"
                    class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
                {{ $teksBatal }}
            </button>

            <button type="submit"
                    class="px-4 py-2.5 rounded-xl text-xs font-bold text-white transition-all shadow-sm {{ $tipe === 'bahaya' ? 'bg-rose-600 hover:bg-rose-700 shadow-rose-600/20' : ($tipe === 'peringatan' ? 'bg-amber-600 hover:bg-amber-700 shadow-amber-600/20' : 'bg-primary hover:bg-primary-dark') }}">
                {{ $teksKonfirm }}
            </button>
        </form>
    </div>
</div>
