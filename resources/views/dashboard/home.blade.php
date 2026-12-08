@extends('layouts.app')

@section('title', 'Home — LSF Data Dashboard')

@section('content')
@php
    $suPct = $stats['su']['percentage'];
    $r13Pct = $stats['r13']['percentage'];
    $d17Pct = $stats['d17']['percentage'];
    $d21Pct = $stats['d21']['percentage'];
    $stop1 = $suPct;
    $stop2 = round($stop1 + $r13Pct, 1);
    $stop3 = round($stop2 + $d17Pct, 1);
    $donutBg = $stats['total_materi'] > 0
        ? "conic-gradient(#1899A3 0% {$stop1}%, #DC7634 {$stop1}% {$stop2}%, #C8282E {$stop2}% {$stop3}%, #4B2979 {$stop3}% 100%)"
        : 'conic-gradient(#e2e8f0 0% 100%)';
@endphp

<div class="space-y-6">

    <!-- Header Dashboard -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-[#003F85]">
                    Data Real-Time Database LSF
                </span>
                <span class="text-xs text-slate-400">Pembaruan: {{ now()->format('d M Y, H:i') }} WIB</span>
            </div>
            <h1 class="text-2xl lg:text-3xl font-extrabold text-[#2C2C33] tracking-tight mt-1">
                LSF Data Dashboard
            </h1>
            <p class="text-sm text-slate-500">
                Rekapitulasi langsung klasifikasi usia materi sensor film dari basis data operasional
            </p>
        </div>

        <div class="flex items-center gap-3">
            <button onclick="window.print()" class="px-3.5 py-2 rounded-xl bg-white border border-[#C1CDD4] text-[#2C2C33] hover:bg-slate-50 text-xs font-semibold flex items-center gap-2 shadow-xs transition-colors">
                <i data-lucide="printer" class="w-4 h-4 text-slate-500"></i>
                <span>Cetak Rekapitulasi</span>
            </button>
            <a href="{{ route('riwayat.batch-csv') }}" class="px-4 py-2 rounded-xl bg-[#003F85] hover:bg-[#00336D] text-white text-xs font-semibold flex items-center gap-2 shadow-sm transition-colors">
                <i data-lucide="download" class="w-4 h-4 text-[#26B1EB]"></i>
                <span>Export CSV</span>
            </a>
        </div>
    </div>

    <!-- 4 Primary Metric Cards Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
        <!-- Card 1: Red -->
        <div class="rounded-2xl p-5 text-white bg-gradient-to-br from-[#C8282E] to-[#A61F24] shadow-md shadow-red-900/10 flex flex-col justify-between relative overflow-hidden">
            <div class="flex items-center justify-between opacity-90 text-xs font-medium mb-3">
                <span>Total Materi Sensor</span>
                <i data-lucide="film" class="w-4 h-4"></i>
            </div>
            <div>
                <div class="text-3xl font-black tracking-tight">{{ number_format($stats['total_materi'], 0, ',', '.') }}</div>
                <div class="text-[11px] opacity-80 mt-1 flex items-center gap-1">
                    <span>Tercatat aktif di database</span>
                </div>
            </div>
        </div>

        <!-- Card 2: Cerulean Blue -->
        <div class="rounded-2xl p-5 text-white bg-gradient-to-br from-[#009CDD] to-[#007CB0] shadow-md shadow-sky-900/10 flex flex-col justify-between relative overflow-hidden">
            <div class="flex items-center justify-between opacity-90 text-xs font-medium mb-3">
                <span>Tingkat Validitas AI</span>
                <i data-lucide="check-circle-2" class="w-4 h-4"></i>
            </div>
            <div>
                <div class="text-3xl font-black tracking-tight">{{ number_format($stats['valid_rate'], 1) }} %</div>
                <div class="text-[11px] opacity-80 mt-1">Rata-rata skor keyakinan model AI</div>
            </div>
        </div>

        <!-- Card 3: Sky Blue -->
        <div class="rounded-2xl p-5 text-white bg-gradient-to-br from-[#26B1EB] to-[#009CDD] shadow-md shadow-sky-900/10 flex flex-col justify-between relative overflow-hidden">
            <div class="flex items-center justify-between opacity-90 text-xs font-medium mb-3">
                <span>Penyelesaian Sidang Sensor</span>
                <i data-lucide="trending-up" class="w-4 h-4"></i>
            </div>
            <div>
                <div class="text-3xl font-black tracking-tight">{{ number_format($stats['efficiency_rate'], 1) }} %</div>
                <div class="text-[11px] opacity-80 mt-1">Rasio film lulus &amp; terbit e-STLS</div>
            </div>
        </div>

        <!-- Card 4: Slate Dark -->
        <div class="rounded-2xl p-5 text-white bg-gradient-to-br from-[#1b2735] to-[#2C2C33] shadow-md shadow-slate-900/10 flex flex-col justify-between relative overflow-hidden">
            <div class="flex items-center justify-between opacity-90 text-xs font-medium mb-3">
                <span>Total Judul Terverifikasi</span>
                <i data-lucide="archive" class="w-4 h-4"></i>
            </div>
            <div>
                <div class="text-3xl font-black tracking-tight">{{ number_format($stats['verified_count'], 0, ',', '.') }}</div>
                <div class="text-[11px] opacity-80 mt-1">Siap unduh e-STLS &amp; Master JSON</div>
            </div>
        </div>
    </div>

    <!-- Section Distribusi Klasifikasi Usia & 4 Kartu Kategori -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        <!-- Donut Distribusi Card (4 Kolom) -->
        <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-[#C1CDD4]/60 shadow-xs flex flex-col justify-between">
            <div>
                <h3 class="text-base font-bold text-[#2C2C33] flex items-center justify-between">
                    <span>Distribusi Klasifikasi Usia</span>
                    <span class="text-xs font-normal text-slate-400">{{ $stats['total_materi'] }} Film</span>
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Proporsi rating film LSF RI real-time</p>
            </div>

            <!-- Visual Donut Chart Dinamis -->
            <div class="my-6 flex flex-col items-center justify-center">
                <div class="relative w-44 h-44 rounded-full flex items-center justify-center p-3 shadow-inner" style="background: {{ $donutBg }};">
                    <div class="w-28 h-28 rounded-full bg-white flex flex-col items-center justify-center shadow-xs">
                        <span class="text-2xl font-black text-[#003F85]">{{ $stats['total_materi'] > 0 ? '100%' : '0%' }}</span>
                        <span class="text-[10px] uppercase font-bold text-slate-400">Total Data</span>
                    </div>
                </div>
            </div>

            <!-- Legend Donut Chart -->
            <div class="grid grid-cols-2 gap-2 pt-3 border-t border-slate-100">
                <div class="flex items-center gap-2 text-xs font-medium text-slate-600">
                    <span class="w-3 h-3 rounded-full bg-[#1899A3]"></span>
                    <span>SU: <b>{{ $suPct }}%</b></span>
                </div>
                <div class="flex items-center gap-2 text-xs font-medium text-slate-600">
                    <span class="w-3 h-3 rounded-full bg-[#DC7634]"></span>
                    <span>13+: <b>{{ $r13Pct }}%</b></span>
                </div>
                <div class="flex items-center gap-2 text-xs font-medium text-slate-600">
                    <span class="w-3 h-3 rounded-full bg-[#C8282E]"></span>
                    <span>17+: <b>{{ $d17Pct }}%</b></span>
                </div>
                <div class="flex items-center gap-2 text-xs font-medium text-slate-600">
                    <span class="w-3 h-3 rounded-full bg-[#4B2979]"></span>
                    <span>21+: <b>{{ $d21Pct }}%</b></span>
                </div>
            </div>
        </div>

        <!-- 4 Kotak Kartu Usia Individual (8 Kolom) -->
        <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach([
                ['key' => 'su', 'title' => 'Semua Umur (SU)', 'badgeLabel' => 'Ramah Anak', 'badgeBg' => 'bg-teal-50 text-[#1899A3]'],
                ['key' => 'r13', 'title' => 'Remaja 13 Tahun (R13)', 'badgeLabel' => 'Bimbingan', 'badgeBg' => 'bg-amber-50 text-[#DC7634]'],
                ['key' => 'd17', 'title' => 'Dewasa 17 Tahun (D17)', 'badgeLabel' => 'Ketegangan', 'badgeBg' => 'bg-red-50 text-[#C8282E]'],
                ['key' => 'd21', 'title' => 'Dewasa 21 Tahun (D21)', 'badgeLabel' => 'Khusus', 'badgeBg' => 'bg-purple-50 text-[#4B2979]'],
            ] as $card)
            @php $cat = $stats[$card['key']]; @endphp
            <div class="bg-white p-5 rounded-2xl border border-[#C1CDD4]/60 shadow-xs flex flex-col justify-between transition-all">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2">
                        <span class="w-7 h-7 rounded-lg text-white flex items-center justify-center font-bold text-xs" style="background:{{ $cat['color'] }}">{{ $cat['badge'] }}</span>
                        <span class="font-bold text-sm text-[#2C2C33]">{{ $card['title'] }}</span>
                    </div>
                    <span class="text-[11px] font-semibold {{ $card['badgeBg'] }} px-2 py-0.5 rounded-full">{{ $card['badgeLabel'] }}</span>
                </div>
                <div class="my-2">
                    <div class="text-3xl font-extrabold" style="color:{{ $cat['color'] }}">{{ number_format($cat['percentage'], 1) }} %</div>
                    <p class="text-xs text-slate-500 mt-1">{{ number_format($cat['count'], 0, ',', '.') }} Judul Film &amp; Tayangan</p>
                </div>
                <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden mt-2">
                    <div class="h-full rounded-full" style="width: {{ $cat['percentage'] }}%; background:{{ $cat['color'] }}"></div>
                </div>
                <div class="text-[10px] text-slate-400 mt-3 pt-2 border-t border-slate-100 flex justify-between">
                    <span>Target: {{ $cat['target'] }}</span>
                    <span>Real-Time</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Status Antrean Operasional Real-Time -->
    <div class="bg-white p-5 rounded-2xl border border-[#C1CDD4]/60 shadow-xs">
        <div class="flex items-center justify-between mb-3">
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 flex items-center gap-2">
                <i data-lucide="activity" class="w-4 h-4 text-[#003F85]"></i>
                <span>Status Antrean &amp; Pipeline Operasional Real-Time</span>
            </h4>
            <span class="text-xs font-semibold text-[#003F85]">Kesiapan Sistem: {{ $operationalMetrics['readiness_percent'] }}%</span>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 text-center">
                <div class="text-xl font-bold text-[#003F85]">{{ $operationalMetrics['in_operation'] }}</div>
                <div class="text-[10px] text-slate-500 font-medium">Sedang Diproses AI</div>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 text-center">
                <div class="text-xl font-bold text-[#26B1EB]">{{ $operationalMetrics['at_unloading'] }}</div>
                <div class="text-[10px] text-slate-500 font-medium">Baru Diajukan</div>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 text-center">
                <div class="text-xl font-bold text-[#DC7634]">{{ $operationalMetrics['standing'] }}</div>
                <div class="text-[10px] text-slate-500 font-medium">Menunggu Sidang</div>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 text-center">
                <div class="text-xl font-bold text-[#C8282E]">{{ $operationalMetrics['on_repair'] }}</div>
                <div class="text-[10px] text-slate-500 font-medium">Flagged / Revisi</div>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 text-center">
                <div class="text-xl font-bold text-[#5744C1]">{{ $operationalMetrics['on_relay'] }}</div>
                <div class="text-[10px] text-slate-500 font-medium">Model AI Siap</div>
            </div>
        </div>
    </div>

    <!-- Tabel Rekapitulasi Sensor Film -->
    <div class="bg-white rounded-2xl border border-[#C1CDD4]/60 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-[#2C2C33]">Tabel Rekapitulasi Sensor Film</h3>
                <p class="text-xs text-slate-500">Rekapitulasi resmi penggolongan usia penonton berdasarkan data aktual database</p>
            </div>
            <span class="text-xs font-semibold px-3 py-1 bg-blue-50 text-[#003F85] rounded-full">
                UU No. 33/2009
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead class="bg-slate-50 text-xs font-semibold text-slate-600 uppercase tracking-wider border-b border-[#C1CDD4]/60">
                    <tr>
                        <th class="px-6 py-3.5">Kategori Usia</th>
                        <th class="px-6 py-3.5">Target Penonton</th>
                        <th class="px-6 py-3.5">Jumlah Judul Film</th>
                        <th class="px-6 py-3.5">Persentase (%)</th>
                        <th class="px-6 py-3.5 text-right">Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @foreach([
                        ['key' => 'su', 'label' => 'Semua Umur (SU)', 'desc' => 'Penonton Semua Umur (Ramah Keluarga)'],
                        ['key' => 'r13', 'label' => 'Remaja 13 Tahun (R13)', 'desc' => 'Remaja Usia 13 Tahun ke Atas'],
                        ['key' => 'd17', 'label' => 'Dewasa 17 Tahun (D17)', 'desc' => 'Dewasa Usia 17 Tahun ke Atas'],
                        ['key' => 'd21', 'label' => 'Dewasa 21 Tahun (D21)', 'desc' => 'Dewasa Khusus Usia 21 Tahun ke Atas'],
                    ] as $row)
                    @php $r = $stats[$row['key']]; @endphp
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="px-6 py-4 font-semibold flex items-center gap-2" style="color:{{ $r['color'] }}">
                            <span class="w-6 h-6 rounded-md text-white flex items-center justify-center text-xs font-bold" style="background:{{ $r['color'] }}">{{ $r['badge'] }}</span>
                            <span>{{ $row['label'] }}</span>
                        </td>
                        <td class="px-6 py-4 text-xs">{{ $row['desc'] }}</td>
                        <td class="px-6 py-4 font-mono font-bold text-[#2C2C33]">{{ number_format($r['count'], 0, ',', '.') }} Judul</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-xs" style="color:{{ $r['color'] }}">{{ number_format($r['percentage'], 1) }}%</span>
                                <div class="w-24 bg-slate-100 h-2 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full" style="width: {{ $r['percentage'] }}%; background:{{ $r['color'] }}"></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('riwayat.index', ['rating' => $r['badge']]) }}" class="text-xs text-[#003F85] hover:underline font-semibold">Lihat Judul &rarr;</a>
                        </td>
                    </tr>
                    @endforeach
                    <tr class="bg-slate-50 font-bold border-t-2 border-slate-200">
                        <td class="px-6 py-4 text-[#003F85]">TOTAL KESELURUHAN</td>
                        <td class="px-6 py-4 text-xs text-slate-500">Data Aktif CMS LSF RI</td>
                        <td class="px-6 py-4 font-mono text-base text-[#2C2C33]">{{ number_format($stats['total_materi'], 0, ',', '.') }} Judul</td>
                        <td class="px-6 py-4 font-mono text-[#003F85]">{{ $stats['total_materi'] > 0 ? '100.0 %' : '0.0 %' }}</td>
                        <td class="px-6 py-4 text-right">
                            <span class="text-xs text-emerald-600 font-semibold">Real-Time</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
