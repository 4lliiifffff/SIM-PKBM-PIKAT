<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil Saya — Portal Siswa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">
</head>
<body class="bg-mesh antialiased">
    <div class="layout-admin">
        {{-- Sidebar --}}
        <aside id="sidebar-admin" class="sidebar" aria-label="Navigasi Siswa">
            <a href="{{ route('siswa.beranda') }}" class="sidebar-brand">
                <span class="nav-logo-badge" style="width:2.5rem; height:2.5rem; border-radius:0.75rem; background:linear-gradient(135deg, #6366F1, #4F46E5);">PS</span>
                <div>
                    <p style="font-size:0.9375rem; font-weight:700; color:var(--text-primary); line-height:1.2;">SIMPIKAT</p>
                    <p style="font-size:0.75rem; color:var(--text-muted);">Portal Siswa</p>
                </div>
            </a>

            <nav class="sidebar-nav">
                <span class="sidebar-grup-label">Utama</span>
                <a href="{{ route('siswa.beranda') }}" class="sidebar-item">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Dashboard
                </a>

                <span class="sidebar-grup-label">Akademik</span>
                <a href="{{ route('siswa.jadwal') }}" class="sidebar-item">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                    Jadwal Belajar
                </a>
                <a href="{{ route('siswa.materi') }}" class="sidebar-item">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    Modul & Materi
                </a>
                <a href="{{ route('siswa.raport') }}" class="sidebar-item">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84 51.38 51.38 0 00-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342"/></svg>
                    Raport & Hasil Belajar
                </a>

                <span class="sidebar-grup-label">Pengguna</span>
                <a href="{{ route('siswa.profil.index') }}" class="sidebar-item aktif">
                    <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    Edit Profil Saya
                </a>
            </nav>

            {{-- Profil Pengguna --}}
            <div style="padding:1rem 1.25rem; border-top:1px solid var(--border-hairline);">
                <a href="{{ route('siswa.profil.index') }}" style="display:flex; align-items:center; gap:0.75rem; text-decoration:none;" class="hover:opacity-80 transition-opacity">
                    <img src="{{ Auth::user()->foto_url }}" alt="{{ Auth::user()->nama }}"
                         style="width:2.25rem; height:2.25rem; border-radius:50%; object-fit:cover; border:1px solid var(--border-card);">
                    <div style="flex:1; min-width:0;">
                        <p style="font-size:0.875rem; font-weight:600; color:var(--text-primary); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin:0;">
                            {{ Auth::user()->nama }}
                        </p>
                        <p style="font-size:0.75rem; color:var(--text-muted); margin:0;">{{ Auth::user()->label_peran }}</p>
                    </div>
                </a>
                <form method="POST" action="{{ route('auth.keluar') }}" style="margin-top:0.75rem;">
                    @csrf
                    <button type="submit" class="sidebar-item" style="color:var(--color-rose-500); width:100%;">
                        <svg class="ikon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- Konten Utama --}}
        <div class="konten-utama">
            <header class="topbar-admin">
                <div style="flex:1;">
                    <h1 style="font-size:1rem; font-weight:600; color:var(--text-primary);">Edit Profil</h1>
                </div>
                <a href="{{ route('beranda') }}" target="_blank" class="btn btn-kaca btn-sm">Website →</a>
            </header>

            <main style="flex:1; padding:2rem 1.5rem;">
                {{-- Flash Notifications --}}
                @if(session('pesan_sukses') || session('sukses'))
                    <div class="alert alert-sukses mb-6" style="display: flex; align-items: center; gap: 0.5rem; padding: 1rem; border-radius: 0.75rem; background: #EDF3EC; border: 1px solid #A7F3D0; color: #346538; font-size: 0.875rem;">
                        <span>✓</span>
                        <p class="font-semibold">{{ session('pesan_sukses') ?? session('sukses') }}</p>
                    </div>
                @endif
                
                @if($errors->any())
                    <div class="alert alert-bahaya mb-6" style="display: flex; flex-direction: column; gap: 0.25rem; padding: 1rem; border-radius: 0.75rem; background: #FDF2F2; border: 1px solid #FDE8E8; color: #9B1C1C; font-size: 0.875rem;">
                        @foreach ($errors->all() as $error)
                            <p class="font-semibold">• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                {{-- Bento Grid Profil --}}
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    {{-- Form Info Profil --}}
                    <div class="lg:col-span-2 space-y-6">
                        <div class="bg-white rounded-3xl border border-[#EAEAEA] p-6 sm:p-8 shadow-xs">
                            <h3 class="text-xs font-bold text-[#111111] uppercase tracking-wider border-b border-[#EAEAEA] pb-3 mb-6">
                                Informasi Akun
                            </h3>

                            <form action="{{ route('siswa.profil.perbarui') }}" method="POST" enctype="multipart/form-data" class="space-y-5" x-data="{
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
                                    <label class="block text-xs font-bold uppercase tracking-wider text-[#787774] mb-2">Foto Profil</label>
                                    <div @dragover.prevent="dragOver = true" @dragleave.prevent="dragOver = false"
                                        @drop.prevent="dragOver = false; pilihGambar($event)" @click="$refs.fotoInput.click()"
                                        :class="dragOver ? 'border-navy-800 bg-navy-100/10' : 'border-[#EAEAEA] bg-[#FBFBFA]/50 hover:bg-[#FBFBFA]'"
                                        class="border-2 border-dashed rounded-3xl p-6 transition-all duration-300 flex flex-col items-center justify-center text-center cursor-pointer relative group min-h-[160px]">

                                        <input type="file" name="foto" x-ref="fotoInput" @change="pilihGambar($event)" class="hidden" accept="image/*">

                                        <div class="flex flex-col items-center justify-center space-y-3">
                                            <div class="w-20 h-20 rounded-2xl border border-[#EAEAEA] bg-[#FBFBFA] flex items-center justify-center overflow-hidden shadow-inner group-hover:scale-[1.02] transition-transform duration-300">
                                                <template x-if="preview">
                                                    <img :src="preview" class="w-full h-full object-cover">
                                                </template>
                                                <template x-if="!preview">
                                                    <img src="{{ $user->foto_url }}" class="w-full h-full object-cover">
                                                </template>
                                            </div>
                                            <div class="text-xs text-[#787774] font-medium">
                                                <span class="font-bold text-navy-800 hover:text-navy-700 transition-colors">Klik untuk mengganti</span> atau seret foto baru ke sini
                                            </div>
                                            <p class="text-[10px] text-[#787774] font-medium">JPG, PNG, WebP · Maks. 2MB.</p>
                                            <p class="text-xs text-rose-500 font-bold" x-text="error" x-show="error" @click.stop></p>
                                        </div>
                                    </div>

                                    <!-- Crop Modal -->
                                    <div x-show="showModal" x-transition
                                        class="fixed inset-0 z-[999] flex items-center justify-center p-4 bg-black/85 backdrop-blur-xs"
                                        style="display: none;" x-cloak @click.stop>
                                        <div class="bg-white rounded-3xl border border-[#EAEAEA] shadow-2xl w-full max-w-lg flex flex-col max-h-[90vh]">
                                            <div class="px-6 py-4 border-b border-[#EAEAEA] flex items-center justify-between">
                                                <h3 class="text-xs font-bold uppercase tracking-wider text-[#111111]">Potong Foto</h3>
                                                <button type="button" @click="tutupModal()" class="text-[#787774] hover:text-[#111111]">✕</button>
                                            </div>
                                            <div class="p-6 flex-1 overflow-y-auto flex items-center justify-center bg-[#FBFBFA] min-h-[280px]">
                                                <img x-ref="cropperImg" class="max-w-full max-h-[40vh] block object-contain">
                                            </div>
                                            <div class="px-6 py-4 border-t border-[#EAEAEA] flex gap-3 justify-end bg-white">
                                                <button type="button" @click="tutupModal()" class="px-4 py-2 border border-[#EAEAEA] text-xs uppercase tracking-wider font-bold rounded-xl">Batal</button>
                                                <button type="button" @click="simpanCrop()" class="px-4 py-2 bg-navy-800 text-white text-xs uppercase tracking-wider font-bold rounded-xl">Potong</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Nama --}}
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-[#787774]">Nama Lengkap</label>
                                    <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" required
                                           class="w-full px-4 py-3 border border-[#EAEAEA] rounded-2xl text-sm text-[#111111] bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium mt-2">
                                </div>

                                {{-- Email --}}
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-[#787774]">Alamat Email</label>
                                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                           class="w-full px-4 py-3 border border-[#EAEAEA] rounded-2xl text-sm text-[#111111] bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium mt-2">
                                </div>

                                {{-- Peran --}}
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-[#787774] mb-2">Hak Akses</label>
                                    <span class="inline-block text-xs font-bold text-[#787774] bg-[#FBFBFA] px-3 py-1.5 rounded-full border border-[#EAEAEA]">
                                        {{ $user->label_peran }}
                                    </span>
                                </div>

                                <div class="pt-4 border-t border-[#EAEAEA] flex justify-end">
                                    <button type="submit" class="px-6 py-3 bg-navy-800 hover:bg-navy-700 text-white text-xs font-bold uppercase tracking-wider rounded-2xl shadow-xs transition-colors">
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- Form Password --}}
                    <div>
                        <div class="bg-white rounded-3xl border border-[#EAEAEA] p-6 shadow-xs">
                            <h3 class="text-xs font-bold text-[#111111] uppercase tracking-wider border-b border-[#EAEAEA] pb-3 mb-6">
                                Ganti Kata Sandi
                            </h3>

                            <form action="{{ route('siswa.profil.ganti-password') }}" method="POST" class="space-y-4">
                                @csrf
                                @method('PUT')

                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-[#787774]">Kata Sandi Lama</label>
                                    <input type="password" name="password_lama" required placeholder="Password lama"
                                           class="w-full px-4 py-3 border border-[#EAEAEA] rounded-2xl text-sm text-[#111111] bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium mt-2">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-[#787774]">Kata Sandi Baru</label>
                                    <input type="password" name="password" required placeholder="Minimal 8 karakter"
                                           class="w-full px-4 py-3 border border-[#EAEAEA] rounded-2xl text-sm text-[#111111] bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium mt-2">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-[#787774]">Konfirmasi Kata Sandi Baru</label>
                                    <input type="password" name="password_confirmation" required placeholder="Ulangi password baru"
                                           class="w-full px-4 py-3 border border-[#EAEAEA] rounded-2xl text-sm text-[#111111] bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium mt-2">
                                </div>

                                <div class="pt-4 border-t border-[#EAEAEA]">
                                    <button type="submit" class="w-full px-6 py-3 bg-navy-800 hover:bg-navy-700 text-white text-xs font-bold uppercase tracking-wider rounded-2xl shadow-xs transition-colors">
                                        Perbarui Kata Sandi
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
</body>
</html>
