@extends('layouts.app')

@section('title', 'Detail Surat Pengajuan Transfer - Stoknesia')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <x-page-header title="Detail Pengajuan Transfer" subtitle="{{ $pengajuan->kode_pengajuan }}">
        <x-slot:actions>
            <div class="flex items-center gap-2">
                <a href="{{ route('pengajuan_transfer.cetak', $pengajuan->id) }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-semibold transition-colors shadow-xs">
                    <i class="fa-solid fa-file-pdf"></i>
                    Unduh / Cetak PDF
                </a>
                <a href="{{ route('pengajuan_transfer.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white text-slate-700 border border-slate-200 rounded-xl text-xs font-semibold hover:bg-slate-50 transition-colors shadow-xs">
                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali
                </a>
            </div>
        </x-slot>
    </x-page-header>

    <!-- Master Document Sheet -->
    <div class="w-full max-w-6xl mx-auto bg-white rounded-2xl border border-slate-200/90 shadow-xl overflow-hidden mb-12">
        <!-- Top Brand Bar -->
        <div class="px-8 py-6 bg-slate-900 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-brand-600 to-indigo-600 text-white flex items-center justify-center font-bold shadow-md shrink-0">
                    <i class="fa-solid fa-file-invoice text-lg"></i>
                </div>
                <div>
                    <h2 class="font-heading font-extrabold text-lg text-white tracking-tight leading-none">SURAT PENGAJUAN TRANSFER ANTAR-GUDANG</h2>
                    <span class="text-[11px] text-brand-400 font-semibold tracking-wider block mt-1 uppercase">Sistem Distribusi Stok & Eskalasi Pengadaan Bertingkat</span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="bg-slate-800/90 border border-slate-700/80 rounded-xl px-4 py-2.5 flex items-center gap-3 text-right">
                    <div>
                        <div class="text-[9px] font-extrabold text-slate-400 uppercase tracking-widest leading-none">NO. SURAT</div>
                        <div class="font-mono text-sm font-black text-brand-400 mt-0.5">{{ $pengajuan->kode_pengajuan }}</div>
                    </div>
                    <div class="w-8 h-8 rounded-lg bg-brand-500/10 text-brand-400 flex items-center justify-center font-mono font-bold text-xs">
                        <i class="fa-solid fa-hashtag"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-8 space-y-8">
            <!-- Section 1: Informasi Dokumen & Status -->
            <div class="bg-slate-50/70 rounded-2xl p-5 border border-slate-200/80 shadow-2xs">
                <div class="flex items-center gap-2.5 mb-4 pb-2.5 border-b border-slate-200/60">
                    <div class="w-7 h-7 rounded-lg bg-brand-100 text-brand-700 flex items-center justify-center text-xs font-bold shrink-0">
                        <i class="fa-solid fa-circle-info"></i>
                    </div>
                    <div>
                        <h4 class="font-heading font-extrabold text-slate-900 text-xs uppercase tracking-wider">INFORMASI PENGAJUAN</h4>
                        <span class="text-[11px] text-slate-500 font-medium block -mt-0.5">Detail pihak pemohon, tanggal, dan status saat ini</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">STATUS PENGAJUAN</label>
                        @if($pengajuan->status == 'MENUNGGU')
                            <div class="w-full px-4 h-[42px] flex items-center gap-2 bg-amber-50 border border-amber-200 text-amber-700 rounded-xl text-xs font-bold shadow-2xs">
                                <i class="fa-solid fa-clock"></i> Menunggu Gudang Utama
                            </div>
                        @elseif($pengajuan->status == 'DIALIHKAN')
                            <div class="w-full px-4 h-[42px] flex items-center gap-2 bg-purple-50 border border-purple-200 text-purple-700 rounded-xl text-xs font-bold shadow-2xs">
                                <i class="fa-solid fa-arrows-split-up-and-left"></i> Dialihkan ke Cabang
                            </div>
                        @elseif($pengajuan->status == 'DISETUJUI')
                            <div class="w-full px-4 h-[42px] flex items-center gap-2 bg-teal-50 border border-teal-200 text-teal-700 rounded-xl text-xs font-bold shadow-2xs">
                                <i class="fa-solid fa-thumbs-up"></i> Disetujui
                            </div>
                        @elseif($pengajuan->status == 'DIKIRIM' || $pengajuan->status == 'SELESAI')
                            <div class="w-full px-4 h-[42px] flex items-center gap-2 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-xs font-bold shadow-2xs">
                                <i class="fa-solid fa-circle-check"></i> {{ $pengajuan->status == 'SELESAI' ? 'Selesai' : 'Barang Dikirim' }}
                            </div>
                        @elseif($pengajuan->status == 'ESKALASI_PO')
                            <div class="w-full px-4 h-[42px] flex items-center gap-2 bg-blue-50 border border-blue-200 text-blue-700 rounded-xl text-xs font-bold shadow-2xs">
                                <i class="fa-solid fa-cart-shopping"></i> Dieskalasi ke PO
                            </div>
                        @elseif($pengajuan->status == 'DITOLAK')
                            <div class="w-full px-4 h-[42px] flex items-center gap-2 bg-rose-50 border border-rose-200 text-rose-700 rounded-xl text-xs font-bold shadow-2xs">
                                <i class="fa-solid fa-xmark-circle"></i> Ditolak
                            </div>
                        @endif
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">TANGGAL PENGAJUAN</label>
                        <input type="text" class="w-full px-4 h-[42px] bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 shadow-2xs outline-none cursor-default" value="{{ \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->format('d F Y') }}" readonly>
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">GUDANG PEMOHON (CABANG)</label>
                        <input type="text" class="w-full px-4 h-[42px] bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-800 shadow-2xs outline-none cursor-default" value="{{ $pengajuan->gudangPemohon->nama_gudang ?? '-' }}" readonly>
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1.5">GUDANG PENYEDIA AKTIF</label>
                        <input type="text" class="w-full px-4 h-[42px] bg-white border border-slate-200 rounded-xl text-xs font-bold text-brand-700 shadow-2xs outline-none cursor-default" value="{{ $pengajuan->gudangPenyedia->nama_gudang ?? '-' }}" readonly>
                    </div>
                </div>

                @if($pengajuan->keterangan)
                    <div class="mt-4 pt-3 border-t border-slate-200/50">
                        <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Catatan Pengajuan:</span>
                        <p class="text-xs text-slate-700 mt-1 whitespace-pre-line">{{ $pengajuan->keterangan }}</p>
                    </div>
                @endif
            </div>

            <!-- Section 2: PUSAT VERIFIKASI STOK BERTINGKAT (CORE HIGHLIGHT) -->
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-2 h-5 bg-brand-600 rounded-full"></div>
                    <h3 class="font-heading font-extrabold text-slate-900 text-sm uppercase tracking-wider">Hasil Verifikasi Stok Multi-Gudang</h3>
                </div>

                <!-- TAHAP 1: Ketersediaan di Gudang Utama -->
                <div class="mb-5 bg-white rounded-2xl border {{ $analisis['utama_sufficient'] ? 'border-emerald-200/90 bg-emerald-50/10' : 'border-amber-200/90 bg-amber-50/10' }} p-5 shadow-xs">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-3 border-b border-slate-200/60">
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl {{ $analisis['utama_sufficient'] ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }} flex items-center justify-center text-base font-bold shrink-0">
                                <i class="fa-solid fa-building-shield"></i>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h4 class="font-heading font-black text-slate-900 text-xs">TAHAP 1: GUDANG UTAMA</h4>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase {{ $analisis['utama_sufficient'] ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $analisis['gudang_utama']?->nama_gudang ?? 'Gudang Utama Pusat' }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-600 mt-0.5">
                                    @if($analisis['utama_sufficient'])
                                        <span class="font-bold text-emerald-600"><i class="fa-solid fa-circle-check"></i> STOK TERSEDIA LENGKAP.</span> Seluruh barang yang diminta dapat langsung dipenuhi dan dikirim dari Gudang Utama.
                                    @else
                                        <span class="font-bold text-amber-600"><i class="fa-solid fa-triangle-exclamation"></i> STOK TIDAK MENCUKUPI.</span> Gudang Utama tidak dapat memenuhi total kebutuhan. Silakan cek alternatif gudang cabang lain di bawah.
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Action untuk Gudang Utama jika cukup dan status belum dikirim -->
                        @if($analisis['utama_sufficient'] && in_array($pengajuan->status, ['MENUNGGU', 'DIALIHKAN', 'DISETUJUI', 'ESKALASI_PO']))
                            @if($canApprove)
                                <form action="{{ route('pengajuan_transfer.approve_send', $pengajuan->id) }}" method="POST" data-confirm-title="Konfirmasi Pengiriman Stok" data-confirm-ok="Ya, Kirim Sekarang" data-confirm-icon="fa-truck-fast" data-confirm-type="brand" onsubmit="return confirm('Kirim barang dari Gudang Utama ke Gudang Pemohon sekarang? Mutasi stok PINDAH akan otomatis dicatat.');">
                                    @csrf
                                    <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all shadow-md shadow-emerald-600/20 flex items-center gap-2 whitespace-nowrap cursor-pointer">
                                        <i class="fa-solid fa-truck-fast"></i>
                                        ACC & Kirim dari Gudang Utama
                                    </button>
                                </form>
                            @else
                                <div class="px-4 py-2 bg-slate-100 border border-slate-200 text-slate-500 rounded-xl text-xs font-semibold flex items-center gap-2 whitespace-nowrap">
                                    <i class="fa-solid fa-clock"></i>
                                    Menunggu Persetujuan Gudang Utama
                                </div>
                            @endif
                        @endif
                    </div>

                    <!-- Ringkasan Stok Gudang Utama (Horizontal Row Table Presisi) -->
                    <div class="mt-4 bg-white rounded-xl border border-slate-200/80 shadow-2xs overflow-hidden">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200/80 text-[10px] font-extrabold uppercase tracking-wider text-slate-500">
                                    <th class="py-2.5 px-4 w-12 text-center">No</th>
                                    <th class="py-2.5 px-4">Nama Barang & Kode</th>
                                    <th class="py-2.5 px-4 text-center w-36">Kebutuhan (Diminta)</th>
                                    <th class="py-2.5 px-4 text-center w-40">Stok di Gudang Utama</th>
                                    <th class="py-2.5 px-4 text-center w-36">Status Ketersediaan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs font-medium">
                                @foreach($analisis['utama_items'] as $idx => $item)
                                    <tr class="hover:bg-slate-50/70 transition-colors {{ !$item['is_cukup'] ? 'bg-rose-50/30' : '' }}">
                                        <td class="py-3 px-4 text-center font-bold text-slate-400 text-[11px]">{{ $idx + 1 }}</td>
                                        <td class="py-3 px-4">
                                            <div class="font-black text-slate-900 text-xs">{{ $item['nama_barang'] }}</div>
                                            <span class="text-[10px] text-slate-400 font-mono tracking-tight">{{ $item['kode_barang'] }}</span>
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <span class="inline-flex items-center px-3 py-1 rounded-lg bg-slate-100 text-slate-800 font-black text-xs border border-slate-200">
                                                {{ $item['qty_diminta'] }} <span class="font-normal text-[10px] text-slate-500 ml-1">{{ $item['satuan'] }}</span>
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-center">
                                            <span class="inline-flex items-center px-3 py-1 rounded-lg {{ $item['is_cukup'] ? 'bg-emerald-50 text-emerald-800 border border-emerald-200 font-black' : 'bg-rose-50 text-rose-800 border border-rose-200 font-black' }} text-xs">
                                                {{ $item['stok_tersedia'] }} <span class="font-normal text-[10px] ml-1">{{ $item['satuan'] }}</span>
                                            </span>
                                        </td>
                                        <td class="py-3 px-4 text-center whitespace-nowrap">
                                            @if($item['is_cukup'])
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[10px] font-extrabold uppercase bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                    <i class="fa-solid fa-circle-check text-[10px]"></i> Stok Cukup
                                                </span>
                                            @else
                                                <div class="inline-flex flex-col items-center gap-1">
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-[10px] font-extrabold uppercase bg-rose-100 text-rose-800 border border-rose-200">
                                                        <i class="fa-solid fa-triangle-exclamation text-[10px]"></i> Kurang {{ $item['selisih'] }} {{ $item['satuan'] }}
                                                    </span>
                                                    <span class="text-[10px] font-bold text-blue-600 flex items-center gap-1">
                                                        <i class="fa-solid fa-cart-shopping text-[9px]"></i> Perlu PO
                                                    </span>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAHAP 2: Pengecekan Gudang Cabang Lain (Jika Utama Tidak Cukup) -->
                @if(!$analisis['utama_sufficient'])
                <div class="mb-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
                    <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                        <div class="w-8 h-8 rounded-lg bg-purple-100 text-purple-700 flex items-center justify-center text-sm font-bold shrink-0">
                            <i class="fa-solid fa-arrows-split-up-and-left"></i>
                        </div>
                        <div>
                            <h4 class="font-heading font-black text-slate-900 text-sm">TAHAP 2: ALTERNATIF GUDANG CABANG LAIN</h4>
                            <span class="text-[11px] text-slate-500">Karena Gudang Utama kurang, sistem memeriksa stok di seluruh cabang lain</span>
                        </div>
                    </div>

                    @if(count($analisis['cabang_analisis']) > 0)
                        <div class="mt-4 space-y-3">
                            @foreach($analisis['cabang_analisis'] as $cabang)
                                <div class="p-4 rounded-xl border {{ $cabang['is_cukup_semua'] ? 'border-purple-300 bg-purple-50/30' : 'border-slate-200 bg-slate-50/40' }} flex flex-col md:flex-row md:items-center justify-between gap-4">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <h5 class="font-bold text-slate-800 text-xs">{{ $cabang['gudang']->nama_gudang }}</h5>
                                            <span class="text-[10px] font-mono text-slate-400">({{ $cabang['gudang']->kode_gudang }})</span>
                                            @if($cabang['is_cukup_semua'])
                                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                                    <i class="fa-solid fa-check"></i> Cukup Semua Item
                                                </span>
                                            @else
                                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-200 text-slate-600">
                                                    Stok Sebagian / Kurang
                                                </span>
                                            @endif
                                        </div>

                                        <!-- Preview item stok di cabang ini -->
                                        <div class="flex flex-wrap gap-2 mt-2">
                                            @foreach($cabang['items'] as $it)
                                                <span class="text-[11px] px-2.5 py-1 rounded-lg bg-white border {{ $it['is_cukup'] ? 'border-slate-200 text-slate-700' : 'border-rose-200 bg-rose-50/40 text-rose-700' }} font-medium inline-flex items-center gap-1.5 shadow-2xs">
                                                    <span>{{ $it['nama_barang'] }}:</span> 
                                                    <span>Stok <strong>{{ $it['stok_tersedia'] }}</strong> {{ $it['satuan'] }}</span>
                                                    @if($it['is_cukup'])
                                                        <span class="text-[10px] font-bold text-emerald-600">(Cukup)</span>
                                                    @else
                                                        <span class="text-[10px] font-bold text-rose-600">(Kurang {{ $it['selisih'] }} {{ $it['satuan'] }})</span>
                                                    @endif
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>

                                    @if(in_array($pengajuan->status, ['MENUNGGU', 'DIALIHKAN', 'ESKALASI_PO']) && $canApprove)
                                        <div class="flex items-center gap-2 shrink-0">
                                            @if($pengajuan->gudang_penyedia_id === $cabang['gudang']->id && $cabang['is_cukup_semua'])
                                                <!-- Jika cabang ini sudah menjadi penyedia aktif dan stok cukup -> bisa langsung kirim -->
                                                <form action="{{ route('pengajuan_transfer.approve_send', $pengajuan->id) }}" method="POST" data-confirm-title="Konfirmasi Pengiriman Stok" data-confirm-ok="Ya, Kirim Sekarang" data-confirm-icon="fa-truck-fast" data-confirm-type="brand" onsubmit="return confirm('Kirim barang dari cabang ini ke Gudang Pemohon? Mutasi stok PINDAH akan otomatis dicatat.');">
                                                    @csrf
                                                    <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all shadow-sm flex items-center gap-1.5 cursor-pointer">
                                                        <i class="fa-solid fa-truck-fast"></i>
                                                        Kirim dari Cabang Ini
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('pengajuan_transfer.alihkan', $pengajuan->id) }}" method="POST" data-confirm-title="Konfirmasi Pengalihan Gudang" data-confirm-ok="Ya, Alihkan" data-confirm-icon="fa-arrow-right-arrow-left" data-confirm-type="brand" onsubmit="return confirm('Alihkan permintaan transfer ini ke {{ $cabang['gudang']->nama_gudang }}?');">
                                                    @csrf
                                                    <input type="hidden" name="gudang_baru_id" value="{{ $cabang['gudang']->id }}">
                                                    <button type="submit" class="px-4 py-2 {{ $cabang['is_cukup_semua'] ? 'bg-purple-600 hover:bg-purple-700 text-white' : 'bg-slate-200 hover:bg-slate-300 text-slate-700' }} rounded-xl text-xs font-bold transition-colors flex items-center gap-1.5 cursor-pointer">
                                                        <i class="fa-solid fa-arrow-right-arrow-left"></i>
                                                        Alihkan ke Gudang Ini
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-slate-500 italic mt-3">Tidak ada gudang cabang lain yang terdaftar.</p>
                    @endif
                </div>
                @endif

                <!-- TAHAP 3: ESKALASI KE PURCHASE ORDER (JIKA SEMUA GUDANG TIDAK CUKUP) -->
                @if(!$analisis['utama_sufficient'] && !$analisis['ada_cabang_cukup'])
                <div class="mb-5 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl border-2 border-blue-300 p-6 shadow-sm">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="flex items-start gap-3.5">
                            <div class="w-12 h-12 rounded-2xl bg-blue-600 text-white flex items-center justify-center text-xl font-bold shrink-0 shadow-md shadow-blue-600/30">
                                <i class="fa-solid fa-cart-shopping"></i>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h4 class="font-heading font-black text-blue-900 text-sm">TAHAP 3: ESKALASI KE PURCHASE ORDER (PO)</h4>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase bg-blue-200 text-blue-900 animate-pulse">
                                        Rekomendasi Utama
                                    </span>
                                </div>
                                <p class="text-xs text-blue-800 mt-1 font-medium">
                                    <strong>Semua gudang (Utama maupun seluruh cabang) tidak memiliki stok yang cukup.</strong><br>
                                    Barang harus diadakan langsung ke vendor/supplier melalui penerbitan Purchase Order.
                                </p>
                            </div>
                        </div>

                        <div>
                            @if($pengajuan->status !== 'DIKIRIM' && $pengajuan->status !== 'SELESAI')
                                <a href="{{ route('pengajuan_transfer.eskalasi_po', $pengajuan->id) }}" class="w-full md:w-auto px-6 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-xl text-xs font-black uppercase tracking-wider transition-all shadow-lg shadow-blue-600/30 hover:shadow-xl flex items-center justify-center gap-2 cursor-pointer">
                                    <i class="fa-solid fa-cart-plus text-sm"></i>
                                    Buat Purchase Order (PO) Sekarang
                                </a>
                            @else
                                <span class="px-4 py-2 bg-slate-200 text-slate-500 rounded-xl text-xs font-bold">Pengajuan sudah diproses</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Section 3: Rincian Barang Diminta -->
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <div class="w-2 h-5 bg-slate-800 rounded-full"></div>
                        <h3 class="font-heading font-extrabold text-slate-900 text-sm uppercase tracking-wider">Rincian Daftar Barang yang Diajukan</h3>
                    </div>
                    <span class="text-xs text-slate-500 font-bold">Total: {{ $pengajuan->details->count() }} Item</span>
                </div>

                <div class="border border-slate-200/90 rounded-2xl overflow-hidden shadow-2xs">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/90 border-b border-slate-200 text-[11px] font-heading font-extrabold text-slate-500 uppercase tracking-wider">
                                <th class="px-5 py-3.5">NAMA BARANG</th>
                                <th class="px-5 py-3.5 text-center">QTY DIMINTA</th>
                                <th class="px-5 py-3.5 text-center">QTY DISETUJUI</th>
                                <th class="px-5 py-3.5">CATATAN ITEM</th>
                                <th class="px-5 py-3.5 text-center">STATUS ITEM</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            @foreach($pengajuan->details as $d)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-slate-100 flex items-center justify-center text-slate-500 shrink-0 font-bold">
                                                <i class="fa-solid fa-box text-xs"></i>
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-800 text-xs">{{ $d->barang->nama_barang ?? '-' }}</p>
                                                <span class="text-[10px] font-mono text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded">{{ $d->barang->kode_barang ?? '-' }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        <span class="text-sm font-black text-slate-800">{{ $d->qty_diminta }}</span>
                                        <span class="text-[10px] font-bold text-slate-400 uppercase block">{{ $d->barang->satuan ?? 'PCS' }}</span>
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        <span class="text-sm font-black {{ $d->qty_disetujui > 0 ? 'text-emerald-600' : 'text-slate-400' }}">
                                            {{ $d->qty_disetujui }}
                                        </span>
                                        <span class="text-[10px] font-bold text-slate-400 uppercase block">{{ $d->barang->satuan ?? 'PCS' }}</span>
                                    </td>
                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $d->catatan ?: '-' }}
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        @if($pengajuan->status == 'DIKIRIM' || $pengajuan->status == 'SELESAI')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase">
                                                <i class="fa-solid fa-check"></i> Terpenuhi
                                            </span>
                                        @elseif($pengajuan->status == 'ESKALASI_PO')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200 uppercase">
                                                <i class="fa-solid fa-cart-shopping"></i> Jalur PO
                                            </span>
                                        @elseif($pengajuan->status == 'DITOLAK')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200 uppercase">
                                                <i class="fa-solid fa-xmark"></i> Ditolak
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-md text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 uppercase">
                                                <i class="fa-solid fa-clock"></i> Menunggu
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Transaksi Gudang Terkait (Jika Sudah Dikirim) -->
            @if($pengajuan->transaksiGudang)
                <div class="bg-emerald-50/60 border border-emerald-200 rounded-2xl p-5 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold">
                            <i class="fa-solid fa-truck-ramp-box"></i>
                        </div>
                        <div>
                            <span class="text-[10px] font-extrabold uppercase text-emerald-800 tracking-wider">Transaksi Mutasi Gudang Terhubung:</span>
                            <h4 class="font-mono font-bold text-slate-800 text-sm mt-0.5">
                                {{ $pengajuan->transaksiGudang->kode_transaksi }}
                            </h4>
                        </div>
                    </div>
                    <a href="{{ route('transaksi_gudang.show', $pengajuan->transaksiGudang->id) }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-colors">
                        Lihat Mutasi Gudang
                    </a>
                </div>
            @endif

        </div>

        <!-- Master Sheet Footer Action Bar -->
        <div class="px-8 py-5 bg-slate-50 border-t border-slate-200/80 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <a href="{{ route('pengajuan_transfer.cetak', $pengajuan->id) }}" target="_blank" class="px-4 py-2.5 bg-white border border-rose-300 text-rose-700 hover:bg-rose-50 rounded-xl font-bold text-xs transition-colors flex items-center gap-2">
                    <i class="fa-solid fa-file-pdf text-rose-600"></i> Cetak / Unduh PDF
                </a>
            </div>

            @if(in_array($pengajuan->status, ['MENUNGGU', 'DIALIHKAN', 'ESKALASI_PO']) && $canApprove)
                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <!-- Tolak Form -->
                    <form action="{{ route('pengajuan_transfer.reject', $pengajuan->id) }}" method="POST" data-confirm-title="Konfirmasi Penolakan" data-confirm-ok="Ya, Tolak Pengajuan" data-confirm-icon="fa-xmark" data-confirm-type="danger" onsubmit="return confirm('Apakah Anda yakin ingin menolak surat pengajuan ini?');">
                        @csrf
                        <button type="submit" class="px-4 py-2.5 bg-white border border-rose-300 text-rose-600 hover:bg-rose-50 rounded-xl font-bold text-xs transition-colors flex items-center gap-2 cursor-pointer">
                            <i class="fa-solid fa-xmark"></i> Tolak Pengajuan
                        </button>
                    </form>

                    <!-- Tombol Cepat Eskalasi PO jika stok memang belum cukup -->
                    @if(!$analisis['utama_sufficient'] && !$analisis['ada_cabang_cukup'])
                        <a href="{{ route('pengajuan_transfer.eskalasi_po', $pengajuan->id) }}" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold text-xs transition-colors flex items-center gap-2 shadow-xs cursor-pointer">
                            <i class="fa-solid fa-cart-shopping"></i> Eskalasi ke PO
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>

</div>
@endsection

