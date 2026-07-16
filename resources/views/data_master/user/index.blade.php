@extends('layouts.app')

@section('title', 'Manajemen User')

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

        div.dt-container > div.grid:first-of-type > div#customFilterWrapper {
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

    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Manajemen User</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Kelola hak akses, profil, dan status pengguna.</p>
        </div>
    </div>

    <div id="customFilterWrapper" class="hidden flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <select id="dtFilterRole" class="w-full sm:w-auto px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[13px] font-medium cursor-pointer transition-colors">
            <option value="">Semua Role</option>
            @foreach($roles as $role)
                <option value="{{ $role }}">{{ $role }}</option>
            @endforeach
        </select>
        
        <select id="dtFilterStatus" class="w-full sm:w-auto px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[13px] font-medium cursor-pointer transition-colors">
            <option value="">Semua Status</option>
            <option value="Aktif">Aktif</option>
            <option value="Nonaktif">Nonaktif</option>
        </select>
    </div>

    <div id="customFilterWrapper" class="hidden flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <select id="dtFilterSort" class="w-full sm:w-auto px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[13px] font-medium cursor-pointer transition-colors">
            <option value="">Urutkan Berdasarkan...</option>
            <option value="name_asc">Nama (A-Z)</option>
            <option value="name_desc">Nama (Z-A)</option>
        </select>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm !overflow-visible transition-colors duration-300">
        <div class="overflow-x-auto w-full pb-2">
            <table id="userTable" class="w-full text-left border-collapse !border-b-0 min-w-[700px]">
                <thead>
                    <tr class="text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">
                        <th class="py-4 px-4 w-16">No</th>
                        <th class="py-4 px-4">Nama</th>
                        <th class="py-4 px-4">Role</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 px-4 w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-[14px] text-primary-700 dark:text-primary-300">
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.tailwindcss.js"></script>

<script>
    $(document).ready(function() {
        var table = $('#userTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route("user.getData") }}',
                type: 'GET'
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'nama', name: 'name', className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'role', name: 'role', className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'status_badge', name: 'status', className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' }
            ],
            responsive: true,
            language: {
                search: "", 
                searchPlaceholder: "Cari data user...",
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
                $(row).addClass('hover:bg-primary-50/30 dark:hover:bg-primary-950/20 transition-colors');
            }
        });

        $('#customFilterWrapper')
            .removeClass('hidden')
            .css('display', 'flex')
            .appendTo('div.dt-container > div.grid:first-of-type');

        $('#dtFilterRole').on('change', function() {
            table.column(2).search(this.value).draw();
        });
        $('#dtFilterStatus').on('change', function() {
            table.column(3).search(this.value).draw();
        });
        $('#dtFilterSort').on('change', function() {
            if (this.value === 'name_asc') {
                table.order([1, 'asc']).draw();
            } else if (this.value === 'name_desc') {
                table.order([1, 'desc']).draw();
            } else {
                table.order([0, 'asc']).draw();
            }
        });
    });
</script>
@endsection
