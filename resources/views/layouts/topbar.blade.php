<header class="h-20 bg-white dark:bg-primary-900 border-b border-primary-100 dark:border-primary-800 flex items-center justify-between px-4 lg:px-8 z-10 shrink-0 transition-colors duration-300">
    
    <div class="flex items-center gap-3 flex-1">
        
        <button onclick="toggleMobileSidebar()" class="lg:hidden p-2 text-primary-400 dark:text-primary-300 hover:text-primary-900 dark:hover:text-white hover:bg-primary-50 dark:hover:bg-primary-800 rounded-lg transition-colors focus:outline-none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
        </button>

        <button onclick="toggleDesktopSidebar()" class="hidden lg:flex p-2 text-primary-400 dark:text-primary-300 hover:text-primary-900 dark:hover:text-white hover:bg-primary-50 dark:hover:bg-primary-800 rounded-lg transition-colors focus:outline-none cursor-pointer">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h8" /></svg>
        </button>

        <div class="hidden sm:flex relative w-full max-w-md items-center lg:ml-2">
            <svg class="absolute left-4 w-5 h-5 text-primary-400 dark:text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            <input type="text" placeholder="Search or type command..." 
                class="w-full pl-11 pr-14 py-2.5 bg-primary-50 dark:bg-primary-950/50 border border-transparent dark:border-primary-800 rounded-full focus:bg-white dark:focus:bg-primary-900 focus:border-accent dark:focus:border-accent focus:ring-1 focus:ring-accent text-[15px] text-primary-900 dark:text-white transition-colors outline-none placeholder:text-primary-400 dark:placeholder:text-primary-500">
            <div class="absolute right-3 flex items-center justify-center bg-white dark:bg-primary-800 border border-primary-200 dark:border-primary-700 text-primary-400 dark:text-primary-300 rounded-md px-2 py-1 text-xs font-semibold">
                ⌘K
            </div>
        </div>
    </div>

    <div class="flex items-center gap-3 sm:gap-4 ml-4">
        
        <button onclick="toggleDarkMode()" class="w-10 h-10 flex items-center justify-center rounded-full bg-primary-50 dark:bg-primary-800 text-primary-500 dark:text-primary-300 hover:text-primary-900 dark:hover:text-white hover:bg-primary-100 dark:hover:bg-primary-700 transition-colors cursor-pointer focus:outline-none">
            <svg id="moonIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
            <svg id="sunIcon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
        </button>

        <div class="relative">
            <button onclick="toggleDropdown('notificationDropdown')" class="relative w-10 h-10 flex items-center justify-center rounded-full bg-primary-50 dark:bg-primary-800 text-primary-500 dark:text-primary-300 hover:text-primary-900 dark:hover:text-white hover:bg-primary-100 dark:hover:bg-primary-700 transition-colors cursor-pointer focus:outline-none">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                @php
                    $hasUnread = \Spatie\Activitylog\Models\Activity::count() > 0;
                @endphp
                @if($hasUnread)
                <span class="absolute top-2 right-2.5 w-2 h-2 bg-accent rounded-full border-2 border-white dark:border-primary-900"></span>
                @endif
            </button>

            <div id="notificationDropdown" class="hidden absolute right-0 mt-3 w-72 sm:w-80 bg-white dark:bg-primary-800 rounded-xl shadow-lg border border-primary-100 dark:border-primary-700 py-0 z-50 overflow-hidden transform origin-top-right transition-all">
                <div class="px-4 py-3 border-b border-primary-50 dark:border-primary-700 flex justify-between items-center bg-primary-50/50 dark:bg-primary-900/50">
                    <h3 class="text-[14px] font-bold text-primary-900 dark:text-white">Notifikasi Aktivitas</h3>
                </div>
                <div class="overflow-y-auto scrollbar-thin scrollbar-thumb-primary-200 dark:scrollbar-thumb-primary-700" style="max-height: 320px;">
                    @php
                        $activities = \Spatie\Activitylog\Models\Activity::with('causer')->latest()->take(20)->get();
                    @endphp
                    @forelse($activities as $activity)
                        <a href="#" class="block px-4 py-3 hover:bg-primary-50 dark:hover:bg-primary-700/50 transition-colors border-b border-primary-50 dark:border-primary-700/50 last:border-0">
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-full bg-accent/10 dark:bg-accent/20 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-[13px] text-primary-900 dark:text-white leading-snug">
                                        {{ $activity->description }}
                                    </p>
                                    <div class="flex items-center gap-1.5 mt-1.5">
                                        <span class="text-[11px] font-bold text-accent truncate max-w-[120px]">
                                            {{ $activity->causer ? $activity->causer->name : 'Sistem' }}
                                        </span>
                                        <span class="w-1 h-1 rounded-full bg-primary-300 dark:bg-primary-500"></span>
                                        <span class="text-[11px] text-primary-400 dark:text-primary-500 font-medium whitespace-nowrap">
                                            {{ $activity->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="px-5 py-10 text-center flex flex-col items-center justify-center">
                            <svg class="w-10 h-10 text-primary-300 dark:text-primary-600 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                            <p class="text-[14px] text-primary-500 dark:text-primary-400">Belum ada aktivitas baru.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="relative ml-2">
            <button id="profileBtn" onclick="toggleDropdown('profileDropdown')" class="flex items-center gap-3 focus:outline-none group cursor-pointer">
                <div class="hidden sm:block text-right">
                    <p class="text-[14px] font-semibold text-primary-900 dark:text-white leading-tight group-hover:text-accent transition-colors">{{ Auth::user()->name ?? 'Musharof' }}</p>
                    <p class="text-xs text-primary-500 dark:text-primary-400">Admin</p>
                </div>
                <div class="w-10 h-10 rounded-full border-2 border-transparent group-hover:border-accent transition-colors overflow-hidden bg-primary-200 dark:bg-primary-700">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Musharof') }}&background=1e1e2d&color=fff" alt="User" class="w-full h-full object-cover">
                </div>
                <svg class="w-4 h-4 text-primary-400 dark:text-primary-500 group-hover:text-accent transition-colors hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
            </button>

            <div id="profileDropdown" class="hidden absolute right-0 mt-3 w-48 bg-white dark:bg-primary-800 rounded-xl shadow-lg border border-primary-100 dark:border-primary-700 py-2 z-50">
                <a href="#" class="block px-4 py-2 text-[14px] font-medium text-primary-700 dark:text-primary-200 hover:text-accent dark:hover:text-accent hover:bg-primary-50 dark:hover:bg-primary-700/50">My Profile</a>
                <a href="#" class="block px-4 py-2 text-[14px] font-medium text-primary-700 dark:text-primary-200 hover:text-accent dark:hover:text-accent hover:bg-primary-50 dark:hover:bg-primary-700/50">Account Settings</a>
                <hr class="my-2 border-primary-50 dark:border-primary-700">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-4 py-2 text-[14px] text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 font-semibold transition-colors cursor-pointer">
                        Sign out
                    </button>
                </form>
            </div>
        </div>

    </div>
</header>