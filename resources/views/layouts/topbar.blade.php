<header class="h-14 sm:h-[72px] bg-white border-b border-slate-200 px-3.5 sm:px-6 flex items-center justify-between shrink-0 z-40 sticky top-0 shadow-xs sm:shadow-sm">
    <!-- Left Section: Mobile & Desktop Toggle & Global Search -->
    <div class="flex items-center gap-2 sm:gap-3 flex-1 max-w-[450px]">
        <!-- Desktop Sidebar Toggle Button -->
        <button type="button" id="desktopSidebarToggle" class="hidden lg:flex p-2 -ml-1 text-slate-500 hover:text-slate-800 hover:bg-slate-100 rounded-xl transition-all items-center justify-center focus:outline-none cursor-pointer" title="Sembunyikan / Tampilkan Sidebar (Ctrl + B)" aria-label="Toggle Sidebar">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>

        <!-- Mobile Sidebar Hamburger Button -->
        <button type="button" id="mobileSidebarToggle" class="lg:hidden flex p-2 -ml-1 text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg transition-colors focus:outline-none" aria-label="Buka Menu">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>

        <!-- Brand Logo for small screens (< sm) -->
        <a href="{{ url('/dashboard') }}" class="sm:hidden flex items-center focus:outline-none">
            <img src="{{ asset('logo.jpeg') }}" alt="Akses Digital" class="h-10 w-auto mix-blend-multiply object-contain">
        </a>

        <!-- Global Search (Hidden on small mobile, visible on sm and up) -->
        <div class="relative w-full max-w-[380px] hidden sm:block">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <input type="text" class="w-full bg-slate-50 border border-slate-200 text-slate-700 text-xs rounded-lg focus:ring-green-500 focus:border-green-500 block pl-9 pr-10 py-2.5 placeholder-slate-400 transition-all hover:bg-white" placeholder="Cari pegawai, shift, permohonan cuti...">
            <div class="absolute inset-y-0 right-0 pr-2 flex items-center">
                <span class="text-[9px] font-mono text-slate-400 border border-slate-200 px-1.5 py-0.5 rounded bg-white shadow-sm">⌘K</span>
            </div>
        </div>
    </div>

    <!-- Right Actions -->
    <div class="flex items-center space-x-2 sm:space-x-5">
        <!-- Location Tag Removed -->

        <!-- Notification & Calendar Icons -->
        @php
            $currentTimeStr = \Carbon\Carbon::now()->format('H:i:s');
            $topbarTodayAgendas = \App\Models\Agenda::whereDate('tanggal', \Carbon\Carbon::today())
                ->where(function ($q) use ($currentTimeStr) {
                    $q->whereNull('waktu_selesai')
                        ->orWhere('waktu_selesai', '>=', $currentTimeStr);
                })
                ->orderBy('waktu_mulai', 'asc')
                ->get();
            $unreadNotifCount = 2 + $topbarTodayAgendas->count();
        @endphp
        <div class="flex items-center space-x-1.5 sm:space-x-3">
            <div class="relative">
                <button id="notificationBtn" class="relative p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-50 rounded-full transition-colors focus:outline-none" title="Notifikasi">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    <div class="absolute top-[7px] right-[7px] w-2 h-2 bg-rose-500 rounded-full ring-2 ring-white animate-pulse"></div>
                </button>
                
                <!-- Notification Dropdown -->
                <div id="notificationDropdown" class="hidden fixed left-3 right-3 top-[60px] max-w-[360px] mx-auto sm:absolute sm:inset-auto sm:right-0 sm:top-full sm:mt-2 sm:mx-0 sm:w-[350px] sm:max-w-[360px] bg-white rounded-2xl shadow-2xl border border-slate-100 z-50 overflow-hidden transform origin-top sm:origin-top-right transition-all duration-200">
                    <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/70">
                        <div class="flex items-center space-x-2">
                            <h3 class="text-xs font-bold text-slate-800">Notifikasi</h3>
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-ping"></span>
                        </div>
                        <span class="text-[10px] text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full font-bold">{{ $unreadNotifCount }} Baru</span>
                    </div>
                    <div class="max-h-[320px] overflow-y-auto divide-y divide-slate-50">
                        @foreach($topbarTodayAgendas as $itemAgenda)
                            <a href="{{ route('kalender') }}" class="block p-3.5 bg-emerald-50/40 hover:bg-emerald-50/80 transition-colors relative group">
                                <div class="absolute left-0 top-0 bottom-0 w-1 bg-[#11763e]"></div>
                                <div class="flex gap-3">
                                    <div class="w-8 h-8 rounded-full bg-emerald-100 text-[#11763e] flex items-center justify-center shrink-0 shadow-2xs">
                                        <svg class="w-4 h-4 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center justify-between gap-1 mb-0.5">
                                            <h4 class="text-[11px] font-bold text-slate-900 truncate capitalize">Rapat: {{ $itemAgenda->judul }}</h4>
                                            <span class="text-[9px] font-black uppercase px-1.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200 shrink-0">Hari Ini</span>
                                        </div>
                                        <p class="text-[10px] text-slate-600 line-clamp-2">Pukul {{ $itemAgenda->waktu_mulai ? substr($itemAgenda->waktu_mulai, 0, 5) : '00:00' }} &mdash; {{ $itemAgenda->waktu_selesai ? substr($itemAgenda->waktu_selesai, 0, 5) : 'Selesai' }} WIB{{ $itemAgenda->created_by ? ' • Oleh '.$itemAgenda->created_by : '' }}</p>
                                        <span class="text-[9px] text-emerald-700 font-bold mt-1.5 flex items-center group-hover:underline">
                                            <span>Buka di Kalender</span>
                                            <svg class="w-2.5 h-2.5 ml-1 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                        </span>
                                    </div>
                                </div>
                            </a>
                        @endforeach

                        <a href="#" class="block p-3.5 hover:bg-slate-50 transition-colors relative">
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-emerald-500"></div>
                            <div class="flex gap-3">
                                <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-[11px] font-bold text-slate-800 mb-0.5">Absensi Berhasil</h4>
                                    <p class="text-[10px] text-slate-500 line-clamp-2">Anda telah berhasil melakukan absensi masuk (Check-In) pada pukul 08:00 WIB.</p>
                                    <span class="text-[9px] text-slate-400 mt-1 block">Baru saja</span>
                                </div>
                            </div>
                        </a>
                        <a href="#" class="block p-3.5 hover:bg-slate-50 transition-colors">
                            <div class="flex gap-3">
                                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div>
                                    <h4 class="text-[11px] font-bold text-slate-800 mb-0.5">Pengumuman HRD</h4>
                                    <p class="text-[10px] text-slate-500 line-clamp-2">Pembaruan kebijakan WFO/WFH untuk divisi Teknologi & Inovasi.</p>
                                    <span class="text-[9px] text-slate-400 mt-1 block">2 jam yang lalu</span>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="p-3 text-center border-t border-slate-100 bg-slate-50/30">
                        <a href="{{ route('notifikasi') }}" class="text-[11px] font-semibold text-emerald-600 hover:text-emerald-700">Lihat Semua Notifikasi</a>
                    </div>
                </div>
            </div>
            <!-- Calendar Icon with Dropdown Widget -->
            <div class="relative">
                <button id="calendarTopBtn" class="relative p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-50 rounded-full transition-colors focus:outline-none" title="Kalender & Agenda Perusahaan">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span id="calendarDotBadge" class="hidden absolute top-[7px] right-[7px] w-2 h-2 bg-emerald-500 rounded-full ring-2 ring-white"></span>
                </button>

                <!-- Calendar Dropdown Popup -->
                <div id="calendarTopDropdown" class="hidden fixed left-3 right-3 top-[60px] max-w-[360px] mx-auto sm:absolute sm:inset-auto sm:right-0 sm:top-full sm:mt-2 sm:mx-0 sm:w-[360px] sm:max-w-[360px] bg-white rounded-2xl shadow-2xl border border-slate-100 z-50 overflow-hidden transform origin-top sm:origin-top-right transition-all duration-200 max-h-[calc(100vh-80px)] flex flex-col">
                    
                    <!-- Header Dropdown (Mode Lihat Agenda Karyawan) -->
                    <div class="p-3.5 border-b border-slate-100 bg-slate-50/60 flex items-center justify-between shrink-0">
                        <div class="flex items-center space-x-2">
                            <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </span>
                            <div>
                                <h3 class="text-xs font-bold text-slate-800 leading-tight">Kalender & Agenda</h3>
                                <p class="text-[10px] text-slate-400">Jadwal resmi dari manajer</p>
                            </div>
                        </div>

                        <span class="text-[10px] font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-100 shrink-0">
                            Agenda Kantor
                        </span>
                    </div>

                    <!-- Mini Calendar Section -->
                    <div class="p-3.5 border-b border-slate-100 bg-white shrink-0">
                        <!-- Month Navigation -->
                        <div class="flex items-center justify-between mb-3 px-1">
                            <h4 id="miniCalTitle" class="text-xs font-extrabold text-slate-800 tracking-tight">Memuat...</h4>
                            <div class="flex items-center space-x-1">
                                <button type="button" id="miniCalPrevBtn" class="p-1 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-md transition-colors" title="Bulan Sebelumnya">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                                </button>
                                <button type="button" id="miniCalTodayBtn" class="text-[9px] font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 px-2 py-0.5 rounded transition-colors">
                                    Hari Ini
                                </button>
                                <button type="button" id="miniCalNextBtn" class="p-1 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-md transition-colors" title="Bulan Berikutnya">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </button>
                            </div>
                        </div>

                        <!-- Days of Week -->
                        <div class="grid grid-cols-7 text-center text-[10px] font-bold text-slate-400 mb-1.5">
                            <span class="text-rose-500">Min</span>
                            <span>Sen</span>
                            <span>Sel</span>
                            <span>Rab</span>
                            <span>Kam</span>
                            <span>Jum</span>
                            <span class="text-rose-500">Sab</span>
                        </div>

                        <!-- Days Grid -->
                        <div id="miniCalGrid" class="grid grid-cols-7 gap-y-1 text-center text-xs">
                            <!-- Populated dynamically via JS -->
                        </div>
                    </div>

                    <!-- Agenda List for Selected Date or Current Month -->
                    <div class="p-3 bg-slate-50/50 flex-1 min-h-0 flex flex-col">
                        <div class="flex items-center justify-between mb-2 px-1">
                            <div id="agendaListFilterLabel" class="text-[10px] font-bold text-slate-500 uppercase tracking-wider flex items-center">
                                Agenda Bulan Ini
                            </div>
                            <span id="agendaCountBadge" class="text-[9px] font-bold bg-slate-200 text-slate-600 px-1.5 py-0.5 rounded-full shrink-0">0 Agenda</span>
                        </div>

                        <!-- Agenda Items Container -->
                        <div id="miniAgendaItems" class="space-y-2 pr-1 overflow-y-auto" style="max-height: 220px; scrollbar-width: thin;">
                            <div class="text-center py-6 text-slate-400 text-xs">
                                <svg class="w-6 h-6 mx-auto mb-1 text-slate-300 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                Memuat agenda...
                            </div>
                        </div>
                    </div>

                    <!-- Footer Link -->
                    <div class="p-2.5 text-center border-t border-slate-100 bg-white shrink-0 mt-auto">
                        <a href="{{ route('kalender.kerja') }}" class="text-[11px] font-bold text-emerald-700 hover:text-emerald-800 flex items-center justify-center space-x-1 transition-colors">
                            <span>Buka Kalender Kerja Lengkap</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="h-6 w-px bg-slate-200"></div>

        <!-- User Profile -->
        <div class="flex items-center space-x-2 cursor-pointer group">
            @php
                $user = Auth::user();
                $employee = $user ? \App\Models\Employee::where('email', $user->email)->first() : null;
                $name = $employee ? $employee->full_name : ($user->nama ?? 'User');
                $position = $employee ? $employee->position : 'Admin';
                $avatarUrl = ($employee && $employee->photo)
                    ? Storage::url($employee->photo)
                    : ('https://ui-avatars.com/api/?name=' . urlencode($name) . '&background=E2E8F0&color=475569');
            @endphp
            <img src="{{ $avatarUrl }}" alt="User" class="w-8 h-8 rounded-full object-cover border border-slate-200 group-hover:border-emerald-300 transition-colors shadow-2xs shrink-0" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($name) }}&background=E2E8F0&color=475569';">
            <div class="hidden md:block">
                <div class="text-[11px] font-bold text-slate-800 leading-none mb-0.5 group-hover:text-emerald-700 transition-colors">{{ $name }}</div>
                <div class="text-[9px] text-slate-500 leading-none">{{ $position }}</div>
            </div>
        </div>
    </div>
</header>

<style>
    @media (max-width: 639px) {
        .agenda-card-extra {
            display: none !important;
        }
    }
    @media (min-width: 640px) {
        .agenda-card-extra {
            display: block !important;
        }
    }
</style>



@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Notification dropdown handler
        const notifBtn = document.getElementById('notificationBtn');
        const notifDropdown = document.getElementById('notificationDropdown');
        
        // Calendar dropdown handler
        const calBtn = document.getElementById('calendarTopBtn');
        const calDropdown = document.getElementById('calendarTopDropdown');

        if (notifBtn && notifDropdown) {
            notifBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                if (calDropdown) calDropdown.classList.add('hidden');
                notifDropdown.classList.toggle('hidden');
            });
        }

        if (calBtn && calDropdown) {
            calBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                if (notifDropdown) notifDropdown.classList.add('hidden');
                const isOpening = calDropdown.classList.contains('hidden');
                calDropdown.classList.toggle('hidden');
                if (isOpening) {
                    initMiniCalendar();
                }
            });
        }

        document.addEventListener('click', function(e) {
            if (notifBtn && notifDropdown && !notifBtn.contains(e.target) && !notifDropdown.contains(e.target)) {
                notifDropdown.classList.add('hidden');
            }
            if (calBtn && calDropdown && !calBtn.contains(e.target) && !calDropdown.contains(e.target)) {
                calDropdown.classList.add('hidden');
            }
        });

        // Setup Mini Calendar Navigation
        document.getElementById('miniCalPrevBtn')?.addEventListener('click', function(e) {
            e.stopPropagation();
            changeMiniCalMonth(-1);
        });
        document.getElementById('miniCalNextBtn')?.addEventListener('click', function(e) {
            e.stopPropagation();
            changeMiniCalMonth(1);
        });
        document.getElementById('miniCalTodayBtn')?.addEventListener('click', function(e) {
            e.stopPropagation();
            currentCalDate = new Date();
            selectedFilterDate = null;
            renderMiniCalendar();
        });
    });

    // MINI CALENDAR STATE & RENDERING
    let currentCalDate = new Date();
    let selectedFilterDate = null;
    let cachedAgendas = [];
    let cachedActiveDates = [];

    const monthNamesId = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    function initMiniCalendar() {
        renderMiniCalendar();
    }

    function changeMiniCalMonth(offset) {
        currentCalDate.setMonth(currentCalDate.getMonth() + offset);
        selectedFilterDate = null;
        renderMiniCalendar();
    }

    function renderMiniCalendar() {
        const year = currentCalDate.getFullYear();
        const month = currentCalDate.getMonth(); // 0 - 11

        // Update title
        const titleEl = document.getElementById('miniCalTitle');
        if (titleEl) {
            titleEl.textContent = `${monthNamesId[month]} ${year}`;
        }

        // Fetch data from backend for this month
        fetch(`/agenda/monthly?year=${year}&month=${month + 1}`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    cachedAgendas = data.agendas || [];
                    cachedActiveDates = data.active_dates || [];
                    buildCalendarGrid(year, month);
                    renderAgendaList();
                }
            })
            .catch(err => {
                console.error("Gagal memuat agenda:", err);
                buildCalendarGrid(year, month);
                renderAgendaList();
            });
    }

    function buildCalendarGrid(year, month) {
        const grid = document.getElementById('miniCalGrid');
        if (!grid) return;
        grid.innerHTML = '';

        const today = new Date();
        const isCurrentMonthToday = today.getFullYear() === year && today.getMonth() === month;
        const todayDate = today.getDate();

        const firstDayIndex = new Date(year, month, 1).getDay(); // 0 (Sun) - 6 (Sat)
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const daysInPrevMonth = new Date(year, month, 0).getDate();

        // 1. Prev month trailing days
        for (let x = firstDayIndex; x > 0; x--) {
            const dayNum = daysInPrevMonth - x + 1;
            const cell = document.createElement('div');
            cell.className = 'w-8 h-8 mx-auto flex items-center justify-center text-slate-300 font-medium text-[11px] cursor-not-allowed select-none';
            cell.textContent = dayNum;
            grid.appendChild(cell);
        }

        // 2. Current month days
        for (let d = 1; d <= daysInMonth; d++) {
            const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
            const cellDate = new Date(year, month, d);
            const dayOfWeek = cellDate.getDay();
            const isWeekend = (dayOfWeek === 0 || dayOfWeek === 6);
            const isToday = isCurrentMonthToday && d === todayDate;
            const isSelected = selectedFilterDate === dateStr;
            const hasEvent = cachedActiveDates.includes(dateStr);
            const holidayItem = cachedAgendas.find(a => a.tanggal === dateStr && a.type === 'libur');
            const isHoliday = !!holidayItem;

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'w-8 h-8 mx-auto rounded-lg text-[11px] font-semibold transition-all relative flex flex-col items-center justify-center';

            if (isSelected) {
                btn.className += ' bg-emerald-600 text-white font-bold shadow-sm';
            } else if (isToday) {
                btn.className += ' text-emerald-700 bg-emerald-50 border border-emerald-400 font-black shadow-xs';
            } else if (isHoliday) {
                btn.className += ' text-rose-600 bg-rose-50/80 hover:bg-rose-100 font-bold';
                btn.title = holidayItem.judul;
            } else if (isWeekend) {
                btn.className += ' text-rose-500 hover:bg-rose-50/70 font-semibold';
            } else {
                btn.className += ' text-slate-700 hover:bg-slate-100 font-medium';
            }

            let dotColor = 'bg-transparent';
            if (hasEvent) {
                if (isSelected) {
                    dotColor = 'bg-white';
                } else if (isHoliday) {
                    dotColor = 'bg-rose-500';
                } else {
                    const dayEvents = cachedAgendas.filter(a => a.tanggal === dateStr);
                    const hasSakit = dayEvents.some(a => a.kategori === 'izin-sakit');
                    const hasLainnya = dayEvents.some(a => a.kategori === 'cuti-lainnya');
                    const hasTahunan = dayEvents.some(a => a.kategori === 'cuti-tahunan');
                    if (hasSakit) {
                        dotColor = 'bg-amber-500';
                    } else if (hasLainnya) {
                        dotColor = 'bg-sky-500';
                    } else if (hasTahunan) {
                        dotColor = 'bg-emerald-500';
                    } else {
                        dotColor = 'bg-emerald-500';
                    }
                }
            }

            // Always render number and a dedicated dot container
            // This ensures every single number has the exact same baseline alignment across all cells!
            btn.innerHTML = `
                <span class="leading-none select-none">${d}</span>
                <span class="w-1.5 h-1.5 rounded-full mt-0.5 ${dotColor}"></span>
            `;

            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                if (selectedFilterDate === dateStr) {
                    selectedFilterDate = null; // Toggle off to view all
                } else {
                    selectedFilterDate = dateStr;
                }
                buildCalendarGrid(year, month);
                renderAgendaList();
            });

            grid.appendChild(btn);
        }

        // 3. Next month trailing days to complete the week rows
        const totalCells = firstDayIndex + daysInMonth;
        const remainingCells = (7 - (totalCells % 7)) % 7;
        for (let n = 1; n <= remainingCells; n++) {
            const cell = document.createElement('div');
            cell.className = 'w-8 h-8 mx-auto flex items-center justify-center text-slate-300 font-medium text-[11px] cursor-not-allowed select-none';
            cell.textContent = n;
            grid.appendChild(cell);
        }

        // Update badge icon if any event exists this month
        const badge = document.getElementById('calendarDotBadge');
        if (badge) {
            if (cachedActiveDates.length > 0) {
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        }
    }

    function renderAgendaList() {
        const container = document.getElementById('miniAgendaItems');
        const labelEl = document.getElementById('agendaListFilterLabel');
        const countEl = document.getElementById('agendaCountBadge');
        if (!container) return;

        let filtered = cachedAgendas;

        if (selectedFilterDate) {
            filtered = cachedAgendas.filter(a => a.tanggal === selectedFilterDate);
            const dateObj = new Date(selectedFilterDate + 'T00:00:00');
            const dayNum = dateObj.getDate();
            const monthIdx = dateObj.getMonth();
            labelEl.innerHTML = `<span>Agenda: ${dayNum} ${monthNamesId[monthIdx]}</span> <button type="button" id="resetMiniFilterBtn" class="text-[9px] text-emerald-600 hover:text-emerald-800 font-bold ml-1.5 underline">Lihat Semua</button>`;

            document.getElementById('resetMiniFilterBtn')?.addEventListener('click', function(e) {
                e.stopPropagation();
                selectedFilterDate = null;
                const year = currentCalDate.getFullYear();
                const month = currentCalDate.getMonth();
                buildCalendarGrid(year, month);
                renderAgendaList();
            });
        } else {
            labelEl.textContent = `Agenda Bulan Ini`;
        }

        if (filtered.length > 2) {
            countEl.innerHTML = `<span class="hidden sm:inline">${filtered.length} Agenda</span><span class="sm:hidden">2 dari ${filtered.length} Agenda</span>`;
        } else {
            countEl.textContent = `${filtered.length} Agenda`;
        }


        if (filtered.length === 0) {
            let emptyTitle = 'Tidak Ada Agenda';
            let emptyMsg = 'Tidak ada rapat atau agenda resmi pada tanggal ini.';
            if (selectedFilterDate) {
                const dateObj = new Date(selectedFilterDate + 'T00:00:00');
                const isWeekend = (dateObj.getDay() === 0 || dateObj.getDay() === 6);
                if (isWeekend) {
                    emptyTitle = 'Hari Libur Akhir Pekan';
                    emptyMsg = 'Tidak ada jadwal rapat atau agenda kerja perusahaan pada hari libur akhir pekan.';
                }
            }

            container.innerHTML = `
                <div class="text-center py-6 px-3 bg-white rounded-xl border border-dashed border-slate-200">
                    <div class="w-8 h-8 rounded-full bg-slate-50 text-slate-400 flex items-center justify-center mx-auto mb-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <p class="text-[11px] font-bold text-slate-600">${emptyTitle}</p>
                    <p class="text-[10px] text-slate-400 mt-0.5">${emptyMsg}</p>
                </div>
            `;
            return;
        }

        let html = '';
        filtered.forEach((item, idx) => {
            let badgeBg = 'bg-blue-100 text-blue-700';
            if (item.kategori === 'kegiatan') badgeBg = 'bg-emerald-100 text-emerald-700';
            if (item.kategori === 'deadline') badgeBg = 'bg-amber-100 text-amber-700';
            if (item.kategori === 'libur') badgeBg = 'bg-rose-100 text-rose-700';
            if (item.kategori === 'cuti-tahunan') badgeBg = 'bg-emerald-100 text-emerald-800 border border-emerald-200';
            if (item.kategori === 'izin-sakit') badgeBg = 'bg-amber-100 text-amber-800 border border-amber-200';
            if (item.kategori === 'cuti-lainnya') badgeBg = 'bg-sky-100 text-sky-800 border border-sky-200';

            let displayDate = item.tanggal_formatted;
            if (item.tanggal_formatted && item.tanggal_formatted.includes(',')) {
                const parts = item.tanggal.split('-');
                const d = parseInt(parts[2]);
                const m = parseInt(parts[1]) - 1;
                const dayName = item.tanggal_formatted.split(',')[0].trim();
                displayDate = `${dayName}, ${d} ${monthNamesId[m]}`;
            }

            const extraMobileClass = idx >= 2 ? 'agenda-card-extra hidden sm:block' : '';

            html += `
                <div class="p-2.5 bg-white rounded-xl border border-slate-200 shadow-sm hover:border-emerald-300 transition-colors ${extraMobileClass}">
                    <div class="flex items-start justify-between gap-2 mb-1">
                        <h5 class="text-xs font-bold text-slate-800 leading-snug">${item.judul}</h5>
                        <span class="text-[9px] font-bold px-1.5 py-0.5 rounded uppercase tracking-wider whitespace-nowrap ${badgeBg}">
                            ${item.kategori}
                        </span>
                    </div>
                    <div class="flex items-center text-[10px] text-slate-500 space-x-2">
                        <span class="flex items-center text-slate-600 font-semibold">
                            <svg class="w-3 h-3 mr-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            ${displayDate}
                        </span>
                        <span>&bull;</span>
                        <span class="text-slate-500 font-mono">${item.waktu}</span>
                    </div>
                    ${item.deskripsi ? `<p class="text-[10px] text-slate-400 mt-1 line-clamp-1">${item.deskripsi}</p>` : ''}
                </div>
            `;
        });

        container.innerHTML = html;
    }


</script>
@endpush
