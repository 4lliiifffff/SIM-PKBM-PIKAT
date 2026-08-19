@extends('layouts.admin')

@section('judul_halaman', 'Profil Saya')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Profil Saya</span>
    </nav>
@endsection

@section('konten')

    <div class="mb-8">
        <h1 class="text-3xl font-serif italic text-ink-900 tracking-tight">Profil Saya</h1>
        <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
            Kelola data informasi akun Anda dan ubah kata sandi secara berkala.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Kolom Kiri: Detail Akun & Foto Profil (2/3 width) --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl border border-surface-border p-6 sm:p-8 shadow-xs">
                <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3 mb-6">
                    Informasi Akun
                </h3>

                <form action="{{ route('admin.profil.perbarui') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')

                    {{-- Upload Foto Profil (Alpine.js Preview & Crop) --}}
                    <div x-data="{
                                dragOver: false,
                                preview: null,
                                error: '',
                                showModal: false,
                                cropper: null,
                                pilihGambar(e) {
                                    const file = e.target.files ? e.target.files[0] : (e.dataTransfer ? e.dataTransfer.files[0] : null);
                                    if (!file) return;

                                    const maxSize = 2 * 1024 * 1024; // 2MB
                                    const allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

                                    if (!allowedTypes.includes(file.type)) {
                                        this.error = 'Format gambar tidak didukung. Gunakan JPG, PNG, WebP, atau GIF.';
                                        return;
                                    }

                                    if (file.size > maxSize) {
                                        this.error = 'Ukuran gambar terlalu besar. Maksimal 2MB.';
                                        return;
                                    }

                                    this.error = '';
                                    const reader = new FileReader();
                                    reader.onload = (evt) => {
                                        this.showModal = true;
                                        this.$nextTick(() => {
                                            const img = this.$refs.cropperImg;
                                            img.src = evt.target.result;

                                            if (this.cropper) {
                                                this.cropper.destroy();
                                            }

                                            this.cropper = new Cropper(img, {
                                                aspectRatio: 1, // 1:1 ratio
                                                viewMode: 1,
                                                autoCropArea: 1,
                                                responsive: true,
                                                restore: false,
                                                checkCrossOrigin: false,
                                            });
                                        });
                                    };
                                    reader.readAsDataURL(file);
                                },
                                simpanCrop() {
                                    if (!this.cropper) return;

                                    const canvas = this.cropper.getCroppedCanvas({
                                        width: 400,
                                        height: 400,
                                        imageSmoothingEnabled: true,
                                        imageSmoothingQuality: 'high',
                                    });

                                    canvas.toBlob((blob) => {
                                        if (!blob) return;

                                        this.preview = URL.createObjectURL(blob);

                                        const file = new File([blob], 'cropped_profil.jpg', { type: 'image/jpeg' });
                                        const container = new DataTransfer();
                                        container.items.add(file);
                                        this.$refs.fotoInput.files = container.files;

                                        this.tutupModal();
                                    }, 'image/jpeg', 0.9);
                                },
                                tutupModal() {
                                    this.showModal = false;
                                    if (this.cropper) {
                                        this.cropper.destroy();
                                        this.cropper = null;
                                    }
                                    if (!this.preview) {
                                        this.$refs.fotoInput.value = '';
                                    }
                                }
                            }">
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Foto Profil</label>
                        <div @dragover.prevent="dragOver = true" @dragleave.prevent="dragOver = false"
                            @drop.prevent="dragOver = false; pilihGambar($event)" @click="$refs.fotoInput.click()"
                            :class="dragOver ? 'border-navy-800 bg-navy-100/10' : 'border-surface-border bg-surface-base/50 hover:bg-surface-base'"
                            class="border-2 border-dashed rounded-3xl p-6 transition-all duration-300 flex flex-col items-center justify-center text-center cursor-pointer relative group min-h-[160px]">

                            <input type="file" name="foto" x-ref="fotoInput" @change="pilihGambar($event)" class="hidden" accept="image/*">

                            <div class="flex flex-col items-center justify-center space-y-3">
                                {{-- Preview foto profil --}}
                                <div class="w-20 h-20 rounded-2xl border border-surface-border bg-surface-base flex items-center justify-center overflow-hidden shadow-inner group-hover:scale-[1.02] transition-transform duration-300">
                                    <template x-if="preview">
                                        <img :src="preview" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!preview">
                                        <img src="{{ $user->foto_url }}" class="w-full h-full object-cover">
                                    </template>
                                </div>
                                <div class="text-xs text-muted-600 font-medium">
                                    <span class="font-bold text-navy-800 hover:text-navy-700 transition-colors">Klik untuk mengganti</span> atau seret foto baru ke sini
                                </div>
                                <p class="text-[10px] text-muted-600 font-medium">Rasio 1:1 (Kotak). JPG, PNG, WebP · Maks. 2MB.</p>
                                <p class="text-xs text-rose-500 font-bold" x-text="error" x-show="error" @click.stop></p>
                            </div>
                        </div>

                        <!-- Modal Crop Overlay -->
                        <div x-show="showModal" x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
                            x-transition:leave-end="opacity-0"
                            class="fixed inset-0 z-[999] flex items-center justify-center p-4 bg-black/80 backdrop-blur-xs"
                            style="display: none;" x-cloak @click.stop>

                            <div class="bg-white rounded-3xl border border-surface-border shadow-2xl w-full max-w-lg flex flex-col max-h-[90vh]"
                                @click.away="tutupModal()">

                                <!-- Modal Header -->
                                <div class="px-6 py-4 border-b border-surface-border flex items-center justify-between">
                                    <h3 class="text-xs font-bold uppercase tracking-wider text-ink-900">Atur Potongan Foto (1:1)</h3>
                                    <button type="button" @click="tutupModal()" class="p-2 rounded-xl text-muted-600 hover:bg-surface-base transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>

                                <!-- Modal Body -->
                                <div class="p-6 flex-1 overflow-y-auto flex items-center justify-center bg-surface-base min-h-[280px]">
                                    <img x-ref="cropperImg" class="max-w-full max-h-[40vh] block object-contain">
                                </div>

                                <!-- Modal Footer -->
                                <div class="px-6 py-4 border-t border-surface-border flex gap-3 justify-end bg-white">
                                    <button type="button" @click="tutupModal()"
                                        class="px-5 py-2.5 bg-white border border-surface-border text-muted-600 text-xs font-bold uppercase tracking-wider rounded-xl transition-colors hover:bg-surface-base">Batal</button>
                                    <button type="button" @click="simpanCrop()"
                                        class="px-5 py-2.5 bg-navy-800 hover:bg-navy-700 text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow-xs transition-colors">Terapkan Potongan</button>
                                </div>
                            </div>
                        </div>
                        @error('foto')
                        <p class="text-xs text-rose-500 font-bold mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    {{-- Nama --}}
                    <div>
                        <label for="nama" class="block text-xs font-bold uppercase tracking-wider text-muted-600">Nama Lengkap <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama" id="nama" value="{{ old('nama', $user->nama) }}" required
                            class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium mt-2">
                        @error('nama')
                        <p class="text-xs text-rose-500 font-bold mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-muted-600">Alamat Email <span class="text-rose-500">*</span></label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                            class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium mt-2">
                        @error('email')
                        <p class="text-xs text-rose-500 font-bold mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    {{-- Peran --}}
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Hak Akses Peran</label>
                        <span class="inline-block text-xs font-bold text-muted-600 bg-surface-base px-3 py-1.5 rounded-full border border-surface-border">
                            {{ $user->label_peran }}
                        </span>
                    </div>

                    {{-- Buttons --}}
                    <div class="pt-4 border-t border-surface-border flex justify-end">
                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-navy-800 hover:bg-navy-700 text-white text-xs font-bold uppercase tracking-wider rounded-2xl shadow-xs hover:shadow-md transition-all duration-300">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Kolom Kanan: Ganti Password (1/3 width) --}}
        <div>
            <div class="bg-white rounded-3xl border border-surface-border p-6 shadow-xs">
                <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3 mb-6">
                    Ganti Kata Sandi
                </h3>

                <form action="{{ route('admin.profil.ganti-password') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    {{-- Password Lama --}}
                    <div>
                        <label for="password_lama" class="block text-xs font-bold uppercase tracking-wider text-muted-600">Kata Sandi Lama <span class="text-rose-500">*</span></label>
                        <input type="password" name="password_lama" id="password_lama" required
                            class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium mt-2"
                            placeholder="Masukkan kata sandi lama">
                        @error('password_lama')
                        <p class="text-xs text-rose-500 font-bold mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    {{-- Password Baru --}}
                    <div>
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-muted-600">Kata Sandi Baru <span class="text-rose-500">*</span></label>
                        <input type="password" name="password" id="password" required
                            class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium mt-2"
                            placeholder="Minimal 8 karakter">
                        @error('password')
                        <p class="text-xs text-rose-500 font-bold mt-1.5">{{ $message }}</p> @enderror
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-muted-600">Konfirmasi Kata Sandi Baru <span class="text-rose-500">*</span></label>
                        <input type="password" name="password_confirmation" id="password_confirmation" required
                            class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium mt-2"
                            placeholder="Ulangi kata sandi baru">
                    </div>

                    {{-- Buttons --}}
                    <div class="pt-4 border-t border-surface-border">
                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-navy-800 hover:bg-navy-700 text-white text-xs font-bold uppercase tracking-wider rounded-2xl shadow-xs hover:shadow-md transition-all duration-300 w-full justify-center">
                            Perbarui Kata Sandi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">
@endpush

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
@endpush
