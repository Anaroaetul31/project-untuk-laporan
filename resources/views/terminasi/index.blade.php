@extends('layouts.app')

@section('title', 'Data Terminasi Pelanggan')

@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/2.0.3/css/dataTables.tailwindcss.css">

<style>
    .table-container::-webkit-scrollbar {
        height: 10px;
    }
    .table-container::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 8px;
    }
    .dark .table-container::-webkit-scrollbar-track {
        background: #1e293b;
    }
    .table-container::-webkit-scrollbar-thumb {
        background: #94a3b8;
        border-radius: 8px;
        border: 2px solid #f1f5f9;
    }
    .dark .table-container::-webkit-scrollbar-thumb {
        border-color: #1e293b;
    }
    .table-container::-webkit-scrollbar-thumb:hover {
        background: #64748b;
    }

    div.dt-container {
        padding: 0 !important;
    }
    div.dt-container > div.grid:first-of-type {
        margin-bottom: 1.5rem !important;
        display: flex !important;
        flex-direction: row !important;
        justify-content: space-between !important;
        align-items: center !important;
        width: 100% !important;
    }
    div.dt-container > div.grid:last-of-type {
        margin-top: 1.5rem !important;
        display: flex !important;
        flex-direction: row !important;
        justify-content: space-between !important;
        align-items: center !important;
        border-top: 1px solid var(--color-primary-100);
        padding-top: 1rem;
    }
    .dark div.dt-container > div.grid:last-of-type {
        border-top-color: var(--color-primary-800);
    }
    .dt-search {
        display: flex !important;
        align-items: center !important;
    }
    .dt-search label {
        display: none !important;
    }
    .dt-search input {
        border-radius: 0.75rem !important;
        border: 1px solid #e2e8f0 !important;
        padding: 0.6rem 1.2rem 0.6rem 2.5rem !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'/%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-position: 0.75rem center !important;
        background-size: 1.25rem !important;
        width: 260px !important;
        font-size: 0.875rem !important;
        background-color: transparent !important;
        transition: all 0.2s;
    }
    .dt-search input:focus {
        border-color: var(--color-accent) !important;
        box-shadow: 0 0 0 2px rgba(236, 72, 153, 0.2) !important;
        outline: none !important;
        width: 320px !important;
    }
    .dark .dt-search input {
        border-color: var(--color-primary-700) !important;
        color: white !important;
    }

    .stat-card {
        transition: all 0.2s ease;
        cursor: pointer;
        border-width: 2px;
        border-color: transparent;
    }
    .stat-card:hover {
        transform: translateY(-2px);
    }
    .stat-card.active {
        border-color: #ec4899 !important;
        box-shadow: 0 4px 6px -1px rgba(236, 72, 153, 0.1), 0 2px 4px -1px rgba(236, 72, 153, 0.06) !important;
    }

    .dt-paging-button {
        border-radius: 0.5rem !important;
        padding: 0.5rem 0.75rem !important;
        margin: 0 0.25rem !important;
        font-size: 0.875rem !important;
        border: 1px solid transparent !important;
        color: #64748b !important;
    }
    .dt-paging-button:hover {
        background-color: #f1f5f9 !important;
    }
    .dark .dt-paging-button:hover {
        background-color: #334155 !important;
        color: white !important;
    }
    .dt-paging-button.current {
        background-color: #ec4899 !important;
        color: white !important;
        border-color: #ec4899 !important;
        font-weight: bold;
    }
    .dt-info {
        font-size: 0.875rem !important;
        color: #64748b !important;
    }
    .dark .dt-info {
        color: #94a3b8 !important;
    }

    table.dataTable thead th {
        border-bottom: 1px solid #e2e8f0 !important;
        color: #64748b !important;
        font-size: 0.75rem !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
    }
    .dark table.dataTable thead th {
        border-bottom-color: #334155 !important;
        color: #94a3b8 !important;
    }
    table.dataTable tbody td {
        border-bottom: 1px solid #f8fafc !important;
    }
    .dark table.dataTable tbody td {
        border-bottom-color: #1e293b !important;
    }
</style>

<div class="flex flex-col gap-6">
    <div class="p-8 md:p-10 relative overflow-hidden shadow-sm" style="background-color: #212130; border-radius: 1.5rem;">
        <div class="relative z-10">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-[11px] font-bold tracking-wider mb-5" style="background-color: rgba(239, 68, 68, 0.2); color: #f87171; border: 1px solid rgba(239, 68, 68, 0.3);">
                <div class="w-1.5 h-1.5 rounded-full" style="background-color: #f87171;"></div>
                TERMINASI
            </div>
            <div class="flex flex-col gap-2">
                <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">Data Terminasi Pelanggan</h1>
                <p class="text-[14px] text-gray-400 max-w-xl leading-relaxed">Terminasi dan penarikan perangkat pelanggan yang telah di-terminate.</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="stat-card active bg-white dark:bg-primary-900 p-5 rounded-2xl border border-gray-100 dark:border-primary-800 shadow-sm" data-status="all" onclick="filterByStatus('all')">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-gray-100 dark:bg-gray-800 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <div class="flex flex-col">
                    <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-0.5">Total</p>
                    <p class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ $statistics['total'] }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card bg-white dark:bg-primary-900 p-5 rounded-2xl border border-gray-100 dark:border-primary-800 shadow-sm" data-status="menunggu" onclick="filterByStatus('menunggu')">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-50 dark:bg-blue-900/30 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <div class="flex flex-col">
                    <p class="text-[10px] font-bold text-blue-500 uppercase tracking-wider mb-0.5">Menunggu</p>
                    <p class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ $statistics['menunggu'] }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card bg-white dark:bg-primary-900 p-5 rounded-2xl border border-gray-100 dark:border-primary-800 shadow-sm" data-status="proses" onclick="filterByStatus('proses')">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-yellow-50 dark:bg-yellow-900/30 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="flex flex-col">
                    <p class="text-[10px] font-bold text-yellow-500 uppercase tracking-wider mb-0.5">Proses</p>
                    <p class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ $statistics['proses'] }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card bg-white dark:bg-primary-900 p-5 rounded-2xl border border-gray-100 dark:border-primary-800 shadow-sm" data-status="selesai" onclick="filterByStatus('selesai')">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-green-50 dark:bg-green-900/30 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="flex flex-col">
                    <p class="text-[10px] font-bold text-green-500 uppercase tracking-wider mb-0.5">Selesai</p>
                    <p class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ $statistics['selesai'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 border border-gray-100 dark:border-primary-800 shadow-sm transition-colors duration-300" style="border-radius: 1.5rem;">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-lg font-bold text-primary-900 dark:text-white">Daftar Terminasi</h2>
                <p class="text-[13px] text-primary-400">Kelola data terminasi pelanggan</p>
            </div>
            <button onclick="openModalTambahTerminasi()" class="px-4 py-2.5 text-sm font-bold text-white bg-emerald-500 hover:bg-emerald-600 rounded-xl shadow-md transition-colors inline-flex items-center gap-2 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah
            </button>
        </div>
        <div class="table-container overflow-x-auto w-full pb-2">
            <table id="terminasiTable" class="w-full text-left border-collapse min-w-[900px]">
                <thead>
                    <tr class="text-[12px] font-bold text-gray-400 dark:text-primary-500 uppercase tracking-wider">
                        <th class="py-4 px-4 w-16">No</th>
                        <th class="py-4 px-4">No. TRM</th>
                        <th class="py-4 px-4">Pelanggan</th>
                        <th class="py-4 px-4">Tanggal</th>
                        <th class="py-4 px-4">Alasan</th>
                        <th class="py-4 px-4">Teknisi</th>
                        <th class="py-4 px-4 text-center">Status</th>
                        <th class="py-4 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-[14px] text-gray-800 dark:text-gray-200">
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('modals')
<x-modal id="modalTambahTerminasi" title="Tambah Terminasi" maxWidth="680px">
    <form id="formTambahTerminasi" class="space-y-4" enctype="multipart/form-data">
        @csrf
        <div>
            <label for="pelanggan_select" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Pelanggan <span class="text-red-500">*</span></label>
            <select name="pelanggan_corporate_id" id="pelanggan_select" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" required>
                <option value="">-- Pilih Pelanggan --</option>
                @foreach($pelanggans as $pelanggan)
                    <option value="{{ $pelanggan->id }}">{{ $pelanggan->nama_corporate }} ({{ $pelanggan->kode_corporate ?? '-' }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="tanggal_terminasi" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Tanggal Terminasi <span class="text-red-500">*</span></label>
            <input type="date" name="tanggal_terminasi" id="tanggal_terminasi" value="{{ date('Y-m-d') }}" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" required>
        </div>
        <div>
            <label for="alasan" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Alasan Terminasi <span class="text-red-500">*</span></label>
            <select name="alasan" id="alasan" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" required>
                <option value="">-- Pilih Alasan --</option>
                <option value="pindah_isp">Pindah ISP</option>
                <option value="tutup_usaha">Tutup Usaha</option>
                <option value="kredit_macet">Kredit Macet</option>
                <option value="tidak_puas_layanan">Tidak Puas Layanan</option>
                <option value="lainnya">Lainnya</option>
            </select>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="penyetuju_pelanggan" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Nama Penyetuju Pelanggan <span class="text-red-500">*</span></label>
                <input type="text" name="penyetuju_pelanggan" id="penyetuju_pelanggan" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" placeholder="Nama pihak yang menyetujui" required>
            </div>
            <div>
                <label for="penyetuju_jabatan" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Jabatan Penyetuju <span class="text-red-500">*</span></label>
                <input type="text" name="penyetuju_jabatan" id="penyetuju_jabatan" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" placeholder="Contoh: Direktur, Manager" required>
            </div>
        </div>
        <div>
            <label for="keterangan" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Keterangan</label>
            <textarea name="keterangan" id="keterangan" rows="3" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px] resize-none" placeholder="Opsional"></textarea>
        </div>
        <div>
            <label for="bukti_konfirmasi" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Bukti Konfirmasi <span class="text-primary-400 font-normal">(Opsional)</span></label>
            <input type="file" name="bukti_konfirmasi" id="bukti_konfirmasi" accept=".jpg,.jpeg,.png,.pdf" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">
            <p class="mt-1 text-[11px] text-primary-400">Format: jpg, jpeg, png, pdf. Maks 2MB</p>
        </div>
    </form>

    <x-slot name="footer">
        <button type="button" onclick="closeModal('modalTambahTerminasi')" class="px-4 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">Batal</button>
        <button type="button" onclick="submitTambahTerminasi()" id="btnSubmitTambahTerminasi" class="px-4 py-2.5 text-[14px] font-bold text-white bg-emerald-500 hover:bg-emerald-600 rounded-lg shadow-md transition-colors cursor-pointer w-full sm:w-auto">Simpan</button>
    </x-slot>
</x-modal>

<x-modal id="modalPilihTeknisi" title="Pilih Teknisi" maxWidth="900px">
    <form id="formPilihTeknisi" method="POST" class="space-y-4">
        @csrf
        <input type="hidden" id="pilihTeknisiTerminasiId" value="">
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
        <button type="button" onclick="closeModal('modalPilihTeknisi')" class="px-4 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">Batal</button>
        <button type="button" onclick="submitPilihTeknisi()" id="btnSubmitPilihTeknisi" class="px-4 py-2.5 text-[14px] font-bold text-white bg-emerald-500 hover:bg-emerald-600 rounded-lg shadow-md transition-colors cursor-pointer w-full sm:w-auto">Simpan</button>
    </x-slot>
</x-modal>
@endpush

@push('scripts')
<script>
    var table;
    var currentStatus = 'all';

    $(document).ready(function() {
        $('#pelanggan_select').select2({
            theme: 'default',
            placeholder: '-- Pilih Pelanggan --',
            allowClear: true,
            width: '100%',
            dropdownParent: $('#modalTambahTerminasi')
        });

        $('#teknisi_2_select').select2({
            theme: 'default',
            placeholder: '-- Pilih Teknisi 2 --',
            allowClear: true,
            width: '100%',
            dropdownParent: $('#modalPilihTeknisi')
        });

        if ($.fn.DataTable.isDataTable('#terminasiTable')) {
            $('#terminasiTable').DataTable().destroy();
        }

        table = $('#terminasiTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route("terminasi.getData") }}',
                type: 'GET',
                data: function(d) {
                    d.status = currentStatus;
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'py-4 px-4 font-semibold text-primary-900 dark:text-white' },
                { data: 'nomor_terminasi', name: 'nomor_terminasi', className: 'py-4 px-4 font-bold text-primary-900 dark:text-white whitespace-nowrap' },
                { data: 'pelanggan', name: 'pelanggan', className: 'py-4 px-4' },
                { data: 'tanggal_terminasi', name: 'tanggal_terminasi', className: 'py-4 px-4 whitespace-nowrap' },
                { data: 'alasan_label', name: 'alasan', className: 'py-4 px-4' },
                { data: 'teknisi_nama', name: 'teknisi_nama', className: 'py-4 px-4' },
                { data: 'status_badge', name: 'status', className: 'py-4 px-4 text-center' },
                { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'py-4 px-4 text-center' },
            ],
            responsive: false,
            language: {
                search: "",
                searchPlaceholder: "Cari data...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                processing: '<div class="flex items-center justify-center gap-2 text-primary-600 dark:text-primary-400"><svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Memuat data...</div>'
            },
            layout: {
                topStart: 'search',
                topEnd: null,
                bottomStart: 'info',
                bottomEnd: 'paging'
            },
            createdRow: function(row, data, dataIndex) {
                $(row).addClass('hover:bg-gray-50/50 dark:hover:bg-primary-900/50 transition-colors');
            },
            initComplete: function() {
            }
        });

        updateActiveCard('all');
    });

    function updateStatCards(stats) {
        if (!stats) return;
        var cards = document.querySelectorAll('.stat-card');
        cards.forEach(function(card) {
            var status = card.dataset.status;
            var numEl = card.querySelector('.text-2xl');
            if (!numEl) return;
            if (status === 'all') numEl.textContent = stats.total;
            else if (stats[status] !== undefined) numEl.textContent = stats[status];
        });
    }

    function filterByStatus(status) {
        currentStatus = status;
        updateActiveCard(status);
        table.ajax.reload();
    }

    function updateActiveCard(status) {
        document.querySelectorAll('.stat-card').forEach(function(card) {
            card.classList.remove('active');
            if (card.dataset.status === status) {
                card.classList.add('active');
            }
        });
    }

    function openPilihTeknisiModal(id) {
        document.getElementById('pilihTeknisiTerminasiId').value = id;
        document.getElementById('teknisi_1_select').value = '';
        if ($('#teknisi_2_select').data('select2')) {
            $('#teknisi_2_select').val(null).trigger('change');
        }
        document.getElementById('error_teknisi_1').classList.add('hidden');
        openModal('modalPilihTeknisi');
    }

    function submitPilihTeknisi() {
        var id = document.getElementById('pilihTeknisiTerminasiId').value;
        var teknisi1 = document.getElementById('teknisi_1_select').value;
        var teknisi2 = $('#teknisi_2_select').val();

        if (!teknisi1) {
            document.getElementById('error_teknisi_1').textContent = 'Teknisi 1 wajib dipilih';
            document.getElementById('error_teknisi_1').classList.remove('hidden');
            return;
        }

        Swal.fire({
            title: 'Menugaskan Teknisi',
            text: 'Apakah Anda yakin?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Tugaskan',
            cancelButtonText: 'Batal',
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("terminasi.pilih_teknisi", ":id") }}'.replace(':id', id),
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        teknisi_1: teknisi1,
                        teknisi_2: teknisi2
                    },
                    success: function(res) {
                        if (res.success) {
                            updateStatCards(res.statistics);
                            Swal.fire('Berhasil', res.message, 'success').then(function() {
                                closeModal('modalPilihTeknisi');
                                table.ajax.reload();
                            });
                        } else {
                            Swal.fire('Gagal', res.message, 'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Gagal', xhr.responseJSON?.message || 'Terjadi kesalahan', 'error');
                    }
                });
            }
        });
    }

    function mulaiTerminasi(id) {
        Swal.fire({
            title: 'Mulai Terminasi?',
            text: 'Teknisi akan memulai proses terminasi.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Mulai',
            cancelButtonText: 'Batal',
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("terminasi.mulai", ":id") }}'.replace(':id', id),
                    method: 'POST',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(res) {
                        if (res.success) {
                            updateStatCards(res.statistics);
                            Swal.fire('Berhasil', res.message, 'success').then(function() {
                                table.ajax.reload();
                            });
                        } else {
                            Swal.fire('Gagal', res.message, 'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Gagal', xhr.responseJSON?.message || 'Terjadi kesalahan', 'error');
                    }
                });
            }
        });
    }

    function inputHasilTerminasi(id) {
        Swal.fire({
            title: 'Input Hasil Terminasi?',
            text: 'Anda akan memasukkan hasil terminasi untuk work order ini.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Lanjutkan',
            cancelButtonText: 'Batal',
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '{{ route("terminasi.show", ":id") }}'.replace(':id', id) + '?step=1';
            }
        });
    }

    function deleteTerminasi(id) {
        Swal.fire({
            title: 'Hapus Terminasi?',
            text: 'Data akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("terminasi.destroy", ":id") }}'.replace(':id', id),
                    method: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(res) {
                        if (res.success) {
                            updateStatCards(res.statistics);
                            Swal.fire('Berhasil', res.message, 'success').then(function() {
                                table.ajax.reload();
                            });
                        } else {
                            Swal.fire('Gagal', res.message, 'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Gagal', xhr.responseJSON?.message || 'Terjadi kesalahan', 'error');
                    }
                });
            }
        });
    }

    function openModalTambahTerminasi() {
        document.getElementById('formTambahTerminasi').reset();
        $('#pelanggan_select').val(null).trigger('change');
        document.getElementById('tanggal_terminasi').value = '{{ date("Y-m-d") }}';
        openModal('modalTambahTerminasi');
        setTimeout(function() {
            $('#pelanggan_select').select2({
                theme: 'default',
                placeholder: '-- Pilih Pelanggan --',
                allowClear: true,
                width: '100%',
                dropdownParent: $('#modalTambahTerminasi')
            });
        }, 100);
    }

    function submitTambahTerminasi() {
        var form = document.getElementById('formTambahTerminasi');

        // Validate required fields
        var pelanggan = $('#pelanggan_select').val();
        var tanggal = document.getElementById('tanggal_terminasi').value;
        var alasan = document.getElementById('alasan').value;
        var penyetuju = document.getElementById('penyetuju_pelanggan').value;
        var jabatan = document.getElementById('penyetuju_jabatan').value;
        if (!pelanggan || !tanggal || !alasan || !penyetuju || !jabatan) {
            Swal.fire('Lengkapi Data', 'Harap isi semua field yang wajib diisi.', 'warning');
            return;
        }

        var formData = new FormData(form);
        formData.set('pelanggan_corporate_id', pelanggan);

        Swal.fire({
            title: 'Simpan Terminasi?',
            text: 'Data akan disimpan sebagai draft.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Simpan',
            cancelButtonText: 'Batal',
        }).then((result) => {
            if (result.isConfirmed) {
                $('#btnSubmitTambahTerminasi').prop('disabled', true).text('Menyimpan...');
                $.ajax({
                    url: '{{ route("terminasi.store") }}',
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(res) {
                        if (res.success) {
                            updateStatCards(res.statistics);
                            Swal.fire('Berhasil', res.message, 'success').then(function() {
                                closeModal('modalTambahTerminasi');
                                form.reset();
                                $('#pelanggan_select').val(null).trigger('change');
                                table.ajax.reload();
                            });
                        } else {
                            Swal.fire('Gagal', res.message, 'error');
                        }
                    },
                    error: function(xhr) {
                        var msg = xhr.responseJSON?.message || 'Terjadi kesalahan';
                        Swal.fire('Gagal', msg, 'error');
                    },
                    complete: function() {
                        $('#btnSubmitTambahTerminasi').prop('disabled', false).text('Simpan');
                    }
                });
            }
        });
    }
</script>
@endpush
