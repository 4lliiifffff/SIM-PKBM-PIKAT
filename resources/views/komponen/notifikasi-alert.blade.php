{{-- =========================================================================
     KOMPONEN REUSABLE: NOTIFIKASI & FLASH ALERT (STANDAR SIMPIKAT)
     Digunakan untuk menampilkan pesan sukses, error, peringatan, info, dan error validasi.
     Mendukung auto-dismiss dengan timer serta transisi halus Alpine.js.
     ========================================================================= --}}
@if(session('sukses') || session('pesan_sukses') || session('error') || session('pesan_error') || session('peringatan') || session('info') || $errors->any())
    <div class="mb-6 space-y-3" role="region" aria-label="Pemberitahuan Sistem">

        {{-- Pesan Sukses --}}
        @if(session('sukses') || session('pesan_sukses'))
            <div x-data="{ show: true }"
                 x-init="setTimeout(() => show = false, 5000)"
                 x-show="show"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-300 transform"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="flex items-start gap-3 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 shadow-sm shadow-emerald-500/5">
                <div class="p-1 rounded-xl bg-emerald-500/10 text-emerald-600 shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="flex-1 pt-0.5">
                    <p class="text-xs sm:text-sm font-semibold text-emerald-900">
                        {{ session('sukses') ?? session('pesan_sukses') }}
                    </p>
                </div>
                <button @click="show = false" type="button" class="p-1 rounded-lg text-emerald-500 hover:text-emerald-800 hover:bg-emerald-100/60 transition-colors" aria-label="Tutup notifikasi">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        {{-- Pesan Error --}}
        @if(session('error') || session('pesan_error'))
            <div x-data="{ show: true }"
                 x-init="setTimeout(() => show = false, 7000)"
                 x-show="show"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-300 transform"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="flex items-start gap-3 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 shadow-sm shadow-rose-500/5">
                <div class="p-1 rounded-xl bg-rose-500/10 text-rose-600 shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                </div>
                <div class="flex-1 pt-0.5">
                    <p class="text-xs sm:text-sm font-semibold text-rose-900">
                        {{ session('error') ?? session('pesan_error') }}
                    </p>
                </div>
                <button @click="show = false" type="button" class="p-1 rounded-lg text-rose-500 hover:text-rose-800 hover:bg-rose-100/60 transition-colors" aria-label="Tutup notifikasi">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        {{-- Pesan Peringatan --}}
        @if(session('peringatan'))
            <div x-data="{ show: true }"
                 x-init="setTimeout(() => show = false, 6000)"
                 x-show="show"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-300 transform"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="flex items-start gap-3 p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 shadow-sm shadow-amber-500/5">
                <div class="p-1 rounded-xl bg-amber-500/10 text-amber-600 shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                </div>
                <div class="flex-1 pt-0.5">
                    <p class="text-xs sm:text-sm font-semibold text-amber-900">
                        {{ session('peringatan') }}
                    </p>
                </div>
                <button @click="show = false" type="button" class="p-1 rounded-lg text-amber-500 hover:text-amber-800 hover:bg-amber-100/60 transition-colors" aria-label="Tutup notifikasi">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        {{-- Pesan Informasi --}}
        @if(session('info'))
            <div x-data="{ show: true }"
                 x-init="setTimeout(() => show = false, 5000)"
                 x-show="show"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-300 transform"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="flex items-start gap-3 p-4 rounded-2xl bg-sky-50 border border-sky-200 text-sky-900 shadow-sm shadow-sky-500/5">
                <div class="p-1 rounded-xl bg-sky-500/10 text-sky-600 shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                    </svg>
                </div>
                <div class="flex-1 pt-0.5">
                    <p class="text-xs sm:text-sm font-semibold text-sky-900">
                        {{ session('info') }}
                    </p>
                </div>
                <button @click="show = false" type="button" class="p-1 rounded-lg text-sky-500 hover:text-sky-800 hover:bg-sky-100/60 transition-colors" aria-label="Tutup notifikasi">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        {{-- Error Validasi Formulir ($errors) --}}
        @if($errors->any())
            <div x-data="{ show: true }"
                 x-show="show"
                 class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="p-1 rounded-lg bg-rose-500/10 text-rose-600">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                            </svg>
                        </div>
                        <h4 class="text-xs sm:text-sm font-bold text-rose-900">Terdapat kesalahan pada isian formulir:</h4>
                    </div>
                    <button @click="show = false" type="button" class="text-rose-500 hover:text-rose-800" aria-label="Tutup error">✕</button>
                </div>
                <ul class="list-disc list-inside space-y-1 text-xs text-rose-700 pl-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

    </div>
@endif
