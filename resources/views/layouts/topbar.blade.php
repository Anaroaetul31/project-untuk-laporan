<header class="h-[72px] bg-white border-b border-slate-200 px-6 flex items-center justify-between shrink-0 z-50 sticky top-0 shadow-sm">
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
        <!-- Location Tag Removed -->

        <!-- Notification & Calendar Icons -->
        <div class="flex items-center space-x-3">
            <div class="relative">
                <button id="notificationBtn" class="relative p-2 text-slate-400 hover:text-slate-600 hover:bg-slate-50 rounded-full transition-colors focus:outline-none" title="Notifikasi">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    <div class="absolute top-[7px] right-[7px] w-2 h-2 bg-rose-500 rounded-full ring-2 ring-white"></div>
                </button>
                
                <!-- Notification Dropdown -->
                <div id="notificationDropdown" style="width: 350px; min-width: 350px;" class="hidden absolute right-0 mt-2 bg-white rounded-xl shadow-lg border border-slate-100 z-50 overflow-hidden transform origin-top-right transition-all duration-200">
                    <div class="p-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                        <h3 class="text-xs font-bold text-slate-800">Notifikasi</h3>
                        <span class="text-[10px] text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full font-medium">1 Baru</span>
                    </div>
                    <div class="max-h-[300px] overflow-y-auto">
                        <a href="#" class="block p-4 border-b border-slate-50 hover:bg-slate-50 transition-colors relative">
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
                        <a href="#" class="block p-4 border-b border-slate-50 hover:bg-slate-50 transition-colors">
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
                <div id="calendarTopDropdown" style="width: 360px; min-width: 360px;" class="hidden absolute right-0 mt-2 bg-white rounded-2xl shadow-2xl border border-slate-100 z-50 overflow-hidden transform origin-top-right transition-all duration-200">
                    
                    <!-- Header Dropdown (Mode Lihat Agenda Karyawan) -->
                    <div class="p-3.5 border-b border-slate-100 bg-slate-50/60 flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </span>
                            <div>
                                <h3 class="text-xs font-bold text-slate-800 leading-tight">Kalender & Agenda</h3>
                                <p class="text-[10px] text-slate-400">Jadwal resmi dari manajer</p>
                            </div>
                        </div>

                        <span class="text-[10px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-100">
                            Agenda Kantor
                        </span>
                    </div>

                    <!-- Mini Calendar Section -->
                    <div class="p-3.5 border-b border-slate-100 bg-white">
                        <!-- Month Navigation -->
                        <div class="flex items-center justify-between mb-3 px-1">
                            <h4 id="miniCalTitle" class="text-xs font-extrabold text-slate-800 tracking-tight">Memuat...</h4>
                            <div class="flex items-center space-x-1">
                                <button type="button" id="miniCalPrevBtn" class="p-1 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-md transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                                </button>
                                <button type="button" id="miniCalTodayBtn" class="text-[9px] font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 px-2 py-0.5 rounded transition-colors">
                                    Hari Ini
                                </button>
                                <button type="button" id="miniCalNextBtn" class="p-1 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-md transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </button>
                            </div>
                        </div>

                        <!-- Days of Week -->
                        <div class="grid grid-cols-7 text-center text-[10px] font-bold text-slate-400 mb-1">
                            <span class="text-rose-500">Min</span>
                            <span>Sen</span>
                            <span>Sel</span>
                            <span>Rab</span>
                            <span>Kam</span>
                            <span>Jum</span>
                            <span class="text-rose-500">Sab</span>
                        </div>

                        <!-- Days Grid -->
                        <div id="miniCalGrid" class="grid grid-cols-7 gap-1 text-center text-xs">
                            <!-- Populated dynamically via JS -->
                        </div>
                    </div>

                    <!-- Agenda List for Selected Date or Current Month -->
                    <div class="p-3 bg-slate-50/50">
                        <div class="flex items-center justify-between mb-2 px-1">
                            <span id="agendaListFilterLabel" class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Agenda Bulan Ini</span>
                            <span id="agendaCountBadge" class="text-[9px] font-bold bg-slate-200 text-slate-600 px-1.5 py-0.5 rounded-full">0 Agenda</span>
                        </div>

                        <!-- Agenda Items Container -->
                        <div id="miniAgendaItems" class="max-h-[180px] overflow-y-auto space-y-2 pr-1">
                            <div class="text-center py-6 text-slate-400 text-xs">
                                <svg class="w-6 h-6 mx-auto mb-1 text-slate-300 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                Memuat agenda...
                            </div>
                        </div>
                    </div>

                    <!-- Footer Link -->
                    <div class="p-2.5 text-center border-t border-slate-100 bg-white">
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
            <img src="{{ $avatarUrl }}" alt="User" class="w-8 h-8 rounded-full object-cover border border-slate-200 group-hover:border-emerald-300 transition-colors shadow-2xs shrink-0">
            <div class="hidden md:block">
                <div class="text-[11px] font-bold text-slate-800 leading-none mb-0.5 group-hover:text-emerald-700 transition-colors">{{ $name }}</div>
                <div class="text-[9px] text-slate-500 leading-none">{{ $position }}</div>
            </div>
        </div>
    </div>
</header>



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
            cell.className = 'py-1 text-slate-300 font-medium text-[11px] cursor-not-allowed select-none';
            cell.textContent = dayNum;
            grid.appendChild(cell);
        }

        // 2. Current month days
        for (let d = 1; d <= daysInMonth; d++) {
            const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`;
            const isToday = isCurrentMonthToday && d === todayDate;
            const isSelected = selectedFilterDate === dateStr;
            const hasEvent = cachedActiveDates.includes(dateStr);

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = `py-1 rounded-lg text-[11px] font-semibold transition-all relative flex flex-col items-center justify-center h-8 hover:bg-slate-100`;

            if (isSelected) {
                btn.className += ' bg-emerald-600 text-white font-bold shadow-sm';
            } else if (isToday) {
                btn.className += ' text-emerald-700 bg-emerald-50 border border-emerald-300 font-black';
            } else {
                btn.className += ' text-slate-700';
            }

            btn.innerHTML = `<span>${d}</span>`;

            // Indicator dot if has agenda
            if (hasEvent) {
                const dot = document.createElement('span');
                dot.className = `w-1.5 h-1.5 rounded-full mt-0.5 ${isSelected ? 'bg-white' : 'bg-emerald-500'}`;
                btn.appendChild(dot);
            }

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
            const dateObj = new Date(selectedFilterDate);
            labelEl.textContent = `Agenda: ${dateObj.getDate()} ${monthNamesId[dateObj.getMonth()]}`;
        } else {
            labelEl.textContent = `Agenda Bulan Ini`;
        }

        countEl.textContent = `${filtered.length} Agenda`;

        if (filtered.length === 0) {
            container.innerHTML = `
                <div class="text-center py-6 px-3 bg-white rounded-xl border border-dashed border-slate-200">
                    <div class="w-8 h-8 rounded-full bg-slate-50 text-slate-400 flex items-center justify-center mx-auto mb-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <p class="text-[11px] font-bold text-slate-600">Tidak Ada Agenda</p>
                    <p class="text-[10px] text-slate-400 mt-0.5">Tidak ada rapat atau agenda resmi pada tanggal ini.</p>
                </div>
            `;
            return;
        }

        let html = '';
        filtered.forEach(item => {
            let badgeBg = 'bg-blue-100 text-blue-700';
            if (item.kategori === 'kegiatan') badgeBg = 'bg-emerald-100 text-emerald-700';
            if (item.kategori === 'deadline') badgeBg = 'bg-amber-100 text-amber-700';
            if (item.kategori === 'libur') badgeBg = 'bg-rose-100 text-rose-700';

            html += `
                <div class="p-2.5 bg-white rounded-xl border border-slate-200 shadow-sm hover:border-emerald-300 transition-colors">
                    <div class="flex items-start justify-between gap-2 mb-1">
                        <h5 class="text-xs font-bold text-slate-800 leading-snug">${item.judul}</h5>
                        <span class="text-[9px] font-bold px-1.5 py-0.5 rounded uppercase tracking-wider whitespace-nowrap ${badgeBg}">
                            ${item.kategori}
                        </span>
                    </div>
                    <div class="flex items-center text-[10px] text-slate-500 space-x-2">
                        <span class="flex items-center text-slate-600 font-semibold">
                            <svg class="w-3 h-3 mr-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            ${item.tanggal_formatted.split(',')[0]}, ${item.tanggal.split('-')[2]} ${monthNamesId[parseInt(item.tanggal.split('-')[1])-1]}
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
