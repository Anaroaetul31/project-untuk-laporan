@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <h2 class="text-xl font-bold text-slate-800 mb-6">Pengaturan Absensi & Lokasi</h2>

        @if(session('success'))
            <div class="mb-4 bg-emerald-50 text-emerald-800 p-4 rounded-xl border border-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('pengaturan.store') }}" method="POST">
            @csrf
            
            <div class="space-y-6">
                <!-- Nama Kantor -->
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nama Kantor / Cabang</label>
                    <input type="text" name="nama_kantor" value="{{ $pengaturan_absensi['nama_kantor'] }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/50">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Latitude -->
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Latitude Kantor</label>
                        <input type="text" id="kantor_lat" name="kantor_lat" value="{{ $pengaturan_absensi['kantor_lat'] }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/50">
                    </div>
                    <!-- Longitude -->
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Longitude Kantor</label>
                        <input type="text" id="kantor_lng" name="kantor_lng" value="{{ $pengaturan_absensi['kantor_lng'] }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/50">
                    </div>
                </div>

                <!-- Interactive Map Picker -->
                <div class="mb-8 border border-slate-200 rounded-xl overflow-hidden p-4 bg-slate-50">
                    <div class="flex items-center justify-between mb-3">
                        <label class="block text-sm font-bold text-slate-700">Atau Pilih dari Peta (Klik untuk Menandai)</label>
                        <button type="button" id="btn-get-location" class="bg-white border border-emerald-500 text-emerald-600 hover:bg-emerald-50 text-xs font-bold px-4 py-2 rounded-lg flex items-center space-x-2 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span>Deteksi Lokasi Saya Saat Ini</span>
                        </button>
                    </div>
                    <div class="mb-3 flex items-start space-x-2 text-blue-700 bg-blue-50/50 p-2.5 rounded-lg border border-blue-100">
                        <svg class="w-4 h-4 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p class="text-[11px] leading-snug">
                            <b>Tips Pencarian:</b> Karena sistem ini independen tanpa biaya API Google, jika nama usaha (contoh: "CV Akses Digital") tidak ditemukan, silakan cari berdasarkan <b>Nama Jalan, Kecamatan, atau Kota</b>. Setelah peta mendekat ke area tersebut, <b>geser pin hijau (drag & drop)</b> secara manual tepat ke atas gedung Anda!
                        </p>
                    </div>
                    <div id="map-picker" class="w-full rounded-xl border border-slate-200 z-0" style="min-height: 320px;"></div>
                </div>

                <!-- Radius -->
                <div class="mb-10">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Radius Toleransi Presensi (Meter)</label>
                    <div class="flex items-center space-x-4">
                        <div class="flex w-48 shrink-0">
                            <input type="number" name="radius_toleransi" value="{{ $pengaturan_absensi['radius_toleransi'] }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 font-bold text-lg text-center focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all">
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end pt-4">
                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-8 rounded-xl transition-colors">
                        Simpan Pengaturan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Load Leaflet JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const latInput = document.getElementById('kantor_lat');
    const lngInput = document.getElementById('kantor_lng');
    const btnGetLocation = document.getElementById('btn-get-location');
    
    // Initial map coordinates
    let startLat = parseFloat(latInput.value) || -6.200000;
    let startLng = parseFloat(lngInput.value) || 106.816666;

    const map = L.map('map-picker').setView([startLat, startLng], 15);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    let marker = L.marker([startLat, startLng], {draggable: true}).addTo(map);

    // Update inputs when marker is dragged
    marker.on('dragend', function(e) {
        const position = marker.getLatLng();
        latInput.value = position.lat.toFixed(8);
        lngInput.value = position.lng.toFixed(8);
    });

    // Update marker when inputs change manually
    [latInput, lngInput].forEach(input => {
        input.addEventListener('change', function() {
            const lat = parseFloat(latInput.value);
            const lng = parseFloat(lngInput.value);
            if (!isNaN(lat) && !isNaN(lng)) {
                const newLatLng = new L.LatLng(lat, lng);
                marker.setLatLng(newLatLng);
                map.setView(newLatLng, 15);
            }
        });
    });

    // Get current location using Geolocation API
    btnGetLocation.addEventListener('click', function() {
        if ("geolocation" in navigator) {
            btnGetLocation.innerHTML = '<svg class="animate-spin w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg><span>Mendeteksi...</span>';
            
            navigator.geolocation.getCurrentPosition(function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                
                const newLatLng = new L.LatLng(lat, lng);
                marker.setLatLng(newLatLng);
                map.setView(newLatLng, 17);
                
                latInput.value = lat.toFixed(8);
                lngInput.value = lng.toFixed(8);
                
                btnGetLocation.innerHTML = '<svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg><span>Berhasil Didapatkan</span>';
                
                setTimeout(() => {
                    btnGetLocation.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg><span>Deteksi Lokasi Saya Saat Ini</span>';
                }, 3000);
            }, function(error) {
                alert("Gagal mendapatkan lokasi. Pastikan izin lokasi di browser Anda telah diaktifkan.");
                btnGetLocation.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg><span>Deteksi Lokasi Saya Saat Ini</span>';
            });
        } else {
            alert("Browser Anda tidak mendukung Geolocation.");
        }
    });
});
</script>
@endsection
