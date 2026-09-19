@extends('layouts.app')

@section('title', 'Purchase Order (PO) - Stoknesia')

@section('content')
<!-- Clean Minimalist Header (Exact font style from Daftar Barang) -->
<x-page-header 
    title="Purchase Order (PO)" 
    subtitle="Kelola riwayat pesanan barang ke supplier toko secara real-time.">
    <x-slot:actions>
        @can('buat_po')
        <a href="{{ route('purchase_order.create') }}" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs rounded-xl flex items-center gap-2 shadow-sm transition-all cursor-pointer">
            <i class="fa-solid fa-plus text-xs"></i> Buat Purchase Order
        </a>
        @endcan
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
            <div class="min-w-0 flex-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1" title="Total Belanja">TOTAL BELANJA</span>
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
            <div class="min-w-0 flex-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1" title="Draft Pesanan">DRAFT PESANAN</span>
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
            <div class="min-w-0 flex-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1" title="Menunggu Supplier">MENUNGGU SUPPLIER</span>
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
            <div class="min-w-0 flex-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1" title="Pesanan Selesai">PESANAN SELESAI</span>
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

<!-- Filter and Search -->
<x-search-filter 
    searchId="searchPoInput"
    filterId="filterPoStatusSelect"
    placeholder="Cari nomor PO, vendor/supplier, atau gudang..."
    filterLabel="Filter Status"
    :options="[
        'menunggu_proses' => 'Draft',
        'menunggu_supplier' => 'Menunggu Supplier',
        'selesai' => 'PO Selesai'
    ]"
/>

<!-- Master Table Card Clean & Simple -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm mb-8 relative z-10 overflow-hidden">
    <!-- Header Tabel -->
    <div class="px-5 py-3.5 border-b border-slate-100 bg-slate-50/50 rounded-t-2xl flex items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
            <h3 class="font-heading font-bold text-slate-900 text-sm">Daftar Purchase Order</h3>
        </div>
    </div>

    <div class="w-full overflow-x-auto pb-2">
        <table id="tabelPurchaseOrder" class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/90 border-b border-slate-200/80">
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">NOMOR PO</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">PEMASOK (VENDOR)</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">TANGGAL PO</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">TOTAL HARGA</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">STATUS PO</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">AKSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
            </tbody>
        </table>
    </div>

    <!-- Custom Tailwind Pagination Bar -->
    <div id="poTablePagination" class="px-6 py-4 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500 font-medium">
        <div id="poTableInfo">Memuat data purchase order...</div>
        <div id="poTablePages" class="flex items-center gap-1"></div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let tablePo = null;

$(document).ready(function() {
    $.fn.dataTable.ext.errMode = 'none';
    $('#tabelPurchaseOrder').on('error.dt', function(e, settings, techNote, message) {
        console.error('DataTables PO Error:', message);
    });

    tablePo = $('#tabelPurchaseOrder').DataTable({
        processing: true,
        serverSide: true,
        order: [[0, 'desc']],
        dom: 't',
        ajax: {
            url: "{{ route('purchase_order.data_json') }}",
            type: "GET",
            data: function(d) {
                d.status = $('#filterPoStatusSelect').val();
            },
            error: function(xhr, error, code) {
                console.error("AJAX PO error:", error, code, xhr.responseText);
            }
        },
        columns: [
            { data: 'kode_po', name: 'kode_po', className: 'px-5 py-3.5 whitespace-nowrap' },
            { data: 'pemasok', name: 'pemasok', className: 'px-5 py-3.5 whitespace-nowrap' },
            { data: 'tanggal_po', name: 'tanggal_po', className: 'px-5 py-3.5 whitespace-nowrap' },
            { data: 'total_harga', name: 'total_harga', className: 'px-5 py-3.5 whitespace-nowrap' },
            { data: 'status', name: 'status', className: 'px-5 py-3.5 whitespace-nowrap' },
            { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'px-5 py-3.5 whitespace-nowrap' }
        ],
        createdRow: function(row, data, dataIndex) {
            $(row).addClass('hover:bg-slate-50/80 transition-colors');
        },
        language: {
            zeroRecords: '<div class="p-10 text-center text-slate-400"><i class="fa-solid fa-file-circle-xmark text-3xl mb-2 block text-slate-300"></i><span class="text-sm">Belum ada data Purchase Order yang sesuai filter atau pencarian.</span></div>',
            processing: '<div class="py-6 flex items-center justify-center gap-2 text-emerald-700 font-bold text-xs"><i class="fa-solid fa-circle-notch fa-spin text-base"></i> Memuat data purchase order...</div>'
        },
        drawCallback: function(settings) {
            const api = this.api();
            const info = api.page.info();
            
            if (info.recordsTotal === 0 || info.recordsDisplay === 0) {
                $('#poTableInfo').text('Tidak ada data purchase order');
                $('#poTablePages').empty();
                return;
            }

            const start = info.start + 1;
            const end = info.end;
            const total = info.recordsDisplay;
            $('#poTableInfo').html(`Menampilkan <span class="font-bold text-slate-800">${start}</span> sampai <span class="font-bold text-slate-800">${end}</span> dari <span class="font-bold text-slate-800">${total}</span> purchase order`);

            const $pagination = $('#poTablePages');
            $pagination.empty();

            if (info.pages <= 1) {
                return;
            }

            // Prev Button
            const $prevBtn = $(`<button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center border text-xs font-bold transition-all ${info.page > 0 ? 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50 cursor-pointer shadow-2xs' : 'bg-slate-50 border-slate-200/60 text-slate-300 cursor-not-allowed'}" ${info.page === 0 ? 'disabled' : ''}><i class="fa-solid fa-chevron-left text-[10px]"></i></button>`);
            $prevBtn.on('click', function() {
                if (info.page > 0) api.page('previous').draw('page');
            });
            $pagination.append($prevBtn);

            // Page Numbers
            let pagesToShow = [];
            if (info.pages <= 8) {
                for (let i = 0; i < info.pages; i++) {
                    pagesToShow.push(i);
                }
            } else {
                let startPage = Math.max(0, info.page - 2);
                let endPage = Math.min(info.pages - 1, info.page + 2);

                if (info.page <= 3) {
                    startPage = 0;
                    endPage = Math.min(info.pages - 1, 4);
                } else if (info.page >= info.pages - 4) {
                    startPage = Math.max(0, info.pages - 5);
                    endPage = info.pages - 1;
                }

                if (startPage > 0) {
                    pagesToShow.push(0);
                    if (startPage > 1) {
                        pagesToShow.push('...');
                    }
                }

                for (let i = startPage; i <= endPage; i++) {
                    pagesToShow.push(i);
                }

                if (endPage < info.pages - 1) {
                    if (endPage < info.pages - 2) {
                        pagesToShow.push('...');
                    }
                    pagesToShow.push(info.pages - 1);
                }
            }

            pagesToShow.forEach(item => {
                if (item === '...') {
                    $pagination.append(`<span class="w-6 text-center text-slate-400 text-xs font-bold">...</span>`);
                } else {
                    const isActive = item === info.page;
                    const $pageBtn = $(`<button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-bold transition-all cursor-pointer ${isActive ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 shadow-2xs'}">${item + 1}</button>`);
                    $pageBtn.on('click', function() {
                        api.page(item).draw('page');
                    });
                    $pagination.append($pageBtn);
                }
            });

            // Next Button
            const $nextBtn = $(`<button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center border text-xs font-bold transition-all ${info.page < info.pages - 1 ? 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50 cursor-pointer shadow-2xs' : 'bg-slate-50 border-slate-200/60 text-slate-300 cursor-not-allowed'}" ${info.page >= info.pages - 1 ? 'disabled' : ''}><i class="fa-solid fa-chevron-right text-[10px]"></i></button>`);
            $nextBtn.on('click', function() {
                if (info.page < info.pages - 1) api.page('next').draw('page');
            });
            $pagination.append($nextBtn);
        }
    });

    // Real-time Search Handler
    let searchTimeout = null;
    $('#searchPoInput').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            tablePo.search(this.value).draw();
        }, 300);
    });

    // Filter Status Handler
    $('#filterPoStatusSelect').on('change', function() {
        tablePo.ajax.reload();
    });
});
</script>
@endsection
