@extends('layouts.app')

@section('title', 'Edit Proposal Teknis')

@section('content')
<div class="flex flex-col gap-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="{{ route('proposal-teknis.index') }}" class="text-primary-500 hover:text-primary-700 dark:hover:text-primary-300 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Edit Proposal Teknis</h1>
            </div>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Lakukan perubahan pada informasi layanan atau material proposal.</p>
        </div>
    </div>

    @if($errors->any())
    <div class="p-4 mb-4 text-sm text-rose-800 rounded-xl bg-rose-50 dark:bg-rose-900/20 dark:text-rose-400 border border-rose-200 dark:border-rose-800">
        <div class="font-bold mb-1">Terjadi Kesalahan:</div>
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form id="proposal-edit-form" action="{{ route('proposal-teknis.update', $proposal->id) }}" method="POST" class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm p-6 lg:p-8 space-y-8">
        @csrf
        @method('PUT')
        <fieldset @if($proposal->status == 'Approved') disabled @endif>
        
        <!-- Data Pelanggan -->
        <div class="space-y-6">
            <h4 class="font-bold text-primary-900 dark:text-white text-base border-b border-primary-100 dark:border-primary-800 pb-2">Data Pelanggan</h4>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-[13px] font-semibold text-primary-700 dark:text-primary-300 mb-2">Survey ID / Pelanggan</label>
                    <input type="text" class="w-full px-4 py-2.5 bg-primary-100 dark:bg-primary-950 border border-primary-200 dark:border-primary-800 text-primary-600 dark:text-primary-400 rounded-lg text-[13px] cursor-not-allowed" value="{{ $proposal->pelangganCorporate->kode_pelanggan_corporate ?? '-' }} - {{ $proposal->pelangganCorporate->nama_corporate ?? '-' }}" readonly>
                    <input type="hidden" name="pelanggan_corporate_id" value="{{ $proposal->pelanggan_corporate_id }}">
                </div>
                <div>
                    <label class="block text-[13px] font-semibold text-primary-700 dark:text-primary-300 mb-2">Nama Pelanggan</label>
                    <input type="text" class="w-full px-4 py-2.5 bg-primary-100 dark:bg-primary-950 border border-primary-200 dark:border-primary-800 text-primary-600 dark:text-primary-400 rounded-lg text-[13px] cursor-not-allowed" value="{{ $proposal->pelangganCorporate->nama_corporate ?? '-' }}" readonly>
                </div>
                <div>
                    <label class="block text-[13px] font-semibold text-primary-700 dark:text-primary-300 mb-2">Email Pelanggan</label>
                    <input type="text" class="w-full px-4 py-2.5 bg-primary-100 dark:bg-primary-950 border border-primary-200 dark:border-primary-800 text-primary-600 dark:text-primary-400 rounded-lg text-[13px] cursor-not-allowed" value="{{ $proposal->pelangganCorporate->email_corporate ?? '-' }}" readonly>
                </div>
                <div>
                    <label class="block text-[13px] font-semibold text-primary-700 dark:text-primary-300 mb-2">Tanggal Dibuat <span class="text-rose-500">*</span></label>
                    <input type="date" name="tanggal_dibuat" required value="{{ old('tanggal_dibuat', $proposal->tanggal_dibuat) }}" class="w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent transition-colors text-[13px]">
                </div>
                <div>
                    <label class="block text-[13px] font-semibold text-primary-700 dark:text-primary-300 mb-2">Masa Berlaku (Hari) <span class="text-rose-500">*</span></label>
                    <input type="number" name="masa_berlaku" required min="1" value="{{ old('masa_berlaku', $proposal->masa_berlaku) }}" class="w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent transition-colors text-[13px]">
                </div>
                <div>
                    <label class="block text-[13px] font-semibold text-primary-700 dark:text-primary-300 mb-2">Estimasi Installasi (Hari) <span class="text-rose-500">*</span></label>
                    <input type="number" name="estimasi_installasi" required min="1" value="{{ old('estimasi_installasi', $proposal->estimasi_installasi) }}" class="w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent transition-colors text-[13px]">
                </div>
            </div>
        </div>

        <!-- Data BoQ -->
        <div class="pt-2">
            <div class="flex items-center justify-between border-b border-primary-100 dark:border-primary-800 pb-3 mb-5">
                <h4 class="font-bold text-primary-900 dark:text-white text-base">List Data Barang (BoQ)</h4>
                <button type="button" id="btn-add-item" class="text-[13px] font-semibold text-accent hover:text-accent/80 transition-colors flex items-center gap-1.5 bg-accent/10 px-3 py-1.5 rounded-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Baris
                </button>
            </div>

            <div class="border border-primary-200 dark:border-primary-800 rounded-xl overflow-x-auto shadow-sm">
                <table class="w-full text-left text-[13px]" id="boq-table">
                    <thead class="bg-primary-50 dark:bg-primary-950 text-primary-600 dark:text-primary-400 font-bold uppercase tracking-wider border-b border-primary-200 dark:border-primary-800">
                        <tr>
                            <th class="px-5 py-3.5 min-w-[250px]">NAMA BARANG / MATERIAL</th>
                            <th class="px-5 py-3.5 w-40">HARGA SATUAN (RP)</th>
                            <th class="px-5 py-3.5 w-24">QTY</th>
                            <th class="px-5 py-3.5 w-48">SUBTOTAL (RP)</th>
                            <th class="px-5 py-3.5 w-16 text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="boq-body" class="divide-y divide-primary-100 dark:divide-primary-800/60 bg-white dark:bg-primary-900">
                        @forelse($proposal->itemCosts as $index => $item)
                            <tr class="item-row hover:bg-primary-50/50 dark:hover:bg-primary-800/20 transition-colors">
                                <td class="px-5 py-3">
                                    <input type="text" name="items[{{ $index }}][nama_barang]" value="{{ $item->nama_barang }}" class="w-full px-3 py-2 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent text-[13px]" placeholder="Kabel FO" required>
                                </td>
                                <td class="px-5 py-3">
                                    <input type="number" name="items[{{ $index }}][harga]" class="harga-input w-full px-3 py-2 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent text-[13px]" value="{{ $item->harga }}" min="0" required>
                                </td>
                                <td class="px-5 py-3">
                                    <input type="number" name="items[{{ $index }}][qty]" class="qty-input w-full px-3 py-2 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent text-[13px]" value="{{ $item->qty }}" min="1" required>
                                </td>
                                <td class="px-5 py-3">
                                    <input type="text" name="items[{{ $index }}][subtotal]" class="subtotal-input w-full px-3 py-2 bg-primary-50 dark:bg-primary-900 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg text-[13px] font-bold cursor-not-allowed" value="{{ number_format($item->subtotal, 0, ',', '.') }}" readonly>
                                </td>
                                <td class="px-5 py-3 text-center">
                                    <button type="button" class="btn-remove-item text-rose-500 hover:text-rose-700 hover:bg-rose-50 dark:hover:bg-rose-500/20 p-1.5 rounded-lg transition-colors tooltip" data-tip="Hapus Baris">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <!-- JS will add empty row if none exists -->
                        @endforelse
                    </tbody>
                    <tfoot class="bg-primary-50 dark:bg-primary-950 border-t border-primary-200 dark:border-primary-800">
                        <tr>
                            <td colspan="3" class="px-5 py-4 text-right font-bold text-primary-900 dark:text-white">TOTAL BARANG (Rp) :</td>
                            <td class="px-5 py-4 font-black text-accent text-[15px]" id="grand-total">0</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Data Services -->
        <div class="pt-2">
            <div class="flex items-center justify-between border-b border-primary-100 dark:border-primary-800 pb-3 mb-5">
                <h4 class="font-bold text-primary-900 dark:text-white text-base">Rincian Layanan (Services)</h4>
                <button type="button" id="btn-add-service" class="text-[13px] font-semibold text-accent hover:text-accent/80 transition-colors flex items-center gap-1.5 bg-accent/10 px-3 py-1.5 rounded-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Service
                </button>
            </div>

            <div class="border border-primary-200 dark:border-primary-800 rounded-xl overflow-x-auto shadow-sm">
                <table class="w-full text-left text-[13px]">
                    <thead class="bg-primary-50 dark:bg-primary-950 text-primary-600 dark:text-primary-400 font-bold uppercase tracking-wider border-b border-primary-200 dark:border-primary-800">
                        <tr>
                            <th class="px-5 py-3.5 min-w-[200px]">NAMA SERVICE</th>
                            <th class="px-5 py-3.5 min-w-[200px]">VENDOR</th>
                            <th class="px-5 py-3.5 w-48">HARGA (RP)</th>
                            <th class="px-5 py-3.5 w-32">PPN</th>
                            <th class="px-5 py-3.5 w-40">SATUAN</th>
                            <th class="px-5 py-3.5 w-40">PEMBAYARAN</th>
                            <th class="px-5 py-3.5 w-16 text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody id="service-body" class="divide-y divide-primary-100 dark:divide-primary-800/60 bg-white dark:bg-primary-900">
                        @forelse($surveyServices as $index => $srv)
                            <tr class="service-row hover:bg-primary-50/50 dark:hover:bg-primary-800/20 transition-colors">
                                <td class="px-5 py-3 font-medium text-primary-900 dark:text-white">
                                    <input type="hidden" name="services[{{ $index }}][corporate_service_id]" value="{{ $srv->corporate_service_id }}">
                                    <input type="text" name="services[{{ $index }}][nama_service]" value="{{ $srv->nama_service }}" class="w-full px-3 py-2 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent text-[13px]" placeholder="Nama Service" required>
                                </td>
                                <td class="px-5 py-3">
                                    <select name="services[{{ $index }}][vendor]" class="w-full px-3 py-2 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent text-[13px]">
                                        <option value="">Pilih Vendor...</option>
                                        @foreach($vendors as $vendor)
                                            <option value="{{ $vendor->nama_vendor }}" {{ $srv->vendor == $vendor->nama_vendor ? 'selected' : '' }}>
                                                {{ $vendor->nama_vendor }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="px-5 py-3">
                                    <input type="number" name="services[{{ $index }}][harga]" value="{{ $srv->harga }}" min="0" class="w-full px-3 py-2 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent text-[13px]">
                                </td>
                                <td class="px-5 py-3">
                                    <select name="services[{{ $index }}][ppn]" class="w-full px-3 py-2 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent text-[13px]">
                                        <option value="11" {{ ($srv->ppn ?? 0) > 0 ? 'selected' : '' }}>Ya</option>
                                        <option value="0" {{ ($srv->ppn ?? 0) == 0 ? 'selected' : '' }}>Tidak</option>
                                    </select>
                                </td>
                                <td class="px-5 py-3">
                                    <input type="text" name="services[{{ $index }}][satuan]" value="{{ $srv->unit }}" class="w-full px-3 py-2 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent text-[13px]" placeholder="Bulan">
                                </td>
                                <td class="px-5 py-3">
                                    <select name="services[{{ $index }}][pembayaran]" class="w-full px-3 py-2 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent text-[13px]">
                                        <option value="O" {{ $srv->pembayaran == 'O' ? 'selected' : '' }}>One Time</option>
                                        <option value="C" {{ $srv->pembayaran == 'C' ? 'selected' : '' }}>Continue</option>
                                    </select>
                                </td>
                                <td class="px-5 py-3 text-center">
                                    <button type="button" class="btn-remove-service text-rose-500 hover:text-rose-700 hover:bg-rose-50 dark:hover:bg-rose-500/20 p-1.5 rounded-lg transition-colors tooltip" data-tip="Hapus Baris">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <!-- Empty row will be added by JS if none exists -->
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        </fieldset>
        <div class="pt-6 border-t border-primary-100 dark:border-primary-800 flex justify-end gap-3">
            @if($proposal->status == 'Approved')
                <a target="_blank" href="{{ route('proposal-teknis.downloadPdfPelanggan', $proposal->id) }}" style="background-color: #e91e63; color: #ffffff;" class="px-5 py-2.5 text-[14px] font-bold rounded-xl shadow-md hover:opacity-90 transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Cetak PDF Pelanggan
                </a>
                <a target="_blank" href="{{ route('proposal-teknis.downloadPdfInternal', $proposal->id) }}" style="background-color: #2563eb; color: #ffffff;" class="px-5 py-2.5 text-[14px] font-bold rounded-xl shadow-md hover:opacity-90 transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Cetak PDF Internal
                </a>
            @endif
            <a href="{{ route('proposal-teknis.index') }}" class="px-5 py-2.5 text-[14px] font-semibold text-primary-700 dark:text-primary-300 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl hover:bg-primary-50 dark:hover:bg-primary-800 transition-colors">
                Batal
            </a>
            @if($proposal->status == 'Menunggu Kepala Cabang')
                <input type="hidden" name="status" id="status-input" value="">
                <button type="button" onclick="submitWithStatus('Approved')" class="px-5 py-2.5 text-[14px] font-semibold text-white bg-green-600 hover:bg-green-700 rounded-xl shadow-sm transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                    Setujui
                </button>
                <button type="button" onclick="submitWithStatus('Rejected')" class="px-5 py-2.5 text-[14px] font-semibold text-red-600 bg-white border border-red-200 hover:bg-red-50 rounded-xl shadow-sm transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                    Tidak Disetujui
                </button>
            @elseif($proposal->status != 'Approved')
                <button type="submit" class="px-5 py-2.5 text-[14px] font-semibold text-white bg-[#e91e63] rounded-xl hover:bg-[#c2185b] shadow-sm shadow-accent/20 transition-all flex items-center gap-2">
                    @if($proposal->status == 'Review Admin')
                        Simpan & Kirim ke Finance
                    @elseif($proposal->status == 'Review Finance')
                        Simpan & Kirim ke Kepala Cabang
                    @else
                        Simpan Perubahan
                    @endif
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            @endif
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    let rowIdx = {{ $proposal->itemCosts->count() > 0 ? $proposal->itemCosts->keys()->last() + 1 : 1 }};
    let srvIdx = {{ $surveyServices->count() > 0 ? $surveyServices->keys()->last() + 1 : 1 }};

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

    $('#btn-add-item').click(function() {
        let newRow = `
            <tr class="item-row hover:bg-primary-50/50 dark:hover:bg-primary-800/20 transition-colors">
                <td class="px-5 py-3">
                    <input type="text" name="items[${rowIdx}][nama_barang]" class="w-full px-3 py-2 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent text-[13px]" placeholder="Kabel FO" required>
                </td>
                <td class="px-5 py-3">
                    <input type="number" name="items[${rowIdx}][harga]" class="harga-input w-full px-3 py-2 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent text-[13px]" value="0" min="0" required>
                </td>
                <td class="px-5 py-3">
                    <input type="number" name="items[${rowIdx}][qty]" class="qty-input w-full px-3 py-2 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent text-[13px]" value="1" min="1" required>
                </td>
                <td class="px-5 py-3">
                    <input type="text" name="items[${rowIdx}][subtotal]" class="subtotal-input w-full px-3 py-2 bg-primary-50 dark:bg-primary-900 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg text-[13px] font-bold cursor-not-allowed" value="0" readonly>
                </td>
                <td class="px-5 py-3 text-center">
                    <button type="button" class="btn-remove-item text-rose-500 hover:text-rose-700 hover:bg-rose-50 dark:hover:bg-rose-500/20 p-1.5 rounded-lg transition-colors tooltip" data-tip="Hapus Baris">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                    </button>
                </td>
            </tr>
        `;
        $('#boq-body').append(newRow);
        rowIdx++;
    });

    $('#btn-add-service').click(function() {
        let newRow = `
            <tr class="service-row hover:bg-primary-50/50 dark:hover:bg-primary-800/20 transition-colors">
                <td class="px-5 py-3 font-medium text-primary-900 dark:text-white">
                    <input type="hidden" name="services[${srvIdx}][corporate_service_id]" value="">
                    <input type="text" name="services[${srvIdx}][nama_service]" class="w-full px-3 py-2 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent text-[13px]" placeholder="Nama Service" required>
                </td>
                <td class="px-5 py-3">
                    <select name="services[${srvIdx}][vendor]" class="w-full px-3 py-2 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent text-[13px]">
                        <option value="">Pilih Vendor...</option>
                        @foreach($vendors as $vendor)
                            <option value="{{ $vendor->nama_vendor }}">{{ $vendor->nama_vendor }}</option>
                        @endforeach
                    </select>
                </td>
                <td class="px-5 py-3">
                    <input type="number" name="services[${srvIdx}][harga]" value="0" min="0" class="w-full px-3 py-2 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent text-[13px]">
                </td>
                <td class="px-5 py-3">
                    <select name="services[${srvIdx}][ppn]" class="w-full px-3 py-2 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent text-[13px]">
                        <option value="11">Ya</option>
                        <option value="0" selected>Tidak</option>
                    </select>
                </td>
                <td class="px-5 py-3">
                    <input type="text" name="services[${srvIdx}][satuan]" value="Bulan" class="w-full px-3 py-2 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent text-[13px]" placeholder="Bulan">
                </td>
                <td class="px-5 py-3">
                    <select name="services[${srvIdx}][pembayaran]" class="w-full px-3 py-2 bg-white dark:bg-primary-950 border border-primary-200 dark:border-primary-800 text-primary-900 dark:text-white rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent text-[13px]">
                        <option value="C">Continue</option>
                        <option value="O">One Time</option>
                    </select>
                </td>
                <td class="px-5 py-3 text-center">
                    <button type="button" class="btn-remove-service text-rose-500 hover:text-rose-700 hover:bg-rose-50 dark:hover:bg-rose-500/20 p-1.5 rounded-lg transition-colors tooltip" data-tip="Hapus Baris">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                    </button>
                </td>
            </tr>
        `;
        $('#service-body').append(newRow);
        srvIdx++;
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
                confirmButtonColor: 'var(--color-accent)'
            });
        }
    });

    $(document).on('click', '.btn-remove-service', function() {
        if($('.service-row').length > 1) {
            $(this).closest('tr').remove();
        } else {
            Swal.fire({
                icon: 'warning',
                title: 'Tidak Bisa Dihapus',
                text: 'Minimal harus ada 1 layanan (service)!',
                confirmButtonColor: 'var(--color-accent)'
            });
        }
    });

    @if($proposal->itemCosts->count() == 0)
        $('#btn-add-item').trigger('click');
    @endif

    @if($surveyServices->count() == 0)
        $('#btn-add-service').trigger('click');
    @endif

    calculateTotal();
});

function submitWithStatus(statusValue) {
    const actionLabel = statusValue === 'Approved' ? 'Setujui' : 'Tidak Disetujui';
    const actionText = statusValue === 'Approved' ? 'Proposal ini akan disetujui.' : 'Proposal ini akan ditolak.';
    
    Swal.fire({
        title: actionLabel + ' Proposal?',
        text: actionText,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: statusValue === 'Approved' ? '#16a34a' : '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, ' + actionLabel,
        cancelButtonText: 'Batal',
        customClass: {
            popup: 'bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-2xl',
            title: 'text-primary-900 dark:text-white',
            htmlContainer: 'text-primary-600 dark:text-primary-400',
            confirmButton: 'rounded-xl font-semibold',
            cancelButton: 'rounded-xl font-semibold'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            $('#status-input').val(statusValue);
            $('#proposal-edit-form').submit();
        }
    });
}
</script>
@endpush
