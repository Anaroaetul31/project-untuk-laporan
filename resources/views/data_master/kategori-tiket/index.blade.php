@extends('layouts.app')

@section('title', 'Master Kategori Tiket')

@section('content')
<div class="flex flex-col gap-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Kategori Tiket</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Kelola kategori tiket pelanggan.</p>
        </div>

        <button type="button" onclick="openModal('modalTambahKategori')" class="px-4 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-md hover:bg-primary-800 dark:hover:bg-gray-100 transition-all flex items-center gap-2 text-[14px] w-fit cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
            Tambah Kategori
        </button>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm transition-colors duration-300">
        <div class="overflow-x-auto w-full pb-2">
            <table id="kategoriTable" class="table-auto w-full text-left border-collapse min-w-[640px]">
                <thead>
                    <tr class="text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">
                        <th class="py-4 px-4 w-16">No</th>
                        <th class="py-4 px-4">Nama Kategori</th>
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
<x-modal id="modalTambahKategori" title="Tambah Kategori Tiket" maxWidth="680px">
    <form id="formTambahKategori" action="{{ route('data-master.kategori-tiket.store') }}" method="POST">
        @csrf
        <div class="space-y-5">
            <div>
                <label class="block text-[13px] font-semibold text-primary-700 dark:text-primary-300 mb-1.5">Nama Kategori <span class="text-red-500">*</span></label>
                <input type="text" name="nama" required value="{{ old('nama') }}" placeholder="Contoh: Gangguan Jaringan"
                    class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-[14px] text-primary-900 dark:text-white placeholder-primary-400 focus:ring-2 focus:ring-accent focus:border-accent transition-all outline-none @error('nama') border-red-500 focus:ring-red-500 @enderror">
                @error('nama') <p class="mt-1.5 text-[12px] text-red-500">{{ $message }}</p> @enderror
            </div>
        </div>
        <div class="mt-6 -mx-5 -mb-5 px-5 py-4 bg-gray-50 dark:bg-gray-800/50 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3 rounded-b-2xl">
            <button type="button" onclick="closeModal('modalTambahKategori')" class="px-5 py-2.5 text-[13px] font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-xl transition-colors cursor-pointer">
                Batal
            </button>
            <button type="submit" class="px-6 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-sm hover:bg-primary-800 dark:hover:bg-gray-100 transition-all text-[13px]">
                Simpan Kategori
            </button>
        </div>
    </form>
</x-modal>
@endpush

@push('scripts')
<script>
    @if($errors->any() && !old('_method'))
        $(document).ready(function() {
            openModal('modalTambahKategori');
        });
    @endif

    $(document).ready(function() {
        $('#kategoriTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('data-master.kategori-tiket.data') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'nama', name: 'nama' , className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' }
            ]
        });
    });

    function deleteKategori(id) {
        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: "Apakah Anda yakin ingin menghapus data kategori tiket ini?",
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
                    url: `/data-master/kategori-tiket/${id}`,
                    type: 'DELETE',
                    data: { "_token": "{{ csrf_token() }}" },
                    success: function(response) {
                        $('#kategoriTable').DataTable().ajax.reload();
                        if (typeof Toast !== 'undefined') {
                            Toast.fire({ icon: 'success', title: response.message });
                        }
                    },
                    error: function(xhr) {
                        if (typeof Toast !== 'undefined') {
                            Toast.fire({ icon: 'error', title: 'Gagal menghapus data kategori tiket!' });
                        }
                    }
                });
            }
        });
    }
</script>
@endpush
