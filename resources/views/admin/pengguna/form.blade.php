@extends('layouts.admin')

@section('judul_halaman', $isEdit ? 'Edit Pengguna — SIMPIKAT' : 'Tambah Pengguna Baru — SIMPIKAT')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-ink-900 transition-colors">Admin</a>
        <span>/</span>
        <a href="{{ route('admin.pengguna.index') }}" class="hover:text-ink-900 transition-colors">Pengguna</a>
        <span>/</span>
        <span class="font-semibold text-ink-900">{{ $isEdit ? 'Edit' : 'Tambah' }}</span>
    </nav>
@endsection

@section('konten')
    {{-- Header --}}
    <div class="mb-8">
        <a href="{{ route('admin.pengguna.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-muted-600 hover:text-ink-900 transition-colors mb-3">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar Pengguna
        </a>
        <h1 class="text-3xl sm:text-4xl font-serif italic text-ink-900 tracking-tight">
            {{ $isEdit ? 'Edit Akun Pengguna' : 'Tambah Akun Pengguna Baru' }}
        </h1>
        <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
            {{ $isEdit ? 'Perbarui informasi profil, hak akses peran, dan status akun.' : 'Lengkapi formulir berikut untuk mendaftarkan akun baru ke dalam sistem.' }}
        </p>
    </div>

    {{-- Form --}}
    <div class="max-w-2xl bg-white rounded-xl border border-surface-border p-6 sm:p-8 shadow-xs">
        <form method="POST"
              action="{{ $isEdit ? route('admin.pengguna.update', $pengguna) : route('admin.pengguna.simpan') }}"
              enctype="multipart/form-data"
              class="space-y-6">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            {{-- Nama Lengkap --}}
            <div>
                <label for="nama" class="block text-xs font-semibold text-ink-900 uppercase tracking-wider mb-1.5">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       name="nama"
                       id="nama"
                       value="{{ old('nama', $pengguna->nama) }}"
                       required
                       placeholder="Contoh: Siti Rahmawati, S.Pd."
                       class="w-full px-3.5 py-2.5 text-xs rounded-lg border border-surface-border focus:outline-none focus:border-ink-900 bg-surface-base">
                @error('nama')
                    <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Grid Username & Email --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Username --}}
                <div>
                    <label for="nama_pengguna" class="block text-xs font-semibold text-ink-900 uppercase tracking-wider mb-1.5">
                        Username (Nama Pengguna) <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="nama_pengguna"
                           id="nama_pengguna"
                           value="{{ old('nama_pengguna', $pengguna->nama_pengguna) }}"
                           required
                           placeholder="Contoh: sitirahma / 3171010001"
                           class="w-full px-3.5 py-2.5 text-xs font-mono rounded-lg border border-surface-border focus:outline-none focus:border-ink-900 bg-surface-base">
                    @error('nama_pengguna')
                        <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-xs font-semibold text-ink-900 uppercase tracking-wider mb-1.5">
                        Alamat Email
                    </label>
                    <input type="email"
                           name="email"
                           id="email"
                           value="{{ old('email', $pengguna->email) }}"
                           placeholder="Contoh: user@simpikat.sch.id"
                           class="w-full px-3.5 py-2.5 text-xs rounded-lg border border-surface-border focus:outline-none focus:border-ink-900 bg-surface-base">
                    @error('email')
                        <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Kata Sandi (Hanya saat Buat Baru) --}}
            @if(!$isEdit)
                <div>
                    <label for="kata_sandi" class="block text-xs font-semibold text-ink-900 uppercase tracking-wider mb-1.5">
                        Kata Sandi Awal <span class="text-red-500">*</span>
                    </label>
                    <input type="password"
                           name="kata_sandi"
                           id="kata_sandi"
                           required
                           placeholder="Minimal 6 karakter..."
                           class="w-full px-3.5 py-2.5 text-xs rounded-lg border border-surface-border focus:outline-none focus:border-ink-900 bg-surface-base">
                    @error('kata_sandi')
                        <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            @endif

            {{-- Grid Peran & Status --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Peran --}}
                <div>
                    <label for="peran" class="block text-xs font-semibold text-ink-900 uppercase tracking-wider mb-1.5">
                        Hak Akses Peran (Role) <span class="text-red-500">*</span>
                    </label>
                    <select name="peran" id="peran" required class="w-full px-3.5 py-2.5 text-xs rounded-lg border border-surface-border focus:outline-none focus:border-ink-900 bg-surface-base">
                        @if(auth()->user()->isSuperAdmin())
                            <option value="super_admin" {{ old('peran', $pengguna->peran) === 'super_admin' ? 'selected' : '' }}>
                                Super Administrator (Akses Penuh & Kontrol Sistem)
                            </option>
                        @endif
                        <option value="admin" {{ old('peran', $pengguna->peran) === 'admin' ? 'selected' : '' }}>
                            Administrator (Tata Usaha & Kesiswaan)
                        </option>
                        <option value="tutor" {{ old('peran', $pengguna->peran) === 'tutor' ? 'selected' : '' }}>
                            Tutor / Tenaga Pendidik
                        </option>
                        <option value="peserta_didik" {{ old('peran', $pengguna->peran) === 'peserta_didik' ? 'selected' : '' }}>
                            Peserta Didik (Siswa Kesetaraan)
                        </option>
                        <option value="orang_tua" {{ old('peran', $pengguna->peran) === 'orang_tua' ? 'selected' : '' }}>
                            Orang Tua / Wali Murid
                        </option>
                    </select>
                    @error('peran')
                        <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status --}}
                <div>
                    <label for="status" class="block text-xs font-semibold text-ink-900 uppercase tracking-wider mb-1.5">
                        Status Akun <span class="text-red-500">*</span>
                    </label>
                    <select name="status" id="status" required class="w-full px-3.5 py-2.5 text-xs rounded-lg border border-surface-border focus:outline-none focus:border-ink-900 bg-surface-base">
                        <option value="aktif" {{ old('status', $pengguna->status) === 'aktif' ? 'selected' : '' }}>
                            Aktif (Bisa Login)
                        </option>
                        <option value="nonaktif" {{ old('status', $pengguna->status) === 'nonaktif' ? 'selected' : '' }}>
                            Nonaktif (Sementara Tidak Aktif)
                        </option>
                        <option value="diblokir" {{ old('status', $pengguna->status) === 'diblokir' ? 'selected' : '' }}>
                            Diblokir (Dilarang Masuk)
                        </option>
                    </select>
                    @error('status')
                        <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Foto Profil --}}
            <div>
                <label for="foto" class="block text-xs font-semibold text-ink-900 uppercase tracking-wider mb-1.5">
                    Foto Profil (Opsional)
                </label>
                <div class="flex items-center gap-4">
                    @if($isEdit && $pengguna->foto_url)
                        <img src="{{ $pengguna->foto_url }}" alt="{{ $pengguna->nama }}" class="w-12 h-12 rounded-lg object-cover border border-surface-border">
                    @endif
                    <input type="file"
                           name="foto"
                           id="foto"
                           accept="image/png,image/jpeg,image/jpg,image/webp"
                           class="block w-full text-xs text-muted-600 file:mr-4 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-ink-900 file:text-white hover:file:bg-ink-800 cursor-pointer">
                </div>
                <p class="text-[10px] text-muted-400 mt-1">Format: JPG, PNG, WebP. Maksimal 2 MB.</p>
                @error('foto')
                    <p class="text-[11px] text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-surface-border">
                <a href="{{ route('admin.pengguna.index') }}"
                   class="px-4 py-2.5 text-xs font-semibold text-muted-600 hover:text-ink-900 rounded-lg border border-surface-border hover:bg-surface-muted transition-all">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2.5 bg-ink-900 hover:bg-ink-800 text-white text-xs font-semibold rounded-lg shadow-xs transition-all">
                    {{ $isEdit ? 'Perbarui Pengguna' : 'Simpan Pengguna' }}
                </button>
            </div>
        </form>
    </div>
@endsection
