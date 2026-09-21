@extends('layouts.app')

@section('title', 'Wilayah Pelayanan - Stoknesia')

@section('content')
<!-- Page Header Component -->
<x-page-header 
    title="Wilayah Pelayanan" 
    subtitle="Kelola data wilayah pelayanan.">
    <x-slot:actions>
        @can('kelola_wilayah')
        <form action="{{ route('wilayah_pelayanan.sync') }}" method="POST" class="inline-block" onsubmit="this.querySelector('button').disabled = true; this.querySelector('button').innerHTML = '<i class=\'fa-solid fa-spinner fa-spin mr-2\'></i> Sinkronisasi...';">
            @csrf
            <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl shadow-lg transition-all flex items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-rotate text-xs"></i> Sinkron Data
            </button>
        </form>
        @endcan
    </x-slot:actions>
</x-page-header>

@if(session('success'))
<div id="flashAlert" class="flex items-center gap-3 p-4 mb-4 bg-emerald-50 border border-emerald-200/80 text-emerald-800 rounded-2xl text-xs font-semibold">
    <i class="fa-solid fa-circle-check text-emerald-500 text-sm"></i>
    <span>{{ session('success') }}</span>
</div>
@endif
@if(session('error'))
<div id="flashAlertError" class="flex items-center gap-3 p-4 mb-4 bg-rose-50 border border-rose-200/80 text-rose-800 rounded-2xl text-xs font-semibold relative">
    <i class="fa-solid fa-triangle-exclamation text-rose-500 text-sm"></i>
    <span>{{ session('error') }}</span>
    <button onclick="$(this).parent().fadeOut()" class="absolute right-4 top-1/2 -translate-y-1/2 text-rose-400 hover:text-rose-600"><i class="fa-solid fa-xmark"></i></button>
</div>
@endif

<!-- Main Content Card -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8 relative">
    <!-- Grid Pattern Background -->
    <div class="absolute inset-0 pointer-events-none" style="background-image: linear-gradient(#f1f5f9 1px, transparent 1px), linear-gradient(90deg, #f1f5f9 1px, transparent 1px); background-size: 30px 30px; opacity: 0.7;"></div>

    <div class="p-5 bg-white/80 backdrop-blur-sm border-b border-slate-100 flex items-center justify-between flex-wrap gap-3 relative z-10">
        <form action="{{ route('wilayah_pelayanan.index') }}" method="GET" class="flex items-center gap-2 w-full max-w-sm">
            <div class="relative flex-1 w-full">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari wilayah pelayanan..." class="w-full pl-9 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-xs focus:outline-none focus:border-slate-400 focus:ring-4 focus:ring-slate-100 transition-all font-medium text-slate-700">
            </div>
            @if(request('search'))
            <a href="{{ route('wilayah_pelayanan.index') }}" class="px-3 py-2.5 bg-slate-100 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-200 transition-colors">
                <i class="fa-solid fa-xmark"></i>
            </a>
            @endif
        </form>
    </div>

    <div class="w-full overflow-x-auto relative z-10">
        <table id="tabelWilayah" class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white/90 backdrop-blur-sm border-b border-slate-100">
                    <th class="px-5 py-4 text-[10px] font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap group cursor-pointer hover:bg-slate-50 transition-colors">NO <i class="fa-solid fa-sort ml-1 text-slate-300 group-hover:text-slate-400"></i></th>
                    <th class="px-5 py-4 text-[10px] font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap group cursor-pointer hover:bg-slate-50 transition-colors">PROVINSI CODE <i class="fa-solid fa-sort ml-1 text-slate-300 group-hover:text-slate-400"></i></th>
                    <th class="px-5 py-4 text-[10px] font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap group cursor-pointer hover:bg-slate-50 transition-colors">PROVINSI NAMA <i class="fa-solid fa-sort ml-1 text-slate-300 group-hover:text-slate-400"></i></th>
                    <th class="px-5 py-4 text-[10px] font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap group cursor-pointer hover:bg-slate-50 transition-colors">KOTA/KAB CODE <i class="fa-solid fa-sort ml-1 text-slate-300 group-hover:text-slate-400"></i></th>
                    <th class="px-5 py-4 text-[10px] font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap group cursor-pointer hover:bg-slate-50 transition-colors">KOTA/KAB NAMA <i class="fa-solid fa-sort ml-1 text-slate-300 group-hover:text-slate-400"></i></th>
                    <th class="px-5 py-4 text-[10px] font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap group cursor-pointer hover:bg-slate-50 transition-colors">SERVER RADIUS <i class="fa-solid fa-sort ml-1 text-slate-300 group-hover:text-slate-400"></i></th>
                    <th class="px-5 py-4 text-[10px] font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap group cursor-pointer hover:bg-slate-50 transition-colors">KOTA/KAB ALAMAT <i class="fa-solid fa-sort ml-1 text-slate-300 group-hover:text-slate-400"></i></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-[11px] font-medium text-slate-600">
                @forelse($wilayahs as $index => $wilayah)
                    <tr class="hover:bg-slate-50/80 transition-colors bg-white/70">
                        <td class="px-5 py-4 font-bold text-slate-800">{{ $index + 1 }}</td>
                        <td class="px-5 py-4 font-extrabold text-slate-900">{{ $wilayah->provinsi_code ?: '-' }}</td>
                        <td class="px-5 py-4">{{ $wilayah->provinsi_nama ?: '-' }}</td>
                        <td class="px-5 py-4 text-slate-500">{{ $wilayah->kota_kab_code ?: '-' }}</td>
                        <td class="px-5 py-4">{{ $wilayah->kota_kab_nama ?: $wilayah->nama_wilayah }}</td>
                        <td class="px-5 py-4 text-slate-400">{{ $wilayah->server_radius ?: '-' }}</td>
                        <td class="px-5 py-4 text-slate-400">{{ $wilayah->kota_kab_alamat ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-14 text-center bg-white/90">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-12 h-12 rounded-2xl bg-slate-50 text-slate-300 flex items-center justify-center text-xl border border-slate-100">
                                    <i class="fa-solid fa-database"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-700 text-sm mb-1">Belum Ada Data</p>
                                    <p class="text-xs text-slate-400">Silakan klik tombol "Sinkron Data" di pojok kanan atas.</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Auto-hide flash alert for success
    setTimeout(function() {
        $('#flashAlert').fadeOut('slow');
    }, 4000);

    $(document).ready(function() {
        $('#tabelWilayah').DataTable({
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                infoFiltered: "(difilter dari _MAX_ total data)",
                paginate: {
                    first: "Awal",
                    last: "Akhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                }
            },
            pageLength: 10,
            ordering: false // Since the data is already sorted by backend
        });
    });
</script>
@endsection
