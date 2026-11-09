@extends('layouts.app')

@section('title', 'Supplier Invoice - Stoknesia')

@section('content')
<!-- Page Header Component -->
<x-page-header 
    title="Supplier Invoice" 
    subtitle="Daftar nota tagihan toko, bukti terima barang, dan status pembayaran.">
    <x-slot:actions>
        @can('kelola_faktur')
        <a href="{{ route('faktur_pemasok.create') }}" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs rounded-xl flex items-center gap-2 shadow-sm transition-all cursor-pointer">
            <i class="fa-solid fa-plus text-xs"></i> Tambah Supplier Invoice
        </a>
        @endcan
    </x-slot:actions>
</x-page-header>



<!-- Clean Balanced Metric Summary Bar (100% Simple Everyday Indonesian & Perfectly Aligned) -->
@php
    $fakturList = $fakturList ?? $fakturPemasok ?? [];
    $totalFakturCount = $totalFakturCount ?? ((is_object($fakturList) && method_exists($fakturList, 'total')) ? $fakturList->total() : count($fakturList ?? []));
    $menungguCount = $belumDibayarCount ?? collect($fakturList ?? [])->where('status_pembayaran', 'menunggu')->count();
    $lunasCount = $fakturLunasCount ?? collect($fakturList ?? [])->where('status_pembayaran', 'lunas')->count();
    $totalNominalFaktur = $totalTagihanNilai ?? collect($fakturList ?? [])->sum('total_harga');
@endphp

<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-100">
        
        <!-- Segment 1: Total Faktur -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <div class="min-w-0 flex-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1" title="Total Faktur">TOTAL FAKTUR</span>
                <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ $totalFakturCount }} <span class="text-xs font-semibold text-slate-500">Faktur</span>
                </p>
                <span class="text-[11px] text-emerald-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span> Tagihan Terdaftar
                </span>
            </div>
        </div>

        <!-- Segment 2: Belum Dibayar -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 border border-amber-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
            <div class="min-w-0 flex-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1" title="Belum Dibayar">BELUM DIBAYAR</span>
                <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ $menungguCount }} <span class="text-xs font-semibold text-slate-500">Faktur</span>
                </p>
                <span class="text-[11px] text-amber-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0"></span> Belum Lunas
                </span>
            </div>
        </div>

        <!-- Segment 3: Faktur Lunas -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-700 border border-sky-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div class="min-w-0 flex-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1" title="Faktur Lunas">FAKTUR LUNAS</span>
                <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ $lunasCount }} <span class="text-xs font-semibold text-slate-500">Faktur</span>
                </p>
                <span class="text-[11px] text-sky-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-500 shrink-0"></span> Sudah Lunas
                </span>
            </div>
        </div>

        <!-- Segment 4: Total Tagihan -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-money-bill-wave"></i>
            </div>
            <div class="min-w-0 flex-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1" title="Total Tagihan">TOTAL TAGIHAN</span>
                <p class="font-heading font-extrabold text-base sm:text-lg lg:text-xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    Rp {{ number_format($totalNominalFaktur, 0, ',', '.') }}
                </p>
                <span class="text-[11px] text-indigo-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 shrink-0"></span> Total Uang Tagihan
                </span>
            </div>
        </div>

    </div>
</div>

<!-- Filter and Search Bar -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-4 sm:p-5 mb-8 space-y-3.5">
    <!-- Top Row: General Search & Reset Button -->
    <div class="flex flex-col sm:flex-row items-center gap-3">
        <!-- Search Umum -->
        <div class="w-full sm:flex-1 relative group">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400 group-focus-within:text-emerald-500 transition-colors">
                <i class="fa-solid fa-search text-[13px]"></i>
            </span>
            <input type="search" id="searchFakturInput" placeholder="Pencarian cepat (nama toko, supplier, catatan)..." class="w-full pl-10 pr-3.5 py-2.5 bg-slate-50/60 border border-slate-200/80 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all hover:border-slate-300 shadow-2xs placeholder:text-slate-400">
        </div>

        <!-- Tombol Reset Filter -->
        <button type="button" id="btnResetFilter" class="w-full sm:w-auto px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 hover:text-slate-900 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 cursor-pointer shrink-0 shadow-2xs">
            <i class="fa-solid fa-rotate-left text-xs"></i>
            <span>Reset Filter</span>
        </button>
    </div>

    <!-- Bottom Row: 3 Targeted Filters (Status, Nomor PO, Kode Faktur) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-3 border-t border-slate-100">
        <!-- 1. Filter Status -->
        <div class="relative group">
            <label for="filterStatusFakturSelect" class="block text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-1">Filter Status</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                    <i class="fa-solid fa-circle-half-stroke text-xs"></i>
                </span>
                <select id="filterStatusFakturSelect" class="w-full pl-9 pr-8 py-2 bg-slate-50/60 border border-slate-200/80 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all hover:border-slate-300 shadow-2xs appearance-none cursor-pointer">
                    <option value="">Semua Status</option>
                    <option value="menunggu">Belum Lunas</option>
                    <option value="lunas">Sudah Lunas</option>
                </select>
                <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 pointer-events-none">
                    <i class="fa-solid fa-chevron-down text-[10px]"></i>
                </span>
            </div>
        </div>

        <!-- 2. Filter Nomor PO -->
        <div class="relative group">
            <label for="filterNomorPoSelect" class="block text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-1">Filter Nomor PO</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 group-focus-within:text-emerald-500">
                    <i class="fa-solid fa-file-invoice text-xs"></i>
                </span>
                <select id="filterNomorPoSelect" class="w-full pl-9 pr-8 py-2 bg-slate-50/60 border border-slate-200/80 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all hover:border-slate-300 shadow-2xs appearance-none cursor-pointer">
                    <option value="">Semua Nomor PO</option>
                    @if(isset($poList) && count($poList) > 0)
                        @foreach($poList as $po)
                            <option value="{{ $po->kode_po }}">{{ $po->kode_po }} ({{ $po->pemasok->nama_pemasok ?? 'Pemasok' }})</option>
                        @endforeach
                    @endif
                </select>
                <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 pointer-events-none">
                    <i class="fa-solid fa-chevron-down text-[10px]"></i>
                </span>
            </div>
        </div>

        <!-- 3. Filter Kode Faktur -->
        <div class="relative group">
            <label for="filterKodeFakturInput" class="block text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-1">Filter Kode Faktur</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400 group-focus-within:text-emerald-500">
                    <i class="fa-solid fa-receipt text-xs"></i>
                </span>
                <input type="text" id="filterKodeFakturInput" placeholder="Ketik kode faktur (INV-...)" class="w-full pl-9 pr-3 py-2 bg-slate-50/60 border border-slate-200/80 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all hover:border-slate-300 shadow-2xs placeholder:text-slate-400">
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 shadow-card overflow-hidden mb-8">
    <div class="overflow-x-auto">
        <table id="tabelFakturPemasok" class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100 bg-slate-50/75 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                    <th class="px-5 py-3.5 whitespace-nowrap">KODE FAKTUR</th>
                    <th class="px-5 py-3.5 whitespace-nowrap">NO. INVOICE TOKO</th>
                    <th class="px-5 py-3.5 whitespace-nowrap">REF PURCHASE ORDER</th>
                    <th class="px-5 py-3.5 whitespace-nowrap">TOTAL HARGA (RP)</th>
                    <th class="px-5 py-3.5 whitespace-nowrap">STATUS PEMBAYARAN</th>
                    <th class="px-5 py-3.5 whitespace-nowrap">STATUS BARANG</th>
                    <th class="px-5 py-3.5 text-center whitespace-nowrap">AKSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                <!-- Data populated dynamically via Server-Side DataTables -->
            </tbody>
        </table>
    </div>

    <!-- Custom Tailwind Pagination Container -->
    <div id="tabelFakturPemasok_custom_pagination" class="px-6 py-4 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div id="fakturTableInfo" class="text-xs font-medium text-slate-500">
            Memuat data supplier invoice...
        </div>
        <div id="fakturTablePages" class="flex items-center gap-1.5">
            <!-- Page buttons dynamically rendered -->
        </div>
    </div>
</div>

<!-- Modal Penerimaan Barang -->
<div id="modalTerimaBarang" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display:none; background:rgba(15,23,42,0.6); backdrop-filter:blur(4px);">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden border border-slate-200/80 transition-all transform duration-300">
        <!-- Header: Clean Dark Slate Header -->
        <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-brand-500/20 text-brand-400 flex items-center justify-center text-sm font-bold border border-brand-500/30">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
                <div>
                    <h3 class="font-heading font-extrabold text-sm text-white leading-tight">Penerimaan Barang</h3>
                    <p class="text-[11px] text-slate-400 font-medium">Konfirmasi kedatangan fisik barang inventaris</p>
                </div>
            </div>
            <button type="button" onclick="closeModalTerima()" class="text-slate-400 hover:text-white transition-all cursor-pointer">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>
        
        <!-- Form -->
        <form id="formTerimaBarang" method="POST" enctype="multipart/form-data" class="p-5 space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Gudang Penerima <span class="text-rose-500">*</span></label>
                <div id="boxGudangOtomatis" class="hidden w-full px-3 py-2.5 bg-emerald-50 border border-emerald-200 rounded-xl text-xs font-semibold text-emerald-800 flex items-center justify-between gap-2">
                    <span class="flex items-center gap-2 truncate">
                        <i class="fa-solid fa-warehouse text-emerald-600"></i>
                        <span id="labelGudangOtomatis" class="truncate">-</span>
                    </span>
                    <span class="shrink-0 text-[9px] font-bold uppercase tracking-wider text-emerald-700 bg-emerald-100 rounded-md px-1.5 py-0.5">Auto</span>
                </div>
                <select name="gudang_id_select" id="inputGudangTerima" class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:border-emerald-500 shadow-2xs">
                    <option value="" disabled selected>-- Pilih Gudang Penerima --</option>
                    @foreach($gudangList as $gudang)
                        <option value="{{ $gudang->id }}" data-wilayah="{{ $gudang->wilayah_pelayanan_id }}">{{ $gudang->nama_gudang }}</option>
                    @endforeach
                </select>
                <input type="hidden" name="gudang_id" id="inputGudangTerimaHidden" value="">
                <p id="infoGudangOtomatis" class="hidden text-[10px] text-emerald-600 mt-1 font-semibold">
                    <i class="fa-solid fa-circle-check mr-1"></i>Otomatis terpilih dari wilayah faktur (dapat diubah).
                </p>
                <p id="infoGudangManual" class="hidden text-[10px] text-amber-600 mt-1 font-semibold">
                    <i class="fa-solid fa-triangle-exclamation mr-1"></i>Wilayah faktur ini belum punya gudang terdaftar, pilih manual.
                </p>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Bukti Foto Barang Fisik <span class="text-rose-500">*</span></label>
                <div class="border-2 border-dashed border-slate-200 hover:border-emerald-400 rounded-2xl p-5 text-center bg-slate-50 relative transition-all flex flex-col items-center justify-center cursor-pointer group">
                    <div class="w-10 h-10 bg-white shadow-2xs rounded-xl mx-auto flex items-center justify-center text-emerald-600 mb-2 border border-slate-200 group-hover:scale-110 transition-transform">
                        <i class="fa-regular fa-images text-lg"></i>
                    </div>
                    <div class="font-heading font-bold text-slate-800 text-[11px] mb-0.5">Pilih Foto Barang (Bisa Beberapa Foto)</div>
                    <span class="text-[10px] text-slate-400 font-medium block">JPG, PNG, WEBP</span>
                    <input type="file" name="foto_barang[]" id="inputFotoBarangTerima" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*" multiple required>
                </div>
            </div>

            <!-- Preview container -->
            <div id="previewFotoTerima" class="flex gap-2 overflow-x-auto py-1 hidden">
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeModalTerima()" class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 font-semibold text-xs rounded-xl transition-all cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-md shadow-brand-600/25 transition-all cursor-pointer flex items-center gap-2">
                    <i class="fa-solid fa-boxes-stacked"></i> Terima Barang
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Konfirmasi Pelunasan Pembayaran -->
<div id="modalKonfirmasiLunasi" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display:none; background:rgba(15,23,42,0.6); backdrop-filter:blur(4px);">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden border border-slate-200/80 transition-all transform duration-300">
        <!-- Header: Clean Dark Slate Header Sesuai Desain Standar Sistem -->
        <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-brand-500/20 text-brand-400 flex items-center justify-center text-sm font-bold border border-brand-500/30">
                    <i class="fa-solid fa-credit-card"></i>
                </div>
                <div>
                    <h3 class="font-heading font-extrabold text-sm text-white leading-tight">Konfirmasi Pelunasan</h3>
                    <p class="text-[11px] text-slate-400 font-medium">Verifikasi pelunasan seluruh tagihan faktur</p>
                </div>
            </div>
            <button type="button" onclick="closeModalLunasi()" class="text-slate-400 hover:text-white transition-all cursor-pointer">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>
        
        <!-- Form -->
        <form id="formLunasiFaktur" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PATCH')

            <div class="text-center space-y-3">
                <div class="w-14 h-14 rounded-2xl bg-brand-50 text-brand-600 border border-brand-100 flex items-center justify-center mx-auto text-2xl shadow-2xs">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div>
                    <h4 class="font-heading font-black text-slate-900 text-base">Lunasi Faktur <span id="modalKodeFaktur" class="font-mono text-brand-600"></span>?</h4>
                    <p class="text-xs text-slate-500 font-medium mt-1 leading-relaxed">
                        Apakah Anda yakin ingin memproses pelunasan tagihan faktur ini? Status PO akan diperbarui secara otomatis.
                    </p>
                </div>
            </div>

            <!-- Detail Box -->
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200/80 space-y-2 text-xs">
                <div class="flex justify-between items-center text-slate-600">
                    <span>Metode Pembayaran:</span>
                    <span id="modalMetodePembayaran" class="font-bold text-slate-800">Transfer Bank</span>
                </div>
                <div class="flex justify-between items-center text-slate-600 border-t border-slate-200/60 pt-2">
                    <span class="font-bold">Total Tagihan Pelunasan:</span>
                    <span id="modalTotalHarga" class="font-extrabold font-mono text-sm text-brand-600">Rp 0</span>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeModalLunasi()" class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 font-semibold text-xs rounded-xl transition-all cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-md shadow-brand-600/25 transition-all cursor-pointer flex items-center gap-2">
                    <i class="fa-solid fa-check-double"></i> Ya, Konfirmasi Lunas
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Catat Pembayaran Termin -->
<div id="modalCatatTermin" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display:none; background:rgba(15,23,42,0.6); backdrop-filter:blur(4px);">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden border border-slate-200/80">
        <!-- Header: Clean Dark Slate Header Sesuai Desain Standar Sistem -->
        <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-brand-500/20 text-brand-400 flex items-center justify-center text-sm font-bold border border-brand-500/30">
                    <i class="fa-solid fa-credit-card"></i>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest" id="modalTerminKodeFakturHeader">INV-XXXX</p>
                    <h3 class="font-heading font-extrabold text-sm text-white leading-tight mt-0.5">
                        <span id="modalTerminKeInfo">Cicilan ke-X</span>
                        <span class="text-slate-400 font-semibold text-xs ml-1" id="modalTerminRencanaInfo"></span>
                    </h3>
                </div>
            </div>
            <button type="button" onclick="closeModalTermin()" class="text-slate-400 hover:text-white transition-colors cursor-pointer">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <!-- Info bar: sisa tagihan (Clean Soft Slate) -->
        <div class="px-6 py-3 bg-slate-50 border-b border-slate-200/80 flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-600">Sisa Tagihan Faktur</span>
            <strong id="modalTerminSisaTagihan" class="font-mono text-slate-900 text-sm font-black">Rp 0</strong>
        </div>

        <!-- Form -->
        <form id="formCatatTermin" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="_method" id="methodTerminModal" value="POST">

            <!-- Nominal Pembayaran -->
            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1.5 uppercase tracking-wider">
                    Nominal Pembayaran <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm">Rp</span>
                    <input type="text" inputmode="numeric" name="jumlah_dibayar" id="inputJumlahDibayarTermin"
                        class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-900 focus:outline-none focus:bg-white focus:border-brand-500 focus:ring-2 focus:ring-brand-500/10 shadow-2xs input-rupiah"
                        placeholder="0" required>
                </div>
            </div>

            <!-- Keterangan / Label -->
            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1.5 uppercase tracking-wider">Keterangan Pembayaran</label>
                <input type="text" name="catatan" id="inputCatatanTermin"
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:outline-none focus:bg-white focus:border-brand-500 shadow-2xs">
            </div>

            <!-- Tanggal & Bukti -->
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1.5 uppercase tracking-wider">Tanggal Bayar <span class="text-rose-500">*</span></label>
                    <input type="date" name="tanggal_pembayaran" id="inputTanggalPembayaranTermin"
                        value="{{ date('Y-m-d') }}"
                        class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:border-brand-500 shadow-2xs cursor-pointer"
                        required>
                </div>
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1.5 uppercase tracking-wider">Bukti Transfer <span class="text-slate-400 font-normal lowercase">(opsional)</span></label>
                    <input type="file" name="bukti_pembayaran"
                        class="w-full px-2 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-slate-200 file:text-slate-700 hover:file:bg-slate-300 focus:outline-none shadow-2xs cursor-pointer"
                        accept=".pdf,.png,.jpg,.jpeg">
                </div>
            </div>

            <!-- Footer Buttons (Clean & Elegan) -->
            <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-slate-100">
                <button type="button" onclick="closeModalTermin()"
                    class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 font-semibold text-xs rounded-xl transition-all cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                    class="px-5 py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-md shadow-brand-600/25 transition-all cursor-pointer flex items-center gap-2">
                    <i class="fa-solid fa-check"></i> Simpan Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
let currentActionCatatTermin = '';
let currentActionLunasi = '';

function openModalTermin(actionUrlCatat, kodeFaktur, sisaFormatted, nominSaranFormatted, terminKeInfo, catatanAuto, rencanaText) {
    document.getElementById('formCatatTermin').setAttribute('action', actionUrlCatat);
    
    document.getElementById('modalTerminKodeFakturHeader').innerText = kodeFaktur;
    document.getElementById('modalTerminSisaTagihan').innerText = 'Rp ' + sisaFormatted;
    
    document.getElementById('modalTerminKeInfo').innerText = terminKeInfo;
    document.getElementById('modalTerminRencanaInfo').innerText = rencanaText || '';
    
    document.getElementById('inputJumlahDibayarTermin').value = nominSaranFormatted;
    
    document.getElementById('inputCatatanTermin').value = catatanAuto;

    document.getElementById('modalCatatTermin').style.display = 'flex';
}

function closeModalTermin() {
    document.getElementById('modalCatatTermin').style.display = 'none';
}

function openModalLunasi(actionUrl, kodeFaktur, totalHargaFormatted, metodePembayaran) {
    document.getElementById('formLunasiFaktur').setAttribute('action', actionUrl);
    document.getElementById('modalKodeFaktur').innerText = kodeFaktur;
    document.getElementById('modalTotalHarga').innerText = totalHargaFormatted;
    if (metodePembayaran) {
        document.getElementById('modalMetodePembayaran').innerText = metodePembayaran;
    }
    document.getElementById('modalKonfirmasiLunasi').style.display = 'flex';
}

function closeModalLunasi() {
    document.getElementById('modalKonfirmasiLunasi').style.display = 'none';
}

function openModalTerima(actionUrl, gudangId = '') {
    document.getElementById('formTerimaBarang').setAttribute('action', actionUrl);

    let gudangSelect = document.getElementById('inputGudangTerima');
    let gudangHidden = document.getElementById('inputGudangTerimaHidden');
    let boxOtomatis = document.getElementById('boxGudangOtomatis');
    let labelOtomatis = document.getElementById('labelGudangOtomatis');
    let infoOtomatis = document.getElementById('infoGudangOtomatis');
    let infoManual = document.getElementById('infoGudangManual');

    // Reset semua opsi agar tampil terlebih dahulu
    Array.from(gudangSelect.options).forEach(option => {
        option.style.display = '';
    });

    if (gudangId) {
        let opt = gudangSelect.querySelector('option[value="' + gudangId + '"]');
        let isBandung = opt && opt.textContent.toLowerCase().includes('bandung');
        let wilayahId = opt ? opt.getAttribute('data-wilayah') : null;

        if (isBandung) {
            gudangSelect.classList.remove('hidden');
            if(boxOtomatis) boxOtomatis.classList.add('hidden');
            infoOtomatis.classList.remove('hidden');
            infoOtomatis.innerHTML = '<i class="fa-solid fa-circle-check mr-1"></i>Otomatis terpilih dari wilayah faktur (dapat diubah khusus Bandung).';
            infoManual.classList.add('hidden');
            gudangSelect.value = gudangId;
            gudangHidden.value = gudangId;
            
            // Sembunyikan opsi yang beda wilayah
            Array.from(gudangSelect.options).forEach(option => {
                if (option.value !== "" && option.getAttribute('data-wilayah') !== wilayahId) {
                    option.style.display = 'none';
                }
            });
        } else {
            gudangSelect.classList.add('hidden');
            if(boxOtomatis) boxOtomatis.classList.remove('hidden');
            if(labelOtomatis) labelOtomatis.textContent = opt ? opt.textContent.trim() : 'Gudang #' + gudangId;
            infoOtomatis.classList.remove('hidden');
            infoOtomatis.innerHTML = '<i class="fa-solid fa-circle-check mr-1"></i>Otomatis terisi dari wilayah faktur.';
            infoManual.classList.add('hidden');
            gudangSelect.value = gudangId;
            gudangHidden.value = gudangId;
        }
    } else {
        gudangSelect.classList.remove('hidden');
        if(boxOtomatis) boxOtomatis.classList.add('hidden');
        infoOtomatis.classList.add('hidden');
        infoManual.classList.remove('hidden');
        gudangSelect.value = "";
        gudangHidden.value = "";
    }

    document.getElementById('modalTerimaBarang').style.display = 'flex';
}

document.getElementById('inputGudangTerima').addEventListener('change', function() {
    document.getElementById('inputGudangTerimaHidden').value = this.value;
});

function closeModalTerima() {
    document.getElementById('modalTerimaBarang').style.display = 'none';
}

document.getElementById('inputFotoBarangTerima').addEventListener('change', function(e) {
    let files = e.target.files;
    let previewContainer = document.getElementById('previewFotoTerima');
    previewContainer.innerHTML = '';
    if (files && files.length > 0) {
        previewContainer.classList.remove('hidden');
        Array.from(files).forEach((file, index) => {
            if (file.type.startsWith('image/')) {
                let reader = new FileReader();
                reader.onload = function(evt) {
                    let imgDiv = document.createElement('div');
                    imgDiv.className = "w-10 h-10 rounded-lg border border-slate-200 bg-cover bg-center shrink-0 relative";
                    imgDiv.style.backgroundImage = `url('${evt.target.result}')`;
                    imgDiv.title = file.name;
                    imgDiv.innerHTML = `<span class="absolute -top-1 -right-1 w-3.5 h-3.5 rounded-full bg-emerald-600 text-white text-[8px] font-bold flex items-center justify-center border border-white shadow-2xs">${index + 1}</span>`;
                    previewContainer.appendChild(imgDiv);
                };
                reader.readAsDataURL(file);
            }
        });
    } else {
        previewContainer.classList.add('hidden');
    }
});

$(document).ready(function() {
    $.fn.dataTable.ext.errMode = 'none';

    window.tableFakturPemasok = $('#tabelFakturPemasok').DataTable({
        processing: true,
        serverSide: true,
        order: [[0, 'desc']],
        dom: 't',
        ajax: {
            url: "{{ route('faktur_pemasok.data_json') }}",
            type: "GET",
            data: function(d) {
                d.status = $('#filterStatusFakturSelect').val();
                d.nomor_po = $('#filterNomorPoSelect').val();
                d.kode_faktur = $('#filterKodeFakturInput').val();
            },
            error: function(xhr, error, code) {
                console.error("AJAX Faktur error:", error, code, xhr.responseText);
            }
        },
        columns: [
            { data: 0, name: 'kode_faktur', className: 'px-5 py-4 whitespace-nowrap' },
            { data: 1, name: 'nomor_faktur_toko', className: 'px-5 py-4' },
            { data: 2, name: 'purchase_order_id', orderable: false, className: 'px-5 py-4 whitespace-nowrap' },
            { data: 3, name: 'total_harga', className: 'px-5 py-4 whitespace-nowrap' },
            { data: 4, name: 'status_pembayaran', className: 'px-5 py-4' },
            { data: 5, name: 'status_penerimaan', className: 'px-5 py-4 whitespace-nowrap' },
            { data: 6, name: 'aksi', orderable: false, searchable: false, className: 'px-5 py-4 whitespace-nowrap' }
        ],
        createdRow: function(row, data, dataIndex) {
            $(row).addClass('hover:bg-slate-50/80 transition-colors');
        },
        language: {
            zeroRecords: '<div class="p-10 text-center"><div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center mx-auto text-xl mb-2"><i class="fa-solid fa-receipt"></i></div><h4 class="font-heading font-extrabold text-slate-900 text-sm">Belum Ada Supplier Invoice</h4><p class="text-xs text-slate-500 mt-1">Belum ada Supplier Invoice yang cocok dengan kriteria pencarian.</p></div>',
            processing: '<div class="py-6 flex items-center justify-center gap-2 text-emerald-700 font-bold text-xs"><i class="fa-solid fa-circle-notch fa-spin text-base"></i> Memuat data invoice...</div>'
        },
        drawCallback: function(settings) {
            const api = this.api();
            const info = api.page.info();
            
            if (info.recordsTotal === 0 || info.recordsDisplay === 0) {
                $('#fakturTableInfo').text('Tidak ada data invoice');
                $('#fakturTablePages').empty();
                return;
            }

            const start = info.start + 1;
            const end = info.end;
            const total = info.recordsDisplay;
            $('#fakturTableInfo').html(`Menampilkan <span class="font-bold text-slate-800">${start}</span> sampai <span class="font-bold text-slate-800">${end}</span> dari <span class="font-bold text-slate-800">${total}</span> faktur`);

            const $pagination = $('#fakturTablePages');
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
    $('#searchFakturInput').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            window.tableFakturPemasok.search(this.value).draw();
        }, 300);
    });

    // Prevent search form submit from triggering full-page reload
    $('#searchFakturInput').closest('form').on('submit', function(e) {
        e.preventDefault();
        window.tableFakturPemasok.search($('#searchFakturInput').val()).draw();
    });

    // Filter Status & Nomor PO Handler
    $('#filterStatusFakturSelect, #filterNomorPoSelect').on('change', function() {
        window.tableFakturPemasok.ajax.reload();
    });

    // Filter Kode Faktur Handler (Debounced)
    let kodeFakturTimeout = null;
    $('#filterKodeFakturInput').on('input', function() {
        clearTimeout(kodeFakturTimeout);
        kodeFakturTimeout = setTimeout(() => {
            window.tableFakturPemasok.ajax.reload();
        }, 300);
    });

    // Tombol Reset Filter Handler
    $('#btnResetFilter').on('click', function() {
        $('#searchFakturInput').val('');
        $('#filterStatusFakturSelect').val('');
        $('#filterNomorPoSelect').val('');
        $('#filterKodeFakturInput').val('');
        window.tableFakturPemasok.search('').ajax.reload();
    });
});
</script>
@endsection

