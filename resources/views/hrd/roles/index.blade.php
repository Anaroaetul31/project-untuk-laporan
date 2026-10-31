@extends('layouts.app')

@section('content')
@php
    $currentTab = request('tab', 'matriks');
    $selectedRoleId = (int) request('role_id', $roles->first()?->id ?? 1);
    $selectedRole = $roles->firstWhere('id', $selectedRoleId) ?? $roles->first();
    $rolePermissionNames = $selectedRole ? $selectedRole->permissions->pluck('name')->toArray() : [];
@endphp

<div class="space-y-4 sm:space-y-6 pb-12">
    <!-- Header Banner -->
    <div class="relative bg-[#11763e] rounded-2xl p-5 sm:p-7 overflow-hidden shadow-lg text-white">
        <div class="absolute -top-32 -right-20 w-[500px] h-[500px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute -bottom-48 left-1/4 w-[480px] h-[480px] rounded-full bg-black/5 pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-5 w-full">
            <div class="max-w-2xl">
                <div class="mb-2">
                    <span class="bg-black/20 text-emerald-100 px-3 py-1 rounded-full text-[10px] sm:text-[11px] font-semibold tracking-wide inline-flex items-center border border-white/10">
                        <span>Role & Permission Management</span>
                    </span>
                </div>
                <h1 class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-white mb-1.5 tracking-tight">Role & Permission</h1>
                <p class="text-emerald-50/90 text-xs sm:text-sm leading-relaxed mb-3">
                    Atur wewenang pengguna secara fleksibel dan aman. Tentukan permission (izin tindakan) untuk setiap role di sistem absensi.
                </p>
                <div class="flex flex-wrap items-center gap-2.5 sm:gap-4 text-xs text-emerald-100 font-medium">
                    <span class="inline-flex items-center space-x-1.5 bg-black/15 px-2.5 py-1 rounded-lg border border-white/10">
                        <svg class="w-3.5 h-3.5 text-emerald-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <span>{{ $roles->count() }} Role Aktif</span>
                    </span>
                    <span class="inline-flex items-center space-x-1.5 bg-black/15 px-2.5 py-1 rounded-lg border border-white/10">
                        <svg class="w-3.5 h-3.5 text-amber-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        <span>{{ \Spatie\Permission\Models\Permission::count() }} Permission Terdaftar</span>
                    </span>
                    <span class="inline-flex items-center space-x-1.5 bg-black/15 px-2.5 py-1 rounded-lg border border-white/10">
                        <svg class="w-3.5 h-3.5 text-sky-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <span>{{ \App\Models\User::count() }} Akun Terdaftar</span>
                    </span>
                </div>
            </div>

            <!-- Quick Action: Tambah Role Baru -->
            <div class="shrink-0 w-full sm:w-auto">
                <button type="button" onclick="document.getElementById('modal-tambah-role').classList.remove('hidden')" class="w-full sm:w-auto px-4 py-2.5 bg-white hover:bg-emerald-50 active:scale-95 text-[#11763e] font-bold text-xs rounded-xl shadow-md hover:shadow-lg transition-all flex items-center justify-center space-x-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>Tambah Role Baru</span>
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
        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800 text-base font-bold">&times;</button>
    </div>
    @endif

    @if(session('error'))
    <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-xs sm:text-sm flex items-center justify-between shadow-xs">
        <div class="flex items-center space-x-2">
            <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span class="font-medium">{{ session('error') }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-800 text-base font-bold">&times;</button>
    </div>
    @endif

    <!-- Tab Navigation -->
    <div class="bg-white p-1.5 sm:p-2 rounded-2xl border border-slate-200 shadow-2xs inline-flex flex-wrap sm:flex-nowrap items-center gap-1.5 w-full sm:w-auto">
        <a href="{{ route('hrd.roles.index', ['tab' => 'matriks', 'role_id' => $selectedRoleId]) }}" 
           class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold flex items-center justify-center space-x-2 transition-all flex-1 sm:flex-initial {{ $currentTab === 'matriks' ? 'bg-[#11763e] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            <span class="whitespace-nowrap">Matriks Role & Permission</span>
        </a>
        <a href="{{ route('hrd.roles.index', ['tab' => 'roles']) }}" 
           class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold flex items-center justify-center space-x-2 transition-all flex-1 sm:flex-initial {{ $currentTab === 'roles' ? 'bg-[#11763e] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            <span class="whitespace-nowrap">Daftar Role ({{ $roles->count() }})</span>
        </a>
        <a href="{{ route('hrd.roles.index', ['tab' => 'users']) }}" 
           class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold flex items-center justify-center space-x-2 transition-all flex-1 sm:flex-initial {{ $currentTab === 'users' ? 'bg-[#11763e] text-white shadow-xs' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            <span class="whitespace-nowrap">Penetapan Role Pegawai</span>
        </a>
    </div>

    <!-- ========================================== -->
    <!-- TAB 1: MATRIKS ROLE & PERMISSION           -->
    <!-- ========================================== -->
    @if($currentTab === 'matriks')
    <div class="space-y-6">
        <!-- Role Selector -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center space-x-3.5 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-[#11763e] flex items-center justify-center shrink-0 border border-emerald-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h3 class="text-sm font-bold text-slate-800 leading-tight">Pilih Role untuk Dikonfigurasi</h3>
                    <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                        Klik salah satu role untuk mengatur hak akses dan permission-nya.
                    </p>
                </div>
            </div>

            <!-- Role Pills (Scroll horizontal halus & rapi di layar sempit / mobile) -->
            <div class="flex items-center gap-2 overflow-x-auto pb-1 max-w-full scrollbar-none">
                @foreach($roles as $r)
                @php
                    $isSelected = $selectedRoleId === $r->id;
                @endphp
                <a href="{{ route('hrd.roles.index', ['tab' => 'matriks', 'role_id' => $r->id]) }}" 
                   class="px-3.5 py-2 rounded-xl text-xs font-bold transition-all inline-flex items-center space-x-2 shrink-0 whitespace-nowrap border {{ $isSelected ? 'bg-[#11763e] border-[#11763e] text-white shadow-xs' : 'bg-slate-50 hover:bg-slate-100 text-slate-700 border-slate-200 hover:border-slate-300' }}">
                    <span class="capitalize">{{ $r->name }}</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-mono tracking-tight font-semibold {{ $isSelected ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-600' }}">
                        {{ $r->permissions->count() }} izin aktif
                    </span>
                </a>
                @endforeach
            </div>
        </div>

        @if($selectedRole)
        <!-- Form Update Permissions for Selected Role -->
        <form method="POST" action="{{ route('hrd.roles.update-permissions', $selectedRole->id) }}" id="form-permissions">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-6">
                <div class="p-4 sm:p-6 bg-slate-50 border-b border-slate-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <h2 class="text-base sm:text-lg font-extrabold text-slate-800">Konfigurasi Permission: <span class="capitalize text-emerald-800">{{ $selectedRole->name }}</span></h2>
                        <p class="text-xs text-slate-500">Beri tanda centang pada permission yang diizinkan untuk role ini, lalu klik Simpan Perubahan.</p>
                    </div>

                    <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 w-full sm:w-auto">
                        <button type="button" onclick="toggleSelectAllPermissions(true)" class="flex-1 sm:flex-initial px-3 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold text-xs rounded-xl transition-colors cursor-pointer text-center whitespace-nowrap">
                            Centang Semua
                        </button>
                        <button type="button" onclick="toggleSelectAllPermissions(false)" class="flex-1 sm:flex-initial px-3 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold text-xs rounded-xl transition-colors cursor-pointer text-center whitespace-nowrap">
                            Hapus Centang
                        </button>
                        <button type="submit" class="w-full sm:w-auto px-5 py-2.5 bg-[#11763e] hover:bg-[#0a4520] text-white font-bold text-xs rounded-xl shadow-md transition-all flex items-center justify-center space-x-1.5 cursor-pointer whitespace-nowrap">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </div>

                <!-- Grouped Permissions Checkboxes -->
                <div class="p-3.5 sm:p-6 space-y-4 sm:space-y-6">
                    @foreach($groupedPermissions as $groupTitle => $groupItems)
                    @if($groupItems->isNotEmpty())
                    <div class="border border-slate-200 rounded-xl p-3.5 sm:p-5 bg-white shadow-2xs">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 mb-3 pb-2.5 border-b border-slate-100">
                            <div class="flex items-center space-x-2 min-w-0">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 shrink-0"></span>
                                <h4 class="text-xs sm:text-sm font-bold text-slate-800 uppercase tracking-wide truncate">{{ $groupTitle }}</h4>
                                <span class="text-[11px] text-slate-400 font-mono shrink-0">({{ $groupItems->count() }} izin)</span>
                            </div>
                            <div class="flex items-center space-x-2 text-[11px] shrink-0 sm:ml-auto">
                                <button type="button" onclick="toggleGroupCheckboxes('{{ Str::slug($groupTitle) }}', true)" class="text-emerald-700 hover:text-emerald-800 hover:underline font-semibold cursor-pointer">Centang Bagian Ini</button>
                                <span class="text-slate-300">|</span>
                                <button type="button" onclick="toggleGroupCheckboxes('{{ Str::slug($groupTitle) }}', false)" class="text-slate-500 hover:text-slate-700 hover:underline font-semibold cursor-pointer">Hapus Centang</button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                            @foreach($groupItems as $perm)
                            @php
                                $isChecked = in_array($perm->name, $rolePermissionNames, true);
                            @endphp
                            <label class="flex items-start space-x-3 p-2.5 rounded-xl border {{ $isChecked ? 'border-emerald-200 bg-emerald-50/40' : 'border-slate-100 bg-slate-50/60 hover:bg-slate-100/60' }} transition-colors cursor-pointer group">
                                <input type="checkbox" name="permissions[]" value="{{ $perm->name }}" {{ $isChecked ? 'checked' : '' }} class="perm-checkbox perm-group-{{ Str::slug($groupTitle) }} mt-0.5 rounded text-[#11763e] focus:ring-emerald-500 w-4 h-4 cursor-pointer">
                                <div class="min-w-0">
                                    <div class="text-xs font-bold text-slate-800 group-hover:text-emerald-700 transition-colors">
                                        {{ $permissionLabels[$perm->name] ?? $perm->name }}
                                    </div>
                                    <div class="text-[10px] text-slate-400 font-mono truncate" title="{{ $perm->name }}">
                                        {{ $perm->name }}
                                    </div>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    @endforeach
                </div>

                <div class="px-5 py-4 sm:px-6 bg-slate-50/80 border-t border-slate-200/80 flex flex-col sm:flex-row justify-between items-center gap-4">
                    <div class="flex items-center gap-2 text-xs text-slate-500">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Pastikan hak akses yang dicentang sudah sesuai kebutuhan role <strong class="text-slate-700 capitalize">{{ $selectedRole->name }}</strong>.</span>
                    </div>
                    <button type="submit" class="w-full sm:w-auto px-5 py-2.5 bg-[#11763e] hover:bg-[#0d5c30] active:scale-[0.98] text-white font-semibold text-xs rounded-xl shadow-xs hover:shadow transition-all flex items-center justify-center gap-2 cursor-pointer shrink-0">
                        <svg class="w-4 h-4 shrink-0 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        <span>Simpan Perubahan Role</span>
                    </button>
                </div>
            </div>
        </form>
        @endif
    </div>
    @endif

    <!-- ========================================== -->
    <!-- TAB 2: DAFTAR ROLE                         -->
    <!-- ========================================== -->
    @if($currentTab === 'roles')
    <div class="space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($roles as $role)
            @php
                $isSystemRole = in_array(strtolower($role->name), ['admin', 'super_admin'], true);
            @endphp
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
                <div>
                    <div class="flex justify-between items-start mb-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-[#11763e] flex items-center justify-center font-bold text-base uppercase">
                            {{ substr($role->name, 0, 2) }}
                        </div>
                        @if($isSystemRole)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">Sistem Bawaan</span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Kustom</span>
                        @endif
                    </div>
                    <h3 class="text-base font-extrabold text-slate-800 capitalize mb-1">{{ $role->name }}</h3>
                    <p class="text-xs text-slate-500 mb-4">Guard: <code class="font-mono text-emerald-700">{{ $role->guard_name }}</code></p>

                    <div class="space-y-1.5 py-3 border-y border-slate-100 text-xs">
                        <div class="flex justify-between text-slate-600">
                            <span>Jumlah Izin:</span>
                            <strong class="text-emerald-700 font-bold">{{ $role->permissions->count() }} Permission</strong>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>Pengguna Aktif:</span>
                            <strong class="text-slate-800 font-bold">{{ $role->users_count }} Orang</strong>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-2 flex items-center gap-2">
                    <a href="{{ route('hrd.roles.index', ['tab' => 'matriks', 'role_id' => $role->id]) }}" class="flex-1 py-2 bg-[#11763e] hover:bg-[#0a4520] text-white font-bold text-xs rounded-xl text-center transition-colors">
                        Atur Permission
                    </a>
                    @if(!$isSystemRole)
                    <form method="POST" action="{{ route('hrd.roles.destroy', $role->id) }}" id="form-delete-role-{{ $role->id }}">
                        @csrf
                        @method('DELETE')
                        <button type="button" onclick="confirmDeleteRole('form-delete-role-{{ $role->id }}', '{{ $role->name }}')" class="p-2 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-xl transition-colors cursor-pointer" title="Hapus Role {{ $role->name }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </form>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- ========================================== -->
    <!-- TAB 3: PENETAPAN ROLE PEGAWAI              -->
    <!-- ========================================== -->
    @if($currentTab === 'users')
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 sm:p-6 bg-slate-50 border-b border-slate-200">
            <h3 class="text-base font-extrabold text-slate-800">Daftar Akun Pengguna & Role</h3>
            <p class="text-xs text-slate-500">Tentukan role untuk masing-masing pegawai di bawah. Perubahan role akan langsung mengubah hak akses pengguna seketika.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-600">
                <thead class="bg-slate-100/90 text-[11px] font-bold uppercase tracking-wider text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="py-4 px-6 min-w-[240px]">Pegawai / Akun</th>
                        <th class="py-4 px-6 min-w-[180px]">Divisi & Jabatan</th>
                        <th class="py-4 px-6 min-w-[150px] text-center">Role Saat Ini</th>
                        <th class="py-4 px-6 min-w-[250px] text-right">Aksi Penetapan Role</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($users as $u)
                    @php
                        $userRoleName = $u->roles->first()?->name ?? ($u->employee?->role ?? 'pegawai');
                        $empName = $u->employee ? $u->employee->full_name : ($u->nama ?? 'Pengguna');
                        $initials = strtoupper(substr($empName, 0, 2));
                        $isHighRole = in_array($userRoleName, ['manager', 'admin', 'super_admin']);
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition-colors">
                        <td class="py-4 px-6 align-middle">
                            <div class="flex items-center space-x-3.5">
                                <div class="w-10 h-10 rounded-xl {{ $isHighRole ? 'bg-emerald-100 text-[#11763e] border border-emerald-200' : 'bg-slate-100 text-slate-700 border border-slate-200' }} flex items-center justify-center font-bold text-xs uppercase shrink-0 shadow-2xs">
                                    {{ $initials }}
                                </div>
                                <div class="min-w-0">
                                    <div class="font-bold text-slate-800 text-[13px] truncate">{{ $empName }}</div>
                                    <div class="text-[11px] text-slate-400 font-mono flex items-center gap-1 mt-0.5">
                                        <svg class="w-3 h-3 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" /></svg>
                                        <span class="truncate">{{ $u->email }}</span>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-6 align-middle">
                            <div class="font-semibold text-slate-800 text-xs">{{ $u->employee?->department ?? 'Umum' }}</div>
                            <div class="text-[11px] text-slate-400 mt-0.5">{{ $u->employee?->position ?? 'Staf' }}</div>
                        </td>
                        <td class="py-4 px-6 align-middle text-center">
                            @if(in_array($userRoleName, ['manager', 'admin', 'super_admin']))
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider bg-emerald-100 text-[#11763e] border border-emerald-200/80 shadow-2xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                    {{ $userRoleName }}
                                </span>
                            @elseif($userRoleName === 'hrd')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider bg-amber-100 text-amber-800 border border-amber-200/80 shadow-2xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                                    {{ $userRoleName }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider bg-slate-100 text-slate-600 border border-slate-200 shadow-2xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                    {{ $userRoleName }}
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-6 align-middle text-right">
                            <form method="POST" action="{{ route('hrd.roles.assign-user') }}" class="inline-flex items-center justify-end space-x-2">
                                @csrf
                                <input type="hidden" name="user_id" value="{{ $u->id }}">
                                <div class="relative">
                                    <select name="role_name" class="bg-white border border-slate-200 rounded-xl pl-3.5 pr-8 py-2 text-xs font-semibold text-slate-700 focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 capitalize cursor-pointer shadow-2xs hover:border-slate-300 transition-colors min-w-[130px]">
                                        @foreach($roles as $r)
                                        <option value="{{ $r->name }}" {{ $userRoleName === $r->name ? 'selected' : '' }}>
                                            {{ ucfirst($r->name) }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="submit" class="px-4 py-2 bg-[#11763e] hover:bg-[#0a4520] active:scale-95 text-white font-bold text-xs rounded-xl shadow-xs hover:shadow transition-all cursor-pointer inline-flex items-center gap-1.5 shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    <span>Terapkan</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-12 text-center text-slate-400">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-10 h-10 text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                                <span class="text-xs font-medium">Belum ada data pengguna terdaftar.</span>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
        <div class="p-4 bg-slate-50 border-t border-slate-100">
            {{ $users->appends(['tab' => 'users'])->links() }}
        </div>
        @endif
    </div>
    @endif
</div>

<!-- ========================================== -->
<!-- MODAL: TAMBAH ROLE BARU                   -->
<!-- ========================================== -->
<div id="modal-tambah-role" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100 animate-in fade-in zoom-in duration-150">
        <div class="flex justify-between items-center mb-4 pb-2 border-b border-slate-100">
            <h3 class="text-base font-extrabold text-slate-800">Tambah Role Kustom Baru</h3>
            <button type="button" onclick="document.getElementById('modal-tambah-role').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg font-bold cursor-pointer">&times;</button>
        </div>

        <form method="POST" action="{{ route('hrd.roles.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Role <span class="text-rose-500">*</span></label>
                <input type="text" name="name" placeholder="Contoh: supervisor, bendahara, koordinator" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:bg-white focus:ring-1 focus:ring-emerald-500">
                <p class="text-[10px] text-slate-400 mt-1">Nama role akan otomatis diformat huruf kecil (lowercase).</p>
            </div>

            <div class="flex items-center justify-end space-x-2 pt-2">
                <button type="button" onclick="document.getElementById('modal-tambah-role').classList.add('hidden')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 bg-[#11763e] hover:bg-[#0a4520] text-white font-bold text-xs rounded-xl shadow-md transition-all cursor-pointer">
                    Simpan Role
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL: KONFIRMASI HAPUS ROLE               -->
<!-- ========================================== -->
<div id="modal-delete-role" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-2xl border border-slate-100 animate-in fade-in zoom-in duration-150 text-center">
        <div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center mx-auto mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
        </div>
        <h3 class="text-base font-bold text-slate-800 mb-1">Konfirmasi Hapus Role</h3>
        <p class="text-xs text-slate-500 mb-6 leading-relaxed">Apakah Anda yakin ingin menghapus role <strong id="delete-role-name" class="text-slate-800"></strong>? Tindakan ini tidak dapat dibatalkan.</p>

        <div class="flex items-center space-x-3">
            <button type="button" onclick="closeDeleteRoleModal()" class="flex-1 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-colors cursor-pointer">Batal</button>
            <button type="button" id="btn-submit-delete-role" class="flex-1 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl transition-colors shadow-sm cursor-pointer">Ya, Hapus</button>
        </div>
    </div>
</div>

<script>
    function toggleSelectAllPermissions(state) {
        document.querySelectorAll('.perm-checkbox').forEach(cb => cb.checked = state);
    }

    function toggleGroupCheckboxes(groupSlug, state) {
        document.querySelectorAll('.perm-group-' + groupSlug).forEach(cb => cb.checked = state);
    }

    let roleFormToSubmit = null;
    function confirmDeleteRole(formId, roleName) {
        roleFormToSubmit = document.getElementById(formId);
        document.getElementById('delete-role-name').textContent = "'" + roleName + "'";
        document.getElementById('modal-delete-role').classList.remove('hidden');
    }

    function closeDeleteRoleModal() {
        document.getElementById('modal-delete-role').classList.add('hidden');
        roleFormToSubmit = null;
    }

    document.getElementById('btn-submit-delete-role').addEventListener('click', function() {
        if (roleFormToSubmit) {
            roleFormToSubmit.submit();
        }
    });
</script>
@endsection
