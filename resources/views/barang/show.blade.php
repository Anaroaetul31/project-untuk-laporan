@extends('layouts.app')

@section('title', 'Detail Barang - ' . $barang->nama_barang)

@section('content')
<!-- Page Header Component -->
<x-page-header 
    badge="KATALOG BARANG"
    title="Detail Barang" 
    subtitle="Spesifikasi produk dan riwayat mutasi stok fisik gudang.">
    <x-slot:actions>
        <a href="{{ route('barang.index') }}" class="px-4 py-2.5 bg-white border border-slate-300 rounded-xl text-xs font-bold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 hover:border-emerald-300 transition-all flex items-center gap-2 shadow-2xs cursor-pointer">
            <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke Daftar
        </a>
    </x-slot:actions>
</x-page-header>

@php
    $displayStok = $barang->total_stok > 0 ? $barang->total_stok : ($barang->stok > 0 ? $barang->stok : 0);
    $displayHarga = $barang->harga_beli > 0 ? $barang->harga_beli : ($barang->gudangs->max('pivot.harga_beli') ?? 0);
    $displayValuasi = $displayStok * $displayHarga;
@endphp

<!-- Top Executive Horizontal Product Info Card -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-card p-6 mb-6">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <!-- Left: Product Identity & Icon -->
        <div class="flex items-center gap-4 min-w-0">
            <div class="w-14 h-14 rounded-2xl bg-emerald-600 text-white flex items-center justify-center text-2xl font-bold shrink-0 shadow-2xs">
                <i class="fa-solid fa-box"></i>
            </div>
            <div class="min-w-0 space-y-1">
                <div class="flex items-center gap-2.5 flex-wrap">
                    <h2 class="font-heading font-black text-slate-900 text-xl tracking-tight leading-snug">{{ $barang->nama_barang }}</h2>
                    <span class="px-2.5 py-0.5 rounded-lg bg-slate-100 text-slate-700 font-mono text-xs font-bold border border-slate-200/80 shadow-2xs">
                        {{ $barang->kode_barang }}
                    </span>
                </div>
                <div class="flex items-center gap-3 text-xs text-slate-500 font-semibold">
                    <span>Satuan: <strong class="text-slate-800 font-bold">{{ $barang->satuan }}</strong></span>
                    <span>•</span>
                    <span>Harga Beli Base: <strong class="text-slate-900 font-bold">Rp {{ number_format($displayHarga, 0, ',', '.') }}</strong></span>
                </div>
            </div>
        </div>

        <!-- Right: Metrics & Delete Action -->
        <div class="flex items-center gap-3 flex-wrap lg:flex-nowrap shrink-0">
            <!-- Stok Metric -->
            <div class="px-4 py-2.5 bg-slate-50/80 rounded-xl border border-slate-200/70 flex items-center gap-3 shadow-2xs">
                <div>
                    <span class="text-[10px] font-mono font-bold uppercase tracking-wider text-slate-400 block">Stok Fisik</span>
                    <span class="font-heading font-black text-slate-900 text-sm">{{ number_format($displayStok, 0, ',', '.') }} {{ $barang->satuan }}</span>
                </div>
                @if($displayStok == 0)
                    <x-badge-status status="kritis" />
                @elseif($displayStok <= 5)
                    <x-badge-status status="stok_menipis" />
                @elseif($displayStok <= 20)
                    <x-badge-status status="sedang" />
                @else
                    <x-badge-status status="optimal" />
                @endif
            </div>

            <!-- Valuasi Metric -->
            <div class="px-4 py-2.5 bg-slate-50/80 rounded-xl border border-slate-200/70 shadow-2xs">
                <span class="text-[10px] font-mono font-bold uppercase tracking-wider text-slate-400 block">Valuasi Stok</span>
                <span class="font-heading font-black text-emerald-700 text-sm">Rp {{ number_format($displayValuasi, 0, ',', '.') }}</span>
            </div>

            <!-- Delete Action -->
            <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang {{ $barang->nama_barang }}? Data yang dihapus tidak dapat dikembalikan.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3.5 py-2.5 bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200/80 hover:border-rose-200 rounded-xl text-xs font-bold transition-all flex items-center gap-2 cursor-pointer shadow-2xs">
                    <i class="fa-solid fa-trash-can text-xs"></i> Hapus
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Bottom Section: Full Width Riwayat Transaksi Gudang Table Card -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-card overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
        <div class="flex items-center gap-2.5">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
            <h3 class="font-heading font-extrabold text-slate-900 text-sm">Riwayat Mutasi & Transaksi Gudang</h3>
        </div>
        <span class="px-3 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200/60 text-xs font-bold shadow-2xs">
            Total {{ $riwayat->count() }} Transaksi
        </span>
    </div>

    <x-table :headers="['TANGGAL TRANSAKSI', 'TIPE MUTASI', 'KODE REFERENSI', 'JUMLAH BARANG', 'KETERANGAN TRANSAKSI']">
        @forelse($riwayat as $t)
            <tr class="hover:bg-slate-50/80 transition-colors">
                <td class="px-6 py-4 text-xs font-semibold text-slate-600 whitespace-nowrap">{{ $t->tanggal_transaksi->format('d M Y, H:i') }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if($t->jenis_transaksi === 'MASUK')
                        <x-badge-status status="masuk" />
                    @else
                        <x-badge-status status="keluar" />
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if($t->purchaseOrder)
                        <a href="{{ route('purchase_order.show', $t->purchase_order_id) }}" class="font-mono text-xs font-bold text-emerald-700 hover:text-emerald-800 bg-emerald-50/90 border border-emerald-200/80 px-2.5 py-1 rounded-lg shadow-2xs transition-colors inline-flex items-center gap-1.5">
                            <i class="fa-solid fa-file-invoice text-[10px]"></i> {{ $t->purchaseOrder->kode_po }}
                        </a>
                    @elseif($t->fakturPemasok)
                        <span class="font-mono text-xs font-bold text-emerald-700 bg-emerald-50/90 border border-emerald-200/80 px-2.5 py-1 rounded-lg shadow-2xs">{{ $t->fakturPemasok->kode_faktur ?? '-' }}</span>
                    @else
                        <span class="text-slate-500 font-mono text-[11px] bg-slate-100 border border-slate-200/80 px-2.5 py-1 rounded-lg shadow-2xs font-semibold">ADJ-MANUAL</span>
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="font-heading font-extrabold text-slate-900 text-xs px-3 py-1 bg-slate-100/90 rounded-lg border border-slate-200/80 shadow-2xs">
                        {{ $t->jumlah }} {{ $barang->satuan }}
                    </span>
                </td>
                <td class="px-6 py-4 text-xs text-slate-600 font-medium">{{ $t->keterangan ?? '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                    <div class="w-12 h-12 rounded-2xl bg-slate-100 border border-slate-200/60 flex items-center justify-center mx-auto mb-3 text-slate-400">
                        <i class="fa-solid fa-clock-rotate-left text-xl"></i>
                    </div>
                    <h4 class="font-bold text-slate-700 text-sm mb-0.5">Belum Ada Transaksi</h4>
                    <span class="text-xs text-slate-400">Belum ada riwayat mutasi masuk/keluar untuk barang ini.</span>
                </td>
            </tr>
        @endforelse
    </x-table>
</div>
@endsection
