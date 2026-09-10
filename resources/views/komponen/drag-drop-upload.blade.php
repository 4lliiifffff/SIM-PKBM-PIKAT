@props([
    'name' => 'gambar',
    'label' => null,
    'default' => null,
    'accept' => 'image/*',
    'required' => false,
    'hint' => 'Tarik & lepas file di sini, atau klik untuk memilih file',
    'height' => 'h-32',
])

@php
    $inputName = $name ?? 'gambar';
    $inputLabel = $label ?? null;
    $defaultPreview = $default ?? null;
    $acceptTypes = $accept ?? 'image/*';
    $isRequired = isset($required) && $required;
    $hintText = $hint ?? 'Format: JPG, PNG, WebP (Maks 5MB)';
    $heightClass = $height ?? 'h-32';
@endphp

<div x-data="{
        isHovering: false,
        previewUrl: '{{ $defaultPreview }}',
        fileName: '',
        handleDrop(e) {
            this.isHovering = false;
            if (e.dataTransfer.files.length > 0) {
                const file = e.dataTransfer.files[0];
                this.$refs.fileInput.files = e.dataTransfer.files;
                this.updatePreview(file);
            }
        },
        handleFileSelect(e) {
            if (e.target.files.length > 0) {
                this.updatePreview(e.target.files[0]);
            }
        },
        updatePreview(file) {
            this.fileName = file.name;
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (e) => { this.previewUrl = e.target.result; };
                reader.readAsDataURL(file);
            }
        }
    }"
    class="w-full">

    @if($inputLabel)
        <label class="block text-[10px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">{{ $inputLabel }}</label>
    @endif

    <div @dragover.prevent="isHovering = true"
         @dragleave.prevent="isHovering = false"
         @drop.prevent="handleDrop($event)"
         class="relative border-2 border-dashed rounded-xl p-4 text-center transition-all cursor-pointer overflow-hidden group"
         :class="isHovering ? 'border-navy-950 bg-navy-50/70 ring-2 ring-navy-950/20' : 'border-surface-border bg-surface-base hover:border-slate-400 hover:bg-slate-50/60'">

        <input type="file"
               x-ref="fileInput"
               name="{{ $inputName }}"
               accept="{{ $acceptTypes }}"
               @change="handleFileSelect($event)"
               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20"
               {{ $isRequired ? 'required' : '' }}>

        <div class="flex flex-col items-center justify-center space-y-2 pointer-events-none">
            <template x-if="previewUrl">
                <div class="relative w-full {{ $heightClass }} rounded-lg overflow-hidden border border-surface-border bg-slate-900 shadow-xs">
                    <img :src="previewUrl" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                        <span class="text-[10px] font-bold text-white bg-black/70 px-2.5 py-1 rounded-md border border-white/20">Ganti Berkas / Foto</span>
                    </div>
                </div>
            </template>

            <template x-if="!previewUrl">
                <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 group-hover:scale-110 transition-transform shadow-xs">
                    <svg class="w-5 h-5 text-navy-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                    </svg>
                </div>
            </template>

            <p class="text-xs font-semibold text-ink-900 leading-tight">
                <span class="text-navy-950 font-bold">Tarik & Lepas Gambar</span> atau <span class="text-gold-600 underline">Pilih File</span>
            </p>
            <p class="text-[10px] text-muted-500 truncate max-w-full px-2" x-text="fileName ? fileName : '{{ $hintText }}'"></p>
        </div>
    </div>
</div>
