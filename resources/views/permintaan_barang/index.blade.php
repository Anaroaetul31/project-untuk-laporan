@extends('layouts.app')

@section('title', 'Permintaan Barang (Eksternal) - Stoknesia')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <x-page-header title="Permintaan Barang Eksternal" subtitle="Daftar permintaan barang dari aplikasi teknisi">
        <x-slot:actions>
            {{-- No specific add button since data comes from API --}}
        </x-slot>
    </x-page-header>

    <!-- Standard Search & Filter (Identical to all other menus) -->
    <x-search-filter 
        action="{{ route('permintaan_barang.index') }}"
        placeholder="Cari kode permintaan, referensi, wilayah, gudang..."
        filterLabel="Filter Status"
        allLabel="Semua Status"
        :options="[
            'Menunggu' => 'Menunggu',
            'Diproses PO' => 'Diproses PO',
            'Dikirim' => 'Dikirim',
            'Ditolak' => 'Ditolak'
        ]"
    />

    <!-- Content Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm mb-8 relative z-10 overflow-hidden">
        <!-- Header Tabel -->
        <div class="px-5 py-3.5 border-b border-slate-100 bg-slate-50/50 rounded-t-2xl flex items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                <h3 class="font-heading font-bold text-slate-900 text-sm">Daftar Permintaan</h3>
            </div>
            <div class="text-xs text-slate-500 font-medium">Total: <span class="font-bold text-slate-800">{{ $permintaanBarangs->total() }}</span> Permintaan</div>
        </div>

        <div class="p-0 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/90 border-b border-slate-200/80">
                        <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">Kode Permintaan</th>
                        <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">Tanggal</th>
                        <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">Ref Pemasangan</th>
                        <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">Gudang / Wilayah</th>
                        <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">Status</th>
                        <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 text-center whitespace-nowrap w-24">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                    @forelse ($permintaanBarangs as $pb)
                        <tr class="hover:bg-slate-50/70 transition-colors group">
                            <td class="px-5 py-4 text-sm font-semibold text-slate-700 whitespace-nowrap">
                                {{ $pb->kode_permintaan }}
                            </td>
                            <td class="px-5 py-4 text-sm text-slate-600 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($pb->tanggal_permintaan)->format('d M Y') }}
                            </td>
                            <td class="px-5 py-4 text-sm text-slate-600 whitespace-nowrap">
                                <span class="px-2.5 py-1 bg-slate-100 text-slate-600 rounded-lg text-xs font-semibold font-mono border border-slate-200">
                                    {{ $pb->referensi_pemasangan_id ?? '-' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-sm text-slate-600">
                                @if($pb->gudang)
                                    <p class="font-bold text-slate-800">{{ $pb->gudang->nama_gudang }}</p>
                                    <p class="text-xs text-slate-500 font-mono mt-0.5">{{ $pb->gudang->kode_gudang }}</p>
                                @elseif($pb->wilayahPelayanan?->gudang)
                                    <p class="font-bold text-slate-800">{{ $pb->wilayahPelayanan->gudang->nama_gudang }}</p>
                                    <p class="text-xs text-slate-500 font-mono mt-0.5">{{ $pb->wilayahPelayanan->gudang->kode_gudang }}</p>
                                @elseif($pb->wilayah_pelayanan_id)
                                    <p class="text-xs font-medium text-amber-600">Wilayah belum punya gudang</p>
                                @else
                                    <p class="text-xs font-medium text-slate-400 italic">Tanpa wilayah</p>
                                @endif
                                @if($pb->wilayahPelayanan)
                                    <p class="text-xs text-slate-500 mt-1">{{ $pb->wilayahPelayanan->nama_wilayah }} <span class="font-mono">({{ $pb->zone_code ?? '-' }})</span></p>
                                @elseif($pb->zone_code)
                                    <p class="text-xs text-slate-500 mt-1 font-mono">{{ $pb->zone_code }}</p>
                                @else
                                    <p class="text-xs text-slate-400 mt-1">Tanpa wilayah</p>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-sm">
                                @if($pb->status == 'Menunggu')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-amber-50 text-amber-600 border border-amber-200">
                                        <i class="fa-solid fa-clock opacity-70"></i> Menunggu
                                    </span>
                                @elseif($pb->status == 'Diproses PO')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-blue-50 text-blue-600 border border-blue-200">
                                        <i class="fa-solid fa-cart-arrow-down opacity-70"></i> Diproses PO
                                    </span>
                                @elseif($pb->status == 'Dikirim')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">
                                        <i class="fa-solid fa-check-circle opacity-70"></i> Dikirim
                                    </span>
                                @elseif($pb->status == 'Ditolak')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-rose-50 text-rose-600 border border-rose-200">
                                        <i class="fa-solid fa-xmark-circle opacity-70"></i> Ditolak
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-center whitespace-nowrap">
                                <a href="{{ route('permintaan_barang.show', $pb->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-100 hover:text-emerald-700 transition-colors tooltip-trigger" data-tooltip="Lihat Detail">
                                    <i class="fa-solid fa-eye text-sm"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-slate-500">
                                <div class="flex flex-col items-center justify-center gap-3">
                                    <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-2">
                                        <i class="fa-solid fa-inbox text-2xl"></i>
                                    </div>
                                    <p class="font-medium text-slate-600">Tidak ada permintaan barang.</p>
                                    <p class="text-sm text-slate-400">Data permintaan dari aplikasi eksternal akan muncul di sini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($permintaanBarangs->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $permintaanBarangs->links('vendor.pagination.tailwind') }}
        </div>
        @endif
    </div>

</div>
@endsection
