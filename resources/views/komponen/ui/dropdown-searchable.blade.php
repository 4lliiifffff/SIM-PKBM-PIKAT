@props([
    'name' => 'select',
    'id' => null,
    'label' => null,
    'placeholder' => 'Pilih salah satu...',
    'opsi' => [], // Array asosiatif [value => label] atau array of objects [['value' => '', 'label' => '', 'subtext' => '']]
    'value' => null,
    'required' => false,
    'disabled' => false,
    'searchPlaceholder' => 'Ketik untuk mencari...',
    'autoSubmit' => false,
    'clearable' => false,
    'ukuran' => 'sm', // 'xs', 'sm', 'md'
    'class' => '',
])

@php
    $actualName = ($name !== 'select') ? $name : ($attributes->get('nama') ?? $attributes->get('name') ?? 'select');
    $name = $actualName;
    $id = $id ?? 'dropdown_' . $name . '_' . Str::random(6);
    $selectedVal = old($name, $value);

    // Normalisasi opsi ke format standar: [['value' => ..., 'label' => ..., 'subtext' => ...]]
    $normalizedOptions = [];
    foreach ($opsi as $k => $v) {
        if (is_array($v)) {
            $normalizedOptions[] = [
                'value' => (string) ($v['value'] ?? $v['nilai'] ?? $k),
                'label' => (string) ($v['label'] ?? $v['nama'] ?? $v['teks'] ?? $v['text'] ?? $k),
                'subtext' => isset($v['subtext']) ? (string) $v['subtext'] : (isset($v['subteks']) ? (string) $v['subteks'] : (isset($v['keterangan']) ? (string) $v['keterangan'] : null)),
            ];
        } else {
            $normalizedOptions[] = [
                'value' => (string) $k,
                'label' => (string) $v,
                'subtext' => null,
            ];
        }
    }

    // Cari label terpilih awal
    $initialLabel = '';
    $initialSubtext = '';
    foreach ($normalizedOptions as $opt) {
        if ((string) $opt['value'] === (string) $selectedVal) {
            $initialLabel = $opt['label'];
            $initialSubtext = $opt['subtext'] ?? '';
            break;
        }
    }

    $paddingUkuran = match($ukuran) {
        'xs' => 'py-1 px-2.5 text-[11px] min-h-[30px]',
        'md' => 'py-2.5 px-3.5 text-xs min-h-[44px]',
        default => 'py-2 px-3 text-xs min-h-[38px]',
    };
@endphp

<div
    x-data="dropdownSearchable({
        selectedVal: @js((string)($selectedVal ?? '')),
        initialLabel: @js((string)$initialLabel),
        initialSubtext: @js((string)$initialSubtext),
        daftarOpsi: @js($normalizedOptions),
        autoSubmit: @js((bool)$autoSubmit)
    })"
    @keydown.escape.window="buka = false"
    @click.away="buka = false"
    @set-dropdown-value.window="if ($event.detail && $event.detail.id === '{{ $id }}') { setNilai($event.detail.value); }"
    class="relative w-full max-w-full {{ $class }}"
    id="{{ $id }}"
>
    {{-- Label Lapangan jika disertakan --}}
    @if($label)
        <label class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-1">
            {{ $label }}
            @if($required) <span class="text-rose-600">*</span> @endif
        </label>
    @endif

    {{-- Hidden native input untuk integrasi form --}}
    <input
        type="hidden"
        name="{{ $name }}"
        x-ref="inputHidden"
        :value="terpilihValue"
        @if($required) required @endif
    />

    {{-- Trigger Button yang Serasi dengan Komponen Tombol --}}
    <button
        type="button"
        @click="if(!{{ $disabled ? 'true' : 'false' }}) { buka = !buka; if(buka) fokusKeInputCari(); }"
        :aria-expanded="buka"
        aria-haspopup="listbox"
        @disabled($disabled)
        class="w-full flex items-center justify-between gap-2 bg-white border border-slate-200 hover:border-slate-300 focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10 rounded-xl transition-all shadow-2xs text-left cursor-pointer {{ $paddingUkuran }} {{ $disabled ? 'opacity-60 bg-slate-50 cursor-not-allowed' : '' }}"
    >
        <div class="flex items-center gap-2 min-w-0 flex-1 truncate">
            <template x-if="terpilihLabel">
                <div class="truncate">
                    <span class="font-bold text-slate-900" x-text="terpilihLabel"></span>
                    <template x-if="terpilihSubtext">
                        <span class="text-[10px] text-slate-500 font-normal ml-1" x-text="'(' + terpilihSubtext + ')'"></span>
                    </template>
                </div>
            </template>
            <template x-if="!terpilihLabel">
                <span class="text-slate-400 font-medium truncate">{{ $placeholder }}</span>
            </template>
        </div>

        <div class="flex items-center gap-1.5 shrink-0 text-slate-400">
            @if($clearable)
                <span
                    x-show="terpilihValue"
                    @click.stop="bersihkan()"
                    class="p-0.5 rounded-full hover:bg-slate-100 hover:text-slate-700 transition-colors"
                    title="Hapus pilihan"
                >
                    <x-komponen.ikon nama="x" kelas="w-3.5 h-3.5" />
                </span>
            @endif

            <span class="transition-transform duration-200" :class="{ 'rotate-180 text-slate-900': buka }">
                <x-komponen.ikon nama="chevron-down" kelas="w-3.5 h-3.5" />
            </span>
        </div>
    </button>

    {{-- Dropdown Container: Mengikuti persis lebar tombol trigger di mobile agar tidak memicu overflow horizontal --}}
    <div
        x-show="buka"
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 translate-y-1 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-1 scale-95"
        x-cloak
        class="absolute z-50 mt-1.5 inset-x-0 w-full min-w-0 max-w-full bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden sm:inset-auto sm:left-0 sm:w-full"
        style="display: none;"
    >
        {{-- Kotak Pencarian Terintegrasi --}}
        <div class="p-2 border-b border-slate-100 bg-slate-50/70">
            <div class="relative flex items-center">
                <span class="absolute left-2.5 text-slate-400 pointer-events-none">
                    <x-komponen.ikon nama="search" kelas="w-3.5 h-3.5" />
                </span>
                <input
                    type="text"
                    x-ref="inputCari"
                    x-model="cari"
                    @keydown.arrow-down.prevent="navigasiKeyboard('bawah')"
                    @keydown.arrow-up.prevent="navigasiKeyboard('atas')"
                    @keydown.enter.prevent="pilihFokus()"
                    placeholder="{{ $searchPlaceholder }}"
                    class="w-full pl-8 pr-7 py-1.5 text-xs bg-white border border-slate-200 rounded-lg text-slate-900 placeholder-slate-400 focus:outline-none focus:border-slate-900 focus:ring-1 focus:ring-slate-900"
                />
                <button
                    type="button"
                    x-show="cari.length > 0"
                    @click="cari = ''; $refs.inputCari.focus()"
                    class="absolute right-2 text-slate-400 hover:text-slate-600 p-0.5"
                >
                    <x-komponen.ikon nama="x" kelas="w-3 h-3" />
                </button>
            </div>
        </div>

        {{-- Daftar Opsi Hasil Pencarian --}}
        <div
            x-ref="listOpsi"
            class="max-h-56 overflow-y-auto divide-y divide-slate-50 p-1 overscroll-contain"
            role="listbox"
        >
            <template x-for="(item, index) in opsiDifilter" :key="item.value">
                <div
                    @click="pilih(item)"
                    @mouseenter="fokusIndex = index"
                    :data-fokus="fokusIndex === index"
                    :class="{
                        'bg-slate-900 text-white': terpilihValue === item.value && fokusIndex !== index,
                        'bg-slate-100 text-slate-900 font-bold': fokusIndex === index && terpilihValue !== item.value,
                        'bg-slate-900 text-white font-bold': terpilihValue === item.value && fokusIndex === index,
                        'text-slate-700 hover:bg-slate-50': terpilihValue !== item.value && fokusIndex !== index
                    }"
                    class="px-3 py-2 rounded-xl text-xs flex items-center justify-between gap-2 cursor-pointer transition-colors select-none"
                    role="option"
                    :aria-selected="terpilihValue === item.value"
                >
                    <div class="min-w-0 flex-1">
                        <div class="truncate font-semibold" x-text="item.label"></div>
                        <template x-if="item.subtext">
                            <div
                                class="text-[10px] truncate mt-0.5"
                                :class="terpilihValue === item.value ? 'text-slate-300' : 'text-slate-400'"
                                x-text="item.subtext"
                            ></div>
                        </template>
                    </div>

                    <template x-if="terpilihValue === item.value">
                        <x-komponen.ikon nama="check" kelas="w-3.5 h-3.5 text-emerald-400 shrink-0" />
                    </template>
                </div>
            </template>

            {{-- State Kosong / Tidak Ada Hasil --}}
            <template x-if="opsiDifilter.length === 0">
                <div class="px-3 py-5 text-center text-xs text-slate-400 font-medium">
                    <p>Tidak ada opsi yang cocok dengan "<span class="font-bold text-slate-600" x-text="cari"></span>"</p>
                </div>
            </template>
        </div>
    </div>
</div>
