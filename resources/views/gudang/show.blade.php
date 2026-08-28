@extends('layouts.app')

@section('title', 'Detail Gudang ' . $gudang->nama_gudang . ' - Stoknesia')

@section('content')
<!-- Page Header Component -->
<x-page-header 
    title="{{ $gudang->nama_gudang }}" 
    subtitle="Kode: {{ $gudang->kode_gudang }} | {{ $gudang->alamat_lokasi ?: 'Alamat belum diatur' }}">
    <x-slot:actions>
        <a href="{{ route('gudang.index') }}" class="px-4 py-2.5 bg-white border border-slate-300 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-all shadow-xs">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Gudang
        </a>
        <button type="button" onclick="openModalAlokasiBarang()" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5 flex items-center gap-2 cursor-pointer">
            <i class="fa-solid fa-plus text-xs"></i> Tambah Barang ke Gudang Ini
        </button>
    </x-slot:actions>
</x-page-header>

<!-- Clean Balanced Metric Summary Bar (100% Simple Everyday Indonesian & Perfectly Aligned) -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-100">
        
        <!-- Segment 1: Total Barang -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate h-5 leading-5 mb-0.5" title="Total Barang Gudang">TOTAL BARANG</span>
                <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ $totalBarangInGudang }} <span class="text-xs font-semibold text-slate-500">Jenis</span>
                </p>
                <span class="text-[11px] text-emerald-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span> Produk di Gudang Ini
                </span>
            </div>
        </div>

        <!-- Segment 2: Stok Menipis -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-700 border border-rose-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate h-5 leading-5 mb-0.5" title="Stok Menipis">STOK MENIPIS</span>
                <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ $stokMenipisCount }} <span class="text-xs font-semibold text-slate-500">Barang</span>
                </p>
                <span class="text-[11px] text-rose-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500 shrink-0"></span> Stok Hampir Habis
                </span>
            </div>
        </div>

        <!-- Segment 3: Total Stok Gudang -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-700 border border-sky-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-cubes"></i>
            </div>
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate h-5 leading-5 mb-0.5" title="Total Stok Gudang">TOTAL STOK GUDANG</span>
                <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ number_format($totalStokInGudang, 0, ',', '.') }} <span class="text-xs font-semibold text-slate-500">Unit</span>
                </p>
                <span class="text-[11px] text-sky-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-500 shrink-0"></span> Total Fisik Gudang
                </span>
            </div>
        </div>

        <!-- Segment 4: Total Nilai Stok -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-wallet"></i>
            </div>
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate h-5 leading-5 mb-0.5" title="Total Nilai Barang">TOTAL NILAI BARANG</span>
                <p class="font-heading font-extrabold text-base sm:text-lg lg:text-xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    Rp {{ number_format($totalNilaiGudang, 0, ',', '.') }}
                </p>
                <span class="text-[11px] text-indigo-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 shrink-0"></span> Aset Gudang Ini
                </span>
            </div>
        </div>

    </div>
</div>

<!-- Table Inventory Barang per Gudang -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
            <h3 class="font-heading font-extrabold text-slate-900 text-sm">Daftar Persediaan Barang di {{ $gudang->nama_gudang }}</h3>
            <span class="px-2.5 py-0.5 bg-slate-100 text-slate-600 rounded-lg text-xs font-bold border border-slate-200 ms-1">
                Total {{ $gudang->barangs->count() }} Produk
            </span>
        </div>

        <div class="flex items-center gap-3 flex-wrap">
            <!-- Filter Tipe Barang -->
            <div class="relative">
                <select id="filterTipeBarangGudang" onchange="filterGudangTable()" class="h-9 pl-3 pr-8 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:outline-none focus:border-emerald-500 cursor-pointer appearance-none shadow-2xs">
                    <option value="all">Semua Tipe Barang</option>
                    <option value="aset">Aset Tetap</option>
                    <option value="stok">Aset Tidak Tetap</option>
                </select>
                <div class="absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                    <i class="fa-solid fa-chevron-down text-[10px]"></i>
                </div>
            </div>

            <!-- Search Input -->
            <div class="relative">
                <input type="text" id="searchBarangGudangInput" onkeyup="filterGudangTable()" placeholder="Cari kode / nama barang..." class="h-9 pl-8 pr-3 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none focus:border-emerald-500 w-52 sm:w-64 transition-all shadow-2xs">
                <div class="absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                </div>
            </div>
        </div>
    </div>

    <x-table :headers="['KODE BARANG', 'NAMA BARANG', 'TIPE BARANG', 'STOK AWAL', 'STOK HARI INI', 'MINIMUM', 'HARGA BELI (RP)', 'LOKASI RAK', 'AKSI']">
        @forelse($gudang->barangs as $b)
            @php $isAset = ($b->tipe_item ?? 'stok') === 'aset'; @endphp
            <tr class="hover:bg-slate-50 transition-colors row-barang-gudang" data-tipe="{{ $isAset ? 'aset' : 'stok' }}" data-nama="{{ strtolower($b->nama_barang) }}" data-kode="{{ strtolower($b->kode_barang) }}">
                <td class="px-5 py-4 whitespace-nowrap">
                    <span class="font-mono text-xs font-bold text-slate-700 bg-slate-100 border border-slate-200 px-2.5 py-1 rounded-lg">
                        {{ $b->kode_barang }}
                    </span>
                </td>
                <td class="px-5 py-4 font-bold text-slate-900">
                    {{ $b->nama_barang }}
                    <span class="text-xs font-normal text-slate-400 block mt-0.5">Satuan: {{ $b->satuan }}</span>
                </td>
                <td class="px-5 py-4 whitespace-nowrap">
                    @if($isAset)
                        <span class="px-2.5 py-1 rounded-md bg-indigo-50 text-indigo-700 font-bold text-[11px] border border-indigo-200/80 inline-flex items-center gap-1.5 shadow-2xs">
                            <i class="fa-solid fa-qrcode text-[10px] text-indigo-600"></i> Aset Tetap
                        </span>
                    @else
                        <span class="px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-700 font-bold text-[11px] border border-emerald-200/80 inline-flex items-center gap-1.5 shadow-2xs">
                            <i class="fa-solid fa-boxes-stacked text-[10px] text-emerald-600"></i> Aset Tidak Tetap
                        </span>
                    @endif
                </td>
                <td class="px-5 py-4 text-xs font-bold text-slate-600 whitespace-nowrap">
                    {{ number_format($b->pivot->stok_awal, 0, ',', '.') }} {{ $b->satuan }}
                </td>
                <td class="px-5 py-4 whitespace-nowrap">
                    @if($b->pivot->stok <= $b->pivot->stok_minimum)
                        <span class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 font-extrabold text-xs inline-flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                            {{ number_format($b->pivot->stok, 0, ',', '.') }} {{ $b->satuan }}
                        </span>
                    @else
                        <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 font-extrabold text-xs inline-flex items-center gap-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            {{ number_format($b->pivot->stok, 0, ',', '.') }} {{ $b->satuan }}
                        </span>
                    @endif
                </td>
                <td class="px-5 py-4 text-xs font-bold text-slate-600 whitespace-nowrap">
                    {{ number_format($b->pivot->stok_minimum, 0, ',', '.') }} {{ $b->satuan }}
                </td>
                <td class="px-5 py-4 text-xs font-extrabold text-slate-900 whitespace-nowrap">
                    Rp {{ number_format($b->pivot->harga_beli, 0, ',', '.') }}
                </td>
                <td class="px-5 py-4 text-xs font-semibold text-slate-600 whitespace-nowrap">
                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-mono text-[11px] font-bold border border-slate-200">
                        <i class="fa-solid fa-layer-group text-slate-400 me-1"></i>
                        {{ $b->pivot->lokasi_rak ?: '-' }}
                    </span>
                </td>
                <td class="px-5 py-4 whitespace-nowrap">
                    <div class="flex items-center gap-1.5">
                        <button type="button" onclick="openModalRincianAset({{ json_encode($b) }}, {{ json_encode($b->asets) }}, {{ json_encode($b->detailTransaksiGudangs) }})" class="group inline-flex items-center h-8 px-2.5 rounded-lg {{ $isAset ? 'bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200/80' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80' }} text-[11px] font-bold transition-all duration-200 shadow-2xs cursor-pointer whitespace-nowrap" title="{{ $isAset ? 'Lihat Unit QR Aset (' . $b->asets->count() . ' Unit)' : 'Lihat Riwayat Pergerakan Stok Barang Ini' }}">
                            <i class="fa-solid {{ $isAset ? 'fa-barcode' : 'fa-clock-rotate-left' }} text-xs shrink-0"></i>
                            <span class="max-w-0 opacity-0 ms-0 group-hover:max-w-40 group-hover:opacity-100 group-hover:ms-1.5 group-focus:max-w-40 group-focus:opacity-100 group-focus:ms-1.5 transition-all duration-200 overflow-hidden whitespace-nowrap">{{ $isAset ? 'Aset Unit' : 'Riwayat Stok' }}</span>
                        </button>
                        <button type="button" onclick="openModalEditBarangGudang({{ json_encode($b) }})" class="group inline-flex items-center h-8 px-2.5 rounded-lg bg-slate-100/90 hover:bg-slate-200 text-slate-700 border border-slate-200/80 text-[11px] font-bold transition-all duration-200 shadow-2xs cursor-pointer whitespace-nowrap" title="Edit Parameter Barang di Gudang Ini">
                            <i class="fa-solid fa-pen-to-square text-xs shrink-0"></i>
                            <span class="max-w-0 opacity-0 ms-0 group-hover:max-w-40 group-hover:opacity-100 group-hover:ms-1.5 group-focus:max-w-40 group-focus:opacity-100 group-focus:ms-1.5 transition-all duration-200 overflow-hidden whitespace-nowrap">Edit</span>
                        </button>
                        <form action="{{ route('gudang.remove_barang', [$gudang->id, $b->id]) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini dari gudang?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="group inline-flex items-center h-8 px-2.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/80 text-[11px] font-bold transition-all duration-200 shadow-2xs cursor-pointer whitespace-nowrap" title="Hapus Barang dari Gudang">
                                <i class="fa-solid fa-trash-can text-xs shrink-0"></i>
                                <span class="max-w-0 opacity-0 ms-0 group-hover:max-w-40 group-hover:opacity-100 group-hover:ms-1.5 group-focus:max-w-40 group-focus:opacity-100 group-focus:ms-1.5 transition-all duration-200 overflow-hidden whitespace-nowrap">Hapus</span>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9" class="px-5 py-12 text-center">
                    <div class="max-w-xs mx-auto text-center space-y-2">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center mx-auto text-xl">
                            <i class="fa-solid fa-box-open"></i>
                        </div>
                        <h4 class="font-heading font-extrabold text-slate-900 text-sm">Gudang Masih Kosong</h4>
                        <p class="text-xs text-slate-500">Belum ada barang yang dialokasikan ke {{ $gudang->nama_gudang }}. Klik tombol 'Tambah Barang ke Gudang Ini' di atas.</p>
                    </div>
                </td>
            </tr>
        @endforelse

        <tr id="emptySearchGudangRow" style="display:none;">
            <td colspan="9" class="px-5 py-10 text-center">
                <div class="max-w-xs mx-auto text-center space-y-2">
                    <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto text-base">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                    <h4 class="font-heading font-bold text-slate-800 text-xs">Barang Tidak Ditemukan</h4>
                    <p class="text-[11px] text-slate-400">Tidak ada barang yang cocok dengan kata kunci atau filter tipe barang yang Anda pilih.</p>
                </div>
            </td>
        </tr>
    </x-table>
</div>
<!-- Modal Alokasi Barang ke Gudang -->
<div id="modalAlokasiBarang" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display:none; background:rgba(15,23,42,0.55); backdrop-filter:blur(4px);">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden border border-slate-200/60">

        <!-- Header -->
        <div class="px-6 py-5 flex items-center justify-between" style="background:linear-gradient(135deg,#047857 0%,#059669 100%);">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/15 flex items-center justify-center">
                    <i class="fa-solid fa-boxes-stacked text-white text-base"></i>
                </div>
                <div>
                    <h3 class="text-white font-bold text-[15px] leading-tight">Alokasi Barang ke Gudang</h3>
                    <p class="text-emerald-100/80 text-[11px] font-medium mt-0.5">                        {{ ucwords(strtolower($gudang->nama_gudang)) }} &middot; {{ $gudang->kode_gudang }}
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeModalAlokasiBarang()"
                class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 flex items-center justify-center cursor-pointer transition-colors">
                <i class="fa-solid fa-xmark text-white text-sm"></i>
            </button>
        </div>

        <!-- Form -->
        <form id="formAlokasiBarang" action="{{ route('gudang.add_barang', $gudang->id) }}" method="POST">
            @csrf
            <div class="px-6 pt-5 pb-2 space-y-4">

                <!-- Pilih Barang -->
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Pilih Barang <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <select name="barang_id" id="selectBarangAlokasi" onchange="updateSisaAlokasiInfo(this)"
                            class="w-full h-10 pl-3.5 pr-9 rounded-xl border border-slate-200 bg-slate-50 text-sm font-medium text-slate-800 cursor-pointer appearance-none outline-none transition-all"
                            style="box-shadow:0 1px 2px rgba(0,0,0,0.04);"
                            onfocus="this.classList.add('border-emerald-500'); this.style.boxShadow='0 0 0 3px rgba(5,150,105,0.1)'"
                            onblur="this.classList.remove('border-emerald-500'); this.style.boxShadow='0 1px 2px rgba(0,0,0,0.04)'"
                            required>
                            @php
                                $barangBelumMasukGudang = $allBarangs->filter(function($ab) {
                                    $totalDiterima = \App\Models\DetailFakturPemasok::where('barang_id', $ab->id)->sum('jumlah');
                                    $totalGudang = \App\Models\GudangBarang::where('barang_id', $ab->id)->sum('stok');
                                    $sisaBelumMasuk = max(0, $totalDiterima - $totalGudang);
                                    return $ab->gudangs->count() === 0 || $sisaBelumMasuk > 0;
                                });
                            @endphp
                            <option value="" data-sisa="0" data-satuan="" data-harga="0">Pilih barang...</option>
                            @forelse($barangBelumMasukGudang as $ab)
                                @php
                                    $totalDiterima = \App\Models\DetailFakturPemasok::where('barang_id', $ab->id)->sum('jumlah');
                                    $totalGudang = \App\Models\GudangBarang::where('barang_id', $ab->id)->sum('stok');
                                    $sisaBelumMasuk = max(0, $totalDiterima - $totalGudang);
                                    $displaySisa = $sisaBelumMasuk > 0 ? $sisaBelumMasuk : $ab->stok;
                                @endphp
                                <option value="{{ $ab->id }}" data-sisa="{{ $displaySisa }}" data-satuan="{{ $ab->satuan }}" data-harga="{{ $ab->harga_beli }}">
                                    {{ $ab->kode_barang }} - {{ $ab->nama_barang }}
                                </option>
                            @empty
                                <option value="" disabled>Semua barang sudah dialokasikan</option>
                            @endforelse
                        </select>
                        <div class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </div>
                    </div>

                    <!-- Info: Ada Stok -->
                    <div id="infoSisaAlokasi" style="display:none;" class="mt-2.5">
                        <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-emerald-50 border border-emerald-200">
                            <div class="flex items-center gap-2 text-emerald-700">
                                <i class="fa-solid fa-circle-check text-emerald-500 text-sm"></i>
                                <span class="text-xs font-semibold">Stok tersedia untuk dialokasikan</span>
                            </div>
                            <span id="textInfoSisa" class="text-sm font-bold text-emerald-800 bg-emerald-100 px-2.5 py-0.5 rounded-lg"></span>
                        </div>
                    </div>
                </div>

                <!-- Row: Stok Awal & Stok Minimum -->
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Stok Awal <span class="text-rose-500">*</span></label>
                        <input type="number" id="inputStokAwal" name="stok_awal" value="0" min="0"
                            oninput="validateStokAwal(this)"
                            class="w-full h-10 px-3.5 rounded-xl border border-slate-200 bg-slate-50 text-sm font-semibold text-slate-800 outline-none transition-all"
                            style="box-shadow:0 1px 2px rgba(0,0,0,0.04);"
                            onfocus="this.classList.add('border-emerald-500'); this.style.boxShadow='0 0 0 3px rgba(5,150,105,0.1)'"
                            onblur="this.classList.remove('border-emerald-500'); this.style.boxShadow='0 1px 2px rgba(0,0,0,0.04)'"
                            required>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Stok Minimum <span class="text-rose-500">*</span></label>
                        <input type="number" name="stok_minimum" value="5" min="0"
                            class="w-full h-10 px-3.5 rounded-xl border border-slate-200 bg-slate-50 text-sm font-semibold text-slate-800 outline-none transition-all"
                            style="box-shadow:0 1px 2px rgba(0,0,0,0.04);"
                            onfocus="this.classList.add('border-emerald-500'); this.style.boxShadow='0 0 0 3px rgba(5,150,105,0.1)'"
                            onblur="this.classList.remove('border-emerald-500'); this.style.boxShadow='0 1px 2px rgba(0,0,0,0.04)'"
                            required>
                    </div>
                </div>

                <!-- Error stok melebihi -->
                <div id="errorStokAwal" style="display:none;">
                    <div class="flex items-center gap-2 px-3.5 py-2.5 rounded-xl bg-rose-50 border border-rose-100">
                        <i class="fa-solid fa-circle-exclamation text-rose-500 text-sm shrink-0"></i>
                        <p id="errorStokAwalText" class="text-xs font-medium text-rose-700 leading-tight"></p>
                    </div>
                </div>

                <!-- Row: Harga Beli & Lokasi Rak -->
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Harga Beli <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs font-bold pointer-events-none">Rp</span>
                            <input type="text" inputmode="numeric" name="harga_beli" value="0"
                                class="w-full h-10 pl-8 pr-3.5 rounded-xl border border-slate-200 bg-slate-50 text-sm font-semibold text-slate-800 input-rupiah outline-none transition-all"
                                style="box-shadow:0 1px 2px rgba(0,0,0,0.04);"
                                onfocus="this.classList.add('border-emerald-500'); this.style.boxShadow='0 0 0 3px rgba(5,150,105,0.1)'"
                                onblur="this.classList.remove('border-emerald-500'); this.style.boxShadow='0 1px 2px rgba(0,0,0,0.04)'"
                                placeholder="0" required>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Lokasi Rak / Bin</label>
                        <input type="text" name="lokasi_rak"
                            class="w-full h-10 px-3.5 rounded-xl border border-slate-200 bg-slate-50 text-sm font-medium text-slate-800 outline-none transition-all"
                            style="box-shadow:0 1px 2px rgba(0,0,0,0.04);"
                            onfocus="this.classList.add('border-emerald-500'); this.style.boxShadow='0 0 0 3px rgba(5,150,105,0.1)'"
                            onblur="this.classList.remove('border-emerald-500'); this.style.boxShadow='0 1px 2px rgba(0,0,0,0.04)'"
                            placeholder="Rak A-02">
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="px-6 py-4 mt-2 flex items-center justify-end gap-3 border-t border-slate-100 bg-slate-50/50">
                <button type="button" onclick="closeModalAlokasiBarang()"
                    class="h-10 px-5 rounded-xl text-xs font-bold text-slate-500 hover:text-slate-800 hover:bg-slate-100/80 transition-all cursor-pointer inline-flex items-center justify-center">
                    Batal
                </button>
                <button type="submit"
                    class="h-10 px-6 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-xs font-bold text-white transition-all shadow-md shadow-emerald-500/10 hover:shadow-lg hover:shadow-emerald-500/20 active:scale-95 cursor-pointer inline-flex items-center justify-center gap-2">
                    <i class="fa-solid fa-plus text-[10px]"></i>
                    <span>Alokasikan Barang</span>
                </button>
            </div>
        </form>
    </div>
</div>



<!-- Modal Edit Parameter Barang di Gudang -->
<div id="modalEditBarangGudang" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-lg w-full overflow-hidden transform transition-all">
        <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-sky-500/20 text-sky-400 flex items-center justify-center text-xs font-bold border border-sky-500/30">
                    <i class="fa-solid fa-pen-to-square"></i>
                </div>
                <h3 class="font-heading font-extrabold text-sm text-white" id="editModalTitle">Edit Barang di Gudang</h3>
            </div>
            <button type="button" onclick="closeModalEditBarangGudang()" class="text-slate-400 hover:text-white transition-colors cursor-pointer">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        <form id="formEditBarangGudang" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PATCH')
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">STOK HARI INI <span class="text-rose-500">*</span></label>
                    <input type="number" name="stok" id="editStok" min="0" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-900 text-center focus:outline-none focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" required>
                </div>
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">STOK MINIMUM <span class="text-rose-500">*</span></label>
                    <input type="number" name="stok_minimum" id="editStokMin" min="0" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-900 text-center focus:outline-none focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" required>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">HARGA BELI (RP) <span class="text-rose-500">*</span></label>
                    <input type="text" inputmode="numeric" name="harga_beli" id="editHargaBeli" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-900 text-center input-rupiah focus:outline-none focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="0" required>
                </div>
                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">LOKASI RAK / BIN</label>
                    <input type="text" name="lokasi_rak" id="editLokasiRak" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all">
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeModalEditBarangGudang()" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl transition-all cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs rounded-xl shadow-xs transition-all cursor-pointer">
                    Update Parameter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Rincian Kode Aset Per-Pcs -->
<!-- Modal Rincian Kode Aset / Riwayat Mutasi Stok -->
<div id="modalRincianAset" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-3xl w-full overflow-hidden transform transition-all flex flex-col max-h-[90vh]">
        <!-- Header -->
        <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-sm font-bold border border-emerald-500/30" id="iconModalHeader">
                    <i class="fa-solid fa-barcode"></i>
                </div>
                <div>
                    <h3 class="font-heading font-extrabold text-sm text-white" id="rincianBarangNama">Detail Unit Aset Per-Pcs</h3>
                    <p class="text-emerald-300/80 text-[11px] font-medium mt-0.5">
                        Gudang: {{ $gudang->nama_gudang }} ({{ $gudang->kode_gudang }})
                    </p>
                </div>
            </div>
            <button type="button" onclick="closeModalRincianAset()" class="text-slate-400 hover:text-white transition-colors cursor-pointer p-1">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        <!-- Filter & Summary Bar -->
        <div class="px-6 py-3 bg-slate-50 border-b border-slate-200/80 flex flex-wrap items-center justify-between gap-3 shrink-0">
            <div class="flex items-center gap-2 text-xs">
                <span class="px-2.5 py-1 rounded-lg bg-emerald-100/80 text-emerald-800 font-bold border border-emerald-200">
                    Stok Fisik: <strong id="rincianStokFisik">0 Pcs</strong>
                </span>
                <span id="boxLabelMetric2" class="px-2.5 py-1 rounded-lg bg-amber-100/80 text-amber-900 font-bold border border-amber-200">
                    <span id="lblMetric2Title">Aset Terdaftar:</span> <strong id="rincianTotalAset">0 Unit</strong>
                </span>
            </div>
            <div class="relative w-full sm:w-64">
                <input type="text" id="searchAsetModalInput" onkeyup="filterAsetModalTable()" placeholder="Cari data..." class="w-full pl-8 pr-3 py-1.5 bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:outline-none focus:border-emerald-500">
                <i class="fa-solid fa-magnifying-glass absolute left-2.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
            </div>
        </div>

        <!-- Scrollable Table Content -->
        <div class="p-6 overflow-y-auto flex-1">
            <div class="border border-slate-200 rounded-xl overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-100/70 border-b border-slate-200 text-[10px] font-extrabold text-slate-600 uppercase tracking-wider">
                            <th class="px-4 py-3 text-center w-12">#</th>
                            <th class="px-4 py-3" id="thCol2">KODE ASET (PER-PCS)</th>
                            <th class="px-4 py-3" id="thCol3">REFERENSI PO</th>
                            <th class="px-4 py-3" id="thCol4">STATUS</th>
                            <th class="px-4 py-3" id="thCol5">LOKASI / KETERANGAN</th>
                        </tr>
                    </thead>
                    <tbody id="tbodyRincianAset" class="divide-y divide-slate-100 text-xs">
                        <!-- Dynamic JS Content -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer -->
        <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200/80 flex items-center justify-end shrink-0">
            <button type="button" onclick="closeModalRincianAset()" class="px-5 py-2 bg-slate-200 hover:bg-slate-300 text-slate-800 font-bold text-xs rounded-xl transition-all cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function updateSisaAlokasiInfo(selectEl) {
    const selectedOpt = selectEl.options[selectEl.selectedIndex];
    const sisa        = parseInt(selectedOpt.dataset.sisa   || '0', 10);
    const satuan      = selectedOpt.dataset.satuan || '';
    const harga       = selectedOpt.dataset.harga  || '0';
    const infoDiv     = document.getElementById('infoSisaAlokasi');
    const textSpan      = document.getElementById('textInfoSisa');
    const stokAwalInput = document.getElementById('inputStokAwal');
    const hargaBeliInput = document.querySelector('input[name="harga_beli"]');
    const errorEl       = document.getElementById('errorStokAwal');

    // Sembunyikan semua info dulu
    if (infoDiv) infoDiv.style.display = 'none';
    if (errorEl) errorEl.style.display = 'none';

    if (!selectedOpt.value) return;

    if (sisa > 0) {
        // Ada stok — tampilkan banner hijau & set batas maksimum
        if (textSpan) textSpan.textContent = `${sisa} ${satuan}`;
        if (infoDiv)  infoDiv.style.display = 'block';
        if (stokAwalInput) {
            stokAwalInput.value              = sisa;
            stokAwalInput.max                = sisa;
            stokAwalInput.dataset.sisa       = sisa;
            stokAwalInput.dataset.satuan     = satuan;
            // Reset border ke normal
            stokAwalInput.style.borderColor  = '#e2e8f0';
            stokAwalInput.style.boxShadow    = '0 1px 3px rgba(0,0,0,0.06)';
        }
        if (hargaBeliInput && parseFloat(harga) > 0) {
            hargaBeliInput.value = new Intl.NumberFormat('id-ID').format(Math.round(harga));
        }
    } else {
        // Stok = 0
        if (stokAwalInput) {
            stokAwalInput.value          = 0;
            stokAwalInput.removeAttribute('max');
            stokAwalInput.dataset.sisa   = 0;
            stokAwalInput.dataset.satuan = satuan;
        }
    }
}

function validateStokAwal(input) {
    const sisa    = parseInt(input.dataset.sisa   || '0', 10);
    const satuan  = input.dataset.satuan || '';
    const nilai   = parseInt(input.value  || '0', 10);
    const errorEl = document.getElementById('errorStokAwal');
    const errorTx = document.getElementById('errorStokAwalText');

    if (sisa > 0 && nilai > sisa) {
        // Melebihi sisa — border merah + kartu error
        input.style.borderColor = '#f87171';
        input.style.boxShadow   = '0 0 0 3.5px rgba(248,113,113,0.18), 0 1px 3px rgba(0,0,0,0.06)';
        if (errorTx) errorTx.textContent = `Jumlah input (${nilai} ${satuan}) melebihi batas sisa stok yang tersedia (${sisa} ${satuan}).`;
        if (errorEl) errorEl.style.display = 'block';
    } else {
        // Normal — kembalikan tampilan
        input.style.borderColor = '#e2e8f0';
        input.style.boxShadow   = '0 1px 3px rgba(0,0,0,0.06)';
        if (errorEl) errorEl.style.display = 'none';
    }
}

function openModalAlokasiBarang() {
    const m = document.getElementById('modalAlokasiBarang');
    m.style.display = 'flex';
}
function closeModalAlokasiBarang() {
    const m = document.getElementById('modalAlokasiBarang');
    m.style.display = 'none';
}

function openModalEditBarangGudang(barang) {
    $('#editModalTitle').text('Edit ' + barang.nama_barang + ' di Gudang');
    $('#editStok').val(barang.pivot.stok);
    $('#editStokMin').val(barang.pivot.stok_minimum);
    $('#editHargaBeli').val(new Intl.NumberFormat('id-ID').format(Math.round(barang.pivot.harga_beli)));
    $('#editLokasiRak').val(barang.pivot.lokasi_rak);
    
    let url = "{{ url('gudang/' . $gudang->id . '/update-barang') }}/" + barang.id;
    $('#formEditBarangGudang').attr('action', url);
    $('#modalEditBarangGudang').removeClass('hidden');
}
function closeModalEditBarangGudang() {
    $('#modalEditBarangGudang').addClass('hidden');
}

function closeModalRincianAset() {
    $('#modalRincianAset').addClass('hidden');
}

function openModalRincianAset(barang, asets, mutasis) {
    const isAset = (barang.tipe_item || 'stok') === 'aset';

    if (isAset) {
        $('#rincianBarangNama').text('Detail Unit Aset: ' + barang.nama_barang + ' (' + barang.kode_barang + ')');
        $('#iconModalHeader').html('<i class="fa-solid fa-barcode"></i>');
        $('#lblMetric2Title').text('Aset di Gudang:');
        $('#rincianTotalAset').text((asets ? asets.length : 0) + ' Unit');

        $('#thCol2').text('KODE ASET (PER-PCS)');
        $('#thCol3').text('REFERENSI PO');
        $('#thCol4').text('STATUS');
        $('#thCol5').text('LOKASI / KETERANGAN');

        let tbody = '';
        if (asets && asets.length > 0) {
            asets.forEach((ast, index) => {
                let poCode = ast.purchase_order ? ast.purchase_order.kode_po : (ast.purchase_order_id ? 'PO-#' + ast.purchase_order_id : '-');
                let isPending = (ast.status === 'pending' || !ast.is_qr_printed);

                let statusBadge = '';
                let detailLokasi = '';

                if (isPending) {
                    statusBadge = '<span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-300/80 font-bold text-[10px] inline-flex items-center gap-1"><i class="fa-solid fa-hourglass-half text-amber-600 text-[9px]"></i> Pending (Belum Cetak QR)</span>';
                    detailLokasi = '<span class="text-amber-800 font-semibold text-[11px]"><i class="fa-solid fa-print text-amber-500 me-1"></i>Belum Cetak QR (Manajemen Aset)</span>';
                } else if (ast.status === 'dipasang' || ast.status === 'terpasang') {
                    statusBadge = '<span class="px-2.5 py-0.5 rounded-full bg-sky-50 text-sky-700 border border-sky-200 font-bold text-[10px] inline-flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span> Terpasang</span>';
                    detailLokasi = ast.nama_pelanggan ? `<span class="text-slate-700 font-semibold">${ast.nama_pelanggan}</span>` : `<span class="text-slate-400 font-normal">Terpasang di Pelanggan</span>`;
                } else if (ast.status === 'afkir' || ast.status === 'rusak') {
                    statusBadge = '<span class="px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200 font-bold text-[10px] inline-flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Rusak</span>';
                    detailLokasi = `<span class="text-rose-600 font-normal">${ast.catatan || 'Rusak / Perlu Penanganan'}</span>`;
                } else {
                    statusBadge = '<span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold text-[10px] inline-flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Tersedia</span>';
                    detailLokasi = `<span class="text-slate-500 font-normal">Tersedia di Gudang</span>`;
                }

                tbody += `
                    <tr class="hover:bg-slate-50 transition-colors row-aset-item">
                        <td class="px-4 py-2.5 text-xs font-bold text-slate-500 text-center">${index + 1}</td>
                        <td class="px-4 py-2.5 whitespace-nowrap">
                            <span class="font-mono text-xs font-extrabold ${isPending ? 'text-amber-900 bg-amber-50 border-amber-300' : 'text-slate-900 bg-slate-50 border-slate-200'} border px-2.5 py-1 rounded-lg inline-flex items-center gap-1.5 shadow-2xs">
                                <i class="fa-solid fa-barcode ${isPending ? 'text-amber-600' : 'text-slate-600'} text-[10px]"></i>
                                ${ast.kode_aset}
                            </span>
                        </td>
                        <td class="px-4 py-2.5 whitespace-nowrap text-xs font-bold text-slate-700">
                            ${poCode}
                        </td>
                        <td class="px-4 py-2.5 whitespace-nowrap">
                            ${statusBadge}
                        </td>
                        <td class="px-4 py-2.5 text-xs text-slate-600">
                            ${detailLokasi}
                        </td>
                    </tr>
                `;
            });
        } else {
            tbody = `
                <tr>
                    <td colspan="5" class="px-4 py-8 text-center text-slate-400 text-xs font-medium">
                        Belum ada unit aset ber-barcode yang tersedia di gudang ini. Silakan cetak label QR terlebih dahulu di Manajemen Aset.
                    </td>
                </tr>
            `;
        }
        $('#tbodyRincianAset').html(tbody);
    } else {
        // Tipe Barang: Stok / Non-Aset -> Tampilkan Riwayat Mutasi Stok Gudang (Opsi 1)
        $('#rincianBarangNama').text('Riwayat Mutasi Stok: ' + barang.nama_barang + ' (' + barang.kode_barang + ')');
        $('#iconModalHeader').html('<i class="fa-solid fa-clock-rotate-left"></i>');
        $('#lblMetric2Title').text('Tipe Barang:');
        $('#rincianTotalAset').text('Barang Stok Persediaan');

        $('#thCol2').text('TANGGAL');
        $('#thCol3').text('KODE & JENIS TRANSAKSI');
        $('#thCol4').text('JUMLAH');
        $('#thCol5').text('KETERANGAN / DOKUMEN MUTASI');

        let tbody = '';
        if (mutasis && mutasis.length > 0) {
            mutasis.forEach((dt, index) => {
                let trx = dt.transaksi_gudang || {};
                let jenis = (trx.jenis_transaksi || 'MASUK').toUpperCase();
                let tglRaw = trx.tanggal_transaksi || trx.created_at || '';
                let tglFormatted = tglRaw ? new Date(tglRaw).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }) : '-';

                let jenisBadge = '';
                let qtyFormatted = '';
                if (jenis === 'MASUK') {
                    jenisBadge = '<span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200 font-extrabold text-[10px]">MASUK</span>';
                    qtyFormatted = `<span class="font-extrabold text-emerald-700">+${dt.jumlah} ${barang.satuan || 'Pcs'}</span>`;
                } else if (jenis === 'KELUAR') {
                    jenisBadge = '<span class="px-2 py-0.5 rounded-md bg-rose-50 text-rose-700 border border-rose-200 font-extrabold text-[10px]">KELUAR</span>';
                    qtyFormatted = `<span class="font-extrabold text-rose-700">-${dt.jumlah} ${barang.satuan || 'Pcs'}</span>`;
                } else {
                    jenisBadge = '<span class="px-2 py-0.5 rounded-md bg-sky-50 text-sky-700 border border-sky-200 font-extrabold text-[10px]">PINDAH GUDANG</span>';
                    qtyFormatted = `<span class="font-extrabold text-sky-700">${dt.jumlah} ${barang.satuan || 'Pcs'}</span>`;
                }

                let kodeTrx = trx.kode_transaksi || ('TRX-#' + dt.transaksi_gudang_id);
                let ketText = dt.keterangan_item || trx.keterangan || 'Mutasi stok barang di gudang';

                tbody += `
                    <tr class="hover:bg-slate-50 transition-colors row-aset-item">
                        <td class="px-4 py-3 text-xs font-bold text-slate-500 text-center">${index + 1}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-xs font-semibold text-slate-700">
                            <i class="fa-regular fa-calendar text-slate-400 me-1"></i>
                            ${tglFormatted}
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <span class="font-mono text-xs font-bold text-slate-800">${kodeTrx}</span>
                                ${jenisBadge}
                            </div>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap text-xs">
                            ${qtyFormatted}
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-600">
                            <span class="font-medium text-slate-800">${ketText}</span>
                        </td>
                    </tr>
                `;
            });
        } else {
            tbody = `
                <tr>
                    <td colspan="5" class="px-4 py-8 text-center text-slate-400 text-xs font-medium space-y-1">
                        <i class="fa-solid fa-box-open text-slate-300 text-xl block mb-1"></i>
                        <p class="font-bold text-slate-600">Belum Ada Riwayat Mutasi Transaksi</p>
                        <p class="text-[11px]">Belum ada data pencatatan barang masuk/keluar untuk stok barang ini.</p>
                    </td>
                </tr>
            `;
        }
        $('#tbodyRincianAset').html(tbody);
    }

    $('#rincianStokFisik').text(barang.pivot.stok + ' ' + (barang.satuan || 'Pcs'));
    $('#searchAsetModalInput').val('');
    $('#modalRincianAset').removeClass('hidden');
}

function filterAsetModalTable() {
    let q = $('#searchAsetModalInput').val().toLowerCase();
    $('#tbodyRincianAset tr.row-aset-item').each(function() {
        let text = $(this).text().toLowerCase();
        if (text.indexOf(q) !== -1) {
            $(this).show();
        } else {
            $(this).hide();
        }
    });
}

function filterGudangTable() {
    const search = $('#searchBarangGudangInput').val().toLowerCase().trim();
    const tipeFilter = $('#filterTipeBarangGudang').val();
    let visibleCount = 0;

    $('.row-barang-gudang').each(function() {
        const kode = $(this).attr('data-kode') || '';
        const nama = $(this).attr('data-nama') || '';
        const tipe = $(this).attr('data-tipe') || 'stok';

        const matchSearch = kode.includes(search) || nama.includes(search);
        const matchTipe = (tipeFilter === 'all') || (tipe === tipeFilter);

        if (matchSearch && matchTipe) {
            $(this).show();
            visibleCount++;
        } else {
            $(this).hide();
        }
    });

    if (visibleCount === 0 && $('.row-barang-gudang').length > 0) {
        $('#emptySearchGudangRow').show();
    } else {
        $('#emptySearchGudangRow').hide();
    }
}

$(document).ready(function() {
    // Backdrop click listeners for modals
    $('#modalRincianAset, #modalEditBarangGudang, #modalAlokasiBarang').on('click', function(e) {
        if (e.target === this) {
            closeModalRincianAset();
            closeModalEditBarangGudang();
            closeModalAlokasiBarang();
        }
    });

    $('#formAlokasiBarang').on('submit', function(e) {
        const select = document.getElementById('selectBarangAlokasi');
        if (!select || !select.value) return;
        const selectedOpt = select.options[select.selectedIndex];
        const sisa = parseInt(selectedOpt.dataset.sisa || '0', 10);

        if (sisa <= 0) {
            e.preventDefault();
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Stok Barang Habis!',
                    text: 'Belum ada stok untuk barang ini. Terima barang dulu melalui Faktur Pemasok.',
                    confirmButtonText: 'Mengerti',
                    confirmButtonColor: '#f59e0b',
                    width: '330px',
                    padding: '0.8rem',
                    customClass: {
                        popup: 'rounded-2xl',
                        title: 'text-sm font-bold text-slate-800 m-0 pt-1',
                        htmlContainer: 'text-xs text-slate-600 font-medium m-0 py-1.5',
                        confirmButton: 'rounded-xl px-4 py-2 font-bold text-xs'
                    }
                });
            } else {
                alert('Belum ada stok untuk barang ini. Terima barang dulu melalui Faktur Pemasok.');
            }
            return false;
        }
    });
});
</script>
@endsection
