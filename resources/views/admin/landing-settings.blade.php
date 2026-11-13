@extends('layouts.admin')

@section('title', 'Pengaturan Landing Page')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-xs text-slate-400">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-[#003F85]">Dashboard</a>
        <span>/</span>
        <span class="text-[#2C2C33] font-semibold">Pengaturan Landing Page</span>
    </div>

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-extrabold text-[#2C2C33] tracking-tight">Pengaturan Halaman Depan (Landing Page)</h1>
        <p class="text-xs text-slate-500 mt-1">
            Kelola teks judul hero, pengumuman, pengantar regulasi, dan visibilitas statistik
        </p>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-2xl border border-[#C1CDD4]/50 shadow-xs p-6 md:p-8">
        <form action="{{ route('admin.landing-settings.update') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                    Judul Utama Hero (Hero Title) <span class="text-red-500">*</span>
                </label>
                <input type="text" name="hero_title" value="{{ old('hero_title', $settings['hero_title']) }}" required
                       class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">
                @error('hero_title') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                    Subjudul Hero (Deskripsi Pengantar)
                </label>
                <textarea name="hero_subtitle" rows="3"
                          class="w-full p-4 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">{{ old('hero_subtitle', $settings['hero_subtitle']) }}</textarea>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Teks Tombol Aksi Utama (CTA)
                    </label>
                    <input type="text" name="hero_cta_text" value="{{ old('hero_cta_text', $settings['hero_cta_text']) }}"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Pengumuman Banner Atas (Opsional)
                    </label>
                    <input type="text" name="announcement" value="{{ old('announcement', $settings['announcement']) }}"
                           placeholder="Contoh: Jadwal sidang pleno libur nasional..."
                           class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                    Teks Seksi "Tentang LSF RI"
                </label>
                <textarea name="about_text" rows="4"
                          class="w-full p-4 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">{{ old('about_text', $settings['about_text']) }}</textarea>
            </div>

            <div class="pt-2">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="show_stats" value="1" {{ old('show_stats', $settings['show_stats']) === '1' ? 'checked' : '' }}
                           class="rounded border-[#C1CDD4] text-[#003F85] focus:ring-0">
                    <span class="text-xs font-semibold text-slate-700">Tampilkan Seksi Statistik Sensor Nasional di Halaman Depan</span>
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.dashboard') }}"
                   class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-xs font-semibold hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-[#003F85] hover:bg-[#00336D] text-white text-xs font-semibold flex items-center gap-2 shadow-sm transition-colors">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Simpan Pengaturan</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection

