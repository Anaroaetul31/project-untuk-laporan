@extends('layouts.app')

@section('title', 'Data Vendor')

@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/2.0.3/css/dataTables.tailwindcss.css">

<style>
    .dark .dt-search input, .dark .dt-length select {
        background-color: var(--color-primary-950) !important;
        border-color: var(--color-primary-800) !important;
        color: white !important;
    }
    .dt-search input:focus, .dt-length select:focus {
        border-color: var(--color-accent) !important;
        outline: none !important;
        box-shadow: 0 0 0 1px var(--color-accent) !important;
    }
    div.dt-container .dt-paging .dt-paging-button.current {
        background-color: var(--color-accent) !important;
        color: white !important;
        border-color: var(--color-accent) !important;
        font-weight: bold;
    }
    .dark div.dt-container .dt-info, .dark div.dt-container .dt-length label, .dark div.dt-container .dt-search label {
        color: var(--color-primary-400) !important;
    }
    .dark table.dataTable thead th,
    .dark table.dataTable thead td {
        color: var(--color-primary-300) !important;
    }
    .dark table.dataTable thead th:hover {
        color: white !important;
    }
    div.dt-container > div.grid:first-of-type,
    div.dt-container > div.grid:last-of-type {
        display: flex !important;
        flex-direction: column !important;
        gap: 1rem !important;
        width: 100% !important;
    }
    div.dt-container > div.grid:nth-of-type(2) {
        display: block !important;
        width: 100% !important;
        overflow-x: auto !important;
    }
    div.dt-container > div.grid:first-of-type > div,
    div.dt-container > div.grid:last-of-type > div {
        display: flex !important;
        flex-direction: column !important;
        width: 100% !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 0.75rem !important;
    }
    div.dt-container > div.grid:last-of-type {
        margin-top: 1rem !important;
        padding-top: 1.5rem !important;
        border-top: 1px solid var(--color-primary-100) !important;
    }
    .dark div.dt-container > div.grid:last-of-type {
        border-top-color: var(--color-primary-800) !important;
    }
    .dt-search {
        display: flex !important;
        flex-direction: column !important;
        width: 100% !important;
        align-items: stretch !important;
        gap: 0.75rem !important;
    }
    .dt-search input { width: 100% !important; }
    .dt-search label { display: none !important; }

    @media (min-width: 640px) {
        div.dt-container > div.grid:first-of-type,
        div.dt-container > div.grid:last-of-type {
            flex-direction: row !important;
            justify-content: space-between !important;
        }
        div.dt-container > div.grid:first-of-type > div,
        div.dt-container > div.grid:last-of-type > div {
            width: auto !important;
            flex-direction: row !important;
        }
        div.dt-container > div.grid:last-of-type > div:first-child {
            justify-content: flex-start !important;
            margin-right: auto !important;
            gap: 1.5rem !important;
        }
        div.dt-container > div.grid:last-of-type > div:last-child {
            justify-content: flex-end !important;
            margin-left: auto !important;
        }
        .dt-search {
            flex-direction: row !important;
            align-items: center !important;
            width: auto !important;
        }
        .dt-search input { width: auto !important; }
    }
    .dt-info { padding-top: 0 !important; margin-top: 0 !important; }
</style>

<div class="flex flex-col gap-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Data Vendor</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Kelola direktori Vendor dan PIC terkait.</p>
        </div>
        <a href="{{ route('data-master.vendor.create') }}" class="w-full sm:w-auto px-4 py-2.5 bg-accent text-white rounded-xl font-semibold shadow-md shadow-accent/20 hover:bg-accent/90 transition-all flex items-center justify-center gap-2 text-[14px]">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            Tambah Vendor
        </a>
    </div>

    <div id="customFilterWrapper" class="hidden flex-col sm:flex-row gap-3 w-full sm:w-auto items-center">
        <button id="btnOpenPicModal" class="w-full sm:w-auto px-3 py-2 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-lg text-primary-700 dark:text-white hover:bg-primary-50 dark:hover:bg-primary-800 focus:outline-none focus:border-accent text-[13px] font-medium cursor-pointer transition-colors flex items-center justify-center gap-2 shadow-sm">
            <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            Cari PIC
        </button>
        <select id="dtFilterSort" class="w-full sm:w-auto px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[13px] font-medium cursor-pointer transition-colors">
            <option value="">Urutkan Berdasarkan...</option>
            <option value="name_asc">Nama (A-Z)</option>
            <option value="name_desc">Nama (Z-A)</option>
        </select>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm transition-colors duration-300">
        <div class="overflow-x-auto w-full pb-2">
            <table id="vendorTable" class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="border-b border-primary-50 dark:border-primary-800 text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">
                        <th class="py-4 px-4 w-16">No</th>
                        <th class="py-4 px-4">Nama Vendor</th>
                        <th class="py-4 px-4">Kontak Vendor</th>
                        <th class="py-4 px-4">PIC</th>
                        <th class="py-4 px-4 text-center w-24">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-[14px] text-primary-700 dark:text-primary-300 divide-y divide-primary-50 dark:divide-primary-800/60">
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Pencarian PIC -->
<div id="picSearchModal" class="fixed inset-0 z-[60] hidden">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity" id="picModalBackdrop"></div>
    
    <!-- Modal Panel -->
    <div class="fixed inset-0 z-10 overflow-y-auto">
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-primary-900 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-4xl border border-primary-100 dark:border-primary-800">
                <!-- Header -->
                <div class="bg-primary-50 dark:bg-primary-950 px-4 py-4 sm:px-6 flex justify-between items-center border-b border-primary-100 dark:border-primary-800">
                    <h3 class="text-lg font-semibold leading-6 text-primary-900 dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        Direktori PIC Vendor
                    </h3>
                    <button type="button" id="btnClosePicModal" class="text-primary-400 hover:text-primary-500 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <!-- Body -->
                <div class="px-4 py-5 sm:p-6">
                    <div class="overflow-x-auto w-full pb-2">
                        <table id="picTable" class="w-full text-left border-collapse min-w-[700px]">
                            <thead>
                                <tr class="border-b border-primary-50 dark:border-primary-800 text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">
                                    <th class="py-4 px-4 w-12">No</th>
                                    <th class="py-4 px-4">Nama PIC</th>
                                    <th class="py-4 px-4">Kontak</th>
                                    <th class="py-4 px-4">Asal Vendor</th>
                                </tr>
                            </thead>
                            <tbody class="text-[14px] text-primary-700 dark:text-primary-300 divide-y divide-primary-50 dark:divide-primary-800/60">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.tailwindcss.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let table;
    
    $(document).ready(function() {
        table = $('#vendorTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route("data-master.vendor.data") }}',
                type: 'GET'
            },
            order: [[1, 'asc']],
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'py-4 px-4 font-semibold text-primary-900 dark:text-white' },
                { 
                    data: 'nama_vendor', 
                    name: 'nama_vendor',
                    className: 'py-4 px-4',
                    render: function(data, type, row) {
                        return `
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-accent/20 to-accent/5 flex items-center justify-center text-accent font-bold text-[11px] border border-accent/20 shadow-sm flex-shrink-0">
                                    ${data.charAt(0).toUpperCase()}
                                </div>
                                <div>
                                    <div class="font-bold text-primary-900 dark:text-white text-[13px] leading-tight">${data}</div>
                                    <div class="text-[11px] text-primary-500 mt-0.5 max-w-[200px] truncate flex items-center gap-1" title="${row.alamat_vendor || '-'}">
                                        <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                        ${row.alamat_vendor || 'Alamat belum diisi'}
                                    </div>
                                </div>
                            </div>
                        `;
                    }
                },
                { 
                    data: 'no_telepon', 
                    name: 'no_telepon',
                    className: 'py-4 px-4',
                    render: function(data, type, row) {
                        return `
                            <div class="flex flex-col gap-2">
                                <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md text-[12px] font-medium bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-200/50 dark:border-emerald-800/50 w-max">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                    ${data || 'Tidak ada telp'}
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md text-[12px] font-medium bg-sky-50 dark:bg-sky-500/10 text-sky-600 dark:text-sky-400 border border-sky-200/50 dark:border-sky-800/50 w-max">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                    ${row.email || 'Tidak ada email'}
                                </span>
                            </div>
                        `;
                    }
                },
                { 
                    data: 'vendor_pic', 
                    name: 'vendor_pic',
                    className: 'py-4 px-4',
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row) {
                        if(!data || data.length === 0) return '<span class="text-[12px] text-primary-500">Tidak ada PIC</span>';
                        
                        // Just in case, keeping the array wrap logic although relation returns an array
                        if (!Array.isArray(data)) {
                            data = Object.values(data);
                        }
                        
                        let html = '<div class="flex flex-col gap-2">';
                        data.slice(0, 2).forEach(pic => {
                            html += `
                            <div class="flex items-start gap-3 bg-primary-50/50 dark:bg-primary-950/50 p-2.5 rounded-xl border border-primary-100 dark:border-primary-800">
                                <div class="w-8 h-8 rounded-full bg-primary-100 dark:bg-primary-800 flex items-center justify-center text-primary-600 dark:text-primary-300 font-bold text-[12px] shadow-inner flex-shrink-0">
                                    ${pic.nama_pic ? pic.nama_pic.charAt(0).toUpperCase() : '?'}
                                </div>
                                <div class="flex flex-col">
                                    <div class="font-bold text-[12px] text-primary-900 dark:text-white leading-tight">${pic.nama_pic || '-'} <span class="text-primary-500 font-normal">(${pic.bagian_pic || '-'})</span></div>
                                    <div class="text-[11px] text-primary-600 dark:text-primary-400 mt-0.5">${pic.kontak_pic || '-'}</div>
                                </div>
                            </div>`;
                        });
                        if(data.length > 2) {
                            html += `<div class="text-[11px] text-primary-500 font-medium pl-1 mt-1">+ ${data.length - 2} PIC lainnya</div>`;
                        }
                        html += '</div>';
                        return html;
                    }
                },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'py-4 px-4 text-center' }
            ],
            responsive: true,
            language: {
                search: "", 
                searchPlaceholder: "Cari vendor atau PIC...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                processing: '<div class="flex items-center justify-center gap-2 text-primary-600 dark:text-primary-400"><svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Memuat data...</div>'
            },
            layout: {
                topStart: 'search',
                topEnd: null,
                bottomStart: ['pageLength', 'info'],
                bottomEnd: 'paging'
            },
            createdRow: function(row, data, dataIndex) {
                $(row).addClass('hover:bg-primary-50/50 dark:hover:bg-primary-900/50 transition-colors');
            }
        });

        $('#customFilterWrapper')
            .removeClass('hidden')
            .css('display', 'flex')
            .appendTo('div.dt-container > div.grid:first-of-type');

        $('#dtFilterSort').on('change', function() {
            if (this.value === 'name_asc') {
                table.order([1, 'asc']).draw();
            } else if (this.value === 'name_desc') {
                table.order([1, 'desc']).draw();
            } else {
                table.order([1, 'asc']).draw();
            }
        });
        
        let picTableInstance = null;

        $('#btnOpenPicModal').on('click', function() {
            $('#picSearchModal').removeClass('hidden');
            
            if (!picTableInstance) {
                picTableInstance = $('#picTable').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: '{{ route("data-master.vendor.pic-data") }}',
                        type: 'GET'
                    },
                    order: [[1, 'asc']],
                    columns: [
                        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'py-3 px-4 font-semibold text-primary-900 dark:text-white text-center' },
                        { 
                            data: 'nama_pic', 
                            name: 'nama_pic',
                            className: 'py-3 px-4',
                            render: function(data, type, row) {
                                return `
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-full bg-primary-100 dark:bg-primary-800 flex items-center justify-center text-primary-600 dark:text-primary-300 font-bold text-[12px] shadow-inner flex-shrink-0">
                                            ${data ? data.charAt(0).toUpperCase() : '?'}
                                        </div>
                                        <div class="flex flex-col">
                                            <div class="font-bold text-[13px] text-primary-900 dark:text-white leading-tight">${data || '-'}</div>
                                            <div class="text-[12px] text-primary-500 mt-0.5 font-medium">${row.bagian_pic || '-'}</div>
                                        </div>
                                    </div>
                                `;
                            }
                        },
                        { 
                            data: 'kontak_pic', 
                            name: 'kontak_pic',
                            className: 'py-3 px-4',
                            render: function(data, type, row) {
                                return `
                                    <div class="flex flex-col gap-1.5">
                                        <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md text-[12px] font-medium bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-200/50 dark:border-emerald-800/50 w-max">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                            ${data || '-'}
                                        </span>
                                        <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md text-[12px] font-medium bg-sky-50 dark:bg-sky-500/10 text-sky-600 dark:text-sky-400 border border-sky-200/50 dark:border-sky-800/50 w-max">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                            ${row.email_pic || '-'}
                                        </span>
                                    </div>
                                `;
                            }
                        },
                        { 
                            data: 'vendor.nama_vendor', 
                            name: 'vendor.nama_vendor',
                            className: 'py-3 px-4 font-semibold text-primary-900 dark:text-white',
                            render: function(data, type, row) {
                                return data ? data : '-';
                            }
                        }
                    ],
                    responsive: true,
                    language: {
                        search: "", 
                        searchPlaceholder: "Cari nama, email, bagian, dsb...",
                        lengthMenu: "Tampilkan _MENU_ data",
                        info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                        processing: '<div class="flex items-center justify-center gap-2 text-primary-600 dark:text-primary-400"><svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Memuat data...</div>'
                    },
                    layout: {
                        topStart: 'search',
                        topEnd: null,
                        bottomStart: ['pageLength', 'info'],
                        bottomEnd: 'paging'
                    },
                    createdRow: function(row, data, dataIndex) {
                        $(row).addClass('hover:bg-primary-50/50 dark:hover:bg-primary-900/50 transition-colors');
                    }
                });
            }
        });

        $('#btnClosePicModal, #picModalBackdrop').on('click', function() {
            $('#picSearchModal').addClass('hidden');
        });
    });

    function deleteData(id) {
        Swal.fire({
            title: 'Hapus Data?',
            text: "Data vendor yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-2xl',
                title: 'text-primary-900 dark:text-white',
                htmlContainer: 'text-primary-600 dark:text-primary-400',
                confirmButton: 'rounded-xl font-semibold',
                cancelButton: 'rounded-xl font-semibold'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `{{ route('data-master.vendor.index') }}/${id}`,
                    type: 'DELETE',
                    data: {
                        "_token": "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        table.ajax.reload();
                        GlobalToast.fire({
                            icon: 'success',
                            title: response.message
                        });
                    },
                    error: function(xhr) {
                        GlobalToast.fire({
                            icon: 'error',
                            title: 'Gagal menghapus data!'
                        });
                    }
                });
            }
        });
    }


</script>
@endsection
