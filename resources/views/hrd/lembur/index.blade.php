@extends('layouts.app')

@section('content')
<div class="space-y-6 pb-12">
    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold px-4 py-3 rounded-xl flex items-center space-x-2 shadow-sm">
            <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold px-4 py-3 rounded-xl flex items-center space-x-2 shadow-sm">
            <svg class="w-4 h-4 shrink-0 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Banner Eksekutif HRD -->
    <div class="relative bg-[#11763e] rounded-2xl p-5 sm:p-8 overflow-hidden shadow-lg mb-6">
        <div class="banner-circle-pulse absolute -top-32 -right-20 w-[500px] h-[500px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute top-4 right-20 w-64 h-64 rounded-full border-[12px] border-white/5 pointer-events-none hidden sm:block"></div>
        <div class="banner-circle-pulse absolute -bottom-48 left-1/4 w-[480px] h-[480px] rounded-full bg-black/5 pointer-events-none" style="animation-delay:3.5s"></div>

        <div class="relative z-10 mb-4">
            <span class="bg-black/20 text-emerald-100 px-3.5 py-1.5 rounded-full text-[11px] font-semibold tracking-wide border border-white/10">
                Administrasi HRD & Penggajian
            </span>
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 lg:gap-8 w-full">
            <div class="w-full lg:w-auto flex-1 pr-0 lg:pr-8">
                <h1 class="text-2xl sm:text-3xl lg:text-[32px] font-extrabold text-white mb-2 tracking-tight leading-tight">Persetujuan Lembur Karyawan</h1>
                <div class="text-emerald-50/90 text-xs sm:text-[14px] font-normal leading-relaxed max-w-2xl">
                    Kelola, tinjau keterangan tugas pekerjaan, dan setujui pengajuan jam lembur karyawan untuk otomatisasi perhitungan uang lembur pada slip gaji.
                </div>
            </div>

            <div class="shrink-0 w-full lg:w-auto">
                <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-4 sm:p-5 flex items-center space-x-4 shadow-sm min-w-[240px]">
                    <div class="bg-amber-400/20 text-amber-300 p-3 rounded-xl shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-emerald-100/90 uppercase tracking-widest mb-1">Antrean Menunggu</div>
                        <div class="text-2xl font-extrabold text-white leading-none tracking-tight">
                            {{ $counts['menunggu'] }} Pengajuan
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4 KPI Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <!-- Card 1: Total Pengajuan -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Pengajuan</span>
                <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                </span>
            </div>
            <div class="text-xl sm:text-2xl font-black text-slate-800 leading-none mb-1">{{ $counts['semua'] }}</div>
            <div class="text-[11px] text-slate-400">Periode {{ \Carbon\Carbon::create($tahun, $bulan)->locale('id')->translatedFormat('F Y') }}</div>
        </div>

        <!-- Card 2: Menunggu Tindakan -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-amber-200/80 shadow-xs bg-amber-50/20">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Perlu Tindakan</span>
                <span class="w-7 h-7 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </span>
            </div>
            <div class="text-xl sm:text-2xl font-black text-amber-600 leading-none mb-1">{{ $counts['menunggu'] }}</div>
            <div class="text-[11px] text-amber-600/80 font-medium">Menunggu persetujuan HRD</div>
        </div>

        <!-- Card 3: Disetujui -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-emerald-200 shadow-xs bg-emerald-50/20">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-700">Lembur Disetujui</span>
                <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </span>
            </div>
            <div class="text-xl sm:text-2xl font-black text-emerald-700 leading-none mb-1">{{ $counts['disetujui'] }}</div>
            <div class="text-[11px] text-emerald-600/80 font-medium">{{ $counts['total_jam_disetujui'] }} Total Jam Lembur</div>
        </div>

        <!-- Card 4: Total Estimasi Upah Lembur -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-blue-200 shadow-xs bg-blue-50/20">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-blue-700">Biaya Upah Lembur</span>
                <span class="w-7 h-7 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-xs">
                    Rp
                </span>
            </div>
            <div class="text-xl sm:text-2xl font-black text-blue-800 leading-none mb-1">Rp {{ number_format($counts['total_biaya_lembur'], 0, ',', '.') }}</div>
            <div class="text-[11px] text-blue-600/80 font-medium">Tarif: Rp {{ number_format($hourlyRate, 0, ',', '.') }}/jam</div>
        </div>
    </div>

    <!-- Main Card & Data Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <!-- Toolbar & Filter -->
        <div class="p-4 sm:p-6 border-b border-slate-100 flex flex-col md:flex-row justify-between items-start md:items-center bg-slate-50/50 gap-4">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-slate-800 leading-tight">Daftar Pengajuan Lembur</h2>
                <p class="text-xs text-slate-500 mt-1">Tinjau rincian pekerjaan yang dilaporkan karyawan selama lembur.</p>
            </div>

            <form id="filter-form-lembur" action="{{ route('hrd.approval-lembur') }}" method="GET" class="flex flex-wrap items-center gap-2.5 w-full md:w-auto">
                <!-- Search Input -->
                <div class="relative w-full sm:w-56 shrink-0">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="search" name="search" value="{{ request('search') }}" onsearch="if(!this.value) this.form.submit()" placeholder="Cari nama, NIP, tugas..." class="w-full h-[38px] bg-white border border-slate-200 text-slate-700 text-xs rounded-xl focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 block pl-9 pr-3 transition-colors placeholder:text-slate-400">
                </div>

                <!-- Status Filter -->
                <div class="relative shrink-0 flex-1 sm:flex-none">
                    <select name="status" onchange="this.form.submit()" class="w-full sm:w-auto h-[38px] px-3.5 pr-8 bg-white border border-slate-200 hover:border-slate-300 text-slate-700 text-xs font-medium rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 cursor-pointer transition-colors appearance-none bg-[url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%2394a3b8%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E')] bg-[length:9px_9px] bg-[right_10px_center] bg-no-repeat">
                        <option value="">Semua Status</option>
                        <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                        <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                        <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>

                <!-- Month & Year -->
                <div class="relative shrink-0 flex-1 sm:flex-none">
                    <select name="bulan" onchange="this.form.submit()" class="w-full sm:w-auto h-[38px] px-3.5 pr-8 bg-white border border-slate-200 hover:border-slate-300 text-slate-700 text-xs font-medium rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 cursor-pointer transition-colors appearance-none bg-[url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%2394a3b8%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E')] bg-[length:9px_9px] bg-[right_10px_center] bg-no-repeat">
                        @for ($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $bulan == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create(null, $m)->locale('id')->translatedFormat('F') }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="relative shrink-0 flex-1 sm:flex-none">
                    <select name="tahun" onchange="this.form.submit()" class="w-full sm:w-auto h-[38px] px-3.5 pr-8 bg-white border border-slate-200 hover:border-slate-300 text-slate-700 text-xs font-medium rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 cursor-pointer transition-colors appearance-none bg-[url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%2394a3b8%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E')] bg-[length:9px_9px] bg-[right_10px_center] bg-no-repeat">
                        @for ($y = date('Y'); $y >= date('Y') - 3; $y--)
                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>

                @if(request('search') || request('status') || request('bulan') != date('m') || request('tahun') != date('Y'))
                    <a href="{{ route('hrd.approval-lembur') }}" class="h-[38px] px-3 bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-700 rounded-xl text-xs font-semibold transition-colors shrink-0 flex items-center justify-center space-x-1" title="Reset Filter">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        <span class="hidden sm:inline">Reset</span>
                    </a>
                @endif
            </form>
        </div>

        <!-- Mobile Card View (Khusus Layar HP / Tablet Kecil < md) -->
        <div class="block md:hidden p-4 space-y-3 bg-slate-50/40">
            @forelse($overtimes as $item)
                @php
                    $emp = $item->employee;
                    $avatar = ($emp && $emp->photo)
                        ? \Illuminate\Support\Facades\Storage::url($emp->photo)
                        : 'https://ui-avatars.com/api/?name='.urlencode($emp->full_name ?? 'Pegawai').'&background=E2E8F0&color=475569';
                    $estimatedPay = (float) $item->durasi_dibayar * $hourlyRate;
                    $durasiIzin = (float)$item->durasi_jam == (int)$item->durasi_jam ? (int)$item->durasi_jam : rtrim(rtrim(number_format($item->durasi_jam, 2, ',', '.'), '0'), ',');
                    $durasiAktual = $item->durasi_aktual !== null ? ((float)$item->durasi_aktual == (int)$item->durasi_aktual ? (int)$item->durasi_aktual : rtrim(rtrim(number_format($item->durasi_aktual, 2, ',', '.'), '0'), ',')) : null;
                    $durasiDibayar = (float)$item->durasi_dibayar == (int)$item->durasi_dibayar ? (int)$item->durasi_dibayar : rtrim(rtrim(number_format($item->durasi_dibayar, 2, ',', '.'), '0'), ',');
                @endphp
                <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs p-4 space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center space-x-3 min-w-0">
                            <img src="{{ $avatar }}" alt="{{ $emp->full_name ?? '-' }}" class="w-10 h-10 rounded-full object-cover border border-slate-200 shrink-0" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=User&background=E2E8F0&color=475569';">
                            <div class="min-w-0">
                                <div class="font-bold text-slate-900 text-sm truncate">{{ $emp->full_name ?? 'Pegawai' }}</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">
                                    {{ $emp->employee_code ?? '-' }} &bull; <strong class="text-emerald-700 font-semibold">{{ $emp->department ?? ($emp->position ?? '-') }}</strong>
                                </div>
                            </div>
                        </div>
                        <div class="shrink-0">
                            @if($item->status === 'menunggu')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5 animate-pulse"></span>
                                    Menunggu
                                </span>
                            @elseif($item->status === 'disetujui')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                    <svg class="w-3 h-3 mr-1 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Disetujui
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                    <svg class="w-3 h-3 mr-1 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    Ditolak
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="bg-slate-50/70 rounded-xl p-3 text-xs space-y-1.5 border border-slate-100">
                        <div class="flex items-center justify-between text-slate-600">
                            <span class="text-slate-400 text-[11px]">Izin Lembur:</span>
                            <span class="font-mono font-bold text-slate-800">{{ substr($item->jam_mulai, 0, 5) }} &mdash; {{ substr($item->jam_selesai, 0, 5) }} WIB ({{ $durasiIzin }} Jam)</span>
                        </div>
                        @if($durasiAktual !== null)
                        <div class="flex items-center justify-between text-slate-600">
                            <span class="text-slate-400 text-[11px]">Realisasi Pulang:</span>
                            <span class="font-mono font-bold {{ (float)$item->durasi_aktual < (float)$item->durasi_jam ? 'text-amber-700' : 'text-emerald-700' }}">
                                {{ substr($item->jam_pulang_aktual, 0, 5) }} WIB (Riil: {{ $durasiAktual }} Jam{{ (float)$item->durasi_aktual < (float)$item->durasi_jam ? ' - Selesai Cepat' : '' }})
                            </span>
                        </div>
                        @endif
                        <div class="flex items-center justify-between text-slate-600">
                            <span class="text-slate-400 text-[11px]">Tanggal:</span>
                            <span class="font-medium text-slate-800">{{ \Carbon\Carbon::parse($item->tanggal)->locale('id')->translatedFormat('d M Y') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-slate-600">
                            <span class="text-slate-400 text-[11px]">Upah Lembur:</span>
                            @if($durasiAktual !== null)
                                <span class="font-mono font-bold text-slate-900">Rp {{ number_format($estimatedPay, 0, ',', '.') }} <span class="text-[10px] text-slate-400 font-normal">({{ $durasiDibayar }} Jam)</span></span>
                            @else
                                <span class="font-mono font-bold text-slate-500">Maks. Rp {{ number_format((float)$item->durasi_jam * $hourlyRate, 0, ',', '.') }} <span class="text-[10px] text-amber-600 font-normal">(Menunggu Pulang)</span></span>
                            @endif
                        </div>
                    </div>

                    <div>
                        <span class="text-[10px] text-slate-400 uppercase font-bold tracking-wider block mb-1">Uraian Pekerjaan:</span>
                        <p class="text-xs text-slate-800 font-medium leading-relaxed">{{ $item->keterangan_pekerjaan }}</p>
                        @if($item->catatan_hrd)
                            <div class="mt-1 text-[11px] text-slate-500 italic">
                                Catatan HRD: {{ $item->catatan_hrd }}
                            </div>
                        @endif
                    </div>

                    @if($item->status === 'menunggu')
                        <div class="flex items-center space-x-2 pt-2 border-t border-slate-100">
                            <form id="approve-form-m-{{ $item->id }}" method="POST" action="{{ route('hrd.approval-lembur.approve', $item->id) }}" class="flex-1">
                                @csrf
                                <button type="button" onclick="confirmApprove('approve-form-m-{{ $item->id }}', '{{ addslashes($emp->full_name ?? 'karyawan') }}', '{{ $durasiIzin }}', 'Rp {{ number_format((float)$item->durasi_jam * $hourlyRate, 0, ',', '.') }}')" class="w-full py-2 bg-[#11763e] hover:bg-[#0a4520] text-white text-xs font-bold rounded-xl transition-all shadow-xs flex items-center justify-center space-x-1 cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    <span>Setujui</span>
                                </button>
                            </form>
                            <button type="button" onclick="openRejectModal({{ $item->id }}, '{{ addslashes($emp->full_name ?? 'karyawan') }}')" class="flex-1 py-2 bg-white hover:bg-rose-50 text-rose-600 border border-rose-200 text-xs font-bold rounded-xl transition-all flex items-center justify-center space-x-1 cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                <span>Tolak</span>
                            </button>
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-400">
                    <p class="text-xs">Belum ada pengajuan lembur pada filter ini.</p>
                </div>
            @endforelse
        </div>

        <!-- Desktop Table (Layar md ke atas) -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600 border-collapse">
                <thead class="bg-slate-50/80 text-[11px] uppercase text-slate-400 font-bold border-b border-slate-100 tracking-wider">
                    <tr>
                        <th class="px-5 py-4">Karyawan</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4">Waktu & Durasi</th>
                        <th class="px-5 py-4">Uraian Pekerjaan</th>
                        <th class="px-5 py-4 text-right">Estimasi Upah</th>
                        <th class="px-5 py-4 text-center">Status</th>
                        <th class="px-5 py-4 text-center">Tindakan HRD</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($overtimes as $item)
                        @php
                            $emp = $item->employee;
                            $avatar = ($emp && $emp->photo)
                                ? \Illuminate\Support\Facades\Storage::url($emp->photo)
                                : 'https://ui-avatars.com/api/?name='.urlencode($emp->full_name ?? 'Pegawai').'&background=E2E8F0&color=475569';
                            $estimatedPay = (float) $item->durasi_dibayar * $hourlyRate;
                            $durasiIzin = (float)$item->durasi_jam == (int)$item->durasi_jam ? (int)$item->durasi_jam : rtrim(rtrim(number_format($item->durasi_jam, 2, ',', '.'), '0'), ',');
                            $durasiAktual = $item->durasi_aktual !== null ? ((float)$item->durasi_aktual == (int)$item->durasi_aktual ? (int)$item->durasi_aktual : rtrim(rtrim(number_format($item->durasi_aktual, 2, ',', '.'), '0'), ',')) : null;
                            $durasiDibayar = (float)$item->durasi_dibayar == (int)$item->durasi_dibayar ? (int)$item->durasi_dibayar : rtrim(rtrim(number_format($item->durasi_dibayar, 2, ',', '.'), '0'), ',');
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <!-- Karyawan -->
                            <td class="px-5 py-4">
                                <div class="flex items-center space-x-3">
                                    <img src="{{ $avatar }}" alt="{{ $emp->full_name ?? '-' }}" class="w-10 h-10 rounded-full object-cover border border-slate-200/90 shadow-2xs shrink-0" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=User&background=E2E8F0&color=475569';">
                                    <div class="min-w-0">
                                        <div class="font-bold text-slate-900 text-xs sm:text-sm truncate">{{ $emp->full_name ?? 'Pegawai Tidak Ditemukan' }}</div>
                                        <div class="text-[11px] text-slate-400 mt-0.5 flex items-center space-x-1.5">
                                            <span class="font-mono text-slate-500 font-medium">{{ $emp->employee_code ?? '-' }}</span>
                                            <span>&bull;</span>
                                            <span class="text-emerald-700 font-semibold">{{ $emp->department ?? ($emp->position ?? '-') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Tanggal -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="font-bold text-slate-800 text-xs">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->locale('id')->translatedFormat('l, d F Y') }}
                                </div>
                                <div class="text-[10px] text-slate-400 mt-0.5 flex items-center space-x-1">
                                    <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span>Diajukan {{ $item->created_at->diffForHumans() }}</span>
                                </div>
                            </td>

                            <!-- Jam & Durasi -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="flex items-center space-x-1.5 font-mono text-xs font-bold text-slate-800">
                                    <span>{{ substr($item->jam_mulai, 0, 5) }}</span>
                                    <span class="text-slate-400">&mdash;</span>
                                    <span>{{ substr($item->jam_selesai, 0, 5) }}</span>
                                    <span class="text-[10px] text-slate-400 font-sans font-normal">WIB</span>
                                </div>
                                <div class="mt-1 flex flex-wrap gap-1 items-center">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200/80">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        Izin: {{ $durasiIzin }} Jam
                                    </span>
                                    @if($durasiAktual !== null)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold {{ (float)$item->durasi_aktual < (float)$item->durasi_jam ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-emerald-50 text-emerald-800 border border-emerald-200' }}">
                                            Riil: {{ $durasiAktual }} Jam {{ (float)$item->durasi_aktual < (float)$item->durasi_jam ? '(Cepat)' : '' }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-medium bg-slate-100 text-slate-500 border border-slate-200">
                                            Menunggu Pulang
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Keterangan Pekerjaan (Bersih & Rapi Tanpa Box Input Palsu) -->
                            <td class="px-5 py-4 max-w-xs">
                                <div class="text-xs text-slate-800 font-medium leading-relaxed">
                                    {{ $item->keterangan_pekerjaan }}
                                </div>
                                @if($item->catatan_hrd)
                                    <div class="mt-1.5 text-[11px] text-slate-500 flex items-start space-x-1">
                                        <span class="font-bold text-slate-600 shrink-0">Catatan HRD:</span>
                                        <span class="italic text-slate-600">{{ $item->catatan_hrd }}</span>
                                    </div>
                                @endif
                            </td>

                            <!-- Estimasi Upah -->
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                @if($durasiAktual !== null)
                                    <div class="font-mono text-xs sm:text-sm font-bold text-slate-900 tracking-tight">
                                        Rp {{ number_format($estimatedPay, 0, ',', '.') }}
                                    </div>
                                    <div class="text-[10px] text-slate-400 mt-0.5 font-medium">
                                        {{ $durasiDibayar }} jam &times; Rp {{ number_format($hourlyRate, 0, ',', '.') }}
                                    </div>
                                @else
                                    <div class="font-mono text-xs sm:text-sm font-semibold text-slate-500 tracking-tight">
                                        Maks. Rp {{ number_format((float)$item->durasi_jam * $hourlyRate, 0, ',', '.') }}
                                    </div>
                                    <div class="text-[10px] text-amber-600 mt-0.5 font-medium">
                                        Maks. {{ $durasiIzin }} jam (Menunggu Pulang)
                                    </div>
                                @endif
                            </td>

                            <!-- Status -->
                            <td class="px-5 py-4 text-center whitespace-nowrap">
                                @if($item->status === 'menunggu')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200 shadow-2xs">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5 animate-pulse"></span>
                                        Menunggu
                                    </span>
                                @elseif($item->status === 'disetujui')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 shadow-2xs">
                                        <svg class="w-3.5 h-3.5 mr-1 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        Disetujui
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200 shadow-2xs">
                                        <svg class="w-3.5 h-3.5 mr-1 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        Ditolak
                                    </span>
                                @endif
                            </td>

                            <!-- Tindakan HRD -->
                            <td class="px-5 py-4 text-center whitespace-nowrap">
                                @if($item->status === 'menunggu')
                                    <div class="flex items-center justify-center space-x-1.5">
                                        <!-- Tombol Setujui -->
                                        <form id="approve-form-d-{{ $item->id }}" method="POST" action="{{ route('hrd.approval-lembur.approve', $item->id) }}">
                                            @csrf
                                            <button type="button" onclick="confirmApprove('approve-form-d-{{ $item->id }}', '{{ addslashes($emp->full_name ?? 'karyawan') }}', '{{ $durasiIzin }}', 'Rp {{ number_format((float)$item->durasi_jam * $hourlyRate, 0, ',', '.') }}')" class="px-3 py-1.5 bg-[#11763e] hover:bg-[#0a4520] text-white text-xs font-bold rounded-xl transition-all flex items-center space-x-1 shadow-2xs hover:shadow-xs cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                <span>Setujui</span>
                                            </button>
                                        </form>

                                        <!-- Tombol Tolak Modal Trigger -->
                                        <button type="button" onclick="openRejectModal({{ $item->id }}, '{{ addslashes($emp->full_name ?? 'karyawan') }}')" class="px-3 py-1.5 bg-white hover:bg-rose-50 text-rose-600 border border-rose-200 hover:border-rose-300 text-xs font-bold rounded-xl transition-all flex items-center space-x-1 cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                            <span>Tolak</span>
                                        </button>
                                    </div>
                                @elseif($item->status === 'disetujui')
                                    <div class="text-[11px] text-slate-500">
                                        <div class="font-medium text-slate-700">Disetujui <span class="font-bold text-slate-800">{{ $item->approved_at ? \Carbon\Carbon::parse($item->approved_at)->locale('id')->diffForHumans() : '' }}</span></div>
                                        <div class="text-[10px] text-slate-400 mt-0.5">oleh {{ $item->approver->nama ?? 'HRD' }}</div>
                                    </div>
                                @else
                                    <div class="text-[11px] text-slate-500">
                                        <div class="font-medium text-slate-700">Ditolak <span class="font-bold text-slate-800">{{ $item->approved_at ? \Carbon\Carbon::parse($item->approved_at)->locale('id')->diffForHumans() : '' }}</span></div>
                                        <div class="text-[10px] text-slate-400 mt-0.5">oleh {{ $item->approver->nama ?? 'HRD' }}</div>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-slate-400">
                                <div class="w-12 h-12 mx-auto mb-3 bg-slate-100 rounded-2xl flex items-center justify-center text-slate-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div class="font-bold text-slate-700 text-sm">Belum Ada Pengajuan Lembur</div>
                                <p class="text-xs text-slate-400 mt-1">Belum ada karyawan yang mengajukan jam kerja lembur pada filter ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($overtimes->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $overtimes->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Tolak Pengajuan Lembur -->
<div id="reject-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs hidden p-4 transition-opacity duration-200" onclick="closeRejectModal()">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 transform transition-all duration-200 scale-100" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between pb-3.5 border-b border-slate-100 mb-4">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-2xl bg-rose-50 border border-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-900">Tolak Pengajuan Lembur</h3>
                    <p class="text-[11px] text-slate-400">Pengajuan lembur akan ditandai ditolak</p>
                </div>
            </div>
            <button type="button" onclick="closeRejectModal()" class="text-slate-400 hover:text-slate-700 p-1.5 hover:bg-slate-100 rounded-xl transition-colors cursor-pointer" aria-label="Tutup">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <form id="reject-form" method="POST" action="">
            @csrf
            <div class="bg-amber-50/70 border border-amber-200/80 rounded-2xl p-3 mb-4 text-xs text-amber-900 flex items-start space-x-2 leading-relaxed">
                <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span id="reject-modal-desc">Berikan catatan alasan mengapa pengajuan lembur ditolak.</span>
            </div>

            <div class="mb-5">
                <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">
                    Alasan Penolakan <span class="text-rose-500">*</span>
                </label>
                <textarea name="catatan_hrd" id="reject-catatan-input" rows="3" required placeholder="Contoh: Pekerjaan dapat diselesaikan pada jam reguler besok atau kuota lembur telah melampaui batas..." class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-3 text-xs text-slate-800 focus:bg-white focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 outline-none transition-all resize-none leading-relaxed"></textarea>
            </div>

            <div class="flex items-center justify-end space-x-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeRejectModal()" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl transition-all shadow-md shadow-rose-900/10 flex items-center space-x-1.5 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    <span>Tolak Pengajuan</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function confirmApprove(formId, employeeName, durasiJam, upahEst) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Setujui Pengajuan Lembur?',
            html: `
                <div class="text-left bg-slate-50 border border-slate-200/90 rounded-2xl p-4 my-3 space-y-2.5">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500 font-medium">Karyawan:</span>
                        <span class="font-bold text-slate-900">${employeeName}</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500 font-medium">Durasi Izin:</span>
                        <span class="font-bold text-emerald-800 bg-emerald-100/70 border border-emerald-300 px-2 py-0.5 rounded-full">${durasiJam} Jam</span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500 font-medium">Estimasi Maks. Upah:</span>
                        <span class="font-bold font-mono text-slate-900">${upahEst}</span>
                    </div>
                    <div class="pt-2 border-t border-slate-200 text-[11px] text-slate-500 flex items-start space-x-1.5 leading-relaxed">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Upah lembur aktual akan dihitung otomatis saat karyawan melakukan presensi absen pulang.</span>
                    </div>
                </div>
            `,
            icon: 'question',
            iconColor: '#11763e',
            showCancelButton: true,
            confirmButtonColor: '#11763e',
            cancelButtonColor: '#64748b',
            confirmButtonText: '<div class="flex items-center space-x-1.5"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>Ya, Setujui Lembur</span></div>',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            focusConfirm: false,
            customClass: {
                popup: 'rounded-3xl shadow-2xl border border-slate-100 p-6',
                title: 'text-lg font-bold text-slate-900',
                confirmButton: 'rounded-xl font-bold px-5 py-2.5 text-xs shadow-md shadow-emerald-900/10 cursor-pointer',
                cancelButton: 'rounded-xl font-bold px-5 py-2.5 text-xs text-slate-700 bg-slate-100 hover:bg-slate-200 border-0 cursor-pointer'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(formId).submit();
            }
        });
    } else {
        if (confirm('Apakah Anda yakin menyetujui lembur untuk ' + employeeName + ' (' + durasiJam + ' Jam)?')) {
            document.getElementById(formId).submit();
        }
    }
}

function openRejectModal(id, employeeName) {
    const modal = document.getElementById('reject-modal');
    const form = document.getElementById('reject-form');
    const desc = document.getElementById('reject-modal-desc');
    const input = document.getElementById('reject-catatan-input');

    form.action = "{{ url('hrd/approval-lembur') }}/" + id + "/reject";
    desc.innerHTML = "Berikan catatan alasan penolakan lembur untuk <strong>" + employeeName + "</strong>.";
    if (input) input.value = '';

    modal.classList.remove('hidden');
    setTimeout(() => {
        if (input) input.focus();
    }, 100);
}

function closeRejectModal() {
    const modal = document.getElementById('reject-modal');
    if (modal) modal.classList.add('hidden');
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeRejectModal();
    }
});
</script>
@endsection
