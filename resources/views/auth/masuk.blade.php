@extends('layouts.auth')
@section('judul', 'Masuk ke Portal')

@section('konten-auth')



<div style="margin-bottom: 2rem;">
    <h1 class="login-heading">Selamat Datang</h1>
    <p class="login-subheading">Masuk ke portal kesetaraan {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</p>
</div>

{{-- Error global --}}
@if($errors->any())
    <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-start gap-2.5 mb-5 shadow-xs">
        <div class="p-1 rounded-lg bg-rose-100 text-rose-600 shrink-0 mt-0.5">
            <x-komponen.ikon nama="alert" kelas="w-3.5 h-3.5" />
        </div>
        <div class="space-y-1">
            @foreach($errors->all() as $error)
                <p class="font-medium leading-relaxed">{{ $error }}</p>
            @endforeach
        </div>
    </div>
@endif

@if(session('status'))
    <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-start gap-2.5 mb-5 shadow-xs">
        <div class="p-1 rounded-lg bg-emerald-100 text-emerald-600 shrink-0 mt-0.5">
            <x-komponen.ikon nama="check-circle" kelas="w-3.5 h-3.5" />
        </div>
        <p class="font-medium leading-relaxed">{{ session('status') }}</p>
    </div>
@endif

{{-- Login Form --}}
<form method="POST" action="{{ route('auth.masuk.proses') }}" id="form-login" novalidate>
    @csrf

    {{-- Nama Pengguna / Email / NISN --}}
    <div style="margin-bottom:1.25rem;">
        <label for="nama_pengguna" class="label-form">
            Username / Email / NISN <span style="color:var(--color-rose-500); font-weight:bold;">*</span>
        </label>
        <div class="grup-input">
            <span class="ikon-input" aria-hidden="true">
                <x-komponen.ikon nama="user" kelas="w-4 h-4" />
            </span>
            <input
                type="text"
                id="nama_pengguna"
                name="nama_pengguna"
                class="input-form {{ $errors->has('nama_pengguna') ? 'error' : '' }}"
                value="{{ old('nama_pengguna') }}"
                placeholder="Username, email, NISN, atau NIS"
                required
                autocomplete="username"
                autofocus
            >
        </div>
        <p class="text-[11px] text-muted-500 mt-1">
            Murid dapat masuk menggunakan NISN, Nomor Induk Murid, atau Username.
        </p>
        @error('nama_pengguna')
            <p class="teks-error">{{ $message }}</p>
        @enderror
    </div>

    {{-- Kata Sandi --}}
    <div style="margin-bottom:1.25rem;">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:0.5rem;">
            <label for="kata_sandi" class="label-form" style="margin-bottom:0;">
                Kata Sandi <span style="color:var(--color-rose-500); font-weight:bold;">*</span>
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
                <x-komponen.ikon nama="lock" kelas="w-4 h-4" />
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
                <span id="eye-open" style="display: inline-flex;">
                    <x-komponen.ikon nama="eye" kelas="w-5 h-5" />
                </span>
                <span id="eye-closed" style="display: none;">
                    <x-komponen.ikon nama="eye-off" kelas="w-5 h-5" />
                </span>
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
        <x-komponen.ikon nama="panah-kanan" kelas="w-4 h-4 ml-1 inline-block" />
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

        const loginForm = document.getElementById('form-login');
        if (loginForm) {
            loginForm.addEventListener('submit', function(e) {
                const btnSubmit = loginForm.querySelector('.btn-login');
                if (btnSubmit) {
                    if (btnSubmit.dataset.submitting === 'true') {
                        e.preventDefault();
                        return false;
                    }
                    btnSubmit.dataset.submitting = 'true';
                    btnSubmit.classList.add('opacity-75');
                    btnSubmit.innerHTML = 'Memproses Masuk...';
                }
            });
        }
    });
</script>
@endpush

@endsection
