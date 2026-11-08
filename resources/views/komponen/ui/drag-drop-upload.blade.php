@props([
    'name' => 'gambar',
    'label' => null,
    'default' => null,
    'accept' => 'image/*',
    'required' => false,
    'hint' => null,
    'height' => 'h-36',
    'crop' => true,
    'aspectRatio' => null,
    'compress' => true,
    'maxDimension' => 1920,
    'compressionQuality' => 0.82,
])

@php
    $inputName = ($name !== 'gambar') ? $name : ($attributes->get('nama') ?? $attributes->get('name') ?? 'gambar');
    $inputLabel = $label ?? $attributes->get('label') ?? null;
    $defaultPreview = $default ?? null;
    $acceptTypes = $accept ?? 'image/*';
    $isRequired = isset($required) && $required;
    $isImageOnly = str_contains($acceptTypes, 'image') && !str_contains($acceptTypes, 'pdf') && !str_contains($acceptTypes, 'doc') && !str_contains($acceptTypes, '*/*');
    $hintText = $hint ?? $attributes->get('petunjuk') ?? ($isImageOnly ? 'Format: JPG, PNG, WebP (Maks. 5MB)' : 'Format: PDF, JPG, PNG (Maks. 5MB)');
    $heightClass = $height ?? 'h-36';
    $enableCrop = filter_var($crop ?? true, FILTER_VALIDATE_BOOLEAN) && $isImageOnly;
    $initialAspect = $aspectRatio ?? 'free';
    $enableAutoCompress = filter_var($compress ?? true, FILTER_VALIDATE_BOOLEAN);
@endphp

<div x-data="{
        isHovering: false,
        previewUrl: '{{ $defaultPreview }}',
        fileName: '',
        fileSize: '',
        fileType: 'image/jpeg',
        isDocFile: false,
        showCropModal: false,
        cropper: null,
        cropImageSrc: '',
        zoomLevel: 1,
        activeAspect: '{{ $initialAspect }}',
        scaleX: 1,
        scaleY: 1,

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

                    const mime = file.type === 'image/png' ? 'image/jpeg' : file.type;
                    const outExt = mime === 'image/jpeg' ? '.jpg' : (file.name.substring(file.name.lastIndexOf('.')) || '.jpg');
                    let outName = file.name;
                    if (!outName.toLowerCase().endsWith(outExt.toLowerCase())) {
                        outName = outName.replace(/\.[^/.]+$/, '') + outExt;
                    }

                    canvas.toBlob((blob) => {
                        if (blob && blob.size < file.size) {
                            const compressedFile = new File([blob], outName, {
                                type: mime,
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
            if (e.dataTransfer.files.length > 0) {
                const file = e.dataTransfer.files[0];
                this.processFile(file);
            }
        },

        handleFileSelect(e) {
            if (e.target.files.length > 0) {
                this.processFile(e.target.files[0]);
            }
        },

        processFile(file) {
            this.fileName = file.name;
            this.fileSize = this.formatBytes(file.size);
            this.fileType = file.type || '';

            if (file.type.startsWith('image/')) {
                this.isDocFile = false;
                const autoCompress = {{ $enableAutoCompress ? 'true' : 'false' }};

                const proceed = (activeFile, wasCompressed = false) => {
                    this.fileName = activeFile.name;
                    this.fileSize = this.formatBytes(activeFile.size) + (wasCompressed ? ' (Dikompresi)' : '');
                    this.fileType = activeFile.type || '';

                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.cropImageSrc = e.target.result;
                        @if($enableCrop)
                            this.openCropper();
                        @else
                            this.previewUrl = e.target.result;
                            const container = new DataTransfer();
                            container.items.add(activeFile);
                            this.$refs.fileInput.files = container.files;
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
                const container = new DataTransfer();
                container.items.add(file);
                this.$refs.fileInput.files = container.files;
            }
        },

        openCropper() {
            this.showCropModal = true;
            this.ensureCropperLoaded(() => {
                this.$nextTick(() => {
                    const img = this.$refs.cropperImg;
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
                        crop: (event) => {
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

            const mime = (this.fileType === 'image/png') ? 'image/jpeg' : (this.fileType || 'image/jpeg');
            const dataUrl = canvas.toDataURL(mime, 0.85);
            this.previewUrl = dataUrl;

            canvas.toBlob((blob) => {
                if (blob) {
                    const cleanName = (this.fileName || 'gambar.jpg').replace(/\.[^/.]+$/, '') + '.jpg';
                    const croppedFile = new File([blob], cleanName, { type: mime });
                    this.fileName = cleanName;
                    this.fileSize = this.formatBytes(blob.size) + ' (Disesuaikan)';
                    const container = new DataTransfer();
                    container.items.add(croppedFile);
                    this.$refs.fileInput.files = container.files;
                }
            }, mime, 0.85);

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
            e.stopPropagation();
            this.previewUrl = '';
            this.fileName = '';
            this.fileSize = '';
            this.isDocFile = false;
            this.$refs.fileInput.value = '';
        }
    }"
    class="w-full">

    @if($inputLabel)
        <label class="block text-[11px] font-bold text-muted-600 uppercase tracking-wider mb-1.5">
            {{ $inputLabel }}
            @if($isRequired)
                <span class="text-rose-500">*</span>
            @endif
        </label>
    @endif

    <div @dragover.prevent="isHovering = true"
         @dragleave.prevent="isHovering = false"
         @drop.prevent="handleDrop($event)"
         class="relative border-2 border-dashed rounded-2xl p-4 text-center transition-all cursor-pointer overflow-hidden group min-h-[110px] flex flex-col items-center justify-center"
         :class="isHovering ? 'border-navy-900 bg-navy-50/80 ring-4 ring-navy-900/10 scale-[1.01]' : 'border-surface-border bg-slate-50/70 hover:border-navy-800 hover:bg-slate-100/80'">

        <input type="file"
               x-ref="fileInput"
               name="{{ $inputName }}"
               accept="{{ $acceptTypes }}"
               @change="handleFileSelect($event)"
               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
               {{ $isRequired ? 'required' : '' }}>

        {{-- Preview Gambar --}}
        <template x-if="previewUrl && !isDocFile">
            <div class="relative w-full {{ $heightClass }} rounded-xl overflow-hidden border border-surface-border bg-slate-900 shadow-sm group/preview">
                <img :src="previewUrl" class="w-full h-full object-cover">
                
                {{-- Overlay Opsi Foto --}}
                <div class="absolute inset-0 bg-black/60 flex flex-wrap items-center justify-center gap-2 opacity-0 group-hover/preview:opacity-100 transition-opacity p-2 z-20">
                    @if($enableCrop)
                        <button type="button" 
                                @click.stop="cropImageSrc = previewUrl; openCropper()"
                                class="min-h-[36px] px-3 py-1.5 bg-navy-800 hover:bg-navy-700 text-white rounded-lg text-xs font-bold shadow-md flex items-center gap-1.5 transition-transform active:scale-95">
                            <x-komponen.ikon nama="photo" kelas="w-3.5 h-3.5" />
                            <span>Potong / Edit</span>
                        </button>
                    @endif
                    <button type="button" 
                            @click.stop="removeFile($event)"
                            class="min-h-[36px] px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-xs font-bold shadow-md flex items-center gap-1.5 transition-transform active:scale-95">
                        <x-komponen.ikon nama="trash" kelas="w-3.5 h-3.5" />
                        <span>Hapus</span>
                    </button>
                </div>
            </div>
        </template>

        {{-- Preview Dokumen / PDF Terpilih --}}
        <template x-if="fileName && isDocFile">
            <div class="w-full py-3 px-4 bg-white border border-emerald-200 rounded-xl flex items-center justify-between gap-3 shadow-2xs z-20">
                <div class="flex items-center gap-3 min-w-0 text-left">
                    <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center justify-center flex-shrink-0">
                        <x-komponen.ikon nama="check" kelas="w-5 h-5" />
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold text-ink-900 truncate" x-text="fileName"></p>
                        <p class="text-[10px] text-muted-500 font-mono" x-text="fileSize ? fileSize : 'Dokumen Terlampir'"></p>
                    </div>
                </div>
                <button type="button" 
                        @click.stop="removeFile($event)"
                        class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors flex-shrink-0"
                        title="Hapus Dokumen">
                    <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                </button>
            </div>
        </template>

        {{-- Tampilan Standar Belum Ada File --}}
        <template x-if="!previewUrl && !fileName">
            <div class="flex flex-col items-center justify-center space-y-2 pointer-events-none">
                <div class="w-10 h-10 rounded-full bg-white border border-surface-border flex items-center justify-center text-navy-900 group-hover:scale-110 transition-transform shadow-2xs">
                    <x-komponen.ikon nama="upload" kelas="w-5 h-5 text-navy-900" />
                </div>
                <p class="text-xs font-semibold text-ink-900 leading-tight">
                    <span class="text-navy-900 font-bold">Tarik & Lepas Berkas</span> atau <span class="text-gold-600 underline">Pilih File</span>
                </p>
                <p class="text-[10px] text-muted-500 truncate max-w-full px-2" x-text="'{{ $hintText }}'"></p>
            </div>
        </template>
    </div>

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
                            <h3 class="text-sm font-bold text-ink-900">Potong & Atur Gambar</h3>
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
                        {{-- Zoom Slider --}}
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

                        {{-- Aspect Ratio Selectors --}}
                        <div class="flex items-center gap-1 bg-white border border-surface-border p-1 rounded-xl shadow-2xs">
                            <span class="text-[9px] font-bold text-muted-500 uppercase px-2">Rasio:</span>
                            <button type="button" @click="setAspectRatio('free', NaN)" 
                                    :class="activeAspect === 'free' ? 'bg-navy-800 text-white font-bold' : 'text-slate-600 hover:bg-slate-100'"
                                    class="px-2.5 py-1 rounded-lg text-xs transition-colors">Bebas</button>
                            <button type="button" @click="setAspectRatio('1:1', 1)" 
                                    :class="activeAspect === '1:1' || activeAspect === '1' ? 'bg-navy-800 text-white font-bold' : 'text-slate-600 hover:bg-slate-100'"
                                    class="px-2.5 py-1 rounded-lg text-xs transition-colors">1:1</button>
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
                            {{-- Rotate Left --}}
                            <button type="button" @click="rotate(-90)" title="Putar Kiri 90°"
                                    class="px-2.5 py-1.5 bg-white border border-surface-border hover:bg-slate-100 rounded-lg text-xs font-medium text-slate-700 flex items-center gap-1 shadow-2xs">
                                <x-komponen.ikon nama="arrow-left" kelas="w-3.5 h-3.5" />
                                <span>-90°</span>
                            </button>
                            {{-- Rotate Right --}}
                            <button type="button" @click="rotate(90)" title="Putar Kanan 90°"
                                    class="px-2.5 py-1.5 bg-white border border-surface-border hover:bg-slate-100 rounded-lg text-xs font-medium text-slate-700 flex items-center gap-1 shadow-2xs">
                                <x-komponen.ikon nama="arrow-right" kelas="w-3.5 h-3.5" />
                                <span>+90°</span>
                            </button>
                            {{-- Flip X --}}
                            <button type="button" @click="flipX()" title="Cermin Horisontal"
                                    class="px-2.5 py-1.5 bg-white border border-surface-border hover:bg-slate-100 rounded-lg text-xs font-medium text-slate-700 flex items-center gap-1 shadow-2xs">
                                ↔ Cermin X
                            </button>
                            {{-- Flip Y --}}
                            <button type="button" @click="flipY()" title="Cermin Vertikal"
                                    class="px-2.5 py-1.5 bg-white border border-surface-border hover:bg-slate-100 rounded-lg text-xs font-medium text-slate-700 flex items-center gap-1 shadow-2xs">
                                ↕ Cermin Y
                            </button>
                            {{-- Reset --}}
                            <button type="button" @click="resetCrop()" title="Reset Posisi"
                                    class="px-2.5 py-1.5 bg-amber-50 border border-amber-200 hover:bg-amber-100 rounded-lg text-xs font-semibold text-amber-800 flex items-center gap-1 shadow-2xs">
                                ↺ Reset
                            </button>
                        </div>

                        {{-- Apply & Cancel Buttons --}}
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
