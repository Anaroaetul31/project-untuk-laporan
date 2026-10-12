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
                <h1 class="text-3xl lg:text-[32px] font-extrabold text-white mb-3 tracking-tight leading-tight">Kelola Persetujuan Cuti</h1>
                <div class="text-emerald-50/90 text-[14px] font-normal leading-relaxed max-w-xl mb-7">
                    Daftar semua pengajuan cuti dan dispensasi karyawan yang membutuhkan persetujuan Anda.
                </div>
            </div>

            <div class="shrink-0 flex flex-col space-y-4 w-full lg:w-[320px]">
                <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-5 flex items-center space-x-4 shadow-sm">
                    <div class="bg-amber-400/20 text-amber-300 p-3 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-emerald-100/90 uppercase tracking-widest mb-1">Status Antrean</div>
                        <div class="text-[22px] font-extrabold text-white leading-none tracking-tight">
                            {{ $allRequests->where('status', 'menunggu')->count() }} Menunggu
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mt-6">
            <div class="p-6 border-b border-slate-100 flex flex-col md:flex-row justify-between items-start md:items-center bg-slate-50/50 gap-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">Daftar Antrean Cuti Karyawan</h2>
                    <p class="text-xs text-slate-500 mt-1">Kelola dan berikan persetujuan untuk pengajuan cuti yang masuk.</p>
                </div>
                
                <div class="flex items-center space-x-3 w-full md:w-auto">
                    <div class="relative flex-1 md:w-64">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" id="search-cuti" placeholder="Cari nama karyawan..." class="w-full bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] outline-none block pl-9 pr-4 py-2.5 transition-colors">
                    </div>
                    <select id="filter-status-cuti" class="bg-slate-50 border border-slate-200 text-slate-800 text-[13px] rounded-xl focus:ring-2 focus:ring-[#11763e]/20 focus:border-[#11763e] outline-none block px-4 py-2.5 cursor-pointer transition-colors">
                        <option value="">Semua Status</option>
                        <option value="menunggu">Menunggu</option>
                        <option value="disetujui">Disetujui</option>
                        <option value="ditolak">Ditolak</option>
                    </select>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 font-bold border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-4">Karyawan</th>
                            <th class="px-6 py-4">Jenis Cuti</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($allRequests as $req)
                        <tr class="cuti-row hover:bg-slate-50/50 transition-colors" data-name="{{ strtolower($req->employee->full_name ?? '') }}" data-status="{{ strtolower($req->status) }}">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-slate-200 overflow-hidden shrink-0">
                                        <img src="{{ ($req->employee && $req->employee->photo) ? Storage::url($req->employee->photo) : ('https://ui-avatars.com/api/?name=' . urlencode($req->employee->full_name ?? '-') . '&background=0d9488&color=fff') }}" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-800">{{ $req->employee->full_name ?? '-' }}</div>
                                        <div class="text-[10px] text-slate-500 mt-0.5">{{ $req->alasan }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-slate-700">{{ $req->jenis_label }}</span>
                                <div class="text-[10px] text-slate-400 mt-0.5">{{ $req->jumlah_hari }} Hari</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-xs text-slate-600">{{ $req->tanggal_mulai->format('d M Y') }}</div>
                                <div class="text-[10px] text-slate-400">s/d {{ $req->tanggal_selesai->format('d M Y') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @if($req->status === 'disetujui')
                                    <span class="bg-emerald-100 text-emerald-700 text-[10px] font-bold px-2.5 py-1 rounded-md">Disetujui</span>
                                @elseif($req->status === 'ditolak')
                                    <span class="bg-rose-100 text-rose-700 text-[10px] font-bold px-2.5 py-1 rounded-md">Ditolak</span>
                                @else
                                    <span class="bg-amber-100 text-amber-700 text-[10px] font-bold px-2.5 py-1 rounded-md">Menunggu</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if($req->status === 'menunggu')
                                <div class="flex justify-end gap-2">
                                    <form action="{{ route('cuti.approve', $req) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button class="bg-emerald-500 hover:bg-emerald-600 text-white text-[10px] font-bold px-3 py-1.5 rounded shadow-sm transition-colors">Setujui</button>
                                    </form>
                                    <form action="{{ route('cuti.reject', $req) }}" method="POST" onsubmit="return confirm('Yakin ingin menolak cuti ini?')">
                                        @csrf @method('PATCH')
                                        <button class="bg-white hover:bg-rose-50 text-rose-600 border border-rose-200 text-[10px] font-bold px-3 py-1.5 rounded shadow-sm transition-colors">Tolak</button>
                                    </form>
                                </div>
                                @else
                                <span class="text-[10px] text-slate-400 italic">Selesai</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-400 text-sm">Belum ada pengajuan cuti yang masuk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('search-cuti');
        const filterSelect = document.getElementById('filter-status-cuti');
        const rows = document.querySelectorAll('.cuti-row');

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
