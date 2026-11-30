@extends('layouts.admin')
@section('judul_halaman', 'Struktur Organisasi')
@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.akreditasi.dashboard') }}" class="hover:text-ink-900">Akreditasi</a>
        <span>/</span><span class="font-medium text-ink-900">Struktur Organisasi</span>
    </nav>
@endsection
@section('konten')
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl font-serif italic text-ink-900">Struktur Organisasi</h1>
            <p class="text-xs text-muted-600 mt-1">Butir 45 & 46 - Bagan struktur & uraian tugas</p>
        </div>
        <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-tambah').showModal()" varian="primary" ukuran="sm" ikon="plus" kelas="w-full sm:w-auto">
            Tambah Anggota
        </x-komponen.ui.tombol>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        @forelse($data as $s)
            <div class="bg-white border border-surface-border rounded-lg p-5 text-center hover:border-surface-border-strong transition-all flex flex-col justify-between">
                <div>
                    @if($s->foto_url)
                        <img src="{{ asset('storage/'.$s->foto_url) }}" alt="{{ $s->nama }}"
                             class="w-16 h-16 rounded-full object-cover border-2 border-surface-border mx-auto mb-3">
                    @else
                        <div class="w-16 h-16 rounded-full bg-surface-alt flex items-center justify-center mx-auto mb-3">
                            <x-komponen.ikon nama="user" kelas="w-8 h-8 text-muted-400" />
                        </div>
                    @endif
                    <div class="text-sm font-bold text-ink-900">{{ $s->nama }}</div>
                    <div class="text-xs text-muted-600 mt-0.5">{{ $s->jabatan }}</div>
                    @if($s->uraian_tugas)
                        <p class="text-[10px] text-muted-400 mt-2 leading-relaxed line-clamp-3">{{ $s->uraian_tugas }}</p>
                    @endif
                </div>
                <div class="flex items-center gap-2 mt-4 pt-3 border-t border-slate-100">
                    <x-komponen.ui.tombol tipe="button" onclick="editStruktur({{ $s->toJson() }})" varian="secondary" ukuran="sm" ikon="edit" kelas="flex-1">
                        Edit
                    </x-komponen.ui.tombol>
                    <form action="{{ route('admin.akreditasi.struktur_organisasi.hapus', $s) }}" method="POST"
                          onsubmit="return confirm('Hapus anggota ini?')">
                        @csrf @method('DELETE')
                        <x-komponen.ui.tombol tipe="submit" varian="danger" ukuran="sm" ikon="trash" hanyaIkon title="Hapus Anggota" />
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white border border-dashed border-surface-border rounded-lg p-10 text-center text-muted-400">
                <p class="text-sm font-medium">Belum ada data struktur organisasi.</p>
            </div>
        @endforelse
    </div>

    {{-- MODAL TAMBAH --}}
    <dialog id="modal-tambah" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Tambah Anggota Struktur</h3>
            <form action="{{ route('admin.akreditasi.struktur_organisasi.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Nama *</label>
                    <input type="text" name="nama" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Jabatan *</label>
                    <input type="text" name="jabatan" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Uraian Tugas (Butir 46)</label>
                    <textarea name="uraian_tugas" rows="3" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900"></textarea>
                </div>
                <div>
                    @include('komponen.ui.drag-drop-upload', [
                        'name' => 'foto',
                        'label' => 'Foto (Opsional)',
                        'accept' => 'image/*',
                        'height' => 'h-28'
                    ])
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Urutan</label>
                    <input type="number" name="urutan" value="{{ old('urutan', ($data->max('urutan') ?? 0) + 1) }}" min="1" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2.5 rounded-lg hover:bg-ink-700 transition-colors">Simpan</button>
                    <button type="button" onclick="document.getElementById('modal-tambah').close()"
                        class="px-4 py-2.5 border border-surface-border rounded-lg text-xs font-semibold text-muted-600 hover:bg-surface-muted transition-colors">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT --}}
    <dialog id="modal-edit" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Edit Anggota Struktur</h3>
            <form id="form-edit" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Nama *</label>
                    <input type="text" id="edit-nama" name="nama" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Jabatan *</label>
                    <input type="text" id="edit-jabatan" name="jabatan" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Uraian Tugas (Butir 46)</label>
                    <textarea id="edit-uraian" name="uraian_tugas" rows="3" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900"></textarea>
                </div>
                <div>
                    @include('komponen.ui.drag-drop-upload', [
                        'name' => 'foto',
                        'label' => 'Ganti Foto (Opsional)',
                        'accept' => 'image/*',
                        'height' => 'h-28'
                    ])
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Urutan</label>
                    <input type="number" id="edit-urutan" name="urutan" min="1" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-ink-900 text-white text-xs font-bold py-2.5 rounded-lg hover:bg-ink-700 transition-colors">Perbarui</button>
                    <button type="button" onclick="document.getElementById('modal-edit').close()"
                        class="px-4 py-2.5 border border-surface-border rounded-lg text-xs font-semibold text-muted-600 hover:bg-surface-muted transition-colors">Batal</button>
                </div>
            </form>
        </div>
    </dialog>



    <script>
        function editStruktur(data) {
            document.getElementById('form-edit').action = '/admin/akreditasi/struktur-organisasi/' + data.id;
            document.getElementById('edit-nama').value = data.nama || '';
            document.getElementById('edit-jabatan').value = data.jabatan || '';
            document.getElementById('edit-uraian').value = data.uraian_tugas || '';
            document.getElementById('edit-urutan').value = data.urutan || 1;
            document.getElementById('modal-edit').showModal();
        }
    </script>
@endsection
