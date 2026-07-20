@extends('layouts.app')

@section('title', 'Formulir Proposal Teknis')

@section('content')
<div class="flex flex-col gap-8 w-full max-w-full px-6 mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Formulir Proposal Teknis</h1>
            <p class="text-sm text-gray-500 mt-1">Silakan lengkapi informasi pelanggan dan parameter utama proposal.</p>
        </div>
        <a href="{{ route('proposal-teknis.index') }}" class="px-4 py-2 bg-gray-100 border border-gray-200 text-gray-700 hover:bg-gray-200 rounded-lg text-sm font-semibold transition-colors">
            Batal
        </a>
    </div>

    @if($errors->any())
        <div class="p-4 bg-red-50 text-red-700 border border-red-200 rounded-lg mb-6">
            <ul class="list-disc pl-5 text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white p-8 rounded-lg border border-gray-200 shadow-sm">
        <form action="{{ route('proposal-teknis.store') }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-16 gap-y-10 mb-12">
                <!-- Row 1 -->
                <div>
                    <label class="block text-sm font-bold text-gray-800 mb-3">Survey ID / Pelanggan <span class="text-red-500">*</span></label>
                    <select name="pelanggan_corporate_id" id="pelanggan_corporate_id" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 focus:border-gray-400 block px-4 py-3" required>
                        <option value="">Pilih Survey...</option>
                        @foreach($surveys as $survey)
                            <option value="{{ $survey->id }}" {{ old('pelanggan_corporate_id') == $survey->id ? 'selected' : '' }}>
                                {{ $survey->kode_pelanggan_corporate }} - {{ $survey->nama_corporate }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-800 mb-3">Nama Pelanggan</label>
                    <input type="text" id="info-nama" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block px-4 py-3" readonly>
                </div>

                <!-- Row 2 -->
                <div>
                    <label class="block text-sm font-bold text-gray-800 mb-3">Email Pelanggan</label>
                    <input type="text" id="info-email" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block px-4 py-3" readonly>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-800 mb-3">Tanggal Dibuat <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_dibuat" value="{{ old('tanggal_dibuat', date('Y-m-d')) }}" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 focus:border-gray-400 block px-4 py-3" required>
                </div>

                <!-- Row 3 -->
                <div>
                    <label class="block text-sm font-bold text-gray-800 mb-3">Masa Berlaku (Hari) <span class="text-red-500">*</span></label>
                    <input type="number" name="masa_berlaku" value="{{ old('masa_berlaku', 30) }}" min="1" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 focus:border-gray-400 block px-4 py-3" required>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-800 mb-3">Estimasi Installasi (Hari) <span class="text-red-500">*</span></label>
                    <input type="number" name="estimasi_installasi" value="{{ old('estimasi_installasi', 7) }}" min="1" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 focus:border-gray-400 block px-4 py-3" required>
                </div>
            </div>

            <hr class="border-gray-200 mb-6">

            <!-- Tabel BoQ -->
            <div class="mb-8">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-gray-900">
                        List Data Barang
                    </h3>
                    <button type="button" id="btn-add-item" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 border border-gray-200 text-gray-700 rounded-lg text-sm font-semibold transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                        Tambah Baris
                    </button>
                </div>
                <div class="border border-gray-200 rounded-lg overflow-x-auto">
                    <table class="w-full text-left text-sm" id="boq-table">
                        <thead class="bg-gray-50 text-gray-600 font-bold uppercase text-[11px] tracking-wide border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-4 min-w-[300px]">NAMA BARANG / MATERIAL</th>
                                <th class="px-6 py-4 w-48">HARGA SATUAN (RP)</th>
                                <th class="px-6 py-4 w-32">QTY</th>
                                <th class="px-6 py-4 w-56">SUBTOTAL (RP)</th>
                                <th class="px-6 py-4 w-20 text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody id="boq-body" class="divide-y divide-gray-200 text-gray-800">
                            <tr class="item-row bg-white">
                                <td class="p-3">
                                    <input type="text" name="items[0][nama_barang]" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 focus:border-gray-400 block p-2.5" placeholder="Contoh: Kabel FO" required>
                                </td>
                                <td class="p-3">
                                    <input type="number" name="items[0][harga]" class="harga-input w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 focus:border-gray-400 block p-2.5" value="0" min="0" required>
                                </td>
                                <td class="p-3">
                                    <input type="number" name="items[0][qty]" class="qty-input w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 focus:border-gray-400 block p-2.5" value="1" min="1" required>
                                </td>
                                <td class="p-3">
                                    <input type="text" name="items[0][subtotal]" class="subtotal-input w-full bg-gray-100 border border-gray-200 text-gray-900 text-sm rounded-lg font-bold block p-2.5 cursor-not-allowed" value="0" readonly>
                                </td>
                                <td class="p-3 text-center">
                                    <button type="button" class="btn-remove-item text-red-500 hover:bg-red-50 p-2 rounded-lg transition-colors tooltip" data-tip="Hapus Baris">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot class="bg-gray-50 border-t border-gray-200">
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-right font-bold text-gray-900">TOTAL BARANG (Rp) :</td>
                                <td class="px-6 py-4 font-black text-[#e91e63] text-lg" id="grand-total">0</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex items-center justify-end mt-8">
                <button type="submit" id="btn-next" class="px-6 py-2.5 bg-[#e91e63] hover:bg-[#c2185b] text-white rounded-lg font-bold shadow-sm transition-colors flex items-center gap-2">
                    Lanjutkan &rarr;
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    let rowIdx = 1;

    function formatRupiah(number) {
        return new Intl.NumberFormat('id-ID').format(number);
    }

    function calculateTotal() {
        let grandTotal = 0;
        $('.item-row').each(function() {
            let harga = parseFloat($(this).find('.harga-input').val()) || 0;
            let qty = parseFloat($(this).find('.qty-input').val()) || 0;
            
            let subtotal = harga * qty;
            
            $(this).find('.subtotal-input').val(formatRupiah(subtotal));
            grandTotal += subtotal;
        });
        
        $('#grand-total').text(formatRupiah(grandTotal));
    }

    $(document).on('input', '.harga-input, .qty-input', function() {
        calculateTotal();
    });

    function addBoqRow(namaBarang = '', qty = 1) {
        let newRow = `
            <tr class="item-row bg-white">
                <td class="p-3">
                    <input type="text" name="items[${rowIdx}][nama_barang]" value="${namaBarang}" class="w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 focus:border-gray-400 block p-2.5" placeholder="Contoh: Konektor" required>
                </td>
                <td class="p-3">
                    <input type="number" name="items[${rowIdx}][harga]" class="harga-input w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 focus:border-gray-400 block p-2.5" value="0" min="0" required>
                </td>
                <td class="p-3">
                    <input type="number" name="items[${rowIdx}][qty]" class="qty-input w-full bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-1 focus:ring-gray-400 focus:border-gray-400 block p-2.5" value="${qty}" min="1" required>
                </td>
                <td class="p-3">
                    <input type="text" name="items[${rowIdx}][subtotal]" class="subtotal-input w-full bg-gray-100 border border-gray-200 text-gray-900 text-sm rounded-lg font-bold block p-2.5 cursor-not-allowed" value="0" readonly>
                </td>
                <td class="p-3 text-center">
                    <button type="button" class="btn-remove-item text-red-500 hover:bg-red-50 p-2 rounded-lg transition-colors tooltip" data-tip="Hapus Baris">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                    </button>
                </td>
            </tr>
        `;
        $('#boq-body').append(newRow);
        rowIdx++;
    }

    $('#btn-add-item').click(function() {
        addBoqRow('', 1);
    });

    $(document).on('click', '.btn-remove-item', function() {
        if($('.item-row').length > 1) {
            $(this).closest('tr').remove();
            calculateTotal();
        } else {
            Swal.fire({
                icon: 'warning',
                title: 'Tidak Bisa Dihapus',
                text: 'Minimal harus ada 1 baris material!',
                confirmButtonColor: '#e91e63'
            });
        }
    });

    $('#pelanggan_corporate_id').change(function() {
        const id = $(this).val();
        if(!id) {
            $('#info-nama').val('');
            $('#info-email').val('');
            return;
        }

        $('#info-nama').val('Memuat...');
        $('#info-email').val('Memuat...');

        $.ajax({
            url: `/proposal-teknis/survey-detail/${id}`,
            type: 'GET',
            success: function(res) {
                $('#info-nama').val(res.nama_corporate);
                $('#info-email').val(res.email_corporate || '-');

                // Clear and repopulate BOQ table with work order survey items
                $('#boq-body').empty();
                rowIdx = 0;

                if (res.items && res.items.length > 0) {
                    res.items.forEach(function(item) {
                        addBoqRow(item.nama_barang, item.jumlah);
                    });
                } else {
                    addBoqRow('', 1);
                }
                calculateTotal();
            },
            error: function() {
                $('#info-nama').val('Gagal memuat');
                $('#info-email').val('Gagal memuat');
            }
        });
    });

    if($('#pelanggan_corporate_id').val()) {
        $('#pelanggan_corporate_id').trigger('change');
    }

    calculateTotal();
});
</script>
@endpush
