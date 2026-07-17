@extends('layouts.app')

@section('title', 'Detail WO Survei - ' . $wo->nomor_wo)

@section('content')
<div class="flex flex-col gap-6">
    {{-- Header --}}
    <div class="flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <a href="{{ route('wo_survei.index') }}" class="text-primary-400 hover:text-primary-600 dark:hover:text-white transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-primary-900 dark:text-white tracking-tight">Work Order Survei</h1>
                <p class="text-sm text-primary-500 dark:text-primary-400 mt-1">{{ $wo->nomor_wo }}</p>
            </div>
        </div>
    </div>

    {{-- Stepper (4 steps) - Sembunyikan saat pengisian survei --}}
    @if($wo->status !== 'menunggu_teknisi')
        @php
            $steps = ['Isi Survei', 'NOC', 'Kepala Cabang', 'Selesai'];
            $mainCurrentStep = match($wo->status) {
                'menunggu_penunjukan_teknisi' => 0,
                'menunggu_teknisi' => 0,
                'menunggu_noc' => 1,
                'menunggu_konfirmasi_kepala_cabang' => 2,
                'selesai' => 3,
                default => 0,
            };
        @endphp
        <div class="bg-white dark:bg-primary-900 p-6 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm">
            <div class="flex items-center justify-between">
                @foreach($steps as $index => $step)
                    <div class="flex items-center {{ $index < count($steps) - 1 ? 'flex-1' : '' }}">
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-bold {{ $index <= $mainCurrentStep ? 'bg-accent text-white' : 'bg-primary-100 dark:bg-primary-800 text-primary-400' }}">
                                @if($index < $mainCurrentStep)
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                @else
                                    {{ $index + 1 }}
                                @endif
                            </div>
                            <span class="text-[11px] mt-1 font-semibold {{ $index <= $mainCurrentStep ? 'text-accent' : 'text-primary-400' }} text-center whitespace-nowrap">{{ $step }}</span>
                        </div>
                        @if($index < count($steps) - 1)
                            <div class="flex-1 h-0.5 mx-2 {{ $index < $mainCurrentStep ? 'bg-accent' : 'bg-primary-100 dark:bg-primary-800' }}"></div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Stepper Detail untuk Pengisian Survei (hanya saat menunggu_teknisi) --}}
    @if($wo->status === 'menunggu_teknisi')
        @php
            $detailSteps = ['Isi Lampiran', 'Isi Barang', 'Catatan', 'Selesai'];
            $detailCurrentStep = $currentStep - 1;
            if (!empty($wo->jam_selesai)) {
                $detailCurrentStep = 3;
            }
        @endphp
        
        <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-xl border border-blue-100 dark:border-blue-800">
            <p class="text-xs font-semibold text-blue-600 dark:text-blue-400 mb-3">Progres Pengisian Survei:</p>
            <div class="flex items-center justify-between">
                @foreach($detailSteps as $index => $step)
                    <div class="flex items-center {{ $index < count($detailSteps) - 1 ? 'flex-1' : '' }}">
                        <div class="flex flex-col items-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold {{ $index <= $detailCurrentStep ? 'bg-blue-500 text-white' : 'bg-primary-100 dark:bg-primary-800 text-primary-400' }}">
                                @if($index < $detailCurrentStep)
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                @else
                                    {{ $index + 1 }}
                                @endif
                            </div>
                            <span class="text-[10px] mt-1 font-semibold {{ $index <= $detailCurrentStep ? 'text-blue-600 dark:text-blue-400' : 'text-primary-400' }} text-center whitespace-nowrap">{{ $step }}</span>
                        </div>
                        @if($index < count($detailSteps) - 1)
                            <div class="flex-1 h-0.5 mx-2 {{ $index < $detailCurrentStep ? 'bg-blue-500' : 'bg-primary-100 dark:bg-primary-800' }}"></div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Pelanggan Card --}}
    <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
        <div class="bg-gradient-to-r from-accent/10 via-accent/5 to-transparent px-6 py-4 border-b border-primary-100 dark:border-primary-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-accent/15 flex items-center justify-center">
                    <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-primary-900 dark:text-white">Pelanggan</h3>
                    <p class="text-xs text-primary-500 dark:text-primary-400">{{ $wo->pelanggan->kode_pelanggan_corporate ?? '-' }}</p>
                </div>
            </div>
        </div>
        <div class="px-6 py-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-4">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-primary-400 dark:text-primary-500 uppercase tracking-wide">Nama Perusahaan</p>
                        <p class="text-sm font-bold text-primary-900 dark:text-white mt-0.5">{{ $wo->pelanggan->nama_corporate ?? '-' }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-primary-400 dark:text-primary-500 uppercase tracking-wide">Kontak Person</p>
                        <p class="text-sm font-bold text-primary-900 dark:text-white mt-0.5">{{ $wo->pelanggan->kontak_corporate ?? '-' }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg bg-purple-50 dark:bg-purple-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-primary-400 dark:text-primary-500 uppercase tracking-wide">Email</p>
                        <p class="text-sm font-bold text-primary-900 dark:text-white mt-0.5">{{ $wo->pelanggan->email_corporate ?? '-' }}</p>
                    </div>
                </div>
                <div class="flex items-start gap-3 sm:col-span-2 lg:col-span-3">
                    <div class="w-8 h-8 rounded-lg bg-amber-50 dark:bg-amber-900/30 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold text-primary-400 dark:text-primary-500 uppercase tracking-wide">Alamat</p>
                        <p class="text-sm font-bold text-primary-900 dark:text-white mt-0.5">{{ $wo->pelanggan->alamat_corporate ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Status: menunggu_penunjukan_teknisi --}}
    @if($wo->status === 'menunggu_penunjukan_teknisi')
        <div class="bg-white dark:bg-primary-900 p-8 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm text-center">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-yellow-50 dark:bg-yellow-900/20 flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <h3 class="text-lg font-bold text-primary-900 dark:text-white mb-1">Menunggu Penunjukan Teknisi</h3>
            <p class="text-sm text-primary-500 dark:text-primary-400 mb-6">Silakan kembali ke halaman utama untuk memilih teknisi yang akan melakukan survei.</p>
            <a href="{{ route('wo_survei.index') }}" class="inline-flex items-center gap-2 px-6 py-2.5 text-[14px] font-bold text-white bg-accent hover:bg-opacity-90 rounded-lg shadow-md transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Kembali
            </a>
        </div>

    {{-- Status: menunggu_teknisi — Sequential Steps --}}
    @elseif($wo->status === 'menunggu_teknisi')

        {{-- Step 1: Lampiran --}}
        @if($currentStep == 1)
            {{-- Lampiran Form --}}
            <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-gradient-to-r from-blue-50/50 to-transparent dark:from-blue-900/10">
                    <div class="flex items-center justify-between mb-2">
                        <div>
                            <h3 class="text-lg font-bold text-primary-900 dark:text-white flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" /></svg>
                                </div>
                                Langkah 1 — Lampiran Survei
                            </h3>
                            <p class="text-xs text-primary-500 dark:text-primary-400 mt-1 ml-10">Upload foto atau dokumen pendukung survei (format: JPG, PNG, PDF)</p>
                        </div>
                        <button type="button" onclick="addLampiranRow()" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-[13px] font-semibold transition-all shadow-sm hover:shadow-md flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                            Tambah Lampiran
                        </button>
                    </div>
                </div>
                <div class="p-6 bg-blue-50/30 dark:bg-blue-950/10">
                    <form id="lampiranForm">
                        @csrf
                        <div id="lampiranContainer" class="space-y-4">
                            @if($lampiransGrouped->count() > 0)
                                @foreach($lampiransGrouped as $jenis => $lampiranGroup)
                                <div class="lampiran-row bg-white dark:bg-primary-900 rounded-xl border-2 border-blue-100 dark:border-blue-900/50 shadow-sm hover:shadow-md hover:border-blue-300 dark:hover:border-blue-800 transition-all p-5" data-row-id="row_existing_{{ $loop->index }}">
                                    <div class="flex items-start gap-4">
                                        <div class="flex-1 space-y-4">
                                            <div>
                                                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2 flex items-center gap-2">
                                                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                                                    Jenis Lampiran <span class="text-red-500">*</span>
                                                </label>
                                                <input type="text" name="lampiran_jenis[]" value="{{ $jenis }}" class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[14px] text-primary-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Contoh: Foto Gedung Depan, Denah Lokasi" required>
                                            </div>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                <div>
                                                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2 flex items-center gap-2">
                                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                                        File Gambar <span class="text-red-500">*</span>
                                                    </label>
                                                    @foreach($lampiranGroup as $lampiran)
                                                        @if($lampiran->file)
                                                            <div class="file-preview-strip flex items-center gap-2 mb-2 p-2 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                                                                @if(Str::endsWith(strtolower($lampiran->file), ['.jpg', '.jpeg', '.png', '.gif', '.webp']))
                                                                    <img src="{{ asset('storage/' . $lampiran->file) }}" alt="" class="w-10 h-10 rounded object-cover flex-shrink-0">
                                                                @else
                                                                    <div class="w-10 h-10 rounded bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center flex-shrink-0">
                                                                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                                                    </div>
                                                                @endif
                                                                <div class="flex-1 min-w-0">
                                                                    <p class="text-xs text-primary-600 dark:text-primary-400 truncate">{{ basename($lampiran->file) }}</p>
                                                                    <a href="{{ asset('storage/' . $lampiran->file) }}" target="_blank" class="text-[11px] text-accent hover:underline">Lihat file</a>
                                                                </div>
                                                                <button type="button" onclick="removeExistingFile(this)" class="p-1.5 text-red-400 hover:text-white hover:bg-red-500 rounded-lg transition-all flex-shrink-0" title="Hapus file ini">
                                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                                                </button>
                                                            </div>
                                                            <input type="hidden" name="lampiran_existing_file[{{ $loop->parent->index }}][]" value="{{ $lampiran->file }}">
                                                        @endif
                                                    @endforeach
                                                    <input type="file" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" onchange="previewImages(this, 'row_existing_{{ $loop->index }}')" multiple class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[13px] text-primary-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white file:cursor-pointer file:hover:bg-blue-700 file:transition-colors">
                                                    <p class="text-[11px] text-primary-400 mt-1.5">Format: JPG, PNG, GIF, WEBP (max 10MB per file)</p>
                                                    <div class="image-preview-container mt-3 flex flex-wrap gap-3"></div>
                                                </div>
                                                <div>
                                                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2 flex items-center gap-2">
                                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" /></svg>
                                                        Keterangan
                                                    </label>
                                                    <input type="text" name="lampiran_keterangan[]" value="{{ $lampiranGroup->first()->keterangan ?? '' }}" class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[14px] text-primary-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Deskripsi tambahan (opsional)">
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" onclick="removeLampiranRow(this)" class="mt-8 p-2.5 text-red-500 hover:text-white hover:bg-red-500 rounded-lg transition-all flex-shrink-0" title="Hapus baris">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <div class="lampiran-row bg-white dark:bg-primary-900 rounded-xl border-2 border-blue-100 dark:border-blue-900/50 shadow-sm hover:shadow-md hover:border-blue-300 dark:hover:border-blue-800 transition-all p-5" data-row-id="row_initial_0">
                                    <div class="flex items-start gap-4">
                                        <div class="flex-1 space-y-4">
                                            <div>
                                                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2 flex items-center gap-2">
                                                    <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                                                    Jenis Lampiran <span class="text-red-500">*</span>
                                                </label>
                                                <input type="text" name="lampiran_jenis[]" class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[14px] text-primary-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Contoh: Foto Gedung Depan, Denah Lokasi" required>
                                            </div>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                <div>
                                                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2 flex items-center gap-2">
                                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                                        File Gambar <span class="text-red-500">*</span>
                                                    </label>
                                                    <input type="file" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" onchange="previewImages(this, 'row_initial_0')" multiple class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[13px] text-primary-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white file:cursor-pointer file:hover:bg-blue-700 file:transition-colors" required>
                                                    <p class="text-[11px] text-primary-400 mt-1.5">Format: JPG, PNG, GIF, WEBP (max 10MB per file)</p>
                                                    <div class="image-preview-container mt-3 flex flex-wrap gap-3"></div>
                                                </div>
                                                <div>
                                                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2 flex items-center gap-2">
                                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" /></svg>
                                                        Keterangan
                                                    </label>
                                                    <input type="text" name="lampiran_keterangan[]" class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[14px] text-primary-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Deskripsi tambahan (opsional)">
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" onclick="removeLampiranRow(this)" class="mt-8 p-2.5 text-red-500 hover:text-white hover:bg-red-500 rounded-lg transition-all flex-shrink-0" title="Hapus baris">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="flex justify-end gap-3 mt-6">
                            <a href="{{ route('wo_survei.index') }}" class="px-6 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors">Kembali</a>
                            <button type="button" onclick="saveLampiran()" id="btnSaveLampiran" class="px-8 py-3 text-[15px] font-bold text-white bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 rounded-lg shadow-lg hover:shadow-xl transition-all cursor-pointer flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                Simpan Lampiran
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        {{-- Step 2: Barang --}}
        @if($currentStep == 2)
            {{-- Barang Form --}}
            <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden mt-6">
                <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-gradient-to-r from-amber-50/50 to-transparent dark:from-amber-900/10">
                    <div class="flex items-center justify-between mb-2">
                        <div>
                            <h3 class="text-lg font-bold text-primary-900 dark:text-white flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-amber-100 dark:bg-amber-900/30 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                                </div>
                                Langkah 2 — Survei Barang
                            </h3>
                            <p class="text-xs text-primary-500 dark:text-primary-400 mt-1 ml-10">Pilih barang yang dibutuhkan untuk survei ini</p>
                        </div>
                        <button type="button" onclick="addBarangRow()" class="px-4 py-2.5 bg-amber-600 hover:bg-amber-700 text-white rounded-lg text-[13px] font-semibold transition-all shadow-sm hover:shadow-md flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                            Tambah Barang
                        </button>
                    </div>
                </div>
                <div class="p-6 bg-amber-50/30 dark:bg-amber-950/10">
                    <form id="barangForm">
                        @csrf
                        <div id="barangContainer" class="space-y-4">
                            @if($wo->barangs->count() > 0)
                                @foreach($wo->barangs as $barangItem)
                                <div class="barang-row bg-white dark:bg-primary-900 rounded-xl border-2 border-amber-100 dark:border-amber-900/50 shadow-sm hover:shadow-md hover:border-amber-300 dark:hover:border-amber-800 transition-all p-5">
                                    <div class="flex items-start gap-4">
                                        <div class="flex-1 space-y-4">
                                            <div>
                                                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2 flex items-center gap-2">
                                                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                                                    Nama Barang <span class="text-red-500">*</span>
                                                </label>
                                                <select name="barang_id[]" class="barang-select w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[14px] text-primary-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all" required>
                                                    <option value="">-- Pilih Barang --</option>
                                                    @foreach($barangs as $b)
                                                        <option value="{{ $b->id }}" {{ $b->id == $barangItem->barang_id ? 'selected' : '' }}>{{ $b->nama_barang }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                <div>
                                                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2 flex items-center gap-2">
                                                        <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" /></svg>
                                                        Jumlah <span class="text-red-500">*</span>
                                                    </label>
                                                    <input type="number" name="jumlah[]" min="0" value="{{ $barangItem->jumlah }}" class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[14px] text-primary-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all" placeholder="Masukkan jumlah" required>
                                                </div>
                                                <div>
                                                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2 flex items-center gap-2">
                                                        <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" /></svg>
                                                        Keterangan
                                                    </label>
                                                    <input type="text" name="keterangan[]" value="{{ $barangItem->keterangan ?? '' }}" class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[14px] text-primary-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all" placeholder="Keterangan barang (opsional)">
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" onclick="removeBarangRow(this)" class="mt-8 p-2.5 text-red-500 hover:text-white hover:bg-red-500 rounded-lg transition-all flex-shrink-0" title="Hapus baris">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </div>
                                </div>
                                @endforeach
                            @else
                                <div class="barang-row bg-white dark:bg-primary-900 rounded-xl border-2 border-amber-100 dark:border-amber-900/50 shadow-sm hover:shadow-md hover:border-amber-300 dark:hover:border-amber-800 transition-all p-5">
                                    <div class="flex items-start gap-4">
                                        <div class="flex-1 space-y-4">
                                            <div>
                                                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2 flex items-center gap-2">
                                                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                                                    Nama Barang <span class="text-red-500">*</span>
                                                </label>
                                                <select name="barang_id[]" class="barang-select w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[14px] text-primary-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all" required>
                                                    <option value="">-- Pilih Barang --</option>
                                                    @foreach($barangs as $b)
                                                        <option value="{{ $b->id }}">{{ $b->nama_barang }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                <div>
                                                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2 flex items-center gap-2">
                                                        <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" /></svg>
                                                        Jumlah <span class="text-red-500">*</span>
                                                    </label>
                                                    <input type="number" name="jumlah[]" min="0" class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[14px] text-primary-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all" placeholder="Masukkan jumlah" required>
                                                </div>
                                                <div>
                                                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2 flex items-center gap-2">
                                                        <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" /></svg>
                                                        Keterangan
                                                    </label>
                                                    <input type="text" name="keterangan[]" class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[14px] text-primary-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all" placeholder="Keterangan barang (opsional)">
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" onclick="removeBarangRow(this)" class="mt-8 p-2.5 text-red-500 hover:text-white hover:bg-red-500 rounded-lg transition-all flex-shrink-0" title="Hapus baris">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="flex justify-end gap-3 mt-6">
                            <a href="?step=1" class="px-6 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors">Kembali</a>
                            <button type="button" onclick="saveBarang()" id="btnSaveBarang" class="px-8 py-3 text-[15px] font-bold text-white bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-700 hover:to-amber-800 rounded-lg shadow-lg hover:shadow-xl transition-all cursor-pointer flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                Simpan Barang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        {{-- Step 3: Catatan & Submit --}}
        @if($currentStep == 3)
            <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden mt-6">
                <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-gradient-to-r from-emerald-50/50 to-transparent dark:from-emerald-900/10">
                    <div>
                        <h3 class="text-lg font-bold text-primary-900 dark:text-white flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center">
                                <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                            </div>
                            Langkah 3 — Catatan & Submit Survei
                        </h3>
                        <p class="text-xs text-primary-500 dark:text-primary-400 mt-1 ml-10">Tambahkan catatan survei jika diperlukan, lalu submit untuk melanjutkan ke NOC</p>
                    </div>
                </div>
                <div class="p-6 bg-emerald-50/30 dark:bg-emerald-950/10">
                    <form id="catatanForm" enctype="multipart/form-data">
                        @csrf
                        <div class="bg-white dark:bg-primary-900 rounded-xl border-2 border-emerald-100 dark:border-emerald-900/50 shadow-sm p-5">
                            <div>
                                <label for="catatan" class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                    Catatan Survei <span class="text-primary-400 font-normal text-[12px]">(opsional)</span>
                                </label>
                                <textarea name="catatan" id="catatan" rows="6" class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[14px] text-primary-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all resize-none" placeholder="Tulis catatan hasil survei... (misal: kondisi lokasi, catatan khusus, rekomendasi, dll)">{{ $wo->catatan }}</textarea>
                                <p class="text-[11px] text-primary-400 mt-2">Catatan akan membantu tim NOC dan Kepala Cabang dalam proses approval</p>
                            </div>
                        </div>
                        <div class="flex justify-end gap-3 mt-6">
                            <a href="?step=2" class="px-6 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors">Kembali</a>
                            <button type="button" onclick="submitSurvei()" id="btnSubmitSurvei" class="px-8 py-3 text-[15px] font-bold text-white bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-700 hover:to-emerald-800 rounded-lg shadow-lg hover:shadow-xl transition-all cursor-pointer flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                Submit Survei
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

    {{-- Status: menunggu_noc --}}
    @elseif($wo->status === 'menunggu_noc')
        {{-- Lampiran --}}
        <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-gradient-to-r from-blue-50/50 to-transparent dark:from-blue-900/10 flex items-center justify-between">
                <h3 class="text-lg font-bold text-primary-900 dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" /></svg>
                    Lampiran
                </h3>
                <button type="button" onclick="openModalAddLampiran()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-[13px] font-semibold transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                    Tambah Data
                </button>
            </div>
            <div class="p-6 space-y-6">
                @if($lampiransGrouped->count() > 0)
                    @foreach($lampiransGrouped as $jenisLampiran => $lampirans)
                        <div class="lampiran-group">
                            <div class="flex items-center gap-2 mb-3">
                                <div class="w-7 h-7 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                                </div>
                                <h4 class="text-[15px] font-bold text-primary-900 dark:text-white">{{ $jenisLampiran }}</h4>
                                <span class="px-2 py-0.5 text-[11px] font-semibold bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 rounded-full">{{ $lampirans->count() }} file</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                                @foreach($lampirans as $lampiran)
                                    <div class="flex items-start gap-2 p-3 bg-primary-50 dark:bg-primary-950 rounded-lg border border-primary-100 dark:border-primary-800">
                                        @if($lampiran->file && Str::endsWith(strtolower($lampiran->file), ['.jpg', '.jpeg', '.png', '.gif', '.webp']))
                                            <img src="{{ asset('storage/' . $lampiran->file) }}" alt="{{ $jenisLampiran }}" class="w-16 h-16 rounded object-cover flex-shrink-0">
                                        @else
                                            <div class="w-16 h-16 rounded bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center flex-shrink-0">
                                                <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                            </div>
                                        @endif
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center gap-2 mb-1">
                                                @if($lampiran->source === 'noc')
                                                    <span class="px-2 py-0.5 text-[10px] font-semibold bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 rounded-full flex-shrink-0">NOC</span>
                                                @else
                                                    <span class="px-2 py-0.5 text-[10px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 rounded-full flex-shrink-0">Survei</span>
                                                @endif
                                                @if($lampiran->keterangan)
                                                    <p class="text-xs font-medium text-primary-700 dark:text-primary-300 truncate">{{ $lampiran->keterangan }}</p>
                                                @endif
                                            </div>
                                            @if($lampiran->file)
                                                <a href="{{ asset('storage/' . $lampiran->file) }}" target="_blank" class="text-xs text-accent hover:underline inline-flex items-center gap-1 mt-1">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                                                    Lihat File
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-8 text-primary-400 dark:text-primary-500 text-sm">
                        <svg class="w-12 h-12 mx-auto mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        Belum ada lampiran. Klik "Tambah Data" untuk menambahkan.
                    </div>
                @endif
            </div>
        </div>

        {{-- Barang Survei --}}
        <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-gradient-to-r from-amber-50/50 to-transparent dark:from-amber-900/10 flex items-center justify-between">
                <h3 class="text-lg font-bold text-primary-900 dark:text-white flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                    Barang Survei
                </h3>
                <button type="button" onclick="toggleFormAddBarang()" class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg text-[13px] font-semibold transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                    Tambah Data
                </button>
            </div>
            <div class="p-6 bg-amber-50/30 dark:bg-amber-950/10 space-y-4">
                {{-- Form Inline Tambah Barang --}}
                <div id="formAddBarang" class="hidden bg-white dark:bg-primary-900 rounded-xl border-2 border-amber-200 dark:border-amber-800 p-5">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2">Nama Barang <span class="text-red-500">*</span></label>
                            <select id="addBarangId" class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[14px]">
                                <option value="">-- Pilih Barang --</option>
                                @foreach($barangs as $b)
                                    <option value="{{ $b->id }}">{{ $b->nama_barang }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2">Jumlah <span class="text-red-500">*</span></label>
                            <input type="number" id="addBarangJumlah" min="1" value="1" class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[14px]">
                        </div>
                        <div>
                            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2">Keterangan</label>
                            <input type="text" id="addBarangKeterangan" class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[14px]" placeholder="Opsional">
                        </div>
                    </div>
                    <div class="flex justify-end gap-2 mt-4">
                        <button type="button" onclick="toggleFormAddBarang()" class="px-4 py-2 text-[13px] font-bold text-primary-600 hover:bg-primary-100 rounded-lg transition-colors">Batal</button>
                        <button type="button" onclick="submitAddBarang()" class="px-6 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg text-[13px] font-bold transition-all">Simpan</button>
                    </div>
                </div>

                {{-- Daftar Barang --}}
                <div id="nocBarangList">
                    @if($wo->barangs->count() > 0)
                        @foreach($wo->barangs as $barangItem)
                            <div class="barang-item flex items-center gap-4 p-4 bg-white dark:bg-primary-900 rounded-lg border border-primary-200 dark:border-primary-700" data-barang-id="{{ $barangItem->id }}" data-barang-master-id="{{ $barangItem->barang_id }}">
                                <div class="flex-1 min-w-0">
                                    <p class="text-[15px] font-bold text-primary-900 dark:text-white">{{ $barangItem->barang->nama_barang ?? '-' }}</p>
                                    @if($barangItem->keterangan)
                                        <p class="text-[13px] text-primary-600 dark:text-primary-400">{{ $barangItem->keterangan }}</p>
                                    @endif
                                    <div class="flex items-center gap-3 mt-1">
                                        @if($barangItem->created_by)
                                            <span class="text-[11px] text-primary-400 dark:text-primary-500">Created By: <span class="font-semibold text-primary-600 dark:text-primary-300">{{ $barangItem->created_by }}</span></span>
                                        @endif
                                        @if($barangItem->updated_by)
                                            <span class="text-[11px] text-primary-400 dark:text-primary-500">Updated By: <span class="font-semibold text-amber-600 dark:text-amber-400">{{ $barangItem->updated_by }}</span></span>
                                        @endif
                                    </div>
                                </div>
                                <div class="qty-display flex-shrink-0 min-w-[80px]" style="text-align:center">
                                    <p class="text-[11px] text-primary-500 dark:text-primary-400 uppercase tracking-wide font-semibold mb-0.5">Jumlah</p>
                                    <p class="text-xl font-bold text-amber-600 dark:text-amber-400 barang-jumlah">{{ $barangItem->jumlah }}</p>
                                </div>
                                <div class="qty-edit hidden flex-shrink-0">
                                    <input type="number" min="1" value="{{ $barangItem->jumlah }}" class="w-20 px-3 py-2 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[14px] text-center font-bold edit-jumlah-input">
                                </div>
                                <div class="flex gap-1 flex-shrink-0">
                                    <button type="button" onclick="toggleEditBarang(this)" class="edit-btn p-2 text-amber-600 hover:text-white hover:bg-amber-500 rounded-lg transition-all" title="Edit Qty">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                    </button>
                                    <button type="button" onclick="saveEditBarang(this)" class="save-btn hidden p-2 text-green-600 hover:text-white hover:bg-green-500 rounded-lg transition-all" title="Simpan">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    </button>
                                    <button type="button" onclick="cancelEditBarang(this)" class="cancel-btn hidden p-2 text-gray-500 hover:text-white hover:bg-gray-400 rounded-lg transition-all" title="Batal">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                    </button>
                                    <button type="button" onclick="deleteBarangItem(this)" class="p-2 text-red-500 hover:text-white hover:bg-red-500 rounded-lg transition-all" title="Hapus">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-8 text-primary-400 dark:text-primary-500 text-sm">
                            <svg class="w-12 h-12 mx-auto mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                            Belum ada barang. Klik "Tambah Data" untuk menambahkan.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        @if($wo->catatan || true)
            <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-gradient-to-r from-slate-50/50 to-transparent dark:from-slate-900/10">
                    <h3 class="text-lg font-bold text-primary-900 dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        Catatan
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    @if($wo->catatan)
                        <div class="flex items-start gap-3 p-3 bg-primary-50 dark:bg-primary-950 rounded-lg border border-primary-100 dark:border-primary-800">
                            <span class="px-2 py-0.5 text-[11px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 rounded-full flex-shrink-0 mt-0.5">Survei</span>
                            <p class="text-sm text-primary-700 dark:text-primary-300 whitespace-pre-wrap">{{ $wo->catatan }}</p>
                        </div>
                    @endif
                    <div class="flex items-start gap-3 p-3 bg-primary-50 dark:bg-primary-950 rounded-lg border border-primary-100 dark:border-primary-800">
                        <span class="px-2 py-0.5 text-[11px] font-semibold bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 rounded-full flex-shrink-0 mt-0.5">NOC</span>
                        <textarea id="catatanNocInput" class="flex-1 min-w-0 px-3 py-2 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-lg text-[14px] text-primary-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all resize-none" rows="3" placeholder="Tulis catatan NOC di sini...">{{ $wo->catatan_noc ?? '' }}</textarea>
                    </div>
                </div>
            </div>
        @endif

        <div class="flex justify-end gap-3">
            <a href="{{ route('wo_survei.index') }}" class="px-6 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors">Kembali</a>
            <button type="button" onclick="submitNocKonfirmasi()" id="btnSubmitNoc" class="px-6 py-2.5 text-[14px] font-bold text-white bg-green-500 hover:bg-green-600 rounded-lg shadow-md transition-colors cursor-pointer">Konfirmasi NOC</button>
        </div>

        {{-- Modal Tambah Lampiran --}}
        <div id="modalAddLampiran" class="fixed inset-0 z-50 hidden">
            <div class="absolute inset-0 bg-black/50" onclick="closeModalAddLampiran()"></div>
            <div class="absolute inset-4 sm:inset-auto sm:top-1/2 sm:left-1/2 sm:-translate-x-1/2 sm:-translate-y-1/2 sm:w-full sm:max-w-lg bg-white dark:bg-primary-900 rounded-2xl shadow-xl flex flex-col max-h-[90vh]">
                <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-primary-900 dark:text-white">Tambah Lampiran Baru</h3>
                    <button type="button" onclick="closeModalAddLampiran()" class="p-2 text-primary-400 hover:text-primary-600 rounded-lg hover:bg-primary-100 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <div class="p-6 overflow-y-auto flex-1">
                    <form id="formModalLampiran" enctype="multipart/form-data">
                        @csrf
                        <div class="space-y-4">
                            <div>
                                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2">Jenis Lampiran <span class="text-red-500">*</span></label>
                                <input type="text" name="noc_lampiran_jenis[]" class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[14px]" placeholder="Contoh: Foto Tambahan" required>
                            </div>
                            <div>
                                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2">File Gambar <span class="text-red-500">*</span></label>
                                <input type="file" name="noc_lampiran_file[]" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" onchange="previewModalImages(this)" multiple class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[13px] file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white file:cursor-pointer file:hover:bg-blue-700" required>
                                <p class="text-[11px] text-primary-400 mt-1.5">Format: JPG, PNG, GIF, WEBP (max 10MB per file)</p>
                                <div id="modalImagePreview" class="mt-3 flex flex-wrap gap-3"></div>
                            </div>
                            <div>
                                <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2">Keterangan</label>
                                <input type="text" name="noc_lampiran_keterangan[]" class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[14px]" placeholder="Deskripsi tambahan (opsional)">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="px-6 py-4 border-t border-primary-100 dark:border-primary-800 flex justify-end gap-2">
                    <button type="button" onclick="closeModalAddLampiran()" class="px-4 py-2 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors">Batal</button>
                    <button type="button" onclick="submitModalLampiran()" id="btnSubmitModalLampiran" class="px-6 py-2.5 text-[14px] font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-md transition-colors cursor-pointer">Simpan</button>
                </div>
            </div>
        </div>

    {{-- Status: menunggu_konfirmasi_kepala_cabang --}}
    @elseif($wo->status === 'menunggu_konfirmasi_kepala_cabang')
        @if($lampiransGrouped->count() > 0)
            <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-gradient-to-r from-blue-50/50 to-transparent dark:from-blue-900/10">
                    <h3 class="text-lg font-bold text-primary-900 dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" /></svg>
                        Lampiran
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    @foreach($lampiransGrouped as $jenisLampiran => $lampirans)
                        <div class="lampiran-group">
                            <div class="flex items-center gap-2 mb-3">
                                <div class="w-6 h-6 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3 h-3 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                                </div>
                                <h4 class="text-sm font-bold text-primary-900 dark:text-white">{{ $jenisLampiran }}</h4>
                                <span class="text-xs text-primary-400 dark:text-primary-500">({{ $lampirans->count() }} file)</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 ml-8">
                                @foreach($lampirans as $lampiran)
                                    <div class="flex items-start gap-2 p-3 bg-primary-50 dark:bg-primary-950 rounded-lg border border-primary-100 dark:border-primary-800">
                                        @if($lampiran->file && Str::endsWith(strtolower($lampiran->file), ['.jpg', '.jpeg', '.png', '.gif', '.webp']))
                                            <img src="{{ asset('storage/' . $lampiran->file) }}" alt="{{ $jenisLampiran }}" class="w-16 h-16 rounded object-cover flex-shrink-0">
                                        @else
                                            <div class="w-16 h-16 rounded bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center flex-shrink-0">
                                                <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                            </div>
                                        @endif
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center gap-2 mb-1">
                                                @if($lampiran->source === 'noc')
                                                    <span class="px-2 py-0.5 text-[10px] font-semibold bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 rounded-full flex-shrink-0">NOC</span>
                                                @else
                                                    <span class="px-2 py-0.5 text-[10px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 rounded-full flex-shrink-0">Survei</span>
                                                @endif
                                                @if($lampiran->keterangan)
                                                    <p class="text-xs font-medium text-primary-700 dark:text-primary-300 truncate">{{ $lampiran->keterangan }}</p>
                                                @endif
                                            </div>
                                            @if($lampiran->file)
                                                <a href="{{ asset('storage/' . $lampiran->file) }}" target="_blank" class="text-xs text-accent hover:underline inline-flex items-center gap-1 mt-1">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                                                    Lihat File
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($wo->barangs->count() > 0)
            <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-gradient-to-r from-blue-50/50 to-transparent dark:from-blue-900/10">
                    <h3 class="text-lg font-bold text-primary-900 dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                        Survei Barang
                    </h3>
                </div>
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider border-b border-primary-100 dark:border-primary-800">
                                    <th class="py-3 px-4">No</th>
                                    <th class="py-3 px-4">Nama Barang</th>
                                    <th class="py-3 px-4">Keterangan</th>
                                    <th class="py-3 px-4 text-center">Jumlah</th>
                                    <th class="py-3 px-4">Created By</th>
                                    <th class="py-3 px-4">Updated By</th>
                                </tr>
                            </thead>
                            <tbody class="text-[14px] text-primary-700 dark:text-primary-300">
                                @foreach($wo->barangs as $index => $barangItem)
                                    <tr class="border-b border-primary-50 dark:border-primary-800">
                                        <td class="py-3 px-4 font-semibold">{{ $index + 1 }}</td>
                                        <td class="py-3 px-4 font-semibold">{{ $barangItem->barang->nama_barang ?? '-' }}</td>
                                        <td class="py-3 px-4">{{ $barangItem->keterangan ?? '-' }}</td>
                                        <td class="py-3 px-4 text-center font-semibold">{{ $barangItem->jumlah }}</td>
                                        <td class="py-3 px-4 text-sm">{{ $barangItem->created_by ?? '-' }}</td>
                                        <td class="py-3 px-4 text-sm">{{ $barangItem->updated_by ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        @if($wo->catatan || $wo->catatan_noc)
            <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-gradient-to-r from-slate-50/50 to-transparent dark:from-slate-900/10">
                    <h3 class="text-lg font-bold text-primary-900 dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        Catatan
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    @if($wo->catatan)
                        <div class="flex items-start gap-3 p-3 bg-primary-50 dark:bg-primary-950 rounded-lg border border-primary-100 dark:border-primary-800">
                            <span class="px-2 py-0.5 text-[11px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 rounded-full flex-shrink-0 mt-0.5">Survei</span>
                            <p class="text-sm text-primary-700 dark:text-primary-300 whitespace-pre-wrap">{{ $wo->catatan }}</p>
                        </div>
                    @endif
                    @if($wo->catatan_noc)
                        <div class="flex items-start gap-3 p-3 bg-primary-50 dark:bg-primary-950 rounded-lg border border-primary-100 dark:border-primary-800">
                            <span class="px-2 py-0.5 text-[11px] font-semibold bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 rounded-full flex-shrink-0 mt-0.5">NOC</span>
                            <p class="text-sm text-primary-700 dark:text-primary-300 whitespace-pre-wrap">{{ $wo->catatan_noc }}</p>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <div class="flex justify-end gap-3">
            <a href="{{ route('wo_survei.index') }}" class="px-6 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors">Kembali</a>
            <button type="button" onclick="submitApproved()" id="btnSubmitApproved" class="px-6 py-2.5 text-[14px] font-bold text-white bg-green-500 hover:bg-green-600 rounded-lg shadow-md transition-colors cursor-pointer">Approve</button>
        </div>

    {{-- Status: selesai --}}
    @elseif($wo->status === 'selesai')
        <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-gradient-to-r from-green-50/50 to-transparent dark:from-green-900/10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-green-100 dark:bg-green-900/30 flex items-center justify-center">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-primary-900 dark:text-white">Work Order Selesai</h3>
                        <p class="text-xs text-green-600 dark:text-green-400 font-semibold">Semua proses telah selesai dan di-approve</p>
                    </div>
                </div>
            </div>
        </div>

        @if($wo->lampirans->count() > 0)
            <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800">
                    <h3 class="text-lg font-bold text-primary-900 dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" /></svg>
                        Lampiran
                    </h3>
                </div>
                <div class="p-6 space-y-2">
                    @foreach($wo->lampirans as $lampiran)
                        <div class="flex items-center gap-3 p-3 bg-primary-50 dark:bg-primary-950 rounded-xl">
                            <div class="w-8 h-8 rounded-lg bg-primary-100 dark:bg-primary-800 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center gap-2">
                                    @if($lampiran->source === 'noc')
                                        <span class="px-2 py-0.5 text-[10px] font-semibold bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 rounded-full flex-shrink-0">NOC</span>
                                    @else
                                        <span class="px-2 py-0.5 text-[10px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 rounded-full flex-shrink-0">Survei</span>
                                    @endif
                                    <span class="text-sm font-semibold text-primary-900 dark:text-white">{{ $lampiran->jenis_lampiran }}</span>
                                    @if($lampiran->keterangan)
                                        <span class="text-xs text-primary-400 dark:text-primary-500">- {{ $lampiran->keterangan }}</span>
                                    @endif
                                </div>
                            </div>
                            @if($lampiran->file)
                                <a href="{{ Storage::disk('public')->url($lampiran->file) }}" target="_blank" class="text-xs text-accent hover:underline flex-shrink-0">Lihat File</a>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if($wo->barangs->count() > 0)
            <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800">
                    <h3 class="text-lg font-bold text-primary-900 dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                        Survei Barang
                    </h3>
                </div>
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="text-xs font-bold text-primary-400 dark:text-primary-500 uppercase tracking-wider border-b border-primary-100 dark:border-primary-800">
                                    <th class="py-3 px-4">No</th>
                                    <th class="py-3 px-4">Nama Barang</th>
                                    <th class="py-3 px-4">Keterangan</th>
                                    <th class="py-3 px-4 text-center">Jumlah</th>
                                    <th class="py-3 px-4">Created By</th>
                                    <th class="py-3 px-4">Updated By</th>
                                </tr>
                            </thead>
                            <tbody class="text-[14px] text-primary-700 dark:text-primary-300">
                                @foreach($wo->barangs as $index => $barangItem)
                                    <tr class="border-b border-primary-50 dark:border-primary-800">
                                        <td class="py-3 px-4 font-semibold">{{ $index + 1 }}</td>
                                        <td class="py-3 px-4 font-semibold">{{ $barangItem->barang->nama_barang ?? '-' }}</td>
                                        <td class="py-3 px-4">{{ $barangItem->keterangan ?? '-' }}</td>
                                        <td class="py-3 px-4 text-center font-semibold">{{ $barangItem->jumlah }}</td>
                                        <td class="py-3 px-4 text-sm">{{ $barangItem->created_by ?? '-' }}</td>
                                        <td class="py-3 px-4 text-sm">{{ $barangItem->updated_by ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        @if($wo->catatan || $wo->catatan_noc)
            <div class="bg-white dark:bg-primary-900 rounded-2xl border border-primary-100 dark:border-primary-800 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-primary-100 dark:border-primary-800 bg-gradient-to-r from-slate-50/50 to-transparent dark:from-slate-900/10">
                    <h3 class="text-lg font-bold text-primary-900 dark:text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                        Catatan
                    </h3>
                </div>
                <div class="p-6 space-y-4">
                    @if($wo->catatan)
                        <div class="flex items-start gap-3 p-3 bg-primary-50 dark:bg-primary-950 rounded-lg border border-primary-100 dark:border-primary-800">
                            <span class="px-2 py-0.5 text-[11px] font-semibold bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 rounded-full flex-shrink-0 mt-0.5">Survei</span>
                            <p class="text-sm text-primary-700 dark:text-primary-300 whitespace-pre-wrap">{{ $wo->catatan }}</p>
                        </div>
                    @endif
                    @if($wo->catatan_noc)
                        <div class="flex items-start gap-3 p-3 bg-primary-50 dark:bg-primary-950 rounded-lg border border-primary-100 dark:border-primary-800">
                            <span class="px-2 py-0.5 text-[11px] font-semibold bg-emerald-100 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 rounded-full flex-shrink-0 mt-0.5">NOC</span>
                            <p class="text-sm text-primary-700 dark:text-primary-300 whitespace-pre-wrap">{{ $wo->catatan_noc }}</p>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <div class="flex justify-end">
            <a href="{{ route('wo_survei.index') }}" class="px-6 py-2.5 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-lg transition-colors">Kembali</a>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    const barangList = @json($barangs);
    const satuanList = @json($satuans);
    const selectedFilesMap = new Map();
    let lampiranRowCounter = 0;

    function initSelect2ForElement(el) {
        $(el).select2({
            theme: 'default',
            placeholder: '-- Pilih --',
            allowClear: true,
            width: '100%'
        });
    }

    function initBarangSelect2() {
        document.querySelectorAll('.barang-select').forEach(function(el) {
            if (!$(el).data('select2')) {
                initSelect2ForElement(el);
            }
        });
        document.querySelectorAll('.satuan-select').forEach(function(el) {
            if (!$(el).data('select2')) {
                initSelect2ForElement(el);
            }
        });
    }

    $(document).ready(function() {
        initBarangSelect2();
        selectedFilesMap.set('row_initial_0', []);
    });

    // Lampiran
    function addLampiranRow() {
        lampiranRowCounter++;
        const rowId = `row_${Date.now()}_${lampiranRowCounter}`;
        const container = document.getElementById('lampiranContainer');
        const row = document.createElement('div');
        row.className = 'lampiran-row bg-white dark:bg-primary-900 rounded-xl border-2 border-blue-100 dark:border-blue-900/50 shadow-sm hover:shadow-md hover:border-blue-300 dark:hover:border-blue-800 transition-all p-5';
        row.setAttribute('data-row-id', rowId);
        row.innerHTML = `
            <div class="flex items-start gap-4">
                <div class="flex-1 space-y-4">
                    <div>
                        <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                            Jenis Lampiran <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="lampiran_jenis[]" class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[14px] text-primary-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Contoh: Foto Gedung Depan, Denah Lokasi" required>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                File Gambar <span class="text-red-500">*</span>
                            </label>
                            <input type="file" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp" onchange="previewImages(this, '${rowId}')" multiple class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[13px] text-primary-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white file:cursor-pointer file:hover:bg-blue-700 file:transition-colors" required>
                            <p class="text-[11px] text-primary-400 mt-1.5">Format: JPG, PNG, GIF, WEBP (max 10MB per file)</p>
                            <div class="image-preview-container mt-3 flex flex-wrap gap-3"></div>
                        </div>
                        <div>
                            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" /></svg>
                                Keterangan
                            </label>
                            <input type="text" name="lampiran_keterangan[]" class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[14px] text-primary-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all" placeholder="Deskripsi tambahan (opsional)">
                        </div>
                    </div>
                </div>
                <button type="button" onclick="removeLampiranRow(this)" class="mt-8 p-2.5 text-red-500 hover:text-white hover:bg-red-500 rounded-lg transition-all flex-shrink-0" title="Hapus baris">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                </button>
            </div>
        `;
        container.appendChild(row);
        selectedFilesMap.set(rowId, []);
    }

    function removeLampiranRow(btn) {
        const rows = document.querySelectorAll('.lampiran-row');
        if (rows.length > 1) {
            const row = btn.closest('.lampiran-row');
            const rowId = row.getAttribute('data-row-id');
            if (rowId && selectedFilesMap.has(rowId)) {
                selectedFilesMap.delete(rowId);
            }
            row.remove();
        }
    }

    function removeExistingFile(btn) {
        const row = btn.closest('.lampiran-row');
        if (!row) return;
        const strip = btn.closest('.file-preview-strip');
        if (!strip) return;

        const link = strip.querySelector('a[href*="storage/"]');
        const filePath = link ? link.getAttribute('href').split('/storage/')[1] : null;

        if (filePath) {
            const allHidden = row.querySelectorAll('input[name^="lampiran_existing_file"]');
            allHidden.forEach(hidden => {
                if (hidden.value === filePath) hidden.remove();
            });
        }

        strip.remove();

        const remaining = row.querySelectorAll('.file-preview-strip');
        const remainingHidden = row.querySelectorAll('input[name^="lampiran_existing_file"]');
        if (remaining.length === 0 && remainingHidden.length === 0) {
            const fileInput = row.querySelector('input[type="file"]');
            if (fileInput) fileInput.setAttribute('required', 'required');
        }

        const note = row.querySelector('.file-removed-note');
        if (!note) {
            const p = document.createElement('p');
            p.className = 'file-removed-note text-[11px] text-red-500 mt-1.5 font-semibold';
            p.textContent = 'File lama akan dihapus saat disimpan';
            const fileInput = row.querySelector('input[type="file"]');
            if (fileInput && fileInput.nextElementSibling) {
                fileInput.parentNode.insertBefore(p, fileInput.nextElementSibling.nextSibling);
            } else if (fileInput) {
                fileInput.parentNode.appendChild(p);
            }
        }
    }

    function previewImages(input, rowId) {
        if (!rowId) {
            const row = input.closest('.lampiran-row');
            rowId = row.getAttribute('data-row-id');
        }
        
        const container = input.closest('.lampiran-row').querySelector('.image-preview-container');
        if (!container) return;
        
        if (!selectedFilesMap.has(rowId)) {
            selectedFilesMap.set(rowId, []);
        }
        
        if (input.files && input.files.length > 0) {
            const existingFiles = selectedFilesMap.get(rowId);
            Array.from(input.files).forEach(file => {
                existingFiles.push(file);
            });
            selectedFilesMap.set(rowId, existingFiles);
        }
        
        input.value = '';
        
        renderPreviews(rowId, container);
    }
    
    function renderPreviews(rowId, container) {
        container.innerHTML = '';
        const files = selectedFilesMap.get(rowId) || [];
        
        files.forEach((file, index) => {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.createElement('div');
                    preview.className = 'relative group rounded-lg overflow-hidden';
                    preview.innerHTML = `
                        <img src="${e.target.result}" 
                             class="w-32 h-32 object-cover rounded-lg border-2 border-blue-300 dark:border-blue-600 hover:border-blue-400 dark:hover:border-blue-500 transition-all shadow-md"
                             alt="Preview ${index + 1}">
                        <button type="button" onclick="removeFileFromPreview('${rowId}', ${index})" class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-red-600 transition-all shadow-lg z-10" title="Hapus preview">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                        <div class="absolute bottom-0 inset-x-0 bg-gradient-to-t from-black bg-opacity-80 to-transparent text-white text-[10px] px-2 py-1 rounded-b-lg">
                            ${file.name}
                        </div>
                    `;
                    container.appendChild(preview);
                };
                reader.readAsDataURL(file);
            }
        });
    }
    
    function removeFileFromPreview(rowId, fileIndex) {
        const files = selectedFilesMap.get(rowId) || [];
        files.splice(fileIndex, 1);
        selectedFilesMap.set(rowId, files);
        
        const row = document.querySelector(`[data-row-id="${rowId}"]`);
        if (row) {
            const container = row.querySelector('.image-preview-container');
            if (container) {
                renderPreviews(rowId, container);
            }
        }
    }

    function saveLampiran() {
        const btnSubmit = document.getElementById('btnSaveLampiran');
        const formData = new FormData();
        
        formData.append('_token', document.querySelector('input[name="_token"]').value);
        
        const rows = document.querySelectorAll('.lampiran-row');
        let rowIndex = 0;
        
        rows.forEach(row => {
            const rowId = row.getAttribute('data-row-id');
            const jenisInput = row.querySelector('input[name="lampiran_jenis[]"]');
            const keteranganInput = row.querySelector('input[name="lampiran_keterangan[]"]');
            
            if (jenisInput && jenisInput.value) {
                formData.append('lampiran_jenis[]', jenisInput.value);
                formData.append('lampiran_keterangan[]', keteranganInput ? keteranganInput.value : '');
                
                const files = selectedFilesMap.get(rowId) || [];
                if (files.length > 0) {
                    files.forEach(file => {
                        formData.append(`lampiran_file[${rowIndex}][]`, file);
                    });
                }

                const existingHiddenInputs = row.querySelectorAll('input[name^="lampiran_existing_file"]');
                existingHiddenInputs.forEach(hidden => {
                    formData.append(`lampiran_existing_file[${rowIndex}][]`, hidden.value);
                });

                rowIndex++;
            }
        });
        
        btnSubmit.disabled = true;
        btnSubmit.textContent = 'Menyimpan...';
        $.ajax({
            url: "{{ route('wo_survei.store_lampiran', $wo->id) }}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: response.message, confirmButtonColor: '#10b981', confirmButtonText: 'OK', timer: 3000, timerProgressBar: true }).then(() => { window.location.href = "{{ route('wo_survei.show', $wo->id) }}?step=2"; });
                }
            },
            error: function(xhr) {
                const message = xhr.responseJSON?.message || 'Terjadi kesalahan saat menyimpan lampiran';
                Swal.fire({ icon: 'error', title: 'Oops...', text: message, confirmButtonColor: '#ef4444', confirmButtonText: 'OK' });
            },
            complete: function() {
                btnSubmit.disabled = false;
                btnSubmit.textContent = 'Simpan Lampiran';
            }
        });
    }

    // Barang
    function addBarangRow() {
        const container = document.getElementById('barangContainer');
        let barangOpts = '<option value="">-- Pilih Barang --</option>';
        barangList.forEach(function(b) { barangOpts += `<option value="${b.id}">${b.nama_barang}</option>`; });

        const row = document.createElement('div');
        row.className = 'barang-row bg-white dark:bg-primary-900 rounded-xl border-2 border-amber-100 dark:border-amber-900/50 shadow-sm hover:shadow-md hover:border-amber-300 dark:hover:border-amber-800 transition-all p-5';
        row.innerHTML = `
            <div class="flex items-start gap-4">
                <div class="flex-1 space-y-4">
                    <div>
                        <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                            Nama Barang <span class="text-red-500">*</span>
                        </label>
                        <select name="barang_id[]" class="barang-select w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[14px] text-primary-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all" required>${barangOpts}</select>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" /></svg>
                                Jumlah <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="jumlah[]" min="0" class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[14px] text-primary-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all" placeholder="Masukkan jumlah" required>
                        </div>
                        <div>
                            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" /></svg>
                                Keterangan
                            </label>
                            <input type="text" name="keterangan[]" class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-lg text-[14px] text-primary-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all" placeholder="Keterangan barang (opsional)">
                        </div>
                    </div>
                </div>
                <button type="button" onclick="removeBarangRow(this)" class="mt-8 p-2.5 text-red-500 hover:text-white hover:bg-red-500 rounded-lg transition-all flex-shrink-0" title="Hapus baris">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                </button>
            </div>
        `;
        container.appendChild(row);
        initBarangSelect2();
    }

    function removeBarangRow(btn) {
        const rows = document.querySelectorAll('.barang-row');
        if (rows.length > 1) {
            const rowEl = btn.closest('.barang-row');
            $(rowEl).find('.barang-select').select2('destroy');
            $(rowEl).find('.satuan-select').select2('destroy');
            rowEl.remove();
        }
    }

    function saveBarang() {
        const form = document.getElementById('barangForm');
        
        // Frontend validation
        const rows = form.querySelectorAll('.barang-row');
        let valid = true;
        let selectedCount = 0;
        
        rows.forEach(row => {
            const barangSelect = row.querySelector('.barang-select');
            const jumlahInput = row.querySelector('input[name="jumlah[]"]');
            
            const barangVal = $(barangSelect).val();
            const jumlahVal = jumlahInput ? jumlahInput.value.trim() : '';
            
            if (barangVal) {
                selectedCount++;
                if (!jumlahVal || parseInt(jumlahVal) <= 0) {
                    valid = false;
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan',
                        text: 'Jumlah barang harus lebih besar dari 0!',
                        confirmButtonColor: '#f59e0b',
                        confirmButtonText: 'OK'
                    });
                }
            } else {
                valid = false;
                Swal.fire({
                    icon: 'warning',
                    title: 'Peringatan',
                    text: 'Harap pilih barang terlebih dahulu!',
                    confirmButtonColor: '#f59e0b',
                    confirmButtonText: 'OK'
                });
            }
        });
        
        if (!valid) {
            return;
        }
        
        if (selectedCount === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan',
                text: 'Harap pilih minimal satu barang!',
                confirmButtonColor: '#f59e0b',
                confirmButtonText: 'OK'
            });
            return;
        }

        const btnSubmit = document.getElementById('btnSaveBarang');
        const formData = new FormData(form);
        btnSubmit.disabled = true;
        btnSubmit.textContent = 'Menyimpan...';
        $.ajax({
            url: "{{ route('wo_survei.store_barang', $wo->id) }}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: response.message, confirmButtonColor: '#10b981', confirmButtonText: 'OK', timer: 3000, timerProgressBar: true }).then(() => { window.location.href = "{{ route('wo_survei.show', $wo->id) }}?step=3"; });
                }
            },
            error: function(xhr) {
                let message = 'Terjadi kesalahan saat menyimpan barang';
                if (xhr.responseJSON?.errors) {
                    const errors = xhr.responseJSON.errors;
                    message = Object.values(errors).map(err => err.join('<br>')).join('<br>');
                } else if (xhr.responseJSON?.message) {
                    message = xhr.responseJSON.message;
                }
                Swal.fire({ 
                    icon: 'error', 
                    title: 'Validasi Gagal', 
                    html: message, 
                    confirmButtonColor: '#ef4444', 
                    confirmButtonText: 'OK' 
                });
            },
            complete: function() {
                btnSubmit.disabled = false;
                btnSubmit.textContent = 'Simpan Barang';
            }
        });
    }

    // Submit Survei
    function submitSurvei() {
        const form = document.getElementById('catatanForm');
        const btnSubmit = document.getElementById('btnSubmitSurvei');
        const formData = new FormData(form);
        
        // Auto-fill jam_selesai with current time
        const now = new Date();
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const jam_selesai = hours + ':' + minutes;
        formData.append('jam_selesai', jam_selesai);
        
        btnSubmit.disabled = true;
        btnSubmit.textContent = 'Menyimpan...';
        $.ajax({
            url: "{{ route('wo_survei.submit_survei', $wo->id) }}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: response.message, confirmButtonColor: '#10b981', confirmButtonText: 'OK', timer: 3000, timerProgressBar: true }).then(() => { window.location.href = "{{ route('wo_survei.index') }}"; });
                }
            },
            error: function(xhr) {
                const message = xhr.responseJSON?.message || 'Terjadi kesalahan saat menyimpan data';
                Swal.fire({ icon: 'error', title: 'Oops...', text: message, confirmButtonColor: '#ef4444', confirmButtonText: 'OK' });
            },
            complete: function() {
                btnSubmit.disabled = false;
                btnSubmit.textContent = 'Submit Survei';
            }
        });
    }

    // NOC Konfirmasi
    function enableNocEditMode() {
        document.getElementById('nocReadSection').classList.add('hidden');
        document.getElementById('nocEditSection').classList.remove('hidden');
        
        const existingBarangs = @json($wo->barangs ?? []);
        const container = document.getElementById('nocBarangContainer');
        container.innerHTML = '';
        
        existingBarangs.forEach(function(item) {
            addNocBarangRowWithData(item.barang_id, item.jumlah, item.keterangan);
        });
        
        if (existingBarangs.length === 0) {
            addNocBarangRow();
        }
    }
    
    // === NOC Functions ===
    // Modal Lampiran
    function openModalAddLampiran() {
        document.getElementById('modalAddLampiran').classList.remove('hidden');
        document.getElementById('modalImagePreview').innerHTML = '';
        const form = document.getElementById('formModalLampiran');
        form.reset();
    }

    function closeModalAddLampiran() {
        document.getElementById('modalAddLampiran').classList.add('hidden');
    }

    function previewModalImages(input) {
        const container = document.getElementById('modalImagePreview');
        container.innerHTML = '';
        if (input.files) {
            Array.from(input.files).forEach(function(file) {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const div = document.createElement('div');
                        div.className = 'relative w-16 h-16';
                        div.innerHTML = '<img src="' + e.target.result + '" class="w-16 h-16 rounded object-cover"><button type="button" onclick="this.parentElement.remove()" class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white rounded-full text-xs flex items-center justify-center hover:bg-red-600">&times;</button>';
                        container.appendChild(div);
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    }

    function submitModalLampiran() {
        const form = document.getElementById('formModalLampiran');
        const formData = new FormData(form);
        const btnSubmit = document.getElementById('btnSubmitModalLampiran');

        if (!formData.get('noc_lampiran_jenis[]')) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Jenis lampiran wajib diisi', confirmButtonColor: '#f59e0b', confirmButtonText: 'OK' });
            return;
        }

        btnSubmit.disabled = true;
        btnSubmit.textContent = 'Menyimpan...';

        $.ajax({
            url: "{{ route('wo_survei.add_lampiran', $wo->id) }}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: response.message, confirmButtonColor: '#10b981', confirmButtonText: 'OK', timer: 3000, timerProgressBar: true }).then(() => { window.location.reload(); });
                }
            },
            error: function(xhr) {
                const message = xhr.responseJSON?.message || 'Terjadi kesalahan';
                Swal.fire({ icon: 'error', title: 'Oops...', text: message, confirmButtonColor: '#ef4444', confirmButtonText: 'OK' });
            },
            complete: function() {
                btnSubmit.disabled = false;
                btnSubmit.textContent = 'Simpan';
            }
        });
    }

    // Barang CRUD
    function toggleFormAddBarang() {
        const form = document.getElementById('formAddBarang');
        form.classList.toggle('hidden');
        if (!form.classList.contains('hidden')) {
            document.getElementById('addBarangId').value = '';
            document.getElementById('addBarangJumlah').value = '1';
            document.getElementById('addBarangKeterangan').value = '';
        }
    }

    function submitAddBarang() {
        const barangId = document.getElementById('addBarangId').value;
        const jumlah = document.getElementById('addBarangJumlah').value;
        const keterangan = document.getElementById('addBarangKeterangan').value;

        if (!barangId) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Pilih barang terlebih dahulu', confirmButtonColor: '#f59e0b', confirmButtonText: 'OK' });
            return;
        }

        $.ajax({
            url: "{{ route('wo_survei.add_barang', $wo->id) }}",
            type: 'POST',
            data: { _token: "{{ csrf_token() }}", barang_id: barangId, jumlah: jumlah, keterangan: keterangan },
            success: function(response) {
                if (response.success) {
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: response.message, confirmButtonColor: '#10b981', confirmButtonText: 'OK', timer: 3000, timerProgressBar: true }).then(() => { window.location.reload(); });
                }
            },
            error: function(xhr) {
                const message = xhr.responseJSON?.message || 'Terjadi kesalahan';
                Swal.fire({ icon: 'error', title: 'Oops...', text: message, confirmButtonColor: '#ef4444', confirmButtonText: 'OK' });
            }
        });
    }

    function toggleEditBarang(btn) {
        const item = btn.closest('.barang-item');
        item.querySelector('.qty-display').classList.add('hidden');
        item.querySelector('.qty-edit').classList.remove('hidden');
        item.querySelector('.edit-btn').classList.add('hidden');
        item.querySelector('.save-btn').classList.remove('hidden');
        item.querySelector('.cancel-btn').classList.remove('hidden');
    }

    function cancelEditBarang(btn) {
        const item = btn.closest('.barang-item');
        const originalQty = item.querySelector('.barang-jumlah').textContent;
        item.querySelector('.edit-jumlah-input').value = originalQty;
        item.querySelector('.qty-display').classList.remove('hidden');
        item.querySelector('.qty-edit').classList.add('hidden');
        item.querySelector('.edit-btn').classList.remove('hidden');
        item.querySelector('.save-btn').classList.add('hidden');
        item.querySelector('.cancel-btn').classList.add('hidden');
    }

    function saveEditBarang(btn) {
        const item = btn.closest('.barang-item');
        const barangId = item.getAttribute('data-barang-id');
        const barangMasterId = item.getAttribute('data-barang-master-id');
        const newQty = item.querySelector('.edit-jumlah-input').value;

        if (newQty < 1) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Jumlah minimal 1', confirmButtonColor: '#f59e0b', confirmButtonText: 'OK' });
            return;
        }

        $.ajax({
            url: "{{ route('wo_survei.update_barang_qty', $wo->id) }}",
            type: 'PUT',
            data: { _token: "{{ csrf_token() }}", barang_id: [barangMasterId], jumlah: [newQty] },
            success: function(response) {
                if (response.success) {
                    item.querySelector('.barang-jumlah').textContent = newQty;
                    item.querySelector('.qty-display').classList.remove('hidden');
                    item.querySelector('.qty-edit').classList.add('hidden');
                    item.querySelector('.edit-btn').classList.remove('hidden');
                    item.querySelector('.save-btn').classList.add('hidden');
                    item.querySelector('.cancel-btn').classList.add('hidden');
                }
            },
            error: function(xhr) {
                const message = xhr.responseJSON?.message || 'Terjadi kesalahan';
                Swal.fire({ icon: 'error', title: 'Oops...', text: message, confirmButtonColor: '#ef4444', confirmButtonText: 'OK' });
            }
        });
    }

    function deleteBarangItem(btn) {
        const item = btn.closest('.barang-item');
        const barangId = item.getAttribute('data-barang-id');
        const namaBarang = item.querySelector('.text-primary-900, .dark\\:text-white').textContent;

        Swal.fire({
            title: 'Hapus Barang?',
            text: namaBarang + " akan dihapus dari daftar.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('wo_survei.delete_barang', [$wo->id, '__BARANG_ID__']) }}".replace('__BARANG_ID__', barangId),
                    type: 'DELETE',
                    data: { _token: "{{ csrf_token() }}" },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({ icon: 'success', title: 'Berhasil!', text: response.message, confirmButtonColor: '#10b981', confirmButtonText: 'OK', timer: 3000, timerProgressBar: true }).then(() => { window.location.reload(); });
                        }
                    },
                    error: function(xhr) {
                        const message = xhr.responseJSON?.message || 'Terjadi kesalahan';
                        Swal.fire({ icon: 'error', title: 'Oops...', text: message, confirmButtonColor: '#ef4444', confirmButtonText: 'OK' });
                    }
                });
            }
        });
    }

    function submitNocKonfirmasi() {
        Swal.fire({
            title: 'Konfirmasi NOC?',
            text: "Data survei akan diteruskan ke Kepala Cabang untuk approval.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Konfirmasi',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const btnSubmit = document.getElementById('btnSubmitNoc');
                btnSubmit.disabled = true;
                btnSubmit.textContent = 'Memproses...';
                $.ajax({
                    url: "{{ route('wo_survei.konfirmasi_noc', $wo->id) }}",
                    type: 'POST',
                    data: { _token: "{{ csrf_token() }}", catatan_noc: document.getElementById('catatanNocInput').value },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({ icon: 'success', title: 'Berhasil!', text: response.message, confirmButtonColor: '#10b981', confirmButtonText: 'OK', timer: 3000, timerProgressBar: true }).then(() => { window.location.href = "{{ route('wo_survei.index') }}"; });
                        }
                    },
                    error: function(xhr) {
                        const message = xhr.responseJSON?.message || 'Terjadi kesalahan';
                        Swal.fire({ icon: 'error', title: 'Oops...', text: message, confirmButtonColor: '#ef4444', confirmButtonText: 'OK' });
                    },
                    complete: function() {
                        btnSubmit.disabled = false;
                        btnSubmit.textContent = 'Konfirmasi NOC';
                    }
                });
            }
        });
    }

    // Approve
    function submitApproved() {
        Swal.fire({
            title: 'Approve Work Order?',
            text: "Work Order akan di-approve dan status menjadi Selesai.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Approve',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const btnSubmit = document.getElementById('btnSubmitApproved');
                btnSubmit.disabled = true;
                btnSubmit.textContent = 'Memproses...';
                $.ajax({
                    url: "{{ route('wo_survei.approved', $wo->id) }}",
                    type: 'POST',
                    data: { _token: "{{ csrf_token() }}" },
            success: function(response) {
                if (response.success) {
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: response.message, confirmButtonColor: '#10b981', confirmButtonText: 'OK', timer: 3000, timerProgressBar: true }).then(() => { window.location.href = "{{ route('wo_survei.index') }}"; });
                }
            },
                    error: function(xhr) {
                        const message = xhr.responseJSON?.message || 'Terjadi kesalahan';
                        Swal.fire({ icon: 'error', title: 'Oops...', text: message, confirmButtonColor: '#ef4444', confirmButtonText: 'OK' });
                    },
                    complete: function() {
                        btnSubmit.disabled = false;
                        btnSubmit.textContent = 'Approve';
                    }
                });
            }
        });
    }
</script>
@endpush
