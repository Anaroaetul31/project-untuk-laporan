@extends('layouts.app')

@section('title', 'Update Transaksi Gudang (Hold) - Stoknesia')

@section('content')
<x-page-header 
    title="Update Transaksi Gudang" 
    subtitle="Perbarui tujuan atau keterangan untuk transaksi gudang yang ditahan (Hold).">
    <x-slot:actions>
        <a href="{{ route('transaksi_gudang.index') }}" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl border border-slate-200/80 transition-all cursor-pointer">
            Kembali ke Riwayat
        </a>
    </x-slot:actions>
</x-page-header>

<div class="w-full max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden mb-8">
        <div class="px-6 py-4 bg-amber-50/80 border-b border-amber-200/80 flex items-center justify-between">
            <div>
                <h3 class="font-heading font-extrabold text-amber-900 text-sm uppercase tracking-wider">UPDATE STATUS KELUAR (HOLD)</h3>
                <p class="text-xs text-amber-700 font-medium">Transaksi Kode: {{ $transaksi->kode_transaksi }}</p>
            </div>
        </div>

        <form action="{{ route('transaksi_gudang.update', $transaksi->id) }}" method="POST" class="p-6 space-y-5">
            @csrf
            @method('PUT')
            
            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 mb-4 space-y-2">
                <div class="flex justify-between text-xs">
                    <span class="font-bold text-slate-600">Gudang Asal:</span>
                    <span class="font-bold text-slate-900">{{ $transaksi->gudang->nama_gudang ?? '-' }}</span>
                </div>
                <div class="flex justify-between text-xs">
                    <span class="font-bold text-slate-600">Tanggal Transaksi:</span>
                    <span class="font-bold text-slate-900">{{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->locale('id')->translatedFormat('d F Y H:i') }}</span>
                </div>
                <div class="flex justify-between text-xs">
                    <span class="font-bold text-slate-600">Total Item:</span>
                    <span class="font-bold text-slate-900">{{ $transaksi->detailItems->count() }} Jenis ({{ $transaksi->detailItems->sum('jumlah') }} Unit)</span>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Keterangan / Alasan Pengeluaran <span class="text-rose-500">*</span></label>
                <textarea name="keterangan" rows="3" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-amber-500 transition-all" required>{{ old('keterangan', $transaksi->keterangan) }}</textarea>
                <p class="mt-1 text-[10px] text-slate-500">Perbarui keterangan menjadi tujuan yang jelas (misal: Pemasangan di Site A).</p>
            </div>


            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Update Status Transaksi <span class="text-rose-500">*</span></label>
                <select name="status_transaksi" class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none focus:border-amber-500 transition-all cursor-pointer" required>
                    <option value="Hold" {{ $transaksi->status_transaksi == 'Hold' ? 'selected' : '' }}>Penahanan Sementara (Hold / Menunggu Update)</option>
                    <option value="Selesai" {{ $transaksi->status_transaksi == 'Selesai' ? 'selected' : '' }}>Langsung Dipasang (Selesai)</option>
                </select>
            </div>

            <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                <button type="submit" class="px-6 py-2.5 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow-md transition-all cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
