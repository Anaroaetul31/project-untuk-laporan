@extends('layouts.app')

@section('content')
<div class="space-y-6 pb-10">
    <!-- Banner -->
    <div class="relative bg-[#11763e] rounded-2xl p-8 overflow-hidden shadow-lg mb-6">
        <!-- Animated Decorative Squares (center area, not overlapping content) -->
        <div class="banner-sq-1 absolute top-6 left-1/2 w-12 h-12 rounded-lg border-2 border-white/10 pointer-events-none"></div>
        <div class="banner-sq-2 absolute top-14 left-[55%] w-7 h-7 rounded-md border-2 border-white/10 pointer-events-none"></div>
        <div class="banner-sq-3 absolute bottom-6 left-[48%] w-16 h-16 rounded-xl border-2 border-white/10 pointer-events-none"></div>
        <div class="banner-sq-4 absolute bottom-10 left-[60%] w-8 h-8 rounded-lg border-2 border-white/10 pointer-events-none"></div>
        <!-- Animated Geometric Circles -->
        <div class="banner-circle-pulse absolute -top-32 -right-20 w-[500px] h-[500px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute top-4 right-20 w-64 h-64 rounded-full border-[12px] border-white/5 pointer-events-none"></div>
        <div class="banner-circle-pulse absolute -bottom-48 left-1/4 w-[480px] h-[480px] rounded-full bg-black/5 pointer-events-none" style="animation-delay:3.5s"></div>

        <!-- Top Badge -->
        <div class="relative z-10 mb-5">
            <span class="bg-black/20 text-emerald-50 px-4 py-1.5 rounded-full text-[11px] font-semibold tracking-wide">
                Halaman Khusus Administrator
            </span>
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-8 w-full">
            <div class="w-full lg:w-auto flex-1 pr-0 lg:pr-8">
                <h1 class="text-3xl lg:text-[32px] font-extrabold text-white mb-3 tracking-tight leading-tight">Persetujuan Cuti</h1>
                <div class="text-emerald-50/90 text-[14px] font-normal leading-relaxed max-w-xl mb-7">
                    Daftar semua pengajuan cuti dan dispensasi karyawan yang membutuhkan persetujuan Anda.
                </div>
            </div>

            <div class="shrink-0 flex flex-col space-y-4 w-full lg:w-[320px]">
                <div class="flex space-x-3">
                    <button class="flex-1 flex justify-center items-center space-x-2 bg-white text-emerald-900 hover:bg-emerald-50 px-4 py-3 rounded-xl text-[13px] font-bold transition-all shadow-sm">
                        <span>Filter Status</span>
                    </button>
                    <a href="{{ route('hrd.approval-cuti.export') }}" class="flex-1 flex justify-center items-center space-x-2 bg-black/20 text-white hover:bg-black/30 border border-white/20 px-4 py-3 rounded-xl text-[13px] font-bold transition-all">
                        <span>Export Data</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
            <h2 class="text-xl font-bold text-slate-800 flex items-center">
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center mr-3 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                Daftar Pengajuan
            </h2>

            <div class="flex items-center space-x-3 w-full md:w-auto">
                <div class="relative flex-1 md:w-64">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" id="search-approval" placeholder="Cari nama pegawai..." class="w-full bg-slate-50 border border-slate-200 text-slate-700 text-xs rounded-xl focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 block pl-9 pr-3 py-2.5 transition-colors">
                </div>
                <select id="filter-status-approval" class="bg-slate-50 border border-slate-200 text-slate-700 text-xs rounded-xl focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 block px-3 py-2.5 cursor-pointer">
                    <option value="">Semua Status</option>
                    <option value="menunggu">Menunggu</option>
                    <option value="disetujui">Disetujui</option>
                    <option value="ditolak">Ditolak</option>
                </select>
            </div>
        </div>
        
        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-[10px] uppercase tracking-wider text-slate-400">
                        <th class="pb-3 font-semibold px-4">Nama Pegawai</th>
                        <th class="pb-3 font-semibold px-4">Tipe Pengajuan</th>
                        <th class="pb-3 font-semibold px-4">Tanggal / Rentang</th>
                        <th class="pb-3 font-semibold px-4">Keterangan</th>
                        <th class="pb-3 font-semibold px-4 text-center">Status</th>
                        <th class="pb-3 font-semibold px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-500 font-medium">Belum ada pengajuan cuti yang perlu disetujui.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[11px] text-slate-500">Menampilkan 0 pengajuan menunggu persetujuan.</span>
            <div class="flex space-x-1">
                <button class="px-2 py-1 border border-slate-200 rounded text-slate-400 hover:bg-slate-50 text-xs disabled:opacity-50" disabled>&laquo; Prev</button>
                <button class="px-2 py-1 border border-slate-200 bg-emerald-50 text-emerald-600 font-bold rounded text-xs">1</button>
                <button class="px-2 py-1 border border-slate-200 rounded text-slate-400 hover:bg-slate-50 text-xs disabled:opacity-50" disabled>Next &raquo;</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('search-approval');
        const filterSelect = document.getElementById('filter-status-approval');
        const rows = document.querySelectorAll('.approval-row');

        function applyFilters() {
            const query = searchInput.value.toLowerCase().trim();
            const status = filterSelect.value.toLowerCase().trim();

            rows.forEach(row => {
                const name = (row.dataset.name || '').toLowerCase();
                const rowStatus = (row.dataset.status || '').toLowerCase();

                const matchQuery = !query || name.includes(query);
                const matchStatus = !status || rowStatus === status;

                if (matchQuery && matchStatus) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        if (searchInput) searchInput.addEventListener('input', applyFilters);
        if (filterSelect) filterSelect.addEventListener('change', applyFilters);
    });
</script>
@endpush
@endsection
