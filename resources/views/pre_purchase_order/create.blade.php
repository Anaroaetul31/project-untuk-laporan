@extends('layouts.app')

@section('title', 'Buat Pre Purchase Order')

@section('content')
<div class="max-w-4xl mx-auto flex flex-col gap-6 mb-8">
    <!-- Dark Header Block -->
    <div class="p-8 relative overflow-hidden shadow-sm" style="background-color: #212130; border-radius: 1.5rem;">
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-[11px] font-bold tracking-wider mb-4" style="background-color: rgba(16, 185, 129, 0.2); color: #34d399; border: 1px solid rgba(16, 185, 129, 0.3);">
                    <div class="w-1.5 h-1.5 rounded-full" style="background-color: #34d399;"></div>
                    PURCHASE ORDER
                </div>
                <div class="flex flex-col gap-1">
                    <h1 class="text-2xl font-bold text-white tracking-tight">Buat Pre Purchase Order</h1>
                    <p class="text-[13px] text-gray-400 leading-relaxed">Isi data pembelian barang secara lengkap.</p>
                </div>
            </div>
            <a href="{{ route('pre_purchase_order.index') }}" class="px-4 py-2.5 rounded-xl font-bold shadow-md transition-all flex items-center gap-2 text-[13px] cursor-pointer whitespace-nowrap bg-primary-800 hover:bg-primary-700 text-white border border-primary-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
        </div>
    </div>

    <form action="{{ route('pre_purchase_order.store') }}" method="POST" id="formPo">
        @csrf
        <div class="space-y-6">
            <div class="bg-white dark:bg-primary-800 rounded-xl shadow-sm border border-primary-200 dark:border-primary-700 p-6">
                <h2 class="text-lg font-semibold text-primary-900 dark:text-white mb-4 pl-3 border-l-4 border-accent">Informasi Pembelian</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-primary-700 dark:text-primary-300 mb-1">Kode PO</label>
                        <input type="text" readonly value="{{ $kodePo ?? '-' }}" class="w-full px-3 py-2 bg-primary-50 dark:bg-primary-700 border border-primary-300 dark:border-primary-600 text-primary-900 dark:text-white rounded-lg text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-primary-700 dark:text-primary-300 mb-1">Nama Toko <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_toko" value="{{ old('nama_toko') }}" required class="w-full px-3 py-2 bg-white dark:bg-primary-700 border border-primary-300 dark:border-primary-600 text-primary-900 dark:text-white rounded-lg text-sm focus:ring-accent focus:border-accent" placeholder="Nama toko / supplier">
                        @error('nama_toko') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-primary-700 dark:text-primary-300 mb-1">Nomor Telepon</label>
                        <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon') }}" class="w-full px-3 py-2 bg-white dark:bg-primary-700 border border-primary-300 dark:border-primary-600 text-primary-900 dark:text-white rounded-lg text-sm focus:ring-accent focus:border-accent" placeholder="Nomor telepon toko">
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium text-primary-700 dark:text-primary-300 mb-1">Alamat</label>
                    <textarea name="alamat" rows="2" class="w-full px-3 py-2 bg-white dark:bg-primary-700 border border-primary-300 dark:border-primary-600 text-primary-900 dark:text-white rounded-lg text-sm focus:ring-accent focus:border-accent" placeholder="Alamat toko">{{ old('alamat') }}</textarea>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium text-primary-700 dark:text-primary-300 mb-1">Jenis Pembayaran <span class="text-red-500">*</span></label>
                    <select name="jenis_pembayaran" required class="w-full px-3 py-2 bg-white dark:bg-primary-700 border border-primary-300 dark:border-primary-600 text-primary-900 dark:text-white rounded-lg text-sm focus:ring-accent focus:border-accent">
                        <option value="tunai" {{ old('jenis_pembayaran') == 'tunai' ? 'selected' : '' }}>Tunai</option>
                        <option value="credit" {{ old('jenis_pembayaran') == 'credit' ? 'selected' : '' }}>Credit</option>
                    </select>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium text-primary-700 dark:text-primary-300 mb-1">Deskripsi (untuk apa)</label>
                    <textarea name="deskripsi" rows="2" class="w-full px-3 py-2 bg-white dark:bg-primary-700 border border-primary-300 dark:border-primary-600 text-primary-900 dark:text-white rounded-lg text-sm focus:ring-accent focus:border-accent" placeholder="Deskripsi kebutuhan pembelian">{{ old('deskripsi') }}</textarea>
                </div>
            </div>

            <div class="bg-white dark:bg-primary-800 rounded-xl shadow-sm border border-primary-200 dark:border-primary-700 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-primary-900 dark:text-white pl-3 border-l-4 border-accent">Daftar Barang</h2>
                    <button type="button" onclick="tambahBarang()" class="text-white bg-accent hover:bg-accent/90 focus:ring-4 focus:ring-accent/30 font-medium rounded-lg text-sm px-3 py-2 inline-flex items-center transition-colors">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Tambah Barang
                    </button>
                </div>
                @error('barang_id') <p class="text-red-500 text-sm mb-3">{{ $message }}</p> @enderror
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-xs text-primary-500 uppercase bg-primary-50 dark:bg-primary-700/50 dark:text-primary-400">
                                <th class="px-3 py-3 text-left">Barang</th>
                                <th class="px-3 py-3 text-left">Jumlah</th>
                                <th class="px-3 py-3 text-left">Harga Satuan</th>
                                <th class="px-3 py-3 text-left">Subtotal</th>
                                <th class="px-3 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="barangTableBody">
                        </tbody>
                    </table>
                </div>
                <div id="barangEmpty" class="text-center py-8 text-primary-500 dark:text-primary-400">
                    Belum ada barang. Klik "Tambah Barang" untuk menambahkan.
                </div>
            </div>

            <div class="bg-white dark:bg-primary-800 rounded-xl shadow-sm border border-primary-200 dark:border-primary-700 p-6">
                <h2 class="text-lg font-semibold text-primary-900 dark:text-white mb-4 pl-3 border-l-4 border-accent">Biaya Tambahan</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-primary-700 dark:text-primary-300 mb-1">PPN</label>
                        <div class="flex items-center gap-3 mt-2">
                            <label class="inline-flex items-center">
                                <input type="radio" name="ppn" value="1" class="w-4 h-4 text-accent focus:ring-accent" {{ old('ppn') == '1' ? 'checked' : '' }}>
                                <span class="ml-2 text-sm text-primary-700 dark:text-primary-300">Ya (11%)</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" name="ppn" value="0" class="w-4 h-4 text-accent focus:ring-accent" {{ old('ppn', '0') == '0' ? 'checked' : '' }}>
                                <span class="ml-2 text-sm text-primary-700 dark:text-primary-300">Tidak</span>
                            </label>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-primary-700 dark:text-primary-300 mb-1">Biaya Pengiriman</label>
                        <input type="text" name="biaya_pengiriman" id="biayaPengiriman" value="{{ old('biaya_pengiriman') ? number_format(old('biaya_pengiriman'), 0, ',', '.') : '' }}" class="w-full px-3 py-2 bg-white dark:bg-primary-700 border border-primary-300 dark:border-primary-600 text-primary-900 dark:text-white rounded-lg text-sm focus:ring-accent focus:border-accent" placeholder="Rp 0" inputmode="numeric">
                    </div>
                </div>
            </div>

            <div class="bg-primary-50 dark:bg-primary-800/50 rounded-xl shadow-sm border border-primary-200 dark:border-primary-700 p-6">
                <h2 class="text-lg font-semibold text-primary-900 dark:text-white mb-4 pl-3 border-l-4 border-accent">Ringkasan</h2>
                <div class="space-y-3 text-sm max-w-md">
                    <div class="flex justify-between">
                        <span class="text-primary-500 dark:text-primary-400">Subtotal</span>
                        <span class="text-primary-900 dark:text-white font-medium" id="displaySubtotal">Rp 0</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-primary-500 dark:text-primary-400">PPN (11%)</span>
                        <span class="text-primary-900 dark:text-white font-medium" id="displayPpn">Rp 0</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-primary-500 dark:text-primary-400">Biaya Kirim</span>
                        <span class="text-primary-900 dark:text-white font-medium" id="displayOngkir">Rp 0</span>
                    </div>
                    <hr class="border-primary-200 dark:border-primary-700">
                    <div class="flex justify-between text-base">
                        <span class="font-bold text-primary-900 dark:text-white">Total</span>
                        <span class="font-bold text-accent text-lg" id="displayTotal">Rp 0</span>
                    </div>
                </div>
                <button type="button" onclick="konfirmasiSimpan()" class="w-full max-w-md mt-6 text-white bg-accent hover:bg-accent/90 focus:ring-4 focus:ring-accent/30 font-medium rounded-lg text-sm px-4 py-3 transition-colors">
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                    Simpan Purchase Order
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('modals')
<x-modal id="modalSimpanPo" title="Konfirmasi Simpan Purchase Order" maxWidth="480px">
    <form id="formSimpanPo">
        @csrf
        <div class="flex flex-col items-center text-center gap-4 text-primary-700 dark:text-primary-300 py-2">
            <div class="w-16 h-16 rounded-full bg-accent/10 flex items-center justify-center shrink-0 text-accent">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h4 class="text-lg font-bold text-primary-900 dark:text-white">Simpan Purchase Order?</h4>
            <p class="text-sm leading-relaxed">
                Pastikan semua data sudah benar sebelum menyimpan Purchase Order.
            </p>
            <div class="w-full text-left bg-primary-50 dark:bg-primary-800/50 rounded-lg p-4 space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-primary-500">Total Barang</span>
                    <span class="font-medium text-primary-900 dark:text-white" id="modalTotalBarang">0</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-primary-500">Total</span>
                    <span class="font-bold text-accent" id="modalTotal">Rp 0</span>
                </div>
            </div>
        </div>
    </form>
    <x-slot name="footer">
        <button type="button" onclick="closeModal('modalSimpanPo')"
                class="px-4 py-2.5 text-sm font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors cursor-pointer w-full sm:w-auto">
            Batal
        </button>
        <button type="button"
                onclick="document.getElementById('formPo').requestSubmit()"
                class="px-6 py-2.5 text-sm font-bold text-white bg-accent hover:bg-accent/90 rounded-lg shadow-md transition-colors cursor-pointer w-full sm:w-auto">
            Ya, Simpan
        </button>
    </x-slot>
</x-modal>
@endpush

@push('scripts')
<script>
    let barangIndex = 0;
    let semuaBarang = @json($semuaBarang ?? []);
    let ppnRate = 0.11;

    function tambahBarang(barangId, namaBarang, jumlah) {
        const index = barangIndex++;
        const options = semuaBarang.map(function(b) {
            const selected = (b.id == barangId) ? 'selected' : '';
            return '<option value="' + b.id + '" data-nama="' + b.nama_barang + '" ' + selected + '>' + b.nama_barang + ' (' + b.kode_barang + ')</option>';
        }).join('');

        const html = '<tr id="barangRow_' + index + '" class="border-b border-primary-100 dark:border-primary-700">' +
            '<td class="px-3 py-2">' +
            '<select name="barang_id[]" required onchange="pilihBarang(this, ' + index + ')" class="w-full px-2 py-1.5 bg-white dark:bg-primary-700 border border-primary-300 dark:border-primary-600 text-primary-900 dark:text-white rounded text-sm">' +
            '<option value="">-- Pilih Barang --</option>' + options +
            '</select>' +
            '<input type="hidden" name="nama_barang[]" id="namaBarang_' + index + '" value="' + (namaBarang || '') + '">' +
            '</td>' +
            '<td class="px-3 py-2"><input type="number" name="jumlah[]" value="' + (jumlah || 1) + '" min="1" required oninput="hitungSubtotal(' + index + ')" class="w-20 px-2 py-1.5 bg-white dark:bg-primary-700 border border-primary-300 dark:border-primary-600 text-primary-900 dark:text-white rounded text-sm text-center"></td>' +
            '<td class="px-3 py-2"><input type="text" name="harga[]" value="' + (jumlah ? '0' : '0') + '" required oninput="formatRupiah(this); hitungSubtotal(' + index + ')" class="w-28 px-2 py-1.5 bg-white dark:bg-primary-700 border border-primary-300 dark:border-primary-600 text-primary-900 dark:text-white rounded text-sm text-right" inputmode="numeric"></td>' +
            '<td class="px-3 py-2 text-primary-900 dark:text-white font-medium" id="subtotal_' + index + '">Rp 0</td>' +
            '<td class="px-3 py-2 text-center"><button type="button" onclick="hapusBarang(' + index + ')" class="text-red-500 hover:text-red-700 p-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></td>' +
            '</tr>';

        $('#barangTableBody').append(html);
        $('#barangEmpty').hide();

        if (barangId) {
            hitungSubtotal(index);
        }
    }

    function pilihBarang(select, index) {
        const option = select.options[select.selectedIndex];
        const nama = option ? option.getAttribute('data-nama') : '';
        $('#namaBarang_' + index).val(nama);
        hitungSubtotal(index);
    }

    function hitungSubtotal(index) {
        const jumlah = parseInt($('input[name="jumlah[]"]').eq(index).val()) || 0;
        const harga = parseFloat(($('input[name="harga[]"]').eq(index).val() || '').replace(/\./g, '')) || 0;
        const subtotal = jumlah * harga;
        $('#subtotal_' + index).text('Rp ' + formatNumber(subtotal));
        hitungTotal();
    }

    function hapusBarang(index) {
        $('#barangRow_' + index).remove();
        if ($('#barangTableBody tr').length === 0) {
            $('#barangEmpty').show();
        }
        hitungTotal();
    }

    function hitungTotal() {
        let subtotal = 0;
        $('input[name="harga[]"]').each(function(i) {
            const jumlah = parseInt($('input[name="jumlah[]"]').eq(i).val()) || 0;
            const harga = parseFloat(($(this).val() || '').replace(/\./g, '')) || 0;
            subtotal += jumlah * harga;
        });

        const ppn = $('input[name="ppn"]:checked').val() == '1';
        const biayaKirim = parseFloat(($('#biayaPengiriman').val() || '').replace(/\./g, '')) || 0;
        const nilaiPpn = ppn ? (subtotal * ppnRate) : 0;
        const total = subtotal + nilaiPpn + biayaKirim;

        const fmt = function(v) { return 'Rp ' + formatNumber(v); };

        $('#displaySubtotal').text(fmt(subtotal));
        $('#displayPpn').text(fmt(nilaiPpn));
        $('#displayOngkir').text(fmt(biayaKirim));
        $('#displayTotal').text(fmt(total));
    }

    function formatNumber(n) {
        return new Intl.NumberFormat('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 2 }).format(n);
    }

    function formatRupiah(input) {
        let cursorPos = input.selectionStart;
        let oldVal = input.value;
        let dotsBefore = (oldVal.substring(0, cursorPos).match(/\./g) || []).length;
        let rawPos = cursorPos - dotsBefore;

        let angka = oldVal.replace(/\./g, '').replace(/[^\d]/g, '');
        let newVal = angka ? new Intl.NumberFormat('id-ID').format(parseInt(angka, 10)) : '';

        if (newVal !== oldVal) {
            input.value = newVal;
            let digitCount = 0, newPos = 0;
            for (let i = 0; i < newVal.length; i++) {
                if (digitCount >= rawPos) break;
                if (newVal[i] !== '.') digitCount++;
                newPos = i + 1;
            }
            input.setSelectionRange(newPos, newPos);
        }
    }

    function konfirmasiSimpan() {
        let totalBarang = $('input[name="harga[]"]').length;
        let totalText = $('#displayTotal').text();
        $('#modalTotalBarang').text(totalBarang);
        $('#modalTotal').text(totalText);
        openModal('modalSimpanPo');
    }

    $('#biayaPengiriman').on('input', function() {
        formatRupiah(this);
        hitungTotal();
    });

    $('input[name="ppn"]').on('change', hitungTotal);

    $('#formPo').on('submit', function() {
        $('input[name="harga[]"], #biayaPengiriman').each(function() {
            this.value = this.value.replace(/\./g, '');
        });
    });
</script>
@endpush
