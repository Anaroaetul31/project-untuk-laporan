@extends('layouts.app')

@section('content')
<div class="space-y-6 pb-10">
    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
        <div class="flex justify-between items-start mb-6">
            <h2 class="text-xl font-bold text-slate-800 flex items-center">
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center mr-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                Persetujuan Cuti & Izin
            </h2>
            <div class="flex space-x-2">
                <button class="bg-white border border-slate-200 text-slate-600 px-4 py-2 rounded-lg text-xs font-semibold hover:bg-slate-50 transition-colors">
                    Filter Status
                </button>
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
                    <!-- Row 1 -->
                    <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                        <td class="py-4 px-4">
                            <div class="flex items-center space-x-3">
                                <img src="https://ui-avatars.com/api/?name=Budi+Santoso&background=E2E8F0&color=475569" class="w-8 h-8 rounded-full border border-slate-200">
                                <div>
                                    <div class="font-bold text-slate-800 text-xs">Budi Santoso</div>
                                    <div class="text-[10px] text-slate-500">ID: AD-88425</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="bg-blue-50 text-blue-600 px-2.5 py-1 rounded-md text-[10px] font-bold border border-blue-100">Cuti Tahunan</span>
                        </td>
                        <td class="py-4 px-4 text-xs text-slate-600">
                            12 Okt 2026 - 15 Okt 2026<br>
                            <span class="text-[10px] text-slate-400">Total: 4 Hari</span>
                        </td>
                        <td class="py-4 px-4 text-xs text-slate-500 max-w-[200px] truncate">
                            Acara keluarga di kampung halaman
                        </td>
                        <td class="py-4 px-4 text-center">
                            <span class="bg-amber-50 text-amber-600 px-2.5 py-1 rounded-full text-[10px] font-bold border border-amber-200 flex items-center justify-center w-fit mx-auto">
                                <div class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5"></div> Menunggu
                            </span>
                        </td>
                        <td class="py-4 px-4 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <button class="p-1.5 bg-emerald-50 text-emerald-600 hover:bg-emerald-500 hover:text-white rounded-md transition-colors shadow-sm" title="Setujui">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </button>
                                <button class="p-1.5 bg-rose-50 text-rose-600 hover:bg-rose-500 hover:text-white rounded-md transition-colors shadow-sm" title="Tolak">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <!-- Row 2 -->
                    <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                        <td class="py-4 px-4">
                            <div class="flex items-center space-x-3">
                                <img src="https://ui-avatars.com/api/?name=Siti+Aminah&background=E2E8F0&color=475569" class="w-8 h-8 rounded-full border border-slate-200">
                                <div>
                                    <div class="font-bold text-slate-800 text-xs">Siti Aminah</div>
                                    <div class="text-[10px] text-slate-500">ID: AD-88430</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4">
                            <span class="bg-purple-50 text-purple-600 px-2.5 py-1 rounded-md text-[10px] font-bold border border-purple-100">Izin Sakit</span>
                        </td>
                        <td class="py-4 px-4 text-xs text-slate-600">
                            10 Okt 2026<br>
                            <span class="text-[10px] text-slate-400">Total: 1 Hari</span>
                        </td>
                        <td class="py-4 px-4 text-xs text-slate-500 max-w-[200px] truncate">
                            Demam dan flu (Surat dokter terlampir)
                        </td>
                        <td class="py-4 px-4 text-center">
                            <span class="bg-amber-50 text-amber-600 px-2.5 py-1 rounded-full text-[10px] font-bold border border-amber-200 flex items-center justify-center w-fit mx-auto">
                                <div class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5"></div> Menunggu
                            </span>
                        </td>
                        <td class="py-4 px-4 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <button class="p-1.5 bg-emerald-50 text-emerald-600 hover:bg-emerald-500 hover:text-white rounded-md transition-colors shadow-sm" title="Setujui">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                </button>
                                <button class="p-1.5 bg-rose-50 text-rose-600 hover:bg-rose-500 hover:text-white rounded-md transition-colors shadow-sm" title="Tolak">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-6 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[11px] text-slate-500">Menampilkan 2 pengajuan menunggu persetujuan.</span>
            <div class="flex space-x-1">
                <button class="px-2 py-1 border border-slate-200 rounded text-slate-400 hover:bg-slate-50 text-xs disabled:opacity-50" disabled>&laquo; Prev</button>
                <button class="px-2 py-1 border border-slate-200 bg-emerald-50 text-emerald-600 font-bold rounded text-xs">1</button>
                <button class="px-2 py-1 border border-slate-200 rounded text-slate-400 hover:bg-slate-50 text-xs disabled:opacity-50" disabled>Next &raquo;</button>
            </div>
        </div>
    </div>
</div>
@endsection
