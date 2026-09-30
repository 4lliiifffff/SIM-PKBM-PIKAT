@extends('layouts.admin')

@section('judul_halaman', 'Profil Saya')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('asesor.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Profil Saya</span>
    </nav>
@endsection

@push('head')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css">
@endpush

@section('konten')
    <div class="mb-8">
        <h1 class="text-3xl font-serif italic text-ink-900 tracking-tight">Profil Asesor</h1>
        <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
            Kelola data identitas asesor akreditasi Anda dan perbarui kata sandi akun secara berkala.
        </p>
    </div>

    @if($errors->any())
        <div class="alert alert-bahaya mb-6 flex flex-col gap-1 p-4 rounded-2xl bg-rose-50 border border-rose-100 text-rose-700 text-sm">
            @foreach ($errors->all() as $error)
                <p class="font-semibold">• {{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Grid Form Profil & Password --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Kolom Kiri: Informasi Akun Asesor (2/3 width) --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl border border-surface-border p-6 sm:p-8 shadow-xs">
                <h3 class="text-xs font-bold text-ink-900 uppercase tracking-wider border-b border-surface-border pb-3 mb-6 flex items-center justify-between">
                    <span>Identitas Asesor Akreditasi</span>
                    <span class="text-[11px] font-semibold text-amber-700 bg-amber-50 px-2.5 py-1 rounded-full border border-amber-200">
                        Auditor BAN-PDM
                    </span>
                </h3>

                <form action="{{ route('asesor.profil.perbarui') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')

                    {{-- Upload Foto Profil --}}
                    <div>
                        @include('komponen.ui.drag-drop-upload', [
                            'name' => 'foto',
                            'label' => 'Foto Profil / Pasfoto',
                            'default' => $user->foto_url,
                            'aspectRatio' => '1:1',
                            'hint' => 'Rasio 1:1 (Kotak). Format: JPG, PNG, WebP (Maks. 2MB)',
                            'height' => 'h-32'
                        ])
                        @error('foto')
                            <p class="text-xs text-rose-500 font-bold mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Grid 2 Kolom: Nama & Email --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        {{-- Nama Lengkap --}}
                        <div>
                            <label for="nama" class="block text-xs font-bold uppercase tracking-wider text-muted-600">
                                Nama Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="nama" id="nama" value="{{ old('nama', $user->nama) }}" required
                                class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium mt-2"
                                placeholder="Nama lengkap beserta gelar">
                            @error('nama')
                                <p class="text-xs text-rose-500 font-bold mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div>
                            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-muted-600">
                                Alamat Email <span class="text-rose-500">*</span>
                            </label>
                            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                                class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium mt-2"
                                placeholder="email@instansi.go.id">
                            @error('email')
                                <p class="text-xs text-rose-500 font-bold mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Grid 2 Kolom: Nomor Induk Asesor & Asal Instansi --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        {{-- Nomor Induk Asesor / NUPTK / NIA --}}
                        <div>
                            <label for="nomor_nuptk" class="block text-xs font-bold uppercase tracking-wider text-muted-600">
                                Nomor Induk Asesor / NIA / NUPTK
                            </label>
                            <input type="text" name="nomor_nuptk" id="nomor_nuptk" value="{{ old('nomor_nuptk', $user->nomor_nuptk) }}"
                                class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium mt-2"
                                placeholder="Contoh: ASESOR-BAN-2026-001">
                            <p class="text-[11px] text-muted-400 mt-1">Nomor ini akan dicantumkan pada lembar Berita Acara Visitasi.</p>
                            @error('nomor_nuptk')
                                <p class="text-xs text-rose-500 font-bold mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Asal Lembaga / Balai --}}
                        <div>
                            <label for="institusi_pendidikan" class="block text-xs font-bold uppercase tracking-wider text-muted-600">
                                Asal Lembaga / Balai Akreditasi
                            </label>
                            <input type="text" name="institusi_pendidikan" id="institusi_pendidikan" value="{{ old('institusi_pendidikan', $user->institusi_pendidikan) }}"
                                class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium mt-2"
                                placeholder="Contoh: BAN-PDM Provinsi Jawa Barat">
                            @error('institusi_pendidikan')
                                <p class="text-xs text-rose-500 font-bold mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Hak Akses & Status --}}
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Hak Akses Sesi</label>
                        <div class="flex items-center gap-2">
                            <span class="inline-block text-xs font-bold text-muted-600 bg-surface-base px-3 py-1.5 rounded-full border border-surface-border">
                                {{ $user->label_peran ?? 'Asesor Akreditasi' }}
                            </span>
                            <span class="text-xs text-muted-500 font-medium">
                                (Hak asesmen 8 Standar Nasional Pendidikan dan tinjauan Buku Induk)
                            </span>
                        </div>
                    </div>

                    {{-- Tombol Simpan --}}
                    <div class="pt-4 border-t border-surface-border flex justify-end">
                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-navy-800 hover:bg-navy-700 text-white text-xs font-bold uppercase tracking-wider rounded-2xl shadow-xs hover:shadow-md transition-all duration-300">
                            Simpan Identitas Asesor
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

                <form action="{{ route('asesor.profil.ganti-password') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    {{-- Password Lama --}}
                    <div>
                        <label for="password_lama" class="block text-xs font-bold uppercase tracking-wider text-muted-600">
                            Kata Sandi Lama <span class="text-rose-500">*</span>
                        </label>
                        <input type="password" name="password_lama" id="password_lama" required
                            class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium mt-2"
                            placeholder="Masukkan kata sandi lama">
                        @error('password_lama')
                            <p class="text-xs text-rose-500 font-bold mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password Baru --}}
                    <div>
                        <label for="password" class="block text-xs font-bold uppercase tracking-wider text-muted-600">
                            Kata Sandi Baru <span class="text-rose-500">*</span>
                        </label>
                        <input type="password" name="password" id="password" required
                            class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium mt-2"
                            placeholder="Minimal 8 karakter">
                        @error('password')
                            <p class="text-xs text-rose-500 font-bold mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-muted-600">
                            Konfirmasi Kata Sandi Baru <span class="text-rose-500">*</span>
                        </label>
                        <input type="password" name="password_confirmation" id="password_confirmation" required
                            class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium mt-2"
                            placeholder="Ulangi kata sandi baru">
                    </div>

                    {{-- Tombol Ganti Password --}}
                    <div class="pt-4 border-t border-surface-border">
                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-navy-800 hover:bg-navy-700 text-white text-xs font-bold uppercase tracking-wider rounded-2xl shadow-xs hover:shadow-md transition-all duration-300 w-full">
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
