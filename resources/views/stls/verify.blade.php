<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi e-STLS — Lembaga Sensor Film RI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F5F7FA] text-[#2C2C33] min-h-screen flex items-center justify-center p-4 font-sans antialiased">
    <div class="max-w-xl w-full bg-white rounded-3xl border border-[#C1CDD4]/60 shadow-xl overflow-hidden">
        <div class="bg-[#003F85] text-white p-6 flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-white p-1.5 flex items-center justify-center shrink-0">
                <img src="/images/logo-lsf.png" alt="Logo LSF RI" class="max-h-full max-w-full object-contain">
            </div>
            <div>
                <span class="text-[10px] font-bold uppercase tracking-widest text-[#26B1EB] block">Portal Verifikasi e-STLS</span>
                <h1 class="text-lg font-extrabold">Lembaga Sensor Film Republik Indonesia</h1>
            </div>
        </div>

        <div class="p-6 md:p-8 space-y-5">
            @if($video)
                <div class="p-4 rounded-2xl bg-teal-50 border border-teal-200 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#1899A3] text-white flex items-center justify-center font-black shrink-0">✓</div>
                    <div>
                        <p class="text-sm font-extrabold text-[#1899A3]">DOKUMEN e-STLS SAH &amp; TERDAFTAR</p>
                        <p class="text-xs text-slate-600">Nomor: <span class="font-mono font-bold">{{ $video->stls_number ?? $video->ticket_id }}</span></p>
                    </div>
                </div>

                <div class="space-y-2.5 text-xs border border-slate-200 rounded-2xl p-4 bg-slate-50/70">
                    <div class="flex justify-between gap-4 border-b border-slate-200 pb-2">
                        <span class="text-slate-500">Judul Film</span>
                        <span class="font-bold text-right">{{ $video->title }}</span>
                    </div>
                    <div class="flex justify-between gap-4 border-b border-slate-200 pb-2">
                        <span class="text-slate-500">Pemohon</span>
                        <span class="font-semibold text-right">{{ $video->submitted_by_organization ?? $video->submitted_by_name }}</span>
                    </div>
                    <div class="flex justify-between gap-4 border-b border-slate-200 pb-2">
                        <span class="text-slate-500">Klasifikasi Usia Resmi</span>
                        <span class="font-black text-[#003F85]">{{ $video->final_rating }}</span>
                    </div>
                    <div class="flex justify-between gap-4 border-b border-slate-200 pb-2">
                        <span class="text-slate-500">Medium &amp; Durasi</span>
                        <span class="font-semibold text-right">{{ $video->medium }} &middot; {{ $video->duration }}</span>
                    </div>
                    <div class="flex justify-between gap-4 border-b border-slate-200 pb-2">
                        <span class="text-slate-500">Tanggal Penetapan</span>
                        <span class="font-semibold">{{ $video->verified_at ? $video->verified_at->format('d M Y, H:i') . ' WIB' : '-' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block mb-1">SHA-256 Integritas Berkas</span>
                        <span class="font-mono text-[10px] text-slate-600 break-all">{{ $video->sha256_hash }}</span>
                    </div>
                </div>
            @else
                <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-[#C8282E]">
                    <p class="text-sm font-extrabold">DOKUMEN TIDAK DITEMUKAN</p>
                    <p class="text-xs mt-1">Tiket <span class="font-mono font-bold">{{ $ticketId }}</span> belum memiliki e-STLS resmi atau tidak terdaftar di sistem.</p>
                </div>
            @endif

            <div class="flex justify-between items-center pt-2 text-xs">
                <a href="{{ route('landing') }}" class="text-[#003F85] font-semibold hover:underline">&larr; Kembali ke Portal LSF</a>
                <span class="text-slate-400">UU No. 33 Tahun 2009</span>
            </div>
        </div>
    </div>
</body>
</html>
