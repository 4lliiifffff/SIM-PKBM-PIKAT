@extends('layouts.admin')

@section('judul_halaman', 'Profil Saya')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('murid.dashboard') }}" class="hover:text-ink-900 transition-colors">Dashboard</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Profil Saya</span>
    </nav>
@endsection

@section('konten')
    <div class="mb-8">
        <h1 class="text-3xl font-serif italic text-ink-900 tracking-tight">Profil Saya</h1>
        <p class="text-xs sm:text-sm text-muted-600 font-medium mt-1">
            Kelola informasi akun Anda, periksa identitas Buku Induk resmi, dan perbarui kata sandi secara berkala.
        </p>
    </div>

    @if(isset($errors) && $errors instanceof \Illuminate\Support\ViewErrorBag && $errors->any())
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs shadow-xs flex items-start gap-3">
            <div class="p-1.5 rounded-xl bg-rose-100 text-rose-600 shrink-0 mt-0.5">
                <x-komponen.ikon nama="alert" kelas="w-4 h-4" />
            </div>
            <div class="space-y-1">
                @foreach ($errors->all() as $error)
                    <p class="font-medium leading-relaxed">{{ $error }}</p>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Ringkasan Identitas Buku Induk (Read-Only SSOT) --}}
    @if(isset($murid) && $murid)
        @php
            $rombelProfil = $murid->rombelAktif();
        @endphp
        <div class="bg-white rounded-3xl border border-surface-border p-5 sm:p-6 shadow-xs mb-8">
            <div class="flex flex-wrap items-center justify-between gap-2 pb-4 mb-4 border-b border-surface-border">
                <div>
                    <h2 class="text-xs font-bold text-ink-900 uppercase tracking-wider">Identitas Buku Induk Resmi</h2>
                    <p class="text-[11px] text-muted-500 mt-0.5">Data kesiswaan tersinkron langsung dengan Tata Usaha dan Dapodik.</p>
                </div>
                @if($murid->is_dikunci)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <x-komponen.ikon nama="lock" kelas="w-3 h-3" />
                        Terkunci &amp; Sah
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                        <x-komponen.ikon nama="unlock" kelas="w-3 h-3" />
                        Tahap Verifikasi
                    </span>
                @endif
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 text-xs">
                <div>
                    <span class="text-[10px] font-bold text-muted-400 uppercase block">No. Register</span>
                    <span class="font-mono font-bold text-ink-900 block mt-0.5">{{ $murid->nomor_register ?: '-' }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-muted-400 uppercase block">NIS</span>
                    <span class="font-mono font-bold text-ink-900 block mt-0.5">{{ $murid->nomor_induk ?: '-' }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-muted-400 uppercase block">NISN</span>
                    <span class="font-mono font-bold text-ink-900 block mt-0.5">{{ $murid->nisn ?: '-' }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-muted-400 uppercase block">Program / Kelas</span>
                    <span class="font-bold text-ink-900 block mt-0.5">{{ \App\Models\Murid::normalisasiProgramDasar($murid->program_pendidikan) }} (Kls {{ $murid->tingkat_kelas ?: '-' }})</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-muted-400 uppercase block">Rombel Aktif</span>
                    <span class="font-semibold text-ink-900 block mt-0.5">{{ $rombelProfil?->nama_rombel ?? 'Belum Ditempatkan' }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-muted-400 uppercase block">Orang Tua / Wali</span>
                    <span class="font-semibold text-ink-900 block mt-0.5">{{ $murid->wali?->nama ?? 'Murid Mandiri' }}</span>
                </div>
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

                <form action="{{ route('murid.profil.perbarui') }}" method="POST" enctype="multipart/form-data"
                      onsubmit="if (this.dataset.submitting === 'true') { return false; } this.dataset.submitting = 'true'; const btn = this.querySelector('button[type=submit]'); if (btn) { btn.disabled = true; btn.classList.add('opacity-75', 'cursor-not-allowed'); }"
                      class="space-y-5">
                    @csrf
                    @method('PUT')

                    {{-- Avatar Upload --}}
                    <div>
                        @include('komponen.ui.drag-drop-upload', [
                            'name' => 'foto',
                            'label' => 'Foto Profil Akun',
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
                        @if(isset($murid) && $murid && $murid->is_dikunci)
                            <input type="text" name="nama" value="{{ $murid->nama_lengkap }}" readonly
                                   class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-muted-600 bg-surface-base cursor-not-allowed font-medium mt-2">
                            <p class="text-[11px] text-amber-700 mt-1.5">
                                Nama lengkap dikunci sesuai Buku Induk sah. Hubungi Tata Usaha bila perlu koreksi identitas resmi.
                            </p>
                        @else
                            <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" required
                                   class="w-full px-4 py-3 border border-surface-border rounded-2xl text-sm text-ink-900 bg-white focus:border-navy-800 focus:ring-4 focus:ring-navy-800/5 outline-none transition-all duration-300 font-medium mt-2">
                        @endif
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

                    <div class="pt-4 border-t border-surface-border flex flex-col sm:flex-row sm:justify-end">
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

                <form action="{{ route('murid.profil.ganti-password') }}" method="POST"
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
