@props([
    'name' => 'gambar',
    'label' => null,
    'default' => null,
    'accept' => 'image/*',
    'required' => false,
    'hint' => 'Tarik & lepas file di sini, atau klik untuk memilih file',
    'height' => 'h-36',
    'crop' => true,
    'aspectRatio' => null,
])

@php
    $inputName = $name ?? 'gambar';
    $inputLabel = $label ?? null;
    $defaultPreview = $default ?? null;
    $acceptTypes = $accept ?? 'image/*';
    $isRequired = isset($required) && $required;
    $hintText = $hint ?? 'Format: JPG, PNG, WebP (Maks 5MB)';
    $heightClass = $height ?? 'h-36';
    $enableCrop = filter_var($crop ?? true, FILTER_VALIDATE_BOOLEAN);
    $initialAspect = $aspectRatio ?? 'free';
@endphp

<div x-data="{
        isHovering: false,
        previewUrl: '{{ $defaultPreview }}',
        fileName: '',
        fileType: 'image/jpeg',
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
            this.fileType = file.type || 'image/jpeg';
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    this.cropImageSrc = e.target.result;
                    @if($enableCrop)
                        this.openCropper();
                    @else
                        this.previewUrl = e.target.result;
                        const container = new DataTransfer();
                        container.items.add(file);
                        this.$refs.fileInput.files = container.files;
                    @endif
                };
                reader.readAsDataURL(file);
            } else {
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
                maxWidth: 2048,
                maxHeight: 2048,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high'
            });

            if (!canvas) return;

            const dataUrl = canvas.toDataURL(this.fileType, 0.92);
            this.previewUrl = dataUrl;

            canvas.toBlob((blob) => {
                if (blob) {
                    const croppedFile = new File([blob], this.fileName || 'cropped_image.jpg', { type: this.fileType });
                    const container = new DataTransfer();
                    container.items.add(croppedFile);
                    this.$refs.fileInput.files = container.files;
                }
            }, this.fileType, 0.92);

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
            this.$refs.fileInput.value = '';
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
         :class="isHovering ? 'border-navy-950 bg-navy-50/70 ring-2 ring-navy-950/20 scale-[1.01]' : 'border-surface-border bg-surface-base hover:border-slate-400 hover:bg-slate-50/60'">

        <input type="file"
               x-ref="fileInput"
               name="{{ $inputName }}"
               accept="{{ $acceptTypes }}"
               @change="handleFileSelect($event)"
               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
               {{ $isRequired ? 'required' : '' }}>

        <div class="flex flex-col items-center justify-center space-y-2">
            <template x-if="previewUrl">
                <div class="relative w-full {{ $heightClass }} rounded-lg overflow-hidden border border-surface-border bg-slate-900 shadow-xs group/preview">
                    <img :src="previewUrl" class="w-full h-full object-cover">
                    
                    {{-- Overlay Options --}}
                    <div class="absolute inset-0 bg-black/60 flex flex-wrap items-center justify-center gap-2 opacity-0 group-hover/preview:opacity-100 transition-opacity p-2 z-20">
                        @if($enableCrop)
                            <button type="button" 
                                    @click.stop="cropImageSrc = previewUrl; openCropper()"
                                    class="px-3 py-1.5 bg-navy-800 hover:bg-navy-700 text-white rounded-lg text-xs font-bold shadow-md flex items-center gap-1.5 transition-transform active:scale-95">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <span>Potong / Edit</span>
                            </button>
                        @endif
                        <button type="button" 
                                @click.stop="removeFile($event)"
                                class="px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-xs font-bold shadow-md flex items-center gap-1.5 transition-transform active:scale-95">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            <span>Hapus</span>
                        </button>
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

    {{-- CROPPER MODAL --}}
    @if($enableCrop)
        <div x-show="showCropModal"
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/80 backdrop-blur-xs flex items-center justify-center p-4">
            
            <div @click.outside="closeCropModal()"
                 class="bg-white rounded-2xl shadow-2xl border border-surface-border w-full max-w-3xl overflow-hidden flex flex-col max-h-[90vh]">
                
                {{-- Header --}}
                <div class="px-5 py-3.5 border-b border-surface-border flex items-center justify-between bg-slate-50">
                    <div class="flex items-center gap-2">
                        <span class="p-1.5 bg-navy-100 text-navy-800 rounded-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </span>
                        <div>
                            <h3 class="text-sm font-bold text-ink-900">Potong & Atur Gambar</h3>
                            <p class="text-[10px] text-muted-500">Sesuaikan area potong, tingkat zoom, dan rotasi foto</p>
                        </div>
                    </div>
                    <button type="button" @click="closeCropModal()" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-200 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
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
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                </svg>
                            </button>
                            <input type="range" 
                                   min="0.1" 
                                   max="3" 
                                   step="0.01" 
                                   :value="zoomLevel" 
                                   @input="handleZoomSlider($event)" 
                                   class="w-full accent-navy-800 cursor-pointer h-1.5 bg-slate-200 rounded-lg appearance-none">
                            <button type="button" @click="zoomIn()" class="p-1.5 bg-white border border-surface-border hover:bg-slate-100 rounded-lg text-slate-700 shadow-2xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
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
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                                </svg>
                                <span>-90°</span>
                            </button>
                            {{-- Rotate Right --}}
                            <button type="button" @click="rotate(90)" title="Putar Kanan 90°"
                                    class="px-2.5 py-1.5 bg-white border border-surface-border hover:bg-slate-100 rounded-lg text-xs font-medium text-slate-700 flex items-center gap-1 shadow-2xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 10H11a8 8 0 00-8 8v2m18-10l-6 6m6-6l-6-6"></path>
                                </svg>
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
                                    class="px-4 py-2 border border-surface-border hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition-colors">
                                Batal
                            </button>
                            <button type="button" @click="applyCrop()" 
                                    class="px-5 py-2 bg-navy-800 hover:bg-navy-700 text-white rounded-xl text-xs font-bold shadow-md transition-transform active:scale-95 flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span>Terapkan Potongan</span>
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    @endif
</div>
