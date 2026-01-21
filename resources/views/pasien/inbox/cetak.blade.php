<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salinan_Resep_Apotek_#RX-{{ $resep->id }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Courier+Prime:wght@400;700&display=swap" rel="stylesheet">
    <style>
        @page { size: A5; margin: 0; }
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            color: #0f172a; 
            margin: 0; padding: 0; 
            background-color: #cbd5e1;
            -webkit-print-color-adjust: exact;
        }

        .resep-card { 
            background-color: white; 
            width: 148mm; height: 210mm; 
            margin: 0 auto; 
            position: relative; 
            box-sizing: border-box;
            border: 1px solid #94a3b8;
        }

        /* Header Form */
        .header-form {
            background: #f8fafc;
            padding: 30px 40px;
            border-bottom: 2px solid #0f172a;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .clinic-info h1 { margin: 0; font-size: 20px; font-weight: 800; text-transform: uppercase; color: #1e3a8a; }
        .clinic-info p { margin: 0; font-size: 9px; color: #64748b; font-weight: 600; }

        .form-label {
            background: #0f172a;
            color: white;
            padding: 5px 15px;
            font-size: 10px;
            font-weight: 800;
            border-radius: 4px;
            text-transform: uppercase;
        }

        /* Data Pasien Area */
        .patient-info {
            padding: 20px 40px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            border-bottom: 1px dashed #cbd5e1;
            font-size: 11px;
        }

        .row-data { margin-bottom: 5px; display: flex; }
        .row-data label { width: 80px; font-weight: 700; color: #64748b; }
        .row-data span { font-weight: 800; color: #0f172a; }

        /* Main RX Area */
        .rx-area {
            padding: 30px 40px;
            min-height: 250px;
            position: relative;
        }

        .rx-symbol {
            font-size: 45px;
            font-weight: 800;
            color: #1e3a8a;
            font-family: serif;
            position: absolute;
            left: 35px; top: 20px;
        }

        .drug-details {
            margin-left: 45px;
            padding-top: 15px;
        }

        .drug-name {
            font-family: 'Courier Prime', monospace;
            font-size: 20px;
            font-weight: 700;
            text-decoration: underline;
            text-transform: uppercase;
        }

        .dosage-instruction {
            margin-top: 10px;
            font-size: 16px;
            font-weight: 800;
            color: #1e3a8a;
            font-style: italic;
        }

        /* Note Box untuk Apoteker */
        .note-apotek {
            margin-top: 30px;
            padding: 15px;
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 8px;
            font-size: 10px;
        }

        /* Footer & Validation */
        .validation-footer {
            position: absolute;
            bottom: 0; width: 100%;
            padding: 30px 40px;
            box-sizing: border-box;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            background: #f8fafc;
        }

        /* Stempel Digital */
        .digital-stamp {
            width: 100px; height: 100px;
            border: 3px double #dc2626;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #dc2626;
            transform: rotate(-15deg);
            opacity: 0.7;
            font-weight: 900;
            text-align: center;
            line-height: 1;
            position: absolute;
            left: 50%; bottom: 40px;
            transform: translateX(-50%) rotate(-15deg);
        }

        .signature-box { text-align: right; }
        .signature-img { width: 120px; height: 60px; margin-bottom: 5px; filter: grayscale(1) contrast(2); }

        .iter-label {
            font-size: 14px;
            font-weight: 900;
            color: #dc2626;
            border: 2px solid #dc2626;
            padding: 2px 10px;
            display: inline-block;
            margin-bottom: 15px;
        }

        @media print {
            body { background: white; }
            .no-print { display: none; }
            .resep-card { border: none; }
        }

        .no-print { max-width: 148mm; margin: 20px auto; }
        .btn { padding: 12px 20px; background: #0f172a; color: white; border-radius: 8px; border: none; font-weight: 800; cursor: pointer; }
    </style>
</head>
<body>

    <div class="no-print">
        <button onclick="window.print()" class="btn">PRINT UNTUK APOTEK</button>
    </div>

    <div class="resep-card">
        {{-- Header --}}
        <div class="header-form">
            <div class="clinic-info">
                <h1>RYDWAN MED</h1>
                <p>Jl. Jetis No. 45, Mojokerto | Telp: (0321) 333444</p>
                <p>Izin Klinik: 445/102.1/417.302/2026</p>
            </div>
            <div class="form-label">SALINAN RESEP</div>
        </div>

        {{-- Patient Data --}}
        <div class="patient-info">
            <div>
                <div class="row-data">
                    <label>Nama:</label>
                    <span>{{ Auth::user()->name }}</span>
                </div>
                <div class="row-data">
                    <label>Tgl Lahir:</label>
                    <span>-</span> {{-- Bisa diisi variabel umur/tgl lahir --}}
                </div>
            </div>
            <div style="text-align: right;">
                <div class="row-data" style="justify-content: flex-end;">
                    <label>Tanggal:</label>
                    <span>{{ $resep->created_at->translatedFormat('d/m/Y') }}</span>
                </div>
                <div class="row-data" style="justify-content: flex-end;">
                    <label>No. Resep:</label>
                    <span>#RX-{{ $resep->id + 1000 }}</span>
                </div>
            </div>
        </div>

        {{-- RX Area --}}
        <div class="rx-area">
            <div class="rx-symbol">R/</div>
            <div class="drug-details">
                <div class="drug-name">{{ $resep->nama_obat }}</div>
                <div class="dosage-instruction">S. {{ $resep->dosis }}</div>
                
                <div class="note-apotek">
                    <strong>Catatan Apoteker:</strong><br>
                    {{ $resep->catatan_dokter ?? 'Pastikan pasien memahami jadwal konsumsi obat. Berikan label "SESUDAH MAKAN" jika tidak ada instruksi khusus.' }}
                </div>
            </div>

            {{-- Stempel Validasi --}}
            <div class="digital-stamp">
                <div style="font-size: 8px;">VALIDATED BY</div>
                <div style="font-size: 12px; margin: 2px 0;">RYDWAN MED</div>
                <div style="font-size: 8px;">SYSTEM</div>
            </div>
        </div>

        {{-- Validation Footer --}}
        <div class="validation-footer">
            <div style="display: flex; align-items: center; gap: 15px;">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data={{ $resep->id }}" style="width: 60px;">
                <div>
                    <div style="font-size: 7px; font-weight: 800;">E-VERIFIED PRESCRIPTION</div>
                    <div style="font-size: 6px; color: #64748b;">Dokumen ini sah digunakan untuk pengambilan obat di seluruh jaringan Apoteker mitra Rydwan Med.</div>
                </div>
            </div>

            <div class="signature-box">
                <div class="iter-label">n.i (Ne Iteretur)</div>
                <div style="font-size: 9px; color: #64748b; margin-bottom: 5px;">Hormat kami,</div>
                <div class="doc-name">dr. {{ $resep->dokter->nama }}</div>
                <div style="font-size: 8px; font-weight: 700; color: #1e3a8a;">SIP. {{ 100 + $resep->id }}/DS/2026</div>
            </div>
        </div>
    </div>

</body>
</html>