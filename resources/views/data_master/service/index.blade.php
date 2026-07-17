@extends('layouts.app')

@section('title', 'Master Service')

@section('content')
<div class="flex flex-col gap-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Master Service</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Kelola data layanan dan harga.</p>
        </div>
        
        <button type="button" onclick="openCreateModal()" class="px-4 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-md hover:bg-primary-800 dark:hover:bg-gray-100 transition-all flex items-center gap-2 text-[14px] w-fit cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
            Tambah Service
        </button>
    </div>

    <div id="customFilterWrapper" class="hidden flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <select id="dtFilterSatuan" class="w-full sm:w-auto px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[13px] font-medium cursor-pointer transition-colors">
            <option value="">Semua Satuan</option>
            @foreach($satuans as $satuan)
                <option value="{{ $satuan->nama_satuan }}">{{ $satuan->nama_satuan }}</option>
            @endforeach
        </select>
        
        <select id="dtFilterPPN" class="w-full sm:w-auto px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[13px] font-medium cursor-pointer transition-colors">
            <option value="">Semua PPN</option>
            <option value="1">Ya</option>
            <option value="0">Tidak</option>
        </select>

        <select id="dtFilterColocation" class="w-full sm:w-auto px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[13px] font-medium cursor-pointer transition-colors">
            <option value="">Semua Colocation</option>
            <option value="1">Ya</option>
            <option value="0">Tidak</option>
        </select>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm !overflow-visible transition-colors duration-300">
        <div class="overflow-x-auto w-full pb-2">
            <table id="serviceTable" class="w-full text-left border-collapse !border-b-0 min-w-[700px]">
                <thead>
                    <tr class="text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">
                        <th class="py-4 px-4 w-16">No</th>
                        <th class="py-4 px-4">Nama Layanan</th>
                        <th class="py-4 px-4">Harga Dasar</th>
                        <th class="py-4 px-4">PPN</th>
                        <th class="py-4 px-4">Satuan</th>
                        <th class="py-4 px-4">Colocation</th>
                        <th class="py-4 px-4 w-32">Aksi</th>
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
<x-modal id="modalTambahService" title="Tambah Service Baru" maxWidth="sm:max-w-2xl">
    <form id="serviceForm" method="POST" class="space-y-4">
        @csrf
        <input type="hidden" name="_method" id="formMethod" value="POST">
        <input type="hidden" id="serviceId" value="">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="col-span-1 md:col-span-2">
                <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Nama Service <span class="text-red-500">*</span></label>
                <input type="text" name="nama_service" id="nama_service" required placeholder="Contoh: Internet 50 Mbps"
                    class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                <p id="error_nama_service" class="mt-1 text-[12px] text-red-500 hidden"></p>
            </div>

            <div>
                <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Harga Dasar (Rp) <span class="text-red-500">*</span></label>
                <input type="number" name="harga_dasar" id="harga_dasar" required min="0" step="0.01" value="0"
                    class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                <p id="error_harga_dasar" class="mt-1 text-[12px] text-red-500 hidden"></p>
            </div>

            <div>
                <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Satuan</label>
                <select name="satuan_id" id="satuan_id" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                    <option value="">Pilih Satuan...</option>
                    @foreach($satuans as $sat)
                        <option value="{{ $sat->id }}">{{ $sat->nama_satuan }}</option>
                    @endforeach
                </select>
                <p id="error_satuan_id" class="mt-1 text-[12px] text-red-500 hidden"></p>
            </div>

            <div class="flex items-center mt-2">
                <input id="is_ppn" name="is_ppn" type="checkbox" value="1"
                    class="w-5 h-5 text-accent bg-white dark:bg-primary-950 border-primary-300 dark:border-primary-600 rounded focus:ring-accent focus:ring-2 transition-all cursor-pointer">
                <label for="is_ppn" class="ml-3 text-sm font-medium text-primary-900 dark:text-primary-100 cursor-pointer">
                    Harga + PPN
                    <p class="text-xs text-primary-500 font-normal mt-0.5">Centang jika harga layanan ini akan ditambahkan PPN.</p>
                </label>
            </div>

            <div class="flex items-center mt-2">
                <input id="is_colocation" name="is_colocation" type="checkbox" value="1"
                    class="w-5 h-5 text-accent bg-white dark:bg-primary-950 border-primary-300 dark:border-primary-600 rounded focus:ring-accent focus:ring-2 transition-all cursor-pointer">
                <label for="is_colocation" class="ml-3 text-sm font-medium text-primary-900 dark:text-primary-100 cursor-pointer">
                    Colocation
                    <p class="text-xs text-primary-500 font-normal mt-0.5">Centang jika ini merupakan layanan Colocation.</p>
                </label>
            </div>
        </div>
    </form>

    <x-slot name="footer">
        <button type="button" onclick="closeModal('modalTambahService')" class="px-4 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">Batal</button>
        <button type="button" onclick="submitServiceForm()" id="btnSubmitService" class="px-4 py-2.5 text-[14px] font-bold text-white bg-accent hover:bg-opacity-90 rounded-lg shadow-md transition-colors cursor-pointer w-full sm:w-auto">Simpan Service</button>
    </x-slot>
</x-modal>
@endpush


@push('scripts')
<script>
    $(document).ready(function() {
        $('#serviceTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('data-master.service.data') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'nama_service', name: 'nama_service' , className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'harga_dasar', name: 'harga_dasar', render: $.fn.dataTable.render.number('.', ',', 0, 'Rp ') , className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'is_ppn', name: 'is_ppn', className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'satuan.nama_satuan', name: 'satuan.nama_satuan', className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'is_colocation', name: 'is_colocation', className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' }
            ],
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

        $('#dtFilterSatuan').on('change', function() {
            $('#serviceTable').DataTable().column(4).search(this.value).draw();
        });
        
        $('#dtFilterPPN').on('change', function() {
            $('#serviceTable').DataTable().column(3).search(this.value).draw();
        });

        $('#dtFilterColocation').on('change', function() {
            $('#serviceTable').DataTable().column(5).search(this.value).draw();
        });
    });

    let table;

    function openCreateModal() {
        document.getElementById('modalTambahService-title').innerText = 'Tambah Service Baru';
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('serviceId').value = '';
        document.getElementById('serviceForm').reset();
        
        document.getElementById('error_nama_service').classList.add('hidden');
        document.getElementById('error_harga_dasar').classList.add('hidden');
        document.getElementById('error_satuan_id').classList.add('hidden');
        
        openModal('modalTambahService');
    }

    function submitServiceForm() {
        const form = document.getElementById('serviceForm');
        const method = document.getElementById('formMethod').value;
        const serviceId = document.getElementById('serviceId').value;
        const btnSubmit = document.getElementById('btnSubmitService');
        
        const formData = {
            _token: "{{ csrf_token() }}",
            nama_service: document.getElementById('nama_service').value,
            harga_dasar: document.getElementById('harga_dasar').value,
            satuan_id: document.getElementById('satuan_id').value || null,
            is_ppn: document.getElementById('is_ppn').checked ? '1' : '0',
            is_colocation: document.getElementById('is_colocation').checked ? '1' : '0'
        };
        
        let url = "{{ route('data-master.service.store') }}";
        let ajaxMethod = 'POST';
        
        if (method === 'PUT') {
            url = `/data-master/service/${serviceId}`;
            formData._method = 'PUT';
        }
        
        document.getElementById('error_nama_service').classList.add('hidden');
        document.getElementById('error_harga_dasar').classList.add('hidden');
        document.getElementById('error_satuan_id').classList.add('hidden');
        
        btnSubmit.disabled = true;
        btnSubmit.textContent = 'Menyimpan...';
        
        $.ajax({
            url: url,
            type: ajaxMethod,
            data: formData,
            success: function(response) {
                if (response.success) {
                    closeModal('modalTambahService');
                    $('#serviceTable').DataTable().ajax.reload();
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
                    if (errors.nama_service) {
                        document.getElementById('error_nama_service').textContent = errors.nama_service[0];
                        document.getElementById('error_nama_service').classList.remove('hidden');
                    }
                    if (errors.harga_dasar) {
                        document.getElementById('error_harga_dasar').textContent = errors.harga_dasar[0];
                        document.getElementById('error_harga_dasar').classList.remove('hidden');
                    }
                    if (errors.satuan_id) {
                        document.getElementById('error_satuan_id').textContent = errors.satuan_id[0];
                        document.getElementById('error_satuan_id').classList.remove('hidden');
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
                btnSubmit.textContent = 'Simpan Service';
            }
        });
    }

    window.editService = function(id, nama_service, harga_dasar, is_ppn, satuan_id, is_colocation) {
        document.getElementById('modalTambahService-title').innerText = 'Edit Service';
        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('serviceId').value = id;
        
        document.getElementById('nama_service').value = nama_service;
        document.getElementById('harga_dasar').value = harga_dasar;
        document.getElementById('satuan_id').value = satuan_id || '';
        document.getElementById('is_ppn').checked = is_ppn == 1;
        document.getElementById('is_colocation').checked = is_colocation == 1;
        
        document.getElementById('error_nama_service').classList.add('hidden');
        document.getElementById('error_harga_dasar').classList.add('hidden');
        document.getElementById('error_satuan_id').classList.add('hidden');
        
        openModal('modalTambahService');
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
                            $('#serviceTable').DataTable().ajax.reload();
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
                            text: 'Gagal menghapus data service!',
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
