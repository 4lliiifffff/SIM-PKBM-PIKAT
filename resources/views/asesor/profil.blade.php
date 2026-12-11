@extends('layouts.admin')

@section('judul_halaman', 'Informasi Akun Asesor (Hanya Lihat)')

@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('asesor.dashboard') }}" class="hover:text-ink-900">Portal Asesor</a>
        <span>/</span>
        <span class="font-medium text-ink-900">Informasi Akun</span>
    </nav>
@endsection

@section('konten')
<div class="max-w-4xl space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-800 border border-indigo-200 mb-2">
                <x-komponen.ikon nama="lock" kelas="w-3.5 h-3.5" />
                Akun Audit Read-Only
            </div>
            <h1 class="text-2xl sm:text-3xl font-serif italic text-ink-900 tracking-tight">Informasi Akun Asesor Akreditasi</h1>
            <p class="text-xs text-muted-600 mt-1">
                Rincian identitas akun dan kebijakan keamanan akses hanya-baca (read-only) untuk proses visitasi BAN-PDM.
            </p>
        </div>
        <x-komponen.ui.tombol tipe="link" href="{{ route('asesor.dashboard') }}" varian="secondary" ukuran="sm" ikon="arrow-left" kelas="w-full sm:w-auto justify-center min-h-[44px]">
            Kembali ke Dashboard
        </x-komponen.ui.tombol>
    </div>

    {{-- Kartu Profil Read-Only (Tanpa Form Mutasi) --}}
    <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 space-y-5 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center gap-4 pb-5 border-b border-slate-100">
            <img src="{{ $user->foto_url }}" alt="{{ $user->nama }}" class="w-16 h-16 rounded-2xl object-cover border border-slate-200 shrink-0">
            <div class="space-y-1">
                <h2 class="text-lg font-bold text-ink-900">{{ $user->nama }}</h2>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-800 border border-indigo-200">
                        <x-komponen.ikon nama="shield" kelas="w-3.5 h-3.5" />
                        {{ $user->label_peran }}
                    </span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $user->status === 'aktif' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-rose-50 text-rose-800 border-rose-200' }}">
                        Status: {{ ucfirst((string) $user->status) }}
                    </span>
                </div>
            </div>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div class="rounded-xl bg-slate-50 border border-slate-100 p-3.5">
                <dt class="text-[10px] font-bold uppercase tracking-wider text-muted-500">Nama Lengkap</dt>
                <dd class="font-bold text-sm text-ink-900 mt-1">{{ $user->nama }}</dd>
            </div>
            <div class="rounded-xl bg-slate-50 border border-slate-100 p-3.5">
                <dt class="text-[10px] font-bold uppercase tracking-wider text-muted-500">Nama Pengguna (Username)</dt>
                <dd class="font-mono font-bold text-sm text-ink-900 mt-1">{{ $user->nama_pengguna }}</dd>
            </div>
            <div class="rounded-xl bg-slate-50 border border-slate-100 p-3.5">
                <dt class="text-[10px] font-bold uppercase tracking-wider text-muted-500">Alamat Email</dt>
                <dd class="font-semibold text-sm text-ink-900 mt-1">{{ $user->email ?: '-' }}</dd>
            </div>
            <div class="rounded-xl bg-slate-50 border border-slate-100 p-3.5">
                <dt class="text-[10px] font-bold uppercase tracking-wider text-muted-500">Hak Akses Sistem</dt>
                <dd class="font-semibold text-sm text-indigo-800 mt-1">Hanya Baca (Zero-Mutation Read-Only)</dd>
            </div>
        </dl>
    </div>

    {{-- Kebijakan Keamanan 5 Lapis --}}
    <div class="rounded-2xl border border-indigo-200 bg-indigo-50/70 p-5 sm:p-6 space-y-3">
        <div class="flex items-center gap-2.5">
            <x-komponen.ikon nama="info" kelas="w-5 h-5 text-indigo-700 shrink-0" />
            <h2 class="text-sm sm:text-base font-bold text-indigo-950">Kebijakan Integritas Data &amp; Proteksi Audit</h2>
        </div>
        <ul class="list-disc list-inside space-y-1.5 text-xs sm:text-sm text-indigo-950/90 leading-relaxed">
            <li>Seluruh halaman, matriks 72 butir, pratinjau dokumen, dan cetak audit A4 pada Portal Asesor bersifat <strong>100% hanya lihat (read-only)</strong>.</li>
            <li>Sistem secara otomatis menolak segala bentuk permintaan perubahan data (POST, PUT, PATCH, maupun DELETE) kecuali proses keluar sesi (Logout).</li>
            <li>Data pribadi sensitif (PII) peserta didik seperti NIK, KK, dan berkas kesiswaan individu dilindungi dan hanya disajikan dalam bentuk statistik agregat per rombongan belajar dan program kesetaraan.</li>
            <li>Apabila diperlukan pembaruan kata sandi atau penonaktifan akun setelah visitasi akreditasi selesai, silakan berkoordinasi dengan Administrator PKBM Pintar Berbakat.</li>
        </ul>
    </div>
</div>
@endsection
