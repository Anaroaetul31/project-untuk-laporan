@extends('layouts.app')

@section('title', 'Log Aktivitas - Stoknesia')

@section('content')
<!-- Page Header Component -->
<x-page-header 
    title="Log Aktivitas Sistem" 
    subtitle="Pantau seluruh riwayat aktivitas penambahan, perubahan, dan penghapusan data di dalam sistem.">
</x-page-header>

<!-- Table Card Component (Full Width Master Table Card) -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-card overflow-hidden">
    <!-- Search Bar Section -->
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-indigo-500"></span>
            <h3 class="font-heading font-extrabold text-slate-900 text-sm">Riwayat Aktivitas</h3>
        </div>

        <div class="w-full sm:w-72">
            <x-search-filter searchId="searchLogInput" placeholder="Cari aktivitas, user, atau modul..." defaultValue="{{ $search ?? '' }}" />
        </div>
    </div>

    <!-- The actual DataTables table -->
    <div class="overflow-x-auto w-full">
        <table id="tabelActivityLog" class="w-full text-left border-collapse min-w-[800px]">
            <thead>
                <tr>
                    <th class="px-5 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-wider border-b-2 border-slate-200/80 bg-slate-50">Waktu (Kapan)</th>
                    <th class="px-5 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-wider border-b-2 border-slate-200/80 bg-slate-50">User (Siapa)</th>
                    <th class="px-5 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-wider border-b-2 border-slate-200/80 bg-slate-50">Aksi</th>
                    <th class="px-5 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-wider border-b-2 border-slate-200/80 bg-slate-50">Modul Data (Apa)</th>
                    <th class="px-5 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-wider border-b-2 border-slate-200/80 bg-slate-50">Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                <!-- Populated by DataTables -->
            </tbody>
        </table>
    </div>

    <!-- Custom Pagination Container -->
    <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/30 flex items-center justify-between gap-4">
        <div id="activityTableInfo" class="text-xs font-semibold text-slate-500"></div>
        <div id="activityTablePagination" class="flex items-center gap-1"></div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        let table = $('#tabelActivityLog').DataTable({
            serverSide: true,
            processing: true,
            ajax: {
                url: "{{ route('activity_log.data_json') }}",
                type: 'GET',
                data: function (d) {
                    d.search.value = $('#searchLogInput').val();
                },
                error: function (xhr, error, code) {
                    console.error("DataTables Error: ", error);
                    alert("Terjadi kesalahan saat memuat data. Silakan coba lagi.");
                }
            },
            columns: [
                { data: 'waktu', orderable: true },
                { data: 'user', orderable: false },
                { data: 'aksi', orderable: false },
                { data: 'modul', orderable: false },
                { data: 'deskripsi', orderable: false }
            ],
            order: [[0, 'desc']], // Default urut berdasarkan waktu terbaru
            dom: 't', // Hanya tabel, tanpa elemen bawaan
            pageLength: 15,
            language: {
                emptyTable: `<div class="py-12 flex flex-col items-center justify-center text-center">
                    <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center mb-3 border border-slate-200 shadow-sm">
                        <i class="fa-solid fa-list-ul text-2xl text-slate-400"></i>
                    </div>
                    <span class="text-slate-500 font-semibold text-sm">Tidak ada riwayat aktivitas ditemukan</span>
                    <p class="text-xs text-slate-400 mt-1 max-w-sm">Coba ubah kata kunci pencarian Anda jika Anda merasa data ini seharusnya ada.</p>
                </div>`,
                processing: `<div class="py-12 flex flex-col items-center justify-center text-center bg-white/80 backdrop-blur-sm absolute inset-0 z-10 h-full">
                    <i class="fa-solid fa-circle-notch fa-spin text-3xl text-indigo-500 mb-3"></i>
                    <span class="text-slate-600 font-bold text-sm">Memuat Data...</span>
                </div>`
            },
            drawCallback: function(settings) {
                let api = this.api();
                let pageInfo = api.page.info();
                
                // Update Info
                let totalData = pageInfo.recordsTotal;
                let filteredData = pageInfo.recordsDisplay;
                let infoText = '';
                
                if (filteredData === 0) {
                    infoText = 'Menampilkan 0 dari 0 data';
                } else if (filteredData !== totalData) {
                    infoText = `Menampilkan <span class="font-bold text-slate-700">${pageInfo.start + 1}</span> - <span class="font-bold text-slate-700">${pageInfo.end}</span> dari <span class="font-bold text-slate-700">${filteredData}</span> data (difilter dari ${totalData})`;
                } else {
                    infoText = `Menampilkan <span class="font-bold text-slate-700">${pageInfo.start + 1}</span> - <span class="font-bold text-slate-700">${pageInfo.end}</span> dari <span class="font-bold text-slate-700">${totalData}</span> data`;
                }
                
                $('#activityTableInfo').html(infoText);
                
                // Update Pagination
                let paginationHtml = '';
                let totalPages = pageInfo.pages;
                let currentPage = pageInfo.page;
                
                if (totalPages > 1) {
                    let prevDisabled = currentPage === 0 ? 'opacity-50 cursor-not-allowed pointer-events-none' : 'hover:bg-slate-200 text-slate-700 cursor-pointer';
                    paginationHtml += `<button type="button" class="w-8 h-8 flex items-center justify-center rounded-lg bg-slate-100 transition-colors border border-slate-200 shadow-2xs ${prevDisabled}" data-page="${currentPage - 1}" title="Halaman Sebelumnya"><i class="fa-solid fa-angle-left text-xs"></i></button>`;
                    
                    let maxPagesToShow = 5;
                    let startPage = Math.max(0, currentPage - Math.floor(maxPagesToShow / 2));
                    let endPage = Math.min(totalPages - 1, startPage + maxPagesToShow - 1);
                    
                    if (endPage - startPage + 1 < maxPagesToShow) {
                        startPage = Math.max(0, endPage - maxPagesToShow + 1);
                    }
                    
                    if (startPage > 0) {
                        paginationHtml += `<button type="button" class="w-8 h-8 flex items-center justify-center rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-colors border border-slate-200 shadow-2xs" data-page="0">1</button>`;
                        if (startPage > 1) {
                            paginationHtml += `<span class="w-8 h-8 flex items-center justify-center text-slate-400 text-xs">...</span>`;
                        }
                    }
                    
                    for (let i = startPage; i <= endPage; i++) {
                        let activeClass = i === currentPage ? 'bg-indigo-600 hover:bg-indigo-700 text-white border-indigo-700 shadow-indigo-200' : 'bg-slate-100 hover:bg-slate-200 text-slate-700 border-slate-200';
                        paginationHtml += `<button type="button" class="w-8 h-8 flex items-center justify-center rounded-lg font-bold text-xs transition-all border shadow-2xs ${activeClass}" data-page="${i}">${i + 1}</button>`;
                    }
                    
                    if (endPage < totalPages - 1) {
                        if (endPage < totalPages - 2) {
                            paginationHtml += `<span class="w-8 h-8 flex items-center justify-center text-slate-400 text-xs">...</span>`;
                        }
                        paginationHtml += `<button type="button" class="w-8 h-8 flex items-center justify-center rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-colors border border-slate-200 shadow-2xs" data-page="${totalPages - 1}">${totalPages}</button>`;
                    }
                    
                    let nextDisabled = currentPage === totalPages - 1 ? 'opacity-50 cursor-not-allowed pointer-events-none' : 'hover:bg-slate-200 text-slate-700 cursor-pointer';
                    paginationHtml += `<button type="button" class="w-8 h-8 flex items-center justify-center rounded-lg bg-slate-100 transition-colors border border-slate-200 shadow-2xs ${nextDisabled}" data-page="${currentPage + 1}" title="Halaman Selanjutnya"><i class="fa-solid fa-angle-right text-xs"></i></button>`;
                }
                
                $('#activityTablePagination').html(paginationHtml);
                
                // Styling the rows
                $('#tabelActivityLog tbody tr').addClass('hover:bg-slate-50/80 transition-colors border-b border-slate-100 last:border-0 align-top');
                $('#tabelActivityLog tbody td').addClass('px-5 py-4 whitespace-nowrap');
                // The last column can wrap text
                $('#tabelActivityLog tbody tr td:last-child').removeClass('whitespace-nowrap');
            }
        });

        // Setup custom search & pagination handlers
        let searchTimeout;
        $('#searchLogInput').on('keyup', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                table.draw();
            }, 500);
        });
        
        // Ensure input field clear button (if standard HTML5) works
        $('#searchLogInput').on('search', function() {
            table.draw();
        });

        $(document).on('click', '#activityTablePagination button', function() {
            let page = $(this).data('page');
            if (page !== undefined) {
                table.page(page).draw('page');
            }
        });
    });
</script>
@endsection
