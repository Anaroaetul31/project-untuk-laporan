<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ config('app.name', 'Akses Digital') }}</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Sweet Alert 2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.3/css/dataTables.tailwindcss.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.3/css/responsive.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    @stack('styles')
<style>
    .dark .dt-search input, .dark .dt-length select {
        background-color: var(--color-primary-950) !important;
        border-color: var(--color-primary-800) !important;
        color: white !important;
    }
    .dt-search input:focus, .dt-length select:focus {
        border-color: var(--color-accent) !important;
        outline: none !important;
        box-shadow: 0 0 0 1px var(--color-accent) !important;
    }
    div.dt-container .dt-paging .dt-paging-button.current {
        background-color: var(--color-accent) !important;
        color: white !important;
        border-color: var(--color-accent) !important;
        font-weight: bold;
    }
    .dark div.dt-container .dt-info, .dark div.dt-container .dt-length label, .dark div.dt-container .dt-search label {
        color: var(--color-primary-400) !important;
    }

    .dark table.dataTable thead th,
    .dark table.dataTable thead td {
        color: var(--color-primary-300) !important;
    }
    .dark table.dataTable thead th:hover {
        color: white !important;
    }

    div.dt-container > div.grid:first-of-type,
    div.dt-container > div.grid:last-of-type {
        display: flex !important;
        flex-direction: column !important;
        gap: 1rem !important;
        width: 100% !important;
    }
    div.dt-container > div.grid:nth-of-type(2) {
        display: block !important;
        width: 100% !important;
        overflow-x: auto !important;
    }
    div.dt-container > div.grid:first-of-type > div,
    div.dt-container > div.grid:last-of-type > div {
        display: flex !important;
        flex-direction: column !important;
        width: 100% !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 0.75rem !important;
    }
    div.dt-container > div.grid:last-of-type {
        margin-top: 1rem !important;
        padding-top: 1.5rem !important;
        border-top: 1px solid var(--color-primary-100) !important;
    }
    .dark div.dt-container > div.grid:last-of-type {
        border-top-color: var(--color-primary-800) !important;
    }
    .dt-search {
        display: flex !important;
        flex-direction: column !important;
        width: 100% !important;
        align-items: stretch !important;
        gap: 0.75rem !important;
    }
    .dt-search input { 
        width: 100% !important; 
    }
    .dt-search label { 
        display: none !important; 
    }

    @media (min-width: 640px) {
        div.dt-container > div.grid:first-of-type,
        div.dt-container > div.grid:last-of-type {
            flex-direction: row !important;
            justify-content: space-between !important;
        }
        div.dt-container > div.grid:first-of-type > div,
        div.dt-container > div.grid:last-of-type > div {
            width: auto !important;
            flex-direction: row !important;
        }
        div.dt-container > div.grid:last-of-type > div:first-child {
            justify-content: flex-start !important;
            margin-right: auto !important;
            gap: 1.5rem !important;
        }

        div.dt-container > div.grid:last-of-type > div:last-child {
            justify-content: flex-end !important;
            margin-left: auto !important;
        }

        div.dt-container > div.grid:first-of-type > div#customFilterWrapper {
            justify-content: flex-end !important;
            margin-left: auto !important;
        }

        /* Select2 Tailwind Override */
        .select2-container .select2-selection--single {
            height: 42px !important;
            border-radius: 0.75rem !important;
            border: 1px solid var(--color-primary-200) !important;
            background-color: var(--color-primary-50) !important;
            display: flex !important;
            align-items: center !important;
        }
        .dark .select2-container .select2-selection--single {
            border-color: var(--color-primary-700) !important;
            background-color: var(--color-primary-950) !important;
        }
        .select2-container .select2-selection--single .select2-selection__rendered {
            color: var(--color-primary-900) !important;
            padding-left: 1rem !important;
            font-size: 14px !important;
        }
        .dark .select2-container .select2-selection--single .select2-selection__rendered {
            color: white !important;
        }
        .select2-container .select2-selection--single .select2-selection__arrow {
            height: 40px !important;
            right: 10px !important;
        }
        .select2-dropdown {
            border-radius: 0.75rem !important;
            border: 1px solid var(--color-primary-200) !important;
            background-color: white !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1) !important;
            overflow: hidden !important;
            z-index: 9999 !important;
        }
        .dark .select2-dropdown {
            border-color: var(--color-primary-700) !important;
            background-color: var(--color-primary-900) !important;
        }
        .select2-results__option {
            padding: 0.5rem 1rem !important;
            font-size: 14px !important;
            color: var(--color-primary-900) !important;
        }
        .dark .select2-results__option {
            color: var(--color-primary-100) !important;
        }
        .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable {
            background-color: var(--color-accent) !important;
            color: white !important;
        }
        .select2-search--dropdown .select2-search__field {
            border-radius: 0.5rem !important;
            border: 1px solid var(--color-primary-200) !important;
            padding: 0.5rem !important;
            background-color: var(--color-primary-50) !important;
        }
        .dark .select2-search--dropdown .select2-search__field {
            border-color: var(--color-primary-700) !important;
            background-color: var(--color-primary-950) !important;
            color: white !important;
        }
        
        .dt-search {
            flex-direction: row !important;
            align-items: center !important;
            width: auto !important;
        }
        .dt-search input { 
            width: auto !important; 
        }
    }
    .dt-info { 
        padding-top: 0 !important; 
        margin-top: 0 !important; 
    }
    
    /* Hapus garis tabel di tbody */
    table.dataTable tbody tr,
    table.dataTable tbody td,
    table.dataTable tbody th {
        border-bottom: none !important;
        border-top: none !important;
    }
</style>
    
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
        
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
        .scrollbar-hide {
            -ms-overflow-style: none;
            scrollbar-width: none;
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

    @stack('modals')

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
            
            const notifBtn = document.querySelector('[onclick="toggleDropdown(\\\'notificationDropdown\\\')"]');
            const notifDropdown = document.getElementById('notificationDropdown');
            if (notifBtn && notifDropdown && !notifBtn.contains(e.target) && !notifDropdown.contains(e.target)) {
                notifDropdown.classList.add('hidden');
            }
        });

        // --- Modal Functions ---
        function openModal(id) {
            const modal = document.getElementById(id);
            const panel = document.getElementById(`${id}-panel`);
            
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            
            // Trigger animation
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    panel.classList.remove('opacity-0', 'scale-95');
                    panel.classList.add('opacity-100', 'scale-100');
                });
            });
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            const panel = document.getElementById(`${id}-panel`);
            
            panel.classList.remove('opacity-100', 'translate-y-0', 'sm:scale-100');
            panel.classList.add('opacity-0', 'translate-y-4', 'sm:translate-y-0', 'sm:scale-95');
            
            setTimeout(() => {
                modal.style.display = 'none';
                document.body.style.overflow = '';
            }, 200);
        }
    </script>
    
    <!-- DataTables & jQuery & Select2 -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.0.3/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.0.3/js/dataTables.tailwindcss.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.3/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <script>
        // Global DataTables Configuration
        $.extend(true, $.fn.dataTable.defaults, {
            responsive: true,
            language: {
                search: "", 
                searchPlaceholder: "Cari data...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                processing: '<div class="flex items-center justify-center gap-2 text-primary-600 dark:text-primary-400"><svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Memuat data...</div>'
            },
            layout: {
                topStart: 'search',
                topEnd: null,
                bottomStart: ['pageLength', 'info'],
                bottomEnd: 'paging'
            },
            createdRow: function(row, data, dataIndex) {
                $(row).addClass('hover:bg-primary-50/30 dark:hover:bg-primary-950/20 transition-colors');
            }
        });
    </script>
    
    @stack('scripts')
    
    <!-- Global SweetAlert2 Notifications -->
    <style>
        /* Adjust Toast Position and Size */
        .swal2-container.swal2-top-end {
            top: 75px !important; /* Move down below the topbar */
            right: 24px !important; /* Slight margin from the right */
        }
        .swal2-popup.swal2-toast {
            font-size: 0.875rem !important; /* Make text smaller */
            padding: 0.5rem 0.75rem !important;
            min-height: auto !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06) !important;
        }
        .swal2-popup.swal2-toast .swal2-title {
            font-size: 0.875rem !important;
            margin: 0.25rem 0 !important;
        }
        .swal2-popup.swal2-toast .swal2-icon {
            transform: scale(0.7) !important; /* Make the icon smaller */
            margin: 0 0.5rem 0 0 !important;
        }

        /* Adjust Delete Confirmation Popup Size */
        .swal2-popup:not(.swal2-toast) {
            width: 24em !important;
            padding: 1.5em !important;
            border-radius: 1.25rem !important;
        }
        .swal2-popup:not(.swal2-toast) .swal2-title {
            font-size: 1.15rem !important;
        }
        .swal2-popup:not(.swal2-toast) .swal2-html-container {
            font-size: 0.875rem !important;
            margin-top: 0.5rem !important;
        }
        .swal2-popup:not(.swal2-toast) .swal2-icon {
            transform: scale(0.65) !important;
            margin: 0.5em auto 0.5em !important;
        }
        .swal2-popup:not(.swal2-toast) .swal2-actions {
            margin-top: 1em !important;
        }
        .swal2-popup:not(.swal2-toast) .swal2-styled {
            padding: 0.5em 1.25em !important;
            font-size: 0.875rem !important;
            border-radius: 0.75rem !important;
            font-weight: 600 !important;
        }
    </style>
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        @if(session('success'))
            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            });
        @endif

        @if(session('error'))
            Toast.fire({
                icon: 'error',
                title: "{{ session('error') }}"
            });
        @endif
    </script>
</body>
</html>