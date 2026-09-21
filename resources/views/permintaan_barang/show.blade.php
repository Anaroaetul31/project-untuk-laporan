@extends('layouts.app')

@section('title', 'Detail Permintaan Barang - Stoknesia')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <x-page-header title="Detail Permintaan" subtitle="{{ $permintaan->kode_permintaan }}">
        <x-slot:actions>
            <a href="{{ route('permintaan_barang.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white text-slate-700 border border-slate-200 rounded-xl text-sm font-semibold hover:bg-slate-50 transition-colors">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali
            </a>
        </x-slot>
    </x-page-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Informasi Umum -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
                <h3 class="text-sm font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4">Informasi Permintaan</h3>
                
                <div class="space-y-4">
                    <div>
                        <p class="text-xs font-semibold text-slate-400 mb-1">Status</p>
                        @if($permintaan->status == 'Menunggu')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-bold bg-amber-50 text-amber-600 border border-amber-200">
                                <i class="fa-solid fa-clock"></i> Menunggu
                            </span>
                        @elseif($permintaan->status == 'Diproses PO')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-bold bg-blue-50 text-blue-600 border border-blue-200">
                                <i class="fa-solid fa-cart-arrow-down"></i> Diproses PO
                            </span>
                        @elseif($permintaan->status == 'Dikirim')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">
                                <i class="fa-solid fa-check-circle"></i> Dikirim
                            </span>
                        @elseif($permintaan->status == 'Ditolak')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-sm font-bold bg-rose-50 text-rose-600 border border-rose-200">
                                <i class="fa-solid fa-xmark-circle"></i> Ditolak
                            </span>
                        @endif
                    </div>
                    
                    <div>
                        <p class="text-xs font-semibold text-slate-400 mb-1">Tanggal Request</p>
                        <p class="text-sm font-medium text-slate-700">{{ \Carbon\Carbon::parse($permintaan->tanggal_permintaan)->format('d F Y') }}</p>
                    </div>
                    
                    <div>
                        <p class="text-xs font-semibold text-slate-400 mb-1">Referensi Pemasangan</p>
                        <p class="text-sm font-bold text-slate-800 font-mono bg-slate-100 px-2 py-1 rounded inline-block">{{ $permintaan->referensi_pemasangan_id ?? '-' }}</p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold text-slate-400 mb-1">Nama Teknisi</p>
                        <p class="text-sm font-medium text-slate-700">{{ $permintaan->nama_teknisi }}</p>
                    </div>

                    @if($permintaan->keterangan)
                    <div>
                        <p class="text-xs font-semibold text-slate-400 mb-1">Keterangan / Catatan</p>
                        <p class="text-sm text-slate-600 italic bg-slate-50 p-3 rounded-lg border border-slate-100">{{ $permintaan->keterangan }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Aksi Panel -->
            @if(in_array($permintaan->status, ['Menunggu', 'Diproses PO']))
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5">
                <h3 class="text-sm font-bold text-slate-800 border-b border-slate-100 pb-3 mb-4">Aksi</h3>
                
                <div class="space-y-3">
                    @if($canSend)
                    <form action="{{ route('permintaan_barang.confirm', $permintaan->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-2.5 bg-emerald-600 text-white rounded-xl text-sm font-bold shadow-sm hover:bg-emerald-700 transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-truck-fast"></i> Konfirmasi & Kirim Barang
                        </button>
                    </form>
                    @else
                    <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl mb-3">
                        <p class="text-xs font-medium text-rose-600"><i class="fa-solid fa-triangle-exclamation mr-1"></i> Stok tidak mencukupi untuk memenuhi permintaan ini. Silakan buat PO.</p>
                    </div>
                    @php
                        // Build PO redirect parameter
                        $poItems = [];
                        foreach($permintaan->details as $d) {
                            $stokTersedia = $d->barang->total_stok ?? 0;
                            if ($stokTersedia < $d->qty_diminta) {
                                $poItems[] = [
                                    'barang_id' => $d->barang_id,
                                    'qty' => $d->qty_diminta - $stokTersedia
                                ];
                            }
                        }
                        $poParam = json_encode($poItems);
                    @endphp
                    
                    <a href="{{ route('purchase_order.create') }}?req_id={{ $permintaan->id }}&po_items={{ urlencode($poParam) }}" class="w-full py-2.5 bg-blue-600 text-white rounded-xl text-sm font-bold shadow-sm hover:bg-blue-700 transition-all flex items-center justify-center gap-2 block text-center mb-3">
                        <i class="fa-solid fa-cart-shopping"></i> Buat Purchase Order
                    </a>
                    @endif

                    <form action="{{ route('permintaan_barang.reject', $permintaan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menolak permintaan ini?');">
                        @csrf
                        <button type="submit" class="w-full py-2 bg-white text-rose-600 border border-rose-200 rounded-xl text-sm font-bold hover:bg-rose-50 transition-all flex items-center justify-center gap-2">
                            <i class="fa-solid fa-xmark"></i> Tolak Permintaan
                        </button>
                    </form>
                </div>
            </div>
            @endif
        </div>

        <!-- Daftar Barang -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-5 border-b border-slate-100">
                    <h3 class="text-base font-bold text-slate-800">Daftar Barang Diminta</h3>
                </div>
                
                <div class="p-0 overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/90 border-b border-slate-200/80">
                                <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">Barang</th>
                                <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 text-center whitespace-nowrap">Stok Gudang</th>
                                <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 text-center whitespace-nowrap">Qty Diminta</th>
                                <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 text-center whitespace-nowrap">Status Stok</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                            @foreach ($permintaan->details as $detail)
                                @php
                                    $stokTersedia = $detail->barang->total_stok ?? 0;
                                    $isCukup = $stokTersedia >= $detail->qty_diminta;
                                @endphp
                                <tr class="border-b border-slate-100/70 hover:bg-slate-50/50">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-lg bg-emerald-50 border border-emerald-100 flex items-center justify-center text-emerald-600 flex-shrink-0">
                                                <i class="fa-solid fa-box text-sm"></i>
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-slate-800">{{ $detail->barang->nama_barang }}</p>
                                                <p class="text-xs text-slate-500 font-mono mt-0.5">{{ $detail->barang->kode_barang }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        <span class="text-sm font-semibold {{ $stokTersedia > 0 ? 'text-slate-700' : 'text-rose-500' }}">
                                            {{ $stokTersedia }} {{ $detail->barang->satuanRel->nama_satuan ?? 'Pcs' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        <span class="text-sm font-bold text-slate-800">
                                            {{ $detail->qty_diminta }} {{ $detail->barang->satuanRel->nama_satuan ?? 'Pcs' }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        @if($permintaan->status == 'Dikirim')
                                            <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md text-[11px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">
                                                Terpenuhi
                                            </span>
                                        @else
                                            @if($isCukup)
                                                <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md text-[11px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">
                                                    <i class="fa-solid fa-check"></i> Tersedia
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-md text-[11px] font-bold bg-rose-50 text-rose-600 border border-rose-200">
                                                    <i class="fa-solid fa-minus"></i> Kurang {{ $detail->qty_diminta - $stokTersedia }}
                                                </span>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
