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
            <p class="text-xs text-muted-600 mt-1">Butir 32 & 33 - Keberadaan & SK pembentukan forum</p>
        </div>
        <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-tambah').showModal()" varian="primary" ukuran="sm" ikon="plus" label="Tambah Forum" />
    </div>

    <div class="bg-white border border-surface-border rounded-xl overflow-hidden shadow-xs">
        {{-- TAMPILAN DESKTOP (TABEL) --}}
        <div class="hidden md:block overflow-x-auto">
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
                            <td class="px-6 py-4 text-muted-600">{{ $f->tanggal_pembentukan?->translatedFormat('d M Y') ?? '-' }}</td>
                            <td class="px-6 py-4 text-muted-600">{{ $f->anggota ? count($f->anggota) . ' orang' : '-' }}</td>
                            <td class="px-6 py-4">
                                @if($f->dokumen_sk_url)
                                    <x-komponen.ui.tombol tautan="{{ asset('storage/'.$f->dokumen_sk_url) }}" target="_blank" varian="action-download" ukuran="xs" ikon="download" label="Lihat SK" />
                                @else
                                    <span class="text-xs text-muted-400">Belum ada</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right flex items-center justify-end gap-2">
                                <x-komponen.ui.tombol tipe="button" onclick="editForum({{ $f->toJson() }})" varian="action-edit" ukuran="xs" ikon="edit" label="Edit" />
                                <form action="{{ route('admin.akreditasi.forum_masyarakat.hapus', $f) }}" method="POST"
                                      onsubmit="return confirm('Hapus forum ini?')">
                                    @csrf @method('DELETE')
                                    <x-komponen.ui.tombol tipe="submit" varian="action-delete" ukuran="xs" ikon="trash" label="Hapus" />
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-10 text-center text-sm text-muted-400">Belum ada data forum masyarakat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- TAMPILAN MOBILE (CARD VIEW) --}}
        <div class="block md:hidden divide-y divide-surface-border">
            @forelse($data as $f)
                <div class="p-4 space-y-3 bg-white hover:bg-slate-50/60 transition-colors">
                    <div class="flex items-start justify-between gap-2">
                        <h4 class="font-bold text-sm text-ink-900">{{ $f->nama_forum }}</h4>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200 shrink-0">
                            {{ $f->anggota ? count($f->anggota) . ' Anggota' : 'Belum Ada Anggota' }}
                        </span>
                    </div>

                    <div class="text-xs py-2 px-3 bg-surface-base rounded-xl border border-surface-border flex items-center justify-between">
                        <span class="text-[10px] font-bold uppercase text-muted-400">Tgl Pembentukan</span>
                        <span class="font-medium text-slate-700">{{ $f->tanggal_pembentukan?->translatedFormat('d M Y') ?? '-' }}</span>
                    </div>

                    <div class="flex items-center gap-2 pt-1">
                        @if($f->dokumen_sk_url)
                            <a href="{{ asset('storage/'.$f->dokumen_sk_url) }}" target="_blank"
                               class="flex-1 min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition-colors">
                                <x-komponen.ikon nama="download" kelas="w-4 h-4 text-slate-600" />
                                <span>Unduh SK</span>
                            </a>
                        @endif
                        <button type="button" onclick="editForum({{ $f->toJson() }})"
                                class="flex-1 min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-sky-50 text-sky-700 hover:bg-sky-100 rounded-xl text-xs font-bold border border-sky-200 transition-colors">
                            <x-komponen.ikon nama="edit" kelas="w-4 h-4" />
                            <span>Edit</span>
                        </button>
                        <form action="{{ route('admin.akreditasi.forum_masyarakat.hapus', $f) }}" method="POST"
                              onsubmit="return confirm('Hapus forum ini?')" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" 
                                    class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center px-3 py-2 bg-rose-50 text-rose-700 hover:bg-rose-100 rounded-xl text-xs font-bold border border-rose-200 transition-colors">
                                <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-sm text-muted-400 font-medium">Belum ada data forum masyarakat.</div>
            @endforelse
        </div>
    </div>

    {{-- MODAL TAMBAH --}}
    <dialog id="modal-tambah" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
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
                    @include('komponen.ui.drag-drop-upload', [
                        'name' => 'dokumen_sk',
                        'label' => 'Upload SK Pembentukan (PDF)',
                        'accept' => '.pdf,.jpg,.jpeg,.png',
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-tambah').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Simpan" />
                </div>
            </form>
        </div>
    </dialog>

    {{-- MODAL EDIT --}}
    <dialog id="modal-edit" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-md bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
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
                    @include('komponen.ui.drag-drop-upload', [
                        'name' => 'dokumen_sk',
                        'label' => 'Ganti Dokumen SK (PDF)',
                        'accept' => '.pdf,.jpg,.jpeg,.png',
                        'height' => 'h-24'
                    ])
                </div>
                <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-2 pt-3 border-t border-slate-100 mt-4">
                    <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-edit').close()" varian="ghost" ukuran="sm" label="Batal" />
                    <x-komponen.ui.tombol tipe="submit" varian="primary" ukuran="sm" ikon="check" label="Perbarui" />
                </div>
            </form>
        </div>
    </dialog>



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
