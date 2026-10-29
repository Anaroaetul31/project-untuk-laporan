@extends('layouts.app')

@section('content')
@php
    $statusStyle = [
        'menunggu' => 'bg-amber-50 text-amber-700 border-amber-200',
        'disetujui' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'ditolak' => 'bg-rose-50 text-rose-700 border-rose-200',
    ];
    $oldJenis = old('jenis_cuti', 'tahunan');
    $kategori = [
        'tahunan' => ['Cuti Tahunan', 'Potong Cuti', 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
        'menikah' => ['Cuti Menikah', 'Pernikahan', 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'],
        'sakit' => ['Izin Sakit', 'Surat Dokter', 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10'],
        'lainnya' => ['Izin Lainnya', 'Keperluan Lain', 'M14 5l7 7m0 0l-7 7m7-7H3'],
    ];
@endphp
<div class="space-y-6 pb-10 overflow-x-hidden max-w-full">
    <style>
        select, option {
            max-width: 100%;
            word-wrap: break-word;
            white-space: normal;
        }
    </style>
    


    <!-- Notifikasi -->
    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold px-4 py-3 rounded-xl flex items-center space-x-2">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold px-4 py-3 rounded-xl">{{ session('error') }}</div>
    @endif
    @if (isset($errors) && $errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-800 text-xs px-4 py-3 rounded-xl">
            <div class="font-bold mb-1">Pengajuan belum dapat dikirim:</div>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Banner -->
    <div class="relative bg-[#11763e] rounded-2xl p-5 sm:p-8 overflow-hidden shadow-lg mb-6">
        <!-- Animated Decorative Squares -->
        <div class="banner-sq-1 absolute top-6 right-[340px] w-12 h-12 rounded-lg border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-2 absolute top-14 right-[240px] w-7 h-7 rounded-md border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-3 absolute bottom-6 right-[420px] w-16 h-16 rounded-xl border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-4 absolute bottom-10 right-[180px] w-8 h-8 rounded-lg border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <!-- Animated Geometric Circles -->
        <div class="banner-circle-pulse absolute -top-32 -right-20 w-[500px] h-[500px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute top-4 right-20 w-64 h-64 rounded-full border-[12px] border-white/5 pointer-events-none hidden sm:block"></div>
        <div class="banner-circle-pulse absolute -bottom-48 left-1/4 w-[480px] h-[480px] rounded-full bg-black/5 pointer-events-none" style="animation-delay:3.5s"></div>

        <!-- Top Badge -->
        <div class="relative z-10 mb-4 sm:mb-5">
            <span class="bg-black/25 text-emerald-50 px-3 py-1 sm:px-4 sm:py-1.5 rounded-full text-[10px] sm:text-[11px] font-semibold tracking-wide inline-flex items-center whitespace-nowrap">
                <span class="sm:hidden">Semester {{ now()->month <= 6 ? 1 : 2 }} &bull; Th {{ now()->year }}</span>
                <span class="hidden sm:inline">Tahun Operasional {{ now()->year }} &bull; Periode Semester {{ now()->month <= 6 ? 1 : 2 }}</span>
            </span>
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 lg:gap-8 w-full">
            <div class="w-full lg:w-auto flex-1 pr-0 lg:pr-8">
                <h1 class="text-2xl sm:text-3xl lg:text-[32px] font-extrabold text-white mb-3 tracking-tight leading-tight">Pengajuan Cuti & Dispensasi</h1>
                <div class="text-emerald-50/90 text-xs sm:text-[14px] font-normal leading-relaxed max-w-xl mb-4 sm:mb-7">
                    Ajukan cuti tahunan, izin sakit, dan dispensasi kerja dengan mudah.
                </div>
            </div>


        </div>
    </div>
    <style>
        .cuti-card {
            cursor: pointer;
            transition: all 0.3s ease;
            background-color: white;
            border-color: #e2e8f0;
        }
        .cuti-card:hover {
            border-color: #11763e;
            transform: translateY(-2px);
        }
        .cuti-card.active {
            background-color: #11763e !important;
            border-color: #11763e !important;
            color: white !important;
            box-shadow: 0 10px 15px -3px rgba(17, 118, 62, 0.3), 0 4px 6px -2px rgba(17, 118, 62, 0.15) !important;
        }
        .cuti-card.active * {
            border-color: rgba(255, 255, 255, 0.2) !important;
        }
        .cuti-card.active .text-slate-800,
        .cuti-card.active .text-slate-600,
        .cuti-card.active .text-amber-500,
        .cuti-card.active .text-emerald-800 {
            color: white !important;
        }
        .cuti-card.active .text-slate-400,
        .cuti-card.active .text-emerald-200,
        .cuti-card.active .text-emerald-100 {
            color: #a7f3d0 !important; /* emerald-200 */
        }
        .cuti-card.active .bg-emerald-50,
        .cuti-card.active .bg-amber-50,
        .cuti-card.active .bg-indigo-50,
        .cuti-card.active .bg-slate-100,
        .cuti-card.active .bg-white {
            background-color: rgba(255, 255, 255, 0.15) !important;
            color: white !important;
        }
        .cuti-card.active .text-emerald-600,
        .cuti-card.active .text-amber-600,
        .cuti-card.active .text-amber-700,
        .cuti-card.active .text-indigo-500 {
            color: white !important;
        }
        .cuti-card.active .bg-emerald-600 {
            background-color: white !important;
        }
        .cuti-card.active .bg-amber-500 {
            background-color: white !important;
        }
        .cuti-card.active svg.text-emerald-500,
        .cuti-card.active svg.text-amber-500 {
            color: #a7f3d0 !important;
        }
        .btn-action-animated {
            transition: all 0.15s cubic-bezier(0.4, 0, 0.2, 1) !important;
            user-select: none;
            -webkit-user-select: none;
        }
        .btn-action-animated:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px -2px rgba(0, 0, 0, 0.12);
        }
        .btn-action-animated:active {
            transform: scale(0.94) translateY(1px) !important;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05) !important;
        }
        #btn-submit-cuti:hover {
            background-color: #0a4520 !important;
            box-shadow: 0 8px 20px -3px rgba(14, 92, 43, 0.4) !important;
        }
        #btn-reset:active {
            background-color: #f1f5f9 !important;
            border-color: #94a3b8 !important;
        }
    </style>

    <script>
        function selectCutiCard(element) {
            document.querySelectorAll('.cuti-card').forEach(el => el.classList.remove('active'));
            element.classList.add('active');
        }

        function toggleJenisCutiDropdown() {
            const menu = document.getElementById('custom-jenis-cuti-menu');
            const arrow = document.getElementById('custom-jenis-cuti-arrow');
            if (!menu) return;
            const isOpen = !menu.classList.contains('hidden');
            if (isOpen) {
                menu.classList.add('hidden');
                if (arrow) arrow.style.transform = 'rotate(0deg)';
            } else {
                menu.classList.remove('hidden');
                if (arrow) arrow.style.transform = 'rotate(180deg)';
                // Close other dropdown
                const pMenu = document.getElementById('custom-pegawai-menu');
                const pArrow = document.getElementById('custom-pegawai-arrow');
                if (pMenu) pMenu.classList.add('hidden');
                if (pArrow) pArrow.style.transform = 'rotate(0deg)';
            }
        }

        function selectCustomJenis(jenis, label) {
            const hiddenJenis = document.getElementById('jenis_cuti_hidden');
            const hiddenKet = document.getElementById('keterangan_jenis');
            const selectedText = document.getElementById('custom-jenis-cuti-selected');
            const ketAturan = document.getElementById('keterangan-aturan');

            if (hiddenJenis) hiddenJenis.value = jenis;
            if (hiddenKet) hiddenKet.value = label;
            if (selectedText) selectedText.textContent = label;

            if (ketAturan) {
                if (jenis === 'tahunan') {
                    ketAturan.textContent = 'Mengurangi kuota cuti tahunan.';
                } else if (jenis === 'sakit') {
                    ketAturan.textContent = 'Tidak mengurangi kuota cuti tahunan (Wajib surat dokter).';
                } else if (jenis === 'menikah') {
                    ketAturan.textContent = 'Izin khusus pernikahan (Wajib bukti/undangan resmi).';
                } else {
                    ketAturan.textContent = 'Izin keperluan lainnya.';
                }
            }

            // Close menu
            toggleJenisCutiDropdown();
        }

        function togglePegawaiDropdown() {
            const menu = document.getElementById('custom-pegawai-menu');
            const arrow = document.getElementById('custom-pegawai-arrow');
            if (!menu) return;
            const isOpen = !menu.classList.contains('hidden');
            if (isOpen) {
                menu.classList.add('hidden');
                if (arrow) arrow.style.transform = 'rotate(0deg)';
            } else {
                menu.classList.remove('hidden');
                if (arrow) arrow.style.transform = 'rotate(180deg)';
                // Close other dropdown
                const jMenu = document.getElementById('custom-jenis-cuti-menu');
                const jArrow = document.getElementById('custom-jenis-cuti-arrow');
                if (jMenu) jMenu.classList.add('hidden');
                if (jArrow) jArrow.style.transform = 'rotate(0deg)';
            }
        }

        function selectCustomPegawai(id, label) {
            const hiddenEmp = document.getElementById('employee_id_hidden');
            const selectedText = document.getElementById('custom-pegawai-selected');
            if (hiddenEmp) hiddenEmp.value = id;
            if (selectedText) selectedText.textContent = label;
            togglePegawaiDropdown();
        }

        // Close dropdown when clicked outside
        document.addEventListener('click', function(e) {
            const wrapper = document.getElementById('custom-jenis-cuti-wrapper');
            const menu = document.getElementById('custom-jenis-cuti-menu');
            const arrow = document.getElementById('custom-jenis-cuti-arrow');
            if (wrapper && !wrapper.contains(e.target) && menu && !menu.classList.contains('hidden')) {
                menu.classList.add('hidden');
                if (arrow) arrow.style.transform = 'rotate(0deg)';
            }

            const pWrapper = document.getElementById('custom-pegawai-wrapper');
            const pMenu = document.getElementById('custom-pegawai-menu');
            const pArrow = document.getElementById('custom-pegawai-arrow');
            if (pWrapper && !pWrapper.contains(e.target) && pMenu && !pMenu.classList.contains('hidden')) {
                pMenu.classList.add('hidden');
                if (pArrow) pArrow.style.transform = 'rotate(0deg)';
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const filterBtns = document.querySelectorAll('.filter-btn');
            const rows = document.querySelectorAll('.riwayat-row');
            const emptyMsg = document.getElementById('riwayat-kosong');

            filterBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const status = btn.getAttribute('data-filter');
                    
                    // Reset styling
                    filterBtns.forEach(b => {
                        b.classList.remove('bg-white', 'shadow-sm', 'text-emerald-700', 'border', 'border-slate-100');
                        b.classList.add('text-slate-500');
                    });
                    
                    // Active styling
                    btn.classList.add('bg-white', 'shadow-sm', 'text-emerald-700', 'border', 'border-slate-100');
                    btn.classList.remove('text-slate-500');

                    let visibleCount = 0;
                    rows.forEach(row => {
                        if (status === 'semua' || row.getAttribute('data-status') === status) {
                            row.style.display = 'flex';
                            visibleCount++;
                        } else {
                            row.style.display = 'none';
                        }
                    });

                    if(emptyMsg) emptyMsg.style.display = visibleCount === 0 ? 'block' : 'none';
                });
            });

            // Sync kategori-card click with radio and active styling
            const kategoriCards = document.querySelectorAll('.kategori-card');
            kategoriCards.forEach(card => {
                card.addEventListener('click', function() {
                    kategoriCards.forEach(c => {
                        c.classList.remove('border-[1.5px]', 'border-emerald-500', 'bg-emerald-50/20', 'shadow-sm', 'shadow-emerald-100/50');
                        c.classList.add('border', 'border-slate-200', 'bg-white');
                        const icon = c.querySelector('.kategori-icon-wrap');
                        if (icon) { icon.classList.remove('bg-emerald-100', 'text-emerald-600'); icon.classList.add('bg-slate-50', 'text-slate-400'); }
                        const title = c.querySelector('.kategori-title');
                        if (title) { title.classList.remove('text-emerald-800'); title.classList.add('text-slate-700'); }
                        const sub = c.querySelector('.kategori-subtitle');
                        if (sub) { sub.classList.remove('text-emerald-600', 'font-semibold'); sub.classList.add('text-slate-400', 'font-normal'); }
                        const check = c.querySelector('.kategori-check');
                        if (check) { check.classList.add('hidden'); check.classList.remove('block'); }
                    });

                    this.classList.add('border-[1.5px]', 'border-emerald-500', 'bg-emerald-50/20', 'shadow-sm', 'shadow-emerald-100/50');
                    this.classList.remove('border', 'border-slate-200', 'bg-white');
                    const icon = this.querySelector('.kategori-icon-wrap');
                    if (icon) { icon.classList.add('bg-emerald-100', 'text-emerald-600'); icon.classList.remove('bg-slate-50', 'text-slate-400'); }
                    const title = this.querySelector('.kategori-title');
                    if (title) { title.classList.add('text-emerald-800'); title.classList.remove('text-slate-700'); }
                    const sub = this.querySelector('.kategori-subtitle');
                    if (sub) { sub.classList.add('text-emerald-600', 'font-semibold'); sub.classList.remove('text-slate-400', 'font-normal'); }
                    const check = this.querySelector('.kategori-check');
                    if (check) { check.classList.remove('hidden'); check.classList.add('block'); }

                    const radio = this.querySelector('input[type="radio"]');
                    if (radio) {
                        radio.checked = true;
                        const ketSelect = document.getElementById('keterangan_jenis');
                        if (ketSelect) {
                            if (radio.value === 'tahunan') ketSelect.value = 'Tahunan';
                            else if (radio.value === 'sakit') ketSelect.value = 'Sakit';
                            else if (radio.value === 'menikah') ketSelect.value = 'Menikah';
                            else if (radio.value === 'lainnya') ketSelect.value = 'Lainnya';
                            ketSelect.dispatchEvent(new Event('change'));
                        }
                    }
                });
            });

            // ================= MULTI FILE UPLOAD HANDLING =================
            const dropzone = document.getElementById('dropzone');
            const fileInput = document.getElementById('lampiran');
            const fileListContainer = document.getElementById('file-list-container');
            const fileItemsList = document.getElementById('file-items-list');
            const fileCountLabel = document.getElementById('file-count-label');
            const btnAddMore = document.getElementById('btn-add-more-file');
            const btnReset = document.getElementById('btn-reset');

            let dtFiles = new DataTransfer();

            function formatFileSize(bytes) {
                if (bytes < 1024) return bytes + ' B';
                if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
                return (bytes / 1048576).toFixed(2) + ' MB';
            }

            function updateFileUI() {
                if (!fileInput || !fileListContainer || !fileItemsList) return;
                
                // Sync to real input
                fileInput.files = dtFiles.files;
                const count = dtFiles.files.length;

                if (count === 0) {
                    fileListContainer.classList.add('hidden');
                    fileItemsList.innerHTML = '';
                    if (dropzone) dropzone.classList.remove('hidden');
                    return;
                }

                if (fileCountLabel) {
                    fileCountLabel.textContent = `${count} Berkas Terpilih`;
                }

                fileItemsList.innerHTML = '';
                Array.from(dtFiles.files).forEach((file, index) => {
                    const isPdf = file.name.toLowerCase().endsWith('.pdf');
                    const itemDiv = document.createElement('div');
                    itemDiv.className = 'border border-emerald-200 bg-emerald-50/40 rounded-xl p-3 sm:p-3.5 flex items-center justify-between transition-all hover:bg-emerald-50/70';
                    itemDiv.innerHTML = `
                        <div class="flex items-center space-x-3 min-w-0">
                            <div class="w-9 h-9 rounded-lg ${isPdf ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700'} flex items-center justify-center shrink-0">
                                ${isPdf 
                                    ? '<svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>'
                                    : '<svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>'
                                }
                            </div>
                            <div class="min-w-0">
                                <p class="text-[12px] font-bold text-slate-800 truncate">${file.name}</p>
                                <div class="flex items-center space-x-2 text-[10px] text-slate-500">
                                    <span>${formatFileSize(file.size)}</span>
                                    <span>•</span>
                                    <span class="text-emerald-600 font-semibold flex items-center">
                                        <svg class="w-3 h-3 mr-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                        Siap Terlampir
                                    </span>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn-remove-single p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors ml-2 shrink-0" data-index="${index}" title="Hapus Berkas">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    `;
                    fileItemsList.appendChild(itemDiv);
                });

                fileListContainer.classList.remove('hidden');

                // Attach remove events
                fileItemsList.querySelectorAll('.btn-remove-single').forEach(btn => {
                    btn.addEventListener('click', function(e) {
                        e.preventDefault();
                        const idx = parseInt(this.getAttribute('data-index'));
                        const newDt = new DataTransfer();
                        Array.from(dtFiles.files).forEach((f, i) => {
                            if (i !== idx) newDt.items.add(f);
                        });
                        dtFiles = newDt;
                        updateFileUI();
                    });
                });
            }

            function handleFiles(files) {
                if (!files || files.length === 0) return;
                const allowedExtensions = ['pdf', 'png', 'jpg', 'jpeg'];
                const maxSize = 5 * 1024 * 1024;

                Array.from(files).forEach(file => {
                    const ext = file.name.split('.').pop().toLowerCase();
                    if (!allowedExtensions.includes(ext)) {
                        alert(`Berkas "${file.name}" tidak didukung. Format harus PDF, PNG, JPG, atau JPEG.`);
                        return;
                    }
                    if (file.size > maxSize) {
                        alert(`Berkas "${file.name}" melebihi ukuran maksimal 5 MB.`);
                        return;
                    }

                    // Cek duplikasi nama & ukuran
                    let exists = false;
                    for (let i = 0; i < dtFiles.items.length; i++) {
                        const existing = dtFiles.files[i];
                        if (existing.name === file.name && existing.size === file.size) {
                            exists = true;
                            break;
                        }
                    }
                    if (!exists) {
                        dtFiles.items.add(file);
                    }
                });

                updateFileUI();
            }

            if (dropzone && fileInput) {
                dropzone.addEventListener('click', () => {
                    fileInput.click();
                });

                ['dragenter', 'dragover'].forEach(eventName => {
                    dropzone.addEventListener(eventName, (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        dropzone.classList.add('border-emerald-500', 'bg-emerald-50/50');
                    });
                });

                ['dragleave', 'drop'].forEach(eventName => {
                    dropzone.addEventListener(eventName, (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        dropzone.classList.remove('border-emerald-500', 'bg-emerald-50/50');
                    });
                });

                dropzone.addEventListener('drop', (e) => {
                    const dt = e.dataTransfer;
                    if (dt && dt.files && dt.files.length > 0) {
                        handleFiles(dt.files);
                    }
                });
            }

            if (btnAddMore && fileInput) {
                btnAddMore.addEventListener('click', (e) => {
                    e.preventDefault();
                    fileInput.click();
                });
            }

            if (fileInput) {
                fileInput.addEventListener('change', function() {
                    if (this.files && this.files.length > 0) {
                        handleFiles(this.files);
                    }
                });
            }

            if (btnReset) {
                btnReset.addEventListener('click', () => {
                    dtFiles = new DataTransfer();
                    if (fileInput) fileInput.value = '';
                    updateFileUI();
                });
            }

            // ================= KALKULASI HARI KERJA & HITUNG KARAKTER =================
            const tglMulai = document.getElementById('tanggal_mulai');
            const tglSelesai = document.getElementById('tanggal_selesai');
            const durasiTotal = document.getElementById('durasi-total');
            const durasiDetail = document.getElementById('durasi-detail');

            function hitungHariKerja(d1, d2) {
                let start = new Date(d1);
                let end = new Date(d2);
                if (start > end) return 0;

                let count = 0;
                let cur = new Date(start);
                while (cur <= end) {
                    const dayOfWeek = cur.getDay();
                    if (dayOfWeek !== 0 && dayOfWeek !== 6) { // Bukan Minggu (0) dan bukan Sabtu (6)
                        count++;
                    }
                    cur.setDate(cur.getDate() + 1);
                }
                return count;
            }

            function updateDurasi() {
                if (!tglMulai || !tglSelesai || !durasiTotal || !durasiDetail) return;
                const v1 = tglMulai.value;
                const v2 = tglSelesai.value;

                if (v1) {
                    tglSelesai.min = v1;
                    if (v2 && v2 < v1) {
                        tglSelesai.value = v1;
                    }
                }

                if (v1 && v2) {
                    if (new Date(v1) > new Date(v2)) {
                        durasiTotal.textContent = '0 Hari Kerja';
                        durasiDetail.textContent = 'Tanggal mulai tidak boleh melebihi tanggal selesai';
                        durasiDetail.classList.add('text-rose-600');
                        durasiDetail.classList.remove('text-emerald-600');
                    } else {
                        const days = hitungHariKerja(v1, v2);
                        durasiTotal.textContent = days + ' Hari Kerja';
                        durasiDetail.textContent = 'Masa cuti dari ' + v1 + ' s.d ' + v2;
                        durasiDetail.classList.remove('text-rose-600');
                        durasiDetail.classList.add('text-emerald-600');
                    }
                }
            }

            if (tglMulai) {
                tglMulai.addEventListener('change', updateDurasi);
                tglMulai.addEventListener('input', updateDurasi);
            }
            if (tglSelesai) {
                tglSelesai.addEventListener('change', updateDurasi);
                tglSelesai.addEventListener('input', updateDurasi);
            }
            updateDurasi();

            // Hitung karakter alasan
            const textareaAlasan = document.getElementById('alasan');
            const alasanCount = document.getElementById('alasan-count');
            if (textareaAlasan && alasanCount) {
                function updateAlasanCount() {
                    alasanCount.textContent = textareaAlasan.value.length;
                }
                textareaAlasan.addEventListener('input', updateAlasanCount);
                updateAlasanCount();
            }
        });
    </script>

    <!-- 4 Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6">
        <!-- Card 1: Hak Cuti -->
        <div onclick="selectCutiCard(this)" class="cuti-card border rounded-2xl p-3.5 sm:p-4 shadow-sm flex flex-col justify-between relative overflow-hidden cursor-pointer min-h-[140px] sm:min-h-[155px]">
            <div>
                <div class="flex items-center justify-between gap-2 mb-2">
                    <span class="text-[9px] sm:text-[10px] font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap">Alokasi 2025</span>
                    <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg sm:rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                </div>
                <div class="text-xs sm:text-sm font-bold text-slate-800 leading-tight">Hak Cuti Tahunan</div>
            </div>

            <div class="my-auto pt-2 pb-1">
                <div class="flex items-baseline gap-1.5">
                    <span class="text-2xl sm:text-3xl font-black text-slate-800 leading-none">12</span>
                    <span class="text-[11px] font-semibold text-slate-400">Hari</span>
                </div>
            </div>

            <div class="pt-2 border-t border-slate-100/80 flex items-center justify-between gap-2">
                <span class="text-[10px] text-slate-400">Status Kuota</span>
                <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-100 whitespace-nowrap">100% Penuh</span>
            </div>
        </div>

        <!-- Card 2: Cuti Terpakai -->
        <div onclick="selectCutiCard(this)" class="cuti-card border rounded-2xl p-3.5 sm:p-4 shadow-sm flex flex-col justify-between relative overflow-hidden cursor-pointer min-h-[140px] sm:min-h-[155px]">
            <div>
                <div class="flex items-center justify-between gap-2 mb-2">
                    <span class="text-[9px] sm:text-[10px] font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap">Realisasi Cuti</span>
                    <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg sm:rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <div class="text-xs sm:text-sm font-bold text-slate-800 leading-tight">Cuti Terpakai</div>
            </div>

            <div class="my-auto pt-2 pb-1">
                <div class="flex items-baseline gap-1.5">
                    <span class="text-2xl sm:text-3xl font-black text-amber-500 leading-none">3</span>
                    <span class="text-[11px] font-semibold text-slate-400">Hari (25%)</span>
                </div>
            </div>

            <div class="pt-2 border-t border-slate-100/80 flex items-center justify-between gap-2">
                <span class="text-[10px] text-slate-400">Persetujuan</span>
                <span class="text-[10px] font-bold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full border border-amber-200/60 whitespace-nowrap">Disetujui</span>
            </div>
        </div>

        <!-- Card 3: Sisa Kuota (Active Green Card) -->
        <div onclick="selectCutiCard(this)" class="cuti-card active border rounded-2xl p-3.5 sm:p-4 shadow-sm flex flex-col justify-between relative overflow-hidden cursor-pointer min-h-[140px] sm:min-h-[155px]">
            <div class="card-decoration absolute -bottom-10 -right-10 w-32 h-32 bg-white rounded-full blur-2xl pointer-events-none"></div>
            
            <div class="relative z-10">
                <div class="flex items-center justify-between gap-2 mb-2">
                    <span class="text-[9px] sm:text-[10px] font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap">Saldo Cuti</span>
                    <span class="inline-flex items-center gap-1 text-[9px] sm:text-[10px] font-bold bg-emerald-50 text-emerald-800 px-2 py-0.5 rounded-full whitespace-nowrap shadow-2xs">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        <span>Tersedia</span>
                    </span>
                </div>
                <div class="text-xs sm:text-sm font-bold text-slate-800 leading-tight">Sisa Kuota Cuti</div>
            </div>

            <div class="my-auto pt-2 pb-1 relative z-10 flex items-center justify-between">
                <div class="flex items-baseline gap-1.5">
                    <span class="text-2xl sm:text-3xl font-black text-slate-800 leading-none">9</span>
                    <span class="text-[11px] font-semibold text-slate-400">Hari Kerja</span>
                </div>
                <!-- Circular Indicator Simple -->
                <span class="text-[11px] font-black px-2 py-0.5 rounded-lg bg-white/20 border border-white/30 text-white">75%</span>
            </div>

            <div class="pt-2 border-t border-slate-100/20 flex items-center justify-between gap-2 text-[10px] text-slate-400 relative z-10">
                <span>Masa Berlaku</span>
                <span class="font-medium whitespace-nowrap">31 Des 2025</span>
            </div>
        </div>

        <!-- Card 4: Izin Sakit & Khusus -->
        <div onclick="selectCutiCard(this)" class="cuti-card border rounded-2xl p-3.5 sm:p-4 shadow-sm flex flex-col justify-between relative overflow-hidden cursor-pointer min-h-[140px] sm:min-h-[155px]">
            <div>
                <div class="flex items-center justify-between gap-2 mb-2">
                    <span class="text-[9px] sm:text-[10px] font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap">Izin Khusus</span>
                    <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg sm:rounded-xl bg-indigo-50 text-indigo-500 flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                </div>
                <div class="text-xs sm:text-sm font-bold text-slate-800 leading-tight">Sakit &amp; Darurat</div>
            </div>

            <div class="my-auto pt-2 pb-1">
                <div class="flex items-baseline gap-1.5">
                    <span class="text-2xl sm:text-3xl font-black text-slate-800 leading-none">1</span>
                    <span class="text-[11px] font-semibold text-slate-400">Hari Terpakai</span>
                </div>
            </div>

            <div class="pt-2 border-t border-slate-100/80 flex items-center justify-between gap-2">
                <span class="text-[10px] text-slate-400">Status</span>
                <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-100 whitespace-nowrap">✓ Terverifikasi</span>
            </div>
        </div>
    </div>
    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Kiri: Formulir Pengajuan -->
        <div class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl p-4 sm:p-6 relative overflow-hidden">

            <div class="flex items-center space-x-4 mb-6">
                <div class="p-2.5 bg-emerald-50 rounded-xl">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <div>
                    <h2 class="text-base sm:text-[17px] font-bold text-slate-800">Formulir Pengajuan Cuti</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Lengkapi data permohonan cuti beserta catatan serah terima tugas</p>
                </div>
            </div>

            <hr class="border-slate-100 mb-6">

            <form id="form-cuti" action="{{ route('cuti.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 sm:space-y-8 pl-0 sm:pl-4">
                @csrf

                <!-- Pegawai (Otomatis Sesuai Akun Login) -->
                <div class="w-full min-w-0">
                    <label class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-3">Nama Pegawai <span class="text-red-500">*</span></label>
                    <input type="hidden" name="employee_id" id="employee_id_hidden" value="{{ $currentEmployee?->id }}" required>
                    
                    <div class="w-full bg-slate-50/80 border border-slate-200 text-slate-700 rounded-2xl p-3 sm:p-3.5 flex items-center justify-between gap-3 shadow-2xs">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-full bg-emerald-100/80 text-emerald-700 flex items-center justify-center font-bold text-sm shrink-0 border border-emerald-200/60 shadow-2xs">
                                {{ strtoupper(substr($currentEmployee ? $currentEmployee->full_name : (Auth::user()->nama ?? 'U'), 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <div class="font-bold text-slate-800 text-[13px] sm:text-sm leading-snug">
                                    {{ $currentEmployee ? $currentEmployee->full_name : (Auth::user()->nama ?? 'User') }}
                                </div>
                                <div class="text-[11px] text-slate-400 font-medium leading-none mt-1">
                                    {{ $currentEmployee ? $currentEmployee->position : 'Pegawai' }}
                                </div>
                            </div>
                        </div>
                        <div class="shrink-0 flex items-center">
                            <span class="inline-flex items-center gap-1.5 text-[10px] text-emerald-700 bg-emerald-50 border border-emerald-200/90 font-bold px-2.5 py-1 rounded-full whitespace-nowrap shadow-2xs">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Akun Aktif
                            </span>
                        </div>
                    </div>
                    @if (!$currentEmployee)
                        <p class="text-[11px] text-amber-600 mt-2 font-medium">Perhatian: Akun Anda belum tertaut dengan data pegawai di sistem. Silakan hubungi Administrator HRD.</p>
                    @endif
                </div>

                <!-- Pilih Jenis Cuti (Custom In-Card Dropdown) -->
                <div class="w-full min-w-0 border border-slate-200 rounded-xl p-4 sm:p-5 bg-slate-50/30 relative">
                    <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-2">Pilih Jenis Cuti <span class="text-red-500">*</span></label>
                    <input type="hidden" name="jenis_cuti" id="jenis_cuti_hidden" value="{{ old('jenis_cuti', 'tahunan') }}">
                    <input type="hidden" name="keterangan_jenis" id="keterangan_jenis" value="{{ old('keterangan_jenis', 'Cuti Tahunan') }}">
                    
                    <div class="relative w-full" id="custom-jenis-cuti-wrapper">
                        <!-- Custom Select Trigger Button -->
                        <button type="button" id="custom-jenis-cuti-btn" onclick="toggleJenisCutiDropdown()" class="w-full bg-white border border-slate-200 text-slate-700 text-[13px] font-medium rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 p-3.5 flex items-center justify-between shadow-sm text-left transition-all">
                            <span id="custom-jenis-cuti-selected" class="truncate font-medium text-slate-800">
                                @php
                                    $currentKet = old('keterangan_jenis', 'Cuti Tahunan');
                                    if(old('jenis_cuti') == 'sakit') $currentKet = 'Izin Sakit';
                                    elseif(old('jenis_cuti') == 'menikah') $currentKet = 'Cuti Menikah';
                                @endphp
                                {{ $currentKet }}
                            </span>
                            <svg class="w-4 h-4 text-slate-400 shrink-0 ml-2 transition-transform duration-200" id="custom-jenis-cuti-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>

                        <!-- Custom Dropdown Menu (Strictly within container) -->
                        <div id="custom-jenis-cuti-menu" class="hidden absolute left-0 right-0 top-full mt-1.5 bg-white border border-slate-200 rounded-xl shadow-xl z-30 max-h-56 overflow-y-auto py-1.5 divide-y divide-slate-50">
                            <div onclick="selectCustomJenis('tahunan', 'Cuti Tahunan')" class="px-4 py-2.5 hover:bg-emerald-50/70 hover:text-emerald-700 text-slate-700 text-[13px] font-medium cursor-pointer transition-colors flex items-center justify-between">
                                <span>Cuti Tahunan</span>
                                <span class="text-[10px] text-slate-400">Potong cuti</span>
                            </div>
                            <div onclick="selectCustomJenis('sakit', 'Izin Sakit')" class="px-4 py-2.5 hover:bg-emerald-50/70 hover:text-emerald-700 text-slate-700 text-[13px] font-medium cursor-pointer transition-colors flex items-center justify-between">
                                <span>Izin Sakit</span>
                                <span class="text-[10px] text-slate-400">Surat dokter</span>
                            </div>
                            <div onclick="selectCustomJenis('menikah', 'Cuti Menikah')" class="px-4 py-2.5 hover:bg-emerald-50/70 hover:text-emerald-700 text-slate-700 text-[13px] font-medium cursor-pointer transition-colors flex items-center justify-between">
                                <span>Cuti Menikah</span>
                                <span class="text-[10px] text-slate-400">Pernikahan</span>
                            </div>
                            <div onclick="selectCustomJenis('lainnya', 'Cuti Melahirkan')" class="px-4 py-2.5 hover:bg-emerald-50/70 hover:text-emerald-700 text-slate-700 text-[13px] font-medium cursor-pointer transition-colors flex items-center justify-between">
                                <span>Cuti Melahirkan</span>
                                <span class="text-[10px] text-slate-400">Melahirkan</span>
                            </div>
                            <div onclick="selectCustomJenis('lainnya', 'Urusan Keluarga')" class="px-4 py-2.5 hover:bg-emerald-50/70 hover:text-emerald-700 text-slate-700 text-[13px] font-medium cursor-pointer transition-colors flex items-center justify-between">
                                <span>Urusan Keluarga</span>
                                <span class="text-[10px] text-slate-400">Keperluan mendesak</span>
                            </div>
                            <div onclick="selectCustomJenis('lainnya', 'Izin Lainnya')" class="px-4 py-2.5 hover:bg-emerald-50/70 hover:text-emerald-700 text-slate-700 text-[13px] font-medium cursor-pointer transition-colors flex items-center justify-between">
                                <span>Izin Lainnya</span>
                                <span class="text-[10px] text-slate-400">Lainnya</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center text-[11px] text-slate-500 font-medium mt-3">
                        <div class="w-4 h-4 rounded-full border border-emerald-500 flex items-center justify-center mr-2 text-emerald-500 shrink-0">
                            <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <span id="keterangan-aturan">Mengurangi kuota cuti tahunan.</span>
                    </div>
                </div>

                <!-- Rentang Waktu -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-4">Rentang Waktu Cuti &amp; Durasi <span class="text-red-500">*</span></label>
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="tanggal_mulai" class="block text-[11px] text-slate-500 mb-2 font-medium">Tanggal Mulai Cuti</label>
                            <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" min="{{ now()->addDay()->format('Y-m-d') }}" required class="w-full bg-white border border-slate-200 text-slate-700 text-sm rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-3.5 pl-4 transition-colors font-medium">
                        </div>
                        <div>
                            <label for="tanggal_selesai" class="block text-[11px] text-slate-500 mb-2 font-medium">Tanggal Selesai Cuti</label>
                            <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" min="{{ now()->addDay()->format('Y-m-d') }}" required class="w-full bg-white border border-slate-200 text-slate-700 text-sm rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-3.5 pl-4 transition-colors font-medium">
                        </div>
                    </div>

                    <div class="bg-emerald-50 border border-emerald-100/90 rounded-2xl p-3.5 sm:p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0 shadow-xs">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <div class="min-w-0">
                                <div class="text-xs sm:text-[13px] font-bold text-emerald-900 leading-tight">Total Durasi Pengajuan</div>
                                <div class="text-[11px] font-medium text-emerald-700/80 mt-0.5 truncate" id="durasi-detail">Pilih tanggal mulai dan selesai cuti</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0 self-stretch sm:self-auto justify-between sm:justify-end">
                            <span class="text-[10px] sm:text-[11px] font-semibold text-emerald-700 bg-white border border-emerald-200/90 px-2.5 py-1.5 rounded-xl shadow-2xs whitespace-nowrap">
                                Sabtu &amp; Minggu Libur
                            </span>
                            <div class="bg-[#0e5c2b] text-white text-xs sm:text-[13px] font-bold px-3.5 py-1.5 rounded-xl shadow-xs whitespace-nowrap" id="durasi-total">
                                0 Hari Kerja
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="border-slate-100 my-2">

                <!-- Alasan -->
                <div>
                    <label for="alasan" class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-4">Alasan Cuti &amp; Catatan Serah Terima Tugas <span class="text-red-500">*</span></label>
                    <textarea id="alasan" name="alasan" maxlength="500" required placeholder="Contoh: Cuti untuk keperluan keluarga. Tugas harian sudah diserahterimakan kepada rekan satu tim." class="w-full bg-white border border-slate-200 text-slate-700 text-[13px] rounded-xl focus:ring-emerald-500 focus:border-emerald-500 block p-4 transition-colors h-24 resize-none leading-relaxed">{{ old('alasan') }}</textarea>
                    <div class="text-right text-[10px] text-slate-400 mt-2 font-medium"><span id="alasan-count">0</span>/500 karakter</div>
                </div>

                <!-- Berkas -->
                <div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1.5 mb-3">
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider">Berkas Pendukung</label>
                        <span class="inline-flex items-center gap-1 text-emerald-700 bg-emerald-50 border border-emerald-200/80 px-2.5 py-0.5 rounded-full text-[10px] font-semibold w-fit whitespace-nowrap">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Wajib untuk Sakit &amp; Cuti Khusus
                        </span>
                    </div>

                    <div class="space-y-3">
                        <!-- Dropzone Default Box -->
                        <div id="dropzone" class="border-2 border-dashed border-slate-200 rounded-xl p-6 sm:p-7 flex flex-col items-center justify-center text-center bg-slate-50/50 hover:bg-slate-50 hover:border-emerald-400 transition-all cursor-pointer group">
                            <div class="bg-white p-3 rounded-full shadow-sm border border-slate-100 mb-3 group-hover:scale-110 group-hover:border-emerald-200 transition-all">
                                <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                            </div>
                            <p class="text-[12px] text-slate-600 font-medium mb-1" id="dropzone-label">Tarik dan letakkan berkas di sini, atau <span class="text-emerald-600 font-bold group-hover:underline">Pilih Berkas</span></p>
                            <p class="text-[10px] text-slate-400">Bisa pilih lebih dari 1 file • Format: PDF, PNG, JPG, JPEG (Maks. 5 MB per berkas)</p>
                        </div>

                        <!-- File Selected List Container -->
                        <div id="file-list-container" class="hidden space-y-2">
                            <div class="flex items-center justify-between px-1">
                                <span class="text-[11px] font-bold text-slate-700" id="file-count-label">0 Berkas Dipilih</span>
                                <button type="button" id="btn-add-more-file" class="text-[11px] font-bold text-emerald-600 hover:text-emerald-700 flex items-center space-x-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    <span>Tambah Berkas</span>
                                </button>
                            </div>
                            <div id="file-items-list" class="space-y-2">
                                <!-- Populated dynamically by JS -->
                            </div>
                        </div>

                        <!-- Real File Input (Hidden, supports multiple) -->
                        <input type="file" id="lampiran" name="lampiran[]" multiple accept=".pdf,.png,.jpg,.jpeg,image/png,image/jpeg,application/pdf" class="hidden">
                    </div>
                </div>

                <!-- Tombol -->
                <div class="border-t border-slate-100 pt-5 flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-2.5 mt-6">
                    <button type="reset" id="btn-reset" class="btn-action-animated px-5 py-2.5 text-xs sm:text-[13px] font-semibold text-slate-700 bg-white border-2 border-slate-300 hover:border-slate-400 hover:bg-slate-50 rounded-xl cursor-pointer text-center whitespace-nowrap shadow-xs select-none">
                        Batal
                    </button>
                    <button type="submit" id="btn-submit-cuti" class="btn-action-animated px-6 py-2.5 text-xs sm:text-[13px] font-bold text-white bg-[#0e5c2b] rounded-xl shadow-md shadow-green-900/20 flex items-center justify-center gap-2 cursor-pointer whitespace-nowrap select-none group">
                        <span>Kirim Pengajuan Cuti</span>
                        <svg class="w-4 h-4 shrink-0 transition-transform duration-200 group-hover:translate-x-1 group-active:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                </div>
            </form>
        </div>

        <!-- Kanan: Pelacakan & Informasi -->
        <div class="space-y-6">

            <!-- Pelacakan Pengajuan -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6">
                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wide">Status Pengajuan Terkini</h3>
                    <span class="text-[10px] font-bold px-3 py-1 rounded-full {{ $activeRequest ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-500' }}">
                        {{ $activeRequest ? 'Menunggu Persetujuan' : 'Tidak Ada' }}
                    </span>
                </div>

                @if ($activeRequest)
                    <div class="border border-slate-200 rounded-xl p-4 mb-6">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h4 class="text-sm font-bold text-slate-800 mb-1">{{ $activeRequest->jenis_label }}</h4>
                                <div class="flex items-center text-[11px] text-slate-500">
                                    <svg class="w-3.5 h-3.5 mr-1.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <span>{{ $activeRequest->tanggal_mulai->translatedFormat('d M Y') }} – {{ $activeRequest->tanggal_selesai->translatedFormat('d M Y') }}</span>
                                </div>
                            </div>
                            <span class="bg-emerald-100 text-emerald-700 text-[10px] font-bold px-2 py-1 rounded-md">{{ $activeRequest->jumlah_hari }} Hari</span>
                        </div>
                        <div class="flex justify-between items-center text-[10px] text-slate-500 mt-4 pt-3 border-t border-slate-100">
                            <span>Tiket: <strong class="text-slate-700">{{ $activeRequest->kode_pengajuan }}</strong></span>
                            <span>Diajukan: {{ $activeRequest->created_at->translatedFormat('d M Y, H:i') }}</span>
                        </div>
                    </div>

<style>
@keyframes hourglass-spin {
    0% { transform: rotate(0deg); }
    10% { transform: rotate(180deg); }
    50% { transform: rotate(180deg); }
    60% { transform: rotate(360deg); }
    100% { transform: rotate(360deg); }
}
.hourglass-animated {
    animation: hourglass-spin 4s ease-in-out infinite;
}
@keyframes pulse-ring {
    0% { transform: scale(0.8); opacity: 0.8; }
    100% { transform: scale(1.6); opacity: 0; }
}
.pulse-animated {
    animation: pulse-ring 1.5s cubic-bezier(0.215, 0.61, 0.355, 1) infinite;
    transform-origin: center;
}
</style>
<h4 class="text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-5">Alur Persetujuan Bertingkat</h4>
                    
                    <div class="mb-5">
                        <!-- Step 1 -->
                        <div class="flex items-start gap-4 relative" style="padding-bottom: 32px;">
                            <!-- Garis penghubung -->
                            <div class="absolute" style="left: 13px; top: 32px; bottom: 0px; width: 2px; background-color: #cbd5e1; z-index: 0;"></div>

                            <div class="w-7 h-7 rounded-full bg-emerald-500 flex items-center justify-center shrink-0 border-[3px] border-white shadow-sm mt-1 relative z-10">
                                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div class="flex-1 bg-white border border-slate-100 rounded-xl p-4 shadow-sm relative z-10">
                                <div class="flex justify-between items-center mb-2">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-5 h-5 rounded-full overflow-hidden shrink-0"><img src="https://ui-avatars.com/api/?name={{ urlencode(explode(' ', $activeRequest->employee->full_name ?? '-')[0]) }}&background=1e293b&color=fff" class="w-full h-full object-cover"></div>
                                        <h5 class="text-xs font-bold text-slate-800">Pengajuan Dibuat</h5>
                                    </div>
                                    <span class="text-[9px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">Selesai</span>
                                </div>
                                <p class="text-[11px] text-slate-500 mb-2">Tiket cuti berhasil dibuat oleh {{ explode(' ', $activeRequest->employee->full_name ?? '-')[0] }}.</p>
                                <div class="text-[9px] text-slate-400 font-medium">{{ $activeRequest->created_at->translatedFormat('d M Y • H:i') }} WIB</div>
                            </div>
                        </div>

                        <!-- Step 2 -->
                        <div class="flex items-start gap-4 relative" style="padding-bottom: 32px;">
                            <!-- Garis penghubung -->
                            <div class="absolute" style="left: 13px; top: 32px; bottom: 0px; width: 2px; background-color: #cbd5e1; z-index: 0;"></div>

                            <div class="relative w-7 h-7 shrink-0 mt-1 z-10">
                                <div class="absolute inset-0 rounded-full bg-amber-400 pulse-animated opacity-75"></div>
                                <div class="relative w-7 h-7 rounded-full bg-amber-500 flex items-center justify-center border-[3px] border-white shadow-sm">
                                    <svg class="w-3 h-3 text-white hourglass-animated"  fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2a1 1 0 011 1v4.586l1.707 1.707A1 1 0 0114 10v4.586a1 1 0 01-1.707.707L11 13.414V10a1 1 0 01.293-.707L13 7.586V4a1 1 0 01-1-1z" />
                                        <path fill-rule="evenodd" d="M6 3a2 2 0 00-2 2v2.586a2 2 0 00.586 1.414l3.414 3.414-3.414 3.414A2 2 0 004 17.414V20a2 2 0 002 2h12a2 2 0 002-2v-2.586a2 2 0 00-.586-1.414l-3.414-3.414 3.414-3.414A2 2 0 0020 7.586V5a2 2 0 00-2-2H6zm2 4a1 1 0 112 0v2H8V7zm4 0a1 1 0 112 0v2h-2V7z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1 bg-amber-50 border border-amber-200 rounded-xl p-4 shadow-sm relative z-10">
                                <div class="flex justify-between items-center mb-2">
                                    <h5 class="text-xs font-bold text-slate-800">Review Admin / HRD</h5>
                                    <span class="text-[9px] font-bold text-amber-700 bg-amber-200/50 px-2 py-0.5 rounded-full">Sedang Ditinjau</span>
                                </div>
                                <p class="text-[11px] text-slate-500 mb-2">Menunggu persetujuan dari pihak yang berwenang.</p>
                                <div class="text-[10px] text-amber-600 font-bold">Estimasi: Maksimal 1x24 Jam</div>
                            </div>
                        </div>

                        <!-- Step 3 -->
                        <div class="flex items-start gap-4 relative">
                            <div class="w-7 h-7 rounded-full bg-slate-200 flex items-center justify-center shrink-0 border-[3px] border-white mt-1 shadow-sm relative z-10">
                                <svg class="w-3 h-3 text-slate-500" fill="currentColor" viewBox="0 0 24 24"><circle cx="7" cy="12" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="17" cy="12" r="1.5"/></svg>
                            </div>
                            <div class="flex-1 bg-slate-50 border border-slate-100 rounded-xl p-4 shadow-sm relative z-10">
                                <div class="flex justify-between items-center mb-2">
                                    <h5 class="text-xs font-bold text-slate-500">Pengesahan Final</h5>
                                    <span class="text-[9px] font-medium text-slate-400">Menunggu Step 2</span>
                                </div>
                                <p class="text-[11px] text-slate-400">Sistem akan menerbitkan status akhir (Disetujui/Ditolak).</p>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center py-8 text-center border border-dashed border-slate-200 rounded-xl bg-slate-50">
                        <div class="text-slate-300 mb-2">
                            <svg class="w-8 h-8 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <h4 class="text-xs font-bold text-slate-700 mb-1">Tidak Ada Pengajuan</h4>
                        <p class="text-[10px] text-slate-500">Belum ada cuti yang sedang diproses.</p>
                    </div>
                @endif
            </div>

            <!-- Riwayat Pengajuan -->
            <div id="riwayat-pengajuan" class="bg-white border border-slate-200 rounded-3xl shadow-sm p-7">
                <div class="flex justify-between items-start mb-5">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-800">Riwayat Pengajuan</h3>
                        <p class="text-[11px] text-slate-500 mt-0.5">Daftar permohonan tahun {{ date('Y') }}</p>
                    </div>
                    <span class="bg-slate-100 text-slate-600 text-[10px] font-bold px-3 py-1.5 rounded-lg">{{ $counts['semua'] }} Catatan</span>
                </div>

                <div class="flex space-x-1 mb-6 bg-slate-50/80 p-1.5 rounded-xl border border-slate-100" id="filter-riwayat">
                    <button type="button" data-filter="semua" class="filter-btn flex-1 bg-white shadow-sm text-[11px] font-bold text-emerald-700 py-2.5 rounded-lg border border-slate-100">Semua ({{ $counts['semua'] }})</button>
                    <button type="button" data-filter="disetujui" class="filter-btn flex-1 text-[11px] font-semibold text-slate-500 hover:text-slate-700 hover:bg-slate-200/50 py-2.5 rounded-lg transition-colors">Disetujui</button>
                    <button type="button" data-filter="menunggu" class="filter-btn flex-1 text-[11px] font-semibold text-slate-500 hover:text-slate-700 hover:bg-slate-200/50 py-2.5 rounded-lg transition-colors">Menunggu</button>
                    <button type="button" data-filter="ditolak" class="filter-btn flex-1 text-[11px] font-semibold text-slate-500 hover:text-slate-700 hover:bg-slate-200/50 py-2.5 rounded-lg transition-colors">Ditolak</button>
                </div>

                @if ($requests->isEmpty())
                    <div class="flex flex-col items-center justify-center py-10 text-center border-2 border-dashed border-slate-200 rounded-2xl bg-slate-50/50">
                        <h4 class="text-xs font-bold text-slate-700 mb-1">Belum Ada Riwayat</h4>
                        <p class="text-[10px] text-slate-500">Belum ada pengajuan cuti atau izin yang tercatat.</p>
                    </div>
                @else
                    <div class="max-h-[480px] overflow-y-auto -mx-2 px-2 pb-2 space-y-3">
                        @foreach ($requests as $item)
                            @php
                                $statusColor = match($item->status) {
                                    'disetujui' => 'bg-emerald-500',
                                    'ditolak' => 'bg-rose-500',
                                    default => 'bg-amber-400'
                                };
                                $statusBg = match($item->status) {
                                    'disetujui' => 'bg-emerald-50 border-emerald-200 text-emerald-700',
                                    'ditolak' => 'bg-rose-50 border-rose-200 text-rose-700',
                                    default => 'bg-amber-50 border-amber-200 text-amber-700'
                                };
                            @endphp
                            <div class="riwayat-row border border-slate-100 rounded-2xl p-3.5 flex flex-row items-center justify-between relative bg-white shadow-sm hover:shadow-md transition-all group overflow-hidden" data-status="{{ $item->status }}">
                                <!-- Side border -->
                                @if($item->status === 'disetujui')
                                    <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-emerald-500"></div>
                                @elseif($item->status === 'ditolak')
                                    <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-rose-500"></div>
                                @else
                                    <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-amber-400"></div>
                                @endif

                                <div class="pl-2.5 flex-1 min-w-0 pr-2">
                                    <h4 class="text-[12px] font-bold text-slate-800 leading-snug line-clamp-2" title="{{ $item->jenis_label }}{{ $item->keterangan_jenis ? ' - '.$item->keterangan_jenis : '' }}">{{ $item->jenis_label }}{{ $item->keterangan_jenis ? ' - '.$item->keterangan_jenis : '' }}</h4>
                                    <div class="text-[10px] text-slate-500 mt-1 flex items-center flex-wrap gap-1">
                                        <span class="truncate">{{ $item->tanggal_mulai->format('d M y') }}</span>
                                        @if($item->alasan)
                                            <span class="text-slate-300">&bull;</span>
                                            <span class="truncate">{{ Str::limit($item->alasan, 20) }}</span>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="flex items-center space-x-2 shrink-0">
                                    <!-- "1 Hari" block -->
                                    @php
                                        $isTahunan = $item->jenis_cuti === 'tahunan';
                                    @endphp
                                    <div class="{{ $isTahunan ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700' }} px-2 py-1 rounded-xl text-center leading-tight min-w-[38px]">
                                        <div class="font-black text-[12px]">{{ $item->jumlah_hari }}</div>
                                        <div class="text-[9px] font-bold capitalize">Hari</div>
                                    </div>
                                    
                                    @if (!empty($item->lampiran_list))
                                        <div class="flex items-center space-x-1">
                                            @foreach ($item->lampiran_list as $fIdx => $filePath)
                                                <a href="{{ asset('storage/' . $filePath) }}" target="_blank" title="Berkas {{ $fIdx + 1 }}" class="p-1.5 border border-slate-200 rounded-lg text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 hover:border-emerald-200 transition-colors">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif
                                    
                                    <!-- Status pill -->
                                    <div class="border {{ $item->status === 'disetujui' ? 'bg-emerald-50 border-emerald-200 text-emerald-700' : ($item->status === 'ditolak' ? 'bg-rose-50 border-rose-200 text-rose-700' : 'bg-amber-50 border-amber-200 text-amber-700') }} font-bold px-2 py-1 rounded-full text-[10px] flex items-center space-x-1 justify-center">
                                        @if($item->status === 'disetujui')
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                                        @elseif($item->status === 'ditolak')
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        @else
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        @endif
                                        <span>{{ ucfirst($item->status) }}</span>
                                    </div>
                                    
                                    <!-- Action buttons if pending -->
                                    @if($item->status === 'menunggu')
                                        <form action="{{ route('cuti.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Batalkan pengajuan ini?')">
                                            @csrf @method('DELETE')
                                            <button title="Batalkan" class="p-1 text-slate-300 hover:text-rose-500 rounded transition-colors">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                        <p id="riwayat-kosong" class="hidden text-center text-[10px] text-slate-400 py-6">Tidak ada pengajuan dengan status ini.</p>
                    </div>

                    <button class="w-full mt-4 bg-slate-50 hover:bg-slate-100 text-slate-600 font-bold text-[11px] py-3 rounded-xl transition-colors">
                        Lihat Seluruh Arsip (2024 & 2025)
                    </button>
                @endif
            </div>

            <!-- Jadwal Cuti Rekan -->
            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
                <div class="flex justify-between items-center mb-3">
                    <h3 class="text-[11px] font-bold text-slate-800 flex items-center">
                        <svg class="w-3.5 h-3.5 mr-1.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        Jadwal Cuti Rekan Kerja
                    </h3>
                    <span class="text-[9px] text-slate-400 font-mono">30 hari ke depan</span>
                </div>
                <p class="text-[9px] text-slate-500 mb-4 leading-tight">Pastikan jadwal cuti Anda tidak bersamaan dengan rekan satu divisi.</p>

                <div class="space-y-3">
                    @forelse ($upcomingLeaves as $leave)
                        <div class="flex justify-between items-center text-[10px]">
                            <div class="flex items-center space-x-2">
                                <div class="w-1.5 h-1.5 rounded-full bg-rose-500"></div>
                                <span class="font-bold text-slate-800">{{ $leave->employee->full_name ?? '-' }}</span>
                                <span class="text-slate-400">({{ $leave->employee->department ?? '-' }})</span>
                            </div>
                            <span class="bg-rose-50 text-rose-600 font-bold px-1.5 py-0.5 rounded whitespace-nowrap">{{ $leave->tanggal_mulai->format('d/m') }} – {{ $leave->tanggal_selesai->format('d/m') }}</span>
                        </div>
                    @empty
                        <p class="text-[10px] text-slate-400 text-center py-2">Tidak ada rekan kerja yang dijadwalkan cuti.</p>
                    @endforelse
                </div>
            </div>

            <div id="aturan-pengajuan" class="bg-emerald-50/50 border border-emerald-100 rounded-xl p-4 flex items-start space-x-2">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <div>
                    <h4 class="text-[10px] font-bold text-emerald-800 mb-1">Aturan Pengajuan</h4>
                    <ul class="text-[9px] text-emerald-700/80 leading-relaxed list-disc pl-3 space-y-0.5">
                        <li>Cuti tahunan disarankan diajukan paling lambat 3 hari sebelum tanggal cuti.</li>
                        <li>Hak cuti tahunan adalah 12 hari kerja per tahun.</li>
                        <li>Cuti menikah dan izin sakit wajib melampirkan surat keterangan.</li>
                        <li>Sabtu dan Minggu tidak dihitung sebagai hari cuti.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>


@endsection