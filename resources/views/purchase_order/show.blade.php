@extends('layouts.app')

@section('title', 'Nota Purchase Order - ' . $po->kode_po)

@section('content')
<!-- Header Actions Bar (Hidden on Print) -->
<div class="no-print mb-6">
    <div class="bg-white/90 backdrop-blur-xl rounded-2xl px-6 py-5 shadow-sm border border-slate-200/80 border-l-[6px] border-l-emerald-500 flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition-all hover:shadow-md">
        <div>
            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200/80 text-[10px] font-mono font-bold uppercase tracking-wider mb-2">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                Dokumen Resmi Purchase Order
            </div>
            <h1 class="font-heading font-black text-2xl text-slate-900 tracking-tight">{{ $po->kode_po }}</h1>
            <p class="text-slate-500 text-xs font-medium">Dokumen pemesanan resmi · {{ $po->tanggal_po ? \Carbon\Carbon::parse($po->tanggal_po)->locale('id')->translatedFormat('d F Y') : '-' }}</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('purchase_order.index') }}" class="px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-50 transition-all flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left text-xs"></i> Kembali
            </a>
            <a href="{{ route('purchase_order.export_pdf', [$po->id, 'action' => 'print']) }}" target="_blank" class="px-3.5 py-2 bg-amber-50 border border-amber-200 rounded-xl text-xs font-bold text-amber-700 hover:bg-amber-100 transition-all flex items-center gap-1.5 cursor-pointer shadow-2xs">
                <i class="fa-solid fa-print text-xs text-amber-600"></i> Cetak / Print
            </a>
            <a href="{{ route('purchase_order.export_pdf', [$po->id, 'action' => 'download']) }}" class="px-3.5 py-2 bg-emerald-50 border border-emerald-200 rounded-xl text-xs font-bold text-emerald-700 hover:bg-emerald-100 transition-all flex items-center gap-1.5 cursor-pointer shadow-2xs">
                <i class="fa-solid fa-file-pdf text-xs text-emerald-600"></i> Unduh PDF PO
            </a>
            @if($po->status === 'menunggu_proses')
                @can('approve_po')
                <button type="button" data-bs-toggle="modal" data-bs-target="#modalKonfirmasiKirim" class="px-3.5 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl transition-all flex items-center gap-1.5 cursor-pointer shadow-sm">
                    <i class="fa-solid fa-clipboard-check text-xs"></i> Konfirmasi Stok Supplier
                </button>
                @endcan
            @elseif(in_array($po->status, ['menunggu_supplier', 'disiapkan_toko']) && !$po->fakturPemasok)
                @can('kelola_faktur')
                <a href="{{ route('faktur_pemasok.create') }}?po_id={{ $po->id }}" class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs rounded-xl transition-all flex items-center gap-1.5 shadow-sm">
                    <i class="fa-solid fa-receipt text-xs"></i> Supplier Invoice & Terima Barang
                </a>
                @endcan
            @endif
        </div>
    </div>
</div>


<!-- Master PO Document Sheet Canvas (Ultra Clean & Minimalist) -->
<div class="max-w-4xl mx-auto bg-white border border-slate-300 shadow-sm overflow-hidden mb-8 print-canvas">
    
    <!-- Clean Structured Invoice Header Bar -->
    <div class="p-8 sm:p-10 bg-white space-y-8">
        
        <!-- Top Row: Code, Badge, Date (Symmetrical & Aligned) -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-6 border-b-2 border-slate-800">
            <div>
                <span class="text-xs font-bold text-slate-500 uppercase tracking-widest block mb-1">PURCHASE ORDER</span>
                <div class="flex items-center gap-4 flex-wrap">
                    <h2 class="font-serif font-bold text-3xl text-slate-900 tracking-tight leading-none">{{ $po->kode_po }}</h2>
                    @if($po->status === 'menunggu_proses')
                        <span class="border border-slate-400 text-slate-600 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider">Draft</span>
                    @elseif(in_array($po->status, ['menunggu_pembayaran', 'menunggu_supplier']))
                        <span class="border border-blue-400 text-blue-700 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider">{{ str_replace('_', ' ', $po->status) }}</span>
                    @elseif($po->status === 'disiapkan_toko')
                        <span class="border border-indigo-400 text-indigo-700 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider">Disiapkan Toko</span>
                    @elseif($po->status === 'dibatalkan')
                        <span class="border border-rose-400 text-rose-700 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider">Dibatalkan</span>
                    @else
                        <span class="border border-emerald-500 text-emerald-700 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider">Selesai</span>
                    @endif
                </div>
            </div>
            
            <div class="text-left sm:text-right shrink-0">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-widest block mb-1">TANGGAL PO</span>
                <span class="font-bold text-slate-900 text-base leading-none block">{{ $po->tanggal_po ? \Carbon\Carbon::parse($po->tanggal_po)->locale('id')->translatedFormat('d F Y') : '-' }}</span>
            </div>
        </div>

        <!-- 3-Column Info Block in Light Card -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-0 mb-6">
            <!-- Left: Pemasok -->
            <div class="space-y-1.5">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block border-b border-slate-200 pb-1 mb-2">Pemasok (Vendor)</span>
                <h4 class="font-bold text-slate-900 text-sm">{{ $po->pemasok->nama_pemasok ?? '-' }}</h4>
                <p class="text-xs text-slate-700 leading-relaxed">
                    {{ $po->pemasok->alamat ?? 'Alamat tidak diisi' }}
                </p>
                <div class="text-xs text-slate-600 pt-1">
                    Telepon: <span class="font-semibold text-slate-900">{{ $po->pemasok->telepon ?? '-' }}</span>
                </div>
            </div>

            <!-- Middle: Gudang Penyimpanan -->
            <div class="space-y-1.5 md:px-4">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block border-b border-slate-200 pb-1 mb-2">Gudang Penerimaan</span>
                <h4 class="font-bold text-slate-900 text-sm">
                    @if($po->gudang)
                        {{ ucwords(strtolower($po->gudang->nama_gudang)) }}
                    @else
                        -
                    @endif
                </h4>
                <p class="text-xs text-slate-700 leading-relaxed">
                    Kode: <span class="font-mono text-slate-900">{{ $po->gudang->kode_gudang ?? '-' }}</span>
                </p>
                @if($po->gudang && $po->gudang->deskripsi)
                    <div class="text-xs text-slate-600 pt-1">
                        {{ $po->gudang->deskripsi }}
                    </div>
                @endif
            </div>

            <!-- Right: Rekening Pembayaran & Skema -->
            <div class="space-y-1.5 md:text-right">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block border-b border-slate-200 pb-1 mb-2">Metode Pembayaran</span>
                @php
                    $mFormat = [
                        'cash' => 'Tunai',
                        'transfer' => 'Transfer Bank',
                        'ewallet' => 'E-Wallet',
                    ];
                    $mLabel = $mFormat[$po->metode_pembayaran] ?? strtoupper($po->metode_pembayaran ?? 'Transfer Bank');
                    $tipe = strtolower($po->tipe_pembayaran ?? 'lunas');
                    $jumlahTermin = $po->jumlah_termin ?? 1;
                    if ($tipe === 'termin') {
                        $tipeLabel = 'Termin (' . $jumlahTermin . 'x)';
                    } elseif ($tipe === 'cbd') {
                        $tipeLabel = 'Cash Before Delivery (CBD)';
                    } elseif ($tipe === 'cod') {
                        $tipeLabel = 'Cash on Delivery (COD)';
                    } else {
                        $tipeLabel = 'Lunas / Tunai';
                    }
                @endphp
                <div class="text-sm font-bold text-slate-900">
                    {{ $mLabel }}
                </div>
                <div class="pt-1">
                    <span class="px-2 py-0.5 border border-slate-400 bg-slate-50 text-[10px] font-bold text-slate-800 uppercase tracking-wider inline-block">
                        {{ $tipeLabel }}
                    </span>
                </div>
                @if($po->file_perjanjian)
                    <div class="pt-1">
                        <a href="{{ asset('storage/' . $po->file_perjanjian) }}" target="_blank" class="text-[11px] font-bold text-indigo-600 hover:text-indigo-800 underline inline-flex items-center gap-1">
                            <i class="fa-solid fa-file-pdf"></i> Lihat Surat Perjanjian
                        </a>
                    </div>
                @endif
                <div class="text-[11px] text-slate-500 pt-0.5">
                    Bank: <span class="font-semibold text-slate-800">{{ $po->pemasok->nama_bank ?? '-' }}</span> ({{ $po->pemasok->nomor_rekening ?? '-' }})
                </div>
            </div>
        </div>

        <!-- Table Items (Formal) -->
        <div class="border-y-2 border-slate-800 mb-8 py-2">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-300">
                        <th class="py-2 px-2 text-center text-[11px] font-bold text-slate-700 uppercase tracking-wider w-10">No</th>
                        <th class="py-2 px-2 text-[11px] font-bold text-slate-700 uppercase tracking-wider">Deskripsi Barang</th>
                        <th class="py-2 px-2 text-center text-[11px] font-bold text-slate-700 uppercase tracking-wider">Qty</th>
                        <th class="py-2 px-2 text-center text-[11px] font-bold text-slate-700 uppercase tracking-wider">Satuan</th>
                        <th class="py-2 px-2 text-right text-[11px] font-bold text-slate-700 uppercase tracking-wider">Harga</th>
                        <th class="py-2 px-2 text-right text-[11px] font-bold text-slate-700 uppercase tracking-wider">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($po->detailItems as $index => $item)
                        <tr class="border-b border-slate-100 last:border-0">
                            <td class="py-3 px-2 text-center text-xs text-slate-600 align-top">{{ $index + 1 }}</td>
                            <td class="py-3 px-2 align-top">
                                <div class="font-bold text-slate-900 text-sm">{{ $item->barang->nama_barang ?? '-' }}</div>
                                <span class="text-[11px] text-slate-500 font-mono block mt-0.5">
                                    {{ $item->barang->kode_barang ?? '-' }}
                                </span>
                            </td>
                            <td class="py-3 px-2 text-center font-semibold text-slate-900 text-sm align-top">{{ number_format($item->jumlah, 0, ',', '.') }}</td>
                            <td class="py-3 px-2 text-center text-xs text-slate-700 align-top">
                                {{ $item->barang->satuan ?? '-' }}
                            </td>
                            <td class="py-3 px-2 text-right text-slate-800 text-sm align-top">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                            <td class="py-3 px-2 text-right font-bold text-slate-900 text-sm align-top">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Footer Calculation & Notes Section (Formal Layout) -->
        <div class="flex flex-col sm:flex-row items-start justify-between gap-8 pt-2 mb-10">
            <div class="w-full sm:max-w-md">
                <div class="border border-slate-400 p-4 min-h-[120px]">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-800 block border-b border-slate-300 pb-1 mb-2">Catatan / Instruksi Khusus</span>
                    <p class="text-sm text-slate-700 leading-relaxed italic">{{ $po->catatan ?? 'Tidak ada instruksi tambahan.' }}</p>
                </div>
            </div>

            <div class="w-full sm:w-80 space-y-2 text-right">
                <div class="flex justify-between items-center text-sm text-slate-700 pb-1">
                    <span>Subtotal Barang:</span>
                    <span class="font-bold text-slate-900">Rp {{ number_format($po->subtotal, 0, ',', '.') }}</span>
                </div>

                @if($po->diskon > 0)
                    <div class="flex justify-between items-center text-sm text-slate-700 pb-1 border-t border-slate-200 pt-1">
                        <span>Diskon:</span>
                        <span class="font-bold">- Rp {{ number_format($po->diskon, 0, ',', '.') }}</span>
                    </div>
                @endif

                @if(($po->ongkir ?? 0) > 0)
                    <div class="flex justify-between items-center text-sm text-slate-700 pb-1 border-t border-slate-200 pt-1">
                        <span>Ongkos Kirim:</span>
                        <span class="font-bold text-slate-900">Rp {{ number_format($po->ongkir, 0, ',', '.') }}</span>
                    </div>
                @endif

                @if($po->kena_ppn)
                    <div class="flex justify-between items-center text-sm text-slate-700 pb-1 border-t border-slate-200 pt-1">
                        <span>PPN ({{ number_format($po->persen_ppn, 0) }}%):</span>
                        <span class="font-bold text-slate-900">Rp {{ number_format($po->nilai_ppn, 0, ',', '.') }}</span>
                    </div>
                @endif

                <div class="flex justify-between items-center border-t-2 border-slate-800 pt-3 mt-1 text-slate-900">
                    <span class="text-sm font-bold uppercase tracking-wider text-slate-800">Total Akhir:</span>
                    <span class="font-serif font-bold text-xl text-slate-900">Rp {{ number_format($po->total_harga, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Signature Area -->
        <div class="flex justify-end pt-4 border-t border-slate-100">
            <div class="text-center w-56">
                <span class="text-xs text-slate-400 font-medium block mb-12">Hormat Kami,</span>
                <div class="font-heading font-bold text-xs text-slate-900 border-t border-slate-300 pt-2">
                    Departemen Pengadaan (Procurement)
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Ketersediaan Stok Supplier -->
<div class="modal fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 overflow-y-auto" id="modalKonfirmasiKirim" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog w-full max-w-md my-auto relative z-10">
        <div class="modal-content bg-white rounded-3xl border border-slate-200/80 shadow-2xl overflow-hidden transform transition-all">
            <div class="p-6 pb-4 bg-white flex items-center justify-between border-b border-slate-100">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-lg font-bold shadow-sm shrink-0">
                        <i class="fa-solid fa-clipboard-check"></i>
                    </div>
                    <div>
                        <h4 class="font-heading font-extrabold text-slate-900 text-base leading-snug">Konfirmasi Stok Supplier</h4>
                        <p class="text-slate-500 text-xs font-medium mt-0.5">Pilih status ketersediaan barang di supplier.</p>
                    </div>
                </div>
                <button type="button" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition-colors cursor-pointer" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
            
            <div class="p-6 space-y-3 bg-slate-50/60">
                <p class="text-xs font-semibold text-slate-700 mb-2">Apakah barang tersedia di supplier (<strong>{{ $po->pemasok->nama_pemasok ?? 'Toko' }}</strong>)?</p>

                <!-- Form Option 1: Barang Tersedia (Lanjut Kirim) -->
                <form action="{{ route('purchase_order.update_status', $po->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="disiapkan_toko">
                    <button type="submit" class="w-full p-4 bg-white hover:bg-emerald-50/50 border border-slate-200 hover:border-emerald-300 rounded-2xl text-left flex items-center justify-between transition-all group cursor-pointer shadow-2xs">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-sm shrink-0 group-hover:scale-105 transition-transform">
                                <i class="fa-solid fa-circle-check"></i>
                            </div>
                            <div>
                                <h5 class="text-xs font-bold text-slate-900">Ya, Barang Tersedia</h5>
                                <p class="text-[11px] font-medium text-slate-500 mt-0.5">Lanjutkan & kirim PO ke supplier</p>
                            </div>
                        </div>
                        <i class="fa-solid fa-chevron-right text-xs text-slate-300 group-hover:text-emerald-600 transition-colors"></i>
                    </button>
                </form>

                <!-- Form Option 2: Barang Kosong (Batalkan PO) -->
                <form action="{{ route('purchase_order.update_status', $po->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="dibatalkan">
                    <button type="submit" class="w-full p-4 bg-white hover:bg-rose-50/50 border border-slate-200 hover:border-rose-300 rounded-2xl text-left flex items-center justify-between transition-all group cursor-pointer shadow-2xs">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center text-sm shrink-0 group-hover:scale-105 transition-transform">
                                <i class="fa-solid fa-circle-xmark"></i>
                            </div>
                            <div>
                                <h5 class="text-xs font-bold text-slate-900">Tidak, Barang Kosong</h5>
                                <p class="text-[11px] font-medium text-slate-500 mt-0.5">Batalkan Purchase Order ini</p>
                            </div>
                        </div>
                        <i class="fa-solid fa-chevron-right text-xs text-slate-300 group-hover:text-rose-600 transition-colors"></i>
                    </button>
                </form>
            </div>

            <div class="p-4 px-6 bg-white border-t border-slate-100 flex items-center justify-end">
                <button type="button" class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50 transition-all" data-bs-dismiss="modal">Batal</button>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .no-print, header, sidebar, nav, aside { display: none !important; }
    body { background: white !important; }
    .print-canvas { border: none !important; shadow: none !important; margin: 0 !important; width: 100% !important; max-width: 100% !important; }
}
</style>



@endsection
