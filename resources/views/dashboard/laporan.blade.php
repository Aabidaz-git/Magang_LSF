@extends('layouts.app')

@section('title', 'Laporan — Statistik & Visualisasi Grafik Agregat')

@section('content')
<div class="space-y-6">

    <!-- Header Laporan -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-black text-[#2C2C33] tracking-tight">
                Laporan Klasifikasi Video
            </h1>
            <p class="text-xs text-slate-500">
                Visualisasi metrik operasional real-time dari database LSF dan status konektor API e-SIAS Kemenbud RI.
            </p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <a href="{{ route('laporan.sync-esias') }}" class="px-3.5 py-2 rounded-xl bg-white border border-[#C1CDD4] text-[#003F85] hover:bg-blue-50 text-xs font-semibold flex items-center gap-1.5 shadow-xs">
                <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                <span>Uji Sinkronisasi e-SIAS</span>
            </a>
            <button onclick="window.print()" class="px-3.5 py-2 rounded-xl bg-white border border-[#C1CDD4] text-[#2C2C33] hover:bg-slate-50 text-xs font-semibold flex items-center gap-1.5 shadow-xs">
                <i data-lucide="printer" class="w-4 h-4 text-slate-500"></i>
                <span>Cetak Laporan</span>
            </button>
            <a href="{{ route('riwayat.master-json') }}" class="px-4 py-2 rounded-xl bg-[#003F85] text-white hover:bg-[#00336D] text-xs font-bold flex items-center gap-1.5 shadow-sm">
                <i data-lucide="download" class="w-4 h-4 text-[#26B1EB]"></i>
                <span>Download Master JSON</span>
            </a>
        </div>
    </div>

    <!-- Status Integrasi Real-Time e-SIAS -->
    <div class="p-4 rounded-2xl border {{ $esiasStatus['connected'] ? 'bg-teal-50/70 border-teal-200' : 'bg-blue-50/60 border-blue-200' }} flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div class="flex items-start gap-3">
            <div class="w-9 h-9 rounded-xl {{ $esiasStatus['connected'] ? 'bg-[#1899A3]' : 'bg-[#003F85]' }} text-white flex items-center justify-center shrink-0 mt-0.5">
                <i data-lucide="{{ $esiasStatus['connected'] ? 'check-circle-2' : 'database' }}" class="w-4 h-4"></i>
            </div>
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="text-xs font-bold text-[#2C2C33]">{{ $esiasStatus['status_label'] }}</span>
                    <span class="text-[10px] font-mono px-2 py-0.5 rounded bg-white border border-slate-200 text-slate-500">
                        Dicek: {{ $esiasStatus['checked_at'] }}
                    </span>
                </div>
                <p class="text-[11px] text-slate-600 mt-0.5 leading-relaxed">
                    {{ $esiasStatus['message'] }}
                </p>
            </div>
        </div>
        <a href="{{ $esiasStatus['portal_url'] }}" target="_blank" rel="noopener noreferrer"
           class="px-3 py-1.5 rounded-xl bg-white border border-[#C1CDD4] text-xs font-semibold text-[#003F85] hover:bg-slate-50 shrink-0 inline-flex items-center gap-1.5">
            <span>Portal e-SIAS</span>
            <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
        </a>
    </div>

    <!-- 4 Kartu Ringkasan Medium Tayang Sensor -->
    <div class="bg-white p-6 rounded-2xl border border-[#C1CDD4]/60 shadow-xs">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-blue-50 text-[#003F85] flex items-center justify-center">
                    <i data-lucide="file-bar-chart" class="w-4 h-4"></i>
                </span>
                <div>
                    <h2 class="text-base font-bold text-[#2C2C33]">Ringkasan Laporan Sensor</h2>
                    <span class="text-xs text-slate-400">Akumulasi seluruh media penayangan resmi (real-time database)</span>
                </div>
            </div>
            <a href="{{ route('laporan.detail') }}" class="text-xs font-bold text-[#003F85] hover:text-[#26B1EB] flex items-center gap-1">
                <span>Lihat Detail Rekap</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Total Data -->
            <div class="p-4 rounded-xl border border-slate-200/80 bg-slate-50/50 flex items-center gap-4 hover:border-[#003F85]/40 transition-colors">
                <div class="w-12 h-12 rounded-xl bg-[#003F85]/10 text-[#003F85] flex items-center justify-center shrink-0">
                    <i data-lucide="layers" class="w-6 h-6"></i>
                </div>
                <div>
                    <span class="text-xs text-slate-500 font-medium block">Total Materi</span>
                    <span class="text-2xl font-black text-[#2C2C33]">{{ $mediaSummary['total']['count'] }}</span>
                    <span class="text-[11px] font-semibold text-emerald-600 block mt-0.5">
                        {{ $mediaSummary['total']['trend'] }}
                    </span>
                </div>
            </div>

            <!-- Layar Lebar (Bioskop) -->
            <div class="p-4 rounded-xl border border-slate-200/80 bg-slate-50/50 flex items-center gap-4 hover:border-[#003F85]/40 transition-colors">
                <div class="w-12 h-12 rounded-xl bg-amber-500/10 text-amber-600 flex items-center justify-center shrink-0">
                    <i data-lucide="projector" class="w-6 h-6"></i>
                </div>
                <div>
                    <span class="text-xs text-slate-500 font-medium block">Layar Lebar</span>
                    <span class="text-2xl font-black text-[#2C2C33]">{{ $mediaSummary['layar_lebar']['count'] }}</span>
                    <span class="text-[11px] font-semibold text-emerald-600 block mt-0.5">
                        {{ $mediaSummary['layar_lebar']['trend'] }}
                    </span>
                </div>
            </div>

            <!-- Televisi -->
            <div class="p-4 rounded-xl border border-slate-200/80 bg-slate-50/50 flex items-center gap-4 hover:border-[#003F85]/40 transition-colors">
                <div class="w-12 h-12 rounded-xl bg-blue-500/10 text-[#003F85] flex items-center justify-center shrink-0">
                    <i data-lucide="tv" class="w-6 h-6"></i>
                </div>
                <div>
                    <span class="text-xs text-slate-500 font-medium block">Televisi</span>
                    <span class="text-2xl font-black text-[#2C2C33]">{{ $mediaSummary['televisi']['count'] }}</span>
                    <span class="text-[11px] font-semibold text-emerald-600 block mt-0.5">
                        {{ $mediaSummary['televisi']['trend'] }}
                    </span>
                </div>
            </div>

            <!-- JTI (Streaming / OTT) -->
            <div class="p-4 rounded-xl border border-slate-200/80 bg-slate-50/50 flex items-center gap-4 hover:border-[#003F85]/40 transition-colors">
                <div class="w-12 h-12 rounded-xl bg-purple-500/10 text-[#5744C1] flex items-center justify-center shrink-0">
                    <i data-lucide="wifi" class="w-6 h-6"></i>
                </div>
                <div>
                    <span class="text-xs text-slate-500 font-medium block">JTI (Streaming)</span>
                    <span class="text-2xl font-black text-[#2C2C33]">{{ $mediaSummary['jti']['count'] }}</span>
                    <span class="text-[11px] font-semibold text-emerald-600 block mt-0.5">
                        {{ $mediaSummary['jti']['trend'] }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- 2 Kolom Visualisasi: Bar Chart Usia + Pie Chart Genre -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Grafik Batang: Sebaran Klasifikasi Usia -->
        <div class="lg:col-span-6 bg-white p-6 rounded-2xl border border-[#C1CDD4]/60 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between mb-4 border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-base font-bold text-[#2C2C33]">Sebaran Klasifikasi Usia</h3>
                    <p class="text-xs text-slate-400">Distribusi kuantitas judul film berdasarkan rating usia</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 bg-slate-100 rounded-lg text-slate-600">Grafik Batang</span>
            </div>

            <div class="space-y-4 my-2">
                @foreach($ageDistribution as $bar)
                <div class="space-y-1">
                    <div class="flex items-center justify-between text-xs font-semibold">
                        <span class="text-slate-700 flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $bar['color'] }}"></span>
                            {{ $bar['label'] }}
                        </span>
                        <span class="font-mono text-[#2C2C33]">{{ $bar['count'] }} Judul ({{ $bar['percentage'] }}%)</span>
                    </div>
                    <div class="w-full bg-slate-100 h-3 rounded-full overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-500"
                             style="width: {{ $bar['percentage'] }}%; background-color: {{ $bar['color'] }}"></div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 text-[11px] text-slate-500 mt-4 flex items-center justify-between">
                <span>Total sampel film: {{ number_format($totalCount, 0, ',', '.') }}</span>
                <span>Standar: PP No. 18/2014</span>
            </div>
        </div>

        <!-- Grafik Pie / Lingkaran: Distribusi Genre Konten -->
        <div class="lg:col-span-6 bg-white p-6 rounded-2xl border border-[#C1CDD4]/60 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between mb-4 border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-base font-bold text-[#2C2C33]">Distribusi Genre Film</h3>
                    <p class="text-xs text-slate-400">Komposisi persentase tema materi sensor real-time</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 bg-slate-100 rounded-lg text-slate-600">Grafik Pie</span>
            </div>

            @if(empty($genreDistribution))
            <div class="py-12 text-center text-xs text-slate-400">
                <i data-lucide="pie-chart" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                Belum ada data film di database untuk membentuk distribusi genre.
            </div>
            @else
            <div class="my-4 flex flex-col sm:flex-row items-center justify-center gap-6">
                <div class="relative w-40 h-40 rounded-full shrink-0 shadow-sm"
                     style="background: {{ $pieGradient }};">
                     <div class="absolute inset-4 rounded-full bg-white flex items-center justify-center">
                         <span class="text-xs font-bold text-slate-700">{{ count($genreDistribution) }} Genre</span>
                     </div>
                </div>

                <div class="space-y-2 text-xs flex-1 w-full">
                    @foreach($genreDistribution as $item)
                    <div class="flex items-center justify-between p-1.5 rounded-lg hover:bg-slate-50 transition-colors">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full" style="background-color: {{ $item['color'] }}"></span>
                            <span class="font-medium text-slate-700">{{ $item['genre'] }} ({{ $item['count'] }})</span>
                        </div>
                        <span class="font-mono font-bold text-[#2C2C33]">{{ $item['percentage'] }}%</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 text-[11px] text-slate-500 mt-4 flex items-center justify-between">
                <span>Terbanyak: {{ $genreDistribution[0]['genre'] }} ({{ $genreDistribution[0]['percentage'] }}%)</span>
                @php $lastGenre = $genreDistribution[count($genreDistribution) - 1]; @endphp
                <span>Terkecil: {{ $lastGenre['genre'] }} ({{ $lastGenre['percentage'] }}%)</span>
            </div>
            @endif
        </div>

    </div>

</div>
@endsection
