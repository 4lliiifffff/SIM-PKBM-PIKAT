@extends('layouts.admin')
@section('judul_halaman', 'Mitra Kerjasama')
@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-muted-600">
        <a href="{{ route('admin.akreditasi.dashboard') }}" class="hover:text-ink-900">Akreditasi</a>
        <span>/</span><span class="font-medium text-ink-900">Mitra Kerjasama</span>
    </nav>
@endsection
@section('konten')
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-serif italic text-ink-900">Mitra Kerjasama / MoU</h1>
            <p class="text-xs text-muted-600 mt-1">Butir 47 — Data kemitraan dan dokumen MoU</p>
        </div>
        <button onclick="document.getElementById('modal-tambah').showModal()"
            class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Tambah Mitra</span>
        </button>
    </div>

    <div class="bg-white border border-surface-border rounded-lg overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-surface-subtle border-b border-surface-border">
                <tr>
                    <th class="text-left px-6 py-3 text-[10px] font-bold uppercase tracking-wider text-muted-600">Nama Mitra</th>
                    <th class="text-left px-6 py-3 text-[10px] font-bold uppercase tracking-wider text-muted-600">Jenis</th>
                    <th class="text-left px-6 py-3 text-[10px] font-bold uppercase tracking-wider text-muted-600">Tgl. MoU</th>
                    <th class="text-left px-6 py-3 text-[10px] font-bold uppercase tracking-wider text-muted-600">Berakhir</th>
                    <th class="text-left px-6 py-3 text-[10px] font-bold uppercase tracking-wider text-muted-600">Status</th>
                    <th class="text-left px-6 py-3 text-[10px] font-bold uppercase tracking-wider text-muted-600">MoU</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-alt">
                @forelse($data as $m)
                    @php
                        $warnaBadge = match($m->status) {
                            'aktif'   => 'bg-status-success-bg text-status-success',
                            'berakhir'=> 'bg-status-danger-bg text-status-danger',
                            default   => 'bg-status-warning-bg text-status-warning',
                        };
                    @endphp
                    <tr class="hover:bg-surface-base">
                        <td class="px-6 py-4 font-semibold text-ink-900">{{ $m->nama_mitra }}</td>
                        <td class="px-6 py-4 text-muted-600 text-xs">{{ $m->jenis_kerjasama ?? '—' }}</td>
                        <td class="px-6 py-4 text-muted-600">{{ $m->tanggal_mou?->translatedFormat('d M Y') ?? '—' }}</td>
                        <td class="px-6 py-4 text-muted-600">{{ $m->tanggal_berakhir?->translatedFormat('d M Y') ?? '—' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $warnaBadge }}">{{ ucfirst($m->status) }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @if($m->dokumen_mou_url)
                                <a href="{{ asset('storage/'.$m->dokumen_mou_url) }}" target="_blank"
                                   class="btn-action-download">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    <span>Lihat MoU</span>
                                </a>
                            @else <span class="text-xs text-muted-400">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right flex items-center justify-end gap-2">
                            <button onclick="editMitra({{ $m->toJson() }})"
                                class="btn-action-edit">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                <span>Edit</span>
                            </button>
                            <form action="{{ route('admin.akreditasi.mitra_kerjasama.hapus', $m) }}" method="POST"
                                  onsubmit="return confirm('Hapus mitra ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-action-delete">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-10 text-center text-sm text-muted-400">Belum ada data mitra kerjasama.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- MODAL TAMBAH --}}
    <dialog id="modal-tambah" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-lg w-full">
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Tambah Mitra Kerjasama</h3>
            <form action="{{ route('admin.akreditasi.mitra_kerjasama.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Nama Mitra / Instansi *</label>
                    <input type="text" name="nama_mitra" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Jenis Kerjasama</label>
                        <input type="text" name="jenis_kerjasama" placeholder="akademik, magang, dll." class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Status *</label>
                        <select name="status" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                            <option value="aktif">Aktif</option>
                            <option value="proses">Proses</option>
                            <option value="berakhir">Berakhir</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Tanggal MoU</label>
                        <input type="date" name="tanggal_mou" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Tanggal Berakhir</label>
                        <input type="date" name="tanggal_berakhir" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Upload Dokumen MoU</label>
                    <input type="file" name="dokumen_mou" accept=".pdf,.jpg,.jpeg,.png" class="mt-1 w-full text-xs text-muted-600 file:mr-3 file:py-1.5 file:px-3 file:border file:border-surface-border file:rounded file:text-xs file:font-semibold file:bg-surface-subtle file:text-ink-900">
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
    <dialog id="modal-edit" class="rounded-xl shadow-2xl border border-surface-border p-0 backdrop:bg-black/30 max-w-lg w-full">
        <div class="p-6">
            <h3 class="font-bold text-ink-900 mb-4">Edit Mitra Kerjasama</h3>
            <form id="form-edit" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Nama Mitra / Instansi *</label>
                    <input type="text" id="edit-nama" name="nama_mitra" required class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Jenis Kerjasama</label>
                        <input type="text" id="edit-jenis" name="jenis_kerjasama" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Status *</label>
                        <select id="edit-status" name="status" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                            <option value="aktif">Aktif</option>
                            <option value="proses">Proses</option>
                            <option value="berakhir">Berakhir</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Tanggal MoU</label>
                        <input type="date" id="edit-tanggal-mou" name="tanggal_mou" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Tanggal Berakhir</label>
                        <input type="date" id="edit-tanggal-berakhir" name="tanggal_berakhir" class="mt-1 w-full border border-surface-border rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-ink-900">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-muted-600 uppercase tracking-wider">Ganti Dokumen MoU</label>
                    <input type="file" name="dokumen_mou" accept=".pdf,.jpg,.jpeg,.png" class="mt-1 w-full text-xs text-muted-600 file:mr-3 file:py-1.5 file:px-3 file:border file:border-surface-border file:rounded file:text-xs file:font-semibold file:bg-surface-subtle file:text-ink-900">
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
        function editMitra(data) {
            document.getElementById('form-edit').action = '/admin/akreditasi/mitra-kerjasama/' + data.id;
            document.getElementById('edit-nama').value = data.nama_mitra || '';
            document.getElementById('edit-jenis').value = data.jenis_kerjasama || '';
            document.getElementById('edit-status').value = data.status || 'aktif';
            document.getElementById('edit-tanggal-mou').value = data.tanggal_mou ? data.tanggal_mou.substring(0, 10) : '';
            document.getElementById('edit-tanggal-berakhir').value = data.tanggal_berakhir ? data.tanggal_berakhir.substring(0, 10) : '';
            document.getElementById('modal-edit').showModal();
        }
    </script>
@endsection
