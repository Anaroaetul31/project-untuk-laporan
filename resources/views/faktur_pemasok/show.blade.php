@extends('layouts.app')

@section('title', 'Detail Supplier Invoice - ' . $faktur->kode_faktur)

@section('content')
<!-- Page Header Component -->
<x-page-header 
    badge="SUPPLIER INVOICE & PENERIMAAN BARANG"
    title="Detail Supplier Invoice" 
    subtitle="Informasi tagihan invoice, penyesuaian harga riil, serta dokumentasi foto barang diterima.">
    <x-slot:actions>
        <a href="{{ route('faktur_pemasok.export_pdf', [$faktur->id, 'action' => 'print']) }}" target="_blank" class="px-4 py-2.5 bg-amber-50 border border-amber-200 rounded-xl text-xs font-bold text-amber-700 hover:bg-amber-100 transition-all flex items-center gap-2 shadow-2xs cursor-pointer">
            <i class="fa-solid fa-print text-xs text-amber-600"></i> Cetak PDF Invoice
        </a>
        <a href="{{ route('faktur_pemasok.export_pdf', [$faktur->id, 'action' => 'download']) }}" class="px-4 py-2.5 bg-emerald-50 border border-emerald-200 rounded-xl text-xs font-bold text-emerald-700 hover:bg-emerald-100 transition-all flex items-center gap-2 shadow-2xs cursor-pointer">
            <i class="fa-solid fa-file-pdf text-xs text-emerald-600"></i> Unduh PDF Invoice
        </a>
        <a href="{{ route('faktur_pemasok.index') }}" class="px-4 py-2.5 bg-white border border-slate-300 rounded-xl text-xs font-bold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700 hover:border-emerald-300 transition-all flex items-center gap-2 shadow-2xs cursor-pointer">
            <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke Daftar
        </a>
    </x-slot:actions>
</x-page-header>



<!-- Executive 2-Column Detail Header Section -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <!-- Left 2 Columns: Invoice Info & Metadata -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-[0_4px_20px_rgb(0,0,0,0.03)] p-6 sm:p-7 relative overflow-hidden flex flex-col justify-between">
        <!-- Decorative bg accent -->
        <div class="absolute -top-16 -left-16 w-36 h-36 bg-emerald-500/5 rounded-full blur-2xl pointer-events-none"></div>

        <div>
            <!-- Header Identity & Badges -->
            <div class="flex items-start justify-between gap-4 pb-6 border-b border-slate-100">
                <div class="flex items-center gap-4 min-w-0">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white flex items-center justify-center text-2xl shrink-0 shadow-md">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>
                    <div class="min-w-0">
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-0.5">FAKTUR PEMASOK</span>
                        <h2 class="font-heading font-black text-slate-900 text-2xl sm:text-3xl tracking-tight leading-none truncate">{{ $faktur->kode_faktur }}</h2>
                    </div>
                </div>
            </div>

            <!-- Status Badges Row -->
            <div class="flex items-center gap-2 flex-wrap py-4 border-b border-slate-100">
                @php
                    $tipeFaktur = strtolower($faktur->tipe_pembayaran ?? 'lunas');
                    $jumlahTermin = $faktur->jumlah_termin ?? ($faktur->purchaseOrder->jumlah_termin ?? 1);
                    if ($tipeFaktur === 'termin') {
                        $tipeText = 'TERM OF PAYMENT (' . $jumlahTermin . ' KALI)';
                        $tipeBadgeStyle = 'bg-indigo-50 text-indigo-700 border border-indigo-200/80';
                        $tipeBadgeIcon = 'fa-calendar-days';
                    } elseif ($tipeFaktur === 'cbd') {
                        $tipeText = 'CBD (CASH BEFORE DELIVERY)';
                        $tipeBadgeStyle = 'bg-amber-50 text-amber-700 border border-amber-200/80';
                        $tipeBadgeIcon = 'fa-hand-holding-dollar';
                    } elseif ($tipeFaktur === 'cod') {
                        $tipeText = 'COD (CASH ON DELIVERY)';
                        $tipeBadgeStyle = 'bg-sky-50 text-sky-700 border border-sky-200/80';
                        $tipeBadgeIcon = 'fa-truck-ramp-box';
                    } else {
                        $tipeText = 'CASH / TUNAI (LUNAS)';
                        $tipeBadgeStyle = 'bg-emerald-50 text-emerald-700 border border-emerald-200/80';
                        $tipeBadgeIcon = 'fa-money-bill-wave';
                    }
                @endphp
                <span class="whitespace-nowrap inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] font-bold {{ $tipeBadgeStyle }} shadow-2xs">
                    <i class="fa-solid {{ $tipeBadgeIcon }} text-[10px]"></i> Skema: {{ $tipeText }}
                </span>

                @if($faktur->status_pembayaran === 'lunas')
                    <span class="whitespace-nowrap inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80 shadow-2xs">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Status: Lunas
                    </span>
                @else
                    <span class="whitespace-nowrap inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200/80 shadow-2xs">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Status: {{ $faktur->tipe_pembayaran === 'termin' ? 'Dibayar Sebagian' : 'Menunggu Pembayaran' }}
                    </span>
                @endif

                @php
                    $trxMasuk = $faktur->transaksiGudang ? $faktur->transaksiGudang->where('jenis_transaksi', 'MASUK')->first() : null;
                    $tglTerimaFaktur = $faktur->tanggal_terima ?? ($trxMasuk ? $trxMasuk->tanggal_transaksi : ($faktur->status_penerimaan === 'diterima' ? $faktur->updated_at : null));
                @endphp
                @if($faktur->status_penerimaan === 'diterima')
                    <span class="whitespace-nowrap inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80 shadow-2xs">
                        <i class="fa-solid fa-box-check text-[10px]"></i> Barang Diterima {{ $tglTerimaFaktur ? '(' . \Carbon\Carbon::parse($tglTerimaFaktur)->locale('id')->translatedFormat('d M Y') . ')' : '' }}
                    </span>
                @else
                    <span class="whitespace-nowrap inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200/80 shadow-2xs">
                        <i class="fa-solid fa-box-open text-[10px]"></i> Menunggu Barang Diterima
                    </span>
                @endif

                @php
                    $metodeFormat = [
                        'cash' => 'Cash / Tunai',
                        'transfer' => 'Transfer Bank',
                        'ewallet' => 'E-Wallet / QRIS',
                        'bca_va' => 'BCA Virtual Account', 'bni_va' => 'BNI Virtual Account', 'bri_va' => 'BRI Virtual Account', 'echannel' => 'Mandiri Virtual Account',
                        'gopay' => 'GoPay', 'shopeepay' => 'ShopeePay', 'qris' => 'QRIS'
                    ];
                    $metodeName = $faktur->metode_pembayaran ? ($metodeFormat[$faktur->metode_pembayaran] ?? strtoupper($faktur->metode_pembayaran)) : 'Transfer Bank';
                @endphp
                <span class="whitespace-nowrap inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] font-bold bg-sky-50 text-sky-700 border border-sky-200/80 shadow-2xs">
                    <i class="fa-solid fa-wallet text-[10px]"></i> {{ $metodeName }}
                </span>

                @if($faktur->file_perjanjian)
                    <a href="{{ asset('storage/' . $faktur->file_perjanjian) }}" target="_blank" class="whitespace-nowrap inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] font-bold bg-purple-50 text-purple-700 border border-purple-200/80 hover:bg-purple-100 transition-all shadow-2xs">
                        <i class="fa-solid fa-file-contract text-[10px]"></i> Surat Perjanjian / Kontrak (PDF)
                    </a>
                @endif
            </div>

            <!-- Structured Metadata Grid (2x2) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-5">
                <div class="p-3.5 bg-slate-50/80 rounded-xl border border-slate-100 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-white border border-slate-200/80 text-slate-500 flex items-center justify-center text-sm shadow-2xs shrink-0">
                        <i class="fa-solid fa-building"></i>
                    </div>
                    <div class="min-w-0">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Pemasok / Supplier</span>
                        <span class="text-xs font-bold text-slate-900 truncate block">{{ $faktur->purchaseOrder->pemasok->nama_pemasok ?? '-' }}</span>
                    </div>
                </div>

                <div class="p-3.5 bg-slate-50/80 rounded-xl border border-slate-100 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-white border border-slate-200/80 text-indigo-500 flex items-center justify-center text-sm shadow-2xs shrink-0">
                        <i class="fa-solid fa-receipt"></i>
                    </div>
                    <div class="min-w-0">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">No. Invoice Toko</span>
                        <span class="text-xs font-bold font-mono text-indigo-600 truncate block">{{ $faktur->nomor_faktur_toko ?? '-' }}</span>
                    </div>
                </div>

                <div class="p-3.5 bg-slate-50/80 rounded-xl border border-slate-100 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-white border border-slate-200/80 text-emerald-600 flex items-center justify-center text-sm shadow-2xs shrink-0">
                        <i class="fa-solid fa-file-invoice"></i>
                    </div>
                    <div class="min-w-0">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Referensi Purchase Order</span>
                        <a href="{{ route('purchase_order.show', $faktur->purchase_order_id) }}" class="text-xs font-bold font-mono text-emerald-700 hover:underline truncate block">
                            {{ $faktur->purchaseOrder->kode_po ?? '-' }}
                        </a>
                    </div>
                </div>

                <div class="p-3.5 bg-slate-50/80 rounded-xl border border-slate-100 flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-white border border-slate-200/80 text-slate-500 flex items-center justify-center text-sm shadow-2xs shrink-0">
                        <i class="fa-regular fa-calendar-check"></i>
                    </div>
                    <div class="min-w-0">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Tanggal Faktur / Penerimaan</span>
                        <span class="text-xs font-bold text-slate-900 truncate block">
                            {{ $faktur->tanggal_faktur ? \Carbon\Carbon::parse($faktur->tanggal_faktur)->locale('id')->translatedFormat('d F Y') : '-' }}
                            @if($tglTerimaFaktur)
                                <span class="text-emerald-700 font-extrabold text-[11px] block">(Diterima: {{ \Carbon\Carbon::parse($tglTerimaFaktur)->locale('id')->translatedFormat('d M Y') }})</span>
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right 1 Column: Total Price & Quick Action Panel -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_4px_20px_rgb(0,0,0,0.03)] p-6 flex flex-col justify-start gap-5 relative overflow-hidden">
        <!-- Total Price Banner Box -->
        <div class="p-5 bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white rounded-2xl border border-slate-800 shadow-md">
            <span class="text-[10px] font-mono font-bold uppercase tracking-wider text-slate-400 block mb-1">TOTAL TAGIHAN FAKTUR</span>
            <div class="font-heading font-black text-emerald-400 text-3xl tracking-tight">
                Rp {{ number_format($faktur->total_harga, 0, ',', '.') }}
            </div>
            <span class="text-[11px] text-slate-400 block mt-1">Termasuk PPN & Rincian Item PO</span>
        </div>

        <div class="border-t border-slate-100 pt-4 space-y-3">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block mb-1">TINDAKAN FAKTUR</span>

            @if($faktur->status_pembayaran !== 'lunas')
                @if($faktur->tipe_pembayaran === 'termin')
                    <button type="button" onclick="openModalTermin()" class="w-full px-4 py-3 bg-indigo-600 hover:bg-indigo-500 text-white rounded-xl text-xs font-bold transition-all shadow-md hover:shadow-indigo-500/25 flex items-center justify-center gap-2 cursor-pointer transform hover:-translate-y-0.5">
                        <i class="fa-solid fa-credit-card text-sm"></i> Catat Pembayaran Termin
                    </button>
                @else
                    <button type="button" onclick="openModalLunasi('{{ route('faktur_pemasok.lunasi', $faktur->id) }}', '{{ $faktur->kode_faktur }}', 'Rp {{ number_format($faktur->sisa_pembayaran ?? $faktur->total_harga, 0, ',', '.') }}', '{{ $metodeName }}')" class="w-full px-4 py-3 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl text-xs font-bold transition-all shadow-md hover:shadow-emerald-500/25 flex items-center justify-center gap-2 cursor-pointer transform hover:-translate-y-0.5">
                        <i class="fa-solid fa-check-double text-sm"></i> Lunasi Pembayaran
                    </button>
                @endif
            @endif

            @php
                $showTerimaBarang = true;
                if ($faktur->tipe_pembayaran === 'cbd' && $faktur->status_pembayaran !== 'lunas') {
                    $showTerimaBarang = false;
                }
            @endphp
            @if($faktur->status_penerimaan !== 'diterima' && $showTerimaBarang)
                @can('terima_barang')
                <button type="button" onclick="openModalTerima('{{ route('faktur_pemasok.terima_barang', $faktur->id) }}')" class="w-full px-4 py-3 bg-teal-600 hover:bg-teal-500 text-white rounded-xl text-xs font-bold transition-all shadow-md hover:shadow-teal-500/25 flex items-center justify-center gap-2 cursor-pointer transform hover:-translate-y-0.5">
                    <i class="fa-solid fa-boxes-packing text-sm"></i> Terima Fisik Barang ke Gudang
                </button>
                @endcan
            @endif

            <!-- Hapus Action -->
            <form action="{{ route('faktur_pemasok.destroy', $faktur->id) }}" method="POST" class="w-full" onsubmit="return confirm('Apakah Anda yakin ingin menghapus faktur {{ $faktur->kode_faktur }}? Data yang dihapus tidak dapat dikembalikan.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="w-full px-4 py-2.5 bg-white hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200 hover:border-rose-300 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 cursor-pointer shadow-2xs">
                    <i class="fa-solid fa-trash-can text-xs"></i> Hapus Faktur
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Section Termin Progress & Payment History (Shown if tipe_pembayaran === 'termin' or has payments) -->
@if($faktur->tipe_pembayaran === 'termin' || $faktur->pembayaranTermins->count() > 0)
@php
    $totalDibayar = (float) $faktur->pembayaranTermins->sum('jumlah_dibayar');
    $sisaTagihan = (float) ($faktur->sisa_pembayaran ?? max(0, $faktur->total_harga - $totalDibayar));
    $persenLunas = $faktur->total_harga > 0 ? min(100, round(($totalDibayar / $faktur->total_harga) * 100)) : 0;
    $jumlahTerminRencana = $faktur->jumlah_termin ?? ($faktur->purchaseOrder->jumlah_termin ?? 1);
    $jumlahTerminTerbayar = $faktur->pembayaranTermins->count();
    $isTerminPertama = $jumlahTerminTerbayar === 0;
    // Ambil jadwal jatuh tempo yang ditetapkan saat PO
    $jadwalJatuhTempo = $faktur->purchaseOrder->jadwal_jatuh_tempo_termin ?? [];
@endphp
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_4px_20px_rgb(0,0,0,0.03)] p-6 mb-6">
    <div class="flex items-center justify-between gap-4 mb-4 border-b border-slate-100 pb-3.5">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-indigo-100/80 text-indigo-700 border border-indigo-200/80 flex items-center justify-center text-lg font-bold shrink-0 shadow-2xs">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </div>
            <div>
                <h3 class="font-heading font-extrabold text-slate-900 text-base">Progres Pembayaran Termin (Cicilan)</h3>
                <p class="text-xs text-slate-500 font-medium">Rekapitulasi pembayaran bertahap untuk Faktur {{ $faktur->kode_faktur }}</p>
            </div>
        </div>
        @if($faktur->status_pembayaran !== 'lunas')
            <button type="button" onclick="openModalTermin()" class="px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-bold transition-all shadow-2xs flex items-center gap-1.5 cursor-pointer">
                <i class="fa-solid fa-plus text-xs"></i> Catat Pembayaran
            </button>
        @endif
    </div>

    <!-- Rencana Termin Cards -->
    <div class="flex flex-wrap gap-2 mb-4">
        @for($t = 1; $t <= $jumlahTerminRencana; $t++)
        @php
            $bayaranKe = $faktur->pembayaranTermins->get($t - 1);
            $isDP = ($t === 1);
            $isDone = !is_null($bayaranKe);
            $jadwalTermin = $jadwalJatuhTempo[$t - 1] ?? null;
        @endphp
        <div class="px-3 py-2 rounded-md border {{ $isDone ? 'bg-emerald-50/50 border-emerald-200' : 'bg-white border-slate-200' }} flex flex-col justify-center min-w-[120px] shadow-[0_1px_2px_rgb(0,0,0,0.02)]">
            <div class="flex items-center gap-1.5 mb-1">
                <i class="fa-solid {{ $isDone ? 'fa-circle-check text-emerald-500' : 'fa-circle-dot text-slate-300' }} text-[10px]"></i>
                <span class="text-[10px] font-bold uppercase tracking-wider {{ $isDone ? 'text-emerald-700' : 'text-slate-500' }}">Termin {{ $t }}{{ $isDP ? ' (DP)' : '' }}</span>
            </div>
            <div class="font-mono font-extrabold text-[11px] {{ $isDone ? 'text-emerald-800' : 'text-slate-600' }} leading-none">
                {{ $isDone ? 'Rp ' . number_format($bayaranKe->jumlah_dibayar, 0, ',', '.') : 'Menunggu Pembayaran' }}
            </div>
            <div class="text-[9px] font-medium {{ $isDone ? 'text-emerald-600' : 'text-amber-600' }} mt-1 leading-none">
                @if($isDone)
                    {{ \Carbon\Carbon::parse($bayaranKe->tanggal_pembayaran)->format('d M Y') }}
                @elseif($jadwalTermin)
                    <i class="fa-solid fa-calendar-day text-[8px]"></i> Jatuh Tempo: {{ \Carbon\Carbon::parse($jadwalTermin)->locale('id')->translatedFormat('d M Y') }}
                @else
                    @php
                        $baseDateObj = $faktur->tanggal_faktur ? \Carbon\Carbon::parse($faktur->tanggal_faktur) : ($faktur->purchaseOrder && $faktur->purchaseOrder->tanggal_po ? \Carbon\Carbon::parse($faktur->purchaseOrder->tanggal_po) : \Carbon\Carbon::parse($faktur->created_at));
                        $fallbackDate = $baseDateObj->copy()->addDays($t * 30);
                    @endphp
                    <i class="fa-solid fa-calendar-day text-[8px]"></i> Jatuh Tempo: {{ $fallbackDate->locale('id')->translatedFormat('d M Y') }}
                @endif
            </div>
        </div>
        @endfor
    </div>

    <!-- Timeline Steps Progress Card -->
    <div class="p-6 bg-white rounded-2xl border border-slate-200 shadow-sm mb-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-4">
            <div>
                <h4 class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">Progres Pelunasan</h4>
                <div class="flex items-baseline gap-2">
                    <span class="text-3xl font-black text-slate-800 tracking-tighter">{{ $persenLunas }}%</span>
                </div>
            </div>
            
            <div class="flex items-center gap-5">
                <div class="text-right">
                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Total Terbayar</div>
                    <div class="text-sm font-extrabold font-mono text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-100">Rp {{ number_format($totalDibayar, 0, ',', '.') }}</div>
                </div>
                <div class="text-right">
                    <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Sisa Tagihan</div>
                    <div class="text-sm font-extrabold font-mono {{ $sisaTagihan > 0 ? 'text-rose-600 bg-rose-50 border border-rose-100' : 'text-slate-500 bg-slate-50 border border-slate-100' }} px-2.5 py-1 rounded-lg">Rp {{ number_format($sisaTagihan, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        <div class="px-2 sm:px-6 mt-10 mb-4">
            <div class="relative w-full">
                <!-- Garis Background -->
                <div class="absolute top-4 left-0 right-0 h-1.5 bg-slate-100 rounded-full -mt-0.75"></div>
                
                <!-- Garis Progres Aktif -->
                @php
                    $stepPercent = $jumlahTerminRencana > 1 ? ($jumlahTerminTerbayar / ($jumlahTerminRencana - 1)) * 100 : 100;
                    if ($stepPercent > 100) $stepPercent = 100;
                @endphp
                <div class="absolute top-4 left-0 h-1.5 bg-indigo-500 rounded-full -mt-0.75 transition-all duration-1000 ease-out shadow-[0_0_8px_rgba(99,102,241,0.6)]" style="width: {{ $stepPercent }}%;"></div>
                
                <!-- Titik-titik Termin -->
                <div class="relative flex justify-between w-full">
                    @for($t = 1; $t <= $jumlahTerminRencana; $t++)
                        @php
                            $isCompleted = $t <= $jumlahTerminTerbayar;
                            $isActive = $t === $jumlahTerminTerbayar + 1;
                        @endphp
                        <div class="flex flex-col items-center relative z-10">
                            <!-- Lingkaran -->
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-black transition-all duration-500 {{ $isCompleted ? 'bg-indigo-600 text-white shadow-md ring-4 ring-indigo-50' : ($isActive ? 'bg-white text-indigo-600 border-[3px] border-indigo-500 shadow-md ring-4 ring-indigo-50 scale-110' : 'bg-white text-slate-300 border-[3px] border-slate-100') }}">
                                @if($isCompleted)
                                    <i class="fa-solid fa-check"></i>
                                @else
                                    {{ $t }}
                                @endif
                            </div>
                            
                            <!-- Label Teks di Bawah Lingkaran -->
                            <div class="absolute top-10 text-center w-24 left-1/2 -ml-12 mt-1">
                                <div class="text-[9px] sm:text-[10px] font-extrabold uppercase tracking-wider {{ $isCompleted ? 'text-indigo-700' : ($isActive ? 'text-indigo-600' : 'text-slate-400') }}">
                                    Termin {{ $t }}
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
            <div class="h-10"></div> <!-- Spacer agar label teks tidak terpotong -->
        </div>
    </div>

    <!-- Table Riwayat Termin -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/70 text-slate-500 border-b border-slate-100 text-[10px] font-extrabold uppercase tracking-wider">
                    <th class="px-4 py-3">KODE BAYAR</th>
                    <th class="px-4 py-3">TANGGAL</th>
                    <th class="px-4 py-3 text-right">DIBAYAR</th>
                    <th class="px-4 py-3">CATATAN</th>
                    <th class="px-4 py-3 text-center">BUKTI</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                @forelse($faktur->pembayaranTermins as $termin)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-4 py-3 whitespace-nowrap font-mono font-bold text-indigo-600">{{ $termin->kode_pembayaran }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">{{ \Carbon\Carbon::parse($termin->tanggal_pembayaran)->locale('id')->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-3 whitespace-nowrap text-right font-bold text-emerald-700 font-mono">Rp {{ number_format($termin->jumlah_dibayar, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $termin->catatan ?: '-' }}</td>
                        <td class="px-4 py-3 text-center whitespace-nowrap">
                            @if($termin->bukti_pembayaran)
                                <a href="{{ asset('storage/' . $termin->bukti_pembayaran) }}" target="_blank" class="px-2.5 py-1 bg-white border border-slate-300 rounded-lg text-[10px] font-bold text-slate-700 hover:bg-slate-50 shadow-2xs">
                                    <i class="fa-solid fa-file text-indigo-500"></i> Bukti
                                </a>
                            @else
                                <span class="text-slate-400 font-normal italic">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-slate-400 font-medium">Belum ada catatan pembayaran termin.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif

<!-- Middle Section 1: Informasi Pembayaran Pemasok (Dinamis Sesuai Metode Pembayaran PO) -->
@php
    $pemasok = $faktur->purchaseOrder->pemasok ?? null;
    $metode = strtolower($faktur->metode_pembayaran ?? $faktur->purchaseOrder->metode_pembayaran ?? 'transfer');
    $isEwallet = ($metode === 'ewallet' || str_contains($metode, 'qris') || str_contains($metode, 'gopay') || str_contains($metode, 'shopee') || str_contains($metode, 'dana') || str_contains($metode, 'ovo'));
    $isCash = ($metode === 'cash' || str_contains($metode, 'tunai'));
@endphp
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_4px_20px_rgb(0,0,0,0.03)] p-6 mb-6">
    <div class="flex items-center gap-3 mb-4 border-b border-slate-100 pb-3.5">
        <div class="w-10 h-10 rounded-xl bg-emerald-100/80 text-emerald-700 border border-emerald-200/80 flex items-center justify-center text-lg font-bold shrink-0 shadow-2xs">
            <i class="fa-solid fa-credit-card"></i>
        </div>
        <div>
            <h3 class="font-heading font-extrabold text-slate-900 text-base">Informasi Pembayaran Pemasok</h3>
            <p class="text-xs text-slate-500 font-medium">Metode Pembayaran PO: <strong class="text-slate-800 font-bold uppercase">{{ $metode === 'ewallet' ? 'E-Wallet / QRIS' : ($metode === 'cash' ? 'Cash / Tunai' : 'Transfer Bank') }}</strong> | Toko/Supplier: <strong class="text-slate-800 font-bold">{{ $pemasok->nama_pemasok ?? '-' }}</strong></p>
        </div>
    </div>

    @if($isEwallet)
        <!-- Dynamic E-Wallet Box ONLY -->
        <div class="p-4 bg-indigo-50/70 rounded-2xl border border-indigo-200/80 space-y-2.5 shadow-2xs max-w-xl">
            <div class="flex items-center gap-2 text-indigo-900 font-extrabold text-xs tracking-wider border-b border-indigo-200/60 pb-2">
                <i class="fa-solid fa-qrcode text-indigo-600 text-sm"></i>
                <span>INFORMASI E-WALLET / QRIS PEMASOK</span>
            </div>
            @if($pemasok && ($pemasok->nama_ewallet || $pemasok->nomor_ewallet || $pemasok->nama_akun_ewallet))
                <div class="space-y-1.5 text-xs text-slate-700">
                    <div class="flex justify-between items-center"><span class="text-slate-500 font-medium">Nama E-Wallet:</span> <strong class="text-slate-900 font-bold">{{ $pemasok->nama_ewallet ?: '-' }}</strong></div>
                    <div class="flex justify-between items-center"><span class="text-slate-500 font-medium">Nomor E-Wallet:</span> <strong class="font-mono text-slate-900 text-sm font-black">{{ $pemasok->nomor_ewallet ?: '-' }}</strong></div>
                    <div class="flex justify-between items-center pt-1 border-t border-indigo-200/40"><span class="text-slate-500 font-medium">Nama Akun E-Wallet (Atas Nama):</span> <strong class="text-indigo-800 font-extrabold">{{ $pemasok->nama_akun_ewallet ?: '-' }}</strong></div>
                </div>
            @else
                <p class="text-xs text-slate-400 font-medium italic py-2">Pemasok belum mendaftarkan data E-Wallet.</p>
            @endif
        </div>
    @elseif($isCash)
        <!-- Dynamic Cash Box ONLY -->
        <div class="p-4 bg-amber-50/70 rounded-2xl border border-amber-200/80 space-y-2.5 shadow-2xs max-w-xl">
            <div class="flex items-center gap-2 text-amber-900 font-extrabold text-xs tracking-wider border-b border-amber-200/60 pb-2">
                <i class="fa-solid fa-money-bill-wave text-amber-600 text-sm"></i>
                <span>INFORMASI PEMBAYARAN TUNAI (CASH)</span>
            </div>
            <p class="text-xs text-slate-700 font-medium">Pembayaran dilakukan secara langsung (Cash / Tunai) kepada pihak toko/supplier saat penyerahan nota/barang.</p>
        </div>
    @else
        <!-- Dynamic Rekening Bank Box ONLY -->
        <div class="p-4 bg-emerald-50/70 rounded-2xl border border-emerald-200/80 space-y-2.5 shadow-2xs max-w-xl">
            <div class="flex items-center gap-2 text-emerald-900 font-extrabold text-xs tracking-wider border-b border-emerald-200/60 pb-2">
                <i class="fa-solid fa-building-columns text-emerald-600 text-sm"></i>
                <span>INFORMASI REKENING BANK PEMASOK</span>
            </div>
            @if($pemasok && ($pemasok->nama_bank || $pemasok->nomor_rekening))
                <div class="space-y-1.5 text-xs text-slate-700">
                    <div class="flex justify-between items-center"><span class="text-slate-500 font-medium">Nama Bank:</span> <strong class="text-slate-900 font-bold">{{ $pemasok->nama_bank ?: '-' }}</strong></div>
                    <div class="flex justify-between items-center"><span class="text-slate-500 font-medium">Nomor Rekening:</span> <strong class="font-mono text-slate-900 text-sm font-black">{{ $pemasok->nomor_rekening ?: '-' }}</strong></div>
                    <div class="flex justify-between items-center pt-1 border-t border-emerald-200/40"><span class="text-slate-500 font-medium">Nama Penerima (Atas Nama):</span> <strong class="text-emerald-800 font-extrabold">{{ $pemasok->nama_penerima ?: '-' }}</strong></div>
                </div>
            @else
                <p class="text-xs text-slate-400 font-medium italic py-2">Pemasok belum mendaftarkan data Rekening Bank.</p>
            @endif
        </div>
    @endif
</div>

<!-- Middle Section 2: Uploaded Documentation Files Card -->
@php
    $fotos = [];
    if ($faktur->foto_barang) {
        $decoded = json_decode($faktur->foto_barang, true);
        if (is_array($decoded)) {
            $fotos = $decoded;
        } else {
            $fotos = [$faktur->foto_barang];
        }
    }
@endphp

@if($faktur->file_faktur)
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Dokumen Invoice Toko -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_4px_20px_rgb(0,0,0,0.03)] p-5 hover:shadow-md transition-shadow group">
            <div class="flex items-center gap-2.5 mb-4 border-b border-slate-100 pb-3">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                <h3 class="font-heading font-extrabold text-slate-900 text-sm">Dokumen Invoice Toko</h3>
            </div>
            <div class="flex items-center justify-between p-3.5 bg-slate-50 rounded-xl border border-slate-200/80">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-file-pdf text-lg"></i>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-slate-800 block">Berkas Invoice Resmi</span>
                        <span class="text-[11px] text-slate-400 font-medium">Dokumen invoice terunggah</span>
                    </div>
                </div>
                <a href="{{ asset('storage/' . $faktur->file_faktur) }}" target="_blank" class="px-3 py-1.5 bg-white border border-slate-300 rounded-lg text-xs font-bold text-slate-700 hover:bg-slate-50 transition-all flex items-center gap-1.5 shadow-2xs">
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i> Buka File
                </a>
            </div>
        </div>

        <!-- Bukti Foto Barang Physical -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_4px_20px_rgb(0,0,0,0.03)] p-5 hover:shadow-md transition-shadow group">
            <div class="flex items-center justify-between gap-3 mb-4 border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                    <h3 class="font-heading font-extrabold text-slate-900 text-sm">Bukti Foto Fisik Barang (Diterima)</h3>
                </div>
                @if($tglTerimaFaktur)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80 shadow-2xs">
                        <i class="fa-regular fa-calendar-check text-[10px]"></i>
                        Diterima: {{ \Carbon\Carbon::parse($tglTerimaFaktur)->locale('id')->translatedFormat('d F Y') }}
                    </span>
                @endif
            </div>
            @if(count($fotos) > 0)
                <div class="flex gap-3 overflow-x-auto py-2 px-1 pb-4 scrollbar-hide">
                    @foreach($fotos as $idx => $foto)
                        <a href="{{ asset('storage/' . $foto) }}" target="_blank" class="block w-24 h-24 rounded-2xl border-2 border-slate-100 bg-cover bg-center shadow-sm shrink-0 relative group-hover:shadow-md hover:ring-4 hover:ring-emerald-500/30 transition-all transform hover:-translate-y-1" style="background-image: url('{{ asset('storage/' . $foto) }}')">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-colors rounded-xl"></div>
                            <span class="absolute -bottom-2.5 -right-2 w-6 h-6 rounded-full bg-emerald-600 text-white text-[11px] font-bold flex items-center justify-center border-2 border-white shadow-md">{{ $idx + 1 }}</span>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="p-6 text-center text-slate-400 bg-slate-50/50 rounded-xl border border-dashed border-slate-300">
                    <div class="w-12 h-12 mx-auto bg-slate-100 text-slate-300 rounded-full flex items-center justify-center mb-3">
                        <i class="fa-regular fa-image text-2xl"></i>
                    </div>
                    <span class="text-xs font-medium">Tidak ada foto sampel fisik barang yang diunggah.</span>
                </div>
            @endif
        </div>
    </div>
@else
    <!-- Bukti Foto Barang Physical (Full Width if no invoice file) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_4px_20px_rgb(0,0,0,0.03)] p-5 mb-6 hover:shadow-md transition-shadow group">
        <div class="flex items-center justify-between gap-3 mb-4 border-b border-slate-100 pb-3">
            <div class="flex items-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                <h3 class="font-heading font-extrabold text-slate-900 text-sm">Bukti Foto Fisik Barang (Diterima)</h3>
            </div>
            @if($tglTerimaFaktur)
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80 shadow-2xs">
                    <i class="fa-regular fa-calendar-check text-[10px]"></i>
                    Diterima: {{ \Carbon\Carbon::parse($tglTerimaFaktur)->locale('id')->translatedFormat('d F Y') }}
                </span>
            @endif
        </div>
        @if(count($fotos) > 0)
            <div class="flex gap-3 overflow-x-auto py-2 px-1 pb-4 scrollbar-hide">
                @foreach($fotos as $idx => $foto)
                    <a href="{{ asset('storage/' . $foto) }}" target="_blank" class="block w-24 h-24 rounded-2xl border-2 border-slate-100 bg-cover bg-center shadow-sm shrink-0 relative group-hover:shadow-md hover:ring-4 hover:ring-emerald-500/30 transition-all transform hover:-translate-y-1" style="background-image: url('{{ asset('storage/' . $foto) }}')">
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-colors rounded-xl"></div>
                        <span class="absolute -bottom-2.5 -right-2 w-6 h-6 rounded-full bg-emerald-600 text-white text-[11px] font-bold flex items-center justify-center border-2 border-white shadow-md">{{ $idx + 1 }}</span>
                    </a>
                @endforeach
            </div>
        @else
            <div class="p-6 text-center text-slate-400 bg-slate-50/50 rounded-xl border border-dashed border-slate-300">
                <div class="w-12 h-12 mx-auto bg-slate-100 text-slate-300 rounded-full flex items-center justify-center mb-3">
                    <i class="fa-regular fa-image text-2xl"></i>
                </div>
                <span class="text-xs font-medium">Belum ada foto bukti penerimaan barang. Foto akan muncul secara otomatis setelah Anda menekan tombol <strong>Terima Barang</strong>.</span>
            </div>
        @endif
    </div>
@endif

<!-- Bottom Section: Rincian Item Faktur & Harga Riil Table Card -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-[0_4px_20px_rgb(0,0,0,0.03)] overflow-hidden mb-8">
    <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center text-sm shadow-inner">
                <i class="fa-solid fa-list-check"></i>
            </div>
            <h3 class="font-heading font-black text-slate-900 text-sm">Rincian Barang & Harga Nota</h3>
        </div>
        <span class="px-3.5 py-1.5 rounded-xl bg-white text-slate-700 border border-slate-200/80 text-[11px] font-bold shadow-2xs flex items-center gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
            Total {{ $faktur->detailItems->count() }} Item Barang
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/50 text-slate-500 border-b border-slate-100">
                    <th class="px-6 py-3.5 text-[10px] font-extrabold uppercase tracking-wider w-1">KODE BARANG</th>
                    <th class="px-6 py-3.5 text-[10px] font-extrabold uppercase tracking-wider">NAMA BARANG</th>
                    <th class="px-6 py-3.5 text-[10px] font-extrabold uppercase tracking-wider w-1 text-center">JUMLAH</th>
                    <th class="px-6 py-3.5 text-[10px] font-extrabold uppercase tracking-wider w-1 text-right">HARGA NOTA</th>
                    <th class="px-6 py-3.5 text-[10px] font-extrabold uppercase tracking-wider w-1 text-right">SUBTOTAL</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($faktur->detailItems as $item)
                    <tr class="hover:bg-emerald-50/30 transition-colors group">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-mono text-xs font-bold text-slate-600 bg-slate-100/80 px-2.5 py-1 rounded-md border border-slate-200/60">{{ $item->barang->kode_barang ?? '-' }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-800 text-sm group-hover:text-emerald-700 transition-colors">{{ $item->barang->nama_barang ?? 'Item #' . $item->barang_id }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <span class="font-heading font-extrabold text-slate-700 text-xs px-3 py-1 bg-slate-50 rounded-lg border border-slate-200/80 inline-block min-w-[70px]">
                                {{ $item->jumlah }} <span class="text-[11px] text-slate-400 ml-0.5 font-normal">{{ $item->barang->satuan ?? 'Unit' }}</span>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-xs font-bold text-slate-500 whitespace-nowrap text-right font-mono">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-sm font-black text-emerald-600 whitespace-nowrap text-right font-mono">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-slate-50/80 border-t border-slate-200/80">
                @php
                    $po = $faktur->purchaseOrder;
                @endphp
                <tr>
                    <td colspan="5" class="p-6">
                        <div class="flex flex-col sm:flex-row items-start justify-between gap-6">
                            <div class="w-full sm:max-w-md space-y-2">
                                <div class="bg-white p-3.5 rounded-xl border border-slate-200/80 shadow-2xs">
                                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 block mb-1">CATATAN PURCHASE ORDER:</span>
                                    <p class="text-xs text-slate-700 font-medium leading-relaxed">{{ $po->catatan ?? 'Tidak ada catatan tambahan.' }}</p>
                                </div>
                            </div>

                            <div class="w-full sm:w-80 bg-white p-4 rounded-xl border border-slate-200/80 shadow-2xs space-y-2 text-right">
                                <div class="flex justify-between items-center text-xs text-slate-600 font-medium">
                                    <span>Subtotal Barang:</span>
                                    <span class="font-bold text-slate-900">Rp {{ number_format($po->subtotal ?? $faktur->total_harga, 0, ',', '.') }}</span>
                                </div>

                                @if($po && $po->diskon > 0)
                                    <div class="flex justify-between items-center text-xs text-rose-600 font-medium border-t border-slate-100 pt-1.5">
                                        <span>Diskon PO:</span>
                                        <span class="font-bold">- Rp {{ number_format($po->diskon, 0, ',', '.') }}</span>
                                    </div>
                                @endif

                                @if($po && ($po->ongkir ?? 0) > 0)
                                    <div class="flex justify-between items-center text-xs text-sky-600 font-medium border-t border-slate-100 pt-1.5">
                                        <span>Ongkos Kirim:</span>
                                        <span class="font-bold">Rp {{ number_format($po->ongkir, 0, ',', '.') }}</span>
                                    </div>
                                @endif

                                @if($po && $po->kena_ppn)
                                    @php
                                        $dppVal = ($po->tipe_ppn ?? 'sesudah_diskon') === 'sebelum_diskon' ? ($po->subtotal ?? 0) : max(0, ($po->subtotal ?? 0) - ($po->diskon ?? 0));
                                    @endphp
                                    <div class="flex justify-between items-center text-xs text-slate-600 font-medium border-t border-slate-100 pt-1.5">
                                        <span>PPN ({{ number_format($po->persen_ppn ?? 11, 0) }}% - DPP Rp {{ number_format($dppVal, 0, ',', '.') }}):</span>
                                        <span class="font-bold text-slate-900">Rp {{ number_format($po->nilai_ppn, 0, ',', '.') }}</span>
                                    </div>
                                @endif

                                <div class="flex justify-between items-center border-t border-slate-200 pt-2 text-slate-900">
                                    <span class="text-xs font-extrabold uppercase tracking-wider">TOTAL FAKTUR / PO:</span>
                                    <span class="font-heading font-black text-lg text-emerald-700">Rp {{ number_format($faktur->total_harga, 0, ',', '.') }}</span>
                                </div>

                                @php
                                    $totalDibayar = $faktur->pembayaranTermins ? $faktur->pembayaranTermins->sum('jumlah_dibayar') : 0;
                                    $sisaTagihan = $faktur->sisa_pembayaran ?? max(0, $faktur->total_harga - $totalDibayar);
                                    $isLunas = $sisaTagihan <= 0.01;
                                @endphp

                                @if($faktur->tipe_pembayaran === 'termin' || $totalDibayar > 0)
                                    <div class="flex justify-between items-center text-xs text-amber-800 font-semibold border-t border-amber-200/70 pt-2 mt-2">
                                        <span class="flex items-center gap-1.5"><i class="fa-solid fa-coins text-amber-600"></i> Total Terbayar / DP:</span>
                                        <span class="font-extrabold text-amber-900">- Rp {{ number_format($totalDibayar, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="flex justify-between items-center border-t border-slate-200 pt-2 mt-2 text-slate-900">
                                        <span class="text-xs font-black uppercase tracking-wider text-indigo-900 flex items-center gap-1.5">
                                            <i class="fa-solid fa-receipt text-indigo-600"></i> SISA TAGIHAN:
                                        </span>
                                        <span class="font-heading font-black text-base {{ $isLunas ? 'text-emerald-600' : 'text-indigo-700' }}">
                                            Rp {{ number_format($sisaTagihan, 0, ',', '.') }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- Modal Penerimaan Barang -->
<div id="modalTerimaBarang" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display:none; background:rgba(15,23,42,0.6); backdrop-filter:blur(4px);">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden border border-slate-200/80 transition-all transform duration-300">
        <!-- Header: Clean Dark Slate Header -->
        <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-brand-500/20 text-brand-400 flex items-center justify-center text-sm font-bold border border-brand-500/30">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
                <div>
                    <h3 class="font-heading font-extrabold text-sm text-white leading-tight">Penerimaan Barang</h3>
                    <p class="text-[11px] text-slate-400 font-medium">Konfirmasi kedatangan fisik barang inventaris</p>
                </div>
            </div>
            <button type="button" onclick="closeModalTerima()" class="text-slate-400 hover:text-white transition-all cursor-pointer">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>
        
        <!-- Form -->
        <form id="formTerimaBarang" method="POST" enctype="multipart/form-data" class="p-5 space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Gudang Penerima <span class="text-rose-500">*</span></label>
                @if($gudangOtomatis)
                    <input type="hidden" name="gudang_id" value="{{ $gudangOtomatis->id }}">
                    <div class="w-full px-3 py-2.5 bg-emerald-50 border border-emerald-200 rounded-xl text-xs font-semibold text-emerald-800 flex items-center justify-between gap-2">
                        <span class="flex items-center gap-2 truncate">
                            <i class="fa-solid fa-warehouse text-emerald-600"></i>
                            <span class="truncate">{{ $gudangOtomatis->nama_gudang }}</span>
                        </span>
                        <span class="shrink-0 text-[9px] font-bold uppercase tracking-wider text-emerald-700 bg-emerald-100 rounded-md px-1.5 py-0.5">Auto</span>
                    </div>
                    <p class="text-[10px] text-emerald-600 mt-1 font-semibold">
                        <i class="fa-solid fa-circle-check mr-1"></i>Otomatis terisi dari wilayah {{ $faktur->wilayahPelayanan?->nama_wilayah ?? 'pelayanan' }} ({{ $faktur->wilayahPelayanan?->kota_kab_nama ?? '-' }}).
                    </p>
                @else
                    <select name="gudang_id" id="inputGudangTerima" class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:border-emerald-500 shadow-2xs" required>
                        <option value="" disabled selected>-- Pilih Gudang Penerima --</option>
                        @foreach($gudangList as $gudang)
                            <option value="{{ $gudang->id }}" {{ $faktur->gudang_id == $gudang->id ? 'selected' : '' }}>{{ $gudang->nama_gudang }}</option>
                        @endforeach
                    </select>
                    <p class="text-[10px] text-amber-600 mt-1 font-semibold">
                        <i class="fa-solid fa-triangle-exclamation mr-1"></i>Wilayah faktur ini belum punya gudang terdaftar, pilih manual.
                    </p>
                @endif
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Bukti Foto Barang Fisik <span class="text-rose-500">*</span></label>
                <div class="border-2 border-dashed border-slate-200 hover:border-emerald-400 rounded-2xl p-5 text-center bg-slate-50 relative transition-all flex flex-col items-center justify-center cursor-pointer group">
                    <div class="w-10 h-10 bg-white shadow-2xs rounded-xl mx-auto flex items-center justify-center text-emerald-600 mb-2 border border-slate-200 group-hover:scale-110 transition-transform">
                        <i class="fa-regular fa-images text-lg"></i>
                    </div>
                    <div class="font-heading font-bold text-slate-800 text-[11px] mb-0.5">Pilih Foto Barang (Bisa Beberapa Foto)</div>
                    <span class="text-[10px] text-slate-400 font-medium block">JPG, PNG, WEBP</span>
                    <input type="file" name="foto_barang[]" id="inputFotoBarangTerima" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*" multiple required>
                </div>
            </div>

            <!-- Penataan Lokasi Rak Gudang -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5 flex items-center justify-between">
                    <span>Lokasi Penataan Rak Gudang</span>
                    <span class="text-[10px] text-slate-400 font-normal">(Otomatis/Opsional Ditentukan)</span>
                </label>
                <div class="space-y-2 max-h-48 overflow-y-auto pr-1">
                    @foreach($faktur->detailItems as $item)
                        @php
                            $existingRak = \App\Models\GudangBarang::where('gudang_id', $gudangOtomatisId ?? $faktur->gudang_id)
                                ->where('barang_id', $item->barang_id)
                                ->value('lokasi_rak') ?: 'Utama';
                        @endphp
                        <div class="p-2.5 bg-slate-50/80 rounded-xl border border-slate-200/80 flex items-center justify-between gap-3 text-xs">
                            <div class="min-w-0 flex-1">
                                <span class="font-bold text-slate-800 block truncate text-[11px]">{{ $item->barang->nama_barang ?? 'Item #' . $item->barang_id }}</span>
                                <span class="text-[10px] text-slate-400 font-mono">Qty: {{ $item->jumlah }} {{ $item->barang->satuan ?? 'Unit' }}</span>
                            </div>
                            <div class="w-32 shrink-0 relative">
                                <input type="text" name="lokasi_rak[{{ $item->barang_id }}]" value="{{ $existingRak }}" class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-bold text-slate-700 focus:outline-none focus:border-emerald-500 shadow-2xs placeholder:text-slate-300" placeholder="Misal: Rak A-01">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Preview container -->
            <div id="previewFotoTerima" class="flex gap-2 overflow-x-auto py-1 hidden">
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeModalTerima()" class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 font-semibold text-xs rounded-xl transition-all cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-md shadow-brand-600/25 transition-all cursor-pointer flex items-center gap-2">
                    <i class="fa-solid fa-boxes-stacked"></i> Terima Barang
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Konfirmasi Pelunasan Pembayaran -->
<div id="modalKonfirmasiLunasi" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display:none; background:rgba(15,23,42,0.6); backdrop-filter:blur(4px);">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden border border-slate-200/80 transition-all transform duration-300">
        <!-- Header: Clean Dark Slate Header Sesuai Desain Standar Sistem -->
        <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-brand-500/20 text-brand-400 flex items-center justify-center text-sm font-bold border border-brand-500/30">
                    <i class="fa-solid fa-credit-card"></i>
                </div>
                <div>
                    <h3 class="font-heading font-extrabold text-sm text-white leading-tight">Konfirmasi Pelunasan</h3>
                    <p class="text-[11px] text-slate-400 font-medium">Verifikasi pelunasan seluruh tagihan faktur</p>
                </div>
            </div>
            <button type="button" onclick="closeModalLunasi()" class="text-slate-400 hover:text-white transition-all cursor-pointer">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>
        
        <!-- Form -->
        <form id="formLunasiFaktur" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PATCH')

            <div class="text-center space-y-3">
                <div class="w-14 h-14 rounded-2xl bg-brand-50 text-brand-600 border border-brand-100 flex items-center justify-center mx-auto text-2xl shadow-2xs">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div>
                    <h4 class="font-heading font-black text-slate-900 text-base">Lunasi Faktur <span id="modalKodeFaktur" class="font-mono text-brand-600"></span>?</h4>
                    <p class="text-xs text-slate-500 font-medium mt-1 leading-relaxed">
                        Apakah Anda yakin ingin memproses pelunasan tagihan faktur ini? Status PO akan diperbarui secara otomatis.
                    </p>
                </div>
            </div>

            <!-- Detail Box -->
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200/80 space-y-2 text-xs">
                <div class="flex justify-between items-center text-slate-600">
                    <span>Metode Pembayaran:</span>
                    <span id="modalMetodePembayaran" class="font-bold text-slate-800">Transfer Bank</span>
                </div>
                <div class="flex justify-between items-center text-slate-600 border-t border-slate-200/60 pt-2">
                    <span class="font-bold">Total Tagihan Pelunasan:</span>
                    <span id="modalTotalHarga" class="font-extrabold font-mono text-sm text-brand-600">Rp 0</span>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeModalLunasi()" class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 font-semibold text-xs rounded-xl transition-all cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-md shadow-brand-600/25 transition-all cursor-pointer flex items-center gap-2">
                    <i class="fa-solid fa-check-double"></i> Ya, Konfirmasi Lunas
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Catat Pembayaran Termin -->
<div id="modalCatatTermin" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display:none; background:rgba(15,23,42,0.55); backdrop-filter:blur(4px);">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden">

        @php
            $jTerminRencana  = $faktur->jumlah_termin ?? ($faktur->purchaseOrder->jumlah_termin ?? 1);
            $jTerminTerbayar = $faktur->pembayaranTermins->count();
            $terminKe        = $jTerminTerbayar + 1;
            $isDP            = ($jTerminTerbayar === 0);
            $nominalDpPo     = (int) ($faktur->purchaseOrder->nominal_dp ?? 0);
            $sisaTagihan     = (float) ($faktur->sisa_pembayaran ?? $faktur->total_harga);
            $sisaTermin      = max(1, $jTerminRencana - $jTerminTerbayar);
            if ($isDP && $nominalDpPo > 0) {
                $nominSaran = $nominalDpPo;
            } else {
                $nominSaran = round($sisaTagihan / $sisaTermin);
            }
            $catatanAuto = $isDP
                ? 'DP / Uang Muka (Termin 1 dari ' . $jTerminRencana . ')'
                : 'Cicilan ke-' . $terminKe . ' dari ' . $jTerminRencana;
        @endphp

        <!-- Header: Clean Dark Slate Header Sesuai Desain Standar Sistem -->
        <div class="px-6 py-4 bg-slate-900 text-white flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-brand-500/20 text-brand-400 flex items-center justify-center text-sm font-bold border border-brand-500/30">
                    <i class="fa-solid fa-credit-card"></i>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">{{ $faktur->kode_faktur }}</p>
                    <h3 class="font-heading font-extrabold text-sm text-white leading-tight">
                        {{ $isDP ? 'DP / Uang Muka' : 'Cicilan ke-' . $terminKe }}
                        <span class="text-slate-400 font-semibold text-xs ml-1">dari {{ $jTerminRencana }}</span>
                    </h3>
                </div>
            </div>
            <button type="button" onclick="closeModalTermin()" class="text-slate-400 hover:text-white transition-all cursor-pointer ml-4 shrink-0">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        <!-- Info bar: sisa tagihan -->
        <div class="px-6 py-2.5 bg-slate-50 border-b border-slate-200/80 flex items-center justify-between">
            <span class="text-[11px] font-medium text-slate-500">Sisa Tagihan</span>
            <strong class="font-mono text-brand-600 text-sm font-extrabold">Rp {{ number_format($sisaTagihan, 0, ',', '.') }}</strong>
        </div>

        <!-- Form -->
        <form id="formCatatTerminShow" action="{{ route('faktur_pemasok.catat_termin', $faktur->id) }}" method="POST" enctype="multipart/form-data" class="p-5 space-y-4">
            @csrf

            <!-- Nominal Pembayaran -->
            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                    Nominal {{ $isDP ? 'DP / Uang Muka' : 'Cicilan ke-' . $terminKe }}
                    <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm">Rp</span>
                    <input type="text" inputmode="numeric" name="jumlah_dibayar" id="inputJumlahDibayarTerminShow"
                        value="{{ number_format($nominSaran, 0, ',', '.') }}"
                        class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-900 focus:outline-none focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/10 shadow-2xs input-rupiah"
                        placeholder="0" required>
                </div>
                @if($isDP && $nominalDpPo > 0)
                    <p class="text-[10px] text-amber-600 mt-1 font-semibold"><i class="fa-solid fa-star me-1"></i> DP disepakati di PO: Rp {{ number_format($nominalDpPo, 0, ',', '.') }}</p>
                @else
                    <p class="text-[10px] text-indigo-500 mt-1 font-medium">≈ Rp {{ number_format($nominSaran, 0, ',', '.') }} per termin ({{ $jTerminRencana }}× cicilan)</p>
                @endif
            </div>

            <!-- Keterangan / Label -->
            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1.5">Keterangan Pembayaran</label>
                <input type="text" name="catatan" id="inputCatatanTerminShow"
                    value="{{ $catatanAuto }}"
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:outline-none focus:bg-white focus:border-indigo-500 shadow-2xs">
            </div>

            <!-- Tanggal & Bukti -->
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1.5">Tanggal Bayar <span class="text-rose-500">*</span></label>
                    <input type="date" name="tanggal_pembayaran" id="inputTanggalPembayaranTerminShow"
                        value="{{ date('Y-m-d') }}"
                        class="w-full px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:bg-white focus:border-indigo-500 shadow-2xs"
                        required>
                </div>
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1.5">Bukti Transfer <span class="text-slate-400 font-normal">(Opsional)</span></label>
                    <input type="file" name="bukti_pembayaran"
                        class="w-full px-2 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 file:mr-2 file:py-0.5 file:px-2 file:rounded-md file:border-0 file:text-[11px] file:font-bold file:bg-indigo-100 file:text-indigo-700 hover:file:bg-indigo-200 focus:outline-none shadow-2xs cursor-pointer"
                        accept=".pdf,.png,.jpg,.jpeg">
                </div>
            </div>

            <!-- Footer Buttons -->
            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeModalTermin()"
                    class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 font-semibold text-xs rounded-xl transition-all cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                    class="px-5 py-2.5 bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-md shadow-brand-600/25 transition-all cursor-pointer flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
const urlCatatTerminShow = "{{ route('faktur_pemasok.catat_termin', $faktur->id) }}";
const urlLunasiShow = "{{ route('faktur_pemasok.lunasi', $faktur->id) }}";

function openModalTermin() {
    document.getElementById('modalCatatTermin').style.display = 'flex';
}

function closeModalTermin() {
    document.getElementById('modalCatatTermin').style.display = 'none';
}

function openModalLunasi(actionUrl, kodeFaktur, totalHargaFormatted, metodePembayaran) {
    document.getElementById('formLunasiFaktur').setAttribute('action', actionUrl);
    document.getElementById('modalKodeFaktur').innerText = kodeFaktur;
    document.getElementById('modalTotalHarga').innerText = totalHargaFormatted;
    if (metodePembayaran) {
        document.getElementById('modalMetodePembayaran').innerText = metodePembayaran;
    }
    document.getElementById('modalKonfirmasiLunasi').style.display = 'flex';
}

function closeModalLunasi() {
    document.getElementById('modalKonfirmasiLunasi').style.display = 'none';
}

function openModalTerima(actionUrl) {
    document.getElementById('formTerimaBarang').setAttribute('action', actionUrl);
    document.getElementById('modalTerimaBarang').style.display = 'flex';
}

function closeModalTerima() {
    document.getElementById('modalTerimaBarang').style.display = 'none';
}

document.getElementById('inputFotoBarangTerima').addEventListener('change', function(e) {
    let files = e.target.files;
    let previewContainer = document.getElementById('previewFotoTerima');
    previewContainer.innerHTML = '';
    if (files && files.length > 0) {
        previewContainer.classList.remove('hidden');
        Array.from(files).forEach((file, index) => {
            if (file.type.startsWith('image/')) {
                let reader = new FileReader();
                reader.onload = function(evt) {
                    let imgDiv = document.createElement('div');
                    imgDiv.className = "w-10 h-10 rounded-lg border border-slate-200 bg-cover bg-center shrink-0 relative";
                    imgDiv.style.backgroundImage = `url('${evt.target.result}')`;
                    imgDiv.title = file.name;
                    imgDiv.innerHTML = `<span class="absolute -top-1 -right-1 w-3.5 h-3.5 rounded-full bg-emerald-600 text-white text-[8px] font-bold flex items-center justify-center border border-white shadow-2xs">${index + 1}</span>`;
                    previewContainer.appendChild(imgDiv);
                };
                reader.readAsDataURL(file);
            }
        });
    } else {
        previewContainer.classList.add('hidden');
    }
});
</script>
@endsection
