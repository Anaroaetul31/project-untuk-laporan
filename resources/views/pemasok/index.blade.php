@extends('layouts.app')

@section('title', 'Data Supplier & Toko - Stoknesia')

@section('content')
<!-- Page Header Component -->
<x-page-header 
    title="Data Supplier / Toko" 
    subtitle="Kelola daftar pemasok utama, kontak darurat, dan nomor rekening toko mitra.">
    <x-slot:actions>
        @can('kelola_pemasok')
        <button type="button" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5 flex items-center gap-2 cursor-pointer" data-bs-toggle="modal" data-bs-target="#modalTambahPemasok">
            <i class="fa-solid fa-plus text-xs"></i> Tambah Supplier Baru
        </button>
        @endcan
    </x-slot:actions>
</x-page-header>

<!-- 4 Elevated Stat Cards Grid (100% Dynamic Real Data) -->
@php
    $totalPemasok = (is_object($pemasok) && method_exists($pemasok, 'total')) ? $pemasok->total() : count($pemasok ?? []);
    $supplierTerbanyakName = $mitraUtama['nama'] ?? '-';
    $supplierTerbanyakPoCount = $mitraUtama['total_po'] ?? 0;
@endphp

<!-- Clean Balanced Metric Summary Bar (100% Simple Everyday Indonesian & Perfectly Aligned) -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
    <div class="grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-slate-100">
        
        <!-- Segment 1: Total Supplier -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-store"></i>
            </div>
            <div class="min-w-0 flex-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1" title="Total Supplier">TOTAL SUPPLIER</span>
                <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ $totalPemasok }} <span class="text-xs font-semibold text-slate-500">Toko</span>
                </p>
                <span class="text-[11px] text-emerald-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span> Toko Pemasok Terdaftar
                </span>
            </div>
        </div>

        <!-- Segment 2: Total Pesanan PO -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-700 border border-sky-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-file-signature"></i>
            </div>
            <div class="min-w-0 flex-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1" title="Total Pesanan PO">TOTAL PESANAN PO</span>
                <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ $totalPoSemuaPemasok ?? 0 }} <span class="text-xs font-semibold text-slate-500">Pesanan</span>
                </p>
                <span class="text-[11px] text-sky-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-500 shrink-0"></span> Pengadaan Belanja Toko
                </span>
            </div>
        </div>

        <!-- Segment 3: Supplier Teraktif -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-award"></i>
            </div>
            <div class="min-w-0 flex-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1" title="Supplier Teraktif">SUPPLIER TERAKTIF</span>
                <p class="font-heading font-extrabold text-base sm:text-lg lg:text-xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5 truncate" title="{{ $supplierTerbanyakName }}">
                    {{ $supplierTerbanyakName }}
                </p>
                <span class="text-[11px] text-indigo-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 shrink-0"></span> {{ $supplierTerbanyakPoCount }} Pesanan Belanja
                </span>
            </div>
        </div>

    </div>
</div>

<!-- Filter and Search -->
<!-- Filter and Search -->
<x-search-filter 
    searchId="searchPemasokInput"
    filterId="filterPemasokSelect"
    placeholder="Cari nama supplier, kode, telepon, atau rekening..."
    filterLabel="Filter Status"
    :options="[
        'ada_rekening' => 'Ada Rekening',
        'tanpa_rekening' => 'Tanpa Rekening'
    ]"
/>

<!-- Table Card Component (Full Width Master Table Card) -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-card overflow-hidden">
    <div class="w-full overflow-x-auto pb-2">
        <table id="tabelPemasok" class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/90 border-b border-slate-200/80">
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">KODE SUPPLIER</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">NAMA SUPPLIER / TOKO</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">KONTAK TELEPON</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">REKENING BANK</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">ALAMAT LOKASI TOKO</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">AKSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
            </tbody>
        </table>
    </div>
    
    <!-- Custom Tailwind Pagination Bar -->
    <div id="pemasokTablePagination" class="px-6 py-4 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500 font-medium">
        <div id="pemasokTableInfo">Memuat data...</div>
        <div id="pemasokTablePages" class="flex items-center gap-1"></div>
    </div>
</div>

<!-- Modal Tambah Pemasok (Premium Standard Corporate Header) -->
<div class="modal fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 overflow-y-auto" id="modalTambahPemasok" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog w-full max-w-lg my-auto relative z-10">
        <div class="modal-content bg-white rounded-2xl border border-slate-200/80 shadow-2xl overflow-hidden transform transition-all">
            <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xs font-bold border border-emerald-500/30">
                        <i class="fa-solid fa-store"></i>
                    </div>
                    <div>
                        <h4 class="font-heading font-extrabold text-white text-sm">Tambah Supplier Baru</h4>
                        <p class="text-slate-400 text-[11px] font-medium">Input mitra supplier / toko pemasok baru</p>
                    </div>
                </div>
                <button type="button" class="text-slate-400 hover:text-white transition-colors cursor-pointer" data-bs-dismiss="modal"><i class="fa-solid fa-xmark text-base"></i></button>
            </div>
            <form action="{{ route('pemasok.store') }}" method="POST">
                @csrf
                <div class="p-6 bg-slate-50/70 space-y-4">
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nama Supplier (Toko) <span class="text-rose-500">*</span></label>
                        <input type="text" name="nama_pemasok" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Contoh: Toko Ana Jaya Abadi" required>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Telepon</label>
                            <input type="text" name="telepon" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Contoh: 08123456789">
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nama Bank</label>
                            <input type="text" name="nama_bank" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="BCA, Mandiri, BRI...">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nomor Rekening</label>
                            <input type="text" name="nomor_rekening" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Nomor rekening bank toko">
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nama Penerima (Atas Nama)</label>
                            <input type="text" name="nama_penerima" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Contoh: PT Ana Jaya Abadi">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nama E-Wallet</label>
                            <input type="text" name="nama_ewallet" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="OVO, GoPay, Dana, ShopeePay...">
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nomor E-Wallet</label>
                            <input type="text" name="nomor_ewallet" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Contoh: 08123456789">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nama Akun E-Wallet (Atas Nama)</label>
                        <input type="text" name="nama_akun_ewallet" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Contoh: Toko Ana Jaya Abadi">
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Alamat Lengkap Toko</label>
                        <textarea name="alamat" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" rows="3" placeholder="Contoh: Jl. Tuparev No. 12, Cirebon"></textarea>
                    </div>
                </div>
                <div class="p-4 bg-white flex justify-end gap-3 border-t border-slate-100">
                    <button type="button" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl font-semibold text-xs transition-all cursor-pointer" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 text-white rounded-xl font-bold text-xs uppercase tracking-wider hover:from-emerald-500 hover:to-teal-500 shadow-lg shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5 cursor-pointer">Simpan Supplier</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Supplier (Single Reusable Modal) -->
<div class="modal fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4 overflow-y-auto" id="modalEditPemasok" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog w-full max-w-lg my-auto relative z-10 text-left">
        <div class="modal-content bg-white rounded-2xl border border-slate-200/80 shadow-2xl overflow-hidden transform transition-all">
            <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xs font-bold border border-emerald-500/30">
                        <i class="fa-solid fa-pen"></i>
                    </div>
                    <div>
                        <h4 class="font-heading font-extrabold text-white text-sm" id="editPemasokHeaderTitle">Edit Data Supplier</h4>
                        <p class="text-slate-400 text-[11px] font-medium">Ubah informasi kontak & rekening supplier</p>
                    </div>
                </div>
                <button type="button" class="text-slate-400 hover:text-white transition-colors cursor-pointer" onclick="closeModalEditPemasok()"><i class="fa-solid fa-xmark text-base"></i></button>
            </div>
            <form id="formEditPemasok" action="" method="POST">
                @csrf
                @method('PUT')
                <div class="p-6 bg-slate-50/70 space-y-4">
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nama Supplier (Toko) <span class="text-rose-500">*</span></label>
                        <input type="text" id="edit_nama_pemasok" name="nama_pemasok" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" required>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nomor Telepon</label>
                            <input type="text" id="edit_telepon" name="telepon" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="08xxxxxxxxxx">
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nama Bank</label>
                            <input type="text" id="edit_nama_bank" name="nama_bank" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="BCA, Mandiri, BRI...">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nomor Rekening</label>
                            <input type="text" id="edit_nomor_rekening" name="nomor_rekening" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Nomor rekening bank toko">
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nama Penerima (Atas Nama)</label>
                            <input type="text" id="edit_nama_penerima" name="nama_penerima" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Contoh: PT Ana Jaya Abadi">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nama E-Wallet</label>
                            <input type="text" id="edit_nama_ewallet" name="nama_ewallet" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="OVO, GoPay, Dana, ShopeePay...">
                        </div>
                        <div>
                            <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nomor E-Wallet</label>
                            <input type="text" id="edit_nomor_ewallet" name="nomor_ewallet" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Contoh: 08123456789">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Nama Akun E-Wallet (Atas Nama)</label>
                        <input type="text" id="edit_nama_akun_ewallet" name="nama_akun_ewallet" class="w-full px-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" placeholder="Contoh: Toko Ana Jaya Abadi">
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Alamat Lengkap Toko</label>
                        <textarea id="edit_alamat" name="alamat" class="w-full p-3.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all" rows="3" placeholder="Alamat lengkap toko supplier..."></textarea>
                    </div>
                </div>
                <div class="p-4 px-6 bg-white border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition-all cursor-pointer" onclick="closeModalEditPemasok()">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-xs transition-all cursor-pointer">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let tablePemasok = null;

$(document).ready(function() {
    $.fn.dataTable.ext.errMode = 'none';
    $('#tabelPemasok').on('error.dt', function(e, settings, techNote, message) {
        console.error('DataTables Error:', message);
    });

    tablePemasok = $('#tabelPemasok').DataTable({
        processing: true,
        serverSide: true,
        dom: 't', // Only render table itself, no default DataTables DOM controls
        ajax: {
            url: "{{ route('pemasok.data_json') }}",
            type: "GET",
            data: function(d) {
                d.status = $('#filterPemasokSelect').val();
            },
            error: function(xhr, error, code) {
                console.error("AJAX error:", error, code, xhr.responseText);
            }
        },
        columns: [
            { data: 'kode_pemasok', name: 'kode_pemasok', className: 'px-5 py-4 whitespace-nowrap' },
            { data: 'nama_pemasok', name: 'nama_pemasok', className: 'px-5 py-4 font-bold text-slate-900' },
            { data: 'telepon', name: 'telepon', className: 'px-5 py-4 whitespace-nowrap' },
            { data: 'rekening', name: 'rekening', className: 'px-5 py-4 whitespace-nowrap' },
            { data: 'alamat', name: 'alamat', className: 'px-5 py-4' },
            { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'px-5 py-4 whitespace-nowrap' }
        ],
        createdRow: function(row, data, dataIndex) {
            $(row).addClass('hover:bg-slate-50/80 transition-colors');
        },
        language: {
            zeroRecords: '<div class="p-10 text-center"><div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center mx-auto text-xl mb-2"><i class="fa-solid fa-store"></i></div><h4 class="font-heading font-extrabold text-slate-900 text-sm">Tidak Ada Data Supplier</h4><p class="text-xs text-slate-500 mt-1">Tidak ditemukan data supplier yang cocok dengan kata kunci atau filter Anda.</p></div>',
            processing: '<div class="py-6 flex items-center justify-center gap-2 text-emerald-700 font-bold text-xs"><i class="fa-solid fa-circle-notch fa-spin text-base"></i> Memuat data supplier...</div>'
        },
        drawCallback: function(settings) {
            const api = this.api();
            const info = api.page.info();
            
            if (info.recordsTotal === 0 || info.recordsDisplay === 0) {
                $('#pemasokTableInfo').text('Tidak ada data supplier');
                $('#pemasokTablePages').empty();
                return;
            }

            const start = info.start + 1;
            const end = info.end;
            const total = info.recordsDisplay;
            $('#pemasokTableInfo').html(`Menampilkan <span class="font-bold text-slate-800">${start}</span> sampai <span class="font-bold text-slate-800">${end}</span> dari <span class="font-bold text-slate-800">${total}</span> supplier`);

            const $pagination = $('#pemasokTablePages');
            $pagination.empty();

            if (info.pages <= 1) {
                return;
            }

            // Prev Button
            const $prevBtn = $(`<button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center border text-xs font-bold transition-all ${info.page > 0 ? 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50 cursor-pointer shadow-2xs' : 'bg-slate-50 border-slate-200/60 text-slate-300 cursor-not-allowed'}" ${info.page === 0 ? 'disabled' : ''}><i class="fa-solid fa-chevron-left text-[10px]"></i></button>`);
            $prevBtn.on('click', function() {
                if (info.page > 0) api.page('previous').draw('page');
            });
            $pagination.append($prevBtn);

            // Page Buttons
            let pagesToShow = [];
            if (info.pages <= 8) {
                for (let i = 0; i < info.pages; i++) {
                    pagesToShow.push(i);
                }
            } else {
                let startPage = Math.max(0, info.page - 2);
                let endPage = Math.min(info.pages - 1, info.page + 2);

                if (info.page <= 3) {
                    startPage = 0;
                    endPage = Math.min(info.pages - 1, 4);
                } else if (info.page >= info.pages - 4) {
                    startPage = Math.max(0, info.pages - 5);
                    endPage = info.pages - 1;
                }

                if (startPage > 0) {
                    pagesToShow.push(0);
                    if (startPage > 1) {
                        pagesToShow.push('...');
                    }
                }

                for (let i = startPage; i <= endPage; i++) {
                    pagesToShow.push(i);
                }

                if (endPage < info.pages - 1) {
                    if (endPage < info.pages - 2) {
                        pagesToShow.push('...');
                    }
                    pagesToShow.push(info.pages - 1);
                }
            }

            pagesToShow.forEach(item => {
                if (item === '...') {
                    $pagination.append(`<span class="w-6 text-center text-slate-400 text-xs font-bold">...</span>`);
                } else {
                    const isActive = item === info.page;
                    const $pageBtn = $(`<button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-bold transition-all cursor-pointer ${isActive ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 shadow-2xs'}">${item + 1}</button>`);
                    $pageBtn.on('click', function() {
                        api.page(item).draw('page');
                    });
                    $pagination.append($pageBtn);
                }
            });

            // Next Button
            const $nextBtn = $(`<button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center border text-xs font-bold transition-all ${info.page < info.pages - 1 ? 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50 cursor-pointer shadow-2xs' : 'bg-slate-50 border-slate-200/60 text-slate-300 cursor-not-allowed'}" ${info.page >= info.pages - 1 ? 'disabled' : ''}><i class="fa-solid fa-chevron-right text-[10px]"></i></button>`);
            $nextBtn.on('click', function() {
                if (info.page < info.pages - 1) api.page('next').draw('page');
            });
            $pagination.append($nextBtn);
        }
    });

    // Real-time Search Handler
    let searchTimeout = null;
    $('#searchPemasokInput').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            tablePemasok.search(this.value).draw();
        }, 250);
    });

    // Prevent default form submit on Enter
    $('#searchPemasokInput').closest('form').on('submit', function(e) {
        e.preventDefault();
        tablePemasok.search($('#searchPemasokInput').val()).draw();
    });

    // Filter Status Handler
    $('#filterPemasokSelect').on('change', function() {
        tablePemasok.draw();
    });
});

function openModalEditPemasok(p) {
    $('#editPemasokHeaderTitle').text('Edit ' + p.nama_pemasok);
    $('#edit_nama_pemasok').val(p.nama_pemasok || '');
    $('#edit_telepon').val(p.telepon || '');
    $('#edit_nama_bank').val(p.nama_bank || '');
    $('#edit_nomor_rekening').val(p.nomor_rekening || '');
    $('#edit_nama_penerima').val(p.nama_penerima || '');
    $('#edit_nama_ewallet').val(p.nama_ewallet || '');
    $('#edit_nomor_ewallet').val(p.nomor_ewallet || '');
    $('#edit_nama_akun_ewallet').val(p.nama_akun_ewallet || '');
    $('#edit_alamat').val(p.alamat || '');

    let url = "{{ url('pemasok') }}/" + p.id;
    $('#formEditPemasok').attr('action', url);
    $('#modalEditPemasok').removeClass('hidden').addClass('flex');
    $('body').addClass('overflow-hidden');
}

function closeModalEditPemasok() {
    $('#modalEditPemasok').addClass('hidden').removeClass('flex');
    $('body').removeClass('overflow-hidden');
}
</script>
@endsection
