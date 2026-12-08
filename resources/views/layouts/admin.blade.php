<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') — CMS LSF RI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @keyframes progressRun { 0%{width:0%} 100%{width:100%} }
        @keyframes cheerBounce { 0%,100%{transform:translateY(0) scale(1)} 50%{transform:translateY(-12px) scale(1.03)} }
        .cheer-animation { animation: cheerBounce 1.8s ease-in-out infinite; }
    </style>
</head>
<body class="bg-[#F5F7FA] text-[#2C2C33] min-h-screen flex flex-col antialiased">

    {{-- TOPBAR --}}
    <header class="bg-white border-b border-[#C1CDD4]/60 sticky top-0 z-40 px-6 py-3 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-4">
            <button id="mobileMenuBtn" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 shadow-xs flex items-center justify-center p-1">
                    <img src="/images/logo-lsf.png" alt="Logo LSF RI" class="max-h-full max-w-full object-contain">
                </div>
                <div>
                    <span class="text-[9px] font-bold tracking-wider text-[#003F85] uppercase block">Lembaga Sensor Film · RI</span>
                    <span class="text-sm font-bold text-[#2C2C33] block">Admin Control Panel</span>
                </div>
            </a>
        </div>

        <div class="flex items-center gap-3">
            {{-- Rating Badges --}}
            <div class="hidden sm:flex items-center gap-1.5 p-1.5 bg-slate-100/80 rounded-full border border-slate-200">
                <div class="w-5 h-5 rounded-full flex items-center justify-center font-black text-white text-[7px]" style="background:#6BBF4E;">SU</div>
                <div class="w-5 h-5 flex items-center justify-center font-black text-white text-[7px] relative overflow-hidden" style="clip-path:polygon(50% 0%,0% 100%,100% 100%);background:#E8C930;"><span class="absolute" style="bottom:16%;font-size:6px;">13+</span></div>
                <div class="w-5 h-5 rounded-sm flex items-center justify-center font-black text-white text-[7px]" style="background:#C0392B;">17+</div>
                <div class="w-5 h-5 flex items-center justify-center font-black text-white text-[7px]" style="clip-path:polygon(50% 0%,100% 50%,50% 100%,0% 50%);background:#1a1a1a;">21+</div>
            </div>

            {{-- User Info --}}
            <div class="flex items-center gap-2 pl-3 border-l border-slate-200">
                <div class="w-8 h-8 rounded-full bg-[#003F85] text-white flex items-center justify-center font-bold text-xs">
                    {{ auth()->user()->initials }}
                </div>
                <div class="hidden md:block">
                    <span class="text-xs font-bold text-[#2C2C33] block">{{ auth()->user()->name }}</span>
                    <span class="text-[10px] text-[#003F85] font-semibold block">Administrator</span>
                </div>
                <button type="button" onclick="triggerLogout()" title="Keluar" class="text-slate-400 hover:text-[#C8282E] p-1.5 rounded-lg hover:bg-slate-100 transition-colors cursor-pointer">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                </button>
                <form id="logoutForm" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
            </div>
        </div>
    </header>

    <div class="flex flex-1 relative">
        {{-- SIDEBAR --}}
        <aside id="sidebar" class="w-64 bg-[#002754] text-white flex flex-col shrink-0 z-30 lg:static fixed inset-y-0 left-0 transform -translate-x-full lg:translate-x-0 shadow-lg lg:shadow-none">
            <div class="lg:hidden p-4 flex items-center justify-between border-b border-white/10">
                <span class="font-bold text-sm">Menu Admin</span>
                <button id="closeSidebarBtn" class="p-1 rounded text-white/70 hover:text-white">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <nav class="p-4 space-y-1 flex-1 overflow-y-auto">
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider px-3 mb-2">Utama</p>
                @foreach([
                    ['admin.dashboard', 'layout-dashboard', 'Dashboard'],
                    ['admin.users', 'users', 'Kelola Pengguna'],
                    ['admin.films', 'film', 'Kelola Data Film'],
                    ['admin.activity-logs', 'activity', 'Log Aktivitas User'],
                    ['admin.landing-settings', 'globe', 'Pengaturan Landing'],
                ] as [$route, $icon, $label])
                <a href="{{ route($route) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs($route . '*') ? 'bg-[#003F85] text-white font-semibold' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i data-lucide="{{ $icon }}" class="w-4 h-4 {{ request()->routeIs($route . '*') ? 'text-[#26B1EB]' : 'text-slate-400' }}"></i>
                    <span>{{ $label }}</span>
                </a>
                @endforeach

                <div class="border-t border-white/10 my-3"></div>
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-wider px-3 mb-2">Modul Inti</p>
                @foreach([
                    ['admin.home', 'bar-chart-2', 'Dashboard LSF'],
                    ['admin.klasifikasi', 'cpu', 'Klasifikasi AI'],
                    ['admin.riwayat', 'history', 'Riwayat Analisis'],
                    ['admin.laporan', 'pie-chart', 'Laporan & Tren'],
                    ['admin.perbandingan-ai', 'git-compare', 'Perbandingan Model AI Penyensoran'],
                ] as [$route, $icon, $label])
                <a href="{{ route($route) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all {{ request()->routeIs($route) ? 'bg-[#003F85] text-white font-semibold' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                    <i data-lucide="{{ $icon }}" class="w-4 h-4 shrink-0 {{ request()->routeIs($route) ? 'text-[#26B1EB]' : 'text-slate-400' }}"></i>
                    <span class="leading-tight">{{ $label }}</span>
                </a>
                @endforeach

                <div class="border-t border-white/10 my-3"></div>
                <a href="{{ route('landing') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-300 hover:bg-white/10 hover:text-white transition-all">
                    <i data-lucide="external-link" class="w-4 h-4 text-slate-400"></i>
                    <span>Lihat Landing Page</span>
                </a>
            </nav>

            <div class="p-4 border-t border-white/10 bg-[#001d40]">
                <p class="text-[10px] text-slate-400 font-medium">Akses: Penuh (Super Admin)</p>
                <p class="text-[10px] text-slate-500 mt-0.5">CMS Klasifikasi v1.0</p>
            </div>
        </aside>

        {{-- KONTEN UTAMA --}}
        <main class="flex-1 p-6 lg:p-8 max-w-[1440px] w-full mx-auto">
            @if(session('success'))
            <div class="mb-5 p-4 rounded-xl bg-teal-50 border border-[#1899A3]/30 text-[#1899A3] flex items-center justify-between shadow-xs">
                <span class="text-sm font-semibold">{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-teal-700 hover:text-teal-900">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            @endif
            @if(session('error'))
            <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-[#C8282E] flex items-center justify-between shadow-xs">
                <span class="text-sm font-semibold">{{ session('error') }}</span>
                <button onclick="this.parentElement.remove()" class="text-red-700">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            @endif

            @yield('content')
        </main>
    </div>

    {{-- LOADING OVERLAY LOGOUT --}}
    <div id="logoutOverlay" class="fixed inset-0 bg-[#002754]/90 backdrop-blur-md z-50 hidden flex flex-col items-center justify-center text-white p-6">
        <div class="text-center max-w-md w-full space-y-4">
            <div class="relative inline-block">
                <div class="absolute inset-0 bg-[#26B1EB]/30 rounded-full blur-2xl"></div>
                <img src="/images/mama-cula-pointing.png" alt="Sampai Jumpa" class="h-44 object-contain mx-auto relative z-10 cheer-animation filter drop-shadow-2xl">
            </div>
            <div>
                <h3 class="text-xl font-extrabold text-white tracking-tight">Sampai Jumpa Kembali!</h3>
                <p class="text-xs text-[#26B1EB] font-medium mt-1">Mengakhiri sesi admin & mengamankan log...</p>
            </div>
            <div class="w-64 mx-auto bg-white/20 h-2 rounded-full overflow-hidden">
                <div id="logoutProgressBar" class="bg-gradient-to-r from-[#DC7634] via-[#26B1EB] to-white h-full rounded-full" style="width:0%"></div>
            </div>
            <p class="text-[11px] text-slate-300">Lembaga Sensor Film · Menuju Halaman Masuk</p>
        </div>
    </div>

    <script>
        lucide.createIcons();

        const sidebar = document.getElementById('sidebar');
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const closeSidebarBtn = document.getElementById('closeSidebarBtn');

        if (mobileMenuBtn) mobileMenuBtn.addEventListener('click', () => sidebar.classList.toggle('-translate-x-full'));
        if (closeSidebarBtn) closeSidebarBtn.addEventListener('click', () => sidebar.classList.add('-translate-x-full'));

        function triggerLogout() {
            const overlay = document.getElementById('logoutOverlay');
            const bar     = document.getElementById('logoutProgressBar');
            if (overlay) overlay.classList.remove('hidden');
            let pct = 0;
            const iv = setInterval(() => { pct += 2; if (bar) bar.style.width = pct + '%'; if (pct >= 100) clearInterval(iv); }, 36);
            setTimeout(() => document.getElementById('logoutForm').submit(), 1900);
        }

        @yield('scripts')
    </script>
</body>
</html>

