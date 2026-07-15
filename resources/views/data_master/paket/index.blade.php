@extends('layouts.app')

@section('title', 'Request Upgrade/Downgrade')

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
    .dark table.dataTable thead th, .dark table.dataTable thead td { 
        color: var(--color-primary-300) !important; 
    }
    .dark table.dataTable thead th:hover { 
        color: white !important; 
    }
    table.dataTable { 
        width: 100% !important;
     }

    div.dt-container > div.grid:first-of-type, div.dt-container > div.grid:last-of-type { 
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
    div.dt-container > div.grid:first-of-type > div, div.dt-container > div.grid:last-of-type > div { 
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
        border-top: 1px solid var(--color-primary-100) !important; }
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
    .dt-search input { 
        width: 100% !important; 
    }
    .dt-search label { 
        display: none !important; 
    }

    @media (min-width: 640px) {
        div.dt-container > div.grid:first-of-type, div.dt-container > div.grid:last-of-type { 
            flex-direction: row !important; 
            justify-content: space-between !important; 
        }
        div.dt-container > div.grid:first-of-type > div, div.dt-container > div.grid:last-of-type > div { 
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
        .dt-search input { 
            width: auto !important; 
        }
    }
    .dt-info { 
        padding-top: 0 !important; 
        margin-top: 0 !important; 
    }

    .service-card { 
        transition: all 0.3s ease; 
    }
    .service-card.active-upgrade { 
        border-color: var(--color-accent);
        box-shadow: 0 0 0 2px var(--color-accent), 0 4px 20px -2px rgba(228, 14, 115, 0.15); 
    }
    .service-card.active-downgrade { 
        border-color: #f59e0b; 
        box-shadow: 0 0 0 2px #f59e0b, 0 4px 20px -2px rgba(245, 158, 11, 0.15); 
    }
    .dark .service-card.active-upgrade { 
        box-shadow: 0 0 0 2px var(--color-accent), 0 4px 20px -2px rgba(228, 14, 115, 0.3); 
    }
    .dark .service-card.active-downgrade { 
        box-shadow: 0 0 0 2px #f59e0b, 0 4px 20px -2px rgba(245, 158, 11, 0.3); 
        }
</style>

<div class="flex flex-col gap-6">

    <div>
        <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Request Perubahan Layanan</h1>
        <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Kelola dan setujui permintaan pelanggan yang ingin berpindah paket layanan.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        
        <div id="cardUpgrade" onclick="selectServiceType('upgrade')" class="service-card bg-white dark:bg-primary-900 rounded-2xl border-2 border-primary-100 dark:border-primary-800 p-6 cursor-pointer hover:-translate-y-1 group relative overflow-hidden flex flex-col justify-between">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-accent/5 dark:bg-accent/10 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
            
            <div class="flex items-start gap-5 relative z-10 mb-5">
                <div class="w-14 h-14 rounded-xl bg-pink-50 dark:bg-accent/20 flex items-center justify-center shrink-0 border border-pink-100 dark:border-accent/30 text-accent group-hover:bg-accent group-hover:text-white transition-colors duration-300">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-1.5 group-hover:text-accent transition-colors">Request Upgrade</h3>
                    <p class="text-[13px] text-primary-500 dark:text-primary-400 leading-relaxed">Daftar pelanggan yang mengajukan peningkatan spesifikasi paket dan fitur layanan.</p>
                </div>
            </div>

            <div class="pt-4 border-t border-primary-50 dark:border-primary-800/60 flex items-center justify-between relative z-10">
                <div class="flex items-center gap-3">
                    <span class="flex h-3 w-3 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-accent opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-accent"></span>
                    </span>
                    <span class="text-[13px] font-bold text-primary-900 dark:text-white">12 Pelanggan</span>
                </div>
            </div>
            
            <div class="indicator-icon hidden absolute top-4 right-4 text-accent z-20">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
            </div>
        </div>

        <div id="cardDowngrade" onclick="selectServiceType('downgrade')" class="service-card bg-white dark:bg-primary-900 rounded-2xl border-2 border-primary-100 dark:border-primary-800 p-6 cursor-pointer hover:-translate-y-1 group relative overflow-hidden flex flex-col justify-between">
            <div class="absolute -right-6 -top-6 w-24 h-24 bg-amber-50 dark:bg-amber-900/20 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
            
            <div class="flex items-start gap-5 relative z-10 mb-5">
                <div class="w-14 h-14 rounded-xl bg-amber-50 dark:bg-amber-900/30 flex items-center justify-center shrink-0 border border-amber-100 dark:border-amber-900/50 text-amber-500 group-hover:bg-amber-500 group-hover:text-white transition-colors duration-300">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6" /></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-1.5 group-hover:text-amber-500 transition-colors">Request Downgrade</h3>
                    <p class="text-[13px] text-primary-500 dark:text-primary-400 leading-relaxed">Daftar pelanggan yang mengajukan penurunan spesifikasi paket layanan mereka.</p>
                </div>
            </div>

            <div class="pt-4 border-t border-primary-50 dark:border-primary-800/60 flex items-center justify-between relative z-10">
                <div class="flex items-center gap-3">
                    <span class="flex h-3 w-3 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-500 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-amber-500"></span>
                    </span>
                    <span class="text-[13px] font-bold text-primary-900 dark:text-white">3 Pelanggan</span>
                </div>
            </div>
            
            <div class="indicator-icon hidden absolute top-4 right-4 text-amber-500 z-20">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
            </div>
        </div>

    </div>

    <div id="emptyState" class="bg-white dark:bg-primary-900 p-10 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm flex flex-col items-center justify-center text-center transition-all duration-300 min-h-[300px]">
        <div class="w-20 h-20 bg-primary-50 dark:bg-primary-800/50 rounded-full flex items-center justify-center text-primary-300 dark:text-primary-600 mb-4">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122" /></svg>
        </div>
        <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-2">Belum Ada Pilihan</h3>
        <p class="text-[14px] text-primary-500 dark:text-primary-400 max-w-sm">Silakan klik salah satu kartu layanan di atas (Upgrade atau Downgrade) untuk memunculkan daftar pelanggan</p>
    </div>

    <div id="tableContainer" class="hidden bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm !overflow-visible">
        
        <div class="flex items-center justify-between gap-4 mb-6 pb-4 border-b border-primary-100 dark:border-primary-800">
            <div class="flex items-center gap-3">
                <h3 id="tableTitle" class="text-lg font-bold text-primary-900 dark:text-white">Daftar Antrean</h3>
                <span id="tableBadge" class="px-2.5 py-0.5 text-[11px] font-bold rounded-md bg-primary-100 dark:bg-primary-800 text-primary-800 dark:text-primary-200 uppercase tracking-wider">Loading...</span>
            </div>
            
            <button onclick="openModal('modalTambahData')" class="px-4 py-2 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-md hover:bg-primary-800 dark:hover:bg-gray-100 transition-all flex items-center justify-center gap-2 text-[13px] w-full sm:w-auto cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                Tambah Data
            </button>
        </div>

        <div class="overflow-x-auto w-full pb-2">
            <table id="requestTable" class="w-full text-left border-collapse !border-b-0 min-w-[850px]">
                <thead>
                    <tr class="text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">
                        <th class="py-4 px-4 w-12">No</th>
                        <th class="py-4 px-4">Nama Pelanggan</th>
                        <th class="py-4 px-4">Paket Saat Ini</th>
                        <th class="py-4 px-4">Request Paket</th>
                        <th class="py-4 px-4">Tanggal Pengajuan</th>
                        <th class="py-4 px-4 text-center w-36">Aksi (Approve)</th>
                    </tr>
                </thead>
                <tbody class="text-[14px] text-primary-700 dark:text-primary-300">
                    </tbody>
            </table>
        </div>
    </div>
</div>

<x-modal id="modalTambahData" title="Tambah Data">
    <div class="space-y-4">
        <p class="text-sm text-primary-500 dark:text-primary-400">Gunakan form ini jika pelanggan meminta perubahan paket secara offline (misal via Telepon/Email) dan Anda perlu memasukkannya ke dalam sistem.</p>
        
        <div>
            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Pilih Pelanggan (Perusahaan)</label>
            <select class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px]">
                <option>PT Maju Mundur Sentosa</option>
                <option>Kopi Senja Utama</option>
            </select>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Tipe Request</label>
                <select class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px]">
                    <option>Upgrade Paket</option>
                    <option>Downgrade Paket</option>
                </select>
            </div>
            <div>
                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Pilih Paket Tujuan</label>
                <select class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px]">
                    <option>Pro Plan</option>
                    <option>Enterprise Plan</option>
                </select>
            </div>
        </div>
    </div>
    <x-slot name="footer">
        <button onclick="closeModal('modalTambahData')" class="px-4 py-2 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">Batal</button>
        <button class="px-4 py-2 text-[14px] font-bold text-white bg-accent hover:bg-opacity-90 rounded-lg shadow-md transition-colors cursor-pointer w-full sm:w-auto">Simpan Data</button>
    </x-slot>
</x-modal>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.tailwindcss.js"></script>

<script>
    let datatable; 

    const dataUpgradeRequests = [
        { id: 1, nama: "PT Nusantara Digital", email: "admin@nusantara.co.id", current: "Starter Plan", request: "Pro Plan", tgl: "18 Mei 2026" },
        { id: 2, nama: "Kopi Senja (Pusat)", email: "billing@kopisenja.com", current: "Pro Plan", request: "Enterprise Plan", tgl: "17 Mei 2026" },
        { id: 3, nama: "CV Abadi Jaya", email: "finance@abadijaya.net", current: "Starter Plan", request: "Pro Plan", tgl: "15 Mei 2026" }
    ];

    const dataDowngradeRequests = [
        { id: 1, nama: "Toko Sinar Terang", email: "owner@sinarterang.id", current: "Enterprise Plan", request: "Pro Plan", tgl: "14 Mei 2026" },
        { id: 2, nama: "Budi Santoso", email: "budi.s@gmail.com", current: "Pro Plan", request: "Starter Plan", tgl: "12 Mei 2026" }
    ];

    $(document).ready(function() {
        datatable = $('#requestTable').DataTable({
            responsive: true,
            language: {
                search: "", 
                searchPlaceholder: "Cari nama pelanggan...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                emptyTable: "Pilih kategori di atas untuk melihat data."
            },
            layout: {
                topStart: 'search',
                topEnd: null,
                bottomStart: ['pageLength', 'info'],
                bottomEnd: 'paging'
            },
            columns: [
                { data: 'id', className: 'py-4 px-4  font-bold text-primary-900 dark:text-white' },
                { 
                    data: null, 
                    className: 'py-4 px-4  font-bold text-primary-900 dark:text-white',
                    render: function(data, type, row) {
                        return `
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-primary-100 dark:bg-primary-800 flex items-center justify-center shrink-0 border border-primary-200 dark:border-primary-700">
                                    <span class="text-xs font-bold text-primary-600 dark:text-primary-300">${row.nama.charAt(0)}</span>
                                </div>
                                <div>
                                    <div class="font-bold text-primary-900 dark:text-white leading-tight">${row.nama}</div>
                                    <div class="text-[11px] text-primary-400">${row.email}</div>
                                </div>
                            </div>
                        `;
                    }
                },
                { 
                    data: 'current', 
                    className: 'py-4 px-4  font-bold text-primary-900 dark:text-white',
                    render: function(data) {
                        return `<span class="px-2.5 py-1 text-[11px] font-bold rounded-md border border-primary-200 dark:border-primary-700 text-primary-600 dark:text-primary-300 bg-primary-50 dark:bg-primary-950 uppercase">${data}</span>`;
                    }
                },
                { 
                    data: 'request', 
                    className: 'py-4 px-4  font-bold text-primary-900 dark:text-white',
                    render: function(data) {
                        let colorClass = data.includes("Enterprise") ? "bg-accent/10 text-accent border border-accent/20" : "bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 border border-blue-200 dark:border-blue-800";
                        return `<span class="px-2.5 py-1 text-[11px] font-bold rounded-md uppercase ${colorClass}">${data}</span>`;
                    }
                },
                { data: 'tgl', className: 'py-4 px-4 text-[13px] font-bold text-primary-900 dark:text-white' },
                { 
                    data: null, 
                    className: 'py-4 px-4  font-bold text-primary-900 dark:text-white',
                    render: function(data, type, row) {
                        return `
                            <div class="flex items-center justify-center gap-2">
                                <button onclick="alert('Permintaan disetujui untuk ${row.nama}')" title="Setujui" class="w-8 h-8 rounded-lg bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 text-green-600 dark:text-green-500 hover:bg-green-500 hover:text-white transition-colors flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                </button>
                                <button onclick="alert('Permintaan ditolak untuk ${row.nama}')" title="Tolak" class="w-8 h-8 rounded-lg bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 text-red-600 dark:text-red-500 hover:bg-red-600 hover:text-white transition-colors flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>
                        `;
                    }
                }
            ]
        });
    });

    function selectServiceType(type) {
        const cardUpgrade = $('#cardUpgrade');
        const cardDowngrade = $('#cardDowngrade');

        cardUpgrade.removeClass('active-upgrade');
        cardDowngrade.removeClass('active-downgrade');
        cardUpgrade.find('.indicator-icon').addClass('hidden');
        cardDowngrade.find('.indicator-icon').addClass('hidden');

        datatable.clear();

        if (type === 'upgrade') {
            cardUpgrade.addClass('active-upgrade');
            cardUpgrade.find('.indicator-icon').removeClass('hidden');
            
            $('#tableTitle').text("Antrean Request Upgrade");
            $('#tableBadge').text("Mode Upgrade")
                .removeClass()
                .addClass("px-2.5 py-0.5 text-[11px] font-bold rounded-md bg-pink-100 dark:bg-accent/20 text-accent uppercase tracking-wider");
            
            datatable.rows.add(dataUpgradeRequests);
        } else {
            cardDowngrade.addClass('active-downgrade');
            cardDowngrade.find('.indicator-icon').removeClass('hidden');
            
            $('#tableTitle').text("Antrean Request Downgrade");
            $('#tableBadge').text("Mode Downgrade")
                .removeClass()
                .addClass("px-2.5 py-0.5 text-[11px] font-bold rounded-md bg-amber-100 dark:bg-amber-900/30 text-amber-600 dark:text-amber-500 uppercase tracking-wider");
            
            datatable.rows.add(dataDowngradeRequests);
        }

        datatable.draw();

        if ($('#emptyState').is(':visible')) {
            $('#emptyState').hide();
            $('#tableContainer').removeClass('hidden').hide().fadeIn(400, function() {
                datatable.columns.adjust().responsive.recalc();
            });
        } else {
            datatable.columns.adjust().responsive.recalc();
        }
    }
</script>
@endsection
