@extends('layouts.pengunjung')

@section('title', 'Ajukan Film Baru')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-xs text-slate-400">
        <a href="{{ route('pengunjung.dashboard') }}" class="hover:text-[#003F85]">Dashboard</a>
        <span>/</span>
        <span class="text-[#2C2C33] font-semibold">Ajukan Film</span>
    </div>

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-extrabold text-[#2C2C33] tracking-tight">Formulir Pengajuan Klasifikasi Film</h1>
        <p class="text-xs text-slate-500 mt-1">
            Isi data film dengan lengkap sesuai UU No. 33 Tahun 2009 tentang Perfilman
        </p>
    </div>

    {{-- Card Form --}}
    <div class="bg-white rounded-2xl border border-[#C1CDD4]/50 shadow-xs p-6 md:p-8">
        <form action="{{ route('pengunjung.ajukan.store') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Judul Film --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Judul Film <span class="text-red-500">*</span>
                </label>
                <input type="text" name="title" value="{{ old('title') }}" required
                       placeholder="Contoh: Generasi Emas: Kisah Sahabat"
                       class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85] focus:ring-2 focus:ring-[#26B1EB]/20">
                @error('title') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Perusahaan / Lembaga Pemohon --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Perusahaan / Lembaga Pemohon <span class="text-red-500">*</span>
                </label>
                <input type="text" name="organization" value="{{ old('organization', auth()->user()->organization) }}" required
                       placeholder="Contoh: PT. Produksi Film Nusantara"
                       class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85] focus:ring-2 focus:ring-[#26B1EB]/20">
                @error('organization') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Grid Medium & Genre --}}
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Medium Penayangan <span class="text-red-500">*</span>
                    </label>
                    <select name="medium" required
                            class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">
                        <option value="Layar Lebar" {{ old('medium') === 'Layar Lebar' ? 'selected' : '' }}>Layar Lebar (Bioskop)</option>
                        <option value="Televisi" {{ old('medium') === 'Televisi' ? 'selected' : '' }}>Televisi (TV Siaran)</option>
                        <option value="JTI" {{ old('medium') === 'JTI' ? 'selected' : '' }}>JTI (Jaringan Teknologi Informasi / OTT)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Genre Film <span class="text-red-500">*</span>
                    </label>
                    <select name="genre" required
                            class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">
                        @foreach(['Drama', 'Aksi / Laga', 'Horor', 'Komedi', 'Romantis', 'Animasi', 'Dokumenter', 'Thriller', 'Lainnya'] as $g)
                        <option value="{{ $g }}" {{ old('genre') === $g ? 'selected' : '' }}>{{ $g }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Grid Durasi & Format --}}
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Durasi Film (JJ:MM:DD)
                    </label>
                    <input type="text" name="duration" value="{{ old('duration', '01:30:00') }}" placeholder="01:30:00"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] font-mono focus:outline-none focus:border-[#003F85]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Format Berkas <span class="text-red-500">*</span>
                    </label>
                    <select name="format" required
                            class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">
                        <option value="MP4">MP4 (H.264 / AAC)</option>
                        <option value="MKV">MKV (Matroska)</option>
                        <option value="MOV">MOV (Apple ProRes / QuickTime)</option>
                        <option value="AVI">AVI</option>
                    </select>
                </div>
            </div>

            {{-- Upload Area Simulasi --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Berkas Video Materi Sensor
                </label>
                <div class="border-2 border-dashed border-[#C1CDD4] rounded-2xl p-8 text-center bg-slate-50/50 hover:bg-slate-50 transition-colors">
                    <div class="w-12 h-12 rounded-2xl bg-white border border-slate-200 shadow-xs flex items-center justify-center mx-auto mb-3">
                        <i data-lucide="upload-cloud" class="w-6 h-6 text-[#003F85]"></i>
                    </div>
                    <p class="text-xs font-semibold text-[#2C2C33]">Seret berkas video ke sini atau klik untuk memilih</p>
                    <p class="text-[11px] text-slate-400 mt-1">Mendukung MP4, MKV, MOV hingga resolusi 4K (Upload chunking otomatis)</p>
                    <input type="file" class="hidden" id="fileInput">
                    <button type="button" onclick="document.getElementById('fileInput').click()"
                            class="mt-3 px-4 py-1.5 rounded-xl border border-[#003F85] text-[#003F85] text-xs font-semibold hover:bg-[#003F85] hover:text-white transition-colors">
                        Pilih Berkas
                    </button>
                </div>
            </div>

            {{-- Persetujuan --}}
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                <label class="flex items-start gap-2 text-xs text-slate-600 cursor-pointer">
                    <input type="checkbox" required class="rounded border-[#C1CDD4] text-[#003F85] focus:ring-0 mt-0.5">
                    <span>
                        Saya menyatakan bahwa materi film yang diajukan adalah karya orisinal/memiliki izin edar resmi, serta menyetujui seluruh ketentuan penyensoran berdasarkan UU No. 33 Tahun 2009.
                    </span>
                </label>
            </div>

            {{-- Tombol Submit --}}
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('pengunjung.dashboard') }}"
                   class="px-5 py-2.5 rounded-xl border border-[#C1CDD4] text-slate-600 text-xs font-semibold hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-[#003F85] hover:bg-[#00336D] text-white text-xs font-semibold flex items-center gap-2 shadow-sm transition-colors">
                    <i data-lucide="send" class="w-4 h-4"></i>
                    <span>Kirim Pengajuan</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
