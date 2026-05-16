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
                <a href="#" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl text-primary-300 hover:bg-primary-800 dark:hover:bg-primary-900 hover:text-white font-medium transition-colors group">
                    <div class="nav-icon-wrapper flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 group-hover:text-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                        <span class="sidebar-text text-[15px]">Dashboard</span>
                    </div>
                </a>
                
                <a href="#" class="nav-item flex items-center justify-between px-4 py-3 rounded-xl text-primary-300 hover:bg-primary-800 dark:hover:bg-primary-900 hover:text-white font-medium transition-colors group">
                    <div class="nav-icon-wrapper flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 group-hover:text-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                        <span class="sidebar-text text-[15px]">AI Assistant</span>
                    </div>
                    <span class="badge-new bg-accent/20 text-accent border border-accent/20 text-[10px] font-bold px-2 py-0.5 rounded uppercase">New</span>
                </a>

                <div>
                    <button onclick="toggleSubmenu('submenuEcommerce', 'arrowEcommerce')" class="nav-item w-full flex items-center justify-between px-4 py-3 rounded-xl bg-primary-800 dark:bg-primary-900 text-white font-medium transition-colors">
                        <div class="nav-icon-wrapper flex items-center gap-3">
                            <svg class="w-5 h-5 flex-shrink-0 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                            <span class="sidebar-text text-[15px]">E-commerce</span>
                        </div>
                        <svg id="arrowEcommerce" class="submenu-arrow w-4 h-4 flex-shrink-0 transform rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </button>
                    <div id="submenuEcommerce" class="submenu-container pl-12 pr-4 pt-3 pb-1 space-y-3.5">
                        <a href="#" class="block text-[14px] text-accent font-semibold">Products</a>
                        <a href="#" class="block text-[14px] text-primary-400 hover:text-white transition-colors">Add Product</a>
                        <a href="#" class="block text-[14px] text-primary-400 hover:text-white transition-colors">Billing</a>
                        <a href="#" class="block text-[14px] text-primary-400 hover:text-white transition-colors">Invoices</a>
                    </div>
                </div>

                <a href="#" class="nav-item flex items-center gap-3 px-4 py-3 rounded-xl text-primary-300 hover:bg-primary-800 dark:hover:bg-primary-900 hover:text-white font-medium transition-colors group">
                    <div class="nav-icon-wrapper flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0 group-hover:text-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                        <span class="sidebar-text text-[15px]">Calendar</span>
                    </div>
                </a>
            </div>
        </div>
    </nav>
</aside>