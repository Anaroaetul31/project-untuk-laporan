@extends('layouts.app')

@section('title', 'Data Rekening')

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


    @if($errors->any())
    <div class="bg-red-100 dark:bg-red-900 border border-red-400 dark:border-red-600 text-red-700 dark:text-red-200 px-4 py-3 rounded-xl" role="alert">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
                <li class="font-medium">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Data Rekening</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Kelola data rekening bank dan virtual account pembayaran.</p>
        </div>
        <button type="button" onclick="openCreateModal()" class="w-full sm:w-auto px-4 py-2.5 bg-accent text-white rounded-xl font-semibold shadow-md hover:bg-opacity-90 transition-all flex items-center justify-center gap-2 text-[14px]">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
            Tambah Rekening
        </button>
    </div>

    <div id="customFilterWrapper" class="hidden flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <select id="dtFilterStatus" class="w-full sm:w-auto px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[13px] font-medium cursor-pointer transition-colors">
            <option value="">Semua Status</option>
            <option value="Aktif">Aktif</option>
            <option value="Non-Aktif">Non-Aktif</option>
        </select>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm transition-colors duration-300">
        <div class="overflow-x-auto w-full pb-2">
            <table id="rekeningTable" class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="border-b border-primary-50 dark:border-primary-800 text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">
                        <th class="py-4 px-4 w-16">No</th>
                        <th class="py-4 px-4">No Rekening</th>
                        <th class="py-4 px-4">Atas Nama</th>
                        <th class="py-4 px-4">Nomor VA</th>
                        <th class="py-4 px-4">Tipe Rekening</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 px-4 text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-[14px] text-primary-700 dark:text-primary-300 divide-y divide-primary-50 dark:divide-primary-800/60">
                </tbody>
            </table>
        </div>
    </div>
</div>

<x-modal id="rekeningModal" title="Tambah Rekening" maxWidth="sm:max-w-md">
    <form id="rekeningForm" method="POST" action="{{ route('data-master.rekening.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="_method" id="formMethod" value="POST">
        
        <div>
            <label for="nomor_rekening" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">No Rekening <span class="text-red-500">*</span></label>
            <input type="text" name="nomor_rekening" id="nomor_rekening" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" placeholder="Contoh: 1234567890" required>
        </div>

        <div>
            <label for="atas_nama" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Atas Nama (A/n) <span class="text-red-500">*</span></label>
            <input type="text" name="atas_nama" id="atas_nama" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" placeholder="Contoh: PT. Fiber Trust" required>
        </div>

        <div>
            <label for="nomor_va" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Nomor VA</label>
            <input type="text" name="nomor_va" id="nomor_va" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" placeholder="Contoh: 8800012345">
        </div>

        <div>
            <label for="tipe" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Tipe Rekening <span class="text-red-500">*</span></label>
            <select name="tipe" id="tipe" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px] cursor-pointer" required>
                <option value="">-- Pilih Tipe --</option>
                <option value="Dinas">Dinas</option>
                <option value="Umum PPN">Umum PPN</option>
                <option value="Umum Non PPN">Umum Non PPN</option>
            </select>
        </div>

        <div>
            <label for="is_active" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Status Aktif <span class="text-red-500">*</span></label>
            <select name="is_active" id="is_active" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px] cursor-pointer" required>
                <option value="1">Aktif</option>
                <option value="0">Non-Aktif</option>
            </select>
        </div>
    </form>

    <x-slot name="footer">
        <button type="button" onclick="closeModal('rekeningModal')" class="px-4 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">Batal</button>
        <button type="submit" form="rekeningForm" class="px-4 py-2.5 text-[14px] font-bold text-white bg-accent hover:bg-opacity-90 rounded-lg shadow-md transition-colors cursor-pointer w-full sm:w-auto">Simpan Data</button>
    </x-slot>
</x-modal>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.tailwindcss.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let table;
    $(document).ready(function() {
        table = $('#rekeningTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route("data-master.rekening.data") }}',
                type: 'GET'
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'py-4 px-4 font-semibold text-primary-900 dark:text-white' },
                { data: 'nomor_rekening', name: 'nomor_rekening', className: 'py-4 px-4 font-mono tracking-wider' },
                { data: 'atas_nama', name: 'atas_nama', className: 'py-4 px-4' },
                { data: 'nomor_va', name: 'nomor_va', className: 'py-4 px-4 font-mono tracking-wider text-primary-900 dark:text-white' },
                { data: 'tipe', name: 'tipe', className: 'py-4 px-4' },
                { data: 'is_active', name: 'is_active', className: 'py-4 px-4 text-center' },
                { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'py-4 px-4 text-center' }
            ],
            responsive: true,
            language: {
                search: "", 
                searchPlaceholder: "Cari data rekening...",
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

        $('#dtFilterStatus').on('change', function() {
            table.column(5).search(this.value).draw();
        });
    });

    const form = document.getElementById('rekeningForm');

    function openCreateModal() {
        document.querySelector('#rekeningModal #modal-title').innerText = 'Tambah Rekening';
        form.action = "{{ route('data-master.rekening.store') }}";
        document.getElementById('formMethod').value = 'POST';
        form.reset();
        
        openModal('rekeningModal');
    }

    window.editRekening = function(id, nomor_rekening, atas_nama, nomor_va, tipe, is_active) {
        document.querySelector('#rekeningModal #modal-title').innerText = 'Edit Rekening';
        form.action = `/data-master/rekening/${id}`;
        document.getElementById('formMethod').value = 'PUT';
        
        document.getElementById('nomor_rekening').value = nomor_rekening;
        document.getElementById('atas_nama').value = atas_nama;
        document.getElementById('nomor_va').value = nomor_va;
        document.getElementById('tipe').value = tipe;
        document.getElementById('is_active').value = is_active;
        
        openModal('rekeningModal');
    }

    function deleteRekening(id) {
        Swal.fire({
            title: 'Hapus Data?',
            text: "Data rekening yang dihapus tidak dapat dikembalikan!",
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
                    url: `{{ route('data-master.rekening.index') }}/${id}`,
                    type: 'DELETE',
                    data: {
                        "_token": "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        table.ajax.reload();
                        if (typeof Toast !== 'undefined') {
                            Toast.fire({
                                icon: 'success',
                                title: response.message
                            });
                        }
                    },
                    error: function(xhr) {
                        if (typeof Toast !== 'undefined') {
                            Toast.fire({
                                icon: 'error',
                                title: 'Gagal menghapus data!'
                            });
                        }
                    }
                });
            }
        });
    }
</script>
@endsection
