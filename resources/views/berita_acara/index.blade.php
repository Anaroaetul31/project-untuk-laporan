@extends('layouts.app')

@section('title', 'Berita Acara Aktivasi')

@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/2.0.3/css/dataTables.tailwindcss.css">

<style>
    .table-container::-webkit-scrollbar {
        height: 10px;
    }
    .table-container::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 8px;
    }
    .dark .table-container::-webkit-scrollbar-track {
        background: #1e293b;
    }
    .table-container::-webkit-scrollbar-thumb {
        background: #94a3b8;
        border-radius: 8px;
        border: 2px solid #f1f5f9;
    }
    .dark .table-container::-webkit-scrollbar-thumb {
        border-color: #1e293b;
    }
    .table-container::-webkit-scrollbar-thumb:hover {
        background: #64748b;
    }

    div.dt-container {
        padding: 0 !important;
    }
    div.dt-container > div.grid:first-of-type {
        margin-bottom: 1.5rem !important;
        display: flex !important;
        flex-direction: row !important;
        justify-content: space-between !important;
        align-items: center !important;
        width: 100% !important;
    }
    div.dt-container > div.grid:last-of-type {
        margin-top: 1.5rem !important;
        display: flex !important;
        flex-direction: row !important;
        justify-content: space-between !important;
        align-items: center !important;
        border-top: 1px solid var(--color-primary-100);
        padding-top: 1rem;
    }
    .dark div.dt-container > div.grid:last-of-type {
        border-top-color: var(--color-primary-800);
    }
    .dt-search {
        display: flex !important;
        align-items: center !important;
    }
    .dt-search label {
        display: none !important;
    }
    .dt-search input {
        border-radius: 0.75rem !important;
        border: 1px solid #e2e8f0 !important;
        padding: 0.6rem 1.2rem 0.6rem 2.5rem !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'/%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-position: 0.75rem center !important;
        background-size: 1.25rem !important;
        width: 260px !important;
        font-size: 0.875rem !important;
        background-color: transparent !important;
        transition: all 0.2s;
    }
    .dt-search input:focus {
        border-color: var(--color-accent) !important;
        box-shadow: 0 0 0 2px rgba(236, 72, 153, 0.2) !important;
        outline: none !important;
        width: 320px !important;
    }
    .dark .dt-search input {
        border-color: var(--color-primary-700) !important;
        color: white !important;
    }

    .stat-card {
        transition: all 0.2s ease;
        cursor: pointer;
        border-width: 2px;
        border-color: transparent;
    }
    .stat-card:hover {
        transform: translateY(-2px);
    }
    .stat-card.active {
        border-color: #ec4899 !important;
        box-shadow: 0 4px 6px -1px rgba(236, 72, 153, 0.1), 0 2px 4px -1px rgba(236, 72, 153, 0.06) !important;
    }

    .dt-paging-button {
        border-radius: 0.5rem !important;
        padding: 0.5rem 0.75rem !important;
        margin: 0 0.25rem !important;
        font-size: 0.875rem !important;
        border: 1px solid transparent !important;
        color: #64748b !important;
    }
    .dt-paging-button:hover {
        background-color: #f1f5f9 !important;
    }
    .dark .dt-paging-button:hover {
        background-color: #334155 !important;
        color: white !important;
    }
    .dt-paging-button.current {
        background-color: #ec4899 !important;
        color: white !important;
        border-color: #ec4899 !important;
        font-weight: bold;
    }
    .dt-info {
        font-size: 0.875rem !important;
        color: #64748b !important;
    }
    .dark .dt-info {
        color: #94a3b8 !important;
    }

    table.dataTable thead th {
        border-bottom: 1px solid #e2e8f0 !important;
        color: #64748b !important;
        font-size: 0.75rem !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
    }
    .dark table.dataTable thead th {
        border-bottom-color: #334155 !important;
        color: #94a3b8 !important;
    }
    table.dataTable tbody td {
        border-bottom: 1px solid #f8fafc !important;
    }
    .dark table.dataTable tbody td {
        border-bottom-color: #1e293b !important;
    }

    div.dt-container select.dt-input {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e") !important;
        padding-right: 2.5rem !important;
    }
    .dark div.dt-container select.dt-input {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23ffffff' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e") !important;
    }
</style>

<div class="flex flex-col gap-6">
    <div class="p-8 md:p-10 relative overflow-hidden shadow-sm" style="background-color: #212130; border-radius: 1.5rem;">
        <div class="relative z-10">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-[11px] font-bold tracking-wider mb-5" style="background-color: rgba(16, 185, 129, 0.2); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3);">
                <div class="w-1.5 h-1.5 rounded-full" style="background-color: #34d399;"></div>
                MANAJEMEN BERITA ACARA
            </div>
            <div class="flex flex-col gap-2">
                <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">Berita Acara Aktivasi</h1>
                <p class="text-[14px] text-gray-400 max-w-xl leading-relaxed">Kelola Berita Acara Aktivasi instalasi, tanda tangan teknisi dan pelanggan, serta pemantauan status dokumen.</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
        <div class="stat-card active bg-white dark:bg-primary-900 p-5 rounded-2xl border border-gray-100 dark:border-primary-800 shadow-sm" data-status="all" onclick="filterByStatus('all')">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-gray-100 dark:bg-gray-800 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                </div>
                <div class="flex flex-col">
                    <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-0.5">Total</p>
                    <p class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ $statistics['total'] }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card bg-white dark:bg-primary-900 p-5 rounded-2xl border border-gray-100 dark:border-primary-800 shadow-sm" data-status="draft" onclick="filterByStatus('draft')">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-gray-50 dark:bg-gray-800 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                </div>
                <div class="flex flex-col">
                    <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-0.5">Draft</p>
                    <p class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ $statistics['draft'] }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card bg-white dark:bg-primary-900 p-5 rounded-2xl border border-gray-100 dark:border-primary-800 shadow-sm" data-status="menunggu_ttd_teknisi" onclick="filterByStatus('menunggu_ttd_teknisi')">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-orange-50 dark:bg-orange-900/30 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                </div>
                <div class="flex flex-col">
                    <p class="text-[10px] font-bold text-orange-500 uppercase tracking-wider mb-0.5">TTD Teknisi</p>
                    <p class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ $statistics['menunggu_ttd_teknisi'] }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card bg-white dark:bg-primary-900 p-5 rounded-2xl border border-gray-100 dark:border-primary-800 shadow-sm" data-status="menunggu_ttd_pelanggan" onclick="filterByStatus('menunggu_ttd_pelanggan')">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-yellow-50 dark:bg-yellow-900/30 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div class="flex flex-col">
                    <p class="text-[10px] font-bold text-yellow-500 uppercase tracking-wider mb-0.5">TTD Pelanggan</p>
                    <p class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ $statistics['menunggu_ttd_pelanggan'] }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card bg-white dark:bg-primary-900 p-5 rounded-2xl border border-gray-100 dark:border-primary-800 shadow-sm" data-status="selesai" onclick="filterByStatus('selesai')">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-green-50 dark:bg-green-900/30 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div class="flex flex-col">
                    <p class="text-[10px] font-bold text-green-500 uppercase tracking-wider mb-0.5">Selesai</p>
                    <p class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ $statistics['selesai'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 border border-gray-100 dark:border-primary-800 shadow-sm transition-colors duration-300" style="border-radius: 1.5rem;">
        <div class="table-container overflow-x-auto w-full pb-2">
            <table id="baaTable" class="w-full text-left border-collapse min-w-[900px]">
                <thead>
                    <tr class="text-[12px] font-bold text-gray-400 dark:text-primary-500 uppercase tracking-wider">
                        <th class="py-4 px-4">Tanggal</th>
                        <th class="py-4 px-4">Nomor BA</th>
                        <th class="py-4 px-4">Nomor WO</th>
                        <th class="py-4 px-4">Pelanggan</th>
                        <th class="py-4 px-4">Teknisi</th>
                        <th class="py-4 px-4 text-center">Status</th>
                        <th class="py-4 px-4 w-44 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-[14px] text-gray-800 dark:text-gray-200">
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.tailwindcss.js"></script>
<script>
    var table;
    var currentStatus = 'all';

    $(document).ready(function () {
        if ($.fn.DataTable.isDataTable('#baaTable')) {
            $('#baaTable').DataTable().destroy();
        }

        table = $('#baaTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route("berita_acara.data") }}',
                type: 'GET',
                data: function(d) {
                    d.status = currentStatus;
                }
            },
            columns: [
                { data: 'tanggal', name: 'generated_at', className: 'py-4 px-4 whitespace-nowrap' },
                { data: 'nomor_ba', name: 'nomor_ba', className: 'py-4 px-4 font-bold text-primary-900 dark:text-white whitespace-nowrap' },
                { data: 'nomor_wo', name: 'nomor_wo', orderable: false, className: 'py-4 px-4' },
                { data: 'pelanggan', name: 'pelanggan', orderable: false, className: 'py-4 px-4' },
                { data: 'teknisi', name: 'teknisi', orderable: false, className: 'py-4 px-4' },
                { data: 'status_badge', name: 'status', orderable: false, className: 'py-4 px-4 text-center' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'py-4 px-4 text-center w-44' },
            ],
            order: [[0, 'desc']],
            pageLength: 15,
            language: {
                search: "",
                searchPlaceholder: "Cari data...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                zeroRecords: "Tidak ada data ditemukan",
                paginate: { previous: "Sebelumnya", next: "Berikutnya" },
                processing: '<div class="flex items-center justify-center gap-2 text-primary-600 dark:text-primary-400"><svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Memuat data...</div>'
            },
            layout: {
                topStart: 'search',
                topEnd: null,
                bottomStart: 'info',
                bottomEnd: 'paging'
            },
            createdRow: function(row, data, dataIndex) {
                $(row).addClass('hover:bg-gray-50/50 dark:hover:bg-primary-900/50 transition-colors');
            }
        });

        updateActiveCard('all');
    });

    function filterByStatus(status) {
        currentStatus = status;
        updateActiveCard(status);
        table.ajax.reload();
    }

    function updateActiveCard(status) {
        document.querySelectorAll('.stat-card').forEach(function(card) {
            card.classList.remove('active');
            if (card.dataset.status === status) {
                card.classList.add('active');
            }
        });
    }
</script>
@endpush
