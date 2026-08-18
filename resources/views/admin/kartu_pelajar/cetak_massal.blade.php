<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Massal Kartu Pelajar — {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Arial, sans-serif;
            background: #f0f0f0;
            color: #111;
        }

        /* ── Action Bar (screen only) ── */
        .action-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem 2rem;
            background: #fff;
            border-bottom: 1px solid #e5e5e5;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
        }
        .action-bar h2 { font-size: 1rem; font-weight: 700; }
        .action-bar p  { font-size: .75rem; color: #787774; margin-top: 2px; }

        .btn-print {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .6rem 1.5rem;
            background: #111;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: .75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em;
            cursor: pointer;
            transition: background .2s;
        }
        .btn-print:hover { background: #333; }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .6rem 1rem;
            background: transparent;
            color: #787774;
            border: 1px solid #e5e5e5;
            border-radius: 8px;
            font-size: .75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .05em;
            text-decoration: none;
            transition: all .2s;
        }
        .btn-back:hover { background: #f5f5f5; color: #111; }

        /* ── A4 page (210mm × 297mm) ── */
        .preview-wrap { padding: 2rem; }

        .a4-page {
            width: 210mm;
            min-height: 297mm;
            background: #fff;
            margin: 0 auto 2rem;
            padding: 10mm 8mm;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            grid-auto-rows: min-content;
            gap: 4mm;
            align-content: start;
            box-shadow: 0 4px 24px rgba(0,0,0,.12);
        }

        /* ── Kartu CR80 (86mm × 54mm) ── */
        .kartu {
            width: 86mm;
            height: 54mm;
            border-radius: 3mm;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            border: 0.3mm solid #c8ccd8;
            background: #fff;
        }

        .kartu-header {
            background: linear-gradient(135deg, #1B3A78, #2A5298 60%, #1a6f9e);
            padding: 2mm 3mm;
            display: flex;
            align-items: center;
            gap: 2mm;
            flex-shrink: 0;
        }

        .kartu-logo {
            width: 9mm; height: 9mm;
            border-radius: 1mm;
            overflow: hidden;
            flex-shrink: 0;
            border: .3mm solid rgba(255,255,255,.3);
        }
        .kartu-logo img { width: 100%; height: 100%; object-fit: cover; }
        .kartu-logo-ph {
            width: 100%; height: 100%;
            background: rgba(255,255,255,.2);
            display: flex; align-items: center; justify-content: center;
            font-size: 5mm; color: #fff;
        }

        .kartu-inst { flex: 1; min-width: 0; }
        .kartu-inst h2 {
            font-size: 4px; font-weight: 900; color: #fff;
            text-transform: uppercase; letter-spacing: .04em;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .kartu-inst p { font-size: 3px; color: rgba(255,255,255,.8); margin-top: .5mm; }

        .kartu-badge {
            font-size: 3px; font-weight: 800;
            color: rgba(255,255,255,.9);
            text-transform: uppercase; letter-spacing: .08em;
            background: rgba(255,255,255,.15);
            padding: .5mm 1.5mm; border-radius: 1mm;
            flex-shrink: 0; text-align: center; line-height: 1.4;
        }

        .kartu-body {
            display: flex; gap: 3mm;
            padding: 2.5mm 3mm;
            flex: 1;
        }

        .kartu-photo {
            width: 18mm; height: 23mm;
            border: .3mm solid #1B3A78; border-radius: 1mm;
            overflow: hidden; flex-shrink: 0;
            background: #e8eaf6;
            display: flex; align-items: center; justify-content: center;
        }
        .kartu-photo img { width: 100%; height: 100%; object-fit: cover; }
        .kartu-photo-ph {
            width: 100%; height: 100%;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            background: linear-gradient(180deg, #1B3A78, #2A5298);
            color: #fff;
        }
        .kartu-photo-ph span:first-child {
            font-size: 8mm; font-weight: 900; font-family: monospace;
        }
        .kartu-photo-ph span:last-child {
            font-size: 2px; opacity: .7; margin-top: .5mm;
            text-transform: uppercase; letter-spacing: .05em;
        }

        .kartu-info {
            flex: 1; min-width: 0;
            display: flex; flex-direction: column;
            justify-content: center; gap: 1.5mm;
        }
        .kartu-lbl {
            font-size: 3px; font-weight: 700; color: #9e9e9e;
            text-transform: uppercase; letter-spacing: .08em;
        }
        .kartu-val {
            font-size: 4.5px; font-weight: 700; color: #111;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .kartu-val.nama { font-size: 5px; font-weight: 900; color: #1B3A78; }
        .kartu-val.mono { font-family: monospace; font-size: 4px; }

        .kartu-footer {
            background: linear-gradient(90deg, #f8f9ff, #edf0fa);
            border-top: .3mm solid #d0d4de;
            padding: 1.5mm 3mm;
            display: flex; align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
        }
        .kartu-nomor { font-size: 4px; font-weight: 800; color: #1B3A78; font-family: monospace; }
        .kartu-thn   { font-size: 3px; color: #787774; margin-top: .5mm; }

        .kartu-stempel {
            padding: 1mm 2mm;
            border: .3mm solid #1B3A78;
            border-radius: 1mm;
            text-align: center;
            background: #fff;
            flex-shrink: 0;
        }
        .kartu-stempel-text {
            font-size: 3.2px;
            font-weight: 900;
            color: #1B3A78;
            text-transform: uppercase;
            letter-spacing: 0.2px;
            line-height: 1.1;
        }

        /* ── Empty state ── */
        .empty-state {
            grid-column: 1 / -1;
            text-align: center; padding: 40px; color: #787774;
        }

        /* ── Print rules ── */
        @media print {
            html, body {
                margin: 0; padding: 0; background: #fff;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                color-adjust: exact;
            }
            .action-bar { display: none !important; }
            .preview-wrap { padding: 0; }
            .a4-page {
                width: 210mm; min-height: auto;
                padding: 8mm; margin: 0;
                box-shadow: none;
                page-break-after: always;
            }
            .a4-page:last-child { page-break-after: auto; }
            @page { size: A4 portrait; margin: 0; }
        }
    </style>
</head>
<body>

{{-- Action Bar --}}
<div class="action-bar">
    <div>
        <h2>🖨 Cetak Massal Kartu Pelajar</h2>
        <p>{{ $kartu->count() }} kartu siap dicetak · Layout 2 kolom, kertas A4</p>
    </div>
    <div style="display:flex;gap:.75rem;align-items:center;">
        <a href="{{ route('admin.kartu_pelajar.index') }}" class="btn-back">← Kembali</a>
        <button onclick="window.print()" class="btn-print">🖨 Cetak Sekarang</button>
    </div>
</div>

{{-- Print area --}}
<div class="preview-wrap">

    @if($kartu->isEmpty())
        <div class="a4-page">
            <div class="empty-state">
                <p style="font-size:2rem;margin-bottom:1rem">📭</p>
                <p style="font-weight:700;font-size:1rem;color:#111">Belum ada kartu pelajar yang diterbitkan.</p>
                <p style="margin-top:.5rem">Terbitkan kartu terlebih dahulu dari halaman Kartu Pelajar.</p>
            </div>
        </div>
    @else
        @php
            $namaLembaga = setting('nama_lembaga',  'PKBM Pintar Berbakat');
            $alamat      = setting('alamat_lembaga', 'Jl. Pendidikan No. 1');
            $telp        = setting('telepon_lembaga', '(021) 1234-5678');
            $halamanKartu = $kartu->chunk(8);
        @endphp

        @foreach($halamanKartu as $kelompok)
        <div class="a4-page">
            @foreach($kelompok as $k)
            @php $s = $k->pesertaDidik; @endphp
            <div class="kartu">

                {{-- HEADER --}}
                <div class="kartu-header">
                    <div class="kartu-logo">
                        @php $logoPath = 'PKBM Pintar Berbakat.jpg.jpeg'; @endphp
                        @if(file_exists(storage_path('app/public/' . $logoPath)))
                            <img src="{{ asset('storage/' . $logoPath) }}" alt="Logo">
                        @else
                            <div class="kartu-logo-ph">🏫</div>
                        @endif
                    </div>
                    <div class="kartu-inst">
                        <h2>{{ $namaLembaga }}</h2>
                        <p>{{ Str::limit($alamat, 50) }} | {{ $telp }}</p>
                    </div>
                    <div class="kartu-badge">Kartu<br>Pelajar</div>
                </div>

                {{-- BODY --}}
                <div class="kartu-body">
                    <div class="kartu-photo">
                        @if($s && $s->pasfoto_url && file_exists(storage_path('app/public/' . $s->pasfoto_url)))
                            <img src="{{ asset('storage/' . $s->pasfoto_url) }}" alt="Foto">
                        @else
                            <div class="kartu-photo-ph">
                                <span>{{ mb_substr($s->nama_lengkap ?? '??', 0, 2, 'UTF-8') }}</span>
                                <span>PKBM</span>
                            </div>
                        @endif
                    </div>

                    <div class="kartu-info">
                        <div>
                            <div class="kartu-lbl">Nama Lengkap</div>
                            <div class="kartu-val nama">{{ $s->nama_lengkap ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="kartu-lbl">No. Register</div>
                            <div class="kartu-val mono">{{ $s->nomor_register ?? '-' }}</div>
                        </div>
                        @if($s && $s->program_keahlian)
                        <div>
                            <div class="kartu-lbl">Program</div>
                            <div class="kartu-val">{{ $s->program_keahlian }}</div>
                        </div>
                        @endif
                        @if($s && $s->tempat_lahir && $s->tanggal_lahir)
                        <div>
                            <div class="kartu-lbl">TTL</div>
                            <div class="kartu-val">{{ $s->tempat_lahir }}, {{ \Carbon\Carbon::parse($s->tanggal_lahir)->format('d/m/Y') }}</div>
                        </div>
                        @endif
                    </div>
                </div>

                {{-- FOOTER --}}
                <div class="kartu-footer">
                    <div>
                        <div class="kartu-nomor">{{ $k->nomor_kartu }}</div>
                        <div class="kartu-thn">Terbit: {{ $k->tanggal_terbit->format('d/m/Y') }}</div>
                    </div>
                    <div class="kartu-stempel">
                        <div class="kartu-stempel-text">DOKUMEN RESMI<br>TERVALIDASI</div>
                    </div>
                </div>

            </div>
            @endforeach
        </div>
        @endforeach
    @endif

</div>

<script>
    // Auto-open print dialog saat halaman siap
    window.addEventListener('load', function () {
        setTimeout(function () { window.print(); }, 800);
    });
</script>

</body>
</html>
