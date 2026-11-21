@extends('layouts.app')

@section('title', 'Detail Invoice Resmi')

@section('content')
<div class="space-y-6 max-w-5xl mx-auto pb-16">
    <!-- Top Bar Navigation & Actions -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 p-6 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl shadow-sm">
        <div class="space-y-1">
            <div class="flex flex-wrap items-center gap-3">
                <span class="px-2.5 py-1 rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 font-black text-xs">INV</span>
                <h1 class="text-2xl font-black text-primary-900 dark:text-white tracking-tight">Invoice Resmi #{{ $invoice->nomor_invoice }}</h1>
                @php
                    $badgeMap = [
                        'belum_bayar' => 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-900/30 dark:text-rose-400',
                        'menunggu_konfirmasi' => 'bg-amber-50 text-amber-800 border-amber-300 dark:bg-amber-900/40 dark:text-amber-300',
                        'lunas' => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-400',
                        'dibatalkan' => 'bg-gray-50 text-gray-700 border-gray-200 dark:bg-gray-800 dark:text-gray-300',
                    ];
                @endphp
                <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-black uppercase tracking-wider border {{ $badgeMap[$invoice->status_pembayaran] ?? '' }}">
                    {{ ucfirst(str_replace('_', ' ', $invoice->status_pembayaran)) }}
                </span>
            </div>
            <p class="text-xs text-primary-400">
                Proforma Asal: <a href="{{ route('proforma-invoice.show', $invoice->proforma_id) }}" class="text-accent font-bold hover:underline">#{{ $invoice->proformaInvoice ? $invoice->proformaInvoice->nomor_proforma : '-' }}</a>
            </p>
        </div>

        <div class="flex items-center gap-2.5 shrink-0 flex-wrap lg:flex-nowrap">
            <a href="{{ route('invoice.index') }}" class="px-4 py-2.5 rounded-xl border border-primary-200 dark:border-primary-800 text-primary-700 dark:text-primary-300 font-extrabold hover:bg-primary-50 dark:hover:bg-primary-800 transition-colors text-xs uppercase tracking-wider whitespace-nowrap">
                Kembali
            </a>
            
            <a href="{{ route('invoice.downloadPdf', $invoice->id) }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-blue-600 text-white font-bold hover:bg-blue-700 transition-all text-xs flex items-center gap-2 shadow-md shadow-blue-500/20 whitespace-nowrap">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Download Invoice PDF
            </a>

            @if($invoice->status_pembayaran === 'lunas')
            <a href="{{ route('invoice.downloadReceiptPdf', $invoice->id) }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-emerald-600 text-white font-black hover:bg-emerald-700 transition-all text-xs flex items-center gap-2 shadow-md shadow-emerald-500/20 transform hover:-translate-y-0.5 whitespace-nowrap">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Download Kwitansi / Receipt
            </a>
            @else
            <button type="button" onclick="openConfirmModal()" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white font-bold hover:bg-emerald-700 transition-all text-xs shadow-md shadow-emerald-500/20 flex items-center gap-2 whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Konfirmasi Pembayaran
            </button>
            @endif
        </div>
    </div>

    <!-- Visual Status Stepper (Alur Pembayaran) -->
    <div class="p-6 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl shadow-sm">
        <h2 class="text-xs font-black uppercase tracking-widest text-primary-400 mb-6">Progress Pembayaran Invoice</h2>
        
        <div class="relative w-full max-w-2xl mx-auto">
            @php
                $isLunas = $invoice->status_pembayaran === 'lunas';
                $progressPct = $isLunas ? '100%' : '0%';
            @endphp

            {{-- Line track --}}
            <div class="absolute top-5 left-0 right-0 flex items-center" style="padding-left: calc(25%); padding-right: calc(25%);">
                <div class="w-full h-1 bg-primary-100 dark:bg-primary-800 rounded-full"></div>
            </div>

            {{-- Progress fill --}}
            <div class="absolute top-5 left-0 right-0 flex items-center" style="padding-left: calc(25%); padding-right: calc(25%);">
                <div class="h-1 bg-emerald-500 rounded-full transition-all duration-500" style="width: {{ $progressPct }};"></div>
            </div>

            {{-- Steps --}}
            <div class="relative z-10 flex items-start justify-between">
                {{-- Step 1 --}}
                <div class="flex flex-col items-center" style="width: 50%;">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-black transition-all shadow-md {{ !$isLunas ? 'bg-amber-500 text-white ring-4 ring-amber-500/20' : 'bg-emerald-500 text-white ring-4 ring-emerald-500/20' }}">
                        @if($isLunas) ✓ @else 1 @endif
                    </div>
                    <span class="text-xs font-extrabold mt-2.5 text-primary-900 dark:text-white text-center">Belum Dibayar</span>
                    <span class="text-[10px] text-primary-400 font-semibold">{{ !$isLunas ? 'Menunggu Pembayaran' : 'Selesai' }}</span>
                </div>

                {{-- Step 2 --}}
                <div class="flex flex-col items-center" style="width: 50%;">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-black transition-all shadow-md {{ $isLunas ? 'bg-emerald-500 text-white ring-4 ring-emerald-500/20' : 'bg-primary-100 dark:bg-primary-800 text-primary-400' }}">
                        @if($isLunas) ✓ @else 2 @endif
                    </div>
                    <span class="text-xs font-extrabold mt-2.5 text-primary-900 dark:text-white text-center">Sudah Dibayar</span>
                    <span class="text-[10px] text-primary-400 font-semibold">{{ $isLunas ? 'Lunas (Kwitansi Terbit)' : 'Belum Dikonfirmasi' }}</span>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl text-sm font-medium">
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl text-sm font-medium">
        {{ session('error') }}
    </div>
    @endif

    <!-- Content Detail -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Informasi Pelanggan & Pajak -->
        <div class="md:col-span-2 p-6 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl space-y-4 shadow-sm">
            <h2 class="text-xs font-black text-primary-400 uppercase tracking-widest">Tujuan Invoice & Informasi Pajak</h2>
            <div>
                <h3 class="text-2xl font-black text-primary-900 dark:text-white">
                    {{ ($invoice->proformaInvoice && $invoice->proformaInvoice->pelangganCorporate) ? $invoice->proformaInvoice->pelangganCorporate->nama_corporate : '-' }}
                </h3>
                <p class="text-sm text-primary-500 font-mono mt-0.5">Kode Pelanggan: {{ $invoice->proformaInvoice ? $invoice->proformaInvoice->kode_corporate : '-' }}</p>
                <p class="text-sm text-primary-600 dark:text-primary-400 mt-2">
                    {{ ($invoice->proformaInvoice && $invoice->proformaInvoice->pelangganCorporate) ? $invoice->proformaInvoice->pelangganCorporate->alamat_corporate : '-' }}
                </p>

                <div class="mt-4 p-4 bg-primary-50 dark:bg-primary-950/60 rounded-2xl border border-primary-100 dark:border-primary-800 space-y-1">
                    <p class="text-xs font-extrabold text-primary-400 uppercase tracking-wider">Nomor Seri Faktur Pajak (NSFP DJP)</p>
                    <p class="text-base font-mono font-bold text-primary-900 dark:text-white">
                        {{ $invoice->nomor_pajak ?: 'Belum diisi / Non-PPN' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Ringkasan Status Pembayaran -->
        <div class="p-6 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl space-y-4 shadow-sm flex flex-col justify-between">
            <div class="space-y-3">
                <h2 class="text-xs font-black text-primary-400 uppercase tracking-widest">Status Pembayaran</h2>
                <div class="space-y-2.5 text-sm">
                    <div class="flex justify-between">
                        <span class="text-primary-500">Tgl. Jatuh Tempo:</span>
                        <span class="font-bold text-rose-600">
                            {{ ($invoice->proformaInvoice && $invoice->proformaInvoice->tempo) ? \Carbon\Carbon::parse($invoice->proformaInvoice->tempo)->format('d M Y') : '-' }}
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-primary-500">Metode Bayar:</span>
                        <span class="font-bold text-primary-900 dark:text-white">{{ $invoice->metode_pembayaran ?: '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-primary-500">Tgl. Diterima Bayar:</span>
                        <span class="font-bold text-primary-900 dark:text-white">
                            {{ $invoice->tgl_bayar ? \Carbon\Carbon::parse($invoice->tgl_bayar)->format('d M Y') : '-' }}
                        </span>
                    </div>
                </div>

                @if($invoice->bukti_pembayaran)
                <div class="pt-2">
                    <a href="{{ Storage::url($invoice->bukti_pembayaran) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-extrabold text-accent hover:underline">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                        Lihat Bukti Transfer / Pembayaran
                    </a>
                </div>
                @endif
            </div>

            <div class="pt-4 border-t border-primary-100 dark:border-primary-800 bg-emerald-500/5 p-4 rounded-2xl border border-emerald-500/20">
                <p class="text-xs font-extrabold text-primary-400 uppercase tracking-wider">Total Tagihan Invoice</p>
                <p class="text-3xl font-black text-accent mt-1 tracking-tight">
                    Rp {{ number_format($invoice->proformaInvoice ? $invoice->proformaInvoice->total : 0, 0, ',', '.') }}
                </p>
            </div>
        </div>
    </div>

    <!-- Tabel Rincian Item Invoice -->
    <div class="p-6 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl shadow-sm space-y-4">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-lg font-black text-primary-900 dark:text-white">Item Layanan Terfaktur</h2>
            <button type="button" onclick="openEditItemModal()" class="px-4 py-2 rounded-xl bg-primary-100 dark:bg-primary-800 text-primary-900 dark:text-white text-xs font-extrabold hover:bg-accent hover:text-white transition-all shadow-sm inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                Edit Item & Faktur Pajak
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-xs font-extrabold uppercase tracking-wider text-primary-400 border-b border-primary-100 dark:border-primary-800">
                        <th class="py-3.5 px-3 w-12 text-center">No</th>
                        <th class="py-3.5 px-3">Deskripsi Layanan / Item</th>
                        <th class="py-3.5 px-3 text-right">Harga (Rp)</th>
                        <th class="py-3.5 px-3 text-right">PPN (Rp)</th>
                        <th class="py-3.5 px-3 text-right">Total (Rp)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-primary-50 dark:divide-primary-800/60 text-sm">
                    @foreach($invoice->details as $idx => $item)
                    <tr class="hover:bg-primary-50/50 dark:hover:bg-primary-800/20">
                        <td class="py-3.5 px-3 text-center font-bold text-primary-400">{{ $idx + 1 }}</td>
                        <td class="py-3.5 px-3 font-bold text-primary-900 dark:text-white">{{ $item->deskripsi_item }}</td>
                        <td class="py-3.5 px-3 text-right font-medium">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-3 text-right font-medium text-primary-500">Rp {{ number_format($item->pajak, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-3 text-right font-black text-accent">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @php
            $subtotalCalc = $invoice->details->sum('harga');
            $pajakCalc = $invoice->details->sum('pajak');
            $potonganCalc = $invoice->proformaInvoice ? (float)$invoice->proformaInvoice->potongan : 0;
            $totalAkhirCalc = max(0, $subtotalCalc + $pajakCalc - $potonganCalc);
        @endphp

        <!-- Totals -->
        <div class="pt-4 border-t border-primary-100 dark:border-primary-800 flex flex-col items-end space-y-1.5 text-sm">
            <div class="flex justify-between w-full md:w-80">
                <span class="text-primary-500 font-medium">Subtotal:</span>
                <span class="font-bold text-primary-900 dark:text-white">Rp {{ number_format($subtotalCalc, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between w-full md:w-80">
                <span class="text-primary-500 font-medium">Total PPN:</span>
                <span class="font-bold text-primary-900 dark:text-white">Rp {{ number_format($pajakCalc, 0, ',', '.') }}</span>
            </div>
            @if($potonganCalc > 0)
            <div class="flex justify-between w-full md:w-80 text-rose-600">
                <span class="font-medium">Potongan / Diskon:</span>
                <span class="font-bold">- Rp {{ number_format($potonganCalc, 0, ',', '.') }}</span>
            </div>
            @endif
            <div class="flex justify-between w-full md:w-80 text-base pt-2.5 border-t border-primary-200 dark:border-primary-800">
                <span class="font-black text-primary-900 dark:text-white">Total Akhir:</span>
                <span class="font-black text-accent text-xl">Rp {{ number_format($totalAkhirCalc, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

@push('modals')
<!-- Modal Upload Pembayaran -->
<div id="paymentModal" class="fixed inset-0 z-[100] hidden bg-primary-950/60 backdrop-blur-md flex items-center justify-center p-4">
    <div class="bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl p-6 max-w-md w-full shadow-2xl space-y-4">
        <div class="flex justify-between items-center pb-3 border-b border-primary-100 dark:border-primary-800">
            <h3 class="text-lg font-black text-primary-900 dark:text-white">Input Bukti Pembayaran</h3>
            <button type="button" onclick="closePaymentModal()" class="text-primary-400 hover:text-primary-600 font-bold">✕</button>
        </div>

        <form action="{{ route('invoice.processPayment', $invoice->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-extrabold text-primary-500 dark:text-primary-400 uppercase tracking-wider mb-1">Metode Pembayaran</label>
                <select name="metode_pembayaran" required class="w-full px-4 py-2.5 rounded-xl border border-primary-200 dark:border-primary-800 dark:bg-primary-950 dark:text-white text-sm font-semibold">
                    <option value="Transfer Bank BCA">Transfer Bank BCA</option>
                    <option value="Transfer Bank Mandiri">Transfer Bank Mandiri</option>
                    <option value="Transfer Bank BNI">Transfer Bank BNI</option>
                    <option value="Tunai / Cash">Tunai / Cash</option>
                    <option value="Cek / Bilyet Giro">Cek / Bilyet Giro</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-extrabold text-primary-500 dark:text-primary-400 uppercase tracking-wider mb-1">Tanggal Bayar</label>
                <input type="date" name="tgl_bayar" value="{{ date('Y-m-d') }}" required class="w-full px-4 py-2.5 rounded-xl border border-primary-200 dark:border-primary-800 dark:bg-primary-950 dark:text-white text-sm font-semibold">
            </div>

            <div>
                <label class="block text-xs font-extrabold text-primary-500 dark:text-primary-400 uppercase tracking-wider mb-1">Bukti Transfer (JPG/PNG/PDF)</label>
                <input type="file" name="bukti_pembayaran" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-sm text-primary-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-accent/10 file:text-accent hover:file:bg-accent hover:file:text-white transition-all">
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closePaymentModal()" class="px-4 py-2.5 rounded-xl border border-primary-200 dark:border-primary-800 font-bold text-xs text-primary-600">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-accent text-white font-black text-xs hover:bg-accent/90 shadow-md shadow-accent/20">Upload & Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Konfirmasi Status -->
<div id="confirmModal" class="fixed inset-0 z-[100] hidden bg-primary-950/60 backdrop-blur-md flex items-center justify-center p-4">
    <div class="bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl p-6 sm:p-7 max-w-md w-full shadow-2xl space-y-5">
        <div class="flex items-center justify-between pb-4 border-b border-primary-100 dark:border-primary-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center font-black">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-black text-primary-900 dark:text-white leading-tight">Konfirmasi Pembayaran</h3>
                    <p class="text-xs text-primary-400">Invoice #{{ $invoice->nomor_invoice }}</p>
                </div>
            </div>
            <button type="button" onclick="closeConfirmModal()" class="w-8 h-8 rounded-xl bg-primary-50 dark:bg-primary-800 text-primary-400 hover:text-primary-600 dark:hover:text-white flex items-center justify-center font-bold transition-colors">✕</button>
        </div>

        <form action="{{ route('invoice.confirmPayment', $invoice->id) }}" method="POST" class="space-y-5">
            @csrf
            
            <div class="p-4 bg-emerald-50 dark:bg-emerald-950/40 rounded-2xl border border-emerald-200 dark:border-emerald-800/60 space-y-1">
                <p class="text-[11px] font-extrabold text-emerald-700 dark:text-emerald-400 uppercase tracking-wider">Total Tagihan Yang Dikonfirmasi</p>
                <p class="text-2xl font-black text-emerald-600 dark:text-emerald-400">
                    Rp {{ number_format($invoice->proformaInvoice ? $invoice->proformaInvoice->total : 0, 0, ',', '.') }}
                </p>
            </div>

            <div>
                <label class="block text-xs font-extrabold text-primary-500 dark:text-primary-400 uppercase tracking-wider mb-2">Pilih Status Pembayaran Baru</label>
                <select name="status_pembayaran" required class="w-full px-4 py-3 rounded-2xl border border-primary-200 dark:border-primary-800 dark:bg-primary-950 text-primary-900 dark:text-white text-sm font-bold focus:ring-2 focus:ring-emerald-500 focus:outline-none shadow-sm cursor-pointer">
                    <option value="lunas" selected>Lunas (Telah Diterima)</option>
                    <option value="belum_bayar">Belum Bayar</option>
                    <option value="dibatalkan">Dibatalkan</option>
                </select>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2 border-t border-primary-100 dark:border-primary-800">
                <button type="button" onclick="closeConfirmModal()" class="px-5 py-2.5 rounded-xl border border-primary-200 dark:border-primary-800 font-extrabold text-xs text-primary-600 dark:text-primary-400 hover:bg-primary-50 dark:hover:bg-primary-800 transition-colors">Batal</button>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs shadow-lg shadow-emerald-500/25 transition-all transform hover:-translate-y-0.5">Simpan Status</button>
            </div>
        </form>
    </div>
</div>

    <!-- Modal Edit Detail & Item Invoice -->
    <div id="editItemModal" class="fixed inset-0 z-[100] hidden bg-primary-950/60 backdrop-blur-md flex items-center justify-center p-4 overflow-y-auto">
        <div class="bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl p-6 max-w-3xl w-full shadow-2xl space-y-4 my-8">
            <div class="flex justify-between items-center pb-3 border-b border-primary-100 dark:border-primary-800">
                <h3 class="text-lg font-black text-primary-900 dark:text-white">Edit Detail & Item Layanan Invoice</h3>
                <button type="button" onclick="closeEditItemModal()" class="text-primary-400 hover:text-primary-600 font-bold">✕</button>
            </div>

            <form action="{{ route('invoice.update', $invoice->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-extrabold text-primary-500 dark:text-primary-400 uppercase tracking-wider mb-1">Nomor Seri Faktur Pajak (NSFP DJP)</label>
                    <input type="text" name="nomor_pajak" value="{{ $invoice->nomor_pajak }}" placeholder="Contoh: 010.000-26.00000001" class="w-full px-4 py-2.5 rounded-xl border border-primary-200 dark:border-primary-800 dark:bg-primary-950 dark:text-white font-mono text-sm focus:ring-2 focus:ring-accent focus:outline-none">
                </div>

                <div class="space-y-2">
                    <div class="flex justify-between items-center">
                        <label class="block text-xs font-extrabold text-primary-500 dark:text-primary-400 uppercase tracking-wider">Item Layanan Terfaktur</label>
                        <button type="button" onclick="addEditModalRow()" class="px-3 py-1 bg-accent text-white rounded-lg text-xs font-bold">+ Tambah Item</button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead>
                                <tr class="text-primary-400 border-b border-primary-100 dark:border-primary-800">
                                    <th class="py-2 px-2">Deskripsi Layanan / Item</th>
                                    <th class="py-2 px-2 w-32 text-right">Harga (Rp)</th>
                                    <th class="py-2 px-2 w-28 text-right">PPN (Rp)</th>
                                    <th class="py-2 px-2 w-32 text-right">Total (Rp)</th>
                                    <th class="py-2 px-2 w-10 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="editModalTableBody" class="divide-y divide-primary-50 dark:divide-primary-800/60">
                                @foreach($invoice->details as $i => $item)
                                <tr id="edit_row_{{ $i }}">
                                     <td class="py-2 px-2">
                                         <input type="hidden" name="details[{{ $i }}][pelanggan_corporate_service_id]" value="{{ $item->pelanggan_corporate_service_id }}">
                                         <input type="text" name="details[{{ $i }}][deskripsi_item]" value="{{ $item->deskripsi_item }}" required class="w-full px-3 py-1.5 rounded-lg border border-primary-200 dark:border-primary-800 dark:bg-primary-950 dark:text-white font-semibold">
                                     </td>
                                     <td class="py-2 px-2">
                                         <input type="text" name="details[{{ $i }}][harga]" value="{{ number_format($item->harga, 0, ',', '.') }}" required class="input-edit-harga w-full px-3 py-1.5 text-right rounded-lg border border-primary-200 dark:border-primary-800 dark:bg-primary-950 dark:text-white font-bold" oninput="formatAndCalcEditModalRow({{ $i }})">
                                     </td>
                                     <td class="py-2 px-2">
                                         <input type="text" name="details[{{ $i }}][pajak]" value="{{ number_format($item->pajak, 0, ',', '.') }}" class="input-edit-pajak w-full px-3 py-1.5 text-right rounded-lg border border-primary-200 dark:border-primary-800 dark:bg-primary-950 dark:text-white font-bold" oninput="formatAndCalcEditModalRow({{ $i }})">
                                     </td>
                                     <td class="py-2 px-2">
                                         <input type="text" name="details[{{ $i }}][total]" value="{{ number_format($item->total, 0, ',', '.') }}" readonly class="input-edit-total w-full px-3 py-1.5 text-right rounded-lg border border-primary-200 dark:border-primary-800 dark:bg-primary-900 dark:text-accent font-black">
                                     </td>
                                     <td class="py-2 px-2 text-center">
                                         <button type="button" onclick="removeEditModalRow({{ $i }})" class="text-rose-500 font-bold hover:text-rose-700">✕</button>
                                     </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-primary-100 dark:border-primary-800">
                    <button type="button" onclick="closeEditItemModal()" class="px-4 py-2.5 rounded-xl border border-primary-200 dark:border-primary-800 font-bold text-xs text-primary-600">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-accent text-white font-black text-xs hover:bg-accent/90 shadow-md shadow-accent/20">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endpush

<script>
    function formatRibuan(num) {
        if (num === null || num === undefined || num === '') return '0';
        let str = num.toString().replace(/[^0-9]/g, '');
        if (!str) return '0';
        return parseInt(str, 10).toLocaleString('id-ID');
    }

    function unformatRibuan(str) {
        if (!str) return 0;
        let clean = str.toString().replace(/[^0-9]/g, '');
        return parseInt(clean, 10) || 0;
    }

    function openPaymentModal() { document.getElementById('paymentModal').classList.remove('hidden'); }
    function closePaymentModal() { document.getElementById('paymentModal').classList.add('hidden'); }
    function openConfirmModal() { document.getElementById('confirmModal').classList.remove('hidden'); }
    function closeConfirmModal() { document.getElementById('confirmModal').classList.add('hidden'); }
    function openEditItemModal() { document.getElementById('editItemModal').classList.remove('hidden'); }
    function closeEditItemModal() { document.getElementById('editItemModal').classList.add('hidden'); }

    function formatInputWithCursor(inputEl) {
        if (!inputEl) return;
        const el = (inputEl.jquery ? inputEl[0] : inputEl);
        if (!el) return;

        const origVal = el.value || '';
        const origCursor = el.selectionStart || 0;

        let digitsBeforeCursor = 0;
        for (let i = 0; i < origCursor; i++) {
            if (/\d/.test(origVal[i])) {
                digitsBeforeCursor++;
            }
        }

        const rawVal = unformatRibuan(origVal);
        const formattedVal = formatRibuan(rawVal);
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

    let editModalRowIdx = {{ count($invoice->details) }};

    function addEditModalRow() {
        const html = `
            <tr id="edit_row_${editModalRowIdx}">
                <td class="py-2 px-2">
                    <input type="hidden" name="details[${editModalRowIdx}][pelanggan_corporate_service_id]" value="">
                    <input type="text" name="details[${editModalRowIdx}][deskripsi_item]" value="" required placeholder="Nama Layanan" class="w-full px-3 py-1.5 rounded-lg border border-primary-200 dark:border-primary-800 dark:bg-primary-950 dark:text-white font-semibold">
                </td>
                <td class="py-2 px-2">
                    <input type="text" name="details[${editModalRowIdx}][harga]" value="0" required class="input-edit-harga w-full px-3 py-1.5 text-right rounded-lg border border-primary-200 dark:border-primary-800 dark:bg-primary-950 dark:text-white font-bold" oninput="formatAndCalcEditModalRow(${editModalRowIdx}, this)">
                </td>
                <td class="py-2 px-2">
                    <input type="text" name="details[${editModalRowIdx}][pajak]" value="0" class="input-edit-pajak w-full px-3 py-1.5 text-right rounded-lg border border-primary-200 dark:border-primary-800 dark:bg-primary-950 dark:text-white font-bold" oninput="formatAndCalcEditModalRow(${editModalRowIdx}, this)">
                </td>
                <td class="py-2 px-2">
                    <input type="text" name="details[${editModalRowIdx}][total]" value="0" readonly class="input-edit-total w-full px-3 py-1.5 text-right rounded-lg border border-primary-200 dark:border-primary-800 dark:bg-primary-900 dark:text-accent font-black">
                </td>
                <td class="py-2 px-2 text-center">
                    <button type="button" onclick="removeEditModalRow(${editModalRowIdx})" class="text-rose-500 font-bold hover:text-rose-700">✕</button>
                </td>
            </tr>
        `;
        $('#editModalTableBody').append(html);
        editModalRowIdx++;
    }

    function formatAndCalcEditModalRow(idx, targetEl) {
        if (targetEl) {
            formatInputWithCursor(targetEl);
        }
        const inputHarga = $(`#edit_row_${idx} .input-edit-harga`);
        const inputPajak = $(`#edit_row_${idx} .input-edit-pajak`);

        const rawHarga = unformatRibuan(inputHarga.val());
        const rawPajak = unformatRibuan(inputPajak.val());

        const total = rawHarga + rawPajak;
        $(`#edit_row_${idx} .input-edit-total`).val(formatRibuan(total));
    }

    function removeEditModalRow(idx) {
        $(`#edit_row_${idx}`).remove();
    }
</script>
@endsection
