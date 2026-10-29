{{-- =========================================================================
     KOMPONEN REUSABLE: MODAL KONFIRMASI (STANDAR SIMPIKAT)
     Digunakan untuk konfirmasi hapus data, kunci data, pembatalan, dsb.
     Mendukung Alpine.js event dispatching atau form submission langsung.
     Sesuai standar UI Bottom-Sheet Mobile-First & Backdrop Hitam Pekat tanpa blur.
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

<div id="modal-konfirmasi-{{ $id }}"
     x-data="{
        open: false,
        targetUrl: '{{ $actionUrl }}',
        targetMethod: '{{ $method }}',
        targetPesan: '{{ $pesan }}',
        targetJudul: '{{ $judul }}',
        targetTipe: '{{ $tipe }}',
        targetTeksKonfirm: '{{ $teksKonfirm }}',
        targetTeksBatal: '{{ $teksBatal }}',
        formElement: null,

        eksekusi() {
            if (this.formElement && typeof this.formElement.submit === 'function') {
                this.open = false;
                // Cegah loop konfirmasi saat submit form asli
                this.formElement.dataset.dikonfirmasi = 'true';
                this.formElement.submit();
            } else if (this.targetUrl && this.targetUrl !== '#') {
                this.$refs.formInternal.submit();
            } else {
                this.open = false;
            }
        }
    }"
    @buka-modal-konfirmasi-{{ $id }}.window="
        open = true;
        if ($event.detail?.url) targetUrl = $event.detail.url;
        if ($event.detail?.method) targetMethod = $event.detail.method || 'POST';
        if ($event.detail?.pesan) targetPesan = $event.detail.pesan;
        if ($event.detail?.judul) targetJudul = $event.detail.judul;
        if ($event.detail?.tipe) targetTipe = $event.detail.tipe;
        if ($event.detail?.teksKonfirm) targetTeksKonfirm = $event.detail.teksKonfirm;
        if ($event.detail?.teksBatal) targetTeksBatal = $event.detail.teksBatal;
        formElement = $event.detail?.form || null;
    "
    x-show="open"
    x-cloak
    class="fixed inset-0 z-[99999] flex items-end sm:items-center justify-center p-0 sm:p-4 bg-black/60"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    role="dialog"
    aria-modal="true"
    aria-labelledby="judul-modal-konfirmasi-{{ $id }}">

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
            {{-- Ikon Status Dinamis --}}
            <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl flex items-center justify-center shrink-0 border"
                 :class="{
                     'bg-rose-50 text-rose-600 border-rose-100': targetTipe === 'bahaya',
                     'bg-amber-50 text-amber-600 border-amber-100': targetTipe === 'peringatan',
                     'bg-sky-50 text-sky-600 border-sky-100': targetTipe === 'info'
                 }">
                <template x-if="targetTipe === 'bahaya' || targetTipe === 'peringatan'">
                    <x-komponen.ikon nama="alert" kelas="w-5 h-5 sm:w-6 sm:h-6" />
                </template>
                <template x-if="targetTipe === 'info'">
                    <x-komponen.ikon nama="info" kelas="w-5 h-5 sm:w-6 sm:h-6" />
                </template>
            </div>

            <div class="min-w-0 flex-1">
                <h3 id="judul-modal-konfirmasi-{{ $id }}" class="text-sm sm:text-base font-black text-slate-900 truncate" x-text="targetJudul"></h3>
                <p class="text-[11px] text-slate-500 font-medium">SIMPIKAT - Sistem Informasi Manajemen</p>
            </div>

            <button type="button" @click="open = false" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors" aria-label="Tutup dialog">
                <x-komponen.ikon nama="x" kelas="w-4 h-4" />
            </button>
        </div>

        {{-- Body Content --}}
        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-6" x-text="targetPesan"></p>

        {{-- Form Actions --}}
        <form x-ref="formInternal" :action="targetUrl" method="POST" @submit.prevent="eksekusi" class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 sm:gap-2.5">
            @csrf
            <template x-if="targetMethod !== 'POST'">
                <input type="hidden" name="_method" :value="targetMethod">
            </template>

            <button type="button"
                    @click="open = false"
                    class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition-colors">
                <span x-text="targetTeksBatal"></span>
            </button>

            <button type="submit"
                    class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-white text-xs font-bold transition-colors shadow-xs"
                    :class="{
                        'bg-rose-600 hover:bg-rose-700': targetTipe === 'bahaya',
                        'bg-amber-600 hover:bg-amber-700': targetTipe === 'peringatan',
                        'bg-[#1B3A78] hover:bg-navy-900': targetTipe === 'info'
                    }">
                <span x-text="targetTeksKonfirm"></span>
            </button>
        </form>
    </div>
</div>

<script>
    if (typeof window.bukaKonfirmasiGlobal === 'undefined') {
        window.bukaKonfirmasiGlobal = function(opsi = {}) {
            const modalId = opsi.id || '{{ $id }}';
            window.dispatchEvent(new CustomEvent('buka-modal-konfirmasi-' + modalId, {
                detail: {
                    judul: opsi.judul || 'Konfirmasi Tindakan',
                    pesan: opsi.pesan || 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
                    url: opsi.url || '#',
                    method: opsi.method || 'POST',
                    tipe: opsi.tipe || 'bahaya',
                    teksKonfirm: opsi.teksKonfirm || 'Ya, Lanjutkan',
                    teksBatal: opsi.teksBatal || 'Batal',
                    form: opsi.form || null
                }
            }));
        };
    }
</script>
