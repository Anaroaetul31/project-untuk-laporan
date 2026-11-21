@extends('layouts.app')

@section('title', 'Detail Purchase Order')

@section('content')
<div class="px-4 sm:px-6 lg:px-8 py-6">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white">Detail Purchase Order</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">{{ $po->kode_po }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('pre_purchase_order.index') }}" class="px-4 py-2 text-sm font-medium text-primary-700 dark:text-primary-300 bg-primary-100 dark:bg-primary-700 hover:bg-primary-200 dark:hover:bg-primary-600 rounded-lg transition-colors inline-flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
            @if ($po->status === 'proses')
            <button onclick="openTerimaModal({{ $po->id }})" class="px-4 py-2 text-sm font-medium text-white bg-emerald-500 hover:bg-emerald-600 rounded-lg transition-colors inline-flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Konfirmasi Terima
            </button>
            @endif
        </div>
    </div>

    @if ($po->status === 'selesai')
    <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg flex items-center gap-3">
        <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span class="text-sm font-medium text-green-700 dark:text-green-300">Purchase Order ini sudah selesai (barang sudah diterima).</span>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white dark:bg-primary-800 rounded-xl shadow-sm border border-primary-200 dark:border-primary-700 p-6">
                <h2 class="text-lg font-semibold text-primary-900 dark:text-white mb-4">Informasi Pembelian</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="block text-primary-500 dark:text-primary-400 text-xs uppercase tracking-wider">Kode PO</span>
                        <span class="text-primary-900 dark:text-white font-medium">{{ $po->kode_po }}</span>
                    </div>
                    <div>
                        <span class="block text-primary-500 dark:text-primary-400 text-xs uppercase tracking-wider">Status</span>
                        @if ($po->status === 'proses')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300">Proses</span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300">Selesai</span>
                        @endif
                    </div>
                    <div>
                        <span class="block text-primary-500 dark:text-primary-400 text-xs uppercase tracking-wider">Nama Toko</span>
                        <span class="text-primary-900 dark:text-white">{{ $po->nama_toko }}</span>
                    </div>
                    <div>
                        <span class="block text-primary-500 dark:text-primary-400 text-xs uppercase tracking-wider">Nomor Telepon</span>
                        <span class="text-primary-900 dark:text-white">{{ $po->nomor_telepon ?? '-' }}</span>
                    </div>
                    <div class="md:col-span-2">
                        <span class="block text-primary-500 dark:text-primary-400 text-xs uppercase tracking-wider">Alamat</span>
                        <span class="text-primary-900 dark:text-white">{{ $po->alamat ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="block text-primary-500 dark:text-primary-400 text-xs uppercase tracking-wider">Jenis Pembayaran</span>
                        <span class="text-primary-900 dark:text-white">{{ $po->jenis_pembayaran === 'tunai' ? 'Tunai' : 'Credit' }}</span>
                    </div>
                    <div>
                        <span class="block text-primary-500 dark:text-primary-400 text-xs uppercase tracking-wider">Dibuat Oleh</span>
                        <span class="text-primary-900 dark:text-white">{{ $po->creator->name ?? '-' }}</span>
                    </div>
                    @if ($po->deskripsi)
                    <div class="md:col-span-2">
                        <span class="block text-primary-500 dark:text-primary-400 text-xs uppercase tracking-wider">Deskripsi</span>
                        <span class="text-primary-900 dark:text-white">{{ $po->deskripsi }}</span>
                    </div>
                    @endif
                </div>
            </div>

            <div class="bg-white dark:bg-primary-800 rounded-xl shadow-sm border border-primary-200 dark:border-primary-700 p-6">
                <h2 class="text-lg font-semibold text-primary-900 dark:text-white mb-4">Daftar Barang</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-xs text-primary-500 uppercase bg-primary-50 dark:bg-primary-700/50 dark:text-primary-400">
                                <th class="px-4 py-3 text-left">No</th>
                                <th class="px-4 py-3 text-left">Nama Barang</th>
                                <th class="px-4 py-3 text-center">Jumlah</th>
                                <th class="px-4 py-3 text-right">Harga Satuan</th>
                                <th class="px-4 py-3 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($po->items as $item)
                            <tr class="border-b border-primary-100 dark:border-primary-700">
                                <td class="px-4 py-3 text-primary-500">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3 text-primary-900 dark:text-white font-medium">{{ $item->nama_barang }}</td>
                                <td class="px-4 py-3 text-center text-primary-900 dark:text-white">{{ $item->jumlah }}</td>
                                <td class="px-4 py-3 text-right text-primary-900 dark:text-white">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-right text-primary-900 dark:text-white font-medium">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-primary-500">Tidak ada barang.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white dark:bg-primary-800 rounded-xl shadow-sm border border-primary-200 dark:border-primary-700 p-6">
                <h2 class="text-lg font-semibold text-primary-900 dark:text-white mb-4">Rincian Biaya</h2>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-primary-500 dark:text-primary-400">Subtotal</span>
                        <span class="text-primary-900 dark:text-white font-medium">Rp {{ number_format($po->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-primary-500 dark:text-primary-400">PPN (11%)</span>
                        <span class="text-primary-900 dark:text-white font-medium">{{ $po->ppn ? 'Rp ' . number_format($po->subtotal * 11 / 100, 0, ',', '.') : 'Rp 0' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-primary-500 dark:text-primary-400">Biaya Kirim</span>
                        <span class="text-primary-900 dark:text-white font-medium">Rp {{ number_format($po->biaya_pengiriman, 0, ',', '.') }}</span>
                    </div>
                    <hr class="border-primary-200 dark:border-primary-700">
                    <div class="flex justify-between text-base">
                        <span class="font-bold text-primary-900 dark:text-white">Total</span>
                        <span class="font-bold text-accent">Rp {{ number_format($po->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            @if ($po->bukti_terima)
            <div class="bg-white dark:bg-primary-800 rounded-xl shadow-sm border border-primary-200 dark:border-primary-700 p-6">
                <h2 class="text-lg font-semibold text-primary-900 dark:text-white mb-4">Bukti Penerimaan</h2>
                <a href="{{ asset('storage/' . $po->bukti_terima) }}" target="_blank" class="inline-flex items-center gap-2 text-accent hover:text-accent/80 text-sm font-medium">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    Lihat Bukti Terima
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

<div id="modalTerima" class="hidden fixed inset-0 z-50">
    <div class="fixed inset-0 bg-black/50" onclick="closeTerimaModal()"></div>
    <div class="fixed top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-white dark:bg-primary-800 rounded-xl shadow-2xl p-6 w-[90%] max-w-[500px] max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-primary-900 dark:text-white">Konfirmasi Penerimaan Barang</h3>
            <button onclick="closeTerimaModal()" class="text-primary-400 hover:text-primary-600 dark:hover:text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form id="formTerima" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="terimaPoId" value="{{ $po->id }}">
            <div class="mb-4">
                <label class="block text-sm font-medium text-primary-700 dark:text-primary-300 mb-2">Upload Bukti Penerimaan Barang</label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-dashed border-primary-300 dark:border-primary-600 rounded-lg hover:border-accent transition-colors cursor-pointer" onclick="document.getElementById('bukti_terima').click()">
                    <div class="space-y-1 text-center">
                        <svg class="mx-auto h-12 w-12 text-primary-400" stroke="currentColor" fill="none" viewBox="0 0 48 48"><path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <div class="text-sm text-primary-500 dark:text-primary-400">
                            <span class="font-medium text-accent hover:text-accent/80">Klik untuk upload</span>
                            <p class="text-xs mt-1">JPG, PNG, atau PDF (maks. 5MB)</p>
                        </div>
                    </div>
                </div>
                <input type="file" id="bukti_terima" name="bukti_terima" class="hidden" accept=".jpg,.jpeg,.png,.pdf" onchange="previewFile(this)">
                <div id="filePreview" class="mt-3 hidden">
                    <div class="flex items-center gap-2 p-2 bg-primary-50 dark:bg-primary-700/50 rounded-lg">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span id="fileName" class="text-sm text-primary-700 dark:text-primary-300"></span>
                    </div>
                </div>
                <div id="fileError" class="mt-2 text-sm text-red-500 hidden"></div>
            </div>
        </form>
        <div class="flex justify-end gap-3 mt-6">
            <button onclick="closeTerimaModal()" class="px-4 py-2 text-sm font-medium text-primary-700 dark:text-primary-300 bg-primary-100 dark:bg-primary-700 hover:bg-primary-200 dark:hover:bg-primary-600 rounded-lg transition-colors">Batal</button>
            <button onclick="submitTerima()" class="px-4 py-2 text-sm font-medium text-white bg-accent hover:bg-accent/90 rounded-lg transition-colors">Konfirmasi Terima</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openTerimaModal(id) {
        $('#terimaPoId').val(id);
        $('#modalTerima').removeClass('hidden');
        $('#filePreview').addClass('hidden');
        $('#fileError').addClass('hidden');
        $('#bukti_terima').val('');
    }

    function closeTerimaModal() {
        $('#modalTerima').addClass('hidden');
    }

    function previewFile(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const validTypes = ['image/jpeg', 'image/png', 'application/pdf'];
            if (!validTypes.includes(file.type)) {
                $('#fileError').text('Format file harus JPG, PNG, atau PDF.').removeClass('hidden');
                $('#filePreview').addClass('hidden');
                input.value = '';
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                $('#fileError').text('Ukuran file maksimal 5MB.').removeClass('hidden');
                $('#filePreview').addClass('hidden');
                input.value = '';
                return;
            }
            $('#fileError').addClass('hidden');
            $('#fileName').text(file.name);
            $('#filePreview').removeClass('hidden');
        }
    }

    function submitTerima() {
        const formData = new FormData(document.getElementById('formTerima'));
        if (!formData.get('bukti_terima').size) {
            Swal.fire({ icon: 'warning', title: 'Peringatan', text: 'Silakan pilih file bukti terima terlebih dahulu.' });
            return;
        }

        Swal.fire({
            title: 'Konfirmasi',
            text: 'Apakah Anda yakin barang sudah diterima?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Terima',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ url("purchase-order") }}/' + $('#terimaPoId').val() + '/update-status',
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({ icon: 'success', title: 'Berhasil', text: response.message, timer: 2000, showConfirmButton: false });
                            setTimeout(function() { location.reload(); }, 2000);
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Terjadi kesalahan.' });
                    }
                });
            }
        });
    }
</script>
@endpush
