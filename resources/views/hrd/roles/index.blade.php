@extends('layouts.app')

@section('content')
<div class="space-y-4 sm:space-y-6 pb-10">
    <!-- Banner Hijau Khas Menu Master/HRD -->
    <div class="relative bg-[#11763e] rounded-2xl p-4 sm:p-8 overflow-hidden shadow-lg mb-4 sm:mb-6">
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
            <span class="bg-black/20 text-emerald-50 px-3 sm:px-4 py-1 sm:py-1.5 rounded-full text-[10px] sm:text-[11px] font-semibold tracking-wide inline-flex items-center leading-tight border border-white/10">
                Pengaturan Akses &bull; Tahun Operasional {{ date('Y') }}
            </span>
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 sm:gap-6 lg:gap-8 w-full">
            <!-- Left: Title & Description -->
            <div class="w-full lg:w-auto flex-1 pr-0 lg:pr-8">
                <h1 class="text-xl sm:text-3xl lg:text-[32px] font-extrabold text-white mb-1.5 sm:mb-3 tracking-tight leading-tight">Manajemen Permission</h1>
                <div class="text-emerald-50/90 text-xs sm:text-[14px] font-normal leading-relaxed max-w-xl mb-3 sm:mb-7">
                    Kelola dan tambah hak akses permission serta kontrol wewenang role pengguna secara dinamis dan fleksibel.
                </div>
                <div class="flex flex-wrap items-center gap-3 sm:gap-6 text-[11px] sm:text-[12px] text-emerald-100 font-medium">
                    <div class="flex items-center space-x-1.5 sm:space-x-2">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        <span>{{ $permissions->count() }} Permission Terdaftar</span>
                    </div>
                    <div class="flex items-center space-x-1.5 sm:space-x-2">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <span>{{ $roles->count() }} Role Aktif</span>
                    </div>
                </div>
            </div>

            <!-- Right: Action Button -->
            <div class="shrink-0 flex items-center">
                <button type="button" 
                        onclick="openAddModal()" 
                        class="inline-flex items-center space-x-2 bg-white text-emerald-900 hover:bg-emerald-50 px-4 py-2.5 sm:py-3 rounded-xl text-xs sm:text-[13px] font-bold transition-all shadow-sm cursor-pointer whitespace-nowrap active:scale-95">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>Tambah Permission</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-xs sm:text-sm flex items-center justify-between shadow-xs">
        <div class="flex items-center space-x-2">
            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800 text-base font-bold cursor-pointer">&times;</button>
    </div>
    @endif

    @if(session('error'))
    <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-xs sm:text-sm flex items-center justify-between shadow-xs">
        <div class="flex items-center space-x-2">
            <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span class="font-medium">{{ session('error') }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-800 text-base font-bold cursor-pointer">&times;</button>
    </div>
    @endif

    @if($errors->any())
    <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-xs sm:text-sm shadow-xs">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Search & Filter Controls (Satu Baris Kompak & Terpadu Tanpa Celah Kosong) -->
    <div class="flex flex-wrap sm:flex-nowrap items-center gap-2.5">
        <!-- Input Search (Fleksibel mengisi sisa ruang secara proporsional) -->
        <div class="relative flex-1 min-w-[200px]">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <input type="text" id="filter-search" oninput="filterTable()" placeholder="Cari permission..." class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-full text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-[#11763e] shadow-2xs transition-all">
        </div>

        <!-- Filter Modul Dropdown -->
        <div class="relative shrink-0">
            <select id="filter-module" onchange="filterTable()" class="appearance-none bg-white border border-slate-200 rounded-full px-4 py-2.5 pr-8 text-xs sm:text-sm font-medium text-slate-700 hover:border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-[#11763e] shadow-2xs cursor-pointer transition-all">
                <option value="">Semua Modul</option>
                @php
                    $modules = $permissions->map(function($p) {
                        $parts = explode('.', $p->name);
                        return count($parts) > 1 ? ucfirst($parts[0]) : (count($parts = explode('_', $p->name)) > 1 ? ucfirst(end($parts)) : 'Umum');
                    })->unique()->sort()->values();
                @endphp
                @foreach($modules as $mod)
                    <option value="{{ strtolower($mod) }}">{{ $mod }}</option>
                @endforeach
            </select>
            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </div>
        </div>

        <!-- Filter Guard Dropdown -->
        <div class="relative shrink-0">
            <select id="filter-guard" onchange="filterTable()" class="appearance-none bg-white border border-slate-200 rounded-full px-4 py-2.5 pr-8 text-xs sm:text-sm font-medium text-slate-700 hover:border-slate-300 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-[#11763e] shadow-2xs cursor-pointer transition-all">
                <option value="">Semua Guard</option>
                @php
                    $guards = $permissions->pluck('guard_name')->unique()->values();
                @endphp
                @foreach($guards as $g)
                    <option value="{{ strtolower($g) }}">{{ $g }}</option>
                @endforeach
            </select>
            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </div>
        </div>

        <!-- Tombol Lihat Role (Langsung berdampingan di baris yang sama tanpa celah kosong) -->
        <div class="shrink-0">
            <a href="{{ route('hrd.roles.list') }}" 
               class="inline-flex items-center gap-2.5 px-4 sm:px-5 py-2.5 bg-white hover:bg-emerald-50/50 border border-slate-200 hover:border-emerald-300 text-slate-700 hover:text-[#11763e] rounded-full text-xs sm:text-sm font-bold shadow-2xs hover:shadow-xs transition-all cursor-pointer whitespace-nowrap active:scale-95">
                <svg class="w-4 h-4 text-[#11763e] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <span>Lihat Daftar Role</span>
                <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-[#11763e] font-extrabold text-xs shrink-0">
                    {{ $roles->count() }}
                </span>
            </a>
        </div>
    </div>

    <!-- Table Card (Sesuai Referensi Gambar) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm border-collapse" id="permission-table">
                <thead>
                    <tr class="border-b border-slate-100 text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-4 px-6 text-center w-16">
                            <div class="inline-flex items-center gap-1">
                                <span>NO</span>
                                <svg class="w-3 h-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg>
                            </div>
                        </th>
                        <th class="py-4 px-6">
                            <div class="inline-flex items-center gap-1">
                                <span>NAMA PERMISSION</span>
                                <svg class="w-3 h-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg>
                            </div>
                        </th>
                        <th class="py-4 px-6">MODUL</th>
                        <th class="py-4 px-6">
                            <div class="inline-flex items-center gap-1">
                                <span>GUARD</span>
                                <svg class="w-3 h-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg>
                            </div>
                        </th>
                        <th class="py-4 px-6 text-center w-28">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($permissions as $index => $perm)
                        @php
                            $parts = explode('.', $perm->name);
                            if (count($parts) > 1) {
                                $moduleName = ucfirst($parts[0]);
                            } else {
                                $subParts = explode('_', $perm->name);
                                $moduleName = count($subParts) > 1 ? ucfirst(end($subParts)) : 'Umum';
                            }
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition-colors perm-row" data-name="{{ strtolower($perm->name) }}" data-module="{{ strtolower($moduleName) }}" data-guard="{{ strtolower($perm->guard_name) }}">
                            <td class="py-4 px-6 text-center text-slate-500 font-bold row-index">
                                {{ $index + 1 }}
                            </td>
                            <td class="py-4 px-6 font-semibold text-slate-800 tracking-tight">
                                {{ $perm->name }}
                            </td>
                            <td class="py-4 px-6 text-slate-600">
                                {{ $moduleName }}
                            </td>
                            <td class="py-4 px-6 text-slate-500 lowercase">
                                {{ $perm->guard_name ?? 'web' }}
                            </td>
                            <td class="py-4 px-6 text-center">
                                <div class="inline-flex items-center justify-center gap-2">
                                    <!-- Edit Button -->
                                    <button type="button" 
                                            onclick="openEditModal({{ $perm->id }}, '{{ addslashes($perm->name) }}', '{{ addslashes($perm->guard_name ?? 'web') }}')"
                                            class="w-8 h-8 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-[#11763e] flex items-center justify-center transition-all cursor-pointer shadow-2xs" 
                                            title="Edit Permission">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </button>

                                    <!-- Delete Button -->
                                    <button type="button" 
                                            onclick="openDeleteModal({{ $perm->id }}, '{{ addslashes($perm->name) }}')"
                                            class="w-8 h-8 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition-all cursor-pointer shadow-2xs" 
                                            title="Hapus Permission">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                Belum ada permission yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                    <tr id="no-search-results" class="hidden">
                        <td colspan="5" class="py-12 text-center text-slate-400">
                            Tidak ditemukan permission yang sesuai dengan filter pencarian.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL: TAMBAH PERMISSION                   -->
<!-- ========================================== -->
<div id="modal-tambah-permission" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100 animate-in fade-in zoom-in duration-150">
        <div class="flex justify-between items-center mb-4 pb-2 border-b border-slate-100">
            <h3 class="text-base font-extrabold text-slate-800">Tambah Permission Baru</h3>
            <button type="button" onclick="closeAddModal()" class="text-slate-400 hover:text-slate-600 text-lg font-bold cursor-pointer">&times;</button>
        </div>

        <form method="POST" action="{{ route('hrd.permissions.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Permission <span class="text-rose-500">*</span></label>
                <input type="text" name="name" placeholder="Contoh: approve_po, kelola_aset, presensi.lihat" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-[#11763e]">
                <p class="text-[10px] text-slate-400 mt-1">Gunakan huruf kecil dengan titik atau underscore, contoh: <code>buat_po</code> atau <code>presensi.lihat</code>.</p>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Guard Name</label>
                <input type="text" name="guard_name" value="web" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-[#11763e]">
                <p class="text-[10px] text-slate-400 mt-1">Default guard adalah <code>web</code>.</p>
            </div>

            <div class="flex items-center justify-end space-x-2 pt-3">
                <button type="button" onclick="closeAddModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-[#11763e] hover:bg-[#0a4520] text-white font-bold text-xs rounded-xl shadow-md transition-all cursor-pointer">
                    Simpan Permission
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL: EDIT PERMISSION                     -->
<!-- ========================================== -->
<div id="modal-edit-permission" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100 animate-in fade-in zoom-in duration-150">
        <div class="flex justify-between items-center mb-4 pb-2 border-b border-slate-100">
            <h3 class="text-base font-extrabold text-slate-800">Edit Permission</h3>
            <button type="button" onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600 text-lg font-bold cursor-pointer">&times;</button>
        </div>

        <form id="form-edit-permission" method="POST" action="" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Permission <span class="text-rose-500">*</span></label>
                <input type="text" id="edit-permission-name" name="name" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-[#11763e]">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Guard Name</label>
                <input type="text" id="edit-permission-guard" name="guard_name" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-[#11763e]">
            </div>

            <div class="flex items-center justify-end space-x-2 pt-3">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-[#11763e] hover:bg-[#0a4520] text-white font-bold text-xs rounded-xl shadow-md transition-all cursor-pointer">
                    Perbarui Permission
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL: HAPUS PERMISSION                    -->
<!-- ========================================== -->
<div id="modal-delete-permission" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-2xl border border-slate-100 animate-in fade-in zoom-in duration-150 text-center">
        <div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mx-auto mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
        </div>
        <h3 class="text-base font-bold text-slate-800 mb-1">Konfirmasi Hapus</h3>
        <p class="text-xs text-slate-500 mb-6 leading-relaxed">Apakah Anda yakin ingin menghapus permission <strong id="delete-permission-name" class="text-slate-800"></strong>? Tindakan ini tidak dapat dibatalkan.</p>

        <form id="form-delete-permission" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="flex items-center space-x-3">
                <button type="button" onclick="closeDeleteModal()" class="flex-1 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-colors cursor-pointer">Batal</button>
                <button type="submit" class="flex-1 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl transition-colors shadow-sm cursor-pointer">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>

<script>
    function filterTable() {
        const search = (document.getElementById('filter-search').value || '').toLowerCase().trim();
        const mod = (document.getElementById('filter-module').value || '').toLowerCase().trim();
        const guard = (document.getElementById('filter-guard').value || '').toLowerCase().trim();

        const rows = document.querySelectorAll('.perm-row');
        let visibleCount = 0;

        rows.forEach(row => {
            const name = row.dataset.name || '';
            const rowMod = row.dataset.module || '';
            const rowGuard = row.dataset.guard || '';

            const matchSearch = !search || name.includes(search);
            const matchMod = !mod || rowMod === mod;
            const matchGuard = !guard || rowGuard === guard;

            if (matchSearch && matchMod && matchGuard) {
                row.style.display = '';
                visibleCount++;
                const indexCell = row.querySelector('.row-index');
                if (indexCell) {
                    indexCell.textContent = visibleCount;
                }
            } else {
                row.style.display = 'none';
            }
        });

        const noResultRow = document.getElementById('no-search-results');
        if (noResultRow) {
            noResultRow.classList.toggle('hidden', visibleCount > 0);
        }
    }

    function openAddModal() {
        document.getElementById('modal-tambah-permission').classList.remove('hidden');
    }

    function closeAddModal() {
        document.getElementById('modal-tambah-permission').classList.add('hidden');
    }

    function openEditModal(id, name, guard) {
        const form = document.getElementById('form-edit-permission');
        form.action = `/hrd/permissions/${id}`;
        document.getElementById('edit-permission-name').value = name;
        document.getElementById('edit-permission-guard').value = guard;
        document.getElementById('modal-edit-permission').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('modal-edit-permission').classList.add('hidden');
    }

    function openDeleteModal(id, name) {
        const form = document.getElementById('form-delete-permission');
        form.action = `/hrd/permissions/${id}`;
        document.getElementById('delete-permission-name').textContent = "'" + name + "'";
        document.getElementById('modal-delete-permission').classList.remove('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('modal-delete-permission').classList.add('hidden');
    }
</script>
@endsection
