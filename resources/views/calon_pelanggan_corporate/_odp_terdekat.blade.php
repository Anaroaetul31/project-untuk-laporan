<div class="mt-3">
    <button type="button" id="cari_odp_btn" class="px-4 py-2 bg-primary-100 dark:bg-primary-800 text-primary-900 dark:text-white rounded-xl text-[13px] font-semibold hover:bg-primary-200 dark:hover:bg-primary-700 transition-colors flex items-center gap-1.5">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" /></svg>
        Cari ODP Terdekat
    </button>

    <div id="odp_terdekat_result" class="mt-3 hidden">
        <p class="text-[12px] font-bold text-primary-500 uppercase tracking-wider mb-2">ODP Terdekat</p>
        <div id="odp_terdekat_list" class="flex flex-col gap-2"></div>
    </div>
</div>

@push('scripts')
<script>
    // Cari ODP terdekat, selalu ambil titik koordinat dari form saat ini (bukan
    // dari database), karena bisa saja baru diganti tapi belum disimpan.
    document.getElementById('cari_odp_btn').addEventListener('click', function() {
        let btn = this;
        let resultWrapper = document.getElementById('odp_terdekat_result');
        let listEl = document.getElementById('odp_terdekat_list');
        let koordinat = (document.getElementById('titik_koordinat_input').value || '').split(',').map(v => v.trim());

        if (koordinat.length !== 2 || isNaN(parseFloat(koordinat[0])) || isNaN(parseFloat(koordinat[1]))) {
            Swal.fire({ icon: 'warning', title: 'Titik Koordinat Belum Valid', text: 'Isi titik koordinat (lat, long) terlebih dahulu sebelum mencari ODP terdekat.' });
            return;
        }

        btn.disabled = true;
        resultWrapper.classList.remove('hidden');
        listEl.innerHTML = '<p class="text-[12px] text-primary-400">Mencari ODP terdekat...</p>';

        fetch("{{ route('calon_pelanggan_corporate.odpTerdekat') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                latitude: parseFloat(koordinat[0]),
                longitude: parseFloat(koordinat[1]),
                limit: 10
            })
        })
        .then(res => res.json())
        .then(response => {
            btn.disabled = false;

            if (!response.success) {
                listEl.innerHTML = '<p class="text-[12px] text-red-500">' + (response.message || 'Gagal mengambil data ODP terdekat.') + '</p>';
                return;
            }

            let odps = response.data || [];

            if (odps.length === 0) {
                listEl.innerHTML = '<p class="text-[12px] text-primary-400">Tidak ada ODP dengan port tersedia di sekitar titik ini.</p>';
                return;
            }

            let pelangganTikor = koordinat.join(', ');

            listEl.innerHTML = odps.map(function(odp) {
                let nama = odp.odp || '-';
                let kode = odp.odp_code || '';
                let lokasi = odp.odp_location || '';
                let jarak = odp.distance_meter;
                let jarakText = (jarak !== undefined && jarak !== null)
                    ? (Number(jarak) >= 1000 ? (Number(jarak) / 1000).toFixed(2) + ' km' : Math.round(Number(jarak)) + ' m')
                    : '-';
                let availablePort = odp.available_port ?? '-';
                let totalPort = odp.total_port ?? '-';
                let mapsUrl = odp.odp_tikor
                    ? 'https://www.google.com/maps/dir/' + encodeURIComponent(odp.odp_tikor) + '/' + encodeURIComponent(pelangganTikor) + '/'
                    : null;

                return '<div class="p-3 bg-primary-50 dark:bg-primary-950 rounded-xl border border-primary-100 dark:border-primary-800 flex items-center justify-between gap-3">'
                    + '<div>'
                    + '<p class="text-[13px] font-bold text-primary-900 dark:text-white">' + nama + (kode ? ' <span class="font-normal text-primary-400">(' + kode + ')</span>' : '') + '</p>'
                    + (lokasi ? '<p class="text-[12px] text-primary-500 dark:text-primary-400 mt-0.5">' + lokasi + '</p>' : '')
                    + '<p class="text-[12px] text-primary-500 dark:text-primary-400 mt-0.5">Port tersedia: <span class="font-semibold text-primary-700 dark:text-primary-300">' + availablePort + '</span> / ' + totalPort + '</p>'
                    + '</div>'
                    + '<div class="shrink-0 flex flex-col items-end gap-1.5">'
                    + '<span class="px-2.5 py-1 text-[11px] font-bold rounded-md bg-primary-100 dark:bg-primary-800 text-primary-800 dark:text-primary-200">' + jarakText + '</span>'
                    + (mapsUrl ? '<a href="' + mapsUrl + '" target="_blank" rel="noopener" class="px-2.5 py-1.5 text-[11px] font-bold rounded-md bg-emerald-500 hover:bg-emerald-600 text-white transition-colors flex items-center gap-1">'
                        + '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" /></svg>'
                        + 'Rute</a>' : '')
                    + '</div>'
                    + '</div>';
            }).join('');
        })
        .catch(function() {
            btn.disabled = false;
            listEl.innerHTML = '<p class="text-[12px] text-red-500">Terjadi kesalahan saat memuat data ODP terdekat.</p>';
        });
    });
</script>
@endpush
