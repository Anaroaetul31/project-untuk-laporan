@extends('layouts.app')

@section('title', 'Detail Proposal - ' . ($proposal->workOrderSurvei->nomor_wo ?? ''))

@section('content')
<div class="flex flex-col gap-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('proposal.index') }}" class="text-primary-400 hover:text-primary-600 dark:hover:text-white transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Detail Proposal</h1>
            <p class="text-sm text-primary-500 dark:text-primary-400 mt-1 ml-9">{{ $proposal->workOrderSurvei->nomor_wo ?? '-' }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
            <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-4">Informasi Proposal</h3>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-sm text-primary-500 dark:text-primary-400">Nomor WO</span>
                    <span class="text-sm font-semibold text-primary-900 dark:text-white">{{ $proposal->workOrderSurvei->nomor_wo ?? '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-primary-500 dark:text-primary-400">Pelanggan</span>
                    <span class="text-sm font-semibold text-primary-900 dark:text-white">{{ $proposal->pelanggan->nama_corporate ?? '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-primary-500 dark:text-primary-400">Email</span>
                    <span class="text-sm font-semibold text-primary-900 dark:text-white">{{ $proposal->pelanggan->email_corporate ?? '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-primary-500 dark:text-primary-400">Tanggal Dibuat</span>
                    <span class="text-sm font-semibold text-primary-900 dark:text-white">{{ $proposal->tanggal_dibuat ? \Carbon\Carbon::parse($proposal->tanggal_dibuat)->format('d/m/Y') : '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-primary-500 dark:text-primary-400">Masa Berlaku</span>
                    <span class="text-sm font-semibold text-primary-900 dark:text-white">{{ $proposal->masa_berlaku ? \Carbon\Carbon::parse($proposal->masa_berlaku)->format('d/m/Y') : '-' }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
            <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-4">Status</h3>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-sm text-primary-500 dark:text-primary-400">Status</span>
                    @php
                        $statusClasses = [
                            'review' => 'bg-yellow-100 text-yellow-800',
                            'approved' => 'bg-green-100 text-green-800',
                            'rejected' => 'bg-red-100 text-red-800',
                        ];
                        $statusLabels = [
                            'review' => 'Review',
                            'approved' => 'Approved',
                            'rejected' => 'Rejected',
                        ];
                    @endphp
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $statusClasses[$proposal->status] ?? 'bg-gray-100 text-gray-800' }}">{{ $statusLabels[$proposal->status] ?? $proposal->status }}</span>
                </div>
                @if($proposal->catatan)
                    <div>
                        <span class="text-sm text-primary-500 dark:text-primary-400">Catatan</span>
                        <p class="text-sm text-primary-700 dark:text-primary-300 mt-1 whitespace-pre-wrap">{{ $proposal->catatan }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
        <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-4">Data Service</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider border-b border-primary-100 dark:border-primary-800">
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">Deskripsi</th>
                        <th class="py-3 px-4">Vendor</th>
                        <th class="py-3 px-4 text-right">Harga</th>
                        <th class="py-3 px-4">Unit</th>
                        <th class="py-3 px-4 text-center">PPN</th>
                        <th class="py-3 px-4 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="text-[14px] text-primary-700 dark:text-primary-300">
                    @forelse($proposal->serviceCosts as $index => $service)
                        <tr class="border-b border-primary-50 dark:border-primary-800">
                            <td class="py-3 px-4 font-semibold">{{ $index + 1 }}</td>
                            <td class="py-3 px-4">{{ $service->deskripsi ?? $service->pelangganService->deskripsi ?? '-' }}</td>
                            <td class="py-3 px-4">{{ $service->pelangganService->vendor ?? '-' }}</td>
                            <td class="py-3 px-4 text-right">Rp {{ number_format($service->harga, 0, ',', '.') }}</td>
                            <td class="py-3 px-4">{{ $service->unit ?? '-' }}</td>
                            <td class="py-3 px-4 text-center">
                                @if($service->ppn)
                                    <span class="px-2 py-1 bg-green-100 text-green-700 rounded-lg text-xs font-medium">Ya</span>
                                @else
                                    <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded-lg text-xs font-medium">Tidak</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right font-semibold">Rp {{ number_format($service->total_harga, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 px-4 text-center text-primary-400">Tidak ada data service</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
        <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-4">Data Barang</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider border-b border-primary-100 dark:border-primary-800">
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">Nama Barang</th>
                        <th class="py-3 px-4 text-center">Jumlah</th>
                        <th class="py-3 px-4 text-right">Harga</th>
                        <th class="py-3 px-4 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="text-[14px] text-primary-700 dark:text-primary-300">
                    @forelse($proposal->itemCosts as $index => $item)
                        <tr class="border-b border-primary-50 dark:border-primary-800">
                            <td class="py-3 px-4 font-semibold">{{ $index + 1 }}</td>
                            <td class="py-3 px-4">{{ $item->barang->nama_barang ?? '-' }}</td>
                            <td class="py-3 px-4 text-center font-semibold">{{ $item->jumlah }}</td>
                            <td class="py-3 px-4 text-right">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td class="py-3 px-4 text-right font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 px-4 text-center text-primary-400">Tidak ada data barang</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex justify-end">
        <a href="{{ route('proposal.index') }}" class="px-6 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors">Kembali</a>
    </div>
</div>
@endsection
