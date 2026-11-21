@extends('layouts.app')

@section('title', 'Detail Proforma Invoice')

@section('content')
<div class="space-y-6 max-w-5xl mx-auto pb-16">
    <!-- Top Bar Navigation & Actions -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 p-6 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl shadow-sm">
        <div class="space-y-1">
            <div class="flex flex-wrap items-center gap-3">
                <span class="px-2.5 py-1 rounded-xl bg-accent/10 text-accent font-black text-xs">PRF</span>
                <h1 class="text-2xl font-black text-primary-900 dark:text-white tracking-tight">Proforma Invoice #{{ $proforma->nomor_proforma }}</h1>
                @php
                    $badgeMap = [
                        'draft' => 'bg-amber-50 text-amber-800 border-amber-300 dark:bg-amber-900/40 dark:text-amber-300',
                        'dikirim' => 'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-900/30 dark:text-blue-400',
                        'disetujui' => 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-400',
                        'ditolak' => 'bg-rose-50 text-rose-700 border-rose-200 dark:bg-rose-900/30 dark:text-rose-400',
                        'dikonversi' => 'bg-purple-50 text-purple-700 border-purple-200 dark:bg-purple-900/30 dark:text-purple-400',
                    ];
                @endphp
                <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-black uppercase tracking-wider border {{ $badgeMap[$proforma->status] ?? '' }}">
                    {{ ucfirst($proforma->status) }}
                </span>
            </div>
            <p class="text-xs text-primary-400">Dibuat pada {{ \Carbon\Carbon::parse($proforma->created_at)->format('d M Y H:i') }} WIB</p>
        </div>

        <div class="flex items-center gap-2.5 shrink-0 flex-wrap lg:flex-nowrap">
            <a href="{{ route('proforma-invoice.index') }}" class="px-4 py-2.5 rounded-xl border border-primary-200 dark:border-primary-800 text-primary-700 dark:text-primary-300 font-extrabold hover:bg-primary-50 dark:hover:bg-primary-800 transition-colors text-xs uppercase tracking-wider whitespace-nowrap">
                Kembali
            </a>
            
            <a href="{{ route('proforma-invoice.downloadPdf', $proforma->id) }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-blue-600 text-white font-bold hover:bg-blue-700 transition-all text-xs flex items-center gap-2 shadow-md shadow-blue-500/20 whitespace-nowrap">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                Download PDF
            </a>

            @if($proforma->status === 'draft')
            <a href="{{ route('proforma-invoice.edit', $proforma->id) }}" class="px-4 py-2.5 rounded-xl bg-teal-600 text-white font-bold hover:bg-teal-700 transition-colors text-xs whitespace-nowrap">
                Edit Draft
            </a>
            <form action="{{ route('proforma-invoice.updateStatus', $proforma->id) }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="status" value="dikirim">
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-accent text-white font-bold hover:bg-accent/90 transition-all text-xs shadow-md shadow-accent/20 whitespace-nowrap">
                    Kirim ke Pelanggan
                </button>
            </form>
            @elseif($proforma->status === 'dikirim')
            <form action="{{ route('proforma-invoice.updateStatus', $proforma->id) }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="status" value="selesai">
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-emerald-600 text-white font-bold hover:bg-emerald-700 transition-all text-xs shadow-md shadow-emerald-500/20 whitespace-nowrap">
                    Tandai Selesai
                </button>
            </form>
            @elseif(in_array($proforma->status, ['selesai', 'disetujui']))
            <button type="button" onclick="openConvertModal()" class="px-5 py-2.5 rounded-xl bg-purple-600 text-white font-black hover:bg-purple-700 transition-all text-xs shadow-lg shadow-purple-500/25 flex items-center gap-2 transform hover:-translate-y-0.5 whitespace-nowrap">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                Konversi ke Invoice Resmi
            </button>
            @elseif($proforma->status === 'dikonversi' && $proforma->invoice)
            <a href="{{ route('invoice.show', $proforma->invoice->id) }}" class="px-4 py-2.5 rounded-xl bg-purple-100 text-purple-800 dark:bg-purple-900/40 dark:text-purple-300 font-extrabold border border-purple-300 dark:border-purple-700 text-xs whitespace-nowrap">
                Lihat Invoice Resmi (#{{ $proforma->invoice->nomor_invoice }})
            </a>
            @endif
        </div>
    </div>

    <!-- Visual Status Stepper (Buletan) -->
    <div class="p-6 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl shadow-sm">
        <h2 class="text-xs font-black uppercase tracking-widest text-primary-400 mb-6">Progress Dokumen Proforma</h2>
        
        <div class="relative w-full max-w-3xl mx-auto">
            {{-- Line track behind circles --}}
            <div class="absolute top-5 left-0 right-0 flex items-center" style="padding-left: calc(16.66%); padding-right: calc(16.66%);">
                <div class="w-full h-1 bg-primary-100 dark:bg-primary-800 rounded-full"></div>
            </div>
            @php
                $s1 = true;
                $s2 = in_array($proforma->status, ['dikirim', 'selesai', 'disetujui', 'dikonversi']);
                $s3 = in_array($proforma->status, ['selesai', 'disetujui', 'dikonversi']);

                $progressPct = '0%';
                if ($s3) $progressPct = '100%';
                elseif ($s2) $progressPct = '50%';
            @endphp
            {{-- Progress fill --}}
            <div class="absolute top-5 left-0 right-0 flex items-center" style="padding-left: calc(16.66%); padding-right: calc(16.66%);">
                <div class="h-1 bg-accent rounded-full transition-all duration-500" style="width: {{ $progressPct }};"></div>
            </div>

            {{-- Steps --}}
            <div class="relative z-10 flex items-start justify-between">
                {{-- Step 1 --}}
                <div class="flex flex-col items-center" style="width: 33.33%;">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-black transition-all shadow-md {{ $s1 ? 'bg-accent text-white ring-4 ring-accent/20' : 'bg-primary-100 dark:bg-primary-800 text-primary-400' }}">
                        @if($s2) ✓ @else 1 @endif
                    </div>
                    <span class="text-xs font-extrabold mt-2.5 text-primary-900 dark:text-white text-center">Draft Proforma</span>
                    <span class="text-[10px] text-primary-400 font-semibold">Dibuat</span>
                </div>

                {{-- Step 2 --}}
                <div class="flex flex-col items-center" style="width: 33.33%;">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-black transition-all shadow-md {{ $s2 ? 'bg-accent text-white ring-4 ring-accent/20' : 'bg-primary-100 dark:bg-primary-800 text-primary-400' }}">
                        @if($s3) ✓ @else 2 @endif
                    </div>
                    <span class="text-xs font-extrabold mt-2.5 text-primary-900 dark:text-white text-center">Dikirim</span>
                    <span class="text-[10px] text-primary-400 font-semibold">Ke Pelanggan</span>
                </div>

                {{-- Step 3 --}}
                <div class="flex flex-col items-center" style="width: 33.33%;">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-black transition-all shadow-md {{ $s3 ? 'bg-emerald-600 text-white ring-4 ring-emerald-500/20' : 'bg-primary-100 dark:bg-primary-800 text-primary-400' }}">
                        @if($s3) ✓ @else 3 @endif
                    </div>
                    <span class="text-xs font-extrabold mt-2.5 text-primary-900 dark:text-white text-center">Selesai</span>
                    <span class="text-[10px] text-primary-400 font-semibold">Siap Konversi</span>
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
        <!-- Informasi Pelanggan & Tanggal -->
        <div class="md:col-span-2 p-6 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl space-y-4 shadow-sm">
            <h2 class="text-xs font-black text-primary-400 uppercase tracking-widest">Tujuan Tagihan (Pelanggan Corporate)</h2>
            <div>
                <h3 class="text-2xl font-black text-primary-900 dark:text-white">
                    {{ $proforma->pelangganCorporate ? $proforma->pelangganCorporate->nama_corporate : '-' }}
                </h3>
                <p class="text-sm text-primary-500 font-mono mt-0.5">Kode Pelanggan: {{ $proforma->kode_corporate }}</p>
                <p class="text-sm text-primary-600 dark:text-primary-400 mt-2">
                    {{ $proforma->pelangganCorporate ? $proforma->pelangganCorporate->alamat_corporate : '-' }}
                </p>
                <div class="mt-4 pt-3 border-t border-primary-100 dark:border-primary-800 text-xs text-primary-500 space-y-1">
                    <p>PIC Utama: <strong class="text-primary-800 dark:text-primary-200">{{ $proforma->pelangganCorporate ? $proforma->pelangganCorporate->main_pic_nama : '-' }}</strong> ({{ $proforma->pelangganCorporate ? $proforma->pelangganCorporate->main_pic_kontak : '-' }})</p>
                    <p>Email: <strong class="text-primary-800 dark:text-primary-200">{{ $proforma->pelangganCorporate ? $proforma->pelangganCorporate->email_corporate : '-' }}</strong></p>
                </div>
            </div>
        </div>

        <!-- Ringkasan Waktu & Total -->
        <div class="p-6 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl space-y-4 shadow-sm flex flex-col justify-between">
            <div class="space-y-3">
                <h2 class="text-xs font-black text-primary-400 uppercase tracking-widest">Ringkasan Dokumen</h2>
                <div class="space-y-2.5 text-sm">
                    <div class="flex justify-between">
                        <span class="text-primary-500">Tanggal Terbit:</span>
                        <span class="font-bold text-primary-900 dark:text-white">{{ \Carbon\Carbon::parse($proforma->tgl)->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-primary-500">Syarat Bayar (TOP):</span>
                        <span class="font-bold text-primary-900 dark:text-white">{{ $proforma->syarat_bayar }} Hari</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-primary-500">Tanggal Jatuh Tempo:</span>
                        <span class="font-bold text-rose-600 dark:text-rose-400">{{ \Carbon\Carbon::parse($proforma->tempo)->format('d M Y') }}</span>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-primary-100 dark:border-primary-800 bg-accent/5 p-4 rounded-2xl border border-accent/20">
                <p class="text-xs font-extrabold text-primary-400 uppercase tracking-wider">Total Tagihan Proforma</p>
                <p class="text-3xl font-black text-accent mt-1 tracking-tight">Rp {{ number_format($proforma->total, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <!-- Tabel Rincian Item -->
    <div class="p-6 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl shadow-sm space-y-4">
        <h2 class="text-lg font-black text-primary-900 dark:text-white">Rincian Service / Item Tagihan</h2>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-xs font-extrabold uppercase tracking-wider text-primary-400 border-b border-primary-100 dark:border-primary-800">
                        <th class="py-3.5 px-3 w-12 text-center">No</th>
                        <th class="py-3.5 px-3">Deskripsi Layanan / Item</th>
                        <th class="py-3.5 px-3 text-right">Harga (Rp)</th>
                        <th class="py-3.5 px-3 text-right">Pajak (Rp)</th>
                        <th class="py-3.5 px-3 text-right">Total (Rp)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-primary-50 dark:divide-primary-800/60 text-sm">
                    @foreach($proforma->details as $idx => $item)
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

        <!-- Totals breakdown -->
        <div class="pt-4 border-t border-primary-100 dark:border-primary-800 flex flex-col items-end space-y-1.5 text-sm">
            <div class="flex justify-between w-full md:w-80">
                <span class="text-primary-500 font-medium">Subtotal:</span>
                <span class="font-bold text-primary-900 dark:text-white">Rp {{ number_format($proforma->subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between w-full md:w-80">
                <span class="text-primary-500 font-medium">Total Pajak:</span>
                <span class="font-bold text-primary-900 dark:text-white">Rp {{ number_format($proforma->pajak, 0, ',', '.') }}</span>
            </div>
            @if($proforma->potongan > 0)
            <div class="flex justify-between w-full md:w-80 text-rose-600">
                <span class="font-medium">Potongan / Diskon:</span>
                <span class="font-bold">- Rp {{ number_format($proforma->potongan, 0, ',', '.') }}</span>
            </div>
            @endif
            <div class="flex justify-between w-full md:w-80 text-base pt-2.5 border-t border-primary-200 dark:border-primary-800">
                <span class="font-black text-primary-900 dark:text-white">Total Akhir:</span>
                <span class="font-black text-accent text-xl">Rp {{ number_format($proforma->total, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Catatan & Pembayaran -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-stretch">
        <!-- Kolom Pembayaran Card -->
        <div class="p-4 sm:p-5 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl shadow-sm space-y-2 flex flex-col">
            <div class="flex items-center gap-2.5 pb-2 border-b border-primary-100 dark:border-primary-800">
                <div class="w-8 h-8 rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shadow-sm border border-emerald-500/20 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-[10px] font-black text-primary-400 uppercase tracking-widest leading-none mb-0.5">Informasi Pembayaran</h2>
                    <p class="text-xs sm:text-sm font-black text-primary-900 dark:text-white leading-none">Kolom Pembayaran & Rekening</p>
                </div>
            </div>
            <div class="flex-1 p-3 rounded-2xl bg-primary-50/70 dark:bg-primary-950/60 border border-primary-100 dark:border-primary-800/80 text-xs sm:text-sm whitespace-pre-line text-primary-800 dark:text-primary-200 font-medium leading-relaxed min-h-[120px]">{{ trim($proforma->kolom_pembayaran) ?: '-' }}</div>
        </div>

        <!-- Kolom Tagihan & Catatan Card -->
        <div class="p-4 sm:p-5 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl shadow-sm space-y-2 flex flex-col">
            <div class="flex items-center gap-2.5 pb-2 border-b border-primary-100 dark:border-primary-800">
                <div class="w-8 h-8 rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center shadow-sm border border-amber-500/20 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-[10px] font-black text-primary-400 uppercase tracking-widest leading-none mb-0.5">Syarat & Ketentuan</h2>
                    <p class="text-xs sm:text-sm font-black text-primary-900 dark:text-white leading-none">Kolom Tagihan & Catatan</p>
                </div>
            </div>
            <div class="flex-1 p-3 rounded-2xl bg-amber-500/5 dark:bg-amber-500/10 border border-amber-500/20 text-xs sm:text-sm whitespace-pre-line text-primary-800 dark:text-primary-200 font-medium leading-relaxed min-h-[120px]">{{ trim($proforma->kolom_tagihan) ?: '-' }}</div>
        </div>
    </div>
</div>

<!-- Modal Konversi ke Invoice -->
<div id="convertModal" class="fixed inset-0 z-50 hidden bg-primary-950/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl p-6 max-w-md w-full shadow-2xl space-y-4">
        <div class="flex justify-between items-center pb-3 border-b border-primary-100 dark:border-primary-800">
            <h3 class="text-lg font-black text-primary-900 dark:text-white">Konversi ke Invoice Resmi</h3>
            <button type="button" onclick="closeConvertModal()" class="text-primary-400 hover:text-primary-600 font-bold">✕</button>
        </div>

        <form action="{{ route('proforma-invoice.convertToInvoice', $proforma->id) }}" method="POST" class="space-y-4">
            @csrf
            <p class="text-sm text-primary-600 dark:text-primary-400">
                Proforma Invoice ini akan dikonversi menjadi Invoice resmi. Seluruh data detail item akan diduplikasi secara otomatis.
            </p>

            <div>
                <label class="block text-xs font-extrabold text-primary-500 dark:text-primary-400 uppercase tracking-wider mb-1">Nomor Seri Faktur Pajak (NSFP - Opsional)</label>
                <input type="text" name="nomor_pajak" placeholder="Contoh: 010.000-26.00000001" class="w-full px-4 py-3 rounded-xl border border-primary-200 dark:border-primary-800 dark:bg-primary-950 dark:text-white font-mono text-sm focus:ring-2 focus:ring-accent focus:outline-none">
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeConvertModal()" class="px-4 py-2.5 rounded-xl border border-primary-200 dark:border-primary-800 font-bold text-xs text-primary-600">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-purple-600 text-white font-black text-xs hover:bg-purple-700 shadow-md shadow-purple-500/20">Konversi Sekarang</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openConvertModal() {
        document.getElementById('convertModal').classList.remove('hidden');
    }
    function closeConvertModal() {
        document.getElementById('convertModal').classList.add('hidden');
    }
</script>
@endsection
