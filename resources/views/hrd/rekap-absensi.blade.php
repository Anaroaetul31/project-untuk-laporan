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
                <h1 class="text-3xl lg:text-[32px] font-extrabold text-white mb-3 tracking-tight leading-tight">Rekap & Validasi Absensi</h1>
                <div class="text-emerald-50/90 text-[14px] font-normal leading-relaxed max-w-xl mb-7">
                    Tinjau kehadiran karyawan, validasi catatan presensi, dan rekapitulasi jam kerja sebelum diproses ke sistem penggajian.
                </div>
            </div>
            
            <div class="shrink-0 flex flex-col space-y-4 w-full lg:w-[320px]">
                <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-5 flex items-center space-x-4 shadow-sm">
                    <div class="bg-emerald-400/20 text-emerald-100 p-3 rounded-xl">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-emerald-100/90 uppercase tracking-widest mb-1">Total Karyawan Aktif</div>
                        <div class="text-[22px] font-extrabold text-white leading-none tracking-tight">
                            {{ \App\Models\Employee::count() ?? 0 }} Personel
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Rekap Absensi -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mt-6">
        <div class="p-6 border-b border-slate-100 bg-slate-50/50">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">Daftar Kehadiran Harian</h2>
                    <p class="text-xs text-slate-500 mt-1">Data absensi karyawan untuk hari ini.</p>
                </div>
                
                <form action="{{ route('hrd.rekap-absensi') }}" method="GET" class="flex items-center space-x-3 w-full md:w-auto overflow-x-auto pb-1 md:pb-0">
                    <div class="relative flex-1 md:w-48 shrink-0">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" name="search" placeholder="Cari nama karyawan..." class="w-full bg-slate-50 border border-slate-200 text-slate-700 text-xs rounded-xl focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 block pl-9 pr-3 py-2.5 transition-colors" value="{{ request('search') }}">
                    </div>
                    <select name="status" class="bg-slate-50 border border-slate-200 text-slate-700 text-xs rounded-xl focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 block px-3 py-2.5 cursor-pointer shrink-0">
                        <option value="">Semua Status</option>
                        <option value="hadir" {{ request('status') === 'hadir' ? 'selected' : '' }}>Hadir</option>
                        <option value="terlambat" {{ request('status') === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                    </select>
                    <input type="date" name="date" class="bg-slate-50 border border-slate-200 text-slate-700 text-xs rounded-xl focus:outline-none focus:ring-1 focus:ring-emerald-500 focus:border-emerald-500 block px-3 py-2.5 shrink-0" value="{{ $date }}">
                    <button type="submit" class="bg-[#11763e] hover:bg-[#0a4520] text-white px-5 py-2.5 rounded-xl text-xs font-bold transition-colors shrink-0">Filter</button>
                </form>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 font-bold border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4">Karyawan</th>
                        <th class="px-6 py-4">Jam Masuk</th>
                        <th class="px-6 py-4">Jam Pulang</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($attendances as $absen)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-slate-200 overflow-hidden shrink-0">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($absen->employee->full_name ?? '-') }}&background=0d9488&color=fff" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <div class="font-bold text-slate-800">{{ $absen->employee->full_name ?? '-' }}</div>
                                        <div class="text-[10px] text-slate-500 mt-0.5">{{ $absen->employee->position ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-xs font-semibold text-slate-700">{{ $absen->clock_in_time ? date('H:i', strtotime($absen->clock_in_time)) : '-' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-xs font-semibold text-slate-700">{{ $absen->clock_out_time ? date('H:i', strtotime($absen->clock_out_time)) : '-' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @if($absen->status === 'hadir')
                                    <span class="bg-emerald-100 text-emerald-700 text-[10px] font-bold px-2.5 py-1 rounded-md">Hadir</span>
                                @elseif($absen->status === 'terlambat')
                                    <span class="bg-amber-100 text-amber-700 text-[10px] font-bold px-2.5 py-1 rounded-md">Terlambat</span>
                                @else
                                    <span class="bg-rose-100 text-rose-700 text-[10px] font-bold px-2.5 py-1 rounded-md">{{ ucfirst($absen->status) }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <button class="text-emerald-600 hover:text-emerald-800 font-semibold text-xs transition-colors">Detail</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mb-3">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <h3 class="text-sm font-bold text-slate-700">Belum ada data presensi hari ini</h3>
                                    <p class="text-xs text-slate-500 mt-1">Karyawan belum melakukan presensi atau filter tanggal tidak memiliki data.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-4 border-t border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <span class="text-xs text-slate-500">Menampilkan {{ count($attendances) }} data absensi.</span>
        </div>
    </div>
</div>
@endsection
