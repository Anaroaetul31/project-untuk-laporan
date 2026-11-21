@extends('layouts.app')

@section('title', 'Edit Tiket #' . $tiket->kode_tiket)

@push('styles')
<style>
    /* Select2 Multiple Custom Pixel-Perfect Styling */
    .select2-container--default .select2-selection--multiple {
        background-color: #f8fafc !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 0.75rem !important;
        padding: 6px 12px !important;
        min-height: 48px !important;
        display: flex !important;
        align-items: center !important;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05) !important;
        transition: all 0.2s ease !important;
    }
    .dark .select2-container--default .select2-selection--multiple {
        background-color: #0f172a !important;
        border-color: #1e293b !important;
    }
    .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: #e11d48 !important;
        box-shadow: 0 0 0 3px rgba(225, 29, 72, 0.15) !important;
        outline: none !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__rendered {
        display: flex !important;
        flex-wrap: wrap !important;
        align-items: center !important;
        gap: 6px !important;
        padding: 0 !important;
        margin: 0 !important;
        width: 100% !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background: linear-gradient(135deg, #e11d48 0%, #be123c 100%) !important;
        color: #ffffff !important;
        border: none !important;
        border-radius: 0.5rem !important;
        padding: 4px 10px 4px 8px !important;
        font-size: 0.8125rem !important;
        font-weight: 700 !important;
        margin: 2px 0 !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        box-shadow: 0 2px 4px rgba(225, 29, 72, 0.2) !important;
        transition: all 0.15s ease !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice:hover {
        transform: scale(1.02) !important;
        box-shadow: 0 4px 6px rgba(225, 29, 72, 0.3) !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: rgba(255, 255, 255, 0.9) !important;
        border: none !important;
        background: rgba(0, 0, 0, 0.2) !important;
        border-radius: 9999px !important;
        width: 16px !important;
        height: 16px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 11px !important;
        font-weight: bold !important;
        line-height: 1 !important;
        margin: 0 !important;
        padding: 0 !important;
        position: static !important;
        transition: all 0.15s ease !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
        background: rgba(0, 0, 0, 0.4) !important;
        color: #ffffff !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__clear {
        margin-right: 8px !important;
        color: #94a3b8 !important;
        font-size: 16px !important;
        font-weight: bold !important;
    }
    .select2-container--default .select2-selection--multiple .select2-selection__clear:hover {
        color: #e11d48 !important;
    }
    .select2-container--default .select2-search--inline {
        display: inline-flex !important;
        align-items: center !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    .select2-container--default .select2-search--inline .select2-search__field {
        margin: 0 !important;
        padding: 2px 4px !important;
        font-size: 0.875rem !important;
        font-weight: 600 !important;
        color: #1e293b !important;
        font-family: inherit !important;
        height: 28px !important;
        line-height: 28px !important;
    }
    .dark .select2-container--default .select2-search--inline .select2-search__field {
        color: #f8fafc !important;
    }
</style>
@endpush

@section('content')
<div class="space-y-6 max-w-5xl mx-auto pb-16">
    <!-- Header Page Banner -->
    <div class="relative overflow-hidden p-6 sm:p-8 bg-gradient-to-r from-primary-900 via-primary-800 to-primary-950 rounded-3xl text-white shadow-xl border border-primary-700/50">
        <div class="absolute -right-10 -bottom-10 w-60 h-60 bg-accent/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div class="space-y-1">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-accent/20 border border-accent/30 text-accent text-xs font-extrabold uppercase tracking-widest backdrop-blur-md">
                    <span class="w-2 h-2 rounded-full bg-accent animate-pulse"></span>
                    Edit Tiket {{ $tiket->kode_tiket }}
                </div>
                <h1 class="text-3xl font-black tracking-tight text-white">Edit Tiket</h1>
                <p class="text-sm text-primary-200/90 max-w-xl">Perbarui rincian informasi dan status tiket penanganan calon pelanggan.</p>
            </div>

            <a href="{{ route('tiket.index') }}" 
               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-extrabold text-xs uppercase tracking-wider transition-colors shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali
            </a>
        </div>
    </div>

    @if(session('error'))
    <div class="p-4 bg-rose-50 border border-rose-200 text-rose-700 rounded-2xl text-sm font-medium">
        {{ session('error') }}
    </div>
    @endif

    <!-- Card Info Calon Pelanggan -->
    @if($tiket->pelangganCorporate)
    <div class="p-6 bg-gradient-to-r from-accent/10 via-accent/5 to-transparent border border-accent/20 rounded-3xl flex items-center gap-4 shadow-sm">
        <div class="w-14 h-14 rounded-2xl bg-accent/20 flex items-center justify-center text-accent shrink-0">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
        </div>
        <div>
            <span class="text-[11px] font-extrabold text-accent uppercase tracking-wider">Calon Pelanggan Terkait</span>
            <h3 class="text-lg font-black text-primary-900 dark:text-white tracking-tight mt-0.5">{{ $tiket->pelangganCorporate->nama_corporate }}</h3>
            <p class="text-xs text-primary-500 dark:text-primary-400 mt-0.5">
                Kontak: {{ $tiket->pelangganCorporate->kontak_corporate ?: '-' }} | Email: {{ $tiket->pelangganCorporate->email_corporate ?: '-' }}
            </p>
        </div>
    </div>
    @endif

    <!-- Form Edit Tiket -->
    <form action="{{ route('tiket.update', $tiket->id) }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8 bg-white dark:bg-primary-900 border border-primary-100 dark:border-primary-800 rounded-3xl space-y-6 shadow-sm">
        @csrf
        @method('PUT')
        <input type="hidden" name="pelanggan_corporate_id" value="{{ $tiket->pelanggan_corporate_id }}">

        <div class="flex items-center gap-3 pb-3 border-b border-primary-100 dark:border-primary-800">
            <div class="w-9 h-9 rounded-xl bg-accent/10 text-accent flex items-center justify-center font-black text-sm">1</div>
            <h2 class="text-lg font-black text-primary-900 dark:text-white">Perbarui Informasi Tiket</h2>
        </div>

        <div class="space-y-5">
            <div>
                <label class="block text-xs font-extrabold text-primary-500 dark:text-primary-400 uppercase tracking-wider mb-2">Judul Tiket <span class="text-rose-500">*</span></label>
                <input type="text" name="judul" required value="{{ old('judul', $tiket->judul) }}" placeholder="Contoh: Gangguan jaringan di area lokasi survei"
                    class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-800 rounded-xl text-sm font-semibold text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:outline-none transition-all">
                @error('judul') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-extrabold text-primary-500 dark:text-primary-400 uppercase tracking-wider mb-2">Deskripsi</label>
                <textarea name="deskripsi" rows="4" placeholder="Jelaskan detail permasalahan secara rinci..."
                    class="w-full px-4 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-800 rounded-xl text-sm font-semibold text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:outline-none resize-none transition-all">{{ old('deskripsi', $tiket->deskripsi) }}</textarea>
                @error('deskripsi') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-extrabold text-primary-500 dark:text-primary-400 uppercase tracking-wider mb-2">Kategori <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <select name="kategori_tiket_id" id="inputKategori" required class="w-full pl-4 pr-10 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-800 rounded-xl text-sm font-semibold text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:outline-none appearance-none transition-all">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategoris as $kat)
                                <option value="{{ $kat->id }}" {{ old('kategori_tiket_id', $tiket->kategori_tiket_id) == $kat->id ? 'selected' : '' }}>{{ $kat->nama }}</option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-primary-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>
                    @error('kategori_tiket_id') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-primary-500 dark:text-primary-400 uppercase tracking-wider mb-2">Sub Kategori</label>
                    <div class="relative">
                        <select name="sub_kategori_tiket_id" id="inputSubKategori" class="w-full pl-4 pr-10 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-800 rounded-xl text-sm font-semibold text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:outline-none appearance-none transition-all">
                            <option value="">-- Pilih Sub Kategori --</option>
                            @foreach($subKategoris as $subKat)
                                <option value="{{ $subKat->id }}" {{ old('sub_kategori_tiket_id', $tiket->sub_kategori_tiket_id) == $subKat->id ? 'selected' : '' }}>{{ $subKat->nama }}</option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-primary-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </div>
                    </div>
                    @error('sub_kategori_tiket_id') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-extrabold text-primary-500 dark:text-primary-400 uppercase tracking-wider mb-2">Prioritas <span class="text-rose-500">*</span></label>
                <div class="relative">
                    <select name="prioritas_tiket_id" id="inputPrioritas" required class="w-full pl-4 pr-10 py-3 bg-primary-50 dark:bg-primary-950 border border-primary-200 dark:border-primary-800 rounded-xl text-sm font-semibold text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:outline-none appearance-none transition-all">
                        <option value="">-- Pilih Prioritas --</option>
                        @foreach($prioritass as $prio)
                            <option value="{{ $prio->id }}" {{ old('prioritas_tiket_id', $tiket->prioritas_tiket_id) == $prio->id ? 'selected' : '' }}>{{ $prio->nama }}</option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-primary-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>
                @error('prioritas_tiket_id') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-extrabold text-primary-500 dark:text-primary-400 uppercase tracking-wider mb-2">Penugasan Pegawai</label>
                @php
                    $selectedPenugasanIds = old('penugasan_ids', $tiket->penugasans->pluck('id')->toArray());
                    if (empty($selectedPenugasanIds) && $tiket->penugasan_id) {
                        $selectedPenugasanIds = [$tiket->penugasan_id];
                    }
                @endphp
                <select name="penugasan_ids[]" id="inputPenugasan" class="w-full" multiple="multiple">
                    @foreach($pegawais as $peg)
                        <option value="{{ $peg->id }}" {{ in_array($peg->id, $selectedPenugasanIds) ? 'selected' : '' }}>
                            {{ $peg->nama }}{{ $peg->nip ? ' (' . $peg->nip . ')' : '' }}
                        </option>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-primary-400">Anda dapat memilih lebih dari satu pegawai untuk penugasan.</p>
                @error('penugasan_ids') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-xs font-extrabold text-primary-500 dark:text-primary-400 uppercase tracking-wider mb-3">Lampiran Berkas</label>
                
                @php
                    $lampiranAwal = $tiket->lampirans ? $tiket->lampirans->filter(fn($l) => in_array($l->jenis_lampiran, ['Lampiran Awal', 'Proposal / Lampiran Awal', 'Proposal'])) : collect();
                    $lampiranPenanganan = $tiket->lampirans ? $tiket->lampirans->filter(fn($l) => !in_array($l->jenis_lampiran, ['Lampiran Awal', 'Proposal / Lampiran Awal', 'Proposal'])) : collect();
                @endphp

                <!-- Section 1: Lampiran Awal & Proposal -->
                <div class="p-4 bg-primary-50/50 dark:bg-primary-950/50 border border-primary-100 dark:border-primary-800 rounded-2xl space-y-3 mb-5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-primary-600 dark:text-primary-300 uppercase tracking-wider">Lampiran Awal (Saat Pembuatan Tiket / Proposal)</span>
                    </div>

                    @if($lampiranAwal->count() > 0)
                    <div class="space-y-2">
                        @foreach($lampiranAwal as $lamp)
                        <div class="p-3 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl flex items-center justify-between gap-3 shadow-sm">
                            <div class="flex items-center gap-3 overflow-hidden">
                                @php
                                    $isImage = \Str::endsWith(strtolower($lamp->file_path), ['.jpg', '.jpeg', '.png', '.gif', '.webp']) || \Str::endsWith(strtolower($lamp->file_name ?? ''), ['.jpg', '.jpeg', '.png', '.gif', '.webp']);
                                @endphp
                                @if($isImage)
                                    <a href="{{ \Storage::url($lamp->file_path) }}" target="_blank" class="block shrink-0">
                                        <img src="{{ \Storage::url($lamp->file_path) }}" alt="{{ $lamp->file_name ?? $lamp->jenis_lampiran }}" class="w-10 h-10 rounded-lg object-cover border border-primary-200 dark:border-primary-700">
                                    </a>
                                @else
                                    <div class="w-10 h-10 rounded-lg bg-accent/10 text-accent flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </div>
                                @endif
                                <div class="truncate text-left">
                                    <p class="text-xs font-bold text-primary-900 dark:text-white truncate" title="{{ $lamp->file_name ?? basename($lamp->file_path) }}">{{ $lamp->file_name ?? basename($lamp->file_path) }}</p>
                                    <p class="text-[11px] text-primary-400">{{ $lamp->jenis_lampiran ?? 'Lampiran Awal' }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <a href="{{ \Storage::url($lamp->file_path) }}" target="_blank" class="text-xs text-accent hover:underline font-bold">Lihat Lampiran</a>
                                <button type="button" onclick="deleteLampiranTiket({{ $lamp->id }}, this)" class="p-1.5 rounded-lg text-rose-500 hover:text-rose-700 hover:bg-rose-100 dark:hover:bg-rose-950/50 transition-colors" title="Hapus Lampiran">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif

                    <div class="pt-1">
                        <label class="block text-[11px] font-bold text-primary-400 uppercase tracking-wider mb-1">Tambah Proposal / Lampiran Awal Baru</label>
                        <input type="file" name="lampiran_awal[]" multiple
                            class="w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl text-xs text-primary-900 dark:text-white focus:ring-2 focus:ring-accent focus:outline-none file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-extrabold file:bg-accent file:text-white hover:file:bg-accent/90 transition-all">
                        <p class="mt-1 text-[11px] text-primary-400">Maksimal 10MB per file (Format: JPG, PNG, PDF, DOC). Bisa pilih lebih dari 1 file.</p>
                    </div>
                </div>

                <!-- Section 2: Lampiran Penanganan (Hasil / Selesai) -->
                <div class="p-4 bg-emerald-50/40 dark:bg-emerald-950/20 border border-emerald-100 dark:border-emerald-900/50 rounded-2xl space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-emerald-700 dark:text-emerald-400 uppercase tracking-wider">Lampiran Penanganan (Hasil / Selesai)</span>
                    </div>

                    @if($lampiranPenanganan->count() > 0)
                    <div class="space-y-2">
                        @foreach($lampiranPenanganan as $lamp)
                        <div class="p-3 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl flex items-center justify-between gap-3 shadow-sm">
                            <div class="flex items-center gap-3 overflow-hidden">
                                @php
                                    $isImage = \Str::endsWith(strtolower($lamp->file_path), ['.jpg', '.jpeg', '.png', '.gif', '.webp']) || \Str::endsWith(strtolower($lamp->file_name ?? ''), ['.jpg', '.jpeg', '.png', '.gif', '.webp']);
                                @endphp
                                @if($isImage)
                                    <a href="{{ \Storage::url($lamp->file_path) }}" target="_blank" class="block shrink-0">
                                        <img src="{{ \Storage::url($lamp->file_path) }}" alt="{{ $lamp->file_name ?? $lamp->jenis_lampiran }}" class="w-10 h-10 rounded-lg object-cover border border-primary-200 dark:border-primary-700">
                                    </a>
                                @else
                                    <div class="w-10 h-10 rounded-lg bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </div>
                                @endif
                                <div class="truncate text-left">
                                    <p class="text-xs font-bold text-primary-900 dark:text-white truncate" title="{{ $lamp->file_name ?? basename($lamp->file_path) }}">{{ $lamp->file_name ?? basename($lamp->file_path) }}</p>
                                    <p class="text-[11px] text-primary-400">{{ $lamp->jenis_lampiran ?? 'Lampiran Penanganan' }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <a href="{{ \Storage::url($lamp->file_path) }}" target="_blank" class="text-xs text-accent hover:underline font-bold">Lihat Lampiran</a>
                                <button type="button" onclick="deleteLampiranTiket({{ $lamp->id }}, this)" class="p-1.5 rounded-lg text-rose-500 hover:text-rose-700 hover:bg-rose-100 dark:hover:bg-rose-950/50 transition-colors" title="Hapus Lampiran">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif

                    <div class="pt-1">
                        <label class="block text-[11px] font-bold text-emerald-700 dark:text-emerald-400 uppercase tracking-wider mb-1">Tambah Lampiran Penanganan (Hasil / Selesai) Baru</label>
                        <input type="file" name="lampiran_penanganan[]" multiple
                            class="w-full px-4 py-2.5 bg-white dark:bg-primary-900 border border-emerald-200 dark:border-emerald-800 rounded-xl text-xs text-primary-900 dark:text-white focus:ring-2 focus:ring-emerald-500 focus:outline-none file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-extrabold file:bg-emerald-600 file:text-white hover:file:bg-emerald-700 transition-all">
                        <p class="mt-1 text-[11px] text-primary-400">Maksimal 10MB per file (Format: JPG, PNG, PDF, DOC). Bisa pilih lebih dari 1 file.</p>
                    </div>
                </div>

                @error('lampiran') <span class="text-xs text-rose-500 font-bold mt-1 block">{{ $message }}</span> @enderror
            </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-6 border-t border-primary-100 dark:border-primary-800">
            <a href="{{ route('tiket.index') }}" class="px-6 py-3 text-sm font-extrabold text-primary-600 dark:text-primary-400 hover:bg-primary-100 dark:hover:bg-primary-800 rounded-2xl transition-colors">
                Batal
            </a>
            <button type="submit" class="px-8 py-3.5 bg-accent text-white font-extrabold text-sm rounded-2xl shadow-lg shadow-accent/30 hover:bg-accent/90 transition-all transform hover:-translate-y-0.5">
                Perbarui Tiket
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#inputPenugasan').select2({
            placeholder: '-- Pilih Pegawai (Bisa Pilih Lebih dari 1) --',
            allowClear: true,
            width: '100%'
        });

        $('#inputKategori').on('change', function() {
            const kategoriId = $(this).val();
            const $subKategori = $('#inputSubKategori');
            $subKategori.html('<option value="">-- Pilih Sub Kategori --</option>');
            if (kategoriId) {
                $.get(`/tiket/sub-kategoris/${kategoriId}`, function(data) {
                    $.each(data, function(i, item) {
                        $subKategori.append(`<option value="${item.id}">${item.nama}</option>`);
                    });
                });
            }
        });
    });

    function deleteLampiranTiket(lampiranId, btnEl) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Hapus Lampiran?',
                text: 'Berkas ini akan dihapus secara permanen.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    doDeleteLampiran(lampiranId, btnEl);
                }
            });
        } else {
            if (confirm('Apakah Anda yakin ingin menghapus lampiran ini?')) {
                doDeleteLampiran(lampiranId, btnEl);
            }
        }
    }

    function doDeleteLampiran(lampiranId, btnEl) {
        $.ajax({
            url: `/tiket/lampiran/${lampiranId}`,
            type: 'DELETE',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(res) {
                if (res.success) {
                    $(btnEl).closest('.p-3').fadeOut(300, function() {
                        $(this).remove();
                    });
                    if (typeof Toast !== 'undefined') {
                        Toast.fire({ icon: 'success', title: res.message });
                    }
                } else {
                    if (typeof Toast !== 'undefined') {
                        Toast.fire({ icon: 'error', title: res.message });
                    }
                }
            },
            error: function(xhr) {
                const msg = xhr.responseJSON?.message || 'Gagal menghapus lampiran.';
                if (typeof Toast !== 'undefined') {
                    Toast.fire({ icon: 'error', title: msg });
                } else {
                    alert(msg);
                }
            }
        });
    }

    let selectedEditLampiranFiles = new DataTransfer();

    function previewEditLampiran(input) {
        $('#error_edit_lampiran').addClass('hidden').text('');
        if (input.files && input.files.length > 0) {
            Array.from(input.files).forEach(file => {
                if (file.size > 10 * 1024 * 1024) {
                    $('#error_edit_lampiran').text(`Ukuran file "${file.name}" tidak boleh melebihi 10 MB`).removeClass('hidden');
                } else {
                    let exists = false;
                    for (let i = 0; i < selectedEditLampiranFiles.files.length; i++) {
                        if (selectedEditLampiranFiles.files[i].name === file.name && selectedEditLampiranFiles.files[i].size === file.size) {
                            exists = true;
                            break;
                        }
                    }
                    if (!exists) {
                        selectedEditLampiranFiles.items.add(file);
                    }
                }
            });

            input.files = selectedEditLampiranFiles.files;
            renderEditLampiranPreviews();
        }
    }

    function renderEditLampiranPreviews() {
        const container = $('#editLampiranPreviewContainer');
        container.empty();

        if (selectedEditLampiranFiles.files.length === 0) {
            container.addClass('hidden');
            return;
        }

        container.removeClass('hidden');

        Array.from(selectedEditLampiranFiles.files).forEach((file, index) => {
            let sizeStr = '';
            if (file.size < 1024 * 1024) {
                sizeStr = (file.size / 1024).toFixed(1) + ' KB';
            } else {
                sizeStr = (file.size / (1024 * 1024)).toFixed(1) + ' MB';
            }

            const isImage = file.type.startsWith('image/') || /\.(jpg|jpeg|png|gif|webp)$/i.test(file.name);
            let mediaPreviewHtml = '';

            if (isImage) {
                const imgUrl = URL.createObjectURL(file);
                mediaPreviewHtml = `<img src="${imgUrl}" alt="${file.name}" class="w-10 h-10 rounded-lg object-cover border border-primary-200 dark:border-primary-700 shrink-0">`;
            } else {
                mediaPreviewHtml = `
                    <div class="w-10 h-10 rounded-lg bg-rose-50 dark:bg-rose-950/40 text-rose-500 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    </div>
                `;
            }

            const itemHtml = `
                <div class="flex items-center justify-between p-2.5 bg-white dark:bg-primary-900 border border-primary-200 dark:border-primary-700 rounded-xl">
                    <div class="flex items-center gap-3 overflow-hidden">
                        ${mediaPreviewHtml}
                        <div class="truncate text-left">
                            <p class="text-xs font-bold text-primary-900 dark:text-white truncate" title="${file.name}">${file.name}</p>
                            <p class="text-[11px] text-primary-400">${sizeStr} (Berkas Baru)</p>
                        </div>
                    </div>
                    <button type="button" onclick="removeEditLampiranItem(event, ${index})" class="p-1 rounded-lg hover:bg-rose-50 dark:hover:bg-rose-950/50 text-primary-400 hover:text-rose-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
            `;
            container.append(itemHtml);
        });
    }

    function removeEditLampiranItem(e, index) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        const dt = new DataTransfer();
        for (let i = 0; i < selectedEditLampiranFiles.files.length; i++) {
            if (i !== index) {
                dt.items.add(selectedEditLampiranFiles.files[i]);
            }
        }
        selectedEditLampiranFiles = dt;
        const input = document.getElementById('inputEditLampiran');
        if (input) {
            input.files = selectedEditLampiranFiles.files;
        }
        renderEditLampiranPreviews();
    }
</script>
@endpush
