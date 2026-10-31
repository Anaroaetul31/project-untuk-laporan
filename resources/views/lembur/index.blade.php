@extends('layouts.app')

@section('content')
<div class="space-y-6 pb-10">

    <!-- Notifikasi Sukses / Error -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold px-4 py-3 rounded-2xl flex items-center space-x-2 shadow-2xs">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold px-4 py-3 rounded-2xl flex items-center space-x-2 shadow-2xs">
            <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-800 text-xs px-4 py-3 rounded-2xl shadow-2xs">
            <div class="font-bold mb-1">Pengajuan belum dapat dikirim:</div>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Banner Header -->
    <div class="relative bg-[#11763e] rounded-2xl p-5 sm:p-8 overflow-hidden shadow-lg mb-6">
        <!-- Animated Decorative Squares -->
        <div class="banner-sq-1 absolute top-6 right-[340px] w-12 h-12 rounded-lg border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-2 absolute top-14 right-[240px] w-7 h-7 rounded-md border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-3 absolute bottom-6 right-[420px] w-16 h-16 rounded-xl border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-4 absolute bottom-10 right-[180px] w-8 h-8 rounded-lg border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <!-- Animated Geometric Circles -->
        <div class="banner-circle-pulse absolute -top-40 -right-24 w-[600px] h-[600px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute top-4 right-20 w-64 h-64 rounded-full border-[12px] border-white/5 pointer-events-none hidden sm:block"></div>
        <div class="banner-circle-pulse absolute -bottom-56 left-1/4 w-[560px] h-[560px] rounded-full bg-black/5 pointer-events-none" style="animation-delay:3.5s"></div>

        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-5">
            <div>
                <span class="bg-black/25 text-emerald-100 px-3.5 py-1 rounded-full text-[11px] font-semibold tracking-wide inline-flex items-center mb-3">
                    Manajemen Waktu Kerja &bull; CV Akses Digital
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight leading-tight mb-2">
                    Pengajuan & Riwayat Lembur
                </h1>
                <p class="text-emerald-100/90 text-xs sm:text-sm max-w-xl leading-relaxed">
                    Ajukan izin lembur tugas lebih awal, pantau persetujuan HRD, dan periksa akumulasi jam lembur riil yang masuk ke slip gaji.
                </p>
            </div>

            <!-- Tombol Trigger Modal Ajukan Lembur -->
            <button type="button" onclick="openModalAjukanLembur()" class="px-5 py-3.5 bg-white hover:bg-emerald-50 text-[#11763e] font-extrabold text-xs sm:text-sm rounded-xl shadow-lg shadow-black/10 hover:shadow-xl hover:scale-[1.02] active:scale-95 transition-all flex items-center space-x-2 shrink-0 cursor-pointer">
                <svg class="w-4 h-4 text-[#11763e]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>Ajukan Lembur Baru</span>
            </button>
        </div>
    </div>

    <!-- 4 Kartu Metrik Ringkasan -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <!-- Card 1: Total Jam Lembur Disetujui -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between text-slate-500 mb-2">
                <span class="text-xs font-bold text-slate-600">Jam Lembur Disetujui</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            <div>
                <div class="flex items-baseline space-x-1.5">
                    <span class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                        {{ (float)$totalApprovedHours == (int)$totalApprovedHours ? (int)$totalApprovedHours : rtrim(rtrim(number_format($totalApprovedHours, 2, ',', '.'), '0'), ',') }}
                    </span>
                    <span class="text-xs font-bold text-slate-400">Jam</span>
                </div>
                <p class="text-[11px] text-emerald-700 font-semibold mt-1">
                    {{ $totalApprovedCount }} Pengajuan Disetujui
                </p>
            </div>
        </div>

        <!-- Card 2: Menunggu Persetujuan -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between text-slate-500 mb-2">
                <span class="text-xs font-bold text-slate-600">Menunggu Review</span>
                <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
            <div>
                <div class="flex items-baseline space-x-1.5">
                    <span class="text-2xl sm:text-3xl font-black {{ $totalPendingCount > 0 ? 'text-amber-600' : 'text-slate-900' }} tracking-tight">
                        {{ $totalPendingCount }}
                    </span>
                    <span class="text-xs font-bold text-slate-400">Pengajuan</span>
                </div>
                <p class="text-[11px] text-slate-400 font-medium mt-1">
                    {{ $totalPendingCount > 0 ? 'Sedang ditinjau HRD' : 'Semua pengajuan selesai' }}
                </p>
            </div>
        </div>

        <!-- Card 3: Estimasi Upah Lembur -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between text-slate-500 mb-2">
                <span class="text-xs font-bold text-slate-600">Estimasi Upah Lembur</span>
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-black text-slate-900 font-mono tracking-tight truncate">
                    Rp {{ number_format($totalEstimatedPay, 0, ',', '.') }}
                </div>
                <p class="text-[11px] text-slate-400 font-medium mt-1">
                    Masuk ke slip gaji periode ini
                </p>
            </div>
        </div>

        <!-- Card 4: Tarif Lembur Resmi -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between text-slate-500 mb-2">
                <span class="text-xs font-bold text-slate-600">Tarif Lembur Kantor</span>
                <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-black text-slate-900 font-mono tracking-tight truncate">
                    Rp {{ number_format($hourlyRate, 0, ',', '.') }}
                </div>
                <p class="text-[11px] text-slate-400 font-medium mt-1">
                    Per jam kerja lembur disetujui
                </p>
            </div>
        </div>
    </div>

    <!-- Filter & Tabel Riwayat Lembur -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <!-- Header & Filter Bar -->
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center space-x-3">
                <div class="p-2.5 bg-emerald-50 text-[#11763e] rounded-xl shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Riwayat Pengajuan Lembur</h3>
                    <p class="text-[11px] text-slate-400">Daftar permohonan lembur dan realisasi jam kepulangan Anda.</p>
                </div>
            </div>

            <!-- Filter Controls -->
            <form method="GET" action="{{ route('lembur.index') }}" id="filter-lembur-form" class="w-full md:w-auto">
                <input type="hidden" name="status" id="filter-status-input" value="{{ $status }}">
                <input type="hidden" name="bulan" id="filter-bulan-input" value="{{ $bulan }}">
                <input type="hidden" name="tahun" id="filter-tahun-input" value="{{ $tahun }}">

                <div class="flex flex-col gap-2 w-full">
                    <!-- Baris 1: Custom Dropdown Status (Menu melayang di dalam card dan rata kanan) -->
                    <div class="relative w-full" id="dropdown-status-wrapper">
                        <button type="button" onclick="toggleCustomFilter('status')" class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3.5 py-2.5 text-slate-700 font-semibold flex items-center justify-between focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-colors">
                            <span>
                                @if($status === 'menunggu') Menunggu Review
                                @elseif($status === 'disetujui') Disetujui
                                @elseif($status === 'ditolak') Ditolak
                                @else Semua Status
                                @endif
                            </span>
                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div id="menu-status" class="hidden absolute left-0 right-0 top-full mt-1.5 bg-white border border-slate-200 rounded-xl shadow-xl z-30 py-1 overflow-hidden">
                            <div onclick="selectFilter('status', '')" class="px-3.5 py-2 text-xs font-semibold hover:bg-slate-50 cursor-pointer {{ empty($status) ? 'bg-emerald-50 text-emerald-800' : 'text-slate-700' }}">Semua Status</div>
                            <div onclick="selectFilter('status', 'menunggu')" class="px-3.5 py-2 text-xs font-semibold hover:bg-slate-50 cursor-pointer {{ $status === 'menunggu' ? 'bg-emerald-50 text-emerald-800' : 'text-slate-700' }}">Menunggu Review</div>
                            <div onclick="selectFilter('status', 'disetujui')" class="px-3.5 py-2 text-xs font-semibold hover:bg-slate-50 cursor-pointer {{ $status === 'disetujui' ? 'bg-emerald-50 text-emerald-800' : 'text-slate-700' }}">Disetujui</div>
                            <div onclick="selectFilter('status', 'ditolak')" class="px-3.5 py-2 text-xs font-semibold hover:bg-slate-50 cursor-pointer {{ $status === 'ditolak' ? 'bg-emerald-50 text-emerald-800' : 'text-slate-700' }}">Ditolak</div>
                        </div>
                    </div>

                    <!-- Baris 2: Bulan & Tahun Sejajar Rapi 50:50 -->
                    <div class="flex items-center gap-2">
                        <!-- Custom Dropdown Bulan -->
                        <div class="relative flex-1" id="dropdown-bulan-wrapper">
                            <button type="button" onclick="toggleCustomFilter('bulan')" class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3 py-2.5 text-slate-700 font-semibold flex items-center justify-between focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-colors">
                                <span class="truncate">{{ \Carbon\Carbon::create(null, (int)$bulan, 1)->locale('id')->translatedFormat('F') }}</span>
                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div id="menu-bulan" class="hidden absolute left-0 right-0 top-full mt-1.5 bg-white border border-slate-200 rounded-xl shadow-xl z-30 py-1 max-h-56 overflow-y-auto">
                                @for($m = 1; $m <= 12; $m++)
                                    @php $bVal = sprintf('%02d', $m); $bName = \Carbon\Carbon::create(null, $m, 1)->locale('id')->translatedFormat('F'); @endphp
                                    <div onclick="selectFilter('bulan', '{{ $bVal }}')" class="px-3.5 py-2 text-xs font-semibold hover:bg-slate-50 cursor-pointer {{ (int)$bulan === $m ? 'bg-emerald-50 text-emerald-800' : 'text-slate-700' }}">{{ $bName }}</div>
                                @endfor
                            </div>
                        </div>

                        <!-- Custom Dropdown Tahun -->
                        <div class="relative flex-1" id="dropdown-tahun-wrapper">
                            <button type="button" onclick="toggleCustomFilter('tahun')" class="w-full bg-slate-50 border border-slate-200 text-xs rounded-xl px-3 py-2.5 text-slate-700 font-semibold flex items-center justify-between focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-colors">
                                <span>{{ $tahun }}</span>
                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div id="menu-tahun" class="hidden absolute left-0 right-0 top-full mt-1.5 bg-white border border-slate-200 rounded-xl shadow-xl z-30 py-1">
                                @for($y = date('Y'); $y >= date('Y') - 2; $y--)
                                    <div onclick="selectFilter('tahun', '{{ $y }}')" class="px-3.5 py-2 text-xs font-semibold hover:bg-slate-50 cursor-pointer {{ (int)$tahun === $y ? 'bg-emerald-50 text-emerald-800' : 'text-slate-700' }}">{{ $y }}</div>
                                @endfor
                            </div>
                        </div>

                        @if($status || (int)$bulan !== (int)date('m') || (int)$tahun !== (int)date('Y'))
                            <a href="{{ route('lembur.index') }}" class="p-2.5 text-slate-400 hover:text-slate-600 bg-slate-50 hover:bg-slate-100 rounded-xl transition-colors shrink-0" title="Reset Filter">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <!-- Tabel Tampilan Desktop (md ke atas) -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600 border-collapse">
                <thead class="bg-slate-50/80 text-[11px] uppercase text-slate-400 font-bold border-b border-slate-100 tracking-wider">
                    <tr>
                        <th class="px-5 py-4">Tanggal Lembur</th>
                        <th class="px-5 py-4">Rencana Jam (Izin)</th>
                        <th class="px-5 py-4">Realisasi Jam Pulang</th>
                        <th class="px-5 py-4">Uraian Tugas Pekerjaan</th>
                        <th class="px-5 py-4 text-right">Estimasi Upah</th>
                        <th class="px-5 py-4 text-center">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($overtimes as $item)
                        @php
                            $durasiIzin = (float)$item->durasi_jam == (int)$item->durasi_jam ? (int)$item->durasi_jam : rtrim(rtrim(number_format($item->durasi_jam, 2, ',', '.'), '0'), ',');
                            $durasiAktual = $item->durasi_aktual !== null ? ((float)$item->durasi_aktual == (int)$item->durasi_aktual ? (int)$item->durasi_aktual : rtrim(rtrim(number_format($item->durasi_aktual, 2, ',', '.'), '0'), ',')) : null;
                            $durasiDibayar = (float)$item->durasi_dibayar == (int)$item->durasi_dibayar ? (int)$item->durasi_dibayar : rtrim(rtrim(number_format($item->durasi_dibayar, 2, ',', '.'), '0'), ',');
                            $upahCair = (float)$item->durasi_dibayar * $hourlyRate;
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <!-- Tanggal -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="font-bold text-slate-900 text-xs">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->locale('id')->translatedFormat('l, d F Y') }}
                                </div>
                                <div class="text-[10px] text-slate-400 mt-0.5">
                                    Diajukan {{ $item->created_at->diffForHumans() }}
                                </div>
                            </td>

                            <!-- Rencana Jam -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                <div class="flex items-center space-x-1.5 font-mono text-xs font-bold text-slate-800">
                                    <span>{{ substr($item->jam_mulai, 0, 5) }}</span>
                                    <span class="text-slate-400">&mdash;</span>
                                    <span>{{ substr($item->jam_selesai, 0, 5) }}</span>
                                    <span class="text-[10px] text-slate-400 font-sans font-normal">WIB</span>
                                </div>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200 mt-1">
                                    Izin: {{ $durasiIzin }} Jam
                                </span>
                            </td>

                            <!-- Realisasi Jam Pulang -->
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if($durasiAktual !== null)
                                    <div class="font-mono text-xs font-bold text-slate-800">
                                        {{ substr($item->jam_pulang_aktual, 0, 5) }} WIB
                                    </div>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold {{ (float)$item->durasi_aktual < (float)$item->durasi_jam ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-emerald-50 text-emerald-800 border border-emerald-200' }} mt-1">
                                        Riil: {{ $durasiAktual }} Jam {{ (float)$item->durasi_aktual < (float)$item->durasi_jam ? '(Cepat)' : '' }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-medium bg-slate-100 text-slate-500 border border-slate-200">
                                        Menunggu Jam Pulang
                                    </span>
                                @endif
                            </td>

                            <!-- Keterangan Pekerjaan -->
                            <td class="px-5 py-4 max-w-xs">
                                <div class="text-xs text-slate-800 font-medium leading-relaxed">
                                    {{ $item->keterangan_pekerjaan }}
                                </div>
                                @if($item->catatan_hrd)
                                    <div class="mt-1 text-[11px] text-slate-500 flex items-start space-x-1">
                                        <strong class="text-slate-600 shrink-0">Catatan HRD:</strong>
                                        <span class="italic text-slate-600">{{ $item->catatan_hrd }}</span>
                                    </div>
                                @endif
                            </td>

                            <!-- Estimasi Upah -->
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                @if($durasiAktual !== null)
                                    <div class="font-mono text-xs sm:text-sm font-bold text-slate-900">
                                        Rp {{ number_format($upahCair, 0, ',', '.') }}
                                    </div>
                                    <div class="text-[10px] text-slate-400 mt-0.5">
                                        {{ $durasiDibayar }} jam &times; Rp {{ number_format($hourlyRate, 0, ',', '.') }}
                                    </div>
                                @else
                                    <div class="font-mono text-xs sm:text-sm font-semibold text-slate-500">
                                        Maks. Rp {{ number_format((float)$item->durasi_jam * $hourlyRate, 0, ',', '.') }}
                                    </div>
                                    <div class="text-[10px] text-amber-600 mt-0.5">
                                        (Maks. {{ $durasiIzin }} jam)
                                    </div>
                                @endif
                            </td>

                            <!-- Status -->
                            <td class="px-5 py-4 text-center whitespace-nowrap">
                                @if($item->status === 'menunggu')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5 animate-pulse"></span>
                                        Menunggu Review
                                    </span>
                                @elseif($item->status === 'disetujui')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                        <svg class="w-3.5 h-3.5 mr-1 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        Disetujui
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        <svg class="w-3.5 h-3.5 mr-1 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        Ditolak
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="px-5 py-4 text-center whitespace-nowrap">
                                @if($item->status === 'menunggu')
                                    <form id="form-cancel-{{ $item->id }}" method="POST" action="{{ route('lembur.destroy', $item->id) }}" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmCancelOvertime('form-cancel-{{ $item->id }}')" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition-colors cursor-pointer" title="Batalkan Pengajuan">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400">&mdash;</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-slate-400">
                                <div class="w-12 h-12 mx-auto mb-3 bg-slate-50 text-slate-400 rounded-2xl flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div class="font-bold text-slate-700 text-sm">Belum Ada Riwayat Lembur</div>
                                <p class="text-xs text-slate-400 mt-1">Anda belum memiliki pengajuan lembur pada filter bulan ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Card View (< md) -->
        <div class="block md:hidden p-4 space-y-3 bg-slate-50/40">
            @forelse($overtimes as $item)
                @php
                    $durasiIzin = (float)$item->durasi_jam == (int)$item->durasi_jam ? (int)$item->durasi_jam : rtrim(rtrim(number_format($item->durasi_jam, 2, ',', '.'), '0'), ',');
                    $durasiAktual = $item->durasi_aktual !== null ? ((float)$item->durasi_aktual == (int)$item->durasi_aktual ? (int)$item->durasi_aktual : rtrim(rtrim(number_format($item->durasi_aktual, 2, ',', '.'), '0'), ',')) : null;
                    $durasiDibayar = (float)$item->durasi_dibayar == (int)$item->durasi_dibayar ? (int)$item->durasi_dibayar : rtrim(rtrim(number_format($item->durasi_dibayar, 2, ',', '.'), '0'), ',');
                    $upahCair = (float)$item->durasi_dibayar * $hourlyRate;
                @endphp
                <div class="bg-white rounded-2xl border border-slate-200 p-4 space-y-3 shadow-2xs">
                    <div class="flex items-center justify-between gap-2">
                        <div class="font-bold text-slate-900 text-xs">
                            {{ \Carbon\Carbon::parse($item->tanggal)->locale('id')->translatedFormat('l, d M Y') }}
                        </div>
                        <div>
                            @if($item->status === 'menunggu')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                    Menunggu
                                </span>
                            @elseif($item->status === 'disetujui')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                    Disetujui
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                    Ditolak
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="bg-slate-50 rounded-xl p-3 text-xs space-y-2 border border-slate-100">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 text-slate-600">
                            <span class="text-slate-400 shrink-0">Rencana Jam:</span>
                            <span class="font-mono font-bold text-slate-800 text-left sm:text-right">{{ substr($item->jam_mulai,0,5) }} - {{ substr($item->jam_selesai,0,5) }} WIB ({{ $durasiIzin }} Jam)</span>
                        </div>
                        @if($durasiAktual !== null)
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 text-slate-600">
                                <span class="text-slate-400 shrink-0">Realisasi Pulang:</span>
                                <span class="font-mono font-bold text-left sm:text-right {{ (float)$item->durasi_aktual < (float)$item->durasi_jam ? 'text-amber-700' : 'text-emerald-700' }}">
                                    {{ substr($item->jam_pulang_aktual,0,5) }} WIB (Riil: {{ $durasiAktual }} Jam)
                                </span>
                            </div>
                        @endif
                        <div class="flex items-center justify-between gap-1 text-slate-600 pt-1 border-t border-slate-200/60">
                            <span class="text-slate-400 shrink-0">Estimasi Upah:</span>
                            <span class="font-mono font-bold text-slate-900 text-right">
                                {{ $durasiAktual !== null ? 'Rp '.number_format($upahCair, 0, ',', '.') : 'Maks. Rp '.number_format((float)$item->durasi_jam * $hourlyRate, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-0.5">Tugas Pekerjaan:</span>
                        <p class="text-xs text-slate-700 font-medium">{{ $item->keterangan_pekerjaan }}</p>
                        @if($item->catatan_hrd)
                            <p class="text-[11px] text-slate-500 italic mt-1">Catatan HRD: {{ $item->catatan_hrd }}</p>
                        @endif
                    </div>

                    @if($item->status === 'menunggu')
                        <div class="pt-2 border-t border-slate-100 flex justify-end">
                            <form id="form-cancel-m-{{ $item->id }}" method="POST" action="{{ route('lembur.destroy', $item->id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmCancelOvertime('form-cancel-m-{{ $item->id }}')" class="px-3 py-1.5 text-rose-600 hover:bg-rose-50 border border-rose-200 rounded-xl text-xs font-bold transition-colors cursor-pointer flex items-center space-x-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    <span>Batalkan Pengajuan</span>
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-400">
                    <p class="text-xs">Belum ada riwayat pengajuan lembur pada filter ini.</p>
                </div>
            @endforelse
        </div>

        @if($overtimes->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $overtimes->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Ajukan Lembur Baru -->
<div id="modal-ajukan-lembur" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs hidden p-4 transition-all" onclick="closeModalAjukanLembur()">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 transform transition-all" onclick="event.stopPropagation()">
        <!-- Modal Header -->
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-[#11763e] flex items-center justify-center shrink-0 border border-emerald-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-900 leading-tight">Formulir Pengajuan Lembur</h3>
                    <p class="text-[11px] text-slate-400">Isi perkiraan waktu dan uraian tugas lembur Anda</p>
                </div>
            </div>
            <button type="button" onclick="closeModalAjukanLembur()" class="text-slate-400 hover:text-slate-600 p-1.5 hover:bg-slate-100 rounded-xl transition-colors cursor-pointer" aria-label="Tutup">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <!-- Form Pengajuan -->
        <form method="POST" action="{{ route('lembur.store') }}">
            @csrf

            <div class="space-y-4 mb-5">
                <!-- Tanggal Lembur -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">
                        Tanggal Lembur <span class="text-rose-500">*</span>
                    </label>
                    <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 font-medium focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all">
                </div>

                <!-- Jam Mulai & Jam Selesai -->
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">
                            Jam Mulai <span class="text-rose-500">*</span>
                        </label>
                        <input type="time" id="input-jam-mulai" name="jam_mulai" value="{{ $jamPulangKantor }}" required onchange="calculateDuration()" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 font-mono font-bold focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all">
                        <span class="text-[10px] text-slate-400 mt-1 block">Standar: Selesai shift reguler</span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">
                            Perkiraan Jam Selesai <span class="text-rose-500">*</span>
                        </label>
                        <input type="time" id="input-jam-selesai" name="jam_selesai" value="20:00" required onchange="calculateDuration()" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 font-mono font-bold focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all">
                        <span class="text-[10px] text-slate-400 mt-1 block">Rencana selesai kerja</span>
                    </div>
                </div>

                <!-- Live Estimasi Box -->
                <div class="bg-emerald-50/70 border border-emerald-200/80 rounded-2xl p-3.5 text-xs flex items-center justify-between">
                    <div>
                        <span class="text-slate-500 text-[11px] block">Estimasi Rencana Lembur:</span>
                        <span id="label-durasi-estimasi" class="font-extrabold text-[#11763e] text-sm">4 Jam</span>
                    </div>
                    <div class="text-right">
                        <span class="text-slate-500 text-[11px] block">Maks. Upah Lembur:</span>
                        <span id="label-upah-estimasi" class="font-mono font-black text-slate-900 text-sm">Rp {{ number_format(4 * $hourlyRate, 0, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Keterangan Pekerjaan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">
                        Uraian Tugas / Alasan Lembur <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="keterangan_pekerjaan" rows="3" required placeholder="Contoh: Menyelesaikan laporan penutupan buku akhir bulan dan rekonsiliasi data inventaris..." class="w-full bg-slate-50 border border-slate-200 rounded-2xl p-3 text-xs text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all resize-none leading-relaxed"></textarea>
                    <span class="text-[10px] text-slate-400 mt-1 block">Jelaskan tugas yang sedang/akan Anda kerjakan untuk pertimbangan persetujuan HRD.</span>
                </div>
            </div>

            <!-- Tombol Aksi Modal -->
            <div class="flex items-center justify-end space-x-2.5 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeModalAjukanLembur()" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl transition-colors cursor-pointer whitespace-nowrap">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 bg-[#11763e] hover:bg-[#0a4520] active:scale-95 text-white font-bold text-xs rounded-xl transition-all shadow-md shadow-emerald-900/15 flex items-center space-x-1.5 cursor-pointer whitespace-nowrap">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>Kirim Pengajuan Lembur</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const hourlyRate = {{ $hourlyRate }};

function openModalAjukanLembur() {
    const modal = document.getElementById('modal-ajukan-lembur');
    if (modal) {
        modal.classList.remove('hidden');
        calculateDuration();
    }
}

function closeModalAjukanLembur() {
    const modal = document.getElementById('modal-ajukan-lembur');
    if (modal) modal.classList.add('hidden');
}

function calculateDuration() {
    const startVal = document.getElementById('input-jam-mulai')?.value;
    const endVal = document.getElementById('input-jam-selesai')?.value;
    const labelDurasi = document.getElementById('label-durasi-estimasi');
    const labelUpah = document.getElementById('label-upah-estimasi');

    if (!startVal || !endVal || !labelDurasi || !labelUpah) return;

    const [startH, startM] = startVal.split(':').map(Number);
    const [endH, endM] = endVal.split(':').map(Number);

    let startMinutes = startH * 60 + startM;
    let endMinutes = endH * 60 + endM;

    if (endMinutes <= startMinutes) {
        endMinutes += 24 * 60; // melewati tengah malam
    }

    const diffMinutes = endMinutes - startMinutes;
    const hours = (diffMinutes / 60).toFixed(1);
    const formattedHours = hours.endsWith('.0') ? parseInt(hours) : hours.replace('.', ',');
    const estimatedPay = Math.round((diffMinutes / 60) * hourlyRate);

    labelDurasi.textContent = formattedHours + ' Jam';
    labelUpah.textContent = 'Rp ' + estimatedPay.toLocaleString('id-ID');
}

function confirmCancelOvertime(formId) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Batalkan Pengajuan Lembur?',
            text: 'Pengajuan lembur yang dibatalkan akan dihapus dari sistem.',
            icon: 'warning',
            iconColor: '#e11d48',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Ya, Batalkan',
            cancelButtonText: 'Kembali',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-3xl shadow-2xl border border-slate-100 p-6',
                title: 'text-lg font-bold text-slate-900',
                confirmButton: 'rounded-xl font-bold px-5 py-2.5 text-xs shadow-md shadow-rose-900/10 cursor-pointer',
                cancelButton: 'rounded-xl font-bold px-5 py-2.5 text-xs text-slate-700 bg-slate-100 hover:bg-slate-200 border-0 cursor-pointer'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(formId).submit();
            }
        });
    } else {
        if (confirm('Apakah Anda yakin ingin membatalkan pengajuan lembur ini?')) {
            document.getElementById(formId).submit();
        }
    }
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeModalAjukanLembur();
        closeAllCustomFilters();
    }
});

function toggleCustomFilter(type) {
    const menu = document.getElementById('menu-' + type);
    const isOpen = !menu.classList.contains('hidden');
    closeAllCustomFilters();
    if (!isOpen) {
        menu.classList.remove('hidden');
    }
}

function closeAllCustomFilters() {
    ['status', 'bulan', 'tahun'].forEach(t => {
        const el = document.getElementById('menu-' + t);
        if (el) el.classList.add('hidden');
    });
}

function selectFilter(type, value) {
    const input = document.getElementById('filter-' + type + '-input');
    if (input) {
        input.value = value;
        document.getElementById('filter-lembur-form').submit();
    }
}

document.addEventListener('click', function(e) {
    if (!e.target.closest('#dropdown-status-wrapper') && !e.target.closest('#dropdown-bulan-wrapper') && !e.target.closest('#dropdown-tahun-wrapper')) {
        closeAllCustomFilters();
    }
});
</script>
@endsection
