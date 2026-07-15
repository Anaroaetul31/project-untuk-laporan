<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ config('app.name', 'Fibertrust') }}</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Sweet Alert 2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Instrument Sans', sans-serif; }
        .sidebar-transition { transition: width 0.3s ease, transform 0.3s ease; }
        
        @media (min-width: 1024px) {
            .sidebar-collapsed { width: 88px !important; }
            .sidebar-collapsed .sidebar-text,
            .sidebar-collapsed .menu-heading,
            .sidebar-collapsed .submenu-arrow,
            .sidebar-collapsed .badge-new,
            .sidebar-collapsed .logo-full { display: none !important; }
            .sidebar-collapsed .logo-icon { display: flex !important; }
            .sidebar-collapsed .nav-item { justify-content: center; px-0; }
            .sidebar-collapsed .nav-icon-wrapper { margin-right: 0; justify-content: center; width: 100%; }
            .sidebar-collapsed .submenu-container { display: none !important; }
            .sidebar-collapsed .header-logo-container { justify-content: center; padding-left: 0; padding-right: 0; }
        }

        .bg-pattern-plus {
            background-image: url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M19 0h2v40h-2V0zm-19 19h40v2H0v-2z' fill='%23b5b5c8' fill-opacity='0.25' fill-rule='evenodd'/%3E%3C/svg%3E");
        }
        .dark .bg-pattern-plus {
            background-image: url("data:image/svg+xml,%3Csvg width='40' height='40' viewBox='0 0 40 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M19 0h2v40h-2V0zm-19 19h40v2H0v-2z' fill='%23313143' fill-opacity='0.6' fill-rule='evenodd'/%3E%3C/svg%3E");
        }
       
    </style>

    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="bg-primary-50 dark:bg-primary-950 text-primary-900 dark:text-primary-100 overflow-hidden font-sans selection:bg-accent selection:text-white transition-colors duration-300">

    <div class="flex h-screen w-full relative">
        @include('layouts.sidebar')

        <div class="flex flex-col flex-1 min-w-0 overflow-hidden">
            @include('layouts.topbar')

            <main class="flex-1 overflow-y-auto p-4 md:p-6 lg:p-8 bg-pattern-plus">
                <div class="max-w-7xl mx-auto">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <div id="sidebarOverlay" class="fixed inset-0 bg-primary-900/50 dark:bg-black/60 backdrop-blur-sm z-20 hidden lg:hidden" onclick="toggleMobileSidebar()"></div>

    <script>
        function toggleDarkMode() {
            const html = document.documentElement;
            html.classList.toggle('dark');
            const isDark = html.classList.contains('dark');
            
            localStorage.theme = isDark ? 'dark' : 'light';
            
            document.getElementById('moonIcon').classList.toggle('hidden', isDark);
            document.getElementById('sunIcon').classList.toggle('hidden', !isDark);
        }

        document.addEventListener('DOMContentLoaded', () => {
            const isDark = document.documentElement.classList.contains('dark');
            const moonIcon = document.getElementById('moonIcon');
            const sunIcon = document.getElementById('sunIcon');
            
            if(moonIcon && sunIcon) {
                moonIcon.classList.toggle('hidden', isDark);
                sunIcon.classList.toggle('hidden', !isDark);
            }
        });

        function toggleMobileSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
            document.getElementById('sidebarOverlay').classList.toggle('hidden');
        }

        function toggleDesktopSidebar() {
            document.getElementById('sidebar').classList.toggle('sidebar-collapsed');
        }

        function toggleSubmenu(id, arrowId) {
            const sidebar = document.getElementById('sidebar');
            if(sidebar.classList.contains('sidebar-collapsed') && window.innerWidth >= 1024) return;

            document.getElementById(id).classList.toggle('hidden');
            document.getElementById(arrowId).classList.toggle('rotate-180');
        }

        function toggleDropdown(id) {
            document.getElementById(id).classList.toggle('hidden');
        }

        window.addEventListener('click', function(e) {
            const profileBtn = document.getElementById('profileBtn');
            const profileDropdown = document.getElementById('profileDropdown');
            if (profileBtn && profileDropdown && !profileBtn.contains(e.target) && !profileDropdown.contains(e.target)) {
                profileDropdown.classList.add('hidden');
            }
        });

        // --- Modal Functions ---
        function openModal(id) {
            const modal = document.getElementById(id);
            const panel = document.getElementById(`${id}-panel`);
            
            modal.classList.remove('hidden');
            setTimeout(() => {
                panel.classList.remove('opacity-0', 'translate-y-4', 'sm:translate-y-0', 'sm:scale-95');
                panel.classList.add('opacity-100', 'translate-y-0', 'sm:scale-100');
            }, 10);
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            const panel = document.getElementById(`${id}-panel`);

            panel.classList.remove('opacity-100', 'translate-y-0', 'sm:scale-100');
            panel.classList.add('opacity-0', 'translate-y-4', 'sm:translate-y-0', 'sm:scale-95');

            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: @json(session('error')),
            confirmButtonColor: '#ef4444',
            confirmButtonText: 'OK'
        });
        @endif

        @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: @json(session('success')),
            confirmButtonColor: '#10b981',
            confirmButtonText: 'OK',
            timer: 3000,
            timerProgressBar: true
        });
        @endif
    </script>
</body>
</html>