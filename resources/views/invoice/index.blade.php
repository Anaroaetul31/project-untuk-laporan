@extends('layouts.app')

@section('title', 'Invoice Resmi')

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
        <div class="absolute -right-10 -bottom-10 w-60 h-60 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div class="space-y-1">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 text-xs font-extrabold uppercase tracking-widest backdrop-blur-md">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Tagihan & Pembayaran Resmi
                </div>
                <h1 class="text-3xl font-black tracking-tight text-white">Invoice Resmi</h1>
                <p class="text-sm text-primary-200/90 max-w-xl">Kelola data tagihan invoice resmi, konfirmasi pembayaran, dan penerbitan kwitansi/receipt.</p>
            </div>
        </div>
    </div>

    <!-- Cards Summary -->
    <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-3 gap-5">
        <!-- Card 1: Total Invoice -->
        <div onclick="filterInvoiceStatus('')" id="card-invoice-all" class="invoice-stat-card active group p-5 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl shadow-sm hover:shadow-md hover:border-accent/40 transition-all duration-300 cursor-pointer ring-2 ring-accent">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-primary-50 dark:bg-primary-800/60 flex items-center justify-center text-primary-600 dark:text-primary-300 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs font-extrabold text-primary-400 uppercase tracking-wider">Total Invoice</p>
                    <h3 class="text-3xl font-black text-primary-900 dark:text-white tracking-tight mt-0.5">{{ $totalInvoice }}</h3>
                </div>
            </div>
        </div>

        <!-- Card 2: Belum Bayar -->
        <div onclick="filterInvoiceStatus('belum_bayar')" id="card-invoice-belum-bayar" class="invoice-stat-card group p-5 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl shadow-sm hover:shadow-md hover:border-rose-400/40 transition-all duration-300 cursor-pointer">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-rose-50 dark:bg-rose-900/30 flex items-center justify-center text-rose-600 dark:text-rose-400 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs font-extrabold text-rose-500/90 uppercase tracking-wider">Belum Bayar</p>
                    <h3 class="text-3xl font-black text-primary-900 dark:text-white tracking-tight mt-0.5">{{ $belumBayar }}</h3>
                </div>
            </div>
        </div>

        <!-- Card 3: Lunas -->
        <div onclick="filterInvoiceStatus('lunas')" id="card-invoice-lunas" class="invoice-stat-card group p-5 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl shadow-sm hover:shadow-md hover:border-emerald-400/40 transition-all duration-300 cursor-pointer">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 dark:bg-emerald-900/30 flex items-center justify-center text-emerald-600 dark:text-emerald-400 group-hover:scale-110 transition-transform">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs font-extrabold text-emerald-600/90 uppercase tracking-wider">Lunas</p>
                    <h3 class="text-3xl font-black text-primary-900 dark:text-white tracking-tight mt-0.5">{{ $lunas }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Container -->
    <div class="p-6 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl shadow-sm">
        <div class="overflow-x-auto">
            <table id="invoiceTable" class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="text-xs font-extrabold uppercase tracking-wider text-primary-400 border-b border-primary-100 dark:border-primary-800">
                        <th class="py-4 px-4 text-center w-12">No</th>
                        <th class="py-4 px-4">No. Invoice</th>
                        <th class="py-4 px-4">No. Seri Faktur Pajak</th>
                        <th class="py-4 px-4">No. Proforma</th>
                        <th class="py-4 px-4">Pelanggan Corporate</th>
                        <th class="py-4 px-4">Jatuh Tempo</th>
                        <th class="py-4 px-4">Total</th>
                        <th class="py-4 px-4 text-center">Status Pembayaran</th>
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
    let invoiceTable;
    let currentInvoiceStatusFilter = '';

    function filterInvoiceStatus(statusStr) {
        if (currentInvoiceStatusFilter === statusStr && statusStr !== '') {
            currentInvoiceStatusFilter = '';
        } else {
            currentInvoiceStatusFilter = statusStr;
        }

        $('.invoice-stat-card').removeClass('ring-2 ring-accent shadow-lg active');
        if (currentInvoiceStatusFilter === '') {
            $('#card-invoice-all').addClass('ring-2 ring-accent shadow-lg active');
        } else if (currentInvoiceStatusFilter === 'belum_bayar') {
            $('#card-invoice-belum-bayar').addClass('ring-2 ring-accent shadow-lg active');
        } else if (currentInvoiceStatusFilter === 'menunggu_konfirmasi') {
            $('#card-invoice-menunggu').addClass('ring-2 ring-accent shadow-lg active');
        } else if (currentInvoiceStatusFilter === 'lunas') {
            $('#card-invoice-lunas').addClass('ring-2 ring-accent shadow-lg active');
        }

        const newUrl = '{{ route("invoice.getData") }}' + (currentInvoiceStatusFilter ? '?status=' + encodeURIComponent(currentInvoiceStatusFilter) : '');
        invoiceTable.ajax.url(newUrl).load();
    }

    $(document).ready(function() {
        invoiceTable = $('#invoiceTable').DataTable({
            processing: true,
            serverSide: true,
            responsive: false,
            scrollX: true,
            autoWidth: false,
            ajax: '{{ route("invoice.getData") }}',
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center font-bold text-primary-400 whitespace-nowrap' },
                { data: 'nomor_invoice', name: 'nomor_invoice', className: 'whitespace-nowrap' },
                { data: 'nomor_pajak', name: 'nomor_pajak', className: 'whitespace-nowrap' },
                { data: 'nomor_proforma', name: 'nomor_proforma', className: 'whitespace-nowrap' },
                { data: 'pelanggan', name: 'pelanggan', className: 'whitespace-nowrap' },
                { data: 'tempo', name: 'tempo', searchable: false, className: 'whitespace-nowrap' },
                { data: 'total', name: 'total', searchable: false, className: 'whitespace-nowrap' },
                { data: 'status_pembayaran', name: 'status_pembayaran', orderable: false, searchable: false, className: 'text-center whitespace-nowrap' },
                { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'text-center whitespace-nowrap' },
            ],
            order: [[0, 'desc']],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                infoFiltered: "(disaring dari _MAX_ total data)",
                zeroRecords: "Tidak ada data invoice yang cocok",
                processing: "Memuat data...",
            }
        });
    });

    function quickConfirmPayment(id, nomorInvoice) {
        Swal.fire({
            title: 'Konfirmasi Pembayaran Lunas',
            html: `Apakah Anda yakin ingin mengonfirmasi pembayaran <b>LUNAS</b> untuk Invoice <b>${nomorInvoice}</b>?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Konfirmasi Lunas',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#059669',
            cancelButtonColor: '#6b7280',
            customClass: {
                popup: 'bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl p-6 shadow-2xl',
                title: 'text-primary-900 dark:text-white font-black',
                confirmButton: 'rounded-xl font-bold px-5 py-2.5 shadow-md shadow-emerald-500/20',
                cancelButton: 'rounded-xl font-bold px-5 py-2.5'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/invoice/' + id + '/confirm-payment';
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';
                form.appendChild(csrfInput);
                const statusInput = document.createElement('input');
                statusInput.type = 'hidden';
                statusInput.name = 'status_pembayaran';
                statusInput.value = 'lunas';
                form.appendChild(statusInput);
                document.body.appendChild(form);
                form.submit();
            }
        });
    }

    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Invoice Resmi?',
            text: "Data invoice beserta rincian item akan dihapus!",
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
                    url: '/invoice/' + id,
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
                            $('#invoiceTable').DataTable().ajax.reload();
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
