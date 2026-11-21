@extends('layouts.app')

@section('title', 'Manajemen Kontrak')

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
    <!-- Dark Header Block -->
    <div class="p-8 md:p-10 relative overflow-hidden shadow-sm" style="background-color: #212130; border-radius: 1.5rem;">
        <div class="relative z-10">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-[11px] font-bold tracking-wider mb-5" style="background-color: rgba(236, 72, 153, 0.2); color: #f472b6; border: 1px solid rgba(236, 72, 153, 0.3);">
                <div class="w-1.5 h-1.5 rounded-full" style="background-color: #f472b6;"></div>
                MANAJEMEN KONTRAK
            </div>
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">Manajemen Kontrak</h1>
                    <p class="text-[14px] text-gray-400 max-w-xl leading-relaxed mt-1">Kelola data, dokumen surat kontrak, serta alur persetujuan & tanda tangan.</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('kontrak.create') }}" class="group bg-accent hover:bg-accent-600 text-white px-5 py-2.5 rounded-xl font-semibold text-sm transition-all duration-300 shadow-md shadow-accent/20 hover:shadow-accent/40 flex items-center gap-2 focus:ring-4 focus:ring-accent/20">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Tambah Kontrak
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Success / Error -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-2xl text-sm font-semibold flex items-center gap-3 shadow-sm">
            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-800 px-5 py-4 rounded-2xl text-sm font-semibold flex items-center gap-3 shadow-sm">
            <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('error') }}
        </div>
    @endif

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Total Kontrak -->
        <div onclick="filterKontrakStatus('')" id="card-kontrak-all" class="kontrak-stat-card active bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm relative overflow-hidden group hover:shadow-md transition-all duration-300 hover:border-accent/30 cursor-pointer ring-2 ring-accent">
            <div class="absolute right-0 top-0 w-24 h-24 bg-accent/5 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
            <div class="flex items-center gap-4 relative z-10">
                <div class="p-4 bg-accent/10 dark:bg-accent/20 rounded-2xl text-accent group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-primary-400 dark:text-primary-500 mb-1 uppercase tracking-wider">Total Kontrak</p>
                    <h3 class="text-3xl font-black text-primary-900 dark:text-white">{{ $totalKontrak }}</h3>
                </div>
            </div>
        </div>

        <!-- Menunggu Verifikasi Pelanggan -->
        <div onclick="filterKontrakStatus('menunggu_verifikasi_pelanggan')" id="card-kontrak-menunggu" class="kontrak-stat-card bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm relative overflow-hidden group hover:shadow-md transition-all duration-300 hover:border-amber-500/30 cursor-pointer">
            <div class="absolute right-0 top-0 w-24 h-24 bg-amber-500/5 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
            <div class="flex items-center gap-4 relative z-10">
                <div class="p-4 bg-amber-500/10 dark:bg-amber-500/20 rounded-2xl text-amber-600 dark:text-amber-400 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-primary-400 dark:text-primary-500 mb-1 uppercase tracking-wider">Menunggu Verifikasi</p>
                    <h3 class="text-3xl font-black text-primary-900 dark:text-white">{{ $menungguVerifikasi }}</h3>
                </div>
            </div>
        </div>

        <!-- Kontrak Selesai -->
        <div onclick="filterKontrakStatus('selesai')" id="card-kontrak-selesai" class="kontrak-stat-card bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm relative overflow-hidden group hover:shadow-md transition-all duration-300 hover:border-emerald-500/30 cursor-pointer">
            <div class="absolute right-0 top-0 w-24 h-24 bg-emerald-500/5 rounded-bl-full -mr-4 -mt-4 transition-transform group-hover:scale-110"></div>
            <div class="flex items-center gap-4 relative z-10">
                <div class="p-4 bg-emerald-500/10 dark:bg-emerald-500/20 rounded-2xl text-emerald-600 dark:text-emerald-400 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-primary-400 dark:text-primary-500 mb-1 uppercase tracking-wider">Kontrak Selesai</p>
                    <h3 class="text-3xl font-black text-primary-900 dark:text-white">{{ $selesai }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table Container -->
    <div class="bg-white dark:bg-primary-900 p-6 rounded-3xl border border-primary-100 dark:border-primary-800 shadow-sm !overflow-visible transition-colors duration-300">
        <div class="overflow-x-auto w-full pb-2">
            <table id="kontrakTable" class="w-full text-left border-collapse !border-b-0 min-w-[800px]">
                <thead>
                    <tr class="border-b border-primary-100 dark:border-primary-800 text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">
                        <th class="py-4 px-4 w-12 text-center">No</th>
                        <th class="py-4 px-4">No Kontrak</th>
                        <th class="py-4 px-4">Nama Kontrak</th>
                        <th class="py-4 px-4">Tanggal</th>
                        <th class="py-4 px-4 text-center">Status</th>
                        <th class="py-4 px-4 text-center">Surat Kontrak</th>
                        <th class="py-4 px-4 w-44 text-center">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Style Backdrop Blur SweetAlert2 khusus Modal (Bukan Toast) -->
<style>
    body:not(.swal2-toast-shown) .swal2-container.swal2-backdrop-show {
        backdrop-filter: blur(10px) !important;
        -webkit-backdrop-filter: blur(10px) !important;
        background: rgba(15, 23, 42, 0.5) !important;
    }
    body.swal2-toast-shown .swal2-container,
    .swal2-container.swal2-top-end,
    .swal2-container.swal2-top-right,
    .swal2-container.swal2-bottom-end,
    .swal2-container.swal2-bottom-right {
        backdrop-filter: none !important;
        -webkit-backdrop-filter: none !important;
        background: transparent !important;
    }
    .swal2-popup {
        border-radius: 1.5rem !important;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.35) !important;
    }
</style>

<!-- Modal Pop-Up Upload / Draw TTD Pelanggan -->
<div id="modalUploadTtd" class="fixed inset-0 z-[100] hidden items-center justify-center bg-primary-950/60 backdrop-blur-md transition-all duration-300">
    <div class="bg-white dark:bg-primary-900 rounded-3xl shadow-2xl w-full max-w-lg p-6 border border-gray-100 dark:border-primary-800 transform transition-all relative mx-4">
        <!-- Close Button -->
        <button type="button" onclick="closeModalUploadTtd()" class="absolute top-5 right-5 text-gray-400 hover:text-gray-600 dark:hover:text-white p-1 rounded-lg">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        <!-- Header Modal -->
        <div class="flex items-center gap-4 mb-6">
            <div class="p-3.5 bg-amber-500/10 text-amber-500 rounded-2xl shrink-0">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
            </div>
            <div>
                <h3 class="text-xl font-bold text-primary-900 dark:text-white tracking-tight">Tanda Tangan Digital Pelanggan</h3>
                <p class="text-xs text-primary-500 dark:text-primary-400 mt-1" id="modalSubTitle">Nomor Kontrak: -</p>
            </div>
        </div>

        <!-- Mode Tab Selection -->
        <div class="flex border-b border-gray-100 dark:border-primary-800 mb-5">
            <button type="button" id="tabDrawBtn" onclick="switchTtdTab('draw')" class="py-2.5 px-4 text-xs font-extrabold border-b-2 border-amber-500 text-amber-600 dark:text-amber-400 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                Tanda Tangan Langsung (Canvas)
            </button>
            <button type="button" id="tabUploadBtn" onclick="switchTtdTab('upload')" class="py-2.5 px-4 text-xs font-extrabold border-b-2 border-transparent text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Upload File Gambar
            </button>
        </div>

        <!-- Form Canvas / Upload -->
        <form id="formUploadTtd" method="POST" enctype="multipart/form-data" onsubmit="prepareTtdSubmit(event)">
            @csrf
            <input type="hidden" name="ttd_pelanggan_base64" id="ttd_pelanggan_base64">

            <!-- Section 1: Digital Signature Canvas -->
            <div id="sectionDrawTtd" class="space-y-3">
                <div class="flex justify-between items-center">
                    <label class="block text-xs font-bold text-primary-800 dark:text-primary-200">
                        Goreskan Tanda Tangan di Bawah Ini:
                    </label>
                    <button type="button" onclick="clearSignatureCanvas()" class="text-xs text-rose-500 font-bold hover:underline flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Bersihkan / Reset
                    </button>
                </div>

                <div class="border-2 border-dashed border-primary-200 dark:border-primary-800 rounded-2xl p-2 bg-white dark:bg-primary-950/80 shadow-inner text-center">
                    <canvas id="signatureCanvas" width="440" height="200" class="w-full h-48 rounded-xl bg-white touch-none cursor-crosshair border border-gray-100"></canvas>
                </div>
                <p class="text-[11px] text-gray-400 italic text-center">Gunakan jari atau mouse pada layar untuk membuat tanda tangan digital.</p>
            </div>

            <!-- Section 2: File Upload Dropzone -->
            <div id="sectionUploadTtd" class="space-y-4 hidden">
                <label class="block text-xs font-bold text-primary-800 dark:text-primary-200">
                    Pilih Berkas Gambar Tanda Tangan:
                </label>

                <div class="border-2 border-dashed border-primary-200 dark:border-primary-800 rounded-2xl p-6 text-center bg-gray-50/50 dark:bg-primary-950/40 hover:border-amber-500 transition-colors cursor-pointer" onclick="document.getElementById('ttd_pelanggan_input').click()">
                    <input type="file" name="ttd_pelanggan" id="ttd_pelanggan_input" class="hidden" accept="image/png, image/jpeg, image/jpg" onchange="previewTtdImage(this)">
                    <div class="flex flex-col items-center justify-center gap-2">
                        <div id="previewTtdContainer" class="hidden mb-2">
                            <img id="previewTtdImg" src="" class="max-h-32 max-w-full rounded-lg border border-gray-200 dark:border-primary-700 shadow-sm" alt="Preview TTD">
                        </div>
                        <svg class="w-8 h-8 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <p class="text-sm font-bold text-primary-800 dark:text-primary-200" id="ttd-file-name">Klik untuk mengunggah gambar TTD</p>
                        <p class="text-xs text-primary-500">Format yang didukung: PNG, JPG, JPEG (Maks. 5MB)</p>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="flex justify-end gap-3 pt-6 mt-6 border-t border-gray-100 dark:border-primary-800">
                <button type="button" onclick="closeModalUploadTtd()" class="px-5 py-2.5 bg-gray-100 text-gray-700 dark:bg-primary-800 dark:text-primary-300 rounded-xl text-sm font-semibold hover:bg-gray-200 dark:hover:bg-primary-700 transition-colors">
                    Batal
                </button>
                <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl text-sm font-semibold shadow-md shadow-amber-500/20 transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Simpan TTD & Selesaikan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.tailwindcss.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    let isDrawing = false;
    let canvas, ctx;
    let hasSignatureDrawn = false;
    let activeTtdMode = 'draw';
    let kontrakTable;
    let currentKontrakStatusFilter = '';

    function filterKontrakStatus(statusStr) {
        if (currentKontrakStatusFilter === statusStr && statusStr !== '') {
            currentKontrakStatusFilter = '';
        } else {
            currentKontrakStatusFilter = statusStr;
        }

        $('.kontrak-stat-card').removeClass('ring-2 ring-accent shadow-lg active');
        if (currentKontrakStatusFilter === '') {
            $('#card-kontrak-all').addClass('ring-2 ring-accent shadow-lg active');
        } else if (currentKontrakStatusFilter === 'menunggu_verifikasi_pelanggan') {
            $('#card-kontrak-menunggu').addClass('ring-2 ring-accent shadow-lg active');
        } else if (currentKontrakStatusFilter === 'selesai') {
            $('#card-kontrak-selesai').addClass('ring-2 ring-accent shadow-lg active');
        }

        const newUrl = '{{ route("kontrak.getData") }}' + (currentKontrakStatusFilter ? '?status=' + encodeURIComponent(currentKontrakStatusFilter) : '');
        kontrakTable.ajax.url(newUrl).load();
    }

    $(document).ready(function() {
        kontrakTable = $('#kontrakTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route("kontrak.getData") }}',
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center font-bold text-primary-400' },
                { data: 'nomor_kontrak', name: 'nomor_kontrak' },
                { data: 'nama_kontrak', name: 'nama_kontrak' },
                { data: 'tanggal', name: 'tanggal', orderable: true, searchable: false },
                { data: 'status', name: 'status', orderable: false, searchable: false, className: 'text-center whitespace-nowrap' },
                { data: 'file_surat_kontrak', name: 'file_surat_kontrak', orderable: false, searchable: false, className: 'text-center whitespace-nowrap' },
                { data: 'aksi', name: 'aksi', orderable: false, searchable: false, className: 'text-center' },
            ],
            order: [[0, 'desc']],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                infoFiltered: "(disaring dari _MAX_ total data)",
                zeroRecords: "Tidak ada data kontrak yang cocok",
                processing: "Memuat data...",
            }
        });

        initSignatureCanvas();
    });

    function initSignatureCanvas() {
        canvas = document.getElementById('signatureCanvas');
        if (!canvas) return;
        ctx = canvas.getContext('2d');
        ctx.strokeStyle = '#0f172a';
        ctx.lineWidth = 2.5;
        ctx.lineCap = 'round';
        ctx.lineJoin = 'round';

        // Mouse events
        canvas.addEventListener('mousedown', startDrawing);
        canvas.addEventListener('mousemove', draw);
        canvas.addEventListener('mouseup', stopDrawing);
        canvas.addEventListener('mouseleave', stopDrawing);

        // Touch events
        canvas.addEventListener('touchstart', startDrawingTouch);
        canvas.addEventListener('touchmove', drawTouch);
        canvas.addEventListener('touchend', stopDrawing);
    }

    function getCanvasPos(e) {
        const rect = canvas.getBoundingClientRect();
        const scaleX = canvas.width / rect.width;
        const scaleY = canvas.height / rect.height;
        return {
            x: (e.clientX - rect.left) * scaleX,
            y: (e.clientY - rect.top) * scaleY
        };
    }

    function startDrawing(e) {
        isDrawing = true;
        hasSignatureDrawn = true;
        const pos = getCanvasPos(e);
        ctx.beginPath();
        ctx.moveTo(pos.x, pos.y);
    }

    function draw(e) {
        if (!isDrawing) return;
        const pos = getCanvasPos(e);
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
    }

    function startDrawingTouch(e) {
        if (e.touches.length > 0) {
            e.preventDefault();
            isDrawing = true;
            hasSignatureDrawn = true;
            const touch = e.touches[0];
            const pos = getCanvasPos(touch);
            ctx.beginPath();
            ctx.moveTo(pos.x, pos.y);
        }
    }

    function drawTouch(e) {
        if (!isDrawing || e.touches.length === 0) return;
        e.preventDefault();
        const touch = e.touches[0];
        const pos = getCanvasPos(touch);
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
    }

    function stopDrawing() {
        isDrawing = false;
    }

    function clearSignatureCanvas() {
        if (!ctx || !canvas) return;
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        hasSignatureDrawn = false;
        document.getElementById('ttd_pelanggan_base64').value = '';
    }

    function switchTtdTab(mode) {
        activeTtdMode = mode;
        const tabDrawBtn = document.getElementById('tabDrawBtn');
        const tabUploadBtn = document.getElementById('tabUploadBtn');
        const sectionDraw = document.getElementById('sectionDrawTtd');
        const sectionUpload = document.getElementById('sectionUploadTtd');

        if (mode === 'draw') {
            tabDrawBtn.className = 'py-2.5 px-4 text-xs font-extrabold border-b-2 border-amber-500 text-amber-600 dark:text-amber-400 flex items-center gap-2';
            tabUploadBtn.className = 'py-2.5 px-4 text-xs font-extrabold border-b-2 border-transparent text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 flex items-center gap-2';
            sectionDraw.classList.remove('hidden');
            sectionUpload.classList.add('hidden');
        } else {
            tabUploadBtn.className = 'py-2.5 px-4 text-xs font-extrabold border-b-2 border-amber-500 text-amber-600 dark:text-amber-400 flex items-center gap-2';
            tabDrawBtn.className = 'py-2.5 px-4 text-xs font-extrabold border-b-2 border-transparent text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 flex items-center gap-2';
            sectionUpload.classList.remove('hidden');
            sectionDraw.classList.add('hidden');
        }
    }

    function prepareTtdSubmit(e) {
        if (activeTtdMode === 'draw') {
            if (!hasSignatureDrawn) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Tanda Tangan Kosong',
                    text: 'Silakan buat tanda tangan digital terlebih dahulu pada layar kanvas.'
                });
                return false;
            }
            const dataUrl = canvas.toDataURL('image/png');
            document.getElementById('ttd_pelanggan_base64').value = dataUrl;
        } else {
            const fileInput = document.getElementById('ttd_pelanggan_input');
            if (!fileInput.files || fileInput.files.length === 0) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Berkas Kosong',
                    text: 'Silakan pilih berkas gambar TTD untuk diunggah.'
                });
                return false;
            }
        }
    }

    function submitStatusChange(id, status) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/kontrak/' + id + '/update-status';

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = csrfToken;
        form.appendChild(csrfInput);

        const statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'status';
        statusInput.value = status;
        form.appendChild(statusInput);

        document.body.appendChild(form);
        form.submit();
    }

    function clickStatusDraft(id, nomorKontrak) {
        Swal.fire({
            title: 'Proses Persetujuan Kontrak',
            html: `Pilih tindakan persetujuan untuk Kontrak <b>${nomorKontrak}</b>:`,
            icon: 'question',
            showCancelButton: true,
            showDenyButton: true,
            confirmButtonText: 'Setujui Kontrak',
            denyButtonText: 'Tolak Kontrak',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#3b82f6',
            denyButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            customClass: {
                popup: 'bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl',
                title: 'text-primary-900 dark:text-white font-bold',
                htmlContainer: 'text-primary-600 dark:text-primary-300',
                confirmButton: 'rounded-xl font-bold px-4 py-2.5',
                denyButton: 'rounded-xl font-bold px-4 py-2.5',
                cancelButton: 'rounded-xl font-bold px-4 py-2.5'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                submitStatusChange(id, 'disetujui');
            } else if (result.isDenied) {
                submitStatusChange(id, 'ditolak');
            }
        });
    }

    function clickStatusDisetujui(id, nomorKontrak) {
        Swal.fire({
            title: 'Kontrak Disetujui',
            html: `Kontrak <b>${nomorKontrak}</b> telah disetujui.<br>Lanjutkan dengan mengunggah atau membuat tanda tangan digital pelanggan untuk menyelesaikan kontrak.`,
            icon: 'info',
            showCancelButton: true,
            confirmButtonText: 'Verifikasi TTD Pelanggan',
            cancelButtonText: 'Tutup',
            confirmButtonColor: '#f59e0b',
            cancelButtonColor: '#6b7280',
            customClass: {
                popup: 'bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl',
                title: 'text-primary-900 dark:text-white font-bold',
                htmlContainer: 'text-primary-600 dark:text-primary-300',
                confirmButton: 'rounded-xl font-bold px-4 py-2.5',
                cancelButton: 'rounded-xl font-bold px-4 py-2.5'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                openModalUploadTtd(id, nomorKontrak);
            }
        });
    }

    function clickStatusSelesai(id, nomorKontrak, pelangganId) {
        let createProformaUrl = '{{ route("proforma-invoice.create") }}';
        if (pelangganId && pelangganId !== 'null') {
            createProformaUrl += '?pelanggan_id=' + pelangganId;
        }

        Swal.fire({
            title: 'Kontrak Telah Selesai!',
            html: `Kontrak <b>${nomorKontrak}</b> sudah disahkan dan ditandatangani.<br><br>Apakah Anda ingin melanjutkan alur pekerjaan ke <b>Proforma Invoice / Invoice</b>?`,
            icon: 'success',
            showCancelButton: true,
            confirmButtonText: 'Lanjut ke Proforma Invoice',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#9333ea',
            cancelButtonColor: '#6b7280',
            customClass: {
                popup: 'bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl',
                title: 'text-primary-900 dark:text-white font-bold',
                htmlContainer: 'text-primary-600 dark:text-primary-300',
                confirmButton: 'rounded-xl font-bold px-4 py-2.5',
                cancelButton: 'rounded-xl font-bold px-4 py-2.5'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = createProformaUrl;
            }
        });
    }

    function clickStatusDitolak(id, nomorKontrak) {
        Swal.fire({
            title: 'Status: Ditolak',
            html: `Kontrak <b>${nomorKontrak}</b> ditolak. Apakah Anda ingin mengembalikan statusnya ke <b>Draft</b>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Kembalikan ke Draft',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#f59e0b',
            cancelButtonColor: '#6b7280',
            customClass: {
                popup: 'bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl',
                title: 'text-primary-900 dark:text-white font-bold',
                htmlContainer: 'text-primary-600 dark:text-primary-300',
                confirmButton: 'rounded-xl font-bold px-4 py-2.5',
                cancelButton: 'rounded-xl font-bold px-4 py-2.5'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                submitStatusChange(id, 'draft');
            }
        });
    }

    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Kontrak?',
            text: "Data kontrak dan lampiran yang dihapus tidak dapat dikembalikan!",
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
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }

    function openModalUploadTtd(kontrakId, nomorKontrak) {
        const modal = document.getElementById('modalUploadTtd');
        const form = document.getElementById('formUploadTtd');
        const subtitle = document.getElementById('modalSubTitle');

        subtitle.textContent = 'Nomor Kontrak: ' + nomorKontrak;
        form.action = '/kontrak/' + kontrakId + '/upload-ttd-pelanggan';

        clearSignatureCanvas();
        switchTtdTab('draw');

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModalUploadTtd() {
        const modal = document.getElementById('modalUploadTtd');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function previewTtdImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewTtdImg').src = e.target.result;
                document.getElementById('previewTtdContainer').classList.remove('hidden');
                document.getElementById('ttd-file-name').textContent = 'File: ' + input.files[0].name;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

@if(session('success'))
<script>
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: "{{ session('success') }}",
        showConfirmButton: false,
        timer: 4000,
        timerProgressBar: true
    });
</script>
@endif

@if(session('error'))
<script>
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'error',
        title: "{{ session('error') }}",
        showConfirmButton: false,
        timer: 4000,
        timerProgressBar: true
    });
</script>
@endif
@endpush
