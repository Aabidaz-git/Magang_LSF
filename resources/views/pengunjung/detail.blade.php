@extends('layouts.pengunjung')

@section('title', 'Detail Pengajuan: ' . $video->title)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-xs text-slate-400">
        <a href="{{ route('pengunjung.dashboard') }}" class="hover:text-[#003F85]">Dashboard</a>
        <span>/</span>
        <a href="{{ route('pengunjung.riwayat') }}" class="hover:text-[#003F85]">Riwayat</a>
        <span>/</span>
        <span class="text-[#2C2C33] font-semibold">{{ $video->title }}</span>
    </div>

    {{-- Kartu Status Utama --}}
    <div class="bg-white rounded-2xl border border-[#C1CDD4]/50 shadow-xs p-6 md:p-8">
        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4 border-b border-slate-100 pb-6">
            <div>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-mono font-semibold bg-blue-50 text-[#003F85]">
                    {{ $video->ticket_id }}
                </span>
                @if($video->stls_number)
                <span class="ml-1 px-2.5 py-0.5 rounded-full text-xs font-mono font-semibold bg-teal-50 text-[#1899A3]">
                    e-STLS: {{ $video->stls_number }}
                </span>
                @endif
                <h1 class="text-2xl font-black text-[#2C2C33] tracking-tight mt-2">{{ $video->title }}</h1>
                <p class="text-xs text-slate-500 mt-1">
                    {{ $video->medium }} &middot; Genre: {{ $video->genre }} &middot; Format: {{ $video->format }} &middot; Durasi: {{ $video->duration }} ({{ $video->formatted_duration_long }}) &middot; AI: {{ strtoupper($video->ai_model ?? 'qwen-vl') }}
                </p>
            </div>

            @if($video->final_rating)
            <div class="text-right">
                <span class="text-[10px] uppercase font-bold text-slate-400 block">Rating Resmi LSF</span>
                <div class="flex items-center justify-end gap-2 mt-1">
                    @include('components.rating-badge', ['rating' => $video->final_rating, 'size' => 'lg'])
                </div>
            </div>
            @endif
        </div>

        {{-- Progress Timeline Administrasi --}}
        <div class="py-6 border-b border-slate-100">
            <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-4">Progres Administrasi Sensor</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                {{-- Tahap 1 --}}
                <div class="p-4 rounded-xl bg-teal-50 border border-teal-200">
                    <div class="flex items-center gap-2 mb-1">
                        <i data-lucide="check-circle" class="w-4 h-4 text-[#1899A3]"></i>
                        <span class="text-xs font-bold text-[#1899A3]">1. Pendaftaran</span>
                    </div>
                    <p class="text-[11px] text-slate-600">Materi berhasil diunggah dan terverifikasi di server</p>
                </div>

                {{-- Tahap 2 --}}
                <div class="p-4 rounded-xl {{ in_array($video->submission_status, ['under_review', 'completed', 'rejected']) ? 'bg-teal-50 border border-teal-200' : 'bg-slate-50 border border-slate-200' }}">
                    <div class="flex items-center gap-2 mb-1">
                        <i data-lucide="{{ in_array($video->submission_status, ['under_review', 'completed', 'rejected']) ? 'check-circle' : 'circle' }}" class="w-4 h-4 {{ in_array($video->submission_status, ['under_review', 'completed', 'rejected']) ? 'text-[#1899A3]' : 'text-slate-400' }}"></i>
                        <span class="text-xs font-bold {{ in_array($video->submission_status, ['under_review', 'completed', 'rejected']) ? 'text-[#1899A3]' : 'text-slate-500' }}">2. Deteksi AI</span>
                    </div>
                    <p class="text-[11px] text-slate-600">Ekstraksi frame &amp; deteksi muatan adegan sensitif</p>
                </div>

                {{-- Tahap 3 --}}
                <div class="p-4 rounded-xl {{ in_array($video->submission_status, ['completed', 'rejected']) ? 'bg-teal-50 border border-teal-200' : 'bg-slate-50 border border-slate-200' }}">
                    <div class="flex items-center gap-2 mb-1">
                        <i data-lucide="{{ in_array($video->submission_status, ['completed', 'rejected']) ? 'check-circle' : 'circle' }}" class="w-4 h-4 {{ in_array($video->submission_status, ['completed', 'rejected']) ? 'text-[#1899A3]' : 'text-slate-400' }}"></i>
                        <span class="text-xs font-bold {{ in_array($video->submission_status, ['completed', 'rejected']) ? 'text-[#1899A3]' : 'text-slate-500' }}">3. Sidang Sensor</span>
                    </div>
                    <p class="text-[11px] text-slate-600">Penilaian oleh Subkomisi Tenaga Sensor LSF RI</p>
                </div>

                {{-- Tahap 4 --}}
                <div class="p-4 rounded-xl {{ $video->submission_status === 'completed' ? 'bg-teal-50 border border-teal-200' : ($video->submission_status === 'rejected' ? 'bg-red-50 border border-red-200' : 'bg-slate-50 border border-slate-200') }}">
                    <div class="flex items-center gap-2 mb-1">
                        <i data-lucide="{{ $video->submission_status === 'completed' ? 'check-circle' : ($video->submission_status === 'rejected' ? 'alert-circle' : 'circle') }}" class="w-4 h-4 {{ $video->submission_status === 'completed' ? 'text-[#1899A3]' : ($video->submission_status === 'rejected' ? 'text-[#C8282E]' : 'text-slate-400') }}"></i>
                        <span class="text-xs font-bold {{ $video->submission_status === 'completed' ? 'text-[#1899A3]' : ($video->submission_status === 'rejected' ? 'text-[#C8282E]' : 'text-slate-500') }}">4. Hasil &amp; STLS</span>
                    </div>
                    <p class="text-[11px] text-slate-600">
                        {{ $video->submission_status === 'completed' ? 'STLS Resmi Terbit' : ($video->submission_status === 'rejected' ? 'Perlu Pemotongan/Revisi' : 'Menunggu Penetapan') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Detail Catatan & STLS --}}
        <div class="pt-6 space-y-4">
            @if($video->reviewer_notes)
            <div class="p-4 rounded-xl bg-blue-50/70 border border-blue-100 text-xs">
                <span class="font-bold text-[#003F85] block mb-1">Catatan Verifikator Subkomisi Sensor:</span>
                <p class="text-slate-700 leading-relaxed">{{ $video->reviewer_notes }}</p>
            </div>
            @endif

            @if($video->rejection_reason)
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-xs text-[#C8282E]">
                <span class="font-bold block mb-1">Alasan Penolakan / Permintaan Revisi:</span>
                <p class="leading-relaxed">{{ $video->rejection_reason }}</p>
            </div>
            @endif

            <div class="flex items-center justify-between pt-2">
                <a href="{{ route('pengunjung.riwayat') }}"
                   class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 text-xs font-semibold hover:bg-slate-50">
                    &larr; Kembali ke Riwayat
                </a>

                @if($video->submission_status === 'completed')
                <a href="{{ route('pengunjung.stls', $video->id) }}"
                   target="_blank"
                   class="px-5 py-2.5 rounded-xl bg-[#003F85] hover:bg-[#00336D] text-white text-xs font-semibold flex items-center gap-2 shadow-sm transition-colors">
                    <i data-lucide="file-check" class="w-4 h-4"></i>
                    <span>Unduh Surat Tanda Lulus Sensor (STLS)</span>
                </a>
                @endif
            </div>
        </div>
    </div>

</div>
@endsection

