@php
    $existingBarangs = collect($existingBarangs ?? []);

    if ($existingBarangs->isEmpty()) {
        $existingBarangs = collect([
            (object) [
                'barang_id'   => '',
                'jumlah'      => 1,
                'harga'       => 0,
                'keterangan'  => '',
            ]
        ]);
    }
@endphp

<div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">

    {{-- HEADER --}}
    <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-gradient-to-r from-amber-50/50 to-transparent dark:from-amber-900/10">

        <div class="flex items-center justify-between">

            <div>

                <h3 class="text-lg font-bold text-primary-900 dark:text-white flex items-center gap-2">

                    <div class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center">

                        <svg class="w-4 h-4 text-amber-600 dark:text-amber-400"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />

                        </svg>

                    </div>

                    Barang

                </h3>

                <p class="text-xs text-primary-500 dark:text-primary-400 mt-1 ml-10">

                    Pilih barang yang dibutuhkan untuk forecasting ini.

                </p>

            </div>

            <button
                type="button"
                id="btnTambahBarang"
                class="px-4 py-2.5 bg-amber-600 hover:bg-amber-700
                       text-white rounded-lg text-[13px] font-semibold
                       transition-all shadow-sm hover:shadow-md
                       flex items-center gap-2">

                <svg class="w-4 h-4"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24"
                     stroke-width="2.5">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M12 4v16m8-8H4"/>

                </svg>

                Tambah Barang

            </button>

        </div>

    </div>

    {{-- BODY --}}
    <div class="p-6 bg-amber-50/30 dark:bg-amber-950/10">

        <div id="barangContainer" class="space-y-4">

            @foreach($existingBarangs as $barang)

            <div class="barang-row
                        bg-white dark:bg-primary-900
                        rounded-xl
                        border-2 border-amber-100
                        dark:border-amber-900/50
                        shadow-sm
                        hover:shadow-md
                        hover:border-amber-300
                        dark:hover:border-amber-800
                        transition-all
                        p-5">

                <div class="flex items-start gap-4">

                    <div class="flex-1 space-y-4">

                        {{-- NAMA BARANG --}}
                        <div>

                            <label class="block
                                          text-[13px]
                                          font-bold
                                          text-primary-800
                                          dark:text-primary-200
                                          mb-2
                                          flex
                                          items-center
                                          gap-2">

                                <svg class="w-4 h-4 text-amber-500"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>

                                </svg>

                                Nama Barang
                                <span class="text-red-500">*</span>

                            </label>

                            <select
                                class="barang-id
                                       w-full
                                       px-4 py-3
                                       bg-primary-50
                                       dark:bg-primary-950
                                       border
                                       border-primary-200
                                       dark:border-primary-700
                                       rounded-lg
                                       text-[14px]
                                       text-primary-900
                                       dark:text-white
                                       focus:outline-none
                                       focus:ring-2
                                       focus:ring-amber-500
                                       focus:border-transparent
                                       transition-all">

                                <option value="">
                                    -- Pilih Barang --
                                </option>

                                @foreach($barangs as $b)

                                    <option
                                        value="{{ $b->id }}"
                                        {{ $barang->barang_id == $b->id ? 'selected' : '' }}>

                                        {{ $b->nama_barang }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- JUMLAH + HARGA + KETERANGAN --}}
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                            <div>

                                <label class="block
                                              text-[13px]
                                              font-bold
                                              text-primary-800
                                              dark:text-primary-200
                                              mb-2
                                              flex
                                              items-center
                                              gap-2">

                                    <svg class="w-4 h-4 text-amber-500"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24">

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>

                                    </svg>

                                    Jumlah
                                    <span class="text-red-500">*</span>

                                </label>

                                <input
                                    type="number"
                                    min="1"
                                    value="{{ $barang->jumlah }}"
                                    class="barang-jumlah
                                           w-full
                                           px-4 py-3
                                           bg-primary-50
                                           dark:bg-primary-950
                                           border
                                           border-primary-200
                                           dark:border-primary-700
                                           rounded-lg
                                           text-[14px]
                                           text-primary-900
                                           dark:text-white
                                           focus:outline-none
                                           focus:ring-2
                                           focus:ring-amber-500
                                           focus:border-transparent
                                           transition-all"
                                    placeholder="Masukkan jumlah">

                            </div>

                            <div>

                                <label class="block
                                              text-[13px]
                                              font-bold
                                              text-primary-800
                                              dark:text-primary-200
                                              mb-2
                                              flex
                                              items-center
                                              gap-2">

                                    <svg class="w-4 h-4 text-amber-500"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24">

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V6m0 10v2"/>

                                    </svg>

                                    Harga

                                </label>

                                <input
                                    type="text"
                                    value="{{ number_format($barang->harga ?? 0, 0, ',', '.') }}"
                                    inputmode="numeric"
                                    class="barang-harga
                                           w-full
                                           px-4 py-3
                                           bg-primary-50
                                           dark:bg-primary-950
                                           border
                                           border-primary-200
                                           dark:border-primary-700
                                           rounded-lg
                                           text-[14px]
                                           text-primary-900
                                           dark:text-white
                                           focus:outline-none
                                           focus:ring-2
                                           focus:ring-amber-500
                                           focus:border-transparent
                                           transition-all"
                                    placeholder="0">

                            </div>

                            <div>

                                <label class="block
                                              text-[13px]
                                              font-bold
                                              text-primary-800
                                              dark:text-primary-200
                                              mb-2
                                              flex
                                              items-center
                                              gap-2">

                                    <svg class="w-4 h-4 text-amber-500"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24">

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4"/>

                                    </svg>

                                    Keterangan

                                </label>

                                <input
                                    type="text"
                                    value="{{ $barang->keterangan }}"
                                    class="barang-keterangan
                                           w-full
                                           px-4 py-3
                                           bg-primary-50
                                           dark:bg-primary-950
                                           border
                                           border-primary-200
                                           dark:border-primary-700
                                           rounded-lg
                                           text-[14px]
                                           text-primary-900
                                           dark:text-white
                                           focus:outline-none
                                           focus:ring-2
                                           focus:ring-amber-500
                                           focus:border-transparent
                                           transition-all"
                                    placeholder="Keterangan barang (opsional)">

                            </div>

                        </div>

                    </div>

                    <button
                        type="button"
                        class="btn-remove-barang
                               mt-8
                               p-2.5
                               text-red-500
                               hover:text-white
                               hover:bg-red-500
                               rounded-lg
                               transition-all
                               flex-shrink-0"
                        title="Hapus">

                        <svg class="w-5 h-5"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>

                        </svg>

                    </button>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const container = document.getElementById('barangContainer');
    const btnTambah = document.getElementById('btnTambahBarang');

    if (!container || !btnTambah) return;

    function refreshIndex() {

        container.querySelectorAll('.barang-row').forEach(function (row, index) {

            row.querySelector('.barang-id').name =
                `barangs[${index}][barang_id]`;

            row.querySelector('.barang-jumlah').name =
                `barangs[${index}][jumlah]`;

            row.querySelector('.barang-harga').name =
                `barangs[${index}][harga]`;

            row.querySelector('.barang-keterangan').name =
                `barangs[${index}][keterangan]`;

        });

    }

    refreshIndex();

    btnTambah.addEventListener('click', function () {

        const firstRow = container.querySelector('.barang-row');

        const clone = firstRow.cloneNode(true);

        clone.querySelector('.barang-id').selectedIndex = 0;

        clone.querySelector('.barang-jumlah').value = 1;

        clone.querySelector('.barang-harga').value = '0';

        clone.querySelector('.barang-keterangan').value = '';

        container.appendChild(clone);

        refreshIndex();

        if (window.syncServicesToSpreadsheet) {
            window.syncServicesToSpreadsheet();
        }

    });

    container.addEventListener('click', function (e) {

        const btn = e.target.closest('.btn-remove-barang');

        if (!btn) return;

        if (container.querySelectorAll('.barang-row').length <= 1) {

            alert('Minimal satu barang.');

            return;

        }

        btn.closest('.barang-row').remove();

        refreshIndex();

        if (window.syncServicesToSpreadsheet) {
            window.syncServicesToSpreadsheet();
        }

    });

    container.addEventListener('change', function (e) {

        if (
            e.target.classList.contains('barang-id') ||
            e.target.classList.contains('barang-jumlah')
        ) {

            if (window.syncServicesToSpreadsheet) {
                window.syncServicesToSpreadsheet();
            }

        }

    });

    // Format pemisah ribuan otomatis untuk harga barang, mis. 5000 -> 5.000,
    // dan langsung sinkronkan ke spreadsheet.
    container.addEventListener('input', function (e) {

        if (!e.target.classList.contains('barang-harga')) {
            return;
        }

        const digits = e.target.value.replace(/\D/g, '');

        e.target.value = digits ? Number(digits).toLocaleString('id-ID') : '';

        if (window.syncServicesToSpreadsheet) {
            window.syncServicesToSpreadsheet();
        }

    });

    // Strip format ribuan sebelum form dikirim
    const form = container.closest('form');

    if (form) {

        form.addEventListener('submit', function () {

            form.querySelectorAll('.barang-harga').forEach(function (el) {
                el.value = el.value.replace(/\./g, '').replace(/,/g, '') || '0';
            });

        });

    }

});
</script>
@endpush