@extends('layouts.admin')

@section('judul_halaman', 'Profil Saya')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('orangtua.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Profil Saya</span>
    </nav>
@endsection

@push('head')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">
@endpush

@section('konten')
    <div class="mb-8">
        <h1 class="text-3xl font-serif italic text-ink-900 tracking-tight">Profil Saya</h1>
        <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
            Kelola data informasi akun Anda dan ubah kata sandi secara berkala.
        </p>
    </div>

    @if($errors->any())
        <div class="alert alert-bahaya mb-6 flex flex-col gap-1 p-4 rounded-2xl bg-merah-50 border border-merah-100 text-merah-700 text-sm">
            @foreach ($errors->all() as $error)
                <p class="font-semibold">• {{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Bento Grid Profil --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Form Info Profil --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl border border-surface-border p-6 sm:p-8 shadow-xs">
                <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3 mb-6">
                    Informasi Akun
                </h3>

                <form action="{{ route('orangtua.profil.perbarui') }}" method="POST" enctype="multipart/form-data" class="space-y-5" x-data="{
                    dragOver: false,
                    preview: null,
                    error: '',
                    showModal: false,
                    cropper: null,
                    pilihGambar(e) {
                        const file = e.target.files ? e.target.files[0] : (e.dataTransfer ? e.dataTransfer.files[0] : null);
                        if (!file) return;

                        const maxSize = 2 * 1024 * 1024;
                        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

                        if (!allowedTypes.includes(file.type)) {
                            this.error = 'Format gambar tidak didukung.';
                            return;
                        }

                        if (file.size > maxSize) {
                            this.error = 'Ukuran gambar maksimal 2MB.';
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
                                    aspectRatio: 1,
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
                    @csrf
                    @method('PUT')

                    {{-- Avatar Upload --}}
                    <div class="mb-5">
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Foto Profil</label>
                        <div @dragover.prevent="dragOver = true" @dragleave.prevent="dragOver = false"
                            @drop.prevent="dragOver = false; pilihGambar($event)" @click="$refs.fotoInput.click()"
                            :class="dragOver ? 'border-navy-800 bg-navy-100/10' : 'border-surface-border bg-surface-base/50 hover:bg-surface-base'"
                            class="border-2 border-dashed rounded-3xl p-6 transition-all duration-300 flex flex-col items-center justify-center text-center cursor-pointer relative group min-h-[160px]">

                            <input type="file" name="foto" x-ref="fotoInput" @change="pilihGambar($event)" class="hidden" accept="image/*">

                            <div class="flex flex-col items-center justify-center space-y-3">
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
                                <p class="text-[10px] text-muted-600 font-medium">JPG, PNG, WebP · Maks. 2MB.</p>
                                <p class="text-xs text-rose-500 font-bold" x-text="error" x-show="error" @click.stop></p>
                            </div>
                        </div>

                        <!-- Crop Modal -->
                        <div x-show="showModal" x-transition
                            class="fixed inset-0 z-[999] flex items-center justify-center p-4 bg-black/85 backdrop-blur-xs"
                            style="display: none;" x-cloak @click.stop>
                            <div class="bg-white rounded-3xl border border-surface-border shadow-2xl w-full max-w-lg flex flex-col max-h-[90vh]">
                                <div class="px-6 py-4 border-b border-surface-border flex items-center justify-between">
                                    <h3 class="text-xs font-bold uppercase tracking-wider text-ink-900">Potong Foto</h3>
                                    <button type="button" @click="tutupModal()" class="text-muted-600 hover:text-ink-900">✕</button>
                                </div>
                                <div class="p-6 flex-1 overflow-y-auto flex items-center justify-center bg-surface-base min-h-[280px]">
                                    <img x-ref="cropperImg" class="max-w-full max-h-[40vh] block object-contain">
                                </div>
                                <div class="px-6 py-4 border-t border-surface-border flex gap-3 justify-end bg-white">
                                    <button type="button" @click="tutupModal()" class="px-4 py-2 border border-surface-border text-xs uppercase tracking-wider font-bold rounded-xl">Batal</button>
                                    <button type="button" @click="simpanCrop()" class="px-4 py-2 bg-navy-800 text-white text-xs uppercase tracking-wider font-bold rounded-xl">Potong</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Nama --}}
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600">Nama Lengkap</label>
                        <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" required
                               class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium mt-2">
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600">Alamat Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                               class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium mt-2">
                    </div>

                    {{-- Peran --}}
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Hak Akses</label>
                        <span class="inline-block text-xs font-bold text-muted-600 bg-surface-base px-3 py-1.5 rounded-full border border-surface-border">
                            {{ $user->label_peran }}
                        </span>
                    </div>

                    <div class="pt-4 border-t border-surface-border flex justify-end">
                        <button type="submit" class="px-6 py-3 bg-navy-800 hover:bg-navy-700 text-white text-xs font-bold uppercase tracking-wider rounded-2xl shadow-xs transition-colors">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Form Password --}}
        <div>
            <div class="bg-white rounded-3xl border border-surface-border p-6 shadow-xs">
                <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3 mb-6">
                    Ganti Kata Sandi
                </h3>

                <form action="{{ route('orangtua.profil.ganti-password') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600">Kata Sandi Lama</label>
                        <input type="password" name="password_lama" required placeholder="Kata sandi lama"
                               class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium mt-2">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600">Kata Sandi Baru</label>
                        <input type="password" name="password" required placeholder="Minimal 8 karakter"
                               class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium mt-2">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" name="password_confirmation" required placeholder="Ulangi kata sandi baru"
                               class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium mt-2">
                    </div>

                    <div class="pt-4 border-t border-surface-border">
                        <button type="submit" class="w-full px-6 py-3 bg-navy-800 hover:bg-navy-700 text-white text-xs font-bold uppercase tracking-wider rounded-2xl shadow-xs transition-colors">
                            Perbarui Kata Sandi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
@endpush
