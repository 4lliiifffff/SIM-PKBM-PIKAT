@extends('layouts.admin')
@section('judul_halaman', 'Forum Masyarakat')
@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.akreditasi.dashboard') }}" class="hover:text-ink-900">Akreditasi</a>
        <span>/</span><span class="font-medium text-ink-900">Forum Masyarakat</span>
    </nav>
@endsection
@section('konten')
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-serif italic text-ink-900">Forum Masyarakat</h1>
            <p class="text-xs text-muted-600 mt-1">Butir 32 & 33 — Keberadaan & SK pembentukan forum</p>
        </div>
        <button onclick="document.getElementById('modal-tambah').showModal()"
            class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Forum</span>
        </button>
    </div>

    <div class="bg-white border border-surface-border rounded-lg overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-surface-subtle border-b border-surface-border">
                <tr>
                    <th class="text-left px-6 py-3 text-[10px] font-bold uppercase tracking-wider text-muted-600">Nama Forum</th>
                    <th class="text-left px-6 py-3 text-[10px] font-bold uppercase tracking-wider text-muted-600">Tgl. Pembentukan</th>
                    <th class="text-left px-6 py-3 text-[10px] font-bold uppercase tracking-wider text-muted-600">Anggota</th>
                    <th class="text-left px-6 py-3 text-[10px] font-bold uppercase tracking-wider text-muted-600">Dok. SK</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-alt">
                @forelse($data as $f)
                    <tr class="hover:bg-surface-base">
                        <td class="px-6 py-4 font-semibold text-ink-900">{{ $f->nama_forum }}</td>
                        <td class="px-6 py-4 text-muted-600">{{ $f->tanggal_pembentukan?->translatedFormat('d M Y') ?? '—' }}</td>
                        <td class="px-6 py-4 text-muted-600">{{ $f->anggota ? count($f->anggota) . ' orang' : '—' }}</td>
                        <td class="px-6 py-4">
                            @if($f->dokumen_sk_url)
                                <a href="{{ asset('storage/'.$f->dokumen_sk_url) }}" target="_blank"
                                   class="btn-action-download">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    <span>Lihat SK</span>
                                </a>
                            @else
                                <span class="text-xs text-muted-400">Belum ada</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right flex items-center justify-end gap-2">
                            <button onclick="editForum({{ $f->toJson() }})"
                                class="btn-action-edit">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                <span>Edit</span>
                            </button>
                            <form action="{{ route('admin.akreditasi.forum_masyarakat.hapus', $f) }}" method="POST"
                                  onsubmit="return confirm('Hapus forum ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-action-delete">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-10 text-center text-sm text-muted-400">Belum ada data forum masyarakat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- MODAL TAMBAH --}}
    <dialog id="modal-tambah" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-md w-full">
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Tambah Forum Masyarakat</h3>
            <form action="{{ route('admin.akreditasi.forum_masyarakat.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Nama Forum *</label>
                    <input type="text" name="nama_forum" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900"
                           placeholder="Contoh: Forum Warga Desa Maju">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Tanggal Pembentukan</label>
                    <input type="date" name="tanggal_pembentukan" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Keterangan</label>
                    <textarea name="keterangan" rows="2" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900"></textarea>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Upload SK Pembentukan (PDF)</label>
                    <input type="file" name="dokumen_sk" accept=".pdf,.jpg,.jpeg,.png" class="mt-1 w-full text-xs text-muted-600 file:mr-3 file:py-1.5 file:px-3 file:border file:border-surface-border file:rounded file:text-xs file:font-semibold file:bg-surface-subtle file:text-ink-900">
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
            <h3 class="font-bold text-ink-900 mb-4">Edit Forum Masyarakat</h3>
            <form id="form-edit" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Nama Forum *</label>
                    <input type="text" id="edit-nama" name="nama_forum" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Tanggal Pembentukan</label>
                    <input type="date" id="edit-tanggal" name="tanggal_pembentukan" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Keterangan</label>
                    <textarea id="edit-keterangan" name="keterangan" rows="2" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900"></textarea>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Ganti Dokumen SK (PDF)</label>
                    <input type="file" name="dokumen_sk" accept=".pdf,.jpg,.jpeg,.png" class="mt-1 w-full text-xs text-muted-600 file:mr-3 file:py-1.5 file:px-3 file:border file:border-surface-border file:rounded file:text-xs file:font-semibold file:bg-surface-subtle file:text-ink-900">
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
        function editForum(data) {
            document.getElementById('form-edit').action = '/admin/akreditasi/forum-masyarakat/' + data.id;
            document.getElementById('edit-nama').value = data.nama_forum || '';
            document.getElementById('edit-tanggal').value = data.tanggal_pembentukan ? data.tanggal_pembentukan.substring(0, 10) : '';
            document.getElementById('edit-keterangan').value = data.keterangan || '';
            document.getElementById('modal-edit').showModal();
        }
    </script>
@endsection
