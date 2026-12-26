<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Massal Kartu Pelajar - {{ setting('nama_lembaga', 'PKBM Pintar Berbakat') }}</title>
    {{-- Favicon Standar Terpadu SIMPIKAT --}}
    @include('komponen.meta-favicon')
    
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #E2E8F0;
            color: #0F172A;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        /* Toolbar Aksi Atas (Hanya Muncul di Layar) */
        .toolbar-cetak {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.5rem;
            padding: 0.875rem 2rem;
            background: #FFFFFF;
            border-bottom: 1px solid #CBD5E1;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        .toolbar-info h1 {
            font-size: 1.1rem;
            font-weight: 800;
            color: #1B3A78;
        }

        .toolbar-info p {
            font-size: 0.8rem;
            color: #64748B;
            margin-top: 2px;
        }

        .toolbar-tabs {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            background: #F1F5F9;
            padding: 0.25rem;
            border-radius: 8px;
            border: 1px solid #E2E8F0;
        }

        .tab-btn {
            padding: 0.45rem 0.9rem;
            font-size: 0.75rem;
            font-weight: 700;
            border-radius: 6px;
            border: none;
            background: transparent;
            color: #475569;
            cursor: pointer;
            transition: all 0.2s;
        }

        .tab-btn.aktif {
            background: #FFFFFF;
            color: #1B3A78;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .toolbar-actions {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .btn-kembali {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.55rem 1rem;
            background: #FFFFFF;
            color: #475569;
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-kembali:hover {
            background: #F8FAFC;
            color: #0F172A;
        }

        .btn-cetak {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.55rem 1.4rem;
            background: #1B3A78;
            color: #FFFFFF;
            border: none;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 800;
            cursor: pointer;
            transition: background 0.2s;
            box-shadow: 0 2px 6px rgba(27, 58, 120, 0.25);
        }

        .btn-cetak:hover {
            background: #152E60;
        }

        /* Area Tampilan Lembar */
        .preview-area {
            padding: 2rem 1rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2rem;
        }

        .lembar-label {
            width: 210mm;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.85rem;
            font-weight: bold;
            color: #475569;
            margin-bottom: -1.25rem;
        }

        .lembar-badge {
            background: #CBD5E1;
            color: #1E293B;
            padding: 0.2rem 0.5rem;
            border-radius: 4px;
            font-size: 0.7rem;
        }

        /* Lembar Kertas A4 (210mm x 297mm) */
        .a4-sheet {
            width: 210mm;
            min-height: 297mm;
            background: #FFFFFF;
            margin: 0 auto;
            padding: 16mm 14mm;
            box-sizing: border-box;
            display: grid;
            grid-template-columns: repeat(2, 85.6mm);
            grid-template-rows: repeat(4, 53.98mm);
            gap: 6mm 10.8mm;
            justify-content: center;
            align-content: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
            border: 1px solid #CBD5E1;
            border-radius: 4px;
        }

        /* Card Container (Ukuran Kartu Pelajar: 85.6mm x 53.98mm) */
        .id1-card-print-box {
            width: 85.6mm !important;
            height: 53.98mm !important;
            margin: 0 !important;
            padding: 0 !important;
            background-color: #F8FAFC !important;
            border-radius: 3.2mm !important;
            border: 0.3mm solid #94A3B8 !important;
            overflow: hidden !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: space-between !important;
            position: relative !important;
            box-sizing: border-box !important;
            font-family: Arial, Helvetica, sans-serif !important;
            page-break-inside: avoid !important;
            break-inside: avoid !important;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
        }

        .id1-navy-header-print {
            background-color: #1B3A78 !important;
            padding: 1.6mm 2.8mm !important;
            color: #FFFFFF !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            height: 11.5mm !important;
            box-sizing: border-box !important;
            flex-shrink: 0 !important;
            border-bottom: 0.4mm solid #F5A017 !important;
        }

        .id1-navy-footer-print {
            background-color: #1B3A78 !important;
            height: 5.5mm !important;
            padding: 0 3mm !important;
            color: #FFFFFF !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            box-sizing: border-box !important;
            flex-shrink: 0 !important;
        }

        .id1-navy-body-print {
            flex: 1 !important;
            min-height: 0 !important;
            padding: 2mm 3.2mm !important;
            display: flex !important;
            gap: 3mm !important;
            align-items: center !important;
            box-sizing: border-box !important;
            overflow: hidden !important;
            background-color: #F8FAFC !important;
            background-image: radial-gradient(rgba(27, 58, 120, 0.05) 0.25mm, transparent 0) !important;
            background-size: 2mm 2mm !important;
        }

        /* Slot Kartu Kosong (Penjaga Kerapian Grid) */
        .id1-card-empty {
            width: 85.6mm !important;
            height: 53.98mm !important;
            box-sizing: border-box !important;
            visibility: hidden !important;
        }

        /* Aturan Sembunyi Tab Selector (Berlaku di Layar & Cetak) */
        .sheet-tersembunyi {
            display: none !important;
        }

        /* Aturan Cetak Printer */
        @page {
            size: A4 portrait;
            margin: 10mm 10mm;
        }

        @media print {
            body {
                background: #FFFFFF !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .toolbar-cetak,
            .lembar-label {
                display: none !important;
            }

            .preview-area {
                padding: 0 !important;
                gap: 0 !important;
                display: block !important;
            }

            .a4-sheet {
                width: 100% !important;
                min-height: auto !important;
                height: auto !important;
                margin: 0 !important;
                padding: 0 !important;
                border: none !important;
                box-shadow: none !important;
                page-break-after: always !important;
                break-after: page !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
                display: grid !important;
                grid-template-columns: repeat(2, 85.6mm) !important;
                grid-template-rows: repeat(4, 53.98mm) !important;
                gap: 6mm 10.8mm !important;
                justify-content: center !important;
                align-content: center !important;
            }

            .a4-sheet:last-of-type {
                page-break-after: auto !important;
                break-after: auto !important;
            }

            .id1-card-print-box {
                box-shadow: none !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
    @stack('head')
    @stack('styles')
</head>
<body>

    {{-- Toolbar Layar --}}
    <div class="toolbar-cetak">
        <div class="toolbar-info">
            <h1>Cetak Massal Kartu Pelajar A4</h1>
            <p>Total {{ $kartu->count() }} kartu siap dicetak dalam format ukuran kartu pelajar standar (85,6 x 53,98 mm), dilengkapi NIS & NISN.</p>
        </div>

        <div class="toolbar-tabs">
            <button type="button" class="tab-btn aktif" id="tab-depan" onclick="gantiModeCetak('depan')">
                Tampak Depan Saja
            </button>
            <button type="button" class="tab-btn" id="tab-duplex" onclick="gantiModeCetak('duplex')">
                Siap Bolak-Balik (Duplex)
            </button>
            <button type="button" class="tab-btn" id="tab-belakang" onclick="gantiModeCetak('belakang')">
                Tampak Belakang Saja
            </button>
        </div>

        <div class="toolbar-actions">
            <a href="{{ route('admin.kartu_pelajar.index') }}" class="btn-kembali">
                &larr; Kembali
            </a>
            <button type="button" onclick="window.print()" class="btn-cetak">
                Cetak Dokumen
            </button>
        </div>
    </div>

    {{-- Area Lembar Cetak --}}
    <div class="preview-area">
        @if($kartu->isEmpty())
            <div class="a4-sheet" style="display: flex; align-items: center; justify-content: center; text-align: center;">
                <div style="color: #64748B;">
                    <h3 style="font-size: 1.2rem; color: #1E293B; margin-bottom: 0.5rem;">Belum Ada Kartu Pelajar yang Diterbitkan</h3>
                    <p style="font-size: 0.85rem;">Terbitkan kartu murid terlebih dahulu melalui menu Kartu Pelajar.</p>
                </div>
            </div>
        @else
            @php
                $kelompokKartu = $kartu->chunk(8);
                $nomorLembar = 1;
            @endphp

            @foreach($kelompokKartu as $chunk)
                @php
                    $itemsDepan = $chunk->values();

                    // Urutan cermin untuk pencetakan bolak-balik (duplex)
                    // Halaman belakang dibalik secara horizontal (kiri ke kanan) agar presisi bolak-balik
                    $itemsBelakang = collect();
                    for ($baris = 0; $baris < 4; $baris++) {
                        $idxKiri = $baris * 2;
                        $idxKanan = $baris * 2 + 1;

                        // Slot kiri belakang mengambil murid slot kanan depan
                        if ($itemsDepan->has($idxKanan)) {
                            $itemsBelakang->push($itemsDepan->get($idxKanan));
                        } else {
                            $itemsBelakang->push(null);
                        }

                        // Slot kanan belakang mengambil murid slot kiri depan
                        if ($itemsDepan->has($idxKiri)) {
                            $itemsBelakang->push($itemsDepan->get($idxKiri));
                        } else {
                            $itemsBelakang->push(null);
                        }
                    }
                @endphp

                {{-- Lembar Depan --}}
                <div class="lembar-label sheet-group-depan">
                    <span>Halaman {{ $nomorLembar++ }}: Tampak Depan (8 Kartu)</span>
                    <span class="lembar-badge">Sisi Depan</span>
                </div>
                <div class="a4-sheet sheet-group-depan">
                    @for($i = 0; $i < 8; $i++)
                        @php $k = $itemsDepan->get($i); @endphp
                        @if($k)
                            <x-komponen.kartu-pelajar-id1 :kartu="$k" :murid="$k->murid" mode="depan" />
                        @else
                            <div class="id1-card-empty"></div>
                        @endif
                    @endfor
                </div>

                {{-- Lembar Belakang --}}
                <div class="lembar-label sheet-group-belakang sheet-tersembunyi">
                    <span>Halaman {{ $nomorLembar++ }}: Tampak Belakang (Ketentuan & Stempel)</span>
                    <span class="lembar-badge">Sisi Belakang</span>
                </div>
                <div class="a4-sheet sheet-group-belakang sheet-tersembunyi">
                    @for($i = 0; $i < 8; $i++)
                        @php $k = $itemsBelakang->get($i); @endphp
                        @if($k)
                            <x-komponen.kartu-pelajar-id1 :kartu="$k" :murid="$k->murid" mode="belakang" />
                        @else
                            <div class="id1-card-empty"></div>
                        @endif
                    @endfor
                </div>
            @endforeach
        @endif
    </div>

    <script>
        function gantiModeCetak(mode) {
            document.getElementById('tab-depan').classList.remove('aktif');
            document.getElementById('tab-duplex').classList.remove('aktif');
            document.getElementById('tab-belakang').classList.remove('aktif');

            const sheetsDepan = document.querySelectorAll('.sheet-group-depan');
            const sheetsBelakang = document.querySelectorAll('.sheet-group-belakang');

            if (mode === 'depan') {
                document.getElementById('tab-depan').classList.add('aktif');
                sheetsDepan.forEach(function (el) { el.classList.remove('sheet-tersembunyi'); });
                sheetsBelakang.forEach(function (el) { el.classList.add('sheet-tersembunyi'); });
            } else if (mode === 'belakang') {
                document.getElementById('tab-belakang').classList.add('aktif');
                sheetsDepan.forEach(function (el) { el.classList.add('sheet-tersembunyi'); });
                sheetsBelakang.forEach(function (el) { el.classList.remove('sheet-tersembunyi'); });
            } else if (mode === 'duplex') {
                document.getElementById('tab-duplex').classList.add('aktif');
                sheetsDepan.forEach(function (el) { el.classList.remove('sheet-tersembunyi'); });
                sheetsBelakang.forEach(function (el) { el.classList.remove('sheet-tersembunyi'); });
            }
        }
    </script>

</body>
</html>
