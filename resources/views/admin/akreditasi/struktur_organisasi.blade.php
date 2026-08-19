@extends('layouts.admin')
@section('judul_halaman', 'Struktur Organisasi')
@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.akreditasi.dashboard') }}" class="hover:text-ink-900">Akreditasi</a>
        <span>/</span><span class="font-medium text-ink-900">Struktur Organisasi</span>
    </nav>
@endsection
@section('konten')
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-serif italic text-ink-900">Struktur Organisasi</h1>
            <p class="text-xs text-muted-600 mt-1">Butir 45 & 46 — Bagan struktur & uraian tugas</p>
        </div>
        <button onclick="document.getElementById('modal-tambah').showModal()"
            class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Anggota</span>
        </button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        @forelse($data as $s)
            <div class="bg-white border border-surface-border rounded-lg p-5 text-center hover:border-surface-border-strong transition-all">
                @if($s->foto_url)
                    <img src="{{ asset('storage/'.$s->foto_url) }}" alt="{{ $s->nama }}"
                         class="w-16 h-16 rounded-full object-cover border-2 border-surface-border mx-auto mb-3">
                @else
                    <div class="w-16 h-16 rounded-full bg-surface-alt flex items-center justify-center mx-auto mb-3">
                        <svg class="w-8 h-8 text-muted-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                @endif
                <div class="text-sm font-bold text-ink-900">{{ $s->nama }}</div>
                <div class="text-xs text-muted-600 mt-0.5">{{ $s->jabatan }}</div>
                @if($s->uraian_tugas)
                    <p class="text-[10px] text-muted-400 mt-2 leading-relaxed line-clamp-3">{{ $s->uraian_tugas }}</p>
                @endif
                <div class="flex gap-2 mt-4">
                    <button onclick="editStruktur({{ $s->toJson() }})"
                        class="btn-action-edit flex-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        <span>Edit</span>
                    </button>
                    <form action="{{ route('admin.akreditasi.struktur_organisasi.hapus', $s) }}" method="POST"
                          class="flex-1" onsubmit="return confirm('Hapus anggota ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-action-delete w-full">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            <span>Hapus</span>
                        </button>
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
    <dialog id="modal-tambah" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-md w-full">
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
                    <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Foto (opsional)</label>
                    <input type="file" name="foto" accept="image/*" class="mt-1 w-full text-xs text-muted-600 file:mr-3 file:py-1.5 file:px-3 file:border file:border-surface-border file:rounded file:text-xs file:font-semibold file:bg-surface-subtle file:text-ink-900">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Urutan</label>
                    <input type="number" name="urutan" value="1" min="1" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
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
    <dialog id="modal-edit" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-md w-full">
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
                    <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Ganti Foto (opsional)</label>
                    <input type="file" name="foto" accept="image/*" class="mt-1 w-full text-xs text-muted-600 file:mr-3 file:py-1.5 file:px-3 file:border file:border-surface-border file:rounded file:text-xs file:font-semibold file:bg-surface-subtle file:text-ink-900">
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

    @if(session('sukses'))
        <div x-data="{ tampil: true }" x-show="tampil" x-init="setTimeout(() => tampil = false, 4000)"
             class="fixed bottom-6 right-6 z-50 bg-ink-900 text-white text-sm font-semibold px-5 py-3 rounded-lg shadow-xl">
            {{ session('sukses') }}
        </div>
    @endif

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
