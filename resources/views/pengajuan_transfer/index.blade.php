@extends('layouts.app')

@section('title', 'Transfer Antar Gudang - Stoknesia')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <x-page-header 
        title="Transfer Antar Gudang" 
        subtitle="Surat pengajuan transfer & pemenuhan stok bertingkat antar-gudang.">
        <x-slot:actions>
            <a href="{{ route('pengajuan_transfer.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-700 hover:from-emerald-500 hover:to-teal-500 text-white font-bold text-xs uppercase tracking-wider rounded-xl shadow-lg shadow-emerald-600/25 transition-all transform hover:-translate-y-0.5 flex items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-plus text-xs"></i> Buat Surat Pengajuan
            </a>
        </x-slot:actions>
    </x-page-header>

    <!-- Clean Balanced Metric Summary Bar (Identik dengan Menu-Menu Lain) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-100">
            
            <!-- Segment 1: Total Pengajuan -->
            <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-slate-50 text-slate-700 border border-slate-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                    <i class="fa-solid fa-file-invoice"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <span class="text-[10px] sm:text-[11px] font-bold text-slate-500 uppercase tracking-tight block leading-tight mb-1" title="Total Pengajuan">TOTAL PENGAJUAN</span>
                    <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                        {{ $totalPengajuan }} <span class="text-xs font-semibold text-slate-500">Surat</span>
                    </p>
                    <span class="text-[11px] text-slate-600 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400 shrink-0"></span> Semua Surat Pengajuan
                    </span>
                </div>
            </div>

            <!-- Segment 2: Menunggu Respon -->
            <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 border border-amber-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <span class="text-[10px] sm:text-[11px] font-bold text-amber-800 uppercase tracking-tight block leading-tight mb-1" title="Menunggu / Dialihkan">MENUNGGU / DIALIHKAN</span>
                    <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                        {{ $menungguCount }} <span class="text-xs font-semibold text-slate-500">Surat</span>
                    </p>
                    <span class="text-[11px] text-amber-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0"></span> Perlu Verifikasi Stok
                    </span>
                </div>
            </div>

            <!-- Segment 3: Dikirim / Selesai -->
            <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                    <i class="fa-solid fa-truck-ramp-box"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <span class="text-[10px] sm:text-[11px] font-bold text-emerald-800 uppercase tracking-tight block leading-tight mb-1" title="Dikirim / Selesai">DIKIRIM / SELESAI</span>
                    <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                        {{ $dikirimCount }} <span class="text-xs font-semibold text-slate-500">Mutasi</span>
                    </p>
                    <span class="text-[11px] text-emerald-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span> Mutasi Gudang Tercatat
                    </span>
                </div>
            </div>

            <!-- Segment 4: Eskalasi ke PO -->
            <div class="p-4 sm:p-5 flex items-center gap-3 bg-slate-50/30 hover:bg-slate-50/70 transition-colors">
                <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-700 border border-sky-200/80 flex items-center justify-center text-sm font-bold shrink-0">
                    <i class="fa-solid fa-cart-shopping"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <span class="text-[10px] sm:text-[11px] font-bold text-sky-800 uppercase tracking-tight block leading-tight mb-1" title="Eskalasi ke PO">ESKALASI KE PO</span>
                    <p class="font-heading font-extrabold text-lg sm:text-xl lg:text-2xl text-slate-900 tracking-tight whitespace-nowrap leading-tight my-0.5">
                        {{ $eskalasiPoCount }} <span class="text-xs font-semibold text-slate-500">Pesanan</span>
                    </p>
                    <span class="text-[11px] text-sky-700 font-semibold flex items-center gap-1.5 whitespace-nowrap truncate mt-0.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-sky-500 shrink-0"></span> Stok Internal Kosong
                    </span>
                </div>
            </div>

        </div>
    </div>

    <!-- Filter and Search Component (Standar Aplikasi) -->
    <x-search-filter 
        action="{{ route('pengajuan_transfer.index') }}"
        searchId="searchTransferInput"
        filterId="filterTransferStatusSelect"
        placeholder="Cari nomor surat pengajuan, barang, gudang, atau catatan..."
        filterLabel="Filter Status"
        allLabel="Semua Status"
        :options="[
            'MENUNGGU' => 'Menunggu Gudang Utama',
            'DIALIHKAN' => 'Dialihkan ke Cabang',
            'DISETUJUI' => 'Disetujui',
            'DIKIRIM' => 'Dikirim',
            'SELESAI' => 'Selesai',
            'ESKALASI_PO' => 'Eskalasi ke PO',
            'DITOLAK' => 'Ditolak'
        ]"
    />

    <!-- Master Table Card Clean & Simple -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm mb-8 relative z-10 overflow-hidden">
        <!-- Header Tabel -->
        <div class="px-5 py-3.5 border-b border-slate-100 bg-slate-50/50 rounded-t-2xl flex items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                <h3 class="font-heading font-bold text-slate-900 text-sm">Daftar Surat Pengajuan Transfer</h3>
            </div>
            <div class="text-xs text-slate-500 font-medium">Total: <span class="font-bold text-slate-800">{{ $totalPengajuan }}</span> Pengajuan</div>
        </div>

        <div class="w-full overflow-x-auto pb-2">
            <table id="tabelPengajuanTransfer" class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/90 border-b border-slate-200/80">
                        <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">NO. SURAT</th>
                        <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">TANGGAL</th>
                        <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">GUDANG PEMOHON</th>
                        <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">GUDANG PENYEDIA</th>
                        <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 text-center whitespace-nowrap">TOTAL ITEM</th>
                        <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 whitespace-nowrap">STATUS</th>
                        <th class="px-5 py-3 text-[11px] font-heading font-extrabold uppercase tracking-widest text-slate-500 text-center whitespace-nowrap w-24">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                    @forelse($transfers as $tr)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-5 py-4 font-mono font-bold text-slate-800">
                                <a href="{{ route('pengajuan_transfer.show', $tr->id) }}" class="text-emerald-700 hover:text-emerald-800 hover:underline">
                                    {{ $tr->kode_pengajuan }}
                                </a>
                                @if($tr->keterangan)
                                    <p class="text-[11px] text-slate-400 font-sans font-normal truncate max-w-xs mt-0.5">
                                        {{ $tr->keterangan }}
                                    </p>
                                @endif
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-slate-600 font-medium">
                                {{ \Carbon\Carbon::parse($tr->tanggal_pengajuan)->format('d M Y') }}
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-bold text-slate-800">{{ $tr->gudangPemohon->nama_gudang ?? '-' }}</div>
                                <span class="text-[10px] font-mono text-slate-400">{{ $tr->gudangPemohon->kode_gudang ?? '' }}</span>
                            </td>
                            <td class="px-5 py-4">
                                @if($tr->gudangPenyedia)
                                    <div class="font-bold text-slate-800">{{ $tr->gudangPenyedia->nama_gudang }}</div>
                                    <span class="text-[10px] font-mono text-slate-400">{{ $tr->gudangPenyedia->kode_gudang }}</span>
                                @else
                                    <span class="text-slate-400 italic">Belum ditentukan</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                                    {{ $tr->details->count() }} Item ({{ $tr->details->sum('qty_diminta') }} Pcs)
                                </span>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if($tr->status === 'MENUNGGU')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-amber-50 text-amber-600 border border-amber-200">
                                        <i class="fa-solid fa-clock opacity-70"></i> Menunggu Gudang Utama
                                    </span>
                                @elseif($tr->status === 'DIALIHKAN')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-purple-50 text-purple-600 border border-purple-200">
                                        <i class="fa-solid fa-arrows-split-up-and-left opacity-70"></i> Dialihkan ke Cabang
                                    </span>
                                @elseif($tr->status === 'DISETUJUI')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-teal-50 text-teal-600 border border-teal-200">
                                        <i class="fa-solid fa-thumbs-up opacity-70"></i> Disetujui
                                    </span>
                                @elseif($tr->status === 'DIKIRIM' || $tr->status === 'SELESAI')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">
                                        <i class="fa-solid fa-check-circle opacity-70"></i> {{ $tr->status === 'SELESAI' ? 'Selesai' : 'Dikirim' }}
                                    </span>
                                @elseif($tr->status === 'ESKALASI_PO')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-blue-50 text-blue-600 border border-blue-200">
                                        <i class="fa-solid fa-cart-arrow-down opacity-70"></i> Eskalasi ke PO
                                    </span>
                                @elseif($tr->status === 'DITOLAK')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-rose-50 text-rose-600 border border-rose-200">
                                        <i class="fa-solid fa-xmark-circle opacity-70"></i> Ditolak
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-center whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('pengajuan_transfer.show', $tr->id) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-100 hover:text-emerald-700 transition-colors tooltip-trigger" data-tooltip="Lihat Detail & Analisis Stok">
                                        <i class="fa-solid fa-eye text-sm"></i>
                                    </a>
                                    <a href="{{ route('pengajuan_transfer.cetak', $tr->id) }}" target="_blank" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 hover:text-rose-700 transition-colors tooltip-trigger" data-tooltip="Unduh / Cetak Surat PDF">
                                        <i class="fa-solid fa-file-pdf text-sm"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                                <div class="w-16 h-16 mx-auto mb-3 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400 text-2xl">
                                    <i class="fa-solid fa-file-circle-question"></i>
                                </div>
                                <p class="font-bold text-slate-700">Belum ada Surat Pengajuan Transfer</p>
                                <p class="text-xs text-slate-400 mt-1">Klik tombol "Buat Surat Pengajuan" untuk membuat permintaan transfer barang antar-gudang.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transfers->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                {{ $transfers->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
