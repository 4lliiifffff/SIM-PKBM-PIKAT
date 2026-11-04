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
    <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-start gap-2.5 mb-5 shadow-xs">
        <div class="p-1 rounded-lg bg-emerald-100 text-emerald-600 shrink-0 mt-0.5">
            <x-komponen.ikon nama="check-circle" kelas="w-3.5 h-3.5" />
        </div>
        <p class="font-medium leading-relaxed">{{ session('status') }}</p>
    </div>
@endif

<form method="POST" action="{{ route('password.email') }}">
    @csrf
    <div style="margin-bottom:1.25rem;">
        <label for="email" class="label-form">Alamat Email <span style="color:var(--color-rose-500);">*</span></label>
        <div class="grup-input">
            <span class="ikon-input">
                <x-komponen.ikon nama="mail" kelas="w-4 h-4" />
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
        <x-komponen.ikon nama="panah-kanan" kelas="w-4 h-4 ml-1 inline-block" />
    </button>
</form>

<div style="margin-top:1.5rem; text-align:center;">
    <a href="{{ route('auth.masuk') }}"
       style="font-size:0.875rem; color:var(--text-secondary); text-decoration:none; display:inline-flex; align-items:center; gap:0.375rem; transition:color 200ms ease;"
       onmouseover="this.style.color='var(--text-primary)'"
       onmouseout="this.style.color='var(--text-secondary)'">
        Kembali ke halaman masuk
    </a>
</div>
@endsection
