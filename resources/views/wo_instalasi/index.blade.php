@extends('layouts.app')

@section('title', 'WO Instalasi')

@section('content')
<link rel="stylesheet" href="https://cdn.datatables.net/2.0.3/css/dataTables.tailwindcss.css">

<style>
    .table-container::-webkit-scrollbar {
        height: 10px;
    }
    .table-container::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 8px;
    }
    .dark .table-container::-webkit-scrollbar-track {
        background: #1e293b;
    }
    .table-container::-webkit-scrollbar-thumb {
        background: #94a3b8;
        border-radius: 8px;
        border: 2px solid #f1f5f9;
    }
    .dark .table-container::-webkit-scrollbar-thumb {
        border-color: #1e293b;
    }
    .table-container::-webkit-scrollbar-thumb:hover {
        background: #64748b;
    }

    div.dt-container {
        padding: 0 !important;
    }
    div.dt-container > div.grid:first-of-type {
        margin-bottom: 1.5rem !important;
        display: flex !important;
        flex-direction: row !important;
        justify-content: space-between !important;
        align-items: center !important;
        width: 100% !important;
    }
    div.dt-container > div.grid:last-of-type {
        margin-top: 1.5rem !important;
        display: flex !important;
        flex-direction: row !important;
        justify-content: space-between !important;
        align-items: center !important;
        border-top: 1px solid var(--color-primary-100);
        padding-top: 1rem;
    }
    .dark div.dt-container > div.grid:last-of-type {
        border-top-color: var(--color-primary-800);
    }
    .dt-search {
        display: flex !important;
        align-items: center !important;
    }
    .dt-search label {
        display: none !important;
    }
    .dt-search input {
        border-radius: 0.75rem !important;
        border: 1px solid #e2e8f0 !important;
        padding: 0.6rem 1.2rem 0.6rem 2.5rem !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'/%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-position: 0.75rem center !important;
        background-size: 1.25rem !important;
        width: 260px !important;
        font-size: 0.875rem !important;
        background-color: transparent !important;
        transition: all 0.2s;
    }
    .dt-search input:focus {
        border-color: var(--color-accent) !important;
        box-shadow: 0 0 0 2px rgba(236, 72, 153, 0.2) !important;
        outline: none !important;
        width: 320px !important;
    }
    .dark .dt-search input {
        border-color: var(--color-primary-700) !important;
        color: white !important;
    }

    .stat-card {
        transition: all 0.2s ease;
        cursor: pointer;
        border-width: 2px;
        border-color: transparent;
    }
    .stat-card:hover {
        transform: translateY(-2px);
    }
    .stat-card.active {
        border-color: #ec4899 !important;
        box-shadow: 0 4px 6px -1px rgba(236, 72, 153, 0.1), 0 2px 4px -1px rgba(236, 72, 153, 0.06) !important;
    }

    .dt-paging-button {
        border-radius: 0.5rem !important;
        padding: 0.5rem 0.75rem !important;
        margin: 0 0.25rem !important;
        font-size: 0.875rem !important;
        border: 1px solid transparent !important;
        color: #64748b !important;
    }
    .dt-paging-button:hover {
        background-color: #f1f5f9 !important;
    }
    .dark .dt-paging-button:hover {
        background-color: #334155 !important;
        color: white !important;
    }
    .dt-paging-button.current {
        background-color: #ec4899 !important;
        color: white !important;
        border-color: #ec4899 !important;
        font-weight: bold;
    }
    .dt-info {
        font-size: 0.875rem !important;
        color: #64748b !important;
    }
    .dark .dt-info {
        color: #94a3b8 !important;
    }

    table.dataTable thead th {
        border-bottom: 1px solid #e2e8f0 !important;
        color: #64748b !important;
        font-size: 0.75rem !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
    }
    .dark table.dataTable thead th {
        border-bottom-color: #334155 !important;
        color: #94a3b8 !important;
    }
    table.dataTable tbody td {
        border-bottom: 1px solid #f8fafc !important;
    }
    .dark table.dataTable tbody td {
        border-bottom-color: #1e293b !important;
    }

    div.dt-container select.dt-input {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e") !important;
        padding-right: 2.5rem !important;
    }
    .dark div.dt-container select.dt-input {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23ffffff' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e") !important;
    }
</style>

<div class="flex flex-col gap-6">
    <div class="p-8 md:p-10 relative overflow-hidden shadow-sm" style="background-color: #212130; border-radius: 1.5rem;">
        <div class="relative z-10">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-[11px] font-bold tracking-wider mb-5" style="background-color: rgba(16, 185, 129, 0.2); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3);">
                <div class="w-1.5 h-1.5 rounded-full" style="background-color: #34d399;"></div>
                MANAJEMEN WO INSTALASI
            </div>
            <div class="flex flex-col gap-2">
                <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">Work Order Instalasi</h1>
                <p class="text-[14px] text-gray-400 max-w-xl leading-relaxed">Kelola data work order instalasi, penunjukan teknisi, pemantauan status NOC, hingga penyelesaian proses instalasi pelanggan corporate.</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="stat-card active bg-white dark:bg-primary-900 p-5 rounded-2xl border border-gray-100 dark:border-primary-800 shadow-sm" data-status="all" onclick="filterByStatus('all')">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-gray-100 dark:bg-gray-800 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                </div>
                <div class="flex flex-col">
                    <p class="text-[10px] font-bold text-gray-500 uppercase tracking-wider mb-0.5">Total WO</p>
                    <p class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ $statistics['total'] }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card bg-white dark:bg-primary-900 p-5 rounded-2xl border border-gray-100 dark:border-primary-800 shadow-sm" data-status="menunggu_teknisi" onclick="filterByStatus('menunggu_teknisi')">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-red-50 dark:bg-red-900/30 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div class="flex flex-col">
                    <p class="text-[10px] font-bold text-red-500 uppercase tracking-wider mb-0.5">Menunggu Teknisi</p>
                    <p class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ $statistics['menunggu_teknisi'] }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card bg-white dark:bg-primary-900 p-5 rounded-2xl border border-gray-100 dark:border-primary-800 shadow-sm" data-status="proses_teknisi" onclick="filterByStatus('proses_teknisi')">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-blue-50 dark:bg-blue-900/30 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                </div>
                <div class="flex flex-col">
                    <p class="text-[10px] font-bold text-blue-500 uppercase tracking-wider mb-0.5">Proses Teknisi</p>
                    <p class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ $statistics['proses_teknisi'] }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card bg-white dark:bg-primary-900 p-5 rounded-2xl border border-gray-100 dark:border-primary-800 shadow-sm" data-status="menunggu_noc" onclick="filterByStatus('menunggu_noc')">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-purple-50 dark:bg-purple-900/30 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                </div>
                <div class="flex flex-col">
                    <p class="text-[10px] font-bold text-purple-500 uppercase tracking-wider mb-0.5">Menunggu NOC</p>
                    <p class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ $statistics['menunggu_noc'] }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card bg-white dark:bg-primary-900 p-5 rounded-2xl border border-gray-100 dark:border-primary-800 shadow-sm" data-status="menunggu_kacab" onclick="filterByStatus('menunggu_kacab')">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-yellow-50 dark:bg-yellow-900/30 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div class="flex flex-col">
                    <p class="text-[10px] font-bold text-yellow-500 uppercase tracking-wider mb-0.5">Menunggu Kacab</p>
                    <p class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ $statistics['menunggu_kacab'] }}</p>
                </div>
            </div>
        </div>

        <div class="stat-card bg-white dark:bg-primary-900 p-5 rounded-2xl border border-gray-100 dark:border-primary-800 shadow-sm" data-status="selesai" onclick="filterByStatus('selesai')">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-green-50 dark:bg-green-900/30 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div class="flex flex-col">
                    <p class="text-[10px] font-bold text-green-500 uppercase tracking-wider mb-0.5">Selesai</p>
                    <p class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ $statistics['selesai'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 border border-gray-100 dark:border-primary-800 shadow-sm transition-colors duration-300" style="border-radius: 1.5rem;">
        <div class="table-container overflow-x-auto w-full pb-2">
            <table id="woTable" class="w-full text-left border-collapse min-w-[900px]">
                <thead>
                    <tr class="text-[12px] font-bold text-gray-400 dark:text-primary-500 uppercase tracking-wider">
                        <th class="py-4 px-4 w-16">No</th>
                        <th class="py-4 px-4">Nomor WO</th>
                        <th class="py-4 px-4">Pelanggan</th>
                        <th class="py-4 px-4">Teknisi</th>
                        <th class="py-4 px-4 text-center">Status</th>
                        <th class="py-4 px-4 w-44 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-[14px] text-gray-800 dark:text-gray-200">
                </tbody>
            </table>
        </div>
    </div>
</div>

<x-modal id="modalTambahWo" title="Buat WO Instalasi" maxWidth="600px">
    <form id="formTambahWo" class="space-y-6">
        @csrf
        <p class="text-sm text-primary-600 dark:text-primary-400">Pilih pelanggan corporate untuk membuat Work Order instalasi baru. Tanggal akan otomatis terisi dengan tanggal hari ini.</p>
        <div>
            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Pelanggan <span class="text-red-500">*</span></label>
            <select name="pelanggan_id" id="mdl_pelanggan_id" required
                class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">
                <option value="">-- Pilih Pelanggan --</option>
                @foreach($pelanggans as $p)
                    <option value="{{ $p->id }}">{{ $p->nama_corporate }} ({{ $p->kode_pelanggan_corporate ?? '-' }})</option>
                @endforeach
            </select>
            <p class="mt-2 text-[12px] text-primary-500 dark:text-primary-400">Setelah WO dibuat, Anda perlu menunjuk teknisi untuk melakukan instalasi.</p>
        </div>
    </form>
    <x-slot name="footer">
        <button type="button" onclick="closeModal('modalTambahWo')"
            class="px-4 py-2 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer">Batal</button>
        <button type="button" onclick="submitTambahWo()"
            class="px-4 py-2 text-[14px] font-bold text-white bg-accent hover:bg-opacity-90 rounded-lg shadow-md transition-colors cursor-pointer">Simpan</button>
    </x-slot>
</x-modal>
@endsection

@push('modals')
<x-modal id="modalPilihTeknisiIndex" title="Pilih Teknisi" maxWidth="900px">
    <input type="hidden" id="mdl_pilih_teknisi_wo_id">
    <div class="space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Teknisi 1 <span class="text-red-500">*</span></label>
                <select id="mdl_teknisi_1_id" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">
                    <option value="">-- Pilih Teknisi 1 --</option>
                    @foreach($pegawais as $peg)
                        <option value="{{ $peg->id }}">{{ $peg->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Teknisi 2 (Opsional)</label>
                <select id="mdl_teknisi_2_id" name="teknisi_2[]" multiple class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">
                    @foreach($pegawais as $peg)
                        <option value="{{ $peg->id }}">{{ $peg->nama }}</option>
                    @endforeach
                </select>
                <p class="mt-1 text-[12px] text-primary-400">Bisa pilih lebih dari 1</p>
            </div>
        </div>
    </div>
    <x-slot name="footer">
        <button type="button" onclick="closeModal('modalPilihTeknisiIndex')" class="px-4 py-2 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer">Batal</button>
        <button type="button" onclick="submitPilihTeknisi()" class="px-4 py-2 text-[14px] font-bold text-white bg-accent hover:bg-opacity-90 rounded-lg shadow-md transition-colors cursor-pointer">Simpan</button>
    </x-slot>
</x-modal>
@endpush

@push('modals')
<x-modal id="modalSignProposal" title="Tanda Tangani Proposal WO">
    <input type="hidden" id="mdl_sign_wo_id">
    <input type="hidden" id="mdl_proposal_id">
    <input type="hidden" id="mdl_sign_role">
    <div class="space-y-4">
        <div class="p-3 bg-primary-50 dark:bg-primary-950 rounded-xl border border-primary-100 dark:border-primary-800">
            <p class="text-sm text-primary-700 dark:text-primary-300">
                Menandatangani sebagai: <strong id="mdl_sign_role_text" class="text-accent">-</strong>
            </p>
        </div>
        <div>
            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Metode Tanda Tangan <span class="text-red-500">*</span></label>
            <div class="flex gap-4">
                <label class="flex items-center gap-2">
                    <input type="radio" name="ttd_type" value="canvas" class="w-4 h-4 accent-accent" onchange="toggleTtdMethod()" required>
                    <span class="text-sm text-primary-700 dark:text-primary-300">Gambar (Canvas)</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="radio" name="ttd_type" value="upload" class="w-4 h-4 accent-accent" onchange="toggleTtdMethod()" required>
                    <span class="text-sm text-primary-700 dark:text-primary-300">Upload File</span>
                </label>
            </div>
        </div>
        <div id="canvasContainer" class="hidden">
            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Gambar Tanda Tangan</label>
            <canvas id="signatureCanvas" width="400" height="150" style="border: 2px solid #ddd; border-radius: 8px; cursor: crosshair; display: block; margin: 0 auto; background: white;"></canvas>
            <button type="button" onclick="clearCanvas()" class="mt-2 px-3 py-1 text-sm bg-primary-200 dark:bg-primary-800 text-primary-900 dark:text-white rounded hover:bg-primary-300 dark:hover:bg-primary-700">Bersihkan</button>
        </div>
        <div id="uploadContainer" class="hidden">
            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Upload File Tanda Tangan</label>
            <input type="file" id="ttdFile" accept="image/*" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white text-[14px]">
            <p class="text-[11px] text-primary-500 mt-1">Format: JPG, PNG. Maks: 5MB</p>
        </div>
    </div>
    <x-slot name="footer">
        <button type="button" onclick="closeModal('modalSignProposal')" class="px-4 py-2 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer">Batal</button>
        <button type="button" onclick="submitSignProposal()" class="px-4 py-2 text-[14px] font-bold text-white bg-accent hover:bg-opacity-90 rounded-lg shadow-md transition-colors cursor-pointer">Simpan Tanda Tangan</button>
        </x-slot>
</x-modal>

<x-modal id="modalSignBa" title="Tanda Tangani Berita Acara (BA)">
    <input type="hidden" id="mdl_sign_ba_wo_id">
    <input type="hidden" id="mdl_ba_sign_role">
    <div class="space-y-4">
        <div class="p-3 bg-primary-50 dark:bg-primary-950 rounded-xl border border-primary-100 dark:border-primary-800">
            <p class="text-sm text-primary-700 dark:text-primary-300">
                Menandatangani sebagai: <strong id="mdl_ba_sign_role_text" class="text-accent">-</strong>
            </p>
        </div>
        <div>
            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Metode Tanda Tangan <span class="text-red-500">*</span></label>
            <div class="flex gap-4">
                <label class="flex items-center gap-2">
                    <input type="radio" name="ba_ttd_type" value="canvas" class="w-4 h-4 accent-accent" onchange="toggleBaTtdMethod()" required>
                    <span class="text-sm text-primary-700 dark:text-primary-300">Gambar (Canvas)</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="radio" name="ba_ttd_type" value="upload" class="w-4 h-4 accent-accent" onchange="toggleBaTtdMethod()" required>
                    <span class="text-sm text-primary-700 dark:text-primary-300">Upload File</span>
                </label>
            </div>
        </div>
        <div id="baCanvasContainer" class="hidden">
            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Gambar Tanda Tangan</label>
            <canvas id="baSignatureCanvas" width="400" height="150" style="border: 2px solid #ddd; border-radius: 8px; cursor: crosshair; display: block; margin: 0 auto; background: white;"></canvas>
            <button type="button" onclick="clearBaCanvas()" class="mt-2 px-3 py-1 text-sm bg-primary-200 dark:bg-primary-800 text-primary-900 dark:text-white rounded hover:bg-primary-300 dark:hover:bg-primary-700">Bersihkan</button>
        </div>
        <div id="baUploadContainer" class="hidden">
            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Upload File Tanda Tangan</label>
            <input type="file" id="baTtdFile" accept="image/*" class="w-full px-4 py-2.5 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white text-[14px]">
            <p class="text-[11px] text-primary-500 mt-1">Format: JPG, PNG. Maks: 5MB</p>
        </div>
    </div>
    <x-slot name="footer">
        <button type="button" onclick="closeModal('modalSignBa')" class="px-4 py-2 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer">Batal</button>
        <button type="button" onclick="submitSignBa()" class="px-4 py-2 text-[14px] font-bold text-white bg-accent hover:bg-opacity-90 rounded-lg shadow-md transition-colors cursor-pointer">Simpan Tanda Tangan</button>
    </x-slot>
</x-modal>

@endpush

@push('scripts')
<script>
    var table;
    var currentStatus = 'all';

    $(document).ready(function() {
        if ($.fn.DataTable.isDataTable('#woTable')) {
            $('#woTable').DataTable().destroy();
        }
        $('#mdl_teknisi_2_id').select2({
            theme: 'default',
            placeholder: '-- Pilih Teknisi 2 --',
            allowClear: true,
            width: '100%',
            dropdownParent: $('#modalPilihTeknisiIndex')
        });

        table = $('#woTable').DataTable({
            responsive: false,
            processing: true,
            serverSide: true,
            ajax: {
                url: '{{ route("wo_instalasi.data") }}',
                type: 'GET',
                data: function(d) {
                    d.status = currentStatus;
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'py-4 px-4 font-semibold text-primary-900 dark:text-white' },
                { data: 'nomor_wo', name: 'nomor_wo', className: 'py-4 px-4 font-bold text-primary-900 dark:text-white whitespace-nowrap' },
                { data: 'pelanggan_nama', name: 'pelanggan_nama', className: 'py-4 px-4' },
                { data: 'teknisi_nama', name: 'teknisi_nama', className: 'py-4 px-4' },
                { data: 'status', name: 'status', className: 'py-4 px-4 text-center' },
                { data: 'action', name: 'action', orderable: false, searchable: false, className: 'py-4 px-4 text-center w-44' }
            ],
            language: {
                search: "",
                searchPlaceholder: "Cari data...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                processing: '<div class="flex items-center justify-center gap-2 text-primary-600 dark:text-primary-400"><svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>Memuat data...</div>'
            },
            layout: {
                topStart: 'search',
                topEnd: null,
                bottomStart: 'info',
                bottomEnd: 'paging'
            },
            createdRow: function(row, data, dataIndex) {
                $(row).addClass('hover:bg-gray-50/50 dark:hover:bg-primary-900/50 transition-colors');
            },
            initComplete: function() {
                const btn = `
                <button type="button" onclick="openModal('modalTambahWo')" class="px-5 py-2.5 rounded-xl font-bold shadow-md transition-all flex items-center gap-2 text-[13px] cursor-pointer whitespace-nowrap ml-auto" style="background-color: #111827; color: #ffffff;">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                    Buat WO Instalasi
                </button>`;

                $('.dt-container > .grid:first-of-type').append(btn);
            }
        });

        updateActiveCard('all');
    });

    function filterByStatus(status) {
        currentStatus = status;
        updateActiveCard(status);
        table.ajax.reload();
    }

    function updateActiveCard(status) {
        document.querySelectorAll('.stat-card').forEach(function(card) {
            card.classList.remove('active');
            if (card.dataset.status === status) {
                card.classList.add('active');
            }
        });
    }

    function submitTambahWo() {
        var pelangganId = $('#mdl_pelanggan_id').val();
        if (!pelangganId) {
            Swal.fire({ icon: 'warning', title: 'Pilih Pelanggan', text: 'Silakan pilih pelanggan terlebih dahulu' });
            return;
        }

        $.ajax({
            url: '{{ route("wo_instalasi.store") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                pelanggan_id: pelangganId,
                tanggal: new Date().toISOString().split('T')[0]
            },
            success: function(res) {
                if (res.success) {
                    $('#mdl_pelanggan_id').val('');
                    closeModal('modalTambahWo');
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 2000, showConfirmButton: false })
                        .then(function() { window.location.reload(); });
                }
            },
            error: function(xhr) {
                var msg = xhr.responseJSON?.message || 'Terjadi kesalahan';
                Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
            }
        });
    }

    function openPilihTeknisiModal(id) {
        $('#mdl_pilih_teknisi_wo_id').val(id);
        $('#mdl_teknisi_1_id').val('');
        $('#mdl_teknisi_2_id').val(null).trigger('change');
        openModal('modalPilihTeknisiIndex');
    }

    function submitPilihTeknisi() {
        var id = $('#mdl_pilih_teknisi_wo_id').val();
        var teknisi1 = $('#mdl_teknisi_1_id').val();
        var teknisi2 = $('#mdl_teknisi_2_id').val() || [];
        if (!teknisi1) { Swal.fire({ icon: 'warning', title: 'Pilih Teknisi', text: 'Silakan pilih Teknisi 1 terlebih dahulu' }); return; }

        $.ajax({
            url: '{{ url("wo-instalasi") }}/' + id + '/pilih-teknisi',
            type: 'POST',
            data: { _token: '{{ csrf_token() }}', teknisi_1: teknisi1, teknisi_2: teknisi2 },
            success: function(res) {
                if (res.success) {
                    closeModal('modalPilihTeknisiIndex');
                    table.ajax.reload();
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 2000, showConfirmButton: false });
                }
            },
            error: function(xhr) {
                Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Terjadi kesalahan' });
            }
        });
    }

    function mulaiInstalasi(id) {
        Swal.fire({
            title: 'Mulai Instalasi?',
            text: "Jam mulai akan tercatat saat Anda mengklik 'Ya, Mulai!'",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Mulai!',
            cancelButtonText: 'Batal'
        }).then(function(result) {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ url("wo-instalasi") }}/' + id + '/mulai',
                    type: 'POST',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Instalasi Dimulai!',
                                text: response.message,
                                confirmButtonColor: '#10b981',
                                confirmButtonText: 'OK',
                                timer: 2000,
                                timerProgressBar: true
                            }).then(function() {
                                table.ajax.reload();
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: 'Terjadi kesalahan' });
                    }
                });
            }
        });
    }

    function deleteWo(id) {
        Swal.fire({
            title: 'Hapus WO Instalasi?',
            text: 'Data akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then(function(result) {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ url("wo-instalasi") }}/' + id,
                    type: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(res) {
                        if (res.success) {
                            Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 2000, showConfirmButton: false })
                                .then(function() { window.location.reload(); });
                        }
                    },
                    error: function() {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: 'Terjadi kesalahan' });
                    }
                });
            }
        });
    }

    function konfirmasiKacab(id) {
        Swal.fire({
            title: 'Konfirmasi Kepala Cabang',
            text: 'Tandai WO Instalasi selesai dan aktifkan Pelanggan?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#06b6d4',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Selesai',
            cancelButtonText: 'Batal'
        }).then(function(result) {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ url("wo-instalasi") }}/' + id + '/konfirmasi-kacab',
                    type: 'POST',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(res) {
                        if (res.success) {
                            table.ajax.reload();
                            Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 2000, showConfirmButton: false });
                        }
                    },
                    error: function(err) {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: err.responseJSON?.message || 'Terjadi kesalahan' });
                    }
                });
            }
        });
    }

    var signaturePad;

    function openSignProposalModal(woId, proposalId, role) {
        $('#mdl_sign_wo_id').val(woId);
        $('#mdl_proposal_id').val(proposalId);
        $('#mdl_sign_role').val(role);
        $('#mdl_sign_role_text').text(role === 'teknisi' ? 'Teknisi' : 'Pelanggan');
        $('input[name="ttd_type"]').prop('checked', false);
        $('#canvasContainer').addClass('hidden');
        $('#uploadContainer').addClass('hidden');
        $('#ttdFile').val('');
        clearCanvas();
        openModal('modalSignProposal');
        
        setTimeout(function() {
            initSignaturePad();
        }, 500);
    }

    function toggleTtdMethod() {
        var ttdType = $('input[name="ttd_type"]:checked').val();
        if (ttdType === 'canvas') {
            $('#canvasContainer').removeClass('hidden');
            $('#uploadContainer').addClass('hidden');
        } else {
            $('#canvasContainer').addClass('hidden');
            $('#uploadContainer').removeClass('hidden');
        }
    }

    function initSignaturePad() {
        var canvas = document.getElementById('signatureCanvas');
        if (!canvas) return;
        
        var ctx = canvas.getContext('2d');
        var drawing = false;

        canvas.addEventListener('mousedown', function(e) {
            drawing = true;
            var rect = canvas.getBoundingClientRect();
            ctx.beginPath();
            ctx.moveTo(e.clientX - rect.left, e.clientY - rect.top);
        });

        canvas.addEventListener('mousemove', function(e) {
            if (!drawing) return;
            var rect = canvas.getBoundingClientRect();
            ctx.lineWidth = 2;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';
            ctx.strokeStyle = '#000';
            ctx.lineTo(e.clientX - rect.left, e.clientY - rect.top);
            ctx.stroke();
        });

        canvas.addEventListener('mouseup', function() {
            drawing = false;
        });

        canvas.addEventListener('mouseout', function() {
            drawing = false;
        });
    }

    function clearCanvas() {
        var canvas = document.getElementById('signatureCanvas');
        if (!canvas) return;
        var ctx = canvas.getContext('2d');
        ctx.clearRect(0, 0, canvas.width, canvas.height);
    }

    function submitSignProposal() {
        var woId = $('#mdl_sign_wo_id').val();
        var role = $('#mdl_sign_role').val();
        var ttdType = $('input[name="ttd_type"]:checked').val();

        if (!role || !ttdType) {
            Swal.fire({ icon: 'warning', title: 'Lengkapi Form', text: 'Pilih metode tanda tangan terlebih dahulu' });
            return;
        }

        var ttdData = '';
        if (ttdType === 'canvas') {
            var canvas = document.getElementById('signatureCanvas');
            ttdData = canvas.toDataURL('image/png');
        } else {
            var file = document.getElementById('ttdFile').files[0];
            if (!file) {
                Swal.fire({ icon: 'warning', title: 'File Diperlukan', text: 'Pilih file tanda tangan' });
                return;
            }
            var reader = new FileReader();
            reader.onload = function(e) {
                ttdData = e.target.result;
                sendSignProposal(woId, role, ttdType, ttdData);
            };
            reader.readAsDataURL(file);
            return;
        }

        sendSignProposal(woId, role, ttdType, ttdData);
    }

    function sendSignProposal(woId, role, ttdType, ttdData) {
        $.ajax({
            url: '{{ url("wo-instalasi") }}/' + woId + '/sign-proposal',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                proposal_id: $('#mdl_proposal_id').val() || woId,
                role: role,
                ttd_type: ttdType,
                ttd_data: ttdData
            },
            success: function(res) {
                if (res.success) {
                    closeModal('modalSignProposal');
                    table.ajax.reload();
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 2000, showConfirmButton: false });
                }
            },
            error: function(xhr) {
                Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Terjadi kesalahan' });
            }
        });
    }

    function openProposalPdf(woId) {
        window.open('{{ url("wo-instalasi") }}/' + woId + '/download-proposal-pdf', '_blank');
    }

    function openBaPdf(baId) {
        window.open('{{ url("wo-instalasi") }}/' + baId + '/pdf', '_blank');
    }

    var baSignaturePad;

    function openSignBaModal(woId, role) {
        $('#mdl_sign_ba_wo_id').val(woId);
        $('#mdl_ba_sign_role').val(role);
        $('#mdl_ba_sign_role_text').text(role === 'teknisi' ? 'Teknisi' : 'Pelanggan');
        $('input[name="ba_ttd_type"]').prop('checked', false);
        $('#baCanvasContainer').addClass('hidden');
        $('#baUploadContainer').addClass('hidden');
        $('#baTtdFile').val('');
        clearBaCanvas();
        openModal('modalSignBa');

        setTimeout(function() {
            initBaSignaturePad();
        }, 500);
    }

    function toggleBaTtdMethod() {
        var ttdType = $('input[name="ba_ttd_type"]:checked').val();
        if (ttdType === 'canvas') {
            $('#baCanvasContainer').removeClass('hidden');
            $('#baUploadContainer').addClass('hidden');
        } else {
            $('#baCanvasContainer').addClass('hidden');
            $('#baUploadContainer').removeClass('hidden');
        }
    }

    function initBaSignaturePad() {
        var canvas = document.getElementById('baSignatureCanvas');
        if (!canvas) return;

        var ctx = canvas.getContext('2d');
        var drawing = false;

        canvas.addEventListener('mousedown', function(e) {
            drawing = true;
            var rect = canvas.getBoundingClientRect();
            ctx.beginPath();
            ctx.moveTo(e.clientX - rect.left, e.clientY - rect.top);
        });

        canvas.addEventListener('mousemove', function(e) {
            if (!drawing) return;
            var rect = canvas.getBoundingClientRect();
            ctx.lineWidth = 2;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';
            ctx.strokeStyle = '#000';
            ctx.lineTo(e.clientX - rect.left, e.clientY - rect.top);
            ctx.stroke();
        });

        canvas.addEventListener('mouseup', function() {
            drawing = false;
        });

        canvas.addEventListener('mouseout', function() {
            drawing = false;
        });
    }

    function clearBaCanvas() {
        var canvas = document.getElementById('baSignatureCanvas');
        if (!canvas) return;
        var ctx = canvas.getContext('2d');
        ctx.clearRect(0, 0, canvas.width, canvas.height);
    }

    function submitSignBa() {
        var woId = $('#mdl_sign_ba_wo_id').val();
        var role = $('#mdl_ba_sign_role').val();
        var ttdType = $('input[name="ba_ttd_type"]:checked').val();

        if (!role || !ttdType) {
            Swal.fire({ icon: 'warning', title: 'Lengkapi Form', text: 'Pilih metode tanda tangan terlebih dahulu' });
            return;
        }

        var ttdData = '';
        if (ttdType === 'canvas') {
            var canvas = document.getElementById('baSignatureCanvas');
            ttdData = canvas.toDataURL('image/png');
        } else {
            var file = document.getElementById('baTtdFile').files[0];
            if (!file) {
                Swal.fire({ icon: 'warning', title: 'File Diperlukan', text: 'Pilih file tanda tangan' });
                return;
            }
            var reader = new FileReader();
            reader.onload = function(e) {
                ttdData = e.target.result;
                sendSignBa(woId, role, ttdType, ttdData);
            };
            reader.readAsDataURL(file);
            return;
        }

        sendSignBa(woId, role, ttdType, ttdData);
    }

    function sendSignBa(woId, role, ttdType, ttdData) {
        $.ajax({
            url: '{{ url("wo-instalasi") }}/' + woId + '/ttd',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                role: role,
                ttd_type: ttdType,
                ttd_data: ttdData
            },
            success: function(res) {
                if (res.success) {
                    closeModal('modalSignBa');
                    table.ajax.reload();
                    Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 2000, showConfirmButton: false });
                }
            },
            error: function(xhr) {
                Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Terjadi kesalahan' });
            }
        });
    }
</script>
@endpush
