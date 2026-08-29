@extends('layouts.app')

@section('title', 'Data Barang (Master) - Stoknesia')

@section('content')
<!-- Page Header Component -->
<x-page-header 
    title="Master Data Barang" 
    subtitle="Katalog identitas resmi barang dan jenis satuan produk universal.">
    <x-slot:actions>
        <button type="button" data-bs-toggle="modal" data-bs-target="#modalTambahBarang" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5 flex items-center gap-2 cursor-pointer">
            <i class="fa-solid fa-plus text-xs"></i> Tambah Barang Baru
        </button>
    </x-slot:actions>
</x-page-header>

@php
    $totalBarangCount = count($barang ?? []);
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
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate h-5 leading-5 mb-0.5" title="Total Barang">TOTAL BARANG</span>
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
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate h-5 leading-5 mb-0.5" title="Jumlah Gudang">JUMLAH GUDANG</span>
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
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate h-5 leading-5 mb-0.5" title="Total Stok">TOTAL STOK</span>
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
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[11px] font-bold text-amber-800 uppercase tracking-wider block whitespace-nowrap truncate h-5 leading-5 mb-0.5" title="Belum Masuk Ke Gudang">BELUM MASUK GUDANG</span>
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

<!-- Filter Tabs & Quick Search Bar -->
<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 mb-6">
    <div class="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0">
        <a href="{{ route('barang.index') }}" class="px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all whitespace-nowrap inline-flex items-center gap-2 {{ !request('tipe_item') ? 'bg-slate-900 text-white shadow-md' : 'bg-white text-slate-600 border border-slate-200/80 hover:bg-slate-50' }}">
            <i class="fa-solid fa-list-check text-xs"></i>
            <span>Semua Barang</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ !request('tipe_item') ? 'bg-slate-700 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $totalBarangCount }}</span>
        </a>
        <a href="{{ route('barang.index', ['tipe_item' => 'aset']) }}" class="px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all whitespace-nowrap inline-flex items-center gap-2 {{ request('tipe_item') === 'aset' ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : 'bg-white text-indigo-700 border border-indigo-200/80 hover:bg-indigo-50/50' }}">
            <i class="fa-solid fa-qrcode text-xs"></i>
            <span>Aset Tetap</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ request('tipe_item') === 'aset' ? 'bg-indigo-500 text-white' : 'bg-indigo-50 text-indigo-700' }}">{{ $countAsetTetap ?? 0 }}</span>
        </a>
        <a href="{{ route('barang.index', ['tipe_item' => 'stok']) }}" class="px-4 py-2.5 rounded-xl text-xs font-extrabold transition-all whitespace-nowrap inline-flex items-center gap-2 {{ request('tipe_item') === 'stok' ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' : 'bg-white text-emerald-700 border border-emerald-200/80 hover:bg-emerald-50/50' }}">
            <i class="fa-solid fa-boxes-stacked text-xs"></i>
            <span>Aset Tidak Tetap</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ request('tipe_item') === 'stok' ? 'bg-emerald-500 text-white' : 'bg-emerald-50 text-emerald-700' }}">{{ $countAsetTidakTetap ?? 0 }}</span>
        </a>
    </div>

    <form action="{{ route('barang.index') }}" method="GET" class="relative w-full sm:w-72">
        @if(request('tipe_item'))
            <input type="hidden" name="tipe_item" value="{{ request('tipe_item') }}">
        @endif
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama atau kode barang..." class="w-full ps-10 pe-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 shadow-2xs transition-all">
        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-xs text-slate-400"></i>
    </form>
</div>

<!-- Main Content Card Component -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
    <!-- Table Component with Plain Dual Price Display (Harga Faktur Terakhir & Harga Rata-Rata) -->
    <x-table :headers="['Kode Barang', 'Nama Barang', 'Satuan', 'Harga Faktur Terakhir', 'Harga Rata-Rata', 'Lokasi Gudang', 'Status', 'Aksi']">
        @forelse($barang as $b)
            @php
                $totalFakturDiterima = \App\Models\DetailFakturPemasok::where('barang_id', $b->id)->sum('jumlah');
                $totalStokDiGudang = \App\Models\GudangBarang::where('barang_id', $b->id)->sum('stok');
                $stokTerpasang = \App\Models\Aset::where('barang_id', $b->id)->where('status', 'terpasang')->count();
                $stokKeluar = \App\Models\DetailTransaksiGudang::whereHas('transaksiGudang', function($q) {
                    $q->where('jenis_transaksi', 'KELUAR');
                })->where('barang_id', $b->id)->sum('jumlah');

                if ($totalFakturDiterima > 0) {
                    $stokBelumMasuk = max(0, $totalFakturDiterima - ($totalStokDiGudang + $stokTerpasang + $stokKeluar));
                } else {
                    $stokBelumMasuk = ($b->gudangs->count() == 0 && $stokTerpasang == 0) ? $b->stok : 0;
                }

                $hargaTerakhir = $b->harga_beli_terakhir ?? $b->harga_beli;
                $hargaRataRata = $b->harga_beli;
            @endphp
            <tr class="hover:bg-slate-50/80 transition-colors">
                <td class="px-5 py-4 whitespace-nowrap">
                    <span class="px-2.5 py-1 rounded-md bg-slate-100/90 text-slate-700 font-mono text-xs font-bold border border-slate-200/80 shadow-2xs">
                        {{ $b->kode_barang }}
                    </span>
                </td>
                <td class="px-5 py-4 font-bold text-slate-900">
                    {{ $b->nama_barang }}
                    <div class="mt-0.5">
                        @if(($b->tipe_item ?? 'stok') === 'aset')
                            <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 font-bold text-[9px] border border-indigo-200/80 inline-flex items-center gap-1">
                                <i class="fa-solid fa-qrcode text-[9px]"></i> Aset Tetap
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-bold text-[9px] border border-emerald-200/80 inline-flex items-center gap-1">
                                <i class="fa-solid fa-boxes-stacked text-[9px]"></i> Aset Tidak Tetap
                            </span>
                        @endif
                    </div>
                </td>
                <td class="px-5 py-4 whitespace-nowrap">
                    <span class="px-2.5 py-1 rounded-md bg-slate-100/90 text-slate-700 font-semibold text-xs border border-slate-200/80">
                        {{ $b->satuan }}
                    </span>
                </td>
                <!-- Harga Pembelian Terakhir (Asli Faktur) -->
                <td class="px-5 py-4 whitespace-nowrap">
                    <div class="font-mono font-bold text-slate-800 text-xs">
                        Rp {{ number_format($hargaTerakhir, 0, ',', '.') }}
                    </div>
                </td>
                <!-- Harga Rata-Rata -->
                <td class="px-5 py-4 whitespace-nowrap">
                    <div class="font-mono font-extrabold text-emerald-700 text-xs">
                        Rp {{ number_format($hargaRataRata, 0, ',', '.') }}
                    </div>
                </td>
                <td class="px-5 py-4 whitespace-nowrap">
                    <div class="flex flex-col space-y-1.5">
                        @if($b->gudangs->count() > 0)
                            @foreach($b->gudangs as $g)
                                <div class="text-[11px] font-semibold text-slate-700 bg-slate-100/90 px-2.5 py-1 rounded-md border border-slate-200/80 w-fit inline-flex items-center gap-1.5 shadow-2xs">
                                    <i class="fa-solid fa-warehouse text-[10px] text-slate-500"></i>
                                    <span>{{ ucwords(strtolower($g->nama_gudang)) }}</span>
                                    <span class="font-bold text-slate-900">({{ $g->pivot->stok }} {{ $b->satuan }})</span>
                                </div>
                            @endforeach
                        @endif

                        @if($stokTerpasang > 0)
                            <div class="text-[11px] font-semibold text-sky-800 bg-sky-50 px-2.5 py-1 rounded-md border border-sky-200/80 w-fit inline-flex items-center gap-1.5 shadow-2xs">
                                <i class="fa-solid fa-location-dot text-[10px] text-sky-600"></i>
                                <span>{{ $stokTerpasang }} {{ $b->satuan }} Terpasang di Pelanggan</span>
                            </div>
                        @endif

                        @if($stokBelumMasuk > 0 || ($b->gudangs->count() == 0 && $stokTerpasang == 0))
                            <div class="text-[11px] font-semibold text-amber-800 bg-amber-50/80 px-2.5 py-1 rounded-md border border-amber-200/60 w-fit inline-flex items-center gap-1.5 shadow-2xs">
                                <i class="fa-solid fa-triangle-exclamation text-[10px] text-amber-600"></i>
                                <span>{{ number_format($stokBelumMasuk > 0 ? $stokBelumMasuk : $b->stok, 0, ',', '.') }} {{ $b->satuan }} Belum Masuk Gudang</span>
                            </div>
                        @endif
                    </div>
                </td>
                <td class="px-5 py-4 whitespace-nowrap">
                    @if($stokBelumMasuk > 0 && $b->gudangs->count() > 0)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-amber-50/80 text-amber-800 font-semibold text-xs border border-amber-200/60">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                            Sebagian Belum Masuk Gudang
                        </span>
                    @elseif($b->gudangs->count() == 0 && $stokTerpasang == 0)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-amber-50/80 text-amber-800 font-semibold text-xs border border-amber-200/60">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                            Belum Masuk Ke Gudang
                        </span>
                    @elseif($b->stok <= 0 && $stokTerpasang > 0)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-sky-50/80 text-sky-800 font-semibold text-xs border border-sky-200/60">
                            <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                            Terpasang di Pelanggan
                        </span>
                    @elseif($b->stok <= 0)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-rose-50/80 text-rose-700 font-semibold text-xs border border-rose-200/60">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                            Stok Habis
                        </span>
                    @elseif($b->stok <= 5)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-amber-50/80 text-amber-800 font-semibold text-xs border border-amber-200/60">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                            Stok Menipis
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-emerald-50/80 text-emerald-800 font-semibold text-xs border border-emerald-200/60">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Tersedia di Gudang
                        </span>
                    @endif
                </td>
                <td class="px-5 py-4 whitespace-nowrap">
                    <div class="flex items-center gap-1.5">
                        <button type="button" data-bs-toggle="modal" data-bs-target="#modalPreviewBarang_{{ $b->id }}" class="group inline-flex items-center h-8 px-2.5 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200/80 text-[11px] font-bold transition-all duration-200 shadow-2xs cursor-pointer whitespace-nowrap" title="Preview Detail Barang">
                            <i class="fa-solid fa-eye text-xs shrink-0"></i>
                            <span class="max-w-0 opacity-0 ms-0 group-hover:max-w-40 group-hover:opacity-100 group-hover:ms-1.5 group-focus:max-w-40 group-focus:opacity-100 group-focus:ms-1.5 transition-all duration-200 overflow-hidden whitespace-nowrap">Detail</span>
                        </button>
                        <button type="button" data-bs-toggle="modal" data-bs-target="#modalEditBarang_{{ $b->id }}" class="group inline-flex items-center h-8 px-2.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 text-[11px] font-bold transition-all duration-200 shadow-2xs cursor-pointer whitespace-nowrap" title="Edit Master Barang">
                            <i class="fa-solid fa-pen-to-square text-xs shrink-0"></i>
                            <span class="max-w-0 opacity-0 ms-0 group-hover:max-w-40 group-hover:opacity-100 group-hover:ms-1.5 group-focus:max-w-40 group-focus:opacity-100 group-focus:ms-1.5 transition-all duration-200 overflow-hidden whitespace-nowrap">Edit</span>
                        </button>
                        <form action="{{ route('barang.destroy', $b->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang {{ $b->nama_barang }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="group inline-flex items-center h-8 px-2.5 rounded-lg bg-slate-100/90 hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200/80 hover:border-rose-200 text-[11px] font-bold transition-all duration-200 shadow-2xs cursor-pointer whitespace-nowrap" title="Hapus Barang">
                                <i class="fa-solid fa-trash-can text-xs shrink-0"></i>
                                <span class="max-w-0 opacity-0 ms-0 group-hover:max-w-40 group-hover:opacity-100 group-hover:ms-1.5 group-focus:max-w-40 group-focus:opacity-100 group-focus:ms-1.5 transition-all duration-200 overflow-hidden whitespace-nowrap">Hapus</span>
                            </button>
                        </form>
                    </div>

                    <!-- Modal Preview Detail Barang (Ultra Clean - Zero Overflow & Perfectly Aligned) -->
                    <div class="modal fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 overflow-y-auto" id="modalPreviewBarang_{{ $b->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog w-full max-w-xl my-auto relative z-10">
                            <div class="modal-content bg-white rounded-2xl border border-slate-200/80 shadow-2xl overflow-hidden transform transition-all text-left">
                                
                                <!-- Header Component -->
                                <div class="p-5 px-6 bg-white flex items-center justify-between border-b border-slate-100">
                                    <div class="flex items-center gap-3.5 min-w-0">
                                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/80 flex items-center justify-center text-base font-bold shrink-0">
                                            <i class="fa-solid fa-box"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <h4 class="font-heading font-extrabold text-slate-900 text-base truncate mb-0.5">{{ ucwords($b->nama_barang) }}</h4>
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-mono text-[10px] font-bold border border-slate-200/80">{{ $b->kode_barang }}</span>
                                                <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-bold text-[10px] border border-emerald-200/80">Satuan: {{ $b->satuan }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" class="w-8 h-8 rounded-xl bg-slate-100 text-slate-400 hover:text-slate-700 hover:bg-slate-200 flex items-center justify-center transition-colors cursor-pointer shrink-0" data-bs-dismiss="modal">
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
                                                <p class="font-heading font-black text-slate-900 text-base leading-tight mb-1">
                                                    Rp {{ number_format($hargaTerakhir, 0, ',', '.') }}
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
                                                <p class="font-heading font-black text-emerald-700 text-base leading-tight mb-1">
                                                    Rp {{ number_format($hargaRataRata, 0, ',', '.') }}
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
                                                <p class="font-heading font-black text-slate-900 text-base leading-tight mb-1">
                                                    Rp {{ number_format($hargaRataRata * $b->stok, 0, ',', '.') }}
                                                </p>
                                            </div>
                                            <div class="mt-2">
                                                <span class="text-[11px] text-slate-500 font-semibold block">{{ number_format($b->stok, 0, ',', '.') }} {{ $b->satuan }} x Rata-Rata</span>
                                            </div>
                                        </div>

                                    </div>

                                    <!-- Warehouse Breakdown List -->
                                    <div>
                                        <div class="flex items-center justify-between mb-2 px-1">
                                            <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">PENYIMPANAN GUDANG</span>
                                            <span class="text-[11px] font-bold text-slate-500">{{ $b->gudangs->count() }} Gudang</span>
                                        </div>

                                        <div class="bg-white rounded-xl border border-slate-200/80 divide-y divide-slate-100 overflow-hidden shadow-2xs">
                                            @forelse($b->gudangs as $g)
                                                <div class="p-3.5 flex items-center justify-between hover:bg-slate-50/80 transition-colors">
                                                    <div class="flex items-center gap-3">
                                                        <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200/70 flex items-center justify-center text-xs font-bold shrink-0">
                                                            <i class="fa-solid fa-warehouse"></i>
                                                        </div>
                                                        <div>
                                                            <span class="font-bold text-slate-900 text-xs block mb-0.5">{{ $g->nama_gudang }}</span>
                                                            <span class="text-[10px] text-slate-500 font-medium inline-flex items-center gap-1">
                                                                <i class="fa-solid fa-location-dot text-emerald-600 text-[9px]"></i> Rak: <strong>{{ $g->pivot->lokasi_rak ?: 'Utama' }}</strong>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div class="text-right">
                                                        <span class="font-heading font-extrabold text-slate-900 text-sm block leading-tight mb-0.5">
                                                            {{ number_format($g->pivot->stok, 0, ',', '.') }} <span class="text-xs font-semibold text-slate-500">{{ $b->satuan }}</span>
                                                        </span>
                                                        <span class="text-[10px] font-mono font-bold text-slate-400 block">Minimal Stok: {{ $g->pivot->stok_minimum }} {{ $b->satuan }}</span>
                                                    </div>
                                                </div>
                                            @empty
                                                @if($stokTerpasang == 0)
                                                    <div class="p-5 text-center text-slate-400 space-y-1">
                                                        <p class="text-xs font-bold text-slate-600">Belum Dialokasikan ke Gudang</p>
                                                        <p class="text-[11px] text-slate-400">Barang ini belum dimasukkan ke gudang manapun.</p>
                                                    </div>
                                                @endif
                                            @endforelse

                                            @if($stokTerpasang > 0)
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
                                                            {{ number_format($stokTerpasang, 0, ',', '.') }} <span class="text-xs font-semibold text-slate-500">{{ $b->satuan }}</span>
                                                        </span>
                                                        <span class="text-[10px] font-mono font-bold text-sky-600 block">Status: Terpasang</span>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                </div>

                                <!-- Clean Footer -->
                                <div class="p-4 px-6 bg-white border-t border-slate-100 flex items-center justify-between gap-3">
                                    <a href="{{ route('barang.show', $b->id) }}" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-2xs transition-all flex items-center gap-2 cursor-pointer">
                                        <i class="fa-solid fa-clock-rotate-left text-xs"></i>
                                        <span>Lihat Riwayat Transaksi</span>
                                    </a>
                                    <button type="button" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-all cursor-pointer shadow-2xs" data-bs-dismiss="modal">
                                        Tutup
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- Modal Edit Barang Simpel -->
                    <div class="modal fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 overflow-y-auto" id="modalEditBarang_{{ $b->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog w-full max-w-md my-auto relative z-10">
                            <div class="modal-content bg-white rounded-2xl border border-slate-200/80 shadow-2xl overflow-hidden transform transition-all text-left">
                                <div class="p-6 pb-3 bg-white flex items-center justify-between border-b border-slate-100">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-sm font-bold shrink-0">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-heading font-extrabold text-slate-900 text-base">Edit Master Barang</h4>
                                            <p class="text-slate-500 text-xs font-medium">{{ $b->kode_barang }}</p>
                                        </div>
                                    </div>
                                    <button type="button" class="w-8 h-8 rounded-xl bg-slate-100 text-slate-400 hover:text-slate-700 flex items-center justify-center transition-colors cursor-pointer" data-bs-dismiss="modal"><i class="fa-solid fa-xmark text-base"></i></button>
                                </div>
                                <form action="{{ route('barang.update', $b->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="p-6 bg-slate-50/70 space-y-4">
                                        <div>
                                            <label class="block text-xs font-bold text-slate-600 mb-1">Nama Barang <span class="text-rose-500">*</span></label>
                                            <input type="text" name="nama_barang" value="{{ $b->nama_barang }}" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500" required>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-slate-600 mb-1">Satuan Kemasan <span class="text-rose-500">*</span></label>
                                            <input type="text" name="satuan" value="{{ $b->satuan }}" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500" placeholder="Pcs, Unit, Dus, Roll, Set..." required>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-bold text-slate-600 mb-2">Tipe Barang <span class="text-rose-500">*</span></label>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                                <!-- Option 1: Aset Tidak Tetap -->
                                                <label class="relative flex items-start gap-3 p-3.5 bg-white border border-slate-200 rounded-xl cursor-pointer hover:border-emerald-500 transition-all has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/50 has-[:checked]:ring-2 has-[:checked]:ring-emerald-500/20">
                                                    <input type="radio" name="tipe_item" value="stok" class="mt-0.5 w-4 h-4 text-emerald-600 focus:ring-emerald-500 border-slate-300" {{ ($b->tipe_item ?? 'stok') === 'stok' ? 'checked' : '' }} required>
                                                    <div class="space-y-0.5">
                                                        <div class="flex items-center gap-1.5">
                                                            <i class="fa-solid fa-boxes-stacked text-emerald-600 text-xs"></i>
                                                            <span class="text-xs font-extrabold text-slate-800">Aset Tidak Tetap</span>
                                                        </div>
                                                        <p class="text-[10px] text-slate-500 font-medium leading-tight">Barang stok massal / habis pakai (Kabel, Connector, Aksesoris)</p>
                                                    </div>
                                                </label>

                                                <!-- Option 2: Aset Tetap -->
                                                <label class="relative flex items-start gap-3 p-3.5 bg-white border border-slate-200 rounded-xl cursor-pointer hover:border-indigo-500 transition-all has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50/50 has-[:checked]:ring-2 has-[:checked]:ring-indigo-500/20">
                                                    <input type="radio" name="tipe_item" value="aset" class="mt-0.5 w-4 h-4 text-indigo-600 focus:ring-indigo-500 border-slate-300" {{ ($b->tipe_item ?? 'stok') === 'aset' ? 'checked' : '' }} required>
                                                    <div class="space-y-0.5">
                                                        <div class="flex items-center gap-1.5">
                                                            <i class="fa-solid fa-qrcode text-indigo-600 text-xs"></i>
                                                            <span class="text-xs font-extrabold text-slate-800">Aset Tetap</span>
                                                        </div>
                                                        <p class="text-[10px] text-slate-500 font-medium leading-tight">Dilacak per-unit fisik dengan QR Code (Tiang, Router, Perangkat)</p>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="p-4 px-6 bg-white border-t border-slate-100 flex items-center justify-end gap-3">
                                        <button type="button" class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50 transition-all" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-md transition-all cursor-pointer">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="px-5 py-12 text-center">
                    <div class="max-w-xs mx-auto text-center space-y-2 flex flex-col items-center justify-center">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center mx-auto text-xl">
                            <i class="fa-solid fa-boxes-stacked"></i>
                        </div>
                        <h4 class="font-heading font-extrabold text-slate-900 text-sm">Belum Ada Master Barang</h4>
                        <p class="text-xs text-slate-500">Klik tombol 'Tambah Barang Baru' di atas untuk memuat katalog identitas barang.</p>
                    </div>
                </td>
            </tr>
        @endforelse
    </x-table>

    @if(isset($barang) && method_exists($barang, 'links'))
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $barang->links() }}
        </div>
    @endif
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
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Kode Barang (Otomatis)</label>
                        <input type="text" value="{{ $kodeOtomatis }}" class="w-full px-4 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-xs font-bold text-slate-600" readonly>
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nama Barang <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_barang" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Contoh: Router Fiber Optic GPON" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Satuan Kemasan <span class="text-rose-500">*</span></label>
                        <input type="text" name="satuan" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Contoh: Unit / Pcs / Roll / Set" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-2">Tipe Barang <span class="text-rose-500">*</span></label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <!-- Option 1: Aset Tidak Tetap -->
                            <label class="relative flex items-start gap-3 p-3.5 bg-white border border-slate-200 rounded-xl cursor-pointer hover:border-emerald-500 transition-all has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/50 has-[:checked]:ring-2 has-[:checked]:ring-emerald-500/20">
                                <input type="radio" name="tipe_item" value="stok" class="mt-0.5 w-4 h-4 text-emerald-600 focus:ring-emerald-500 border-slate-300" checked required>
                                <div class="space-y-0.5">
                                    <div class="flex items-center gap-1.5">
                                        <i class="fa-solid fa-boxes-stacked text-emerald-600 text-xs"></i>
                                        <span class="text-xs font-extrabold text-slate-800">Aset Tidak Tetap</span>
                                    </div>
                                    <p class="text-[10px] text-slate-500 font-medium leading-tight">Barang stok massal / habis pakai (Kabel, Connector, Aksesoris)</p>
                                </div>
                            </label>

                            <!-- Option 2: Aset Tetap -->
                            <label class="relative flex items-start gap-3 p-3.5 bg-white border border-slate-200 rounded-xl cursor-pointer hover:border-indigo-500 transition-all has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50/50 has-[:checked]:ring-2 has-[:checked]:ring-indigo-500/20">
                                <input type="radio" name="tipe_item" value="aset" class="mt-0.5 w-4 h-4 text-indigo-600 focus:ring-indigo-500 border-slate-300" required>
                                <div class="space-y-0.5">
                                    <div class="flex items-center gap-1.5">
                                        <i class="fa-solid fa-qrcode text-indigo-600 text-xs"></i>
                                        <span class="text-xs font-extrabold text-slate-800">Aset Tetap</span>
                                    </div>
                                    <p class="text-[10px] text-slate-500 font-medium leading-tight">Dilacak per-unit fisik dengan QR Code (Tiang, Router, Perangkat)</p>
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
