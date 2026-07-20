@extends('layouts.app')

@section('title', 'Review Proposal Teknis')

@section('content')
<div class="flex flex-col gap-6 w-full max-w-5xl px-4 md:px-8 mx-auto pb-12">
    <!-- Header -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3 mb-1">
                <a href="{{ route('proposal-teknis.index') }}" class="p-2 bg-white hover:bg-gray-50 border border-gray-200 text-gray-500 rounded-lg transition-colors tooltip" data-tip="Kembali">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <h1 class="text-2xl font-black text-gray-900 tracking-tight">Detail Proposal Teknis</h1>
            </div>
            <p class="text-sm text-gray-500 ml-12">Rekapitulasi lengkap informasi layanan dan bill of quantity (BoQ).</p>
        </div>
        
        <div class="flex items-center gap-2">
            <!-- Cetak PDF Buttons (Hanya tampil jika sudah disetujui Kepala Cabang / Approved) -->
            @if($proposal->status == 'Approved')
                <a target="_blank" href="{{ route('proposal-teknis.downloadPdfPelanggan', $proposal->id) }}" style="background-color: #e91e63; color: #ffffff;" class="px-4 py-2.5 hover:opacity-90 rounded-xl font-bold text-sm shadow-md transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Cetak PDF Pelanggan
                </a>
                <a target="_blank" href="{{ route('proposal-teknis.downloadPdfInternal', $proposal->id) }}" style="background-color: #2563eb; color: #ffffff;" class="px-4 py-2.5 hover:opacity-90 rounded-xl font-bold text-sm shadow-md transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Cetak PDF Internal
                </a>
            @endif

            @if($proposal->status == 'Review Admin' || $proposal->status == 'Review Finance' || $proposal->status == 'Menunggu Kepala Cabang')
                <div class="px-4 py-2 {{ $proposal->status == 'Review Admin' ? 'bg-yellow-50 border-yellow-200 text-yellow-700' : ($proposal->status == 'Review Finance' ? 'bg-blue-50 border-blue-200 text-blue-700' : 'bg-purple-50 border-purple-200 text-purple-700') }} border rounded-lg font-bold text-sm flex items-center gap-2 shadow-sm mr-2">
                    <span class="w-2 h-2 rounded-full {{ $proposal->status == 'Review Admin' ? 'bg-yellow-500' : ($proposal->status == 'Review Finance' ? 'bg-blue-500' : 'bg-purple-500') }} animate-pulse"></span>
                    {{ $proposal->status == 'Menunggu Kepala Cabang' ? 'Menunggu Kepala Cabang' : 'Menunggu ' . $proposal->status }}
                </div>
                
                <form action="{{ route('proposal-teknis.updateStatus', $proposal->id) }}" method="POST" class="inline">
                    @csrf
                    <input type="hidden" name="status" value="Approved">
                    <button type="button" onclick="confirmStatus(this.form, 'Setujui', 'Proposal ini akan disetujui dan dilanjutkan ke proses berikutnya.')" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-bold text-sm shadow-sm transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        Setujui
                    </button>
                </form>
                
                <form action="{{ route('proposal-teknis.updateStatus', $proposal->id) }}" method="POST" class="inline">
                    @csrf
                    <input type="hidden" name="status" value="Rejected">
                    <button type="button" onclick="confirmStatus(this.form, 'Tidak Disetujui', 'Proposal ini akan ditolak.')" class="px-4 py-2 bg-white border border-red-200 hover:bg-red-50 text-red-600 rounded-lg font-bold text-sm shadow-sm transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                        Tidak Disetujui
                    </button>
                </form>
            @elseif($proposal->status == 'Approved')
                <div class="px-4 py-2 bg-green-50 border border-green-200 text-green-700 rounded-lg font-bold text-sm flex items-center gap-2 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-green-500"></span>
                    Disetujui
                </div>
            @else
                <div class="px-4 py-2 bg-red-50 border border-red-200 text-red-700 rounded-lg font-bold text-sm flex items-center gap-2 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-red-500"></span>
                    Tidak Disetujui
                </div>
            @endif
        </div>
    </div>

    <!-- Dokumen Utama -->
    <div class="bg-white rounded-2xl shadow-md overflow-hidden mt-4">
        
        <!-- Section: Informasi Pelanggan -->
        <div class="p-8 border-b border-gray-100 bg-gray-50/50">
            <h3 class="text-[13px] font-black text-gray-400 uppercase tracking-widest mb-6">Informasi Klien & Project</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="md:col-span-2">
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1">NAMA PELANGGAN</p>
                    <p class="font-bold text-gray-900 text-lg">{{ $proposal->pelangganCorporate->nama_corporate ?? '-' }}</p>
                </div>
                
                <div>
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1">TANGGAL DIBUAT</p>
                    @php
                        $bulanIndo = [
                            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                        ];
                        $tanggal = \Carbon\Carbon::parse($proposal->tanggal_dibuat);
                        $tanggalIndo = $tanggal->format('d') . ' ' . $bulanIndo[(int)$tanggal->format('m')] . ' ' . $tanggal->format('Y');
                    @endphp
                    <p class="font-semibold text-gray-900">{{ $tanggalIndo }}</p>
                </div>

                <div>
                    <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1">MASA BERLAKU / EST. INSTALL</p>
                    <p class="font-semibold text-gray-900">{{ $proposal->masa_berlaku }} Hari <span class="text-gray-300 mx-1">|</span> {{ $proposal->estimasi_installasi ?? 0 }} Hari</p>
                </div>
            </div>
        </div>

        <!-- Section: Bill of Quantity (Material) -->
        <div class="p-8 border-b border-gray-100">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-8 h-8 rounded-lg bg-[#e91e63]/10 flex items-center justify-center text-[#e91e63]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <h3 class="text-base font-bold text-gray-900 tracking-tight">List Data Barang</h3>
            </div>

            <div class="border border-gray-200 rounded-xl overflow-hidden">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
                        <tr>
                            <th class="py-3.5 px-5 font-bold uppercase tracking-wider text-[11px]">NO</th>
                            <th class="py-3.5 px-5 font-bold uppercase tracking-wider text-[11px]">NAMA BARANG</th>
                            <th class="py-3.5 px-5 font-bold uppercase tracking-wider text-[11px] text-right">HARGA (RP)</th>
                            <th class="py-3.5 px-5 font-bold uppercase tracking-wider text-[11px] text-center">QTY</th>
                            <th class="py-3.5 px-5 font-bold uppercase tracking-wider text-[11px] text-right">SUBTOTAL</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @php $totalBoq = 0; @endphp
                        @forelse($proposal->itemCosts as $index => $item)
                            @php $totalBoq += $item->subtotal; @endphp
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="py-3 px-5 font-medium text-gray-500">{{ $index + 1 }}</td>
                                <td class="py-3 px-5 font-bold text-gray-900">{{ $item->nama_barang }}</td>
                                <td class="py-3 px-5 text-gray-600 text-right">{{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td class="py-3 px-5 font-semibold text-gray-900 text-center">x {{ $item->qty }}</td>
                                <td class="py-3 px-5 font-black text-gray-900 text-right">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-gray-400 text-sm">Tidak ada material yang ditambahkan pada list data barang.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-[#e91e63]/5 border-t border-gray-200">
                        <tr>
                            <td colspan="4" class="py-4 px-5 text-right font-black text-[#e91e63] text-xs tracking-widest uppercase">TOTAL BARANG (MATERIAL):</td>
                            <td class="py-4 px-5 font-black text-[#e91e63] text-lg text-right">{{ number_format($totalBoq, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Section: Layanan / Services -->
        <div class="p-8">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <h3 class="text-base font-bold text-gray-900 tracking-tight">Daftar Layanan (Services)</h3>
            </div>
            
            <div class="border border-gray-200 rounded-xl overflow-hidden">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
                        <tr>
                            <th class="py-3.5 px-5 font-bold uppercase tracking-wider text-[11px]">NAMA SERVICE</th>
                            <th class="py-3.5 px-5 font-bold uppercase tracking-wider text-[11px]">VENDOR</th>
                            <th class="py-3.5 px-5 font-bold uppercase tracking-wider text-[11px]">SATUAN</th>
                            <th class="py-3.5 px-5 font-bold uppercase tracking-wider text-[11px]">PEMBAYARAN</th>
                            <th class="py-3.5 px-5 font-bold uppercase tracking-wider text-[11px] text-center">PPN</th>
                            <th class="py-3.5 px-5 font-bold uppercase tracking-wider text-[11px] text-right">HARGA (RP)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @php 
                            $totalServiceOneTime = 0; 
                            $totalServiceContinue = 0; 
                        @endphp
                        @forelse($proposal->serviceCosts as $service)
                            @php 
                                if($service->pembayaran == 'O') $totalServiceOneTime += $service->harga;
                                else $totalServiceContinue += $service->harga;
                            @endphp
                            <tr class="hover:bg-gray-50/50 transition-colors">
                                <td class="py-3 px-5 font-medium text-gray-900">{{ $service->deskripsi }}</td>
                                <td class="py-3 px-5 text-gray-600">{{ $service->vendor ?? '-' }}</td>
                                <td class="py-3 px-5 text-gray-600">{{ $service->unit ?? '-' }}</td>
                                <td class="py-3 px-5">
                                    @if($service->pembayaran == 'O')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-100">One Time</span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-purple-50 text-purple-700 border border-purple-100">Continue</span>
                                    @endif
                                </td>
                                <td class="py-3 px-5 text-gray-600 text-center"><span class="px-2 py-0.5 bg-gray-100 rounded text-[11px] font-semibold">{{ $service->ppn ?? 0 }}%</span></td>
                                <td class="py-3 px-5 font-bold text-gray-900 text-right">{{ number_format($service->harga, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-400 text-sm">Belum ada layanan yang ditambahkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-gray-50/50 border-t border-gray-200">
                        <tr>
                            <td colspan="5" class="py-3 px-5 text-right font-semibold text-gray-600 text-xs tracking-wider">TOTAL (ONE TIME):</td>
                            <td class="py-3 px-5 font-black text-gray-900 text-right">{{ number_format($totalServiceOneTime, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="border-t border-gray-100">
                            <td colspan="5" class="py-3 px-5 text-right font-semibold text-gray-600 text-xs tracking-wider">TOTAL (CONTINUE):</td>
                            <td class="py-3 px-5 font-black text-purple-700 text-right">{{ number_format($totalServiceContinue, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Section: Rekapitulasi Penawaran -->
        <div class="p-8 border-t border-gray-100 bg-gray-50/50">
            <h3 class="text-[13px] font-black text-gray-400 uppercase tracking-widest mb-6">Rekapitulasi Penawaran (Grand Total)</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Instalasi / One Time -->
                <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm relative overflow-hidden group hover:border-blue-300 transition-colors h-full flex flex-col justify-between">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-blue-50 rounded-bl-full -mr-4 -mt-4 opacity-50 group-hover:scale-110 transition-transform"></div>
                    <div class="relative z-10 flex-1 flex flex-col">
                        <div class="flex items-center gap-2 text-blue-600 mb-2">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <h4 class="font-bold text-[13px] uppercase tracking-wide">BIAYA INSTALASI</h4>
                        </div>
                        <p class="text-[11px] text-gray-500 mb-4">(One-Time Service + Material BoQ)</p>
                        <div class="mt-auto">
                            <p class="text-3xl font-black text-gray-900 tracking-tight"><span class="text-lg font-bold text-gray-400 mr-1">Rp</span>{{ number_format($totalServiceOneTime + $totalBoq, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Berlangganan / Continue -->
                <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm relative overflow-hidden group hover:border-purple-300 transition-colors h-full flex flex-col justify-between">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-purple-50 rounded-bl-full -mr-4 -mt-4 opacity-50 group-hover:scale-110 transition-transform"></div>
                    <div class="relative z-10 flex-1 flex flex-col">
                        <div class="flex items-center gap-2 text-purple-600 mb-2">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <h4 class="font-bold text-[13px] uppercase tracking-wide">BIAYA BERLANGGANAN</h4>
                        </div>
                        <p class="text-[11px] text-gray-500 mb-4">(Biaya Layanan Bulanan)</p>
                        <div class="mt-auto">
                            <p class="text-3xl font-black text-purple-700 tracking-tight"><span class="text-lg font-bold text-purple-400 mr-1">Rp</span>{{ number_format($totalServiceContinue, 0, ',', '.') }}<span class="text-xs font-medium text-gray-500 ml-1">/ bln</span></p>
                        </div>
                    </div>
                </div>

                <!-- Total Pembayaran Pertama -->
                <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm relative overflow-hidden group hover:border-green-300 transition-colors h-full flex flex-col justify-between">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-green-50 rounded-bl-full -mr-4 -mt-4 opacity-50 group-hover:scale-110 transition-transform"></div>
                    <div class="relative z-10 flex-1 flex flex-col">
                        <div class="flex items-center gap-2 text-green-600 mb-2">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            <h4 class="font-bold text-[13px] uppercase tracking-wide">TOTAL HARGA</h4>
                        </div>
                        <p class="text-[11px] text-gray-500 mb-4">(Instalasi + Langganan Bulan Ke-1)</p>
                        <div class="mt-auto">
                            <p class="text-3xl font-black text-green-700 tracking-tight"><span class="text-lg font-bold text-green-400 mr-1">Rp</span>{{ number_format($totalServiceOneTime + $totalBoq + $totalServiceContinue, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section: Activity Log / Riwayat -->
        <div class="p-8 border-t border-gray-100 bg-gray-50/30">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-8 h-8 rounded-lg bg-gray-100 flex items-center justify-center text-gray-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-base font-bold text-gray-900 tracking-tight">Riwayat Aktivitas</h3>
            </div>

            <div class="space-y-6 relative before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-gray-200 before:to-transparent">
                @forelse($activities as $activity)
                <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                    <!-- Icon -->
                    <div class="flex items-center justify-center w-10 h-10 rounded-full border-4 border-white bg-blue-100 text-blue-500 shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 shadow-sm z-10">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    </div>
                    <!-- Card -->
                    <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] p-4 rounded-xl border border-gray-100 bg-white shadow-sm hover:shadow-md transition-shadow">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-1">
                            @php
                                $bulanSingkat = [
                                    1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
                                    5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
                                    9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
                                ];
                                $actTanggal = $activity->created_at;
                                $actTanggalIndo = $actTanggal->format('d') . ' ' . $bulanSingkat[(int)$actTanggal->format('m')] . ' ' . $actTanggal->format('Y') . ', ' . $actTanggal->format('H:i');
                            @endphp
                            <span class="text-xs font-bold text-gray-400 mb-1 sm:mb-0">{{ $actTanggalIndo }}</span>
                            @if($activity->causer)
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-semibold text-gray-700 bg-gray-100 px-2 py-0.5 rounded-md">{{ $activity->causer->name ?? 'Sistem' }}</span>
                            </div>
                            @endif
                        </div>
                        <p class="text-sm font-medium text-gray-800">{{ $activity->description }}</p>
                    </div>
                </div>
                @empty
                <div class="text-center py-4 text-sm text-gray-400 italic">
                    Belum ada riwayat aktivitas yang tercatat.
                </div>
                @endforelse
            </div>
        </div>

        
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmStatus(form, action, text) {
        Swal.fire({
            title: action + ' Proposal?',
            text: text,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: action === 'Setujui' ? '#16a34a' : '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, ' + action,
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    }
</script>
@endpush
