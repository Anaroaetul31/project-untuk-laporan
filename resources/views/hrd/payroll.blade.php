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

    <!-- Formulir Proses Payroll Baru (Muncul saat tombol Proses Payroll diklik) -->
    <div id="section-payroll-form" class="{{ (isset($errors) && $errors->any()) ? '' : 'hidden' }} bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mb-6 transition-all duration-300">
        <!-- Header Section -->
        <div class="p-4 sm:p-6 border-b border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div class="flex items-start sm:items-center space-x-3 sm:space-x-3.5 min-w-0 flex-1">
                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-emerald-50 text-[#11763e] border border-emerald-100 flex items-center justify-center shrink-0 shadow-xs">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                        <h2 class="text-base sm:text-lg font-bold text-slate-800 leading-tight">Proses Penggajian Karyawan Baru</h2>
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 shrink-0 whitespace-nowrap">
                            Gaji Bulanan Tetap
                        </span>
                    </div>
                </div>
            </div>
            <button type="button" onclick="showPayrollTable()" class="text-xs font-bold text-slate-600 hover:text-slate-900 flex items-center space-x-1.5 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 transition-colors cursor-pointer shadow-2xs">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                <span>Kembali ke Daftar Payroll</span>
            </button>
        </div>

        <!-- Form Body Container -->
        <div id="payroll-form-container" class="transition-all duration-300">
            <form action="{{ route('hrd.payroll.generate') }}" method="POST" id="form-payroll" class="p-4 sm:p-6 space-y-5">
                @csrf
                <input type="hidden" name="salary_type" value="bulanan">

                <!-- Baris 1: Karyawan & Periode Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 sm:gap-4">
                    <div class="sm:col-span-6">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">Karyawan Penerima Gaji <span class="text-rose-500">*</span></label>
                        <select name="employee_id" id="page-employee-id" onchange="onEmployeeSelectChange()" required class="w-full select2-employee bg-slate-50 border border-slate-200 text-slate-800 text-xs sm:text-sm font-medium rounded-xl px-4 py-2.5">
                            <option value="all">-- Seluruh Karyawan Terdaftar (Otomatis) --</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" data-salary="{{ $emp->base_salary ?? 5000000 }}" data-position="{{ $emp->position ?? '-' }}" data-department="{{ $emp->department ?? '-' }}">
                                    {{ $emp->full_name }} — {{ $emp->position ?? 'Pegawai' }} ({{ $emp->department ?? 'Umum' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">Periode Mulai <span class="text-rose-500">*</span></label>
                        <input type="date" id="page-period-start" name="period_start" value="{{ now()->startOfMonth()->toDateString() }}" onchange="refreshAttendanceInspector()" required class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs sm:text-sm rounded-xl px-3 sm:px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-colors">
                    </div>
                    <div class="sm:col-span-3">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">Periode Selesai <span class="text-rose-500">*</span></label>
                        <input type="date" id="page-period-end" name="period_end" value="{{ now()->endOfMonth()->toDateString() }}" onchange="refreshAttendanceInspector()" required class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs sm:text-sm rounded-xl px-3 sm:px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-colors">
                    </div>
                </div>

                <!-- Baris 2: Analisis Presensi & Kompensasi Riil (4 Kartu Metrik) -->
                <div id="attendance-inspector-card" class="bg-gradient-to-br from-slate-50 via-emerald-50/25 to-teal-50/40 rounded-2xl border border-emerald-200/80 p-4 sm:p-5 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-slate-800 text-xs sm:text-sm flex items-center space-x-1.5">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>Analisis Presensi & Kompensasi Riil</span>
                        </span>
                        <span id="inspector-badge" class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                            Memeriksa Presensi...
                        </span>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-[11px]">
                        <div class="bg-white/95 p-2.5 sm:p-3 rounded-xl border border-slate-200/70 shadow-2xs">
                            <span class="text-slate-400 block text-[9px] uppercase font-bold tracking-wider">Hari Hadir</span>
                            <span id="inspector-days-present" class="font-mono font-bold text-slate-800 text-xs sm:text-sm mt-0.5 block">- Hari</span>
                        </div>
                        <div class="bg-white/95 p-2.5 sm:p-3 rounded-xl border border-slate-200/70 shadow-2xs">
                            <span class="text-slate-400 block text-[9px] uppercase font-bold tracking-wider">Terlambat</span>
                            <span id="inspector-late-days" class="font-mono font-bold text-amber-700 text-xs sm:text-sm mt-0.5 block">- Kali</span>
                        </div>
                        <div class="bg-white/95 p-2.5 sm:p-3 rounded-xl border border-blue-200/70 shadow-2xs">
                            <span class="text-blue-500 block text-[9px] uppercase font-bold tracking-wider">Lembur (Otomatis)</span>
                            <span id="inspector-overtime-hours" class="font-mono font-bold text-blue-700 text-xs sm:text-sm mt-0.5 block">0 Jam</span>
                        </div>
                        <div class="bg-white/95 p-2.5 sm:p-3 rounded-xl border border-emerald-200/70 shadow-2xs">
                            <span class="text-emerald-600 block text-[9px] uppercase font-bold tracking-wider">Bonus Kehadiran</span>
                            <span id="inspector-bonus-amount" class="font-mono font-bold text-emerald-700 text-xs sm:text-sm mt-0.5 block">Rp 0</span>
                        </div>
                    </div>

                    <p id="inspector-notes" class="text-[11px] text-slate-600 italic flex items-center space-x-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Menghubungkan data absensi karyawan dengan syarat bonus kehadiran dan durasi lembur resmi...</span>
                    </p>
                </div>

                <!-- Baris 3: Rincian Komponen Gaji (Tata Letak Kolom Kebawah - Desain Bersih & Berstruktur) -->
                <div class="space-y-4">
                    <!-- 1. Gaji Pokok Bulanan -->
                    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/90 shadow-2xs transition-all hover:border-slate-300">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 mb-2">
                            <div>
                                <label class="text-xs font-extrabold text-slate-800 uppercase tracking-wider flex items-center space-x-1.5">
                                    <span class="w-2 h-2 rounded-full bg-slate-500"></span>
                                    <span>Gaji Pokok Bulanan</span>
                                    <span class="text-rose-500">*</span>
                                </label>
                            </div>
                            <span id="page-basic-period-badge" class="self-start sm:self-auto text-[10px] font-bold px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 border border-slate-200 font-mono">
                                Periode: {{ now()->startOfMonth()->format('d/m/Y') }} &ndash; {{ now()->endOfMonth()->format('d/m/Y') }}
                            </span>
                        </div>
                        <div class="flex rounded-xl overflow-hidden border border-slate-200 focus-within:border-emerald-500 focus-within:ring-2 focus-within:ring-emerald-500/20 transition-all bg-slate-50/60 max-w-xl">
                            <span class="inline-flex items-center px-4 bg-slate-100 border-r border-slate-200 text-xs font-bold text-slate-600 select-none">
                                Rp
                            </span>
                            <input type="text" id="page-basic-salary-display" value="5.000.000" oninput="handleCurrencyInput(this, 'page-basic-salary')" required class="flex-1 bg-transparent text-slate-900 text-sm font-mono font-bold px-3.5 py-2.5 outline-none">
                            <input type="hidden" name="basic_salary" id="page-basic-salary" value="5000000">
                        </div>
                        <div id="page-basic-salary-desc" class="text-[11px] text-slate-600 mt-2 flex items-center space-x-1.5 bg-slate-50 p-2 rounded-lg border border-slate-100">
                            <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <span id="page-basic-salary-desc-text">Gaji untuk periode bulan <strong>{{ now()->locale('id')->translatedFormat('F Y') }}</strong> (dari tanggal {{ now()->startOfMonth()->format('d/m/Y') }} s/d {{ now()->endOfMonth()->format('d/m/Y') }}).</span>
                        </div>
                    </div>

                    <!-- 2. Bonus Kehadiran (+) -->
                    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-emerald-200/90 shadow-2xs transition-all hover:border-emerald-300">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 mb-2">
                            <div>
                                <label class="text-xs font-extrabold text-emerald-950 uppercase tracking-wider flex items-center space-x-1.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    <span>Bonus Kehadiran Disiplin (+)</span>
                                </label>
                            </div>
                            <label class="self-start sm:self-auto inline-flex items-center space-x-1.5 cursor-pointer text-[10px] text-emerald-800 font-bold select-none bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200">
                                <input type="checkbox" id="page-auto-bonus" name="auto_bonus" value="1" checked onchange="onAutoBonusToggle()" class="rounded text-emerald-600 focus:ring-emerald-500 w-3.5 h-3.5">
                                <span>Hitung Otomatis Berdasarkan Presensi</span>
                            </label>
                        </div>
                        <!-- Input Nominal Bonus & Catatan Jenis Bonus -->
                        <div class="space-y-2.5 max-w-xl">
                            <div class="flex rounded-xl overflow-hidden border border-emerald-200 focus-within:border-emerald-500 focus-within:ring-2 focus-within:ring-emerald-500/20 transition-all bg-emerald-50/30">
                                <span class="inline-flex items-center px-4 bg-emerald-100/70 border-r border-emerald-200 text-xs font-bold text-emerald-800 select-none">
                                    Rp
                                </span>
                                <input type="text" id="page-bonus-display" value="{{ number_format($setting->bonus_kehadiran_penuh ?? 300000, 0, ',', '.') }}" oninput="handleCurrencyInput(this, 'page-bonus')" class="flex-1 bg-transparent text-emerald-900 text-sm font-mono font-bold px-3.5 py-2.5 outline-none">
                                <input type="hidden" name="bonus" id="page-bonus" value="{{ $setting->bonus_kehadiran_penuh ?? 300000 }}">
                            </div>

                            <!-- Kolom Keterangan / Catatan Jenis Bonus -->
                            <div>
                                <label class="block text-[11px] font-bold text-emerald-950 mb-1 flex items-center space-x-1">
                                    <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    <span>Catatan / Keterangan Bonus:</span>
                                </label>
                                <input type="text" name="bonus_notes" id="page-bonus-notes" placeholder="Contoh: Bonus Kehadiran Penuh, Bonus Target Proyek Q4, Insentif Khusus, dll." class="w-full text-xs bg-emerald-50/20 border border-emerald-200 rounded-xl px-3 py-2 text-slate-800 font-medium focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 focus:outline-none transition-all placeholder:text-slate-400">
                            </div>
                        </div>

                        <div id="page-bonus-desc" class="text-[11px] text-emerald-800 mt-2.5 flex items-center space-x-1.5 bg-emerald-50/70 p-2 rounded-lg border border-emerald-100">
                            <svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span id="page-bonus-desc-text">Otomatis diberikan jika kehadiran mencapai target hari kerja periode ini tanpa keterlambatan melebihi toleransi.</span>
                        </div>
                    </div>

                    <!-- 3. Upah Lembur Resmi (+) -->
                    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-blue-200/90 shadow-2xs transition-all hover:border-blue-300">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 mb-2">
                            <div>
                                <label class="text-xs font-extrabold text-blue-950 uppercase tracking-wider flex items-center space-x-1.5">
                                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                    <span>Upah Lembur Resmi (+)</span>
                                </label>
                            </div>
                            <span id="inspector-overtime-hint" class="self-start sm:self-auto text-[10px] font-bold px-2.5 py-1 rounded-full bg-blue-50 text-blue-800 border border-blue-200 font-mono">
                                (0 Jam &times; Rp {{ number_format($setting->upah_lembur_per_jam ?? 20000, 0, ',', '.') }}/jam)
                            </span>
                        </div>
                        <div class="flex rounded-xl overflow-hidden border border-blue-200 focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20 transition-all bg-blue-50/30 max-w-xl">
                            <span class="inline-flex items-center px-4 bg-blue-100/70 border-r border-blue-200 text-xs font-bold text-blue-800 select-none">
                                Rp
                            </span>
                            <input type="text" id="page-overtime-display" value="0" oninput="handleCurrencyInput(this, 'page-overtime')" class="flex-1 bg-transparent text-blue-900 text-sm font-mono font-bold px-3.5 py-2.5 outline-none">
                            <input type="hidden" name="overtime_pay" id="page-overtime" value="0">
                        </div>

                        <!-- Kotak Rincian Tanggal Lembur yang Jelas & Rapi -->
                        <div class="mt-3">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-[11px] font-bold text-blue-950 flex items-center space-x-1">
                                    <svg class="w-3.5 h-3.5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span>Rincian Tanggal & Jam Lembur:</span>
                                </span>
                                <span id="overtime-count-badge" class="text-[10px] text-blue-700 font-medium">0 hari lembur</span>
                            </div>
                            <div id="form-overtime-breakdown-box" class="p-3 bg-blue-50/60 rounded-xl border border-blue-100 space-y-1.5 text-xs">
                                <div class="text-[11px] text-blue-600/80 italic">Pilih karyawan untuk menampilkan daftar tanggal lembur aktual...</div>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Tunjangan Operasional (+) -->
                    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/90 shadow-2xs transition-all hover:border-slate-300">
                        <div class="mb-2">
                            <label class="text-xs font-extrabold text-slate-800 uppercase tracking-wider flex items-center space-x-1.5">
                                <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                                <span>Tunjangan & Operasional (+)</span>
                            </label>
                        </div>
                        <div class="space-y-2.5 max-w-xl">
                            <div class="flex rounded-xl overflow-hidden border border-slate-200 focus-within:border-emerald-500 focus-within:ring-2 focus-within:ring-emerald-500/20 transition-all bg-slate-50/60">
                                <span class="inline-flex items-center px-4 bg-slate-100 border-r border-slate-200 text-xs font-bold text-slate-600 select-none">
                                    Rp
                                </span>
                                <input type="text" id="page-allowances-display" value="0" oninput="handleCurrencyInput(this, 'page-allowances')" class="flex-1 bg-transparent text-slate-900 text-sm font-mono font-bold px-3.5 py-2.5 outline-none">
                                <input type="hidden" name="allowances" id="page-allowances" value="0">
                            </div>

                            <!-- Kolom Keterangan / Catatan Tunjangan -->
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1 flex items-center space-x-1">
                                    <svg class="w-3.5 h-3.5 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    <span>Catatan / Keterangan Tunjangan:</span>
                                </label>
                                <input type="text" name="allowance_notes" id="page-allowance-notes" placeholder="Contoh: Tunjangan Makan & Transport, Insentif Proyek Lapangan, dsb." class="w-full text-xs bg-slate-50/50 border border-slate-200 rounded-xl px-3 py-2 text-slate-800 font-medium focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 focus:outline-none transition-all placeholder:text-slate-400">
                            </div>
                        </div>
                    </div>

                    <!-- 5. Potongan Resmi (-) -->
                    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-rose-200/90 shadow-2xs transition-all hover:border-rose-300">
                        <div class="mb-2">
                            <label class="text-xs font-extrabold text-rose-950 uppercase tracking-wider flex items-center space-x-1.5">
                                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                <span>Potongan Resmi (-)</span>
                            </label>
                        </div>
                        <div class="flex rounded-xl overflow-hidden border border-rose-200 focus-within:border-rose-500 focus-within:ring-2 focus-within:ring-rose-500/20 transition-all bg-rose-50/30 max-w-xl">
                            <span class="inline-flex items-center px-4 bg-rose-100/70 border-r border-rose-200 text-xs font-bold text-rose-700 select-none">
                                Rp
                            </span>
                            <input type="text" id="page-deductions-display" value="0" oninput="handleCurrencyInput(this, 'page-deductions')" class="flex-1 bg-transparent text-rose-900 text-sm font-mono font-bold px-3.5 py-2.5 outline-none">
                            <input type="hidden" name="deductions" id="page-deductions" value="0">
                        </div>
                    </div>

                    <!-- 6. Status Pembayaran -->
                    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/90 shadow-2xs transition-all hover:border-slate-300">
                        <div class="mb-2">
                            <label class="text-xs font-extrabold text-slate-800 uppercase tracking-wider flex items-center space-x-1.5">
                                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                <span>Status Pembayaran Gaji</span>
                            </label>
                        </div>
                        <div class="max-w-xl">
                            <select name="status" class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-xs sm:text-sm font-medium rounded-xl px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-colors cursor-pointer">
                                <option value="paid" selected>Paid (Gaji Sudah Berhasil Ditransfer)</option>
                                <option value="processed">Processed (Sedang Dalam Antrean Verifikasi HRD)</option>
                                <option value="draft">Draft (Disimpan Sebagai Konsep Penggajian)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Baris 4: Take Home Pay Highlight & Action Button -->
                <div class="bg-gradient-to-r from-slate-50 to-emerald-50/50 border border-slate-200/90 rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
                    <div class="flex items-center space-x-3.5">
                        <div class="w-10 h-10 rounded-xl bg-white border border-emerald-200 flex items-center justify-center text-[#11763e] shadow-2xs shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-slate-400 block">Take Home Pay (Estimasi Bersih)</span>
                            <span id="page-net-salary-display" class="text-xl sm:text-2xl font-black font-mono text-[#11763e] tracking-tight">Rp 5.000.000</span>
                            <span class="text-[10px] text-slate-500 block">Formula: Gaji Pokok + Bonus + Lembur + Tunjangan &minus; Potongan</span>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 shrink-0">
                        <button type="button" onclick="showPayrollTable()" class="px-5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 text-xs sm:text-sm font-semibold transition-colors cursor-pointer whitespace-nowrap text-center">
                            Batal & Kembali
                        </button>
                        <button type="submit" class="bg-[#11763e] hover:bg-[#0a4520] text-white px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all shadow-md shadow-emerald-900/15 flex items-center justify-center gap-2 cursor-pointer whitespace-nowrap">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span>Simpan & Terbitkan Payroll</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Payroll Table -->
    <div id="section-payroll-table" class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-4 sm:p-6 border-b border-slate-100 bg-slate-50/50">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-800 leading-tight">Daftar Penggajian Karyawan</h2>
                    <p class="text-xs text-slate-500 mt-1">Status perhitungan gaji untuk bulan ini.</p>
                </div>
                
                <!-- Toolbar Search, Divisi, dan Tombol Focus Form -->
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

                    <!-- Tombol Tampilkan Halaman Form Proses Payroll -->
                    <button type="button" onclick="showPayrollForm()" class="w-full sm:w-auto bg-[#11763e] hover:bg-[#0a4520] text-white px-4 py-2.5 rounded-xl text-xs font-bold transition-all shadow-sm hover:shadow-md shrink-0 flex items-center justify-center space-x-1.5 cursor-pointer">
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
                            <div class="text-[11px] text-slate-500 mt-0.5 flex flex-wrap items-center gap-1.5">
                                <span>{{ $pay->employee->position ?? '-' }} &bull; <strong class="text-emerald-700 font-semibold">{{ $pay->employee->department ?? '-' }}</strong></span>
                                <span class="bg-blue-50 text-blue-700 font-bold text-[9px] px-2 py-0.5 rounded-full border border-blue-100">
                                    {{ ucfirst($pay->salary_type ?? 'harian') }}: {{ $pay->total_days_worked ?? 0 }} Hari
                                </span>
                            </div>
                        </div>
                        <div class="shrink-0 flex items-center space-x-1.5">
                            <span class="bg-emerald-50 text-emerald-700 font-bold text-[10px] px-2.5 py-1 rounded-full border border-emerald-200 uppercase inline-block whitespace-nowrap">
                                {{ $pay->status }}
                            </span>
                            <a href="{{ route('penggajian.cetak', $pay->id) }}" target="_blank" class="p-1.5 text-emerald-700 bg-emerald-50 hover:bg-emerald-100 rounded-lg border border-emerald-200 transition-colors inline-flex items-center justify-center" title="Cetak Slip Gaji Karyawan">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                            </a>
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
                            <span class="text-[10px] text-emerald-600/80 uppercase font-bold tracking-wider block">Tunjangan / Bonus</span>
                            <span class="font-mono font-medium text-emerald-600 text-xs mt-0.5 block truncate">
                                +Rp {{ number_format($pay->allowances + ($pay->bonus ?? 0) + ($pay->overtime_pay ?? 0), 0, ',', '.') }}
                            </span>
                            @if(($pay->bonus ?? 0) > 0)
                                <span class="text-[9px] text-emerald-700 font-bold block truncate mt-0.5">Bonus: +Rp {{ number_format($pay->bonus, 0, ',', '.') }}</span>
                            @endif
                            @if(($pay->overtime_pay ?? 0) > 0)
                                <span class="text-[9px] text-blue-700 font-bold block truncate mt-0.5">Lembur: +Rp {{ number_format($pay->overtime_pay, 0, ',', '.') }} ({{ (int)$pay->overtime_hours }}j)</span>
                            @endif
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

        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 font-bold border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4">Karyawan & Skema</th>
                        <th class="px-6 py-4">Gaji Pokok</th>
                        <th class="px-6 py-4">Bonus & Tunjangan</th>
                        <th class="px-6 py-4">Potongan</th>
                        <th class="px-6 py-4">Total Bersih</th>
                        <th class="px-6 py-4 text-right">Status & Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($payrolls as $pay)
                        <tr class="hover:bg-slate-50/60 transition-colors payroll-row" data-name="{{ $pay->employee->full_name ?? '' }}" data-status="{{ $pay->employee->department ?? '' }}">
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-800">{{ $pay->employee->full_name ?? 'Karyawan' }}</div>
                                <div class="text-xs text-slate-400 mt-0.5 flex items-center space-x-1.5">
                                    <span>{{ $pay->employee->position ?? '-' }} &bull; {{ $pay->employee->department ?? '-' }}</span>
                                    <span class="inline-flex items-center px-2 py-0.5 text-[10px] rounded-full font-bold {{ ($pay->salary_type ?? 'harian') === 'harian' ? 'bg-blue-50 text-blue-700 border border-blue-100' : 'bg-slate-100 text-slate-600' }}">
                                        {{ ucfirst($pay->salary_type ?? 'harian') }}: {{ $pay->total_days_worked ?? 0 }} Hari
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-mono font-medium text-slate-700">Rp {{ number_format($pay->basic_salary, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 font-mono font-medium text-emerald-600">
                                <div>+Rp {{ number_format($pay->allowances + ($pay->bonus ?? 0) + ($pay->overtime_pay ?? 0), 0, ',', '.') }}</div>
                                <div class="flex flex-col gap-0.5 mt-0.5">
                                    @if(($pay->bonus ?? 0) > 0)
                                        <span class="inline-flex items-center space-x-1 text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200" title="{{ $pay->bonus_notes }}">
                                            <span>Bonus: +Rp {{ number_format($pay->bonus, 0, ',', '.') }}</span>
                                        </span>
                                    @endif
                                    @if(($pay->overtime_pay ?? 0) > 0)
                                        <span class="inline-flex items-center space-x-1 text-[10px] font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-full border border-blue-200">
                                            <span>Lembur: +Rp {{ number_format($pay->overtime_pay, 0, ',', '.') }} ({{ (int)$pay->overtime_hours }}j)</span>
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 font-mono font-medium text-rose-500">-Rp {{ number_format($pay->deductions, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 font-mono font-bold text-slate-900">Rp {{ number_format($pay->net_salary, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <span class="bg-emerald-50 text-emerald-700 font-bold text-[10px] px-2.5 py-1 rounded-full border border-emerald-200 uppercase">
                                        {{ $pay->status }}
                                    </span>
                                    <a href="{{ route('penggajian.cetak', $pay->id) }}" target="_blank" class="p-1.5 text-slate-500 hover:text-emerald-700 hover:bg-emerald-50 rounded-lg border border-slate-200 hover:border-emerald-300 transition-colors inline-flex items-center space-x-1 text-xs font-semibold" title="Cetak Slip Gaji Karyawan">
                                        <svg class="w-4 h-4 text-slate-500 hover:text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                        <span class="text-[11px] font-medium hidden lg:inline">Slip</span>
                                    </a>
                                </div>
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
        height: 42px !important;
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
        font-size: 0.85rem !important;
        font-weight: 500 !important;
        line-height: normal !important;
        padding-left: 0.5rem !important;
        padding-right: 1.5rem !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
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
    // Inisialisasi Select2 untuk Pencarian Karyawan Cepat
    function initEmployeeSelect2() {
        if (window.jQuery && $.fn.select2) {
            const $select = $('#page-employee-id');
            if (!$select.data('select2')) {
                $select.select2({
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

    // Tampilkan Halaman Formulir Proses Payroll
    function showPayrollForm() {
        const formSection = document.getElementById('section-payroll-form');
        const tableSection = document.getElementById('section-payroll-table');

        if (formSection) formSection.classList.remove('hidden');
        if (tableSection) tableSection.classList.add('hidden');

        if (window.location.hash !== '#proses-payroll') {
            history.pushState(null, null, '#proses-payroll');
        }

        window.scrollTo({ top: 0, behavior: 'smooth' });

        initEmployeeSelect2();
        refreshAttendanceInspector();
        calculateNetSalary();
    }

    // Sembunyikan Formulir dan Tampilkan Kembali Tabel Daftar Payroll
    function showPayrollTable() {
        const formSection = document.getElementById('section-payroll-form');
        const tableSection = document.getElementById('section-payroll-table');

        if (formSection) formSection.classList.add('hidden');
        if (tableSection) tableSection.classList.remove('hidden');

        if (window.location.hash === '#proses-payroll') {
            history.replaceState(null, null, window.location.pathname + window.location.search);
        }

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // Pemformatan Nominal Mata Uang Rupiah
    function formatNumberWithDots(val) {
        if (!val) return '0';
        return val.toString().replace(/\D/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function handleCurrencyInput(inputElement, hiddenInputId) {
        let rawVal = inputElement.value.replace(/\D/g, '');
        if (!rawVal) rawVal = '0';
        const numVal = parseInt(rawVal, 10);
        
        inputElement.value = formatNumberWithDots(numVal);
        const hiddenEl = document.getElementById(hiddenInputId);
        if (hiddenEl) hiddenEl.value = numVal;
        calculateNetSalary();
    }

    function onAutoBonusToggle() {
        const isAuto = document.getElementById('page-auto-bonus')?.checked;
        const bonusDisplay = document.getElementById('page-bonus-display');
        if (isAuto) {
            refreshAttendanceInspector();
        } else if (bonusDisplay) {
            bonusDisplay.focus();
        }
    }

    function onEmployeeSelectChange() {
        const select = document.getElementById('page-employee-id');
        if (!select) return;
        const selectedOption = select.options[select.selectedIndex];
        if (!selectedOption) return;

        if (select.value === 'all') {
            const salaryInput = document.getElementById('page-basic-salary');
            const salaryDisplay = document.getElementById('page-basic-salary-display');
            if (salaryInput && salaryDisplay) {
                salaryInput.value = 5000000;
                salaryDisplay.value = '5.000.000';
            }
        } else {
            const salary = selectedOption.getAttribute('data-salary');
            const rawSalary = (salary && salary > 0) ? Math.round(salary) : 5000000;
            const salaryInput = document.getElementById('page-basic-salary');
            const salaryDisplay = document.getElementById('page-basic-salary-display');
            if (salaryInput && salaryDisplay) {
                salaryInput.value = rawSalary;
                salaryDisplay.value = formatNumberWithDots(rawSalary);
            }
        }

        refreshAttendanceInspector();
    }

    // Inspektur Presensi & Kalkulasi Riil
    function refreshAttendanceInspector() {
        const employeeEl = document.getElementById('page-employee-id');
        const startEl = document.getElementById('page-period-start');
        const endEl = document.getElementById('page-period-end');
        if (!employeeEl || !startEl || !endEl) return;

        const employeeId = employeeEl.value;
        const periodStart = startEl.value;
        const periodEnd = endEl.value;

        const badge = document.getElementById('inspector-badge');
        const daysEl = document.getElementById('inspector-days-present');
        const lateEl = document.getElementById('inspector-late-days');
        const overtimeEl = document.getElementById('inspector-overtime-hours');
        const bonusEl = document.getElementById('inspector-bonus-amount');
        const notesEl = document.getElementById('inspector-notes');

        if (badge) {
            badge.textContent = 'Memeriksa Presensi...';
            badge.className = 'px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200';
        }

        const url = `{{ route('hrd.payroll.preview') }}?employee_id=${encodeURIComponent(employeeId)}&period_start=${encodeURIComponent(periodStart)}&period_end=${encodeURIComponent(periodEnd)}`;

        fetch(url)
            .then(res => res.json())
            .then(data => {
                if (data.mode === 'all') {
                    if (daysEl) daysEl.textContent = `${data.avg_days_present} Hari (Rata-rata)`;
                    if (lateEl) lateEl.textContent = `Toleransi: ≤${data.max_late_bonus}x`;
                    if (overtimeEl) overtimeEl.textContent = `${data.total_overtime_hours || 0} Jam (Rp ${formatNumberWithDots(data.total_overtime_pay || 0)})`;
                    if (bonusEl) bonusEl.textContent = `${data.eligible_bonus_count} Pegawai Layak`;
                    if (notesEl) notesEl.innerHTML = `<svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg><span>Total ${data.total_employees} pegawai: ${data.eligible_bonus_count} orang berhak bonus, dan total ${data.total_overtime_hours || 0} jam lembur otomatis bernilai Rp ${formatNumberWithDots(data.total_overtime_pay || 0)}.</span>`;
                    if (badge) {
                        badge.textContent = `${data.eligible_bonus_count} Berhak Bonus`;
                        badge.className = 'px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200';
                    }

                    const overtimeInput = document.getElementById('page-overtime');
                    const overtimeDisplay = document.getElementById('page-overtime-display');
                    const overtimeHint = document.getElementById('inspector-overtime-hint');
                    if (overtimeInput && overtimeDisplay) {
                        const totalOvertime = data.total_overtime_pay || 0;
                        overtimeInput.value = totalOvertime;
                        overtimeDisplay.value = formatNumberWithDots(totalOvertime);
                        overtimeDisplay.readOnly = false;
                    }
                    if (overtimeHint) {
                        overtimeHint.textContent = `(${data.total_overtime_hours || 0} Jam × Rp ${formatNumberWithDots(data.hourly_overtime_rate || 20000)}/jam)`;
                    }
                } else if (data.mode === 'single') {
                    if (daysEl) daysEl.textContent = `${data.days_present} / ${data.expected_work_days} Hari`;
                    if (lateEl) lateEl.textContent = `${data.late_days} Kali`;
                    if (overtimeEl) overtimeEl.textContent = `${data.overtime_hours || 0} Jam (Rp ${formatNumberWithDots(data.overtime_pay || 0)})`;
                    if (bonusEl) bonusEl.textContent = `Rp ${formatNumberWithDots(data.bonus)}`;
                    if (notesEl) notesEl.innerHTML = `<svg class="w-3.5 h-3.5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg><span>${data.bonus_notes} &bull; Lembur Otomatis: ${data.overtime_hours || 0} Jam (Rp ${formatNumberWithDots(data.overtime_pay || 0)})</span>`;

                    if (badge) {
                        if (data.eligible_bonus) {
                            badge.textContent = 'Memenuhi Syarat Bonus!';
                            badge.className = 'px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200';
                        } else {
                            badge.textContent = 'Belum Layak Bonus';
                            badge.className = 'px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200';
                        }
                    }

                    // Auto-fill bonus if auto checked
                    const isAuto = document.getElementById('page-auto-bonus')?.checked;
                    const bonusNotesInput = document.getElementById('page-bonus-notes');
                    if (isAuto) {
                        const bonusInput = document.getElementById('page-bonus');
                        const bonusDisplay = document.getElementById('page-bonus-display');
                        if (bonusInput && bonusDisplay) {
                            bonusInput.value = data.bonus;
                            bonusDisplay.value = formatNumberWithDots(data.bonus);
                        }
                        if (bonusNotesInput && data.bonus_notes) {
                            bonusNotesInput.value = data.bonus_notes;
                        }
                    } else if (bonusNotesInput && !bonusNotesInput.value) {
                        bonusNotesInput.value = data.bonus_notes || '';
                    }

                    // Auto-fill overtime
                    const overtimeInput = document.getElementById('page-overtime');
                    const overtimeDisplay = document.getElementById('page-overtime-display');
                    const overtimeHint = document.getElementById('inspector-overtime-hint');
                    if (overtimeInput && overtimeDisplay) {
                        overtimeDisplay.readOnly = false;
                        const overtimePay = data.overtime_pay || 0;
                        overtimeInput.value = overtimePay;
                        overtimeDisplay.value = formatNumberWithDots(overtimePay);
                    }
                    if (overtimeHint) {
                        overtimeHint.textContent = `(${data.overtime_hours || 0} Jam × Rp ${formatNumberWithDots(data.hourly_overtime_rate || 20000)}/jam)`;
                    }

                    // Render Rincian Tanggal Lembur
                    const boxOt = document.getElementById('form-overtime-breakdown-box');
                    const countBadge = document.getElementById('overtime-count-badge');
                    if (data.overtime_breakdown && data.overtime_breakdown.length > 0) {
                        if (countBadge) {
                            countBadge.textContent = `${data.overtime_breakdown.length} hari lembur (${data.overtime_hours} jam)`;
                            countBadge.className = 'text-[10px] font-bold px-2 py-0.5 rounded-full bg-blue-100 text-blue-900 border border-blue-200 font-mono';
                        }
                        if (boxOt) {
                            boxOt.innerHTML = data.overtime_breakdown.map((item, idx) => `
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between p-2.5 bg-white rounded-xl border border-blue-100 shadow-2xs gap-1">
                                    <div class="flex items-center space-x-2">
                                        <span class="w-5 h-5 rounded-full bg-blue-100 text-blue-800 text-[10px] font-bold flex items-center justify-center shrink-0 font-mono">${idx + 1}</span>
                                        <div>
                                            <span class="font-bold text-slate-800 text-xs">${item.formatted_date}</span>
                                            <span class="text-[10px] text-slate-500 ml-1.5 font-mono">Presensi: ${item.clock_in} &ndash; ${item.clock_out} WIB</span>
                                        </div>
                                    </div>
                                    <div class="self-end sm:self-auto font-mono font-bold text-blue-700 text-xs bg-blue-50 px-2 py-0.5 rounded-md border border-blue-100">
                                        +${item.hours} Jam Lembur &bull; Rp ${formatNumberWithDots(item.subtotal)}
                                    </div>
                                </div>
                            `).join('');
                        }
                    } else {
                        if (countBadge) {
                            countBadge.textContent = 'Tidak ada lembur';
                            countBadge.className = 'text-[10px] font-medium text-slate-400';
                        }
                        if (boxOt) {
                            boxOt.innerHTML = `<div class="text-[11px] text-slate-500 italic p-1">Tidak ada presensi lembur yang tercatat pada rentang tanggal ${periodStart} s/d ${periodEnd}.</div>`;
                        }
                    }

                    // Update keterangan periode pada Gaji Pokok
                    const basicDescText = document.getElementById('page-basic-salary-desc-text');
                    const basicPeriodBadge = document.getElementById('page-basic-period-badge');
                    if (basicDescText) {
                        basicDescText.innerHTML = `Gaji pokok karyawan untuk periode tanggal <strong>${periodStart}</strong> sampai dengan <strong>${periodEnd}</strong>.`;
                    }
                    if (basicPeriodBadge) {
                        basicPeriodBadge.textContent = `Periode: ${periodStart} s/d ${periodEnd}`;
                    }
                }
                calculateNetSalary();
            })
            .catch(err => {
                console.error('Error previewing attendance:', err);
                calculateNetSalary();
            });
    }

    function toggleOvertimeList() {
        const box = document.getElementById('form-overtime-breakdown-box');
        if (box) box.classList.toggle('hidden');
    }

    // Realtime Net Salary calculation
    function calculateNetSalary() {
        const basic = parseFloat(document.getElementById('page-basic-salary')?.value) || 0;
        const bonus = parseFloat(document.getElementById('page-bonus')?.value) || 0;
        const overtime = parseFloat(document.getElementById('page-overtime')?.value) || 0;
        const allowances = parseFloat(document.getElementById('page-allowances')?.value) || 0;
        const deductions = parseFloat(document.getElementById('page-deductions')?.value) || 0;
        const net = Math.max(0, basic + bonus + overtime + allowances - deductions);

        const netDisplay = document.getElementById('page-net-salary-display');
        if (netDisplay) {
            netDisplay.textContent = 'Rp ' + formatNumberWithDots(net);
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
        initEmployeeSelect2();
        refreshAttendanceInspector();
        calculateNetSalary();

        // Evaluasi apakah membuka form (karena error validasi atau URL hash/parameter)
        @if(isset($errors) && $errors->any())
            showPayrollForm();
        @else
            const urlParams = new URLSearchParams(window.location.search);
            if (window.location.hash === '#proses-payroll' || urlParams.get('action') === 'create') {
                showPayrollForm();
            } else {
                showPayrollTable();
            }
        @endif

        // Tangani tombol browser Back / Forward
        window.addEventListener('popstate', function() {
            if (window.location.hash === '#proses-payroll') {
                showPayrollForm();
            } else {
                showPayrollTable();
            }
        });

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
