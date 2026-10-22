@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Banner -->
    <div class="relative bg-[#11763e] rounded-2xl p-5 sm:p-8 overflow-hidden shadow-lg mb-6">
        <!-- Animated Decorative Squares (center area, not overlapping content) -->
        <div class="banner-sq-1 absolute top-6 left-1/2 w-12 h-12 rounded-lg border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-2 absolute top-14 left-[55%] w-7 h-7 rounded-md border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-3 absolute bottom-6 left-[48%] w-16 h-16 rounded-xl border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <div class="banner-sq-4 absolute bottom-10 left-[60%] w-8 h-8 rounded-lg border-2 border-white/10 pointer-events-none hidden sm:block"></div>
        <!-- Animated Geometric Circles -->
        <div class="banner-circle-pulse absolute -top-32 -right-20 w-[500px] h-[500px] rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute top-4 right-20 w-64 h-64 rounded-full border-[12px] border-white/5 pointer-events-none hidden sm:block"></div>
        <div class="banner-circle-pulse absolute -bottom-48 left-1/4 w-[480px] h-[480px] rounded-full bg-black/5 pointer-events-none" style="animation-delay:3.5s"></div>

        <!-- Top Badge -->
        <div class="relative z-10 mb-5">
            <span class="bg-black/20 text-emerald-50 px-4 py-1.5 rounded-full text-[11px] font-semibold tracking-wide">
                Halaman Khusus Administrator
            </span>
        </div>

        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6 lg:gap-8 w-full">
            <div class="w-full lg:w-auto flex-1 pr-0 lg:pr-8">
                <h1 class="text-2xl sm:text-3xl lg:text-[32px] font-extrabold text-white mb-3 tracking-tight leading-tight">Pengaturan Kantor</h1>
                <div class="text-emerald-50/90 text-xs sm:text-[14px] font-normal leading-relaxed max-w-xl">
                    Konfigurasi lokasi operasional, koordinat presensi, dan jadwal absensi pegawai.
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-6 shadow-xs">
        <h2 class="text-lg sm:text-xl font-bold text-slate-800 mb-5 sm:mb-6 flex items-center">
            <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center mr-3 shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </div>
            Detail Pengaturan
        </h2>

        @if(session('success'))
            <div class="mb-5 bg-emerald-50 text-emerald-800 p-4 rounded-xl border border-emerald-200 text-xs sm:text-sm font-semibold flex items-center space-x-2">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <form action="{{ route('pengaturan.store') }}" method="POST">
            @csrf
            
            <div class="space-y-5 sm:space-y-6">
                <!-- Nama Kantor -->
                <div>
                    <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-2">Nama Kantor / Cabang</label>
                    <input type="text" name="nama_kantor" value="{{ $pengaturan_absensi['nama_kantor'] }}" class="w-full px-4 py-2.5 sm:py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/50">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                    <!-- Latitude -->
                    <div>
                        <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-2">Latitude Kantor</label>
                        <input type="text" id="kantor_lat" name="kantor_lat" value="{{ $pengaturan_absensi['kantor_lat'] }}" class="w-full px-4 py-2.5 sm:py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/50">
                    </div>
                    <!-- Longitude -->
                    <div>
                        <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-2">Longitude Kantor</label>
                        <input type="text" id="kantor_lng" name="kantor_lng" value="{{ $pengaturan_absensi['kantor_lng'] }}" class="w-full px-4 py-2.5 sm:py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/50">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                    <!-- Jam Masuk -->
                    <div>
                        <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-2">Jam Berangkat (Masuk)</label>
                        <input type="time" name="jam_masuk" value="{{ \Carbon\Carbon::parse($pengaturan_absensi['jam_masuk'])->format('H:i') }}" class="w-full px-4 py-2.5 sm:py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/50">
                    </div>
                    <!-- Jam Pulang -->
                    <div>
                        <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-2">Jam Pulang</label>
                        <input type="time" name="jam_pulang" value="{{ \Carbon\Carbon::parse($pengaturan_absensi['jam_pulang'])->format('H:i') }}" class="w-full px-4 py-2.5 sm:py-3 bg-slate-50 border border-slate-200 rounded-xl text-xs sm:text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500/50">
                    </div>
                </div>

                <!-- Interactive Map Picker -->
                <div class="mb-6 sm:mb-8 border border-slate-200 rounded-xl overflow-hidden p-3.5 sm:p-4 bg-slate-50">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 mb-3">
                        <label class="block text-xs sm:text-sm font-bold text-slate-700">Atau Pilih dari Peta (Klik untuk Menandai)</label>
                        <button type="button" id="btn-get-location" class="w-full sm:w-auto bg-white border border-emerald-500 text-emerald-600 hover:bg-emerald-50 text-xs font-bold px-3.5 py-2 rounded-lg flex items-center justify-center space-x-2 transition-colors cursor-pointer shadow-2xs shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span>Deteksi Lokasi Saya Saat Ini</span>
                        </button>
                    </div>
                    <div class="mb-3 flex items-start space-x-2 text-blue-700 bg-blue-50/50 p-2.5 rounded-lg border border-blue-100">
                        <svg class="w-4 h-4 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p class="text-[11px] leading-snug">
                            <b>Tips Pencarian:</b> Karena sistem ini independen tanpa biaya API Google, jika nama usaha tidak ditemukan, silakan cari berdasarkan <b>Nama Jalan, Kecamatan, atau Kota</b>. Setelah peta mendekat ke area tersebut, <b>geser pin hijau (drag & drop)</b> secara manual tepat ke atas gedung Anda!
                        </p>
                    </div>
                    <div id="map-picker" class="w-full rounded-xl border border-slate-200 z-0" style="min-height: 280px;"></div>
                </div>

                <!-- Radius -->
                <div class="mb-6 sm:mb-8">
                    <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-2">Radius Toleransi Presensi (Meter)</label>
                    <div class="w-full sm:w-48">
                        <div class="relative flex items-center">
                            <input type="number" name="radius_toleransi" value="{{ $pengaturan_absensi['radius_toleransi'] }}" class="w-full px-4 py-2.5 sm:py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 font-bold text-base sm:text-lg text-left sm:text-center focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 transition-all">
                            <span class="absolute right-4 text-xs font-bold text-slate-400 pointer-events-none block sm:hidden">Meter</span>
                        </div>
                        <span class="text-[11px] text-slate-500 mt-1 block">Jarak maksimal karyawan dapat melakukan presensi dari titik kantor.</span>
                    </div>
                </div>

                <!-- Aturan Gaji Harian & Bonus Kerajinan -->
                <div class="mt-8 pt-6 border-t border-slate-200">
                    <div class="flex items-center space-x-2.5 mb-4">
                        <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-sm sm:text-base font-bold text-slate-800">Aturan Gaji Harian & Bonus Kerajinan</h3>
                            <p class="text-xs text-slate-500">Hitungan otomatis upah harian dan bonus untuk karyawan yang rajin dan tidak pernah telat.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 bg-slate-50/70 p-4 sm:p-5 rounded-2xl border border-slate-200">
                        <!-- Upah Harian Standar -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Gaji Pokok per Hari</label>
                            <div class="flex rounded-xl overflow-hidden shadow-2xs border border-slate-200 focus-within:border-emerald-500 focus-within:ring-2 focus-within:ring-emerald-500/20 transition-all bg-white">
                                <span class="inline-flex items-center px-3.5 bg-slate-100 border-r border-slate-200 text-xs font-bold text-slate-500 select-none">
                                    Rp
                                </span>
                                <input type="text" name="gaji_harian_default" value="{{ number_format((float)($pengaturan_absensi['gaji_harian_default'] ?? 150000), 0, ',', '.') }}" oninput="formatRupiahInput(this)" placeholder="150.000" class="flex-1 bg-transparent text-slate-800 text-xs sm:text-sm font-mono font-bold px-3.5 py-2.5 outline-none">
                            </div>
                            <span class="text-[11px] text-slate-500 mt-1 block">Upah yang diterima untuk 1 hari masuk kerja.</span>
                        </div>

                        <!-- Bonus Kehadiran Penuh -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Bonus Hadir Penuh (Uang Rajin)</label>
                            <div class="flex rounded-xl overflow-hidden shadow-2xs border border-slate-200 focus-within:border-emerald-500 focus-within:ring-2 focus-within:ring-emerald-500/20 transition-all bg-white">
                                <span class="inline-flex items-center px-3.5 bg-emerald-50 border-r border-emerald-100 text-xs font-bold text-emerald-700 select-none">
                                    Rp
                                </span>
                                <input type="text" name="bonus_kehadiran_penuh" value="{{ number_format((float)($pengaturan_absensi['bonus_kehadiran_penuh'] ?? 300000), 0, ',', '.') }}" oninput="formatRupiahInput(this)" placeholder="300.000" class="flex-1 bg-transparent text-emerald-800 text-xs sm:text-sm font-mono font-bold px-3.5 py-2.5 outline-none">
                            </div>
                            <span class="text-[11px] text-slate-500 mt-1 block">Bonus tambahan jika sebulan masuk terus tanpa absen.</span>
                        </div>

                        <!-- Syarat Maksimal Terlambat -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Batas Maksimal Boleh Telat</label>
                            <div class="flex rounded-xl overflow-hidden shadow-2xs border border-slate-200 focus-within:border-emerald-500 focus-within:ring-2 focus-within:ring-emerald-500/20 transition-all bg-white">
                                <input type="text" inputmode="numeric" name="max_terlambat_bonus" value="{{ $pengaturan_absensi['max_terlambat_bonus'] ?? 0 }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="flex-1 bg-transparent text-slate-800 text-xs sm:text-sm font-bold text-center px-3 py-2.5 outline-none">
                                <span class="inline-flex items-center px-3 bg-slate-50 border-l border-slate-200 text-xs font-semibold text-slate-500 select-none">
                                    Kali / Bulan
                                </span>
                            </div>
                            <span class="text-[11px] text-slate-500 mt-1 block">Isi <b>0</b> jika syarat dapat bonus tidak boleh telat sama sekali.</span>
                        </div>

                        <!-- Upah Lembur per Jam -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase tracking-wide">Upah Lembur per Jam</label>
                            <div class="flex rounded-xl overflow-hidden shadow-2xs border border-slate-200 focus-within:border-emerald-500 focus-within:ring-2 focus-within:ring-emerald-500/20 transition-all bg-white">
                                <span class="inline-flex items-center px-3.5 bg-blue-50 border-r border-blue-100 text-xs font-bold text-blue-700 select-none">
                                    Rp
                                </span>
                                <input type="text" name="upah_lembur_per_jam" value="{{ number_format((float)($pengaturan_absensi['upah_lembur_per_jam'] ?? 20000), 0, ',', '.') }}" oninput="formatRupiahInput(this)" placeholder="20.000" class="flex-1 bg-transparent text-blue-900 text-xs sm:text-sm font-mono font-bold px-3.5 py-2.5 outline-none">
                            </div>
                            <span class="text-[11px] text-slate-500 mt-1 block">Tarif per jam lembur setelah disetujui HRD.</span>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex items-center justify-end pt-4 border-t border-slate-100">
                    <button type="submit" class="w-full sm:w-auto bg-[#11763e] hover:bg-[#0a4520] text-white font-bold py-3 px-8 rounded-xl text-xs sm:text-sm transition-all shadow-md shadow-emerald-900/15 cursor-pointer flex items-center justify-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>Simpan Pengaturan</span>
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
                Swal.fire({
                    title: 'Gagal Mendapatkan Lokasi',
                    text: 'Pastikan izin lokasi (GPS) di browser Anda telah diaktifkan.',
                    icon: 'warning',
                    confirmButtonColor: '#11763e',
                    confirmButtonText: 'Tutup',
                    customClass: {
                        popup: 'rounded-2xl',
                        confirmButton: 'rounded-xl font-bold px-5 py-2.5'
                    }
                });
                btnGetLocation.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg><span>Deteksi Lokasi Saya Saat Ini</span>';
            });
        } else {
            Swal.fire({
                title: 'Tidak Didukung',
                text: 'Browser Anda tidak mendukung fitur Geolocation.',
                icon: 'warning',
                confirmButtonColor: '#11763e',
                confirmButtonText: 'Tutup',
                customClass: {
                    popup: 'rounded-2xl',
                    confirmButton: 'rounded-xl font-bold px-5 py-2.5'
                }
            });
        }
    });
});

function formatRupiahInput(input) {
    let value = input.value.replace(/\D/g, '');
    if (value === '') {
        input.value = '';
        return;
    }
    input.value = new Intl.NumberFormat('id-ID').format(value);
}
</script>
@endsection
