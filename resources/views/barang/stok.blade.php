@extends('layouts.app')

@section('title', 'Real-time Stock Monitoring - Stoknesia')

@section('content')
<x-page-header 
    title="Monitoring Stok Real-time" 
    subtitle="Status ketersediaan stok fisik barang di gudang secara akurat dan real-time.">
    <x-slot:actions>
        <a href="{{ route('transaksi_gudang.index') }}" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5 flex items-center gap-2">
            <i class="fa-solid fa-truck-moving text-xs"></i> Transaksi Gudang
        </a>
    </x-slot:actions>
</x-page-header>

<!-- Filter and Search -->
<x-search-filter 
    :action="route('barang.stok')"
    placeholder="Cari nama atau kode barang..."
    filterLabel="Filter Ketersediaan"
    :options="[
        'optimal' => 'Stok Optimal',
        'menipis' => 'Stok Menipis',
        'kritis' => 'Stok Habis / Kritis'
    ]"
/>

<div class="bg-white rounded-2xl border border-slate-200/80 shadow-card overflow-hidden">
    <x-table :headers="['KODE BARANG', 'NAMA BARANG', 'SATUAN', 'HARGA BELI BASE', 'JUMLAH STOK', 'STATUS KETERSEDIAAN']">
        @forelse($barang as $b)
            <tr class="hover:bg-slate-50 transition-colors">
                <td class="px-5 py-4 font-mono text-xs font-semibold text-slate-500">{{ $b->kode_barang }}</td>
                <td class="px-5 py-4 font-bold text-slate-900">
                    {{ $b->nama_barang }}
                    <div class="mt-0.5">
                        @if(($b->tipe_item ?? 'stok') === 'aset')
                            <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 font-bold text-[9px] border border-indigo-200/80 inline-flex items-center gap-1">
                                <i class="fa-solid fa-qrcode text-[9px]"></i> Aset Tetap
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-bold text-[9px] border border-emerald-200/80 inline-flex items-center gap-1">
                                <i class="fa-solid fa-boxes-stacked text-[9px]"></i> Aset Tidak Tetap
                            </span>
                        @endif
                    </div>
                </td>
                <td class="px-5 py-4 text-xs font-semibold text-slate-600">{{ $b->satuan }}</td>
                <td class="px-5 py-4 font-bold text-slate-900">Rp {{ number_format($b->harga_beli, 0, ',', '.') }}</td>
                <td class="px-5 py-4 font-extrabold text-slate-900 text-base">
                    <span class="inline-flex items-center px-3 py-1 rounded-xl bg-slate-100 border border-slate-200 font-heading">
                        {{ $b->stok }}
                    </span>
                </td>
                <td class="px-5 py-4">
                    @if($b->stok == 0)
                        <x-badge-status status="kritis" />
                    @elseif($b->stok <= ($b->stok_minimum ?? 5))
                        <x-badge-status status="stok menipis" />
                    @else
                        <x-badge-status status="optimal" />
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="px-5 py-12 text-center text-slate-400">
                    <i class="fa-solid fa-boxes-stacked text-4xl mb-3 text-slate-300 block"></i>
                    Belum ada barang di database.
                </td>
            </tr>
        @endforelse
    </x-table>

    @if($barang->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">
            {{ $barang->links() }}
        </div>
    @endif
</div>
@endsection

