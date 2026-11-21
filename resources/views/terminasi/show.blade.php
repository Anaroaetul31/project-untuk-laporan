@extends('layouts.app')

@section('title', 'Detail Terminasi')

@php
$statusClasses = [
    'menunggu_penunjukan_teknisi' => 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300',
    'menunggu_teknisi' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300',
    'proses' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
    'selesai' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
    'dibatalkan' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300',
];
$statusLabels = [
    'menunggu_penunjukan_teknisi' => 'Menunggu Teknisi',
    'menunggu_teknisi' => 'Ditugaskan',
    'proses' => 'Proses',
    'selesai' => 'Selesai',
    'dibatalkan' => 'Dibatalkan',
];
@endphp

@section('content')
<div class="flex flex-col gap-6">

    <div class="flex flex-col sm:flex-row sm:items-center gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('terminasi.index') }}" class="p-2 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors">
                <svg class="w-6 h-6 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">{{ $terminasi->nomor_terminasi }}</h1>
                <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">Terminasi — {{ optional($terminasi->pelanggan)->nama_corporate ?? '-' }}</p>
            </div>
        </div>
        <div class="sm:ml-auto">
            <span class="inline-flex items-center px-3 py-1.5 text-[12px] font-bold uppercase tracking-wider rounded-md {{ $statusClasses[$terminasi->status] ?? 'bg-gray-100' }}">
                {{ $statusLabels[$terminasi->status] ?? $terminasi->status }}
            </span>
        </div>
    </div>

    @if($terminasi->status === 'proses')
    <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-xl border border-blue-100 dark:border-blue-800">
        <p class="text-xs font-semibold text-blue-600 dark:text-blue-400 mb-3">Progres Terminasi:</p>
        <div class="flex items-center justify-between">
            @foreach($detailSteps as $index => $step)
            <div class="flex items-center {{ $index < count($detailSteps) - 1 ? 'flex-1' : '' }}">
                <div class="flex flex-col items-center">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold {{ $index < $currentStep ? 'bg-blue-500 text-white' : 'bg-primary-100 dark:bg-primary-800 text-primary-400' }}">
                        @if($index < $currentStep - 1)
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        @else
                            {{ $index + 1 }}
                        @endif
                    </div>
                    <span class="text-[10px] mt-1 font-semibold {{ $index < $currentStep ? 'text-blue-600 dark:text-blue-400' : 'text-primary-400' }} text-center whitespace-nowrap">{{ $step }}</span>
                </div>
                @if($index < count($detailSteps) - 1)
                <div class="flex-1 h-0.5 mx-2 {{ $index < $currentStep - 1 ? 'bg-blue-500' : 'bg-primary-100 dark:bg-primary-800' }}"></div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Informasi WO Card --}}
    <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-accent/10 via-accent/5 to-transparent px-6 py-4 border-b border-primary-100 dark:border-primary-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-accent/15 flex items-center justify-center">
                    <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-primary-900 dark:text-white">Informasi Terminasi</h3>
                    <p class="text-xs text-primary-500 dark:text-primary-400">{{ $terminasi->nomor_terminasi }}</p>
                </div>
            </div>
        </div>
        <div class="px-6 py-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-4">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-primary-400 dark:text-primary-500 uppercase tracking-wide">Nomor WO</p>
                        <p class="text-sm font-bold text-primary-900 dark:text-white mt-0.5">{{ $terminasi->nomor_terminasi }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-primary-400 dark:text-primary-500 uppercase tracking-wide">Pelanggan</p>
                        <p class="text-sm font-bold text-primary-900 dark:text-white mt-0.5">{{ optional($terminasi->pelanggan)->nama_corporate ?? '-' }}</p>
                        <p class="text-[11px] text-primary-400">{{ optional($terminasi->pelanggan)->kode_pelanggan_corporate ?? '-' }}</p>
                    </div>
                </div>
                @if($terminasi->teknisi)
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-purple-50 dark:bg-purple-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-primary-400 dark:text-primary-500 uppercase tracking-wide">Teknisi</p>
                        <p class="text-sm font-bold text-primary-900 dark:text-white mt-0.5">{{ $terminasi->teknisi ? $terminasi->teknisi->nama : '-' }}</p>
                    </div>
                </div>
                @endif
                @if($terminasi->jam_mulai)
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-primary-400 dark:text-primary-500 uppercase tracking-wide">Jam Mulai</p>
                        <p class="text-sm font-bold text-primary-900 dark:text-white mt-0.5">{{ date('H:i', strtotime($terminasi->jam_mulai)) }}</p>
                    </div>
                </div>
                @endif
                @if($terminasi->jam_selesai)
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-red-50 dark:bg-red-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-primary-400 dark:text-primary-500 uppercase tracking-wide">Jam Selesai</p>
                        <p class="text-sm font-bold text-primary-900 dark:text-white mt-0.5">{{ date('H:i', strtotime($terminasi->jam_selesai)) }}</p>
                    </div>
                </div>
                @endif
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-cyan-50 dark:bg-cyan-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" /></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-primary-400 dark:text-primary-500 uppercase tracking-wide">Dibuat Oleh</p>
                        <p class="text-sm font-bold text-primary-900 dark:text-white mt-0.5">{{ $terminasi->creator->name ?? '-' }}</p>
                        <p class="text-[11px] text-primary-400">{{ $terminasi->created_at ? $terminasi->created_at->format('d M Y') : '' }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-orange-50 dark:bg-orange-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-primary-400 dark:text-primary-500 uppercase tracking-wide">Tanggal</p>
                        <p class="text-sm font-bold text-primary-900 dark:text-white mt-0.5">{{ $terminasi->tanggal_terminasi ? $terminasi->tanggal_terminasi->format('d M Y') : '-' }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-teal-50 dark:bg-teal-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-primary-400 dark:text-primary-500 uppercase tracking-wide">Penyetuju Pelanggan</p>
                        <p class="text-sm font-bold text-primary-900 dark:text-white mt-0.5">{{ $terminasi->penyetuju_pelanggan ?? '-' }}</p>
                        <p class="text-[11px] text-primary-400">{{ $terminasi->penyetuju_jabatan ?? '-' }}</p>
                    </div>
                </div>
                @if($terminasi->bukti_konfirmasi)
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-indigo-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-primary-400 dark:text-primary-500 uppercase tracking-wide">Bukti Konfirmasi</p>
                        <a href="{{ Storage::url($terminasi->bukti_konfirmasi) }}" target="_blank" class="text-sm font-semibold text-accent hover:text-accent/80 mt-0.5 inline-block underline">Lihat Dokumen</a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6">
        <div class="space-y-6">
            {{-- STEP 1: Catat Barang & Lampiran --}}
            @if($terminasi->status === 'proses' && $currentStep === 1)
            <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
                <div class="bg-gradient-to-r from-blue-500/10 via-blue-500/5 to-transparent px-6 py-4 border-b border-primary-100 dark:border-primary-800">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/15 flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-primary-900 dark:text-white">Pencatatan Perangkat</h3>
                            <p class="text-xs text-primary-500 dark:text-primary-400">Langkah 1 — Catat perangkat ditarik dan upload dokumen pendukung</p>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    <form id="formStep1" enctype="multipart/form-data">
                        @csrf
                        <div class="space-y-6">
                            <div>
                                <label class="text-sm font-bold text-primary-700 dark:text-primary-300 mb-3 block">Perangkat Ditarik</label>
                                <div id="perangkat-container" class="space-y-3">
                                    @forelse($step1Perangkat as $index => $item)
                                    <div class="perangkat-row relative border border-primary-200 dark:border-primary-700 rounded-xl p-5 space-y-4 bg-white dark:bg-primary-900">
                                        <button type="button" onclick="hapusPerangkat(this, {{ $index }})" class="absolute top-3 right-3 w-7 h-7 flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400 dark:hover:bg-red-900/40 transition-colors" title="Hapus perangkat">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                        <div class="grid grid-cols-2 gap-4">
                                            <div class="space-y-1">
                                                <label class="text-[13px] font-semibold text-primary-700 dark:text-primary-300">Nama Barang</label>
                                                <select name="perangkat_ditarik[{{$index}}][barang_id]" class="barang-select w-full">
                                                    <option value="">-- Pilih Barang --</option>
                                                    @foreach($barangs as $b)
                                                    <option value="{{ $b->id }}" data-kode="{{ $b->kode_barang }}" {{ $b->id == $item['barang_id'] ? 'selected' : '' }}>{{ $b->nama_barang }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="space-y-1">
                                                <label class="text-[13px] font-semibold text-primary-700 dark:text-primary-300">Kode Barang</label>
                                                <div class="barang-kode-display w-full px-3 py-2 text-xs rounded-lg border border-primary-200 dark:border-primary-700 bg-primary-50 dark:bg-primary-950 text-primary-600 dark:text-primary-300 font-mono">{{ $item['kode'] }}</div>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-2 gap-4">
                                            <div class="space-y-1">
                                                <label class="text-[13px] font-semibold text-primary-700 dark:text-primary-300">Kondisi Barang</label>
                                                <select name="perangkat_ditarik[{{$index}}][kondisi]" class="w-full px-3 py-2 text-xs rounded-lg border border-primary-200 dark:border-primary-700 bg-white dark:bg-primary-900 text-primary-900 dark:text-white">
                                                    <option value="baik" {{ ($item['kondisi'] ?? 'baik') === 'baik' ? 'selected' : '' }}>Baik</option>
                                                    <option value="rusak" {{ ($item['kondisi'] ?? '') === 'rusak' ? 'selected' : '' }}>Rusak</option>
                                                </select>
                                            </div>
                                            <div class="space-y-1">
                                                <label class="text-[13px] font-semibold text-primary-700 dark:text-primary-300">Jumlah Barang</label>
                                                <input type="number" name="perangkat_ditarik[{{$index}}][jumlah]" value="{{ $item['jumlah'] ?? 1 }}" min="1" class="w-full px-3 py-2 text-xs rounded-lg border border-primary-200 dark:border-primary-700 bg-white dark:bg-primary-900 text-primary-900 dark:text-white">
                                            </div>
                                        </div>
                                        <div class="space-y-1">
                                            <label class="text-[13px] font-semibold text-primary-700 dark:text-primary-300">Keterangan <span class="text-primary-400 font-normal">(opsional)</span></label>
                                            <textarea name="perangkat_ditarik[{{$index}}][keterangan]" rows="2" class="w-full px-3 py-2 text-xs rounded-lg border border-primary-200 dark:border-primary-700 bg-white dark:bg-primary-900 text-primary-900 dark:text-white" placeholder="Catatan kondisi perangkat / keterangan lain...">{{ $item['keterangan'] ?? '' }}</textarea>
                                        </div>
                                        <div class="space-y-1">
                                            <label class="text-[13px] font-semibold text-primary-700 dark:text-primary-300">Bukti / Gambar Barang</label>
                                            @php $existingFoto = $existingFotoMap[$item['nama']] ?? null; @endphp
                                            <div class="upload-foto-wrapper relative">
                                                @if($existingFoto)
                                                <div class="upload-foto-preview">
                                                    <div class="flex items-start gap-3 p-3 rounded-lg border border-emerald-200 dark:border-emerald-700 bg-emerald-50/50 dark:bg-emerald-900/20">
                                                        <img src="{{ Storage::url($existingFoto->file) }}" class="w-16 h-16 object-cover rounded-lg border border-primary-200 dark:border-primary-700 shrink-0">
                                                        <div class="flex-1 min-w-0">
                                                            <p class="text-[12px] font-medium text-emerald-700 dark:text-emerald-300 truncate">{{ basename($existingFoto->file) }}</p>
                                                            <div class="flex gap-2 mt-1">
                                                                <label class="text-[11px] text-blue-600 hover:underline cursor-pointer">
                                                                    Ganti
                                                                    <input type="file" name="perangkat_ditarik[{{$index}}][foto]" accept="image/jpeg,image/png,image/jpg" class="upload-foto-input hidden" onchange="if(this.files&&this.files[0]){var p=this.closest('.upload-foto-wrapper').querySelector('.upload-foto-preview');if(p){var r=new FileReader();r.onload=function(e){p.querySelector('img').src=e.target.result;p.querySelector('.upload-foto-name').textContent=this.files[0].name};r.readAsDataURL(this.files[0])}}">
                                                                </label>
                                                                <button type="button" onclick="hapusLampiran({{ $existingFoto->id }})" class="text-[11px] text-red-600 hover:underline">Hapus</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <label class="upload-foto-placeholder hidden">
                                                    <span class="text-[13px] font-medium upload-foto-label">Klik untuk upload gambar</span>
                                                </label>
                                                @else
                                                <label class="upload-foto-placeholder flex items-center gap-3 px-4 py-3 rounded-lg border-2 border-dashed border-blue-300 dark:border-blue-600 bg-blue-50/50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 cursor-pointer hover:bg-blue-100/50 dark:hover:bg-blue-900/30 transition-colors">
                                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/></svg>
                                                    <span class="text-[13px] font-medium upload-foto-label">Klik untuk upload gambar</span>
                                                    <input type="file" name="perangkat_ditarik[{{$index}}][foto]" accept="image/jpeg,image/png,image/jpg" class="upload-foto-input hidden">
                                                </label>
                                                <div class="upload-foto-preview hidden mt-2">
                                                    <div class="flex items-start gap-3 p-3 rounded-lg border border-emerald-200 dark:border-emerald-700 bg-emerald-50/50 dark:bg-emerald-900/20">
                                                        <img src="" class="upload-foto-thumb w-16 h-16 object-cover rounded-lg border border-primary-200 dark:border-primary-700 shrink-0">
                                                        <div class="flex-1 min-w-0">
                                                            <p class="text-[12px] font-medium text-emerald-700 dark:text-emerald-300 truncate upload-foto-name"></p>
                                                            <div class="flex gap-2 mt-1">
                                                                <button type="button" onclick="gantiFoto(this)" class="text-[11px] text-blue-600 hover:underline">Ganti</button>
                                                                <button type="button" onclick="hapusFoto(this)" class="text-[11px] text-red-600 hover:underline">Hapus</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    @empty
                                    <p class="text-[13px] text-primary-400">Tidak ada data barang.</p>
                                    @endforelse
                                </div>
                                <button type="button" onclick="tambahPerangkatManual()" class="mt-2 text-[13px] text-accent hover:underline">+ Tambah Perangkat Lain</button>
                            </div>

                            <div class="space-y-1">
                                <label class="text-[13px] font-semibold text-primary-700 dark:text-primary-300">Bukti Port ODP/OLT</label>
                                @if($existingPortLampiran)
                                <div class="flex items-start gap-3 p-3 rounded-lg border border-emerald-200 dark:border-emerald-700 bg-emerald-50/50 dark:bg-emerald-900/20">
                                    <img src="{{ Storage::url($existingPortLampiran->file) }}" class="w-20 h-20 object-cover rounded-lg border border-primary-200 dark:border-primary-700 shrink-0">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-[12px] font-medium text-emerald-700 dark:text-emerald-300 truncate">{{ basename($existingPortLampiran->file) }}</p>
                                        <div class="flex gap-2 mt-1">
                                            <label class="text-[11px] text-blue-600 hover:underline cursor-pointer">
                                                Ganti
                                                <input type="file" name="port_odp_bukti" accept="image/jpeg,image/png,image/jpg" class="hidden" onchange="if(this.files&&this.files[0]){var p=this.closest('.space-y-1').querySelector('img');if(p){var r=new FileReader();r.onload=function(e){p.src=e.target.result};r.readAsDataURL(this.files[0])}}">
                                            </label>
                                            <button type="button" onclick="hapusLampiran({{ $existingPortLampiran->id }})" class="text-[11px] text-red-600 hover:underline">Hapus</button>
                                        </div>
                                    </div>
                                </div>
                                @else
                                <div class="upload-foto-wrapper relative">
                                    <label class="upload-foto-placeholder flex items-center gap-3 px-4 py-3 rounded-lg border-2 border-dashed border-blue-300 dark:border-blue-600 bg-blue-50/50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 cursor-pointer hover:bg-blue-100/50 dark:hover:bg-blue-900/30 transition-colors">
                                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/></svg>
                                        <span class="text-[13px] font-medium upload-foto-label">Klik untuk upload gambar</span>
                                        <input type="file" name="port_odp_bukti" accept="image/jpeg,image/png,image/jpg" class="upload-foto-input hidden">
                                    </label>
                                    <div class="upload-foto-preview hidden mt-2">
                                        <div class="flex items-start gap-3 p-3 rounded-lg border border-emerald-200 dark:border-emerald-700 bg-emerald-50/50 dark:bg-emerald-900/20">
                                            <img src="" class="upload-foto-thumb w-20 h-20 object-cover rounded-lg border border-primary-200 dark:border-primary-700 shrink-0">
                                            <div class="flex-1 min-w-0">
                                                <p class="text-[12px] font-medium text-emerald-700 dark:text-emerald-300 truncate upload-foto-name"></p>
                                                <div class="flex gap-2 mt-1">
                                                    <button type="button" onclick="gantiFoto(this)" class="text-[11px] text-blue-600 hover:underline">Ganti</button>
                                                    <button type="button" onclick="hapusFoto(this)" class="text-[11px] text-red-600 hover:underline">Hapus</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>

                            <div class="space-y-1">
                                <label class="text-[13px] font-semibold text-primary-700 dark:text-primary-300">Keterangan Port <span class="text-primary-400 font-normal">(opsional)</span></label>
                                <textarea name="keterangan_port" rows="2" class="w-full px-3 py-2 text-xs rounded-lg border border-primary-200 dark:border-primary-700 bg-white dark:bg-primary-900 text-primary-900 dark:text-white" placeholder="Status port ODP/OLT, nomor port, catatan lain..."></textarea>
                            </div>

                            <button type="button" onclick="simpanBarangStep1()" class="w-full px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold shadow-md transition-all text-sm cursor-pointer">
                                Next
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @endif

            {{-- STEP 2: Catatan & Verifikasi --}}
            @if($terminasi->status === 'proses' && $currentStep === 2)
            <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
                <div class="bg-gradient-to-r from-amber-500/10 via-amber-500/5 to-transparent px-6 py-4 border-b border-primary-100 dark:border-primary-800">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-500/15 flex items-center justify-center">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-primary-900 dark:text-white">Catatan & Verifikasi</h3>
                            <p class="text-xs text-primary-500 dark:text-primary-400">Langkah 2 — Catatan hasil penarikan perangkat dan verifikasi</p>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    {{-- Perangkat Ditarik (read-only) --}}
                    <div class="mb-6">
                        <h4 class="text-sm font-bold text-primary-700 dark:text-primary-300 mb-3">Perangkat Ditarik</h4>
                        @if($terminasi->perangkat_ditarik && count($terminasi->perangkat_ditarik) > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-[14px]">
                                <thead>
                                    <tr class="border-b border-primary-100 dark:border-primary-800">
                                        <th class="text-left py-2 text-xs font-bold text-primary-400 uppercase">Nama Perangkat</th>
                                        <th class="text-left py-2 text-xs font-bold text-primary-400 uppercase">Kode</th>
                                        <th class="text-left py-2 text-xs font-bold text-primary-400 uppercase">Jml</th>
                                        <th class="text-left py-2 text-xs font-bold text-primary-400 uppercase">Kondisi</th>
                                        <th class="text-left py-2 text-xs font-bold text-primary-400 uppercase">Milik</th>
                                        <th class="text-left py-2 text-xs font-bold text-primary-400 uppercase">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($terminasi->perangkat_ditarik as $perangkat)
                                    <tr class="border-b border-primary-50 dark:border-primary-800/50">
                                        <td class="py-2 text-primary-900 dark:text-white">{{ $perangkat['nama'] ?? '-' }}</td>
                                        <td class="py-2 text-primary-700 dark:text-primary-300">{{ $perangkat['kode'] ?? '-' }}</td>
                                        <td class="py-2 text-primary-900 dark:text-white">{{ $perangkat['jumlah'] ?? 1 }}</td>
                                        <td class="py-2">
                                            @php $kondisi = $perangkat['kondisi'] ?? ''; @endphp
                                            <span class="font-semibold {{ $kondisi === 'baik' ? 'text-green-600' : ($kondisi === 'rusak' ? 'text-red-600' : 'text-yellow-600') }}">{{ ucfirst($kondisi) ?: '-' }}</span>
                                        </td>
                                        <td class="py-2">
                                            @if(!empty($perangkat['milik_perusahaan']))
                                                <span class="text-[11px] font-bold text-blue-600 bg-blue-50 dark:bg-blue-900/30 px-2 py-0.5 rounded-md">Perusahaan</span>
                                            @else
                                                <span class="text-[11px] text-primary-400">Pelanggan</span>
                                            @endif
                                        </td>
                                        <td class="py-2 text-primary-700 dark:text-primary-300 text-xs max-w-[200px]">{{ $perangkat['keterangan'] ?? '-' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <p class="text-[14px] text-primary-400">Belum ada data perangkat ditarik.</p>
                        @endif
                    </div>

                    {{-- Lampiran Display --}}
                    <div class="mb-6">
                        <h4 class="text-sm font-bold text-primary-700 dark:text-primary-300 mb-3">Lampiran</h4>
                        @if($terminasi->lampirans->count() > 0)
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            @foreach($terminasi->lampirans as $lampiran)
                            <div class="relative group">
                                @if(in_array(pathinfo($lampiran->file, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png']))
                                <img src="{{ Storage::url($lampiran->file) }}" class="w-full h-32 object-cover rounded-xl border border-primary-100 dark:border-primary-800">
                                @else
                                <div class="w-full h-32 flex items-center justify-center bg-primary-50 dark:bg-primary-950 rounded-xl border border-primary-100 dark:border-primary-800">
                                    <svg class="w-8 h-8 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                </div>
                                @endif
                                @if($lampiran->keterangan)
                                <p class="text-xs text-primary-500 mt-1 truncate">{{ $lampiran->keterangan }}</p>
                                @endif
                                <a href="{{ Storage::url($lampiran->file) }}" target="_blank" class="absolute inset-0 rounded-xl hover:bg-black/10 transition-all"></a>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <p class="text-[14px] text-primary-400">Belum ada lampiran.</p>
                        @endif
                    </div>

                    {{-- Form Catatan --}}
                    <form id="formStep2">
                        @csrf
                        <div>
                            <label class="block text-sm font-bold text-primary-700 dark:text-primary-300 mb-1">Catatan <span class="text-primary-400 font-normal">(opsional)</span></label>
                            <textarea name="catatan" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-primary-200 dark:border-primary-700 bg-white dark:bg-primary-900 text-primary-900 dark:text-white text-sm" placeholder="Tulis catatan hasil terminasi...">{{ $terminasi->catatan }}</textarea>
                        </div>

                        <div class="flex gap-3 mt-4">
                            <a href="{{ route('terminasi.show', [$terminasi->id, 'step' => 1]) }}" class="flex-1 px-4 py-3 bg-primary-100 dark:bg-primary-800 hover:bg-primary-200 dark:hover:bg-primary-700 text-primary-700 dark:text-primary-300 rounded-xl font-bold transition-all text-sm text-center cursor-pointer">
                                ← Kembali
                            </a>
                            <button type="button" onclick="nextStep2()" class="flex-1 px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold shadow-md transition-all text-sm cursor-pointer">
                                Selanjutnya
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @endif

            {{-- STEP 3: Finalisasi --}}
            @if($terminasi->status === 'proses' && $currentStep === 3)
            <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
                <div class="bg-gradient-to-r from-emerald-500/10 via-emerald-500/5 to-transparent px-6 py-4 border-b border-primary-100 dark:border-primary-800">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-emerald-500/15 flex items-center justify-center">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-primary-900 dark:text-white">Finalisasi</h3>
                            <p class="text-xs text-primary-500 dark:text-primary-400">Langkah 3 — Konfirmasi akhir dan selesaikan terminasi</p>
                        </div>
                    </div>
                </div>
                <div class="p-6">
                    {{-- Perangkat Ditarik (read-only) --}}
                    <div class="mb-6">
                        <h4 class="text-sm font-bold text-primary-700 dark:text-primary-300 mb-3">Perangkat Ditarik</h4>
                        @if($terminasi->perangkat_ditarik && count($terminasi->perangkat_ditarik) > 0)
                        <div class="overflow-x-auto">
                            <table class="w-full text-[14px]">
                                <thead>
                                    <tr class="border-b border-primary-100 dark:border-primary-800">
                                        <th class="text-left py-2 text-xs font-bold text-primary-400 uppercase">Nama Perangkat</th>
                                        <th class="text-left py-2 text-xs font-bold text-primary-400 uppercase">Kode</th>
                                        <th class="text-left py-2 text-xs font-bold text-primary-400 uppercase">Jml</th>
                                        <th class="text-left py-2 text-xs font-bold text-primary-400 uppercase">Kondisi</th>
                                        <th class="text-left py-2 text-xs font-bold text-primary-400 uppercase">Milik</th>
                                        <th class="text-left py-2 text-xs font-bold text-primary-400 uppercase">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($terminasi->perangkat_ditarik as $perangkat)
                                    <tr class="border-b border-primary-50 dark:border-primary-800/50">
                                        <td class="py-2 text-primary-900 dark:text-white">{{ $perangkat['nama'] ?? '-' }}</td>
                                        <td class="py-2 text-primary-700 dark:text-primary-300">{{ $perangkat['kode'] ?? '-' }}</td>
                                        <td class="py-2 text-primary-900 dark:text-white">{{ $perangkat['jumlah'] ?? 1 }}</td>
                                        <td class="py-2">
                                            @php $kondisi = $perangkat['kondisi'] ?? ''; @endphp
                                            <span class="font-semibold {{ $kondisi === 'baik' ? 'text-green-600' : ($kondisi === 'rusak' ? 'text-red-600' : 'text-yellow-600') }}">{{ ucfirst($kondisi) ?: '-' }}</span>
                                        </td>
                                        <td class="py-2">
                                            @if(!empty($perangkat['milik_perusahaan']))
                                                <span class="text-[11px] font-bold text-blue-600 bg-blue-50 dark:bg-blue-900/30 px-2 py-0.5 rounded-md">Perusahaan</span>
                                            @else
                                                <span class="text-[11px] text-primary-400">Pelanggan</span>
                                            @endif
                                        </td>
                                        <td class="py-2 text-primary-700 dark:text-primary-300 text-xs max-w-[200px]">{{ $perangkat['keterangan'] ?? '-' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <p class="text-[14px] text-primary-400">Belum ada data perangkat ditarik.</p>
                        @endif
                    </div>

                    {{-- Lampiran Display --}}
                    <div class="mb-6">
                        <h4 class="text-sm font-bold text-primary-700 dark:text-primary-300 mb-3">Lampiran</h4>
                        @if($terminasi->lampirans->count() > 0)
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            @foreach($terminasi->lampirans as $lampiran)
                            <div class="relative group">
                                @if(in_array(pathinfo($lampiran->file, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png']))
                                <img src="{{ Storage::url($lampiran->file) }}" class="w-full h-32 object-cover rounded-xl border border-primary-100 dark:border-primary-800">
                                @else
                                <div class="w-full h-32 flex items-center justify-center bg-primary-50 dark:bg-primary-950 rounded-xl border border-primary-100 dark:border-primary-800">
                                    <svg class="w-8 h-8 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                </div>
                                @endif
                                @if($lampiran->keterangan)
                                <p class="text-xs text-primary-500 mt-1 truncate">{{ $lampiran->keterangan }}</p>
                                @endif
                                <a href="{{ Storage::url($lampiran->file) }}" target="_blank" class="absolute inset-0 rounded-xl hover:bg-black/10 transition-all"></a>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <p class="text-[14px] text-primary-400">Belum ada lampiran.</p>
                        @endif
                    </div>

                    {{-- Catatan dari step 2 --}}
                    @if($terminasi->catatan)
                    <div class="mb-6">
                        <h4 class="text-sm font-bold text-primary-700 dark:text-primary-300 mb-3">Catatan</h4>
                        <div class="p-4 rounded-xl bg-primary-50 dark:bg-primary-950 border border-primary-100 dark:border-primary-800">
                            <p class="text-sm text-primary-700 dark:text-primary-300 whitespace-pre-wrap">{{ $terminasi->catatan }}</p>
                        </div>
                    </div>
                    @endif

                    <form id="formSelesai">
                        @csrf
                        <div class="flex gap-3">
                            <a href="{{ route('terminasi.show', [$terminasi->id, 'step' => 2]) }}" class="flex-1 px-4 py-3 bg-primary-100 dark:bg-primary-800 hover:bg-primary-200 dark:hover:bg-primary-700 text-primary-700 dark:text-primary-300 rounded-xl font-bold transition-all text-sm text-center cursor-pointer">
                                ← Kembali
                            </a>
                            <button type="button" onclick="submitSelesai()" class="flex-1 px-4 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold shadow-md transition-all text-sm cursor-pointer">
                                Selesaikan Terminasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @endif

            {{-- Perangkat Ditarik (read-only display for non-proses) --}}
            @if(!($terminasi->status === 'proses' && ($currentStep === 1 || $currentStep === 2 || $currentStep === 3)))
            <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
                <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-4">Perangkat Ditarik</h3>
                @if($terminasi->perangkat_ditarik && count($terminasi->perangkat_ditarik) > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-[14px]">
                        <thead>
                            <tr class="border-b border-primary-100 dark:border-primary-800">
                                <th class="text-left py-2 text-xs font-bold text-primary-400 uppercase">Nama Perangkat</th>
                                <th class="text-left py-2 text-xs font-bold text-primary-400 uppercase">Kode</th>
                                <th class="text-left py-2 text-xs font-bold text-primary-400 uppercase">Jml</th>
                                <th class="text-left py-2 text-xs font-bold text-primary-400 uppercase">Kondisi</th>
                                <th class="text-left py-2 text-xs font-bold text-primary-400 uppercase">Milik</th>
                                <th class="text-left py-2 text-xs font-bold text-primary-400 uppercase">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($terminasi->perangkat_ditarik as $perangkat)
                            <tr class="border-b border-primary-50 dark:border-primary-800/50">
                                <td class="py-2 text-primary-900 dark:text-white">{{ $perangkat['nama'] ?? '-' }}</td>
                                <td class="py-2 text-primary-700 dark:text-primary-300">{{ $perangkat['kode'] ?? '-' }}</td>
                                <td class="py-2 text-primary-900 dark:text-white">{{ $perangkat['jumlah'] ?? 1 }}</td>
                                <td class="py-2">
                                    @php $kondisi = $perangkat['kondisi'] ?? ''; @endphp
                                    <span class="font-semibold {{ $kondisi === 'baik' ? 'text-green-600' : ($kondisi === 'rusak' ? 'text-red-600' : 'text-yellow-600') }}">{{ ucfirst($kondisi) ?: '-' }}</span>
                                </td>
                                <td class="py-2">
                                    @if(!empty($perangkat['milik_perusahaan']))
                                        <span class="text-[11px] font-bold text-blue-600 bg-blue-50 dark:bg-blue-900/30 px-2 py-0.5 rounded-md">Perusahaan</span>
                                    @else
                                        <span class="text-[11px] text-primary-400">Pelanggan</span>
                                    @endif
                                </td>
                                <td class="py-2 text-primary-700 dark:text-primary-300 text-xs max-w-[200px]">{{ $perangkat['keterangan'] ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-[14px] text-primary-400">Belum ada data perangkat ditarik.</p>
                @endif
            </div>
            @endif

            {{-- Lampiran Display (for non-proses) --}}
            @if(!($terminasi->status === 'proses' && ($currentStep === 1 || $currentStep === 2 || $currentStep === 3)))
            <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
                <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-4">Lampiran</h3>
                @if($terminasi->lampirans->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @foreach($terminasi->lampirans as $lampiran)
                    <div class="relative group">
                        @if(in_array(pathinfo($lampiran->file, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png']))
                        <img src="{{ Storage::url($lampiran->file) }}" class="w-full h-32 object-cover rounded-xl border border-primary-100 dark:border-primary-800">
                        @else
                        <div class="w-full h-32 flex items-center justify-center bg-primary-50 dark:bg-primary-950 rounded-xl border border-primary-100 dark:border-primary-800">
                            <svg class="w-8 h-8 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                        </div>
                        @endif
                        @if($lampiran->keterangan)
                        <p class="text-xs text-primary-500 mt-1 truncate">{{ $lampiran->keterangan }}</p>
                        @endif
                        <a href="{{ Storage::url($lampiran->file) }}" target="_blank" class="absolute inset-0 rounded-xl hover:bg-black/10 transition-all"></a>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-[14px] text-primary-400">Belum ada lampiran.</p>
                @endif
            </div>
            @endif
            @if($terminasi->status === 'menunggu_penunjukan_teknisi')
            <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
                <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-4">Aksi</h3>
                <div class="space-y-3">
                    <p class="text-[13px] text-primary-500 dark:text-primary-400">Pilih teknisi dari halaman daftar terminasi.</p>
                    <button onclick="deleteTerminasi()" class="px-4 py-2.5 bg-red-600 text-white rounded-xl font-semibold shadow-md hover:bg-red-700 transition-all text-[13px]">
                        Hapus
                    </button>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function deleteTerminasi() {
        Swal.fire({
            title: 'Hapus Terminasi?',
            text: 'Data akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("terminasi.destroy", $terminasi->id) }}',
                    method: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(res) {
                        if (res.success) {
                            Swal.fire('Berhasil', res.message, 'success').then(function() {
                                window.location.href = '{{ route("terminasi.index") }}';
                            });
                        } else {
                            Swal.fire('Gagal', res.message, 'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Gagal', xhr.responseJSON?.message || 'Terjadi kesalahan', 'error');
                    }
                });
            }
        });
    }

    let manualCounter = {{ count($step1Perangkat) }};
    const barangs = @json($barangs->map(fn($b) => ['id' => $b->id, 'nama_barang' => $b->nama_barang, 'kode_barang' => $b->kode_barang]));

    document.addEventListener('DOMContentLoaded', function() {
        $('.barang-select').select2({
            theme: 'classic',
            width: '100%',
            dropdownAutoWidth: true
        }).on('change', function() {
            var kode = $(this).find(':selected').data('kode') || '';
            $(this).closest('.perangkat-row').find('.barang-kode-display').text(kode);
        });
        initUploadFoto(document);
    });

    function tambahPerangkatManual() {
        var container = document.getElementById('perangkat-container');
        var i = manualCounter++;
        var selectOptions = '<option value="">-- Pilih Barang --</option>';
        barangs.forEach(function(b) {
            selectOptions += `<option value="${b.id}" data-kode="${b.kode_barang}">${b.nama_barang}</option>`;
        });
        var div = document.createElement('div');
        div.className = 'perangkat-row relative border border-primary-200 dark:border-primary-700 rounded-xl p-5 space-y-4 bg-white dark:bg-primary-900';
        div.innerHTML = `
            <button type="button" onclick="hapusPerangkat(this, -1)" class="absolute top-3 right-3 w-7 h-7 flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400 dark:hover:bg-red-900/40 transition-colors" title="Hapus perangkat">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="text-[13px] font-semibold text-primary-700 dark:text-primary-300">Nama Barang</label>
                    <select name="perangkat_ditarik[${i}][barang_id]" class="barang-select w-full">
                        ${selectOptions}
                    </select>
                </div>
                <div class="space-y-1">
                    <label class="text-[13px] font-semibold text-primary-700 dark:text-primary-300">Kode Barang</label>
                    <div class="barang-kode-display w-full px-3 py-2 text-xs rounded-lg border border-primary-200 dark:border-primary-700 bg-primary-50 dark:bg-primary-950 text-primary-600 dark:text-primary-300 font-mono"></div>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="text-[13px] font-semibold text-primary-700 dark:text-primary-300">Kondisi Barang</label>
                    <select name="perangkat_ditarik[${i}][kondisi]" class="w-full px-3 py-2 text-xs rounded-lg border border-primary-200 dark:border-primary-700 bg-white dark:bg-primary-900 text-primary-900 dark:text-white">
                        <option value="baik">Baik</option>
                        <option value="rusak">Rusak</option>
                    </select>
                </div>
                <div class="space-y-1">
                    <label class="text-[13px] font-semibold text-primary-700 dark:text-primary-300">Jumlah Barang</label>
                    <input type="number" name="perangkat_ditarik[${i}][jumlah]" value="1" min="1" class="w-full px-3 py-2 text-xs rounded-lg border border-primary-200 dark:border-primary-700 bg-white dark:bg-primary-900 text-primary-900 dark:text-white">
                </div>
            </div>
            <div class="space-y-1">
                <label class="text-[13px] font-semibold text-primary-700 dark:text-primary-300">Keterangan <span class="text-primary-400 font-normal">(opsional)</span></label>
                <textarea name="perangkat_ditarik[${i}][keterangan]" rows="2" class="w-full px-3 py-2 text-xs rounded-lg border border-primary-200 dark:border-primary-700 bg-white dark:bg-primary-900 text-primary-900 dark:text-white" placeholder="Catatan kondisi perangkat / keterangan lain..."></textarea>
            </div>
            <div class="space-y-1">
                <label class="text-[13px] font-semibold text-primary-700 dark:text-primary-300">Bukti / Gambar Barang</label>
                <div class="upload-foto-wrapper relative">
                    <label class="upload-foto-placeholder flex items-center gap-3 px-4 py-3 rounded-lg border-2 border-dashed border-blue-300 dark:border-blue-600 bg-blue-50/50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 cursor-pointer hover:bg-blue-100/50 dark:hover:bg-blue-900/30 transition-colors">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/></svg>
                        <span class="text-[13px] font-medium upload-foto-label">Klik untuk upload gambar</span>
                        <input type="file" name="perangkat_ditarik[${i}][foto]" accept="image/jpeg,image/png,image/jpg" class="upload-foto-input hidden">
                    </label>
                    <div class="upload-foto-preview hidden mt-2">
                        <div class="flex items-start gap-3 p-3 rounded-lg border border-emerald-200 dark:border-emerald-700 bg-emerald-50/50 dark:bg-emerald-900/20">
                            <img src="" class="upload-foto-thumb w-16 h-16 object-cover rounded-lg border border-primary-200 dark:border-primary-700 shrink-0">
                            <div class="flex-1 min-w-0">
                                <p class="text-[12px] font-medium text-emerald-700 dark:text-emerald-300 truncate upload-foto-name"></p>
                                <div class="flex gap-2 mt-1">
                                    <button type="button" onclick="gantiFoto(this)" class="text-[11px] text-blue-600 hover:underline">Ganti</button>
                                    <button type="button" onclick="hapusFoto(this)" class="text-[11px] text-red-600 hover:underline">Hapus</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        container.appendChild(div);
        $(div).find('.barang-select').select2({
            theme: 'classic',
            width: '100%',
            dropdownAutoWidth: true
        }).on('change', function() {
            var kode = $(this).find(':selected').data('kode') || '';
            $(this).closest('.perangkat-row').find('.barang-kode-display').text(kode);
        });
        initUploadFoto(div);
    }

    function hapusPerangkat(btn, index) {
        var row = btn.closest('.perangkat-row');
        if (index < 0) {
            row.remove();
            return;
        }
        Swal.fire({
            title: 'Hapus Perangkat?',
            text: 'Perangkat ini akan dihapus dari daftar.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("terminasi.hapus_perangkat", ["id" => $terminasi->id, "index" => "__INDEX__"]) }}'.replace('__INDEX__', index),
                    method: 'POST',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(res) {
                        if (res.success) {
                            row.remove();
                        } else {
                            Swal.fire('Gagal', res.message, 'error');
                        }
                    },
                    error: function(xhr) {
                        var msg = 'Terjadi kesalahan';
                        if (xhr.responseJSON && xhr.responseJSON.message) msg = xhr.responseJSON.message;
                        Swal.fire('Gagal', msg, 'error');
                    }
                });
            }
        });
    }

    function initUploadFoto(container) {
        $(container).find('.upload-foto-input').on('change', function() {
            var file = this.files && this.files[0];
            var wrapper = $(this).closest('.upload-foto-wrapper');
            var placeholder = wrapper.find('.upload-foto-placeholder');
            var preview = wrapper.find('.upload-foto-preview');

            if (file) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    preview.find('.upload-foto-thumb').attr('src', e.target.result);
                    preview.find('.upload-foto-name').text(file.name);
                    placeholder.addClass('hidden');
                    preview.removeClass('hidden');
                };
                reader.readAsDataURL(file);
            } else {
                placeholder.removeClass('hidden');
                preview.addClass('hidden');
                preview.find('.upload-foto-thumb').attr('src', '');
                preview.find('.upload-foto-name').text('');
            }
        });
    }

    function gantiFoto(btn) {
        var wrapper = $(btn).closest('.upload-foto-wrapper');
        wrapper.find('.upload-foto-input').val('').trigger('click');
    }

    function hapusFoto(btn) {
        var wrapper = $(btn).closest('.upload-foto-wrapper');
        wrapper.find('.upload-foto-input').val('');
        wrapper.find('.upload-foto-placeholder').removeClass('hidden');
        wrapper.find('.upload-foto-preview').addClass('hidden');
        wrapper.find('.upload-foto-thumb').attr('src', '');
        wrapper.find('.upload-foto-name').text('');
    }

    function simpanBarangStep1() {
        Swal.fire({
            title: 'Simpan Data Barang?',
            text: 'Data perangkat ditarik akan disimpan. Anda bisa melanjutkan ke langkah berikutnya.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2563eb',
            confirmButtonText: 'Ya, Lanjutkan',
            cancelButtonText: 'Batal',
        }).then((result) => {
            if (result.isConfirmed) {
                var form = document.getElementById('formStep1');
                var formData = new FormData(form);

                $.ajax({
                    url: '{{ route("terminasi.simpan_barang", $terminasi->id) }}',
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(res) {
                        if (res.success) {
                            Swal.fire('Berhasil', res.message, 'success').then(function() {
                                window.location.href = res.redirect;
                            });
                        } else {
                            Swal.fire('Gagal', res.message, 'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Gagal', xhr.responseJSON?.message || 'Terjadi kesalahan', 'error');
                    }
                });
            }
        });
    }



    function hapusLampiran(lampiranId) {
        Swal.fire({
            title: 'Hapus Lampiran?',
            text: 'File akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/terminasi/lampiran/' + lampiranId,
                    method: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(res) {
                        if (res.success) {
                            Swal.fire('Berhasil', res.message, 'success').then(function() {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Gagal', res.message, 'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Gagal', xhr.responseJSON?.message || 'Terjadi kesalahan', 'error');
                    }
                });
            }
        });
    }

    function nextStep2() {
        Swal.fire({
            title: 'Simpan Catatan?',
            text: 'Catatan akan disimpan dan Anda akan melanjutkan ke finalisasi.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#2563eb',
            confirmButtonText: 'Ya, Lanjutkan',
            cancelButtonText: 'Batal',
        }).then((result) => {
            if (result.isConfirmed) {
                var form = document.getElementById('formStep2');
                var formData = new FormData(form);

                $.ajax({
                    url: '{{ route("terminasi.simpan_catatan", $terminasi->id) }}',
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(res) {
                        if (res.success) {
                            Swal.fire('Berhasil', res.message, 'success').then(function() {
                                window.location.href = res.redirect;
                            });
                        } else {
                            Swal.fire('Gagal', res.message, 'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Gagal', xhr.responseJSON?.message || 'Terjadi kesalahan', 'error');
                    }
                });
            }
        });
    }

    function submitSelesai() {
        Swal.fire({
            title: 'Selesaikan Terminasi?',
            text: 'Perangkat milik perusahaan akan dikembalikan ke stok. Status pelanggan akan diubah menjadi TERMINATE.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#059669',
            confirmButtonText: 'Ya, Selesai',
            cancelButtonText: 'Batal',
        }).then((result) => {
            if (result.isConfirmed) {
                var form = document.getElementById('formSelesai');
                var formData = new FormData(form);

                $.ajax({
                    url: '{{ route("terminasi.selesai", $terminasi->id) }}',
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(res) {
                        if (res.success) {
                            Swal.fire('Berhasil', res.message, 'success').then(function() {
                                window.location.href = '{{ route("terminasi.index") }}';
                            });
                        } else {
                            Swal.fire('Gagal', res.message, 'error');
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Gagal', xhr.responseJSON?.message || 'Terjadi kesalahan', 'error');
                    }
                });
            }
        });
    }
</script>
@endpush
