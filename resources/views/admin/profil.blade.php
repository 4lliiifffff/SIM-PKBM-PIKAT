@extends('layouts.admin')

@section('judul_halaman', 'Profil Saya')

@php
    $isKepsekProfil = $user->isKepalaSekolah() && ! $user->isAdmin();
    $dashboardProfilRoute = $isKepsekProfil ? route('kepala_sekolah.dashboard') : route('admin.dashboard');
    $perbaruiProfilRoute = $isKepsekProfil ? route('kepala_sekolah.profil.perbarui') : route('admin.profil.perbarui');
    $gantiSandiRoute = $isKepsekProfil ? route('kepala_sekolah.profil.ganti-password') : route('admin.profil.ganti-password');
@endphp

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ $dashboardProfilRoute }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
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

                <form action="{{ $perbaruiProfilRoute }}" method="POST" enctype="multipart/form-data"
                      onsubmit="if (this.dataset.submitting === 'true') { return false; } this.dataset.submitting = 'true'; const btn = this.querySelector('button[type=submit]'); if (btn) { btn.disabled = true; btn.classList.add('opacity-75', 'cursor-not-allowed'); }"
                      class="space-y-5">
                    @csrf
                    @method('PUT')

                    {{-- Upload Foto Profil --}}
                    <div>
                        @include('komponen.ui.drag-drop-upload', [
                            'name' => 'foto',
                            'label' => 'Foto Profil',
                            'default' => $user->foto_url,
                            'aspectRatio' => '1:1',
                            'hint' => 'Rasio 1:1 (Kotak). Format: JPG, PNG, WebP (Maks. 2MB)',
                            'height' => 'h-32'
                        ])
                        @error('foto')
                            <p class="text-xs text-rose-500 font-bold mt-1.5">{{ $message }}</p>
                        @enderror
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

                    @if($isKepsekProfil)
                        {{-- NIP / NIY / NUPTK & Institusi (Sinkron dengan Dokumen Resmi Cetak) --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="nomor_nuptk" class="block text-xs font-bold uppercase tracking-wider text-muted-600">NIP / NIY / NUPTK Pimpinan</label>
                                <input type="text" name="nomor_nuptk" id="nomor_nuptk" value="{{ old('nomor_nuptk', $user->nomor_nuptk) }}"
                                    placeholder="Contoh: 198501012010012001"
                                    class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium mt-2">
                                @error('nomor_nuptk')
                                <p class="text-xs text-rose-500 font-bold mt-1.5">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="institusi_pendidikan" class="block text-xs font-bold uppercase tracking-wider text-muted-600">Institusi Pendidikan Terakhir</label>
                                <input type="text" name="institusi_pendidikan" id="institusi_pendidikan" value="{{ old('institusi_pendidikan', $user->institusi_pendidikan) }}"
                                    placeholder="Contoh: Universitas Pendidikan Indonesia"
                                    class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium mt-2">
                                @error('institusi_pendidikan')
                                <p class="text-xs text-rose-500 font-bold mt-1.5">{{ $message }}</p> @enderror
                            </div>
                        </div>
                        <p class="text-[11px] text-muted-500">
                            Nama dan NIP/NUPTK Pimpinan otomatis tersinkronisasi ke seluruh lembar cetak resmi (e-Rapor, Kartu Pelajar, Surat Pengantar Dapodik, dan Lembar Audit Akreditasi).
                        </p>
                    @endif

                    {{-- Peran --}}
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-muted-600 mb-2">Hak Akses Peran</label>
                        <span class="inline-block text-xs font-bold text-muted-600 bg-surface-base px-3 py-1.5 rounded-full border border-surface-border">
                            {{ $user->label_peran }}
                        </span>
                    </div>

                    {{-- Buttons --}}
                    <div class="pt-4 border-t border-surface-border flex flex-col sm:flex-row sm:justify-end">
                        <button type="submit"
                            class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-2 px-6 py-3 bg-navy-800 hover:bg-navy-700 text-white text-xs font-bold uppercase tracking-wider rounded-2xl shadow-xs hover:shadow-md transition-all duration-300">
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

                <form action="{{ $gantiSandiRoute }}" method="POST"
                      onsubmit="if (this.dataset.submitting === 'true') { return false; } this.dataset.submitting = 'true'; const btn = this.querySelector('button[type=submit]'); if (btn) { btn.disabled = true; btn.classList.add('opacity-75', 'cursor-not-allowed'); }"
                      class="space-y-4">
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
