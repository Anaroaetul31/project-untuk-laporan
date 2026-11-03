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
                Hak Akses &bull; Tahun Operasional {{ date('Y') }}
            </span>
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 sm:gap-6 lg:gap-8 w-full">
            <!-- Left: Title & Description -->
            <div class="w-full lg:w-auto flex-1 pr-0 lg:pr-8">
                <h1 class="text-xl sm:text-3xl lg:text-[32px] font-extrabold text-white mb-1.5 sm:mb-3 tracking-tight leading-tight">Daftar Role Pengguna</h1>
                <div class="text-emerald-50/90 text-xs sm:text-[14px] font-normal leading-relaxed max-w-xl mb-3 sm:mb-7">
                    Kelola dan pantau seluruh role wewenang yang aktif untuk pengguna di sistem absensi.
                </div>
                <div class="flex flex-wrap items-center gap-3 sm:gap-6 text-[11px] sm:text-[12px] text-emerald-100 font-medium">
                    <div class="flex items-center space-x-1.5 sm:space-x-2">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <span>{{ $roles->count() }} Role Aktif</span>
                    </div>
                    <div class="flex items-center space-x-1.5 sm:space-x-2">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        <span>{{ \Spatie\Permission\Models\Permission::count() }} Total Permission</span>
                    </div>
                </div>
            </div>

            <!-- Right: Action Buttons -->
            <div class="shrink-0 flex flex-col space-y-3 sm:space-y-4 w-full lg:w-[320px]">
                <div class="flex space-x-2.5 sm:space-x-3 w-full">
                    <button type="button" 
                            onclick="document.getElementById('modal-tambah-role').classList.remove('hidden')" 
                            class="flex-1 flex justify-center items-center space-x-1.5 sm:space-x-2 bg-white text-emerald-900 hover:bg-emerald-50 px-3 sm:px-4 py-2.5 sm:py-3 rounded-xl text-xs sm:text-[13px] font-bold transition-all shadow-sm cursor-pointer whitespace-nowrap">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        <span>Tambah Role</span>
                    </button>
                    <a href="{{ route('hrd.roles.index') }}" 
                       class="flex-1 flex justify-center items-center space-x-1.5 sm:space-x-2 bg-black/20 text-white hover:bg-black/30 border border-white/20 px-3 sm:px-4 py-2.5 sm:py-3 rounded-xl text-xs sm:text-[13px] font-bold transition-all cursor-pointer whitespace-nowrap">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        <span>Kelola Permission</span>
                    </a>
                </div>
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

    <!-- Grid Card Role (Lebih Rapi, Proporsional, Elegan) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
        @foreach($roles as $role)
        @php
            $isSystemRole = in_array(strtolower($role->name), ['admin', 'super_admin'], true);
        @endphp
        <div class="group bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:shadow-md hover:border-emerald-200 transition-all duration-200 flex flex-col justify-between">
            <div>
                <!-- Header Card: Avatar & Status Badge -->
                <div class="flex justify-between items-start mb-3.5">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-emerald-50 to-emerald-100/60 text-[#11763e] border border-emerald-100 flex items-center justify-center font-bold text-sm tracking-wide uppercase shadow-2xs group-hover:scale-105 transition-transform">
                        {{ substr($role->name, 0, 2) }}
                    </div>
                    @if($isSystemRole)
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200/60">
                            Sistem Bawaan
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-[#11763e] border border-emerald-100">
                            Kustom
                        </span>
                    @endif
                </div>

                <!-- Title & Guard -->
                <h3 class="text-base font-bold text-slate-800 capitalize tracking-tight group-hover:text-[#11763e] transition-colors">
                    {{ $role->name }}
                </h3>
                <div class="flex items-center gap-1.5 mt-0.5 mb-4">
                    <span class="text-xs text-slate-400 font-medium">Guard:</span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-mono font-semibold bg-slate-100 text-slate-600">
                        {{ $role->guard_name }}
                    </span>
                </div>

                <!-- Info Metrics Box -->
                <div class="space-y-2 py-3 px-3.5 bg-slate-50/70 rounded-xl border border-slate-100 text-xs">
                    <div class="flex items-center justify-between text-slate-600">
                        <span class="flex items-center gap-1.5 text-slate-500">
                            <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            Jumlah Izin:
                        </span>
                        <strong class="text-emerald-800 font-bold font-mono">{{ $role->permissions->count() }} Permission</strong>
                    </div>
                    <div class="flex items-center justify-between text-slate-600">
                        <span class="flex items-center gap-1.5 text-slate-500">
                            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            Pengguna Aktif:
                        </span>
                        <strong class="text-slate-800 font-bold font-mono">{{ $role->users_count }} Orang</strong>
                    </div>
                </div>
            </div>

            <!-- Card Actions -->
            <div class="mt-5 pt-2 flex items-center gap-2">
                <a href="{{ route('hrd.roles.edit', $role->id) }}" class="flex-1 py-2.5 px-3 bg-[#11763e] hover:bg-[#0a4520] active:scale-98 text-white font-bold text-xs rounded-xl text-center shadow-xs hover:shadow-sm transition-all flex items-center justify-center gap-1.5">
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    <span>Atur Permission</span>
                </a>
                @if(!$isSystemRole)
                <form method="POST" action="{{ route('hrd.roles.destroy', $role->id) }}" id="form-delete-role-{{ $role->id }}">
                    @csrf
                    @method('DELETE')
                    <button type="button" onclick="confirmDeleteRole('form-delete-role-{{ $role->id }}', '{{ $role->name }}')" class="p-2.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-xl transition-all cursor-pointer shrink-0 border border-rose-100 hover:border-rose-200" title="Hapus Role {{ $role->name }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </button>
                </form>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL: TAMBAH ROLE BARU                   -->
<!-- ========================================== -->
<div id="modal-tambah-role" class="fixed inset-0 z-50 bg-black/50 backdrop-blur-xs flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100 animate-in fade-in zoom-in duration-150">
        <div class="flex justify-between items-center mb-4 pb-2 border-b border-slate-100">
            <h3 class="text-base font-extrabold text-slate-800">Tambah Role Baru</h3>
            <button type="button" onclick="document.getElementById('modal-tambah-role').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg font-bold cursor-pointer">&times;</button>
        </div>

        <form method="POST" action="{{ route('hrd.roles.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Role <span class="text-rose-500">*</span></label>
                <input type="text" name="name" placeholder="Contoh: supervisor, bendahara, koordinator" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-slate-800 focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-[#11763e]">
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
