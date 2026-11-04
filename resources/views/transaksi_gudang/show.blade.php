@extends('layouts.app')

@section('title', 'Detail Transaksi Gudang ' . $transaksi->kode_transaksi . ' - Stoknesia')

@section('content')
@php
    $hasAsetItems = $transaksi->detailItems->contains(function($detail) {
        return ($detail->barang->tipe_item ?? 'stok') === 'aset';
    });
@endphp
<!-- Page Header Component -->
<x-page-header 
    title="Detail Transaksi {{ $transaksi->kode_transaksi }}" 
    subtitle="Gudang: {{ $transaksi->gudang->nama_gudang ?? 'Gudang Utama' }} • Tgl: {{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->locale('id')->translatedFormat('d F Y H:i') }}">
    <x-slot:actions>
        @if($hasAsetItems)
        <a href="{{ route('transaksi_gudang.cetak_barcode', $transaksi->id) }}" class="px-4 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs rounded-xl shadow-md transition-all cursor-pointer inline-flex items-center gap-2 btn-cetak-barcode-modal">
            <i class="fa-solid fa-qrcode text-sm"></i> Cetak Stiker QR Code
        </a>
        @endif
        <a href="{{ route('transaksi_gudang.index') }}" class="px-4 py-2.5 bg-white border border-slate-300 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-all shadow-xs">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Transaksi
        </a>
    </x-slot:actions>
</x-page-header>

<!-- Header Info Card -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 mb-8">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div>
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Nomor Transaksi (WT)</span>
            <span class="px-3 py-1 bg-slate-100 text-slate-800 rounded-lg font-mono text-sm font-bold border border-slate-200 inline-block">
                {{ $transaksi->kode_transaksi }}
            </span>
        </div>

        <div>
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Lokasi Gudang</span>
            @if($transaksi->jenis_transaksi === 'PINDAH')
                <span class="font-bold text-slate-900 text-xs flex items-center gap-1.5">
                    <span><i class="fa-solid fa-warehouse text-emerald-600 me-1"></i>{{ $transaksi->gudang->nama_gudang ?? 'Gudang Asal' }}</span>
                    <i class="fa-solid fa-arrow-right text-[10px] text-sky-600"></i>
                    <span class="text-sky-700"><i class="fa-solid fa-warehouse text-sky-600 me-1"></i>{{ $transaksi->gudangTujuan->nama_gudang ?? 'Gudang Tujuan' }}</span>
                </span>
            @else
                <span class="font-bold text-slate-900 text-sm block">
                    <i class="fa-solid fa-warehouse text-emerald-600 me-1.5"></i>
                    {{ $transaksi->gudang->nama_gudang ?? 'Gudang Utama' }}
                </span>
            @endif
        </div>

        <div>
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Jenis Transaksi</span>
            @if($transaksi->jenis_transaksi === 'PINDAH')
                <span class="px-3 py-1 rounded-xl bg-sky-50 text-sky-700 border border-sky-200 font-bold text-xs inline-flex items-center gap-1">
                    <i class="fa-solid fa-right-left text-[10px]"></i> Pindah Gudang
                </span>
            @elseif($transaksi->jenis_transaksi === 'MASUK')
                <span class="px-3 py-1 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold text-xs inline-block">
                    Barang Masuk
                </span>
            @else
                <span class="px-3 py-1 rounded-xl bg-slate-100 text-slate-700 border border-slate-200 font-bold text-xs inline-block">
                    Barang Keluar
                </span>
            @endif
        </div>

        <div>
            @if($transaksi->detailItems->isEmpty())
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Status Catatan</span>
                <span class="px-3 py-1 rounded-xl font-bold text-xs border inline-flex items-center gap-1.5 bg-slate-100 text-slate-600 border-slate-200">
                    <i class="fa-solid fa-circle-info text-xs text-slate-400"></i> Riwayat Lampau (Item Terhapus)
                </span>
            @elseif($hasAsetItems)
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Status Pelabelan QR Code</span>
                @if($transaksi->jenis_transaksi === 'MASUK')
                    @php
                        $barcoded = $transaksi->barcoded_qty ?? 0;
                        $total = $transaksi->total_qty ?? $transaksi->detailItems->sum('jumlah');
                        $statusLabel = $transaksi->status_pelabelan ?: 'pending';
                        $bgLabel = $statusLabel === 'selesai' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200';
                        $displayText = $statusLabel === 'selesai' ? 'SELESAI' : 'PENDING';
                    @endphp
                    <span class="px-3 py-1 rounded-xl font-bold text-xs border inline-flex items-center gap-1.5 {{ $bgLabel }}">
                        <i class="fa-solid fa-barcode text-xs"></i> {{ $displayText }} ({{ $barcoded }}/{{ $total }} Unit)
                    </span>
                @else
                    <span class="text-xs font-semibold text-slate-400 block">-</span>
                @endif
            @else
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Status Penerimaan Stok</span>
                @php
                    // Hanya item yang benar-benar menambah stok (bukan RUSAK/HILANG).
                    $jumlahStokMasuk = $transaksi->detailItems->filter(fn($d) => ! in_array($d->kondisi_label, ['RUSAK', 'HILANG'], true))->sum('jumlah');
                @endphp
                <span class="px-3 py-1 rounded-xl font-bold text-xs border inline-flex items-center gap-1.5 bg-slate-100/90 text-slate-700 border-slate-200">
                    <i class="fa-solid fa-boxes-stacked text-xs text-emerald-600"></i> Barang Masuk (+{{ number_format($jumlahStokMasuk, 0, ',', '.') }} {{ $transaksi->detailItems->first()->barang->satuan ?? 'Unit' }} • Aset Tidak Tetap)
                </span>
            @endif
        </div>
    </div>

    @if($transaksi->keterangan)
        <div class="mt-4 pt-4 border-t border-slate-100">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Catatan Keterangan</span>
            <p class="text-xs font-semibold text-slate-700 bg-slate-50 p-3 rounded-xl border border-slate-100">
                {{ $transaksi->keterangan_tampil }}
            </p>
        </div>
    @endif
</div>

<!-- Detail Multi-Item Table Card -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
            <h3 class="font-heading font-extrabold text-slate-900 text-sm">Daftar Item Barang dalam Transaksi</h3>
        </div>
        <span class="px-3 py-1 bg-slate-100 text-slate-600 rounded-lg text-xs font-bold border border-slate-200">
            Total {{ $transaksi->detailItems->count() }} Jenis Item
        </span>
    </div>

    <x-table :headers="['NO', 'KODE BARANG', 'NAMA BARANG', 'JUMLAH MUTASI', 'SATUAN', 'KONDISI']">
        @forelse($transaksi->detailItems as $index => $item)
            <tr class="hover:bg-slate-50 transition-colors">
                <td class="px-5 py-4 font-bold text-slate-500 text-xs">{{ $index + 1 }}</td>
                <td class="px-5 py-4 whitespace-nowrap">
                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-mono text-xs font-bold border border-slate-200">
                        {{ $item->barang->kode_barang ?? '-' }}
                    </span>
                </td>
                <td class="px-5 py-4 font-bold text-slate-900">
                    {{ $item->barang->nama_barang ?? 'Item #' . $item->barang_id }}
                </td>
                <td class="px-5 py-4 whitespace-nowrap">
                    @php
                        // Rusak/hilang tidak menambah stok: tampilkan angka polos
                        // (tanpa tanda +) agar tidak menyesatkan.
                        $tanpaTambahStok = $transaksi->jenis_transaksi === 'MASUK' && in_array($item->kondisi_label, ['RUSAK', 'HILANG'], true);
                    @endphp
                    @if($tanpaTambahStok)
                        <span class="font-heading font-extrabold text-slate-500 text-sm px-3 py-1 bg-slate-50 rounded-lg border border-slate-200" title="Tidak menambah stok">
                            {{ number_format($item->jumlah, 0, ',', '.') }}
                        </span>
                    @elseif($transaksi->jenis_transaksi === 'PINDAH')
                        <span class="font-heading font-extrabold text-slate-900 text-sm px-3 py-1 bg-slate-100 rounded-lg border border-slate-200">
                            {{ number_format($item->jumlah, 0, ',', '.') }}
                        </span>
                    @else
                        <span class="font-heading font-extrabold text-slate-900 text-sm px-3 py-1 bg-slate-100 rounded-lg border border-slate-200">
                            {{ $transaksi->jenis_transaksi === 'MASUK' ? '+' : '-' }}{{ number_format($item->jumlah, 0, ',', '.') }}
                        </span>
                    @endif
                </td>
                <td class="px-5 py-4 text-xs font-semibold text-slate-600 whitespace-nowrap">
                    {{ $item->barang->satuan ?? 'Unit' }}
                </td>
                <td class="px-5 py-4 whitespace-nowrap">
                    @if($item->kondisi_label === 'BAIK')
                        <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold rounded-lg inline-flex items-center gap-1">
                            <i class="fa-solid fa-circle-check text-xs text-emerald-600"></i> Baik
                        </span>
                    @elseif($item->kondisi_label === 'RUSAK')
                        <span class="px-2.5 py-1 bg-rose-50 text-rose-700 border border-rose-200 text-[11px] font-bold rounded-lg inline-flex items-center gap-1">
                            <i class="fa-solid fa-triangle-exclamation text-xs text-rose-600"></i> Rusak
                        </span>
                    @elseif($item->kondisi_label === 'HILANG')
                        <span class="px-2.5 py-1 bg-amber-50 text-amber-700 border border-amber-200 text-[11px] font-bold rounded-lg inline-flex items-center gap-1">
                            <i class="fa-solid fa-clock text-xs text-amber-600"></i> Hilang
                        </span>
                    @else
                        <span class="text-slate-400 font-medium italic">-</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="px-5 py-10 text-center text-slate-400">
                    <div class="flex flex-col items-center justify-center space-y-2">
                        <i class="fa-solid fa-box-open text-3xl text-slate-300 mb-1"></i>
                        <p class="font-bold text-xs text-slate-600">Tidak ada rincian item barang</p>
                        <p class="text-[11px] text-slate-400">Data item barang pada catatan transaksi ini tidak ditemukan atau telah dihapus.</p>
                    </div>
                </td>
            </tr>
        @endforelse
    </x-table>
</div>

@if(isset($asets) && $asets->count() > 0)
<!-- Rincian Unit QR Code Aset Card -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
            <h3 class="font-heading font-extrabold text-slate-900 text-sm">Label QR Code Unit Aset Per-Item (Total {{ $asets->count() }} Unit)</h3>
        </div>
        <a href="{{ route('transaksi_gudang.cetak_barcode', $transaksi->id) }}" class="px-3.5 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold text-xs rounded-xl border border-emerald-200/80 transition-all inline-flex items-center gap-2 shadow-2xs btn-cetak-barcode-modal">
            <i class="fa-solid fa-qrcode text-xs"></i> Cetak Semua QR Code ({{ $asets->count() }})
        </a>
    </div>

    <x-table :headers="['NO', 'KODE ASET / QR CODE', 'NAMA BARANG', 'GUDANG', 'STATUS PELABELAN', 'AKSI CETAK PER UNIT']">
        @foreach($asets as $index => $aset)
            <tr class="hover:bg-slate-50 transition-colors">
                <td class="px-5 py-4 font-bold text-slate-500 text-xs">{{ $index + 1 }}</td>
                <td class="px-5 py-4 whitespace-nowrap">
                    <div class="font-mono font-extrabold text-slate-900 text-xs">{{ $aset->kode_aset }}</div>
                    <div class="inline-flex items-center gap-1.5 text-[10px] font-mono font-bold text-emerald-800 bg-emerald-50 border border-emerald-200/80 px-2 py-0.5 rounded-md mt-0.5">
                        <i class="fa-solid fa-qrcode text-[9px] text-emerald-600"></i>
                        <span>{{ $aset->qr_code }}</span>
                    </div>
                </td>
                <td class="px-5 py-4 font-bold text-slate-900 text-xs">
                    {{ $aset->nama_aset }}
                </td>
                <td class="px-5 py-4 text-xs font-semibold text-slate-600 whitespace-nowrap">
                    {{ $aset->gudang->nama_gudang ?? 'Gudang Utama' }}
                </td>
                <td class="px-5 py-4 whitespace-nowrap">
                    @if($aset->is_qr_printed)
                        <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold rounded-lg inline-flex items-center gap-1">
                            <i class="fa-solid fa-circle-check text-xs text-emerald-600"></i> Sudah Dicetak
                        </span>
                    @else
                        <span class="px-2.5 py-1 bg-amber-50 text-amber-700 border border-amber-200 text-[11px] font-bold rounded-lg inline-flex items-center gap-1">
                            <i class="fa-solid fa-clock text-xs text-amber-600"></i> Belum Dicetak
                        </span>
                    @endif
                </td>
                <td class="px-5 py-4 whitespace-nowrap">
                    <a href="{{ route('aset.cetak_qr', ['ids' => $aset->id]) }}" class="px-3 py-1.5 bg-slate-900 hover:bg-emerald-600 text-white font-bold text-xs rounded-xl transition-all inline-flex items-center gap-1.5 shadow-2xs btn-cetak-barcode-modal">
                        <i class="fa-solid fa-print text-xs"></i> Cetak Unit Ini
                    </a>
                </td>
            </tr>
        @endforeach
    </x-table>
</div>
@endif
@endsection
