@extends('layouts.admin')

@section('title', 'Log Aktivitas Pengguna')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#003F85]">Dashboard</a>
                <span>/</span>
                <span class="text-[#2C2C33] font-semibold">Log Aktivitas</span>
            </div>
            <h1 class="text-2xl font-extrabold text-[#2C2C33] tracking-tight mt-1">
                Jejak Audit Aktivitas Pengguna
            </h1>
            <p class="text-sm text-slate-500">
                Pemantauan kronologis arus interaksi pengguna, akses modul, dan alamat IP
            </p>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-white p-4 rounded-2xl border border-[#C1CDD4]/50 shadow-xs">
        <form method="GET" action="{{ route('admin.activity-logs') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-5 relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3 pointer-events-none"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama pengguna atau rincian..."
                       class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">
            </div>

            <div class="md:col-span-3">
                <select name="role" class="w-full px-3 py-2 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">
                    <option value="">Semua Peran (Role)</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="tenaga_sensor" {{ request('role') === 'tenaga_sensor' ? 'selected' : '' }}>Tenaga Sensor</option>
                    <option value="pengunjung" {{ request('role') === 'pengunjung' ? 'selected' : '' }}>Pengunjung</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <select name="module" class="w-full px-3 py-2 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">
                    <option value="">Semua Modul</option>
                    <option value="Admin" {{ request('module') === 'Admin' ? 'selected' : '' }}>Admin</option>
                    <option value="Tenaga Sensor" {{ request('module') === 'Tenaga Sensor' ? 'selected' : '' }}>Tenaga Sensor</option>
                    <option value="Pengunjung" {{ request('module') === 'Pengunjung' ? 'selected' : '' }}>Pengunjung</option>
                    <option value="Auth" {{ request('module') === 'Auth' ? 'selected' : '' }}>Auth</option>
                </select>
            </div>

            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 py-2 px-3 rounded-xl bg-[#003F85] text-white text-xs font-semibold hover:bg-[#00336D] transition-colors">
                    Filter
                </button>
                <a href="{{ route('admin.activity-logs') }}" class="py-2 px-3 rounded-xl border border-slate-200 text-slate-600 text-xs font-semibold hover:bg-slate-100 transition-colors text-center">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Tabel Log --}}
    <div class="bg-white rounded-2xl border border-[#C1CDD4]/50 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="py-3 px-4">Waktu (WIB)</th>
                        <th class="py-3 px-4">Pengguna</th>
                        <th class="py-3 px-4">Role</th>
                        <th class="py-3 px-4">Metode &middot; Aksi</th>
                        <th class="py-3 px-4">Modul</th>
                        <th class="py-3 px-4">Rincian Akses</th>
                        <th class="py-3 px-4 font-mono">IP Address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($logs as $log)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="py-3 px-4 font-mono text-slate-400">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                        <td class="py-3 px-4 font-semibold text-[#2C2C33]">{{ $log->user_name }}</td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $log->user_role === 'admin' ? 'bg-red-50 text-[#C8282E]' : ($log->user_role === 'tenaga_sensor' ? 'bg-blue-50 text-[#003F85]' : 'bg-slate-100 text-slate-600') }}">
                                {{ $log->user_role }}
                            </span>
                        </td>
                        <td class="py-3 px-4 font-mono font-bold">{{ $log->action }}</td>
                        <td class="py-3 px-4">{{ $log->module ?? '-' }}</td>
                        <td class="py-3 px-4 font-mono text-[11px] text-slate-600">{{ $log->description }}</td>
                        <td class="py-3 px-4 font-mono text-slate-400">{{ $log->ip_address }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-400">Tidak ada log aktivitas yang cocok dengan pencarian.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $logs->links() }}
        </div>
        @endif
    </div>

</div>
@endsection

