<aside id="appSidebar" class="w-[260px] bg-white border-r border-slate-200 flex flex-col h-full shrink-0 z-50 fixed lg:static inset-y-0 left-0 -translate-x-full lg:translate-x-0 transition-all duration-300 ease-in-out shadow-2xl lg:shadow-none overflow-hidden">
    <!-- Logo & Close Button (Mobile & Desktop Toggle) -->
    <div class="h-[72px] px-5 sm:px-6 flex items-center justify-between border-b border-slate-100 shrink-0">
        <a href="{{ url('/dashboard') }}" class="sidebar-logo flex items-center transition-opacity duration-200">
            <img src="{{ asset('logo.jpeg') }}" alt="Akses Digital" class="h-14 w-auto mix-blend-multiply object-contain">
        </a>
        <!-- Close Button (Mobile) -->
        <button type="button" id="mobileSidebarClose" class="lg:hidden p-2 -mr-2 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded-lg transition-colors focus:outline-none" aria-label="Tutup Menu">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>

    <div class="flex-1 px-4 py-6 overflow-y-auto">
        <!-- Menu Utama -->
            <div class="mb-6">
                <h3 class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">NAVIGASI UTAMA</h3>
                <nav class="space-y-1">
                    <a href="{{ url('/dashboard') }}" class="flex items-center space-x-3 px-3 py-2.5 {{ Request::is('dashboard') ? 'bg-[#11763e] text-white shadow-md shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 border border-transparent' }} rounded-lg font-medium text-[13px] transition-colors group">
                        <svg class="w-4 h-4 {{ Request::is('dashboard') ? 'text-white' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('absensi') }}" class="flex items-center space-x-3 px-3 py-2.5 {{ Request::is('absensi') ? 'bg-[#11763e] text-white shadow-md shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 border border-transparent' }} rounded-lg font-medium text-[13px] transition-colors group">
                        <svg class="w-4 h-4 {{ Request::is('absensi') ? 'text-white' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <span>Absensi</span>
                    </a>
                    <a href="{{ route('cuti.index') }}" class="flex items-center space-x-3 px-3 py-2.5 {{ Request::is('cuti') ? 'bg-[#11763e] text-white shadow-md shadow-emerald-900/20' : (Request::is('cuti/kelola') ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 border border-transparent') }} rounded-lg font-medium text-[13px] transition-colors group">
                        <svg class="w-4 h-4 {{ Request::is('cuti') ? 'text-white' : (Request::is('cuti/kelola') ? 'text-emerald-600' : 'text-slate-400 group-hover:text-slate-600') }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span>Pengajuan Cuti</span>
                    </a>

                    <a href="{{ route('lembur.index') }}" class="flex items-center space-x-3 px-3 py-2.5 {{ Request::is('lembur*') ? 'bg-[#11763e] text-white shadow-md shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 border border-transparent' }} rounded-lg font-medium text-[13px] transition-colors group">
                        <svg class="w-4 h-4 {{ Request::is('lembur*') ? 'text-white' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Pengajuan Lembur</span>
                    </a>

                    <a href="{{ route('tukar-shift.index') }}" class="flex items-center space-x-3 px-3 py-2.5 {{ Request::is('tukar-shift*') ? 'bg-[#11763e] text-white shadow-md shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 border border-transparent' }} rounded-lg font-medium text-[13px] transition-colors group">
                        <svg class="w-4 h-4 {{ Request::is('tukar-shift*') ? 'text-white' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                        <span>Tukar Shift</span>
                    </a>

                    <a href="{{ route('penggajian.index') }}" class="flex items-center space-x-3 px-3 py-2.5 {{ Request::is('penggajian') ? 'bg-[#11763e] text-white shadow-md shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 border border-transparent' }} rounded-lg font-medium text-[13px] transition-colors group">
                        <svg class="w-4 h-4 {{ Request::is('penggajian') ? 'text-white' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <span>Slip Gaji</span>
                    </a>
                </nav>
            </div>
            @if(auth()->check() && auth()->user()->isHrd())
            <!-- Administrasi HRD -->
            <div class="mb-6">
                <h3 class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">ADMINISTRASI HRD</h3>
                <nav class="space-y-1">

                    <a href="{{ route('hrd.divisi') }}" class="flex items-center space-x-3 px-3 py-2.5 {{ Request::is('hrd/divisi*') ? 'bg-[#11763e] text-white shadow-md shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 border border-transparent' }} rounded-lg font-medium text-[13px] transition-colors group">
                        <svg class="w-4 h-4 {{ Request::is('hrd/divisi*') ? 'text-white' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        <span>Data Divisi</span>
                    </a>
                    <a href="{{ route('hrd.jabatan') }}" class="flex items-center space-x-3 px-3 py-2.5 {{ Request::is('hrd/jabatan*') ? 'bg-[#11763e] text-white shadow-md shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 border border-transparent' }} rounded-lg font-medium text-[13px] transition-colors group">
                        <svg class="w-4 h-4 {{ Request::is('hrd/jabatan*') ? 'text-white' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <span>Data Jabatan</span>
                    </a>
                    <a href="{{ route('pegawai.index') }}" class="flex items-center space-x-3 px-3 py-2.5 {{ Request::is('pegawai') ? 'bg-[#11763e] text-white shadow-md shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 border border-transparent' }} rounded-lg font-medium text-[13px] transition-colors group">
                        <svg class="w-4 h-4 {{ Request::is('pegawai') ? 'text-white' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        <span>Data Pegawai</span>
                    </a>
                    <a href="{{ route('hrd.shift.index') }}" class="flex items-center space-x-3 px-3 py-2.5 {{ Request::is('hrd/shift*') ? 'bg-[#11763e] text-white shadow-md shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 border border-transparent' }} rounded-lg font-medium text-[13px] transition-colors group">
                        <svg class="w-4 h-4 {{ Request::is('hrd/shift*') ? 'text-white' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Manajemen Shift</span>
                    </a>
                    <a href="{{ route('kalender') }}" class="flex items-center space-x-3 px-3 py-2.5 {{ Request::is('kalender') ? 'bg-[#11763e] text-white shadow-md shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 border border-transparent' }} rounded-lg font-medium text-[13px] transition-colors group">
                        <svg class="w-4 h-4 {{ Request::is('kalender') ? 'text-white' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span>Kalender</span>
                    </a>
                    <a href="{{ route('hrd.approval-cuti') }}" class="flex items-center space-x-3 px-3 py-2.5 {{ Request::is('hrd/approval-cuti*') ? 'bg-[#11763e] text-white shadow-md shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 border border-transparent' }} rounded-lg font-medium text-[13px] transition-colors group">
                        <svg class="w-4 h-4 {{ Request::is('hrd/approval-cuti*') ? 'text-white' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Persetujuan Cuti</span>
                    </a>
                    <a href="{{ route('hrd.approval-lembur') }}" class="flex items-center space-x-3 px-3 py-2.5 {{ Request::is('hrd/approval-lembur*') ? 'bg-[#11763e] text-white shadow-md shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 border border-transparent' }} rounded-lg font-medium text-[13px] transition-colors group">
                        <svg class="w-4 h-4 {{ Request::is('hrd/approval-lembur*') ? 'text-white' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                        <span>Persetujuan Lembur</span>
                    </a>
                    <a href="{{ route('hrd.rekap-absensi') }}" class="flex items-center space-x-3 px-3 py-2.5 {{ Request::is('hrd/rekap-absensi') ? 'bg-[#11763e] text-white shadow-md shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 border border-transparent' }} rounded-lg font-medium text-[13px] transition-colors group">
                        <svg class="w-4 h-4 {{ Request::is('hrd/rekap-absensi') ? 'text-white' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        <span>Rekap Absensi</span>
                    </a>
                    <a href="{{ route('hrd.payroll') }}" class="flex items-center space-x-3 px-3 py-2.5 {{ Request::is('hrd/payroll') ? 'bg-[#11763e] text-white shadow-md shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 border border-transparent' }} rounded-lg font-medium text-[13px] transition-colors group">
                        <svg class="w-4 h-4 {{ Request::is('hrd/payroll') ? 'text-white' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Proses Penggajian</span>
                    </a>
                    <a href="{{ route('hrd.tunjangan.index') }}" class="flex items-center space-x-3 px-3 py-2.5 {{ Request::is('hrd/tunjangan*') ? 'bg-[#11763e] text-white shadow-md shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 border border-transparent' }} rounded-lg font-medium text-[13px] transition-colors group">
                        <svg class="w-4 h-4 {{ Request::is('hrd/tunjangan*') ? 'text-white' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <span>Pengaturan Gaji</span>
                    </a>
                    @if(auth()->check() && (auth()->user()->can('roles.kelola') || auth()->user()->isAdmin()))
                    <a href="{{ route('hrd.roles.index') }}" class="flex items-center space-x-3 px-3 py-2.5 {{ Request::is('hrd/roles*') ? 'bg-[#11763e] text-white shadow-md shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 border border-transparent' }} rounded-lg font-medium text-[13px] transition-colors group">
                        <svg class="w-4 h-4 {{ Request::is('hrd/roles*') ? 'text-white' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        <span>Role & Permission</span>
                    </a>
                    @endif
                </nav>
            </div>
            @endif

            <!-- Pengaturan & Bantuan -->
            <div>
                <h3 class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">DUKUNGAN SISTEM</h3>
                <nav class="space-y-1">
                    @if(auth()->check() && auth()->user()->isHrd())
                    <a href="{{ route('pengaturan') }}" class="flex items-center space-x-3 px-3 py-2.5 {{ Request::is('pengaturan') ? 'bg-[#11763e] text-white shadow-md shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 border border-transparent' }} rounded-lg font-medium text-[13px] transition-colors group">
                        <svg class="w-4 h-4 {{ Request::is('pengaturan') ? 'text-white' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span>Pengaturan Kantor</span>
                    </a>
                    @endif
                    <a href="{{ route('pengaturan-akun') }}" class="flex items-center space-x-3 px-3 py-2.5 {{ Request::is('pengaturan-akun') ? 'bg-[#11763e] text-white shadow-md shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 border border-transparent' }} rounded-lg font-medium text-[13px] transition-colors group">
                        <svg class="w-4 h-4 {{ Request::is('pengaturan-akun') ? 'text-white' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                        <span>Pengaturan Akun</span>
                    </a>
                    <a href="{{ route('bantuan.index') }}" class="flex items-center space-x-3 px-3 py-2.5 {{ Request::is('bantuan') ? 'bg-[#11763e] text-white shadow-md shadow-emerald-900/20' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 border border-transparent' }} rounded-lg font-medium text-[13px] transition-colors group">
                        <svg class="w-4 h-4 {{ Request::is('bantuan') ? 'text-white' : 'text-slate-400 group-hover:text-slate-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Pusat Bantuan</span>
                    </a>
                </nav>
            </div>
        </div>

    <!-- User Profile & System Status -->
    <div class="p-4 border-t border-slate-100 bg-white shrink-0">

        
        <div class="flex items-center justify-between px-2 cursor-pointer hover:bg-slate-50 p-2 rounded-lg transition-colors group">
            @php
                $user = Auth::user();
                $employee = $user ? \App\Models\Employee::where('email', $user->email)->first() : null;
                $name = $employee ? $employee->full_name : ($user->nama ?? 'User');
                $id = $employee ? $employee->employee_code : 'Admin';
                $avatarUrl = ($employee && $employee->photo)
                    ? Storage::url($employee->photo)
                    : ('https://ui-avatars.com/api/?name=' . urlencode($name) . '&background=E2E8F0&color=475569');
            @endphp
            <div class="flex items-center space-x-3">
                <div class="relative shrink-0">
                    <img src="{{ $avatarUrl }}" alt="{{ $name }}" class="w-9 h-9 rounded-full object-cover border border-slate-200" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($name) }}&background=E2E8F0&color=475569';">
                    <div class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-green-500 border-2 border-white rounded-full"></div>
                </div>
                <div class="min-w-0">
                    <h4 class="text-[13px] font-semibold text-slate-800 leading-none mb-1 truncate">{{ $name }}</h4>
                    <p class="text-[11px] text-slate-500 leading-none truncate">ID: {{ $id }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-slate-400 hover:text-red-500 transition-colors p-1.5 rounded-md hover:bg-red-50 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                </button>
            </form>
        </div>
    </div>
</aside>
