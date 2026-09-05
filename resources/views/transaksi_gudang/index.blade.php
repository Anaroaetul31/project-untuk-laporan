@extends('layouts.app')

@section('title', 'Transaksi Gudang - Stoknesia')

@section('content')
<!-- Page Header Component -->
<x-page-header 
    title="Transaksi Gudang" 
    subtitle="Riwayat pencatatan barang masuk, barang keluar, dan pindah gudang.">
    <x-slot:actions>
        <a href="{{ route('transaksi_gudang.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs rounded-xl shadow-md transition-all cursor-pointer inline-block">
            Catat Barang Masuk / Keluar
        </a>
    </x-slot:actions>
</x-page-header>



<!-- Clean Balanced Metric Summary Bar (100% Simple Everyday Indonesian & Perfectly Aligned) -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-7 divide-y sm:divide-y-0 sm:divide-x divide-slate-100">
        
        <!-- Segment 1: Total Stok -->
        <div class="p-2.5 sm:p-3 xl:p-3.5 flex items-center gap-2 sm:gap-2.5 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-8 h-8 rounded-lg sm:rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/80 flex items-center justify-center text-xs sm:text-sm font-bold shrink-0">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>
            <div class="min-w-0 flex-1">
                <span class="text-[9px] sm:text-[10px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-0.5">TOTAL STOK</span>
                <p class="font-heading font-extrabold text-sm sm:text-base xl:text-lg text-slate-900 tracking-tight leading-tight my-0.5">
                    {{ number_format($totalStok ?? 0, 0, ',', '.') }} <span class="text-[10px] sm:text-xs font-semibold text-slate-500">Unit</span>
                </p>
            </div>
        </div>

        <!-- Segment 2: Stok Menipis -->
        <div class="p-2.5 sm:p-3 xl:p-3.5 flex items-center gap-2 sm:gap-2.5 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-8 h-8 rounded-lg sm:rounded-xl bg-amber-50 text-amber-700 border border-amber-200/80 flex items-center justify-center text-xs sm:text-sm font-bold shrink-0">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div class="min-w-0 flex-1">
                <span class="text-[9px] sm:text-[10px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-0.5">STOK MENIPIS</span>
                <p class="font-heading font-extrabold text-sm sm:text-base xl:text-lg text-slate-900 tracking-tight leading-tight my-0.5">
                    {{ number_format($stokMenipisCount ?? 0, 0, ',', '.') }} <span class="text-[10px] sm:text-xs font-semibold text-slate-500">Barang</span>
                </p>
                <span class="text-[9px] sm:text-[10px] font-bold text-amber-600 block leading-tight">Hampir Habis</span>
            </div>
        </div>

        <!-- Segment 3: Barang Masuk Hari Ini -->
        <div class="p-2.5 sm:p-3 xl:p-3.5 flex items-center gap-2 sm:gap-2.5 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-8 h-8 rounded-lg sm:rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/80 flex items-center justify-center text-xs sm:text-sm font-bold shrink-0">
                <i class="fa-solid fa-arrow-down flex-none"></i>
            </div>
            <div class="min-w-0 flex-1">
                <span class="text-[9px] sm:text-[10px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-0.5">BARANG MASUK</span>
                <p class="font-heading font-extrabold text-sm sm:text-base xl:text-lg text-slate-900 tracking-tight leading-tight my-0.5">
                    {{ number_format($mutasiMasukHariIni ?? 0, 0, ',', '.') }} <span class="text-[10px] sm:text-xs font-semibold text-slate-500">Unit</span>
                </p>
                <span class="text-[9px] sm:text-[10px] font-bold text-emerald-600 block leading-tight">Masuk Hari Ini</span>
            </div>
        </div>

        <!-- Segment 4: Barang Keluar Hari Ini -->
        <div class="p-2.5 sm:p-3 xl:p-3.5 flex items-center gap-2 sm:gap-2.5 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-8 h-8 rounded-lg sm:rounded-xl bg-rose-50 text-rose-700 border border-rose-200/80 flex items-center justify-center text-xs sm:text-sm font-bold shrink-0">
                <i class="fa-solid fa-arrow-up flex-none"></i>
            </div>
            <div class="min-w-0 flex-1">
                <span class="text-[9px] sm:text-[10px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-0.5">BARANG KELUAR</span>
                <p class="font-heading font-extrabold text-sm sm:text-base xl:text-lg text-slate-900 tracking-tight leading-tight my-0.5">
                    {{ number_format($mutasiKeluarHariIni ?? 0, 0, ',', '.') }} <span class="text-[10px] sm:text-xs font-semibold text-slate-500">Unit</span>
                </p>
                <span class="text-[9px] sm:text-[10px] font-bold text-rose-600 block leading-tight">Keluar Hari Ini</span>
            </div>
        </div>

        <!-- Segment 5: Pindah Gudang Hari Ini -->
        <div class="p-2.5 sm:p-3 xl:p-3.5 flex items-center gap-2 sm:gap-2.5 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-8 h-8 rounded-lg sm:rounded-xl bg-sky-50 text-sky-700 border border-sky-200/80 flex items-center justify-center text-xs sm:text-sm font-bold shrink-0">
                <i class="fa-solid fa-right-left"></i>
            </div>
            <div class="min-w-0 flex-1">
                <span class="text-[9px] sm:text-[10px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-0.5">PINDAH GUDANG</span>
                <p class="font-heading font-extrabold text-sm sm:text-base xl:text-lg text-slate-900 tracking-tight leading-tight my-0.5">
                    {{ number_format($mutasiPindahHariIni ?? 0, 0, ',', '.') }} <span class="text-[10px] sm:text-xs font-semibold text-slate-500">Unit</span>
                </p>
                <span class="text-[9px] sm:text-[10px] font-bold text-sky-600 block leading-tight">Pindah Hari Ini</span>
            </div>
        </div>

        <!-- Segment 6: Belum Cetak Barcode -->
        <div class="p-2.5 sm:p-3 xl:p-3.5 flex items-center gap-2 sm:gap-2.5 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-8 h-8 rounded-lg sm:rounded-xl bg-purple-50 text-purple-700 border border-purple-200/80 flex items-center justify-center text-xs sm:text-sm font-bold shrink-0">
                <i class="fa-solid fa-barcode"></i>
            </div>
            <div class="min-w-0 flex-1">
                <span class="text-[9px] sm:text-[10px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-0.5">BELUM CETAK QR</span>
                <p class="font-heading font-extrabold text-sm sm:text-base xl:text-lg text-slate-900 tracking-tight leading-tight my-0.5">
                    {{ number_format($belmCetakBarcodeCount ?? 0, 0, ',', '.') }} <span class="text-[10px] sm:text-xs font-semibold text-slate-500">Unit</span>
                </p>
                <span class="text-[9px] sm:text-[10px] font-bold text-purple-600 block leading-tight">Menunggu Label QR</span>
            </div>
        </div>

        <!-- Segment 7: Belum Terpasang -->
        <div class="p-2.5 sm:p-3 xl:p-3.5 flex items-center gap-2 sm:gap-2.5 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-8 h-8 rounded-lg sm:rounded-xl bg-teal-50 text-teal-700 border border-teal-200/80 flex items-center justify-center text-xs sm:text-sm font-bold shrink-0">
                <i class="fa-solid fa-tower-cell"></i>
            </div>
            <div class="min-w-0 flex-1">
                <span class="text-[9px] sm:text-[10px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-0.5">BELUM TERPASANG</span>
                <p class="font-heading font-extrabold text-sm sm:text-base xl:text-lg text-slate-900 tracking-tight leading-tight my-0.5">
                    {{ number_format($belmTerpasangCount ?? 0, 0, ',', '.') }} <span class="text-[10px] sm:text-xs font-semibold text-slate-500">Unit</span>
                </p>
                <span class="text-[9px] sm:text-[10px] font-bold text-teal-600 block leading-tight">Belum ke Pelanggan</span>
            </div>
        </div>

    </div>
</div>

<!-- Filter and Search for Daftar Unit Aset Menunggu Cetak QR Code -->
<x-search-filter 
    :action="route('transaksi_gudang.index')"
    placeholder="Cari kode aset, nama barang, gudang, atau nomor PO..."
    searchName="search_qr"
    searchId="inputSearchQr"
    oninput="filterQrRows()"
    filterName="gudang_qr"
    filterId="selectGudangQr"
    onchange="filterQrRows(); this.form.submit();"
    filterLabel="Filter Lokasi Gudang"
    allLabel="Semua Gudang"
    :options="$gudangList->pluck('nama_gudang', 'id')->toArray()"
/>

<!-- SECTION 1: Daftar Unit Aset Menunggu Cetak QR Code (Di Atas) -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2.5">
            <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-pulse"></span>
            <h3 class="font-heading font-extrabold text-slate-900 text-sm">Daftar Unit Aset Menunggu Cetak Stiker QR Code</h3>
        </div>
        @if(isset($unprintedAsets) && $unprintedAsets->count() > 0)
            <div class="flex items-center gap-2.5">
                <span class="px-2.5 py-1 bg-amber-50 text-amber-700 border border-amber-200/80 text-xs font-bold rounded-lg shadow-2xs">
                    {{ $unprintedAsets->count() }} Unit Belum Cetak QR
                </span>
                <a href="{{ route('aset.cetak_qr', ['ids' => implode(',', $unprintedAsets->pluck('id')->toArray())]) }}" class="px-3.5 py-1.5 bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border border-emerald-200/90 hover:border-emerald-600 font-extrabold text-xs rounded-xl shadow-2xs hover:shadow-md transition-all duration-200 inline-flex items-center gap-2 cursor-pointer active:scale-95 group btn-cetak-barcode-modal">
                    <i class="fa-solid fa-print text-xs text-emerald-600 group-hover:text-white transition-colors"></i>
                    <span>Cetak Semua QR Code ({{ $unprintedAsets->count() }})</span>
                </a>
            </div>
        @else
            <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200/80 text-xs font-bold rounded-lg inline-flex items-center gap-1.5">
                <i class="fa-solid fa-circle-check text-xs text-emerald-600"></i>
                <span>Semua QR Code Sudah Dicetak</span>
            </span>
        @endif
    </div>

    <x-table :headers="['KODE ASET / QR CODE', 'NAMA BARANG', 'GUDANG LOKASI', 'PO / FAKTUR ASAL', 'STATUS PELABELAN', 'AKSI CETAK']">
        @forelse($unprintedAsets as $aset)
            <tr class="hover:bg-slate-50/80 transition-colors row-unprinted-qr" data-gudang="{{ $aset->gudang_id }}" data-search="{{ strtolower($aset->kode_aset . ' ' . $aset->qr_code . ' ' . $aset->nama_aset . ' ' . ($aset->gudang->nama_gudang ?? '') . ' ' . ($aset->purchaseOrder->kode_po ?? '')) }}">
                <td class="px-5 py-4 whitespace-nowrap">
                    <div class="font-mono font-extrabold text-slate-900 text-xs">{{ $aset->kode_aset }}</div>
                    <div class="inline-flex items-center gap-1.5 text-[10px] font-mono font-bold text-emerald-800 bg-emerald-50 border border-emerald-200/80 px-2 py-0.5 rounded-md mt-0.5">
                        <i class="fa-solid fa-qrcode text-[9px] text-emerald-600"></i>
                        <span>{{ $aset->qr_code }}</span>
                    </div>
                </td>
                <td class="px-5 py-4 font-bold text-slate-900 text-xs">
                    {{ $aset->nama_aset }}
                </td>
                <td class="px-5 py-4 text-xs font-semibold text-slate-600 whitespace-nowrap">
                    <i class="fa-solid fa-warehouse text-emerald-600 me-1"></i>
                    {{ $aset->gudang->nama_gudang ?? 'Gudang Utama' }}
                </td>
                <td class="px-5 py-4 whitespace-nowrap text-xs font-medium text-slate-600">
                    @if($aset->fakturPemasok && $aset->fakturPemasok->nomor_faktur)
                        <span class="font-mono font-bold text-slate-800 bg-slate-100 px-2 py-0.5 rounded border border-slate-200">
                            {{ $aset->fakturPemasok->nomor_faktur }}
                        </span>
                    @elseif($aset->purchaseOrder && $aset->purchaseOrder->kode_po)
                        <span class="font-mono font-bold text-slate-800 bg-slate-100 px-2 py-0.5 rounded border border-slate-200">
                            {{ $aset->purchaseOrder->kode_po }}
                        </span>
                    @else
                        <span class="text-slate-400 font-medium italic">- Non PO -</span>
                    @endif
                </td>
                <td class="px-5 py-4 whitespace-nowrap">
                    <span class="px-2.5 py-1 bg-amber-50/90 text-amber-700 border border-amber-200/80 text-[11px] font-bold rounded-lg inline-flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                        Belum Cetak QR
                    </span>
                </td>
                <td class="px-5 py-4 whitespace-nowrap">
                    <a href="{{ route('aset.cetak_qr', ['ids' => $aset->id]) }}" class="px-3.5 py-1.5 bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border border-emerald-200/90 hover:border-emerald-600 font-extrabold text-xs rounded-xl shadow-2xs hover:shadow-md transition-all duration-200 inline-flex items-center gap-1.5 cursor-pointer active:scale-95 group btn-cetak-barcode-modal">
                        <i class="fa-solid fa-print text-xs text-emerald-600 group-hover:text-white transition-colors"></i>
                        <span>Cetak QR Code</span>
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="px-5 py-8 text-center text-slate-400">
                    <div class="flex flex-col items-center justify-center space-y-1">
                        <i class="fa-solid fa-circle-check text-2xl text-emerald-500 mb-1"></i>
                        <p class="font-bold text-xs text-slate-700">Tidak ada antrean cetak QR Code</p>
                        <p class="text-[11px] text-slate-500">Semua unit aset yang diterima telah ditempeli stiker QR Code.</p>
                    </div>
                </td>
            </tr>
        @endforelse
    </x-table>
</div>

<!-- Filter and Search -->
<x-search-filter 
    :action="route('transaksi_gudang.index')"
    placeholder="Cari kode catatan, barang, gudang, atau keterangan..."
    filterLabel="Filter Jenis Transaksi"
    :options="[
        'MASUK' => 'Barang Masuk',
        'KELUAR' => 'Barang Keluar',
        'PINDAH' => 'Pindah Gudang'
    ]"
/>

<!-- SECTION 2: Table Card Component for Warehouse Transactions (WT) (Riwayat Catatan Barang) -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
            <h3 class="font-heading font-extrabold text-slate-900 text-sm">Riwayat Catatan Barang</h3>
        </div>
        <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-xs font-bold border border-slate-200">
            Total {{ $transaksiGudang->total() }} Catatan
        </span>
    </div>

    <x-table :headers="['KODE CATATAN', 'GUDANG', 'TANGGAL', 'JENIS PERGERAKAN', 'JUMLAH ITEM', 'CATATAN / ALASAN', 'AKSI']">
        @forelse($transaksiGudang as $t)
            <tr class="hover:bg-slate-50/80 transition-colors">
                <td class="px-5 py-4 whitespace-nowrap">
                    <span class="px-2.5 py-1 rounded-md bg-slate-100/90 text-slate-700 font-mono text-xs font-bold border border-slate-200/80 shadow-2xs">
                        {{ $t->kode_transaksi }}
                    </span>
                </td>
                <td class="px-5 py-4 font-bold text-slate-900 whitespace-nowrap">
                    @if($t->jenis_transaksi === 'PINDAH')
                        <div class="flex items-center gap-1.5 text-xs">
                            <span class="font-bold text-slate-800">{{ ucwords(strtolower($t->gudang->nama_gudang ?? 'Gudang Asal')) }}</span>
                            <span class="text-xs text-sky-600 font-bold">➔</span>
                            <span class="font-bold text-sky-700">{{ ucwords(strtolower($t->gudangTujuan->nama_gudang ?? 'Gudang Tujuan')) }}</span>
                        </div>
                    @else
                        {{ ucwords(strtolower($t->gudang->nama_gudang ?? 'Gudang Utama')) }}
                    @endif
                </td>
                <td class="px-5 py-4 text-xs font-medium text-slate-600 whitespace-nowrap">
                    {{ \Carbon\Carbon::parse($t->tanggal_transaksi)->locale('id')->translatedFormat('d F Y H:i') }}
                </td>
                <td class="px-5 py-4 whitespace-nowrap">
                    @php
                        $ketLower = strtolower($t->keterangan ?? '');
                        $isRusak = str_contains($ketLower, 'rusak');
                        $isMaintenance = str_contains($ketLower, 'maintenance');
                        $isKembali = str_contains($ketLower, 'pengembalian') || str_contains($ketLower, 'retur') || str_contains($ketLower, 'kembali');
                        $isPasang = str_contains($ketLower, 'pemasangan') || str_contains($ketLower, 'pelanggan') || str_contains($ketLower, 'pasang');
                    @endphp

                    @if($t->jenis_transaksi === 'PINDAH' || str_contains($t->keterangan, 'Pindah Stok'))
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 border border-sky-200/80 text-xs font-bold shadow-2xs">
                            <i class="fa-solid fa-right-left text-[11px] text-sky-600"></i>
                            <span>Pindah Gudang</span>
                        </span>
                    @elseif($t->jenis_transaksi === 'MASUK')
                        @if($isRusak)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-50 text-rose-800 border border-rose-300/80 text-xs font-bold shadow-2xs">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                <span>Barang Masuk (Rusak)</span>
                            </span>
                        @elseif($isMaintenance)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-50 text-amber-800 border border-amber-300/80 text-xs font-bold shadow-2xs">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                <span>Barang Masuk (Maintenance)</span>
                            </span>
                        @elseif($isKembali)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-sky-50 text-sky-800 border border-sky-300/80 text-xs font-bold shadow-2xs">
                                <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                                <span>Barang Masuk (Pengembalian)</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-300/80 text-xs font-bold shadow-2xs">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                <span>Barang Masuk</span>
                            </span>
                        @endif
                    @else
                        @if($isPasang)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-50 text-rose-800 border border-rose-300/80 text-xs font-bold shadow-2xs">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                <span>Barang Keluar (Pemasangan)</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-50/70 text-rose-700 border border-rose-200/80 text-xs font-bold shadow-2xs">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                <span>Barang Keluar</span>
                            </span>
                        @endif
                    @endif
                </td>
                <td class="px-5 py-4 whitespace-nowrap">
                    <span class="font-heading font-extrabold text-slate-900 text-xs px-2.5 py-1 bg-slate-100 rounded-lg border border-slate-200">
                        {{ $t->detailItems->count() }} Jenis Item ({{ $t->detailItems->sum('jumlah') }} Unit)
                    </span>
                </td>
                <td class="px-5 py-4 text-xs font-medium text-slate-700 max-w-xs sm:max-w-sm whitespace-normal break-words" title="{{ $t->keterangan }}">
                    @if($isRusak)
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-rose-50 text-rose-800 border border-rose-200 text-[10px] font-extrabold me-1 shadow-2xs whitespace-nowrap">
                            <i class="fa-solid fa-triangle-exclamation text-[9px] text-rose-600"></i> RUSAK
                        </span>
                        <span class="text-rose-950 font-semibold">{{ $t->keterangan }}</span>
                    @elseif($isMaintenance)
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-extrabold me-1 shadow-2xs whitespace-nowrap">
                            <i class="fa-solid fa-screwdriver-wrench text-[9px] text-amber-600"></i> MAINTENANCE
                        </span>
                        <span class="text-amber-950 font-semibold">{{ $t->keterangan }}</span>
                    @elseif($isKembali)
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-sky-50 text-sky-800 border border-sky-200 text-[10px] font-extrabold me-1 shadow-2xs whitespace-nowrap">
                            <i class="fa-solid fa-arrow-rotate-left text-[9px] text-sky-600"></i> RETUR
                        </span>
                        <span class="text-slate-800 font-medium">{{ $t->keterangan }}</span>
                    @elseif($t->jenis_transaksi === 'KELUAR')
                        @if($isPasang)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-rose-50 text-rose-800 border border-rose-200 text-[10px] font-extrabold me-1 shadow-2xs whitespace-nowrap">
                                <i class="fa-solid fa-tower-cell text-[9px] text-rose-600"></i> PEMASANGAN
                            </span>
                            <span class="text-slate-800 font-semibold">{{ $t->keterangan ?: 'Pemasangan / Pengeluaran Aset Lapangan' }}</span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 border border-slate-200 text-[10px] font-extrabold me-1 shadow-2xs whitespace-nowrap">
                                <i class="fa-solid fa-arrow-up text-[9px] text-slate-500"></i> KELUAR
                            </span>
                            <span class="text-slate-800 font-medium">{{ $t->keterangan ?: 'Transaksi Gudang KELUAR' }}</span>
                        @endif
                    @elseif($t->jenis_transaksi === 'PINDAH')
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-sky-50 text-sky-800 border border-sky-200 text-[10px] font-extrabold me-1 shadow-2xs whitespace-nowrap">
                            <i class="fa-solid fa-right-left text-[9px] text-sky-600"></i> PINDAH
                        </span>
                        <span class="text-slate-800 font-medium">{{ $t->keterangan }}</span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-extrabold me-1 shadow-2xs whitespace-nowrap">
                            <i class="fa-solid fa-arrow-down text-[9px] text-emerald-600"></i> MASUK
                        </span>
                        <span class="text-slate-800 font-medium">{{ $t->keterangan ?: '-' }}</span>
                    @endif
                </td>
                <td class="px-5 py-4 whitespace-nowrap">
                    <div class="flex items-center gap-1.5">
                        <a href="{{ route('transaksi_gudang.show', $t->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200/80 text-[11px] font-bold transition-all duration-200 shadow-2xs whitespace-nowrap cursor-pointer" title="Lihat Detail Transaksi">
                            <i class="fa-solid fa-eye text-xs"></i>
                        </a>
                        <form action="{{ route('transaksi_gudang.destroy', $t->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi gudang {{ $t->kode_transaksi }}? Stok barang akan disesuaikan kembali secara otomatis.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100/90 hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200/80 hover:border-rose-200 text-[11px] font-bold transition-all duration-200 shadow-2xs whitespace-nowrap cursor-pointer" title="Hapus Transaksi Gudang">
                                <i class="fa-solid fa-trash-can text-xs"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="px-5 py-12 text-center text-slate-400">
                    <div class="max-w-xs mx-auto text-center space-y-2">
                        <h4 class="font-heading font-extrabold text-slate-900 text-sm">Belum Ada Transaksi Gudang</h4>
                        <p class="text-xs text-slate-500">Gunakan form di atas untuk mencatat pergerakan barang masuk atau keluar.</p>
                    </div>
                </td>
            </tr>
        @endforelse
    </x-table>

    @if($transaksiGudang->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $transaksiGudang->links() }}
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
// Data master barang
const allBarangList = @json($barangList);

// Data stok barang di tiap gudang dari backend
const dataStokGudang = @json($gudangList->mapWithKeys(function($g) {
    return [$g->id => $g->barangs->mapWithKeys(function($b) {
        return [$b->id => [
            'stok' => $b->pivot->stok,
            'satuan' => $b->satuan ?: 'Unit'
        ]];
    })];
}));

function getActiveGudangId() {
    let jenis = $('input[name="jenis_transaksi"]:checked').val();
    if (jenis === 'PINDAH') {
        return $('#selectGudangAsalPindah').val();
    } else {
        return $('#selectGudangStandard').val();
    }
}

function renderItemOptions(selectEl) {
    const gudangId = getActiveGudangId();
    const jenis = $('input[name="jenis_transaksi"]:checked').val();
    const currentVal = $(selectEl).val();

    if (!gudangId) {
        $(selectEl).html('<option value="">-- Pilih Gudang Terlebih Dahulu --</option>').val('');
        return;
    }

    const gudangStok = dataStokGudang[gudangId] || {};
    let html = '<option value="">Pilih Barang...</option>';
    let validCount = 0;

    allBarangList.forEach(b => {
        const bStokInfo = gudangStok[b.id];
        
        // HANYA tampilkan barang jika barang tersebut terdaftar/ada di gudang yang dipilih ini
        if (bStokInfo !== undefined) {
            const currentStok = parseInt(bStokInfo.stok, 10);
            const satuan = bStokInfo.satuan || b.satuan || 'Unit';

            if (jenis === 'KELUAR' || jenis === 'PINDAH') {
                if (currentStok > 0) {
                    validCount++;
                    html += `<option value="${b.id}">${b.kode_barang} - ${b.nama_barang} (Stok: ${currentStok} ${satuan})</option>`;
                }
            } else {
                validCount++;
                html += `<option value="${b.id}">${b.kode_barang} - ${b.nama_barang} (Stok: ${currentStok} ${satuan})</option>`;
            }
        }
    });

    if (validCount === 0) {
        if (jenis === 'KELUAR' || jenis === 'PINDAH') {
            html = '<option value="">-- Tidak ada barang ber-stok di gudang ini --</option>';
        } else {
            html = '<option value="">-- Tidak ada barang terdaftar di gudang ini --</option>';
        }
    }

    $(selectEl).html(html);

    if (currentVal && $(selectEl).find(`option[value="${currentVal}"]`).length > 0) {
        $(selectEl).val(currentVal);
    } else {
        $(selectEl).val('');
    }
}

function filterBarangByGudang() {
    $('.select-barang-wt').each(function() {
        renderItemOptions(this);
        updateStokHelper(this);
    });
}

function updateStokHelper(selectEl) {
    const barangId = $(selectEl).val();
    const row = $(selectEl).closest('.item-wt-row');
    const helperDiv = row.find('.stok-info-helper');
    const valSpan = row.find('.val-stok');
    const inputJumlah = row.find('.input-jumlah-wt');

    if (!barangId) {
        helperDiv.addClass('hidden');
        inputJumlah.removeAttr('max');
        return;
    }

    const gudangId = getActiveGudangId();

    if (!gudangId) {
        valSpan.text('Pilih gudang asal terlebih dahulu').removeClass('text-emerald-600').addClass('text-amber-600');
        helperDiv.removeClass('hidden');
        inputJumlah.removeAttr('max');
        return;
    }

    const gudangData = dataStokGudang[gudangId] || {};
    const barangData = gudangData[barangId];

    if (barangData) {
        const stok = parseInt(barangData.stok, 10);
        const satuan = barangData.satuan;
        valSpan.text(`${stok} ${satuan}`).removeClass('text-amber-600').addClass('text-emerald-600');
        helperDiv.removeClass('hidden');
        
        let jenis = $('input[name="jenis_transaksi"]:checked').val();
        if (jenis === 'KELUAR' || jenis === 'PINDAH') {
            inputJumlah.attr('max', stok);
        } else {
            inputJumlah.removeAttr('max');
        }
    } else {
        valSpan.text('0 (Barang belum terdaftar di gudang ini)').removeClass('text-emerald-600').addClass('text-amber-600');
        helperDiv.removeClass('hidden');
        
        let jenis = $('input[name="jenis_transaksi"]:checked').val();
        if (jenis === 'KELUAR' || jenis === 'PINDAH') {
            inputJumlah.attr('max', 0);
        } else {
            inputJumlah.removeAttr('max');
        }
    }
}

// Trigger update stok & filter pada seluruh item saat gudang diubah
$(document).on('change', '#selectGudangStandard, #selectGudangAsalPindah', function() {
    filterBarangByGudang();
});

// Trigger update stok & filter saat jenis transaksi berubah
$(document).on('change', 'input[name="jenis_transaksi"]', function() {
    filterBarangByGudang();
});

function toggleFormWT() {
    let $form = $('#cardFormWT');
    if ($form.hasClass('hidden')) {
        $form.removeClass('hidden');
        filterBarangByGudang();
        $form[0].scrollIntoView({ behavior: 'smooth' });
    } else {
        $form.addClass('hidden');
    }
}

function openModalTambahWT() {
    toggleFormWT();
}

function closeModalTambahWT() {
    $('#cardFormWT').addClass('hidden');
}

function toggleFormPindahGudang() {
    let jenis = $('input[name="jenis_transaksi"]:checked').val();
    
    if (jenis === 'PINDAH') {
        $('#rowPemasanganAset').addClass('hidden');
        $('#rowStandardGudang').addClass('hidden');
        $('#selectGudangStandard').removeAttr('required').attr('disabled', true);
        
        $('#rowPindahGudangCard').removeClass('hidden');
        $('#selectGudangAsalPindah').attr('name', 'gudang_id').attr('required', true).removeAttr('disabled');
        $('#selectGudangTujuan').attr('required', true).removeAttr('disabled');
        
        $('#titleHeaderForm').text('PINDAHKAN STOK ANTARE GUDANG (MUTASI)');
        $('#subtitleHeaderForm').text('Mutasi barang otomatis dari gudang asal ke gudang tujuan');
        
        $('#btnSubmitTrx').attr('class', 'px-6 py-2.5 bg-gradient-to-r from-sky-600 to-blue-600 hover:from-sky-500 hover:to-blue-500 text-white font-bold text-xs rounded-xl shadow-md transition-all cursor-pointer').text('Simpan Pindahan Stok');
    } else if (jenis === 'KELUAR') {
        $('#rowPemasanganAset').removeClass('hidden');
        $('#rowPindahGudangCard').addClass('hidden');
        $('#selectGudangAsalPindah').removeAttr('name').removeAttr('required').attr('disabled', true).val('');
        $('#selectGudangTujuan').removeAttr('required').attr('disabled', true).val('');
        
        $('#rowStandardGudang').removeClass('hidden bg-emerald-50/50 border-emerald-200/60').addClass('bg-rose-50/50 border-rose-200/60');
        $('#borderHeaderCard').attr('class', 'flex items-center justify-between border-b border-rose-100 pb-2');
        $('#titleStandardCard').attr('class', 'text-xs font-bold text-rose-800').text('Alokasi Barang Keluar');
        $('#subtitleStandardCard').attr('class', 'text-[11px] text-rose-600 font-medium').text('Pengurangan Otomatis Dari Stok Gudang');
        $('#labelGudangStandard').html('Gudang Pengeluaran <span class="text-rose-500">*</span>');
        $('#selectGudangStandard').attr('name', 'gudang_id').attr('required', true).removeAttr('disabled');
        
        $('#titleHeaderForm').text('CATAT BARANG KELUAR & PEMASANGAN ASET LAPANGAN');
        $('#subtitleHeaderForm').text('Pengeluaran / pemakaian / pemasangan aset dari gudang');
        
        $('#btnSubmitTrx').attr('class', 'px-6 py-2.5 bg-gradient-to-r from-rose-600 to-pink-600 hover:from-rose-500 hover:to-pink-500 text-white font-bold text-xs rounded-xl shadow-md transition-all cursor-pointer').text('Simpan Barang Keluar & Pemasangan');
    } else {
        // MASUK
        $('#rowPemasanganAset').addClass('hidden');
        $('#rowPindahGudangCard').addClass('hidden');
        $('#selectGudangAsalPindah').removeAttr('name').removeAttr('required').attr('disabled', true).val('');
        $('#selectGudangTujuan').removeAttr('required').attr('disabled', true).val('');
        
        $('#rowStandardGudang').removeClass('hidden bg-rose-50/50 border-rose-200/60').addClass('bg-emerald-50/50 border-emerald-200/60');
        $('#borderHeaderCard').attr('class', 'flex items-center justify-between border-b border-emerald-100 pb-2');
        $('#titleStandardCard').attr('class', 'text-xs font-bold text-emerald-800').text('Alokasi Barang Masuk');
        $('#subtitleStandardCard').attr('class', 'text-[11px] text-emerald-600 font-medium').text('Penambahan Otomatis Ke Stok Gudang');
        $('#labelGudangStandard').html('Gudang Penerimaan <span class="text-rose-500">*</span>');
        $('#selectGudangStandard').attr('name', 'gudang_id').attr('required', true).removeAttr('disabled');
        
        $('#titleHeaderForm').text('CATAT BARANG MASUK KE GUDANG');
        $('#subtitleHeaderForm').text('Penambahan stok persediaan fisik ke gudang');
        
        $('#btnSubmitTrx').attr('class', 'px-6 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs rounded-xl shadow-md transition-all cursor-pointer').text('Simpan Barang Masuk');
    }

    filterBarangByGudang();
}

function tambahBarisItemWT() {
    let html = `
        <div class="flex flex-col gap-1 p-3 bg-slate-50 rounded-xl border border-slate-200 item-wt-row">
            <div class="flex items-center gap-2">
                <div class="flex-1">
                    <select name="barang_id[]" onchange="updateStokHelper(this)" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 cursor-pointer select-barang-wt" required>
                    </select>
                </div>
                <div class="w-28">
                    <input type="number" name="jumlah[]" value="1" min="1" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs font-bold text-slate-900 text-center input-jumlah-wt" placeholder="Jumlah" required>
                </div>
                <div class="w-8 flex justify-center">
                    <button type="button" onclick="hapusBarisItemWT(this)" class="w-7 h-7 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 flex items-center justify-center transition-all text-xs font-bold cursor-pointer" title="Hapus Baris">
                        <i class="fa-solid fa-trash-can text-xs"></i>
                    </button>
                </div>
            </div>
            <div class="stok-info-helper text-[11px] font-semibold text-slate-500 pl-1 hidden">
                Stok tersedia: <span class="text-slate-700 font-bold val-stok">0</span>
            </div>
        </div>
    `;
    let $newRow = $(html);
    $('#containerItemWT').append($newRow);
    const selectEl = $newRow.find('.select-barang-wt')[0];
    renderItemOptions(selectEl);
    updateStokHelper(selectEl);
}

function hapusBarisItemWT(btn) {
    if ($('.item-wt-row').length > 1) {
        $(btn).closest('.item-wt-row').remove();
    } else {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'warning',
                title: 'Minimal 1 Item',
                text: 'Transaksi harus memiliki minimal 1 item barang!',
                confirmButtonText: 'OK',
                confirmButtonColor: '#f59e0b',
                customClass: {
                    popup: 'rounded-2xl',
                    title: 'text-base font-bold text-slate-800',
                    htmlContainer: 'text-xs text-slate-600 font-medium',
                    confirmButton: 'rounded-xl px-5 py-2 font-bold text-xs'
                }
            });
        } else if (window.showToast) {
            window.showToast('Transaksi harus memiliki minimal 1 item barang!', 'warning');
        } else {
            alert('Transaksi harus memiliki minimal 1 item barang!');
        }
    }
}

function filterQrRows() {
    const q = (document.getElementById('inputSearchQr')?.value || '').toLowerCase();
    const g = document.getElementById('selectGudangQr')?.value || '';
    
    document.querySelectorAll('.row-unprinted-qr').forEach(row => {
        const text = (row.getAttribute('data-search') || '').toLowerCase();
        const gudang = row.getAttribute('data-gudang') || '';
        const matchText = !q || text.includes(q);
        const matchGudang = !g || gudang === g;
        row.style.display = (matchText && matchGudang) ? '' : 'none';
    });
}
</script>
@endsection
