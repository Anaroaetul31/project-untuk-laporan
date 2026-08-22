@extends('layouts.app')

@section('title', 'Detail Supplier - ' . $pemasok->nama_pemasok)

@section('content')
<!-- Page Header Component -->
<x-page-header 
    badge="DIREKTORI SUPPLIER & TOKO"
    title="Detail Supplier" 
    subtitle="Informasi kontak, rekening pembayaran, dan riwayat Purchase Order dari {{ $pemasok->nama_pemasok }}.">
    <x-slot:actions>
        <a href="{{ route('pemasok.index') }}" class="px-4 py-2.5 bg-white border border-slate-300 rounded-xl text-xs font-bold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 hover:border-emerald-300 transition-all flex items-center gap-2 shadow-2xs cursor-pointer">
            <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke Daftar
        </a>
    </x-slot:actions>
</x-page-header>

<!-- Top Executive Horizontal Supplier Info Card -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-card p-6 mb-6">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <!-- Left: Supplier Identity & Icon -->
        <div class="flex items-center gap-4 min-w-0">
            <div class="w-14 h-14 rounded-2xl bg-emerald-600 text-white flex items-center justify-center text-2xl font-bold shrink-0 shadow-2xs">
                <i class="fa-solid fa-store"></i>
            </div>
            <div class="min-w-0 space-y-1">
                <div class="flex items-center gap-2.5 flex-wrap">
                    <h2 class="font-heading font-black text-slate-900 text-xl tracking-tight leading-snug">{{ $pemasok->nama_pemasok }}</h2>
                    <span class="px-2.5 py-0.5 rounded-lg bg-slate-100 text-slate-700 font-mono text-xs font-bold border border-slate-200/80 shadow-2xs">
                        {{ $pemasok->kode_pemasok }}
                    </span>
                </div>
                <div class="flex items-center gap-3 text-xs text-slate-500 font-semibold flex-wrap">
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-phone text-emerald-600 text-[11px]"></i> <strong class="text-slate-800 font-bold">{{ $pemasok->telepon ?? '-' }}</strong></span>
                    <span>•</span>
                    <span class="flex items-center gap-2 flex-wrap">
                        <i class="fa-solid fa-location-dot text-emerald-600 text-[11px]"></i> 
                        <strong class="text-slate-700 font-medium truncate max-w-xs">{{ $pemasok->alamat ?? '-' }}</strong>
                        @if($pemasok->alamat)
                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($pemasok->alamat) }}" target="_blank" class="px-3 py-1 bg-emerald-50/90 hover:bg-emerald-100 active:bg-emerald-200 text-emerald-700 hover:text-emerald-800 border border-emerald-200/90 rounded-xl text-xs font-bold inline-flex items-center gap-1.5 transition-all shadow-2xs hover:shadow-xs ms-1 cursor-pointer">
                                <span>Lihat Lokasi</span>
                                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
                            </a>
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <!-- Right: Rekening Pembayaran Card + Delete Action -->
        <div class="flex items-center gap-3 flex-wrap lg:flex-nowrap shrink-0">
            <!-- Rekening Bank Metric Card -->
            <div class="px-4 py-2.5 bg-emerald-50/70 rounded-xl border border-emerald-100 flex items-center gap-3 shadow-2xs">
                <div class="w-9 h-9 rounded-lg bg-emerald-600 text-white flex items-center justify-center text-sm font-bold shrink-0">
                    <i class="fa-solid fa-building-columns"></i>
                </div>
                <div>
                    <span class="text-[10px] font-mono font-bold uppercase tracking-wider text-emerald-700 block">{{ $pemasok->nama_bank ?? 'Bank belum diisi' }}</span>
                    <span class="font-mono font-black text-slate-900 text-sm tracking-wide block">{{ $pemasok->nomor_rekening ?? '-' }}</span>
                    @if($pemasok->nama_penerima)
                        <span class="text-[10px] text-emerald-800 font-bold block">a.n. {{ $pemasok->nama_penerima }}</span>
                    @endif
                </div>
            </div>

            @if($pemasok->nomor_ewallet || $pemasok->nama_ewallet)
            <!-- E-Wallet Metric Card -->
            <div class="px-4 py-2.5 bg-indigo-50/70 rounded-xl border border-indigo-100 flex items-center gap-3 shadow-2xs">
                <div class="w-9 h-9 rounded-lg bg-indigo-600 text-white flex items-center justify-center text-sm font-bold shrink-0">
                    <i class="fa-solid fa-qrcode"></i>
                </div>
                <div>
                    <span class="text-[10px] font-mono font-bold uppercase tracking-wider text-indigo-700 block">{{ $pemasok->nama_ewallet ?? 'E-Wallet' }}</span>
                    <span class="font-mono font-black text-slate-900 text-sm tracking-wide block">{{ $pemasok->nomor_ewallet ?? '-' }}</span>
                    @if($pemasok->nama_akun_ewallet)
                        <span class="text-[10px] text-indigo-800 font-bold block">a.n. {{ $pemasok->nama_akun_ewallet }}</span>
                    @endif
                </div>
            </div>
            @endif

            <!-- Total PO Count Metric Card -->
            <div class="px-4 py-2.5 bg-slate-50/80 rounded-xl border border-slate-200/70 shadow-2xs">
                <span class="text-[10px] font-mono font-bold uppercase tracking-wider text-slate-400 block">Total Transaksi</span>
                <span class="font-heading font-black text-slate-900 text-sm">{{ $purchaseOrders->count() }} Purchase Order</span>
            </div>

            <!-- Delete Action -->
            <form action="{{ route('pemasok.destroy', $pemasok->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus supplier {{ $pemasok->nama_pemasok }}? Data yang dihapus tidak dapat dikembalikan.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3.5 py-2.5 bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200/80 hover:border-rose-200 rounded-xl text-xs font-bold transition-all flex items-center gap-2 cursor-pointer shadow-2xs">
                    <i class="fa-solid fa-trash-can text-xs"></i> Hapus
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Bottom Section: Full Width Purchase Order Table Card -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-card overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
        <div class="flex items-center gap-2.5">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
            <h3 class="font-heading font-extrabold text-slate-900 text-sm">Riwayat Purchase Order Supplier</h3>
        </div>
        <span class="px-3 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200/60 text-xs font-bold shadow-2xs">
            Total {{ $purchaseOrders->count() }} PO
        </span>
    </div>

    <x-table :headers="['NOMOR PO', 'TANGGAL PEMESANAN', 'TOTAL HARGA', 'STATUS PO', 'AKSI']">
        @forelse($purchaseOrders as $po)
            <tr class="hover:bg-slate-50/80 transition-colors">
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="font-mono text-xs font-bold text-emerald-700 bg-emerald-50/90 border border-emerald-200/80 px-2.5 py-1 rounded-lg shadow-2xs">{{ $po->kode_po }}</span>
                </td>
                <td class="px-6 py-4 text-xs font-semibold text-slate-600 whitespace-nowrap">{{ $po->tanggal_po->format('d M Y') }}</td>
                <td class="px-6 py-4 font-extrabold text-slate-900 text-sm whitespace-nowrap">Rp {{ number_format($po->total_harga, 0, ',', '.') }}</td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if($po->status === 'menunggu_proses')
                        <x-badge-status status="draft" />
                    @elseif($po->status === 'disiapkan_toko')
                        <x-badge-status status="disiapkan_toko" />
                    @else
                        <x-badge-status status="selesai" />
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <a href="{{ route('purchase_order.show', $po->id) }}" class="w-8 h-8 rounded-lg bg-slate-100/90 hover:bg-slate-200 text-slate-600 hover:text-slate-900 border border-slate-200/80 flex items-center justify-center transition-all shadow-2xs inline-flex" title="Detail PO">
                        <i class="fa-solid fa-eye text-xs"></i>
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                    <div class="w-12 h-12 rounded-2xl bg-slate-100 border border-slate-200/60 flex items-center justify-center mx-auto mb-3 text-slate-400">
                        <i class="fa-solid fa-file-circle-xmark text-xl"></i>
                    </div>
                    <h4 class="font-bold text-slate-700 text-sm mb-0.5">Belum Ada Purchase Order</h4>
                    <span class="text-xs text-slate-400">Belum ada riwayat pesanan yang dibuat untuk supplier ini.</span>
                </td>
            </tr>
        @endforelse
    </x-table>
</div>
@endsection

