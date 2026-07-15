@extends('layouts.app')

@section('title', 'Manajemen Jabatan')

@section('content')

<div class="flex flex-col gap-6">

    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Manajemen Jabatan</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Kelola daftar jabatan dan hak aksesnya.</p>
        </div>
        
        <a href="{{ route('data-master.jabatan.create') }}" class="px-4 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-md hover:bg-primary-800 dark:hover:bg-gray-100 transition-all flex items-center gap-2 text-[14px] w-fit cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
            Tambah Jabatan
        </a>
    </div>

    <div id="customFilterWrapper" class="hidden flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <select id="dtFilterSort" class="w-full sm:w-auto px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[13px] font-medium cursor-pointer transition-colors">
            <option value="">Urutkan Berdasarkan...</option>
            <option value="name_asc">Nama (A-Z)</option>
            <option value="name_desc">Nama (Z-A)</option>
        </select>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm !overflow-visible transition-colors duration-300">
        <div class="overflow-x-auto w-full pb-2">
            <table id="jabatanTable" class="w-full text-left border-collapse !border-b-0 min-w-[700px]">
                <thead>
                    <tr class="border-b border-primary-50 dark:border-primary-800 text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">
                        <th class="py-4 px-4 w-16">No</th>
                        <th class="py-4 px-4">Nama Jabatan</th>
                        <th class="py-4 px-4">Jumlah Permission</th>
                        <th class="py-4 px-4">Guard</th>
                        <th class="py-4 px-4 w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-[14px] text-primary-700 dark:text-primary-300 divide-y divide-primary-50 dark:divide-primary-800/60">
                    <!-- Data will be loaded via DataTables Server Side -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<x-modal id="modalHapusJabatan" title="Konfirmasi Hapus" maxWidth="sm:max-w-sm">
    <form id="formHapusJabatan">
        @csrf
        @method('DELETE')
        <input type="hidden" name="delete_jabatan_id" id="delete_jabatan_id">
        <div class="flex flex-col items-center text-center gap-4 text-primary-700 dark:text-primary-300 py-2">
            <div class="w-16 h-16 rounded-full bg-red-100 dark:bg-red-900/30 flex items-center justify-center shrink-0 text-red-600">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <h4 class="text-lg font-bold text-primary-900 dark:text-white">Hapus Jabatan Ini?</h4>
            <p class="text-[14px] font-medium leading-relaxed">Menghapus jabatan "<strong id="delete_jabatan_name"></strong>" mungkin akan mempengaruhi user yang memiliki jabatan ini. Lanjutkan?</p>
        </div>
    </form>
    
    <x-slot name="footer">
        <button type="button" onclick="closeModal('modalHapusJabatan')" class="px-4 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">Batal</button>
        <button type="button" onclick="document.getElementById('formHapusJabatan').dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }))" class="px-4 py-2.5 text-[14px] font-bold text-white bg-red-600 hover:bg-red-700 rounded-lg shadow-md transition-colors cursor-pointer w-full sm:w-auto">Ya, Hapus Data</button>
    </x-slot>
</x-modal>

@endsection

@push('scripts')
<script>
    let table;

    $(document).ready(function() {
        // Initialize DataTable with Server Side Processing
        table = $('#jabatanTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('data-master.jabatan.getData') }}",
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
                    data: 'name',
                    name: 'name',
                    className: 'py-4 px-4 font-bold text-primary-900 dark:text-white'
                },
                {
                    data: 'jumlah_permission',
                    name: 'jumlah_permission',
                    orderable: false,
                    searchable: false,
                    className: 'py-4 px-4'
                },
                {
                    data: 'guard_badge',
                    name: 'guard_name',
                    className: 'py-4 px-4'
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
                searchPlaceholder: "Cari jabatan...",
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

        $('#dtFilterSort').on('change', function() {
            if (this.value === 'name_asc') {
                table.order([1, 'asc']).draw();
            } else if (this.value === 'name_desc') {
                table.order([1, 'desc']).draw();
            } else {
                table.order([0, 'asc']).draw();
            }
        });

        // Form Submit - Hapus Jabatan
        $('#formHapusJabatan').on('submit', function(e) {
            e.preventDefault();
            
            let id = $('#delete_jabatan_id').val();
            
            $.ajax({
                url: "{{ url('data-master/jabatan') }}/" + id,
                type: "DELETE",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    if (response.success) {
                        closeModal('modalHapusJabatan');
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

    // Delete Jabatan
    function deleteJabatan(id, name) {
        $('#delete_jabatan_id').val(id);
        $('#delete_jabatan_name').text(name);
        openModal('modalHapusJabatan');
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
