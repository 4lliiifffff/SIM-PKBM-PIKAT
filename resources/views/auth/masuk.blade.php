@extends('layouts.auth')
@section('judul', 'Masuk ke Portal')

@section('konten-auth')

<div style="margin-bottom:1.75rem;">
    <h1 style="font-size:1.5rem; font-weight:700; color:var(--text-primary); letter-spacing:-0.02em; margin-bottom:0.375rem;">
        Selamat Datang Kembali
    </h1>
    <p style="font-size:0.875rem; color:var(--text-secondary);">
        Masuk ke portal pengguna {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}
    </p>
</div>

{{-- Error global --}}
@if($errors->any())
    <div class="notifikasi notifikasi-error" style="margin-bottom:1.5rem;">
        <span>✕</span>
        <div>
            @foreach($errors->all() as $error)
                <p style="font-size:0.875rem;">{{ $error }}</p>
            @endforeach
        </div>
    </div>
@endif

@if(session('status'))
    <div class="notifikasi notifikasi-sukses" style="margin-bottom:1.5rem;">
        <span>✓</span>
        <p style="font-size:0.875rem;">{{ session('status') }}</p>
    </div>
@endif

{{-- Login Form --}}
<form method="POST" action="{{ route('auth.masuk.proses') }}" id="form-login" novalidate>
    @csrf

    {{-- Nama Pengguna / Email --}}
    <div style="margin-bottom:1.25rem;">
        <label for="nama_pengguna" class="label-form">
            Username / Email
        </label>
        <div class="grup-input">
            <span class="ikon-input" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
            </span>
            <input
                type="text"
                id="nama_pengguna"
                name="nama_pengguna"
                class="input-form {{ $errors->has('nama_pengguna') ? 'error' : '' }}"
                value="{{ old('nama_pengguna') }}"
                placeholder="Masukkan username atau email"
                required
                autocomplete="username"
                autofocus
            >
        </div>
        @error('nama_pengguna')
            <p class="teks-error">{{ $message }}</p>
        @enderror
    </div>

    {{-- Kata Sandi --}}
    <div style="margin-bottom:0.75rem;">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:0.5rem;">
            <label for="kata_sandi" class="label-form" style="margin-bottom:0;">
                Kata Sandi
            </label>
            <a href="{{ route('auth.lupa-kata-sandi') }}"
               style="font-size:0.75rem; color:var(--text-accent); text-decoration:none; transition:opacity 200ms ease;"
               onmouseover="this.style.opacity='0.7'"
               onmouseout="this.style.opacity='1'">
                Lupa kata sandi?
            </a>
        </div>
        <div class="grup-input">
            <span class="ikon-input" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
            </span>
            <input
                type="password"
                id="kata_sandi"
                name="kata_sandi"
                class="input-form {{ $errors->has('kata_sandi') ? 'error' : '' }}"
                placeholder="Masukkan kata sandi"
                required
                autocomplete="current-password"
            >
        </div>
        @error('kata_sandi')
            <p class="teks-error">{{ $message }}</p>
        @enderror
    </div>

    {{-- Ingat Saya --}}
    <div style="display:flex; align-items:center; gap:0.625rem; margin-bottom:1.75rem;">
        <input type="checkbox" id="ingat_saya" name="remember"
               class="kotak-centang" {{ old('remember') ? 'checked' : '' }}>
        <label for="ingat_saya" style="font-size:0.875rem; color:var(--text-secondary); cursor:pointer;">
            Ingat saya selama 30 hari
        </label>
    </div>

    {{-- Submit --}}
    <button type="submit" class="btn btn-primer btn-lg" style="width:100%; justify-content:center;">
        Masuk ke Portal
        <span class="btn-icon-trail" aria-hidden="true">→</span>
    </button>
</form>

{{-- Footer --}}
<div style="margin-top:1.75rem; padding-top:1.5rem; border-top:1px solid var(--border-hairline); text-align:center;">
    <p style="font-size:0.8125rem; color:var(--text-muted);">
        Belum memiliki akun?
        <a href="{{ route('kontak') }}"
           style="color:var(--text-accent); text-decoration:none; font-weight:600;">
            Hubungi Admin →
        </a>
    </p>
</div>

@endsection
