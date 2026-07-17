@php
    $editable = $editable ?? false;
    $existingServices = $existingServices ?? collect();
    $serviceMasterListData = $services->map(function ($s) {
        return [
            'id' => $s->id,
            'nama' => $s->nama_service,
            'satuan' => optional($s->satuan)->nama_satuan ?? '-',
            'harga' => $s->harga_dasar,
            'is_ppn' => (bool) $s->is_ppn,
            'is_colocation' => (bool) $s->is_colocation,
        ];
    })->values();
@endphp

<!-- Service -->
<div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
    <div class="flex items-center justify-between mb-1">
        <h3 class="text-lg font-bold text-primary-900 dark:text-white">Service</h3>
        <button type="button" onclick="tambahService()" class="px-3 py-2 bg-primary-100 dark:bg-primary-800 text-primary-900 dark:text-white rounded-lg text-[13px] font-semibold hover:bg-primary-200 dark:hover:bg-primary-700 transition-colors flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
            Tambah Service
        </button>
    </div>
    <p class="text-[12px] text-primary-400 mb-4">Pilih service satu per satu. Satuan, pajak, dan colocation otomatis mengikuti data service yang dipilih.</p>

    <div id="serviceList" class="flex flex-col gap-3">
        @foreach($existingServices as $existing)
        <div class="service-row grid grid-cols-1 gap-3 p-4 bg-primary-50 dark:bg-primary-950 rounded-xl border border-primary-100 dark:border-primary-800">
            <div class="flex items-start gap-3">
                <div class="flex-1">
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Service</label>
                    <select name="service[existing_{{ $loop->index }}][master_service_id]" onchange="updateServiceRowDisplay(this)" class="service-select w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px]">
                        <option value="">-- Pilih Service --</option>
                        @foreach($services as $service)
                        <option value="{{ $service->id }}" {{ $existing->corporate_service_id == $service->id ? 'selected' : '' }}>{{ $service->nama_service }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="button" onclick="this.closest('.service-row').remove()" class="mt-7 p-2.5 text-red-500 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-16v1a3 3 0 01-6 0V4m6 0h1.5m-9 0H5" /></svg>
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-{{ $editable ? 3 : 1 }} gap-3">
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Deskripsi / Site</label>
                    <input type="text" name="service[existing_{{ $loop->index }}][deskripsi]" value="{{ $existing->deskripsi }}" placeholder="Contoh: Kantor Pusat Lt. 3" class="w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">
                </div>
                @if($editable)
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Vendor</label>
                    <select name="service[existing_{{ $loop->index }}][vendor]" class="w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px]">
                        <option value="">-- Pilih Vendor --</option>
                        @foreach($vendors as $vendor)
                        <option value="{{ $vendor->nama_vendor }}" {{ $existing->vendor == $vendor->nama_vendor ? 'selected' : '' }}>{{ $vendor->nama_vendor }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Harga</label>
                    <input type="number" name="service[existing_{{ $loop->index }}][harga]" value="{{ $existing->harga }}" min="0" class="service-harga w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">
                </div>
                @endif
            </div>
            <div class="flex flex-wrap items-center gap-2 pt-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-primary-400">Satuan:</span>
                <span class="service-satuan-badge inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-md bg-primary-100 dark:bg-primary-800 text-primary-800 dark:text-primary-200">{{ optional($existing->service?->satuan)->nama_satuan ?? '-' }}</span>
                <span class="text-[11px] font-bold uppercase tracking-wider text-primary-400 ml-2">Pajak:</span>
                <span class="service-ppn-badge inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-md {{ optional($existing->service)->is_ppn ? 'bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400' : 'bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400' }}">{{ optional($existing->service)->is_ppn ? 'Ya' : 'Tidak' }}</span>
                <span class="text-[11px] font-bold uppercase tracking-wider text-primary-400 ml-2">Colocation:</span>
                <span class="service-colo-badge inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-md {{ optional($existing->service)->is_colocation ? 'bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400' : 'bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400' }}">{{ optional($existing->service)->is_colocation ? 'Ya' : 'Tidak' }}</span>
            </div>
        </div>
        @endforeach
    </div>
</div>

<script>
    const serviceEditable = @json($editable);
    const serviceMasterList = @json($serviceMasterListData);
    @if($editable)
    const serviceVendorList = @json($vendors->pluck('nama_vendor'));
    @endif

    let serviceRowIndex = 0;

    function serviceOptionsHtml(selectedId) {
        let options = '<option value="">-- Pilih Service --</option>';
        serviceMasterList.forEach(function(s) {
            options += '<option value="' + s.id + '"' + (String(selectedId) === String(s.id) ? ' selected' : '') + '>' + s.nama + '</option>';
        });
        return options;
    }

    function vendorOptionsHtml() {
        let options = '<option value="">-- Pilih Vendor --</option>';
        (serviceVendorList || []).forEach(function(v) {
            options += '<option value="' + v + '">' + v + '</option>';
        });
        return options;
    }

    function tambahService() {
        let index = serviceRowIndex++;
        let wrapper = document.createElement('div');
        wrapper.className = 'service-row grid grid-cols-1 gap-3 p-4 bg-primary-50 dark:bg-primary-950 rounded-xl border border-primary-100 dark:border-primary-800';
        wrapper.innerHTML = `
            <div class="flex items-start gap-3">
                <div class="flex-1">
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Service</label>
                    <select name="service[${index}][master_service_id]" onchange="updateServiceRowDisplay(this)" class="service-select w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px]">
                        ${serviceOptionsHtml(null)}
                    </select>
                </div>
                <button type="button" onclick="this.closest('.service-row').remove()" class="mt-7 p-2.5 text-red-500 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-16v1a3 3 0 01-6 0V4m6 0h1.5m-9 0H5" /></svg>
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-${serviceEditable ? 3 : 1} gap-3">
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Deskripsi / Site</label>
                    <input type="text" name="service[${index}][deskripsi]" placeholder="Contoh: Kantor Pusat Lt. 3" class="w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">
                </div>
                ${serviceEditable ? `
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Vendor</label>
                    <select name="service[${index}][vendor]" class="w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px]">
                        ${vendorOptionsHtml()}
                    </select>
                </div>
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Harga</label>
                    <input type="number" name="service[${index}][harga]" min="0" class="service-harga w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">
                </div>
                ` : ''}
            </div>
            <div class="flex flex-wrap items-center gap-2 pt-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-primary-400">Satuan:</span>
                <span class="service-satuan-badge inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-md bg-primary-100 dark:bg-primary-800 text-primary-800 dark:text-primary-200">-</span>
                <span class="text-[11px] font-bold uppercase tracking-wider text-primary-400 ml-2">Pajak:</span>
                <span class="service-ppn-badge inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-md bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400">Tidak</span>
                <span class="text-[11px] font-bold uppercase tracking-wider text-primary-400 ml-2">Colocation:</span>
                <span class="service-colo-badge inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-md bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400">Tidak</span>
            </div>
        `;
        document.getElementById('serviceList').appendChild(wrapper);
    }

    function updateServiceRowDisplay(selectEl) {
        const row = selectEl.closest('.service-row');
        const service = serviceMasterList.find(function(s) { return String(s.id) === String(selectEl.value); });

        const satuanBadge = row.querySelector('.service-satuan-badge');
        const ppnBadge = row.querySelector('.service-ppn-badge');
        const coloBadge = row.querySelector('.service-colo-badge');
        const hargaInput = row.querySelector('.service-harga');

        if (!service) {
            satuanBadge.textContent = '-';
            ppnBadge.textContent = 'Tidak';
            ppnBadge.className = 'service-ppn-badge inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-md bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400';
            coloBadge.textContent = 'Tidak';
            coloBadge.className = 'service-colo-badge inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-md bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400';
            return;
        }

        satuanBadge.textContent = service.satuan;

        ppnBadge.textContent = service.is_ppn ? 'Ya' : 'Tidak';
        ppnBadge.className = 'service-ppn-badge inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-md ' + (service.is_ppn ? 'bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400' : 'bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400');

        coloBadge.textContent = service.is_colocation ? 'Ya' : 'Tidak';
        coloBadge.className = 'service-colo-badge inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-md ' + (service.is_colocation ? 'bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400' : 'bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400');

        if (hargaInput && !hargaInput.value) {
            hargaInput.value = service.harga;
        }
    }

    // Inisialisasi badge untuk baris service yang sudah ada (edit)
    document.querySelectorAll('#serviceList .service-select').forEach(function(sel) {
        if (sel.value) {
            updateServiceRowDisplay(sel);
            // Jangan timpa harga yang sudah tersimpan
        }
    });
</script>
