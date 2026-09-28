@extends('layouts.app')

@section('title', 'Tambah Transaksi Gudang - Stoknesia')

@section('styles')
<!-- Leaflet CSS for Interactive Map Picker -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<!-- Select2 CSS for Searchable Dropdown -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    #mapPickerPemasangan {
        height: 260px;
        width: 100%;
        border-radius: 0.75rem;
        z-index: 10;
    }

    /* Select2 Modern Tailwind Styling */
    .select2-container {
        width: 100% !important;
    }
    .select2-container--default .select2-selection--single {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem !important; /* rounded-xl */
        height: 40px !important;
        display: flex;
        align-items: center;
        padding-left: 0.75rem !important;
        padding-right: 2.25rem !important;
        position: relative !important;
        transition: all 0.2s ease;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #0f172a !important;
        font-size: 0.75rem !important;
        font-weight: 600;
        line-height: 38px !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
        display: flex !important;
        align-items: center !important;
        width: 100% !important;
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
        font-size: 1rem !important;
        line-height: 1 !important;
        cursor: pointer;
    }
    .select2-container--default .select2-selection--single .select2-selection__clear:hover {
        color: #f43f5e !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 38px !important;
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
        border-color: #f43f5e !important; /* rose-500 */
        box-shadow: 0 0 0 3px rgba(244, 63, 94, 0.15) !important;
        outline: none !important;
    }
    .select2-dropdown {
        border: 1px solid #e2e8f0 !important;
        border-radius: 0.75rem !important;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.15) !important;
        overflow: hidden !important;
        font-size: 0.75rem !important;
        z-index: 9999 !important;
        padding: 4px !important;
        background: #ffffff !important;
    }
    .select2-results__option {
        padding: 8px 12px !important;
        font-size: 0.75rem !important;
        font-weight: 600 !important;
        border-radius: 0.5rem !important;
        margin-bottom: 2px !important;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #f43f5e !important; /* rose-500 */
        color: #ffffff !important;
    }
    .select2-container--default .select2-results__option[aria-selected="true"] {
        background-color: #fff1f2 !important;
        color: #be123c !important;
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
    }
    .select2-search__field:focus {
        border-color: #f43f5e !important;
        box-shadow: 0 0 0 2px rgba(244, 63, 94, 0.15) !important;
    }
    /* Select2 Single Barcode Dropdown Premium Styling */
    .select-barcode-container .select2-container--default .select2-selection--single {
        background-color: #ffffff !important;
        border: 1px solid #fcd34d !important; /* amber-300 */
        border-radius: 0.75rem !important; /* rounded-xl */
        height: 44px !important;
        display: flex !important;
        align-items: center !important;
        padding-left: 0.75rem !important;
        padding-right: 0.75rem !important;
        transition: all 0.2s ease !important;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.04) !important;
    }
    .select-barcode-container .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #0f172a !important;
        font-size: 0.75rem !important;
        font-weight: 700 !important;
        line-height: 42px !important;
        padding-left: 0 !important;
        display: flex !important;
        align-items: center !important;
        width: 100% !important;
    }
    .select-barcode-container .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 42px !important;
        right: 12px !important;
    }
    .select-barcode-container .select2-container--default.select2-container--focus .select2-selection--single,
    .select-barcode-container .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #f59e0b !important; /* amber-500 */
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.2) !important;
        outline: none !important;
    }
</style>
@endsection

@php
if (!function_exists('formatKodeAsetList')) {
    function formatKodeAsetList($asets, $gudangId = null) {
        if (!$asets || $asets->isEmpty()) return '';
        $filtered = $gudangId ? $asets->where('gudang_id', $gudangId) : $asets;
        if ($filtered->isEmpty()) return '';
        $codes = $filtered->pluck('kode_aset')->filter()->values();
        if ($codes->isEmpty()) return '';
        if ($codes->count() == 1) return $codes->first();
        if ($codes->count() <= 3) return $codes->implode(', ');
        return $codes->first() . ' s/d ' . $codes->last();
    }
}
@endphp

@section('content')
<!-- Page Header Component -->
<x-page-header 
    title="Catat Transaksi Gudang" 
    subtitle="Formulir pencatatan pergerakan stok persediaan (masuk, keluar, & pindah gudang).">
    <x-slot:actions>
        <a href="{{ route('transaksi_gudang.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl border border-slate-200/80 transition-all cursor-pointer">
            Kembali ke Riwayat
        </a>
    </x-slot:actions>
</x-page-header>

<!-- Main Dedicated Form Container -->
<div class="w-full">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
        
        <!-- Form Header -->
        <div class="px-6 py-4 bg-slate-50/80 border-b border-slate-200/80 flex items-center justify-between">
            <div>
                <h3 class="font-heading font-extrabold text-slate-900 text-sm uppercase tracking-wider" id="titleHeaderForm">FORMULIR PERGERAKAN STOK GUDANG</h3>
                <p class="text-xs text-slate-500 font-medium" id="subtitleHeaderForm">Pencatatan pergerakan persediaan fisik dan alokasi lokasi pemasangan aset</p>
            </div>
            <span class="px-3 py-1 rounded-md bg-slate-100 text-slate-700 font-mono text-xs font-bold border border-slate-200">
                KODE: {{ $nextKodeWT }}
            </span>
        </div>

        <form action="{{ route('transaksi_gudang.store') }}" method="POST" class="p-6 space-y-5">
            @csrf
            <input type="hidden" name="req_id" value="{{ request('req_id') }}">
            
            <!-- Radio Toggle: 3 Options (Masuk, Keluar, Pindah Gudang) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wider">JENIS PERGERAKAN <span class="text-rose-500">*</span></label>
                <div class="grid grid-cols-3 gap-2 bg-slate-100/80 p-1.5 rounded-xl border border-slate-200/70">
                    <label class="cursor-pointer">
                        <input type="radio" name="jenis_transaksi" value="MASUK" class="peer hidden" checked onchange="toggleFormPindahGudang()">
                        <div class="py-2.5 px-2 text-center rounded-lg text-xs font-semibold text-slate-500 peer-checked:bg-white peer-checked:text-emerald-700 peer-checked:font-extrabold peer-checked:shadow-xs peer-checked:border peer-checked:border-emerald-200/80 transition-all flex items-center justify-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            <span>Barang Masuk</span>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="jenis_transaksi" value="KELUAR" class="peer hidden" onchange="toggleFormPindahGudang()">
                        <div class="py-2.5 px-2 text-center rounded-lg text-xs font-semibold text-slate-500 peer-checked:bg-white peer-checked:text-rose-700 peer-checked:font-extrabold peer-checked:shadow-xs peer-checked:border peer-checked:border-rose-200/80 transition-all flex items-center justify-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                            <span>Barang Keluar</span>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="jenis_transaksi" value="PINDAH" class="peer hidden" onchange="toggleFormPindahGudang()">
                        <div class="py-2.5 px-2 text-center rounded-lg text-xs font-semibold text-slate-500 peer-checked:bg-white peer-checked:text-sky-700 peer-checked:font-extrabold peer-checked:shadow-xs peer-checked:border peer-checked:border-sky-200/80 transition-all flex items-center justify-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span>
                            <span>Pindah Gudang</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Dynamic Color-Coded Card Container for Barang Masuk / Keluar -->
            <div id="rowStandardGudang" class="bg-emerald-50/50 p-4 rounded-2xl border border-emerald-200/60 space-y-4 transition-all">
                <div class="flex items-center justify-between border-b border-emerald-100 pb-2" id="borderHeaderCard">
                    <span class="text-xs font-bold text-emerald-800 uppercase tracking-wider" id="titleStandardCard">Alokasi Barang Masuk</span>
                    <span class="text-[11px] text-emerald-600 font-medium" id="subtitleStandardCard">Penambahan Otomatis Ke Stok Gudang</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5" id="labelGudangStandard">Gudang Penerimaan <span class="text-rose-500">*</span></label>
                        <select name="gudang_id" id="selectGudangStandard" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 transition-all cursor-pointer" required>
                            <option value="">Pilih Gudang...</option>
                            @foreach($gudangList as $g)
                                <option value="{{ $g->id }}">{{ ucwords(strtolower($g->nama_gudang)) }} ({{ $g->kode_gudang }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Transaksi <span class="text-rose-500">*</span></label>
                        <input type="datetime-local" name="tanggal_transaksi" value="{{ now()->format('Y-m-d\TH:i') }}" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 transition-all" required>
                    </div>
                </div>
                <div id="boxKeluarOnly" class="hidden mt-4 pt-4 border-t border-rose-100">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Tujuan / Status Pengeluaran <span class="text-rose-500">*</span></label>
                        <select name="status_transaksi" id="selectStatusTransaksi" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-rose-500 transition-all cursor-pointer">
                            <option value="Selesai">Langsung Dipasang (Selesai)</option>
                            <option value="Hold">Penahanan Sementara (Hold / Menunggu Update)</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Dedicated Transfer Card for Pindah Gudang -->
            <div id="rowPindahGudangCard" class="hidden bg-sky-50/50 p-4 rounded-2xl border border-sky-200/60 space-y-4 transition-all">
                <div class="flex items-center justify-between border-b border-sky-100 pb-2">
                    <span class="text-xs font-bold text-sky-800 uppercase tracking-wider">Alokasi Pindahan Gudang</span>
                    <span class="text-[11px] text-sky-600 font-medium">Pengurangan & Penambahan Otomatis</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Gudang Asal (Dikurangi) <span class="text-rose-500">*</span></label>
                        <select name="gudang_id_pindah" id="selectGudangAsalPindah" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-sky-500 transition-all cursor-pointer">
                            <option value="">Pilih Gudang Asal...</option>
                            @foreach($gudangList as $g)
                                <option value="{{ $g->id }}">{{ ucwords(strtolower($g->nama_gudang)) }} ({{ $g->kode_gudang }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Gudang Tujuan (Ditambah) <span class="text-rose-500">*</span></label>
                        <select name="gudang_tujuan_id" id="selectGudangTujuan" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-sky-500 transition-all cursor-pointer">
                            <option value="">Pilih Gudang Tujuan...</option>
                            @foreach($gudangList as $g)
                                <option value="{{ $g->id }}">{{ ucwords(strtolower($g->nama_gudang)) }} ({{ $g->kode_gudang }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Multi-Item Section -->
            <div class="pt-3 border-t border-slate-100">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-slate-900">
                        DAFTAR BARANG YANG DIPROSES
                    </span>
                    <button type="button" onclick="tambahBarisItemWT()" class="px-3.5 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-300 rounded-xl text-xs font-bold transition-all cursor-pointer">
                        + Tambah Item
                    </button>
                </div>

                <div class="space-y-3" id="containerItemWT">
                    <div class="p-4 bg-slate-50/90 rounded-2xl border border-slate-200/80 item-wt-row space-y-3" data-row-id="row_0">
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-start">
                            <div class="md:col-span-4">
                                <label class="block text-[10px] font-bold text-slate-600 uppercase tracking-wider mb-1">PILIH BARANG <span class="text-rose-500">*</span></label>
                                <select name="barang_id[]" onchange="onBarangSelectChange(this)" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-rose-500 cursor-pointer select-barang-wt" required>
                                    <option value="">Pilih Barang...</option>
                                </select>
                            </div>
                            
                            <div class="md:col-span-2">
                                <label class="block text-[10px] font-bold text-slate-600 uppercase tracking-wider mb-1">JUMLAH <span class="text-rose-500">*</span></label>
                                <input type="number" name="jumlah[]" value="1" min="1" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-900 text-center input-jumlah-wt" placeholder="Jumlah" required>
                            </div>

                            <div class="md:col-span-5">
                                <label class="block text-[10px] font-bold text-slate-600 uppercase tracking-wider mb-1">CATATAN BARANG</label>
                                <input type="text" name="keterangan_item[]" placeholder="Catatan khusus barang ini (misal: kondisi/SN/tipe)" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:outline-none focus:border-rose-500">
                            </div>

                            <div class="md:col-span-1 flex justify-end pt-5">
                                <button type="button" onclick="hapusBarisItemWT(this)" class="px-2.5 py-2 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 transition-all text-xs font-bold cursor-pointer">
                                    Hapus
                                </button>
                            </div>
                        </div>

                        <!-- Dynamic Pemasangan & Map Box (Shows when KELUAR or PINDAH & Barang Aset is selected) -->
                        <div class="pemasangan-item-box hidden pt-3 border-t border-slate-200/60 bg-rose-50/40 rounded-xl p-3.5 space-y-3">
                            <div class="flex flex-wrap items-center justify-between border-b border-rose-200/60 pb-2 gap-2 header-pemasangan-box">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-extrabold text-rose-800 uppercase tracking-wider title-pemasangan-box">
                                        INFORMASI PEMASANGAN ASET LAPANGAN & LOKASI GIS
                                    </span>
                                    <span class="badge-kode-aset-header hidden px-2 py-0.5 bg-amber-100 text-amber-900 border border-amber-300 font-mono text-[10px] font-extrabold rounded-md shadow-2xs">
                                    </span>
                                </div>
                                <span class="px-2 py-0.5 bg-rose-100 text-rose-700 text-[10px] font-bold rounded badge-pemasangan-box">Terhubung Ke Peta Aset</span>
                            </div>

                            <!-- Pemilihan Unit Kode Aset Fisik Manual / Barcode Scan -->
                            <div class="box-pilih-aset-unit bg-amber-50/90 border border-amber-200/90 p-3.5 rounded-xl space-y-2.5">
                                <div class="flex items-center justify-between">
                                    <label class="block text-[11px] font-extrabold text-amber-900 uppercase tracking-wider flex items-center gap-1.5 mb-0 label-pilih-unit-title">
                                        <i class="fa-solid fa-qrcode text-amber-600"></i> PILIH UNIT KODE ASET FISIK YANG DIKELUARKAN <span class="text-rose-500">*</span>
                                    </label>
                                    <span class="text-[10px] font-bold text-amber-800 bg-amber-100 px-2.5 py-0.5 rounded-md border border-amber-200 label-aset-count">0 Unit Dipilih</span>
                                </div>
                                <div class="container-select-aset-units space-y-2">
                                    <!-- Rendered dynamically by JS -->
                                </div>
                            </div>

                            <!-- Notice Jika Status Hold -->
                            <div class="notice-hold-aset hidden p-3.5 bg-gradient-to-r from-amber-50 to-orange-50/70 border border-amber-200/90 rounded-2xl text-xs text-amber-950 font-medium flex items-start gap-3 shadow-2xs">
                                <div class="w-7 h-7 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5 border border-amber-200">
                                    <i class="fa-solid fa-clock-rotate-left text-xs"></i>
                                </div>
                                <div class="space-y-0.5">
                                    <span class="font-bold text-amber-900 block text-xs">Status Pengeluaran: Penahanan Sementara (Hold)</span>
                                    <span class="text-amber-800/90 text-[11px] leading-relaxed block">Informasi pelanggan, kontak, dan alamat pemasangan disimpan kosong sementara. Anda dapat melengkapi titik koordinat & data pemasangan di menu <strong>Manajemen Aset</strong> saat unit siap dipasang.</span>
                                </div>
                            </div>

                            <!-- Form Pelanggan & GIS (Hanya Muncul Jika Barang Keluar & Bukan Hold) -->
                            <div class="form-pelanggan-gis-box space-y-3">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-1">NAMA PELANGGAN / USER / SITE <span class="text-rose-500">*</span></label>
                                        <input type="text" name="nama_pelanggan[]" placeholder="Contoh: Bpk. Ahmad / PT Maju / Site Tower 1" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-rose-500">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-1">KONTAK / TELEPON PELANGGAN</label>
                                        <input type="text" name="telepon_pelanggan[]" placeholder="08123xxxxxxx" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-rose-500">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-1">ALAMAT PEMASANGAN LAPANGAN</label>
                                    <textarea name="alamat_pemasangan[]" rows="2" placeholder="Tuliskan alamat lengkap lokasi rumah/bangunan..." class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-900 focus:outline-none focus:border-rose-500"></textarea>
                                </div>

                                <div>
                                    <div class="flex items-center justify-between mb-1.5">
                                        <label class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider">PETA LOKASI PEMASANGAN (INTERAKTIF GIS)</label>
                                        <button type="button" onclick="deteksiLokasiGpsRow(this, 'row_0')" class="px-3 py-1 bg-rose-600 hover:bg-rose-700 text-white text-[11px] font-bold rounded-lg transition-all cursor-pointer shadow-xs">
                                            Ambil Lokasi GPS Saat Ini
                                        </button>
                                    </div>
                                    
                                    <div class="mb-3 rounded-xl border border-rose-200 overflow-hidden shadow-xs relative">
                                        <div id="mapPickerPemasangan_row_0" style="height: 220px; width: 100%;"></div>
                                        <div class="bg-rose-50/90 px-3 py-1.5 border-t border-rose-200 flex items-center justify-between text-[11px] font-semibold text-rose-900">
                                            <span>Geser pin / klik lokasi pada peta untuk memilih titik koordinat.</span>
                                            <span id="labelMapCoords_row_0" class="font-mono font-bold bg-white px-2 py-0.5 rounded border border-rose-200">-6.737240, 108.550712</span>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-[10px] font-semibold text-slate-500 uppercase tracking-wider mb-1">LATITUDE (GPS KOORDINAT)</label>
                                            <input type="text" name="latitude[]" id="inputLatitude_row_0" placeholder="e.g. -6.737240" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-mono font-bold text-slate-800 focus:outline-none focus:border-rose-500" oninput="syncMapFromInputsRow('row_0')">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-semibold text-slate-500 uppercase tracking-wider mb-1">LONGITUDE (GPS KOORDINAT)</label>
                                            <input type="text" name="longitude[]" id="inputLongitude_row_0" placeholder="e.g. 108.550712" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-mono font-bold text-slate-800 focus:outline-none focus:border-rose-500" oninput="syncMapFromInputsRow('row_0')">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Actions -->
            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('transaksi_gudang.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-all cursor-pointer">
                    Batal
                </a>
                <button type="submit" id="btnSubmitTrx" class="px-6 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs rounded-xl shadow-md transition-all cursor-pointer">
                    Simpan Catatan Barang
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Camera QR Scanner -->
<div id="modalCameraQrScanner" class="fixed inset-0 bg-slate-900/70 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full overflow-hidden shadow-2xl border border-slate-100 animate-in fade-in zoom-in duration-200">
        <div class="bg-gradient-to-r from-amber-600 to-amber-700 px-5 py-4 flex items-center justify-between text-white">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-camera text-lg"></i>
                <h3 class="font-extrabold text-sm tracking-wide">SCANNER KAMERA QR / BARCODE</h3>
            </div>
            <button type="button" onclick="closeCameraQrModal()" class="w-8 h-8 rounded-full bg-white/20 hover:bg-white/30 text-white flex items-center justify-center transition-all cursor-pointer">
                <i class="fa-solid fa-xmark text-sm"></i>
            </button>
        </div>

        <div class="p-5 space-y-4">
            <p class="text-xs text-slate-600 text-center font-medium">Arahkan kamera perangkat ke <strong>Label QR Code / Barcode</strong> fisik unit barang.</p>
            
            <div class="relative rounded-2xl overflow-hidden bg-slate-900 border-2 border-amber-400 shadow-inner flex items-center justify-center min-h-[260px]">
                <div id="html5QrCodeReader" class="w-full h-full"></div>
            </div>

            <div id="cameraScanErrorNotice" class="hidden text-xs font-bold text-rose-600 bg-rose-50 p-3 rounded-xl border border-rose-200 text-center"></div>

            <div class="pt-2 border-t border-slate-100 flex justify-end">
                <button type="button" onclick="closeCameraQrModal()" class="w-full py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-all cursor-pointer">
                    Tutup Scanner Kamera
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- Leaflet JS for Interactive Map Picker -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<!-- HTML5 QR Code Scanner Library -->
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<!-- Select2 JS for Searchable Dropdown -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
var rowCounter = 0;
var rowMapPickers = {};
var rowMapMarkers = {};
var rowMapModes = {};

const gudangDataMap = {
    @foreach($gudangList as $g)
        {{ $g->id }}: [
            @foreach($g->barangs as $b)
                @php
                    $availableAsets = $b->asets ? $b->asets->where('gudang_id', $g->id)->where('status', 'tersedia')->where('is_qr_printed', true)->sortBy('id')->map(function($ast) {
                        return [
                            'id' => $ast->id,
                            'kode_aset' => $ast->kode_aset,
                            'qr_code' => $ast->qr_code,
                        ];
                    })->values()->all() : [];
                @endphp
                {
                    id: {{ $b->id }},
                    nama: @json($b->nama_barang),
                    kode: @json($b->kode_barang),
                    tipe: @json($b->tipe_item ?? 'stok'),
                    stok: {{ $b->pivot->stok ?? 0 }},
                    asets_list: @json($availableAsets)
                },
            @endforeach
        ],
    @endforeach
};

const allBarangMap = [
    @foreach($barangList as $b)
        @php
            $availableAsets = $b->asets ? $b->asets->where('status', 'tersedia')->where('is_qr_printed', true)->sortBy('id')->map(function($ast) {
                return [
                    'id' => $ast->id,
                    'kode_aset' => $ast->kode_aset,
                    'qr_code' => $ast->qr_code,
                ];
            })->values()->all() : [];
        @endphp
        {
            id: {{ $b->id }},
            nama: @json($b->nama_barang),
            kode: @json($b->kode_barang),
            tipe: @json($b->tipe_item ?? 'stok'),
            stok: {{ $b->stok ?? 0 }},
            asets_list: @json($availableAsets)
        },
    @endforeach
];

$(document).ready(function() {
    toggleFormPindahGudang();
    filterBarangByGudang();

    // Submit Validation for Stock Exceeded
    $('form').on('submit', function(e) {
        let jenis = $('input[name="jenis_transaksi"]:checked').val();
        if (jenis === 'KELUAR' || jenis === 'PINDAH') {
            let hasError = false;
            
            $('.item-wt-row').each(function() {
                let $row = $(this);
                let $select = $row.find('.select-barang-wt');
                let $selectedOpt = $select.find('option:selected');
                let barangId = $select.val();
                let rawText = $selectedOpt.text() || '';
                let namaBarang = rawText.split('—')[0] ? rawText.split('—')[0].trim() : 'Barang';
                let stok = parseInt($selectedOpt.data('stok'), 10);
                let $inputJumlah = $row.find('.input-jumlah-wt');
                let jumlah = parseInt($inputJumlah.val() || 1, 10);

                if (barangId && !isNaN(stok) && jumlah > stok) {
                    hasError = true;
                    e.preventDefault();

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Stok Tidak Mencukupi!',
                            html: `
                                <div class="text-left text-xs space-y-2 mt-2">
                                    <p class="text-slate-600 font-medium">Pengeluaran barang tidak dapat diproses karena jumlah yang diinput melebihi stok yang tersedia di gudang:</p>
                                    <div class="bg-rose-50 p-3 rounded-xl border border-rose-200/80 space-y-1">
                                        <div><strong class="text-slate-700">Nama Barang:</strong> <span class="text-rose-900 font-bold">${namaBarang}</span></div>
                                        <div><strong class="text-slate-700">Stok Tersedia:</strong> <span class="text-emerald-700 font-extrabold">${stok} Unit</span></div>
                                        <div><strong class="text-slate-700">Jumlah Diminta:</strong> <span class="text-rose-700 font-extrabold">${jumlah} Unit</span></div>
                                    </div>
                                    <p class="text-slate-500 text-[11px]">Silakan sesuaikan jumlah barang agar tidak melebihi stok tersedia.</p>
                                </div>
                            `,
                            showCancelButton: true,
                            confirmButtonText: `<i class="fa-solid fa-wand-magic-sparkles mr-1"></i> Ubah Ke ${stok} Unit`,
                            cancelButtonText: 'Tutup & Edit',
                            confirmButtonColor: '#e11d48',
                            cancelButtonColor: '#64748b',
                            customClass: {
                                popup: 'rounded-2xl p-4 shadow-xl border border-slate-100',
                                title: 'text-base font-extrabold text-slate-800',
                                confirmButton: 'rounded-xl text-xs font-bold px-4 py-2',
                                cancelButton: 'rounded-xl text-xs font-bold px-4 py-2'
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $inputJumlah.val(stok).trigger('input');
                            }
                        });
                    } else {
                        alert(`Gagal! Stok ${namaBarang} hanya tersisa ${stok} unit (Anda meminta ${jumlah} unit).`);
                    }
                    return false; // Break loop
                }
            });

            if (hasError) {
                return false;
            }

            // Validation for Manual Asset Unit Selection
            let selectedAllAsetIds = [];
            let hasDuplicateAset = false;
            let hasMissingAset = false;

            if (jenis === 'KELUAR' || jenis === 'PINDAH') {
                // Ensure proper indexing of hidden aset inputs before submission
                $('.item-wt-row').each(function(idx) {
                    $(this).find('input.hidden-aset-id-input').attr('name', `aset_ids[${idx}][]`);
                });

                $('.item-wt-row').each(function() {
                    let $row = $(this);
                    let $select = $row.find('.select-barang-wt');
                    let $selectedOpt = $select.find('option:selected');
                    let tipe = $selectedOpt.data('tipe') || 'stok';
                    let barangId = $select.val();

                    if (barangId && tipe === 'aset') {
                        let rowAsetInputs = $row.find('input.hidden-aset-id-input');
                        let expectedQty = parseInt($row.find('.input-jumlah-wt').val() || 0, 10);
                        if (rowAsetInputs.length < expectedQty || rowAsetInputs.length === 0) {
                            hasMissingAset = true;
                        }
                        rowAsetInputs.each(function() {
                            let asetVal = $(this).val();
                            if (!asetVal) {
                                hasMissingAset = true;
                            } else {
                                if (selectedAllAsetIds.includes(asetVal)) {
                                    hasDuplicateAset = true;
                                } else {
                                    selectedAllAsetIds.push(asetVal);
                                }
                            }
                        });
                    }
                });

                if (hasMissingAset) {
                    e.preventDefault();
                    let actionText = (jenis === 'PINDAH') ? 'dipindahkan' : 'dikeluarkan';
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Kode Aset Fisik Belum Dipilih / Belum Lengkap!',
                            text: `Silakan pilih atau scan Kode Aset / QR Code fisik untuk setiap unit barang aset yang akan ${actionText}.`,
                            confirmButtonText: 'Tutup & Lengkapi',
                            confirmButtonColor: '#d97706',
                            customClass: {
                                popup: 'rounded-2xl p-4 shadow-xl border border-slate-100',
                                title: 'text-base font-extrabold text-slate-800',
                                confirmButton: 'rounded-xl text-xs font-bold px-5 py-2'
                            }
                        });
                    } else {
                        alert(`Silakan pilih atau scan Kode Aset / QR Code fisik untuk setiap unit barang aset yang akan ${actionText}.`);
                    }
                    return false;
                }

                if (hasDuplicateAset) {
                    e.preventDefault();
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Kode Aset Ganda / Duplikat!',
                            text: 'Terdapat Kode Aset yang dipilih lebih dari satu kali. Setiap unit fisik barang harus memiliki Kode Aset yang berbeda.',
                            confirmButtonText: 'Tutup & Perbaiki',
                            confirmButtonColor: '#d97706',
                            customClass: {
                                popup: 'rounded-2xl p-4 shadow-xl border border-slate-100',
                                title: 'text-base font-extrabold text-slate-800',
                                confirmButton: 'rounded-xl text-xs font-bold px-5 py-2'
                            }
                        });
                    } else {
                        alert('Terdapat Kode Aset yang dipilih lebih dari satu kali. Setiap unit fisik barang harus memiliki Kode Aset yang berbeda.');
                    }
                    return false;
                }
            }
        }
    });
});

$(document).on('change', '#selectGudangStandard, #selectGudangAsalPindah', function() {
    filterBarangByGudang();
});

$(document).on('change', 'input[name="jenis_transaksi"]', function() {
    filterBarangByGudang();
});

$(document).on('input change', '.input-jumlah-wt', function() {
    updateAllStokHelpers();
    renderAsetUnitSelectors($(this).closest('.item-wt-row').find('.select-barang-wt')[0]);
});

function toggleFormPindahGudang() {
    let jenis = $('input[name="jenis_transaksi"]:checked').val();
    
    if (jenis === 'PINDAH') {
        $('#rowPindahGudangCard').removeClass('hidden');
        $('#rowStandardGudang').addClass('hidden');
        $('#selectGudangStandard').removeAttr('required').attr('disabled', true);
        $('#selectGudangAsalPindah').attr('name', 'gudang_id').attr('required', true).removeAttr('disabled');
        $('#selectGudangTujuan').attr('required', true).removeAttr('disabled');
        
        $('#titleHeaderForm').text('PINDAHKAN STOK ANTAR GUDANG (MUTASI)');
        $('#subtitleHeaderForm').text('Mutasi barang otomatis dari gudang asal ke gudang tujuan');
        $('#btnSubmitTrx').attr('class', 'px-6 py-2.5 bg-gradient-to-r from-sky-600 to-blue-600 hover:from-sky-500 hover:to-blue-500 text-white font-bold text-xs rounded-xl shadow-md transition-all cursor-pointer').text('Simpan Pindahan Stok');
        
        $('#boxKeluarOnly').addClass('hidden');
        $('#selectStatusTransaksi').removeAttr('required').val('Selesai');
    } else if (jenis === 'KELUAR') {
        $('#rowPindahGudangCard').addClass('hidden');
        $('#selectGudangAsalPindah').removeAttr('name').removeAttr('required').attr('disabled', true).val('');
        $('#selectGudangTujuan').removeAttr('required').attr('disabled', true).val('');
        
        $('#rowStandardGudang').removeClass('hidden bg-emerald-50/50 border-emerald-200/60').addClass('bg-rose-50/50 border-rose-200/60');
        $('#borderHeaderCard').attr('class', 'flex items-center justify-between border-b border-rose-100 pb-2');
        $('#titleStandardCard').attr('class', 'text-xs font-bold text-rose-800 uppercase tracking-wider').text('Alokasi Barang Keluar');
        $('#subtitleStandardCard').attr('class', 'text-[11px] text-rose-600 font-medium').text('Pengurangan Otomatis Dari Stok Gudang');
        $('#labelGudangStandard').html('Gudang Pengeluaran <span class="text-rose-500">*</span>');
        $('#selectGudangStandard').attr('name', 'gudang_id').attr('required', true).removeAttr('disabled');
        
        $('#titleHeaderForm').text('CATAT BARANG KELUAR & PEMASANGAN ASET LAPANGAN');
        $('#subtitleHeaderForm').text('Pengeluaran / pemakaian / pemasangan aset dari gudang');
        $('#btnSubmitTrx').attr('class', 'px-6 py-2.5 bg-gradient-to-r from-rose-600 to-pink-600 hover:from-rose-500 hover:to-pink-500 text-white font-bold text-xs rounded-xl shadow-md transition-all cursor-pointer').text('Simpan Barang Keluar & Pemasangan');
        
        updateStatusPengeluaranVisibility();
    } else {
        // MASUK
        $('#rowPindahGudangCard').addClass('hidden');
        $('#selectGudangAsalPindah').removeAttr('name').removeAttr('required').attr('disabled', true).val('');
        $('#selectGudangTujuan').removeAttr('required').attr('disabled', true).val('');
        
        $('#rowStandardGudang').removeClass('hidden bg-rose-50/50 border-rose-200/60').addClass('bg-emerald-50/50 border-emerald-200/60');
        $('#borderHeaderCard').attr('class', 'flex items-center justify-between border-b border-emerald-100 pb-2');
        $('#titleStandardCard').attr('class', 'text-xs font-bold text-emerald-800 uppercase tracking-wider').text('Alokasi Barang Masuk');
        $('#subtitleStandardCard').attr('class', 'text-[11px] text-emerald-600 font-medium').text('Penambahan Otomatis Ke Stok Gudang');
        $('#labelGudangStandard').html('Gudang Penerimaan <span class="text-rose-500">*</span>');
        $('#selectGudangStandard').attr('name', 'gudang_id').attr('required', true).removeAttr('disabled');
        
        $('#titleHeaderForm').text('CATAT BARANG MASUK KE GUDANG');
        $('#subtitleHeaderForm').text('Penambahan stok persediaan fisik ke gudang');
        $('#btnSubmitTrx').attr('class', 'px-6 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs rounded-xl shadow-md transition-all cursor-pointer').text('Simpan Catatan Barang');
        
        $('#boxKeluarOnly').addClass('hidden');
        $('#selectStatusTransaksi').removeAttr('required').val('Selesai');
    }

    $('.select-barang-wt').each(function() {
        renderItemOptions(this);
        checkRowPemasanganVisibility(this);
    });
    updateStatusPengeluaranVisibility();
}

function filterBarangByGudang() {
    $('.select-barang-wt').each(function() {
        renderItemOptions(this);
        checkRowPemasanganVisibility(this);
    });
    updateAllStokHelpers();
}

function initSelect2OnRow(selectEl) {
    if (typeof $.fn.select2 === 'undefined') return;

    const $el = $(selectEl);
    if ($el.data('select2')) {
        $el.select2('destroy');
    }

    $el.select2({
        placeholder: '-- Pilih Barang --',
        allowClear: true,
        width: '100%',
        templateResult: formatSelect2BarangOption,
        templateSelection: formatSelect2BarangSelection
    });
}

function updateDisabledOptionsWT() {
    let selectedValues = [];
    $('.select-barang-wt').each(function() {
        let val = $(this).val();
        if (val) {
            selectedValues.push(val.toString());
        }
    });

    $('.select-barang-wt').each(function() {
        let currentVal = $(this).val() ? $(this).val().toString() : '';
        $(this).find('option').each(function() {
            let optVal = $(this).val() ? $(this).val().toString() : '';
            if (optVal && optVal !== currentVal && selectedValues.includes(optVal)) {
                $(this).prop('disabled', true);
            } else {
                $(this).prop('disabled', false);
            }
        });
    });
}

function formatSelect2BarangOption(option) {
    if (!option.id) return option.text;
    const $opt = $(option.element);
    const stok = $opt.data('stok');
    const tipe = $opt.data('tipe') || 'stok';
    const isAset = (tipe === 'aset');
    const isDisabled = option.disabled;
    
    const badgeTipe = isAset
        ? `<span class="px-2 py-0.5 rounded-md bg-indigo-100 text-indigo-800 border border-indigo-200 text-[10px] font-extrabold inline-flex items-center gap-1 shadow-2xs shrink-0"><i class="fa-solid fa-qrcode text-[9px]"></i> ASET</span>`
        : `<span class="px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 border border-emerald-200 text-[10px] font-extrabold inline-flex items-center gap-1 shadow-2xs shrink-0"><i class="fa-solid fa-boxes-stacked text-[9px]"></i> STOK</span>`;

    const badgeStok = isDisabled
        ? `<span class="ms-auto px-2.5 py-0.5 rounded-md bg-rose-100 text-rose-700 text-[10px] font-extrabold border border-rose-200 shrink-0">Sudah Dipilih</span>`
        : `<span class="ms-auto px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[10px] font-extrabold border border-slate-200 shrink-0">Stok: ${stok !== undefined ? stok : 0}</span>`;

    const textParts = option.text.split('—');
    const nameCode = textParts[0] ? textParts[0].trim() : option.text;

    return $(`
        <div class="flex items-center justify-between w-full gap-2 ${isDisabled ? 'opacity-50' : ''}">
            <div class="flex items-center gap-2 min-w-0">
                ${badgeTipe}
                <span class="font-bold text-slate-800 text-xs truncate">${nameCode}</span>
            </div>
            ${badgeStok}
        </div>
    `);
}

function formatSelect2BarangSelection(option) {
    if (!option.id) return option.text;
    const $opt = $(option.element);
    const stok = $opt.data('stok');
    const tipe = $opt.data('tipe') || 'stok';
    const isAset = (tipe === 'aset');

    const badgeTipe = isAset
        ? `<span class="px-2 py-0.5 rounded-md bg-indigo-100 text-indigo-800 border border-indigo-200 text-[10px] font-extrabold me-1.5 inline-flex items-center gap-1 shrink-0"><i class="fa-solid fa-qrcode text-[9px]"></i> Aset</span>`
        : `<span class="px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 border border-emerald-200 text-[10px] font-extrabold me-1.5 inline-flex items-center gap-1 shrink-0"><i class="fa-solid fa-boxes-stacked text-[9px]"></i> Stok</span>`;

    const textParts = option.text.split('—');
    const nameCode = textParts[0] ? textParts[0].trim() : option.text;

    return $(`
        <span class="inline-flex items-center font-bold text-slate-900 text-xs truncate">
            ${badgeTipe}
            <span class="truncate">${nameCode}</span>
            <span class="ms-2 text-slate-500 font-semibold text-[11px] shrink-0">(Stok: ${stok !== undefined ? stok : 0})</span>
        </span>
    `);
}

function renderItemOptions(selectEl) {
    let jenis = $('input[name="jenis_transaksi"]:checked').val();
    let currentSelectedVal = $(selectEl).val();
    let gudangId = (jenis === 'PINDAH') ? $('#selectGudangAsalPindah').val() : $('#selectGudangStandard').val();

    let optionsHtml = '<option value="">Pilih Barang...</option>';
    let validCount = 0;

    if (!gudangId) {
        if (allBarangMap && allBarangMap.length > 0) {
            allBarangMap.forEach(b => {
                if (jenis === 'MASUK' || parseInt(b.stok, 10) > 0) {
                    validCount++;
                    let sel = (currentSelectedVal == b.id) ? 'selected' : '';
                    let asetsJson = JSON.stringify(b.asets_list || []);
                    let labelTipe = (b.tipe === 'aset') ? '[ASET]' : '[STOK]';
                    let labelText = `${b.nama} (${b.kode}) — ${labelTipe} (Total Stok: ${b.stok || 0})`;
                    optionsHtml += `<option value="${b.id}" data-stok="${b.stok || 0}" data-tipe="${b.tipe || 'stok'}" data-asets='${asetsJson}' ${sel}>${labelText}</option>`;
                }
            });
        }
        if (validCount === 0) {
            optionsHtml = '<option value="">-- Tidak ada barang tersedia --</option>';
        }
        $(selectEl).html(optionsHtml);
        if (currentSelectedVal && $(selectEl).find(`option[value="${currentSelectedVal}"]`).length > 0) {
            $(selectEl).val(currentSelectedVal);
        } else {
            $(selectEl).val('');
        }
        updateDisabledOptionsWT();
        initSelect2OnRow(selectEl);
        return;
    }

    if (jenis === 'MASUK') {
        // Untuk Barang Masuk: Tampilkan SEMUA Master Barang agar user bisa menambah stok barang apapun ke gudang
        if (allBarangMap && allBarangMap.length > 0) {
            let gudangBarangs = (gudangId && gudangDataMap[gudangId]) ? gudangDataMap[gudangId] : [];
            allBarangMap.forEach(b => {
                validCount++;
                let sel = (currentSelectedVal == b.id) ? 'selected' : '';
                let existingGudangItem = gudangBarangs.find(gb => gb.id == b.id);
                let stokSaatIni = existingGudangItem ? existingGudangItem.stok : (b.stok || 0);
                let asetsList = existingGudangItem ? (existingGudangItem.asets_list || []) : (b.asets_list || []);
                let asetsJson = JSON.stringify(asetsList);
                let labelTipe = (b.tipe === 'aset') ? '[ASET]' : '[STOK]';
                let labelText = `${b.nama} (${b.kode}) — ${labelTipe} (Stok Saat Ini: ${stokSaatIni})`;
                optionsHtml += `<option value="${b.id}" data-stok="${stokSaatIni}" data-tipe="${b.tipe || 'stok'}" data-asets='${asetsJson}' ${sel}>${labelText}</option>`;
            });
        } else {
            optionsHtml = '<option value="">-- Belum Ada Data Barang Master --</option>';
        }
    } else {
        // Untuk Barang Keluar & Pindah Gudang: Tampilkan hanya barang yang ada di gudang terpilih dengan stok > 0
        let barangs = (gudangId && gudangDataMap[gudangId]) ? gudangDataMap[gudangId] : [];
        if (barangs.length > 0) {
            barangs.forEach(b => {
                if (parseInt(b.stok, 10) > 0) {
                    validCount++;
                    let sel = (currentSelectedVal == b.id) ? 'selected' : '';
                    let asetsJson = JSON.stringify(b.asets_list || []);
                    let labelTipe = (b.tipe === 'aset') ? '[ASET]' : '[STOK]';
                    let labelText = `${b.nama} (${b.kode}) — ${labelTipe} (Stok: ${b.stok})`;
                    optionsHtml += `<option value="${b.id}" data-stok="${b.stok}" data-tipe="${b.tipe || 'stok'}" data-asets='${asetsJson}' ${sel}>${labelText}</option>`;
                }
            });
        }

        if (validCount === 0) {
            optionsHtml = '<option value="">-- Tidak ada barang ber-stok di gudang ini --</option>';
        }
    }

    $(selectEl).html(optionsHtml);
    if (currentSelectedVal && $(selectEl).find(`option[value="${currentSelectedVal}"]`).length > 0) {
        $(selectEl).val(currentSelectedVal);
    } else {
        $(selectEl).val('');
    }
    updateDisabledOptionsWT();
    initSelect2OnRow(selectEl);
}

function updateStatusPengeluaranVisibility() {
    const jenis = $('input[name="jenis_transaksi"]:checked').val();
    if (jenis !== 'KELUAR') {
        $('#boxKeluarOnly').addClass('hidden');
        $('#selectStatusTransaksi').removeAttr('required').val('Selesai');
        return;
    }

    let hasAset = false;
    $('.select-barang-wt').each(function() {
        const $opt = $(this).find('option:selected');
        const tipe = $opt.data('tipe');
        if (tipe === 'aset') {
            hasAset = true;
        }
    });

    if (hasAset) {
        $('#boxKeluarOnly').removeClass('hidden');
        $('#selectStatusTransaksi').attr('required', true);
    } else {
        $('#boxKeluarOnly').addClass('hidden');
        $('#selectStatusTransaksi').removeAttr('required').val('Selesai');
    }
}

$(document).on('change', '#selectStatusTransaksi', function() {
    $('.select-barang-wt').each(function() {
        checkRowPemasanganVisibility(this);
    });
});

$(document).on('change', '.select-barang-wt', function() {
    onBarangSelectChange(this);
});

function onBarangSelectChange(selectEl) {
    const $row = $(selectEl).closest('.item-wt-row');
    $row.find('.start-scan-value').val('');
    $row.find('.val-kode-aset').empty();
    $row.find('.kode-aset-info-helper').addClass('hidden');
    updateDisabledOptionsWT();
    updateAllStokHelpers();
    checkRowPemasanganVisibility(selectEl, true);
    updateStatusPengeluaranVisibility();
}

function checkRowPemasanganVisibility(selectEl, isBarangChange = false) {
    if (!selectEl) return;
    const jenis = $('input[name="jenis_transaksi"]:checked').val();
    const $row = $(selectEl).closest('.item-wt-row');
    const rowId = $row.attr('data-row-id') || 'row_0';
    const barangId = $(selectEl).val();
    const $selectedOpt = $(selectEl).find('option:selected');
    const tipe = $selectedOpt.data('tipe') || 'stok';
    const $box = $row.find('.pemasangan-item-box');

    if ((jenis === 'KELUAR' || jenis === 'PINDAH') && barangId && barangId !== '' && tipe === 'aset') {
        $box.removeClass('hidden');

        if (jenis === 'PINDAH') {
            // Tampilan Khusus Pindah Gudang (Tema Sky / Amber)
            $box.removeClass('bg-rose-50/40 border-rose-200/60').addClass('bg-sky-50/40 border-sky-200/60');
            $box.find('.header-pemasangan-box').removeClass('border-rose-200/60').addClass('border-sky-200/60');
            $box.find('.title-pemasangan-box').removeClass('text-rose-800 text-amber-900').addClass('text-sky-900').html('<i class="fa-solid fa-barcode text-sky-600 me-1.5"></i> MUTASI KODE ASET FISIK PINDAH GUDANG');
            $box.find('.badge-pemasangan-box').removeClass('bg-rose-100 text-rose-700 bg-amber-100 text-amber-800').addClass('bg-sky-100 text-sky-800').text('Mutasi Aset Antar Gudang');
            $box.find('.label-pilih-unit-title').html('<i class="fa-solid fa-qrcode text-amber-600"></i> PILIH / SCAN UNIT KODE ASET FISIK YANG DIPINDAHKAN <span class="text-rose-500">*</span>');
            
            // Sembunyikan notice hold & field pelanggan & peta GIS pada pindah gudang
            $box.find('.notice-hold-aset').addClass('hidden');
            $box.find('.form-pelanggan-gis-box').addClass('hidden');
        } else {
            // Tampilan Khusus Barang Keluar
            const statusKeluar = $('#selectStatusTransaksi').val();
            $box.removeClass('bg-sky-50/40 border-sky-200/60').addClass('bg-rose-50/40 border-rose-200/60');
            $box.find('.header-pemasangan-box').removeClass('border-sky-200/60').addClass('border-rose-200/60');
            $box.find('.label-pilih-unit-title').html('<i class="fa-solid fa-qrcode text-amber-600"></i> PILIH UNIT KODE ASET FISIK YANG DIKELUARKAN <span class="text-rose-500">*</span>');

            if (statusKeluar === 'Hold') {
                $box.find('.title-pemasangan-box').removeClass('text-sky-900 text-rose-800').addClass('text-amber-900').html('<i class="fa-solid fa-clock-rotate-left text-amber-600 me-1.5"></i> PENGELUARAN ASET FISIK (HOLD)');
                $box.find('.badge-pemasangan-box').removeClass('bg-rose-100 text-rose-700 bg-sky-100 text-sky-800').addClass('bg-amber-100 text-amber-800').text('Update di Manajemen Aset');
                
                // Sembunyikan field pelanggan & GIS
                $box.find('.form-pelanggan-gis-box').addClass('hidden');
                $box.find('.notice-hold-aset').removeClass('hidden');
            } else {
                $box.find('.title-pemasangan-box').removeClass('text-sky-900 text-amber-900').addClass('text-rose-800').html('INFORMASI PEMASANGAN ASET LAPANGAN & LOKASI GIS');
                $box.find('.badge-pemasangan-box').removeClass('bg-sky-100 text-sky-800 bg-amber-100 text-amber-800').addClass('bg-rose-100 text-rose-700').text('Terhubung Ke Peta Aset');
                
                // Tampilkan field pelanggan & GIS
                $box.find('.notice-hold-aset').addClass('hidden');
                $box.find('.form-pelanggan-gis-box').removeClass('hidden');
                initMapPickerRow(rowId);
            }
        }

        renderAsetUnitSelectors(selectEl, isBarangChange);
    } else {
        $box.addClass('hidden');
        $row.find('.container-select-aset-units').empty();
        $row.find('.label-aset-count').text('0 Unit Dipilih');
        $row.find('.val-kode-aset').empty();
        $row.find('.kode-aset-info-helper').addClass('hidden');
    }
}

function renderAsetUnitSelectors(selectEl, isBarangChange = false) {
    if (!selectEl) return;
    const $row = $(selectEl).closest('.item-wt-row');
    const rowIndex = $('.item-wt-row').index($row);
    const $selectedOpt = $(selectEl).find('option:selected');
    const barangId = $(selectEl).val();
    const tipe = $selectedOpt.data('tipe') || 'stok';
    const jenis = $('input[name="jenis_transaksi"]:checked').val();

    const $container = $row.find('.container-select-aset-units');
    const $countLabel = $row.find('.label-aset-count');

    if ((jenis !== 'KELUAR' && jenis !== 'PINDAH') || !barangId || tipe !== 'aset') {
        $container.empty();
        $countLabel.text('0 Unit Dipilih');
        $row.find('.val-kode-aset').empty();
        $row.find('.kode-aset-info-helper').addClass('hidden');
        return;
    }

    let asetsData = $selectedOpt.data('asets');
    let asets = [];
    if (typeof asetsData === 'string') {
        try { asets = JSON.parse(asetsData); } catch(e) { asets = []; }
    } else if (Array.isArray(asetsData)) {
        asets = asetsData;
    }

    let $inputJumlah = $row.find('.input-jumlah-wt');
    let qty = parseInt($inputJumlah.val() || 1, 10);
    if (isNaN(qty) || qty < 1) qty = 1;

    let currentVal = isBarangChange ? '' : ($container.find('input.start-scan-value').val() || '');

    $container.empty();

    if (!asets || asets.length === 0) {
        $countLabel.text('0 / ' + qty + ' Unit');
        $row.find('.val-kode-aset').empty();
        $row.find('.kode-aset-info-helper').addClass('hidden');
        $container.html(`
            <div class="text-xs font-bold text-rose-700 bg-rose-50 p-2.5 rounded-xl border border-rose-200 flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation text-rose-500 text-sm shrink-0"></i>
                <span>Belum ada unit aset berlabel QR yang berstatus 'Tersedia' di gudang ini. Silakan cetak label QR terlebih dahulu di Manajemen Aset.</span>
            </div>
        `);
        return;
    }

    let optionsHtml = `<option value="">+ Tambah / Pilih Kode Aset (Scan)...</option>`;
    asets.forEach(ast => {
        let astId = (typeof ast === 'object') ? ast.id : ast;
        let astCode = (typeof ast === 'object') ? ast.kode_aset : ast;
        let astQr = (typeof ast === 'object') ? (ast.qr_code || ('QR-' + astCode)) : ('QR-' + astCode);
        optionsHtml += `<option value="${astId}" data-code="${astCode}" data-qr="${astQr}">${astCode} (${astQr})</option>`;
    });

    let singleScanBoxHtml = `
        <div class="unit-scan-card bg-amber-50/80 border border-amber-200 rounded-2xl p-4 space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-extrabold text-amber-950 flex items-center gap-1.5">
                    <i class="fa-solid fa-barcode text-amber-600 text-base"></i> PENCARIAN & SCAN BARCODE KODE ASET
                </span>
                <span class="badge-single-scan-status px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-slate-100 text-slate-500 border border-slate-200">
                    Belum Di-scan
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                <div class="sm:col-span-8 select-barcode-container">
                    <select class="w-full select-barcode-aset-qr" data-row-idx="${rowIndex}" onchange="onBarcodeSelect2Change(this)">
                        ${optionsHtml}
                    </select>
                </div>

                <div class="sm:col-span-4 flex items-center">
                    <button type="button" 
                            onclick="openCameraQrModal(this)" 
                            class="w-full h-[44px] px-4 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-white font-extrabold text-xs rounded-xl shadow-xs transition-all flex items-center justify-center gap-2 cursor-pointer active:scale-98">
                        <i class="fa-solid fa-camera text-sm"></i>
                        <span>Scan Kamera</span>
                    </button>
                </div>
            </div>

            <input type="hidden" class="start-scan-value" value="${currentVal}">
            <div class="container-hidden-aset-inputs"></div>

            <!-- Result Box Displayed Below -->
            <div class="result-assigned-units-box hidden pt-3 space-y-2 border-t border-amber-200/60 mt-3">
                <div class="text-[11px] font-extrabold text-emerald-900 flex items-center justify-between">
                    <span class="label-result-title"><i class="fa-solid fa-circle-check text-emerald-600 me-1"></i> Unit Ber-barcode Sesuai Hasil Scan:</span>
                    <button type="button" onclick="resetAllScannedAssets(this)" class="text-[11px] font-bold text-rose-600 hover:text-rose-800 transition-colors cursor-pointer flex items-center gap-1">
                        <i class="fa-solid fa-trash-can text-[10px]"></i>
                        <span>Reset All</span>
                    </button>
                </div>
                <div class="flex flex-wrap items-center gap-2 container-assigned-badges"></div>
            </div>
        </div>
    `;

    $container.html(singleScanBoxHtml);

    const selectBarcodeEl = $container.find('.select-barcode-aset-qr')[0];
    initSelect2BarcodeOnRow(selectBarcodeEl);

    const $unitCard = $container.find('.unit-scan-card');
    $unitCard.data('scanned-assets', []);

    if (currentVal) {
        let matched = asets.find(a => ((typeof a === 'object') ? a.id : a) == currentVal);
        if (matched) {
            onBarcodeSelect2Change(selectBarcodeEl, ((typeof matched === 'object') ? matched.id : matched));
        } else {
            refreshScannedAssetsUI($unitCard, $row);
        }
    } else {
        refreshScannedAssetsUI($unitCard, $row);
    }
}

function initSelect2BarcodeOnRow(selectEl) {
    if (!selectEl || typeof $.fn.select2 === 'undefined') return;
    const $el = $(selectEl);
    if ($el.data('select2')) {
        $el.select2('destroy');
    }

    $el.select2({
        placeholder: '+ Tambah / Pilih Kode Aset (Scan)...',
        allowClear: true,
        width: '100%',
        templateResult: formatSelect2BarcodeOption,
        templateSelection: formatSelect2BarcodeSelection
    });
}

function formatSelect2BarcodeOption(option) {
    if (!option.id) return option.text;
    const $opt = $(option.element);
    const code = $opt.data('code') || option.text;
    const qr = $opt.data('qr') || '';
    return $(`
        <div class="flex items-center justify-between w-full py-0.5 gap-2">
            <span class="font-mono font-extrabold text-slate-800 text-xs flex items-center gap-1.5">
                <i class="fa-solid fa-barcode text-amber-600 text-xs"></i> ${code}
            </span>
            ${qr ? `<span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 font-mono text-[10px] font-bold border border-slate-200">${qr}</span>` : ''}
        </div>
    `);
}

function formatSelect2BarcodeSelection(option) {
    if (!option.id) return option.text;
    const $opt = $(option.element);
    const code = $opt.data('code') || option.text;
    return $(`<span class="font-mono font-extrabold text-slate-900 text-xs"><i class="fa-solid fa-barcode text-amber-600 me-1.5"></i>${code}</span>`);
}

function onBarcodeSelect2Change(selectEl, forceAddId = null) {
    if (!selectEl) return;
    const $row = $(selectEl).closest('.item-wt-row');
    const $unitCard = $(selectEl).closest('.unit-scan-card');
    const $selectedOpt = $row.find('.select-barang-wt option:selected');

    let asetsData = $selectedOpt.data('asets');
    let asets = [];
    if (typeof asetsData === 'string') {
        try { asets = JSON.parse(asetsData); } catch(e) { asets = []; }
    } else if (Array.isArray(asetsData)) {
        asets = asetsData;
    }

    let currentScanned = $unitCard.data('scanned-assets') || [];
    let selectedId = forceAddId || $(selectEl).val();

    if (selectedId) {
        let found = asets.find(ast => ((typeof ast === 'object') ? ast.id : ast) == selectedId);
        if (found) {
            let foundId = (typeof found === 'object') ? found.id : found;
            if (currentScanned.length === 0) {
                let $inputJumlah = $row.find('.input-jumlah-wt');
                let qty = parseInt($inputJumlah.val() || 1, 10);
                if (isNaN(qty) || qty < 1) qty = 1;

                if (qty > 1) {
                    let startIdx = asets.findIndex(ast => ((typeof ast === 'object') ? ast.id : ast) == foundId);
                    if (startIdx !== -1) {
                        for (let i = 0; i < qty; i++) {
                            let targetIdx = (startIdx + i) % asets.length;
                            let targetAst = asets[targetIdx];
                            let targetId = (typeof targetAst === 'object') ? targetAst.id : targetAst;
                            if (!currentScanned.some(a => ((typeof a === 'object') ? a.id : a) == targetId)) {
                                currentScanned.push(targetAst);
                            }
                        }
                    } else {
                        currentScanned.push(found);
                    }
                } else {
                    currentScanned.push(found);
                }
            } else {
                if (!currentScanned.some(a => ((typeof a === 'object') ? a.id : a) == foundId)) {
                    currentScanned.push(found);
                }
            }
        }

        // Reset dropdown back to default placeholder
        setTimeout(() => {
            $(selectEl).val('').trigger('change.select2');
        }, 50);
    }

    $unitCard.data('scanned-assets', currentScanned);
    refreshScannedAssetsUI($unitCard, $row);
}

function refreshScannedAssetsUI($unitCard, $row) {
    if (!$row) $row = $unitCard.closest('.item-wt-row');
    const rowIndex = $('.item-wt-row').index($row);
    const $hiddenContainer = $unitCard.find('.container-hidden-aset-inputs');
    const $resultBox = $unitCard.find('.result-assigned-units-box');
    const $badgesContainer = $unitCard.find('.container-assigned-badges');
    const $badgeStatus = $unitCard.find('.badge-single-scan-status');
    const $hiddenStartVal = $unitCard.find('.start-scan-value');
    const $countLabel = $row.find('.label-aset-count');
    const $inputJumlah = $row.find('.input-jumlah-wt');

    let currentScanned = $unitCard.data('scanned-assets') || [];

    const $selectBarcode = $unitCard.find('.select-barcode-aset-qr');
    if ($selectBarcode.length > 0) {
        const $selectedOpt = $row.find('.select-barang-wt option:selected');
        let asetsData = $selectedOpt.data('asets');
        let asets = [];
        if (typeof asetsData === 'string') {
            try { asets = JSON.parse(asetsData); } catch(e) { asets = []; }
        } else if (Array.isArray(asetsData)) {
            asets = asetsData;
        }

        let optionsHtml = `<option value="">+ Tambah / Pilih Kode Aset (Scan)...</option>`;
        asets.forEach(ast => {
            let astId = (typeof ast === 'object') ? ast.id : ast;
            if (!currentScanned.some(a => ((typeof a === 'object') ? a.id : a) == astId)) {
                let astCode = (typeof ast === 'object') ? ast.kode_aset : ast;
                let astQr = (typeof ast === 'object') ? (ast.qr_code || ('QR-' + astCode)) : ('QR-' + astCode);
                optionsHtml += `<option value="${astId}" data-code="${astCode}" data-qr="${astQr}">${astCode} (${astQr})</option>`;
            }
        });

        if ($selectBarcode.data('select2')) {
            $selectBarcode.select2('destroy');
        }
        $selectBarcode.html(optionsHtml);
        initSelect2BarcodeOnRow($selectBarcode[0]);
    }

    $hiddenContainer.empty();
    $badgesContainer.empty();

    if (currentScanned.length === 0) {
        let currentQty = parseInt($inputJumlah.val() || 1, 10);
        if (isNaN(currentQty) || currentQty < 1) currentQty = 1;

        $hiddenStartVal.val('');
        $resultBox.addClass('hidden');
        $badgeStatus.attr('class', 'badge-single-scan-status px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-slate-100 text-slate-500 border border-slate-200').text('Belum Di-scan');
        $countLabel.text('0 / ' + currentQty + ' Unit Dipilih');
        $row.find('.val-kode-aset').empty();
        $row.find('.kode-aset-info-helper').addClass('hidden');
        return;
    }

    let assignedCount = currentScanned.length;

    // Auto-update JUMLAH input field to match assignedCount
    if (parseInt($inputJumlah.val(), 10) !== assignedCount) {
        $inputJumlah.val(assignedCount);
        updateAllStokHelpers();
    }

    let badgesHtml = '';
    let headerBadgesHtml = '';

    currentScanned.forEach((ast, idx) => {
        let astId = (typeof ast === 'object') ? ast.id : ast;
        let astCode = (typeof ast === 'object') ? ast.kode_aset : ast;
        
        $hiddenContainer.append(`<input type="hidden" name="aset_ids[${rowIndex}][]" class="hidden-aset-id-input" value="${astId}">`);

        badgesHtml += `
            <div class="px-3 py-1.5 bg-emerald-100 text-emerald-950 border border-emerald-300 rounded-xl text-xs font-mono font-extrabold shadow-2xs flex items-center gap-2">
                <span class="text-[10px] font-bold text-emerald-700">Unit ${idx + 1}:</span>
                <span>${astCode}</span>
                <button type="button" onclick="removeScannedAssetItem(this, '${astId}')" class="text-rose-500 hover:text-rose-700 font-bold text-xs ms-1 cursor-pointer transition-colors" title="Hapus Unit Ini">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        `;

        headerBadgesHtml += `<span class="inline-flex items-center bg-amber-100 text-amber-950 border border-amber-300 px-2.5 py-1 rounded-lg font-mono text-xs font-extrabold shadow-2xs">${astCode}</span> `;
    });

    let firstId = (typeof currentScanned[0] === 'object') ? currentScanned[0].id : currentScanned[0];
    $hiddenStartVal.val(firstId);
    
    $badgesContainer.html(badgesHtml);
    $resultBox.find('.label-result-title').html(`<i class="fa-solid fa-circle-check text-emerald-600 me-1"></i> Unit Ber-barcode Sesuai Hasil Scan (${assignedCount} Unit):`);
    $resultBox.removeClass('hidden');

    $badgeStatus.attr('class', 'badge-single-scan-status px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-300').text('✓ ' + assignedCount + '/' + assignedCount + ' Unit Ber-barcode');

    $countLabel.text(assignedCount + ' / ' + assignedCount + ' Unit Dipilih');

    $row.find('.val-kode-aset').html(headerBadgesHtml);
    $row.find('.kode-aset-info-helper').removeClass('hidden').css('display', 'inline-flex');
}

function removeScannedAssetItem(btnEl, targetAstId) {
    const $unitCard = $(btnEl).closest('.unit-scan-card');
    const $row = $unitCard.closest('.item-wt-row');
    let currentScanned = $unitCard.data('scanned-assets') || [];

    currentScanned = currentScanned.filter(ast => ((typeof ast === 'object') ? ast.id : ast) != targetAstId);
    $unitCard.data('scanned-assets', currentScanned);
    refreshScannedAssetsUI($unitCard, $row);
}

function resetAllScannedAssets(btnEl) {
    const $unitCard = $(btnEl).closest('.unit-scan-card');
    const $row = $unitCard.closest('.item-wt-row');

    $unitCard.data('scanned-assets', []);
    refreshScannedAssetsUI($unitCard, $row);
}

function onStartScanInput(inputEl) {
    onBarcodeSelect2Change(inputEl);
}

function onSelectStartScanFallback(selectEl) {
    onBarcodeSelect2Change(selectEl);
}

function onScanAsetQrInput(inputEl) {
    onBarcodeSelect2Change(inputEl);
}

function onSelectAsetFallbackChange(selectEl) {
    onBarcodeSelect2Change(selectEl);
}

// Camera Scanner Controls
let html5QrCodeScanner = null;
let currentScanTargetInput = null;

function openCameraQrModal(btnEl) {
    const $unitCard = $(btnEl).closest('.unit-scan-card');
    const $select = $unitCard.find('.select-barcode-aset-qr');
    currentScanTargetInput = $select[0];

    $('#modalCameraQrScanner').removeClass('hidden').addClass('flex');
    $('#cameraScanErrorNotice').addClass('hidden');

    if (typeof Html5Qrcode === 'undefined') {
        $('#cameraScanErrorNotice').removeClass('hidden').text('Library Html5Qrcode sedang dimuat. Mohon coba beberapa saat lagi.');
        return;
    }

    if (!html5QrCodeScanner) {
        html5QrCodeScanner = new Html5Qrcode("html5QrCodeReader");
    }

    const config = { fps: 10, qrbox: { width: 220, height: 220 } };

    html5QrCodeScanner.start(
        { facingMode: "environment" },
        config,
        onQrCodeScannedSuccess
    ).catch(err => {
        console.warn("Camera start environment mode failed, trying default:", err);
        html5QrCodeScanner.start(
            { facingMode: "user" },
            config,
            onQrCodeScannedSuccess
        ).catch(e => {
            $('#cameraScanErrorNotice').removeClass('hidden').text('Gagal mengakses kamera: ' + (e.message || 'Izin kamera ditolak atau kamera tidak ditemukan. Gunakan alat scanner USB atau pilih kode di kolom Select2.'));
        });
    });
}

function onQrCodeScannedSuccess(decodedText, decodedResult) {
    if (currentScanTargetInput) {
        const $select = $(currentScanTargetInput);
        const $unitCard = $select.closest('.unit-scan-card');
        const $row = $unitCard.closest('.item-wt-row');
        const $selectedOpt = $row.find('.select-barang-wt option:selected');

        let asetsData = $selectedOpt.data('asets');
        let asets = [];
        if (typeof asetsData === 'string') {
            try { asets = JSON.parse(asetsData); } catch(e) { asets = []; }
        } else if (Array.isArray(asetsData)) {
            asets = asetsData;
        }

        const cleanText = (decodedText || '').trim().toUpperCase();
        let found = asets.find(ast => {
            let astCode = ((typeof ast === 'object') ? ast.kode_aset : ast).toUpperCase();
            let astQr = ((typeof ast === 'object') ? (ast.qr_code || '') : '').toUpperCase();
            return astCode === cleanText || astQr === cleanText || astCode.replace(/-/g, '') === cleanText.replace(/-/g, '') || astQr.replace(/-/g, '') === cleanText.replace(/-/g, '');
        });

        if (found) {
            let foundId = (typeof found === 'object') ? found.id : found;
            let currentScanned = $unitCard.data('scanned-assets') || [];
            if (!currentScanned.some(a => ((typeof a === 'object') ? a.id : a) == foundId)) {
                currentScanned.push(found);
                $unitCard.data('scanned-assets', currentScanned);
                refreshScannedAssetsUI($unitCard, $row);
            }
            closeCameraQrModal();
            if (typeof Swal !== 'undefined') {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000,
                    timerProgressBar: true
                });
                Toast.fire({
                    icon: 'success',
                    title: 'QR Code Berhasil Di-scan: ' + decodedText + ' (Total: ' + currentScanned.length + ' Unit)'
                });
            }
        } else {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Kode Tidak Ditemukan',
                    text: 'Kode QR/Barcode "' + decodedText + '" tidak ditemukan di stok gudang ini.',
                    confirmButtonText: 'Tutup',
                    confirmButtonColor: '#e11d48'
                });
            }
        }
    }
}

function closeCameraQrModal() {
    if (html5QrCodeScanner) {
        html5QrCodeScanner.stop().then(() => {
            $('#modalCameraQrScanner').addClass('hidden').removeClass('flex');
            $('#cameraScanErrorNotice').addClass('hidden');
        }).catch(err => {
            $('#modalCameraQrScanner').addClass('hidden').removeClass('flex');
            $('#cameraScanErrorNotice').addClass('hidden');
        });
    } else {
        $('#modalCameraQrScanner').addClass('hidden').removeClass('flex');
    }
}

function updateSelectedAsetCount(selectEl) {
    if (!selectEl) return;
    const $row = $(selectEl).closest('.item-wt-row');
    const $container = $row.find('.container-select-aset-units');
    const $countLabel = $row.find('.label-aset-count');
    const $inputJumlah = $row.find('.input-jumlah-wt');
    let qty = parseInt($inputJumlah.val() || 1, 10);

    let selectedCount = 0;
    $container.find('input.hidden-aset-id-input').each(function() {
        if ($(this).val()) selectedCount++;
    });

    $countLabel.text(selectedCount + ' / ' + qty + ' Unit Dipilih');
}

function renderKodeAsetBadges(codes) {
    if (!codes || codes.length === 0) return '';
    return codes.map(c => {
        let codeText = (typeof c === 'object') ? (c.kode_aset || c.qr_code || '') : c;
        return `<span class="inline-flex items-center bg-amber-100 text-amber-950 border border-amber-300 px-2.5 py-1 rounded-lg font-mono text-xs font-extrabold shadow-2xs">${codeText}</span>`;
    }).join(' ');
}

function updateStokHelper(selectEl) {
    updateAllStokHelpers();
}

function updateAllStokHelpers() {
    let usedAssetCounts = {};

    $('.item-wt-row').each(function() {
        let $row = $(this);
        let $select = $row.find('.select-barang-wt');
        let $selectedOpt = $select.find('option:selected');
        let barangId = $select.val();
        let stok = $selectedOpt.data('stok');
        let tipe = $selectedOpt.data('tipe') || 'stok';
        let asetsData = $selectedOpt.data('asets');
        let asets = [];
        if (typeof asetsData === 'string') {
            try { asets = JSON.parse(asetsData); } catch(e) { asets = []; }
        } else if (Array.isArray(asetsData)) {
            asets = asetsData;
        }

        let $inputJumlah = $row.find('.input-jumlah-wt');
        let jumlah = parseInt($inputJumlah.val() || 1, 10);
        if (isNaN(jumlah) || jumlah < 1) jumlah = 1;

        if (stok !== undefined && barangId && barangId !== '') {
            $row.find('.val-stok').text(stok);
            $row.find('.stok-info-helper').removeClass('hidden');

            let jenis = $('input[name="jenis_transaksi"]:checked').val();
            let stokInt = parseInt(stok, 10);

            if ((jenis === 'KELUAR' || jenis === 'PINDAH') && !isNaN(stokInt) && jumlah > stokInt) {
                $inputJumlah.addClass('border-rose-500 bg-rose-50 text-rose-700').removeClass('border-slate-200 bg-white text-slate-900');
                if ($row.find('.stok-exceeded-warning').length === 0) {
                    $inputJumlah.after(`<div class="stok-exceeded-warning text-[10px] font-bold text-rose-600 mt-1 flex items-center gap-1"><i class="fa-solid fa-triangle-exclamation"></i> Melebihi stok (${stokInt})</div>`);
                } else {
                    $row.find('.stok-exceeded-warning').html(`<i class="fa-solid fa-triangle-exclamation"></i> Melebihi stok (${stokInt})`);
                }
            } else {
                $inputJumlah.removeClass('border-rose-500 bg-rose-50 text-rose-700').addClass('border-slate-200 bg-white text-slate-900');
                $row.find('.stok-exceeded-warning').remove();
            }

            if (tipe === 'aset') {
                let startVal = $row.find('.start-scan-value').val();
                if (!startVal) {
                    $row.find('.val-kode-aset').empty();
                    $row.find('.kode-aset-info-helper').addClass('hidden');
                }
            } else {
                $row.find('.val-kode-aset').empty();
                $row.find('.kode-aset-info-helper').addClass('hidden');
            }
        } else {
            $inputJumlah.removeClass('border-rose-500 bg-rose-50 text-rose-700').addClass('border-slate-200 bg-white text-slate-900');
            $row.find('.stok-exceeded-warning').remove();
            $row.find('.stok-info-helper').addClass('hidden');
            $row.find('.kode-aset-info-helper').addClass('hidden');
        }
    });
}

function tambahBarisItemWT() {
    rowCounter++;
    const rowId = 'row_' + rowCounter;
    let html = `
        <div class="p-4 bg-slate-50/90 rounded-2xl border border-slate-200/80 item-wt-row space-y-3" data-row-id="${rowId}">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-start">
                <div class="md:col-span-4">
                    <label class="block text-[10px] font-bold text-slate-600 uppercase tracking-wider mb-1">PILIH BARANG <span class="text-rose-500">*</span></label>
                    <select name="barang_id[]" onchange="onBarangSelectChange(this)" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-rose-500 cursor-pointer select-barang-wt" required>
                        <option value="">-- Pilih Barang --</option>
                    </select>
                </div>
                
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-bold text-slate-600 uppercase tracking-wider mb-1">JUMLAH <span class="text-rose-500">*</span></label>
                    <input type="number" name="jumlah[]" value="1" min="1" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-900 text-center input-jumlah-wt" placeholder="Jumlah" required>
                </div>

                <div class="md:col-span-5">
                    <label class="block text-[10px] font-bold text-slate-600 uppercase tracking-wider mb-1">CATATAN BARANG</label>
                    <input type="text" name="keterangan_item[]" placeholder="Catatan khusus barang ini (misal: kondisi/SN/tipe)" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:outline-none focus:border-rose-500">
                </div>

                <div class="md:col-span-1 flex justify-end pt-5">
                    <button type="button" onclick="hapusBarisItemWT(this)" class="px-2.5 py-2 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 transition-all text-xs font-bold cursor-pointer">
                        Hapus
                    </button>
                </div>
            </div>

            <!-- Dynamic Pemasangan & Map Box (Shows when KELUAR or PINDAH & Barang Aset is selected) -->
            <div class="pemasangan-item-box hidden pt-3 border-t border-slate-200/60 bg-rose-50/40 rounded-xl p-3.5 space-y-3">
                <div class="flex flex-wrap items-center justify-between border-b border-rose-200/60 pb-2 gap-2 header-pemasangan-box">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-extrabold text-rose-800 uppercase tracking-wider title-pemasangan-box">
                            INFORMASI PEMASANGAN ASET LAPANGAN & LOKASI GIS
                        </span>
                        <span class="badge-kode-aset-header hidden px-2 py-0.5 bg-amber-100 text-amber-900 border border-amber-300 font-mono text-[10px] font-extrabold rounded-md shadow-2xs">
                        </span>
                    </div>
                    <span class="px-2 py-0.5 bg-rose-100 text-rose-700 text-[10px] font-bold rounded badge-pemasangan-box">Terhubung Ke Peta Aset</span>
                </div>

                <!-- Pemilihan Unit Kode Aset Fisik Manual / Barcode Scan -->
                <div class="box-pilih-aset-unit bg-amber-50/90 border border-amber-200/90 p-3.5 rounded-xl space-y-2.5">
                    <div class="flex items-center justify-between">
                        <label class="block text-[11px] font-extrabold text-amber-900 uppercase tracking-wider flex items-center gap-1.5 mb-0 label-pilih-unit-title">
                            <i class="fa-solid fa-qrcode text-amber-600"></i> PILIH UNIT KODE ASET FISIK YANG DIKELUARKAN <span class="text-rose-500">*</span>
                        </label>
                        <span class="text-[10px] font-bold text-amber-800 bg-amber-100 px-2.5 py-0.5 rounded-md border border-amber-200 label-aset-count">0 Unit Dipilih</span>
                    </div>
                    <div class="container-select-aset-units space-y-2">
                        <!-- Rendered dynamically by JS -->
                    </div>
                </div>

                <!-- Notice Jika Status Hold -->
                <div class="notice-hold-aset hidden p-3.5 bg-gradient-to-r from-amber-50 to-orange-50/70 border border-amber-200/90 rounded-2xl text-xs text-amber-950 font-medium flex items-start gap-3 shadow-2xs">
                    <div class="w-7 h-7 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 mt-0.5 border border-amber-200">
                        <i class="fa-solid fa-clock-rotate-left text-xs"></i>
                    </div>
                    <div class="space-y-0.5">
                        <span class="font-bold text-amber-900 block text-xs">Status Pengeluaran: Penahanan Sementara (Hold)</span>
                        <span class="text-amber-800/90 text-[11px] leading-relaxed block">Informasi pelanggan, kontak, dan alamat pemasangan disimpan kosong sementara. Anda dapat melengkapi titik koordinat & data pemasangan di menu <strong>Manajemen Aset</strong> saat unit siap dipasang.</span>
                    </div>
                </div>

                <!-- Form Pelanggan & GIS (Hanya Muncul Jika Barang Keluar & Bukan Hold) -->
                <div class="form-pelanggan-gis-box space-y-3">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-1">NAMA PELANGGAN / LOKASI PASANG</label>
                            <input type="text" name="nama_pelanggan[]" placeholder="e.g. Bp. Ahmad / Tower Site A" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-900 focus:outline-none focus:border-rose-500">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-1">NO. TELEPON / WA</label>
                            <input type="text" name="telepon_pelanggan[]" placeholder="e.g. 081234567890" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-900 focus:outline-none focus:border-rose-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-1">ALAMAT PEMASANGAN LAPANGAN</label>
                        <textarea name="alamat_pemasangan[]" rows="2" placeholder="Tuliskan alamat lengkap lokasi rumah/bangunan..." class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-900 focus:outline-none focus:border-rose-500"></textarea>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider">PETA LOKASI PEMASANGAN (INTERAKTIF GIS)</label>
                            <button type="button" onclick="deteksiLokasiGpsRow(this, '${rowId}')" class="px-3 py-1 bg-rose-600 hover:bg-rose-700 text-white text-[11px] font-bold rounded-lg transition-all cursor-pointer shadow-xs">
                                Ambil Lokasi GPS Saat Ini
                            </button>
                        </div>
                        
                        <div class="mb-3 rounded-xl border border-rose-200 overflow-hidden shadow-xs relative">
                            <div id="mapPickerPemasangan_${rowId}" style="height: 220px; width: 100%;"></div>
                            <div class="bg-rose-50/90 px-3 py-1.5 border-t border-rose-200 flex items-center justify-between text-[11px] font-semibold text-rose-900">
                                <span>Geser pin / klik lokasi pada peta untuk memilih titik koordinat.</span>
                                <span id="labelMapCoords_${rowId}" class="font-mono font-bold bg-white px-2 py-0.5 rounded border border-rose-200">-6.737240, 108.550712</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[10px] font-semibold text-slate-500 uppercase tracking-wider mb-1">LATITUDE (GPS KOORDINAT)</label>
                                <input type="text" name="latitude[]" id="inputLatitude_${rowId}" placeholder="e.g. -6.737240" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-mono font-bold text-slate-800 focus:outline-none focus:border-rose-500" oninput="syncMapFromInputsRow('${rowId}')">
                            </div>
                            <div>
                                <label class="block text-[10px] font-semibold text-slate-500 uppercase tracking-wider mb-1">LONGITUDE (GPS KOORDINAT)</label>
                                <input type="text" name="longitude[]" id="inputLongitude_${rowId}" placeholder="e.g. 108.550712" class="w-full px-3 py-2 bg-white border border-slate-200 rounded-xl text-xs font-mono font-bold text-slate-800 focus:outline-none focus:border-rose-500" oninput="syncMapFromInputsRow('${rowId}')">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
    let $newRow = $(html);
    $('#containerItemWT').append($newRow);
    const selectEl = $newRow.find('.select-barang-wt')[0];
    renderItemOptions(selectEl);
    updateStokHelper(selectEl);
    updateStatusPengeluaranVisibility();
}

function hapusBarisItemWT(btn) {
    if ($('.item-wt-row').length > 1) {
        $(btn).closest('.item-wt-row').remove();
        updateDisabledOptionsWT();
        updateAllStokHelpers();
        $('.item-wt-row').each(function(idx) {
            $(this).find('input.hidden-aset-id-input').attr('name', `aset_ids[${idx}][]`);
        });
        updateStatusPengeluaranVisibility();
    } else {
        // Clear/reset fields on the last remaining row instead of showing a popup alert
        const $row = $(btn).closest('.item-wt-row');
        $row.find('.select-barang-wt').val('');
        $row.find('.input-jumlah-wt').val(1);
        $row.find('input[name="keterangan_item[]"]').val('');
        $row.find('input[name="nama_pelanggan[]"]').val('');
        $row.find('input[name="telepon_pelanggan[]"]').val('');
        $row.find('textarea[name="alamat_pemasangan[]"]').val('');
        onBarangSelectChange($row.find('.select-barang-wt')[0]);
    }
}

function initMapPickerRow(rowId) {
    setTimeout(function() {
        if (!rowId) return;

        const mapContainerId = 'mapPickerPemasangan_' + rowId;
        const $mapEl = $('#' + mapContainerId);
        if (!$mapEl.length) return;

        if (rowMapPickers[rowId]) {
            rowMapPickers[rowId].invalidateSize();
            return;
        }

        const defaultLat = -6.737240;
        const defaultLng = 108.550712;

        const $latInput = $('#inputLatitude_' + rowId);
        const $lngInput = $('#inputLongitude_' + rowId);

        const currentLat = parseFloat($latInput.val()) || defaultLat;
        const currentLng = parseFloat($lngInput.val()) || defaultLng;

        if (typeof L === 'undefined') return;

        // Google Maps Tile Layers (Identical to Data & Peta Aset)
        let tilePetaJalan = L.tileLayer('https://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
            attribution: '&copy; Google Maps'
        });

        let tilePetaSatelit = L.tileLayer('https://{s}.google.com/vt/lyrs=s,h&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
            attribution: '&copy; Google Maps Satelit'
        });

        rowMapModes[rowId] = 'satelit';

        const map = L.map(mapContainerId, {
            center: [currentLat, currentLng],
            zoom: 15,
            layers: [tilePetaSatelit]
        });

        // Custom Bottom-Left Map Toggle Control (Identical to Data & Peta Aset)
        let MapToggleControl = L.Control.extend({
            options: { position: 'bottomleft' },
            onAdd: function(mapInstance) {
                let container = L.DomUtil.create('div', 'custom-map-toggle');
                container.style.width = '36px';
                container.style.height = '36px';
                container.style.borderRadius = '8px';
                container.style.border = '2px solid #ffffff';
                container.style.boxShadow = '0 2px 8px rgba(0, 0, 0, 0.3)';
                container.style.cursor = 'pointer';
                container.style.backgroundImage = 'url("https://mt1.google.com/vt/lyrs=m&x=1&y=1&z=1")';
                container.style.backgroundSize = 'cover';
                container.style.backgroundPosition = 'center';
                container.style.transition = 'all 0.2s ease';
                container.title = "Ganti Mode Peta (Satelit / Peta Jalan)";

                L.DomEvent.disableClickPropagation(container);
                L.DomEvent.on(container, 'click', function() {
                    if (rowMapModes[rowId] === 'satelit') {
                        rowMapModes[rowId] = 'jalan';
                        mapInstance.removeLayer(tilePetaSatelit);
                        mapInstance.addLayer(tilePetaJalan);
                        container.style.backgroundImage = 'url("https://mt1.google.com/vt/lyrs=s&x=1&y=1&z=1")';
                    } else {
                        rowMapModes[rowId] = 'satelit';
                        mapInstance.removeLayer(tilePetaJalan);
                        mapInstance.addLayer(tilePetaSatelit);
                        container.style.backgroundImage = 'url("https://mt1.google.com/vt/lyrs=m&x=1&y=1&z=1")';
                    }
                });

                return container;
            }
        });

        map.addControl(new MapToggleControl());

        // Custom Red Teardrop Marker Pin (Identical to Data & Peta Aset)
        let customPinIcon = L.divIcon({
            className: 'custom-map-pin',
            html: `<div style="background-color: #dc2626; width: 32px; height: 32px; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); display: flex; align-items: center; justify-content: center; border: 2.5px solid #ffffff; box-shadow: 0 4px 12px rgba(0,0,0,0.35); color: #ffffff;"><i class="fa-solid fa-location-dot" style="transform: rotate(45deg); font-size: 14px;"></i></div>`,
            iconSize: [32, 32],
            iconAnchor: [16, 32],
            popupAnchor: [0, -32]
        });

        const marker = L.marker([currentLat, currentLng], { icon: customPinIcon, draggable: true }).addTo(map);

        rowMapPickers[rowId] = map;
        rowMapMarkers[rowId] = marker;

        if (!$latInput.val()) $latInput.val(currentLat.toFixed(6));
        if (!$lngInput.val()) $lngInput.val(currentLng.toFixed(6));
        updateCoordLabelRow(rowId, currentLat.toFixed(6), currentLng.toFixed(6));

        marker.on('dragend', function(e) {
            const latlng = e.target.getLatLng();
            setCoordsRow(rowId, latlng.lat, latlng.lng);
        });

        map.on('click', function(e) {
            setCoordsRow(rowId, e.latlng.lat, e.latlng.lng);
            marker.setLatLng(e.latlng);
        });

        setTimeout(function() {
            if (map) map.invalidateSize();
        }, 200);
    }, 150);
}

function setCoordsRow(rowId, lat, lng) {
    const formattedLat = parseFloat(lat).toFixed(6);
    const formattedLng = parseFloat(lng).toFixed(6);
    $('#inputLatitude_' + rowId).val(formattedLat);
    $('#inputLongitude_' + rowId).val(formattedLng);
    updateCoordLabelRow(rowId, formattedLat, formattedLng);
}

function updateCoordLabelRow(rowId, lat, lng) {
    $('#labelMapCoords_' + rowId).text(`${lat}, ${lng}`);
}

function syncMapFromInputsRow(rowId) {
    const lat = parseFloat($('#inputLatitude_' + rowId).val());
    const lng = parseFloat($('#inputLongitude_' + rowId).val());
    const map = rowMapPickers[rowId];
    const marker = rowMapMarkers[rowId];
    if (!isNaN(lat) && !isNaN(lng) && map && marker) {
        marker.setLatLng([lat, lng]);
        map.panTo([lat, lng]);
        updateCoordLabelRow(rowId, lat.toFixed(6), lng.toFixed(6));
    }
}

function deteksiLokasiGpsRow(btn, rowId) {
    const $btn = $(btn);
    const originalText = 'Ambil Lokasi GPS Saat Ini';

    if (navigator.geolocation) {
        $btn.prop('disabled', true).text('Mendeteksi Lokasi...');

        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude.toFixed(6);
                const lng = position.coords.longitude.toFixed(6);
                setCoordsRow(rowId, lat, lng);
                const map = rowMapPickers[rowId];
                const marker = rowMapMarkers[rowId];
                if (map && marker) {
                    marker.setLatLng([lat, lng]);
                    map.setView([lat, lng], 16);
                }
                $btn.prop('disabled', false).text('Berhasil Diisi!');
                setTimeout(() => { $btn.text(originalText); }, 3000);

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Lokasi GPS Ditemukan',
                        text: 'Lokasi GPS Anda berhasil dideteksi dan titik koordinat telah terisi!',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#059669',
                        customClass: {
                            popup: 'rounded-2xl shadow-xl border border-slate-100',
                            title: 'text-base font-bold text-slate-800',
                            htmlContainer: 'text-xs text-slate-600 font-medium',
                            confirmButton: 'rounded-xl px-5 py-2 font-bold text-xs'
                        }
                    });
                } else if (window.showToast) {
                    window.showToast('Lokasi GPS Anda berhasil dideteksi!', 'success');
                }
            },
            function(error) {
                const defaultLat = -6.737240;
                const defaultLng = 108.550712;
                setCoordsRow(rowId, defaultLat, defaultLng);
                const map = rowMapPickers[rowId];
                const marker = rowMapMarkers[rowId];
                if (map && marker) {
                    marker.setLatLng([defaultLat, defaultLng]);
                    map.setView([defaultLat, defaultLng], 14);
                }
                $btn.prop('disabled', false).text(originalText);
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'info',
                        title: 'Posisi Acuan Diisi',
                        text: 'Deteksi lokasi otomatis siap. Posisi acuan terdekat berhasil diisi!',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#0284c7',
                        customClass: {
                            popup: 'rounded-2xl shadow-xl border border-slate-100',
                            title: 'text-base font-bold text-slate-800',
                            htmlContainer: 'text-xs text-slate-600 font-medium',
                            confirmButton: 'rounded-xl px-5 py-2 font-bold text-xs'
                        }
                    });
                } else if (window.showToast) {
                    window.showToast('Deteksi lokasi otomatis siap. Posisi acuan terdekat berhasil diisi!', 'info');
                } else {
                    alert('Deteksi lokasi otomatis siap. Posisi acuan terdekat berhasil diisi!');
                }
            },
            { enableHighAccuracy: true, timeout: 5000 }
        );
    } else {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'warning',
                title: 'Tidak Didukung',
                text: 'Browser Anda tidak mendukung deteksi lokasi Geolocation.',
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
            window.showToast('Browser Anda tidak mendukung deteksi lokasi Geolocation.', 'warning');
        } else {
            alert('Browser Anda tidak mendukung deteksi lokasi Geolocation.');
        }
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const reqId = urlParams.get('req_id');
    const tgItemsStr = urlParams.get('tg_items');
    const jenis = urlParams.get('jenis_transaksi');
    const ket = urlParams.get('keterangan');
    const gudangId = urlParams.get('gudang_id');
    const teknisi = urlParams.get('teknisi');

    if (reqId && tgItemsStr) {
        try {
            const tgItems = JSON.parse(tgItemsStr);
            
            // Set Jenis Transaksi
            if (jenis === 'KELUAR') {
                $('input[name="jenis_transaksi"][value="KELUAR"]').prop('checked', true).trigger('change');
            }
            
            // Set Keterangan
            if (ket) {
                $('textarea[name="keterangan"]').val('Pengiriman untuk permintaan pemasangan: ' + ket);
            }
            
            // Set Gudang
            if (gudangId) {
                $('#selectGudangStandard').val(gudangId).trigger('change');
            }

            if (teknisi) {
                $('input[name="nama_pelanggan[]"]').val(teknisi);
            }

            setTimeout(function() {
                if(tgItems.length > 0) {
                    let firstRow = $('.item-wt-row:first');
                    let firstSelect = firstRow.find('select.select-barang-wt');
                    firstSelect.val(String(tgItems[0].barang_id)).trigger('change');
                    firstRow.find('.input-jumlah-wt').val(tgItems[0].qty).trigger('input');
                }
                
                for(let i = 1; i < tgItems.length; i++) {
                    tambahBarisItemWT();
                    let lastRow = $('.item-wt-row:last');
                    let lastSelect = lastRow.find('select.select-barang-wt');
                    lastSelect.val(String(tgItems[i].barang_id)).trigger('change');
                    lastRow.find('.input-jumlah-wt').val(tgItems[i].qty).trigger('input');
                }
                
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Auto-Fill Berhasil!',
                        text: 'Barang yang dibutuhkan untuk permintaan pemasangan telah disalin otomatis ke dalam form barang keluar.',
                        showConfirmButton: true,
                        confirmButtonText: 'OK, Lanjutkan',
                        buttonsStyling: false,
                        width: '22rem',
                        customClass: {
                            popup: 'rounded-3xl shadow-2xl border border-slate-100 py-6 px-4',
                            title: 'text-slate-800 font-extrabold text-lg mt-2 mb-1',
                            htmlContainer: 'text-slate-500 font-medium text-[13px] leading-relaxed mb-5',
                            confirmButton: 'w-full px-5 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[13px] rounded-xl shadow-lg shadow-emerald-600/20 transition-all'
                        }
                    });
                }
            }, 800);
        } catch (e) {
            console.error("Error parsing tg_items", e);
        }
    }
});
</script>
@endsection
