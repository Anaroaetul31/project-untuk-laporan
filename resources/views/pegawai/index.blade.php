@extends('layouts.app')

@section('title', 'Data Pegawai - Stoknesia')

@section('content')

{{-- Page Header --}}
<x-page-header
    title="Data Pegawai"
    subtitle="Kelola akun, jabatan (role), dan hak akses seluruh karyawan."
    badge="MANAJEMEN SDM">
    <x-slot:actions>
        <div class="flex items-center gap-2">
            <!-- Tombol Kelola Excel (Buka Modal) -->
            <button type="button" onclick="document.getElementById('excelModal').classList.remove('hidden')" class="px-5 py-2.5 bg-white hover:bg-slate-50 text-slate-700 font-extrabold text-xs uppercase tracking-wider rounded-xl shadow-xs transition-all transform flex items-center gap-2 border border-slate-200 cursor-pointer">
                <i class="fa-solid fa-file-excel text-emerald-600 text-xs"></i> Kelola Excel
            </button>

            <a href="{{ route('pegawai.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
                <i class="fa-solid fa-plus text-xs"></i> Tambah Pegawai
            </a>
        </div>
    </x-slot:actions>
</x-page-header>

{{-- Summary Stats --}}

<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-6">
    <div class="grid grid-cols-2 lg:grid-cols-4 divide-x divide-slate-100">
        <div class="p-4 sm:p-5 flex items-center gap-3 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-users"></i>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-tight block mb-0.5">TOTAL PEGAWAI</span>
                <p class="font-heading font-extrabold text-xl text-slate-900 leading-tight">{{ $totalPegawai }} <span class="text-xs font-semibold text-slate-500">Orang</span></p>
            </div>
        </div>
        <div class="p-4 sm:p-5 flex items-center gap-3 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-tight block mb-0.5">AKTIF</span>
                <p class="font-heading font-extrabold text-xl text-slate-900 leading-tight">{{ $totalAktif }} <span class="text-xs font-semibold text-slate-500">Orang</span></p>
            </div>
        </div>
        <div class="p-4 sm:p-5 flex items-center gap-3 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-700 border border-rose-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-circle-xmark"></i>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-tight block mb-0.5">NON-AKTIF</span>
                <p class="font-heading font-extrabold text-xl text-slate-900 leading-tight">{{ $totalNonaktif }} <span class="text-xs font-semibold text-slate-500">Orang</span></p>
            </div>
        </div>
        <div class="p-4 sm:p-5 flex items-center gap-3 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-700 border border-sky-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-location-dot"></i>
            </div>
            <div>
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-tight block mb-0.5">WILAYAH</span>
                <p class="font-heading font-extrabold text-xl text-slate-900 leading-tight">{{ $totalWilayah }} <span class="text-xs font-semibold text-slate-500">Cabang</span></p>
            </div>
        </div>
    </div>
</div>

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

{{-- Search & Filter --}}
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs px-5 py-4 mb-5 flex flex-col sm:flex-row sm:items-center gap-3">
    <div class="relative flex-1 max-w-sm">
        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
        <input type="search" id="searchPegawai" placeholder="Cari nama, email, atau username..."
            class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all placeholder:text-slate-400">
    </div>
    @php
        $rolesList = \Spatie\Permission\Models\Role::orderBy('name')->get();
    @endphp
    <select id="filterRole" class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-600 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all">
        <option value="">Semua Jabatan</option>
        @foreach($rolesList as $r)
            <option value="{{ $r->name }}">{{ $r->name }}</option>
        @endforeach
    </select>
    <select id="filterStatus" class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-600 focus:outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition-all">
        <option value="">Semua Status</option>
        <option value="aktif">Aktif</option>
        <option value="nonaktif">Non-Aktif</option>
    </select>
</div>

{{-- Main Table --}}
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
    <div class="w-full overflow-x-auto">
        <table class="w-full text-left border-collapse" id="tabelPegawai">
            <thead>
                <tr class="bg-slate-50/90 border-b border-slate-200/80">
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap w-12">#</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">Profil Pegawai</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">Jabatan</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">Wilayah Pelayanan</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">Alamat</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">Status</th>
                    <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
            </tbody>
        </table>
    </div>
    <!-- Custom Tailwind Pagination Container -->
    <div id="tabelPegawai_custom_pagination" class="px-6 py-4 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div id="pegawaiTableInfo" class="text-xs font-medium text-slate-500">
            Memuat data pegawai...
        </div>
        <div id="pegawaiTablePages" class="flex items-center gap-1.5">
            <!-- Page buttons dynamically rendered -->
        </div>
    </div>
</div>

{{-- Excel Modal (Premium Redesign - Scaled Down) --}}
<div id="excelModal" class="fixed inset-0 z-[100] hidden">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="document.getElementById('excelModal').classList.add('hidden')"></div>
    <div class="fixed inset-0 z-10 flex items-center justify-center p-4">
        <div class="bg-white rounded-[1.5rem] shadow-2xl w-full max-w-2xl overflow-hidden transform transition-all">
            <!-- Header -->
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-50 to-emerald-100 text-emerald-600 flex items-center justify-center text-xl shadow-inner border border-emerald-200">
                        <i class="fa-solid fa-file-excel"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-800 font-heading">Kelola Data Excel</h3>
                        <p class="text-xs text-slate-500 font-medium mt-0.5">Unduh format atau impor data pegawai secara massal.</p>
                    </div>
                </div>
                <button type="button" onclick="document.getElementById('excelModal').classList.add('hidden')" class="w-9 h-9 rounded-full bg-slate-50 text-slate-400 hover:text-rose-500 hover:bg-rose-50 flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-xmark text-base"></i>
                </button>
            </div>
            
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5 bg-slate-50/50">
                
                <!-- Section: Unduh -->
                <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group flex flex-col">
                    <div class="absolute -right-6 -top-6 w-28 h-28 bg-emerald-50 rounded-full opacity-50 group-hover:scale-[2] transition-transform duration-700 ease-out"></div>
                    <div class="relative z-10 flex flex-col h-full">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-lg mb-4 shadow-inner">
                            <i class="fa-solid fa-download"></i>
                        </div>
                        <h4 class="font-extrabold text-slate-800 text-base mb-1.5">1. Unduh Format</h4>
                        <p class="text-xs text-slate-500 leading-relaxed mb-6 flex-1">Unduh data pegawai saat ini beserta format Excel standar yang wajib digunakan untuk mengisi data secara massal.</p>
                        <a href="{{ route('pegawai.export') }}" class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-emerald-600/20 transition-all transform hover:-translate-y-0.5 flex items-center justify-center gap-2 mt-auto">
                            <i class="fa-solid fa-cloud-arrow-down"></i> Unduh File Excel
                        </a>
                    </div>
                </div>

                <!-- Section: Impor -->
                <div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden group flex flex-col">
                    <div class="absolute -right-6 -top-6 w-28 h-28 bg-blue-50 rounded-full opacity-50 group-hover:scale-[2] transition-transform duration-700 ease-out"></div>
                    <div class="relative z-10 flex flex-col h-full">
                        <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-lg mb-4 shadow-inner">
                            <i class="fa-solid fa-upload"></i>
                        </div>
                        <h4 class="font-extrabold text-slate-800 text-base mb-1.5">2. Impor Data</h4>
                        <p class="text-xs text-slate-500 leading-relaxed mb-6 flex-1">Unggah kembali file Excel yang telah Anda isi dengan data pegawai baru sesuai dengan format standar.</p>
                        
                        <form action="{{ route('pegawai.import') }}" method="POST" enctype="multipart/form-data" class="w-full flex flex-col gap-2.5 mt-auto">
                            @csrf
                            <div class="relative w-full">
                                <input type="file" name="file" id="fileInput" accept=".xlsx,.xls" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20" onchange="document.getElementById('fileName').textContent = this.files[0] ? this.files[0].name : 'Pilih file excel...'; document.getElementById('fileName').classList.add('text-blue-700')">
                                <div class="w-full py-3 px-3.5 bg-slate-50 border-2 border-slate-200 border-dashed rounded-xl flex items-center justify-center gap-2 text-slate-500 group-hover:border-blue-400 group-hover:bg-blue-50/50 transition-colors z-10 relative shadow-inner">
                                    <i class="fa-solid fa-paperclip text-sm"></i>
                                    <span id="fileName" class="text-xs font-bold truncate max-w-[160px]">Pilih file excel...</span>
                                </div>
                            </div>
                            <button type="submit" class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-blue-600/20 transition-all transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                                <i class="fa-solid fa-cloud-arrow-up"></i> Proses Impor
                            </button>
                        </form>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $.fn.dataTable.ext.errMode = 'none';

        window.tablePegawai = $('#tabelPegawai').DataTable({
            processing: true,
            serverSide: true,
            order: [[1, 'asc']], // order name ascending by default
            dom: 't',
            ajax: {
                url: "{{ route('pegawai.data_json') }}",
                type: "GET",
                data: function(d) {
                    d.role = $('#filterRole').val();
                    d.status = $('#filterStatus').val();
                },
                error: function(xhr, error, code) {
                    console.error("AJAX Pegawai error:", error, code, xhr.responseText);
                }
            },
            columns: [
                { 
                    data: 0, 
                    orderable: false, 
                    searchable: false, 
                    className: 'px-5 py-4 text-slate-400 font-mono font-bold text-[11px]',
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                { data: 1, name: 'name', className: 'px-5 py-4' },
                { data: 2, name: 'id', orderable: false, searchable: false, className: 'px-5 py-4 whitespace-nowrap' }, // role display is complex
                { data: 3, name: 'wilayah_pelayanan_id', className: 'px-5 py-4 whitespace-nowrap' },
                { data: 4, name: 'alamat', className: 'px-5 py-4 min-w-[140px] max-w-[200px]' },
                { data: 5, name: 'status', className: 'px-5 py-4 whitespace-nowrap' },
                { data: 6, name: 'id', orderable: false, searchable: false, className: 'px-5 py-4 whitespace-nowrap' }
            ],
            createdRow: function(row, data, dataIndex) {
                $(row).addClass('hover:bg-slate-50/80 transition-colors pegawai-row');
            },
            language: {
                zeroRecords: '<div class="px-5 py-14 text-center"><div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 border border-slate-200 flex items-center justify-center text-2xl mx-auto mb-3"><i class="fa-solid fa-users-slash"></i></div><h4 class="font-heading font-extrabold text-slate-900 text-sm mb-1">Belum Ada Data Pegawai</h4><p class="text-xs text-slate-500">Silakan tambahkan pegawai baru menggunakan tombol di atas, atau sesuaikan filter pencarian.</p></div>',
                processing: '<div class="py-6 flex items-center justify-center gap-2 text-emerald-700 font-bold text-xs"><i class="fa-solid fa-circle-notch fa-spin text-base"></i> Memuat data pegawai...</div>'
            },
            drawCallback: function(settings) {
                const api = this.api();
                const info = api.page.info();
                
                if (info.recordsTotal === 0 || info.recordsDisplay === 0) {
                    $('#pegawaiTableInfo').text('Tidak ada data pegawai');
                    $('#pegawaiTablePages').empty();
                    return;
                }

                const start = info.start + 1;
                const end = info.end;
                const total = info.recordsDisplay;
                $('#pegawaiTableInfo').html(`Menampilkan <span class="font-bold text-slate-800">${start}</span> sampai <span class="font-bold text-slate-800">${end}</span> dari <span class="font-bold text-slate-800">${total}</span> pegawai`);

                const $pagination = $('#pegawaiTablePages');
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
        $('#searchPegawai').on('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                window.tablePegawai.search(this.value).draw();
            }, 300);
        });

        $('#filterRole').on('change', function() {
            window.tablePegawai.draw();
        });

        $('#filterStatus').on('change', function() {
            window.tablePegawai.draw();
        });
    });
</script>
@endsection
