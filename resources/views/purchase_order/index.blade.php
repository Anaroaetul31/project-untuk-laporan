@extends('layouts.app')

@section('title', 'Purchase Order (PO) - Stoknesia')

@section('content')
<!-- Clean Minimalist Header (Exact font style from Daftar Barang) -->
<x-page-header 
    title="Purchase Order (PO)" 
    subtitle="Kelola riwayat pesanan barang ke supplier toko secara real-time.">
    <x-slot:actions>
        <a href="{{ route('purchase_order.create') }}" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs rounded-xl flex items-center gap-2 shadow-sm transition-all cursor-pointer">
            <i class="fa-solid fa-plus text-xs"></i> Buat Purchase Order
        </a>
    </x-slot:actions>
</x-page-header>

<!-- Clean Balanced Metric Summary Bar (Exact font style from Daftar Barang) -->
<!-- Clean Balanced Metric Summary Bar (100% Simple Everyday Indonesian & Perfectly Aligned) -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-100">
        
        <!-- Total Belanja -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-wallet"></i>
            </div>
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate h-5 leading-5 mb-0.5" title="Total Belanja">TOTAL BELANJA</span>
                <p class="font-heading font-extrabold text-base sm:text-lg lg:text-xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    Rp {{ number_format($purchaseOrders->sum('total_harga'), 0, ',', '.') }}
                </p>
                <span class="text-[11px] text-emerald-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span> Total Biaya Pesanan
                </span>
            </div>
        </div>

        <!-- Draft Pesanan -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 border border-amber-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-file-lines"></i>
            </div>
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate h-5 leading-5 mb-0.5" title="Draft Pesanan">DRAFT PESANAN</span>
                <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ $purchaseOrders->where('status', 'menunggu_proses')->count() }} <span class="text-xs font-semibold text-slate-500">Pesanan</span>
                </p>
                <span class="text-[11px] text-amber-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0"></span> Belum Dikirim
                </span>
            </div>
        </div>

        <!-- Menunggu Supplier -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 border border-amber-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </div>
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate h-5 leading-5 mb-0.5" title="Menunggu Supplier">MENUNGGU SUPPLIER</span>
                <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ $purchaseOrders->whereIn('status', ['menunggu_supplier', 'disiapkan_toko'])->count() }} <span class="text-xs font-semibold text-slate-500">Pesanan</span>
                </p>
                <span class="text-[11px] text-amber-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0"></span> Menunggu Respon
                </span>
            </div>
        </div>

        <!-- Pesanan Selesai -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div class="min-w-0 flex-1 overflow-hidden">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate h-5 leading-5 mb-0.5" title="Pesanan Selesai">PESANAN SELESAI</span>
                <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ $purchaseOrders->where('status', 'selesai')->count() }} <span class="text-xs font-semibold text-slate-500">Pesanan</span>
                </p>
                <span class="text-[11px] text-indigo-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 shrink-0"></span> Sudah Diterima
                </span>
            </div>
        </div>

    </div>
</div>

<!-- Master Table Card Clean & Simple -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden mb-8">
    <!-- Header Tabel dengan Filter Status Dropdown Ringkas -->
    <div class="px-5 py-3.5 border-b border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
            <h3 class="font-heading font-bold text-slate-900 text-sm">Daftar Purchase Order</h3>
            <span class="px-2.5 py-0.5 rounded-full bg-slate-200/70 text-slate-700 text-xs font-semibold">{{ $purchaseOrders->total() }} Data</span>
        </div>

        <!-- Filter Status Custom Floating Dropdown (Clean & Simple) -->
        <div class="relative inline-block text-left">
            <button type="button" id="btnFilterDropdown" onclick="$('#filterDropdownMenu').toggleClass('hidden');" class="inline-flex items-center gap-2 bg-white border border-slate-300 hover:border-emerald-500 rounded-xl px-3.5 py-1.5 shadow-2xs transition-all cursor-pointer">
                <i class="fa-solid fa-sliders text-emerald-600 text-xs"></i>
                <span class="text-xs font-medium text-slate-500">Filter Status:</span>
                <span class="text-xs font-bold text-slate-900">
                    @if(request('status') == 'menunggu_proses') Draft
                    @elseif(in_array(request('status'), ['menunggu_supplier', 'disiapkan_toko'])) Menunggu Supplier
                    @elseif(request('status') == 'selesai') PO Selesai
                    @elseif(request('status') == 'dibatalkan') Dibatalkan
                    @else Semua Status
                    @endif
                </span>
                <i class="fa-solid fa-chevron-down text-[10px] text-slate-400"></i>
            </button>

            <!-- Menu Dropdown Floating Custom Card -->
            <div id="filterDropdownMenu" class="hidden absolute right-0 top-full mt-1.5 w-52 bg-white border border-slate-200/90 rounded-2xl shadow-xl z-50 p-1.5 space-y-0.5">
                <a href="{{ route('purchase_order.index') }}" 
                    class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold transition-colors {{ !request('status') ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
                    <span>Semua Status</span>
                    @if(!request('status')) <i class="fa-solid fa-check text-emerald-600 text-xs"></i> @endif
                </a>
                <a href="{{ route('purchase_order.index', ['status' => 'menunggu_proses']) }}" 
                    class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold transition-colors {{ request('status') == 'menunggu_proses' ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
                    <span class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span> Draft
                    </span>
                    @if(request('status') == 'menunggu_proses') <i class="fa-solid fa-check text-emerald-600 text-xs"></i> @endif
                </a>
                <a href="{{ route('purchase_order.index', ['status' => 'menunggu_supplier']) }}" 
                    class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold transition-colors {{ in_array(request('status'), ['menunggu_supplier', 'disiapkan_toko']) ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
                    <span class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span> Menunggu Supplier
                    </span>
                    @if(in_array(request('status'), ['menunggu_supplier', 'disiapkan_toko'])) <i class="fa-solid fa-check text-emerald-600 text-xs"></i> @endif
                </a>
                <a href="{{ route('purchase_order.index', ['status' => 'selesai']) }}" 
                    class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold transition-colors {{ request('status') == 'selesai' ? 'bg-emerald-50 text-emerald-700 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
                    <span class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> PO Selesai
                    </span>
                    @if(request('status') == 'selesai') <i class="fa-solid fa-check text-emerald-600 text-xs"></i> @endif
                </a>
                <a href="{{ route('purchase_order.index', ['status' => 'dibatalkan']) }}" 
                    class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold transition-colors {{ request('status') == 'dibatalkan' ? 'bg-rose-50 text-rose-700 font-bold' : 'text-slate-700 hover:bg-slate-50' }}">
                    <span class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-rose-500"></span> Dibatalkan
                    </span>
                    @if(request('status') == 'dibatalkan') <i class="fa-solid fa-check text-rose-600 text-xs"></i> @endif
                </a>
            </div>
        </div>
    </div>

    <x-table :headers="['NOMOR PO', 'PEMASOK (TOKO)', 'TANGGAL PO', 'TOTAL HARGA', 'STATUS PO', 'AKSI']">
        @forelse($purchaseOrders as $po)
            <tr class="hover:bg-slate-50/80 transition-colors">
                <td class="px-5 py-3.5 whitespace-nowrap">
                    <a href="{{ $po->status === 'selesai' ? route('faktur_pemasok.index') : route('faktur_pemasok.create', ['po_id' => $po->id]) }}" class="font-mono text-xs font-bold text-emerald-700 hover:text-emerald-800 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded-lg inline-block">{{ $po->kode_po }}</a>
                </td>
                <td class="px-5 py-3.5 font-semibold text-slate-900 whitespace-nowrap text-sm">
                    <div>{{ $po->pemasok->nama_pemasok ?? '-' }}</div>
                    @if($po->gudang)
                        <div class="text-[10px] text-slate-400 font-medium mt-0.5 flex items-center gap-1">
                            <i class="fa-solid fa-warehouse text-emerald-600/70 text-[9px]"></i>
                            <span>{{ ucwords(strtolower($po->gudang->nama_gudang)) }}</span>
                        </div>
                    @endif
                </td>
                <td class="px-5 py-3.5 text-sm font-normal text-slate-500 whitespace-nowrap">{{ $po->tanggal_po ? \Carbon\Carbon::parse($po->tanggal_po)->locale('id')->translatedFormat('d F Y') : '-' }}</td>
                <td class="px-5 py-3.5 font-semibold text-slate-900 whitespace-nowrap text-sm">Rp {{ number_format($po->total_harga, 0, ',', '.') }}</td>
                <td class="px-5 py-3.5 whitespace-nowrap">
                    @if($po->status === 'menunggu_proses')
                        <x-badge-status status="draft" />
                    @elseif(in_array($po->status, ['menunggu_pembayaran', 'menunggu_supplier']))
                        <x-badge-status :status="$po->status" />
                    @elseif($po->status === 'disiapkan_toko')
                        <x-badge-status status="disiapkan_toko" />
                    @elseif($po->status === 'dibatalkan')
                        <x-badge-status status="dibatalkan" />
                    @else
                        <x-badge-status status="selesai" />
                    @endif
                </td>
                <td class="px-5 py-3.5 whitespace-nowrap">
                    <div class="flex items-center gap-1.5">
                        <!-- Lihat Detail PO -->
                        <a href="{{ route('purchase_order.show', $po->id) }}" class="group inline-flex items-center h-8 px-2.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200/80 text-[11px] font-bold transition-all duration-200 shadow-2xs whitespace-nowrap cursor-pointer" title="Lihat Detail PO">
                            <i class="fa-solid fa-eye text-xs shrink-0"></i>
                            <span class="max-w-0 opacity-0 ms-0 group-hover:max-w-40 group-hover:opacity-100 group-hover:ms-1.5 group-focus:max-w-40 group-focus:opacity-100 group-focus:ms-1.5 transition-all duration-200 overflow-hidden whitespace-nowrap">Detail</span>
                        </a>

                        <!-- Cetak / Print PDF PO -->
                        <a href="{{ route('purchase_order.export_pdf', $po->id) }}" target="_blank" class="group inline-flex items-center h-8 px-2.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200/80 text-[11px] font-bold transition-all duration-200 shadow-2xs whitespace-nowrap cursor-pointer" title="Cetak / Print PDF PO">
                            <i class="fa-solid fa-print text-xs shrink-0"></i>
                            <span class="max-w-0 opacity-0 ms-0 group-hover:max-w-40 group-hover:opacity-100 group-hover:ms-1.5 group-focus:max-w-40 group-focus:opacity-100 group-focus:ms-1.5 transition-all duration-200 overflow-hidden whitespace-nowrap">Print</span>
                        </a>

                        <!-- Lanjut ke Supplier Invoice (Hanya tampil jika PO belum selesai & faktur belum dibuat) -->
                        @if($po->status !== 'selesai' && !$po->fakturPemasok)
                            <a href="{{ route('faktur_pemasok.create', ['po_id' => $po->id]) }}" class="group inline-flex items-center h-8 px-2.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 text-[11px] font-bold transition-all duration-200 shadow-2xs whitespace-nowrap cursor-pointer" title="Lanjut ke Supplier Invoice">
                                <i class="fa-solid fa-file-invoice text-xs shrink-0"></i>
                                <span class="max-w-0 opacity-0 ms-0 group-hover:max-w-40 group-hover:opacity-100 group-hover:ms-1.5 group-focus:max-w-40 group-focus:opacity-100 group-focus:ms-1.5 transition-all duration-200 overflow-hidden whitespace-nowrap">Buat Faktur</span>
                            </a>
                        @endif

                        <!-- Hapus PO -->
                        <form action="{{ route('purchase_order.destroy', $po->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus Purchase Order {{ $po->kode_po }}? Data yang dihapus tidak dapat dikembalikan.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="group inline-flex items-center h-8 px-2.5 rounded-lg bg-slate-100/90 hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200/80 hover:border-rose-200 text-[11px] font-bold transition-all duration-200 shadow-2xs whitespace-nowrap cursor-pointer" title="Hapus Purchase Order">
                                <i class="fa-solid fa-trash-can text-xs shrink-0"></i>
                                <span class="max-w-0 opacity-0 ms-0 group-hover:max-w-40 group-hover:opacity-100 group-hover:ms-1.5 group-focus:max-w-40 group-focus:opacity-100 group-focus:ms-1.5 transition-all duration-200 overflow-hidden whitespace-nowrap">Hapus</span>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="px-5 py-10 text-center text-slate-400">
                    <i class="fa-solid fa-file-circle-xmark text-3xl mb-2 block text-slate-300"></i>
                    <span class="text-sm">Belum ada data Purchase Order yang sesuai filter.</span>
                </td>
            </tr>
        @endforelse
    </x-table>

    @if($purchaseOrders->hasPages())
        <div class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/50">
            {{ $purchaseOrders->links() }}
        </div>
    @endif
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Close filter dropdown when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('#btnFilterDropdown, #filterDropdownMenu').length) {
                $('#filterDropdownMenu').addClass('hidden');
            }
        });
    });
</script>
@endsection
