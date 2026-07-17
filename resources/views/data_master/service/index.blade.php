@extends('layouts.app')

@section('title', 'Master Service')

@section('content')
<div class="flex flex-col gap-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Master Service</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Kelola data layanan dan harga.</p>
        </div>
        
        <a href="{{ route('data-master.service.create') }}" class="px-4 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-md hover:bg-primary-800 dark:hover:bg-gray-100 transition-all flex items-center gap-2 text-[14px] w-fit cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
            Tambah Service
        </a>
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
<x-modal id="modalTambahService" title="Tambah Service Baru" maxWidth="800px">
    <form action="{{ route('data-master.service.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="col-span-1 md:col-span-2">
                <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Nama Service <span class="text-red-500">*</span></label>
                <input type="text" name="nama_service" required value="{{ old('nama_service') }}" placeholder="Contoh: Internet 50 Mbps"
                    class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all @error('nama_service') border-red-500 focus:ring-red-500 @enderror">
                @error('nama_service') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Harga Dasar (Rp) <span class="text-red-500">*</span></label>
                <input type="number" name="harga_dasar" required min="0" step="0.01" value="{{ old('harga_dasar', '0') }}"
                    class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                @error('harga_dasar') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-[13px] font-semibold text-primary-900 dark:text-white mb-2">Satuan</label>
                <select name="satuan_id" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all">
                    <option value="">Pilih Satuan...</option>
                    @foreach($satuans as $sat)
                        <option value="{{ $sat->id }}" {{ old('satuan_id') == $sat->id ? 'selected' : '' }}>
                            {{ $sat->nama_satuan }}
                        </option>
                    @endforeach
                </select>
                @error('satuan_id') <p class="mt-1 text-[12px] text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center mt-2">
                <input id="is_ppn" name="is_ppn" type="checkbox" value="1" {{ old('is_ppn') ? 'checked' : '' }}
                    class="w-5 h-5 text-accent bg-white dark:bg-primary-950 border-primary-300 dark:border-primary-600 rounded focus:ring-accent focus:ring-2 transition-all cursor-pointer">
                <label for="is_ppn" class="ml-3 text-sm font-medium text-primary-900 dark:text-primary-100 cursor-pointer">
                    Harga + PPN
                    <p class="text-xs text-primary-500 font-normal mt-0.5">Centang jika harga layanan ini akan ditambahkan PPN.</p>
                </label>
            </div>

            <div class="flex items-center mt-2">
                <input id="is_colocation" name="is_colocation" type="checkbox" value="1" {{ old('is_colocation') ? 'checked' : '' }}
                    class="w-5 h-5 text-accent bg-white dark:bg-primary-950 border-primary-300 dark:border-primary-600 rounded focus:ring-accent focus:ring-2 transition-all cursor-pointer">
                <label for="is_colocation" class="ml-3 text-sm font-medium text-primary-900 dark:text-primary-100 cursor-pointer">
                    Colocation
                    <p class="text-xs text-primary-500 font-normal mt-0.5">Centang jika ini merupakan layanan Colocation.</p>
                </label>
            </div>
        </div>

        <div class="mt-8 flex items-center justify-end gap-3 pt-6 border-t border-primary-100 dark:border-primary-800">
            <button type="button" onclick="closeModal('modalTambahService')" class="px-5 py-2.5 text-[13px] font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-xl transition-colors cursor-pointer">
                Batal
            </button>
            <button type="submit" class="px-6 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-sm hover:bg-primary-800 dark:hover:bg-gray-100 transition-all text-[13px]">
                Simpan Service
            </button>
        </div>
    </form>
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

    function deleteService(id) {
        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: "Apakah Anda yakin ingin menghapus data service ini?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'dark:bg-primary-900 dark:border dark:border-primary-800',
                title: 'dark:text-white',
                htmlContainer: 'dark:text-primary-300'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/data-master/service/${id}`,
                    type: 'DELETE',
                    data: { "_token": "{{ csrf_token() }}" },
                    success: function(response) {
                        $('#serviceTable').DataTable().ajax.reload();
                        if (typeof Toast !== 'undefined') {
                            Toast.fire({ icon: 'success', title: response.message });
                        }
                    },
                    error: function(xhr) {
                        if (typeof Toast !== 'undefined') {
                            Toast.fire({ icon: 'error', title: 'Gagal menghapus data service!' });
                        }
                    }
                });
            }
        });
    }
</script>
@endpush
