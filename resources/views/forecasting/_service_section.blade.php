@php
    $vendors = $vendors ?? collect();
    $existingServices = $existingServices ?? collect();
    $canManageVendorHarga = !auth()->user()->hasRole(['Marketing', 'SPV Marketing']);
    $serviceMasterListData = $services->map(function ($s) {
        return [
            'id' => $s->id,
            'nama' => $s->nama_service,
            'satuan' => optional($s->satuan)->nama_satuan ?? '-',
            'harga' => $s->harga_dasar,
        ];
    })->values();
    $isFibertrustVendor = function ($vendorName) {
        return trim(strtolower((string) $vendorName)) === 'fibertrust';
    };
    $existingHargaVisible = function ($existing) use ($isFibertrustVendor) {
        return !empty($existing->vendor_id) && !$isFibertrustVendor(optional($existing->vendor)->nama_vendor);
    };
    $pembayaranOptions = [
        'bulanan' => 'Bulanan',
        'tahunan' => 'Tahunan',
        'one_time_payment' => 'One Time Payment',
    ];
@endphp

<!-- Service -->
<div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
    <div class="flex items-center justify-between mb-1">
        <h3 class="flex items-center gap-2 text-lg font-bold text-primary-900 dark:text-white">
            <svg class="w-5 h-5 text-pink-500"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
                stroke-width="2">
                <path stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M9.75 3v2.25M14.25 3v2.25M3 9.75h18M5.25 6.75h13.5A2.25 2.25 0 0121 9v9.75A2.25 2.25 0 0118.75 21H5.25A2.25 2.25 0 013 18.75V9A2.25 2.25 0 015.25 6.75z"/>
            </svg>

            Service
        </h3>
        <button type="button" onclick="tambahService()" class="px-3 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-lg text-[13px] font-semibold transition-colors flex items-center gap-1">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
            Tambah Service
        </button>
    </div>
    <p class="text-[12px] text-primary-400 mb-4">Pilih service, lalu isi Pembayaran, PPN, dan Colocation secara manual.</p>

    <div id="serviceList" class="flex flex-col gap-3">
        @foreach($existingServices as $existing)
        <div class="service-row grid grid-cols-1 gap-3 p-4 bg-primary-50 dark:bg-primary-950 rounded-xl border border-primary-100 dark:border-primary-800">
            <div class="flex items-start gap-3">
                <div class="flex-1">
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Service <span class="text-red-500 ml-0.5">*</span></label>
                    <select name="services[existing_{{ $loop->index }}][service_id]"
                        onchange="updateServiceRowDisplay(this); window.syncServicesToSpreadsheet();"
                        class="service-select w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px]">
                        <option value="">-- Pilih Service --</option>
                        @foreach($services as $service)
                        <option value="{{ $service->id }}"
                            {{ ($existing->service_id ?? $existing->corporate_service_id) == $service->id ? 'selected' : '' }}>
                            {{ $service->nama_service }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <button type="button"
                    onclick="
                        this.closest('.service-row').remove();
                        window.syncServicesToSpreadsheet();
                    "
                    class="mt-7 p-2.5 text-red-500 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-16v1a3 3 0 01-6 0V4m6 0h1.5m-9 0H5" /></svg>
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-{{ $canManageVendorHarga ? 3 : 1 }} gap-3">
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Deskripsi / Site</label>
                    <input type="text" name="services[existing_{{ $loop->index }}][deskripsi]" value="{{ $existing->deskripsi }}" placeholder="Contoh: Kantor Pusat Lt. 3" class="w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">
                </div>
                @if($canManageVendorHarga)
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Vendor <span class="text-red-500 ml-0.5">*</span></label>
                    <select name="services[existing_{{ $loop->index }}][vendor_id]" onchange="toggleHargaVisibility(this)" class="service-vendor w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px]">
                        <option value="">-- Pilih Vendor --</option>
                        @foreach($vendors as $vendor)
                        <option value="{{ $vendor->id }}" {{ $existing->vendor_id == $vendor->id ? 'selected' : '' }}>{{ $vendor->nama_vendor }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="service-harga-wrapper {{ $existingHargaVisible($existing) ? '' : 'hidden' }}">
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Harga Pokok Penjualan (HPP) <span class="text-red-500 ml-0.5">*</span></label>
                    <input type="text" name="services[existing_{{ $loop->index }}][harga]" value="{{ number_format($existing->harga, 0, ',', '.') }}" class="service-harga w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" placeholder="0" inputmode="numeric">
                </div>
                @endif
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Pembayaran</label>
                    <select name="services[existing_{{ $loop->index }}][pembayaran]" class="w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px]">
                        @foreach($pembayaranOptions as $val => $label)
                        <option value="{{ $val }}" {{ ($existing->pembayaran ?? 'bulanan') == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">PPN</label>
                    <select name="services[existing_{{ $loop->index }}][ppn]" class="w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px]">
                        <option value="1" {{ !empty($existing->ppn) ? 'selected' : '' }}>Ya</option>
                        <option value="0" {{ empty($existing->ppn) ? 'selected' : '' }}>Tidak</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Colocation</label>
                    <select name="services[existing_{{ $loop->index }}][colocation]" class="w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px]">
                        <option value="1" {{ !empty($existing->colocation) ? 'selected' : '' }}>Ya</option>
                        <option value="0" {{ empty($existing->colocation) ? 'selected' : '' }}>Tidak</option>
                    </select>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2 pt-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-primary-400">Satuan:</span>
                <span class="service-satuan-badge inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-md bg-primary-100 dark:bg-primary-800 text-primary-800 dark:text-primary-200">{{ optional($existing->service?->satuan)->nama_satuan ?? '-' }}</span>
            </div>
        </div>
        @endforeach
    </div>
</div>

<script>
    const canManageVendorHarga = @json($canManageVendorHarga);
    const serviceMasterList = @json($serviceMasterListData);
    const serviceVendorList = @json($vendors->map(function ($v) {
        return ['id' => $v->id, 'nama' => $v->nama_vendor];
    })->values());
    const servicePembayaranOptions = @json($pembayaranOptions);

    let serviceRowIndex = 0;

    function isFibertrustVendorId(vendorId) {
        const vendor = serviceVendorList.find(function(v) { return String(v.id) === String(vendorId); });
        return !!vendor && vendor.nama.trim().toLowerCase() === 'fibertrust';
    }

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
            options += '<option value="' + v.id + '">' + v.nama + '</option>';
        });
        return options;
    }

    function pembayaranOptionsHtml() {
        let options = '';
        Object.keys(servicePembayaranOptions).forEach(function(val) {
            options += '<option value="' + val + '"' + (val === 'bulanan' ? ' selected' : '') + '>' + servicePembayaranOptions[val] + '</option>';
        });
        return options;
    }

    function toggleHargaVisibility(selectEl) {
        const row = selectEl.closest('.service-row');
        const hargaWrapper = row.querySelector('.service-harga-wrapper');

        if (!hargaWrapper) {
            return;
        }

        hargaWrapper.classList.toggle('hidden', !selectEl.value || isFibertrustVendorId(selectEl.value));
    }

    function tambahService() {
        let index = serviceRowIndex++;
        let wrapper = document.createElement('div');
        wrapper.className = 'service-row grid grid-cols-1 gap-3 p-4 bg-primary-50 dark:bg-primary-950 rounded-xl border border-primary-100 dark:border-primary-800';
        wrapper.innerHTML = `
            <div class="flex items-start gap-3">
                <div class="flex-1">
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Service <span class="text-red-500 ml-0.5">*</span></label>
                    <select name="services[${index}][service_id]"
                        onchange="updateServiceRowDisplay(this); window.syncServicesToSpreadsheet();"
                        class="service-select w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px]">
                        ${serviceOptionsHtml(null)}
                    </select>
                </div>
                <button type="button"
                    onclick="
                        this.closest('.service-row').remove();
                        window.syncServicesToSpreadsheet();
                    "
                    class="mt-7 p-2.5 text-red-500 hover:bg-red-50 dark:hover:bg-red-900/30 rounded-lg transition-colors shrink-0">

                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-16v1a3 3 0 01-6 0V4m6 0h1.5m-9 0H5" /></svg>
                </button>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-${canManageVendorHarga ? 3 : 1} gap-3">
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Deskripsi / Site</label>
                    <input type="text" name="services[${index}][deskripsi]" placeholder="Contoh: Kantor Pusat Lt. 3" class="w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]">
                </div>
                ${canManageVendorHarga ? `
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Vendor <span class="text-red-500 ml-0.5">*</span></label>
                    <select name="services[${index}][vendor_id]" onchange="toggleHargaVisibility(this)" class="service-vendor w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px]">
                        ${vendorOptionsHtml()}
                    </select>
                </div>
                <div class="service-harga-wrapper hidden">
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Harga Pokok Penjualan (HPP) <span class="text-red-500 ml-0.5">*</span></label>
                    <input type="text" name="services[${index}][harga]" class="service-harga w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent text-[14px]" placeholder="0" inputmode="numeric">
                </div>
                ` : ''}
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Pembayaran</label>
                    <select name="services[${index}][pembayaran]" class="w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px]">
                        ${pembayaranOptionsHtml()}
                    </select>
                </div>
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">PPN</label>
                    <select name="services[${index}][ppn]" class="w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px]">
                        <option value="1">Ya</option>
                        <option value="0" selected>Tidak</option>
                    </select>
                </div>
                <div>
                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-1.5">Colocation</label>
                    <select name="services[${index}][colocation]" class="w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl text-primary-900 dark:text-white focus:outline-none focus:border-accent cursor-pointer text-[14px]">
                        <option value="1">Ya</option>
                        <option value="0" selected>Tidak</option>
                    </select>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2 pt-1">
                <span class="text-[11px] font-bold uppercase tracking-wider text-primary-400">Satuan:</span>
                <span class="service-satuan-badge inline-flex items-center px-2.5 py-1 text-[11px] font-bold rounded-md bg-primary-100 dark:bg-primary-800 text-primary-800 dark:text-primary-200">-</span>
            </div>
        `;
        document.getElementById('serviceList').appendChild(wrapper);

        // langsung update spreadsheet
        window.syncServicesToSpreadsheet();
    }

    function updateServiceRowDisplay(selectEl, updateHarga = true) {
        const row = selectEl.closest('.service-row');
        const service = serviceMasterList.find(s => String(s.id) === String(selectEl.value));

        const satuanBadge = row.querySelector('.service-satuan-badge');
        const hargaInput = row.querySelector('.service-harga');

        if (!service) {
            return;
        }

        satuanBadge.textContent = service.satuan;

        // Hanya update harga jika memang service diganti
        if (updateHarga && hargaInput) {
            hargaInput.value = Number(service.harga).toLocaleString('id-ID');
        }
    }

    // Inisialisasi badge & visibilitas harga untuk baris service yang sudah ada (edit)
    document.querySelectorAll('#serviceList .service-select').forEach(function(sel) {
        if (sel.value) {
            updateServiceRowDisplay(sel, false);
        }
    });

    document.querySelectorAll('#serviceList .service-vendor').forEach(function(sel) {
        toggleHargaVisibility(sel);
    });

    // Catatan: bagian ini sengaja pakai vanilla JS (bukan jQuery) karena script jQuery
    // di layout dimuat setelah konten halaman, jadi `$` belum tentu siap saat blok ini jalan.

    // Validasi hanya angka pada input harga
    document.addEventListener('keypress', function(e) {
        if (!e.target.classList || !e.target.classList.contains('service-harga')) {
            return;
        }
        if (!/[0-9]/.test(String.fromCharCode(e.which)) && e.which !== 8 && e.which !== 13) {
            e.preventDefault();
        }
    });

    // Format pemisah ribuan otomatis setiap kali mengetik, mis. 5000 -> 5.000,
    // dan langsung sinkronkan harga terbaru ke spreadsheet.
    document.addEventListener('input', function(e) {
        if (!e.target.classList || !e.target.classList.contains('service-harga')) {
            return;
        }
        let digits = e.target.value.replace(/\D/g, '');
        e.target.value = digits ? Number(digits).toLocaleString('id-ID') : '';
        window.syncServicesToSpreadsheet?.();
    });

    // Format existing harga values saat halaman dimuat
    document.querySelectorAll('.service-harga').forEach(function(el) {
        let val = el.value.replace(/\D/g, '') || '0';
        el.value = Number(val).toLocaleString('id-ID');
    });

    // Cegah submit form saat tekan Enter di input teks
    document.addEventListener('keypress', function(e) {
        if (e.target.tagName === 'INPUT' && e.which === 13) {
            e.preventDefault();
            e.target.blur();
        }
    });

    // Strip format ribuan sebelum form dikirim
    document.querySelectorAll('form').forEach(function(form) {
        form.addEventListener('submit', function() {
            form.querySelectorAll('.service-harga').forEach(function(el) {
                el.value = el.value.replace(/\./g, '').replace(/,/g, '') || '0';
            });
        });
    });
</script>
