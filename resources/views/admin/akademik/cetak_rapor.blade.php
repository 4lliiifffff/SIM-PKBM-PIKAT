<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>e-Rapor Hasil Belajar Kesetaraan - {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</title>
    {{-- Favicon Standar Terpadu SIMPIKAT --}}
    @include('komponen.meta-favicon')
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 12px; color: #1E293B; line-height: 1.5; margin: 0; padding: 2rem; }
        .header { text-align: center; border-bottom: 2px solid #0F172A; padding-bottom: 1rem; margin-bottom: 1.5rem; }
        .header h1 { font-size: 16px; margin: 0; text-transform: uppercase; color: #0F172A; }
        .header p { margin: 2px 0; color: #475569; font-size: 11px; }
        .grid-info { display: table; width: 100%; margin-bottom: 1.5rem; }
        .col-info { display: table-cell; width: 50%; vertical-align: top; }
        table.nilai { width: 100%; border-collapse: collapse; margin-bottom: 1.5rem; }
        table.nilai th, table.nilai td { border: 1px solid #CBD5E1; padding: 6px 10px; text-align: left; }
        table.nilai th { background-color: #F8FAFC; font-weight: bold; color: #0F172A; }
        .footer-ttd { display: table; width: 100%; margin-top: 3rem; text-align: center; }
        .col-ttd { display: table-cell; width: 50%; vertical-align: top; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print" style="background: #f8fafc; padding: 10px; border-bottom: 1px solid #e2e8f0; margin-bottom: 20px; text-align: right;">
        <button onclick="window.print()" style="padding: 8px 16px; background: #059669; color: #fff; border: none; border-radius: 6px; font-weight: bold; cursor: pointer;">
            Cetak / Simpan PDF (A4)
        </button>
    </div>

    <div class="header">
        <h1>{{ setting('nama_lembaga', 'PKBM PINTAR BERBAKAT') }}</h1>
        <p>{{ setting('alamat_lembaga', 'Jl. Terusan Buah Batu No. 25, Kota Bandung, Jawa Barat') }} | Telp: {{ setting('telepon_lembaga', '(022) 730-1234') }}</p>
        <p style="font-weight: bold; margin-top: 0.5rem; text-transform: uppercase;">LAPORAN HASIL BELAJAR KESETARAAN (E-RAPOR)</p>
    </div>

    <div class="grid-info">
        <div class="col-info">
            <p><strong>Nama Murid:</strong> {{ $murid->nama_lengkap ?? '-' }}</p>
            <p><strong>No. Register Abadi:</strong> {{ $murid->nomor_induk ?? 'REG-2026-00001' }}</p>
            <p><strong>NISN:</strong> {{ $murid->nisn ?? '1234567890' }}</p>
        </div>
        <div class="col-info">
            <p><strong>Program Pendidikan:</strong> {{ $murid->program_pendidikan ?? 'Paket C (Setara SMA)' }}</p>
            <p><strong>Tahun Ajaran:</strong> {{ $tahunAjaran->nama ?? '2025/2026 Ganjil' }}</p>
            <p><strong>Status Kelulusan:</strong> {{ $statusKelulusan ?? 'NAIK KELAS' }}</p>
        </div>
    </div>

    <table class="nilai">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th>Mata Pelajaran</th>
                <th style="width: 15%; text-align: center;">Nilai</th>
                <th style="width: 15%; text-align: center;">Predikat</th>
                <th>Capaian Kompetensi</th>
            </tr>
        </thead>
        <tbody>
            @if(isset($daftarNilai) && count($daftarNilai) > 0)
                @foreach($daftarNilai as $index => $item)
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td>{{ $item->mataPelajaran->nama_mapel ?? '-' }}</td>
                        <td style="text-align: center;">{{ $item->nilai_angka ?? 0 }}</td>
                        <td style="text-align: center;">{{ $item->predikat ?? '-' }}</td>
                        <td>{{ $item->deskripsi_capaian ?? '-' }}</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td style="text-align: center;">1</td>
                    <td>Bahasa Indonesia</td>
                    <td style="text-align: center;">85</td>
                    <td style="text-align: center;">A</td>
                    <td>Sangat baik dalam memahami struktur teks deskripsi dan wacana literasi.</td>
                </tr>
                <tr>
                    <td style="text-align: center;">2</td>
                    <td>Matematika Terapan</td>
                    <td style="text-align: center;">78</td>
                    <td style="text-align: center;">B</td>
                    <td>Baik dalam menyelesaikan persoalan aljabar dan statistik dasar.</td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="footer-ttd">
        <div class="col-ttd">
            <p>Orang Tua / Wali Murid</p>
            <br><br><br>
            <p>( .................................... )</p>
        </div>
        <div class="col-ttd">
            <p>Kepala PKBM Pintar Berbakat</p>
            <br><br><br>
            <p><strong>( {{ nama_kepala_sekolah() }} )</strong></p>
        </div>
    </div>
</body>
</html>
