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
            @can('kelola_aset')
            <a href="{{ route('aset.pemasangan') }}" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs rounded-xl flex items-center gap-2 shadow-sm transition-all cursor-pointer">
                <i class="fa-solid fa-arrow-right-arrow-left text-xs"></i>
                <span>Kelola Aset</span>
            </a>
            @endcan
        </x-slot:actions>
    </x-page-header>

    <!-- Clean Balanced Metric Summary Bar (Identical to Supplier Invoice Layout) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 divide-y sm:divide-y-0 sm:divide-x divide-slate-100">
            
            <!-- Segment 1: Total Unit Aset -->
            <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1" title="TOTAL UNIT ASET">TOTAL UNIT ASET</span>
                    <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                        {{ number_format($totalAset) }} <span class="text-xs font-semibold text-slate-500">Unit</span>
                    </p>
                    <span class="text-[11px] text-indigo-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 shrink-0"></span> Terdaftar di sistem
                    </span>
                </div>
            </div>

            <!-- Segment 2: Belum Cetak Barcode -->
            <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-700 border border-purple-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                    <i class="fa-solid fa-barcode"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1" title="BELUM CETAK QR CODE">BELUM CETAK QR CODE</span>
                    <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                        {{ number_format($totalBelumCetak ?? 0) }} <span class="text-xs font-semibold text-slate-500">Unit</span>
                    </p>
                    <span class="text-[11px] text-purple-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-purple-500 shrink-0"></span> Pending Label QR
                    </span>
                </div>
            </div>

            <!-- Segment 3: Tersedia (Belum Terpasang) -->
            <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                    <i class="fa-solid fa-box-archive"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1" title="BELUM TERPASANG (GUDANG)">BELUM TERPASANG (GUDANG)</span>
                    <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                        {{ number_format($totalTersedia) }} <span class="text-xs font-semibold text-slate-500">Unit</span>
                    </p>
                    <span class="text-[11px] text-emerald-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span> Siap dipasang
                    </span>
                </div>
            </div>

            <!-- Segment 4: Terpasang (Pelanggan) -->
            <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-700 border border-sky-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                    <i class="fa-solid fa-tower-cell"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1" title="TERPASANG (PELANGGAN)">TERPASANG (PELANGGAN)</span>
                    <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                        {{ number_format($totalTerpasang) }} <span class="text-xs font-semibold text-slate-500">Unit</span>
                    </p>
                    <span class="text-[11px] text-sky-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-sky-500 shrink-0"></span> Aktif di lapangan
                    </span>
                </div>
            </div>

            <!-- Segment 5: Rusak / Maintenance -->
            <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-700 border border-rose-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1" title="RUSAK / MAINTENANCE">RUSAK / MAINTENANCE</span>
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

    <!-- Toggle View Tabs Bar -->
    <div class="flex items-center justify-between gap-4 mb-4">
        <div class="flex items-center bg-slate-100/80 p-1 rounded-xl border border-slate-200/60 shadow-2xs">
            <button type="button" id="btnToggleTabel" class="px-5 py-2 rounded-lg text-xs font-bold transition-all shadow-xs bg-white text-slate-900 border border-slate-200/80 cursor-pointer flex items-center justify-center gap-2">
                <i class="fa-solid fa-table-list text-xs text-emerald-600"></i>
                <span>Tampilan Tabel Data</span>
            </button>
            <button type="button" id="btnTogglePeta" class="px-5 py-2 rounded-lg text-xs font-semibold text-slate-500 hover:text-slate-900 transition-all cursor-pointer flex items-center justify-center gap-2">
                <i class="fa-solid fa-map-location-dot text-xs"></i>
                <span>Peta GIS Lapangan ({{ $mapAsets->count() }})</span>
            </button>
        </div>
    </div>

    <!-- Banner Peringatan Aset Status HOLD -->
    @if(($totalHold ?? 0) > 0)
        <div class="mb-5 p-4 rounded-2xl bg-gradient-to-r from-amber-500/10 via-amber-50 to-orange-50/70 border border-amber-200/90 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 shadow-2xs">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-amber-500 text-white flex items-center justify-center text-base shadow-xs shrink-0">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <div>
                    <div class="text-xs font-extrabold text-amber-950 flex items-center gap-2">
                        <span>Terdapat {{ $totalHold }} Unit Aset Berstatus HOLD</span>
                        <span class="px-2 py-0.5 rounded-md bg-amber-200/80 text-amber-900 text-[10px] font-bold">Menunggu Pemasangan</span>
                    </div>
                    <p class="text-[11px] text-amber-800 font-medium mt-0.5">Barang telah dikeluarkan dari gudang dan siap dipasang ke pelanggan/lapangan.</p>
                </div>
            </div>
            <button type="button" onclick="filterKhususHold()" class="px-3.5 py-1.5 bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs rounded-xl shadow-xs transition-all flex items-center gap-1.5 cursor-pointer shrink-0 active:scale-98">
                <i class="fa-solid fa-filter text-[10px]"></i>
                <span>Tampilkan Aset Hold ({{ $totalHold }})</span>
            </button>
        </div>
    @endif

    <!-- Filter and Search -->
    <x-search-filter 
        :action="route('aset.index')"
        searchId="searchAsetInput"
        filterId="filterStatusAsetSelect"
        placeholder="Cari kode aset, QR, nama barang, atau pelanggan..."
        filterLabel="Filter Status"
        :options="[
            'hold' => 'Hold (Menunggu Update Pemasangan)',
            'tersedia' => 'Tersedia di Gudang',
            'terpasang' => 'Terpasang di Pelanggan',
            'rusak' => 'Rusak / Maintenance'
        ]"
    />

    <!-- TAB 1: TABEL DATA ASET -->
    <div id="containerTabel" class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-heading font-extrabold text-sm text-slate-900">Daftar Inventaris Unit Aset</h3>
        </div>

        <div class="overflow-x-auto">
            <table id="tabelAset" class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/75 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3.5 whitespace-nowrap">KODE ASET / QR CODE</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">NAMA ASET & BARANG</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">STATUS</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">LOKASI / PELANGGAN TERPASANG</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">GUDANG ASAL</th>
                        <th class="px-5 py-3.5 text-center whitespace-nowrap">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                    <!-- Populated via Server-Side DataTables -->
                </tbody>
            </table>
        </div>

        <!-- Custom Tailwind Pagination Container -->
        <div id="tabelAset_custom_pagination" class="px-6 py-4 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div id="asetTableInfo" class="text-xs font-medium text-slate-500">
                Memuat data unit aset...
            </div>
            <div id="asetTablePages" class="flex items-center gap-1.5">
                <!-- Page buttons dynamically rendered -->
            </div>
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
        if (window.history && window.history.replaceState) {
            let url = new URL(window.location);
            url.searchParams.set('tab', 'tabel');
            window.history.replaceState({}, '', url);
        }
    });

    $('#btnTogglePeta').on('click', function() {
        $('#containerPeta').removeClass('hidden');
        $('#containerTabel').addClass('hidden');
        $(this).removeClass('text-slate-500 bg-transparent').addClass('bg-white text-slate-900 border border-slate-200 shadow-xs');
        $('#btnToggleTabel').removeClass('bg-white text-slate-900 border border-slate-200 shadow-xs').addClass('text-slate-500');
        $('#inputActiveTab').val('peta');
        if (window.history && window.history.replaceState) {
            let url = new URL(window.location);
            url.searchParams.set('tab', 'peta');
            window.history.replaceState({}, '', url);
        }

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

    // Server-Side DataTables initialization
    $.fn.dataTable.ext.errMode = 'none';

    window.tableAset = $('#tabelAset').DataTable({
        processing: true,
        serverSide: true,
        dom: 't',
        ajax: {
            url: "{{ route('aset.data_json') }}",
            type: "GET",
            data: function(d) {
                d.status = $('#filterStatusAsetSelect').val();
            },
            error: function(xhr, error, code) {
                console.error("AJAX Aset error:", error, code, xhr.responseText);
            }
        },
        columns: [
            { data: 0, name: 'kode_aset', className: 'px-5 py-4 whitespace-nowrap' },
            { data: 1, name: 'nama_aset', className: 'px-5 py-4' },
            { data: 2, name: 'status', className: 'px-5 py-4 whitespace-nowrap' },
            { data: 3, name: 'nama_pelanggan', className: 'px-5 py-4 max-w-xs' },
            { data: 4, name: 'gudang_id', className: 'px-5 py-4 whitespace-nowrap' },
            { data: 5, name: 'aksi', orderable: false, searchable: false, className: 'px-5 py-4 text-center whitespace-nowrap' }
        ],
        createdRow: function(row, data, dataIndex) {
            $(row).addClass('hover:bg-slate-50/80 transition-colors');
        },
        language: {
            zeroRecords: '<div class="p-10 text-center"><div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto text-xl mb-2"><i class="fa-solid fa-boxes-stacked"></i></div><h4 class="font-bold text-slate-800 text-xs">Belum Ada Data Aset</h4><p class="text-[11px] text-slate-500 mt-1">Tidak ditemukan unit aset yang cocok dengan kata kunci atau filter pencarian.</p></div>',
            processing: '<div class="py-6 flex items-center justify-center gap-2 text-emerald-700 font-bold text-xs"><i class="fa-solid fa-circle-notch fa-spin text-base"></i> Memuat data aset...</div>'
        },
        drawCallback: function(settings) {
            const api = this.api();
            const info = api.page.info();
            
            if (info.recordsTotal === 0 || info.recordsDisplay === 0) {
                $('#asetTableInfo').text('Tidak ada data aset');
                $('#asetTablePages').empty();
                return;
            }

            const start = info.start + 1;
            const end = info.end;
            const total = info.recordsDisplay;
            $('#asetTableInfo').html(`Menampilkan <span class="font-bold text-slate-800">${start}</span> sampai <span class="font-bold text-slate-800">${end}</span> dari <span class="font-bold text-slate-800">${total}</span> unit`);

            const $pagination = $('#asetTablePages');
            $pagination.empty();

            if (info.pages <= 1) {
                return;
            }

            // Prev Button
            const $prevBtn = $(`<button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center border text-xs font-bold transition-all ${info.page > 0 ? 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50 cursor-pointer shadow-2xs' : 'bg-slate-50 border-slate-200/60 text-slate-300 cursor-not-allowed'}" ${info.page === 0 ? 'disabled' : ''}><i class="fa-solid fa-chevron-left text-[10px]"></i></button>`);
            $prevBtn.on('click', function() {
                if (info.page > 0) api.page('previous').draw('page');
            });
            $pagination.append($prevBtn);

            // Page Numbers
            let pagesToShow = [];
            if (info.pages <= 8) {
                for (let i = 0; i < info.pages; i++) {
                    pagesToShow.push(i);
                }
            } else {
                let startPage = Math.max(0, info.page - 2);
                let endPage = Math.min(info.pages - 1, info.page + 2);

                if (info.page <= 3) {
                    startPage = 0;
                    endPage = Math.min(info.pages - 1, 4);
                } else if (info.page >= info.pages - 4) {
                    startPage = Math.max(0, info.pages - 5);
                    endPage = info.pages - 1;
                }

                if (startPage > 0) {
                    pagesToShow.push(0);
                    if (startPage > 1) {
                        pagesToShow.push('...');
                    }
                }

                for (let i = startPage; i <= endPage; i++) {
                    pagesToShow.push(i);
                }

                if (endPage < info.pages - 1) {
                    if (endPage < info.pages - 2) {
                        pagesToShow.push('...');
                    }
                    pagesToShow.push(info.pages - 1);
                }
            }

            pagesToShow.forEach(item => {
                if (item === '...') {
                    $pagination.append(`<span class="w-6 text-center text-slate-400 text-xs font-bold">...</span>`);
                } else {
                    const isActive = item === info.page;
                    const $pageBtn = $(`<button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center text-xs font-bold transition-all cursor-pointer ${isActive ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 shadow-2xs'}">${item + 1}</button>`);
                    $pageBtn.on('click', function() {
                        api.page(item).draw('page');
                    });
                    $pagination.append($pageBtn);
                }
            });

            // Next Button
            const $nextBtn = $(`<button type="button" class="w-8 h-8 rounded-lg flex items-center justify-center border text-xs font-bold transition-all ${info.page < info.pages - 1 ? 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50 cursor-pointer shadow-2xs' : 'bg-slate-50 border-slate-200/60 text-slate-300 cursor-not-allowed'}" ${info.page >= info.pages - 1 ? 'disabled' : ''}><i class="fa-solid fa-chevron-right text-[10px]"></i></button>`);
            $nextBtn.on('click', function() {
                if (info.page < info.pages - 1) api.page('next').draw('page');
            });
            $pagination.append($nextBtn);
        }
    });

    // Real-time Search Handler
    let searchTimeout = null;
    $('#searchAsetInput').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            window.tableAset.search(this.value).draw();
        }, 300);
    });

    // Prevent search form submit from triggering full-page reload
    $('#searchAsetInput').closest('form').on('submit', function(e) {
        e.preventDefault();
        window.tableAset.search($('#searchAsetInput').val()).draw();
    });

    // Filter Status Handler
    $('#filterStatusAsetSelect').on('change', function() {
        window.tableAset.ajax.reload();
    });

    window.filterKhususHold = function() {
        $('#filterStatusAsetSelect').val('hold').trigger('change');
    };

});
</script>
@endsection
