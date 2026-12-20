<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard - Akses Digital HRIS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: transparent;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* ── Banner decorative animations ── */
        @keyframes floatY {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50%       { transform: translateY(-12px) rotate(4deg); }
        }
        @keyframes floatX {
            0%, 100% { transform: translateX(0px) rotate(0deg); }
            50%       { transform: translateX(10px) rotate(-5deg); }
        }
        @keyframes spinSlow {
            from { transform: rotate(0deg); }
            to   { transform: rotate(360deg); }
        }
        @keyframes pulseFade {
            0%, 100% { opacity: 0.06; transform: scale(1); }
            50%       { opacity: 0.12; transform: scale(1.05); }
        }

        .banner-sq-1 {
            animation: floatY 6s ease-in-out infinite;
        }
        .banner-sq-2 {
            animation: floatX 8s ease-in-out infinite;
        }
        .banner-sq-3 {
            animation: spinSlow 18s linear infinite;
        }
        .banner-sq-4 {
            animation: floatY 10s ease-in-out infinite reverse;
        }
        .banner-circle-pulse {
            animation: pulseFade 7s ease-in-out infinite;
        }

        /* ── Grid Utilities Fallback & Responsive Breakpoints ── */
        .grid { display: grid; }
        .grid-cols-1 { grid-template-columns: repeat(1, minmax(0, 1fr)); }
        .grid-cols-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .grid-cols-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .grid-cols-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .grid-cols-5 { grid-template-columns: repeat(5, minmax(0, 1fr)); }
        .grid-cols-7 { grid-template-columns: repeat(7, minmax(0, 1fr)); }
        .gap-1 { gap: 0.25rem; }
        .gap-2 { gap: 0.5rem; }
        .gap-3 { gap: 0.75rem; }
        .gap-4 { gap: 1rem; }
        .gap-5 { gap: 1.25rem; }
        .gap-6 { gap: 1.5rem; }
        .gap-8 { gap: 2rem; }

        @media (min-width: 640px) {
            .sm\:grid-cols-1 { grid-template-columns: repeat(1, minmax(0, 1fr)); }
            .sm\:grid-cols-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .sm\:grid-cols-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .sm\:grid-cols-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        }

        @media (min-width: 768px) {
            .md\:grid-cols-1 { grid-template-columns: repeat(1, minmax(0, 1fr)); }
            .md\:grid-cols-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .md\:grid-cols-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .md\:grid-cols-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        }

        @media (min-width: 1024px) {
            .lg\:grid-cols-1 { grid-template-columns: repeat(1, minmax(0, 1fr)); }
            .lg\:grid-cols-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .lg\:grid-cols-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .lg\:grid-cols-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
            .lg\:grid-cols-5 { grid-template-columns: repeat(5, minmax(0, 1fr)); }
            .md\:grid-cols-5 { grid-template-columns: repeat(5, minmax(0, 1fr)); }

            /* Desktop Collapsed Sidebar */
            #appSidebar {
                transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1), min-width 0.3s cubic-bezier(0.4, 0, 0.2, 1), margin 0.3s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.2s ease, border-color 0.3s ease !important;
            }

            #appSidebar.sidebar-collapsed {
                width: 0 !important;
                min-width: 0 !important;
                max-width: 0 !important;
                border-right-width: 0 !important;
                padding-left: 0 !important;
                padding-right: 0 !important;
                margin-left: 0 !important;
                margin-right: 0 !important;
                overflow: hidden !important;
                opacity: 0 !important;
                pointer-events: none !important;
                visibility: hidden !important;
            }

            /* Saat sidebar disembunyikan, kontainer utama meluas penuh tanpa batas max-width */
            #appSidebar.sidebar-collapsed ~ #mainContentWrapper #mainContainer {
                max-width: 100% !important;
            }
        }
    </style>
</head>
<body class="text-slate-800 antialiased flex h-screen overflow-hidden">

    <!-- Sidebar Backdrop for Mobile -->
    <div id="sidebarBackdrop" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-40 hidden lg:hidden transition-opacity duration-300"></div>

    <!-- Sidebar -->
    @include('layouts.sidebar')

    <!-- Main Content Wrapper -->
    <div id="mainContentWrapper" class="flex-1 flex flex-col h-screen min-w-0 overflow-hidden relative">
        <!-- Topbar -->
        @include('layouts.topbar')

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto p-3.5 sm:p-6 pb-28 lg:pb-6 scroll-smooth">
            <div id="mainContainer" class="max-w-[1400px] mx-auto transition-all duration-300">
                @yield('content')
            </div>
        </main>

        <!-- Mobile App Bottom Navigation Bar (Docked Tab Bar: lg:hidden) -->
        <nav class="lg:hidden fixed bottom-0 inset-x-0 bg-white/95 backdrop-blur-md border-t border-slate-200/90 z-40 px-3 py-1.5 flex items-center justify-around shadow-[0_-4px_20px_rgba(0,0,0,0.06)] pb-[max(0.6rem,env(safe-area-inset-bottom))]">
            <!-- 1. Beranda / Dashboard -->
            <a href="{{ url('/dashboard') }}" class="flex flex-col items-center justify-center py-1 px-2.5 rounded-xl transition-all {{ Request::is('dashboard') ? 'text-[#11763e] font-bold' : 'text-slate-400 hover:text-slate-600' }}">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span class="text-[10px] tracking-tight">Beranda</span>
            </a>

            <!-- 2. Pengajuan Cuti -->
            <a href="{{ route('cuti.index') }}" class="flex flex-col items-center justify-center py-1 px-2.5 rounded-xl transition-all {{ Request::is('cuti*') ? 'text-[#11763e] font-bold' : 'text-slate-400 hover:text-slate-600' }}">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                <span class="text-[10px] tracking-tight">Cuti</span>
            </a>

            <!-- 3. Tombol Utama Tengah: Presensi / Scan Wajah (Elevated FAB) -->
            <a href="{{ route('absensi') }}" class="flex flex-col items-center justify-center -mt-6 group focus:outline-none">
                <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-[#0c6a46] to-[#16a34a] text-white flex items-center justify-center shadow-lg shadow-emerald-900/35 ring-4 ring-white group-active:scale-95 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="stroke-width: 2.2px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <span class="text-[10px] font-bold mt-1 {{ Request::is('absensi') ? 'text-[#11763e]' : 'text-slate-600' }}">Presensi</span>
            </a>

            <!-- 4. Slip Gaji -->
            <a href="{{ route('penggajian.index') }}" class="flex flex-col items-center justify-center py-1 px-2.5 rounded-xl transition-all {{ Request::is('penggajian*') ? 'text-[#11763e] font-bold' : 'text-slate-400 hover:text-slate-600' }}">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                <span class="text-[10px] tracking-tight">Gaji</span>
            </a>

            <!-- 5. Menu Lainnya (Buka Drawer Sidebar) -->
            <button type="button" id="mobileBottomMenuBtn" class="flex flex-col items-center justify-center py-1 px-2.5 rounded-xl transition-all text-slate-400 hover:text-slate-600 focus:outline-none">
                <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                <span class="text-[10px] tracking-tight">Menu</span>
            </button>
        </nav>
    </div>

    <!-- SweetAlert2 Popup Notifications & Mobile Sidebar Controller -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Mobile Sidebar Drawer Controller
            const appSidebar = document.getElementById('appSidebar');
            const sidebarBackdrop = document.getElementById('sidebarBackdrop');
            const mobileSidebarToggle = document.getElementById('mobileSidebarToggle');
            const mobileSidebarClose = document.getElementById('mobileSidebarClose');
            const mobileBottomMenuBtn = document.getElementById('mobileBottomMenuBtn');
            const desktopSidebarToggle = document.getElementById('desktopSidebarToggle');

            function openSidebarDrawer() {
                if (appSidebar && sidebarBackdrop) {
                    appSidebar.classList.remove('-translate-x-full');
                    appSidebar.classList.add('translate-x-0');
                    sidebarBackdrop.classList.remove('hidden');
                }
            }

            function closeSidebarDrawer() {
                if (appSidebar && sidebarBackdrop) {
                    appSidebar.classList.remove('translate-x-0');
                    appSidebar.classList.add('-translate-x-full');
                    sidebarBackdrop.classList.add('hidden');
                }
            }

            // Desktop Sidebar Toggle (Hide / Expand) dengan LocalStorage
            function toggleDesktopSidebar() {
                if (!appSidebar) return;
                
                appSidebar.classList.toggle('sidebar-collapsed');
                const isCollapsed = appSidebar.classList.contains('sidebar-collapsed');
                localStorage.setItem('sidebar_desktop_collapsed', isCollapsed ? 'true' : 'false');
            }

            // Pulihkan status sidebar desktop dari localStorage saat dimuat
            if (localStorage.getItem('sidebar_desktop_collapsed') === 'true' && window.innerWidth >= 1024) {
                if (appSidebar) {
                    appSidebar.classList.add('sidebar-collapsed');
                }
            }

            if (desktopSidebarToggle) desktopSidebarToggle.addEventListener('click', toggleDesktopSidebar);
            if (mobileSidebarToggle) mobileSidebarToggle.addEventListener('click', openSidebarDrawer);
            if (mobileSidebarClose) mobileSidebarClose.addEventListener('click', closeSidebarDrawer);
            if (mobileBottomMenuBtn) mobileBottomMenuBtn.addEventListener('click', openSidebarDrawer);
            if (sidebarBackdrop) sidebarBackdrop.addEventListener('click', closeSidebarDrawer);

            // Shortcut keyboard Ctrl + B / Cmd + B untuk toggle sidebar
            document.addEventListener('keydown', function(e) {
                if ((e.ctrlKey || e.metaKey) && (e.key === 'b' || e.key === 'B')) {
                    e.preventDefault();
                    if (window.innerWidth >= 1024) {
                        toggleDesktopSidebar();
                    } else {
                        if (appSidebar && appSidebar.classList.contains('translate-x-0')) {
                            closeSidebarDrawer();
                        } else {
                            openSidebarDrawer();
                        }
                    }
                }
            });

            if (appSidebar) {
                appSidebar.querySelectorAll('a').forEach(function(link) {
                    link.addEventListener('click', function() {
                        if (window.innerWidth < 1024) {
                            closeSidebarDrawer();
                        }
                    });
                });
            }
            @if(session('success'))
                Swal.fire({
                    title: 'Berhasil!',
                    text: "{!! addslashes(session('success')) !!}",
                    icon: 'success',
                    confirmButtonColor: '#11763e',
                    confirmButtonText: 'Tutup',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'rounded-xl font-bold px-5 py-2.5'
                    }
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    title: 'Gagal!',
                    text: "{!! addslashes(session('error')) !!}",
                    icon: 'error',
                    confirmButtonColor: '#11763e',
                    confirmButtonText: 'Tutup',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'rounded-xl font-bold px-5 py-2.5'
                    }
                });
            @endif

            @if(session('warning'))
                Swal.fire({
                    title: 'Peringatan!',
                    text: "{!! addslashes(session('warning')) !!}",
                    icon: 'warning',
                    confirmButtonColor: '#11763e',
                    confirmButtonText: 'Tutup',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'rounded-xl font-bold px-5 py-2.5'
                    }
                });
            @endif

            @if(session('status'))
                Swal.fire({
                    title: 'Informasi',
                    text: "{!! addslashes(session('status')) !!}",
                    icon: 'info',
                    confirmButtonColor: '#11763e',
                    confirmButtonText: 'Tutup',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'rounded-xl font-bold px-5 py-2.5'
                    }
                });
            @endif
        });
    </script>

    @stack('scripts')
</body>
</html>
