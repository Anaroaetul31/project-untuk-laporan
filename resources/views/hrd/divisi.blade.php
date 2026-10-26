@extends('layouts.app')

@section('content')
<div class="space-y-4 sm:space-y-6 pb-10">
    <!-- Banner -->
    <div class="relative bg-[#11763e] rounded-2xl p-5 sm:p-8 overflow-hidden shadow-lg mb-4 sm:mb-6">
        <!-- Animated Decorative Squares -->
        <div class="banner-sq-1 absolute top-6 left-1/2 w-12 h-12 rounded-lg border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-2 absolute top-14 left-[55%] w-7 h-7 rounded-md border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-3 absolute bottom-6 left-[48%] w-16 h-16 rounded-xl border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-4 absolute bottom-10 left-[60%] w-8 h-8 rounded-lg border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <!-- Animated Geometric Circles -->
        <div class="banner-circle-pulse absolute -top-32 -right-20 w-[500px] h-[500px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute top-4 right-20 w-64 h-64 rounded-full border-[12px] border-white/5 pointer-events-none hidden sm:block"></div>
        <div class="banner-circle-pulse absolute -bottom-48 left-1/4 w-[480px] h-[480px] rounded-full bg-black/5 pointer-events-none" style="animation-delay:3.5s"></div>

        <!-- Top Badge -->
        <div class="relative z-10 mb-3 sm:mb-5">
            <span class="bg-black/20 text-emerald-50 px-3 py-1 sm:px-4 sm:py-1.5 rounded-full text-[10px] sm:text-[11px] font-semibold tracking-wide inline-flex items-center leading-tight">
                Departemen & Unit Kerja &bull; Tahun Operasional {{ date('Y') }}
            </span>
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 lg:gap-8 w-full">
            <!-- Left: Title & Description -->
            <div class="w-full lg:w-auto flex-1 pr-0 lg:pr-8">
                <h1 class="text-2xl sm:text-3xl lg:text-[32px] font-extrabold text-white mb-2 sm:mb-3 tracking-tight leading-tight">Data Divisi</h1>
                <div class="text-emerald-50/90 text-xs sm:text-[14px] font-normal leading-relaxed max-w-xl mb-4 sm:mb-7">
                    Kelola departemen, unit kerja, pimpinan divisi, dan distribusi pegawai di lingkungan perusahaan secara terpadu.
                </div>
                <div class="flex flex-wrap items-center gap-4 sm:gap-6 text-xs sm:text-[12px] text-emerald-100 font-medium">
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-emerald-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        <span>{{ $totalAktif }} Divisi Aktif (Total {{ $totalDivisi }})</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-emerald-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <span>{{ $totalPegawai }} Pegawai Terdaftar</span>
                    </div>
                </div>
            </div>

            <!-- Right: Action Buttons -->
            <div class="shrink-0 flex flex-col space-y-3 sm:space-y-4 w-full lg:w-[320px]">
                <div class="flex flex-col sm:flex-row space-y-2.5 sm:space-y-0 sm:space-x-3 w-full">
                    <button type="button" onclick="openAddModal()" class="flex-1 flex justify-center items-center space-x-2 bg-white text-emerald-900 hover:bg-emerald-50 px-4 py-2.5 sm:py-3 rounded-xl text-xs sm:text-[13px] font-bold transition-all shadow-sm cursor-pointer">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        <span>Tambah Divisi</span>
                    </button>
                    <a href="{{ route('hrd.divisi.export') }}" class="flex-1 flex justify-center items-center space-x-2 bg-black/20 text-white hover:bg-black/30 border border-white/20 px-4 py-2.5 sm:py-3 rounded-xl text-xs sm:text-[13px] font-bold transition-all cursor-pointer">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        <span>Export Excel (.xlsx)</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 rounded-xl text-xs font-semibold flex items-center space-x-3 shadow-sm animate-fade-in">
            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3.5 rounded-xl text-xs font-semibold flex items-center space-x-3 shadow-sm animate-fade-in">
            <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-800 p-4 rounded-xl text-xs space-y-1 shadow-sm">
            <div class="font-bold">Terjadi kesalahan pada input:</div>
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Data Table Card -->
    <div class="bg-white rounded-2xl p-4 sm:p-6 border border-slate-200 shadow-sm">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4 sm:mb-6 gap-3 sm:gap-4">
            <h2 class="text-lg sm:text-xl font-bold text-slate-800 flex items-center">
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center mr-2.5 sm:mr-3 shrink-0">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <span>Daftar Divisi & Departemen</span>
            </h2>

            <!-- Search and Filter -->
            <form id="filter-form-divisi" action="{{ route('hrd.divisi') }}" method="GET" class="flex flex-wrap items-center gap-2 sm:gap-3 w-full md:w-auto">
                <div class="relative flex-1 min-w-[180px] sm:min-w-[200px] md:w-64">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="search" name="search" id="input-search-divisi" value="{{ request('search') }}" onsearch="if(!this.value) document.getElementById('filter-form-divisi').submit()" placeholder="Cari nama atau kode divisi..." class="w-full bg-slate-50 border border-slate-200 text-slate-700 text-xs rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 block pl-9 pr-3 py-2 sm:py-2.5 transition-colors">
                </div>
                
                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <!-- Custom Status Dropdown -->
                    <div class="relative custom-status-dropdown flex-1 sm:flex-none">
                        <input type="hidden" name="status" id="input-status-divisi" value="{{ request('status') }}">
                        <button type="button" onclick="toggleStatusDropdown(event)" class="w-full sm:w-auto h-[38px] px-3.5 bg-slate-50 hover:bg-slate-100/80 border border-slate-200 hover:border-slate-300 text-slate-700 text-xs font-semibold rounded-xl flex items-center justify-between sm:justify-start space-x-2 transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                            <span id="selected-status-label" class="capitalize">
                                @if(request('status') === 'aktif') Aktif @elseif(request('status') === 'nonaktif') Nonaktif @else Semua Status @endif
                            </span>
                            <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" id="status-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        
                        <!-- Menu Dropdown Cantik (Penuh di mobile, pas di desktop, tidak terpotong) -->
                        <div id="status-menu" class="hidden absolute left-0 right-0 sm:left-auto sm:right-0 top-full mt-1.5 sm:w-40 bg-white rounded-xl shadow-xl border border-slate-100 py-1.5 z-50 text-xs animation-fade-in">
                            <button type="button" onclick="selectStatus('')" class="w-full text-left px-3.5 py-2 hover:bg-emerald-50 hover:text-emerald-800 flex items-center justify-between {{ !request('status') ? 'font-bold text-emerald-700 bg-emerald-50/60' : 'text-slate-700' }}">
                                <span>Semua Status</span>
                                @if(!request('status'))
                                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                @endif
                            </button>
                            <button type="button" onclick="selectStatus('aktif')" class="w-full text-left px-3.5 py-2 hover:bg-emerald-50 hover:text-emerald-800 flex items-center justify-between {{ request('status') === 'aktif' ? 'font-bold text-emerald-700 bg-emerald-50/60' : 'text-slate-700' }}">
                                <div class="flex items-center space-x-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    <span>Aktif</span>
                                </div>
                                @if(request('status') === 'aktif')
                                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                @endif
                            </button>
                            <button type="button" onclick="selectStatus('nonaktif')" class="w-full text-left px-3.5 py-2 hover:bg-emerald-50 hover:text-emerald-800 flex items-center justify-between {{ request('status') === 'nonaktif' ? 'font-bold text-emerald-700 bg-emerald-50/60' : 'text-slate-700' }}">
                                <div class="flex items-center space-x-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                    <span>Nonaktif</span>
                                </div>
                                @if(request('status') === 'nonaktif')
                                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                @endif
                            </button>
                        </div>
                    </div>

                    @if(request('search') || request('status'))
                        <a href="{{ route('hrd.divisi') }}" class="h-[38px] px-3 bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-700 rounded-xl text-xs font-semibold transition-colors shrink-0 flex items-center justify-center space-x-1" title="Reset Filter">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            <span class="hidden sm:inline">Reset</span>
                        </a>
                    @endif
                </div>
            </form>
        </div>
        
        <!-- Mobile Card List View (Tampil rapi, modern, dan tidak terpotong di HP) -->
        <div class="block md:hidden space-y-3.5 p-1">
            @forelse($divisis as $index => $item)
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-4 sm:p-5 transition-all hover:border-emerald-300 flex flex-col justify-between">
                    <!-- 1. Header: Nama Divisi & Status -->
                    <div class="flex items-start justify-between gap-3 pb-3 border-b border-slate-100">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <span class="text-[11px] font-bold text-slate-400 font-mono">#{{ $index + 1 }}</span>
                                <h3 class="font-bold text-slate-800 text-[14px] leading-snug">{{ $item->nama_divisi }}</h3>
                            </div>
                            @if($item->deskripsi)
                                <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">{{ $item->deskripsi }}</p>
                            @endif
                        </div>
                        @if($item->status === 'aktif')
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 shrink-0 whitespace-nowrap shadow-2xs">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 shrink-0 whitespace-nowrap">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                Nonaktif
                            </span>
                        @endif
                    </div>

                    <!-- 2. Body Info: Kode Divisi & Jumlah Pegawai -->
                    <div class="grid grid-cols-2 gap-2.5 py-3">
                        <div class="bg-slate-50/80 border border-slate-100 rounded-xl p-3 flex flex-col justify-between">
                            <span class="text-[9.5px] uppercase font-bold text-slate-400 tracking-wider block mb-1.5">Kode Divisi</span>
                            <div>
                                <span class="bg-white text-slate-700 font-mono text-xs px-2.5 py-1 rounded-lg font-semibold border border-slate-200 shadow-2xs inline-block">
                                    {{ $item->kode_divisi }}
                                </span>
                            </div>
                        </div>
                        <div class="bg-slate-50/80 border border-slate-100 rounded-xl p-3 flex flex-col justify-between">
                            <span class="text-[9.5px] uppercase font-bold text-slate-400 tracking-wider block mb-1.5">Jumlah Pegawai</span>
                            <div class="inline-flex items-center text-xs font-bold {{ $item->total_pegawai > 0 ? 'text-emerald-700' : 'text-slate-500' }}">
                                <svg class="w-4 h-4 mr-1.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                <span>{{ $item->total_pegawai }} Orang</span>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Footer: Penanggung Jawab & Tombol Aksi -->
                    <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 mt-0.5">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center text-xs font-bold shrink-0 border border-emerald-200/60 shadow-2xs">
                                {{ strtoupper(substr($item->kepala_divisi ?? 'D', 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <div class="text-[9.5px] uppercase font-bold text-slate-400 tracking-wider">Penanggung Jawab</div>
                                <div class="font-bold text-slate-800 text-[13px] leading-snug">{{ $item->kepala_divisi ?: '-' }}</div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-2 shrink-0 pt-1 sm:pt-0 border-t border-dashed border-slate-100 sm:border-0">
                            <button type="button" 
                                    onclick='openEditModal(@json($item))'
                                    class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/80 rounded-xl transition-all cursor-pointer shadow-2xs">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                <span>Ubah</span>
                            </button>
                            <button type="button" 
                                    onclick="openDeleteModal('{{ $item->id }}', '{{ addslashes($item->nama_divisi) }}', {{ $item->total_pegawai }})"
                                    class="w-8 h-8 text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200/80 rounded-xl transition-all flex items-center justify-center cursor-pointer shadow-2xs shrink-0" 
                                    title="Hapus Divisi">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-slate-500 font-medium">
                    <div class="text-sm font-bold text-slate-700">Belum ada data divisi yang ditemukan</div>
                    <p class="text-xs text-slate-400 mt-1">Gunakan tombol "Tambah Divisi" di atas untuk menambahkan divisi baru.</p>
                </div>
            @endforelse
        </div>

        <!-- Desktop Table View (Tetap 100% Utuh Asli) -->
        <div class="hidden md:block overflow-x-auto -mx-4 sm:mx-0 px-4 sm:px-0">
            <table class="w-full min-w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-[10px] uppercase tracking-wider text-slate-400 bg-slate-50/50">
                        <th class="py-3.5 font-bold px-4 w-12 text-center">No</th>
                        <th class="py-3.5 font-bold px-4">Nama Divisi</th>
                        <th class="py-3.5 font-bold px-4">Kode Divisi</th>
                        <th class="py-3.5 font-bold px-4">Kepala / Penanggung Jawab</th>
                        <th class="py-3.5 font-bold px-4">Jumlah Pegawai</th>
                        <th class="py-3.5 font-bold px-4 text-center">Status</th>
                        <th class="py-3.5 font-bold px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-slate-100">
                    @forelse($divisis as $index => $item)
                        <tr class="hover:bg-slate-50/70 transition-colors group">
                            <td class="py-4 px-4 text-center text-xs font-semibold text-slate-400">{{ $index + 1 }}</td>
                            <td class="py-4 px-4">
                                <div class="font-bold text-slate-800">{{ $item->nama_divisi }}</div>
                                @if($item->deskripsi)
                                    <div class="text-[11px] text-slate-400 max-w-xs truncate mt-0.5">{{ $item->deskripsi }}</div>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                <span class="bg-slate-100 text-slate-700 font-mono text-xs px-2.5 py-1 rounded-md font-semibold border border-slate-200">
                                    {{ $item->kode_divisi }}
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                <div class="flex items-center space-x-2 text-xs font-medium text-slate-700">
                                    <div class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-[10px] font-bold">
                                        {{ substr($item->kepala_divisi ?? 'D', 0, 1) }}
                                    </div>
                                    <span>{{ $item->kepala_divisi ?: '-' }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-4">
                                <span class="inline-flex items-center text-xs font-semibold px-2.5 py-1 rounded-full {{ $item->total_pegawai > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    {{ $item->total_pegawai }} Orang
                                </span>
                            </td>
                            <td class="py-4 px-4 text-center">
                                @if($item->status === 'aktif')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400 mr-1.5"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <button type="button" 
                                            onclick='openEditModal(@json($item))'
                                            class="p-2 text-slate-500 hover:text-emerald-700 hover:bg-emerald-50 rounded-lg transition-colors" 
                                            title="Edit Divisi">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <button type="button" 
                                            onclick="openDeleteModal('{{ $item->id }}', '{{ addslashes($item->nama_divisi) }}', {{ $item->total_pegawai }})"
                                            class="p-2 text-slate-500 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition-colors" 
                                            title="Hapus Divisi">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-500 font-medium">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mb-3">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                    </div>
                                    <div class="text-sm font-bold text-slate-700">Belum ada data divisi yang ditemukan</div>
                                    <p class="text-xs text-slate-400 mt-1">Gunakan tombol "Tambah Divisi" di atas untuk menambahkan divisi baru.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500 font-medium">
            <span>Menampilkan <strong>{{ $divisis->firstItem() ?? 0 }}</strong> - <strong>{{ $divisis->lastItem() ?? 0 }}</strong> dari <strong>{{ $divisis->total() }}</strong> data divisi</span>
            <div class="flex items-center space-x-1">
                {{ $divisis->links('pagination::tailwind') }}
            </div>
        </div>
    </div>
</div>

<!-- STYLING UNTUK POPUP MODAL -->
<style>
    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 50;
        background-color: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }
    .modal-box {
        width: 100% !important;
        max-width: 520px !important;
        background: #ffffff !important;
        border-radius: 1.25rem !important;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35) !important;
        border: 1px solid #e2e8f0 !important;
        padding: 1.75rem !important;
        margin: auto !important;
        animation: modalZoomIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .modal-box-delete {
        width: 100% !important;
        max-width: 420px !important;
    }
    @keyframes modalZoomIn {
        from {
            opacity: 0;
            transform: scale(0.95) translateY(10px);
        }
        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }
</style>

<!-- MODAL TAMBAH DIVISI -->
<div id="modal-add" class="modal-overlay">
    <div class="modal-box">
        <div class="flex justify-between items-center mb-5 pb-4 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-800 flex items-center">
                <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center mr-2.5 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                </span>
                Tambah Divisi Baru
            </h3>
            <button type="button" onclick="closeAddModal()" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <form action="{{ route('hrd.divisi.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Divisi <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_divisi" required placeholder="Contoh: Divisi Teknologi Informasi" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 px-3.5 py-2.5 outline-none transition-colors">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kode Divisi <span class="text-rose-500">*</span></label>
                    <input type="text" name="kode_divisi" required placeholder="Contoh: DIV-IT" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 px-3.5 py-2.5 outline-none transition-colors uppercase font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Status <span class="text-rose-500">*</span></label>
                    <select name="status" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 px-3.5 py-2.5 outline-none transition-colors cursor-pointer">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Kepala / Pimpinan Divisi</label>
                <input type="text" name="kepala_divisi" placeholder="Contoh: Ir. Budi Santoso" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 px-3.5 py-2.5 outline-none transition-colors">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi / Ruang Lingkup</label>
                <textarea name="deskripsi" rows="3" placeholder="Tuliskan deskripsi peran dan ruang lingkup divisi..." class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 p-3 outline-none transition-colors resize-none"></textarea>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end space-x-2">
                <button type="button" onclick="closeAddModal()" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-[#11763e] hover:bg-emerald-800 text-white font-bold text-xs rounded-xl transition-colors shadow-sm">Simpan Divisi</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT DIVISI -->
<div id="modal-edit" class="modal-overlay">
    <div class="modal-box">
        <div class="flex justify-between items-center mb-5 pb-4 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-800 flex items-center">
                <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center mr-2.5 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                </span>
                Edit Data Divisi
            </h3>
            <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>

        <form id="form-edit-divisi" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Divisi <span class="text-rose-500">*</span></label>
                <input type="text" id="edit-nama" name="nama_divisi" required class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 px-3.5 py-2.5 outline-none transition-colors">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kode Divisi <span class="text-rose-500">*</span></label>
                    <input type="text" id="edit-kode" name="kode_divisi" required class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 px-3.5 py-2.5 outline-none transition-colors uppercase font-mono">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Status <span class="text-rose-500">*</span></label>
                    <select id="edit-status" name="status" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 px-3.5 py-2.5 outline-none transition-colors cursor-pointer">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Kepala / Pimpinan Divisi</label>
                <input type="text" id="edit-kepala" name="kepala_divisi" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 px-3.5 py-2.5 outline-none transition-colors">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi / Ruang Lingkup</label>
                <textarea id="edit-deskripsi" name="deskripsi" rows="3" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs rounded-xl focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 p-3 outline-none transition-colors resize-none"></textarea>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end space-x-2">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-colors">Batal</button>
                <button type="submit" class="px-5 py-2.5 bg-[#11763e] hover:bg-emerald-800 text-white font-bold text-xs rounded-xl transition-colors shadow-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL HAPUS DIVISI -->
<div id="modal-delete" class="modal-overlay">
    <div class="modal-box modal-box-delete">
        <div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mx-auto mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
        </div>
        <h3 class="text-base font-bold text-slate-800 text-center mb-1">Konfirmasi Hapus Divisi</h3>
        <p class="text-xs text-slate-500 text-center mb-5 leading-relaxed" id="delete-message">Apakah Anda yakin ingin menghapus divisi ini?</p>

        <form id="form-delete-divisi" method="POST">
            @csrf
            @method('DELETE')
            <div class="flex items-center space-x-3">
                <button type="button" onclick="closeDeleteModal()" class="flex-1 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-colors">Batal</button>
                <button type="submit" id="btn-submit-delete" class="flex-1 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl transition-colors shadow-sm">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openAddModal() {
        const el = document.getElementById('modal-add');
        if (el) el.style.display = 'flex';
    }
    function closeAddModal() {
        const el = document.getElementById('modal-add');
        if (el) el.style.display = 'none';
    }

    function openEditModal(data) {
        document.getElementById('edit-nama').value = data.nama_divisi || '';
        document.getElementById('edit-kode').value = data.kode_divisi || '';
        document.getElementById('edit-status').value = data.status || 'aktif';
        document.getElementById('edit-kepala').value = data.kepala_divisi || '';
        document.getElementById('edit-deskripsi').value = data.deskripsi || '';

        const form = document.getElementById('form-edit-divisi');
        form.action = `/hrd/divisi/${data.id}`;

        const el = document.getElementById('modal-edit');
        if (el) el.style.display = 'flex';
    }
    function closeEditModal() {
        const el = document.getElementById('modal-edit');
        if (el) el.style.display = 'none';
    }

    function openDeleteModal(id, name, totalEmployees) {
        const form = document.getElementById('form-delete-divisi');
        form.action = `/hrd/divisi/${id}`;

        const msg = document.getElementById('delete-message');
        const btn = document.getElementById('btn-submit-delete');

        if (totalEmployees > 0) {
            msg.innerHTML = `Divisi <strong>"${name}"</strong> saat ini masih memiliki <strong>${totalEmployees} pegawai</strong>. Anda tidak dapat menghapusnya sebelum memindahkan pegawai terkait ke divisi lain.`;
            btn.disabled = true;
            btn.classList.add('opacity-50', 'cursor-not-allowed');
        } else {
            msg.innerHTML = `Apakah Anda yakin ingin menghapus divisi <strong>"${name}"</strong>? Tindakan ini tidak dapat dibatalkan.`;
            btn.disabled = false;
            btn.classList.remove('opacity-50', 'cursor-not-allowed');
        }

        const el = document.getElementById('modal-delete');
        if (el) el.style.display = 'flex';
    }
    function closeDeleteModal() {
        const el = document.getElementById('modal-delete');
        if (el) el.style.display = 'none';
    }

    // Custom Status Dropdown Logic
    function toggleStatusDropdown(e) {
        if (e) e.stopPropagation();
        const menu = document.getElementById('status-menu');
        const chevron = document.getElementById('status-chevron');
        if (!menu) return;
        
        const isHidden = menu.classList.contains('hidden');
        if (isHidden) {
            menu.classList.remove('hidden');
            if (chevron) chevron.style.transform = 'rotate(180deg)';
        } else {
            menu.classList.add('hidden');
            if (chevron) chevron.style.transform = 'rotate(0deg)';
        }
    }

    function selectStatus(status) {
        document.getElementById('input-status-divisi').value = status;
        document.getElementById('filter-form-divisi').submit();
    }

    // Close on outside click
    window.addEventListener('click', function(e) {
        if (e.target.id === 'modal-add') closeAddModal();
        if (e.target.id === 'modal-edit') closeEditModal();
        if (e.target.id === 'modal-delete') closeDeleteModal();
        
        const statusDropdown = document.querySelector('.custom-status-dropdown');
        if (statusDropdown && !statusDropdown.contains(e.target)) {
            const menu = document.getElementById('status-menu');
            const chevron = document.getElementById('status-chevron');
            if (menu) menu.classList.add('hidden');
            if (chevron) chevron.style.transform = 'rotate(0deg)';
        }
    });

    // Close on Escape key
    window.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeAddModal();
            closeEditModal();
            closeDeleteModal();
            const menu = document.getElementById('status-menu');
            const chevron = document.getElementById('status-chevron');
            if (menu) menu.classList.add('hidden');
            if (chevron) chevron.style.transform = 'rotate(0deg)';
        }
    });

    // Pencarian otomatis (live search) saat mengetik & reset otomatis saat dikosongkan
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('input-search-divisi');
        const form = document.getElementById('filter-form-divisi');
        let debounceTimer = null;

        if (searchInput && form) {
            // Tempatkan kursor di akhir input jika sedang memiliki nilai pencarian
            if (searchInput.value) {
                searchInput.focus();
                const len = searchInput.value.length;
                searchInput.setSelectionRange(len, len);
            }

            searchInput.addEventListener('input', function() {
                clearTimeout(debounceTimer);
                if (this.value.trim() === '') {
                    form.submit();
                    return;
                }
                debounceTimer = setTimeout(function() {
                    form.submit();
                }, 400);
            });
        }
    });
</script>
@endpush
@endsection
