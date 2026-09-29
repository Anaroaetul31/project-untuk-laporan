@extends('layouts.app')

@section('title', 'Wilayah Pelayanan - Stoknesia')

@section('content')
<!-- Page Header Component -->
<x-page-header 
    title="Wilayah Pelayanan" 
    subtitle="Kelola data wilayah pelayanan.">
    <x-slot:actions>
        @can('kelola_wilayah')
        <form action="{{ route('wilayah_pelayanan.sync') }}" method="POST" class="inline-block" onsubmit="this.querySelector('button').disabled = true; this.querySelector('button').innerHTML = '<i class=\'fa-solid fa-spinner fa-spin mr-2\'></i> Sinkronisasi...';">
            @csrf
            <button type="submit" class="px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 shadow-emerald-500/30 text-white font-bold text-xs rounded-xl shadow-lg transition-all flex items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-rotate text-xs"></i> Sinkron Data
            </button>
        </form>
        @endcan
    </x-slot:actions>
</x-page-header>

@if(session('success'))
<div id="flashAlert" class="flex items-center gap-3 p-4 mb-4 bg-emerald-50 border border-emerald-200/80 text-emerald-800 rounded-2xl text-xs font-semibold">
    <i class="fa-solid fa-circle-check text-emerald-500 text-sm"></i>
    <span>{{ session('success') }}</span>
</div>
@endif
@if(session('error'))
<div id="flashAlertError" class="flex items-center gap-3 p-4 mb-4 bg-rose-50 border border-rose-200/80 text-rose-800 rounded-2xl text-xs font-semibold relative">
    <i class="fa-solid fa-triangle-exclamation text-rose-500 text-sm"></i>
    <span>{{ session('error') }}</span>
    <button onclick="$(this).parent().fadeOut()" class="absolute right-4 top-1/2 -translate-y-1/2 text-rose-400 hover:text-rose-600"><i class="fa-solid fa-xmark"></i></button>
</div>
@endif

<!-- Main Content Card -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8 relative">
    <!-- Grid Pattern Background -->
    <div class="absolute inset-0 pointer-events-none" style="background-image: linear-gradient(#f1f5f9 1px, transparent 1px), linear-gradient(90deg, #f1f5f9 1px, transparent 1px); background-size: 30px 30px; opacity: 0.7;"></div>

    <div class="p-5 bg-white/80 backdrop-blur-sm border-b border-slate-100 flex items-center justify-between flex-wrap gap-3 relative z-10">
        <form onsubmit="return false;" class="flex items-center gap-2 w-full max-w-sm">
            <div class="relative flex-1 w-full">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="search" id="searchWilayahInput" placeholder="Cari wilayah pelayanan..." class="w-full pl-9 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-slate-400 focus:ring-4 focus:ring-slate-100 transition-all font-medium text-slate-700">
            </div>
        </form>
    </div>

    <div class="w-full overflow-x-auto relative z-10">
        <table id="tabelWilayah" class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white/90 backdrop-blur-sm border-b border-slate-100">
                    <th class="px-5 py-4 text-[10px] font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap group cursor-pointer hover:bg-slate-50 transition-colors">NO <i class="fa-solid fa-sort ml-1 text-slate-300 group-hover:text-slate-400"></i></th>
                    <th class="px-5 py-4 text-[10px] font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap group cursor-pointer hover:bg-slate-50 transition-colors">PROVINSI CODE <i class="fa-solid fa-sort ml-1 text-slate-300 group-hover:text-slate-400"></i></th>
                    <th class="px-5 py-4 text-[10px] font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap group cursor-pointer hover:bg-slate-50 transition-colors">PROVINSI NAMA <i class="fa-solid fa-sort ml-1 text-slate-300 group-hover:text-slate-400"></i></th>
                    <th class="px-5 py-4 text-[10px] font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap group cursor-pointer hover:bg-slate-50 transition-colors">KOTA/KAB CODE <i class="fa-solid fa-sort ml-1 text-slate-300 group-hover:text-slate-400"></i></th>
                    <th class="px-5 py-4 text-[10px] font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap group cursor-pointer hover:bg-slate-50 transition-colors">KOTA/KAB NAMA <i class="fa-solid fa-sort ml-1 text-slate-300 group-hover:text-slate-400"></i></th>
                    <th class="px-5 py-4 text-[10px] font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap group cursor-pointer hover:bg-slate-50 transition-colors">SERVER RADIUS <i class="fa-solid fa-sort ml-1 text-slate-300 group-hover:text-slate-400"></i></th>
                    <th class="px-5 py-4 text-[10px] font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap group cursor-pointer hover:bg-slate-50 transition-colors">KOTA/KAB ALAMAT <i class="fa-solid fa-sort ml-1 text-slate-300 group-hover:text-slate-400"></i></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-[11px] font-medium text-slate-600">
            </tbody>
        </table>
    </div>

    <!-- Custom Tailwind Pagination Container -->
    <div id="tabelWilayah_custom_pagination" class="px-6 py-4 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div id="wilayahTableInfo" class="text-xs font-medium text-slate-500">
            Memuat data wilayah pelayanan...
        </div>
        <div id="wilayahTablePages" class="flex items-center gap-1.5">
            <!-- Page buttons dynamically rendered -->
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Auto-hide flash alert for success
    setTimeout(function() {
        $('#flashAlert').fadeOut('slow');
    }, 4000);

    $(document).ready(function() {
        $.fn.dataTable.ext.errMode = 'none';

        window.tableWilayah = $('#tabelWilayah').DataTable({
            processing: true,
            serverSide: true,
            order: [[2, 'asc']], // default order provinsi_nama
            dom: 't',
            ajax: {
                url: "{{ route('wilayah_pelayanan.data_json') }}",
                type: "GET",
                error: function(xhr, error, code) {
                    console.error("AJAX Wilayah error:", error, code, xhr.responseText);
                }
            },
            columns: [
                { 
                    data: 0, 
                    orderable: false, 
                    searchable: false, 
                    className: 'px-5 py-4 font-bold text-slate-800',
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                { data: 1, name: 'provinsi_code', className: 'px-5 py-4 font-extrabold text-slate-900' },
                { data: 2, name: 'provinsi_nama', className: 'px-5 py-4' },
                { data: 3, name: 'kota_kab_code', className: 'px-5 py-4 text-slate-500' },
                { data: 4, name: 'kota_kab_nama', className: 'px-5 py-4' },
                { data: 5, name: 'server_radius', className: 'px-5 py-4 text-slate-400' },
                { data: 6, name: 'kota_kab_alamat', className: 'px-5 py-4 text-slate-400' }
            ],
            createdRow: function(row, data, dataIndex) {
                $(row).addClass('hover:bg-slate-50/80 transition-colors bg-white/70');
            },
            language: {
                zeroRecords: '<div class="px-5 py-14 text-center bg-white/90"><div class="flex flex-col items-center gap-3"><div class="w-12 h-12 rounded-2xl bg-slate-50 text-slate-300 flex items-center justify-center text-xl border border-slate-100"><i class="fa-solid fa-database"></i></div><div><p class="font-bold text-slate-700 text-sm mb-1">Belum Ada Data</p><p class="text-xs text-slate-400">Silakan klik tombol "Sinkron Data" di pojok kanan atas.</p></div></div></div>',
                processing: '<div class="py-6 flex items-center justify-center gap-2 text-emerald-700 font-bold text-xs"><i class="fa-solid fa-circle-notch fa-spin text-base"></i> Memuat data wilayah...</div>'
            },
            drawCallback: function(settings) {
                const api = this.api();
                const info = api.page.info();
                
                if (info.recordsTotal === 0 || info.recordsDisplay === 0) {
                    $('#wilayahTableInfo').text('Tidak ada data wilayah pelayanan');
                    $('#wilayahTablePages').empty();
                    return;
                }

                const start = info.start + 1;
                const end = info.end;
                const total = info.recordsDisplay;
                $('#wilayahTableInfo').html(`Menampilkan <span class="font-bold text-slate-800">${start}</span> sampai <span class="font-bold text-slate-800">${end}</span> dari <span class="font-bold text-slate-800">${total}</span> wilayah`);

                const $pagination = $('#wilayahTablePages');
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
        $('#searchWilayahInput').on('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                window.tableWilayah.search(this.value).draw();
            }, 300);
        });
    });
</script>
@endsection
