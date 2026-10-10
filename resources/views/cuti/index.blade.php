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
        <div class="banner-circle-pulse absolute -top-32 -right-20 w-[500px] h-[500px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute top-4 right-20 w-64 h-64 rounded-full border-[12px] border-white/5 pointer-events-none"></div>
        <div class="banner-circle-pulse absolute -bottom-48 left-1/4 w-[480px] h-[480px] rounded-full bg-black/5 pointer-events-none" style="animation-delay:3.5s"></div>

        <!-- Top Badge -->
        <div class="relative z-10 mb-5">
            <span class="bg-black/20 text-emerald-50 px-4 py-1.5 rounded-full text-[11px] font-semibold tracking-wide">
                Tahun Operasional 2025 &bull; Periode Semester 1
            </span>
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-8 w-full">
            <div class="w-full lg:w-auto flex-1 pr-0 lg:pr-8">
                <h1 class="text-3xl lg:text-[32px] font-extrabold text-white mb-3 tracking-tight leading-tight">Pengajuan Cuti & Dispensasi</h1>
                <div class="text-emerald-50/90 text-[14px] font-normal leading-relaxed max-w-xl mb-7">
                    Ajukan cuti tahunan, izin sakit, dan dispensasi kerja dengan mudah.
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

        document.addEventListener('DOMContentLoaded', function() {
            const filterBtns = document.querySelectorAll('.filter-btn');
            const rows = document.querySelectorAll('.riwayat-row');
            const emptyMsg = document.getElementById('riwayat-kosong');

            filterBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const status = btn.getAttribute('data-filter');
                    
                    // Reset styling
                    filterBtns.forEach(b => {
                        b.classList.remove('bg-white', 'shadow-sm', 'text-emerald-700', 'border', 'border-slate-100');
                        b.classList.add('text-slate-500');
                    });
                    
                    // Active styling
                    btn.classList.add('bg-white', 'shadow-sm', 'text-emerald-700', 'border', 'border-slate-100');
                    btn.classList.remove('text-slate-500');

                    let visibleCount = 0;
                    rows.forEach(row => {
                        if (status === 'semua' || row.getAttribute('data-status') === status) {
                            row.style.display = 'flex';
                            visibleCount++;
                        } else {
                            row.style.display = 'none';
                        }
                    });

                    if(emptyMsg) emptyMsg.style.display = visibleCount === 0 ? 'block' : 'none';
                });
            });
        });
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
                    <select id="keterangan_jenis" name="keterangan_jenis" data-old="{{ old('keterangan_jenis') }}" class="w-full bg-white border border-slate-200 text-slate-700 text-[13px] font-medium rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-3.5 cursor-pointer mb-3 shadow-sm">
                        <option value="">— Pilih Rincian Cuti —</option>
                        <option value="Tahunan" @selected(old('keterangan_jenis') == 'Tahunan')>Cuti Tahunan</option>
                        <option value="Sakit" @selected(old('keterangan_jenis') == 'Sakit')>Izin Sakit</option>
                        <option value="Menikah" @selected(old('keterangan_jenis') == 'Menikah')>Cuti Menikah</option>
                        <option value="Melahirkan" @selected(old('keterangan_jenis') == 'Melahirkan')>Cuti Melahirkan</option>
                        <option value="Urusan Keluarga" @selected(old('keterangan_jenis') == 'Urusan Keluarga')>Urusan Keluarga (Penting/Mendesak)</option>
                        <option value="Lainnya" @selected(old('keterangan_jenis') == 'Lainnya')>Lainnya (Tuliskan di alasan)</option>
                    </select>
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
                    <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wide">Status Pengajuan Terkini</h3>
                    <span class="text-[10px] font-bold px-3 py-1 rounded-full {{ $activeRequest ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-500' }}">
                        {{ $activeRequest ? 'Menunggu Persetujuan' : 'Tidak Ada' }}
                    </span>
                </div>

                @if ($activeRequest)
                    <div class="border border-slate-200 rounded-xl p-4 mb-6">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h4 class="text-sm font-bold text-slate-800 mb-1">{{ $activeRequest->jenis_label }}</h4>
                                <div class="flex items-center text-[11px] text-slate-500">
                                    <svg class="w-3.5 h-3.5 mr-1.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <span>{{ $activeRequest->tanggal_mulai->translatedFormat('d M Y') }} – {{ $activeRequest->tanggal_selesai->translatedFormat('d M Y') }}</span>
                                </div>
                            </div>
                            <span class="bg-emerald-100 text-emerald-700 text-[10px] font-bold px-2 py-1 rounded-md">{{ $activeRequest->jumlah_hari }} Hari</span>
                        </div>
                        <div class="flex justify-between items-center text-[10px] text-slate-500 mt-4 pt-3 border-t border-slate-100">
                            <span>Tiket: <strong class="text-slate-700">{{ $activeRequest->kode_pengajuan }}</strong></span>
                            <span>Diajukan: {{ $activeRequest->created_at->translatedFormat('d M Y, H:i') }}</span>
                        </div>
                    </div>

<style>
@keyframes hourglass-spin {
    0% { transform: rotate(0deg); }
    10% { transform: rotate(180deg); }
    50% { transform: rotate(180deg); }
    60% { transform: rotate(360deg); }
    100% { transform: rotate(360deg); }
}
.hourglass-animated {
    animation: hourglass-spin 4s ease-in-out infinite;
}
@keyframes pulse-ring {
    0% { transform: scale(0.8); opacity: 0.8; }
    100% { transform: scale(1.6); opacity: 0; }
}
.pulse-animated {
    animation: pulse-ring 1.5s cubic-bezier(0.215, 0.61, 0.355, 1) infinite;
    transform-origin: center;
}
</style>
<h4 class="text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-5">Alur Persetujuan Bertingkat</h4>
                    
                    <div class="mb-5">
                        <!-- Step 1 -->
                        <div class="flex items-start gap-4 relative" style="padding-bottom: 32px;">
                            <!-- Garis penghubung -->
                            <div class="absolute" style="left: 13px; top: 32px; bottom: 0px; width: 2px; background-color: #cbd5e1; z-index: 0;"></div>

                            <div class="w-7 h-7 rounded-full bg-emerald-500 flex items-center justify-center shrink-0 border-[3px] border-white shadow-sm mt-1 relative z-10">
                                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div class="flex-1 bg-white border border-slate-100 rounded-xl p-4 shadow-sm relative z-10">
                                <div class="flex justify-between items-center mb-2">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-5 h-5 rounded-full overflow-hidden shrink-0"><img src="https://ui-avatars.com/api/?name={{ urlencode(explode(' ', $activeRequest->employee->full_name ?? '-')[0]) }}&background=1e293b&color=fff" class="w-full h-full object-cover"></div>
                                        <h5 class="text-xs font-bold text-slate-800">Pengajuan Dibuat</h5>
                                    </div>
                                    <span class="text-[9px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">Selesai</span>
                                </div>
                                <p class="text-[11px] text-slate-500 mb-2">Tiket cuti berhasil dibuat oleh {{ explode(' ', $activeRequest->employee->full_name ?? '-')[0] }}.</p>
                                <div class="text-[9px] text-slate-400 font-medium">{{ $activeRequest->created_at->translatedFormat('d M Y • H:i') }} WIB</div>
                            </div>
                        </div>

                        <!-- Step 2 -->
                        <div class="flex items-start gap-4 relative" style="padding-bottom: 32px;">
                            <!-- Garis penghubung -->
                            <div class="absolute" style="left: 13px; top: 32px; bottom: 0px; width: 2px; background-color: #cbd5e1; z-index: 0;"></div>

                            <div class="relative w-7 h-7 shrink-0 mt-1 z-10">
                                <div class="absolute inset-0 rounded-full bg-amber-400 pulse-animated opacity-75"></div>
                                <div class="relative w-7 h-7 rounded-full bg-amber-500 flex items-center justify-center border-[3px] border-white shadow-sm">
                                    <svg class="w-3 h-3 text-white hourglass-animated"  fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2a1 1 0 011 1v4.586l1.707 1.707A1 1 0 0114 10v4.586a1 1 0 01-1.707.707L11 13.414V10a1 1 0 01.293-.707L13 7.586V4a1 1 0 01-1-1z" />
                                        <path fill-rule="evenodd" d="M6 3a2 2 0 00-2 2v2.586a2 2 0 00.586 1.414l3.414 3.414-3.414 3.414A2 2 0 004 17.414V20a2 2 0 002 2h12a2 2 0 002-2v-2.586a2 2 0 00-.586-1.414l-3.414-3.414 3.414-3.414A2 2 0 0020 7.586V5a2 2 0 00-2-2H6zm2 4a1 1 0 112 0v2H8V7zm4 0a1 1 0 112 0v2h-2V7z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1 bg-amber-50 border border-amber-200 rounded-xl p-4 shadow-sm relative z-10">
                                <div class="flex justify-between items-center mb-2">
                                    <h5 class="text-xs font-bold text-slate-800">Review Admin / HRD</h5>
                                    <span class="text-[9px] font-bold text-amber-700 bg-amber-200/50 px-2 py-0.5 rounded-full">Sedang Ditinjau</span>
                                </div>
                                <p class="text-[11px] text-slate-500 mb-2">Menunggu persetujuan dari pihak yang berwenang.</p>
                                <div class="text-[10px] text-amber-600 font-bold">Estimasi: Maksimal 1x24 Jam</div>
                            </div>
                        </div>

                        <!-- Step 3 -->
                        <div class="flex items-start gap-4 relative">
                            <div class="w-7 h-7 rounded-full bg-slate-200 flex items-center justify-center shrink-0 border-[3px] border-white mt-1 shadow-sm relative z-10">
                                <svg class="w-3 h-3 text-slate-500" fill="currentColor" viewBox="0 0 24 24"><circle cx="7" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="17" cy="12" r="1.5"/></svg>
                            </div>
                            <div class="flex-1 bg-slate-50 border border-slate-100 rounded-xl p-4 shadow-sm relative z-10">
                                <div class="flex justify-between items-center mb-2">
                                    <h5 class="text-xs font-bold text-slate-500">Pengesahan Final</h5>
                                    <span class="text-[9px] font-medium text-slate-400">Menunggu Step 2</span>
                                </div>
                                <p class="text-[11px] text-slate-400">Sistem akan menerbitkan status akhir (Disetujui/Ditolak).</p>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center py-8 text-center border border-dashed border-slate-200 rounded-xl bg-slate-50">
                        <div class="text-slate-300 mb-2">
                            <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <h4 class="text-xs font-bold text-slate-700 mb-1">Tidak Ada Pengajuan</h4>
                        <p class="text-[10px] text-slate-500">Belum ada cuti yang sedang diproses.</p>
                    </div>
                @endif
            </div>

            <!-- Riwayat Pengajuan -->
            <div id="riwayat-pengajuan" class="bg-white border border-slate-200 rounded-3xl shadow-sm p-7">
                <div class="flex justify-between items-start mb-5">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-800">Riwayat Pengajuan</h3>
                        <p class="text-[11px] text-slate-500 mt-0.5">Daftar permohonan tahun {{ date('Y') }}</p>
                    </div>
                    <span class="bg-slate-100 text-slate-600 text-[10px] font-bold px-3 py-1.5 rounded-lg">{{ $counts['semua'] }} Catatan</span>
                </div>

                <div class="flex space-x-1 mb-6 bg-slate-50/80 p-1.5 rounded-xl border border-slate-100" id="filter-riwayat">
                    <button type="button" data-filter="semua" class="filter-btn flex-1 bg-white shadow-sm text-[11px] font-bold text-emerald-700 py-2.5 rounded-lg border border-slate-100">Semua ({{ $counts['semua'] }})</button>
                    <button type="button" data-filter="disetujui" class="filter-btn flex-1 text-[11px] font-semibold text-slate-500 hover:text-slate-700 hover:bg-slate-200/50 py-2.5 rounded-lg transition-colors">Disetujui</button>
                    <button type="button" data-filter="menunggu" class="filter-btn flex-1 text-[11px] font-semibold text-slate-500 hover:text-slate-700 hover:bg-slate-200/50 py-2.5 rounded-lg transition-colors">Menunggu</button>
                    <button type="button" data-filter="ditolak" class="filter-btn flex-1 text-[11px] font-semibold text-slate-500 hover:text-slate-700 hover:bg-slate-200/50 py-2.5 rounded-lg transition-colors">Ditolak</button>
                </div>

                @if ($requests->isEmpty())
                    <div class="flex flex-col items-center justify-center py-10 text-center border-2 border-dashed border-slate-200 rounded-2xl bg-slate-50/50">
                        <h4 class="text-xs font-bold text-slate-700 mb-1">Belum Ada Riwayat</h4>
                        <p class="text-[10px] text-slate-500">Belum ada pengajuan cuti atau izin yang tercatat.</p>
                    </div>
                @else
                    <div class="max-h-[480px] overflow-y-auto -mx-2 px-2 pb-2 space-y-3">
                        @foreach ($requests as $item)
                            @php
                                $statusColor = match($item->status) {
                                    'disetujui' => 'bg-emerald-500',
                                    'ditolak' => 'bg-rose-500',
                                    default => 'bg-amber-400'
                                };
                                $statusBg = match($item->status) {
                                    'disetujui' => 'bg-emerald-50 border-emerald-200 text-emerald-700',
                                    'ditolak' => 'bg-rose-50 border-rose-200 text-rose-700',
                                    default => 'bg-amber-50 border-amber-200 text-amber-700'
                                };
                            @endphp
                            <div class="riwayat-row border border-slate-100 rounded-2xl p-3.5 flex flex-row items-center justify-between relative bg-white shadow-sm hover:shadow-md transition-all group overflow-hidden" data-status="{{ $item->status }}">
                                <!-- Side border -->
                                @if($item->status === 'disetujui')
                                    <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-emerald-500"></div>
                                @elseif($item->status === 'ditolak')
                                    <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-rose-500"></div>
                                @else
                                    <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-amber-400"></div>
                                @endif

                                <div class="pl-2.5 flex-1 min-w-0 pr-2">
                                    <h4 class="text-[12px] font-bold text-slate-800 leading-snug line-clamp-2" title="{{ $item->jenis_label }}{{ $item->keterangan_jenis ? ' - '.$item->keterangan_jenis : '' }}">{{ $item->jenis_label }}{{ $item->keterangan_jenis ? ' - '.$item->keterangan_jenis : '' }}</h4>
                                    <div class="text-[10px] text-slate-500 mt-1 flex items-center flex-wrap gap-1">
                                        <span class="truncate">{{ $item->tanggal_mulai->format('d M y') }}</span>
                                        @if($item->alasan)
                                            <span class="text-slate-300">&bull;</span>
                                            <span class="truncate">{{ Str::limit($item->alasan, 20) }}</span>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="flex items-center space-x-2 shrink-0">
                                    <!-- "1 Hari" block -->
                                    @php
                                        $isTahunan = $item->jenis_cuti === 'tahunan';
                                    @endphp
                                    <div class="{{ $isTahunan ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700' }} px-2 py-1 rounded-xl text-center leading-tight min-w-[38px]">
                                        <div class="font-black text-[12px]">{{ $item->jumlah_hari }}</div>
                                        <div class="text-[9px] font-bold capitalize">Hari</div>
                                    </div>
                                    
                                    @if ($item->lampiran)
                                    <a href="{{ asset('storage/' . $item->lampiran) }}" target="_blank" class="p-1.5 border border-slate-200 rounded-lg text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 hover:border-emerald-200 transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                    </a>
                                    @endif
                                    
                                    <!-- Status pill -->
                                    <div class="border {{ $item->status === 'disetujui' ? 'bg-emerald-50 border-emerald-200 text-emerald-700' : ($item->status === 'ditolak' ? 'bg-rose-50 border-rose-200 text-rose-700' : 'bg-amber-50 border-amber-200 text-amber-700') }} font-bold px-2 py-1 rounded-full text-[10px] flex items-center space-x-1 justify-center">
                                        @if($item->status === 'disetujui')
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                        @elseif($item->status === 'ditolak')
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        @else
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        @endif
                                        <span>{{ ucfirst($item->status) }}</span>
                                    </div>
                                    
                                    <!-- Action buttons if pending -->
                                    @if($item->status === 'menunggu')
                                        <form action="{{ route('cuti.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Batalkan pengajuan ini?')">
                                            @csrf @method('DELETE')
                                            <button title="Batalkan" class="p-1 text-slate-300 hover:text-rose-500 rounded transition-colors">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                        <p id="riwayat-kosong" class="hidden text-center text-[10px] text-slate-400 py-6">Tidak ada pengajuan dengan status ini.</p>
                    </div>

                    <button class="w-full mt-4 bg-slate-50 hover:bg-slate-100 text-slate-600 font-bold text-[11px] py-3 rounded-xl transition-colors">
                        Lihat Seluruh Arsip (2024 & 2025)
                    </button>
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


@endsection