@extends('layouts.app')

@section('title', 'Detail Inventaris Aset — ' . $aset->kode_aset)

@section('styles')
@endsection

@section('content')
<div class="space-y-6">

    <!-- Page Header Component (Standard SaaS Light Header) -->
    <x-page-header 
        title="Detail Inventaris Unit Aset" 
        subtitle="Rincian spesifikasi perangkat, status lokasi fisik, referensi pengadaan, dan riwayat mutasi aset.">
        <x-slot:actions>
            <div class="flex items-center gap-2">
                <a href="{{ route('aset.index') }}" class="px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs rounded-xl flex items-center gap-2 border border-slate-200 shadow-xs transition-all cursor-pointer">
                    <i class="fa-solid fa-arrow-left text-xs text-slate-500"></i>
                    <span>Kembali</span>
                </a>
                <a href="{{ route('aset.cetak_qr', ['ids' => $aset->id]) }}" class="btn-cetak-single-qr px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs rounded-xl flex items-center gap-2 border border-slate-200 shadow-xs transition-all cursor-pointer">
                    <i class="fa-solid fa-print text-xs text-slate-500"></i>
                    <span>Cetak Label QR</span>
                </a>
                <a href="{{ route('aset.pemasangan', ['qr_code' => $aset->qr_code]) }}" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs rounded-xl flex items-center gap-2 shadow-xs transition-all cursor-pointer">
                    <i class="fa-solid fa-right-left text-xs"></i>
                    <span>Proses Mutasi / Pasang</span>
                </a>
            </div>
        </x-slot:actions>
    </x-page-header>

    <!-- Top Summary Banner Box (Full Width) -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-4 w-full">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center text-xl font-bold shrink-0">
                    <i class="fa-solid fa-microchip"></i>
                </div>
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 bg-emerald-100 text-emerald-800 border border-emerald-200 font-mono text-xs font-extrabold rounded-md">
                            {{ $aset->kode_aset }}
                        </span>
                        <h2 class="font-heading font-extrabold text-lg text-slate-900">{{ $aset->nama_aset }}</h2>
                    </div>
                    <p class="text-xs text-slate-500 font-medium">QR Code: <span class="font-mono text-slate-700 font-bold">{{ $aset->qr_code }}</span> | Gudang: <span class="text-slate-700 font-bold">{{ $aset->gudang->nama_gudang ?? 'Utama' }}</span></p>
                </div>
            </div>

            <div class="shrink-0">
                @if($aset->status === 'tersedia')
                    <span class="px-4 py-2 bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-extrabold rounded-full inline-flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        Tersedia di Gudang
                    </span>
                @elseif($aset->status === 'terpasang')
                    <span class="px-4 py-2 bg-sky-50 text-sky-700 border border-sky-200 text-xs font-extrabold rounded-full inline-flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-sky-500"></span>
                        Terpasang di Pelanggan
                    </span>
                @else
                    <span class="px-4 py-2 bg-rose-50 text-rose-700 border border-rose-200 text-xs font-extrabold rounded-full inline-flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                        {{ strtoupper($aset->status) }}
                    </span>
                @endif
            </div>
        </div>
    </div>

    <!-- ROW 1: 2 Equal Columns (6 Cols & 6 Cols) - Perfect Symmetrical Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 w-full">

        <!-- Column 1 (6 Cols): Identitas & Asal Usul Pengadaan -->
        <div class="lg:col-span-6 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-4 flex flex-col justify-between">
            <div>
                <h3 class="font-heading font-extrabold text-xs text-slate-900 uppercase tracking-wider flex items-center gap-2 pb-3 border-b border-slate-100">
                    <i class="fa-solid fa-boxes-packing text-emerald-600"></i>
                    <span>IDENTITAS & ASAL USUL PENGADAAN</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-xs pt-3">
                    <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200/70">
                        <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">KODE ASET</span>
                        <span class="font-mono font-extrabold text-slate-900 text-sm">{{ $aset->kode_aset }}</span>
                    </div>

                    <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200/70">
                        <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">KODE QR / BARCODE</span>
                        <span class="font-mono font-bold text-emerald-700 text-sm">{{ $aset->qr_code }}</span>
                    </div>

                    <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200/70">
                        <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">NAMA MASTER BARANG</span>
                        <span class="font-bold text-slate-900">{{ $aset->barang->nama_barang ?? $aset->nama_aset }}</span>
                    </div>

                    <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200/70">
                        <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">GUDANG PENYIMPANAN</span>
                        <span class="font-bold text-slate-900">{{ $aset->gudang->nama_gudang ?? 'Gudang Utama' }}</span>
                    </div>

                    <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200/70">
                        <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">PURCHASE ORDER (PO)</span>
                        @if($aset->purchaseOrder)
                            <a href="{{ route('purchase_order.show', $aset->purchaseOrder->id) }}" class="font-mono font-bold text-sky-700 hover:underline">
                                {{ $aset->purchaseOrder->kode_po }}
                            </a>
                        @else
                            <span class="text-slate-400 font-medium">- Tidak terikat PO -</span>
                        @endif
                    </div>

                    <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200/70">
                        <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">FAKTUR PEMASOK / INVOICE</span>
                        @if($aset->fakturPemasok)
                            <a href="{{ route('faktur_pemasok.show', $aset->fakturPemasok->id) }}" class="font-mono font-bold text-sky-700 hover:underline">
                                {{ $aset->fakturPemasok->nomor_faktur }}
                            </a>
                        @else
                            <span class="text-slate-400 font-medium">- Tidak ada faktur -</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Column 2 (6 Cols): Status & Lokasi Pemasangan Lapangan -->
        <div class="lg:col-span-6 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-4 flex flex-col justify-between">
            <div>
                <h3 class="font-heading font-extrabold text-xs text-slate-900 uppercase tracking-wider flex items-center gap-2 pb-3 border-b border-slate-100">
                    <i class="fa-solid fa-location-dot text-emerald-600"></i>
                    <span>STATUS & LOKASI PEMASANGAN LAPANGAN</span>
                </h3>

                @if($aset->status === 'terpasang')
                    <div class="space-y-3.5 pt-3">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                            <div class="p-3 bg-sky-50/70 rounded-xl border border-sky-200/80">
                                <span class="block text-[10px] font-bold text-sky-600 uppercase tracking-wider mb-0.5">PELANGGAN</span>
                                <span class="font-extrabold text-slate-900 text-xs">{{ $aset->nama_pelanggan }}</span>
                            </div>

                            <div class="p-3 bg-sky-50/70 rounded-xl border border-sky-200/80">
                                <span class="block text-[10px] font-bold text-sky-600 uppercase tracking-wider mb-0.5">TELEPON / WA</span>
                                <span class="font-bold text-slate-900 text-xs">{{ $aset->telepon_pelanggan ?: '-' }}</span>
                            </div>

                            <div class="sm:col-span-2 p-3 bg-sky-50/70 rounded-xl border border-sky-200/80">
                                <span class="block text-[10px] font-bold text-sky-600 uppercase tracking-wider mb-0.5">ALAMAT TERPASANG</span>
                                <span class="font-semibold text-slate-900 text-xs">{{ $aset->alamat_pemasangan }}</span>
                            </div>
                        </div>

                        <!-- Google Satelit View -->
                        @if($aset->latitude && $aset->longitude)
                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider flex items-center gap-1.5">
                                        <i class="fa-solid fa-map-location-dot text-emerald-600"></i>
                                        <span>VISUALISASI LOKASI (PETA LOKASI)</span>
                                    </span>
                                    <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200/80 font-bold text-[10px] rounded-lg flex items-center gap-1.5 shadow-2xs">
                                        <i class="fa-solid fa-map-location-dot text-emerald-600"></i> Peta Lokasi
                                    </span>
                                </div>

                                <!-- Container Peta Satelit Embed -->
                                <div id="containerStreetView360" class="space-y-2">
                                    <div class="rounded-xl overflow-hidden border border-slate-200 shadow-xs bg-slate-900 relative">
                                        <iframe id="iframeStreetView360" src="https://maps.google.com/maps?q={{ $aset->latitude }},{{ $aset->longitude }}&hl=id&z=18&t=k&output=embed" width="100%" height="320" frameborder="0" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                                    </div>
                                    <div class="p-2 bg-emerald-50 border border-emerald-200/80 rounded-lg flex items-center gap-2 text-[11px] text-emerald-800 font-semibold">
                                        <i class="fa-solid fa-circle-info text-emerald-600 text-xs"></i>
                                        <span>Visualisasi peta lokasi interaktif Google Maps di lokasi terpasang (dapat digeser dan di-zoom langsung di website).</span>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="py-12 px-4 text-center bg-slate-50/80 rounded-xl border border-slate-200/70 space-y-2 mt-3">
                        <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto text-lg">
                            <i class="fa-solid fa-warehouse"></i>
                        </div>
                        <p class="text-xs text-slate-700 font-bold">Aset Saat Ini Berada di Gudang (Belum Terpasang)</p>
                        <p class="text-[11px] text-slate-400 max-w-sm mx-auto">Gunakan menu Pemasangan Aset untuk mencatat posisi lokasi pelanggan baru jika unit siap dipasang di lapangan.</p>
                    </div>
                @endif
            </div>
        </div>

    </div>

    <!-- ROW 2: Full Width Timeline Audit Trail (100% Width) - Symmetrical & Clean -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-4 w-full">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
            <h3 class="font-heading font-extrabold text-xs text-slate-900 uppercase tracking-wider flex items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left text-emerald-600"></i>
                <span>RIWAYAT MUTASI & AUDIT TRAIL</span>
            </h3>
            <span class="text-[11px] text-slate-400 font-medium">Total {{ $aset->riwayat->count() }} aktivitas tercatat</span>
        </div>

        <div class="space-y-3 max-h-[380px] overflow-y-auto pr-1">
            @forelse($aset->riwayat as $log)
                <div class="p-4 bg-slate-50/80 rounded-xl border border-slate-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 bg-emerald-100 text-emerald-800 border border-emerald-200 font-mono text-[10px] font-extrabold rounded-md uppercase">
                                {{ $log->aksi }}
                            </span>
                            <span class="text-xs font-bold text-slate-800">{{ $log->keterangan }}</span>
                        </div>
                        <p class="text-[11px] text-slate-500 font-medium">
                            Petugas: <strong class="text-slate-700">{{ $log->user->name ?? 'Admin System' }}</strong>
                        </p>
                    </div>
                    <div class="text-[11px] text-slate-400 font-semibold shrink-0">
                        {{ $log->created_at ? $log->created_at->format('d M Y, H:i') : '-' }}
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-xs text-slate-400 font-medium">
                    Belum ada catatan riwayat mutasi untuk aset ini.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Modal In-App QR Label Studio -->
    <div id="modalQrStudio" class="fixed inset-0 z-50 bg-slate-950/80 backdrop-blur-md flex items-center justify-center p-2 sm:p-4 hidden">
        <div class="bg-slate-900 rounded-2xl border border-slate-800 shadow-2xl w-full max-w-6xl h-[92vh] flex flex-col overflow-hidden relative">
            <div class="p-3 bg-slate-900 border-b border-slate-800 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 flex items-center justify-center text-sm font-bold">
                        <i class="fa-solid fa-qrcode"></i>
                    </div>
                    <div>
                        <span class="font-heading font-extrabold text-sm text-white block leading-none">Stoknesia QR Label Studio</span>
                        <span class="text-[11px] text-slate-400 font-medium mt-0.5 block">Cetak stiker barcode & QR Code langsung tanpa pindah tab.</span>
                    </div>
                </div>
                <button type="button" id="btnCloseQrStudioModal" class="w-8 h-8 rounded-lg bg-slate-800 hover:bg-rose-500/20 text-slate-400 hover:text-rose-400 font-bold text-xs flex items-center justify-center cursor-pointer transition-all">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
            <div class="flex-1 bg-slate-950 overflow-hidden">
                <iframe id="iframeQrStudioModal" src="" width="100%" height="100%" frameborder="0" style="border:0;" allowfullscreen></iframe>
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
$(document.body).ready(function() {
    window.openQrStudioModal = function(url) {
        $('#iframeQrStudioModal').attr('src', url);
        $('#modalQrStudio').removeClass('hidden');
    };

    $('#btnCloseQrStudioModal').on('click', function() {
        $('#modalQrStudio').addClass('hidden');
        $('#iframeQrStudioModal').attr('src', '');
    });

    window.addEventListener('message', function(event) {
        if (event.data === 'closeQrModal') {
            $('#modalQrStudio').addClass('hidden');
            $('#iframeQrStudioModal').attr('src', '');
        }
    });

    $(document).on('click', '.btn-cetak-single-qr', function(e) {
        e.preventDefault();
        let url = $(this).attr('href');
        openQrStudioModal(url);
    });
});
</script>
@endsection
