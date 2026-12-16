@extends('layouts.admin')

@section('judul_halaman', 'Butir Tarif SK - ' . $sk->nomor_sk)

@section('konten')
<div class="space-y-6">

    {{-- Breadcrumb Navigation --}}
    <nav class="flex items-center gap-2 text-xs font-medium text-slate-500">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-navy-700 transition-colors">Dashboard</a>
        <x-komponen.ikon nama="chevron-right" kelas="w-3.5 h-3.5 text-slate-400" />
        <a href="{{ route('admin.penggajian.index') }}" class="hover:text-navy-700 transition-colors">Penggajian Tutor</a>
        <x-komponen.ikon nama="chevron-right" kelas="w-3.5 h-3.5 text-slate-400" />
        <a href="{{ route('admin.penggajian.sk.index') }}" class="hover:text-navy-700 transition-colors">Master SK</a>
        <x-komponen.ikon nama="chevron-right" kelas="w-3.5 h-3.5 text-slate-400" />
        <span class="text-slate-900 font-bold">{{ $sk->nomor_sk }}</span>
    </nav>

    {{-- Header Banner & Action Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 sm:p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div>
            <div class="flex items-center gap-2.5">
                <span class="inline-flex items-center justify-center p-2 rounded-xl bg-navy-50 text-navy-700 border border-navy-100">
                    <x-komponen.ikon nama="document-text" kelas="w-6 h-6" />
                </span>
                <div>
                    <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">{{ $sk->judul_sk }}</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                        Nomor: <strong>{{ $sk->nomor_sk }}</strong> | Berlaku Mulai: <strong>{{ $sk->berlaku_mulai->format('d M Y') }}</strong>
                    </p>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <x-komponen.ui.tombol 
                tipe="link" 
                href="{{ route('admin.penggajian.sk.index') }}" 
                varian="secondary" 
                ukuran="sm" 
                ikon="arrow-left" 
                kelas="w-full sm:w-auto"
            >
                Kembali ke Master SK
            </x-komponen.ui.tombol>

            <x-komponen.ui.tombol 
                tipe="button" 
                onclick="document.getElementById('modal-tambah-butir').showModal()" 
                varian="primary" 
                ukuran="sm" 
                ikon="plus" 
                kelas="w-full sm:w-auto"
            >
                Tambah Butir Tarif
            </x-komponen.ui.tombol>
        </div>
    </div>

    {{-- Tabel Butir Tarif SK --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Rincian Butir Standar Upah & Honorarium</h2>
                <p class="text-xs text-slate-500 mt-0.5">Daftar item tarif acuan penghitungan otomatis pada penggajian tutor.</p>
            </div>
            <span class="text-xs font-semibold text-slate-500 bg-white px-3 py-1.5 rounded-xl border border-slate-200">
                Total: {{ $sk->items->count() }} Butir
            </span>
        </div>

        {{-- TAMPILAN DESKTOP (TABEL) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-5 py-3.5">Kode Item</th>
                        <th class="px-4 py-3.5">Kategori</th>
                        <th class="px-4 py-3.5">Nama Layanan / Uraian Tugas</th>
                        <th class="px-4 py-3.5 text-center">Durasi / Karakteristik</th>
                        <th class="px-4 py-3.5 text-right">Nominal Tarif (Rp)</th>
                        <th class="px-4 py-3.5 text-center">Satuan</th>
                        <th class="px-5 py-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($sk->items as $item)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-5 py-3.5 font-bold text-slate-900">
                                <span class="px-2 py-1 rounded bg-slate-100 text-slate-700 font-mono text-[11px]">
                                    {{ $item->kode_item }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-navy-50 text-navy-800 border border-navy-100">
                                    {{ ucfirst($item->kategori) }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 font-semibold text-slate-900">
                                {{ $item->nama_layanan }}
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                @if($item->durasi_menit)
                                    <span class="text-slate-700 font-medium">{{ $item->durasi_menit }} mnt</span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                                @if($item->is_abk)
                                    <span class="ml-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">ABK</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-right font-black text-slate-900 text-sm">
                                @if($item->is_custom_nominal)
                                    <span class="text-xs font-bold text-amber-600 bg-amber-50 px-2 py-1 rounded-lg border border-amber-200">Menyesuaikan</span>
                                @else
                                    Rp {{ number_format($item->nominal_tarif, 0, ',', '.') }}
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-center text-slate-500 font-medium">
                                / {{ $item->satuan }}
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                <form method="POST" action="{{ route('admin.penggajian.sk.item_hapus', $item->id) }}" onsubmit="return confirm('Hapus butir tarif ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <x-komponen.ui.tombol 
                                        tipe="submit" 
                                        varian="action-delete" 
                                        ukuran="xs" 
                                        hanyaIkon="true" 
                                        title="Hapus Butir Tarif"
                                    />
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-slate-400">
                                Belum ada butir tarif dalam dokumen SK ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- TAMPILAN MOBILE (CARD VIEW) --}}
        <div class="block md:hidden divide-y divide-slate-100">
            @forelse($sk->items as $item)
                <div class="p-4 space-y-3 bg-white hover:bg-slate-50/60 transition-colors">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-mono text-[11px] font-bold border border-slate-200">
                                {{ $item->kode_item }}
                            </span>
                            <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-navy-50 text-navy-800 border border-navy-100">
                                {{ ucfirst($item->kategori) }}
                            </span>
                            @if($item->is_abk)
                                <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">ABK</span>
                            @endif
                        </div>
                        <form method="POST" action="{{ route('admin.penggajian.sk.item_hapus', $item->id) }}" onsubmit="return confirm('Hapus butir tarif ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center p-2 text-rose-600 hover:bg-rose-50 rounded-xl transition-colors" 
                                    title="Hapus Butir Tarif">
                                <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                            </button>
                        </form>
                    </div>

                    <h4 class="font-bold text-sm text-slate-900 leading-snug">{{ $item->nama_layanan }}</h4>

                    <div class="grid grid-cols-2 gap-2 text-xs py-2 px-3 bg-slate-50 rounded-xl border border-slate-100">
                        <div>
                            <span class="text-[10px] font-bold uppercase text-slate-400 block">Durasi / Sifat</span>
                            <span class="font-semibold text-slate-700">{{ $item->durasi_menit ? $item->durasi_menit . ' menit' : '-' }}</span>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] font-bold uppercase text-slate-400 block">Nominal Tarif</span>
                            @if($item->is_custom_nominal)
                                <span class="text-xs font-bold text-amber-600">Menyesuaikan</span>
                            @else
                                <span class="font-black text-slate-900 font-mono">Rp {{ number_format($item->nominal_tarif, 0, ',', '.') }}</span>
                                <span class="text-[10px] text-slate-500 block font-normal">/ {{ $item->satuan }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-slate-400 text-xs font-medium">
                    Belum ada butir tarif dalam dokumen SK ini.
                </div>
            @endforelse
        </div>
    </div>

</div>

{{-- MODAL TAMBAH BUTIR TARIF --}}
<x-komponen.ui.modal-operasional
    id="modal-tambah-butir"
    judul="Tambah Butir Tarif SK Baru"
    subjudul="Konfigurasi nominal honor per pertemuan, mapel, atau kegiatan"
    ikon="plus-circle"
    warnaIkon="navy"
    lebar="lg"
    :formAction="route('admin.penggajian.sk.item_simpan', $sk->id)"
    formMethod="POST"
    teksSubmit="Simpan Butir Tarif"
    varianSubmit="primary">

    <div class="grid grid-cols-2 gap-3">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Kode Item (Unik) *</label>
            <input type="text" name="kode_item" required placeholder="Contoh: KOM-2H" class="w-full text-xs font-semibold text-slate-800 bg-white border border-slate-300 rounded-xl px-3 py-2.5 focus:ring-1 focus:ring-navy-600 focus:border-navy-600">
        </div>
        <div>
            <x-komponen.ui.dropdown-searchable 
                name="kategori" 
                label="Kategori *" 
                :opsi="[
                    'komunitas' => 'Tutorial Komunitas',
                    'distance_learning' => 'Distance Learning (DL)',
                    'matrikulasi' => 'Matrikulasi',
                    'kasus_khusus' => 'Kasus Khusus',
                    'asesmen' => 'Asesmen (STS / SAS / SAT)',
                    'rapor' => 'Penyusunan e-Rapor',
                    'rapat' => 'Rapat Kerja',
                    'outing' => 'Outing / Kunjungan Belajar',
                    'tugas_tambahan' => 'Tugas Tambahan / Akreditasi',
                ]" 
                value="komunitas" 
                :required="true" 
                placeholder="Pilih Kategori"
            />
        </div>
    </div>

    <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Layanan / Uraian Tugas *</label>
        <input type="text" name="nama_layanan" required placeholder="Contoh: Tutorial Komunitas Durasi 2 Jam" class="w-full text-xs font-semibold text-slate-800 bg-white border border-slate-300 rounded-xl px-3 py-2.5 focus:ring-1 focus:ring-navy-600 focus:border-navy-600">
    </div>

    <div class="grid grid-cols-2 gap-3">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nominal Tarif (Rp) *</label>
            <input type="text" inputmode="numeric" autocomplete="off" data-rupiah name="nominal_tarif" required value="75.000" class="w-full text-xs font-semibold text-slate-800 bg-white border border-slate-300 rounded-xl px-3 py-2.5 focus:ring-1 focus:ring-navy-600 focus:border-navy-600">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Satuan *</label>
            <input type="text" name="satuan" required value="pertemuan" placeholder="pertemuan / mapel / murid / kegiatan" class="w-full text-xs font-semibold text-slate-800 bg-white border border-slate-300 rounded-xl px-3 py-2.5 focus:ring-1 focus:ring-navy-600 focus:border-navy-600">
        </div>
    </div>

    <div class="grid grid-cols-2 gap-3">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Durasi (Menit)</label>
            <input type="number" name="durasi_menit" placeholder="120" class="w-full text-xs font-semibold text-slate-800 bg-white border border-slate-300 rounded-xl px-3 py-2.5 focus:ring-1 focus:ring-navy-600 focus:border-navy-600">
        </div>
        <div class="flex items-center gap-4 pt-6">
            <label class="flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                <input type="checkbox" name="is_abk" value="1" class="rounded text-navy-600 focus:ring-navy-500">
                <span>Kelas ABK</span>
            </label>
            <label class="flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                <input type="checkbox" name="is_custom_nominal" value="1" class="rounded text-navy-600 focus:ring-navy-500">
                <span>Nominal Menyesuaikan</span>
            </label>
        </div>
    </div>
</x-komponen.ui.modal-operasional>
@endsection
