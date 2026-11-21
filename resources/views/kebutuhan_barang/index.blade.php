@extends('layouts.app')

@section('title', 'Kebutuhan Barang')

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

    #modalTambah .modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.5);
        z-index: 40;
    }
    #modalTambah .modal-content {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 50;
        width: 90%;
        max-width: 500px;
        max-height: 90vh;
        overflow-y: auto;
    }
</style>

<div class="flex flex-col gap-6">
    <div class="p-8 md:p-10 relative overflow-hidden shadow-sm" style="background-color: #212130; border-radius: 1.5rem;">
        <div class="relative z-10">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-[11px] font-bold tracking-wider mb-5" style="background-color: rgba(16, 185, 129, 0.2); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3);">
                <div class="w-1.5 h-1.5 rounded-full" style="background-color: #34d399;"></div>
                MANAJEMEN KEBUTUHAN BARANG
            </div>
            <div class="flex flex-col gap-2">
                <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">Kebutuhan Barang</h1>
                <p class="text-[14px] text-gray-400 max-w-xl leading-relaxed">Kelola kebutuhan barang untuk pelanggan corporate, pantau status alokasi stok, dan lakukan pembelian barang jika diperlukan.</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="stat-card active bg-white dark:bg-primary-900 p-5 rounded-2xl border border-gray-100 dark:border-primary-800 shadow-sm" data-status="all" onclick="filterByStatus('all')">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-gray-100 dark:bg-gray-800 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                </div>
                <div class="flex flex-col">
                    <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-0.5">Total Pelanggan</p>
                    <p class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ $statistics['total'] }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card bg-white dark:bg-primary-900 p-5 rounded-2xl border border-gray-100 dark:border-primary-800 shadow-sm" data-status="menunggu_alokasi" onclick="filterByStatus('menunggu_alokasi')">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-yellow-50 dark:bg-yellow-900/30 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div class="flex flex-col">
                    <p class="text-[10px] font-bold text-yellow-500 uppercase tracking-wider mb-0.5">Menunggu Alokasi</p>
                    <p class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ $statistics['menunggu_alokasi'] }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card bg-white dark:bg-primary-900 p-5 rounded-2xl border border-gray-100 dark:border-primary-800 shadow-sm" data-status="sudah_dialokasikan" onclick="filterByStatus('sudah_dialokasikan')">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-green-50 dark:bg-green-900/30 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div class="flex flex-col">
                    <p class="text-[10px] font-bold text-green-500 uppercase tracking-wider mb-0.5">Sudah Dialokasikan</p>
                    <p class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ $statistics['sudah_dialokasikan'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 border border-gray-100 dark:border-primary-800 shadow-sm transition-colors duration-300" style="border-radius: 1.5rem;">
        <div class="table-container overflow-x-auto w-full pb-2">
            <table id="pelangganTable" class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="text-[12px] font-bold text-gray-400 dark:text-primary-500 uppercase tracking-wider">
                        <th class="py-4 px-4 w-16">No</th>
                        <th class="py-4 px-4">Kode Pelanggan</th>
                        <th class="py-4 px-4">Nama Pelanggan</th>
                        <th class="py-4 px-4">Kontak</th>
                        <th class="py-4 px-4 text-center">Status Alokasi</th>
                        <th class="py-4 px-4 w-44 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-[14px] text-gray-800 dark:text-gray-200">
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="modalTambah" class="hidden fixed inset-0 z-50">
    <div class="modal-backdrop" onclick="closeTambahModal()"></div>
    <div class="modal-content bg-white dark:bg-primary-800 rounded-xl shadow-2xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-primary-900 dark:text-white">Tambah Data Kebutuhan Barang</h3>
            <button onclick="closeTambahModal()" class="text-primary-400 hover:text-primary-600 dark:hover:text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="formTambah">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-primary-700 dark:text-primary-300 mb-2">Pilih Pelanggan</label>
                <select id="pelanggan_id" name="pelanggan_id" class="w-full px-3 py-2 border border-primary-300 dark:border-primary-600 rounded-lg focus:ring-accent focus:border-accent dark:bg-primary-700 dark:text-white" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach($allPelanggan as $p)
                        <option value="{{ $p->id }}">{{ $p->nama_corporate }} {{ $p->kode_pelanggan_corporate ? '('.$p->kode_pelanggan_corporate.')' : '' }}</option>
                    @endforeach
                </select>
            </div>
        </form>
        <div class="flex justify-end gap-3 mt-6">
            <button onclick="closeTambahModal()" class="px-4 py-2 text-sm font-medium text-primary-700 dark:text-primary-300 bg-primary-100 dark:bg-primary-700 hover:bg-primary-200 dark:hover:bg-primary-600 rounded-lg transition-colors">Batal</button>
            <button onclick="submitTambah()" class="px-4 py-2 text-sm font-medium text-white bg-accent hover:bg-accent/90 rounded-lg transition-colors">Simpan</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let table;
    let currentStatus = 'all';

    $(document).ready(function() {
        if ($.fn.DataTable.isDataTable('#pelangganTable')) {
            $('#pelangganTable').DataTable().destroy();
        }

        table = $('#pelangganTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route("kebutuhan_barang.getPelanggan") }}',
                type: 'GET',
                data: function(d) {
                    d.status_alokasi = currentStatus;
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'py-4 px-4 font-semibold text-primary-900 dark:text-white text-center' },
                { data: 'kode', name: 'kode_pelanggan_corporate', className: 'py-4 px-4' },
                { data: 'nama', name: 'nama_corporate', className: 'py-4 px-4 font-bold text-primary-900 dark:text-white' },
                { data: 'kontak', name: 'kontak_corporate', className: 'py-4 px-4' },
                { data: 'status_alokasi', name: 'status_alokasi', className: 'py-4 px-4 text-center', orderable: false, searchable: false },
                { data: 'aksi', name: 'aksi', className: 'py-4 px-4 text-center w-44', orderable: false, searchable: false },
            ],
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
                bottomStart: 'info',
                bottomEnd: 'paging'
            },
            createdRow: function(row, data, dataIndex) {
                $(row).addClass('hover:bg-gray-50/50 dark:hover:bg-primary-900/50 transition-colors');
            },
            initComplete: function() {
                const btn = `
                <button type="button" onclick="openTambahModal()" class="px-5 py-2.5 rounded-xl font-bold shadow-md transition-all flex items-center gap-2 text-[13px] cursor-pointer whitespace-nowrap ml-auto" style="background-color: #111827; color: #ffffff;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                    Tambah Data
                </button>`;

                $('.dt-container > .grid:first-of-type').append(btn);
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

    function openTambahModal() {
        $('#modalTambah').removeClass('hidden');
        $('#formTambah')[0].reset();
    }

    function closeTambahModal() {
        $('#modalTambah').addClass('hidden');
    }

    function submitTambah() {
        const pelangganId = $('#pelanggan_id').val();
        if(!pelangganId) {
            Swal.fire({ icon: 'warning', title: 'Peringatan', text: 'Silakan pilih pelanggan.' });
            return;
        }

        $.ajax({
            url: '{{ route("kebutuhan_barang.store") }}',
            type: 'POST',
            data: $('#formTambah').serialize(),
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                    closeTambahModal();
                    table.ajax.reload();
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: response.message });
                }
            },
            error: function(xhr) {
                Swal.fire({ icon: 'error', title: 'Gagal', text: 'Terjadi kesalahan sistem.' });
            }
        });
    }

    function deleteKebutuhanBarang(id) {
        Swal.fire({
            title: 'Hapus Data Kebutuhan Barang?',
            text: 'Data yang dihapus dari tampilan dapat dikembalikan jika memenuhi syarat otomatis.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ url("kebutuhan-barang") }}/' + id,
                    type: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    success: function(response) {
                        if(response.success) {
                            Swal.fire({ icon: 'success', title: 'Berhasil', text: response.message, timer: 1500, showConfirmButton: false });
                            table.ajax.reload();
                        } else {
                            Swal.fire({ icon: 'error', title: 'Gagal', text: response.message });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: 'Terjadi kesalahan saat menghapus.' });
                    }
                });
            }
        });
    }
</script>
@endpush
