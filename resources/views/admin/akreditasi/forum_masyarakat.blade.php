@extends('layouts.admin')
@section('judul_halaman', 'Forum Masyarakat')
@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('admin.akreditasi.dashboard') }}" class="hover:text-[#111111]">Akreditasi</a>
        <span>/</span><span class="font-medium text-[#111111]">Forum Masyarakat</span>
    </nav>
@endsection
@section('konten')
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-serif italic text-[#111111]">Forum Masyarakat</h1>
            <p class="text-xs text-[#787774] mt-1">Butir 32 & 33 — Keberadaan & SK pembentukan forum</p>
        </div>
        <button onclick="document.getElementById('modal-tambah').showModal()"
            class="inline-flex items-center gap-2 px-4 py-2 bg-[#111111] text-white text-xs font-bold rounded-lg hover:bg-[#333333] transition-colors">
            + Tambah Forum
        </button>
    </div>

    <div class="bg-white border border-[#EAEAEA] rounded-lg overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-[#F9F9F8] border-b border-[#EAEAEA]">
                <tr>
                    <th class="text-left px-6 py-3 text-[10px] font-bold uppercase tracking-wider text-[#787774]">Nama Forum</th>
                    <th class="text-left px-6 py-3 text-[10px] font-bold uppercase tracking-wider text-[#787774]">Tgl. Pembentukan</th>
                    <th class="text-left px-6 py-3 text-[10px] font-bold uppercase tracking-wider text-[#787774]">Anggota</th>
                    <th class="text-left px-6 py-3 text-[10px] font-bold uppercase tracking-wider text-[#787774]">Dok. SK</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F1F1F0]">
                @forelse($data as $f)
                    <tr class="hover:bg-[#FBFBFA]">
                        <td class="px-6 py-4 font-semibold text-[#111111]">{{ $f->nama_forum }}</td>
                        <td class="px-6 py-4 text-[#787774]">{{ $f->tanggal_pembentukan?->format('d M Y') ?? '—' }}</td>
                        <td class="px-6 py-4 text-[#787774]">{{ $f->anggota ? count($f->anggota) . ' orang' : '—' }}</td>
                        <td class="px-6 py-4">
                            @if($f->dokumen_sk_url)
                                <a href="{{ asset('storage/'.$f->dokumen_sk_url) }}" target="_blank"
                                   class="text-xs font-semibold text-[#1F6C9F] hover:underline">Lihat SK</a>
                            @else
                                <span class="text-xs text-[#A09F9C]">Belum ada</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right flex items-center justify-end gap-3">
                            <button onclick="editForum({{ $f->toJson() }})"
                                class="text-xs font-bold text-[#787774] hover:text-[#111111] hover:underline">
                                Edit
                            </button>
                            <form action="{{ route('admin.akreditasi.forum_masyarakat.hapus', $f) }}" method="POST"
                                  onsubmit="return confirm('Hapus forum ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-[#C0392B] hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-10 text-center text-sm text-[#A09F9C]">Belum ada data forum masyarakat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- MODAL TAMBAH --}}
    <dialog id="modal-tambah" class="rounded-xl shadow-2xl border border-[#EAEAEA] p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-[#111111] mb-4">Tambah Forum Masyarakat</h3>
            <form action="{{ route('admin.akreditasi.forum_masyarakat.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Nama Forum *</label>
                    <input type="text" name="nama_forum" required class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]"
                           placeholder="Contoh: Forum Warga Desa Maju">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Tanggal Pembentukan</label>
                    <input type="date" name="tanggal_pembentukan" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Keterangan</label>
                    <textarea name="keterangan" rows="2" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]"></textarea>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Upload SK Pembentukan (PDF)</label>
                    <input type="file" name="dokumen_sk" accept=".pdf,.jpg,.jpeg,.png" class="mt-1 w-full text-xs text-[#787774] file:mr-3 file:py-1.5 file:px-3 file:border file:border-[#EAEAEA] file:rounded file:text-xs file:font-semibold file:bg-[#F9F9F8] file:text-[#111111]">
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
            <h3 class="font-bold text-[#111111] mb-4">Edit Forum Masyarakat</h3>
            <form id="form-edit" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Nama Forum *</label>
                    <input type="text" id="edit-nama" name="nama_forum" required class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Tanggal Pembentukan</label>
                    <input type="date" id="edit-tanggal" name="tanggal_pembentukan" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Keterangan</label>
                    <textarea id="edit-keterangan" name="keterangan" rows="2" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]"></textarea>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Ganti Dokumen SK (PDF)</label>
                    <input type="file" name="dokumen_sk" accept=".pdf,.jpg,.jpeg,.png" class="mt-1 w-full text-xs text-[#787774] file:mr-3 file:py-1.5 file:px-3 file:border file:border-[#EAEAEA] file:rounded file:text-xs file:font-semibold file:bg-[#F9F9F8] file:text-[#111111]">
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
        function editForum(data) {
            document.getElementById('form-edit').action = '/admin/akreditasi/forum-masyarakat/' + data.id;
            document.getElementById('edit-nama').value = data.nama_forum || '';
            document.getElementById('edit-tanggal').value = data.tanggal_pembentukan ? data.tanggal_pembentukan.substring(0, 10) : '';
            document.getElementById('edit-keterangan').value = data.keterangan || '';
            document.getElementById('modal-edit').showModal();
        }
    </script>
@endsection
