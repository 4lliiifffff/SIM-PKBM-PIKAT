@extends('layouts.auth')
@section('judul', 'Pemulihan Kata Sandi Akun')

@section('konten-auth')
<div x-data="{
    nama: '',
    peran: 'Murid',
    identitas: '',
    nomorWa: '{{ $nomorWaAdmin }}',
    namaLembaga: '{{ $namaLembaga }}',

    get pesanFormatted() {
        let n = this.nama.trim() || '[Nama Lengkap]';
        let p = this.peran;
        let id = this.identitas.trim() || '[Username / NISN / Email]';
        let tgl = new Intl.DateTimeFormat('id-ID', { dateStyle: 'long' }).format(new Date());

        return `Halo Admin SIMPIKAT ${this.namaLembaga},\n\n` +
               `Saya ingin mengajukan permohonan reset kata sandi akun SIMPIKAT saya dengan rincian sebagai berikut:\n\n` +
               `• Nama Lengkap: ${n}\n` +
               `• Peran Akun: ${p}\n` +
               `• Username / NISN / Email: ${id}\n` +
               `• Tanggal Pengajuan: ${tgl}\n\n` +
               `Mohon bantuan untuk proses verifikasi identitas resmi dan pengaturan kata sandi sementara akun saya. Terima kasih.`;
    },

    get linkWa() {
        return 'https://api.whatsapp.com/send?phone=' + this.nomorWa + '&text=' + encodeURIComponent(this.pesanFormatted);
    }
}">

    {{-- Header --}}
    <div class="mb-5 text-center">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-200/80 mb-3 shadow-xs">
            <x-komponen.ikon nama="lock" kelas="w-6 h-6" />
        </div>
        <h1 style="font-size:1.5rem; font-weight:700; color:var(--text-primary); letter-spacing:-0.02em; margin-bottom:0.375rem;">
            Pemulihan Kata Sandi Akun
        </h1>
        <p style="font-size:0.8125rem; color:var(--text-secondary); line-height:1.5; max-width:24rem; margin:0 auto;">
            Demi menjaga keamanan akun dan privasi data siswa, pemulihan kata sandi dilakukan melalui verifikasi identitas resmi oleh Admin Satuan Pendidikan via WhatsApp.
        </p>
    </div>

    @if(session('info'))
        <div class="p-3.5 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 text-xs flex items-start gap-2.5 mb-5 shadow-xs">
            <div class="p-1 rounded-lg bg-blue-100 text-blue-700 shrink-0 mt-0.5">
                <x-komponen.ikon nama="info" kelas="w-3.5 h-3.5" />
            </div>
            <p class="font-medium leading-relaxed">{{ session('info') }}</p>
        </div>
    @endif

    {{-- Form Bantuan Pengisian Identitas (Otomatis Menyesuaikan Pesan WhatsApp) --}}
    <div class="bg-surface-base p-4 rounded-2xl border border-surface-border mb-5">
        <p class="text-xs font-bold text-ink-900 mb-3 flex items-center gap-1.5">
            <x-komponen.ikon nama="edit" kelas="w-4 h-4 text-emerald-600" />
            <span>Isi Data Akun untuk Format Pesan Otomatis</span>
        </p>

        <div class="space-y-3">
            {{-- Nama Lengkap --}}
            <div>
                <label for="nama_pemohon" class="block text-[11px] font-semibold text-slate-700 mb-1">
                    Nama Lengkap Pemohon
                </label>
                <input type="text"
                       id="nama_pemohon"
                       x-model="nama"
                       placeholder="Contoh: Budi Santoso"
                       class="w-full px-3 py-2 text-xs rounded-xl border border-surface-border bg-white text-ink-900 focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">
            </div>

            {{-- Peran Akun --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-1.5">
                <template x-for="item in ['Murid', 'Orang Tua', 'Tutor', 'Admin']" :key="item">
                    <button type="button"
                            @click="peran = item"
                            class="py-1.5 px-2 rounded-lg text-[11px] font-bold border transition-all cursor-pointer text-center"
                            :class="peran === item
                                ? 'bg-emerald-600 text-white border-emerald-600 shadow-xs'
                                : 'bg-white text-slate-700 border-surface-border hover:bg-slate-50'">
                        <span x-text="item"></span>
                    </button>
                </template>
            </div>

            {{-- Username / NISN / Email --}}
            <div>
                <label for="identitas_akun" class="block text-[11px] font-semibold text-slate-700 mb-1">
                    Username / NISN / NIS / Email Akun
                </label>
                <input type="text"
                       id="identitas_akun"
                       x-model="identitas"
                       placeholder="Masukkan salah satu identitas akun Anda"
                       class="w-full px-3 py-2 text-xs rounded-xl border border-surface-border bg-white text-ink-900 focus:outline-none focus:border-emerald-600 focus:ring-1 focus:ring-emerald-600">
            </div>
        </div>
    </div>

    {{-- Tombol Pengajuan Tiket & WhatsApp Resmi (REC-09) --}}
    <div class="mb-5 space-y-2.5">
        <form action="{{ route('auth.lupa-kata-sandi.proses') }}" method="POST">
            @csrf
            <input type="hidden" name="nama_pemohon" :value="nama">
            <input type="hidden" name="peran_pemohon" :value="peran">
            <input type="hidden" name="identitas_input" :value="identitas">
            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-xl bg-navy-700 hover:bg-navy-800 text-white font-bold text-xs shadow-xs transition-all min-h-[44px]">
                <x-komponen.ikon nama="lock" kelas="w-4 h-4 text-white shrink-0" />
                <span>Ajukan Tiket Reset ke Dashboard Admin</span>
            </button>
        </form>

        <a :href="linkWa"
           target="_blank"
           rel="noopener noreferrer"
           class="inline-flex items-center justify-center gap-2.5 w-full px-4 py-3 rounded-xl bg-[#25D366] hover:bg-[#20bd5a] text-white font-bold text-sm shadow-md hover:shadow-lg active:scale-[0.99] transition-all min-h-[48px]">
            <x-komponen.ikon nama="whatsapp" kelas="w-5 h-5 text-white shrink-0" />
            <span>Hubungi Admin via WhatsApp</span>
        </a>
        <p class="text-[11px] text-center text-slate-500 mt-2">
            Pesan otomatis akan dibuka langsung pada aplikasi WhatsApp Anda.
        </p>
    </div>

    {{-- 4 Langkah Alur Verifikasi --}}
    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/90 text-slate-700 mb-5">
        <p class="text-[11px] font-bold text-slate-900 uppercase tracking-wider mb-2.5 flex items-center gap-1.5">
            <x-komponen.ikon nama="shield" kelas="w-3.5 h-3.5 text-blue-700" />
            <span>Alur Pemulihan Akun Terverifikasi</span>
        </p>
        <ol class="space-y-2 text-xs leading-relaxed text-slate-600 list-decimal list-inside">
            <li><strong>Kirim Permohonan:</strong> Tekan tombol WhatsApp di atas untuk menyampaikan permohonan ke Admin.</li>
            <li><strong>Verifikasi Identitas:</strong> Petugas Admin akan memverifikasi identitas Anda untuk mencegah pengambilalihan akun.</li>
            <li><strong>Kata Sandi Sementara:</strong> Admin akan menyetel kata sandi sementara yang aman dari sistem.</li>
            <li><strong>Wajib Ganti Kata Sandi:</strong> Masuk ke portal, dan sistem otomatis mewajibkan Anda untuk membuat kata sandi baru pribadi.</li>
        </ol>
    </div>

    {{-- Catatan Keamanan --}}
    <div class="p-3 rounded-xl bg-amber-50/80 border border-amber-200/80 text-[11px] text-amber-900 flex items-start gap-2 mb-5">
        <x-komponen.ikon nama="info" kelas="w-4 h-4 text-amber-700 shrink-0 mt-0.5" />
        <p class="leading-relaxed">
            <strong>Catatan Keamanan:</strong> Petugas Admin resmi tidak pernah meminta kata sandi lama Anda maupun informasi rahasia perbankan.
        </p>
    </div>

    {{-- Tautan Kembali & Cek Status Pengajuan --}}
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-2.5 pt-2">
        <a href="{{ route('auth.lupa-kata-sandi.status', session('identitas_terakhir') ? ['identitas' => session('identitas_terakhir')] : []) }}"
           class="inline-flex items-center justify-center sm:justify-start gap-1.5 text-xs text-navy-700 hover:text-navy-900 font-bold transition-colors py-2 sm:py-0 min-h-[40px] sm:min-h-0">
            <x-komponen.ikon nama="search" kelas="w-3.5 h-3.5" />
            <span>Sudah mengajukan? Cek Status & Bantuan</span>
        </a>
        <a href="{{ route('auth.masuk') }}"
           class="inline-flex items-center justify-center sm:justify-end gap-1.5 text-xs text-slate-600 hover:text-slate-900 font-semibold transition-colors py-2 sm:py-0 min-h-[40px] sm:min-h-0">
            <x-komponen.ikon nama="chevron-left" kelas="w-3.5 h-3.5" />
            <span>Kembali ke halaman masuk</span>
        </a>
    </div>

</div>
@endsection
