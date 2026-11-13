@extends('layouts.admin')

@section('title', 'Manajemen Data Film')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#003F85]">Dashboard</a>
                <span>/</span>
                <span class="text-[#2C2C33] font-semibold">Data Film</span>
            </div>
            <h1 class="text-2xl font-extrabold text-[#2C2C33] tracking-tight mt-1">
                Kelola Seluruh Data Film
            </h1>
            <p class="text-sm text-slate-500">
                Basis data master materi sensor film, arsip penetapan rating, dan riwayat pemohon
            </p>
        </div>

        <div>
            <a href="{{ route('admin.export-csv') }}"
               class="px-4 py-2.5 rounded-xl bg-[#003F85] hover:bg-[#00336D] text-white text-xs font-semibold flex items-center gap-2 shadow-sm transition-colors">
                <i data-lucide="download" class="w-4 h-4 text-[#26B1EB]"></i>
                <span>Ekspor Master CSV</span>
            </a>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-white p-4 rounded-2xl border border-[#C1CDD4]/50 shadow-xs">
        <form method="GET" action="{{ route('admin.films') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-5 relative">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3 pointer-events-none"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari Judul Film atau ID Tiket..."
                       class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">
            </div>

            <div class="md:col-span-3">
                <select name="rating" class="w-full px-3 py-2 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">
                    <option value="">Semua Rating Usia</option>
                    <option value="SU" {{ request('rating') === 'SU' ? 'selected' : '' }}>Semua Umur (SU)</option>
                    <option value="13+" {{ request('rating') === '13+' ? 'selected' : '' }}>Remaja 13+</option>
                    <option value="17+" {{ request('rating') === '17+' ? 'selected' : '' }}>Dewasa 17+</option>
                    <option value="21+" {{ request('rating') === '21+' ? 'selected' : '' }}>Dewasa Ketat 21+</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <select name="status" class="w-full px-3 py-2 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">
                    <option value="">Semua Status</option>
                    <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Diajukan</option>
                    <option value="under_review" {{ request('status') === 'under_review' ? 'selected' : '' }}>Ditelaah</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Lulus / Selesai</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="flex-1 py-2 px-3 rounded-xl bg-[#003F85] text-white text-xs font-semibold hover:bg-[#00336D] transition-colors">
                    Filter
                </button>
                <a href="{{ route('admin.films') }}" class="py-2 px-3 rounded-xl border border-slate-200 text-slate-600 text-xs font-semibold hover:bg-slate-100 transition-colors text-center">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Tabel Film --}}
    <div class="bg-white rounded-2xl border border-[#C1CDD4]/50 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 font-semibold uppercase tracking-wider text-[10px]">
                    <tr>
                        <th class="py-3 px-4">Tiket ID</th>
                        <th class="py-3 px-4">Judul Film</th>
                        <th class="py-3 px-4">Pemohon</th>
                        <th class="py-3 px-4">Medium &middot; Durasi</th>
                        <th class="py-3 px-4">Rating Resmi</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Verifikator</th>
                        <th class="py-3 px-4 text-right">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($films as $film)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="py-3 px-4 font-mono font-semibold text-[#003F85]">{{ $film->ticket_id }}</td>
                        <td class="py-3 px-4 font-bold text-[#2C2C33]">{{ $film->title }}</td>
                        <td class="py-3 px-4 text-slate-600">
                            {{ $film->submitted_by_organization ?? ($film->submitter->name ?? 'Mandiri') }}
                        </td>
                        <td class="py-3 px-4">{{ $film->medium }} &middot; {{ $film->duration }}</td>
                        <td class="py-3 px-4">
                            @if($film->final_rating)
                                @include('components.rating-badge', ['rating' => $film->final_rating, 'size' => 'sm'])
                            @else
                                <span class="text-slate-400 italic">Menunggu Sidang</span>
                            @endif
                        </td>
                        <td class="py-3 px-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-semibold"
                                  style="background: {{ $film->submission_status_color }}15; color: {{ $film->submission_status_color }};">
                                <span class="w-1.5 h-1.5 rounded-full" style="background: {{ $film->submission_status_color }};"></span>
                                {{ $film->submission_status_label }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-slate-500">{{ $film->reviewer_name ?? '-' }}</td>
                        <td class="py-3 px-4 text-right space-x-2">
                            <a href="{{ route('klasifikasi.show', $film->id) }}"
                               class="text-[#003F85] hover:text-[#26B1EB] font-semibold">
                                Adegan
                            </a>
                            <form action="{{ route('admin.films.destroy', $film->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data film ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 font-semibold cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-12 text-center text-slate-400">Tidak ada film yang cocok dengan kriteria.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($films->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $films->links() }}
        </div>
        @endif
    </div>

</div>
@endsection

