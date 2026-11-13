<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STLS — {{ $video->ticket_id }} — {{ $video->title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #e2e8f0;
            color: #1a202c;
            padding: 30px;
            display: flex;
            justify-content: center;
        }
        .cert-container {
            background: #ffffff;
            width: 800px;
            padding: 50px 60px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border: 8px double #003F85;
            position: relative;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #003F85;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }
        .header img {
            width: 70px;
            height: 70px;
            object-fit: contain;
            margin-bottom: 10px;
        }
        .header h1 {
            font-size: 16px;
            font-weight: 800;
            color: #003F85;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .header h2 {
            font-size: 13px;
            font-weight: 600;
            color: #4a5568;
            margin-top: 2px;
        }
        .header p {
            font-size: 11px;
            color: #718096;
            margin-top: 4px;
        }
        .doc-title {
            text-align: center;
            margin-bottom: 25px;
        }
        .doc-title h3 {
            font-size: 18px;
            font-weight: 800;
            color: #003F85;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .doc-title p {
            font-size: 12px;
            font-family: 'JetBrains Mono', monospace;
            color: #4a5568;
            margin-top: 4px;
        }
        .content-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            margin-bottom: 25px;
        }
        .content-table td {
            padding: 9px 12px;
            border-bottom: 1px solid #edf2f7;
            vertical-align: top;
        }
        .content-table td.label {
            font-weight: 600;
            color: #4a5568;
            width: 32%;
        }
        .content-table td.value {
            color: #1a202c;
            font-weight: 500;
        }
        .rating-box {
            background: #f7fafc;
            border: 2px solid #cbd5e0;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            margin: 20px 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
        }
        .rating-logo {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 18px;
            color: #ffffff;
        }
        .rating-info {
            text-align: left;
        }
        .rating-info h4 {
            font-size: 15px;
            font-weight: 800;
            color: #003F85;
        }
        .rating-info p {
            font-size: 12px;
            color: #718096;
            margin-top: 3px;
        }
        .footer {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            font-size: 12px;
        }
        .qr-placeholder {
            width: 80px;
            height: 80px;
            border: 1px solid #cbd5e0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-size: 9px;
            color: #a0aec0;
            text-align: center;
            padding: 5px;
            background: #f7fafc;
        }
        .signature {
            text-align: center;
            min-width: 220px;
        }
        .signature p {
            color: #4a5568;
        }
        .sign-line {
            margin-top: 60px;
            border-bottom: 1px solid #2d3748;
            padding-bottom: 4px;
            font-weight: 700;
            color: #1a202c;
        }
        .print-btn {
            position: fixed;
            bottom: 25px;
            right: 25px;
            background: #003F85;
            color: #ffffff;
            border: none;
            padding: 12px 24px;
            font-weight: 700;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0,63,133,0.3);
            font-size: 13px;
        }
        .print-btn:hover { background: #00336D; }
        @media print {
            body { background: #ffffff; padding: 0; }
            .cert-container { box-shadow: none; width: 100%; border: 4px double #003F85; }
            .print-btn { display: none; }
        }
    </style>
</head>
<body>

    <button class="print-btn" onclick="window.print()">Cetak Dokumen Resmi (PDF)</button>

    <div class="cert-container">
        {{-- KOP SURAT RESMI --}}
        <div class="header">
            <img src="/images/logo-lsf.png" alt="Logo LSF RI">
            <h1>LEMBAGA SENSOR FILM</h1>
            <h2>REPUBLIK INDONESIA</h2>
            <p>Gedung Film, Jl. M.T. Haryono Kav. 47-48, Jakarta Selatan 12770 &middot; Telepon: (021) 7919-4822</p>
        </div>

        {{-- JUDUL DOKUMEN --}}
        <div class="doc-title">
            <h3>SURAT TANDA LULUS SENSOR (STLS)</h3>
            <p>Nomor Registrasi: STLS/LSF-RI/{{ date('Y') }}/{{ $video->ticket_id }}</p>
        </div>

        <p style="font-size:12px;color:#4a5568;line-height:1.6;margin-bottom:20px;">
            Berdasarkan Undang-Undang Republik Indonesia Nomor 33 Tahun 2009 tentang Perfilman dan Peraturan Pemerintah Nomor 18 Tahun 2014, Lembaga Sensor Film Republik Indonesia menyatakan bahwa materi film berikut ini telah ditelaah dan dinyatakan:
        </p>

        {{-- BOX RATING RESMI --}}
        <div class="rating-box">
            @if($video->final_rating === 'SU')
                <div class="rating-logo" style="background:#6BBF4E;border-radius:50%;">SU</div>
                <div class="rating-info">
                    <h4>LULUS SENSOR: SEMUA UMUR (SU)</h4>
                    <p>Materi tontonan aman, mendidik, dan dapat disaksikan oleh seluruh kalangan penonton.</p>
                </div>
            @elseif($video->final_rating === '13+')
                <div class="rating-logo" style="clip-path:polygon(50% 0%,0% 100%,100% 100%);background:#E8C930;">
                    <span style="margin-top:16px;">13+</span>
                </div>
                <div class="rating-info">
                    <h4>LULUS SENSOR: REMAJA 13 TAHUN KE ATAS (13+)</h4>
                    <p>Materi tontonan mengandung tema remaja, bimbingan orang tua diperlukan.</p>
                </div>
            @elseif($video->final_rating === '17+')
                <div class="rating-logo" style="background:#C0392B;border-radius:4px;">17+</div>
                <div class="rating-info">
                    <h4>LULUS SENSOR: DEWASA 17 TAHUN KE ATAS (17+)</h4>
                    <p>Materi tontonan memuat konflik matang dan ketegangan, khusus penonton usia 17 tahun ke atas.</p>
                </div>
            @elseif($video->final_rating === '21+')
                <div class="rating-logo" style="clip-path:polygon(50% 0%,100% 50%,50% 100%,0% 50%);background:#1a1a1a;">21+</div>
                <div class="rating-info">
                    <h4>LULUS SENSOR: DEWASA 21 TAHUN KE ATAS (21+)</h4>
                    <p>Materi tontonan memuat muatan dewasa ketat, dilarang ditonton oleh usia di bawah 21 tahun.</p>
                </div>
            @endif
        </div>

        {{-- TABEL IDENTITAS FILM --}}
        <table class="content-table">
            <tr>
                <td class="label">Judul Film</td>
                <td class="value"><strong>{{ $video->title }}</strong></td>
            </tr>
            <tr>
                <td class="label">Perusahaan / Pemohon</td>
                <td class="value">{{ $video->submitted_by_organization ?? ($video->submitted_by_name ?? 'Pemohon Mandiri') }}</td>
            </tr>
            <tr>
                <td class="label">Medium Distribusi</td>
                <td class="value">{{ $video->medium }}</td>
            </tr>
            <tr>
                <td class="label">Genre &middot; Format</td>
                <td class="value">{{ $video->genre }} &middot; {{ $video->format }}</td>
            </tr>
            <tr>
                <td class="label">Durasi Film</td>
                <td class="value font-mono">{{ $video->duration }}</td>
            </tr>
            <tr>
                <td class="label">Integritas Berkas (SHA-256)</td>
                <td class="value font-mono" style="font-size:11px;">{{ $video->sha256_hash ?? 'e3b0c44298fc1c149afbf4c8996fb92427ae' }}</td>
            </tr>
            <tr>
                <td class="label">Catatan Dewan Sensor</td>
                <td class="value italic">{{ $video->reviewer_notes ?? 'Sesuai dengan kriteria sensor nasional.' }}</td>
            </tr>
        </table>

        {{-- FOOTER & TANDA TANGAN --}}
        <div class="footer">
            <div class="qr-placeholder">
                <span style="font-weight:700;color:#003F85;">VERIFIKASI DIGITAL</span>
                <span style="font-family:'JetBrains Mono',monospace;margin-top:4px;">{{ substr($video->ticket_id, -6) }}</span>
                <span style="margin-top:2px;">LSF RI</span>
            </div>

            <div class="signature">
                <p>Jakarta, {{ $video->verified_at ? $video->verified_at->isoFormat('D MMMM Y') : date('d F Y') }}</p>
                <p>Subkomisi Penilaian Sensor Film,</p>
                <div class="sign-line">
                    {{ $video->reviewer_name ?? 'Dra. Ratna Kusuma, M.Si.' }}
                </div>
                <p style="font-size:11px;color:#718096;margin-top:2px;">Anggota Subkomisi Penilai</p>
            </div>
        </div>
    </div>

</body>
</html>

