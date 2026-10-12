@extends('layouts.app')

@section('content')
<div class="space-y-6 pb-10">
    <!-- Banner -->
    <div class="relative bg-[#11763e] rounded-2xl p-8 overflow-hidden shadow-lg mb-6">
        <!-- Animated Decorative Squares -->
        <div class="banner-sq-1 absolute top-6 left-1/2 w-12 h-12 rounded-lg border-2 border-white/10 pointer-events-none"></div>
        <div class="banner-sq-2 absolute top-14 left-[55%] w-7 h-7 rounded-md border-2 border-white/10 pointer-events-none"></div>
        <div class="banner-sq-3 absolute bottom-6 left-[48%] w-16 h-16 rounded-xl border-2 border-white/10 pointer-events-none"></div>
        <div class="banner-sq-4 absolute bottom-10 left-[60%] w-8 h-8 rounded-lg border-2 border-white/10 pointer-events-none"></div>
        
        <!-- Animated Geometric Circles -->
        <div class="banner-circle-pulse absolute -top-32 -right-20 w-[500px] h-[500px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute top-4 right-20 w-64 h-64 rounded-full border-[12px] border-white/5 pointer-events-none"></div>
        <div class="banner-circle-pulse absolute -bottom-48 left-1/4 w-[480px] h-[480px] rounded-full bg-black/5 pointer-events-none" style="animation-delay:3.5s"></div>

        <div class="relative z-10 mb-4">
            <span class="bg-black/20 text-emerald-50 px-3.5 py-1.5 rounded-full text-[11px] font-semibold tracking-wide">
                Modul Administrasi HRD &bull; Laporan Presensi
            </span>
        </div>

        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 w-full">
            <div class="max-w-xl">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white mb-2 tracking-tight leading-snug">
                    Rekap & Laporan Absensi
                </h1>
                <p class="text-emerald-50/90 text-xs sm:text-[13px] font-normal leading-relaxed mb-4">
                    Pantau kehadiran karyawan harian atau periodik, validasi catatan biometrik, serta ekspor data ke Excel dan PDF untuk payroll.
                </p>
                <div class="inline-flex flex-wrap items-center gap-3 text-[11px] text-emerald-100 font-medium bg-black/15 px-3.5 py-1.5 rounded-xl border border-white/10">
                    <span class="flex items-center space-x-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span>Periode: <strong class="text-white">{{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} &ndash; {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</strong></span>
                    </span>
                    <span class="text-white/30">&bull;</span>
                    <span class="flex items-center space-x-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <span><strong class="text-white">{{ $totalPegawai }}</strong> Pegawai Aktif</span>
                    </span>
                </div>
            </div>
            
            <!-- Quick Export Buttons in Banner -->
            <div class="shrink-0 flex items-center space-x-3">
                @php
                    $exportParams = http_build_query([
                        'start_date' => $startDate,
                        'end_date' => $endDate,
                        'search' => request('search'),
                        'status' => request('status'),
                        'department' => request('department'),
                    ]);
                @endphp
                <a href="{{ route('hrd.rekap-absensi.export-pdf') }}?{{ $exportParams }}" target="_blank" class="inline-flex items-center space-x-2 bg-white text-emerald-900 hover:bg-emerald-50 px-4 py-2.5 rounded-xl text-xs font-bold transition-all shadow-sm hover:shadow-md cursor-pointer">
                    <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    <span>Cetak / Unduh PDF</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Ringkasan Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center space-x-4">
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
            </div>
            <div>
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Catatan Presensi</div>
                <div class="text-2xl font-black text-slate-800 leading-none mt-1">{{ $totalPresensi }} <span class="text-xs font-semibold text-slate-400">Log</span></div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center space-x-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tepat Waktu (Hadir)</div>
                <div class="text-2xl font-black text-emerald-700 leading-none mt-1">{{ $totalHadir }} <span class="text-xs font-semibold text-emerald-600">Kali</span></div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center space-x-4">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <div>
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Keterlambatan</div>
                <div class="text-2xl font-black text-amber-600 leading-none mt-1">{{ $totalTerlambat }} <span class="text-xs font-semibold text-amber-500">Kali</span></div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center space-x-4">
            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
            </div>
            <div>
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tingkat Kedisiplinan</div>
                <div class="text-2xl font-black text-purple-700 leading-none mt-1">
                    {{ $totalPresensi > 0 ? round(($totalHadir / $totalPresensi) * 100) : 0 }}%
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Bar & Data Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-6 border-b border-slate-100 bg-slate-50/50">
            <form action="{{ route('hrd.rekap-absensi') }}" method="GET" class="space-y-4">
                <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-800">Filter Data Kehadiran</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Tentukan rentang tanggal dan parameter filter untuk menyaring data.</p>
                    </div>

                    <!-- Quick Range Presets -->
                    <div class="flex items-center space-x-2">
                        <button type="button" onclick="setPreset('today')" class="px-3 py-1.5 bg-white border border-slate-200 hover:border-emerald-500 text-slate-600 hover:text-emerald-700 rounded-lg text-xs font-semibold transition-colors">Hari Ini</button>
                        <button type="button" onclick="setPreset('this_week')" class="px-3 py-1.5 bg-white border border-slate-200 hover:border-emerald-500 text-slate-600 hover:text-emerald-700 rounded-lg text-xs font-semibold transition-colors">Minggu Ini</button>
                        <button type="button" onclick="setPreset('this_month')" class="px-3 py-1.5 bg-white border border-slate-200 hover:border-emerald-500 text-slate-600 hover:text-emerald-700 rounded-lg text-xs font-semibold transition-colors">Bulan Ini</button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 pt-2">
                    <!-- Search Input -->
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau ID..." class="w-full bg-white border border-slate-200 text-slate-700 text-xs rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 block pl-9 pr-3 py-2.5 transition-colors">
                    </div>

                    <!-- Divisi -->
                    <div>
                        <select name="department" class="w-full bg-white border border-slate-200 text-slate-700 text-xs rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 block px-3 py-2.5 cursor-pointer">
                            <option value="">Semua Divisi</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept }}" {{ request('department') === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status -->
                    <div>
                        <select name="status" class="w-full bg-white border border-slate-200 text-slate-700 text-xs rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 block px-3 py-2.5 cursor-pointer">
                            <option value="">Semua Status</option>
                            <option value="hadir" {{ request('status') === 'hadir' ? 'selected' : '' }}>Hadir</option>
                            <option value="terlambat" {{ request('status') === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                        </select>
                    </div>

                    <!-- Date Range: Start -->
                    <div>
                        <input type="date" id="input-start-date" name="start_date" value="{{ $startDate }}" class="w-full bg-white border border-slate-200 text-slate-700 text-xs rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 block px-3 py-2.5">
                    </div>

                    <!-- Date Range: End + Submit Button -->
                    <div class="flex space-x-2">
                        <input type="date" id="input-end-date" name="end_date" value="{{ $endDate }}" class="w-full bg-white border border-slate-200 text-slate-700 text-xs rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 block px-3 py-2.5">
                        <button type="submit" class="bg-[#11763e] hover:bg-[#0a4520] text-white px-4 py-2.5 rounded-xl text-xs font-bold transition-colors shrink-0">
                            Terapkan
                        </button>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600 border-collapse">
                <thead class="bg-slate-50 text-[10px] uppercase text-slate-400 font-bold border-b border-slate-100 tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Karyawan</th>
                        <th class="px-6 py-4">Divisi & Jabatan</th>
                        <th class="px-6 py-4">Tanggal Presensi</th>
                        <th class="px-6 py-4">Jam Masuk</th>
                        <th class="px-6 py-4">Jam Pulang</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($attendances as $absen)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-slate-100 overflow-hidden shrink-0 border border-slate-200">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($absen->employee->full_name ?? 'User') }}&background=E2E8F0&color=475569" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-800 text-[13px]">{{ $absen->employee->full_name ?? '-' }}</div>
                                        <div class="text-[11px] text-slate-400 font-mono">{{ $absen->employee->employee_code ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-700">{{ $absen->employee->position ?? '-' }}</div>
                                <div class="text-[11px] text-slate-400">{{ $absen->employee->department ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-700">
                                {{ \Carbon\Carbon::parse($absen->date)->isoFormat('dddd, D MMM Y') }}
                            </td>
                            <td class="px-6 py-4">
                                @if($absen->clock_in_time)
                                    <div class="font-bold text-slate-800 font-mono">{{ substr($absen->clock_in_time, 0, 5) }} WIB</div>
                                    @if($absen->clock_in_distance)
                                        <div class="text-[10px] text-slate-400 flex items-center mt-0.5">
                                            <svg class="w-3 h-3 mr-0.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                            {{ $absen->clock_in_distance }}m dari kantor
                                        </div>
                                    @endif
                                @else
                                    <span class="text-slate-400 italic">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($absen->clock_out_time)
                                    <div class="font-bold text-slate-800 font-mono">{{ substr($absen->clock_out_time, 0, 5) }} WIB</div>
                                    @if($absen->clock_out_distance)
                                        <div class="text-[10px] text-slate-400 flex items-center mt-0.5">
                                            <svg class="w-3 h-3 mr-0.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                            {{ $absen->clock_out_distance }}m dari kantor
                                        </div>
                                    @endif
                                @else
                                    <span class="text-slate-400 italic">Belum checkout</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($absen->status === 'hadir')
                                    <span class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-3 py-1 rounded-full border border-emerald-200">
                                        Hadir Tepat Waktu
                                    </span>
                                @elseif($absen->status === 'terlambat')
                                    <span class="bg-amber-100 text-amber-800 text-[10px] font-bold px-3 py-1 rounded-full border border-amber-200">
                                        Terlambat
                                    </span>
                                @else
                                    <span class="bg-slate-100 text-slate-700 text-[10px] font-bold px-3 py-1 rounded-full">
                                        {{ ucfirst($absen->status) }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($absen->employee)
                                    <a href="{{ route('hrd.rekap-absensi.export-excel', [
                                        'employee_id' => $absen->employee_id,
                                        'start_date' => $startDate,
                                        'end_date' => $endDate
                                    ]) }}" 
                                       class="inline-flex items-center space-x-1.5 px-3 py-1.5 bg-emerald-50 hover:bg-[#11763e] text-emerald-700 hover:text-white rounded-lg text-[11px] font-bold transition-all border border-emerald-200/80 hover:border-emerald-700 shadow-xs group cursor-pointer"
                                       title="Unduh Rekap Excel {{ $absen->employee->full_name }}">
                                        <svg class="w-3.5 h-3.5 text-emerald-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                        </svg>
                                        <span>Unduh Excel</span>
                                    </a>
                                @else
                                    <span class="text-slate-300">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mb-3">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-700">Tidak ada data presensi pada periode ini</h3>
                                    <p class="text-xs text-slate-400 mt-1">Silakan sesuaikan tanggal mulai dan tanggal selesai pada form filter di atas.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-4 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
            <span>Menampilkan <strong>{{ count($attendances) }}</strong> catatan presensi pada periode terpilih.</span>
            <div class="flex items-center space-x-2">
                <a href="{{ route('hrd.rekap-absensi.export-excel') }}?{{ $exportParams }}" class="inline-flex items-center px-3 py-1.5 bg-white border border-slate-200 hover:bg-slate-50 rounded-lg text-slate-700 font-semibold shadow-sm transition-colors">
                    <svg class="w-3.5 h-3.5 mr-1.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Unduh Format Spreadsheet (.CSV)
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function setPreset(range) {
        const startInput = document.getElementById('input-start-date');
        const endInput = document.getElementById('input-end-date');
        const now = new Date();

        const formatDate = (date) => {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        };

        if (range === 'today') {
            startInput.value = formatDate(now);
            endInput.value = formatDate(now);
        } else if (range === 'this_week') {
            const firstDay = new Date(now.setDate(now.getDate() - now.getDay() + (now.getDay() === 0 ? -6 : 1))); // Senin
            const lastDay = new Date(firstDay);
            lastDay.setDate(lastDay.getDate() + 6); // Minggu
            startInput.value = formatDate(firstDay);
            endInput.value = formatDate(lastDay);
        } else if (range === 'this_month') {
            const firstDay = new Date(now.getFullYear(), now.getMonth(), 1);
            const lastDay = new Date(now.getFullYear(), now.getMonth() + 1, 0);
            startInput.value = formatDate(firstDay);
            endInput.value = formatDate(lastDay);
        }

        // Auto submit form
        startInput.closest('form').submit();
    }
</script>
@endpush
@endsection
