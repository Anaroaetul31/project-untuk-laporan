@extends('layouts.app')

@section('content')
<div class="space-y-6 pb-10">
    <!-- Banner -->
    <div class="relative bg-[#11763e] rounded-2xl p-5 sm:p-8 overflow-hidden shadow-lg mb-6">
        <!-- Animated Decorative Squares -->
        <div class="banner-sq-1 absolute top-6 left-1/2 w-12 h-12 rounded-lg border-2 border-white/10 pointer-events-none"></div>
        <div class="banner-sq-2 absolute top-14 left-[55%] w-7 h-7 rounded-md border-2 border-white/10 pointer-events-none"></div>
        <div class="banner-sq-3 absolute bottom-6 left-[48%] w-16 h-16 rounded-xl border-2 border-white/10 pointer-events-none"></div>
        <div class="banner-sq-4 absolute bottom-10 left-[60%] w-8 h-8 rounded-lg border-2 border-white/10 pointer-events-none"></div>
        
        <!-- Animated Geometric Circles -->
        <div class="banner-circle-pulse absolute -top-32 -right-20 w-[500px] h-[500px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute top-4 right-20 w-64 h-64 rounded-full border-[12px] border-white/5 pointer-events-none"></div>
        <div class="banner-circle-pulse absolute -bottom-48 left-1/4 w-[480px] h-[480px] rounded-full bg-black/5 pointer-events-none" style="animation-delay:3.5s"></div>

        <div class="relative z-10 mb-4 sm:mb-5">
            <span class="bg-black/20 text-emerald-50 px-3.5 py-1 sm:px-4 sm:py-1.5 rounded-full text-[10px] sm:text-[11px] font-semibold tracking-wide">
                Modul Administrasi HRD
            </span>
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-5 sm:gap-8 w-full">
            <div class="w-full lg:w-auto flex-1 pr-0 lg:pr-8">
                <h1 class="text-2xl sm:text-3xl lg:text-[32px] font-extrabold text-white mb-2 sm:mb-3 tracking-tight leading-tight">Proses Penggajian (Payroll)</h1>
                <div class="text-emerald-50/90 text-xs sm:text-[14px] font-normal leading-relaxed max-w-xl mb-2 sm:mb-7">
                    Kelola proses pembuatan slip gaji, hitung tunjangan dan potongan karyawan, dan rekap penggajian bulanan.
                </div>
            </div>
            
            <div class="shrink-0 flex flex-col space-y-4 w-full lg:w-[320px]">
                <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-4 sm:p-5 flex items-center space-x-3.5 sm:space-x-4 shadow-sm">
                    <div class="bg-emerald-400/20 text-emerald-100 p-2.5 sm:p-3 rounded-xl shrink-0">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="min-w-0">
                        <div class="text-[9px] sm:text-[10px] font-bold text-emerald-100/90 uppercase tracking-widest mb-0.5 sm:mb-1">Status Periode</div>
                        <div class="text-lg sm:text-[22px] font-extrabold text-white leading-none tracking-tight truncate">
                            {{ date('F Y') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Payroll -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mt-6">
        <div class="p-4 sm:p-6 border-b border-slate-100 bg-slate-50/50">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-800 leading-tight">Daftar Penggajian Karyawan</h2>
                    <p class="text-xs text-slate-500 mt-1">Status perhitungan gaji untuk bulan ini.</p>
                </div>
                
                <!-- Toolbar Search, Divisi, dan Tombol Modal: Responsif Stack di Mobile, Inline di Desktop -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full md:w-auto">
                    <form id="filter-form-payroll" action="{{ route('hrd.payroll') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full sm:w-auto">
                        <!-- Search Input (Server-Side: Tekan Enter untuk Mencari) -->
                        <div class="relative w-full sm:w-56 shrink-0">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <input type="search" name="search" id="search-payroll" value="{{ request('search') }}" onsearch="if(!this.value) document.getElementById('filter-form-payroll').submit()" placeholder="Cari nama karyawan..." class="w-full bg-white border border-slate-200 text-slate-700 text-xs rounded-xl focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 block pl-9 pr-3 py-2.5 transition-colors">
                        </div>

                        <!-- Custom Dropdown Divisi (Presisi di Mobile & Desktop, Tidak Meluap Keluar Layar) -->
                        <div class="relative shrink-0 custom-payroll-divisi">
                            <input type="hidden" name="department" id="filter-status-payroll" value="{{ request('department') }}">
                            <button type="button" onclick="togglePayrollDivisi(event)" class="w-full sm:w-auto min-w-[130px] h-[38px] px-3 bg-white border border-slate-200 hover:border-slate-300 text-slate-700 text-xs font-medium rounded-xl flex items-center justify-between transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                                <span id="label-payroll-divisi" class="truncate pr-1">{{ request('department') ?: 'Semua Divisi' }}</span>
                                <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200 shrink-0" id="chevron-payroll-divisi" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>

                            <div id="menu-payroll-divisi" class="hidden absolute left-0 right-0 sm:right-auto sm:w-48 top-full mt-1.5 bg-white rounded-xl shadow-xl border border-slate-100 py-1.5 z-50 text-xs max-h-56 overflow-y-auto">
                                <button type="button" onclick="selectPayrollDivisi('')" class="w-full text-left px-3.5 py-2 hover:bg-emerald-50 hover:text-emerald-800 flex items-center justify-between {{ !request('department') ? 'font-bold text-emerald-700 bg-emerald-50/60' : 'text-slate-700' }}" data-value="">
                                    <span>Semua Divisi</span>
                                    @if(!request('department'))
                                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                    @endif
                                </button>
                                @if(isset($departments) && count($departments) > 0)
                                    @foreach($departments as $dept)
                                        <button type="button" onclick="selectPayrollDivisi('{{ $dept }}')" class="w-full text-left px-3.5 py-2 hover:bg-emerald-50 hover:text-emerald-800 flex items-center justify-between {{ request('department') === $dept ? 'font-bold text-emerald-700 bg-emerald-50/60' : 'text-slate-700' }}" data-value="{{ $dept }}">
                                            <span class="truncate pr-2">{{ $dept }}</span>
                                            @if(request('department') === $dept)
                                                <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                            @endif
                                        </button>
                                    @endforeach
                                @else
                                    <button type="button" onclick="selectPayrollDivisi('IT')" class="w-full text-left px-3.5 py-2 hover:bg-emerald-50 hover:text-emerald-800 flex items-center justify-between {{ request('department') === 'IT' ? 'font-bold text-emerald-700 bg-emerald-50/60' : 'text-slate-700' }}" data-value="IT">
                                        <span class="truncate pr-2">IT</span>
                                    </button>
                                    <button type="button" onclick="selectPayrollDivisi('HR')" class="w-full text-left px-3.5 py-2 hover:bg-emerald-50 hover:text-emerald-800 flex items-center justify-between {{ request('department') === 'HR' ? 'font-bold text-emerald-700 bg-emerald-50/60' : 'text-slate-700' }}" data-value="HR">
                                        <span class="truncate pr-2">HR</span>
                                    </button>
                                    <button type="button" onclick="selectPayrollDivisi('Finance')" class="w-full text-left px-3.5 py-2 hover:bg-emerald-50 hover:text-emerald-800 flex items-center justify-between {{ request('department') === 'Finance' ? 'font-bold text-emerald-700 bg-emerald-50/60' : 'text-slate-700' }}" data-value="Finance">
                                        <span class="truncate pr-2">Finance</span>
                                    </button>
                                @endif
                            </div>
                        </div>

                        @if(request('search') || request('department'))
                            <a href="{{ route('hrd.payroll') }}" class="h-[38px] px-3 bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-700 rounded-xl text-xs font-semibold transition-colors shrink-0 flex items-center justify-center space-x-1" title="Reset Filter">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                <span class="hidden sm:inline">Reset</span>
                            </a>
                        @endif
                    </form>

                    <!-- Tombol Modal Payroll Baru -->
                    <button type="button" onclick="openPayrollModal()" class="w-full sm:w-auto bg-[#11763e] hover:bg-[#0a4520] text-white px-4 py-2.5 rounded-xl text-xs font-bold transition-colors cursor-pointer shadow-sm shrink-0 flex items-center justify-center space-x-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        <span class="whitespace-nowrap">Proses Payroll Baru</span>
                    </button>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="m-4 sm:m-6 mb-0 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-xs font-semibold flex items-center space-x-2">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        
        <!-- Mobile Card List View: Rapi, Jelas, & Nyaman Tanpa Terpotong (Khusus Layar HP < md) -->
        <div class="block md:hidden p-3.5 space-y-3 bg-slate-50/40">
            @forelse($payrolls as $pay)
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-4 transition-all payroll-row" data-name="{{ $pay->employee->full_name ?? '' }}" data-status="{{ $pay->employee->department ?? '' }}">
                    <!-- Header Card: Nama, Jabatan, & Status Badge -->
                    <div class="flex items-start justify-between gap-2.5 pb-3 border-b border-slate-100">
                        <div class="min-w-0">
                            <div class="font-bold text-slate-800 text-sm leading-tight truncate">
                                {{ $pay->employee->full_name ?? 'Karyawan' }}
                            </div>
                            <div class="text-[11px] text-slate-500 mt-0.5 truncate">
                                {{ $pay->employee->position ?? '-' }} &bull; <span class="text-emerald-700 font-semibold">{{ $pay->employee->department ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="shrink-0">
                            <span class="bg-emerald-50 text-emerald-700 font-bold text-[10px] px-2.5 py-1 rounded-full border border-emerald-200 uppercase inline-block whitespace-nowrap">
                                {{ $pay->status }}
                            </span>
                        </div>
                    </div>

                    <!-- Rincian Gaji Grid -->
                    <div class="grid grid-cols-2 gap-2.5 pt-3 text-xs">
                        <div class="bg-slate-50/80 rounded-xl p-2.5 border border-slate-100">
                            <span class="text-[10px] text-slate-400 uppercase font-bold tracking-wider block">Gaji Pokok</span>
                            <span class="font-mono font-medium text-slate-700 text-xs mt-0.5 block truncate">
                                Rp {{ number_format($pay->basic_salary, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="bg-emerald-50/40 rounded-xl p-2.5 border border-emerald-100/60">
                            <span class="text-[10px] text-emerald-600/80 uppercase font-bold tracking-wider block">Tunjangan</span>
                            <span class="font-mono font-medium text-emerald-600 text-xs mt-0.5 block truncate">
                                +Rp {{ number_format($pay->allowances, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="bg-rose-50/40 rounded-xl p-2.5 border border-rose-100/60">
                            <span class="text-[10px] text-rose-500/80 uppercase font-bold tracking-wider block">Potongan</span>
                            <span class="font-mono font-medium text-rose-500 text-xs mt-0.5 block truncate">
                                -Rp {{ number_format($pay->deductions, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="bg-slate-900/5 rounded-xl p-2.5 border border-slate-200/80">
                            <span class="text-[10px] text-slate-600 uppercase font-bold tracking-wider block">Total Bersih</span>
                            <span class="font-mono font-bold text-slate-900 text-xs mt-0.5 block truncate">
                                Rp {{ number_format($pay->net_salary, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center">
                    <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-700">Belum ada data penggajian</h3>
                    <p class="text-xs text-slate-500 mt-1">Klik tombol "Proses Payroll Baru" untuk menghitung gaji seluruh karyawan aktif.</p>
                </div>
            @endforelse
        </div>

        <!-- Desktop Table: Tetap Utuh 100% Identik (hidden di mobile, tampil di md:block) -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 font-bold border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4">Karyawan</th>
                        <th class="px-6 py-4">Gaji Pokok</th>
                        <th class="px-6 py-4">Tunjangan</th>
                        <th class="px-6 py-4">Potongan</th>
                        <th class="px-6 py-4">Total Bersih</th>
                        <th class="px-6 py-4 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($payrolls as $pay)
                        <tr class="hover:bg-slate-50/60 transition-colors payroll-row" data-name="{{ $pay->employee->full_name ?? '' }}" data-status="{{ $pay->employee->department ?? '' }}">
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-800">{{ $pay->employee->full_name ?? 'Karyawan' }}</div>
                                <div class="text-xs text-slate-400">{{ $pay->employee->position ?? '-' }} &bull; {{ $pay->employee->department ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 font-mono font-medium text-slate-700">Rp {{ number_format($pay->basic_salary, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 font-mono font-medium text-emerald-600">+Rp {{ number_format($pay->allowances, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 font-mono font-medium text-rose-500">-Rp {{ number_format($pay->deductions, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 font-mono font-bold text-slate-900">Rp {{ number_format($pay->net_salary, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-right">
                                <span class="bg-emerald-50 text-emerald-700 font-bold text-[10px] px-2.5 py-1 rounded-full border border-emerald-200 uppercase">
                                    {{ $pay->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mb-3">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-700">Belum ada data penggajian</h3>
                                    <p class="text-xs text-slate-500 mt-1">Klik tombol "Proses Payroll Baru" untuk menghitung gaji seluruh karyawan aktif.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-4 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500 font-medium">
            <span>Menampilkan <strong>{{ $payrolls->firstItem() ?? 0 }}</strong> - <strong>{{ $payrolls->lastItem() ?? 0 }}</strong> dari <strong>{{ $payrolls->total() }}</strong> data penggajian</span>
            <div class="flex items-center space-x-1">
                {{ $payrolls->links('pagination::tailwind') }}
            </div>
        </div>
    </div>
</div>

<!-- Modal Form Proses Payroll Baru -->
<div id="payroll-modal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm transition-opacity">
    <div class="flex min-h-screen items-center justify-center p-3 sm:p-6 text-center">
        <div class="relative w-full max-w-xl rounded-2xl bg-white p-5 sm:p-8 shadow-2xl transition-all border border-slate-100 text-left my-auto">
            <!-- Header Modal -->
            <div class="flex items-center justify-between pb-3.5 sm:pb-4 border-b border-slate-100">
                <div class="flex items-center space-x-3 sm:space-x-3.5">
                    <div class="p-2.5 sm:p-3 bg-emerald-50 text-emerald-700 rounded-xl shrink-0">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-base sm:text-lg font-extrabold text-slate-800 leading-tight">Proses Payroll Baru</h3>
                        <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5">Pilih karyawan penerima & tentukan rincian nominal penggajian</p>
                    </div>
                </div>
                <button type="button" onclick="closePayrollModal()" class="text-slate-400 hover:text-slate-600 p-1.5 sm:p-2 rounded-xl hover:bg-slate-50 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- Form -->
            <form action="{{ route('hrd.payroll.generate') }}" method="POST" id="form-payroll" class="mt-4 sm:mt-5 space-y-3.5 sm:space-y-4">
                @csrf

                <!-- Pilihan Karyawan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Karyawan Penerima Gaji <span class="text-rose-500">*</span></label>
                    <select name="employee_id" id="modal-employee-id" onchange="onEmployeeSelectChange()" required class="w-full select2-employee bg-slate-50 border border-slate-200 text-slate-800 text-sm font-medium rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-colors cursor-pointer">
                        <option value="all">-- Seluruh Karyawan Terdaftar --</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}" data-salary="{{ $emp->base_salary ?? 5000000 }}" data-position="{{ $emp->position ?? '-' }}" data-department="{{ $emp->department ?? '-' }}">
                                {{ $emp->full_name }} — {{ $emp->position ?? 'Pegawai' }} ({{ $emp->department ?? 'Umum' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Periode Siklus -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Periode Mulai <span class="text-rose-500">*</span></label>
                        <input type="date" name="period_start" value="{{ now()->startOfMonth()->toDateString() }}" required class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs sm:text-sm rounded-xl px-3 sm:px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-colors cursor-pointer">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Periode Selesai <span class="text-rose-500">*</span></label>
                        <input type="date" name="period_end" value="{{ now()->endOfMonth()->toDateString() }}" required class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs sm:text-sm rounded-xl px-3 sm:px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-colors cursor-pointer">
                    </div>
                </div>

                <!-- Gaji Pokok -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Gaji Pokok <span class="text-rose-500">*</span></label>
                    <div class="flex rounded-xl overflow-hidden shadow-xs border border-slate-200 focus-within:border-emerald-500 focus-within:ring-2 focus-within:ring-emerald-500/20 transition-all bg-slate-50">
                        <span class="inline-flex items-center px-3.5 sm:px-4 bg-slate-100 border-r border-slate-200 text-xs font-bold text-slate-500 select-none">
                            Rp
                        </span>
                        <input type="text" id="modal-basic-salary-display" value="5.000.000" oninput="handleCurrencyInput(this, 'modal-basic-salary')" required class="flex-1 bg-transparent text-slate-800 text-xs sm:text-sm font-mono font-bold px-3 sm:px-4 py-2.5 outline-none">
                        <input type="hidden" name="basic_salary" id="modal-basic-salary" value="5000000">
                    </div>
                </div>

                <!-- Tunjangan & Potongan -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Tunjangan (+)</label>
                        <div class="flex rounded-xl overflow-hidden shadow-xs border border-slate-200 focus-within:border-emerald-500 focus-within:ring-2 focus-within:ring-emerald-500/20 transition-all bg-slate-50">
                            <span class="inline-flex items-center px-3 sm:px-3.5 bg-emerald-50 border-r border-emerald-100 text-xs font-bold text-emerald-700 select-none">
                                Rp
                            </span>
                            <input type="text" id="modal-allowances-display" value="1.000.000" oninput="handleCurrencyInput(this, 'modal-allowances')" class="flex-1 bg-transparent text-emerald-800 text-xs sm:text-sm font-mono font-bold px-3 py-2.5 outline-none">
                            <input type="hidden" name="allowances" id="modal-allowances" value="1000000">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Potongan (-)</label>
                        <div class="flex rounded-xl overflow-hidden shadow-xs border border-slate-200 focus-within:border-rose-500 focus-within:ring-2 focus-within:ring-rose-500/20 transition-all bg-slate-50">
                            <span class="inline-flex items-center px-3 sm:px-3.5 bg-rose-50 border-r border-rose-100 text-xs font-bold text-rose-600 select-none">
                                Rp
                            </span>
                            <input type="text" id="modal-deductions-display" value="250.000" oninput="handleCurrencyInput(this, 'modal-deductions')" class="flex-1 bg-transparent text-rose-700 text-xs sm:text-sm font-mono font-bold px-3 py-2.5 outline-none">
                            <input type="hidden" name="deductions" id="modal-deductions" value="250000">
                        </div>
                    </div>
                </div>

                <!-- Status Penggajian -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Status Pembayaran</label>
                    <select name="status" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs sm:text-sm font-medium rounded-xl px-3 sm:px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-colors cursor-pointer">
                        <option value="paid" selected>Paid (Sudah Ditransfer)</option>
                        <option value="processed">Processed (Sedang Diproses HRD)</option>
                        <option value="draft">Draft (Konsep)</option>
                    </select>
                </div>

                <!-- Ringkasan Bersih Realtime -->
                <div class="bg-gradient-to-r from-emerald-50 to-teal-50/60 border border-emerald-200/80 rounded-xl p-3.5 sm:p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <span class="text-xs font-extrabold text-emerald-900 uppercase tracking-wider block">Gaji Bersih Diterima (Take Home Pay)</span>
                        <span class="text-[11px] text-emerald-700/80">Kalkulasi: Gaji Pokok + Tunjangan &minus; Potongan</span>
                    </div>
                    <span id="modal-net-salary-display" class="text-base sm:text-lg font-black font-mono text-emerald-800 tracking-tight">Rp 5.750.000</span>
                </div>

                <!-- Footer Aksi -->
                <div class="pt-4 border-t border-slate-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2 sm:space-x-3">
                    <button type="button" onclick="closePayrollModal()" class="w-full sm:w-auto px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 hover:text-slate-800 transition-colors text-center">
                        Batal
                    </button>
                    <button type="submit" class="w-full sm:w-auto bg-[#11763e] hover:bg-[#0a4520] text-white px-6 py-2.5 rounded-xl text-xs font-bold transition-all shadow-md shadow-emerald-900/15 flex items-center justify-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>Simpan & Terbitkan Payroll</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Custom Select2 Tailwind Theme Styling */
    .select2-container {
        width: 100% !important;
    }
    .select2-container--default .select2-selection--single {
        background-color: #f8fafc !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 0.75rem !important;
        height: 46px !important;
        display: flex !important;
        align-items: center !important;
        padding-left: 0.5rem !important;
        padding-right: 0.75rem !important;
        transition: all 0.2s ease !important;
    }
    .select2-container--default.select2-container--open .select2-selection--single,
    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #10b981 !important;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15) !important;
        outline: none !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #1e293b !important;
        font-size: 0.875rem !important;
        font-weight: 500 !important;
        line-height: normal !important;
        padding-left: 0.5rem !important;
        padding-right: 1.5rem !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 44px !important;
        right: 12px !important;
    }
    .select2-dropdown {
        border: 1px solid #e2e8f0 !important;
        border-radius: 0.75rem !important;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1) !important;
        overflow: hidden !important;
        background-color: #ffffff !important;
        z-index: 9999 !important;
    }
    .select2-search--dropdown {
        padding: 8px 10px !important;
        background-color: #f8fafc !important;
        border-bottom: 1px solid #f1f5f9 !important;
    }
    .select2-search--dropdown .select2-search__field {
        border: 1px solid #cbd5e1 !important;
        border-radius: 0.5rem !important;
        padding: 7px 12px !important;
        font-size: 0.85rem !important;
        outline: none !important;
        width: 100% !important;
        background-color: #ffffff !important;
    }
    .select2-search--dropdown .select2-search__field:focus {
        border-color: #10b981 !important;
        box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.2) !important;
    }
    .select2-results__option {
        padding: 9px 14px !important;
        font-size: 0.85rem !important;
        color: #334155 !important;
        border-bottom: 1px solid #f8fafc !important;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #ecfdf5 !important;
        color: #065f46 !important;
        font-weight: 600 !important;
    }
    .select2-container--default .select2-results__option[aria-selected=true] {
        background-color: #059669 !important;
        color: #ffffff !important;
        font-weight: 600 !important;
    }
</style>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    function initEmployeeSelect2() {
        if (window.jQuery && $.fn.select2) {
            const $select = $('#modal-employee-id');
            if (!$select.data('select2')) {
                $select.select2({
                    dropdownParent: $('#payroll-modal'),
                    width: '100%',
                    placeholder: 'Cari nama atau jabatan karyawan...',
                    language: {
                        noResults: function() {
                            return "Karyawan tidak ditemukan";
                        }
                    }
                }).on('change', function() {
                    onEmployeeSelectChange();
                });
            }
        }
    }

    function openPayrollModal() {
        const modal = document.getElementById('payroll-modal');
        if (modal) {
            modal.classList.remove('hidden');
            setTimeout(initEmployeeSelect2, 50);
            calculateNetSalary();
        }
    }

    function closePayrollModal() {
        const modal = document.getElementById('payroll-modal');
        if (modal) {
            modal.classList.add('hidden');
        }
    }

    function formatNumberWithDots(val) {
        if (!val) return '0';
        return val.toString().replace(/\D/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function handleCurrencyInput(inputElement, hiddenInputId) {
        let rawVal = inputElement.value.replace(/\D/g, '');
        if (!rawVal) rawVal = '0';
        const numVal = parseInt(rawVal, 10);
        
        inputElement.value = formatNumberWithDots(numVal);
        document.getElementById(hiddenInputId).value = numVal;
        calculateNetSalary();
    }

    function onEmployeeSelectChange() {
        const select = document.getElementById('modal-employee-id');
        const selectedOption = select.options[select.selectedIndex];
        if (!selectedOption) return;
        const salary = selectedOption.getAttribute('data-salary');
        const rawSalary = (salary && salary > 0) ? Math.round(salary) : 5000000;
        
        document.getElementById('modal-basic-salary').value = rawSalary;
        document.getElementById('modal-basic-salary-display').value = formatNumberWithDots(rawSalary);
        calculateNetSalary();
    }

    function calculateNetSalary() {
        const basic = parseFloat(document.getElementById('modal-basic-salary').value) || 0;
        const allowances = parseFloat(document.getElementById('modal-allowances').value) || 0;
        const deductions = parseFloat(document.getElementById('modal-deductions').value) || 0;
        const net = Math.max(0, basic + allowances - deductions);
        
        const display = document.getElementById('modal-net-salary-display');
        if (display) {
            display.textContent = 'Rp ' + formatNumberWithDots(net);
        }
    }

    // Custom In-Container Dropdown Payroll Divisi
    function togglePayrollDivisi(event) {
        event.stopPropagation();
        const menu = document.getElementById('menu-payroll-divisi');
        const chevron = document.getElementById('chevron-payroll-divisi');
        if (!menu) return;

        const isHidden = menu.classList.contains('hidden');
        if (isHidden) {
            menu.classList.remove('hidden');
            if (chevron) chevron.style.transform = 'rotate(180deg)';
        } else {
            menu.classList.add('hidden');
            if (chevron) chevron.style.transform = '';
        }
    }

    function selectPayrollDivisi(val) {
        const input = document.getElementById('filter-status-payroll');
        const label = document.getElementById('label-payroll-divisi');
        const menu = document.getElementById('menu-payroll-divisi');
        const chevron = document.getElementById('chevron-payroll-divisi');
        const form = document.getElementById('filter-form-payroll');

        if (input) input.value = val;
        if (label) label.textContent = val ? val : 'Semua Divisi';
        if (menu) menu.classList.add('hidden');
        if (chevron) chevron.style.transform = '';

        if (form) {
            form.submit();
        }
    }

    document.addEventListener('click', function(e) {
        const container = document.querySelector('.custom-payroll-divisi');
        const menu = document.getElementById('menu-payroll-divisi');
        const chevron = document.getElementById('chevron-payroll-divisi');
        if (menu && container && !container.contains(e.target)) {
            menu.classList.add('hidden');
            if (chevron) chevron.style.transform = '';
        }
    });

    // Pencarian otomatis (live search) saat mengetik & reset otomatis saat dikosongkan
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('search-payroll');
        const form = document.getElementById('filter-form-payroll');
        let debounceTimer = null;

        if (searchInput && form) {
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
