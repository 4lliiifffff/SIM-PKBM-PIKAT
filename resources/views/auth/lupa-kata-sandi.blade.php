@extends('layouts.auth')
@section('judul', 'Lupa Kata Sandi')

@section('konten-auth')
<h1 style="font-size:1.5rem; font-weight:700; color:var(--text-primary); letter-spacing:-0.02em; margin-bottom:0.5rem;">
    Lupa Kata Sandi?
</h1>
<p style="font-size:0.875rem; color:var(--text-secondary); margin-bottom:1.75rem; line-height:1.6;">
    Masukkan alamat email Anda dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi.
</p>

@if(session('status'))
    <div class="notifikasi notifikasi-sukses" style="margin-bottom:1.5rem;">
        <span>✓</span>
        <p style="font-size:0.875rem;">{{ session('status') }}</p>
    </div>
@endif

<form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div style="margin-bottom:1.25rem;">
        <label for="email" class="label-form">Alamat Email <span style="color:var(--color-rose-500);">*</span></label>
        <div class="grup-input">
            <span class="ikon-input">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg>
            </span>
            <input type="email" id="email" name="email"
                   class="input-form {{ $errors->has('email') ? 'error' : '' }}"
                   value="{{ old('email') }}"
                   placeholder="email@anda.com"
                   required autocomplete="email" autofocus>
        </div>
        @error('email') <p class="teks-error">{{ $message }}</p> @enderror
    </div>
    <button type="submit" class="btn btn-primer btn-lg" style="width:100%; justify-content:center;">
        Kirim Tautan Reset
        <span class="btn-icon-trail" aria-hidden="true">→</span>
    </button>
</form>

<div style="margin-top:1.5rem; text-align:center;">
    <a href="{{ route('auth.masuk') }}"
       style="font-size:0.875rem; color:var(--text-secondary); text-decoration:none; display:inline-flex; align-items:center; gap:0.375rem; transition:color 200ms ease;"
       onmouseover="this.style.color='var(--text-primary)'"
       onmouseout="this.style.color='var(--text-secondary)'">
        ← Kembali ke halaman masuk
    </a>
</div>
@endsection
