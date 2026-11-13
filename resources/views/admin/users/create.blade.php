@extends('layouts.admin')

@section('title', 'Tambah Pengguna Baru')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-xs text-slate-400">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-[#003F85]">Dashboard</a>
        <span>/</span>
        <a href="{{ route('admin.users') }}" class="hover:text-[#003F85]">Pengguna</a>
        <span>/</span>
        <span class="text-[#2C2C33] font-semibold">Tambah</span>
    </div>

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-extrabold text-[#2C2C33] tracking-tight">Tambah Pengguna Baru</h1>
        <p class="text-xs text-slate-500 mt-1">Daftarkan akun pengguna ke sistem CMS LSF</p>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-2xl border border-[#C1CDD4]/50 shadow-xs p-6 md:p-8">
        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">
                @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Alamat Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">
                    @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Peran (Role) <span class="text-red-500">*</span>
                    </label>
                    <select name="role" required class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">
                        <option value="pengunjung" {{ old('role') === 'pengunjung' ? 'selected' : '' }}>Pengunjung / Produser</option>
                        <option value="tenaga_sensor" {{ old('role') === 'tenaga_sensor' ? 'selected' : '' }}>Tenaga Sensor LSF</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator IT</option>
                    </select>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        NIP / Nomor Pegawai (Opsional)
                    </label>
                    <input type="text" name="nip" value="{{ old('nip') }}"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Instansi / Perusahaan
                    </label>
                    <input type="text" name="organization" value="{{ old('organization') }}"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Kata Sandi <span class="text-red-500">*</span>
                    </label>
                    <input type="password" name="password" required
                           class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">
                    @error('password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                        Konfirmasi Kata Sandi <span class="text-red-500">*</span>
                    </label>
                    <input type="password" name="password_confirmation" required
                           class="w-full px-4 py-2.5 bg-slate-50 border border-[#C1CDD4] rounded-xl text-xs text-[#2C2C33] focus:outline-none focus:border-[#003F85]">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.users') }}"
                   class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-xs font-semibold hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-[#003F85] hover:bg-[#00336D] text-white text-xs font-semibold flex items-center gap-2 shadow-sm transition-colors">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Simpan Pengguna</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection

