@extends('layouts.app')

@section('title', 'Master Prioritas Tiket')

@section('content')
<div class="flex flex-col gap-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Prioritas Tiket</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Kelola level prioritas tiket.</p>
        </div>

        <button type="button" onclick="openModal('modalTambahPrioritas')" class="px-4 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-md hover:bg-primary-800 dark:hover:bg-gray-100 transition-all flex items-center gap-2 text-[14px] w-fit cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
            Tambah Prioritas
        </button>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm transition-colors duration-300">
        <div class="overflow-x-auto w-full pb-2">
            <table id="prioritasTable" class="table-auto w-full text-left border-collapse min-w-[760px]">
                <thead>
                    <tr class="text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">
                        <th class="py-4 px-4 w-16">No</th>
                        <th class="py-4 px-4">Nama Prioritas</th>
                        <th class="py-4 px-4 ">Warna</th>
                        <th class="py-4 px-4 ">Lama Tiket</th>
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
<x-modal id="modalTambahPrioritas" title="Tambah Prioritas Tiket" maxWidth="680px">
    <form id="formTambahPrioritas" action="{{ route('data-master.prioritas-tiket.store') }}" method="POST">
        @csrf
        <div class="space-y-5">
            {{-- Nama Prioritas --}}
            <div>
                <label class="block text-[13px] font-semibold text-primary-700 dark:text-primary-300 mb-1.5">Nama Prioritas <span class="text-red-500">*</span></label>
                <input type="text" name="nama" required value="{{ old('nama') }}" placeholder="Contoh: High, Medium, Low"
                    class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-[14px] text-primary-900 dark:text-white placeholder-primary-400 focus:ring-2 focus:ring-accent focus:border-accent transition-all outline-none @error('nama') border-red-500 focus:ring-red-500 @enderror">
                @error('nama') <p class="mt-1.5 text-[12px] text-red-500">{{ $message }}</p> @enderror
            </div>

            {{-- Warna Prioritas --}}
            <div>
                <label class="block text-[13px] font-semibold text-primary-700 dark:text-primary-300 mb-1.5">Warna Prioritas</label>
                <div class="flex items-center gap-3 p-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl">
                    <input type="color" name="warna" value="{{ old('warna', '#3b82f6') }}"
                        class="h-9 w-12 rounded-lg cursor-pointer border-0 bg-transparent p-0.5">
                    <span class="text-[13px] text-primary-500 dark:text-primary-400">Klik untuk memilih warna prioritas</span>
                </div>
                @error('warna') <p class="mt-1.5 text-[12px] text-red-500">{{ $message }}</p> @enderror
            </div>

            {{-- Lama & Satuan Tiket --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[13px] font-semibold text-primary-700 dark:text-primary-300 mb-1.5">Lama Tiket</label>
                    <input type="number" name="lama_tiket" min="1" value="{{ old('lama_tiket') }}" placeholder="Contoh: 24"
                        class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-[14px] text-primary-900 dark:text-white placeholder-primary-400 focus:ring-2 focus:ring-accent focus:border-accent transition-all outline-none @error('lama_tiket') border-red-500 focus:ring-red-500 @enderror">
                    @error('lama_tiket') <p class="mt-1.5 text-[12px] text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-[13px] font-semibold text-primary-700 dark:text-primary-300 mb-1.5">Satuan Tiket</label>
                    <div class="relative">
                        <select name="satuan_tiket" class="w-full pl-4 pr-10 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-[14px] text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:border-accent transition-all appearance-none outline-none @error('satuan_tiket') border-red-500 focus:ring-red-500 @enderror">
                            <option value="">-- Pilih Satuan --</option>
                            @foreach(['Hari', 'Jam', 'Menit'] as $satuan)
                                <option value="{{ $satuan }}" {{ old('satuan_tiket') == $satuan ? 'selected' : '' }}>{{ $satuan }}</option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <svg class="w-4 h-4 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                        </div>
                    </div>
                    @error('satuan_tiket') <p class="mt-1.5 text-[12px] text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>
        <div class="mt-6 -mx-5 -mb-5 px-5 py-4 bg-gray-50 dark:bg-gray-800/50 border-t border-gray-200 dark:border-gray-700 flex justify-end gap-3 rounded-b-2xl">
            <button type="button" onclick="closeModal('modalTambahPrioritas')" class="px-5 py-2.5 text-[13px] font-semibold text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-xl transition-colors cursor-pointer">
                Batal
            </button>
            <button type="submit" class="px-6 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-sm hover:bg-primary-800 dark:hover:bg-gray-100 transition-all text-[13px]">
                Simpan Prioritas
            </button>
        </div>
    </form>
</x-modal>
@endpush

@push('scripts')
<script>
    @if($errors->any() && !old('_method'))
        $(document).ready(function() {
            openModal('modalTambahPrioritas');
        });
    @endif

    $(document).ready(function() {
        $('#prioritasTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('data-master.prioritas-tiket.data') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'nama', name: 'nama' , className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'warna', name: 'warna', orderable: false, searchable: false, className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'lama_tiket_display', name: 'lama_tiket_display', orderable: false, searchable: false, className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' }
            ]
        });
    });

    function deletePrioritas(id) {
        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: "Apakah Anda yakin ingin menghapus data prioritas tiket ini?",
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
                    url: `/data-master/prioritas-tiket/${id}`,
                    type: 'DELETE',
                    data: { "_token": "{{ csrf_token() }}" },
                    success: function(response) {
                        $('#prioritasTable').DataTable().ajax.reload();
                        if (typeof Toast !== 'undefined') {
                            Toast.fire({ icon: 'success', title: response.message });
                        }
                    },
                    error: function(xhr) {
                        if (typeof Toast !== 'undefined') {
                            Toast.fire({ icon: 'error', title: 'Gagal menghapus data prioritas tiket!' });
                        }
                    }
                });
            }
        });
    }
</script>
@endpush
