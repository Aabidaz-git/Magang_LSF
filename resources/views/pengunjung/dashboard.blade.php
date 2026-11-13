@extends('layouts.pengunjung')

@section('title', 'Dashboard Pengunjung')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <span class="text-xs font-semibold text-[#003F85] uppercase tracking-wider">Portal Pengunjung & Produser</span>
            <h1 class="text-2xl lg:text-3xl font-extrabold text-[#2C2C33] tracking-tight mt-1">
                Selamat Datang, {{ auth()->user()->name }}
            </h1>
            <p class="text-sm text-slate-500">
                {{ auth()->user()->organization ?? 'Pengguna Mandiri' }} &middot; Pantau pengajuan sensor film Anda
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

    {{-- Kartu Metrik --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="p-5 rounded-2xl bg-white border border-[#C1CDD4]/50 shadow-xs">
            <span class="text-xs text-slate-500 font-medium">Total Diajukan</span>
            <div class="text-2xl font-black text-[#2C2C33] mt-2">{{ $stats['total_diajukan'] }}</div>
            <span class="text-[11px] text-slate-400 mt-1 block">Semua pengajuan</span>
        </div>
        <div class="p-5 rounded-2xl bg-white border border-[#C1CDD4]/50 shadow-xs">
            <span class="text-xs text-slate-500 font-medium">Sedang Ditelaah</span>
            <div class="text-2xl font-black text-[#DC7634] mt-2">{{ $stats['sedang_ditelaah'] }}</div>
            <span class="text-[11px] text-slate-400 mt-1 block">Oleh Tenaga Sensor</span>
        </div>
        <div class="p-5 rounded-2xl bg-white border border-[#C1CDD4]/50 shadow-xs">
            <span class="text-xs text-slate-500 font-medium">Selesai / Lulus</span>
            <div class="text-2xl font-black text-[#1899A3] mt-2">{{ $stats['selesai'] }}</div>
            <span class="text-[11px] text-slate-400 mt-1 block">STLS siap diunduh</span>
        </div>
        <div class="p-5 rounded-2xl bg-white border border-[#C1CDD4]/50 shadow-xs">
            <span class="text-xs text-slate-500 font-medium">Perlu Revisi / Ditolak</span>
            <div class="text-2xl font-black text-[#C8282E] mt-2">{{ $stats['ditolak'] }}</div>
            <span class="text-[11px] text-slate-400 mt-1 block">Cek catatan penilai</span>
        </div>
    </div>

    {{-- Daftar Pengajuan Terkini --}}
    <div class="bg-white rounded-2xl border border-[#C1CDD4]/50 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-[#2C2C33]">Daftar Pengajuan Film</h2>
                <p class="text-xs text-slate-500">Status proses administrasi dan penelaahan sensor</p>
            </div>
            <a href="{{ route('pengunjung.riwayat') }}" class="text-xs font-semibold text-[#003F85] hover:text-[#26B1EB]">
                Lihat Semua &rarr;
            </a>
        </div>

        @if($submissions->isEmpty())
        <div class="p-12 text-center">
            <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto mb-3">
                <i data-lucide="film" class="w-6 h-6 text-slate-400"></i>
            </div>
            <p class="text-sm font-semibold text-[#2C2C33]">Belum ada pengajuan film</p>
            <p class="text-xs text-slate-500 mt-1">Mulai ajukan film Anda untuk mendapatkan klasifikasi usia resmi</p>
            <a href="{{ route('pengunjung.ajukan') }}"
               class="inline-flex items-center gap-2 mt-4 px-4 py-2 rounded-xl bg-[#003F85] text-white text-xs font-semibold">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Ajukan Sekarang</span>
            </a>
        </div>
        @else
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="py-3 px-4">Tiket ID</th>
                        <th class="py-3 px-4">Judul Film</th>
                        <th class="py-3 px-4">Medium</th>
                        <th class="py-3 px-4">Rating Hasil</th>
                        <th class="py-3 px-4">Status Administrasi</th>
                        <th class="py-3 px-4">Tanggal Pengajuan</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @foreach($submissions as $sub)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="py-3 px-4 font-mono font-semibold text-[#003F85]">{{ $sub->ticket_id }}</td>
                        <td class="py-3 px-4 font-medium text-[#2C2C33]">{{ $sub->title }}</td>
                        <td class="py-3 px-4">{{ $sub->medium }}</td>
                        <td class="py-3 px-4">
                            @if($sub->final_rating)
                                @include('components.rating-badge', ['rating' => $sub->final_rating, 'size' => 'sm'])
                            @else
                                <span class="text-slate-400 italic">Belum ditetapkan</span>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold"
                                  style="background: {{ $sub->submission_status_color }}15; color: {{ $sub->submission_status_color }};">
                                <span class="w-1.5 h-1.5 rounded-full" style="background: {{ $sub->submission_status_color }};"></span>
                                {{ $sub->submission_status_label }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-slate-500">{{ $sub->created_at->format('d M Y') }}</td>
                        <td class="py-3 px-4 text-right space-x-2">
                            <a href="{{ route('pengunjung.detail', $sub->id) }}"
                               class="text-[#003F85] hover:text-[#26B1EB] font-semibold">
                                Detail
                            </a>
                            @if($sub->submission_status === 'completed')
                            <a href="{{ route('pengunjung.stls', $sub->id) }}"
                               target="_blank"
                               class="inline-flex items-center gap-1 px-2 py-1 rounded-lg bg-teal-50 text-[#1899A3] hover:bg-teal-100 font-semibold text-[11px]">
                                <i data-lucide="download" class="w-3 h-3"></i>
                                <span>STLS</span>
                            </a>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

    {{-- Panduan Singkat --}}
    <div class="grid md:grid-cols-3 gap-4">
        <div class="p-5 rounded-2xl bg-white border border-[#C1CDD4]/50 shadow-xs">
            <h3 class="text-xs font-bold text-[#003F85] uppercase tracking-wider mb-2">Klasifikasi Usia</h3>
            <p class="text-xs text-slate-500 leading-relaxed">
                Rating usia resmi yang dikeluarkan LSF RI: SU (Semua Umur), 13+ (Remaja), 17+ (Dewasa), dan 21+ (Dewasa Ketat).
            </p>
        </div>
        <div class="p-5 rounded-2xl bg-white border border-[#C1CDD4]/50 shadow-xs">
            <h3 class="text-xs font-bold text-[#003F85] uppercase tracking-wider mb-2">Waktu Penelaahan</h3>
            <p class="text-xs text-slate-500 leading-relaxed">
                Proses penelaahan film membutuhkan waktu 3-7 hari kerja tergantung durasi dan kompleksitas materi tayang.
            </p>
        </div>
        <div class="p-5 rounded-2xl bg-white border border-[#C1CDD4]/50 shadow-xs">
            <h3 class="text-xs font-bold text-[#003F85] uppercase tracking-wider mb-2">Legalitas STLS</h3>
            <p class="text-xs text-slate-500 leading-relaxed">
                Surat Tanda Lulus Sensor (STLS) merupakan syarat mutlak penayangan film di bioskop, televisi, dan platform streaming nasional.
            </p>
        </div>
    </div>

</div>
@endsection
