<header class="h-[72px] bg-white border-b border-slate-200 px-6 flex items-center justify-between shrink-0 z-10 sticky top-0 shadow-sm">
    <!-- Global Search -->
    <div class="relative w-[380px]">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        </div>
        <input type="text" class="w-full bg-slate-50 border border-slate-200 text-slate-700 text-xs rounded-lg focus:ring-green-500 focus:border-green-500 block pl-9 pr-10 py-2.5 placeholder-slate-400 transition-all hover:bg-white" placeholder="Cari pegawai, shift, permohonan cuti...">
        <div class="absolute inset-y-0 right-0 pr-2 flex items-center">
            <span class="text-[9px] font-mono text-slate-400 border border-slate-200 px-1.5 py-0.5 rounded bg-white shadow-sm">⌘K</span>
        </div>
    </div>

    <!-- Right Actions -->
    <div class="flex items-center space-x-5">
        <!-- Location Tag -->
        <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-3 py-1.5 rounded-full flex items-center space-x-2 cursor-pointer hover:bg-emerald-100 transition-colors">
            <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></div>
            <span class="text-xs font-semibold">WFO • Menara Astra Lt. 28</span>
            <svg class="w-3.5 h-3.5 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </div>

        <div class="h-6 w-px bg-slate-200"></div>

        <!-- Notification & Calendar Icons -->
        <div class="flex items-center space-x-3">
            <button class="relative p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-50 rounded-full transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                <div class="absolute top-1.5 right-1.5 w-2 h-2 bg-rose-500 border-2 border-white rounded-full"></div>
            </button>
            <button class="p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-50 rounded-full transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </button>
        </div>

        <div class="h-6 w-px bg-slate-200"></div>

        <!-- User Profile -->
        <div class="flex items-center space-x-2 cursor-pointer group">
            <img src="https://ui-avatars.com/api/?name=Dimas+Prasetyo&background=E2E8F0&color=475569" alt="User" class="w-8 h-8 rounded-full border border-slate-200 group-hover:border-emerald-300 transition-colors">
            <div class="hidden md:block">
                <div class="text-[11px] font-bold text-slate-800 leading-none mb-0.5 group-hover:text-emerald-700 transition-colors">Dimas Prasetyo</div>
                <div class="text-[9px] text-slate-500 leading-none">Desainer Produk Senior</div>
            </div>
        </div>
    </div>
</header>
