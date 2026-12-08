<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>e-STLS — {{ $video->stls_number ?? $video->ticket_id }} — {{ $video->title }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #e2e8f0;
            color: #0f172a;
            padding: 28px 16px;
            display: flex;
            justify-content: center;
        }
        .cert-container {
            background: #ffffff;
            width: 820px;
            padding: 42px 52px;
            box-shadow: 0 15px 35px rgba(15, 23, 42, 0.14);
            border: 2px solid #003F85;
            outline: 5px solid #ffffff;
            outline-offset: -9px;
            position: relative;
            overflow: hidden;
        }
        .watermark {
            position: absolute;
            top: 52%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-24deg);
            font-size: 64px;
            font-weight: 800;
            color: rgba(0, 63, 133, 0.045);
            letter-spacing: 6px;
            pointer-events: none;
            user-select: none;
            white-space: nowrap;
        }
        .kop-header {
            display: flex;
            align-items: center;
            gap: 18px;
            border-bottom: 3px double #003F85;
            padding-bottom: 16px;
            margin-bottom: 20px;
        }
        .kop-header img {
            width: 72px;
            height: 72px;
            object-fit: contain;
            flex-shrink: 0;
        }
        .kop-text {
            flex: 1;
            text-align: center;
        }
        .kop-text .ministry {
            font-size: 11px;
            font-weight: 700;
            color: #334155;
            letter-spacing: 0.9px;
            text-transform: uppercase;
        }
        .kop-text h1 {
            font-size: 18px;
            font-weight: 800;
            color: #003F85;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-top: 2px;
        }
        .kop-text p {
            font-size: 10.5px;
            color: #475569;
            margin-top: 3px;
            line-height: 1.4;
        }
        .esias-pill {
            display: inline-block;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #003F85;
            font-size: 10px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 999px;
            margin-bottom: 8px;
        }
        .doc-title {
            text-align: center;
            margin-bottom: 18px;
        }
        .doc-title h2 {
            font-size: 17px;
            font-weight: 800;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            text-decoration: underline;
            text-underline-offset: 4px;
        }
        .doc-meta-grid {
            display: flex;
            justify-content: center;
            gap: 18px;
            flex-wrap: wrap;
            margin-top: 8px;
            font-size: 11px;
            font-family: 'JetBrains Mono', monospace;
            color: #334155;
        }
        .legal-intro {
            font-size: 11.5px;
            color: #334155;
            line-height: 1.65;
            text-align: justify;
            margin-bottom: 16px;
        }
        .rating-box {
            background: #f8fafc;
            border: 1.5px solid #cbd5e1;
            border-left: 6px solid #003F85;
            border-radius: 10px;
            padding: 16px 20px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 18px;
        }
        .rating-logo {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 17px;
            color: #ffffff;
            flex-shrink: 0;
        }
        .rating-info h4 {
            font-size: 14px;
            font-weight: 800;
            color: #003F85;
        }
        .rating-info p {
            font-size: 11px;
            color: #475569;
            margin-top: 3px;
            line-height: 1.5;
        }
        .content-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11.5px;
            margin-bottom: 18px;
        }
        .content-table td {
            padding: 7px 10px;
            border: 1px solid #e2e8f0;
            vertical-align: top;
        }
        .content-table td.label {
            font-weight: 700;
            color: #334155;
            background: #f8fafc;
            width: 30%;
        }
        .content-table td.value {
            color: #0f172a;
        }
        .mono { font-family: 'JetBrains Mono', monospace; }
        .footer-grid {
            margin-top: 22px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            font-size: 11px;
        }
        .qr-verify-box {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            max-width: 360px;
        }
        .qr-verify-box .qr-svg {
            background: #ffffff;
            padding: 4px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            line-height: 0;
            flex-shrink: 0;
        }
        .bsre-box {
            border: 1px solid #bfdbfe;
            background: #eff6ff;
            border-radius: 10px;
            padding: 12px 16px;
            min-width: 270px;
        }
        .bsre-badge {
            font-size: 9.5px;
            font-weight: 800;
            color: #003F85;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }
        .bsre-signer {
            margin-top: 10px;
            padding-top: 8px;
            border-top: 1px dashed #93c5fd;
            font-weight: 700;
            font-size: 12px;
            color: #0f172a;
        }
        .notice-footer {
            margin-top: 18px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            font-size: 9.5px;
            color: #64748b;
            line-height: 1.5;
        }
        .print-btn {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: #003F85;
            color: #ffffff;
            border: none;
            padding: 12px 22px;
            font-weight: 700;
            border-radius: 10px;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(0, 63, 133, 0.35);
            font-size: 13px;
            z-index: 30;
        }
        .print-btn:hover { background: #002754; }
        @media print {
            @page { size: A4 portrait; margin: 10mm; }
            body { background: #ffffff; padding: 0; }
            .cert-container { box-shadow: none; width: 100%; border: 2px solid #003F85; padding: 28px 36px; }
            .print-btn { display: none; }
        }
    </style>
</head>
<body>

    <button class="print-btn" onclick="window.print()">Cetak / Simpan PDF e-STLS</button>

    <div class="cert-container">
        <div class="watermark">e-STLS LSF RI</div>

        {{-- KOP SURAT RESMI e-SIAS / LSF RI --}}
        <div class="kop-header">
            <img src="/images/logo-lsf.png" alt="Logo LSF RI">
            <div class="kop-text">
                <div class="ministry">Kementerian Kebudayaan Republik Indonesia</div>
                <h1>Lembaga Sensor Film Republik Indonesia</h1>
                <p>
                    Gedung Film, Jl. M.T. Haryono Kav. 47-48, Jakarta Selatan 12770 &middot; Telp. (021) 7919-4822<br>
                    Portal Resmi e-SIAS: https://sensor.kemenbud.go.id/info/ &middot; Email: esias@kemenbud.go.id
                </p>
            </div>
        </div>

        {{-- JUDUL & NOMOR SURAT --}}
        <div class="doc-title">
            <span class="esias-pill">ELEKTRONIK SURAT TANDA LULUS SENSOR (e-STLS)</span>
            <h2>Surat Tanda Lulus Sensor</h2>
            <div class="doc-meta-grid">
                <span><strong>Nomor:</strong> {{ $video->stls_number ?? $video->generateOfficialStlsNumber() }}</span>
                <span><strong>Reg. e-SIAS:</strong> {{ $video->registration_number ?? $video->generateRegistrationNumber() }}</span>
                <span><strong>Tiket:</strong> {{ $video->ticket_id }}</span>
            </div>
        </div>

        <p class="legal-intro">
            Berdasarkan Undang-Undang Republik Indonesia Nomor 33 Tahun 2009 tentang Perfilman dan Peraturan Pemerintah Nomor 18 Tahun 2014 tentang Lembaga Sensor Film, setelah dilakukan penelitian dan penilaian melalui sistem administrasi penyensoran elektronik (e-SIAS) beserta pra-analisis AI, Lembaga Sensor Film Republik Indonesia menetapkan bahwa materi film berikut telah <strong>LULUS SENSOR</strong> dengan penggolongan usia penonton:
        </p>

        {{-- KLASIFIKASI USIA RESMI --}}
        <div class="rating-box">
            @if($video->final_rating === 'SU')
                <div class="rating-logo" style="background:#6BBF4E;border-radius:50%;">SU</div>
                <div class="rating-info">
                    <h4>GOLONGAN USIA: SEMUA UMUR (SU)</h4>
                    <p>Materi tontonan dapat diedarkan dan dipertunjukkan untuk khalayak penonton segala usia.</p>
                </div>
            @elseif($video->final_rating === '13+')
                <div class="rating-logo" style="clip-path:polygon(50% 0%,0% 100%,100% 100%);background:#E8C930;">
                    <span style="margin-top:16px;">13+</span>
                </div>
                <div class="rating-info">
                    <h4>GOLONGAN USIA: REMAJA 13 TAHUN KE ATAS (13+)</h4>
                    <p>Materi tontonan sesuai untuk penonton berusia 13 tahun ke atas dengan bimbingan orang tua.</p>
                </div>
            @elseif($video->final_rating === '17+')
                <div class="rating-logo" style="background:#C0392B;border-radius:6px;">17+</div>
                <div class="rating-info">
                    <h4>GOLONGAN USIA: DEWASA 17 TAHUN KE ATAS (17+)</h4>
                    <p>Materi tontonan hanya untuk penonton berusia 17 tahun ke atas sesuai ketentuan hukum yang berlaku.</p>
                </div>
            @elseif($video->final_rating === '21+')
                <div class="rating-logo" style="clip-path:polygon(50% 0%,100% 50%,50% 100%,0% 50%);background:#1a1a1a;">21+</div>
                <div class="rating-info">
                    <h4>GOLONGAN USIA: DEWASA KHUSUS 21 TAHUN KE ATAS (21+)</h4>
                    <p>Materi tontonan hanya untuk penonton berusia 21 tahun ke atas dan dilarang ditonton anak/remaja.</p>
                </div>
            @endif
        </div>

        {{-- IDENTITAS LENGKAP MATERI FILM --}}
        <table class="content-table">
            <tr>
                <td class="label">Judul Film / Acara</td>
                <td class="value"><strong>{{ $video->title }}</strong></td>
            </tr>
            <tr>
                <td class="label">Pemohon / Rumah Produksi</td>
                <td class="value">{{ $video->submitted_by_organization ?? ($video->submitted_by_name ?? 'Pemohon Mandiri') }}</td>
            </tr>
            <tr>
                <td class="label">Produser / Sutradara</td>
                <td class="value">{{ $video->producer_director ?: '-' }}</td>
            </tr>
            <tr>
                <td class="label">Negara / Tahun / Bahasa</td>
                <td class="value">{{ $video->origin_country ?? 'Indonesia' }} &middot; {{ $video->production_year ?? date('Y') }} &middot; Bahasa {{ $video->language ?? 'Indonesia' }}</td>
            </tr>
            <tr>
                <td class="label">Medium Penayangan</td>
                <td class="value">{{ $video->medium }} &middot; Genre: {{ $video->genre }}</td>
            </tr>
            <tr>
                <td class="label">Spesifikasi Teknis Berkas</td>
                <td class="value">
                    Format: <strong>{{ $video->format }}</strong> ({{ $video->video_codec ?? 'H.264/AVC' }} / {{ $video->audio_codec ?? 'AAC' }}) &middot;
                    Resolusi: {{ $video->resolution }} ({{ $video->frame_rate ?? '24 fps' }}) &middot;
                    Ukuran: {{ $video->file_size_formatted }}
                </td>
            </tr>
            <tr>
                <td class="label">Durasi Total Materi</td>
                <td class="value mono"><strong>{{ $video->duration }}</strong> ({{ $video->formatted_duration_long }})</td>
            </tr>
            <tr>
                <td class="label">Pra-Analisis AI &amp; Segmen</td>
                <td class="value">
                    Model: <span class="mono">{{ strtoupper($video->ai_model ?? 'qwen-vl') }}</span> ({{ number_format($video->confidence_rate, 1) }}%) &middot;
                    {{ $video->sceneReports->count() }} segmen menit/detik telah ditelaah
                </td>
            </tr>
            <tr>
                <td class="label">Sidik Jari Berkas (SHA-256)</td>
                <td class="value mono" style="font-size:10px;word-break:break-all;">{{ $video->sha256_hash ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Catatan Putusan LSF</td>
                <td class="value">{{ $video->reviewer_notes ?? 'Lulus sensor sesuai ketentuan UU No. 33 Tahun 2009.' }}</td>
            </tr>
        </table>

        {{-- FOOTER QR VERIFIKASI & TANDA TANGAN ELEKTRONIK BSrE --}}
        <div class="footer-grid">
            <div class="qr-verify-box">
                <div class="qr-svg">{!! $qrSvg !!}</div>
                <div>
                    <div style="font-size:10px;font-weight:800;color:#003F85;text-transform:uppercase;">Verifikasi Keaslian e-STLS</div>
                    <p style="font-size:9.5px;color:#475569;margin-top:3px;line-height:1.4;">
                        Pindai QR Code ini untuk memverifikasi keabsahan e-STLS pada sistem LSF RI:
                    </p>
                    <p class="mono" style="font-size:9px;color:#003F85;margin-top:3px;word-break:break-all;">{{ $verifyUrl }}</p>
                </div>
            </div>

            <div class="bsre-box">
                <div class="bsre-badge">Ditandatangani Secara Elektronik (BSrE — BSSN)</div>
                <p style="font-size:10.5px;color:#334155;">
                    Jakarta, {{ $video->verified_at ? $video->verified_at->translatedFormat('d F Y') : now()->translatedFormat('d F Y') }}<br>
                    a.n. Ketua Lembaga Sensor Film RI,<br>
                    Subkomisi Penilaian &amp; Penyensoran
                </p>
                <div class="bsre-signer">
                    {{ $video->reviewer_name ?? 'Dra. Ratna Kusuma, M.Si.' }}
                </div>
                <p style="font-size:9.5px;color:#475569;margin-top:2px;">Verifikator / Tenaga Sensor Bersertifikat</p>
            </div>
        </div>

        <div class="notice-footer">
            <strong>Keterangan Resmi:</strong> e-STLS ini sah secara hukum sebagai dokumen elektronik sesuai UU ITE dan tersertifikasi elektronik. Pencantuman penggolongan usia penonton wajib ditampilkan dengan jelas sebelum materi film/acara ditayangkan di {{ $video->medium }}.
        </div>
    </div>

</body>
</html>
