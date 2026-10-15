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
                + Tambah Butir Tarif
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

        <div class="overflow-x-auto">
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
    </div>

</div>

{{-- MODAL TAMBAH BUTIR TARIF --}}
<dialog id="modal-tambah-butir" class="rounded-2xl shadow-2xl p-0 w-full max-w-lg backdrop:bg-black/60 border border-slate-200 m-auto">
    <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50">
        <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
            <x-komponen.ikon nama="plus-circle" kelas="w-5 h-5 text-navy-700" />
            <span>Tambah Butir Tarif SK Baru</span>
        </h3>
        <button type="button" onclick="document.getElementById('modal-tambah-butir').close()" class="text-slate-400 hover:text-slate-700">
            <x-komponen.ikon nama="x-mark" kelas="w-5 h-5" />
        </button>
    </div>
    <form method="POST" action="{{ route('admin.penggajian.sk.item_simpan', $sk->id) }}" class="p-5 space-y-4">
        @csrf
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
                <input type="number" name="nominal_tarif" required value="75000" min="0" class="w-full text-xs font-semibold text-slate-800 bg-white border border-slate-300 rounded-xl px-3 py-2.5 focus:ring-1 focus:ring-navy-600 focus:border-navy-600">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Satuan *</label>
                <input type="text" name="satuan" required value="pertemuan" placeholder="pertemuan / mapel / siswa / kegiatan" class="w-full text-xs font-semibold text-slate-800 bg-white border border-slate-300 rounded-xl px-3 py-2.5 focus:ring-1 focus:ring-navy-600 focus:border-navy-600">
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

        <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
            <button type="button" onclick="document.getElementById('modal-tambah-butir').close()" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition-colors">
                Batal
            </button>
            <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-navy-900 hover:bg-navy-800 rounded-xl transition-colors shadow-sm">
                Simpan Butir Tarif
            </button>
        </div>
    </form>
</dialog>
@endsection
