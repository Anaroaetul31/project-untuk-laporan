@extends('layouts.app')

@section('title', 'Input Supplier Invoice - Stoknesia')

@section('content')
<form action="{{ route('faktur_pemasok.store') }}" method="POST" enctype="multipart/form-data" id="formFaktur">
    @csrf
    <!-- Header Section -->
    <x-page-header 
        title="Supplier Invoice & Penerimaan Barang" 
        subtitle="Proses pengiriman barang dari pemasok & rekonsiliasi penyesuaian harga riil.">
        <x-slot:actions>
            <a href="{{ route('faktur_pemasok.index') }}" class="px-4 py-2.5 bg-white border border-slate-300 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-all shadow-xs">
                Batal
            </a>
            <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5 cursor-pointer">
                <i class="fa-solid fa-floppy-disk me-1.5"></i> Simpan Faktur
            </button>
        </x-slot:actions>
    </x-page-header>

    @if ($errors->any())
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center gap-3">
            <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center font-bold text-sm shrink-0">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
            <div>
                <strong class="block font-bold text-sm mb-0.5">Mohon Lengkapi Data Faktur:</strong>
                <ul class="list-disc list-inside space-y-0.5 text-rose-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="w-full mb-6">
        <!-- Kartu Input Faktur (Spacious & Clean Layout) -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-card p-6 sm:p-7">
            <div>
                <div class="flex items-center gap-3.5 mb-6 border-b border-slate-100 pb-4">
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center font-bold shrink-0">
                        <i class="fa-regular fa-file-lines text-base"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-extrabold text-slate-900 text-base">Detail Dokumen Faktur</h3>
                        <p class="text-xs text-slate-500 font-medium">Informasi penagihan invoice resmi dari toko/supplier</p>
                    </div>
                </div>

                <div class="space-y-5">
                    <!-- Row 1: Select PO, No. Invoice, & Upload File Invoice -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Purchase Order (PO) <span class="text-rose-500">*</span></label>
                            <select name="purchase_order_id" id="selectPO" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all shadow-2xs" required>
                                <option value="">Pilih Nomor PO...</option>
                                @foreach($purchaseOrders as $po)
                                    <option value="{{ $po->id }}" {{ request('po_id') == $po->id ? 'selected' : '' }}>
                                        {{ $po->kode_po }} - {{ $po->pemasok->nama_pemasok ?? '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor Invoice Supplier <span class="text-rose-500">*</span></label>
                            <input type="text" name="nomor_faktur_toko" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 transition-all shadow-2xs" placeholder="Contoh: INV-TC-0992" required>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Upload File Invoice <span class="text-slate-400 font-medium">(Opsional)</span></label>
                            <input type="file" name="file_faktur" class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 focus:outline-none focus:bg-white focus:border-indigo-500 transition-all shadow-2xs cursor-pointer" accept=".pdf,.png,.jpg,.jpeg">
                        </div>
                    </div>

                    <!-- Row 2: Tipe Pembayaran (Diteruskan dari PO) & Nominal DP & File Perjanjian -->
                    <input type="hidden" name="tipe_pembayaran" id="inputTipePembayaran" value="lunas">
                    
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 pt-2 border-t border-slate-100">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Skema Pembayaran PO <span class="text-rose-500">*</span></label>
                            <div class="p-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-indigo-700 flex items-center justify-between shadow-2xs">
                                <span id="textTipePembayaran" class="flex items-center gap-1.5">
                                    <i class="fa-solid fa-circle-check text-emerald-600"></i> LUNAS (Sekaligus / Cash)
                                </span>
                                <span class="text-[10px] bg-indigo-100 text-indigo-800 px-2 py-0.5 rounded-md font-extrabold">Ditetapkan PO</span>
                            </div>
                        </div>

                        <div id="boxNominalDp" class="hidden">
                            <label class="block text-xs font-bold text-amber-700 mb-1.5">Nominal Uang Muka (DP 1) <span class="text-slate-400 font-medium">(Opsional)</span></label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs">Rp</span>
                                <input type="text" inputmode="numeric" name="nominal_dp" id="inputNominalDp" class="w-full pl-9 pr-3 py-2.5 bg-amber-50/50 border border-amber-200 rounded-xl text-xs font-bold text-amber-900 focus:outline-none focus:bg-white focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10 transition-all shadow-2xs input-rupiah" placeholder="0">
                            </div>
                        </div>

                        <div id="boxFilePerjanjianFaktur" class="hidden">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">File Surat Perjanjian / MOU <span class="text-slate-400 font-medium">(Opsional)</span></label>
                            <input type="file" name="file_perjanjian" class="w-full px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 file:mr-3 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 focus:outline-none focus:bg-white focus:border-indigo-500 transition-all shadow-2xs cursor-pointer" accept=".pdf,.png,.jpg,.jpeg">
                            <span id="infoFilePerjanjian" class="text-[10px] text-emerald-600 font-semibold block mt-1 hidden"><i class="fa-solid fa-file-pdf me-1"></i> Surat perjanjian sudah terlampir di dokumen PO.</span>
                        </div>
                    </div>

                    <div>
                        <!-- Hidden input to store payment method from PO -->
                        <input type="hidden" name="metode_pembayaran" id="inputMetodePembayaran" value="">

                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 flex items-center justify-between">
                            <span class="flex items-center gap-2"><i class="fa-solid fa-wallet text-emerald-600"></i> METODE PEMBAYARAN</span>
                            <span class="text-[10px] text-slate-400 font-semibold">Terintegrasi dengan Purchase Order</span>
                        </label>
                        
                        <div class="p-4 border border-slate-200 bg-slate-50/80 rounded-2xl flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-emerald-100/80 text-emerald-700 flex items-center justify-center font-bold text-base shadow-2xs">
                                    <i class="fa-solid fa-credit-card"></i>
                                </div>
                                <div>
                                    <span class="font-extrabold text-xs text-slate-900 block" id="textMetodePembayaran">Transfer Bank</span>
                                    <span class="text-[11px] text-slate-500 font-medium block">Ditetapkan sesuai dokumen Purchase Order</span>
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-xl bg-emerald-100/70 text-emerald-800 text-[10px] font-bold uppercase tracking-wider border border-emerald-200/60">
                                <i class="fa-solid fa-circle-check me-1"></i> Sesuai Dokumen PO
                            </span>
                        </div>

                        <!-- Dynamic Bank & E-Wallet Supplier Info Box -->
                        <div id="infoPemasokPembayaran" class="hidden"></div>
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-3.5 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400 font-medium">
                <span><i class="fa-solid fa-circle-info text-indigo-500 me-1"></i> Pastikan nomor PO sesuai</span>
                <span>TGL: {{ date('d M Y') }}</span>
            </div>
        </div>
    </div>

    <!-- Bottom Card: Rincian Purchase Order -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-card p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center font-bold">
                    <i class="fa-solid fa-boxes-stacked text-base"></i>
                </div>
                <div>
                    <h3 class="font-heading font-extrabold text-slate-900 text-base">Rincian Purchase Order</h3>
                    <p class="text-xs text-slate-500 font-medium">Daftar rincian barang, jumlah pesanan, dan harga satuan dari dokumen Purchase Order (PO).</p>
                </div>
            </div>
        </div>

        <input type="hidden" name="tanggal_faktur" value="{{ date('Y-m-d') }}">

        <x-table :headers="['KODE BARANG', 'NAMA BARANG', 'JUMLAH', 'HARGA SATUAN', 'SUBTOTAL']">
            <tbody id="tbodyFakturItems" class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                <tr>
                    <td colspan="5" class="px-5 py-12 text-center text-slate-400">
                        <i class="fa-solid fa-cart-arrow-down text-3xl mb-2 text-slate-300 block"></i>
                        Pilih Purchase Order di atas untuk memuat item barang.
                    </td>
                </tr>
            </tbody>
        </x-table>

        <!-- Dynamic Complete PO Calculation Summary & Notes Box -->
        <div id="ringkasanKalkulasiPoBox" class="mt-5 border-t border-slate-100 pt-4 hidden"></div>
    </div>
</form>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('#selectTipePembayaran').on('change', function() {
        if ($(this).val() === 'termin') {
            $('#boxNominalDp').removeClass('hidden');
        } else {
            $('#boxNominalDp').addClass('hidden');
            $('#inputNominalDp').val('');
        }
    });

    let poIdSelected = $('#selectPO').val();
    if (poIdSelected) {
        loadPoItems(poIdSelected);
    }

    $('#selectPO').on('change', function() {
        let poId = $(this).val();
        if (poId) {
            loadPoItems(poId);
        } else {
            $('#tbodyFakturItems').html('<tr><td colspan="5" class="px-5 py-12 text-center text-slate-400"><i class="fa-solid fa-cart-arrow-down text-3xl mb-2 text-slate-300 block"></i>Pilih Purchase Order di atas untuk memuat item barang.</td></tr>');
        }
    });

    function loadPoItems(poId) {
        $('#tbodyFakturItems').html('<tr><td colspan="5" class="px-5 py-12 text-center text-indigo-600 font-semibold"><i class="fa-solid fa-spinner fa-spin me-2"></i>Memuat detail item barang PO...</td></tr>');
        
        $.ajax({
            url: "{{ url('faktur_pemasok/detail-po') }}/" + poId,
            type: "GET",
            dataType: "json",
            success: function(data) {
                let html = '';
                let items = data.detail_items || data.detailItems || (Array.isArray(data) ? data : []);
                
                if (data.metode_pembayaran) {
                    $('#inputMetodePembayaran').val(data.metode_pembayaran);
                    let labelMap = {
                        'cash': 'Cash / Tunai',
                        'transfer': 'Transfer Bank',
                        'ewallet': 'E-Wallet / QRIS'
                    };
                    $('#textMetodePembayaran').text(labelMap[data.metode_pembayaran] || data.metode_pembayaran.toUpperCase());
                }

                if (data.tipe_pembayaran) {
                    let tipe = data.tipe_pembayaran.toLowerCase();
                    let nTermin = data.jumlah_termin || 1;
                    $('#inputTipePembayaran').val(tipe);
                    if (tipe === 'termin') {
                        $('#textTipePembayaran').html('<i class="fa-solid fa-calendar-days text-indigo-600 me-1"></i> TERM OF PAYMENT (' + nTermin + ' KALI)');
                        $('#boxNominalDp').removeClass('hidden');
                        $('#boxFilePerjanjianFaktur').removeClass('hidden');
                    } else if (tipe === 'cbd') {
                        $('#textTipePembayaran').html('<i class="fa-solid fa-hand-holding-dollar text-amber-600 me-1"></i> CBD (CASH BEFORE DELIVERY - DIMUKA)');
                        $('#boxNominalDp').addClass('hidden');
                        $('#inputNominalDp').val('');
                        $('#boxFilePerjanjianFaktur').addClass('hidden');
                    } else if (tipe === 'cod') {
                        $('#textTipePembayaran').html('<i class="fa-solid fa-truck-ramp-box text-sky-600 me-1"></i> COD (CASH ON DELIVERY - DI TEMPAT)');
                        $('#boxNominalDp').addClass('hidden');
                        $('#inputNominalDp').val('');
                        $('#boxFilePerjanjianFaktur').addClass('hidden');
                    } else {
                        $('#textTipePembayaran').html('<i class="fa-solid fa-money-bill-wave text-emerald-600 me-1"></i> CASH / LUNAS (100% Sekaligus)');
                        $('#boxNominalDp').addClass('hidden');
                        $('#inputNominalDp').val('');
                        $('#boxFilePerjanjianFaktur').addClass('hidden');
                    }
                }

                if (data.file_perjanjian) {
                    $('#infoFilePerjanjian').removeClass('hidden');
                } else {
                    $('#infoFilePerjanjian').addClass('hidden');
                }

                if (data.pemasok) {
                    let p = data.pemasok;
                    let m = (data.metode_pembayaran || 'transfer').toLowerCase();
                    let htmlP = '';

                    if (m === 'ewallet' || m.includes('qris') || m.includes('gopay') || m.includes('shopee') || m.includes('dana') || m.includes('ovo')) {
                        htmlP = `
                            <div class="p-3.5 bg-indigo-50/80 rounded-xl border border-indigo-200/70 text-xs mt-3">
                                <div class="font-extrabold text-indigo-800 text-[11px] mb-1.5 flex items-center gap-1.5 border-b border-indigo-200/60 pb-1">
                                    <i class="fa-solid fa-qrcode text-indigo-600"></i> Informasi E-Wallet / QRIS Supplier:
                                </div>
                                <div class="space-y-1 text-[11px] text-slate-800">
                                    <div class="flex justify-between"><span>Nama E-Wallet:</span> <strong class="text-slate-900 font-bold">${p.nama_ewallet || '-'}</strong></div>
                                    <div class="flex justify-between"><span>Nomor E-Wallet:</span> <strong class="font-mono text-slate-900 font-black">${p.nomor_ewallet || '-'}</strong></div>
                                    <div class="flex justify-between pt-1 border-t border-indigo-200/40"><span class="text-slate-500 font-medium">Nama Akun E-Wallet (Atas Nama):</span> <strong class="text-indigo-800 font-extrabold">${p.nama_akun_ewallet || '-'}</strong></div>
                                </div>
                            </div>
                        `;
                    } else if (m === 'cash' || m.includes('tunai')) {
                        htmlP = `
                            <div class="p-3.5 bg-amber-50/80 rounded-xl border border-amber-200/70 text-xs mt-3">
                                <div class="font-extrabold text-amber-800 text-[11px] mb-1 flex items-center gap-1.5 border-b border-amber-200/60 pb-1">
                                    <i class="fa-solid fa-money-bill-wave text-amber-600"></i> Pembayaran Tunai (Cash):
                                </div>
                                <div class="text-[11px] text-slate-700">Pembayaran dilakukan secara langsung (Cash / Tunai) kepada pihak toko/supplier saat penyerahan barang.</div>
                            </div>
                        `;
                    } else {
                        htmlP = `
                            <div class="p-3.5 bg-emerald-50/80 rounded-xl border border-emerald-200/70 text-xs mt-3">
                                <div class="font-extrabold text-emerald-800 text-[11px] mb-1.5 flex items-center gap-1.5 border-b border-emerald-200/60 pb-1">
                                    <i class="fa-solid fa-building-columns text-emerald-600"></i> Informasi Rekening Bank Supplier:
                                </div>
                                <div class="space-y-1 text-[11px] text-slate-800">
                                    <div class="flex justify-between"><span>Nama Bank:</span> <strong class="text-slate-900 font-bold">${p.nama_bank || '-'}</strong></div>
                                    <div class="flex justify-between"><span>Nomor Rekening:</span> <strong class="font-mono text-slate-900 font-black">${p.nomor_rekening || '-'}</strong></div>
                                    <div class="flex justify-between pt-1 border-t border-emerald-200/40"><span class="text-slate-500 font-medium">Nama Penerima (Atas Nama):</span> <strong class="text-emerald-800 font-extrabold">${p.nama_penerima || '-'}</strong></div>
                                </div>
                            </div>
                        `;
                    }
                    $('#infoPemasokPembayaran').html(htmlP).removeClass('hidden');
                }

                if (items && items.length > 0) {
                    $.each(items, function(i, item) {
                        let namaBarang = item.barang ? item.barang.nama_barang : 'Item #' + item.barang_id;
                        let kodeBarang = item.barang ? item.barang.kode_barang : 'BRG-00' + item.barang_id;
                        let hargaPo = item.harga_satuan || 0;
                        let qty = item.jumlah || 0;
                        let subtotal = qty * hargaPo;
                        let subtotalFormatted = 'Rp ' + new Intl.NumberFormat('id-ID').format(subtotal);

                        html += `
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <input type="hidden" name="barang_id[]" value="${item.barang_id}">
                                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 font-mono text-[11px] font-bold border border-slate-200/60 shadow-2xs">${kodeBarang}</span>
                                </td>
                                <td class="px-5 py-4 font-bold text-slate-900">
                                    ${namaBarang}
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <input type="hidden" name="jumlah[]" value="${item.jumlah}">
                                    <span class="font-heading font-extrabold text-slate-900 text-xs px-2.5 py-1 bg-slate-100/80 rounded-lg border border-slate-200/60">${item.jumlah} pcs</span>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="relative max-w-xs">
                                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs">Rp</span>
                                        <input type="text" inputmode="numeric" name="harga_satuan[]" class="w-full pl-9 pr-3 py-2 bg-slate-50/70 border border-slate-200 rounded-xl font-bold text-slate-900 text-xs focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 shadow-2xs input-rupiah input-harga-satuan" data-qty="${qty}" value="${new Intl.NumberFormat('id-ID').format(hargaPo)}" required>
                                    </div>
                                </td>
                                <td class="px-5 py-4 font-heading font-black text-emerald-700 text-sm whitespace-nowrap cell-subtotal">
                                    ${subtotalFormatted}
                                </td>
                            </tr>
                        `;
                    });
                    $('#tbodyFakturItems').html(html);
                } else {
                    $('#tbodyFakturItems').html('<tr><td colspan="5" class="px-5 py-12 text-center text-rose-500 font-semibold"><i class="fa-solid fa-circle-exclamation text-2xl mb-2 block"></i>PO ini tidak memiliki item barang.</td></tr>');
                }

                // Render ringkasan rincian lengkap Purchase Order (Subtotal, Diskon, Ongkir, PPN, Total PO, Catatan)
                let subtotalPo = data.subtotal || 0;
                let diskonPo = data.diskon || 0;
                let ongkirPo = data.ongkir || 0;
                let kenaPpnPo = data.kena_ppn || false;
                let persenPpnPo = data.persen_ppn || 11;
                let nilaiPpnPo = data.nilai_ppn || 0;
                let tipePpnPo = data.tipe_ppn || 'sesudah_diskon';
                let totalHargaPo = data.total_harga || 0;
                let catatanPo = data.catatan || 'Tidak ada catatan tambahan.';

                window.currentPoTotalHarga = totalHargaPo;

                let htmlSummary = `
                    <div class="flex flex-col sm:flex-row items-start justify-between gap-6 pt-2">
                        <div class="w-full sm:max-w-md space-y-2">
                            <div class="bg-slate-50/80 p-3.5 rounded-xl border border-slate-200/70">
                                <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block mb-1">CATATAN PURCHASE ORDER:</span>
                                <p class="text-xs text-slate-700 font-medium leading-relaxed">${catatanPo}</p>
                            </div>
                        </div>

                        <div class="w-full sm:w-80 bg-slate-50/80 p-4 rounded-xl border border-slate-200/70 space-y-2 text-right">
                            <div class="flex justify-between items-center text-xs text-slate-600 font-medium">
                                <span>Subtotal Barang:</span>
                                <span class="font-bold text-slate-900">Rp ${new Intl.NumberFormat('id-ID').format(subtotalPo)}</span>
                            </div>

                            ${diskonPo > 0 ? `
                                <div class="flex justify-between items-center text-xs text-rose-600 font-medium border-t border-slate-200/60 pt-1.5">
                                    <span>Diskon PO:</span>
                                    <span class="font-bold">- Rp ${new Intl.NumberFormat('id-ID').format(diskonPo)}</span>
                                </div>
                            ` : ''}

                            ${ongkirPo > 0 ? `
                                <div class="flex justify-between items-center text-xs text-sky-600 font-medium border-t border-slate-200/60 pt-1.5">
                                    <span>Ongkos Kirim:</span>
                                    <span class="font-bold">Rp ${new Intl.NumberFormat('id-ID').format(ongkirPo)}</span>
                                </div>
                            ` : ''}

                            ${kenaPpnPo ? `
                                <div class="flex justify-between items-center text-xs text-slate-600 font-medium border-t border-slate-200/60 pt-1.5">
                                    <span>PPN (${persenPpnPo}%${tipePpnPo === 'sebelum_diskon' ? ' - Sebelum Diskon' : ''}):</span>
                                    <span class="font-bold text-slate-900">Rp ${new Intl.NumberFormat('id-ID').format(nilaiPpnPo)}</span>
                                </div>
                            ` : ''}

                            <div class="flex justify-between items-center border-t border-slate-200 pt-2 text-slate-900">
                                <span class="text-xs font-extrabold uppercase tracking-wider">TOTAL PO:</span>
                                <span class="font-heading font-black text-lg text-emerald-700">Rp ${new Intl.NumberFormat('id-ID').format(totalHargaPo)}</span>
                            </div>

                            <div id="boxRowDpSisa"></div>
                        </div>
                    </div>
                `;
                $('#ringkasanKalkulasiPoBox').html(htmlSummary).removeClass('hidden');
                recalculateDpAndSisa();
            },
            error: function() {
                $('#tbodyFakturItems').html('<tr><td colspan="5" class="px-5 py-12 text-center text-rose-500 font-semibold"><i class="fa-solid fa-triangle-exclamation text-2xl mb-2 block"></i>Gagal memuat item PO. Silakan pilih PO yang valid.</td></tr>');
            }
        });
    }

    function recalculateDpAndSisa() {
        let totalPo = window.currentPoTotalHarga || 0;
        let tipePembayaran = $('#inputTipePembayaran').val() || 'lunas';
        let rawDp = $('#inputNominalDp').val() || '';
        let dpVal = parseFloat(rawDp.replace(/[^0-9]/g, '')) || 0;

        let container = $('#boxRowDpSisa');
        if (!container.length) return;

        if (tipePembayaran === 'termin' || dpVal > 0) {
            let sisaTagihan = Math.max(0, totalPo - dpVal);
            container.html(`
                <div class="flex justify-between items-center text-xs text-amber-800 font-semibold border-t border-amber-200/70 pt-2 mt-2">
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-coins text-amber-600"></i> Uang Muka (DP 1):</span>
                    <span class="font-extrabold text-amber-900">- Rp ${new Intl.NumberFormat('id-ID').format(dpVal)}</span>
                </div>
                <div class="flex justify-between items-center border-t border-slate-200 pt-2 mt-2 text-slate-900">
                    <span class="text-xs font-black uppercase tracking-wider text-indigo-900 flex items-center gap-1.5">
                        <i class="fa-solid fa-receipt text-indigo-600"></i> SISA TAGIHAN:
                    </span>
                    <span class="font-heading font-black text-base text-indigo-700">Rp ${new Intl.NumberFormat('id-ID').format(sisaTagihan)}</span>
                </div>
            `);
        } else {
            container.empty();
        }
    }

    $(document).on('input', '#inputNominalDp', function() {
        recalculateDpAndSisa();
    });

    $(document).on('input', '.input-harga-satuan', function() {
        let raw = $(this).val().replace(/[^0-9]/g, '');
        let price = parseFloat(raw) || 0;
        let qty = parseFloat($(this).data('qty')) || 0;
        let subtotal = price * qty;
        $(this).closest('tr').find('.cell-subtotal').text('Rp ' + new Intl.NumberFormat('id-ID').format(subtotal));
    });

    $('#formFaktur').on('submit', function() {
        $('.input-rupiah').each(function() {
            let rawVal = $(this).val();
            let cleanVal = rawVal.replace(/[^0-9]/g, '');
            $(this).val(cleanVal);
        });
    });
});
</script>
@endsection

