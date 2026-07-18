@extends('layouts.app')

@section('title', 'WO Survei')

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
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">WO Survei</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Kelola work order survei untuk pelanggan corporate.</p>
        </div>

        <button type="button" onclick="openCreateModal()" class="px-4 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-md hover:bg-primary-800 dark:hover:bg-gray-100 transition-all flex items-center gap-2 text-[14px] w-fit cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
            Tambah WO
        </button>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm !overflow-visible transition-colors duration-300">
        <div class="overflow-x-auto w-full pb-2">
            <table id="woTable" class="w-full text-left border-collapse !border-b-0 min-w-[1100px]">
                <thead>
                    <tr class="text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">
                        <th class="py-4 px-4 w-16">No</th>
                        <th class="py-4 px-4">Nomor WO</th>
                        <th class="py-4 px-4">Pelanggan</th>
                        <th class="py-4 px-4">Kontak</th>
                        <th class="py-4 px-4">Tanggal</th>
                        <th class="py-4 px-4 text-center">Status</th>
                        <th class="py-4 px-4 w-44 text-center">Aksi</th>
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
<x-modal id="createWoModal" title="Tambah WO Survei" maxWidth="600px">
    <form id="createWoForm" method="POST" class="space-y-6">
        @csrf
        <div class="space-y-2">
            <p class="text-sm text-primary-600 dark:text-primary-400 mb-4">
                Pilih pelanggan corporate untuk membuat Work Order survei baru. Tanggal akan otomatis terisi dengan tanggal hari ini.
            </p>
            <div>
                <label for="pelanggan_id" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2">Pelanggan Corporate <span class="text-red-500">*</span></label>
                <select name="pelanggan_id" id="pelanggan_id" class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" required>
                    <option value="">-- Pilih Pelanggan Corporate --</option>
                    @foreach($pelanggans as $pelanggan)
                        <option value="{{ $pelanggan->id }}">{{ $pelanggan->nama_corporate }}</option>
                    @endforeach
                </select>
                <p id="error_pelanggan_id" class="mt-2 text-[12px] text-red-500 hidden"></p>
                <p class="mt-2 text-[12px] text-primary-500 dark:text-primary-400">Setelah WO dibuat, Anda perlu menunjuk teknisi untuk melakukan survei.</p>
            </div>
        </div>
    </form>

    <x-slot name="footer">
        <button type="button" onclick="closeModal('createWoModal')" class="px-4 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">Batal</button>
        <button type="button" onclick="submitCreateWo()" id="btnSubmitCreateWo" class="px-4 py-2.5 text-[14px] font-bold text-white bg-accent hover:bg-opacity-90 rounded-lg shadow-md transition-colors cursor-pointer w-full sm:w-auto">Simpan</button>
    </x-slot>
</x-modal>

<x-modal id="pilihTeknisiModal" title="Pilih Teknisi" maxWidth="900px">
    <form id="pilihTeknisiForm" method="POST" class="space-y-4">
        @csrf
        <input type="hidden" id="pilihTeknisiWoId" value="">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="teknisi_1_select" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Teknisi 1 <span class="text-red-500">*</span></label>
                <select name="teknisi_1" id="teknisi_1_select" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" required>
                    <option value="">-- Pilih Teknisi 1 --</option>
                    @foreach($pegawais as $pegawai)
                        <option value="{{ $pegawai->id }}">{{ $pegawai->nama }}</option>
                    @endforeach
                </select>
                <p id="error_teknisi_1" class="mt-1 text-[12px] text-red-500 hidden"></p>
            </div>
            <div>
                <label for="teknisi_2_select" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Teknisi 2 (Opsional)</label>
                <select name="teknisi_2[]" id="teknisi_2_select" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" multiple>
                    @foreach($pegawais as $pegawai)
                        <option value="{{ $pegawai->id }}">{{ $pegawai->nama }}</option>
                    @endforeach
                </select>
                <p class="mt-1 text-[12px] text-primary-400">Bisa pilih lebih dari 1</p>
            </div>
        </div>
    </form>

    <x-slot name="footer">
        <button type="button" onclick="closeModal('pilihTeknisiModal')" class="px-4 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">Batal</button>
        <button type="button" onclick="submitPilihTeknisi()" id="btnSubmitPilihTeknisi" class="px-4 py-2.5 text-[14px] font-bold text-white bg-emerald-500 hover:bg-emerald-600 rounded-lg shadow-md transition-colors cursor-pointer w-full sm:w-auto">Simpan</button>
    </x-slot>
</x-modal>


@endpush

@push('scripts')
<script>
    let table;
    $(document).ready(function() {
        $('#teknisi_2_select').select2({
            theme: 'default',
            placeholder: '-- Pilih Teknisi 2 --',
            allowClear: true,
            width: '100%'
        });

        table = $('#woTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('wo_survei.data') }}",
                type: 'GET'
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'py-4 px-4 font-semibold text-primary-900 dark:text-white' },
                { data: 'nomor_wo', name: 'nomor_wo', className: 'py-4 px-4 font-bold text-primary-900 dark:text-white whitespace-nowrap' },
                { data: 'pelanggan_nama', name: 'pelanggan_nama', className: 'py-4 px-4' },
                { data: 'kontak', name: 'kontak', className: 'py-4 px-4' },
                { data: 'tanggal', name: 'tanggal', className: 'py-4 px-4 whitespace-nowrap' },
                { data: 'status_label', name: 'status_label', className: 'py-4 px-4 text-center' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'py-4 px-4 text-center w-44' }
            ],
            responsive: false,
            language: {
                search: "",
                searchPlaceholder: "Cari data WO survei...",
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

    function openCreateModal() {
        document.getElementById('createWoForm').reset();
        document.getElementById('error_pelanggan_id').classList.add('hidden');
        openModal('createWoModal');
    }

    function submitCreateWo() {
        const btnSubmit = document.getElementById('btnSubmitCreateWo');
        const formData = {
            _token: "{{ csrf_token() }}",
            pelanggan_id: document.getElementById('pelanggan_id').value,
            tanggal: new Date().toISOString().split('T')[0]
        };

        document.getElementById('error_pelanggan_id').classList.add('hidden');

        btnSubmit.disabled = true;
        btnSubmit.textContent = 'Menyimpan...';

        $.ajax({
            url: "{{ route('wo_survei.store') }}",
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    closeModal('createWoModal');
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
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    if (errors.pelanggan_id) {
                        document.getElementById('error_pelanggan_id').textContent = errors.pelanggan_id[0];
                        document.getElementById('error_pelanggan_id').classList.remove('hidden');
                    }
                } else {
                    const message = xhr.responseJSON?.message || 'Terjadi kesalahan saat menyimpan data';
                    Swal.fire({ icon: 'error', title: 'Oops...', text: message, confirmButtonColor: '#ef4444', confirmButtonText: 'OK' });
                }
            },
            complete: function() {
                btnSubmit.disabled = false;
                btnSubmit.textContent = 'Simpan';
            }
        });
    }

    function openPilihTeknisiModal(id) {
        document.getElementById('pilihTeknisiWoId').value = id;
        document.getElementById('pilihTeknisiForm').reset();
        $('#teknisi_2_select').val(null).trigger('change');
        ['error_teknisi_1'].forEach(function(errId) {
            document.getElementById(errId).classList.add('hidden');
        });
        openModal('pilihTeknisiModal');
    }

    function submitPilihTeknisi() {
        const woId = document.getElementById('pilihTeknisiWoId').value;
        const btnSubmit = document.getElementById('btnSubmitPilihTeknisi');
        const teknisi2Values = $('#teknisi_2_select').val() || [];

        const formData = {
            _token: "{{ csrf_token() }}",
            teknisi_1: document.getElementById('teknisi_1_select').value,
            teknisi_2: teknisi2Values
        };

        ['error_teknisi_1'].forEach(function(errId) {
            document.getElementById(errId).classList.add('hidden');
        });

        btnSubmit.disabled = true;
        btnSubmit.textContent = 'Menyimpan...';

        $.ajax({
            url: `/wo-survei/${woId}/pilih-teknisi`,
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    closeModal('pilihTeknisiModal');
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
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    if (errors.teknisi_1) {
                        document.getElementById('error_teknisi_1').textContent = errors.teknisi_1[0];
                        document.getElementById('error_teknisi_1').classList.remove('hidden');
                    }
                } else {
                    const message = xhr.responseJSON?.message || 'Terjadi kesalahan';
                    Swal.fire({ icon: 'error', title: 'Oops...', text: message, confirmButtonColor: '#ef4444', confirmButtonText: 'OK' });
                }
            },
            complete: function() {
                btnSubmit.disabled = false;
                btnSubmit.textContent = 'Simpan';
            }
        });
    }

    function deleteWo(id) {
        Swal.fire({
            title: 'Hapus WO?',
            text: "Work Order Survei yang dihapus tidak dapat dikembalikan!",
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
                    url: `/wo-survei/${id}`,
                    type: 'DELETE',
                    data: { "_token": "{{ csrf_token() }}" },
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
                            Swal.fire({ icon: 'error', title: 'Oops...', text: response.message, confirmButtonColor: '#ef4444', confirmButtonText: 'OK' });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({ icon: 'error', title: 'Oops...', text: 'Gagal menghapus data!', confirmButtonColor: '#ef4444', confirmButtonText: 'OK' });
                    }
                });
            }
        });
    }

    function mulaiSurvei(id) {
        Swal.fire({
            title: 'Mulai Survei?',
            text: "Jam mulai akan tercatat saat Anda mengklik 'Ya, Mulai!'",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Mulai!',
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
                    url: `/wo-survei/${id}/mulai`,
                    type: 'POST',
                    data: { "_token": "{{ csrf_token() }}" },
                    success: function(response) {
                        if (response.success) {
                            if (response.redirect) {
                                window.location.href = response.redirect;
                            } else {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Survei Dimulai!',
                                    text: response.message,
                                    confirmButtonColor: '#10b981',
                                    confirmButtonText: 'OK',
                                    timer: 1500,
                                    timerProgressBar: true
                                }).then(() => {
                                    table.ajax.reload();
                                });
                            }
                        } else {
                            Swal.fire({ icon: 'error', title: 'Oops...', text: response.message, confirmButtonColor: '#ef4444', confirmButtonText: 'OK' });
                        }
                    },
                    error: function(xhr) {
                        const message = xhr.responseJSON?.message || 'Gagal memulai survei!';
                        Swal.fire({ icon: 'error', title: 'Oops...', text: message, confirmButtonColor: '#ef4444', confirmButtonText: 'OK' });
                    }
                });
            }
        });
    }
</script>
@endpush
