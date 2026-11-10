@extends('layouts.auth')
@section('judul', 'Pembaruan Kata Sandi Wajib')

@section('konten-auth')
<div class="mb-5 text-center">
    <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 border border-amber-200/80 mb-3 shadow-xs">
        <x-komponen.ikon nama="shield" kelas="w-6 h-6" />
    </div>
    <h1 style="font-size:1.5rem; font-weight:700; color:var(--text-primary); letter-spacing:-0.02em; margin-bottom:0.375rem;">
        Pembaruan Kata Sandi Wajib
    </h1>
    <p style="font-size:0.8125rem; color:var(--text-secondary); line-height:1.5; max-width:24rem; margin:0 auto;">
        Akun Anda telah diatur ulang oleh Admin dengan kata sandi sementara. Demi keamanan, Anda wajib membuat kata sandi baru pribadi sebelum melanjutkan.
    </p>
</div>

{{-- Info Pengguna --}}
<div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 text-xs flex items-center justify-between mb-5">
    <div class="flex items-center gap-2.5 min-w-0">
        <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center font-bold shrink-0">
            {{ strtoupper(substr($user->nama, 0, 1)) }}
        </div>
        <div class="min-w-0">
            <p class="font-bold text-slate-900 truncate">{{ $user->nama }}</p>
            <p class="text-[11px] text-slate-500 font-mono truncate">{{ '@' . $user->nama_pengguna }}</p>
        </div>
    </div>
    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200 shrink-0">
        {{ $user->label_peran }}
    </span>
</div>

@if(session('peringatan'))
    <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs flex items-start gap-2.5 mb-5 shadow-xs">
        <div class="p-1 rounded-lg bg-amber-100 text-amber-700 shrink-0 mt-0.5">
            <x-komponen.ikon nama="info" kelas="w-3.5 h-3.5" />
        </div>
        <p class="font-medium leading-relaxed">{{ session('peringatan') }}</p>
    </div>
@endif

<form method="POST" action="{{ route('auth.ganti-kata-sandi-wajib.proses') }}" x-data="{ tampilLama: false, tampilBaru: false, tampilKonfirmasi: false }">
    @csrf

    {{-- Kata Sandi Sementara --}}
    <div style="margin-bottom:1.125rem;">
        <label for="kata_sandi_sekarang" class="label-form">
            Kata Sandi Sementara <span style="color:var(--color-rose-500);">*</span>
        </label>
        <div class="grup-input relative">
            <span class="ikon-input">
                <x-komponen.ikon nama="lock" kelas="w-4 h-4" />
            </span>
            <input :type="tampilLama ? 'text' : 'password'"
                   id="kata_sandi_sekarang"
                   name="kata_sandi_sekarang"
                   class="input-form pr-10 {{ $errors->has('kata_sandi_sekarang') ? 'error' : '' }}"
                   placeholder="Masukkan kata sandi sementara dari Admin"
                   required
                   autofocus>
            <button type="button"
                    @click="tampilLama = !tampilLama"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 cursor-pointer p-1"
                    aria-label="Tampilkan kata sandi">
                <x-komponen.ikon nama="eye" kelas="w-4 h-4" x-show="!tampilLama" />
                <x-komponen.ikon nama="eye-slash" kelas="w-4 h-4" x-show="tampilLama" x-cloak />
            </button>
        </div>
        @error('kata_sandi_sekarang') <p class="teks-error">{{ $message }}</p> @enderror
    </div>

    {{-- Kata Sandi Baru --}}
    <div style="margin-bottom:1.125rem;">
        <label for="kata_sandi_baru" class="label-form">
            Kata Sandi Baru <span style="color:var(--color-rose-500);">*</span>
        </label>
        <div class="grup-input relative">
            <span class="ikon-input">
                <x-komponen.ikon nama="lock" kelas="w-4 h-4" />
            </span>
            <input :type="tampilBaru ? 'text' : 'password'"
                   id="kata_sandi_baru"
                   name="kata_sandi_baru"
                   class="input-form pr-10 {{ $errors->has('kata_sandi_baru') ? 'error' : '' }}"
                   placeholder="Minimal 8 karakter (huruf & angka)"
                   required>
            <button type="button"
                    @click="tampilBaru = !tampilBaru"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 cursor-pointer p-1"
                    aria-label="Tampilkan kata sandi">
                <x-komponen.ikon nama="eye" kelas="w-4 h-4" x-show="!tampilBaru" />
                <x-komponen.ikon nama="eye-slash" kelas="w-4 h-4" x-show="tampilBaru" x-cloak />
            </button>
        </div>
        <p class="text-[11px] text-slate-500 mt-1">Kombinasi minimal 8 karakter yang memuat huruf dan angka.</p>
        @error('kata_sandi_baru') <p class="teks-error">{{ $message }}</p> @enderror
    </div>

    {{-- Konfirmasi Kata Sandi Baru --}}
    <div style="margin-bottom:1.5rem;">
        <label for="kata_sandi_baru_confirmation" class="label-form">
            Konfirmasi Kata Sandi Baru <span style="color:var(--color-rose-500);">*</span>
        </label>
        <div class="grup-input relative">
            <span class="ikon-input">
                <x-komponen.ikon nama="lock" kelas="w-4 h-4" />
            </span>
            <input :type="tampilKonfirmasi ? 'text' : 'password'"
                   id="kata_sandi_baru_confirmation"
                   name="kata_sandi_baru_confirmation"
                   class="input-form pr-10"
                   placeholder="Ulangi kata sandi baru"
                   required>
            <button type="button"
                    @click="tampilKonfirmasi = !tampilKonfirmasi"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 cursor-pointer p-1"
                    aria-label="Tampilkan kata sandi">
                <x-komponen.ikon nama="eye" kelas="w-4 h-4" x-show="!tampilKonfirmasi" />
                <x-komponen.ikon nama="eye-slash" kelas="w-4 h-4" x-show="tampilKonfirmasi" x-cloak />
            </button>
        </div>
    </div>

    {{-- Tombol Simpan --}}
    <button type="submit" class="btn btn-primer btn-lg" style="width:100%; justify-content:center; min-height:46px;">
        <x-komponen.ikon nama="check" kelas="w-4 h-4 mr-1.5" />
        Simpan & Masuk ke Dashboard
    </button>
</form>

{{-- Pilihan Keluar --}}
<div style="margin-top:1.5rem; text-align:center; padding-top:1rem; border-top:1px solid var(--border-hairline);">
    <form method="POST" action="{{ route('auth.keluar') }}" class="inline">
        @csrf
        <button type="submit" class="text-xs text-slate-500 hover:text-red-600 font-semibold transition-colors inline-flex items-center gap-1.5 cursor-pointer bg-transparent border-0 p-0">
            <x-komponen.ikon nama="logout" kelas="w-3.5 h-3.5" />
            <span>Keluar dan lanjutkan nanti</span>
        </button>
    </form>
</div>
@endsection

