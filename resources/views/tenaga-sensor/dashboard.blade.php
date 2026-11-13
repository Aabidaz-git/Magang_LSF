@extends('layouts.tenaga-sensor')

@section('title', 'Dashboard Tenaga Sensor')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-[#003F85]">
                    Subkomisi Penilaian
                </span>
                <span class="text-xs text-slate-400">Verifikator: {{ auth()->user()->name }}</span>
            </div>
            <h1 class="text-2xl lg:text-3xl font-extrabold text-[#2C2C33] tracking-tight mt-1">
                Panel Telaah &amp; Klasifikasi Sensor Film
            </h1>
            <p class="text-sm text-slate-500">
                Verifikasi hasil pra-analisis AI Qwen-VL dan tetapkan klasifikasi usia resmi sesuai UU No. 33/2009
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('ts.antrian') }}"
               class="px-4 py-2.5 rounded-xl bg-[#003F85] hover:bg-[#00336D] text-white text-xs font-semibold flex items-center gap-2 shadow-sm transition-colors">
                <i data-lucide="list-ordered" class="w-4 h-4"></i>
                <span>Buka Antrian Telaah</span>
            </a>
            <a href="{{ route('ts.klasifikasi') }}"
               class="px-4 py-2.5 rounded-xl bg-white border border-[#C1CDD4] text-[#2C2C33] hover:bg-slate-50 text-xs font-semibold flex items-center gap-2 shadow-xs transition-colors">
                <i data-lucide="upload-cloud" class="w-4 h-4 text-[#003F85]"></i>
                <span>Unggah &amp; Analisis Baru</span>
            </a>
        </div>
    </div>

    {{-- Kartu Metrik --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="p-5 rounded-2xl bg-white border border-[#C1CDD4]/50 shadow-xs">
            <div class="flex items-center justify-between text-slate-500 text-xs font-medium">
                <span>Antrian Menunggu Telaah</span>
                <i data-lucide="clock" class="w-4 h-4 text-[#DC7634]"></i>
            </div>
            <div class="text-3xl font-black text-[#DC7634] mt-2">{{ $stats['antrian'] }}</div>
            <span class="text-[11px] text-slate-400 mt-1 block">Film masuk dari pemohon</span>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-[#C1CDD4]/50 shadow-xs">
            <div class="flex items-center justify-between text-slate-500 text-xs font-medium">
                <span>Telah Terverifikasi</span>
                <i data-lucide="check-circle-2" class="w-4 h-4 text-[#1899A3]"></i>
            </div>
            <div class="text-3xl font-black text-[#1899A3] mt-2">{{ $stats['selesai'] }}</div>
            <span class="text-[11px] text-slate-400 mt-1 block">Rating resmi ditetapkan</span>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-[#C1CDD4]/50 shadow-xs">
            <div class="flex items-center justify-between text-slate-500 text-xs font-medium">
                <span>Butuh Sidang Pleno</span>
                <i data-lucide="alert-triangle" class="w-4 h-4 text-[#C8282E]"></i>
            </div>
            <div class="text-3xl font-black text-[#C8282E] mt-2">{{ $stats['flagged'] }}</div>
            <span class="text-[11px] text-slate-400 mt-1 block">Muatan risiko tinggi/anomali</span>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-[#C1CDD4]/50 shadow-xs">
            <div class="flex items-center justify-between text-slate-500 text-xs font-medium">
                <span>Inference AI Aktif</span>
                <i data-lucide="cpu" class="w-4 h-4 text-[#26B1EB]"></i>
            </div>
            <div class="text-3xl font-black text-[#003F85] mt-2">{{ $stats['diproses'] }}</div>
            <span class="text-[11px] text-slate-400 mt-1 block">Ekstraksi frame &amp; deteksi</span>
        </div>
    </div>

    {{-- Antrian Film Menunggu Telaah --}}
    <div class="bg-white rounded-2xl border border-[#C1CDD4]/50 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-[#2C2C33]">Antrian Telaah Film Terbaru</h2>
                <p class="text-xs text-slate-500">Materi tayang yang membutuhkan verifikasi adegan dan penetapan tanda lulus sensor</p>
            </div>
            <a href="{{ route('ts.antrian') }}" class="text-xs font-semibold text-[#003F85] hover:text-[#26B1EB]">
                Lihat Seluruh Antrian &rarr;
            </a>
        </div>

        @if($antrianFilm->isEmpty())
        <div class="p-12 text-center">
            <i data-lucide="check-check" class="w-10 h-10 text-emerald-500 mx-auto mb-2"></i>
            <p class="text-sm font-semibold text-[#2C2C33]">Tidak ada antrian tertunda</p>
            <p class="text-xs text-slate-500 mt-1">Seluruh film yang masuk telah selesai ditelaah.</p>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="py-3 px-4">ID Tiket</th>
                        <th class="py-3 px-4">Judul Film</th>
                        <th class="py-3 px-4">Pemohon</th>
                        <th class="py-3 px-4">Medium</th>
                        <th class="py-3 px-4">Saran AI</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @foreach($antrianFilm as $film)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="py-3 px-4 font-mono font-semibold text-[#003F85]">{{ $film->ticket_id }}</td>
                        <td class="py-3 px-4">
                            <span class="font-semibold text-[#2C2C33] block">{{ $film->title }}</span>
                            <span class="text-[11px] text-slate-400">{{ $film->genre }} &middot; {{ $film->duration }}</span>
                        </td>
                        <td class="py-3 px-4 text-slate-600">
                            {{ $film->submitted_by_organization ?? ($film->submitted_by_name ?? 'Mandiri') }}
                        </td>
                        <td class="py-3 px-4">{{ $film->medium }}</td>
                        <td class="py-3 px-4">
                            @include('components.rating-badge', ['rating' => $film->recommended_rating, 'size' => 'sm'])
                        </td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-semibold"
                                  style="background: {{ $film->submission_status_color }}15; color: {{ $film->submission_status_color }};">
                                <span class="w-1.5 h-1.5 rounded-full" style="background: {{ $film->submission_status_color }};"></span>
                                {{ $film->submission_status_label }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            <a href="{{ route('ts.telaah', $film->id) }}"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#003F85] text-white hover:bg-[#00336D] font-semibold text-xs transition-colors">
                                <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                <span>Telaah Adegan</span>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

    {{-- Film yang Baru Selesai Diverifikasi --}}
    <div class="bg-white rounded-2xl border border-[#C1CDD4]/50 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-[#2C2C33]">Penetapan Terakhir LSF</h2>
                <p class="text-xs text-slate-500">Hasil putusan sidang sensor yang telah diverifikasi</p>
            </div>
            <a href="{{ route('ts.riwayat') }}" class="text-xs font-semibold text-[#003F85] hover:text-[#26B1EB]">
                Lihat Arsip Lengkap &rarr;
            </a>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($recentCompleted as $item)
            <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50/50 transition-colors">
                <div class="flex items-center gap-3">
                    @include('components.rating-badge', ['rating' => $item->final_rating, 'size' => 'md'])
                    <div>
                        <h3 class="text-sm font-bold text-[#2C2C33]">{{ $item->title }}</h3>
                        <p class="text-[11px] text-slate-400">
                            Tiket: <span class="font-mono text-slate-600">{{ $item->ticket_id }}</span> &middot; 
                            Penilai: {{ $item->reviewer_name ?? 'Subkomisi' }} &middot; 
                            {{ $item->verified_at ? $item->verified_at->format('d/m/Y H:i') : '-' }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <span class="text-xs text-slate-500 italic max-w-xs truncate">
                        "{{ $item->reviewer_notes ?? 'Tidak ada catatan' }}"
                    </span>
                    <a href="{{ route('klasifikasi.show', $item->id) }}"
                       class="px-3 py-1 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition-colors">
                        Laporan Adegan
                    </a>
                </div>
            </div>
            @empty
            <div class="p-8 text-center text-xs text-slate-400">
                Belum ada data penetapan sensor.
            </div>
            @endforelse
        </div>
    </div>

</div>
@endsection

