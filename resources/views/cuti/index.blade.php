@extends('layouts.app')

@section('content')
@php
    $statusStyle = [
        'menunggu' => 'bg-amber-50 text-amber-700 border-amber-200',
        'disetujui' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'ditolak' => 'bg-rose-50 text-rose-700 border-rose-200',
    ];
    $oldJenis = old('jenis_cuti', 'tahunan');
    $kategori = [
        'tahunan' => ['Cuti Tahunan', 'Potong Cuti', 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
        'menikah' => ['Cuti Menikah', 'Pernikahan', 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'],
        'sakit' => ['Izin Sakit', 'Surat Dokter', 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10'],
        'lainnya' => ['Izin Lainnya', 'Keperluan Lain', 'M14 5l7 7m0 0l-7 7m7-7H3'],
    ];
@endphp
<div class="space-y-6 pb-10">

    <!-- Notifikasi -->
    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold px-4 py-3 rounded-xl flex items-center space-x-2">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold px-4 py-3 rounded-xl">{{ session('error') }}</div>
    @endif
    @if (isset($errors) && $errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-800 text-xs px-4 py-3 rounded-xl">
            <div class="font-bold mb-1">Pengajuan belum dapat dikirim:</div>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Banner -->
    <div class="relative bg-[#11763e] rounded-2xl p-8 overflow-hidden shadow-lg mb-6">
        <!-- Animated Decorative Squares -->
        <div class="banner-sq-1 absolute top-6 right-[340px] w-12 h-12 rounded-lg border-2 border-white/10 pointer-events-none"></div>
        <div class="banner-sq-2 absolute top-14 right-[240px] w-7 h-7 rounded-md border-2 border-white/10 pointer-events-none"></div>
        <div class="banner-sq-3 absolute bottom-6 right-[420px] w-16 h-16 rounded-xl border-2 border-white/10 pointer-events-none"></div>
        <div class="banner-sq-4 absolute bottom-10 right-[180px] w-8 h-8 rounded-lg border-2 border-white/10 pointer-events-none"></div>
        <!-- Animated Geometric Circles -->
        <div class="banner-circle-pulse absolute -top-24 -right-12 w-80 h-80 rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute top-8 right-24 w-40 h-40 rounded-full border-8 border-white/5 pointer-events-none"></div>
        <div class="banner-circle-pulse absolute -bottom-32 left-1/4 w-96 h-96 rounded-full bg-black/5 pointer-events-none" style="animation-delay:3.5s"></div>

        <!-- Top Badge -->
        <div class="relative z-10 mb-5">
            <span class="bg-black/20 text-emerald-50 px-4 py-1.5 rounded-full text-[11px] font-semibold tracking-wide">
                Tahun Operasional 2025 &bull; Periode Semester 1
            </span>
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-8 w-full">
            <div class="w-full lg:w-auto flex-1 pr-0 lg:pr-8">
                <h1 class="text-3xl lg:text-[32px] font-extrabold text-white mb-3 tracking-tight leading-tight">Portal Pengajuan Cuti & Dispensasi Kerja</h1>
                <div class="text-emerald-50/90 text-[14px] font-normal leading-relaxed max-w-3xl mb-7">
                    Kelola permohonan istirahat tahunan, izin sakit tervalidasi, hingga cuti istimewa secara fleksibel dengan otomasi alur delegasi (handover) terintegrasi sistem HRD.
                </div>
                
                <div class="flex flex-wrap items-center gap-6 text-[12px] text-emerald-100 font-medium">
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Otorisasi SLA: 1x24 Jam Kerja</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        <span>Aturan: PKB Bab V Ketentuan Cuti</span>
                    </div>
                </div>
            </div>

            <div class="shrink-0 flex flex-col space-y-4 w-full lg:w-[320px]">
                <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-5 flex items-center space-x-4 shadow-sm">
                    <div class="bg-emerald-400/20 text-emerald-300 p-3 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-emerald-100/90 uppercase tracking-widest mb-1" id="sisa-cuti-label">Status Hak Cuti Dimas</div>
                        <div class="text-[22px] font-extrabold text-white leading-none tracking-tight" id="sisa-cuti-value">
                            {{ $remainingLeave !== null ? $remainingLeave . ' Hari Tersedia' : 'Pilih Pegawai' }}
                        </div>
                    </div>
                </div>
                
                <div class="flex space-x-3">
                    <button class="flex-1 flex justify-center items-center space-x-2 bg-white text-emerald-900 hover:bg-emerald-50 px-4 py-3 rounded-xl text-[13px] font-bold transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                        <span>Panduan Kebijakan</span>
                    </button>
                    <button class="flex-1 flex justify-center items-center space-x-2 bg-black/20 text-white hover:bg-black/30 border border-white/20 px-4 py-3 rounded-xl text-[13px] font-bold transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span>Riwayat Arsip</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <style>
        .cuti-card {
            cursor: pointer;
            transition: all 0.3s ease;
            background-color: white;
            border-color: #e2e8f0;
        }
        .cuti-card:hover {
            border-color: #11763e;
            transform: translateY(-2px);
        }
        .cuti-card.active {
            background-color: #11763e !important;
            border-color: #11763e !important;
            color: white !important;
            box-shadow: 0 10px 15px -3px rgba(17, 118, 62, 0.3), 0 4px 6px -2px rgba(17, 118, 62, 0.15) !important;
        }
        .cuti-card.active * {
            border-color: rgba(255, 255, 255, 0.2) !important;
        }
        .cuti-card.active .text-slate-800,
        .cuti-card.active .text-slate-600,
        .cuti-card.active .text-amber-500,
        .cuti-card.active .text-emerald-800 {
            color: white !important;
        }
        .cuti-card.active .text-slate-400,
        .cuti-card.active .text-emerald-200,
        .cuti-card.active .text-emerald-100 {
            color: #a7f3d0 !important; /* emerald-200 */
        }
        .cuti-card.active .bg-emerald-50,
        .cuti-card.active .bg-amber-50,
        .cuti-card.active .bg-indigo-50,
        .cuti-card.active .bg-slate-100,
        .cuti-card.active .bg-white {
            background-color: rgba(255, 255, 255, 0.15) !important;
            color: white !important;
        }
        .cuti-card.active .text-emerald-600,
        .cuti-card.active .text-amber-600,
        .cuti-card.active .text-amber-700,
        .cuti-card.active .text-indigo-500 {
            color: white !important;
        }
        .cuti-card.active .bg-emerald-600 {
            background-color: white !important;
        }
        .cuti-card.active .bg-amber-500 {
            background-color: white !important;
        }
        .cuti-card.active svg.text-emerald-500,
        .cuti-card.active svg.text-amber-500 {
            color: #a7f3d0 !important;
        }
        .cuti-card .card-decoration { opacity: 0; transition: opacity 0.3s; }
        .cuti-card.active .card-decoration { opacity: 0.1; }
        .cuti-card.active svg path.text-slate-100 { stroke: rgba(255,255,255,0.2) !important; }
        .cuti-card.active svg path.text-emerald-500 { stroke: white !important; }
        .cuti-card.active .bg-emerald-500 { background-color: white !important; }
    </style>

    <script>
        function selectCutiCard(element) {
            document.querySelectorAll('.cuti-card').forEach(el => el.classList.remove('active'));
            element.classList.add('active');
        }
    </script>

    <!-- 4 Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Card 1: Hak Cuti -->
        <div onclick="selectCutiCard(this)" class="cuti-card border rounded-2xl p-5 shadow-sm flex flex-col relative overflow-hidden">
            <div class="flex justify-between items-start mb-4 relative z-10">
                <div>
                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Total Alokasi 2025</div>
                    <div class="text-sm font-bold text-slate-800">Hak Cuti Tahunan</div>
                </div>
                <div class="p-2 bg-emerald-50 text-emerald-600 rounded-xl">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
            </div>
            <div class="flex items-end space-x-3 mb-6 relative z-10">
                <div class="text-4xl font-black text-slate-800 leading-none">12</div>
                <div class="text-xs font-semibold text-slate-400 mb-1">Hari /<br>Thn</div>
                <div class="text-[10px] font-semibold bg-slate-100 text-slate-600 px-3 py-1.5 rounded-full mb-1 ml-auto text-center leading-tight">Standard<br>Penuh</div>
            </div>
            <div class="mt-auto relative z-10">
                <div class="h-1.5 w-full bg-emerald-600 rounded-full"></div>
            </div>
        </div>

        <!-- Card 2: Cuti Terpakai -->
        <div onclick="selectCutiCard(this)" class="cuti-card border rounded-2xl p-5 shadow-sm flex flex-col relative overflow-hidden">
            <div class="flex justify-between items-start mb-4 relative z-10">
                <div>
                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Realisasi Cuti</div>
                    <div class="text-sm font-bold text-slate-800">Cuti Terpakai</div>
                </div>
                <div class="p-2 bg-amber-50 text-amber-600 rounded-xl">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
            </div>
            <div class="flex items-end space-x-2 mb-6 relative z-10">
                <div class="text-4xl font-black text-amber-500 leading-none">3</div>
                <div class="text-xs font-bold text-slate-400 mb-1">Hari (25%)</div>
                <div class="text-[10px] font-bold bg-amber-50 text-amber-700 px-2.5 py-1.5 rounded-full mb-1 ml-auto border border-amber-200/50">Disetujui HR</div>
            </div>
            <div class="mt-auto relative z-10">
                <div class="h-1.5 w-full bg-slate-100 rounded-full flex">
                    <div class="h-full bg-amber-500 rounded-full w-1/4"></div>
                </div>
            </div>
        </div>

        <!-- Card 3: Sisa Kuota (Green Card) -->
        <div onclick="selectCutiCard(this)" class="cuti-card active border rounded-2xl p-5 shadow-sm flex flex-col relative overflow-hidden">
            <!-- Decoration -->
            <div class="card-decoration absolute -bottom-10 -right-10 w-32 h-32 bg-white rounded-full blur-2xl pointer-events-none"></div>
            
            <div class="flex justify-between items-start mb-4 relative z-10">
                <div>
                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Saldo Siap Pakai</div>
                    <div class="text-sm font-bold text-slate-800 leading-tight">Sisa Kuota<br>Aktif</div>
                </div>
                <div class="text-[10px] font-bold bg-emerald-50 text-emerald-800 px-2 py-1 rounded-full flex items-center space-x-1 shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    <span>Tersedia</span>
                </div>
            </div>
            <div class="flex items-end justify-between mb-4 mt-auto relative z-10">
                <div class="flex items-end space-x-2">
                    <div class="text-5xl font-black text-slate-800 leading-none">9</div>
                    <div class="text-xs font-semibold text-slate-400 mb-1.5">Hari Kerja</div>
                </div>
                <!-- Circular progress -->
                <div class="relative w-11 h-11 flex items-center justify-center mr-1">
                    <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                        <path class="text-slate-100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="4"/>
                        <path class="text-emerald-500" stroke-dasharray="75, 100" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                    </svg>
                    <div class="absolute inset-0 flex items-center justify-center text-[10px] font-bold text-slate-800">75%</div>
                </div>
            </div>
            <div class="text-[9px] font-medium text-slate-400 relative z-10">
                Berlaku hingga 31 Desember 2025
            </div>
        </div>

        <!-- Card 4: Izin Sakit -->
        <div onclick="selectCutiCard(this)" class="cuti-card border rounded-2xl p-5 shadow-sm flex flex-col relative overflow-hidden">
            <div class="flex justify-between items-start mb-4 relative z-10">
                <div>
                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Catatan Khusus <span class="text-indigo-400 ml-1">MEDIS</span></div>
                    <div class="text-sm font-bold text-slate-800">Izin Sakit & Khusus</div>
                </div>
                <div class="p-2 bg-indigo-50 text-indigo-500 rounded-xl">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
            </div>
            <div class="flex items-end space-x-2 mb-4 relative z-10">
                <div class="text-4xl font-black text-slate-800 leading-none">1</div>
                <div class="text-xs font-semibold text-slate-400 mb-1 w-12 leading-tight">Hari<br>Terpakai</div>
                <div class="text-[10px] font-bold bg-emerald-50 text-emerald-600 px-2 py-1 rounded-full mb-1 ml-auto border border-emerald-100 flex items-center space-x-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Dokter Valid</span>
                </div>
            </div>
            <div class="mt-auto flex items-start space-x-1.5 text-[9px] text-slate-400 leading-tight relative z-10">
                <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>Kuota sakit terpisah dari cuti tahunan</span>
            </div>
        </div>
    </div>
    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kiri: Formulir Pengajuan -->
        <div class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl p-6 relative overflow-hidden">

            <div class="flex items-center space-x-4 mb-6">
                <div class="p-2.5 bg-emerald-50 rounded-xl">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <div>
                    <h2 class="text-[17px] font-bold text-slate-800">Formulir Pengajuan Cuti</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Lengkapi data permohonan cuti beserta catatan serah terima tugas</p>
                </div>
            </div>

            <hr class="border-slate-100 mb-6">

            <form id="form-cuti" action="{{ route('cuti.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8 pl-4">
                @csrf

                <!-- Pegawai -->
                <div>
                    <label for="employee_id" class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-3">Nama Pegawai <span class="text-red-500">*</span></label>
                    <select id="employee_id" name="employee_id" required class="w-full bg-white border border-slate-200 text-slate-700 text-[13px] font-medium rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-3.5 cursor-pointer shadow-sm">
                        <option value="">— Pilih pegawai —</option>
                        @foreach ($employees as $emp)
                            <option value="{{ $emp->id }}"
                                data-sisa="{{ $emp->remainingAnnualLeave() }}"
                                @selected(old('employee_id', $currentEmployee?->id) == $emp->id)>
                                {{ $emp->full_name }} — {{ $emp->position }} ({{ $emp->employee_code }})
                            </option>
                        @endforeach
                    </select>
                    @if ($employees->isEmpty())
                        <p class="text-[11px] text-amber-600 mt-2 font-medium">Belum ada data pegawai. Silakan tambahkan pegawai terlebih dahulu di menu <a href="{{ route('pegawai.index') }}" class="underline font-bold">Data Pegawai</a>.</p>
                    @endif
                </div>

                <!-- Kategori Cuti -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-3">Pilih Jenis Cuti <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3" id="kategori-container">
                        @foreach ($kategori as $value => [$title, $subtitle, $icon])
                            @php $active = $oldJenis === $value; @endphp
                            <label class="kategori-card {{ $active ? 'border-[1.5px] border-emerald-500 bg-emerald-50/20 shadow-sm shadow-emerald-100/50' : 'border border-slate-200 hover:border-slate-300 bg-white' }} rounded-xl p-3 flex items-center space-x-3 cursor-pointer transition-all relative">
                                <input type="radio" name="jenis_cuti" value="{{ $value }}" class="hidden" @checked($active)>
                                <div class="w-8 h-8 rounded-lg {{ $active ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-50 text-slate-400' }} flex items-center justify-center shrink-0 transition-colors kategori-icon-wrap">
                                    <svg class="kategori-icon w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"></path></svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="kategori-title text-xs font-bold {{ $active ? 'text-emerald-800' : 'text-slate-700' }} truncate transition-colors">{{ $title }}</div>
                                    <div class="kategori-subtitle text-[10px] {{ $active ? 'text-emerald-600 font-semibold' : 'text-slate-400 font-normal' }} truncate transition-colors">{{ $subtitle }}</div>
                                </div>
                                <div class="kategori-check {{ $active ? 'block' : 'hidden' }} text-emerald-600 shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Detail Cuti -->
                <div class="border border-slate-200 rounded-xl p-5 bg-slate-50/30">
                    <label for="keterangan_jenis" class="block text-[11px] text-slate-500 mb-2 font-medium">Rincian Jenis Cuti</label>
                    <select id="keterangan_jenis" name="keterangan_jenis" data-old="{{ old('keterangan_jenis') }}" class="w-full bg-white border border-slate-200 text-slate-700 text-[13px] font-medium rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-3.5 cursor-pointer mb-3 shadow-sm"></select>
                    <div class="flex items-center text-[11px] text-slate-500 font-medium">
                        <div class="w-4 h-4 rounded-full border border-emerald-500 flex items-center justify-center mr-2 text-emerald-500 shrink-0">
                            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <span id="keterangan-aturan">Mengurangi kuota cuti tahunan.</span>
                    </div>
                </div>

                <!-- Rentang Waktu -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-4">Rentang Waktu Cuti &amp; Durasi <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="tanggal_mulai" class="block text-[11px] text-slate-500 mb-2 font-medium">Tanggal Mulai Cuti</label>
                            <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" required class="w-full bg-white border border-slate-200 text-slate-700 text-sm rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-3.5 pl-4 transition-colors font-medium">
                        </div>
                        <div>
                            <label for="tanggal_selesai" class="block text-[11px] text-slate-500 mb-2 font-medium">Tanggal Selesai Cuti</label>
                            <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" required class="w-full bg-white border border-slate-200 text-slate-700 text-sm rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-3.5 pl-4 transition-colors font-medium">
                        </div>
                    </div>

                    <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-3.5 flex flex-col md:flex-row justify-between md:items-center gap-3">
                        <div class="flex items-center space-x-3">
                            <div class="bg-emerald-500 text-white p-2 rounded-lg">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <div class="text-[12px] font-bold text-emerald-800 mb-0.5">Total Durasi Pengajuan</div>
                                <div class="text-[10px] font-medium text-emerald-600" id="durasi-detail">Pilih tanggal mulai dan selesai cuti</div>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="text-[10px] font-bold text-emerald-700 bg-white border border-emerald-200 px-3 py-1.5 rounded-md shadow-sm">Sabtu &amp; Minggu Tidak Dihitung</div>
                            <div class="bg-[#0e5c2b] text-white text-[13px] font-bold px-4 py-2 rounded-lg shadow-sm" id="durasi-total">0 Hari Kerja</div>
                        </div>
                    </div>
                </div>

                <hr class="border-slate-100 my-2">

                <!-- Alasan -->
                <div>
                    <label for="alasan" class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-4">Alasan Cuti &amp; Catatan Serah Terima Tugas <span class="text-red-500">*</span></label>
                    <textarea id="alasan" name="alasan" maxlength="500" required placeholder="Contoh: Cuti untuk keperluan keluarga. Tugas harian sudah diserahterimakan kepada rekan satu tim." class="w-full bg-white border border-slate-200 text-slate-700 text-[13px] rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-4 transition-colors h-24 resize-none leading-relaxed">{{ old('alasan') }}</textarea>
                    <div class="text-right text-[10px] text-slate-400 mt-2 font-medium"><span id="alasan-count">0</span>/500 karakter</div>
                </div>

                <!-- Berkas -->
                <div>
                    <div class="flex justify-between items-center mb-4">
                        <label class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider">Berkas Pendukung / Surat Keterangan</label>
                        <span class="text-emerald-500 text-[10px] font-bold">Wajib untuk Cuti Menikah / Sakit</span>
                    </div>

                    <label for="lampiran" id="dropzone" class="border-2 border-dashed border-slate-200 rounded-xl p-8 flex flex-col items-center justify-center text-center bg-slate-50/50 hover:bg-slate-50 hover:border-emerald-300 transition-colors cursor-pointer">
                        <div class="bg-white p-3 rounded-full shadow-sm border border-slate-100 mb-3">
                            <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                        </div>
                        <p class="text-[12px] text-slate-600 font-medium mb-1" id="lampiran-text">Tarik dan letakkan berkas di sini, atau <span class="text-emerald-600 font-bold">Pilih Berkas</span></p>
                        <p class="text-[10px] text-slate-400">Format yang didukung: PDF, PNG, JPG (Maksimal 5 MB)</p>
                        <input type="file" id="lampiran" name="lampiran" accept=".pdf,.png,.jpg,.jpeg" class="hidden">
                    </label>
                </div>

                <!-- Tombol -->
                <div class="border-t border-slate-100 pt-6 flex flex-col md:flex-row items-center justify-end mt-8">
                    <div class="flex w-full md:w-auto space-x-3">
                        <button type="reset" id="btn-reset" class="flex-1 md:flex-none px-6 py-3.5 text-[13px] font-bold text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors">Batal</button>
                        <button type="submit" class="flex-1 md:flex-none px-8 py-3.5 text-[13px] font-bold text-white bg-[#0e5c2b] rounded-xl hover:bg-[#0a4520] transition-colors shadow-lg shadow-green-900/20 flex items-center justify-center space-x-2">
                            <span>Kirim Pengajuan Cuti</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Kanan: Pelacakan & Informasi -->
        <div class="space-y-6">

            <!-- Pelacakan Pengajuan -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6">
                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wide">Pengajuan Terbaru</h3>
                    <span class="text-[10px] font-bold px-2.5 py-1 rounded-full border {{ $activeRequest ? $statusStyle['menunggu'] : 'bg-slate-100 text-slate-500 border-slate-200' }}">
                        {{ $activeRequest ? 'Menunggu Persetujuan' : 'Tidak Ada' }}
                    </span>
                </div>

                @if ($activeRequest)
                    <div class="border border-slate-200 rounded-xl p-4 bg-slate-50/50 space-y-3">
                        <div class="flex justify-between items-start">
                            <div>
                                <div class="text-[10px] font-mono text-slate-400">{{ $activeRequest->kode_pengajuan }}</div>
                                <div class="text-[13px] font-bold text-slate-800">{{ $activeRequest->employee->full_name ?? '-' }}</div>
                                <div class="text-[10px] text-slate-500">{{ $activeRequest->jenis_label }} • {{ $activeRequest->jumlah_hari }} hari kerja</div>
                            </div>
                        </div>
                        <div class="text-[11px] text-slate-600 font-medium">
                            {{ $activeRequest->tanggal_mulai->translatedFormat('d M Y') }} – {{ $activeRequest->tanggal_selesai->translatedFormat('d M Y') }}
                        </div>
                        <div class="flex space-x-2 pt-1">
                            <form action="{{ route('cuti.approve', $activeRequest) }}" method="POST" class="flex-1">
                                @csrf @method('PATCH')
                                <button class="w-full bg-[#0e5c2b] hover:bg-[#0a4520] text-white text-[10px] font-bold py-2 rounded-lg transition-colors">Setujui</button>
                            </form>
                            <form action="{{ route('cuti.reject', $activeRequest) }}" method="POST" class="flex-1" onsubmit="return confirm('Tolak pengajuan cuti ini?')">
                                @csrf @method('PATCH')
                                <button class="w-full bg-white border border-rose-200 text-rose-600 hover:bg-rose-50 text-[10px] font-bold py-2 rounded-lg transition-colors">Tolak</button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center py-10 text-center border border-dashed border-slate-200 rounded-xl bg-slate-50/50">
                        <div class="bg-white shadow-sm p-4 rounded-full mb-4">
                            <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <h4 class="text-[12px] font-bold text-slate-700 mb-1.5">Tidak Ada Pengajuan Aktif</h4>
                        <p class="text-[10px] text-slate-500 max-w-[200px] leading-relaxed">Belum ada pengajuan cuti yang sedang menunggu persetujuan.</p>
                    </div>
                @endif
            </div>

            <!-- Riwayat Pengajuan -->
            <div id="riwayat-pengajuan" class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wide">Riwayat Pengajuan</h3>
                    <span class="bg-slate-100 text-slate-600 text-[10px] font-bold px-2 py-0.5 rounded">{{ $counts['semua'] }} Catatan</span>
                </div>

                <div class="flex space-x-1 mb-4 bg-slate-50 p-1 rounded-lg" id="filter-riwayat">
                    <button type="button" data-filter="semua" class="filter-btn flex-1 bg-white shadow-sm text-[9px] font-bold text-slate-800 py-1.5 rounded">Semua ({{ $counts['semua'] }})</button>
                    <button type="button" data-filter="disetujui" class="filter-btn flex-1 text-[9px] font-semibold text-slate-500 hover:bg-slate-200 py-1.5 rounded">Disetujui ({{ $counts['disetujui'] }})</button>
                    <button type="button" data-filter="menunggu" class="filter-btn flex-1 text-[9px] font-semibold text-slate-500 hover:bg-slate-200 py-1.5 rounded">Menunggu ({{ $counts['menunggu'] }})</button>
                    <button type="button" data-filter="ditolak" class="filter-btn flex-1 text-[9px] font-semibold text-slate-500 hover:bg-slate-200 py-1.5 rounded">Ditolak ({{ $counts['ditolak'] }})</button>
                </div>

                @if ($requests->isEmpty())
                    <div class="flex flex-col items-center justify-center py-6 text-center border border-dashed border-slate-200 rounded-xl bg-slate-50/50">
                        <h4 class="text-[11px] font-bold text-slate-700 mb-1">Belum Ada Riwayat</h4>
                        <p class="text-[9px] text-slate-500">Belum ada pengajuan cuti atau izin yang tercatat.</p>
                    </div>
                @else
                    <div class="max-h-[360px] overflow-y-auto -mx-2 px-2">
                        <table class="w-full text-[10px]">
                            <thead>
                                <tr class="text-slate-400 uppercase tracking-wider text-[9px] border-b border-slate-100">
                                    <th class="text-left py-2 font-bold">Pegawai</th>
                                    <th class="text-left py-2 font-bold">Tanggal</th>
                                    <th class="text-right py-2 font-bold">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($requests as $item)
                                    <tr class="riwayat-row" data-status="{{ $item->status }}">
                                        <td class="py-2.5 pr-2 align-top">
                                            <div class="font-bold text-slate-800">{{ $item->employee->full_name ?? '-' }}</div>
                                            <div class="text-slate-400">{{ $item->jenis_label }} • {{ $item->jumlah_hari }} hari</div>
                                            @if ($item->lampiran)
                                                <a href="{{ asset('storage/' . $item->lampiran) }}" target="_blank" class="text-emerald-600 font-semibold hover:underline">Lihat berkas</a>
                                            @endif
                                        </td>
                                        <td class="py-2.5 pr-2 align-top text-slate-600 whitespace-nowrap">
                                            {{ $item->tanggal_mulai->format('d/m/Y') }}<br>
                                            <span class="text-slate-400">s.d. {{ $item->tanggal_selesai->format('d/m/Y') }}</span>
                                        </td>
                                        <td class="py-2.5 align-top text-right">
                                            <span class="inline-block border font-bold px-2 py-0.5 rounded-full {{ $statusStyle[$item->status] ?? '' }}">{{ $item->status_label }}</span>
                                            @if ($item->status === 'menunggu')
                                                <div class="flex justify-end space-x-1 mt-1.5">
                                                    <form action="{{ route('cuti.approve', $item) }}" method="POST">
                                                        @csrf @method('PATCH')
                                                        <button title="Setujui" class="p-1 text-emerald-600 hover:bg-emerald-50 rounded"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg></button>
                                                    </form>
                                                    <form action="{{ route('cuti.reject', $item) }}" method="POST" onsubmit="return confirm('Tolak pengajuan cuti ini?')">
                                                        @csrf @method('PATCH')
                                                        <button title="Tolak" class="p-1 text-rose-500 hover:bg-rose-50 rounded"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg></button>
                                                    </form>
                                                    <form action="{{ route('cuti.destroy', $item) }}" method="POST" onsubmit="return confirm('Batalkan dan hapus pengajuan ini?')">
                                                        @csrf @method('DELETE')
                                                        <button title="Batalkan" class="p-1 text-slate-400 hover:bg-slate-100 rounded"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button>
                                                    </form>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <p id="riwayat-kosong" class="hidden text-center text-[10px] text-slate-400 py-6">Tidak ada pengajuan dengan status ini.</p>
                    </div>
                @endif
            </div>

            <!-- Jadwal Cuti Rekan -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
                <div class="flex justify-between items-center mb-3">
                    <h3 class="text-[11px] font-bold text-slate-800 flex items-center">
                        <svg class="w-3.5 h-3.5 mr-1.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        Jadwal Cuti Rekan Kerja
                    </h3>
                    <span class="text-[9px] text-slate-400 font-mono">30 hari ke depan</span>
                </div>
                <p class="text-[9px] text-slate-500 mb-4 leading-tight">Pastikan jadwal cuti Anda tidak bersamaan dengan rekan satu divisi.</p>

                <div class="space-y-3">
                    @forelse ($upcomingLeaves as $leave)
                        <div class="flex justify-between items-center text-[10px]">
                            <div class="flex items-center space-x-2">
                                <div class="w-1.5 h-1.5 rounded-full bg-rose-500"></div>
                                <span class="font-bold text-slate-800">{{ $leave->employee->full_name ?? '-' }}</span>
                                <span class="text-slate-400">({{ $leave->employee->department ?? '-' }})</span>
                            </div>
                            <span class="bg-rose-50 text-rose-600 font-bold px-1.5 py-0.5 rounded whitespace-nowrap">{{ $leave->tanggal_mulai->format('d/m') }} – {{ $leave->tanggal_selesai->format('d/m') }}</span>
                        </div>
                    @empty
                        <p class="text-[10px] text-slate-400 text-center py-2">Tidak ada rekan kerja yang dijadwalkan cuti.</p>
                    @endforelse
                </div>
            </div>

            <div id="aturan-pengajuan" class="bg-emerald-50/50 border border-emerald-100 rounded-xl p-4 flex items-start space-x-2">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <div>
                    <h4 class="text-[10px] font-bold text-emerald-800 mb-1">Aturan Pengajuan</h4>
                    <ul class="text-[9px] text-emerald-700/80 leading-relaxed list-disc pl-3 space-y-0.5">
                        <li>Cuti tahunan disarankan diajukan paling lambat 3 hari sebelum tanggal cuti.</li>
                        <li>Hak cuti tahunan adalah 12 hari kerja per tahun.</li>
                        <li>Cuti menikah dan izin sakit wajib melampirkan surat keterangan.</li>
                        <li>Sabtu dan Minggu tidak dihitung sebagai hari cuti.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const rincian = {
        tahunan: { aturan: 'Mengurangi kuota cuti tahunan.', opsi: ['Cuti Tahunan Reguler', 'Cuti Keperluan Pribadi', 'Cuti Bersama'] },
        menikah: { aturan: 'Khusus menikah, tidak memotong kuota cuti.', opsi: ['Pernikahan Karyawan (3 Hari)', 'Pernikahan Anak (2 Hari)'] },
        sakit: { aturan: 'Wajib sertakan surat dokter jika sakit.', opsi: ['Sakit Rawat Jalan', 'Sakit Rawat Inap', 'Pemulihan Operasi'] },
        lainnya: { aturan: 'Izin untuk keperluan keluarga atau mendesak.', opsi: ['Istri Melahirkan (2 Hari)', 'Keluarga Meninggal (2 Hari)', 'Khitanan Anak (2 Hari)', 'Keperluan Mendesak Lainnya'] },
    };

    const cards = document.querySelectorAll('.kategori-card');
    const selectRincian = document.getElementById('keterangan_jenis');
    const aturanText = document.getElementById('keterangan-aturan');

    function renderRincian(jenis, selected) {
        selectRincian.innerHTML = '';
        rincian[jenis].opsi.forEach(o => {
            const opt = new Option(o, o, false, o === selected);
            selectRincian.add(opt);
        });
        aturanText.textContent = rincian[jenis].aturan;
    }

    function setActive(card) {
        cards.forEach(c => {
            c.className = 'kategori-card border border-slate-200 hover:border-slate-300 bg-white rounded-xl p-3 flex items-center space-x-3 cursor-pointer transition-all relative';
            const iconWrap = c.querySelector('.kategori-icon-wrap');
            if (iconWrap) iconWrap.className = 'w-8 h-8 rounded-lg bg-slate-50 text-slate-400 flex items-center justify-center shrink-0 transition-colors kategori-icon-wrap';
            c.querySelector('.kategori-check').classList.replace('block', 'hidden');
            c.querySelector('.kategori-title').className = 'kategori-title text-xs font-bold text-slate-700 truncate transition-colors';
            const s = c.querySelector('.kategori-subtitle');
            s.className = 'kategori-subtitle text-[10px] text-slate-400 font-normal truncate transition-colors';
        });
        card.className = 'kategori-card border-[1.5px] border-emerald-500 bg-emerald-50/20 shadow-sm shadow-emerald-100/50 rounded-xl p-3 flex items-center space-x-3 cursor-pointer transition-all relative';
        const activeIconWrap = card.querySelector('.kategori-icon-wrap');
        if (activeIconWrap) activeIconWrap.className = 'w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0 transition-colors kategori-icon-wrap';
        card.querySelector('.kategori-check').classList.replace('hidden', 'block');
        card.querySelector('.kategori-title').className = 'kategori-title text-xs font-bold text-emerald-800 truncate transition-colors';
        const s = card.querySelector('.kategori-subtitle');
        s.className = 'kategori-subtitle text-[10px] text-emerald-600 font-semibold truncate transition-colors';
        const radio = card.querySelector('input[type="radio"]');
        radio.checked = true;
        renderRincian(radio.value);
    }

    cards.forEach(card => card.addEventListener('click', () => setActive(card)));
    const checked = document.querySelector('input[name="jenis_cuti"]:checked');
    renderRincian(checked ? checked.value : 'tahunan', selectRincian.dataset.old);

    // Hitung durasi hari kerja
    const mulai = document.getElementById('tanggal_mulai');
    const selesai = document.getElementById('tanggal_selesai');
    const durasiTotal = document.getElementById('durasi-total');
    const durasiDetail = document.getElementById('durasi-detail');
    const hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    function hitungDurasi() {
        selesai.min = mulai.value;
        if (!mulai.value || !selesai.value) return;
        const start = new Date(mulai.value + 'T00:00:00');
        const end = new Date(selesai.value + 'T00:00:00');
        if (end < start) {
            durasiTotal.textContent = '0 Hari Kerja';
            durasiDetail.textContent = 'Tanggal selesai tidak boleh sebelum tanggal mulai';
            return;
        }
        const list = [];
        for (let d = new Date(start); d <= end; d.setDate(d.getDate() + 1)) {
            if (d.getDay() !== 0 && d.getDay() !== 6) list.push(`${hari[d.getDay()]} (${d.getDate()} ${bulan[d.getMonth()]})`);
        }
        durasiTotal.textContent = `${list.length} Hari Kerja`;
        durasiDetail.textContent = list.length
            ? (list.length > 4 ? `${list.slice(0, 3).join(', ')}, … ${list[list.length - 1]}` : list.join(', '))
            : 'Tidak ada hari kerja pada rentang ini';
    }
    mulai.addEventListener('change', hitungDurasi);
    selesai.addEventListener('change', hitungDurasi);
    hitungDurasi();

    // Penghitung karakter alasan
    const alasan = document.getElementById('alasan');
    const count = document.getElementById('alasan-count');
    const updateCount = () => count.textContent = alasan.value.length;
    alasan.addEventListener('input', updateCount);
    updateCount();

    // Unggah berkas (klik / tarik & letakkan)
    const dropzone = document.getElementById('dropzone');
    const fileInput = document.getElementById('lampiran');
    const fileText = document.getElementById('lampiran-text');
    const defaultFileText = fileText.innerHTML;
    const showFile = () => {
        fileText.innerHTML = fileInput.files.length
            ? `<span class="text-emerald-700 font-bold">${fileInput.files[0].name}</span> siap diunggah`
            : defaultFileText;
    };
    fileInput.addEventListener('change', showFile);
    ['dragover', 'dragenter'].forEach(e => dropzone.addEventListener(e, ev => { ev.preventDefault(); dropzone.classList.add('border-emerald-400', 'bg-emerald-50'); }));
    ['dragleave', 'drop'].forEach(e => dropzone.addEventListener(e, () => dropzone.classList.remove('border-emerald-400', 'bg-emerald-50')));
    dropzone.addEventListener('drop', ev => {
        ev.preventDefault();
        if (ev.dataTransfer.files.length) { fileInput.files = ev.dataTransfer.files; showFile(); }
    });

    // Sisa cuti sesuai pegawai yang dipilih
    const pegawai = document.getElementById('employee_id');
    const sisaValue = document.getElementById('sisa-cuti-value');
    const updateSisa = () => {
        const opt = pegawai.selectedOptions[0];
        sisaValue.textContent = opt && opt.dataset.sisa !== undefined ? `${opt.dataset.sisa} Hari Tersedia` : 'Pilih Pegawai';
    };
    pegawai.addEventListener('change', updateSisa);
    updateSisa();

    // Tombol batal
    document.getElementById('btn-reset').addEventListener('click', () => {
        setTimeout(() => {
            setActive(document.querySelector('input[name="jenis_cuti"][value="tahunan"]').closest('.kategori-card'));
            durasiTotal.textContent = '0 Hari Kerja';
            durasiDetail.textContent = 'Pilih tanggal mulai dan selesai cuti';
            updateCount(); showFile(); updateSisa();
        });
    });

    // Filter riwayat
    const rows = document.querySelectorAll('.riwayat-row');
    const empty = document.getElementById('riwayat-kosong');
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.filter-btn').forEach(b => b.className = 'filter-btn flex-1 text-[9px] font-semibold text-slate-500 hover:bg-slate-200 py-1.5 rounded');
            btn.className = 'filter-btn flex-1 bg-white shadow-sm text-[9px] font-bold text-slate-800 py-1.5 rounded';
            let visible = 0;
            rows.forEach(r => {
                const show = btn.dataset.filter === 'semua' || r.dataset.status === btn.dataset.filter;
                r.classList.toggle('hidden', !show);
                if (show) visible++;
            });
            if (empty) empty.classList.toggle('hidden', visible > 0);
        });
    });
});
</script>
@endpush
