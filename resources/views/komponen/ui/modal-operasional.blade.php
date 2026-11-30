{{-- =========================================================================
     KOMPONEN REUSABLE: MODAL OPERASIONAL / BOTTOM SHEET FORMULIR (STANDAR SIMPIKAT)
     Desain adaptif mobile-first:
     - Di mobile (< sm): Bertransformasi menjadi Bottom Sheet Drawer menempel di bawah
       dengan Grabber / Handle Bar di atas, border melengkung atas, dan tombol jempol aman.
     - Di desktop (>= sm): Berpusat di tengah layar (centered dialog) dengan max-width terukur.
     - Mendukung backdrop dismiss (klik luar untuk tutup) & ESC key dismiss.
     - 100% Bebas backdrop blur (menggunakan drop overlay hitam polos backdrop:bg-black/60).
     ========================================================================= --}}
@props([
    'id' => null,                           // ID unik dialog (wajib atau opsional jika idModal diisi)
    'idModal' => null,                      // Alias untuk id
    'eventTrigger' => null,                 // Nama event custom Alpine.js untuk membuka modal
    'judul' => 'Formulir Operasional',      // Judul modal
    'subjudul' => null,                    // Subjudul / deskripsi kecil
    'ikon' => null,                        // Nama ikon dari x-komponen.ikon
    'warnaIkon' => 'navy',                 // navy, emerald, rose, amber, sky, slate, violet
    'lebar' => 'lg',                       // sm, md, lg, xl, 2xl, 3xl, 4xl
    'formAction' => null,                  // Action URL jika membungkus form
    'formActionDinamis' => null,           // Ekspresi Alpine :action jika URL form dinamis
    'formMethod' => 'POST',                // Method form (POST, GET, PUT, PATCH, DELETE)
    'target' => null,                      // Target window/tab (misal: '_blank')
    'enctype' => null,                     // misal: 'multipart/form-data'
    'teksSubmit' => null,                  // Teks tombol submit utama (jika menggunakan form bawaan)
    'teksBatal' => 'Batal',                // Teks tombol batal
    'varianSubmit' => 'primary',           // primary, emerald, danger, secondary
    'tipeSubmit' => 'submit',              // submit, button
    'idForm' => null,                      // ID opsional untuk elemen form
])

@php
    $id = $id ?? $idModal ?? 'modal-operasional-' . uniqid();

    // Pemetaan max-width desktop
    $mapLebar = [
        'sm'  => 'sm:max-w-sm',
        'md'  => 'sm:max-w-md',
        'lg'  => 'sm:max-w-lg',
        'xl'  => 'sm:max-w-xl',
        '2xl' => 'sm:max-w-2xl',
        '3xl' => 'sm:max-w-3xl',
        '4xl' => 'sm:max-w-4xl',
    ];
    $kelasLebar = $mapLebar[$lebar] ?? 'sm:max-w-lg';

    // Pemetaan styling ikon
    $mapWarnaIkon = [
        'navy'    => 'bg-navy-50 text-navy-800 border-navy-100',
        'emerald' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
        'rose'    => 'bg-rose-50 text-rose-700 border-rose-100',
        'amber'   => 'bg-amber-50 text-amber-700 border-amber-100',
        'sky'     => 'bg-sky-50 text-sky-700 border-sky-100',
        'slate'   => 'bg-slate-100 text-slate-700 border-slate-200',
        'violet'  => 'bg-violet-50 text-violet-700 border-violet-100',
    ];
    $kelasWarnaIkon = $mapWarnaIkon[$warnaIkon] ?? $mapWarnaIkon['navy'];
@endphp

@once
<style>
    dialog:not([open]) {
        display: none !important;
    }
</style>
@endonce

<dialog id="{{ $id }}"
        @if($eventTrigger) x-data @open-{{ $eventTrigger }}.window="$el.showModal()" @{{ $eventTrigger }}.window="$el.showModal()" @endif
        onclick="if (event.target === this) this.close()"
        class="modal-sheet-mobile scrollbar-hidden p-0 w-full max-w-full {{ $kelasLebar }} bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">

    {{-- Handle Bar Grabber khusus mode Mobile (Bottom Sheet Presensi Pikat Style) --}}
    <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]">
        <div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div>
    </div>

    {{-- Header Modal --}}
    <div class="px-5 py-4 sm:p-5 border-b border-slate-100 flex items-center justify-between gap-3 bg-slate-50 sticky top-0 z-10 max-w-full">
        <div class="flex items-center gap-3 min-w-0">
            @if($ikon)
                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-2xl flex items-center justify-center shrink-0 border {{ $kelasWarnaIkon }} shadow-xs">
                    <x-komponen.ikon :nama="$ikon" kelas="w-5 h-5 sm:w-5.5 sm:h-5.5" />
                </div>
            @endif
            <div class="min-w-0">
                <h3 class="text-sm sm:text-base font-black text-slate-900 tracking-tight truncate">
                    {{ $judul }}
                </h3>
                @if($subjudul)
                    <p class="text-[11px] sm:text-xs text-slate-500 font-medium truncate">
                        {{ $subjudul }}
                    </p>
                @endif
            </div>
        </div>

        {{-- Tombol Tutup Silang (X) --}}
        <button type="button"
                onclick="document.getElementById('{{ $id }}').close()"
                class="w-9 h-9 sm:w-8 sm:h-8 flex items-center justify-center rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-400 hover:text-slate-800 transition-colors shrink-0 cursor-pointer"
                aria-label="Tutup modal">
            <x-komponen.ikon nama="x" kelas="w-4 h-4 sm:w-4.5 sm:h-4.5" />
        </button>
    </div>

    {{-- Wrapper Konten (Form atau Div Biasa) --}}
    @if($formAction || $formActionDinamis)
        <form @if($formActionDinamis) :action="{{ $formActionDinamis }}" @else action="{{ $formAction }}" @endif
              method="{{ strtoupper($formMethod) === 'GET' ? 'GET' : 'POST' }}"
              @if($target) target="{{ $target }}" @endif
              onsubmit="if (this.dataset.submitting === 'true') { return false; } if ('{{ $target }}' !== '_blank') { this.dataset.submitting = 'true'; const btn = this.querySelector('button[type=submit]'); if (btn) { btn.disabled = true; btn.classList.add('opacity-75', 'cursor-not-allowed'); } } else { setTimeout(() => this.closest('dialog').close(), 150); }"
              @if($idForm) id="{{ $idForm }}" @endif
              @if($enctype) enctype="{{ $enctype }}" @endif
              class="flex flex-col w-full max-w-full overflow-x-hidden">
            @if(strtoupper($formMethod) !== 'GET')
                @csrf
            @endif
            @if(in_array(strtoupper($formMethod), ['PUT', 'PATCH', 'DELETE']))
                @method(strtoupper($formMethod))
            @endif

            {{-- Area Body Konten Scrollable --}}
            <div class="p-4 sm:p-6 space-y-4 sm:space-y-5 flex-1 w-full max-w-full overflow-x-hidden">
                {{ $slot }}
            </div>

            {{-- Area Footer Aksi --}}
            @if(isset($slotFooter))
                <div class="px-4 py-3.5 sm:px-6 sm:py-4 bg-slate-50 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 sm:gap-2.5 sticky bottom-0 z-10 w-full max-w-full">
                    {{ $slotFooter }}
                </div>
            @elseif($teksSubmit)
                <div class="px-4 py-3.5 sm:px-6 sm:py-4 bg-slate-50 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 sm:gap-2.5 sticky bottom-0 z-10 w-full max-w-full">
                    <button type="button"
                            onclick="document.getElementById('{{ $id }}').close()"
                            class="w-full sm:w-auto min-h-[44px] px-4 py-2.5 text-xs font-bold text-slate-600 hover:text-slate-800 bg-white hover:bg-slate-100 rounded-xl border border-slate-200 transition-colors cursor-pointer text-center flex items-center justify-center">
                        {{ $teksBatal }}
                    </button>
                    <button type="{{ $tipeSubmit }}"
                            class="w-full sm:w-auto min-h-[44px] px-5 py-2.5 text-xs font-bold text-white rounded-xl shadow-xs transition-all flex items-center justify-center gap-1.5 cursor-pointer
                            @if($varianSubmit === 'emerald') bg-emerald-600 hover:bg-emerald-700
                            @elseif($varianSubmit === 'danger') bg-rose-600 hover:bg-rose-700
                            @elseif($varianSubmit === 'secondary') bg-slate-800 hover:bg-slate-900
                            @else bg-navy-800 hover:bg-navy-900 @endif">
                        {{ $teksSubmit }}
                    </button>
                </div>
            @endif
        </form>
    @else
        {{-- Area Body Konten Scrollable --}}
        <div class="p-4 sm:p-6 space-y-4 sm:space-y-5 flex-1 w-full max-w-full overflow-x-hidden">
            {{ $slot }}
        </div>

        {{-- Area Footer Aksi jika ada slotFooter --}}
        @if(isset($slotFooter))
            <div class="px-4 py-3.5 sm:px-6 sm:py-4 bg-slate-50 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 sm:gap-2.5 sticky bottom-0 z-10 w-full max-w-full">
                {{ $slotFooter }}
            </div>
        @endif
    @endif
</dialog>
