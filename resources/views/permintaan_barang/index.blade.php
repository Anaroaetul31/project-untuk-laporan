@extends('layouts.app')

@section('title', 'Permintaan Barang (Eksternal) - Stoknesia')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <x-page-header title="Permintaan Barang Eksternal" subtitle="Daftar permintaan barang dari aplikasi teknisi">
        <x-slot:actions>
            {{-- No specific add button since data comes from API --}}
        </x-slot>
    </x-page-header>

    <!-- Standard Search & Filter (Identical to all other menus) -->
    <x-search-filter 
        action="{{ route('permintaan_barang.index') }}"
        searchId="searchInput"
        filterId="statusFilter"
        placeholder="Cari kode permintaan, referensi, wilayah, gudang..."
        filterLabel="Filter Status"
        allLabel="Semua Status"
        :options="[
            'Menunggu' => 'Menunggu',
            'Diproses PO' => 'Diproses PO',
            'Dikirim' => 'Dikirim',
            'Ditolak' => 'Ditolak'
        ]"
    />

    <!-- Content Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm mb-8 relative z-10 overflow-hidden">
        <!-- Header Tabel -->
        <div class="px-5 py-3.5 border-b border-slate-100 bg-slate-50/50 rounded-t-2xl flex items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                <h3 class="font-heading font-bold text-slate-900 text-sm">Daftar Permintaan</h3>
            </div>
            <div class="text-xs text-slate-500 font-medium">Total: <span class="font-bold text-slate-800">{{ $totalPermintaan }}</span> Permintaan</div>
        </div>

        <div class="p-0 overflow-x-auto">
            <table id="tabelPermintaanBarang" class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/90 border-b border-slate-200/80">
                        <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap w-16">NO <i class="fa-solid fa-sort ml-1 text-slate-300"></i></th>
                        <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">Kode Permintaan <i class="fa-solid fa-sort ml-1 text-slate-300"></i></th>
                        <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">Tanggal <i class="fa-solid fa-sort ml-1 text-slate-300"></i></th>
                        <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">Ref Pemasangan <i class="fa-solid fa-sort ml-1 text-slate-300"></i></th>
                        <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">Gudang / Wilayah</th>
                        <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">Status <i class="fa-solid fa-sort ml-1 text-slate-300"></i></th>
                        <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 text-center whitespace-nowrap w-24">Aksi</th>
                    </tr>
                </thead>
                <tbody id="table-body" class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                </tbody>
            </table>
        </div>

        <!-- Custom Tailwind Pagination Container -->
        <div id="tabelPermintaanBarang_custom_pagination" class="px-6 py-4 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div id="permintaanBarangTableInfo" class="text-xs font-medium text-slate-500">
                Memuat data permintaan barang...
            </div>
            <div id="permintaanBarangTablePages" class="flex items-center gap-1.5">
                <!-- Page buttons dynamically rendered -->
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    // Helper: tampilkan pesan kegagalan pada area info (agar tidak "stuck" di teks loading).
    function tampilkanErrorPermintaan(xhr) {
        let pesan;
        const status = xhr ? xhr.status : 0;

        if (status === 403) {
            pesan = 'Akses ditolak (403). Anda tidak memiliki izin melihat permintaan barang.';
        } else if (status === 401 || status === 419) {
            pesan = 'Sesi berakhir. Silakan muat ulang halaman dan masuk kembali.';
        } else if (status === 0) {
            pesan = 'Tidak dapat menghubungi server. Periksa koneksi lalu muat ulang halaman.';
        } else if (status >= 500) {
            pesan = 'Terjadi kesalahan server (status ' + status + '). Silakan coba lagi.';
        } else if (status === 200) {
            // 200 tapi bukan JSON => kemungkinan diarahkan ke halaman login (sesi kedaluwarsa).
            pesan = 'Sesi berakhir / respons tidak valid. Silakan muat ulang halaman dan masuk kembali.';
        } else {
            pesan = 'Gagal memuat data permintaan barang (status ' + status + '). Silakan muat ulang halaman.';
        }

        $('#permintaanBarangTableInfo').html(
            '<span class="inline-flex items-center gap-1.5 text-rose-600 font-semibold"><i class="fa-solid fa-triangle-exclamation"></i> ' + pesan + '</span>'
        );
        $('#permintaanBarangTablePages').empty();
    }

    $(document).ready(function() {
        $.fn.dataTable.ext.errMode = 'none';

        window.tablePermintaanBarang = $('#tabelPermintaanBarang').DataTable({
            processing: true,
            serverSide: true,
            order: [[2, 'desc']], // order by tanggal desc
            dom: 't',
            ajax: {
                url: "{{ route('permintaan_barang.data_json') }}",
                type: "GET",
                dataType: 'json',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                data: function(d) {
                    d.status = $('#statusFilter').val() || '';
                },
                dataFilter: function(data) {
                    // Deteksi bila server mengembalikan HTML (mis. redirect ke halaman login)
                    // alih-alih JSON. Lempar error agar ditangani oleh handler error di bawah,
                    // sehingga teks loading tidak "stuck".
                    if (typeof data === 'string' && data.replace(/^\s+/, '').substr(0, 1) === '<') {
                        console.error('Permintaan Barang: server mengembalikan HTML, bukan JSON.');
                        throw new Error('Permintaan Barang: respons bukan JSON (kemungkinan diarahkan ke halaman login).');
                    }
                    return data;
                },
                error: function(xhr, error, code) {
                    console.error("AJAX Permintaan Barang error:", error, code, xhr ? xhr.responseText : '');
                    // Bila parse gagal (status 200 & respons HTML), tampilkan sebagai sesi berakhir.
                    if (xhr && xhr.status === 200) {
                        tampilkanErrorPermintaan({ status: 200 });
                    } else {
                        tampilkanErrorPermintaan(xhr);
                    }
                }
            },
            columns: [
                { 
                    data: 0, 
                    orderable: false, 
                    searchable: false, 
                    className: 'px-5 py-4 text-slate-800 font-extrabold text-sm w-16',
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                { data: 1, name: 'kode_permintaan', className: 'px-5 py-4' },
                { data: 2, name: 'tanggal_permintaan', className: 'px-5 py-4' },
                { data: 3, name: 'referensi_pemasangan_id', className: 'px-5 py-4' },
                { data: 4, name: 'id', orderable: false, searchable: false, className: 'px-5 py-4' },
                { data: 5, name: 'status', className: 'px-5 py-4' },
                { data: 6, name: 'id', orderable: false, searchable: false, className: 'px-5 py-4 whitespace-nowrap text-center' }
            ],
            createdRow: function(row, data, dataIndex) {
                $(row).addClass('hover:bg-slate-50/70 transition-colors group');
            },
            language: {
                zeroRecords: '<div class="px-5 py-12 text-center text-slate-500"><div class="flex flex-col items-center justify-center gap-3"><div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-2"><i class="fa-solid fa-inbox text-2xl"></i></div><p class="font-medium text-slate-600">Tidak ada permintaan barang.</p><p class="text-sm text-slate-400">Data permintaan dari aplikasi eksternal akan muncul di sini.</p></div></div>',
                processing: '<div class="py-6 flex items-center justify-center gap-2 text-emerald-700 font-bold text-xs"><i class="fa-solid fa-circle-notch fa-spin text-base"></i> Memuat data permintaan barang...</div>'
            },
            drawCallback: function(settings) {
                const api = this.api();
                const info = api.page.info();
                
                if (info.recordsTotal === 0 || info.recordsDisplay === 0) {
                    $('#permintaanBarangTableInfo').text('Tidak ada data permintaan barang');
                    $('#permintaanBarangTablePages').empty();
                    return;
                }

                const start = info.start + 1;
                const end = info.end;
                const total = info.recordsDisplay;
                $('#permintaanBarangTableInfo').html(`Menampilkan <span class="font-bold text-slate-800">${start}</span> sampai <span class="font-bold text-slate-800">${end}</span> dari <span class="font-bold text-slate-800">${total}</span> permintaan`);

                const $pagination = $('#permintaanBarangTablePages');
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

        // Real-time Search & Filters Handler
        let searchTimeout = null;
        $('#searchInput').on('input', function() {
            clearTimeout(searchTimeout);
            const val = this.value;
            searchTimeout = setTimeout(() => {
                window.tablePermintaanBarang.search(val).draw();
            }, 300);
        });

        // Cegah reload halaman penuh saat menekan Enter di kolom pencarian.
        $('#searchInput').closest('form').on('submit', function(e) {
            e.preventDefault();
            window.tablePermintaanBarang.search($('#searchInput').val()).draw();
        });

        // Filter status via AJAX (bukan full-page reload).
        // Komponen x-search-filter merender onchange bawaan (this.form.submit()),
        // jadi kita override agar tidak reload halaman.
        const statusFilterEl = document.getElementById('statusFilter');
        if (statusFilterEl) {
            statusFilterEl.removeAttribute('onchange');
        }
        $('#statusFilter').on('change', function() {
            window.tablePermintaanBarang.ajax.reload();
        });
    });
</script>
@endsection
