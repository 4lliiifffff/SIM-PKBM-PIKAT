@extends('layouts.auth')
@section('judul', 'Masuk ke Portal')

@section('konten-auth')

<style>
    /* Premium elegant styles for login card */
    .kartu-auth-inner {
        background: #ffffff !important;
        border: 1px solid #eaeaea !important;
        border-radius: 16px !important;
        padding: 2.75rem 2.25rem !important;
        box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.05), 0 1px 3px rgba(0, 0, 0, 0.01) !important;
    }
    
    .login-heading {
        font-family: Georgia, serif;
        font-style: italic;
        font-size: 1.625rem;
        font-weight: 700;
        color: #111111;
        letter-spacing: -0.01em;
        margin-bottom: 0.375rem;
    }
    
    .login-subheading {
        font-size: 0.8125rem;
        font-weight: 500;
        color: #787774;
    }

    .label-form {
        display: block;
        font-size: 0.6875rem !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.075em !important;
        color: #787774 !important;
        margin-bottom: 0.5rem !important;
    }

    .grup-input {
        position: relative;
    }

    .input-form {
        width: 100%;
        padding: 0.75rem 1rem 0.75rem 2.75rem !important;
        border-radius: 8px !important;
        border: 1px solid #e2e8f0 !important;
        background-color: #f8fafc !important;
        font-family: inherit;
        font-size: 0.875rem !important;
        color: #1e293b !important;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1) !important;
        box-sizing: border-box;
    }

    .input-form:focus {
        border-color: #1b3a78 !important;
        background-color: #ffffff !important;
        box-shadow: 0 0 0 3px rgba(27, 58, 120, 0.08) !important;
        outline: none !important;
    }

    .input-form.error {
        border-color: #ef4444 !important;
        background-color: #fef2f2 !important;
    }

    .input-form.error:focus {
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.08) !important;
    }

    .btn-login {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        width: 100%;
        padding: 0.75rem 1.25rem;
        background: #1b3a78;
        color: #ffffff;
        border: 1px solid #1b3a78;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-login:hover {
        background: #152e60;
        border-color: #152e60;
        transform: translateY(-0.5px);
        box-shadow: 0 4px 12px rgba(27, 58, 120, 0.12);
    }

    .btn-login:active {
        transform: translateY(0);
    }

    .btn-toggle-pw {
        position: absolute;
        right: 0.875rem;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        padding: 0.25rem;
        cursor: pointer;
        color: #94a3b8;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: color 0.15s ease;
        z-index: 10;
    }

    .btn-toggle-pw:hover {
        color: #475569;
    }

    @media (max-width: 640px) {
        .kartu-auth-inner {
            padding: 2rem 1.5rem !important;
            border-radius: 12px !important;
        }
        .login-heading {
            font-size: 1.375rem;
        }
    }
</style>

<div style="margin-bottom: 2rem;">
    <h1 class="login-heading">Selamat Datang</h1>
    <p class="login-subheading">Masuk ke portal kesetaraan {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</p>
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
    <div style="margin-bottom:1.25rem;">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:0.5rem;">
            <label for="kata_sandi" class="label-form" style="margin-bottom:0;">
                Kata Sandi
            </label>
            <a href="{{ route('auth.lupa-kata-sandi') }}"
               style="font-size:0.75rem; color:#1B3A78; text-decoration:none; font-weight:600; transition:opacity 200ms ease;"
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
                style="padding-right: 2.75rem !important;"
            >
            <button type="button" id="toggle-password" class="btn-toggle-pw" aria-label="Tampilkan kata sandi">
                <svg id="eye-open" xmlns="http://www.w3.org/2000/svg" style="width: 20px; height: 20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <svg id="eye-closed" xmlns="http://www.w3.org/2000/svg" style="width: 20px; height: 20px; display: none;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.808 7.808L21 21m-2.228-2.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                </svg>
            </button>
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
    <button type="submit" class="btn-login">
        Masuk ke Portal
        <span style="font-family: inherit; font-weight: 700;">→</span>
    </button>
</form>

{{-- Footer --}}
<div style="margin-top: 1.75rem; padding-top: 1.5rem; border-top: 1px solid var(--border-hairline); text-align: center;">
    <p style="font-size: 0.8125rem; color: var(--text-muted);">
        Belum memiliki akun?
        <a href="{{ route('kontak') }}" style="color: #1B3A78; text-decoration: none; font-weight: 600;">
            Hubungi Admin →
        </a>
    </p>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.getElementById('toggle-password');
        const passwordInput = document.getElementById('kata_sandi');
        const eyeOpen = document.getElementById('eye-open');
        const eyeClosed = document.getElementById('eye-closed');

        if (toggleBtn && passwordInput) {
            toggleBtn.addEventListener('click', function() {
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    eyeOpen.style.display = 'none';
                    eyeClosed.style.display = 'block';
                } else {
                    passwordInput.type = 'password';
                    eyeOpen.style.display = 'block';
                    eyeClosed.style.display = 'none';
                }
            });
        }
    });
</script>
@endpush

@endsection
