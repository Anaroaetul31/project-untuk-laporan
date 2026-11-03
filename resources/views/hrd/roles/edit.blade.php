@extends('layouts.app')

@section('content')
<style>
    /* Styling khusus form role agar konsisten, rapi, dan berdampingan sempurna */
    .role-edit-container {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
        align-items: flex-start;
    }
    @media (min-width: 900px) {
        .role-edit-container {
            flex-direction: row;
        }
        .role-edit-sidebar {
            width: 320px;
            flex-shrink: 0;
            position: sticky;
            top: 1.5rem;
        }
        .role-edit-content {
            flex: 1;
            min-width: 0;
            width: 100%;
        }
    }
</style>

<div class="space-y-5 pb-12">
    <!-- Header Card (Ringkas, Elegan, Font Proporsional) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-1.5 mb-1">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-[#11763e] border border-emerald-100">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#11763e]"></span>
                    PENGATURAN AKSES
                </span>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-800 tracking-tight">
                Edit Role: <span class="capitalize text-[#11763e]">{{ $role->name }}</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Perbarui nama role atau sesuaikan hak akses (permissions) untuk role ini.</p>
        </div>

        <div>
            <a href="{{ route('hrd.roles.list') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs sm:text-sm transition-colors cursor-pointer shadow-2xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                <span>Kembali ke Daftar Role</span>
            </a>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-xs sm:text-sm flex items-center justify-between shadow-xs">
        <div class="flex items-center space-x-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-800 font-bold cursor-pointer">&times;</button>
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

    <!-- Form Edit Role & Hak Akses (Berdampingan Bersih: Sidebar 320px + Content Fleksibel) -->
    <form method="POST" action="{{ route('hrd.roles.update', $role->id) }}">
        @csrf
        @method('PUT')

        <div class="role-edit-container">
            <!-- Kolom Kiri: Data Role (Lebar pas 320px, tidak lebar melar ke samping) -->
            <div class="role-edit-sidebar w-full bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-4">
                <div class="border-b border-slate-100 pb-3">
                    <h2 class="text-base font-bold text-slate-800">Data Role</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Informasi identitas dasar role pengguna.</p>
                </div>

                <div>
                    <label class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1.5">Nama Role <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $role->name) }}" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs sm:text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-[#11763e] transition-all">
                    <p class="text-[11px] text-slate-400 mt-1">Nama role akan otomatis diformat huruf kecil.</p>
                </div>

                <div>
                    <label class="block text-xs sm:text-sm font-semibold text-slate-700 mb-1.5">Guard Name <span class="text-rose-500">*</span></label>
                    <select name="guard_name" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-xs sm:text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-[#11763e] cursor-pointer transition-all">
                        <option value="web" {{ old('guard_name', $role->guard_name) === 'web' ? 'selected' : '' }}>web</option>
                        <option value="api" {{ old('guard_name', $role->guard_name) === 'api' ? 'selected' : '' }}>api</option>
                    </select>
                </div>

                <div class="pt-2 space-y-2">
                    <button type="submit" class="w-full py-2.5 px-4 bg-[#11763e] hover:bg-[#0a4520] active:scale-98 text-white font-bold text-xs sm:text-sm rounded-xl shadow-xs transition-all flex items-center justify-center space-x-1.5 cursor-pointer">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        <span>Update Role</span>
                    </button>
                    <a href="{{ route('hrd.roles.list') }}" class="w-full py-2 px-4 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs sm:text-sm rounded-xl transition-colors flex items-center justify-center cursor-pointer">
                        Batal
                    </a>
                </div>
            </div>

            <!-- Kolom Kanan: Hak Akses Permission (Tampil langsung di samping kanan) -->
            <div class="role-edit-content bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-xs space-y-5">
                <!-- Header Hak Akses & Tombol Pilih Semua -->
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div class="flex items-center space-x-2.5">
                        <div class="w-8 h-8 rounded-lg bg-emerald-50 text-[#11763e] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-slate-800">Hak Akses Permission</h2>
                            <p class="text-xs text-slate-500">Centang izin yang diberikan kepada role ini.</p>
                        </div>
                    </div>

                    <button type="button" 
                            id="btn-toggle-all"
                            onclick="toggleSelectAll()" 
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold shadow-2xs transition-all cursor-pointer">
                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                        <span id="label-toggle-all">Pilih Semua</span>
                    </button>
                </div>

                <!-- Group-group Permission Berdasarkan Modul -->
                <div class="space-y-5">
                    @foreach($groupedPermissions as $groupTitle => $groupItems)
                    @if($groupItems->isNotEmpty())
                    <div class="space-y-2.5">
                        <!-- Group Header (Persis Style Referensi) -->
                        <div class="flex items-center justify-between text-xs font-bold text-slate-500 uppercase tracking-wider">
                            <div class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                <span>{{ $groupTitle }}</span>
                            </div>
                            <span class="text-xs font-medium lowercase text-slate-400">{{ $groupItems->count() }} permission</span>
                        </div>

                        <!-- Grid Checkbox 2 Kolom (Persis Style Referensi Gambar) -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            @foreach($groupItems as $perm)
                            @php
                                $isChecked = in_array($perm->name, $rolePermissionNames, true);
                            @endphp
                            <label class="group relative flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/20 transition-all cursor-pointer has-checked:border-emerald-500 has-checked:bg-emerald-50/30">
                                <div class="flex items-center gap-2.5 min-w-0 pr-2">
                                    <input type="checkbox" 
                                           name="permissions[]" 
                                           value="{{ $perm->name }}" 
                                           {{ $isChecked ? 'checked' : '' }}
                                           class="perm-checkbox w-4 h-4 rounded text-[#11763e] focus:ring-emerald-500 border-slate-300 transition cursor-pointer">
                                    <span class="text-xs sm:text-sm font-semibold text-slate-800 truncate group-hover:text-emerald-900">
                                        {{ $perm->name }}
                                    </span>
                                </div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-500 group-hover:bg-emerald-100 group-hover:text-[#11763e] shrink-0">
                                    {{ $perm->guard_name ?? 'web' }}
                                </span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    let allSelected = false;
    function toggleSelectAll() {
        const checkboxes = document.querySelectorAll('.perm-checkbox');
        allSelected = !allSelected;
        checkboxes.forEach(cb => cb.checked = allSelected);
        document.getElementById('label-toggle-all').textContent = allSelected ? 'Hapus Semua' : 'Pilih Semua';
    }
</script>
@endsection
