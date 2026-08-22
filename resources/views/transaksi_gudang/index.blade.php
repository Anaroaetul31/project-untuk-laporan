@extends('layouts.app')

@section('title', 'Transaksi Gudang - Stoknesia')

@section('content')
<!-- Page Header Component -->
<x-page-header 
    title="Transaksi Gudang" 
    subtitle="Riwayat pencatatan barang masuk, barang keluar, dan pindah gudang.">
    <x-slot:actions>
        <button type="button" onclick="openModalTambahWT()" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs rounded-xl shadow-lg shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5 flex items-center gap-2 cursor-pointer">
            <i class="fa-solid fa-plus text-xs"></i> Catat Barang Masuk / Keluar
        </button>
    </x-slot:actions>
</x-page-header>

<!-- Clean Balanced Metric Summary Bar (100% Simple Everyday Indonesian & Perfectly Aligned) -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 divide-y sm:divide-y-0 sm:divide-x divide-slate-100">
        
        <!-- Segment 1: Total Stok -->
        <div class="p-3.5 sm:p-4 flex items-center gap-2.5 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate leading-4 mb-0.5" title="Total Stok">TOTAL STOK</span>
                <p class="font-heading font-extrabold text-base sm:text-lg lg:text-xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ number_format($totalStok ?? 0, 0, ',', '.') }} <span class="text-xs font-semibold text-slate-500">Unit</span>
                </p>
                <span class="text-[10px] text-emerald-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span> Seluruh Gudang
                </span>
            </div>
        </div>

        <!-- Segment 2: Stok Menipis -->
        <div class="p-3.5 sm:p-4 flex items-center gap-2.5 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-700 border border-rose-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate leading-4 mb-0.5" title="Stok Menipis">STOK MENIPIS</span>
                <p class="font-heading font-extrabold text-base sm:text-lg lg:text-xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ $stokMenipisCount ?? 0 }} <span class="text-xs font-semibold text-slate-500">Barang</span>
                </p>
                <span class="text-[10px] text-rose-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500 shrink-0"></span> Hampir Habis
                </span>
            </div>
        </div>

        <!-- Segment 3: Barang Masuk -->
        <div class="p-3.5 sm:p-4 flex items-center gap-2.5 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-9 h-9 rounded-xl bg-sky-50 text-sky-700 border border-sky-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate leading-4 mb-0.5" title="Barang Masuk">BARANG MASUK</span>
                <p class="font-heading font-extrabold text-base sm:text-lg lg:text-xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ number_format($mutasiMasukHariIni ?? 0, 0, ',', '.') }} <span class="text-xs font-semibold text-slate-500">Unit</span>
                </p>
                <span class="text-[10px] text-sky-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-500 shrink-0"></span> Masuk Hari Ini
                </span>
            </div>
        </div>

        <!-- Segment 4: Barang Keluar -->
        <div class="p-3.5 sm:p-4 flex items-center gap-2.5 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-truck-ramp-box"></i>
            </div>
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate leading-4 mb-0.5" title="Barang Keluar">BARANG KELUAR</span>
                <p class="font-heading font-extrabold text-base sm:text-lg lg:text-xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ number_format($mutasiKeluarHariIni ?? 0, 0, ',', '.') }} <span class="text-xs font-semibold text-slate-500">Unit</span>
                </p>
                <span class="text-[10px] text-indigo-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 shrink-0"></span> Keluar Hari Ini
                </span>
            </div>
        </div>

        <!-- Segment 5: Pindah Gudang -->
        <div class="p-3.5 sm:p-4 flex items-center gap-2.5 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-9 h-9 rounded-xl bg-teal-50 text-teal-700 border border-teal-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-right-left"></i>
            </div>
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate leading-4 mb-0.5" title="Pindah Gudang">PINDAH GUDANG</span>
                <p class="font-heading font-extrabold text-base sm:text-lg lg:text-xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ number_format($mutasiPindahHariIni ?? 0, 0, ',', '.') }} <span class="text-xs font-semibold text-slate-500">Unit</span>
                </p>
                <span class="text-[10px] text-teal-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-teal-500 shrink-0"></span> Pindah Hari Ini
                </span>
            </div>
        </div>

    </div>
</div>

<!-- Table Card Component for Warehouse Transactions (WT) -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-card overflow-hidden mb-8">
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
                            <span class="font-bold text-slate-800"><i class="fa-solid fa-warehouse text-emerald-600 me-1"></i>{{ ucwords(strtolower($t->gudang->nama_gudang ?? 'Gudang Asal')) }}</span>
                            <i class="fa-solid fa-arrow-right text-[10px] text-sky-600"></i>
                            <span class="font-bold text-sky-700"><i class="fa-solid fa-warehouse text-sky-600 me-1"></i>{{ ucwords(strtolower($t->gudangTujuan->nama_gudang ?? 'Gudang Tujuan')) }}</span>
                        </div>
                    @else
                        <i class="fa-solid fa-warehouse text-emerald-600 me-1.5"></i>
                        {{ ucwords(strtolower($t->gudang->nama_gudang ?? 'Gudang Utama')) }}
                    @endif
                </td>
                <td class="px-5 py-4 text-xs font-medium text-slate-600 whitespace-nowrap">
                    {{ \Carbon\Carbon::parse($t->tanggal_transaksi)->locale('id')->translatedFormat('d F Y H:i') }}
                </td>
                <td class="px-5 py-4 whitespace-nowrap">
                    @if($t->jenis_transaksi === 'PINDAH' || str_contains($t->keterangan, 'Pindah Stok'))
                        <span class="px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 border border-sky-200 text-xs font-bold inline-flex items-center gap-1">
                            <i class="fa-solid fa-right-left text-[10px]"></i> Pindah Gudang
                        </span>
                    @elseif($t->jenis_transaksi === 'MASUK')
                        <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold inline-block">
                            Barang Masuk
                        </span>
                    @else
                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 border border-slate-200 text-xs font-bold inline-block">
                            Barang Keluar
                        </span>
                    @endif
                </td>
                <td class="px-5 py-4 whitespace-nowrap">
                    <span class="font-heading font-extrabold text-slate-900 text-xs px-2.5 py-1 bg-slate-100 rounded-lg border border-slate-200">
                        {{ $t->detailItems->count() }} Jenis Item ({{ $t->detailItems->sum('jumlah') }} Unit)
                    </span>
                </td>
                <td class="px-5 py-4 text-xs font-medium text-slate-600 max-w-sm whitespace-normal break-words" title="{{ $t->keterangan }}">
                    {{ $t->keterangan ?: '-' }}
                </td>
                <td class="px-5 py-4 whitespace-nowrap">
                    <div class="flex items-center gap-1.5">
                        <a href="{{ route('transaksi_gudang.show', $t->id) }}" class="group inline-flex items-center h-8 px-2.5 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200/80 text-[11px] font-bold transition-all duration-200 shadow-2xs whitespace-nowrap cursor-pointer" title="Lihat Detail Transaksi">
                            <i class="fa-solid fa-eye text-xs shrink-0"></i>
                            <span class="max-w-0 opacity-0 ms-0 group-hover:max-w-40 group-hover:opacity-100 group-hover:ms-1.5 group-focus:max-w-40 group-focus:opacity-100 group-focus:ms-1.5 transition-all duration-200 overflow-hidden whitespace-nowrap">Detail</span>
                        </a>
                        <form action="{{ route('transaksi_gudang.destroy', $t->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi gudang {{ $t->kode_transaksi }}? Stok barang akan disesuaikan kembali secara otomatis.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="group inline-flex items-center h-8 px-2.5 rounded-lg bg-slate-100/90 hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200/80 hover:border-rose-200 text-[11px] font-bold transition-all duration-200 shadow-2xs whitespace-nowrap cursor-pointer" title="Hapus Transaksi Gudang">
                                <i class="fa-solid fa-trash-can text-xs shrink-0"></i>
                                <span class="max-w-0 opacity-0 ms-0 group-hover:max-w-40 group-hover:opacity-100 group-hover:ms-1.5 group-focus:max-w-40 group-focus:opacity-100 group-focus:ms-1.5 transition-all duration-200 overflow-hidden whitespace-nowrap">Hapus</span>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="px-5 py-12 text-center text-slate-400">
                    <div class="max-w-xs mx-auto text-center space-y-2">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center mx-auto text-xl">
                            <i class="fa-solid fa-right-left"></i>
                        </div>
                        <h4 class="font-heading font-extrabold text-slate-900 text-sm">Belum Ada Transaksi Gudang</h4>
                        <p class="text-xs text-slate-500">Klik tombol 'Transaksi Gudang Baru (WT)' untuk mencatat pergerakan barang masuk atau keluar.</p>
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

<!-- Modal Transaksi Gudang Multi-Item (Clean & Light Design) -->
<div id="modalTambahWT" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-2xl w-full overflow-hidden transform transition-all my-8">
        
        <!-- Dynamic Light Modal Header -->
        <div class="px-6 py-4 bg-white border-b border-slate-100 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/80 flex items-center justify-center text-sm font-bold shrink-0" id="iconHeaderModal">
                    <i class="fa-solid fa-right-left"></i>
                </div>
                <div>
                    <h3 class="font-heading font-extrabold text-slate-900 text-base" id="titleHeaderModal">Catat Barang Masuk / Keluar</h3>
                    <p class="text-xs text-slate-500 font-medium" id="subtitleHeaderModal">Pencatatan pergerakan stok fisik gudang</p>
                </div>
            </div>
            <button type="button" onclick="closeModalTambahWT()" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-400 hover:text-slate-700 flex items-center justify-center transition-all cursor-pointer">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <form action="{{ route('transaksi_gudang.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            
            <!-- Radio Toggle: 3 Options (Masuk, Keluar, Pindah Gudang) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Jenis Pergerakan <span class="text-rose-500">*</span></label>
                <div class="grid grid-cols-3 gap-1.5 bg-slate-100/80 p-1.5 rounded-xl border border-slate-200/70">
                    <label class="cursor-pointer">
                        <input type="radio" name="jenis_transaksi" value="MASUK" class="peer hidden" checked onchange="toggleFormPindahGudang()">
                        <div class="py-2 px-1.5 text-center rounded-lg text-xs font-semibold text-slate-500 peer-checked:bg-white peer-checked:text-emerald-700 peer-checked:font-extrabold peer-checked:shadow-xs peer-checked:border peer-checked:border-emerald-200/80 transition-all flex items-center justify-center gap-1">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>Barang Masuk</span>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="jenis_transaksi" value="KELUAR" class="peer hidden" onchange="toggleFormPindahGudang()">
                        <div class="py-2 px-1.5 text-center rounded-lg text-xs font-semibold text-slate-500 peer-checked:bg-white peer-checked:text-rose-700 peer-checked:font-extrabold peer-checked:shadow-xs peer-checked:border peer-checked:border-rose-200/80 transition-all flex items-center justify-center gap-1">
                            <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                            <span>Barang Keluar</span>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="jenis_transaksi" value="PINDAH" class="peer hidden" onchange="toggleFormPindahGudang()">
                        <div class="py-2 px-1.5 text-center rounded-lg text-xs font-semibold text-slate-500 peer-checked:bg-white peer-checked:text-sky-700 peer-checked:font-extrabold peer-checked:shadow-xs peer-checked:border peer-checked:border-sky-200/80 transition-all flex items-center justify-center gap-1">
                            <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                            <span>Pindah Gudang</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Dynamic Color-Coded Card Container for Barang Masuk / Keluar -->
            <div id="rowStandardGudang" class="bg-emerald-50/50 p-4 rounded-2xl border border-emerald-200/60 space-y-4 transition-all">
                <div class="flex items-center justify-between border-b border-emerald-100 pb-2" id="borderHeaderCard">
                    <span class="text-xs font-bold text-emerald-800 flex items-center gap-1.5" id="titleStandardCard">
                        <i class="fa-solid fa-boxes-stacked text-emerald-600" id="iconStandardCard"></i> Alokasi Barang Masuk
                    </span>
                    <span class="text-[11px] text-emerald-600 font-medium" id="subtitleStandardCard">Penambahan Otomatis Ke Stok Gudang</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5" id="labelGudangStandard">Gudang Penerimaan <span class="text-rose-500">*</span></label>
                        <select name="gudang_id" id="selectGudangStandard" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all cursor-pointer" required>
                            <option value="">Pilih Gudang...</option>
                            @foreach($gudangList as $g)
                                <option value="{{ $g->id }}">{{ ucwords(strtolower($g->nama_gudang)) }} ({{ $g->kode_gudang }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Transaksi <span class="text-rose-500">*</span></label>
                        <input type="datetime-local" name="tanggal_transaksi" value="{{ now()->format('Y-m-d\TH:i') }}" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" required>
                    </div>
                </div>
            </div>

            <!-- Dedicated Transfer Card for Pindah Gudang (100% Symmetrical & Aesthetic) -->
            <div id="rowPindahGudangCard" class="hidden bg-sky-50/50 p-4 rounded-2xl border border-sky-200/60 space-y-4 transition-all">
                <div class="flex items-center justify-between border-b border-sky-100 pb-2">
                    <span class="text-xs font-bold text-sky-800 flex items-center gap-1.5">
                        <i class="fa-solid fa-right-left text-sky-600"></i> Alokasi Pindahan Gudang
                    </span>
                    <span class="text-[11px] text-sky-600 font-medium">Pengurangan & Penambahan Otomatis</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Gudang Asal (Dikurangi) <span class="text-rose-500">*</span></label>
                        <select name="gudang_id_pindah" id="selectGudangAsalPindah" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all cursor-pointer">
                            <option value="">Pilih Gudang Asal...</option>
                            @foreach($gudangList as $g)
                                <option value="{{ $g->id }}">{{ ucwords(strtolower($g->nama_gudang)) }} ({{ $g->kode_gudang }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Gudang Tujuan (Ditambah) <span class="text-rose-500">*</span></label>
                        <select name="gudang_tujuan_id" id="selectGudangTujuan" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all cursor-pointer">
                            <option value="">Pilih Gudang Tujuan...</option>
                            @foreach($gudangList as $g)
                                <option value="{{ $g->id }}">{{ ucwords(strtolower($g->nama_gudang)) }} ({{ $g->kode_gudang }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div id="rowCatatanTrx">
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan / Alasan</label>
                <input type="text" name="keterangan" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Contoh: Pengambilan barang proyek client / Penyesuaian stok / Pindah rak">
            </div>

            <!-- Multi-Item Section -->
            <div class="pt-3 border-t border-slate-100">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold text-slate-900">
                        <i class="fa-solid fa-boxes-stacked me-1.5 text-emerald-600"></i> Daftar Barang
                    </span>
                    <button type="button" onclick="tambahBarisItemWT()" class="px-3 py-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 rounded-lg text-xs font-bold transition-all cursor-pointer">
                        <i class="fa-solid fa-plus text-[10px] me-1"></i> Tambah Item
                    </button>
                </div>

                <div class="space-y-2.5" id="containerItemWT">
                    <div class="flex flex-col gap-1 p-3 bg-slate-50/80 rounded-xl border border-slate-200/80 item-wt-row">
                        <div class="flex items-center gap-2">
                            <div class="flex-1">
                                <select name="barang_id[]" onchange="updateStokHelper(this)" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 cursor-pointer select-barang-wt" required>
                                    <option value="">-- Pilih Gudang Terlebih Dahulu --</option>
                                </select>
                            </div>
                            <div class="w-28">
                                <input type="number" name="jumlah[]" value="1" min="1" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-lg text-xs font-bold text-slate-900 text-center input-jumlah-wt" placeholder="Jumlah" required>
                            </div>
                            <div class="w-8 flex justify-center">
                                <button type="button" onclick="hapusBarisItemWT(this)" class="w-7 h-7 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 flex items-center justify-center transition-all cursor-pointer">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </button>
                            </div>
                        </div>
                        <div class="stok-info-helper text-[11px] font-semibold text-slate-500 pl-1 hidden">
                            Stok tersedia: <span class="text-slate-700 font-bold val-stok">0</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeModalTambahWT()" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs rounded-xl transition-all cursor-pointer">
                    Batal
                </button>
                <button type="submit" id="btnSubmitTrx" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs rounded-xl shadow-md transition-all cursor-pointer">
                    Simpan Catatan Barang
                </button>
            </div>
        </form>
    </div>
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

function openModalTambahWT() {
    $('#modalTambahWT').removeClass('hidden');
    filterBarangByGudang();
}
function closeModalTambahWT() {
    $('#modalTambahWT').addClass('hidden');
}

function toggleFormPindahGudang() {
    let jenis = $('input[name="jenis_transaksi"]:checked').val();
    
    if (jenis === 'PINDAH') {
        $('#rowStandardGudang').addClass('hidden');
        $('#selectGudangStandard').removeAttr('required').attr('disabled', true);
        
        $('#rowPindahGudangCard').removeClass('hidden');
        $('#selectGudangAsalPindah').attr('name', 'gudang_id').attr('required', true).removeAttr('disabled');
        $('#selectGudangTujuan').attr('required', true).removeAttr('disabled');
        
        $('#titleHeaderModal').text('Pindahkan Stok Antar Gudang');
        $('#subtitleHeaderModal').text('Mutasi barang otomatis dari gudang asal ke gudang tujuan');
        $('#iconHeaderModal').attr('class', 'w-9 h-9 rounded-xl bg-sky-50 text-sky-700 border border-sky-200/80 flex items-center justify-center text-sm font-bold shrink-0');
        
        $('#btnSubmitTrx').attr('class', 'px-5 py-2.5 bg-gradient-to-r from-sky-600 to-blue-600 hover:from-sky-500 hover:to-blue-500 text-white font-bold text-xs rounded-xl shadow-md transition-all cursor-pointer').text('Simpan Pindahan Stok');
    } else if (jenis === 'KELUAR') {
        $('#rowPindahGudangCard').addClass('hidden');
        $('#selectGudangAsalPindah').removeAttr('name').removeAttr('required').attr('disabled', true).val('');
        $('#selectGudangTujuan').removeAttr('required').attr('disabled', true).val('');
        
        $('#rowStandardGudang').removeClass('hidden bg-emerald-50/50 border-emerald-200/60').addClass('bg-rose-50/50 border-rose-200/60');
        $('#borderHeaderCard').attr('class', 'flex items-center justify-between border-b border-rose-100 pb-2');
        $('#titleStandardCard').attr('class', 'text-xs font-bold text-rose-800 flex items-center gap-1.5').html('<i class="fa-solid fa-truck-ramp-box text-rose-600"></i> Alokasi Barang Keluar');
        $('#subtitleStandardCard').attr('class', 'text-[11px] text-rose-600 font-medium').text('Pengurangan Otomatis Dari Stok Gudang');
        $('#labelGudangStandard').html('Gudang Pengeluaran <span class="text-rose-500">*</span>');
        $('#selectGudangStandard').attr('name', 'gudang_id').attr('required', true).removeAttr('disabled');
        
        $('#titleHeaderModal').text('Catat Barang Keluar');
        $('#subtitleHeaderModal').text('Pengeluaran / pemakaian stok fisik dari gudang');
        $('#iconHeaderModal').attr('class', 'w-9 h-9 rounded-xl bg-rose-50 text-rose-700 border border-rose-200/80 flex items-center justify-center text-sm font-bold shrink-0');
        
        $('#btnSubmitTrx').attr('class', 'px-5 py-2.5 bg-gradient-to-r from-rose-600 to-pink-600 hover:from-rose-500 hover:to-pink-500 text-white font-bold text-xs rounded-xl shadow-md transition-all cursor-pointer').text('Simpan Barang Keluar');
    } else {
        // MASUK
        $('#rowPindahGudangCard').addClass('hidden');
        $('#selectGudangAsalPindah').removeAttr('name').removeAttr('required').attr('disabled', true).val('');
        $('#selectGudangTujuan').removeAttr('required').attr('disabled', true).val('');
        
        $('#rowStandardGudang').removeClass('hidden bg-rose-50/50 border-rose-200/60').addClass('bg-emerald-50/50 border-emerald-200/60');
        $('#borderHeaderCard').attr('class', 'flex items-center justify-between border-b border-emerald-100 pb-2');
        $('#titleStandardCard').attr('class', 'text-xs font-bold text-emerald-800 flex items-center gap-1.5').html('<i class="fa-solid fa-boxes-stacked text-emerald-600"></i> Alokasi Barang Masuk');
        $('#subtitleStandardCard').attr('class', 'text-[11px] text-emerald-600 font-medium').text('Penambahan Otomatis Ke Stok Gudang');
        $('#labelGudangStandard').html('Gudang Penerimaan <span class="text-rose-500">*</span>');
        $('#selectGudangStandard').attr('name', 'gudang_id').attr('required', true).removeAttr('disabled');
        
        $('#titleHeaderModal').text('Catat Barang Masuk');
        $('#subtitleHeaderModal').text('Penambahan stok persediaan fisik ke gudang');
        $('#iconHeaderModal').attr('class', 'w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/80 flex items-center justify-center text-sm font-bold shrink-0');
        
        $('#btnSubmitTrx').attr('class', 'px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs rounded-xl shadow-md transition-all cursor-pointer').text('Simpan Barang Masuk');
    }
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
                    <button type="button" onclick="hapusBarisItemWT(this)" class="w-7 h-7 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 flex items-center justify-center transition-all cursor-pointer">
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
        alert('Transaksi harus memiliki minimal 1 item barang!');
    }
}
</script>
@endsection
