<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal CMS Klasifikasi Film — Lembaga Sensor Film RI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* Logo rating SVG */
        .rating-su   { background: #6BBF4E; border-radius: 50%; }
        .rating-13   { clip-path: polygon(50% 0%, 0% 100%, 100% 100%); background: #E8D44D; }
        .rating-17   { background: #C0392B; border-radius: 4px; }
        .rating-21   { clip-path: polygon(50% 0%, 100% 50%, 50% 100%, 0% 50%); background: #1a1a1a; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-up { animation: fadeUp 0.6s ease both; }
        .fade-up-1 { animation-delay: 0.1s; }
        .fade-up-2 { animation-delay: 0.2s; }
        .fade-up-3 { animation-delay: 0.3s; }
        .fade-up-4 { animation-delay: 0.4s; }
        .fade-up-5 { animation-delay: 0.5s; }

        @keyframes progressRun {
            0%   { width: 0%; }
            100% { width: 100%; }
        }
        .progress-animate {
            animation: progressRun 2.2s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }
    </style>
</head>
<body class="bg-[#F5F7FA] text-[#2C2C33] antialiased">

    {{-- =====================================================
         NAVBAR
    ====================================================== --}}
    <nav class="bg-white border-b border-[#C1CDD4]/50 sticky top-0 z-40 shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-3 flex items-center justify-between">
            {{-- Logo --}}
            <a href="{{ route('landing') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 shadow-xs flex items-center justify-center p-1">
                    <img src="/images/logo-lsf.png" alt="Logo LSF RI" class="max-h-full max-w-full object-contain">
                </div>
                <div>
                    <span class="text-[9px] font-bold tracking-wider text-[#003F85] uppercase block">Lembaga Sensor Film · Republik Indonesia</span>
                    <span class="text-sm font-bold text-[#2C2C33] leading-tight block">CMS Klasifikasi Film</span>
                </div>
            </a>

            {{-- Nav Links --}}
            <div class="hidden md:flex items-center gap-8 text-sm font-medium text-[#2C2C33]">
                <a href="#tentang" class="hover:text-[#003F85] transition-colors">Tentang</a>
                <a href="#layanan" class="hover:text-[#003F85] transition-colors">Layanan</a>
                <a href="#statistik" class="hover:text-[#003F85] transition-colors">Statistik</a>
                <a href="#regulasi" class="hover:text-[#003F85] transition-colors">Regulasi</a>
            </div>

            {{-- CTA Buttons --}}
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route(auth()->user()->getDefaultDashboardRoute()) }}"
                       class="px-4 py-2 rounded-xl bg-[#003F85] hover:bg-[#00336D] text-white text-xs font-semibold transition-colors">
                        Masuk ke Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-4 py-2 rounded-xl border border-[#003F85] text-[#003F85] hover:bg-[#003F85] hover:text-white text-xs font-semibold transition-all">
                        Masuk
                    </a>
                    <a href="{{ route('login') }}"
                       class="px-4 py-2 rounded-xl bg-[#003F85] hover:bg-[#00336D] text-white text-xs font-semibold transition-colors">
                        {{ $settings['hero_cta_text'] }}
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- =====================================================
         PENGUMUMAN (jika ada)
    ====================================================== --}}
    @if(!empty($settings['announcement']))
    <div class="bg-[#003F85] text-white text-center text-xs font-medium py-2.5 px-4">
        {{ $settings['announcement'] }}
    </div>
    @endif

    {{-- =====================================================
         HERO SECTION
    ====================================================== --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-[#003F85] via-[#00336D] to-[#002754] text-white">
        {{-- Background texture --}}
        <div class="absolute inset-0 opacity-10">
            <img src="/images/cinema_studio_bg.jpg" alt="" class="w-full h-full object-cover object-center" aria-hidden="true">
        </div>
        <div class="absolute inset-0 bg-gradient-to-br from-[#003F85]/80 via-[#003F85]/60 to-[#002754]/90"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 py-20 md:py-28 grid md:grid-cols-2 gap-12 items-center">
            {{-- Teks Hero --}}
            <div class="space-y-6 fade-up fade-up-1">
                {{-- Badge --}}
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/20 text-xs font-medium text-[#26B1EB]">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    Portal Resmi LSF Republik Indonesia
                </div>

                <h1 class="text-3xl md:text-4xl lg:text-5xl font-black tracking-tight text-white leading-tight">
                    {{ $settings['hero_title'] }}
                </h1>

                <p class="text-sm md:text-base text-slate-300 leading-relaxed max-w-lg">
                    {{ $settings['hero_subtitle'] }}
                </p>

                {{-- Rating Badges --}}
                <div class="flex items-center gap-3">
                    {{-- SU: Lingkaran Hijau --}}
                    <div class="flex flex-col items-center gap-1" title="Semua Umur">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center font-black text-white text-xs" style="background:#6BBF4E;">SU</div>
                        <span class="text-[9px] text-slate-300">Semua Umur</span>
                    </div>
                    {{-- 13+: Segitiga Kuning --}}
                    <div class="flex flex-col items-center gap-1" title="13 Tahun ke Atas">
                        <div class="w-10 h-10 flex items-center justify-center font-black text-white text-xs relative" style="clip-path:polygon(50% 0%,0% 100%,100% 100%);background:#E8C930;">
                            <span style="margin-top:12px;">13+</span>
                        </div>
                        <span class="text-[9px] text-slate-300">13 Tahun+</span>
                    </div>
                    {{-- 17+: Kotak Merah --}}
                    <div class="flex flex-col items-center gap-1" title="17 Tahun ke Atas">
                        <div class="w-10 h-10 rounded-sm flex items-center justify-center font-black text-white text-xs" style="background:#C0392B;">17+</div>
                        <span class="text-[9px] text-slate-300">17 Tahun+</span>
                    </div>
                    {{-- 21+: Belah Ketupat Hitam --}}
                    <div class="flex flex-col items-center gap-1" title="21 Tahun ke Atas">
                        <div class="w-10 h-10 flex items-center justify-center font-black text-white text-xs" style="clip-path:polygon(50% 0%,100% 50%,50% 100%,0% 50%);background:#1a1a1a;">
                            21+
                        </div>
                        <span class="text-[9px] text-slate-300">21 Tahun+</span>
                    </div>
                </div>

                {{-- CTA Buttons --}}
                <div class="flex flex-wrap gap-3 pt-2">
                    @auth
                        <a href="{{ route(auth()->user()->getDefaultDashboardRoute()) }}"
                           class="px-6 py-3 rounded-xl bg-white text-[#003F85] font-bold text-sm hover:bg-slate-100 transition-colors shadow-md">
                            Masuk ke Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="px-6 py-3 rounded-xl bg-white text-[#003F85] font-bold text-sm hover:bg-slate-100 transition-colors shadow-md">
                            {{ $settings['hero_cta_text'] }}
                        </a>
                        <a href="{{ route('login') }}"
                           class="px-6 py-3 rounded-xl border border-white/40 text-white font-semibold text-sm hover:bg-white/10 transition-colors">
                            Pelajari Proses Sensor
                        </a>
                    @endauth
                </div>
            </div>

            {{-- Kartu Info Kanan --}}
            <div class="hidden md:flex flex-col gap-4 fade-up fade-up-2">
                {{-- Kartu Proses --}}
                <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-5 space-y-3">
                    <h3 class="text-sm font-bold text-white">Alur Pengajuan Sensor Film</h3>
                    <div class="space-y-2">
                        @foreach([
                            ['01', 'Daftar & Login', 'Buat akun pengunjung di portal ini'],
                            ['02', 'Upload & Ajukan', 'Unggah film dan isi formulir pengajuan'],
                            ['03', 'Proses Telaah', 'Tim Tenaga Sensor LSF menelaah film Anda'],
                            ['04', 'Ambil STLS', 'Unduh Surat Tanda Lulus Sensor resmi'],
                        ] as [$num, $title, $desc])
                        <div class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full bg-[#26B1EB] text-white text-[10px] font-black flex items-center justify-center shrink-0 mt-0.5">{{ $num }}</span>
                            <div>
                                <p class="text-xs font-semibold text-white">{{ $title }}</p>
                                <p class="text-[11px] text-slate-300">{{ $desc }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Kartu Regulasi --}}
                <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-4 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#26B1EB]/30 flex items-center justify-center shrink-0">
                        <i data-lucide="file-text" class="w-5 h-5 text-[#26B1EB]"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-white">Dasar Hukum</p>
                        <p class="text-[11px] text-slate-300">UU No. 33 Tahun 2009 tentang Perfilman · PP No. 18 Tahun 2014</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================
         STATISTIK
    ====================================================== --}}
    @if($settings['show_stats'] === '1')
    <section id="statistik" class="bg-white border-b border-[#C1CDD4]/50 py-10">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-8 fade-up">
                <h2 class="text-xl font-bold text-[#2C2C33]">Statistik Sensor Film Nasional</h2>
                <p class="text-sm text-slate-500 mt-1">Data klasifikasi usia materi sensor film real-time pada portal LSF RI</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 lg:gap-6">
                {{-- Total Film --}}
                <div class="rounded-2xl p-5 bg-gradient-to-br from-[#003F85] to-[#00336D] text-white text-center shadow-md fade-up fade-up-1">
                    <div class="text-2xl font-black tracking-tight">{{ number_format($stats['total_films']) }}</div>
                    <div class="text-xs opacity-80 mt-1">Total Film Tersensor</div>
                </div>
                {{-- SU --}}
                <div class="rounded-2xl p-5 text-white text-center shadow-md fade-up fade-up-2" style="background:linear-gradient(135deg,#4a9d35,#5aaa3f);">
                    <div class="flex items-center justify-center gap-2 mb-1">
                        <div class="w-7 h-7 rounded-full flex items-center justify-center font-black text-white text-[9px]" style="background:#6BBF4E;border:2px solid rgba(255,255,255,0.4);">SU</div>
                    </div>
                    <div class="text-2xl font-black tracking-tight">{{ number_format($stats['total_su']) }}</div>
                    <div class="text-xs opacity-80 mt-1">Semua Umur</div>
                </div>
                {{-- 13+ --}}
                <div class="rounded-2xl p-5 text-white text-center shadow-md fade-up fade-up-3" style="background:linear-gradient(135deg,#b87d20,#c8902a);">
                    <div class="flex items-center justify-center gap-2 mb-1">
                        <div class="w-7 h-7 flex items-center justify-center font-black text-white text-[9px]" style="clip-path:polygon(50% 0%,0% 100%,100% 100%);background:#E8C930;">
                            <span style="margin-top:8px;font-size:7px;">13+</span>
                        </div>
                    </div>
                    <div class="text-2xl font-black tracking-tight">{{ number_format($stats['total_13']) }}</div>
                    <div class="text-xs opacity-80 mt-1">13 Tahun ke Atas</div>
                </div>
                {{-- 17+ --}}
                <div class="rounded-2xl p-5 text-white text-center shadow-md fade-up fade-up-4" style="background:linear-gradient(135deg,#9b1b20,#b82027);">
                    <div class="flex items-center justify-center gap-2 mb-1">
                        <div class="w-7 h-7 rounded-sm flex items-center justify-center font-black text-white text-[9px]" style="background:#C0392B;border:2px solid rgba(255,255,255,0.4);">17+</div>
                    </div>
                    <div class="text-2xl font-black tracking-tight">{{ number_format($stats['total_17']) }}</div>
                    <div class="text-xs opacity-80 mt-1">17 Tahun ke Atas</div>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- =====================================================
         TENTANG
    ====================================================== --}}
    <section id="tentang" class="py-16 bg-[#F5F7FA]">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
            <div class="space-y-5 fade-up">
                <span class="text-xs font-bold text-[#003F85] uppercase tracking-wider">Tentang LSF RI</span>
                <h2 class="text-2xl md:text-3xl font-bold text-[#2C2C33] leading-snug">
                    Menjaga Kualitas<br>Tontonan Indonesia
                </h2>
                <p class="text-sm text-slate-600 leading-relaxed">
                    {{ $settings['about_text'] }}
                </p>
                <div class="grid grid-cols-2 gap-4 pt-2">
                    @foreach([
                        ['Independen', 'Lembaga negara independen yang bertanggung jawab kepada Presiden'],
                        ['Profesional', 'Didukung teknologi AI Vision untuk pra-penilaian adegan'],
                        ['Transparan', 'Proses penilaian dapat dipantau oleh pemohon secara online'],
                        ['Akuntabel', 'Setiap keputusan terdokumentasi lengkap dengan audit trail'],
                    ] as [$label, $desc])
                    <div class="p-4 rounded-xl bg-white border border-[#C1CDD4]/50 shadow-xs">
                        <p class="text-xs font-bold text-[#003F85] mb-1">{{ $label }}</p>
                        <p class="text-[11px] text-slate-500">{{ $desc }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Kartu Layanan --}}
            <div class="space-y-3 fade-up fade-up-2">
                <h3 class="text-sm font-bold text-[#2C2C33]">Layanan Tersedia</h3>
                @foreach([
                    ['film', 'Pengajuan Klasifikasi Film', 'Ajukan film untuk ditelaah dan diklasifikasikan oleh Tenaga Sensor LSF'],
                    ['check-circle', 'Penetapan Rating Usia', 'Penetapan rating resmi: SU, 13+, 17+, dan 21+ sesuai regulasi'],
                    ['file-check', 'Surat Tanda Lulus Sensor', 'Unduh STLS sebagai dokumen resmi bukti lulus proses sensor'],
                    ['bar-chart-3', 'Laporan & Statistik', 'Akses data dan laporan klasifikasi film secara berkala'],
                ] as [$icon, $title, $desc])
                <div class="flex items-start gap-4 p-4 rounded-xl bg-white border border-[#C1CDD4]/50 shadow-xs hover:border-[#003F85]/30 transition-colors">
                    <div class="w-9 h-9 rounded-lg bg-[#003F85]/8 flex items-center justify-center shrink-0">
                        <i data-lucide="{{ $icon }}" class="w-4 h-4 text-[#003F85]"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-[#2C2C33]">{{ $title }}</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">{{ $desc }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =====================================================
         LAYANAN / CARA KERJA
    ====================================================== --}}
    <section id="layanan" class="py-16 bg-white border-t border-[#C1CDD4]/50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-10 fade-up">
                <span class="text-xs font-bold text-[#003F85] uppercase tracking-wider">Alur Kerja</span>
                <h2 class="text-2xl font-bold text-[#2C2C33] mt-2">Proses Pengajuan Sensor Film</h2>
                <p class="text-sm text-slate-500 mt-2 max-w-xl mx-auto">
                    Ikuti langkah berikut untuk mengajukan film dan memperoleh Surat Tanda Lulus Sensor resmi dari LSF RI.
                </p>
            </div>

            <div class="grid md:grid-cols-4 gap-6">
                @foreach([
                    ['01', 'Pendaftaran Akun', 'Daftarkan akun pengunjung dengan data perusahaan produksi film Anda.', '#003F85'],
                    ['02', 'Pengajuan Film', 'Isi formulir pengajuan dengan data teknis film dan unggah materi yang akan disensor.', '#1F6BB3'],
                    ['03', 'Proses Telaah', 'Tenaga Sensor LSF menelaah film berdasarkan kriteria UU No. 33/2009 dengan dukungan AI.', '#009CDD'],
                    ['04', 'Pengambilan STLS', 'Unduh Surat Tanda Lulus Sensor sebagai dokumen legalitas resmi distribusi film Anda.', '#1899A3'],
                ] as [$step, $title, $desc, $color])
                <div class="relative fade-up" style="animation-delay: {{ (int)$step * 0.1 }}s">
                    <div class="p-6 rounded-2xl bg-[#F5F7FA] border border-[#C1CDD4]/50 h-full">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center font-black text-white text-sm mb-4" style="background:{{ $color }}">
                            {{ $step }}
                        </div>
                        <h3 class="text-sm font-bold text-[#2C2C33] mb-2">{{ $title }}</h3>
                        <p class="text-[11px] text-slate-500 leading-relaxed">{{ $desc }}</p>
                    </div>
                    @if($step !== '04')
                    <div class="hidden md:block absolute top-10 -right-3 z-10 text-[#C1CDD4]">
                        <i data-lucide="chevron-right" class="w-5 h-5"></i>
                    </div>
                    @endif
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =====================================================
         REGULASI
    ====================================================== --}}
    <section id="regulasi" class="py-16 bg-[#F5F7FA] border-t border-[#C1CDD4]/50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-10 fade-up">
                <span class="text-xs font-bold text-[#003F85] uppercase tracking-wider">Dasar Hukum</span>
                <h2 class="text-2xl font-bold text-[#2C2C33] mt-2">Landasan Regulasi</h2>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                @foreach([
                    ['UU No. 33 Tahun 2009', 'Undang-Undang Perfilman', 'Regulasi utama yang mengatur penyensoran dan klasifikasi film di Indonesia, menjadi landasan utama seluruh kegiatan LSF RI.'],
                    ['PP No. 18 Tahun 2014', 'Peraturan Pemerintah', 'Peraturan Pemerintah tentang Lembaga Sensor Film yang mengatur tata cara penyensoran dan kewenangan LSF.'],
                    ['Permen No. 2 Tahun 2023', 'Peraturan Menteri', 'Kriteria dan tata cara klasifikasi usia penonton film berdasarkan kategori SU, 13+, 17+, dan 21+.'],
                ] as [$label, $type, $desc])
                <div class="p-6 rounded-2xl bg-white border border-[#C1CDD4]/50 shadow-xs fade-up">
                    <div class="mb-3">
                        <span class="text-[10px] font-bold text-[#003F85] uppercase tracking-wider">{{ $type }}</span>
                        <h3 class="text-sm font-bold text-[#2C2C33] mt-1">{{ $label }}</h3>
                    </div>
                    <p class="text-[11px] text-slate-500 leading-relaxed">{{ $desc }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- =====================================================
         FOOTER
    ====================================================== --}}
    <footer class="bg-[#002754] text-white py-10">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6 mb-8">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white/10 border border-white/15 flex items-center justify-center p-1">
                        <img src="/images/logo-lsf.png" alt="Logo LSF" class="max-h-full max-w-full object-contain filter brightness-110">
                    </div>
                    <div>
                        <span class="text-[9px] font-bold tracking-wider text-[#26B1EB] uppercase block">Lembaga Sensor Film</span>
                        <span class="text-xs font-bold text-white block">Republik Indonesia</span>
                    </div>
                </div>
                <div class="flex flex-wrap gap-6 text-xs text-slate-300">
                    <a href="#tentang" class="hover:text-white transition-colors">Tentang LSF</a>
                    <a href="#layanan" class="hover:text-white transition-colors">Layanan</a>
                    <a href="#regulasi" class="hover:text-white transition-colors">Regulasi</a>
                    <a href="{{ route('login') }}" class="hover:text-white transition-colors">Login Portal</a>
                </div>
            </div>
            <div class="border-t border-white/10 pt-6 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                <p class="text-[11px] text-slate-400">
                    &copy; {{ date('Y') }} Lembaga Sensor Film Republik Indonesia. Seluruh hak cipta dilindungi undang-undang.
                </p>
                <p class="text-[11px] text-slate-400 font-mono">
                    UU No. 33/2009 &middot; PP No. 18/2014
                </p>
            </div>
        </div>
    </footer>

    <script>
        lucide.createIcons();

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(a => {
            a.addEventListener('click', e => {
                const target = document.querySelector(a.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    </script>
</body>
</html>

