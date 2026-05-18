@extends('layouts.app')

@section('title', 'Atur Hak Akses User')

@section('content')
<div class="flex flex-col gap-6 relative">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-2">
        <div class="flex items-center gap-4">
            <a href="{{ route('user.index') }}" class="w-10 h-10 flex items-center justify-center bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-800 text-primary-500 hover:text-primary-900 dark:hover:text-white hover:border-primary-300 dark:hover:border-primary-600 rounded-xl transition-all shadow-sm focus:outline-none cursor-pointer shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Atur Permission</h1>
                <p class="text-[14px] text-primary-500 dark:text-primary-400 mt-0.5">Konfigurasi hak akses modul dan fitur secara spesifik.</p>
            </div>
        </div>
        
        <button class="px-5 py-2.5 bg-accent hover:bg-opacity-90 text-white rounded-xl font-bold shadow-[0_4px_12px_rgba(228,14,115,0.2)] transition-all flex items-center justify-center gap-2 text-[14px] w-full sm:w-auto cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
            Simpan Perubahan
        </button>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6 transition-colors duration-300">
        <div class="flex items-center gap-5">
            <div class="w-16 h-16 rounded-full overflow-hidden bg-primary-100 shrink-0 border-2 border-primary-50 dark:border-primary-800">
                <img src="https://ui-avatars.com/api/?name=Natalia+Brak&background=e40e73&color=fff" alt="Avatar" class="w-full h-full object-cover">
            </div>
            <div>
                <div class="flex items-center gap-3 mb-1">
                    <h2 class="text-xl font-bold text-primary-900 dark:text-white">Natalia Brak</h2>
                    <span class="px-2.5 py-1 text-[11px] font-bold rounded-md bg-primary-100 dark:bg-primary-800 text-primary-800 dark:text-primary-200 uppercase tracking-wider">Manager</span>
                </div>
                <p class="text-[14px] font-medium text-primary-500 dark:text-primary-400">natalia.brak@fibertrust.com</p>
            </div>
        </div>
        
        <div class="flex items-center gap-4">
            <div class="text-right">
                <p class="text-[12px] font-bold text-primary-500 dark:text-primary-400 uppercase tracking-wider mb-1">Akses Super Admin</p>
                <p class="text-[13px] text-primary-400 font-medium">Beri kontrol penuh ke semua sistem</p>
            </div>
            <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" class="sr-only peer" id="masterToggle">
                <div class="w-12 h-6 bg-primary-200 dark:bg-primary-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-500 shadow-inner"></div>
            </label>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="relative w-full sm:w-80">
            <svg class="absolute left-3 w-5 h-5 text-primary-400 top-1/2 transform -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
            <input type="text" id="searchPermission" onkeyup="filterPermissions()" placeholder="Cari modul atau permission..." 
                class="w-full pl-10 pr-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-800 rounded-xl focus:outline-none focus:border-accent dark:focus:border-accent focus:ring-1 focus:ring-accent text-[14px] text-primary-900 dark:text-white transition-colors shadow-sm placeholder:text-primary-400">
        </div>
        <div class="flex items-center gap-3">
            <button onclick="expandAll()" class="text-[13px] font-semibold text-primary-500 hover:text-primary-900 dark:hover:text-white transition-colors">Expand All</button>
            <div class="w-px h-4 bg-primary-200 dark:bg-primary-700"></div>
            <button onclick="collapseAll()" class="text-[13px] font-semibold text-primary-500 hover:text-primary-900 dark:hover:text-white transition-colors">Collapse All</button>
        </div>
    </div>

    <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden transition-colors duration-300">
        
        <div class="overflow-x-auto w-full max-h-[600px] overflow-y-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[800px]" id="matrixTable">
                <thead class="sticky top-0 z-20 shadow-sm">
                    <tr class="bg-primary-50 dark:bg-primary-950 border-b border-primary-100 dark:border-primary-800 text-[12px] font-bold text-primary-500 dark:text-primary-400 uppercase tracking-wider">
                        <th class="py-4 px-6 w-1/3">Kategori & Modul</th>
                        <th class="py-4 px-4 text-center">Lihat <span class="block text-[10px] font-normal mt-0.5 opacity-70">(Read)</span></th>
                        <th class="py-4 px-4 text-center">Tambah <span class="block text-[10px] font-normal mt-0.5 opacity-70">(Create)</span></th>
                        <th class="py-4 px-4 text-center">Ubah <span class="block text-[10px] font-normal mt-0.5 opacity-70">(Update)</span></th>
                        <th class="py-4 px-4 text-center">Hapus <span class="block text-[10px] font-normal mt-0.5 opacity-70">(Delete)</span></th>
                        <th class="py-4 px-6 text-center border-l border-primary-100 dark:border-primary-800">Akses Penuh</th>
                    </tr>
                </thead>
                <tbody class="text-[14px] text-primary-700 dark:text-primary-300">
                    
                    <tr class="bg-primary-50/50 dark:bg-primary-800/40 border-y border-primary-100 dark:border-primary-800 cursor-pointer group category-header" onclick="toggleCategory('cat-core', 'icon-core')">
                        <td colspan="6" class="py-3 px-6">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
                                    <span class="font-bold text-primary-900 dark:text-white text-[15px]">Sistem Inti & Pengguna</span>
                                </div>
                                <svg id="icon-core" class="w-5 h-5 text-primary-400 transform transition-transform duration-200 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </div>
                        </td>
                    </tr>
                    
                    <tr class="cat-core hover:bg-primary-50/30 dark:hover:bg-primary-950/20 transition-colors border-b border-primary-50 dark:border-primary-800/50 module-row">
                        <td class="py-4 px-6">
                            <p class="font-bold text-primary-900 dark:text-white mb-1 module-name">Manajemen User</p>
                            <p class="text-[12px] text-primary-500 dark:text-primary-400 leading-snug">Kelola data staf, role, dan permission.</p>
                        </td>
                        <td class="py-4 px-4 text-center"><label class="relative inline-flex cursor-pointer"><input type="checkbox" class="sr-only peer row-1-check" checked><div class="w-9 h-5 bg-primary-200 dark:bg-primary-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-accent"></div></label></td>
                        <td class="py-4 px-4 text-center"><label class="relative inline-flex cursor-pointer"><input type="checkbox" class="sr-only peer row-1-check" checked><div class="w-9 h-5 bg-primary-200 dark:bg-primary-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-accent"></div></label></td>
                        <td class="py-4 px-4 text-center"><label class="relative inline-flex cursor-pointer"><input type="checkbox" class="sr-only peer row-1-check"><div class="w-9 h-5 bg-primary-200 dark:bg-primary-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-accent"></div></label></td>
                        <td class="py-4 px-4 text-center"><label class="relative inline-flex cursor-pointer"><input type="checkbox" class="sr-only peer row-1-check"><div class="w-9 h-5 bg-primary-200 dark:bg-primary-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-accent"></div></label></td>
                        <td class="py-4 px-6 text-center border-l border-primary-50 dark:border-primary-800"><label class="relative inline-flex cursor-pointer"><input type="checkbox" class="sr-only peer row-1-master" onchange="toggleRow(this, 'row-1-check')"><div class="w-9 h-5 bg-primary-200 dark:bg-primary-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-green-500"></div></label></td>
                    </tr>
                    <tr class="cat-core hover:bg-primary-50/30 dark:hover:bg-primary-950/20 transition-colors border-b border-primary-50 dark:border-primary-800/50 module-row">
                        <td class="py-4 px-6">
                            <p class="font-bold text-primary-900 dark:text-white mb-1 module-name">Pengaturan Sistem</p>
                            <p class="text-[12px] text-primary-500 dark:text-primary-400 leading-snug">Ubah logo, nama aplikasi, dan konfigurasi SMTP.</p>
                        </td>
                        <td class="py-4 px-4 text-center"><label class="relative inline-flex cursor-pointer"><input type="checkbox" class="sr-only peer row-2-check" checked><div class="w-9 h-5 bg-primary-200 dark:bg-primary-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-accent"></div></label></td>
                        <td class="py-4 px-4 text-center"><span class="text-xs text-primary-400 font-medium italic">N/A</span></td>
                        <td class="py-4 px-4 text-center"><label class="relative inline-flex cursor-pointer"><input type="checkbox" class="sr-only peer row-2-check"><div class="w-9 h-5 bg-primary-200 dark:bg-primary-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-accent"></div></label></td>
                        <td class="py-4 px-4 text-center"><span class="text-xs text-primary-400 font-medium italic">N/A</span></td>
                        <td class="py-4 px-6 text-center border-l border-primary-50 dark:border-primary-800"><label class="relative inline-flex cursor-pointer"><input type="checkbox" class="sr-only peer row-2-master" onchange="toggleRow(this, 'row-2-check')"><div class="w-9 h-5 bg-primary-200 dark:bg-primary-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-green-500"></div></label></td>
                    </tr>


                    <tr class="bg-primary-50/50 dark:bg-primary-800/40 border-y border-primary-100 dark:border-primary-800 cursor-pointer group category-header mt-4" onclick="toggleCategory('cat-katalog', 'icon-katalog')">
                        <td colspan="6" class="py-3 px-6">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                                    <span class="font-bold text-primary-900 dark:text-white text-[15px]">Katalog & Layanan</span>
                                </div>
                                <svg id="icon-katalog" class="w-5 h-5 text-primary-400 transform transition-transform duration-200 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </div>
                        </td>
                    </tr>
                    
                    <tr class="cat-katalog hover:bg-primary-50/30 dark:hover:bg-primary-950/20 transition-colors border-b border-primary-50 dark:border-primary-800/50 module-row">
                        <td class="py-4 px-6">
                            <p class="font-bold text-primary-900 dark:text-white mb-1 module-name">Manajemen Produk</p>
                            <p class="text-[12px] text-primary-500 dark:text-primary-400 leading-snug">Kontrol menu, harga, kategori, dan visibilitas item.</p>
                        </td>
                        <td class="py-4 px-4 text-center"><label class="relative inline-flex cursor-pointer"><input type="checkbox" class="sr-only peer row-3-check" checked><div class="w-9 h-5 bg-primary-200 dark:bg-primary-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-accent"></div></label></td>
                        <td class="py-4 px-4 text-center"><label class="relative inline-flex cursor-pointer"><input type="checkbox" class="sr-only peer row-3-check" checked><div class="w-9 h-5 bg-primary-200 dark:bg-primary-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-accent"></div></label></td>
                        <td class="py-4 px-4 text-center"><label class="relative inline-flex cursor-pointer"><input type="checkbox" class="sr-only peer row-3-check" checked><div class="w-9 h-5 bg-primary-200 dark:bg-primary-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-accent"></div></label></td>
                        <td class="py-4 px-4 text-center"><label class="relative inline-flex cursor-pointer"><input type="checkbox" class="sr-only peer row-3-check" checked><div class="w-9 h-5 bg-primary-200 dark:bg-primary-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-accent"></div></label></td>
                        <td class="py-4 px-6 text-center border-l border-primary-50 dark:border-primary-800"><label class="relative inline-flex cursor-pointer"><input type="checkbox" class="sr-only peer row-3-master" checked onchange="toggleRow(this, 'row-3-check')"><div class="w-9 h-5 bg-primary-200 dark:bg-primary-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-green-500"></div></label></td>
                    </tr>


                    <tr class="bg-primary-50/50 dark:bg-primary-800/40 border-y border-primary-100 dark:border-primary-800 cursor-pointer group category-header mt-4" onclick="toggleCategory('cat-finance', 'icon-finance')">
                        <td colspan="6" class="py-3 px-6">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    <span class="font-bold text-primary-900 dark:text-white text-[15px]">Keuangan & Laporan</span>
                                </div>
                                <svg id="icon-finance" class="w-5 h-5 text-primary-400 transform transition-transform duration-200 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </div>
                        </td>
                    </tr>

                    <tr class="cat-finance hover:bg-primary-50/30 dark:hover:bg-primary-950/20 transition-colors border-b border-primary-50 dark:border-primary-800/50 module-row">
                        <td class="py-4 px-6">
                            <p class="font-bold text-primary-900 dark:text-white mb-1 module-name">Transaksi Masuk</p>
                            <p class="text-[12px] text-primary-500 dark:text-primary-400 leading-snug">Melihat dan memproses status pesanan klien.</p>
                        </td>
                        <td class="py-4 px-4 text-center"><label class="relative inline-flex cursor-pointer"><input type="checkbox" class="sr-only peer row-4-check" checked><div class="w-9 h-5 bg-primary-200 dark:bg-primary-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-accent"></div></label></td>
                        <td class="py-4 px-4 text-center"><label class="relative inline-flex cursor-pointer"><input type="checkbox" class="sr-only peer row-4-check" checked><div class="w-9 h-5 bg-primary-200 dark:bg-primary-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-accent"></div></label></td>
                        <td class="py-4 px-4 text-center"><label class="relative inline-flex cursor-pointer"><input type="checkbox" class="sr-only peer row-4-check"><div class="w-9 h-5 bg-primary-200 dark:bg-primary-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-accent"></div></label></td>
                        <td class="py-4 px-4 text-center"><span class="text-xs text-primary-400 font-medium italic">N/A</span></td>
                        <td class="py-4 px-6 text-center border-l border-primary-50 dark:border-primary-800"><label class="relative inline-flex cursor-pointer"><input type="checkbox" class="sr-only peer row-4-master" onchange="toggleRow(this, 'row-4-check')"><div class="w-9 h-5 bg-primary-200 dark:bg-primary-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-green-500"></div></label></td>
                    </tr>
                    
                    <tr class="cat-finance hover:bg-primary-50/30 dark:hover:bg-primary-950/20 transition-colors border-b border-primary-50 dark:border-primary-800/50 module-row">
                        <td class="py-4 px-6">
                            <p class="font-bold text-primary-900 dark:text-white mb-1 module-name">Laporan Analitik</p>
                            <p class="text-[12px] text-primary-500 dark:text-primary-400 leading-snug">Akses ke halaman dashboard statistik pendapatan.</p>
                        </td>
                        <td class="py-4 px-4 text-center"><label class="relative inline-flex cursor-pointer"><input type="checkbox" class="sr-only peer row-5-check"><div class="w-9 h-5 bg-primary-200 dark:bg-primary-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-accent"></div></label></td>
                        <td class="py-4 px-4 text-center"><span class="text-xs text-primary-400 font-medium italic">N/A</span></td>
                        <td class="py-4 px-4 text-center"><span class="text-xs text-primary-400 font-medium italic">N/A</span></td>
                        <td class="py-4 px-4 text-center"><label class="relative inline-flex cursor-pointer"><input type="checkbox" class="sr-only peer row-5-check"><div class="w-9 h-5 bg-primary-200 dark:bg-primary-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-accent"></div></label></td>
                        <td class="py-4 px-6 text-center border-l border-primary-50 dark:border-primary-800"><label class="relative inline-flex cursor-pointer"><input type="checkbox" class="sr-only peer row-5-master" onchange="toggleRow(this, 'row-5-check')"><div class="w-9 h-5 bg-primary-200 dark:bg-primary-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-green-500"></div></label></td>
                    </tr>

                </tbody>
            </table>

            <div id="emptySearch" class="hidden flex-col items-center justify-center py-12 text-center">
                <div class="w-16 h-16 bg-primary-50 dark:bg-primary-800/50 rounded-full flex items-center justify-center text-primary-400 mb-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                </div>
                <h4 class="text-[15px] font-bold text-primary-900 dark:text-white">Modul Tidak Ditemukan</h4>
                <p class="text-[13px] text-primary-500 dark:text-primary-400">Coba gunakan kata kunci lain.</p>
            </div>

        </div>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: var(--color-primary-200);
        border-radius: 10px;
    }
    .dark .custom-scrollbar::-webkit-scrollbar-thumb {
        background-color: var(--color-primary-700);
    }
</style>

<script>
    function toggleCategory(categoryId, iconId) {
        const rows = document.querySelectorAll('.' + categoryId);
        const icon = document.getElementById(iconId);
        
        let isCurrentlyHidden = false;
        if(rows.length > 0) {
            isCurrentlyHidden = rows[0].classList.contains('hidden');
        }

        rows.forEach(row => {
            if (isCurrentlyHidden) {
                row.classList.remove('hidden');
            } else {
                row.classList.add('hidden');
            }
        });

        if (isCurrentlyHidden) {
            icon.classList.add('rotate-180');
        } else {
            icon.classList.remove('rotate-180');
        }
    }

    function expandAll() {
        document.querySelectorAll('.module-row').forEach(row => row.classList.remove('hidden'));
        document.querySelectorAll('.category-header svg[id^="icon-"]').forEach(icon => icon.classList.add('rotate-180'));
    }

    function collapseAll() {
        document.querySelectorAll('.module-row').forEach(row => row.classList.add('hidden'));
        document.querySelectorAll('.category-header svg[id^="icon-"]').forEach(icon => icon.classList.remove('rotate-180'));
    }

    function filterPermissions() {
        const input = document.getElementById('searchPermission').value.toLowerCase();
        const rows = document.querySelectorAll('.module-row');
        const headers = document.querySelectorAll('.category-header');
        let visibleCount = 0;

        if (input.length > 0) { expandAll(); }

        rows.forEach(row => {
            const moduleName = row.querySelector('.module-name').textContent.toLowerCase();
            if (moduleName.includes(input)) {
                row.style.display = '';
                row.classList.add('search-visible');
                visibleCount++;
            } else {
                row.style.display = 'none';
                row.classList.remove('search-visible');
            }
        });

        headers.forEach(header => {
            if (input.length > 0) {
                header.style.display = 'none';
            } else {
                header.style.display = '';
                rows.forEach(r => r.style.display = '');
            }
        });

        if (visibleCount === 0 && input.length > 0) {
            document.getElementById('matrixTable').classList.add('hidden');
            document.getElementById('emptySearch').classList.remove('hidden');
            document.getElementById('emptySearch').classList.add('flex');
        } else {
            document.getElementById('matrixTable').classList.remove('hidden');
            document.getElementById('emptySearch').classList.add('hidden');
            document.getElementById('emptySearch').classList.remove('flex');
        }
    }

    function toggleRow(masterCheckbox, targetClass) {
        const checkboxes = document.querySelectorAll('.' + targetClass);
        checkboxes.forEach(cb => {
            if(!cb.disabled) { cb.checked = masterCheckbox.checked; }
        });
    }

    document.getElementById('masterToggle').addEventListener('change', function() {
        const isChecked = this.checked;
        const allCheckboxes = document.querySelectorAll('#matrixTable input[type="checkbox"]');
        allCheckboxes.forEach(cb => {
            if(!cb.disabled) { cb.checked = isChecked; }
        });
    });
</script>
@endsection