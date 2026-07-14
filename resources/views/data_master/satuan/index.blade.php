@extends('layouts.app')

@section('title', 'Manajemen Satuan')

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
    .dt-search input { 
        width: 100% !important; 
    }
    .dt-search label { 
        display: none !important; 
    }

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
        .dt-search input { 
            width: auto !important; 
        }
    }
    .dt-info { 
        padding-top: 0 !important; 
        margin-top: 0 !important; 
    }
</style>

<div class="flex flex-col gap-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Manajemen Satuan</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Kelola daftar satuan yang digunakan dalam sistem.</p>
        </div>
        
        <button onclick="openModal('modalTambahSatuan')" class="px-4 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-md hover:bg-primary-800 dark:hover:bg-gray-100 transition-all flex items-center gap-2 text-[14px] w-fit cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
            Tambah Satuan
        </button>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm !overflow-visible transition-colors duration-300">
        <div class="overflow-x-auto w-full pb-2">
            <table id="satuanTable" class="w-full text-left border-collapse !border-b-0 min-w-[700px]">
                <thead>
                    <tr class="border-b border-primary-50 dark:border-primary-800 text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">
                        <th class="py-4 px-4 w-16">No</th>
                        <th class="py-4 px-4">Nama Satuan</th>
                        <th class="py-4 px-4 text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-[14px] text-primary-700 dark:text-primary-300 divide-y divide-primary-50 dark:divide-primary-800/60">
                </tbody>
            </table>
        </div>
    </div>
</div>

<x-modal id="modalTambahSatuan" title="Tambah Satuan Baru">
    <form id="formTambahSatuan">
        @csrf
        <div class="space-y-4">
            <div>
                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Nama Satuan <span class="text-red-500">*</span></label>
                <input type="text" name="nama" id="nama" placeholder="contoh: Mbps, Unit, Port, Bulan..." class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" required>
                <p class="text-[11px] text-primary-400 mt-1.5">Masukkan nama satuan yang akan digunakan dalam sistem.</p>
            </div>
        </div>
    </form>
    
    <x-slot name="footer">
        <button type="button" onclick="closeModal('modalTambahSatuan')" class="px-4 py-2 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">Batal</button>
        <button type="button" onclick="document.getElementById('formTambahSatuan').dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }))" class="px-4 py-2 text-[14px] font-bold text-white bg-accent hover:bg-opacity-90 rounded-lg shadow-md transition-colors cursor-pointer w-full sm:w-auto">Simpan Satuan</button>
    </x-slot>
</x-modal>

<x-modal id="modalEditSatuan" title="Edit Data Satuan">
    <form id="formEditSatuan">
        @csrf
        @method('PUT')
        <input type="hidden" name="satuan_id" id="edit_satuan_id">
        <div class="space-y-4">
            <div>
                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Nama Satuan <span class="text-red-500">*</span></label>
                <input type="text" name="nama" id="edit_nama" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" required>
            </div>
        </div>
    </form>
    
    <x-slot name="footer">
        <button type="button" onclick="closeModal('modalEditSatuan')" class="px-4 py-2 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">Batal</button>
        <button type="button" onclick="document.getElementById('formEditSatuan').dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }))" class="px-4 py-2 text-[14px] font-bold text-white bg-accent hover:bg-opacity-90 rounded-lg shadow-md transition-colors cursor-pointer w-full sm:w-auto">Update Data</button>
    </x-slot>
</x-modal>

<x-modal id="modalHapusSatuan" title="Konfirmasi Hapus" maxWidth="sm:max-w-sm">
    <form id="formHapusSatuan">
        @csrf
        @method('DELETE')
        <input type="hidden" name="delete_satuan_id" id="delete_satuan_id">
        <div class="flex flex-col items-center text-center gap-4 text-primary-700 dark:text-primary-300 py-2">
            <div class="w-16 h-16 rounded-full bg-red-100 dark:bg-red-900/30 flex items-center justify-center shrink-0 text-red-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <h4 class="text-lg font-bold text-primary-900 dark:text-white">Hapus Satuan Ini?</h4>
            <p class="text-[14px] font-medium leading-relaxed">Menghapus satuan "<strong id="delete_satuan_nama"></strong>" mungkin akan mempengaruhi data yang terkait. Lanjutkan?</p>
        </div>
    </form>
    
    <x-slot name="footer">
        <button type="button" onclick="closeModal('modalHapusSatuan')" class="px-4 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">Batal</button>
        <button type="button" onclick="document.getElementById('formHapusSatuan').dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }))" class="px-4 py-2.5 text-[14px] font-bold text-white bg-red-600 hover:bg-red-700 rounded-lg shadow-md transition-colors cursor-pointer w-full sm:w-auto">Ya, Hapus Data</button>
    </x-slot>
</x-modal>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.tailwindcss.js"></script>

<script>
    let table;

    $(document).ready(function() {
        table = $('#satuanTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('data-master.satuan.getData') }}",
                type: "GET"
            },
            columns: [
                {
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false,
                    className: 'py-4 px-4 font-semibold text-primary-900 dark:text-white'
                },
                {
                    data: 'nama',
                    name: 'nama',
                    className: 'py-4 px-4 font-bold text-primary-900 dark:text-white'
                },
                {
                    data: 'aksi',
                    name: 'aksi',
                    orderable: false,
                    searchable: false,
                    className: 'py-4 px-4'
                }
            ],
            responsive: true,
            language: {
                search: "", 
                searchPlaceholder: "Cari satuan...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                processing: "Memuat data..."
            },
            layout: {
                topStart: 'search',
                topEnd: null,
                bottomStart: ['pageLength', 'info'],
                bottomEnd: 'paging'
            }
        });

        $('#formTambahSatuan').on('submit', function(e) {
            e.preventDefault();
            
            $.ajax({
                url: "{{ route('data-master.satuan.store') }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        closeModal('modalTambahSatuan');
                        $('#formTambahSatuan')[0].reset();
                        table.ajax.reload();
                        showNotification('success', response.message);
                    }
                },
                error: function(xhr) {
                    let message = xhr.responseJSON?.message || 'Terjadi kesalahan';
                    showNotification('error', message);
                }
            });
        });

        $('#formEditSatuan').on('submit', function(e) {
            e.preventDefault();
            
            let id = $('#edit_satuan_id').val();
            
            $.ajax({
                url: "{{ url('data-master/satuan') }}/" + id,
                type: "PUT",
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        closeModal('modalEditSatuan');
                        table.ajax.reload();
                        showNotification('success', response.message);
                    }
                },
                error: function(xhr) {
                    let message = xhr.responseJSON?.message || 'Terjadi kesalahan';
                    showNotification('error', message);
                }
            });
        });

        $('#formHapusSatuan').on('submit', function(e) {
            e.preventDefault();
            
            let id = $('#delete_satuan_id').val();
            
            $.ajax({
                url: "{{ url('data-master/satuan') }}/" + id,
                type: "DELETE",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.success) {
                        closeModal('modalHapusSatuan');
                        table.ajax.reload();
                        showNotification('success', response.message);
                    }
                },
                error: function(xhr) {
                    let message = xhr.responseJSON?.message || 'Terjadi kesalahan';
                    showNotification('error', message);
                }
            });
        });
    });

    function editSatuan(id) {
        $.ajax({
            url: "{{ url('data-master/satuan') }}/" + id,
            type: "GET",
            success: function(response) {
                if (response.success) {
                    let data = response.data;
                    $('#edit_satuan_id').val(data.id);
                    $('#edit_nama').val(data.nama);
                    openModal('modalEditSatuan');
                }
            },
            error: function(xhr) {
                showNotification('error', 'Satuan tidak ditemukan');
            }
        });
    }

    function deleteSatuan(id, nama) {
        $('#delete_satuan_id').val(id);
        $('#delete_satuan_nama').text(nama);
        openModal('modalHapusSatuan');
    }

    function showNotification(type, message) {
        if (type === 'success') {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: message,
                confirmButtonColor: '#10b981',
                confirmButtonText: 'OK',
                timer: 3000,
                timerProgressBar: true
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: message,
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'OK'
            });
        }
    }
</script>
@endsection
