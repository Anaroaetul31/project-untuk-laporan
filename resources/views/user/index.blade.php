@extends('layouts.app')

@section('title', 'Manajemen User')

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

        div.dt-container > div.grid:first-of-type > div#customFilterWrapper {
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

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Manajemen User</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Kelola hak akses, profil, dan status pengguna.</p>
        </div>
        
        <button onclick="openModal('modalTambahUser')" class="px-4 py-2.5 bg-primary-900 dark:bg-white text-white dark:text-primary-900 rounded-xl font-semibold shadow-md hover:bg-primary-800 dark:hover:bg-gray-100 transition-all flex items-center gap-2 text-[14px] w-fit cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
            Tambah User
        </button>
    </div>

    <div id="customFilterWrapper" class="hidden flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <select id="dtFilterRole" class="w-full sm:w-auto px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[13px] font-medium cursor-pointer transition-colors">
            <option value="">Semua Role</option>
            <option value="Super Admin">Super Admin</option>
            <option value="Manager">Manager</option>
            <option value="Staff">Staff</option>
        </select>
        
        <select id="dtFilterStatus" class="w-full sm:w-auto px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[13px] font-medium cursor-pointer transition-colors">
            <option value="">Semua Status</option>
            <option value="Aktif">Aktif</option>
            <option value="Nonaktif">Nonaktif</option>
        </select>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm !overflow-visible transition-colors duration-300">
        <div class="overflow-x-auto w-full pb-2">
            <table id="userTable" class="w-full text-left border-collapse !border-b-0 min-w-[700px]">
                <thead>
                    <tr class="border-b border-primary-50 dark:border-primary-800 text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider">
                        <th class="py-4 px-4 w-16">No</th>
                        <th class="py-4 px-4">Nama</th>
                        <th class="py-4 px-4">Role</th>
                        <th class="py-4 px-4">Status</th>
                        <th class="py-4 px-4 text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-[14px] text-primary-700 dark:text-primary-300 divide-y divide-primary-50 dark:divide-primary-800/60">
                    <tr class="hover:bg-primary-50/30 dark:hover:bg-primary-950/20 transition-colors">
                        <td class="py-4 px-4 font-semibold text-primary-900 dark:text-white">1</td>
                        <td class="py-4 px-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full overflow-hidden bg-primary-100 shrink-0"><img src="https://ui-avatars.com/api/?name=Musharof&background=1e1e2d&color=fff" alt="Avatar"></div>
                                <div>
                                    <div class="font-bold text-primary-900 dark:text-white">Musharof Chowdhury</div>
                                    <div class="text-xs text-primary-400">musharof@fibertrust.com</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4"><x-badge type="primary">Super Admin</x-badge></td>
                        <td class="py-4 px-4"><x-badge type="success">Aktif</x-badge></td>
                        <td class="py-4 px-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('user.permission') }}" title="Atur Permission" class="p-1.5 text-primary-400 hover:text-accent transition-colors cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                                </a>
                                <button onclick="openModal('modalEditUser')" class="p-1.5 text-primary-400 hover:text-primary-900 dark:hover:text-white cursor-pointer"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></button>
                                <button onclick="openModal('modalHapusUser')" class="p-1.5 text-primary-400 hover:text-red-500 cursor-pointer"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-16v1a3 3 0 01-6 0V4m6 0h1.5m-9 0H5" /></svg></button>
                            </div>
                        </td>
                    </tr>
                    <tr class="hover:bg-primary-50/30 dark:hover:bg-primary-950/20 transition-colors">
                        <td class="py-4 px-4 font-semibold text-primary-900 dark:text-white">2</td>
                        <td class="py-4 px-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full overflow-hidden bg-primary-100 shrink-0"><img src="https://ui-avatars.com/api/?name=Natalia&background=e40e73&color=fff" alt="Avatar"></div>
                                <div>
                                    <div class="font-bold text-primary-900 dark:text-white">Natalia Brak</div>
                                    <div class="text-xs text-primary-400">natalia@fibertrust.com</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4"><x-badge type="primary">Manager</x-badge></td>
                        <td class="py-4 px-4"><x-badge type="success">Aktif</x-badge></td>
                        <td class="py-4 px-4">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('user.permission') }}" title="Atur Permission" class="p-1.5 text-primary-400 hover:text-accent transition-colors cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                                </a>
                                <button onclick="openModal('modalEditUser')" class="p-1.5 text-primary-400 hover:text-primary-900 dark:hover:text-white cursor-pointer"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg></button>
                                <button onclick="openModal('modalHapusUser')" class="p-1.5 text-primary-400 hover:text-red-500 cursor-pointer"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-16v1a3 3 0 01-6 0V4m6 0h1.5m-9 0H5" /></svg></button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<x-modal id="modalTambahUser" title="Tambah User Baru">
    <div class="space-y-4">
        <div>
            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Nama Lengkap</label>
            <input type="text" placeholder="Masukkan nama..." class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">
        </div>
        <div>
            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Email</label>
            <input type="email" placeholder="contoh@fibertrust.com" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">
        </div>
        <div>
            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Role</label>
            <select class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px]">
                <option>Super Admin</option>
                <option>Manager</option>
                <option>Staff</option>
            </select>
        </div>
    </div>
    <x-slot name="footer">
        <button onclick="closeModal('modalTambahUser')" class="px-4 py-2 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer">Batal</button>
        <button class="px-4 py-2 text-[14px] font-bold text-white bg-accent hover:bg-opacity-90 rounded-lg shadow-md transition-colors cursor-pointer">Simpan User</button>
    </x-slot>
</x-modal>

<x-modal id="modalEditUser" title="Edit Data User">
    <div class="space-y-4">
        <div>
            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Nama Lengkap</label>
            <input type="text" value="Musharof Chowdhury" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">
        </div>
        <div>
            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Email</label>
            <input type="email" value="musharof@fibertrust.com" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Role</label>
                <select class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px]">
                    <option selected>Super Admin</option>
                    <option>Manager</option>
                    <option>Staff</option>
                </select>
            </div>
            <div>
                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Status</label>
                <select class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px]">
                    <option selected>Aktif</option>
                    <option>Nonaktif</option>
                </select>
            </div>
        </div>
    </div>
    <x-slot name="footer">
        <button onclick="closeModal('modalEditUser')" class="px-4 py-2 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer">Batal</button>
        <button class="px-4 py-2 text-[14px] font-bold text-white bg-accent hover:bg-opacity-90 rounded-lg shadow-md transition-colors cursor-pointer">Update Data</button>
    </x-slot>
</x-modal>

<x-modal id="modalHapusUser" title="Konfirmasi Hapus" maxWidth="sm:max-w-sm">
    <div class="flex flex-col items-center text-center gap-4 text-primary-700 dark:text-primary-300 py-2">
        <div class="w-16 h-16 rounded-full bg-red-100 dark:bg-red-900/30 flex items-center justify-center shrink-0 text-red-600">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>
        <h4 class="text-lg font-bold text-primary-900 dark:text-white">Hapus User Ini?</h4>
        <p class="text-[14px] font-medium leading-relaxed">Apakah Anda yakin ingin menghapus data pengguna ini? Data yang dihapus <span class="font-bold text-red-500">tidak dapat dikembalikan</span>.</p>
    </div>
    <x-slot name="footer">
        <button onclick="closeModal('modalHapusUser')" class="px-4 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">Batal</button>
        <button class="px-4 py-2.5 text-[14px] font-bold text-white bg-red-600 hover:bg-red-700 rounded-lg shadow-md transition-colors cursor-pointer w-full sm:w-auto">Ya, Hapus Data</button>
    </x-slot>
</x-modal>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.0.3/js/dataTables.tailwindcss.js"></script>

<script>
    $(document).ready(function() {
        var table = $('#userTable').DataTable({
            responsive: true,
            language: {
                search: "", 
                searchPlaceholder: "Cari data user...",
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

        $('#dtFilterRole').on('change', function() {
            table.column(2).search(this.value).draw();
        });
        $('#dtFilterStatus').on('change', function() {
            table.column(3).search(this.value).draw();
        });
    });
</script>
@endsection