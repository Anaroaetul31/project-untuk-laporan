@extends('layouts.app')

@section('title', 'Manajemen Permission - Stoknesia')

@section('content')

<x-page-header
    title="Manajemen Permission"
    subtitle="Kelola dan tambah permission secara dinamis."
    badge="PENGATURAN AKSES">
    <x-slot:actions>
        <a href="{{ route('permission.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
            <i class="fa-solid fa-plus text-xs"></i> Tambah Permission
        </a>
    </x-slot:actions>
</x-page-header>

{{-- Flash Messages --}}
@if(session('success'))
<div class="mb-5 flex items-center gap-3 px-4 py-3.5 bg-emerald-50 border border-emerald-200/80 text-emerald-800 rounded-xl text-sm font-semibold">
    <i class="fa-solid fa-circle-check text-emerald-500"></i>
    {{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="mb-5 flex items-center gap-3 px-4 py-3.5 bg-rose-50 border border-rose-200/80 text-rose-800 rounded-xl text-sm font-semibold">
    <i class="fa-solid fa-triangle-exclamation text-rose-500"></i>
    {{ session('error') }}
</div>
@endif

    <div class="p-5 bg-white/80 backdrop-blur-sm flex items-center justify-between flex-wrap gap-3">
        <form onsubmit="return false;" class="flex items-center gap-2 w-full max-w-xl">
            <div class="relative flex-1">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="search" id="searchInput" placeholder="Cari permission..." class="w-full pl-9 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all font-medium text-slate-700">
            </div>
            
            <div class="relative shrink-0">
                <select id="modulFilter" class="w-full pl-4 pr-10 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-medium focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all appearance-none cursor-pointer text-slate-700">
                    <option value="">Semua Modul</option>
                    @foreach($moduls as $m)
                        <option value="{{ $m }}">{{ $m }}</option>
                    @endforeach
                </select>
                <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-[10px] text-slate-400 pointer-events-none"></i>
            </div>
            
            <div class="relative shrink-0">
                <select id="guardFilter" class="w-full pl-4 pr-10 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-medium focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all appearance-none cursor-pointer text-slate-700">
                    <option value="">Semua Guard</option>
                    @foreach($guards as $g)
                        <option value="{{ $g }}">{{ $g }}</option>
                    @endforeach
                </select>
                <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-[10px] text-slate-400 pointer-events-none"></i>
            </div>
        </form>
    </div>

<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm mb-8 overflow-hidden">

    <div class="w-full overflow-x-auto">
        <table id="tabelPermission" class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white border-b border-slate-100">
                    <th class="px-6 py-4 text-[11px] font-extrabold uppercase tracking-widest text-slate-600 whitespace-nowrap w-16">NO <i class="fa-solid fa-sort ml-1 text-slate-300"></i></th>
                    <th class="px-6 py-4 text-[11px] font-extrabold uppercase tracking-widest text-slate-600 whitespace-nowrap">NAMA PERMISSION <i class="fa-solid fa-sort ml-1 text-slate-300"></i></th>
                    <th class="px-6 py-4 text-[11px] font-extrabold uppercase tracking-widest text-slate-600 whitespace-nowrap">MODUL</th>
                    <th class="px-6 py-4 text-[11px] font-extrabold uppercase tracking-widest text-slate-600 whitespace-nowrap">GUARD <i class="fa-solid fa-sort ml-1 text-slate-300"></i></th>
                    <th class="px-6 py-4 text-[11px] font-extrabold uppercase tracking-widest text-slate-600 whitespace-nowrap text-center">AKSI</th>
                </tr>
            </thead>
            <tbody id="table-body" class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
            </tbody>
        </table>
    </div>
    <!-- Custom Tailwind Pagination Container -->
    <div id="tabelPermission_custom_pagination" class="px-6 py-4 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div id="permissionTableInfo" class="text-xs font-medium text-slate-500">
            Memuat data permission...
        </div>
        <div id="permissionTablePages" class="flex items-center gap-1.5">
            <!-- Page buttons dynamically rendered -->
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $.fn.dataTable.ext.errMode = 'none';

        window.tablePermission = $('#tabelPermission').DataTable({
            processing: true,
            serverSide: true,
            order: [[1, 'asc']], // order by name asc
            dom: 't',
            ajax: {
                url: "{{ route('permission.data_json') }}",
                type: "GET",
                data: function(d) {
                    d.modul = $('#modulFilter').val();
                    d.guard = $('#guardFilter').val();
                },
                error: function(xhr, error, code) {
                    console.error("AJAX Permission error:", error, code, xhr.responseText);
                }
            },
            columns: [
                { 
                    data: 0, 
                    orderable: false, 
                    searchable: false, 
                    className: 'px-6 py-4 text-slate-800 font-extrabold text-sm w-16',
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                { data: 1, name: 'name', className: 'px-6 py-4' },
                { data: 2, name: 'id', orderable: false, searchable: false, className: 'px-6 py-4' },
                { data: 3, name: 'guard_name', className: 'px-6 py-4' },
                { data: 4, name: 'id', orderable: false, searchable: false, className: 'px-6 py-4 whitespace-nowrap text-center' }
            ],
            createdRow: function(row, data, dataIndex) {
                $(row).addClass('hover:bg-slate-50/50 transition-colors border-b border-slate-50 last:border-0');
            },
            language: {
                zeroRecords: '<div class="px-5 py-14 text-center"><div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 border border-slate-200 flex items-center justify-center text-2xl mx-auto mb-3"><i class="fa-solid fa-key"></i></div><h4 class="font-heading font-extrabold text-slate-900 text-sm mb-1">Belum Ada Data Permission</h4></div>',
                processing: '<div class="py-6 flex items-center justify-center gap-2 text-emerald-700 font-bold text-xs"><i class="fa-solid fa-circle-notch fa-spin text-base"></i> Memuat data permission...</div>'
            },
            drawCallback: function(settings) {
                const api = this.api();
                const info = api.page.info();
                
                if (info.recordsTotal === 0 || info.recordsDisplay === 0) {
                    $('#permissionTableInfo').text('Tidak ada data permission');
                    $('#permissionTablePages').empty();
                    return;
                }

                const start = info.start + 1;
                const end = info.end;
                const total = info.recordsDisplay;
                $('#permissionTableInfo').html(`Menampilkan <span class="font-bold text-slate-800">${start}</span> sampai <span class="font-bold text-slate-800">${end}</span> dari <span class="font-bold text-slate-800">${total}</span> permission`);

                const $pagination = $('#permissionTablePages');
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

        // Real-time Search & Filters Handler
        let searchTimeout = null;
        $('#searchInput').on('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                window.tablePermission.search(this.value).draw();
            }, 300);
        });

        $('#modulFilter, #guardFilter').on('change', function() {
            window.tablePermission.draw();
        });
    });
</script>
@endsection
