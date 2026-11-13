@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-[#C8282E]">
                    Administrator Penuh
                </span>
                <span class="text-xs text-slate-400">Selamat datang, {{ auth()->user()->name }}</span>
            </div>
            <h1 class="text-2xl lg:text-3xl font-extrabold text-[#2C2C33] tracking-tight mt-1">
                Panel Kendali Pusat CMS LSF RI
            </h1>
            <p class="text-sm text-slate-500">
                Pusat pengawasan sistem, manajemen akun pengguna, arsip sensor, dan ekspor berkas data nasional
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.export-csv') }}"
               class="px-4 py-2.5 rounded-xl bg-[#003F85] hover:bg-[#00336D] text-white text-xs font-semibold flex items-center gap-2 shadow-sm transition-colors">
                <i data-lucide="download" class="w-4 h-4 text-[#26B1EB]"></i>
                <span>Ekspor CSV Data Tahunan</span>
            </a>
            <a href="{{ route('admin.users.create') }}"
               class="px-4 py-2.5 rounded-xl bg-white border border-[#C1CDD4] text-[#2C2C33] hover:bg-slate-50 text-xs font-semibold flex items-center gap-2 shadow-xs transition-colors">
                <i data-lucide="user-plus" class="w-4 h-4 text-[#003F85]"></i>
                <span>Tambah Pengguna</span>
            </a>
        </div>
    </div>

    {{-- Kartu Metrik Utama Admin --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="p-5 rounded-2xl bg-white border border-[#C1CDD4]/50 shadow-xs">
            <div class="flex items-center justify-between text-slate-500 text-xs font-medium">
                <span>Total Pengguna</span>
                <i data-lucide="users" class="w-4 h-4 text-[#003F85]"></i>
            </div>
            <div class="text-3xl font-black text-[#003F85] mt-2">{{ $stats['total_users'] }}</div>
            <div class="text-[11px] text-slate-400 mt-1 flex items-center gap-2">
                <span>{{ $stats['pengunjung_count'] }} Pengunjung</span> &middot;
                <span>{{ $stats['ts_count'] }} TS</span>
            </div>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-[#C1CDD4]/50 shadow-xs">
            <div class="flex items-center justify-between text-slate-500 text-xs font-medium">
                <span>Total Film Terdaftar</span>
                <i data-lucide="film" class="w-4 h-4 text-[#26B1EB]"></i>
            </div>
            <div class="text-3xl font-black text-[#2C2C33] mt-2">{{ $stats['total_films'] }}</div>
            <span class="text-[11px] text-slate-400 mt-1 block">Dalam database LSF</span>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-[#C1CDD4]/50 shadow-xs">
            <div class="flex items-center justify-between text-slate-500 text-xs font-medium">
                <span>Telah Lulus Sensor</span>
                <i data-lucide="check-circle-2" class="w-4 h-4 text-[#1899A3]"></i>
            </div>
            <div class="text-3xl font-black text-[#1899A3] mt-2">{{ $stats['films_selesai'] }}</div>
            <span class="text-[11px] text-slate-400 mt-1 block">STLS resmi diterbitkan</span>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-[#C1CDD4]/50 shadow-xs">
            <div class="flex items-center justify-between text-slate-500 text-xs font-medium">
                <span>Menunggu Verifikasi</span>
                <i data-lucide="clock" class="w-4 h-4 text-[#DC7634]"></i>
            </div>
            <div class="text-3xl font-black text-[#DC7634] mt-2">{{ $stats['films_pending'] }}</div>
            <span class="text-[11px] text-slate-400 mt-1 block">Dalam antrian sensor</span>
        </div>
    </div>

    {{-- Grid 2 Kolom: Distribusi Rating & Export Filter --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        {{-- Distribusi Rating --}}
        <div class="lg:col-span-6 bg-white p-6 rounded-2xl border border-[#C1CDD4]/50 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h2 class="text-sm font-bold text-[#2C2C33]">Distribusi Klasifikasi Usia Resmi LSF</h2>
                <span class="text-xs text-slate-400">Total data film</span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                {{-- SU --}}
                <div class="p-4 rounded-xl border border-slate-200 text-center flex flex-col items-center">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center font-black text-white text-xs mb-2" style="background:#6BBF4E;">SU</div>
                    <span class="text-xl font-black text-[#2C2C33]">{{ $ratingDistribution['SU'] }}</span>
                    <span class="text-[10px] text-slate-400">Semua Umur</span>
                </div>

                {{-- 13+ --}}
                <div class="p-4 rounded-xl border border-slate-200 text-center flex flex-col items-center">
                    <div class="w-8 h-8 flex items-center justify-center font-black text-white text-xs relative mb-2" style="clip-path:polygon(50% 0%,0% 100%,100% 100%);background:#E8C930;">
                        <span style="margin-top:10px;font-size:9px;">13+</span>
                    </div>
                    <span class="text-xl font-black text-[#2C2C33]">{{ $ratingDistribution['13+'] }}</span>
                    <span class="text-[10px] text-slate-400">Remaja 13+</span>
                </div>

                {{-- 17+ --}}
                <div class="p-4 rounded-xl border border-slate-200 text-center flex flex-col items-center">
                    <div class="w-8 h-8 rounded-sm flex items-center justify-center font-black text-white text-xs mb-2" style="background:#C0392B;">17+</div>
                    <span class="text-xl font-black text-[#2C2C33]">{{ $ratingDistribution['17+'] }}</span>
                    <span class="text-[10px] text-slate-400">Dewasa 17+</span>
                </div>

                {{-- 21+ --}}
                <div class="p-4 rounded-xl border border-slate-200 text-center flex flex-col items-center">
                    <div class="w-8 h-8 flex items-center justify-center font-black text-white text-xs mb-2" style="clip-path:polygon(50% 0%,100% 50%,50% 100%,0% 50%);background:#1a1a1a;">21+</div>
                    <span class="text-xl font-black text-[#2C2C33]">{{ $ratingDistribution['21+'] }}</span>
                    <span class="text-[10px] text-slate-400">Dewasa 21+</span>
                </div>
            </div>
        </div>

        {{-- Ekspor Data Terjadwal --}}
        <div class="lg:col-span-6 bg-white p-6 rounded-2xl border border-[#C1CDD4]/50 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h2 class="text-sm font-bold text-[#2C2C33]">Ekspor Laporan &amp; Data Film</h2>
                <span class="text-xs text-slate-400">Format CSV Resmi</span>
            </div>

            <form action="{{ route('admin.export-csv') }}" method="GET" class="space-y-3">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Pilih Tahun</label>
                        <select name="year" class="w-full px-3 py-2 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33]">
                            @for($y = date('Y'); $y >= 2020; $y--)
                            <option value="{{ $y }}">{{ $y }}</option>
                            @endfor
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Pilih Bulan (Opsional)</label>
                        <select name="month" class="w-full px-3 py-2 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33]">
                            <option value="">Seluruh Bulan (1 Tahun Penuh)</option>
                            @foreach([1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'] as $num => $monthName)
                            <option value="{{ $num }}">{{ $monthName }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#003F85] hover:bg-[#00336D] text-white text-xs font-semibold flex items-center justify-center gap-2 shadow-xs transition-colors">
                    <i data-lucide="download" class="w-4 h-4"></i>
                    <span>Unduh Rekapitulasi Data (CSV)</span>
                </button>
            </form>
        </div>

    </div>

    {{-- Log Aktivitas Terbaru --}}
    <div class="bg-white rounded-2xl border border-[#C1CDD4]/50 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-[#2C2C33]">Arus Log Aktivitas Pengguna (Audit Trail)</h2>
                <p class="text-xs text-slate-500">Pemantauan real-time aktivitas login, akses modul, dan tindakan user</p>
            </div>
            <a href="{{ route('admin.activity-logs') }}" class="text-xs font-semibold text-[#003F85] hover:text-[#26B1EB]">
                Lihat Seluruh Log &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="py-3 px-4">Waktu</th>
                        <th class="py-3 px-4">Nama Pengguna</th>
                        <th class="py-3 px-4">Role</th>
                        <th class="py-3 px-4">Aksi</th>
                        <th class="py-3 px-4">Modul</th>
                        <th class="py-3 px-4">Deskripsi / URL</th>
                        <th class="py-3 px-4 font-mono">Alamat IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($recentActivity as $log)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="py-3 px-4 text-slate-400 font-mono">{{ $log->created_at->format('H:i:s d/m') }}</td>
                        <td class="py-3 px-4 font-semibold text-[#2C2C33]">{{ $log->user_name }}</td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $log->user_role === 'admin' ? 'bg-red-50 text-[#C8282E]' : ($log->user_role === 'tenaga_sensor' ? 'bg-blue-50 text-[#003F85]' : 'bg-slate-100 text-slate-600') }}">
                                {{ $log->user_role }}
                            </span>
                        </td>
                        <td class="py-3 px-4 font-mono font-bold">{{ $log->action }}</td>
                        <td class="py-3 px-4">{{ $log->module ?? '-' }}</td>
                        <td class="py-3 px-4 font-mono text-[11px] text-slate-600 truncate max-w-xs">{{ $log->description }}</td>
                        <td class="py-3 px-4 font-mono text-slate-400">{{ $log->ip_address }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-slate-400">Belum ada riwayat aktivitas yang tercatat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

