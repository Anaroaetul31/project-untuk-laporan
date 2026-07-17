@extends('layouts.app')

@section('title', 'Barang')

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
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Data Barang</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Kelola data barang inventaris perusahaan.</p>
        </div>
        
        <button type="button" onclick="openCreateBarangModal()" class="px-4 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-md hover:bg-primary-800 dark:hover:bg-gray-100 transition-all flex items-center gap-2 text-[14px] w-fit cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
            Tambah Barang
        </button>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm !overflow-visible transition-colors duration-300">
        <div class="overflow-x-auto w-full pb-2">
            <table id="barangTable" class="w-full text-left border-collapse !border-b-0 min-w-[800px]">
                <thead>
                    <tr class="text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">
                        <th class="py-4 px-4 w-16">No</th>
                        <th class="py-4 px-4">Kode Barang</th>
                        <th class="py-4 px-4">Kategori</th>
                        <th class="py-4 px-4">Nama Barang</th>
                        <th class="py-4 px-4 w-24 text-center">Stok</th>
                        <th class="py-4 px-4 w-32 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-[14px] text-primary-700 dark:text-primary-300">
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('modals')
<x-modal id="barangModal" title="Tambah Barang" maxWidth="sm:max-w-2xl">
    <form id="barangForm" method="POST" class="space-y-4">
        @csrf
        <input type="hidden" name="_method" id="formMethod" value="POST">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="kode_barang" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Kode Barang <span class="text-red-500">*</span></label>
                <input type="text" name="kode_barang" id="kode_barang" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" placeholder="Contoh: BRG-001" required>
                <p id="error_kode_barang" class="mt-1 text-[12px] text-red-500 hidden"></p>
            </div>
            <div>
                <label for="kategori_barang_id" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Kategori <span class="text-red-500">*</span></label>
                <select name="kategori_barang_id" id="kategori_barang_id" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                    @endforeach
                </select>
                <p id="error_kategori_barang_id" class="mt-1 text-[12px] text-red-500 hidden"></p>
            </div>
            <div>
                <label for="nama_barang" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Nama Barang <span class="text-red-500">*</span></label>
                <input type="text" name="nama_barang" id="nama_barang" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" placeholder="Contoh: ONT Huawei" required>
                <p id="error_nama_barang" class="mt-1 text-[12px] text-red-500 hidden"></p>
            </div>
            <div>
                <label for="stok_sekarang" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Stok Sekarang <span class="text-red-500">*</span></label>
                <input type="number" name="stok_sekarang" id="stok_sekarang" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" placeholder="0" min="0" required>
                <p id="error_stok_sekarang" class="mt-1 text-[12px] text-red-500 hidden"></p>
            </div>
        </div>
    </form>

    <x-slot name="footer">
        <button type="button" onclick="closeModal('barangModal')" class="px-4 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">Batal</button>
        <button type="button" onclick="submitBarangForm()" id="btnSubmitBarang" class="px-4 py-2.5 text-[14px] font-bold text-white bg-accent hover:bg-opacity-90 rounded-lg shadow-md transition-colors cursor-pointer w-full sm:w-auto">Simpan Data</button>
    </x-slot>
</x-modal>
@endpush

@push('scripts')
<script>
    let table;
    $(document).ready(function() {
        table = $('#barangTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('data-master.barang.data') }}",
                type: 'GET'
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'py-4 px-4 font-semibold text-primary-900 dark:text-white' },
                { data: 'kode_barang', name: 'kode_barang', className: 'py-4 px-4 font-bold text-primary-900 dark:text-white' },
                { data: 'kategori', name: 'kategori', className: 'py-4 px-4' },
                { data: 'nama_barang', name: 'nama_barang', className: 'py-4 px-4 font-bold text-primary-900 dark:text-white' },
                { data: 'stok_sekarang', name: 'stok_sekarang', className: 'py-4 px-4 text-center font-semibold' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'py-4 px-4 text-center w-32' }
            ],
            responsive: true,
            language: {
                search: "",
                searchPlaceholder: "Cari data barang...",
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
    });

    function openCreateBarangModal() {
        document.getElementById('barangModal-title').innerText = 'Tambah Barang';
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('barangForm').removeAttribute('data-id');
        document.getElementById('barangForm').reset();
        
        ['error_kode_barang', 'error_kategori_barang_id', 'error_nama_barang', 'error_stok_sekarang'].forEach(function(id) {
            document.getElementById(id).classList.add('hidden');
            document.getElementById(id).textContent = '';
        });
        
        openModal('barangModal');
    }

    function submitBarangForm() {
        const form = document.getElementById('barangForm');
        const method = document.getElementById('formMethod').value;
        const btnSubmit = document.getElementById('btnSubmitBarang');
        
        let url = "{{ route('data-master.barang.store') }}";
        let ajaxMethod = 'POST';
        let formData = {
            _token: "{{ csrf_token() }}",
            kode_barang: document.getElementById('kode_barang').value,
            kategori_barang_id: document.getElementById('kategori_barang_id').value,
            nama_barang: document.getElementById('nama_barang').value,
            stok_sekarang: document.getElementById('stok_sekarang').value
        };
        
        if (method === 'PUT') {
            const id = form.getAttribute('data-id');
            url = `/data-master/barang/${id}`;
            formData._method = 'PUT';
        }
        
        ['error_kode_barang', 'error_kategori_barang_id', 'error_nama_barang', 'error_stok_sekarang'].forEach(function(id) {
            document.getElementById(id).classList.add('hidden');
        });
        
        btnSubmit.disabled = true;
        btnSubmit.textContent = 'Menyimpan...';
        
        $.ajax({
            url: url,
            type: ajaxMethod,
            data: formData,
            success: function(response) {
                if (response.success) {
                    closeModal('barangModal');
                    table.ajax.reload();
                    form.reset();
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        confirmButtonColor: '#10b981',
                        confirmButtonText: 'OK',
                        timer: 3000,
                        timerProgressBar: true
                    });
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    if (errors.kode_barang) {
                        document.getElementById('error_kode_barang').textContent = errors.kode_barang[0];
                        document.getElementById('error_kode_barang').classList.remove('hidden');
                    }
                    if (errors.kategori_barang_id) {
                        document.getElementById('error_kategori_barang_id').textContent = errors.kategori_barang_id[0];
                        document.getElementById('error_kategori_barang_id').classList.remove('hidden');
                    }
                    if (errors.nama_barang) {
                        document.getElementById('error_nama_barang').textContent = errors.nama_barang[0];
                        document.getElementById('error_nama_barang').classList.remove('hidden');
                    }
                    if (errors.stok_sekarang) {
                        document.getElementById('error_stok_sekarang').textContent = errors.stok_sekarang[0];
                        document.getElementById('error_stok_sekarang').classList.remove('hidden');
                    }
                } else {
                    const message = xhr.responseJSON?.message || 'Terjadi kesalahan saat menyimpan data';
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: message,
                        confirmButtonColor: '#ef4444',
                        confirmButtonText: 'OK'
                    });
                }
            },
            complete: function() {
                btnSubmit.disabled = false;
                btnSubmit.textContent = 'Simpan Data';
            }
        });
    }

    window.editBarang = function(id, kode_barang, kategori_barang_id, nama_barang, stok_sekarang) {
        document.getElementById('barangModal-title').innerText = 'Edit Barang';
        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('barangForm').setAttribute('data-id', id);
        document.getElementById('kode_barang').value = kode_barang;
        document.getElementById('kategori_barang_id').value = kategori_barang_id;
        document.getElementById('nama_barang').value = nama_barang;
        document.getElementById('stok_sekarang').value = stok_sekarang;
        
        ['error_kode_barang', 'error_kategori_barang_id', 'error_nama_barang', 'error_stok_sekarang'].forEach(function(errId) {
            document.getElementById(errId).classList.add('hidden');
            document.getElementById(errId).textContent = '';
        });
        
        openModal('barangModal');
    }

    function deleteBarang(id) {
        Swal.fire({
            title: 'Hapus Data?',
            text: "Data barang yang dihapus tidak dapat dikembalikan!",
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
                    url: `/data-master/barang/${id}`,
                    type: 'DELETE',
                    data: {
                        "_token": "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        if (response.success) {
                            table.ajax.reload();
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message,
                                confirmButtonColor: '#10b981',
                                confirmButtonText: 'OK',
                                timer: 3000,
                                timerProgressBar: true
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: response.message,
                                confirmButtonColor: '#ef4444',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Gagal menghapus data!',
                            confirmButtonColor: '#ef4444',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    }
</script>
@endpush
