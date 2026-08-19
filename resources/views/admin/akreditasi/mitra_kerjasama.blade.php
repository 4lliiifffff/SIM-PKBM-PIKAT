@extends('layouts.admin')
@section('judul_halaman', 'Mitra Kerjasama')
@section('breadcrumb')
    <nav class="flex items-center gap-1.5 text-sm text-[#787774]">
        <a href="{{ route('admin.akreditasi.dashboard') }}" class="hover:text-[#111111]">Akreditasi</a>
        <span>/</span><span class="font-medium text-[#111111]">Mitra Kerjasama</span>
    </nav>
@endsection
@section('konten')
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-serif italic text-[#111111]">Mitra Kerjasama / MoU</h1>
            <p class="text-xs text-[#787774] mt-1">Butir 47 — Data kemitraan dan dokumen MoU</p>
        </div>
        <button onclick="document.getElementById('modal-tambah').showModal()"
            class="inline-flex items-center gap-2 px-4 py-2 bg-[#111111] text-white text-xs font-bold rounded-lg hover:bg-[#333333] transition-colors">
            + Tambah Mitra
        </button>
    </div>

    <div class="bg-white border border-[#EAEAEA] rounded-lg overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-[#F9F9F8] border-b border-[#EAEAEA]">
                <tr>
                    <th class="text-left px-6 py-3 text-[10px] font-bold uppercase tracking-wider text-[#787774]">Nama Mitra</th>
                    <th class="text-left px-6 py-3 text-[10px] font-bold uppercase tracking-wider text-[#787774]">Jenis</th>
                    <th class="text-left px-6 py-3 text-[10px] font-bold uppercase tracking-wider text-[#787774]">Tgl. MoU</th>
                    <th class="text-left px-6 py-3 text-[10px] font-bold uppercase tracking-wider text-[#787774]">Berakhir</th>
                    <th class="text-left px-6 py-3 text-[10px] font-bold uppercase tracking-wider text-[#787774]">Status</th>
                    <th class="text-left px-6 py-3 text-[10px] font-bold uppercase tracking-wider text-[#787774]">MoU</th>
                    <th class="px-6 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#F1F1F0]">
                @forelse($data as $m)
                    @php
                        $warnaBadge = match($m->status) {
                            'aktif'   => 'bg-[#EDF3EC] text-[#346538]',
                            'berakhir'=> 'bg-[#FEE2E2] text-[#C0392B]',
                            default   => 'bg-[#FBF3DB] text-[#956400]',
                        };
                    @endphp
                    <tr class="hover:bg-[#FBFBFA]">
                        <td class="px-6 py-4 font-semibold text-[#111111]">{{ $m->nama_mitra }}</td>
                        <td class="px-6 py-4 text-[#787774] text-xs">{{ $m->jenis_kerjasama ?? '—' }}</td>
                        <td class="px-6 py-4 text-[#787774]">{{ $m->tanggal_mou?->format('d M Y') ?? '—' }}</td>
                        <td class="px-6 py-4 text-[#787774]">{{ $m->tanggal_berakhir?->format('d M Y') ?? '—' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $warnaBadge }}">{{ ucfirst($m->status) }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @if($m->dokumen_mou_url)
                                <a href="{{ asset('storage/'.$m->dokumen_mou_url) }}" target="_blank"
                                   class="text-xs font-semibold text-[#1F6C9F] hover:underline">Lihat MoU</a>
                            @else <span class="text-xs text-[#A09F9C]">—</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right flex items-center justify-end gap-3">
                            <button onclick="editMitra({{ $m->toJson() }})"
                                class="text-xs font-bold text-[#787774] hover:text-[#111111] hover:underline">
                                Edit
                            </button>
                            <form action="{{ route('admin.akreditasi.mitra_kerjasama.hapus', $m) }}" method="POST"
                                  onsubmit="return confirm('Hapus mitra ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-[#C0392B] hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-10 text-center text-sm text-[#A09F9C]">Belum ada data mitra kerjasama.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- MODAL TAMBAH --}}
    <dialog id="modal-tambah" class="rounded-xl shadow-2xl border border-[#EAEAEA] p-0 backdrop:bg-black/30 max-w-lg w-full">
        <div class="p-6">
            <h3 class="font-bold text-[#111111] mb-4">Tambah Mitra Kerjasama</h3>
            <form action="{{ route('admin.akreditasi.mitra_kerjasama.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Nama Mitra / Instansi *</label>
                    <input type="text" name="nama_mitra" required class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Jenis Kerjasama</label>
                        <input type="text" name="jenis_kerjasama" placeholder="akademik, magang, dll." class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Status *</label>
                        <select name="status" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                            <option value="aktif">Aktif</option>
                            <option value="proses">Proses</option>
                            <option value="berakhir">Berakhir</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Tanggal MoU</label>
                        <input type="date" name="tanggal_mou" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Tanggal Berakhir</label>
                        <input type="date" name="tanggal_berakhir" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Upload Dokumen MoU</label>
                    <input type="file" name="dokumen_mou" accept=".pdf,.jpg,.jpeg,.png" class="mt-1 w-full text-xs text-[#787774] file:mr-3 file:py-1.5 file:px-3 file:border file:border-[#EAEAEA] file:rounded file:text-xs file:font-semibold file:bg-[#F9F9F8] file:text-[#111111]">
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
    <dialog id="modal-edit" class="rounded-xl shadow-2xl border border-[#EAEAEA] p-0 backdrop:bg-black/30 max-w-lg w-full">
        <div class="p-6">
            <h3 class="font-bold text-[#111111] mb-4">Edit Mitra Kerjasama</h3>
            <form id="form-edit" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf @method('PUT')
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Nama Mitra / Instansi *</label>
                    <input type="text" id="edit-nama" name="nama_mitra" required class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Jenis Kerjasama</label>
                        <input type="text" id="edit-jenis" name="jenis_kerjasama" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Status *</label>
                        <select id="edit-status" name="status" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                            <option value="aktif">Aktif</option>
                            <option value="proses">Proses</option>
                            <option value="berakhir">Berakhir</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Tanggal MoU</label>
                        <input type="date" id="edit-tanggal-mou" name="tanggal_mou" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Tanggal Berakhir</label>
                        <input type="date" id="edit-tanggal-berakhir" name="tanggal_berakhir" class="mt-1 w-full border border-[#EAEAEA] rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-[#111111]">
                    </div>
                </div>
                <div>
                    <label class="text-[10px] font-bold text-[#787774] uppercase tracking-wider">Ganti Dokumen MoU</label>
                    <input type="file" name="dokumen_mou" accept=".pdf,.jpg,.jpeg,.png" class="mt-1 w-full text-xs text-[#787774] file:mr-3 file:py-1.5 file:px-3 file:border file:border-[#EAEAEA] file:rounded file:text-xs file:font-semibold file:bg-[#F9F9F8] file:text-[#111111]">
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
