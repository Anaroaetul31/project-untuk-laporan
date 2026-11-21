import standardWorkbook from './templates/template_forecasting.json';

import {
    createUniver,
    LocaleType,
    mergeLocales,
} from '@univerjs/presets';

import { UniverSheetsCorePreset } from '@univerjs/preset-sheets-core';
import UniverPresetSheetsCoreIdID from '@univerjs/preset-sheets-core/locales/id-ID';

import '@univerjs/preset-sheets-core/lib/index.css';

document.addEventListener('DOMContentLoaded', () => {

    const { univerAPI } = createUniver({

        locale: LocaleType.ID_ID,

        locales: {
            [LocaleType.ID_ID]: mergeLocales(
                UniverPresetSheetsCoreIdID
            ),
        },

        presets: [
            UniverSheetsCorePreset({
                container: 'forecasting-spreadsheet',
            }),
        ],

    });

    window.univerAPI = univerAPI;

    let workbook;

    let insertedServiceRows = 0;
    let insertedBarangRows = 0;

    function loadWorkbook(data) {

        workbook?.dispose?.();

        univerAPI.createWorkbook(data);

        workbook = univerAPI.getActiveWorkbook();

        if (typeof workbook.setNumfmtLocal === 'function') {
            workbook.setNumfmtLocal('id');
        }
    }

    function syncServicesToSpreadsheet() {

        if (!workbook) return;

        const sheet = workbook.getActiveSheet();

        const serviceSelects = document.querySelectorAll('.service-select');
        const barangRows = document.querySelectorAll('.barang-row');

        const SERVICE_START = 4;
        const SERVICE_TEMPLATE = 2;

        const BARANG_START = 24;
        const BARANG_TEMPLATE = 2;

        const extraServiceRows =
            Math.max(0, serviceSelects.length - SERVICE_TEMPLATE);

        if (extraServiceRows > insertedServiceRows) {

            sheet.insertRowsBefore(
                SERVICE_START + SERVICE_TEMPLATE - 1,
                extraServiceRows - insertedServiceRows
            );

            insertedServiceRows = extraServiceRows;

        }

        if (extraServiceRows < insertedServiceRows) {

            sheet.deleteRows(
                SERVICE_START + SERVICE_TEMPLATE - 1,
                insertedServiceRows - extraServiceRows
            );

            insertedServiceRows = extraServiceRows;

        }

        serviceSelects.forEach((select, index) => {

            const row = SERVICE_START + index;

            sheet.getRange(`A${row}`)
                .setValue(index + 1);

            sheet.getRange(`B${row}`)
                .setValue(
                    select.options[select.selectedIndex]?.text ?? ''
                );

            const serviceRow = select.closest('.service-row');

            const hargaInput = serviceRow?.querySelector('.service-harga');

            const harga = hargaInput
                ? Number(String(hargaInput.value).replace(/\D/g, '')) || 0
                : 0;

            sheet.getRange(`G${row}`)
                .setValue(harga);

            // Qty default 1, tapi jangan timpa kalau user sudah mengedit
            // angkanya langsung di spreadsheet.
            const qtyCell = sheet.getRange(`E${row}`);

            if (!qtyCell.getValue()) {
                qtyCell.setValue(1);
            }

        });

        // Baris template bawaan (SERVICE_TEMPLATE) yang belum terisi service
        // harus dikosongkan, supaya tidak nampak sisa teks template seperti
        // "Maintenance Onsite" padahal service itu tidak dipilih.
        for (let i = serviceSelects.length; i < SERVICE_TEMPLATE; i++) {

            const row = SERVICE_START + i;

            sheet.getRange(`A${row}`).setValue('');
            sheet.getRange(`B${row}`).setValue('');
            sheet.getRange(`E${row}`).setValue('');
            sheet.getRange(`G${row}`).setValue('');

        }

        const barangStartRow =
            BARANG_START + insertedServiceRows;

        const extraBarangRows =
            Math.max(0, barangRows.length - BARANG_TEMPLATE);

        if (extraBarangRows > insertedBarangRows) {

            sheet.insertRowsBefore(
                barangStartRow + BARANG_TEMPLATE - 1,
                extraBarangRows - insertedBarangRows
            );
            insertedBarangRows = extraBarangRows;
        }

        if (extraBarangRows < insertedBarangRows) {

            sheet.deleteRows(
                barangStartRow + BARANG_TEMPLATE - 1,
                insertedBarangRows - extraBarangRows
            );

            insertedBarangRows = extraBarangRows;

        }

        barangRows.forEach((row, index) => {

            const nama =
                row.querySelector('.barang-id')
                    ?.selectedOptions?.[0]?.text ?? '';

            const qty = Number(
                row.querySelector('.barang-jumlah')?.value ?? 0
            );

            const harga = Number(
                String(row.querySelector('.barang-harga')?.value ?? '0').replace(/\D/g, '')
            ) || 0;

            // Nomor
            sheet.getRange(`A${barangStartRow + index}`)
                .setValue(index + 1);

            // Nama Barang
            sheet.getRange(`B${barangStartRow + index}`)
                .setValue(nama);

            // Qty
            sheet.getRange(`E${barangStartRow + index}`)
                .setValue(qty);

            // Harga
            sheet.getRange(`G${barangStartRow + index}`)
                .setValue(harga);
        });

        // Sama seperti service: kosongkan sisa baris template barang yang
        // belum terisi supaya tidak ada sisa teks template.
        for (let i = barangRows.length; i < BARANG_TEMPLATE; i++) {

            const row = barangStartRow + i;

            sheet.getRange(`A${row}`).setValue('');
            sheet.getRange(`B${row}`).setValue('');
            sheet.getRange(`E${row}`).setValue('');
            sheet.getRange(`G${row}`).setValue('');

        }

    }

    window.syncServicesToSpreadsheet = syncServicesToSpreadsheet;

    let workbookData;

    // Muat workbook
    if (window.savedSpreadsheet) {

        try {

            workbookData = JSON.parse(window.savedSpreadsheet);

        } catch (e) {

            console.error('Spreadsheet JSON tidak valid', e);

            workbookData = JSON.parse(standardWorkbook);

        }

    } else {

        // Halaman Create
        workbookData = JSON.parse(standardWorkbook);
    }

    loadWorkbook(workbookData);

    syncServicesToSpreadsheet();

    // Jika halaman Show, jadikan read-only
    if (window.isForecastingReadOnly && workbook) {
        (async () => {
            const permission = workbook.getWorkbookPermission();

            await permission.setReadOnly();
            permission.setPermissionDialogVisible(false);
        })();
    }

    // Simpan workbook ke hidden input sebelum submit
    const form = document.getElementById('forecasting-form');

    if (form) {

        form.addEventListener('submit', async function (e) {

            e.preventDefault();

            try {

                if (!workbook) {
                    console.error('Workbook belum tersedia.');
                    return;
                }

                await workbook.endEditingAsync(true);

                // ===== VALIDASI =====
                let firstError = null;

                document.querySelectorAll('.service-select, .service-vendor, .service-harga, .barang-id, .barang-jumlah')
                    .forEach(el => el.classList.remove('border-red-500'));

                const errors = [];

                document.querySelectorAll('.service-row').forEach((row, index) => {

                    const service = row.querySelector('.service-select');
                    const vendor = row.querySelector('.service-vendor');
                    const harga = row.querySelector('.service-harga');

                    if (!service.value) {
                        service.classList.add('border-red-500');
                        firstError ??= service;
                        errors.push(`Service baris ${index + 1}: Service belum dipilih`);
                    }

                    if (vendor && !vendor.value) {
                        vendor.classList.add('border-red-500');
                        firstError ??= vendor;
                        errors.push(`Service baris ${index + 1}: Vendor belum dipilih`);
                    }

                    if (
                        harga &&
                        !harga.closest('.service-harga-wrapper').classList.contains('hidden') &&
                        !harga.value.trim()
                    ) {
                        harga.classList.add('border-red-500');
                        firstError ??= harga;
                        errors.push(`Service baris ${index + 1}: HPP belum diisi`);
                    }
                });

                document.querySelectorAll('.barang-row').forEach((row, index) => {

                    const barang = row.querySelector('.barang-id');
                    const jumlah = row.querySelector('.barang-jumlah');

                    if (!barang.value) {
                        barang.classList.add('border-red-500');
                        firstError ??= barang;
                        errors.push(`Barang baris ${index + 1}: Barang belum dipilih`);
                    }

                    if (!jumlah.value || Number(jumlah.value) <= 0) {
                        jumlah.classList.add('border-red-500');
                        firstError ??= jumlah;
                        errors.push(`Barang baris ${index + 1}: Jumlah belum diisi`);
                    }
                });

                if (firstError) {

                    firstError.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });

                    firstError.focus();

                    Swal.fire({
                        icon: 'warning',
                        title: 'Data belum lengkap',
                        html: errors.join('<br>'),
                        confirmButtonText: 'OK'
                    });

                    return;
                }
                // ===== END VALIDASI =====

                const snapshot = workbook.save();

                    document.getElementById('spreadsheet_json').value =
                        JSON.stringify(snapshot);

                    const btn =
                        document.getElementById('btnSimpanForecasting') ??
                        document.getElementById('btnUpdateForecasting');

                    if (btn) {

                        btn.disabled = true;

                        btn.classList.add(
                            'opacity-70',
                            'cursor-not-allowed',
                            'pointer-events-none'
                        );

                        btn.innerHTML = btn.id === 'btnUpdateForecasting'
                            ? `
                                <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                </svg>
                                Mengupdate...
                            `
                            : `
                                <svg class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                </svg>
                                Menyimpan...
                            `;
                    }

                    this.submit();

            } catch (error) {

                console.error('Save workbook gagal:', error);

            }

        });

    }

});