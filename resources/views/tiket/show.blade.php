@extends('layouts.app')

@section('title', 'Detail Tiket #' . $tiket->kode_tiket)

@section('content')
<div class="space-y-6 max-w-5xl mx-auto pb-16">
    <!-- Top Bar Navigation & Actions -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 p-6 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl shadow-sm">
        <div class="space-y-1">
            <div class="flex flex-wrap items-center gap-3">
                <span class="px-2.5 py-1 rounded-xl bg-accent/10 text-accent font-black text-xs">TKT</span>
                <h1 class="text-2xl font-black text-primary-900 dark:text-white tracking-tight">Tiket #{{ $tiket->kode_tiket }}</h1>
                @php
                    $statusText = 'Tiket Baru';
                    $statusBadgeClass = 'bg-amber-100 text-amber-800 border-amber-300 dark:bg-amber-900/40 dark:text-amber-300';
                    if (is_null($tiket->perlu_kunjungan) && $tiket->status === 'menunggu_penunjukan_teknisi') {
                        $statusText = 'Konfirmasi NOC';
                        $statusBadgeClass = 'bg-amber-100 text-amber-800 border-amber-300 dark:bg-amber-900/40 dark:text-amber-300';
                    } elseif ($tiket->perlu_kunjungan == 1 && $tiket->status === 'menunggu_penunjukan_teknisi') {
                        $statusText = 'Perlu Kunjungan (Pilih Teknisi)';
                        $statusBadgeClass = 'bg-orange-100 text-orange-800 border-orange-300 dark:bg-orange-900/40 dark:text-orange-300';
                    } elseif ($tiket->status === 'menunggu_teknisi') {
                        $statusText = 'Siap Dimulai';
                        $statusBadgeClass = 'bg-blue-100 text-blue-800 border-blue-300 dark:bg-blue-900/40 dark:text-blue-300';
                    } elseif ($tiket->status === 'diproses') {
                        $statusText = 'Diproses';
                        $statusBadgeClass = 'bg-purple-100 text-purple-800 border-purple-300 dark:bg-purple-900/40 dark:text-purple-300';
                    } elseif ($tiket->status === 'selesai') {
                        $statusText = 'Selesai';
                        $statusBadgeClass = 'bg-emerald-100 text-emerald-800 border-emerald-300 dark:bg-emerald-950/40 dark:text-emerald-300';
                    }
                @endphp
                <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-black uppercase tracking-wider border {{ $statusBadgeClass }}">
                    {{ $statusText }}
                </span>
            </div>
            <p class="text-xs text-primary-400">Dibuat pada {{ $tiket->created_at->format('d M Y H:i') }} WIB</p>
        </div>

        <div class="flex items-center gap-2.5 shrink-0 flex-wrap lg:flex-nowrap">
            <a href="{{ route('tiket.index') }}" class="px-4 py-2.5 rounded-xl border border-primary-200 dark:border-primary-800 text-primary-700 dark:text-primary-300 font-extrabold hover:bg-primary-50 dark:hover:bg-primary-800 transition-colors text-xs uppercase tracking-wider whitespace-nowrap">
                Kembali
            </a>

            @if(request('action') !== 'isi_lampiran')
            <a href="{{ route('tiket.edit', $tiket->id) }}" class="px-4 py-2.5 rounded-xl bg-amber-500 text-white font-bold hover:bg-amber-600 transition-all text-xs flex items-center gap-2 shadow-md shadow-amber-500/20 whitespace-nowrap">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Edit Tiket
            </a>
            @endif
        </div>
    </div>

    <!-- Visual Status Stepper (Buletan Progress Tiket) -->
    <div class="p-6 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl shadow-sm">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xs font-black uppercase tracking-widest text-primary-400">Progress Penanganan Tiket</h2>
            @if(!is_null($tiket->perlu_kunjungan))
                <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-extrabold {{ $tiket->perlu_kunjungan ? 'bg-amber-100 text-amber-800 border border-amber-300 dark:bg-amber-900/40 dark:text-amber-300' : 'bg-blue-100 text-blue-800 border border-blue-300 dark:bg-blue-900/40 dark:text-blue-300' }}">
                    {{ $tiket->perlu_kunjungan ? 'Perlu Kunjungan' : 'Tidak Perlu Kunjungan' }}
                </span>
            @endif
        </div>
        
        <div class="relative w-full max-w-3xl mx-auto">
            @php
                $isTidakPerlu = ($tiket->perlu_kunjungan === 0 || $tiket->perlu_kunjungan === '0');
            @endphp

            @if($isTidakPerlu)
                {{-- Flow 1: Tidak Perlu Kunjungan (Konfirmasi NOC -> Mulai -> Isi Lampiran -> Selesai) --}}
                <div class="absolute top-5 left-0 right-0 flex items-center" style="padding-left: calc(16.66%); padding-right: calc(16.66%);">
                    <div class="w-full h-1 bg-primary-100 dark:bg-primary-800 rounded-full"></div>
                </div>
                @php
                    $s1 = true;
                    $s2 = in_array($tiket->status, ['diproses', 'selesai']);
                    $s3 = ($tiket->status === 'selesai');

                    $progressPct = '0%';
                    if ($s3) $progressPct = '100%';
                    elseif ($s2) $progressPct = '50%';
                @endphp
                <div class="absolute top-5 left-0 right-0 flex items-center" style="padding-left: calc(16.66%); padding-right: calc(16.66%);">
                    <div class="h-1 bg-accent rounded-full transition-all duration-500" style="width: {{ $progressPct }};"></div>
                </div>

                <div class="relative z-10 flex items-start justify-between">
                    <div class="flex flex-col items-center" style="width: 33.33%;">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-black transition-all shadow-md {{ $s1 ? 'bg-accent text-white ring-4 ring-accent/20' : 'bg-primary-100 dark:bg-primary-800 text-primary-400' }}">
                            ✓
                        </div>
                        <span class="text-xs font-extrabold mt-2.5 text-primary-900 dark:text-white text-center">Konfirmasi NOC</span>
                        <span class="text-[10px] text-blue-500 font-semibold">Tidak Perlu Kunjungan</span>
                    </div>

                    <div class="flex flex-col items-center" style="width: 33.33%;">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-black transition-all shadow-md {{ $s2 ? 'bg-accent text-white ring-4 ring-accent/20' : 'bg-primary-100 dark:bg-primary-800 text-primary-400' }}">
                            @if($s3) ✓ @else 2 @endif
                        </div>
                        <span class="text-xs font-extrabold mt-2.5 text-primary-900 dark:text-white text-center">Mulai / Diproses</span>
                        <span class="text-[10px] text-primary-400 font-semibold">Penanganan</span>
                    </div>

                    <div class="flex flex-col items-center" style="width: 33.33%;">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-black transition-all shadow-md {{ $s3 ? 'bg-emerald-600 text-white ring-4 ring-emerald-500/20' : 'bg-primary-100 dark:bg-primary-800 text-primary-400' }}">
                            @if($s3) ✓ @else 3 @endif
                        </div>
                        <span class="text-xs font-extrabold mt-2.5 text-primary-900 dark:text-white text-center">Isi Lampiran & Selesai</span>
                        <span class="text-[10px] text-primary-400 font-semibold">Tiket Ditutup</span>
                    </div>
                </div>
            @else
                {{-- Flow 2: Perlu Kunjungan (Konfirmasi NOC -> Ke Teknisi -> Mulai -> Isi Lampiran -> Selesai) --}}
                <div class="absolute top-5 left-0 right-0 flex items-center" style="padding-left: calc(12.5%); padding-right: calc(12.5%);">
                    <div class="w-full h-1 bg-primary-100 dark:bg-primary-800 rounded-full"></div>
                </div>
                @php
                    $s1 = true;
                    $s2 = ($tiket->status === 'menunggu_teknisi' || in_array($tiket->status, ['diproses', 'selesai']));
                    $s3 = in_array($tiket->status, ['diproses', 'selesai']);
                    $s4 = ($tiket->status === 'selesai');

                    $progressPct = '0%';
                    if ($s4) $progressPct = '100%';
                    elseif ($s3) $progressPct = '66%';
                    elseif ($s2) $progressPct = '33%';
                @endphp
                <div class="absolute top-5 left-0 right-0 flex items-center" style="padding-left: calc(12.5%); padding-right: calc(12.5%);">
                    <div class="h-1 bg-accent rounded-full transition-all duration-500" style="width: {{ $progressPct }};"></div>
                </div>

                <div class="relative z-10 flex items-start justify-between">
                    <div class="flex flex-col items-center" style="width: 25%;">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-black transition-all shadow-md {{ $s1 ? 'bg-accent text-white ring-4 ring-accent/20' : 'bg-primary-100 dark:bg-primary-800 text-primary-400' }}">
                            ✓
                        </div>
                        <span class="text-xs font-extrabold mt-2.5 text-primary-900 dark:text-white text-center">Konfirmasi NOC</span>
                        <span class="text-[10px] text-amber-500 font-semibold">Perlu Kunjungan</span>
                    </div>

                    <div class="flex flex-col items-center" style="width: 25%;">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-black transition-all shadow-md {{ $s2 ? 'bg-accent text-white ring-4 ring-accent/20' : 'bg-primary-100 dark:bg-primary-800 text-primary-400' }}">
                            @if($s3) ✓ @else 2 @endif
                        </div>
                        <span class="text-xs font-extrabold mt-2.5 text-primary-900 dark:text-white text-center">Ke Teknisi</span>
                        <span class="text-[10px] text-primary-400 font-semibold">Pilih Teknisi</span>
                    </div>

                    <div class="flex flex-col items-center" style="width: 25%;">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-black transition-all shadow-md {{ $s3 ? 'bg-accent text-white ring-4 ring-accent/20' : 'bg-primary-100 dark:bg-primary-800 text-primary-400' }}">
                            @if($s4) ✓ @else 3 @endif
                        </div>
                        <span class="text-xs font-extrabold mt-2.5 text-primary-900 dark:text-white text-center">Mulai / Diproses</span>
                        <span class="text-[10px] text-primary-400 font-semibold">Penanganan</span>
                    </div>

                    <div class="flex flex-col items-center" style="width: 25%;">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-black transition-all shadow-md {{ $s4 ? 'bg-emerald-600 text-white ring-4 ring-emerald-500/20' : 'bg-primary-100 dark:bg-primary-800 text-primary-400' }}">
                            @if($s4) ✓ @else 4 @endif
                        </div>
                        <span class="text-xs font-extrabold mt-2.5 text-primary-900 dark:text-white text-center">Isi Lampiran & Selesai</span>
                        <span class="text-[10px] text-primary-400 font-semibold">Tiket Ditutup</span>
                    </div>
                </div>
            @endif
        </div>
    </div>



    <!-- Content Detail Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Main Detail: Pelanggan & Permasalahan -->
        <div class="md:col-span-2 space-y-6">
            <!-- Card Pelanggan Corporate -->
            <div class="p-6 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl space-y-4 shadow-sm">
                <h2 class="text-xs font-black text-primary-400 uppercase tracking-widest">Tujuan Penanganan (Pelanggan Corporate)</h2>
                <div>
                    <h3 class="text-2xl font-black text-primary-900 dark:text-white uppercase tracking-tight">
                        {{ $tiket->pelangganCorporate ? $tiket->pelangganCorporate->nama_corporate : '-' }}
                    </h3>
                    <p class="text-sm font-semibold text-primary-500 dark:text-primary-400 mt-1">
                        Kontak: <span class="text-primary-900 dark:text-white font-bold">{{ $tiket->pelangganCorporate && $tiket->pelangganCorporate->kontak_corporate ? $tiket->pelangganCorporate->kontak_corporate : '-' }}</span>
                    </p>
                    <p class="text-sm font-medium text-primary-600 dark:text-primary-400 mt-2 capitalize">
                        {{ $tiket->pelangganCorporate && $tiket->pelangganCorporate->alamat_corporate ? ucwords(strtolower($tiket->pelangganCorporate->alamat_corporate)) : 'Bekasi, Jawa Barat, Indonesia' }}
                    </p>
                    <div class="mt-4 pt-3 border-t border-primary-100 dark:border-primary-800 text-xs text-primary-500 space-y-1">
                        @php
                            $mainPicObj = null;
                            if ($tiket->pelangganCorporate && $tiket->pelangganCorporate->pics) {
                                $mainPicObj = $tiket->pelangganCorporate->pics->where('jenis_pic', 'main')->first() 
                                        ?? $tiket->pelangganCorporate->pics->first();
                            }
                        @endphp
                        <p class="text-xs font-semibold text-primary-500">
                            PIC Utama: 
                            <span class="text-primary-900 dark:text-white font-bold">
                                {{ $mainPicObj && $mainPicObj->nama ? $mainPicObj->nama : ($tiket->pelangganCorporate && $tiket->pelangganCorporate->main_pic_nama ? $tiket->pelangganCorporate->main_pic_nama : '-') }}
                            </span>
                            @if($mainPicObj && ($mainPicObj->kontak || $mainPicObj->email))
                                ({{ implode(' - ', array_filter([$mainPicObj->kontak, $mainPicObj->email])) }})
                            @elseif($tiket->pelangganCorporate && $tiket->pelangganCorporate->main_pic_kontak)
                                ({{ $tiket->pelangganCorporate->main_pic_kontak }})
                            @endif
                        </p>
                        <p class="text-xs font-semibold text-primary-500">Email: <span class="text-primary-900 dark:text-white font-bold">{{ $tiket->pelangganCorporate && $tiket->pelangganCorporate->email_corporate ? $tiket->pelangganCorporate->email_corporate : '-' }}</span></p>
                    </div>
                </div>
            </div>

            <!-- Card Permasalahan & Deskripsi -->
            <div class="p-6 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl space-y-4 shadow-sm">
                <h2 class="text-xs font-black text-primary-400 uppercase tracking-widest">Detail Permasalahan</h2>
                <div class="space-y-4">
                    <div>
                        <span class="text-xs font-extrabold text-primary-400 uppercase tracking-wider block">Judul Tiket</span>
                        <h4 class="text-lg font-black text-primary-900 dark:text-white mt-0.5 capitalize">{{ ucwords(strtolower($tiket->judul)) }}</h4>
                    </div>

                    <div>
                        <span class="text-xs font-extrabold text-primary-400 uppercase tracking-wider block mb-1">Deskripsi</span>
                        <div class="p-4 bg-primary-50/60 dark:bg-primary-950/60 border border-primary-100 dark:border-primary-800 rounded-2xl text-sm font-medium text-primary-800 dark:text-primary-200 text-left whitespace-pre-wrap leading-relaxed">{{ trim($tiket->deskripsi) ?: 'Tidak ada deskripsi tambahan.' }}</div>
                    </div>

                    @if($tiket->lampirans && $tiket->lampirans->count() > 0)
                    @php
                        $lampiranAwal = $tiket->lampirans->filter(fn($l) => $l->jenis_lampiran === 'Lampiran Awal');
                        $lampiranPenanganan = $tiket->lampirans->filter(fn($l) => $l->jenis_lampiran !== 'Lampiran Awal');
                    @endphp

                    <div class="pt-3 border-t border-primary-100 dark:border-primary-800 space-y-5">
                        @if($lampiranAwal->count() > 0)
                        <div>
                            <span class="text-xs font-extrabold text-primary-500 dark:text-primary-400 uppercase tracking-wider block mb-3">Lampiran Awal (Saat Pembuatan Tiket)</span>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($lampiranAwal as $lamp)
                                <div class="p-3 bg-primary-50 dark:bg-primary-950 border border-primary-100 dark:border-primary-800 rounded-xl flex items-start gap-3 shadow-sm hover:shadow-md transition-shadow">
                                    @php
                                        $isImage = \Str::endsWith(strtolower($lamp->file_path), ['.jpg', '.jpeg', '.png', '.gif', '.webp']) || \Str::endsWith(strtolower($lamp->file_name ?? ''), ['.jpg', '.jpeg', '.png', '.gif', '.webp']);
                                    @endphp
                                    @if($isImage)
                                        <a href="{{ \Storage::url($lamp->file_path) }}" target="_blank" class="block shrink-0">
                                            <img src="{{ \Storage::url($lamp->file_path) }}" alt="{{ $lamp->file_name ?? $lamp->jenis_lampiran }}" class="w-10 h-10 rounded-lg object-cover border border-primary-200 dark:border-primary-700">
                                        </a>
                                    @else
                                        <div class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center shrink-0">
                                            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                        </div>
                                    @endif
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-bold text-primary-900 dark:text-white truncate" title="{{ $lamp->file_name ?? $lamp->jenis_lampiran }}">{{ $lamp->file_name ?? $lamp->jenis_lampiran ?? 'Lampiran' }}</p>
                                        @if($lamp->keterangan)
                                            <p class="text-[11px] text-primary-500 truncate" title="{{ $lamp->keterangan }}">{{ $lamp->keterangan }}</p>
                                        @endif
                                        <a href="{{ \Storage::url($lamp->file_path) }}" target="_blank" class="text-xs font-bold text-accent hover:underline mt-1 inline-block">Lihat Berkas &rarr;</a>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        @if($lampiranPenanganan->count() > 0)
                        <div>
                            <span class="text-xs font-extrabold text-emerald-600 dark:text-emerald-400 uppercase tracking-wider block mb-3">Lampiran Penanganan (Hasil / Selesai)</span>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($lampiranPenanganan as $lamp)
                                <div class="p-3 bg-primary-50 dark:bg-primary-950 border border-primary-100 dark:border-primary-800 rounded-xl flex items-start gap-3 shadow-sm hover:shadow-md transition-shadow">
                                    @php
                                        $isImage = \Str::endsWith(strtolower($lamp->file_path), ['.jpg', '.jpeg', '.png', '.gif', '.webp']) || \Str::endsWith(strtolower($lamp->file_name ?? ''), ['.jpg', '.jpeg', '.png', '.gif', '.webp']);
                                    @endphp
                                    @if($isImage)
                                        <a href="{{ \Storage::url($lamp->file_path) }}" target="_blank" class="block shrink-0">
                                            <img src="{{ \Storage::url($lamp->file_path) }}" alt="{{ $lamp->file_name ?? $lamp->jenis_lampiran }}" class="w-10 h-10 rounded-lg object-cover border border-primary-200 dark:border-primary-700">
                                        </a>
                                    @else
                                        <div class="w-10 h-10 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 flex items-center justify-center shrink-0">
                                            <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                        </div>
                                    @endif
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-bold text-primary-900 dark:text-white truncate" title="{{ $lamp->jenis_lampiran }}">{{ $lamp->jenis_lampiran ?? 'Lampiran' }}</p>
                                        @if($lamp->keterangan)
                                            <p class="text-[11px] text-primary-500 truncate" title="{{ $lamp->keterangan }}">{{ $lamp->keterangan }}</p>
                                        @endif
                                        <a href="{{ \Storage::url($lamp->file_path) }}" target="_blank" class="text-xs font-bold text-accent hover:underline mt-1 inline-block">Lihat Berkas &rarr;</a>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar Summary Info -->
        <div class="space-y-6">
            <div class="p-6 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl space-y-4 shadow-sm">
                <h2 class="text-xs font-black text-primary-400 uppercase tracking-widest">Ringkasan Dokumen Tiket</h2>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between items-center py-1 border-b border-primary-50 dark:border-primary-800">
                        <span class="text-primary-500 dark:text-primary-400 font-medium">Tanggal Terbit:</span>
                        <span class="font-bold text-primary-900 dark:text-white">{{ $tiket->created_at->format('d M Y') }}</span>
                    </div>

                    <div class="flex justify-between items-center py-1 border-b border-primary-50 dark:border-primary-800">
                        <span class="text-primary-500 dark:text-primary-400 font-medium">Status Progres:</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-xl text-xs font-black uppercase tracking-wider border {{ $statusBadgeMap[$tiket->status] ?? 'bg-amber-100 text-amber-800 border-amber-300 dark:bg-amber-900/40 dark:text-amber-300' }}">
                            {{ ucwords(str_replace('_', ' ', $tiket->status)) }}
                        </span>
                    </div>

                    <div class="flex justify-between items-center py-1 border-b border-primary-50 dark:border-primary-800">
                        <span class="text-primary-500 dark:text-primary-400 font-medium">Kategori:</span>
                        <span class="font-bold text-primary-900 dark:text-white">{{ $tiket->kategoriTiket ? $tiket->kategoriTiket->nama : '-' }}</span>
                    </div>

                    <div class="flex justify-between items-center py-1 border-b border-primary-50 dark:border-primary-800">
                        <span class="text-primary-500 dark:text-primary-400 font-medium">Prioritas Tiket:</span>
                        @if($tiket->prioritasTiket)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold text-white" style="background-color: {{ $tiket->prioritasTiket->warna ?: '#6b7280' }}">
                                {{ $tiket->prioritasTiket->nama }} {{ $tiket->prioritasTiket->lama_tiket ? '(' . $tiket->prioritasTiket->lama_tiket . ' ' . $tiket->prioritasTiket->satuan_tiket . ')' : '' }}
                            </span>
                        @else
                            <span class="font-bold text-primary-900 dark:text-white">-</span>
                        @endif
                    </div>

                    <div class="flex justify-between items-center py-1 border-b border-primary-50 dark:border-primary-800">
                        <span class="text-primary-500 dark:text-primary-400 font-medium">Tanggal Jatuh Tempo:</span>
                        <span class="font-black text-rose-600 dark:text-rose-400">
                            {{ $tiket->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($tiket->tanggal_jatuh_tempo)->format('d M Y') : '-' }}
                        </span>
                    </div>

                    <div class="flex justify-between items-center py-1 border-b border-primary-50 dark:border-primary-800">
                        <span class="text-primary-500 dark:text-primary-400 font-medium">Jam Mulai:</span>
                        <span class="font-bold text-emerald-600 dark:text-emerald-400">
                            {{ $tiket->jam_mulai ? \Carbon\Carbon::parse($tiket->jam_mulai)->format('H:i:s') . ' WIB' : '-' }}
                        </span>
                    </div>

                    <div class="flex justify-between items-center py-1 border-b border-primary-50 dark:border-primary-800">
                        <span class="text-primary-500 dark:text-primary-400 font-medium">Jam Selesai:</span>
                        <span class="font-bold text-blue-600 dark:text-blue-400">
                            {{ $tiket->jam_selesai ? \Carbon\Carbon::parse($tiket->jam_selesai)->format('H:i:s') . ' WIB' : '-' }}
                        </span>
                    </div>

                    <div class="pt-2 space-y-2">
                        <span class="text-xs font-bold text-primary-400 uppercase tracking-wider block">Ditugaskan Ke</span>
                        @php
                            $assignedPegawais = $tiket->penugasans && $tiket->penugasans->count() > 0 ? $tiket->penugasans : ($tiket->penugasan ? collect([$tiket->penugasan]) : collect([]));
                        @endphp
                        @if($assignedPegawais->count() > 0)
                            <div class="space-y-2">
                                @foreach($assignedPegawais as $peg)
                                    <div class="flex items-center gap-3 p-3 bg-primary-50 dark:bg-primary-950 rounded-2xl border border-primary-100 dark:border-primary-800">
                                        <div class="w-9 h-9 rounded-xl bg-accent/20 flex items-center justify-center text-accent font-black text-xs">
                                            {{ strtoupper(substr($peg->nama, 0, 2)) }}
                                        </div>
                                        <div>
                                            <p class="text-xs font-bold text-primary-900 dark:text-white">{{ $peg->nama }}</p>
                                            <p class="text-[11px] text-primary-400 font-mono">{{ $peg->nip ?: '-' }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @elseif($tiket->perlu_kunjungan === 0 || $tiket->perlu_kunjungan === '0')
                            @php
                                $adminUserNama = $tiket->updater ? $tiket->updater->name : ($tiket->creator ? $tiket->creator->name : (auth()->user()->name ?? 'Admin User'));
                            @endphp
                            <div class="flex items-center gap-3 p-3 bg-slate-50 dark:bg-primary-950 rounded-2xl border border-slate-200 dark:border-primary-800">
                                <div class="w-9 h-9 rounded-xl bg-slate-200 dark:bg-primary-800 flex items-center justify-center text-slate-700 dark:text-slate-300 font-black text-xs">
                                    {{ strtoupper(substr($adminUserNama, 0, 2)) }}
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-primary-900 dark:text-white">{{ $adminUserNama }}</p>
                                    <p class="text-[11px] text-slate-500 font-medium">(Tanpa Kunjungan - Admin User)</p>
                                </div>
                            </div>
                        @else
                            <p class="text-xs text-primary-400 italic">Belum ditugaskan ke pegawai mana pun.</p>
                        @endif
                    </div>

                    <div class="pt-2 space-y-1">
                        <span class="text-xs font-bold text-primary-400 uppercase tracking-wider block">Dibuat Oleh</span>
                        <p class="text-xs font-semibold text-primary-900 dark:text-white">{{ $tiket->creator->name ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if($tiket->status === 'diproses' && request('action') === 'isi_lampiran')
    <!-- Form Upload Lampiran (Langkah 1) -->
    <div class="bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl shadow-sm overflow-hidden mt-6">
        <div class="px-6 py-5 border-b border-primary-100 dark:border-primary-800 bg-primary-50/50 dark:bg-primary-950/50">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center text-blue-600 dark:text-blue-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" /></svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-black text-primary-900 dark:text-white">Langkah 1 &mdash; Lampiran Tiket</h2>
                        <p class="text-[13px] text-primary-500 font-medium mt-0.5">Upload foto atau dokumen pendukung penanganan (format: JPG, PNG, PDF)</p>
                    </div>
                </div>
                <button type="button" onclick="addLampiranRow()" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-[14px] font-bold transition-all shadow-sm hover:shadow-md flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                    Tambah Lampiran
                </button>
            </div>
        </div>
        
        <div class="p-6">
            <form id="lampiranForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div id="lampiranContainer" class="space-y-4">
                    <!-- Initial Row -->
                    <div class="lampiran-row bg-white dark:bg-primary-900 rounded-2xl border-2 border-blue-100 dark:border-blue-900/50 p-6 relative shadow-sm transition-all hover:border-blue-300 dark:hover:border-blue-800" data-row-id="row_initial_0">
                        <div class="flex items-start gap-5">
                            <div class="flex-1 space-y-5">
                                <div>
                                    <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2 flex items-center gap-2">
                                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                                        Jenis Lampiran <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="lampiran_jenis[]" class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-[14px] text-primary-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all" placeholder="Contoh: Bukti Selesai Penanganan" required>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div>
                                        <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2 flex items-center gap-2">
                                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                            File Gambar <span class="text-red-500">*</span>
                                        </label>
                                        <input type="file" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp,application/pdf" onchange="previewImages(this, 'row_initial_0')" multiple required class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-[13px] text-primary-900 dark:text-white focus:outline-none transition-all file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white file:cursor-pointer hover:file:bg-blue-700">
                                        <div class="image-preview-container mt-3 flex flex-wrap gap-3"></div>
                                    </div>
                                    <div>
                                        <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2 flex items-center gap-2">
                                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" /></svg>
                                            Keterangan
                                        </label>
                                        <input type="text" name="lampiran_keterangan[]" class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-[14px] text-primary-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all" placeholder="Deskripsi tambahan (opsional)">
                                    </div>
                                </div>
                            </div>
                            <button type="button" onclick="removeLampiranRow(this, 'row_initial_0')" class="mt-8 p-3 text-red-500 hover:text-white hover:bg-red-500 rounded-xl transition-all flex-shrink-0 bg-red-50 dark:bg-red-900/20" title="Hapus baris">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </div>
                        <p class="text-[11px] text-primary-400 mt-3">Format: JPG, PNG, GIF, WEBP, PDF (max 20MB per file)</p>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-primary-100 dark:border-primary-800 flex items-center justify-end gap-3">
                    <a href="{{ route('tiket.index') }}" class="px-5 py-3 text-[14px] font-bold text-primary-600 dark:text-primary-300 hover:bg-primary-50 dark:hover:bg-primary-800 rounded-xl transition-colors">Kembali</a>
                    <button type="button" id="btnSaveLampiran" onclick="saveLampiran()" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-[14px] font-bold transition-all shadow-md shadow-blue-500/20 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        Simpan Lampiran & Selesai
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        @if(session('success'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 3500,
                timerProgressBar: true
            });
        @endif
        @if(session('error'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',
                title: "{{ session('error') }}",
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true
            });
        @endif
    });

    const selectedFilesMap = new Map();
    let lampiranRowIndex = 1;

    function addLampiranRow() {
        const container = document.getElementById('lampiranContainer');
        const rowId = `row_new_${lampiranRowIndex}`;
        
        const row = document.createElement('div');
        row.className = 'lampiran-row bg-white dark:bg-primary-900 rounded-2xl border-2 border-blue-100 dark:border-blue-900/50 p-6 relative shadow-sm transition-all hover:border-blue-300 dark:hover:border-blue-800';
        row.setAttribute('data-row-id', rowId);
        
        row.innerHTML = `
            <div class="flex items-start gap-5">
                <div class="flex-1 space-y-5">
                    <div>
                        <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2 flex items-center gap-2">
                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                            Jenis Lampiran <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="lampiran_jenis[]" class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-[14px] text-primary-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all" placeholder="Contoh: Bukti Selesai Penanganan" required>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                File Gambar <span class="text-red-500">*</span>
                            </label>
                            <input type="file" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp,application/pdf" onchange="previewImages(this, '${rowId}')" multiple required class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-[13px] text-primary-900 dark:text-white focus:outline-none transition-all file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-600 file:text-white file:cursor-pointer hover:file:bg-blue-700">
                            <div class="image-preview-container mt-3 flex flex-wrap gap-3"></div>
                        </div>
                        <div>
                            <label class="block text-[13px] font-bold text-primary-800 dark:text-primary-200 mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" /></svg>
                                Keterangan
                            </label>
                            <input type="text" name="lampiran_keterangan[]" class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-700 rounded-xl text-[14px] text-primary-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all" placeholder="Deskripsi tambahan (opsional)">
                        </div>
                    </div>
                </div>
                <button type="button" onclick="removeLampiranRow(this, '${rowId}')" class="mt-8 p-3 text-red-500 hover:text-white hover:bg-red-500 rounded-xl transition-all flex-shrink-0 bg-red-50 dark:bg-red-900/20" title="Hapus baris">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                </button>
            </div>
        `;
        
        container.appendChild(row);
        lampiranRowIndex++;
    }

    function removeLampiranRow(btn, rowId) {
        selectedFilesMap.delete(rowId);
        btn.closest('.lampiran-row').remove();
    }

    function previewImages(input, rowId) {
        if (input.files) {
            let filesArray = selectedFilesMap.get(rowId) || [];
            
            Array.from(input.files).forEach(file => {
                filesArray.push(file);
            });
            
            selectedFilesMap.set(rowId, filesArray);
            
            const container = input.closest('.grid').querySelector('.image-preview-container');
            renderPreviews(rowId, container);
            
            input.value = '';
        }
    }

    function renderPreviews(rowId, container) {
        container.innerHTML = '';
        const files = selectedFilesMap.get(rowId) || [];
        
        files.forEach((file, index) => {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.createElement('div');
                    preview.className = 'relative w-16 h-16 group';
                    preview.innerHTML = `
                        <img src="${e.target.result}" class="w-16 h-16 rounded-xl object-cover shadow-sm border border-primary-200 dark:border-primary-700">
                        <button type="button" onclick="removeFileFromPreview('${rowId}', ${index})" class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full text-xs flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow-md hover:bg-red-600 focus:outline-none">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    `;
                    container.appendChild(preview);
                };
                reader.readAsDataURL(file);
            } else if (file.type === 'application/pdf') {
                const preview = document.createElement('div');
                preview.className = 'relative w-16 h-16 group flex flex-col items-center justify-center bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl';
                preview.innerHTML = `
                    <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" /></svg>
                    <span class="text-[9px] font-bold text-red-600 mt-1 uppercase">PDF</span>
                    <button type="button" onclick="removeFileFromPreview('${rowId}', ${index})" class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full text-xs flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow-md hover:bg-red-600 focus:outline-none">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                `;
                container.appendChild(preview);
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
        
        formData.append('_token', '{{ csrf_token() }}');
        
        const rows = document.querySelectorAll('.lampiran-row');
        let rowIndex = 0;
        let hasData = false;
        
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

                hasData = true;
                rowIndex++;
            }
        });
        
        if (!hasData) {
            Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Harap isi minimal 1 lampiran!', confirmButtonColor: '#f59e0b', confirmButtonText: 'OK' });
            return;
        }

        btnSubmit.disabled = true;
        btnSubmit.textContent = 'Menyimpan...';
        
        // jQuery is used via Select2 or layout, use fetch if jQuery might not be present or use $.ajax.
        // Assuming jQuery is available as per layout conventions.
        $.ajax({
            url: "{{ route('tiket.store_lampiran', $tiket->id) }}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: response.message, confirmButtonColor: '#10b981', confirmButtonText: 'OK', timer: 2000, timerProgressBar: true }).then(() => { window.location.href = "{{ route('tiket.index') }}"; });
                }
            },
            error: function(xhr) {
                const message = xhr.responseJSON?.message || 'Terjadi kesalahan saat menyimpan lampiran';
                Swal.fire({ icon: 'error', title: 'Oops...', text: message, confirmButtonColor: '#ef4444', confirmButtonText: 'OK' });
            },
            complete: function() {
                btnSubmit.disabled = false;
                btnSubmit.innerHTML = `<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg> Simpan Lampiran & Selesai`;
            }
        });
    }
</script>
@endpush
