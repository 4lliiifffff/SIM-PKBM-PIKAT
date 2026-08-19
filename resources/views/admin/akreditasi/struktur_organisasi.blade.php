@extends('layouts.admin')
@section('judul_halaman', 'Struktur Organisasi')
@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('admin.akreditasi.dashboard') }}" class="hover:text-[#111111]">Akreditasi</a>
        <span>/</span><span class="font-medium text-[#111111]">Struktur Organisasi</span>
    </nav>
@endsection
@section('konten')
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-serif italic text-[#111111]">Struktur Organisasi</h1>
            <p class="text-xs text-[#787774] mt-1">Butir 45 & 46 — Bagan struktur & uraian tugas</p>
        </div>
        <button onclick="document.getElementById('modal-tambah').showModal()"
            class="inline-flex items-center gap-2 px-4 py-2 bg-[#111111] text-white text-xs font-bold rounded-lg hover:bg-[#333333] transition-colors">
            + Tambah Anggota
        </button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        @forelse($data as $s)
            <div class="bg-white border border-[#EAEAEA] rounded-lg p-5 text-center hover:border-[#D5D5D5] transition-all">
                @if($s->foto_url)
                    <img src="{{ asset('storage/'.$s->foto_url) }}" alt="{{ $s->nama }}"
                         class="w-16 h-16 rounded-full object-cover border-2 border-[#EAEAEA] mx-auto mb-3">
                @else
                    <div class="w-16 h-16 rounded-full bg-[#F1F1F0] flex items-center justify-center mx-auto mb-3">
                        <svg class="w-8 h-8 text-[#A09F9C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                @endif
                <div class="text-sm font-bold text-[#111111]">{{ $s->nama }}</div>
                <div class="text-xs text-[#787774] mt-0.5">{{ $s->jabatan }}</div>
                @if($s->uraian_tugas)
                    <p class="text-[10px] text-[#A09F9C] mt-2 leading-relaxed line-clamp-3">{{ $s->uraian_tugas }}</p>
                @endif
                <div class="flex gap-2 mt-4">
                    <button onclick="editStruktur({{ $s->toJson() }})"
                        class="flex-1 text-[10px] font-bold text-[#787774] border border-[#EAEAEA] rounded-lg py-1.5 hover:bg-[#F5F5F4] hover:text-[#111111] transition-colors">
                        Edit
                    </button>
                    <form action="{{ route('admin.akreditasi.struktur_organisasi.hapus', $s) }}" method="POST"
                          class="flex-1" onsubmit="return confirm('Hapus anggota ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full text-[10px] font-bold text-[#C0392B] border border-[#FECACA] rounded-lg py-1.5 hover:bg-[#FEE2E2] transition-colors">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white border border-dashed border-[#EAEAEA] rounded-lg p-10 text-center text-[#A09F9C]">
                <p class="text-sm font-medium">Belum ada data struktur organisasi.</p>
            </div>
        @endforelse
    </div>

    {{-- MODAL TAMBAH --}}
    <dialog id="modal-tambah" class="rounded-xl shadow-2xl border border-[#EAEAEA] p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-[#111111] mb-4">Tambah Anggota Struktur</h3>
            <form action="{{ route('admin.akreditasi.struktur_organisasi.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Nama *</label>
                    <input type="text" name="nama" required class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Jabatan *</label>
                    <input type="text" name="jabatan" required class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Uraian Tugas (Butir 46)</label>
                    <textarea name="uraian_tugas" rows="3" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]"></textarea>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Foto (opsional)</label>
                    <input type="file" name="foto" accept="image/*" class="mt-1 w-full text-xs text-[#787774] file:mr-3 file:py-1.5 file:px-3 file:border file:border-[#EAEAEA] file:rounded file:text-xs file:font-semibold file:bg-[#F9F9F8] file:text-[#111111]">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Urutan</label>
                    <input type="number" name="urutan" value="1" min="1" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-[#111111] text-white text-xs font-bold py-2.5 rounded-lg hover:bg-[#333333] transition-colors">Simpan</button>
                    <button type="button" onclick="document.getElementById('modal-tambah').close()"
                        class="px-4 py-2.5 border border-[#EAEAEA] rounded-lg text-xs font-semibold text-[#787774] hover:bg-[#F5F5F4] transition-colors">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT --}}
    <dialog id="modal-edit" class="rounded-xl shadow-2xl border border-[#EAEAEA] p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-[#111111] mb-4">Edit Anggota Struktur</h3>
            <form id="form-edit" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Nama *</label>
                    <input type="text" id="edit-nama" name="nama" required class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Jabatan *</label>
                    <input type="text" id="edit-jabatan" name="jabatan" required class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Uraian Tugas (Butir 46)</label>
                    <textarea id="edit-uraian" name="uraian_tugas" rows="3" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]"></textarea>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Ganti Foto (opsional)</label>
                    <input type="file" name="foto" accept="image/*" class="mt-1 w-full text-xs text-[#787774] file:mr-3 file:py-1.5 file:px-3 file:border file:border-[#EAEAEA] file:rounded file:text-xs file:font-semibold file:bg-[#F9F9F8] file:text-[#111111]">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Urutan</label>
                    <input type="number" id="edit-urutan" name="urutan" min="1" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="submit" class="flex-1 bg-[#111111] text-white text-xs font-bold py-2.5 rounded-lg hover:bg-[#333333] transition-colors">Perbarui</button>
                    <button type="button" onclick="document.getElementById('modal-edit').close()"
                        class="px-4 py-2.5 border border-[#EAEAEA] rounded-lg text-xs font-semibold text-[#787774] hover:bg-[#F5F5F4] transition-colors">Batal</button>
                </div>
            </form>
        </div>
    </dialog>

    @if(session('sukses'))
        <div x-data="{ tampil: true }" x-show="tampil" x-init="setTimeout(() => tampil = false, 4000)"
             class="fixed bottom-6 right-6 z-50 bg-[#111111] text-white text-sm font-semibold px-5 py-3 rounded-lg shadow-xl">
            ✓ {{ session('sukses') }}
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
