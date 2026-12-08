@extends('layouts.app')

@section('title', 'Klasifikasi Video — Unggah & Analisis Sensor')

@section('content')
<div class="space-y-6">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-black text-[#2C2C33] tracking-tight">
                Klasifikasi Adegan Video (Multi-Model AI)
            </h1>
            <p class="text-xs text-slate-500">
                Unggah materi film (10 KB – 25 GB, durasi s.d. 3 jam), pilih model AI, dan telaah segmentasi per menit &amp; detik.
            </p>
        </div>
        <div class="flex items-center gap-2">
            @if($video)
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-blue-50 text-[#003F85] border border-blue-200">
                Tiket Aktif: {{ $video->ticket_id }}
            </span>
            @if($video->submission_status === 'completed')
            <a href="{{ route('stls.show', $video->id) }}" target="_blank"
               class="text-xs font-bold px-3 py-1 rounded-full bg-teal-50 text-[#1899A3] border border-teal-200 hover:bg-teal-100 flex items-center gap-1">
                <i data-lucide="file-check" class="w-3.5 h-3.5"></i>
                <span>Lihat e-STLS</span>
            </a>
            @endif
            @else
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-slate-100 text-slate-600 border border-slate-200">
                Belum Ada Film Dipilih
            </span>
            @endif
        </div>
    </div>

    @if($errors->any())
    <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-[#C8282E] text-xs space-y-1">
        <div class="font-bold flex items-center gap-2">
            <i data-lucide="alert-circle" class="w-4 h-4"></i>
            <span>Validasi Gagal:</span>
        </div>
        <ul class="list-disc pl-5 space-y-0.5">
            @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Layout Grid: 2 Kolom -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- KOLOM KIRI (8 Kolom di Desktop) -->
        <div class="lg:col-span-8 space-y-6">

            <!-- Zona Unggah Chunking File Video Besar (10 KB - 25 GB, Durasi s.d. 3 Jam) -->
            <div class="bg-white p-6 rounded-2xl border border-[#C1CDD4]/60 shadow-xs space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <div>
                        <h2 class="text-sm font-bold text-[#2C2C33]">Unggah Materi Film Baru</h2>
                        <p class="text-[11px] text-slate-500">Mendukung format MP4, MKV, MOV, AVI, WEBM, M4V, MXF · Ukuran <b>10 KB – 25 GB</b> · Durasi maks <b>03:00:00</b></p>
                    </div>
                    <a href="{{ route('ai.comparison') }}" class="text-[11px] font-bold text-[#003F85] hover:underline flex items-center gap-1">
                        <i data-lucide="git-compare" class="w-3.5 h-3.5"></i>
                        <span>Bandingkan Model AI &rarr;</span>
                    </a>
                </div>

                <!-- Parameter Film & Pilihan Model AI sebelum Upload -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                    <div class="sm:col-span-2">
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Judul Film (Opsional)</label>
                        <input type="text" id="uploadTitle" placeholder="Otomatis dari nama file jika kosong"
                               class="w-full px-3 py-2 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Medium</label>
                        <select id="uploadMedium" class="w-full px-3 py-2 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs">
                            <option value="Layar Lebar">Layar Lebar</option>
                            <option value="Televisi">Televisi</option>
                            <option value="JTI">JTI (Streaming)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Genre</label>
                        <select id="uploadGenre" class="w-full px-3 py-2 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs">
                            @foreach(['Drama', 'Action', 'Horror', 'Comedy', 'Romance', 'Thriller', 'Animasi', 'Dokumenter'] as $g)
                            <option value="{{ $g }}">{{ $g }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Durasi (JJ:MM:DD, Maks 03:00:00)</label>
                        <input type="text" id="uploadDuration" value="01:45:00" placeholder="01:45:00"
                               class="w-full px-3 py-2 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs font-mono">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Resolusi</label>
                        <select id="uploadResolution" class="w-full px-3 py-2 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs">
                            <option value="1920x1080 FHD">1920x1080 FHD</option>
                            <option value="3840x2160 4K UHD">3840x2160 4K UHD</option>
                            <option value="4096x2160 DCI 4K">4096x2160 DCI 4K</option>
                            <option value="1280x720 HD">1280x720 HD</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Model AI Klasifikasi</label>
                        <select id="uploadAiModel" class="w-full px-3 py-2 bg-slate-50 border border-[#003F85]/50 rounded-xl text-xs font-semibold text-[#003F85]">
                            @foreach($aiModels as $mKey => $m)
                            <option value="{{ $mKey }}">{{ $m['name'] }} ({{ $m['overall_accuracy'] }}% · {{ $m['badge'] }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div id="uploadErrorBanner" class="hidden p-3 rounded-xl bg-red-50 border border-red-200 text-xs text-[#C8282E] font-semibold"></div>

                <div id="dropZone"
                     class="border-2 border-dashed border-[#003F85]/40 hover:border-[#003F85] rounded-2xl p-7 flex flex-col items-center justify-center text-center cursor-pointer transition-all bg-[#003F85]/5 hover:bg-[#003F85]/10">
                    <div class="w-14 h-14 rounded-full bg-[#003F85]/10 text-[#003F85] flex items-center justify-center mb-3">
                        <i data-lucide="upload-cloud" class="w-7 h-7"></i>
                    </div>
                    <label for="fileInput" class="cursor-pointer">
                        <span class="px-5 py-2.5 rounded-xl bg-[#003F85] text-white text-xs font-bold inline-block hover:bg-[#00336D] shadow-sm transition-all">
                            Pilih Berkas Video (10 KB – 25 GB)
                        </span>
                        <input type="file" id="fileInput" accept=".mp4,.mkv,.mov,.avi,.webm,.m4v,.mxf,video/*" class="hidden">
                    </label>
                    <p class="text-[11px] text-slate-500 mt-3 max-w-md">
                        Unggahan dipecah otomatis per chunk aman untuk file besar hingga <b>25 GB</b> &amp; divalidasi integritas SHA-256.
                    </p>
                </div>

                <!-- Progress Upload & Inference Bar -->
                <div id="progressContainer" class="hidden mt-4 pt-4 border-t border-slate-100">
                    <div class="flex items-center justify-between text-xs font-semibold text-slate-700 mb-1.5">
                        <span id="progressStatusText">Menyiapkan pengunggahan chunk...</span>
                        <span id="progressPercentage" class="text-[#003F85]">0%</span>
                    </div>
                    <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden">
                        <div id="progressBar" class="bg-gradient-to-r from-[#003F85] to-[#26B1EB] h-full rounded-full transition-all duration-300" style="width: 0%"></div>
                    </div>
                    <div class="flex items-center justify-between text-[11px] text-slate-400 mt-2">
                        <span id="progressDetail">Memecah partisi berkas video...</span>
                        <span class="flex items-center gap-1 text-[#1899A3]">
                            <i data-lucide="shield-check" class="w-3.5 h-3.5"></i> Hash SHA-256 Integritas Terjaga
                        </span>
                    </div>
                </div>
            </div>

            @if($video)
            <!-- Kartu Laporan Adegan (Scene Analysis Report) -->
            <div class="bg-white rounded-2xl border border-[#C1CDD4]/60 shadow-xs overflow-hidden">
                <div class="p-6 border-b border-slate-100 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-bold text-[#2C2C33] flex items-center gap-2">
                                <i data-lucide="file-text" class="w-5 h-5 text-[#003F85]"></i>
                                <span>Segmentasi Durasi &amp; Laporan Adegan AI</span>
                            </h2>
                            <p class="text-xs text-slate-500 mt-0.5">
                                {{ $video->title }} · Durasi {{ $video->duration }} ({{ $video->formatted_duration_long }})
                            </p>
                        </div>

                        <!-- Switcher Re-Analisis Model AI -->
                        <form action="{{ route('klasifikasi.analyze', $video->id) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            <select name="ai_model" class="px-2.5 py-1.5 rounded-xl border border-[#C1CDD4] bg-slate-50 text-xs font-semibold text-[#003F85]">
                                @foreach($aiModels as $mKey => $m)
                                <option value="{{ $mKey }}" {{ ($video->ai_model ?? 'qwen-vl') === $mKey ? 'selected' : '' }}>
                                    {{ $m['short_name'] }}
                                </option>
                                @endforeach
                            </select>
                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-[#26B1EB] hover:bg-[#009CDD] text-white text-xs font-bold shadow-xs cursor-pointer">
                                Analisis Ulang AI
                            </button>
                        </form>
                    </div>

                    <!-- 3 Kartu Statistik Ringkas -->
                    <div class="grid grid-cols-3 gap-3">
                        <div class="bg-slate-50 p-3 rounded-xl border border-slate-200 text-center">
                            <span class="text-[11px] text-slate-500 font-medium block">Rekomendasi Rating</span>
                            <span class="text-xl font-extrabold text-[#DC7634]">
                                {{ $video->recommended_rating }}
                            </span>
                        </div>
                        <div class="bg-slate-50 p-3 rounded-xl border border-slate-200 text-center">
                            <span class="text-[11px] text-slate-500 font-medium block">Segmen Menit:Detik</span>
                            <span class="text-xl font-extrabold text-[#003F85]">
                                {{ $video->sceneReports->count() }}
                            </span>
                        </div>
                        <div class="bg-slate-50 p-3 rounded-xl border border-slate-200 text-center">
                            <span class="text-[11px] text-slate-500 font-medium block">Adegan High Risk</span>
                            <span class="text-xl font-extrabold {{ $video->sceneReports->where('risk_level', 'Tinggi')->count() > 0 ? 'text-[#C8282E]' : 'text-emerald-600' }}">
                                {{ $video->sceneReports->where('risk_level', 'Tinggi')->count() }}
                            </span>
                        </div>
                    </div>

                    <!-- Timeline Visual Durasi Film (00:00:00 s.d. Durasi Total) -->
                    @php
                        $totalSec = max(1, $video->duration_seconds ?: \App\Models\Video::parseDurationToSeconds($video->duration) ?: 1);
                    @endphp
                    <div class="p-4 rounded-xl bg-slate-900 text-white space-y-2">
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="font-bold text-[#26B1EB]">Peta Timeline Penyensoran (Menit &amp; Detik)</span>
                            <span class="font-mono text-slate-300">00:00:00 &mdash; {{ $video->duration }}</span>
                        </div>
                        <div class="relative w-full h-5 bg-slate-800 rounded-lg overflow-hidden border border-slate-700">
                            @foreach($video->sceneReports as $seg)
                            @php
                                $leftPct = min(96, round(($seg->start_seconds / $totalSec) * 100, 2));
                                $widthPct = max(2.2, round((max(15, $seg->end_seconds - $seg->start_seconds) / $totalSec) * 100, 2));
                                $segColor = $seg->risk_level === 'Tinggi' ? '#C8282E' : ($seg->risk_level === 'Sedang' ? '#DC7634' : '#1899A3');
                            @endphp
                            <div title="{{ $seg->timecode }} - {{ $seg->end_timecode ?? $seg->timecode }} ({{ $seg->risk_level }}): {{ $seg->tag }}"
                                 class="absolute top-0 bottom-0 opacity-90 hover:opacity-100 transition-opacity"
                                 style="left: {{ $leftPct }}%; width: {{ $widthPct }}%; background-color: {{ $segColor }};"></div>
                            @endforeach
                        </div>
                        <div class="flex items-center gap-4 text-[10px] text-slate-300">
                            <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-xs bg-[#1899A3]"></span> Risiko Rendah</span>
                            <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-xs bg-[#DC7634]"></span> Risiko Sedang</span>
                            <span class="flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-xs bg-[#C8282E]"></span> Risiko Tinggi (Flagged)</span>
                        </div>
                    </div>
                </div>

                <!-- Tabel Detail Adegan Per Menit & Detik -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm border-collapse">
                        <thead class="bg-slate-50 text-xs font-semibold text-slate-600 uppercase tracking-wider border-b border-[#C1CDD4]/60">
                            <tr>
                                <th class="px-4 py-3">Durasi (JJ:MM:DD)</th>
                                <th class="px-4 py-3">Temuan Adegan</th>
                                <th class="px-4 py-3">Kategori &amp; Tag</th>
                                <th class="px-4 py-3">Tingkat &amp; AI</th>
                                <th class="px-4 py-3">Bukti</th>
                                <th class="px-4 py-3">Catatan Peninjauan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700 text-xs">
                            @forelse($video->sceneReports as $scene)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-4 py-3.5 font-mono font-bold text-[#003F85] whitespace-nowrap">
                                    {{ $scene->timecode }}
                                    @if($scene->end_timecode)
                                    <span class="block text-[10px] text-slate-400 font-normal">s.d. {{ $scene->end_timecode }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 max-w-xs leading-relaxed">
                                    {{ $scene->scene_summary }}
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-sky-50 text-[#003F85] border border-sky-200 block w-max">
                                        {{ $scene->tag }}
                                    </span>
                                    @if($scene->censor_category)
                                    <span class="text-[10px] text-slate-400 block mt-1">{{ $scene->censor_category }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-md text-[11px] font-bold {{ $scene->risk_level === 'Tinggi' ? 'bg-red-50 text-[#C8282E]' : ($scene->risk_level === 'Sedang' ? 'bg-amber-50 text-[#DC7634]' : 'bg-emerald-50 text-emerald-700') }}">
                                        {{ $scene->risk_level }}
                                    </span>
                                    <span class="block text-[10px] font-mono text-slate-400 mt-1">{{ number_format($scene->confidence, 1) }}%</span>
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <button onclick="openEvidenceModal('{{ $scene->timecode }}', '{{ $scene->tag }}', '{{ addslashes(implode(', ', $scene->evidence_frames ?? [])) }}')"
                                            class="text-[#003F85] hover:text-[#26B1EB] font-semibold flex items-center gap-1 underline cursor-pointer">
                                        <i data-lucide="image" class="w-3.5 h-3.5"></i>
                                        <span>Frame Bukti</span>
                                    </button>
                                </td>
                                <td class="px-4 py-3.5 text-slate-600 max-w-xs">
                                    {{ $scene->reviewer_notes ?? '-' }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-slate-400">
                                    Belum ada adegan yang terdeteksi pada berkas ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Formulir Verifikasi & Penetapan Rating oleh Penilai -->
                <div class="p-6 bg-slate-50/80 border-t border-slate-200">
                    <h3 class="text-sm font-bold text-[#2C2C33] mb-3 flex items-center gap-2">
                        <i data-lucide="check-square" class="w-4 h-4 text-[#003F85]"></i>
                        <span>Penetapan Klasifikasi Resmi &amp; Penerbitan e-STLS</span>
                    </h3>

                    <form action="{{ route('klasifikasi.verify', $video->id) }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-2">Pilih Rating Akhir:</label>
                            <div class="flex flex-wrap items-center gap-3">
                                @foreach([
                                    ['SU', 'Semua Umur', '#1899A3'],
                                    ['13+', 'Remaja 13+', '#DC7634'],
                                    ['17+', 'Dewasa 17+', '#C8282E'],
                                    ['21+', 'Dewasa 21+', '#4B2979'],
                                ] as [$val, $label, $color])
                                <label class="flex items-center gap-2 p-2.5 rounded-xl border border-slate-200 bg-white cursor-pointer">
                                    <input type="radio" name="final_rating" value="{{ $val }}" {{ old('final_rating', $video->final_rating ?? $video->recommended_rating) == $val ? 'checked' : '' }}>
                                    <span class="px-2 py-0.5 rounded text-xs font-bold text-white" style="background:{{ $color }}">{{ $val }}</span>
                                    <span class="text-xs font-medium text-slate-700">{{ $label }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Catatan Pertimbangan Sensor:</label>
                            <textarea name="reviewer_notes" rows="2"
                                      placeholder="Masukkan pertimbangan sensor atau catatan revisi adegan..."
                                      class="w-full p-3 bg-white border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:ring-2 focus:ring-[#26B1EB]">{{ old('reviewer_notes', $video->reviewer_notes) }}</textarea>
                        </div>

                        <div class="flex flex-wrap items-center justify-end gap-3 pt-2">
                            <a href="{{ route('riwayat.single-json', $video->id) }}" class="px-4 py-2 rounded-xl bg-white border border-[#C1CDD4] text-[#003F85] text-xs font-semibold hover:bg-slate-50 flex items-center gap-1.5 shadow-xs">
                                <i data-lucide="download" class="w-3.5 h-3.5"></i>
                                <span>Unduh JSON Tiket Ini</span>
                            </a>
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#003F85] hover:bg-[#00336D] text-white text-xs font-bold flex items-center gap-2 shadow-sm transition-all cursor-pointer">
                                <i data-lucide="check" class="w-4 h-4 text-emerald-400"></i>
                                <span>Simpan &amp; Verifikasi Keputusan Sensor</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @else
            <div class="bg-white rounded-2xl border border-[#C1CDD4]/60 shadow-xs p-12 text-center space-y-2">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                    <i data-lucide="film" class="w-7 h-7"></i>
                </div>
                <h3 class="text-base font-bold text-[#2C2C33]">Belum Ada Materi Film di Database</h3>
                <p class="text-xs text-slate-500 max-w-md mx-auto">
                    Seluruh data dummy telah dibersihkan. Silakan unggah berkas film nyata (minimal 10 KB hingga 25 GB, durasi s.d. 3 jam) menggunakan area unggah di atas.
                </p>
            </div>
            @endif
        </div>

        <!-- KOLOM KANAN (4 Kolom di Desktop) -->
        <div class="lg:col-span-4 space-y-6">

            @if($video)
            <!-- Metadata Video Card -->
            <div class="bg-white p-5 rounded-2xl border border-[#C1CDD4]/60 shadow-xs space-y-4">
                <h3 class="text-sm font-bold text-[#2C2C33] flex items-center gap-2 border-b border-slate-100 pb-2">
                    <i data-lucide="info" class="w-4 h-4 text-[#003F85]"></i>
                    <span>Metadata Berkas Sensor</span>
                </h3>

                <div class="space-y-2.5 text-xs">
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-400">Judul Berkas:</span>
                        <span class="font-semibold text-[#2C2C33] text-right truncate max-w-[180px]" title="{{ $video->title }}">{{ $video->title }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-400">ID Tiket:</span>
                        <span class="font-mono font-bold text-[#003F85]">{{ $video->ticket_id }}</span>
                    </div>
                    @if($video->stls_number)
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-400">No. e-STLS:</span>
                        <span class="font-mono font-bold text-[#1899A3]">{{ $video->stls_number }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-400">Format &amp; Resolusi:</span>
                        <span class="font-semibold text-slate-700">{{ $video->format }} · {{ $video->resolution }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-400">Codec / FPS:</span>
                        <span class="font-semibold text-slate-700">{{ $video->video_codec ?? 'H.264' }} · {{ $video->frame_rate ?? '24 fps' }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-400">Durasi Video:</span>
                        <span class="font-mono font-semibold text-slate-700">{{ $video->duration }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-400">Ukuran File:</span>
                        <span class="font-semibold text-slate-700">{{ $video->file_size_formatted }}</span>
                    </div>
                    <div class="py-1">
                        <span class="text-slate-400 block mb-1">SHA-256 Hash Integritas:</span>
                        <div class="p-2 bg-slate-50 rounded-lg border border-slate-200 font-mono text-[10px] text-slate-600 break-all select-all">
                            {{ $video->sha256_hash ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Tingkat Keyakinan AI -->
            @php
                $activeModelInfo = $aiModels[$video->ai_model ?? 'qwen-vl'] ?? reset($aiModels);
            @endphp
            <div class="bg-gradient-to-br from-[#003F85] to-[#002754] text-white p-5 rounded-2xl shadow-md space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-200">Akurasi Engine AI</span>
                    <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#26B1EB] text-white">{{ $activeModelInfo['short_name'] }}</span>
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="text-4xl font-extrabold text-[#26B1EB]">{{ $video->confidence_rate }}%</span>
                    <span class="text-xs text-slate-300">Confidence Rate</span>
                </div>
                <div class="w-full bg-white/10 h-2 rounded-full overflow-hidden">
                    <div class="bg-[#26B1EB] h-full rounded-full" style="width: {{ $video->confidence_rate }}%"></div>
                </div>
                <p class="text-[11px] text-slate-300 leading-relaxed">
                    Model aktif: <b>{{ $activeModelInfo['name'] }}</b> ({{ $activeModelInfo['timecode_precision'] }} presisi timecode).
                </p>
            </div>
            @endif

            <!-- Riwayat Analisis Terkini Panel -->
            <div class="bg-white p-5 rounded-2xl border border-[#C1CDD4]/60 shadow-xs space-y-3">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">
                        Riwayat Analisis Terkini
                    </h3>
                    <a href="{{ route('riwayat.index') }}" class="text-xs text-[#003F85] hover:underline font-semibold">
                        Semua &rarr;
                    </a>
                </div>

                <div class="space-y-2.5">
                    @forelse($recentVideos as $item)
                    <div class="p-2.5 rounded-xl border border-slate-100 hover:border-[#003F85]/30 hover:bg-slate-50/70 transition-all flex items-center justify-between">
                        <div class="truncate max-w-[160px]">
                            <span class="font-bold text-xs text-[#2C2C33] block truncate">{{ $item->title }}</span>
                            <span class="text-[10px] font-mono text-slate-400">{{ $item->ticket_id }} · {{ $item->duration }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $item->status === 'completed' ? 'bg-teal-50 text-[#1899A3]' : ($item->status === 'flagged' ? 'bg-red-50 text-[#C8282E]' : 'bg-blue-50 text-[#003F85]') }}">
                                {{ ucfirst($item->status) }}
                            </span>
                            <a href="{{ route('klasifikasi.show', $item->id) }}" class="p-1 text-[#003F85] hover:bg-blue-50 rounded" title="Buka Hasil">
                                <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </div>
                    @empty
                    <p class="text-xs text-slate-400 text-center py-4">Belum ada riwayat film.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Modal Pratinjau Bukti Frame Adegan -->
<div id="evidenceModal" class="fixed inset-0 bg-slate-900/60 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full overflow-hidden shadow-2xl border border-slate-200">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i data-lucide="camera" class="w-4 h-4 text-[#003F85]"></i>
                <h3 class="font-bold text-sm text-[#2C2C33]">Bukti Frame Hasil Deteksi AI</h3>
            </div>
            <button onclick="closeEvidenceModal()" class="text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <div class="p-6 space-y-4">
            <div class="w-full h-52 bg-slate-900 rounded-2xl flex flex-col items-center justify-center text-white relative overflow-hidden">
                <div class="absolute top-3 left-3 bg-black/60 px-2 py-1 rounded font-mono text-xs font-bold text-emerald-400" id="modalTimecode">
                    00:00:10
                </div>
                <div class="absolute top-3 right-3 bg-[#003F85] px-2 py-1 rounded text-xs font-semibold" id="modalTag">
                    Dialog
                </div>
                <i data-lucide="film" class="w-12 h-12 text-slate-500 mb-2"></i>
                <span class="text-xs text-slate-300">Pratinjau Frame Visual Ekstraksi Vision Engine</span>
            </div>

            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                <span class="text-[11px] font-bold text-slate-500 block mb-1">Daftar Frame Terverifikasi:</span>
                <p id="modalEvidenceText" class="text-xs text-slate-700 leading-relaxed font-mono">-</p>
            </div>
        </div>
        <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end">
            <button onclick="closeEvidenceModal()" class="px-4 py-2 bg-[#003F85] text-white text-xs font-bold rounded-xl hover:bg-[#00336D]">
                Tutup Pratinjau
            </button>
        </div>
    </div>
</div>

<script>
    const MIN_BYTES = {{ \App\Models\Video::MIN_UPLOAD_BYTES }};
    const MAX_BYTES = {{ \App\Models\Video::MAX_UPLOAD_BYTES }};
    const ALLOWED_EXTS = @json(\App\Models\Video::ALLOWED_EXTENSIONS);

    function openEvidenceModal(timecode, tag, evidence) {
        document.getElementById('modalTimecode').innerText = timecode;
        document.getElementById('modalTag').innerText = tag;
        document.getElementById('modalEvidenceText').innerText = evidence;
        document.getElementById('evidenceModal').classList.remove('hidden');
    }

    function closeEvidenceModal() {
        document.getElementById('evidenceModal').classList.add('hidden');
    }

    const fileInput = document.getElementById('fileInput');
    const dropZone = document.getElementById('dropZone');
    const progressContainer = document.getElementById('progressContainer');
    const progressBar = document.getElementById('progressBar');
    const progressPercentage = document.getElementById('progressPercentage');
    const progressStatusText = document.getElementById('progressStatusText');
    const progressDetail = document.getElementById('progressDetail');
    const errorBanner = document.getElementById('uploadErrorBanner');

    function showUploadError(msg) {
        errorBanner.innerText = msg;
        errorBanner.classList.remove('hidden');
    }

    function detectVideoDuration(file) {
        return new Promise((resolve) => {
            const url = URL.createObjectURL(file);
            const vid = document.createElement('video');
            vid.preload = 'metadata';
            vid.onloadedmetadata = () => {
                URL.revokeObjectURL(url);
                if (vid.duration && isFinite(vid.duration)) {
                    const sec = Math.min(10800, Math.round(vid.duration));
                    const h = String(Math.floor(sec / 3600)).padStart(2, '0');
                    const m = String(Math.floor((sec % 3600) / 60)).padStart(2, '0');
                    const s = String(sec % 60).padStart(2, '0');
                    resolve(`${h}:${m}:${s}`);
                } else {
                    resolve(null);
                }
            };
            vid.onerror = () => {
                URL.revokeObjectURL(url);
                resolve(null);
            };
            vid.src = url;
        });
    }

    fileInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            handleFileUpload(e.target.files[0]);
        }
    });

    dropZone.addEventListener('dragover', (e) => { e.preventDefault(); dropZone.classList.add('border-[#003F85]', 'bg-[#003F85]/15'); });
    dropZone.addEventListener('dragleave', (e) => { e.preventDefault(); dropZone.classList.remove('border-[#003F85]', 'bg-[#003F85]/15'); });
    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-[#003F85]', 'bg-[#003F85]/15');
        if (e.dataTransfer.files.length > 0) {
            handleFileUpload(e.dataTransfer.files[0]);
        }
    });

    async function handleFileUpload(file) {
        errorBanner.classList.add('hidden');
        const ext = (file.name.split('.').pop() || '').toLowerCase();

        if (!ALLOWED_EXTS.includes(ext)) {
            showUploadError('Format berkas tidak valid. Gunakan video: ' + ALLOWED_EXTS.join(', ').toUpperCase());
            return;
        }
        if (file.size < MIN_BYTES) {
            showUploadError('Ukuran berkas minimal 10 KB (ukuran file Anda: ' + (file.size / 1024).toFixed(1) + ' KB).');
            return;
        }
        if (file.size > MAX_BYTES) {
            showUploadError('Ukuran berkas melebihi batas maksimal 25 GB.');
            return;
        }

        const detectedDuration = await detectVideoDuration(file);
        const durationInput = document.getElementById('uploadDuration');
        if (detectedDuration) {
            durationInput.value = detectedDuration;
        }

        progressContainer.classList.remove('hidden');
        progressStatusText.innerText = `Mengunggah "${file.name}" secara chunking...`;

        const chunkSize = file.size > 1073741824 ? (10 * 1024 * 1024) : (5 * 1024 * 1024);
        const totalChunks = Math.ceil(file.size / chunkSize) || 1;
        const fileId = 'file_' + Date.now();

        for (let i = 0; i < totalChunks; i++) {
            const start = i * chunkSize;
            const end = Math.min(file.size, start + chunkSize);
            const chunk = file.slice(start, end);

            const formData = new FormData();
            formData.append('chunk_index', i);
            formData.append('total_chunks', totalChunks);
            formData.append('total_size', file.size);
            formData.append('file_id', fileId);
            formData.append('file_name', file.name);
            formData.append('chunk_data', chunk, `part_${i}`);
            formData.append('_token', '{{ csrf_token() }}');

            const res = await fetch('{{ route("api.upload.chunk") }}', {
                method: 'POST',
                headers: { 'Accept': 'application/json' },
                body: formData
            });

            if (!res.ok) {
                const errJson = await res.json().catch(() => ({}));
                showUploadError(errJson.message || 'Gagal mengunggah chunk ke server.');
                progressContainer.classList.add('hidden');
                return;
            }

            const percent = Math.round(((i + 1) / totalChunks) * 70);
            progressBar.style.width = percent + '%';
            progressPercentage.innerText = percent + '%';
            progressDetail.innerText = `Mengunggah bagian ${i + 1} dari ${totalChunks} partisi...`;
        }

        const aiModel = document.getElementById('uploadAiModel').value;
        progressStatusText.innerText = `Menganalisis segmen menit & detik menggunakan ${aiModel}...`;
        progressBar.style.width = '88%';
        progressPercentage.innerText = '88%';
        progressDetail.innerText = 'Menyusun peta durasi & klasifikasi usia UU No. 33/2009...';

        const completeRes = await fetch('{{ route("api.upload.complete") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                file_id: fileId,
                file_name: file.name,
                total_size: file.size,
                total_chunks: totalChunks,
                title: document.getElementById('uploadTitle').value,
                medium: document.getElementById('uploadMedium').value,
                genre: document.getElementById('uploadGenre').value,
                duration: durationInput.value,
                resolution: document.getElementById('uploadResolution').value,
                ai_model: aiModel
            })
        });

        const data = await completeRes.json().catch(() => ({}));
        if (!completeRes.ok) {
            showUploadError(data.message || 'Validasi server gagal saat menyelesaikan unggahan.');
            progressContainer.classList.add('hidden');
            return;
        }

        progressBar.style.width = '100%';
        progressPercentage.innerText = '100%';
        progressDetail.innerText = 'Analisis selesai! Membuka laporan segmen...';

        if (data.redirect_url) {
            window.location.href = data.redirect_url;
        } else {
            window.location.reload();
        }
    }
</script>
@endsection
