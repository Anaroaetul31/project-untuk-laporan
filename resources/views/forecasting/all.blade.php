@extends('layouts.app')

@section('title', 'Forecasting')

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

    .custom-select {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;

    width: 100%;
    padding: 10px 42px 10px 14px;

    border: 1px solid #d1d5db;
    border-radius: 8px;
    background-color: #fff;
    color: #374151;
    font-size: 14px;

    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 12px center;
    background-size: 16px;

    outline: none;
}

.custom-select:focus {
    border-color: var(--color-accent);
    box-shadow: 0 0 0 1px var(--color-accent);
}

.custom-textarea{
    width:100%;
    padding:12px 14px;
    border:1px solid #d1d5db;
    border-radius:8px;
    background:#fff;
    color:#374151;
    font-size:14px;
    resize:none;
    outline:none;
}

.custom-textarea:focus{
    border-color:var(--color-accent);
    box-shadow:0 0 0 1px var(--color-accent);
}
</style>

<div class="flex flex-col gap-6">
    <!-- Dark Header Block -->
    <div class="p-8 md:p-10 relative overflow-hidden shadow-sm" style="background-color: #212130; border-radius: 1.5rem;">
        <div class="relative z-10">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-[11px] font-bold tracking-wider mb-5" style="background-color: rgba(16, 185, 129, 0.2); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3);">
                <div class="w-1.5 h-1.5 rounded-full" style="background-color: #34d399;"></div>
                MANAJEMEN FORECASTING
            </div>
            <div class="flex flex-col gap-2">
                <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">Forecasting</h1>
                <p class="text-[14px] text-gray-400 max-w-xl leading-relaxed">Kelola seluruh data Forecasting dari semua pelanggan, dari draft, pengajuan ke Finance, hingga persetujuan.</p>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="stat-card active bg-white dark:bg-primary-900 p-5 rounded-2xl border border-gray-100 dark:border-primary-800 shadow-sm" data-status="all" onclick="filterByStatus('all')">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-gray-100 dark:bg-gray-800 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                </div>
                <div class="flex flex-col">
                    <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-0.5">Total Forecasting</p>
                    <p class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ $statistics['total'] }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card bg-white dark:bg-primary-900 p-5 rounded-2xl border border-gray-100 dark:border-primary-800 shadow-sm" data-status="dibuat" onclick="filterByStatus('dibuat')">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-primary-50 dark:bg-primary-800/50 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                </div>
                <div class="flex flex-col">
                    <p class="text-[10px] font-bold text-primary-500 uppercase tracking-wider mb-0.5">Dibuat</p>
                    <p class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ $statistics['dibuat'] }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card bg-white dark:bg-primary-900 p-5 rounded-2xl border border-gray-100 dark:border-primary-800 shadow-sm" data-status="diajukan" onclick="filterByStatus('diajukan')">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-yellow-50 dark:bg-yellow-900/30 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div class="flex flex-col">
                    <p class="text-[10px] font-bold text-yellow-500 uppercase tracking-wider mb-0.5">Diajukan ke Finance</p>
                    <p class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ $statistics['diajukan'] }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card bg-white dark:bg-primary-900 p-5 rounded-2xl border border-gray-100 dark:border-primary-800 shadow-sm" data-status="disetujui" onclick="filterByStatus('disetujui')">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-emerald-50 dark:bg-emerald-900/30 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div class="flex flex-col">
                    <p class="text-[10px] font-bold text-emerald-500 uppercase tracking-wider mb-0.5">Disetujui</p>
                    <p class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ $statistics['disetujui'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm !overflow-visible transition-colors duration-300">
        <div class="overflow-x-auto w-full pb-2">
            <table id="forecastingTable" class="w-full text-left border-collapse !border-b-0 min-w-[800px]">
                <thead>
                    <tr class="border-b border-primary-50 dark:border-primary-800 text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">
                        <th class="py-4 px-4 w-16">No</th>
                        <th class="py-4 px-4">Kode Forecasting</th>
                        <th class="py-4 px-4">Nama Pelanggan</th>
                        <th class="py-4 px-4">Tanggal</th>
                        <th class="py-4 px-4">Masa Kontrak</th>
                        <th class="py-4 px-4">Layanan</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 px-4 w-32 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-[14px] text-primary-700 dark:text-primary-300 divide-y divide-primary-50 dark:divide-primary-800/60">
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.tailwindcss.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let table;
    let currentStatus = 'all';

    $(document).ready(function() {
        table = $('#forecastingTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('forecasting.getAllData') }}",
                type: 'GET',
                data: function(d) {
                    d.status = currentStatus;
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'py-4 px-4 font-semibold text-primary-900 dark:text-white' },
                { data: 'kode_forecasting', name: 'kode_forecasting', className: 'py-4 px-4 font-medium' },
                { data: 'nama_pelanggan', name: 'nama_pelanggan', className: 'py-4 px-4 font-bold text-primary-900 dark:text-white' },
                { data: 'tanggal', name: 'tanggal', className: 'py-4 px-4' },
                { data: 'masa_kontrak', name: 'masa_kontrak', className: 'py-4 px-4' },
                { data: 'layanan', name: 'layanan', className: 'py-4 px-4' },
                { data: 'status_badge', name: 'status_badge', className: 'py-4 px-4' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'py-4 px-4 text-center w-32' }
            ],
            responsive: true,
            language: {
                search: "",
                searchPlaceholder: "Cari data...",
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
                $(row).addClass('hover:bg-primary-50/50 dark:hover:bg-primary-900/50 transition-colors cursor-pointer');
                $(row).on('click', function(e) {
                    if (!$(e.target).closest('button, a').length) {
                        window.location.href = `/forecasting/detail/${data.id}`;
                    }
                });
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

    function deleteForecasting(id, kode) {
        Swal.fire({
            title: 'Hapus Forecasting?',
            html: 'Forecasting <b>' + kode + '</b> yang dihapus tidak dapat dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/forecasting/${id}`,
                    type: 'DELETE',
                    data: { _token: "{{ csrf_token() }}" },
                    success: function(response) {
                        if (response.success) {
                            table.ajax.reload(null, false);
                            Swal.fire({ icon: 'success', title: 'Berhasil', text: response.message, timer: 1500, showConfirmButton: false });
                        } else {
                            Swal.fire({ icon: 'error', title: 'Gagal', text: response.message });
                        }
                    },
                    error: function() {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: 'Terjadi kesalahan saat menghapus data.' });
                    }
                });
            }
        });
    }

    // Aksi Finance: setujui forecasting (otomatis buat Proposal Teknis) atau
    // kembalikan ke status Dibuat supaya Admin/Marketing bisa mengedit lagi.
    window.openStatusModal = function(id) {
        Swal.fire({
            title: 'Setujui atau Kembalikan?',
            html: `
            <div class="text-left">
                <label style="display:block;margin-bottom:8px;font-weight:600;">Pilih Tindakan</label>
                <select id="status" class="custom-select">
                    <option value="disetujui">Setujui (buat Proposal Teknis otomatis)</option>
                    <option value="dibuat">Kembalikan untuk Diedit</option>
                </select>
                <div id="catatanWrapper" style="display:none;margin-top:15px;">
                    <label style="display:block;margin-bottom:8px;font-weight:600;">Catatan (opsional)</label>
                    <textarea id="catatan" rows="4" class="custom-textarea" style="resize:none;padding-top:12px;" placeholder="Alasan dikembalikan..."></textarea>
                </div>
            </div>
            `,
            showCancelButton: true,
            confirmButtonText: 'Lanjut',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#16a34a',
            didOpen: () => {
                $('#status').on('change', function () {
                    $('#catatanWrapper').toggle($(this).val() === 'dibuat');
                });
            },
            preConfirm: () => {
                return {
                    status: $('#status').val(),
                    catatan: $('#catatan').val()?.trim() ?? ''
                };
            }
        }).then((result) => {
            if (!result.isConfirmed) return;

            const label = result.value.status === 'disetujui' ? 'menyetujui forecasting ini' : 'mengembalikan forecasting ini untuk diedit';

            Swal.fire({
                title: 'Konfirmasi',
                text: 'Apakah Anda yakin ingin ' + label + '?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Lanjutkan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#16a34a'
            }).then((confirm) => {
                if (!confirm.isConfirmed) return;

                $.ajax({
                    url: "{{ url('forecasting') }}/" + id + "/status",
                    type: "PATCH",
                    data: {
                        _token: "{{ csrf_token() }}",
                        status: result.value.status,
                        catatan: result.value.catatan
                    },
                    success: function(res) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: res.message,
                            timer: 1800,
                            showConfirmButton: false
                        }).then(() => {
                            if (res.redirect) {
                                window.location.href = res.redirect;
                            } else {
                                table.ajax.reload(null, false);
                            }
                        });
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal',
                            text: xhr.responseJSON?.message ?? 'Terjadi kesalahan.'
                        });
                    }
                });
            });
        });
    }
</script>
@endpush
