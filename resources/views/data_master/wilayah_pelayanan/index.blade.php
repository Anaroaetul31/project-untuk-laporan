@extends('layouts.app')

@section('title', 'Wilayah Pelayanan')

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
        div.dt-container > div.grid:first-of-type > div#customFilterWrapper {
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
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Wilayah Pelayanan</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Kelola data wilayah pelayanan.</p>
        </div>
        
        <button onclick="syncWilayahData()" class="px-4 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-md hover:bg-primary-800 dark:hover:bg-gray-100 transition-all flex items-center gap-2 text-[14px] w-fit cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
            Sinkron Data
        </button>
    </div>

    <div id="customFilterWrapper" class="hidden flex-col sm:flex-row gap-3 w-full sm:w-auto">
        {{-- <select id="dtFilterModul" class="w-full sm:w-auto px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[13px] font-medium cursor-pointer transition-colors">
            <option value="">Semua Modul</option>
            <option value="Manajemen User">Manajemen User</option>
            <option value="Katalog Produk">Katalog Produk</option>
            <option value="Transaksi">Transaksi</option>
        </select> --}}
        
        {{-- <select id="dtFilterGuard" class="w-full sm:w-auto px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[13px] font-medium cursor-pointer transition-colors">
            <option value="">Semua Guard</option>
            <option value="web">web</option>
            <option value="api">api</option>
        </select> --}}
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm !overflow-visible transition-colors duration-300">
        <div class="overflow-x-auto w-full pb-2">
            <table id="wilayahPelayananTable" class="w-full text-left border-collapse !border-b-0 min-w-[700px]">
                <thead>
                    <tr class="border-b border-primary-50 dark:border-primary-800 text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">
                        <th class="py-4 px-4 w-16">No</th>
                        <th class="py-4 px-4">Provinsi Code</th>
                        <th class="py-4 px-4">Provinsi Nama</th>
                        <th class="py-4 px-4">Kota/Kab Code</th>
                        <th class="py-4 px-4">Kota/Kab Nama</th>
                        <th class="py-4 px-4">Server Radius</th>
                        <th class="py-4 px-4">Kota/Kab Alamat</th>
                        {{-- <th class="py-4 px-4 text-center w-32">Aksi</th> --}}
                    </tr>
                </thead>
                <tbody class="text-[14px] text-primary-700 dark:text-primary-300 divide-y divide-primary-50 dark:divide-primary-800/60">
                    <!-- Data will be loaded via DataTables Server Side -->
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- <x-modal id="modalTambahPermission" title="Tambah Permission Baru">
    <form id="formTambahPermission">
        @csrf
        <div class="space-y-4">
            <div>
                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Nama Permission</label>
                <input type="text" name="name" id="name" placeholder="contoh: create-user, edit-product..." class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" required>
                <p class="text-[11px] text-primary-400 mt-1.5">Gunakan format lowercase dengan pemisah strip (-).</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Modul (Opsional)</label>
                    <select id="modul_select" onchange="toggleModulInput()" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px]">
                        <option value="">-- Pilih Modul --</option>
                        <option value="__manual__">📝 Lainnya (Ketik Manual)</option>
                    </select>
                    <input type="text" name="modul" id="modul_input" placeholder="Ketik nama modul baru..." class="hidden w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px] mt-2">
                    <input type="hidden" name="modul" id="modul">
                </div>
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Guard Name</label>
                    <select name="guard_name" id="guard_name" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px]" required>
                        <option value="web" selected>web</option>
                        <option value="api">api</option>
                    </select>
                </div>
            </div>
        </div>
    </form>
    
    <x-slot name="footer">
        <button type="button" onclick="closeModal('modalTambahPermission')" class="px-4 py-2 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">Batal</button>
        <button type="button" onclick="document.getElementById('formTambahPermission').dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }))" class="px-4 py-2 text-[14px] font-bold text-white bg-accent hover:bg-opacity-90 rounded-lg shadow-md transition-colors cursor-pointer w-full sm:w-auto">Simpan Permission</button>
    </x-slot>
</x-modal> --}}

{{-- <x-modal id="modalEditPermission" title="Edit Data Permission">
    <form id="formEditPermission">
        @csrf
        @method('PUT')
        <input type="hidden" name="permission_id" id="edit_permission_id">
        <div class="space-y-4">
            <div>
                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Nama Permission</label>
                <input type="text" name="name" id="edit_name" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" required>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Modul (Opsional)</label>
                    <select id="edit_modul_select" onchange="toggleEditModulInput()" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px]">
                        <option value="">-- Pilih Modul --</option>
                        <option value="__manual__">📝 Lainnya (Ketik Manual)</option>
                    </select>
                    <input type="text" id="edit_modul_input" placeholder="Ketik nama modul baru..." class="hidden w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px] mt-2">
                    <input type="hidden" name="modul" id="edit_modul">
                </div>
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Guard Name</label>
                    <select name="guard_name" id="edit_guard_name" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px]" required>
                        <option value="web">web</option>
                        <option value="api">api</option>
                    </select>
                </div>
            </div>
        </div>
    </form>
    
    <x-slot name="footer">
        <button type="button" onclick="closeModal('modalEditPermission')" class="px-4 py-2 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">Batal</button>
        <button type="button" onclick="document.getElementById('formEditPermission').dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }))" class="px-4 py-2 text-[14px] font-bold text-white bg-accent hover:bg-opacity-90 rounded-lg shadow-md transition-colors cursor-pointer w-full sm:w-auto">Update Data</button>
    </x-slot>
</x-modal> --}}

{{-- <x-modal id="modalHapusPermission" title="Konfirmasi Hapus" maxWidth="sm:max-w-sm">
    <form id="formHapusPermission">
        @csrf
        @method('DELETE')
        <input type="hidden" name="delete_permission_id" id="delete_permission_id">
        <div class="flex flex-col items-center text-center gap-4 text-primary-700 dark:text-primary-300 py-2">
            <div class="w-16 h-16 rounded-full bg-red-100 dark:bg-red-900/30 flex items-center justify-center shrink-0 text-red-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <h4 class="text-lg font-bold text-primary-900 dark:text-white">Hapus Permission Ini?</h4>
            <p class="text-[14px] font-medium leading-relaxed">Menghapus permission "<strong id="delete_permission_name"></strong>" mungkin akan mencabut akses bagi role yang terkait. Lanjutkan?</p>
        </div>
    </form>
    
    <x-slot name="footer">
        <button type="button" onclick="closeModal('modalHapusPermission')" class="px-4 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">Batal</button>
        <button type="button" onclick="document.getElementById('formHapusPermission').dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }))" class="px-4 py-2.5 text-[14px] font-bold text-white bg-red-600 hover:bg-red-700 rounded-lg shadow-md transition-colors cursor-pointer w-full sm:w-auto">Ya, Hapus Data</button>
    </x-slot>
</x-modal> --}}

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.tailwindcss.js"></script>

<script>
    let table;
    let modulList = [];

    $(document).ready(function() {
        // Load moduls for datalist
        // loadModuls();

        // Initialize DataTable with Server Side Processing
        table = $('#wilayahPelayananTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('data-master.wilayah_pelayanan.getData') }}",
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
                    data: 'provinsi_code',
                    name: 'provinsi_code',
                    className: 'py-4 px-4 font-bold text-primary-900 dark:text-white'
                },
                {
                    data: 'provinsi_nama',
                    name: 'provinsi_nama',
                    className: 'py-4 px-4'
                },
                {
                    data: 'kota_kab_code',
                    name: 'kota_kab_code',
                    className: 'py-4 px-4'
                },
                {
                    data: 'kota_kab_nama',
                    name: 'kota_kab_nama',
                    className: 'py-4 px-4'
                },
                {
                    data: 'server_radius',
                    name: 'server_radius',
                    className: 'py-4 px-4'
                },
                {
                    data: 'kota_kab_alamat',
                    name: 'kota_kab_alamat',
                    className: 'py-4 px-4'
                },
                // {
                //     data: 'aksi',
                //     name: 'aksi',
                //     orderable: false,
                //     searchable: false,
                //     className: 'py-4 px-4'
                // }
            ],
            responsive: true,
            language: {
                search: "", 
                searchPlaceholder: "Cari wilayah pelayanan...",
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

        $('#customFilterWrapper')
            .removeClass('hidden')
            .css('display', 'flex')
            .appendTo('div.dt-container > div.grid:first-of-type');

        $('#dtFilterModul').on('change', function() {
            table.column(2).search(this.value).draw();
        });
        
        $('#dtFilterGuard').on('change', function() {
            table.column(3).search(this.value).draw();
        });

        // Form Submit - Tambah Permission
        // $('#formTambahPermission').on('submit', function(e) {
        //     e.preventDefault();
            
        //     // Update hidden modul field based on select or input
        //     updateModulValue();
            
        //     $.ajax({
        //         url: "{{ route('data-master.permission.store') }}",
        //         type: "POST",
        //         data: $(this).serialize(),
        //         success: function(response) {
        //             if (response.success) {
        //                 closeModal('modalTambahPermission');
        //                 $('#formTambahPermission')[0].reset();
        //                 $('#modul_select').val('');
        //                 $('#modul_input').addClass('hidden').val('');
        //                 table.ajax.reload();
        //                 loadModuls(); // Reload moduls
        //                 showNotification('success', response.message);
        //             }
        //         },
        //         error: function(xhr) {
        //             let message = xhr.responseJSON?.message || 'Terjadi kesalahan';
        //             showNotification('error', message);
        //         }
        //     });
        // });

        // Form Submit - Edit Permission
        // $('#formEditPermission').on('submit', function(e) {
        //     e.preventDefault();
            
        //     // Update hidden modul field based on select or input
        //     updateEditModulValue();
            
        //     let id = $('#edit_permission_id').val();
            
        //     $.ajax({
        //         url: "{{ url('data-master/permission') }}/" + id,
        //         type: "PUT",
        //         data: $(this).serialize(),
        //         success: function(response) {
        //             if (response.success) {
        //                 closeModal('modalEditPermission');
        //                 table.ajax.reload();
        //                 loadModuls(); // Reload moduls
        //                 showNotification('success', response.message);
        //             }
        //         },
        //         error: function(xhr) {
        //             let message = xhr.responseJSON?.message || 'Terjadi kesalahan';
        //             showNotification('error', message);
        //         }
        //     });
        // });

        // Form Submit - Hapus Permission
        // $('#formHapusPermission').on('submit', function(e) {
        //     e.preventDefault();
            
        //     let id = $('#delete_permission_id').val();
            
        //     $.ajax({
        //         url: "{{ url('data-master/permission') }}/" + id,
        //         type: "DELETE",
        //         data: {
        //             _token: "{{ csrf_token() }}"
        //         },
        //         success: function(response) {
        //             if (response.success) {
        //                 closeModal('modalHapusPermission');
        //                 table.ajax.reload();
        //                 loadModuls(); // Reload moduls
        //                 showNotification('success', response.message);
        //             }
        //         },
        //         error: function(xhr) {
        //             let message = xhr.responseJSON?.message || 'Terjadi kesalahan';
        //             showNotification('error', message);
        //         }
        //     });
        // });
    });

    // Load moduls from database
    // function loadModuls() {
    //     $.ajax({
    //         url: "{{ route('data-master.permission.getModuls') }}",
    //         type: "GET",
    //         success: function(response) {
    //             if (response.success) {
    //                 modulList = response.data;
    //                 updateModulSelect();
    //                 updateFilterModul();
    //             }
    //         }
    //     });
    // }

    // Update select options for modul
    // function updateModulSelect() {
    //     let options = '<option value="">-- Pilih Modul --</option>';
    //     modulList.forEach(function(modul) {
    //         options += '<option value="' + modul + '">' + modul + '</option>';
    //     });
    //     options += '<option value="__manual__">📝 Lainnya (Ketik Manual)</option>';
        
    //     $('#modul_select').html(options);
    //     $('#edit_modul_select').html(options);
    // }

    // Toggle modul input for add form
    // function toggleModulInput() {
    //     let selectedValue = $('#modul_select').val();
    //     if (selectedValue === '__manual__') {
    //         $('#modul_input').removeClass('hidden');
    //         $('#modul_input').focus();
    //     } else {
    //         $('#modul_input').addClass('hidden').val('');
    //     }
    // }

    // Toggle modul input for edit form
    // function toggleEditModulInput() {
    //     let selectedValue = $('#edit_modul_select').val();
    //     if (selectedValue === '__manual__') {
    //         $('#edit_modul_input').removeClass('hidden');
    //         $('#edit_modul_input').focus();
    //     } else {
    //         $('#edit_modul_input').addClass('hidden').val('');
    //     }
    // }

    // Update hidden modul value before submit (add form)
    // function updateModulValue() {
    //     let selectValue = $('#modul_select').val();
    //     if (selectValue === '__manual__') {
    //         $('#modul').val($('#modul_input').val());
    //     } else {
    //         $('#modul').val(selectValue);
    //     }
    // }

    // Update hidden modul value before submit (edit form)
    // function updateEditModulValue() {
    //     let selectValue = $('#edit_modul_select').val();
    //     if (selectValue === '__manual__') {
    //         $('#edit_modul').val($('#edit_modul_input').val());
    //     } else {
    //         $('#edit_modul').val(selectValue);
    //     }
    // }

    // Update filter modul dropdown
    // function updateFilterModul() {
    //     let currentValue = $('#dtFilterModul').val();
    //     let options = '<option value="">Semua Modul</option>';
    //     modulList.forEach(function(modul) {
    //         options += '<option value="' + modul + '">' + modul + '</option>';
    //     });
    //     $('#dtFilterModul').html(options).val(currentValue);
    // }

    // Edit Permission
    // function editPermission(id) {
    //     $.ajax({
    //         url: "{{ url('data-master/permission') }}/" + id,
    //         type: "GET",
    //         success: function(response) {
    //             if (response.success) {
    //                 let data = response.data;
    //                 $('#edit_permission_id').val(data.id);
    //                 $('#edit_name').val(data.name);
    //                 $('#edit_guard_name').val(data.guard_name);
                    
    //                 // Handle modul value
    //                 let modulValue = data.modul || '';
    //                 if (modulValue && modulList.includes(modulValue)) {
    //                     // Modul exists in list, select it
    //                     $('#edit_modul_select').val(modulValue);
    //                     $('#edit_modul_input').addClass('hidden').val('');
    //                 } else if (modulValue) {
    //                     // Custom modul, use manual input
    //                     $('#edit_modul_select').val('__manual__');
    //                     $('#edit_modul_input').removeClass('hidden').val(modulValue);
    //                 } else {
    //                     // No modul
    //                     $('#edit_modul_select').val('');
    //                     $('#edit_modul_input').addClass('hidden').val('');
    //                 }
                    
    //                 openModal('modalEditPermission');
    //             }
    //         },
    //         error: function(xhr) {
    //             showNotification('error', 'Permission tidak ditemukan');
    //         }
    //     });
    // }

    // Delete Permission
    // function deletePermission(id, name) {
    //     $('#delete_permission_id').val(id);
    //     $('#delete_permission_name').text(name);
    //     openModal('modalHapusPermission');
    // }

    // Show notification with Sweet Alert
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

    // Sync Wilayah Data from External API
    function syncWilayahData() {
        // Show loading alert
        Swal.fire({
            title: 'Sedang Mensinkronkan Data',
            html: 'Mohon tunggu, sedang mengambil data dari server eksternal...',
            allowOutsideClick: false,
            allowEscapeKey: false,
            allowEnterKey: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Make AJAX request to sync endpoint
        $.ajax({
            url: "{{ route('data-master.wilayah_pelayanan.sync') }}",
            type: "POST",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {},
            success: function(response) {
                Swal.close();
                if (response.success) {
                    table.ajax.reload();
                    showNotification('success', response.message);
                } else {
                    showNotification('error', response.message || 'Gagal mensinkronkan data');
                }
            },
            error: function(xhr) {
                Swal.close();
                let message = xhr.responseJSON?.message || 'Terjadi kesalahan saat mensinkronkan data';
                showNotification('error', message);
            }
        });
    }
</script>
@endsection