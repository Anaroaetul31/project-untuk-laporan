@extends('layouts.app')

@section('content')
<div class="space-y-4 sm:space-y-6 pb-12">
    <!-- Header Banner -->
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
                        <span class="hidden sm:inline">{{ $totalShifts }} Master Shift Aktif</span>
                        <span class="sm:hidden">{{ $totalShifts }} Shift Aktif</span>
                    </div>
                    <div class="flex items-center space-x-1.5">
                        <span class="w-2 h-2 rounded-full bg-amber-300 shrink-0"></span>
                        <span class="hidden sm:inline">{{ $nightShiftCount }} Shift Lintas Hari</span>
                        <span class="sm:hidden">{{ $nightShiftCount }} Shift Malam</span>
                    </div>
                    <div class="flex items-center space-x-1.5">
                        <span class="w-2 h-2 rounded-full bg-blue-300 shrink-0"></span>
                        <span class="hidden sm:inline">{{ $totalSchedulesThisMonth }} Jadwal Terplot Bulan Ini</span>
                        <span class="sm:hidden">{{ $totalSchedulesThisMonth }} Terplot Bulan Ini</span>
                    </div>
                </div>
            </div>

            <!-- Right: Action Buttons (2x2 Balanced Grid) -->
            <div class="shrink-0 w-full lg:w-[380px]">
                <div class="grid grid-cols-2 gap-2 sm:gap-3 w-full">
                    <!-- 1. Generate Otomatis (Aksen Amber) -->
                    <button type="button" onclick="openAutoGenerateModal()" class="flex items-center justify-center space-x-1 sm:space-x-2 bg-gradient-to-r from-amber-400 to-amber-500 hover:from-amber-300 hover:to-amber-400 text-slate-900 px-2 sm:px-4 py-2 sm:py-2.5 rounded-xl text-xs sm:text-[13px] font-bold shadow-sm hover:shadow transition-all cursor-pointer">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-slate-900 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        <span class="hidden sm:inline truncate">Generate Otomatis</span>
                        <span class="sm:hidden whitespace-nowrap">Auto Generate</span>
                    </button>

                    <!-- 2. Tambah Master Shift (Aksen Putih) -->
                    <button type="button" onclick="openAddShiftModal()" class="flex items-center justify-center space-x-1 sm:space-x-2 bg-white text-emerald-950 hover:bg-emerald-50 px-2 sm:px-4 py-2 sm:py-2.5 rounded-xl text-xs sm:text-[13px] font-bold shadow-sm hover:shadow transition-all cursor-pointer">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span class="whitespace-nowrap">Tambah Shift</span>
                    </button>

                    <!-- 3. Tugaskan Jadwal (Aksen Hijau Gelap) -->
                    <button type="button" onclick="openAssignModal()" class="flex items-center justify-center space-x-1 sm:space-x-2 bg-emerald-800/90 hover:bg-emerald-900 text-white border border-white/20 px-2 sm:px-4 py-2 sm:py-2.5 rounded-xl text-xs sm:text-[13px] font-bold shadow-sm transition-all cursor-pointer">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-emerald-200 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span class="hidden sm:inline truncate">Tugaskan Jadwal</span>
                        <span class="sm:hidden whitespace-nowrap">Plot Jadwal</span>
                    </button>

                    <!-- 4. Export Excel (Aksen Kaca Elegan) -->
                    <a href="{{ route('hrd.shift.export-excel', request()->all()) }}" class="flex items-center justify-center space-x-1 sm:space-x-2 bg-black/20 hover:bg-black/30 text-white border border-white/20 px-2 sm:px-4 py-2 sm:py-2.5 rounded-xl text-xs sm:text-[13px] font-bold transition-all cursor-pointer">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-emerald-200 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        <span class="whitespace-nowrap">Export Excel</span>
                    </a>
                </div>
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

    <!-- TAB NAVIGATOR (Responsive on mobile, unchanged on desktop) -->
    <div class="grid grid-cols-2 gap-2 sm:flex sm:items-center sm:space-x-2 sm:border-b sm:border-slate-200 sm:pb-3">
        <a href="{{ route('hrd.shift.index', array_merge(request()->except('page', 'swap_page'), ['tab' => 'jadwal'])) }}"
           class="inline-flex items-center justify-center space-x-1.5 sm:space-x-2 px-2.5 sm:px-4 py-2 sm:py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all text-center {{ ($activeTab ?? 'jadwal') === 'jadwal' ? 'bg-[#11763e] text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            <span class="hidden sm:inline">Plotting Jadwal & Master Shift</span>
            <span class="sm:hidden">Jadwal & Shift</span>
        </a>
        <a href="{{ route('hrd.shift.index', array_merge(request()->except('page', 'swap_page'), ['tab' => 'tukar_shift'])) }}"
           class="inline-flex items-center justify-center space-x-1.5 sm:space-x-2 px-2.5 sm:px-4 py-2 sm:py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all text-center {{ ($activeTab ?? 'jadwal') === 'tukar_shift' ? 'bg-[#11763e] text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
            <span class="hidden sm:inline">Persetujuan Tukar Shift</span>
            <span class="sm:hidden">Tukar Shift</span>
            @if(($pendingHrdSwapCount ?? 0) > 0)
                <span class="bg-rose-500 text-white text-[10px] font-extrabold px-1.5 sm:px-2 py-0.5 rounded-full animate-pulse ml-1 shrink-0">
                    {{ $pendingHrdSwapCount }}
                </span>
            @endif
        </a>
    </div>

    @if(($activeTab ?? 'jadwal') === 'jadwal')
    <!-- SECTION 1: MASTER DATA SHIFT -->
    <div class="bg-white rounded-2xl p-4 sm:p-5 md:p-6 border border-slate-200 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4 mb-4 sm:mb-5">
            <div class="flex items-start sm:items-center justify-between sm:justify-start gap-2.5 w-full sm:w-auto">
                <div class="flex items-start sm:items-center space-x-2.5 sm:space-x-3 min-w-0">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-sm shrink-0 mt-0.5 sm:mt-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="min-w-0">
                        <h2 class="text-sm sm:text-lg font-bold text-slate-800 truncate">Master Data Shift Kerja</h2>
                        <p class="text-[11px] sm:text-xs text-slate-500 line-clamp-1 sm:line-clamp-none">Konfigurasi jam masuk, jam pulang, toleransi keterlambatan, dan penanda lintas hari.</p>
                    </div>
                </div>
                <!-- Tombol Mobile: + Shift Baru di sebelah kanan header agar rapi -->
                <button type="button" onclick="openAddShiftModal()" class="sm:hidden text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-2.5 py-1.5 rounded-lg transition-colors cursor-pointer shrink-0 whitespace-nowrap">
                    + Shift Baru
                </button>
            </div>
            <!-- Tombol Desktop: + Shift Baru -->
            <button type="button" onclick="openAddShiftModal()" class="hidden sm:inline-flex text-xs font-semibold text-emerald-700 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 px-3.5 py-1.5 rounded-lg transition-colors cursor-pointer items-center justify-center space-x-1 shrink-0 whitespace-nowrap">
                <span>+ Shift Baru</span>
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            @forelse($shifts as $shift)
                <div class="border border-slate-200 rounded-xl p-3.5 sm:p-4 bg-slate-50/50 hover:bg-white hover:border-slate-300 transition-all flex flex-col justify-between group shadow-xs">
                    <div>
                        <div class="flex items-center justify-between mb-2 sm:mb-2.5">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-bold text-white shadow-xs" style="background-color: {{ $shift->warna }}">
                                {{ $shift->kode_shift ?? 'SHIFT' }}
                            </span>
                            @if($shift->lintas_hari)
                                <span class="bg-indigo-50 text-indigo-700 border border-indigo-200 text-[10px] font-bold px-2 py-0.5 rounded-md flex items-center gap-1" title="Shift Melewati Tengah Malam (+1 Hari)">
                                    <svg class="w-3 h-3 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                                    <span>Lintas Hari</span>
                                </span>
                            @else
                                <span class="text-slate-400 text-[10px] font-medium">Hari Sama</span>
                            @endif
                        </div>

                        <div class="flex items-baseline justify-between sm:block mb-1 sm:mb-2">
                            <h3 class="text-sm font-bold text-slate-800 group-hover:text-emerald-700 transition-colors">{{ $shift->nama_shift }}</h3>
                            <div class="text-base sm:text-lg font-black text-slate-900 tracking-tight">
                                {{ substr($shift->jam_masuk, 0, 5) }} - {{ substr($shift->jam_pulang, 0, 5) }}
                                <span class="text-[11px] sm:text-xs font-semibold text-slate-500">WIB</span>
                            </div>
                        </div>

                        <div class="space-y-1 sm:space-y-1.5 text-xs text-slate-600 bg-white p-2.5 rounded-lg border border-slate-100 mb-2.5 sm:mb-3">
                            <div class="flex items-center justify-between text-[11px]">
                                <span class="text-slate-400">Toleransi Masuk:</span>
                                <span class="font-bold text-emerald-700">{{ $shift->toleransi_menit }} Menit</span>
                            </div>
                            <div class="flex items-center justify-between text-[11px]">
                                <span class="text-slate-400">Batas Tepat Waktu:</span>
                                <span class="font-semibold text-slate-700">{{ $shift->batas_masuk }} WIB</span>
                            </div>
                            @if($shift->keterangan)
                                <p class="text-[11px] text-slate-500 italic pt-1 border-t border-slate-100 truncate">{{ $shift->keterangan }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center space-x-2 pt-2 border-t border-slate-200/80">
                        <button type="button" onclick="openEditShiftModal({{ json_encode($shift) }})" class="flex-1 bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 hover:text-slate-900 py-1.5 rounded-lg text-xs font-semibold transition-colors cursor-pointer">
                            Edit
                        </button>
                        <form id="form-delete-shift-{{ $shift->id }}" action="{{ route('hrd.shift.destroy', $shift->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="button" onclick="confirmDeleteShift('{{ $shift->id }}', '{{ addslashes($shift->nama_shift) }}')" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors cursor-pointer" title="Hapus Shift">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-8 text-center text-slate-400 text-xs">
                    Belum ada master shift. Klik tombol "Tambah Shift" untuk membuat.
                </div>
            @endforelse
        </div>
    </div>

    <!-- SECTION 2: PENUGASAN JADWAL PEGAWAI (ROSTER / PLOTTING) -->
    <div class="bg-white rounded-2xl p-4 sm:p-5 md:p-6 border border-slate-200 shadow-sm overflow-hidden">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3 sm:gap-4 mb-5">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-slate-800">Daftar Plotting Jadwal Pegawai</h2>
                <p class="text-xs text-slate-500">Jadwal penugasan shift per hari untuk masing-masing karyawan.</p>
            </div>

            <!-- Filter Controls (Responsive for mobile, unchanged on desktop md:) -->
            <form action="{{ route('hrd.shift.index') }}" method="GET" class="flex flex-col sm:flex-row sm:flex-wrap md:flex-nowrap items-stretch sm:items-center gap-2 w-full md:w-auto" id="filterForm">

                <!-- Filter Rentang Tanggal (Responsive on mobile, identical on md: desktop) -->
                <div class="flex items-center justify-between sm:justify-start bg-slate-50 border border-slate-200 rounded-xl overflow-hidden divide-x divide-slate-200 w-full sm:w-auto">
                    <div class="flex items-center gap-1.5 px-2 py-2 flex-1 sm:flex-initial min-w-0">
                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0 hidden xs:inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <input type="date" name="date_from" id="dateFrom"
                               value="{{ $selectedDateFrom }}"
                               class="bg-transparent border-0 text-slate-700 text-[11px] sm:text-xs font-medium focus:ring-0 focus:outline-none p-0 cursor-pointer w-full sm:w-[110px] min-w-0">
                    </div>
                    <div class="flex items-center gap-1.5 px-2 py-2 flex-1 sm:flex-initial min-w-0">
                        <span class="text-slate-400 text-[11px] sm:text-xs shrink-0">s/d</span>
                        <input type="date" name="date_to" id="dateTo"
                               value="{{ $selectedDateTo }}"
                               class="bg-transparent border-0 text-slate-700 text-[11px] sm:text-xs font-medium focus:ring-0 focus:outline-none p-0 cursor-pointer w-full sm:w-[110px] min-w-0">
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:flex sm:items-center gap-2 w-full sm:w-auto">
                    <!-- Filter Pegawai -->
                    <select name="employee_id" onchange="this.form.submit()" class="w-full sm:w-auto bg-slate-50 border border-slate-200 text-slate-700 text-xs rounded-xl px-2.5 sm:px-3 py-2 font-medium focus:ring-1 focus:ring-emerald-500 sm:max-w-[160px] truncate">
                        <option value="">Semua Pegawai</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}" {{ $selectedEmployeeId == $emp->id ? 'selected' : '' }}>{{ $emp->full_name }}</option>
                        @endforeach
                    </select>

                    <!-- Filter Shift -->
                    <select name="shift_id" onchange="this.form.submit()" class="w-full sm:w-auto bg-slate-50 border border-slate-200 text-slate-700 text-xs rounded-xl px-2.5 sm:px-3 py-2 font-medium focus:ring-1 focus:ring-emerald-500">
                        <option value="">Semua Shift</option>
                        @foreach($shifts as $s)
                            <option value="{{ $s->id }}" {{ $selectedShiftId == $s->id ? 'selected' : '' }}>{{ $s->nama_shift }}</option>
                        @endforeach
                    </select>
                </div>

                <noscript><button type="submit" class="bg-emerald-600 text-white text-xs px-3 py-2 rounded-xl">Filter</button></noscript>
            </form>

            <script>
                // Auto-submit saat tanggal berubah; pastikan date_to >= date_from
                document.getElementById('dateFrom').addEventListener('change', function () {
                    if (this.value > document.getElementById('dateTo').value) {
                        document.getElementById('dateTo').value = this.value;
                    }
                    document.getElementById('filterForm').submit();
                });
                document.getElementById('dateTo').addEventListener('change', function () {
                    if (this.value < document.getElementById('dateFrom').value) {
                        document.getElementById('dateFrom').value = this.value;
                    }
                    document.getElementById('filterForm').submit();
                });
            </script>
        </div>

        <!-- Table Plotting -->
        <div class="overflow-x-auto rounded-xl border border-slate-200">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-700 font-bold uppercase text-[10px] tracking-wider">
                    <tr>
                        <th class="px-4 py-3.5">Tanggal</th>
                        <th class="px-4 py-3.5">Pegawai</th>
                        <th class="px-4 py-3.5">Shift Terpasang</th>
                        <th class="px-4 py-3.5">Jam Masuk - Pulang</th>
                        <th class="px-4 py-3.5">Toleransi</th>
                        <th class="px-4 py-3.5">Tipe Shift</th>
                        <th class="px-4 py-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($schedules as $item)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-4 py-3 whitespace-nowrap font-semibold text-slate-800">
                                <div>{{ \Carbon\Carbon::parse($item->date)->locale('id')->translatedFormat('l') }}</div>
                                <div class="text-[11px] text-slate-400 font-normal">{{ \Carbon\Carbon::parse($item->date)->format('d M Y') }}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="font-bold text-slate-800">{{ $item->employee->full_name ?? '-' }}</div>
                                <div class="text-[10px] text-slate-400">{{ $item->employee->employee_code ?? '' }} &bull; {{ $item->employee->department ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @php
                                    $warnaShift = $item->shift->warna ?? '#10b981';
                                @endphp
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[11px] font-bold text-white shadow-2xs" style="background-color: {{ $warnaShift }}">
                                    <span>{{ $item->shift_name ?? ($item->shift->nama_shift ?? 'Reguler') }}</span>
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap font-medium text-slate-700">
                                @if($item->start_time && $item->end_time)
                                    <span class="font-mono">{{ substr($item->start_time, 0, 5) }} - {{ substr($item->end_time, 0, 5) }}</span> WIB
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded text-[10px] font-bold">
                                    {{ $item->toleransi_menit ?? ($item->shift->toleransi_menit ?? 15) }} mnt
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if($item->lintas_hari || ($item->shift && $item->shift->lintas_hari))
                                    <span class="bg-indigo-50 text-indigo-700 text-[10px] font-bold px-2 py-0.5 rounded border border-indigo-200">
                                        Lintas Hari (+1)
                                    </span>
                                @else
                                    <span class="text-slate-400 text-[10px]">Normal</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                <form id="form-delete-schedule-{{ $item->id }}" action="{{ route('hrd.shift.schedule.destroy', $item->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDeleteSchedule('{{ $item->id }}')" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors cursor-pointer" title="Hapus Jadwal">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-slate-400 text-xs">
                                Tidak ada penugasan shift untuk filter yang dipilih. Silakan klik tombol "Tugaskan Jadwal".
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($schedules->hasPages())
            <div class="mt-4">
                {{ $schedules->links() }}
            </div>
        @endif
    </div>
    @else
    <!-- SECTION 3: PERSETUJUAN TUKAR SHIFT (HRD REVIEW) -->
    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200 shadow-sm space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-700 flex items-center justify-center font-bold text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                </div>
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-800">Daftar Persetujuan Tukar Shift Karyawan</h2>
                    <p class="text-xs text-slate-500">Pengajuan tukar shift antar karyawan yang telah disepakati kedua belah pihak dan menunggu otorisasi akhir HRD.</p>
                </div>
            </div>
            @if(($pendingHrdSwapCount ?? 0) > 0)
                <span class="bg-amber-100 text-amber-800 text-xs font-bold px-3 py-1.5 rounded-xl border border-amber-300 self-start sm:self-auto flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
                    <span>{{ $pendingHrdSwapCount }} Menunggu Otorisasi HRD</span>
                </span>
            @endif
        </div>

        <div class="overflow-x-auto rounded-xl border border-slate-200">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-700 font-bold uppercase text-[10px] tracking-wider">
                    <tr>
                        <th class="px-4 py-3.5">Kode & Tanggal</th>
                        <th class="px-4 py-3.5">Pemohon (Pengaju)</th>
                        <th class="px-4 py-3.5">Rekan Ditukar</th>
                        <th class="px-4 py-3.5">Alasan Pertukaran</th>
                        <th class="px-4 py-3.5 text-center">Respon Rekan</th>
                        <th class="px-4 py-3.5 text-center">Status HRD</th>
                        <th class="px-4 py-3.5 text-center">Aksi HRD</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($shiftSwaps as $swap)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="font-bold text-slate-800 font-mono">{{ $swap->kode_pengajuan }}</div>
                                <div class="text-[10px] text-slate-400">{{ $swap->created_at->format('d/m/Y H:i') }}</div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="font-bold text-slate-800">{{ $swap->pengaju->full_name ?? '-' }}</div>
                                <div class="text-[10px] text-slate-400">{{ $swap->pengaju->department ?? '-' }}</div>
                                <div class="mt-1">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold text-white shadow-2xs" style="background-color: {{ $swap->pengajuShift->warna ?? '#10b981' }}">
                                        {{ \Carbon\Carbon::parse($swap->pengaju_tanggal)->format('d M') }} &bull; {{ $swap->pengajuShift->nama_shift ?? 'Shift' }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="font-bold text-slate-800">{{ $swap->rekan->full_name ?? '-' }}</div>
                                <div class="text-[10px] text-slate-400">{{ $swap->rekan->department ?? '-' }}</div>
                                <div class="mt-1">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold text-white shadow-2xs" style="background-color: {{ $swap->rekanShift->warna ?? '#6366f1' }}">
                                        {{ \Carbon\Carbon::parse($swap->rekan_tanggal)->format('d M') }} &bull; {{ $swap->rekanShift->nama_shift ?? 'Shift' }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-4 py-3 max-w-xs">
                                <p class="text-xs text-slate-700 italic truncate" title="{{ $swap->alasan }}">&ldquo;{{ $swap->alasan }}&rdquo;</p>
                                @if($swap->catatan_rekan)
                                    <p class="text-[10px] text-emerald-700 mt-0.5 truncate" title="Catatan Rekan: {{ $swap->catatan_rekan }}">Rekan: {{ $swap->catatan_rekan }}</p>
                                @endif
                                @if($swap->catatan_hrd)
                                    <p class="text-[10px] text-rose-700 mt-0.5 truncate" title="Catatan HRD: {{ $swap->catatan_hrd }}">HRD: {{ $swap->catatan_hrd }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                @if($swap->status_rekan === 'disetujui')
                                    <span class="bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-bold px-2 py-0.5 rounded-full">
                                        ✓ Rekan Setuju
                                    </span>
                                @elseif($swap->status_rekan === 'ditolak')
                                    <span class="bg-rose-50 text-rose-800 border border-rose-200 text-[10px] font-bold px-2 py-0.5 rounded-full">
                                        ✕ Rekan Menolak
                                    </span>
                                @else
                                    <span class="bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-bold px-2 py-0.5 rounded-full">
                                        Menunggu Rekan
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                @if($swap->status_akhir === 'menunggu_rekan')
                                    <span class="text-amber-600 text-[10px] font-semibold">Menunggu Rekan</span>
                                @elseif($swap->status_akhir === 'menunggu_hrd')
                                    <span class="bg-blue-100 text-blue-800 border border-blue-300 text-[10px] font-bold px-2.5 py-1 rounded-full animate-pulse">
                                        Menunggu HRD
                                    </span>
                                @elseif($swap->status_akhir === 'disetujui')
                                    <span class="bg-emerald-100 text-emerald-800 border border-emerald-300 text-[10px] font-bold px-2.5 py-1 rounded-full">
                                        ✓ Disahkan HRD
                                    </span>
                                @elseif($swap->status_akhir === 'ditolak')
                                    <span class="bg-rose-100 text-rose-800 border border-rose-300 text-[10px] font-bold px-2.5 py-1 rounded-full">
                                        ✕ Ditolak HRD
                                    </span>
                                @else
                                    <span class="text-slate-400 text-[10px]">{{ ucfirst($swap->status_akhir) }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                @if($swap->status_akhir === 'menunggu_hrd')
                                    <div class="flex items-center justify-center space-x-1.5">
                                        <form id="form-hrd-approve-{{ $swap->id }}" action="{{ route('hrd.shift.swap.approve', $swap->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="button" onclick="confirmHrdApprove('{{ $swap->id }}', '{{ $swap->kode_pengajuan }}')" class="bg-[#11763e] hover:bg-[#0a4520] text-white px-3 py-1.5 rounded-lg text-xs font-bold transition-all shadow-xs cursor-pointer">
                                                Sahkan
                                            </button>
                                        </form>
                                        <form id="form-hrd-reject-{{ $swap->id }}" action="{{ route('hrd.shift.swap.reject', $swap->id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="catatan_hrd" id="catatan_hrd_{{ $swap->id }}" value="">
                                            <button type="button" onclick="confirmHrdReject('{{ $swap->id }}', '{{ $swap->kode_pengajuan }}')" class="bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 px-3 py-1.5 rounded-lg text-xs font-bold transition-all cursor-pointer">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-slate-400 text-[11px]">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-slate-400 text-xs">
                                Tidak ada data permohonan tukar shift yang perlu ditinjau.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($shiftSwaps->hasPages())
            <div class="mt-4">
                {{ $shiftSwaps->links() }}
            </div>
        @endif
    </div>
    @endif
</div>

<!-- ================= MODAL TAMBAH SHIFT ================= -->
<div id="modalAddShift" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl border border-slate-200 overflow-hidden transform transition-all animate-fade-in">
        <div class="bg-[#11763e] px-6 py-4 text-white flex items-center justify-between">
            <h3 class="font-bold text-sm sm:text-base flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>Tambah Master Shift Baru</span>
            </h3>
            <button type="button" onclick="closeAddShiftModal()" class="text-white/80 hover:text-white p-1 rounded-lg">✕</button>
        </div>

        <form action="{{ route('hrd.shift.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Shift <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_shift" required placeholder="Contoh: Shift Pagi" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:bg-white focus:ring-1 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kode Singkat</label>
                    <input type="text" name="kode_shift" placeholder="Contoh: PAGI" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:bg-white focus:ring-1 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jam Masuk <span class="text-rose-500">*</span></label>
                    <input type="time" name="jam_masuk" id="add_jam_masuk" required value="07:00" onchange="autoCheckOvernight('add')" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-slate-800 font-semibold focus:bg-white focus:ring-1 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jam Pulang <span class="text-rose-500">*</span></label>
                    <input type="time" name="jam_pulang" id="add_jam_pulang" required value="15:00" onchange="autoCheckOvernight('add')" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-slate-800 font-semibold focus:bg-white focus:ring-1 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Toleransi Terlambat (Menit)</label>
                    <input type="number" name="toleransi_menit" value="15" min="0" max="120" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:bg-white focus:ring-1 focus:ring-emerald-500">
                    <p class="text-[10px] text-slate-400 mt-1">Lewat dari waktu ini dihitung terlambat.</p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Warna Label / Badge</label>
                    <div class="flex items-center space-x-2">
                        <input type="color" name="warna" value="#10b981" class="w-10 h-9 p-0.5 bg-slate-50 border border-slate-200 rounded-lg cursor-pointer">
                        <span class="text-xs text-slate-500">Pilih warna penanda</span>
                    </div>
                </div>
            </div>

            <!-- Checkbox Lintas Hari -->
            <div class="bg-indigo-50/70 border border-indigo-200 rounded-xl p-3.5 flex items-start space-x-3">
                <input type="checkbox" name="lintas_hari" id="add_lintas_hari" value="1" class="mt-0.5 rounded text-indigo-600 focus:ring-indigo-500 h-4 w-4">
                <label for="add_lintas_hari" class="text-xs text-indigo-900 cursor-pointer">
                    <span class="font-bold block">Shift Malam (Lintas Hari / Melewati Pukul 00:00)</span>
                    <span class="text-indigo-700 text-[11px]">Centang jika jam pulang berada di hari berikutnya (contoh: Masuk 23:00, Pulang 07:00). Sistem otomatis mengenali absen pulang kemarin.</span>
                </label>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Keterangan (Opsional)</label>
                <input type="text" name="keterangan" placeholder="Contoh: Berlaku untuk tim sekuriti dan operasional" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:bg-white focus:ring-1 focus:ring-emerald-500">
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end space-x-2">
                <button type="button" onclick="closeAddShiftModal()" class="px-4 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition-colors cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-[#11763e] hover:bg-[#0a4520] text-white text-xs font-bold rounded-xl shadow-sm transition-all cursor-pointer">Simpan Shift</button>
            </div>
        </form>
    </div>
</div>

<!-- ================= MODAL EDIT SHIFT ================= -->
<div id="modalEditShift" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl border border-slate-200 overflow-hidden transform transition-all animate-fade-in">
        <div class="bg-[#11763e] px-6 py-4 text-white flex items-center justify-between">
            <h3 class="font-bold text-sm sm:text-base flex items-center gap-2">
                <svg class="w-5 h-5 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                <span>Edit Master Shift</span>
            </h3>
            <button type="button" onclick="closeEditShiftModal()" class="text-white/80 hover:text-white p-1 rounded-lg">✕</button>
        </div>

        <form id="formEditShift" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Shift <span class="text-rose-500">*</span></label>
                    <input type="text" name="nama_shift" id="edit_nama_shift" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:bg-white focus:ring-1 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kode Singkat</label>
                    <input type="text" name="kode_shift" id="edit_kode_shift" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:bg-white focus:ring-1 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jam Masuk <span class="text-rose-500">*</span></label>
                    <input type="time" name="jam_masuk" id="edit_jam_masuk" required onchange="autoCheckOvernight('edit')" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-slate-800 font-semibold focus:bg-white focus:ring-1 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jam Pulang <span class="text-rose-500">*</span></label>
                    <input type="time" name="jam_pulang" id="edit_jam_pulang" required onchange="autoCheckOvernight('edit')" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs text-slate-800 font-semibold focus:bg-white focus:ring-1 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Toleransi Terlambat (Menit)</label>
                    <input type="number" name="toleransi_menit" id="edit_toleransi_menit" min="0" max="120" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:bg-white focus:ring-1 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Warna Label</label>
                    <div class="flex items-center space-x-2">
                        <input type="color" name="warna" id="edit_warna" class="w-10 h-9 p-0.5 bg-slate-50 border border-slate-200 rounded-lg cursor-pointer">
                        <span class="text-xs text-slate-500">Ubah warna badge</span>
                    </div>
                </div>
            </div>

            <div class="bg-indigo-50/70 border border-indigo-200 rounded-xl p-3.5 flex items-start space-x-3">
                <input type="checkbox" name="lintas_hari" id="edit_lintas_hari" value="1" class="mt-0.5 rounded text-indigo-600 focus:ring-indigo-500 h-4 w-4">
                <label for="edit_lintas_hari" class="text-xs text-indigo-900 cursor-pointer">
                    <span class="font-bold block">Shift Malam (Lintas Hari / Melewati Tengah Malam)</span>
                    <span class="text-indigo-700 text-[11px]">Aktifkan jika jam pulang terjadi di hari berikutnya.</span>
                </label>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Keterangan</label>
                <input type="text" name="keterangan" id="edit_keterangan" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:bg-white focus:ring-1 focus:ring-emerald-500">
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end space-x-2">
                <button type="button" onclick="closeEditShiftModal()" class="px-4 py-2.5 text-xs font-semibold text-slate-600 hover:bg-slate-100 rounded-xl transition-colors cursor-pointer">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-[#11763e] hover:bg-[#0a4520] text-white text-xs font-bold rounded-xl shadow-sm transition-all cursor-pointer">Perbarui Shift</button>
            </div>
        </form>
    </div>
</div>

<!-- ================= MODAL PLOTTING / TUGASKAN SHIFT ================= -->
<div id="modalAssignShift" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden flex items-center justify-center p-3 sm:p-5">
    <div class="bg-white rounded-3xl w-full max-w-3xl shadow-2xl border border-slate-200 overflow-hidden transform transition-all animate-fade-in max-h-[92vh] flex flex-col">
        <div class="bg-[#11763e] px-6 sm:px-8 py-5 text-white flex items-center justify-between shrink-0 border-b border-emerald-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/30 text-white flex items-center justify-center font-bold shadow-sm shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <h3 class="font-bold text-base sm:text-lg text-white leading-tight">
                        Tugaskan Jadwal Shift Pegawai
                    </h3>
                    <p class="text-xs text-emerald-100 mt-0.5">
                        Tentukan penugasan shift secara fleksibel untuk rentang tanggal tertentu.
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeAssignModal()" class="w-8 h-8 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-emerald-200 hover:text-white flex items-center justify-center transition-all cursor-pointer text-sm font-bold">✕</button>
        </div>

        <form action="{{ route('hrd.shift.assign') }}" method="POST" class="p-6 sm:p-8 space-y-5 overflow-y-auto flex-1">
            @csrf

            <!-- Pilih Shift -->
            <div>
                <label class="block text-sm font-bold text-slate-800 mb-1.5">Pilih Shift Kerja <span class="text-rose-500">*</span></label>
                <select name="shift_id" required class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2.5 text-sm text-slate-800 font-semibold focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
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
                    <label class="block text-sm font-bold text-slate-800 mb-1.5">Tanggal Mulai <span class="text-rose-500">*</span></label>
                    <input type="date" name="start_date" required value="{{ date('Y-m-d') }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2 text-sm text-slate-800 font-medium focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                </div>
                <div>
                    <label class="block text-sm font-bold text-slate-800 mb-1.5">Tanggal Selesai <span class="text-rose-500">*</span></label>
                    <input type="date" name="end_date" required value="{{ date('Y-m-d') }}" class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-2 text-sm text-slate-800 font-medium focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                </div>
            </div>

            <!-- Checkbox Skip Weekend -->
            <div class="flex items-center space-x-3 bg-slate-50 p-3.5 rounded-xl border border-slate-200">
                <input type="checkbox" name="skip_weekends" id="skip_weekends" value="1" checked class="rounded text-emerald-600 focus:ring-emerald-500 h-4.5 w-4.5">
                <label for="skip_weekends" class="text-sm text-slate-800 font-medium cursor-pointer">
                    Lewati Akhir Pekan (Jangan plot shift pada hari Sabtu & Minggu)
                </label>
            </div>

            <!-- Pilih Pegawai -->
            <div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2.5">
                    <div class="flex items-center gap-2.5">
                        <label class="text-sm font-bold text-slate-800">Pilih Pegawai <span class="text-rose-500">*</span></label>
                        <span id="selectedEmpBadge" class="bg-emerald-100 text-emerald-800 text-xs font-bold px-2.5 py-0.5 rounded-full border border-emerald-300">
                            0 Terpilih
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="selectAllEmployees(true)" class="text-xs font-bold text-emerald-800 hover:text-emerald-900 bg-emerald-100 hover:bg-emerald-200 px-3 py-1.5 rounded-lg transition-colors cursor-pointer">
                            Pilih Semua
                        </button>
                        <button type="button" onclick="selectAllEmployees(false)" class="text-xs font-semibold text-slate-600 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 px-3 py-1.5 rounded-lg transition-colors cursor-pointer">
                            Reset
                        </button>
                    </div>
                </div>

                <!-- Toolbar Pencarian & Filter Divisi -->
                <div class="flex flex-col sm:flex-row gap-2.5 mb-2.5">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" id="searchEmpInput" onkeyup="filterEmployeeList()" placeholder="Cari nama, ID, atau divisi..." class="w-full bg-slate-50 border border-slate-300 rounded-xl pl-9.5 pr-4 py-2 text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                    </div>
                    @php
                        $deptList = $employees->pluck('department')->unique()->filter()->values();
                    @endphp
                    @if($deptList->count() > 0)
                        <div class="flex items-center gap-2 shrink-0">
                            <select id="filterDeptSelect" onchange="filterEmployeeList()" class="bg-slate-50 border border-slate-300 text-slate-800 text-sm rounded-xl px-3 py-2 font-medium focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 max-w-[150px] truncate">
                                <option value="">Semua Divisi</option>
                                @foreach($deptList as $dept)
                                    <option value="{{ strtolower($dept) }}">{{ $dept }}</option>
                                @endforeach
                            </select>
                            <button type="button" onclick="selectFilteredDepartment()" title="Pilih Semua di Divisi Ini" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-2 rounded-xl transition-colors cursor-pointer whitespace-nowrap shadow-xs">
                                + Divisi
                            </button>
                        </div>
                    @endif
                </div>

                <!-- Grid Daftar Pegawai Interaktif -->
                <div id="empListContainer" class="max-h-72 overflow-y-auto border border-slate-200 rounded-2xl p-3 bg-slate-50/70 grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    @forelse($employees as $emp)
                        @php
                            $initials = collect(explode(' ', $emp->full_name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                            $deptLower = strtolower($emp->department ?? 'umum');
                            $searchHaystack = strtolower($emp->full_name . ' ' . $emp->employee_code . ' ' . $emp->department);
                        @endphp
                        <label class="emp-item-card flex items-center space-x-3 p-3 bg-white hover:bg-emerald-50/70 rounded-xl border border-slate-200/90 hover:border-emerald-400 transition-all cursor-pointer shadow-2xs select-none"
                               data-search="{{ $searchHaystack }}"
                               data-dept="{{ $deptLower }}">
                            <input type="checkbox" name="employee_ids[]" value="{{ $emp->id }}" onchange="updateSelectedCount()" class="emp-checkbox rounded text-emerald-600 focus:ring-emerald-500 h-4.5 w-4.5 shrink-0">
                            <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs shrink-0 shadow-2xs">
                                {{ $initials ?: 'P' }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="font-bold text-slate-800 text-sm truncate leading-snug">{{ $emp->full_name }}</div>
                                <div class="text-xs text-slate-500 truncate leading-tight mt-0.5">
                                    {{ $emp->employee_code ?? '-' }} &bull; <span class="text-slate-700 font-semibold">{{ $emp->department ?? 'Umum' }}</span>
                                </div>
                            </div>
                        </label>
                    @empty
                        <div class="col-span-full text-center py-8 text-sm text-slate-400">
                            Tidak ada data pegawai yang tersedia.
                        </div>
                    @endforelse
                </div>
                <div id="noEmpMatchNotice" class="hidden text-center py-3 text-xs text-slate-400 bg-slate-50 border border-dashed border-slate-200 rounded-xl mt-1">
                    Tidak ada pegawai yang cocok dengan pencarian.
                </div>
            </div>

            <div class="pt-4 border-t border-slate-200 bg-slate-50/50 -mx-6 sm:-mx-8 -mb-6 sm:-mb-8 px-6 sm:px-8 py-4 flex items-center justify-end space-x-3 shrink-0 rounded-b-3xl">
                <button type="button" onclick="closeAssignModal()" class="px-5 py-2.5 text-sm font-semibold text-slate-600 hover:text-slate-800 hover:bg-slate-200/60 rounded-xl transition-colors cursor-pointer">Batal</button>
                <button type="submit" onclick="return validateAssignForm()" class="px-6 py-2.5 bg-[#11763e] hover:bg-[#0a4520] text-white text-sm font-bold rounded-xl shadow-md transition-all cursor-pointer">Tugaskan Sekarang</button>
            </div>
        </form>
    </div>
</div>

<!-- ================= MODAL GENERATE JADWAL OTOMATIS ================= -->
<div id="modalAutoGenerateSchedule" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden flex items-center justify-center p-3 sm:p-5">
    <div class="bg-white rounded-3xl w-full max-w-5xl shadow-2xl border border-slate-200 overflow-hidden transform transition-all animate-fade-in max-h-[92vh] flex flex-col">
        <!-- Header Modal Bertema Hijau Akses Digital -->
        <div class="bg-gradient-to-r from-[#11763e] via-[#0e6234] to-[#0a4520] px-6 sm:px-8 py-5 text-white flex items-center justify-between shrink-0 shadow-sm border-b border-emerald-800">
            <div class="flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-2xl bg-white/15 backdrop-blur-xs text-white flex items-center justify-center font-bold shadow-inner shrink-0 border border-white/20">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <div>
                    <h3 class="font-bold text-base sm:text-lg text-white leading-tight">
                        Buat Jadwal Shift Otomatis 1 Bulan
                    </h3>
                    <p class="text-xs text-emerald-100/90 mt-1">
                        Bantu buatkan jadwal kerja bergilir untuk seluruh karyawan secara adil, rapi, dan seimbang.
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeAutoGenerateModal()" class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 text-emerald-100 hover:text-white flex items-center justify-center transition-all cursor-pointer text-base font-bold">
                ✕
            </button>
        </div>

        <form action="{{ route('hrd.shift.auto-generate') }}" method="POST" class="flex flex-col flex-1 overflow-hidden">
            @csrf

            <!-- Konten Utama: 2 Kolom Seimbang (Kiri: Pengaturan, Kanan: Pilih Karyawan) -->
            <div class="flex-1 overflow-y-auto p-5 sm:p-6 lg:p-7">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                    
                    <!-- KOLOM KIRI: PENGATURAN SHIFT & ATURAN (5 Kolom) -->
                    <div class="lg:col-span-5 space-y-4.5">
                        
                        <!-- 1. Periode Waktu -->
                        <div class="bg-slate-50/80 border border-slate-200/90 rounded-2xl p-4.5 shadow-2xs">
                            <div class="flex items-center gap-2 mb-3.5 text-slate-800 font-bold text-sm">
                                <span class="w-6 h-6 rounded-lg bg-emerald-100 text-[#11763e] flex items-center justify-center text-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                </span>
                                <span>Periode Bulan & Tahun</span>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Bulan</label>
                                    <select name="month" required class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm text-slate-800 font-semibold focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer">
                                        @for($m = 1; $m <= 12; $m++)
                                            <option value="{{ $m }}" {{ ($selectedMonth ?? now()->month) == $m ? 'selected' : '' }}>
                                                {{ \Carbon\Carbon::createFromDate(null, $m, 1)->locale('id')->translatedFormat('F') }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Tahun</label>
                                    <select name="year" required class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm text-slate-800 font-semibold focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer">
                                        @for($y = date('Y'); $y <= date('Y') + 1; $y++)
                                            <option value="{{ $y }}" {{ ($selectedYear ?? now()->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Pengaturan Hari Libur & Shift -->
                        <div class="bg-slate-50/80 border border-slate-200/90 rounded-2xl p-4.5 shadow-2xs space-y-4">
                            <div class="flex items-center gap-2 text-slate-800 font-bold text-sm">
                                <span class="w-6 h-6 rounded-lg bg-emerald-100 text-[#11763e] flex items-center justify-center text-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </span>
                                <span>Aturan Shift & Libur</span>
                            </div>

                            <!-- Pola Libur -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Hari Libur Mingguan</label>
                                <select name="off_pattern" required class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-xs sm:text-sm text-slate-800 font-semibold focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all cursor-pointer">
                                    <option value="weekend">Libur Akhir Pekan (Sabtu & Minggu Libur - 5 Hari Kerja)</option>
                                    <option value="rotasi_1_hari">Libur Bergantian 1 Hari per Minggu (6 Hari Kerja)</option>
                                    <option value="rotasi_2_hari">Libur Bergantian 2 Hari per Minggu (5 Hari Kerja)</option>
                                    <option value="none">Masuk Setiap Hari (Tanpa Libur Mingguan)</option>
                                </select>
                            </div>

                            <!-- Pilihan Shift -->
                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <label class="block text-xs font-semibold text-slate-600">Shift yang Diikutsertakan</label>
                                    <span class="text-[11px] text-slate-400 font-medium">Centang shift aktif</span>
                                </div>
                                <div class="space-y-2">
                                    @foreach($shifts as $s)
                                        <label class="flex items-center justify-between p-2.5 sm:p-3 bg-white hover:bg-emerald-50/60 rounded-xl border border-slate-200 hover:border-emerald-300 cursor-pointer transition-all select-none shadow-2xs">
                                            <div class="flex items-center space-x-2.5 min-w-0">
                                                <input type="checkbox" name="shift_ids[]" value="{{ $s->id }}" checked class="auto-shift-checkbox rounded text-[#11763e] focus:ring-emerald-500 h-4.5 w-4.5">
                                                <span class="text-xs sm:text-sm font-bold text-slate-800 truncate">{{ $s->nama_shift }}</span>
                                            </div>
                                            <span class="text-xs font-mono font-medium text-emerald-800 bg-emerald-50 border border-emerald-200/80 px-2.5 py-1 rounded-lg shrink-0">
                                                {{ substr($s->jam_masuk,0,5) }} - {{ substr($s->jam_pulang,0,5) }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Checkbox Timpa Jadwal Lama -->
                            <label class="flex items-start space-x-3 p-3 bg-white border border-slate-200 rounded-xl cursor-pointer select-none hover:bg-emerald-50/40 transition-colors">
                                <input type="checkbox" name="overwrite" id="auto_overwrite" value="1" checked class="rounded text-[#11763e] focus:ring-emerald-500 h-4.5 w-4.5 mt-0.5 shrink-0">
                                <div class="min-w-0 flex-1">
                                    <span class="text-xs font-bold text-slate-800 block">Perbarui Jadwal Lama</span>
                                    <span class="text-[11px] text-slate-500 leading-tight block mt-0.5">Otomatis timpa jika karyawan sudah memiliki jadwal pada bulan tersebut.</span>
                                </div>
                            </label>
                        </div>

                        <!-- 3. Tips Info Pembagian -->
                        <input type="hidden" name="pattern_mode" value="rotasi">
                        <div class="bg-gradient-to-r from-emerald-50 via-teal-50/50 to-emerald-50/30 border border-emerald-200/90 rounded-2xl p-4 flex items-start space-x-3 shadow-2xs">
                            <span class="text-lg shrink-0 mt-0.5">💡</span>
                            <div class="text-xs text-slate-700 leading-relaxed">
                                <strong class="text-slate-900 block mb-0.5 font-bold">Sistem Pembagian Adil & Merata</strong>
                                Shift kerja digilir secara teratur (Pagi &rarr; Siang &rarr; Malam &rarr; Libur) agar beban kerja karyawan seimbang. Anda tetap bisa <strong>Tukar Shift</strong> jika berhalangan.
                            </div>
                        </div>

                    </div>

                    <!-- KOLOM KANAN: DAFTAR KARYAWAN TARGET (7 Kolom - LEGA & LUAS) -->
                    <div class="lg:col-span-7 flex flex-col bg-slate-50/80 border border-slate-200/90 rounded-2xl p-4.5 shadow-2xs">
                        
                        <!-- Header Karyawan -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 mb-3.5">
                            <div class="flex items-center gap-2.5">
                                <span class="w-6 h-6 rounded-lg bg-emerald-100 text-[#11763e] flex items-center justify-center text-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                </span>
                                <h4 class="text-sm font-bold text-slate-800">Pilih Karyawan Target</h4>
                                <span id="autoSelectedEmpBadge" class="bg-emerald-100 text-[#11763e] text-xs font-bold px-3 py-0.5 rounded-full border border-emerald-300">
                                    0 Terpilih
                                </span>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" onclick="autoSelectAllEmployees(true)" class="text-xs font-bold text-[#11763e] hover:text-[#0a4520] bg-emerald-100/70 hover:bg-emerald-200/80 px-3.5 py-1.5 rounded-xl transition-colors cursor-pointer border border-emerald-300">
                                    Pilih Semua
                                </button>
                                <button type="button" onclick="autoSelectAllEmployees(false)" class="text-xs font-semibold text-slate-600 hover:text-slate-800 bg-white hover:bg-slate-100 px-3.5 py-1.5 rounded-xl transition-colors cursor-pointer border border-slate-300">
                                    Batal Pilih
                                </button>
                            </div>
                        </div>

                        <!-- Toolbar Pencarian & Filter Divisi -->
                        <div class="flex flex-col sm:flex-row gap-2.5 mb-3.5">
                            <div class="relative flex-1">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                </div>
                                <input type="text" id="autoSearchEmpInput" onkeyup="filterAutoEmployeeList()" placeholder="Cari nama karyawan atau divisi..." class="w-full bg-white border border-slate-300 rounded-xl pl-9.5 pr-3.5 py-2.5 text-xs sm:text-sm text-slate-800 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all">
                            </div>
                            @php
                                $deptListAuto = $employees->pluck('department')->unique()->filter()->values();
                            @endphp
                            @if($deptListAuto->count() > 0)
                                <div class="flex items-center gap-2 shrink-0">
                                    <select id="autoFilterDeptSelect" onchange="filterAutoEmployeeList()" class="bg-white border border-slate-300 text-slate-800 text-xs sm:text-sm rounded-xl px-3 py-2.5 font-medium focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 max-w-[150px] truncate cursor-pointer">
                                        <option value="">Semua Divisi</option>
                                        @foreach($deptListAuto as $dept)
                                            <option value="{{ strtolower($dept) }}">{{ $dept }}</option>
                                        @endforeach
                                    </select>
                                    <button type="button" onclick="autoSelectFilteredDepartment()" title="Pilih Semua Karyawan di Divisi Ini" class="bg-[#11763e] hover:bg-[#0a4520] text-white text-xs font-bold px-3 py-2.5 rounded-xl transition-colors cursor-pointer whitespace-nowrap shadow-xs">
                                        + Divisi
                                    </button>
                                </div>
                            @endif
                        </div>

                        <!-- Daftar Karyawan -->
                        <div id="autoEmpListContainer" class="max-h-[300px] overflow-y-auto border border-slate-200 rounded-xl p-2 bg-white" style="columns: 2; column-gap: 6px;">
                            @foreach($employees as $emp)
                                @php
                                    $initials = collect(explode(' ', $emp->full_name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
                                    $deptLower = strtolower($emp->department ?? 'umum');
                                    $searchHaystack = strtolower($emp->full_name . ' ' . $emp->employee_code . ' ' . $emp->department);
                                @endphp
                                <label class="auto-emp-item-card flex items-center space-x-2 p-2 mb-1.5 bg-slate-50/70 hover:bg-emerald-50/70 rounded-lg border border-slate-200 hover:border-emerald-400 transition-all cursor-pointer select-none"
                                       style="break-inside: avoid; display: flex;"
                                       data-search="{{ $searchHaystack }}"
                                       data-dept="{{ $deptLower }}">
                                    <input type="checkbox" name="employee_ids[]" value="{{ $emp->id }}" onchange="updateAutoSelectedCount()" class="auto-emp-checkbox rounded text-[#11763e] focus:ring-emerald-500 h-3.5 w-3.5 shrink-0">
                                    <div class="w-7 h-7 rounded-lg bg-emerald-100 text-[#11763e] flex items-center justify-center font-bold text-[10px] shrink-0 border border-emerald-200">
                                        {{ $initials ?: 'K' }}
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="font-semibold text-slate-800 text-xs truncate">{{ $emp->full_name }}</div>
                                        <div class="text-[10px] text-slate-500 truncate">
                                            {{ $emp->employee_code ?? '-' }} &bull; <span class="text-slate-600">{{ $emp->department ?? 'Umum' }}</span>
                                        </div>
                                    </div>
                                </label>
                            @endforeach
                        </div>

                    </div>

                </div>
            </div>

            <!-- Footer Pinned (Selalu Terlihat di Layar, Rapi & Elegan) -->
            <div class="px-6 sm:px-8 py-4 bg-slate-50/90 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-3 shrink-0">
                <span class="text-xs text-slate-500 flex items-center gap-2 hidden sm:flex">
                    <svg class="w-4 h-4 text-[#11763e] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Jadwal otomatis dapat diubah atau ditukar kapan saja jika diperlukan.</span>
                </span>
                <div class="flex items-center space-x-3 w-full sm:w-auto justify-end">
                    <button type="button" onclick="closeAutoGenerateModal()" class="px-5 py-2.5 text-xs sm:text-sm font-semibold text-slate-600 hover:text-slate-800 hover:bg-slate-200/70 rounded-xl transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" onclick="return validateAutoGenerateForm()" class="px-6 py-2.5 bg-gradient-to-r from-[#11763e] to-[#0a4520] hover:from-[#0e6234] hover:to-[#083518] text-white text-xs sm:text-sm font-bold rounded-xl shadow-md hover:shadow-lg transition-all cursor-pointer inline-flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>Buat Jadwal Sekarang</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function openAddShiftModal() {
        document.getElementById('modalAddShift').classList.remove('hidden');
    }
    function closeAddShiftModal() {
        document.getElementById('modalAddShift').classList.add('hidden');
    }

    function openEditShiftModal(shift) {
        document.getElementById('formEditShift').action = '/hrd/shift/' + shift.id;
        document.getElementById('edit_nama_shift').value = shift.nama_shift;
        document.getElementById('edit_kode_shift').value = shift.kode_shift || '';
        document.getElementById('edit_jam_masuk').value = shift.jam_masuk.substring(0, 5);
        document.getElementById('edit_jam_pulang').value = shift.jam_pulang.substring(0, 5);
        document.getElementById('edit_toleransi_menit').value = shift.toleransi_menit;
        document.getElementById('edit_warna').value = shift.warna || '#10b981';
        document.getElementById('edit_keterangan').value = shift.keterangan || '';
        document.getElementById('edit_lintas_hari').checked = Boolean(shift.lintas_hari);

        document.getElementById('modalEditShift').classList.remove('hidden');
    }
    function closeEditShiftModal() {
        document.getElementById('modalEditShift').classList.add('hidden');
    }

    function openAssignModal() {
        document.getElementById('modalAssignShift').classList.remove('hidden');
        updateSelectedCount();
    }
    function closeAssignModal() {
        document.getElementById('modalAssignShift').classList.add('hidden');
    }

    function autoCheckOvernight(prefix) {
        const inVal = document.getElementById(prefix + '_jam_masuk').value;
        const outVal = document.getElementById(prefix + '_jam_pulang').value;
        const cb = document.getElementById(prefix + '_lintas_hari');
        if (inVal && outVal && outVal < inVal) {
            cb.checked = true;
        }
    }

    // Filter Pegawai Real-time (Search & Divisi)
    function filterEmployeeList() {
        const searchVal = (document.getElementById('searchEmpInput')?.value || '').toLowerCase().trim();
        const deptVal = (document.getElementById('filterDeptSelect')?.value || '').toLowerCase().trim();
        const cards = document.querySelectorAll('.emp-item-card');
        let visibleCount = 0;

        cards.forEach(card => {
            const cardSearch = card.getAttribute('data-search') || '';
            const cardDept = card.getAttribute('data-dept') || '';

            const matchSearch = !searchVal || cardSearch.includes(searchVal);
            const matchDept = !deptVal || cardDept === deptVal;

            if (matchSearch && matchDept) {
                card.classList.remove('hidden');
                visibleCount++;
            } else {
                card.classList.add('hidden');
            }
        });

        const notice = document.getElementById('noEmpMatchNotice');
        if (notice) {
            if (visibleCount === 0 && cards.length > 0) {
                notice.classList.remove('hidden');
            } else {
                notice.classList.add('hidden');
            }
        }
    }

    // Pilih Semua / Reset (Hanya centang yang sedang visible / tampil)
    function selectAllEmployees(status) {
        const cards = document.querySelectorAll('.emp-item-card');
        cards.forEach(card => {
            if (!card.classList.contains('hidden') || status === false) {
                const cb = card.querySelector('.emp-checkbox');
                if (cb) cb.checked = status;
            }
        });
        updateSelectedCount();
    }

    // Pilih Cepat Berdasarkan Divisi Tertentu
    function selectFilteredDepartment() {
        const selectElem = document.getElementById('filterDeptSelect');
        const deptVal = (selectElem?.value || '').toLowerCase().trim();
        const deptText = selectElem && selectElem.selectedIndex >= 0 ? selectElem.options[selectElem.selectedIndex].text : '';

        // Jika masih 'Semua Divisi', langsung centang semua pegawai yang tampil
        if (!deptVal) {
            selectAllEmployees(true);
            Swal.fire({
                title: 'Semua Pegawai Terpilih!',
                text: 'Seluruh pegawai yang tampil berhasil dicentang.',
                icon: 'success',
                timer: 1500,
                showConfirmButton: false,
                customClass: {
                    popup: 'rounded-2xl'
                }
            });
            return;
        }

        const cards = document.querySelectorAll('.emp-item-card');
        let selectedInDept = 0;
        cards.forEach(card => {
            const cardDept = card.getAttribute('data-dept') || '';
            if (cardDept === deptVal) {
                const cb = card.querySelector('.emp-checkbox');
                if (cb) {
                    cb.checked = true;
                    selectedInDept++;
                }
            }
        });
        updateSelectedCount();

        if (selectedInDept > 0) {
            Swal.fire({
                title: 'Divisi ' + deptText + ' Terpilih!',
                text: `${selectedInDept} pegawai dari divisi ${deptText} berhasil dicentang.`,
                icon: 'success',
                timer: 1500,
                showConfirmButton: false,
                customClass: {
                    popup: 'rounded-2xl'
                }
            });
        }
    }

    // Update Counter Jumlah Pegawai Terpilih
    function updateSelectedCount() {
        const checkedCount = document.querySelectorAll('.emp-checkbox:checked').length;
        const badge = document.getElementById('selectedEmpBadge');
        if (badge) {
            badge.innerText = checkedCount + ' Terpilih';
            if (checkedCount > 0) {
                badge.className = 'bg-emerald-100 text-emerald-800 text-[11px] font-bold px-2 py-0.5 rounded-full border border-emerald-300';
            } else {
                badge.className = 'bg-slate-100 text-slate-500 text-[11px] font-medium px-2 py-0.5 rounded-full border border-slate-200';
            }
        }
    }

    function validateAssignForm() {
        const checkedCount = document.querySelectorAll('.emp-checkbox:checked').length;
        if (checkedCount === 0) {
            Swal.fire({
                title: 'Pilih Pegawai',
                text: 'Harap pilih minimal 1 pegawai untuk ditugaskan jadwal shift.',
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
        return true;
    }

    // Konfirmasi Hapus Shift dengan SweetAlert2
    function confirmDeleteShift(id, name) {
        Swal.fire({
            title: 'Hapus Master Shift?',
            text: `Apakah Anda yakin ingin menghapus "${name}"? Jadwal yang sudah terpasang shift ini akan direset.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-2xl',
                confirmButton: 'rounded-xl font-bold px-5 py-2.5 text-xs',
                cancelButton: 'rounded-xl font-bold px-5 py-2.5 text-xs'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('form-delete-shift-' + id).submit();
            }
        });
    }

    // Konfirmasi Hapus Penugasan Jadwal dengan SweetAlert2
    function confirmDeleteSchedule(id) {
        Swal.fire({
            title: 'Hapus Jadwal?',
            text: 'Apakah Anda yakin ingin menghapus penugasan shift pada tanggal ini?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-2xl',
                confirmButton: 'rounded-xl font-bold px-5 py-2.5 text-xs',
                cancelButton: 'rounded-xl font-bold px-5 py-2.5 text-xs'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('form-delete-schedule-' + id).submit();
            }
        });
    }

    // ===== MODAL AUTO-GENERATE JADWAL =====
    function openAutoGenerateModal() {
        document.getElementById('modalAutoGenerateSchedule').classList.remove('hidden');
        updateAutoSelectedCount();
    }
    function closeAutoGenerateModal() {
        document.getElementById('modalAutoGenerateSchedule').classList.add('hidden');
    }

    function updateModeStyle() {
        const isRotasi = document.querySelector('input[name="pattern_mode"]:checked')?.value === 'rotasi';
        const cardRotasi = document.getElementById('card_mode_rotasi');
        const cardAcak = document.getElementById('card_mode_acak');

        if (isRotasi) {
            cardRotasi.className = 'relative flex flex-col p-3.5 bg-emerald-50/60 border-2 border-emerald-500 rounded-xl cursor-pointer transition-all mode-option-card';
            cardAcak.className = 'relative flex flex-col p-3.5 bg-slate-50 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-100/80 transition-all mode-option-card';
        } else {
            cardRotasi.className = 'relative flex flex-col p-3.5 bg-slate-50 border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-100/80 transition-all mode-option-card';
            cardAcak.className = 'relative flex flex-col p-3.5 bg-emerald-50/60 border-2 border-emerald-500 rounded-xl cursor-pointer transition-all mode-option-card';
        }
    }

    function filterAutoEmployeeList() {
        const searchVal = (document.getElementById('autoSearchEmpInput')?.value || '').toLowerCase().trim();
        const deptVal = (document.getElementById('autoFilterDeptSelect')?.value || '').toLowerCase().trim();
        const cards = document.querySelectorAll('.auto-emp-item-card');

        cards.forEach(card => {
            const cardSearch = card.getAttribute('data-search') || '';
            const cardDept = card.getAttribute('data-dept') || '';

            const matchSearch = !searchVal || cardSearch.includes(searchVal);
            const matchDept = !deptVal || cardDept === deptVal;

            if (matchSearch && matchDept) {
                card.classList.remove('hidden');
            } else {
                card.classList.add('hidden');
            }
        });
    }

    function autoSelectAllEmployees(status) {
        const cards = document.querySelectorAll('.auto-emp-item-card');
        cards.forEach(card => {
            if (!card.classList.contains('hidden') || status === false) {
                const cb = card.querySelector('.auto-emp-checkbox');
                if (cb) cb.checked = status;
            }
        });
        updateAutoSelectedCount();
    }

    function autoSelectFilteredDepartment() {
        const selectElem = document.getElementById('autoFilterDeptSelect');
        const deptVal = (selectElem?.value || '').toLowerCase().trim();
        const deptText = selectElem && selectElem.selectedIndex >= 0 ? selectElem.options[selectElem.selectedIndex].text : '';

        if (!deptVal) {
            autoSelectAllEmployees(true);
            Swal.fire({
                title: 'Semua Pegawai Terpilih!',
                text: 'Seluruh pegawai berhasil dicentang untuk generate otomatis.',
                icon: 'success',
                timer: 1500,
                showConfirmButton: false,
                customClass: { popup: 'rounded-2xl' }
            });
            return;
        }

        const cards = document.querySelectorAll('.auto-emp-item-card');
        let count = 0;
        cards.forEach(card => {
            const cardDept = card.getAttribute('data-dept') || '';
            if (cardDept === deptVal) {
                const cb = card.querySelector('.auto-emp-checkbox');
                if (cb) {
                    cb.checked = true;
                    count++;
                }
            }
        });
        updateAutoSelectedCount();

        if (count > 0) {
            Swal.fire({
                title: 'Divisi ' + deptText + ' Terpilih!',
                text: `${count} pegawai dari divisi ${deptText} berhasil dicentang.`,
                icon: 'success',
                timer: 1500,
                showConfirmButton: false,
                customClass: { popup: 'rounded-2xl' }
            });
        }
    }

    function updateAutoSelectedCount() {
        const checkedCount = document.querySelectorAll('.auto-emp-checkbox:checked').length;
        const badge = document.getElementById('autoSelectedEmpBadge');
        if (badge) {
            badge.innerText = checkedCount + ' Terpilih';
            if (checkedCount > 0) {
                badge.className = 'bg-emerald-100 text-emerald-800 text-[11px] font-bold px-2 py-0.5 rounded-full border border-emerald-300';
            } else {
                badge.className = 'bg-slate-100 text-slate-500 text-[11px] font-medium px-2 py-0.5 rounded-full border border-slate-200';
            }
        }
    }

    function validateAutoGenerateForm() {
        const checkedEmps = document.querySelectorAll('.auto-emp-checkbox:checked').length;
        if (checkedEmps === 0) {
            Swal.fire({
                title: 'Pilih Pegawai',
                text: 'Harap pilih minimal 1 pegawai untuk dibuatkan jadwal shift otomatis.',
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

        const checkedShifts = document.querySelectorAll('.auto-shift-checkbox:checked').length;
        if (checkedShifts === 0) {
            Swal.fire({
                title: 'Pilih Master Shift',
                text: 'Harap centang minimal 1 master shift yang akan diikutsertakan dalam pola pembagian shift.',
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

        return true;
    }

    // ===== OTORISASI HRD: TUKAR SHIFT =====
    function confirmHrdApprove(id, code) {
        Swal.fire({
            title: 'Sahkan Tukar Shift?',
            text: `Apakah Anda yakin ingin mengesahkan permohonan tukar shift ${code}? Jadwal shift kedua karyawan akan otomatis tertukar di sistem.`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#11763e',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Sahkan & Tukar',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-2xl',
                confirmButton: 'rounded-xl font-bold px-5 py-2.5 text-xs',
                cancelButton: 'rounded-xl font-bold px-5 py-2.5 text-xs'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('form-hrd-approve-' + id).submit();
            }
        });
    }

    function confirmHrdReject(id, code) {
        Swal.fire({
            title: 'Tolak Permohonan?',
            text: `Masukkan alasan penolakan tukar shift ${code} (opsional):`,
            input: 'textarea',
            inputPlaceholder: 'Tuliskan catatan alasan penolakan di sini...',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Tolak Permohonan',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-2xl',
                confirmButton: 'rounded-xl font-bold px-5 py-2.5 text-xs',
                cancelButton: 'rounded-xl font-bold px-5 py-2.5 text-xs'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('catatan_hrd_' + id).value = result.value || '';
                document.getElementById('form-hrd-reject-' + id).submit();
            }
        });
    }
</script>
@endsection
