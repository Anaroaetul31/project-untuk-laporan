<aside id="sidebar" class="sidebar-transition absolute z-30 lg:relative w-[280px] h-full bg-primary-900 dark:bg-primary-950 border-r border-primary-800 dark:border-primary-900 flex flex-col transform -translate-x-full lg:translate-x-0 overflow-hidden whitespace-nowrap shadow-xl lg:shadow-none transition-colors duration-300">

    <div class="header-logo-container h-20 flex items-center px-6 border-b border-primary-800 dark:border-primary-900 shrink-0 transition-all duration-300">
        <a href="{{ route('dashboard') }}" class="flex items-center justify-center w-full text-white font-bold text-2xl tracking-wide">
            <img src="{{ asset('images/fbt-white.png') }}" alt="Akses Digital Logo" class="logo-full w-40 h-10 object-contain">
            <div class="logo-icon hidden flex-shrink-0">
            <img
                src="{{ asset('images/fbt-white-s.png') }}"
                alt="Akses Digital Icon"
                class="w-10 h-10 object-contain"
            >
        </div>
        </a>
    </div>

    <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-6 overflow-x-hidden scrollbar-hide">
        <div>
            <h3 class="menu-heading px-4 text-[11px] font-bold text-primary-500 dark:text-primary-600 uppercase tracking-wider mb-3">Menu</h3>
            <div class="space-y-1">

                <a href="{{ route('dashboard') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-colors group {{ request()->routeIs('dashboard') ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-primary-300 hover:bg-primary-800 dark:hover:bg-primary-900 hover:text-white' }}">
                    <div class="nav-icon-wrapper flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('dashboard') ? 'text-accent' : 'group-hover:text-accent' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                        <span class="sidebar-text text-[15px]">Dashboard</span>
                    </div>
                </a>

                <a href="{{ route('calon_pelanggan_corporate.index') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-colors group {{ request()->routeIs('calon_pelanggan_corporate.*') ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-primary-300 hover:bg-primary-800 dark:hover:bg-primary-900 hover:text-white' }}">
                    <div class="nav-icon-wrapper flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('calon_pelanggan_corporate.*') ? 'text-accent' : 'group-hover:text-accent' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-3a4 4 0 11-8 0 4 4 0 018 0zM3 21a7 7 0 0114 0H3z" /></svg>
                        <span class="sidebar-text text-[15px]">Calon Pelanggan Corporate</span>
                    </div>
                </a>

                <a href="{{ route('pelanggan_corporate.index') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-colors group {{ request()->routeIs('pelanggan_corporate.*') && !request()->routeIs('user.permission') ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-primary-300 hover:bg-primary-800 dark:hover:bg-primary-900 hover:text-white' }}">
                    <div class="nav-icon-wrapper flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('pelanggan_corporate.*') && !request()->routeIs('user.permission') ? 'text-accent' : 'group-hover:text-accent' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                        <span class="sidebar-text text-[15px]">Pelanggan Corporate</span>
                    </div>
                </a>

                <a href="{{ route('forecasting.index') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-colors group {{ request()->routeIs('forecasting.*') ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-primary-300 hover:bg-primary-800 dark:hover:bg-primary-900 hover:text-white' }}">
                    <div class="nav-icon-wrapper flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('forecasting.*') ? 'text-accent' : 'group-hover:text-accent' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                        <span class="sidebar-text text-[15px]">Forecasting</span>
                    </div>
                </a>

                <a href="{{ route('proposal-teknis.index') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-colors group {{ request()->routeIs('proposal-teknis.*') ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-primary-300 hover:bg-primary-800 dark:hover:bg-primary-900 hover:text-white' }}">
                    <div class="nav-icon-wrapper flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('proposal-teknis.*') ? 'text-accent' : 'group-hover:text-accent' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        <span class="sidebar-text text-[15px]">Proposal Teknis</span>
                    </div>
                </a>
                {{-- <a href="{{ route('dokumen_pelanggan.index') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-colors group {{ request()->routeIs('dokumen_pelanggan.*') ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-white hover:bg-primary-800 dark:hover:bg-primary-900' }}">
                    <div class="nav-icon-wrapper flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('dokumen_pelanggan.*') ? 'text-accent' : 'group-hover:text-accent' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        <span class="sidebar-text text-[15px]">Dokumen Pelanggan</span>
                    </div>
                </a> --}}

                <a href="{{ route('kontrak.index') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-colors group {{ request()->routeIs('kontrak.*') ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-primary-300 hover:bg-primary-800 dark:hover:bg-primary-900 hover:text-white' }}">
                    <div class="nav-icon-wrapper flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('kontrak.*') ? 'text-accent' : 'group-hover:text-accent' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        <span class="sidebar-text text-[15px]">Kontrak</span>
                    </div>
                </a>

                <a href="{{ route('proforma-invoice.index') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-colors group {{ request()->routeIs('proforma-invoice.*') ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-primary-300 hover:bg-primary-800 dark:hover:bg-primary-900 hover:text-white' }}">
                    <div class="nav-icon-wrapper flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('proforma-invoice.*') ? 'text-accent' : 'group-hover:text-accent' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m-6 4h6m-6 4h6M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                        <span class="sidebar-text text-[15px]">Proforma Invoice</span>
                    </div>
                </a>

                <a href="{{ route('invoice.index') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-colors group {{ request()->routeIs('invoice.*') ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-primary-300 hover:bg-primary-800 dark:hover:bg-primary-900 hover:text-white' }}">
                    <div class="nav-icon-wrapper flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('invoice.*') ? 'text-accent' : 'group-hover:text-accent' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                        <span class="sidebar-text text-[15px]">Invoice</span>
                    </div>
                </a>

                <a href="{{ route('user.index') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-colors group {{ request()->routeIs('user.*') && !request()->routeIs('user.permission') ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-primary-300 hover:bg-primary-800 dark:hover:bg-primary-900 hover:text-white' }}">
                    <div class="nav-icon-wrapper flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('user.*') && !request()->routeIs('user.permission') ? 'text-accent' : 'group-hover:text-accent' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                        <span class="sidebar-text text-[15px]">User</span>
                    </div>
                </a>

                <a href="{{ route('pegawai.index') }}"
                    class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-colors group {{ request()->routeIs('pegawai.*') ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-primary-300 hover:bg-primary-800 dark:hover:bg-primary-900 hover:text-white' }}">

                    <div class="nav-icon-wrapper flex items-center gap-3">

                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('pegawai.*') ? 'text-accent' : 'group-hover:text-accent' }} transition-colors"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M17 20h5V4H2v16h5m10 0v-2a3 3 0 00-3-3H10a3 3 0 00-3 3v2m10 0H7m10-10a3 3 0 11-6 0 3 3 0 016 0z"/>

                        </svg>

                        <span class="sidebar-text text-[15px]">
                            Pegawai
                        </span>

                    </div>

                </a>

                @php $isDataMasterActive = request()->is('data-master*'); @endphp
                <div>
                    <button onclick="toggleSubmenu('submenuDataMaster', 'arrowDataMaster')" class="nav-item w-full flex items-center justify-between px-4 py-3 rounded-xl font-medium transition-colors group {{ $isDataMasterActive ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-primary-300 hover:bg-primary-800 dark:hover:bg-primary-900 hover:text-white' }}">
                        <div class="nav-icon-wrapper flex items-center gap-3">
                            <svg class="w-5 h-5 flex-shrink-0 {{ $isDataMasterActive ? 'text-accent' : 'group-hover:text-accent' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" /></svg>
                            <span class="sidebar-text text-[15px]">Data Master</span>
                        </div>
                        <svg id="arrowDataMaster" class="submenu-arrow w-4 h-4 flex-shrink-0 transition-transform {{ $isDataMasterActive ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </button>
                    <div id="submenuDataMaster" class="submenu-container {{ $isDataMasterActive ? '' : 'hidden' }} pl-11 pr-4 pt-2 pb-3">

                        <!-- SDM & Akses -->
                        <div class="mb-4">

                            <div class="flex items-center gap-2 text-[11px] font-extrabold text-white/70 uppercase tracking-widest mb-2 pb-1 border-b border-primary-700/50">
                                <svg class="w-3.5 h-3.5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                                SDM & Akses
                            </div>
                            <div class="space-y-0.5 pl-1 border-l border-primary-800/50 ml-1.5">
                                <a href="{{ route('data-master.jabatan.index') }}" class="block text-[13px] {{ request()->routeIs('data-master.jabatan.*') ? 'text-accent font-semibold' : 'text-white' }} transition-colors py-1.5 pl-3">Jabatan</a>
                                <a href="{{ route('data-master.grade.index') }}" class="block text-[13px] {{ request()->routeIs('data-master.grade.*') ? 'text-accent font-semibold' : 'text-white' }} transition-colors py-1.5 pl-3">Grade</a>
                                <a href="{{ route('data-master.marketing.index') }}" class="block text-[13px] {{ request()->routeIs('data-master.marketing.*') ? 'text-accent font-semibold' : 'text-white' }} transition-colors py-1.5 pl-3">Marketing</a>
                                <a href="{{ route('data-master.wilayah_pelayanan.index') }}" class="block text-[13px] {{ request()->routeIs('data-master.wilayah_pelayanan.*') ? 'text-accent font-semibold' : 'text-white' }} transition-colors py-1.5 pl-3">Wilayah Pelayanan</a>
                                <a href="{{ route('data-master.cluster.index') }}" class="block text-[13px] {{ request()->routeIs('data-master.cluster.*') ? 'text-accent font-semibold' : 'text-white' }} transition-colors py-1.5 pl-3">Cluster</a>
                                <a href="{{ route('data-master.permission.index') }}" class="block text-[13px] {{ request()->routeIs('data-master.permission.*') ? 'text-accent font-semibold' : 'text-white' }} transition-colors py-1.5 pl-3">Permission</a>
                            </div>
                        </div>

                        <!-- Umum & Keuangan -->
                        <div class="mb-4">
                            <div class="flex items-center gap-2 text-[11px] font-extrabold text-white/70 uppercase tracking-widest mb-2 pb-1 border-b border-primary-700/50">
                                <svg class="w-3.5 h-3.5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                Umum & Keuangan
                            </div>
                            <div class="space-y-0.5 pl-1 border-l border-primary-800/50 ml-1.5">
                                <a href="{{ route('data-master.satuan.index') }}" class="block text-[13px] {{ request()->routeIs('data-master.satuan.*') ? 'text-accent font-semibold' : 'text-white' }} transition-colors py-1.5 pl-3">Satuan</a>
                                <a href="{{ route('data-master.service.index') }}" class="block text-[13px] {{ request()->routeIs('data-master.service.*') ? 'text-accent font-semibold' : 'text-white' }} transition-colors py-1.5 pl-3">Service</a>
                                <a href="{{ route('data-master.rekening.index') }}" class="block text-[13px] {{ request()->routeIs('data-master.rekening.*') ? 'text-accent font-semibold' : 'text-white' }} transition-colors py-1.5 pl-3">Rekening</a>
                                <a href="{{ route('data-master.pajak.index') }}" class="block text-[13px] {{ request()->routeIs('data-master.pajak.*') ? 'text-accent font-semibold' : 'text-white' }} transition-colors py-1.5 pl-3">Pajak</a>
                                <a href="{{ route('data-master.flag.index') }}" class="block text-[13px] {{ request()->routeIs('data-master.flag.*') ? 'text-accent font-semibold' : 'text-white' }} transition-colors py-1.5 pl-3">Flag</a>
                            </div>
                        </div>

                        <!-- Perangkat & Mitra -->
                        <div class="mb-4">
                            <div class="flex items-center gap-2 text-[11px] font-extrabold text-white/70 uppercase tracking-widest mb-2 pb-1 border-b border-primary-700/50">
                                <svg class="w-3.5 h-3.5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" /></svg>
                                Perangkat & Mitra
                            </div>
                            <div class="space-y-0.5 pl-1 border-l border-primary-800/50 ml-1.5">
                                <a href="{{ route('data-master.ont.index') }}" class="block text-[13px] {{ request()->routeIs('data-master.ont.*') ? 'text-accent font-semibold' : 'text-white' }} transition-colors py-1.5 pl-3">ONT</a>
                                <a href="{{ route('data-master.vendor.index') }}" class="block text-[13px] {{ request()->routeIs('data-master.vendor.*') ? 'text-accent font-semibold' : 'text-white' }} transition-colors py-1.5 pl-3">Vendor</a>
                            </div>
                        </div>

                        <!-- Pengaturan Tiket -->
                        <div class="mb-2">
                            <div class="flex items-center gap-2 text-[11px] font-extrabold text-white/70 uppercase tracking-widest mb-2 pb-1 border-b border-primary-700/50">
                                <svg class="w-3.5 h-3.5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" /></svg>
                                Pengaturan Tiket
                            </div>
                            <div class="space-y-0.5 pl-1 border-l border-primary-800/50 ml-1.5">
                                <a href="{{ route('data-master.kategori-tiket.index') }}" class="block text-[13px] {{ request()->routeIs('data-master.kategori-tiket.*') ? 'text-accent font-semibold' : 'text-white' }} transition-colors py-1.5 pl-3">Kategori Tiket</a>
                                <a href="{{ route('data-master.sub-kategori-tiket.index') }}" class="block text-[13px] {{ request()->routeIs('data-master.sub-kategori-tiket.*') ? 'text-accent font-semibold' : 'text-white' }} transition-colors py-1.5 pl-3">Sub Kategori Tiket</a>
                                <a href="{{ route('data-master.prioritas-tiket.index') }}" class="block text-[13px] {{ request()->routeIs('data-master.prioritas-tiket.*') ? 'text-accent font-semibold' : 'text-white' }} transition-colors py-1.5 pl-3">Prioritas Tiket</a>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- <a href="{{ route('marketing.index') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-colors group {{ request()->routeIs('marketing.*') ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-white hover:bg-primary-800 dark:hover:bg-primary-900' }}">
                    <div class="nav-icon-wrapper flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('marketing.*') ? 'text-accent' : 'group-hover:text-accent' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                        <span class="sidebar-text text-[15px]">Marketing</span>
                    </div>
                </a> --}}

                @php $isBarangActive = request()->is('data-master/barang*'); @endphp
                <div>
                    <button onclick="toggleSubmenu('submenuBarang', 'arrowBarang')" class="nav-item w-full flex items-center justify-between px-4 py-3 rounded-xl font-medium transition-colors group {{ $isBarangActive ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-primary-300 hover:bg-primary-800 dark:hover:bg-primary-900 hover:text-white' }}">
                        <div class="nav-icon-wrapper flex items-center gap-3">
                            <svg class="w-5 h-5 flex-shrink-0 {{ $isBarangActive ? 'text-accent' : 'group-hover:text-accent' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                            <span class="sidebar-text text-[15px]">Barang</span>
                        </div>
                        <svg id="arrowBarang" class="submenu-arrow w-4 h-4 flex-shrink-0 transition-transform {{ $isBarangActive ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </button>
                    <div id="submenuBarang" class="submenu-container {{ $isBarangActive ? '' : 'hidden' }} pl-12 pr-4 pt-2 pb-2 space-y-2">
                        <a href="{{ route('data-master.barang.kategori.index') }}" class="flex items-center gap-2 text-[14px] {{ request()->routeIs('data-master.barang.kategori.*') ? 'text-accent font-semibold' : 'text-white' }} transition-colors py-1.5">
                            <svg class="w-4 h-4 {{ request()->routeIs('data-master.barang.kategori.*') ? 'text-accent' : 'text-primary-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                            Kategori Barang
                        </a>
                        <a href="{{ route('data-master.barang.index') }}" class="flex items-center gap-2 text-[14px] {{ request()->routeIs('data-master.barang.index') ? 'text-accent font-semibold' : 'text-white' }} transition-colors py-1.5">
                            <svg class="w-4 h-4 {{ request()->routeIs('data-master.barang.index') ? 'text-accent' : 'text-primary-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                            Barang
                        </a>
                    </div>
                </div>

                <a href="{{ route('wo_survei.index') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-colors group {{ request()->routeIs('wo_survei.*') ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-primary-300 hover:bg-primary-800 dark:hover:bg-primary-900 hover:text-white' }}">
                    <div class="nav-icon-wrapper flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('wo_survei.*') ? 'text-accent' : 'group-hover:text-accent' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>
                        <span class="sidebar-text text-[15px]">WO Survei</span>
                    </div>
                </a>

                <a href="{{ route('wo_instalasi.index') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-colors group {{ request()->routeIs('wo_instalasi.*') ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-white hover:bg-primary-800 dark:hover:bg-primary-900' }}">
                    <div class="nav-icon-wrapper flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('wo_instalasi.*') ? 'text-accent' : 'group-hover:text-accent' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                        <span class="sidebar-text text-[15px]">WO Instalasi</span>
                    </div>
                </a>

                <a href="{{ route('berita_acara.index') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-colors group {{ request()->routeIs('berita_acara.*') ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-white hover:bg-primary-800 dark:hover:bg-primary-900' }}">
                    <div class="nav-icon-wrapper flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('berita_acara.*') ? 'text-accent' : 'group-hover:text-accent' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                        <span class="sidebar-text text-[15px]">Berita Acara</span>
                    </div>
                </a>

                <a href="{{ route('terminasi.index') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-colors group {{ request()->routeIs('terminasi.*') ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-white hover:bg-primary-800 dark:hover:bg-primary-900' }}">
                    <div class="nav-icon-wrapper flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('terminasi.*') ? 'text-accent' : 'group-hover:text-accent' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                        <span class="sidebar-text text-[15px]">Terminasi</span>
                    </div>
                </a>

                <a href="{{ route('kebutuhan_barang.index') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-colors group {{ request()->routeIs('kebutuhan_barang.*') ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-white hover:bg-primary-800 dark:hover:bg-primary-900' }}">
                    <div class="nav-icon-wrapper flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('kebutuhan_barang.*') ? 'text-accent' : 'group-hover:text-accent' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        <span class="sidebar-text text-[15px]">Kebutuhan Barang</span>
                    </div>
                </a>

                <a href="{{ route('pre_purchase_order.index') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-colors group {{ request()->routeIs('pre_purchase_order.*') ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-white hover:bg-primary-800 dark:hover:bg-primary-900' }}">
                    <div class="nav-icon-wrapper flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('pre_purchase_order.*') ? 'text-accent' : 'group-hover:text-accent' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/></svg>
                        <span class="sidebar-text text-[15px]">Purchase Order</span>
                    </div>
                </a>

                <a href="{{ route('tiket.index') }}" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition-colors group {{ request()->routeIs('tiket.*') ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-white hover:bg-primary-800 dark:hover:bg-primary-900' }}">
                    <div class="nav-icon-wrapper flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('tiket.*') ? 'text-accent' : 'group-hover:text-accent' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" /></svg>
                        <span class="sidebar-text text-[15px]">Tiket</span>
                    </div>
                </a>

                
                {{-- @php $isProdukActive = request()->is('produk*'); @endphp
                <div>
                    <button onclick="toggleSubmenu('submenuProduk', 'arrowProduk')" class="nav-item w-full flex items-center justify-between px-4 py-3 rounded-xl font-medium transition-colors group {{ $isProdukActive ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-white hover:bg-primary-800 dark:hover:bg-primary-900' }}">
                        <div class="nav-icon-wrapper flex items-center gap-3">
                            <svg class="w-5 h-5 flex-shrink-0 {{ $isProdukActive ? 'text-accent' : 'group-hover:text-accent' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                            <span class="sidebar-text text-[15px]">Produk</span>
                        </div>
                        <svg id="arrowProduk" class="submenu-arrow w-4 h-4 flex-shrink-0 transition-transform {{ $isProdukActive ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </button>
                    <div id="submenuProduk" class="submenu-container {{ $isProdukActive ? '' : 'hidden' }} pl-12 pr-4 pt-2 pb-2 space-y-2">
                        <a href="{{ route('produk.daftar') }}" class="flex items-center gap-2 text-[14px] {{ request()->routeIs('produk.daftar') ? 'text-accent font-semibold' : 'text-white' }} transition-colors py-1.5">
                            <svg class="w-4 h-4 {{ request()->routeIs('produk.daftar') ? 'text-accent' : 'text-primary-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                            Daftar Produk
                        </a>
                    </div>
                </div> --}}

                {{-- @php $isPaketActive = request()->routeIs('paket.*'); @endphp
                <a href="{{ route('paket.index') }}" class="nav-item flex items-center justify-between px-4 py-2.5 rounded-xl font-medium transition-colors group {{ $isPaketActive ? 'bg-primary-800 dark:bg-primary-900 text-white' : 'text-white hover:bg-primary-800 dark:hover:bg-primary-900' }}">
                    <div class="nav-icon-wrapper flex items-center gap-3 w-full">
                        <svg class="w-5 h-5 flex-shrink-0 {{ $isPaketActive ? 'text-accent' : 'group-hover:text-accent' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>

                        <span class="sidebar-text text-[13.5px] whitespace-normal leading-tight pr-2">
                            Upgrade/Downgrade Layanan
                        </span>
                    </div>
                </a> --}}

            </div>
        </div>
    </nav>
</aside>
