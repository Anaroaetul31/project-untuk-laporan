@extends('layouts.app')

@section('title', 'Master Service')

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
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Master Layanan</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Kelola data layanan/service.</p>
        </div>
        
        <button type="button" onclick="openCreateModal()" class="px-4 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-md hover:bg-primary-800 dark:hover:bg-gray-100 transition-all flex items-center gap-2 text-[14px] w-fit cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
            Tambah Layanan
        </button>
    </div>

    <div id="customFilterWrapper" class="hidden flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <select id="dtFilterSort" class="w-full sm:w-auto px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[13px] font-medium cursor-pointer transition-colors">
            <option value="">Urutkan Berdasarkan...</option>
            <option value="name_asc">Nama (A-Z)</option>
            <option value="name_desc">Nama (Z-A)</option>
            <option value="price_asc">Harga (Termurah)</option>
            <option value="price_desc">Harga (Termahal)</option>
        </select>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm !overflow-visible transition-colors duration-300">
        <div class="overflow-x-auto w-full pb-2">
            <table id="serviceTable" class="w-full text-left border-collapse !border-b-0 min-w-[700px]">
                <thead>
                    <tr class="border-b border-primary-50 dark:border-primary-800 text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">
                        <th class="py-4 px-4 w-16">No</th>
                        <th class="py-4 px-4">Nama Layanan</th>
                        <th class="py-4 px-4">Harga Dasar</th>
                        <th class="py-4 px-4">PPN</th>
                        <th class="py-4 px-4">Satuan</th>
                        <th class="py-4 px-4">Colocation</th>
                        <th class="py-4 px-4 w-32 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-[14px] text-primary-700 dark:text-primary-300 divide-y divide-primary-50 dark:divide-primary-800/60">
                </tbody>
            </table>
        </div>
    </div>
</div>

<x-modal id="serviceModal" title="Tambah Layanan" maxWidth="sm:max-w-md">
    <form id="serviceForm" method="POST" action="{{ route('data-master.service.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="_method" id="formMethod" value="POST">
        
        <div>
            <label for="nama_service" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Nama Service <span class="text-red-500">*</span></label>
            <input type="text" name="nama_service" id="nama_service" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" placeholder="Contoh: Internet 50 Mbps" required>
        </div>

        <div>
            <label for="harga_dasar" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Harga Dasar (Rp) <span class="text-red-500">*</span></label>
            <input type="number" name="harga_dasar" id="harga_dasar" required min="0" step="0.01" value="0" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">
        </div>

        <div>
            <label for="satuan_id" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Satuan</label>
            <select name="satuan_id" id="satuan_id" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">
                <option value="">Pilih Satuan...</option>
                @foreach($satuans as $sat)
                    <option value="{{ $sat->id }}">{{ $sat->nama_satuan }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center mt-2">
            <input id="is_ppn" name="is_ppn" type="checkbox" value="1" class="w-5 h-5 text-accent bg-white dark:bg-primary-950 border-primary-300 dark:border-primary-600 rounded focus:ring-accent focus:ring-2 transition-all cursor-pointer">
            <label for="is_ppn" class="ml-3 text-sm font-medium text-primary-900 dark:text-primary-100 cursor-pointer">
                Harga + PPN
                <p class="text-[11px] text-primary-500 font-normal mt-0.5">Centang jika harga layanan ini ditambahkan PPN.</p>
            </label>
        </div>

        <div class="flex items-center mt-2">
            <input id="is_colocation" name="is_colocation" type="checkbox" value="1" class="w-5 h-5 text-accent bg-white dark:bg-primary-950 border-primary-300 dark:border-primary-600 rounded focus:ring-accent focus:ring-2 transition-all cursor-pointer">
            <label for="is_colocation" class="ml-3 text-sm font-medium text-primary-900 dark:text-primary-100 cursor-pointer">
                Colocation
                <p class="text-[11px] text-primary-500 font-normal mt-0.5">Centang jika ini merupakan layanan Colocation.</p>
            </label>
        </div>
    </form>

    <x-slot name="footer">
        <button type="button" onclick="closeModal('serviceModal')" class="px-4 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">Batal</button>
        <button type="submit" form="serviceForm" class="px-4 py-2.5 text-[14px] font-bold text-white bg-accent hover:bg-opacity-90 rounded-lg shadow-md transition-colors cursor-pointer w-full sm:w-auto">Simpan Data</button>
    </x-slot>
</x-modal>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.tailwindcss.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let table;
    $(document).ready(function() {
        table = $('#serviceTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('data-master.service.data') }}",
                type: 'GET'
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'py-4 px-4 font-semibold text-primary-900 dark:text-white' },
                { data: 'nama_service', name: 'nama_service' , className: 'py-4 px-4 font-bold text-primary-900 dark:text-white' },
                { data: 'harga_dasar', name: 'harga_dasar', render: $.fn.dataTable.render.number('.', ',', 0, 'Rp ') , className: 'py-4 px-4' },
                { data: 'is_ppn', name: 'is_ppn', className: 'py-4 px-4' },
                { data: 'satuan.nama_satuan', name: 'satuan.nama_satuan', className: 'py-4 px-4' },
                { data: 'is_colocation', name: 'is_colocation', className: 'py-4 px-4' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'py-4 px-4 text-center w-32' }
            ],
            responsive: true,
            language: {
                search: "", 
                searchPlaceholder: "Cari data layanan...",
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
            } else if (this.value === 'price_asc') {
                table.order([2, 'asc']).draw();
            } else if (this.value === 'price_desc') {
                table.order([2, 'desc']).draw();
            } else {
                table.order([0, 'asc']).draw();
            }
        });
    });

    const form = document.getElementById('serviceForm');

    function openCreateModal() {
        document.querySelector('#serviceModal #modal-title').innerText = 'Tambah Layanan';
        form.action = "{{ route('data-master.service.store') }}";
        document.getElementById('formMethod').value = 'POST';
        form.reset();
        
        openModal('serviceModal');
    }

    window.editService = function(id, nama_service, harga_dasar, is_ppn, satuan_id, is_colocation) {
        document.querySelector('#serviceModal #modal-title').innerText = 'Edit Layanan';
        form.action = `/data-master/service/${id}`;
        document.getElementById('formMethod').value = 'PUT';
        
        document.getElementById('nama_service').value = nama_service;
        document.getElementById('harga_dasar').value = harga_dasar;
        document.getElementById('satuan_id').value = satuan_id !== null ? satuan_id : '';
        document.getElementById('is_ppn').checked = is_ppn == 1;
        document.getElementById('is_colocation').checked = is_colocation == 1;
        
        openModal('serviceModal');
    }

    function deleteService(id) {
        Swal.fire({
            title: 'Hapus Data?',
            text: "Data service yang dihapus tidak dapat dikembalikan!",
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
                    url: `/data-master/service/${id}`,
                    type: 'DELETE',
                    data: {
                        "_token": "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        if (response.success) {
                            table.ajax.reload();
                            Toast.fire({
                                icon: 'success',
                                title: response.message
                            });
                        } else {
                            Toast.fire({
                                icon: 'error',
                                title: response.message
                            });
                        }
                    },
                    error: function(xhr) {
                        Toast.fire({
                            icon: 'error',
                            title: 'Gagal menghapus data!'
                        });
                    }
                });
            }
        });
    }
</script>
@endpush
