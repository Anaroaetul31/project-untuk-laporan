@extends('layouts.app')

@section('title', 'Buat Purchase Order Baru')
@section('page_header', 'Form Input Purchase Order')

@section('content')
<div class="mb-4">
    <a href="{{ route('purchase_order.index') }}" class="btn btn-light border btn-sm text-secondary mb-2">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar PO
    </a>
    <h4 class="fw-bold">Buat Purchase Order Baru</h4>
</div>

<form action="{{ route('purchase_order.store') }}" method="POST" id="formPO">
    @csrf
    <div class="row g-4">
        <!-- Main Form Details -->
        <div class="col-lg-4">
            <div class="card card-custom">
                <div class="card-header bg-transparent border-bottom p-3">
                    <h6 class="mb-0 fw-bold"><i class="fa-solid fa-circle-info me-2 text-primary"></i>Informasi PO & Toko</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Kode PO (Otomatis)</label>
                        <input type="text" class="form-control bg-light fw-bold text-primary" value="{{ $kodePo }}" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Tanggal Pemesanan <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_po" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Pilih Pemasok / Toko <span class="text-danger">*</span></label>
                        <select name="pemasok_id" id="selectPemasok" class="form-select" required>
                            <option value="">-- Pilih Toko / Supplier --</option>
                            @foreach($pemasok as $p)
                                <option value="{{ $p->id }}" 
                                    data-bank="{{ $p->nama_bank }}" 
                                    data-rekening="{{ $p->nomor_rekening }}" 
                                    data-alamat="{{ $p->alamat }}"
                                    data-telepon="{{ $p->telepon }}">
                                    {{ $p->nama_pemasok }} ({{ $p->kode_pemasok }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Pemasok Detail Info Display -->
                    <div id="detailPemasokBox" class="p-3 bg-light rounded-3 border d-none mb-3">
                        <div class="fw-bold text-dark mb-1" id="infoNamaToko"></div>
                        <div class="small text-muted mb-1" id="infoAlamatToko"></div>
                        <div class="small text-muted fw-semibold" id="infoRekeningToko"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Opsi Pajak (PPN)</label>
                        <div class="form-check form-switch card p-2 bg-light border ps-5 mb-0">
                            <input class="form-check-input ms-n4 me-2" type="checkbox" name="kena_ppn" value="1" id="checkPPN">
                            <label class="form-check-input-label fw-medium text-dark cursor-pointer mb-0" for="checkPPN">
                                Kenakan PPN 11%
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium">Catatan Pemesanan</label>
                        <textarea name="catatan" class="form-control" rows="3" placeholder="Catatan tambahan misal: Pengiriman paling lambat tgl 10..."></textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Items Table Input -->
        <div class="col-lg-8">
            <div class="card card-custom">
                <div class="card-header bg-transparent border-bottom p-3 d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="fa-solid fa-list-check me-2 text-primary"></i>Daftar Barang yang Dipesan</h6>
                    <button type="button" class="btn btn-sm btn-primary-custom" id="btnTambahBaris">
                        <i class="fa-solid fa-plus me-1"></i> Tambah Baris Barang
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-custom" id="tableBarang">
                            <thead>
                                <tr>
                                    <th style="width: 35%;">Barang <span class="text-danger">*</span></th>
                                    <th style="width: 20%;">Harga Satuan (Rp) <span class="text-danger">*</span></th>
                                    <th style="width: 15%;">Qty <span class="text-danger">*</span></th>
                                    <th style="width: 25%;">Subtotal (Rp)</th>
                                    <th style="width: 5%;"></th>
                                </tr>
                            </thead>
                            <tbody id="tbodyBarang">
                                <!-- Baris Pertama -->
                                <tr class="row-item">
                                    <td>
                                        <select name="barang_id[]" class="form-select select-barang" required>
                                            <option value="">-- Pilih Barang --</option>
                                            @foreach($barang as $b)
                                                <option value="{{ $b->id }}" data-harga="{{ $b->harga_beli }}">{{ $b->nama_barang }} ({{ $b->kode_barang }})</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="harga_satuan[]" class="form-control input-harga" min="0" value="0" required>
                                    </td>
                                    <td>
                                        <input type="number" name="jumlah[]" class="form-control input-qty" min="1" value="1" required>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control bg-light input-subtotal fw-bold" value="0" readonly>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-light text-danger btn-hapus-baris" disabled>
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Footer Summary Calculations -->
                <div class="card-footer bg-light p-3">
                    <div class="row justify-content-end">
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Subtotal Items:</span>
                                <span class="fw-semibold" id="textSubtotal">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">PPN (11%):</span>
                                <span class="fw-semibold text-info" id="textPPN">Rp 0</span>
                            </div>
                            <hr class="my-2">
                            <div class="d-flex justify-content-between fs-5 fw-bold text-dark">
                                <span>Grand Total:</span>
                                <span class="text-primary" id="textGrandTotal">Rp 0</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 text-end">
                <a href="{{ route('purchase_order.index') }}" class="btn btn-light me-2">Batal</a>
                <button type="submit" class="btn btn-primary-custom btn-lg px-4">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Simpan & Buat Nota PO
                </button>
            </div>
        </div>
    </div>
</form>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Show Pemasok Detail Info on Change
    $('#selectPemasok').on('change', function() {
        let opt = $(this).find(':selected');
        let bank = opt.data('bank');
        let rek = opt.data('rekening');
        let alamat = opt.data('alamat');
        let telp = opt.data('telepon');

        if ($(this).val()) {
            $('#infoNamaToko').text(opt.text().trim());
            $('#infoAlamatToko').text(alamat ? 'Alamat: ' + alamat : 'Alamat: -');
            $('#infoRekeningToko').text(bank || rek ? 'Rek: ' + (bank || '') + ' ' + (rek || '') + ' (Hp: ' + (telp || '-') + ')' : 'Rekening: -');
            $('#detailPemasokBox').removeClass('d-none');
        } else {
            $('#detailPemasokBox').addClass('d-none');
        }
    });

    // Auto set harga when selecting barang
    $(document).on('change', '.select-barang', function() {
        let harga = $(this).find(':selected').data('harga') || 0;
        let tr = $(this).closest('tr');
        tr.find('.input-harga').val(harga);
        kalkulasiBaris(tr);
    });

    // Recalculate row on input change
    $(document).on('input', '.input-harga, .input-qty', function() {
        let tr = $(this).closest('tr');
        kalkulasiBaris(tr);
    });

    // PPN checkbox toggle
    $('#checkPPN').on('change', function() {
        hitungkanSemua();
    });

    // Tambah Baris Barang
    $('#btnTambahBaris').on('click', function() {
        let firstRow = $('#tbodyBarang tr:first').clone();
        firstRow.find('select').val('');
        firstRow.find('.input-harga').val(0);
        firstRow.find('.input-qty').val(1);
        firstRow.find('.input-subtotal').val('0');
        firstRow.find('.btn-hapus-baris').prop('disabled', false);
        $('#tbodyBarang').append(firstRow);
        updateButtonHapus();
    });

    // Hapus Baris Barang
    $(document).on('click', '.btn-hapus-baris', function() {
        if ($('#tbodyBarang tr').length > 1) {
            $(this).closest('tr').remove();
            updateButtonHapus();
            hitungkanSemua();
        }
    });

    function updateButtonHapus() {
        if ($('#tbodyBarang tr').length <= 1) {
            $('#tbodyBarang tr:first .btn-hapus-baris').prop('disabled', true);
        } else {
            $('#tbodyBarang .btn-hapus-baris').prop('disabled', false);
        }
    }

    function kalkulasiBaris(tr) {
        let harga = parseFloat(tr.find('.input-harga').val()) || 0;
        let qty = parseInt(tr.find('.input-qty').val()) || 0;
        let sub = harga * qty;
        tr.find('.input-subtotal').val(formatRupiahNumber(sub));
        hitungkanSemua();
    }

    function hitungkanSemua() {
        let subtotal = 0;
        $('#tbodyBarang tr').each(function() {
            let harga = parseFloat($(this).find('.input-harga').val()) || 0;
            let qty = parseInt($(this).find('.input-qty').val()) || 0;
            subtotal += (harga * qty);
        });

        let kenaPpn = $('#checkPPN').is(':checked');
        let ppn = kenaPpn ? (subtotal * 0.11) : 0;
        let grandTotal = subtotal + ppn;

        $('#textSubtotal').text('Rp ' + formatRupiahNumber(subtotal));
        $('#textPPN').text('Rp ' + formatRupiahNumber(ppn));
        $('#textGrandTotal').text('Rp ' + formatRupiahNumber(grandTotal));
    }

    function formatRupiahNumber(num) {
        return new Intl.NumberFormat('id-ID').format(num);
    }
});
</script>
@endsection
