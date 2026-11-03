@extends('layouts.app')

@section('content')
<div class="space-y-4 sm:space-y-6 pb-12">
    <!-- Header Banner Persis Halaman Manajemen Shift & Jadwal -->
    <div class="relative bg-[#11763e] rounded-2xl p-4 sm:p-8 overflow-hidden shadow-lg">
        <div class="absolute -top-32 -right-20 w-[500px] h-[500px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute -bottom-48 left-1/4 w-[480px] h-[480px] rounded-full bg-black/5 pointer-events-none"></div>

        <div class="relative z-10 mb-2.5 sm:mb-4">
            <span class="bg-black/20 text-emerald-50 px-3 py-1 sm:px-4 sm:py-1.5 rounded-full text-[10px] sm:text-[11px] font-semibold tracking-wide inline-flex items-center">
                <span class="hidden sm:inline">Administrasi HRD &bull; Pengaturan Jam Operasional & Shift</span>
                <span class="sm:hidden">Administrasi HRD &bull; Jam Operasional & Shift</span>
            </span>
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 sm:gap-6 w-full">
            <div class="max-w-2xl">
                <h1 class="text-xl sm:text-3xl font-extrabold text-white mb-1.5 sm:mb-2 tracking-tight">Manajemen Shift & Jadwal</h1>
                <p class="text-emerald-50/90 text-xs sm:text-sm leading-relaxed mb-3 sm:mb-4">
                    Kelola master shift, toleransi keterlambatan khusus per shift, dukungan shift malam lintas hari, dan penugasan jadwal kerja pegawai.
                </p>
                <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5 sm:gap-4 text-[11px] sm:text-xs text-emerald-100 font-medium">
                    <div class="flex items-center space-x-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-300 shrink-0"></span>
                        <span class="hidden sm:inline">{{ $totalShifts ?? 0 }} Master Shift Aktif</span>
                        <span class="sm:hidden">{{ $totalShifts ?? 0 }} Shift Aktif</span>
                    </div>
                    <div class="flex items-center space-x-1.5">
                        <span class="w-2 h-2 rounded-full bg-amber-300 shrink-0"></span>
                        <span class="hidden sm:inline">{{ $nightShiftCount ?? 0 }} Shift Lintas Hari</span>
                        <span class="sm:hidden">{{ $nightShiftCount ?? 0 }} Shift Malam</span>
                    </div>
                    <div class="flex items-center space-x-1.5">
                        <span class="w-2 h-2 rounded-full bg-blue-300 shrink-0"></span>
                        <span class="hidden sm:inline">{{ $totalSchedulesThisMonth ?? 0 }} Jadwal Terplot Bulan Ini</span>
                        <span class="sm:hidden">{{ $totalSchedulesThisMonth ?? 0 }} Terplot Bulan Ini</span>
                    </div>
                </div>
            </div>

            <!-- Right: Action Buttons (Banner) -->
            <div class="shrink-0 flex items-center gap-2.5 sm:gap-3 w-full lg:w-auto">
                <a href="{{ route('hrd.shift.index') }}" class="flex-1 lg:flex-initial flex items-center justify-center space-x-2 bg-white text-emerald-950 hover:bg-emerald-50 px-4 py-2.5 rounded-xl text-xs sm:text-[13px] font-bold shadow-sm hover:shadow transition-all cursor-pointer whitespace-nowrap active:scale-95">
                    <svg class="w-4 h-4 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Tambah Shift</span>
                </a>

                <a href="{{ route('hrd.shift.export-excel', request()->all()) }}" class="flex-1 lg:flex-initial flex items-center justify-center space-x-2 bg-black/20 hover:bg-black/30 text-white border border-white/20 px-4 py-2.5 rounded-xl text-xs sm:text-[13px] font-bold transition-all cursor-pointer whitespace-nowrap active:scale-95">
                    <svg class="w-4 h-4 text-emerald-200 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    <span>Export Excel</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 sm:py-3.5 rounded-xl text-xs font-semibold flex items-center space-x-3 shadow-sm">
            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-xl text-xs space-y-1 shadow-sm">
            <div class="font-bold">Periksa input Anda:</div>
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- TAB NAVIGATOR & TOMBOL AKSI JADWAL -->
    <div class="flex flex-wrap items-center gap-2.5 sm:border-b sm:border-slate-200 sm:pb-3">
        <!-- 1. Tab Jadwal Kerja & Master Shift -->
        <a href="{{ route('hrd.shift.index', ['tab' => 'jadwal']) }}"
           class="group inline-flex items-center space-x-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all duration-200 transform hover:-translate-y-0.5 hover:shadow-md active:translate-y-0 active:scale-95 whitespace-nowrap bg-white hover:bg-[#11763e] text-slate-700 hover:text-white border border-slate-200 hover:border-[#11763e] active:bg-[#0d5c30]">
            <svg class="w-4 h-4 shrink-0 transition-transform group-hover:scale-110 duration-200 text-emerald-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            <span>Jadwal Kerja & Master Shift</span>
        </a>

        <!-- 2. Tab Tukar Shift Pegawai -->
        <a href="{{ route('hrd.shift.index', ['tab' => 'tukar_shift']) }}"
           class="group inline-flex items-center space-x-2 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all duration-200 transform hover:-translate-y-0.5 hover:shadow-md active:translate-y-0 active:scale-95 whitespace-nowrap bg-white hover:bg-[#11763e] text-slate-700 hover:text-white border border-slate-200 hover:border-[#11763e] active:bg-[#0d5c30]">
            <svg class="w-4 h-4 shrink-0 transition-transform group-hover:rotate-180 duration-300 text-emerald-600 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
            <span>Tukar Shift Pegawai</span>
            @if(($pendingHrdSwapCount ?? 0) > 0)
                <span class="bg-rose-500 text-white text-[10px] font-extrabold px-1.5 py-0.5 rounded-full animate-pulse ml-1 shrink-0">
                    {{ $pendingHrdSwapCount }}
                </span>
            @endif
        </a>

        <!-- 3. Tombol Buat Jadwal Otomatis (Normal: Putih) -->
        <a href="{{ route('hrd.shift.auto-generate.page') }}" 
           class="group inline-flex items-center space-x-2 bg-white hover:bg-[#11763e] text-slate-700 hover:text-white border border-slate-200 hover:border-[#11763e] active:bg-[#0d5c30] px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold shadow-xs hover:shadow-md transition-all duration-200 transform hover:-translate-y-0.5 active:translate-y-0 active:scale-95 cursor-pointer whitespace-nowrap">
            <svg class="w-4 h-4 text-emerald-600 group-hover:text-white shrink-0 transition-transform group-hover:scale-125 duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
            </svg>
            <span>Buat Jadwal Otomatis</span>
        </a>

        <!-- 4. Tombol Atur Jadwal Pegawai (Sedang Aktif: Hijau Emerald) -->
        <a href="{{ route('hrd.shift.assign.page') }}" 
           class="group inline-flex items-center space-x-2 bg-[#11763e] text-white shadow-xs px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all duration-200 transform hover:-translate-y-0.5 hover:shadow-md active:translate-y-0 active:scale-95 whitespace-nowrap">
            <svg class="w-4 h-4 text-emerald-200 shrink-0 transition-transform group-hover:scale-125 duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            <span>Atur Jadwal Pegawai</span>
        </a>
    </div>

    <!-- Main Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <!-- Sub Header -->
        <div class="p-5 sm:p-6 border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-800">Tugaskan Jadwal Shift Pegawai</h2>
                    <p class="text-xs text-slate-500">Tentukan penugasan shift secara fleksibel untuk rentang tanggal tertentu bagi satu atau beberapa pegawai.</p>
                </div>
            </div>
            <a href="{{ route('hrd.shift.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-800 transition-colors">
                ✕ Tutup
            </a>
        </div>

        <form action="{{ route('hrd.shift.assign') }}" method="POST" class="p-6 sm:p-8 space-y-6">
            @csrf

            <!-- Pilih Shift -->
            <div>
                <label class="block text-xs sm:text-sm font-bold text-slate-800 mb-1.5">Pilih Shift Kerja <span class="text-rose-500">*</span></label>
                <select name="shift_id" required class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-xs sm:text-sm text-slate-800 font-semibold focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer">
                    <option value="">-- Pilih Shift Kerja --</option>
                    @foreach($shifts as $s)
                        <option value="{{ $s->id }}">
                            {{ $s->nama_shift }} ({{ substr($s->jam_masuk,0,5) }} - {{ substr($s->jam_pulang,0,5) }} WIB{{ $s->lintas_hari ? ' • Lintas Hari' : '' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Rentang Tanggal -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs sm:text-sm font-bold text-slate-800 mb-1.5">Tanggal Mulai <span class="text-rose-500">*</span></label>
                    <input type="date" name="start_date" required value="{{ date('Y-m-d') }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-xs sm:text-sm text-slate-800 font-medium focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer">
                </div>
                <div>
                    <label class="block text-xs sm:text-sm font-bold text-slate-800 mb-1.5">Tanggal Selesai <span class="text-rose-500">*</span></label>
                    <input type="date" name="end_date" required value="{{ date('Y-m-d') }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-xs sm:text-sm text-slate-800 font-medium focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer">
                </div>
            </div>

            <!-- Checkbox Skip Weekend -->
            <div class="flex items-center space-x-3 bg-slate-50 p-4 rounded-xl border border-slate-200">
                <input type="checkbox" name="skip_weekends" id="skip_weekends" value="1" checked class="rounded text-emerald-600 focus:ring-emerald-500 h-4.5 w-4.5 cursor-pointer">
                <label for="skip_weekends" class="text-xs sm:text-sm text-slate-800 font-medium cursor-pointer">
                    Lewati Akhir Pekan (Jangan plot shift pada hari Sabtu & Minggu)
                </label>
            </div>

            <!-- Pilih Pegawai -->
            <div class="pt-2 border-t border-slate-200">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 mb-3">
                    <div class="flex items-center gap-2.5">
                        <label class="text-xs sm:text-sm font-bold text-slate-800">Pilih Pegawai <span class="text-rose-500">*</span></label>
                        <span id="selectedEmpBadge" class="bg-emerald-100 text-emerald-800 text-xs font-bold px-2.5 py-0.5 rounded-full border border-emerald-300">
                            0 Terpilih
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="selectAllEmployees(true)" class="text-xs font-bold text-emerald-800 hover:text-emerald-900 bg-emerald-100 hover:bg-emerald-200 px-3.5 py-1.5 rounded-lg transition-colors cursor-pointer">
                            Pilih Semua
                        </button>
                        <button type="button" onclick="selectAllEmployees(false)" class="text-xs font-semibold text-slate-600 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 px-3.5 py-1.5 rounded-lg transition-colors cursor-pointer">
                            Reset
                        </button>
                    </div>
                </div>

                <!-- Toolbar Pencarian & Filter Divisi -->
                <div class="flex flex-col sm:flex-row gap-2.5 mb-3">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" id="searchEmpInput" onkeyup="filterEmployeeList()" placeholder="Ketik nama karyawan atau divisi untuk mencari..." class="w-full bg-slate-50 border border-slate-300 rounded-xl pl-9.5 pr-4 py-2.5 text-xs sm:text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                    </div>
                    @php
                        $deptList = $employees->pluck('department')->unique()->filter()->values();
                    @endphp
                    @if($deptList->count() > 0)
                        <div class="flex items-center gap-2 shrink-0">
                            <select id="filterDeptSelect" onchange="filterEmployeeList()" class="bg-slate-50 border border-slate-300 text-slate-800 text-xs sm:text-sm rounded-xl px-3 py-2.5 font-medium focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 max-w-[160px] truncate cursor-pointer">
                                <option value="">Semua Divisi</option>
                                @foreach($deptList as $dept)
                                    <option value="{{ strtolower($dept) }}">{{ $dept }}</option>
                                @endforeach
                            </select>
                            <button type="button" onclick="selectFilteredDepartment()" title="Pilih Semua di Divisi Ini" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3.5 py-2.5 rounded-xl transition-colors cursor-pointer whitespace-nowrap shadow-xs">
                                + Divisi
                            </button>
                        </div>
                    @endif
                </div>

                <!-- Grid Daftar Pegawai Interaktif Server-Side -->
                <div id="empListContainer" class="hidden max-h-80 overflow-y-auto border border-slate-200 rounded-2xl p-3 bg-slate-50/70 grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <!-- Data Karyawan Dirender Secara Dinamis Server-Side Sesuai Ketikan Pencarian / Filter -->
                </div>
                <div id="empLoadingIndicator" class="hidden text-center py-6 text-xs text-emerald-700 bg-emerald-50/50 rounded-xl border border-emerald-100">
                    <svg class="animate-spin h-5 w-5 mx-auto mb-1 text-emerald-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                    Mencari data pegawai...
                </div>
                <div id="noEmpMatchNotice" class="hidden text-center py-4 text-xs text-slate-400 bg-slate-50 border border-dashed border-slate-200 rounded-xl mt-1">
                    Tidak ada pegawai yang cocok dengan pencarian.
                </div>
                <div id="empEmptySearchHint" class="text-center py-8 text-xs text-slate-400 bg-slate-50/70 border border-dashed border-slate-200 rounded-2xl">
                    <svg class="w-7 h-7 mx-auto mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    Ketik nama karyawan pada kotak pencarian atau pilih divisi untuk memunculkan daftar pegawai.
                </div>
            </div>

            <div class="pt-6 border-t border-slate-200 flex items-center justify-end space-x-3">
                <a href="{{ route('hrd.shift.index') }}" class="px-5 py-2.5 text-xs sm:text-sm font-semibold text-slate-600 hover:text-slate-800 hover:bg-slate-100 rounded-xl transition-colors">
                    Batal
                </a>
                <button type="submit" onclick="return validateAssignForm()" class="px-6 py-2.5 bg-[#11763e] hover:bg-[#0a4520] text-white text-xs sm:text-sm font-bold rounded-xl shadow-md transition-all cursor-pointer">
                    Tugaskan Sekarang
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // State penyimpanan ID pegawai yang telah dicentang (agar tidak hilang saat berganti pencarian)
    const selectedAssignEmployeeMap = new Map();
    let assignSearchDebounceTimer = null;

    function filterEmployeeList() {
        clearTimeout(assignSearchDebounceTimer);
        assignSearchDebounceTimer = setTimeout(() => {
            fetchAssignEmployeesServerSide();
        }, 300);
    }

    function fetchAssignEmployeesServerSide() {
        const searchVal = (document.getElementById('searchEmpInput')?.value || '').trim();
        const deptVal = (document.getElementById('filterDeptSelect')?.value || '').trim();
        const container = document.getElementById('empListContainer');
        const emptyHint = document.getElementById('empEmptySearchHint');
        const notice = document.getElementById('noEmpMatchNotice');
        const loader = document.getElementById('empLoadingIndicator');

        // Jika tidak ada kata kunci pencarian dan divisi tidak dipilih, sembunyikan daftar
        if (!searchVal && !deptVal) {
            container.classList.add('hidden');
            container.innerHTML = '';
            if (emptyHint) emptyHint.classList.remove('hidden');
            if (notice) notice.classList.add('hidden');
            if (loader) loader.classList.add('hidden');
            return;
        }

        if (emptyHint) emptyHint.classList.add('hidden');
        if (notice) notice.classList.add('hidden');
        if (loader) loader.classList.remove('hidden');

        const params = new URLSearchParams({
            q: searchVal,
            dept: deptVal
        });

        fetch(`{{ route('hrd.shift.search-employees') }}?${params.toString()}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(res => {
            if (loader) loader.classList.add('hidden');

            if (!res.success || !res.data || res.data.length === 0) {
                container.classList.add('hidden');
                container.innerHTML = '';
                if (notice) notice.classList.remove('hidden');
                return;
            }

            container.classList.remove('hidden');
            if (notice) notice.classList.add('hidden');

            let html = '';
            res.data.forEach(emp => {
                const isChecked = selectedAssignEmployeeMap.has(String(emp.id)) ? 'checked' : '';
                const initials = emp.full_name
                    .split(' ')
                    .map(w => w.charAt(0).toUpperCase())
                    .slice(0, 2)
                    .join('') || 'P';

                html += `
                    <label class="emp-item-card flex items-center space-x-3 p-3 bg-white hover:bg-emerald-50/70 rounded-xl border border-slate-200/90 hover:border-emerald-400 transition-all cursor-pointer shadow-2xs select-none"
                           data-id="${emp.id}"
                           data-dept="${(emp.department || '').toLowerCase()}">
                        <input type="checkbox" 
                               name="employee_ids[]" 
                               value="${emp.id}" 
                               ${isChecked}
                               onchange="handleAssignEmpCheckbox(this, '${escapeHtml(emp.full_name)}', '${escapeHtml(emp.employee_code || '')}', '${escapeHtml(emp.department || '')}')" 
                               class="emp-checkbox rounded text-emerald-600 focus:ring-emerald-500 h-4.5 w-4.5 shrink-0 cursor-pointer">
                        <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs shrink-0 shadow-2xs">
                            ${initials}
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="font-bold text-slate-800 text-sm truncate leading-snug">${escapeHtml(emp.full_name)}</div>
                            <div class="text-xs text-slate-500 truncate leading-tight mt-0.5">
                                ${escapeHtml(emp.employee_code || '-')} &bull; <span class="text-slate-700 font-semibold">${escapeHtml(emp.department || 'Umum')}</span>
                            </div>
                        </div>
                    </label>
                `;
            });

            container.innerHTML = html;
        })
        .catch(err => {
            console.error(err);
            if (loader) loader.classList.add('hidden');
        });
    }

    function escapeHtml(str) {
        return String(str).replace(/[&<>"']/g, function(m) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[m];
        });
    }

    function handleAssignEmpCheckbox(cb, name, code, dept) {
        if (cb.checked) {
            selectedAssignEmployeeMap.set(String(cb.value), { id: cb.value, name, code, dept });
        } else {
            selectedAssignEmployeeMap.delete(String(cb.value));
        }
        updateSelectedCount();
    }

    function selectAllEmployees(status) {
        const cbs = document.querySelectorAll('.emp-checkbox');
        cbs.forEach(cb => {
            cb.checked = status;
            const parent = cb.closest('.emp-item-card');
            const empId = String(cb.value);
            if (status) {
                const name = parent.querySelector('.font-bold')?.innerText || '';
                selectedAssignEmployeeMap.set(empId, { id: empId, name });
            } else {
                selectedAssignEmployeeMap.delete(empId);
            }
        });
        if (!status) {
            selectedAssignEmployeeMap.clear();
        }
        updateSelectedCount();
    }

    function selectFilteredDepartment() {
        const selectElem = document.getElementById('filterDeptSelect');
        const deptVal = (selectElem?.value || '').trim();
        const deptText = selectElem && selectElem.selectedIndex >= 0 ? selectElem.options[selectElem.selectedIndex].text : '';

        if (!deptVal) {
            selectAllEmployees(true);
            return;
        }

        fetch(`{{ route('hrd.shift.search-employees') }}?dept=${encodeURIComponent(deptVal)}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(res => {
            if (res.success && res.data) {
                res.data.forEach(emp => {
                    selectedAssignEmployeeMap.set(String(emp.id), emp);
                });
                fetchAssignEmployeesServerSide();
                updateSelectedCount();

                Swal.fire({
                    title: 'Divisi ' + deptText + ' Terpilih!',
                    text: `${res.data.length} pegawai dari divisi ${deptText} berhasil dicentang.`,
                    icon: 'success',
                    timer: 1500,
                    showConfirmButton: false,
                    customClass: { popup: 'rounded-2xl' }
                });
            }
        });
    }

    function updateSelectedCount() {
        const badge = document.getElementById('selectedEmpBadge');
        const count = selectedAssignEmployeeMap.size;
        if (badge) {
            badge.innerText = count + ' Terpilih';
            if (count > 0) {
                badge.className = 'bg-emerald-100 text-emerald-800 text-[11px] font-bold px-2.5 py-0.5 rounded-full border border-emerald-300';
            } else {
                badge.className = 'bg-slate-100 text-slate-500 text-[11px] font-medium px-2.5 py-0.5 rounded-full border border-slate-200';
            }
        }
    }

    function validateAssignForm() {
        const form = document.querySelector('form[action="{{ route('hrd.shift.assign') }}"]');
        document.querySelectorAll('.server-selected-hidden-assign-emp').forEach(el => el.remove());

        if (selectedAssignEmployeeMap.size === 0) {
            Swal.fire({
                title: 'Pilih Pegawai',
                text: 'Harap cari dan pilih minimal 1 pegawai untuk ditugaskan jadwal shift.',
                icon: 'warning',
                confirmButtonColor: '#11763e',
                confirmButtonText: 'Mengerti',
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton: 'rounded-xl font-bold px-5 py-2.5 text-xs'
                }
            });
            return false;
        }

        selectedAssignEmployeeMap.forEach((emp, id) => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'employee_ids[]';
            input.value = id;
            input.className = 'server-selected-hidden-assign-emp';
            form.appendChild(input);
        });

        return true;
    }
</script>
@endsection

