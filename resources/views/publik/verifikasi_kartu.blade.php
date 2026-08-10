@extends('layouts.publik')

@section('judul', 'Verifikasi Keabsahan Kartu Pelajar Digital — ' . setting('nama_lembaga', 'PKBM Pintar Berbakat'))
@section('deskripsi', 'Halaman publik verifikasi keabsahan identitas Kartu Pelajar Digital terdaftar resmi di PKBM Pintar Berbakat')

@section('konten')

<section class="seksi-xl" style="padding-bottom:4rem;">
    <div class="wadah" style="max-width:36rem; margin:0 auto; text-align:center;">

        @if($kartu && $kartu->status === 'aktif')
            <div class="kartu-shell aniamsi-masuk">
                <div class="kartu-inti" style="padding:2.5rem; text-align:center; background:linear-gradient(135deg, rgba(16,185,129,0.05), rgba(59,130,246,0.03));">
                    <div style="width:4.5rem; height:4.5rem; border-radius:50%; background:rgba(16,185,129,0.12); color:var(--color-emerald-600); display:flex; align-items:center; justify-content:center; margin:0 auto 1.5rem; border:1px solid rgba(16,185,129,0.25);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>

                    <span class="eyebrow eyebrow-emerald" style="margin-bottom:0.5rem;">Sistem Validasi Resmi PKBM</span>
                    <h1 style="font-size:1.5rem; font-weight:700; color:var(--text-navy); margin-bottom:0.5rem;">KARTU PELAJAR VALID & SAH</h1>
                    <p style="color:var(--text-secondary); font-size:0.9375rem; margin-bottom:2rem;">Identitas peserta didik ini terdaftar secara resmi pada basis data Buku Induk Register Abadi {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}.</p>

                    <div style="background:var(--surface-bg); border:1px solid var(--border-card); border-radius:1rem; padding:1.5rem; text-align:left; display:flex; flex-direction:column; gap:0.875rem;">
                        <div style="display:flex; justify-content:space-between; border-bottom:1px solid var(--border-hairline); padding-bottom:0.75rem;">
                            <span style="font-size:0.8125rem; color:var(--text-muted);">Nomor Kartu Digital</span>
                            <span style="font-size:0.875rem; font-weight:700; font-family:monospace; color:var(--text-navy);">{{ $kartu->nomor_kartu }}</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; border-bottom:1px solid var(--border-hairline); padding-bottom:0.75rem;">
                            <span style="font-size:0.8125rem; color:var(--text-muted);">Nama Peserta Didik</span>
                            <span style="font-size:0.875rem; font-weight:700; color:var(--text-primary);">{{ $kartu->pesertaDidik->nama_lengkap }}</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; border-bottom:1px solid var(--border-hairline); padding-bottom:0.75rem;">
                            <span style="font-size:0.8125rem; color:var(--text-muted);">No. Register Abadi</span>
                            <span style="font-size:0.875rem; font-weight:600; font-family:monospace;">{{ $kartu->pesertaDidik->nomor_register }}</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; border-bottom:1px solid var(--border-hairline); padding-bottom:0.75rem;">
                            <span style="font-size:0.8125rem; color:var(--text-muted);">Program Pendidikan</span>
                            <span class="lencana lencana-biru">{{ $kartu->pesertaDidik->program_pendidikan }}</span>
                        </div>
                        <div style="display:flex; justify-content:space-between;">
                            <span style="font-size:0.8125rem; color:var(--text-muted);">Tanggal Terbit</span>
                            <span style="font-size:0.875rem; color:var(--text-primary);">{{ $kartu->tanggal_terbit->format('d F Y') }}</span>
                        </div>
                    </div>

                    <a href="{{ route('beranda') }}" class="btn btn-kaca btn-lg" style="margin-top:2rem; width:100%; justify-content:center;">
                        ← Kembali ke Halaman Utama
                    </a>
                </div>
            </div>
        @else
            <div class="kartu-shell aniamsi-masuk">
                <div class="kartu-inti" style="padding:2.5rem; text-align:center;">
                    <div style="width:4.5rem; height:4.5rem; border-radius:50%; background:rgba(239,68,68,0.1); color:var(--color-rose-500); display:flex; align-items:center; justify-content:center; margin:0 auto 1.5rem; border:1px solid rgba(239,68,68,0.2);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                    </div>

                    <h1 style="font-size:1.375rem; font-weight:700; color:var(--text-primary); margin-bottom:0.5rem;">KARTU TIDAK DITEMUK ATAU TIDAK VALID</h1>
                    <p style="color:var(--text-secondary); font-size:0.9375rem; margin-bottom:2rem;">Kode verifikasi QR yang Anda pindaikan tidak terdaftar atau telah dicabut dari sistem resmi {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}.</p>

                    <a href="{{ route('beranda') }}" class="btn btn-kaca btn-lg" style="width:100%; justify-content:center;">
                        ← Kembali ke Halaman Utama
                    </a>
                </div>
            </div>
        @endif

    </div>
</section>

@endsection
