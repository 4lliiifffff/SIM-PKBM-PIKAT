{{-- =========================================================================
     KOMPONEN REUSABLE: NOTIFIKASI POP-UP / FLOATING TOAST (STANDAR SIMPIKAT)
     Mendukung Flash Session Laravel + Custom JavaScript Event Dispatching ('notifikasi')
     Tampil melayang di sudut kanan atas dengan Progress Timer Bar dan Auto-Dismiss
     ========================================================================= --}}
<div x-data="{
        notifikasiList: [],
        tambah(tipe, pesan, judul = '', durasi = 4500) {
            if (!pesan) return;
            const id = Date.now() + Math.random().toString(36).substr(2, 4);
            const item = { id, tipe, pesan, judul, show: true, durasi };
            this.notifikasiList.push(item);

            setTimeout(() => {
                this.tutup(id);
            }, durasi);
        },
        tutup(id) {
            const idx = this.notifikasiList.findIndex(n => n.id === id);
            if (idx !== -1) {
                this.notifikasiList[idx].show = false;
                setTimeout(() => {
                    this.notifikasiList = this.notifikasiList.filter(n => n.id !== id);
                }, 300);
            }
        }
    }"
    x-init="
        {{-- Flash Session Sukses (Mendukung 'sukses', 'pesan_sukses', 'success') --}}
        @if(session('sukses') || session('pesan_sukses') || session('success'))
            tambah('sukses', {{ Js::from(session('sukses') ?? session('pesan_sukses') ?? session('success')) }}, 'Berhasil!', 4500);
        @endif

        {{-- Flash Session Error (Mendukung 'error', 'pesan_error', 'gagal') --}}
        @if(session('error') || session('pesan_error') || session('gagal'))
            tambah('error', {{ Js::from(session('error') ?? session('pesan_error') ?? session('gagal')) }}, 'Gagal!', 6000);
        @endif

        {{-- Flash Session Peringatan (Mendukung 'peringatan', 'warning') --}}
        @if(session('peringatan') || session('warning'))
            tambah('peringatan', {{ Js::from(session('peringatan') ?? session('warning')) }}, 'Perhatian!', 5000);
        @endif

        {{-- Flash Session Info (Mendukung 'info', 'pesan', 'status') --}}
        @if(session('info') || session('pesan') || session('status'))
            tambah('info', {{ Js::from(session('info') ?? session('pesan') ?? session('status')) }}, 'Informasi', 4500);
        @endif

        {{-- Validasi Kesalahan Formulir Laravel ($errors) --}}
        @if(isset($errors) && $errors instanceof \Illuminate\Support\ViewErrorBag && $errors->any())
            @php
                $pesanErrorGabungan = implode(' • ', $errors->all());
            @endphp
            tambah('error', {{ Js::from($pesanErrorGabungan) }}, 'Kesalahan Validasi Formulir', 7000);
        @elseif(isset($errors) && is_array($errors) && !empty($errors))
            @php
                $pesanErrorGabungan = implode(' • ', \Illuminate\Support\Arr::flatten($errors));
            @endphp
            tambah('error', {{ Js::from($pesanErrorGabungan) }}, 'Kesalahan Validasi Formulir', 7000);
        @endif

        {{-- Event Listener Global JavaScript --}}
        window.addEventListener('notifikasi', (e) => {
            if (e.detail) {
                tambah(
                    e.detail.tipe || 'sukses',
                    e.detail.pesan || '',
                    e.detail.judul || (e.detail.tipe === 'error' ? 'Gagal!' : (e.detail.tipe === 'peringatan' ? 'Perhatian!' : (e.detail.tipe === 'info' ? 'Informasi' : 'Berhasil!'))),
                    e.detail.durasi || 4500
                );
            }
        });
    "
    class="fixed top-[4.5rem] sm:top-6 inset-x-3 sm:inset-x-auto sm:right-6 z-[99999] max-w-[calc(100vw-1.5rem)] sm:max-w-md w-auto sm:w-full flex flex-col gap-2.5 sm:gap-3 pointer-events-none"
    role="region"
    aria-label="Pemberitahuan Sistem">

    <template x-for="item in notifikasiList" :key="item.id">
        <div x-show="item.show"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 translate-x-8 scale-95"
             x-transition:enter-end="opacity-100 translate-x-0 scale-100"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="opacity-100 translate-x-0 scale-100"
             x-transition:leave-end="opacity-0 translate-x-8 scale-95"
             class="pointer-events-auto bg-white border border-slate-200/90 rounded-2xl shadow-2xl shadow-slate-900/10 p-4 relative overflow-hidden flex items-start gap-3.5 transition-all">

            {{-- Ikon Status --}}
            <div class="shrink-0 p-2 rounded-xl flex items-center justify-center mt-0.5"
                 :class="{
                     'bg-emerald-50 text-emerald-600 border border-emerald-100': item.tipe === 'sukses',
                     'bg-rose-50 text-rose-600 border border-rose-100': item.tipe === 'error',
                     'bg-amber-50 text-amber-600 border border-amber-100': item.tipe === 'peringatan',
                     'bg-sky-50 text-sky-600 border border-sky-100': item.tipe === 'info'
                 }">
                <template x-if="item.tipe === 'sukses'">
                    <x-komponen.ikon nama="check-circle" kelas="w-5 h-5" />
                </template>
                <template x-if="item.tipe === 'error'">
                    <x-komponen.ikon nama="alert" kelas="w-5 h-5" />
                </template>
                <template x-if="item.tipe === 'peringatan'">
                    <x-komponen.ikon nama="alert" kelas="w-5 h-5" />
                </template>
                <template x-if="item.tipe === 'info'">
                    <x-komponen.ikon nama="info" kelas="w-5 h-5" />
                </template>
            </div>

            {{-- Isi Teks Notifikasi --}}
            <div class="flex-1 min-w-0 pr-1">
                <h4 class="text-xs font-black text-slate-900 leading-tight" x-text="item.judul"></h4>
                <p class="text-xs text-slate-600 font-medium leading-relaxed mt-1 break-words" x-text="item.pesan"></p>
            </div>

            {{-- Tombol Tutup --}}
            <button @click="tutup(item.id)"
                    type="button"
                    class="shrink-0 p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors"
                    aria-label="Tutup notifikasi">
                <x-komponen.ikon nama="x" kelas="w-4 h-4" />
            </button>

            {{-- Progress Timer Bar Auto-Dismiss --}}
            <div class="absolute bottom-0 left-0 right-0 h-1 bg-slate-100">
                <div class="h-full origin-left"
                     :class="{
                         'bg-emerald-500': item.tipe === 'sukses',
                         'bg-rose-500': item.tipe === 'error',
                         'bg-amber-500': item.tipe === 'peringatan',
                         'bg-sky-500': item.tipe === 'info'
                     }"
                     :style="`animation: shrinkProgress ${item.durasi}ms linear forwards;`">
                </div>
            </div>
        </div>
    </template>
</div>

{{-- Global Helper Script untuk Pemanggilan JavaScript Simpel --}}
<script>
    if (typeof window.notifikasi === 'undefined') {
        window.notifikasi = {
            tambah(tipe, pesan, judul = '', durasi = 4500) {
                window.dispatchEvent(new CustomEvent('notifikasi', {
                    detail: { tipe, pesan, judul, durasi }
                }));
            },
            sukses(pesan, judul = 'Berhasil!', durasi = 4500) {
                this.tambah('sukses', pesan, judul, durasi);
            },
            error(pesan, judul = 'Gagal!', durasi = 6000) {
                this.tambah('error', pesan, judul, durasi);
            },
            peringatan(pesan, judul = 'Perhatian!', durasi = 5000) {
                this.tambah('peringatan', pesan, judul, durasi);
            },
            info(pesan, judul = 'Informasi', durasi = 4500) {
                this.tambah('info', pesan, judul, durasi);
            }
        };
    }
</script>
