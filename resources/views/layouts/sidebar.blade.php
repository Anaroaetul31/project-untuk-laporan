<aside id="sidebar" class="sidebar-transition absolute z-30 lg:relative w-[280px] h-full bg-primary-900 dark:bg-primary-950 border-r border-primary-800 dark:border-primary-900 flex flex-col transform -translate-x-full lg:translate-x-0 overflow-hidden whitespace-nowrap shadow-xl lg:shadow-none transition-colors duration-300">
    
    <div class="header-logo-container h-20 flex items-center px-6 border-b border-primary-800 dark:border-primary-900 shrink-0 transition-all duration-300">
        <a href="{{ route('dashboard') }}" class="flex items-center justify-center w-full text-white font-bold text-2xl tracking-wide">
            <img src="{{ asset('images/fbt-white.png') }}" alt="Fibertrust Logo" class="logo-full w-40 h-10 object-contain">
            <div class="logo-icon hidden flex-shrink-0">
            <img 
                src="{{ asset('images/fbt-white-s.png') }}" 
                alt="Fibertrust Icon"
                class="w-10 h-10 object-contain"
            >
        </div>
        </a>
    </div>

    <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-6 overflow-x-hidden">
        <div>
            <h3 class="menu-heading px-4 text-[11px] font-bold text-primary-500 dark:text-primary-600 uppercase tracking-wider mb-3">Menu</h3>
            <div class="space-y-1">
                
                <a href="{{ route('dashboard') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-colors group {{ request()->routeIs('dashboard') ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-primary-300 hover:bg-primary-800 dark:hover:bg-primary-900 hover:text-white' }}">
                    <div class="nav-icon-wrapper flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('dashboard') ? 'text-accent' : 'group-hover:text-accent' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                        <span class="sidebar-text text-[15px]">Dashboard</span>
                    </div>
                </a>

                <a href="{{ route('user.index') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-colors group {{ request()->routeIs('user.*') ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-primary-300 hover:bg-primary-800 dark:hover:bg-primary-900 hover:text-white' }}">
                    <div class="nav-icon-wrapper flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('user.*') ? 'text-accent' : 'group-hover:text-accent' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                        <span class="sidebar-text text-[15px]">User</span>
                    </div>
                </a>

                <a href="{{ route('permission.index') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-colors group {{ request()->routeIs('permission.*') ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-primary-300 hover:bg-primary-800 dark:hover:bg-primary-900 hover:text-white' }}">
                    <div class="nav-icon-wrapper flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('permission.*') ? 'text-accent' : 'group-hover:text-accent' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                        <span class="sidebar-text text-[15px]">Permission</span>
                    </div>
                </a>

                @php $isProdukActive = request()->is('produk*'); @endphp
                <div>
                    <button onclick="toggleSubmenu('submenuProduk', 'arrowProduk')" class="nav-item w-full flex items-center justify-between px-4 py-3 rounded-xl font-medium transition-colors group {{ $isProdukActive ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-primary-300 hover:bg-primary-800 dark:hover:bg-primary-900 hover:text-white' }}">
                        <div class="nav-icon-wrapper flex items-center gap-3">
                            <svg class="w-5 h-5 flex-shrink-0 {{ $isProdukActive ? 'text-accent' : 'group-hover:text-accent' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                            <span class="sidebar-text text-[15px]">Produk</span>
                        </div>
                        <svg id="arrowProduk" class="submenu-arrow w-4 h-4 flex-shrink-0 transition-transform {{ $isProdukActive ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </button>
                    <div id="submenuProduk" class="submenu-container {{ $isProdukActive ? '' : 'hidden' }} pl-12 pr-4 pt-2 pb-1 space-y-2">
                        <a href="{{ route('produk.daftar') }}" class="block text-[14px] {{ request()->routeIs('produk.daftar') ? 'text-accent font-semibold' : 'text-primary-400 hover:text-white' }} transition-colors py-1.5">Daftar Produk</a>
                        {{-- <a href="{{ route('produk.tambah') }}" class="block text-[14px] {{ request()->routeIs('produk.tambah') ? 'text-accent font-semibold' : 'text-primary-400 hover:text-white' }} transition-colors py-1.5">Tambah Produk</a> --}}
                    </div>
                </div>

                @php $isPaketActive = request()->routeIs('paket.*'); @endphp
                <a href="{{ route('paket.index') }}" class="nav-item flex items-center justify-between px-4 py-2.5 rounded-xl font-medium transition-colors group {{ $isPaketActive ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-primary-300 hover:bg-primary-800 dark:hover:bg-primary-900 hover:text-white' }}">
                    <div class="nav-icon-wrapper flex items-center gap-3 w-full">
                        <svg class="w-5 h-5 flex-shrink-0 {{ $isPaketActive ? 'text-accent' : 'group-hover:text-accent' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
                        
                        <span class="sidebar-text text-[13.5px] whitespace-normal leading-tight pr-2">
                            Upgrade/Downgrade Layanan
                        </span>
                    </div>
                </a>

            </div>
        </div>
    </nav>
</aside>