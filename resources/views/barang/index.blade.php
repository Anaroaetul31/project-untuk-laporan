@extends('layouts.app')

@section('title', 'Data Barang (Master) - Stoknesia')

@section('styles')
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Select2 Modern Tailwind Styling - FiberTrust Theme */
    .select2-container {
        width: 100% !important;
    }
    .select2-container--default .select2-selection--single {
        background-color: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 0.75rem !important;
        height: 42px !important;
        display: flex;
        align-items: center;
        padding-left: 0.75rem !important;
        padding-right: 2.25rem !important;
        position: relative !important;
        transition: all 0.2s ease;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #1e293b !important;
        font-size: 0.75rem !important;
        font-weight: 600;
        line-height: 40px !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
        display: flex !important;
        align-items: center !important;
        width: 100% !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #94a3b8 !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__clear {
        position: absolute !important;
        right: 26px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        margin: 0 !important;
        float: none !important;
        z-index: 2 !important;
        color: #94a3b8 !important;
        font-size: 0.875rem !important;
        line-height: 1 !important;
        cursor: pointer;
    }
    .select2-container--default .select2-selection--single .select2-selection__clear:hover {
        color: #479849 !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 40px !important;
        right: 10px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow b {
        border-color: #64748b transparent transparent transparent !important;
    }
    .select2-container--default.select2-container--open .select2-selection--single .select2-selection__arrow b {
        border-color: transparent transparent #64748b transparent !important;
    }
    .select2-container--default.select2-container--focus .select2-selection--single,
    .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #479849 !important;
        box-shadow: 0 0 0 4px rgba(71, 152, 73, 0.15) !important;
        outline: none !important;
    }
    .select2-dropdown {
        border: 1px solid #e2e8f0 !important;
        border-radius: 0.75rem !important;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.15) !important;
        overflow: hidden !important;
        font-size: 0.75rem !important;
        z-index: 99999 !important;
        padding: 4px !important;
        background: #ffffff !important;
    }
    .select2-results__options {
        max-height: 220px !important;
        overflow-y: auto !important;
        padding: 4px !important;
    }
    .select2-results__option {
        padding: 8px 12px !important;
        font-size: 0.75rem !important;
        font-weight: 600 !important;
        border-radius: 0.5rem !important;
        margin-bottom: 2px !important;
        color: #0f172a !important;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #479849 !important;
        color: #ffffff !important;
    }
    .select2-container--default .select2-results__option[aria-selected="true"] {
        background-color: #f0fdf4 !important;
        color: #306732 !important;
        font-weight: 700 !important;
    }
    .select2-search--dropdown {
        padding: 6px !important;
    }
    .select2-search__field {
        border: 1px solid #cbd5e1 !important;
        border-radius: 0.5rem !important;
        padding: 6px 10px !important;
        font-size: 0.75rem !important;
        outline: none !important;
        color: #0f172a !important;
        background-color: #ffffff !important;
    }
    .select2-search__field:focus {
        border-color: #479849 !important;
        box-shadow: 0 0 0 2px rgba(71, 152, 73, 0.15) !important;
    }
</style>
@endsection

@section('content')
<!-- Page Header Component -->
<x-page-header 
    title="Master Data Barang" 
    subtitle="Katalog identitas resmi barang dan jenis satuan produk universal.">
    <x-slot:actions>
        @can('kelola_barang')
        <button type="button" data-bs-toggle="modal" data-bs-target="#modalTambahBarang" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5 flex items-center gap-2 cursor-pointer">
            <i class="fa-solid fa-plus text-xs"></i> Tambah Barang Baru
        </button>
        @endcan
    </x-slot:actions>
</x-page-header>

@php
    $totalBarangCount = (is_object($barang) && method_exists($barang, 'total')) ? $barang->total() : count($barang ?? []);
    $totalGudangTerhubung = \App\Models\Gudang::count();
    $totalStokSeluruhGudang = \App\Models\GudangBarang::sum('stok');

    // Calculate exact unallocated stock (Belum Masuk Gudang) from received invoices
    $totalStokBelumMasukGudang = 0;
    $barangBelumMasukGudangCount = 0;
    foreach (\App\Models\Barang::all() as $itemB) {
        $totalDiterimaFaktur = \App\Models\DetailFakturPemasok::where('barang_id', $itemB->id)->sum('jumlah');
        $totalStokGudang = \App\Models\GudangBarang::where('barang_id', $itemB->id)->sum('stok');
        $terpasangCount = \App\Models\Aset::where('barang_id', $itemB->id)->where('status', 'terpasang')->count();
        $keluarCount = \App\Models\DetailTransaksiGudang::whereHas('transaksiGudang', function($q) {
            $q->where('jenis_transaksi', 'KELUAR');
        })->where('barang_id', $itemB->id)->sum('jumlah');
        
        if ($totalDiterimaFaktur > 0) {
            $unallocated = max(0, $totalDiterimaFaktur - ($totalStokGudang + $terpasangCount + $keluarCount));
        } else {
            $unallocated = ($itemB->gudangs()->count() == 0 && $terpasangCount == 0) ? $itemB->stok : 0;
        }

        if ($unallocated > 0) {
            $totalStokBelumMasukGudang += $unallocated;
            $barangBelumMasukGudangCount++;
        }
    }
@endphp

<!-- Clean Balanced Metric Summary Bar (100% Simple Everyday Indonesian & Perfectly Aligned) -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-100">
        
        <!-- Segment 1: Total Barang -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>
            <div class="min-w-0 flex-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1" title="Total Barang">TOTAL BARANG</span>
                <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ $totalBarangCount }} <span class="text-xs font-semibold text-slate-500">Jenis</span>
                </p>
                <span class="text-[11px] text-emerald-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span> Jenis Barang Terdaftar
                </span>
            </div>
        </div>

        <!-- Segment 2: Jumlah Gudang -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-700 border border-sky-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-warehouse"></i>
            </div>
            <div class="min-w-0 flex-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1" title="Jumlah Gudang">JUMLAH GUDANG</span>
                <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ $totalGudangTerhubung }} <span class="text-xs font-semibold text-slate-500">Gudang</span>
                </p>
                <span class="text-[11px] text-sky-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-500 shrink-0"></span> Gudang Aktif
                </span>
            </div>
        </div>

        <!-- Segment 3: Total Stok -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-cubes"></i>
            </div>
            <div class="min-w-0 flex-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1" title="Total Stok">TOTAL STOK</span>
                <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ number_format($totalStokSeluruhGudang, 0, ',', '.') }} <span class="text-xs font-semibold text-slate-500">Unit</span>
                </p>
                <span class="text-[11px] text-indigo-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 shrink-0"></span> Jumlah Semua Barang
                </span>
            </div>
        </div>

        <!-- Segment 4: Belum Masuk Ke Gudang (Warning Highlight) -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-amber-50/30 hover:bg-amber-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 border border-amber-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div class="min-w-0 flex-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-amber-800 uppercase tracking-tight block leading-tight mb-1" title="Belum Masuk Ke Gudang">BELUM MASUK GUDANG</span>
                <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    @if($totalStokBelumMasukGudang > 0)
                        {{ number_format($totalStokBelumMasukGudang, 0, ',', '.') }} <span class="text-xs font-semibold text-slate-500">Unit</span>
                    @else
                        {{ $barangBelumMasukGudangCount }} <span class="text-xs font-semibold text-slate-500">Barang</span>
                    @endif
                </p>
                <span class="text-[11px] text-amber-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0"></span> {{ $barangBelumMasukGudangCount }} Jenis Belum Masuk Gudang
                </span>
            </div>
        </div>

    </div>
</div>

<!-- Filter and Search -->
<div class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center justify-between mb-6">
    <div class="relative flex-1">
        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
        <input type="text" id="searchBarangInput" placeholder="Cari nama atau kode barang..." class="w-full pl-9 pr-4 py-2.5 bg-white border border-slate-200/80 rounded-xl text-xs font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-all shadow-xs">
    </div>
    <div class="flex flex-wrap sm:flex-nowrap gap-2.5 items-center">
        <!-- Filter Kategori -->
        <div class="relative min-w-[170px]">
            <select id="filterKategoriSelect" class="w-full appearance-none px-3.5 py-2.5 pr-8 bg-white border border-slate-200/80 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-all shadow-xs cursor-pointer">
                <option value="">Semua Kategori</option>
                @foreach($kategoriList ?? [] as $kat)
                <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                @endforeach
            </select>
        </div>

        <!-- Filter Tipe Barang -->
        <div class="relative min-w-[170px]">
            <select id="filterTipeItemSelect" class="w-full appearance-none px-3.5 py-2.5 pr-8 bg-white border border-slate-200/80 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-all shadow-xs cursor-pointer">
                <option value="">Semua Tipe Barang</option>
                <option value="aset">Aset Tetap</option>
                <option value="stok">Aset Tidak Tetap</option>
            </select>
            <i class="fa-solid fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 text-[10px] pointer-events-none"></i>
        </div>
    </div>
</div>

<!-- Main Content Card Component -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
    <div class="w-full overflow-x-auto pb-2">
        <table id="tabelBarang" class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/90 border-b border-slate-200/80">
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">KODE BARANG</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">NAMA BARANG</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">SATUAN</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">HARGA FAKTUR TERAKHIR</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">HARGA RATA-RATA</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">LOKASI GUDANG</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">STATUS</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">AKSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
            </tbody>
        </table>
    </div>

    <!-- Custom Tailwind Pagination Bar -->
    <div id="barangTablePagination" class="px-6 py-4 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500 font-medium">
        <div id="barangTableInfo">Memuat data barang...</div>
        <div id="barangTablePages" class="flex items-center gap-1"></div>
    </div>
</div>

<!-- Modal Preview Detail Barang (Single Reusable Modal) -->
<div class="modal fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 overflow-y-auto" id="modalPreviewBarang" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog w-full max-w-xl my-auto relative z-10 text-left">
        <div class="modal-content bg-white rounded-2xl border border-slate-200/80 shadow-2xl overflow-hidden transform transition-all">
            
            <!-- Header Component -->
            <div class="p-5 px-6 bg-white flex items-center justify-between border-b border-slate-100">
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/80 flex items-center justify-center text-base font-bold shrink-0">
                        <i class="fa-solid fa-box"></i>
                    </div>
                    <div class="min-w-0">
                        <h4 class="font-heading font-extrabold text-slate-900 text-base truncate mb-0.5" id="prev_nama_barang">Nama Barang</h4>
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-mono text-[10px] font-bold border border-slate-200/80" id="prev_kode_barang">KODE</span>
                            <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-bold text-[10px] border border-emerald-200/80" id="prev_satuan">Satuan: -</span>
                        </div>
                    </div>
                </div>
                <button type="button" class="w-8 h-8 rounded-xl bg-slate-100 text-slate-400 hover:text-slate-700 hover:bg-slate-200 flex items-center justify-center transition-colors cursor-pointer shrink-0" onclick="closeModalPreviewBarang()">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>

            <!-- Body Content Grid -->
            <div class="p-5 sm:p-6 bg-slate-50/50 space-y-5">
                
                <!-- Metric Cards Grid (Dual Prices Included) -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                    
                    <!-- Card 1: Harga Terakhir (Asli Faktur) -->
                    <div class="p-4 bg-white rounded-2xl border border-slate-200/80 shadow-2xs flex flex-col justify-between h-full">
                        <div>
                            <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block mb-1.5">HARGA ASLI FAKTUR</span>
                            <p class="font-heading font-black text-slate-900 text-base leading-tight mb-1" id="prev_harga_terakhir">
                                Rp 0
                            </p>
                        </div>
                        <div class="mt-2">
                            <span class="text-[11px] text-slate-500 font-semibold block">Pembelian Terakhir</span>
                        </div>
                    </div>

                    <!-- Card 2: Harga Rata-Rata -->
                    <div class="p-4 bg-white rounded-2xl border border-slate-200/80 shadow-2xs flex flex-col justify-between h-full">
                        <div>
                            <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block mb-1.5">HARGA RATA-RATA</span>
                            <p class="font-heading font-black text-emerald-700 text-base leading-tight mb-1" id="prev_harga_rata_rata">
                                Rp 0
                            </p>
                        </div>
                        <div class="mt-2">
                            <span class="text-[11px] text-emerald-600 font-semibold block">Persediaan Gudang</span>
                        </div>
                    </div>

                    <!-- Card 3: Total Nilai Persediaan -->
                    <div class="p-4 bg-white rounded-2xl border border-slate-200/80 shadow-2xs flex flex-col justify-between h-full">
                        <div>
                            <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider block mb-1.5">TOTAL NILAI PERSEDIAAN</span>
                            <p class="font-heading font-black text-slate-900 text-base leading-tight mb-1" id="prev_total_nilai">
                                Rp 0
                            </p>
                        </div>
                        <div class="mt-2">
                            <span class="text-[11px] text-slate-500 font-semibold block" id="prev_total_nilai_sub">0 Unit x Rata-Rata</span>
                        </div>
                    </div>

                </div>

                <!-- Warehouse Breakdown List -->
                <div>
                    <div class="flex items-center justify-between mb-2 px-1">
                        <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">PENYIMPANAN GUDANG</span>
                        <span class="text-[11px] font-bold text-slate-500" id="prev_gudang_count">0 Gudang</span>
                    </div>

                    <div class="bg-white rounded-xl border border-slate-200/80 divide-y divide-slate-100 overflow-hidden shadow-2xs" id="prev_gudang_container">
                        <!-- Populated dynamically via JS -->
                    </div>
                </div>

            </div>

            <!-- Clean Footer -->
            <div class="p-4 px-6 bg-white border-t border-slate-100 flex items-center justify-between gap-3">
                <a href="#" id="prev_link_detail" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-2xs transition-all flex items-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-clock-rotate-left text-xs"></i>
                    <span>Riwayat Lengkap</span>
                </a>
                <button type="button" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-all cursor-pointer shadow-2xs" onclick="closeModalPreviewBarang()">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>

<!-- Modal Edit Barang Simpel (Single Reusable Modal) -->
<div class="modal fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 overflow-y-auto" id="modalEditBarang" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog w-full max-w-md my-auto relative z-10 text-left">
        <div class="modal-content bg-white rounded-2xl border border-slate-200/80 shadow-2xl overflow-hidden transform transition-all">
            <div class="p-6 pb-3 bg-white flex items-center justify-between border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-sm font-bold shrink-0">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </div>
                    <div>
                        <h4 class="font-heading font-extrabold text-slate-900 text-base">Edit Master Barang</h4>
                        <p class="text-slate-500 text-xs font-medium" id="edit_kode_barang_label">KODE</p>
                    </div>
                </div>
                <button type="button" class="w-8 h-8 rounded-xl bg-slate-100 text-slate-400 hover:text-slate-700 flex items-center justify-center transition-colors cursor-pointer" onclick="closeModalEditBarang()"><i class="fa-solid fa-xmark text-base"></i></button>
            </div>
            <form id="formEditBarang" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="p-6 bg-slate-50/70 space-y-4">
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Kategori Barang <span class="text-rose-500">*</span></label>
                        <select id="edit_kategori_barang_id" name="kategori_barang_id" required class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 cursor-pointer">
                            <option value="">-- Pilih Kategori Barang --</option>
                            @foreach($kategoriList ?? [] as $kat)
                            <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nama Barang <span class="text-rose-500">*</span></label>
                        <input type="text" id="edit_nama_barang" name="nama_barang" value="" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Satuan Kemasan <span class="text-rose-500">*</span></label>
                        <input type="text" id="edit_satuan" name="satuan" value="" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500" placeholder="Pcs, Unit, Dus, Roll, Set..." required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-2">Tipe Barang <span class="text-rose-500">*</span></label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <!-- Option 1: Aset Tidak Tetap -->
                            <label class="relative flex items-center gap-3 p-3.5 bg-white border border-slate-200 rounded-xl cursor-pointer hover:border-emerald-500 transition-all has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/50 has-[:checked]:ring-2 has-[:checked]:ring-emerald-500/20">
                                <input type="radio" id="edit_tipe_stok" name="tipe_item" value="stok" class="w-4 h-4 text-emerald-600 focus:ring-emerald-500 border-slate-300" required>
                                <div class="flex items-center gap-1.5">
                                    <i class="fa-solid fa-boxes-stacked text-emerald-600 text-xs"></i>
                                    <span class="text-xs font-extrabold text-slate-800">Aset Tidak Tetap</span>
                                </div>
                            </label>

                            <!-- Option 2: Aset Tetap -->
                            <label class="relative flex items-center gap-3 p-3.5 bg-white border border-slate-200 rounded-xl cursor-pointer hover:border-indigo-500 transition-all has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50/50 has-[:checked]:ring-2 has-[:checked]:ring-indigo-500/20">
                                <input type="radio" id="edit_tipe_aset" name="tipe_item" value="aset" class="w-4 h-4 text-indigo-600 focus:ring-indigo-500 border-slate-300" required>
                                <div class="flex items-center gap-1.5">
                                    <i class="fa-solid fa-qrcode text-indigo-600 text-xs"></i>
                                    <span class="text-xs font-extrabold text-slate-800">Aset Tetap</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="p-4 px-6 bg-white border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50 transition-all cursor-pointer" onclick="closeModalEditBarang()">Batal</button>
                    <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-md transition-all cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah Barang Simpel (Nama Barang & Satuan + Alokasi Gudang Optional) -->
<div class="modal fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 overflow-y-auto" id="modalTambahBarang" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog w-full max-w-lg my-auto relative z-10">
        <div class="modal-content bg-white rounded-2xl border border-slate-200/80 shadow-2xl overflow-hidden transform transition-all">
            <div class="p-6 pb-4 bg-white flex items-center justify-between border-b border-slate-100">
                <div>
                    <h4 class="font-heading font-extrabold text-slate-900 text-lg">Tambah Master Barang Baru</h4>
                    <p class="text-slate-500 text-xs font-medium">Input identitas nama & satuan produk</p>
                </div>
                <button type="button" class="w-8 h-8 rounded-xl bg-slate-100 text-slate-400 hover:text-slate-700 flex items-center justify-center transition-colors cursor-pointer" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark text-base"></i>
                </button>
            </div>
            <form action="{{ route('barang.store') }}" method="POST">
                @csrf
                <div class="p-6 bg-slate-50/70 space-y-4">
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Kode Barang <span class="text-slate-400 font-semibold normal-case">(opsional — kosongkan untuk otomatis)</span></label>
                        <input type="text" name="kode_barang" value="{{ $kodeOtomatis }}" maxlength="50" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all font-mono" placeholder="Contoh: SWT-001">
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Kategori Barang <span class="text-rose-500">*</span></label>
                        <select id="tambah_kategori_barang_id" name="kategori_barang_id" required class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all cursor-pointer">
                            <option value="">-- Pilih Kategori Barang --</option>
                            @foreach($kategoriList ?? [] as $kat)
                            <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nama Barang <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_barang" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Contoh: Router Mikrotik RB750Gr3" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Satuan Kemasan <span class="text-rose-500">*</span></label>
                        <input type="text" name="satuan" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Contoh: Unit / Pcs / Roll / Set" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-2">Tipe Barang <span class="text-rose-500">*</span></label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <!-- Option 1: Aset Tidak Tetap -->
                            <label class="relative flex items-center gap-3 p-3.5 bg-white border border-slate-200 rounded-xl cursor-pointer hover:border-emerald-500 transition-all has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/50 has-[:checked]:ring-2 has-[:checked]:ring-emerald-500/20">
                                <input type="radio" name="tipe_item" value="stok" class="w-4 h-4 text-emerald-600 focus:ring-emerald-500 border-slate-300" checked required>
                                <div class="flex items-center gap-1.5">
                                    <i class="fa-solid fa-boxes-stacked text-emerald-600 text-xs"></i>
                                    <span class="text-xs font-extrabold text-slate-800">Aset Tidak Tetap</span>
                                </div>
                            </label>

                            <!-- Option 2: Aset Tetap -->
                            <label class="relative flex items-center gap-3 p-3.5 bg-white border border-slate-200 rounded-xl cursor-pointer hover:border-indigo-500 transition-all has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50/50 has-[:checked]:ring-2 has-[:checked]:ring-indigo-500/20">
                                <input type="radio" name="tipe_item" value="aset" class="w-4 h-4 text-indigo-600 focus:ring-indigo-500 border-slate-300" required>
                                <div class="flex items-center gap-1.5">
                                    <i class="fa-solid fa-qrcode text-indigo-600 text-xs"></i>
                                    <span class="text-xs font-extrabold text-slate-800">Aset Tetap</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="p-4 bg-white flex justify-end gap-3 border-t border-slate-100">
                    <button type="button" class="px-4 py-2.5 bg-white border border-slate-300 text-slate-700 rounded-xl font-bold text-xs hover:bg-slate-50 transition-colors" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 text-white rounded-xl font-bold text-xs uppercase tracking-wider hover:from-emerald-500 hover:to-teal-500 shadow-lg shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5 cursor-pointer">Simpan Master Barang</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
let tableBarang = null;

function formatRupiah(num) {
    return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
}

function openModalPreviewBarang(item) {
    $('#prev_nama_barang').text(item.nama_barang || '-');
    $('#prev_kode_barang').text(item.kode_barang || '-');
    $('#prev_satuan').text('Satuan: ' + (item.satuan || '-'));
    $('#prev_harga_terakhir').text(formatRupiah(item.harga_beli_terakhir));
    $('#prev_harga_rata_rata').text(formatRupiah(item.harga_rata_rata));
    
    const totalNilai = (item.harga_rata_rata || 0) * (item.stok || 0);
    $('#prev_total_nilai').text(formatRupiah(totalNilai));
    $('#prev_total_nilai_sub').text((item.stok || 0) + ' ' + (item.satuan || '') + ' x Rata-Rata');
    
    $('#prev_link_detail').attr('href', item.detail_url || '#');

    const $gContainer = $('#prev_gudang_container');
    $gContainer.empty();
    
    const gudangs = item.gudangs || [];
    $('#prev_gudang_count').text(gudangs.length + ' Gudang');

    if (gudangs.length > 0) {
        gudangs.forEach(g => {
            $gContainer.append(`
                <div class="p-3.5 flex items-center justify-between hover:bg-slate-50/80 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200/70 flex items-center justify-center text-xs font-bold shrink-0">
                            <i class="fa-solid fa-warehouse"></i>
                        </div>
                        <div>
                            <span class="font-bold text-slate-900 text-xs block mb-0.5">${g.nama_gudang}</span>
                            <span class="text-[10px] text-slate-500 font-medium inline-flex items-center gap-1">
                                <i class="fa-solid fa-location-dot text-emerald-600 text-[9px]"></i> Rak: <strong>${g.lokasi_rak || 'Utama'}</strong>
                            </span>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="font-heading font-extrabold text-slate-900 text-sm block leading-tight mb-0.5">
                            ${Number(g.stok || 0).toLocaleString('id-ID')} <span class="text-xs font-semibold text-slate-500">${item.satuan}</span>
                        </span>
                        <span class="text-[10px] font-mono font-bold text-slate-400 block">Minimal Stok: ${g.stok_minimum || 0} ${item.satuan}</span>
                    </div>
                </div>
            `);
        });
    } else if (item.stok_terpasang == 0) {
        $gContainer.append(`
            <div class="p-5 text-center text-slate-400 space-y-1">
                <p class="text-xs font-bold text-slate-600">Belum Dialokasikan ke Gudang</p>
                <p class="text-[11px] text-slate-400">Barang ini belum dimasukkan ke gudang manapun.</p>
            </div>
        `);
    }

    if (item.stok_terpasang > 0) {
        $gContainer.append(`
            <div class="p-3.5 flex items-center justify-between bg-sky-50/50 hover:bg-sky-50 transition-colors">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-sky-100 text-sky-700 border border-sky-200/70 flex items-center justify-center text-xs font-bold shrink-0">
                        <i class="fa-solid fa-tower-cell"></i>
                    </div>
                    <div>
                        <span class="font-bold text-slate-900 text-xs block mb-0.5">Terpasang di Pelanggan</span>
                        <span class="text-[10px] text-sky-700 font-medium inline-flex items-center gap-1">
                            <i class="fa-solid fa-circle-check text-[9px]"></i> Unit Aset Aktif di Lapangan
                        </span>
                    </div>
                </div>
                <div class="text-right">
                    <span class="font-heading font-extrabold text-sky-900 text-sm block leading-tight mb-0.5">
                        ${Number(item.stok_terpasang).toLocaleString('id-ID')} <span class="text-xs font-semibold text-slate-500">${item.satuan}</span>
                    </span>
                    <span class="text-[10px] font-mono font-bold text-sky-600 block">Status: Terpasang</span>
                </div>
            </div>
        `);
    }

    $('#modalPreviewBarang').removeClass('hidden').addClass('flex');
}

function closeModalPreviewBarang() {
    $('#modalPreviewBarang').addClass('hidden').removeClass('flex');
}

function openModalEditBarang(item) {
    $('#formEditBarang').attr('action', item.update_url || ('/barang/' + item.id));
    $('#edit_kode_barang_label').text(item.kode_barang || '-');
    $('#edit_nama_barang').val(item.nama_barang || '');
    $('#edit_kategori_barang_id').val(item.kategori_barang_id || '').trigger('change');
    $('#edit_satuan').val(item.satuan || '');
    
    if (item.tipe_item === 'aset') {
        $('#edit_tipe_aset').prop('checked', true);
    } else {
        $('#edit_tipe_stok').prop('checked', true);
    }

    $('#modalEditBarang').removeClass('hidden').addClass('flex');
    $('body').addClass('overflow-hidden');
}

function closeModalEditBarang() {
    $('#modalEditBarang').addClass('hidden').removeClass('flex');
    $('body').removeClass('overflow-hidden');
}

$(document).ready(function() {
    $.fn.dataTable.ext.errMode = 'none';
    $('#tabelBarang').on('error.dt', function(e, settings, techNote, message) {
        console.error('DataTables Barang Error:', message);
    });

    tableBarang = $('#tabelBarang').DataTable({
        processing: true,
        serverSide: true,
        dom: 't',
        ajax: {
            url: "{{ route('barang.data_json') }}",
            type: "GET",
            data: function(d) {
                d.tipe_item = $('#filterTipeItemSelect').val();
                d.kategori_id = $('#filterKategoriSelect').val();
            },
            error: function(xhr, error, code) {
                console.error("AJAX Barang error:", error, code, xhr.responseText);
            }
        },
        columns: [
            { data: 'kode_barang', name: 'kode_barang', className: 'px-5 py-4 whitespace-nowrap' },
            { data: 'nama_barang', name: 'nama_barang', className: 'px-5 py-4' },
            { data: 'satuan', name: 'satuan', className: 'px-5 py-4 whitespace-nowrap' },
            { data: 'harga_terakhir', name: 'harga_terakhir', className: 'px-5 py-4 whitespace-nowrap' },
            { data: 'harga_rata_rata', name: 'harga_rata_rata', className: 'px-5 py-4 whitespace-nowrap' },
            { data: 'lokasi_gudang', name: 'lokasi_gudang', orderable: false, searchable: false, className: 'px-5 py-4 whitespace-nowrap' },
            { data: 'status_stok', name: 'status_stok', orderable: false, searchable: false, className: 'px-5 py-4 whitespace-nowrap' },
            { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'px-5 py-4 whitespace-nowrap' }
        ],
        createdRow: function(row, data, dataIndex) {
            $(row).addClass('hover:bg-slate-50/80 transition-colors');
        },
        language: {
            zeroRecords: '<div class="p-10 text-center"><div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center mx-auto text-xl mb-2"><i class="fa-solid fa-boxes-stacked"></i></div><h4 class="font-heading font-extrabold text-slate-900 text-sm">Tidak Ada Data Barang</h4><p class="text-xs text-slate-500 mt-1">Tidak ditemukan barang yang sesuai dengan kata kunci atau filter pencarian Anda.</p></div>',
            processing: '<div class="py-6 flex items-center justify-center gap-2 text-emerald-700 font-bold text-xs"><i class="fa-solid fa-circle-notch fa-spin text-base"></i> Memuat data barang...</div>'
        },
        drawCallback: function(settings) {
            const api = this.api();
            const info = api.page.info();
            
            if (info.recordsTotal === 0 || info.recordsDisplay === 0) {
                $('#barangTableInfo').text('Tidak ada data barang');
                $('#barangTablePages').empty();
                return;
            }

            const start = info.start + 1;
            const end = info.end;
            const total = info.recordsDisplay;
            $('#barangTableInfo').html(`Menampilkan <span class="font-bold text-slate-800">${start}</span> sampai <span class="font-bold text-slate-800">${end}</span> dari <span class="font-bold text-slate-800">${total}</span> jenis barang`);

            const $pagination = $('#barangTablePages');
            $pagination.empty();

            if (info.pages <= 1) {
                return;
            }

            // Prev Button
            const $prevBtn = $(`<button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center border text-xs font-bold transition-all ${info.page > 0 ? 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50 cursor-pointer shadow-2xs' : 'bg-slate-50 border-slate-200/60 text-slate-300 cursor-not-allowed'}" ${info.page === 0 ? 'disabled' : ''}><i class="fa-solid fa-chevron-left text-[10px]"></i></button>`);
            $prevBtn.on('click', function() {
                if (info.page > 0) api.page('previous').draw('page');
            });
            $pagination.append($prevBtn);

            // Page Numbers
            let pagesToShow = [];
            if (info.pages <= 8) {
                for (let i = 0; i < info.pages; i++) {
                    pagesToShow.push(i);
                }
            } else {
                let startPage = Math.max(0, info.page - 2);
                let endPage = Math.min(info.pages - 1, info.page + 2);

                if (info.page <= 3) {
                    startPage = 0;
                    endPage = Math.min(info.pages - 1, 4);
                } else if (info.page >= info.pages - 4) {
                    startPage = Math.max(0, info.pages - 5);
                    endPage = info.pages - 1;
                }

                if (startPage > 0) {
                    pagesToShow.push(0);
                    if (startPage > 1) {
                        pagesToShow.push('...');
                    }
                }

                for (let i = startPage; i <= endPage; i++) {
                    pagesToShow.push(i);
                }

                if (endPage < info.pages - 1) {
                    if (endPage < info.pages - 2) {
                        pagesToShow.push('...');
                    }
                    pagesToShow.push(info.pages - 1);
                }
            }

            pagesToShow.forEach(item => {
                if (item === '...') {
                    $pagination.append(`<span class="w-6 text-center text-slate-400 text-xs font-bold">...</span>`);
                } else {
                    const isActive = item === info.page;
                    const $pageBtn = $(`<button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-bold transition-all cursor-pointer ${isActive ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 shadow-2xs'}">${item + 1}</button>`);
                    $pageBtn.on('click', function() {
                        api.page(item).draw('page');
                    });
                    $pagination.append($pageBtn);
                }
            });

            // Next Button
            const $nextBtn = $(`<button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center border text-xs font-bold transition-all ${info.page < info.pages - 1 ? 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50 cursor-pointer shadow-2xs' : 'bg-slate-50 border-slate-200/60 text-slate-300 cursor-not-allowed'}" ${info.page >= info.pages - 1 ? 'disabled' : ''}><i class="fa-solid fa-chevron-right text-[10px]"></i></button>`);
            $nextBtn.on('click', function() {
                if (info.page < info.pages - 1) api.page('next').draw('page');
            });
            $pagination.append($nextBtn);
        }
    });

    // Real-time Search Handler
    let searchTimeout = null;
    $('#searchBarangInput').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            tableBarang.search(this.value).draw();
        }, 300);
    });

    // Filter Tipe Barang Handler
    $('#filterTipeItemSelect, #filterKategoriSelect').on('change', function() {
        tableBarang.ajax.reload();
    });

    // Inisialisasi Select2 untuk Kategori Barang
    if ($.fn.select2) {
        $('#tambah_kategori_barang_id').select2({
            dropdownParent: $('#modalTambahBarang'),
            placeholder: '-- Pilih Kategori Barang --',
            allowClear: true,
            width: '100%'
        });

        $('#edit_kategori_barang_id').select2({
            dropdownParent: $('#modalEditBarang'),
            placeholder: '-- Pilih Kategori Barang --',
            allowClear: true,
            width: '100%'
        });

        $('#filterKategoriSelect').select2({
            placeholder: 'Semua Kategori',
            allowClear: true,
            width: '100%'
        });
    }
});
</script>
@endsection
