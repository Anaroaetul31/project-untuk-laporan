@extends('layouts.app')

@section('title', 'Manajemen Jabatan (Role) - Stoknesia')

@section('content')

<x-page-header
    title="Manajemen Jabatan"
    subtitle="Kelola role beserta hak akses (permissions) yang dimiliki oleh masing-masing jabatan."
    badge="PENGATURAN AKSES">
    <x-slot:actions>
        <button type="button" onclick="document.getElementById('modalTambahJabatan').classList.remove('hidden')" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5 flex items-center gap-2 cursor-pointer">
            <i class="fa-solid fa-plus text-xs"></i> Tambah Jabatan Baru
        </button>
    </x-slot:actions>
</x-page-header>

{{-- Flash Messages --}}
@if(session('success'))
<div class="mb-5 flex items-center gap-3 px-4 py-3.5 bg-emerald-50 border border-emerald-200/80 text-emerald-800 rounded-xl text-sm font-semibold">
    <i class="fa-solid fa-circle-check text-emerald-500"></i>
    {{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="mb-5 flex items-center gap-3 px-4 py-3.5 bg-rose-50 border border-rose-200/80 text-rose-800 rounded-xl text-sm font-semibold">
    <i class="fa-solid fa-triangle-exclamation text-rose-500"></i>
    {{ session('error') }}
</div>
@endif

    <div class="p-5 bg-white/80 backdrop-blur-sm flex items-center justify-between flex-wrap gap-3">
        <form onsubmit="return false;" class="flex items-center gap-2 w-full max-w-sm">
            <div class="relative flex-1 w-full">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="search" id="searchInput" placeholder="Cari jabatan..." class="w-full pl-9 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all font-medium text-slate-700">
            </div>
        </form>
    </div>

<div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm mb-8 overflow-hidden">
    <div class="w-full overflow-x-auto">
        <table id="tabelJabatan" class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white border-b border-slate-100">
                    <th class="px-6 py-4 text-[11px] font-extrabold uppercase tracking-widest text-slate-600 whitespace-nowrap w-16">NO <i class="fa-solid fa-sort ml-1 text-slate-300"></i></th>
                    <th class="px-6 py-4 text-[11px] font-extrabold uppercase tracking-widest text-slate-600 whitespace-nowrap">NAMA JABATAN <i class="fa-solid fa-sort ml-1 text-slate-300"></i></th>
                    <th class="px-6 py-4 text-[11px] font-extrabold uppercase tracking-widest text-slate-600 whitespace-nowrap">JUMLAH PERMISSION</th>
                    <th class="px-6 py-4 text-[11px] font-extrabold uppercase tracking-widest text-slate-600 whitespace-nowrap">GUARD <i class="fa-solid fa-sort ml-1 text-slate-300"></i></th>
                    <th class="px-6 py-4 text-[11px] font-extrabold uppercase tracking-widest text-slate-600 whitespace-nowrap text-center">AKSI</th>
                </tr>
            </thead>
            <tbody id="table-body" class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
            </tbody>
        </table>
    </div>
    <!-- Custom Tailwind Pagination Container -->
    <div id="tabelJabatan_custom_pagination" class="px-6 py-4 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div id="jabatanTableInfo" class="text-xs font-medium text-slate-500">
            Memuat data jabatan...
        </div>
        <div id="jabatanTablePages" class="flex items-center gap-1.5">
            <!-- Page buttons dynamically rendered -->
        </div>
    </div>
</div>

<!-- Modal Tambah Jabatan -->
<div id="modalTambahJabatan" class="fixed inset-0 z-[100] bg-slate-900/60 backdrop-blur-sm hidden flex flex-col items-center justify-center p-4 transition-all duration-300 whitespace-normal text-left">
    <div class="bg-white rounded-3xl shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-y-auto transform scale-100 transition-all">
        <form action="{{ route('jabatan.store') }}" method="POST">
            @csrf
            
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white z-10">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center border border-amber-100/50">
                        <i class="fa-solid fa-plus"></i>
                    </div>
                    <div>
                        <h3 class="font-heading font-extrabold text-slate-800 text-lg leading-tight">Tambah Jabatan Baru</h3>
                        <p class="text-xs text-slate-500 font-medium">Buat role baru dan tentukan hak aksesnya</p>
                    </div>
                </div>
                <button type="button" onclick="document.getElementById('modalTambahJabatan').classList.add('hidden')" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-50 text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition-colors cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            
            <div class="p-6 sm:p-8">
                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700">
                        <div class="flex items-center gap-2 font-bold mb-2">
                            <i class="fa-solid fa-triangle-exclamation"></i> Terdapat Kesalahan:
                        </div>
                        <ul class="list-disc list-inside text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-6">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nama Jabatan <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-slate-400" placeholder="Contoh: Supervisor Lapangan">
                </div>

                <!-- Hak Akses (Permissions) -->
                <div>
                    <div class="flex items-center justify-between border-b border-slate-200 pb-2 mb-4">
                        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Hak Akses (Permissions)</h3>
                    </div>
                    
                    @php
                        $groupedPermissions = [
                            'Master Data' => ['view_barang', 'kelola_barang', 'view_kategori_barang', 'kelola_kategori_barang', 'edit_barang', 'view_pemasok', 'kelola_pemasok', 'view_gudang', 'kelola_gudang', 'kelola_wilayah'],
                            'Pengadaan & Invoice' => ['view_po', 'buat_po', 'edit_po', 'hapus_po', 'approve_po', 'view_faktur', 'kelola_faktur', 'edit_supplier_invoice'],
                            'Gudang & Aset' => ['view_transaksi_gudang', 'kelola_transaksi_gudang', 'terima_barang', 'view_pengajuan_transfer', 'kelola_pengajuan_transfer', 'view_aset', 'kelola_aset'],
                            'Administrasi & Laporan' => ['lihat_laporan', 'view_pegawai', 'kelola_pegawai', 'lihat_log_aktivitas', 'kelola_wilayah_pelayanan'],
                            'Pengaturan Akses' => ['kelola_jabatan', 'kelola_permission']
                        ];
                        
                        $groupedFlat = collect($groupedPermissions)->flatten()->toArray();
                        $otherPermissions = $permissions->filter(function($p) use ($groupedFlat) {
                            return !in_array($p->name, $groupedFlat);
                        });
                        
                        if($otherPermissions->count() > 0) {
                            $groupedPermissions['Lainnya'] = $otherPermissions->pluck('name')->toArray();
                        }
                    @endphp

                    <div class="space-y-6 max-h-[50vh] overflow-y-auto pr-2 custom-scrollbar">
                        @foreach($groupedPermissions as $groupName => $perms)
                            @php
                                $groupPerms = $permissions->whereIn('name', $perms);
                            @endphp
                            
                            @if($groupPerms->count() > 0)
                            <div>
                                <h4 class="text-xs font-extrabold text-emerald-700 bg-emerald-50 border border-emerald-100 px-3 py-1.5 rounded-lg inline-flex uppercase tracking-wider mb-3 shadow-2xs">{{ $groupName }}</h4>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                                    @foreach($groupPerms as $permission)
                                        <label class="flex items-start gap-3 p-3 border border-slate-200 rounded-xl bg-slate-50 hover:bg-slate-100 hover:border-emerald-200 cursor-pointer transition-all">
                                            <div class="pt-0.5">
                                                <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" 
                                                    class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500 transition-all"
                                                    {{ is_array(old('permissions')) && in_array($permission->name, old('permissions')) ? 'checked' : '' }}>
                                            </div>
                                            <div>
                                                <span class="block text-sm font-bold text-slate-700">{{ $permission->name }}</span>
                                                <span class="text-[10px] font-extrabold uppercase text-slate-400 bg-white px-1.5 py-0.5 rounded border border-slate-200 mt-1 inline-block">{{ $permission->guard_name }}</span>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
            
            <div class="px-6 sm:px-8 py-5 border-t border-slate-100 bg-slate-50 flex items-center justify-end gap-3 sticky bottom-0">
                <button type="button" onclick="document.getElementById('modalTambahJabatan').classList.add('hidden')" class="px-5 py-2.5 text-sm font-bold text-slate-600 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 hover:text-slate-800 transition-colors shadow-sm cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 text-sm font-bold text-white bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 rounded-xl shadow-md shadow-emerald-500/20 transition-all transform hover:-translate-y-0.5 flex items-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-check"></i> Simpan Jabatan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $.fn.dataTable.ext.errMode = 'none';

        window.tableJabatan = $('#tabelJabatan').DataTable({
            processing: true,
            serverSide: true,
            order: [[1, 'asc']], // order by name asc
            dom: 't',
            ajax: {
                url: "{{ route('jabatan.data_json') }}",
                type: "GET",
                error: function(xhr, error, code) {
                    console.error("AJAX Jabatan error:", error, code, xhr.responseText);
                }
            },
            columns: [
                { 
                    data: 0, 
                    orderable: false, 
                    searchable: false, 
                    className: 'px-6 py-4 text-slate-800 font-extrabold text-sm w-16',
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                { data: 1, name: 'name', className: 'px-6 py-4' },
                { data: 2, name: 'id', orderable: false, searchable: false, className: 'px-6 py-4' },
                { data: 3, name: 'guard_name', className: 'px-6 py-4' },
                { data: 4, name: 'id', orderable: false, searchable: false, className: 'px-6 py-4 whitespace-nowrap text-center' }
            ],
            createdRow: function(row, data, dataIndex) {
                $(row).addClass('hover:bg-slate-50/50 transition-colors border-b border-slate-50 last:border-0');
            },
            language: {
                zeroRecords: '<div class="px-5 py-14 text-center"><div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 border border-slate-200 flex items-center justify-center text-2xl mx-auto mb-3"><i class="fa-solid fa-users-slash"></i></div><h4 class="font-heading font-extrabold text-slate-900 text-sm mb-1">Belum Ada Data Jabatan</h4></div>',
                processing: '<div class="py-6 flex items-center justify-center gap-2 text-emerald-700 font-bold text-xs"><i class="fa-solid fa-circle-notch fa-spin text-base"></i> Memuat data jabatan...</div>'
            },
            drawCallback: function(settings) {
                const api = this.api();
                const info = api.page.info();
                
                if (info.recordsTotal === 0 || info.recordsDisplay === 0) {
                    $('#jabatanTableInfo').text('Tidak ada data jabatan');
                    $('#jabatanTablePages').empty();
                    return;
                }

                const start = info.start + 1;
                const end = info.end;
                const total = info.recordsDisplay;
                $('#jabatanTableInfo').html(`Menampilkan <span class="font-bold text-slate-800">${start}</span> sampai <span class="font-bold text-slate-800">${end}</span> dari <span class="font-bold text-slate-800">${total}</span> jabatan`);

                const $pagination = $('#jabatanTablePages');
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

                // Page Numbers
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
        $('#searchInput').on('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                window.tableJabatan.search(this.value).draw();
            }, 300);
        });

        @if($errors->any())
            // Reopen modal if there are validation errors
            document.getElementById('modalTambahJabatan').classList.remove('hidden');
        @endif
    });
</script>
@endsection
