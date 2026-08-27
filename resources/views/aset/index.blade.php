@extends('layouts.app')

@section('title', 'Data & Peta Aset Lapangan — Enterprise Asset Management')

@section('styles')
<!-- Leaflet CSS for GIS Interactive Map -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #mapAset {
        height: 520px;
        width: 100%;
        border-radius: 1rem;
        z-index: 10;
    }
</style>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Page Header Component (Clean Standard Light Style matching Supplier Invoice) -->
    <x-page-header 
        title="Data & Peta Manajemen Aset" 
        subtitle="Kelola inventaris perangkat (router, tiang, AP) dan sebaran lokasi terpasang pada peta GIS.">
        <x-slot:actions>
            <a href="{{ route('aset.pemasangan') }}" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs rounded-xl flex items-center gap-2 shadow-sm transition-all cursor-pointer">
                <i class="fa-solid fa-arrow-right-arrow-left text-xs"></i>
                <span>Kelola Aset</span>
            </a>
            <button type="button" id="btnCetakSelectedQr" class="px-5 py-2.5 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs rounded-xl flex items-center gap-2 border border-slate-200 shadow-xs transition-all cursor-pointer">
                <i class="fa-solid fa-print text-xs text-slate-500"></i>
                <span id="btnCetakSelectedQrText">Cetak QR Terpilih</span>
            </button>
        </x-slot:actions>
    </x-page-header>

    <!-- Clean Balanced Metric Summary Bar (Identical to Supplier Invoice Layout) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-100">
            
            <!-- Segment 1: Total Unit Aset -->
            <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
                <div class="min-w-0 flex-1 overflow-hidden">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate h-5 leading-5 mb-0.5" title="TOTAL UNIT ASET">TOTAL UNIT ASET</span>
                    <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                        {{ number_format($totalAset) }} <span class="text-xs font-semibold text-slate-500">Unit</span>
                    </p>
                    <span class="text-[11px] text-indigo-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 shrink-0"></span> Terdaftar di sistem
                    </span>
                </div>
            </div>

            <!-- Segment 2: Tersedia (Gudang) -->
            <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                    <i class="fa-solid fa-box-archive"></i>
                </div>
                <div class="min-w-0 flex-1 overflow-hidden">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate h-5 leading-5 mb-0.5" title="TERSEDIA (GUDANG)">TERSEDIA (GUDANG)</span>
                    <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                        {{ number_format($totalTersedia) }} <span class="text-xs font-semibold text-slate-500">Unit</span>
                    </p>
                    <span class="text-[11px] text-emerald-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span> Siap dipasang
                    </span>
                </div>
            </div>

            <!-- Segment 3: Terpasang (Pelanggan) -->
            <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-700 border border-sky-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                    <i class="fa-solid fa-tower-cell"></i>
                </div>
                <div class="min-w-0 flex-1 overflow-hidden">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate h-5 leading-5 mb-0.5" title="TERPASANG (PELANGGAN)">TERPASANG (PELANGGAN)</span>
                    <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                        {{ number_format($totalTerpasang) }} <span class="text-xs font-semibold text-slate-500">Unit</span>
                    </p>
                    <span class="text-[11px] text-sky-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-sky-500 shrink-0"></span> Aktif di lapangan
                    </span>
                </div>
            </div>

            <!-- Segment 4: Rusak / Maintenance -->
            <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-700 border border-rose-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                </div>
                <div class="min-w-0 flex-1 overflow-hidden">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block whitespace-nowrap truncate h-5 leading-5 mb-0.5" title="RUSAK / MAINTENANCE">RUSAK / MAINTENANCE</span>
                    <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                        {{ number_format($totalRusak) }} <span class="text-xs font-semibold text-slate-500">Unit</span>
                    </p>
                    <span class="text-[11px] text-rose-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500 shrink-0"></span> Perlu penanganan
                    </span>
                </div>
            </div>

        </div>
    </div>

    <!-- Toggle View & Interactive Tabs Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col md:flex-row items-center justify-between gap-4">
        
        <!-- Light Segmented Control Tab -->
        <div class="flex items-center bg-slate-100/80 p-1 rounded-xl w-full md:w-auto border border-slate-200/60">
            <button type="button" id="btnToggleTabel" class="flex-1 md:flex-initial px-5 py-2 rounded-lg text-xs font-bold transition-all shadow-xs bg-white text-slate-900 border border-slate-200/80 cursor-pointer flex items-center justify-center gap-2">
                <i class="fa-solid fa-table-list text-xs text-emerald-600"></i>
                <span>Tampilan Tabel Data</span>
            </button>
            <button type="button" id="btnTogglePeta" class="flex-1 md:flex-initial px-5 py-2 rounded-lg text-xs font-semibold text-slate-500 hover:text-slate-900 transition-all cursor-pointer flex items-center justify-center gap-2">
                <i class="fa-solid fa-map-location-dot text-xs"></i>
                <span>Peta GIS Lapangan ({{ $mapAsets->count() }})</span>
            </button>
        </div>

        <!-- Search & Filter Form -->
        <!-- Search & Filter Form (Auto-submit) -->
        <form action="{{ route('aset.index') }}" method="GET" class="flex flex-wrap items-center gap-2.5 w-full md:w-auto">
            <input type="hidden" name="tab" id="inputActiveTab" value="{{ request('tab', 'tabel') }}">
            <select name="status" onchange="this.form.submit()" class="px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-700 focus:outline-none focus:border-emerald-500 cursor-pointer">
                <option value="">-- Semua Status --</option>
                <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia di Gudang</option>
                <option value="terpasang" {{ request('status') == 'terpasang' ? 'selected' : '' }}>Terpasang di Pelanggan</option>
                <option value="rusak" {{ request('status') == 'rusak' ? 'selected' : '' }}>Rusak / Maintenance</option>
            </select>

            <div class="relative flex-1 md:w-64">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, QR, pelanggan..." class="w-full pl-9 pr-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:outline-none focus:border-emerald-500">
            </div>
        </form>
    </div>

    <!-- TAB 1: TABEL DATA ASET -->
    <div id="containerTabel" class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-heading font-extrabold text-sm text-slate-900">Daftar Inventaris Unit Aset</h3>
            <span class="text-xs font-medium text-slate-500">Menampilkan {{ $asets->firstItem() ?? 0 }} - {{ $asets->lastItem() ?? 0 }} dari {{ $asets->total() }} unit</span>
        </div>

        <form id="formBatchPrint" action="{{ route('aset.cetak_qr') }}" method="GET" target="_blank">
            <x-table :headers="['<input type=\'checkbox\' id=\'checkAllAset\' class=\'rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 cursor-pointer\'>', 'KODE ASET / QR CODE', 'NAMA ASET & BARANG', 'STATUS', 'LOKASI / PELANGGAN TERPASANG', 'GUDANG ASAL', 'AKSI']">
                <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                    @forelse($asets as $aset)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <!-- Checkbox -->
                            <td class="px-5 py-4 text-center">
                                <input type="checkbox" name="ids[]" value="{{ $aset->id }}" class="check-aset-item rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 cursor-pointer">
                            </td>

                            <!-- Kode Aset & QR Code (Clean Light Badge) -->
                            <td class="px-5 py-4">
                                <div class="font-mono font-extrabold text-slate-900 text-xs">{{ $aset->kode_aset }}</div>
                                <div class="inline-flex items-center gap-1.5 text-[10px] font-mono font-bold text-emerald-800 bg-emerald-50 border border-emerald-200/80 px-2 py-0.5 rounded-md mt-1">
                                    <i class="fa-solid fa-qrcode text-[9px] text-emerald-600"></i>
                                    <span>{{ $aset->qr_code }}</span>
                                </div>
                            </td>

                            <!-- Nama Aset -->
                            <td class="px-5 py-4">
                                <div class="font-bold text-slate-900 text-xs">{{ $aset->nama_aset }}</div>
                                <div class="text-[11px] text-slate-500 font-medium mt-0.5">PO Asal: {{ $aset->purchaseOrder ? $aset->purchaseOrder->kode_po : '-' }}</div>
                            </td>

                            <!-- Status Badge -->
                            <td class="px-5 py-4">
                                <div class="flex flex-col gap-1 items-start">
                                    @if($aset->status === 'tersedia')
                                        <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200/80 text-[10px] font-bold rounded-lg inline-flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Tersedia (Gudang)
                                        </span>
                                    @elseif($aset->status === 'terpasang')
                                        <span class="px-2.5 py-1 bg-sky-50 text-sky-700 border border-sky-200/80 text-[10px] font-bold rounded-lg inline-flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                                            Terpasang (Pelanggan)
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 bg-rose-50 text-rose-700 border border-rose-200/80 text-[10px] font-bold rounded-lg inline-flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            {{ strtoupper($aset->status) }}
                                        </span>
                                    @endif

                                    @if($aset->is_qr_printed)
                                        <span class="px-2.5 py-1 bg-slate-100 text-slate-700 border border-slate-200 text-[10px] font-bold rounded-lg inline-flex items-center gap-1.5" title="Stiker QR sudah dicetak, siap untuk dikeluarkan/dipasang">
                                            <i class="fa-solid fa-check text-emerald-600 text-[10px]"></i> QR Ready
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-bold rounded-lg inline-flex items-center gap-1.5" title="Stiker QR belum dicetak, terkunci dari pengeluaran barang">
                                            <i class="fa-solid fa-lock text-amber-600 text-[10px]"></i> Belum Cetak QR
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <!-- Lokasi / Pelanggan -->
                            <td class="px-5 py-4 max-w-xs">
                                @if($aset->status === 'terpasang' && $aset->nama_pelanggan)
                                    <div class="font-bold text-slate-900 text-xs flex items-center gap-1.5">
                                        <i class="fa-solid fa-user text-slate-400 text-[10px]"></i>
                                        <span>{{ $aset->nama_pelanggan }}</span>
                                    </div>
                                    <div class="text-[11px] text-slate-500 truncate font-medium mt-0.5">
                                        <i class="fa-solid fa-location-dot text-rose-500 text-[10px]"></i>
                                        {{ $aset->alamat_pemasangan }}
                                    </div>
                                    @if($aset->latitude && $aset->longitude)
                                        <div class="text-[10px] font-mono text-emerald-700 font-bold mt-0.5">
                                            GPS: {{ number_format($aset->latitude, 5) }}, {{ number_format($aset->longitude, 5) }}
                                        </div>
                                    @endif
                                @else
                                    <span class="text-slate-400 italic text-[11px]">- Di Gudang -</span>
                                @endif
                            </td>

                            <!-- Gudang -->
                            <td class="px-5 py-4">
                                <span class="font-semibold text-slate-700 text-xs">{{ $aset->gudang ? $aset->gudang->nama_gudang : 'Gudang Utama' }}</span>
                            </td>

                            <!-- Action Buttons -->
                            <td class="px-5 py-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <!-- Detail Button -->
                                    <a href="{{ route('aset.show', $aset->id) }}" class="group inline-flex items-center h-8 px-2.5 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200/80 text-[11px] font-bold transition-all duration-200 shadow-2xs cursor-pointer whitespace-nowrap" title="Lihat Detail Lengkap Aset">
                                        <i class="fa-solid fa-eye text-xs shrink-0"></i>
                                        <span class="max-w-0 opacity-0 ms-0 group-hover:max-w-40 group-hover:opacity-100 group-hover:ms-1.5 group-focus:max-w-40 group-focus:opacity-100 group-focus:ms-1.5 transition-all duration-200 overflow-hidden whitespace-nowrap">Detail</span>
                                    </a>
                                    <!-- Print Barcode Single Button -->
                                    <a href="{{ route('aset.cetak_qr', ['ids' => $aset->id]) }}" class="btn-cetak-single-qr group inline-flex items-center h-8 px-2.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200/80 text-[11px] font-bold transition-all duration-200 shadow-2xs cursor-pointer whitespace-nowrap" title="Cetak QR Code">
                                        <i class="fa-solid fa-print text-xs shrink-0"></i>
                                        <span class="max-w-0 opacity-0 ms-0 group-hover:max-w-40 group-hover:opacity-100 group-hover:ms-1.5 group-focus:max-w-40 group-focus:opacity-100 group-focus:ms-1.5 transition-all duration-200 overflow-hidden whitespace-nowrap">Cetak</span>
                                    </a>
                                    <!-- Pemasangan / Scan Button (Hanya jika aset sudah terpasang/tidak berada di gudang) -->
                                    @if($aset->status !== 'tersedia')
                                        <a href="{{ route('aset.pemasangan', ['qr_code' => $aset->qr_code]) }}" class="group inline-flex items-center h-8 px-2.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 text-[11px] font-bold transition-all duration-200 shadow-2xs cursor-pointer whitespace-nowrap" title="Kelola Aset Lapangan">
                                            <i class="fa-solid fa-arrow-right-arrow-left text-xs shrink-0"></i>
                                            <span class="max-w-0 opacity-0 ms-0 group-hover:max-w-40 group-hover:opacity-100 group-hover:ms-1.5 group-focus:max-w-40 group-focus:opacity-100 group-focus:ms-1.5 transition-all duration-200 overflow-hidden whitespace-nowrap">Kelola Aset</span>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="max-w-xs mx-auto text-center space-y-3">
                                    <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto text-xl">
                                        <i class="fa-solid fa-boxes-stacked"></i>
                                    </div>
                                    <h4 class="font-bold text-slate-800 text-xs">Belum Ada Data Aset</h4>
                                    <p class="text-[11px] text-slate-500">Data Aset akan otomatis tercipta saat Anda menetapkan barang bertipe <strong>Aset Tetap</strong> di Master Barang.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </x-table>
        </form>

        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $asets->links() }}
        </div>
    </div>

    <!-- TAB 2: PETA GIS INTERAKTIF -->
    <div id="containerPeta" class="hidden bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="font-heading font-extrabold text-sm text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-map-location-dot text-emerald-600"></i>
                    <span>Peta GIS Sebaran Aset Lapangan</span>
                </h3>
                <p class="text-xs text-slate-500 font-medium">Monitoring titik lokasi perangkat terpasang aktif maupun status rusak di lapangan.</p>
            </div>
            <div class="flex items-center gap-2.5">
                <div class="hidden sm:flex items-center gap-2 text-[11px] font-bold">
                    <span class="inline-flex items-center gap-1 text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-600"></span> Terpasang
                    </span>
                    <span class="inline-flex items-center gap-1 text-rose-700 bg-rose-50 px-2 py-0.5 rounded-md border border-rose-200">
                        <span class="w-2 h-2 rounded-full bg-rose-600"></span> Rusak
                    </span>
                </div>
                <span class="px-3 py-1 bg-slate-100 text-slate-800 border border-slate-200 text-xs font-bold rounded-full">
                    {{ $mapAsets->count() }} Titik Terdaftar
                </span>
            </div>
        </div>

        <div id="mapAset" style="height: 450px;"></div>
    </div>

    <!-- Modal In-App Viewer Peta Lokasi Interaktif -->
    <div id="modalStreetView360" class="fixed inset-0 z-50 bg-slate-900/80 backdrop-blur-xs flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl max-w-3xl w-full overflow-hidden space-y-0">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center text-xs font-bold">
                        <i class="fa-solid fa-map-location-dot text-sm"></i>
                    </div>
                    <div>
                        <h4 id="modalStreetViewTitle" class="font-heading font-extrabold text-sm text-slate-900">Peta Lokasi Interaktif</h4>
                        <p id="modalStreetViewSub" class="text-[11px] text-slate-500 font-medium">Visualisasi lokasi fisik terpasang langsung di dalam website.</p>
                    </div>
                </div>
                <button type="button" id="btnCloseStreetViewModal" class="w-8 h-8 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs flex items-center justify-center cursor-pointer transition-all">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
            <div class="p-3 bg-slate-900">
                <iframe id="iframeModalStreetView" src="" width="100%" height="380" frameborder="0" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
            <div class="p-3 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-600">
                <span>Gunakan mouse atau geser layar untuk melihat peta lokasi.</span>
                <button type="button" onclick="$('#modalStreetView360').addClass('hidden')" class="px-4 py-1.5 bg-slate-800 text-white font-bold rounded-lg text-xs hover:bg-slate-900 transition-all cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>



</div>
@endsection

@section('scripts')
<!-- Leaflet JS for Map -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
$(document.body).ready(function() {

    // Helper to open QR Studio in-page modal
    window.openQrStudioModal = function(url) {
        $('#iframeQrStudioModal').attr('src', url);
        $('#modalQrStudio').removeClass('hidden');
    };

    $('#btnCloseQrStudioModal').on('click', function() {
        $('#modalQrStudio').addClass('hidden');
        $('#iframeQrStudioModal').attr('src', '');
        window.location.reload();
    });

    // Close on iframe postMessage
    window.addEventListener('message', function(event) {
        if (event.data === 'closeQrModal') {
            $('#modalQrStudio').addClass('hidden');
            $('#iframeQrStudioModal').attr('src', '');
            window.location.reload();
        }
    });

    function updateSelectedQrCount() {
        let count = $('.check-aset-item:checked').length;
        if (count > 0) {
            $('#btnCetakSelectedQrText').html('Cetak QR Terpilih <span class="bg-emerald-600 text-white text-[10px] px-2 py-0.5 rounded-full ml-1 font-bold">' + count + '</span>');
            $('#btnCetakSelectedQr').addClass('border-emerald-300 bg-emerald-50/50 text-emerald-800').removeClass('text-slate-700 bg-white');
        } else {
            $('#btnCetakSelectedQrText').html('Cetak QR Terpilih');
            $('#btnCetakSelectedQr').removeClass('border-emerald-300 bg-emerald-50/50 text-emerald-800').addClass('text-slate-700 bg-white');
        }
    }

    // Check all checkbox handler
    $('#checkAllAset').on('change', function() {
        $('.check-aset-item').prop('checked', $(this).prop('checked'));
        updateSelectedQrCount();
    });

    $(document).on('change', '.check-aset-item', function() {
        let totalItems = $('.check-aset-item').length;
        let checkedItems = $('.check-aset-item:checked').length;
        $('#checkAllAset').prop('checked', totalItems > 0 && totalItems === checkedItems);
        updateSelectedQrCount();
    });

    // Header Batch Print Button Handler
    $('#btnCetakSelectedQr').on('click', function(e) {
        e.preventDefault();
        let selectedIds = [];
        $('.check-aset-item:checked').each(function() {
            selectedIds.push($(this).val());
        });

        if (selectedIds.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian',
                text: 'Silakan centang minimal satu aset terlebih dahulu pada tabel.',
                width: '310px',
                confirmButtonColor: '#059669',
                confirmButtonText: 'Mengerti',
                customClass: {
                    popup: 'rounded-2xl p-3',
                    title: 'text-sm font-bold text-slate-800',
                    htmlContainer: 'text-xs text-slate-600',
                    confirmButton: 'rounded-lg text-xs font-bold px-4 py-1.5'
                }
            });
            return;
        }

        let baseUrl = "{{ route('aset.cetak_qr') }}";
        let finalUrl = baseUrl + "?ids=" + selectedIds.join(',');
        openQrStudioModal(finalUrl);
    });

    // Single Row Print Button Handler
    $(document).on('click', '.btn-cetak-single-qr', function(e) {
        e.preventDefault();
        let url = $(this).attr('href');
        openQrStudioModal(url);
    });

    // Leaflet Map Initialization
    let mapInitialized = false;
    let map = null;

    function initLeafletMap() {
        if (mapInitialized) {
            setTimeout(function() { map.invalidateSize(); }, 200);
            return;
        }

        let mapAsetsData = @json($mapAsets);
        
        // Default center coordinate (Indonesia/Jakarta or first asset position)
        let defaultLat = -6.200000;
        let defaultLng = 106.816666;

        if (mapAsetsData.length > 0 && mapAsetsData[0].latitude) {
            defaultLat = parseFloat(mapAsetsData[0].latitude);
            defaultLng = parseFloat(mapAsetsData[0].longitude);
        }

        let tilePetaJalan = L.tileLayer('https://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
            attribution: '&copy; Google Maps Indonesia'
        });

        let tilePetaSatelit = L.tileLayer('https://{s}.google.com/vt/lyrs=s,h&x={x}&y={y}&z={z}', {
            maxZoom: 20,
            subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
            attribution: '&copy; Google Maps Indonesia (Satelit)'
        });

        let currentMapMode = 'satelit';

        map = L.map('mapAset', {
            center: [defaultLat, defaultLng],
            zoom: 12,
            layers: [tilePetaSatelit]
        });

        // Custom Bottom-Left Toggle Control (Identical to Pemasangan & Penarikan)
        let MapToggleControl = L.Control.extend({
            options: { position: 'bottomleft' },
            onAdd: function(mapInstance) {
                let container = L.DomUtil.create('div', 'custom-map-toggle');
                container.style.width = '40px';
                container.style.height = '40px';
                container.style.borderRadius = '8px';
                container.style.border = '2px solid #ffffff';
                container.style.boxShadow = '0 2px 8px rgba(0, 0, 0, 0.3)';
                container.style.cursor = 'pointer';
                container.style.backgroundImage = 'url("https://mt1.google.com/vt/lyrs=m&x=1&y=1&z=1")';
                container.style.backgroundSize = 'cover';
                container.style.backgroundPosition = 'center';
                container.style.transition = 'all 0.2s ease';
                container.title = "Ganti Mode Peta (Satelit / Peta Jalan)";

                container.innerHTML = ``;

                L.DomEvent.disableClickPropagation(container);
                L.DomEvent.on(container, 'click', function() {
                    if (currentMapMode === 'satelit') {
                        currentMapMode = 'jalan';
                        mapInstance.removeLayer(tilePetaSatelit);
                        mapInstance.addLayer(tilePetaJalan);
                        container.style.backgroundImage = 'url("https://mt1.google.com/vt/lyrs=s&x=1&y=1&z=1")';
                    } else {
                        currentMapMode = 'satelit';
                        mapInstance.removeLayer(tilePetaJalan);
                        mapInstance.addLayer(tilePetaSatelit);
                        container.style.backgroundImage = 'url("https://mt1.google.com/vt/lyrs=m&x=1&y=1&z=1")';
                    }
                });

                return container;
            }
        });

        map.addControl(new MapToggleControl());

        // Add Markers with Status-based Custom Colored Pins (Terpasang = Hijau, Rusak = Merah, Maintenance = Oranye)
        let bounds = [];
        mapAsetsData.forEach(function(item) {
            if (item.latitude && item.longitude) {
                let lat = parseFloat(item.latitude);
                let lng = parseFloat(item.longitude);
                bounds.push([lat, lng]);

                let iconColor = '#059669'; // Default Green (Terpasang)
                let statusLabel = 'Terpasang';
                let statusBg = '#d1fae5';
                let statusTextColor = '#065f46';
                let iconClass = 'fa-location-dot';

                if (item.status === 'rusak') {
                    iconColor = '#dc2626'; // Red
                    statusLabel = 'Rusak';
                    statusBg = '#fee2e2';
                    statusTextColor = '#991b1b';
                    iconClass = 'fa-triangle-exclamation';
                } else if (item.status === 'maintenance') {
                    iconColor = '#d97706'; // Orange
                    statusLabel = 'Maintenance';
                    statusBg = '#fef3c7';
                    statusTextColor = '#92400e';
                    iconClass = 'fa-screwdriver-wrench';
                } else if (item.status === 'tersedia') {
                    iconColor = '#2563eb'; // Blue
                    statusLabel = 'Tersedia (Gudang)';
                    statusBg = '#dbeafe';
                    statusTextColor = '#1e40af';
                    iconClass = 'fa-box';
                }

                let customPinIcon = L.divIcon({
                    className: 'custom-map-pin',
                    html: `<div style="background-color: ${iconColor}; width: 30px; height: 30px; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); display: flex; align-items: center; justify-content: center; border: 2.5px solid #ffffff; box-shadow: 0 4px 12px rgba(0,0,0,0.35); color: #ffffff;"><i class="fa-solid ${iconClass}" style="transform: rotate(45deg); font-size: 13px;"></i></div>`,
                    iconSize: [30, 30],
                    iconAnchor: [15, 30],
                    popupAnchor: [0, -30]
                });

                let popupContent = `
                    <div style="font-family: Plus Jakarta Sans, sans-serif; padding: 4px; min-width: 190px;">
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 4px;">
                            <span style="font-size: 10px; font-weight: 800; color: #64748b; text-transform: uppercase;">${item.kode_aset}</span>
                            <span style="background-color: ${statusBg}; color: ${statusTextColor}; padding: 2px 6px; border-radius: 4px; font-size: 9px; font-weight: 800; text-transform: uppercase;">${statusLabel}</span>
                        </div>
                        <h4 style="margin: 2px 0; font-size: 13px; font-weight: 800; color: #0f172a;">${item.nama_aset}</h4>
                        <p style="margin: 4px 0 0 0; font-size: 11px; color: #475569;"><strong>Pelanggan:</strong> ${item.nama_pelanggan || '-'}</p>
                        <p style="margin: 2px 0 2px 0; font-size: 11px; color: #475569;"><strong>Alamat:</strong> ${item.alamat_pemasangan || '-'}</p>
                        <div style="margin-top: 8px; border-top: 1px solid #e2e8f0; padding-top: 6px;">
                            <a href="https://www.google.com/maps/dir/?api=1&destination=${lat},${lng}" target="_blank" style="display: block; width: 100%; text-align: center; background-color: #0f172a; color: #ffffff; padding: 6px 8px; border-radius: 6px; font-size: 10px; font-weight: 700; border: none; cursor: pointer; text-decoration: none;">
                                <i class="fa-solid fa-map-location-dot" style="margin-right: 4px;"></i> Peta Lokasi Interaktif
                            </a>
                        </div>
                    </div>
                `;

                L.marker([lat, lng], { icon: customPinIcon }).addTo(map).bindPopup(popupContent);
            }
        });

        if (bounds.length > 0) {
            map.fitBounds(bounds, { padding: [50, 50] });
        }

        mapInitialized = true;
    }

    // Tab Toggle logic
    $('#btnToggleTabel').on('click', function() {
        $('#containerTabel').removeClass('hidden');
        $('#containerPeta').addClass('hidden');
        $(this).removeClass('text-slate-500 bg-transparent').addClass('bg-white text-slate-900 border border-slate-200 shadow-xs');
        $('#btnTogglePeta').removeClass('bg-white text-slate-900 border border-slate-200 shadow-xs').addClass('text-slate-500');
        $('#inputActiveTab').val('tabel');
    });

    $('#btnTogglePeta').on('click', function() {
        $('#containerPeta').removeClass('hidden');
        $('#containerTabel').addClass('hidden');
        $(this).removeClass('text-slate-500 bg-transparent').addClass('bg-white text-slate-900 border border-slate-200 shadow-xs');
        $('#btnToggleTabel').removeClass('bg-white text-slate-900 border border-slate-200 shadow-xs').addClass('text-slate-500');
        $('#inputActiveTab').val('peta');

        // Init Leaflet map if not initialized yet
        initLeafletMap();
    });

    // Auto switch to Peta tab if tab parameter is 'peta'
    if ("{{ request('tab') }}" === 'peta') {
        $('#btnTogglePeta').trigger('click');
    }

    window.bukaModalStreetView = function(lat, lng, kode, pelanggan) {
        let routeUrl = `https://www.google.com/maps/dir/?api=1&destination=${lat},${lng}`;
        window.open(routeUrl, '_blank');
    };

    $('#btnCloseStreetViewModal').on('click', function() {
        $('#modalStreetView360').addClass('hidden');
        $('#iframeModalStreetView').attr('src', '');
    });

});
</script>
@endsection
