@extends('layouts.app')

@section('content')
<div class="space-y-6 pb-10">
    <!-- Banner -->
    <div class="relative bg-[#11763e] rounded-2xl p-8 overflow-hidden shadow-lg mb-6">
        <!-- Animated Decorative Squares -->
        <div class="banner-sq-1 absolute top-6 left-1/2 w-12 h-12 rounded-lg border-2 border-white/10 pointer-events-none"></div>
        <div class="banner-sq-2 absolute top-14 left-[55%] w-7 h-7 rounded-md border-2 border-white/10 pointer-events-none"></div>
        <div class="banner-sq-3 absolute bottom-6 left-[48%] w-16 h-16 rounded-xl border-2 border-white/10 pointer-events-none"></div>
        <div class="banner-sq-4 absolute bottom-10 left-[60%] w-8 h-8 rounded-lg border-2 border-white/10 pointer-events-none"></div>
        
        <!-- Animated Geometric Circles -->
        <div class="banner-circle-pulse absolute -top-32 -right-20 w-[500px] h-[500px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute top-4 right-20 w-64 h-64 rounded-full border-[12px] border-white/5 pointer-events-none"></div>
        <div class="banner-circle-pulse absolute -bottom-48 left-1/4 w-[480px] h-[480px] rounded-full bg-black/5 pointer-events-none" style="animation-delay:3.5s"></div>

        <div class="relative z-10 mb-5">
            <span class="bg-black/20 text-emerald-50 px-4 py-1.5 rounded-full text-[11px] font-semibold tracking-wide">
                Modul Administrasi HRD
            </span>
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-8 w-full">
            <div class="w-full lg:w-auto flex-1 pr-0 lg:pr-8">
                <h1 class="text-3xl lg:text-[32px] font-extrabold text-white mb-3 tracking-tight leading-tight">Proses Penggajian (Payroll)</h1>
                <div class="text-emerald-50/90 text-[14px] font-normal leading-relaxed max-w-xl mb-7">
                    Kelola proses pembuatan slip gaji, hitung tunjangan dan potongan karyawan, dan rekap penggajian bulanan.
                </div>
            </div>
            
            <div class="shrink-0 flex flex-col space-y-4 w-full lg:w-[320px]">
                <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-5 flex items-center space-x-4 shadow-sm">
                    <div class="bg-emerald-400/20 text-emerald-100 p-3 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-emerald-100/90 uppercase tracking-widest mb-1">Status Periode</div>
                        <div class="text-[22px] font-extrabold text-white leading-none tracking-tight">
                            {{ date('F Y') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Payroll -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mt-6">
        <div class="p-6 border-b border-slate-100 bg-slate-50/50">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">Daftar Penggajian Karyawan</h2>
                    <p class="text-xs text-slate-500 mt-1">Status perhitungan gaji untuk bulan ini.</p>
                </div>
                
                <div class="flex items-center space-x-3 w-full md:w-auto overflow-x-auto pb-1 md:pb-0">
                    <div class="relative flex-1 md:w-48 shrink-0">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" id="search-payroll" placeholder="Cari nama karyawan..." class="w-full bg-slate-50 border border-slate-200 text-slate-700 text-xs rounded-xl focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 block pl-9 pr-3 py-2.5 transition-colors">
                    </div>
                    <select id="filter-status-payroll" class="bg-slate-50 border border-slate-200 text-slate-700 text-xs rounded-xl focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 block px-3 py-2.5 cursor-pointer shrink-0">
                        <option value="">Semua Divisi</option>
                        <option value="IT">IT</option>
                        <option value="HR">HR</option>
                        <option value="Finance">Finance</option>
                    </select>
                    <form action="{{ route('hrd.payroll.generate') }}" method="POST" class="shrink-0">
                        @csrf
                        <button type="submit" class="bg-[#11763e] hover:bg-[#0a4520] text-white px-5 py-2.5 rounded-xl text-xs font-bold transition-colors cursor-pointer shadow-sm">
                            Proses Payroll Baru
                        </button>
                    </form>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="m-6 mb-0 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-xs font-semibold flex items-center space-x-2">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 font-bold border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4">Karyawan</th>
                        <th class="px-6 py-4">Gaji Pokok</th>
                        <th class="px-6 py-4">Tunjangan</th>
                        <th class="px-6 py-4">Potongan</th>
                        <th class="px-6 py-4">Total Bersih</th>
                        <th class="px-6 py-4 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($payrolls as $pay)
                        <tr class="hover:bg-slate-50/60 transition-colors payroll-row" data-name="{{ $pay->employee->full_name ?? '' }}" data-status="{{ $pay->employee->department ?? '' }}">
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-800">{{ $pay->employee->full_name ?? 'Karyawan' }}</div>
                                <div class="text-xs text-slate-400">{{ $pay->employee->position ?? '-' }} &bull; {{ $pay->employee->department ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 font-mono font-medium text-slate-700">Rp {{ number_format($pay->basic_salary, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 font-mono font-medium text-emerald-600">+Rp {{ number_format($pay->allowances, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 font-mono font-medium text-rose-500">-Rp {{ number_format($pay->deductions, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 font-mono font-bold text-slate-900">Rp {{ number_format($pay->net_salary, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-right">
                                <span class="bg-emerald-50 text-emerald-700 font-bold text-[10px] px-2.5 py-1 rounded-full border border-emerald-200 uppercase">
                                    {{ $pay->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mb-3">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-700">Belum ada data penggajian</h3>
                                    <p class="text-xs text-slate-500 mt-1">Klik tombol "Proses Payroll Baru" untuk menghitung gaji seluruh karyawan aktif.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-4 border-t border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <span class="text-xs text-slate-500">Menampilkan {{ $payrolls->count() }} data penggajian.</span>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('search-payroll');
        const filterSelect = document.getElementById('filter-status-payroll');
        const rows = document.querySelectorAll('.payroll-row');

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
