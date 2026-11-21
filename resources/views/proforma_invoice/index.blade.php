@extends('layouts.app')

@section('title', 'Proforma Invoice')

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
    div.dt-container > div.grid:nth-of-type(2) {
        display: block !important;
        width: 100% !important;
        overflow-x: auto !important;
    }
    table.dataTable th, table.dataTable td {
        white-space: nowrap !important;
    }
</style>

<div class="space-y-6 pb-16">
    <!-- Header Page Banner -->
    <div class="relative overflow-hidden p-6 sm:p-8 bg-gradient-to-r from-primary-900 via-primary-800 to-primary-950 rounded-3xl text-white shadow-xl border border-primary-700/50">
        <div class="absolute -right-10 -bottom-10 w-60 h-60 bg-accent/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div class="space-y-1">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-accent/20 border border-accent/30 text-accent text-xs font-extrabold uppercase tracking-widest backdrop-blur-md">
                    <span class="w-2 h-2 rounded-full bg-accent animate-pulse"></span>
                    Sistem Faktur & Billing
                </div>
                <h1 class="text-3xl font-black tracking-tight text-white">Proforma Invoice</h1>
                <p class="text-sm text-primary-200/90 max-w-xl">Kelola data dan status penerbitan proforma invoice untuk penawaran layanan pelanggan corporate.</p>
            </div>

            <a href="{{ route('proforma-invoice.create') }}" 
               class="inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-2xl bg-accent text-white font-extrabold text-sm hover:bg-accent/90 transition-all transform hover:-translate-y-0.5 shadow-lg shadow-accent/30 shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                Buat Proforma Baru
            </a>
        </div>
    </div>

    <!-- Cards Summary -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Card 1: Total -->
        <div onclick="filterProformaStatus('')" id="card-proforma-all" class="proforma-stat-card active group p-5 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl shadow-sm hover:shadow-md hover:border-accent/40 transition-all duration-300 cursor-pointer ring-2 ring-accent">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-primary-50 dark:bg-primary-800/60 flex items-center justify-center text-primary-600 dark:text-primary-300 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m-6 4h6m-6 4h6M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <p class="text-xs font-extrabold text-primary-400 uppercase tracking-wider">Total Proforma</p>
                    <h3 class="text-3xl font-black text-primary-900 dark:text-white tracking-tight mt-0.5">{{ $totalProforma }}</h3>
                </div>
            </div>
        </div>

        <!-- Card 2: Draft -->
        <div onclick="filterProformaStatus('draft')" id="card-proforma-draft" class="proforma-stat-card group p-5 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl shadow-sm hover:shadow-md hover:border-amber-400/40 transition-all duration-300 cursor-pointer">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-amber-50 dark:bg-amber-900/30 flex items-center justify-center text-amber-600 dark:text-amber-400 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </div>
                <div>
                    <p class="text-xs font-extrabold text-amber-500/90 uppercase tracking-wider">Draft</p>
                    <h3 class="text-3xl font-black text-primary-900 dark:text-white tracking-tight mt-0.5">{{ $draftProforma }}</h3>
                </div>
            </div>
        </div>

        <!-- Card 3: Dikirim -->
        <div onclick="filterProformaStatus('dikirim')" id="card-proforma-dikirim" class="proforma-stat-card group p-5 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl shadow-sm hover:shadow-md hover:border-blue-400/40 transition-all duration-300 cursor-pointer">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center text-blue-600 dark:text-blue-400 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                </div>
                <div>
                    <p class="text-xs font-extrabold text-blue-600/90 uppercase tracking-wider">Dikirim</p>
                    <h3 class="text-3xl font-black text-primary-900 dark:text-white tracking-tight mt-0.5">{{ $dikirimProforma }}</h3>
                </div>
            </div>
        </div>

        <!-- Card 4: Selesai -->
        <div onclick="filterProformaStatus('selesai')" id="card-proforma-selesai" class="proforma-stat-card group p-5 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl shadow-sm hover:shadow-md hover:border-emerald-400/40 transition-all duration-300 cursor-pointer">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 dark:bg-emerald-900/30 flex items-center justify-center text-emerald-600 dark:text-emerald-400 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs font-extrabold text-emerald-600/90 uppercase tracking-wider">Selesai</p>
                    <h3 class="text-3xl font-black text-primary-900 dark:text-white tracking-tight mt-0.5">{{ $selesaiProforma }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Container -->
    <div class="p-6 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl shadow-sm">
        <div class="overflow-x-auto">
            <table id="proformaTable" class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="text-xs font-extrabold uppercase tracking-wider text-primary-400 border-b border-primary-100 dark:border-primary-800">
                        <th class="py-4 px-4 text-center w-12">No</th>
                        <th class="py-4 px-4">No. Proforma</th>
                        <th class="py-4 px-4">Pelanggan Corporate</th>
                        <th class="py-4 px-4">Tanggal</th>
                        <th class="py-4 px-4">Jatuh Tempo</th>
                        <th class="py-4 px-4">Total</th>
                        <th class="py-4 px-4 text-center">Status</th>
                        <th class="py-4 px-4 text-center w-36">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.tailwindcss.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let proformaTable;
    let currentProformaStatusFilter = '';

    function filterProformaStatus(statusStr) {
        if (currentProformaStatusFilter === statusStr && statusStr !== '') {
            currentProformaStatusFilter = '';
        } else {
            currentProformaStatusFilter = statusStr;
        }

        $('.proforma-stat-card').removeClass('ring-2 ring-accent shadow-lg active');
        if (currentProformaStatusFilter === '') {
            $('#card-proforma-all').addClass('ring-2 ring-accent shadow-lg active');
        } else if (currentProformaStatusFilter === 'draft') {
            $('#card-proforma-draft').addClass('ring-2 ring-accent shadow-lg active');
        } else if (currentProformaStatusFilter === 'dikirim') {
            $('#card-proforma-dikirim').addClass('ring-2 ring-accent shadow-lg active');
        } else if (currentProformaStatusFilter === 'selesai') {
            $('#card-proforma-selesai').addClass('ring-2 ring-accent shadow-lg active');
        }

        const newUrl = '{{ route("proforma-invoice.getData") }}' + (currentProformaStatusFilter ? '?status=' + encodeURIComponent(currentProformaStatusFilter) : '');
        proformaTable.ajax.url(newUrl).load();
    }

    $(document).ready(function() {
        proformaTable = $('#proformaTable').DataTable({
            processing: true,
            serverSide: true,
            responsive: false,
            scrollX: true,
            autoWidth: false,
            ajax: '{{ route("proforma-invoice.getData") }}',
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center font-bold text-primary-400 whitespace-nowrap' },
                { data: 'nomor_proforma', name: 'nomor_proforma', className: 'whitespace-nowrap' },
                { data: 'pelanggan', name: 'pelanggan', className: 'whitespace-nowrap' },
                { data: 'tgl', name: 'tgl', searchable: false, className: 'whitespace-nowrap' },
                { data: 'tempo', name: 'tempo', searchable: false, className: 'whitespace-nowrap' },
                { data: 'total', name: 'total', searchable: false, className: 'whitespace-nowrap' },
                { data: 'status', name: 'status', orderable: false, searchable: false, className: 'text-center whitespace-nowrap' },
                { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'text-center whitespace-nowrap' },
            ],
            order: [[0, 'desc']],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                infoFiltered: "(disaring dari _MAX_ total data)",
                zeroRecords: "Tidak ada data proforma yang cocok",
                processing: "Memuat data...",
            }
        });
    });

    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Proforma Invoice?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl p-6 shadow-2xl',
                title: 'text-primary-900 dark:text-white font-black',
                confirmButton: 'rounded-xl font-bold px-5 py-2.5 shadow-md shadow-rose-500/20',
                cancelButton: 'rounded-xl font-bold px-5 py-2.5'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/proforma-invoice/' + id,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: response.message,
                                icon: 'success',
                                confirmButtonColor: '#10b981',
                                customClass: {
                                    popup: 'bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl p-6',
                                    title: 'text-primary-900 dark:text-white font-black',
                                    confirmButton: 'rounded-xl font-bold px-5 py-2.5'
                                }
                            });
                            $('#proformaTable').DataTable().ajax.reload();
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            title: 'Gagal!',
                            text: xhr.responseJSON ? xhr.responseJSON.message : 'Terjadi kesalahan.',
                            icon: 'error',
                            confirmButtonColor: '#ef4444'
                        });
                    }
                });
            }
        });
    }
</script>
@endsection
