@extends('layouts.app')

@section('title', 'Kategori Barang - Stoknesia')

@section('content')
<!-- Page Header Component -->
<x-page-header 
    title="Kategori Barang" 
    subtitle="Pengelompokan jenis dan tipe barang (misal: Router, Switch, Kabel, Aksesoris).">
    <x-slot:actions>
        @can('kelola_barang')
        <button type="button" onclick="openModalTambahKategori()" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5 flex items-center gap-2 cursor-pointer">
            <i class="fa-solid fa-plus text-xs"></i> Tambah Kategori
        </button>
        @endcan
    </x-slot:actions>
</x-page-header>

<!-- Metric Summary Cards -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
    <div class="grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-slate-100">
        <!-- Segment 1: Total Kategori -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-tags"></i>
            </div>
            <div class="min-w-0 flex-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1">TOTAL KATEGORI</span>
                <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ $totalKategori }} <span class="text-xs font-semibold text-slate-500">Kelompok</span>
                </p>
                <span class="text-[11px] text-emerald-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span> Klasifikasi Barang
                </span>
            </div>
        </div>

        <!-- Segment 2: Total Barang Terkategori -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>
            <div class="min-w-0 flex-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1">BARANG TERKATEGORISASI</span>
                <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ $totalBarangTerkategori }} <span class="text-xs font-semibold text-slate-500">Item</span>
                </p>
                <span class="text-[11px] text-indigo-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 shrink-0"></span> Sudah Dikelompokkan
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Search Bar -->
<div class="mb-6 flex justify-between items-center gap-3">
    <div class="relative flex-1 max-w-md">
        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
        <input type="text" id="kategoriSearchInput" placeholder="Cari nama atau kode kategori..." class="w-full pl-9 pr-4 py-2.5 bg-white border border-slate-200/80 rounded-xl text-xs font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 transition-all shadow-xs">
    </div>
</div>

<!-- Table Card (Identik dengan format Master Data Barang) -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
    <div class="w-full overflow-x-auto pb-2">
        <table id="kategoriTable" class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/90 border-b border-slate-200/80">
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap text-center w-14">NO</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">KODE KATEGORI</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">NAMA KATEGORI</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">TOTAL PRODUK</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">DESKRIPSI</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap text-center w-28">AKSI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                <!-- Data loaded via DataTables AJAX -->
            </tbody>
        </table>
    </div>

    <!-- Custom Tailwind Pagination Bar (Identik dengan Barang) -->
    <div id="kategoriTablePagination" class="px-6 py-4 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500 font-medium">
        <div id="kategoriTableInfo">Memuat data kategori...</div>
        <div id="kategoriTablePages" class="flex items-center gap-1"></div>
    </div>
</div>

<!-- Modal Form Kategori (Create / Edit) - Standar Modal Tailwind Seperti Gudang & Barang -->
<div id="modalKategori" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-2xl max-w-md w-full overflow-hidden transform transition-all text-left">
        <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-brand-500/20 text-brand-400 flex items-center justify-center text-xs font-bold border border-brand-500/30">
                    <i class="fa-solid fa-tags"></i>
                </div>
                <div>
                    <h3 class="font-heading font-extrabold text-sm text-white" id="modalKategoriTitle">Tambah Kategori Barang</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Klasifikasikan jenis item inventaris Anda</p>
                </div>
            </div>
            <button type="button" onclick="closeModalKategori()" class="text-slate-400 hover:text-white transition-colors cursor-pointer">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        <form id="formKategori" method="POST" class="p-6 space-y-4 bg-slate-50/70">
            @csrf
            <input type="hidden" name="_method" id="kategoriMethod" value="POST">
            <input type="hidden" id="kategoriId" name="id">

            <div>
                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">
                    Nama Kategori <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="nama_kategori" id="inputNamaKategori" required placeholder="Contoh: Router, Switch, Kabel, Aksesoris" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 transition-all">
            </div>

            <div>
                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">
                    Kode Kategori <span class="text-slate-400 font-semibold normal-case">(Opsional)</span>
                </label>
                <input type="text" name="kode_kategori" id="inputKodeKategori" placeholder="Contoh: RTR, SWC, KBL" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-800 font-mono focus:outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 transition-all uppercase">
            </div>

            <div>
                <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">
                    Deskripsi / Keterangan <span class="text-slate-400 font-semibold normal-case">(Opsional)</span>
                </label>
                <textarea name="deskripsi" id="inputDeskripsi" rows="3" placeholder="Keterangan singkat mengenai kategori ini..." class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-500/10 transition-all resize-none"></textarea>
            </div>

            <div class="pt-3 border-t border-slate-200 flex items-center justify-end gap-2.5">
                <button type="button" onclick="closeModalKategori()" class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 font-semibold text-xs rounded-xl transition-all cursor-pointer">
                    Batal
                </button>
                <button type="submit" id="btnSubmitKategori" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-md shadow-emerald-600/25 transition-all cursor-pointer">
                    Simpan Kategori
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
let kategoriTable;

function openModalTambahKategori() {
    $('#modalKategoriTitle').text('Tambah Kategori Barang');
    $('#formKategori')[0].reset();
    $('#kategoriId').val('');
    $('#kategoriMethod').val('POST');
    $('#modalKategori').removeClass('hidden');
}

function closeModalKategori() {
    $('#modalKategori').addClass('hidden');
}

function editKategori(id) {
    $.get(`/kategori_barang/${id}`, function(res) {
        if (res.success && res.data) {
            $('#modalKategoriTitle').text('Edit Kategori Barang');
            $('#kategoriId').val(res.data.id);
            $('#kategoriMethod').val('PUT');
            $('#inputNamaKategori').val(res.data.nama_kategori);
            $('#inputKodeKategori').val(res.data.kode_kategori || '');
            $('#inputDeskripsi').val(res.data.deskripsi || '');
            $('#modalKategori').removeClass('hidden');
        }
    }).fail(function() {
        alert('Gagal memuat detail kategori barang.');
    });
}

function deleteKategori(id, name) {
    showConfirm({
        title: 'Hapus Kategori?',
        message: `Apakah Anda yakin ingin menghapus kategori "${name}"? Barang yang terhubung ke kategori ini tidak akan terhapus.`,
        okText: 'Ya, Hapus Kategori',
        cancelText: 'Batal',
        type: 'danger',
        icon: 'fa-trash-can',
        onOk: function() {
            $.ajax({
                url: `/kategori_barang/${id}`,
                method: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(res) {
                    kategoriTable.ajax.reload(null, false);
                    if (window.showPremiumSuccess) {
                        window.showPremiumSuccess('Dihapus!', res.message || 'Kategori barang berhasil dihapus.');
                    }
                },
                error: function(xhr) {
                    if (window.showPremiumError) {
                        window.showPremiumError('Gagal!', xhr.responseJSON?.message || 'Gagal menghapus kategori barang.');
                    }
                }
            });
        }
    });
}

$(document).ready(function() {
    $.fn.dataTable.ext.errMode = 'none';

    kategoriTable = $('#kategoriTable').DataTable({
        processing: true,
        serverSide: true,
        dom: 't',
        ajax: {
            url: "{{ route('kategori_barang.data_json') }}",
            type: "GET",
        },
        columns: [
            { data: 'no', name: 'no', className: 'px-5 py-4 text-center font-bold text-slate-500 whitespace-nowrap' },
            { 
                data: 'kode_kategori', 
                name: 'kode_kategori',
                className: 'px-5 py-4 whitespace-nowrap',
                render: function(data) {
                    if (data && data !== '-') {
                        return `<span class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 font-mono text-xs font-bold border border-slate-200">${data}</span>`;
                    }
                    return '<span class="text-slate-400 italic text-xs">-</span>';
                }
            },
            { 
                data: 'nama_kategori', 
                name: 'nama_kategori', 
                className: 'px-5 py-4 font-bold text-slate-900 text-xs' 
            },
            { 
                data: 'total_barang', 
                name: 'total_barang',
                className: 'px-5 py-4 whitespace-nowrap',
                render: function(data) {
                    return `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-800 font-semibold text-xs border border-emerald-200/60">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> ${data} Produk
                    </span>`;
                }
            },
            { 
                data: 'deskripsi', 
                name: 'deskripsi', 
                className: 'px-5 py-4 text-slate-600 text-xs' 
            },
            {
                data: 'id',
                name: 'aksi',
                orderable: false,
                searchable: false,
                className: 'px-5 py-4 text-center whitespace-nowrap',
                render: function(id, type, row) {
                    return `
                        <div class="flex items-center justify-center gap-1.5">
                            @can('kelola_barang')
                            <button type="button" onclick="editKategori(${id})" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 text-[11px] font-bold transition-all shadow-2xs cursor-pointer" title="Edit Kategori">
                                <i class="fa-solid fa-pen-to-square text-xs"></i>
                            </button>
                            <button type="button" onclick="deleteKategori(${id}, '${row.nama_kategori}')" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100/90 hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200/80 hover:border-rose-200 text-[11px] font-bold transition-all shadow-2xs cursor-pointer" title="Hapus Kategori">
                                <i class="fa-solid fa-trash-can text-xs"></i>
                            </button>
                            @endcan
                        </div>
                    `;
                }
            }
        ],
        createdRow: function(row) {
            $(row).addClass('hover:bg-slate-50/80 transition-colors');
        },
        language: {
            zeroRecords: '<div class="p-10 text-center"><div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center mx-auto text-xl mb-2"><i class="fa-solid fa-tags"></i></div><h4 class="font-heading font-extrabold text-slate-900 text-sm">Belum Ada Kategori Barang</h4><p class="text-xs text-slate-500 mt-1">Silakan klik tombol Tambah Kategori di atas untuk menambahkan kelompok barang baru.</p></div>',
            processing: '<div class="py-6 flex items-center justify-center gap-2 text-emerald-700 font-bold text-xs"><i class="fa-solid fa-circle-notch fa-spin text-base"></i> Memuat data kategori...</div>'
        },
        drawCallback: function(settings) {
            const api = this.api();
            const info = api.page.info();
            
            if (info.recordsTotal === 0 || info.recordsDisplay === 0) {
                $('#kategoriTableInfo').text('Tidak ada data kategori');
                $('#kategoriTablePages').empty();
                return;
            }

            const start = info.start + 1;
            const end = info.end;
            const total = info.recordsDisplay;
            $('#kategoriTableInfo').html(`Menampilkan <span class="font-bold text-slate-800">${start}</span> sampai <span class="font-bold text-slate-800">${end}</span> dari <span class="font-bold text-slate-800">${total}</span> kategori`);

            const $pagination = $('#kategoriTablePages');
            $pagination.empty();

            if (info.pages <= 1) return;

            // Previous Button
            const $prevBtn = $(`<button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center border text-xs font-bold transition-all ${info.page > 0 ? 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50 cursor-pointer shadow-2xs' : 'bg-slate-50 border-slate-200/60 text-slate-300 cursor-not-allowed'}" ${info.page === 0 ? 'disabled' : ''}><i class="fa-solid fa-chevron-left text-[10px]"></i></button>`);
            $prevBtn.on('click', function() {
                if (info.page > 0) api.page('previous').draw('page');
            });
            $pagination.append($prevBtn);

            // Page numbers
            for (let i = 0; i < info.pages; i++) {
                const isActive = i === info.page;
                const $pageBtn = $(`<button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-bold transition-all cursor-pointer ${isActive ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 shadow-2xs'}">${i + 1}</button>`);
                $pageBtn.on('click', function() {
                    api.page(i).draw('page');
                });
                $pagination.append($pageBtn);
            }

            // Next Button
            const $nextBtn = $(`<button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center border text-xs font-bold transition-all ${info.page < info.pages - 1 ? 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50 cursor-pointer shadow-2xs' : 'bg-slate-50 border-slate-200/60 text-slate-300 cursor-not-allowed'}" ${info.page >= info.pages - 1 ? 'disabled' : ''}><i class="fa-solid fa-chevron-right text-[10px]"></i></button>`);
            $nextBtn.on('click', function() {
                if (info.page < info.pages - 1) api.page('next').draw('page');
            });
            $pagination.append($nextBtn);
        }
    });

    // Search Handler
    let searchTimeout = null;
    $('#kategoriSearchInput').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            kategoriTable.search(this.value).draw();
        }, 300);
    });

    // Form Submit (AJAX)
    $('#formKategori').on('submit', function(e) {
        e.preventDefault();
        const id = $('#kategoriId').val();
        const isEdit = !!id;
        const url = isEdit ? `/kategori_barang/${id}` : "{{ route('kategori_barang.store') }}";
        const method = isEdit ? 'PUT' : 'POST';

        const submitBtn = $('#btnSubmitKategori');
        submitBtn.prop('disabled', true).text('Menyimpan...');

        $.ajax({
            url: url,
            method: method,
            data: $(this).serialize(),
            success: function(res) {
                submitBtn.prop('disabled', false).text('Simpan Kategori');
                closeModalKategori();
                kategoriTable.ajax.reload(null, false);
                if (window.showPremiumSuccess) {
                    window.showPremiumSuccess('Berhasil!', res.message || 'Kategori barang berhasil disimpan.');
                }
            },
            error: function(xhr) {
                submitBtn.prop('disabled', false).text('Simpan Kategori');
                let errText = 'Terjadi kesalahan saat menyimpan data.';
                if (xhr.responseJSON && xhr.responseJSON.errors) {
                    errText = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    errText = xhr.responseJSON.message;
                }
                if (window.showPremiumError) {
                    window.showPremiumError('Gagal!', errText);
                } else {
                    alert(errText.replace(/<br>/g, '\n'));
                }
            }
        });
    });
});
</script>
@endsection
