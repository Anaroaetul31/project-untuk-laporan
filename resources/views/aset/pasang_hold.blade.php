@extends('layouts.app')

@section('title', 'Pemasangan Unit Aset — ' . $aset->kode_aset)

@section('styles')
<!-- Leaflet CSS for Interactive GIS Map -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #mapPickerPemasanganHold {
        height: 340px;
        width: 100%;
        border-radius: 0.75rem;
        z-index: 10;
    }
</style>
@endsection

@section('content')
<div class="space-y-6 max-w-5xl mx-auto">

    <!-- Page Header Component -->
    <x-page-header 
        title="Pemasangan Aset Lapangan" 
        subtitle="Lengkapi informasi identitas pelanggan, alamat tujuan, dan titik koordinat peta GIS untuk unit aset yang dikeluarkan dari gudang.">
        <x-slot:actions>
            <a href="{{ route('aset.index') }}" class="px-4 py-2.5 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs rounded-xl flex items-center gap-2 border border-slate-200 shadow-xs transition-all cursor-pointer">
                <i class="fa-solid fa-arrow-left text-xs text-slate-500"></i>
                <span>Kembali ke Data Aset</span>
            </a>
        </x-slot:actions>
    </x-page-header>

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium space-y-1">
            <div class="font-bold flex items-center gap-2 text-rose-900">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span>Terdapat kesalahan pada isian formulir:</span>
            </div>
            <ul class="list-disc list-inside space-y-0.5 text-rose-700">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('aset.update_pemasangan_hold', $aset->id) }}" method="POST" class="space-y-6">
        @csrf

        <!-- Main Card Container: Form Pemasangan (Sesuai Gaya Barang Keluar) -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
            
            <!-- Header Box (Gaya Barang Keluar Rose/Red Accent) -->
            <div class="p-5 bg-gradient-to-r from-rose-50/80 via-white to-rose-50/30 border-b border-rose-100/80 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-rose-600 text-white flex items-center justify-center text-sm shadow-xs shrink-0">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="text-sm font-extrabold text-rose-900 tracking-wide uppercase">
                                INFORMASI PEMASANGAN ASET LAPANGAN & LOKASI GIS
                            </h3>
                        </div>
                        <p class="text-[11px] text-slate-500 font-medium mt-0.5">
                            Lengkapi identitas pelanggan dan koordinat GIS lokasi pemasangan unit aset.
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-1 bg-rose-100 text-rose-700 text-[10px] font-extrabold rounded-lg border border-rose-200 shadow-2xs">
                        Terhubung Ke Peta Aset
                    </span>
                    <span class="px-2.5 py-1 bg-amber-100 text-amber-900 text-[10px] font-extrabold rounded-lg border border-amber-200 shadow-2xs">
                        Status Awal: Hold
                    </span>
                </div>
            </div>

            <div class="p-6 space-y-6">

                <!-- Unit Kode Aset Fisik Yang Dikeluarkan (Box Kuning Bening Persis Seperti di Barang Keluar) -->
                <div class="bg-gradient-to-r from-amber-500/10 via-amber-50 to-orange-50/70 border border-amber-200/90 p-4 rounded-2xl space-y-3 shadow-2xs">
                    <div class="flex items-center justify-between flex-wrap gap-2">
                        <label class="text-[11px] font-extrabold text-amber-950 uppercase tracking-wider flex items-center gap-2 mb-0">
                            <i class="fa-solid fa-boxes-stacked text-amber-600"></i> 
                            <span>UNIT KODE ASET FISIK YANG DIKELUARKAN</span>
                        </label>
                        <span class="text-[10px] font-bold text-emerald-800 bg-emerald-100/90 px-2.5 py-0.5 rounded-full border border-emerald-300 inline-flex items-center gap-1">
                            <i class="fa-solid fa-check text-[9px]"></i> 1/1 Unit Dipilih
                        </span>
                    </div>

                    <div class="bg-white/90 backdrop-blur-xs p-3.5 rounded-xl border border-amber-200/80 space-y-2">
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <span class="font-bold text-slate-600 text-[11px]">Unit Ber-barcode:</span>
                            <span class="px-2.5 py-1 bg-emerald-50 text-emerald-800 border border-emerald-300 font-mono text-xs font-extrabold rounded-lg shadow-2xs">
                                Unit 1: {{ $aset->kode_aset }}
                            </span>
                            <span class="px-2 py-0.5 bg-slate-100 text-slate-700 border border-slate-200 font-mono text-[10px] font-bold rounded-md">
                                <i class="fa-solid fa-qrcode text-[9px] text-slate-500 mr-1"></i>{{ $aset->qr_code }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-700 flex flex-wrap items-center gap-x-4 gap-y-1 pt-1 border-t border-slate-100 font-medium">
                            <div>
                                <span class="text-slate-400 text-[11px]">Barang:</span> 
                                <strong class="text-slate-900">{{ $aset->barang->nama_barang ?? $aset->nama_aset }}</strong>
                            </div>
                            <div>
                                <span class="text-slate-400 text-[11px]">Gudang Asal:</span> 
                                <strong class="text-slate-900">{{ $aset->gudang->nama_gudang ?? 'Gudang Cirebon' }}</strong>
                            </div>
                            @if($aset->serial_number)
                                <div>
                                    <span class="text-slate-400 text-[11px]">SN:</span> 
                                    <span class="font-mono text-slate-800 font-bold">{{ $aset->serial_number }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Form Isian Pelanggan & Kontak -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                            NAMA PELANGGAN / USER / SITE <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" 
                               name="nama_pelanggan" 
                               value="{{ old('nama_pelanggan', $aset->nama_pelanggan) }}" 
                               required 
                               placeholder="Contoh: Bpk. Samsudin / PT Solusi Digital / Site Tower 1" 
                               class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-200/50 transition-all shadow-2xs">
                    </div>
                    <div>
                        <label class="block text-[11px] font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                            KONTAK / TELEPON PELANGGAN
                        </label>
                        <input type="text" 
                               name="telepon_pelanggan" 
                               value="{{ old('telepon_pelanggan', $aset->telepon_pelanggan) }}" 
                               placeholder="Contoh: 081234567890" 
                               class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-200/50 transition-all shadow-2xs">
                    </div>
                </div>

                <!-- Form Alamat Pemasangan -->
                <div>
                    <label class="block text-[11px] font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                        ALAMAT PEMASANGAN LAPANGAN <span class="text-rose-500">*</span>
                    </label>
                    <textarea name="alamat_pemasangan" 
                              rows="2" 
                              required 
                              placeholder="Tuliskan alamat lengkap lokasi rumah/kantor/bangunan pemasangan unit..." 
                              class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-900 focus:outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-200/50 transition-all shadow-2xs leading-relaxed">{{ old('alamat_pemasangan', $aset->alamat_pemasangan) }}</textarea>
                </div>

                <!-- Interaktif GIS Map Picker (Gaya Peta Barang Keluar) -->
                <div>
                    <div class="flex items-center justify-between mb-2 flex-wrap gap-2">
                        <label class="block text-[11px] font-extrabold text-slate-700 uppercase tracking-wider mb-0">
                            PETA LOKASI PEMASANGAN (INTERAKTIF GIS)
                        </label>
                        <button type="button" 
                                id="btnAmbilGpsSaatIni" 
                                class="px-3.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl transition-all cursor-pointer shadow-xs flex items-center gap-1.5 active:scale-98">
                            <i class="fa-solid fa-location-crosshairs text-xs"></i>
                            <span>Ambil Lokasi GPS Saat Ini</span>
                        </button>
                    </div>

                    <div class="rounded-2xl border border-rose-200/90 overflow-hidden shadow-xs relative">
                        <div id="mapPickerPemasanganHold"></div>
                        <div class="bg-rose-50/90 px-4 py-2 border-t border-rose-200 flex flex-wrap items-center justify-between gap-2 text-xs font-semibold text-rose-900">
                            <span class="text-[11px]">Geser pin / klik lokasi pada peta untuk memilih titik koordinat.</span>
                            <span id="labelCoordinates" class="font-mono font-bold bg-white px-2.5 py-0.5 rounded-md border border-rose-200 text-rose-800 text-[11px] shadow-2xs">
                                {{ old('latitude', $aset->latitude ?: '-6.737240') }}, {{ old('longitude', $aset->longitude ?: '108.550712') }}
                            </span>
                        </div>
                    </div>

                    <!-- Inputs for Lat & Lng -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mt-3">
                        <div>
                            <label class="block text-[10px] font-semibold text-slate-500 uppercase tracking-wider mb-1">LATITUDE (GPS KOORDINAT)</label>
                            <input type="text" name="latitude" id="inputLatitude" value="{{ old('latitude', $aset->latitude ?: '-6.737240') }}" placeholder="e.g. -6.737240" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-mono font-bold text-slate-800 focus:outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-200/50 shadow-2xs transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold text-slate-500 uppercase tracking-wider mb-1">LONGITUDE (GPS KOORDINAT)</label>
                            <input type="text" name="longitude" id="inputLongitude" value="{{ old('longitude', $aset->longitude ?: '108.550712') }}" placeholder="e.g. 108.550712" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-mono font-bold text-slate-800 focus:outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-200/50 shadow-2xs transition-all">
                        </div>
                    </div>
                </div>

                <!-- Catatan Pemasangan (Opsional) -->
                <div>
                    <label class="block text-[11px] font-extrabold text-slate-700 uppercase tracking-wider mb-1.5">
                        CATATAN / KETERANGAN PEMASANGAN (OPSIONAL)
                    </label>
                    <input type="text" 
                           name="catatan" 
                           value="{{ old('catatan', $aset->catatan) }}" 
                           placeholder="Contoh: Terpasang di rak server lantai 2 / teknisi Budi" 
                           class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-200/50 transition-all shadow-2xs">
                </div>

            </div>

            <!-- Footer Action Buttons -->
            <div class="p-5 bg-slate-50/80 border-t border-slate-100 flex items-center justify-between flex-wrap gap-3">
                <a href="{{ route('aset.index') }}" class="px-5 py-2.5 bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 font-bold text-xs rounded-xl shadow-2xs transition-all cursor-pointer">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs rounded-xl shadow-xs transition-all flex items-center gap-2 cursor-pointer active:scale-98">
                    <i class="fa-solid fa-circle-check text-xs"></i>
                    <span>Simpan & Pasang Unit Aset</span>
                </button>
            </div>

        </div>

    </form>

</div>
@endsection

@section('scripts')
<!-- Leaflet JS for Map -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
$(document).ready(function() {

    let initialLat = parseFloat($('#inputLatitude').val()) || -6.737240;
    let initialLng = parseFloat($('#inputLongitude').val()) || 108.550712;

    // Tile Layers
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

    let currentMode = 'satelit';

    let map = L.map('mapPickerPemasanganHold', {
        center: [initialLat, initialLng],
        zoom: 15,
        layers: [tilePetaSatelit]
    });

    // Custom Bottom-Left Toggle Control (Satelit / Peta Jalan)
    let LayerToggleControl = L.Control.extend({
        options: { position: 'bottomleft' },
        onAdd: function(map) {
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
            container.title = "Ganti Mode Peta (Satelit / Jalan)";

            L.DomEvent.disableClickPropagation(container);
            L.DomEvent.on(container, 'click', function() {
                if (currentMode === 'satelit') {
                    currentMode = 'jalan';
                    map.removeLayer(tilePetaSatelit);
                    map.addLayer(tilePetaJalan);
                    container.style.backgroundImage = 'url("https://mt1.google.com/vt/lyrs=s&x=1&y=1&z=1")';
                } else {
                    currentMode = 'satelit';
                    map.removeLayer(tilePetaJalan);
                    map.addLayer(tilePetaSatelit);
                    container.style.backgroundImage = 'url("https://mt1.google.com/vt/lyrs=m&x=1&y=1&z=1")';
                }
            });

            return container;
        }
    });

    map.addControl(new LayerToggleControl());

    // Marker
    let marker = L.marker([initialLat, initialLng], {
        draggable: true
    }).addTo(map);

    function updateCoordinates(lat, lng, panTo = false) {
        let latFixed = parseFloat(lat).toFixed(6);
        let lngFixed = parseFloat(lng).toFixed(6);

        $('#inputLatitude').val(latFixed);
        $('#inputLongitude').val(lngFixed);
        $('#labelCoordinates').text(latFixed + ', ' + lngFixed);

        marker.setLatLng([latFixed, lngFixed]);
        if (panTo) {
            map.setView([latFixed, lngFixed], 16);
        }
    }

    marker.on('dragend', function(e) {
        let position = marker.getLatLng();
        updateCoordinates(position.lat, position.lng, false);
    });

    map.on('click', function(e) {
        updateCoordinates(e.latlng.lat, e.latlng.lng, false);
    });

    $('#inputLatitude, #inputLongitude').on('input', function() {
        let lat = parseFloat($('#inputLatitude').val());
        let lng = parseFloat($('#inputLongitude').val());
        
        if (!isNaN(lat) && !isNaN(lng)) {
            let latFixed = lat.toFixed(6);
            let lngFixed = lng.toFixed(6);
            $('#labelCoordinates').text(latFixed + ', ' + lngFixed);
            marker.setLatLng([lat, lng]);
            map.setView([lat, lng], map.getZoom());
        }
    });

    // Tombol Ambil Lokasi GPS Saat Ini
    $('#btnAmbilGpsSaatIni').on('click', function() {
        let $btn = $(this);
        if ("geolocation" in navigator) {
            $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin text-xs"></i> <span>Membaca GPS...</span>');
            navigator.geolocation.getCurrentPosition(function(position) {
                let userLat = position.coords.latitude;
                let userLng = position.coords.longitude;
                updateCoordinates(userLat, userLng, true);
                $btn.prop('disabled', false).html('<i class="fa-solid fa-location-crosshairs text-xs"></i> <span>Ambil Lokasi GPS Saat Ini</span>');
                
                // Auto fill address reverse geocoding if address is still empty
                let currentAddress = $('textarea[name="alamat_pemasangan"]').val().trim();
                if (!currentAddress) {
                    $.getJSON(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${userLat}&lon=${userLng}`, function(data) {
                        if (data && data.display_name) {
                            $('textarea[name="alamat_pemasangan"]').val(data.display_name);
                        }
                    });
                }
            }, function(error) {
                $btn.prop('disabled', false).html('<i class="fa-solid fa-location-crosshairs text-xs"></i> <span>Ambil Lokasi GPS Saat Ini</span>');
                alert('Gagal membaca lokasi GPS: ' + error.message);
            }, { enableHighAccuracy: true, timeout: 10000 });
        } else {
            alert('Browser Anda tidak mendukung deteksi lokasi Geolocation.');
        }
    });

    // Invalidate size after rendering
    setTimeout(function() {
        map.invalidateSize();
    }, 250);

});
</script>
@endsection
