@extends('layouts.app')

@section('title', 'Tiket')

@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/2.0.3/css/dataTables.tailwindcss.css">

<style>
    .dark .dt-search input, .dark .dt-length select {
        background-color: var(--color-primary-950) !important;
        border-color: var(--color-primary-800) !important;
        color: white !important;
    }
    .dt-search input:focus, .dt-length select:focus {
        border-color: var(--color-accent) !important;
        outline: none !important;
        box-shadow: 0 0 0 1px var(--color-accent) !important;
    }
    div.dt-container .dt-paging .dt-paging-button.current {
        background-color: var(--color-accent) !important;
        color: white !important;
        border-color: var(--color-accent) !important;
        font-weight: bold;
    }
    .dark div.dt-container .dt-info, .dark div.dt-container .dt-length label, .dark div.dt-container .dt-search label {
        color: var(--color-primary-400) !important;
    }
    .dark table.dataTable thead th,
    .dark table.dataTable thead td {
        color: var(--color-primary-300) !important;
    }
    .dark table.dataTable thead th:hover {
        color: white !important;
    }
    div.dt-container > div.grid:nth-of-type(2) {
        display: block !important;
        width: 100% !important;
        overflow-x: auto !important;
    }
    table.dataTable th, table.dataTable td {
        white-space: nowrap !important;
        vertical-align: middle !important;
    }
    table.dataTable tbody td {
        padding-top: 14px !important;
        padding-bottom: 14px !important;
    }

    /* Custom Slim Scrollbar for DataTables */
    div.dt-container > div.grid:nth-of-type(2)::-webkit-scrollbar,
    .dataTables_scrollBody::-webkit-scrollbar {
        height: 6px;
        width: 6px;
    }
    div.dt-container > div.grid:nth-of-type(2)::-webkit-scrollbar-track,
    .dataTables_scrollBody::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 9999px;
    }
    div.dt-container > div.grid:nth-of-type(2)::-webkit-scrollbar-thumb,
    .dataTables_scrollBody::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 9999px;
    }
    div.dt-container > div.grid:nth-of-type(2)::-webkit-scrollbar-thumb:hover,
    .dataTables_scrollBody::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    /* Select2 Styling */
    .select2-container {
        width: 100% !important;
        display: block !important;
    }
    .select2-container--default .select2-selection--single {
        background-color: var(--color-primary-50, #f9fafb) !important;
        border: 1px solid var(--color-primary-200, #e5e7eb) !important;
        border-radius: 0.75rem !important;
        height: 44px !important;
        display: flex !important;
        align-items: center !important;
        padding-left: 0.5rem !important;
        padding-right: 0.5rem !important;
    }
    .dark .select2-container--default .select2-selection--single {
        background-color: var(--color-primary-950, #030712) !important;
        border-color: var(--color-primary-700, #374151) !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: var(--color-primary-900, #111827) !important;
        font-size: 14px !important;
        line-height: 44px !important;
        padding-left: 0.5rem !important;
    }
    .dark .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: white !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 44px !important;
        right: 8px !important;
    }
    .select2-dropdown {
        border-color: var(--color-primary-200, #e5e7eb) !important;
        border-radius: 0.75rem !important;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1) !important;
        z-index: 9999 !important;
    }
    .dark .select2-dropdown {
        background-color: var(--color-primary-900, #111827) !important;
        border-color: var(--color-primary-700, #374151) !important;
        color: white !important;
    }
    .dark .select2-results__option {
        color: var(--color-primary-200, #e5e7eb) !important;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: var(--color-accent, #ec4899) !important;
        color: white !important;
    }
    
    /* Select2 Multiple Styling */
    .select2-container--default .select2-selection--multiple {
        background-color: var(--color-primary-50, #f9fafb) !important;
        border: 1px solid var(--color-primary-200, #e5e7eb) !important;
        border-radius: 0.75rem !important;
        min-height: 44px !important;
        padding: 4px 8px !important;
    }
    .dark .select2-container--default .select2-selection--multiple {
        background-color: var(--color-primary-950, #030712) !important;
        border-color: var(--color-primary-700, #374151) !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: white !important;
        border: 1px solid var(--color-primary-200, #e5e7eb) !important;
        border-radius: 0.5rem !important;
        color: var(--color-primary-900, #111827) !important;
        padding: 2px 8px !important;
        margin-top: 4px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
    }
    .dark .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: var(--color-primary-800, #1f2937) !important;
        border-color: var(--color-primary-600, #4b5563) !important;
        color: white !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: #ef4444 !important;
        border-right: none !important;
        margin-right: 4px !important;
    }
    .dark .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: #f87171 !important;
    }

    /* Force Active Card Border Colors */
    .tiket-stat-card.active-red { border-color: #e11d48 !important; box-shadow: 0 0 0 1.5px #e11d48 !important; }
    .tiket-stat-card.active-amber { border-color: #f59e0b !important; box-shadow: 0 0 0 1.5px #f59e0b !important; }
    .tiket-stat-card.active-indigo { border-color: #6366f1 !important; box-shadow: 0 0 0 1.5px #6366f1 !important; }
    .tiket-stat-card.active-orange { border-color: #f97316 !important; box-shadow: 0 0 0 1.5px #f97316 !important; }
    .tiket-stat-card.active-blue { border-color: #3b82f6 !important; box-shadow: 0 0 0 1.5px #3b82f6 !important; }
    .tiket-stat-card.active-purple { border-color: #a855f7 !important; box-shadow: 0 0 0 1.5px #a855f7 !important; }
    .tiket-stat-card.active-emerald { border-color: #10b981 !important; box-shadow: 0 0 0 1.5px #10b981 !important; }
</style>

<div class="space-y-6 pb-16">
    <!-- Header Page Banner -->
    <div class="p-8 md:p-10 relative overflow-hidden shadow-sm" style="background-color: #212130; border-radius: 1.5rem;">
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-[11px] font-bold tracking-wider mb-5" style="background-color: rgba(16, 185, 129, 0.2); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3);">
                    <div class="w-1.5 h-1.5 rounded-full" style="background-color: #34d399;"></div>
                    MANAJEMEN TIKET
                </div>
                <div class="flex flex-col gap-2">
                    <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">Tiket</h1>
                    <p class="text-[14px] text-gray-400 max-w-xl leading-relaxed">Kelola data dan status tiket penanganan pelanggan corporate, mulai dari penunjukan teknisi hingga selesai.</p>
                </div>
            </div>
            <button type="button" onclick="openSelectPelangganModal()" class="px-5 py-3 rounded-xl font-bold shadow-md transition-all flex items-center gap-2 text-[14px] cursor-pointer whitespace-nowrap" style="background-color: #e11d48; color: #ffffff;">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Tambah Tiket
            </button>
        </div>
    </div>

    <!-- Cards Summary (7 Kategori Status Tiket) -->
    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3">
        <!-- 1. Card Total Tiket -->
        <div onclick="filterTiketStatus('')" id="card-tiket-all" class="tiket-stat-card active-red p-3.5 sm:p-4 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md transition-all cursor-pointer">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl flex items-center justify-center shrink-0" style="background-color: rgba(225, 29, 72, 0.1); color: #e11d48;">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] sm:text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-0.5 truncate" title="Total Tiket">Total Tiket</p>
                    <h3 class="text-lg sm:text-xl font-black text-gray-900 leading-none">{{ $totalTiket }}</h3>
                </div>
            </div>
        </div>

        <!-- 2. Card Konfirmasi NOC -->
        <div onclick="filterTiketStatus('konfirmasi_noc')" id="card-tiket-konfirmasi_noc" class="tiket-stat-card p-3.5 sm:p-4 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md transition-all cursor-pointer">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl flex items-center justify-center shrink-0" style="background-color: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] sm:text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-0.5 truncate" title="Konfirmasi NOC">Konfirmasi NOC</p>
                    <h3 class="text-lg sm:text-xl font-black text-gray-900 leading-none">{{ $konfirmasiNocTiket }}</h3>
                </div>
            </div>
        </div>

        <!-- 3. Card Menunggu NOC -->
        <div onclick="filterTiketStatus('menunggu_noc')" id="card-tiket-menunggu_noc" class="tiket-stat-card p-3.5 sm:p-4 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md transition-all cursor-pointer">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl flex items-center justify-center shrink-0" style="background-color: rgba(99, 102, 241, 0.1); color: #6366f1;">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] sm:text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-0.5 truncate" title="Menunggu NOC">Menunggu NOC</p>
                    <h3 class="text-lg sm:text-xl font-black text-gray-900 leading-none">{{ $menungguNocTiket }}</h3>
                </div>
            </div>
        </div>

        <!-- 4. Card Pilih Teknisi -->
        <div onclick="filterTiketStatus('pilih_teknisi')" id="card-tiket-pilih_teknisi" class="tiket-stat-card p-3.5 sm:p-4 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md transition-all cursor-pointer">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl flex items-center justify-center shrink-0" style="background-color: rgba(249, 115, 22, 0.1); color: #f97316;">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] sm:text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-0.5 truncate" title="Pilih Teknisi">Pilih Teknisi</p>
                    <h3 class="text-lg sm:text-xl font-black text-gray-900 leading-none">{{ $pilihTeknisiTiket }}</h3>
                </div>
            </div>
        </div>

        <!-- 5. Card Menunggu Teknisi -->
        <div onclick="filterTiketStatus('menunggu_teknisi')" id="card-tiket-menunggu_teknisi" class="tiket-stat-card p-3.5 sm:p-4 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md transition-all cursor-pointer">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl flex items-center justify-center shrink-0" style="background-color: rgba(59, 130, 246, 0.1); color: #3b82f6;">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] sm:text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-0.5 truncate" title="Menunggu Teknisi">Menunggu Teknisi</p>
                    <h3 class="text-lg sm:text-xl font-black text-gray-900 leading-none">{{ $menungguTeknisiTiket }}</h3>
                </div>
            </div>
        </div>

        <!-- 6. Card Proses -->
        <div onclick="filterTiketStatus('diproses')" id="card-tiket-diproses" class="tiket-stat-card p-3.5 sm:p-4 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md transition-all cursor-pointer">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl flex items-center justify-center shrink-0" style="background-color: rgba(168, 85, 247, 0.1); color: #a855f7;">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] sm:text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-0.5 truncate" title="Proses">Proses</p>
                    <h3 class="text-lg sm:text-xl font-black text-gray-900 leading-none">{{ $diprosesTiket ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <!-- 7. Card Selesai -->
        <div onclick="filterTiketStatus('selesai')" id="card-tiket-selesai" class="tiket-stat-card p-3.5 sm:p-4 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md transition-all cursor-pointer">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-xl flex items-center justify-center shrink-0" style="background-color: rgba(16, 185, 129, 0.1); color: #10b981;">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] sm:text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-0.5 truncate" title="Selesai">Selesai</p>
                    <h3 class="text-lg sm:text-xl font-black text-gray-900 leading-none">{{ $selesaiTiket }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Container -->
    <div class="p-6 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl shadow-sm">
        <div class="overflow-x-auto">
            <table id="tiketTable" class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="text-xs font-extrabold uppercase tracking-wider text-primary-400 border-b border-primary-100 dark:border-primary-800">
                        <th class="py-4 px-4 text-center w-12">No</th>
                        <th class="py-4 px-4">Kode Tiket</th>
                        <th class="py-4 px-4">Calon Pelanggan</th>
                        <th class="py-4 px-4">Judul</th>
                        <th class="py-4 px-4">Kategori</th>
                        <th class="py-4 px-4">Prioritas</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 px-4">Penugasan</th>
                        <th class="py-4 px-4 text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-[14px] text-primary-700 dark:text-primary-300">
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('modals')
<!-- Modal Tambah Tiket -->
<x-modal id="createTiketModal" title="Tambah Tiket" maxWidth="650px">
    <form id="createTiketForm" method="POST" class="space-y-6" enctype="multipart/form-data">
        @csrf
        <div class="space-y-5">
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50/60 dark:from-blue-950/40 dark:to-indigo-950/30 p-4 rounded-2xl flex items-center gap-3.5 border border-blue-100/80 dark:border-blue-800/40 shadow-sm">
                <div class="w-10 h-10 rounded-xl bg-blue-600/10 dark:bg-blue-400/10 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0 border border-blue-200/50 dark:border-blue-700/50">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-blue-900 dark:text-blue-200">Informasi Tiket</h4>
                    <p class="text-xs text-blue-700/80 dark:text-blue-300/70 mt-0.5">Lengkapi data di bawah ini untuk membuat Work Order Tiket baru.</p>
                </div>
            </div>
            
            <div class="space-y-4">
                <div>
                    <label for="pelanggan_corporate_id" class="block text-xs font-bold text-primary-600 dark:text-primary-400 uppercase tracking-wider mb-2">Pelanggan Corporate <span class="text-red-500">*</span></label>
                    <select name="pelanggan_corporate_id" id="pelanggan_corporate_id" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent focus:ring-2 focus:ring-accent/20 text-[14px] transition-all" required>
                        <option value="">-- Pilih Pelanggan Corporate --</option>
                        @foreach($calonPelanggans as $cp)
                            <option value="{{ $cp->id }}">{{ $cp->nama_corporate }}</option>
                        @endforeach
                    </select>
                    <p id="error_pelanggan_corporate_id" class="mt-2 text-[12px] text-red-500 hidden"></p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-primary-600 dark:text-primary-400 uppercase tracking-wider mb-2">Judul Tiket <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="w-5 h-5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                        </div>
                        <input type="text" name="judul" required placeholder="Contoh: Gangguan Jaringan..." class="w-full pl-11 pr-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-[14px] text-primary-900 dark:text-white focus:outline-none focus:border-accent focus:ring-2 focus:ring-accent/20 transition-all">
                    </div>
                    <p id="error_judul" class="mt-2 text-[12px] text-red-500 hidden"></p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-primary-600 dark:text-primary-400 uppercase tracking-wider mb-2">Kategori <span class="text-red-500">*</span></label>
                        <select name="kategori_tiket_id" id="inputKategori" required class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-[14px] text-primary-900 dark:text-white focus:outline-none focus:border-accent focus:ring-2 focus:ring-accent/20 transition-all">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategoris as $kat)
                                <option value="{{ $kat->id }}">{{ $kat->nama }}</option>
                            @endforeach
                        </select>
                        <p id="error_kategori_tiket_id" class="mt-2 text-[12px] text-red-500 hidden"></p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-primary-600 dark:text-primary-400 uppercase tracking-wider mb-2">Sub Kategori</label>
                        <select name="sub_kategori_tiket_id" id="inputSubKategori" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-[14px] text-primary-900 dark:text-white focus:outline-none focus:border-accent focus:ring-2 focus:ring-accent/20 transition-all disabled:opacity-50">
                            <option value="">-- Pilih Sub Kategori --</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-primary-600 dark:text-primary-400 uppercase tracking-wider mb-2">Prioritas <span class="text-red-500">*</span></label>
                    <select name="prioritas_tiket_id" required class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-[14px] text-primary-900 dark:text-white focus:outline-none focus:border-accent focus:ring-2 focus:ring-accent/20 transition-all">
                        <option value="">-- Pilih Prioritas --</option>
                        @foreach($prioritass as $prio)
                            <option value="{{ $prio->id }}">{{ $prio->nama }}</option>
                        @endforeach
                    </select>
                    <p id="error_prioritas_tiket_id" class="mt-2 text-[12px] text-red-500 hidden"></p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-primary-600 dark:text-primary-400 uppercase tracking-wider mb-2">Deskripsi</label>
                    <textarea name="deskripsi" rows="3" placeholder="Tuliskan deskripsi permasalahan secara detail..." class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-[14px] text-primary-900 dark:text-white focus:outline-none focus:border-accent focus:ring-2 focus:ring-accent/20 resize-none transition-all"></textarea>
                </div>

                <!-- Lampiran (Opsional) -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-xs font-bold text-primary-600 dark:text-primary-400 uppercase tracking-wider">Lampiran <span class="text-primary-400 font-normal lowercase">(opsional)</span></label>
                        <span class="text-[11px] text-primary-400 font-medium">Bisa pilih beberapa file (Maks. 10 MB / file)</span>
                    </div>
                    <div class="relative group">
                        <input type="file" name="lampiran[]" id="inputLampiranModal" class="hidden" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx,.zip,.rar" multiple onchange="previewCreateLampiran(this)">
                        <label for="inputLampiranModal" class="flex flex-col items-center justify-center p-4 border-2 border-dashed border-primary-200 dark:border-primary-700 hover:border-accent dark:hover:border-accent rounded-2xl cursor-pointer bg-primary-50/50 dark:bg-primary-950/50 hover:bg-accent/5 dark:hover:bg-accent/5 transition-all">
                            <div id="lampiranPlaceholder" class="flex flex-col items-center text-center">
                                <div class="w-10 h-10 rounded-xl bg-primary-100 dark:bg-primary-800/60 text-primary-500 dark:text-primary-400 flex items-center justify-center mb-2 group-hover:scale-105 group-hover:bg-accent/10 group-hover:text-accent transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" /></svg>
                                </div>
                                <p class="text-xs font-semibold text-primary-700 dark:text-primary-300">Klik untuk upload berkas atau seret ke sini</p>
                                <p class="text-[11px] text-primary-400 mt-0.5">Format: Gambar, PDF, Document, Archive (Maks 10MB per file, bisa kirim lebih dari 1 file)</p>
                            </div>
                        </label>
                    </div>
                    <div id="lampiranPreviewContainer" class="hidden mt-3 space-y-2"></div>
                    <p id="error_lampiran" class="mt-2 text-[12px] text-red-500 hidden"></p>
                </div>
            </div>
        </div>
    </form>
    <x-slot name="footer">
        <button type="button" onclick="closeModal('createTiketModal')" class="px-4 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">Batal</button>
        <button type="button" onclick="submitCreateTiket()" id="btnSubmitCreateTiket" class="px-4 py-2.5 text-[14px] font-bold text-white bg-accent hover:bg-opacity-90 rounded-lg shadow-md transition-colors cursor-pointer w-full sm:w-auto">Simpan</button>
    </x-slot>
</x-modal>

<!-- Modal Pilih Teknisi -->
<x-modal id="pilihTeknisiModal" title="Pilih Teknisi" maxWidth="900px">
    <form id="pilihTeknisiForm" method="POST" class="space-y-4">
        @csrf
        <input type="hidden" id="pilihTeknisiId" value="">
        <div class="space-y-5">
            <div class="bg-emerald-50 dark:bg-emerald-900/20 p-4 rounded-2xl flex gap-3 border border-emerald-100 dark:border-emerald-800/50">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-900/50 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-emerald-900 dark:text-emerald-300">Penunjukan Teknisi</h4>
                    <p class="text-xs text-emerald-700 dark:text-emerald-400 mt-0.5">Tentukan teknisi utama dan teknisi tambahan (jika ada) untuk menangani tiket ini.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold text-primary-600 dark:text-primary-400 uppercase tracking-wider mb-2">Teknisi Utama (1) <span class="text-red-500">*</span></label>
                    <select name="pegawai_ids[]" id="teknisi_1_select" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" required>
                        <option value="">-- Pilih Teknisi 1 --</option>
                        @foreach($pegawais as $pegawai)
                            <option value="{{ $pegawai->id }}">{{ $pegawai->nama }}</option>
                        @endforeach
                    </select>
                    <p id="error_teknisi_1" class="mt-2 text-[12px] text-red-500 hidden"></p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-primary-600 dark:text-primary-400 uppercase tracking-wider mb-2">Teknisi Tambahan (Opsional)</label>
                    <select name="pegawai_ids[]" id="teknisi_2_select" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" multiple>
                        @foreach($pegawais as $pegawai)
                            <option value="{{ $pegawai->id }}">{{ $pegawai->nama }}</option>
                        @endforeach
                    </select>
                    <p class="mt-2 text-[11px] text-primary-400 font-medium">* Bisa pilih lebih dari 1 teknisi</p>
                </div>
            </div>
        </div>
    </form>
    <x-slot name="footer">
        <button type="button" onclick="closeModal('pilihTeknisiModal')" class="px-4 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">Batal</button>
        <button type="button" onclick="submitPilihTeknisi()" id="btnSubmitPilihTeknisi" class="px-4 py-2.5 text-[14px] font-bold text-white bg-emerald-500 hover:bg-emerald-600 rounded-lg shadow-md transition-colors cursor-pointer w-full sm:w-auto">Simpan</button>
    </x-slot>
</x-modal>

<!-- Modal Konfirmasi NOC -->
<x-modal id="konfirmasiNocModal" title="Konfirmasi NOC" maxWidth="600px">
    <div class="space-y-5 p-2">
        <input type="hidden" id="konfirmasiNocId" value="">
        <div class="bg-amber-50 dark:bg-amber-900/20 p-4 rounded-2xl flex gap-3 border border-amber-100 dark:border-amber-800/50">
            <div class="w-10 h-10 rounded-xl bg-amber-100 dark:bg-amber-900/50 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <div>
                <h4 class="text-sm font-bold text-amber-900 dark:text-amber-300">Konfirmasi NOC & Evaluasi Kunjungan</h4>
                <p class="text-xs text-amber-700 dark:text-amber-400 mt-0.5">Tentukan apakah penanganan tiket ini memerlukan kunjungan teknisi ke lokasi pelanggan atau tidak.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
            <button type="button" onclick="submitKonfirmasiNoc(0)" id="btnNocTidakPerlu" class="p-5 bg-white dark:bg-primary-900 border-2 border-slate-200 dark:border-primary-700 hover:border-blue-500 dark:hover:border-blue-500 rounded-2xl text-left transition-all group shadow-sm hover:shadow-md cursor-pointer">
                <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-primary-800 text-slate-700 dark:text-slate-300 flex items-center justify-center mb-3 group-hover:bg-blue-500 group-hover:text-white transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <h5 class="text-sm font-black text-primary-900 dark:text-white group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">Tidak Perlu Kunjungan</h5>
                <p class="text-[11px] text-primary-400 mt-1 font-medium">Tiket langsung siap dimulai tanpa penunjukan teknisi.</p>
            </button>

            <button type="button" onclick="submitKonfirmasiNoc(1)" id="btnNocPerlu" class="p-5 bg-white dark:bg-primary-900 border-2 border-slate-200 dark:border-primary-700 hover:border-emerald-500 dark:hover:border-emerald-500 rounded-2xl text-left transition-all group shadow-sm hover:shadow-md cursor-pointer">
                <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-primary-800 text-slate-700 dark:text-slate-300 flex items-center justify-center mb-3 group-hover:bg-emerald-500 group-hover:text-white transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                </div>
                <h5 class="text-sm font-black text-primary-900 dark:text-white group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">Perlu Kunjungan</h5>
                <p class="text-[11px] text-primary-400 mt-1 font-medium">Lanjut ke tahap penunjukan teknisi penanganan.</p>
            </button>
        </div>
    </div>
    <x-slot name="footer">
        <button type="button" onclick="closeModal('konfirmasiNocModal')" class="px-4 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">Batal</button>
    </x-slot>
</x-modal>

@endpush

@push('scripts')
<script>
    let tiketTable;
    let currentTiketStatusFilter = '';

    $(document).ready(function() {
        // Initialize Select2
        $('#pelanggan_corporate_id').select2({
            dropdownParent: $('#createTiketModal'),
            placeholder: '-- Pilih Pelanggan Corporate --',
            allowClear: true,
            width: '100%'
        });

        $('#teknisi_1_select').select2({
            dropdownParent: $('#pilihTeknisiModal'),
            placeholder: '-- Pilih Teknisi 1 --',
            allowClear: true,
            width: '100%'
        });

        $('#teknisi_2_select').select2({
            dropdownParent: $('#pilihTeknisiModal'),
            placeholder: '-- Pilih Teknisi 2 --',
            allowClear: true,
            width: '100%'
        });

        // Load Sub Kategori on Kategori Change
        $('#inputKategori').on('change', function() {
            var kategoriId = $(this).val();
            var subKategoriSelect = $('#inputSubKategori');
            
            subKategoriSelect.empty().append('<option value="">-- Pilih Sub Kategori --</option>');
            
            if(kategoriId) {
                $.ajax({
                    url: '/tiket/sub-kategoris/' + kategoriId,
                    type: 'GET',
                    success: function(data) {
                        $.each(data, function(key, value) {
                            subKategoriSelect.append('<option value="'+ value.id +'">'+ value.nama +'</option>');
                        });
                    }
                });
            }
        });

        // Datatables
        const urlParams = new URLSearchParams(window.location.search);
        const initialStatus = urlParams.get('status') || '';
        if (initialStatus) {
            currentTiketStatusFilter = initialStatus;
        }

        tiketTable = $('#tiketTable').DataTable({
            processing: true,
            serverSide: true,
            responsive: false,
            scrollX: true,
            autoWidth: false,
            ajax: {
                url: "{{ route('tiket.getData') }}",
                data: function(d) {
                    if (currentTiketStatusFilter) {
                        d.status = currentTiketStatusFilter;
                    }
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center font-bold text-primary-400 whitespace-nowrap' },
                { data: 'kode_tiket_display', name: 'kode_tiket', className: 'whitespace-nowrap' },
                { data: 'pelanggan', name: 'pelangganCorporate.nama_corporate', className: 'font-semibold text-primary-900 dark:text-white whitespace-nowrap' },
                { data: 'judul', name: 'judul', className: 'font-bold text-primary-900 dark:text-white whitespace-nowrap' },
                { data: 'kategori', name: 'kategoriTiket.nama', className: 'whitespace-nowrap' },
                { data: 'prioritas', name: 'prioritasTiket.nama', orderable: false, searchable: false, className: 'whitespace-nowrap' },
                { data: 'status', name: 'status', orderable: false, searchable: false, className: 'text-center whitespace-nowrap' },
                { data: 'penugasan', name: 'penugasan.nama', orderable: false, searchable: false, className: 'whitespace-nowrap' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center whitespace-nowrap' }
            ],
            order: [[0, 'desc']],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                infoFiltered: "(disaring dari _MAX_ total data)",
                zeroRecords: "Tidak ada data tiket yang cocok",
                processing: "Memuat data...",
            }
        });

        if (initialStatus) {
            filterTiketStatus(initialStatus);
        }

        if (urlParams.has('open_modal')) {
            openSelectPelangganModal();
        }
    });

    function filterTiketStatus(status) {
        currentTiketStatusFilter = status;
        
        $('.tiket-stat-card').removeClass('active active-red active-amber active-indigo active-orange active-blue active-purple active-emerald ring-2 ring-rose-600 ring-amber-500 ring-indigo-500 ring-orange-500 ring-blue-500 ring-purple-500 ring-emerald-500');
        
        let activeClass = 'active-red';
        if (status === 'konfirmasi_noc') activeClass = 'active-amber';
        else if (status === 'menunggu_noc') activeClass = 'active-indigo';
        else if (status === 'pilih_teknisi') activeClass = 'active-orange';
        else if (status === 'menunggu_teknisi') activeClass = 'active-blue';
        else if (status === 'diproses' || status === 'proses') activeClass = 'active-purple';
        else if (status === 'selesai') activeClass = 'active-emerald';

        if (status === '') {
            $('#card-tiket-all').addClass(activeClass);
        } else {
            $('#card-tiket-' + status).addClass(activeClass);
        }

        const newUrl = '{{ route("tiket.getData") }}' + (currentTiketStatusFilter ? '?status=' + encodeURIComponent(currentTiketStatusFilter) : '');
        tiketTable.ajax.url(newUrl).load();
    }

    // Modal Create Tiket
    let selectedLampiranFiles = new DataTransfer();

    function previewCreateLampiran(input) {
        $('#error_lampiran').addClass('hidden').text('');
        if (input.files && input.files.length > 0) {
            Array.from(input.files).forEach(file => {
                if (file.size > 10 * 1024 * 1024) {
                    $('#error_lampiran').text(`Ukuran file "${file.name}" tidak boleh melebihi 10 MB`).removeClass('hidden');
                } else {
                    let exists = false;
                    for (let i = 0; i < selectedLampiranFiles.files.length; i++) {
                        if (selectedLampiranFiles.files[i].name === file.name && selectedLampiranFiles.files[i].size === file.size) {
                            exists = true;
                            break;
                        }
                    }
                    if (!exists) {
                        selectedLampiranFiles.items.add(file);
                    }
                }
            });

            input.files = selectedLampiranFiles.files;
            renderCreateLampiranPreviews();
        }
    }

    function renderCreateLampiranPreviews() {
        const container = $('#lampiranPreviewContainer');
        container.empty();

        if (selectedLampiranFiles.files.length === 0) {
            container.addClass('hidden');
            return;
        }

        container.removeClass('hidden');

        Array.from(selectedLampiranFiles.files).forEach((file, index) => {
            let sizeStr = '';
            if (file.size < 1024 * 1024) {
                sizeStr = (file.size / 1024).toFixed(1) + ' KB';
            } else {
                sizeStr = (file.size / (1024 * 1024)).toFixed(1) + ' MB';
            }

            const isImage = file.type.startsWith('image/') || /\.(jpg|jpeg|png|gif|webp)$/i.test(file.name);
            let mediaPreviewHtml = '';

            if (isImage) {
                const imgUrl = URL.createObjectURL(file);
                mediaPreviewHtml = `<img src="${imgUrl}" alt="${file.name}" class="w-10 h-10 rounded-lg object-cover border border-primary-200 dark:border-primary-700 shrink-0">`;
            } else {
                mediaPreviewHtml = `
                    <div class="w-10 h-10 rounded-lg bg-rose-50 dark:bg-rose-950/40 text-rose-500 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    </div>
                `;
            }

            const itemHtml = `
                <div class="flex items-center justify-between p-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl">
                    <div class="flex items-center gap-3 overflow-hidden">
                        ${mediaPreviewHtml}
                        <div class="truncate text-left">
                            <p class="text-xs font-bold text-primary-900 dark:text-white truncate" title="${file.name}">${file.name}</p>
                            <p class="text-[11px] text-primary-400">${sizeStr}</p>
                        </div>
                    </div>
                    <button type="button" onclick="removeCreateLampiranItem(event, ${index})" class="p-1 rounded-lg hover:bg-rose-50 dark:hover:bg-rose-950/50 text-primary-400 hover:text-rose-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
            `;
            container.append(itemHtml);
        });
    }

    function removeCreateLampiranItem(e, index) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        const dt = new DataTransfer();
        for (let i = 0; i < selectedLampiranFiles.files.length; i++) {
            if (i !== index) {
                dt.items.add(selectedLampiranFiles.files[i]);
            }
        }
        selectedLampiranFiles = dt;
        const input = document.getElementById('inputLampiranModal');
        if (input) {
            input.files = selectedLampiranFiles.files;
        }
        renderCreateLampiranPreviews();
    }

    function removeCreateLampiran(e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        selectedLampiranFiles = new DataTransfer();
        const input = document.getElementById('inputLampiranModal');
        if (input) {
            input.files = selectedLampiranFiles.files;
        }
        renderCreateLampiranPreviews();
    }

    function openSelectPelangganModal() {
        document.getElementById('createTiketForm').reset();
        removeCreateLampiran();
        $('#pelanggan_corporate_id').val('').trigger('change');
        $('#error_pelanggan_corporate_id, #error_judul, #error_kategori_tiket_id, #error_prioritas_tiket_id, #error_lampiran').addClass('hidden');
        openModal('createTiketModal');
    }

    function submitCreateTiket() {
        const btnSubmit = document.getElementById('btnSubmitCreateTiket');
        const form = document.getElementById('createTiketForm');
        
        btnSubmit.disabled = true;
        btnSubmit.innerHTML = 'Menyimpan...';
        $('.text-red-500.text-\\[12px\\]').addClass('hidden');

        $.ajax({
            url: "{{ route('tiket.store') }}",
            type: "POST",
            data: new FormData(form),
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    closeModal('createTiketModal');
                    removeCreateLampiran();
                    tiketTable.ajax.reload();
                    if (typeof Toast !== 'undefined') Toast.fire({ icon: 'success', title: response.message });
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    for (const [key, messages] of Object.entries(errors)) {
                        let fieldKey = key;
                        if (key.startsWith('lampiran')) {
                            fieldKey = 'lampiran';
                        }
                        const errorEl = document.getElementById(`error_${fieldKey}`);
                        if (errorEl) {
                            errorEl.textContent = messages[0];
                            errorEl.classList.remove('hidden');
                        }
                    }
                } else {
                    if (typeof Toast !== 'undefined') Toast.fire({ icon: 'error', title: 'Terjadi kesalahan sistem' });
                }
            },
            complete: function() {
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = 'Simpan';
            }
        });
    }

    // Modal Konfirmasi NOC
    function openKonfirmasiNocModal(id) {
        document.getElementById('konfirmasiNocId').value = id;
        openModal('konfirmasiNocModal');
    }

    function submitKonfirmasiNoc(perluKunjungan) {
        const id = document.getElementById('konfirmasiNocId').value;
        
        $.ajax({
            url: `/tiket/${id}/konfirmasi-noc`,
            type: "POST",
            data: {
                "_token": "{{ csrf_token() }}",
                "perlu_kunjungan": perluKunjungan
            },
            success: function(response) {
                if (response.success) {
                    closeModal('konfirmasiNocModal');
                    tiketTable.ajax.reload();
                    if (typeof Toast !== 'undefined') Toast.fire({ icon: 'success', title: response.message });
                }
            },
            error: function(xhr) {
                if (typeof Toast !== 'undefined') Toast.fire({ icon: 'error', title: 'Terjadi kesalahan sistem' });
            }
        });
    }

    // Modal Pilih Teknisi
    function openPilihTeknisiModal(id) {
        document.getElementById('pilihTeknisiForm').reset();
        $('#teknisi_1_select').val('').trigger('change');
        $('#teknisi_2_select').val([]).trigger('change');
        document.getElementById('pilihTeknisiId').value = id;
        $('#error_teknisi_1').addClass('hidden');
        openModal('pilihTeknisiModal');
    }

    function submitPilihTeknisi() {
        const btnSubmit = document.getElementById('btnSubmitPilihTeknisi');
        const id = document.getElementById('pilihTeknisiId').value;
        const form = document.getElementById('pilihTeknisiForm');
        
        btnSubmit.disabled = true;
        btnSubmit.innerHTML = 'Menyimpan...';
        $('#error_teknisi_1').addClass('hidden');

        $.ajax({
            url: `/tiket/${id}/pilih-teknisi`,
            type: "POST",
            data: new FormData(form),
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    closeModal('pilihTeknisiModal');
                    tiketTable.ajax.reload();
                    if (typeof Toast !== 'undefined') Toast.fire({ icon: 'success', title: response.message });
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    if (errors['pegawai_ids.0']) {
                        $('#error_teknisi_1').text(errors['pegawai_ids.0'][0]).removeClass('hidden');
                    }
                } else {
                    if (typeof Toast !== 'undefined') Toast.fire({ icon: 'error', title: 'Terjadi kesalahan sistem' });
                }
            },
            complete: function() {
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = 'Simpan';
            }
        });
    }

    // SweetAlert Mulai Tiket
    function mulaiTiket(id) {
        Swal.fire({
            title: 'Mulai Tiket?',
            text: "Jam mulai akan tercatat saat Anda mengklik 'Ya, Mulai!'",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Mulai!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-2xl',
                title: 'text-primary-900 dark:text-white font-black',
                htmlContainer: 'text-primary-600 dark:text-primary-400',
                confirmButton: 'rounded-xl font-bold px-5 py-2.5 shadow-md shadow-emerald-500/20',
                cancelButton: 'rounded-xl font-bold px-5 py-2.5'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/tiket/${id}/mulai`,
                    type: 'POST',
                    data: { "_token": "{{ csrf_token() }}" },
                    success: function(response) {
                        if (response.success) {
                            tiketTable.ajax.reload();
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message,
                                confirmButtonColor: '#10b981',
                                confirmButtonText: 'OK',
                                timer: 3000,
                                timerProgressBar: true
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({ icon: 'error', title: 'Oops...', text: 'Terjadi kesalahan sistem', confirmButtonColor: '#ef4444', confirmButtonText: 'OK' });
                    }
                });
            }
        });
    }



    function deleteTiket(id) {
        Swal.fire({
            title: 'Hapus Tiket?',
            text: "Apakah Anda yakin ingin menghapus tiket ini?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl p-6 shadow-2xl',
                title: 'text-primary-900 dark:text-white font-black',
                confirmButton: 'rounded-xl font-bold px-5 py-2.5 shadow-md shadow-rose-500/20',
                cancelButton: 'rounded-xl font-bold px-5 py-2.5'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/tiket/${id}`,
                    type: 'DELETE',
                    data: { "_token": "{{ csrf_token() }}" },
                    success: function(response) {
                        tiketTable.ajax.reload();
                        if (typeof Toast !== 'undefined') {
                            Toast.fire({ icon: 'success', title: response.message });
                        }
                    },
                    error: function(xhr) {
                        if (typeof Toast !== 'undefined') {
                            Toast.fire({ icon: 'error', title: 'Gagal menghapus tiket!' });
                        }
                    }
                });
            }
        });
    }
</script>
@endpush
