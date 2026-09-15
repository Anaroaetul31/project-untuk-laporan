@extends('layouts.app')

@section('title', 'Penggunaan Aset — System Management')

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
        title="Kelola Aset Lapangan" 
        subtitle="Rincian deskripsi barang, kode unit aset, serta pengelolaan lokasi pemasangan atau penarikan ke gudang.">
        <x-slot:actions>
            <a href="{{ route('aset.index') }}" class="px-5 py-2.5 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs rounded-xl flex items-center gap-2 border border-slate-200 shadow-xs transition-all cursor-pointer">
                <i class="fa-solid fa-arrow-left text-xs text-slate-500"></i>
                <span>Kembali ke Data Aset</span>
            </a>
        </x-slot:actions>
    </x-page-header>

    <!-- Main Container: Full Width Stack Layout (100% Width) -->
    <div class="space-y-6 w-full">
            
        <!-- Detail Aset Terpilih & Dynamic Form (Full Width) -->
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
                            @elseif($selectedAset->status === 'hold')
                                <span class="px-3 py-1.5 bg-amber-50 text-amber-800 border border-amber-300 text-xs font-bold rounded-full inline-flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                    Hold (Menunggu Update)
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

                <!-- DYNAMIC VIEW 1: Jika Status 'Tersedia' ➔ Informasi Aset di Gudang (Pemasangan dilakukan via Transaksi Gudang) -->
                @if($selectedAset->status === 'tersedia')
                    <div class="p-5 bg-slate-50 border border-slate-200/80 rounded-2xl space-y-4">
                        <div class="flex items-center justify-between border-b border-slate-200/60 pb-3">
                            <span class="text-xs font-bold text-slate-900 uppercase tracking-wider">STATUS ASET: TERSEDIA DI GUDANG</span>
                            <span class="px-2.5 py-1 bg-emerald-100 text-emerald-800 text-[10px] font-bold rounded-md">Stok Siap Pakai</span>
                        </div>
                        <p class="text-xs text-slate-600 font-medium leading-relaxed">
                            Aset <strong>{{ $selectedAset->kode_aset }} ({{ $selectedAset->nama_aset }})</strong> saat ini berada di gudang <strong>{{ $selectedAset->gudang->nama_gudang ?? 'Utama' }}</strong>.
                            Sesuai alur sistem, pengeluaran dan pencatatan lokasi pemasangan aset ke pelanggan dilakukan melalui menu <strong>Transaksi Gudang ➔ Barang Keluar</strong>.
                        </p>
                        <div class="pt-2 flex items-center gap-3">
                            <a href="{{ route('transaksi_gudang.index') }}" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-xs transition-all inline-block">
                                Buka Transaksi Gudang (Barang Keluar)
                            </a>
                        </div>
                    </div>
                @endif

                <!-- DYNAMIC FORM: Jika Status 'hold' ➔ Form Pemasangan Aset Hold -->
                @if($selectedAset->status === 'hold')
                    <div class="space-y-4 w-full">
                        <div class="p-4 bg-gradient-to-r from-amber-500/10 via-amber-50 to-orange-50/70 border border-amber-200/90 rounded-2xl flex items-center justify-between gap-3 shadow-2xs">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-amber-500 text-white flex items-center justify-center text-sm shrink-0">
                                    <i class="fa-solid fa-clock-rotate-left"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-xs text-amber-950">Status Aset: Penahanan Sementara (Hold)</h4>
                                    <p class="text-[11px] text-amber-800">Unit telah dikeluarkan dari gudang. Silakan lengkapi data pelanggan dan alamat untuk menyelesaikan pemasangan.</p>
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('aset.update_pemasangan_hold', $selectedAset->id) }}" method="POST" class="space-y-4 bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Pelanggan / Site <span class="text-rose-500">*</span></label>
                                    <input type="text" name="nama_pelanggan" required placeholder="Contoh: Bpk. Ahmad / PT Maju" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-amber-500 shadow-2xs">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Kontak / No. Telepon</label>
                                    <input type="text" name="telepon_pelanggan" placeholder="08123xxxxxxx" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-amber-500 shadow-2xs">
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Alamat Lengkap Pemasangan Lapangan <span class="text-rose-500">*</span></label>
                                <textarea name="alamat_pemasangan" required rows="2" placeholder="Tuliskan alamat lengkap lokasi rumah/bangunan..." class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:outline-none focus:border-amber-500 shadow-2xs"></textarea>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5">Catatan Khusus (Opsional)</label>
                                <input type="text" name="catatan" placeholder="Catatan kondisi/perangkat..." class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:outline-none focus:border-amber-500 shadow-2xs">
                            </div>

                            <button type="submit" class="w-full py-3 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-extrabold text-xs rounded-xl shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer active:scale-98">
                                <i class="fa-solid fa-circle-check"></i>
                                <span>Simpan & Pasang Aset Sekarang</span>
                            </button>
                        </form>
                    </div>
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

                        <div class="space-y-3 pt-2">
                            <!-- Form Penarikan / Pengembalian Kembali ke Gudang -->
                            <form action="{{ route('aset.kembalikan', $selectedAset->id) }}" method="POST" class="bg-slate-50 p-4 rounded-xl border border-slate-200/80 space-y-3" onsubmit="return confirm('Apakah Anda yakin ingin menarik barang dari pelanggan kembali ke gudang?')">
                                @csrf
                                <div>
                                    <label class="block text-[10px] font-extrabold text-slate-700 uppercase tracking-wider mb-1">Catatan / Alasan Pengembalian (Opsional)</label>
                                    <input type="text" name="catatan" placeholder="Contoh: Pelanggan selesai sewa / ganti perangkat" class="w-full px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:outline-none focus:border-sky-500 shadow-2xs">
                                </div>
                                <button type="submit" class="w-full py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-xs rounded-xl transition-all shadow-xs flex items-center justify-center gap-2 cursor-pointer">
                                    <i class="fa-solid fa-arrow-rotate-left"></i>
                                    <span>Kembalikan ke Gudang & Catat di Riwayat</span>
                                </button>
                            </form>

                            <!-- Tombol Tandai Rusak -->
                            <form action="{{ route('aset.tandai_rusak', $selectedAset->id) }}" method="POST" data-confirm-title="Konfirmasi Status Rusak" data-confirm-ok="Ya, Tandai Rusak" data-confirm-icon="fa-triangle-exclamation" data-confirm-type="warning" onsubmit="return confirm('Tandai aset ini sebagai barang rusak?')">
                                @csrf
                                <input type="hidden" name="status" value="rusak">
                                <button type="submit" class="w-full py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-xs rounded-xl transition-all shadow-xs flex items-center justify-center gap-2 cursor-pointer">
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                    <span>Tandai Rusak / Retur Rusak</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        @else
            <div class="bg-white p-8 rounded-2xl border border-slate-200/80 shadow-xs text-center space-y-4 w-full py-12">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl mx-auto border border-emerald-100">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
                <div class="space-y-1">
                    <h3 class="font-heading font-extrabold text-sm text-slate-800">Tidak Ada Aset yang Dipilih</h3>
                    <p class="text-xs text-slate-500 max-w-md mx-auto">Silakan pilih unit aset dari tabel untuk mengelola deskripsi, status, dan lokasi pemasangannya.</p>
                </div>
                <div>
                    <a href="{{ route('aset.index') }}" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl inline-flex items-center gap-2 shadow-xs transition-all">
                        <i class="fa-solid fa-arrow-left text-xs"></i>
                        <span>Pilih Aset dari Tabel</span>
                    </a>
                </div>
            </div>
        @endif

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
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Gagal Deteksi GPS',
                        text: 'Gagal mendeteksi lokasi GPS HP/Laptop: ' + error.message,
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#f59e0b',
                        customClass: {
                            popup: 'rounded-2xl',
                            title: 'text-base font-bold text-slate-800',
                            htmlContainer: 'text-xs text-slate-600 font-medium',
                            confirmButton: 'rounded-xl px-5 py-2 font-bold text-xs'
                        }
                    });
                } else if (window.showToast) {
                    window.showToast('Gagal mendeteksi lokasi GPS HP/Laptop: ' + error.message, 'warning');
                } else {
                    alert('Gagal mendeteksi lokasi GPS HP/Laptop: ' + error.message);
                }
            }, { enableHighAccuracy: true });
        } else {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Tidak Didukung',
                    text: 'Browser Anda tidak mendukung fitur Geolocation GPS.',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#f59e0b',
                    customClass: {
                        popup: 'rounded-2xl',
                        title: 'text-base font-bold text-slate-800',
                        htmlContainer: 'text-xs text-slate-600 font-medium',
                        confirmButton: 'rounded-xl px-5 py-2 font-bold text-xs'
                    }
                });
            } else if (window.showToast) {
                window.showToast('Browser Anda tidak mendukung fitur Geolocation GPS.', 'warning');
            } else {
                alert('Browser Anda tidak mendukung fitur Geolocation GPS.');
            }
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
                        } else if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Alamat Tidak Ditemukan',
                                text: 'Alamat "' + query + '" tidak ditemukan otomatis. Silakan klik titik lokasi langsung pada peta.',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#f59e0b',
                                customClass: {
                                    popup: 'rounded-2xl',
                                    title: 'text-base font-bold text-slate-800',
                                    htmlContainer: 'text-xs text-slate-600 font-medium',
                                    confirmButton: 'rounded-xl px-5 py-2 font-bold text-xs'
                                }
                            });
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
