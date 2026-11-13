@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#003F85]">Dashboard</a>
                <span>/</span>
                <span class="text-[#2C2C33] font-semibold">Pengguna</span>
            </div>
            <h1 class="text-2xl font-extrabold text-[#2C2C33] tracking-tight mt-1">
                Kelola Pengguna Sistem
            </h1>
            <p class="text-sm text-slate-500">
                Manajemen akun Admin, Tenaga Sensor, dan Pengunjung / Produser
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            {{-- Tombol Buka Modal Import CSV --}}
            <button type="button" onclick="document.getElementById('importModal').classList.remove('hidden')"
                    class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-[#003F85] text-xs font-semibold flex items-center gap-2 transition-colors">
                <i data-lucide="file-up" class="w-4 h-4"></i>
                <span>Import CSV/Excel</span>
            </button>

            {{-- Tombol Tambah Manual --}}
            <a href="{{ route('admin.users.create') }}"
               class="px-4 py-2.5 rounded-xl bg-[#003F85] hover:bg-[#00336D] text-white text-xs font-semibold flex items-center gap-2 shadow-sm transition-colors">
                <i data-lucide="user-plus" class="w-4 h-4"></i>
                <span>Tambah Pengguna</span>
            </a>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-white p-4 rounded-2xl border border-[#C1CDD4]/50 shadow-xs">
        <form method="GET" action="{{ route('admin.users') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-5 relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3 pointer-events-none"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama, email, atau NIP..."
                       class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">
            </div>

            <div class="md:col-span-3">
                <select name="role" class="w-full px-3 py-2 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">
                    <option value="">Semua Peran (Role)</option>
                    <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                    <option value="tenaga_sensor" {{ request('role') === 'tenaga_sensor' ? 'selected' : '' }}>Tenaga Sensor</option>
                    <option value="pengunjung" {{ request('role') === 'pengunjung' ? 'selected' : '' }}>Pengunjung</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <select name="status" class="w-full px-3 py-2 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 py-2 px-3 rounded-xl bg-[#003F85] text-white text-xs font-semibold hover:bg-[#00336D] transition-colors">
                    Filter
                </button>
                <a href="{{ route('admin.users') }}" class="py-2 px-3 rounded-xl border border-slate-200 text-slate-600 text-xs font-semibold hover:bg-slate-100 transition-colors text-center">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Tabel Pengguna --}}
    <div class="bg-white rounded-2xl border border-[#C1CDD4]/50 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="py-3 px-4">Pengguna</th>
                        <th class="py-3 px-4">Peran (Role)</th>
                        <th class="py-3 px-4">NIP / Identitas</th>
                        <th class="py-3 px-4">Lembaga / Perusahaan</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Terdaftar</th>
                        <th class="py-3 px-4 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($users as $user)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="py-3 px-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-[#003F85] text-white flex items-center justify-center font-bold text-xs">
                                    {{ $user->initials }}
                                </div>
                                <div>
                                    <span class="font-bold text-[#2C2C33] block">{{ $user->name }}</span>
                                    <span class="text-[11px] text-slate-400 font-mono">{{ $user->email }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 px-4">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $user->role === 'admin' ? 'bg-red-50 text-[#C8282E]' : ($user->role === 'tenaga_sensor' ? 'bg-blue-50 text-[#003F85]' : 'bg-slate-100 text-slate-700') }}">
                                {{ $user->role_label }}
                            </span>
                        </td>
                        <td class="py-3 px-4 font-mono text-slate-600">{{ $user->nip ?? '-' }}</td>
                        <td class="py-3 px-4">{{ $user->organization ?? '-' }}</td>
                        <td class="py-3 px-4">
                            @if($user->is_active)
                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-teal-50 text-[#1899A3]">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#1899A3]"></span>
                                Aktif
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-400">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                Nonaktif
                            </span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-slate-400">{{ $user->created_at->format('d/m/Y') }}</td>
                        <td class="py-3 px-4 text-right space-x-2">
                            <a href="{{ route('admin.users.edit', $user->id) }}"
                               class="text-[#003F85] hover:text-[#26B1EB] font-semibold">
                                Edit
                            </a>
                            @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pengguna ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 font-semibold cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-400">Tidak ada data pengguna.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $users->links() }}
        </div>
        @endif
    </div>

</div>

{{-- Modal Import CSV --}}
<div id="importModal" class="fixed inset-0 bg-black/50 backdrop-blur-xs z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-sm font-bold text-[#2C2C33]">Import Pengguna via Berkas CSV</h3>
            <button type="button" onclick="document.getElementById('importModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <p class="text-xs text-slate-500">
            Unggah berkas CSV dengan format kolom: <code class="font-mono text-[#003F85] bg-slate-100 px-1 py-0.5 rounded">name,email,role,nip,organization,password</code>
        </p>

        <form action="{{ route('admin.users.import-csv') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <input type="file" name="csv_file" accept=".csv,.txt,.xlsx" required
                       class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#003F85] file:text-white hover:file:bg-[#00336D]">
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('importModal').classList.add('hidden')"
                        class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-[#003F85] text-white text-xs font-semibold hover:bg-[#00336D]">
                    Unggah &amp; Import
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

