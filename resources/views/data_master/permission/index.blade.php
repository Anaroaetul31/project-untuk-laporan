@extends('layouts.app')

@section('title', 'Manajemen Permission')

@section('content')

<div class="flex flex-col gap-6">

    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Manajemen Permission</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Kelola daftar hak akses sistem secara spesifik.</p>
        </div>
        
        <button type="button" onclick="openModal('modalTambahPermission')" class="px-4 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-md hover:bg-primary-800 dark:hover:bg-gray-100 transition-all flex items-center gap-2 text-[14px] w-fit cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
            Tambah Permission
        </button>
    </div>

    <div id="customFilterWrapper" class="hidden flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <select id="dtFilterModul" class="w-full sm:w-auto px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[13px] font-medium cursor-pointer transition-colors">
            <option value="">Semua Modul</option>
            <option value="Manajemen User">Manajemen User</option>
            <option value="Katalog Produk">Katalog Produk</option>
            <option value="Transaksi">Transaksi</option>
        </select>
        
        <select id="dtFilterGuard" class="w-full sm:w-auto px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[13px] font-medium cursor-pointer transition-colors">
            <option value="">Semua Guard</option>
            <option value="web">web</option>
            <option value="api">api</option>
        </select>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm !overflow-visible transition-colors duration-300">
        <div class="overflow-x-auto w-full pb-2">
            <table id="permissionTable" class="w-full text-left border-collapse !border-b-0 min-w-[700px]">
                <thead>
                    <tr class="text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">
                        <th class="py-4 px-4 w-16">No</th>
                        <th class="py-4 px-4">Nama Permission</th>
                        <th class="py-4 px-4">Modul</th>
                        <th class="py-4 px-4">Guard</th>
                        <th class="py-4 px-4 w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-[14px] text-primary-700 dark:text-primary-300">
                    <!-- Data will be loaded via DataTables Server Side -->
                </tbody>
            </table>
        </div>
    </div>
</div>





@push('modals')
<x-modal id="modalTambahPermission" title="Tambah Permission Baru" maxWidth="600px">
    <form action="{{ route('data-master.permission.store') }}" method="POST">
        @csrf
        <div class="flex flex-col gap-6">
            <div>
                <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Nama Permission <span class="text-red-500">*</span></label>
                <input type="text" name="name" required value="{{ old('name') }}" placeholder="Contoh: view users"
                    class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all @error('name') border-red-500 focus:ring-red-500 @enderror">
                @error('name') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Modul</label>
                    <input type="text" name="modul" value="{{ old('modul') }}" placeholder="Contoh: Manajemen User"
                        class="w-full px-4 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all @error('modul') border-red-500 focus:ring-red-500 @enderror">
                    @error('modul') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Guard Name <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <select name="guard_name" class="w-full pl-4 pr-10 py-2.5 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all appearance-none @error('guard_name') border-red-500 focus:ring-red-500 @enderror">
                            <option value="web" {{ old('guard_name') == 'web' ? 'selected' : '' }}>web</option>
                            <option value="api" {{ old('guard_name') == 'api' ? 'selected' : '' }}>api</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <svg class="w-5 h-5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                        </div>
                    </div>
                    @error('guard_name') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="mt-8 flex items-center justify-end gap-3 pt-6 border-t border-primary-100 dark:border-primary-800">
            <button type="button" onclick="closeModal('modalTambahPermission')" class="px-5 py-2.5 text-[13px] font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-xl transition-colors cursor-pointer">
                Batal
            </button>
            <button type="submit" class="px-6 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-sm hover:bg-primary-800 dark:hover:bg-gray-100 transition-all text-[13px]">
                Simpan Permission
            </button>
        </div>
    </form>
</x-modal>
@endpush
<x-modal id="modalHapusPermission" title="Konfirmasi Hapus" maxWidth="420px">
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
</x-modal>

@endsection

@push('scripts')
<script>
    @if($errors->any() && !old('_method'))
        $(document).ready(function() {
            openModal('modalTambahPermission');
        });
    @endif

    let table;
    let modulList = [];

    $(document).ready(function() {
        // Load moduls for datalist filter
        loadModuls();

        // Initialize DataTable with Server Side Processing
        table = $('#permissionTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('data-master.permission.getData') }}",
                type: "GET"
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'name', name: 'name', className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'modul_badge', name: 'modul', className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'guard_badge', name: 'guard_name', className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'py-4 px-4 w-32 font-bold text-primary-900 dark:text-white' }
            ],
            responsive: true,
            language: {
                search: "", 
                searchPlaceholder: "Cari permission...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                processing: "Memuat data...",
                emptyTable: "No data available in table"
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

        // Form Submit - Hapus Permission
        $('#formHapusPermission').on('submit', function(e) {
            e.preventDefault();
            
            let id = $('#delete_permission_id').val();
            
            $.ajax({
                url: "{{ url('data-master/permission') }}/" + id,
                type: "DELETE",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.success) {
                        closeModal('modalHapusPermission');
                        table.ajax.reload();
                        loadModuls(); // Reload moduls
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

    // Load moduls from database for filter dropdown
    function loadModuls() {
        $.ajax({
            url: "{{ route('data-master.permission.getModuls') }}",
            type: "GET",
            success: function(response) {
                if (response.success) {
                    modulList = response.data;
                    updateFilterModul();
                }
            }
        });
    }

    // Update filter modul dropdown
    function updateFilterModul() {
        let currentValue = $('#dtFilterModul').val();
        let options = '<option value="">Semua Modul</option>';
        modulList.forEach(function(modul) {
            options += '<option value="' + modul + '">' + modul + '</option>';
        });
        $('#dtFilterModul').html(options).val(currentValue);
    }

    // Delete Permission
    function deletePermission(id, name) {
        $('#delete_permission_id').val(id);
        $('#delete_permission_name').text(name);
        openModal('modalHapusPermission');
    }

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
</script>
@endpush
