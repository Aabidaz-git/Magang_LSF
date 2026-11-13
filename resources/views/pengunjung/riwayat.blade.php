@extends('layouts.pengunjung')

@section('title', 'Riwayat Pengajuan Film')

@section('content')
<div class="space-y-6">

    {{-- Breadcrumb & Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400">
                <a href="{{ route('pengunjung.dashboard') }}" class="hover:text-[#003F85]">Dashboard</a>
                <span>/</span>
                <span class="text-[#2C2C33] font-semibold">Riwayat Pengajuan</span>
            </div>
            <h1 class="text-2xl font-extrabold text-[#2C2C33] tracking-tight mt-1">
                Riwayat Pengajuan Sensor Film
            </h1>
            <p class="text-sm text-slate-500">
                Daftar lengkap seluruh arsip film yang telah Anda daftarkan ke Lembaga Sensor Film RI
            </p>
        </div>

        <div>
            <a href="{{ route('pengunjung.ajukan') }}"
               class="px-4 py-2.5 rounded-xl bg-[#003F85] hover:bg-[#00336D] text-white text-xs font-semibold flex items-center gap-2 shadow-sm transition-colors">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Ajukan Film Baru</span>
            </a>
        </div>
    </div>

    {{-- Tabel Riwayat --}}
    <div class="bg-white rounded-2xl border border-[#C1CDD4]/50 shadow-xs overflow-hidden">
        @if($submissions->isEmpty())
        <div class="p-12 text-center text-slate-400 text-xs">
            Belum ada data pengajuan film yang tercatat.
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="py-3 px-4">Tiket ID</th>
                        <th class="py-3 px-4">Judul Film</th>
                        <th class="py-3 px-4">Medium</th>
                        <th class="py-3 px-4">Format / Durasi</th>
                        <th class="py-3 px-4">Rating Resmi</th>
                        <th class="py-3 px-4">Status Pengajuan</th>
                        <th class="py-3 px-4">Tanggal Pengajuan</th>
                        <th class="py-3 px-4 text-right">Dokumen</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @foreach($submissions as $sub)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="py-3 px-4 font-mono font-semibold text-[#003F85]">{{ $sub->ticket_id }}</td>
                        <td class="py-3 px-4 font-semibold text-[#2C2C33]">{{ $sub->title }}</td>
                        <td class="py-3 px-4">{{ $sub->medium }}</td>
                        <td class="py-3 px-4 font-mono text-[11px] text-slate-500">{{ $sub->format }} &middot; {{ $sub->duration }}</td>
                        <td class="py-3 px-4">
                            @if($sub->final_rating)
                                @include('components.rating-badge', ['rating' => $sub->final_rating, 'size' => 'sm'])
                            @else
                                <span class="text-slate-400 italic">Menunggu Sidang</span>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold"
                                  style="background: {{ $sub->submission_status_color }}15; color: {{ $sub->submission_status_color }};">
                                <span class="w-1.5 h-1.5 rounded-full" style="background: {{ $sub->submission_status_color }};"></span>
                                {{ $sub->submission_status_label }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-slate-500">{{ $sub->created_at->format('d/m/Y') }}</td>
                        <td class="py-3 px-4 text-right space-x-2">
                            <a href="{{ route('pengunjung.detail', $sub->id) }}"
                               class="text-[#003F85] hover:text-[#26B1EB] font-semibold">
                                Detail
                            </a>
                            @if($sub->submission_status === 'completed')
                            <a href="{{ route('pengunjung.stls', $sub->id) }}"
                               target="_blank"
                               class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-teal-50 text-[#1899A3] hover:bg-teal-100 font-semibold text-[11px]">
                                <i data-lucide="download" class="w-3 h-3"></i>
                                <span>Unduh STLS</span>
                            </a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($submissions->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $submissions->links() }}
        </div>
        @endif
        @endif
    </div>

</div>
@endsection

