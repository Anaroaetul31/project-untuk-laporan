@extends('layouts.app')

@section('title', 'Pemasangan & Penarikan Aset — System Management')

@section('styles')
<!-- Leaflet CSS for Map Picker -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #pickerMap {
        height: 360px;
        width: 100%;
        border-radius: 0.75rem;
        z-index: 10;
    }
</style>
@endsection

@section('content')
<div class="space-y-6">

    <!-- Page Header Component (Clean Standard Light Style) -->
    <x-page-header 
        title="Pemasangan & Penarikan Aset Lapangan" 
        subtitle="Scan QR Code perangkat untuk pencatatan pasang ke pelanggan baru atau penarikan aset kembali ke gudang.">
        <x-slot:actions>
            <a href="{{ route('aset.index') }}" class="px-5 py-2.5 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs rounded-xl flex items-center gap-2 border border-slate-200 shadow-xs transition-all cursor-pointer">
                <i class="fa-solid fa-arrow-left text-xs text-slate-500"></i>
                <span>Kembali ke Data Aset</span>
            </a>
        </x-slot:actions>
    </x-page-header>

    <!-- Main Container: Full Width Stack Layout (100% Width) -->
    <div class="space-y-6 w-full">
            
        <!-- Section 1: Scan QR Code & Search (Full Width) -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-4 w-full">
            <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center text-sm font-bold shrink-0">
                    <i class="fa-solid fa-qrcode"></i>
                </div>
                <div>
                    <h3 class="font-heading font-extrabold text-xs text-slate-900 uppercase tracking-wider">1. SCAN QR CODE ATAU CARI KODE ASET</h3>
                    <p class="text-[11px] text-slate-500 font-medium">Gunakan USB Scanner atau ketik kode QR / Kode Aset</p>
                </div>
            </div>

            <form action="{{ route('aset.pemasangan') }}" method="GET" class="flex gap-2.5">
                <div class="relative flex-1">
                    <i class="fa-solid fa-barcode absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                    <input type="text" name="qr_code" value="{{ request('qr_code') }}" placeholder="Scan atau ketik kode: e.g. QR-AST-202608-0001..." class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold font-mono text-slate-900 focus:outline-none focus:border-emerald-500 focus:bg-white transition-all" autofocus required>
                </div>
                <button type="submit" class="px-6 py-3 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl transition-all shadow-xs flex items-center gap-2 cursor-pointer shrink-0">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    <span>Cari Aset</span>
                </button>
            </form>
        </div>

        <!-- Section 2: Detail Aset Terpilih & Dynamic Form (Full Width) -->
        @if($selectedAset)
            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-6 w-full">
                
                <!-- Clean Summary Header Box (Full Width) -->
                <div class="bg-slate-50/80 p-5 rounded-2xl border border-slate-200/80 space-y-3 w-full">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 bg-emerald-100 text-emerald-800 border border-emerald-200 font-mono text-[11px] font-extrabold rounded-md">
                                    {{ $selectedAset->kode_aset }}
                                </span>
                                <h3 class="font-heading font-extrabold text-base text-slate-900">{{ $selectedAset->nama_aset }}</h3>
                            </div>
                        </div>

                        <div class="shrink-0">
                            @if($selectedAset->status === 'tersedia')
                                <span class="px-3 py-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold rounded-full inline-flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    Tersedia di Gudang
                                </span>
                            @elseif($selectedAset->status === 'terpasang')
                                <span class="px-3 py-1.5 bg-sky-50 text-sky-700 border border-sky-200 text-xs font-bold rounded-full inline-flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                                    Terpasang di Pelanggan
                                </span>
                            @else
                                <span class="px-3 py-1.5 bg-rose-50 text-rose-700 border border-rose-200 text-xs font-bold rounded-full inline-flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                    {{ strtoupper($selectedAset->status) }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Meta Info Row -->
                    <div class="pt-3 border-t border-slate-200/60 flex flex-wrap items-center gap-6 text-xs text-slate-600 font-medium">
                        <div class="flex items-center gap-1.5">
                            <i class="fa-solid fa-qrcode text-slate-400"></i>
                            <span>QR: <strong class="font-mono text-slate-800">{{ $selectedAset->qr_code }}</strong></span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <i class="fa-solid fa-warehouse text-slate-400"></i>
                            <span>Gudang: <strong class="text-slate-800">{{ $selectedAset->gudang->nama_gudang ?? 'Utama' }}</strong></span>
                        </div>
                        @if($selectedAset->purchaseOrder)
                            <div class="flex items-center gap-1.5">
                                <i class="fa-solid fa-file-invoice text-slate-400"></i>
                                <span>PO: <strong class="text-slate-800">{{ $selectedAset->purchaseOrder->kode_po }}</strong></span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- DYNAMIC FORM 1: Jika Status 'Tersedia' ➔ Form Pemasangan Baru -->
                @if($selectedAset->status === 'tersedia')
                    <form action="{{ route('aset.store_pemasangan') }}" method="POST" class="space-y-5 w-full">
                        @csrf
                        <input type="hidden" name="aset_id" value="{{ $selectedAset->id }}">

                        <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                            <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs font-bold shrink-0">
                                <i class="fa-solid fa-user-plus"></i>
                            </div>
                            <div>
                                <h4 class="font-heading font-extrabold text-xs text-slate-900 uppercase tracking-wider">2. FORM PEMASANGAN KE PELANGGAN BARU</h4>
                                <p class="text-[11px] text-slate-500 font-medium">Lengkapi data identitas pelanggan dan lokasi koordinat GPS</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">NAMA PELANGGAN <span class="text-rose-500">*</span></label>
                                <input type="text" name="nama_pelanggan" placeholder="e.g. Bapak Ahmad / PT Merdeka" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-900 focus:outline-none focus:border-emerald-500 focus:bg-white transition-all" required>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">NO. TELEPON / WA</label>
                                <input type="text" name="telepon_pelanggan" placeholder="e.g. 081234567890" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-900 focus:outline-none focus:border-emerald-500 focus:bg-white transition-all">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">ALAMAT PEMASANGAN LAPANGAN <span class="text-rose-500">*</span></label>
                            <textarea name="alamat_pemasangan" rows="2" placeholder="Tuliskan alamat lengkap lokasi rumah/bangunan tempat perangkat terpasang..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-900 focus:outline-none focus:border-emerald-500 focus:bg-white transition-all" required></textarea>
                        </div>

                        <!-- Coordinate Picker Map (Indonesian Model with Search & Auto GPS) -->
                        <div class="space-y-3 w-full">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider flex items-center gap-1.5">
                                    <i class="fa-solid fa-map-pin text-emerald-600"></i>
                                    <span>TITIK LOKASI PETA GIS INDONESIA (KOORDINAT GPS)</span>
                                </label>
                                <span class="text-[11px] text-slate-500 font-medium">Klik pada peta atau cari alamat untuk menandai titik</span>
                            </div>

                            <!-- Indonesian GPS Toolbar: Search Bar & Auto Detect GPS -->
                            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200/80 space-y-2">
                                <div class="flex flex-col sm:flex-row gap-2">
                                    <div class="relative flex-1">
                                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                                        <input type="text" id="inputCariAlamat" placeholder="Cari jalan, desa, kecamatan, atau kota di Indonesia (e.g. Cirebon, Jakarta)..." class="w-full pl-9 pr-3.5 py-2 bg-white border border-slate-200 rounded-lg text-xs font-semibold text-slate-800 focus:outline-none focus:border-emerald-500 transition-all">
                                    </div>
                                    <button type="button" id="btnCariAlamat" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs rounded-lg transition-all flex items-center justify-center gap-1.5 shrink-0 cursor-pointer">
                                        <i class="fa-solid fa-search"></i>
                                        <span>Cari Alamat</span>
                                    </button>
                                    <button type="button" id="btnGpsSaya" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-lg transition-all flex items-center justify-center gap-1.5 shrink-0 cursor-pointer shadow-2xs">
                                        <i class="fa-solid fa-location-crosshairs text-sm"></i>
                                        <span>Lokasi Saya (GPS)</span>
                                    </button>
                                </div>

                                <div class="flex items-center justify-between text-[11px] text-slate-500 pt-1 border-t border-slate-200/60">
                                    <span class="flex items-center gap-1">
                                        <i class="fa-solid fa-flag text-emerald-600 text-[10px]"></i>
                                        <span>Wilayah Fokus: <strong>Indonesia (ID)</strong></span>
                                    </span>
                                    <select id="selectKotaIndonesia" class="bg-white border border-slate-200 rounded px-2 py-0.5 text-[11px] font-bold text-slate-700 focus:outline-none">
                                        <option value="">-- Lompat ke Kota --</option>
                                        <option value="-6.200000,106.816666">Jakarta / Jabodetabek</option>
                                        <option value="-6.732000,108.552000">Cirebon / Jawa Barat</option>
                                        <option value="-6.917464,107.619123">Bandung</option>
                                        <option value="-6.966667,110.416667">Semarang</option>
                                        <option value="-7.257472,112.752088">Surabaya</option>
                                        <option value="-8.670458,115.212629">Denpasar / Bali</option>
                                        <option value="3.595196,98.672223">Medan</option>
                                        <option value="-5.147665,119.432731">Makassar</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Map Canvas Container -->
                            <div class="rounded-xl overflow-hidden border border-slate-200 shadow-xs w-full">
                                <div id="pickerMap" style="height: 280px; width: 100%;"></div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                                <div class="relative">
                                    <i class="fa-solid fa-location-dot absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                                    <input type="text" id="inputLat" name="latitude" placeholder="Latitude (GPS)" class="w-full pl-9 pr-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-xs font-mono font-bold text-slate-800" readonly>
                                </div>
                                <div class="relative">
                                    <i class="fa-solid fa-compass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                                    <input type="text" id="inputLng" name="longitude" placeholder="Longitude (GPS)" class="w-full pl-9 pr-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-xs font-mono font-bold text-slate-800" readonly>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs rounded-xl transition-all shadow-sm flex items-center justify-center gap-2 cursor-pointer mt-2">
                            <i class="fa-solid fa-check text-sm"></i>
                            <span>Simpan & Verifikasi Pemasangan Aset</span>
                        </button>
                    </form>
                @endif

                <!-- DYNAMIC FORM 2: Jika Status 'Terpasang' ➔ Form Penarikan / Pengembalian -->
                @if($selectedAset->status === 'terpasang')
                    <div class="space-y-4 w-full">
                        <div class="bg-sky-50 p-4 rounded-xl border border-sky-200/80 space-y-2">
                            <h4 class="font-bold text-xs text-sky-900 flex items-center gap-2">
                                <i class="fa-solid fa-user-check text-sky-600"></i>
                                <span>Informasi Pemasangan Pelanggan Saat Ini</span>
                            </h4>
                            <div class="text-xs text-slate-700 space-y-1">
                                <p><strong>Nama Pelanggan:</strong> {{ $selectedAset->nama_pelanggan }} ({{ $selectedAset->telepon_pelanggan ?: '-' }})</p>
                                <p><strong>Alamat:</strong> {{ $selectedAset->alamat_pemasangan }}</p>
                                <p><strong>Tgl Pasang:</strong> {{ $selectedAset->tanggal_pemasangan ? $selectedAset->tanggal_pemasangan->format('d M Y, H:i') : '-' }}</p>
                            </div>
                        </div>

                        <!-- Visualisasi Peta Lokasi Terpasang -->
                        @if($selectedAset->latitude && $selectedAset->longitude)
                            <div class="space-y-2 pt-2 border-t border-slate-100">
                                <div class="flex items-center justify-between">
                                    <span class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider flex items-center gap-1.5">
                                        <i class="fa-solid fa-map-location-dot text-emerald-600"></i>
                                        <span>VISUALISASI LOKASI TERPASANG LAPANGAN (GPS)</span>
                                    </span>
                                </div>

                                <div class="rounded-xl overflow-hidden border border-slate-200 shadow-xs bg-slate-900 relative">
                                    <iframe id="iframePenarikanMap" src="https://maps.google.com/maps?q={{ $selectedAset->latitude }},{{ $selectedAset->longitude }}&hl=id&z=18&t=k&output=embed" width="100%" height="320" frameborder="0" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                                </div>
                                <div class="p-2 bg-emerald-50 border border-emerald-200/80 rounded-lg flex items-center gap-2 text-[11px] text-emerald-800 font-semibold">
                                    <i class="fa-solid fa-circle-info text-emerald-600 text-xs"></i>
                                    <span>Visualisasi peta lokasi interaktif Google Maps di lokasi terpasang (dapat digeser dan di-zoom langsung di website).</span>
                                </div>
                            </div>
                        @endif

                        <div class="flex gap-3 pt-2">
                            <!-- Tombol Penarikan Kembali ke Gudang -->
                            <form action="{{ route('aset.kembalikan', $selectedAset->id) }}" method="POST" class="flex-1" data-confirm-title="Konfirmasi Penarikan Aset" data-confirm-ok="Ya, Tarik Aset" data-confirm-icon="fa-arrow-rotate-left" data-confirm-type="sky" onsubmit="return confirm('Apakah Anda yakin ingin menarik barang dari pelanggan kembali ke gudang?')">
                                @csrf
                                <button type="submit" class="w-full py-3 bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-xs rounded-xl transition-all shadow-xs flex items-center justify-center gap-2 cursor-pointer">
                                    <i class="fa-solid fa-arrow-rotate-left"></i>
                                    <span>Kembalikan ke Gudang</span>
                                </button>
                            </form>

                            <!-- Tombol Tandai Rusak -->
                            <form action="{{ route('aset.tandai_rusak', $selectedAset->id) }}" method="POST" class="flex-1" data-confirm-title="Konfirmasi Status Rusak" data-confirm-ok="Ya, Tandai Rusak" data-confirm-icon="fa-triangle-exclamation" data-confirm-type="warning" onsubmit="return confirm('Tandai aset ini sebagai barang rusak?')">
                                @csrf
                                <input type="hidden" name="status" value="rusak">
                                <button type="submit" class="w-full py-3 bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-xs rounded-xl transition-all shadow-xs flex items-center justify-center gap-2 cursor-pointer">
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                    <span>Tandai Rusak</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

            </div>
        @endif

        <!-- Section 3: Riwayat Transaction Logs (Full Width) -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs space-y-4 w-full">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="font-heading font-extrabold text-xs text-slate-900 uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-clock-rotate-left text-emerald-600"></i>
                    <span>RIWAYAT MUTASI ASET TERAKHIR</span>
                </h3>
            </div>

            <div class="space-y-3 max-h-[400px] overflow-y-auto pr-1">
                @forelse($riwayats as $log)
                    <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200/70 space-y-1">
                        <div class="flex items-center justify-between text-[10px]">
                            <span class="font-mono font-bold text-slate-900">{{ $log->aset->kode_aset ?? '-' }}</span>
                            <span class="text-slate-400 font-medium">{{ $log->created_at ? $log->created_at->diffForHumans() : '-' }}</span>
                        </div>
                        <p class="text-xs font-bold text-slate-800">{{ $log->keterangan }}</p>
                        <div class="flex items-center justify-between text-[10px] text-slate-500 pt-1 border-t border-slate-200/50">
                            <span>Petugas: {{ $log->user->name ?? 'Admin' }}</span>
                            <span class="uppercase font-bold text-emerald-700">{{ $log->aksi }}</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-xs text-slate-400 font-medium">
                        Belum ada riwayat mutasi aset.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
$(document).ready(function() {

    @if($selectedAset && $selectedAset->status === 'tersedia')
    // Init Leaflet Picker Map (Fokus Indonesia / Jakarta / Cirebon)
    let defaultLat = -6.200000;
    let defaultLng = 106.816666;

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

    let currentPickerMode = 'satelit';

    let pickerMap = L.map('pickerMap', {
        center: [defaultLat, defaultLng],
        zoom: 13,
        layers: [tilePetaSatelit]
    });

    // Custom Bottom-Left Toggle Control (Murni Kotak Thumbnail Preview, Tanpa Icon Ditengahnya)
    let PickerToggleControl = L.Control.extend({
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
            container.title = "Ganti Mode Peta (Satelit / Peta Jalan)";

            container.innerHTML = ``; // MURNI KOTAK SAJA, TANPA ICON ATAU TEKS DITENGAHNYA!

            L.DomEvent.disableClickPropagation(container);
            L.DomEvent.on(container, 'click', function() {
                if (currentPickerMode === 'satelit') {
                    currentPickerMode = 'jalan';
                    pickerMap.removeLayer(tilePetaSatelit);
                    pickerMap.addLayer(tilePetaJalan);
                    container.style.backgroundImage = 'url("https://mt1.google.com/vt/lyrs=s&x=1&y=1&z=1")';
                } else {
                    currentPickerMode = 'satelit';
                    pickerMap.removeLayer(tilePetaJalan);
                    pickerMap.addLayer(tilePetaSatelit);
                    container.style.backgroundImage = 'url("https://mt1.google.com/vt/lyrs=m&x=1&y=1&z=1")';
                }
            });

            return container;
        }
    });

    pickerMap.addControl(new PickerToggleControl());

    let marker = null;

    function setPinLocation(lat, lng, zoomLevel = 16, autoFillAddress = false) {
        let latFixed = parseFloat(lat).toFixed(8);
        let lngFixed = parseFloat(lng).toFixed(8);

        $('#inputLat').val(latFixed);
        $('#inputLng').val(lngFixed);

        let latLngObj = [parseFloat(lat), parseFloat(lng)];

        if (marker) {
            marker.setLatLng(latLngObj);
        } else {
            marker = L.marker(latLngObj).addTo(pickerMap);
        }

        pickerMap.setView(latLngObj, zoomLevel);

        if (autoFillAddress) {
            // Reverse Geocoding via Nominatim
            $.getJSON(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${latFixed}&lon=${lngFixed}`, function(data) {
                if (data && data.display_name) {
                    let existingAddr = $('textarea[name="alamat_pemasangan"]').val();
                    if (!existingAddr || existingAddr.trim() === '') {
                        $('textarea[name="alamat_pemasangan"]').val(data.display_name);
                    }
                }
            });
        }
    }

    pickerMap.on('click', function(e) {
        setPinLocation(e.latlng.lat, e.latlng.lng, pickerMap.getZoom(), true);
    });

    // 1. Tombol Deteksi Lokasi Saya (GPS HP / Laptop)
    $('#btnGpsSaya').on('click', function() {
        if ("geolocation" in navigator) {
            let $btn = $(this);
            $btn.html('<i class="fa-solid fa-spinner fa-spin"></i> Membaca GPS...');
            navigator.geolocation.getCurrentPosition(function(position) {
                let userLat = position.coords.latitude;
                let userLng = position.coords.longitude;
                setPinLocation(userLat, userLng, 17, true);
                $btn.html('<i class="fa-solid fa-location-crosshairs"></i> Lokasi Saya (GPS)');
                if (window.showToast) window.showToast('Lokasi GPS Anda berhasil ditemukan!', 'success');
            }, function(error) {
                $btn.html('<i class="fa-solid fa-location-crosshairs"></i> Lokasi Saya (GPS)');
                alert('Gagal mendeteksi lokasi GPS HP/Laptop: ' + error.message);
            }, { enableHighAccuracy: true });
        } else {
            alert('Browser Anda tidak mendukung fitur Geolocation GPS.');
        }
    });

    // 2. Cari Alamat di Indonesia (Smart Multi-Attempt Geocoding Search)
    function executeSearchAddress() {
        let query = $('#inputCariAlamat').val().trim();
        if (!query) {
            if (window.showToast) {
                window.showToast('Masukkan kata kunci alamat atau nama kota!', 'warning');
            } else {
                alert('Masukkan kata kunci alamat atau nama kota!');
            }
            return;
        }

        let $btn = $('#btnCariAlamat');
        $btn.html('<i class="fa-solid fa-spinner fa-spin"></i> Mencari...');

        // Attempt 1: Strict Indonesia Search
        $.getJSON(`https://nominatim.openstreetmap.org/search?format=json&countrycodes=id&q=${encodeURIComponent(query)}`, function(results) {
            if (results && results.length > 0) {
                $btn.html('<i class="fa-solid fa-search"></i> Cari Alamat');
                let first = results[0];
                setPinLocation(first.lat, first.lon, 16, false);
                $('textarea[name="alamat_pemasangan"]').val(first.display_name);
                if (window.showToast) window.showToast('Alamat ditemukan di Indonesia!', 'success');
            } else {
                // Attempt 2: Fallback appending ', Indonesia'
                let fallbackQuery = query + ', Indonesia';
                $.getJSON(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(fallbackQuery)}`, function(results2) {
                    $btn.html('<i class="fa-solid fa-search"></i> Cari Alamat');
                    if (results2 && results2.length > 0) {
                        let first = results2[0];
                        setPinLocation(first.lat, first.lon, 16, false);
                        $('textarea[name="alamat_pemasangan"]').val(first.display_name);
                        if (window.showToast) window.showToast('Alamat berhasil ditemukan!', 'success');
                    } else {
                        // User-friendly feedback without breaking flow
                        if (window.showToast) {
                            window.showToast('Alamat "' + query + '" spesifik tidak ditemukan di database peta. Silakan klik langsung titik pada peta.', 'warning');
                        } else {
                            alert('Alamat "' + query + '" tidak ditemukan otomatis. Silakan klik titik lokasi langsung pada peta.');
                        }
                    }
                }).fail(function() {
                    $btn.html('<i class="fa-solid fa-search"></i> Cari Alamat');
                    if (window.showToast) window.showToast('Silakan tentukan titik lokasi dengan mengklik langsung pada peta.', 'info');
                });
            }
        }).fail(function() {
            $btn.html('<i class="fa-solid fa-search"></i> Cari Alamat');
            if (window.showToast) {
                window.showToast('Gagal menghubungkan ke pencarian peta. Silakan klik titik lokasi langsung pada peta.', 'warning');
            }
        });
    }

    $('#btnCariAlamat').on('click', executeSearchAddress);
    $('#inputCariAlamat').on('keypress', function(e) {
        if (e.which === 13) {
            e.preventDefault();
            executeSearchAddress();
        }
    });

    // 3. Dropdown Quick Jump Kota Indonesia
    $('#selectKotaIndonesia').on('change', function() {
        let val = $(this).val();
        if (val) {
            let coords = val.split(',');
            setPinLocation(coords[0], coords[1], 14, false);
        }
    });
    @endif

});
</script>
@endsection
