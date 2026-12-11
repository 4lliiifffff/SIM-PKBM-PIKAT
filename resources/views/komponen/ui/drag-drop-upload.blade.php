@props([
    'id' => null,
    'name' => null,
    'namaInput' => null,
    'label' => null,
    'default' => null,
    'accept' => null,
    'formatMimes' => null,
    'required' => null,
    'diperlukan' => null,
    'hint' => null,
    'labelFormat' => null,
    'height' => 'h-36',
    'crop' => true,
    'aspectRatio' => null,
    'compress' => true,
    'maxDimension' => 1920,
    'compressionQuality' => 0.82,
    'maxSize' => null,
])

@php
    $inputName = $name ?? $namaInput ?? $attributes->get('nama') ?? $attributes->get('name') ?? 'gambar';
    $inputId = $id ?? $attributes->get('id') ?? ('dropzone_' . \Illuminate\Support\Str::slug($inputName, '_') . '_' . \Illuminate\Support\Str::random(6));
    $inputLabel = $label ?? $attributes->get('label') ?? null;
    $defaultPreview = $default ?? null;
    $acceptTypes = $accept ?? $formatMimes ?? $attributes->get('terima') ?? 'image/*';
    $isRequired = filter_var($required ?? $diperlukan ?? false, FILTER_VALIDATE_BOOLEAN);
    $acceptLower = strtolower($acceptTypes);
    $allowsImage = str_contains($acceptLower, 'image') || str_contains($acceptLower, '.jpg') || str_contains($acceptLower, '.jpeg') || str_contains($acceptLower, '.png') || str_contains($acceptLower, '.webp');
    $allowsDoc = str_contains($acceptLower, 'pdf') || str_contains($acceptLower, 'doc') || str_contains($acceptLower, 'word') || str_contains($acceptLower, 'xls') || str_contains($acceptLower, 'csv') || str_contains($acceptLower, 'json') || str_contains($acceptLower, 'ppt') || str_contains($acceptLower, 'epub') || str_contains($acceptLower, 'zip');
    $isImageOnly = $allowsImage && ! $allowsDoc && ! str_contains($acceptLower, '*/*');
    $defaultHint = $isImageOnly
        ? 'Format: JPG, PNG, WebP (Maks. 5MB)'
        : ($allowsImage ? 'Format: PDF, JPG, PNG, WebP (Maks. 5MB)' : 'Format: PDF, DOC, DOCX (Maks. 10MB)');
    $hintText = $hint ?? $labelFormat ?? $attributes->get('petunjuk') ?? $defaultHint;
    $heightClass = $height ?? 'h-36';
    $enableCrop = filter_var($crop ?? true, FILTER_VALIDATE_BOOLEAN) && $isImageOnly;
    $initialAspect = $aspectRatio ?? 'free';
    $enableAutoCompress = filter_var($compress ?? true, FILTER_VALIDATE_BOOLEAN) && $allowsImage;

    // Deteksi batas ukuran maksimal (MB) dari prop maxSize atau teks hint (misal "Maks. 2MB" / "Max 5MB")
    $resolvedMaxSizeMb = is_numeric($maxSize) ? (float) $maxSize : null;
    if ($resolvedMaxSizeMb === null && is_string($hintText) && preg_match('/(?:maks\.?|max\.?)\s*(\d+(?:\.\d+)?)\s*mb/i', $hintText, $matches)) {
        $resolvedMaxSizeMb = (float) $matches[1];
    }
    if ($resolvedMaxSizeMb === null && is_string($inputLabel) && preg_match('/(?:maks\.?|max\.?)\s*(\d+(?:\.\d+)?)\s*mb/i', $inputLabel, $matches)) {
        $resolvedMaxSizeMb = (float) $matches[1];
    }
    $resolvedMaxSizeMb = $resolvedMaxSizeMb ?? 5.0;
@endphp

<div x-data="{
        isHovering: false,
        previewUrl: @js($defaultPreview ?? ''),
        fileName: '',
        fileSize: '',
        fileType: 'image/jpeg',
        isDocFile: false,
        errorMsg: '',
        acceptRule: @js($acceptTypes),
        maxSizeMb: {{ $resolvedMaxSizeMb }},
        dynamicHint: @js($hintText),
        dynamicRequired: {{ $isRequired ? 'true' : 'false' }},
        inputId: @js($inputId),
        inputName: @js($inputName),
        showCropModal: false,
        cropper: null,
        cropImageSrc: '',
        zoomLevel: 1,
        activeAspect: @js($initialAspect),
        scaleX: 1,
        scaleY: 1,

        bukaDialogFile(e) {
            if (e && e.target && e.target.closest('button')) {
                return;
            }
            if (this.$refs.fileInput) {
                this.$refs.fileInput.click();
            }
        },

        ensureCropperLoaded(callback) {
            if (window.Cropper) {
                callback();
                return;
            }
            if (!document.getElementById('cropperjs-css')) {
                const css = document.createElement('link');
                css.id = 'cropperjs-css';
                css.rel = 'stylesheet';
                css.href = 'https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css';
                document.head.appendChild(css);
            }
            if (!document.getElementById('cropperjs-js')) {
                const js = document.createElement('script');
                js.id = 'cropperjs-js';
                js.src = 'https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js';
                js.onload = () => callback();
                document.body.appendChild(js);
            } else {
                const checkInterval = setInterval(() => {
                    if (window.Cropper) {
                        clearInterval(checkInterval);
                        callback();
                    }
                }, 50);
            }
        },

        formatBytes(bytes, decimals = 1) {
            if (!+bytes) return '0 B';
            const k = 1024;
            const dm = decimals < 0 ? 0 : decimals;
            const sizes = ['B', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return `${parseFloat((bytes / Math.pow(k, i)).toFixed(dm))} ${sizes[i]}`;
        },

        validasiBerkas(file) {
            this.errorMsg = '';
            if (!file) return false;

            // 1. Validasi format sesuai atribut accept
            const rule = (this.acceptRule || '').trim();
            if (rule && rule !== '*' && rule !== '*/*') {
                const tokens = rule.split(',').map(t => t.trim().toLowerCase()).filter(Boolean);
                const mime = (file.type || '').toLowerCase();
                const ext = file.name.includes('.') ? ('.' + file.name.split('.').pop().toLowerCase()) : '';

                const cocok = tokens.some((token) => {
                    if (token === '*/*') return true;
                    if (token.startsWith('.')) return ext === token;
                    if (token.endsWith('/*')) {
                        const prefix = token.slice(0, -1);
                        return mime.startsWith(prefix);
                    }
                    if (token === 'image/jpg' && mime === 'image/jpeg') return true;
                    if (token === 'image/jpeg' && (mime === 'image/jpeg' || ext === '.jpg' || ext === '.jpeg')) return true;
                    return mime === token;
                });

                if (!cocok) {
                    const extLabel = ext ? ext.toUpperCase() : (mime || 'tidak dikenal');
                    this.errorMsg = `Format berkas (${extLabel}) tidak didukung. Mohon unggah berkas sesuai format yang diizinkan.`;
                    return false;
                }
            }

            // 2. Validasi ukuran maksimal (MB)
            const maxBytes = this.maxSizeMb * 1024 * 1024;
            if (this.maxSizeMb > 0 && file.size > maxBytes) {
                this.errorMsg = `Ukuran berkas (${this.formatBytes(file.size)}) melebihi batas maksimal ${this.maxSizeMb} MB.`;
                return false;
            }

            return true;
        },

        sinkronkanFileKeInput(activeFile) {
            if (!this.$refs.fileInput) return;
            try {
                const container = new DataTransfer();
                if (activeFile) {
                    container.items.add(activeFile);
                }
                this.$refs.fileInput.files = container.files;
            } catch (err) {
                // Fallback browser lama yang tidak mendukung DataTransfer
            }
            this.$dispatch('dropzone-change', {
                file: activeFile || null,
                name: this.inputName
            });
        },

        compressImage(file, callback) {
            if (!file || !file.type.startsWith('image/') || file.type === 'image/svg+xml' || file.type === 'image/gif') {
                callback(file, false);
                return;
            }

            const maxDim = {{ (int) ($maxDimension ?? 1920) }};
            const quality = {{ (float) ($compressionQuality ?? 0.82) }};

            const reader = new FileReader();
            reader.onload = (readerEvent) => {
                const image = new Image();
                image.onload = () => {
                    let width = image.width;
                    let height = image.height;

                    const needResize = width > maxDim || height > maxDim;
                    const needCompress = file.size > 800 * 1024 || needResize;

                    if (!needCompress) {
                        callback(file, false);
                        return;
                    }

                    if (needResize) {
                        if (width > height) {
                            height = Math.round((height * maxDim) / width);
                            width = maxDim;
                        } else {
                            width = Math.round((width * maxDim) / height);
                            height = maxDim;
                        }
                    }

                    const canvas = document.createElement('canvas');
                    canvas.width = width;
                    canvas.height = height;
                    const ctx = canvas.getContext('2d');
                    ctx.imageSmoothingEnabled = true;
                    ctx.imageSmoothingQuality = 'high';
                    ctx.drawImage(image, 0, 0, width, height);

                    const isTransparentType = file.type === 'image/png' || file.type === 'image/webp';
                    const mime = isTransparentType ? 'image/webp' : (file.type || 'image/jpeg');
                    const outExt = mime === 'image/webp' ? '.webp' : (mime === 'image/jpeg' ? '.jpg' : (file.name.substring(file.name.lastIndexOf('.')) || '.jpg'));
                    let outName = file.name;
                    if (!outName.toLowerCase().endsWith(outExt.toLowerCase())) {
                        outName = outName.replace(/\.[^/.]+$/, '') + outExt;
                    }

                    canvas.toBlob((blob) => {
                        if (blob && blob.size < file.size) {
                            const finalMime = blob.type || mime;
                            const finalExt = finalMime === 'image/webp' ? '.webp' : (finalMime === 'image/png' ? '.png' : '.jpg');
                            const finalName = outName.replace(/\.[^/.]+$/, '') + finalExt;
                            const compressedFile = new File([blob], finalName, {
                                type: finalMime,
                                lastModified: Date.now()
                            });
                            callback(compressedFile, true);
                        } else {
                            callback(file, false);
                        }
                    }, mime, quality);
                };
                image.onerror = () => callback(file, false);
                image.src = readerEvent.target.result;
            };
            reader.onerror = () => callback(file, false);
            reader.readAsDataURL(file);
        },

        handleDrop(e) {
            this.isHovering = false;
            if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                this.processFile(e.dataTransfer.files[0]);
            }
        },

        handleFileSelect(e) {
            if (e.target && e.target.files && e.target.files.length > 0) {
                this.processFile(e.target.files[0]);
            }
        },

        processFile(file) {
            if (!this.validasiBerkas(file)) {
                if (this.$refs.fileInput) {
                    this.$refs.fileInput.value = '';
                }
                this.$dispatch('dropzone-change', { file: null, name: this.inputName });
                return;
            }

            this.fileName = file.name;
            this.fileSize = this.formatBytes(file.size);
            this.fileType = file.type || '';

            if (file.type && file.type.startsWith('image/')) {
                this.isDocFile = false;
                const autoCompress = {{ $enableAutoCompress ? 'true' : 'false' }};

                const proceed = (activeFile, wasCompressed = false) => {
                    this.fileName = activeFile.name;
                    this.fileSize = this.formatBytes(activeFile.size) + (wasCompressed ? ' (Dikompresi)' : '');
                    this.fileType = activeFile.type || '';

                    const reader = new FileReader();
                    reader.onload = (ev) => {
                        this.cropImageSrc = ev.target.result;
                        @if($enableCrop)
                            this.previewUrl = ev.target.result;
                            this.sinkronkanFileKeInput(activeFile);
                            this.openCropper();
                        @else
                            this.previewUrl = ev.target.result;
                            this.sinkronkanFileKeInput(activeFile);
                        @endif
                    };
                    reader.readAsDataURL(activeFile);
                };

                if (autoCompress) {
                    this.compressImage(file, (processedFile, wasCompressed) => {
                        proceed(processedFile, wasCompressed);
                    });
                } else {
                    proceed(file, false);
                }
            } else {
                this.isDocFile = true;
                this.previewUrl = '';
                this.sinkronkanFileKeInput(file);
            }
        },

        openCropper() {
            this.showCropModal = true;
            this.ensureCropperLoaded(() => {
                this.$nextTick(() => {
                    const img = this.$refs.cropperImg;
                    if (!img) return;
                    img.src = this.cropImageSrc;
                    if (this.cropper) {
                        this.cropper.destroy();
                    }
                    let aspectVal = NaN;
                    if (this.activeAspect === '1:1' || this.activeAspect === '1') aspectVal = 1;
                    else if (this.activeAspect === '4:3') aspectVal = 4 / 3;
                    else if (this.activeAspect === '16:9') aspectVal = 16 / 9;
                    else if (this.activeAspect === '3:4') aspectVal = 3 / 4;

                    this.cropper = new Cropper(img, {
                        aspectRatio: aspectVal,
                        viewMode: 1,
                        dragMode: 'move',
                        autoCropArea: 0.9,
                        responsive: true,
                        restore: false,
                        zoomOnWheel: true,
                        crop: () => {
                            const data = this.cropper.getImageData();
                            if (data && data.naturalWidth) {
                                this.zoomLevel = Number((data.width / data.naturalWidth).toFixed(2));
                            }
                        }
                    });
                });
            });
        },

        setAspectRatio(ratioStr, ratioVal) {
            this.activeAspect = ratioStr;
            if (this.cropper) {
                this.cropper.setAspectRatio(ratioVal);
            }
        },

        zoomIn() {
            if (this.cropper) {
                this.cropper.zoom(0.1);
            }
        },

        zoomOut() {
            if (this.cropper) {
                this.cropper.zoom(-0.1);
            }
        },

        handleZoomSlider(e) {
            if (!this.cropper) return;
            const targetZoom = parseFloat(e.target.value);
            const imageData = this.cropper.getImageData();
            if (imageData && imageData.naturalWidth) {
                const currentRatio = imageData.width / imageData.naturalWidth;
                const diff = targetZoom - currentRatio;
                this.cropper.zoom(diff);
            }
        },

        rotate(deg) {
            if (this.cropper) {
                this.cropper.rotate(deg);
            }
        },

        flipX() {
            if (this.cropper) {
                this.scaleX = -this.scaleX;
                this.cropper.scaleX(this.scaleX);
            }
        },

        flipY() {
            if (this.cropper) {
                this.scaleY = -this.scaleY;
                this.cropper.scaleY(this.scaleY);
            }
        },

        resetCrop() {
            if (this.cropper) {
                this.cropper.reset();
                this.scaleX = 1;
                this.scaleY = 1;
                this.zoomLevel = 1;
            }
        },

        applyCrop() {
            if (!this.cropper) return;
            const canvas = this.cropper.getCroppedCanvas({
                maxWidth: 1920,
                maxHeight: 1920,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high'
            });

            if (!canvas) return;

            const isTransparentType = this.fileType === 'image/png' || this.fileType === 'image/webp';
            const targetMime = isTransparentType ? 'image/webp' : (this.fileType || 'image/jpeg');
            const dataUrl = canvas.toDataURL(targetMime, 0.88);
            this.previewUrl = dataUrl;

            canvas.toBlob((blob) => {
                if (blob) {
                    const finalMime = blob.type || targetMime;
                    const finalExt = finalMime === 'image/webp' ? '.webp' : (finalMime === 'image/png' ? '.png' : '.jpg');
                    const cleanName = (this.fileName || ('gambar' + finalExt)).replace(/\.[^/.]+$/, '') + finalExt;
                    const croppedFile = new File([blob], cleanName, { type: finalMime });
                    this.fileName = cleanName;
                    this.fileSize = this.formatBytes(blob.size) + ' (Disesuaikan)';
                    this.sinkronkanFileKeInput(croppedFile);
                }
            }, targetMime, 0.88);

            this.closeCropModal();
        },

        closeCropModal() {
            if (this.cropper) {
                this.cropper.destroy();
                this.cropper = null;
            }
            this.showCropModal = false;
        },

        removeFile(e) {
            if (e) e.stopPropagation();
            this.previewUrl = '';
            this.fileName = '';
            this.fileSize = '';
            this.errorMsg = '';
            this.isDocFile = false;
            if (this.$refs.fileInput) {
                this.$refs.fileInput.value = '';
            }
            this.$dispatch('dropzone-change', { file: null, name: this.inputName });
        }
    }"
    @reset-dropzone.window="if (!$event.detail?.id || $event.detail.id === inputId) { removeFile(); }"
    @update-dropzone-config.window="if ($event.detail?.id === inputId) {
        if ($event.detail.reset) { removeFile(); }
        if ($event.detail.accept) { acceptRule = $event.detail.accept; }
        if ($event.detail.maxSize) { maxSizeMb = Number($event.detail.maxSize); }
        if ($event.detail.hint) { dynamicHint = $event.detail.hint; }
        if (typeof $event.detail.required === 'boolean') { dynamicRequired = $event.detail.required; }
    }"
    class="w-full"
    data-dropzone-wrapper>

    @if($inputLabel)
        <label for="{{ $inputId }}" class="block text-[11px] font-bold text-muted-600 uppercase tracking-wider mb-1.5 cursor-pointer">
            {{ $inputLabel }}
            <span x-show="dynamicRequired" {{ $isRequired ? '' : 'x-cloak' }} class="text-rose-500">*</span>
        </label>
    @endif

    {{-- Input file asli disembunyikan 100% lintas browser (sr-only + inline style pengaman) agar tombol native tidak pernah muncul --}}
    <input type="file"
           id="{{ $inputId }}"
           x-ref="fileInput"
           name="{{ $inputName }}"
           accept="{{ $acceptTypes }}"
           :accept="acceptRule"
           :required="dynamicRequired"
           @change="handleFileSelect($event)"
           class="sr-only"
           style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;opacity:0;pointer-events:none;"
           {{ $isRequired ? 'required' : '' }}>

    {{-- Area Dropzone Interaktif --}}
    <div @click="bukaDialogFile($event)"
         @dragover.prevent="isHovering = true"
         @dragleave.prevent="isHovering = false"
         @drop.prevent="handleDrop($event)"
         role="button"
         tabindex="0"
         @keydown.enter.prevent="bukaDialogFile($event)"
         @keydown.space.prevent="bukaDialogFile($event)"
         class="relative border-2 border-dashed rounded-2xl p-3.5 text-center transition-all cursor-pointer overflow-hidden group min-h-[112px] flex flex-col items-center justify-center"
         :class="errorMsg
            ? 'border-rose-400 bg-rose-50/60'
            : (isHovering
                ? 'border-navy-900 bg-navy-50/80 ring-4 ring-navy-900/10 scale-[1.01]'
                : 'border-surface-border bg-slate-50/70 hover:border-navy-800 hover:bg-slate-100/80')">

        {{-- Preview Gambar Terpilih / Bawaan --}}
        <template x-if="previewUrl && !isDocFile">
            <div class="w-full space-y-2.5">
                <div class="relative w-full {{ $heightClass }} rounded-xl overflow-hidden border border-surface-border bg-slate-900 shadow-xs">
                    <img :src="previewUrl" alt="Pratinjau berkas" class="w-full h-full object-cover">
                </div>

                {{-- Bar Info Berkas & Tombol Aksi (Selalu terlihat di Desktop & Mobile) --}}
                <div class="w-full px-3 py-2 bg-white border border-surface-border rounded-xl flex flex-wrap items-center justify-between gap-2 text-left">
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold text-ink-900 truncate" x-text="fileName || 'Gambar Terpasang'"></p>
                        <p class="text-[10px] text-muted-500 font-mono" x-text="fileSize || 'Klik area atau tombol Ganti untuk memperbarui'"></p>
                    </div>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <button type="button"
                                @click.stop="$refs.fileInput.click()"
                                class="min-h-[34px] px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-ink-900 border border-surface-border rounded-lg text-[11px] font-bold transition-colors cursor-pointer">
                            Ganti
                        </button>
                        @if($enableCrop)
                            <button type="button"
                                    @click.stop="cropImageSrc = previewUrl; openCropper()"
                                    class="min-h-[34px] px-2.5 py-1 bg-navy-800 hover:bg-navy-700 text-white rounded-lg text-[11px] font-bold inline-flex items-center gap-1 transition-colors cursor-pointer">
                                <x-komponen.ikon nama="photo" kelas="w-3.5 h-3.5" />
                                <span>Potong</span>
                            </button>
                        @endif
                        <button type="button"
                                @click.stop="removeFile($event)"
                                class="min-h-[34px] px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-lg text-[11px] font-bold inline-flex items-center gap-1 transition-colors cursor-pointer"
                                title="Hapus Berkas">
                            <x-komponen.ikon nama="trash" kelas="w-3.5 h-3.5" />
                            <span>Hapus</span>
                        </button>
                    </div>
                </div>
            </div>
        </template>

        {{-- Preview Dokumen (PDF / Word / Excel / Lainnya) Terpilih --}}
        <template x-if="fileName && isDocFile">
            <div class="w-full py-2.5 px-3.5 bg-white border border-emerald-200 rounded-xl flex items-center justify-between gap-3 shadow-2xs">
                <div class="flex items-center gap-3 min-w-0 text-left">
                    <div class="w-10 h-10 rounded-xl border flex flex-col items-center justify-center flex-shrink-0"
                         :class="fileName.toLowerCase().endsWith('.pdf')
                            ? 'bg-rose-50 text-rose-700 border-rose-200'
                            : ((fileName.toLowerCase().endsWith('.doc') || fileName.toLowerCase().endsWith('.docx'))
                                ? 'bg-blue-50 text-blue-700 border-blue-200'
                                : 'bg-emerald-50 text-emerald-700 border-emerald-200')">
                        <x-komponen.ikon nama="document" kelas="w-4 h-4" />
                        <span class="text-[8px] font-black uppercase leading-none mt-0.5"
                              x-text="fileName.includes('.') ? fileName.split('.').pop().slice(0, 4).toUpperCase() : 'DOC'"></span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold text-ink-900 truncate" x-text="fileName"></p>
                        <p class="text-[10px] text-muted-500 font-mono" x-text="fileSize ? fileSize : 'Dokumen Terlampir'"></p>
                    </div>
                </div>
                <div class="flex items-center gap-1.5 shrink-0">
                    <button type="button"
                            @click.stop="$refs.fileInput.click()"
                            class="min-h-[34px] px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-ink-900 border border-surface-border rounded-lg text-[11px] font-bold transition-colors cursor-pointer">
                        Ganti
                    </button>
                    <button type="button"
                            @click.stop="removeFile($event)"
                            class="min-h-[34px] p-1.5 text-rose-600 hover:bg-rose-50 border border-rose-200 rounded-lg transition-colors flex-shrink-0 cursor-pointer"
                            title="Hapus Dokumen">
                        <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                    </button>
                </div>
            </div>
        </template>

        {{-- Tampilan Standar Belum Ada File --}}
        <template x-if="!previewUrl && !fileName">
            <div class="flex flex-col items-center justify-center space-y-2 pointer-events-none py-1">
                <div class="w-10 h-10 rounded-full bg-white border border-surface-border flex items-center justify-center text-navy-900 group-hover:scale-110 transition-transform shadow-2xs">
                    <x-komponen.ikon nama="upload" kelas="w-5 h-5 text-navy-900" />
                </div>
                <p class="text-xs font-semibold text-ink-900 leading-tight" x-show="!isHovering">
                    <span class="text-navy-900 font-bold">Tarik &amp; Lepas Berkas</span> atau <span class="text-gold-600 underline">Pilih File</span>
                </p>
                <p class="text-xs font-bold text-navy-900 leading-tight" x-show="isHovering" x-cloak>
                    Lepaskan berkas di sini...
                </p>
                <p class="text-[10px] text-muted-500 max-w-full px-2 leading-snug" x-text="dynamicHint">{{ $hintText }}</p>
            </div>
        </template>
    </div>

    {{-- Pesan Error Validasi Client-Side --}}
    <p x-show="errorMsg" x-cloak x-text="errorMsg" class="text-[11px] font-semibold text-rose-600 mt-1.5"></p>

    {{-- CROPPER MODAL (BEBAS DARI BACKDROP BLUR) --}}
    @if($enableCrop)
        <div x-show="showCropModal"
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[999] overflow-y-auto bg-slate-950/80 flex items-center justify-center p-4">

            <div @click.outside="closeCropModal()"
                 class="bg-white rounded-2xl shadow-2xl border border-surface-border w-full max-w-3xl overflow-hidden flex flex-col max-h-[90vh]">

                {{-- Header --}}
                <div class="px-5 py-3.5 border-b border-surface-border flex items-center justify-between bg-slate-50">
                    <div class="flex items-center gap-2">
                        <span class="p-1.5 bg-navy-100 text-navy-800 rounded-lg">
                            <x-komponen.ikon nama="photo" kelas="w-4 h-4" />
                        </span>
                        <div>
                            <h3 class="text-sm font-bold text-ink-900">Potong &amp; Atur Gambar</h3>
                            <p class="text-[10px] text-muted-500">Sesuaikan area potong, tingkat zoom, dan rotasi foto</p>
                        </div>
                    </div>
                    <button type="button" @click="closeCropModal()" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-200 transition-colors">
                        <x-komponen.ikon nama="x" kelas="w-5 h-5" />
                    </button>
                </div>

                {{-- Canvas Area --}}
                <div class="p-4 bg-slate-950 flex-1 flex items-center justify-center min-h-[280px] max-h-[50vh] overflow-hidden relative">
                    <img x-ref="cropperImg" class="max-w-full max-h-[48vh] block object-contain">
                </div>

                {{-- Toolbar Controls --}}
                <div class="p-4 bg-slate-50 border-t border-surface-border space-y-3">

                    {{-- Row 1: Zoom Slider & Aspect Ratio --}}
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-2 flex-1 min-w-[240px]">
                            <span class="text-[10px] font-bold text-muted-600 uppercase tracking-wider min-w-[42px]">Zoom</span>
                            <button type="button" @click="zoomOut()" class="p-1.5 bg-white border border-surface-border hover:bg-slate-100 rounded-lg text-slate-700 shadow-2xs">
                                <x-komponen.ikon nama="x" kelas="w-3.5 h-3.5" />
                            </button>
                            <input type="range"
                                   min="0.1"
                                   max="3"
                                   step="0.01"
                                   :value="zoomLevel"
                                   @input="handleZoomSlider($event)"
                                   class="w-full accent-navy-800 cursor-pointer h-1.5 bg-slate-200 rounded-lg appearance-none">
                            <button type="button" @click="zoomIn()" class="p-1.5 bg-white border border-surface-border hover:bg-slate-100 rounded-lg text-slate-700 shadow-2xs">
                                <x-komponen.ikon nama="plus" kelas="w-3.5 h-3.5" />
                            </button>
                            <span class="text-xs font-mono font-bold text-navy-900 w-10 text-right" x-text="Math.round(zoomLevel * 100) + '%'"></span>
                        </div>

                        <div class="flex items-center gap-1 bg-white border border-surface-border p-1 rounded-xl shadow-2xs">
                            <span class="text-[9px] font-bold text-muted-500 uppercase px-2">Rasio:</span>
                            <button type="button" @click="setAspectRatio('free', NaN)"
                                    :class="activeAspect === 'free' ? 'bg-navy-800 text-white font-bold' : 'text-slate-600 hover:bg-slate-100'"
                                    class="px-2.5 py-1 rounded-lg text-xs transition-colors">Bebas</button>
                            <button type="button" @click="setAspectRatio('1:1', 1)"
                                    :class="activeAspect === '1:1' || activeAspect === '1' ? 'bg-navy-800 text-white font-bold' : 'text-slate-600 hover:bg-slate-100'"
                                    class="px-2.5 py-1 rounded-lg text-xs transition-colors">1:1</button>
                            <button type="button" @click="setAspectRatio('3:4', 3/4)"
                                    :class="activeAspect === '3:4' ? 'bg-navy-800 text-white font-bold' : 'text-slate-600 hover:bg-slate-100'"
                                    class="px-2.5 py-1 rounded-lg text-xs transition-colors">3:4</button>
                            <button type="button" @click="setAspectRatio('4:3', 4/3)"
                                    :class="activeAspect === '4:3' ? 'bg-navy-800 text-white font-bold' : 'text-slate-600 hover:bg-slate-100'"
                                    class="px-2.5 py-1 rounded-lg text-xs transition-colors">4:3</button>
                            <button type="button" @click="setAspectRatio('16:9', 16/9)"
                                    :class="activeAspect === '16:9' ? 'bg-navy-800 text-white font-bold' : 'text-slate-600 hover:bg-slate-100'"
                                    class="px-2.5 py-1 rounded-lg text-xs transition-colors">16:9</button>
                        </div>
                    </div>

                    {{-- Row 2: Rotate & Flip Tools --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-200">
                        <div class="flex items-center gap-1.5">
                            <button type="button" @click="rotate(-90)" title="Putar Kiri 90°"
                                    class="px-2.5 py-1.5 bg-white border border-surface-border hover:bg-slate-100 rounded-lg text-xs font-medium text-slate-700 flex items-center gap-1 shadow-2xs">
                                <x-komponen.ikon nama="arrow-left" kelas="w-3.5 h-3.5" />
                                <span>-90°</span>
                            </button>
                            <button type="button" @click="rotate(90)" title="Putar Kanan 90°"
                                    class="px-2.5 py-1.5 bg-white border border-surface-border hover:bg-slate-100 rounded-lg text-xs font-medium text-slate-700 flex items-center gap-1 shadow-2xs">
                                <x-komponen.ikon nama="arrow-right" kelas="w-3.5 h-3.5" />
                                <span>+90°</span>
                            </button>
                            <button type="button" @click="flipX()" title="Cermin Horisontal"
                                    class="px-2.5 py-1.5 bg-white border border-surface-border hover:bg-slate-100 rounded-lg text-xs font-medium text-slate-700 flex items-center gap-1 shadow-2xs">
                                ↔ Cermin X
                            </button>
                            <button type="button" @click="flipY()" title="Cermin Vertikal"
                                    class="px-2.5 py-1.5 bg-white border border-surface-border hover:bg-slate-100 rounded-lg text-xs font-medium text-slate-700 flex items-center gap-1 shadow-2xs">
                                ↕ Cermin Y
                            </button>
                            <button type="button" @click="resetCrop()" title="Reset Posisi"
                                    class="px-2.5 py-1.5 bg-amber-50 border border-amber-200 hover:bg-amber-100 rounded-lg text-xs font-semibold text-amber-800 flex items-center gap-1 shadow-2xs">
                                ↺ Reset
                            </button>
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="button" @click="closeCropModal()"
                                    class="min-h-[44px] px-4 py-2 border border-surface-border hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition-colors">
                                Batal
                            </button>
                            <button type="button" @click="applyCrop()"
                                    class="min-h-[44px] px-5 py-2 bg-navy-800 hover:bg-navy-700 text-white rounded-xl text-xs font-bold shadow-md transition-transform active:scale-95 flex items-center gap-1.5">
                                <x-komponen.ikon nama="check" kelas="w-4 h-4" />
                                <span>Terapkan Potongan</span>
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    @endif
</div>
