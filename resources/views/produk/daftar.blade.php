@extends('layouts.app')

@section('title', 'Daftar Produk')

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
        div.dt-container > div.grid:first-of-type > div#customFilterWrapper { 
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
</style>

<div class="flex flex-col gap-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Katalog Produk</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Kelola lisensi layanan SaaS, modul IT, dan infrastruktur perangkat keras Fibertrust.</p>
        </div>
        
        <a href="{{ route('produk.tambah') }}" class="px-4 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-md hover:bg-primary-800 dark:hover:bg-gray-100 transition-all flex items-center gap-2 text-[14px] w-fit">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
            Tambah Produk
        </a>
    </div>

    <div id="customFilterWrapper" class="hidden flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <select id="dtFilterKategori" class="w-full sm:w-auto px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[13px] font-medium cursor-pointer transition-colors">
            <option value="">Semua Kategori</option>
            <option value="Hardware">Hardware</option>
            <option value="Software/SaaS">Software/SaaS</option>
            <option value="Layanan IT">Layanan IT</option>
        </select>
        
        <select id="dtFilterStatus" class="w-full sm:w-auto px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[13px] font-medium cursor-pointer transition-colors">
            <option value="">Semua Status</option>
            <option value="Tersedia">Tersedia</option>
            <option value="Habis">Habis</option>
        </select>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm !overflow-visible transition-colors duration-300">
        <div class="overflow-x-auto w-full pb-2">
            <table id="productTable" class="w-full text-left border-collapse !border-b-0 min-w-[850px]">
                <thead>
                    <tr class="border-b border-primary-50 dark:border-primary-800 text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">
                        <th class="py-4 px-4 w-12">No</th>
                        <th class="py-4 px-4">Info Produk / Layanan</th>
                        <th class="py-4 px-4">Kategori</th>
                        <th class="py-4 px-4">Harga Satuan</th>
                        <th class="py-4 px-4">Stok/Kuota</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 px-4 text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-[14px] text-primary-700 dark:text-primary-300 divide-y divide-primary-50 dark:divide-primary-800/60">
                    
                    <tr class="hover:bg-primary-50/30 dark:hover:bg-primary-950/20 transition-colors">
                        <td class="py-4 px-4 font-semibold text-primary-900 dark:text-white">1</td>
                        <td class="py-4 px-4">
                            <div class="flex items-center gap-3">
                                <div>
                                    <div class="font-bold text-primary-900 dark:text-white">Fibertrust Patch Cord Single-Mode 3m</div>
                                    <div class="text-[11px] text-primary-400 uppercase tracking-wider">SKU: FBT-HWD-001</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4"><x-badge type="outline">Hardware</x-badge></td>
                        <td class="py-4 px-4 font-semibold text-primary-900 dark:text-white">Rp 125.000</td>
                        <td class="py-4 px-4 font-medium">142</td>
                        <td class="py-4 px-4"><x-badge type="success">Tersedia</x-badge></td>
                        <td class="py-4 px-4">
                            <div class="flex items-center justify-center gap-2">
                                <button onclick="openModal('modalEditProduk')" class="p-1.5 text-primary-400 hover:text-primary-900 dark:hover:text-white cursor-pointer"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></button>
                                <button onclick="openModal('modalHapusProduk')" class="p-1.5 text-primary-400 hover:text-red-500 cursor-pointer"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-16v1a3 3 0 01-6 0V4m6 0h1.5m-9 0H5" /></svg></button>
                            </div>
                        </td>
                    </tr>

                    <tr class="hover:bg-primary-50/30 dark:hover:bg-primary-950/20 transition-colors">
                        <td class="py-4 px-4 font-semibold text-primary-900 dark:text-white">2</td>
                        <td class="py-4 px-4">
                            <div class="flex items-center gap-3">
                                <div>
                                    <div class="font-bold text-primary-900 dark:text-white">Enterprise Productivity Hub License (Annual)</div>
                                    <div class="text-[11px] text-primary-400 uppercase tracking-wider">SKU: FBT-SFT-002</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4"><x-badge type="primary">Software/SaaS</x-badge></td>
                        <td class="py-4 px-4 font-semibold text-primary-900 dark:text-white">Rp 2.400.000</td>
                        <td class="py-4 px-4 font-medium">999+</td>
                        <td class="py-4 px-4"><x-badge type="success">Tersedia</x-badge></td>
                        <td class="py-4 px-4">
                            <div class="flex items-center justify-center gap-2">
                                <button onclick="openModal('modalEditProduk')" class="p-1.5 text-primary-400 hover:text-primary-900 dark:hover:text-white cursor-pointer"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></button>
                                <button onclick="openModal('modalHapusProduk')" class="p-1.5 text-primary-400 hover:text-red-500 cursor-pointer"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-16v1a3 3 0 01-6 0V4m6 0h1.5m-9 0H5" /></svg></button>
                            </div>
                        </td>
                    </tr>

                    <tr class="hover:bg-primary-50/30 dark:hover:bg-primary-950/20 transition-colors">
                        <td class="py-4 px-4 font-semibold text-primary-900 dark:text-white">3</td>
                        <td class="py-4 px-4">
                            <div class="flex items-center gap-3">
                                <div>
                                    <div class="font-bold text-primary-900 dark:text-white">Premium Cloud Server Setup & Maintenance</div>
                                    <div class="text-[11px] text-primary-400 uppercase tracking-wider">SKU: FBT-SRV-003</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4"><x-badge type="outline">Layanan IT</x-badge></td>
                        <td class="py-4 px-4 font-semibold text-primary-900 dark:text-white">Rp 4.500.000</td>
                        <td class="py-4 px-4 font-medium text-red-500">0</td>
                        <td class="py-4 px-4"><x-badge type="danger">Habis</x-badge></td>
                        <td class="py-4 px-4">
                            <div class="flex items-center justify-center gap-2">
                                <button onclick="openModal('modalEditProduk')" class="p-1.5 text-primary-400 hover:text-primary-900 dark:hover:text-white cursor-pointer"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></button>
                                <button onclick="openModal('modalHapusProduk')" class="p-1.5 text-primary-400 hover:text-red-500 cursor-pointer"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-16v1a3 3 0 01-6 0V4m6 0h1.5m-9 0H5" /></svg></button>
                            </div>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>
    </div>
</div>

<x-modal id="modalEditProduk" title="Quick Update Produk Fibertrust">
    <div class="space-y-4">
        <div>
            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Harga Satuan (Rp)</label>
            <input type="number" value="125000" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Stok / Kuota</label>
                <input type="number" value="142" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">
            </div>
            <div>
                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Status</label>
                <select class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px]">
                    <option selected>Tersedia</option>
                    <option>Habis</option>
                </select>
            </div>
        </div>
    </div>
    <x-slot name="footer">
        <button onclick="closeModal('modalEditProduk')" class="px-4 py-2 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">Batal</button>
        <button class="px-4 py-2 text-[14px] font-bold text-white bg-primary-900 hover:bg-primary-800 rounded-lg shadow-md transition-colors cursor-pointer w-full sm:w-auto">Update Data</button>
    </x-slot>
</x-modal>

<x-modal id="modalHapusProduk" title="Konfirmasi Hapus" maxWidth="sm:max-w-sm">
    <div class="flex flex-col items-center text-center gap-4 text-primary-700 dark:text-primary-300 py-2">
        <div class="w-16 h-16 rounded-full bg-red-100 dark:bg-red-900/30 flex items-center justify-center shrink-0 text-red-600">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>
        <h4 class="text-lg font-bold text-primary-900 dark:text-white">Hapus Produk Ini?</h4>
        <p class="text-[14px] font-medium leading-relaxed">Produk atau layanan yang dihapus tidak akan dipasarkan lagi ke client. Lanjutkan?</p>
    </div>
    <x-slot name="footer">
        <button onclick="closeModal('modalHapusProduk')" class="px-4 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">Batal</button>
        <button class="px-4 py-2.5 text-[14px] font-bold text-white bg-red-600 hover:bg-red-700 rounded-lg shadow-md transition-colors cursor-pointer w-full sm:w-auto">Ya, Hapus Data</button>
    </x-slot>
</x-modal>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.tailwindcss.js"></script>

<script>
    $(document).ready(function() {
        var table = $('#productTable').DataTable({
            responsive: true,
            language: {
                search: "", 
                searchPlaceholder: "Cari produk atau SKU...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            },
            layout: {
                topStart: 'search',
                topEnd: null,
                bottomStart: ['pageLength', 'info'],
                bottomEnd: 'paging'
            }
        });

        $('#customFilterWrapper')
            .removeClass('hidden')
            .css('display', 'flex')
            .appendTo('div.dt-container > div.grid:first-of-type');

        $('#dtFilterKategori').on('change', function() {
            table.column(2).search(this.value).draw();
        });
        
        $('#dtFilterStatus').on('change', function() {
            table.column(5).search(this.value).draw();
        });
    });
</script>
@endsection