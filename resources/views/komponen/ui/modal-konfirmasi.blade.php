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
     class="fixed inset-0 z-[9999] flex items-end sm:items-center justify-center p-0 sm:p-4 bg-black/60"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-150"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     role="dialog"
     aria-modal="true">

    <div @click.away="open = false"
         class="bg-white border-t sm:border border-slate-200 w-full max-w-lg rounded-t-3xl sm:rounded-3xl p-5 sm:p-6 shadow-2xl overflow-hidden transform transition-all max-h-[90vh] overflow-y-auto"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95 sm:translate-y-0"
         x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95 sm:translate-y-0">

        {{-- Mobile Handle Bar --}}
        <div class="block sm:hidden w-12 h-1 bg-slate-200 rounded-full mx-auto mb-4"></div>

        {{-- Header Modal --}}
        <div class="flex items-center gap-3.5 mb-4">
            @if($tipe === 'bahaya')
                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0 border border-rose-100">
                    <x-komponen.ikon nama="alert" kelas="w-5 h-5 sm:w-6 sm:h-6" />
                </div>
            @elseif($tipe === 'peringatan')
                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 border border-amber-100">
                    <x-komponen.ikon nama="alert" kelas="w-5 h-5 sm:w-6 sm:h-6" />
                </div>
            @else
                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0 border border-sky-100">
                    <x-komponen.ikon nama="info" kelas="w-5 h-5 sm:w-6 sm:h-6" />
                </div>
            @endif

            <div class="min-w-0 flex-1">
                <h3 class="text-sm sm:text-base font-black text-slate-900 truncate" x-text="targetJudul"></h3>
                <p class="text-[11px] text-slate-500 font-medium">SIMPIKAT - Sistem Informasi Manajemen</p>
            </div>

            <button type="button" @click="open = false" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors">
                <x-komponen.ikon nama="x" kelas="w-4 h-4" />
            </button>
        </div>

        {{-- Body Content --}}
        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-6" x-text="targetPesan"></p>

        {{-- Form / Actions --}}
        <form :action="targetUrl" method="POST" class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 sm:gap-2.5">
            @csrf
            <template x-if="targetMethod !== 'POST'">
                <input type="hidden" name="_method" :value="targetMethod">
            </template>

            <x-komponen.ui.tombol
                tipe="button"
                @click="open = false"
                varian="secondary"
                ukuran="sm"
                kelas="w-full sm:w-auto">
                {{ $teksBatal }}
            </x-komponen.ui.tombol>

            <x-komponen.ui.tombol
                tipe="submit"
                :varian="$tipe === 'bahaya' ? 'danger' : ($tipe === 'peringatan' ? 'amber' : 'primary')"
                ukuran="sm"
                kelas="w-full sm:w-auto">
                {{ $teksKonfirm }}
            </x-komponen.ui.tombol>
        </form>
    </div>
</div>
