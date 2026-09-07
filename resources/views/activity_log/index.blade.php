@extends('layouts.app')

@section('title', 'Log Aktivitas - Stoknesia')

@section('content')
<!-- Page Header Component -->
<x-page-header 
    title="Log Aktivitas Sistem" 
    subtitle="Pantau seluruh riwayat aktivitas penambahan, perubahan, dan penghapusan data di dalam sistem.">
</x-page-header>

<!-- Table Card Component (Full Width Master Table Card) -->
<div class="bg-white dark:bg-slate-800 rounded-2xl border border-slate-200/80 dark:border-slate-700/80 shadow-card overflow-hidden">
    <!-- Search Bar Section -->
    <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-700/50 bg-slate-50/50 dark:bg-slate-900/50 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
            <h3 class="font-heading font-extrabold text-slate-900 dark:text-slate-100 text-sm">Riwayat Aktivitas</h3>
        </div>

        <form onsubmit="return false;" class="relative w-full sm:w-72">
            <input type="text" id="searchActivityLogInput" placeholder="Cari aksi, modul, nama, atau deskripsi..." class="w-full h-9 pl-9 pr-9 bg-white dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-700 dark:text-slate-300 dark:placeholder-slate-500 focus:outline-none focus:border-emerald-500 dark:focus:border-emerald-500 transition-all shadow-2xs">
            <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400 dark:text-slate-500">
                <i class="fa-solid fa-magnifying-glass text-xs"></i>
            </div>
            <button type="button" id="clearSearchActivityLogBtn" class="hidden absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-rose-500 transition-colors">
                <i class="fa-solid fa-circle-xmark text-xs"></i>
            </button>
        </form>
    </div>

    <div class="overflow-x-auto">
        <table id="tabelActivityLog" class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100 dark:border-slate-700/50 bg-slate-50/75 dark:bg-slate-900/50 text-[11px] font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                    <th class="px-5 py-3.5 whitespace-nowrap">WAKTU</th>
                    <th class="px-5 py-3.5 whitespace-nowrap">PENGGUNA</th>
                    <th class="px-5 py-3.5 whitespace-nowrap">AKSI</th>
                    <th class="px-5 py-3.5 whitespace-nowrap">MODUL</th>
                    <th class="px-5 py-3.5">DESKRIPSI AKTIVITAS</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50 text-xs font-medium text-slate-700 dark:text-slate-300">
                <!-- Populated via Server-Side DataTables -->
            </tbody>
        </table>
    </div>

    <!-- Custom Tailwind Pagination Container -->
    <div id="tabelActivityLog_custom_pagination" class="px-6 py-4 border-t border-slate-100 dark:border-slate-700/50 bg-slate-50/50 dark:bg-slate-900/50 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div id="activityLogInfo" class="text-xs font-medium text-slate-500 dark:text-slate-400">
            Memuat data log aktivitas...
        </div>
        <div id="activityLogPages" class="flex items-center gap-1.5">
            <!-- Page buttons dynamically rendered -->
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $.fn.dataTable.ext.errMode = 'none';

    window.tableActivityLog = $('#tabelActivityLog').DataTable({
        processing: true,
        serverSide: true,
        ordering: false,
        pageLength: 15,
        dom: 't',
        ajax: {
            url: "{{ route('activity_log.data_json') }}",
            type: "GET",
            error: function(xhr, error, code) {
                console.error("AJAX Activity Log error:", error, code, xhr.responseText);
            }
        },
        columns: [
            { data: 0, className: 'px-5 py-4 whitespace-nowrap align-top' },
            { data: 1, className: 'px-5 py-4 whitespace-nowrap align-top' },
            { data: 2, className: 'px-5 py-4 whitespace-nowrap align-top' },
            { data: 3, className: 'px-5 py-4 whitespace-nowrap align-top' },
            { data: 4, className: 'px-5 py-4 align-top' }
        ],
        createdRow: function(row, data, dataIndex) {
            $(row).addClass('hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors');
        },
        language: {
            zeroRecords: '<div class="p-10 text-center text-slate-400"><div class="max-w-xs mx-auto text-center space-y-2"><div class="w-12 h-12 rounded-2xl bg-slate-50 dark:bg-slate-800 text-slate-400 border border-slate-200 dark:border-slate-700 flex items-center justify-center mx-auto text-xl"><i class="fa-solid fa-clock-rotate-left"></i></div><h4 class="font-heading font-extrabold text-slate-900 dark:text-slate-100 text-sm">Belum Ada Riwayat Aktivitas</h4><p class="text-xs text-slate-500 dark:text-slate-400">Tidak ditemukan log aktivitas yang sesuai dengan pencarian Anda.</p></div></div>',
            processing: '<div class="py-6 flex items-center justify-center gap-2 text-emerald-600 dark:text-emerald-400 font-bold text-xs"><i class="fa-solid fa-circle-notch fa-spin text-base"></i> Memuat riwayat aktivitas...</div>'
        },
        drawCallback: function(settings) {
            const api = this.api();
            const info = api.page.info();
            
            if (info.recordsTotal === 0 || info.recordsDisplay === 0) {
                $('#activityLogInfo').text('Tidak ada riwayat aktivitas');
                $('#activityLogPages').empty();
                return;
            }

            const start = info.start + 1;
            const end = info.end;
            const total = info.recordsDisplay;
            $('#activityLogInfo').html(`Menampilkan <span class="font-bold text-slate-800 dark:text-slate-200">${start}</span> sampai <span class="font-bold text-slate-800 dark:text-slate-200">${end}</span> dari <span class="font-bold text-slate-800 dark:text-slate-200">${total}</span> aktivitas`);

            const $pagination = $('#activityLogPages');
            $pagination.empty();

            if (info.pages <= 1) {
                return;
            }

            // Prev Button
            const $prevBtn = $(`<button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center border text-xs font-bold transition-all ${info.page > 0 ? 'bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 cursor-pointer shadow-2xs' : 'bg-slate-50 dark:bg-slate-800/50 border-slate-200/60 dark:border-slate-700/50 text-slate-300 dark:text-slate-600 cursor-not-allowed'}" ${info.page === 0 ? 'disabled' : ''}><i class="fa-solid fa-chevron-left text-[10px]"></i></button>`);
            $prevBtn.on('click', function() {
                if (info.page > 0) api.page('previous').draw('page');
            });
            $pagination.append($prevBtn);

            // Page Numbers: Stable algorithm (up to 8 pages shows all page numbers without any disappearing!)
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
                    const $pageBtn = $(`<button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-bold transition-all cursor-pointer ${isActive ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 shadow-2xs'}">${item + 1}</button>`);
                    $pageBtn.on('click', function() {
                        api.page(item).draw('page');
                    });
                    $pagination.append($pageBtn);
                }
            });

            // Next Button
            const $nextBtn = $(`<button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center border text-xs font-bold transition-all ${info.page < info.pages - 1 ? 'bg-white dark:bg-slate-800 border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-700 cursor-pointer shadow-2xs' : 'bg-slate-50 dark:bg-slate-800/50 border-slate-200/60 dark:border-slate-700/50 text-slate-300 dark:text-slate-600 cursor-not-allowed'}" ${info.page >= info.pages - 1 ? 'disabled' : ''}><i class="fa-solid fa-chevron-right text-[10px]"></i></button>`);
            $nextBtn.on('click', function() {
                if (info.page < info.pages - 1) api.page('next').draw('page');
            });
            $pagination.append($nextBtn);
        }
    });

    // Real-time Search Handler with debounce
    let searchTimeout = null;
    $('#searchActivityLogInput').on('input', function() {
        const val = this.value;
        if (val.trim() !== '') {
            $('#clearSearchActivityLogBtn').removeClass('hidden');
        } else {
            $('#clearSearchActivityLogBtn').addClass('hidden');
        }

        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            window.tableActivityLog.search(val).draw();
        }, 300);
    });

    $('#clearSearchActivityLogBtn').on('click', function() {
        $('#searchActivityLogInput').val('').trigger('input').focus();
    });
});
</script>
@endsection
