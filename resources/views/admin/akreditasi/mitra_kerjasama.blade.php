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
            <p class="text-xs text-muted-600 mt-1">Butir 47 - Data kemitraan dan dokumen MoU</p>
        </div>
        <x-komponen.ui.tombol tipe="button" onclick="document.getElementById('modal-tambah').showModal()" varian="primary" ukuran="sm" ikon="plus" label="Tambah Mitra" />
    </div>

    <div class="bg-white border border-surface-border rounded-xl overflow-hidden shadow-xs">
        {{-- TAMPILAN DESKTOP (TABEL) --}}
        <div class="hidden md:block overflow-x-auto">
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
                            <td class="px-6 py-4 text-muted-600 text-xs">{{ $m->jenis_kerjasama ?? '-' }}</td>
                            <td class="px-6 py-4 text-muted-600">{{ $m->tanggal_mou?->translatedFormat('d M Y') ?? '-' }}</td>
                            <td class="px-6 py-4 text-muted-600">{{ $m->tanggal_berakhir?->translatedFormat('d M Y') ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $warnaBadge }}">{{ ucfirst($m->status) }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @if($m->dokumen_mou_url)
                                    <x-komponen.ui.tombol tautan="{{ asset('storage/'.$m->dokumen_mou_url) }}" target="_blank" varian="action-download" ukuran="xs" ikon="download" label="Lihat MoU" />
                                @else <span class="text-xs text-muted-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right flex items-center justify-end gap-2">
                                <x-komponen.ui.tombol tipe="button" onclick="editMitra({{ $m->toJson() }})" varian="action-edit" ukuran="xs" ikon="edit" label="Edit" />
                                <form action="{{ route('admin.akreditasi.mitra_kerjasama.hapus', $m) }}" method="POST"
                                      onsubmit="return confirm('Hapus mitra ini?')">
                                    @csrf @method('DELETE')
                                    <x-komponen.ui.tombol tipe="submit" varian="action-delete" ukuran="xs" ikon="trash" label="Hapus" />
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-6 py-10 text-center text-sm text-muted-400">Belum ada data mitra kerjasama.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- TAMPILAN MOBILE (CARD VIEW) --}}
        <div class="block md:hidden divide-y divide-surface-border">
            @forelse($data as $m)
                @php
                    $warnaBadge = match($m->status) {
                        'aktif'   => 'bg-status-success-bg text-status-success',
                        'berakhir'=> 'bg-status-danger-bg text-status-danger',
                        default   => 'bg-status-warning-bg text-status-warning',
                    };
                @endphp
                <div class="p-4 space-y-3 bg-white hover:bg-slate-50/60 transition-colors">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <h4 class="font-bold text-sm text-ink-900">{{ $m->nama_mitra }}</h4>
                            <span class="text-[11px] text-muted-500">{{ $m->jenis_kerjasama ?? 'Kemitraan Umum' }}</span>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $warnaBadge }} shrink-0">
                            {{ ucfirst($m->status) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-2 text-xs py-2 px-3 bg-surface-base rounded-xl border border-surface-border">
                        <div>
                            <span class="text-[10px] font-bold uppercase text-muted-400 block">Tgl MoU</span>
                            <span class="font-semibold text-slate-700">{{ $m->tanggal_mou?->translatedFormat('d M Y') ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase text-muted-400 block">Berakhir</span>
                            <span class="font-semibold text-slate-700">{{ $m->tanggal_berakhir?->translatedFormat('d M Y') ?? '-' }}</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 pt-1">
                        @if($m->dokumen_mou_url)
                            <a href="{{ asset('storage/'.$m->dokumen_mou_url) }}" target="_blank"
                               class="flex-1 min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition-colors">
                                <x-komponen.ikon nama="download" kelas="w-4 h-4 text-slate-600" />
                                <span>Unduh MoU</span>
                            </a>
                        @endif
                        <button type="button" onclick="editMitra({{ $m->toJson() }})"
                                class="flex-1 min-h-[44px] inline-flex items-center justify-center gap-1.5 px-3 py-2 bg-sky-50 text-sky-700 hover:bg-sky-100 rounded-xl text-xs font-bold border border-sky-200 transition-colors">
                            <x-komponen.ikon nama="edit" kelas="w-4 h-4" />
                            <span>Edit</span>
                        </button>
                        <form action="{{ route('admin.akreditasi.mitra_kerjasama.hapus', $m) }}" method="POST"
                              onsubmit="return confirm('Hapus mitra ini?')" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" 
                                    class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center px-3 py-2 bg-rose-50 text-rose-700 hover:bg-rose-100 rounded-xl text-xs font-bold border border-rose-200 transition-colors">
                                <x-komponen.ikon nama="trash" kelas="w-4 h-4" />
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-6 text-center text-sm text-muted-400 font-medium">Belum ada data mitra kerjasama.</div>
            @endforelse
        </div>
    </div>

    {{-- MODAL TAMBAH --}}
    <dialog id="modal-tambah" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-lg bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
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
                    @include('komponen.ui.drag-drop-upload', [
                        'name' => 'dokumen_mou',
                        'label' => 'Upload Dokumen MoU',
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
    <dialog id="modal-edit" onclick="if (event.target === this) this.close()" class="modal-sheet-mobile p-0 w-full max-w-full sm:max-w-lg bg-white shadow-2xl backdrop:bg-black/60 border-t sm:border border-slate-200 m-0 mt-auto sm:m-auto rounded-t-[28px] sm:rounded-3xl max-h-[92vh] sm:max-h-[88vh] overflow-y-auto overflow-x-hidden">
        <div class="block sm:hidden pt-3 pb-1 shrink-0 bg-slate-50 border-b border-slate-100/60 rounded-t-[28px]"><div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto"></div></div>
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
                    @include('komponen.ui.drag-drop-upload', [
                        'name' => 'dokumen_mou',
                        'label' => 'Ganti Dokumen MoU',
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
