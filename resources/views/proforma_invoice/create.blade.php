@extends('layouts.app')

@section('title', 'Buat Proforma Invoice')

@section('content')
<div class="space-y-6 max-w-5xl mx-auto">
    <!-- Header Page Banner -->
    <div class="relative overflow-hidden p-6 sm:p-8 bg-gradient-to-r from-primary-900 via-primary-800 to-primary-950 rounded-3xl text-white shadow-xl border border-primary-700/50">
        <div class="absolute -right-10 -bottom-10 w-60 h-60 bg-accent/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div class="space-y-1">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-accent/20 border border-accent/30 text-accent text-xs font-extrabold uppercase tracking-widest backdrop-blur-md">
                    Formulir Proforma
                </div>
                <h1 class="text-3xl font-black tracking-tight text-white">Buat Proforma Invoice Baru</h1>
                <p class="text-sm text-primary-200/90 max-w-xl">Pilih pelanggan corporate untuk memuat daftar layanan aktif secara otomatis.</p>
            </div>
            <a href="{{ route('proforma-invoice.index') }}" class="px-5 py-3 rounded-2xl border border-primary-700 text-white font-extrabold text-xs uppercase tracking-wider hover:bg-primary-800 transition-colors shrink-0">
                Kembali
            </a>
        </div>
    </div>

    @if(session('error'))
    <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl text-sm font-medium">
        {{ session('error') }}
    </div>
    @endif

    <form action="{{ route('proforma-invoice.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Card Informasi Utama -->
        <div class="p-6 sm:p-8 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl space-y-6 shadow-sm">
            <div class="flex items-center gap-3 pb-3 border-b border-primary-100 dark:border-primary-800">
                <div class="w-10 h-10 rounded-xl bg-accent/10 text-accent flex items-center justify-center font-black text-sm">1</div>
                <h2 class="text-lg font-black text-primary-900 dark:text-white">Informasi Proforma Invoice</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-extrabold text-primary-500 dark:text-primary-400 uppercase tracking-wider mb-2">No. Proforma Invoice</label>
                    <input type="text" name="nomor_proforma" value="{{ old('nomor_proforma', $autoNomor) }}" required class="w-full px-4 py-3 rounded-xl border border-primary-200 dark:border-primary-800 dark:bg-primary-950 dark:text-white font-bold focus:ring-2 focus:ring-accent focus:outline-none">
                    @error('nomor_proforma') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-primary-500 dark:text-primary-400 uppercase tracking-wider mb-2">Pelanggan Corporate</label>
                    <select name="pelanggan_corporate_id" id="pelangganSelect" required class="w-full px-4 py-3 rounded-xl border border-primary-200 dark:border-primary-800 dark:bg-primary-950 dark:text-white font-semibold focus:ring-2 focus:ring-accent focus:outline-none">
                        <option value="">-- Pilih Pelanggan Corporate --</option>
                        @foreach($pelanggans as $pelanggan)
                        <option value="{{ $pelanggan->id }}" {{ (old('pelanggan_corporate_id') == $pelanggan->id || request('pelanggan_id') == $pelanggan->id) ? 'selected' : '' }}>
                            {{ $pelanggan->nama_corporate }} ({{ $pelanggan->kode_pelanggan_corporate }})
                        </option>
                        @endforeach
                    </select>
                    @error('pelanggan_corporate_id') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-primary-500 dark:text-primary-400 uppercase tracking-wider mb-2">Tanggal Terbit Dokumen</label>
                    <input type="date" name="tgl" value="{{ old('tgl', date('Y-m-d')) }}" required class="w-full px-4 py-3 rounded-xl border border-primary-200 dark:border-primary-800 dark:bg-primary-950 dark:text-white font-medium focus:ring-2 focus:ring-accent focus:outline-none">
                    @error('tgl') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-primary-500 dark:text-primary-400 uppercase tracking-wider mb-2">Syarat Pembayaran / TOP (Jumlah Hari)</label>
                    <input type="number" name="syarat_bayar" id="syaratBayar" value="{{ old('syarat_bayar', 14) }}" min="0" required class="w-full px-4 py-3 rounded-xl border border-primary-200 dark:border-primary-800 dark:bg-primary-950 dark:text-white font-medium focus:ring-2 focus:ring-accent focus:outline-none">
                    @error('syarat_bayar') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        <!-- Card Detail Item / Service -->
        <div class="p-6 sm:p-8 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl space-y-6 shadow-sm">
            <div class="flex items-center justify-between pb-3 border-b border-primary-100 dark:border-primary-800">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-accent/10 text-accent flex items-center justify-center font-black text-sm">2</div>
                    <h2 class="text-lg font-black text-primary-900 dark:text-white">Daftar Service / Item Layanan</h2>
                </div>
                <button type="button" id="addItemBtn" class="px-4 py-2 rounded-xl bg-primary-100 dark:bg-primary-800 text-primary-900 dark:text-white text-xs font-extrabold hover:bg-accent hover:text-white transition-colors shadow-sm">
                    + Tambah Baris Manual
                </button>
            </div>

            <div id="serviceLoading" class="hidden p-4 rounded-2xl bg-accent/10 border border-accent/20 text-accent text-xs font-bold animate-pulse flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-accent animate-ping"></span>
                Memuat daftar layanan aktif milik pelanggan...
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-xs font-extrabold text-primary-400 dark:text-primary-500 uppercase tracking-wider border-b border-primary-100 dark:border-primary-800">
                            <th class="py-3 px-2">Deskripsi Layanan / Item</th>
                            <th class="py-3 px-2 w-44 text-right">Harga Unit (Rp)</th>
                            <th class="py-3 px-2 w-64 text-right">Pajak (Rp)</th>
                            <th class="py-3 px-2 w-44 text-right">Total Item (Rp)</th>
                            <th class="py-3 px-2 w-12 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="itemTableBody" class="divide-y divide-primary-50 dark:divide-primary-800/60">
                        <!-- Dynamic Item Rows -->
                    </tbody>
                </table>
            </div>

            <!-- Summary Totals -->
            <div class="pt-6 border-t border-primary-100 dark:border-primary-800 flex flex-col items-end space-y-2">
                <div class="flex items-center justify-between w-full md:w-80 text-sm">
                    <span class="font-extrabold text-primary-500">Subtotal:</span>
                    <span class="font-bold text-primary-900 dark:text-white" id="textSubtotal">Rp 0</span>
                </div>
                <div class="flex items-center justify-between w-full md:w-80 text-sm">
                    <span class="font-extrabold text-primary-500">Total Pajak:</span>
                    <span class="font-bold text-primary-900 dark:text-white" id="textPajak">Rp 0</span>
                </div>
                <div class="flex items-center justify-between w-full md:w-80 text-sm">
                    <span class="font-extrabold text-primary-500">Potongan / Diskon:</span>
                    <input type="text" name="potongan" id="inputPotongan" value="0" class="w-36 px-3 py-1.5 text-right rounded-xl border border-primary-200 dark:border-primary-800 dark:bg-primary-950 text-sm font-bold focus:ring-2 focus:ring-accent focus:outline-none">
                </div>
                <div class="flex items-center justify-between w-full md:w-80 text-base pt-3 border-t border-primary-200 dark:border-primary-800 bg-accent/5 p-4 rounded-2xl border border-accent/20 mt-2">
                    <span class="font-black text-primary-900 dark:text-white">Grand Total:</span>
                    <span class="font-black text-accent text-xl tracking-tight" id="textGrandTotal">Rp 0</span>
                </div>
            </div>
        </div>

        <!-- Card Kolom Pembayaran & Tagihan -->
        <div class="p-6 sm:p-8 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl space-y-6 shadow-sm">
            <div class="flex items-center gap-3 pb-3 border-b border-primary-100 dark:border-primary-800">
                <div class="w-10 h-10 rounded-xl bg-accent/10 text-accent flex items-center justify-center font-black text-sm">3</div>
                <h2 class="text-lg font-black text-primary-900 dark:text-white">Catatan & Instruksi Pembayaran</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-extrabold text-primary-500 dark:text-primary-400 uppercase tracking-wider mb-2">Kolom Pembayaran (Info Rekening Bank / Instruksi Transfer)</label>
                    <textarea name="kolom_pembayaran" rows="4" class="w-full px-4 py-3 rounded-xl border border-primary-200 dark:border-primary-800 dark:bg-primary-950 dark:text-white text-sm focus:ring-2 focus:ring-accent focus:outline-none">Pembayaran dapat ditransfer ke:
@foreach($rekenings as $rek)
No. Rek: {{ $rek->nomor_rekening }} a.n {{ $rek->atas_nama }}@if($rek->nomor_va) (No. VA: {{ $rek->nomor_va }})@endif

@endforeach</textarea>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-primary-500 dark:text-primary-400 uppercase tracking-wider mb-2">Kolom Tagihan (Catatan / Syarat Pembayaran)</label>
                    <textarea name="kolom_tagihan" rows="4" class="w-full px-4 py-3 rounded-xl border border-primary-200 dark:border-primary-800 dark:bg-primary-950 dark:text-white text-sm focus:ring-2 focus:ring-accent focus:outline-none">Syarat & Ketentuan Pembayaran Sesuai Proposal Teknis:
- Harap cantumkan no. proforma invoice pada keterangan transfer.
- Bukti pembayaran dikirimkan melalui email ke finance@fibertrust.co.id</textarea>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4">
            <button type="submit" class="px-8 py-3.5 rounded-2xl bg-accent text-white font-extrabold hover:bg-accent/90 transition-all shadow-lg shadow-accent/30 transform hover:-translate-y-0.5">
                Simpan Draft Proforma Invoice
            </button>
        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    let rowIndex = 0;
    window.pajakRate = {{ $pajakRate ?? 11 }};

    function formatRibuan(val) {
        return val.toString().replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function unformatRibuan(val) {
        if (!val) return 0;
        return parseFloat(val.toString().replace(/\./g, '')) || 0;
    }

    function formatInputWithCursor(el) {
        let cursorPosition = el.selectionStart;
        let originalVal = el.value;
        let digitsBeforeCursor = originalVal.substring(0, cursorPosition).replace(/\D/g, "").length;

        let cleanVal = originalVal.replace(/\D/g, "");
        if (cleanVal === "") {
            el.value = "";
            return;
        }

        let formattedVal = formatRibuan(cleanVal);
        el.value = formattedVal;

        let newCursor = 0;
        let digitsCounted = 0;
        for (let i = 0; i < formattedVal.length; i++) {
            if (digitsCounted === digitsBeforeCursor) {
                newCursor = i;
                break;
            }
            if (/\d/.test(formattedVal[i])) {
                digitsCounted++;
            }
        }
        if (digitsCounted < digitsBeforeCursor || (newCursor === 0 && digitsBeforeCursor > 0)) {
            newCursor = formattedVal.length;
        }

        try {
            el.setSelectionRange(newCursor, newCursor);
        } catch(e) {}
    }

    function addRow(deskripsi = '', harga = 0, pajak = 0, serviceId = '', isPajak = true, customRate = null) {
        const ratePajak = customRate !== null ? customRate : (window.pajakRate || 11);
        const valHarga = unformatRibuan(harga);
        let valPajak = unformatRibuan(pajak);

        if (isPajak && valPajak === 0 && valHarga > 0) {
            valPajak = Math.round(valHarga * (ratePajak / 100));
        } else if (!isPajak) {
            valPajak = 0;
        }

        const checked = isPajak ? 'checked' : '';
        const total = valHarga + valPajak;

        const badgeClass = isPajak 
            ? 'bg-emerald-50 dark:bg-emerald-950/60 border-emerald-200/80 dark:border-emerald-800/80 text-emerald-700 dark:text-emerald-300'
            : 'bg-primary-100/70 dark:bg-primary-800/50 border-primary-200/60 dark:border-primary-700/60 text-primary-400 dark:text-primary-500';

        const html = `
            <tr id="row_${rowIndex}" data-rate="${ratePajak}" class="hover:bg-primary-50/50 dark:hover:bg-primary-800/20 transition-colors">
                <td class="py-2.5 px-2">
                    <input type="hidden" name="details[${rowIndex}][pelanggan_corporate_service_id]" value="${(serviceId && serviceId !== 'null' && serviceId !== 'undefined') ? serviceId : ''}">
                    <input type="text" name="details[${rowIndex}][deskripsi_item]" value="${deskripsi}" required placeholder="Nama / Deskripsi Layanan" class="w-full px-3.5 py-2.5 text-sm rounded-xl border border-primary-200 dark:border-primary-800 dark:bg-primary-950 dark:text-white font-semibold focus:ring-2 focus:ring-accent focus:outline-none">
                </td>
                <td class="py-2.5 px-2">
                    <input type="text" name="details[${rowIndex}][harga]" value="${formatRibuan(valHarga)}" required class="input-harga w-full px-3.5 py-2.5 text-sm text-right rounded-xl border border-primary-200 dark:border-primary-800 dark:bg-primary-950 dark:text-white font-extrabold focus:ring-2 focus:ring-accent focus:outline-none" oninput="formatAndCalcRow(${rowIndex}, this)">
                </td>
                <td class="py-2.5 px-2">
                    <div class="flex items-center gap-1.5 w-full rounded-xl border border-primary-200 dark:border-primary-800 bg-white dark:bg-primary-950 px-2 py-1 focus-within:ring-2 focus-within:ring-accent focus-within:border-accent transition-all">
                        <label id="pajak_badge_${rowIndex}" class="shrink-0 flex items-center gap-1 px-1.5 py-1 rounded-lg border cursor-pointer select-none transition-colors ${badgeClass}">
                            <input type="checkbox" class="chk-pajak w-3.5 h-3.5 rounded text-emerald-600 focus:ring-emerald-500 accent-emerald-600 cursor-pointer" onchange="togglePajakRow(${rowIndex})" ${checked}>
                            <span class="text-[11px] font-black tracking-tight">${ratePajak}%</span>
                        </label>
                        <input type="text" name="details[${rowIndex}][pajak]" value="${formatRibuan(valPajak)}" ${isPajak ? '' : 'readonly'} class="input-pajak flex-1 min-w-0 py-1 text-sm text-right bg-transparent text-primary-900 dark:text-white font-extrabold focus:outline-none disabled:opacity-50" oninput="formatAndCalcRow(${rowIndex}, this)">
                    </div>
                </td>
                <td class="py-2.5 px-2">
                    <input type="text" name="details[${rowIndex}][total]" value="${formatRibuan(total)}" readonly class="input-total w-full px-3.5 py-2.5 text-sm text-right rounded-xl border border-primary-200 dark:border-primary-800 dark:bg-primary-900/60 dark:text-accent font-black">
                </td>
                <td class="py-2.5 px-2 text-center">
                    <button type="button" onclick="removeRow(${rowIndex})" class="p-2 text-rose-500 hover:text-rose-700 hover:bg-rose-50 dark:hover:bg-rose-950/40 rounded-xl transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </td>
            </tr>
        `;
        $('#itemTableBody').append(html);
        rowIndex++;
        calculateTotals();
    }

    function togglePajakRow(idx) {
        const chk = $(`#row_${idx} .chk-pajak`).is(':checked');
        const inputHarga = $(`#row_${idx} .input-harga`);
        const inputPajak = $(`#row_${idx} .input-pajak`);
        const badge = $(`#pajak_badge_${idx}`);
        const rawHarga = unformatRibuan(inputHarga.val());
        const ratePajak = parseFloat($(`#row_${idx}`).attr('data-rate')) || window.pajakRate || 11;

        if (chk) {
            inputPajak.removeAttr('readonly');
            const calcPajak = Math.round(rawHarga * (ratePajak / 100));
            inputPajak.val(formatRibuan(calcPajak));
            badge.removeClass('bg-primary-100/70 dark:bg-primary-800/50 border-primary-200/60 dark:border-primary-700/60 text-primary-400 dark:text-primary-500')
                 .addClass('bg-emerald-50 dark:bg-emerald-950/60 border-emerald-200/80 dark:border-emerald-800/80 text-emerald-700 dark:text-emerald-300');
        } else {
            inputPajak.attr('readonly', 'readonly');
            inputPajak.val('0');
            badge.removeClass('bg-emerald-50 dark:bg-emerald-950/60 border-emerald-200/80 dark:border-emerald-800/80 text-emerald-700 dark:text-emerald-300')
                 .addClass('bg-primary-100/70 dark:bg-primary-800/50 border-primary-200/60 dark:border-primary-700/60 text-primary-400 dark:text-primary-500');
        }
        formatAndCalcRow(idx, null);
    }

    function formatAndCalcRow(idx, targetEl) {
        if (targetEl) {
            formatInputWithCursor(targetEl);
        }
        const chk = $(`#row_${idx} .chk-pajak`).is(':checked');
        const inputHarga = $(`#row_${idx} .input-harga`);
        const inputPajak = $(`#row_${idx} .input-pajak`);
        const ratePajak = parseFloat($(`#row_${idx}`).attr('data-rate')) || window.pajakRate || 11;

        const rawHarga = unformatRibuan(inputHarga.val());

        if (targetEl && $(targetEl).hasClass('input-harga') && chk) {
            const autoPajak = Math.round(rawHarga * (ratePajak / 100));
            inputPajak.val(formatRibuan(autoPajak));
        }

        const rawPajak = unformatRibuan(inputPajak.val());
        const total = rawHarga + rawPajak;

        $(`#row_${idx} .input-total`).val(formatRibuan(total));
        calculateTotals();
    }

    function removeRow(idx) {
        $(`#row_${idx}`).remove();
        calculateTotals();
    }

    function calculateTotals() {
        let subtotal = 0;
        let totalPajak = 0;

        $('.input-harga').each(function() {
            subtotal += unformatRibuan($(this).val());
        });

        $('.input-pajak').each(function() {
            totalPajak += unformatRibuan($(this).val());
        });

        const rawPotongan = unformatRibuan($('#inputPotongan').val());
        const grandTotal = (subtotal + totalPajak) - rawPotongan;

        $('#textSubtotal').text('Rp ' + subtotal.toLocaleString('id-ID'));
        $('#textPajak').text('Rp ' + totalPajak.toLocaleString('id-ID'));
        $('#textGrandTotal').text('Rp ' + (grandTotal > 0 ? grandTotal : 0).toLocaleString('id-ID'));
    }

    $('#addItemBtn').on('click', function() {
        addRow();
    });

    $('#inputPotongan').on('input', function() {
        formatInputWithCursor(this);
        calculateTotals();
    });

    $('#pelangganSelect').on('change', function() {
        const pelangganId = $(this).val();
        $('#itemTableBody').empty();
        if (!pelangganId) return;

        $('#serviceLoading').removeClass('hidden');

        $.ajax({
            url: '/proforma-invoice/get-corporate-services/' + pelangganId,
            type: 'GET',
            success: function(res) {
                $('#serviceLoading').addClass('hidden');
                if (res.pajak_rate) {
                    window.pajakRate = res.pajak_rate;
                }
                if (res.syarat_bayar) {
                    $('input[name="syarat_bayar"]').val(res.syarat_bayar);
                }
                if (res.kolom_pembayaran) {
                    $('textarea[name="kolom_pembayaran"]').val(res.kolom_pembayaran);
                }
                if (res.kolom_tagihan) {
                    $('textarea[name="kolom_tagihan"]').val(res.kolom_tagihan);
                }
                if (res.success && res.data.length > 0) {
                    res.data.forEach(function(item) {
                        const desc = item.deskripsi || 'Layanan / Barang';
                        const harga = item.harga || 0;
                        const pajak = item.pajak || 0;
                        const serviceId = item.service_id || null;
                        const isPajak = item.is_pajak !== undefined ? item.is_pajak : (pajak > 0);
                        const rate = item.pajak_rate || res.pajak_rate;
                        addRow(desc, harga, pajak, serviceId, isPajak, rate);
                    });
                } else {
                    addRow();
                }
            },
            error: function() {
                $('#serviceLoading').addClass('hidden');
                addRow();
            }
        });
    });

    $(document).ready(function() {
        if ($('#pelangganSelect').val()) {
            $('#pelangganSelect').trigger('change');
        } else {
            addRow();
        }
    });
</script>
@endsection
