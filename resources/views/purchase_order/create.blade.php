@extends('layouts.app')

@section('title', 'Buat Purchase Order Baru - Stoknesia')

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
                                    <!-- Container Preview QR Code Realtime -->
                                    <div class="box-qr-preview mt-2 space-y-1 hidden"></div>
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
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 pt-4 border-t border-slate-100">
                <!-- Left Column (6 Cols): Metode Pembayaran & Catatan Pemesanan -->
                <div class="lg:col-span-6 flex flex-col gap-5">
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
                                <div class="px-3 py-3 bg-white border border-slate-200 peer-checked:border-emerald-500 peer-checked:bg-emerald-50/70 peer-checked:text-emerald-700 rounded-xl text-center transition-all shadow-2xs hover:border-slate-300">
                                    <i class="fa-solid fa-money-bill-wave text-base block mb-1 text-slate-500 peer-checked:text-emerald-600"></i>
                                    <span class="text-xs font-bold block">Cash / Tunai</span>
                                </div>
                            </label>

                            <label class="cursor-pointer">
                                <input type="radio" name="metode_pembayaran" value="transfer" class="peer hidden" checked>
                                <div class="px-3 py-3 bg-white border border-slate-200 peer-checked:border-emerald-500 peer-checked:bg-emerald-50/70 peer-checked:text-emerald-700 rounded-xl text-center transition-all shadow-2xs hover:border-slate-300">
                                    <i class="fa-solid fa-building-columns text-base block mb-1 text-slate-500 peer-checked:text-emerald-600"></i>
                                    <span class="text-xs font-bold block">Transfer Bank</span>
                                </div>
                            </label>

                            <label class="cursor-pointer">
                                <input type="radio" name="metode_pembayaran" value="ewallet" class="peer hidden">
                                <div class="px-3 py-3 bg-white border border-slate-200 peer-checked:border-emerald-500 peer-checked:bg-emerald-50/70 peer-checked:text-emerald-700 rounded-xl text-center transition-all shadow-2xs hover:border-slate-300">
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
                        <textarea name="catatan" class="w-full flex-1 p-4 bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all resize-none" rows="4" placeholder="Tuliskan catatan tambahan mengenai instruksi pengiriman atau jadwal penerimaan stok..."></textarea>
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

<!-- Modal Detail Semua Kode QR Aset (Icon-free, Clean & Responsive) -->
<div id="modalDetailQr" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-xs hidden p-4">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-2xl overflow-hidden">
        <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
            <div>
                <h3 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider" id="modalQrTitle">RINCIAN KODE QR ASET</h3>
                <p class="text-[11px] text-slate-500 font-medium" id="modalQrSubtitle">Daftar alokasi kode QR yang akan digenerate</p>
            </div>
            <button type="button" onclick="closeModalDetailQr()" class="px-3 py-1.5 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs rounded-xl transition-all cursor-pointer">
                Tutup
            </button>
        </div>
        <div class="p-6 space-y-4">
            <div class="flex items-center justify-between bg-emerald-50/80 p-3.5 rounded-xl border border-emerald-200/80">
                <span class="text-xs font-bold text-emerald-900" id="modalQrRangeInfo">Rentang Kode: -</span>
                <span class="text-[11px] font-extrabold bg-emerald-200/80 text-emerald-900 px-2.5 py-0.5 rounded-md" id="modalQrCountBadge">0 Unit</span>
            </div>
            <div id="modalQrGridContainer" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2.5 max-h-80 overflow-y-auto p-1">
                <!-- Badges populated dynamically -->
            </div>
        </div>
        <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-100 flex justify-end">
            <button type="button" onclick="closeModalDetailQr()" class="px-5 py-2 bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs rounded-xl transition-all cursor-pointer shadow-xs">
                Selesai
            </button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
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

    // Show Gudang Detail Info on Change
    $('#selectGudang').on('change', function() {
        let opt = $(this).find(':selected');
        let alamat = opt.data('alamat');
        let ket = opt.data('keterangan');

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

    // Realtime QR Code Preview Generator (Ultra-Compact Range Pill & Detail Modal)
    function updateRowQrPreview(tr) {
        let selectOpt = tr.find('.select-barang option:selected');
        let barangId = selectOpt.val();
        let rawText = selectOpt.text() || 'Barang';
        let barangName = rawText.split('(')[0].trim() || 'Barang';
        let tipe = selectOpt.data('tipe') || 'stok';
        let qty = parseInt(tr.find('.input-qty').val()) || 1;
        let container = tr.find('.box-qr-preview');

        if (!barangId || tipe !== 'aset') {
            container.addClass('hidden').empty();
            return;
        }

        let dateStr = new Date().getFullYear().toString() + String(new Date().getMonth() + 1).padStart(2, '0');
        let isAset = tipe === 'aset';
        
        let startSeq = 'AST-' + dateStr + '-0001';
        let startQr = 'QR-' + startSeq;
        let endSeq = 'AST-' + dateStr + '-' + String(qty).padStart(4, '0');
        let endQr = 'QR-' + endSeq;

        let safeName = barangName.replace(/'/g, "\\'");
        let badgesHtml = '';

        if (qty === 1) {
            badgesHtml = `
                <div class="mt-1.5 flex items-center justify-between px-2.5 py-1 bg-emerald-50/90 border border-emerald-200/90 rounded-xl">
                    <span class="text-[11px] font-bold text-emerald-900">QR: <span class="font-mono text-emerald-800">${startQr}</span></span>
                    <span class="text-[9px] font-extrabold text-emerald-700 bg-white border border-emerald-200 px-1.5 py-0.5 rounded">1 Unit (${isAset ? 'Aset' : 'Stok'})</span>
                </div>
            `;
        } else {
            badgesHtml = `
                <div class="mt-1.5 flex items-center justify-between gap-2 px-2.5 py-1.5 bg-emerald-50/90 border border-emerald-200/90 rounded-xl shadow-2xs">
                    <div class="text-[11px] font-bold text-emerald-900 truncate">
                        <span class="text-[9px] text-emerald-700 uppercase tracking-wider font-black block">QR ASET (${qty} UNIT):</span>
                        <span class="font-mono text-[11px]">${startQr}</span> <span class="text-slate-400 font-sans font-normal">s/d</span> <span class="font-mono text-[11px]">${endQr}</span>
                    </div>
                    <button type="button" onclick="showQrDetailModal('${safeName}', '${startQr}', '${endQr}', ${qty}, '${dateStr}', '${isAset ? 'Aset' : 'Stok'}')" class="shrink-0 text-[10px] font-extrabold text-emerald-800 bg-white hover:bg-emerald-100 border border-emerald-300 px-2.5 py-1 rounded-lg transition-all cursor-pointer shadow-2xs">
                        Lihat ${qty} QR
                    </button>
                </div>
            `;
        }

        container.html(badgesHtml).removeClass('hidden');
    }

    window.showQrDetailModal = function(barangName, startQr, endQr, qty, dateStr, tipeStr) {
        $('#modalQrTitle').text('RINCIAN KODE QR: ' + barangName.toUpperCase());
        $('#modalQrSubtitle').text('Generasi otomatis ' + qty + ' unit QR ' + tipeStr);
        $('#modalQrRangeInfo').html('Rentang Kode: <strong class="font-mono text-emerald-800">' + startQr + '</strong> s/d <strong class="font-mono text-emerald-800">' + endQr + '</strong>');
        $('#modalQrCountBadge').text(qty + ' Unit');

        let gridHtml = '';
        for (let i = 1; i <= qty; i++) {
            let seqStr = String(i).padStart(4, '0');
            let codeAset = 'AST-' + dateStr + '-' + seqStr;
            let qrCode = 'QR-' + codeAset;

            gridHtml += `
                <div class="flex items-center justify-between p-2 bg-slate-50 border border-slate-200/80 rounded-xl text-xs font-mono font-bold text-slate-800">
                    <span class="text-emerald-800">${qrCode}</span>
                    <span class="text-[9px] font-sans font-extrabold bg-emerald-100 text-emerald-800 px-1.5 py-0.5 rounded">Unit ${i}</span>
                </div>
            `;
        }

        $('#modalQrGridContainer').html(gridHtml);
        $('#modalDetailQr').removeClass('hidden');
    };

    window.closeModalDetailQr = function() {
        $('#modalDetailQr').addClass('hidden');
    };

    // Auto set harga & generate QR when selecting a barang
    $(document).on('change', '.select-barang', function() {
        let tr = $(this).closest('tr');
        let selectedOption = $(this).find('option:selected');
        let harga = selectedOption.data('harga') || 0;

        tr.find('.input-harga').val(formatRupiahNumber(harga));
        kalkulasiBaris(tr);
        updateRowQrPreview(tr);
    });

    // Update QR Code preview when QTY changes
    $(document).on('input change', '.input-qty', function() {
        let tr = $(this).closest('tr');
        kalkulasiBaris(tr);
        updateRowQrPreview(tr);
    });

    // Tambah Baris Barang
    $('#btnTambahBaris').on('click', function() {
        let firstRow = $('#tbodyBarang tr:first').clone();
        firstRow.find('select.select-barang').val('');
        firstRow.find('.input-harga').val(0);
        firstRow.find('.input-qty').val(1);
        firstRow.find('.input-subtotal').val('0');
        firstRow.find('.box-qr-preview').addClass('hidden').empty();
        firstRow.find('.btn-hapus-baris').prop('disabled', false);
        $('#tbodyBarang').append(firstRow);
        updateButtonHapus();
    });

    // Hapus Baris Barang
    $(document).on('click', '.btn-hapus-baris', function() {
        if ($('#tbodyBarang tr').length > 1) {
            $(this).closest('tr').remove();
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
    }

    // Clean formatting before submit
    $('#formPO').on('submit', function() {
        $('.input-rupiah, #inputDiskon, #inputOngkir, #inputNilaiPPN').each(function() {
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
@endsection
