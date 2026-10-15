@extends('layouts.admin')

@section('judul_halaman', 'Master SK Tarif Penggajian Tutor')

@section('konten')
<div class="space-y-6">

    {{-- Breadcrumb Navigation --}}
    <nav class="flex items-center gap-2 text-xs font-medium text-slate-500">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-navy-700 transition-colors">Dashboard</a>
        <x-komponen.ikon nama="chevron-right" kelas="w-3.5 h-3.5 text-slate-400" />
        <a href="{{ route('admin.penggajian.index') }}" class="hover:text-navy-700 transition-colors">Penggajian Tutor</a>
        <x-komponen.ikon nama="chevron-right" kelas="w-3.5 h-3.5 text-slate-400" />
        <span class="text-slate-900 font-bold">Master Dokumen SK</span>
    </nav>

    {{-- Header Banner & Action Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 sm:p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <div class="flex items-center gap-2.5">
                <span class="inline-flex items-center justify-center p-2 rounded-xl bg-slate-100 text-slate-700 border border-slate-200">
                    <x-komponen.ikon nama="document" kelas="w-6 h-6" />
                </span>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Master Dokumen SK Penggajian</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Versi SK Kepala Sekolah sebagai acuan perhitungan honorarium tutor (SK Versioning).</p>
                </div>
            </div>
        </div>

        <div>
            <x-komponen.ui.tombol 
                tipe="button" 
                onclick="document.getElementById('modal-tambah-sk').showModal()" 
                varian="primary" 
                ukuran="sm" 
                ikon="plus" 
                kelas="w-full sm:w-auto"
            >
                + Terbitkan SK Baru
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- Daftar Dokumen SK --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($daftarSk as $sk)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 flex flex-col justify-between hover:border-navy-300 transition-colors">
                <div class="space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $sk->is_aktif ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                            {{ $sk->is_aktif ? 'SK Aktif (Default)' : 'Arsip SK' }}
                        </span>
                        <span class="text-[11px] text-slate-400 font-medium">
                            {{ $sk->items_count }} Butir Layanan
                        </span>
                    </div>

                    <div>
                        <h2 class="text-base font-bold text-slate-900 leading-snug">{{ $sk->judul_sk }}</h2>
                        <div class="text-xs font-semibold text-navy-700 mt-1">{{ $sk->nomor_sk }}</div>
                        <div class="text-xs text-slate-400 mt-1">
                            Berlaku Mulai: <strong>{{ $sk->berlaku_mulai->format('d M Y') }}</strong>
                        </div>
                    </div>

                    @if($sk->catatan)
                        <p class="text-xs text-slate-500 bg-slate-50 p-2.5 rounded-xl border border-slate-100 line-clamp-2">
                            {{ $sk->catatan }}
                        </p>
                    @endif
                </div>

                <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] text-slate-400">Tersinkronisasi Payroll</span>
                    <x-komponen.ui.tombol 
                        tipe="link" 
                        href="{{ route('admin.penggajian.sk.detail', $sk->id) }}" 
                        varian="secondary" 
                        ukuran="xs" 
                        ikon="arrow-right" 
                        posisiIkon="kanan"
                    >
                        Kelola Butir Tarif
                    </x-komponen.ui.tombol>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white p-12 rounded-2xl border border-slate-200 text-center text-slate-400">
                Belum ada dokumen SK Penggajian tersimpan.
            </div>
        @endforelse
    </div>

</div>

{{-- MODAL TAMBAH SK BARU --}}
<dialog id="modal-tambah-sk" class="rounded-2xl shadow-2xl p-0 w-full max-w-lg backdrop:bg-black/60 border border-slate-200 m-auto">
    <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50">
        <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
            <x-komponen.ikon nama="document-plus" kelas="w-5 h-5 text-navy-700" />
            <span>Tambah Dokumen SK Baru</span>
        </h3>
        <button type="button" onclick="document.getElementById('modal-tambah-sk').close()" class="text-slate-400 hover:text-slate-700">
            <x-komponen.ikon nama="x-mark" kelas="w-5 h-5" />
        </button>
    </div>
    <form method="POST" action="{{ route('admin.penggajian.sk.simpan') }}" class="p-5 space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor SK Resmi *</label>
            <input type="text" name="nomor_sk" required placeholder="Contoh: SK/001/PKBM-PB/VII/2024" class="w-full text-xs font-semibold text-slate-800 bg-white border border-slate-300 rounded-xl px-3 py-2.5 focus:ring-1 focus:ring-navy-600 focus:border-navy-600">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Dokumen SK *</label>
            <input type="text" name="judul_sk" required placeholder="Contoh: Standar Upah Tutor Homeschooling Smart Talent Bandung" class="w-full text-xs font-semibold text-slate-800 bg-white border border-slate-300 rounded-xl px-3 py-2.5 focus:ring-1 focus:ring-navy-600 focus:border-navy-600">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Berlaku Mulai *</label>
            <input type="date" name="berlaku_mulai" required value="{{ date('Y-m-d') }}" class="w-full text-xs font-semibold text-slate-800 bg-white border border-slate-300 rounded-xl px-3 py-2.5 focus:ring-1 focus:ring-navy-600 focus:border-navy-600">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan / Keterangan SK</label>
            <textarea name="catatan" rows="2" placeholder="Catatan mengenai perubahan tarif atau ketentuan khusus..." class="w-full text-xs font-semibold text-slate-800 bg-white border border-slate-300 rounded-xl p-3 focus:ring-1 focus:ring-navy-600 focus:border-navy-600"></textarea>
        </div>

        <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
            <button type="button" onclick="document.getElementById('modal-tambah-sk').close()" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">
                Batal
            </button>
            <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-navy-900 hover:bg-navy-800 rounded-xl transition-colors shadow-sm">
                Terbitkan SK
            </button>
        </div>
    </form>
</dialog>
@endsection
