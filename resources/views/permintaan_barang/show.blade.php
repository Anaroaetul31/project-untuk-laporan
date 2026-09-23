@extends('layouts.app')

@section('title', 'Detail Permintaan Barang - Stoknesia')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <x-page-header title="Detail Permintaan" subtitle="{{ $permintaan->kode_permintaan }}">
        <x-slot:actions>
            <a href="{{ route('permintaan_barang.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white text-slate-700 border border-slate-200 rounded-xl text-sm font-semibold hover:bg-slate-50 transition-colors shadow-sm">
                <i class="fa-solid fa-arrow-left"></i>
                Kembali
            </a>
        </x-slot>
    </x-page-header>

    <!-- Master Sheet PO Canvas Container -->
    <div class="w-full max-w-6xl mx-auto bg-white rounded-2xl border border-slate-200/90 shadow-xl overflow-hidden mb-12">
        <!-- Top Document Brand Bar -->
        <div class="px-8 py-6 bg-slate-900 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-600 text-white flex items-center justify-center font-bold shadow-md shrink-0">
                    <i class="fa-solid fa-file-invoice text-lg"></i>
                </div>
                <div>
                    <h2 class="font-heading font-extrabold text-lg text-white tracking-tight leading-none">DETAIL PERMINTAAN</h2>
                    <span class="text-[11px] text-emerald-400 font-semibold tracking-wider block mt-1 uppercase">Stoknesia — Sistem Inventoris & Gudang Enterprise</span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <!-- Kode Request Pill Badge -->
                <div class="bg-slate-800/90 border border-slate-700/80 rounded-xl px-4 py-2.5 flex items-center gap-3 text-right shadow-inner">
                    <div>
                        <div class="text-[9px] font-extrabold text-slate-400 uppercase tracking-widest leading-none">NO. REFERENSI</div>
                        <div class="font-mono text-sm font-black text-emerald-400 mt-0.5">{{ $permintaan->kode_permintaan }}</div>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-emerald-500/10 text-emerald-400 flex items-center justify-center font-mono font-bold text-xs">
                        <i class="fa-solid fa-hashtag text-emerald-400 text-sm"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-8 space-y-8">
            <!-- Section 1: Informasi Umum -->
            <div class="bg-slate-50/60 rounded-2xl p-5 border border-slate-200/80 shadow-2xs">
                <div class="flex items-center gap-2.5 mb-4 pb-2.5 border-b border-slate-200/60">
                    <div class="w-7 h-7 rounded-lg bg-emerald-100/80 text-emerald-700 flex items-center justify-center text-xs font-bold shrink-0">
                        <i class="fa-solid fa-circle-info"></i>
                    </div>
                    <div>
                        <h4 class="font-heading font-extrabold text-slate-900 text-xs uppercase tracking-wider">INFORMASI UMUM</h4>
                        <span class="text-[11px] text-slate-500 font-medium block -mt-0.5">Detail request, status, dan referensi pemasangan</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">STATUS PERMINTAAN</label>
                        @if($permintaan->status == 'Menunggu')
                            <div class="w-full px-4 h-[42px] flex items-center gap-2 bg-amber-50 border border-amber-200 text-amber-600 rounded-xl text-xs font-bold shadow-2xs">
                                <i class="fa-solid fa-clock"></i> Menunggu
                            </div>
                        @elseif($permintaan->status == 'Diproses PO')
                            <a href="{{ route('purchase_order.index') }}" class="w-full px-4 h-[42px] flex items-center gap-2 bg-blue-50 border border-blue-200 text-blue-600 rounded-xl text-xs font-bold shadow-2xs hover:bg-blue-100 transition-colors cursor-pointer" title="Lihat Purchase Order">
                                <i class="fa-solid fa-cart-arrow-down"></i> Diproses PO
                            </a>
                        @elseif($permintaan->status == 'Dikirim')
                            <a href="{{ route('transaksi_gudang.index') }}" class="w-full px-4 h-[42px] flex items-center gap-2 bg-emerald-50 border border-emerald-200 text-emerald-600 rounded-xl text-xs font-bold shadow-2xs hover:bg-emerald-100 transition-colors cursor-pointer" title="Lihat Transaksi Gudang Keluar">
                                <i class="fa-solid fa-check-circle"></i> Dikirim
                            </a>
                        @elseif($permintaan->status == 'Ditolak')
                            <div class="w-full px-4 h-[42px] flex items-center gap-2 bg-rose-50 border border-rose-200 text-rose-600 rounded-xl text-xs font-bold shadow-2xs">
                                <i class="fa-solid fa-xmark-circle"></i> Ditolak
                            </div>
                        @endif
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">TANGGAL REQUEST</label>
                        <input type="text" class="w-full px-4 h-[42px] bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 shadow-2xs outline-none cursor-default" value="{{ \Carbon\Carbon::parse($permintaan->tanggal_permintaan)->format('d F Y') }}" readonly>
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">NAMA TEKNISI</label>
                        <input type="text" class="w-full px-4 h-[42px] bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 shadow-2xs outline-none cursor-default" value="{{ $permintaan->nama_teknisi }}" readonly>
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">REFERENSI PEMASANGAN</label>
                        <input type="text" class="w-full px-4 h-[42px] bg-white border border-slate-200 rounded-xl font-mono text-xs font-bold text-slate-800 shadow-2xs outline-none cursor-default" value="{{ $permintaan->referensi_pemasangan_id ?? '-' }}" readonly>
                    </div>
                </div>
            </div>

            <!-- Section 2: Wilayah & Gudang -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pb-6 border-b border-slate-100">
                <!-- Card 1: Wilayah -->
                <div class="space-y-4 bg-slate-50/60 rounded-2xl p-6 border border-slate-200/80 shadow-2xs">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200/60">
                        <div class="w-8 h-8 rounded-lg bg-emerald-100/80 text-emerald-700 flex items-center justify-center text-sm font-bold shrink-0">
                            <i class="fa-solid fa-map-location-dot"></i>
                        </div>
                        <div>
                            <h4 class="font-heading font-extrabold text-slate-900 text-xs uppercase tracking-wider">WILAYAH PELAYANAN</h4>
                            <span class="text-[11px] text-slate-500 font-medium block -mt-0.5">Area penugasan teknisi</span>
                        </div>
                    </div>

                    <div class="p-4 bg-white rounded-xl border border-slate-200/80 shadow-2xs">
                        @if($permintaan->wilayah_pelayanan_id)
                            <div class="font-heading font-extrabold text-slate-900 text-sm">{{ $permintaan->wilayahPelayanan->nama_wilayah ?? '-' }}</div>
                            <div class="text-[11px] text-slate-500 font-mono mt-1">{{ $permintaan->zone_code ?? '-' }}</div>
                            <div class="mt-2 text-[10px] bg-slate-100 text-slate-500 px-2 py-1 rounded inline-block font-semibold border border-slate-200">Stok dicek dari gudang se-wilayah</div>
                        @else
                            <div class="font-heading font-bold text-slate-600 text-sm flex items-center gap-2"><i class="fa-solid fa-globe"></i> Semua gudang (tanpa wilayah)</div>
                            <div class="mt-2 text-[10px] bg-slate-100 text-slate-500 px-2 py-1 rounded inline-block font-semibold border border-slate-200">Stok dicek dari seluruh gudang aktif</div>
                        @endif
                    </div>
                </div>

                <!-- Card 2: Gudang -->
                <div class="space-y-4 bg-slate-50/60 rounded-2xl p-6 border border-slate-200/80 shadow-2xs">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-200/60">
                        <div class="w-8 h-8 rounded-lg bg-teal-100/80 text-teal-700 flex items-center justify-center text-sm font-bold shrink-0">
                            <i class="fa-solid fa-warehouse"></i>
                        </div>
                        <div>
                            <h4 class="font-heading font-extrabold text-slate-900 text-xs uppercase tracking-wider">GUDANG PENYEDIA STOK</h4>
                            <span class="text-[11px] text-slate-500 font-medium block -mt-0.5">Lokasi asal barang yang diminta</span>
                        </div>
                    </div>

                    <div class="p-4 bg-white rounded-xl border border-slate-200/80 shadow-2xs">
                        @if($permintaan->status == 'Dikirim' && $permintaan->gudang)
                            <div class="font-heading font-extrabold text-slate-900 text-sm">{{ $permintaan->gudang->nama_gudang }}</div>
                            <div class="text-[11px] text-slate-500 font-mono mt-1">{{ $permintaan->gudang->kode_gudang }}</div>
                        @elseif(isset($gudangKandidat) && $gudangKandidat)
                            @php $gk = $gudangWilayah->firstWhere('id', $gudangKandidat); @endphp
                            <div class="font-heading font-extrabold text-slate-900 text-sm">{{ $gk->nama_gudang ?? 'Gudang #' . $gudangKandidat }}</div>
                            <div class="text-[11px] text-slate-500 font-mono mt-1">{{ $gk->kode_gudang ?? '' }}</div>
                        @elseif($permintaan->wilayah_pelayanan_id && $gudangWilayah->isNotEmpty())
                            <div class="text-sm font-bold text-rose-600 flex items-center gap-2"><i class="fa-solid fa-triangle-exclamation"></i> Stok Gudang Wilayah Tidak Cukup</div>
                            <div class="text-[11px] text-slate-500 mt-1">Stok {{ $gudangWilayah->first()->nama_gudang }} tidak dapat memenuhi total pesanan.</div>
                        @elseif($permintaan->wilayah_pelayanan_id)
                            <div class="text-sm font-bold text-rose-600 flex items-center gap-2"><i class="fa-solid fa-triangle-exclamation"></i> Wilayah Belum Punya Gudang</div>
                            <div class="text-[11px] text-slate-500 mt-1">Harap tambahkan gudang ke wilayah ini atau lakukan PO.</div>
                        @else
                            <div class="text-sm font-medium text-slate-400">-</div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Table Section: Items Detail -->
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-5 bg-emerald-600 rounded-full"></div>
                        <h3 class="font-heading font-extrabold text-slate-900 text-sm uppercase tracking-wider">Rincian Daftar Barang Diminta</h3>
                    </div>
                </div>

                <div class="border border-slate-200/80 rounded-2xl overflow-hidden shadow-2xs">
                    <x-table :headers="['NAMA BARANG / ITEM', 'STOK GUDANG', 'JUMLAH (QTY)', 'STATUS STOK']">
                        <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                            @foreach ($groupedDetails as $row)
                                @php
                                    $stokTersedia = $stokMap[$row['barang_id']] ?? 0;
                                    $isCukup = $stokTersedia >= $row['qty_total'];
                                @endphp
                                <tr class="hover:bg-slate-50/80 transition-colors align-top">
                                    <td class="px-5 py-4 min-w-[320px] align-top">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-500 shrink-0">
                                                <i class="fa-solid fa-box text-sm"></i>
                                            </div>
                                            <div>
                                                <p class="text-sm font-bold text-slate-800">{{ $row['barang']->nama_barang }}</p>
                                                <div class="flex items-center gap-2 mt-1">
                                                    <span class="text-[10px] font-mono text-slate-500 bg-slate-100 px-1.5 py-0.5 rounded border border-slate-200">{{ $row['barang']->kode_barang }}</span>
                                                    @if($row['baris'] > 1) 
                                                        <span class="text-[9px] font-bold text-slate-500 bg-slate-100 px-1.5 py-0.5 rounded border border-slate-200 uppercase tracking-wider">
                                                            {{ $row['baris'] }} BARIS
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-center align-top">
                                        <div class="flex flex-col items-center justify-center pt-1.5">
                                            <span class="text-sm font-black {{ $stokTersedia > 0 ? 'text-slate-800' : 'text-slate-400' }}">
                                                {{ $stokTersedia }}
                                            </span>
                                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">{{ $row['barang']->satuan ?? 'PCS' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-center align-top">
                                        <div class="flex flex-col items-center justify-center pt-1.5">
                                            <span class="text-sm font-black text-slate-800">
                                                {{ $row['qty_total'] }}
                                            </span>
                                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">{{ $row['barang']->satuan ?? 'PCS' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-center align-top">
                                        <div class="pt-1.5">
                                            @if($permintaan->status == 'Dikirim')
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase tracking-wider shadow-sm">
                                                    <i class="fa-solid fa-truck-ramp-box"></i> TERPENUHI
                                                </span>
                                            @else
                                                @if($isCukup)
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-200 uppercase tracking-wider shadow-sm">
                                                        <i class="fa-solid fa-check"></i> TERSEDIA
                                                    </span>
                                                @elseif($stokTersedia == 0)
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 uppercase tracking-wider shadow-sm">
                                                        <i class="fa-solid fa-xmark"></i> KOSONG
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 uppercase tracking-wider shadow-sm">
                                                        <i class="fa-solid fa-triangle-exclamation"></i> KURANG {{ $row['qty_total'] - $stokTersedia }}
                                                    </span>
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </x-table>
                </div>
            </div>

            <!-- Notes Section -->
            @if($permintaan->keterangan)
            <div class="pt-4 border-t border-slate-100">
                <div class="bg-slate-50/70 rounded-2xl p-5 border border-slate-200/70">
                    <div class="flex items-center gap-2 mb-3 pb-2 border-b border-slate-200/50">
                        <i class="fa-solid fa-sticky-note text-amber-500 text-sm"></i>
                        <label class="font-heading font-extrabold text-slate-900 text-xs uppercase tracking-wider">CATATAN PERMINTAAN</label>
                    </div>
                    <p class="text-sm font-medium text-slate-700 italic">{{ $permintaan->keterangan }}</p>
                </div>
            </div>
            @endif

        </div>

        <!-- Master Sheet Footer Action Bar -->
        @if(in_array($permintaan->status, ['Menunggu', 'Diproses PO']))
        <div class="px-8 py-5 bg-slate-50 border-t border-slate-200/80 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="text-xs text-slate-500 font-semibold w-full md:w-auto">
                @if(!$canSend)
                    <div class="flex items-center gap-2 text-amber-600 font-bold">
                        <i class="fa-solid fa-triangle-exclamation text-amber-500"></i> Stok gudang kurang/kosong. Sistem menyarankan Anda untuk Membuat PO.
                    </div>
                @else
                    <div class="flex items-center gap-2 text-emerald-600 font-bold">
                        <i class="fa-solid fa-check text-emerald-500"></i> Stok barang aman. Anda dapat mengkonfirmasi dan mengirimkan barang.
                    </div>
                @endif
            </div>

            <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
                <!-- Tombol 1: Tolak (Selalu Ada) -->
                <form action="{{ route('permintaan_barang.reject', $permintaan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menolak permintaan ini?');" class="w-full sm:w-auto">
                    @csrf
                    <button type="submit" class="w-full px-5 py-2.5 bg-white border border-rose-300 text-rose-600 rounded-xl font-bold text-xs hover:bg-rose-50 transition-colors shadow-2xs flex items-center justify-center gap-2 whitespace-nowrap">
                        <i class="fa-solid fa-xmark"></i> Tolak Permintaan
                    </button>
                </form>

                @php
                    $poItems = [];
                    foreach($kebutuhanMap as $bid => $qtyTotal) {
                        $stokTersedia = $stokMap[$bid] ?? 0;
                        if ($stokTersedia < $qtyTotal) {
                            $poItems[] = [
                                'barang_id' => $bid,
                                'qty' => $qtyTotal - $stokTersedia
                            ];
                        }
                    }
                    $poParam = json_encode($poItems);
                    $hasKurang = count($poItems) > 0;
                @endphp

                @php
                    $isDiprosesPO = $permintaan->status == 'Diproses PO';
                    $disablePOButton = !$hasKurang || $isDiprosesPO;
                @endphp

                <!-- Tombol 2: Buat PO (Aktif jika stok kurang & belum diproses PO) -->
                <a href="{{ !$disablePOButton ? route('purchase_order.create') . '?req_id=' . $permintaan->id . '&po_items=' . urlencode($poParam) : '#' }}" 
                   class="w-full px-6 py-2.5 {{ !$disablePOButton ? 'bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-500 hover:to-indigo-500 text-white cursor-pointer shadow-blue-600/25 transform hover:-translate-y-0.5' : 'bg-slate-100 text-slate-400 cursor-not-allowed border border-slate-200 opacity-60' }} font-bold text-xs uppercase tracking-wider rounded-xl shadow-lg transition-all text-center flex items-center justify-center gap-2 whitespace-nowrap"
                   {{ $disablePOButton ? 'onclick="return false;"' : '' }}>
                    @if($isDiprosesPO)
                        <i class="fa-solid fa-clock-rotate-left"></i> PO Sedang Diproses
                    @else
                        <i class="fa-solid fa-cart-shopping"></i> Buat PO
                    @endif
                </a>

                @php
                    $tgItems = [];
                    foreach($kebutuhanMap as $bid => $qtyTotal) {
                        $tgItems[] = [
                            'barang_id' => $bid,
                            'qty' => $qtyTotal
                        ];
                    }
                    $tgParam = json_encode($tgItems);
                @endphp
                <!-- Tombol 3: Kirim (Aktif jika stok cukup) -->
                <a href="{{ $canSend ? route('transaksi_gudang.create') . '?req_id=' . $permintaan->id . '&gudang_id=' . $gudangKandidat . '&jenis_transaksi=KELUAR&keterangan=' . urlencode($permintaan->kode_permintaan) . '&tg_items=' . urlencode($tgParam) : '#' }}" 
                   class="w-full px-6 py-2.5 {{ $canSend ? 'bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 hover:from-emerald-500 hover:to-teal-500 text-white cursor-pointer shadow-emerald-600/25 transform hover:-translate-y-0.5' : 'bg-slate-100 text-slate-400 cursor-not-allowed border border-slate-200 opacity-60' }} font-bold text-xs uppercase tracking-wider rounded-xl shadow-lg transition-all flex items-center justify-center gap-2 whitespace-nowrap"
                   {{ !$canSend ? 'onclick="return false;"' : '' }}>
                    <i class="fa-solid fa-truck-fast"></i> Kirim Barang
                </a>
            </div>
        </div>
        @endif

    </div>

</div>
@endsection
