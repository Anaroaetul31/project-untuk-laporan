@extends('layouts.app')

@section('title', 'Supplier Invoice - Stoknesia')

@section('content')
<!-- Page Header Component -->
<x-page-header 
    title="Supplier Invoice" 
    subtitle="Daftar nota tagihan toko, bukti terima barang, dan status pembayaran.">
    <x-slot:actions>
        <a href="{{ route('faktur_pemasok.create') }}" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs rounded-xl flex items-center gap-2 shadow-sm transition-all cursor-pointer">
            <i class="fa-solid fa-plus text-xs"></i> Tambah Supplier Invoice
        </a>
    </x-slot:actions>
</x-page-header>



<!-- Clean Balanced Metric Summary Bar (100% Simple Everyday Indonesian & Perfectly Aligned) -->
@php
    $fakturList = $fakturList ?? $fakturPemasok ?? [];
    $totalFakturCount = $totalFakturCount ?? ((is_object($fakturList) && method_exists($fakturList, 'total')) ? $fakturList->total() : count($fakturList ?? []));
    $menungguCount = $belumDibayarCount ?? collect($fakturList ?? [])->where('status_pembayaran', 'menunggu')->count();
    $lunasCount = $fakturLunasCount ?? collect($fakturList ?? [])->where('status_pembayaran', 'lunas')->count();
    $totalNominalFaktur = $totalTagihanNilai ?? collect($fakturList ?? [])->sum('total_harga');
@endphp

<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-100">
        
        <!-- Segment 1: Total Faktur -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <div class="min-w-0 flex-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1" title="Total Faktur">TOTAL FAKTUR</span>
                <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ $totalFakturCount }} <span class="text-xs font-semibold text-slate-500">Faktur</span>
                </p>
                <span class="text-[11px] text-emerald-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span> Tagihan Terdaftar
                </span>
            </div>
        </div>

        <!-- Segment 2: Belum Dibayar -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 border border-amber-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
            <div class="min-w-0 flex-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1" title="Belum Dibayar">BELUM DIBAYAR</span>
                <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ $menungguCount }} <span class="text-xs font-semibold text-slate-500">Faktur</span>
                </p>
                <span class="text-[11px] text-amber-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0"></span> Belum Lunas
                </span>
            </div>
        </div>

        <!-- Segment 3: Faktur Lunas -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-700 border border-sky-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div class="min-w-0 flex-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1" title="Faktur Lunas">FAKTUR LUNAS</span>
                <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    {{ $lunasCount }} <span class="text-xs font-semibold text-slate-500">Faktur</span>
                </p>
                <span class="text-[11px] text-sky-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-500 shrink-0"></span> Sudah Lunas
                </span>
            </div>
        </div>

        <!-- Segment 4: Total Tagihan -->
        <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                <i class="fa-solid fa-money-bill-wave"></i>
            </div>
            <div class="min-w-0 flex-1">
                <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1" title="Total Tagihan">TOTAL TAGIHAN</span>
                <p class="font-heading font-extrabold text-base sm:text-lg lg:text-xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                    Rp {{ number_format($totalNominalFaktur, 0, ',', '.') }}
                </p>
                <span class="text-[11px] text-indigo-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 shrink-0"></span> Total Uang Tagihan
                </span>
            </div>
        </div>

    </div>
</div>
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-card overflow-hidden mb-8">
    <x-table :headers="['KODE FAKTUR', 'NO. INVOICE TOKO', 'REF PURCHASE ORDER', 'TOTAL HARGA (RP)', 'STATUS PEMBAYARAN', 'STATUS BARANG', 'AKSI']">
        <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
            @forelse($fakturList as $f)
                <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="px-5 py-4 font-mono font-extrabold text-emerald-700">
                        {{ $f->kode_faktur }}
                    </td>
                    <td class="px-5 py-4">
                        <div class="font-bold text-slate-900">{{ $f->nomor_faktur_toko ?? '-' }}</div>
                        <div class="text-[11px] text-slate-400 font-medium mt-0.5">
                            {{ $f->tanggal_faktur ? \Carbon\Carbon::parse($f->tanggal_faktur)->locale('id')->translatedFormat('d F Y') : '-' }}
                        </div>
                    </td>
                    <td class="px-5 py-4">
                        @if($f->purchaseOrder)
                            <a href="{{ route('purchase_order.show', $f->purchase_order_id) }}" class="inline-flex items-center gap-1.5 font-bold text-emerald-700 hover:text-emerald-900 hover:underline">
                                <i class="fa-solid fa-file-invoice text-xs"></i>
                                {{ $f->purchaseOrder->kode_po }}
                            </a>
                        @else
                            <span class="text-slate-400">-</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 font-mono font-extrabold text-slate-900">
                        Rp {{ number_format($f->total_harga, 0, ',', '.') }}
                    </td>
                    <td class="px-5 py-4">
                        @if($f->status_pembayaran === 'lunas')
                            <x-badge-status status="lunas" />
                        @else
                            <x-badge-status status="menunggu_pembayaran" />
                        @endif
                        <span class="block mt-1 text-[10px] font-extrabold font-mono {{ $f->tipe_pembayaran === 'termin' ? 'text-indigo-600' : 'text-slate-400' }}">
                            {{ strtoupper($f->tipe_pembayaran ?? 'lunas') }}
                            @if($f->tipe_pembayaran === 'termin' && ($f->sisa_pembayaran ?? 0) > 0)
                                (Sisa: Rp {{ number_format($f->sisa_pembayaran, 0, ',', '.') }})
                            @endif
                        </span>
                        @if($f->tipe_pembayaran === 'termin' && $f->status_pembayaran !== 'lunas')
                            @php
                                $sudahBayarCount = $f->pembayaranTermins ? $f->pembayaranTermins->count() : 0;
                                $nextTerminKe = $sudahBayarCount + 1;
                                
                                // Gunakan jadwal jatuh tempo yang ditetapkan saat PO
                                $jadwalTerminPO = $f->purchaseOrder->jadwal_jatuh_tempo_termin ?? [];
                                $tglJatuhTempoTerdekat = null;
                                
                                if (!empty($jadwalTerminPO) && isset($jadwalTerminPO[$nextTerminKe - 1]) && $jadwalTerminPO[$nextTerminKe - 1]) {
                                    $tglJatuhTempoTerdekat = \Carbon\Carbon::parse($jadwalTerminPO[$nextTerminKe - 1]);
                                } else {
                                    // Fallback: estimasi +30 hari per termin
                                    $baseDateObj = $f->tanggal_faktur ? \Carbon\Carbon::parse($f->tanggal_faktur) : ($f->purchaseOrder && $f->purchaseOrder->tanggal_po ? \Carbon\Carbon::parse($f->purchaseOrder->tanggal_po) : \Carbon\Carbon::parse($f->created_at));
                                    $tglJatuhTempoTerdekat = $baseDateObj->copy()->addDays(($nextTerminKe - 1) * 30);
                                }
                                
                                $isOverdue = $tglJatuhTempoTerdekat && $tglJatuhTempoTerdekat->isPast();
                            @endphp
                            @if($tglJatuhTempoTerdekat)
                            <div class="mt-1.5 flex items-center gap-1.5 text-[10px] font-extrabold {{ $isOverdue ? 'text-red-700 bg-red-50 border-red-200/80' : 'text-amber-700 bg-amber-50 border-amber-200/80' }} px-2 py-0.5 rounded-lg border shadow-2xs whitespace-nowrap">
                                <i class="fa-regular fa-clock {{ $isOverdue ? 'text-red-600' : 'text-amber-600' }} text-[10px]"></i>
                                <span>Jatuh Tempo: <strong class="font-mono {{ $isOverdue ? 'text-red-900' : 'text-amber-900' }}">{{ $tglJatuhTempoTerdekat->locale('id')->translatedFormat('d M Y') }}</strong>{{ $isOverdue ? ' ⚠ Terlambat' : '' }}</span>
                            </div>
                            @endif
                        @endif

                    </td>
                    <td class="px-5 py-4">
                        @if($f->status_penerimaan === 'diterima')
                            <x-badge-status status="selesai" />
                            @php
                                $trxMasuk = $f->transaksiGudang ? $f->transaksiGudang->where('jenis_transaksi', 'MASUK')->first() : null;
                                $tglTerima = $f->tanggal_terima ?? ($trxMasuk ? $trxMasuk->tanggal_transaksi : $f->updated_at);
                            @endphp
                            @if($tglTerima)
                                <span class="block text-[10px] text-teal-700 font-bold mt-1 whitespace-nowrap">
                                    <i class="fa-regular fa-calendar-check text-[10px] me-0.5"></i> {{ \Carbon\Carbon::parse($tglTerima)->locale('id')->translatedFormat('d M Y') }}
                                </span>
                            @endif
                        @else
                            <x-badge-status status="menunggu_barang_diterima" />
                        @endif
                    </td>
                    <td class="px-5 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-1.5">
                            <!-- Detail -->
                            <a href="{{ route('faktur_pemasok.show', $f->id) }}" class="inline-flex items-center gap-1.5 h-8 px-2.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200/80 text-[11px] font-bold transition-all shadow-2xs whitespace-nowrap cursor-pointer" title="Lihat Detail Supplier Invoice">
                                <i class="fa-solid fa-eye text-xs"></i>
                                <span>Detail</span>
                            </a>

                            <!-- Print -->
                            <a href="{{ route('faktur_pemasok.export_pdf', $f->id) }}" target="_blank" class="inline-flex items-center gap-1.5 h-8 px-2.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200/80 text-[11px] font-bold transition-all shadow-2xs whitespace-nowrap cursor-pointer" title="Cetak / Print Supplier Invoice">
                                <i class="fa-solid fa-file-pdf text-xs"></i>
                                <span>Print</span>
                            </a>

                            <!-- Lunasi / Bayar Termin Pembayaran -->
                            @if($f->status_pembayaran !== 'lunas')
                                @php
                                    $metodeFormat = [
                                        'cash' => 'Cash / Tunai',
                                        'transfer' => 'Transfer Bank',
                                        'ewallet' => 'E-Wallet / QRIS',
                                    ];
                                    $metodeText = $metodeFormat[$f->metode_pembayaran] ?? strtoupper($f->metode_pembayaran ?? 'Transfer Bank');
                                    $nominalPelunasan = $f->sisa_pembayaran ?? $f->total_harga;
                                @endphp

                                @if($f->tipe_pembayaran === 'termin')
                                    @php
                                        $terminKe = $f->pembayaranTermins ? $f->pembayaranTermins->count() + 1 : 1;
                                        $jTerminRencana = $f->jumlah_termin ?? ($f->purchaseOrder->jumlah_termin ?? 1);
                                        $catatanAuto = ($terminKe == 1) ? 'DP / Uang Muka (Termin 1 dari ' . $jTerminRencana . ')' : 'Cicilan ke-' . $terminKe . ' dari ' . $jTerminRencana;
                                        $terminKeInfo = ($terminKe == 1) ? 'DP / Uang Muka' : 'Cicilan ke-' . $terminKe;
                                        
                                        $isDP = ($terminKe == 1);
                                        $nominalDpPo = (int) ($f->purchaseOrder->nominal_dp ?? 0);
                                        $sisaTermin = max(1, $jTerminRencana - ($terminKe - 1));
                                        if ($isDP && $nominalDpPo > 0) {
                                            $nominSaran = $nominalDpPo;
                                        } else {
                                            $nominSaran = round(($f->sisa_pembayaran ?? $f->total_harga) / $sisaTermin);
                                        }
                                    @endphp
                                    <button type="button" onclick="openModalTermin('{{ route('faktur_pemasok.catat_termin', $f->id) }}', '{{ $f->kode_faktur }}', '{{ number_format($nominalPelunasan, 0, ',', '.') }}', '{{ number_format($nominSaran, 0, ',', '.') }}', '{{ $terminKeInfo }}', '{{ $catatanAuto }}', '{{ $jTerminRencana }}')" class="inline-flex items-center gap-1.5 h-8 px-2.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200/80 text-[11px] font-bold transition-all shadow-2xs cursor-pointer whitespace-nowrap" title="Bayar Termin">
                                        <i class="fa-solid fa-credit-card text-xs"></i>
                                        <span>Bayar Termin</span>
                                    </button>
                                @else
                                    <button type="button" onclick="openModalLunasi('{{ route('faktur_pemasok.lunasi', $f->id) }}', '{{ $f->kode_faktur }}', 'Rp {{ number_format($nominalPelunasan, 0, ',', '.') }}', '{{ $metodeText }}')" class="inline-flex items-center gap-1.5 h-8 px-2.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200/80 text-[11px] font-bold transition-all shadow-2xs cursor-pointer whitespace-nowrap" title="Lunasi Pembayaran Faktur">
                                        <i class="fa-solid fa-credit-card text-xs"></i>
                                        <span>Lunasi</span>
                                    </button>
                                @endif
                            @endif

                            <!-- Terima Barang -->
                            @php
                                $showTerimaBarang = true;
                                if ($f->tipe_pembayaran === 'cbd' && $f->status_pembayaran !== 'lunas') {
                                    $showTerimaBarang = false;
                                }
                            @endphp
                            @if($f->status_penerimaan !== 'diterima' && $showTerimaBarang)
                                <button type="button" onclick="openModalTerima('{{ route('faktur_pemasok.terima_barang', $f->id) }}')" class="inline-flex items-center gap-1.5 h-8 px-2.5 rounded-lg bg-teal-50 hover:bg-teal-100 text-teal-700 border border-teal-200/80 text-[11px] font-bold transition-all shadow-2xs cursor-pointer whitespace-nowrap" title="Terima Barang ke Gudang (Upload Foto)">
                                    <i class="fa-solid fa-boxes-stacked text-xs"></i>
                                    <span>Terima Barang</span>
                                </button>
                            @endif

                            <!-- Hapus -->
                            <form action="{{ route('faktur_pemasok.destroy', $f->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus faktur ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-1.5 h-8 px-2.5 rounded-lg bg-slate-100/90 hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200/80 hover:border-rose-200 text-[11px] font-bold transition-all shadow-2xs whitespace-nowrap cursor-pointer" title="Hapus Supplier Invoice">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-5 py-12 text-center">
                        <div class="max-w-xs mx-auto text-center space-y-3">
                            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center mx-auto text-xl">
                                <i class="fa-solid fa-receipt"></i>
                            </div>
                            <div>
                                <h4 class="font-heading font-extrabold text-slate-900 text-sm">Belum Ada Supplier Invoice</h4>
                                <p class="text-xs text-slate-500 mt-1">Belum ada Supplier Invoice terdaftar. Klik tombol 'Tambah Supplier Invoice' untuk membuat rekonsiliasi invoice.</p>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </x-table>
</div>

<!-- Modal Penerimaan Barang -->
<div id="modalTerimaBarang" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display:none; background:rgba(15,23,42,0.55); backdrop-filter:blur(4px);">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-card overflow-hidden transition-all transform duration-300">
        <!-- Header -->
        <div class="px-5 py-4 bg-gradient-to-r from-emerald-600 to-teal-600 text-white flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-boxes-stacked text-base"></i>
                <h3 class="font-heading font-extrabold text-sm uppercase tracking-wider">Penerimaan Barang</h3>
            </div>
            <button type="button" onclick="closeModalTerima()" class="text-white/80 hover:text-white transition-all cursor-pointer">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
        
        <!-- Form -->
        <form id="formTerimaBarang" method="POST" enctype="multipart/form-data" class="p-5 space-y-4">
            @csrf
            @method('PATCH')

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

            <!-- Preview container -->
            <div id="previewFotoTerima" class="flex gap-2 overflow-x-auto py-1 hidden">
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeModalTerima()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-[11px] uppercase tracking-wider rounded-xl transition-all cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] uppercase tracking-wider rounded-xl shadow-md transition-all cursor-pointer">
                    Terima Barang
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Konfirmasi Pelunasan Pembayaran -->
<div id="modalKonfirmasiLunasi" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display:none; background:rgba(15,23,42,0.55); backdrop-filter:blur(4px);">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-card overflow-hidden transition-all transform duration-300">
        <!-- Header -->
        <div class="px-5 py-4 bg-gradient-to-r from-emerald-600 to-teal-600 text-white flex items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fa-solid fa-credit-card text-base"></i>
                <h3 class="font-heading font-extrabold text-sm uppercase tracking-wider">Konfirmasi Pelunasan</h3>
            </div>
            <button type="button" onclick="closeModalLunasi()" class="text-white/80 hover:text-white transition-all cursor-pointer">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
        
        <!-- Form -->
        <form id="formLunasiFaktur" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PATCH')

            <div class="text-center space-y-3">
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center mx-auto text-2xl shadow-2xs">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <div>
                    <h4 class="font-heading font-black text-slate-900 text-base">Lunasi Faktur <span id="modalKodeFaktur" class="font-mono text-emerald-700"></span>?</h4>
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
                    <span id="modalTotalHarga" class="font-extrabold font-mono text-sm text-emerald-700">Rp 0</span>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeModalLunasi()" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition-all cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-md transition-all cursor-pointer">
                    <i class="fa-solid fa-check-double me-1.5"></i> Ya, Konfirmasi Lunas
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Catat Pembayaran Termin -->
<div id="modalCatatTermin" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display:none; background:rgba(15,23,42,0.55); backdrop-filter:blur(4px);">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden">
        <!-- Header -->
        <div class="px-5 py-4 bg-gradient-to-r from-indigo-600 to-teal-600 text-white flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold text-indigo-200 uppercase tracking-widest mb-0.5" id="modalTerminKodeFakturHeader">INV-XXXX</p>
                <h3 class="font-heading font-extrabold text-base leading-tight">
                    <span id="modalTerminKeInfo">Cicilan ke-X</span>
                    <span class="text-indigo-200 font-medium text-sm" id="modalTerminRencanaInfo">dari Y</span>
                </h3>
            </div>
            <button type="button" onclick="closeModalTermin()" class="text-white/70 hover:text-white transition-all cursor-pointer ml-4 shrink-0">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>

        <!-- Info bar: sisa tagihan -->
        <div class="px-5 py-2.5 bg-indigo-50 border-b border-indigo-100 flex items-center justify-between">
            <span class="text-[11px] font-medium text-slate-500">Sisa Tagihan</span>
            <strong id="modalTerminSisaTagihan" class="font-mono text-indigo-700 text-sm font-extrabold">Rp 0</strong>
        </div>

        <!-- Form -->
        <form id="formCatatTermin" method="POST" enctype="multipart/form-data" class="p-5 space-y-4">
            @csrf
            <input type="hidden" name="_method" id="methodTerminModal" value="POST">

            <!-- Nominal Pembayaran -->
            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1.5">
                    Nominal Pembayaran <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm">Rp</span>
                    <input type="text" inputmode="numeric" name="jumlah_dibayar" id="inputJumlahDibayarTermin"
                        class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-900 focus:outline-none focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/10 shadow-2xs input-rupiah"
                        placeholder="0" required>
                </div>
            </div>

            <!-- Keterangan / Label -->
            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1.5">Keterangan Pembayaran</label>
                <input type="text" name="catatan" id="inputCatatanTermin"
                    class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:outline-none focus:bg-white focus:border-indigo-500 shadow-2xs">
            </div>

            <!-- Tanggal & Bukti -->
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-extrabold text-slate-700 mb-1.5">Tanggal Bayar <span class="text-rose-500">*</span></label>
                    <input type="date" name="tanggal_pembayaran" id="inputTanggalPembayaranTermin"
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
            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeModalTermin()"
                    class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs rounded-xl transition-all cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                    class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-md transition-all cursor-pointer flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
let currentActionCatatTermin = '';
let currentActionLunasi = '';

function openModalTermin(actionUrlCatat, kodeFaktur, sisaFormatted, nominSaranFormatted, terminKeInfo, catatanAuto, jTerminRencana) {
    document.getElementById('formCatatTermin').setAttribute('action', actionUrlCatat);
    
    document.getElementById('modalTerminKodeFakturHeader').innerText = kodeFaktur;
    document.getElementById('modalTerminSisaTagihan').innerText = 'Rp ' + sisaFormatted;
    
    document.getElementById('modalTerminKeInfo').innerText = terminKeInfo;
    document.getElementById('modalTerminRencanaInfo').innerText = 'dari ' + jTerminRencana;
    
    document.getElementById('inputJumlahDibayarTermin').value = nominSaranFormatted;
    
    document.getElementById('inputCatatanTermin').value = catatanAuto;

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

