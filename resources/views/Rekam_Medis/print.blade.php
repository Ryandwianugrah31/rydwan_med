<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Official_MedicalRecord_RSRydwanMed_#RM-{{ $rm->id + 1000 }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <style>
        @page { 
            size: A5; 
            margin: 0; 
        }
        
        body { 
            font-family: 'Inter', sans-serif; 
            color: #0f172a; 
            margin: 0; 
            padding: 0; 
            background-color: #f8fafc;
            -webkit-print-color-adjust: exact;
        }

        /* Container Card */
        .resep-card { 
            background-color: white; 
            width: 148mm; 
            min-height: 210mm; 
            margin: 0 auto; 
            padding: 25px 35px; 
            box-sizing: border-box; 
            position: relative; 
            overflow: hidden;
        }

        /* Accent Line */
        .resep-card::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 6px;
            background: linear-gradient(to right, #1e3a8a, #3b82f6);
        }

        /* Watermark */
        .watermark { 
            position: absolute; 
            top: 55%; left: 50%; 
            transform: translate(-50%, -50%) rotate(-35deg); 
            font-size: 55px; 
            font-weight: 800; 
            color: rgba(30, 58, 138, 0.04); 
            white-space: nowrap; 
            pointer-events: none; 
            z-index: 0; 
            letter-spacing: 8px;
        }

        /* Header */
        .header { 
            display: flex; 
            justify-content: space-between; 
            align-items: flex-start;
            border-bottom: 1.5px solid #0f172a; 
            padding-bottom: 15px; 
            margin-bottom: 20px; 
        }

        .hospital-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .hospital-logo {
            width: 45px;
            height: 45px;
            background: #1e3a8a;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 800;
            font-size: 24px;
        }

        .hospital-info h2 { 
            margin: 0; 
            color: #1e3a8a; 
            font-size: 18px; 
            font-weight: 800;
            letter-spacing: -0.5px;
            text-transform: uppercase; 
        }

        .hospital-info p { 
            margin: 2px 0; 
            font-size: 9px; 
            color: #64748b; 
            font-weight: 500;
        }

        .doc-title { 
            text-align: right; 
        }

        .doc-title h1 {
            margin: 0;
            font-size: 13px;
            color: #1e3a8a;
            letter-spacing: 1.5px;
            font-weight: 800;
        }

        .doc-title p {
            margin: 2px 0;
            font-size: 9px;
            color: #94a3b8;
            font-weight: 700;
        }

        /* Metadata Section */
        .meta-section {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
            background: #f1f5f9;
            padding: 12px;
            border-radius: 12px;
        }

        .meta-item label { 
            display: block; 
            font-weight: 700; 
            text-transform: uppercase; 
            color: #64748b; 
            font-size: 7px; 
            letter-spacing: 1px;
            margin-bottom: 2px; 
        }

        .meta-item p { 
            margin: 0; 
            font-size: 10px;
            font-weight: 700;
            color: #1e293b;
        }

        /* Body Sections */
        .soap-section {
            margin-bottom: 15px;
            position: relative;
            z-index: 1;
        }

        .soap-label {
            font-size: 8px;
            font-weight: 800;
            color: #3b82f6;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 4px;
            display: block;
        }

        .soap-content {
            font-size: 11px;
            color: #334155;
            line-height: 1.4;
            padding-left: 10px;
            border-left: 2px solid #e2e8f0;
        }

        /* Rx Section */
        .rx-body { 
            position: relative; 
            z-index: 1; 
            margin-top: 15px;
            border-top: 1px solid #e2e8f0;
            padding-top: 15px;
        }

        .rx-symbol { 
            font-family: 'Playfair Display', serif; 
            font-size: 40px; 
            font-style: italic;
            color: #1e3a8a; 
            line-height: 1;
            margin-bottom: 0px;
        }

        .content-box { 
            padding-left: 40px; 
        }

        .resep-text { 
            font-size: 13px; 
            font-weight: 700; 
            color: #0f172a; 
            line-height: 1.6;
            white-space: pre-line;
        }

        /* Footer */
        .footer { 
            position: absolute;
            bottom: 30px;
            left: 35px;
            right: 35px;
            display: flex; 
            justify-content: space-between; 
            align-items: flex-end; 
        }

        .qr-sec { 
            text-align: center; 
            border: 1px solid #e2e8f0;
            padding: 6px;
            border-radius: 8px;
            background: #fff;
        }

        .qr-sec p { 
            font-size: 6px; 
            font-weight: 800;
            color: #94a3b8; 
            margin-top: 4px; 
            text-transform: uppercase;
        }

        .signature-sec { 
            text-align: center; 
            width: 150px; 
        }

        .signature-sec .date {
            font-size: 10px;
            margin-bottom: 10px;
            color: #64748b;
        }

        .signature-space { height: 50px; }

        .sig-name { 
            border-top: 1.5px solid #1e293b; 
            padding-top: 5px; 
            font-weight: 800; 
            font-size: 11px; 
            color: #1e293b;
            text-transform: uppercase;
        }

        .sig-sip {
            font-size: 8px;
            color: #64748b;
            font-weight: 600;
        }

        /* Print Controls */
        .print-control { 
            max-width: 148mm; 
            margin: 20px auto; 
            display: flex; 
            justify-content: space-between;
            no-print: true;
        }

        .btn { 
            padding: 10px 20px; 
            border-radius: 8px; 
            font-weight: 800; 
            cursor: pointer; 
            text-decoration: none; 
            font-size: 12px;
            border: none;
        }

        @media print { 
            body { background: white; } 
            .resep-card { margin: 0; box-shadow: none; width: 100%; } 
            .print-control { display: none; } 
        }
    </style>
</head>
<body>

    <div class="print-control">
        <a href="{{ route('rekam-medis.index') }}" class="btn" style="background: #e2e8f0; color: #475569;">
            ← Kembali
        </a>
        <button onclick="window.print()" class="btn" style="background: #1e3a8a; color: white;">CETAK REKAM MEDIS</button>
    </div>

    <div class="resep-card">
        <div class="watermark">RS RYDWAN MED</div>

        {{-- Header --}}
        <div class="header">
            <div class="hospital-brand">
                <div class="hospital-logo">R</div>
                <div class="hospital-info">
                    <h2>RS Rydwan Med</h2>
                    <p>Unit Rekam Medis & Informasi Kesehatan</p>
                    <p>Jl. Jetis No. 45, Jetis, Mojokerto | (0321) 333-444</p>
                    <p>www.rsrydwanmed.com</p>
                </div>
            </div>
            <div class="doc-title">
                <h1>RESUME MEDIS</h1>
                <p>NO. RM: #{{ $rm->id + 1000 }}</p>
            </div>
        </div>

        {{-- Metadata --}}
        <div class="meta-section">
            <div class="meta-group">
                <div class="meta-item" style="margin-bottom: 10px;">
                    <label>Nama Pasien</label>
                    <p>{{ $rm->pasien->nama_pasien }}</p>
                </div>
                <div class="meta-item">
                    <label>Dokter Pemeriksa</label>
                    <p>dr. {{ Auth::user()->name }}</p>
                </div>
            </div>
            <div class="meta-group" style="text-align: right;">
                <div class="meta-item" style="margin-bottom: 10px;">
                    <label>Tanggal Pemeriksaan</label>
                    <p>{{ \Carbon\Carbon::parse($rm->tgl_periksa)->translatedFormat('d F Y') }}</p>
                </div>
                <div class="meta-item">
                    <label>ID Pasien</label>
                    <p>#{{ str_pad($rm->pasien->id, 5, '0', STR_PAD_LEFT) }}</p>
                </div>
            </div>
        </div>

        {{-- SOAP Content --}}
        <div class="soap-section">
            <span class="soap-label">Keluhan (Subjective)</span>
            <div class="soap-content italic">"{{ $rm->keluhan }}"</div>
        </div>

        <div class="soap-section">
            <span class="soap-label">Diagnosa (Assessment)</span>
            <div class="soap-content" style="font-weight: 700; color: #1e293b; text-transform: uppercase;">
                {{ $rm->diagnosa }}
            </div>
        </div>

        {{-- Rx Section --}}
        <div class="rx-body">
            <div class="rx-symbol">R/</div>
            <div class="content-box">
                <div class="resep-text">
                    {!! nl2br(e($rm->resep)) !!}
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="footer">
            <div class="qr-sec">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=60x60&data=RM-{{ $rm->id }}" alt="QR">
                <p>Digital Verified</p>
            </div>
            <div class="signature-sec">
                <p class="date">Mojokerto, {{ date('d M Y') }}</p>
                <div class="signature-space"></div>
                <div class="sig-name">dr. {{ Auth::user()->name }}</div>
                <p class="sig-sip">SIP: {{ 100 + $rm->id }}/DS/MOJOKERTO/{{ date('Y') }}</p>
            </div>
        </div>
    </div>

</body>
</html>