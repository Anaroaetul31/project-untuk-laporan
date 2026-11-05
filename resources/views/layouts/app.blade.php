<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('images/laravel-logomark.svg') }}" type="image/svg+xml">
    <link rel="shortcut icon" href="{{ asset('images/laravel-logomark.svg') }}" type="image/svg+xml">
    <title>@yield('title', 'Stoknesia — Sistem Inventoris & Gudang Enterprise')</title>

    <!-- Favicon (Official Laravel Red Logo) -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <!-- Google Fonts: Plus Jakarta Sans & Inter (Exact font from Daftar Barang) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,700&display=swap" rel="stylesheet">

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind CSS Script CDN + Custom Config -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        emerald: {
                            50: '#fdf2f5',
                            100: '#fae6eb',
                            200: '#f5c2ce',
                            300: '#f091a9',
                            400: '#eb587b',
                            500: '#e42558',
                            600: '#cd1c46',
                            700: '#a81638',
                            800: '#8b1531',
                            900: '#75152c',
                            950: '#410715',
                        },
                        brand: {
                            50: '#fdf2f5',
                            100: '#fae6eb',
                            200: '#f5c2ce',
                            300: '#f091a9',
                            400: '#eb587b',
                            500: '#e42558',
                            600: '#cd1c46',
                            700: '#a81638',
                            800: '#8b1531',
                            900: '#75152c',
                            950: '#410715',
                        },
                        teal: {
                            50: '#fdf2f5',
                            100: '#fae6eb',
                            200: '#f5c2ce',
                            300: '#f091a9',
                            400: '#eb587b',
                            500: '#e42558',
                            600: '#cd1c46',
                            700: '#a81638',
                            800: '#8b1531',
                            900: '#75152c',
                            950: '#410715',
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'sans-serif'],
                        heading: ['Plus Jakarta Sans', '-apple-system', 'BlinkMacSystemFont', 'sans-serif'],
                        body: ['Plus Jakarta Sans', '-apple-system', 'BlinkMacSystemFont', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    boxShadow: {
                        'card': '0 4px 20px -2px rgba(15, 23, 42, 0.04), 0 2px 6px -1px rgba(15, 23, 42, 0.02)',
                        'card-hover': '0 16px 32px -4px rgba(15, 23, 42, 0.08), 0 4px 12px -2px rgba(15, 23, 42, 0.04)',
                        'glow': '0 0 20px -3px rgba(6, 182, 212, 0.35)',
                    }
                }
            }
        }
    </script>

    <style>
        * {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
            font-feature-settings: "cv02", "cv03", "cv04", "cv11";
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        body, button, input, select, textarea {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            font-size: 14px;
            color: #1e293b;
            background-color: #f8fafc;
        }
        h1, h2, h3, h4, h5, h6, .font-heading {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif !important;
            letter-spacing: -0.025em;
        }
        /* Menyembunyikan inline alert lama (banner) agar hanya fokus ke popup Swal */
        #flashAlert, #flashAlertError {
            display: none !important;
        }

        /* Animated SVG checkmark keyframes */
        @keyframes swal-circle-draw {
            to { stroke-dashoffset: 0; }
        }
        @keyframes swal-check-draw {
            to { stroke-dashoffset: 0; }
        }
        @keyframes swal-dot-pop {
            0%   { opacity: 0; transform: scale(0); }
            60%  { opacity: 1; transform: scale(1.3); }
            100% { opacity: 1; transform: scale(1); }
        }

        /* Custom Smooth Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 99px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        
        /* Smooth Sidebar Collapse / Mini Mode Transition */
        #app-sidebar {
            transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow-y: auto;
            overflow-x: hidden;
        }
        #app-topbar, #app-main {
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Collapsed / Mini Mode (Icon-Only Mode) Styles */
        #app-sidebar.collapsed {
            width: 4rem !important;
        }
        #app-topbar.collapsed, #app-main.collapsed {
            margin-left: 4rem !important;
        }

        /* Hide labels, logo full, chevrons, and submenus when collapsed */
        #app-sidebar.collapsed .sidebar-label,
        #app-sidebar.collapsed .dropdown-chevron,
        #app-sidebar.collapsed .sidebar-submenu,
        #app-sidebar.collapsed .sidebar-bottom {
            display: none !important;
        }

        /* Center brand icon when collapsed */
        #app-sidebar.collapsed #sidebarLogoFull { display: none !important; }
        #app-sidebar.collapsed #sidebarLogoIcon { display: block !important; margin: 0 auto; }

        /* Center main nav item icons when collapsed */
        #app-sidebar.collapsed nav {
            padding-left: 0.5rem !important;
            padding-right: 0.5rem !important;
        }
        #app-sidebar.collapsed nav a,
        #app-sidebar.collapsed nav button {
            justify-content: center !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
            gap: 0 !important;
        }
        #app-sidebar.collapsed nav a i,
        #app-sidebar.collapsed nav button i {
            margin: 0 !important;
            width: 1.25rem;
            text-align: center;
        }

        @media print {
            .no-print { display: none !important; }
            main { margin-left: 0 !important; padding: 0 !important; }
        }
        /* === EXECUTIVE GLASS FLOATING TOAST NOTIFICATION === */
        #toast-container { position: fixed; top: 1.5rem; right: 1.5rem; z-index: 99999; display: flex; flex-direction: column; gap: 0.75rem; pointer-events: none; }
        .toast-item {
            pointer-events: all;
            display: flex;
            align-items: flex-start;
            gap: 0.875rem;
            padding: 1rem 1.125rem;
            border-radius: 1rem;
            min-width: 330px;
            max-width: 440px;
            background: rgba(255, 255, 255, 0.94) !important;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            box-shadow: 0 20px 40px -10px rgba(15, 23, 42, 0.12), 0 0 0 1px rgba(15, 23, 42, 0.06);
            animation: toastSpringIn 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .toast-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 24px 48px -12px rgba(15, 23, 42, 0.18), 0 0 0 1px rgba(15, 23, 42, 0.08);
        }
        .toast-item:hover .toast-progress {
            animation-play-state: paused !important;
        }
        .toast-item.toast-hide { animation: toastSpringOut 0.3s ease forwards; }
        .toast-progress { position: absolute; bottom: 0; left: 0; height: 2.5px; border-radius: 0 0 1rem 1rem; animation: toastProgress linear forwards; }
        
        @keyframes toastSpringIn {
            from { opacity: 0; transform: translateY(-16px) scale(0.94); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes toastSpringOut {
            from { opacity: 1; transform: translateY(0) scale(1); }
            to { opacity: 0; transform: translateY(-16px) scale(0.94); }
        }
        @keyframes toastProgress { from { width: 100%; } to { width: 0%; } }

        /* Modern Toast Theme variants */
        .toast-success { border-left: 4px solid #d90429 !important; }
        .toast-error   { border-left: 4px solid #f43f5e !important; }
        .toast-warning { border-left: 4px solid #f59e0b !important; }
        .toast-info    { border-left: 4px solid #3b82f6 !important; }

        /* Dark Mode Toast Styling */
        html.dark .toast-item {
            background: rgba(15, 23, 42, 0.95) !important;
            box-shadow: 0 24px 50px -12px rgba(0, 0, 0, 0.7), 0 0 0 1px rgba(255, 255, 255, 0.08) !important;
            color: #f1f5f9 !important;
        }
        html.dark .toast-msg-text { color: #f1f5f9 !important; }
        html.dark .toast-close-btn:hover { background: #1e293b !important; color: #cbd5e1 !important; }

        /* === CUSTOM CONFIRM MODAL === */
        #confirm-overlay {
            position: fixed; inset: 0; z-index: 99999;
            background: rgba(9, 13, 22, 0.65);
            backdrop-filter: blur(8px);
            display: flex; align-items: center; justify-content: center;
            opacity: 0; pointer-events: none;
            transition: opacity 0.2s ease;
        }
        #confirm-overlay.active { opacity: 1; pointer-events: all; }
        #confirm-box {
            background: #ffffff;
            border-radius: 1.5rem;
            padding: 2rem;
            max-width: 420px; width: 90%;
            box-shadow: 0 32px 80px -12px rgba(0,0,0,0.35), 0 0 0 1px rgba(0,0,0,0.06);
            transform: scale(0.88) translateY(20px);
            transition: transform 0.3s cubic-bezier(0.34,1.56,0.64,1);
            display: flex; flex-direction: column; align-items: center; text-align: center; gap: 1rem;
        }
        #confirm-overlay.active #confirm-box { transform: scale(1) translateY(0); }
        #confirm-icon-wrap {
            width: 4rem; height: 4rem; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
        }
        #confirm-title { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1.1rem; font-weight: 800; color: #0f172a; margin: 0; letter-spacing: -0.01em; }
        #confirm-message { font-size: 0.875rem; color: #64748b; font-weight: 500; line-height: 1.6; margin: 0; }
        #confirm-actions { display: flex; gap: 0.75rem; width: 100%; margin-top: 0.5rem; }
        #confirm-cancel {
            flex: 1; padding: 0.7rem; border-radius: 0.875rem; border: 1.5px solid #e2e8f0;
            background: #f8fafc; color: #475569; font-size: 0.875rem; font-weight: 700;
            cursor: pointer; transition: all 0.15s ease;
        }
        #confirm-cancel:hover { background: #f1f5f9; border-color: #cbd5e1; color: #334155; }
        #confirm-ok {
            flex: 1; padding: 0.7rem; border-radius: 0.875rem; border: none;
            font-size: 0.875rem; font-weight: 700; cursor: pointer; transition: all 0.15s ease;
            color: #fff;
        }
        #confirm-ok:hover { transform: translateY(-1px); box-shadow: 0 4px 16px -2px rgba(0,0,0,0.2); }
        /* Dark mode confirm */
        html.dark #confirm-box { background: #0b0f19; box-shadow: 0 32px 80px -12px rgba(0,0,0,0.8), 0 0 0 1px rgba(6,182,212,0.2); }
        html.dark #confirm-title { color: #f1f5f9; }
        html.dark #confirm-message { color: #94a3b8; }
        html.dark #confirm-cancel { background: #1e293b; border-color: #334155; color: #94a3b8; }
        html.dark #confirm-cancel:hover { background: #0f172a; }

        /* Dark mode styles are injected via JavaScript after Tailwind loads */
    </style>
    @yield('styles')
</head>
<body class="bg-slate-100 text-slate-800 antialiased selection:bg-emerald-600 selection:text-white min-h-full flex flex-col">

    <!-- Akses Digital Executive Deep Slate Charcoal Sidebar -->
    <aside id="app-sidebar" class="w-64 h-screen fixed top-0 left-0 bg-gradient-to-b from-[#0f1014] to-[#1c080b] text-white z-50 flex flex-col justify-between border-r border-brand-500/40 shadow-2xl no-print">
        <div>
            <!-- Brand Header with Collapsible Akses Digital Logo -->
            <div class="px-3 py-5 border-b border-white/10 flex items-center justify-center">
                <a href="{{ route('dashboard') }}" class="block hover:opacity-90 transition-opacity">
                    <img id="sidebarLogoFull" src="{{ asset('images/perusahaan/BG-1.png') }}" alt="Fibertrust Logo" class="h-14 w-auto max-w-[210px] object-contain brightness-0 invert opacity-95">
                    <img id="sidebarLogoIcon" src="{{ asset('images/perusahaan/fbtnew.png') }}" alt="Fibertrust Icon" class="h-10 w-auto object-contain hidden brightness-0 invert opacity-95">
                </a>
            </div>

            <!-- Main Navigation Menu -->
            <nav class="p-3.5 space-y-1.5">
                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}" title="Dashboard" class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl text-xs transition-all duration-200 {{ request()->routeIs('dashboard') ? 'text-brand-400 font-bold bg-brand-600/10 border border-brand-500/30 shadow-sm shadow-sm shadow-2xs' : 'text-white/80 font-medium hover:text-white hover:bg-white/15' }}">
                    <i class="fa-solid fa-chart-pie text-sm w-4 text-center {{ request()->routeIs('dashboard') ? 'text-brand-500 drop-shadow-sm' : 'text-white/70' }}"></i>
                    <span class="sidebar-label">Dashboard</span>
                </a>


                <!-- Master Data Menu Group -->
                @canany(['view_barang', 'view_kategori_barang', 'view_gudang', 'view_pemasok', 'kelola_wilayah'])
                <div class="sidebar-menu-group space-y-1" data-menu-id="master_data">
                    <button type="button" title="Master Data" class="sidebar-dropdown-toggle w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs transition-all duration-200 cursor-pointer {{ request()->routeIs('barang.*') || request()->routeIs('kategori_barang.*') || request()->routeIs('gudang.*') || request()->routeIs('pemasok.*') || request()->routeIs('wilayah_pelayanan.*') ? 'text-brand-400 font-bold bg-brand-600/10 border border-brand-500/30 shadow-sm' : 'text-white/80 font-medium hover:text-white hover:bg-white/15' }}">
                        <div class="flex items-center gap-3.5">
                            <i class="fa-solid fa-database text-sm w-4 text-center {{ request()->routeIs('barang.*') || request()->routeIs('kategori_barang.*') || request()->routeIs('gudang.*') || request()->routeIs('pemasok.*') || request()->routeIs('wilayah_pelayanan.*') ? 'text-brand-500 drop-shadow-sm' : 'text-white/70' }}"></i>
                            <span class="sidebar-label">Master Data</span>
                        </div>
                        <i class="fa-solid fa-chevron-down text-[10px] opacity-60 sidebar-label inline-block transition-transform duration-200 dropdown-chevron {{ request()->routeIs('barang.*') || request()->routeIs('kategori_barang.*') || request()->routeIs('gudang.*') || request()->routeIs('pemasok.*') || request()->routeIs('wilayah_pelayanan.*') ? '' : '-rotate-90' }}"></i>
                    </button>

                    <!-- Submenu Tree Line Container -->
                    <div class="sidebar-submenu ml-4 pl-3.5 border-l border-slate-800/70 space-y-1 py-1 {{ request()->routeIs('barang.*') || request()->routeIs('kategori_barang.*') || request()->routeIs('gudang.*') || request()->routeIs('pemasok.*') || request()->routeIs('wilayah_pelayanan.*') ? '' : 'hidden' }}">
                        @canany(['view_kategori_barang', 'view_barang'])
                        <a href="{{ route('kategori_barang.index') }}" title="Kategori Barang" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs transition-all duration-200 {{ request()->routeIs('kategori_barang.*') ? 'bg-brand-600/20 text-brand-400 font-bold border border-brand-500/30 shadow-sm shadow-sm' : 'text-white/80 font-medium hover:text-white hover:bg-white/15' }}">
                            <i class="fa-solid fa-tags text-[11px] w-3.5 text-center"></i>
                            <span class="sidebar-label">Kategori Barang</span>
                        </a>
                        @endcanany
                        @can('view_barang')
                        <a href="{{ route('barang.index') }}" title="Daftar Barang" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs transition-all duration-200 {{ request()->routeIs('barang.*') ? 'bg-brand-600/20 text-brand-400 font-bold border border-brand-500/30 shadow-sm shadow-sm' : 'text-white/80 font-medium hover:text-white hover:bg-white/15' }}">
                            <i class="fa-solid fa-boxes-stacked text-[11px] w-3.5 text-center"></i>
                            <span class="sidebar-label">Daftar Barang</span>
                        </a>
                        @endcan
                        
                        @can('view_gudang')
                        <a href="{{ route('gudang.index') }}" title="Warehouse" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs transition-all duration-200 {{ request()->routeIs('gudang.*') ? 'bg-brand-600/20 text-brand-400 font-bold border border-brand-500/30 shadow-sm shadow-sm' : 'text-white/80 font-medium hover:text-white hover:bg-white/15' }}">
                            <i class="fa-solid fa-warehouse text-[11px] w-3.5 text-center"></i>
                            <span class="sidebar-label">Warehouse</span>
                        </a>
                        @endcan
                        
                        @can('view_pemasok')
                        <a href="{{ route('pemasok.index') }}" title="Data Supplier / Toko" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs transition-all duration-200 {{ request()->routeIs('pemasok.*') ? 'bg-brand-600/20 text-brand-400 font-bold border border-brand-500/30 shadow-sm shadow-sm' : 'text-white/80 font-medium hover:text-white hover:bg-white/15' }}">
                            <i class="fa-solid fa-store text-[11px] w-3.5 text-center"></i>
                            <span class="sidebar-label">Data Supplier / Toko</span>
                        </a>
                        @endcan
                        
                        @can('kelola_wilayah')
                        <a href="{{ route('wilayah_pelayanan.index') }}" title="Wilayah Pelayanan" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs transition-all duration-200 {{ request()->routeIs('wilayah_pelayanan.*') ? 'bg-brand-600/20 text-brand-400 font-bold border border-brand-500/30 shadow-sm shadow-sm' : 'text-white/80 font-medium hover:text-white hover:bg-white/15' }}">
                            <i class="fa-solid fa-map-location-dot text-[11px] w-3.5 text-center"></i>
                            <span class="sidebar-label">Wilayah Pelayanan</span>
                        </a>
                        @endcan
                    </div>
                </div>
                @endcanany

                @canany(['view_pegawai', 'kelola_jabatan'])
                <!-- Kepegawaian (HR) Menu Group -->
                <div class="sidebar-menu-group space-y-1" data-menu-id="kepegawaian">
                    <button type="button" title="Kepegawaian" class="sidebar-dropdown-toggle w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs transition-all duration-200 cursor-pointer {{ request()->routeIs('pegawai.*') || request()->routeIs('jabatan.*') ? 'text-brand-400 font-bold bg-brand-600/10 border border-brand-500/30 shadow-sm' : 'text-white/80 font-medium hover:text-white hover:bg-white/15' }}">
                        <div class="flex items-center gap-3.5">
                            <i class="fa-solid fa-users text-sm w-4 text-center {{ request()->routeIs('pegawai.*') || request()->routeIs('jabatan.*') ? 'text-brand-500 drop-shadow-sm' : 'text-white/70' }}"></i>
                            <span class="sidebar-label">Kepegawaian</span>
                        </div>
                        <i class="fa-solid fa-chevron-down text-[10px] opacity-60 sidebar-label inline-block transition-transform duration-200 dropdown-chevron {{ request()->routeIs('pegawai.*') || request()->routeIs('jabatan.*') ? '' : '-rotate-90' }}"></i>
                    </button>

                    <!-- Submenu Tree Line Container -->
                    <div class="sidebar-submenu ml-4 pl-3.5 border-l border-slate-800/70 space-y-1 py-1 {{ request()->routeIs('pegawai.*') || request()->routeIs('jabatan.*') ? '' : 'hidden' }}">
                        @can('view_pegawai')
                        <a href="{{ route('pegawai.index') }}" title="Data Pegawai" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs transition-all duration-200 {{ request()->routeIs('pegawai.*') ? 'bg-brand-600/20 text-brand-400 font-bold border border-brand-500/30 shadow-sm shadow-sm' : 'text-white/80 font-medium hover:text-white hover:bg-white/15' }}">
                            <i class="fa-solid fa-users-gear text-[11px] w-3.5 text-center"></i>
                            <span class="sidebar-label">Data Pegawai</span>
                        </a>
                        @endcan
                        @can('kelola_jabatan')
                        <a href="{{ route('jabatan.index') }}" title="Manajemen Jabatan" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs transition-all duration-200 {{ request()->routeIs('jabatan.*') ? 'bg-brand-600/20 text-brand-400 font-bold border border-brand-500/30 shadow-sm shadow-sm' : 'text-white/80 font-medium hover:text-white hover:bg-white/15' }}">
                            <i class="fa-solid fa-user-shield text-[11px] w-3.5 text-center"></i>
                            <span class="sidebar-label">Manajemen Jabatan</span>
                        </a>
                        @endcan
                    </div>
                </div>
                @endcanany


                <!-- Pengadaan Menu Group -->
                @canany(['view_po', 'view_faktur', 'terima_barang'])
                <div class="sidebar-menu-group space-y-1" data-menu-id="pengadaan">
                    <button type="button" title="Pengadaan" class="sidebar-dropdown-toggle w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs transition-all duration-200 cursor-pointer {{ request()->routeIs('purchase_order.*') || request()->routeIs('faktur_pemasok.*') ? 'text-brand-400 font-bold bg-brand-600/10 border border-brand-500/30 shadow-sm' : 'text-white/80 font-medium hover:text-white hover:bg-white/15' }}">
                        <div class="flex items-center gap-3.5">
                            <i class="fa-solid fa-cart-shopping text-sm w-4 text-center {{ request()->routeIs('purchase_order.*') || request()->routeIs('faktur_pemasok.*') ? 'text-brand-500 drop-shadow-sm' : 'text-white/70' }}"></i>
                            <span class="sidebar-label">Pengadaan</span>
                        </div>
                        <i class="fa-solid fa-chevron-down text-[10px] opacity-60 sidebar-label inline-block transition-transform duration-200 dropdown-chevron {{ request()->routeIs('purchase_order.*') || request()->routeIs('faktur_pemasok.*') ? '' : '-rotate-90' }}"></i>
                    </button>

                    <!-- Submenu Tree Line Container -->
                    <div class="sidebar-submenu ml-4 pl-3.5 border-l border-slate-800/70 space-y-1 py-1 {{ request()->routeIs('purchase_order.*') || request()->routeIs('faktur_pemasok.*') ? '' : 'hidden' }}">
                        @can('view_po')
                        <a href="{{ route('purchase_order.index') }}" title="Purchase Order" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs transition-all duration-200 {{ request()->routeIs('purchase_order.*') ? 'bg-brand-600/20 text-brand-400 font-bold border border-brand-500/30 shadow-sm shadow-sm' : 'text-white/80 font-medium hover:text-white hover:bg-white/15' }}">
                            <i class="fa-solid fa-file-signature text-[11px] w-3.5 text-center"></i>
                            <span class="sidebar-label">Purchase Order</span>
                        </a>
                        @endcan
                        @canany(['view_faktur', 'terima_barang'])
                        <a href="{{ route('faktur_pemasok.index') }}" title="Supplier Invoice" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs transition-all duration-200 {{ request()->routeIs('faktur_pemasok.*') ? 'bg-brand-600/20 text-brand-400 font-bold border border-brand-500/30 shadow-sm shadow-sm' : 'text-white/80 font-medium hover:text-white hover:bg-white/15' }}">
                            <i class="fa-solid fa-receipt text-[11px] w-3.5 text-center"></i>
                            <span class="sidebar-label">Supplier Invoice</span>
                        </a>
                        @endcanany
                    </div>
                </div>
                @endcanany

                <!-- Inventory & Assets Menu Group -->
                @canany(['view_transaksi_gudang', 'view_pengajuan_transfer', 'view_aset', 'edit_gudang'])
                <div class="sidebar-menu-group space-y-1" data-menu-id="inventory_assets">
                    <button type="button" title="Inventaris & Gudang" class="sidebar-dropdown-toggle w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs transition-all duration-200 cursor-pointer {{ request()->routeIs('transaksi_gudang.*') || request()->routeIs('aset.*') || request()->routeIs('permintaan_barang.*') || request()->routeIs('pengajuan_transfer.*') ? 'text-brand-400 font-bold bg-brand-600/10 border border-brand-500/30 shadow-sm' : 'text-white/80 font-medium hover:text-white hover:bg-white/15' }}">
                        <div class="flex items-center gap-3.5">
                            <i class="fa-solid fa-warehouse text-sm w-4 text-center {{ request()->routeIs('transaksi_gudang.*') || request()->routeIs('aset.*') || request()->routeIs('permintaan_barang.*') || request()->routeIs('pengajuan_transfer.*') ? 'text-brand-500 drop-shadow-sm' : 'text-white/70' }}"></i>
                            <span class="sidebar-label">Gudang & Aset</span>
                        </div>
                        <i class="fa-solid fa-chevron-down text-[10px] opacity-60 sidebar-label inline-block transition-transform duration-200 dropdown-chevron {{ request()->routeIs('transaksi_gudang.*') || request()->routeIs('aset.*') || request()->routeIs('permintaan_barang.*') || request()->routeIs('pengajuan_transfer.*') ? '' : '-rotate-90' }}"></i>
                    </button>

                    <!-- Submenu Tree Line Container -->
                    <div class="sidebar-submenu ml-4 pl-3.5 border-l border-slate-800/70 space-y-1 py-1 {{ request()->routeIs('transaksi_gudang.*') || request()->routeIs('aset.*') || request()->routeIs('permintaan_barang.*') || request()->routeIs('pengajuan_transfer.*') ? '' : 'hidden' }}">
                        @can('view_transaksi_gudang')
                        <a href="{{ route('transaksi_gudang.index') }}" title="Transaksi Gudang" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs transition-all duration-200 {{ request()->routeIs('transaksi_gudang.*') ? 'bg-brand-600/20 text-brand-400 font-bold border border-brand-500/30 shadow-sm shadow-sm' : 'text-white/80 font-medium hover:text-white hover:bg-white/15' }}">
                            <i class="fa-solid fa-right-left text-[11px] w-3.5 text-center"></i>
                            <span class="sidebar-label">Transaksi Gudang</span>
                        </a>
                        @endcan
                        
                        @canany(['view_pengajuan_transfer', 'view_transaksi_gudang'])
                        <a href="{{ route('pengajuan_transfer.index') }}" title="Transfer Antar Gudang" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs transition-all duration-200 {{ request()->routeIs('pengajuan_transfer.*') ? 'bg-brand-600/20 text-brand-400 font-bold border border-brand-500/30 shadow-sm shadow-sm' : 'text-white/80 font-medium hover:text-white hover:bg-white/15' }}">
                            <i class="fa-solid fa-truck-ramp-box text-[11px] w-3.5 text-center"></i>
                            <span class="sidebar-label">Transfer Antar Gudang</span>
                        </a>
                        @endcanany
                        
                        @can('view_aset')
                        <a href="{{ route('aset.index') }}" title="Manajemen Aset" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs transition-all duration-200 {{ request()->routeIs('aset.*') ? 'bg-brand-600/20 text-brand-400 font-bold border border-brand-500/30 shadow-sm shadow-sm' : 'text-white/80 font-medium hover:text-white hover:bg-white/15' }}">
                            <i class="fa-solid fa-tower-cell text-[11px] w-3.5 text-center"></i>
                            <span class="sidebar-label">Manajemen Aset</span>
                        </a>
                        @endcan

                        @can('view_transaksi_gudang')
                        <a href="{{ route('permintaan_barang.index') }}" title="Permintaan Barang" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs transition-all duration-200 {{ request()->routeIs('permintaan_barang.*') ? 'bg-brand-600/20 text-brand-400 font-bold border border-brand-500/30 shadow-sm shadow-sm' : 'text-white/80 font-medium hover:text-white hover:bg-white/15' }}">
                            <i class="fa-solid fa-box-open text-[11px] w-3.5 text-center"></i>
                            <span class="sidebar-label">Permintaan Barang</span>
                        </a>
                        @endcan
                    </div>
                </div>
                @endcanany
                
                @canany(['kelola_permission', 'lihat_log_aktivitas'])
                <!-- Sistem & Keamanan Menu Group -->
                <div class="sidebar-menu-group space-y-1" data-menu-id="sistem_keamanan">
                    <button type="button" title="Sistem & Keamanan" class="sidebar-dropdown-toggle w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs transition-all duration-200 cursor-pointer {{ request()->routeIs('permission.*') || request()->routeIs('activity_log.*') ? 'text-brand-400 font-bold bg-brand-600/10 border border-brand-500/30 shadow-sm' : 'text-white/80 font-medium hover:text-white hover:bg-white/15' }}">
                        <div class="flex items-center gap-3.5">
                            <i class="fa-solid fa-gears text-sm w-4 text-center {{ request()->routeIs('permission.*') || request()->routeIs('activity_log.*') ? 'text-brand-500 drop-shadow-sm' : 'text-white/70' }}"></i>
                            <span class="sidebar-label">Sistem & Keamanan</span>
                        </div>
                        <i class="fa-solid fa-chevron-down text-[10px] opacity-60 sidebar-label inline-block transition-transform duration-200 dropdown-chevron {{ request()->routeIs('permission.*') || request()->routeIs('activity_log.*') ? '' : '-rotate-90' }}"></i>
                    </button>

                    <!-- Submenu Tree Line Container -->
                    <div class="sidebar-submenu ml-4 pl-3.5 border-l border-slate-800/70 space-y-1 py-1 {{ request()->routeIs('permission.*') || request()->routeIs('activity_log.*') ? '' : 'hidden' }}">
                        @can('kelola_permission')
                        <a href="{{ route('permission.index') }}" title="Manajemen Permission" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs transition-all duration-200 {{ request()->routeIs('permission.*') ? 'bg-brand-600/20 text-brand-400 font-bold border border-brand-500/30 shadow-sm shadow-sm' : 'text-white/80 font-medium hover:text-white hover:bg-white/15' }}">
                            <i class="fa-solid fa-key text-[11px] w-3.5 text-center"></i>
                            <span class="sidebar-label">Manajemen Permission</span>
                        </a>
                        @endcan
                        @can('lihat_log_aktivitas')
                        <a href="{{ route('activity_log.index') }}" title="Log Aktivitas" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs transition-all duration-200 {{ request()->routeIs('activity_log.*') ? 'bg-brand-600/20 text-brand-400 font-bold border border-brand-500/30 shadow-sm shadow-sm' : 'text-white/80 font-medium hover:text-white hover:bg-white/15' }}">
                            <i class="fa-solid fa-clock-rotate-left text-[11px] w-3.5 text-center"></i>
                            <span class="sidebar-label">Log Aktivitas</span>
                        </a>
                        @endcan
                    </div>
                </div>
                @endcanany
            </nav>
        </div>

    </aside>

    <!-- Topbar Header (Corporate Modern Reference Header) -->
    <header id="app-topbar" class="ml-64 bg-white/95 backdrop-blur-md border-b border-slate-200/80 px-8 py-3.5 sticky top-0 z-40 flex items-center justify-between shadow-2xs no-print">
        <!-- Left: Toggle Sidebar & Quick Search -->
        <div class="flex items-center gap-3">
            <button type="button" id="btnToggleSidebar" class="w-9 h-9 rounded-xl text-slate-500 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition-colors cursor-pointer">
                <i class="fa-solid fa-bars text-sm"></i>
            </button>
            <div class="w-80 sm:w-96 relative">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" placeholder="Search or type command..." class="w-full pl-9 pr-14 py-2 bg-slate-100/70 border border-slate-200/80 rounded-full text-xs font-medium !text-slate-900 focus:outline-none focus:bg-white focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 transition-all shadow-sm placeholder:text-slate-400">
                <div class="absolute right-3 top-1/2 -translate-y-1/2">
                    <kbd class="px-1.5 py-0.5 text-[10px] font-bold text-slate-400 bg-white border border-slate-200/90 rounded-md shadow-sm">⌘K</kbd>
                </div>
            </div>
        </div>

        <!-- Right: Actions & User Avatar Circle -->
        <div class="flex items-center gap-2">
            <!-- Dark Mode Toggle Button -->
            <button type="button" id="btnDarkMode" class="w-9 h-9 rounded-full bg-slate-100/80 text-slate-600 hover:bg-slate-200/80 flex items-center justify-center transition-colors cursor-pointer">
                <i id="iconDarkMode" class="fa-regular fa-moon text-xs"></i>
            </button>

            <!-- Notification Icon Button & Dropdown -->
            <div class="relative me-2">
                <button type="button" id="btnNotif" class="relative text-slate-600 hover:text-slate-900 w-9 h-9 rounded-full bg-slate-100/80 hover:bg-slate-200/80 flex items-center justify-center transition-colors cursor-pointer focus:outline-none">
                    <i class="fa-regular fa-bell text-sm text-slate-700"></i>
                    @if(($globalNotif['totalNotif'] ?? 0) > 0)
                        <span class="flex h-2.5 w-2.5 absolute top-1.5 right-1.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500 ring-2 ring-white"></span>
                        </span>
                    @endif
                </button>

                <!-- Notification Dropdown Modal Card -->
                <div id="notifDropdown" class="hidden absolute right-0 top-12 w-84 sm:w-96 bg-white border border-slate-200/90 rounded-3xl shadow-2xl z-50 overflow-hidden transform transition-all duration-200">
                    <!-- Header -->
                    <div class="px-5 py-4 bg-slate-900 text-white flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-xl bg-emerald-500/20 text-white drop-shadow-sm flex items-center justify-center text-xs font-bold border border-emerald-500/30">
                                <i class="fa-solid fa-bell"></i>
                            </div>
                            <div>
                                <h4 class="font-heading font-extrabold text-xs text-white tracking-wide">Pusat Notifikasi</h4>
                                <p class="text-[10px] text-white/70 font-medium">Update aktivitas stok & pengadaan</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 text-[10px] font-bold rounded-full flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            {{ $globalNotif['totalNotif'] ?? 3 }} Baru
                        </span>
                    </div>

                    <!-- Notification Items Container -->
                    <div class="divide-y divide-slate-100 max-h-80 overflow-y-auto bg-slate-50/40">
                        <!-- Notification Item 1: Low Stock Alert -->
                        <a href="{{ route('transaksi_gudang.index') }}" class="p-4 flex items-start gap-3.5 hover:bg-slate-100/70 transition-colors group">
                            <div class="w-9 h-9 rounded-2xl bg-amber-50 text-amber-700 border border-amber-200/80 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                                <i class="fa-solid fa-triangle-exclamation text-sm"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-1 mb-0.5">
                                    <p class="text-xs font-bold text-slate-900 group-hover:text-emerald-700 transition-colors">Stok Barang Menipis / Habis</p>
                                    <span class="text-[10px] font-mono text-white/70 font-medium">Real-Time</span>
                                </div>
                                <p class="text-[11px] text-slate-600 font-medium leading-snug">
                                    Terdapat <strong class="text-slate-900 font-extrabold">{{ $globalNotif['lowStockCount'] ?? 0 }} item barang</strong> yang berada di bawah batas minimum stok fisik gudang.
                                </p>
                            </div>
                        </a>

                        <!-- Notification Item 2: Latest PO Status -->
                        @if(isset($globalNotif['latestPo']) && $globalNotif['latestPo'])
                        <a href="{{ route('purchase_order.show', $globalNotif['latestPo']->id) }}" class="p-4 flex items-start gap-3.5 hover:bg-slate-100/70 transition-colors group">
                            <div class="w-9 h-9 rounded-2xl bg-emerald-50 text-emerald-700 border border-emerald-200/80 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                                <i class="fa-solid fa-file-signature text-sm"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-1 mb-0.5">
                                    <p class="text-xs font-bold text-slate-900 group-hover:text-emerald-700 transition-colors">Purchase Order Terbaru</p>
                                    <span class="text-[10px] font-mono text-white/70 font-medium">{{ $globalNotif['latestPo']->created_at ? $globalNotif['latestPo']->created_at->diffForHumans() : 'Baru saja' }}</span>
                                </div>
                                <p class="text-[11px] text-slate-600 font-medium leading-snug">
                                    Pesanan <strong class="text-slate-900 font-extrabold">{{ $globalNotif['latestPo']->kode_po }}</strong> ke supplier {{ $globalNotif['latestPo']->pemasok->nama_pemasok ?? 'Toko' }} telah terdaftar.
                                </p>
                            </div>
                        </a>
                        @endif

                        <!-- Notification Item 3: Invoice Tagihan Supplier -->
                        <a href="{{ route('faktur_pemasok.index') }}" class="p-4 flex items-start gap-3.5 hover:bg-slate-100/70 transition-colors group">
                            <div class="w-9 h-9 rounded-2xl bg-emerald-50 text-emerald-700 border border-emerald-200/80 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                                <i class="fa-solid fa-receipt text-sm"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-1 mb-0.5">
                                    <p class="text-xs font-bold text-slate-900 group-hover:text-emerald-700 transition-colors">Tagihan Faktur Supplier</p>
                                    <span class="text-[10px] font-mono text-white/70 font-medium">Pending</span>
                                </div>
                                <p class="text-[11px] text-slate-600 font-medium leading-snug">
                                    Ada <strong class="text-slate-900 font-extrabold">{{ $globalNotif['fakturPendingCount'] ?? 0 }} faktur pemasok</strong> yang menunggu proses pelunasan pembayaran.
                                </p>
                            </div>
                        </a>
                    </div>

                    <!-- Footer Link -->
                    <div class="p-3 bg-white border-t border-white/10 text-center">
                        <a href="{{ route('purchase_order.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 hover:text-emerald-800 transition-colors">
                            <span>Lihat Semua Pengadaan</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Profile Badge & Dropdown with Logout -->
            <div class="relative pl-3 border-l border-slate-200">
                <button type="button" id="btnProfileDropdown" class="flex items-center gap-2.5 cursor-pointer focus:outline-none">
                    <div class="text-right leading-tight hidden sm:block">
                        <div class="font-heading font-bold text-xs text-slate-900">{{ Auth::user()->name ?? 'Admin User' }}</div>
                        <div class="text-[10px] text-slate-500 font-semibold truncate max-w-[120px]">{{ Auth::user()->email ?? 'admin@gmail.com' }}</div>
                    </div>
                    <div class="w-8 h-8 rounded-full bg-brand-600 text-white font-extrabold text-xs flex items-center justify-center shadow-sm ring-2 ring-brand-500/20 overflow-hidden shrink-0">
                        @if(Auth::user() && Auth::user()->foto)
                            <img src="{{ Storage::url(Auth::user()->foto) }}" alt="{{ Auth::user()->name }}" class="w-full h-full object-cover pointer-events-none transition-transform duration-75" style="object-position: center {{ Auth::user()->foto_position ?? '15%' }}; transform: scale({{ Auth::user()->foto_zoom ?? '1' }});">
                        @else
                            {{ strtoupper(substr(Auth::user()->name ?? 'AU', 0, 2)) }}
                        @endif
                    </div>
                    <i class="fa-solid fa-chevron-down text-[10px] text-slate-400"></i>
                </button>

                <!-- Profile Dropdown Menu -->
                <div id="profileDropdown" class="hidden absolute right-0 top-12 w-64 bg-white border border-slate-200/80 rounded-2xl shadow-xl z-50 overflow-hidden">
                    <div class="px-4 py-3 border-b border-white/10 bg-slate-50/50 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-emerald-700 text-white font-extrabold text-sm flex items-center justify-center shadow-2xs ring-2 ring-emerald-500/20 overflow-hidden shrink-0">
                            @if(Auth::user() && Auth::user()->foto)
                                <img src="{{ Storage::url(Auth::user()->foto) }}" alt="{{ Auth::user()->name }}" class="w-full h-full object-cover pointer-events-none transition-transform duration-75" style="object-position: center {{ Auth::user()->foto_position ?? '15%' }}; transform: scale({{ Auth::user()->foto_zoom ?? '1' }});">
                            @else
                                {{ strtoupper(substr(Auth::user()->name ?? 'AU', 0, 2)) }}
                            @endif
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-900 truncate">{{ Auth::user()->name ?? 'Admin User' }}</p>
                            <p class="text-[11px] text-slate-500 font-medium truncate">{{ Auth::user()->email ?? 'admin@gmail.com' }}</p>
                            @if(Auth::user() && Auth::user()->wilayahPelayanan)
                                <div class="mt-1 inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200/70 text-[10px] font-semibold">
                                    <i class="fa-solid fa-map-location-dot text-[9px]"></i>
                                    <span class="truncate max-w-[130px]">{{ Auth::user()->wilayahPelayanan->nama_wilayah }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="p-1.5 space-y-1">
                        <a href="{{ route('pengaturan.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:text-emerald-700 hover:bg-emerald-50/60 transition-colors">
                            <i class="fa-solid fa-user-gear text-sm w-4 text-center"></i>
                            <span>Pengaturan Akun</span>
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="w-full">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50/80 transition-colors cursor-pointer text-left">
                                <i class="fa-solid fa-right-from-bracket text-sm w-4 text-center"></i>
                                <span>Keluar (Logout)</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>



    <!-- Main Content Canvas with Blueprint Grid Pattern Accent -->
    <main id="app-main" class="ml-64 p-8 min-h-[calc(100vh-65px)] flex-1 bg-slate-50/60 bg-[linear-gradient(to_right,#f1f5f9_1px,transparent_1px),linear-gradient(to_bottom,#f1f5f9_1px,transparent_1px)] bg-[size:1.5rem_1.5rem]">
        @yield('content')
    </main>

    <!-- ===== FLOATING TOAST CONTAINER ===== -->
    <div id="toast-container"></div>

    <!-- ===== CUSTOM CONFIRM MODAL POPUP ===== -->
    <div id="confirm-overlay">
        <div id="confirm-box">
            <!-- Icon -->
            <div id="confirm-icon-wrap" style="background:#fef2f2;">
                <i id="confirm-icon" class="fa-solid fa-trash-can" style="color:#ef4444;"></i>
            </div>
            <!-- Title & Message -->
            <p id="confirm-title">Konfirmasi Aksi</p>
            <p id="confirm-message">Apakah Anda yakin ingin melanjutkan?</p>
            <!-- Buttons -->
            <div id="confirm-actions">
                <button id="confirm-cancel" type="button">Batal</button>
                <button id="confirm-ok" type="button" style="background: linear-gradient(135deg,#ef4444,#dc2626);">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <!-- ===== GLOBAL IN-APP QR LABEL STUDIO MODAL ===== -->
    <div id="modalQrStudio" class="fixed inset-0 z-[999999] bg-slate-950/80 flex items-center justify-center p-3 sm:p-4 hidden overscroll-contain">
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xl w-full max-w-[380px] sm:max-w-[480px] h-[425px] sm:h-[435px] max-h-[92vh] flex flex-col overflow-hidden relative">
            <iframe id="iframeQrStudioModal" src="" width="100%" height="100%" frameborder="0" style="border:0;" allowfullscreen></iframe>
        </div>
    </div>

    {{-- PHP Flash Data untuk JS --}}
    <script>
        window.__flashSuccess = @json(session('success'));
        window.__flashError   = @json(session('error'));
        window.__flashWarning = @json(session('warning'));
        window.__flashInfo    = @json(session('info'));
        window.__currentRoute = @json(request()->route()?->getName());
        window.__currentUrl   = @json(request()->url());
    </script>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Global QR Label Studio Modal Handlers
        window.openQrStudioModal = function(url) {
            $('#iframeQrStudioModal').attr('src', url);
            $('#modalQrStudio').removeClass('hidden');
            document.body.classList.add('overflow-hidden');
        };

        function closeQrStudioModalGlobal() {
            $('#modalQrStudio').addClass('hidden');
            $('#iframeQrStudioModal').attr('src', '');
            document.body.classList.remove('overflow-hidden');
        }

        $(document).on('click', '#btnCloseQrStudioModal', function() {
            closeQrStudioModalGlobal();
        });

        window.addEventListener('message', function(event) {
            if (event.data === 'closeQrModal') {
                closeQrStudioModalGlobal();
            }
        });

        $(document).on('keydown', function(e) {
            if (e.key === 'Escape' && !$('#modalQrStudio').hasClass('hidden')) {
                closeQrStudioModalGlobal();
            }
        });

        // Sidebar Mini/Expanded Collapse & Submenu Dropdowns
        (function() {
            var sidebar  = document.getElementById('app-sidebar');
            var topbar   = document.getElementById('app-topbar');
            var main     = document.getElementById('app-main');
            var btn      = document.getElementById('btnToggleSidebar');
            var logoFull = document.getElementById('sidebarLogoFull');
            var logoIcon = document.getElementById('sidebarLogoIcon');

            if (!sidebar || !btn) return;

            function setSidebarState(isCollapsed) {
                if (isCollapsed) {
                    sidebar.classList.add('collapsed');
                    if (topbar) topbar.classList.add('collapsed');
                    if (main) main.classList.add('collapsed');
                    if (logoFull) logoFull.classList.add('hidden');
                    if (logoIcon) logoIcon.classList.remove('hidden');
                    localStorage.setItem('sidebarCollapsedState', 'true');
                } else {
                    sidebar.classList.remove('collapsed');
                    if (topbar) topbar.classList.remove('collapsed');
                    if (main) main.classList.remove('collapsed');
                    if (logoFull) logoFull.classList.remove('hidden');
                    if (logoIcon) logoIcon.classList.add('hidden');
                    localStorage.setItem('sidebarCollapsedState', 'false');
                }
            }

            // Restore state on load (Default to EXPANDED if not explicitly collapsed)
            var savedState = localStorage.getItem('sidebarCollapsedState') === 'true';
            setSidebarState(savedState);

            // Toggle Sidebar on Hamburger Button Click
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                var currentlyCollapsed = sidebar.classList.contains('collapsed');
                setSidebarState(!currentlyCollapsed);
            });

            // Restore Submenu Dropdown States from localStorage (Master Data, Pengadaan, Aset Lapangan)
            document.querySelectorAll('.sidebar-menu-group').forEach(function(group) {
                var menuId = group.getAttribute('data-menu-id');
                var submenu = group.querySelector('.sidebar-submenu');
                var chevron = group.querySelector('.dropdown-chevron');

                if (menuId && submenu) {
                    var savedState = localStorage.getItem('sidebarSubmenu_' + menuId);
                    if (savedState === 'open') {
                        submenu.classList.remove('hidden');
                        if (chevron) chevron.classList.remove('-rotate-90');
                    } else if (savedState === 'closed') {
                        submenu.classList.add('hidden');
                        if (chevron) chevron.classList.add('-rotate-90');
                    }
                }
            });

            // Submenu Dropdown Toggle Handler
            var toggleBtns = document.querySelectorAll('.sidebar-dropdown-toggle');
            for(var i = 0; i < toggleBtns.length; i++) {
                toggleBtns[i].onclick = function(e) {
                    e.preventDefault();
                    if (sidebar && sidebar.classList.contains('collapsed')) {
                        setSidebarState(false);
                    }
                    var btnElem = e.currentTarget;
                    var group = btnElem.closest('.sidebar-menu-group');
                    if (group) {
                        var menuId = group.getAttribute('data-menu-id');
                        var submenu = group.querySelector('.sidebar-submenu');
                        var chevron = btnElem.querySelector('.dropdown-chevron');
                        
                        if (submenu) {
                            var isHidden = submenu.classList.contains('hidden');
                            if (isHidden) {
                                submenu.classList.remove('hidden');
                                if (chevron) chevron.classList.remove('-rotate-90');
                                if (menuId) localStorage.setItem('sidebarSubmenu_' + menuId, 'open');
                            } else {
                                submenu.classList.add('hidden');
                                if (chevron) chevron.classList.add('-rotate-90');
                                if (menuId) localStorage.setItem('sidebarSubmenu_' + menuId, 'closed');
                            }
                        }
                    }
                };
            }
        })();

        // Dark Mode Toggle — Inject stylesheet after Tailwind
        (function() {
            var btn  = document.getElementById('btnDarkMode');
            var icon = document.getElementById('iconDarkMode');
            var html = document.documentElement;
            var isDark = localStorage.getItem('darkMode') === 'true';
            var styleTag = null;

            var DARK_CSS = `
                /* === BODY & ROOT === */
                body { background-color: #0a0f1d !important; color: #cbd5e1 !important; }
                ::-webkit-scrollbar-track { background: #0f172a !important; }
                ::-webkit-scrollbar-thumb { background: #334155 !important; }

                /* === TRANSITION (semua elemen) === */
                *, *::before, *::after { transition: background-color 0.25s ease, border-color 0.25s ease, color 0.2s ease, box-shadow 0.2s ease !important; }
                button, a { transition: background-color 0.15s ease, color 0.15s ease, transform 0.15s ease, box-shadow 0.15s ease !important; }

                /* === TOPBAR === */
                #app-topbar { background: rgba(10,15,29,0.98) !important; border-color: rgba(99,102,241,0.15) !important; box-shadow: 0 1px 0 rgba(99,102,241,0.1), 0 4px 24px rgba(0,0,0,0.4) !important; }
                #app-topbar input { background-color: #1a2235 !important; border-color: #334155 !important; color: #e2e8f0 !important; }
                #app-topbar input::placeholder { color: #475569 !important; }
                #app-topbar kbd { background: #0f172a !important; border-color: #334155 !important; color: #475569 !important; }
                #btnDarkMode { background: #1e293b !important; color: #fbbf24 !important; box-shadow: 0 0 12px -2px rgba(251,191,36,0.3) !important; }
                #btnNotif { background: #1e293b !important; color: #94a3b8 !important; }
                #btnToggleSidebar { color: #64748b !important; }

                /* === MAIN BACKGROUND === */
                #app-main { background-color: #080d1a !important; background-image: linear-gradient(to right, #0d1424 1px, transparent 1px), linear-gradient(to bottom, #0d1424 1px, transparent 1px) !important; }

                /* === WHITE & LIGHT BACKGROUNDS === */
                [class*="bg-white"] { background-color: #111827 !important; }
                [class*="bg-slate-50"] { background-color: #131c2e !important; }
                [class*="bg-slate-100"] { background-color: #1a2235 !important; }
                [class*="bg-slate-200"] { background-color: #1e293b !important; }

                /* === COLORED SOFT BACKGROUNDS === */
                [class*="bg-indigo-50"]   { background-color: #1e1b4b !important; }
                [class*="bg-indigo-100"]  { background-color: #2e2768 !important; }
                [class*="bg-violet-50"]   { background-color: #1e1638 !important; }
                [class*="bg-violet-100"]  { background-color: #2a1a5e !important; }
                [class*="bg-emerald-50"]  { background-color: #022c22 !important; }
                [class*="bg-emerald-100"] { background-color: #065f46 !important; }
                [class*="bg-rose-50"]     { background-color: #3b0013 !important; }
                [class*="bg-rose-100"]    { background-color: #881337 !important; }
                [class*="bg-amber-50"]    { background-color: #451a03 !important; }
                [class*="bg-amber-100"]   { background-color: #78350f !important; }
                [class*="bg-teal-50"]     { background-color: #042f2e !important; }
                [class*="bg-sky-50"]      { background-color: #0c2a49 !important; }

                /* === BORDERS === */
                [class*="border-slate-100"],
                [class*="border-slate-200"] { border-color: #1e293b !important; }
                [class*="border-slate-300"] { border-color: #334155 !important; }
                [class*="border-cyan-200"],
                [class*="border-sky-200"],
                [class*="border-indigo-200"] { border-color: #155e75 !important; }
                [class*="border-rose-200"] { border-color: #881337 !important; }
                [class*="divide-slate-100"] > * + * { border-color: #1e293b !important; }

                /* === TEXT === */
                [class*="text-slate-900"] { color: #f1f5f9 !important; }
                [class*="text-white/95"] { color: #e2e8f0 !important; }
                [class*="text-slate-700"] { color: #cbd5e1 !important; }
                [class*="text-slate-600"] { color: #94a3b8 !important; }
                [class*="text-slate-500"] { color: #64748b !important; }
                [class*="text-white/70"] { color: #4b5563 !important; }
                [class*="text-indigo-700"], [class*="text-indigo-600"], [class*="text-sky-600"], [class*="text-cyan-600"] { color: #22d3ee !important; }
                [class*="text-rose-500"], [class*="text-white drop-shadow-sm"]   { color: #fb7185 !important; }
                [class*="text-amber-500"], [class*="text-amber-600"] { color: #fbbf24 !important; }
                [class*="text-cyan-900"] { color: #cffaff !important; }
                [class*="text-rose-900"]    { color: #fecdd3 !important; }
                [class*="text-2xl"], [class*="text-3xl"], [class*="text-4xl"] { color: #f8fafc !important; }

                /* === TABLE === */
                table { background: #0b0f19 !important; }
                thead th { background: #0f172a !important; color: #64748b !important; border-color: #1e293b !important; }
                tbody tr { border-color: #1e293b !important; }
                tbody tr:hover { background: linear-gradient(90deg, rgba(6,182,212,0.06), rgba(14,165,233,0.03)) !important; }
                td { color: #cbd5e1 !important; }

                /* === FORMS === */
                input:not([type="radio"]):not([type="checkbox"]):not([type="file"]):not([type="hidden"]),
                select, textarea {
                    background-color: #111827 !important;
                    border-color: #334155 !important;
                    color: #e2e8f0 !important;
                }
                input::placeholder, textarea::placeholder { color: #475569 !important; }
                input:focus, select:focus, textarea:focus {
                    background-color: #111827 !important;
                    border-color: #06b6d4 !important;
                    box-shadow: 0 0 0 4px rgba(6,182,212,0.18) !important;
                    outline: none !important;
                }

                /* === CARDS GLOW === */
                [class*="rounded-2xl"][class*="shadow"] {
                    box-shadow: 0 4px 32px -4px rgba(0,0,0,0.6), 0 0 0 1px rgba(6,182,212,0.07) !important;
                }
                [class*="rounded-2xl"][class*="border-l-4"] {
                    box-shadow: 0 4px 32px -4px rgba(0,0,0,0.6), 0 0 0 1px rgba(6,182,212,0.08), -3px 0 20px -4px rgba(6,182,212,0.35) !important;
                }

                /* === ACTIVE NAV GLOW === */
                [class*="from-cyan-500"][class*="to-blue-600"] {
                    box-shadow: 0 0 24px -4px rgba(6,182,212,0.6) !important;
                }

                /* === NOTIFICATION DROPDOWN === */
                #notifDropdown {
                    background: #0f172a !important;
                    box-shadow: 0 24px 64px -12px rgba(0,0,0,0.9), 0 0 0 1px rgba(99,102,241,0.12) !important;
                }
                #notifDropdown p { color: #e2e8f0 !important; }

                /* === PROFILE AREA === */
                [class*="border-l"][class*="border-slate-200"] { border-color: #1e293b !important; }

                /* === CANVAS / CHART === */
                canvas { filter: brightness(0.88) contrast(1.12) !important; }
            `;

            function injectDarkStyle() {
                if (!styleTag) {
                    styleTag = document.createElement('style');
                    styleTag.id = 'dark-mode-injected';
                    document.body.appendChild(styleTag);
                }
                styleTag.textContent = DARK_CSS;
            }

            function removeDarkStyle() {
                if (styleTag) { styleTag.textContent = ''; }
            }

            function applyDark(dark) {
                if (dark) {
                    html.classList.add('dark');
                    icon.className = 'fa-solid fa-sun text-xs';
                    injectDarkStyle();
                } else {
                    html.classList.remove('dark');
                    icon.className = 'fa-regular fa-moon text-xs';
                    removeDarkStyle();
                }
            }

            applyDark(isDark);
            btn.addEventListener('click', function() {
                isDark = !isDark;
                localStorage.setItem('darkMode', isDark);
                applyDark(isDark);
            });
        })();

        // Notification Dropdown Toggle
        (function() {
            var btn      = document.getElementById('btnNotif');
            var dropdown = document.getElementById('notifDropdown');

            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                dropdown.classList.toggle('hidden');
            });

            document.addEventListener('click', function(e) {
                if (!dropdown.contains(e.target) && e.target !== btn) {
                    dropdown.classList.add('hidden');
                }
            });
        })();

        // Profile Dropdown Toggle
        (function() {
            var btn      = document.getElementById('btnProfileDropdown');
            var dropdown = document.getElementById('profileDropdown');

            if (btn && dropdown) {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    dropdown.classList.toggle('hidden');
                });

                document.addEventListener('click', function(e) {
                    if (!dropdown.contains(e.target) && !btn.contains(e.target)) {
                        dropdown.classList.add('hidden');
                    }
                });
            }
        })();

        // ===== TOAST NOTIFICATION SYSTEM =====
        window.showToast = function(message, type, duration, title) {
            type = type || 'info';
            duration = duration || 4000;

            var configs = {
                success: { 
                    defaultTitle: 'Berhasil', 
                    icon: 'fa-circle-check', 
                    badgeBg: '#ecfdf5', 
                    badgeBorder: '#a7f3d0', 
                    iconColor: '#10b981', 
                    titleColor: '#047857',
                    prog: 'linear-gradient(90deg, #10b981, #34d399)' 
                },
                error: { 
                    defaultTitle: 'Gagal', 
                    icon: 'fa-circle-exclamation', 
                    badgeBg: '#fff1f2', 
                    badgeBorder: '#fecdd3', 
                    iconColor: '#f43f5e', 
                    titleColor: '#be123c',
                    prog: 'linear-gradient(90deg, #f43f5e, #fb7185)' 
                },
                warning: { 
                    defaultTitle: 'Peringatan', 
                    icon: 'fa-triangle-exclamation', 
                    badgeBg: '#fffbeb', 
                    badgeBorder: '#fde68a', 
                    iconColor: '#f59e0b', 
                    titleColor: '#b45309',
                    prog: 'linear-gradient(90deg, #f59e0b, #fbbf24)' 
                },
                info: { 
                    defaultTitle: 'Informasi', 
                    icon: 'fa-circle-info', 
                    badgeBg: '#eff6ff', 
                    badgeBorder: '#bfdbfe', 
                    iconColor: '#3b82f6', 
                    titleColor: '#1d4ed8',
                    prog: 'linear-gradient(90deg, #3b82f6, #60a5fa)' 
                },
            };
            var cfg = configs[type] || configs.info;
            var toastTitle = title || cfg.defaultTitle;
            var container = document.getElementById('toast-container');
            if (!container) return;

            var toast = document.createElement('div');
            toast.className = 'toast-item toast-' + type;
            toast.innerHTML =
                '<div style="width:2.25rem;height:2.25rem;border-radius:0.75rem;background:' + cfg.badgeBg + ';border:1px solid ' + cfg.badgeBorder + ';color:' + cfg.iconColor + ';display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 2px 4px rgba(0,0,0,0.02);">' +
                    '<i class="fa-solid ' + cfg.icon + ' text-base"></i>' +
                '</div>' +
                '<div style="flex:1;min-width:0;padding-right:0.25rem;">' +
                    '<div style="display:flex;align-items:center;gap:0.375rem;margin-bottom:0.125rem;">' +
                        '<span style="font-size:0.6875rem;font-weight:800;letter-spacing:0.05em;text-transform:uppercase;color:' + cfg.titleColor + ';">' + toastTitle + '</span>' +
                    '</div>' +
                    '<p style="margin:0;font-size:0.8125rem;font-weight:600;color:#1e293b;line-height:1.4;" class="toast-msg-text">' + message + '</p>' +
                '</div>' +
                '<button type="button" class="toast-close-btn" style="background:none;border:none;cursor:pointer;width:1.5rem;height:1.5rem;border-radius:0.5rem;display:flex;align-items:center;justify-content:center;color:#94a3b8;transition:all 0.15s ease;flex-shrink:0;margin-top:-0.125rem;" onmouseover="this.style.background=\'#f1f5f9\';this.style.color=\'#334155\';" onmouseout="this.style.background=\'none\';this.style.color=\'#94a3b8\';">' +
                    '<i class="fa-solid fa-xmark text-xs"></i>' +
                '</button>' +
                '<div class="toast-progress" style="background:' + cfg.prog + ';animation-duration:' + duration + 'ms;"></div>';

            container.appendChild(toast);

            var startTime = Date.now();
            var remaining = duration;
            var timerId = null;

            function startTimer() {
                startTime = Date.now();
                timerId = setTimeout(function() {
                    toast.classList.add('toast-hide');
                    setTimeout(function() { if (toast.parentNode) toast.remove(); }, 310);
                }, remaining);
            }

            startTimer();

            toast.addEventListener('mouseenter', function() {
                clearTimeout(timerId);
                remaining -= (Date.now() - startTime);
            });

            toast.addEventListener('mouseleave', function() {
                if (remaining > 0) startTimer();
            });

            toast.querySelector('.toast-close-btn').addEventListener('click', function() {
                clearTimeout(timerId);
                toast.classList.add('toast-hide');
                setTimeout(function() { if (toast.parentNode) toast.remove(); }, 200);
            });
        };

        // Auto-trigger Ultra-Premium Popup dari Session Flash
        (function() {
            var swalBase = {
                buttonsStyling: false,
                showConfirmButton: true,
                backdrop: 'rgba(15, 23, 42, 0.5)',
                background: '#ffffff',
                customClass: {
                    popup: 'rounded-[2rem] shadow-[0_32px_80px_-12px_rgba(0,0,0,0.35)] border-t-4 border-t-[#ED1E54] border-l-0 border-r-0 border-b-0 p-2 max-w-sm',
                    actions: 'w-full px-6 pb-6 pt-2 m-0',
                    confirmButton: 'w-full border-0 outline-none focus:outline-none text-white font-bold py-3.5 px-4 rounded-xl transition-all duration-200 ease-out transform hover:-translate-y-0.5'
                }
            };

            function createPremiumHTML(iconClass, bgCircle, textIcon, borderCircle, title, text) {
                // Animated SVG checkmark for success
                if (iconClass === 'fa-check') {
                    return `
                    <div class="flex flex-col items-center text-center pt-8 px-4 pb-2">
                        <div style="position:relative;width:88px;height:88px;margin-bottom:20px;">
                            <svg viewBox="0 0 88 88" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:88px;height:88px;">
                                <circle cx="44" cy="44" r="40" stroke="#e42558" stroke-width="4" stroke-opacity="0.15" fill="#fdf2f5"/>
                                <circle cx="44" cy="44" r="40" stroke="#e42558" stroke-width="4" fill="none"
                                    stroke-dasharray="251.2" stroke-dashoffset="251.2"
                                    stroke-linecap="round"
                                    style="animation: swal-circle-draw 0.55s cubic-bezier(0.65,0,0.45,1) 0.1s forwards;"/>
                                <polyline points="26,45 39,58 63,32" stroke="#e42558" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round" fill="none"
                                    stroke-dasharray="60" stroke-dashoffset="60"
                                    style="animation: swal-check-draw 0.35s cubic-bezier(0.65,0,0.45,1) 0.55s forwards;"/>
                            </svg>
                        </div>
                        <h2 class="font-heading font-extrabold text-2xl text-slate-900 mb-2.5 tracking-tight">${title}</h2>
                        <p class="text-slate-600 font-medium text-[13.5px] leading-relaxed px-2">${text}</p>
                    </div>
                    `;
                }

                // Animated SVG X mark for error
                if (iconClass === 'fa-xmark') {
                    return `
                    <div class="flex flex-col items-center text-center pt-8 px-4 pb-2">
                        <div style="position:relative;width:88px;height:88px;margin-bottom:20px;">
                            <svg viewBox="0 0 88 88" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:88px;height:88px;">
                                <circle cx="44" cy="44" r="40" stroke="#ef4444" stroke-width="4" stroke-opacity="0.15" fill="#fef2f2"/>
                                <circle cx="44" cy="44" r="40" stroke="#ef4444" stroke-width="4" fill="none"
                                    stroke-dasharray="251.2" stroke-dashoffset="251.2"
                                    stroke-linecap="round"
                                    style="animation: swal-circle-draw 0.55s cubic-bezier(0.65,0,0.45,1) 0.1s forwards;"/>
                                <line x1="30" y1="30" x2="58" y2="58" stroke="#ef4444" stroke-width="5.5" stroke-linecap="round"
                                    stroke-dasharray="40" stroke-dashoffset="40"
                                    style="animation: swal-check-draw 0.25s cubic-bezier(0.65,0,0.45,1) 0.55s forwards;"/>
                                <line x1="58" y1="30" x2="30" y2="58" stroke="#ef4444" stroke-width="5.5" stroke-linecap="round"
                                    stroke-dasharray="40" stroke-dashoffset="40"
                                    style="animation: swal-check-draw 0.25s cubic-bezier(0.65,0,0.45,1) 0.75s forwards;"/>
                            </svg>
                        </div>
                        <h2 class="font-heading font-extrabold text-2xl text-slate-900 mb-2.5 tracking-tight">${title}</h2>
                        <p class="text-slate-600 font-medium text-[13.5px] leading-relaxed px-2">${text}</p>
                    </div>
                    `;
                }
                // Animated SVG exclamation for warning
                if (iconClass === 'fa-exclamation') {
                    return `
                    <div class="flex flex-col items-center text-center pt-8 px-4 pb-2">
                        <div style="position:relative;width:88px;height:88px;margin-bottom:20px;">
                            <svg viewBox="0 0 88 88" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:88px;height:88px;">
                                <circle cx="44" cy="44" r="40" stroke="#f59e0b" stroke-width="4" stroke-opacity="0.15" fill="#fffbeb"/>
                                <circle cx="44" cy="44" r="40" stroke="#f59e0b" stroke-width="4" fill="none"
                                    stroke-dasharray="251.2" stroke-dashoffset="251.2"
                                    stroke-linecap="round"
                                    style="animation: swal-circle-draw 0.55s cubic-bezier(0.65,0,0.45,1) 0.1s forwards;"/>
                                <line x1="44" y1="28" x2="44" y2="50" stroke="#f59e0b" stroke-width="5.5" stroke-linecap="round"
                                    stroke-dasharray="24" stroke-dashoffset="24"
                                    style="animation: swal-check-draw 0.3s cubic-bezier(0.65,0,0.45,1) 0.55s forwards;"/>
                                <circle cx="44" cy="60" r="3.5" fill="#f59e0b"
                                    style="opacity:0;animation: swal-dot-pop 0.2s ease 0.85s forwards;"/>
                            </svg>
                        </div>
                        <h2 class="font-heading font-extrabold text-2xl text-slate-900 mb-2.5 tracking-tight">${title}</h2>
                        <p class="text-slate-600 font-medium text-[13.5px] leading-relaxed px-2">${text}</p>
                    </div>
                    `;
                }
                // Animated SVG info circle for info
                if (iconClass === 'fa-info') {
                    return `
                    <div class="flex flex-col items-center text-center pt-8 px-4 pb-2">
                        <div style="position:relative;width:88px;height:88px;margin-bottom:20px;">
                            <svg viewBox="0 0 88 88" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:88px;height:88px;">
                                <circle cx="44" cy="44" r="40" stroke="#3b82f6" stroke-width="4" stroke-opacity="0.15" fill="#eff6ff"/>
                                <circle cx="44" cy="44" r="40" stroke="#3b82f6" stroke-width="4" fill="none"
                                    stroke-dasharray="251.2" stroke-dashoffset="251.2"
                                    stroke-linecap="round"
                                    style="animation: swal-circle-draw 0.55s cubic-bezier(0.65,0,0.45,1) 0.1s forwards;"/>
                                <circle cx="44" cy="30" r="3.5" fill="#3b82f6"
                                    style="opacity:0;animation: swal-dot-pop 0.2s ease 0.55s forwards;"/>
                                <line x1="44" y1="40" x2="44" y2="60" stroke="#3b82f6" stroke-width="5.5" stroke-linecap="round"
                                    stroke-dasharray="22" stroke-dashoffset="22"
                                    style="animation: swal-check-draw 0.3s cubic-bezier(0.65,0,0.45,1) 0.7s forwards;"/>
                            </svg>
                        </div>
                        <h2 class="font-heading font-extrabold text-2xl text-slate-900 mb-2.5 tracking-tight">${title}</h2>
                        <p class="text-slate-600 font-medium text-[13.5px] leading-relaxed px-2">${text}</p>
                    </div>
                    `;
                }
                // Fallback
                return `
                    <div class="flex flex-col items-center text-center pt-8 px-4 pb-2">
                        <div class="w-20 h-20 rounded-full ${bgCircle} ${textIcon} flex items-center justify-center text-4xl mb-5 border border-[#e42558]/30">
                            <i class="fa-solid ${iconClass}"></i>
                        </div>
                        <h2 class="font-heading font-extrabold text-2xl text-slate-900 mb-2.5 tracking-tight">${title}</h2>
                        <p class="text-slate-600 font-medium text-[13.5px] leading-relaxed px-2">${text}</p>
                    </div>
                `;
            }

            window.showPremiumSuccess = function(title, message) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire(Object.assign({}, swalBase, {
                        html: createPremiumHTML('fa-check', 'bg-brand-50', 'text-brand-500', 'border-brand-100', title || 'Berhasil!', message || ''),
                        confirmButtonText: 'OK, Lanjutkan',
                        customClass: Object.assign({}, swalBase.customClass, {
                            confirmButton: swalBase.customClass.confirmButton + ' bg-brand-500 hover:bg-brand-600 shadow-[inset_0_2px_4px_rgba(255,255,255,0.5),_0_8px_20px_-6px_rgba(237,30,84,0.5)] border border-brand-600 text-white'
                        })
                    }));
                }
            };

            window.showPremiumError = function(title, message) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire(Object.assign({}, swalBase, {
                        html: createPremiumHTML('fa-xmark', 'bg-rose-50', 'text-rose-500', 'border-rose-100', title || 'Terjadi Kesalahan!', message || ''),
                        confirmButtonText: 'Tutup',
                        customClass: Object.assign({}, swalBase.customClass, {
                            confirmButton: swalBase.customClass.confirmButton + ' bg-gradient-to-r from-rose-500 to-rose-600 hover:from-rose-400 hover:to-rose-500 shadow-[0_8px_20px_-6px_rgba(244,63,94,0.5)] hover:shadow-[0_12px_24px_-6px_rgba(244,63,94,0.6)]'
                        })
                    }));
                }
            };

            if (window.__flashSuccess) {
                window.showPremiumSuccess('Berhasil!', window.__flashSuccess);
            }
            else if (window.__flashError) {
                window.showPremiumError('Terjadi Kesalahan!', window.__flashError);
            }
            else if (window.__flashWarning) {
                Swal.fire(Object.assign({}, swalBase, {
                    html: createPremiumHTML('fa-exclamation', 'bg-amber-50', 'text-amber-500', 'border-amber-100', 'Peringatan', window.__flashWarning),
                    confirmButtonText: 'Mengerti',
                    customClass: Object.assign({}, swalBase.customClass, {
                        confirmButton: swalBase.customClass.confirmButton + ' bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 shadow-[0_8px_20px_-6px_rgba(245,158,11,0.5)] hover:shadow-[0_12px_24px_-6px_rgba(245,158,11,0.6)]'
                    })
                }));
            }
            else if (window.__flashInfo) {
                Swal.fire(Object.assign({}, swalBase, {
                    html: createPremiumHTML('fa-info', 'bg-blue-50', 'text-blue-500', 'border-blue-100', 'Informasi', window.__flashInfo),
                    confirmButtonText: 'Baik',
                    customClass: Object.assign({}, swalBase.customClass, {
                        confirmButton: swalBase.customClass.confirmButton + ' bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-400 hover:to-blue-500 shadow-[0_8px_20px_-6px_rgba(59,130,246,0.5)] hover:shadow-[0_12px_24px_-6px_rgba(59,130,246,0.6)]'
                    })
                }));
            }
        })();

        // ===== CUSTOM CONFIRM POPUP MODAL SYSTEM =====
        (function() {
            var overlay = document.getElementById('confirm-overlay');
            var confirmBox = document.getElementById('confirm-box');
            var iconWrap = document.getElementById('confirm-icon-wrap');
            var iconElem = document.getElementById('confirm-icon');
            var titleElem = document.getElementById('confirm-title');
            var msgElem = document.getElementById('confirm-message');
            var cancelBtn = document.getElementById('confirm-cancel');
            var okBtn = document.getElementById('confirm-ok');

            var currentOnOk = null;

            window.showConfirm = function(options) {
                options = options || {};
                var title = options.title || 'Konfirmasi Aksi';
                var message = options.message || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
                var okText = options.okText || 'Ya, Lanjutkan';
                var cancelText = options.cancelText || 'Batal';
                var iconClass = options.icon || 'fa-trash-can';
                var type = options.type || (options.danger !== false ? 'danger' : 'info');

                titleElem.textContent = title;
                msgElem.textContent = message;
                okBtn.textContent = okText;
                cancelBtn.textContent = cancelText;

                iconElem.className = 'fa-solid ' + iconClass;

                if (type === 'danger' || type === 'red') {
                    iconWrap.style.background = '#fef2f2';
                    iconElem.style.color = '#ef4444';
                    okBtn.style.background = 'linear-gradient(135deg, #ef4444, #dc2626)';
                } else if (type === 'warning' || type === 'amber') {
                    iconWrap.style.background = '#fffbeb';
                    iconElem.style.color = '#d97706';
                    okBtn.style.background = 'linear-gradient(135deg, #f59e0b, #d97706)';
                } else {
                    // Emerald Green for penarikan aset, pelunasan, success & info modals
                    iconWrap.style.background = '#ecfdf5';
                    iconElem.style.color = '#059669';
                    okBtn.style.background = 'linear-gradient(135deg, #10b981, #059669)';
                }

                currentOnOk = options.onOk || null;
                overlay.classList.add('active');
            };

            function closeConfirm() {
                overlay.classList.remove('active');
                currentOnOk = null;
            }

            cancelBtn.addEventListener('click', closeConfirm);
            overlay.addEventListener('click', function(e) {
                if (e.target === overlay) closeConfirm();
            });

            okBtn.addEventListener('click', function() {
                var callback = currentOnOk;
                closeConfirm();
                if (callback) callback();
            });

            // Intercept form submit dengan confirm() atau submit bawaan
            document.addEventListener('submit', function(e) {
                var form = e.target;
                if (form.dataset.customConfirmed === 'true') {
                    delete form.dataset.customConfirmed;
                    return true;
                }

                var onsubmitAttr = form.getAttribute('onsubmit') || '';
                var confirmMatch = onsubmitAttr.match(/confirm\((['"])(.*?)\1\)/);

                if (confirmMatch || onsubmitAttr.includes('confirm(')) {
                    e.preventDefault();
                    e.stopImmediatePropagation();

                    var confirmMessage = confirmMatch ? confirmMatch[2] : 'Apakah Anda yakin ingin melanjutkan?';
                    confirmMessage = confirmMessage.replace(/\\'/g, "'").replace(/\\"/g, '"');

                    var lowerMsg = confirmMessage.toLowerCase();
                    var actionAttr = (form.getAttribute('action') || '').toLowerCase();

                    var customTitle = form.dataset.confirmTitle;
                    var customOk = form.dataset.confirmOk;
                    var customIcon = form.dataset.confirmIcon;
                    var customType = form.dataset.confirmType;

                    var title = customTitle || 'Konfirmasi Aksi';
                    var okText = customOk || 'Ya, Lanjutkan';
                    var icon = customIcon || 'fa-circle-question';
                    var type = customType || 'emerald';

                    if (!customTitle || !customOk) {
                        if (lowerMsg.includes('hapus') || actionAttr.includes('destroy') || actionAttr.includes('delete')) {
                            title = customTitle || 'Konfirmasi Penghapusan';
                            okText = customOk || 'Ya, Hapus Data';
                            icon = customIcon || 'fa-trash-can';
                            type = customType || 'danger';
                        } else if (lowerMsg.includes('tarik') || lowerMsg.includes('penarikan') || (lowerMsg.includes('kembali') && !lowerMsg.includes('dikembalikan')) || actionAttr.includes('kembalikan')) {
                            title = customTitle || 'Konfirmasi Penarikan Aset';
                            okText = customOk || 'Ya, Tarik Aset';
                            icon = customIcon || 'fa-arrow-rotate-left';
                            type = customType || 'emerald';
                        } else if (lowerMsg.includes('rusak') || actionAttr.includes('rusak')) {
                            title = customTitle || 'Konfirmasi Status Rusak';
                            okText = customOk || 'Ya, Tandai Rusak';
                            icon = customIcon || 'fa-triangle-exclamation';
                            type = customType || 'warning';
                        } else if (lowerMsg.includes('lunas') || lowerMsg.includes('bayar')) {
                            title = customTitle || 'Konfirmasi Pelunasan';
                            okText = customOk || 'Ya, Konfirmasi Lunas';
                            icon = customIcon || 'fa-credit-card';
                            type = customType || 'emerald';
                        }
                    }

                    showConfirm({
                        title: title,
                        message: confirmMessage,
                        okText: okText,
                        cancelText: 'Batal',
                        type: type,
                        icon: icon,
                        onOk: function() {
                            form.dataset.customConfirmed = 'true';
                            form.removeAttribute('onsubmit');
                            form.submit();
                        }
                    });
                    return false;
                }
            }, true);
        })();
    </script>
    <script>
        $(document).ready(function() {
            // Clear stale collapse storage to ensure sidebar remains expanded with all text labels visible
            localStorage.removeItem('sidebar_collapsed');
            localStorage.removeItem('sidebarCollapsed');

            // Polyfill for Bootstrap modal method on jQuery selector if invoked inline
            $.fn.modal = function(action) {
                return this.each(function() {
                    if (action === 'show') {
                        $(this).removeClass('hidden').addClass('flex');
                        $('body').addClass('overflow-hidden');
                    } else if (action === 'hide') {
                        $(this).addClass('hidden').removeClass('flex');
                        $('body').removeClass('overflow-hidden');
                    }
                });
            };

            // Universal Modal Trigger Handler
            $(document).on('click', '[data-bs-toggle="modal"]', function(e) {
                e.preventDefault();
                var targetId = $(this).attr('data-bs-target');
                if (targetId) {
                    var $modal = $(targetId);
                    $modal.removeClass('hidden').addClass('flex');
                    $('body').addClass('overflow-hidden');
                }
            });

            // Universal Modal Dismiss Handler
            $(document).on('click', '[data-bs-dismiss="modal"]', function(e) {
                e.preventDefault();
                var $modal = $(this).closest('.modal');
                $modal.addClass('hidden').removeClass('flex');
                $('body').removeClass('overflow-hidden');
            });

            // Dismiss Modal on Backdrop Click
            $(document).on('click', '.modal', function(e) {
                if ($(e.target).hasClass('modal')) {
                    $(this).addClass('hidden').removeClass('flex');
                    $('body').removeClass('overflow-hidden');
                }
            });

            // === UNIVERSAL RUPIAH MASK WITH EXACT CURSOR POSITION PRESERVATION ===
            window.formatRupiahInput = function(input) {
                let oldValue = input.value || '';
                let oldCursor = input.selectionStart;

                if (oldCursor === null || oldCursor === undefined) {
                    oldCursor = oldValue.length;
                }

                // 1. Hitung berapa banyak digit angka (0-9) di SEBELUM kursor saat ini
                let digitsBeforeCursor = 0;
                for (let i = 0; i < Math.min(oldCursor, oldValue.length); i++) {
                    if (/\d/.test(oldValue[i])) {
                        digitsBeforeCursor++;
                    }
                }

                // 2. Ambil hanya karakter angka murni
                let rawDigits = oldValue.replace(/\D/g, '');

                if (!rawDigits) {
                    input.value = '';
                    return;
                }

                // 3. Format dengan titik pemisah ribuan (IDR)
                let formatted = new Intl.NumberFormat('id-ID').format(parseInt(rawDigits, 10));
                input.value = formatted;

                // 4. Hitung indeks kursor baru sehingga posisi kursor tetap berada di digit angka yang sama
                let newCursor = 0;
                let digitCount = 0;
                for (let i = 0; i < formatted.length; i++) {
                    if (/\d/.test(formatted[i])) {
                        digitCount++;
                    }
                    if (digitCount === digitsBeforeCursor) {
                        newCursor = i + 1;
                        break;
                    }
                }

                if (digitsBeforeCursor === 0) {
                    newCursor = 0;
                }

                // 5. Kembalikan posisi kursor persis di tempat karakter diedit/dihapus
                try {
                    input.setSelectionRange(newCursor, newCursor);
                } catch(e) {}
            };

            // Event listener universal untuk semua input harga rupiah (termasuk .input-harga)
            $(document).on('input', '.input-rupiah, .input-harga, input[name="harga_beli"], input[name="harga_satuan[]"], input[data-mask="rupiah"]', function() {
                formatRupiahInput(this);
            });

            // Auto-select isi input saat fokus jika nilainya '0' agar ketikan angka baru tidak terbalik/tertumpuk
            $(document).on('focus', '.input-rupiah, .input-harga, input[name="harga_beli"], input[name="harga_satuan[]"], input[data-mask="rupiah"]', function() {
                if (this.value === '0' || this.value === '0.00') {
                    this.select();
                }
            });

            // Otomatis hilangkan titik pada form submit agar backend menerima angka murni
            $(document).on('submit', 'form', function() {
                $(this).find('.input-rupiah, .input-harga, input[name="harga_beli"], input[name="harga_satuan[]"], input[data-mask="rupiah"]').each(function() {
                    let raw = $(this).val().replace(/\D/g, '');
                    $(this).val(raw);
                });
            });
            // Otomatis sesuaikan posisi scroll tabel agar tombol mekar selalu terlihat utuh tanpa terpotong
            $(document).on('mouseenter focusin click', '.overflow-x-auto .group', function() {
                const container = $(this).closest('.overflow-x-auto')[0];
                if (container) {
                    const scrollRightToFit = () => {
                        const maxScroll = container.scrollWidth - container.clientWidth;
                        if (maxScroll > 0 && container.scrollLeft < maxScroll) {
                            container.scrollTo({
                                left: maxScroll,
                                behavior: 'smooth'
                            });
                        }
                    };
                    scrollRightToFit();
                    setTimeout(scrollRightToFit, 100);
                    setTimeout(scrollRightToFit, 220);
                }
            });
        });
    </script>

    <!-- GLOBAL MODAL CETAK BARCODE (POP-UP) -->
    <div id="modalCetakBarcode" onclick="if(event.target === this) closeCetakBarcodeModal()" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4 transition-all duration-300">
        <div class="relative w-full max-w-[460px] bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col h-[460px] max-h-[85vh] border border-slate-200/90 animate-in fade-in zoom-in-95 duration-200">
            <!-- Modal Body (Iframe container) -->
            <div class="relative flex-1 bg-slate-100 overflow-hidden">
                <div id="loadingCetakBarcode" class="absolute inset-0 bg-white/90 backdrop-blur-xs flex flex-col items-center justify-center gap-2 z-10">
                    <i class="fa-solid fa-circle-notch fa-spin text-2xl text-emerald-600"></i>
                    <span class="text-xs font-bold text-slate-600">Memuat Pratinjau QR Code...</span>
                </div>
                <iframe id="iframeCetakBarcode" class="w-full h-full border-0" onload="const loader = document.getElementById('loadingCetakBarcode'); if(loader) loader.classList.add('hidden');"></iframe>
            </div>
        </div>
    </div>

    <script>
        function openCetakBarcodeModal(url) {
            const modal = document.getElementById('modalCetakBarcode');
            const iframe = document.getElementById('iframeCetakBarcode');
            const loader = document.getElementById('loadingCetakBarcode');
            
            if (loader) loader.classList.remove('hidden');
            if (iframe) iframe.src = url;
            if (modal) {
                modal.classList.remove('hidden');
            }
        }

        function closeCetakBarcodeModal() {
            const modal = document.getElementById('modalCetakBarcode');
            const iframe = document.getElementById('iframeCetakBarcode');
            
            if (modal) {
                modal.classList.add('hidden');
            }
            if (iframe) iframe.src = 'about:blank';
            
            // Reload page to reflect newly printed barcodes and updated inventory
            window.location.reload();
        }

        // Listen to close event from inside iframe
        window.addEventListener('message', function(e) {
            if (e.data === 'closeQrModal' || e.data === 'closeCetakBarcodeModal') {
                closeCetakBarcodeModal();
            }
        });

        // Global click interceptor for all print barcode links
        $(document).ready(function() {
            $(document).on('click', '.btn-cetak-barcode-modal, a[href*="cetak_qr"], a[href*="cetak-barcode"], a[href*="cetak_barcode"]', function(e) {
                e.preventDefault();
                const url = $(this).attr('href');
                if (url && url !== '#') {
                    openCetakBarcodeModal(url);
                }
            });
        });
    </script>
    @yield('scripts')
</body>
</html>


