@extends($layout)

@section('title', 'Perbandingan Model AI Penyensoran')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-[#003F85] bg-blue-50 px-3 py-1 rounded-full border border-blue-200">
                BENCHMARK MULTI-MODEL AI LSF RI
            </span>
            <h1 class="text-2xl lg:text-3xl font-extrabold text-[#2C2C33] tracking-tight mt-2">
                Perbandingan Model AI Penyensoran Film
            </h1>
            <p class="text-xs text-slate-500 max-w-2xl mt-1">
                Evaluasi keunggulan, jendela konteks durasi (hingga 3 jam), presisi timecode menit &amp; detik, serta performa real-time dari 4 model AI penyensoran pada CMS LSF RI.
            </p>
        </div>

        <a href="{{ auth()->user()?->isTenagaSensor() ? route('ts.klasifikasi') : (auth()->user()?->isAdmin() ? route('admin.klasifikasi') : route('klasifikasi.index')) }}"
           class="px-4 py-2.5 rounded-xl bg-[#003F85] hover:bg-[#00336D] text-white text-xs font-bold flex items-center gap-2 shadow-sm w-max">
            <i data-lucide="upload-cloud" class="w-4 h-4 text-[#26B1EB]"></i>
            <span>Unggah &amp; Uji Film Baru</span>
        </a>
    </div>

    {{-- Kartu Profil 4 Model AI --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">
        @foreach($models as $key => $model)
        @php $stat = $modelStats[$key]; @endphp
        <div class="bg-white rounded-2xl border border-[#C1CDD4]/60 shadow-xs p-5 flex flex-col justify-between space-y-4 hover:border-[#003F85]/50 transition-all">
            <div class="space-y-3">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full text-white inline-block mb-1.5"
                              style="background-color: {{ $model['badge_color'] }}">
                            {{ $model['badge'] }}
                        </span>
                        <h2 class="text-base font-extrabold text-[#2C2C33]">{{ $model['name'] }}</h2>
                        <p class="text-[11px] text-slate-400">{{ $model['vendor'] }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <span class="text-xl font-black text-[#003F85]">{{ $model['overall_accuracy'] }}%</span>
                        <span class="text-[10px] text-slate-400 block">Akurasi</span>
                    </div>
                </div>

                {{-- Spesifikasi Inti --}}
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 space-y-1.5 text-[11px]">
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-400">Konteks Maks:</span>
                        <span class="font-semibold text-[#2C2C33] text-right">{{ $model['max_duration_minutes'] }} Menit (3 Jam)</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-400">Presisi Waktu:</span>
                        <span class="font-mono font-bold text-[#1899A3]">{{ $model['timecode_precision'] }}</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-400">Kecepatan:</span>
                        <span class="font-semibold text-slate-700">{{ $model['processing_speed'] }}</span>
                    </div>
                </div>

                {{-- Kelebihan --}}
                <div>
                    <h3 class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 mb-1.5">Keunggulan Utama</h3>
                    <ul class="space-y-1 text-[11px] text-slate-600">
                        @foreach($model['strengths'] as $str)
                        <li class="flex items-start gap-1.5">
                            <span class="text-emerald-600 font-bold">+</span>
                            <span>{{ $str }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Keterbatasan --}}
                <div>
                    <h3 class="text-[10px] font-bold uppercase tracking-wider text-amber-700 mb-1">Catatan / Batasan</h3>
                    <ul class="space-y-1 text-[11px] text-slate-500">
                        @foreach($model['limitations'] as $lim)
                        <li class="flex items-start gap-1.5">
                            <span class="text-amber-600 font-bold">&bull;</span>
                            <span>{{ $lim }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- Statistik Real-Time dari Database --}}
            <div class="pt-3 border-t border-slate-100 space-y-2">
                <div class="text-[10px] font-bold text-slate-400 uppercase">Statistik Real-Time Database</div>
                <div class="grid grid-cols-2 gap-2 text-center text-[11px]">
                    <div class="p-2 rounded-lg bg-slate-50">
                        <span class="font-extrabold text-[#2C2C33] block">{{ $stat['videos_count'] }}</span>
                        <span class="text-[10px] text-slate-400">Film Dianalisis</span>
                    </div>
                    <div class="p-2 rounded-lg bg-slate-50">
                        <span class="font-extrabold text-[#003F85] block">{{ $stat['scenes_count'] }}</span>
                        <span class="text-[10px] text-slate-400">Segmen Deteksi</span>
                    </div>
                    <div class="p-2 rounded-lg bg-slate-50">
                        <span class="font-extrabold text-[#1899A3] block">{{ $stat['avg_confidence'] !== null ? $stat['avg_confidence'] . '%' : '-' }}</span>
                        <span class="text-[10px] text-slate-400">Avg Confidence</span>
                    </div>
                    <div class="p-2 rounded-lg bg-slate-50">
                        <span class="font-extrabold text-[#DC7634] block">{{ $stat['agreement_rate'] !== null ? $stat['agreement_rate'] . '%' : '-' }}</span>
                        <span class="text-[10px] text-slate-400">Cocok dgn LSF</span>
                    </div>
                </div>
                <p class="text-[10px] text-slate-500 pt-1">
                    <b>Rekomendasi:</b> {{ $model['best_for'] }}
                </p>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Matriks Perbandingan Akurasi Per Kategori Sensor PP No. 18/2014 --}}
    <div class="bg-white rounded-2xl border border-[#C1CDD4]/60 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-bold text-[#2C2C33]">Matriks Perbandingan Akurasi Berdasarkan Kriteria Sensor LSF</h2>
                <p class="text-xs text-slate-500">Perbandingan kemampuan deteksi tiap model terhadap 5 dimensi muatan sensitif (UU No. 33/2009)</p>
            </div>
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-blue-50 text-[#003F85]">Standar PP No. 18/2014</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead class="bg-slate-50 text-[11px] font-bold text-slate-600 uppercase tracking-wider border-b border-[#C1CDD4]/60">
                    <tr>
                        <th class="px-5 py-3.5">Model AI</th>
                        <th class="px-5 py-3.5">Arsitektur Konteks</th>
                        <th class="px-5 py-3.5">Kekerasan &amp; Senjata</th>
                        <th class="px-5 py-3.5">Kesusilaan</th>
                        <th class="px-5 py-3.5">Narkotika / Rokok</th>
                        <th class="px-5 py-3.5">Dialog &amp; SARA</th>
                        <th class="px-5 py-3.5">Horor &amp; Ketegangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @foreach($models as $model)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-4 font-bold text-[#2C2C33]">
                            {{ $model['name'] }}
                            <span class="block text-[10px] font-normal text-slate-400">{{ $model['processing_speed'] }}</span>
                        </td>
                        <td class="px-5 py-4 text-[11px] text-slate-600 max-w-xs">{{ $model['context_window'] }}</td>
                        @foreach(['kekerasan', 'kesusilaan', 'narkotika', 'dialog_sara', 'horor_ketegangan'] as $dim)
                        @php $val = $model['category_scores'][$dim]; @endphp
                        <td class="px-5 py-4 font-mono">
                            <span class="font-bold {{ $val >= 96 ? 'text-[#1899A3]' : ($val >= 93 ? 'text-[#003F85]' : 'text-slate-700') }}">
                                {{ number_format($val, 1) }}%
                            </span>
                            <div class="w-16 bg-slate-100 h-1.5 rounded-full overflow-hidden mt-1">
                                <div class="h-full rounded-full" style="width: {{ $val }}%; background-color: {{ $model['badge_color'] }}"></div>
                            </div>
                        </td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Simulasi & Uji Perbandingan Langsung pada Film di Database --}}
    <div class="bg-white rounded-2xl border border-[#C1CDD4]/60 shadow-xs p-6 space-y-5">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-100 pb-4">
            <div>
                <h2 class="text-base font-bold text-[#2C2C33]">Uji Perbandingan Langsung pada Film Terdaftar</h2>
                <p class="text-xs text-slate-500">Pilih film dari database untuk membandingkan skor keyakinan, estimasi waktu proses, dan menjalankan model AI pilihan.</p>
            </div>

            @if($videos->isNotEmpty())
            <form method="GET" class="flex items-center gap-2">
                <select name="video_id" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-[#C1CDD4] bg-slate-50 text-xs font-semibold text-[#2C2C33]">
                    @foreach($videos as $v)
                    <option value="{{ $v->id }}" {{ $selectedVideo && $selectedVideo->id === $v->id ? 'selected' : '' }}>
                        {{ $v->ticket_id }} — {{ $v->title }} ({{ $v->duration }})
                    </option>
                    @endforeach
                </select>
            </form>
            @endif
        </div>

        @if($selectedVideo && $comparisonResult)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($comparisonResult as $mKey => $res)
            @php
                $isActive = ($selectedVideo->ai_model ?? 'qwen-vl') === $mKey;
            @endphp
            <div class="p-4 rounded-2xl border-2 {{ $isActive ? 'border-[#003F85] bg-blue-50/40' : 'border-slate-200 bg-slate-50/40' }} space-y-3 flex flex-col justify-between">
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-[#2C2C33]">{{ $res['short_name'] }}</span>
                        @if($isActive)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#003F85] text-white">Aktif</span>
                        @endif
                    </div>
                    <div class="text-2xl font-black text-[#003F85]">{{ $res['confidence_rate'] }}%</div>
                    <div class="text-[11px] text-slate-600 space-y-1">
                        <div>Rekomendasi: <b>{{ $res['recommended_rating'] }}</b></div>
                        <div>Estimasi Proses: <b>±{{ $res['estimated_minutes'] }} menit</b></div>
                        <div>Presisi Segmen: <b class="font-mono">{{ $res['timecode_precision'] }}</b></div>
                    </div>
                </div>

                <form action="{{ route('ai.benchmark') }}" method="POST">
                    @csrf
                    <input type="hidden" name="video_id" value="{{ $selectedVideo->id }}">
                    <input type="hidden" name="ai_model" value="{{ $mKey }}">
                    <button type="submit"
                            class="w-full py-2 px-3 rounded-xl text-xs font-bold transition-colors cursor-pointer {{ $isActive ? 'bg-[#003F85] text-white' : 'bg-white border border-[#003F85] text-[#003F85] hover:bg-[#003F85] hover:text-white' }}">
                        {{ $isActive ? 'Jalankan Ulang Model Ini' : 'Terapkan Model Ini' }}
                    </button>
                </form>
            </div>
            @endforeach
        </div>
        @else
        <div class="py-10 text-center text-xs text-slate-400">
            Belum ada film yang terdaftar di database. Unggah film terlebih dahulu melalui menu Klasifikasi Video atau Ajukan Film untuk melihat benchmark per film.
        </div>
        @endif
    </div>

</div>
@endsection
