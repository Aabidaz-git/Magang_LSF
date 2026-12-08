@extends('layouts.tenaga-sensor')

@section('title', 'Telaah Film: ' . $video->title)

@section('content')
<div class="space-y-6 max-w-6xl mx-auto">

    {{-- Breadcrumb --}}
    <div class="flex items-center justify-between gap-2 text-xs text-slate-400">
        <div class="flex items-center gap-2">
            <a href="{{ route('ts.dashboard') }}" class="hover:text-[#003F85]">Dashboard</a>
            <span>/</span>
            <a href="{{ route('ts.antrian') }}" class="hover:text-[#003F85]">Antrian</a>
            <span>/</span>
            <span class="text-[#2C2C33] font-semibold">{{ $video->title }}</span>
        </div>
        @if($video->submission_status === 'completed')
        <a href="{{ route('ts.stls', $video->id) }}" target="_blank"
           class="px-3 py-1.5 rounded-xl bg-teal-50 text-[#1899A3] border border-teal-200 font-bold hover:bg-teal-100 inline-flex items-center gap-1.5">
            <i data-lucide="file-check" class="w-3.5 h-3.5"></i>
            <span>Lihat / Cetak e-STLS</span>
        </a>
        @endif
    </div>

    @if($errors->any())
    <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-[#C8282E] text-xs space-y-1">
        <p class="font-bold">Validasi Gagal:</p>
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Metadata Video Card --}}
    <div class="bg-white rounded-2xl border border-[#C1CDD4]/50 shadow-xs p-6">
        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4 border-b border-slate-100 pb-5">
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-mono font-semibold bg-blue-50 text-[#003F85]">
                        {{ $video->ticket_id }}
                    </span>
                    @if($video->stls_number)
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-mono font-semibold bg-teal-50 text-[#1899A3]">
                        e-STLS: {{ $video->stls_number }}
                    </span>
                    @endif
                    <span class="text-xs text-slate-400">Pemohon: {{ $video->submitted_by_organization ?? ($video->submitted_by_name ?? 'Umum') }}</span>
                </div>
                <h1 class="text-2xl font-black text-[#2C2C33] tracking-tight mt-1">{{ $video->title }}</h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    {{ $video->medium }} &middot; {{ $video->genre }} &middot; Durasi: <b>{{ $video->duration }}</b> ({{ $video->formatted_duration_long }}) &middot; Resolusi: {{ $video->resolution }}
                </p>
            </div>

            <div class="flex items-center gap-3">
                <div class="text-right">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">
                        Rekomendasi AI ({{ strtoupper($video->ai_model ?? 'qwen-vl') }})
                    </span>
                    <div class="flex items-center justify-end gap-1.5 mt-1">
                        @include('components.rating-badge', ['rating' => $video->recommended_rating, 'size' => 'md'])
                        <span class="text-xs font-bold text-[#003F85]">Akurasi {{ $video->confidence_rate }}%</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Technical Badges --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-4 text-xs">
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                <span class="text-[10px] text-slate-400 uppercase font-semibold block">Format, Codec &amp; Ukuran</span>
                <span class="font-bold text-[#2C2C33]">{{ $video->format }} ({{ $video->video_codec ?? 'H.264' }}) &middot; {{ $video->file_size_formatted }}</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                <span class="text-[10px] text-slate-400 uppercase font-semibold block">Integritas Hash SHA-256</span>
                <span class="font-mono text-[11px] text-slate-600 truncate block" title="{{ $video->sha256_hash }}">
                    {{ substr($video->sha256_hash ?? '-', 0, 16) }}...
                </span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                <span class="text-[10px] text-slate-400 uppercase font-semibold block">Status Pengajuan</span>
                <span class="font-bold" style="color: {{ $video->submission_status_color }}">
                    {{ $video->submission_status_label }}
                </span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                <span class="text-[10px] text-slate-400 uppercase font-semibold block">Tanggal Masuk</span>
                <span class="font-bold text-[#2C2C33]">{{ $video->created_at->format('d/m/Y H:i') }}</span>
            </div>
        </div>
    </div>

    {{-- Laporan Adegan Hasil Deteksi AI --}}
    <div class="bg-white rounded-2xl border border-[#C1CDD4]/50 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-bold text-[#2C2C33]">Segmentasi Durasi &amp; Adegan Terdeteksi AI</h2>
                <p class="text-xs text-slate-500">Pemecahan per menit &amp; detik dari 00:00:00 hingga {{ $video->duration }}</p>
            </div>
            <div class="flex items-center gap-2 flex-wrap">
                <form action="{{ route('ts.telaah.analyze', $video->id) }}" method="POST" class="flex items-center gap-2">
                    @csrf
                    <select name="ai_model" class="px-2.5 py-1.5 rounded-xl border border-[#C1CDD4] bg-slate-50 text-xs font-semibold text-[#003F85]">
                        @foreach($aiModels as $mKey => $m)
                        <option value="{{ $mKey }}" {{ ($video->ai_model ?? 'qwen-vl') === $mKey ? 'selected' : '' }}>
                            {{ $m['short_name'] }} ({{ $m['overall_accuracy'] }}%)
                        </option>
                        @endforeach
                    </select>
                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-[#26B1EB] hover:bg-[#009CDD] text-white text-xs font-bold cursor-pointer">
                        Uji Model AI Ini
                    </button>
                </form>
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">
                    {{ $video->sceneReports->count() }} Segmen
                </span>
            </div>
        </div>

        @php
            $totalSec = max(1, $video->duration_seconds ?: \App\Models\Video::parseDurationToSeconds($video->duration) ?: 1);
        @endphp
        @if($video->sceneReports->isNotEmpty())
        <div class="px-5 py-3 bg-slate-900 text-white space-y-1.5">
            <div class="flex items-center justify-between text-[10px]">
                <span class="font-bold text-[#26B1EB]">Peta Timeline Risiko Adegan</span>
                <span class="font-mono text-slate-300">00:00:00 &mdash; {{ $video->duration }}</span>
            </div>
            <div class="relative w-full h-4 bg-slate-800 rounded-md overflow-hidden">
                @foreach($video->sceneReports as $seg)
                @php
                    $leftPct = min(96, round(($seg->start_seconds / $totalSec) * 100, 2));
                    $widthPct = max(2.2, round((max(15, $seg->end_seconds - $seg->start_seconds) / $totalSec) * 100, 2));
                    $segColor = $seg->risk_level === 'Tinggi' ? '#C8282E' : ($seg->risk_level === 'Sedang' ? '#DC7634' : '#1899A3');
                @endphp
                <div title="{{ $seg->timecode }} - {{ $seg->end_timecode ?? $seg->timecode }} ({{ $seg->risk_level }})"
                     class="absolute top-0 bottom-0"
                     style="left: {{ $leftPct }}%; width: {{ $widthPct }}%; background-color: {{ $segColor }};"></div>
                @endforeach
            </div>
        </div>
        @endif

        @if($video->sceneReports->isEmpty())
        <div class="p-8 text-center text-xs text-slate-400">
            Belum ada data adegan terdeteksi pada video ini. Klik "Uji Model AI Ini" untuk menjalankan segmentasi.
        </div>
        @else
        <div class="divide-y divide-slate-100">
            @foreach($video->sceneReports as $scene)
            <div class="p-5 hover:bg-slate-50/50 transition-colors">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 mb-2">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="px-2.5 py-1 rounded-lg font-mono font-bold text-xs bg-[#003F85] text-white">
                            {{ $scene->timecode }} @if($scene->end_timecode)&ndash; {{ $scene->end_timecode }}@endif
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-[#003F85]">
                            {{ $scene->censor_category ?? $scene->tag }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $scene->risk_level === 'Tinggi' ? 'bg-red-100 text-red-700' : ($scene->risk_level === 'Sedang' ? 'bg-amber-100 text-amber-700' : 'bg-teal-100 text-teal-700') }}">
                            Risiko: {{ $scene->risk_level }} ({{ number_format($scene->confidence, 1) }}%)
                        </span>
                    </div>

                    @if($scene->is_flagged)
                    <span class="inline-flex items-center gap-1 text-xs font-bold text-[#C8282E]">
                        <i data-lucide="flag" class="w-3.5 h-3.5"></i>
                        <span>Anomali Terdeteksi</span>
                    </span>
                    @endif
                </div>

                <p class="text-xs text-[#2C2C33] leading-relaxed mb-3">
                    {{ $scene->scene_summary }}
                </p>

                @if($scene->reviewer_notes)
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 text-xs text-slate-600">
                    <span class="font-bold text-[#003F85]">Catatan Pra-Screening:</span> {{ $scene->reviewer_notes }}
                </div>
                @endif

                @if(!empty($scene->evidence_frames))
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach($scene->evidence_frames as $frame)
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-blue-50/80 border border-blue-100 text-[11px] text-[#003F85]">
                        <i data-lucide="image" class="w-3 h-3"></i>
                        <span>{{ $frame }}</span>
                    </span>
                    @endforeach
                </div>
                @endif
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Form Verifikasi & Penetapan Rating Resmi LSF --}}
    <div class="bg-white rounded-2xl border-2 border-[#003F85]/20 shadow-md p-6 md:p-8">
        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-100">
            <div class="w-10 h-10 rounded-xl bg-[#003F85] text-white flex items-center justify-center">
                <i data-lucide="award" class="w-5 h-5"></i>
            </div>
            <div>
                <h2 class="text-base font-bold text-[#2C2C33]">Formulir Penetapan Tanda Lulus Sensor Resmi (e-STLS)</h2>
                <p class="text-xs text-slate-500">Kewenangan Subkomisi Penilaian LSF RI berdasarkan Pasal 33 UU No. 33/2009</p>
            </div>
        </div>

        <form action="{{ route('ts.verifikasi', $video->id) }}" method="POST" class="space-y-6">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-3">
                    Pilih Klasifikasi Usia Resmi <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <label class="p-4 rounded-2xl border-2 border-slate-200 hover:border-[#6BBF4E] cursor-pointer flex flex-col items-center gap-2 transition-all has-[:checked]:border-[#6BBF4E] has-[:checked]:bg-emerald-50/40">
                        <input type="radio" name="final_rating" value="SU" {{ old('final_rating', $video->final_rating ?? $video->recommended_rating) === 'SU' ? 'checked' : '' }} required class="sr-only">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center font-black text-white text-sm" style="background:#6BBF4E;">SU</div>
                        <span class="text-xs font-bold text-[#2C2C33]">Semua Umur</span>
                        <span class="text-[10px] text-slate-400 text-center">Materi edukatif, aman untuk seluruh usia</span>
                    </label>

                    <label class="p-4 rounded-2xl border-2 border-slate-200 hover:border-[#E8C930] cursor-pointer flex flex-col items-center gap-2 transition-all has-[:checked]:border-[#E8C930] has-[:checked]:bg-amber-50/40">
                        <input type="radio" name="final_rating" value="13+" {{ old('final_rating', $video->final_rating ?? $video->recommended_rating) === '13+' ? 'checked' : '' }} required class="sr-only">
                        <div class="w-12 h-12 flex items-center justify-center font-black text-white text-sm relative" style="clip-path:polygon(50% 0%,0% 100%,100% 100%);background:#E8C930;">
                            <span style="margin-top:14px;">13+</span>
                        </div>
                        <span class="text-xs font-bold text-[#2C2C33]">Remaja 13+</span>
                        <span class="text-[10px] text-slate-400 text-center">Bimbingan orang tua diperlukan</span>
                    </label>

                    <label class="p-4 rounded-2xl border-2 border-slate-200 hover:border-[#C0392B] cursor-pointer flex flex-col items-center gap-2 transition-all has-[:checked]:border-[#C0392B] has-[:checked]:bg-red-50/40">
                        <input type="radio" name="final_rating" value="17+" {{ old('final_rating', $video->final_rating ?? $video->recommended_rating) === '17+' ? 'checked' : '' }} required class="sr-only">
                        <div class="w-12 h-12 rounded-sm flex items-center justify-center font-black text-white text-sm" style="background:#C0392B;">17+</div>
                        <span class="text-xs font-bold text-[#2C2C33]">Dewasa 17+</span>
                        <span class="text-[10px] text-slate-400 text-center">Konflik matang / ketegangan</span>
                    </label>

                    <label class="p-4 rounded-2xl border-2 border-slate-200 hover:border-black cursor-pointer flex flex-col items-center gap-2 transition-all has-[:checked]:border-black has-[:checked]:bg-slate-100">
                        <input type="radio" name="final_rating" value="21+" {{ old('final_rating', $video->final_rating ?? $video->recommended_rating) === '21+' ? 'checked' : '' }} required class="sr-only">
                        <div class="w-12 h-12 flex items-center justify-center font-black text-white text-sm" style="clip-path:polygon(50% 0%,100% 50%,50% 100%,0% 50%);background:#1a1a1a;">21+</div>
                        <span class="text-xs font-bold text-[#2C2C33]">Dewasa Ketat 21+</span>
                        <span class="text-[10px] text-slate-400 text-center">Khusus penonton dewasa penuh</span>
                    </label>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Putusan Administrasi Sensor <span class="text-red-500">*</span>
                    </label>
                    <select name="submission_status" required
                            class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">
                        <option value="completed" {{ old('submission_status', $video->submission_status) === 'completed' ? 'selected' : '' }}>
                            Lulus Sensor (Terbitkan e-STLS)
                        </option>
                        <option value="rejected" {{ old('submission_status', $video->submission_status) === 'rejected' ? 'selected' : '' }}>
                            Tolak / Minta Revisi Pemotongan Adegan
                        </option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Alasan Penolakan / Pemotongan (Bila Ditolak)
                    </label>
                    <input type="text" name="rejection_reason" value="{{ old('rejection_reason', $video->rejection_reason) }}"
                           placeholder="Jelaskan alasan jika status ditolak..."
                           class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Catatan Sidang Penilai &amp; Verifikator LSF
                </label>
                <textarea name="reviewer_notes" rows="3"
                          placeholder="Masukkan catatan pertimbangan penetapan klasifikasi usia..."
                          class="w-full p-4 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">{{ old('reviewer_notes', $video->reviewer_notes) }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('ts.antrian') }}"
                   class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-xs font-semibold hover:bg-slate-50">
                    Kembali ke Antrian
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-[#003F85] hover:bg-[#00336D] text-white text-xs font-semibold flex items-center gap-2 shadow-sm transition-colors cursor-pointer">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Tetapkan Klasifikasi &amp; Terbitkan e-STLS</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
