@extends('layouts.admin')

@section('judul_halaman', 'Profil Saya')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('orangtua.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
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

    @if(isset($errors) && $errors instanceof \Illuminate\Support\ViewErrorBag && $errors->any())
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs shadow-xs flex items-start gap-3">
            <div class="p-1.5 rounded-xl bg-rose-100 text-rose-600 shrink-0 mt-0.5">
                <x-komponen.ikon nama="alert" kelas="w-4 h-4" />
            </div>
            <div class="space-y-1">
                @foreach ($errors->all() as $error)
                    <p class="font-medium leading-relaxed">- {{ $error }}</p>
                @endforeach
            </div>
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

                <form action="{{ route('orangtua.profil.perbarui') }}" method="POST" enctype="multipart/form-data"
                      onsubmit="if (this.dataset.submitting === 'true') { return false; } this.dataset.submitting = 'true'; const btn = this.querySelector('button[type=submit]'); if (btn) { btn.disabled = true; btn.classList.add('opacity-75', 'cursor-not-allowed'); }"
                      class="space-y-5">
                    @csrf
                    @method('PUT')

                    {{-- Avatar Upload --}}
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
                        <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="md" ikon="check" kelas="w-full sm:w-auto justify-center min-h-[44px]">
                            Simpan Perubahan
                        </x-komponen.ui.tombol>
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

                <form action="{{ route('orangtua.profil.ganti-password') }}" method="POST"
                      onsubmit="if (this.dataset.submitting === 'true') { return false; } this.dataset.submitting = 'true'; const btn = this.querySelector('button[type=submit]'); if (btn) { btn.disabled = true; btn.classList.add('opacity-75', 'cursor-not-allowed'); }"
                      class="space-y-4">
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
                        <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="md" ikon="lock" kelas="w-full justify-center min-h-[44px]">
                            Perbarui Kata Sandi
                        </x-komponen.ui.tombol>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
