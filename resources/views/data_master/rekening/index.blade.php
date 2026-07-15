@extends('layouts.app')

@section('title', 'Master Rekening')

@section('content')
<div class="flex flex-col gap-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Master Rekening</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Kelola data rekening bank.</p>
        </div>
        
        <a href="{{ route('data-master.rekening.create') }}" class="px-4 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-md hover:bg-primary-800 dark:hover:bg-gray-100 transition-all flex items-center gap-2 text-[14px] w-fit cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
            Tambah Rekening
        </a>
    </div>

    <div id="customFilterWrapper" class="hidden flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <select id="dtFilterTipeRekening" class="w-full sm:w-auto px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[13px] font-medium cursor-pointer transition-colors">
            <option value="">Semua Tipe Rekening</option>
            <option value="Dinas">Dinas</option>
            <option value="Umum PPN">Umum PPN</option>
            <option value="Umum Non PPN">Umum Non PPN</option>
        </select>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm !overflow-visible transition-colors duration-300">
        <div class="overflow-x-auto w-full pb-2">
            <table id="rekeningTable" class="w-full text-left border-collapse !border-b-0 min-w-[700px]">
                <thead>
                    <tr class="text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">
                        <th class="py-4 px-4 w-16">No</th>
                        <th class="py-4 px-4">No. Rekening</th>
                        <th class="py-4 px-4">Atas Nama</th>
                        <th class="py-4 px-4">Nomor VA</th>
                        <th class="py-4 px-4 ">Tipe Rekening</th>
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

@push('scripts')
<script>
    $(document).ready(function() {
        $('#rekeningTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('data-master.rekening.data') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'no_rekening', name: 'no_rekening' , className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'atas_nama', name: 'atas_nama' , className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'nomor_va', name: 'nomor_va', render: function(data) { return data ? data : '-'; } , className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { data: 'tipe_rekening', name: 'tipe_rekening', className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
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

        $('#dtFilterTipeRekening').on('change', function() {
            $('#rekeningTable').DataTable().column(4).search(this.value).draw();
        });
    });

    function deleteRekening(id) {
        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: "Apakah Anda yakin ingin menghapus data rekening ini?",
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
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/data-master/rekening/${id}`;
                form.innerHTML = `
                    @csrf
                    @method('DELETE')
                `;
                document.body.appendChild(form);
                form.submit();
            }
        });
    }
</script>
@endpush
