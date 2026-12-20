@extends('layouts.app')

@section('title', 'Buat Purchase Order Baru - Stoknesia')

@section('styles')
<!-- Select2 CSS for Searchable Dropdown -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Select2 Modern Tailwind Styling */
    .select2-container {
        width: 100% !important;
    }
    .select2-container--default .select2-selection--single {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem !important; /* rounded-xl */
        height: 42px !important;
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
        line-height: 40px !important;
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
        border-color: #479849 !important; /* brand green */
        box-shadow: 0 0 0 3px rgba(71, 152, 73, 0.15) !important;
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
        color: #0f172a !important; /* Force dark text for options */
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #479849 !important; /* brand green */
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
        color: #0f172a !important; /* Force dark text in search */
        background-color: #ffffff !important;
    }
    .select2-search__field:focus {
        border-color: #479849 !important;
        box-shadow: 0 0 0 2px rgba(71, 152, 73, 0.15) !important;
    }
    /* Force text color for rendered selection to fix disappearing issue */
    .select2-selection__rendered, 
    .select2-results__option {
        color: #0f172a !important;
    }
</style>
@endsection

@section('content')
<form action="{{ route('purchase_order.store') }}" method="POST" id="formPO">
    @csrf
    <!-- Header Section -->
    <x-page-header 
        title="Buat Purchase Order Baru" 
        subtitle="Form pembuatan surat pesanan barang baru ke toko / supplier." />

    @if($barang->count() == 0)
    <div class="max-w-6xl mx-auto p-4 mb-6 bg-amber-50 border border-amber-200/80 rounded-2xl flex flex-col sm:flex-row items-center justify-between gap-3 shadow-2xs">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-xl bg-amber-500/15 text-amber-600 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-triangle-exclamation text-sm"></i>
            </div>
            <div>
                <h5 class="text-xs font-bold text-amber-900">Belum Ada Data Barang Terdaftar!</h5>
                <p class="text-[11px] font-medium text-amber-700 mt-0.5">Dropdown barang di bawah masih kosong karena Master Data Barang belum diisi setelah database di-reset.</p>
            </div>
        </div>
        <a href="{{ route('barang.index') }}" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-xs font-bold transition-all shrink-0 shadow-sm flex items-center gap-1.5">
            <i class="fa-solid fa-plus text-[10px]"></i> Tambah Data Barang Sekarang
        </a>
    </div>
    @endif


    <!-- Master Sheet PO Canvas Container -->
    <div class="w-full max-w-6xl mx-auto bg-white rounded-2xl border border-slate-200/90 shadow-xl overflow-hidden mb-12">
        <!-- Top Document Brand Bar -->
        <div class="px-8 py-6 bg-slate-900 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-600 text-white flex items-center justify-center font-bold shadow-md shrink-0">
                    <i class="fa-solid fa-file-invoice text-lg"></i>
                </div>
                <div>
                    <h2 class="font-heading font-extrabold text-lg text-white tracking-tight leading-none">PURCHASE ORDER</h2>
                    <span class="text-[11px] text-emerald-400 font-semibold tracking-wider block mt-1 uppercase">Stoknesia — Sistem Inventoris & Gudang Enterprise</span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <!-- Kode PO Pill Badge -->
                <div class="bg-slate-800/90 border border-slate-700/80 rounded-xl px-4 py-2.5 flex items-center gap-3 text-right shadow-inner">
                    <div>
                        <div class="text-[9px] font-extrabold text-slate-400 uppercase tracking-widest leading-none">NO. DOKUMEN PO</div>
                        <div class="font-mono text-sm font-black text-emerald-400 mt-0.5">{{ $kodePo }}</div>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-emerald-500/10 text-emerald-400 flex items-center justify-center font-mono font-bold text-xs">
                        <i class="fa-solid fa-hashtag text-emerald-400 text-sm"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-8 space-y-8">
            <!-- Section 1: Tanggal Pemesanan & Kode PO -->
            <div class="bg-slate-50/60 rounded-2xl p-5 border border-slate-200/80 shadow-2xs">
                <div class="flex items-center gap-2.5 mb-4 pb-2.5 border-b border-slate-200/60">
                    <div class="w-7 h-7 rounded-lg bg-emerald-100/80 text-emerald-700 flex items-center justify-center text-xs font-bold shrink-0">
                        <i class="fa-regular fa-calendar"></i>
                    </div>
                    <div>
                        <h4 class="font-heading font-extrabold text-slate-900 text-xs uppercase tracking-wider">INFORMASI PEMESANAN</h4>
                        <span class="text-[11px] text-slate-500 font-medium block -mt-0.5">Tentukan tanggal transaksi dan nomor dokumen PO</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">TANGGAL PEMESANAN <span class="text-rose-500">*</span></label>
                        <input type="date" name="tanggal_po" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all shadow-2xs" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">NOMOR PO</label>
                        <input type="text" class="w-full px-4 py-3 bg-slate-100 border border-slate-200/80 rounded-xl font-mono text-xs font-bold text-emerald-700 outline-none cursor-not-allowed" value="{{ $kodePo }}" readonly>
                    </div>

                    @if(auth()->user()->hasRole('Super Admin'))
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">WILAYAH PELAYANAN</label>
                        <select name="wilayah_pelayanan_id" id="selectWilayah" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all shadow-2xs">
                            <option value="">-- Pilih Wilayah (Opsional) --</option>
                            @foreach($wilayahList as $wilayah)
                                <option value="{{ $wilayah->id }}">{{ $wilayah->nama_wilayah }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Section 2: 2 Separate Cards for Supplier and Gudang -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pb-6 border-b border-slate-100">
                <!-- Card 1: Data Supplier / Toko -->
                <div class="space-y-4 bg-slate-50/60 rounded-2xl p-6 border border-slate-200/80 hover:border-slate-300 transition-all shadow-2xs">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200/60">
                        <div class="w-8 h-8 rounded-lg bg-emerald-100/80 text-emerald-700 flex items-center justify-center text-sm font-bold shrink-0">
                            <i class="fa-solid fa-store"></i>
                        </div>
                        <div>
                            <h4 class="font-heading font-extrabold text-slate-900 text-xs uppercase tracking-wider">DATA SUPPLIER / TOKO</h4>
                            <span class="text-[11px] text-slate-500 font-medium block -mt-0.5">Pilih toko / pemasok penerbit barang</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">PILIH SUPPLIER / TOKO <span class="text-rose-500">*</span></label>
                        <select name="pemasok_id" id="selectPemasok" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all shadow-2xs" required>
                            <option value="">-- Pilih Toko/Supplier --</option>
                            @foreach($pemasok as $p)
                                <option value="{{ $p->id }}" 
                                    data-bank="{{ $p->nama_bank }}" 
                                    data-rekening="{{ $p->nomor_rekening }}" 
                                    data-penerima="{{ $p->nama_penerima }}"
                                    data-ewallet-nama="{{ $p->nama_ewallet }}"
                                    data-ewallet-nomor="{{ $p->nomor_ewallet }}"
                                    data-ewallet-akun="{{ $p->nama_akun_ewallet }}"
                                    data-alamat="{{ $p->alamat }}"
                                    data-telepon="{{ $p->telepon }}">
                                    {{ $p->nama_pemasok }} ({{ $p->kode_pemasok }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Dynamic Supplier Detail Box -->
                    <div id="detailPemasokBox" class="p-4 bg-emerald-50/80 rounded-xl border border-emerald-200/80 hidden space-y-1.5 shadow-2xs">
                        <div class="font-heading font-extrabold text-slate-900 text-xs" id="infoNamaToko"></div>
                        <div class="text-[11px] text-slate-600 font-medium" id="infoAlamatToko"></div>
                        <div class="text-[11px] text-emerald-800 font-bold" id="infoRekeningToko"></div>
                    </div>
                </div>

                <!-- Card 2: Gudang Penyimpanan -->
                <div class="space-y-4 bg-slate-50/60 rounded-2xl p-6 border border-slate-200/80 hover:border-slate-300 transition-all shadow-2xs">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200/60">
                        <div class="w-8 h-8 rounded-lg bg-teal-100/80 text-teal-700 flex items-center justify-center text-sm font-bold shrink-0">
                            <i class="fa-solid fa-warehouse"></i>
                        </div>
                        <div>
                            <h4 class="font-heading font-extrabold text-slate-900 text-xs uppercase tracking-wider">GUDANG PENYIMPANAN</h4>
                            <span class="text-[11px] text-slate-500 font-medium block -mt-0.5">Pilih lokasi gudang penerima stok barang</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">GUDANG PENYIMPANAN <span class="text-rose-500">*</span></label>
                        <select name="gudang_id" id="selectGudang" class="w-full px-4 py-3 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all shadow-2xs" required>
                            <option value="">-- Pilih Gudang Tujuan --</option>
                            @foreach($gudangs as $g)
                                <option value="{{ $g->id }}"
                                    {{ old('gudang_id', request('gudang_id')) == $g->id ? 'selected' : '' }}
                                    data-wilayah-id="{{ $g->wilayah_pelayanan_id }}"
                                    data-alamat="{{ $g->alamat_lokasi }}"
                                    data-keterangan="{{ $g->keterangan }}">
                                    {{ ucwords(strtolower($g->nama_gudang)) }} ({{ $g->kode_gudang }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Dynamic Warehouse Detail Box -->
                    <div id="detailGudangBox" class="p-4 bg-teal-50/80 rounded-xl border border-teal-200/80 hidden space-y-1.5 shadow-2xs">
                        <div class="font-heading font-extrabold text-slate-900 text-xs" id="infoNamaGudang"></div>
                        <div class="text-[11px] text-slate-600 font-medium" id="infoAlamatGudang"></div>
                        <div class="text-[11px] text-teal-800 font-bold" id="infoKeteranganGudang"></div>
                    </div>
                </div>
            </div>

            <!-- Table Section: Items Input -->
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-5 bg-emerald-600 rounded-full"></div>
                        <h3 class="font-heading font-extrabold text-slate-900 text-sm uppercase tracking-wider">Rincian Item Barang</h3>
                    </div>
                    <button type="button" class="px-4 py-2 bg-emerald-50 text-emerald-700 border border-emerald-200/80 rounded-xl text-xs font-bold hover:bg-emerald-100 transition-all flex items-center gap-1.5 shadow-2xs" id="btnTambahBaris">
                        <i class="fa-solid fa-plus text-xs"></i> Tambah Baris Barang
                    </button>
                </div>

                <div class="border border-slate-200/80 rounded-2xl overflow-hidden shadow-2xs">
                    <x-table :headers="['NAMA BARANG / ITEM', 'HARGA SATUAN (RP)', 'JUMLAH (QTY)', 'SUBTOTAL (RP)', 'AKSI']">
                        <tbody id="tbodyBarang" class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                            <tr class="row-item hover:bg-slate-50/80 transition-colors align-top">
                                <td class="px-5 py-4 min-w-[320px] align-top">
                                    <select name="barang_id[]" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 select-barang focus:outline-none focus:border-emerald-500" required>
                                        <option value="">-- Pilih Barang --</option>
                                        @foreach($barang as $b)
                                            <option value="{{ $b->id }}" data-harga="{{ $b->harga_beli }}" data-tipe="{{ $b->tipe_item ?? 'stok' }}">{{ $b->nama_barang }} ({{ $b->kode_barang }}) - [{{ strtoupper($b->tipe_item ?? 'stok') }}]</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-5 py-4 min-w-[150px] align-top">
                                    <input type="text" inputmode="numeric" name="harga_satuan[]" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-900 input-harga input-rupiah focus:outline-none focus:border-emerald-500" value="0" required>
                                </td>
                                <td class="px-5 py-4 min-w-[100px] align-top">
                                    <input type="number" name="jumlah[]" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-extrabold text-slate-900 text-center input-qty focus:outline-none focus:border-emerald-500" min="1" value="1" required>
                                </td>
                                <td class="px-5 py-4 min-w-[170px] align-top">
                                    <input type="text" class="w-full px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl font-mono text-xs font-extrabold text-emerald-800 input-subtotal outline-none" value="0" readonly>
                                </td>
                                <td class="px-5 py-4 text-center align-top">
                                    <button type="button" class="w-9 h-9 rounded-xl bg-slate-100 text-slate-400 hover:text-rose-600 flex items-center justify-center transition-colors btn-hapus-baris" disabled>
                                        <i class="fa-solid fa-trash-can text-xs"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </x-table>
                </div>
            </div>

            <!-- Notes & Summary Footer Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 pt-4 border-t border-slate-100 items-start">
                <!-- Left Column (6 Cols): Metode Pembayaran & Catatan Pemesanan -->
                <div class="lg:col-span-6 flex flex-col gap-5">
                    <!-- Skema Pembayaran (CASH vs TERM OF PAYMENT) Card -->
                    <div class="bg-slate-50/70 rounded-2xl p-5 border border-slate-200/70 space-y-4">
                        <div class="flex items-center gap-2 pb-2 border-b border-slate-200/50">
                            <i class="fa-solid fa-clock-rotate-left text-indigo-600 text-sm"></i>
                            <label class="font-heading font-extrabold text-slate-900 text-xs uppercase tracking-wider">SKEMA PEMBAYARAN (TERMS OF PAYMENT)</label>
                            <span class="text-rose-500 text-xs font-bold">*</span>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                            <!-- Option 1: Cash / Tunai -->
                            <label class="cursor-pointer">
                                <input type="radio" name="tipe_pembayaran" value="lunas" class="peer hidden" checked>
                                <div class="p-3 bg-white border border-slate-200 peer-checked:border-emerald-500 peer-checked:bg-emerald-50/80 peer-checked:text-emerald-900 rounded-xl text-center transition-all shadow-2xs hover:border-slate-300 flex flex-col items-center justify-center gap-1.5 h-full">
                                    <i class="fa-solid fa-money-bill-wave text-emerald-600 text-lg"></i>
                                    <div>
                                        <div class="font-extrabold text-xs text-slate-800">Cash / Tunai</div>
                                        <span class="text-[10px] text-slate-400 font-medium block">Lunas Sekaligus</span>
                                    </div>
                                </div>
                            </label>

                            <!-- Option 2: CBD -->
                            <label class="cursor-pointer">
                                <input type="radio" name="tipe_pembayaran" value="cbd" class="peer hidden">
                                <div class="p-3 bg-white border border-slate-200 peer-checked:border-amber-500 peer-checked:bg-amber-50/80 peer-checked:text-amber-900 rounded-xl text-center transition-all shadow-2xs hover:border-slate-300 flex flex-col items-center justify-center gap-1.5 h-full">
                                    <i class="fa-solid fa-hand-holding-dollar text-amber-600 text-lg"></i>
                                    <div>
                                        <div class="font-extrabold text-xs text-slate-800">CBD</div>
                                        <span class="text-[10px] text-slate-400 font-medium block">Bayar Dimuka</span>
                                    </div>
                                </div>
                            </label>

                            <!-- Option 3: COD -->
                            <label class="cursor-pointer">
                                <input type="radio" name="tipe_pembayaran" value="cod" class="peer hidden">
                                <div class="p-3 bg-white border border-slate-200 peer-checked:border-sky-500 peer-checked:bg-sky-50/80 peer-checked:text-sky-900 rounded-xl text-center transition-all shadow-2xs hover:border-slate-300 flex flex-col items-center justify-center gap-1.5 h-full">
                                    <i class="fa-solid fa-truck-ramp-box text-sky-600 text-lg"></i>
                                    <div>
                                        <div class="font-extrabold text-xs text-slate-800">COD</div>
                                        <span class="text-[10px] text-slate-400 font-medium block">Bayar Di Tempat</span>
                                    </div>
                                </div>
                            </label>

                            <!-- Option 4: Termin (Tempo) -->
                            <label class="cursor-pointer">
                                <input type="radio" name="tipe_pembayaran" value="termin" class="peer hidden">
                                <div class="p-3 bg-white border border-slate-200 peer-checked:border-indigo-500 peer-checked:bg-indigo-50/80 peer-checked:text-indigo-900 rounded-xl text-center transition-all shadow-2xs hover:border-slate-300 flex flex-col items-center justify-center gap-1.5 h-full">
                                    <i class="fa-solid fa-calendar-days text-indigo-600 text-lg"></i>
                                    <div>
                                        <div class="font-extrabold text-xs text-slate-800">Termin (Tempo)</div>
                                        <span class="text-[10px] text-slate-400 font-medium block">Cicilan Bertahap</span>
                                    </div>
                                </div>
                            </label>
                        </div>

                        <!-- Container Pengaturan Termin -->
                        <div id="boxOptionsTermin" class="hidden space-y-3 pt-3 border-t border-slate-200/60">

                            <!-- Row 1: Jumlah Termin & Estimasi -->
                            <div class="grid grid-cols-2 gap-3">
                                <!-- Jumlah Termin -->
                                <div>
                                    <label class="flex items-center gap-1.5 text-[10px] font-extrabold uppercase tracking-wider text-slate-600 mb-1.5 whitespace-nowrap">
                                        <i class="fa-solid fa-layer-group text-indigo-500 shrink-0"></i> Jumlah Termin <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative h-[42px]">
                                        <input type="number" name="jumlah_termin" id="inputJumlahTermin" min="1" max="60" value="1"
                                            class="w-full h-full pl-4 pr-12 bg-white border border-indigo-200/80 rounded-xl text-sm font-extrabold text-indigo-900 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all shadow-2xs"
                                            placeholder="1">
                                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-[11px] font-bold text-indigo-500 pointer-events-none">Kali</span>
                                    </div>
                                </div>

                                <!-- Tipe Transaksi ERP -->
                                <div>
                                    <label class="flex items-center gap-1.5 text-[10px] font-extrabold uppercase tracking-wider text-slate-600 mb-1.5 whitespace-nowrap">
                                        <i class="fa-solid fa-file-invoice text-indigo-500 shrink-0"></i> Tipe Transaksi
                                    </label>
                                    <div class="h-[42px] px-3 bg-indigo-50/80 border border-indigo-200/80 rounded-xl flex items-center justify-between shadow-2xs whitespace-nowrap overflow-hidden">
                                        <span class="font-extrabold text-indigo-900 text-xs flex items-center gap-1.5 shrink-0">
                                            <i class="fa-solid fa-shield-halved text-indigo-600 shrink-0"></i> Pembayaran Tempo
                                        </span>
                                        <span class="text-[9px] font-extrabold text-indigo-700 bg-white px-2 py-0.5 rounded-md border border-indigo-100/80 uppercase tracking-wider shrink-0 ml-1">Bertahap</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Row 2: Rincian Timeline Jatuh Tempo Per Termin -->
                            <div class="p-5 bg-slate-50/80 rounded-2xl border border-slate-200/80 shadow-2xs space-y-4">
                                <div class="flex items-center justify-between pb-3.5 border-b border-slate-200/60">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-7 h-7 rounded-lg bg-indigo-600 text-white flex items-center justify-center text-xs font-bold shadow-2xs shrink-0">
                                            <i class="fa-solid fa-timeline text-[11px]"></i>
                                        </div>
                                        <div>
                                            <h5 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">Jadwal Tempo Cicilan</h5>
                                            <p class="text-[11px] text-slate-500 font-medium mt-0.5">Tentukan tanggal jatuh tempo untuk setiap tahap termin</p>
                                        </div>
                                    </div>
                                    <span class="text-[11px] font-extrabold text-indigo-700 bg-indigo-100/80 px-3 py-1 rounded-lg border border-indigo-200/60 shrink-0" id="badgeJumlahTermin">1 Termin</span>
                                </div>
                                <div id="boxListTerminPreview" class="relative pl-7 space-y-4 before:absolute before:left-3.5 before:top-4 before:bottom-4 before:w-0.5 before:bg-indigo-200/80">
                                    <!-- Populated dynamically via JS -->
                                </div>
                            </div>

                            <!-- Row 3: Ringkasan -->
                            <div class="p-3 bg-white rounded-xl border border-slate-200/80 shadow-2xs space-y-2">
                                <div class="flex items-start gap-2">
                                    <i class="fa-solid fa-circle-info text-indigo-500 shrink-0 mt-0.5 text-xs"></i>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider whitespace-nowrap">Skema:</span>
                                            <span class="text-[10px] font-normal text-slate-400 whitespace-nowrap">*Disesuaikan saat Faktur</span>
                                        </div>
                                        <strong id="lblSkemaRingkas" class="block text-xs font-extrabold text-indigo-900 truncate mt-0.5">Pembayaran Tempo (1x Jatuh Tempo)</strong>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Metode Pembayaran Card -->
                    <div class="bg-slate-50/70 rounded-2xl p-5 border border-slate-200/70 space-y-3">
                        <div class="flex items-center gap-2 pb-2 border-b border-slate-200/50">
                            <i class="fa-solid fa-credit-card text-emerald-600 text-sm"></i>
                            <label class="font-heading font-extrabold text-slate-900 text-xs uppercase tracking-wider">METODE PEMBAYARAN</label>
                            <span class="text-rose-500 text-xs font-bold">*</span>
                        </div>
                        <div class="grid grid-cols-3 gap-2.5">
                            <label class="cursor-pointer">
                                <input type="radio" name="metode_pembayaran" value="cash" class="peer hidden">
                                <div class="px-3 py-3 bg-white border border-slate-200 text-slate-700 peer-checked:border-emerald-500 peer-checked:bg-emerald-50/70 peer-checked:text-emerald-700 rounded-xl text-center transition-all shadow-2xs hover:border-slate-300">
                                    <i class="fa-solid fa-money-bill-wave text-base block mb-1 text-slate-500 peer-checked:text-emerald-600"></i>
                                    <span class="text-xs font-bold block">Cash / Tunai</span>
                                </div>
                            </label>

                            <label class="cursor-pointer">
                                <input type="radio" name="metode_pembayaran" value="transfer" class="peer hidden" checked>
                                <div class="px-3 py-3 bg-white border border-slate-200 text-slate-700 peer-checked:border-emerald-500 peer-checked:bg-emerald-50/70 peer-checked:text-emerald-700 rounded-xl text-center transition-all shadow-2xs hover:border-slate-300">
                                    <i class="fa-solid fa-building-columns text-base block mb-1 text-slate-500 peer-checked:text-emerald-600"></i>
                                    <span class="text-xs font-bold block">Transfer Bank</span>
                                </div>
                            </label>

                            <label class="cursor-pointer">
                                <input type="radio" name="metode_pembayaran" value="ewallet" class="peer hidden">
                                <div class="px-3 py-3 bg-white border border-slate-200 text-slate-700 peer-checked:border-emerald-500 peer-checked:bg-emerald-50/70 peer-checked:text-emerald-700 rounded-xl text-center transition-all shadow-2xs hover:border-slate-300">
                                    <i class="fa-solid fa-qrcode text-base block mb-1 text-slate-500 peer-checked:text-emerald-600"></i>
                                    <span class="text-xs font-bold block">E-Wallet / QRIS</span>
                                </div>
                            </label>
                        </div>
                        
                        <!-- Dynamic Payment Detail Box based on Toko & Payment Method -->
                        <div id="infoDetailPembayaranBox" class="mt-2"></div>
                    </div>

                    <!-- Catatan Pemesanan Card -->
                    <div class="bg-slate-50/70 rounded-2xl p-5 border border-slate-200/70 flex flex-col flex-1">
                        <div class="flex items-center gap-2 mb-3 pb-2 border-b border-slate-200/50">
                            <i class="fa-solid fa-sticky-note text-amber-500 text-sm"></i>
                            <label class="font-heading font-extrabold text-slate-900 text-xs uppercase tracking-wider">CATATAN PEMESANAN</label>
                            <span class="text-[10px] font-semibold text-slate-400 ml-auto">Opsional</span>
                        </div>
                        <textarea name="catatan" class="w-full flex-1 p-4 bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all resize-none" rows="4" placeholder="Tuliskan catatan tambahan mengenai instruksi pengiriman atau jadwal penerimaan stok...">{{ old('catatan', request('catatan')) }}</textarea>
                    </div>
                </div>

                <!-- Right Column (6 Cols): Kalkulasi Biaya & Total PO -->
                <div class="lg:col-span-6 space-y-4 bg-slate-50/70 rounded-2xl p-5 border border-slate-200/70">
                    <div class="flex items-center gap-2 pb-2 border-b border-slate-200/50">
                        <i class="fa-solid fa-calculator text-emerald-600 text-sm"></i>
                        <h4 class="font-heading font-extrabold text-slate-900 text-xs uppercase tracking-wider">PEMBAYARAN & BIAYA</h4>
                    </div>

                    <!-- PPN Config Box -->
                    <div class="bg-white p-3.5 rounded-xl border border-slate-200/80 shadow-2xs space-y-2.5">
                        <div class="flex items-center justify-between">
                            <label class="flex items-center gap-2 cursor-pointer select-none group" for="checkPPN">
                                <input type="checkbox" name="kena_ppn" value="1" id="checkPPN" class="hidden">
                                <span id="checkPPNIcon" class="w-5 h-5 rounded-md border-2 border-slate-300 flex items-center justify-center transition-all group-hover:border-emerald-400">
                                    <i class="fa-solid fa-check text-white text-[10px] transition-opacity" style="opacity: 0;"></i>
                                </span>
                                <span class="text-xs font-extrabold uppercase tracking-wider text-slate-700">PPN (Pajak Pertambahan Nilai)</span>
                            </label>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="relative">
                                <label class="block text-[10px] font-bold text-slate-400 mb-1">Persen PPN</label>
                                <input type="number" name="persen_ppn" id="inputPersenPPN" class="w-full pl-3.5 pr-8 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold text-slate-900 text-right focus:outline-none focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all" min="0" max="100" value="11" disabled>
                                <span class="absolute right-3 bottom-[9px] text-slate-400 font-bold text-xs">%</span>
                            </div>
                            <div class="relative">
                                <label class="block text-[10px] font-bold text-slate-400 mb-1">Nilai PPN (Rp)</label>
                                <span class="absolute left-3 bottom-[9px] text-slate-400 font-bold text-xs">Rp</span>
                                <input type="text" inputmode="numeric" name="nilai_ppn_manual" id="inputNilaiPPN" class="w-full pl-9 pr-3.5 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs font-bold text-slate-900 text-right focus:outline-none focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition-all input-rupiah" value="0" disabled>
                            </div>
                        </div>

                        <!-- Opsi PPN: Sebelum vs Sesudah Diskon -->
                        <div class="pt-2 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-500">Hitung PPN Dari:</span>
                            <div class="flex items-center gap-3">
                                <label class="inline-flex items-center gap-1.5 cursor-pointer text-xs font-bold text-slate-700 select-none">
                                    <input type="radio" name="tipe_ppn" value="sebelum_diskon" class="accent-emerald-600 cursor-pointer radio-tipe-ppn" disabled>
                                    <span>Sebelum Diskon</span>
                                </label>
                                <label class="inline-flex items-center gap-1.5 cursor-pointer text-xs font-bold text-slate-700 select-none">
                                    <input type="radio" name="tipe_ppn" value="sesudah_diskon" class="accent-emerald-600 cursor-pointer radio-tipe-ppn" checked disabled>
                                    <span>Sesudah Diskon</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Diskon & Ongkir Grid (Side-by-Side) -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-1">Diskon Pembelian</label>
                            <div class="relative">
                                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs">Rp</span>
                                <input type="text" inputmode="numeric" name="diskon" id="inputDiskon" class="w-full pl-9 pr-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-900 text-right focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all shadow-2xs input-rupiah" value="0">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-1">Ongkos Kirim</label>
                            <div class="relative">
                                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs">Rp</span>
                                <input type="text" inputmode="numeric" name="ongkir" id="inputOngkir" class="w-full pl-9 pr-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-900 text-right focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all shadow-2xs input-rupiah" value="0">
                            </div>
                        </div>
                    </div>

                    <!-- Dark Summary Card -->
                    <div class="bg-slate-900 border border-slate-800 text-white rounded-xl p-5 space-y-3 shadow-lg">
                        <div class="flex justify-between items-center text-xs text-slate-300">
                            <span>Subtotal Barang:</span>
                            <span class="font-bold text-white font-mono" id="textSubtotal">Rp 0</span>
                        </div>
                        <div class="flex justify-between items-center text-xs text-slate-300">
                            <span>PPN (<span id="labelPPNPersen">11</span>%):</span>
                            <span class="font-bold text-emerald-400 font-mono" id="textPPN">Rp 0</span>
                        </div>
                        <div class="flex justify-between items-center text-xs text-slate-300">
                            <span>Diskon:</span>
                            <span class="font-bold text-rose-400 font-mono" id="textDiskon">- Rp 0</span>
                        </div>
                        <div class="flex justify-between items-center text-xs text-slate-300">
                            <span>Ongkos Kirim:</span>
                            <span class="font-bold text-sky-400 font-mono" id="textOngkir">Rp 0</span>
                        </div>
                        <hr class="border-slate-700/80">
                        <div class="flex justify-between items-center pt-1">
                            <span class="font-heading font-extrabold text-xs text-emerald-400 uppercase tracking-wider">TOTAL PO:</span>
                            <span class="font-heading font-black text-white text-2xl tracking-tight font-mono" id="textGrandTotal">Rp 0</span>
                        </div>
                    </div>
                </div>
            </div>


        </div>

        <!-- Master Sheet Footer Action Bar -->
        <div class="px-8 py-5 bg-slate-50 border-t border-slate-200/80 flex items-center justify-between">
            <span class="text-xs text-slate-500 font-semibold flex items-center gap-2">
                <i class="fa-solid fa-shield-halved text-emerald-600 text-sm"></i>
                Dokumen PO Resmi Stoknesia Enterprise
            </span>
            <div class="flex items-center gap-3">
                <a href="{{ route('purchase_order.index') }}" class="px-5 py-2.5 bg-white border border-slate-300 text-slate-700 rounded-xl font-bold text-xs hover:bg-slate-100 transition-colors shadow-2xs">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5 cursor-pointer">
                    <i class="fa-solid fa-check-double me-1.5 text-xs"></i> Selesai & Simpan PO
                </button>
            </div>
</form>
@endsection

@section('scripts')
<!-- Select2 JS for Searchable Dropdown -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize Select2 on Wilayah, Supplier and Gudang
    $('#selectWilayah').select2({
        placeholder: '-- Pilih Wilayah (Opsional) --',
        allowClear: true,
        width: '100%'
    });

    $('#selectPemasok').select2({
        placeholder: '-- Pilih Toko/Supplier --',
        allowClear: true,
        width: '100%'
    });

    $('#selectGudang').select2({
        placeholder: '-- Pilih Gudang Tujuan --',
        allowClear: true,
        width: '100%'
    });

    // Function to disable already selected items across all dynamic dropdown rows (Option B)
    function updateDisabledOptionsPO() {
        let selectedValues = [];
        $('.select-barang').each(function() {
            let val = $(this).val();
            if (val) {
                selectedValues.push(val.toString());
            }
        });

        $('.select-barang').each(function() {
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

    function initSelect2OnBarang(el) {
        if (typeof $.fn.select2 === 'undefined') return;
        const $el = $(el);
        if ($el.data('select2')) {
            $el.select2('destroy');
        }
        $el.select2({
            placeholder: '-- Pilih Barang --',
            allowClear: true,
            width: '100%',
            templateResult: formatSelect2BarangPO,
            templateSelection: formatSelect2BarangSelectionPO
        });
    }

    function formatSelect2BarangPO(option) {
        if (!option.id) return option.text;
        const $opt = $(option.element);
        const tipe = $opt.data('tipe') || 'stok';
        const isAset = (tipe === 'aset');
        const isDisabled = option.disabled;
        
        const badgeTipe = isAset
            ? `<span class="px-2 py-0.5 rounded-md bg-indigo-100 text-indigo-800 border border-indigo-200 text-[10px] font-extrabold inline-flex items-center gap-1 shadow-2xs shrink-0"><i class="fa-solid fa-qrcode text-[9px]"></i> ASET</span>`
            : `<span class="px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 border border-emerald-200 text-[10px] font-extrabold inline-flex items-center gap-1 shadow-2xs shrink-0"><i class="fa-solid fa-boxes-stacked text-[9px]"></i> STOK</span>`;

        const badgeDisabled = isDisabled
            ? `<span class="ms-auto px-2.5 py-0.5 rounded-md bg-rose-100 text-rose-700 text-[10px] font-extrabold border border-rose-200 shrink-0">Sudah Dipilih</span>`
            : '';

        return $(`
            <div class="flex items-center justify-between w-full gap-2 ${isDisabled ? 'opacity-50' : ''}">
                <div class="flex items-center gap-2 min-w-0">
                    ${badgeTipe}
                    <span class="font-bold text-slate-800 text-xs truncate">${option.text}</span>
                </div>
                ${badgeDisabled}
            </div>
        `);
    }

    function formatSelect2BarangSelectionPO(option) {
        if (!option.id) return option.text;
        const $opt = $(option.element);
        const tipe = $opt.data('tipe') || 'stok';
        const isAset = (tipe === 'aset');

        const badgeTipe = isAset
            ? `<span class="px-2 py-0.5 rounded-md bg-indigo-100 text-indigo-800 border border-indigo-200 text-[10px] font-extrabold me-1.5 inline-flex items-center gap-1 shrink-0"><i class="fa-solid fa-qrcode text-[9px]"></i> Aset</span>`
            : `<span class="px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 border border-emerald-200 text-[10px] font-extrabold me-1.5 inline-flex items-center gap-1 shrink-0"><i class="fa-solid fa-boxes-stacked text-[9px]"></i> Stok</span>`;

        return $(`
            <span class="inline-flex items-center font-bold text-slate-900 text-xs truncate">
                ${badgeTipe}
                <span class="truncate">${option.text}</span>
            </span>
        `);
    }

    // Initialize Select2 on initial item row
    $('.select-barang').each(function() {
        initSelect2OnBarang(this);
    });

    // Function to update dynamic payment detail box
    function updateDetailMetodePembayaran() {
        let opt = $('#selectPemasok').find(':selected');
        let hasPemasok = $('#selectPemasok').val() !== '';
        let namaToko = opt.text().trim();
        let bank = opt.data('bank');
        let rek = opt.data('rekening');
        let penerima = opt.data('penerima');
        let ewNama = opt.data('ewallet-nama');
        let ewNomor = opt.data('ewallet-nomor');
        let ewAkun = opt.data('ewallet-akun');
        let metode = $('input[name="metode_pembayaran"]:checked').val();

        let $box = $('#infoDetailPembayaranBox');
        
        if (!hasPemasok) {
            $box.html(`
                <div class="p-3 bg-amber-50/80 border border-amber-200/80 rounded-xl text-amber-800 text-[11px] font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-amber-600 text-xs"></i>
                    <span>Pilih Supplier / Toko terlebih dahulu untuk melihat info detail pembayaran.</span>
                </div>
            `);
            return;
        }

        if (metode === 'transfer') {
            if (bank || rek || penerima) {
                $box.html(`
                    <div class="p-3.5 bg-emerald-50/90 border border-emerald-200/90 rounded-xl space-y-1.5 shadow-2xs">
                        <div class="flex items-center gap-2 font-bold text-emerald-900 text-xs border-b border-emerald-200/60 pb-1.5">
                            <i class="fa-solid fa-building-columns text-emerald-600"></i>
                            <span>Info Rekening Transfer Bank — ${namaToko}</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-[11px] pt-0.5">
                            <div>
                                <span class="text-slate-500 font-semibold block">Nama Bank:</span>
                                <span class="font-bold text-slate-900">${bank || '-'}</span>
                            </div>
                            <div>
                                <span class="text-slate-500 font-semibold block">Nomor Rekening:</span>
                                <span class="font-mono font-black text-slate-900 text-xs">${rek || '-'}</span>
                            </div>
                            <div>
                                <span class="text-slate-500 font-semibold block">Atas Nama (a.n.):</span>
                                <span class="font-bold text-emerald-800">${penerima || '-'}</span>
                            </div>
                        </div>
                    </div>
                `);
            } else {
                $box.html(`
                    <div class="p-3 bg-slate-100/80 border border-slate-200/80 rounded-xl text-slate-600 text-[11px] font-semibold flex items-center gap-2">
                        <i class="fa-solid fa-triangle-exclamation text-amber-500 text-xs"></i>
                        <span>Toko <b>${namaToko}</b> belum mendaftarkan data Rekening Bank.</span>
                    </div>
                `);
            }
        } else if (metode === 'ewallet') {
            if (ewNama || ewNomor || ewAkun) {
                $box.html(`
                    <div class="p-3.5 bg-indigo-50/90 border border-indigo-200/90 rounded-xl space-y-1.5 shadow-2xs">
                        <div class="flex items-center gap-2 font-bold text-indigo-900 text-xs border-b border-indigo-200/60 pb-1.5">
                            <i class="fa-solid fa-qrcode text-indigo-600"></i>
                            <span>Info E-Wallet / QRIS — ${namaToko}</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-[11px] pt-0.5">
                            <div>
                                <span class="text-slate-500 font-semibold block">Nama E-Wallet:</span>
                                <span class="font-bold text-slate-900">${ewNama || '-'}</span>
                            </div>
                            <div>
                                <span class="text-slate-500 font-semibold block">Nomor E-Wallet:</span>
                                <span class="font-mono font-black text-slate-900 text-xs">${ewNomor || '-'}</span>
                            </div>
                            <div>
                                <span class="text-slate-500 font-semibold block">Atas Nama (a.n.):</span>
                                <span class="font-bold text-indigo-800">${ewAkun || '-'}</span>
                            </div>
                        </div>
                    </div>
                `);
            } else {
                $box.html(`
                    <div class="p-3 bg-slate-100/80 border border-slate-200/80 rounded-xl text-slate-600 text-[11px] font-semibold flex items-center gap-2">
                        <i class="fa-solid fa-triangle-exclamation text-amber-500 text-xs"></i>
                        <span>Toko <b>${namaToko}</b> belum mendaftarkan data E-Wallet.</span>
                    </div>
                `);
            }
        } else if (metode === 'cash') {
            $box.html(`
                <div class="p-3 bg-emerald-50/80 border border-emerald-200/80 rounded-xl text-emerald-800 text-[11px] font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-money-bill-wave text-emerald-600 text-xs"></i>
                    <span>Pembayaran dilakukan secara Tunai / Cash saat penyerahan barang dari toko <b>${namaToko}</b>.</span>
                </div>
            `);
        }
    }

    // Trigger update on Payment Method radio change
    $('input[name="metode_pembayaran"]').on('change', function() {
        updateDetailMetodePembayaran();
    });

    // Toggle File Perjanjian & Options container based on Skema Pembayaran (Cash vs Term of Payment)
    $('input[name="tipe_pembayaran"]').on('change', function() {
        if ($(this).val() === 'termin') {
            $('#boxOptionsTermin').removeClass('hidden');
            updatePreviewTermin();
        } else {
            $('#boxOptionsTermin').addClass('hidden');
        }
    });

    // Custom number input listener for Jumlah Termin & Tanggal PO
    $('#inputJumlahTermin, input[name="tanggal_po"]').on('input change', function() {
        updatePreviewTermin();
    });

    function formatDateToYYYYMMDD(d) {
        let year = d.getFullYear();
        let month = String(d.getMonth() + 1).padStart(2, '0');
        let day = String(d.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    function updatePreviewTermin() {
        let tipe = $('input[name="tipe_pembayaran"]:checked').val();
        if (tipe !== 'termin') return;

        let n = parseInt($('#inputJumlahTermin').val()) || 1;
        if (n < 1) n = 1;

        let skemaLabel = n === 1 ? `Pembayaran Tempo (1x Jatuh Tempo)` : `Penagihan Berkelanjutan (${n}x Cicilan Tempo)`;
        $('#lblSkemaRingkas').text(skemaLabel);

        // Get base date from tanggal_po input or today
        let poDateVal = $('input[name="tanggal_po"]').val();
        let baseDate = poDateVal ? new Date(poDateVal + 'T00:00:00') : new Date();

        // Calculate tomorrow (H+1) as absolute minimum allowed due date
        // Must be after baseDate (tanggal PO) and after today
        let now = new Date();
        now.setHours(0, 0, 0, 0);
        let minAllowedDateObj = new Date(Math.max(baseDate.getTime(), now.getTime()));
        minAllowedDateObj.setDate(minAllowedDateObj.getDate() + 1); // Strictly next day (H+1)
        let minAllowedStr = formatDateToYYYYMMDD(minAllowedDateObj);

        // Render dynamic timeline items with interactive date inputs
        let listHtml = '';
        for (let i = 1; i <= n; i++) {
            let isTerdekat = (i === 1);
            let isFinal = (i === n);

            // Default due date: Termin 1 is at least +30 days (or +30 * i days from base date)
            let dueDate = new Date(baseDate);
            dueDate.setDate(dueDate.getDate() + (i * 30));
            // Ensure default date is not before minAllowedDateObj
            if (dueDate < minAllowedDateObj) {
                dueDate = new Date(minAllowedDateObj);
            }
            let formattedDueDate = formatDateToYYYYMMDD(dueDate);

            listHtml += `
                <div class="relative group">
                    <!-- Timeline Node Icon -->
                    <div class="absolute -left-[35px] top-3.5 w-6 h-6 rounded-full ${isTerdekat ? 'bg-indigo-600 ring-4 ring-indigo-100 text-white' : 'bg-white border-2 border-indigo-400 text-indigo-600'} flex items-center justify-center text-[10px] font-black shadow-2xs z-10">
                        ${i}
                    </div>

                    <!-- Timeline Content Card (Clean Modern Grid Layout) -->
                    <div class="p-4 bg-white rounded-xl border ${isTerdekat ? 'border-indigo-300 ring-1 ring-indigo-500/10 shadow-xs' : 'border-slate-200/80'} transition-all hover:border-indigo-300 space-y-3">
                        <!-- Top Header: Judul & Badge -->
                        <div class="flex items-center justify-between gap-2 pb-2.5 border-b border-slate-100">
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-black ${isTerdekat ? 'text-indigo-900' : 'text-slate-800'}">Termin ${i}</span>
                                ${isTerdekat ? '<span class="px-2 py-0.5 bg-indigo-600 text-white rounded-md text-[9px] font-extrabold uppercase tracking-wider inline-flex items-center gap-1 shadow-2xs"><i class="fa-solid fa-clock text-[8px]"></i>Pembayaran Terdekat</span>' : (isFinal ? '<span class="px-2 py-0.5 bg-slate-100 text-slate-600 rounded-md text-[9px] font-bold uppercase tracking-wider">Pelunasan Akhir</span>' : '')}
                            </div>
                            <span class="text-[10px] text-slate-400 font-semibold hidden sm:inline-block">
                                ${isTerdekat ? 'Tahap Awal' : `Tahap ${i}`}
                            </span>
                        </div>

                        <!-- Bottom Row: Keterangan (Kiri) & Datepicker (Kanan) Rapi -->
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <p class="text-[11px] ${isTerdekat ? 'text-indigo-600/90 font-medium' : 'text-slate-500'} m-0">
                                ${isTerdekat ? 'Tagihan awal penyerahan barang' : `Tagihan susulan ke-${i}`}
                            </p>

                            <div class="flex items-center gap-2 shrink-0">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap">Jatuh Tempo:</span>
                                <input type="date" name="tanggal_jatuh_tempo_termin[]" value="${formattedDueDate}" min="${minAllowedStr}" class="input-tgl-termin px-3 py-1.5 bg-slate-50 hover:bg-white border border-slate-200 rounded-lg text-xs font-bold text-slate-800 focus:outline-none focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all shadow-2xs cursor-pointer" required>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }
        $('#boxListTerminPreview').html(listHtml);
        $('#badgeJumlahTermin').text(n + ' Termin');
    }

    // Prevent manually picking today or past dates on termin datepicker
    $(document).on('change', '.input-tgl-termin', function() {
        let minVal = $(this).attr('min');
        if (minVal && $(this).val() && $(this).val() < minVal) {
            alert('Tanggal jatuh tempo termin tidak boleh hari ini atau tanggal sebelumnya. Minimal adalah besok (' + minVal + ').');
            $(this).val(minVal);
        }
    });

    // Show Pemasok Detail Info on Change
    $('#selectPemasok').on('change', function() {
        let opt = $(this).find(':selected');
        let bank = opt.data('bank');
        let rek = opt.data('rekening');
        let penerima = opt.data('penerima');
        let ewNama = opt.data('ewallet-nama');
        let ewNomor = opt.data('ewallet-nomor');
        let ewAkun = opt.data('ewallet-akun');
        let alamat = opt.data('alamat');
        let telp = opt.data('telepon');

        if ($(this).val()) {
            $('#infoNamaToko').text(opt.text().trim());
            $('#infoAlamatToko').text(alamat ? 'Alamat: ' + alamat : 'Alamat: -');
            let rekText = bank || rek ? 'Rek: ' + (bank || '') + ' ' + (rek || '') : 'Rekening: -';
            if (penerima) {
                rekText += ' (a.n. ' + penerima + ')';
            }
            if (ewNama || ewNomor || ewAkun) {
                rekText += ' | E-Wallet: ' + (ewNama || '') + ' ' + (ewNomor || '');
                if (ewAkun) {
                    rekText += ' (a.n. ' + ewAkun + ')';
                }
            }
            if (telp) {
                rekText += ' | Telp: ' + telp;
            }
            $('#infoRekeningToko').text(rekText);
            $('#detailPemasokBox').removeClass('hidden');
        } else {
            $('#detailPemasokBox').addClass('hidden');
        }

        updateDetailMetodePembayaran();
    });

    // Initial run
    updateDetailMetodePembayaran();

    // Filter Gudang by Wilayah Pelayanan (Khusus Super Admin)
    const $selectWilayah = $('select[name="wilayah_pelayanan_id"]');
    if ($selectWilayah.length > 0) {
        const $selectGudang = $('#selectGudang');
        
        // Simpan data option asli ke array
        const allGudangOptions = [];
        $selectGudang.find('option').each(function() {
            if ($(this).val() !== '') {
                allGudangOptions.push({
                    value: $(this).val(),
                    text: $(this).text(),
                    wilayahId: $(this).attr('data-wilayah-id'),
                    alamat: $(this).attr('data-alamat'),
                    keterangan: $(this).attr('data-keterangan')
                });
            }
        });

        function applyWilayahFilter(wilayahId) {
            $selectGudang.empty();

            if (!wilayahId) {
                // Jangan muncul list-listan gudang jika wilayah pelayanan belum dipilih
                $selectGudang.append('<option value="">-- Pilih Wilayah Pelayanan Terlebih Dahulu --</option>');
                $selectGudang.prop('disabled', true);
                $selectGudang.val('').trigger('change');
                $('#detailGudangBox').addClass('hidden');
                return;
            }

            // Jika wilayah dipilih, aktifkan dropdown gudang dan filter hanya gudang sesuai wilayah
            $selectGudang.prop('disabled', false);
            $selectGudang.append('<option value="">-- Pilih Gudang Tujuan --</option>');

            let matchingCount = 0;
            allGudangOptions.forEach(function(opt) {
                if (opt.wilayahId == wilayahId) {
                    let $newOpt = $('<option></option>')
                        .attr('value', opt.value)
                        .attr('data-wilayah-id', opt.wilayahId)
                        .attr('data-alamat', opt.alamat)
                        .attr('data-keterangan', opt.keterangan)
                        .text(opt.text);
                    $selectGudang.append($newOpt);
                    matchingCount++;
                }
            });

            if (matchingCount === 0) {
                $selectGudang.append('<option value="" disabled>-- Tidak ada gudang di wilayah ini --</option>');
            }

            $selectGudang.val('').trigger('change');
            $('#detailGudangBox').addClass('hidden');
        }

        $selectWilayah.on('change', function() {
            applyWilayahFilter($(this).val());
        });
        
        // Initial setup on page load
        applyWilayahFilter($selectWilayah.val());
    }

    // Show Gudang Detail Info on Change
    $('#selectGudang').on('change', function() {
        let opt = $(this).find(':selected');
        let alamat = opt.attr('data-alamat');
        let ket = opt.attr('data-keterangan');

        if ($(this).val()) {
            $('#infoNamaGudang').text(opt.text().trim());
            $('#infoAlamatGudang').text(alamat ? 'Alamat: ' + alamat : 'Alamat: -');
            $('#infoKeteranganGudang').text(ket ? 'Ket: ' + ket : 'Keterangan: -');
            $('#detailGudangBox').removeClass('hidden');
        } else {
            $('#detailGudangBox').addClass('hidden');
        }
    });

    // Auto set harga when selecting barang
    $(document).on('change', '.select-barang', function() {
        let harga = $(this).find(':selected').data('harga') || 0;
        let tr = $(this).closest('tr');
        tr.find('.input-harga').val(new Intl.NumberFormat('id-ID').format(harga));
        kalkulasiBaris(tr);
    });

    // Recalculate row on input change
    $(document).on('input', '.input-harga, .input-qty', function() {
        let tr = $(this).closest('tr');
        kalkulasiBaris(tr);
    });

    // PPN checkbox toggle - enable/disable both inputs + update icon
    $('#checkPPN').on('change', function() {
        let isChecked = $(this).is(':checked');
        let iconBox = $('#checkPPNIcon');
        let checkIcon = iconBox.find('i');

        if (isChecked) {
            iconBox.css({ 'background-color': '#059669', 'border-color': '#059669' });
            checkIcon.css('opacity', '1');
        } else {
            iconBox.css({ 'background-color': 'transparent', 'border-color': '#cbd5e1' });
            checkIcon.css('opacity', '0');
            $('#inputNilaiPPN').val('0');
        }

        $('#inputPersenPPN').prop('disabled', !isChecked);
        $('#inputNilaiPPN').prop('disabled', !isChecked);
        $('.radio-tipe-ppn').prop('disabled', !isChecked);
        hitungkanSemua();
    });

    // PPN tipe change (sebelum vs sesudah diskon)
    $('.radio-tipe-ppn').on('change', function() {
        ppnManualEdit = false;
        hitungkanSemua();
    });

    // PPN percentage input change → auto-calculate PPN rupiah value
    let ppnManualEdit = false;
    $('#inputPersenPPN').on('input change', function() {
        let val = parseFloat($(this).val()) || 0;
        if (val < 0) $(this).val(0);
        if (val > 100) $(this).val(100);
        ppnManualEdit = false; // reset manual flag when percentage changes
        hitungkanSemua();
    });

    // PPN rupiah value manual input → user is overriding the calculated value
    $('#inputNilaiPPN').on('input', function() {
        ppnManualEdit = true; // mark as manual edit
        hitungkanSemua();
    });

    // Diskon input change
    $('#inputDiskon').on('input', function() {
        ppnManualEdit = false; // recalc PPN when diskon changes
        hitungkanSemua();
    });

    // Ongkir input change
    $('#inputOngkir').on('input', function() {
        hitungkanSemua();
    });

    // Auto set harga when selecting a barang
    $(document).on('change', '.select-barang', function() {
        let tr = $(this).closest('tr');
        let selectedOption = $(this).find('option:selected');
        let harga = selectedOption.data('harga') || 0;

        tr.find('.input-harga').val(formatRupiahNumber(harga));
        updateDisabledOptionsPO();
        kalkulasiBaris(tr);
    });

    // Update subtotal when QTY changes
    $(document).on('input change', '.input-qty', function() {
        let tr = $(this).closest('tr');
        kalkulasiBaris(tr);
    });

    // Tambah Baris Barang
    $('#btnTambahBaris').on('click', function() {
        let firstRow = $('#tbodyBarang tr:first').clone();
        firstRow.find('.select2-container').remove();
        let $select = firstRow.find('select.select-barang');
        $select.removeClass('select2-hidden-accessible').removeAttr('data-select2-id').show();
        $select.find('option').removeAttr('data-select2-id').prop('selected', false);
        $select.val('');

        firstRow.find('.input-harga').val(0);
        firstRow.find('.input-qty').val(1);
        firstRow.find('.input-subtotal').val('0');
        firstRow.find('.btn-hapus-baris').prop('disabled', false);
        $('#tbodyBarang').append(firstRow);
        updateDisabledOptionsPO();
        initSelect2OnBarang($select[0]);
        updateButtonHapus();
    });

    // Hapus Baris Barang
    $(document).on('click', '.btn-hapus-baris', function() {
        if ($('#tbodyBarang tr').length > 1) {
            $(this).closest('tr').remove();
            updateDisabledOptionsPO();
            updateButtonHapus();
            ppnManualEdit = false;
            hitungkanSemua();
        }
    });

    function updateButtonHapus() {
        if ($('#tbodyBarang tr').length <= 1) {
            $('#tbodyBarang tr:first .btn-hapus-baris').prop('disabled', true);
        } else {
            $('#tbodyBarang .btn-hapus-baris').prop('disabled', false);
        }
    }

    function kalkulasiBaris(tr) {
        let rawVal = tr.find('.input-harga').val() || '0';
        let harga = parseFloat(rawVal.toString().replace(/\D/g, '')) || 0;
        let qty = parseInt(tr.find('.input-qty').val()) || 0;
        let sub = harga * qty;
        tr.find('.input-subtotal').val(formatRupiahNumber(sub));
        ppnManualEdit = false; // recalc PPN when item changes
        hitungkanSemua();
    }

    function hitungkanSemua() {
        let subtotal = 0;
        $('#tbodyBarang tr').each(function() {
            let rawVal = $(this).find('.input-harga').val() || '0';
            let harga = parseFloat(rawVal.toString().replace(/\D/g, '')) || 0;
            let qty = parseInt($(this).find('.input-qty').val()) || 0;
            subtotal += (harga * qty);
        });

        let rawDiskon = $('#inputDiskon').val() || '0';
        let diskon = parseFloat(rawDiskon.toString().replace(/\D/g, '')) || 0;
        let subtotalSetelahDiskon = Math.max(0, subtotal - diskon);

        let kenaPpn = $('#checkPPN').is(':checked');
        let persenPpn = parseFloat($('#inputPersenPPN').val()) || 0;
        let tipePpn = $('input[name="tipe_ppn"]:checked').val() || 'sesudah_diskon';
        let ppn = 0;

        if (kenaPpn) {
            if (ppnManualEdit) {
                // User manually edited the PPN value → use their value
                let rawPpn = $('#inputNilaiPPN').val() || '0';
                ppn = parseFloat(rawPpn.toString().replace(/\D/g, '')) || 0;
            } else {
                // Auto-calculate from percentage (sebelum vs sesudah diskon)
                let basisPpn = (tipePpn === 'sesudah_diskon') ? subtotalSetelahDiskon : subtotal;
                ppn = Math.round(basisPpn * (persenPpn / 100));
                $('#inputNilaiPPN').val(formatRupiahNumber(ppn));
            }
        }

        let rawOngkir = $('#inputOngkir').val() || '0';
        let ongkir = parseFloat(rawOngkir.toString().replace(/\D/g, '')) || 0;

        let grandTotal = Math.round(subtotalSetelahDiskon + ppn + ongkir);

        $('#textSubtotal').text('Rp ' + formatRupiahNumber(subtotal));
        $('#textDiskon').text('- Rp ' + formatRupiahNumber(diskon));
        $('#textOngkir').text('Rp ' + formatRupiahNumber(ongkir));
        $('#labelPPNPersen').text(persenPpn);
        $('#textPPN').text('Rp ' + formatRupiahNumber(ppn));
        $('#textGrandTotal').text('Rp ' + formatRupiahNumber(grandTotal));

        updatePreviewTermin();
    }

    // Clean formatting before submit
    $('#formPO').on('submit', function() {
        $('.input-rupiah, #inputDiskon, #inputOngkir, #inputNilaiPPN, .input-nominal-termin').each(function() {
            let rawVal = $(this).val();
            let cleanVal = rawVal.replace(/[^0-9]/g, '');
            $(this).val(cleanVal);
        });
    });

    function formatRupiahNumber(num) {
        return new Intl.NumberFormat('id-ID').format(num);
    }
});
</script>

@if(request()->query('po_items'))
<input type="hidden" name="permintaan_barang_id" form="formPO" value="{{ request()->query('req_id') }}">
<script>
    $(function() {
        let poItemsStr = '{!! request()->query("po_items") !!}';
        if (poItemsStr) {
            try {
                let poItems = JSON.parse(poItemsStr);
                
                // Set timeout to ensure select2 and everything is loaded
                setTimeout(function() {
                    if ($('#selectGudang').val()) {
                        $('#selectGudang').trigger('change');
                    }
                    if(poItems.length > 0) {
                        let firstRow = $('#tbodyBarang tr:first');
                        let firstSelect = firstRow.find('select.select-barang');
                        firstSelect.val(poItems[0].barang_id).trigger('change');
                        firstRow.find('.input-qty').val(poItems[0].qty).trigger('input');
                    }
                    
                    for(let i = 1; i < poItems.length; i++) {
                        $('#btnTambahBaris').click();
                        let lastRow = $('#tbodyBarang tr:last');
                        let lastSelect = lastRow.find('select.select-barang');
                        lastSelect.val(poItems[i].barang_id).trigger('change');
                        lastRow.find('.input-qty').val(poItems[i].qty).trigger('input');
                    }
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Auto-Fill Berhasil!',
                        text: 'Barang yang kurang dari stok gudang telah diisi otomatis ke dalam form PO.',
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
                }, 500);
            } catch (e) {
                console.error("Error parsing po_items", e);
            }
        }
    });
</script>
@endif

@endsection
